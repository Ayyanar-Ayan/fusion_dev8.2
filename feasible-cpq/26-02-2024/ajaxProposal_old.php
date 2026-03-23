<?php
############################################################################
# ORGANIZATION : SIFY TECHNOLOGIES LIMITED
# DEVELOPED BY : AROCKIA JOHNSON S
# DATE         : 01-APR-2016
# DESCRIPTION  : CPQ ( Configuration Price Quote)
# Modified By: Manikandan R
############################################################################
include_once("../common.php"); 
$usersession = HttpRequest::GetSessionParm("USER_SESSION");
$CPQ_FLOW = New CPQ_FLOW();
//Getting query params
$autoSuggest = !empty($_REQUEST["autoSuggest"]) ? trim($_REQUEST["autoSuggest"]) : '';
$cs_data = !empty($_REQUEST['isCs']) ? trim($_REQUEST['isCs']) : '';
$hash_key = !empty($_REQUEST['hash_key']) ? trim($_REQUEST['hash_key']) : '';
$checkBatch = !empty($_REQUEST['checkBatch']) ? trim($_REQUEST['checkBatch']) : '';
$action = !empty($_REQUEST['action']) ? trim($_REQUEST['action']) : '';
$ListCustomer = !empty($_REQUEST['listCustomerCity']) ? trim($_REQUEST['listCustomer']) : '';

if(isset($_REQUEST['token']) && $_REQUEST['token']=="defaultNonPrimaryAddress"){
	$cusname = str_replace("'", "", $_REQUEST['cust_name']);
	$result = DB::ExecuteQuery("SELECT ADDRESS1 as ADDR1,ADDRESS2 as ADDR2,ADDRESS3 as ADDR3,POSTAL_CODE AS PIN,CITY,SITE_CODE,SITE_USE_ID,ORG_ID,GST_NO
	FROM apps.SIFY_CPQ_CUST_ADDRESS_V@fusion2sfa where site_use_code='BILL_TO' AND 
	REPLACE(CUSTOMER_NAME,chr(39),'') ='".$cusname."' AND PRIMARY_FLAG='N' ORDER BY CITY ASC");
	
	retJson($result);
}
function retJson($data) {
    header('Content-Type: application/json');
    echo json_encode($data);
    die;
}
function resultValidation($result, $key)
{
    $sd = array();
    foreach($result as $s)
    {
        $s[$key] = replace("'","",$s[$key]);
        $s[$key] = replace('"',"",$s[$key]);
        $sd[] = $s;
    }
    return $sd;
}