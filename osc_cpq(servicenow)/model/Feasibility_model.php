<?php

defined('BASEPATH') OR exit('No direct script access allowed');
class Feasibility_model extends CI_Model{
	
		public function update_closed_status($fdata, $category){     
			
			if(trim(strtolower($category)) == 'non feasible'){
				
				if($fdata['reason_nonFeasibility'] == 'Network not present'){
					$FCF_STATUS_WIRELESS = 39;
				} else {
					$FCF_STATUS_WIRELESS = 40; 
				} 
				
				$sql = "update fus_conn_feasibility set FCF_FLOW_STATUS=40, FCF_STATUS_WIRELESS=".$FCF_STATUS_WIRELESS.", fcf_updated_on = sysdate, fcf_updated_by = 'fusion.support' where fcf_feasibility_id = '".$fdata['feasibilityID']."' and fcf_status = 'Y'";
				
			} else {
				$sql = "update fus_conn_feasibility set FCF_FLOW_STATUS=40, FCF_STATUS_WIRELESS=40, fcf_updated_on = sysdate, fcf_updated_by = 'fusion.support' where fcf_feasibility_id = '".$fdata['feasibilityID']."' and fcf_status = 'Y'";
			}		 
			
			$query = $this->db->query($sql);   
		}
		
		
		public function lepton_error($fid){
			$sql = "update fus_conn_feasibility set FCF_LEPTON_ERROR = 'Y', fcf_updated_on = sysdate, fcf_updated_by = 'fusion.support' where fcf_feasibility_id = '".$fid."' and fcf_status = 'Y'"; 
			
			$query = $this->db->query($sql);    
		}
		
	
		public function disable_feasibility_sr($fid){
			$sql = "update fus_conn_feas_autoclose set fcfa_status ='N', FCFB_SR_AUTO_REMARKS = 'disabled by Feasibility Automation', fcfa_updated_on = sysdate, fcfa_updated_by = 'fusion.support' where fcf_feasibility_id = '".$fid."' and fcfa_status = 'Y'";
			
			$query = $this->db->query($sql);
		}
		
		public function disable_feasibility_fto($fid){
			$sql = "update fus_conn_fto_bb set fcfb_status ='N', FCFB_SR_AUTO_REMARKS = 'disabled by Feasibility Automation', fcfb_updated_on = sysdate, fcfb_updated_by = 'fusion.support' where fcf_feasibility_id = '".$fid."' and fcfb_status = 'Y'";
			
			$query = $this->db->query($sql);
		}
		
	 
	
		public function checkExistFeasibilityID($fid, $table){

			if($table == 'FUS_CONN_FTO_BB' || $table == 'FUS_CONN_FTO_BB_BFSI'){  
				$sql = "select * from ".$table." where fcf_feasibility_id ='".$fid."' and fcfb_status ='Y'";
			
			} else {
				$sql = "select * from ".$table." where fcf_feasibility_id ='".$fid."' and fcfa_status ='Y'"; 
			}
			
			
			
			$query = $this->db->query($sql);			
			return $query->result_array();
		}
		
		/*
		public function feas_close($fid){
			$sql = "update fus_conn_feasibility set FCF_FLOW_STATUS='40',FCF_STATUS_WIRELESS='40' where fcf_feasibility_id ='".$fid."' and FCF_STATUS = 'Y'";
			$query = $this->db->query($sql);  
		}
		*/
		
		
		// check port band width 
		public function checkPortBW($fid){ 
			$sql = "select fcf_port_bw from fus_conn_feasibility where fcf_feasibility_id = '".$fid."'";
			$query = $this->db->query($sql); 
			return $query->result_array()[0]['FCF_PORT_BW'];
		}
		
		public function toDecideTable($fid, $bfsi=null){
			
			$sql = "select fcf_provision_type, fcf_port_bw,fcf_link_id,upper(fcf_port_bw_type) fcf_port_bw_type from fus_conn_feasibility where fcf_feasibility_id = '".$fid."' and fcf_status = 'Y'";
			$query = $this->db->query($sql); 
			$result = $query->result_array();
			
			
			$FCF_PORT_BW = $result[0]['FCF_PORT_BW'];
			$FCF_PROVISION_TYPE = $result[0]['FCF_PROVISION_TYPE'];
			$FCF_LINK_ID = $result[0]['FCF_LINK_ID'];
			$FCF_PORT_BW_TYPE = $result[0]['FCF_PORT_BW_TYPE']; 
			  
			 
			
			if(($FCF_PROVISION_TYPE == 'Upgrade' || $FCF_PROVISION_TYPE == 'Downgrade') && (($FCF_PORT_BW < 51 && $FCF_PORT_BW_TYPE == 'MBPS') || ($FCF_PORT_BW_TYPE == 'KBPS'))){
				
				// 
				
				$sql_wireless = "select fciw.fciw_c_lat_co, fciw.fciw_c_lng_co
								  from fus_conn_impl fci
								  left join fus_conn_impl_wireless fciw 
									on fciw.fci_id = fci.fci_id
								 where fci_linkid = '".$FCF_LINK_ID."'
                   and fci_active_status = 'Y'";

				$query_wireless = $this->db->query($sql_wireless); 
			    $result_wireless = $query_wireless->result_array();
				
				$FCIW_LAT_CO = $result_wireless[0]['FCIW_C_LAT_CO'];
				$FCIW_LNG_CO = $result_wireless[0]['FCIW_C_LNG_CO']; 
				
				if(count($result_wireless) == 0){
					return true;
				} else {
					if($FCIW_LAT_CO !='' && $FCIW_LNG_CO != ''){
					
						return false; 
					
					
					} else if($bfsi == 'YES'){
						return false;
					} else {
						return true;
					}
				} 
				
				

				   
			} else { 
				return true;
			}
			
		}
		
		// public function checkDSP($fdata){
			// $fid = $fdata['feasibilityID'];
		// $sel_query = DB::ExecuteQuery("select count(*) as count from fus_conn_feasibility where fcf_feasibility_id='".$fdata['feasibilityID']."' and fcf_cust_type='DSP'");
		// $sel_count = $sel_query[0]['COUNT'];
		// if ($sel_count > 0) {
			// $query =DB::select("SELECT fcf_feasibility_id,
                    // CASE 
                        // WHEN y.fcfb_wireless_option = 'Feasible-Existing Setup'                 THEN
                            // 'Feasible'
                        // WHEN y.fcfb_wireless_option =  'Feasible with Existing AP'              THEN
                            // 'Feasible'
                        // WHEN y.fcfb_wireless_option = 'Feasible with New AP'                    THEN
                            // 'Feasible'
                        // WHEN y.fcfb_wireless_option = 'Feasible with Radio upgrade'             THEN
                            // 'Feasible'
                        // WHEN y.fcfb_wireless_option = 'Re Assign'                               THEN
                            // 'Feasible'
                        // WHEN y.fcfb_wireless_option = 'Feasible with Existing AP (Appx Mast)'   THEN
                            // 'Feasible'
                        // WHEN y.fcfb_wireless_option = 'Feasible with New AP (Appx Mast)'        THEN
                            // 'Feasible'
                        // WHEN y.fcfb_wireless_option = 'Feasible'                                THEN
                            // 'Feasible'
                        // WHEN y.fcfb_wireless_option like '%Terrain Obstruction%'                THEN
                            // 'Not Feasible'
                        // WHEN y.fcfb_wireless_option like '%Building / Tree Obstruction%'        THEN
                            // 'Not Feasible'
                        // WHEN y.fcfb_wireless_option = 'Sectors to add / optimize'               THEN
                            // 'Not Feasible'
                        // WHEN y.fcfb_wireless_option = 'Backhaul to upgrade'                     THEN
                            // 'Not Feasible'
                        // WHEN y.fcfb_wireless_option = 'Long Distance'                           THEN
                            // 'Not Feasible'
                        // WHEN y.fcfb_wireless_option = 'High Bandwidth Request'                  THEN
                            // 'Not Feasible'
                        // WHEN y.fcfb_wireless_option = 'Network not present'                     THEN
                            // 'Not Feasible'
                         // WHEN y.fcfb_wireless_option = 'Rejection'                              THEN
                            // 'Not Feasible'  
                    // END WIRELESS_DETAILS,
                    // y.fcfb_wireless_option,
                    // y.fcfb_mast_height,
                    // y.fcfb_mast_type,
                    // y.fcfb_building_height
                    // FROM
                    // fus_conn_fto_bb y 
    
                            // WHERE
                    // y.fcf_feasibility_id IN (
                        // '$fid'
                // )");

			// $result = DB::ExecuteQuery($query);

			// $FCF_FEASIBILITY_ID = $result[0]['fcf_feasibility_id'];
			// $WIRELESS_DETAILS = $result[0]['wireless_details'];
			// $FCFB_MAST_HEIGHT = $result[0]['fcfb_mast_height'];
			// $FCFB_MAST_TYPE = $result[0]['fcfb_mast_type'];
			// $FCFB_BUILDING_HEIGHT = $result[0]['fcfb_building_height'];
			// $FCFB_WIRELESS_OPTION = $result[0]['fcfb_wireless_option'];

			// $weburl = "https://onesify.sifytechnologies.com/onesify/network/common/post_updated_feasibility";
			// $headers = array('Content-Type: application/json');

			// $ch = curl_init();
			// curl_setopt($ch, CURLOPT_URL, $weburl);
			// curl_setopt($ch, CURLOPT_POST, 1);
			// curl_setopt($ch, CURLOPT_FOLLOWLOCATION, 1);
			// curl_setopt($ch, CURLOPT_HEADER, 0);
			// curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
			// curl_setopt($ch, CURLOPT_TIMEOUT, 30);
			// curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
			// curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);

			// define $post_data here
			// $post_data = array(
				// 'fcf_feasibility_id' => $FCF_FEASIBILITY_ID,
				// 'fcfb_wireless_option' => $WIRELESS_DETAILS,
				// 'fcfb_mast_height' => $FCFB_MAST_HEIGHT,
				// 'fcfb_mast_type' => $FCFB_MAST_TYPE,
				// 'fcfb_building_height' => $FCFB_BUILDING_HEIGHT,
				// 'fcfb_cxm_feasibility_status' => $FCFB_WIRELESS_OPTIONS,
				// 'fcf_date_time' => date("d-m-y h:i:s")
			// );
			
			// $jsonData = json_encode($post_data);
			// if (!$jsonData) {
				// echo "JSON encoding failed.";
				// exit;
			// }

			// curl_setopt($ch, CURLOPT_POSTFIELDS, $jsonData);
			// $result = curl_exec($ch);
			// $err = curl_error($ch);
			// $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
			// curl_close($ch);

			// if ($err) {
				// echo "cURL Error #:" . $err;
				// exit;
			// }

			// $response = json_decode($result, true);
			// $api_status = isset($response['status']) ? $response['status'] : null;
			// $api_message = isset($response['message']) ? $response['message'] : null;
			// $apiMessage = str_replace("'", '', is_string($api_message) ? $api_message : '');

			// $insertquery = "INSERT INTO fus_conn_impl_api_disconn
				// (fus_link_id, FUS_DIS_STATUS, FUS_DISCONNECTION_TYPE, FUS_ID, FUS_DIS_API_MESSAGE, FUS_CRONE_DATE)
				// VALUES (
					// '" . $FCF_FEASIBILITY_ID . "',
					// '" . $api_status . "',
					// 'DSP',
					// fus_conn_impl_api_disconn_seq.nextval,
					// '" . $apiMessage . "',
					// sysdate
				// )";
			// $insresult = DB::insert($insertquery);
	// }
		// }
		
		//insert SR NOW TABLE################
		public function checkType($fid){
			$sql = "select fcf_provision_type from fus_conn_feasibility where fcf_feasibility_id = '".$fid."' and fcf_status = 'Y'";
			$query = $this->db->query($sql); 
			$result = $query->result_array();
			$FCF_PROVISION_TYPE = $result[0]['FCF_PROVISION_TYPE'];
			if(strtoupper($FCF_PROVISION_TYPE) == 'UPGRADE' || strtoupper($FCF_PROVISION_TYPE) == 'DOWNGRADE' || strtoupper($FCF_PROVISION_TYPE) == 'LASTMILE-UPGRADE'|| strtoupper($FCF_PROVISION_TYPE) == 'LASTMILE-DOWNGRADE'){
				return true;
			}
			else{
				return false;
			}
			
		}
		//Feasibility Close Query
		public function new_ap_feas_close($data){
			
			if(!isset($data['AP_Model'])){
				$data['AP_Model'] = ''; 
			}
			if(!isset($data['SU_Model'])){
				$data['SU_Model'] = ''; 
			}
			
			
			 $sql = "insert into FUS_CONN_FEAS_AUTOCLOSE(
						fcfa_id,
						fcfa_wireless_option,
						fcfa_mast_height,
						fcfa_mast_type,
						fcfa_mast_model,
						fcfa_building_height,
						fcfa_stp_length,
						fcfa_fibre_length,
						fcfa_bstn_name,
						fcfa_azimuth_angle,
						fcfa_air_distance,
						fcfa_status,
						fcf_feasibility_id,
						fcfa_bstn_id,
						fcfa_ap_topo,
					    fcfa_ap_model,
					    fcfa_ap_ant,
						fcfa_su_model,
						fcfa_su_ant,
						fcfa_pop_bstn,
						fcfa_sector,
						fcfa_lat_dec,
						fcfa_lng_dec,
						fcfa_sector_remarks,
						fcfa_sr_no,
						fcfa_created_by,
						fcfa_created_on,
						request
						) values(
						
						FUS_CONN_FEAS_AUTOCLOSE_seq.nextval,
						'".$data['category']."',						
						'".$data['mastHeight']."',
						'".$data['mastType']."',
						'".$data['mastModel']."',
						'".$data['buildingHeight']."',
						'".$data['STP_CableLength']."',
						'".$data['extraFibre']."',
						'".$data['bstnName']."',
						'".$data['bstnAzimuth']."',
						'".$data['arialDistanceBstn']."',
						'Y',
						'".$data['feasibilityID']."',
						'".$data['bstnID']."',
						'".$data['AP_Topology']."',
						'".$data['AP_Model']."',
						'".$data['AP_Antenna']."',
						'".$data['SU_Model']."',
						'".$data['SU_Antenna']."',
						'".$data['bstnBWAvailability']."',
						'".$data['sectorAvailability']."',
						'".$data['Latitude']."',
						'".$data['Longitude']."',
						'".$data['Remarks']."',
						'".$data['sr_number']."',
						'fusion.support',
						sysdate,
						'".$data['request_json']."'
						)";
			//die;
			$query = $this->db->query($sql);
			return TRUE;
			
				
			
		}
		 
		//Non Feasible close
		public function non_feas_close($data){
			
			if($data['reason_nonFeasibility'] == "Can't add sector"){
				$data['reason_nonFeasibility'] = "Sectors to add / optimize";
				$data['request_json'] = str_replace("Can't add sector","Can''t add sector",$data['request_json']);
			}
			
			$sql = "insert into FUS_CONN_FEAS_AUTOCLOSE(
						fcfa_id,
						fcfa_wireless_option,
						fcfa_mast_height,
						fcfa_mast_type,
						fcfa_mast_model,
						fcfa_building_height,
						fcfa_bstn_name,
						fcfa_azimuth_angle,
						fcfa_air_distance,
						fcfa_status,
						fcf_feasibility_id,
						fcfa_bstn_id,
						fcfa_nf_question5,
						fcfa_nb_remarks,
						fcfa_lat_dec,
						fcfa_lng_dec,
						fcfa_sr_no,
						fcfa_created_by,
						fcfa_created_on,
						request
						) values(
						
						FUS_CONN_FEAS_AUTOCLOSE_seq.nextval,
						'".$data['reason_nonFeasibility']."',			
						'".$data['mastHeight']."',
						'".$data['mastType']."',
						'".$data['mastModel']."',
						'".$data['buildingHeight']."',					
						'".$data['bstnName']."',
						'".$data['bstnAzimuth']."',
						'".$data['arialDistanceBstn']."',
						'Y',
						'".$data['feasibilityID']."',
						'".$data['bstnID']."',
						'".$data['reason_nonFeasibility']."',
						'".$data['Remarks']."',
						'".$data['Latitude']."',
						'".$data['Longitude']."',
						'".$data['sr_number']."',
						'fusion.support',
						sysdate,
						'".$data['request_json']."'
						)"; 
			
			$query = $this->db->query($sql);
			return TRUE;
			
			 

		}
		
		
		// Feasible on Ethernet drop
		public function ethernet_feas_close($data){
			$sql = "insert into FUS_CONN_FEAS_AUTOCLOSE(
						fcfa_id,
						fcfa_wireless_option,						
						fcfa_building_height,
						fcfa_stp_length,
						fcfa_fibre_length,
						fcfa_bstn_name,						
						fcfa_status,
						fcf_feasibility_id,
						fcfa_bstn_id,
						fcfa_pop_bstn,					
						fcfa_lat_dec,
						fcfa_lng_dec,
						fcfa_sr_no,
						fcfa_created_by,
						fcfa_created_on,
						request
						) values(						
						FUS_CONN_FEAS_AUTOCLOSE_seq.nextval,
						'".$data['category']."',
						'".$data['buildingHeight']."',
						'".$data['STP_CableLength']."',
						'".$data['extraFibre']."',
						'".$data['bstnName']."',						
						'Y',
						'".$data['feasibilityID']."',
						'".$data['bstnID']."',
						'".$data['bstnBWAvailability']."',
						'".$data['Latitude']."',
						'".$data['Longitude']."',
						'".$data['sr_number']."',
						'fusion.support',
						sysdate,
						'".$data['request_json']."'
						)";
			
			$query = $this->db->query($sql);
			return TRUE;
			
			/*
			"Remarks": "Closed under Feasible on Ethernet Drop"
			*/
			
			
		}
		
		
		// Feasibility with Existing AP
		public function exist_ap_feas_close($data){
			
			$sql = "insert into FUS_CONN_FEAS_AUTOCLOSE(
						fcfa_id,
						fcfa_wireless_option,
						fcfa_mast_height,
						fcfa_mast_type,
						fcfa_mast_model,
						fcfa_building_height,
						fcfa_stp_length,
						fcfa_fibre_length,
						fcfa_bstn_name,
						fcfa_azimuth_angle,
						fcfa_air_distance,
						fcfa_status,
						fcf_feasibility_id,
						fcfa_bstn_id,
						fcfa_ap_ip,
						fcfa_ap_topo,
					    fcfa_ap_model,
					    fcfa_ap_ant,
						fcfa_su_model,
						fcfa_su_ant,
						fcfa_pop_bstn,
						fcfa_sector,
						fcfa_lat_dec,
						fcfa_lng_dec,
						fcfa_sector_remarks,
						fcfa_sr_no,
						fcfa_created_by,
						fcfa_created_on,
						request
						) values(
						
						FUS_CONN_FEAS_AUTOCLOSE_seq.nextval,
						'".$data['category']."',						
						'".$data['mastHeight']."',
						'".$data['mastType']."',
						'".$data['mastModel']."',
						'".$data['buildingHeight']."',
						'".$data['STP_CableLength']."',
						'".$data['extraFibre']."',
						'".$data['bstnName']."',
						'".$data['bstnAzimuth']."',
						'".$data['arialDistanceBstn']."',
						'Y',
						'".$data['feasibilityID']."',
						'".$data['bstnID']."',
						'".$data['AP_IP']."',
						'".$data['AP_Topology']."',
						'".$data['AP_Model']."',
						'".$data['AP_Antenna']."',
						'".$data['SU_Model']."',
						'".$data['SU_Antenna']."',
						'".$data['bstnBWAvailability']."',
						'".$data['sectorAvailability']."',
						'".$data['Latitude']."',
						'".$data['Longitude']."',
						'".$data['Remarks']."',
						'".$data['sr_number']."',
						'fusion.support',
						sysdate,
						'".$data['request_json']."'
						)";
			
			$query = $this->db->query($sql);
			return TRUE;
			
			
			
		}
		
		
		
		// Feasible-Existing Setup
		public function exist_setup_feas_close($data){ 
			
			$data['AP_IP']              = isset($data['AP_IP']) ? $data['AP_IP']: '';
			$data['AP_Topology']        = isset($data['AP_Topology']) ? $data['AP_Topology']: '';
			$data['AP_Model']           = isset($data['AP_Model']) ? $data['AP_Model']: '';
			$data['AP_Antenna']         = isset($data['AP_Antenna']) ? $data['AP_Antenna']: '';
			$data['SU_Model']           = isset($data['SU_Model']) ? $data['SU_Model']: '';
			$data['SU_Antenna']         = isset($data['SU_Antenna']) ? $data['SU_Antenna']: '';
			$data['SU_IP']              = isset($data['SU_IP']) ? $data['SU_IP']: '';
			$data['existingMast']       = isset($data['existingMast']) ? $data['existingMast']: '';
			$data['bstnBWAvailability'] = isset($data['bstnBWAvailability']) ? $data['bstnBWAvailability']: '';
			$data['sectorAvailability'] = isset($data['sectorAvailability']) ? $data['sectorAvailability']: '';
			$data['Remarks']            = isset($data['Remarks']) ? $data['Remarks']: '';

			$sql = "insert into FUS_CONN_FEAS_AUTOCLOSE(
						fcfa_id,
						fcfa_wireless_option,
						fcfa_status,
						fcf_feasibility_id,					
						fcfa_ap_ip,
						fcfa_ap_topo,
					    fcfa_ap_model,
					    fcfa_ap_ant,
						fcfa_su_model,
						fcfa_su_ant,
						fcfa_su_ip_upgrade,
						fcfa_mast_type,
						fcfa_pop_bstn,
						fcfa_sector,
						fcfa_sector_remarks,
						fcfa_sr_no,
						fcfa_created_by,
						fcfa_created_on,
						request
						) values(
						
						FUS_CONN_FEAS_AUTOCLOSE_seq.nextval,
						'".$data['category']."',					
						'Y',
						'".$data['feasibilityID']."',						
						'".$data['AP_IP']."',
						'".$data['AP_Topology']."',
						'".$data['AP_Model']."',
						'".$data['AP_Antenna']."',
						'".$data['SU_Model']."',
						'".$data['SU_Antenna']."',
						'".$data['SU_IP']."',
						'".$data['existingMast']."',
						'".$data['bstnBWAvailability']."',
						'".$data['sectorAvailability']."',
						'".$data['Remarks']."',
						'".$data['sr_number']."',
						'fusion.support',
						sysdate,
						'".$data['request_json']."'
						)";
			//die;
			$query = $this->db->query($sql);
			return TRUE;
				
			
		}
		
		
		
		
		
		//insert Queries FTO BB ###############
	
		
		//Feasibility Close Query
		public function new_ap_feas_close_fto($data){
			
			if(!isset($data['AP_Model'])){
				$data['AP_Model'] = ''; 
			}
			if(!isset($data['SU_Model'])){
				$data['SU_Model'] = ''; 
			}
			$getMax = "SELECT MAX(fcfb_id) + 1 AS next_value FROM FUS_CONN_FTO_BB_L2"; 
			$query = $this->db->query($getMax);
			$result = $query->result_array();
			
			
			$maxVal = $result[0]['NEXT_VALUE'];
			$sql = "insert into FUS_CONN_FTO_BB_L2(
						fcfb_id,
						fcfb_wireless_option,
						fcfb_mast_height,
						fcfb_mast_type,
						fcfb_mast_model,
						fcfb_building_height,
						fcfb_stp_length,
						fcfb_fibre_length,
						fcfb_bstn_name,
						fcfb_azimuth_angle,
						fcfb_air_distance,
						fcfb_status,
						fcf_feasibility_id,
						fcfb_bstn_id,
						fcfb_ap_topo,
					    fcfb_ap_model,
					    fcfb_ap_ant,
						fcfb_su_model,
						fcfb_su_ant,
						fcfb_pop_bstn,
						fcfb_sector,
						fcfb_lat_dec,
						fcfb_lng_dec,
						fcfb_sector_remarks,
						fcfb_sr_no,
						fcfb_created_by, 
						fcfb_created_on
						) values(
						
						'".$maxVal."',
						'".$data['category']."',						
						'".$data['mastHeight']."',
						'".$data['mastType']."',
						'".$data['mastModel']."',
						'".$data['buildingHeight']."',
						'".$data['STP_CableLength']."',
						'".$data['extraFibre']."',
						'".$data['bstnName']."',
						'".$data['bstnAzimuth']."',
						'".$data['arialDistanceBstn']."',
						'Y',
						'".$data['feasibilityID']."',
						'".$data['bstnID']."',
						'".$data['AP_Topology']."',
						'".$data['AP_Model']."',
						'".$data['AP_Antenna']."',
						'".$data['SU_Model']."',
						'".$data['SU_Antenna']."',
						'".$data['bstnBWAvailability']."',
						'".$data['sectorAvailability']."',
						'".$data['Latitude']."',
						'".$data['Longitude']."',
						'".$data['Remarks']."',
						'".$data['sr_number']."',
						'fusion.support',
						sysdate
						)";
			
			$query = $this->db->query($sql);

			//========================================//
				$this->DSP_System_Closure_Wireless($data['feasibilityID']);
			//========================================//			

			return TRUE;
			
				
			
		}
		 
		//Non Feasible close
		public function non_feas_close_fto($data){
			if($data['reason_nonFeasibility'] == "Can't add sector"){
				$data['reason_nonFeasibility'] = "Sectors to add / optimize";
				$data['request_json'] = str_replace("Can't add sector","Can''t add sector",$data['request_json']);
			}
			$getMax = "SELECT MAX(fcfb_id) + 1 AS next_value FROM FUS_CONN_FTO_BB_L2"; 
			$query = $this->db->query($getMax);
			$result = $query->result_array();
			
			
			$maxVal = $result[0]['NEXT_VALUE'];
			$sql = "insert into FUS_CONN_FTO_BB_L2(
						fcfb_id,
						fcfb_wireless_option,
						fcfb_mast_height,
						fcfb_mast_type,
						fcfb_mast_model,
						fcfb_building_height,
						fcfb_bstn_name,
						fcfb_azimuth_angle,
						fcfb_air_distance,
						fcfb_status,
						fcf_feasibility_id,
						fcfb_bstn_id,
						fcfb_nf_question5,
						fcfb_nb_remarks,
						fcfb_lat_dec,
						fcfb_lng_dec,
						fcfb_sr_no,
						fcfb_created_by, 
						fcfb_created_on						
						) values(
						
						'".$maxVal."',
						'".$data['reason_nonFeasibility']."',			
						'".$data['mastHeight']."',
						'".$data['mastType']."',
						'".$data['mastModel']."',
						'".$data['buildingHeight']."',					
						'".$data['bstnName']."',
						'".$data['bstnAzimuth']."',
						'".$data['arialDistanceBstn']."',
						'Y',
						'".$data['feasibilityID']."',
						'".$data['bstnID']."',
						'".$data['reason_nonFeasibility']."',
						'".$data['Remarks']."',
						'".$data['Latitude']."',
						'".$data['Longitude']."',
						'".$data['sr_number']."',
						'fusion.support',
						sysdate
						)";
						//'".str_replace("'","''",$data['reason_nonFeasibility'])."',
			
			$query = $this->db->query($sql);

			//========================================//
			$this->DSP_System_Closure_Wireless($data['feasibilityID']);
			//========================================//
			return TRUE;
			
			 

		}
		
		
		// Feasible on Ethernet drop
		public function ethernet_feas_close_fto($data){
			$getMax = "SELECT MAX(fcfb_id) + 1 AS next_value FROM FUS_CONN_FTO_BB_L2"; 
			$query = $this->db->query($getMax);
			$result = $query->result_array();
			
			
			$maxVal = $result[0]['NEXT_VALUE'];
			$sql = "insert into FUS_CONN_FTO_BB_L2(
						fcfb_id,
						fcfb_wireless_option,						
						fcfb_building_height,
						fcfb_stp_length,
						fcfb_fibre_length,
						fcfb_bstn_name,						
						fcfb_status,
						fcf_feasibility_id,
						fcfb_bstn_id,
						fcfb_pop_bstn,					
						fcfb_lat_dec,
						fcfb_lng_dec,
						fcfb_sr_no,
						fcfb_created_by, 
						fcfb_created_on						
						) values(						
						'".$maxVal."',
						'".$data['category']."',
						'".$data['buildingHeight']."',
						'".$data['STP_CableLength']."',
						'".$data['extraFibre']."',
						'".$data['bstnName']."',						
						'Y',
						'".$data['feasibilityID']."',
						'".$data['bstnID']."',
						'".$data['bstnBWAvailability']."',
						'".$data['Latitude']."',
						'".$data['Longitude']."',
						'".$data['sr_number']."',
						'fusion.support',
						sysdate
						
											
						)";
			
			$query = $this->db->query($sql);

			//========================================//
				$this->DSP_System_Closure_Wireless($data['feasibilityID']);
			//========================================//
			return TRUE;
			
			/*
			"Remarks": "Closed under Feasible on Ethernet Drop"
			*/
			
			
		}
		
		
		// Feasibility with Existing AP
		public function exist_ap_feas_close_fto($data){
			
			$getMax = "SELECT MAX(fcfb_id) + 1 AS next_value FROM FUS_CONN_FTO_BB_L2"; 
			$query = $this->db->query($getMax);
			$result = $query->result_array();
			
			
			$maxVal = $result[0]['NEXT_VALUE'];
			$sql = "insert into FUS_CONN_FTO_BB_L2(
						fcfb_id,
						fcfb_wireless_option,
						fcfb_mast_height,
						fcfb_mast_type,
						fcfb_mast_model,
						fcfb_building_height,
						fcfb_stp_length,
						fcfb_fibre_length,
						fcfb_bstn_name,
						fcfb_azimuth_angle,
						fcfb_air_distance,
						fcfb_status,
						fcf_feasibility_id,
						fcfb_bstn_id,
						fcfb_ap_ip,
						fcfb_ap_topo,
					    fcfb_ap_model,
					    fcfb_ap_ant,
						fcfb_su_model,
						fcfb_su_ant,
						fcfb_pop_bstn,
						fcfb_sector,
						fcfb_lat_dec,
						fcfb_lng_dec,
						fcfb_sector_remarks,
						fcfb_sr_no,
						fcfb_created_by, 
						fcfb_created_on
						) values(
						
						'".$maxVal."',
						'".$data['category']."',						
						'".$data['mastHeight']."',
						'".$data['mastType']."',
						'".$data['mastModel']."',
						'".$data['buildingHeight']."',
						'".$data['STP_CableLength']."',
						'".$data['extraFibre']."',
						'".$data['bstnName']."',
						'".$data['bstnAzimuth']."',
						'".$data['arialDistanceBstn']."',
						'Y',
						'".$data['feasibilityID']."',
						'".$data['bstnID']."',
						'".$data['AP_IP']."',
						'".$data['AP_Topology']."',
						'".$data['AP_Model']."',
						'".$data['AP_Antenna']."',
						'".$data['SU_Model']."',
						'".$data['SU_Antenna']."',
						'".$data['bstnBWAvailability']."',
						'".$data['sectorAvailability']."',
						'".$data['Latitude']."',
						'".$data['Longitude']."',
						'".$data['Remarks']."',
						'".$data['sr_number']."',
						'fusion.support',
						sysdate
						)";
			
			$query = $this->db->query($sql);

			 //========================================//
				$this->DSP_System_Closure_Wireless($data['feasibilityID']);
			//========================================//
			return TRUE;
			
			
			
		} 
		
		
		
		// Feasible-Existing Setup
		public function exist_setup_feas_close_fto($data){
			
			$data['AP_IP']              = isset($data['AP_IP']) ? $data['AP_IP']: '';
			$data['AP_Topology']        = isset($data['AP_Topology']) ? $data['AP_Topology']: '';
			$data['AP_Model']           = isset($data['AP_Model']) ? $data['AP_Model']: '';
			$data['AP_Antenna']         = isset($data['AP_Antenna']) ? $data['AP_Antenna']: '';
			$data['SU_Model']           = isset($data['SU_Model']) ? $data['SU_Model']: '';
			$data['SU_Antenna']         = isset($data['SU_Antenna']) ? $data['SU_Antenna']: '';
			$data['SU_IP']              = isset($data['SU_IP']) ? $data['SU_IP']: '';
			$data['existingMast']       = isset($data['existingMast']) ? $data['existingMast']: '';
			$data['bstnBWAvailability'] = isset($data['bstnBWAvailability']) ? $data['bstnBWAvailability']: '';
			$data['sectorAvailability'] = isset($data['sectorAvailability']) ? $data['sectorAvailability']: '';
			$data['Remarks']            = isset($data['Remarks']) ? $data['Remarks']: '';
			
			$getMax = "SELECT MAX(fcfb_id) + 1 AS next_value FROM FUS_CONN_FTO_BB_L2"; 
			$query = $this->db->query($getMax);
			$result = $query->result_array();
			
			
			$maxVal = $result[0]['NEXT_VALUE'];
			$sql = "insert into FUS_CONN_FTO_BB_L2(
						fcfb_id,
						fcfb_wireless_option,
						fcfb_status,
						fcf_feasibility_id,					
						fcfb_ap_ip,
						fcfb_ap_topo,
					    fcfb_ap_model,
					    fcfb_ap_ant,
						fcfb_su_model,
						fcfb_su_ant,
						fcfb_su_ip_upgrade,
						fcfb_mast_type,
						fcfb_pop_bstn,
						fcfb_sector,
						fcfb_sector_remarks,
						fcfb_sr_no,
						fcfb_created_by, 
						fcfb_created_on
						) values(
						
						'".$maxVal."',
						'".$data['category']."',					
						'Y',
						'".$data['feasibilityID']."',						
						'".$data['AP_IP']."',
						'".$data['AP_Topology']."',
						'".$data['AP_Model']."',
						'".$data['AP_Antenna']."',
						'".$data['SU_Model']."',
						'".$data['SU_Antenna']."',
						'".$data['SU_IP']."',
						'".$data['existingMast']."',
						'".$data['bstnBWAvailability']."',
						'".$data['sectorAvailability']."',
						'".$data['Remarks']."',
						'".$data['sr_number']."',
						'fusion.support',
						sysdate
						)";
			//die;
			$query = $this->db->query($sql);

			 //========================================//
				$this->DSP_System_Closure_Wireless($data['feasibilityID']);
			//========================================//
			
			return TRUE;
				
			
		}
		
	//Feasibility BFSI Close Query
		public function new_ap_feas_close_bfsi($data){
			
			if(!isset($data['AP_Model'])){
				$data['AP_Model'] = ''; 
			}
			
			if(!isset($data['SU_Model'])){
				$data['SU_Model'] = ''; 
			}
			
			
			
			
			 $sql = "insert into fus_conn_fto_bb_bfsi(
						fcfb_bfsi_id,
						fcfb_wireless_option,
						fcfb_mast_height,
						fcfb_mast_type,
						fcfb_mast_model,
						fcfb_building_height,
						fcfb_stp_length,
						fcfb_fibre_length,
						fcfb_bstn_name,
						fcfb_azimuth_angle,
						fcfb_air_distance,
						fcfb_status,
						fcf_feasibility_id,
						fcfb_bstn_id,
						fcfb_ap_topo,
					    fcfb_ap_model,
					    fcfb_ap_ant,
						fcfb_su_model,
						fcfb_su_ant,
						fcfb_pop_bstn,
						fcfb_sector,
						fcfb_lat_dec,
						fcfb_lng_dec,
						fcfb_sector_remarks,
						fcfb_sr_no,
						fcfb_created_by, 
						fcfb_created_on
						) values(
						
						fus_conn_fto_bb_bfsi_seq.nextval,
						'".$data['category']."',						
						'".$data['mastHeight']."',
						'".$data['mastType']."',
						'".$data['mastModel']."',
						'".$data['buildingHeight']."',
						'".$data['STP_CableLength']."',
						'".$data['extraFibre']."',
						'".$data['bstnName']."',
						'".$data['bstnAzimuth']."',
						'".$data['arialDistanceBstn']."',
						'Y',
						'".$data['feasibilityID']."',
						'".$data['bstnID']."',
						'".$data['AP_Topology']."',
						'".$data['AP_Model']."',
						'".$data['AP_Antenna']."',
						'".$data['SU_Model']."',
						'".$data['SU_Antenna']."',
						'".$data['bstnBWAvailability']."',
						'".$data['sectorAvailability']."',
						'".$data['Latitude']."',
						'".$data['Longitude']."',
						'".$data['Remarks']."',
						'".$data['sr_number']."',
						'fusion.support',
						sysdate
						)";
			//die;
			$query = $this->db->query($sql);
			return TRUE;
			
				
			
		}
		 
		//Non Feasible close
		public function non_feas_close_bfsi($data){
			if($data['reason_nonFeasibility'] == "Can't add sector"){
				$data['reason_nonFeasibility'] = "Sectors to add / optimize";
				$data['request_json'] = str_replace("Can't add sector","Can''t add sector",$data['request_json']);
			}
			$sql = "insert into fus_conn_fto_bb_bfsi(
						fcfb_bfsi_id,
						fcfb_wireless_option,
						fcfb_mast_height,
						fcfb_mast_type,
						fcfb_mast_model,
						fcfb_building_height,
						fcfb_bstn_name,
						fcfb_azimuth_angle,
						fcfb_air_distance,
						fcfb_status,
						fcf_feasibility_id,
						fcfb_bstn_id,
						fcfb_nf_question5,
						fcfb_nb_remarks,
						fcfb_lat_dec,
						fcfb_lng_dec,
						fcfb_sr_no,
						fcfb_created_by, 
						fcfb_created_on						
						) values(
						
						fus_conn_fto_bb_bfsi_seq.nextval,
						'".$data['reason_nonFeasibility']."',			
						'".$data['mastHeight']."',
						'".$data['mastType']."',
						'".$data['mastModel']."',
						'".$data['buildingHeight']."',					
						'".$data['bstnName']."',
						'".$data['bstnAzimuth']."',
						'".$data['arialDistanceBstn']."',
						'Y',
						'".$data['feasibilityID']."',
						'".$data['bstnID']."',
						'".$data['reason_nonFeasibility']."',
						'".$data['Remarks']."',
						'".$data['Latitude']."',
						'".$data['Longitude']."',
						'".$data['sr_number']."',
						'fusion.support',
						sysdate
						)";
			
			$query = $this->db->query($sql);
			return TRUE;
			
			 

		}
		
		
		// Feasible on Ethernet drop
		public function ethernet_feas_close_bfsi($data){
			$sql = "insert into fus_conn_fto_bb_bfsi(
						fcfb_bfsi_id,
						fcfb_wireless_option,						
						fcfb_building_height,
						fcfb_stp_length,
						fcfb_fibre_length,
						fcfb_bstn_name,						
						fcfb_status,
						fcf_feasibility_id,
						fcfb_bstn_id,
						fcfb_pop_bstn,					
						fcfb_lat_dec,
						fcfb_lng_dec,
						fcfb_sr_no,
						fcfb_created_by, 
						fcfb_created_on						
						) values(						
						fus_conn_fto_bb_bfsi_seq.nextval,
						'".$data['category']."',
						'".$data['buildingHeight']."',
						'".$data['STP_CableLength']."',
						'".$data['extraFibre']."',
						'".$data['bstnName']."',						
						'Y',
						'".$data['feasibilityID']."',
						'".$data['bstnID']."',
						'".$data['bstnBWAvailability']."',
						'".$data['Latitude']."',
						'".$data['Longitude']."',
						'".$data['sr_number']."',
						'fusion.support',
						sysdate
						
											
						)";
			
			$query = $this->db->query($sql);
			return TRUE;
			
			/*
			"Remarks": "Closed under Feasible on Ethernet Drop"
			*/
			
			
		}
		
		
		// Feasibility with Existing AP
		public function exist_ap_feas_close_bfsi($data){
			
			$sql = "insert into fus_conn_fto_bb_bfsi(
						fcfb_bfsi_id,
						fcfb_wireless_option,
						fcfb_mast_height,
						fcfb_mast_type,
						fcfb_mast_model,
						fcfb_building_height,
						fcfb_stp_length,
						fcfb_fibre_length,
						fcfb_bstn_name,
						fcfb_azimuth_angle,
						fcfb_air_distance,
						fcfb_status,
						fcf_feasibility_id,
						fcfb_bstn_id,
						fcfb_ap_ip,
						fcfb_ap_topo,
					    fcfb_ap_model,
					    fcfb_ap_ant,
						fcfb_su_model,
						fcfb_su_ant,
						fcfb_pop_bstn,
						fcfb_sector,
						fcfb_lat_dec,
						fcfb_lng_dec,
						fcfb_sector_remarks,
						fcfb_sr_no,
						fcfb_created_by, 
						fcfb_created_on
						) values(
						
						fus_conn_fto_bb_bfsi_seq.nextval,
						'".$data['category']."',						
						'".$data['mastHeight']."',
						'".$data['mastType']."',
						'".$data['mastModel']."',
						'".$data['buildingHeight']."',
						'".$data['STP_CableLength']."',
						'".$data['extraFibre']."',
						'".$data['bstnName']."',
						'".$data['bstnAzimuth']."',
						'".$data['arialDistanceBstn']."',
						'Y',
						'".$data['feasibilityID']."',
						'".$data['bstnID']."',
						'".$data['AP_IP']."',
						'".$data['AP_Topology']."',
						'".$data['AP_Model']."',
						'".$data['AP_Antenna']."',
						'".$data['SU_Model']."',
						'".$data['SU_Antenna']."',
						'".$data['bstnBWAvailability']."',
						'".$data['sectorAvailability']."',
						'".$data['Latitude']."',
						'".$data['Longitude']."',
						'".$data['Remarks']."',
						'".$data['sr_number']."',
						'fusion.support',
						sysdate
						)";
			
			$query = $this->db->query($sql);
			return TRUE;
			
			
			
		} 
		
		
		
		// Feasible-Existing Setup
		public function exist_setup_feas_close_bfsi($data){
			
			$data['AP_IP']              = isset($data['AP_IP']) ? $data['AP_IP']: '';
			$data['AP_Topology']        = isset($data['AP_Topology']) ? $data['AP_Topology']: '';
			$data['AP_Model']           = isset($data['AP_Model']) ? $data['AP_Model']: '';
			$data['AP_Antenna']         = isset($data['AP_Antenna']) ? $data['AP_Antenna']: '';
			$data['SU_Model']           = isset($data['SU_Model']) ? $data['SU_Model']: '';
			$data['SU_Antenna']         = isset($data['SU_Antenna']) ? $data['SU_Antenna']: '';
			$data['SU_IP']              = isset($data['SU_IP']) ? $data['SU_IP']: '';
			$data['existingMast']       = isset($data['existingMast']) ? $data['existingMast']: '';
			$data['bstnBWAvailability'] = isset($data['bstnBWAvailability']) ? $data['bstnBWAvailability']: '';
			$data['sectorAvailability'] = isset($data['sectorAvailability']) ? $data['sectorAvailability']: '';
			$data['Remarks']            = isset($data['Remarks']) ? $data['Remarks']: '';
			
			 $sql = "insert into fus_conn_fto_bb_bfsi(
						fcfb_bfsi_id,
						fcfb_wireless_option,
						fcfb_status,
						fcf_feasibility_id,					
						fcfb_ap_ip,
						fcfb_ap_topo,
					    fcfb_ap_model,
					    fcfb_ap_ant,
						fcfb_su_model,
						fcfb_su_ant,
						fcfb_su_ip_upgrade,
						fcfb_mast_type,
						fcfb_pop_bstn,
						fcfb_sector,
						fcfb_sector_remarks,
						fcfb_sr_no,
						fcfb_created_by, 
						fcfb_created_on
						) values(
						
						fus_conn_fto_bb_bfsi_seq.nextval,
						'".$data['category']."',					
						'Y',
						'".$data['feasibilityID']."',						
						'".$data['AP_IP']."',
						'".$data['AP_Topology']."',
						'".$data['AP_Model']."',
						'".$data['AP_Antenna']."',
						'".$data['SU_Model']."',
						'".$data['SU_Antenna']."',
						'".$data['SU_IP']."',
						'".$data['existingMast']."',
						'".$data['bstnBWAvailability']."',
						'".$data['sectorAvailability']."',
						'".$data['Remarks']."',
						'".$data['sr_number']."',
						'fusion.support',
						sysdate
						)";
			//die;
			$query = $this->db->query($sql);
			return TRUE;
				
			
		}
		
		
	 // =============== DSP System Closure Added by Ayyanar  22-08-2025=================//

		public function DSP_System_Closure_Wireless($fid){

			$sel_query = $this->db->query("select count(*) as count from fus_conn_feasibility where fcf_feasibility_id='".$fid."' and fcf_cust_type='DSP'");
			$row = $sel_query->row_array();
			$sel_count = isset($row['COUNT']) ? $row['COUNT'] : 0;

			if ($sel_count > 0) {
				$selectQuery = "SELECT fcf_feasibility_id,
					CASE 
						WHEN y.fcfb_wireless_option = 'Feasible-Existing Setup'                 THEN
							'Feasible'
						WHEN y.fcfb_wireless_option =  'Feasible with Existing AP'              THEN
							'Feasible'
						WHEN y.fcfb_wireless_option = 'Feasible with New AP'                    THEN
							'Feasible'
						WHEN y.fcfb_wireless_option = 'Feasible with Radio upgrade'             THEN
							'Feasible'
						WHEN y.fcfb_wireless_option = 'Re Assign'                               THEN
							'Feasible'
						WHEN y.fcfb_wireless_option = 'Feasible with Existing AP (Appx Mast)'   THEN
							'Feasible'
						WHEN y.fcfb_wireless_option = 'Feasible with New AP (Appx Mast)'        THEN
							'Feasible'
						WHEN y.fcfb_wireless_option = 'Feasible'                                THEN
							'Feasible'
						WHEN y.fcfb_wireless_option like '%Terrain Obstruction%'                THEN
							'Not Feasible'
						WHEN y.fcfb_wireless_option like '%Building / Tree Obstruction%'        THEN
							'Not Feasible'
						WHEN y.fcfb_wireless_option = 'Sectors to add / optimize'               THEN
							'Not Feasible'
						WHEN y.fcfb_wireless_option = 'Backhaul to upgrade'                     THEN
							'Not Feasible'
						WHEN y.fcfb_wireless_option = 'Long Distance'                           THEN
							'Not Feasible'
						WHEN y.fcfb_wireless_option = 'High Bandwidth Request'                  THEN
							'Not Feasible'
						WHEN y.fcfb_wireless_option = 'Network not present'                     THEN
							'Not Feasible'
						WHEN y.fcfb_wireless_option = 'Rejection'                              THEN
							'Not Feasible'  
					END WIRELESS_DETAILS,
					y.fcfb_wireless_option,
					y.fcfb_mast_height,
					y.fcfb_mast_type,
					y.fcfb_building_height
					FROM
					fus_conn_fto_bb_l2 y 
	
							WHERE
							fcfb_status = 'Y' and 
					y.fcf_feasibility_id IN (
						'$fid'
				)";
				$result = $this->db->query($selectQuery);
				$selecRrow = $result->row_array();
				$FCF_FEASIBILITY_ID = $selecRrow['FCF_FEASIBILITY_ID'];
				$WIRELESS_DETAILS = $selecRrow['WIRELESS_DETAILS'];
				$FCFB_MAST_HEIGHT = $selecRrow['FCFB_MAST_HEIGHT'];
				$FCFB_MAST_TYPE = $selecRrow['FCFB_MAST_TYPE'];
				$FCFB_BUILDING_HEIGHT = $selecRrow['FCFB_BUILDING_HEIGHT'];
				$FCFB_WIRELESS_OPTION = $selecRrow['FCFB_WIRELESS_OPTION'];

				$weburl = "https://onesify.sifytechnologies.com/onesify/network/common/post_updated_feasibility";
				$headers = array('Content-Type: application/json');

				$ch = curl_init();
				curl_setopt($ch, CURLOPT_URL, $weburl);
				curl_setopt($ch, CURLOPT_POST, 1);
				// curl_setopt($ch, CURLOPT_FOLLOWLOCATION, 1);
				curl_setopt($ch, CURLOPT_HEADER, 0);
				curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
				curl_setopt($ch, CURLOPT_TIMEOUT, 30);
				curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
				curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);

				$post_data = array(
					'fcf_feasibility_id' => $FCF_FEASIBILITY_ID,
					'fcfb_wireless_option' => $WIRELESS_DETAILS,
					'fcfb_mast_height' => $FCFB_MAST_HEIGHT,
					'fcfb_mast_type' => $FCFB_MAST_TYPE,
					'fcfb_building_height' => $FCFB_BUILDING_HEIGHT,
					'fcfb_cxm_feasibility_status' => $FCFB_WIRELESS_OPTION,
					'fcf_date_time' => date("d-m-y h:i:s")
				);
			
				$jsonData = json_encode($post_data);
				if (!$jsonData) {
					echo "JSON encoding failed.";
					exit;
				}

				curl_setopt($ch, CURLOPT_POSTFIELDS, $jsonData);
				$result = curl_exec($ch);
				$err = curl_error($ch);
				$httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
				curl_close($ch);

				if ($err) {
					echo "cURL Error #:" . $err;
					exit;
				}

				$response = json_decode($result, true);print_r($response);exit;
				$api_status = isset($response['status']) ? $response['status'] : null;
				$api_message = isset($response['message']) ? $response['message'] : null;
				$apiMessage = str_replace("'", '', is_string($api_message) ? $api_message : '');

				// $insertquery = "INSERT INTO fus_conn_impl_api_disconn
					// (fus_link_id, FUS_DIS_STATUS, FUS_DISCONNECTION_TYPE, FUS_ID, FUS_DIS_API_MESSAGE, FUS_CRONE_DATE)
					// VALUES (
						// '" . $FCF_FEASIBILITY_ID . "',
						// '" . $api_status . "',
						// 'DSP',
						// fus_conn_impl_api_disconn_seq.nextval,
						// '" . $apiMessage . "',
						// sysdate
					// )";
				// $insresult = DB::insert($insertquery);
			
				return $insertValue; 
			}

		}

	// ===============****************End***************===============================//


}