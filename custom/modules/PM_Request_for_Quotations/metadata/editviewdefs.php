<?php
$module_name = 'PM_Request_for_Quotations';
$viewdefs [$module_name] = 
array (
  'EditView' => 
  array (
    'templateMeta' => 
    array (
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
        'DEFAULT' => 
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
      ),
    ),
    'panels' => 
    array (
      'default' => 
      array (
        0 => 
        array (
          0 => 'name',
          1 => 
          array (
            'name' => 'rfq_number',
            'label' => 'LBL_RFQ_NUMBER',
          ),
        ),
        1 => 
        array (
          0 => 
          array (
            'name' => 'rfq_status',
            'studio' => 'visible',
            'label' => 'LBL_RFQ_STATUS',
          ),
        ),
        2 => 
        array (
          0 => 
          array (
            'name' => 'date_issued',
            'label' => 'LBL_DATE_ISSUED',
          ),
          1 => 'assigned_user_name',
        ),
        3 => 
        array (
          0 => 
          array (
            'name' => 'required_delivery_date',
            'label' => 'LBL_REQUIRED_DELIVERY_DATE',
          ),
          1 => 
          array (
            'name' => 'submission_deadline',
            'label' => 'LBL_SUBMISSION_DEADLINE',
          ),
        ),
        4 => 
        array (
          0 => 
          array (
            'name' => 'delivery_location',
            'studio' => 'visible',
            'label' => 'LBL_DELIVERY_LOCATION',
          ),
          1 => 
          array (
            'name' => 'estimated_budget',
            'label' => 'LBL_ESTIMATED_BUDGET',
          ),
        ),
        5 => 
        array (
          0 => 
          array (
            'name' => 'pm_procurementrequest_pm_request_for_quotations_1_name',
          ),
          1 => '',
        ),
      ),
      'lbl_editview_panel1' => 
      array (
        0 => 
        array (
          0 => 
          array (
            'name' => 'specifications',
            'studio' => 'visible',
            'label' => 'LBL_SPECIFICATIONS',
          ),
          1 => 
          array (
            'name' => 'terms_and_conditions',
            'studio' => 'visible',
            'label' => 'LBL_TERMS_AND_CONDITIONS',
          ),
        ),
      ),
      'lbl_editview_panel2' => 
      array (
        0 => 
        array (
          0 => 
          array (
            'name' => 'number_of_suppliers_invited',
            'label' => 'LBL_NUMBER_OF_SUPPLIERS_INVITED',
          ),
          1 => 
          array (
            'name' => 'number_of_quotes_received',
            'label' => 'LBL_NUMBER_OF_QUOTES_RECEIVED',
          ),
        ),
        1 => 
        array (
          0 => 'description',
          1 => 
          array (
            'name' => 'procurement_officer',
            'studio' => 'visible',
            'label' => 'LBL_PROCUREMENT_OFFICER',
          ),
        ),
      ),
    ),
  ),
);
;
?>
