<?php
// created: 2026-07-30 03:43:21
$dictionary["MA_market_analysis"]["fields"]["pm_procurementrequest_ma_market_analysis_1"] = array (
  'name' => 'pm_procurementrequest_ma_market_analysis_1',
  'type' => 'link',
  'relationship' => 'pm_procurementrequest_ma_market_analysis_1',
  'source' => 'non-db',
  'module' => 'PM_ProcurementRequest',
  'bean_name' => 'PM_ProcurementRequest',
  'vname' => 'LBL_PM_PROCUREMENTREQUEST_MA_MARKET_ANALYSIS_1_FROM_PM_PROCUREMENTREQUEST_TITLE',
  'id_name' => 'pm_procure8a52request_ida',
);
$dictionary["MA_market_analysis"]["fields"]["pm_procurementrequest_ma_market_analysis_1_name"] = array (
  'name' => 'pm_procurementrequest_ma_market_analysis_1_name',
  'type' => 'relate',
  'source' => 'non-db',
  'vname' => 'LBL_PM_PROCUREMENTREQUEST_MA_MARKET_ANALYSIS_1_FROM_PM_PROCUREMENTREQUEST_TITLE',
  'save' => true,
  'id_name' => 'pm_procure8a52request_ida',
  'link' => 'pm_procurementrequest_ma_market_analysis_1',
  'table' => 'pm_procurementrequest',
  'module' => 'PM_ProcurementRequest',
  'rname' => 'name',
);
$dictionary["MA_market_analysis"]["fields"]["pm_procure8a52request_ida"] = array (
  'name' => 'pm_procure8a52request_ida',
  'type' => 'link',
  'relationship' => 'pm_procurementrequest_ma_market_analysis_1',
  'source' => 'non-db',
  'reportable' => false,
  'side' => 'right',
  'vname' => 'LBL_PM_PROCUREMENTREQUEST_MA_MARKET_ANALYSIS_1_FROM_MA_MARKET_ANALYSIS_TITLE',
);
