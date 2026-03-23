<?php
defined('BASEPATH') OR exit('No direct script access allowed');
class Login extends CI_Controller {  

	/**
	 * Index Page for this controller.
	 *
	 * Maps to the following URL
	 * 		http://example.com/index.php/welcome
	 *	- or -
	 * 		http://example.com/index.php/welcome/index
	 *	- or -
	 * Since this controller is set as the default controller in
	 * config/routes.php, it's displayed at http://example.com/
	 *
	 * So any other public methods not prefixed with an underscore will
	 * map to /index.php/welcome/<method_name>
	 * @see https://codeigniter.com/user_guide/general/urls.html
	 */
	public function index()
	{
		// print_r($_SESSION);die('ss'); 
		if(!$this->session->userdata('logged_in')){
			$this->load->view('login');
		} else {
			redirect('home');
		}
		 
	}
	
	public function validateUser()
	{
		
		parse_str(base64_decode(base64_decode($_REQUEST['data'])), $emp_Data);
		
		$username = explode('@',$emp_Data['upn']);
		
		$user_details = array(
		
			'SSU_USERNAME' => $username[0],
		    'SSU_EMP_ID' => $emp_Data['emp_id'],
			'SSU_EMAIL' => $emp_Data['Mail'],
            'SSU_EMP_NAME' => $emp_Data['emp_name'],
            'SSU_EMP_LOCATION' => $emp_Data['Location'],
           	'SSU_EMP_DESIGNATION' => $emp_Data['Designation'],
            'SSU_SBU' => $emp_Data['SBU']
			
		);
		
		$this->session->set_userdata('ad-details', $user_details);   
		
		$UserExist = $this->User_model->checkUser($username[0]); 
		
		
		
		if(!empty($UserExist)){	

			if($UserExist['SSU_ACTIVE_STATUS'] == 'N'){
				
				$this->User_model->delete_user($UserExist['SSU_ID']);	
				redirect('employee/registration');
				
			} else {
				
				$userdata = array(
					'user_id'        => $UserExist['SSU_ID'],
					'username'       => $UserExist['SSU_USERNAME'],
					'isAdmin'        => $UserExist['SSU_IS_ADMIN'],
					//'sec_password'   => $UserExist['SSU_SEC_PASSWORD'],
					'mobile'         => $UserExist['SSU_MOBILE'],
					'emp_id'         => $UserExist['SSU_EMP_ID'],
					'email'         => trim($UserExist['SSU_EMAIL']),
					'logged_in'      => true,
					'sec_logged_in'  => false 
					
				);
				
				$this->session->set_userdata($userdata);
				redirect('home'); 
				
			}
			
			//$this->session->set_userdata($userdata);
			//redirect('home'); 
		}
		else{
			//
			//redirect('Login'); 
			redirect('employee/registration');
		}

		
		//redirect('home'); 
	}
	
	
	public function logout(){
		$this->session->sess_destroy();
		redirect('Login');
	}
	
	public function check_logged_in(){
		
		if($this->session->userdata('sec_logged_in') == true){
			echo true;
		} else {
			echo false;
		}
		
	}
	
	public function send_otp(){
		//echo 'test'; exit;
		$mobile = $this->session->userdata('mobile');
		$otp = rand(100000,999999);
		$otp_en = base64_encode(base64_encode(base64_encode($otp)));
		$uid = $this->session->userdata('user_id');
		$emp_id = $this->session->userdata('emp_id');
		
		$this->User_model->update_user_otp($otp_en,$uid,$emp_id); 
		
		$otp_response = generateOTP($otp,trim($mobile));
		
		$otp_resp_dec = json_decode($otp_response);
		
		if($otp_resp_dec->messages[0]->messageId != ''){
			$this->User_model->otp_log();
			
			echo true;
		} else {
			echo false;
		}
		
		
 
	} 
	
	public function validate_otp(){
		
		
		$otp = $this->input->post('otp');
		
		$uid = $this->session->userdata('user_id');
		$emp_id = $this->session->userdata('emp_id');
		
		$getDetails = $this->User_model->getUserDetailsById($uid,$emp_id);
		
		//print_r($getDetails); 
		//die;
		
		$get_otp = $getDetails[0]['SSU_OTP'];
		$get_otp_dec = base64_decode(base64_decode(base64_decode($get_otp)));
		
		if($get_otp_dec == $otp){ 
			$this->session->set_userdata('sec_logged_in',true);
			echo true;
		} else {  
			echo false;
		}
	}
	
	public function change_spassword(){
		
		$oldPassword = $this->input->post('oldPass');
		$newPassword = $this->input->post('newPass');
		$conPassword = $this->input->post('conPass');		
		$uid = $this->session->userdata('user_id');
		
		$get_old_sPass = $this->User_model->validate_secondary_pass($uid); 
		
		
		if($this->encrypt->decode($get_old_sPass['SSU_SEC_PASSWORD']) === $oldPassword){
			
			if($conPassword===$newPassword){
			$changed = $this->User_model->change_spass($this->encrypt->encode($newPassword),$uid);
			if($changed == true){
				$this->session->set_flashdata('msg', '<p style="color:green">Updated successfully</p>');
				redirect('login/sPass_change');
			}
			}else{
				$this->session->set_flashdata('msg', '<p style="color:red">New password and Confirm Password does not match !</p>');
				redirect('login/sPass_change');
			}
			
		}else{
			$this->session->set_flashdata('msg', '<p style="color:red">The old password does not match with our records ! Please try again..</p>');
			redirect('login/sPass_change'); 
		}		
		
	}
	
	public function sPass_change($msg = null){
		if($this->session->userdata('logged_in')){
			$this->load->view('sPass_change');
		} else {
			redirect('login'); 
		}
		
	}
	
	public function validate_spassword(){
		
		$formType = $this->input->post('formType');
		$secPassword = $this->input->post('secPassword');
		$uid = $this->session->userdata('user_id');
        	
		$validateSec = $this->User_model->validate_secondary_pass($uid);
		
		
		if($this->encrypt->decode($validateSec['SSU_SEC_PASSWORD']) == $secPassword){
			
		    $this->session->set_userdata('sec_logged_in',true);	
			echo true;
			
			
		
		} else {
			
			echo false;
			
			
		}
		
	}
	public function send_custom_sm(){
		// print_r("hi");exit;
		// ,"9790983603","9176759597"
		// $mobile = array("password" => "{tDzZzDwtvQ280", "mobile" => "9944121504","password" => "{tDzZzDwtvQ280", "mobile" => "9080960025","password" => "{tDzZzDwtvQ280", "mobile" => "9941852312");
		$mobile_data = array(array('Trace@#121236','9080960025'));
		// $otp = "{tDzZzDwtvQ249";
		// print_r($mobile_data);exit;
		// $testmobile = array(array('$tDzZzDwtv295','9080960025'),
		// array('$tDzZzDwtv296','9941852312'),array('$tDzZzDwtv296','9944121504'));
		// exit;
		foreach($mobile_data as $mob)
		{
			$otp_response = generateOTP($mob[0],trim($mob[1]));
			
			$otp_resp_dec = json_decode($otp_response);
			print_r($otp_resp_dec); echo "<br>";exit;
			// print_r($otp_resp_dec->messages[0]->messageId);exit;
			
			if($otp_resp_dec->messages[0]->messageId != ''){
				
				
				print_r($mob[1]); echo "-". true; echo "<br>";
			} else {
				print_r($mob[1]); echo "-". false; echo "<br>";
			}
		}
		
	}


	public function send_otp_test(){
		//echo 'test'; exit;
		//print_r($this->session->all_userdata()); exit;
		$mobile = '8610394785';
		$otp = rand(100000,999999);
		$otp_en = base64_encode(base64_encode(base64_encode($otp)));
		// $uid = $this->session->userdata('user_id');
		// $emp_id = $this->session->userdata('emp_id');
		
		//$this->User_model->update_user_otp($otp_en,$uid,$emp_id); 
		
		$otp_response = generateOTP($otp,trim($mobile));
		
		$otp_resp_dec = json_decode($otp_response);
		
		if($otp_resp_dec->messages[0]->messageId != ''){
			$this->User_model->otp_log();
			
			echo true;
		} else {
			echo false;
		}
		
	} 
	
}
