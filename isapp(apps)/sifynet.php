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
 // echo $AppName ;
  // echo $Action ;


if($AppName != ""){
	$appsConf = isset($config[$AppName])?$config[$AppName]:array();
	// print_r($appsConf);
	// echo "here";die;
	if($Action == "login"){
		if(!empty($appsConf))
		{
			$as = new SimpleSAML_Auth_Simple($AppName.'-sp');
			$as->requireAuth();
			$attributes = $as->getAttributes();
			print_r(	$attributes );
			if($as->isAuthenticated()){
				$adfs->redirect_encode($appsConf["redirectURL"],$attributes); 
			}
		}
	}else
	if($Action == "logout"){
		$as = new SimpleSAML_Auth_Simple($AppName.'-sp');		
		$as->logout(array('ReturnTo' => 'http://sifynet.sify.net/sifynet_v1/index.php'));
	}
}else
{
	$adfs->errorCode = 1;
	$adfs->displayErrors();
}

?>