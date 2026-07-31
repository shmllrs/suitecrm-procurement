<?php 
 //WARNING: The contents of this file are auto-generated


// created: 2026-07-19 14:00:29
$dictionary["PM_Request_for_Quotations"]["fields"]["pm_request_for_quotations_accounts_1"] = array (
  'name' => 'pm_request_for_quotations_accounts_1',
  'type' => 'link',
  'relationship' => 'pm_request_for_quotations_accounts_1',
  'source' => 'non-db',
  'module' => 'Accounts',
  'bean_name' => 'Account',
  'vname' => 'LBL_PM_REQUEST_FOR_QUOTATIONS_ACCOUNTS_1_FROM_ACCOUNTS_TITLE',
);


// created: 2026-07-29 16:36:43
$dictionary["PM_Request_for_Quotations"]["fields"]["pm_request_for_quotations_aos_quotes_1"] = array (
  'name' => 'pm_request_for_quotations_aos_quotes_1',
  'type' => 'link',
  'relationship' => 'pm_request_for_quotations_aos_quotes_1',
  'source' => 'non-db',
  'module' => 'AOS_Quotes',
  'bean_name' => 'AOS_Quotes',
  'side' => 'right',
  'vname' => 'LBL_PM_REQUEST_FOR_QUOTATIONS_AOS_QUOTES_1_FROM_AOS_QUOTES_TITLE',
);


// created: 2026-07-30 04:38:35
$dictionary["PM_Request_for_Quotations"]["fields"]["de_departmentemail_pm_request_for_quotations_1"] = array (
  'name' => 'de_departmentemail_pm_request_for_quotations_1',
  'type' => 'link',
  'relationship' => 'de_departmentemail_pm_request_for_quotations_1',
  'source' => 'non-db',
  'module' => 'DE_DepartmentEmail',
  'bean_name' => 'DE_DepartmentEmail',
  'vname' => 'LBL_DE_DEPARTMENTEMAIL_PM_REQUEST_FOR_QUOTATIONS_1_FROM_DE_DEPARTMENTEMAIL_TITLE',
);


// created: 2026-07-19 14:00:55
$dictionary["PM_Request_for_Quotations"]["fields"]["pm_request_for_quotations_contacts_1"] = array (
  'name' => 'pm_request_for_quotations_contacts_1',
  'type' => 'link',
  'relationship' => 'pm_request_for_quotations_contacts_1',
  'source' => 'non-db',
  'module' => 'Contacts',
  'bean_name' => 'Contact',
  'vname' => 'LBL_PM_REQUEST_FOR_QUOTATIONS_CONTACTS_1_FROM_CONTACTS_TITLE',
);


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


 // created: 2026-07-29 14:48:34
$dictionary['PM_Request_for_Quotations']['fields']['rfq_status']['name']='rfq_status';
$dictionary['PM_Request_for_Quotations']['fields']['rfq_status']['inline_edit']=true;
$dictionary['PM_Request_for_Quotations']['fields']['rfq_status']['options']='list_rfq';
$dictionary['PM_Request_for_Quotations']['fields']['rfq_status']['merge_filter']='disabled';

 

 // created: 2026-07-29 14:44:24
$dictionary['PM_Request_for_Quotations']['fields']['date_sent_c']['inline_edit']='1';
$dictionary['PM_Request_for_Quotations']['fields']['date_sent_c']['labelValue']='Date Sent';

 

 // created: 2026-07-29 14:42:49
$dictionary['PM_Request_for_Quotations']['fields']['delivery_requirements_c']['inline_edit']='1';
$dictionary['PM_Request_for_Quotations']['fields']['delivery_requirements_c']['labelValue']='Delivery Requirements';

 

 // created: 2026-07-29 14:43:45
$dictionary['PM_Request_for_Quotations']['fields']['supplier_instructions_c']['inline_edit']='1';
$dictionary['PM_Request_for_Quotations']['fields']['supplier_instructions_c']['labelValue']='Supplier Instructions';

 

 // created: 2026-07-29 14:44:41
$dictionary['PM_Request_for_Quotations']['fields']['submission_link_c']['inline_edit']='1';
$dictionary['PM_Request_for_Quotations']['fields']['submission_link_c']['labelValue']='Submission Link';

 

 // created: 2026-07-29 14:41:33
$dictionary['PM_Request_for_Quotations']['fields']['approved_budget_c']['inline_edit']='1';
$dictionary['PM_Request_for_Quotations']['fields']['approved_budget_c']['labelValue']='Approved Budget or ABC';

 

 // created: 2026-07-29 14:43:14
$dictionary['PM_Request_for_Quotations']['fields']['required_documents_c']['inline_edit']='1';
$dictionary['PM_Request_for_Quotations']['fields']['required_documents_c']['labelValue']='Required Documents';

 

 // created: 2026-07-29 14:42:05
$dictionary['PM_Request_for_Quotations']['fields']['specifications']['name']='specifications';
$dictionary['PM_Request_for_Quotations']['fields']['specifications']['inline_edit']=true;
$dictionary['PM_Request_for_Quotations']['fields']['specifications']['merge_filter']='disabled';
$dictionary['PM_Request_for_Quotations']['fields']['specifications']['rows']='4';
$dictionary['PM_Request_for_Quotations']['fields']['specifications']['cols']='20';

 
?>