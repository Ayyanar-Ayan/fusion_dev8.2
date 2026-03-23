<?php
require(APPPATH.'/libraries/REST_Controller.php');
//REST_Controller
class Feasibility extends REST_Controller {
	
	public function __construct()
    {
        parent::__construct();
        $this->load->model('Feasibility_model');	
		//$this->cpm_db = $this->load->database('cpm', TRUE); 
    }
	
	public function index_post()
    {
		
		$jsonArray = json_decode(file_get_contents('php://input'),true);

		$category = $jsonArray['category'];
		$feas_data = $jsonArray['data'];
		$feas_data['category'] =  $category;		
		$expiredFlag = $jsonArray['data']['expiredFlag'];
		$isPremiumCustomer = $jsonArray['data']['isPremiumCustomer']; 
		
		
		$request_json = json_encode($jsonArray);
		$feas_data['request_json'] =  $request_json; 
		
		
		//feas data km and Mtr text removal 
		if(isset($feas_data['mastHeight'])){			 
			$feas_data['mastHeight'] =  trim(str_replace("Mtr","",$feas_data['mastHeight']));
			$feas_data['mastHeight'] =  trim(str_replace("NaN","",$feas_data['mastHeight']));
		} 
		
		if(isset($feas_data['buildingHeight'])){
			$feas_data['buildingHeight'] =  trim(str_replace("Mtr","",$feas_data['buildingHeight']));
			$feas_data['buildingHeight'] =  trim(str_replace("NaN","",$feas_data['buildingHeight']));
		}
		
		if(isset($feas_data['STP_CableLength'])){
			$feas_data['STP_CableLength'] =  trim(str_replace("Mtr","",$feas_data['STP_CableLength']));
			$feas_data['STP_CableLength'] =  trim(str_replace("NaN","",$feas_data['STP_CableLength']));
		}
		
		if(isset($feas_data['extraFibre'])){
			$feas_data['extraFibre'] =  trim(str_replace("Mtr","",$feas_data['extraFibre']));
			$feas_data['extraFibre'] =  trim(str_replace("NaN","",$feas_data['extraFibre']));
		}
		
		if(isset($feas_data['arialDistanceBstn'])){ 
			$feas_data['arialDistanceBstn'] =  trim(str_replace("km","",$feas_data['arialDistanceBstn'])); 
			$feas_data['arialDistanceBstn'] =  trim(str_replace("NaN","",$feas_data['arialDistanceBstn']));  
		}  


		
		$checkExistSR = $this->Feasibility_model->checkExistFeasibilityID($feas_data['feasibilityID'],"FUS_CONN_FEAS_AUTOCLOSE");
			
		$checkExistFTO = $this->Feasibility_model->checkExistFeasibilityID($feas_data['feasibilityID'],"FUS_CONN_FTO_BB");
		
		$checkExistFtoBFSI = $this->Feasibility_model->checkExistFeasibilityID($feas_data['feasibilityID'],"FUS_CONN_FTO_BB_BFSI");
		
		if(trim($category) != '' &&  count($feas_data) != 0){
			
			//checking Lepton error 
			if((strtolower($category) == 'non feasible') && (isset($feas_data['reason_nonFeasibility']) && strtolower($feas_data['reason_nonFeasibility']) == 'lepton error')){
				
				$this->Feasibility_model->lepton_error($feas_data['feasibilityID']);
				// $this->Feasibility_model->checkDSP($feas_data);
				
				$data = array('status'=> 'true','msg'=>'Success','error_msg'=> 'null','result'=> $jsonArray); 
				$this->response($data, REST_Controller::HTTP_OK); 
				
			} else if(array_key_exists("isL2SurveyTicketCreated",$feas_data) && $feas_data['isL2SurveyTicketCreated'] == 'YES'){ 
				
					if(count($checkExistFtoBFSI) == 0){
						
						$this->bfsi_insertFeas($feas_data, $category); 
						
						$checkExistFID = $this->Feasibility_model->checkExistFeasibilityID($feas_data['feasibilityID'],"FUS_CONN_FTO_BB_BFSI");
						// $this->Feasibility_model->checkDSP($feas_data);
						
						if(count($checkExistFID) > 0){  
							//$this->Feasibility_model->feas_close($feas_data['feasibilityID']);  
							$data = array('status'=> 'true','msg'=>'L2 Successfully created','error_msg'=> 'null','result'=> $jsonArray);
							$this->response($data, REST_Controller::HTTP_OK);
						} else {
							$data = array('status'=> 'false','error_msg'=> 'L2 is not created. Already L2 created.'); 
							$this->response($data, REST_Controller::HTTP_NOT_FOUND); 
						}
					}
				
			} else if($expiredFlag === true){
				
				// 1. Expired case - SR Table
				if(count($checkExistSR) > 0){
					$this->Feasibility_model->disable_feasibility_sr($feas_data['feasibilityID']);
					$this->insertFeas($feas_data, $category); 
				} else { 
					$this->insertFeas($feas_data, $category);
				}
				
				// 2. Expired case - FTO BB Table
				if(count($checkExistFTO) > 0){
					$this->Feasibility_model->disable_feasibility_fto($feas_data['feasibilityID']);
					$this->fto_insertFeas($feas_data, $category);
					// $this->Feasibility_model->checkDSP($feas_data);
				} else { 
					$this->fto_insertFeas($feas_data, $category);
					// $this->Feasibility_model->checkDSP($feas_data);
				}
				$checkFeasibilityExist = $this->Feasibility_model->checkExistFeasibilityID($feas_data['feasibilityID'],"FUS_CONN_FTO_BB");
				// if(count($checkFeasibilityExist) > 0){
					// 3. update feas closed status in fus_conn_feasibility table
				$this->Feasibility_model->update_closed_status($feas_data, $category);	 
				
				$data = array('status'=> 'true','msg'=>'Success','error_msg'=> 'null','result'=> $jsonArray); 
				$this->response($data, REST_Controller::HTTP_OK);
				// }
				// else {
				// $data = array('status'=> 'false','error_msg'=> 'Insertion failed.'); 
				// $this->response($data, REST_Controller::HTTP_NOT_FOUND); 
				// }
				
				// expiredFlag if condition ends here............			
				
			} else if($isPremiumCustomer == 'YES'){
				
				$upgrade_downgrade = '';
				$isSRTable = $this->Feasibility_model->toDecideTable($feas_data['feasibilityID'], $isPremiumCustomer);		
				
				if($isSRTable == true){
					$closingTable = 'FUS_CONN_FEAS_AUTOCLOSE';					
				} else {
					$closingTable = 'FUS_CONN_FTO_BB';
					$upgrade_downgrade = 'Y';
				}
				
				if(count($checkExistSR) == 0){					
					$this->insertFeas($feas_data, $category); 
				}
				
				$checkProvisionType = $this->Feasibility_model->checkType($feas_data['feasibilityID']);
				// if(array_key_exists("exit",$feas_data)){
					
				// }
				if((count($checkExistFTO) == '' || count($checkExistFTO) == 0) && (array_key_exists("isL2SurveyTicketCreated",$feas_data) && $feas_data['isL2SurveyTicketCreated'] == 'NO'&& ($checkProvisionType == true))){  
				
					$this->fto_insertFeas($feas_data, $category); 
					$this->Feasibility_model->update_closed_status($feas_data, $category);
					// $this->Feasibility_model->checkDSP($feas_data);
				}
				
				if($category == 'Non Feasible' && ((strtolower($feas_data['reason_nonFeasibility']) == 'network not present') || ($upgrade_downgrade == 'Y'))){
					
						if(count($checkExistFTO) == 0){  
							$this->fto_insertFeas($feas_data, $category); 
							$this->Feasibility_model->update_closed_status($feas_data, $category); 
							// $this->Feasibility_model->checkDSP($feas_data);

							$data = array('status'=> 'true','msg'=>'Successfully created','error_msg'=> 'null','result'=> $jsonArray);
							$this->response($data, REST_Controller::HTTP_OK);
						} else {
							$data = array('status'=> 'false','error_msg'=> 'Feasibility is not closed'); 
							$this->response($data, REST_Controller::HTTP_NOT_FOUND);
						} 
					
				} else {
					
					//insert into fus_conn_fto_bb_bfsi
					if(count($checkExistFtoBFSI) == 0){
						
						$this->bfsi_insertFeas($feas_data, $category); 
						
						$checkExistFID = $this->Feasibility_model->checkExistFeasibilityID($feas_data['feasibilityID'],"FUS_CONN_FTO_BB_BFSI");
						
						if(count($checkExistFID) > 0){  
							//$this->Feasibility_model->feas_close($feas_data['feasibilityID']);  
							$data = array('status'=> 'true','msg'=>'Successfully created','error_msg'=> 'null','result'=> $jsonArray);
							$this->response($data, REST_Controller::HTTP_OK);
						} else {
							$data = array('status'=> 'false','error_msg'=> 'Feasibility is not closed'); 
							$this->response($data, REST_Controller::HTTP_NOT_FOUND); 
						}
					} 
					
					
				} 
				
				
				
				
				//
				
				
				
			} else {
				//decide Table
				// $isSRTable = $this->Feasibility_model->toDecideTable($feas_data['feasibilityID']);		
				
				// if($isSRTable == true){
					// $closingTable = 'FUS_CONN_FEAS_AUTOCLOSE';
				// } else {
					// $closingTable = 'FUS_CONN_FTO_BB';
				// }		
				 
				
				if(count($checkExistSR) == 0){ 
					
					$this->insertFeas($feas_data, $category); 
					
					// if($closingTable == 'FUS_CONN_FTO_BB'){
						if(count($checkExistFTO) == 0){
							$this->fto_insertFeas($feas_data, $category); 
							$this->Feasibility_model->update_closed_status($feas_data, $category);
							// $this->Feasibility_model->checkDSP($feas_data);							
						} 
						
					// }
					 
					$checkExistFID = $this->Feasibility_model->checkExistFeasibilityID($feas_data['feasibilityID'],"FUS_CONN_FEAS_AUTOCLOSE");
					
					if(count($checkExistFID) > 0){  
						//$this->Feasibility_model->feas_close($feas_data['feasibilityID']);  
						$data = array('status'=> 'true','msg'=>'Successfully created','error_msg'=> 'null','result'=> $jsonArray);
						$this->response($data, REST_Controller::HTTP_OK);
					} else {
						$data = array('status'=> 'false','error_msg'=> 'Feasibility is not closed'); 
						$this->response($data, REST_Controller::HTTP_NOT_FOUND);
					}
					
					
				} else {  
					
					$data = array('status'=> 'false','error_msg'=> 'Feasibility ID is already exist'); 
					$this->response($data, REST_Controller::HTTP_NOT_FOUND);
				}
			}
		} else {
			$data = array('status'=> 'false','error_msg'=> 'Required inputs not found!'); 
			$this->response($data, REST_Controller::HTTP_NOT_FOUND);
		}	
			    
    }
	

	public function insertFeas($feas_data, $category){
		    if($category == 'Non Feasible'){  
				$this->Feasibility_model->non_feas_close($feas_data);
			}
			else if($category == 'Feasible on Ethernet drop' || $category == 'ETHERNET DROP SIFY BSTN'){  
				$this->Feasibility_model->ethernet_feas_close($feas_data);
			} 
			else if($category == 'Feasible with New AP'){
				$this->Feasibility_model->new_ap_feas_close($feas_data);
			}
			else if($category == 'Feasible with Existing AP'){
				$this->Feasibility_model->exist_ap_feas_close($feas_data);
			} else if($category == 'Feasible-Existing Setup'){
				$this->Feasibility_model->exist_setup_feas_close($feas_data);
			}
	}
	
	
	
	public function fto_insertFeas($feas_data, $category){
		    if($category == 'Non Feasible'){  
				$this->Feasibility_model->non_feas_close_fto($feas_data);
			}
			else if($category == 'Feasible on Ethernet drop'|| $category == 'ETHERNET DROP SIFY BSTN'){
				$this->Feasibility_model->ethernet_feas_close_fto($feas_data);
			} 
			else if($category == 'Feasible with New AP'){
				$this->Feasibility_model->new_ap_feas_close_fto($feas_data);
			}
			else if($category == 'Feasible with Existing AP'){
				$this->Feasibility_model->exist_ap_feas_close_fto($feas_data);
			} else if($category == 'Feasible-Existing Setup'){
				$this->Feasibility_model->exist_setup_feas_close_fto($feas_data);
			}

			
	}  
	
	public function bfsi_insertFeas($feas_data, $category){
		    if($category == 'Non Feasible'){  
				$this->Feasibility_model->non_feas_close_bfsi($feas_data);
			}
			else if($category == 'Feasible on Ethernet drop'|| $category == 'ETHERNET DROP SIFY BSTN'){
				$this->Feasibility_model->ethernet_feas_close_bfsi($feas_data);
			} 
			else if($category == 'Feasible with New AP'){
				$this->Feasibility_model->new_ap_feas_close_bfsi($feas_data);
			}
			else if($category == 'Feasible with Existing AP'){
				$this->Feasibility_model->exist_ap_feas_close_bfsi($feas_data);
			} else if($category == 'Feasible-Existing Setup'){
				$this->Feasibility_model->exist_setup_feas_close_bfsi($feas_data);
			}
	}
	
	
	
	/*
	public function updateFeas($feas_data, $FCFB_ID, $category){
		    if($category == 'Non Feasible'){  
				$this->Feasibility_model->non_feas_close_update($feas_data, $FCFB_ID);
			}
			else if($category == 'Feasible on Ethernet drop'){
				$this->Feasibility_model->ethernet_feas_close_update($feas_data, $FCFB_ID);
			} 
			else if($category == 'Feasible with New AP'){
				$this->Feasibility_model->new_ap_feas_close_update($feas_data, $FCFB_ID); 
			}
			else if($category == 'Feasible with Existing AP'){
				$this->Feasibility_model->exist_ap_feas_close_update($feas_data, $FCFB_ID);
			} else if($category == 'Feasible-Existing Setup'){
				$this->Feasibility_model->exist_setup_feas_close_update($feas_data, $FCFB_ID);
			}
	}
	*/
	
	
}