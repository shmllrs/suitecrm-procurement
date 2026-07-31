<?php
 // created: 2026-07-19 14:00:29
$layout_defs["Accounts"]["subpanel_setup"]['pm_request_for_quotations_accounts_1'] = array (
  'order' => 100,
  'module' => 'PM_Request_for_Quotations',
  'subpanel_name' => 'default',
  'sort_order' => 'asc',
  'sort_by' => 'id',
  'title_key' => 'LBL_PM_REQUEST_FOR_QUOTATIONS_ACCOUNTS_1_FROM_PM_REQUEST_FOR_QUOTATIONS_TITLE',
  'get_subpanel_data' => 'pm_request_for_quotations_accounts_1',
  'top_buttons' => 
  array (
    0 => 
    array (
      'widget_class' => 'SubPanelTopButtonQuickCreate',
    ),
    1 => 
    array (
      'widget_class' => 'SubPanelTopSelectButton',
      'mode' => 'MultiSelect',
    ),
  ),
);
