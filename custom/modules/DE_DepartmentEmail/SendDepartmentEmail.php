<?php

if (!defined('sugarEntry') || !sugarEntry) {
    die('Not A Valid Entry Point');
}

class SendDepartmentEmail
{
    /**
     * Prevent the hook from running repeatedly when the record is updated.
     */
    private static bool $alreadyRunning = false;

    public function sendEmail($bean, $event, $arguments): void
    {
        global $db, $current_user, $sugar_config;

        if (self::$alreadyRunning) {
            return;
        }

        /*
         * Only send when creating a new Department Email record.
         * This prevents another email from being sent every time the
         * record is edited later.
         */
        if (empty($arguments['isUpdate']) === false) {
            return;
        }

        $department = trim((string) $bean->department_group);
        $subject = trim((string) $bean->email_subject);
        $message = trim((string) $bean->email_body);

        if ($department === '' || $subject === '' || $message === '') {
            $GLOBALS['log']->fatal(
                'Department Email: Department, subject, or message is empty.'
            );
            return;
        }

        /*
         * Get active contacts assigned to the selected department.
         * The dropdown is stored in contacts_cstm.contact_department_c.
         */
        $departmentQuoted = $db->quote($department);

        $sql = "
            SELECT DISTINCT
                c.id,
                c.first_name,
                c.last_name,
                ea.email_address
            FROM contacts c
            INNER JOIN contacts_cstm cc
                ON cc.id_c = c.id
            INNER JOIN email_addr_bean_rel eabr
                ON eabr.bean_id = c.id
                AND eabr.bean_module = 'Contacts'
                AND eabr.deleted = 0
                AND eabr.primary_address = 1
            INNER JOIN email_addresses ea
                ON ea.id = eabr.email_address_id
                AND ea.deleted = 0
                AND ea.invalid_email = 0
                AND ea.opt_out = 0
            WHERE c.deleted = 0
                AND cc.contact_department_c = '{$departmentQuoted}'
        ";

        $result = $db->query($sql);

        $recipients = [];

        while ($row = $db->fetchByAssoc($result)) {
            if (!empty($row['email_address'])) {
                $recipients[] = [
                    'email' => $row['email_address'],
                    'name' => trim(
                        $row['first_name'] . ' ' . $row['last_name']
                    ),
                ];
            }
        }

        if (empty($recipients)) {
            $GLOBALS['log']->fatal(
                'Department Email: No recipients found for department ' .
                $department
            );
            return;
        }

        require_once 'include/SugarPHPMailer.php';
        require_once 'modules/Administration/Administration.php';

        $mail = new SugarPHPMailer();
        $mail->setMailerForSystem();

        $mail->isHTML(true);
        $mail->Subject = $subject;
        $mail->Body = nl2br(htmlspecialchars($message, ENT_QUOTES, 'UTF-8'));
        $mail->AltBody = $message;

        /*
         * Use the configured SuiteCRM system outbound email address.
         */
        $admin = new Administration();
        $admin->retrieveSettings();

        $fromAddress =
            $admin->settings['notify_fromaddress'] ??
            ($sugar_config['notify_fromaddress'] ?? '');

        $fromName =
            $admin->settings['notify_fromname'] ??
            ($sugar_config['notify_fromname'] ?? 'SuiteCRM');

        if (empty($fromAddress)) {
            $GLOBALS['log']->fatal(
                'Department Email: System From address is not configured.'
            );
            return;
        }

        $mail->setFrom($fromAddress, $fromName);

        /*
         * Use BCC so recipients do not see every other address.
         */
        foreach ($recipients as $recipient) {
            $mail->addBCC($recipient['email'], $recipient['name']);
        }

        try {
            if (!$mail->send()) {
                $GLOBALS['log']->fatal(
                    'Department Email failed: ' . $mail->ErrorInfo
                );
                return;
            }

            self::$alreadyRunning = true;

            /*
             * Update status without calling bean->save(), which would
             * trigger the hook again.
             */
            $beanIdQuoted = $db->quote($bean->id);

            $db->query("
                UPDATE de_departmentemail
                SET send_status = 'sent'
                WHERE id = '{$beanIdQuoted}'
            ");

            $GLOBALS['log']->fatal(
                'Department Email sent successfully to ' .
                count($recipients) .
                ' recipients.'
            );
        } catch (Throwable $exception) {
            $GLOBALS['log']->fatal(
                'Department Email exception: ' . $exception->getMessage()
            );
        }
    }
}
