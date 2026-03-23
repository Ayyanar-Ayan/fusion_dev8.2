<?php
############################################################################
# ORGANIZATION : SIFY TECHNOLOGIES LIMITED
# MODULE       : AD Status Update From SNOW
# DEVELOPED BY : Ayyanarappan T
# DATE         : OCT 16TH 2023
############################################################################
ob_start();

//include_once("../../../common.php");
require_once('../oracle_db_class1.php');
// $this->conn = DB::CcossOpenConnection();
error_reporting(0);
//header('Cache-Control: no-cache, must-revalidate');
header('Content-type: application/json');
$request_data = file_get_contents("php://input");
$data = json_decode(file_get_contents("php://input"));
$link_id = $data->LINK_ID;
$sr_number = $data->SR_NUMBER;
$type = $data->TYPE;
$status = $data->STATUS;
loginsert('ad_status_spdate_fromservicenow','REST','R',$data->LINK_ID,$request_data,'Request Insert');
//print_r($data); exit;
if($link_id !='' && $sr_number !='' && $type !='' && $status !=''){

    if(strtoupper($type) == 'DISCONNECT'){
        $condition = " and FCTD_TICKECT_DISCONNECT = '".$sr_number."' ";
        $con = " DISCONNECT_STATUS = '".strtoupper($status)."' "; 
    }elseif(strtoupper($type) == 'RECONNECT'){
        $condition = " and FCTD_TICKECT_RECONNECT = '".$sr_number."' ";
        $con = " RECONNECT_STATUS = '".strtoupper($status)."' ";
    }

    $temp_disk_chk_qry = "select fctd_disc_type,FCI_ID from fus_conn_temp_disconn where FCTD_ACTIVE_STATUS = 'Y' and FCTD_LINK_ID = '".$link_id."' $condition and fctd_disc_type in ('AD', 'IAD', 'IRC')";
    $temp_disk_chk_cnt = DB::CcossExecuteQuery($temp_disk_chk_qry);
    $fci_id = $temp_disk_chk_cnt[0]['FCI_ID'];

    $add_col_update = '';
    if(strtoupper($type) == 'DISCONNECT'){
        if(strtoupper($status) == 'DISCONNECTED'){
            $add_col_update = ", fctd_cpe_disc_flow_status = 103, fctd_cpe_disconnected_on = sysdate, fctd_cpe_created_by = 'Servicenow'";

            $update_impl =  DB::CcossExecuteQuery("update fus_conn_impl set fci_active_status = 'AD' where fci_active_status = 'IAD' and FCI_LINKID = '".$link_id."' and fci_id = ".$fci_id." ");
        }
        
    }elseif(strtoupper($type) == 'RECONNECT'){
        if(strtoupper($status) == 'RECONNECTED'){
            $add_col_update = ", fctd_cpe_rec_flow_status = 203, fctd_cpe_reconnected_on = sysdate, fctd_cpe_reconnected_by = 'Servicenow'";

            $update_impl =  DB::CcossExecuteQuery("update fus_conn_impl set fci_active_status = 'Y' where fci_active_status = 'IRC' and FCI_LINKID = '".$link_id."' and fci_id = ".$fci_id." ");
        }
    }

    /////////////////////// Check Status in Master Table ///////////////////////
    $query = "select count(*) cnt from FUS_AD_SNOW_STATUS_MASTER where ".$con." "; 
    $rslt_count = DB::CcossExecuteQuery($query);
    //print_r($rslt_count); exit;
    if($rslt_count[0]['CNT'] == 0){
        $response = array("STATUS"=>"Failure","MESSAGE"=>$type." Status Mismatch!");
        loginsert('ad_status_spdate_fromservicenow','REST','F',$data->LINK_ID,json_encode($data),$response);
        echo json_encode($response);
        exit; 
    }

    if(count($temp_disk_chk_cnt)>0){
        ////////////////////////////// Update SNow Status in Main Table ///////////////////////
        $update_query = "update fus_conn_temp_disconn set FCTD_SNOW_STATUS = '".$status."' ".$add_col_update." where FCTD_ACTIVE_STATUS = 'Y' and FCTD_LINK_ID = '".$link_id."' $condition ";
        $main_res = DB::CcossExecuteQuery($update_query); 

        //////////////////////////////  Insert Data in Log Table ///////////////////////////

        // Change Previous Active Status to N
        $log_update_query = "update fus_conn_impl_api_disconn set FUS_ACTIVE_STATUS = 'N' where FUS_ACTIVE_STATUS = 'Y' and FUS_LINK_ID = '".$link_id."' and FUS_TICKET_NUM = '".$sr_number."' ";
        $main_res = DB::CcossExecuteQuery($log_update_query);
        
        // Insert a Record for Log
        $insert_query = "insert into fus_conn_impl_api_disconn(FUS_LINK_ID,FUS_TICKET_NUM,FUS_DIS_DATE,FUS_DIS_CRON_STATUS_UPADTED,FUS_DISCONNECTED_BY,FUS_DISCONNECTION_TYPE,FUS_ID,FUS_CRONE_DATE,FUS_ACTIVE_STATUS,SR_STATUS) values('".$link_id."','".$sr_number."',sysdate,sysdate,'SNOW','AD',fus_conn_impl_api_disconn_SEQ.nextval,sysdate,'Y','".$status."') ";
        $log_res = DB::CcossExecuteQuery($insert_query);
        $response = array("STATUS"=>"Success","MESSAGE"=>"Status Updated Successfully");
        loginsert('ad_status_spdate_fromservicenow','REST','S',$data->LINK_ID,json_encode($data),$response);
        echo json_encode($response);
        exit;
    }else{
        $response = array("STATUS"=>"Failure","MESSAGE"=>"Invalid Link ID!");
        loginsert('ad_status_spdate_fromservicenow','REST','F',$data->LINK_ID,json_encode($data),$response);
        echo json_encode($response);
        exit;
    }
}else{
    $response = array("STATUS"=>"Failure","MESSAGE"=>"Fields Name is Empty!");
    loginsert('ad_status_spdate_fromservicenow','REST','F',$data->LINK_ID,json_encode($data),$response);
    echo json_encode($response);
    exit;
}


    function loginsert($name,$type,$status,$ref,$req,$res)
    {
        $query = "insert into fus_snow_req_api_log (req_id, api_name, api_type, api_status, started_on, ended_on, reference, request, response) values (fus_snow_req_api_log_seq.nextval, '".$name."', '".$type."', '".$status."', sysdate,sysdate, '".$ref."', '".$req."', '".json_encode($res)."')"; 
        $insert = DB::CcossExecuteQuery($query);
        return true;
    }


?>