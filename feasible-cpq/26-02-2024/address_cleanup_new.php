<?php

// Send headers to prevent caching

header("Expires: Tue, 01 Jan 2000 00:00:00 GMT"); // Expired in the past

header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0"); // HTTP 1.1

header("Cache-Control: post-check=0, pre-check=0", false); // HTTP 1.1 (additional for older clients)

header("Pragma: no-cache"); // HTTP 1.0

?>



<style>
table.dataTable tbody tr.selected>* {
    /* Remove the blue box-shadow */
    box-shadow: none !important;

    /* Adjust the text color */
    color: #000 !important;
    /* Change to the desired text color */
}
</style>

<?php
############################################################################
# ORGANIZATION : SIFY TECHNOLOGIES LIMITED
# DEVELOPED BY : MARIMUTHU S
# DATE         : JULY 21 2017
# DESCRIPTION  : Feasibility - Address Cleanup
# UPDATED BY   : MARIMUTHU S
# UPDATED ON   : JULY 21 2017

include_once("../common.php");

extract($_REQUEST);
error_reporting(0);
CPQPAGE::ShowHeader('Feasibility - Address Cleanup');
CPQPAGE::Initialize();
$usersession = HttpRequest::GetSessionParm("USER_SESSION");

$RegionMaster = array("9"=>"SOUTH","4"=>"SOUTH","5"=>"SOUTH","6"=>"SOUTH","7"=>"SOUTH","1"=>"EAST","2"=>"WEST","3"=>"NORTH");
$UserRegionId = $usersession->UserRegionId;
$UserRegionName = $RegionMaster[$UserRegionId];

$city_state_region=("select distinct upper (fus_state) as fus_state from fus_city_state_region where fus_state is not null order by fus_state asc "); //added by ayyanar 15-01-25
$selectCityState = DB::ExecuteQuery($city_state_region);

$primaryadd_state_query=("select DISTINCT upper(STATE) STATE FROM oracle_tap_city_v where STATE is not null order by STATE ASC ");
$primaryadd_state_rslt = DB::ExecuteQuery($primaryadd_state_query);
//print_r($primaryadd_state_rslt);exit;
$sids = explode(',',$ref_id);

foreach ($sids as $sid) {
	
    // $selectCustomerNumber = "select SCCD.SCCD_BM_ID,SCQH.ACCOUNTNUMBER_T as acc_no,upper(SCQH.REGION_T) AS REGION_T, par.party_number, par.party_name
    //  from ccoss.SIFY_CPQ_CAF_DETAILS SCCD
    //  JOIN ccoss.SIFY_CPQ_QUOTE_HEADER SCQH
    //    ON SCQH.BS_ID = SCCD.SCCD_BM_ID
    //    join apps.hz_cust_accounts_all@FUSION2SFA cust on cust.account_number = SCQH.ACCOUNTNUMBER_T
    //    join apps.hz_parties@FUSION2SFA par on par.party_id = cust.party_id 
    //    join fus_cpq_feas_batch bt on bt.party_id = par.party_id 
    //  where bt.ref_id in('" . $sid . "') and ROWNUM <= 1";

    /*$selectCustomerNumber = ("SELECT
    fcsv.ACCOUNT_NUMBER as accountnumber_t,
    null region_t,
    hpa.hz_party_no as party_number,
    hpa.hz_party_name as party_name,
    'A' status ,fcsv.fcfp_id
FROM
    ccoss.fus_cpq_site_v         fcsv JOIN hz_parties_accnts_mv hpa ON hpa.hz_pary_id = fcsv.party_id 
    and hpa.hz_party_no = fcsv.party_number
WHERE 1=1 and ref_id in ('".$sid."') and ROWNUM <= 1
 ");
   $selectCustomerRes = DB::ExecuteQuery($selectCustomerNumber);*/

   /*$billing_address = "SELECT ADDRESS1 as ADDR1,ADDRESS2 as ADDR2,ADDRESS3 as ADDR3,POSTAL_CODE AS PIN,CITY,SITE_CODE,SITE_USE_ID, ORG_ID 
   FROM apps.SIFY_CPQ_CUST_ADDRESS_V@FUSION2SFA where site_use_code='BILL_TO' AND ACCOUNT_NUMBER='" . $selectCustomerRes[0]['ACC_NO']."' AND PRIMARY_FLAG='Y'";

   $bill_address = DB::ExecuteQuery($billing_address);
   
    $update_billcode = "UPDATE FUS_CPQ_FEAS_SEL SET
                      ADDRESS1='" . $bill_address[0]['ADDR1'] . "',
                      ADDRESS2='" . $bill_address[0]['ADDR2'] . "',
                      ADDRESS3='" . $bill_address[0]['ADDR3'] . "',
                      PIN='" . $bill_address[0]['PIN'] . "',
                      SITECODE='" . $bill_address[0]['SITE_CODE'] . "'
                  WHERE FCFS_ID='" . $FCFS_ID . "'";*/
}


if(isset($_REQUEST['search'])){
	$search = trim($_REQUEST['search']);
}
$ret_res = array();
$ACCOUNTNUMBER_T = '';
$REGION_T = '';
$tap_status = isset($_REQUEST['column_filter_dt'])?$_REQUEST['column_filter_dt']:'N';
//For searching and cleaning up the address
if (!empty($search)) {

	$where = '';
    $selected_state = $_REQUEST['country_state'];
	if (isset($_REQUEST['batch_id']) && !empty($_REQUEST['batch_id'])) {
		$where .= " BATCH_ID = '" . DB::oracleaddslashes($_REQUEST['batch_id']) . "'";
	}

    include_once("classes/class.sitecode.php");
	$siteObj = new sitecode();

    $responseForTapCity = $siteObj->TapCityDetails($selected_state);


    if (isset($_REQUEST['ref_id']) && !empty($_REQUEST['ref_id'])) { // start added by ayyanar 09-04-2024
		$state_con = '';
		if(!empty($_REQUEST['country_state'])){
			$state_con = " and (upper(STATE) = upper('".$_REQUEST['country_state']."') or upper(FCF_STATE) = upper('".$_REQUEST['country_state']."')) ";
		}
		if(!$where)
			$where .= " REF_ID in('".str_replace(",","','",implode(',',explode(',',$_REQUEST['ref_id'])))."')".$state_con;
		else
			$where .= " AND REF_ID in('".str_replace(",","','",implode(',',explode(',',$_REQUEST['ref_id'])))."')".$state_con;
	} // end added by ayyanar 09-04-2024



    if(isset($_REQUEST['p2p_ref_id']) && empty($_REQUEST['p2p_ref_id'])){
		$ref_id = DB::oracleaddslashes(trim($_REQUEST['ref_id'])); 
	}else{
		$ref_id = DB::oracleaddslashes(trim($_REQUEST['p2p_ref_id']));
	}


    $ref_id = "'".str_replace(",","','",implode(',',explode(',',$ref_id)))."'";  //  added by ayyanar 09-04-2024
	/*$selectCustomerNumber = "select SCCD.SCCD_BM_ID,SCQH.ACCOUNTNUMBER_T,upper(SCQH.REGION_T) AS REGION_T, par.party_number, par.party_name, cust.status
  from ccoss.SIFY_CPQ_CAF_DETAILS SCCD
  JOIN ccoss.SIFY_CPQ_QUOTE_HEADER SCQH
    ON SCQH.BS_ID = SCCD.SCCD_BM_ID
    join apps.hz_cust_accounts_all@FUSION2SFA cust on cust.account_number = SCQH.ACCOUNTNUMBER_T
    join apps.hz_parties@FUSION2SFA par on par.party_id = cust.party_id 
	join fus_cpq_feas_batch bt on bt.party_id = par.party_id 
  where bt.ref_id in(".$ref_id.")   and ROWNUM <= 1";*/


//   $selectCustomerNumber = "SELECT
//     sccd.sccd_bm_id,
//     scqh.accountnumber_t,
//     upper(scqh.region_t) AS region_t,
//     par.party_number,
//     par.party_name,
//     cust.status
// FROM
//     ccoss.sify_cpq_caf_details_new         sccd
//     JOIN ccoss.sify_cpq_quote_header_new        scqh ON scqh.bs_id = sccd.sccd_bm_id
//     JOIN apps.hz_cust_accounts_all@fusion2sfa   cust ON cust.account_number = scqh.accountnumber_t
//     JOIN apps.hz_parties@fusion2sfa             par ON par.party_id = cust.party_id
// WHERE
//     sccd.sccd_line_dec = 0
//     AND ( sccd.sccd_attr_name = 'ncs_feasibilityId_lm'
//           OR sccd.sccd_attr_name = 'NCS_p2PID_bothend'
//           OR sccd.sccd_attr_name = 'ncs_feasibilityId_lm_P2PAend'
//           OR sccd.sccd_attr_name = 'ncs_feasibilityId_lm_P2PBend' )
//     AND to_char(sccd.sccd_attr_value) in(".$ref_id.") and rownum=1";
$ref_id_cond = "'".str_replace(",","','",implode(',',explode(',',$_REQUEST['ref_id'])))."'";
$p2p_id_cond = "'".str_replace(",","','",implode(',',explode(',',$_REQUEST['p2p_ref_id'])))."'";
$selectCustomerNumber = ("SELECT
    fcsv.ACCOUNT_NUMBER as accountnumber_t,
    null region_t,
    hpa.hz_party_no as party_number,
    hpa.hz_party_name as party_name,
    'A' status ,fcsv.fcfp_id
FROM
    ccoss.fus_cpq_site_v         fcsv JOIN hz_parties_accnts_mv hpa ON hpa.hz_pary_id = fcsv.party_id 
    and hpa.hz_party_no = fcsv.party_number
WHERE 1=1
 ");

 if(isset($_REQUEST['p2p_ref_id']) && empty($_REQUEST['p2p_ref_id'])){
    $selectCustomerNumber .= " and ref_id in (".$ref_id_cond.") and rownum=1";
 }else{
    $GetId = DB::ExecuteQuery("select fcfp_id from fus_cpq_feas_p2p where fcfp_batch in (".$p2p_id_cond.") and rownum=1");

    $selectCustomerNumber .= " and fcsv.fcfp_id ='".$GetId[0]['FCFP_ID']."' and rownum=1";
 }
//echo $selectCustomerNumber;  exit;
	$selectCustomerRes = DB::ExecuteQuery($selectCustomerNumber);
	//echo $selectCustomerNumber;
	$Customer_name = "";
	$party_number = "";
	$customer_status="";
	
	if(count($selectCustomerRes)>0){
		$Customer_name = $selectCustomerRes[0]['PARTY_NAME'];
		$party_number = $selectCustomerRes[0]['PARTY_NUMBER'];
		$ACCOUNTNUMBER_T = $selectCustomerRes[0]['ACCOUNTNUMBER_T'];
		$REGION_T = $selectCustomerRes[0]['REGION_T'];
		$customer_status = $selectCustomerRes[0]['STATUS'];
	} 
	
	
	if($_REQUEST['column_filter_dt']=='Y'){
		if(!$where)
		{ $where.=" UPDATESTATUS='".trim($_REQUEST['column_filter_dt'])."' "; }
		else{
			$where.=" AND UPDATESTATUS='".trim($_REQUEST['column_filter_dt'])."' ";
		}
		$p2p_ref_idwhere=" AND fcfs.UPDATESTATUS='".trim($_REQUEST['column_filter_dt'])."'";
	}
	else{
		if(!$where)
		{
			$where.=" UPDATESTATUS is null ";
		}
		else{
			$where.=" AND UPDATESTATUS is null ";
		}
				$p2p_ref_idwhere=" AND nvl(fcfs.UPDATESTATUS,'N') ='N'";
	}
	
	if($ACCOUNTNUMBER_T  !=""){
		if($where !=''){
			$where.=" and ";
		}
		$where.=" account_number = '$ACCOUNTNUMBER_T' ";
		$p2p_ref_idwhere .=" AND account_number = '$ACCOUNTNUMBER_T'";
	}
	//$where;

	
	if(isset($_REQUEST['p2p_ref_id']) && empty($_REQUEST['p2p_ref_id'])){
		$ret_res = $siteObj->ShipToAddress($where);
	}else{
		$ret_res = $siteObj->getP2PAddress(DB::oracleaddslashes(trim($_REQUEST['p2p_ref_id'])),$p2p_ref_idwhere);
	}
	//echo "count:";
	//echo count($ret_res);
	if(count($ret_res)>0 && $customer_status == 'A'){
		foreach($ret_res AS $address){
		  $city = $address['CITY'];
		  $SITECODE = $address['SITECODE'];
		  $FCFS_ID = $address['FCFS_ID'];
		  $FEASIBILITY_ID = $address['FEASIBILITY_ID'];
		  	if(empty($SITECODE)){
				$SITECODE_UPDATE = $siteObj->getUniqueSiteCode($city);
				$SITECODE = check_unique_address_V($city,$SITECODE_UPDATE); // Added by Ayyanar 24-09-2023		
				$UpdateSiteCode = DB::ExecuteNonQuery("UPDATE FUS_CPQ_FEAS_SEL set SITECODE='".$SITECODE."' WHERE FCFS_ID= ".$FCFS_ID." AND upper(CITY) = upper('".$city."')");
		  	}else{ // Added by Ayyanar 24-09-2023

				$SITECODE = check_unique_address_V($city,$SITECODE); 
				$UpdateSiteCode = DB::ExecuteNonQuery("UPDATE FUS_CPQ_FEAS_SEL set SITECODE='".$SITECODE."' WHERE FCFS_ID= ".$FCFS_ID." AND upper(CITY) = upper('".$city."')");
			}

		  /*$checkProvisionType = "select FCF_PROVISION_TYPE from fus_conn_reasibility where FCF_PROVISION_TYPE = 'New-Link' and fcf_feasibility_id IN ('".$FEASIBILITY_ID."' )";
          $provisionTypeValue = DB::ExecuteQuery($checkProvisionType);
          $cnt_type = count($provisionTypeValue);
          if($cnt_type > 0 ){
                $randomNumber = $siteObj->getUniqueShipCode($FCFS_ID); 
            
                $UpdateSiteCode = DB::ExecuteNonQuery("UPDATE FUS_CPQ_FEAS_SEL set SHIP_TO_ID='".$randomNumber."' WHERE FCFS_ID= ".$FCFS_ID."");
            }*/
		}
		
		if(isset($_REQUEST['p2p_ref_id']) && empty($_REQUEST['p2p_ref_id'])){
			$ret_res = $siteObj->ShipToAddress($where);
		}else{
			$ret_res = $siteObj->getP2PAddress(DB::oracleaddslashes(trim($_REQUEST['p2p_ref_id'])),$p2p_ref_idwhere);
		}
		
		$responseForTapCity = $siteObj->TapCityDetails($selected_state);
		$CityHolder = array();
		$STATEHolder = array();
		$ei=0;
		foreach($responseForTapCity AS $city){
			//$CityHolder[$ei] = $city["CITY"];
			//$STATEHolder[$ei] = strtoupper($city["STATE"]);
		
				if(empty($city["CITY"])){
					$CityHolder[$ei] = '-';
				}
				else{
					$CityHolder[$ei] = $city["CITY"];
				}
				if(empty($city["STATE"])){
						$STATEHolder[$ei] = '-';
				}
				else{
						$STATEHolder[$ei] = $city["STATE"];
				}
				$ei++;
		
		}
		$tab_cities = $CityHolder;
		$tab_state = $STATEHolder;
		$finalTabCities = $tab_cities;
		$finalTabState =$tab_state;
		function toUpper(&$test)
		{
			 $test = strtoupper($test);
		}
		array_walk_recursive($finalTabCities, 'toUpper');
		array_walk_recursive($finalTabState, 'toUpper');
		/* $fuscity = array();
		$fusstate = array();
		$citystatereg = "SELECT  UPPER(CSR.FUS_CITY) as FUS_CITY,UPPER(CSR.FUS_STATE) as FUS_STATE FROM FUS_CITY_STATE_REGION CSR WHERE CSR.FUS_STATUS='Y'";
		$citystateregres = DB::ExecuteQuery($citystatereg);
		$ci=0;
		foreach($citystateregres AS $fcity){
				if(empty($fcity["FUS_STATE"])){
					$fuscity[$ci] = "-";
				}
				else{
					$fuscity[$ci] = $fcity["FUS_CITY"];
				}
				if(empty($fcity["FUS_STATE"])){
						$fusstate[$ci]='-';
				}
				else{
						$fusstate[$ci] = $fcity["FUS_STATE"];
				}
			$ci++;
		} */
		
		
	}
	if(isset($_REQUEST['p2p_ref_id']) && empty($_REQUEST['p2p_ref_id'])){
		$ref_id = DB::oracleaddslashes(trim($_REQUEST['ref_id'])); 
	}else{
		$ref_id = DB::oracleaddslashes(trim($_REQUEST['p2p_ref_id']));
	}
	/* $selectCustomerNumber = "select SCCD.SCCD_BM_ID,SCQH.ACCOUNTNUMBER_T,upper(SCQH.REGION_T) AS REGION_T from ccoss.SIFY_CPQ_CAF_DETAILS SCCD 
					JOIN ccoss.SIFY_CPQ_QUOTE_HEADER SCQH
					ON SCQH.BS_ID = SCCD.SCCD_BM_ID
					where SCCD.SCCD_LINE_DEC = 0 
					AND SCCD.SCCD_ATTR_NAME='feasibilityReferenceID_dp'
					AND SCCD.SCCD_ATTR_VALUE = '".$ref_id."'";
	$selectCustomerRes = DB::ExecuteQuery($selectCustomerNumber);
	
	if(count($selectCustomerRes)>0){
		$ACCOUNTNUMBER_T = $selectCustomerRes[0]['ACCOUNTNUMBER_T'];
		$REGION_T = $selectCustomerRes[0]['REGION_T'];
	} */
	
	/*$selectCustomerRes=array();			
	if(count($ret_res)>0){
		if($ret_res[0]['PARTY_NUMBER']){			
			$selectCustomerNumber="select C.CUST_ACCOUNT_ID,C.PARTY_ID,C.ACCOUNT_NUMBER,P.PARTY_NUMBER,P.PARTY_NAME from apps.hz_cust_accounts_all@fusion2sfa C inner join apps.hz_parties@fusion2sfa P on (P.PARTY_ID=C.PARTY_ID) where C.ACCOUNT_NUMBER IS NOT NULL AND ROWNUM <= 2 AND P.PARTY_NUMBER='".trim($ret_res[0]['PARTY_NUMBER'])."'";
			$selectCustomerRes = DB::ExecuteQuery($selectCustomerNumber);
		}
	}
	if(count($selectCustomerRes)>0){
		$ACCOUNTNUMBER_T = $selectCustomerRes[0]['ACCOUNT_NUMBER'];
		$REGION_T = $selectCustomerRes[0]['REGION_T'];
	}
		*/
}

function get_gstnumber_list($city,$accno){
	
	if(!empty($city) && !empty($accno)){
		//csr.FUS_STATUS='Y' AND
 /*$query="select scgm.SCGM_GST_NO from SIFY_CUST_GST_MASTER scgm inner join sify_cust_gst_state_master scgs on scgs.SCGSM_ID=scgm.SCGM_STATE 
	     join sify_cust_pan_master pan
    on pan.scpm_id = scgm.scgm_pan_id and pan.scpm_status ='Y'
	where upper(scgs.scgsm_name) in (select distinct upper(csr.fus_state) from fus_city_state_region csr where  csr.FUS_STATUS='Y' AND upper(csr.FUS_CITY) like '".trim(strtoupper($city))."' AND ROWNUM < 2) AND upper(scgm.SCGM_CUSTOMER_CODE) like '".trim(strtoupper($accno))."' And scgm.SCGM_STATUS='Y' AND scgs.SCGSM_STATUS='Y'  and pan.scpm_status ='Y'"; */
	
	
	 $query="select scgm.SCGM_GST_NO from SIFY_CUST_GST_MASTER scgm inner join sify_cust_gst_state_master scgs on scgs.SCGSM_ID=scgm.SCGM_STATE 
	     join sify_cust_pan_master pan
    on pan.scpm_id = scgm.scgm_pan_id and pan.scpm_status ='Y'
	where upper(scgs.scgsm_name) in (
	select   distinct(case when upper(a.DESCRIPTION)  = upper('Jammu & Kashmir') then 'JAMMU AND KASHMIR' else upper(a.DESCRIPTION) end) as STATE 
FROM  FND_LOOKUP_VALUES_FUS_VW /*APPS.FND_LOOKUP_VALUES@fusion2sfa*/ a where /*A.LOOKUP_TYPE = 'TAP_CITY'  and*/ upper(a.LOOKUP_CODE) 
	like '".trim(strtoupper($city))."' AND ROWNUM < 2 )
  AND upper(scgm.SCGM_CUSTOMER_CODE) like '".trim(strtoupper($accno))."' And scgm.SCGM_STATUS='Y' AND scgs.SCGSM_STATUS='Y'  and pan.scpm_status ='Y'";
  
  
		//'select distinct upper(m.scgsm_name) from sify_cust_gst_state_master m order by upper(m.scgsm_name) asc;'

		$res=DB::ExecuteQuery($query);
		return $res;
	}
	else{
		return array();
	}
}

function check_unique_address_V($city,$SITECODE){ // Added by Ayyanar 24-09-2023
    $siteObj = new sitecode();
     $check_sitecode = "select count(SITE_CODE) as CNT from SIFY_CPQ_CUST_ADDRESS_V_MV where SITE_CODE = '".$SITECODE."' and upper(CITY) = upper('".$city."')";
    $check_sitecode_count = DB::ExecuteQuery($check_sitecode);
    if($check_sitecode_count[0]['CNT'] > 0){

        $SITECODE = $siteObj->getUniqueSiteCode($city);
        $returnval = check_unique_address_V($city,$SITECODE);
    }else{
        $returnval =  $SITECODE;
    }
    return $returnval;
    
}

?>
<html>

<head>
    <!-- Load jQuery, jQuery UI and jQuery ui styles from jQuery website -->
    <link rel="stylesheet" href="../rws/autocomplete/jquery-ui.css" />
    <script src="../rws/autocomplete/jquery-1.9.1.js"></script>
    <script src="../rws/autocomplete/jquery-ui.js"></script>
    <style>
    tr.rowLines td {
        padding: 2px !important;
        vertical-align: top;
    }

    tr.rowLines textarea {
        resize: none;
        width: 100% !important;
    }

    tr.rowLines input {
        resize: none;
        width: 100% !important;
    }

    tr.rowLines td.vtop {
        vertical-align: top !important;
    }

    p[id^='fuscity'],
    p[id^='fusstate'] {
        color: #4caf50f5;
    }

    p[id^='fuscity'] b,
    p[id^='fusstate'] b {
        color: #1d7720;
        font-weight: bold;
    }

    table#sitecodegeneratorl textarea {
        width: 135px !important;
        min-height: 100px;
    }

    table#sitecodegeneratorl select {
        width: 145px !important;
    }

    table#sitecodegeneratorl input[type='text'] {
        width: 75px;
    }

    input.readonlytextbox {
        width: 120px;
    }
    </style>
    <!-- Source our javascript file with the jQUERY code -->
    <script>
    /* list of fruit names should go in this list. This is the source of the auto complete which will be populated in the text box */

    var statenames = "<?php echo implode($tab_state,",");?>";
    var statenamesarr = statenames.split(',');
    //var fusstatenames = "<?php /* echo implode($fusstate,","); */ ?>";
    //var fusstatenamesarr = fusstatenames.split(',');
    var city = "<?php echo implode($tab_cities,",");?>";
    //var fuscity = "<?php /* echo implode($fuscity,","); */ ?>";
    var GSTACCOUNTNUMBER = "<?php echo $ACCOUNTNUMBER_T;?>";
    var data = city.split(',');
    //var fuscitydata = fuscity.split(',');
    //console.log(fuscitydata);
    //var data1 = ["ater","sds"];
    //alert(data1);
    /*  jQuery ready function. Specify a function to execute when the DOM is fully loaded.  */
    $(document).ready(

        /* This is the function that will get executed after the DOM is fully loaded */
        function() {
            /* binding the text box with the jQuery Auto complete function. */
            $(".fruits").autocomplete({
                source: data,
                autoFocus: true,
                response: function(event, ui) {
                    if (ui.content.length === 0) {
                        ui.content.splice(0, ui.content.length, {
                            'label': 'No results found',
                            'value': null
                        });
                    }
                    console.log('test');
                },
                select: function(event, ui) {
                    console.log('changed', ui);
                    var id = this.id;
                    console.log(id);
                    //console.log(ui.item.value);
                    if (ui.item) {
                        if (ui.item.value !== null && ui.item.value !== '' && typeof ui.item.value !==
                            'undefined' && ui.item.value != -1) {
                            var cityindex = data.indexOf(ui.item.value);
                            selctdstate = '';
                            console.log(statenamesarr[cityindex]);
                            selctdstate = statenamesarr[cityindex];
                            if (selctdstate !== null && selctdstate !== '' && typeof selctdstate !==
                                'undefined') {
                                $('#label' + id).html(selctdstate);
                                $('input[name="FSTATE[' + id + ']"]').val(selctdstate);

                                $.get('ajax.php?token=gstnumber_list&gstcity=' + ui.item.value +
                                    '&gstaccno=' + GSTACCOUNTNUMBER + '&opthtml=1',
                                    function(resgst) {
                                        if (resgst.status) {
                                            $('[name="gstnumber[' + id + ']"]').html(resgst.msg);
                                        }
                                    });
                            }
                            $.get('ajax.php?token=getSitecodeFromFeasibility&city=' + ui.item.value +
                                '',
                                function(res) {
                                    $('input[name="SC[' + id + ']"]').val(res.SITECODE_UPDATE);
                                });
                            //selctdfuscity='';
                            //selctdfusstate='';
                            //var fuscityindex = fuscitydata.indexOf(ui.item.value);
                            //var fusstateindex = fusstatenamesarr.indexOf(selctdstate);
                            //selctdfuscity=fuscitydata[fuscityindex];
                            //selctdfusstate=fusstatenamesarr[fusstateindex];
                            /* if(selctdfuscity !== null && selctdfuscity !== '' && typeof selctdfuscity !== 'undefined'){
								$('#fuscity'+ id).html('Fusion: <B>'+selctdfuscity+'</B>');
						}
						else{
								$('#fuscity'+ id).html('Fusion: <B>No data</B>');
							}
							if(selctdfusstate !== null && selctdfusstate !== '' && typeof selctdfusstate !== 'undefined'){
								$('#fusstate'+ id).html('Fusion: <B>'+selctdfusstate+'</B>');
					}
					else{
								$('#fusstate'+ id).html('Fusion: <B>No data</B>');
								} */

                        } else {
                            /* $('#fuscity'+ id).html('Fusion: <B>No data</B>');
                            $('#fusstate'+ id).html('Fusion: <B>No data</B>'); */
                            $('input[name="CITY[' + id + ']"]').val('');
                            /* $(this).autocomplete({}).val('').data('autocomplete');
                            console.log($('input[name="CITY[' + id + ']"]').val()); */
                        }
                    } else {
                        /* $('#fuscity'+ id).html('Fusion: <B>No data</B>');
                        $('#fusstate'+ id).html('Fusion: <B>No data</B>'); */
                        $('input[name="CITY[' + id + ']"]').val('');
                        /* $(this).autocomplete({}).val('').data('autocomplete');
                        console.log($('input[name="CITY[' + id + ']"]').val()); */

                    }


                },
                change: function(event, ui) {
                    //console.log('changed',ui);
                    var id = this.id;
                    console.log(id);
                    //console.log(ui.item.value);
                    if (ui.item) {
                        if (ui.item.value !== null && ui.item.value !== '' && typeof ui.item.value !==
                            'undefined' && ui.item.value != -1) {

                        } else {
                            /* $('#fuscity'+ id).html('Fus city: <B>No data</B>');
                            $('#fusstate'+ id).html('Fus state: <B>No data</B>'); */
                            $('input[name="CITY[' + id + ']"]').val('');

                        }
                    } else {
                        /* $('#fuscity'+ id).html('Fus city: <B>No data</B>');
                        $('#fusstate'+ id).html('Fus state: <B>No data</B>'); */
                        $('input[name="CITY[' + id + ']"]').val('');


                    }
                }
            }).focusout(function(rest, ui) {
                /* console.log(rest);
                var id = this.id;
                 var selectedObj = ui.item;              
                console.log(selectedObj.value); 
                $.get('ajax.php?token=getSitecodeFromFeasibility&city='+this.value+'',function(res){
                	$('input[name="SC[' + id + ']"]').val(res.SITECODE_UPDATE);
                });  */
            });
        }

    );
    </script>
</head>
<link href="includes/jquery.dataTables1.min.css" rel="stylesheet" />
<div class="pull-left">
    <div class="nav-buttons">
        <h1 class="head-title">Site code Creation</h1>
    </div>
</div>
<div class="clearfix"></div>
<div class="row">
    <?php
	 //if (!empty($search)){
		 //if($REGION_T!=$UserRegionName){
	?>
    <!--<div class="col-md-6 col-md-offset-3">
				<div id="SMSG" class="alert alert-warning alert-dismissible fade in" role="alert"> 
					<a href="address_cleanup_new.php"><button type="button">Back</button></a> 
					You are not authorized persion to do this transacion. 
				</div>
			</div>-->
    <?php
			// exit;
		// }
	//}
    $flash_ = flash::display();
    if (!empty($flash_)) {
        ?>
    <div class="col-md-6 col-md-offset-3">
        <?php
            foreach ($flash_ as $key_ => $dis_) {
                ?>
        <div id="SMSG"
            class="alert alert-<?php echo ($key_ === '_success') ? 'success' : 'warning'; ?> alert-dismissible fade in"
            role="alert">
            <button type="button" class="close" data-dismiss="alert" aria-label="Close"><span
                    aria-hidden="true">×</span></button>
            <?php echo $dis_; ?>
        </div>
        <?php
            }
            ?>
    </div>
    <?php
    }
    ?>
    <div class="col-md-12">
        <form name="SearchForm" id="SearchForm" method="POST">
            <input type="hidden" name="search" value="yes">
            <?php /*<input placeholder="Please Enter Batch ID" type="text" name="batch_id" id="batch_id" maxlength="20">&nbsp; (OR) */ ?>
            <input placeholder="Please Enter Ref ID"
                value="<?php echo (isset($_REQUEST['ref_id']) && !empty($_REQUEST['ref_id']))?$_REQUEST['ref_id']:"";?>"
                type="text" name="ref_id" id="ref_id" >&nbsp;(OR)
            <input placeholder="Please Enter P2P Ref ID" value="<?php echo (isset($_REQUEST['p2p_ref_id']) && !empty($_REQUEST['p2p_ref_id']))?$_REQUEST['p2p_ref_id']:"";?>" type="text" name="p2p_ref_id" id="p2p_ref_id"
                maxlength="20">&nbsp;

            <select id="country_state" name="country_state" style="max-width:20%;">
                <option value="">Select State</option>
                <?php 
                    foreach($selectCityState as $value){ ?>
                <option value="<?php echo $value['FUS_STATE']; ?>"><?php echo $value['FUS_STATE']; ?></option>
                <?php } ?>
            </select>

            <button style="width:150px;" class="btn" type="button" id="address_search"><i
                    class="glyphicon glyphicon-search"></i>&nbsp; Search</button>

            <button style="width:255px;float:right;" class="btn" type="button" id="gst_dashboard"><i
                    class="glyphicon glyphicon-th-list"></i>&nbsp; Click to view the GSTIN Dashboard &nbsp;</button>
        </form>
        <div class="clearfix"></div>
        <br />
    </div>
    <div class="clearfix"></div><br />
    <div class="col-md-6">
        <table width="100%" cellspacing="0" cellpadding="0" border="0" align="center">
            <tbody>
                <tr>
                    <td width="25%" valign="top">
                        <b>Customer Name: </b>
                    </td>
                    <td width="75%" valign="top">
                        <span class="cust_name"></span>
                        <?php
							echo $Customer_name ; //(isset($ret_res[0]['CUST_NAME']) && !empty($ret_res[0]['CUST_NAME']))?$ret_res[0]['CUST_NAME']:"";
						?>
                        <input type="hidden" value="<?php
							echo $Customer_name ; //(isset($ret_res[0]['CUST_NAME']) && !empty($ret_res[0]['CUST_NAME']))?$ret_res[0]['CUST_NAME']:"";
						?>" id="cust_name_Pop">
                    </td>
                </tr>
                <tr>
                    <td width="25%" valign="top">
                        <b>Party Number: </b>
                    </td>
                    <td width="75%" valign="top">
                        <?php
							echo $party_number ; //(isset($ret_res[0]['PARTY_NUMBER']) && !empty($ret_res[0]['PARTY_NUMBER']))?$ret_res[0]['PARTY_NUMBER']:"";
						?>
                    </td>
                </tr>
                <tr>
                    <td width="25%" valign="top">
                        <b>Customer Number: </b>
                    </td>
                    <td width="75%" valign="top">
                        <input type="hidden" value="<?php echo $ACCOUNTNUMBER_T; ?>" id="customer_id" />
                        <?php
						//if(!$ACCOUNTNUMBER_T){
							echo $ACCOUNTNUMBER_T;
						//}
						/*else{
							echo (isset($ret_res[0]['ACCOUNT_NUMBER']) && !empty($ret_res[0]['ACCOUNT_NUMBER']))?$ret_res[0]['ACCOUNT_NUMBER']:"";
						}*/
						?>
                        <?php 
							//if(!$ACCOUNTNUMBER_T){
						?>

                        <?php
							//}else{
						?>
                        <!--<input type="hidden" value="<?php //echo (isset($ret_res[0]['ACCOUNT_NUMBER']) && !empty($ret_res[0]['ACCOUNT_NUMBER']))?$ret_res[0]['ACCOUNT_NUMBER']:""; ?>" id="customer_no">-->
                        <?php
							//}
						?>
                    </td>
                </tr>
                <tr>
                    <td width="25%" valign="top">
                        <b>Customer Status: </b>
                    </td>
                    <td width="75%" valign="top">

                        <?php
						 
						if( $customer_status == "I"){
							echo "<p style='color: red;'>INACTIVE IN ERP</p>";
						}else if( $customer_status == "A") {
							echo "<p style='color: green;'>ACTIVE</p>";
						} 
						 
						?>

                    </td>
                </tr>
                <tr>
                    <td width="25%" valign="top">
                        <b>Bill To Info </b>
                    </td>
                    <td width="75%" valign="top">
                        <input type="radio" value="specific" name="bill_to_specific"
                            onclick="javascript:fillBillingInfo(this.value)">
                        Bill To Specific Address
                        <input type="radio" value="respective" name="bill_to_specific"
                            onclick="javascript:fillBillingInfo(this.value)">
                        Bill To Respective Site
                    </td>
                </tr>
            </tbody>
        </table>
    </div>
</div>


<br />
<!------address_update_new.php---->

<form id='column_filter_dtfrm' action='address_cleanup_new.php' method='post'>
    <input type='hidden' id='column_filter_dt' name='column_filter_dt' value='N'>
    <input type='hidden' name='search' value='<?php echo $_REQUEST['search']; ?>'>
    <input type='hidden' name='batch_id' value='<?php echo $_REQUEST['batch_id']; ?>'>
    <input type='hidden' name='ref_id' value='<?php echo $_REQUEST['ref_id']; ?>'>
    <input type='hidden' name='p2p_ref_id' value='<?php echo $_REQUEST['p2p_ref_id']; ?>'>


    <ul id="myTab" class="nav nav-tabs" style="margin-bottom: 15px;">
        <li class=" <?php if($tap_status =="N"){ echo "active"; } ?> column_filter" data-colftr="N"><a href="#"
                data-toggle="tab"> New </a> </li>
        <li class=" <?php if($tap_status =="Y"){ echo "active"; } ?> column_filter" data-colftr="Y"><a href="#"
                data-toggle="tab">Updated List</a> </li>
    </ul>
</form>

<form id="addr_form" method="POST" action="#">
    <input type="hidden" value="<?php echo $ACCOUNTNUMBER_T; ?>" id="customer_no" name='customer_acc_no'>
    <input type='hidden' name='customer_status' value='<?php echo $customer_status; ?>'>
    <!--<table class="table table-bordered table-condensed table-striped">
	<tr>
		<td>Filter: </td>
		<td align="center"><input name="column_filter" type="radio" class="column_filter" id="inactive"value="N">New</td>
		<td align="center"><input name="column_filter" type="radio" class="column_filter" id="active" value="Y">Updated List</td>
		
		
	</tr>
</table>-->

    <div class="table-responsive">
        <table id='sitecodegeneratorl' cellspacing="0" border="0" width="100%"
            class="table table-bordered table-condensed table-striped">
            <thead>
                <tr>
                    <th>
                        <!---onclick="checkAll()"-->
                        <input id="wll_check_all" name="select_all" type="checkbox">
                    </th>
                    <th class="font10">Address Ref ID</th>
                    <th class="font10">Shipping Address 1<span class="rstar">*</span></th>
                    <th class="font10">Shipping Address 2<span class="rstar">*</span></th>
                    <th class="font10">Shipping Address 3</th>
                    <th class="font10">Shipping City</th>
                    <th class="font10">Shipping&nbsp;State</th>
                    <th class="font10">GST Number <span class="rstar">*</span></th>
                    <th class="font10">Shipping Pincode</th>
                    <th class="font10">Shipping Sitecode<span class="rstar">*</span></th>
                    <th class="font10">Billing Address 1<span class="rstar">*</span></th>
                    <th class="font10">Billing Address 2
                        <!--<span class="rstar">*</span>-->
                    </th>
                    <th class="font10">Billing Address 3</th>
                    <th class="font10">Billing City</th>
                    <th class="font10">Billing Pincode</th>
                    <th class="font10">Billing Sitecode</th>
                    <th class="font10">Move Status</th>
                    <th class="font10">GST NO</th>

                </tr>
            </thead>
            <tbody>
                <?php
				if(count($ret_res)>0 && $customer_status == 'A'){
					
					foreach($ret_res AS $result){
						$TAB_CITY_NAME = '';
						$address_1 = ($result['ADDRESS1'] === null) ? '' : trim($result['ADDRESS1']);
						$address_2 = ($result['ADDRESS2'] === null) ? '' : trim($result['ADDRESS2']);
						$address_3 = ($result['ADDRESS3'] === null) ? '' : trim($result['ADDRESS3']);
						
						$b_address_1 = ($result['BILL_ADDR1'] === null) ? '' : trim($result['BILL_ADDR1']);
						$b_address_2 = ($result['BILL_ADDR2'] === null) ? '' : trim($result['BILL_ADDR2']);
						$b_address_3 = ($result['BILL_ADDR3'] === null) ? '' : trim($result['BILL_ADDR3']);
						
						$BILL_CITY = ($result['BILL_CITY'] === null) ? '' : trim($result['BILL_CITY']);
						$BILL_PIN = ($result['BILL_PIN'] === null) ? '' : trim($result['BILL_PIN']);
						$BILL_SITE_CODE = ($result['BILL_SITE_CODE'] === null) ? '' : trim($result['BILL_SITE_CODE']);
					
						
						$sitecode = ($result['SITECODE'] === null) ? '' : trim($result['SITECODE']);
						
						$PRI_LINK_ID = ($result['PRI_LINK_ID'] === null) ? '' : trim($result['PRI_LINK_ID']);
						
						$readonly;
						
						if($PRI_LINK_ID===null){
							$readonly = '';
						}else{
							$readonly = 'readonly=readonly';
						}
					?>
                <tr class="rowLines">
                    <td align="center vmiddle">
                        <input class='checkrow' type="checkbox" name="feas_id[]"
                            value="<?php echo $result['FCFS_ID']?>">
                        <!-- <span class="individualSave" style="cursor:pointer;color:#BFD630;"
                            id="<?php echo $result['FCFS_ID']?>">Save</span> -->
                        <img id="id_<?php echo $result['FCFS_ID']?>" src="../images/ajax-loader.gif"
                            style="display:none;">

                        <input type="hidden" name="PRI_LINK_ID[<?php echo $result['FCFS_ID']?>]"
                            value="<?php echo $result['PRI_LINK_ID'];?>">
                    </td>
                    <td align="left"><?php echo $result['REF_ID'];?></td>
                    <td align="center">
                        <!--onkeyup="sameAsAddress(this.value,<?php echo $result['FCFS_ID']?>,A1)"-->
                        <textarea maxlength="1000"
                
                            name="ADDRESS1[<?php echo $result['FCFS_ID']?>]"><?php echo $address_1;?></textarea>
                    </td>
                    <td align="center">
                        <!--onkeyup="sameAsAddress(this.value,<?php echo $result['FCFS_ID']?>,A2)"-->
                        <textarea maxlength="1000"
                            
                            name="ADDRESS2[<?php echo $result['FCFS_ID'];?>]"><?php echo $address_2;?></textarea>
                    </td>
                    <td align="center">
                        <!-- onkeyup="sameAsAddress(this.value,<?php echo $result['FCFS_ID']?>,A3)"-->
                        <textarea maxlength="1000"
                           
                            name="ADDRESS3[<?php echo $result['FCFS_ID'];?>]"><?php echo $address_3;?></textarea>
                    </td>
                    <td align="left" class="vtop">
                        <label for="fruits">
                            <?php
									$TAB_CITY_NAME='';
									$CITY = strtoupper($result['CITY']);
									/* if (in_array($CITY, $fuscity)){
									  echo '<p id="fuscity'.$result['FCFS_ID'].'">Fus city: <b>'.$CITY.'</b></p>';
									}
									else{
									  echo '<p id="fuscity'.$result['FCFS_ID'].'">Fus city: <b>Not Found</b></p>';
									} */
									if ($result['IS_VAS']=='N'){
									  echo '<p id="fuscity'.$result['FCFS_ID'].'">Fusion: <b>'.$result['FCF_CITY'].'</b></p>';
									}
									else{
									  echo '<p id="fuscity'.$result['FCFS_ID'].'">Fusion: <b>'.$result['CITY'].'</b></p>';
									}
	
									
									if (in_array($CITY, $finalTabCities)){
										 $key = array_search($CITY, $finalTabCities);
										$TAB_CITY_NAME = isset($tab_cities[$key])?$tab_cities[$key]:"";
									}
									else{
									  $TAB_CITY_NAME = '';
									}
								?>
                            <hr style="border-top: 1px solid #9e9e9e82;">
                            <p id="erpcity<?php echo $result['FCFS_ID']?>">Oracle:
                                <input style="width:155px;" name="CITY[<?php echo $result['FCFS_ID']?>]"
                                    id="<?php echo $result['FCFS_ID'];?>" value="<?php echo $TAB_CITY_NAME;?>"
                                    class="fruits">
                            </p>

                        </label>
                    </td>
                    <td align="left" class="vtop">
                        <?php 
									
									$TAB_STATE_NAME='';
									$FESTATE = strtoupper($result['STATE']);
									/* if (in_array($FESTATE, $fusstate) && !empty($FESTATE)){
										echo '<p id="fusstate'.$result['FCFS_ID'].'">Fusion: <b>'.$FESTATE.'</b></p>';
									}
									elseif(in_array($CITY, $fuscity)){
										$fskeystate=array_search($CITY, $fuscity);
										echo '<p id="fusstate'.$result['FCFS_ID'].'">Fusion: <b>'.$fusstate[$fskeystate].'</b></p>';
									}
									else{
										echo '<p id="fusstate'.$result['FCFS_ID'].'">Fusion: <b>Not found</b> </p>';
									} */
									if ($result['IS_VAS']=='N'){
									  echo '<p id="fusstate'.$result['FCFS_ID'].'">Fusion: <b>'.$result['FCF_STATE'].'</b></p>';
									}
									else{
									  echo '<p id="fusstate'.$result['FCFS_ID'].'">Fusion: <b>'.$result['STATE'].'</b></p>';
									}
									
									
									if (in_array($FESTATE, $finalTabState) && !empty($FESTATE)){
										$skeystate=array_search($FESTATE, $finalTabState);
										$TAB_STATE_NAME = $tab_state[$skeystate];
										
									}
									elseif($TAB_CITY_NAME){
										$skeystate=array_search($TAB_CITY_NAME, $tab_cities);
										$TAB_STATE_NAME=$tab_state[$skeystate];
										
									}
									else{
										$TAB_STATE_NAME = '';
									}
								?>
                        <hr style="border-top: 1px solid #9e9e9e82;">
                        <label id='label<?php echo $result['FCFS_ID']; ?>' class=''>Oracle:
                            <b><?php echo $TAB_STATE_NAME; ?></b></label>
                        <input type='hidden' name="FSTATE[<?php echo $result['FCFS_ID']?>]"
                            value="<?php echo $TAB_STATE_NAME; ?>">
                    </td>
                    <td align="left">
                        <?php 
							$gstselectrow=array();
							$gstselectrow=get_gstnumber_list(strtoupper($TAB_CITY_NAME),$ACCOUNTNUMBER_T); ?>
                        <select name="gstnumber[<?php echo $result['FCFS_ID'];?>]" class="form-control"
                            style='width: 200px;'>
                            <option value=''>select GST NO</option>
                            <?php 
							  if(count($gstselectrow)>0 && is_array($gstselectrow))
								{
								  foreach($gstselectrow as $gstkey=>$gstvalue){
									  $gstselected='';
									  if(count($gstselectrow)==1){
										   $gstselected='selected=selected';
									   }
									  elseif($result['FCFS_GST_NO']==$gstvalue['SCGM_GST_NO']){
										  $gstselected='selected=selected';
									  }
									 
									 echo '<option '.$gstselected.' value="'.$gstvalue['SCGM_GST_NO'].'">'.$gstvalue['SCGM_GST_NO'].'</option>'; 
								  }
								}
								else{
									$gstselected='';
									if($result['FCFS_GST_NO']=='UNREGISTERED'){
										  $gstselected='selected=selected';
									  }
									echo '<option '.$gstselected.' value="UNREGISTERED">UNREGISTERED</option>';
								}
								?>
                        </select>
                    </td>
                    <td align="left">
                        <input type="text" value="<?php echo $result['PIN'];?>"
                            name="PIN[<?php echo $result['FCFS_ID'];?>]">
                    </td>
                    <td align="center">
                        <input type="text" value="<?php echo $sitecode; ?>" class="ho"
                            name="SC[<?php echo $result['FCFS_ID'];?>]" id="SC[<?php echo $result['FCFS_ID'];?>]"
                            maxlength="40" style="width:150px" readonly>
                        <span style='float:right;margin-top:10px;cursor:pointer;display:none'
                            class='s_<?php echo $result['FCFS_ID'];?>'><img class='<?php echo $result['CITY'];?>'
                                id='<?php echo $result['FCFS_ID'];?>' onclick='changeSitecode(this)'
                                src='../images/Arrow-refresh.png' width='24' height='24'></span>
                    </td>
                    <td align="center">
                        <textarea class='readonlytextbox' maxlength="1000" readonly=""
                            name="B_ADDRESS1[<?php echo $result['FCFS_ID'];?>]"><?php echo $b_address_1; ?></textarea>
                    </td>
                    <td align="center">
                        <textarea class='readonlytextbox' maxlength="1000" readonly=""
                            name="B_ADDRESS2[<?php echo $result['FCFS_ID']?>]"><?php echo $b_address_2; ?></textarea>
                    </td>
                    <td align="center">
                        <textarea class='readonlytextbox' maxlength="1000" readonly=""
                            name="B_ADDRESS3[<?php echo $result['FCFS_ID']?>]"><?php echo $b_address_3; ?></textarea>
                    </td>
                    <td align="left">
                        <input class='readonlytextbox' value="<?php echo $BILL_CITY; ?>" readonly=""
                            name="b_city[<?php echo $result['FCFS_ID']?>]">
                    </td>
                    <td align="left">
                        <input class='readonlytextbox' value="<?php echo $BILL_PIN; ?>" readonly=""
                            name="b_pincode[<?php echo $result['FCFS_ID']?>]">
                    </td>
                    <td align="left">
                        <input class='readonlytextbox' value="<?php echo $BILL_SITE_CODE;?>"
                            id="b_sitecode[<?php echo $result['FCFS_ID'];?>]"
                            name="b_sitecode[<?php echo $result['FCFS_ID'];?>]">
                        <span style='float:right;margin-top:10px;cursor:pointer;display:none'
                            class='b_<?php echo $result['FCFS_ID']?>'><img class='<?php echo $BILL_CITY; ?>'
                                id='<?php echo $result['FCFS_ID']?>' onclick='changeBSitecode(this)'
                                src='../images/Arrow-refresh.png' width='24' height='24'></span>

                        <input type='hidden' name="b_bill_to[<?php echo $result['FCFS_ID'];?>]" value="">

                        <input type='hidden' name="same_as_ship_to[<?php echo $result['FCFS_ID'];?>]" value="">
                    </td>


                    <td align="left">

                        <?php 
                            if(count($gstselectrow)>0 && is_array($gstselectrow))
                                { ?>
                        <select name="gstnumber[<?php echo $result['FCFS_ID'];?>]" class="form-control"
                            style='width: 200px;'>
                            <option value=''>select GST NO</option>
                            <?php 
                                foreach($gstselectrow as $gstkey=>$gstvalue){
                                    $gstselected='';
                                    if(count($gstselectrow)==1){
                                        $gstselected='selected=selected';
                                    }
                                    elseif($result['FCFS_GST_NO']==$gstvalue['SCGM_GST_NO']){
                                        $gstselected='selected=selected';
                                    }
                                    
                                    echo '<option '.$gstselected.' value="'.$gstvalue['SCGM_GST_NO'].'">'.$gstvalue['SCGM_GST_NO'].'</option>'; 
                                } ?>
                        </select>
                        <?php } else { ?>

                        <input type='text' id="unregistered" name="gstnumber[<?php echo $result['FCFS_ID'];?>]"
                            class="form-control" style='width: 120px; !important' value='UNREGISTERED' readonly>
                        <?php } 
                                /* else{
                                    $gstselected='';
                                    if($result['FCFS_GST_NO']=='UNREGISTERED'){
                                        $gstselected='selected=selected';
                                    }
                                    echo '<option '.$gstselected.' value="UNREGISTERED">UNREGISTERED</option>';
                                }*/ 
                                ?>

                    </td>

                    <td align="left"><?php 
						if($result['UPDATESTATUS']=='Y'){
							echo 'Y';
						}
						else{
							echo 'N';
						}
						 ?></td>
                </tr>
                <?php
					}
				}else{
					echo "<tr><td colspan='17' class='text-center'>No records found.</td></tr>";
				}
				?>
            </tbody>
        </table>
    </div>
    <br>
    <?php if(count($ret_res)>0 && $customer_status == 'A'){ ?>
    <button class="btn" type="submit" id="address_submit" name="submit" value="Submit" style="display: inline-block;">
        <i class="glyphicon glyphicon-ok"></i>&nbsp; Save & Submit
    </button>
    <?php } ?>
</form>

<div id='sitecodegeneratorl-console'>
</div>
<!-- Modal -->
<div id="myModal" class="modal fade" role="dialog">
    <div class="modal-dialog modal-lg">
    <!-- Modal content-->
    <div class=" modal-content">
        <div class="modal-header">
            <button type="button" class="close" data-dismiss="modal">&times;</button>
            <h4 class="modal-title">Get Billing Address</h4>
        </div>
        <form class="form-inline" role="form" id="bill-add-form">
            <div class="modal-body">
                <div class="table-responsive" style="max-height:350px">
                    <table cellspacing="0" border="0" width="100%" class="table">
                        <tr>
                            <td width="100" colspan="4">Select Type

                                <input onclick="defaultPrimaryAddress()" checked name="address_import"
                                value="from_feasibility" type="radio">&nbsp;&nbsp;Primary Address&nbsp;&nbsp;
                                <!--<inputonclick="clearPrimaryAddress()" name="address_import" value="from_feasibility"
                                type="radio">&nbsp;&nbsp;From Feasibility--> <!--added by ayyanar 15-01-25-->
                                <input name="address_import"
                                onclick="defaultNonPrimaryAddress()" value="from_install"
                                type="radio">&nbsp;&nbsp;From Customer
                            </td>
                        </tr>
                        <tr class='search-div'> <!--added by ayyanar 15-01-25-->
                            <td style="width: 245px;">
                               
                                <select id="search_state" name="search_state" onchange="getcity_billadd();">
                                    <option value="">Select State</option>
                                    <?php 
                                        foreach($primaryadd_state_rslt as $value){ ?>
                                    <option value="<?php echo $value['STATE']; ?>"><?php echo $value['STATE']; ?></option>
                                    <?php } ?>
                                </select>
                            </td>
                            <td style="width: 245px;">
                               <select id="search_city" name="search_city">
                                    <option value="">Select City</option>
                                </select> 
                            </td>
                            <td style="width: 245px;">
                                <select id="search_company" name="search_company">
                                    <option value="">Select Company</option>
                                    <option value="424">Sify Infinit Spaces Limited</option>
                                    <option value="425">Sify Digital Services Limited</option>
                                    <option value="82">Sify Technologies Limited</option>
                                    <option value="101">Sify Technologies Singapore</option>
                                    <option value="102">Sify Technologies North America Corporation</option>
                                </select>
                            </td >
                            <td>
                                <button type="button" onclick="defaultNonPrimary_Search_Address()" class="btn btn-default"><i
                                class="glyphicon glyphicon-search"></i>&nbsp;Search</button>
                            </td>
                           
                        </tr>

                        <tr class='message-div'> <!--added by ayyanar 15-01-25-->
                            <td width="100" colspan="4"> <p style="color:red"> <b> Note : If pincode is not available, Radio button will be automatically disabled. Only address having GSTN will reflect in the below</b></p></td>
                        </tr>
                        <tr>
                            <td colspan="4">
                                <table id="city_html" style="display:none">
                                    <img id="loader" style="display:none" src="../images/hourglass.gif">
                                </table>
                            </td>
                        </tr>
                    </table>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" onclick="Import()" type="button" data-dismiss="modal"
                    class="btn btn-default">Import</button>
            </div>
        </form>
    </div>

</div>
</div>
<style>
.rstar {
    color: red;
}
</style>
<script type="text/javascript" charset="utf8" src="includes/jquery.dataTables2.min.js"></script>


<script type="text/javascript">
//
// Updates "Select all" control in a data table
//

var jQuery = $.noConflict();
var table;
var rows_selected = [];
jQuery(document).ready(function() {
    jQuery('li.column_filter').on('keyup click', function() {
        ///filterColumn( $(this).parents('tr').attr('data-column') );
        //console.log($(this).attr("data-colftr"));
        //filterColumn($(this).attr("data-colftr"));
        $('#column_filter_dt').val($(this).attr("data-colftr"))
        $('#column_filter_dtfrm').submit();

    });
});

<?php if(count($ret_res)>0 && $customer_status == 'A'){ ?>

function updateDataTableSelectAllCtrl(table) {
    var $ = jQuery.noConflict();
    var $table = table.table().node();
    var $chkbox_all = $('tbody input[type="checkbox"]', $table);
    var $chkbox_checked = $('tbody input[type="checkbox"]:checked', $table);
    var chkbox_select_all = $('thead input[name="select_all"]', $table).get(0);

    // If none of the checkboxes are checked
    if ($chkbox_checked.length === 0) {
        chkbox_select_all.checked = false;
        if ('indeterminate' in chkbox_select_all) {
            chkbox_select_all.indeterminate = false;
        }

        // If all of the checkboxes are checked
    } else if ($chkbox_checked.length === $chkbox_all.length) {
        chkbox_select_all.checked = true;
        if ('indeterminate' in chkbox_select_all) {
            chkbox_select_all.indeterminate = false;
        }

        // If some of the checkboxes are checked
    } else {
        chkbox_select_all.checked = true;
        if ('indeterminate' in chkbox_select_all) {
            chkbox_select_all.indeterminate = true;
        }
    }
}

function findObjectByKey(array, key, value) {
    for (var i = 0; i < array.length; i++) {
        if (array[i][key] === value) {
            return i;
        }
    }
    return -1;
}

jQuery(document).ready(function() {

    // Array holding selected row IDs

    //var table = jQuery('#sitecodegeneratorl').DataTable();

    jQuery.fn.dataTable.Api.register('page.jumpToData()', function(data, column) {
        var pos = this.column(column, {
            order: 'current'
        }).data().indexOf(data);
        if (pos >= 0) {
            var page = Math.floor(pos / this.page.info().length);
            this.page(page).draw(false);
        }
        return this;
    });
    table = jQuery('#sitecodegeneratorl').DataTable({

        'columnDefs': [{
            'targets': 0,
            'searchable': false,
            'orderable': false,
            'width': '1%',
            'className': 'dt-body-center',

        }, {
            "targets": [16],
            "visible": false,
        }],
        "visible": false,
        "scrollX": true,
        'order': [6, 'asc'],
        'rowCallback': function(row, data, dataIndex) {
            // Get row ID
            var rowId = data[0];

            // If row ID is in the list of selected row IDs
            //if(jQuery.inArray(rowId, rows_selected) !== -1){
            if (findObjectByKey(rows_selected, 'rowId', rowId) !== -1) {
                jQuery(row).find('input[type="checkbox"]').prop('checked', true);
                jQuery(row).addClass('selected');
            }
        },
        "lengthMenu": [
            [10, 20, 50, 100, 200, 500],
            [10, 20, 50, 100, 200, 500]
        ]

    });

    function filterColumn(val) {
        table.column(16).search(val).draw();
    }

    //filterColumn('N');
    // Handle click on checkbox
    jQuery('#sitecodegeneratorl tbody').on('click', 'input[type="checkbox"]', function(e) {
        var $row = $(this).closest('tr');

        // Get row data
        var data = table.row($row).data();
        var element = $row;
        // Get row ID
        var rowId = data[0];
        var cvalue = $(this).val();
        // Determine whether row ID is in the list of selected row IDs 
        //var index = jQuery.inArray(rowId, rows_selected);

        var index = findObjectByKey(rows_selected, 'rowId', rowId);
        // If checkbox is checked and row ID is not in list of selected row IDs
        if (this.checked && index === -1) {
            rows_selected.push({
                rowId: rowId,
                key: cvalue
            });
            //rows_selected[cvalue]=rowId;
            // Otherwise, if checkbox is not checked and row ID is in list of selected row IDs
        } else if (!this.checked && index !== -1) {
            rows_selected.splice(index, 1);
        }

        if (this.checked) {
            $row.addClass('selected');
        } else {
            $row.removeClass('selected');
        }

        // Update state of "Select all" control
        updateDataTableSelectAllCtrl(table);

        // Prevent click event from propagating to parent
        e.stopPropagation();
    });;

    // Handle click on table cells with checkboxes
    jQuery('#sitecodegeneratorl').on('click', 'tbody td input.checkrow, thead th:first-child', function(e) {
        jQuery(this).parent().find('input[type="checkbox"]').trigger('click');
    });

    // Handle click on "Select all" control
    jQuery('thead input[name="select_all"]', table.table().container()).on('click', function(e) {
        console.log('checked');
        if (this.checked) {
            jQuery('#sitecodegeneratorl tbody input[type="checkbox"]:not(:checked)').trigger('click');
        } else {
            jQuery('#sitecodegeneratorl tbody input[type="checkbox"]:checked').trigger('click');
        }
        // Prevent click event from propagating to parent
        e.stopPropagation();
    });
    // Handle table draw event
    table.on('draw', function() {
        // Update state of "Select all" control
        updateDataTableSelectAllCtrl(table);
    });
    jQuery('#addr_form').on('submit', function(e) {
        e.preventDefault();
        var form = this;
        var paramsdata = table.$('input,select,textarea').serialize();
        var sarr = [];
        var customer_no = jQuery("#customer_no").val();
        var ret = 0;
        if (rows_selected.length === 0) {
            alert('Please select at least one check box!');
            ret++;
            return false;
        } else if (!customer_no) {
            alert('Please map the party to Account Number');
            ret++;
            return false;
        } else {
            var SiteCodeHolder = new Array();
            jQuery.each(rows_selected, function(index, objarr) {






                if (jQuery.trim(table.$('textarea[name="ADDRESS1[' + objarr.key + ']"]')
                        .val()) == '') {
                    table.page.jumpToData(objarr.rowId, 0);
                    alert('Shipping Address 1 Cannot be blank!');
                    table.$('textarea[name="ADDRESS1[' + objarr.key + ']"]').focus();
                    ret++;
                    return false;
                }
                if (jQuery.trim(table.$('textarea[name="ADDRESS2[' + objarr.key + ']"]')
                        .val()) == '') {
                    table.page.jumpToData(objarr.rowId, 0);
                    alert('Shipping Address 2 Cannot be blank!');
                    table.$('textarea[name="ADDRESS2[' + objarr.key + ']"]').focus();
                    ret++;
                    return false;
                }
                if (jQuery.trim(table.$('input[name="CITY[' + objarr.key + ']"]').val()) ==
                    '') {
                    table.page.jumpToData(objarr.rowId, 0);
                    alert('Shipping city Cannot be blank!');
                    table.$('input[name="CITY[' + objarr.key + ']"]').focus();
                    ret++;
                    return false;
                }
                if (jQuery.trim(table.$('textarea[name="B_ADDRESS1[' + objarr.key + ']"]')
                        .val()) == '') {
                    table.page.jumpToData(objarr.rowId, 0);
                    alert('Billing Address 1 Cannot be blank!');
                    table.$('textarea[name="B_ADDRESS1[' + objarr.key + ']"]').focus();
                    ret++;
                    return false;
                }
                /* if (jQuery.trim(table.$('textarea[name="B_ADDRESS2[' + objarr.key + ']"]').val()) == '') {
                	table.page.jumpToData( objarr.rowId, 0 );
                	alert('Billing Address 2 Cannot be blank!');
                	table.$('textarea[name="B_ADDRESS2[' + objarr.key + ']"]').focus();
                	ret++;
                	return false;
                } */
                if (jQuery.trim(table.$('input[name="SC[' + objarr.key + ']"]').val()) == '') {
                    table.page.jumpToData(objarr.rowId, 0);
                    alert('Site Code Cannot be blank!');
                    table.$('input[name="SC[' + objarr.key + ']"]').focus();
                    ret++;
                    return false;
                }
                if (jQuery.trim(table.$('select[name="gstnumber[' + objarr.key + ']"]')
                        .val()) == '') {
                    table.page.jumpToData(objarr.rowId, 0);
                    alert('Select GST NO!');
                    table.$('select[name="gstnumber[' + objarr.key + ']"]').focus();
                    ret++;
                    return false;
                }

                var sh_sc = table.$('input[name="SC[' + objarr.key + ']"]').val();

                var PRI_LINK_ID = table.$('input[name="PRI_LINK_ID[' + objarr.key + ']"]')
                    .val();

                if (sh_sc != '' && PRI_LINK_ID == '') {
                    jQuery.ajax({
                        url: 'ajax.php',
                        dataType: 'json',
                        async: false,
                        data: {
                            "token": "siteCodeUniqueCheck",
                            "sh_sc": sh_sc.trim()
                        },
                        success: function(sc_res) {
                            if (sc_res.data == "duplicate") {
                                table.page.jumpToData(objarr.rowId, 0);

                                //alert('Generated site code is already existing. Please refresh to create new site code');
                                ret++;
                            }
                        }
                    });
                }
                if (ret > 0) {
                    var dup_city = $('input[name="CITY[' + objarr.key + ']"]').val();
                    var dup_site_code = $('input[name="SC[' + objarr.key + ']"]').val();
                    var dup_fcfs_id = objarr.key;
                    //alert("dup_fcfsid"+dup_fcfs_id);alert("dup_city"+dup_city); 
                    //alert("dup_sc"+dup_site_code);

                    changeDuplicSitecode(dup_city, dup_site_code, dup_fcfs_id);

                    table.page.jumpToData(objarr.rowId, 0);
                    //table.$('input[name="SC[' + objarr.key + ']"]').focus();
                    //table.$('.s_'+objarr.key).show();
                    //return false;
                }
                var address_opt = jQuery("input[name='address_import']:checked");

                var bt_sc = table.$('input[name="b_sitecode[' + objarr.key + ']"]').val();
                var b_bill_to = table.$('input[name="b_bill_to[' + objarr.key + ']"]').val();

                // if (bt_sc != '' && address_opt.val() != "from_install" && PRI_LINK_ID == '' &&
                    // b_bill_to == '') {
                    // jQuery.ajax({
                        // url: 'ajax.php',
                        // dataType: 'json',
                        // async: false,
                        // data: {
                            // "token": "siteCodeUniqueCheck",
                            // "bt_sc": bt_sc.trim()
                        // },
                        // success: function(sc_res) {
                            // if (sc_res.data == "duplicate") {
                                // table.page.jumpToData(objarr.rowId, 0);
                                // alert(
                                    // 'Generated site code is already existing. Please refresh to create new site code'
                                // );
                                // ret++;
                            // }
                        // }
                    // });

                    // if (ret > 0) {
                        // table.page.jumpToData(objarr.rowId, 0);
                        // table.$('input[name="b_sitecode[' + objarr.key + ']"]').focus();
                        // table.$('.b_' + objarr.key).show();
                        // return false;
                    // }
                // }

            });
        }
        console.log(sarr);

        if (ret == 0) {

            $('#pageloader').fadeIn();
            var customer_no = jQuery("#customer_no").val();
            extradata = '&' + $.param({
                'token': 'insertAddressALL',
                'customer_acc_no': customer_no
            });

            jQuery.ajax({
                url: 'ajax.php',
                dataType: 'json',
                method: 'post',
                async: false,
                data: paramsdata + '' + extradata,
                success: function(res) {
                    setTimeout(function() {
                        $('#pageloader').fadeOut("slow");
                    }, 500);
                    console.log(res);
                    if (res.msg == 'success') {
                        $("#address_search").click(); // added by ayyanar 09-04-2024
                        //window.location.href = "<?php echo $_SERVER['PHP_SELF']; ?>";
                    }
                }
            });
        }
    });



});

<?php } ?>


var cust_name = '';
var A1 = 'A1';
var A2 = 'A2';
var A3 = 'A3';
var TapCity = '';
jQuery(document).ready(function() {
    jQuery('#batch_id').keyup(function() {
        //jQuery('#group_id').val('');
    });
    jQuery('#group_id').keyup(function() {
        //jQuery('#batch_id').val('');
    });

    jQuery('#address_search').click(function() {
        if ( /*jQuery.trim(jQuery('#batch_id').val()) == '' && */ jQuery.trim(jQuery('#ref_id')
                .val()) == '' && jQuery.trim(jQuery('#p2p_ref_id').val()) == '') {
            alert(' Ref ID or P2P Ref ID cannot be blank!');
            jQuery('#batch_id').focus();
            return false;
        } else {
            jQuery('#SearchForm').submit();
        }
    });

    jQuery('#gst_dashboard').click(function() {
        window.open('../gst/gst_creation.php#/dashboard');
    });


});

var verifySC = function(sc_feas_id, sc) {
    if (sc.trim() != '') {
        jQuery.getJSON('ajax.php?site_code_check=true&sc_feas_id=' + sc_feas_id + '&sc=' + sc, function(sc_res) {
            if (!sc_res.result) {
                alert('Site Code already exists!');
                jQuery(this).focus();
                jQuery(this).val('');
            }
        });
    }
};

var fillBillingInfo = function(val) {

    defaultPrimaryAddress();

    removeAddressInfo();
    if (val.trim() != '' && val.trim() == 'respective') {
        if (rows_selected.length === 0) {
            alert('Please select at least one check box!');
            return false;
        }

        jQuery.each(rows_selected, function(index, objarr) {
            table.$('textarea[name="B_ADDRESS1[' + objarr.key + ']"]').val(table.$(
                'textarea[name="ADDRESS1[' + objarr.key + ']"]').val());
            table.$('textarea[name="B_ADDRESS2[' + objarr.key + ']"]').val(table.$(
                'textarea[name="ADDRESS2[' + objarr.key + ']"]').val());
            table.$('textarea[name="B_ADDRESS3[' + objarr.key + ']"]').val(table.$(
                'textarea[name="ADDRESS3[' + objarr.key + ']"]').val());

            table.$('input[name="b_city[' + objarr.key + ']"]').val(table.$('input[name="CITY[' + objarr
                .key + ']"]').val());

            table.$('input[name="b_pincode[' + objarr.key + ']"]').val(table.$('input[name="PIN[' + objarr
                .key + ']"]').val());

            table.$('input[name="b_sitecode[' + objarr.key + ']"]').val(table.$('input[name="SC[' + objarr
                .key + ']"]').val());

            table.$('input[name="same_as_ship_to[' + objarr.key + ']"]').val('Y');


        });
    } else {
        if (rows_selected.length === 0) {
            alert('Please select at least one check box!');
            return false;
        }
        $('#myModal').modal({
            show: 'true'
        });
    }
};

var removeAddressInfo = function() {

    jQuery.each(rows_selected, function(index, objarr) {
        table.$('textarea[name="B_ADDRESS1[' + objarr.key + ']"]').val('');
        table.$('textarea[name="B_ADDRESS2[' + objarr.key + ']"]').val('');
        table.$('textarea[name="B_ADDRESS3[' + objarr.key + ']"]').val('');
        table.$('input[name="b_city[' + objarr.key + ']"]').val('');
        table.$('input[name="b_pincode[' + objarr.key + ']"]').val('');
        table.$('input[name="b_sitecode[' + objarr.key + ']"]').val('');
        table.$('input[name="b_bill_to[' + objarr.key + ']"]').val('');
        table.$('input[name="same_as_ship_to[' + objarr.key + ']"]').val('');
    });
};

var removeAddressInfoSingle = function(v) {


    if (rows_selected.length == 0) {
        jQuery('input[name="bill_to_specific"]').removeAttr('checked');
    }
    table.$('textarea[name="B_ADDRESS1[' + v + ']"]').val('');
    table.$('textarea[name="B_ADDRESS2[' + v + ']"]').val('');
    table.$('textarea[name="B_ADDRESS3[' + v + ']"]').val('');
    table.$('input[name="b_city[' + v + ']"]').val('');
    table.$('input[name="b_pincode[' + v + ']"]').val('');
    table.$('input[name="b_sitecode[' + v + ']"]').val('');
};



jQuery('#tbl_ac').hide();

jQuery("#feasibility_id").keypress(function(evt) {
    var myval = jQuery(this);
    setTimeout(function() {
        myval.val(myval.val().replace(/[^0-9]/g, ''));
    }, 100);
});

var validateSpe = function(cur) {
    cur.value = /[^a-zA-Z0-9 -]/g.test(cur.value) ? cur.value.slice(0, -1) : cur.value;
};
var checkAll = function() {
    jQuery('input[name="bill_to_specific"]').removeAttr('checked');

    jQuery(table.$('input[name="feas_id[]"]')).each(function(k, v) {
        v.checked = table.$('#wll_check_all:checked').length ? true : false;
    });
};
var onSubmit = function() {
    var checked = jQuery("input[name='address_import']:checked");
    if (checked.length === 0) {
        alert('Please select type.');
        return false;
    } else if (jQuery.trim(jQuery('#city').val()) == '') {
        alert('Please enter city.');
        jQuery('#city').focus();
        return false;
    }
};

var GetAddress = function() {
    var city = jQuery("#city");
    var checked = jQuery("input[name='address_import']:checked");

    if (checked.length === 0) {
        alert('Please select type.');
        return false;
    } else if (city.val() == '') {
        alert('Enter city');
        city.focus();
        return false;
    }
    jQuery('#city_html').html('<img style="margin-left: 50%;" id="loader" src="../images/hourglass.gif">').show();
    jQuery.getJSON('ajax.php?type=' + checked.val() + '&cust_name=' + jQuery('#cust_name_Pop').val() +
        '&token=getSiteDetails&city=' + city.val().trim(),
        function(sc_res) {
            var html = '';
            var th =
                '<tr><th>&nbsp;</th><th width="300px">Address 1</th>	<th>Address 2</th><th>Address 3</th><th>City</th><th>Pincode</th><th>SITE CODE</th><th>BILL TO ID</th></tr>';
            if (sc_res != '') {
                if (sc_res.length > 0) {
                    jQuery.each(sc_res, function(key, sel) {
                        var A1 = (sel.ADDR1 === null) ? '-' : sel.ADDR1.trim();
                        var A2 = (sel.ADDR3 === null) ? '-' : sel.ADDR3.trim();
                        var A3 = (sel.ADDR3 === null) ? '-' : sel.ADDR3.trim();
                        var city = (sel.CITY === null) ? '-' : sel.CITY.trim();
                        var pin = (sel.PIN === null) ? '-' : sel.PIN.trim();
                        if (typeof(sel.SITE_USE_ID) == 'undefined')
                            var SITE_USE_ID = '-';
                        else
                            var SITE_USE_ID = (sel.SITE_USE_ID === null) ? '-' : sel.SITE_USE_ID.trim();

                        if (typeof(sel.SITE_CODE) == 'undefined')
                            var SITE_CODE = '-';
                        else
                            var SITE_CODE = (sel.SITE_CODE === null) ? '-' : sel.SITE_CODE.trim();


                        html += '<tr><td><input name="choose_A" type="radio"></td><td>' + A1 +
                            '</td><td>' + A2 + '</td><td>' + A3 + '</td><td>' + city + '</td><td>' +
                            pin + '</td><td>' + SITE_CODE + '</td><td>' + SITE_USE_ID + '</td></tr>';
                    });
                } else {
                    html += '<tr><td colspan="4">No address found.</td></tr>';
                }
            } else {
                html += '<tr><td colspan="4">No address found.</td></tr>';
            }
            jQuery('#city_html').html(th + html).show();
        });
}

var sameAsAddress = function(val, feas_id, token) {
    if (val == '') {
        return false;
    }

    if (token == 'A1')
        table.$('textarea[name="B_ADDRESS1[' + feas_id + ']"]').val(val);

    if (token == 'A2')
        table.$('textarea[name="B_ADDRESS2[' + feas_id + ']"]').val(val);

    if (token == 'A3')
        table.$('textarea[name="B_ADDRESS3[' + feas_id + ']"]').val(val);
};



//added 19.01.2022
var validateNewSiteCode = function(newSitecode) {
    let isvalid;
    jQuery.ajax({
        url: 'ajax.php',
        dataType: 'json',
        async: false,
        data: {
            "token": "siteCodeUniqueCheck",
            "sh_sc": newSitecode.trim()
        },
        success: function(sc_res) {

            isvalid = sc_res.data;
            /*						
            						if(sc_res.data=="duplicate"){
            							
            							alert('Generated site code is already existing. Please refresh to create new site code');
            							ret++;
            						} */
        }
    });

    return isvalid;
}

var regenerateSiteCode = function(city) {

    let scode;
    jQuery.ajax({
        url: 'ajax.php',
        dataType: 'json',
        async: false,
        data: {
            "token": "getSitecodeFromFeasibility",
            "city": city.trim()
        },
        success: function(sc_res) {

            scode = sc_res.SITECODE_UPDATE;
            //let isValidSiteCode = validateSiteCode(sc_res.SITECODE_UPDATE);   
            //table.$('input[name="SC[' + feas + ']"]').val(sc_res.SITECODE_UPDATE);
        }
    });

    return scode;
}


var changeSitecode = function(cur) {
    var city = cur.className;
    var feas = cur.id;

    var newSitecode = regenerateSiteCode(city);
    var isValid = validateNewSiteCode(newSitecode);

    if (isValid == "duplicate") {
        while (isValid == "duplicate") {
            newSitecode = regenerateSiteCode(city);
            isValid = validateNewSiteCode(newSitecode);
        }
    }
    table.$('input[name="SC[' + feas + ']"]').val(newSitecode);
};
var changeDuplicSitecode = function(dcity, dstcode, dfcfs_id) { //alert(dcity); alert(dfcfs_id);
    var city = dcity;
    var feas = dfcfs_id; // alert("fcfs_id=>"+feas);
    //return false;
    var newSitecode = regenerateSiteCode(city); //	alert(newSitecode);
    var isValid = validateNewSiteCode(newSitecode);

    if (isValid == "duplicate") {
        while (isValid == "duplicate") {
            newSitecode = regenerateSiteCode(city);
            isValid = validateNewSiteCode(newSitecode);
        }
    }
    //alert("newsite"+newSitecode);
    table.$('input[name="SC[' + feas + ']"]').val(newSitecode);
};

var changeBSitecode = function(cur) {
    var city = cur.className;
    var feas = cur.id;
    jQuery.ajax({
        url: 'ajax.php',
        dataType: 'json',
        async: false,
        data: {
            "token": "getSitecodeFromFeasibility",
            "city": city.trim()
        },
        success: function(sc_res) {
            table.$('input[name="b_sitecode[' + feas + ']"]').val(sc_res.SITECODE_UPDATE);
        }
    });
};

var Import = function() {
    var checked = jQuery("input[name='choose_A']:checked");
    if (checked.length == 0) {
        alert('Select any one Billing Address');
        return false;
    }
    var A1 = '';
    var A2 = '';
    var A3 = '';
    var CITY = '';
    var PIN = '';
    var SITE_CODE = '';
    var BILL_TO_ID = '';

    jQuery.each(checked, function(k, f) {
        A1 = jQuery(this).parent().next().next().next().html();
        A2 = jQuery(this).parent().next().next().next().next().html();
        A3 = jQuery(this).parent().next().next().next().next().next().html();
        CITY = jQuery(this).parent().next().next().next().next().next().next().html();
        PIN = jQuery(this).parent().next().next().next().next().next().next().next().html();
        SITE_CODE = jQuery(this).parent().next().next().next().next().next().next().next().next().html();
        BILL_TO_ID = jQuery(this).parent().next().next().next().next().next().next().next().next().next().html();
    });

    var checked = jQuery("input[name='feas_id[]']:checked");

    var add_checked = jQuery("input[name='address_import']:checked");


    jQuery.each(rows_selected, function(index, objarr) {
        table.$('textarea[name="B_ADDRESS1[' + objarr.key + ']"]').val(A1);
        table.$('textarea[name="B_ADDRESS2[' + objarr.key + ']"]').val(A2);
        table.$('textarea[name="B_ADDRESS3[' + objarr.key + ']"]').val(A3);
        table.$('input[name="b_city[' + objarr.key + ']"]').val(CITY);
        table.$('input[name="b_pincode[' + objarr.key + ']"]').val(PIN);
        table.$('input[name="b_sitecode[' + objarr.key + ']"]').val(SITE_CODE);
        table.$('input[name="b_bill_to[' + objarr.key + ']"]').val(BILL_TO_ID);

        if (add_checked.val() == "from_install") {
            table.$('textarea[name="ADDRESS1[' + objarr.key + ']"]').attr('readonly', true);
            table.$('textarea[name="ADDRESS2[' + objarr.key + ']"]').attr('readonly', true);
            table.$('textarea[name="ADDRESS3[' + objarr.key + ']"]').attr('readonly', true);
        } else {
            table.$('textarea[name="ADDRESS1[' + objarr.key + ']"]').attr('readonly', false);
            table.$('textarea[name="ADDRESS2[' + objarr.key + ']"]').attr('readonly', false);
            table.$('textarea[name="ADDRESS3[' + objarr.key + ']"]').attr('readonly', false);

            if (add_checked.val() == "address_import") {
                jQuery.getJSON('ajax.php?token=getSitecodeFromFeasibility&city=' + CITY.trim(), function(
                    sc_res) {
                    table.$('input[name="b_sitecode[' + objarr.key + ']"]').val(sc_res
                        .SITECODE_UPDATE);
                });
            }
        }
    });
}

var defaultPrimaryAddress = function() {
    $('#bill-add-form')[0].reset();
    $(".search-div").hide();
    jQuery('#city_html').html('<img style="margin-left: 50%;" id="loader" src="../images/hourglass.gif">').show();
    jQuery.ajax({
        url: 'ajax.php',
        dataType: 'json',
        async: false,
        data: {
            "token": "defaultPrimaryAddress",
            "cust_no": jQuery('#customer_no').val()
        },
        success: function(sc_res) {
            var html = '';
            var th =
            '<tr><th>&nbsp;</th><th>COMPANY </th><th>GST NO</th><th width="300px">Address 1</th>	<th>Address 2</th><th>Address 3</th><th>City</th><th>Pincode</th><th>SITE CODE</th><th>BILL TO ID</th></tr>';
            if (sc_res != '') {
                if (sc_res.length > 0) {
                    jQuery.each(sc_res, function(key, sel) {
						if (sel.ORG_ID == '425' || sel.ORG_ID == '82' || sel.ORG_ID == '101') {
                        var A1 = (sel.ADDR1 === null) ? '-' : sel.ADDR1.trim();
                        var A2 = (sel.ADDR2 === null) ? '-' : sel.ADDR2.trim();
                        var A3 = (sel.ADDR3 === null) ? '-' : sel.ADDR3.trim();
                        var city = (sel.CITY === null) ? '-' : sel.CITY.trim();
                        var pin = (sel.PIN === null) ? '-' : sel.PIN.trim();
                        var gst_no = (sel.GST_NO === null) ? '-' : sel.GST_NO.trim();
                        var comp = '';
                        if (sel.ORG_ID == '424') {
                            comp = "Sify Infinit Spaces Limited"
                        }
                        if (sel.ORG_ID == '425') {
                            comp = "Sify Digital Services Limited"
                        }
                        if (sel.ORG_ID == '82') {
                            comp = "Sify Technologies Limited"
                        }
                        if (sel.ORG_ID == '101') {
                            comp = "Sify Technologies Singapore"
                        }
                        if (sel.ORG_ID == '102') {
                            comp = "Sify Technologies North America Corporation"
                        }
                        if (typeof(sel.SITE_USE_ID) == 'undefined')
                            var SITE_USE_ID = '-';
                        else
                            var SITE_USE_ID = (sel.SITE_USE_ID === null) ? '-' : sel.SITE_USE_ID
                                .trim();

                        if (typeof(sel.SITE_CODE) == 'undefined')
                            var SITE_CODE = '-';

                        else
                            var SITE_CODE = (sel.SITE_CODE === null) ? '-' : sel.SITE_CODE
                                .trim();

                                html += '<tr><td><input name="choose_A" type="radio"></td><td>' + comp + '</td><td>' + gst_no +
                                '</td><td>' + A1 +'</td><td>' + A2 + '</td><td>' + A3 + '</td><td>' + city +'</td><td>' + pin + '</td><td>' + SITE_CODE + '</td><td>' + SITE_USE_ID + '</td></tr>';
					}				
                    });
                } else {
                    html += '<tr><td colspan="4">No address found.</td></tr>';
                }
            } else {
                html += '<tr><td colspan="4">No address found.</td></tr>';
            }
            jQuery('#city_html').html(th + html).show();
        }
    });
};

//added by ayyanar 15-01-25
$(".search-div").hide();
$(".message-div").hide();

var defaultNonPrimaryAddress = function() { 
    $("#city_html").hide();
    $(".search-div").show();
}

var defaultNonPrimary_Search_Address = function() {
    $('#city_html').hide();
    jQuery('#city_html').html('<img style="margin-left: 50%;" id="loader" src="../images/hourglass.gif">').show();
    jQuery.ajax({
        url: 'ajaxProposal.php',
        dataType: 'json',
        async: false,
        data: {
            "token": "defaultNonPrimaryAddress",
            "cust_name": jQuery('#cust_name_Pop').val(),
            "cust_id": jQuery('#customer_id').val(),
            "state": jQuery('#search_state').val(),
            "city": jQuery('#search_city').val(),
            "company": jQuery('#search_company').val()
        },
        success: function(sc_res) {
            var html = '';
            var th =
            '<tr><th>&nbsp;</th><th>COMPANY</th> <th>GST NO</th><th width="300px">Address 1</th>	<th>Address 2</th><th>Address 3</th><th>City</th><th>Pincode</th><th>SITE CODE</th><th>BILL TO ID</th> </tr>'; // added by ayyanar 15-01-25
            if (sc_res != '') {
                if (sc_res.length > 0) {
                    jQuery.each(sc_res, function(key, sel) {
						if (sel.ORG_ID == '425' || sel.ORG_ID == '82' || sel.ORG_ID == '101') {
                        var A1 = (sel.ADDR1 === null) ? '-' : sel.ADDR1.trim();
                        var A2 = (sel.ADDR2 === null) ? '-' : sel.ADDR2.trim();
                        var A3 = (sel.ADDR3 === null) ? '-' : sel.ADDR3.trim();
                        var city = (sel.CITY === null) ? '-' : sel.CITY.trim();
                        var pin = (sel.PIN === null) ? '-' : sel.PIN.trim();
                        var gst_no = (sel.GST_NO === null) ? '-' : sel.GST_NO.trim();
                        if (sel.ORG_ID == '424') {
                            comp = "Sify Infinit Spaces Limited"
                        }
                        if (sel.ORG_ID == '425') {
                            comp = "Sify Digital Services Limited"
                        }
                        if (sel.ORG_ID == '82') {
                            comp = "Sify Technologies Limited"
                        }
                        if (sel.ORG_ID == '101') {
                            comp = "Sify Technologies Singapore"
                        }
                        if (sel.ORG_ID == '102') {
                            comp = "Sify Technologies North America Corporation"
                        }
                        if (typeof(sel.SITE_USE_ID) == 'undefined')
                            var SITE_USE_ID = '-';
                        else
                            var SITE_USE_ID = (sel.SITE_USE_ID === null) ? '-' : sel.SITE_USE_ID
                                .trim();

                        if (typeof(sel.SITE_CODE) == 'undefined')
                            var SITE_CODE = '-';
                        else
                            var SITE_CODE = (sel.SITE_CODE === null) ? '-' : sel.SITE_CODE
                                .trim();

                        // added by ayyanar 15-01-25
                        if(pin == '-'){
                            var radio_field = '<input name="choose_A" type="radio" disabled >';
                        }else{
                            var radio_field = '<input name="choose_A" type="radio" >';
                        }

                        html += '<tr><td>' + radio_field +'</td><td>' + comp + '</td><td>' + gst_no +
                            '</td><td>' + A1 +'</td><td>' + A2 + '</td><td>' + A3 + '</td><td>' + city +
                            '</td><td>' + pin + '</td><td>' + SITE_CODE + '</td><td>' + SITE_USE_ID + '</td></tr>';
					}
                    });
                } else {
                    html += '<tr><td colspan="4">No address found.</td></tr>';
                }
            } else {
                html += '<tr><td colspan="4">No address found.</td></tr>';
            }
            jQuery('#city_html').html(th + html).show();
            $(".message-div").show();
        }
    });
};


var getcity_billadd = function(){ // added by ayyanar 15-01-25
    
    jQuery.ajax({
        url: 'ajaxProposal.php',
        dataType: 'json',
        async: false,
        data: {
            "token": "getcity_billadd",
            "state": jQuery('#search_state').val()
        },
        success: function(sc_res) {
            var html = '<option value="">Select City</option>';
            if (sc_res != '') {
                if (sc_res.length > 0) {
                    jQuery.each(sc_res, function(key, sel) {
                        var city = (sel.CITY === null) ? '-' : sel.CITY.trim();
                       
                        html += '<option value="'+city+'">'+city+'</option>';
                    });
                } 
            } 
            jQuery('#search_city').html(html);
        }
    });
}


$(".individualSave").on("click", function() {
    var FCFS_ID = $(this).attr('id');
    var ret = 0;
    var customer_acc_no = jQuery("#customer_no").val();
    if (rows_selected.length === 0) {
        alert('Please select at least one check box!');
        ret++;
        return false;
    } else if (!customer_acc_no) {
        alert('Please map the party to Account Number');
        ret++;
        return false;
    } else {
        if (jQuery.trim(table.$('textarea[name="ADDRESS1[' + FCFS_ID + ']"]').val()) == '') {
            alert('Shipping Address 1 Cannot be blank!');
            table.$('textarea[name="ADDRESS1[' + FCFS_ID + ']"]').focus();
            ret++;
            return false;
        }
        if (jQuery.trim(table.$('textarea[name="ADDRESS2[' + FCFS_ID + ']"]').val()) == '') {

            alert('Shipping Address 2 Cannot be blank!');
            table.$('textarea[name="ADDRESS2[' + FCFS_ID + ']"]').focus();
            ret++;
            return false;
        }
        if (jQuery.trim(table.$('input[name="CITY[' + FCFS_ID + ']"]').val()) == '') {

            alert('Shipping city Cannot be blank!');
            table.$('input[name="CITY[' + FCFS_ID + ']"]').focus();
            ret++;
            return false;
        }
        if (jQuery.trim(table.$('textarea[name="B_ADDRESS1[' + FCFS_ID + ']"]').val()) == '') {

            alert('Billing Address 1 Cannot be blank!');
            table.$('textarea[name="B_ADDRESS1[' + FCFS_ID + ']"]').focus();
            ret++;
            return false;
        }
        /* if (jQuery.trim(table.$('textarea[name="B_ADDRESS2[' + FCFS_ID + ']"]').val()) == '') {
        	
        	alert('Billing Address 2 Cannot be blank!');
        	table.$('textarea[name="B_ADDRESS2[' + FCFS_ID + ']"]').focus();
        	ret++;
        	return false;
        } */
        if (jQuery.trim(table.$('input[name="SC[' + FCFS_ID + ']"]').val()) == '') {

            alert('Site Code Cannot be blank!');
            table.$('input[name="SC[' + FCFS_ID + ']"]').focus();
            ret++;
            return false;
        }
        if (jQuery.trim(table.$('select[name="gstnumber[' + FCFS_ID + ']"]').val()) == '') {

            alert('Select GST NO!');
            table.$('select[name="gstnumber[' + FCFS_ID + ']"]').focus();
            ret++;
            return false;
        }

        var sh_sc = table.$('input[name="SC[' + FCFS_ID + ']"]').val();

        var PRI_LINK_ID = table.$('input[name="PRI_LINK_ID[' + FCFS_ID + ']"]').val();

        if (sh_sc != '' && PRI_LINK_ID == '') {
            jQuery.ajax({
                url: 'ajax.php',
                dataType: 'json',
                async: false,
                data: {
                    "token": "siteCodeUniqueCheck",
                    "sh_sc": sh_sc.trim()
                },
                success: function(sc_res) {
                    if (sc_res.data == "duplicate") {


                        //alert('Generated site code is already existing. Please refresh to create new site code');
                        ret++;
                    }
                }
            });
        }
        if (ret > 0) {
            /*Prabu Added on 16-08-23 for duplicate sitecode*/
            var dup_city = $('input[name="CITY[' + FCFS_ID + ']"]').val();
            var dup_fcfs_id = FCFS_ID;
            //alert(dup_fcfs_id);

            changeDuplicSitecode(dup_city, dup_fcfs_id);
            //table.$('input[name="SC[' + FCFS_ID + ']"]').focus();
            //table.$('.s_'+FCFS_ID).show();
            //return false;
        }
        var address_opt = jQuery("input[name='address_import']:checked");

        var bt_sc = table.$('input[name="b_sitecode[' + FCFS_ID + ']"]').val();
        var b_bill_to = table.$('input[name="b_bill_to[' + FCFS_ID + ']"]').val();

        if (bt_sc != '' && address_opt.val() != "from_install" && PRI_LINK_ID == '' && b_bill_to == '') {
            jQuery.ajax({
                url: 'ajax.php',
                dataType: 'json',
                async: false,
                data: {
                    "token": "siteCodeUniqueCheck",
                    "bt_sc": bt_sc.trim()
                },
                success: function(sc_res) {
                    if (sc_res.data == "duplicate") {

                        alert(
                            'Generated site code is already existing. Please refresh to create new site code'
                        );
                        ret++;
                    }
                }
            });

            if (ret > 0) {

                table.$('input[name="b_sitecode[' + FCFS_ID + ']"]').focus();
                table.$('.b_' + FCFS_ID).show();
                return false;
            }
        }

    }


    var ADDRESS1 = jQuery.trim(table.$('textarea[name="ADDRESS1[' + FCFS_ID + ']"]').val());

    var PRI_LINK_ID_L = jQuery.trim(table.$('[name="PRI_LINK_ID[' + FCFS_ID + ']"]').val());
    var FSTATE = jQuery.trim(table.$('[name="FSTATE[' + FCFS_ID + ']"]').val());
    var gstnumber = jQuery.trim(table.$('[name="gstnumber[' + FCFS_ID + ']"]').val());

    var ADDRESS2 = jQuery.trim(table.$('textarea[name="ADDRESS2[' + FCFS_ID + ']"]').val());
    var ADDRESS3 = jQuery.trim(table.$('textarea[name="ADDRESS3[' + FCFS_ID + ']"]').val());
    var CITY = jQuery.trim(table.$('input[name="CITY[' + FCFS_ID + ']"]').val());
    var PIN = jQuery.trim(table.$('input[name="PIN[' + FCFS_ID + ']"]').val());
    var SC = jQuery.trim(table.$('input[name="SC[' + FCFS_ID + ']"]').val());
    var B_ADDRESS1 = jQuery.trim(table.$('textarea[name="B_ADDRESS1[' + FCFS_ID + ']"]').val());
    var B_ADDRESS2 = jQuery.trim(table.$('textarea[name="B_ADDRESS2[' + FCFS_ID + ']"]').val());
    var B_ADDRESS3 = jQuery.trim(table.$('textarea[name="B_ADDRESS3[' + FCFS_ID + ']"]').val());
    var b_city = jQuery.trim(table.$('input[name="b_city[' + FCFS_ID + ']"]').val());
    var b_pincode = jQuery.trim(table.$('input[name="b_pincode[' + FCFS_ID + ']"]').val());
    var b_sitecode = jQuery.trim(table.$('input[name="b_sitecode[' + FCFS_ID + ']"]').val());
    var b_bill_to = jQuery.trim(table.$('input[name="b_bill_to[' + FCFS_ID + ']"]').val());
    var same_as_ship_to = jQuery.trim(table.$('input[name="same_as_ship_to[' + FCFS_ID + ']"]').val());
    table.$("#id_" + FCFS_ID).show();
    if (ret == 0) {
        jQuery.ajax({
            url: 'ajax.php',
            method: 'post',
            dataType: 'json',
            async: false,
            data: {
                "token": "insertAddress",
                "feas_id": FCFS_ID,
                "ADDRESS1": ADDRESS1,
                "ADDRESS2": ADDRESS2,
                "ADDRESS3": ADDRESS3,
                "CITY": CITY,
                "PIN": PIN,
                "SC": SC,
                "B_ADDRESS1": B_ADDRESS1,
                "B_ADDRESS2": B_ADDRESS2,
                "B_ADDRESS3": B_ADDRESS3,
                "b_city": b_city,
                "b_pincode": b_pincode,
                "b_sitecode": b_sitecode,
                "b_bill_to": b_bill_to,
                "same_as_ship_to": same_as_ship_to,
                "PRI_LINK_ID": PRI_LINK_ID_L,
                "FSTATE": FSTATE,
                "gstnumber": gstnumber,
                "customer_acc_no": customer_acc_no
            },
            success: function(res) {
                if (res.msg == 'success') {
                    alert('Information saved successfully.');
                    table.$("#id_" + FCFS_ID).hide();
                } else {
                    alert('Information not saved.');
                }
            }
        });
    }
});

var clearPrimaryAddress = function() {
    jQuery('#city_html').html('');
};

jQuery("#batch_id").focus(function() {
    //jQuery("#ref_id").val('');
    //jQuery("#p2p_ref_id").val('');
});
jQuery("#ref_id").focus(function() {
    //jQuery("#batch_id").val('');
    //jQuery("#p2p_ref_id").val('');
});
jQuery("#p2p_ref_id").focus(function() {
    //jQuery("#ref_id").val('');
    //jQuery("#batch_id").val('');
});
</script>