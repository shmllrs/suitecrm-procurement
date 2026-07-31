<?php
 // created: 2026-07-30 04:25:56
$layout_defs["PM_ProcurementRequest"]["subpanel_setup"]['pm_procurementrequest_po_procurement_opportunities_1'] = array (
  'order' => 100,
  'module' => 'PO_procurement_opportunities',
  'subpanel_name' => 'default',
  'sort_order' => 'asc',
  'sort_by' => 'id',
  'title_key' => 'LBL_PM_PROCUREMENTREQUEST_PO_PROCUREMENT_OPPORTUNITIES_1_FROM_PO_PROCUREMENT_OPPORTUNITIES_TITLE',
  'get_subpanel_data' => 'pm_procurementrequest_po_procurement_opportunities_1',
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
