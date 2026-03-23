<?php


$si_allowmod = array();
$si_allowcat = array();
$si_allowscat = array();
$tbl_desg = "si_desgmaster";
$tbl_sbumaster = "si_sbumaster";
$tbl_location = "si_locationmaster";
session_start();
//print_r($_REQUEST); exit;
function dc($str){
	$str = base64_decode($str);
	$strArr	= explode('#',$str);
	return isset($strArr[1])?$strArr[1]:'';
}

$adStatusFlag	= false;
$adMsg			= 'Invalid user access';

if(isset($_REQUEST) && !empty($_REQUEST) && isset($_REQUEST["data"]) && !empty($_REQUEST["data"]) ){
	$adResp		= base64_decode(base64_decode($_REQUEST["data"]));
	parse_str($adResp, $adRespData);
	// var_dump($adRespData);die;
	//$adRespData["app"] == 'sifynet' ||
	if(isset($adRespData) && ( $adRespData["app"] == 'changepassword' )){
			$user			= ltrim(trim($adRespData["uid"]),'0');
			$username		= trim($adRespData["Mail"]);
			$adStatusFlag	= true;
	}
}
if($adRespData["app"] != 'changepassword'){
	include_once('db_connection.php');
	$user			= ltrim(trim($adRespData["uid"]),'0');
	$username		= trim($adRespData["Mail"]);
	$adStatusFlag	= true;
}



if(!$adStatusFlag){
	
	echo '<script type="text/javascript">
				alert("'.$adMsg.'");
				window.location.href = "https://sifynet.sify.net/";
		</script>';
}
else{

	if($adRespData["app"] != 'changepassword'){
		$user_check = "";
		$con_user = false;
		$tbl_user = "si_users";
		$tbl_contract = "si_conusers";
		$chkidquery = "select loginname from ".$tbl_user." where (userid = '$user' or loginname = '$user') and status=0";
		$chkidres = mysql_query($chkidquery);
		$chkidrow = mysql_fetch_array($chkidres);
		$user_check = $chkidrow["loginname"];

		############################################################################
		#CONTRACT USER
		############################################################################
		if($user_check == ""){ //
			$con_user = true;
			$chkidquery = "select vpnusername from ".$tbl_contract." where (conuserid = '$user' or vpnusername = '$user') and status = 0";
			$chkidres = mysql_query($chkidquery);
			$chkidrow = mysql_fetch_array($chkidres);
			$user_check = $chkidrow["vpnusername"];

		}

		$loginname = $user_check;
		$actualpass = $pass;
		$user = '';
		$pass = '';

		$invalidlogin = 0;
		if($con_user == false){ // CONTACT ID FALSE

			$query1 = "select userid, name, sbuid, locid, desgid from ".$tbl_user;
			$query1 .= " where loginname = '$loginname' and loginname != ''  and status = 0";

		}elseif ($con_user == true){ // CONTACT ID TRUE

			$query1 = "select conuserid as userid, name, sbuid, locid, desgid from ".$tbl_contract;
			$query1 .= " where vpnusername = '$loginname' and vpnusername != '' and status = 0" ;

		}

		$res = mysql_query($query1);
		$nr = mysql_num_rows($res);

		if ($nr == 0 )
		{
			mysql_close();
			header("Location: center.php?message=invlogin");
			exit;
		}
		$row = mysql_fetch_assoc($res);
		$userid = $row["userid"];
		$username =  $row["name"];
		$usersbu = $row["sbuid"];
		$userloc = $row["locid"];
		$userdesg = $row["desgid"];

		$contact_user = $con_user;
		$si_username = $username;
		$user = $loginname;	// Session Variable used in Infodesk
		$si_loginname = $loginname;
		$si_userid = $userid;
		$si_mod = $mod;
		$si_cat = $cat;
		$si_scat = $scat;
		$si_adminmod=$admin_mod;
		$si_adminloc=$admin_loc;

		if($myuserArry){
			$si_newuserid  =  trim($myuserArry[1]);
		}

		$si_usersbu = $usersbu;
		$si_userloc = $userloc;
		$si_userdesg = $userdesg;

		$sql_desg = "select desgname from ".$tbl_desg." where desgid = '$si_userdesg'";
		$res_desg = mysql_query($sql_desg);
		list($si_userdesgname) = mysql_fetch_row($res_desg);

		$sql_sbu = "select sbuname from ".$tbl_sbumaster." where sbuid = '$si_usersbu'";
		$res_sbu = mysql_query($sql_sbu);
		list($si_usersbuname) = mysql_fetch_row($res_sbu);

		function si_show_results($first)
		{
			$second=array();
			$runlist = explode (",", $first);
			$runcnt = count($runlist);
			for ( $runi=0; $runi < $runcnt; $runi++)
			{
				if ( $runlist[$runi] != "" )
				{
					$second[] = $runlist[$runi];
				}
			}
			return $second;
		}
		if ( $si_mod != "" ) { $si_allowmod = si_show_results($si_mod); }
		if ( $si_cat != "" ) {$si_allowcat = si_show_results($si_cat); }
		if ( $si_scat != "" ) {$si_allowscat = si_show_results($si_scat); }
		if ( $si_adminmod != "" ) {$si_allowadminmod = si_show_results($si_adminmod); }
		if ( $si_adminloc != "" ) {$si_allowadminloc = si_show_results($si_adminloc); }
		$folder = substr($REQUEST_URI,0,strpos($REQUEST_URI,"/sifynet_v1/")+8);
		$si_sitepath = "http://" . $HTTP_HOST . $folder;
		$si_arrlicense=$ArrLicensed;
		$sifynet_v1="sifynet_v1";
		session_start();
		@extract($_SESSION);

		$_SESSION['si_arrlicense'] = $si_arrlicense;
		$_SESSION['si_loginname'] = $si_loginname;
		$_SESSION['si_userid'] = $si_userid;
		$_SESSION['si_username'] = $si_username;
		$_SESSION['si_utcvar'] = $si_utcvar;
		$_SESSION['si_sesid'] = $si_sesid;
		$_SESSION['si_allowmod'] = $si_allowmod;
		$_SESSION['si_allowcat'] = $si_allowcat;
		$_SESSION['si_allowscat'] = $si_allowscat;
		$_SESSION['si_allowadminmod'] = $si_allowadminmod;
		$_SESSION['si_allowadminloc'] = $si_allowadminloc;
		$_SESSION['si_usersbu'] = $si_usersbu;
		$_SESSION['si_userloc'] = $si_userloc;
		$_SESSION['si_userdesg'] = $si_userdesg;
		$_SESSION['si_usersbuname'] = $si_usersbuname;
		$_SESSION['si_userdesgname'] = $si_userdesgname;
		$_SESSION['si_sitepath'] = $si_sitepath;
		$_SESSION['si_screenwd'] = $si_screenwd;
		$_SESSION['sifynet_v1'] = $sifynet_v1;
		$_SESSION['si_ietitle'] = $si_ietitle;
		$_SESSION['si_newuserid'] = $si_newuserid;
		//echo "<pre>";print_r($_SESSION);
	}		
	if($adStatusFlag && $adRespData["app"] == 'changepassword' ){





	echo '<script type="text/javascript">				 
				window.location.href = "https://sifynet.sify.net/sifynetchgpwd_test.php";
		</script>';
	}
	
	echo '<script type="text/javascript">
				window.location.href = "home.php";
			</script>';
}
exit;

?>