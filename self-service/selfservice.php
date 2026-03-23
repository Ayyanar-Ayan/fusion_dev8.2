<?php
/*********************
* Apps Name: ISAPPS internal 
* Created By : Manikandan
* Created ON : 09-Jul-18
* Description :
************************/
error_reporting(E_ALL);
ini_set("display_errors", 1);

 require_once ('../lib/_autoload.php');
 include("config.php");

 $AppName = isset($_REQUEST["app"])?$_REQUEST["app"]:"";
 $Action = isset($_REQUEST["action"])?$_REQUEST["action"]:"login";
 
if($AppName != ""){
	 
	$appsConf = isset($config[$AppName])?$config[$AppName]:array();
	//print_r($appsConf); exit;
	
	if($Action == "login"){
		if(!empty($appsConf))
		{
			$as = new SimpleSAML_Auth_Simple('sifynet-sp');
			$as->requireAuth();
			$attributes = $as->getAttributes();
			if($as->isAuthenticated()){
			$adfs->redirect_encode($appsConf["redirectURL"],$attributes); 
//$adfs->redirect_encode("https://apps.sify.net/self-service/compensation/login/validateUser",$attributes);
			}
		}
	}else
	if($Action == "logout"){
		$as = new SimpleSAML_Auth_Simple($AppName.'-sp');		
		$as->logout(array(
			'ReturnTo' => 'https://apps.sify.net/self-service/compensation/login/logout/',
			'ReturnStateParam' => 'LogoutState',
			'ReturnStateStage' => 'MyLogoutState',
		));
	}
}else
{
	$adfs->errorCode = 1;
	$adfs->displayErrors();
}

?>
