<?php
 // created: 2026-07-19 15:37:06
$layout_defs["PM_ProcurementRequest"]["subpanel_setup"]['pm_procurementrequest_meetings_1'] = array (
  'order' => 100,
  'module' => 'Meetings',
  'subpanel_name' => 'default',
  'sort_order' => 'asc',
  'sort_by' => 'id',
  'title_key' => 'LBL_PM_PROCUREMENTREQUEST_MEETINGS_1_FROM_MEETINGS_TITLE',
  'get_subpanel_data' => 'pm_procurementrequest_meetings_1',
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
