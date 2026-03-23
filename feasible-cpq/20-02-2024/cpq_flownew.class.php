<?php 
############################################################################
# ORGANIZATION : SIFY TECHNOLOGIES LIMITED
# DEVELOPED BY : Manikandan.R
# DATE	       : WEDNESDAY, May 5 2016
# DESCRIPTION  : Feasibility CPQ Flow CLASS
############################################################################
include_once(ROOTPATH."db/oracledbobject.class.php"); 
class CPQ_FLOWNEW extends DBObject
{
    var $Lastmile;
    var $FCFS;
    var $UserSession;
    var $FCFBL;
    var $OSC_WS;
    var $DB;
    var $SPL;
    public function __construct() {
        $this->Lastmile = array('Offnet', 'Wireless', 'Sify RF','Fiber','Vbso','VSAT','BROADBAND','OFFNET_RF','OFFNET_WIRED_NON_TELCO','Leased Line','BSO Wireless','BSO Wireline','ETHERNET DROP SIFY BSTN');
        $this->FCFS = new FUS_CPQ_FEAS_SEL();
        $this->FCFBL = new FUS_CPQ_FEAS_BATCH_LIST();
        $this->UserSession = HttpRequest::GetSessionParm("USER_SESSION");
        $this->OSC_WS ='https://ws.sify.net/'; 
        
    }
    function Createbatch()
    {
        $holder 		= file_get_contents('php://input');
        $requestData = (array) json_decode($holder);
        parse_str($requestData["data"],$_REQUEST); 
        $Data = $_REQUEST;
		
		// echo '<pre>';
		// print_r($Data);
        // die;
       
		
        $lt = (isset($Data['LINK_TYPE'])) ? $Data['LINK_TYPE'] : array();  
        $oppo_id = (isset($Data['oppo_id'])) ? $Data['oppo_id'] :'';
		
		if($oppo_id !=''){
			$oppo_arr = explode('-',$oppo_id);
			$oppo_id = (int)$oppo_arr[0];
			$oppo_no = (int)$oppo_arr[1];
		} else {
			$oppo_no = '';
			$oppo_id = '';
		}
		 
		
		
        $party_no = (isset($Data['PARTY_NUMBER'])) ? $Data['PARTY_NUMBER'] :'';
        $hask_key = (isset($Data['hash_key'])) ? $Data['hash_key'] :'';
        $batch_id = (isset($Data['batch_id'])) ? $Data['batch_id'] :'';
        $partner = (isset($Data['Is_partner'])) ? $Data['Is_partner'] :''; 
        $count = 0;    
        if($hask_key == "")
        {
            $hask_key =base_convert(microtime(false), 10, 36);
        } 
        $this->RemoveOldBatch($batch_id,$party_no,$oppo_id);
        $Party_id = $this->GetOSCPartyID($party_no);
        if($partner == "N")
        { 
            foreach ($this->Lastmile as $data) {  
                if(isset($Data[$data])){
                    $where = '';
                    $in_cond = ''; 
                    $feas_id_val ='';  
                    if ($data !== 'Offnet') {
                        $in_cond = implode(',', $Data[$data]);
                        $where .= ($data === 'Wireless') ? " AND upper(lastmile) = upper('$data') " : " AND upper(lastmile) = upper('$data')  ";
                        if($data == 'Vbso'){
                            $where .= "AND  FEAS_LASTMILE !='-'";
                        }
                    } else {
                        $in_offnet = array_keys($Data[$data]);
                        if (count($in_offnet) > 0) {
                            $where .= " AND upper(lastmile) = upper('$data') AND upper(BSO) IN ('" . implode("','", $in_offnet) . "') ";
                        }
                        $ii = 1;
                        foreach ($Data[$data] as $bso => $fids) {
                            $comma = ($ii === 1) ? '' : ',';
                            $in_cond .= $comma . implode(',', $fids);
                            $feas_id_val = $fids;
                            $ii++;
                        }
                    }
                    $feasList = $Data[$data];
                    // echo  $Data['BSO_VENDOR_CODE'][$feas_id_val];
	
                   $sql = "select * from feas_lm_v where  FCF_FEASIBILITY_ID IN (" . $in_cond . ") $where"; 

                    $linkType = isset($lt[$data])?$lt[$data]:array();
                    $linkType_pri = isset($Data[$data."_Pri"])?$Data[$data."_Pri"]:array();
                    $linkType_buck = isset($Data[$data."_buck"])?$Data[$data."_buck"]:array(); 
                   
            
                    $feas = DB::ExecuteQuery($sql); 
                  
                    $Offnet_OTC = isset($Data["Offnet_OTC"])?$Data["Offnet_OTC"]:array();
                    $Offnet_ARC = isset($Data["Offnet_ARC"])?$Data["Offnet_ARC"]:array();
                    $Fiber_KM    = isset($Data["Fiber_KM"])?$Data["Fiber_KM"]:array();
                    $Fiber_OPEX = isset($Data["Fiber_OPEX"])?$Data["Fiber_OPEX"]:array();
                    $Fiber_CAPEX = isset($Data["Fiber_CAPEX"])?$Data["Fiber_CAPEX"]:array();
                    $tower_type = isset($Data["Wireless_TowerType"])?$Data["Wireless_TowerType"]:array();
                    $Wireless_TowerHeight = isset($Data["Wireless_TowerHeight"])?$Data["Wireless_TowerHeight"]:array();
               
                    if (!empty($feas)) {     
                         
                        $this->removeCharacters($feas);
                        foreach ($feas as $k=>$res) { 
							
							if(!is_numeric($res['FIBRE_LENGTH'])){
								$res['FIBRE_LENGTH'] = null;
							}
							
                            $primary = '';
                            $List =''; 
                            $validate = false;
                            if($data == "Wireless" || $data == "Fiber" || $data == "Vbso" || $data == "VSAT" || $data == "BROADBAND"|| $data == "OFFNET_RF" || $data == "OFFNET_WIRED_NON_TELCO") {
                                $List = isset($res['FCF_FEASIBILITY_ID'])?$linkType[$res['FCF_FEASIBILITY_ID']]:"";
                             
                                if($data == "Wireless" && $res['WSG_OPTION'] == 'Feasible on Ethernet drop'){
									$LASTMILE= 'ETHERNET DROP SIFY BSTN';
								} else if($data == "Wireless" && ($res['WSG_OPTION'] == 'Ethernet Drop Sify BSTN' || $res['WSG_OPTION'] == 'ETHERNET DROP SIFY BSTN')){
									$LASTMILE= 'ETHERNET DROP SIFY BSTN';
								} else if($data == "Fiber" && $res['WSG_OPTION'] == 'Ethernet Drop'){
									$LASTMILE= 'Ethernet Drop Sify POP';
								} else if($data == "Fiber" && $res['WSG_OPTION'] == 'ETHERNET DROP SIFY POP'){
									$LASTMILE= 'ETHERNET DROP SIFY POP';
								} else{
									$LASTMILE=$data;
								} 
                            
                               
                                if($List !='LINK_TYPE_PRI') {
                                    $primary = isset($linkType_pri[$res['FCF_FEASIBILITY_ID']])?$linkType_pri[$res['FCF_FEASIBILITY_ID']]:"";
                                }
                                foreach($feasList as $d=>$v) {
                                    if($v== $res['FCF_FEASIBILITY_ID']) {
                                        $validate = true;
                                        unset($feasList[$d]);
                                    }
                                }
                               
                            }else if($data =="Offnet" ){
                                $List = isset($linkType[$res['FCF_FEASIBILITY_ID']][$res['BSO']])?$linkType[$res['FCF_FEASIBILITY_ID']][$res['BSO']]:"";
                                if($List !='LINK_TYPE_PRI') {
                                    $primary = isset($linkType_pri[$res['FCF_FEASIBILITY_ID']][$res['BSO']])?$linkType_pri[$res['FCF_FEASIBILITY_ID']][$res['BSO']]:"";
                                }
                                $offnetDetails = isset($feasList[$res['BSO']])?$feasList[$res['BSO']]:array();
                               
                                foreach($offnetDetails as $d=>$v) { 
                                    if($v !='' && $v== $res['FCF_FEASIBILITY_ID']) {            
                                        unset($feasList[$res['BSO']][$d]);
                                        $validate = true;                                        
                                    }
                                }
                                $LASTMILE=$data;
                            }else{$List = '';}
            
                            if(!$validate) {
                                $List = '';
                            }
                            if($List !="" )
                            {                                
                                $sel = new FUS_CPQ_FEAS_SEL();
                                $sel->PARTY_ID = $Party_id;
                                $sel->FEASIBILITY_ID = $res['FCF_FEASIBILITY_ID'];
                                $sel->ADDRESS1 = $res['FCF_ADDRESS1'];
                                $sel->ADDRESS2 = $res['FCF_ADDRESS2'];
                                $sel->ADDRESS3 = $res['FCF_ADDRESS3'];
                                $sel->CITY = $res['FCF_CITY'];
                                $sel->PIN = $res['FCF_PIN'];
                                $sel->BANDWIDTH = $res['FCF_PORT_BW'] . ' - ' . ucfirst($res['FCF_PORT_BW_TYPE']);
                                $sel->LOCAL_BANDWIDTH = $res['FCF_LOCALLOOP_BW'] . ' - ' . ucfirst($res['FCF_LOCALLOOP_BW_TYPE']);
                                $sel->PORT_BW = $res['PORT_BW'];
                                $sel->LOCAL_BW = $res['LOCAL_BW'];
                                $sel->INTERFACE = $res['FCF_INTERFACE_OUTPUT'];
                                $sel->ACTIVITY = $res['FCF_PROVISION_TYPE'];                        
                                $sel->LASTMILE = $LASTMILE;
                                if(isset($linkType_buck[$res['FCF_FEASIBILITY_ID']]) && 
                                        (($linkType_buck[$res['FCF_FEASIBILITY_ID']]!=2 && $data !="Offnet") || 
                                        (isset($linkType_buck[$res['FCF_FEASIBILITY_ID']][$res['BSO']]) && $linkType_buck[$res['FCF_FEASIBILITY_ID']][$res['BSO']] !=2 && $data =="Offnet")))
                                {
                                    if ($data === 'Wireless') {
                                        $sel->WSG_TOWER_HEIGHT = $res['FCFB_MAST_HEIGHT'];
                                        $sel->WSG_TOWER_MODEL = $res['TOWER_MODEL'];
                                        $sel->WSG_FIBRE_LENGTH = $res['FIBRE_LENGTH'];
                                        $sel->WSG_TOWER_TYPE = $res['TOWER_TYPE'];	
										
										if($data == "Wireless" && ($res['WSG_OPTION'] == 'Ethernet Drop Sify BSTN' || $res['WSG_OPTION'] == 'ETHERNET DROP SIFY BSTN')){
											$sel->LASTMILE = 'ETHERNET DROP SIFY BSTN';
										} else {
											// $sel->LASTMILE = "Wireless";
											$sel->LASTMILE = "Sify RF";
										}
										
										
										
                                    } elseif ($data === 'Fiber') {
                                        $sel->FIBRE_TOTAL_KM = $res['KM'];
                                        $sel->FIBRE_TOTAL_OPEX = $res['OPEX'] * 4;
                                        $sel->FIBRE_TOTAL_CAPEX = $res['CAPEX'];
                                        
										
										if($data == "Fiber" && $res['WSG_OPTION'] == 'ETHERNET DROP SIFY POP'){
											$sel->LASTMILE = 'ETHERNET DROP SIFY POP';
										} else {
											// $sel->LASTMILE = "Wireline";
											$sel->LASTMILE = "Fiber";
										}
										
                                    
                                    } elseif ($data == 'Vbso') {
                                        $sel->WSG_TOWER_HEIGHT = $res['FCFB_MAST_HEIGHT'];
                                        $sel->WSG_TOWER_MODEL = $res['TOWER_MODEL'];
                                       // $sel->WSG_FIBRE_LENGTH = $res['FIBRE_LENGTH'];
                                        $sel->WSG_TOWER_TYPE = $res['FCFB_MAST_TYPE'];
                                        $sel->LL_TOTAL_OTC = $res['OTC'];
                                        $sel->LL_TOTAL_ARC = $res['ARC'] ;
                                        $sel->BSO_NAME=$res['VCODE'];
                                        $sel->FEAS_OPT_LASTMAIL=$res['FEAS_LASTMILE'];
                                    } 
									else if ($data === 'VSAT') {
                                        $sel->LASTMILE = "VSAT";
                                    } 
									else if ($data === 'BROADBAND') {
                                        $sel->LASTMILE = "BROADBAND";
                                    } 
									else if ($data === 'OFFNET_RF') {
										$sel->WSG_TOWER_HEIGHT = $res['FCFB_MAST_HEIGHT'];
                                        $sel->WSG_TOWER_TYPE = $res['FCFB_MAST_TYPE'];
                                        //$sel->LASTMILE = "OFFNET RF";
										$sel->LASTMILE = "BSO Wireless";
										$sel->FEAS_OPT_LASTMAIL=$res['FEAS_LASTMILE'];
                                    }
									else if ($data === 'OFFNET_WIRED_NON_TELCO') {
                                        //$sel->LASTMILE = "OFFNET WIRED NON-TELCO";
										$sel->LASTMILE = "BSO Wireline";
										$sel->FIBRE_TOTAL_KM = $res['KM'];
                                        $sel->FIBRE_TOTAL_OPEX = $res['OTC'];
                                        $sel->FIBRE_TOTAL_CAPEX = $res['ARC'];
										$sel->FEAS_OPT_LASTMAIL=$res['FEAS_LASTMILE'];
                                    }
                                    else {
                                      
                                        $sel->LL_BSO = $res['BSO'];
                                        $sel->LL_TOTAL_OTC = $res['OTC'];
                                        $sel->LL_TOTAL_ARC = $res['ARC'] ;
                                    }
                                    $sel->FEAS_BUCKET = '1';
                                    $sel->BDM_STATUS='Y';
                                }else {
                                    if ($data === 'Wireless') {
                                        
                                        $sel->WSG_TOWER_HEIGHT = isset($Wireless_TowerHeight[$res['FCF_FEASIBILITY_ID']])?$Wireless_TowerHeight[$res['FCF_FEASIBILITY_ID']]:"1";
                                        $sel->WSG_TOWER_MODEL = '';
                                        $sel->WSG_FIBRE_LENGTH = '';
                                        $sel->WSG_TOWER_TYPE = isset($tower_type[$res['FCF_FEASIBILITY_ID']])?$tower_type[$res['FCF_FEASIBILITY_ID']]:"Pole";
										
										
										if($data == "Wireless" && ($res['WSG_OPTION'] == 'Ethernet Drop Sify BSTN' || $res['WSG_OPTION'] == 'ETHERNET DROP SIFY BSTN')){
											$sel->LASTMILE = 'ETHERNET DROP SIFY BSTN';
										} else {
											// $sel->LASTMILE = "Wireless";
											$sel->LASTMILE = "Sify RF";
										}
										
                                    } elseif ($data === 'Fiber') {
                                        
                                        $sel->FIBRE_TOTAL_KM = isset($Fiber_KM[$res['FCF_FEASIBILITY_ID']])?$Fiber_KM[$res['FCF_FEASIBILITY_ID']]:"0";
                                        $sel->FIBRE_TOTAL_OPEX = isset($Fiber_OPEX[$res['FCF_FEASIBILITY_ID']])?$Fiber_OPEX[$res['FCF_FEASIBILITY_ID']]:"0";
                                        $sel->FIBRE_TOTAL_CAPEX = isset($Fiber_CAPEX[$res['FCF_FEASIBILITY_ID']])?$Fiber_CAPEX[$res['FCF_FEASIBILITY_ID']]:"0";
                                        
                                        if($data == "Fiber" && $res['WSG_OPTION'] == 'ETHERNET DROP SIFY POP'){
											$sel->LASTMILE = 'ETHERNET DROP SIFY POP';
										} else {
											// $sel->LASTMILE = "Wireline";
											$sel->LASTMILE = "Fiber";
										}
                                    
                                    } 
									else if ($data === 'VSAT') {
                                        $sel->LASTMILE = "VSAT";
                                    }
                                    else if ($data === 'BROADBAND') {
                                        $sel->LASTMILE = "BROADBAND";
                                    }
									else if ($data === 'OFFNET_RF') {
										$sel->WSG_TOWER_HEIGHT = $res['FCFB_MAST_HEIGHT'];
                                        $sel->WSG_TOWER_TYPE = $res['FCFB_MAST_TYPE'];
                                        //$sel->LASTMILE = "OFFNET RF";
										$sel->LASTMILE = "BSO Wireless";
										$sel->FEAS_OPT_LASTMAIL=$res['FEAS_LASTMILE'];
                                    }
									else if ($data === 'OFFNET_WIRED_NON_TELCO') {
                                        //$sel->LASTMILE = "OFFNET WIRED NON-TELCO";
										$sel->LASTMILE = "BSO Wireline";
										$sel->FIBRE_TOTAL_KM = $res['KM'];
                                        $sel->FIBRE_TOTAL_OPEX = $res['OTC'];
                                        $sel->FIBRE_TOTAL_CAPEX = $res['ARC'];
										$sel->FEAS_OPT_LASTMAIL=$res['FEAS_LASTMILE'];
                                    }
                                    elseif ($data == 'Vbso') {
                                        $sel->WSG_TOWER_HEIGHT = $res['FCFB_MAST_HEIGHT'];
                                        $sel->WSG_TOWER_MODEL = $res['TOWER_MODEL'];
                                        //$sel->WSG_FIBRE_LENGTH = $res['FIBRE_LENGTH'];
                                        $sel->WSG_TOWER_TYPE = $res['FCFB_MAST_TYPE'];
                                        $sel->LL_TOTAL_OTC = $res['OTC'];
                                        $sel->LL_TOTAL_ARC = $res['ARC'] ;
                                        $sel->BSO_NAME=$res['VCODE'];
                                        $sel->FEAS_OPT_LASTMAIL=$res['FEAS_LASTMILE'];
                                    }
                                    else {
                                        
                                        $sel->LL_BSO = $res['BSO'];
                                        $sel->LL_TOTAL_OTC = isset($Offnet_OTC[$res['FCF_FEASIBILITY_ID']][$res['BSO']])?$Offnet_OTC[$res['FCF_FEASIBILITY_ID']][$res['BSO']]:"0";
                                        $sel->LL_TOTAL_ARC = isset($Offnet_ARC[$res['FCF_FEASIBILITY_ID']][$res['BSO']])?($Offnet_ARC[$res['FCF_FEASIBILITY_ID']][$res['BSO']]):"0"; 
                                    }
                                    $sel->FEAS_BUCKET = '2';
                                    $sel->BDM_STATUS='N';
                                }
								$last_mile_change = $sel->LASTMILE;
								 if(strtoupper($last_mile_change) == 'WIRELESS'){
                                    $sel->LASTMILE = 'Sify RF';
                                } 
                                                   
                                else if(strtoupper($last_mile_change) == 'WIRELINE'){
                                    $sel->LASTMILE = 'Fiber';
                                } 
                                else if(strtoupper($last_mile_change) == 'OFFNET'){
                                    $sel->LASTMILE = 'Leased Line';
                                } 
                                $sel->OPPORTUNITY_ID = $oppo_id;
								$sel->OPPORTUNITY_NO = $oppo_no;
                                $sel->PARTY_NUMBER = $party_no;
                                $sel->HASH_KEY = $hask_key;
                                $sel->BATCH_ID = $batch_id; 
                                $sel->STATUS = "Y"; 
                                $sel->MODIFIED_BY = $this->UserSession->UserLogin;
                                $sel->MODIFIED_ON = $sel->sysDate();
                                $sel->IS_VAS = 'N';
                                $sel->VAS_TYPE = 'Standard';                               

                                $sel->LINK_TYPE_PRI = '0';
                                $sel->LINK_TYPE_SEC = '0';
                                $sel->LINK_TYPE_TERR = '0';
                                if($List == "LINK_TYPE_PRI" ){$sel->LINK_TYPE_PRI = '1';}
                                else if($List == "LINK_TYPE_SEC" ){$sel->LINK_TYPE_SEC = '1';}
                                else if($List == "LINK_TYPE_TERR" ){$sel->LINK_TYPE_TERR = '1';}
                                if($primary !='') {
                                    $sel->PRI_LINK_ID = $primary;
                                    $this->updateAddressinfo($sel->PRI_LINK_ID,$sel); 
                                }  
                                $sel->CREATED_BY = $this->UserSession->UserLogin;
                                $sel->CREATED_ON = $sel->sysDate();
                                $sel->Insert();
                                $count++;
                            }
                        }                    
                    } 
                    foreach ($feasList as $m=>$d)
                    {
                        $feas_id ='';
                        $feas_bso = '';
                        if ($data !== 'Offnet') { 
                            $feas_id = $d;
                        } else {
                            $feas_bso = $m;
                            foreach($d as $l) {
                                $feas_id = $l;
                            }
                        } 
                        //echo  'feasid - '.$Data['BSO_VENDOR_CODE'][$feas_id];
                        $lastmil_con = '';
                        $vendorcode='';
                        if($data == "OFFNET_RF"){ 
                            $lastmil_con = 'BSO Wireless'; 
                            $vendorcode=" and VCODE = '".$Data['BSO_VENDOR_CODE'][$feas_id]."' "; 
                        }
                        else if($data == "OFFNET_WIRED_NON_TELCO"){ 
                            $lastmil_con = 'BSO Wireline'; 
                            $vendorcode=" and VCODE = '".$Data['BSO_VENDOR_CODE'][$feas_id]."' ";
                        }
                        else if($data == "Fiber"){ 
                            $lastmil_con = 'Wireline'; 
                        }
                        else{ 
                            $lastmil_con = $data;
                        }


                        $sql = "select * from feas_lm_v where  FCF_FEASIBILITY_ID  ='$feas_id' and upper(FEAS_LASTMILE) = upper('".$lastmil_con."') ".$vendorcode." and rownum  = '1' "; 
                        $feas = DB::ExecuteQuery($sql);  
                        if (!empty($feas)) {     
                            $this->removeCharacters($feas);
                            foreach ($feas as $k=>$res) {
                                $primary = '';
                                $List =''; 
                                $validate = false;
                                if($data == "Wireless" || $data == "Fiber" || $data == "Vbso" || $data == "VSAT" || $data == "BROADBAND" || $data == "OFFNET_RF" || $data == "OFFNET_WIRED_NON_TELCO") {
                                    $List = isset($res['FCF_FEASIBILITY_ID'])?$linkType[$res['FCF_FEASIBILITY_ID']]:"";
                                    if($List !='LINK_TYPE_PRI') {
                                        $primary = isset($linkType_pri[$res['FCF_FEASIBILITY_ID']])?$linkType_pri[$res['FCF_FEASIBILITY_ID']]:"";
                                    }
                                    foreach($feasList as $d=>$v) {
                                        if($v== $res['FCF_FEASIBILITY_ID']) {
                                            $validate = true;
                                            unset($feasList[$d]);
                                        }
                                    }
                                }else {
                                    $List = isset($linkType[$res['FCF_FEASIBILITY_ID']][$feas_bso])?$linkType[$res['FCF_FEASIBILITY_ID']][$feas_bso]:"";
                                    if($List !='LINK_TYPE_PRI') {
                                        $primary = isset($linkType_pri[$res['FCF_FEASIBILITY_ID']][$feas_bso])?$linkType_pri[$res['FCF_FEASIBILITY_ID']][$feas_bso]:"";
                                    }
                                    $offnetDetails = isset($feasList[$feas_bso])?$feasList[$feas_bso]:array();
                                    foreach($offnetDetails as $d=>$v) { 
                                        if($v !='' && $v== $res['FCF_FEASIBILITY_ID']) {            
                                            unset($feasList[$res['BSO']][$d]);
                                            $validate = true;                                        
                                        }
                                    }
                                }
                                if(!$validate){$List =''; }
                                if($List !="" ) {                                
                                    $sel = new FUS_CPQ_FEAS_SEL();
                                    $sel->PARTY_ID = $Party_id;
                                    $sel->FEASIBILITY_ID = $res['FCF_FEASIBILITY_ID'];
                                    $sel->ADDRESS1 = $res['FCF_ADDRESS1'];
                                    $sel->ADDRESS2 = $res['FCF_ADDRESS2'];
                                    $sel->ADDRESS3 = $res['FCF_ADDRESS3'];
                                    $sel->CITY = $res['FCF_CITY'];
                                    $sel->PIN = $res['FCF_PIN'];
                                    $sel->BANDWIDTH = $res['FCF_PORT_BW'] . ' - ' . ucfirst($res['FCF_PORT_BW_TYPE']);
                                    $sel->LOCAL_BANDWIDTH = $res['FCF_LOCALLOOP_BW'] . ' - ' . ucfirst($res['FCF_LOCALLOOP_BW_TYPE']);
                                    $sel->PORT_BW = $res['PORT_BW'];
                                    $sel->LOCAL_BW = $res['LOCAL_BW'];
                                    $sel->INTERFACE = $res['FCF_INTERFACE_OUTPUT'];
                                    $sel->ACTIVITY = $res['FCF_PROVISION_TYPE'];                        
                                    $sel->LASTMILE = $data;
                                    $sel->BSO_NAME = $vendorcode;								

									
                                    if(isset($linkType_buck[$res['FCF_FEASIBILITY_ID']]) && 
                                        (($linkType_buck[$res['FCF_FEASIBILITY_ID']]!=2 && $data !="Offnet") || 
                                        (isset($linkType_buck[$res['FCF_FEASIBILITY_ID']][$feas_bso]) && $linkType_buck[$res['FCF_FEASIBILITY_ID']][$feas_bso] !=2 && $data =="Offnet")))
                                    { 
                                        if ($data === 'Wireless') {
                                            $sel->WSG_TOWER_HEIGHT = $res['FCFB_MAST_HEIGHT'];
                                            $sel->WSG_TOWER_MODEL = $res['TOWER_MODEL'];
                                            $sel->WSG_FIBRE_LENGTH = $res['FIBRE_LENGTH'];
                                            $sel->WSG_TOWER_TYPE = $res['TOWER_TYPE'];
                                        } elseif ($data === 'Fiber') {
                                            $sel->FIBRE_TOTAL_KM = $res['KM'];
                                            $sel->FIBRE_TOTAL_OPEX = ($res['OPEX'] * 4);
                                            $sel->FIBRE_TOTAL_CAPEX = $res['CAPEX'];
                                            $sel->LASTMILE = "Wireline";
											
											
											
                                        }  
										else if ($data === 'VSAT') {
                                        $sel->LASTMILE = "VSAT";
                                        }
										else if ($data === 'BROADBAND') {
                                        $sel->LASTMILE = "BROADBAND";
                                        }
										else if ($data === 'OFFNET_RF') {
										$sel->WSG_TOWER_HEIGHT = $res['FCFB_MAST_HEIGHT'];
                                        $sel->WSG_TOWER_TYPE = $res['FCFB_MAST_TYPE'];
                                        //$sel->LASTMILE = "OFFNET RF";
										$sel->LASTMILE = "BSO Wireless";
										$sel->FEAS_OPT_LASTMAIL=$res['FEAS_LASTMILE'];
                                    }
									else if ($data === 'OFFNET_WIRED_NON_TELCO') {
                                        //$sel->LASTMILE = "OFFNET WIRED NON-TELCO";
										$sel->LASTMILE = "BSO Wireline";
										$sel->FIBRE_TOTAL_KM = $res['KM'];
                                        $sel->FIBRE_TOTAL_OPEX = $res['OTC'];
                                        $sel->FIBRE_TOTAL_CAPEX = $res['ARC'];
										$sel->FEAS_OPT_LASTMAIL=$res['FEAS_LASTMILE'];
                                    }
                                        elseif ($data === 'Vbso') {
                                            $sel->WSG_TOWER_HEIGHT = $res['FCFB_MAST_HEIGHT'];
                                            $sel->WSG_TOWER_MODEL = $res['TOWER_MODEL'];
                                            //$sel->WSG_FIBRE_LENGTH = $res['FIBRE_LENGTH'];
                                            $sel->WSG_TOWER_TYPE = $res['FCFB_MAST_TYPE'];
                                            $sel->LL_TOTAL_OTC = $res['OTC'];
                                            $sel->LL_TOTAL_ARC = $res['ARC'] ;
                                            $sel->BSO_NAME=$res['VCODE'];
                                            $sel->FEAS_OPT_LASTMAIL=$res['FEAS_LASTMILE'];
                                        }
                                        else {
                                            $sel->LL_BSO = $feas_bso;
                                            $sel->LL_TOTAL_OTC = $res['OTC'];
                                            $sel->LL_TOTAL_ARC = $res['ARC'] ;
                                        }
                                        $sel->FEAS_BUCKET = '1';
                                        $sel->BDM_STATUS='Y';
                                    }else {
                                        if ($data === 'Wireless') {                                            
                                            $sel->WSG_TOWER_HEIGHT = isset($Wireless_TowerHeight[$res['FCF_FEASIBILITY_ID']])?$Wireless_TowerHeight[$res['FCF_FEASIBILITY_ID']]:"1";
                                            $sel->WSG_TOWER_MODEL = '';
                                            $sel->WSG_FIBRE_LENGTH = '';
                                            $sel->WSG_TOWER_TYPE = isset($tower_type[$res['FCF_FEASIBILITY_ID']])?$tower_type[$res['FCF_FEASIBILITY_ID']]:"Pole";
                                        } elseif ($data === 'Fiber') {            
                                            $sel->FIBRE_TOTAL_KM = isset($Fiber_KM[$res['FCF_FEASIBILITY_ID']])?$Fiber_KM[$res['FCF_FEASIBILITY_ID']]:"0";
                                            $sel->FIBRE_TOTAL_OPEX = isset($Fiber_OPEX[$res['FCF_FEASIBILITY_ID']])?$Fiber_OPEX[$res['FCF_FEASIBILITY_ID']]:"0";
                                            $sel->FIBRE_TOTAL_CAPEX = isset($Fiber_CAPEX[$res['FCF_FEASIBILITY_ID']])?$Fiber_CAPEX[$res['FCF_FEASIBILITY_ID']]:"0";
											$sel->LASTMILE = "Wireline"; 
											
                                            
                                        } else if ($data === 'VSAT') {
												$sel->LASTMILE = "VSAT";
                                        }
										else if ($data === 'BROADBAND') {
												$sel->LASTMILE = "BROADBAND";
                                        }
										else if ($data === 'OFFNET_RF') {
										$sel->WSG_TOWER_HEIGHT = $res['FCFB_MAST_HEIGHT'];
                                        $sel->WSG_TOWER_TYPE = $res['FCFB_MAST_TYPE'];
                                        //$sel->LASTMILE = "OFFNET RF";
										$sel->LASTMILE = "BSO Wireless";
										$sel->FEAS_OPT_LASTMAIL=$res['FEAS_LASTMILE'];
                                    }
									else if ($data === 'OFFNET_WIRED_NON_TELCO') {
                                        //$sel->LASTMILE = "OFFNET WIRED NON-TELCO";
										$sel->LASTMILE = "BSO Wireline";
										$sel->FIBRE_TOTAL_KM = $res['KM'];
                                        $sel->FIBRE_TOTAL_OPEX = $res['OTC'];
                                        $sel->FIBRE_TOTAL_CAPEX = $res['ARC'];
										$sel->FEAS_OPT_LASTMAIL=$res['FEAS_LASTMILE'];
                                    }
                                    
									  else {                                            
                                            $sel->LL_BSO = $feas_bso;
                                            $sel->LL_TOTAL_OTC = isset($Offnet_OTC[$res['FCF_FEASIBILITY_ID']][$feas_bso])?$Offnet_OTC[$res['FCF_FEASIBILITY_ID']][$feas_bso]:"0";
                                            $sel->LL_TOTAL_ARC = isset($Offnet_ARC[$res['FCF_FEASIBILITY_ID']][$feas_bso])?$Offnet_ARC[$res['FCF_FEASIBILITY_ID']][$feas_bso]:"0"; 
                                        }
                                        $sel->FEAS_BUCKET = '2';
                                        $sel->BDM_STATUS='N';
                                    }
                                    $sel->OPPORTUNITY_ID = $oppo_id;
									$sel->OPPORTUNITY_NO = $oppo_no;
                                    $sel->PARTY_NUMBER = $party_no;
                                    $sel->HASH_KEY = $hask_key;
                                    $sel->BATCH_ID = $batch_id; 
                                    $sel->STATUS = "Y"; 
                                    $sel->MODIFIED_BY = $this->UserSession->UserLogin;
                                    $sel->MODIFIED_ON = $sel->sysDate();
                                    $sel->IS_VAS = 'N';
                                    $sel->VAS_TYPE = 'Standard';   
                                    $sel->LINK_TYPE_PRI = '0';
                                    $sel->LINK_TYPE_SEC = '0';
                                    $sel->LINK_TYPE_TERR = '0';
                                    if($List == "LINK_TYPE_PRI" ){$sel->LINK_TYPE_PRI = '1';}
                                    else if($List == "LINK_TYPE_SEC" ){$sel->LINK_TYPE_SEC = '1';}
                                    else if($List == "LINK_TYPE_TERR" ){$sel->LINK_TYPE_TERR = '1';}
                                    if($primary !='') {
                                        $sel->PRI_LINK_ID = $primary;
                                        $this->updateAddressinfo($sel->PRI_LINK_ID,$sel); 
                                    }  
                                    $sel->CREATED_BY = $this->UserSession->UserLogin;
                                    $sel->CREATED_ON = $sel->sysDate();
                                    $sel->Insert();
                                    $count++;
                                }
                            }                    
                        }
                    }
                }           
            } 
        }else
        {
            $data = "Wireless";
            $where = '';
            $in_cond = ''; 
            if ($data !== 'Offnet') {
                $in_cond = implode(',', $Data[$data]);
                //$where .= " AND upper(lastmile) = upper('$data') ";
            }    
            $sql = "SELECT par.FCP_CUST_ADDR as ADDRESS,
                    par.FCP_CITY as CITY,
                    'New-Link' as ACTIVITY,
                    case when (INITCAP(par.FCP_BANDWIDTH_TYPE)= 'Kbps' and par.FCP_BANDWIDTH_SPEED >= 1024) then SUBSTR((par.FCP_BANDWIDTH_SPEED/1024)||'.0',1,instr((par.FCP_BANDWIDTH_SPEED/1024)||'.0','.')+1)
                               when INITCAP(par.FCP_BANDWIDTH_TYPE)= 'Kbps' then '0.'||par.FCP_BANDWIDTH_SPEED
                               else par.FCP_BANDWIDTH_SPEED || '.0'
                    end as PORT_BW,           
                    --par.FCP_BANDWIDTH_SPEED as PORT_BW,
                    par.FCP_BANDWIDTH_SPEED || '-' || Initcap(par.FCP_BANDWIDTH_TYPE) as BW,
                    wsg.fcpw_mast_height TOWER_HEIGHT,
                    wsg.fcpw_mast TOWER_TYPE,
                    wsg.fcpw_fiber_details as FIBRE_LENGTH,
                    par.fcp_id as FCF_FEASIBILITY_ID,
                    par.fcp_created_on as CREATED_DATE,
                    wsg.fcpw_created_on as COMPLETED_DATE,
                    wsg.fcpw_int_remarks as REMARKS,
                    'Wireless' LASTMILE,       
                    '0' FCF_PIN
               FROM FUS_CONN_PARTNER par
               JOIN FUS_CONN_PARTNER_WSG wsg
                 ON par.FCP_ID = WSG.FCP_ID
              WHERE par.FCP_FLOW_STATUS = '10'
                and par.FCP_ACTIVE_STATUS = 'Y'
                and wsg.fcpw_fea_status = 'F'
            and par.fcp_id  IN (" . $in_cond . ") order by par.FCP_CITY asc ";
            $linkType = isset($lt[$data])?$lt[$data]:array();
            $linkType_pri = isset($lt[$data."_Pri"])?$lt[$data."_Pri"]:array();
            $feas = DB::ExecuteQuery($sql);                
            if (!empty($feas)) {    
                $this->removeCharacters($feas);
                foreach ($feas as $k=>$res) {
                    $sel = new FUS_CPQ_FEAS_SEL();
                    $sel->PARTY_ID = $Party_id;
                    $sel->FEASIBILITY_ID = $res['FCF_FEASIBILITY_ID'];
                    $sel->ADDRESS1 = $res['ADDRESS'];
                    $sel->ADDRESS2 = '-';
                    $sel->ADDRESS3 = '';
                    $sel->CITY = $res['CITY'];
                    $sel->PIN = '';
                    $sel->BANDWIDTH = $res['BW'] ;
                    $sel->LOCAL_BANDWIDTH = '0';
                    $sel->PORT_BW = $res['PORT_BW'];
                    $sel->LOCAL_BW = 0;
                    $sel->INTERFACE = '-';
                    $sel->ACTIVITY = $res['ACTIVITY'];                        
                    $sel->LASTMILE = $data;
                    if ($data === 'Wireless') {
                        $sel->WSG_TOWER_HEIGHT = $res['TOWER_HEIGHT'];
                        $sel->WSG_TOWER_MODEL = '';
                        $sel->WSG_FIBRE_LENGTH = $res['FIBRE_LENGTH'];
                        $sel->WSG_TOWER_TYPE = $res['TOWER_TYPE'];
                    } 
					
                    $sel->OPPORTUNITY_ID = $oppo_id;
					$sel->OPPORTUNITY_NO = $oppo_no;
                    $sel->PARTY_NUMBER = $party_no;
                    $sel->HASH_KEY = $hask_key;
                    $sel->BATCH_ID = $batch_id; 
                    $sel->STATUS = "Y"; 
                    $sel->MODIFIED_BY = $this->UserSession->UserLogin;
                    $sel->MODIFIED_ON = $sel->sysDate();
                    $sel->IS_VAS = 'N';
                    $sel->VAS_TYPE = 'Standard'; 
                    $primary = '';
                    if($data == "Wireless")
                    {
                        $List = isset($linkType[$sel->FEASIBILITY_ID])?$linkType[$sel->FEASIBILITY_ID]:"";
                        if($List !='LINK_TYPE_PRI')
                        {
                            $primary = isset($linkType_pri[$sel->FEASIBILITY_ID])?$linkType_pri[$sel->FEASIBILITY_ID]:"";
                        }
                    } 
                    $sel->LINK_TYPE_PRI = '0';
                    $sel->LINK_TYPE_SEC = '0';
                    $sel->LINK_TYPE_TERR = '0';
                    if($List == "LINK_TYPE_PRI" ){$sel->LINK_TYPE_PRI = '1';}
                    else if($List == "LINK_TYPE_SEC" ){$sel->LINK_TYPE_SEC = '1';}
                    else if($List == "LINK_TYPE_TERR" ){$sel->LINK_TYPE_TERR = '1';}
                    if($primary !='')
                    {
                        $sel->PRI_LINK_ID = $primary;
                        $this->updateAddressinfo($sel->PRI_LINK_ID,$sel); 
                    }  
                    $sel->CREATED_BY = $this->UserSession->UserLogin;
                    $sel->CREATED_ON = $sel->sysDate();
                    $sel->Insert();
                    $count++; 
                }                    
            } 
        }
        $batch_list = $this->GetBatchlist($hask_key); 
        $review = array();
        $review["hash_Key"] = $hask_key;
        $review["batch_id"] =  bc($oppo_id."-".$batch_id);
        $review["fresh"] = $party_no;
        $review["data"] = bc(json_encode(array("party_no"=>$party_no,"cust_name"=>$_REQUEST["cust_name"],"oppo_id"=>$oppo_id,"feas_raised_from"=>$_REQUEST["feas_raised_from"],"feas_raised_to" => $_REQUEST["feas_raised_to"])));
        $batch_list["review"] =$review;
        echo  json_encode($batch_list);
    } 
//    function BatchUpdate($all,$haseKey)
//    {  
//        $lt = (isset($all['LINK_TYPE'])) ? $all['LINK_TYPE'] : array();  
//        $Plt = (isset($all['Prim_LINK_TYPE'])) ? $all['Prim_LINK_TYPE'] : array(); 
//        $count = 0;        
//        // $FCFS_ID = $this->GetBatchDetails($all['batch_id'],$all['party_no'],$all['oppo_id']);
//        $this->RemoveOldBatch($all['batch_id'],$all['party_no'],$all['oppo_id']);
//        $Party_id = $this->GetOSCPartyID($all['party_no']);
//        foreach ($this->Lastmile as $data) { 
//            if (array_key_exists($data, $all)) { 
//                $where = '';
//                $in_cond = ''; 
//                if ($data !== 'Offnet') {
//                    $in_cond = implode(',', $all[$data]);
//                    $where .= ($data === 'Wireless') ? " AND upper(lastmile) = upper('$data') " : " AND upper(lastmile) = upper('$data')  ";
//                } else {
//                    $in_offnet = array_keys($all[$data]);
//                    if (count($in_offnet) > 0) {
//                        $where .= " AND upper(lastmile) = upper('$data') AND upper(BSO) IN ('" . implode("','", $in_offnet) . "') ";
//                    }
//                    $ii = 1;
//                    foreach ($all[$data] as $bso => $fids) {
//                        $comma = ($ii === 1) ? '' : ',';
//                        $in_cond .= $comma . implode(',', $fids);
//                        $ii++;
//                    }
//                }      
//                $sql = "select * from feas_lm_v where  FCF_FEASIBILITY_ID IN (" . $in_cond . ") $where";
//                $linkType = isset($all[$data])?$all[$data]:array();
//                $feas = DB::ExecuteQuery($sql);        
//                if (!empty($feas)) {                     
//                    foreach ($feas as $k=>$res) {
//                        $sel = new FUS_CPQ_FEAS_SEL();
//                        $sel->PARTY_ID = $Party_id;
//                        $sel->FEASIBILITY_ID = $res['FCF_FEASIBILITY_ID'];
//                        $sel->ADDRESS1 = $res['FCF_ADDRESS1'];
//                        $sel->ADDRESS2 = $res['FCF_ADDRESS2'];
//                        $sel->ADDRESS3 = $res['FCF_ADDRESS3'];
//                        $sel->CITY = $res['FCF_CITY'];
//                        $sel->PIN = $res['FCF_PIN'];
//                        $sel->BANDWIDTH = $res['FCF_PORT_BW'] . ' - ' . ucfirst($res['FCF_PORT_BW_TYPE']);
//                        $sel->LOCAL_BANDWIDTH = $res['FCF_LOCALLOOP_BW'] . ' - ' . ucfirst($res['FCF_LOCALLOOP_BW_TYPE']);
//                        $sel->PORT_BW = $res['PORT_BW'];
//                        $sel->LOCAL_BW = $res['LOCAL_BW'];
//                        $sel->INTERFACE = $res['FCF_INTERFACE_OUTPUT'];
//                        $sel->ACTIVITY = $res['FCF_PROVISION_TYPE'];                        
//                        $sel->LASTMILE = $data;
//                        if ($data === 'Wireless') {
//                            $sel->WSG_TOWER_HEIGHT = $res['FCFB_MAST_HEIGHT'];
//                            $sel->WSG_TOWER_MODEL = $res['TOWER_MODEL'];
//                            $sel->WSG_FIBRE_LENGTH = $res['FIBRE_LENGTH'];
//                            $sel->WSG_TOWER_TYPE = $res['TOWER_TYPE'];
//                        } elseif ($data === 'Fiber') {
//                            $sel->FIBRE_TOTAL_KM = $res['KM'];
//                            $sel->FIBRE_TOTAL_OPEX = $res['OPEX'];
//                            $sel->FIBRE_TOTAL_CAPEX = $res['CAPEX'];
//                            $sel->LASTMILE = "Wireline";
//                        } else {
//                            $sel->LL_BSO = $res['BSO'];
//                            $sel->LL_TOTAL_OTC = $res['OTC'];
//                            $sel->LL_TOTAL_ARC = $res['ARC'];
//                        }
//                        $sel->OPPORTUNITY_ID = $all['oppo_id'];
//                        $sel->PARTY_NUMBER = $all['party_no'];
//                        $sel->HASH_KEY = $haseKey;
//                        $sel->BATCH_ID = $all['batch_id']; 
//                        $sel->STATUS = "Y"; 
//                        $sel->MODIFIED_BY = $this->UserSession->UserLogin;
//                        $sel->MODIFIED_ON = $sel->sysDate();
//                        $sel->IS_VAS = 'N';
//                        $sel->VAS_TYPE = 'Standard';
//                        // Selected Link type
//                        if($data == "Wireless" || $data == "Fiber")
//                        {
//                            $List = isset($linkType[$sel->FEASIBILITY_ID][0])?$linkType[$sel->FEASIBILITY_ID][0]:"";
//                        }else
//                        {
//                            $List = isset($linkType[$sel->FEASIBILITY_ID][$sel->LL_BSO][0])?$linkType[$sel->FEASIBILITY_ID][$sel->LL_BSO][0]:"";
//                        }
//                        $sel->LINK_TYPE_PRI = '0';
//                        $sel->LINK_TYPE_SEC = '0';
//                        $sel->LINK_TYPE_TERR = '0';
//                       
//                        if ($data !== 'Offnet' && isset($lt[$data][$res['FCF_FEASIBILITY_ID']])) { 
//                            foreach ($lt[$data][$res['FCF_FEASIBILITY_ID']] as $types) { 
//                                $sel->$types = 1;
//                            }
//                            if(isset($Plt[$data][$res['FCF_FEASIBILITY_ID']]))
//                            {
//                                foreach ($Plt[$data][$res['FCF_FEASIBILITY_ID']] as $types) { 
//                                    $sel->PRI_LINK_ID = $types;
//                                }
//                            }
//                            
//                        } 
//                        if ($data === 'Offnet' && isset($lt[$data][$res['FCF_FEASIBILITY_ID']])) {
//                            foreach ($lt[$data][$res['FCF_FEASIBILITY_ID']] as $bso => $types) {
//                                if (isset($types[0])) {
//                                    $offnet_let = $types[0];
//                                    $sel->$offnet_let = 1;
//                                }
//                            }
//                            if(isset($Plt[$data][$res['FCF_FEASIBILITY_ID']]))
//                            {
//                                foreach ($Plt[$data][$res['FCF_FEASIBILITY_ID']] as $bso => $types) {
//                                    if (isset($types[0])) {
//                                        $sel->PRI_LINK_ID = $types[0]; 
//                                        
//                                    }
//                                }
//                            }
//                        }
//                        $this->updateAddressinfo($sel->PRI_LINK_ID,$sel);
////                        if(isset($FCFS_ID[$count]) && $FCFS_ID[$count] !="")
////                        {  
////                            $sel->FCFS_ID = $FCFS_ID[$count];
////                            $sel->Update();
////                            unset($FCFS_ID[$count]);
////                        }else
////                        { 
//                            $sel->CREATED_BY = $this->UserSession->UserLogin;
//                            $sel->CREATED_ON = $sel->sysDate();
//                            $sel->Insert();
////                        }   
//                        $count++; 
//                    }
//                    
//                }  
//            }           
//        }
////        foreach($FCFS_ID as $kid)
////        {   
////            $sel->Delete($kid);
////        }
//        //exit;
//    }
    function updateAddressinfo($linkid,$sel)
    {
        if($linkid !="")
        {
            $datas = $this->SFALinkAddress($linkid); 
            //$sel->FEASIBILITY_ID = $data[0];
            $sel->PRI_LINK_ID = $linkid;
            $sel->SHIP_TO_ID = isset($datas[0]["SHIP_TO_ID"])?  $datas[0]["SHIP_TO_ID"]:"";
            $sel->BILL_TO_ID = isset($datas[0]["BILL_TO_ID"])?$datas[0]["BILL_TO_ID"]:"";
            $sel->PARTY_ID = isset($datas[0]["PARTY_ID"])?$datas[0]["PARTY_ID"]:"";
            $sel->ADDRESS1 = isset($datas[0]["SHIP_ADDRESS1"])?$datas[0]["SHIP_ADDRESS1"]:"";
            $sel->ADDRESS2 = isset($datas[0]["SHIP_ADDRESS2"])?$datas[0]["SHIP_ADDRESS2"]:"";
            $sel->ADDRESS3 = isset($datas[0]["SHIP_ADDRESS3"])?$datas[0]["SHIP_ADDRESS3"]:"";
            $sel->CITY = isset($datas[0]["SHIP_CITY"])?$datas[0]["SHIP_CITY"]:"";
            $sel->PIN = isset($datas[0]["SHIP_POSTAL_CODE"])?$this->allowInteger($datas[0]["SHIP_POSTAL_CODE"]):"";
            $sel->BILL_ADDR1 = isset($datas[0]["BILL_ADDRESS1"])?$datas[0]["BILL_ADDRESS1"]:"";
            $sel->BILL_ADDR2 = isset($datas[0]["BILL_ADDRESS2"])?$datas[0]["BILL_ADDRESS2"]:"";
            $sel->BILL_ADDR3 = isset($datas[0]["BILL_ADDRESS3"])?$datas[0]["BILL_ADDRESS3"]:"";
            $sel->BILL_CITY = isset($datas[0]["BILL_CITY"])?$datas[0]["BILL_CITY"]:"";
            $sel->BILL_PIN = isset($datas[0]["BILL_POSTAL_CODE"])?$this->allowInteger($datas[0]["BILL_POSTAL_CODE"]):"";
            $sel->BILL_SITE_CODE = isset($datas[0]["BILL_LOCATION"])?$datas[0]["BILL_LOCATION"]:"";
            $sel->SITECODE = isset($datas[0]["SHIP_LOCATION"])?$datas[0]["SHIP_LOCATION"]:""; 
        }
    } 
    function RemoveOldBatch($batch_Id,$Party_number,$oppo_id)
    {
        DB::ExecuteNonQuery("delete from fus_cpq_feas_sel where BATCH_ID ='".$batch_Id."' and PARTY_NUMBER = '".$Party_number."' and OPPORTUNITY_ID = '".$oppo_id."'");
//         
    }
    function GetPartyNo($hash_key)
    {
        $Batch_List = DB::ExecuteQuery("SELECT distinct focm.party_number , focm.party_name  FROM fus_cpq_feas_sel fcfs 
join fus_osc_cust_master focm on focm.party_number = fcfs.party_number
                          WHERE fcfs.hash_key ='$hash_key' ");
        return isset($Batch_List[0])?$Batch_List[0]:array("PARTY_NUMBER"=>'',"PARTY_NUMBER"=>"");
    }
    function GetBatchlist($hash_key ="",$return=false)
    {
        if($hash_key !="")
        {
            $result = array();
            $list = array();
            foreach ($this->Lastmile as $data)
            {
                $result[$data] = array();
                $where ='';
                if ($data !== 'Offnet') { 
                    if($data == "Vbso"){
                        //$LASTMILE="BSO Wireless";
                        $where .= ($data === 'Vbso') ? " AND upper(fcfs.lastmile) = upper('$data') and upper(fcfs.lastmile) = upper('$data') " : " AND  upper(fcfs.lastmile) = upper('$data') ";
        
                    } 
					else if($data == "VSAT"){
                        //$LASTMILE="VSAT";
                        $where .= ($data === 'VSAT') ? " AND upper(fcfs.lastmile) = upper('$data') and upper(fcfs.lastmile) = upper('$data') " : " AND  upper(fcfs.lastmile) = upper('$data') ";
        
                    }
					else if($data == "BROADBAND"){
                        //$LASTMILE="VSAT";
                        $where .= ($data === 'BROADBAND') ? " AND upper(fcfs.lastmile) = upper('$data') and upper(fcfs.lastmile) = upper('$data') " : " AND  upper(fcfs.lastmile) = upper('$data') ";
        
                    }
					else if($data == "OFFNET_RF"){
                        //$LASTMILE="VSAT";
                        //$where .= "AND upper(fcfs.lastmile) = upper('OFFNET RF')";
						$where .= "AND upper(fcfs.lastmile) = upper('BSO Wireless')";
        
                    }
					else if($data == "OFFNET_WIRED_NON_TELCO"){
                        //$LASTMILE="VSAT";
                        //$where .= "AND upper(fcfs.lastmile) = upper('OFFNET WIRED NON-TELCO')";
						$where .= "AND upper(fcfs.lastmile) = upper('BSO Wireline')";
        
                    }
                    else {
                        //$where .= ($data === 'Wireless') ? " AND upper(fcfs.lastmile) = upper('$data') and upper(fcfs.lastmile) = upper('Wireless') OR upper(fcfs.lastmile) = upper('Ethernet Drop Sify BSTN') " : " AND  upper(fcfs.lastmile) = upper('Wireline') ";
						
						//if($data === 'Wireless'){
						if($data === 'Sify RF' || $data ==='ETHERNET DROP SIFY BSTN'|| $data ==='Wireless'){
							
							//$where .= " AND upper(fcfs.lastmile) = upper('$data') and upper(fcfs.lastmile) = upper('Wireless') OR upper(fcfs.lastmile) = upper('Ethernet Drop Sify BSTN') ";
							
							
							$where .= " AND (upper(fcfs.lastmile) = upper('$data') OR upper(fcfs.lastmile) = upper('Ethernet Drop Sify BSTN')) ";
						} 
						else if($data === 'Fiber'){
							//$where .= " AND (upper(fcfs.lastmile) = upper('Wireline') OR upper(fcfs.lastmile) = upper('ETHERNET DROP SIFY POP')) ";
							 
							$where .= " AND (upper(fcfs.lastmile) = upper('Fiber') OR upper(fcfs.lastmile) = upper('ETHERNET DROP SIFY POP')) ";
						}
					/*	else if($data === 'Fiber'){
							//$where .= " AND upper(fcfs.lastmile) = upper('$data') and upper(fcfs.lastmile) = upper('Fiber') OR upper(fcfs.lastmile) = upper('Ethernet Drop Sify POP') ";
							//Wireline
							$where .= " AND (upper(fcfs.lastmile) = upper('Wireline') OR upper(fcfs.lastmile) = upper('Ethernet Drop Sify POP')) ";
							
						} 
                        */
                         else {
                    $where .= ($data === 'Wireless' || $data === 'Sify RF') ? " and upper(fcfs.lastmile) = upper('Sify RF') " : " AND  upper(fcfs.lastmile) = upper('Fiber') ";
						}

                    }
                }              
                else {                     
                    $where .= " AND upper(fcfs.lastmile) = upper(fcfs.LASTMILE) AND upper(fcfs.LL_BSO) = upper(fcfs.LL_BSO) ";
                     
                }    
                 $Batch_List = "SELECT  distinct fcfs.feasibility_id, fcfs.*
                           FROM fus_cpq_feas_sel fcfs 
                          WHERE fcfs.hash_key ='$hash_key' $where order by fcfs.lastmile desc";
            
                $result[$data] =  DB::ExecuteQuery($Batch_List);
                if($return)
                {
                    foreach($result[$data] as $d)
                    {
                        $list[$d["FCFS_ID"]] = $d;
                    }
                }
            } 
            if($return)
                return (object) $list;
            else
                return $result;
        }else
        { 
            return array();
        }
    }
    function CheckStatus($hashkey='',$party_number)
    {
        if($hashkey !="" && $party_number !="")
        {
            $Status = DB::ExecuteQuery("select count(1) as TOTAL from fus_cpq_feas_sel ds where ds.party_number = '$hashkey' and ds.hash_key ='$party_number'");
            return (isset($Status["TOTAL"][0]) &&$Status["TOTAL"][0] !=0)? false:true;
        }else{
            return false;
        }
    }
    function GetBatchDetails($batch_Id,$Party_number,$oppo_id)
    {
        $data_fcfs = $this->FCFS->SelectRows("FCFS_ID","BATCH_ID ='".$batch_Id."' and PARTY_NUMBER = '".$Party_number."' and OPPORTUNITY_ID = '".$oppo_id."'");
        $FCFS_ID = array();
        foreach($data_fcfs as $d)
        {
           $FCFS_ID[] = $d["FCFS_ID"];
        }
        return $FCFS_ID;
    }
    function BatchListCreation($FCFB_ID, $hash_key,$lastmile)
    {
        $JoinTable = "";
        if($lastmile == "Wireless") 
        {
            $JoinTable ="and nvl(bt.wsg_tower_type,0) = nvl((case when sel.wsg_tower_type in ('Wall', 'Tripod', 'Pole') then 'PWT' else sel.wsg_tower_type end),0)
            and nvl(bt.wsg_tower_height,0) = nvl((case when sel.wsg_tower_type in ('Wall', 'Tripod', 'Pole') then '5' else sel.wsg_tower_height end),0) ";
        }
		else if($lastmile == "Ethernet Drop Sify BSTN") 
        { 
            $JoinTable ="";
        }else if($lastmile =="Offnet")
        {
            $JoinTable = "and nvl(sel.ll_bso,0) = nvl(bt.ll_bso,0)
            and nvl(sel.ll_total_otc,0) = nvl(bt.ll_total_otc,0)
            and nvl(sel.ll_total_arc,0) = nvl(bt.ll_total_arc,0)"; 
        }
        else if($lastmile =="Vbso")
        {
            $JoinTable = "and nvl(sel.ll_bso,0) = nvl(bt.ll_bso,0)
            --and nvl(sel.ll_total_otc,0) = nvl(bt.ll_total_otc,0)
            --and nvl(sel.ll_total_arc,0) = nvl(bt.ll_total_arc,0)"; 
        }else if($lastmile =="Wireline")
        {
            $JoinTable ="and nvl(sel.fibre_total_km,0) = nvl(bt.fibre_total_km,0)
            and nvl(sel.fibre_total_opex,0) = nvl(bt.fibre_total_opex,0)
            and nvl(sel.fibre_total_capex,0) = nvl(bt.fibre_total_capex,0)";
        }
        $cat = DB::ExecuteQuery("select sel.fcfs_id, bt.fcfb_id,   bt.batch_id, bt.ref_id from fus_cpq_feas_sel sel 
            join fus_cpq_feas_batch bt  on sel.hash_key = bt.hash_key
            and sel.bandwidth = bt.bandwidth
            and sel.lastmile = bt.lastmile 
            and sel.opportunity_id || '-' || sel.batch_id = bt.batch_id
            $JoinTable    
            and bt.link_type = case
                  when sel.link_type_pri = 1 then
                   'Primary'
                  when sel.link_type_sec = 1 then
                   'Secondary'
                  else
                   'Tertiary'
                end
            where bt.fcfb_id ='$FCFB_ID' and bt.hash_key ='$hash_key' ORDER BY FCFS_ID ASC");  
        foreach ($cat as $data) {     
            $this->FCFBL->BATCH_ID = $data["BATCH_ID"];
            $this->FCFBL->FCFB_ID = $data["FCFB_ID"];
            $this->FCFBL->FCFS_ID = $data["FCFS_ID"];
            $this->FCFBL->REF_ID = $data["REF_ID"];
            $this->FCFBL->FCFBL_IS_PARENT_ID = $data["FCFB_ID"]; 
            $this->FCFBL->FCFBL_STATUS = 'Y';
            $this->FCFBL->FCFBL_CREATED_ON = $this->FCFBL->sysDate();
            $this->FCFBL->FCFBL_MODIFIED_ON = $this->FCFBL->sysDate();
            $this->FCFBL->FCFBL_CREATED_BY = $this->UserSession->UserLogin;
            $this->FCFBL->FCFBL_MODIFIED_BY = $this->UserSession->UserLogin;
            $this->FCFBL->FCFP_ID = '';
            $this->FCFBL->FCFB_STATUS  = 'N';
            $this->FCFBL->FCFB_POINT_A  = 'N';
            $this->FCFBL->Insert(); 
        }
    }
//    function GroupMapping($btch_id,$hash_key)
//    {
//        $cat = DB::ExecuteQuery("SELECT * FROM FUS_CPQ_FEAS_BATCH WHERE BATCH_ID = '$btch_id' and hash_key='$hash_key' ORDER BY FCFB_ID ASC"); 
//        $lt = array('Primary' => 'Primary', 'Secondary' => 'Secondary', 'Tertiary' => 'Tertiary');
//        $lt_ary = array('LINK_TYPE_PRI' => 'Primary', 'LINK_TYPE_SEC' => 'Secondary', 'LINK_TYPE_TERR' => 'Tertiary');
//        $lt_label = array('LINK_TYPE_PRI' => 'Primary', 'LINK_TYPE_SEC' => 'Secondary', 'LINK_TYPE_TERR' => 'Tertiary');
//        foreach ($cat as $data) {             
//            $where = '';
//            $lt_flip = array_flip($lt_ary);
//            $lt_field = $lt_flip[$data['LINK_TYPE']];
//            if ($data['LASTMILE'] === 'Wireless') {
//                $Tstatus = " FCFS.WSG_TOWER_TYPE = '".$data['WSG_TOWER_TYPE']."' ";
//                $THeight = " AND (FCFS.WSG_TOWER_HEIGHT = '" . $data['WSG_TOWER_HEIGHT'] . "' OR FCFS.WSG_TOWER_HEIGHT IS NULL ) ";
//                if($data['WSG_TOWER_TYPE'] != 'Tower')
//                {
//                    $Tstatus = " FCFS.WSG_TOWER_TYPE in ('Pole','Wall','Tripod') ";
//                    $THeight = '';
//                }
//                $where .= "FCFS.BANDWIDTH = '" . $data['BANDWIDTH'] . "'
//                                $THeight
//                                AND ($Tstatus OR FCFS.WSG_TOWER_TYPE IS NULL )
//                                AND FCFS." . $lt_field . " = '1' "
//                        . " AND FCFS.LASTMILE = '" . $data['LASTMILE'] . "' AND FCFS.HASH_KEY = '$hash_key'";
//            } elseif ($data['LASTMILE'] === 'Wireline') {
//                $where .= "FCFS.BANDWIDTH = '" . $data['BANDWIDTH'] . "'
//                                AND (FCFS.FIBRE_TOTAL_KM = '" . $data['FIBRE_TOTAL_KM'] . "' OR FCFS.FIBRE_TOTAL_KM IS NULL )
//                                AND (FCFS.FIBRE_TOTAL_OPEX = '" . $data['FIBRE_TOTAL_OPEX'] . "' OR FCFS.FIBRE_TOTAL_OPEX IS NULL )
//                                AND (FCFS.FIBRE_TOTAL_CAPEX = '" . $data['FIBRE_TOTAL_CAPEX'] . "' OR FCFS.FIBRE_TOTAL_CAPEX IS NULL )
//                                AND FCFS." . $lt_field . " = '1'"
//                        . " AND FCFS.LASTMILE = '" . $data['LASTMILE'] . "' AND FCFS.HASH_KEY = '$hash_key'";
//            } else {
//                echo $where .= "FCFS.BANDWIDTH = '" . $data['BANDWIDTH'] . "'
//                                AND (FCFS.LL_BSO = '" . $data['LL_BSO'] . "' OR FCFS.LL_BSO IS NULL )
//                                AND (FCFS.LL_TOTAL_OTC = '" . $data['LL_TOTAL_OTC'] . "' OR FCFS.LL_TOTAL_OTC IS NULL )
//                                AND (FCFS.LL_TOTAL_ARC = '" . $data['LL_TOTAL_ARC'] . "' OR FCFS.LL_TOTAL_ARC IS NULL )
//                                AND FCFS." . $lt_field . " = '1'"
//                        . " AND FCFS.LASTMILE = '" . $data['LASTMILE'] . "' AND FCFS.HASH_KEY = '$hash_key'";
//            }
//            $nr_sql = " SELECT FCFS_ID FROM FUS_CPQ_FEAS_SEL FCFS WHERE $where"; 
//            $nr_data = DB::ExecuteQuery($nr_sql); 
//            //exit();
//            foreach($nr_data as $ndata)
//            {
//                $this->FCFBL->BATCH_ID = $btch_id;
//                $this->FCFBL->FCFB_ID = $data["FCFB_ID"];
//                $this->FCFBL->FCFS_ID = $ndata["FCFS_ID"];
//                $this->FCFBL->REF_ID = $data["REF_ID"];
//                $this->FCFBL->FCFBL_IS_PARENT_ID = $data["FCFB_ID"]; 
//                $this->FCFBL->FCFBL_STATUS = 'Y';
//                $this->FCFBL->FCFBL_CREATED_ON = $this->FCFBL->sysDate();
//                $this->FCFBL->FCFBL_MODIFIED_ON = $this->FCFBL->sysDate();
//                $this->FCFBL->FCFBL_CREATED_BY = $this->UserSession->UserLogin;
//                $this->FCFBL->FCFBL_MODIFIED_BY = $this->UserSession->UserLogin;
//                $this->FCFBL->FCFP_ID = '';
//                $this->FCFBL->FCFB_STATUS  = 'N';
//                $this->FCFBL->FCFB_POINT_A  = 'N';
//                $this->FCFBL->Insert();
//            }
//        }
//    }
    function GetOSCPartyID($party_number='')
    {
        $Party_id = DB::ExecuteQuery("select party_id from fus_osc_cust_master where party_number = '$party_number'");
        return isset($Party_id[0]["PARTY_ID"])?$Party_id[0]["PARTY_ID"]:"";
    }
    function vasGroup($btch_id,$hash_key,$vasType)
    {   
        $cat = DB::ExecuteQuery("SELECT * FROM FUS_CPQ_FEAS_BATCH WHERE BATCH_ID = '$btch_id' and hash_key='$hash_key' and product_type ='$vasType' ORDER BY FCFB_ID ASC"); 
            
        foreach ($cat as $data) {      
            $nr_sql = " SELECT FCFS_ID FROM FUS_CPQ_FEAS_SEL FCFS WHERE FCFS.HASH_KEY = '$hash_key' and vas_type ='$vasType'"; 
            $nr_data = DB::ExecuteQuery($nr_sql); 
            foreach($nr_data as $ndata)
            {
                $this->FCFBL->BATCH_ID = $btch_id;
                $this->FCFBL->FCFB_ID = $data["FCFB_ID"];
                $this->FCFBL->FCFS_ID = $ndata["FCFS_ID"];
                $this->FCFBL->REF_ID = $data["REF_ID"];
                $this->FCFBL->FCFBL_IS_PARENT_ID = $data["FCFB_ID"]; 
                $this->FCFBL->FCFBL_STATUS = 'Y';
                $this->FCFBL->FCFBL_CREATED_ON = $this->FCFBL->sysDate();
                $this->FCFBL->FCFBL_MODIFIED_ON = $this->FCFBL->sysDate();
                $this->FCFBL->FCFBL_CREATED_BY = $this->UserSession->UserLogin;
                $this->FCFBL->FCFBL_MODIFIED_BY = $this->UserSession->UserLogin;
                $this->FCFBL->FCFP_ID = '';
                $this->FCFBL->FCFB_STATUS  = 'N';
                $this->FCFBL->FCFB_POINT_A  = 'N';
                $this->FCFBL->Insert();
            }
        } 
    }
    function RemoveBatch()
    {
        $batchList = isset($_POST["base_id"])?$_POST["base_id"]:array();
        $batch = array();
        foreach($batchList as $List)
        { 
            
            $query = 'begin sify_cpq_groups(:groupprocess,
                                :batchlistid,
                                :flag,
                                :loginuser,
                                :out_err_code,
                                :out_err_msg); end;';
            $this->SP($query);
            $this->SP_Bind_Name("groupprocess","Remove");
            $this->SP_Bind_Name("batchlistid",base64_decode($List),100);
            $this->SP_Bind_Name("flag","N");
            $this->SP_Bind_Name("loginuser",$this->UserSession->UserLogin,100);
            $OutPut=$OutputMsg='';
            $this->SP_Bind_Name("out_err_code",$OutPut);
            $this->SP_Bind_Name("out_err_msg",$OutputMsg,100);
            if(oci_execute($this->SPL))
            {

            }
        }
//        foreach($batchList as $List)
//        { 
//            $data["FCFBL_STATUS"] = "N";
//            $data["FCFBL_MODIFIED_ON"] = $this->FCFBL->sysDate();;
//            $data["FCFBL_MODIFIED_BY"] = $this->UserSession->UserLogin;
//            $this->FCFBL->UpdateRecord($data,$data,"FCFBL_id='".base64_decode($List)."'");
//        }
    }
    function CreateNewGroup()
    {
        $batchList = isset($_POST["base_id"])?$_POST["base_id"]:array();
        $batch = array();
        foreach ($batchList as $L)
        {
            $batch[] = base64_decode($L);
        } 
        $Result = DB::ExecuteQuery("select FCFB_ID,fcfbl_id from FUS_CPQ_FEAS_BATCH_LIST where fcfbl_id in (".implode(",",$batch).")");
        $GroupList = array();
        foreach ($Result as $L1)
        {
            $GroupList[$L1["FCFB_ID"]][] = $L1["FCFBL_ID"];
        }
        foreach($GroupList as $Key=>$L2)
        {
            $Sel = new FUS_CPQ_FEAS_BATCH($Key);
            $Sel->FCFB_ID = '';
            $Sel->CNT = count($L2);
            $insert_id = $Sel->Insert(); 
            if ($insert_id != '') {
                $ref_id = 'S-' . $insert_id;
                DB::ExecuteNonQuery("UPDATE FUS_CPQ_FEAS_BATCH SET REF_ID='$ref_id' WHERE FCFB_ID= '$insert_id' ");            
                foreach ($L2 as $SS)
                { 
                    $data["FCFB_ID"] = $insert_id;
                    $data["REF_ID"] = $ref_id;
                    $data["FCFBL_STATUS"] = "Y";
                    $data["FCFP_ID"] = '';
                    $data["FCFB_STATUS"] = 'N';
                    $data["FCFB_POINT_A"] = 'N';
                    $data["FCFBL_MODIFIED_ON"] = $this->FCFBL->sysDate();;
                    $data["FCFBL_MODIFIED_BY"] = $this->UserSession->UserLogin;
                    $data["FCFBL_IS_PARENT_ID"] = $Key;
                    $this->FCFBL->UpdateRecord($data,$data,"FCFBL_id='".$SS."'");
                }
            }
            $this->UpdateCount($Key);
        } 
    }
    function UpdateCount($batchId)
    { 
        $query = "update FUS_CPQ_FEAS_BATCH set cnt = (select count(fcfb_id) from FUS_CPQ_FEAS_BATCH_LIST where fcfb_id = '$batchId' and FCFBL_STATUS = 'Y') where fcfb_id = '$batchId'";
        DB::ExecuteQuery($query);
    }
    
    function SP($Sql='')
    {
        if(trim($Sql)!="")
        {
            $this->DB = DB::OpenConnection();
            $this->SPL = oci_parse($this->DB,$Sql);
        }
    }
    function SP_Bind_Name($param,$val,$length=30)
    {
        oci_bind_by_name($this->SPL,':'.$param,trim($val),$length);
    }
    function SPExecute()
    {
        
    }
    function ParentRegroup()
    { 
        $batchList = isset($_POST["base_id"])?$_POST["base_id"]:array();
        $batch = array();
        foreach ($batchList as $L)
        {
            $batch[] = base64_decode($L);
        } 
        $Result = DB::ExecuteQuery("select FCFBL_IS_PARENT_ID,fcfbl_id from FUS_CPQ_FEAS_BATCH_LIST where fcfbl_id in (".implode(",",$batch).")");
        $GroupList = array();
        foreach ($Result as $L1)
        {
            $Records = DB::ExecuteQuery("select distinct FCFB_ID, REF_ID,FCFBL_IS_PARENT_ID from FUS_CPQ_FEAS_BATCH_LIST where FCFB_ID ='".$L1["FCFBL_IS_PARENT_ID"]."'");
            foreach($Records as $rec)
            {
                $data["FCFB_ID"] = $L1["FCFBL_IS_PARENT_ID"];
                $data["REF_ID"] = $rec["REF_ID"];
                $data["FCFBL_STATUS"] = "Y";
                $data["FCFP_ID"] = '';
                $data["FCFB_STATUS"] = 'N';
                $data["FCFB_POINT_A"] = 'N';
                $data["FCFBL_MODIFIED_ON"] = $this->FCFBL->sysDate();;
                $data["FCFBL_MODIFIED_BY"] = $this->UserSession->UserLogin;
                $data["FCFBL_IS_PARENT_ID"] = $rec["FCFBL_IS_PARENT_ID"];;
                $this->FCFBL->UpdateRecord($data,$data,"FCFBL_id='".$L1["FCFBL_ID"]."'");
            }
            $this->UpdateCount($L1["FCFBL_IS_PARENT_ID"]);
        } 
    }
    function PointToPoint()
    {
        $batchList = isset($_POST["base_id"])?$_POST["base_id"]:array();        
        $Details = DB::ExecuteQuery("select fus_cpq_feas_p2p_seq.nextval as CURRENTVAL from dual");
        $P2PNo = isset($Details[0]["CURRENTVAL"])?($Details[0]["CURRENTVAL"]):"1";
        $fcfp = new FUS_CPQ_FEAS_P2P();
        $fcfp->FCFP_BATCH = "P2P-".$P2PNo;
        $fcfp->FCFP_CREATED_BY = $this->UserSession->UserLogin;
        $fcfp->FCFP_CREATED_TON = $fcfp->sysDate();
        $fcfp->FCFP_UPDATED_BY = $this->UserSession->UserLogin;
        $fcfp->FCFP_UPDATED_ON = $fcfp->sysDate();
        $fcfp->FCFP_STATUS = 'Y';
        $ref = $fcfp->Insert();
        $P2P = isset($_POST["P2POption"])?$_POST["P2POption"]:'';   
        if($ref !="")
        {
            foreach ($batchList as $L)
            { 
                $batch = base64_decode($L);
                $batch_list["FCFP_ID"] = $ref;
                $batch_list["FCFB_STATUS"] = 'Y';
                $batch_list["FCFB_POINT_A"] = 'N';
                if($L == $P2P)
                {
                    $batch_list["FCFB_POINT_A"] = 'Y';
                }
                $this->FCFBL->UpdateRecord($batch_list,$batch_list,"FCFBL_id='".$batch."'");
            }
        }
    }
    function GetPoint2Point($ID = "")
    {
        if($ID !="")
        {
            $fcfp = new FUS_CPQ_FEAS_P2P($ID);
            return $fcfp->FCFP_BATCH;
        }else
        {
            return '';
        }
    }
    function GetpendingGroupList()
    {
        $data = DB::ExecuteQuery("select  batch_id, FCRC.FCRC_CUST_ID PARTY_NUMBER,
       FCRC.FCRC_CUST_NAME,fcfb.* from fus_cpq_feas_batch fcfb 
join FUS_CONN_REQ_CUST FCRC
on fcrc.fcrc_cust_id = fcfb.party_number");
        return (object) $data;
    }
    function convertToBytes($from){
        $number=  trim(intval($from));
        switch(strtoupper(substr($from,-4))){
            case "KBPS":
                return $number*1024;
            case "MBPS":
                return $number*pow(1024,2);
            case "GBPS":
                return $number*pow(1024,3);
            case "TBPS":
                return $number*pow(1024,4);
            case "PBPS":
                return $number*pow(1024,5);
            default:
                return $from;
        }
    }
    function UserMappingList()
    {
        $data = DB::ExecuteQuery("SELECT FCMU.FCUM_ID AS MAPPING_ID,FCMU.FCUM_TYPE_ID, fcur.fcur_role as user_type,FCMU.FCUM_USER_ID USER_ID, FCMU.FCUM_UPDATED_ON AS UPDATED_ON, FCMU.FCUM_UPDATED_BY AS UPDATED_BY FROM FUS_CPQ_USER_MAPPING FCMU,FUS_CPQ_USER_ROLE FCUR WHERE 
FCMU.FCUM_TYPE_ID = FCUR.FCUR_ID AND FCUM_ACTIVE_STATUS = 'Y' AND FCUR_STATUS = 'Y'");
        return json_encode($data);
    }
    function  UserType()
    {
        $UserTypes = array(array("Type_id"=>"1","Type"=>"Admin"),array("Type_id"=>"2","Type"=>"BDM / Product Manager / SSG"),array("Type_id"=>"3","Type"=>"Account Manager"));
        return json_encode($UserTypes);
    }
    function VatType()
    {

		$Vat = array("GlobalSiteConnect","GlobalCloudConnect","SecureSiteConnect","SecureRoamConnect","MCPE","WAN-Broadband","WAN-VSAT","WAN-4GLTE","SDWAN","MNOC","DDOSS","EM-AAKASH","EDGECONNECT","OTHER-ISP","NCS-TechnicalSupport"); 
        //$Vat = array("PNMR","PNMM","GlobalSiteConnect","GlobalCloudConnect","SecureSiteConnect","SecureRoamConnect","MCPE","WLAN","SecureRemoteConnect","WAN-Broadband","WAN-VSAT","WAN-4GLTE","SDWAN","MNOC","DDOSS","EM-AAKASH","EDGECONNECT");
        //$Vat = array("PNMR","PNMM","GLOBALSITECONNECT","GLOBALCLOUDCONNECT","SECURESITECONNECT","SECUREROAMCONNECT","MCPE");      
        return $Vat;
    }
    function CPQCustomerMaster($CustomerName="")
    {
		/*
        $where = '';
        if(!isset($this->UserSession->CPQUserType) || ($this->UserSession->CPQUserType == '2'))
        {
            $where = " and upper(sales_user) = upper('".$this->UserSession->UserLogin."') ";
        }*/
		
		if($this->UserSession->copsTeam == true)
        {
			$where = ''; 
            
        } else {
			$where = " and upper(sales_user) = upper('".$this->UserSession->UserLogin."') "; 
		}  
		
        $sql= "select distinct PARTY_NUMBER as PARTY_NUMBER, is_partner, party_name as LABEL  from fus_osc_cust_master where party_id is not null and status = 'Y' and upper(party_name) like '".strtoupper($CustomerName)."%' $where order by LABEL asc";
        $data = DB::ExecuteQuery($sql);
        return json_encode($data); 
    }
    function CPQGetOppertunity($party_number='')
    {
        //$where = '';
        /*if(!isset($this->UserSession->CPQUserType) || ($this->UserSession->CPQUserType == '2'))
        {
            $where = " and upper(sales_user) = upper('".$this->UserSession->UserLogin."') ";
        }*/
		if($this->UserSession->copsTeam == true)
        {
			$where = ''; 
            
        } else {
			$where = " and upper(sales_user) = upper('".$this->UserSession->UserLogin."') "; 
		}  
		
        $sql= "select distinct oppo_id  from fus_osc_cust_master where party_id is not null and PARTY_NUMBER ='$party_number' $where order by oppo_id asc";
        $data = DB::ExecuteQuery($sql);
        return json_encode($data);
    }
    function CPQGetOppertunityListOSC($party_number='')
    {
        /*$where = '';
        if(!isset($this->UserSession->CPQUserType) || ($this->UserSession->CPQUserType == '2'))
        {
            $where = " and upper(sales_user) = upper('".$this->UserSession->UserLogin."') ";
        }*/
		if($this->UserSession->copsTeam == true)
        {
			$where = ''; 
            
        } else {
			$where = " and upper(sales_user) = upper('".$this->UserSession->UserLogin."') "; 
		}  
        
		
		//$sql= "select distinct PARTY_NAME  from fus_osc_cust_master where party_id is not null and PARTY_NUMBER ='$party_number' $where order by PARTY_NAME asc"; 
		
		$sql= "select distinct a.PARTY_NAME PARTY_NAME from apps.hz_parties@fusion2sfa a 
join fus_osc_cust_master b
on a.party_number = b.party_number
where a.party_number = '$party_number'
$where";    
		
        $data = DB::ExecuteQuery($sql);
        $custName = isset($data[0]["PARTY_NAME"])?$data[0]["PARTY_NAME"]:""; 
        return  $this->GetOSCOppertunities($custName);
        //return json_encode($data);
    }
	
	
	function GetOSCOppertunities_test($custName = '')
    { ///echo "test";
       /* $curl = curl_init();
        curl_setopt($curl, CURLOPT_URL, $url);
        curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($curl, CURLOPT_HEADER, false);  
		curl_setopt($curl, CURLOPT_SSL_VERIFYPEER, false);
        $datas = curl_exec($curl); */
		$datas = array (
					array("Opportunity Id"=>"300000636126349"),
					array("Opportunity Id"=>"300000635153236"),
					array("Opportunity Id"=>"300000635102854"), 
					array("Opportunity Id"=>"300000635046560"), 
					array("Opportunity Id"=>"300000634829708"),
					array("Opportunity Id"=>"300000007551845"),
					array("Opportunity Id"=>"300000626601982"),
					array("Opportunity Id"=>"300000627732129"),
					array("Opportunity Id"=>"300000624822427"),
					array("Opportunity Id"=>"300000015112614"),
					array("Opportunity Id"=>"300000625873796"),
					array("Opportunity Id"=>"300000614092887"),					
					array("Opportunity Id"=>"300000612130207"),
					array("Opportunity Id"=>"300000624769205"),
					array("Opportunity Id"=>"300000625138687"),
					array("Opportunity Id"=>"300000624487509"),
					array("Opportunity Id"=>"300000309999309"),
					array("Opportunity Id"=>"300000626808074"),
					array("Opportunity Id"=>"300000627146417"),
					array("Opportunity Id"=>"300000629207831"),
					array("Opportunity Id"=>"300000624727899")	,
					array("Opportunity Id"=>"300000647885454")	,
					array("Opportunity Id"=>"300000635202072")						
					); 
		$data_op=json_encode($Oppo_Id);
        //curl_close($curl); 
        $oppo = array();
       // if($datas !="")
       // { 
            $oppo =$datas;
       // } 
        $Oppo_Id = array();
		//print_r($oppo);
        foreach ($oppo as $status)
        {
            $status = (array) $status;
            if(isset($status["Opportunity Id"]) && trim($status["Opportunity Id"])!='' && $status["Opportunity Id"] !="null")
            {
                $Oppo_Id[] =array("OPPO_ID"=> $status["Opportunity Id"]);
            }
        }
	//print_r($datas);
        return json_encode($Oppo_Id);
    }
    
    function GetOSCOppertunities($custName = '')
    { 
        $url = $this->OSC_WS."client/osc_fndopp_custname.php?party_name=".bc($custName);     
        $curl = curl_init();
        curl_setopt($curl, CURLOPT_URL, $url);
        curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($curl, CURLOPT_HEADER, false);  
		curl_setopt($curl, CURLOPT_SSL_VERIFYPEER, false);
        $datas = curl_exec($curl); 
        curl_close($curl); 
        $oppo = array();
        if($datas !="")
        { 
            $oppo = json_decode($datas,false);
        } 
        $Oppo_Id = array();
        foreach ($oppo as $status)
        {
            $status = (array) $status;
            if(isset($status["Opportunity Id"]) && trim($status["Opportunity Id"])!='' && $status["Opportunity Id"] !="null")
            {
                $Oppo_Id[] =array("OPPO_ID"=> $status["Opportunity Id"], "OPPO_NO"=> $status["Opportunity No"]);
            }
        }
        return json_encode($Oppo_Id);
    } 
    // Not Needted
//    function FetchFeasibility_Old($cs_data)
//    {
//        $data = json_decode(base64_decode($cs_data));  
//    $date_where = (isset($data->feas_raised_from) && isset($data->feas_raised_to)) ? "and TRUNC(f.fcf_created_on) BETWEEN TO_DATE('$data->feas_raised_from', 'DD-MM-YY') AND
//       TO_DATE('$data->feas_raised_to', 'DD-MM-YY')" : '';
//    //AND f.fcf_feasibility_id not in (SELECT FCFS.Feasibility_Id FROM FUS_CPQ_FEAS_SEL FCFS WHERE FCFS.PARTY_NUMBER = f.fcf_party_number   AND FCFS.OPPORTUNITY_ID not in('$data->oppo_id'))
//    $isDraft = (isset($data->isDraft)) ? " AND f.fcf_feasibility_id in (SELECT FCFS.Feasibility_Id FROM FUS_CPQ_FEAS_SEL FCFS WHERE FCFS.PARTY_NUMBER = f.fcf_party_number AND FCFS.BATCH_ID = '$data->isDraft' AND FCFS.OPPORTUNITY_ID = '$data->oppo_id')" : "";
//
//    $sql = "select f.fcf_address1 || ' ' || f.fcf_address2 || ' ' || f.fcf_address3 address,
//       f.fcf_city city,
//       f.fcf_provision_type activity,f.fcf_port_bw || '-' || initcap(f.fcf_port_bw_type) as bw,
//       bb.fcfb_mast_height tower_height,
//       bb.fcfb_mast_type tower_type,
//       bb.fcfb_fibre_length fibre_length,
//       f.fcf_feasibility_id FEASIBILITY_ID
//  from fus_conn_feasibility f
//  join fus_conn_fto_bb bb
//    on f.fcf_feasibility_id = bb.fcf_feasibility_id
// where f.fcf_party_number = '$data->party_no'
//   $date_where $isDraft
//   and f.fcf_status = 'Y'
//   and f.fcf_localloop_type = 'Wireless'
//   and bb.fcfb_wireless_option = 'Feasible' order by  f.fcf_city  asc";
//    $res['Wireless'] = DB::ExecuteQuery($sql);
//
//    $res['Fiber'] = DB::ExecuteQuery("select f.fcf_address1 || ' ' || f.fcf_address2 || ' ' || f.fcf_address3 address,
//       f.fcf_city city,
//       f.fcf_provision_type activity,f.fcf_port_bw || '-' || initcap(f.fcf_port_bw_type) as bw,
//    ff.fcff_total_km km,
//    ff.fcff_tot_opex opex,
//    ff.fcff_tot_capex capex,
//       f.fcf_feasibility_id FEASIBILITY_ID
//  from fus_conn_feasibility f
//  join fus_conn_fto_fiber ff
//    on f.fcf_feasibility_id = ff.Fcf_Feasibility_Id
// where f.fcf_party_number = '$data->party_no'
//   $date_where $isDraft
//   and f.fcf_status = 'Y'
//   and f.fcf_sifyonnet_fiber = 'Fiber'
//   and ff.fcff_fibre_selection = 'Feasible' order by  f.fcf_city  asc");
//
//    $res['Offnet'] = DB::ExecuteQuery(" select f.fcf_address1 || ' ' || f.fcf_address2 || ' ' || f.fcf_address3 address,
//       f.fcf_city city,
//       f.fcf_provision_type activity,f.fcf_port_bw || '-' || initcap(f.fcf_port_bw_type) as bw,
//  ll.fcfl_total_otc otc,
//  ll.fcfl_total_rc arc,
//  ll.fcfl_vendor_id bso,
//       f.fcf_feasibility_id FEASIBILITY_ID
// from fus_conn_feasibility f
// join fus_conn_fto_ll ll
//  on f.fcf_feasibility_id = ll.fcf_feasibility_id
// where f.fcf_party_number = '$data->party_no'
//   $date_where $isDraft
//   and f.fcf_status = 'Y'
//   and f.fcf_sifyoffnet_ll is not null
//   and ll.fcfl_feasible_status = 'Feasible' order by  f.fcf_city  asc ");
//
//   /*--All--*/
//
//   $fea_all_res = DB::ExecuteQuery(" with fea as
//					 (select f.fcf_feasibility_id,
//							 f.fcf_address1 || ' ' || f.fcf_address2 || ' ' || f.fcf_address3 address,
//							 f.fcf_city city,
//							 f.fcf_provision_type activity,
//							 f.fcf_port_bw || '-' || initcap(f.fcf_port_bw_type) as bw,
//                                                         f.FCF_CREATED_ON as Created_date,
//                                                         f.fcf_pin
//						from fus_conn_req_cust rc
//						join fus_conn_feasibility f
//						  on rc.fcrc_id = f.fcrc_id
//					   where f.fcf_status = 'Y' -- and f.fcf_feasibility_id='149636'
//						 and f.fcf_party_number = '$data->party_no' $date_where order by f.fcf_city asc)
//					select fcf_feasibility_id FEASIBILITY_ID,
//						   address,
//						   city,
//						   activity,
//						   bw,
//						   lastmile,
//						   tower_height,
//						   tower_type,
//						   km,
//						   opex,
//						   capex,
//						   otc,
//						   arc,
//						   bso,
//						   feas_opt,
//						   remarks,
//                                                   Created_date,
//                                                   Updated_Date
//					  from (select fea.*,
//								   'Wireless' lastmile,
//								   wsg.fcfb_mast_height tower_height,
//								   wsg.fcfb_mast_type tower_type,
//								   0 km,
//								   0 opex,
//								   0 capex,
//								   '0' otc,
//								   '0' arc,
//								   '-' bso,
//								   wsg.fcfb_wireless_option feas_opt,
//								   case
//									 when wsg.fcfb_wireless_option= 'Feasible' then wsg.FCFB_SECTOR_REMARKS
//									 when wsg.fcfb_wireless_option= 'Exception' then wsg.FCFB_EXCP_REMARKS
//									 else  wsg.FCFB_NB_REMARKS
//								   end remarks,
//                                                                   wsg.FCFB_UPDATED_ON as Updated_Date
//							  from fea
//							  join fus_conn_fto_bb wsg
//								on fea.fcf_feasibility_id = wsg.fcf_feasibility_id
//							 --where wsg.fcfb_wireless_option = 'Feasible'
//							union all
//							select fea.*,
//								   'Fibre' lastmile,
//								   '0' tower_height,
//								   '-' tower_type,
//								   ff.fcff_total_km km,
//								   ff.fcff_tot_opex opex,
//								   ff.fcff_tot_capex capex,
//								   '0' otc,
//								   '0' arc,
//								   '-' bso,
//								   ff.fcff_fibre_selection feas_opt,
//								   ff.FCFF_REMARKS remarks,
//                                                                   ff.FCFF_MODIFIED_ON as Updated_Date
//							  from fea
//							  join fus_conn_fto_fiber ff
//								on fea.fcf_feasibility_id = ff.fcf_feasibility_id
//							 --where ff.fcff_fibre_selection = 'Feasible'
//							union all
//							select fea.*,
//								   'Offnet' lastmile,
//								   '0' tower_height,
//								   '-' tower_type,
//								   0 km,
//								   0 opex,
//								   0 capex,
//								   ll.fcfl_total_otc otc,
//								   ll.fcfl_total_rc arc,
//								   ll.fcfl_vendor_id bso,
//								   ll.fcfl_feasible_status feas_opt,
//								   ll.fcfl_remarks remarks,
//                                                                    ll.FCFL_MODIFIED_ON as Updated_Date
//							  from fea
//							  join fus_conn_fto_ll ll
//								on fea.fcf_feasibility_id = ll.fcf_feasibility_id
//							 --where ll.fcfl_feasible_status = 'Feasible'
//							 )
//					 order by city asc,  case
//								when lastmile = 'Wireless' then 1
//								when lastmile = 'Fibre' then 2
//								when lastmile = 'Offnet' then 3
//							  end,
//							  case
//								when bso = 'BTNL1' then 1
//								when bso = 'TTL01' then 2
//								when bso = 'TCL01' then 3
//							  end");
//
//
//	//echo "<pre>"; print_r($fea_all_res); echo "</pre>"; exit;
//
//    $feas_arr = array();
//	foreach($fea_all_res as $result){
//	   //$feas_comm_arr = $lm_arr = array();
//	    $feas_arr[$result["CITY"].$result["FEASIBILITY_ID"]]
//			["INFO"]= array(
//			"CITY"=>$result["CITY"],
//			"ADDRESS"=>$result["ADDRESS"],
//			"ACTIVITY"=>$result["ACTIVITY"],
//			"BW"=>$result["BW"],
//                        "PINCODE"=>$result["FCF_PIN"],
//			"FEASIBILITY_ID"=>$result["FEASIBILITY_ID"],"CREATED_DATE"=>$result["CREATED_DATE"]);
//		if($result["LASTMILE"] =="Offnet")
//		{
//
//			$feas_arr[$result["CITY"].$result["FEASIBILITY_ID"]]
//					["LASTMILE"][]= $result["LASTMILE"];//."-".$result["BSO"];
//		}else
//		{
//			$feas_arr[$result["CITY"].$result["FEASIBILITY_ID"]]
//					["LASTMILE"][]= $result["LASTMILE"] ;
//		}  
//		$bso ="";
//                $completedDate = explode(" ",$result["UPDATED_DATE"]);
//		if($result["LASTMILE"] =="Offnet"){$bso= "-".$result["BSO"];}
//		$feas_arr[$result["CITY"].$result["FEASIBILITY_ID"]]
//			["LASTMILEVAL"][$result["LASTMILE"].$bso]=array("TOWER_HEIGHT"=>$result["TOWER_HEIGHT"],
//			"LASTMILE"=>($result["LASTMILE"]!="")?$result["LASTMILE"]:"-",  
//			"TOWER_TYPE"=>($result["TOWER_TYPE"]!="")?$result["TOWER_TYPE"]:"-",  
//			"KM"=>($result["KM"]!='')?$result["KM"]:"-",
//			"CAPEX"=>($result["CAPEX"] !="")?$result["CAPEX"]:"-",
//			"OPEX"=>($result["OPEX"] !="")?$result["OPEX"]:"-",
//			"OTC"=>($result["OTC"]!="")?$result["OTC"]:"-",
//			"ARC"=>($result["ARC"]!="")?$result["ARC"]:"-",
//			"BSO"=>($result["BSO"]!="")?$result["BSO"]:"-", 
//			"FEAS_OPT"=>($result["FEAS_OPT"]!="")?$result["FEAS_OPT"]:"-", $result["FEAS_OPT"],
//			"REMARKS"=>$result["REMARKS"],"COMPLETED_DATE"=>isset($completedDate[0])?$completedDate[0]:"-");
//
//	}
//
//
// //echo "<pre>"; print_r($feas_arr); echo "</pre>";
//  $res["Feas_all"] =  $feas_arr;
//
//    retJson($res);
//    }
    function PartnerFetchFeasibility()
    {
        $cust_name = isset($_REQUEST["cust_name"]) ? $_REQUEST["cust_name"] : '';
        $sql ="SELECT par.FCP_CUST_ADDR as ADDRESS,
                par.FCP_CITY as CITY,
                'New-Link'  as ACTIVITY,
                par.FCP_BANDWIDTH_SPEED || '-' || Initcap(par.FCP_BANDWIDTH_TYPE) as BW,
                wsg.fcpw_mast_height TOWER_HEIGHT,
                wsg.fcpw_mast TOWER_TYPE,
                wsg.fcpw_fiber_details as FIBRE_LENGTH,
                par.fcp_id as FEASIBILITY_ID,
                par.fcp_created_on as CREATED_DATE,
                wsg.fcpw_created_on as COMPLETED_DATE,
                wsg.fcpw_int_remarks as REMARKS,
                'Wireless' LASTMILE,
                '0' FCF_PIN
           FROM FUS_CONN_PARTNER par
           JOIN FUS_CONN_PARTNER_WSG wsg
             ON par.FCP_ID = WSG.FCP_ID
         WHERE par.FCP_FLOW_STATUS = '10'
            and par.FCP_ACTIVE_STATUS = 'Y'
            and wsg.fcpw_fea_status = 'F'
            and par.fcrc_name = upper('$cust_name') order by par.FCP_CITY asc";
        $Feas_wireless= DB::ExecuteQuery($sql);
        $this->removeCharacters($Feas_wireless);
        $data["Wireless"] = $Feas_wireless;
        $data["Fiber"] = array();
        $data["Offnet"] =  array();
        $feas_arr = array();
        foreach ($data["Wireless"] as $result) { 
            $feas_arr[$result["CITY"] . $result["FEASIBILITY_ID"]]
                    ["INFO"] = array(
                "CITY" => $result["CITY"],
                "ADDRESS" => $result["ADDRESS"],
                "ACTIVITY" => $result["ACTIVITY"],
                "BW" => $result["BW"],
                "PINCODE" => $result["FCF_PIN"],
                "FEASIBILITY_ID" => $result["FEASIBILITY_ID"], "CREATED_DATE" => $result["CREATED_DATE"]);
            if ($result["LASTMILE"] == "Offnet") {

                $feas_arr[$result["CITY"] . $result["FEASIBILITY_ID"]]
                        ["LASTMILE"][] = $result["LASTMILE"]; //."-".$result["BSO"];
            } else {
                $feas_arr[$result["CITY"] . $result["FEASIBILITY_ID"]]
                        ["LASTMILE"][] = $result["LASTMILE"];
            }
            $bso = "";
            $completedDate = explode(" ", $result["COMPLETED_DATE"]);
            if ($result["LASTMILE"] == "Offnet") {
                $bso = "-" . $result["BSO"];
            }
            $feas_arr[$result["CITY"] . $result["FEASIBILITY_ID"]]
                    ["LASTMILEVAL"]["Wireless" . $bso] = array("TOWER_HEIGHT" => $result["TOWER_HEIGHT"],
                "LASTMILE" => "Wireless",
                "TOWER_TYPE" => ($result["TOWER_TYPE"] != "") ? $result["TOWER_TYPE"] : "-",
                "KM" =>   "-",
                "CAPEX" =>   "-",
                "OPEX" =>  "-",
                "OTC" =>   "-",
                "ARC" => "-",
                "BSO" =>  "-",
                "FEASIBILITY_ID" => $result["FEASIBILITY_ID"],
                "FEAS_OPT" => 'Feasible',
                "REMARKS" => $result["REMARKS"], "COMPLETED_DATE" => isset($completedDate[0]) ? $completedDate[0] : "-");
        } 
        $data["Feas_all"] = $feas_arr;
        $this->removeCharacters($feas_arr);
        retJson($data); 
    }
    function FetchFeasibility($cs_data)
    {
        $Party_no = isset($_REQUEST["PARTY_NUMBER"]) ? $_REQUEST["PARTY_NUMBER"] : '';
        $Raised_From = isset($_REQUEST["feas_raised_from"]) ? $_REQUEST["feas_raised_from"] : date("d-M-y", strtotime("-60 days", time()));
        $Raised_To = isset($_REQUEST["feas_raised_to"]) ? $_REQUEST["feas_raised_to"] : date("d-M-y", time());
        //$date_where = "and TRUNC(f.fcf_created_on) BETWEEN TO_DATE('$Raised_From', 'DD-MM-YY') AND TO_DATE('$Raised_To', 'DD-MM-YY') ";
		$date_where = " and TRUNC(Updated_Date) BETWEEN TO_DATE('$Raised_From', 'DD-MM-YY') AND TO_DATE('$Raised_To', 'DD-MM-YY') ";

        $feasib_id_con = '';
        if(isset($_REQUEST["feasib_id"]) && $_REQUEST["feasib_id"] !=''){
            $feasib_id_con = " and feasibility_id in(".$_REQUEST["feasib_id"].") ";
        }

        $isDraft = ''; // (isset($data->isDraft)) ? " AND f.fcf_feasibility_id in (SELECT FCFS.Feasibility_Id FROM FUS_CPQ_FEAS_SEL FCFS WHERE FCFS.PARTY_NUMBER = f.fcf_party_number AND FCFS.BATCH_ID = '$data->isDraft' AND FCFS.OPPORTUNITY_ID = '$data->oppo_id')" : "";

//        $sql = "select f.fcf_address1 || ' ' || f.fcf_address2 || ' ' || f.fcf_address3 address,
//           f.fcf_city city,
//           f.fcf_provision_type activity,f.fcf_port_bw || '-' || initcap(f.fcf_port_bw_type) as bw,
//           bb.fcfb_mast_height tower_height,
//           bb.fcfb_mast_type tower_type,
//           bb.fcfb_fibre_length fibre_length,
//           f.fcf_feasibility_id FEASIBILITY_ID
//      from fus_conn_feasibility f
//      join fus_conn_fto_bb bb
//        on f.fcf_feasibility_id = bb.fcf_feasibility_id
//     where f.fcf_party_number = '$Party_no'
//       $date_where $isDraft
//       and f.fcf_status = 'Y'
//       and f.fcf_localloop_type = 'Wireless'
//       and not exists (select '1'
//          from fus_cpq_feas_sel sl
//         where sl.feasibility_id = f.fcf_feasibility_id
//           and sl.lastmile = 'Wireless' and status = 'Y')
//       and bb.fcfb_wireless_option = 'Feasible' order by  f.fcf_city  asc";
//        $res_Wireless = DB::ExecuteQuery($sql);
//        $this->removeCharacters($res_Wireless);
//        $res['Wireless']  = $res_Wireless;
//        $res_Fiber = DB::ExecuteQuery("select f.fcf_address1 || ' ' || f.fcf_address2 || ' ' || f.fcf_address3 address,
//       f.fcf_city city,
//       f.fcf_provision_type activity,f.fcf_port_bw || '-' || initcap(f.fcf_port_bw_type) as bw,
//    ff.fcff_total_km km,
//    ff.fcff_tot_opex opex,
//    ff.fcff_tot_capex capex,
//       f.fcf_feasibility_id FEASIBILITY_ID
//  from fus_conn_feasibility f
//  join fus_conn_fto_fiber ff
//    on f.fcf_feasibility_id = ff.Fcf_Feasibility_Id
// where f.fcf_party_number = '$Party_no'
//   $date_where $isDraft
//   and f.fcf_status = 'Y'
//   and not exists (select '1'
//          from fus_cpq_feas_sel sl
//         where sl.feasibility_id = f.fcf_feasibility_id
//           and sl.lastmile = 'Wireline' and status = 'Y')
//   and f.fcf_sifyonnet_fiber = 'Fiber'
//   and ff.fcff_fibre_selection = 'Feasible' order by  f.fcf_city  asc");
//        $this->removeCharacters($res_Fiber);
//        $res['Fiber']  = $res_Fiber;
//        $res_Offnet = DB::ExecuteQuery(" select f.fcf_address1 || ' ' || f.fcf_address2 || ' ' || f.fcf_address3 address,
//       f.fcf_city city,
//       f.fcf_provision_type activity,f.fcf_port_bw || '-' || initcap(f.fcf_port_bw_type) as bw,
//  ll.fcfl_total_otc otc,
//  ll.fcfl_total_rc arc,
//  ll.fcfl_vendor_id bso,
//       f.fcf_feasibility_id FEASIBILITY_ID
// from fus_conn_feasibility f
// join fus_conn_fto_ll ll
//  on f.fcf_feasibility_id = ll.fcf_feasibility_id
// where f.fcf_party_number = '$Party_no'
//   $date_where $isDraft
//   and f.fcf_status = 'Y'
//   and not exists (select '1'
//          from fus_cpq_feas_sel sl
//         where sl.feasibility_id = f.fcf_feasibility_id
//           and sl.lastmile = 'Offnet' and sl.ll_bso = ll.fcfl_vendor_id and status = 'Y')
//   and f.fcf_sifyoffnet_ll is not null
//   and ll.fcfl_feasible_status = 'Feasible' order by  f.fcf_city  asc ");
//$this->removeCharacters($res_Offnet );
//        $res['Offnet']  = $res_Offnet ;
        /* --All-- */

        $fea_all_res = DB::ExecuteQuery("select *
  from (with fea as (select f.fcf_feasibility_id,
                            f.fcf_address1 || ' ' || f.fcf_address2 || ' ' ||
                            f.fcf_address3 address,
                            f.fcf_city city,
                            f.fcf_provision_type activity,
                            f.fcf_port_bw || '-' ||
                            initcap(f.fcf_port_bw_type) as bw,
                            f.FCF_CREATED_ON as Created_date,
                            f.FCF_PIN,
                            concat(f.fcf_localloop_type,
                                   concat(',',
                                          concat(fcf_sifyonnet_fiber,
                                                 concat(',', f.fcf_sifyoffnet_ll)))) LM_ALL
                       from fus_conn_req_cust rc
                       join fus_conn_feasibility f
                         on rc.fcrc_id = f.fcrc_id
                      where f.fcf_status = 'Y'
                      and f.fcf_party_number = '$Party_no' 
					  /*and TRUNC(fcf_created_on) >= TO_DATE('01-OCT-22', 'DD-MM-YY')*/
                      order by f.fcf_city asc)
         select fcf_feasibility_id FEASIBILITY_ID,
                address,
                city,
                activity,
                bw,
                FCF_PIN,
                lastmile,
                tower_height,
                tower_type,
                km,
                opex,
                capex,
                otc,
                arc,
                bso,
                feas_opt,
                remarks,
                Created_date,
                Updated_Date,
                LM_ALL,
                 ageing,
                lml_type,
                vbso_feasible,
                tat_end_date
           from (select fea.*,
                        'Wireless' lastmile,
                        wsg.fcfb_mast_height tower_height,
                        wsg.fcfb_mast_type tower_type,
                        0 km,
                        0 opex,
                        0 capex,
                        '0' otc,
                        '0' arc,
                        '-' bso,
                        wsg.fcfb_wireless_option feas_opt,
                        case
                          when wsg.fcfb_wireless_option = 'Feasible' then
                           wsg.FCFB_SECTOR_REMARKS
                          when wsg.fcfb_wireless_option = 'Exception' then
                           wsg.FCFB_EXCP_REMARKS
                          else
                           wsg.FCFB_NB_REMARKS
                        end remarks,
                        case when wsg.fcfb_created_on is not null then wsg.fcfb_created_on
                          else wsg.FCFB_UPDATED_ON 
                            end as Updated_Date,
                        round(sysdate - trunc(wsg.fcfb_created_on)) ageing,
                        null as lml_type,
                        case
                          when (select count(1)
                                  from fus_vend_feas_impl v
                                 where v.fcf_feasibility_id =
                                       wsg.fcf_feasibility_id
                                   and v.fvfi_active_status = 'Y'
                                   and upper(v.fvfi_feas_status) in
                                       ('WIRELESS FEASIBLE', 'FIBER FEASIBLE')) > 0 then
                           'Y'
                          else
                           'N'
                        end as vbso_feasible,
                        trunc(wsg.fcfb_created_on) + 7 as tat_end_date
                   from fea
                   join fus_conn_fto_bb wsg
                     on fea.fcf_feasibility_id = wsg.fcf_feasibility_id
					 and fcfb_status = 'Y'
                     /*and mast_height_exceed is null*/
                    /*and not exists
                  (select '1'
                           from fus_cpq_feas_sel sl
                          where sl.feasibility_id = wsg.fcf_feasibility_id
                            and status = 'Y')*/
                 union all
                 select fea.*,
                        'Fiber' lastmile,
                        '0' tower_height,
                        '-' tower_type,
                        ff.fcff_total_km km,
                        ff.fcff_tot_opex opex,
                        ff.fcff_tot_capex capex,
                        '0' otc,
                        '0' arc,
                        '-' bso,
                        ff.fcff_fibre_selection feas_opt,
                        ff.FCFF_REMARKS remarks,
                        ff.FCFF_MODIFIED_ON as Updated_Date,
                        round(sysdate - trunc(ff.fcff_created_on)) ageing,
                        null as lml_type,
                        'N' as vbso_feasible,
                        null as tat_end_date
                   from fea
                   join fus_conn_fto_fiber ff
                     on fea.fcf_feasibility_id = ff.fcf_feasibility_id
                    /*and not exists
                  (select '1'
                           from fus_cpq_feas_sel sl
                          where sl.feasibility_id = ff.fcf_feasibility_id
                            and status = 'Y')*/
                 union all
                 select fea.*,
                        'Offnet' lastmile,
                        '0' tower_height,
                        '-' tower_type,
                        0 km,
                        0 opex,
                        0 capex,
                        ll.fcfl_total_otc otc,
                        ll.fcfl_total_rc arc,
                        ll.fcfl_vendor_id bso,
                        ll.fcfl_feasible_status feas_opt,
                        ll.fcfl_remarks remarks,
                        /*ll.FCFL_MODIFIED_ON as Updated_Date,*/
						case when trunc(ll.FCFL_MODIFIED_ON) is null then trunc(ll.FCFL_CREATED_ON)
                             else trunc(ll.FCFL_MODIFIED_ON) end as Updated_Date,
                        round(sysdate - trunc(ll.fcfl_created_on)) ageing,
                        null as lml_type,
                        'N' as vbso_feasible,
                        null as tat_end_date
                   from fea
                   join fus_conn_fto_ll ll
                     on fea.fcf_feasibility_id = ll.fcf_feasibility_id
                    /*and not exists
                  (select '1'
                           from fus_cpq_feas_sel sl
                          where sl.feasibility_id = ll.fcf_feasibility_id
                            and status = 'Y')*/
                 union all
				 /*
                 select fea.*,
                        'Vbso' lastmile,
                        to_char(vd.vend_mst_hgt) tower_height,
                        vd.vend_mst_type tower_type,
                        vd.vend_fib_kms km,
                        0 opex,
                        0 capex,
                        to_char(vd.vend_otc) otc,
                        to_char(vd.vend_arc) arc,
                        vd.vendorcode bso,
                        vd.vend_status feas_opt,
                        vd.vend_rem remarks,
                        vd.vend_crea_on as Updated_Date,
                        round(sysdate - trunc(vd.vend_crea_on)) ageing,
                        case
                          when fvfi_feas_status = 'Wireless Feasible' then
                           'BSO Wireless'
                          when fvfi_feas_status = 'Fiber Feasible' then
                           'BSO Wireline'
                          else
                           'NA'
                        end as lml_type,
                        'N' as vbso_feasible,
                        null as tat_end_date
                   from fea
                   join fus_bso_vend_map_vw vd
                     on fea.fcf_feasibility_id = vd.feasibility_id
                    and not exists
                  (select '1'
                           from fus_cpq_feas_sel sl
                          where sl.feasibility_id = vd.feasibility_id
                            and sl.lastmile = 'Vbso'
                            and status = 'Y')
                 union all
				 */
				 select fea.*,
                        case
                          when fvfi_feas_status = 'Wireless Feasible' then
                           'OFFNET_RF'
                          when fvfi_feas_status = 'Fiber Feasible' then
                           'OFFNET_WIRED_NON_TELCO'
                          else
                           'NA'
                        end as lastmile,
                        to_char(vd.vend_mst_hgt) tower_height,
                        vd.vend_mst_type tower_type,
                        vd.vend_fib_kms km,
                        0 opex,
                        0 capex,
                        to_char(vd.vend_otc) otc,
                        to_char(vd.vend_arc) arc,
                        vd.vendorcode bso,
                        vd.fvfi_feas_status feas_opt,
                        (vd.partner_name || '-' || vd.vend_id) remarks,
                        vd.vend_crea_on as Updated_Date,
                        round(sysdate - trunc(vd.vend_crea_on)) ageing,
                        case
                          when fvfi_feas_status = 'Wireless Feasible' then
                           'OFFNET RF'
                          when fvfi_feas_status = 'Fiber Feasible' then
                           'OFFNET WIRED NON-TELCO'
                          else
                           'NA'
                        end as lml_type,
                        'N' as vbso_feasible,
                        null as tat_end_date
                   from fea
                   join fus_bso_vend_map_vw vd
                     on fea.fcf_feasibility_id = vd.feasibility_id
                 /*and not exists
                 (select '1'
                          from fus_cpq_feas_sel sl
                         where sl.feasibility_id = vd.feasibility_id
                           and status = 'Y')*/
							/*union all 
							select fea.*,
								   'Offnet' lastmile,
								   '0' tower_height,
								   '-' tower_type,
								   0 km,
								   0 opex,
								   0 capex,
								   ll.fcfl_total_otc otc,
								   ll.fcfl_total_rc  arc,
								   ll.fcfl_vendor_id bso,
								   ll.fcfl_feasible_status feas_opt,
								   ll.fcfl_remarks remarks,
                                   ll.FCFL_MODIFIED_ON as Updated_Date,
								   round(sysdate-trunc(ll.FCFL_MODIFIED_ON)) ageing,
								   null as lml_type,
								   'N' as vbso_feasible,
								   null as tat_end_date
							  from fea
							  join fus_conn_fto_ll ll
								on fea.fcf_feasibility_id = ll.fcf_feasibility_id
										and not exists (select '1' from fus_cpq_feas_sel sl
										where sl.feasibility_id = ll.fcf_feasibility_id  and sl.lastmile = 'Offnet' and sl.ll_bso = ll.fcfl_vendor_id and status = 'Y') */
					
					union all		
                 select fea.*,
                        'VSAT' lastmile,
                        '0' tower_height,
                        '-' tower_type,
                        0 km,
                        0 opex,
                        0 capex,
                        '' otc,
                        '' arc,
                        '' bso,
                        vs.fcfv_vsat_selection feas_opt,
                        '' remarks,
                        vs.fcfv_created_on as Updated_Date,
                        round(sysdate - trunc(vs.fcfv_created_on)) ageing,
                        null as lml_type,
                        'N' as vbso_feasible,
                        null as tat_end_date
                   from fea
                   join fus_conn_fto_vsat vs
                     on fea.fcf_feasibility_id = vs.fcf_feasibility_id
                    /*and not exists
                  (select '1'
                           from fus_cpq_feas_sel sl
                          where sl.feasibility_id = vs.fcf_feasibility_id
                            and status = 'Y')*/
                 union all
                 select fea.*,
                        'BROADBAND' lastmile,
                        '0' tower_height,
                        '-' tower_type,
                        0 km,
                        0 opex,
                        0 capex,
                        '' otc,
                        '' arc,
                        '' bso,
                        bnd.fcfbb_broadband_selection feas_opt,
                        '' remarks,
                        bnd.fcfbb_created_on as Updated_Date,
                        round(sysdate - trunc(bnd.fcfbb_created_on)) ageing,
                        null as lml_type,
                        'N' as vbso_feasible,
                        null as tat_end_date
                   from fea
                   join fus_conn_fto_broadband bnd
                     on fea.fcf_feasibility_id = bnd.fcf_feasibility_id
                    /*and not exists
                  (select '1'
                           from fus_cpq_feas_sel sl
                          where sl.feasibility_id = bnd.fcf_feasibility_id
                            and sl.lastmile = 'BROADBAND'
                            and status = 'Y')*/
                 /*union all
                 select fea.*,
                        'Pending' lastmile,
                        '0' tower_height,
                        '-' tower_type,
                        0 km,
                        0 opex,
                        0 capex,
                        '0' otc,
                        '0' arc,
                        '0' bso,
                        'Pending' feas_opt,
                        'Feasibility not completed' remarks,
                        ls.fcf_updated_on as Updated_Date,
                        round(sysdate - trunc(ls.fcf_created_on)) ageing,
                        null as lml_type,
                        'N' as vbso_feasible,
                        case
                          when upper(ls.fcf_localloop_type) = 'WIRELESS' then
                           trunc(ls.fcf_created_on) + 8
                          when upper(ls.fcf_sifyonnet_fiber) = 'FIBER' then
                           trunc(ls.fcf_created_on) + 21
                          when upper(ls.fcf_sifyoffnet_ll) is not null then
                           trunc(ls.fcf_created_on) + 21
                        end as tat_end_date
                   from fea
                   join fus_conn_feasibility ls
                     on fea.fcf_feasibility_id = ls.fcf_feasibility_id
                    and ls.fcf_flow_status = '37'
					and not exists(select fcf_feasibility_id from fus_conn_fto_fiber fb where fb.fcf_feasibility_id = ls.fcf_feasibility_id)
                     and not exists(select fcf_feasibility_id from fus_conn_fto_bb ws where ws.fcf_feasibility_id = ls.fcf_feasibility_id)*/
					)
          order by city asc,
                   case
                     when lastmile = 'Wireless' then
                      1
                     when lastmile = 'Fibre' then
                      2
                     when lastmile = 'Offnet' then
                      3
                   end,
                   case
                     when bso = 'BTNL1' then
                      1
                     when bso = 'TTL01' then
                      2
                     when bso = 'TCL01' then
                      3
                   end) q
           join fus_cpq_batch_cond bt
             on bt.fcbc_type = q.lastmile
            and bt.fcbc_status = 'Y'
          where feas_opt in ('feasible',
							 'Feasible',
                             'Feasible with New AP',
                             'Feasible with Existing AP',
                             'Feasible on Ethernet drop',
                             'Feasible-Existing Setup',
                             'Feasible with Existing AP (Appx Mast)',
                             'Feasible with New AP (Appx Mast)',
                             'Pending',
							 'Wireless Feasible',
							 'Fiber Feasible',
							 'Backhaul to upgrade',
							 'Sectors to add / optimize',
							 'ETHERNET DROP SIFY POP',
							 'ETHERNET DROP SIFY BSTN','Feasible with Radio upgrade')
							  $date_where $feasib_id_con "); 
        $feas_arr = array();
        $res["Wireless"] = array();
        $res["Fiber"] = array();
        $res["Offnet"] = array();
        $res["Vbso"] = array();
		
		$res["VSAT"] = array();  
		$res["BROADBAND"] = array(); 
		$res["OFFNET_RF"] = array(); 
		$res["OFFNET_WIRED_NON_TELCO"] = array(); 
        foreach ($fea_all_res as $result) { 
            if(strtoupper($result["FEAS_OPT"]) ==strtoupper('Feasible') || strtoupper($result["FEAS_OPT"]) ==strtoupper('Feasible with New AP') || strtoupper($result["FEAS_OPT"]) ==strtoupper('Feasible with Existing AP') || strtoupper($result["FEAS_OPT"]) ==strtoupper('BACKHAUL TO UPGRADE') || strtoupper($result["FEAS_OPT"]) == strtoupper('SECTORS TO ADD / OPTIMIZE') || strtoupper($result["FEAS_OPT"]) ==strtoupper('Feasible on Ethernet drop') || strtoupper($result["FEAS_OPT"]) ==strtoupper('Feasible with Existing AP (Appx Mast)') || strtoupper($result["FEAS_OPT"]) == strtoupper('Feasible with New AP (Appx Mast)') || strtoupper($result["FEAS_OPT"]) == strtoupper('Wireless Feasible') || strtoupper($result["FEAS_OPT"]) == strtoupper('Fiber Feasible') || strtoupper($result["FEAS_OPT"]) == strtoupper('ETHERNET DROP SIFY POP') || strtoupper($result["FEAS_OPT"]) == strtoupper('ETHERNET DROP SIFY BSTN') || strtoupper($result["FEAS_OPT"]) == strtoupper('Feasible-Existing Setup') || strtoupper($result["FEAS_OPT"]) ==strtoupper('Feasible with Radio upgrade')){ 
                $result['req_Status'] = '1'; // feasible 
            }else{
                $result['req_Status'] = '2'; // non feasible
            }
            if($result["LASTMILE"] == "Wireless")
            {
                $res["Wireless"][] = $result;
            }else if($result["LASTMILE"] == "Fiber")
            {
				$result["OPEX"] = ($result["OPEX"] * 4);
                $res["Fiber"][] = $result;
            }else if($result["LASTMILE"] == "Offnet")
            {
				$result["ARC"] = $result["ARC"] ;
                $res["Offnet"][] = $result;
            }
            else if($result["LASTMILE"] == "Vbso")
            {
				$result["ARC"] = $result["ARC"] ;
                $res["Vbso"][] = $result;
            } 
			else if($result["LASTMILE"] == "VSAT")
            {
                $res["VSAT"][] = $result;
            }
			else if($result["LASTMILE"] == "BROADBAND")
            {
                $res["BROADBAND"][] = $result;
            }
			else if($result["LASTMILE"] == "OFFNET_RF")
            {
                $res["OFFNET_RF"][] = $result;
            }
			else if($result["LASTMILE"] == "OFFNET_WIRED_NON_TELCO")
            {
                $res["OFFNET_WIRED_NON_TELCO"][] = $result; 
            }
			else if($result["LASTMILE"] == "Pending" && $result["LM_ALL"] !='')
            {
                $LMALL = explode(',',$result["LM_ALL"]);
                foreach ($LMALL as $Lm)
                {
                    $reset = $result;
                    if(strtoupper($Lm) ==strtoupper('Wireless'))
                    {
                        $reset["LASTMILE"] = "Wireless";
                        $res["Wireless"][] = $reset;
                    }else if(strtoupper($Lm) ==strtoupper('Fiber'))
                    {
                        $reset["LASTMILE"] = "Fiber";
                        $res["Fiber"][] = $reset;
                    }else if(strtoupper($Lm) !='')
                    {
                        $reset["LASTMILE"] = "Offnet";
                        $reset["BSO"] = $Lm;
                        $res["Offnet"][] = $reset;                        
                    }
                }
            }
            $feas_arr[$result["CITY"] . $result["FEASIBILITY_ID"]]
                ["INFO"] = array(
                "CITY" => $result["CITY"],
                "ADDRESS" => $result["ADDRESS"],
                "ACTIVITY" => $result["ACTIVITY"],
                "BW" => $result["BW"],
                "PINCODE" => $result["FCF_PIN"],
                "FEASIBILITY_ID" => $result["FEASIBILITY_ID"], "CREATED_DATE" => $result["CREATED_DATE"]);
            if($result["LASTMILE"]!= "Pending")
            {
                if ($result["LASTMILE"] == "Offnet") {

                    $feas_arr[$result["CITY"] . $result["FEASIBILITY_ID"]]
                            ["LASTMILE"][] = $result["LASTMILE"]; //."-".$result["BSO"];
                } else {
                    $feas_arr[$result["CITY"] . $result["FEASIBILITY_ID"]]
                            ["LASTMILE"][] = $result["LASTMILE"];
                }
                $bso = "";
                $completedDate = explode(" ", $result["UPDATED_DATE"]);
                if ($result["LASTMILE"] == "Offnet" || $result["LASTMILE"] == "OFFNET_RF" || $result["LASTMILE"] == "Vbso" || $result["LASTMILE"] == "OFFNET_WIRED_NON_TELCO") {
                    $bso = "-" . $result["BSO"]; 
                }
                $feas_arr[$result["CITY"] . $result["FEASIBILITY_ID"]]
                        ["LASTMILEVAL"][$result["LASTMILE"] . $bso] = array("TOWER_HEIGHT" => $result["TOWER_HEIGHT"],
                    "LASTMILE" => ($result["LASTMILE"] != "") ? $result["LASTMILE"] : "-",
                    "TOWER_TYPE" => ($result["TOWER_TYPE"] != "") ? $result["TOWER_TYPE"] : "-",
                    "KM" => ($result["KM"] != '') ? $result["KM"] : "-",
                    "CAPEX" => ($result["CAPEX"] != "") ? $result["CAPEX"] : "-",
                    "OPEX" => ($result["OPEX"] != "") ? ($result["OPEX"]) : "-",
                    "OTC" => ($result["OTC"] != "") ? $result["OTC"] : "-",
                    "ARC" => ($result["ARC"] != "") ? (($result["ARC"])) : "-",
                    "BSO" => ($result["BSO"] != "") ? $result["BSO"] : "-",
                    "FEASIBILITY_ID" => $result["FEASIBILITY_ID"],
                    "FEAS_OPT" => ($result["FEAS_OPT"] != "") ? $result["FEAS_OPT"] : "-", $result["FEAS_OPT"],
                    "REMARKS" => $result["REMARKS"], 
                    "COMPLETED_DATE" => isset($completedDate[0]) ? $completedDate[0] : "-",
					"AGEING" => ($result["AGEING"] != "") ? $result["AGEING"] : "-", $result["AGEING"],
					"LML_TYPE" => ($result["LML_TYPE"] != "") ? $result["LML_TYPE"] : "-", $result["LML_TYPE"],
					"VBSO_FEASIBLE" => ($result["VBSO_FEASIBLE"] != "") ? $result["VBSO_FEASIBLE"] : "-", $result["VBSO_FEASIBLE"],
					"TAT_END_DATE" => ($result["TAT_END_DATE"] != "") ? $result["TAT_END_DATE"] : "-", $result["TAT_END_DATE"],
					"req_Status"=>$result['req_Status']);
            }else if($result["LASTMILE"]== "Pending" && $result["LM_ALL"] !='')
            {
                $LMALL = explode(',',$result["LM_ALL"]);
                foreach ($LMALL as $Lm)
                {
                    $lastmile = '';
                    $bso  = "";
                    $BsoOFFNET='';
                    if(strtoupper($Lm) ==strtoupper('Wireless'))
                    {
                        $lastmile = 'Wireless'; 
                    }else if(strtoupper($Lm) ==strtoupper('Fiber'))
                    {
                         $lastmile = 'Fiber'; 
                    }else if(strtoupper($Lm) !='')
                    { 
                        $lastmile = 'Offnet'; 
                        $bso =  $Lm;
                        $BsoOFFNET = '-'.$Lm;
                    } 
                    if(trim($Lm) !='')
                    {
                        $feas_arr[$result["CITY"] . $result["FEASIBILITY_ID"]]
                                ["LASTMILE"][] = $lastmile;             
                        $result["LASTMILE"] = $lastmile  ;
                        $result["BSO"] = $bso;
                        $completedDate = explode(" ", $result["UPDATED_DATE"]);
                        $feas_arr[$result["CITY"] . $result["FEASIBILITY_ID"]]
                            ["LASTMILEVAL"][$lastmile . $BsoOFFNET] = array("TOWER_HEIGHT" => $result["TOWER_HEIGHT"],
                        "LASTMILE" => ($result["LASTMILE"] != "") ? $result["LASTMILE"] : "-",
                        "TOWER_TYPE" => ($result["TOWER_TYPE"] != "") ? $result["TOWER_TYPE"] : "-",
                        "KM" => ($result["KM"] != '') ? $result["KM"] : "-",
                        "CAPEX" => ($result["CAPEX"] != "") ? $result["CAPEX"] : "-",
                        "OPEX" => ($result["OPEX"] != "") ? ($result["OPEX"] ) : "-",
                        "OTC" => ($result["OTC"] != "") ? $result["OTC"] : "-",
                        "ARC" => ($result["ARC"] != "") ? ($result["ARC"] ) : "-",
                        "BSO" => ($result["BSO"] != "") ? $result["BSO"] : "-",
                        "FEASIBILITY_ID" => $result["FEASIBILITY_ID"],
                        "FEAS_OPT" => ($result["FEAS_OPT"] != "") ? $result["FEAS_OPT"] : "-", $result["FEAS_OPT"],
                        "REMARKS" => $result["REMARKS"], 
						"COMPLETED_DATE" => isset($completedDate[0]) ? $completedDate[0] : "-",
						"AGEING" => ($result["AGEING"] != "") ? $result["AGEING"] : "-", $result["AGEING"],
						"LML_TYPE" => ($result["LML_TYPE"] != "") ? $result["LML_TYPE"] : "-", $result["LML_TYPE"],
						"VBSO_FEASIBLE" => ($result["VBSO_FEASIBLE"] != "") ? $result["VBSO_FEASIBLE"] : "-", $result["VBSO_FEASIBLE"],
						"TAT_END_DATE" => ($result["TAT_END_DATE"] != "") ? $result["TAT_END_DATE"] : "-", $result["TAT_END_DATE"],
						"req_Status"=>$result['req_Status']);
                    }
                }
            }
            
        } 
        $this->removeCharacters($feas_arr);
        $res["Feas_all"] = $feas_arr;
        retJson($res);
    }
    function DownloadAddress()
    {
        $custName = isset($_POST["cust_name"])?$this->oracleSingleQuotes($_POST["cust_name"]):"";
        $where = '';
        if(isset($_POST["city"]) && $_POST["city"] !="" && $_POST["city"] !="All")
        {
            $CITY = $this->oracleSingleQuotes($_POST["city"]);
            $where = " AND UPPER(SHIP_CITY) = UPPER('$CITY') ";
        }
        /* $batch_query = "select LINK_ID, CUSTOMER_NAME, PARTY_ID ,SHIP_ADDRESS1 as  ADDRESS1, SHIP_ADDRESS2 as ADDRESS2,SHIP_ADDRESS3 as  ADDRESS3, SHIP_CITY as CITY, SHIP_POSTAL_CODE as POSTAL_CODE    from SIFY_CPQ_LINKS_DETAIL_MV where upper(customer_name) = upper('$custName') $where order by ship_city asc"; Comment by Mani on 01-02-19*/ 
		/*$batch_query = "select LINK_ID, CUSTOMER_NAME, PARTY_ID ,SHIP_ADDRESS1 as  ADDRESS1, SHIP_ADDRESS2 as ADDRESS2,SHIP_ADDRESS3 as  ADDRESS3, SHIP_CITY as CITY, SHIP_POSTAL_CODE as POSTAL_CODE    from apps.sify_link_inv_mv@fusion2sfa a, apps.hz_cust_accounts_all@fusion2sfa b
   where a.customer_code= b.account_number and upper(customer_name) = upper('$custName') $where order by ship_city asc"; */
   // Added by Mani on 15-Feb-19
   $batch_query = "select distinct LINK_ID, CUSTOMER_NAME, PARTY_ID , ADDRESS1, ADDRESS2,ADDRESS3, CITY,  POSTAL_CODE, STATE from (
select  LINK_ID, CUSTOMER_NAME, PARTY_ID ,SHIP_ADDRESS1 as  ADDRESS1, SHIP_ADDRESS2 as ADDRESS2,SHIP_ADDRESS3 as  ADDRESS3, SHIP_CITY as CITY, SHIP_POSTAL_CODE as POSTAL_CODE, SHIP_STATE STATE 
  from apps.SIFY_CPQ_LINKS_DETAILS_v@fusion2sfa where upper(customer_name) = upper('$custName') $where
union
select LINK_ID, CUSTOMER_NAME, PARTY_ID ,SHIP_ADDRESS1 as  ADDRESS1, SHIP_ADDRESS2 as ADDRESS2,SHIP_ADDRESS3 as  ADDRESS3, SHIP_CITY as CITY, SHIP_POSTAL_CODE as POSTAL_CODE, SHIP_STATE STATE
  from apps.sify_cpq_link_det_om_v@fusion2sfa  where upper(customer_name) = upper('$custName') $where 
  union
select LINK_ID, CUSTOMER_NAME, PARTY_ID ,SHIP_ADDRESS1 as  ADDRESS1, SHIP_ADDRESS2 as ADDRESS2,SHIP_ADDRESS3 as  ADDRESS3, SHIP_CITY as CITY, SHIP_POSTAL_CODE as POSTAL_CODE, SHIP_STATE STATE
  from apps.SIFY_IB_LINKS_DETAILS_v@fusion2sfa  where upper(customer_name) = upper('$custName') $where
  ) ms order by city asc";
  
  
       // $batch_query1 = "select LINK_ID, CUSTOMER_NAME, PARTY_ID ,SHIP_ADDRESS1 as  ADDRESS1, SHIP_ADDRESS2 as ADDRESS2,SHIP_ADDRESS3 as  ADDRESS3, SHIP_CITY as CITY, SHIP_POSTAL_CODE as POSTAL_CODE    from SIFY_CPQ_LINKS_DETAIL_MV where upper(customer_name) = upper('$custName') $where order by ship_city asc";
        $bres = DB::ExecuteQuery($batch_query); 
		
		 if(!empty($bres))
        {
            return ($bres);
        } else {
           $order_details1 = "select LINK_ID, CUSTOMER_NAME, PARTY_ID ,SHIP_ADDRESS1 as  ADDRESS1, SHIP_ADDRESS2 as ADDRESS2,SHIP_ADDRESS3 as  ADDRESS3, SHIP_CITY as CITY, SHIP_POSTAL_CODE as POSTAL_CODE  from apps.sify_cpq_link_det_om_v@fusion2sfa where link_id ='$linkid'"; 
           $om_order = DB::ExecuteQuery($order_details1);
           return ($om_order);
        }
		
		
       // $bres1 = DB::ExecuteQuery($batch_query1); 
       /* foreach($bres1 as $s)
        {
            $bres[] = $s;
        }*/
        return $bres;
    }
    function SFAOrderCity()
    {
        $custName =  isset($_POST["customer"])?$this->oracleSingleQuotes($_POST["customer"]):"";
        /* $batch_query = "select distinct SHIP_CITY as city  from SIFY_CPQ_LINKS_DETAIL_MV where upper(customer_name) = upper('$custName') order by city asc"; Comment by Mani on 01-02-19*/
		$batch_query = "select distinct city from fus_cpq_apps_city_det_mv /*apps.sify_link_inv_mv@fusion2sfa*/ where upper(party_name) = upper('$custName') order by city asc";
       // $batch_query1 = "select distinct SHIP_CITY as city  from SIFY_CPQ_LINKS_DETAIL_MV where upper(customer_name) = upper('$custName') order by city asc";
        
        $Batch= DB::ExecuteQuery($batch_query); 
		
		 if(empty($Batch))
        {
            $order_details1 = "select distinct SHIP_CITY as city from SIFY_CPQ_LINKS_DETAIL_MV where link_id = '$linkid'";
           $Batch = DB::ExecuteQuery($order_details1);
        }
		
	  
        //$Batch1= DB::ExecuteQuery($batch_query1);  
        $result = array();
        $City = array();
        foreach ($Batch as $k)
        {
            $City[] = $k["CITY"];
            $result[] = $k;
        }
        /*foreach ($Batch1 as $k)
        {
            if(!in_array($k["CITY"], $City))
            {
                $City[] = $k["CITY"];
                $result[] = $k;
            }
        }*/
        return $result;
    }
    function SFAOrderDetails($linkid='')
    {
        //$order_details = "select SHIP_TO_ID, BILL_TO_ID,PARTY_ID from apps.SIFY_CPQ_LINKS_DETAILS_V@fusion2sfa where link_id ='$linkid'";
		/*$order_details = "select SHIP_TO_ID, BILL_TO_ID,PARTY_ID from SIFY_CPQ_LINKS_DETAIL_MV where link_id ='$linkid'"; comment by Mani on 01-02-19*/
		$order_details = " select  SHIP_TO_ID, BILL_TO_ID,PARTY_ID from apps.SIFY_CPQ_LINKS_DETAILS_v@fusion2sfa  where link_id = '$linkid'
union
select SHIP_TO_ID, BILL_TO_ID,PARTY_ID from apps.sify_cpq_link_det_om_v@fusion2sfa where link_id = '$linkid'
union
select SHIP_TO_ID, BILL_TO_ID,PARTY_ID from apps.SIFY_IB_LINKS_DETAILS_v@fusion2sfa where link_id = '$linkid'";
        $cpq_order = DB::ExecuteQuery($order_details);
        if(!empty($cpq_order))
        {
            return $cpq_order;
        } 
		
    }
    function SFALinkAddress($linkid='')
    {
        
		$order_details = "select * from (select BILL_LOCATION,
							 SHIP_LOCATION,
							 BILL_ADDRESS1,
							 BILL_ADDRESS2,
							 BILL_ADDRESS3,
							 BILL_CITY,
							 BILL_POSTAL_CODE,
							 BILL_TO_ID,
							 SHIP_TO_ID,
							 SHIP_ADDRESS1,
							 SHIP_ADDRESS2,
							 SHIP_ADDRESS3,
							 SHIP_CITY,
							 SHIP_POSTAL_CODE,
							 PARTY_ID
						from  apps.SIFY_CPQ_LINKS_DETAILS_v@fusion2sfa 
					   where  link_id = '$linkid' order by instance_id desc) where rownum = 1";
		$cpq_order = DB::ExecuteQuery($order_details);
		 if(!empty($cpq_order))
        {
            return ($cpq_order);
        } else {
           $order_details1 = "select BILL_LOCATION, SHIP_LOCATION,BILL_ADDRESS1,BILL_ADDRESS2,BILL_ADDRESS3, BILL_CITY,BILL_POSTAL_CODE, BILL_TO_ID, SHIP_TO_ID,SHIP_ADDRESS1,SHIP_ADDRESS2,SHIP_ADDRESS3, SHIP_CITY,SHIP_POSTAL_CODE,PARTY_ID  from apps.sify_cpq_link_det_om_v@fusion2sfa where link_id ='$linkid'"; 
           $om_order = DB::ExecuteQuery($order_details1);
        }
		
		 if(!empty($om_order))
        {
            return ($om_order);
        } else {
           $order_details2 = "select BILL_LOCATION, SHIP_LOCATION,BILL_ADDRESS1,BILL_ADDRESS2,BILL_ADDRESS3, BILL_CITY,BILL_POSTAL_CODE, BILL_TO_ID, SHIP_TO_ID,SHIP_ADDRESS1,SHIP_ADDRESS2,SHIP_ADDRESS3, SHIP_CITY,SHIP_POSTAL_CODE,PARTY_ID  from apps.SIFY_IB_LINKS_DETAILS_v@fusion2sfa where link_id ='$linkid'"; 
           $ib_order = DB::ExecuteQuery($order_details2);
           return ($ib_order);
        }
		
    }
	//Added By Victor For LinkID validation before upload CSV
	function LinkStatus($linkid)
    {
	   $res = DB::ExecuteQuery("select link_id from apps.SIFY_CPQ_LINKS_DETAILS_v@fusion2sfa  where link_id = '".$linkid."'
		   union
		   select link_id from apps.sify_cpq_link_det_om_v@fusion2sfa where link_id = '".$linkid."'
		   union
		   select link_id from apps.SIFY_IB_LINKS_DETAILS_v@fusion2sfa where link_id = '".$linkid."'");
		   
		   /*$res = DB::ExecuteQuery("select * from SIFY_CPQ_LINKS_DETAIL_MV where link_id = '$linkid'"); Comment by Mani on 2-010=-2019 */
		    /*$res = DB::ExecuteQuery("select * from apps.sify_link_inv_mv@fusion2sfa where link_id = '$linkid'");*/
			
			/*if(empty($res)) {
				$res = DB::ExecuteQuery("select * from apps.sify_cpq_link_det_om_v@fusion2sfa where link_id = '$linkid'");
			}*/
			
		   if(count($res) > 0) { $status = 1; } else { $status = 2; }
		   return $status;
    }
    function FetchBatchList()
    {
        $where = " and IS_vas ='N' ";
        if(!isset($this->UserSession->CPQUserType) || ($this->UserSession->CPQUserType == '2'))
        {
            $where .= " and fs.created_by ='".$this->UserSession->UserLogin."' ";
        }
        $data = DB::ExecuteQuery("select distinct (fs.OPPORTUNITY_ID || '-' || fs.BATCH_ID) as OPPO_ID,fs.hash_key, fs.party_number, fs.opportunity_id, fs.batch_id,fs.party_id, cm.party_name,Created_date,Feasibility_count from Fus_Cpq_Feas_Sel fs
          join fus_osc_cust_master cm on cm.party_number = fs.party_number and cm.party_id = fs.party_id
          join (select max(fcfs.created_on) as Created_date, count(fcfs_id) as Feasibility_count,(fcfs.OPPORTUNITY_ID || '-' || fcfs.BATCH_ID) as BatchId,fcfs.hash_key from Fus_Cpq_Feas_Sel fcfs where status = 'Y' 
          group by (fcfs.OPPORTUNITY_ID || '-' || fcfs.BATCH_ID), fcfs.hash_key) gl  on gl.BatchId = (fs.OPPORTUNITY_ID || '-' || fs.BATCH_ID) and gl.hash_key=fs.hash_key
          WHERE NOT EXISTS
          (SELECT FCFB.BATCH_ID
          FROM FUS_CPQ_FEAS_BATCH FCFB
         WHERE FCFB.BATCH_ID = fs.OPPORTUNITY_ID || '-' || fs.BATCH_ID) $where
         order by Created_date desc");
        echo json_encode($data);
    }
    function GetDCModelList()
    {
        return array("SiteConnect","SiteConnect (MAN)","GlobalSiteConnect","IndiaLocations","GlobalCloudConnect","ExpressConnect","P2P");
    }
    function GetDCLocation($type)
    {
		if($type == 'Connected DC in the Cloud node city'){
			$Data = DB::ExecuteQuery("select SDM_LOCATION,SDM_ID from SIFY_DC_MASTER order by SDM_LOCATION asc");
			return $Data;
		}else{
        $Data = DB::ExecuteQuery("select SDM_LOCATION,SDM_ID from SIFY_DC_MASTER WHERE SDM_TYPE ='$type' order by SDM_LOCATION asc");
        return $Data;
		}
    }
    function GetDCLocationByID($SDM_ID)
    {
        $Data = DB::ExecuteQuery("select SDM_LOCATION from SIFY_DC_MASTER WHERE SDM_ID ='$SDM_ID'");
        return isset($Data[0]["SDM_LOCATION"])?$Data[0]["SDM_LOCATION"]:"";
    }
    function GetDCAddress($id)
    {
        $Data = DB::ExecuteQuery("select SDM_ADDRESS1 as ADDRESS1 ,SDM_ADDRESS2 as ADDRESS2,SDM_ADDRESS3 as ADDRESS3,SDM_CITY as CITY,SDM_PIN as PIN,SDM_LOCATION from SIFY_DC_MASTER  WHERE SDM_ID ='$id'");
        return isset($Data[0])?$Data[0]:array("ADDRESS1"=>"","ADDRESS2"=>"","ADDRESS3"=>"","CITY"=>"","PIN"=>"","SDM_LOCATION"=>"");
    }
    function CreateBatchID($oppo_id)
    { 
        $batch_query = "SELECT NVL(MAX(BATCH_ID),0) + 1 NEXT_BATCH_ID FROM FUS_CPQ_FEAS_SEL FCFS WHERE FCFS.OPPORTUNITY_ID = '$oppo_id'";
        $bres = DB::ExecuteQuery($batch_query);
        return array("batch_id"=>isset($bres[0]["NEXT_BATCH_ID"])?$bres[0]["NEXT_BATCH_ID"]:"1","hash_Key"=>base_convert(microtime(false), 10, 36));
    }
    function CreateVASDC()
    { 
        $party_no = $_REQUEST["PARTY_NUMBER"];
        $DCLocation = $_REQUEST["DC_Location"];
        $DCA = $this->GetDCAddress($DCLocation);
        $bandwidth = $_REQUEST["bandwidth"];
        $Vas_model = $_REQUEST["Vas_model"];
        $oppo_id_str = $_REQUEST["oppo_id"];
        $activity = $_REQUEST["Activity"];
		$link_id = $_REQUEST["link_id"];
        $linkType = $_REQUEST["LinkType"];
        $DC_Types =$_REQUEST["DC_Types"];
		
		$oppos = explode('-', trim($oppo_id_str));
        $oppo_id = $oppos[0];
		$oppo_no = $oppos[1];

		
		if($DC_Types == 'ConnectedDC'){
			 //$DC_Types = 'ETHERNET DROP SPDC';
			 $DC_Types = 'Ethernet Drop - Connected DC';
		}  
		
		//added by tamil t 
		$hub_spoke =$_REQUEST["hub_spoke"];
		
        $batch = $this->CreateBatchID($oppo_id); 
        $this->FCFS->LASTMILE =$DC_Types;
        $this->FCFS->FEASIBILITY_ID = 0;
        $this->FCFS->ACTIVITY = $activity;
        $this->FCFS->PRI_LINK_ID = $link_id;
        $this->FCFS->SHIP_TO_ID = "";
        $this->FCFS->BILL_TO_ID = "";
        $this->FCFS->PARTY_ID = $this->GetOSCPartyID($party_no);
        $this->FCFS->ADDRESS1 = isset($DCA["ADDRESS1"])?$DCA["ADDRESS1"]:'';
        $this->FCFS->ADDRESS2 = isset($DCA["ADDRESS2"])?$DCA["ADDRESS2"]:'';
        $this->FCFS->ADDRESS3 = isset($DCA["ADDRESS3"])?$DCA["ADDRESS3"]:'';
        $this->FCFS->CITY = isset($DCA["CITY"])?$DCA["CITY"]:'';
        $this->FCFS->PIN = isset($DCA["PIN"])?$DCA["PIN"]:'';
        $this->FCFS->BILL_ADDR1 = "";
        $this->FCFS->BILL_ADDR2 = "";
        $this->FCFS->BILL_ADDR3 = "";
        $this->FCFS->BILL_CITY = "";
        $this->FCFS->BILL_PIN = "";
        $this->FCFS->BILL_SITE_CODE = "";
        $this->FCFS->SITECODE = "";
        $this->FCFS->VAS_TYPE =  "Standard";             
        $this->FCFS->BANDWIDTH = $bandwidth.' - Mbps';
        $this->FCFS->LOCAL_BANDWIDTH = '0';
        $this->FCFS->PORT_BW = $bandwidth;
        $this->FCFS->LOCAL_BW = 0;
        $this->FCFS->INTERFACE = ''; 
        $this->FCFS->WSG_TOWER_HEIGHT = '-';
        $this->FCFS->WSG_TOWER_MODEL = '-';
        $this->FCFS->WSG_FIBRE_LENGTH = '0';
        $this->FCFS->WSG_TOWER_TYPE = '-'; 
        $this->FCFS->FIBRE_TOTAL_KM = 0;
        $this->FCFS->FIBRE_TOTAL_OPEX = 0;
        $this->FCFS->FIBRE_TOTAL_CAPEX = 0; 
        $this->FCFS->LL_BSO = '-';
        $this->FCFS->LL_TOTAL_OTC = '';
        $this->FCFS->LL_TOTAL_ARC = ''; 
        $this->FCFS->OPPORTUNITY_ID = $oppo_id;
		$this->FCFS->OPPORTUNITY_NO = $oppo_no;
        $this->FCFS->PARTY_NUMBER = $party_no;
        $this->FCFS->HASH_KEY = $batch["hash_Key"];
        $this->FCFS->BATCH_ID = $batch["batch_id"]; 
        $this->FCFS->STATUS = "Y"; 
        $this->FCFS->MODIFIED_BY = $this->UserSession->UserLogin;
        $this->FCFS->MODIFIED_ON = $this->FCFS->sysDate();  
        $this->FCFS->LINK_TYPE_PRI = ($linkType=="Primary")?1:'0';
        $this->FCFS->LINK_TYPE_SEC = ($linkType=="Secondary")?1:'0';
        $this->FCFS->LINK_TYPE_TERR = ($linkType=="Teritary")?1:'0';
        $this->FCFS->CREATED_BY = $this->UserSession->UserLogin;
        $this->FCFS->CREATED_ON = $this->FCFS->sysDate();
        $this->FCFS->IS_VAS = 'DC';
        $this->FCFS->DC_MODEL = $Vas_model;
        $this->FCFS->DC_LOCATION = isset($DCA["SDM_LOCATION"])?$DCA["SDM_LOCATION"]:'';
		
		//added by tamil t 
		$this->FCFS->HUB_SPOKE = $hub_spoke;
		
		
        $this->FCFS->Insert();   
        $data = array(); 
        $data["party_no"]=$party_no;
        $data["cust_name"] = isset($_REQUEST["cust_name"])?$_REQUEST["cust_name"]:"";
        $data["oppo_id"] = isset($_REQUEST["oppo_id"])?$_REQUEST["oppo_id"]:"";
        $data['feas_raised_from'] = date('d-M-Y',time());
        $data["feas_raised_to"] = date('d-M-Y',time()); 
        $batch_number = bc($oppo_id."-".$batch["batch_id"]);
        $hash_key = $batch["hash_Key"];
        header("Location: batch_result.php?is_vas=DC&hash_key=".$hash_key."&batch_id=".$batch_number."&fresh=".$party_no."&data=".bc(json_encode($data)));
        exit;
    }
	
	// Added by victor
	function GetCityList($type)
    {
       /* $sql = "select  distinct city,state from (
				select a.LOOKUP_CODe as CITY,a.DESCRIPTION as STATE,a.tag as REGION
				FROM APPS.FND_LOOKUP_VALUES@fusion2sfa A where A.LOOKUP_TYPE = 'TAP_CITY' order by a.LOOKUP_CODE) order by city asc"; */
		if($type == 'metro')		
			$sql = "select  distinct city fus_city from (
				select a.LOOKUP_CODe as CITY,a.DESCRIPTION as STATE,a.tag as REGION
				FROM APPS.FND_LOOKUP_VALUES@fusion2sfa A where A.LOOKUP_TYPE = 'TAP_CITY' order by a.LOOKUP_CODE) where upper(city) in ('CHENNAI','BANGALORE','MUMBAI','NAVI MUMBAI','PUNE','HYDERABAD','KOLKATA','NEW DELHI','GURGAON','NOIDA','GREATER NOIDA') order by city asc";
		else if($type == 'all')	
			$sql = "select  distinct city fus_city from (
				select a.LOOKUP_CODe as CITY,a.DESCRIPTION as STATE,a.tag as REGION
				FROM APPS.FND_LOOKUP_VALUES@fusion2sfa A where A.LOOKUP_TYPE = 'TAP_CITY' order by a.LOOKUP_CODE) order by city asc";
		else
			$sql = "select  distinct city fus_city from (
				select a.LOOKUP_CODe as CITY,a.DESCRIPTION as STATE,a.tag as REGION
				FROM APPS.FND_LOOKUP_VALUES@fusion2sfa A where A.LOOKUP_TYPE = 'TAP_CITY' order by a.LOOKUP_CODE) where upper(city)  not in ('CHENNAI','BANGALORE','MUMBAI','NAVI MUMBAI','PUNE','HYDERABAD','KOLKATA','NEW DELHI','GURGAON','NOIDA','GREATER NOIDA') order by city asc";
			//$sql = "select distinct fus_city from fus_city_state_region where upper(fus_city)  not in ('CHENNAI','BANGALORE','MUMBAI','NAVI MUMBAI','PUNE','HYDERABAD','KOLKATA','NEW DELHI','GURGAON','NOIDA','GREATER NOIDA')";
		
		$cities = DB::ExecuteQuery($sql); 
		return $cities;
    }
	
	function CreateVASGCCDC()
    { 
       $party_no = $_REQUEST["PARTY_NUMBER"];
	   //exit;
        $DCLocation = $_REQUEST["DC_Location"];
		if($DCLocation != '') {
        $DCA = $this->GetDCAddress($DCLocation);
		}else{
			$DCA["ADDRESS1"] = $_REQUEST["ADDRESS1"];
			$DCA["ADDRESS2"] = $_REQUEST["ADDRESS2"];
			$DCA["ADDRESS3"] = $_REQUEST["ADDRESS3"];
			if($_REQUEST["DC_Types"] == 'Connected DC in the Cloud node city') {
				$DCA["CITY"] = $_REQUEST["city"];
			}else if($_REQUEST["DC_Types"] == 'Connected site in Cloud node city') {
				$DCA["CITY"] = $_REQUEST["city_all"];
			}else if($_REQUEST["DC_Types"] == 'Connected site Metro City outside Cloud node city') {
				$DCA["CITY"] = $_REQUEST["city_metro"];
			}else {
				$DCA["CITY"] = $_REQUEST["city_non_metro"];
			}
			$DCA["PIN"] = $_REQUEST["pin"];
		}
		if($_REQUEST["DC_Types"] == 'Connected DC in the Cloud node city') {
			$bandwidth = $_REQUEST["bandwidth"];
		}else{
			$bandwidth = $_REQUEST["bandwidth_1"];
		}
		$Vas_model = $_REQUEST["Vas_model"];
        $oppo_id = $_REQUEST["oppo_id"];
        $activity = $_REQUEST["Activity"];
        $linkType = $_REQUEST["LinkType"];
        $DC_Types =$_REQUEST["DC_Types"];
        $batch = $this->CreateBatchID($oppo_id); 
        $this->FCFS->LASTMILE =$DC_Types;
        $this->FCFS->FEASIBILITY_ID = 0;
        $this->FCFS->ACTIVITY = $activity;
        $this->FCFS->PRI_LINK_ID = 0;
        $this->FCFS->SHIP_TO_ID = "";
        $this->FCFS->BILL_TO_ID = "";
        $this->FCFS->PARTY_ID = $this->GetOSCPartyID($party_no);
        $this->FCFS->ADDRESS1 = isset($DCA["ADDRESS1"])?$DCA["ADDRESS1"]:'';
        $this->FCFS->ADDRESS2 = isset($DCA["ADDRESS2"])?$DCA["ADDRESS2"]:'';
        $this->FCFS->ADDRESS3 = isset($DCA["ADDRESS3"])?$DCA["ADDRESS3"]:'';
        $this->FCFS->CITY = isset($DCA["CITY"])?$DCA["CITY"]:'';
        $this->FCFS->PIN = isset($DCA["PIN"])?$DCA["PIN"]:'';
        $this->FCFS->BILL_ADDR1 = "";
        $this->FCFS->BILL_ADDR2 = "";
        $this->FCFS->BILL_ADDR3 = "";
        $this->FCFS->BILL_CITY = "";
        $this->FCFS->BILL_PIN = "";
        $this->FCFS->BILL_SITE_CODE = "";
        $this->FCFS->SITECODE = "";
        $this->FCFS->VAS_TYPE =  "GlobalCloudConnect";             
        $this->FCFS->BANDWIDTH = $bandwidth.' - Mbps';
        $this->FCFS->LOCAL_BANDWIDTH = '0';
        $this->FCFS->PORT_BW = $bandwidth;
        $this->FCFS->LOCAL_BW = 0;
        $this->FCFS->INTERFACE = ''; 
        $this->FCFS->WSG_TOWER_HEIGHT = '-';
        $this->FCFS->WSG_TOWER_MODEL = '-';
        $this->FCFS->WSG_FIBRE_LENGTH = '0';
        $this->FCFS->WSG_TOWER_TYPE = '-'; 
        $this->FCFS->FIBRE_TOTAL_KM = 0;
        $this->FCFS->FIBRE_TOTAL_OPEX = 0;
        $this->FCFS->FIBRE_TOTAL_CAPEX = 0; 
        $this->FCFS->LL_BSO = '-';
        $this->FCFS->LL_TOTAL_OTC = '';
        $this->FCFS->LL_TOTAL_ARC = ''; 
        $this->FCFS->OPPORTUNITY_ID = $oppo_id;
        $this->FCFS->PARTY_NUMBER = $party_no;
        $this->FCFS->HASH_KEY = $batch["hash_Key"];
        $this->FCFS->BATCH_ID = $batch["batch_id"]; 
        $this->FCFS->STATUS = "Y"; 
        $this->FCFS->MODIFIED_BY = $this->UserSession->UserLogin;
        $this->FCFS->MODIFIED_ON = $this->FCFS->sysDate();  
        $this->FCFS->LINK_TYPE_PRI = ($linkType=="Primary")?1:'0';
        $this->FCFS->LINK_TYPE_SEC = ($linkType=="Secondary")?1:'0';
        $this->FCFS->LINK_TYPE_TERR = ($linkType=="Teritary")?1:'0';
        $this->FCFS->CREATED_BY = $this->UserSession->UserLogin;
        $this->FCFS->CREATED_ON = $this->FCFS->sysDate();
        $this->FCFS->IS_VAS = 'DC';
        $this->FCFS->DC_MODEL = $Vas_model;
        $this->FCFS->DC_LOCATION = isset($DCA["SDM_LOCATION"])?$DCA["SDM_LOCATION"]:'';
        $this->FCFS->Insert();   
        $data = array(); 
        $data["party_no"]=$party_no;
        $data["cust_name"] = isset($_REQUEST["cust_name"])?$_REQUEST["cust_name"]:"";
        $data["oppo_id"] = isset($_REQUEST["oppo_id"])?$_REQUEST["oppo_id"]:"";
        $data['feas_raised_from'] = date('d-M-Y',time());
        $data["feas_raised_to"] = date('d-M-Y',time()); 
        $batch_number = bc($oppo_id."-".$batch["batch_id"]);
        $hash_key = $batch["hash_Key"];
        header("Location: batch_result.php?is_vas=DC&hash_key=".$hash_key."&batch_id=".$batch_number."&fresh=".$party_no."&data=".bc(json_encode($data)));
        exit;
    }
	
    function GetActivity()
    {
        return array("New-link","Upgrade","Downgrade","Shift");
    }
	function GetActivityGCC()
    {
        return array("New-link");
    }
    function GetLinktype()
    {
        return array("Primary","Secondary","Tertiary");
    }
    function FetchGroupList()
    {
        $where = '';
        if(!isset($this->UserSession->CPQUserType) || ($this->UserSession->CPQUserType == '2'))
        {
            $where = " where upper(created_by) = upper('".$this->UserSession->UserLogin."') ";
        }
        $data = DB::ExecuteQuery("select *  from FUS_CPQ_FEAS_BATCH fcfB 
    join (select min(fcfb_id) as FCFB_ID, HASH_KEY, sum(cnt) as TotalFeas, count(fcfb_id) as TotalGroup from FUS_CPQ_FEAS_BATCH fcbf group by HASH_KEY) fccb on fccb.FCFB_ID = fcfB.FCFB_ID
    join (select min(fcfs_id) as FCFs_ID, HASH_KEY,IS_VAS from FUS_CPQ_FEAS_SEL fcbf group by HASH_KEY,IS_VAS)  fcfs on fcfs.HASH_KEY = fcfB.Hash_Key
    join (select  DISTINCT FCRC.party_number PARTY_NUMBER,
           FCRC.party_name as CUST_NAME from fus_osc_cust_master FCRC) aps on fcfB.PARTY_NUMBER =  aps.PARTY_NUMBER
         $where  order by fcfB.fcfb_id desc");
        echo json_encode($data);
    }
    function GroupRedirection()
    {
        $hashKey = isset($_REQUEST['hash_key'])?$_REQUEST['hash_key']:'';
        $fcfb_id = isset($_REQUEST['fcfb_id'])?$_REQUEST['fcfb_id']:'';
        $data = DB::ExecuteQuery("select *  from FUS_CPQ_FEAS_BATCH fcfB 
    join (select min(fcfb_id) as FCFB_ID, HASH_KEY, sum(cnt) as TotalFeas, count(fcfb_id) as TotalGroup from FUS_CPQ_FEAS_BATCH fcbf group by HASH_KEY) fccb on fccb.FCFB_ID = fcfB.FCFB_ID
    join (select min(fcfs_id) as FCFs_ID, HASH_KEY,IS_VAS from FUS_CPQ_FEAS_SEL fcbf group by HASH_KEY,IS_VAS)  fcfs on fcfs.HASH_KEY = fcfB.Hash_Key
    /*join (select  DISTINCT FCRC.FCRC_CUST_ID PARTY_NUMBER,
           FCRC.FCRC_CUST_NAME as CUST_NAME from FUS_CONN_REQ_CUST FCRC) aps on to_char(fcfB.PARTY_NUMBER) = to_char(aps.PARTY_NUMBER)*/ 
    where  (fcfB.HASH_KEY='$hashKey') order by fcfB.fcfb_id desc");
        $datas["party_no"]=isset($data[0]["PARTY_NUMBER"])?$data[0]["PARTY_NUMBER"]:"";
        $datas["cust_name"] = isset($data[0]["CUST_NAME"])?$data[0]["CUST_NAME"]:"";
        $datas["oppo_id"] = isset($data[0]["OPPO_ID"])?$data[0]["OPPO_ID"]:"";
        $hashKey =  isset($data[0]["HASH_KEY"])?$data[0]["HASH_KEY"]:"";
        $IS_VAS =  isset($data[0]["IS_VAS"])?$data[0]["IS_VAS"]:"";
        $BATCH_ID =  isset($data[0]["BATCH_ID"])?$data[0]["BATCH_ID"]:"";
        $datas['feas_raised_from'] = date('d-M-Y',time());
        $datas["feas_raised_to"] = date('d-M-Y',time()); 
        $batch_number = bc($oppo_id."-".$batch["batch_id"]);
        $hash_key = $batch["hash_Key"];
        if($IS_VAS=='N')
        {
           header('Location: batch_result.php?batch_id=' . base64_encode($BATCH_ID) . '&hash_key=' . $hashKey . '&data=' . bc(json_encode($datas))); 
        }else if($IS_VAS =="DC")
        {
            header('Location: batch_result.php?is_vas=DC&batch_id=' . base64_encode($BATCH_ID) . '&hash_key=' . $hashKey . '&data=' . bc(json_encode($datas)));
        }else if($IS_VAS =="Y")
        {
           header('Location: batch_result.php?is_vas=yes&batch_id=' . base64_encode($BATCH_ID) . '&hash_key=' . $hashKey . '&data=' . bc(json_encode($datas)));
        }else
        {
            header("Location: groups.php");
        }
        exit;
    }
    function checkGroupstatus()
    {
        $hashKey = isset($_REQUEST['hash_key'])?$_REQUEST['hash_key']:'';
        $data = DB::ExecuteQuery("select sum(case when status is null then 1 else 0 end) avi,sum(case when status ='L' then 1 else 0 end) loc,sum(case when status ='C' then 1 else 0 end) comp, HASH_KEY from FUS_CPQ_FEAS_BATCH where HASH_KEY='$hashKey' and cnt not in(0) group by HASH_KEY  ");
        return isset($data[0])?$data[0]:array("AVI"=>0,"LOC"=>0,"COMP"=>'0');
    }
    function UpdateBandwidth()
    {
        $hashKey = isset($_REQUEST['hash_key'])?$_REQUEST['hash_key']:'';
        $BW_FCFS = isset($_REQUEST['BW_FCFS'])?$_REQUEST['BW_FCFS']:array();
        foreach($BW_FCFS as $k=>$BW)
        {
            $data["BANDWIDTH"] = $BW .' - Mbps';
            $data["PORT_BW"] = $BW ;
            $this->FCFS->UpdateRecord($data,$data,"FCFS_ID='".$k."'");
        }
        $FCFB_REC = DB::ExecuteQuery("select FCFB_ID from FUS_CPQ_FEAS_BATCH where HASH_KEY='$hashKey' and status is null");
		if(count($FCFB_REC) > 0 ) {
			foreach ($FCFB_REC as $REC)
			{
				DB::ExecuteNonQuery("delete from fus_cpq_feas_batch_list where fcfb_id='".$REC["FCFB_ID"]."'");
			}
			DB::ExecuteNonQuery("delete from FUS_CPQ_FEAS_BATCH where HASH_KEY='$hashKey'");
		}
    }
	
	function DCPointPoint()
    {
        $s1 = isset($_REQUEST['sourceDCPP'])?$_REQUEST['sourceDCPP']:'';
		$s2 = isset($_REQUEST['s-series_no'])?$_REQUEST['s-series_no']:'';
		
		$s1_bw_qry = DB::ExecuteQuery("select * from FUS_CPQ_FEAS_BATCH where ref_id = '".$s1."' and status is null");
		$s2_bw_qry = DB::ExecuteQuery("select * from FUS_CPQ_FEAS_BATCH where ref_id = '".$s2."' and status is null");
		$s1_bw = (count($s1_bw_qry) > 0)?$s1_bw_qry[0]['BANDWIDTH']:'';
		$s2_bw = (count($s2_bw_qry) > 0)?$s2_bw_qry[0]['BANDWIDTH']:'';
		
		$s1_Oppo = (count($s1_bw_qry) > 0)?$s1_bw_qry[0]['OPPO_ID']:'';
		$s2_Oppo = (count($s2_bw_qry) > 0)?$s2_bw_qry[0]['OPPO_ID']:'';
		//$s1_fcfb_id = (count($s1_bw_qry) > 0)?$s1_bw_qry[0]['FCFB_ID']:'';
		//$s2_fcfb_id = (count($s2_bw_qry) > 0)?$s2_bw_qry[0]['FCFB_ID']:'';
		
		
		$s1_count = (count($s1_bw_qry) > 0)?$s1_bw_qry[0]['CNT']:'';
		$s2_count = (count($s2_bw_qry) > 0)?$s2_bw_qry[0]['CNT']:'';

		$address1qry = DB::ExecuteQuery("select s.address1 || ',' || s.address2 || ',' || s.address3 || ','||s.city as address,s.status,s.is_vas,s.dc_model from FUS_CPQ_FEAS_BATCH_LIST l,fus_cpq_feas_sel s where l.ref_id = '".$s1."' and l.fcfs_id = s.fcfs_id");
		$address2qry = DB::ExecuteQuery("select s.address1 || ',' || s.address2 || ',' || s.address3 || ','||s.city as address,s.status,s.is_vas,s.dc_model  from FUS_CPQ_FEAS_BATCH_LIST l,fus_cpq_feas_sel s where l.ref_id = '".$s2."' and l.fcfs_id = s.fcfs_id");

		$address1 = (count($address1qry) > 0)?$address1qry[0]['ADDRESS']:'';
		$address2 = (count($address2qry) > 0)?$address2qry[0]['ADDRESS']:'';
		$sel_status1 = (count($address1qry) > 0)?$address1qry[0]['STATUS']:'';
		$sel_status2 = (count($address2qry) > 0)?$address2qry[0]['STATUS']:'';
		$is_vas1 = (count($address1qry) > 0)?$address1qry[0]['IS_VAS']:'';
		$is_vas2 = (count($address2qry) > 0)?$address2qry[0]['IS_VAS']:'';
		$dc_model1 = ($address1qry[0]['DC_MODEL'] != null)?$address1qry[0]['DC_MODEL']:'';
		$dc_model2 = ($address2qry[0]['DC_MODEL'])?$address2qry[0]['DC_MODEL']:'';
		
		/*if($s1_count == 1 && $s2_count == 1 && $s1_bw == $s2_bw && $s1_Oppo == $s2_Oppo && $sel_status1 == 'Y' && $sel_status2 == 'Y' && $is_vas1 == 'DC' && $is_vas2 == 'DC' && $dc_model1 == 'P2P' && $dc_model2 == 'P2P') {
			$status = 1;
		} else {
			$status = 2;
		}*/
		$status = 1;
		$res = array('status'=>$status,'address1'=>$address1,'address2'=>$address2,'dc_model'=>$dc_model2);
		return $res;
    }
	
	function genPPList()
    {	
        $s1 = isset($_REQUEST['sourceDCPP'])?$_REQUEST['sourceDCPP']:'';
		//$fcfs = isset($_REQUEST['base_id'])?substr($_REQUEST['base_id'],-4):'';
		$s1_bw_qry = DB::ExecuteQuery("select * from FUS_CPQ_FEAS_BATCH where ref_id = '".$s1."' and status is null order by ref_id");
		$s1_bw = (count($s1_bw_qry) > 0)?$s1_bw_qry[0]['BANDWIDTH']:'';
		$s1_fcfb_id = (count($s1_bw_qry) > 0)?$s1_bw_qry[0]['FCFB_ID']:'';
		$res = DB::ExecuteQuery("select b.ref_id,b.fcfb_id from FUS_CPQ_FEAS_BATCH_LIST l,FUS_CPQ_FEAS_SEL s,FUS_CPQ_FEAS_BATCH b where s.fcfs_id = l.fcfs_id /*and s.dc_model = 'P2P'*/ and b.fcfb_id = l.fcfb_id and trunc(s.created_on) >= '01-SEP-22' and b.cnt = 1 /*and b.bandwidth = '".$s1_bw."'*/ and b.fcfb_id != '".$s1_fcfb_id."'  order by ref_id");
		return $res;
    }
	function checkPointtoPoint()
    {	
        $s1 = isset($_REQUEST['sourceDCPP'])?$_REQUEST['sourceDCPP']:'';
		$address1qry = DB::ExecuteQuery("select s.dc_model from FUS_CPQ_FEAS_BATCH_LIST l,fus_cpq_feas_sel s where l.ref_id = '".$s1."' and l.fcfs_id = s.fcfs_id");
		$dc_model1 = ($address1qry[0]['DC_MODEL'] != null)?$address1qry[0]['DC_MODEL']:'';
		$res = array('dc_model'=>$dc_model1);
		return $res;
    }
	
	function PointToPointDC()
    {
        $batchList = isset($_POST["base_id"])?$_POST["base_id"]:array();        
        $Details = DB::ExecuteQuery("select fus_cpq_feas_p2p_seq.nextval as CURRENTVAL from dual");
        echo $P2PNo = isset($Details[0]["CURRENTVAL"])?($Details[0]["CURRENTVAL"]):"1";
        $fcfp = new FUS_CPQ_FEAS_P2P();
        $fcfp->FCFP_BATCH = "P2P-".$P2PNo;
        $fcfp->FCFP_CREATED_BY = $this->UserSession->UserLogin;
        $fcfp->FCFP_CREATED_TON = $fcfp->sysDate();
        $fcfp->FCFP_UPDATED_BY = $this->UserSession->UserLogin;
        $fcfp->FCFP_UPDATED_ON = $fcfp->sysDate();
        $fcfp->FCFP_STATUS = 'Y';
        $ref = $fcfp->Insert();
        $P2P = isset($_POST["P2POptionDC"])?$_POST["P2POptionDC"]:'';   
		$s1 = isset($_REQUEST['sourceDCPP'])?$_REQUEST['sourceDCPP'] :'';
		$s2 = isset($_REQUEST['s-series_no'])?$_REQUEST['s-series_no']:'';
		$hashKey = isset($_REQUEST['hash_key'])?$_REQUEST['hash_key']:'';

		$sels1qry = DB::ExecuteQuery("select s.* from FUS_CPQ_FEAS_BATCH_LIST l,fus_cpq_feas_sel s where l.ref_id = '".$s1."' and l.fcfs_id = s.fcfs_id");
		$sels2qry = DB::ExecuteQuery("select s.* from FUS_CPQ_FEAS_BATCH_LIST l,fus_cpq_feas_sel s where l.ref_id = '".$s2."' and l.fcfs_id = s.fcfs_id");
		$sel_batch_id1 = (count($sels1qry) > 0)?$sels1qry[0]['BATCH_ID']:'';
		$sel_batch_id2 = (count($sels2qry) > 0)?$sels2qry[0]['BATCH_ID']:'';
		$sel_fcfs_id1 = (count($sels1qry) > 0)?$sels1qry[0]['FCFS_ID']:'';
		$sel_fcfs_id2 = (count($sels2qry) > 0)?$sels2qry[0]['FCFS_ID']:'';
		$s2_bw_qry = DB::ExecuteQuery("select * from FUS_CPQ_FEAS_BATCH where ref_id = '".$s2."'");
		$oppo_id  = (count($s2_bw_qry) > 0)?$s2_bw_qry[0]['OPPO_ID']:'';

	    if($ref !="")
       {
                if($P2P == 1) {$s1_pointA = 'Y';$s2_pointA = 'N'; $bat_id = $sel_batch_id1; $batch_id = $oppo_id.'-'.$sel_batch_id1;} 
			    if($P2P == 2){$s1_pointA = 'N';$s2_pointA = 'Y'; $bat_id = $sel_batch_id2; $batch_id = $oppo_id.'-'.$sel_batch_id1;}
				$updSelQry = DB::ExecuteNonQuery("update FUS_CPQ_FEAS_SEL s set s.batch_id = '".$bat_id."',s.opportunity_id='".$oppo_id."',s.hash_key='".$hashKey."' where s.fcfs_id in ('".$sel_fcfs_id1."','".$sel_fcfs_id2."')");
				$updBatchQry = DB::ExecuteNonQuery("update FUS_CPQ_FEAS_BATCH b set b.batch_id = '".$batch_id."',b.oppo_id='".$oppo_id."',b.hash_key='".$hashKey."' where b.ref_id in ('".$s1."','".$s2."')");
				$updBLQry = DB::ExecuteNonQuery("update FUS_CPQ_FEAS_BATCH_LIST l set l.batch_id='".$batch_id."',l.fcfp_id='".$ref."',l.fcfb_status = 'Y', l.fcfb_point_a = '".$s1_pointA."' where l.ref_id='".$s1."'");
				$updBLQry1 = DB::ExecuteNonQuery("update FUS_CPQ_FEAS_BATCH_LIST l set l.batch_id='".$batch_id."',l.fcfp_id='".$ref."',l.fcfb_status = 'Y', l.fcfb_point_a = '".$s2_pointA."' where l.ref_id='".$s2."'");
        } 
    }
	
	
    function removeCharacters(&$Result)
    { 
        foreach($Result as $k => $v )
        {
            if(is_array($v))
            {
                array_walk_recursive($v, 'removeSpecialChar');
                $Result[$k] = $v;
            }else
            {
                $Result[$k] = preg_replace('/[^A-Za-z0-9  \.\-\= \,\:\;\/\_\&\#\[\] ]/','',$v); 
            }
        }
    }
	function allowString($result)
	{
		$result  = preg_replace('/[^A-Za-z0-9 \.\-\= \,\:\;\/\_\&\#\[\] ]/','',$result); 
		return $result;
    }
    function allowInteger($result)
    {
        return preg_replace('/[^0-9]/','',$result); 
    }
	function oracleSingleQuotes($result)
	{
		return preg_replace('/\'/','\'\'',$result);
	}
} 
function removeSpecialChar(&$string)
{
   $string  = preg_replace('/[^A-Za-z0-9\(\) \.\-\= \,\:\;\/\_\&\#\[\] ]/','',$string); 
}