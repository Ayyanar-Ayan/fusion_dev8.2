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


 
 // CPP
 if($AppName == "cpp"){
	$appsConf = isset($config[$AppName])?$config[$AppName]:array();
	//print_r($appsConf);
	if($Action == "login"){
		if(!empty($appsConf))
		{
			$as = new SimpleSAML_Auth_Simple('sifynet-sp');
			$as->requireAuth();
			$attributes = $as->getAttributes();
			if($as->isAuthenticated()){
			$adfs->redirect_encode($appsConf["redirectURL"],$attributes); 
			//$adfs->redirect_encode("https://ws-test.sify.net/loginCheck.php?app=cpp",$attributes);
			}
		}
	}else
	if($Action == "logout"){
		$as = new SimpleSAML_Auth_Simple($AppName.'-sp');		
		$as->logout(array(
			//'ReturnTo' => 'http://223.31.220.17/asset_verification/',
			'ReturnTo' => 'https://fusion.sify.net/asset_verification/',
			'ReturnStateParam' => 'LogoutState',
			'ReturnStateStage' => 'MyLogoutState',
		));
	}
}else if($AppName == "asset"){
	$appsConf = isset($config[$AppName])?$config[$AppName]:array();
	//print_r($appsConf);
	if($Action == "login"){
		if(!empty($appsConf))
		{
			$as = new SimpleSAML_Auth_Simple('sifynet-sp');
			$as->requireAuth();
			$attributes = $as->getAttributes();
			if($as->isAuthenticated()){
			$adfs->redirect_encode($appsConf["redirectURL"],$attributes); 
			//$adfs->redirect_encode("http://223.31.220.17/asset_verification/validateUser.php?apps=fusion",$attributes);
			}
		}
	}else
	if($Action == "logout"){
		$as = new SimpleSAML_Auth_Simple($AppName.'-sp');		
		$as->logout(array(
			//'ReturnTo' => 'http://223.31.220.17/asset_verification/',
			'ReturnTo' => 'https://fusion.sify.net/asset_verification/',
			'ReturnStateParam' => 'LogoutState',
			'ReturnStateStage' => 'MyLogoutState',
		));
	}
}else if($AppName == "pro_portal"){
	$appsConf = isset($config[$AppName])?$config[$AppName]:array();
	//print_r($appsConf);
	if($Action == "login"){
		if(!empty($appsConf))
		{
			$as = new SimpleSAML_Auth_Simple('sifynet-sp');
			$as->requireAuth();
			$attributes = $as->getAttributes();
			if($as->isAuthenticated()){
			$adfs->redirect_encode($appsConf["redirectURL"],$attributes); 
			//$adfs->redirect_encode("http://223.31.220.17/asset_verification/validateUser.php?apps=fusion",$attributes);
			}
		}
	}else
	if($Action == "logout"){
		$as = new SimpleSAML_Auth_Simple($AppName.'-sp');		
		$as->logout(array(
			//'ReturnTo' => 'http://223.31.220.17/asset_verification/',
			'ReturnTo' => 'https://fusion.sify.net/asset_verification/',
			'ReturnStateParam' => 'LogoutState',
			'ReturnStateStage' => 'MyLogoutState',
		));
	}
}else if($AppName != ""){   // Fusion
	$appsConf = isset($config[$AppName])?$config[$AppName]:array();
	//print_r($appsConf);
	if($Action == "login"){
		if(!empty($appsConf))
		{
			$as = new SimpleSAML_Auth_Simple('sifynet-sp');
			$as->requireAuth();
			$attributes = $as->getAttributes();
			if($as->isAuthenticated()){
			$adfs->redirect_encode($appsConf["redirectURL"],$attributes); 
// $adfs->redirect_encode("https://apps.sify.net/fusion/validate_adfs.php?apps=fusion",$attributes);
			}
		}
	}else
	if($Action == "logout"){
		$as = new SimpleSAML_Auth_Simple($AppName.'-sp');		
		$as->logout(array(
			'ReturnTo' => 'https://fusion.sify.net/index.php',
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
