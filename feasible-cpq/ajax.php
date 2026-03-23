<?php
############################################################################
# ORGANIZATION : SIFY TECHNOLOGIES LIMITED
# DEVELOPED BY : AROCKIA JOHNSON S
# DATE         : 01-APR-2016
# DESCRIPTION  : CPQ ( Configuration Price Quote)
# Modified By  : Manikandan R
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
if (!empty($ListCustomer)) {
    $batch_query = "select distinct party_id, customer_name  from apps.sify_cpq_link_details_v@fusion2sfa order by customer_name asc";
    $bres = DB::ExecuteQuery($batch_query);
    echo json_encode($bres);
    exit;
}
if (!empty($checkBatch)) {
    $oppo_id = trim($_REQUEST['oppo_id']);
    $batch_query = "SELECT NVL(MAX(BATCH_ID),0) + 1 NEXT_BATCH_ID FROM FUS_CPQ_FEAS_SEL FCFS WHERE FCFS.OPPORTUNITY_ID = '$oppo_id'";
    $bres = DB::ExecuteQuery($batch_query);
    retJson($bres);
}
if ($action == "checkBatch") {
    $oppo_id = trim($_REQUEST['oppo_id']);
    $batch_query = "SELECT NVL(MAX(BATCH_ID),0) + 1 NEXT_BATCH_ID FROM FUS_CPQ_FEAS_SEL FCFS WHERE FCFS.OPPORTUNITY_ID = '$oppo_id'";
    $bres = DB::ExecuteQuery($batch_query);
    echo json_encode(array("batch_id"=>isset($bres[0]["NEXT_BATCH_ID"])?$bres[0]["NEXT_BATCH_ID"]:"1","hash_Key"=>base_convert(microtime(false), 10, 36)));
}else if($action =="checkFeasibility")
{ 
    $is_partner = isset($_REQUEST["Is_partner"])?$_REQUEST["Is_partner"]:"N";
    if($is_partner =="Y")
    {
        $CPQ_FLOW->PartnerFetchFeasibility($cs_data); 
    }else
    {
        $CPQ_FLOW->FetchFeasibility($cs_data); 
    }
}else if($action =="getGroupsList")
{       
    $CPQ_FLOW->FetchGroupList();  
}else if($action =="getBatchList")
{       
    $CPQ_FLOW->FetchBatchList();  
}else if($action =="getBatchView")
{
    $hask_key = isset($_REQUEST["hashKey"])?$_REQUEST["hashKey"]:"";
    $batch_ID = isset($_REQUEST["batchId"])?$_REQUEST["batchId"]:"";
    $CUST_LIST = $CPQ_FLOW->GetPartyNo($hask_key); 
    $custname= isset($CUST_LIST["PARTY_NAME"])?$CUST_LIST["PARTY_NAME"]:"";
    $batch_list = $CPQ_FLOW->GetBatchlist($hask_key); 
    $party_no = isset($CUST_LIST["PARTY_NUMBER"])?$CUST_LIST["PARTY_NUMBER"]:"";
    $review = array();
    $review["hash_Key"] = $hask_key;
    $review["batch_id"] =  bc($batch_ID);
    $review["fresh"] = $party_no;
    $review["data"] = bc(json_encode(array("party_no"=>$party_no,"cust_name"=>$custname,"oppo_id"=>$batch_ID)));
    $batch_list["review"] =$review;
    echo  json_encode($batch_list);
}

else if($action =="getregions")
{
	$region_query = "select REGION_NAME from cpm_region_master where REGION_NAME not in
	('Southern-KA','Southern-KL','Southern-TN','Southern-AP','International')";
    $regions = DB::ExecuteQuery($region_query);
    
    echo  json_encode($regions);
}
else if($action =="fetchCircle")
{    
	//debugger;
	$city_names = trim($_REQUEST['s_names']);
	$customerRegion = trim($_REQUEST['region']);
	if($city_names!=''){ 
		$cond = "and  upper(FUS_STATE) like '".strtoupper($city_names)."%' ";
	}
		$city_list = "select DISTINCT UPPER(FUS_STATE) as FUS_STATE  from fus_city_state_region where FUS_REGION='".$customerRegion."' ".$cond." ORDER BY FUS_STATE ASC";
	    $citylist = DB::ExecuteQuery($city_list);
	
	
    echo  json_encode($citylist);
}
else if($action =="fetchCity")
{
	$city_names = trim($_REQUEST['c_names']);
    $state_name = trim($_REQUEST['state_name']);
	if($city_names!=''){
		
		$cond = "and upper(FUS_CITY) like '".strtoupper($city_names)."%'";
	}
	$city_list = "select DISTINCT UPPER(FUS_CITY) AS FUS_CITY from fus_city_state_region where upper(FUS_STATE) = '".$state_name."' ".$cond."ORDER BY FUS_CITY ASC"; 
	$citylist = DB::ExecuteQuery($city_list);
	
    echo  json_encode($citylist);
}
else if($action =="fetchFacilities")
{
	$facilities_names = trim($_REQUEST['facilities_names']);
	$city_name = trim($_REQUEST['city_name']);
	if($facilities_names!=''){ 
		$cond = " and b.facilityid like '".$facilities_names."%'";
	}
	
	$facilities_list = "select distinct (b.facilityid || ' (' || a.node_name || ')') faci_id,pt.pop_type_name from cpm.cpm_node_master a, cpm.cpm_pop_master b,cpm.cpm_city_master c,cpm.cpm_pop_type_master pt where a.node_id = b.node_id and c.city_id = a.city_id and b.pop_type_id = pt.pop_type_id and b.pop_type_id = 4 and upper(c.city_name) = '".$city_name."' ".$cond."";
	$facilitieslist = DB::ExecuteQuery($facilities_list);
    echo  json_encode($facilitieslist);
}
else if($action =="fetchAddress")
{
	$facilities_Id = trim($_REQUEST['facility_id']);
	$city_name = trim($_REQUEST['city_name']);
	if($facilities_Id!=''){ 
		$cond = " and (b.facilityid || ' (' || a.node_name || ')') = '".$facilities_Id."'";
	}
	
	$facilities_list = " 
	SELECT DISTINCT ADDRESS1 || ', ' || ADDRESS2 || ', ' || ADDRESS3 as address
	FROM cpm.cpm_node_master a, cpm.cpm_pop_master b, cpm.cpm_city_master c
	WHERE a.node_id = b.node_id
	AND c.city_id = a.city_id
	and upper(c.city_name) = '".$city_name."' ".$cond."";
	$facilitieslist = DB::ExecuteQuery($facilities_list);
    echo  json_encode($facilitieslist[0]);
}
else if($action =="fetchAllData")
{
	$feasibility_Id = trim($_REQUEST['feasibility_Id']);
	if($feasibility_Id!=''){ 
		$cond = " where ffec_id  ='".$feasibility_Id."'";
	}
	$facilities_list = "select * from fus_feas_edge_conn ".$cond."";
	$feasibilitylist = DB::ExecuteQuery($facilities_list);
    echo  json_encode($feasibilitylist);
}
else if($action =="fetchsAllSpacePower")
{

	$feasibility_Id = trim($_REQUEST['feasibility_Id']);
	if($feasibility_Id!=''){ 
		$cond = " where ffec_id  ='".$feasibility_Id."'";
	}
	$facilities_list = "select RACK_SPECIFICATIONS,FCF_FEASIBILITY_ID,FFEC_CUST_NAME,FFEC_OPPO_ID,FFEC_RACK_SIZE_U,FFEC_SITE_NAME,TO_CHAR(FFEC_CREATED_ON, 'YYYY-MM-DD HH24:MI:SS') as FFEC_CREATED_ON,FFEC_CREATED_BY,FFEC_SPACE_NAME as Facility_Id,FFEC_RACKREQUIRED_NO,FFEC_POWER,FFEC_POWER_DUAL_SOURCE,
	FFEC_VAS_ACCESS,FFCF_VAS_ACCESS_TYPES, FFEC_REMOTE_HAND_SUPPORT,
	FFEC_SALES_REMARKS,FFEC_VAS_RHS,fcf_feasibility_id,FFEC_FLOW_STATUS,FFEC_CITY,FFEC_STATE,FFEC_REGION,FFEC_HEIGHT,FFEC_DEPTH,FFEC_WIDTH,FFEC_RACK_SIZE_TYPE,FFEC_PHONE_NUMNER,FFEC_ADDRESS from fus_feas_edge_conn ".$cond."";
	$feasibilitylist = DB::ExecuteQuery($facilities_list);
    echo  json_encode($feasibilitylist);
}
else if($action =="fetchData")
{

	$feasibility_Id = trim($_REQUEST['feasibility_Id']);
	if($feasibility_Id!=''){ 
		$cond = " where ffec_id  ='".$feasibility_Id."'";
	}
	$facilities_list = "select FFEC_RACK_SIZE_U,FFEC_SITE_NAME,FFEC_SPACE_NAME as Facility_Id,FFEC_RACKREQUIRED_NO,FFEC_POWER,FFEC_POWER_DUAL_SOURCE,
	FFEC_VAS_ACCESS, FFEC_REMOTE_HAND_SUPPORT,TO_CHAR(FFEC_CREATED_ON, 'YYYY-MM-DD HH24:MI:SS') as FFEC_CREATED_ON,FFEC_CREATED_BY,
	FFEC_SALES_REMARKS,FFEC_VAS_RHS,fcf_feasibility_id,FFEC_FLOW_STATUS,FFEC_CITY,FFEC_STATE,FFEC_REGION ,FFEC_HEIGHT,FFEC_DEPTH,FFEC_WIDTH,FFEC_RACK_SIZE_TYPE,FFEC_PHONE_NUMNER,FFEC_ADDRESS from fus_feas_edge_conn ".$cond."";
	$feasibilitylist = DB::ExecuteQuery($facilities_list);
    echo  json_encode($feasibilitylist);
}

if (!empty($autoSuggest)) {
    $cust_d = trim($_REQUEST['term']);
    $cust_req = $cust_d;
    $companies = array();
    $cust = strtoupper($cust_req); 
    echo $CPQ_FLOW->CPQCustomerMaster($cust); 
    exit;     
}


if (!empty($autoSuggestCustAcc)) {
    $cust_d = trim($_REQUEST['term']);
    $cust_req = $cust_d;
    $companies = array();
    $cust = strtoupper($cust_req); 
    echo $CPQ_FLOW->CPQCustomerMasterOscAcc($cust); 
    exit;     
}

if (!empty($stateSearch)) {
    $term = trim($_REQUEST['term']);
	$result =  DB::ExecuteQuery("select distinct o.STATE FUS_STATE
  from oracle_tap_city_v o, fus_city_state_region f
 where upper(o.STATE) = upper(f.fus_state) and upper(f.fus_state) like '".strtoupper($term)."%'
 order by FUS_STATE asc");
 
 echo json_encode($result);
    exit;     
}

if (!empty($citySearch)) {
    $term = trim($_REQUEST['term']);
	$state = trim($_REQUEST['state']);
	if($term != '' && $state !=''){
	$result =  DB::ExecuteQuery("select distinct o.CITY FUS_CITY
  from oracle_tap_city_v o, fus_city_state_region f
 where upper(o.CITY) = upper(f.fus_city)
   and upper(state) = '".strtoupper($state)."' and upper(city) like '".strtoupper($term)."%'
 order by FUS_CITY asc");
 
 echo json_encode($result);
    exit;     }
}

if (!empty($pincodeSearch)) {
    $term = trim($_REQUEST['term']);
	$state = trim($_REQUEST['state']);
	if($term != '' && $state !=''){
	$result =  DB::ExecuteQuery("select * from ccoss.tapcity_pincode_master c where upper(c.state) = '".strtoupper($state)."' and c.pincode like '".$term."%'
 order by c.pincode asc");
 
 echo json_encode($result);
    exit;     }
}

if(!empty($getCustomerAddress)){
	$result =  DB::ExecuteQuery("select * from fus_sify_cust_address");
 
 echo json_encode($result);
    exit; 
}


if (!empty($cs_data)) {
    $CPQ_FLOW->FetchFeasibility($cs_data); 
}

if (!empty($hash_key)) {
    $sql = "SELECT LINK_TYPE_PRI,LINK_TYPE_SEC,LINK_TYPE_TERR,FEASIBILITY_ID,HASH_KEY,FCFS_ID,LASTMILE,LL_BSO FROM FUS_CPQ_FEAS_SEL WHERE HASH_KEY = '$hash_key'";
    $res = DB::ExecuteQuery($sql);
    $all_id = array();
    foreach ($res as $sel) {
        $link_type = ($sel['LINK_TYPE_PRI'] === '1') ? 'LINK_TYPE_PRI' : (($sel['LINK_TYPE_SEC'] === '1') ? 'LINK_TYPE_SEC' : 'LINK_TYPE_TERR');
        $all_id[$sel['LASTMILE']][] = array('FEASIBILITY_ID' => $sel['FEASIBILITY_ID'], 'LINK_TYPE' => $link_type, 'BSO' => $sel['LL_BSO']);
    }
    retJson($all_id);
}
if(isset($_REQUEST['token']) && $_REQUEST['token']=="defaultPrimaryAddress"){
	$result = DB::ExecuteQuery("SELECT ADDRESS1 as ADDR1,ADDRESS2 as ADDR2,ADDRESS3 as ADDR3,POSTAL_CODE AS PIN,CITY,SITE_CODE,SITE_USE_ID,ORG_ID,GST_NO
	FROM apps.SIFY_CPQ_CUST_ADDRESS_V@fusion2sfa where site_use_code='BILL_TO' AND ACCOUNT_NUMBER='".$_REQUEST['cust_no']."' AND PRIMARY_FLAG='Y'");
	
	retJson($result);
}

if(isset($_REQUEST['token']) && $_REQUEST['token']=="getSiteDetails"){
	if($_REQUEST['type']=="from_feasibility"){
		$ret_res = DB::ExecuteQuery("select rc.fcrc_cust_name customer_name, f.fcf_address1 addr1, f.fcf_address2 addr2,
f.fcf_address3 addr3, f.fcf_city city,f.FCF_PIN AS PIN from Fus_Conn_Req_Cust rc join fus_conn_feasibility f
on rc.fcrc_id = f.fcrc_id
where f.fcf_status='Y' and rc.fcrc_cust_name = '".$_REQUEST['cust_name']."' and regexp_like(f.fcf_city,'".$_REQUEST['city']."','i')");
	}else{
		$ret_res = DB::ExecuteQuery("SELECT ADDRESS1 as ADDR1,ADDRESS2 as ADDR2,ADDRESS3 as ADDR3,POSTAL_CODE AS PIN,CITY,SITE_CODE,SITE_USE_ID FROM apps.SIFY_CPQ_CUST_ADDRESS_V@fusion2sfa where site_use_code='BILL_TO' AND CUSTOMER_NAME='".$_REQUEST['cust_name']."' and regexp_like(CITY,'".$_REQUEST['city']."','i') AND PRIMARY_FLAG='N' order by primary_flag desc, CITY ASC"); 
	}
	retJson($ret_res);
}

if(isset($_REQUEST['token']) && $_REQUEST['token']=="getSitecodeFromFeasibility"){
	$city = trim($_REQUEST['city']);
	include_once("classes/class.sitecode.php");
	$siteObj = new sitecode();
	
	$SITECODE_UPDATE = $siteObj->getUniqueSiteCode($city);
	
	$SITECODE_UPDATE = array("SITECODE_UPDATE"=>$SITECODE_UPDATE);
	retJson($SITECODE_UPDATE);
}

if(isset($_REQUEST['token']) && $_REQUEST['token']=="siteCodeUniqueCheck"){
	$billOrShip = '';
	$sc = '';
	if(isset($_REQUEST['sh_sc']) && !empty($_REQUEST['sh_sc'])){
		$sc = trim($_REQUEST['sh_sc']);
		$billOrShip = 'SHIP_TO';
	}
	
	if(isset($_REQUEST['bt_sc']) && !empty($_REQUEST['bt_sc'])){
		$sc = trim($_REQUEST['bt_sc']);
		$billOrShip = 'BILL_TO';
	}
	
	$SelectQry  = DB::ExecuteQuery("SELECT * from apps.SIFY_CPQ_CUST_ADDRESS_V@fusion2sfa WHERE SITE_USE_CODE = '".$billOrShip."' AND SITE_CODE = '".$sc."'");
	
	$return  =  array();
	if(count($SelectQry)==0){
		$return = array("data"=>"available");
	}else{
		$return = array("data"=>"duplicate");
	}
	retJson($return);
}

if(isset($_REQUEST['search'])){
	$search = trim($_REQUEST['search']);
}
//For searching and cleaning up the address
if (!empty($search)) {
	$where = '';
	if (isset($_REQUEST['batch_id']) && !empty($_REQUEST['batch_id'])) {
		$where .= " BATCH_ID = '" . $_REQUEST['batch_id'] . "'";
	}
	if (isset($_REQUEST['ref_id']) && !empty($_REQUEST['ref_id'])) {
		if(!$where)
			$where .= " REF_ID = '" . $_REQUEST['ref_id'] . "'";
		else
			$where .= " AND REF_ID = '" . $_REQUEST['ref_id'] . "'";
	}
	
	include_once("classes/class.sitecode.php");
	$siteObj = new sitecode();
	
	if(isset($_REQUEST['p2p_ref_id']) && empty($_REQUEST['p2p_ref_id'])){
		$ret_res = $siteObj->ShipToAddress($where);
	}else{
		$ret_res = $siteObj->getP2PAddress(trim($_REQUEST['p2p_ref_id']));
	}
	
	if(count($ret_res)>0){
		foreach($ret_res AS $address){
		  $city = $address['CITY'];
		  $SITECODE = $address['SITECODE'];
		  $FCFS_ID = $address['FCFS_ID'];
		  if(empty($SITECODE)){
			$SITECODE_UPDATE = $siteObj->getUniqueSiteCode($city);
							
			$UpdateSiteCode = DB::ExecuteNonQuery("UPDATE FUS_CPQ_FEAS_SEL set SITECODE='".$SITECODE_UPDATE."' WHERE FCFS_ID= ".$FCFS_ID." AND CITY = '".$city."'");
		  }
		}
		
		if(isset($_REQUEST['p2p_ref_id']) && empty($_REQUEST['p2p_ref_id'])){
			$ret_res = $siteObj->ShipToAddress($where);
		}else{
			$ret_res = $siteObj->getP2PAddress(trim($_REQUEST['p2p_ref_id']));
		}
		$responseForTapCity = $siteObj->TapCityDetails();
		$ret_res = array("ret_res"=>$ret_res,"responseForTapCity"=>$responseForTapCity);
	}		
	retJson($ret_res);
}

if(isset($_REQUEST['site_code_check'])){
	$site_code_check = trim($_REQUEST['site_code_check']);
}
if (!empty($site_code_check)) {
    $sc_feas_id = trim($_REQUEST['sc_feas_id']);
    $sc = trim($_REQUEST['sc']);
    $sitecode_chk_qry = "select count(1) cnt
                                from apps.sify_cpq_location_check_v@fusion2sfa clc
                                join fus_conn_feasibility feas
                                      on clc.party_number = feas.fcf_party_number
                               where clc.location = '$sc'
                                 and feas.fcf_feasibility_id= '$sc_feas_id'";
    $res_sc_qry = DB::ExecuteQuery($sitecode_chk_qry);
    $ret = ((int) $res_sc_qry[0]['CNT'] === 0) ? array('result' => true) : array('result' => false);
    retJson($ret);
}
if((isset($_REQUEST['token']) && $_REQUEST['token'] =='gstnumber_list') && isset($_REQUEST['gstcity']) && isset($_REQUEST['gstaccno'])){ 
	 $query="select scgm.SCGM_GST_NO from SIFY_CUST_GST_MASTER scgm inner join sify_cust_gst_state_master scgs on scgs.SCGSM_ID=scgm.SCGM_STATE where upper(scgs.scgsm_name) in (
	 	select   distinct(case when upper(a.DESCRIPTION)  = upper('Jammu & Kashmir') then 'JAMMU AND KASHMIR' else upper(a.DESCRIPTION) end) as STATE 
FROM APPS.FND_LOOKUP_VALUES@fusion2sfa A where A.LOOKUP_TYPE = 'TAP_CITY'  and upper(a.LOOKUP_CODE) 
	like '".trim(strtoupper($_REQUEST['gstcity']))."' AND ROWNUM < 2 
	 ) AND upper(scgm.SCGM_CUSTOMER_CODE) like '".trim(strtoupper($_REQUEST['gstaccno']))."' And scgm.SCGM_STATUS='Y' AND scgs.SCGSM_STATUS='Y'";
	$gstselectrow=DB::ExecuteQuery($query);
	if($_REQUEST['opthtml']=='1'){
		$gstselectoption="<option value=''>select GST NO</option>";
		if(count($gstselectrow)>0 && is_array($gstselectrow))
		{
		  foreach($gstselectrow as $gstkey=>$gstvalue){
			  $gstselected='';
			  if(count($gstselectrow)==1){
				   $gstselected='selected=selected';
			   }
			 $gstselectoption.='<option '.$gstselected.' value="'.$gstvalue['SCGM_GST_NO'].'">'.$gstvalue['SCGM_GST_NO'].'</option>'; 
		  }
		}
		else{
			$gstselected='';
			$gstselectoption.='<option value="UNREGISTERED">Un-registered</option>';
		}
		retJson(array('msg'=>$gstselectoption,'status'=>'1'));
	}
	else{
		retJson($gstselectrow);
	}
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
if(isset($_REQUEST['token']) && $_REQUEST['token']=="insertAddressALL"){
error_reporting(0);
ini_set('display_errors', 1);
$all = $_POST;

/* echo '<pre>';
print_r(array_keys($all));
exit; */
// include_once("classes/class.common.constrain.php");
// $Obj = new common();
// $Obj->writeLog('Sitecode creation starts by '.$usersession->UserLogin.'','ajax.php',json_encode($all));
if (!empty($all['feas_id'])){
	$Error = '';
	$i=0;
    foreach ($all['feas_id'] as $feas_id) {
		$i++;
		$sc = '';
		$b_sitecode = '';
		$b_bill_to = '';
		$same_as_ship_to = 'N';
		
		$user_login = $usersession->UserLogin;

        $addr1 = oracleaddslashes($all['ADDRESS1'][$feas_id]);
        $addr2 = oracleaddslashes($all['ADDRESS2'][$feas_id]);
        $addr3 = oracleaddslashes($all['ADDRESS3'][$feas_id]);
		
		$b_addr1 = oracleaddslashes($all['B_ADDRESS1'][$feas_id]);
		$b_addr2 = oracleaddslashes($all['B_ADDRESS2'][$feas_id]);
		$b_addr3 = oracleaddslashes($all['B_ADDRESS3'][$feas_id]);
		$gstnumber = oracleaddslashes($all['gstnumber'][$feas_id]);
		$FSTATE = oracleaddslashes($all['FSTATE'][$feas_id]);
		$customer_acc_no = oracleaddslashes($all['customer_acc_no']);
		
		$CITY = oracleaddslashes($all['CITY'][$feas_id]);
		//$STATE = oracleaddslashes($all['STATE'][$feas_id]);
		$PIN = oracleaddslashes($all['PIN'][$feas_id]);
		
		$b_city = oracleaddslashes($all['b_city'][$feas_id]);
		$b_pincode = oracleaddslashes($all['b_pincode'][$feas_id]);
		
		if(!empty($all['b_sitecode'][$feas_id]))
			$b_sitecode = oracleaddslashes($all['b_sitecode'][$feas_id]);

		if(!empty($all['b_bill_to'][$feas_id]) && $all['b_bill_to'][$feas_id]!='null')
			$b_bill_to = oracleaddslashes($all['b_bill_to'][$feas_id]);
		
		if(!empty($all['same_as_ship_to'][$feas_id]))
			$same_as_ship_to = oracleaddslashes($all['same_as_ship_to'][$feas_id]);
		
        if(!empty($all['SC'][$feas_id]))
			$sc = oracleaddslashes($all['SC'][$feas_id]);
		if($gstnumber=='UNREGISTERED'){
			$FCFS_GST_FLAG ='NO';
		}
		else{
			$FCFS_GST_FLAG ='YES';
		}
		
		$user_login = $usersession->UserLogin;
		

        $insertLog = "INSERT INTO FUS_CPQ_FEAS_SEL_LOG
              (
                  fcfs_id, feasibility_id, opportunity_id, address1, address2, address3, city, bandwidth, interface, activity,
                  wsg_tower_height, wsg_tower_type, wsg_tower_model, wsg_fibre_length, fibre_total_km, fibre_total_opex,
                  fibre_total_capex, ll_bso, ll_total_otc, ll_total_arc, created_by, created_on, modified_by, modified_on,
                  status, pin, lastmile, link_type_pri, link_type_sec, link_type_terr, hash_key, party_number, batch_id,
                  sitecode, local_bandwidth, bill_addr1, bill_addr2, bill_addr3, is_vas, vas_type, pri_link_id, party_id,
                  ship_to_id, bill_to_id, bill_city, bill_pin, bill_site_code, ship_bill_addr_same_status, port_bw, local_bw,
                  is_partner, dc_model, dc_location, feas_bucket, bdm_status, r12_party_id, r12_party_number, r12_ship_to_id,
                  r12_bill_to_id, fcfs_gst_no, cust_no, r12_billto_revert, r12_shipto_revert, fcfs_gst_flag, state, updatestatus,
                  bso_name, feas_opt_lastmail, capex, opex, service_provider, hand_off_via, hand_off_pop, bdm_approved_by,
                  bdm_approved_on, hub_spoke, fcfs_delv_date, fcfs_feas_verified, type, sdwan_ref_id, opportunity_no, remarks,
                  site_created_date, site_created_by, bill_state, Changed_date, changed_by
              )(
              SELECT
                  fcfs_id, feasibility_id, opportunity_id, address1, address2, address3, city, bandwidth, interface, activity,
                  wsg_tower_height, wsg_tower_type, wsg_tower_model, wsg_fibre_length, fibre_total_km, fibre_total_opex,
                  fibre_total_capex, ll_bso, ll_total_otc, ll_total_arc, created_by, created_on, modified_by, modified_on,
                  status, pin, lastmile, link_type_pri, link_type_sec, link_type_terr, hash_key, party_number, batch_id,
                  sitecode, local_bandwidth, bill_addr1, bill_addr2, bill_addr3, is_vas, vas_type, pri_link_id, party_id,
                  ship_to_id, bill_to_id, bill_city, bill_pin, bill_site_code, ship_bill_addr_same_status, port_bw, local_bw,
                  is_partner, dc_model, dc_location, feas_bucket, bdm_status, r12_party_id, r12_party_number, r12_ship_to_id,
                  r12_bill_to_id, fcfs_gst_no, cust_no, r12_billto_revert, r12_shipto_revert, fcfs_gst_flag, state, updatestatus,
                  bso_name, feas_opt_lastmail, capex, opex, service_provider, hand_off_via, hand_off_pop, bdm_approved_by,
                  bdm_approved_on, hub_spoke, fcfs_delv_date, fcfs_feas_verified, type, sdwan_ref_id, opportunity_no, remarks,
                  site_created_date, site_created_by, bill_state, SYSDATE, '$user_login'
              FROM
                  FUS_CPQ_FEAS_SEL
              WHERE
                  FCFS_ID = $feas_id)";
				 
				  $insertedLogs = DB::ExecuteNonQuery($insertLog);
		
		
					if (preg_match('/[a-zA-Z]/', $b_pincode)) {
						// If pincode has alphabets, move it to address3 and nullify pincode
						$b_addr3 .= ' ' . $b_pincode;
						$b_pincode = null;
					}
					if($b_pincode == '-'){
						$b_pincode = '';
					}

					
		//CPQ Table update 
       $sel_update = "UPDATE FUS_CPQ_FEAS_SEL FCFS
					SET 
					FCFS.ADDRESS1 = '$addr1', 
					FCFS.ADDRESS2 = '$addr2',      
					FCFS.ADDRESS3 = '$addr3', 
					FCFS.CITY = '$CITY',
					FCFS.PIN = '$PIN',
					FCFS.SITECODE = '$sc',
					FCFS.BILL_ADDR1 = '$b_addr1',
					FCFS.BILL_ADDR2 = '$b_addr2',
					FCFS.BILL_ADDR3 = '$b_addr3',
					FCFS.BILL_TO_ID = '$b_bill_to',
					FCFS.BILL_CITY = '$b_city',
					FCFS.BILL_PIN = '$b_pincode',
					FCFS.BILL_SITE_CODE = '$b_sitecode',
					FCFS.ship_bill_addr_same_status = '$same_as_ship_to',
					FCFS.FCFS_GST_NO = '$gstnumber',
					FCFS.CUST_NO = $customer_acc_no,
					FCFS.FCFS_GST_FLAG='$FCFS_GST_FLAG',
					FCFS.STATE='$FSTATE',
					FCFS.SITE_CREATED_BY='$user_login',
					FCFS.SITE_CREATED_DATE = sysdate,
					FCFS.UPDATESTATUS='Y'
					WHERE FCFS.FCFS_ID = '$feas_id'";
					
        $success = DB::ExecuteNonQuery($sel_update);
		if(!$success){
			$Error .= $i.'.'.$sc.' has been not updated <br>'; 
		}else{
			$Error .= $i.'.'.$sc.' has been updated <br>'; 
		}
		
		// $Obj->writeLog('Sitecode creation ENDs','ajax.php',json_encode(array("success"=>$success)));
    }
    flash::add('_success', "<br>".$Error, 5000);
} else {
	// $Obj->writeLog('Sitecode creation ENDs','ajax.php',json_encode(array("fail"=>'fail')));
    flash::add('_error', 'Sorry there was an error while updating the address details', 5000);
}
	
	echo json_encode(array("msg"=>"success"));
	exit;
	
}
if(isset($_REQUEST['token']) && $_REQUEST['token']=="insertAddress"){
		/* echo '<pre>';
		print_r($_REQUEST);
		exit;
		$feas_id = oracleaddslashes($_REQUEST['FCFS_ID']);
		$addr1 = oracleaddslashes($_REQUEST['ADDRESS1']);
        $addr2 = oracleaddslashes($_REQUEST['ADDRESS2']);
        $addr3 = oracleaddslashes($_REQUEST['ADDRESS3']);
		
		$b_addr1 = oracleaddslashes($_REQUEST['B_ADDRESS1']);
		$b_addr2 = oracleaddslashes($_REQUEST['B_ADDRESS2']);
		$b_addr3 = oracleaddslashes($_REQUEST['B_ADDRESS3']);
		
		$CITY = oracleaddslashes($_REQUEST['CITY']);
		 
		$PIN = oracleaddslashes($_REQUEST['PIN']);
		
		$b_city = oracleaddslashes($_REQUEST['b_city']);
		$b_pincode = oracleaddslashes($_REQUEST['b_pincode']);
		$b_bill_to='';
		if(!empty($_REQUEST['b_sitecode']))
			$b_sitecode = strtoupper(oracleaddslashes($_REQUEST['b_sitecode']));

		if(!empty($_REQUEST['b_bill_to']) && $_REQUEST['b_bill_to']!='null')
			$b_bill_to = oracleaddslashes($_REQUEST['b_bill_to']);
		
		if(!empty($_REQUEST['same_as_ship_to']))
			$same_as_ship_to = oracleaddslashes($_REQUEST['same_as_ship_to']);
		
        if(!empty($_REQUEST['SC']))
			$sc = strtoupper(oracleaddslashes($_REQUEST['SC']));
			
        
		//CPQ Table update 
       $sel_update = "UPDATE FUS_CPQ_FEAS_SEL FCFS
					SET 
					FCFS.ADDRESS1 = '$addr1', 
					FCFS.ADDRESS2 = '$addr2', 
					FCFS.ADDRESS3 = '$addr3', 
					FCFS.CITY = '$CITY',
					FCFS.PIN = '$PIN',
					FCFS.SITECODE = '$sc',
					FCFS.BILL_ADDR1 = '$b_addr1',
					FCFS.BILL_ADDR2 = '$b_addr2',
					FCFS.BILL_ADDR3 = '$b_addr3',
					FCFS.BILL_TO_ID = '$b_bill_to',
					FCFS.BILL_CITY = '$b_city',
					FCFS.BILL_PIN = '$b_pincode',
					FCFS.BILL_SITE_CODE = '$b_sitecode',
					FCFS.ship_bill_addr_same_status = '$same_as_ship_to'
					WHERE FCFS.FCFS_ID = '$feas_id'";
				
				
				
				
				
        $success = DB::ExecuteNonQuery($sel_update);
		if($success){
			echo json_encode(array("msg"=>"success"));
			exit;
		}else{
			echo json_encode(array("msg"=>"error"));
			exit;
		} */

error_reporting(0);
$all = $_POST;
// include_once("classes/class.common.constrain.php");
// $Obj = new common();
// $Obj->writeLog('Sitecode SAVE starts by '.$usersession->UserLogin.'','ajax.php',json_encode($all));
if (!empty($all['feas_id'])){
		
		$sc = '';
		$b_sitecode = '';
		$b_bill_to = '';
		$same_as_ship_to = 'N';
		$addr1 = oracleaddslashes($all['ADDRESS1']);
        $addr2 = oracleaddslashes($all['ADDRESS2']);
        $addr3 = oracleaddslashes($all['ADDRESS3']);
		$b_addr1 = oracleaddslashes($all['B_ADDRESS1']);
		$b_addr2 = oracleaddslashes($all['B_ADDRESS2']);
		$b_addr3 = oracleaddslashes($all['B_ADDRESS3']);
		$gstnumber = oracleaddslashes($all['gstnumber']);
		$FSTATE = oracleaddslashes($all['FSTATE']);
		$customer_acc_no = oracleaddslashes($all['customer_acc_no']);
		$CITY = oracleaddslashes($all['CITY']);
		//$STATE = oracleaddslashes($all['STATE']);
		$PIN = oracleaddslashes($all['PIN']);
		
		$b_city = oracleaddslashes($all['b_city']);
		$b_pincode = oracleaddslashes($all['b_pincode']);
		
		if(!empty($all['b_sitecode']))
			$b_sitecode = oracleaddslashes($all['b_sitecode']);

		if(!empty($all['b_bill_to']) && $all['b_bill_to']!='null')
			$b_bill_to = oracleaddslashes($all['b_bill_to']);
		
		if(!empty($all['same_as_ship_to']))
			$same_as_ship_to = oracleaddslashes($all['same_as_ship_to']);
		
        if(!empty($all['SC']))
			$sc = oracleaddslashes($all['SC']);
		if($gstnumber=='UNREGISTERED'){
			$FCFS_GST_FLAG ='NO';
		}
		else{
			$FCFS_GST_FLAG ='YES';
		}
        $feas_id=trim($all['feas_id']);
		//CPQ Table update 
        $sel_update = "UPDATE FUS_CPQ_FEAS_SEL FCFS
					SET 
					FCFS.ADDRESS1 = '$addr1', 
					FCFS.ADDRESS2 = '$addr2', 
					FCFS.ADDRESS3 = '$addr3', 
					FCFS.CITY = '$CITY',
					FCFS.PIN = '$PIN',
					FCFS.SITECODE = '$sc',
					FCFS.BILL_ADDR1 = '$b_addr1',
					FCFS.BILL_ADDR2 = '$b_addr2',
					FCFS.BILL_ADDR3 = '$b_addr3',
					FCFS.BILL_TO_ID = '$b_bill_to',
					FCFS.BILL_CITY = '$b_city',
					FCFS.BILL_PIN = '$b_pincode',
					FCFS.BILL_SITE_CODE = '$b_sitecode',
					FCFS.ship_bill_addr_same_status = '$same_as_ship_to',
					FCFS.FCFS_GST_NO = '$gstnumber',
					FCFS.CUST_NO = $customer_acc_no,
					FCFS.FCFS_GST_FLAG='$FCFS_GST_FLAG',
					FCFS.STATE='$FSTATE'
					WHERE FCFS.FCFS_ID = '$feas_id'";
					
        $success = DB::ExecuteNonQuery($sel_update);
		if($success){
			echo json_encode(array("msg"=>"success"));
			// $Obj->writeLog('Sitecode SAVE ENDs','ajax.php',json_encode(array("success"=>$success)));
			exit;
		}else{
			echo json_encode(array("msg"=>"error"));
			// $Obj->writeLog('Sitecode SAVE ENDs','ajax.php',json_encode(array("fail"=>'fail')));
			exit;
		}
	}
	else{
		echo json_encode(array("msg"=>"error"));
		exit;
	}
}

//Addded by Victor - Feasibility search

	if ($action == "getFeasibility") {
		$fID = trim($_REQUEST['feas_id']);
		$feas_query = "select f.fcf_address1 || ' ' || f.fcf_address2 || ' ' || f.fcf_address3 address,
           f.fcf_city city,
           f.fcf_provision_type activity,f.fcf_port_bw || '-' || initcap(f.fcf_port_bw_type) as bw,
           f.fcf_feasibility_id FEASIBILITY_ID,
           f.fcf_localloop_type,
           f.fcf_link_type,
           case when fcf_localloop_type = 'Wireless' then (select fcfb_wireless_option from fus_conn_fto_bb where fcf_feasibility_id = '$fID')
		 when fcf_localloop_type = 'Fiber' then (select fcff_fibre_selection from fus_conn_fto_fiber where fcf_feasibility_id = '$fID')
		 when fcf_localloop_type = 'Leased Line' then (select fcfl_feasible_status from fus_conn_fto_ll where fcf_feasibility_id = '$fID')  
		 else '-'
		END fto_status,
		case when fcf_localloop_type = 'Wireless' then (select to_char(fcfb_created_on,'DD-MON-YYYY') from fus_conn_fto_bb where fcf_feasibility_id = '$fID')
		 when fcf_localloop_type = 'Fiber' then (select to_char(fcff_created_on,'DD-MON-YYYY') from fus_conn_fto_fiber where fcf_feasibility_id = '$fID')
		 when fcf_localloop_type = 'Leased Line' then (select to_char(fcfl_created_on,'DD-MON-YYYY') from fus_conn_fto_ll where fcf_feasibility_id = '$fID')  
		END fto_created_on, 
          case when (TO_DATE(sysdate, 'DD-MM-YY') - TO_DATE(fcf_created_on, 'DD-MM-YY') ) > 90 then 'Expired'
               else 'Active'
          END as Status,
          case when fcf_link_id is null then '-'
               else fcf_link_id
          END link_id,
		  to_char(f.fcf_created_on,'DD-MON-YYYY') fcf_created_on,
          c.fcrc_cust_name,
          c.fcrc_cust_id
      from fus_conn_feasibility f
      left join fus_conn_req_cust c
       on c.fcrc_id = f.fcrc_id 
     where f.fcf_feasibility_id= '$fID'";
	 
	 $cpq_query = "select 
	   fcfs.address1 || ',' || fcfs.address2 || ',' || fcfs.address3 address, 
	   fcfs.sitecode,
       fcfs.bill_site_code,
       fcfb.batch_id,
       fcfb.port_bw,
       fcfb.wsg_tower_height,
       case when fcfb.wsg_tower_type='PWT' then 'Pole/Wall/Tripod' else 'Tower' end wsg_tower_type,
       fcfb.fibre_total_km,
       fcfb.fibre_total_opex,
       fcfb.fibre_total_capex,
       fcfb.ll_bso,
       fcfb.ll_total_otc,
       fcfb.ll_total_arc,
       fcfs.interface,
       fcfs.activity,
       fcfs.lastmile,       
       fcfs.is_vas,
       fcfs.vas_type,      
       fcfb.ref_id,
       fcfb.cnt,
       fcfbl.fcfbl_status,
	   case when  (fcfbl.fcfbl_status is null and fcfs.bdm_status = 'P')  then 'Pending for BDM Approval'
          when  (fcfbl.fcfbl_status is null and fcfs.bdm_status = 'Y')  then 'Pending for Group(Ref-Id) creation'
          when  (fcfbl.fcfbl_status is null and fcfs.bdm_status = 'N')  then 'Pending for Approval submisson to BDM'  
          when  (fcfbl.fcfbl_status = 'Y' and fcfb.status is null) then 'Pending for Order creation'
          when fcfb.status = 'L' then 'Locked in CPQ'  
       end lock_status,
       case when p2p.fcfp_id is not null and p2p.fcfp_batch is not null then p2p.fcfp_batch end p2p_id,
       case
         when fcfbl.fcfb_point_a = 'Y' and p2p.fcfp_id is not null  then
          'Point A'
         when fcfbl.fcfb_point_a is null and p2p.fcfp_id is not null then 'Point B'
       end p_point,
       fcfb.created_by,
       to_char(fcfb.created_on,'DD-MON-YYYY') created_on,
       fcfs.opportunity_id            
  from fus_cpq_feas_sel fcfs
  left join fus_cpq_feas_batch_list fcfbl
    on fcfbl.fcfs_id = fcfs.fcfs_id
  left join fus_cpq_feas_batch fcfb
    on fcfbl.fcfb_id = fcfb.fcfb_id
  left join fus_cpq_feas_p2p p2p
    on fcfbl.fcfp_id = p2p.fcfp_id
  join (select party_id, party_number, party_name from apps.hz_parties@fusion2sfa) par
  on par.party_id = fcfs.party_id
where fcfs.status = 'Y' and fcfs.feasibility_id = '".$fID."' order by party_name";
		$res = DB::ExecuteQuery($feas_query); 
		$cpq_res = DB::ExecuteQuery($cpq_query); 
		$result = array("feas_res" => $res , "cpq_res" => $cpq_res);
		echo json_encode($result);
	}

	elseif ($action == "getBactch") {
		$SID = trim($_REQUEST['feas_id']);
		$cpq_query = "select fcfs.sitecode,
		fcfs.bill_site_code,
		fcfb.batch_id,
		fcfb.port_bw,
		fcfb.wsg_tower_height,
		case when fcfb.wsg_tower_type='PWT' then 'Pole/Wall/Tripod' else 'Tower' end wsg_tower_type,
		fcfb.fibre_total_km,
		fcfb.fibre_total_opex,
		fcfb.fibre_total_capex,
		fcfb.ll_bso,
		fcfb.ll_total_otc,
		fcfb.ll_total_arc,
		fcfs.interface,
		fcfs.activity,
		fcfs.lastmile,       
		fcfs.is_vas,
		fcfs.vas_type,      
		fcfb.ref_id,
		fcfb.cnt,
		fcfbl.fcfbl_status,
		fcfbl.FCFBL_ID,
		case when  (fcfbl.fcfbl_status is null and fcfs.bdm_status = 'P')  then 'Pending for BDM Approval'
		   when  (fcfbl.fcfbl_status is null and fcfs.bdm_status = 'Y')  then 'Pending for Group(Ref-Id) creation'
		   when  (fcfbl.fcfbl_status is null and fcfs.bdm_status = 'N')  then 'Pending for Approval submisson to BDM'  
		   when  (fcfbl.fcfbl_status = 'Y' and fcfb.status is null) then 'Pending for Order creation'
		   when fcfb.status = 'L' then 'Locked in CPQ'  
		end lock_status,
		case when p2p.fcfp_id is not null and p2p.fcfp_batch is not null then p2p.fcfp_batch end p2p_id,
		case
		  when fcfbl.fcfb_point_a = 'Y' and p2p.fcfp_id is not null  then
		   'Point A'
		  when fcfbl.fcfb_point_a is null and p2p.fcfp_id is not null then 'Point B'
		end p_point,
		fcfb.created_by,
		to_char(fcfb.created_on,'DD-MON-YYYY') created_on,
		fcfs.opportunity_id            
   from fus_cpq_feas_sel fcfs
   left join fus_cpq_feas_batch_list fcfbl
	 on fcfbl.fcfs_id = fcfs.fcfs_id
   left join fus_cpq_feas_batch fcfb
	 on fcfbl.fcfb_id = fcfb.fcfb_id
   left join fus_cpq_feas_p2p p2p
	 on fcfbl.fcfp_id = p2p.fcfp_id
   join (select party_id, party_number, party_name from apps.hz_parties@fusion2sfa) par
   on par.party_id = fcfs.party_id
 where fcfs.status = 'Y' and fcfb.ref_id = '".$SID."' order by party_name";
	 
		 $cpq_res = DB::ExecuteQuery($cpq_query); 
		 $result = array("cpq_res" => $cpq_res);
		echo json_encode($result);
	}
	