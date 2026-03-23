<?php

defined('BASEPATH') OR exit('No direct script access allowed');
class Feas_output_model extends CI_Model{
	
	
	
	public function update_closed_status($data){
			    
		$sql = "update fus_conn_feasibility set FCF_FLOW_STATUS=40, FCF_STATUS_WIRELESS=40, fcf_updated_on = sysdate, fcf_updated_by = 'fusion.support' where fcf_feasibility_id = '".$data['FCF_FEASIBILITY_ID']."' and fcf_status = 'Y'";
				 
		return $query = $this->db->query($sql);
	}

	public function reassign_sales($data){
		if (isset($data['FCFB_EXCP_REMARKS']) && trim($data['FCFB_EXCP_REMARKS']) != '') {
			$data['FCFB_EXCP_REMARKS'] = str_replace("'", "", $data['FCFB_EXCP_REMARKS']); 
		}
		$sql = "update fus_conn_feasibility set fcf_reject_status='Y',fcf_flow_status=40,fcf_status_wireless=40, fcf_updated_on = sysdate, fcf_updated_by = 'fusion.support',FCF_REJECT_REASON_REMARKS='".$data['FCFB_EXCP_REMARKS']."' where fcf_feasibility_id = '".$data['FCF_FEASIBILITY_ID']."' and fcf_status = 'Y'";
		return $query = $this->db->query($sql);
	}
	
	public function get_feas_req($fid){ 
			    
		$sql = "select A.*, B.Fcrc_Cust_Name, B.FCRC_CUST_ID, C.FFGM_GNAME
  from fus_conn_feasibility A
  left join fus_conn_req_cust B
    on A.fcrc_id = B.fcrc_id
  left join FUS_FEA_GRP_MAS C
    on A.FCF_GROUP_NAME = C.ffgm_gid
 where A.Fcf_Feasibility_Id = '".$fid."' and fcf_status = 'Y'";
				 
			
		$query = $this->db->query($sql);
		return $query->result_array();
	}

	//Added by Ayyanar - 17-01-2024
	public function get_user_email($fid){
		// $this->db
		// ->select('b.USER_EMAILID')
		// ->from('fus_conn_feasibility as f')
		// ->join('bfsi_customers as b','f.FCF_PARTY_NUMBER = b.PARTY_NUMBER','inner')
		// ->where('f.FCF_FEASIBILITY_ID',$fid);
		// $query = $this->db->get();
		// return $query->row();


		$get_usermail_sql = "select b.USER_EMAILID from fus_conn_feasibility f,bfsi_customers b 
		where f.FCF_PARTY_NUMBER = b.PARTY_NUMBER and f.FCF_FEASIBILITY_ID = '".$fid."'"; 		
		$usermail_query = $this->db->query($get_usermail_sql);		
		return $usermail_query->row();
	}
	public function insertResponse($data,$arrayJson){
		$cleaned_string = str_replace("'", "", $arrayJson); // Optional: Use this if you want to remove single quotes
		
		$clean_text = preg_replace('/\x{2002}/u', ' ', $cleaned_string);  // Replace \u2002 with a regular space

		// Step 2: Remove all non-printable and non-ASCII characters (except newlines)
		$clean_text = preg_replace('/[^\x20-\x7E\n]/', '', $clean_text);

		// Step 3: Normalize spaces (replace multiple spaces with a single space)
		$clean_text = preg_replace('/\s+/', ' ', $clean_text);
		
		$length_of_json = strlen($clean_text);

		if ($length_of_json > 4000) {
			$chunk_size = 4000;
			$chunks = str_split($clean_text, $chunk_size); // Split into chunks of 4000 characters
			$half_length = ceil($length_of_json / 2);
			$first_half = substr($clean_text, 0, $half_length);
			$second_half = substr($clean_text, $half_length);

			$insertResponse = "INSERT INTO fus_fto_bb_log(fcf_feasibility_id, ftbl_request_data, ftbl_created_date,ftbl_request_data_secnd)VALUES ('".$data['FCF_FEASIBILITY_ID']."', '".$first_half."',sysdate,'".$second_half."')";
			
			return $this->db->query($insertResponse); 
			
		} else {
			$insertResponse = "INSERT INTO fus_fto_bb_log(fcf_feasibility_id, ftbl_request_data, ftbl_created_date)VALUES ('".$data['FCF_FEASIBILITY_ID']."', '".$clean_text."',sysdate)";
				
				return $this->db->query($insertResponse);  
		}

		
		
	}
	public function close_feas($data){
		
		// $duplicateList = "select * from FUS_FEAS_TEMP_TABLE where feasibility_id = '".$data['FCF_FEASIBILITY_ID']."'"; 		
		// $duplicateListId = $this->db->query($duplicateList);
				
		// $duplicateId  = $duplicateListId->num_rows();
		// if($duplicateId == 0){
			
		
		$inclogQry = "insert into fus_snow_req_api_log (req_id, api_name, api_type, api_status, started_on, ended_on, reference, request, response) values (fus_snow_req_api_log_seq.nextval, 'Feas-INC-2', 'REST', 'R', sysdate,sysdate, '".$data['FCF_FEASIBILITY_ID']."', '".json_encode($data['FCF_FEASIBILITY_ID'])."', '".json_encode($data['FCF_FEASIBILITY_ID'])."')";
		$incInsert =  $this->db->query($inclogQry);

		$get_fcrc_id_sql = "select fcrc_id from fus_conn_feasibility where fcf_status = 'Y' and fcf_feasibility_id = '".$data['FCF_FEASIBILITY_ID']."'"; 		
		$fcrc_id_query = $this->db->query($get_fcrc_id_sql);
				
		$fcrc_id = $fcrc_id_query->row_array(0)['FCRC_ID'];
		if(empty($fcrc_id)){
			$data = array('status'=> 'false','msg'=>'Invalid Feasibility Id','error_msg'=> 'null','result'=> ''); 
			echo json_encode($data);exit;
             }
		// print_r($fcrc_id);exit;
		//print_r($fcrc_id_query->row(0)->FCRC_ID);die;
		
		$customer_name_sql = "select FCRC_CUST_ID from FUS_CONN_REQ_CUST where fcrc_id = '".$fcrc_id."'";
		$customer_name_arr = $this->db->query($customer_name_sql); 
		
		$customer_acc_no = trim($customer_name_arr->row_array(0)['FCRC_CUST_ID']); 
		 
		
		$bfsi_sql = "select MAST_HEIGHT_LMT from BFSI_CUSTOMERS where STATUS = 'Y' and ACCOUNT_NUMBER = '".$customer_acc_no."'";
		$bfsi_query = $this->db->query($bfsi_sql); 
		$mast_height_limit = (int)$bfsi_query->row_array(0)['MAST_HEIGHT_LMT'];
		
		$data['MAST_HEIGHT_EXCEED'] = '';
		if((int)$data['FCFB_MAST_HEIGHT'] > $mast_height_limit){
			$data['MAST_HEIGHT_EXCEED'] = 'Y';
		} else {
			$data['MAST_HEIGHT_EXCEED'] = '';
		}
		
		if(trim(strtoupper($data['FCFB_FIBRE_LENGTH'])) == 'NO' || trim(strtoupper($data['FCFB_FIBRE_LENGTH'])) == 'NA' || trim(strtoupper($data['FCFB_FIBRE_LENGTH'])) == '-'){
			$data['FCFB_FIBRE_LENGTH'] = '';
		} 
		if (!isset($data['L2_ENGINEER']) || $data['L2_ENGINEER'] == '') {	
			$data['L2_ENGINEER'] = '';
		}
		foreach($data as $k => $v){
			
			if(is_string($v)){
				$data[$k] = $this->double_quote($v);
			}
			
		}
		
		if (isset($data['FCFB_EXCP_REMARKS']) && trim($data['FCFB_EXCP_REMARKS']) != '') {
			$data['FCFB_EXCP_REMARKS'] = str_replace("'", "", $data['FCFB_EXCP_REMARKS']); 
		}
		if (isset($data['FCFB_EXIST_REMARKS']) && trim($data['FCFB_EXIST_REMARKS']) != '') {
			$data['FCFB_EXIST_REMARKS'] = str_replace("'", "", $data['FCFB_EXIST_REMARKS']); 
		}

		if($data['WIRELESS_OPTION'] == 'Rejection'){
			$data['FCFB_EXCP_REMARKS'] = $data['FCFB_EXIST_REMARKS'];
			$data['FCFB_EXIST_REMARKS'] = '';
		} else {
			$data['FCFB_EXCP_REMARKS'] = ''; 
		}
		$listToUpdateStatus = "select FCFB_STATUS from fus_conn_fto_bb where FCFB_STATUS = 'Y' and FCF_FEASIBILITY_ID = '".$data['FCF_FEASIBILITY_ID']."'";
		$Updatestatus_list = $this->db->query($listToUpdateStatus); 
		$cnt_list  = $Updatestatus_list->num_rows();
		//echo $cnt_list; exit;
		if($cnt_list > 0){
			$Update_status = "Update fus_conn_fto_bb set FCFB_STATUS = 'N' where  FCF_FEASIBILITY_ID = '".$data['FCF_FEASIBILITY_ID']."' ";
			$Updatestatus = $this->db->query($Update_status); 
		}
		$fid = $data['FCF_FEASIBILITY_ID'];
		
		
		$sel_query = $this->db->query("select count(*) as count from fus_conn_feasibility where fcf_feasibility_id='".$fid."' and fcf_cust_type='DSP'");
		$row = $sel_query->row_array();
		$sel_count = isset($row['COUNT']) ? $row['COUNT'] : 0;
		
		// if($cnt_list == 0){
			
			$getMax = "SELECT MAX(FCFB_ID) + 1 AS next_value FROM FUS_CONN_FTO_BB_L2"; 
			$query = $this->db->query($getMax);
			$result = $query->result_array();
			
			
			$maxVal = $result[0]['NEXT_VALUE'];
		$query = "insert into fus_conn_fto_bb_l2
				  ( 
					FCFB_ID, 
					IS_BFSI,
					FCFB_STATUS,
					FCF_FEASIBILITY_ID,					
					INTER_TASK_ID,
					FIELD_TASK_ID,
					FCFB_WIRELESS_OPTION,
					FCFB_AP_TOPO,
					FCFB_AP_IP,
					FCFB_AP_MODEL,
					FCFB_AP_ANT,
					FCFB_SU_IP_UPGRADE,
					FCFB_SU_MODEL,
					FCFB_SU_ANT,
					FCFB_POP_BSTN,
					FCFB_SECTOR,
					FCFB_AP_MAKE,
					FCFB_SU_MAKE,
					FCFB_AP_RADIO_MODEL,
					FCFB_AP_ANTENNA,
					FCFB_SU_RADIO_MODEL,
					FCFB_SU_ANTENNA,
					FCFB_POPBSTN_REMARKS,
					FCFB_SECTOR_REMARKS,
					FCFB_MAST_TYPE,
					FCFB_MAST_HEIGHT,
					FCFB_MAST_MODEL,
					FCFB_BUILDING_HEIGHT,
					FCFB_STP_LENGTH,
					FCFB_FIBRE_LENGTH,
					FCFB_DEPL_GUIDLINE,
					FCFB_LAT_DEC,
					FCFB_AZIMUTH_ANGLE,
					FCFB_AIR_DISTANCE,
					FCFB_BSTN_NAME,
					FCFB_BSTN_ID,
					FCFB_COMPLETED_BY,
					FCFB_IS_REASON_DELAY,
					FCFB_LNG_DEC,
					FCFB_EXCP_IDS,
					FCFB_EXCP_OTHERS,
					FCFB_NB_REMARKS,
					FCFB_CREATED_ON,
					FCFB_UPDATED_ON,
					FCFB_CREATED_BY,
					MAST_HEIGHT_EXCEED,
                    FCFB_EXCP_REMARKS,
					L2_ENGINEER,
					FCFB_NEW_INFRA,
					FCFB_EXISTING_INFRA,
					FCFB_CAPEX,
					FCFB_OPEX,
					FCFB_TIMELINE
				  )
				  values
				  (
					'".$maxVal."', 
					'Y',
					'Y',
				    '".$data['FCF_FEASIBILITY_ID']."',
					'".$data['INTER_TASK_ID']."',
					'".$data['FIELD_TASK_ID']."',
					'".$data['WIRELESS_OPTION']."',
					'".$data['FCFB_AP_TOPO']."',
					'".$data['FCFB_AP_IP']."',
					'".$data['FCFB_AP_MODEL']."',
					'".$data['FCFB_AP_ANT']."',
					'".$data['FCFB_SU_IP_UPGRADE']."',
					'".$data['FCFB_SU_MODEL']."',
					'".$data['FCFB_SU_ANT']."',
					'".$data['FCFB_POP_BSTN']."',
					'".$data['FCFB_SECTOR']."',
					'".$data['FCFB_AP_MAKE']."',
					'".$data['FCFB_SU_MAKE']."',
					'".$data['FCFB_AP_RADIO_MODEL']."',
					'".$data['FCFB_AP_ANTENNA']."',
					'".$data['FCFB_SU_RADIO_MODEL']."',
					'".$data['FCFB_SU_ANTENNA']."',
					'".$data['FCFB_EXIST_REMARKS']."',
					'".$data['FCFB_SECTOR_REMARKS']."',
					'".$data['FCFB_MAST_TYPE']."',
					'".$data['FCFB_MAST_HEIGHT']."',
					'".$data['FCFB_MAST_MODEL']."',
					'".$data['FCFB_BUILDING_HEIGHT']."',
					'".$data['FCFB_STP_LENGTH']."',
					'".$data['FCFB_FIBRE_LENGTH']."',
					'".$data['FCFB_DEPL_GUIDLINE']."',
					'".$data['FCFB_LAT_DEC']."',
					'".$data['FCFB_AZIMUTH_ANGLE']."',
					'".$data['FCFB_AIR_DISTANCE']."',
					'".$data['FCFB_BSTN_NAME']."',
					'".$data['FCFB_BSTN_ID']."',					
					'".$data['FCFB_COMPLETED_BY']."',
					'".$data['FCFB_IS_REASON_DELAY']."',
					'".$data['FCFB_LNG_DEC']."',
					'".$data['FCFB_EXCP_IDS']."',
					'".$data['FCFB_EXCP_OTHERS']."',
					'".$data['FCFB_NB_REMARKS']."',
					sysdate,
					sysdate,
					'L2',
					'".$data['MAST_HEIGHT_EXCEED']."',
					'".$data['FCFB_EXCP_REMARKS']."',					
					'".$data['L2_ENGINEER']."'	,
					'".$data['FCFB_NEW_INFRA']."'	,
					'".$data['FCFB_EXISTING_INFRA']."',					
					'".$data['FCFB_CAPEX']."',					
					'".$data['FCFB_OPEX']."',					
					'".$data['FCFB_TIMELINE']."'				
					
				)";
			if ($sel_count == 0) {
				return $this->db->query($query);  
				}
				else 
				{
					$insertValue = $this->db->query($query);
			}
		
		
		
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
				
				
			//echo 	$query;die;
			
		// }
// else{
	// return false;
// }		
        //$this->db->affected_rows()
		
		
		/*
		$query = "insert into fus_conn_fto_bb (fcfb_id, IS_BFSI,
					FCFB_STATUS,";
		
		
		$i = 1;
		foreach($data as $key => $val){
			
			if($i == count($data)){
				$query .= strtoupper($key).')';
			} else {
				$query .= strtoupper($key).',';
			}			
			$i++;
		}
		
		$query = "values ( fus_conn_fto_bb_seq.nextval, 'Y', 'Y',";
		
		$i=1;
		foreach($data as $key => $val){
			
			if($i == count($data)){
				$query .= "'".$val."'";
			} else {
				$query .= "";
			}			
			$i++;
		}
		
		return $this->db->query($query);   
		*/
		/*
		 $query = "insert into fus_conn_fto_bb
				  (
					fcfb_id, 
					IS_BFSI,
					FCFB_STATUS,
					fcf_feasibility_id,
					CUST_TOWER_AVAIL,
					CUST_TOWER_HEIGHT,
					EXIST_TOWER_USABLE,
					FCFB_BSTN_NAME,
					FCFB_WIRELESS_OPTION,
					FCFB_MAST_HEIGHT,
					FCFB_MAST_MODEL,
					FCFB_MAST_TYPE,
					FCFB_STP_LENGTH,
					FCFB_FIBRE_LENGTH,
					FCFB_LAT_DEC,
					FCFB_LNG_DEC,
					FCFB_BUILDING_HEIGHT,
					FCFB_AIR_DISTANCE,
					MAST_INSTALL_PERMISS,
					FCFB_POPBSTN_AVAIL,
					BSTN_UPGRADE,
					BSTN_UPGRADE_YES,  
					BSTN_UPGRADE_NO,
					SEC_AVAIL_STATUS,
					FCFB_AP_IP,
					NEW_SLOT_AVAILABLE,
					MAST_INS_LOC_CUST,
					MAST_INS_CUST_CONF,
					CABLE_FIBER_ROUTE_CUST,
					LOC_CUST_CONT_NO,
					FEAS_COND_NAME,
					FEAS_COND_DATE,
					FIELD_CALL_CUST_SIGN,
					REMARKS_ADD_INFO,
					INTER_TASK_ID,
					FIELD_TASK_ID,
					CUSTOMER1,
					CUSTOMER1_LAT,
					CUSTOMER1_LONG,
					CUSTOMER2,
					CUSTOMER2_LAT,
					CUSTOMER2_LONG,
					CUSTOMER3,
					CUSTOMER3_LAT,
					CUSTOMER3_LONG,
					MAST_HEIGHT_EXCEED
				  )
				  values
				  ( 
					fus_conn_fto_bb_seq.nextval, 
					'Y',
					'Y',
				    '".$data['fcf_feasibility_id']."',
					'".$data['CUST_TOWER_AVAIL']."',
					'".$data['CUST_TOWER_HEIGHT']."',
					'".$data['EXIST_TOWER_USABLE']."',
					'".$data['FCFB_BSTN_NAME']."',
					'".$data['FCFB_WIRELESS_OPTION']."',
					'".$data['FCFB_MAST_HEIGHT']."',
					'".$data['FCFB_MAST_MODEL']."',
					'".$data['FCFB_MAST_TYPE']."',
					'".$data['FCFB_STP_LENGTH']."',
					'".$data['FCFB_FIBRE_LENGTH']."',
					'".$data['FCFB_LAT_DEC']."',
					'".$data['FCFB_LNG_DEC']."',
					'".$data['FCFB_BUILDING_HEIGHT']."',
					'".$data['FCFB_AIR_DISTANCE']."',
					'".$data['MAST_INSTALL_PERMISS']."',
					'".$data['FCFB_POPBSTN_AVAIL']."',
					'".$data['BSTN_UPGRADE']."',
					'".$data['BSTN_UPGRADE_YES']."', 
					'".$data['BSTN_UPGRADE_NO']."',
					'".$data['SEC_AVAIL_STATUS']."',
					'".$data['FCFB_AP_IP']."',
					'".$data['NEW_SLOT_AVAILABLE']."',
					'".$data['MAST_INS_LOC_CUST']."',
					'".$data['MAST_INS_CUST_CONF']."',
					'".$data['CABLE_FIBER_ROUTE_CUST']."',
					'".$data['LOC_CUST_CONT_NO']."',
					'".$data['FEAS_COND_NAME']."',
					'".$data['FEAS_COND_DATE']."',
					'".$data['FIELD_CALL_CUST_SIGN']."',
					'".$data['REMARKS_ADD_INFO']."',
					'".$data['INTER_TASK_ID']."',
					'".$data['FIELD_TASK_ID']."',					
					'".$data['CUSTOMER1']."',
					'".$data['CUSTOMER1_LAT']."',
					'".$data['CUSTOMER1_LONG']."',
					'".$data['CUSTOMER2']."',
					'".$data['CUSTOMER2_LAT']."',
					'".$data['CUSTOMER2_LONG']."',
					'".$data['CUSTOMER3']."',
					'".$data['CUSTOMER3_LAT']."',
					'".$data['CUSTOMER3_LONG']."',
					'".$data['MAST_HEIGHT_EXCEED']."'
					
					
				  )";
		 //die;*/
		 
		 //$query = "insert into fus_conn_fto_bb (fcfb_id, fcf_feasibility_id) values(fus_conn_fto_bb_seq.nextval, '".$data['fcf_feasibility_id']."')";
	// }
	// else{
		// return true;
	// }
		
	}
	
	
	
	public function l2_status_update($data){
			    
		$sql = "update fus_conn_feasibility set L2_INC_NO='".$data['L2_INC_NO']."', L2_ASS_GRP='".$data['L2_ASS_GRP']."', fcf_updated_on = sysdate, fcf_updated_by = 'fusion.support' where fcf_feasibility_id = '".$data['FCF_FEASIBILITY_ID']."' and fcf_status = 'Y'";   
				 
			
		$this->db->query($sql);
		
		return $this->db->affected_rows();  
	}
	
	
	public function double_quote($str){
		return str_replace("'","''",$str); 
	}
	
}