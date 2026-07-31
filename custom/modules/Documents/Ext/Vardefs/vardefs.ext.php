<?php 
 //WARNING: The contents of this file are auto-generated


// created: 2026-07-30 04:23:25
$dictionary["Document"]["fields"]["po_procurement_opportunities_documents_1"] = array (
  'name' => 'po_procurement_opportunities_documents_1',
  'type' => 'link',
  'relationship' => 'po_procurement_opportunities_documents_1',
  'source' => 'non-db',
  'module' => 'PO_procurement_opportunities',
  'bean_name' => 'PO_procurement_opportunities',
  'vname' => 'LBL_PO_PROCUREMENT_OPPORTUNITIES_DOCUMENTS_1_FROM_PO_PROCUREMENT_OPPORTUNITIES_TITLE',
  'id_name' => 'po_procure5257unities_ida',
);
$dictionary["Document"]["fields"]["po_procurement_opportunities_documents_1_name"] = array (
  'name' => 'po_procurement_opportunities_documents_1_name',
  'type' => 'relate',
  'source' => 'non-db',
  'vname' => 'LBL_PO_PROCUREMENT_OPPORTUNITIES_DOCUMENTS_1_FROM_PO_PROCUREMENT_OPPORTUNITIES_TITLE',
  'save' => true,
  'id_name' => 'po_procure5257unities_ida',
  'link' => 'po_procurement_opportunities_documents_1',
  'table' => 'po_procurement_opportunities',
  'module' => 'PO_procurement_opportunities',
  'rname' => 'name',
);
$dictionary["Document"]["fields"]["po_procure5257unities_ida"] = array (
  'name' => 'po_procure5257unities_ida',
  'type' => 'link',
  'relationship' => 'po_procurement_opportunities_documents_1',
  'source' => 'non-db',
  'reportable' => false,
  'side' => 'right',
  'vname' => 'LBL_PO_PROCUREMENT_OPPORTUNITIES_DOCUMENTS_1_FROM_DOCUMENTS_TITLE',
);

?>