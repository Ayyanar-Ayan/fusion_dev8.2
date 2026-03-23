<?php
require(APPPATH.'/libraries/REST_Controller.php');
 //REST_Controller
class Feas_output extends REST_Controller {
	
	public function __construct()
    {
        parent::__construct();  
        $this->load->model('Feas_output_model');	 	 
 
    }
	
	public function index_post(){
		$jsonArray = json_decode(file_get_contents('php://input'),true);
		//print_r($jsonArray);die;
		
		$FSM_DATA = $jsonArray['FSM_DATA'];
		
		/*
		$data['fcf_feasibility_id'] = $FSM_DATA['feasibility_id'];
		
		$data['CUST_TOWER_AVAIL']	  =	$FSM_DATA['CUST_TOWER_AVAIL'];
		$data['CUST_TOWER_HEIGHT']	  =	$FSM_DATA['CUST_TOWER_HEIGHT'];
		$data['EXIST_TOWER_USABLE']	  =	$FSM_DATA['EXIST_TOWER_USABLE'];
		$data['FCFB_BSTN_NAME']	      =	$FSM_DATA['BSTN_NAME'];
		$data['FCFB_WIRELESS_OPTION'] =	$FSM_DATA['WIRELESS_OPTION'];
		$data['FCFB_MAST_HEIGHT']	  =	$FSM_DATA['MAST_HEIGHT'];
		$data['FCFB_MAST_MODEL']	  =	$FSM_DATA['MAST_MODEL'];
		$data['FCFB_MAST_TYPE']	      =	$FSM_DATA['MAST_TYPE'];
		$data['FCFB_STP_LENGTH']	  =	$FSM_DATA['STP_LENGTH'];
		$data['FCFB_FIBRE_LENGTH']	  =	$FSM_DATA['FIBRE_LENGTH'];
		$data['FCFB_LAT_DEC']	      =	$FSM_DATA['LAT_DEC'];
		$data['FCFB_LNG_DEC']	      =	$FSM_DATA['LNG_DEC'];
		$data['FCFB_BUILDING_HEIGHT'] =	$FSM_DATA['BUILDING_HEIGHT'];
		$data['FCFB_AIR_DISTANCE']	  =	$FSM_DATA['AIR_DISTANCE'];
		$data['MAST_INSTALL_PERMISS'] =	$FSM_DATA['MAST_INSTALL_PERMISS'];
		$data['FCFB_POPBSTN_AVAIL']	  =	$FSM_DATA['POPBSTN_AVAIL'];
		$data['BSTN_UPGRADE']	      =	$FSM_DATA['BSTN_UPGRADE'];
		$data['BSTN_UPGRADE_YES'] 	  =	$FSM_DATA['BSTN_UPGRADE_YES']; 
		$data['BSTN_UPGRADE_NO']	  =	$FSM_DATA['BSTN_UPGRADE_NO'];
		$data['SEC_AVAIL_STATUS']	  =	$FSM_DATA['SEC_AVAIL_STATUS'];
		$data['FCFB_AP_IP']	          =	$FSM_DATA['AP_IP'];
		$data['NEW_SLOT_AVAILABLE']	  =	$FSM_DATA['NEW_SLOT_AVAILABLE'];
		
		$data['MAST_INS_LOC_CUST']	      =	$FSM_DATA['MAST_INS_LOC_CUST'];
		$data['MAST_INS_CUST_CONF']	      =	$FSM_DATA['MAST_INS_CUST_CONF'];
		$data['CABLE_FIBER_ROUTE_CUST']	  =	$FSM_DATA['CABLE_FIBER_ROUTE_CUST'];
		$data['LOC_CUST_CONT_NO']	      =	$FSM_DATA['LOC_CUST_CONT_NO'];
		$data['FEAS_COND_NAME']	          =	$FSM_DATA['FEAS_COND_NAME'];
		
		$data['FEAS_COND_DATE']	          =	$FSM_DATA['FEAS_COND_DATE'];
		$data['FIELD_CALL_CUST_SIGN']	  =	$FSM_DATA['FIELD_CALL_CUST_SIGN'];
		$data['REMARKS_ADD_INFO']	      =	$FSM_DATA['REMARKS_ADD_INFO']; 
		$data['INTER_TASK_ID']	          =	$FSM_DATA['INTER_TASK_ID'];
		$data['FIELD_TASK_ID']	          =	$FSM_DATA['FIELD_TASK_ID'];
		
		$data['CUSTOMER1']	      =	$FSM_DATA['CUSTOMER1']; 
		$data['CUSTOMER1_LAT']	          =	$FSM_DATA['CUSTOMER1_LAT'];
		$data['CUSTOMER1_LONG']	          =	$FSM_DATA['CUSTOMER1_LONG'];
		
		
		$data['CUSTOMER2']	      =	$FSM_DATA['CUSTOMER2']; 
		$data['CUSTOMER2_LAT']	          =	$FSM_DATA['CUSTOMER2_LAT'];
		$data['CUSTOMER2_LONG']	          =	$FSM_DATA['CUSTOMER2_LONG'];
		
		$data['CUSTOMER3']	      =	$FSM_DATA['CUSTOMER3']; 
		$data['CUSTOMER3_LAT']	          =	$FSM_DATA['CUSTOMER3_LAT'];
		$data['CUSTOMER3_LONG']	          =	$FSM_DATA['CUSTOMER3_LONG'];
		*/
		
		$insertResp = $this->Feas_output_model->insertResponse($FSM_DATA,json_encode($jsonArray));
		if ($insertResp === TRUE) {
        $data = array(
            'status' => 'true',
            'msg' => 'Response Inserted Successfully',
            'error_msg' => 'null',
            'result' => $jsonArray
        );
        $this->response($data, REST_Controller::HTTP_OK); 
		} else {
        $data = array(
            'status' => 'false',
            'msg' => 'Responsed Not-Inserted',
            'error_msg' => 'null', // Retrieve the error message from the database
            'result' => $jsonArray
        );
		$this->response($data, REST_Controller::HTTP_OK); 
    }

	if($FSM_DATA['WIRELESS_OPTION'] == 'Re Assign to Sales'){
		$closedFTO = $this->Feas_output_model->close_feas($FSM_DATA);
		$closed = $this->Feas_output_model->reassign_sales($FSM_DATA);
			
			if($closed == TRUE){
				$data = array('status'=> 'true','msg'=>'Inserted Successfully','error_msg'=> 'null','result'=> $jsonArray);
				$this->send_mail($FSM_DATA); 
			} else {
				$data = array('status'=> 'true','msg'=>'Not closed properly','error_msg'=> 'null','result'=> $jsonArray);  
			}
			
			$this->response($data, REST_Controller::HTTP_OK); 

	}else{
		$closed = $this->Feas_output_model->close_feas($FSM_DATA);

		if($closed == TRUE){

			$closed_status = $this->Feas_output_model->update_closed_status($FSM_DATA);
			
			if($closed_status == TRUE){
				$data = array('status'=> 'true','msg'=>'Inserted Successfully','error_msg'=> 'null','result'=> $jsonArray);
				$this->send_mail($FSM_DATA); 
			} else {
				$data = array('status'=> 'true','msg'=>'Not closed properly','error_msg'=> 'null','result'=> $jsonArray);  
			}
			
			
			$this->response($data, REST_Controller::HTTP_OK); 
		} else {
			$data = array('status'=> 'false','msg'=>'Failed','error_msg'=> 'null','result'=> $jsonArray); 
			$this->response($data, REST_Controller::HTTP_OK); 
		}


	}
		
	}



	public function l2_status_post(){
		$jsonArr = json_decode(file_get_contents('php://input'),true);	
		$DATA = $jsonArr['DATA'];
		$is_updated = $this->Feas_output_model->l2_status_update($DATA);
		  
		if($is_updated == TRUE){			
			$res = array('status'=> 'true','msg'=>'Status updated Successfully','error_msg'=> 'null','result'=> $jsonArr);$this->response($res, REST_Controller::HTTP_OK);  			
		} else {
			$res = array('status'=> 'false','msg'=>'Failed','error_msg'=> 'null','result'=> $jsonArr); 
			$this->response($res, REST_Controller::HTTP_OK); 
		}  
	}
	
	public function send_mail($data){  
		
		$feas = $this->Feas_output_model->get_feas_req($data['FCF_FEASIBILITY_ID'])[0];	

		// Added by Ayyanar - 17-01-2024
		$user_email = $this->Feas_output_model->get_user_email($data['FCF_FEASIBILITY_ID']);
		$feas_user_mail_id = '';
		if(isset($user_email->USER_EMAILID) && $user_email->USER_EMAILID!=''){
			$feas_user_mail_id = $user_email->USER_EMAILID;
		}
		
		if ( $feas['FCF_ORDER_STATUS']== 'L1') { 
			$wl = "L1 " . $feas['FCF_LOCALLOOP_TYPE'];
		} else {
			$wl = $feas['FCF_LOCALLOOP_TYPE'];
		}
		if ($feas['FCF_PROVISION_TYPE'] != 'New-Link' && strtolower($feas['FCF_PROVISION_TYPE']) != 'newlink') {   
			$LINK_ID = $feas['FCF_LINK_ID'];
		}else {
			$LINK_ID = ''; 
		}	
		
		
		 
		$htmlContent = '<html><body><style> td {border: 1px solid #000;}</style>
<p>Dear Team,</p>
<p>The request raised for the below mentioned customer has been Resolved as -'.$data['WIRELESS_OPTION'].'</p>
<p>Feasibility request completed by : L2</p> 
<p>Feasibility request completed Date : '.date('d-m-Y').'</p>
         
<table cellspacing="0" style="border: 1px #000; width: 100%;"> 
	<tr> 
		<td>Customer Name:</td><td>'.$feas['FCRC_CUST_NAME'].'</td> 
	</tr>';
	
	
	if(isset($data['FCFB_MAST_HEIGHT'])){
		$htmlContent .= '<tr style="background: #ffd75e;"> 
		<td>Mast Height:</td><td>'.$data['FCFB_MAST_HEIGHT'].'</td> 
	</tr>'; 
	}
	
	if($data['WIRELESS_OPTION'] == 'Rejection'){  
		$htmlContent .= '<tr style="background: #ffd75e;"> 
		<td>Remarks:</td><td>'.$data['FCFB_EXIST_REMARKS'].'</td></tr>';
	}
	
	if ($data['WIRELESS_OPTION'] == 'Sectors to add / optimize' || $data['WIRELESS_OPTION'] == 'Backhaul to upgrade') {
		$htmlContent .= '<tr style="background: #ffd75e;"> 
		<td>BSTN Name:</td><td>'.$data['FCFB_BSTN_NAME'].'</td></tr>';
	}
	
	$htmlContent .='<tr> 
		<td>Customer ID:</td><td>'.$feas['FCRC_CUST_ID'].'</td> 
	</tr>
	<tr>  
		<td>Link Id:</td><td>'.$LINK_ID.'</td> 
	</tr>
	<tr> 
		<td>Feasibility ID(Unique ID):</td><td>'.$feas['FCF_FEASIBILITY_ID'].'</td> 
	</tr>
	<tr> 
		<td>Implementation Address:</td><td>'.$feas['FCF_ADDRESS1'].', '.$feas['FCF_ADDRESS2'].', '.$feas['FCF_ADDRESS3'].'</td> 
	</tr>
	<tr> 
		<td>State:</td><td>'.$feas['FCF_STATE'].'</td> 
	</tr>
	<tr> 
		<td>City:</td><td>'.$feas['FCF_CITY'].'</td> 
	</tr>
	<tr> 
		<td>Contact Person:</td><td>'.$feas['FCF_CONT_NAME'].'</td> 
	</tr>
	<tr> 
		<td>Contact Number:</td><td>'.$feas['FCF_PHONE1'].'</td> 
	</tr>
	<tr> 
		<td>Amend Activity:</td><td>'.$feas['FCF_LOCALLOOP_TYPE'].'</td> 
	</tr>	
	<tr> 
		<td>Last Mile Type:</td><td>'.$wl . " | " . $feas['FCF_SIFYONNET_FIBER'] . " | 
			" . $feas['FCF_SIFYOFFNET_LL'] . " | " . $feas['FCF_SIFYOFFNET_WL'].'</td> 
	</tr>
	<tr> 
		<td>Port Bandwidth:</td><td>'.$feas['FCF_PORT_BW'].' '.$feas['FCF_PORT_BW_TYPE'].'</td> 
	</tr>';
	
	
	
	$htmlContent .= '<tr> 
		<td>Requester Name:</td><td>'.$feas['FCF_CREATED_BY'].'</td> 
	</tr>
	<tr> 
		<td>Request Date:</td><td>'.$feas['FCF_CREATED_ON'].'</td> 
	</tr>
</table> 
<p>Thanks,<br>Fusion support<br>Sify Technologies Limited.</p>
    </body> 
    </html>';
		 
		 
		if ($data['WIRELESS_OPTION'] == 'Sectors to add / optimize' || $data['WIRELESS_OPTION'] == 'Backhaul to upgrade') {  
				
				$to = trim($feas['FFGM_GNAME']).'@sifycorp.com,'.trim($feas['FCF_CREATED_BY']).'@sifycorp.com,'.$feas_user_mail_id; //$MailID;  
		} else {
			$to = trim($feas['FCF_CREATED_BY']).'@sifycorp.com,'.$feas_user_mail_id; //$MailID;  
			//praveen.muthukrishnan,rajendran.raghavan,arunkumar.manickam
		} 
		
		//$to = $mail_to; 
		$from = 'sifyapp.alerts@sifycorp.com'; 
		$fromName = 'SIFYAPP ALERTS'; 
		 
		$subject = "Feasibility L2 Closing Details"; 
		
		// Set content-type header for sending HTML email 
		$headers = "MIME-Version: 1.0" . "\r\n"; 
		$headers .= "Content-type:text/html;charset=UTF-8" . "\r\n"; 
		 
		// Additional headers 
		$headers .= 'From: '.$fromName.'<'.$from.'>' . "\r\n"; 
		$headers .= 'Cc: arunkumar.manickam@sifycorp.com' . "\r\n"; 
		$headers .= 'Bcc: ayyanarappan.rayan@sifycorp.com' . "\r\n";
		//$headers .= 'Bcc: welcome2@example.com' . "\r\n"; 
		 
		// Send email 
		if(mail($to, $subject, $htmlContent, $headers)){ 
			//echo 'Email has sent successfully.'; 
		}else{ 
		   //echo 'Email sending failed.';  
		}
		
		
	}
	
	
	
}