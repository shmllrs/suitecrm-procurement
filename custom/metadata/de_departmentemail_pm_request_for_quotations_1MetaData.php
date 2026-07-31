<?php
// created: 2026-07-30 04:38:35
$dictionary["de_departmentemail_pm_request_for_quotations_1"] = array (
  'true_relationship_type' => 'many-to-many',
  'from_studio' => true,
  'relationships' => 
  array (
    'de_departmentemail_pm_request_for_quotations_1' => 
    array (
      'lhs_module' => 'DE_DepartmentEmail',
      'lhs_table' => 'de_departmentemail',
      'lhs_key' => 'id',
      'rhs_module' => 'PM_Request_for_Quotations',
      'rhs_table' => 'pm_request_for_quotations',
      'rhs_key' => 'id',
      'relationship_type' => 'many-to-many',
      'join_table' => 'de_departmentemail_pm_request_for_quotations_1_c',
      'join_key_lhs' => 'de_departm8c16ntemail_ida',
      'join_key_rhs' => 'de_departm279ftations_idb',
    ),
  ),
  'table' => 'de_departmentemail_pm_request_for_quotations_1_c',
  'fields' => 
  array (
    0 => 
    array (
      'name' => 'id',
      'type' => 'varchar',
      'len' => 36,
    ),
    1 => 
    array (
      'name' => 'date_modified',
      'type' => 'datetime',
    ),
    2 => 
    array (
      'name' => 'deleted',
      'type' => 'bool',
      'len' => '1',
      'default' => '0',
      'required' => true,
    ),
    3 => 
    array (
      'name' => 'de_departm8c16ntemail_ida',
      'type' => 'varchar',
      'len' => 36,
    ),
    4 => 
    array (
      'name' => 'de_departm279ftations_idb',
      'type' => 'varchar',
      'len' => 36,
    ),
  ),
  'indices' => 
  array (
    0 => 
    array (
      'name' => 'de_departmentemail_pm_request_for_quotations_1spk',
      'type' => 'primary',
      'fields' => 
      array (
        0 => 'id',
      ),
    ),
    1 => 
    array (
      'name' => 'de_departmentemail_pm_request_for_quotations_1_alt',
      'type' => 'alternate_key',
      'fields' => 
      array (
        0 => 'de_departm8c16ntemail_ida',
        1 => 'de_departm279ftations_idb',
      ),
    ),
  ),
);