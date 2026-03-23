<?php
session_start();
include("../db_connection.php");
include("../header_dashboard.php");
$id		= $_SESSION['si_userid'];
include_once('../topbar.php'); 
include_once('../sidebar.php'); 

$_SESSION['checkempid'] = $_SESSION['si_userid'];
$check_empid = $_SESSION['si_userid'];
$si_userid = $_SESSION['si_userid'];

$si_userid_enc = base64_encode(base64_encode($_SESSION['si_userid']));


if($_REQUEST['calender'] != ''){
	$_SESSION['emp_id_pdf'] = $_SESSION['si_userid'];
	$_SESSION['calender_pdf'] = $_REQUEST['calender'];
}

?>
<script type="text/javascript">
function appLetterView(){

	frm = document.frmAppraisal;

	//winOpen =  openWindow('');
	//frm.target='Popup';

	frm.method='post';
	//frm.action='temp_info.php';
	frm.submit();


}

</script> 
  
 <main id="main" class="main">
<table class='formContainer' border="0"  align="center" cellspacing='0' class="tblbdr"  cellpadding='0'  width='100%'>
    <tr>
<td colspan="3">
 <tr>
 <td colspan="3"> 

<table width="100%" cellspacing="0" cellpadding="2"  class="tblbdr">
<tbody>
<tr>
<td  colspan="2" align="center">
 <table bgcolor="#606a74" height="30" width="100%" cellspacing="0" cellpadding="0" border="0">
 <tbody>
	<tr>
	 <td width='100%' align='center' >
	<span style="color:#ffffff; font-size:16px;width: 100%;" class="btn btn-primary btn-lg btn-block" > <b> View Appraisal Letter</b> </span>
	 </td>
	 </tr>							  
 </tbody>
 </table>
</td>
</tr>
<tr>
<td height="20px" colspan="2" align="center">
<?php //include("app_assocdet.php") ?>
</td>
</tr>
<form   name='frmAppraisal'  action=""  method='POST'> 	
<input type="hidden" value="<?php echo $si_userid_enc ?>" name="empno">
<input type="hidden" value="<?php echo $si_userid_enc; ?>" name="emp_id">
<input type="hidden" value="1" name="close_op">
<input type="hidden" value="<?php echo $random_data ?>" name="random_data">

<tr>
<td width="40%" ></td>
<td width="60%">&nbsp;</td>
</tr>
<tr>
<td  style="padding-right:10px;" align="right">
 Appraisal Calendar 
</td>
<td> 
<select id="calender"  class="form-select" name="calender" onChange="javascript:appLetterView();" onKeyUp="javascript:appLetterView();" style="width: 50%;" >		  
		 	<option value="">Select One</option>			 
<?php			
$sqlcon = "select app_pms_cal_code from satmis.si_applet_userdet where app_empno = '$si_userid' and app_pms_cal_code = 37";
//$sqlcon = "select app_pms_cal_code from satmis.si_applet_userdet where app_empno = '6446' and app_pms_cal_code = 37";
$rescon = mysql_query($sqlcon);
while ($rowcon = mysql_fetch_array($rescon)){

			//$sqllet = "SELECT calid,caldesc FROM si_pms_calendarmaster WHERE status ='0' and calid= '".$rowcon['app_pms_cal_code']."' ";
			$sqllet = "SELECT calid,caldesc FROM si_pms_calendarmaster WHERE status ='0' and calid= '37' ";
			$cal_res = mysql_query($sqllet);
			
			while ($row_res = mysql_fetch_array($cal_res)){
			?>				
			<option value="<?php echo $row_res['calid'];?>" ><?php echo preg_replace('/[^A-Za-z0-9 \-]/', '-',$row_res['caldesc']); ?></option>		
		   <?php
			} 
}
?>
</select>
</td>
</tr>
<tr>
<td height="20px" colspan="2" align="center">
 
</td>
</tr>
 </form>	
<tr>
<td colspan="2"  align="center">

<?php include("appraisal_view.php") ?>
<!-- <iframe id="logingin_iframe" frameborder="0" width="100%"></iframe>-->
</td>
</tr>
 
  					  
</tbody>
</table>

<?php 
//include ("../includes/footer.php");
?>
</td>
    </tr>	
 
</table>
 </main>
 <a href="#" class="back-to-top d-flex align-items-center justify-content-center"><i class="bi bi-arrow-up-short"></i></a>

  <!-- Vendor JS Files -->
  <script src="../assets/vendor/apexcharts/apexcharts.min.js"></script>
  <script src="../assets/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
  <script src="../assets/vendor/chart.js/chart.min.js"></script>
  <script src="../assets/vendor/echarts/echarts.min.js"></script>
  <script src="../assets/vendor/quill/quill.min.js"></script>
  <script src="../assets/vendor/simple-datatables/simple-datatables.js"></script>
  <script src="../assets/vendor/tinymce/tinymce.min.js"></script>
  <script src="../assets/vendor/php-email-form/validate.js"></script>

  <!-- Template Main JS File -->
  <script src="../assets/js/main.js"></script>

</body>

</html>  

  
 
