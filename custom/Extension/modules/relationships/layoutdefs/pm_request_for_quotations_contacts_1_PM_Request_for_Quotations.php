<?php
 // created: 2026-07-19 14:00:55
$layout_defs["PM_Request_for_Quotations"]["subpanel_setup"]['pm_request_for_quotations_contacts_1'] = array (
  'order' => 100,
  'module' => 'Contacts',
  'subpanel_name' => 'default',
  'sort_order' => 'asc',
  'sort_by' => 'id',
  'title_key' => 'LBL_PM_REQUEST_FOR_QUOTATIONS_CONTACTS_1_FROM_CONTACTS_TITLE',
  'get_subpanel_data' => 'pm_request_for_quotations_contacts_1',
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
