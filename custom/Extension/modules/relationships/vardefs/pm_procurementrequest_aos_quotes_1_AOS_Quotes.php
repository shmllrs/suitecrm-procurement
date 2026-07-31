<?php
// created: 2026-07-19 15:34:52
$dictionary["AOS_Quotes"]["fields"]["pm_procurementrequest_aos_quotes_1"] = array (
  'name' => 'pm_procurementrequest_aos_quotes_1',
  'type' => 'link',
  'relationship' => 'pm_procurementrequest_aos_quotes_1',
  'source' => 'non-db',
  'module' => 'PM_ProcurementRequest',
  'bean_name' => 'PM_ProcurementRequest',
  'vname' => 'LBL_PM_PROCUREMENTREQUEST_AOS_QUOTES_1_FROM_PM_PROCUREMENTREQUEST_TITLE',
  'id_name' => 'pm_procurementrequest_aos_quotes_1pm_procurementrequest_ida',
);
$dictionary["AOS_Quotes"]["fields"]["pm_procurementrequest_aos_quotes_1_name"] = array (
  'name' => 'pm_procurementrequest_aos_quotes_1_name',
  'type' => 'relate',
  'source' => 'non-db',
  'vname' => 'LBL_PM_PROCUREMENTREQUEST_AOS_QUOTES_1_FROM_PM_PROCUREMENTREQUEST_TITLE',
  'save' => true,
  'id_name' => 'pm_procurementrequest_aos_quotes_1pm_procurementrequest_ida',
  'link' => 'pm_procurementrequest_aos_quotes_1',
  'table' => 'pm_procurementrequest',
  'module' => 'PM_ProcurementRequest',
  'rname' => 'name',
);
$dictionary["AOS_Quotes"]["fields"]["pm_procurementrequest_aos_quotes_1pm_procurementrequest_ida"] = array (
  'name' => 'pm_procurementrequest_aos_quotes_1pm_procurementrequest_ida',
  'type' => 'link',
  'relationship' => 'pm_procurementrequest_aos_quotes_1',
  'source' => 'non-db',
  'reportable' => false,
  'side' => 'right',
  'vname' => 'LBL_PM_PROCUREMENTREQUEST_AOS_QUOTES_1_FROM_AOS_QUOTES_TITLE',
);
