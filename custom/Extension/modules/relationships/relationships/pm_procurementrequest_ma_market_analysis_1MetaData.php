<?php
// created: 2026-07-30 03:43:21
$dictionary["pm_procurementrequest_ma_market_analysis_1"] = array (
  'true_relationship_type' => 'one-to-many',
  'from_studio' => true,
  'relationships' => 
  array (
    'pm_procurementrequest_ma_market_analysis_1' => 
    array (
      'lhs_module' => 'PM_ProcurementRequest',
      'lhs_table' => 'pm_procurementrequest',
      'lhs_key' => 'id',
      'rhs_module' => 'MA_market_analysis',
      'rhs_table' => 'ma_market_analysis',
      'rhs_key' => 'id',
      'relationship_type' => 'many-to-many',
      'join_table' => 'pm_procurementrequest_ma_market_analysis_1_c',
      'join_key_lhs' => 'pm_procure8a52request_ida',
      'join_key_rhs' => 'pm_procurementrequest_ma_market_analysis_1ma_market_analysis_idb',
    ),
  ),
  'table' => 'pm_procurementrequest_ma_market_analysis_1_c',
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
      'name' => 'pm_procure8a52request_ida',
      'type' => 'varchar',
      'len' => 36,
    ),
    4 => 
    array (
      'name' => 'pm_procurementrequest_ma_market_analysis_1ma_market_analysis_idb',
      'type' => 'varchar',
      'len' => 36,
    ),
  ),
  'indices' => 
  array (
    0 => 
    array (
      'name' => 'pm_procurementrequest_ma_market_analysis_1spk',
      'type' => 'primary',
      'fields' => 
      array (
        0 => 'id',
      ),
    ),
    1 => 
    array (
      'name' => 'pm_procurementrequest_ma_market_analysis_1_ida1',
      'type' => 'index',
      'fields' => 
      array (
        0 => 'pm_procure8a52request_ida',
      ),
    ),
    2 => 
    array (
      'name' => 'pm_procurementrequest_ma_market_analysis_1_alt',
      'type' => 'alternate_key',
      'fields' => 
      array (
        0 => 'pm_procurementrequest_ma_market_analysis_1ma_market_analysis_idb',
      ),
    ),
  ),
);