<?php
session_start();
include("../db_connection.php");
include("../header_dashboard.php");
$id		= $_SESSION['si_userid'];
include_once('../topbar.php'); 
include_once('../sidebar.php'); 
$res_app = array();
//echo $_SESSION['si_userid'];
$ext_id = base64_decode(base64_decode($_REQUEST['emp_id']));
$hr_access = array("victor.shyam", "balamurugan.swamy", "ayyanrappan.rayan","prabu.narayanasamy","susai.sebastian");
if (in_array($_SESSION['si_loginname'], $hr_access)) {
	$valid = true;
}
if($ext_id != $_SESSION['si_userid']) {
	exit;
}


$sql_app = "SELECT * FROM si_applet_userdet WHERE (app_pms_cal_code='".$_REQUEST['calender']."' AND app_empno = '".$ext_id."' )";
//$sql_app = "SELECT * FROM si_applet_userdet WHERE (app_pms_cal_code='".$_REQUEST['calender']."' AND app_empno = '6446' )";
$cal_res = mysql_query($sql_app);
$res_app =  mysql_fetch_array($cal_res);

if(0 > count($res_app) || '' == $res_app || '' == $ext_id || '' == $_REQUEST['calender'] ||  $res_app['app_template_no'] <= 0 ){

	echo '<table bgcolor="#ffffff"   width="600px" cellspacing=0 cellpadding="2" border="0" align=center class="tblbdr"></tr></td>';
	echo '<tr><td><center><span style="font-family:Trebuchet MS;font-size:12px;font-weight:bold;">Appraisal letter data not found </span></center>';
	echo '</table>';

}else{
	$sql_temp = "SELECT * FROM si_applet_templatemst where  TemplateSno ='".$res_app['app_template_no']."'";
	$cal_res1 = mysql_query($sql_temp);
	$res =  mysql_fetch_array($cal_res1);
	
	

?>
<style>

.no_data{		
font-size:12px;
font-weight:bold;
}

a.save_link{

		font-size:11px;

		background-image: url(../../images/pdficon_small.gif);

		background-position:left;

		background-repeat:no-repeat;

		display:block;

		width:75px;

		padding:4px;

		padding-left:6px;

		color:#0033cc;

		text-decoration:none;

	}



	a.save_link:hover{

		font-size:11px;

		width:75px;

		display:block;

		border:1px solid #a1c6eb;

		background-color:#f8fbff;

		padding:3px;

		padding-left:5px;

		color:#0033cc;

		text-decoration:none;

	} 
table{
font-size:12px;
font-family:verdana; 
}
  
.tdcls{ 
padding-left:5px;
padding-right:5px;  
background-color:#ffffff;
}
 
</style>
<html></html>
<head>
<script type="text/javascript">
function disableEnterKey(e)
{
	var key;
	if(window.event)
	key = window.event.keyCode; //IE
	else
	key = e.which; //firefox

	return (key != 13);
}

</script>
<title>Appraisal Letter</title>
</head>
<body oncontextmenu="return false;" onKeyPress="return disableEnterKey(event)">
 
 
 <table bgcolor="#606A74"   width="600px" cellspacing=0 cellpadding="2" border="0" align=center class="tblbdr">
								 
	
	<tr><td  class="tdcls"  colspan="2" ><b><img src="HR_LOGO.png" border="0" style="width: 19%;"> </b>
	<img src="com_logo.gif" style= "float:right;width: 17%;" border="0" ></td></tr>
	<tr><td class="tdcls"  colspan="2" ><b>&nbsp;</b></td></tr>
	<tr ><td class="tdcls"  colspan="2"><?php echo date('F d, Y',strtotime($res_app['app_lett_dt'])) ?> </td>
	 
	</tr>
	<tr><td class="tdcls"  colspan="2" ><b>&nbsp;</b></td></tr>
	<tr><td class="tdcls" colspan="2" ><?php echo $res_app['app_tit'].". ".$res_app['app_name'] ?></td></tr> 
	<tr><td  class="tdcls" colspan="2" >Emp No: <?php echo $res_app['app_empno'] ?></td></tr> 
	<tr><td class="tdcls" colspan="2"><?php echo $res_app['app_desig'] ?></td></tr> 
	<tr><td class="tdcls" colspan="2" ><?php echo $res_app['app_loc']  ?></td></tr> 
	<tr><td class="tdcls" colspan="2" ><b>&nbsp;</b></td></tr>
	<tr><td class="tdcls"  colspan="2" ><b>&nbsp;</b></td></tr>
	<tr><td class="tdcls" colspan="2" >Dear <?php echo $res_app['app_fname'] ?>,</td></tr>
	<tr><td class="tdcls"  colspan="2" ><b>&nbsp;</b></td></tr>
	<tr><td class="tdcls"  colspan="2" align="center"><b>Sub:  <?php 
	echo preg_replace('/[^A-Za-z0-9 \-]/', '-', $res['TemplateSubject']); ?> </b></td></tr>
	<tr><td class="tdcls"  colspan="2" ><b>&nbsp;</b></td></tr>
	<tr><td class="tdcls"  colspan="2" align="justify" >
<?php


##################################################################################################################### 
# FIND & REPLACE
$find_word = array("app_from_pp","app_to_pp","app_rating","app_desig","app_rev_desig","app_effect_date","app_rev_level","app_level","app_rev_total_ctc","app_rev_pbi","app_rev_ctc","app_slvc");
$res_app['app_desig'] = preg_replace('/[^A-Za-z0-9 \-]/', '-',$res_app['app_desig']);
$replace_word = array(date('F Y',strtotime($res_app['app_from_pp'])),
					date('F Y',strtotime($res_app['app_to_pp'])),
					$res_app['app_rating'],$res_app['app_desig'],
					$res_app['app_rev_desig'],
					date('F d, Y',strtotime($res_app['app_effect_date'])),
					$res_app['app_rev_level'] == '-'? $res_app['app_level'] : $res_app['app_rev_level'],
					$res_app['app_level'],
					number_format($res_app['app_rev_total_ctc']),
					number_format($res_app['app_rev_pbi']),
					number_format($res_app['app_rev_ctc']),number_format($res_app['app_slvc']));

$change = str_replace($find_word, $replace_word, $res[3]); 
echo $change;


?> </td></tr>
	<tr><td class="tdcls" colspan="2" height="30px" >&nbsp;</td></tr>
	<tr><td class="tdcls"  colspan="2" >Warm regards,</td></tr>
	<tr><td class="tdcls"  colspan="2" ><b><img src="<?php if(trim($res_app['app_sign_name'])=="Lalith Sharma"){ echo 'hr_sign.jpg';}else{echo 'sign_image.jpg';} ?>" height="40px" border="0"></b></td></tr>
	<tr><td class="tdcls" colspan="2" ><b><?php echo htmlentities($res_app['app_sign_name']) ?></b></td></tr>
	<tr><td class="tdcls" colspan="2" ><b><?php echo htmlentities($res_app['app_sign_desig']); ?></b></td></tr>
	<tr><td class="tdcls" colspan="2" >&nbsp;</td></tr>
	<tr><td class="tdcls" colspan="2" align="center" >
	
	<a href="app_letter_pdf.php" class="btn btn-primary" title="Save" class="save_link">Save as PDF</a>
	
	</td></tr>
	<?php if(trim($res_app['app_pms_cal_code'])> 83){ ?>
	<tr><td class="tdcls" colspan="2" >&nbsp;</td></tr>
	<!-- <tr><td class="tdcls"  colspan="2" ><b><img src="<?php if(substr($res_app['app_empno'],0,3)=="SIS"){ echo 'Footer_SIS.jpg';}else if(substr($res_app['app_empno'],0,3)=="SDS"){ echo 'Footer_SDSL.jpg';} else{echo 'STL.jpg';} ?>" height="80px" width="800px" border="0"></b></td></tr> -->
	<?php } ?>
</table>	 
</body>
</html>
 <?php
}

 ?>
