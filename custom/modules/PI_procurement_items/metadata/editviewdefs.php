<?php
$module_name = 'PI_procurement_items';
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
      ),
    ),
    'panels' => 
    array (
      'default' => 
      array (
        0 => 
        array (
          0 => 'name',
        ),
        1 => 
        array (
          0 => 
          array (
            'name' => 'technical_specifications',
            'studio' => 'visible',
            'label' => 'LBL_TECHNICAL_SPECIFICATIONS',
          ),
        ),
        2 => 
        array (
          0 => 
          array (
            'name' => 'quantity',
            'studio' => 'visible',
            'label' => 'LBL_QUANTITY',
          ),
          1 => 
          array (
            'name' => 'unit',
            'label' => 'LBL_UNIT',
          ),
        ),
        3 => 
        array (
          0 => 
          array (
            'name' => 'estimated_unit_price',
            'label' => 'LBL_ESTIMATED_UNIT_PRICE',
          ),
          1 => 
          array (
            'name' => 'estimated_total',
            'label' => 'LBL_ESTIMATED_TOTAL',
          ),
        ),
        4 => 
        array (
          0 => 
          array (
            'name' => 'required_warranty',
            'studio' => 'visible',
            'label' => 'LBL_REQUIRED_WARRANTY',
          ),
          1 => 
          array (
            'name' => 'item_status',
            'studio' => 'visible',
            'label' => 'LBL_ITEM_STATUS',
          ),
        ),
      ),
    ),
  ),
);
;
?>
