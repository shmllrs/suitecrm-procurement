<?php
$module_name = 'PO_procurement_opportunities';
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
            'name' => 'category',
            'studio' => 'visible',
            'label' => 'LBL_CATEGORY',
          ),
        ),
        1 => 
        array (
          0 => 
          array (
            'name' => 'abc',
            'label' => 'LBL_ABC',
          ),
          1 => 
          array (
            'name' => 'status',
            'studio' => 'visible',
            'label' => 'LBL_STATUS',
          ),
        ),
        2 => 
        array (
          0 => 
          array (
            'name' => 'submission_deadline',
            'label' => 'LBL_SUBMISSION_DEADLINE',
          ),
          1 => 
          array (
            'name' => 'visibility',
            'studio' => 'visible',
            'label' => 'LBL_VISIBILITY',
          ),
        ),
        3 => 
        array (
          0 => 
          array (
            'name' => 'pm_procurementrequest_po_procurement_opportunities_1_name',
          ),
        ),
      ),
      'lbl_editview_panel1' => 
      array (
        0 => 
        array (
          0 => 'description',
          1 => '',
        ),
        1 => 
        array (
          0 => 
          array (
            'name' => 'image',
            'label' => 'LBL_IMAGE',
          ),
          1 => '',
        ),
      ),
    ),
  ),
);
;
?>
