<?php
// created: 2026-07-19 13:53:30
$dictionary["PM_Request_for_Quotations"]["fields"]["pm_procurementrequest_pm_request_for_quotations_1"] = array (
  'name' => 'pm_procurementrequest_pm_request_for_quotations_1',
  'type' => 'link',
  'relationship' => 'pm_procurementrequest_pm_request_for_quotations_1',
  'source' => 'non-db',
  'module' => 'PM_ProcurementRequest',
  'bean_name' => 'PM_ProcurementRequest',
  'vname' => 'LBL_PM_PROCUREMENTREQUEST_PM_REQUEST_FOR_QUOTATIONS_1_FROM_PM_PROCUREMENTREQUEST_TITLE',
  'id_name' => 'pm_procure406erequest_ida',
);
$dictionary["PM_Request_for_Quotations"]["fields"]["pm_procurementrequest_pm_request_for_quotations_1_name"] = array (
  'name' => 'pm_procurementrequest_pm_request_for_quotations_1_name',
  'type' => 'relate',
  'source' => 'non-db',
  'vname' => 'LBL_PM_PROCUREMENTREQUEST_PM_REQUEST_FOR_QUOTATIONS_1_FROM_PM_PROCUREMENTREQUEST_TITLE',
  'save' => true,
  'id_name' => 'pm_procure406erequest_ida',
  'link' => 'pm_procurementrequest_pm_request_for_quotations_1',
  'table' => 'pm_procurementrequest',
  'module' => 'PM_ProcurementRequest',
  'rname' => 'name',
);
$dictionary["PM_Request_for_Quotations"]["fields"]["pm_procure406erequest_ida"] = array (
  'name' => 'pm_procure406erequest_ida',
  'type' => 'link',
  'relationship' => 'pm_procurementrequest_pm_request_for_quotations_1',
  'source' => 'non-db',
  'reportable' => false,
  'side' => 'right',
  'vname' => 'LBL_PM_PROCUREMENTREQUEST_PM_REQUEST_FOR_QUOTATIONS_1_FROM_PM_REQUEST_FOR_QUOTATIONS_TITLE',
);
