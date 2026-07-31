<?php 
 //WARNING: The contents of this file are auto-generated


// created: 2026-07-30 03:34:11
$dictionary["PI_procurement_items"]["fields"]["pm_procurementrequest_pi_procurement_items_1"] = array (
  'name' => 'pm_procurementrequest_pi_procurement_items_1',
  'type' => 'link',
  'relationship' => 'pm_procurementrequest_pi_procurement_items_1',
  'source' => 'non-db',
  'module' => 'PM_ProcurementRequest',
  'bean_name' => 'PM_ProcurementRequest',
  'vname' => 'LBL_PM_PROCUREMENTREQUEST_PI_PROCUREMENT_ITEMS_1_FROM_PM_PROCUREMENTREQUEST_TITLE',
  'id_name' => 'pm_procure371brequest_ida',
);
$dictionary["PI_procurement_items"]["fields"]["pm_procurementrequest_pi_procurement_items_1_name"] = array (
  'name' => 'pm_procurementrequest_pi_procurement_items_1_name',
  'type' => 'relate',
  'source' => 'non-db',
  'vname' => 'LBL_PM_PROCUREMENTREQUEST_PI_PROCUREMENT_ITEMS_1_FROM_PM_PROCUREMENTREQUEST_TITLE',
  'save' => true,
  'id_name' => 'pm_procure371brequest_ida',
  'link' => 'pm_procurementrequest_pi_procurement_items_1',
  'table' => 'pm_procurementrequest',
  'module' => 'PM_ProcurementRequest',
  'rname' => 'name',
);
$dictionary["PI_procurement_items"]["fields"]["pm_procure371brequest_ida"] = array (
  'name' => 'pm_procure371brequest_ida',
  'type' => 'link',
  'relationship' => 'pm_procurementrequest_pi_procurement_items_1',
  'source' => 'non-db',
  'reportable' => false,
  'side' => 'right',
  'vname' => 'LBL_PM_PROCUREMENTREQUEST_PI_PROCUREMENT_ITEMS_1_FROM_PI_PROCUREMENT_ITEMS_TITLE',
);

?>