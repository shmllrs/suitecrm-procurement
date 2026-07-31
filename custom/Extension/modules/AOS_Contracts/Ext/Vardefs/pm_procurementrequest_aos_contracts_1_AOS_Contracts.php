<?php
// created: 2026-07-19 15:36:39
$dictionary["AOS_Contracts"]["fields"]["pm_procurementrequest_aos_contracts_1"] = array (
  'name' => 'pm_procurementrequest_aos_contracts_1',
  'type' => 'link',
  'relationship' => 'pm_procurementrequest_aos_contracts_1',
  'source' => 'non-db',
  'module' => 'PM_ProcurementRequest',
  'bean_name' => 'PM_ProcurementRequest',
  'vname' => 'LBL_PM_PROCUREMENTREQUEST_AOS_CONTRACTS_1_FROM_PM_PROCUREMENTREQUEST_TITLE',
  'id_name' => 'pm_procurementrequest_aos_contracts_1pm_procurementrequest_ida',
);
$dictionary["AOS_Contracts"]["fields"]["pm_procurementrequest_aos_contracts_1_name"] = array (
  'name' => 'pm_procurementrequest_aos_contracts_1_name',
  'type' => 'relate',
  'source' => 'non-db',
  'vname' => 'LBL_PM_PROCUREMENTREQUEST_AOS_CONTRACTS_1_FROM_PM_PROCUREMENTREQUEST_TITLE',
  'save' => true,
  'id_name' => 'pm_procurementrequest_aos_contracts_1pm_procurementrequest_ida',
  'link' => 'pm_procurementrequest_aos_contracts_1',
  'table' => 'pm_procurementrequest',
  'module' => 'PM_ProcurementRequest',
  'rname' => 'name',
);
$dictionary["AOS_Contracts"]["fields"]["pm_procurementrequest_aos_contracts_1pm_procurementrequest_ida"] = array (
  'name' => 'pm_procurementrequest_aos_contracts_1pm_procurementrequest_ida',
  'type' => 'link',
  'relationship' => 'pm_procurementrequest_aos_contracts_1',
  'source' => 'non-db',
  'reportable' => false,
  'side' => 'right',
  'vname' => 'LBL_PM_PROCUREMENTREQUEST_AOS_CONTRACTS_1_FROM_AOS_CONTRACTS_TITLE',
);
