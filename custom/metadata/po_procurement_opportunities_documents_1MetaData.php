<?php
// created: 2026-07-30 04:23:25
$dictionary["po_procurement_opportunities_documents_1"] = array (
  'true_relationship_type' => 'one-to-many',
  'from_studio' => true,
  'relationships' => 
  array (
    'po_procurement_opportunities_documents_1' => 
    array (
      'lhs_module' => 'PO_procurement_opportunities',
      'lhs_table' => 'po_procurement_opportunities',
      'lhs_key' => 'id',
      'rhs_module' => 'Documents',
      'rhs_table' => 'documents',
      'rhs_key' => 'id',
      'relationship_type' => 'many-to-many',
      'join_table' => 'po_procurement_opportunities_documents_1_c',
      'join_key_lhs' => 'po_procure5257unities_ida',
      'join_key_rhs' => 'po_procurement_opportunities_documents_1documents_idb',
    ),
  ),
  'table' => 'po_procurement_opportunities_documents_1_c',
  'fields' => 
  array (
    0 => 
    array (
      'name' => 'id',
      'type' => 'varchar',
      'len' => 36,
    ),
    1 => 
    array (
      'name' => 'date_modified',
      'type' => 'datetime',
    ),
    2 => 
    array (
      'name' => 'deleted',
      'type' => 'bool',
      'len' => '1',
      'default' => '0',
      'required' => true,
    ),
    3 => 
    array (
      'name' => 'po_procure5257unities_ida',
      'type' => 'varchar',
      'len' => 36,
    ),
    4 => 
    array (
      'name' => 'po_procurement_opportunities_documents_1documents_idb',
      'type' => 'varchar',
      'len' => 36,
    ),
    5 => 
    array (
      'name' => 'document_revision_id',
      'type' => 'varchar',
      'len' => '36',
    ),
  ),
  'indices' => 
  array (
    0 => 
    array (
      'name' => 'po_procurement_opportunities_documents_1spk',
      'type' => 'primary',
      'fields' => 
      array (
        0 => 'id',
      ),
    ),
    1 => 
    array (
      'name' => 'po_procurement_opportunities_documents_1_ida1',
      'type' => 'index',
      'fields' => 
      array (
        0 => 'po_procure5257unities_ida',
      ),
    ),
    2 => 
    array (
      'name' => 'po_procurement_opportunities_documents_1_alt',
      'type' => 'alternate_key',
      'fields' => 
      array (
        0 => 'po_procurement_opportunities_documents_1documents_idb',
      ),
    ),
  ),
);