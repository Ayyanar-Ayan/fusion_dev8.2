<?php
###############################################################################################
# ORGANIZATION : SIFY TECHNOLOGIES LIMITED
# DEVELOPED BY : KARUPPAIAH.R
# DATE		   : FRIDAY, JUNE 20 2009
# DESCRIPTION  : COMMON FILE
################################################################################################
set_time_limit(0);
$_SERVER['REMOTE_ADDR'] = (isset($_SERVER['HTTP_X_FORWARDED_FOR']) && $_SERVER['HTTP_X_FORWARDED_FOR'] !='')?$_SERVER['HTTP_X_FORWARDED_FOR']:$_SERVER['REMOTE_ADDR'];

if (!defined("ROOTPATH")) define("ROOTPATH",$_SERVER['DOCUMENT_ROOT'].'/');
if (!defined("LINK_PATH")) define("LINK_PATH",'https://'.$_SERVER['HTTP_HOST'].'/');
if (!defined("VENDOR_PATH")) define("VENDOR_PATH",'https://apps.sify.net/dopdongle/upload/');
if (!defined("JSPATH")) define("JSPATH",'https://'.$_SERVER['HTTP_HOST'].'/js/');
if (!defined("CSSPATH")) define("CSSPATH",'https://'.$_SERVER['HTTP_HOST'].'/css/');
if (!defined("IMGPATH")) define("IMGPATH",'https://'.$_SERVER['HTTP_HOST'].'/images/');
/*** Sets some INI Variables **/
ini_set("error_reporting", E_ALL);
ini_set("display_errors", "On");

ini_set("post_max_size", "30M");
ini_set("upload_max_filesize", "10M");
ini_set("memory_limit", -1 );	
			
// **PREVENTING SESSION HIJACKING** Added BY Manikandan
// Prevents javascript XSS attacks aimed to steal the session ID
 ini_set('session.cookie_httponly', 1);

// Adds entropy into the randomization of the session ID, as PHP's random number
// generator has some known flaws
//ini_set('session.entropy_file', '/data/sesion');

// Uses a strong hash
ini_set('session.hash_function', 'fusion');

// **PREVENTING SESSION FIXATION**
// Session ID cannot be passed through URLs
//ini_set('session.use_only_cookies', 1);

// **** Completed Session HiJacking *****

												  
######################################################INCLUDE DB CLASSES START ################
/*
db/folter  			= live server changes file. [DB LINK WE HAVE IN ORACLEDBOBJECT.CLASS.PHP][link2CPM]
common.php  		= live server changes file.
registration folder = live server changes file. [DB LINK WE HAVE IN FUS_REGISTRATION.CLASS.PHP][link2APEX]
*/
//error_reporting(E_ALL);
//require_once(ROOTPATH."classes/fus_common_function.php");
 

#####################################################INCLUDE DB CLASSES START ################
require_once(ROOTPATH."customer_feasibility/db/oracledbobject.class.php");
######################################################INCLUDE COMMON CLASSES START#############

function __autoload($class_name) {
	$path = ROOTPATH."/classes/";
	if(file_exists($path.strtolower($class_name). '.class.php')) {
		require_once($path.strtolower($class_name). '.class.php');
	}
	//if class file path is not found, write the class file 
	/*else{		
		$myFile = $path."testFile.txt";
		$fh = fopen($myFile, 'a+') or die("can't open file");
		$stringData = "Unable to load $path.$class_name";
		fwrite($fh, $stringData);		
		fclose($fh);
	}*/
}
#SATHISH : DEMO VARIABLES
######################################################INCLUDE TABLE CLASSES END ################ $
global $array_declaration,$max_no_upl_files,$upl_files_extn;

$array_declaration = array("lastmile_encapsulation"=>"PPP~HDLC~FRAME-RELAY~DOT1Q","wan_ip"=>"Sify~Customer",
"lan_ip"=>"Sify~Customer","lan_ip_subnet"=>"32~31~30~29~28~27~26~25~24~23~22~21~20~19~18~17~16",
"public_ip_subnet"=>"32~31~30~29~28~27~26","wan_ip_subnet"=>"32~30~29~28~27~26","fallBack"=>"Yes~No~Not Applicable",
"rouProt"=>"BGP~OSPF~RIP~STATIC~EIGRP","YesNo"=>"Yes~No","sinMul"=>"Single~MultiHoming","prefSify"=>"Primary~Secondary~Tertiary~Quaternary~Quinary",
"routInfo"=>"Default~Partial~Full","slaType"=>"Standard~Custom","sla_Standard"=>"Link Utilisation~Availability",
"sla_Custom"=>"Link Utilisation~Availability~CE Router CPU~CE Router Memory~SIFY Backbone Grid~COS Report~CE-CE Jitter~CE-CE Packet loss~CE-CE Latency~POP to ASR IPSLA Report",
"polling"=>"SU Polling~Inter Polling~Car Polling~QOS Polling~ICMP Monitoring","mplsNWork"=>"FULLMESH~HUB and SPOKE",
"cosType"=>"Required in core~Required in last Mile~Both Core and last Mile","aModemOwner"=>"Customer~Sify~BSO",
"InterType"=>"G.703~V.35~Ethernet~MET~BNC~Fiber-Optical~Fiber-Electrical~Any of the above~Not Applicable","bandwidth"=>"Kbps~Mbps",
"pro_name"=>"TATA~HCL~AIRTEL~HUGHES","LLTermination"=>"POP~BaseStation","aMastType"=>"Wall~Pole~Tripod~Tower","TowerDep"=>"Ground~Roof",
"aWLMode"=>"Bridged~Routed","buildMon"=>"3~6~9~12~15~18~21~24",
"LocLType"=>"FIBER~Metro Ethernet~Metro~3G Datacard~4G Datacard~ISDN~Leased Line~Nailed ISDN~Ethernet~Wireless~PSTN~VSAT~BSO Wireless~BSO Wireline",
"auth_method"=>"Pre-shared key~Certificate","dif_hel_grp"=>"Group 2~Group 5",
"encrypt_alg"=>"DES 128~DES 192~DES 256~3 DES","hash_alg"=>"MD5~SHA",
"sa_life"=>"86400~28800~Custom value","encaps"=>"ESP~AH","sfa_lm_change_list"=>"Leased Line~Metro~Ethernet~Metro Ethernet~FIBER~Wimax~3G Datacard~4G Datacard~4G LTE~BSO Wireline~VSAT",
"olm_list"=>"Broadband~Others","mits_ho_loc"=>"Airoli~Ahmadabad~Bangalore~Delhi~Jayanagar~Kolkata~Noida~Pune~Prabadevi~Rabale~Tidel~Vashi~Others",
"po_activity"=>"New-Link~Upgrade~Downgrade~Shift~Cross-connect~Cross-connect with Leased Line~Upgrade-Shift~Downgrade-Shift");

// FILE UPLOAD CONTROL ATTRIBUTES
$max_no_upl_files = 1;
$upl_files_extn = "doc|docx|txt|rtf|pdf|xls|xlsx|jpeg|jpg|csv|DOC|DOCX|TXT|RTF|PDF|XLS|XLSX|JPEG|JPG|CSV|ZIP|zip|RAR|rar";
######################################################INCLUDE TABLE CLASSES END ################ $
#KALAI ARASI M 25-JAN-2018
#TO GET CUST NUMBER FOR DOP
### Commented by Mani 23-Nov-18 Due to creating more error ###
//$dop_org_query = "select FCDIO_VALUES from FUS_CONN_DOP_INV_ORG where fcdio_status='Y' and FCDIO_INV_TYPE='DOP'";
//$dop_org = DB::ExecuteQuery($dop_org_query);
//if($dop_org){
   // define('CUST_NO', $dop_org[0]['FCDIO_VALUES']);
//}

 define('CUST_NO', '400220');

?>
