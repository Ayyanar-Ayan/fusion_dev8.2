<?php
############################################################################
# ORGANIZATION : SIFY TECHNOLOGIES LIMITED
# DEVELOPED BY : MURALI.RAVINDRAN
# DATE		   : MONDAY, SEP 03 2012
# DESCRIPTION  : USER AUTHENTICATION CLASS
############################################################################
class Authenticator 
{

	private $db = null;

	/**
	     * Constructor
	     */
	public function __construct()
	{
		$this->db = new DBObject('FUS_DOT_USER',array('FDU_USERNAME'));
	}
	# Checks if user exists for given user name and password with either Active or Grace status.

	public function Authenticate($userName)
	{
		$fields = '';
		$condition = "upper(FDU_USERNAME)='".strtoupper($userName)."' AND FDU_ACTIVE_STATUS='Y'";
        
		$result = $this->db->SelectRows($fields,$condition);
		//print_pre($result); exit;

		
		if (!$result)
		{
			 
			return 'ERROR';
		}

		$userRecords = $result;

		//$userObj = new FUS_USER_APPMASTER($userRecords[0]['FUA_USERID']);
		
		/* $userSessionObj 				= new UserSession();
		$userSessionObj->UserId 		= $userObj->FUA_USERID;
		$userSessionObj->UserLogin 		= $userName;
		$userSessionObj->UserName 		= $userObj->FUA_FULLNAME;
		$userSessionObj->UserStatus 	= $userObj->FUA_STATUS;
		$userSessionObj->UserType 		= $userObj->FUA_USERTYPE_ID;
		$userSessionObj->UserLocation 	= $userObj->getCityName($userObj->FUA_LOCATIONID);
		$userSessionObj->UserEmailId 	= trim($userObj->FUA_EMAIL);
		$userSessionObj->UserRegion 	= $userObj->getRegionName($userObj->FUA_REGION);
		$userSessionObj->UserRegionId 	= $userObj->FUA_REGION;
		$userSessionObj->partnerId 		= $userObj->FUA_PARTNER_NUMBER; */
		
		$arrUser = array();
		$arrUser['UserId']    = $userRecords[0]['FDU_ID'];
		$arrUser['UserLogin'] = $userRecords[0]['FDU_USERNAME'];
		$arrUser['UserName']  = $userRecords[0]['FDU_USERNAME'];
		$arrUser['Region']    = $userRecords[0]['FDU_REGION'];
		$arrUser['State']     = $userRecords[0]['FDU_STATE'];
		return $arrUser;


	}


	# Checks whether User is Logged in or not

	public static function IsUserLoggedIn()
	{
		$userSession = HttpRequest::GetSessionParm('USER_SESSION');
		if (null == $userSession)
		{
			return false;
		}
		return true;
	}


	# Authenticate Login By User Name

	public  function AuthenticateLogin($userName)
	{
		$fields = '';
		$condition = "";
		$result = $this->db->SelectRows();
		$userRecords = $result;
		if (count($userRecords) !== 1)
		{
			return new Error(I18n::Get('invalid_user'));
		}
	}
}
?>