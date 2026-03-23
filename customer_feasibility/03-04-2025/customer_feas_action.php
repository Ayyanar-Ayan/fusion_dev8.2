<?php
########################################################################################
# ORGANIZATION : SIFY TECHNOLOGIES LIMITED
# DEVELOPED BY : Ayyanarappan T
# DATE		   : 05 - JUNE - 2023
# DESCRIPTION  : Customer Feasibility Action
# MODULE NAME  : Customer Feasibility
########################################################################################

ob_start();
error_reporting(0);
 include_once("common.php");

//print_r($_REQUEST); exit;
session_start();
include("customer_api_file.php");
$sessionId  =  $_REQUEST['sessionId'];
$response = Getcustomer_accountno($sessionId);
//print_r($response); exit;
$customer_number = $response['customer_number'];

$vAction = $_REQUEST['vAction']; 

date_default_timezone_set("Asia/Calcutta");
if($vAction == 'getstate'){
    $state = base64_decode($_REQUEST['selState']);
	// $query  =   "select distinct(upper(FUS_CITY )) FUS_CITY from /*ccoss.oracle_tap_city_v*/ fus_city_state_region where upper(FUS_STATE) = '".$state."'  order by FUS_CITY asc";

    $query = "select distinct o.CITY FUS_CITY  from oracle_tap_city_v o,fus_city_state_region f where upper(o.STATE) = upper(f.fus_state) and upper(o.STATE) = upper('".$state."') order by FUS_CITY asc";
	$res_city = DB::ExecuteQuery($query);
	//print_r($res_city); exit;
	$html_city ='<option value="">Select </option>';
	foreach ($res_city as $city) {
		$sel='';
		if($_REQUEST['city_name']!='' && $_REQUEST['city_name'] == $city['FUS_CITY']){
			$sel ="selected='selected'";
		}
		$html_city .='<option value="'.$city['FUS_CITY'].'" '.$sel.'> '.$city['FUS_CITY'].'</option>';
	} 
	echo json_encode(array('html_city'=>$html_city));

}elseif($vAction == 'PIN'){
	$pin = $_REQUEST['pincode'];
	$ll = $_REQUEST['llchked'];
    $state = $_REQUEST['state'];
	
	// $spl_sql = "select FPM_PINCODE,FPM_STATE from FUS_PINCODE_MASTER WHERE TRIM(FPM_PINCODE) = '".trim($pin)."' AND FPM_STATE = '".$state."' AND TRIM(FPM_STATUS) = 'Y'";

    $check_pin_rslt = DB::ExecuteQuery("select COUNT(PINCODE) AS cnt from tapcity_pincode_master where TRIM(PINCODE) = '".trim($pin)."' and upper(STATE) = '".strtoupper(trim($state))."' and PIN_FLAG = 'YES'");

    $status = "0";
    if($check_pin_rslt[0]['CNT'] > 0){
       $status = "1";
    }

	echo json_encode(array('status'=>$status)); 
}elseif($vAction == 'Check_linkid'){

	//print_r($_REQUEST); exit;
	$link_id = $_REQUEST['link_id'];
	$customer_code = $_REQUEST['customer_code'];
    $customer_name = base64_decode(urldecode($_REQUEST['party_name'])); 
	//echo $customer_name; exit;
	/*$res = DB::ExecuteQuery("select ship_address1    as ADDRESS1,
               ship_address2    as Address2,
               ship_address3    as address3,
			   SHIP_STATE as state,
               ship_city        city,
               ship_postal_code postal_code,
               OPG_ATTRIBUTE2,
               OPG_ATTRIBUTE3 from apps.sify_cpq_link_det_om_v@fusion2sfa  where link_id = '".$link_id."' AND customer_name='".$customer_name."'");

	 if(empty($res)) 
        {
            $res = DB::ExecuteQuery("select ship_address1    as ADDRESS1,
               ship_address2    as Address2,
               ship_address3    as address3,
			   SHIP_STATE as state,
               ship_city        city,
               ship_postal_code postal_code,
               OPG_ATTRIBUTE2,
              OPG_ATTRIBUTE3 from apps.SIFY_CPQ_LINKS_DETAILS_V@fusion2sfa  where link_id = '".$link_id."' AND customer_name='".$customer_name."'");
        }
		
		 if(empty($res))
        {
            $res = DB::ExecuteQuery("select ship_address1    as ADDRESS1,
               ship_address2    as Address2,
               ship_address3    as address3,
			   SHIP_STATE as state,
               ship_city        city,
               ship_postal_code postal_code,
               OPG_ATTRIBUTE2,
               OPG_ATTRIBUTE3 from apps.SIFY_IB_LINKS_DETAILS_v@fusion2sfa  where link_id = '".$link_id."' AND customer_name='".$customer_name."'");
        }*/
		
    //  $ress = DB::ExecuteQuery("select  ADDRESS1,
    //     Address2,
    //     address3,        
    //     postal_code,
    //    OPG_ATTRIBUTE2,
    //    OPG_ATTRIBUTE3 from fusion_feasi_customer_links_mv where link_id = '".$link_id."' AND customer_code = '".$customer_code."'"); 
    
    $res = DB::ExecuteQuery("SELECT
            link_id,
            upper(last_mile_type) last_mile_type,
            customer_name,
            ship_address1      AS address1,
            ship_address2      AS address2,
            ship_address3      AS address3,
            ship_city          AS city,
            ship_state         AS state,
            ship_postal_code   postal_code,
            bandwidth,
            initcap(uom) uom
        FROM 
            apps.sify_consol_link_inv_v@fusion2sfa
        WHERE
            LAST_MILE_TYPE is not null
            and link_id like '".$link_id."%'
            and customer_name = '".$customer_name."'
            and ORDERED_CODE not in ('LASTMILE-RC', 'TOWER-RC')
and OPG_CONTEXT in ('VAS','Secure Site Connect','Site Connect IPVPN','Other ISP','SMB Unlimited Internet','Other ISP MPLS','Other ISP Site Connect L2','Global Cloud Connect New','CISecurity_New','Express Connect Internet','Site Connect MAN','Site Connect MPLS Layer 2','SDWAN','International MPLS L3','Express Connect VOIP-Inbound','Site Connect MPLS Layer 3','Global Site Connect MPLS L2','Cloud Internet','Career Services','Secure Remote Connect','Ethernet Private Line','Career Services New')");

    $Response = array();
    $Response["status"] = "Invalid";
    if(isset($res[0]) && !empty($res[0]))
    {
        $Response["status"] = "Success";
        $Response["address1"]=  $res[0]['ADDRESS1'];    
        $Response["address2"]	=  $res[0]['ADDRESS2']; 
        $Response["address3"]	=  $res[0]['ADDRESS3'];
		$Response["state"]		= strtoupper($res[0]['STATE']); 
        $Response["city"]		= strtoupper($res[0]['CITY']); 
        $Response["postal"]		=  $res[0]['POSTAL_CODE']; 
        $Response["p_bw"]          =  $res[0]['BANDWIDTH'];
        $Response["p_bw_uom"]      =  ucfirst(strtolower($res[0]['UOM'])); 
    }
    //print_r($Response); exit;
    echo json_encode($Response);
}elseif($vAction == 'auto_search'){

	//print_r($_REQUEST); exit;
	$link_id = $_REQUEST['term'];
    $customer_name = base64_decode(urldecode($_REQUEST['party_name'])); 
	//echo $customer_name; exit;
	// $res = DB::ExecuteQuery("select ship_address1    as ADDRESS1,
    //            ship_address2    as Address2,
    //            ship_address3    as address3,
	// 		   SHIP_STATE as state,
    //            ship_city        city,
    //            ship_postal_code postal_code,
    //            OPG_ATTRIBUTE2,
    //            OPG_ATTRIBUTE3,link_id from apps.sify_cpq_link_det_om_v@fusion2sfa  where link_id like '".$link_id."%' AND customer_name='".$customer_name."'");

	//  if(empty($res)) 
    //     {
    //         $res = DB::ExecuteQuery("select ship_address1    as ADDRESS1,
    //            ship_address2    as Address2,
    //            ship_address3    as address3,
	// 		   SHIP_STATE as state,
    //            ship_city        city,
    //            ship_postal_code postal_code,
    //            OPG_ATTRIBUTE2,
    //           OPG_ATTRIBUTE3,link_id from apps.SIFY_CPQ_LINKS_DETAILS_V@fusion2sfa  where link_id like '".$link_id."%' AND customer_name='".$customer_name."'");
    //     }
		
	// 	 if(empty($res))
    //     {
    //         $res = DB::ExecuteQuery("select ship_address1    as ADDRESS1,
    //            ship_address2    as Address2,
    //            ship_address3    as address3,
	// 		   SHIP_STATE as state,
    //            ship_city        city,
    //            ship_postal_code postal_code,
    //            OPG_ATTRIBUTE2,
    //            OPG_ATTRIBUTE3,link_id from apps.SIFY_IB_LINKS_DETAILS_v@fusion2sfa  where link_id like '".$link_id."%' AND customer_name='".$customer_name."'");
    //     }

    $res = DB::ExecuteQuery("SELECT
                                link_id,
                                upper(last_mile_type) last_mile_type,
                                customer_name,
                                ship_address1      AS address1,
                                ship_address2      AS address2,
                                ship_address3      AS address3,
                                ship_city          AS city,
                                ship_state         AS state,
                                ship_postal_code   postal_code,
                                bandwidth,
                                initcap(uom) uom
                            FROM 
                                apps.sify_consol_link_inv_v@fusion2sfa
                            WHERE
                                LAST_MILE_TYPE is not null
                                and link_id like '".$link_id."%'
                                and customer_name = '".$customer_name."' 
                                and ORDERED_CODE not in ('LASTMILE-RC', 'TOWER-RC')
and OPG_CONTEXT in ('VAS','Secure Site Connect','Site Connect IPVPN','Other ISP','SMB Unlimited Internet','Other ISP MPLS','Other ISP Site Connect L2','Global Cloud Connect New','CISecurity_New','Express Connect Internet','Site Connect MAN','Site Connect MPLS Layer 2','SDWAN','International MPLS L3','Express Connect VOIP-Inbound','Site Connect MPLS Layer 3','Global Site Connect MPLS L2','Cloud Internet','Career Services','Secure Remote Connect','Ethernet Private Line','Career Services New')");
    //print_r($res); exit;
    echo json_encode($res);
}elseif($vAction == 'customer_form_submit'){
	extract($_REQUEST);
	//print_r($_REQUEST); exit;
	//print_r(array_keys($_REQUEST)); exit;

    /////////////////  Add Customer Table //////////////////////////

    $select_query="SELECT max(FCRC_ID) as fcrc_id FROM fus_conn_req_cust WHERE fcrc_cust_name = '".$customer_name."' AND fcrc_cust_status = 'Y' and FCRC_CUST_ID ='".$party_number."' ";
	$select_result=DB::ExecuteQuery($select_query);

	if($select_result[0]['FCRC_ID'] == null || $select_result[0]['FCRC_ID'] ==''){

        $reqins_query="insert into fus_conn_req_cust(FCRC_ID,FCRC_REQ_NAME,FCRC_REQ_DATE,FCRC_CUST_NAME,FCRC_CUST_CREATED_BY,FCRC_CUST_CREATE_ON,FCRC_CUST_STATUS,FCRC_CUST_ID,FCRC_CUST_TYPE) values(fus_conn_req_cust_seq.nextval,'customer portal',sysdate,'".$customer_name."','customer portal',sysdate,'Y','".$party_number."','CUST_PORTAL')";
        DB::ExecuteNonQuery($reqins_query);
        
        $select_query="SELECT max(FCRC_ID) as fcrc_id FROM fus_conn_req_cust WHERE fcrc_cust_name = '".$customer_name."' AND fcrc_cust_status = 'Y'";
        $select_result=DB::ExecuteQuery($select_query); 
        $fcrc_id = $select_result[0]['FCRC_ID'];
	}
	else{ 
        $fcrc_id = $select_result[0]['FCRC_ID'];	
	}
    
    /////////////////////////////////////////////////////////////////
    //DateFormat($FCF_SPOKEN_DATE)

    if($LastMile_Type == 'Wireless'){
        $fcf_localloop_type = 'Wireless';
        $fcf_flow_status = 37;
        $fcf_status_wireless = 37;
        $fcf_sifyonnet_fiber = '';
        $fcf_status_fiber = '';
        $email_tmp_lastmail_type = 'Wireless';
    }elseif($LastMile_Type == 'Fiber'){
        $fcf_localloop_type = '';
        $fcf_flow_status = '';
        $fcf_status_wireless = '';
        $fcf_sifyonnet_fiber = 'Fiber';
        $fcf_status_fiber = 37;
        $email_tmp_lastmail_type = 'Fiber';
    }elseif($LastMile_Type == 'Both'){

        $fcf_localloop_type = 'Wireless';
        $fcf_flow_status = 37;
        $fcf_status_wireless = 37;
        $fcf_sifyonnet_fiber = 'Fiber';
        $fcf_status_fiber = 37;
        $email_tmp_lastmail_type = 'Wireless / Fiber';

        // if($FCF_NEW_BW <= 12){
        //     $fcf_localloop_type = 'Wireless';
        //     $fcf_flow_status = 37;
        //     $fcf_status_wireless = 37;
        //     $fcf_sifyonnet_fiber = 'Fiber';
        //     $fcf_status_fiber = 37;
        // }else{
        //     $fcf_sifyonnet_fiber = 'Fiber';
        //     $fcf_status_fiber = 37;
        //     $fcf_status_wireless = '';
        //     $fcf_localloop_type = '';
        //     $fcf_flow_status = '';
        // }

    }
    if(!isset($FCF_PERM_AVAILABLE)){
        $FCF_PERM_AVAILABLE = '';
    }
    if(!isset($FCF_PASSAGE_AVAILABLE)){
        $FCF_PASSAGE_AVAILABLE = '';
    }

    if($hidden_city !=''){
        $FCF_CITY = $hidden_city;
    }

    $fcf_group_name = get_fcf_group_name($FCF_CITY);

    if($hidden_state !=''){
        $FCF_STATE = $hidden_state;
    }

    if($hidden_existing_port_bw_type !=''){
        $FCF_PORT_BW_TYPE = $hidden_existing_port_bw_type;
    }
    
    if($FCF_NEW_BW_TYPE !=''){
        $FCF_PORT_BW_TYPE = $FCF_NEW_BW_TYPE;
    }

    if($FCF_NEW_BW!=''){
        $FCF_PORT_BW = $FCF_NEW_BW;
    }
	 $query = "insert into fus_conn_feasibility (FCF_FEASIBILITY_ID,FCF_PROVISION_TYPE,FCF_LINK_ID,FCF_TYPE_OF_SER,FCF_PORT_HANDOFF,FCF_CONT_NAME,FCF_ADDRESS1,FCF_ADDRESS2,FCF_ADDRESS3,FCF_STATE,FCF_CITY,FCF_PIN,FCF_PHONE1,FCF_PHONE2,FCF_STD_CODE,FCF_LANDLINE_NO,FCF_EMAIL,FCF_PORT_BW,FCF_PORT_BW_TYPE,FCF_NEW_BW,FCF_NEW_BW_TYPE,FCF_LATITUDE,FCF_LONGITUDE,FCF_FEASIBLITY_STUDY,FCF_SPOKEN_NAME,FCF_SPOKEN_CONTNO,FCF_SPOKEN_DATE,FCF_CREATED_BY,FCF_CREATED_ON,FCRC_ID,FCF_LOCALLOOP_TYPE,FCF_FLOW_STATUS,FCF_SIFYONNET_FIBER,FCF_STATUS_FIBER,FCF_STATUS,fcf_party_number,FCF_OFF_BUILDING_NAME,FCF_OFF_BUILD_FLOORS,FCF_OFF_LOCATED,FCF_PERM_AVAILABLE,FCF_PASSAGE_AVAILABLE,FCF_CONT_NAME_SURVEY,FCF_CONT_NUMBER_SURVEY,FCF_CUST_TYPE,FCF_STATUS_WIRELESS,FCF_GROUP_NAME) values(FUS_CONN_FEASIBILITY_SEQ.nextval,'".$FCF_PROVISION_TYPE."','".$FCFLINK_ID."','','','".$FCF_CONT_NAME."','".$FCF_ADDRESS1."','".$FCF_ADDRESS2."','".$FCF_ADDRESS3."','".$FCF_STATE."','".$FCF_CITY."','".$FCF_PIN."','".$FCF_PHONE1."','".$FCF_PHONE2."','".$FCF_STD_CODE."','".$FCF_LANDLINE_NO."','".$FCF_EMAIL."','".$FCF_PORT_BW."','".$FCF_PORT_BW_TYPE."','".$FCF_NEW_BW."','".$FCF_NEW_BW_TYPE."','".$FCF_LATITUDE."','".$FCF_LONGITUDE."','','','','','customer portal',sysdate,'".$fcrc_id."','".$fcf_localloop_type."','".$fcf_flow_status."','".$fcf_sifyonnet_fiber."','".$fcf_status_fiber."','Y','".$party_number."','".$FCF_OFF_BUILDING_NAME."','".$FCF_OFF_BUILD_FLOORS."','".$FCF_OFF_LOCATED."','".$FCF_PERM_AVAILABLE."','".$FCF_PASSAGE_AVAILABLE."','".$FCF_CONT_NAME_SURVEY."','".$FCF_CONT_NUMBER_SURVEY."','CUST_PORTAL','".$fcf_status_wireless."','".$fcf_group_name."')"; 
	$rslt = DB::ExecuteNonQuery($query); 

        $feasid_query="SELECT max(FCF_FEASIBILITY_ID) as feas_id FROM fus_conn_feasibility WHERE  FCRC_ID = '".$fcrc_id."' and FCF_STATUS = 'Y'";
        $feasid_result=DB::ExecuteQuery($feasid_query); 
        $feas_id = $feasid_result[0]['FEAS_ID'];

        // Get customer Email & Sales Email
        $cust_email_query = "select CUSTOMER_EMAILID,SALES_EMAILID from bfsi_customers where account_number = '".$customer_number."' ";
        $cust_email_rslt = DB::ExecuteQuery($cust_email_query);
        $customer_email = $cust_email_rslt[0]['CUSTOMER_EMAILID'];
        $sales_email = $cust_email_rslt[0]['SALES_EMAILID'];
        //$to = $customer_email.','.$sales_email.','.$response['user_email_id'];
        $to = $response['user_email_id'].','.$customer_email.','.$sales_email;
        $combind_address = $FCF_ADDRESS1.$FCF_ADDRESS2.$FCF_ADDRESS3.','.$FCF_CITY.','.$FCF_STATE.' - '.$FCF_PIN;
        $link_id = $FCFLINK_ID ? $FCFLINK_ID : '-';

         $feas_data = array('customer_name'=>$customer_name,'customer_id'=>$customer_number,'linkid'=>$link_id,'feasibility_id'=>$feas_id,'address'=>$combind_address,'state'=>$FCF_STATE,'city'=>$FCF_CITY,'contactname'=>$FCF_CONT_NAME,'contactnumber'=>$FCF_PHONE1,'provisiontype'=>$FCF_PROVISION_TYPE,'lastmiletype'=>$email_tmp_lastmail_type,'bandwidth'=>$FCF_NEW_BW.' '.$FCF_NEW_BW_TYPE,'status'=>'Inprogress');
        send_mail($to,$feas_data);

	echo json_encode(array("status"=>200,"msg"=>"Customer Form Inserted Successfully",'sessionId'=>$sessionId,'feas_id'=>$feas_id));
	

}elseif($vAction =='datalisting'){
    //print_r($_REQUEST); exit;
    extract($_REQUEST);
    $_SESSION['count_status'] = $count_status;
    $_SESSION['status'] = $status;
    $_SESSION['view_page_active'] = 'no';
    $LastMile_Type_cond = '';
    if($count_status == 'TOT_W'){
        $LastMile_Type_cond = " and upper(cf.fcf_localloop_type) ='WIRELESS' ";
        $lastmile = 'Wireless';
    }elseif($count_status == 'TOT_F'){
        $LastMile_Type_cond = " and upper(cf.fcf_sifyonnet_fiber) ='FIBER' ";
        $lastmile = 'Fiber';
    }elseif($count_status == 'INP_W'){
        $LastMile_Type_cond = " and bb.fcf_feasibility_id is null and cf.fcf_localloop_type is not null ";
        $lastmile = 'Wireless';
    }elseif($count_status == 'INP_F'){
        $LastMile_Type_cond = " and fib.fcf_feasibility_id is null and cf.fcf_sifyonnet_fiber is not null ";
        $lastmile = 'Fiber';
    }elseif($count_status == 'COM_W'){
        $LastMile_Type_cond = " and bb.fcf_feasibility_id is not null ";
        $lastmile = 'Wireless';
    }elseif($count_status == 'COM_F'){
        $LastMile_Type_cond = " and fib.fcf_feasibility_id is not null ";
        $lastmile = 'Fiber';
    }

    if($count_status!=''){
        $feas_query = "select cf.FCF_FEASIBILITY_ID,fcf_status,
        crc.FCRC_CUST_NAME,cf.FCF_PORT_BW,cf.FCF_PORT_BW_TYPE, cf.FCF_CITY,cf.FCF_ADDRESS1,cf.FCF_ADDRESS2,
        cf.FCF_ADDRESS3,bb.fcfb_mast_height,bb.fcfb_mast_type,bb.fcfb_mast_model,bb.fcfb_building_height,
        case when upper(bb.fcfb_wireless_option) in 
        ('FEASIBLE-EXISTING SETUP','FEASIBLE WITH EXISTING AP','FEASIBLE WITH NEW AP','FEASIBLE ON ETHERNET DROP') then 'Feasible'
        when upper(bb.fcfb_wireless_option) in ('SECTORS TO ADD / OPTIMIZE','BACKHAUL TO UPGRADE','HIGH BANDWIDTH REQUEST','LONG DISTANCE','FEASIBLE WITH RADIO UPGRADE') then
            'Technically Feasible'
            when upper(bb.fcfb_wireless_option) = 'NETWORK NOT PRESENT' then 'Site currently not under ONNET coverage'
            when upper(bb.fcfb_wireless_option) in('LOS - TERRAIN OBSTRUCTION','LOS - BUILDING / TREE OBSTRUCTION') then 'Site having building / terrain block'
                when upper(bb.fcfb_wireless_option) = 'REJECTION' then 'Given details not clear'
                else 'Assigned'
                end as wsg_status,
                case when upper(fib.fcff_fibre_selection) in ('FEASIBLE','FEASIBLE ON ETHERNET DROP') then 'Feasible'
                when upper(fib.fcff_fibre_selection) = 'ISSUE' then 'Sify currently not under ONNET coverage' else 'Assigned' 
                    end fib_staus,
                    case when upper(cf.fcf_localloop_type) = 'WIRELESS' and upper(cf.fcf_sifyonnet_fiber) is null then 'Wireless'
                    when upper(cf.fcf_sifyonnet_fiber) = 'FIBER' and upper(cf.fcf_localloop_type) is null then 'Fiber'
                    when upper(cf.fcf_sifyonnet_fiber) = 'FIBER' and upper(cf.fcf_localloop_type) = 'WIRELESS' then '".$lastmile."'
                        end as lastmile,b.account_number,bb.FCFB_CREATED_ON as W_close_date,fib.FCFF_CREATED_ON as F_close_date, cf.FCF_CREATED_ON as create_date,cf.FCF_PROVISION_TYPE,cf.fcf_localloop_type,cf.fcf_sifyonnet_fiber
        from apps.hz_parties@fusion2sfa a , apps.HZ_CUST_ACCOUNTS_ALL@fusion2sfa b,  
        fus_conn_req_cust crc,fus_conn_feasibility cf
        left join fus_conn_fto_bb bb on bb.fcf_feasibility_id = cf.fcf_feasibility_id
        left join fus_conn_fto_fiber fib on fib.fcf_feasibility_id = cf.fcf_feasibility_id
        where a.party_id = b.party_id and a.party_number = crc.fcrc_cust_id and cf.FCRC_ID = crc.FCRC_ID /*and fcf_status = 'Y'*/
        and (cf.FEAS_CUST_TYPE = 'CUST_PORTAL' or cf.FCF_CUST_TYPE = 'CUST_PORTAL') and cf.FCF_CREATED_BY = 'customer portal' and b.account_number = '".$customer_number."' 
        and rownum < 300 ".$LastMile_Type_cond." and cf.fcf_status <> 'N' order by FCF_FEASIBILITY_ID desc";
    }else{

        $feas_query = "select * from (select cf.FCF_FEASIBILITY_ID,fcf_status,
        crc.FCRC_CUST_NAME,cf.FCF_PORT_BW,cf.FCF_PORT_BW_TYPE, cf.FCF_CITY,cf.FCF_ADDRESS1,cf.FCF_ADDRESS2,
        cf.FCF_ADDRESS3,bb.fcfb_mast_height,bb.fcfb_mast_type,bb.fcfb_mast_model,bb.fcfb_building_height,
        case when upper(bb.fcfb_wireless_option) in 
        ('FEASIBLE-EXISTING SETUP','FEASIBLE WITH EXISTING AP','FEASIBLE WITH NEW AP','FEASIBLE ON ETHERNET DROP') then 'Feasible'
        when upper(bb.fcfb_wireless_option) in ('SECTORS TO ADD / OPTIMIZE','BACKHAUL TO UPGRADE','HIGH BANDWIDTH REQUEST','LONG DISTANCE','FEASIBLE WITH RADIO UPGRADE') then
            'Technically Feasible'
            when upper(bb.fcfb_wireless_option) = 'NETWORK NOT PRESENT' then 'Site currently not under ONNET coverage'
            when upper(bb.fcfb_wireless_option) in('LOS - TERRAIN OBSTRUCTION','LOS - BUILDING / TREE OBSTRUCTION') then 'Site having building / terrain block'
                when upper(bb.fcfb_wireless_option) = 'REJECTION' then 'Given details not clear'
                else 'Assigned'
                end as wsg_status,
                case when upper(fib.fcff_fibre_selection) in ('FEASIBLE','FEASIBLE ON ETHERNET DROP') then 'Feasible'
                when upper(fib.fcff_fibre_selection) = 'ISSUE' then 'Sify currently not under ONNET coverage' else 'Assigned' 
                    end fib_staus,
                    case when upper(cf.fcf_localloop_type) = 'WIRELESS' and upper(cf.fcf_sifyonnet_fiber) is null then 'Wireless'
                    when upper(cf.fcf_sifyonnet_fiber) = 'FIBER' and upper(cf.fcf_localloop_type) is null then 'Fiber'
                    when upper(cf.fcf_sifyonnet_fiber) = 'FIBER' and upper(cf.fcf_localloop_type) = 'WIRELESS' then 'Wireless'
                        end as lastmile,b.account_number,bb.FCFB_CREATED_ON as W_close_date,fib.FCFF_CREATED_ON as F_close_date, cf.FCF_CREATED_ON as create_date,cf.FCF_PROVISION_TYPE,cf.fcf_localloop_type,
                        cf.fcf_sifyonnet_fiber,'W' Lastmiletype
        from apps.hz_parties@fusion2sfa a , apps.HZ_CUST_ACCOUNTS_ALL@fusion2sfa b,  
        fus_conn_req_cust crc,fus_conn_feasibility cf
        left join fus_conn_fto_bb bb on bb.fcf_feasibility_id = cf.fcf_feasibility_id
        left join fus_conn_fto_fiber fib on fib.fcf_feasibility_id = cf.fcf_feasibility_id
        where a.party_id = b.party_id and a.party_number = crc.fcrc_cust_id and cf.FCRC_ID = crc.FCRC_ID /*and fcf_status = 'Y'*/
        and (cf.FEAS_CUST_TYPE = 'CUST_PORTAL' or cf.FCF_CUST_TYPE = 'CUST_PORTAL') and cf.FCF_CREATED_BY = 'customer portal' and b.account_number = '".$customer_number."' and cf.fcf_status <> 'N'
        and rownum < 300  and upper(cf.fcf_localloop_type) ='WIRELESS' 
        
        union all
        
        select cf.FCF_FEASIBILITY_ID,fcf_status,
        crc.FCRC_CUST_NAME,cf.FCF_PORT_BW,cf.FCF_PORT_BW_TYPE, cf.FCF_CITY,cf.FCF_ADDRESS1,cf.FCF_ADDRESS2,
        cf.FCF_ADDRESS3,bb.fcfb_mast_height,bb.fcfb_mast_type,bb.fcfb_mast_model,bb.fcfb_building_height,
        case when upper(bb.fcfb_wireless_option) in 
        ('FEASIBLE-EXISTING SETUP','FEASIBLE WITH EXISTING AP','FEASIBLE WITH NEW AP','FEASIBLE ON ETHERNET DROP') then 'Feasible'
        when upper(bb.fcfb_wireless_option) in ('SECTORS TO ADD / OPTIMIZE','BACKHAUL TO UPGRADE','HIGH BANDWIDTH REQUEST','LONG DISTANCE','FEASIBLE WITH RADIO UPGRADE') then
            'Technically Feasible'
            when upper(bb.fcfb_wireless_option) = 'NETWORK NOT PRESENT' then 'Site currently not under ONNET coverage'
            when upper(bb.fcfb_wireless_option) in('LOS - TERRAIN OBSTRUCTION','LOS - BUILDING / TREE OBSTRUCTION') then 'Site having building / terrain block'
                when upper(bb.fcfb_wireless_option) = 'REJECTION' then 'Given details not clear'
                else 'Assigned'
                end as wsg_status,
                case when upper(fib.fcff_fibre_selection) in ('FEASIBLE','FEASIBLE ON ETHERNET DROP') then 'Feasible'
                when upper(fib.fcff_fibre_selection) = 'ISSUE' then 'Sify currently not under ONNET coverage' else 'Assigned' 
                    end fib_staus,
                    case when upper(cf.fcf_localloop_type) = 'WIRELESS' and upper(cf.fcf_sifyonnet_fiber) is null then 'Wireless'
                    when upper(cf.fcf_sifyonnet_fiber) = 'FIBER' and upper(cf.fcf_localloop_type) is null then 'Fiber'
                    when upper(cf.fcf_sifyonnet_fiber) = 'FIBER' and upper(cf.fcf_localloop_type) = 'WIRELESS' then 'Fiber'
                        end as lastmile,b.account_number,bb.FCFB_CREATED_ON as W_close_date,fib.FCFF_CREATED_ON as F_close_date, cf.FCF_CREATED_ON as create_date,cf.FCF_PROVISION_TYPE,cf.fcf_localloop_type,
                        cf.fcf_sifyonnet_fiber,'F' Lastmiletype
        from apps.hz_parties@fusion2sfa a , apps.HZ_CUST_ACCOUNTS_ALL@fusion2sfa b,  
        fus_conn_req_cust crc,fus_conn_feasibility cf
        left join fus_conn_fto_bb bb on bb.fcf_feasibility_id = cf.fcf_feasibility_id
        left join fus_conn_fto_fiber fib on fib.fcf_feasibility_id = cf.fcf_feasibility_id
        where a.party_id = b.party_id and a.party_number = crc.fcrc_cust_id and cf.FCRC_ID = crc.FCRC_ID /*and fcf_status = 'Y'*/
        and (cf.FEAS_CUST_TYPE = 'CUST_PORTAL' or cf.FCF_CUST_TYPE = 'CUST_PORTAL') and cf.FCF_CREATED_BY = 'customer portal' and b.account_number = '".$customer_number."' and cf.fcf_status <> 'N'
        and rownum < 300  and upper(cf.fcf_sifyonnet_fiber) ='FIBER' )order by FCF_FEASIBILITY_ID desc";
    }


    //echo $feas_query; exit;
    $feas_result = DB::ExecuteQuery($feas_query);
    //print_r($feas_result); exit;

    $htmldata = '';
    foreach($feas_result as $val){
        $htmldata .= '<tr style="font-size: 14px;">             
        <td width="50px">'.$val['FCF_FEASIBILITY_ID'].'</td>
        <td width="20px">'.$val['FCF_PORT_BW'].' '.$val['FCF_PORT_BW_TYPE'].'</td>
        <td width="60px">'.$val['FCF_PROVISION_TYPE'].'</td>
        <td width="60px">'.$val['FCF_CITY'].'</td>
        <td width="200px">'.$val['FCF_ADDRESS1'].$val['FCF_ADDRESS2'].$val['FCF_ADDRESS3'].'</td>';
        if(($count_status!='' && $status == 'W') || ($count_status=='' && $val['LASTMILETYPE'] == 'W')){
        $htmldata .= '<td width="60px">'.$val['FCFB_MAST_HEIGHT'].'</td>
                    <td width="60px">'.$val['FCFB_MAST_TYPE'].'</td>
                    <td width="60px">'.$val['FCFB_MAST_MODEL'].'</td>
                    <td width="60px">'.$val['FCFB_BUILDING_HEIGHT'].'</td>';
        }elseif(($count_status!='' && $status == 'F') || ($count_status=='' && $val['LASTMILETYPE'] == 'F')){
        $htmldata .= '<td width="60px"></td>
                    <td width="60px"></td>
                    <td width="60px"></td>
                    <td width="60px"></td>';
        }
        $htmldata .= '<td width="60px">'.$val['LASTMILE'].'</td>';
         if(($count_status!='' && $status == 'W') || ($count_status=='' && $val['LASTMILETYPE'] == 'W')){
        //if($val['FCF_LOCALLOOP_TYPE'] == 'WIRELESS'){    
            $htmldata .= '<td width="60px">'.$val['WSG_STATUS'].'</td>
                          <td width="60px">'.$val['CREATE_DATE'].'</td>
                          <td width="60px">'.$val['W_CLOSE_DATE'].'</td>';
        }elseif(($count_status!='' && $status == 'F') || ($count_status=='' && $val['LASTMILETYPE'] == 'F')){
            $htmldata .= '<td width="60px">'.$val['FIB_STAUS'].'</td>
                          <td width="60px">'.$val['CREATE_DATE'].'</td>
                          <td width="60px">'.$val['F_CLOSE_DATE'].'</td>';
        }
        //$htmldata .= '<td width="60px">'.$val['LASTMILE'].'</td>';

        // $htmldata .= ' <td width="50px"><a href="customer_feas_view.php?feas_id='.$val['FCF_FEASIBILITY_ID'].'&sessionId='.$sessionId.'" class="btn btn-primary add-button" style="margin-right: 5px;"><i class="fa fa-eye" aria-hidden="true"></i></a><a href="customer_feas_pdfgen.php?feas_id='.$val['FCF_FEASIBILITY_ID'].'&sessionId='.$sessionId.'" class="btn btn-primary add-button"><i class="fa fa-file-pdf-o" style="font-size:18px;color:white"></i></a></td>
        // </tr>';

        $htmldata .= ' <td width="50px"><a href="customer_feas_view.php?feas_id='.$val['FCF_FEASIBILITY_ID'].'&sessionId='.$sessionId.'" class="btn btn-primary add-button" style="margin-right: 5px;"><i class="fa fa-eye" aria-hidden="true"></i></a></td>
        </tr>';

        
    }
    //print_r($htmldata); exit;
    if($count_status!=''){
        echo json_encode(array("htmldata"=>$htmldata));
    }else{
        session_unset();
        echo json_encode(array("htmldata"=>$htmldata));
    }
    
}elseif($vAction =='feas_bulk_upload'){
    //print_r($_FILES); exit;
    extract($_REQUEST);
    //print_r($_REQUEST); exit;
    $file = !empty($_FILES['FEAS_IMPORT_FILE']) ? $_FILES['FEAS_IMPORT_FILE'] : '';

    if (!empty($file)) {
        $ext = strtolower(pathinfo($_FILES['FEAS_IMPORT_FILE']['name'], PATHINFO_EXTENSION));
        //$temp_File = date('dmY') . '_' . time() . '.' . $ext;
        $temp_File = 'feas_bulk_file' . '.' . $ext;
        $serverLoc = $_SERVER['DOCUMENT_ROOT'] . 'customer_feasibility/includes/';
        
        $fileName = $_FILES["FEAS_IMPORT_FILE"]["name"];
        $extension = array("csv");                   
    
        if(!in_array($ext, $extension)){
            echo json_encode(array("status"=>201,'msg'=>'File type is invalid, Please upload CSV only.'));
            exit;
        }
    
        $bytes = 1024;
        $allowedKB = 2000;
        $totalBytes = $allowedKB * $bytes;
    
        // if($_FILES["FEAS_IMPORT_FILE"]["size"] > $totalBytes){
        //     echo json_encode(array("status"=>201,'msg'=>'File size must be less than 2MB !'));
        //     exit;
        // }
        
        $dotCount = substr_count($fileName,".");
        if($dotCount > 1){
            echo json_encode(array("status"=>201,'msg'=>'File name should not contain any dots !'));
            exit;
        }
	
        if(move_uploaded_file($_FILES['FEAS_IMPORT_FILE']['tmp_name'], $serverLoc . $temp_File)){
    
            $file_data = array();
            if (($handle = fopen("includes/".$temp_File, "r")) !== FALSE) {  
                while (($handle_data = fgetcsv($handle, 1000, ",")) !== FALSE) {
                    $handle_data = array_filter($handle_data);
                    //print_r($handle_data); 
                    if (!empty($handle_data)) {
                        $file_data[] = $handle_data;
                    }
                }
                fclose($handle);
            }
            array_shift($file_data);
            //echo count($file_data); exit;
            //print_r($file_data); exit;

            $error_log = array();
            $i=2;
            foreach ($file_data as $line => $data) {
                $FCF_PROVISION_TYPE = isset($data[0]) ? $data[0] : '';
                $LastMile_Type = isset($data[1]) ? $data[1] : '';
                $FCFLINK_ID = isset($data[2]) ? $data[2] : '';
                $FCF_ADDRESS1 = isset($data[3]) ? $data[3] : '';
                $FCF_ADDRESS2 = isset($data[4]) ? $data[4] : '';
                $FCF_ADDRESS3 = isset($data[5]) ? $data[5] : '';
                $FCF_STATE = isset($data[6]) ? $data[6] : '';
                $FCF_CITY = isset($data[7]) ? $data[7] : '';
                $FCF_PIN = isset($data[8]) ? $data[8] : '';
                $FCF_OFF_BUILDING_NAME = isset($data[9]) ? $data[9] : '';
                $FCF_OFF_BUILD_FLOORS = isset($data[10]) ? $data[10] : '';
                $FCF_OFF_LOCATED = isset($data[11]) ? $data[11] : '';
                $FCF_CONT_NAME = isset($data[12]) ? $data[12] : '';
                $FCF_PHONE1 = isset($data[13]) ? $data[13] : '';
                $FCF_PHONE2 = isset($data[14]) ? $data[14] : '';
                $FCF_STD_CODE = isset($data[15]) ? $data[15] : '';
                $FCF_LANDLINE_NO = isset($data[16]) ? $data[16] : '';
                $FCF_EMAIL = isset($data[17]) ? $data[17] : '';
                $FCF_PORT_BW = isset($data[18]) ? $data[18] : '';
                $FCF_PORT_BW_TYPE = isset($data[19]) ? $data[19] : '';
                $FCF_NEW_BW = isset($data[20]) ? $data[20] : '';
                $FCF_NEW_BW_TYPE = isset($data[21]) ? $data[21] : '';
                $FCF_LATITUDE = isset($data[22]) ? $data[22] : '';
                $FCF_LONGITUDE = isset($data[23]) ? $data[23] : '';
                $FCF_PERM_AVAILABLE = isset($data[24]) ? $data[24] : '';
                $FCF_PASSAGE_AVAILABLE = isset($data[25]) ? $data[25] : '';
                $FCF_CONT_NAME_SURVEY = isset($data[26]) ? $data[26] : '';
                $FCF_CONT_NUMBER_SURVEY = isset($data[27]) ? $data[27] : '';

                ///////////////// check Validation for Mandatory Fields ///////////////////////

                if($FCF_PROVISION_TYPE == ''){
                    $error_log[] = 'Provision Type Fields is Empty at Line no : '.$i;
                }
                if($LastMile_Type == ''){
                    $error_log[] = 'Lastmile Type Fields is Empty at Line no : '.$i;
                }
                if($FCF_PROVISION_TYPE != 'New-Link' && $FCFLINK_ID == ''){
                    $error_log[] = 'Link ID Fields is Empty at Line no : '.$i;
                }
                if($FCF_ADDRESS1 == '' && $FCF_PROVISION_TYPE != 'Upgrade' && $FCF_PROVISION_TYPE != 'Downgrade'){
                    $error_log[] = 'Address 1 Fields is Empty at Line no : '.$i;
                }
                if($FCF_ADDRESS2 == '' && $FCF_PROVISION_TYPE != 'Upgrade' && $FCF_PROVISION_TYPE != 'Downgrade'){
                    $error_log[] = 'Address 2 Fields is Empty at Line no : '.$i;
                }
                if($FCF_STATE == '' && $FCF_PROVISION_TYPE != 'Upgrade' && $FCF_PROVISION_TYPE != 'Downgrade'){
                    $error_log[] = 'State Fields is Empty at Line no : '.$i;
                }
                if($FCF_CITY == '' && $FCF_PROVISION_TYPE != 'Upgrade' && $FCF_PROVISION_TYPE != 'Downgrade'){
                    $error_log[] = 'City Fields is Empty at Line no : '.$i;
                }
                if($FCF_PIN == '' && $FCF_PROVISION_TYPE != 'Upgrade' && $FCF_PROVISION_TYPE != 'Downgrade'){
                    $error_log[] = 'Pincode Fields is Empty at Line no : '.$i;
                }elseif($FCF_PIN !='' && !is_numeric($FCF_PIN)){
                    $error_log[] = 'Please given Numeric format for Pincode at Line no : '.$i;
                }
                if($FCF_CONT_NAME == ''){
                    $error_log[] = 'Local Contact Person Name Fields is Empty at Line no : '.$i;
                }
                if($FCF_PHONE1 == ''){
                    $error_log[] = 'Local Contact Number #1 Fields is Empty at Line no : '.$i;
                }elseif($FCF_PHONE1!='' && !is_numeric($FCF_PHONE1)){
                    $error_log[] = 'Please given Numeric format for Local Contact Number #1 at Line no : '.$i;
                }
                if($FCF_EMAIL == ''){
                    $error_log[] = 'Email Fields is Empty at Line no : '.$i;
                }elseif(!filter_var($FCF_EMAIL, FILTER_VALIDATE_EMAIL)) {
                    $error_log[] = 'Invalid Email format at Line no : '.$i;
                }

                if(($FCF_PROVISION_TYPE != 'Shift' && $FCF_NEW_BW == '') || ($FCF_PROVISION_TYPE != 'Shift' && $FCF_NEW_BW_TYPE == '')){
                    $error_log[] = 'New Bandwidth / Type Fields is Empty at Line no : '.$i;
                }
                /*if(($FCF_PROVISION_TYPE != 'New-Link' && $FCF_PROVISION_TYPE != 'Upgrade' && $FCF_PROVISION_TYPE != 'Downgrade' && $FCF_PORT_BW == '') || ($FCF_PROVISION_TYPE != 'New-Link' && $FCF_PROVISION_TYPE != 'Upgrade' && $FCF_PROVISION_TYPE != 'Downgrade' && $FCF_PORT_BW_TYPE == '')){
                    $error_log[] = 'Existing Bandwidth / Type Fields is Empty at Line no : '.$i;
                }*/

                if($FCF_PERM_AVAILABLE != '' && $FCF_PERM_AVAILABLE !='Yes' && $FCF_PERM_AVAILABLE !='No'){

                    $error_log[] = 'Please given valid format (Yes / No) at Line no : '.$i;
                }

                if($FCF_PASSAGE_AVAILABLE != '' && $FCF_PASSAGE_AVAILABLE !='Yes' && $FCF_PASSAGE_AVAILABLE !='No'){

                    $error_log[] = 'Please given valid format (Yes / No) at Line no : '.$i;
                }
                
                ////////////////////////////////// Chech Link ID Validation ////////////////////////////////////////////

                if($FCF_PROVISION_TYPE != 'New-Link' && $FCFLINK_ID !=''){
                    $check_link_rslt = DB::ExecuteQuery("SELECT count(link_id) as cnt
                    FROM 
                    apps.sify_consol_link_inv_v@fusion2sfa
                    WHERE
                    LAST_MILE_TYPE is not null
                    and link_id = '".$FCFLINK_ID."'
                    and customer_name = '".$customer_name."' 
                    and ORDERED_CODE not in ('LASTMILE-RC', 'TOWER-RC')
and OPG_CONTEXT in ('VAS','Secure Site Connect','Site Connect IPVPN','Other ISP','SMB Unlimited Internet','Other ISP MPLS','Other ISP Site Connect L2','Global Cloud Connect New','CISecurity_New','Express Connect Internet','Site Connect MAN','Site Connect MPLS Layer 2','SDWAN','International MPLS L3','Express Connect VOIP-Inbound','Site Connect MPLS Layer 3','Global Site Connect MPLS L2','Cloud Internet','Career Services','Secure Remote Connect','Ethernet Private Line','Career Services New') ");

                    if($check_link_rslt[0]['CNT'] == 0){
                        $error_log[] = 'Given Link ID is not Valid at Line no  : '.$i;
                    }
                }

                /////////////////////////////////////////////////// Check State ///////////////////////////////////////

                if($FCF_STATE !=''){

                    $check_state_rslt = DB::ExecuteQuery("SELECT DISTINCT ( o.state ) FROM oracle_tap_city_v o, fus_city_state_region f WHERE fus_other_coun IS NULL AND upper(o.state) = upper(f.fus_state) AND upper(o.state) = upper('".trim($FCF_STATE)."')");
                    if(count($check_state_rslt) == 0){
                       $error_log[] = 'Given State is not Valid at Line no  : '.$i;
                    }
                }

                /////////////////////////////////////////////////// Check City ///////////////////////////////////////

                if($FCF_CITY !=''){
    
                    $check_city_rslt = DB::ExecuteQuery("SELECT DISTINCT o.city FROM oracle_tap_city_v o, fus_city_state_region f WHERE upper(o.state) = upper(f.fus_state) AND upper(o.state) = upper('".trim($FCF_STATE)."') AND upper(o.city) = upper('".trim($FCF_CITY)."')");
                    if(count($check_city_rslt) == 0){
                        $error_log[] = 'Given City is not Valid at Line no  : '.$i;
                    }
                }

                /////////////////////////////////////////////////// Check Pin Code ///////////////////////////////////////

                if($FCF_PIN !=''){
    
                    $check_pin_rslt = DB::ExecuteQuery("select COUNT(PINCODE) AS cnt from tapcity_pincode_master where TRIM(PINCODE) = '".trim($FCF_PIN)."' and upper(STATE) = '".strtoupper(trim($FCF_STATE))."' and PIN_FLAG = 'YES'");
                    if($check_pin_rslt[0]['CNT'] == 0){
                        $error_log[] = 'Given Pincode is not Valid at Line no  : '.$i;
                    }
                }

                //////////////////////////////////////////// Check Upgrade & Downgrade BW //////////////////////////////////////////

                $feas_data_rslt = DB::ExecuteQuery("SELECT bandwidth,initcap(uom) uom
                FROM apps.sify_consol_link_inv_v@fusion2sfa WHERE LAST_MILE_TYPE is not null and link_id = '".$FCFLINK_ID."' and customer_name = '".$customer_name."' and ORDERED_CODE not in ('LASTMILE-RC', 'TOWER-RC')
and OPG_CONTEXT in ('VAS','Secure Site Connect','Site Connect IPVPN','Other ISP','SMB Unlimited Internet','Other ISP MPLS','Other ISP Site Connect L2','Global Cloud Connect New','CISecurity_New','Express Connect Internet','Site Connect MAN','Site Connect MPLS Layer 2','SDWAN','International MPLS L3','Express Connect VOIP-Inbound','Site Connect MPLS Layer 3','Global Site Connect MPLS L2','Cloud Internet','Career Services','Secure Remote Connect','Ethernet Private Line','Career Services New') ");
                if(count($feas_data_rslt)>0){
                    $FCF_PORT_BW_db = $feas_data_rslt[0]['BANDWIDTH'];
                    $FCF_PORT_BW_TYPE_db = $feas_data_rslt[0]['UOM'];

                    if($FCF_PROVISION_TYPE == 'Downgrade' || $FCF_PROVISION_TYPE == 'Shift-Downgrade'){
                        if(number_format($FCF_PORT_BW_db)<=number_format($FCF_NEW_BW) && strtolower($FCF_PORT_BW_TYPE_db) == strtolower($FCF_NEW_BW_TYPE)){
                            $error_log[] = 'New BW should be lesser than Existing BW at Line no  : '.$i;
                        }
                    }

                    if($FCF_PROVISION_TYPE == 'Upgrade' || $FCF_PROVISION_TYPE == 'Shift-Upgrade'){
                        if(number_format($FCF_PORT_BW_db)>=number_format($FCF_NEW_BW) && strtolower($FCF_PORT_BW_TYPE_db) == strtolower($FCF_NEW_BW_TYPE)){
                            $error_log[] = 'New BW should be Higher than Existing BW at Line no  : '.$i;
                        }
                    }
                }

                $provisiontype = array('New-Link','Upgrade','Shift','Shift-Upgrade','Shift-Downgrade');
                if(!in_array($FCF_PROVISION_TYPE,$provisiontype)){
                    $error_log[] = 'Invalid Provisions Type at Line no  : '.$i;
                }



                $i++;
            }

            if(count($error_log)>0){   // Error Condition

                $error_html = '<table id="example"  class="display nowrap" style="width:100%;">
                <thead style="background: #606a74; color: white;text-align: center;">
                    <tr>
                        <th>Description</th>
                    </tr>
                </thead><tbody>';

                foreach($error_log as $error){

                    $error_html .= '
                                    <tr>
                                        <td>'.$error.'</td>
                                    </tr>
                                    ';
    
                }
                $error_html .= '</tbody></table>';
                echo json_encode(array("status"=>202,'error_html'=>$error_html));
                exit;
            }elseif(count($error_log) == 0){ // Data Insert Section

                /////////////////  Add Customer Table //////////////////////////

                $select_query="SELECT max(FCRC_ID) as fcrc_id FROM fus_conn_req_cust WHERE fcrc_cust_name = '".$customer_name."' AND fcrc_cust_status = 'Y' and FCRC_CUST_ID is not null ";
                $select_result=DB::ExecuteQuery($select_query);
            
                if($select_result[0]['FCRC_ID'] == null || $select_result[0]['FCRC_ID'] ==''){

                    $reqins_query="insert into fus_conn_req_cust(FCRC_ID,FCRC_REQ_NAME,FCRC_REQ_DATE,FCRC_CUST_NAME,FCRC_CUST_CREATED_BY,FCRC_CUST_CREATE_ON,FCRC_CUST_STATUS,FCRC_CUST_ID,FCRC_CUST_TYPE) values(fus_conn_req_cust_seq.nextval,'customer portal',sysdate,'".$customer_name."','customer portal',sysdate,'Y','".$party_number."','CUST_PORTAL')";
                    DB::ExecuteNonQuery($reqins_query);
                    
                    $select_query="SELECT max(FCRC_ID) as fcrc_id FROM fus_conn_req_cust WHERE fcrc_cust_name = '".$customer_name."' AND fcrc_cust_status = 'Y'";
                    $select_result=DB::ExecuteQuery($select_query); 
                    $fcrc_id = $select_result[0]['FCRC_ID'];
                }
                else{ 
                    $fcrc_id = $select_result[0]['FCRC_ID'];	
                }                

                foreach ($file_data as $line => $data) {

                    $FCF_PROVISION_TYPE = isset($data[0]) ? $data[0] : '';
                $LastMile_Type = isset($data[1]) ? $data[1] : '';
                $FCFLINK_ID = isset($data[2]) ? $data[2] : '';
                $FCF_ADDRESS1 = isset($data[3]) ? $data[3] : '';
                $FCF_ADDRESS2 = isset($data[4]) ? $data[4] : '';
                $FCF_ADDRESS3 = isset($data[5]) ? $data[5] : '';
                $FCF_STATE = isset($data[6]) ? $data[6] : '';
                $FCF_CITY = isset($data[7]) ? $data[7] : '';
                $FCF_PIN = isset($data[8]) ? $data[8] : '';
                $FCF_OFF_BUILDING_NAME = isset($data[9]) ? $data[9] : '';
                $FCF_OFF_BUILD_FLOORS = isset($data[10]) ? $data[10] : '';
                $FCF_OFF_LOCATED = isset($data[11]) ? $data[11] : '';
                $FCF_CONT_NAME = isset($data[12]) ? $data[12] : '';
                $FCF_PHONE1 = isset($data[13]) ? $data[13] : '';
                $FCF_PHONE2 = isset($data[14]) ? $data[14] : '';
                $FCF_STD_CODE = isset($data[15]) ? $data[15] : '';
                $FCF_LANDLINE_NO = isset($data[16]) ? $data[16] : '';
                $FCF_EMAIL = isset($data[17]) ? $data[17] : '';
                $FCF_PORT_BW = isset($data[18]) ? $data[18] : '';
                $FCF_PORT_BW_TYPE = isset($data[19]) ? $data[19] : '';
                $FCF_NEW_BW = isset($data[20]) ? $data[20] : '';
                $FCF_NEW_BW_TYPE = isset($data[21]) ? $data[21] : '';
                $FCF_LATITUDE = isset($data[22]) ? $data[22] : '';
                $FCF_LONGITUDE = isset($data[23]) ? $data[23] : '';
                $FCF_PERM_AVAILABLE = isset($data[24]) ? $data[24] : '';
                $FCF_PASSAGE_AVAILABLE = isset($data[25]) ? $data[25] : '';
                $FCF_CONT_NAME_SURVEY = isset($data[26]) ? $data[26] : '';
                $FCF_CONT_NUMBER_SURVEY = isset($data[27]) ? $data[27] : '';

                    //////////////////////////// Auto Fill fields of Querys ///////////////////////////
                    if(($FCF_PROVISION_TYPE == 'Upgrade' || $FCF_PROVISION_TYPE == 'Downgrade')){
                        $feas_data_rslt = DB::ExecuteQuery("SELECT link_id,upper(last_mile_type) last_mile_type,customer_name,ship_address1 AS address1,ship_address2 AS address2,ship_address3 AS address3,ship_city AS city, ship_state AS state,ship_postal_code   postal_code,bandwidth,initcap(uom) uom
                        FROM apps.sify_consol_link_inv_v@fusion2sfa WHERE LAST_MILE_TYPE is not null and link_id = '".$FCFLINK_ID."' and customer_name = '".$customer_name."' and ORDERED_CODE not in ('LASTMILE-RC', 'TOWER-RC')
and OPG_CONTEXT in ('VAS','Secure Site Connect','Site Connect IPVPN','Other ISP','SMB Unlimited Internet','Other ISP MPLS','Other ISP Site Connect L2','Global Cloud Connect New','CISecurity_New','Express Connect Internet','Site Connect MAN','Site Connect MPLS Layer 2','SDWAN','International MPLS L3','Express Connect VOIP-Inbound','Site Connect MPLS Layer 3','Global Site Connect MPLS L2','Cloud Internet','Career Services','Secure Remote Connect','Ethernet Private Line','Career Services New') ");
                        $FCF_ADDRESS1 = $feas_data_rslt[0]['ADDRESS1'];
                        $FCF_ADDRESS2 = $feas_data_rslt[0]['ADDRESS2'];
                        $FCF_ADDRESS3 = $feas_data_rslt[0]['ADDRESS3'];
                        $FCF_STATE = $feas_data_rslt[0]['STATE'];
                        $FCF_CITY = $feas_data_rslt[0]['CITY'];
                        $FCF_PIN = $feas_data_rslt[0]['POSTAL_CODE'];
                        $FCF_PORT_BW = $feas_data_rslt[0]['BANDWIDTH'];
                        $FCF_PORT_BW_TYPE = $feas_data_rslt[0]['UOM'];

                    }elseif($FCF_PROVISION_TYPE != 'New-Link'){

                        $feas_data_rslt = DB::ExecuteQuery("SELECT bandwidth,initcap(uom) uom
                        FROM apps.sify_consol_link_inv_v@fusion2sfa WHERE LAST_MILE_TYPE is not null and link_id = '".$FCFLINK_ID."' and customer_name = '".$customer_name."' and ORDERED_CODE not in ('LASTMILE-RC', 'TOWER-RC')
and OPG_CONTEXT in ('VAS','Secure Site Connect','Site Connect IPVPN','Other ISP','SMB Unlimited Internet','Other ISP MPLS','Other ISP Site Connect L2','Global Cloud Connect New','CISecurity_New','Express Connect Internet','Site Connect MAN','Site Connect MPLS Layer 2','SDWAN','International MPLS L3','Express Connect VOIP-Inbound','Site Connect MPLS Layer 3','Global Site Connect MPLS L2','Cloud Internet','Career Services','Secure Remote Connect','Ethernet Private Line','Career Services New') ");

                        $FCF_PORT_BW = $feas_data_rslt[0]['BANDWIDTH'];
                        $FCF_PORT_BW_TYPE = $feas_data_rslt[0]['UOM'];
                    }

                    if($LastMile_Type == 'Wireless'){
                        $fcf_localloop_type = 'Wireless';
                        $fcf_flow_status = 37;
                        $fcf_status_wireless = 37;
                        $fcf_sifyonnet_fiber = '';
                        $fcf_status_fiber = '';
                        $email_tmp_lastmail_type = 'Wireless';
                    }elseif($LastMile_Type == 'Fiber'){
                        $fcf_localloop_type = '';
                        $fcf_flow_status = '';
                        $fcf_status_wireless = '';
                        $fcf_sifyonnet_fiber = 'Fiber';
                        $fcf_status_fiber = 37;
                        $email_tmp_lastmail_type = 'Fiber';
                    }elseif($LastMile_Type == 'Both'){
                
                        $fcf_localloop_type = 'Wireless';
                        $fcf_flow_status = 37;
                        $fcf_status_wireless = 37;
                        $fcf_sifyonnet_fiber = 'Fiber';
                        $fcf_status_fiber = 37;
                        $email_tmp_lastmail_type = 'Wireless / Fiber';
                
                    }
    
                    if(!isset($FCF_PERM_AVAILABLE)){
                        $FCF_PERM_AVAILABLE = '';
                    }
                    if(!isset($FCF_PASSAGE_AVAILABLE)){
                        $FCF_PASSAGE_AVAILABLE = '';
                    }
                    $fcf_group_name = get_fcf_group_name($FCF_CITY);
                
                    if($FCF_NEW_BW!='' && $FCF_PROVISION_TYPE != 'Shift'){
                        $FCF_PORT_BW = $FCF_NEW_BW;
                        $FCF_PORT_BW_TYPE = $FCF_NEW_BW_TYPE;
                    }

                     $query = "insert into fus_conn_feasibility (FCF_FEASIBILITY_ID,FCF_PROVISION_TYPE,FCF_LINK_ID,FCF_TYPE_OF_SER,FCF_PORT_HANDOFF,FCF_CONT_NAME,FCF_ADDRESS1,FCF_ADDRESS2,FCF_ADDRESS3,FCF_STATE,FCF_CITY,FCF_PIN,FCF_PHONE1,FCF_PHONE2,FCF_STD_CODE,FCF_LANDLINE_NO,FCF_EMAIL,FCF_PORT_BW,FCF_PORT_BW_TYPE,FCF_NEW_BW,FCF_NEW_BW_TYPE,FCF_LATITUDE,FCF_LONGITUDE,FCF_FEASIBLITY_STUDY,FCF_SPOKEN_NAME,FCF_SPOKEN_CONTNO,FCF_SPOKEN_DATE,FCF_CREATED_BY,FCF_CREATED_ON,FCRC_ID,FCF_LOCALLOOP_TYPE,FCF_FLOW_STATUS,FCF_SIFYONNET_FIBER,FCF_STATUS_FIBER,FCF_STATUS,fcf_party_number,FCF_OFF_BUILDING_NAME,FCF_OFF_BUILD_FLOORS,FCF_OFF_LOCATED,FCF_PERM_AVAILABLE,FCF_PASSAGE_AVAILABLE,FCF_CONT_NAME_SURVEY,FCF_CONT_NUMBER_SURVEY,FCF_CUST_TYPE,FCF_STATUS_WIRELESS,FCF_GROUP_NAME,FCF_IS_BULKUP) values(FUS_CONN_FEASIBILITY_SEQ.nextval,'".$FCF_PROVISION_TYPE."','".$FCFLINK_ID."','','','".$FCF_CONT_NAME."','".$FCF_ADDRESS1."','".$FCF_ADDRESS2."','".$FCF_ADDRESS3."','".$FCF_STATE."','".$FCF_CITY."','".$FCF_PIN."','".$FCF_PHONE1."','".$FCF_PHONE2."','".$FCF_STD_CODE."','".$FCF_LANDLINE_NO."','".$FCF_EMAIL."','".$FCF_PORT_BW."','".$FCF_PORT_BW_TYPE."','".$FCF_NEW_BW."','".$FCF_NEW_BW_TYPE."','".$FCF_LATITUDE."','".$FCF_LONGITUDE."','','','','','customer portal',sysdate,'".$fcrc_id."','".$fcf_localloop_type."','".$fcf_flow_status."','".$fcf_sifyonnet_fiber."','".$fcf_status_fiber."','Y','".$party_number."','".$FCF_OFF_BUILDING_NAME."','".$FCF_OFF_BUILD_FLOORS."','".$FCF_OFF_LOCATED."','".$FCF_PERM_AVAILABLE."','".$FCF_PASSAGE_AVAILABLE."','".$FCF_CONT_NAME_SURVEY."','".$FCF_CONT_NUMBER_SURVEY."','CUST_PORTAL','".$fcf_status_wireless."','".$fcf_group_name."','Y')"; 
                    $rslt = DB::ExecuteNonQuery($query); 
                
                    $feasid_query="SELECT max(FCF_FEASIBILITY_ID) as feas_id FROM fus_conn_feasibility WHERE  FCRC_ID = '".$fcrc_id."' and FCF_STATUS = 'Y'";
                    $feasid_result=DB::ExecuteQuery($feasid_query); 
                    $feas_id = $feasid_result[0]['FEAS_ID'];
                
                    // Get customer Email & Sales Email
                    $cust_email_query = "select CUSTOMER_EMAILID,SALES_EMAILID from bfsi_customers where account_number = '".$customer_number."' ";
                    $cust_email_rslt = DB::ExecuteQuery($cust_email_query);
                    $customer_email = $cust_email_rslt[0]['CUSTOMER_EMAILID'];
                    $sales_email = $cust_email_rslt[0]['SALES_EMAILID'];
                    //$to = $customer_email.','.$sales_email.','.$response['user_email_id'];
                    $to = $response['user_email_id'].','.$customer_email.','.$sales_email;
                    $combind_address = $FCF_ADDRESS1.$FCF_ADDRESS2.$FCF_ADDRESS3.','.$FCF_CITY.','.$FCF_STATE.' - '.$FCF_PIN;
                    $link_id = $FCFLINK_ID ? $FCFLINK_ID : '-';
                
                    $feas_data = array('customer_name'=>$customer_name,'customer_id'=>$customer_number,'linkid'=>$link_id,'feasibility_id'=>$feas_id,'address'=>$combind_address,'state'=>$FCF_STATE,'city'=>$FCF_CITY,'contactname'=>$FCF_CONT_NAME,'contactnumber'=>$FCF_PHONE1,'provisiontype'=>$FCF_PROVISION_TYPE,'lastmiletype'=>$email_tmp_lastmail_type,'bandwidth'=>$FCF_NEW_BW.' '.$FCF_NEW_BW_TYPE,'status'=>'Inprogress');
                    send_mail($to,$feas_data);
                    $feas_ids[] = $feas_id;
                }


                echo json_encode(array("status"=>200,'msg'=>'Customer Data Uploaded Successfully','sessionId'=>$sessionId,'feas_id'=>implode(',',$feas_ids)));
                exit;
            }

        }

    }

}elseif($vAction=='updateuseremailid'){

    // update user email
    if($response['user_email_id']!=''){
        $useremail_rslt = DB::ExecuteQuery("select USER_EMAILID from bfsi_customers where ACCOUNT_NUMBER = '".$customer_number."'");

        if($useremail_rslt[0]['USER_EMAILID'] == '' || $useremail_rslt[0]['USER_EMAILID'] == null){
            DB::ExecuteQuery("update bfsi_customers set USER_EMAILID = '".$response['user_email_id']."' where ACCOUNT_NUMBER = '".$customer_number."' ");
        }
    }
    echo json_encode(array("status"=>200));
}

function send_mail($to,$feas_data){

    // Template Start Here
        
        $strMailBody = "<html><head></head><body><br><table style='font-size:9pt;font-family:Arial,Verdana;color:#333333;'cellpadding='0' cellspacing='0' border='0' width='790px'>
        Dear Team <br /><br />
        Feasibility request Raised Date : ".date('d-m-Y')." <br /><br />

        <table style='width:auto;' border='1' cellpadding='4' cellspacing='0'>
        <tr style='background:#849813;color:#fff;'>
        <th width='10px' style='font-weight:bold;text-align:left;' colspan='4'>FEASIBILITY REQUEST DETAILS:</th>
        </tr>
        
        <tr>
            <th width='300px' style='font-weight:bold;width:200px;text-align:left;'>CUSTOMER NAME</th>
            <td width='300px' style='text-align:left'>".$feas_data['customer_name']."</td> 
        </tr>

        <tr>
            <th width='300px' style='font-weight:bold;width:200px;text-align:left;'>CUSTOMER ID</th>
            <td width='300px' style='text-align:left'>".$feas_data['customer_id']."</td> 
        </tr>

        <tr>
            <th width='300px' style='font-weight:bold;width:200px;text-align:left;'>LINK ID</th>
            <td width='300px' style='text-align:left'>".$feas_data['linkid']."</td> 
        </tr>

        <tr>
            <th width='300px' style='font-weight:bold;width:200px;text-align:left'>FEASIBILITY ID</th>
            <td width='300px' style='text-align:left;'>".$feas_data['feasibility_id']."</td> 
        </tr>
        

        <tr>
            <th width='300px' style='font-weight:bold;width:200px;text-align:left;'>ADDRESS</th>
            <td width='300px' style='text-align:left'>".$feas_data['address']."</td> 
        </tr>

        <tr>
            <th width='300px' style='font-weight:bold;width:200px;text-align:left;'>STATE</th>
            <td width='300px' style='text-align:left'>".$feas_data['state']."</td> 
        </tr>

        <tr>
            <th width='300px' style='font-weight:bold;width:200px;text-align:left;'>CITY NAME</th>
            <td width='300px' style='text-align:left'>".$feas_data['city']."</td> 
        </tr>

        <tr>
            <th width='300px' style='font-weight:bold;width:200px;text-align:left;'>CONTACT PERSON NAME</th>
            <td width='300px' style='text-align:left'>".$feas_data['contactname']."</td> 
        </tr>
        
        <tr>
            <th width='300px' style='font-weight:bold;width:200px;text-align:left;'>CONTACT NUMBER </th>
            <td width='300px' style='text-align:left'>".$feas_data['contactnumber']."</td> 
        </tr>

        <tr>
            <th width='300px' style='font-weight:bold;width:200px;text-align:left;'>PROVISIONING TYPE</th>
            <td width='300px' style='text-align:left'>".$feas_data['provisiontype']."</td> 
        </tr>

        <tr>
            <th width='300px' style='font-weight:bold;width:200px;text-align:left;'>LAST MILE TYPE</th>
            <td width='300px' style='text-align:left'>".$feas_data['lastmiletype']."</td> 
        </tr>

        <tr>
            <th width='300px' style='font-weight:bold;width:200px;text-align:left;'>PORT BANDWIDTH</th>
            <td width='300px' style='text-align:left'>".$feas_data['bandwidth']."</td> 
        </tr>

        <tr>
            <th width='300px' style='font-weight:bold;width:200px;text-align:left;'>REQUESTER NAME</th>
            <td width='300px'  style='text-align:left'>Customer Portal</td> 
        </tr>

        <tr>
            <th width='300px' style='font-weight:bold;width:200px;text-align:left;'>REQUEST DATE</th>
            <td width='300px'  style='text-align:left'>".date('d-m-Y')."</td> 
        </tr>

        <tr>
            <th width='300px' style='font-weight:bold;width:200px;text-align:left;'>STATUS</th>
            <td width='300px' style='text-align:left'>".$feas_data['status']."</td> 
        </tr>";

        $strMailBody .='</table>	
                    </table></body></html><br /><br />';

        $strMailBody .="Thanks <br />
        Fusion support <br />
        Sify Technologies Limited."; 

        //echo $strMailBody; exit;

    /////////////////////////
    $mail_subject = "Feasibility Request Raised - (".$feas_data['feasibility_id'].")";

	$headers  = 'MIME-Version: 1.0' . "\r\n";
	$headers .= 'Content-type: text/html; charset=iso-8859-1' . "\r\n";
	$headers .= 'From: SifyApp Alerts <sifyapp.alerts@sifycorp.com>' . "\r\n";
    $headers .= "Bcc: fusion.support@sifycorp.com\r\n";
	//$headers .= 'Cc: '.$cc;

	mail($to, $mail_subject, $strMailBody, $headers,'-f alert@sify.net');
}

function get_fcf_group_name($cityname){

    $query="select FUS_WIRELESS_GROUP  from fus_city_state_region where fus_city = UPPER('".$cityname."')";
    $result=DB::ExecuteQuery($query); 
    return $result[0]['FUS_WIRELESS_GROUP'];
}

?>



