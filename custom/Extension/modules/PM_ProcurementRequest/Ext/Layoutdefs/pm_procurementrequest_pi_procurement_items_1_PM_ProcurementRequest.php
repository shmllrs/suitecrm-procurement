<?php
 // created: 2026-07-30 03:34:11
$layout_defs["PM_ProcurementRequest"]["subpanel_setup"]['pm_procurementrequest_pi_procurement_items_1'] = array (
  'order' => 100,
  'module' => 'PI_procurement_items',
  'subpanel_name' => 'default',
  'sort_order' => 'asc',
  'sort_by' => 'id',
  'title_key' => 'LBL_PM_PROCUREMENTREQUEST_PI_PROCUREMENT_ITEMS_1_FROM_PI_PROCUREMENT_ITEMS_TITLE',
  'get_subpanel_data' => 'pm_procurementrequest_pi_procurement_items_1',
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
