<?php
include_once("common.php");
session_start();
$URL= $_SERVER['REQUEST_URI'];
  
 echo  $_SESSION["bsowirlessuser"];
 if($_SESSION["bsowirlessuser"] == "N")
  {
   header("Location: /partnerfeas/login.php");die();
  }
$url_components = parse_url($URL); 
parse_str($url_components['query'], $params);
$params['fid'] = !empty($params['fid']) ? $params['fid'] : "NULL";
$params['vid'] = !empty($params['vid']) ? $params['vid'] : "NULL";
$params['cid'] = !empty($params['cid']) ? $params['cid'] : "NULL";
$params['address'] = !empty($params['address']) ? $params['address'] : "NULL";
$params['mastheights'] = !empty($params['mastheights']) ? $params['mastheights'] : "NULL";
$params['masttype'] = !empty($params['masttype']) ? $params['masttype'] : "NULL";
$params['FeasibileBy'] = !empty($params['FeasibileBy']) ? $params['FeasibileBy'] : "NULL";
$params['deliverytime'] = !empty($params['deliverytime']) ? $params['deliverytime'] : "NULL";
$params['fiberdistance'] = !empty($params['fiberdistance']) ? $params['fiberdistance'] : "NULL";
$params['NonFeasibleReasons'] = !empty($params['NonFeasibleReasons']) ? $params['NonFeasibleReasons'] : "NULL";
$params['Rejection'] = !empty($params['Rejection']) ? $params['Rejection'] : "NULL";
$params['otc'] = !empty($params['otc']) ? $params['otc'] : "NULL";
$params['arc'] = !empty($params['arc']) ? $params['arc'] : "NULL";
$params['remarks'] = !empty($params['remarks']) ? $params['remarks'] : "NULL";
$params['latitude'] = !empty($params['latitude']) ? $params['latitude'] : "NULL";
$params['longitude'] = !empty($params['longitude']) ? $params['longitude'] : "NULL";
$params['subprovider'] = !empty($params['subprovider']) ? $params['subprovider'] : "NULL";
$params['fstatus'] = !empty($params['fstatus']) ? $params['fstatus'] : "NULL";
$params['vendorcity'] = !empty($params['vendorcity']) ? $params['vendorcity'] : "NULL";
$params['createdon'] = !empty($params['createdon']) ? $params['createdon'] : "NULL";
$params['lmname'] = !empty($params['lmname']) ? $params['lmname'] : "NULL"; // Added by Ayyanar
$vcustomer = new SIFY_FEASIB_VENDOR_MAPPING();      
//print_r('test3');
//$result = $vendorinfo->GetVendorCompletedDashboard($params['vid']);

//$vendorDetails = new SIFY_VENDOR_MASTER();
$result=$vcustomer->UpdateFeasibilityStatus($params['fid'],$params['vid'],$params['cid'],$params['address'],$params['mastheights'],$params['masttype'],$params['FeasibileBy'],$params['deliverytime'],$params['fiberdistance'],$params['NonFeasibleReasons'],$params['Rejection'],$params['otc'],$params['arc'],$params['remarks'],$params['latitude'],$params['longitude'],$params['subprovider'],$params['fstatus'],$params['vendorcity'],$params['createdon']);
//$vendorinfo->UpdateFeasibilityStatus($params['fid'],$params['vid'],$params['cid'],$params['address'],$params['mastheights'],$params['masttype'],$params['FeasibileBy'],$params['deliverytime'],$params['fiberdistance'],$params['NonFeasibleReasons'],$params['Rejection'],$params['otc'],$params['arc'],$params['remarks'],$params['latitude'],$params['longitude'],$params['subprovider'],$params['fstatus']);

if($params['fstatus'] == 'Wireless Feasible' || $params['fstatus'] == 'Fiber Feasible'){
  include_once('BSO_Feasibility_PDF.php');
}
//print_r($result);
?>