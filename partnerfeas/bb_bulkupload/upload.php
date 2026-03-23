<?php
include_once("common.php");
include_once(ROOTPATH . 'db/oracledbobject.class.php');
include_once(ROOTPATH . "db/oracle_db.class.php");
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// Check if file is uploaded
if ($_FILES['file']['error'] === UPLOAD_ERR_OK) {
    
    // Read the uploaded file
    $file = fopen($_FILES['file']['tmp_name'], 'r');
    $data = array();
    $errors = 0;
    $vendoriId = $_POST['session'];
    // Skip the first row (column names)
    fgetcsv($file);
   
    
    // Read file line by line
    while (($line = fgetcsv($file)) !== FALSE) {
        if (!array_filter($line)) {
            // Skip empty row
            continue;
        }
    
        $valFlag = 1;
        $validOptions = array(
            "1WEEK", "2WEEKS", "3WEEKS", "4WEEKS", "5WEEKS",
            "6WEEKS", "7WEEKS", "8WEEKS", "9WEEKS");

            $msg = '';
            $fcf_feasibility_id = trim($line[0]);
            $feasible = trim($line[1]);
            $outOfCoverage = trim($line[2]);
            $rejected = trim($line[3]);
            $OTC =trim($line[4]) ;
            $ARC = trim($line[5]);
            $remarks = trim($line[6]);
            $rejectedReason = trim($line[7]);
            $deliveryTimeLine = trim($line[8]);
            $latitude = trim($line[9]);
            $longtitude = trim($line[10]);
            $sla = trim($line[11]);
            $staticIP = trim($line[12]);
            $staticIPCost = trim($line[13]);
            $feasibleOn = trim($line[14]);
            $query = "select FVFM_FEAS_ID from FUS_VEND_FEAS_MAP where FVFM_FEAS_ID = '".$fcf_feasibility_id."'  and lastmile_type = 'Broadband'";
            $checkFeasibility = DB::ExecuteQuery($query);

             if(count($checkFeasibility)>0){
                $check_feasibilityIMPL = DB::ExecuteQuery("select fcf_feasibility_id from FUS_VEND_FEAS_IMPL where FVFI_VEND_ID = '".$vendoriId."' and fvfi_active_status = 'Y' and fcf_feasibility_id = '".$fcf_feasibility_id."'");
           
                if(count($check_feasibilityIMPL) == 0){

                    if(strtoupper(trim($outOfCoverage)) != 'YES' && strtoupper(trim($outOfCoverage)) != 'NO'){
                        $msg = "Invalid value in Out of coverage. Only Yes or No value is allowed";
                        $valFlag = false;
                    }
                    else if(($valFlag) && strtoupper(trim($rejected)) != 'YES' && strtoupper(trim($rejected)) != 'NO'){
                        $msg = "Invalid value in Rejection. Only Yes or No value is allowed";
                        $valFlag = false;
                    }
                    else if(($valFlag) && strtoupper(trim($feasible)) != 'YES' && strtoupper(trim($feasible)) != 'NO'){
                        $msg = "Invalid value in Feasible. Only Yes or No value is allowed";
                        $valFlag = false;
                    }
                    $yesCount = 0;

                    if (strtoupper(trim($feasible))  == 'YES') {
                        $yesCount++;
                    }
                    if (strtoupper(trim($outOfCoverage)) == 'YES') {
                        $yesCount++;
                    }
                    if (strtoupper(trim($rejected))  == 'YES') {
                        $yesCount++;
                    }
                    if ($yesCount > 1) {
                        $msg = "Only one of 'Feasible', 'Out of Coverage', or 'Rejected' can be set to YES.";
                        $valFlag = 0;
                    }
                    
                    if(($valFlag) && (strtoupper($outOfCoverage) =='YES' || (strtoupper($rejected) =='YES' ))){
                        if(($staticIP != '' || $staticIP != null) || ($OTC != '' || $OTC != null) || ($ARC != '' || $ARC != null) || ($deliveryTimeLine != '' || $deliveryTimeLine != null)  || ($sla != '' || $sla != null) || ($staticIPCost != '' || $staticIPCost != null) ){
                            $msg = "Fields Static IP, OTC, ARC, Delivery Time Line, SLA, and Static IP Cost must be empty when Out of Coverage or Rejected is set to YES";
                            $valFlag = 0;
                        }
                        
                    }
                    if(($valFlag) && (strtoupper($outOfCoverage) =='YES')){
                        if ($rejectedReason !='' || $rejectedReason != null) {
                            $msg = "Rejected Reason must be empty when Out of Coverage  is set to YES";
                            $valFlag = 0;

                        }
                    }
                    if(($valFlag) && (strtoupper($feasible) =='YES')){
                        if ($rejectedReason !='' || $rejectedReason != null) {
                            $msg = "Rejected Reason must be empty when Feasible  is set to YES";
                            $valFlag = 0;

                        }
                    }
                if(($valFlag) &&  (strtoupper($rejected) == 'YES' ) ){
                   
                    if ($rejectedReason =='' || $rejectedReason == null) {
                        $msg = "If 'Rejected' is set to 'Yes', 'Rejected Reason' Cannot be Empty";
                        $valFlag = 0;
                    } else if( strtoupper($rejectedReason) != 'LC NOT REACHABLE' && strtoupper($rejectedReason) != 'NEED CORRECT NUMBER' && strtoupper($rejectedReason) != 'WRONG ADDRESS' ){
                       
                        $msg = "Invalid Rejected Reason. Must be one of: 'LC NOT REACHABLE', 'NEED CORRECT NUMBER', 'WRONG ADDRESS'.";
                        $valFlag = 0;
                    }
                }
                if(($valFlag) && strtoupper($feasible) =='YES' && strtoupper($rejected) =='NO'  && strtoupper($outOfCoverage) =='NO'){
                    if (($valFlag) && (!preg_match('/^\d*\.?\d+$/', $OTC))) {
                        $msg = "Numbers only allowed in OTC";
                        $valFlag = 0;
                    }   
                    if (($valFlag) && (!preg_match('/^\d*\.?\d+$/', $ARC))) {
                       
                        $msg = "Numbers only allowed in ARC";
                        $valFlag = 0;
                       
                    }   
                    if(($valFlag) &&  ( $deliveryTimeLine !='' || $deliveryTimeLine != null)){

                        if (!in_array(strtoupper($deliveryTimeLine), $validOptions)) {
                            $msg = "Invalid 'delivery time' value. Must be between 1Week and 9Weeks";
                            $valFlag = 0;
                        }
                       
                    }
                    if (($valFlag) && (!preg_match('/^\d*\.?\d+$/',$sla))) {
                        $msg = "Numbers only allowed in SLA in %";
                        $valFlag = 0;
                    }   
                    if(($valFlag) && (strtoupper($staticIP) != 'YES' && strtoupper($staticIP) !='NO')){
                        $msg = "Invalid value in Able to provide STATIC IP. Only Yes or No value is allowed";
                        $valFlag = 0;
                    }  
                   
                    
                    
                    if(($valFlag) && (strtoupper($staticIP) == 'NO' ) && ($staticIPCost != '' || !empty($staticIPCost))){
                        $msg = "If 'Static' is set to 'No', then 'Static IP Cost' must be empty.";
                        $valFlag = 0;
                    }
                    if(($valFlag) && (strtoupper($staticIP) == 'YES' ) && ($staticIPCost == '')){
                        $msg = "If 'Static' is set to 'YES', then 'Static IP Cost' cannot  be empty.";
                        $valFlag = 0;
                    }
                    if(($valFlag) && (strtoupper($feasibleOn) != 'OFFNET' && strtoupper($feasibleOn) != 'ONNET')){
                        $msg = "Invalid value in Feasible On. Only OFFNET or ONNET value is allowed";
                        $valFlag = 0;
                    }
                    if(($valFlag) && (!$feasibleOn || $feasibleOn === '')){
                        $msg = "If 'Feasible' is set to 'YES', then 'Feasible On' cannot be empty";
                        $valFlag = 0;
                    }
                }
                    
                    if ($valFlag) {				
                       
                        if(strtoupper($outOfCoverage) =='YES' ){
                            $feasibility_status = 'broadband_outofcoverage';
                            
                        }else if(strtoupper($rejected) =='YES' ){
                            $feasibility_status = 'broadband_rejected';
                            
                        }else if(strtoupper($feasible) =='YES' ){
                            $feasibility_status = 'broadband_feasible';
                            
                        }
                        
                        
                        $date_query = "select fcf_created_on from fus_conn_feasibility where fcf_feasibility_id='" . $fcf_feasibility_id . "'";
                        $value = DB::ExecuteQuery($date_query);

                        $created_on =$value[0]['FCF_CREATED_ON'];

                        $insert = "insert into FUS_VEND_FEAS_IMPL (FCF_FEASIBILITY_ID, FVFI_ACTIVE_STATUS, FVFI_FEAS_STATUS, FVFI_MAST_HT, FVFI_MAST_TYPE, FVFI_FEASIBLE_BY, FVFI_VEND_ID, FVFI_FIBER_DIS_KMS, FVFI_OTC, FVFI_ARC, FVFI_FEAS_REMARK, FVFI_DEL_TIME, FVFI_NF_REASON, FVFI_REJECTION, FVFI_LATTITUDE, FVFI_LONGITUDE, FVFI_CLOSURE_DATE, FVFI_SUBPROVD_NAME, FVFI_VENDOR_CITY, FVFI_ID, CREATED_ON, FVFI_SUBPROVD_NAME_1, FVFI_DISTRIBUTION_SYS, FVFI_FEAS_STATUS_DET, FVFI_SERV_PROVIDER, STATIC_IP, SLA, IPCOST,FEASIBILITY_ON)
                        values ('".$fcf_feasibility_id."', 'Y', '".$feasibility_status."', null, 'NULL', 'NULL', '".$vendoriId."', null, '".$OTC."', '".$ARC."', '".$remarks."', '".$deliveryTimeLine."', 'NULL', 'NULL', '".$longtitude."', '".$latitude."',sysdate, 'NULL', 'NULL', FUS_VEND_FEAS_IMPL_seq.nextval, '".$created_on."', 'NULL', 'NULL', 'NULL', 'NULL', '".$staticIP."', '".$sla."', '".$staticIPCost."','".$feasibleOn."')";
                        
                        
                        $value=DB::ExecuteQuery($insert);

                        // $details_list = DB::ExecuteQuery("select distinct a.PARTY_NUMBER as PARTY_NUMBER, a.PARTY_ID, a.party_name as LABEL,FCF_LINK_ID,fcrc_cust_name,fcf_party_number,FCF_CREATED_BY
                        // from fus_conn_req_cust  o, apps.hz_parties@fusion2sfa a, fus_conn_feasibility fcf
                        // where fcf.fcrc_id = o.fcrc_id AND o.fcrc_cust_id = a.party_number  and a.party_id is not null and fcf_feasibility_id = '".$fcf_feasibility_id."' order by LABEL asc");
                        $details_list = DB::ExecuteQuery("select distinct a.PARTY_NUMBER as PARTY_NUMBER, a.PARTY_ID, a.party_name as LABEL,FCF_LINK_ID,fcrc_cust_name,fcf_party_number,FCF_CREATED_BY
                        from fus_conn_req_cust  o, apps.hz_parties@fusion2sfa a, fus_conn_feasibility fcf
                        where fcf.fcrc_id = o.fcrc_id AND o.fcrc_cust_id = a.party_number  and a.party_id is not null and fcf_feasibility_id = '".$fcf_feasibility_id."' order by LABEL asc");
                        $linkId = $details_list[0]['FCF_LINK_ID'];
                        $cust_name = $details_list[0]['FCRC_CUST_NAME'];
                        $fcf_party_number = $details_list[0]['FCF_PARTY_NUMBER'];
                        $fcf_created_by = strtoupper($details_list[0]['FCF_CREATED_BY']);
                        $partyId = $details_list[0]['PARTY_ID'];

                        // $cust_code = DB::ExecuteQuery("select CUST_ACCOUNT_ID from apps.hz_cust_accounts@fusion2sfa where party_id = '".$partyId."' ");
                        $cust_code = DB::ExecuteQuery("select CUST_ACCOUNT_ID from apps.hz_cust_accounts@fusion2sfa where party_id = '".$partyId."' ");
                        $customer_code = $cust_code[0]['CUST_ACCOUNT_ID'];

                        $status = DB::ExecuteQuery("select FVFI_FEAS_STATUS from FUS_VEND_FEAS_IMPL where fcf_feasibility_id = '".$fcf_feasibility_id."' ");
                        $FVFI_FEAS_STATUS = $status[0]['FVFI_FEAS_STATUS'];
                        $details = $cust_name.'('.$customer_code .') Link ID : '.$linkId. ' - '. $FVFI_FEAS_STATUS;
                        
                        $insert_query = "insert into sify_snet_alerts_tab(SSAT_ID, REF_ID, DETAILS, SALES_USERNAME, DATA_SOURCE, CREATED_BY, CREATION_DATE, LAST_UPDATED_BY, LAST_UPDATED_DATE, PUSHED_DATE)
                        values(sify_snet_alerts_tab_seq.nextval, '".$fcf_feasibility_id."', '".$details."', '".$fcf_created_by."', 'FEASIBILITY', 1130, SYSDATE, 1130, SYSDATE, SYSDATE)";
                        $result = DB::ExecuteNonQuery($insert_query);


                                //echo $query; exit;       
                            // $value = DB::ExecuteQuery($query);  
                                //$query="update sify_feasib_vendor_mapping set status='completed', vendor_completed_date=sysdate where vendor_id=".$vid." and feasibility_id=".$fid;
                                if($feasibility_status == 'broadband_outofcoverage' || $feasibility_status == 'broadband_rejected' || $feasibility_status == 'broadband_feasible'){
                                    $query_update="update fus_conn_feasibility set fcf_status_broadband = 40 where  fcf_feasibility_id=".$fcf_feasibility_id;
                                    $value_update=DB::ExecuteQuery($query_update);	
                                }


                        $msg = "Feasibilityn has been closed Successfully";
                    }
                   

                
                }
                else{
                    $msg = "Feasibility has already been closed";
                    $valFlag = 0;
                }
            } 
            else{
                 
                    $msg = "Feasibility has not raised in Broadband";
                    $valFlag = 0;
            }
            if($valFlag == 0){
                $acti = 'Validation Error';
            }
            else{
                $acti = 'Closed';

            }
            $record = array(
                'fcf_feasibility_id' => $fcf_feasibility_id,
                'feasibilityStatus' => '',
                'OTC' => $OTC,
                'ARC' => $ARC,
                'sla' => $sla,
                'staticIP' => $staticIP,
                'staticIPCost' => $staticIPCost,
                'remarks' => $remarks,
                'status' => $msg,
                'Activity' => $acti
            );
            
            $data[] = $record;

          
        
    }

    // Close the file
    fclose($file);

    // Send JSON response
    echo json_encode($data);
} else {
    echo json_encode(array('error' => 'File upload failed'));
}
?>
