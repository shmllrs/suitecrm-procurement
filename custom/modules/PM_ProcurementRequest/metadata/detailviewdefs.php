<?php
$module_name = 'PM_ProcurementRequest';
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
        'DEFAULT' => 
        array (
          'newTab' => false,
          'panelDefault' => 'expanded',
        ),
        'LBL_DETAILVIEW_PANEL3' => 
        array (
          'newTab' => false,
          'panelDefault' => 'expanded',
        ),
        'LBL_EDITVIEW_PANEL1' => 
        array (
          'newTab' => false,
          'panelDefault' => 'expanded',
        ),
        'LBL_DETAILVIEW_PANEL4' => 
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
            'name' => 'procurement_number',
            'label' => 'LBL_PROCUREMENT_NUMBER',
          ),
        ),
        1 => 
        array (
          0 => 
          array (
            'name' => 'requester',
            'studio' => 'visible',
            'label' => 'LBL_REQUESTER',
          ),
          1 => 
          array (
            'name' => 'requesting_department',
            'studio' => 'visible',
            'label' => 'LBL_REQUESTING_DEPARTMENT',
          ),
        ),
        2 => 
        array (
          0 => 
          array (
            'name' => 'procurement_type',
            'studio' => 'visible',
            'label' => 'LBL_PROCUREMENT_TYPE',
          ),
          1 => 
          array (
            'name' => 'priority',
            'studio' => 'visible',
            'label' => 'LBL_PRIORITY',
          ),
        ),
        3 => 
        array (
          0 => 
          array (
            'name' => 'required_date',
            'label' => 'LBL_REQUIRED_DATE',
          ),
          1 => 
          array (
            'name' => 'date_entered',
            'customCode' => '{$fields.date_entered.value} {$APP.LBL_BY} {$fields.created_by_name.value}',
            'label' => 'LBL_DATE_ENTERED',
          ),
        ),
        4 => 
        array (
          0 => 'description',
        ),
      ),
      'lbl_detailview_panel3' => 
      array (
        0 => 
        array (
          0 => 
          array (
            'name' => 'amount',
            'label' => 'LBL_AMOUNT',
          ),
          1 => 
          array (
            'name' => 'approved_amount',
            'label' => 'LBL_APPROVED_AMOUNT',
          ),
        ),
        1 => 
        array (
          0 => 
          array (
            'name' => 'procurement_status',
            'studio' => 'visible',
            'label' => 'LBL_PROCUREMENT_STATUS',
          ),
          1 => 
          array (
            'name' => 'approval_status',
            'studio' => 'visible',
            'label' => 'LBL_APPROVAL_STATUS',
          ),
        ),
        2 => 
        array (
          0 => 'assigned_user_name',
          1 => 
          array (
            'name' => 'current_approver',
            'studio' => 'visible',
            'label' => 'LBL_CURRENT_APPROVER',
          ),
        ),
      ),
      'lbl_editview_panel1' => 
      array (
        0 => 
        array (
          0 => 
          array (
            'name' => 'approval_date',
            'label' => 'LBL_APPROVAL_DATE',
          ),
        ),
        1 => 
        array (
          0 => 
          array (
            'name' => 'approval_remarks',
            'studio' => 'visible',
            'label' => 'LBL_APPROVAL_REMARKS',
          ),
        ),
        2 => 
        array (
          0 => 
          array (
            'name' => 'rejection_reason',
            'studio' => 'visible',
            'label' => 'LBL_REJECTION_REASON',
          ),
        ),
      ),
      'lbl_detailview_panel4' => 
      array (
        0 => 
        array (
          0 => 
          array (
            'name' => 'rfq_deadline_c',
            'label' => 'LBL_RFQ_DEADLINE',
          ),
          1 => 
          array (
            'name' => 'evaluation_deadline_c',
            'label' => 'LBL_EVALUATION_DEADLINE',
          ),
        ),
        1 => 
        array (
          0 => 
          array (
            'name' => 'delivery_deadline_c',
            'label' => 'LBL_DELIVERY_DEADLINE',
          ),
          1 => 
          array (
            'name' => 'warranty_end_date_c',
            'label' => 'LBL_WARRANTY_END_DATE',
          ),
        ),
        2 => 
        array (
          0 => 
          array (
            'name' => 'current_action_c',
            'label' => 'LBL_CURRENT_ACTION',
          ),
          1 => 
          array (
            'name' => 'next_action_date_c',
            'label' => 'LBL_NEXT_ACTION_DATE',
          ),
        ),
        3 => 
        array (
          0 => 
          array (
            'name' => 'budget_source_c',
            'studio' => 'visible',
            'label' => 'LBL_BUDGET_SOURCE',
          ),
          1 => 
          array (
            'name' => 'budget_available_c',
            'label' => 'LBL_BUDGET_AVAILABLE',
          ),
        ),
      ),
      'lbl_editview_panel2' => 
      array (
        0 => 
        array (
          0 => 
          array (
            'name' => 'selected_supplier',
            'studio' => 'visible',
            'label' => 'LBL_SELECTED_SUPPLIER',
          ),
        ),
        1 => 
        array (
          0 => 
          array (
            'name' => 'procurement_result',
            'studio' => 'visible',
            'label' => 'LBL_PROCUREMENT_RESULT',
          ),
        ),
        2 => 
        array (
          0 => 
          array (
            'name' => 'completion_date',
            'label' => 'LBL_COMPLETION_DATE',
          ),
        ),
        3 => 
        array (
          0 => 
          array (
            'name' => 'remarks',
            'studio' => 'visible',
            'label' => 'LBL_REMARKS',
          ),
        ),
      ),
    ),
  ),
);
;
?>
