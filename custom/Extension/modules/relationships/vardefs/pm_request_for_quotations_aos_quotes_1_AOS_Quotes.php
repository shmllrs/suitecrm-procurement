<?php
// created: 2026-07-29 16:36:43
$dictionary["AOS_Quotes"]["fields"]["pm_request_for_quotations_aos_quotes_1"] = array (
  'name' => 'pm_request_for_quotations_aos_quotes_1',
  'type' => 'link',
  'relationship' => 'pm_request_for_quotations_aos_quotes_1',
  'source' => 'non-db',
  'module' => 'PM_Request_for_Quotations',
  'bean_name' => 'PM_Request_for_Quotations',
  'vname' => 'LBL_PM_REQUEST_FOR_QUOTATIONS_AOS_QUOTES_1_FROM_PM_REQUEST_FOR_QUOTATIONS_TITLE',
  'id_name' => 'pm_requestda17tations_ida',
);
$dictionary["AOS_Quotes"]["fields"]["pm_request_for_quotations_aos_quotes_1_name"] = array (
  'name' => 'pm_request_for_quotations_aos_quotes_1_name',
  'type' => 'relate',
  'source' => 'non-db',
  'vname' => 'LBL_PM_REQUEST_FOR_QUOTATIONS_AOS_QUOTES_1_FROM_PM_REQUEST_FOR_QUOTATIONS_TITLE',
  'save' => true,
  'id_name' => 'pm_requestda17tations_ida',
  'link' => 'pm_request_for_quotations_aos_quotes_1',
  'table' => 'pm_request_for_quotations',
  'module' => 'PM_Request_for_Quotations',
  'rname' => 'name',
);
$dictionary["AOS_Quotes"]["fields"]["pm_requestda17tations_ida"] = array (
  'name' => 'pm_requestda17tations_ida',
  'type' => 'link',
  'relationship' => 'pm_request_for_quotations_aos_quotes_1',
  'source' => 'non-db',
  'reportable' => false,
  'side' => 'right',
  'vname' => 'LBL_PM_REQUEST_FOR_QUOTATIONS_AOS_QUOTES_1_FROM_AOS_QUOTES_TITLE',
);
