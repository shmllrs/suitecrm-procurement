<?php

if (!defined('sugarEntry') || !sugarEntry) {
    die('Not A Valid Entry Point');
}

$hook_version = 1;

$hook_array = [];

$hook_array['after_save'] = [];

$hook_array['after_save'][] = [
    1,
    'Send email to selected department',
    'custom/modules/DE_DepartmentEmail/SendDepartmentEmail.php',
    'SendDepartmentEmail',
    'sendEmail',
];
