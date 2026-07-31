<?php
// created: 2026-07-30 03:24:28
$subpanel_layout['list_fields'] = array (
  'accounts_aos_quotes_1_name' => 
  array (
    'type' => 'relate',
    'link' => true,
    'vname' => 'LBL_ACCOUNTS_AOS_QUOTES_1_FROM_ACCOUNTS_TITLE',
    'id' => 'ACCOUNTS_AOS_QUOTES_1ACCOUNTS_IDA',
    'width' => '10%',
    'default' => true,
    'widget_class' => 'SubPanelDetailViewLink',
    'target_module' => 'Accounts',
    'target_record_key' => 'accounts_aos_quotes_1accounts_ida',
  ),
  'total_amount' => 
  array (
    'type' => 'currency',
    'width' => '15%',
    'currency_format' => true,
    'vname' => 'LBL_GRAND_TOTAL',
    'default' => true,
  ),
  'delivery_period_c' => 
  array (
    'type' => 'text',
    'default' => true,
    'studio' => 'visible',
    'vname' => 'LBL_DELIVERY_PERIOD',
    'sortable' => false,
    'width' => '10%',
  ),
  'warranty_offered_c' => 
  array (
    'type' => 'text',
    'default' => true,
    'studio' => 'visible',
    'vname' => 'LBL_WARRANTY_OFFERED',
    'sortable' => false,
    'width' => '10%',
  ),
  'technical_compliance_c' => 
  array (
    'type' => 'varchar',
    'default' => true,
    'vname' => 'LBL_TECHNICAL_COMPLIANCE',
    'width' => '10%',
  ),
  'within_abc_c' => 
  array (
    'type' => 'enum',
    'default' => true,
    'studio' => 'visible',
    'vname' => 'LBL_WITHIN_ABC',
    'width' => '10%',
  ),
  'submission_status_c' => 
  array (
    'type' => 'enum',
    'default' => true,
    'studio' => 'visible',
    'vname' => 'LBL_SUBMISSION_STATUS',
    'width' => '10%',
  ),
  'edit_button' => 
  array (
    'widget_class' => 'SubPanelEditButton',
    'module' => 'AOS_Quotes',
    'width' => '4%',
    'default' => true,
  ),
  'remove_button' => 
  array (
    'widget_class' => 'SubPanelRemoveButton',
    'module' => 'AOS_Quotes',
    'width' => '5%',
    'default' => true,
  ),
  'currency_id' => 
  array (
    'usage' => 'query_only',
  ),
);