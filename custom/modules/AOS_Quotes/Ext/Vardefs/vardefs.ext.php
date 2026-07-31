<?php 
 //WARNING: The contents of this file are auto-generated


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


// created: 2026-07-30 02:59:42
$dictionary["AOS_Quotes"]["fields"]["accounts_aos_quotes_1"] = array (
  'name' => 'accounts_aos_quotes_1',
  'type' => 'link',
  'relationship' => 'accounts_aos_quotes_1',
  'source' => 'non-db',
  'module' => 'Accounts',
  'bean_name' => 'Account',
  'vname' => 'LBL_ACCOUNTS_AOS_QUOTES_1_FROM_ACCOUNTS_TITLE',
  'id_name' => 'accounts_aos_quotes_1accounts_ida',
);
$dictionary["AOS_Quotes"]["fields"]["accounts_aos_quotes_1_name"] = array (
  'name' => 'accounts_aos_quotes_1_name',
  'type' => 'relate',
  'source' => 'non-db',
  'vname' => 'LBL_ACCOUNTS_AOS_QUOTES_1_FROM_ACCOUNTS_TITLE',
  'save' => true,
  'id_name' => 'accounts_aos_quotes_1accounts_ida',
  'link' => 'accounts_aos_quotes_1',
  'table' => 'accounts',
  'module' => 'Accounts',
  'rname' => 'name',
);
$dictionary["AOS_Quotes"]["fields"]["accounts_aos_quotes_1accounts_ida"] = array (
  'name' => 'accounts_aos_quotes_1accounts_ida',
  'type' => 'link',
  'relationship' => 'accounts_aos_quotes_1',
  'source' => 'non-db',
  'reportable' => false,
  'side' => 'right',
  'vname' => 'LBL_ACCOUNTS_AOS_QUOTES_1_FROM_AOS_QUOTES_TITLE',
);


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


// created: 2026-07-12 15:26:44
$dictionary["AOS_Quotes"]["fields"]["aos_contracts_aos_quotes_1"] = array (
  'name' => 'aos_contracts_aos_quotes_1',
  'type' => 'link',
  'relationship' => 'aos_contracts_aos_quotes_1',
  'source' => 'non-db',
  'module' => 'AOS_Contracts',
  'bean_name' => 'AOS_Contracts',
  'vname' => 'LBL_AOS_CONTRACTS_AOS_QUOTES_1_FROM_AOS_CONTRACTS_TITLE',
  'id_name' => 'aos_contracts_aos_quotes_1aos_contracts_ida',
);
$dictionary["AOS_Quotes"]["fields"]["aos_contracts_aos_quotes_1_name"] = array (
  'name' => 'aos_contracts_aos_quotes_1_name',
  'type' => 'relate',
  'source' => 'non-db',
  'vname' => 'LBL_AOS_CONTRACTS_AOS_QUOTES_1_FROM_AOS_CONTRACTS_TITLE',
  'save' => true,
  'id_name' => 'aos_contracts_aos_quotes_1aos_contracts_ida',
  'link' => 'aos_contracts_aos_quotes_1',
  'table' => 'aos_contracts',
  'module' => 'AOS_Contracts',
  'rname' => 'name',
);
$dictionary["AOS_Quotes"]["fields"]["aos_contracts_aos_quotes_1aos_contracts_ida"] = array (
  'name' => 'aos_contracts_aos_quotes_1aos_contracts_ida',
  'type' => 'link',
  'relationship' => 'aos_contracts_aos_quotes_1',
  'source' => 'non-db',
  'reportable' => false,
  'side' => 'right',
  'vname' => 'LBL_AOS_CONTRACTS_AOS_QUOTES_1_FROM_AOS_QUOTES_TITLE',
);


 // created: 2026-07-30 03:15:17
$dictionary['AOS_Quotes']['fields']['technical_compliance_c']['inline_edit']='1';
$dictionary['AOS_Quotes']['fields']['technical_compliance_c']['labelValue']='Technical Compliance';

 

 // created: 2026-07-30 02:52:01
$dictionary['AOS_Quotes']['fields']['within_abc_c']['inline_edit']='1';
$dictionary['AOS_Quotes']['fields']['within_abc_c']['labelValue']='Within ABC';

 

 // created: 2026-07-29 16:41:42
$dictionary['AOS_Quotes']['fields']['proposed_delivery_date_c']['inline_edit']='1';
$dictionary['AOS_Quotes']['fields']['proposed_delivery_date_c']['labelValue']='Proposed Delivery Date';

 

 // created: 2026-07-30 02:57:42
$dictionary['AOS_Quotes']['fields']['recommendation_reason_c']['inline_edit']='1';
$dictionary['AOS_Quotes']['fields']['recommendation_reason_c']['labelValue']='Recommendation Reason';

 

 // created: 2026-07-30 02:57:21
$dictionary['AOS_Quotes']['fields']['clarification_needed_c']['inline_edit']='1';
$dictionary['AOS_Quotes']['fields']['clarification_needed_c']['labelValue']='Clarification Needed';

 

 // created: 2026-07-29 16:42:20
$dictionary['AOS_Quotes']['fields']['payment_terms_c']['inline_edit']='1';
$dictionary['AOS_Quotes']['fields']['payment_terms_c']['labelValue']='Payment Terms';

 

 // created: 2026-07-29 16:42:06
$dictionary['AOS_Quotes']['fields']['warranty_offered_c']['inline_edit']='1';
$dictionary['AOS_Quotes']['fields']['warranty_offered_c']['labelValue']='Warranty Offered';

 

 // created: 2026-07-29 16:39:39
$dictionary['AOS_Quotes']['fields']['valid_until_c']['inline_edit']='1';
$dictionary['AOS_Quotes']['fields']['valid_until_c']['labelValue']='Valid Until';

 

 // created: 2026-07-30 02:53:17
$dictionary['AOS_Quotes']['fields']['document_completeness_c']['inline_edit']='1';
$dictionary['AOS_Quotes']['fields']['document_completeness_c']['labelValue']='Document Completeness';

 

 // created: 2026-07-29 16:38:46
$dictionary['AOS_Quotes']['fields']['quotation_number_c']['inline_edit']='1';
$dictionary['AOS_Quotes']['fields']['quotation_number_c']['labelValue']='Quotation Number';

 

 // created: 2026-07-30 03:18:34
$dictionary['AOS_Quotes']['fields']['submission_status_c']['inline_edit']='1';
$dictionary['AOS_Quotes']['fields']['submission_status_c']['labelValue']='Submission Status';

 

 // created: 2026-07-29 16:40:42
$dictionary['AOS_Quotes']['fields']['bid_amount_c']['inline_edit']='1';
$dictionary['AOS_Quotes']['fields']['bid_amount_c']['labelValue']='Bid Amount';

 

 // created: 2026-07-30 02:56:58
$dictionary['AOS_Quotes']['fields']['evaluation_remarks_c']['inline_edit']='1';
$dictionary['AOS_Quotes']['fields']['evaluation_remarks_c']['labelValue']='Evaluation Remarks';

 

 // created: 2026-07-29 16:39:13
$dictionary['AOS_Quotes']['fields']['date_received_c']['inline_edit']='1';
$dictionary['AOS_Quotes']['fields']['date_received_c']['labelValue']='Date Received';

 

 // created: 2026-07-29 16:41:22
$dictionary['AOS_Quotes']['fields']['delivery_period_c']['inline_edit']='1';
$dictionary['AOS_Quotes']['fields']['delivery_period_c']['labelValue']='Delivery Period';

 
?>