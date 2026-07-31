<?php
$module_name = 'DE_DepartmentEmail';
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
          1 => 
          array (
            'name' => 'department_group',
            'studio' => 'visible',
            'label' => 'LBL_DEPARTMENT_GROUP',
          ),
        ),
        1 => 
        array (
          0 => 
          array (
            'name' => 'email_subject',
            'label' => 'LBL_EMAIL_SUBJECT',
          ),
        ),
        2 => 
        array (
          0 => 
          array (
            'name' => 'email_body',
            'studio' => 'visible',
            'label' => 'LBL_EMAIL_BODY',
          ),
          1 => 'assigned_user_name',
        ),
      ),
    ),
  ),
);
;
?>
