<?php
$module_name = 'PM_Request_for_Quotations';
$viewdefs [$module_name] = 
array (
  'DetailView' => 
  array (
    'templateMeta' => 
    array (
      'form' => 
      array (
        'buttons' => 
        array (
          0 => 'EDIT',
          1 => 'DUPLICATE',
          2 => 'DELETE',
          3 => 'FIND_DUPLICATES',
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
        'LBL_DETAILVIEW_PANEL3' => 
        array (
          'newTab' => false,
          'panelDefault' => 'expanded',
        ),
        'LBL_DETAILVIEW_PANEL4' => 
        array (
          'newTab' => false,
          'panelDefault' => 'expanded',
        ),
        'DEFAULT' => 
        array (
          'newTab' => false,
          'panelDefault' => 'expanded',
        ),
        'LBL_DETAILVIEW_PANEL1' => 
        array (
          'newTab' => false,
          'panelDefault' => 'expanded',
        ),
        'LBL_DETAILVIEW_PANEL2' => 
        array (
          'newTab' => false,
          'panelDefault' => 'expanded',
        ),
      ),
    ),
    'panels' => 
    array (
      'lbl_detailview_panel3' => 
      array (
        0 => 
        array (
          0 => 
          array (
            'name' => 'procurement_officer',
            'studio' => 'visible',
            'label' => 'LBL_PROCUREMENT_OFFICER',
          ),
        ),
        1 => 
        array (
          0 => 
          array (
            'name' => 'delivery_location',
            'studio' => 'visible',
            'label' => 'LBL_DELIVERY_LOCATION',
          ),
        ),
        2 => 
        array (
          0 => 
          array (
            'name' => 'estimated_budget',
            'label' => 'LBL_ESTIMATED_BUDGET',
          ),
          1 => 
          array (
            'name' => 'approved_budget_c',
            'label' => 'LBL_APPROVED_BUDGET',
          ),
        ),
        3 => 
        array (
          0 => 
          array (
            'name' => 'required_delivery_date',
            'label' => 'LBL_REQUIRED_DELIVERY_DATE',
          ),
          1 => '',
        ),
      ),
      'lbl_detailview_panel4' => 
      array (
        0 => 
        array (
          0 => 
          array (
            'name' => 'rfq_status',
            'studio' => 'visible',
            'label' => 'LBL_RFQ_STATUS',
          ),
        ),
        1 => 
        array (
          0 => 
          array (
            'name' => 'number_of_suppliers_invited',
            'label' => 'LBL_NUMBER_OF_SUPPLIERS_INVITED',
          ),
        ),
        2 => 
        array (
          0 => 
          array (
            'name' => 'number_of_quotes_received',
            'label' => 'LBL_NUMBER_OF_QUOTES_RECEIVED',
          ),
        ),
      ),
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
            'name' => 'pm_procurementrequest_pm_request_for_quotations_1_name',
          ),
          1 => 'assigned_user_name',
        ),
        2 => 
        array (
          0 => 
          array (
            'name' => 'date_issued',
            'label' => 'LBL_DATE_ISSUED',
          ),
          1 => 
          array (
            'name' => 'submission_deadline',
            'label' => 'LBL_SUBMISSION_DEADLINE',
          ),
        ),
      ),
      'lbl_detailview_panel1' => 
      array (
        0 => 
        array (
          0 => 
          array (
            'name' => 'specifications',
            'studio' => 'visible',
            'label' => 'LBL_SPECIFICATIONS',
          ),
        ),
        1 => 
        array (
          0 => 
          array (
            'name' => 'delivery_requirements_c',
            'label' => 'LBL_DELIVERY_REQUIREMENTS',
          ),
        ),
        2 => 
        array (
          0 => 
          array (
            'name' => 'required_documents_c',
            'label' => 'LBL_REQUIRED_DOCUMENTS',
          ),
        ),
        3 => 
        array (
          0 => 
          array (
            'name' => 'supplier_instructions_c',
            'label' => 'LBL_SUPPLIER_INSTRUCTIONS',
          ),
        ),
        4 => 
        array (
          0 => 
          array (
            'name' => 'terms_and_conditions',
            'studio' => 'visible',
            'label' => 'LBL_TERMS_AND_CONDITIONS',
          ),
        ),
        5 => 
        array (
          0 => 'description',
        ),
      ),
      'lbl_detailview_panel2' => 
      array (
        0 => 
        array (
          0 => 
          array (
            'name' => 'date_sent_c',
            'label' => 'LBL_DATE_SENT',
          ),
          1 => 
          array (
            'name' => 'submission_link_c',
            'label' => 'LBL_SUBMISSION_LINK',
          ),
        ),
      ),
    ),
  ),
);
;
?>
