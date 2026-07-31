<?php
 // created: 2026-07-30 03:43:21
$layout_defs["PM_ProcurementRequest"]["subpanel_setup"]['pm_procurementrequest_ma_market_analysis_1'] = array (
  'order' => 100,
  'module' => 'MA_market_analysis',
  'subpanel_name' => 'default',
  'sort_order' => 'asc',
  'sort_by' => 'id',
  'title_key' => 'LBL_PM_PROCUREMENTREQUEST_MA_MARKET_ANALYSIS_1_FROM_MA_MARKET_ANALYSIS_TITLE',
  'get_subpanel_data' => 'pm_procurementrequest_ma_market_analysis_1',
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
