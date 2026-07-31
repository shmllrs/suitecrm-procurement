<?php
 // created: 2026-07-19 13:53:30
$layout_defs["PM_ProcurementRequest"]["subpanel_setup"]['pm_procurementrequest_pm_request_for_quotations_1'] = array (
  'order' => 100,
  'module' => 'PM_Request_for_Quotations',
  'subpanel_name' => 'default',
  'sort_order' => 'asc',
  'sort_by' => 'id',
  'title_key' => 'LBL_PM_PROCUREMENTREQUEST_PM_REQUEST_FOR_QUOTATIONS_1_FROM_PM_REQUEST_FOR_QUOTATIONS_TITLE',
  'get_subpanel_data' => 'pm_procurementrequest_pm_request_for_quotations_1',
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
