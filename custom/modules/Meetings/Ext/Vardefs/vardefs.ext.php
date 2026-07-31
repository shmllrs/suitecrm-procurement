<?php 
 //WARNING: The contents of this file are auto-generated


// created: 2026-07-19 15:37:06
$dictionary["Meeting"]["fields"]["pm_procurementrequest_meetings_1"] = array (
  'name' => 'pm_procurementrequest_meetings_1',
  'type' => 'link',
  'relationship' => 'pm_procurementrequest_meetings_1',
  'source' => 'non-db',
  'module' => 'PM_ProcurementRequest',
  'bean_name' => 'PM_ProcurementRequest',
  'vname' => 'LBL_PM_PROCUREMENTREQUEST_MEETINGS_1_FROM_PM_PROCUREMENTREQUEST_TITLE',
  'id_name' => 'pm_procurementrequest_meetings_1pm_procurementrequest_ida',
);
$dictionary["Meeting"]["fields"]["pm_procurementrequest_meetings_1_name"] = array (
  'name' => 'pm_procurementrequest_meetings_1_name',
  'type' => 'relate',
  'source' => 'non-db',
  'vname' => 'LBL_PM_PROCUREMENTREQUEST_MEETINGS_1_FROM_PM_PROCUREMENTREQUEST_TITLE',
  'save' => true,
  'id_name' => 'pm_procurementrequest_meetings_1pm_procurementrequest_ida',
  'link' => 'pm_procurementrequest_meetings_1',
  'table' => 'pm_procurementrequest',
  'module' => 'PM_ProcurementRequest',
  'rname' => 'name',
);
$dictionary["Meeting"]["fields"]["pm_procurementrequest_meetings_1pm_procurementrequest_ida"] = array (
  'name' => 'pm_procurementrequest_meetings_1pm_procurementrequest_ida',
  'type' => 'link',
  'relationship' => 'pm_procurementrequest_meetings_1',
  'source' => 'non-db',
  'reportable' => false,
  'side' => 'right',
  'vname' => 'LBL_PM_PROCUREMENTREQUEST_MEETINGS_1_FROM_MEETINGS_TITLE',
);


 // created: 2026-06-28 14:25:19
$dictionary['Meeting']['fields']['jjwg_maps_lng_c']['inline_edit']=1;

 

 // created: 2026-06-28 14:25:19
$dictionary['Meeting']['fields']['jjwg_maps_address_c']['inline_edit']=1;

 

 // created: 2026-06-28 14:25:19
$dictionary['Meeting']['fields']['jjwg_maps_lat_c']['inline_edit']=1;

 

 // created: 2026-06-28 14:25:19
$dictionary['Meeting']['fields']['jjwg_maps_geocode_status_c']['inline_edit']=1;

 
?>