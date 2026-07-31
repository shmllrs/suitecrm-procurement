<?php
// created: 2026-07-19 14:12:20
$subpanel_layout['list_fields'] = array (
  'name' => 
  array (
    'vname' => 'LBL_NAME',
    'widget_class' => 'SubPanelDetailViewLink',
    'width' => '45%',
    'default' => true,
  ),
  'rfq_number' => 
  array (
    'type' => 'varchar',
    'vname' => 'LBL_RFQ_NUMBER',
    'width' => '10%',
    'default' => true,
  ),
  'rfq_status' => 
  array (
    'type' => 'enum',
    'studio' => 'visible',
    'vname' => 'LBL_RFQ_STATUS',
    'width' => '10%',
    'default' => true,
  ),
  'submission_deadline' => 
  array (
    'type' => 'date',
    'vname' => 'LBL_SUBMISSION_DEADLINE',
    'width' => '10%',
    'default' => true,
  ),
  'date_issued' => 
  array (
    'type' => 'date',
    'vname' => 'LBL_DATE_ISSUED',
    'width' => '10%',
    'default' => true,
  ),
  'assigned_user_name' => 
  array (
    'link' => true,
    'type' => 'relate',
    'vname' => 'LBL_ASSIGNED_TO_NAME',
    'id' => 'ASSIGNED_USER_ID',
    'width' => '10%',
    'default' => true,
    'widget_class' => 'SubPanelDetailViewLink',
    'target_module' => 'Users',
    'target_record_key' => 'assigned_user_id',
  ),
  'edit_button' => 
  array (
    'vname' => 'LBL_EDIT_BUTTON',
    'widget_class' => 'SubPanelEditButton',
    'module' => 'PM_Request_for_Quotations',
    'width' => '4%',
    'default' => true,
  ),
  'remove_button' => 
  array (
    'vname' => 'LBL_REMOVE',
    'widget_class' => 'SubPanelRemoveButton',
    'module' => 'PM_Request_for_Quotations',
    'width' => '5%',
    'default' => true,
  ),
  'date_modified' => 
  array (
    'vname' => 'LBL_DATE_MODIFIED',
    'width' => '45%',
    'default' => true,
  ),
);