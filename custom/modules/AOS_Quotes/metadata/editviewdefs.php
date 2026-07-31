<?php
$module_name = 'AOS_Quotes';
$_object_name = 'aos_quotes';
$viewdefs [$module_name] = 
array (
  'EditView' => 
  array (
    'templateMeta' => 
    array (
      'form' => 
      array (
        'buttons' => 
        array (
          0 => 'SAVE',
          1 => 'CANCEL',
        ),
      ),
      'maxColumns' => '2',
      'widths' => 
      array (
        0 => 
        array (
          'label' => '10',
          'field' => '30',
        ),
        1 => 
        array (
          'label' => '10',
          'field' => '30',
        ),
      ),
      'useTabs' => false,
      'tabDefs' => 
      array (
        'LBL_ACCOUNT_INFORMATION' => 
        array (
          'newTab' => false,
          'panelDefault' => 'expanded',
        ),
        'LBL_EDITVIEW_PANEL1' => 
        array (
          'newTab' => false,
          'panelDefault' => 'expanded',
        ),
        'LBL_EDITVIEW_PANEL2' => 
        array (
          'newTab' => false,
          'panelDefault' => 'expanded',
        ),
        'LBL_EDITVIEW_PANEL3' => 
        array (
          'newTab' => false,
          'panelDefault' => 'expanded',
        ),
      ),
    ),
    'panels' => 
    array (
      'lbl_account_information' => 
      array (
        0 => 
        array (
          0 => 
          array (
            'name' => 'name',
            'displayParams' => 
            array (
              'required' => true,
            ),
            'label' => 'LBL_NAME',
          ),
          1 => 
          array (
            'name' => 'quotation_number_c',
            'label' => 'LBL_QUOTATION_NUMBER',
          ),
        ),
        1 => 
        array (
          0 => 
          array (
            'name' => 'billing_account',
            'label' => 'LBL_BILLING_ACCOUNT',
            'displayParams' => 
            array (
              'key' => 
              array (
                0 => 'billing',
                1 => 'shipping',
              ),
              'copy' => 
              array (
                0 => 'billing',
                1 => 'shipping',
              ),
              'billingKey' => 'billing',
              'shippingKey' => 'shipping',
            ),
          ),
          1 => 
          array (
            'name' => 'billing_contact',
            'label' => 'LBL_BILLING_CONTACT',
            'displayParams' => 
            array (
              'initial_filter' => '&account_name="+this.form.{$fields.billing_account.name}.value+"',
            ),
          ),
        ),
        2 => 
        array (
          0 => 
          array (
            'name' => 'pm_procurementrequest_aos_quotes_1_name',
          ),
          1 => 
          array (
            'name' => 'pm_request_for_quotations_aos_quotes_1_name',
          ),
        ),
        3 => 
        array (
          0 => 
          array (
            'name' => 'date_received_c',
            'label' => 'LBL_DATE_RECEIVED',
          ),
          1 => 
          array (
            'name' => 'expiration',
            'label' => 'LBL_EXPIRATION',
          ),
        ),
        4 => 
        array (
          0 => 
          array (
            'name' => 'stage',
            'label' => 'LBL_STAGE',
          ),
          1 => 
          array (
            'name' => 'assigned_user_name',
            'label' => 'LBL_ASSIGNED_TO_NAME',
          ),
        ),
      ),
      'lbl_editview_panel1' => 
      array (
        0 => 
        array (
          0 => 
          array (
            'name' => 'bid_amount_c',
            'label' => 'LBL_BID_AMOUNT',
          ),
          1 => 
          array (
            'name' => 'term',
            'label' => 'LBL_TERM',
          ),
        ),
        1 => 
        array (
          0 => 
          array (
            'name' => 'delivery_period_c',
            'studio' => 'visible',
            'label' => 'LBL_DELIVERY_PERIOD',
          ),
          1 => 
          array (
            'name' => 'proposed_delivery_date_c',
            'label' => 'LBL_PROPOSED_DELIVERY_DATE',
          ),
        ),
        2 => 
        array (
          0 => 
          array (
            'name' => 'warranty_offered_c',
            'studio' => 'visible',
            'label' => 'LBL_WARRANTY_OFFERED',
          ),
          1 => 
          array (
            'name' => 'description',
            'comment' => 'Full text of the note',
            'label' => 'LBL_DESCRIPTION',
          ),
        ),
      ),
      'lbl_editview_panel2' => 
      array (
        0 => 
        array (
          0 => 
          array (
            'name' => 'technical_compliance_c',
            'label' => 'LBL_TECHNICAL_COMPLIANCE',
          ),
          1 => 
          array (
            'name' => 'within_abc_c',
            'studio' => 'visible',
            'label' => 'LBL_WITHIN_ABC',
          ),
        ),
        1 => 
        array (
          0 => 
          array (
            'name' => 'document_completeness_c',
            'studio' => 'visible',
            'label' => 'LBL_DOCUMENT_COMPLETENESS',
          ),
          1 => 
          array (
            'name' => 'submission_status_c',
            'studio' => 'visible',
            'label' => 'LBL_SUBMISSION_STATUS',
          ),
        ),
        2 => 
        array (
          0 => 
          array (
            'name' => 'evaluation_remarks_c',
            'studio' => 'visible',
            'label' => 'LBL_EVALUATION_REMARKS',
          ),
        ),
        3 => 
        array (
          0 => 
          array (
            'name' => 'clarification_needed_c',
            'studio' => 'visible',
            'label' => 'LBL_CLARIFICATION_NEEDED',
          ),
        ),
        4 => 
        array (
          0 => 
          array (
            'name' => 'recommendation_reason_c',
            'studio' => 'visible',
            'label' => 'LBL_RECOMMENDATION_REASON',
          ),
        ),
      ),
      'lbl_editview_panel3' => 
      array (
        0 => 
        array (
          0 => 
          array (
            'name' => 'currency_id',
            'studio' => 'visible',
            'label' => 'LBL_CURRENCY',
          ),
        ),
        1 => 
        array (
          0 => 
          array (
            'name' => 'line_items',
            'label' => 'LBL_LINE_ITEMS',
          ),
        ),
        2 => 
        array (
          0 => 
          array (
            'name' => 'subtotal_amount',
            'label' => 'LBL_SUBTOTAL_AMOUNT',
          ),
        ),
        3 => 
        array (
          0 => 
          array (
            'name' => 'total_amount',
            'label' => 'LBL_GRAND_TOTAL',
          ),
        ),
      ),
    ),
  ),
);
;
?>
