<?php 
 //WARNING: The contents of this file are auto-generated


// created: 2026-07-30 04:25:56
$dictionary["PO_procurement_opportunities"]["fields"]["pm_procurementrequest_po_procurement_opportunities_1"] = array (
  'name' => 'pm_procurementrequest_po_procurement_opportunities_1',
  'type' => 'link',
  'relationship' => 'pm_procurementrequest_po_procurement_opportunities_1',
  'source' => 'non-db',
  'module' => 'PM_ProcurementRequest',
  'bean_name' => 'PM_ProcurementRequest',
  'vname' => 'LBL_PM_PROCUREMENTREQUEST_PO_PROCUREMENT_OPPORTUNITIES_1_FROM_PM_PROCUREMENTREQUEST_TITLE',
  'id_name' => 'pm_procure4768request_ida',
);
$dictionary["PO_procurement_opportunities"]["fields"]["pm_procurementrequest_po_procurement_opportunities_1_name"] = array (
  'name' => 'pm_procurementrequest_po_procurement_opportunities_1_name',
  'type' => 'relate',
  'source' => 'non-db',
  'vname' => 'LBL_PM_PROCUREMENTREQUEST_PO_PROCUREMENT_OPPORTUNITIES_1_FROM_PM_PROCUREMENTREQUEST_TITLE',
  'save' => true,
  'id_name' => 'pm_procure4768request_ida',
  'link' => 'pm_procurementrequest_po_procurement_opportunities_1',
  'table' => 'pm_procurementrequest',
  'module' => 'PM_ProcurementRequest',
  'rname' => 'name',
);
$dictionary["PO_procurement_opportunities"]["fields"]["pm_procure4768request_ida"] = array (
  'name' => 'pm_procure4768request_ida',
  'type' => 'link',
  'relationship' => 'pm_procurementrequest_po_procurement_opportunities_1',
  'source' => 'non-db',
  'reportable' => false,
  'side' => 'right',
  'vname' => 'LBL_PM_PROCUREMENTREQUEST_PO_PROCUREMENT_OPPORTUNITIES_1_FROM_PO_PROCUREMENT_OPPORTUNITIES_TITLE',
);


// created: 2026-07-30 04:23:25
$dictionary["PO_procurement_opportunities"]["fields"]["po_procurement_opportunities_documents_1"] = array (
  'name' => 'po_procurement_opportunities_documents_1',
  'type' => 'link',
  'relationship' => 'po_procurement_opportunities_documents_1',
  'source' => 'non-db',
  'module' => 'Documents',
  'bean_name' => 'Document',
  'side' => 'right',
  'vname' => 'LBL_PO_PROCUREMENT_OPPORTUNITIES_DOCUMENTS_1_FROM_DOCUMENTS_TITLE',
);

?>