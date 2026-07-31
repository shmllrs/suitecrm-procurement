<?php
/**
 *
 * SugarCRM Community Edition is a customer relationship management program developed by
 * SugarCRM, Inc. Copyright (C) 2004-2013 SugarCRM Inc.
 *
 * SuiteCRM is an extension to SugarCRM Community Edition developed by SalesAgility Ltd.
 * Copyright (C) 2011 - 2018 SalesAgility Ltd.
 *
 * This program is free software; you can redistribute it and/or modify it under
 * the terms of the GNU Affero General Public License version 3 as published by the
 * Free Software Foundation with the addition of the following permission added
 * to Section 15 as permitted in Section 7(a): FOR ANY PART OF THE COVERED WORK
 * IN WHICH THE COPYRIGHT IS OWNED BY SUGARCRM, SUGARCRM DISCLAIMS THE WARRANTY
 * OF NON INFRINGEMENT OF THIRD PARTY RIGHTS.
 *
 * This program is distributed in the hope that it will be useful, but WITHOUT
 * ANY WARRANTY; without even the implied warranty of MERCHANTABILITY or FITNESS
 * FOR A PARTICULAR PURPOSE. See the GNU Affero General Public License for more
 * details.
 *
 * You should have received a copy of the GNU Affero General Public License along with
 * this program; if not, see http://www.gnu.org/licenses or write to the Free
 * Software Foundation, Inc., 51 Franklin Street, Fifth Floor, Boston, MA
 * 02110-1301 USA.
 *
 * You can contact SugarCRM, Inc. headquarters at 10050 North Wolfe Road,
 * SW2-130, Cupertino, CA 95014, USA. or at email address contact@sugarcrm.com.
 *
 * The interactive user interfaces in modified source and object code versions
 * of this program must display Appropriate Legal Notices, as required under
 * Section 5 of the GNU Affero General Public License version 3.
 *
 * In accordance with Section 7(b) of the GNU Affero General Public License version 3,
 * these Appropriate Legal Notices must retain the display of the "Powered by
 * SugarCRM" logo and "Supercharged by SuiteCRM" logo. If the display of the logos is not
 * reasonably feasible for technical reasons, the Appropriate Legal Notices must
 * display the words "Powered by SugarCRM" and "Supercharged by SuiteCRM".
 */
$relationships = array (
  'pm_request_for_quotations_created_by' => 
  array (
    'id' => '31a38ad3-28a2-48f6-be6b-938ec8a93669',
    'relationship_name' => 'pm_request_for_quotations_created_by',
    'lhs_module' => 'Users',
    'lhs_table' => 'users',
    'lhs_key' => 'id',
    'rhs_module' => 'PM_Request_for_Quotations',
    'rhs_table' => 'pm_request_for_quotations',
    'rhs_key' => 'created_by',
    'join_table' => NULL,
    'join_key_lhs' => NULL,
    'join_key_rhs' => NULL,
    'relationship_type' => 'one-to-many',
    'relationship_role_column' => NULL,
    'relationship_role_column_value' => NULL,
    'reverse' => '0',
    'deleted' => '0',
    'readonly' => true,
    'rhs_subpanel' => NULL,
    'lhs_subpanel' => NULL,
    'relationship_only' => false,
    'for_activities' => false,
    'is_custom' => false,
    'from_studio' => true,
  ),
  'pm_request_for_quotations_contacts_1' => 
  array (
    'id' => '420bfe0c-6583-4ef6-bada-8dd47782cfaa',
    'relationship_name' => 'pm_request_for_quotations_contacts_1',
    'lhs_module' => 'PM_Request_for_Quotations',
    'lhs_table' => 'pm_request_for_quotations',
    'lhs_key' => 'id',
    'rhs_module' => 'Contacts',
    'rhs_table' => 'contacts',
    'rhs_key' => 'id',
    'join_table' => 'pm_request_for_quotations_contacts_1_c',
    'join_key_lhs' => 'pm_request15b6tations_ida',
    'join_key_rhs' => 'pm_request_for_quotations_contacts_1contacts_idb',
    'relationship_type' => 'many-to-many',
    'relationship_role_column' => NULL,
    'relationship_role_column_value' => NULL,
    'reverse' => '0',
    'deleted' => '0',
    'readonly' => true,
    'rhs_subpanel' => 'default',
    'lhs_subpanel' => 'default',
    'from_studio' => true,
    'is_custom' => true,
    'relationship_only' => false,
    'for_activities' => false,
  ),
  'securitygroups_pm_request_for_quotations' => 
  array (
    'id' => '8bcff0be-91cb-4b18-ae38-eb006bde431d',
    'relationship_name' => 'securitygroups_pm_request_for_quotations',
    'lhs_module' => 'SecurityGroups',
    'lhs_table' => 'securitygroups',
    'lhs_key' => 'id',
    'rhs_module' => 'PM_Request_for_Quotations',
    'rhs_table' => 'pm_request_for_quotations',
    'rhs_key' => 'id',
    'join_table' => 'securitygroups_records',
    'join_key_lhs' => 'securitygroup_id',
    'join_key_rhs' => 'record_id',
    'relationship_type' => 'many-to-many',
    'relationship_role_column' => 'module',
    'relationship_role_column_value' => 'PM_Request_for_Quotations',
    'reverse' => '0',
    'deleted' => '0',
    'readonly' => true,
    'rhs_subpanel' => NULL,
    'lhs_subpanel' => 'default',
    'relationship_only' => false,
    'for_activities' => false,
    'is_custom' => false,
    'from_studio' => true,
  ),
  'pm_procurementrequest_pm_request_for_quotations_1' => 
  array (
    'id' => '915c417c-98a6-481d-b462-de7ba9e90fa5',
    'relationship_name' => 'pm_procurementrequest_pm_request_for_quotations_1',
    'lhs_module' => 'PM_ProcurementRequest',
    'lhs_table' => 'pm_procurementrequest',
    'lhs_key' => 'id',
    'rhs_module' => 'PM_Request_for_Quotations',
    'rhs_table' => 'pm_request_for_quotations',
    'rhs_key' => 'id',
    'join_table' => 'pm_procurementrequest_pm_request_for_quotations_1_c',
    'join_key_lhs' => 'pm_procure406erequest_ida',
    'join_key_rhs' => 'pm_procure054ftations_idb',
    'relationship_type' => 'one-to-many',
    'relationship_role_column' => NULL,
    'relationship_role_column_value' => NULL,
    'reverse' => '0',
    'deleted' => '0',
    'readonly' => true,
    'rhs_subpanel' => 'default',
    'lhs_subpanel' => NULL,
    'from_studio' => true,
    'is_custom' => true,
    'relationship_only' => false,
    'for_activities' => false,
  ),
  'pm_request_for_quotations_accounts_1' => 
  array (
    'id' => 'cb4aaa13-588a-480a-b683-f933e027fca3',
    'relationship_name' => 'pm_request_for_quotations_accounts_1',
    'lhs_module' => 'PM_Request_for_Quotations',
    'lhs_table' => 'pm_request_for_quotations',
    'lhs_key' => 'id',
    'rhs_module' => 'Accounts',
    'rhs_table' => 'accounts',
    'rhs_key' => 'id',
    'join_table' => 'pm_request_for_quotations_accounts_1_c',
    'join_key_lhs' => 'pm_requestc56dtations_ida',
    'join_key_rhs' => 'pm_request_for_quotations_accounts_1accounts_idb',
    'relationship_type' => 'many-to-many',
    'relationship_role_column' => NULL,
    'relationship_role_column_value' => NULL,
    'reverse' => '0',
    'deleted' => '0',
    'readonly' => true,
    'rhs_subpanel' => 'default',
    'lhs_subpanel' => 'default',
    'from_studio' => true,
    'is_custom' => true,
    'relationship_only' => false,
    'for_activities' => false,
  ),
  'pm_request_for_quotations_assigned_user' => 
  array (
    'id' => 'd160dbbc-032a-461b-8920-90ed92260050',
    'relationship_name' => 'pm_request_for_quotations_assigned_user',
    'lhs_module' => 'Users',
    'lhs_table' => 'users',
    'lhs_key' => 'id',
    'rhs_module' => 'PM_Request_for_Quotations',
    'rhs_table' => 'pm_request_for_quotations',
    'rhs_key' => 'assigned_user_id',
    'join_table' => NULL,
    'join_key_lhs' => NULL,
    'join_key_rhs' => NULL,
    'relationship_type' => 'one-to-many',
    'relationship_role_column' => NULL,
    'relationship_role_column_value' => NULL,
    'reverse' => '0',
    'deleted' => '0',
    'readonly' => true,
    'rhs_subpanel' => NULL,
    'lhs_subpanel' => NULL,
    'relationship_only' => false,
    'for_activities' => false,
    'is_custom' => false,
    'from_studio' => true,
  ),
  'pm_request_for_quotations_modified_user' => 
  array (
    'id' => 'db70ab79-3e23-4cd1-b35c-ad34b6dff001',
    'relationship_name' => 'pm_request_for_quotations_modified_user',
    'lhs_module' => 'Users',
    'lhs_table' => 'users',
    'lhs_key' => 'id',
    'rhs_module' => 'PM_Request_for_Quotations',
    'rhs_table' => 'pm_request_for_quotations',
    'rhs_key' => 'modified_user_id',
    'join_table' => NULL,
    'join_key_lhs' => NULL,
    'join_key_rhs' => NULL,
    'relationship_type' => 'one-to-many',
    'relationship_role_column' => NULL,
    'relationship_role_column_value' => NULL,
    'reverse' => '0',
    'deleted' => '0',
    'readonly' => true,
    'rhs_subpanel' => NULL,
    'lhs_subpanel' => NULL,
    'relationship_only' => false,
    'for_activities' => false,
    'is_custom' => false,
    'from_studio' => true,
  ),
  'pm_request_for_quotations_aos_quotes_1' => 
  array (
    'rhs_label' => 'Quotes',
    'lhs_label' => 'Requests for Quotation',
    'rhs_subpanel' => 'default',
    'lhs_module' => 'PM_Request_for_Quotations',
    'rhs_module' => 'AOS_Quotes',
    'relationship_type' => 'one-to-many',
    'readonly' => true,
    'deleted' => false,
    'relationship_only' => false,
    'for_activities' => false,
    'is_custom' => false,
    'from_studio' => true,
    'relationship_name' => 'pm_request_for_quotations_aos_quotes_1',
  ),
);