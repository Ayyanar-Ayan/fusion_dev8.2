<?php
include "../common.php"; 
$UserSession = HttpRequest::GetSessionParm("USER_SESSION");
$request = isset($_REQUEST["action"]) ? $_REQUEST["action"] : "";
if ($request == "download") {
    $CSV_SU = $_SESSION["CSV_SU"];
    $CSV_SU_FNAME = $_SESSION["CSV_SU_FNAME"];
    $filename = "AFC_RECORD";
    header("Content-type: text/csv");
    header("Content-Disposition: attachment; filename=$CSV_SU_FNAME");
    header("Pragma: no-cache");
    header("Expires: 0");
    $outputBuffer = fopen("php://output", 'w');
    fputcsv($outputBuffer, array("Link ID", "Order No", "Revival", "Customer","Fusion","Status"));
    foreach ($CSV_SU as $val) {
        unset($val["is_error"]);
        fputcsv($outputBuffer, $val);
    }
    fclose($outputBuffer);
    exit;
}  
$vas_type = isset($_REQUEST["vas_type"])?$_REQUEST["vas_type"]:"";
//pr($_REQUEST);
$Curr_date = date("d-M-Y ", time()); 
$Status = array("FN" => "-", "TNR" => 0, "TC" => 0, "TP" => 0, "TS" => 0, "TE" => 0, "TC" => 0, "STATUS" => 'Uploading..', "IProgress" => "0%","customer_name"=>"", "batch_id" =>"","g_data"=>"","g_hash_key"=>"","g_party_no"=>"","vas_type"=>$vas_type);
$files = $_FILES["bulk_upload_file"]; 
$Status["customer_name"]=isset($_REQUEST["cust_name"])?$_REQUEST["cust_name"]:"";
$oppo_id=isset($_REQUEST["oppo_id"])?$_REQUEST["oppo_id"]:"";
$batch_query = "SELECT NVL(MAX(BATCH_ID),0) + 1 NEXT_BATCH_ID FROM FUS_CPQ_FEAS_SEL FCFS WHERE FCFS.OPPORTUNITY_ID = '$oppo_id'";
$bres = DB::ExecuteQuery($batch_query);
$hash_key = base_convert(microtime(false), 10, 36); 
$data = array();
$party_no = isset($_REQUEST["PARTY_NUMBER"])?$_REQUEST["PARTY_NUMBER"]:"";
$data["party_no"]=$party_no;
$data["cust_name"] = isset($_REQUEST["cust_name"])?$_REQUEST["cust_name"]:"";
$data["oppo_id"] = isset($_REQUEST["oppo_id"])?$_REQUEST["oppo_id"]:"";
$data['feas_raised_from'] = date('d-M-Y',strtotime("-30 days",time()));
$data["feas_raised_to"] = date('d-M-Y',time()); 
$batch_number = (isset($bres[0]["NEXT_BATCH_ID"])?$bres[0]["NEXT_BATCH_ID"]:"1");
$batch_id = $oppo_id."-".$batch_number;
$Status["g_data"] = bc(json_encode($data));
$Status["g_hash_key"] = $hash_key;
$Status["g_party_no"] = $party_no;
$Status["g_batch_id"] = bc($batch_id);
$Status["batch_id"] = $batch_id;
$file_data = array();
if (!empty($files) && $files["error"] == 0) {
    $csvFile = $files["tmp_name"];
    $Status["FN"] = $files["name"];
    if (!empty($csvFile)) {
        $importer = new CsvImporter($csvFile, true);
        while ($datas = $importer->get()) {
            $file_data = $datas;
            $Status["TNR"] = count($file_data);
            $Status["STATUS"] = "Fetching data from file..";
            echo '<script language="javascript">
                if (typeof parent.Iprocess !== "undefined") { 
                    parent.UStatus(' . json_encode($Status) . ');                
                }  
                </script>';
            echo " \n";
            ob_flush();
            flush();
        }
    } else {
        $Status["IProgress"] = "100%";
        $Status["STATUS"] = "No Records found..";
    }
} else {
    $Status["FN"] = $files["name"];
    $Status["IProgress"] = "100%";
    $Status["STATUS"] = "Invlaid file.";
}

$Status["STATUS"] = "Validate & Import.";
$Status["TNR"] = count($file_data);
$Status["TP"] = count($file_data);
echo '<script language="javascript">
        if (typeof parent.Iprocess !== "undefined") { 
            parent.UStatus(' . json_encode($Status) . ');                
        }  
    </script>';
echo str_repeat(' ', 1024 * 64);
echo " \n";
ob_flush();
flush(); 
$_SESSION["CSV_SU_FNAME"]= $files["name"];
$Success = 0;
$Error = 0;
$ReturnData = array("link_id" => "", "order_no" => "", "validation1" => "", "validation2" => "", "validation3" => "", "msg" => "", "is_error" => "0");
//foreach ($file_data as $k=>$data){ 
$final_data = array();
$_SESSION["CSV_SU"]=$final_data;
$update = isset($_REQUEST["opration"])?$_REQUEST["opration"]:"";
$CPQ_FLOW = new CPQ_FLOW();
$VatType = $CPQ_FLOW->VatType();
$CPQ_FLOW->removeCharacters($file_data);
for ($i = 0; $i < count($file_data); $i++) {

    $data = array_map('trim', $file_data[$i]);
	//echo "<script>console.dir('" . $data . "');</script>";
    $valFlag = true;
    $msg = 'Success';
    //if($vas_type == "sify")
    //{
    $ReturnData["link_id"] = isset($data[0]) ? $data[0] : ""; 
    $ReturnData["address1"] = isset($data[1]) ? $data[1] : ""; 
    $ReturnData["address2"] = isset($data[2]) ? $data[2] : ""; 
    $ReturnData["address3"] = isset($data[3]) ? $data[3] : ""; 
    $ReturnData["city"] = isset($data[4]) ? $data[4] : ""; 
    $ReturnData["pincode"] = isset($data[5]) ? $data[5] : ""; 
    $ReturnData["vas_type"] = isset($data[6]) ? $data[6] : ""; 
	$ReturnData["state"] = isset($data[7]) ? $data[7] : ""; 
	
	$city = trim($data[4]);
	$state = trim($data[7]);
	/*
    }else
    {
        $ReturnData["link_id"] = "-"; 
        $ReturnData["address1"] = isset($data[0]) ? $data[0] : ""; 
        $ReturnData["address2"] = isset($data[1]) ? $data[1] : ""; 
        $ReturnData["address3"] = isset($data[2]) ? $data[2] : ""; 
        $ReturnData["city"] = isset($data[3]) ? $data[3] : ""; 
        $ReturnData["pincode"] = isset($data[4]) ? $data[4] : ""; 
        $ReturnData["vas_type"] = isset($data[5]) ? $data[5] : ""; 
		$ReturnData["state"] = isset($data[6]) ? $data[6] : ""; 
		
		$city = trim($data[3]);
		$state = trim($data[6]);
    }
	*/
    $ReturnData["msg"] = "";
    $ReturnData["is_error"] = 0;
	
	
	$city_valid = 0;
	if($vas_type == "Nonsify") {
		
		$city_val_query = DB::ExecuteQuery("select count(1) c from (select a.LOOKUP_CODe as CITY,a.DESCRIPTION as STATE FROM APPS.FND_LOOKUP_VALUES@fusion2sfa A where A.LOOKUP_TYPE = 'TAP_CITY' order by a.LOOKUP_CODE) where upper(city) = upper('".$city."') and upper(state) = upper('".$state."')");	
		
			if($city_val_query[0]['C'] == 0) {
				$city_valid = 1;
			}  
		
    }
	
	
	
    if(count($data) != 8){
        $msg = 'Invalid CSV format use comma ( , ) separated format or data may be empty';
        $valFlag = false;
    } elseif (empty($data[0]) ) {
        $valFlag = false;
        $msg = 'Data cannot be empty';
    }
	else if($vas_type == "sify" && (trim($data[0]) =="" || trim($data[6]) ==""))
    {
        $valFlag = false; 
        $msg = 'Please enter mandatory fields';
    }
	else if($vas_type == "Newsify" && (trim($data[0]) =="" || trim($data[6]) ==""))
    {
        $valFlag = false;
        $msg = 'Please enter mandatory fields';
    }
    else if( $vas_type == "Nonsify" && (trim($data[0]) =="" || trim($data[1]) ==""|| trim($data[2]) =="" || trim($data[4]) =="" || trim($data[5]) =="" || trim($data[6]) =="" || trim($data[7]) =="")) {
        $valFlag = false;
        $msg = 'Please enter mandatory fields';
    }
    else if(($vas_type == "sify" && !in_array(trim($data[6]),$VatType))  )
    {
        $valFlag = false;
        $msg = 'Invalid Vas Type';
   }/*else if(($vas_type == "sify" && strtoupper(trim($data[6])) == "SDWAN") )
    {
        $valFlag = false;
       $msg = 'Sify links does not allow the VAS type as SDWAN.';
    }*/else if (($vas_type == "Nonsify" && !in_array(trim($data[6]),$VatType)))
    {
        $valFlag = false;
        $msg = 'Invalid Vas Type';
    } else if($vas_type == "Newsify" && trim($data[6]) != 'SDWAN' && trim($data[6]) != 'MCPE' && trim($data[6]) != 'MNOC')
    { 
        $valFlag = false;
        $msg = 'Invalid Vas Type. SDWAN & MCPE only allowed.';
    }  else if($vas_type == "Nonsify" && (strlen(trim($data[1])) > 75 || strlen(trim($data[2])) > 75 || strlen(trim($data[3])) > 75)){
		$valFlag = false;
        $msg = 'Address length Exceedded';
		
	} else if($vas_type == "Nonsify" && $city_valid == 1) {
		
		$valFlag = false;
        $msg = 'City not Valid';  
		
    } else
    {  
       // $datas = DB::ExecuteQuery("select count(1) as TOTAL from fus_conn_impl where fci_linkid= '".$data[0]."'");
        if($vas_type == "sify")
        {
            $datas = $CPQ_FLOW->SFALinkAddress($data[0]); 
            $Data_Party_id =isset($datas[0]["PARTY_ID"])?$datas[0]["PARTY_ID"]:"";
			$link_status = $CPQ_FLOW->LinkStatus($data[0]);
            if($Data_Party_id =="" || $link_status == 2)
            {
                $valFlag = false;
                $msg = 'Invalid Link Id';
            }
        } 
		else if($vas_type == "Newsify")
        {
            $datas = DB::ExecuteQuery("select * from FUS_CPQ_SITE_V where ref_id = '".$data[0]."'"); 
			
            $Data_Party_id =isset($datas[0]["PARTY_ID"]) ? $datas[0]["PARTY_ID"]:"";
			
			//$link_status = $CPQ_FLOW->LinkStatus($data[0]);
            if($Data_Party_id =="")
            {
                $valFlag = false;
                $msg = 'Invalid SID';
            }
        }
		else {
             $Data_Party_id = $CPQ_FLOW->GetOSCPartyID($party_no);            
        }
		
		
		
        if($valFlag) 
        {
			
            if($vas_type == "sify")
            {
				$sel = new FUS_CPQ_FEAS_SEL();
                $sel->FEASIBILITY_ID = $data[0];
                $sel->PRI_LINK_ID = $data[0];
                $sel->SHIP_TO_ID = isset($datas[0]["SHIP_TO_ID"])?$datas[0]["SHIP_TO_ID"]:"";
                $sel->BILL_TO_ID = isset($datas[0]["BILL_TO_ID"])?$datas[0]["BILL_TO_ID"]:"";
                $sel->PARTY_ID = isset($datas[0]["PARTY_ID"])?$datas[0]["PARTY_ID"]:"";
                $sel->ADDRESS1 = isset($datas[0]["SHIP_ADDRESS1"])?$CPQ_FLOW->allowString($datas[0]["SHIP_ADDRESS1"]):oracleaddslashes($data[1]);
                $sel->ADDRESS2 = isset($datas[0]["SHIP_ADDRESS2"])?$CPQ_FLOW->allowString($datas[0]["SHIP_ADDRESS2"]):oracleaddslashes($data[2]);
                $sel->ADDRESS3 = isset($datas[0]["SHIP_ADDRESS3"])?$CPQ_FLOW->allowString($datas[0]["SHIP_ADDRESS3"]):oracleaddslashes($data[3]);
                $sel->CITY = isset($datas[0]["SHIP_CITY"])?$datas[0]["SHIP_CITY"]:oracleaddslashes($data[4]);
                $sel->STATE = isset($datas[0]["SHIP_STATE"])?$datas[0]["SHIP_STATE"]:oracleaddslashes($data[7]);
                $sel->PIN = isset($datas[0]["SHIP_POSTAL_CODE"])?$CPQ_FLOW->allowInteger($datas[0]["SHIP_POSTAL_CODE"]):oracleaddslashes($data[5]);
                $sel->BILL_ADDR1 = isset($datas[0]["BILL_ADDRESS1"])?$CPQ_FLOW->allowString($datas[0]["BILL_ADDRESS1"]):"";
                $sel->BILL_ADDR2 = isset($datas[0]["BILL_ADDRESS2"])?$CPQ_FLOW->allowString($datas[0]["BILL_ADDRESS2"]):"";
                $sel->BILL_ADDR3 = isset($datas[0]["BILL_ADDRESS3"])?$CPQ_FLOW->allowString($datas[0]["BILL_ADDRESS3"]):"";
                $sel->BILL_CITY = isset($datas[0]["BILL_CITY"])?$datas[0]["BILL_CITY"]:"";
                $sel->BILL_PIN = isset($datas[0]["BILL_POSTAL_CODE"])?$CPQ_FLOW->allowInteger($datas[0]["BILL_POSTAL_CODE"]):"";
                $sel->BILL_SITE_CODE = isset($datas[0]["BILL_LOCATION"])?$datas[0]["BILL_LOCATION"]:"";
                $sel->SITECODE = isset($datas[0]["SHIP_LOCATION"])?$datas[0]["SHIP_LOCATION"]:"";
                $sel->VAS_TYPE =  isset($data[6]) ? $data[6] : "";
				$sel->TYPE = 'R1';
				
				$sel->BANDWIDTH = '0';
				$sel->LOCAL_BANDWIDTH = '0';
				$sel->PORT_BW = 0;
				$sel->LOCAL_BW = 0;
				$sel->INTERFACE = '';
				$sel->ACTIVITY = '';                        
				//$sel->LASTMILE = $data; 
				$sel->WSG_TOWER_HEIGHT = '-';
				$sel->WSG_TOWER_MODEL = '-';
				$sel->WSG_FIBRE_LENGTH = '0';
				$sel->WSG_TOWER_TYPE = '-'; 
				$sel->FIBRE_TOTAL_KM = 0;
				$sel->FIBRE_TOTAL_OPEX = 0;
				$sel->FIBRE_TOTAL_CAPEX = 0;
				$sel->LASTMILE = ""; 
				$sel->LL_BSO = '-';
				$sel->LL_TOTAL_OTC = '';
				$sel->LL_TOTAL_ARC = ''; 
				$sel->OPPORTUNITY_ID = $oppo_id;
				$sel->PARTY_NUMBER = $party_no;
				$sel->HASH_KEY = $hash_key;
				$sel->BATCH_ID = $batch_number; 
				$sel->STATUS = "Y"; 
				$sel->MODIFIED_BY = $UserSession->UserLogin;
				$sel->MODIFIED_ON = $sel->sysDate();  
				$sel->LINK_TYPE_PRI = '0';
				$sel->LINK_TYPE_SEC = '0';
				$sel->LINK_TYPE_TERR = '0'; 
				$sel->CREATED_BY = $UserSession->UserLogin;
				$sel->CREATED_ON = $sel->sysDate();
				$sel->IS_VAS = 'Y';
				$sel->Insert();
				
				
				$stateName = '';
				$state_sql = DB::ExecuteQuery("select * from fus_city_state_region where upper(fus_city) = '".strtoupper($sel->CITY)."'");
				
				$stateName = $state_sql[0]['FUS_STATE'];
					
				$ReturnData["address1"] = isset($datas[0]["SHIP_ADDRESS1"])?$CPQ_FLOW->allowString($datas[0]["SHIP_ADDRESS1"]):oracleaddslashes($data[1]); 
				$ReturnData["address2"] = isset($datas[0]["SHIP_ADDRESS2"])?$CPQ_FLOW->allowString($datas[0]["SHIP_ADDRESS2"]):oracleaddslashes($data[2]); 
				$ReturnData["address3"] = isset($datas[0]["SHIP_ADDRESS3"])?$CPQ_FLOW->allowString($datas[0]["SHIP_ADDRESS3"]):oracleaddslashes($data[3]); 
				$ReturnData["city"] = isset($datas[0]["SHIP_CITY"])?$datas[0]["SHIP_CITY"]:oracleaddslashes($data[4]); 
				$ReturnData["pincode"] = isset($datas[0]["SHIP_POSTAL_CODE"])? $CPQ_FLOW->allowInteger($datas[0]["SHIP_POSTAL_CODE"]):oracleaddslashes($data[5]); 
				$ReturnData["vas_type"] = isset($data[6]) ? $data[6] : ""; 
				$ReturnData["state"] = isset($stateName) ? $stateName : ""; 
				
            } 
			else if($vas_type == "Newsify")
            {   
				$new_sify_final_data = array();
				///echo '<pre>';print_r($datas);die; 
				for($k=0;$k<count($datas);$k++){					
									
					$sel = new FUS_CPQ_FEAS_SEL();
					$sel->FEASIBILITY_ID = 0;
					$sel->PRI_LINK_ID = $data[0];
					$sel->SHIP_TO_ID = isset($datas[$k]["SHIP_TO_ID"])?$datas[$k]["SHIP_TO_ID"]:"";
					$sel->BILL_TO_ID = isset($datas[$k]["BILL_TO_ID"])? $datas[$k]["BILL_TO_ID"]:"";
					$sel->PARTY_ID = isset($datas[$k]["PARTY_ID"])? $datas[$k]["PARTY_ID"]:"";
					$sel->ADDRESS1 = isset($datas[$k]["ADDRESS1"])? $CPQ_FLOW->allowString($datas[$k]["ADDRESS1"]):oracleaddslashes($data[1]);
					$sel->ADDRESS2 = isset($datas[$k]["ADDRESS2"])? $CPQ_FLOW->allowString($datas[$k]["ADDRESS2"]):oracleaddslashes($data[2]);
					$sel->ADDRESS3 = isset($datas[$k]["ADDRESS3"])? $CPQ_FLOW->allowString($datas[$k]["ADDRESS3"]):oracleaddslashes($data[3]);
					$sel->CITY = isset($datas[$k]["CITY"])? $datas[$k]["CITY"]:oracleaddslashes($data[4]);
                    $sel->STATE = isset($datas[$k]["STATE"])? $datas[$k]["STATE"]:oracleaddslashes($data[7]);
					$sel->PIN = isset($datas[$k]["PIN"])? $CPQ_FLOW->allowInteger($datas[$k]["PIN"]):oracleaddslashes($data[5]);
					$sel->BILL_ADDR1 = isset($datas[$k]["BILL_ADDR1"])? $CPQ_FLOW->allowString($datas[$k]["BILL_ADDR1"]):"";
					$sel->BILL_ADDR2 = isset($datas[$k]["BILL_ADDR2"])? $CPQ_FLOW->allowString($datas[$k]["BILL_ADDR2"]):"";
					$sel->BILL_ADDR3 = isset($datas[$k]["BILL_ADDR3"])? $CPQ_FLOW->allowString($datas[$k]["BILL_ADDR3"]):"";
					$sel->BILL_CITY = isset($datas[$k]["BILL_CITY"])? $datas[$k]["BILL_CITY"]:"";
					$sel->BILL_PIN = isset($datas[$k]["BILL_PIN"])? $CPQ_FLOW->allowInteger($datas[$k]["BILL_PIN"]):"";
					$sel->BILL_SITE_CODE = isset($datas[$k]["BILL_SITE_CODE"])? $datas[$k]["BILL_SITE_CODE"]:"";
					$sel->SITECODE = isset($datas[$k]["SITECODE"])? $datas[$k]["SITECODE"]:"";
					$sel->VAS_TYPE =  isset($data[6]) ? $data[6] : "";
					
					
					// added by tamil t 
					$sel->ADDRESS1 = isset($datas[$k]["ADDRESS1"])?$CPQ_FLOW->allowString($datas[$k]["ADDRESS1"]):oracleaddslashes($data[1]);
					$sel->ADDRESS2 = isset($datas[$k]["ADDRESS2"])?$CPQ_FLOW->allowString($datas[$k]["ADDRESS2"]):oracleaddslashes($data[2]);
					$sel->ADDRESS3 = isset($datas[$k]["ADDRESS3"])?$CPQ_FLOW->allowString($datas[$k]["ADDRESS3"]):oracleaddslashes($data[3]);
					//$sel->CITY = isset($datas[$k]["CITY"])?$datas[$k]["CITY"]:oracleaddslashes($data[4]); 
					//$sel->PIN = isset($datas[$k]["PIN"])?$CPQ_FLOW->allowInteger($datas[$k]["PIN"]):oracleaddslashes($data[5]);
					
					$sel->TYPE = 'R3';
					$sel->SDWAN_REF_ID = trim(strtoupper($data[0]));
					
					$sel->BANDWIDTH = '0';
					$sel->LOCAL_BANDWIDTH = '0';
					$sel->PORT_BW = 0;
					$sel->LOCAL_BW = 0;
					$sel->INTERFACE = '';
					$sel->ACTIVITY = '';                        
					//$sel->LASTMILE = $data; 
					$sel->WSG_TOWER_HEIGHT = '-';
					$sel->WSG_TOWER_MODEL = '-';
					$sel->WSG_FIBRE_LENGTH = '0';
					$sel->WSG_TOWER_TYPE = '-'; 
					$sel->FIBRE_TOTAL_KM = 0;
					$sel->FIBRE_TOTAL_OPEX = 0;
					$sel->FIBRE_TOTAL_CAPEX = 0;
					$sel->LASTMILE = ""; 
					$sel->LL_BSO = '-';
					$sel->LL_TOTAL_OTC = '';
					$sel->LL_TOTAL_ARC = ''; 
					$sel->OPPORTUNITY_ID = $oppo_id;
					$sel->PARTY_NUMBER = $party_no;
					$sel->HASH_KEY = $hash_key;
					$sel->BATCH_ID = $batch_number; 
					$sel->STATUS = "Y"; 
					$sel->MODIFIED_BY = $UserSession->UserLogin;
					$sel->MODIFIED_ON = $sel->sysDate();  
					$sel->LINK_TYPE_PRI = '0';
					$sel->LINK_TYPE_SEC = '0';
					$sel->LINK_TYPE_TERR = '0'; 
					$sel->CREATED_BY = $UserSession->UserLogin;
					$sel->CREATED_ON = $sel->sysDate();
					$sel->IS_VAS = 'Y';
					$sel->Insert();
					
					$stateName = '';
					$state_sql = DB::ExecuteQuery("select * from fus_city_state_region where upper(fus_city) = '".strtoupper($sel->CITY)."'");
					
					$stateName = $state_sql[0]['FUS_STATE'];  
					
					$RetData["link_id"] = isset($data[0]) ? $data[0] : ""; 
					$RetData["address1"] = isset($data[1]) ? $data[1] : ""; 
					$RetData["address2"] = isset($data[2]) ? $data[2] : ""; 
					$RetData["address3"] = isset($data[3]) ? $data[3] : ""; 
					$RetData["city"] = isset($data[4]) ? $data[4] : ""; 
					$RetData["pincode"] = isset($data[5]) ? $data[5] : ""; 
					$RetData["vas_type"] = isset($data[6]) ? $data[6] : "";
			
					$RetData["address1"] = isset($datas[$k]["ADDRESS1"])?$CPQ_FLOW->allowString($datas[$k]["ADDRESS1"]):oracleaddslashes($data[1]); 
					$RetData["address2"] = isset($datas[$k]["ADDRESS2"])?$CPQ_FLOW->allowString($datas[$k]["ADDRESS2"]):oracleaddslashes($data[2]); 
					$RetData["address3"] = isset($datas[$k]["ADDRESS3"])?$CPQ_FLOW->allowString($datas[$k]["ADDRESS3"]):oracleaddslashes($data[3]); 
					$RetData["city"] = isset($datas[$k]["CITY"])?$datas[$k]["CITY"]:oracleaddslashes($data[4]); 
					$RetData["pincode"] = isset($datas[$k]["PIN"])? $CPQ_FLOW->allowInteger($datas[$k]["PIN"]):oracleaddslashes($data[5]);
					$RetData["vas_type"] = isset($data[6]) ? $data[6] : "";
					$RetData["state"] = isset($stateName) ? $stateName : "";  
					
					$RetData["is_error"] = 0;
					$RetData["msg"] = 'Success'; 

					$new_sify_final_data[] = $RetData; 
				}
                
            }
			else
            {   
				
				$sel = new FUS_CPQ_FEAS_SEL();
                $sel->PARTY_ID = $Data_Party_id;
                $sel->ADDRESS1 = oracleaddslashes($data[1]);
                $sel->ADDRESS2 = oracleaddslashes($data[2]);
                $sel->ADDRESS3 = oracleaddslashes($data[3]);
                $sel->CITY = oracleaddslashes($data[4]);
                $sel->STATE = oracleaddslashes($data[7]);
                $sel->PIN = oracleaddslashes($data[5]);
                $sel->VAS_TYPE =  isset($data[6]) ? $data[6] : ""; 
                $sel->FEASIBILITY_ID =0;
				$sel->TYPE = 'R2';
				$sel->SDWAN_REF_ID = trim(strtoupper($data[0]));
				
				$sel->BANDWIDTH = '0';
				$sel->LOCAL_BANDWIDTH = '0';
				$sel->PORT_BW = 0;
				$sel->LOCAL_BW = 0;
				$sel->INTERFACE = '';
				$sel->ACTIVITY = '';                        
				$sel->LASTMILE = $data; 
				$sel->WSG_TOWER_HEIGHT = '-';
				$sel->WSG_TOWER_MODEL = '-';
				$sel->WSG_FIBRE_LENGTH = '0';
				$sel->WSG_TOWER_TYPE = '-'; 
				$sel->FIBRE_TOTAL_KM = 0;
				$sel->FIBRE_TOTAL_OPEX = 0;
				$sel->FIBRE_TOTAL_CAPEX = 0;
				$sel->LASTMILE = ""; 
				$sel->LL_BSO = '-';
				$sel->LL_TOTAL_OTC = '';
				$sel->LL_TOTAL_ARC = ''; 
				$sel->OPPORTUNITY_ID = $oppo_id;
				$sel->PARTY_NUMBER = $party_no;
				$sel->HASH_KEY = $hash_key;
				$sel->BATCH_ID = $batch_number; 
				$sel->STATUS = "Y"; 
				$sel->MODIFIED_BY = $UserSession->UserLogin;
				$sel->MODIFIED_ON = $sel->sysDate();  
				$sel->LINK_TYPE_PRI = '0';
				$sel->LINK_TYPE_SEC = '0';
				$sel->LINK_TYPE_TERR = '0'; 
				$sel->CREATED_BY = $UserSession->UserLogin;
				$sel->CREATED_ON = $sel->sysDate();
				$sel->IS_VAS = 'Y';
				$sel->Insert(); 
            }
			
               
        }
    }
	
    if (!$valFlag) {
        $Error++;
        $ReturnData["is_error"] = 1;
    } else {
        $Success++;
    }
	
    $ReturnData["msg"] = $msg;
    $percent = intval(($i + 1) / $Status["TNR"] * 100) . "%";
    $Status["IProgress"] = intval(($i + 1) / $Status["TNR"] * 100) . "%";
    $Status["TC"] = ($i + 1);
    $Status["TS"] = $Success;
    $Status["TE"] = $Error;
    $Status["TP"] = $Status["TNR"] - $Status["TC"];
    if ($Status["TNR"] == $Status["TC"]) {
        $Status["STATUS"] = "Completed.";
    }
		
		if($vas_type == "Newsify" && $valFlag == true) {
			foreach($new_sify_final_data as $key => $val){
				echo '<script language="javascript">
					if (typeof parent.Iprocess !== "undefined") {
						// the variable is defined
						parent.Iprocess = "' . $percent . '";
						parent.UStatus(' . json_encode($Status) . '); 
						parent.pushData(' . json_encode($val) . ');  
					}  
				</script>';
				echo " \n";
			}
		} else {
			echo '<script language="javascript">
			if (typeof parent.Iprocess !== "undefined") {
				// the variable is defined
				parent.Iprocess = "' . $percent . '";
				parent.UStatus(' . json_encode($Status) . '); 
				parent.pushData(' . json_encode($ReturnData) . '); 
			}  
			</script>';
			echo " \n"; 
		}
		
		//$final_data[] = $ReturnData;
		
		if($vas_type == "Newsify" && $valFlag == true) {
			foreach($new_sify_final_data as $key => $val){
				$final_data[] = $val;
			}
		} else {
			$final_data[] = $ReturnData;
		}
		//echo '<pre>';print_r($final_data);
		if ($Status["TNR"] == $Status["TC"]) { 
		   $_SESSION["CSV_SU"]= $final_data;
		} 
		
		ob_flush();
		flush();
}

class CsvImporter {

    private $fp;
    private $parse_header;
    private $header;
    private $delimiter;
    private $length;

    //-------------------------------------------------------------------- 
    function __construct($file_name, $parse_header = false, $delimiter = ",", $length = 8000) {
        $this->fp = fopen($file_name, "r");
        $this->parse_header = $parse_header;
        $this->delimiter = $delimiter;
        $this->length = $length;
        $this->lines = isset($lines)?$lines:0;

        if ($this->parse_header) {
            $this->header = fgetcsv($this->fp, $this->length, $this->delimiter);
        }
    }

    //-------------------------------------------------------------------- 
    function __destruct() {
        if ($this->fp) {
            fclose($this->fp);
        }
    }

    //-------------------------------------------------------------------- 
    function get($max_lines = 0) {
        //if $max_lines is set to 0, then get all the data 

        $data = array();

        if ($max_lines > 0)
            $line_count = 0;
        else
            $line_count = -1; // so loop limit is ignored 

        while ($line_count < $max_lines && ($row = fgetcsv($this->fp, $this->length, $this->delimiter)) !== FALSE) {
            if (trim($row[0]) != "") {
                if ($this->parse_header) {
                    $row_new = array();
                    foreach ($this->header as $i => $heading_i) {
                        $row_new[] = $row[$i];
                    }
                    $data[] = $row_new;
                } else {
                    $data[] = $row;
                }

                if ($max_lines > 0)
                    $line_count++;
            }
        }
        return $data;
    }

    //-------------------------------------------------------------------- 
}

//ob_clean();
// Tell user that the process is completed
//echo '<script language="javascript">document.getElementById("information").innerHTML="Process completed"</script>';
?> 
