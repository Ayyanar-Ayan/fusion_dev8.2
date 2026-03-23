<?php 
session_start();
include("db_connection.php");
include("header_dashboard.php");
$userid		= $_SESSION['si_userid'];
//$userid		= '3855';
$reqid		= $_REQUEST['reqid'];

function get_name($id)
{
	$sqlname = "select name from satmis.si_users where userid = '".$id."' ";
	$resname = mysql_query($sqlname);
	$rowname = mysql_fetch_row($resname);
	return $rowname[0];
}

$sqlpending = "SELECT mn.reqid , mn.conuserid , mn.from_date , mn.to_date , mn.total_amount , mn.city , mn.req_date FROM satmis.ctr_local_main mn WHERE mn.reqid = '".$reqid."' ";
$respending = mysql_query($sqlpending);
while($rowpending = mysql_fetch_array($respending))
{
	$req		= $rowpending['reqid'];
	$requserid  = $rowpending['conuserid']; 
	$reqdate	= $rowpending['req_date'];
	$reqfrom_dt	= $rowpending['from_date'];
	$reqto_dt	= $rowpending['to_date'];
	$tot_amt	= $rowpending['total_amount'];
	$city		= $rowpending['city'];
}	

$sql_details = "select a.conuserid , a.name , b.ccname , a.locid from satmis.si_conusers a left join si_ccmaster b on a.ccid=b.ccid where a.conuserid = '".$requserid."' ";
$res_details = mysql_query($sql_details);
while($row_details = mysql_fetch_array($res_details))
{
	$conuserid	 = $row_details['conuserid'];
	$ccname		 = $row_details['ccname'];
	$reqname	 = $row_details['name'];
	$locid		 = $row_details['locid'];
}

$sql_loc_details = "select locname from satmis.si_locationmaster where locid = '".$locid."' ";
$res_loc_details = mysql_query($sql_loc_details);
$row_loc_details = mysql_fetch_row($res_loc_details);
$locname		 = strtoupper($row_loc_details[0]);

$sql_loc_details1 = "select locname from satmis.si_locationmaster where locid = '".$city."' ";
$res_loc_details1 = mysql_query($sql_loc_details1);
$row_loc_details1 = mysql_fetch_row($res_loc_details1);
$city		 	  = strtoupper($row_loc_details1[0]);

?>
<style>
.tableheader {
	font-family:Arial,Helvetica,sans-serif;
	font-size:14px;
	color:white;
	font-weight: bold;
	padding: 5px 0 5px 5px;
	position: relative;
	z-index: 10;
}
.tablebody1 {
    background-color: #FFFFFF;
    color: #190325;
    font-family: Tahoma,Arial,Verdana,"Times New Roman";
    font-size: 11px;
}
table { 
	line-height: 30px;
}
td {
	font-size: 14px !important
}
.titletag
{
	font-size: 180%;
}
</style>
<script>
function F_ValidateSubmit()
{
	var AppComments = document.FrmApprv.appcomm.value;
	AppComments 	= AppComments.trim();
	var AppAmount 	= document.FrmApprv.appamt.value;
	AppAmount 		= AppAmount.trim();		
	if(AppAmount == '')
	{
		alert("Please enter Claim Balance Amount");	
		document.FrmApprv.appamt.focus();	
		return false;
	}
	if(isNaN(AppAmount))
	{
		alert("Please enter Valid Claim Balance Amount");
		document.FrmApprv.appamt.focus();		
		return false;
	}
	if(AppComments == '')
	{
		alert("Please enter Approver Comments");	
		document.FrmApprv.appcomm.focus();	
		return false;
	}
	if(!((document.FrmApprv.submitbtn[0].checked) || (document.FrmApprv.submitbtn[1].checked))) 
	{
		alert("Please select Approve/Reject");
		return false;
	}	
}
</script>
<?php
include_once('topbar.php'); 
include_once('sidebar.php'); 
?>
<main id="main" class="main">

    <div class="pagetitle">
      <h1>Contract Local Conveyance Claim</h1>
      <nav>
        <ol class="breadcrumb">
          <li class="breadcrumb-item"><a href="#">Claims</a></li>
          <li class="breadcrumb-item">Approver Dashboard </li>               
        </ol>     
      </nav>
    </div><!-- End Page Title -->
	
    <section class="section">
<div style="margin:20px 0 20px 0">
	<form name="FrmApprv" method="post">
	<table align="right" width="100%" cellpading="3" cellspacing="3">
		<tr>
			<td colspan="2" align="center" class="headertext" height="40" valign="middle" style="font-family:Arial,Helvetica,sans-serif;font-size:18px;"><bold>Contract Local Conveyance Claim</bold></td>
		</tr>
		<tr>
			<td align="center" width="30%" valign="top">
				<table width="100%" cellpadding="5" cellspacing="1" border="0" style="background-color: #97c33d; margin-top:20px">
					<tr style="text-align:center">
						<td class="tableheader">Request ID</td>						
						<td class="tableheader">Requested By</td>
						<td class="tableheader">Cost Center</td>
						<td class="tableheader">Requested Date</td>
						<td class="tableheader">Location</td>																			
					</tr>				
					<tr>
						<td class="tablebody1" align="center" style="background-color:{$color}"><?php echo $reqid; ?></td>
						<td class="tablebody1" align="center" style="background-color:{$color}"><?php echo $conuserid ." - ". $reqname; ?></td>
						<td class="tablebody1" align="center" style="background-color:{$color}"><?php echo $ccname; ?></td>
						<td class="tablebody1" align="center" style="background-color:{$color}"><?php echo $reqdate; ?></td>
						<td class="tablebody1" align="center" style="background-color:{$color}"><?php echo $locname; ?></td>												
					</tr>
				</table>
			</td>			
		</tr>
		<?php 
		$sql_km_details = "SELECT round(sum(Kms),1) FROM ctr_local_details WHERE reqid = '".$reqid."' ";
		$res_km_details = mysql_query($sql_km_details);
		$row_km_details = mysql_fetch_row($res_km_details);
		$tot_kms		= $row_km_details[0];
		
		$sql_claim_amt  = "SELECT sum(amount) FROM ctr_local_details WHERE reqid = '".$reqid."' ";
		$res_claim_amt  = mysql_query($sql_claim_amt);
		$row_claim_amt  = mysql_fetch_row($res_claim_amt);
		$claimed_amt	= $row_claim_amt[0];
		?>
		<tr><td>&nbsp;</td></tr>
		<tr>
			<td align="center" width="30%" valign="top">
				<table  width="100%" cellpadding="5" cellspacing="1" border="0" style="background-color: #97c33d; margin-top:20px">
					<tr style="text-align:center">
						<th class="tableheader">From Date</td>						
						<th class="tableheader">To Date</td>
						<th class="tableheader">Total Kms</td>
						<th class="tableheader">Claimed Amount</td>
						<th class="tableheader">Total Approved Amount</td>
						<th class="tableheader">City</td>								
					</tr>				
					<tr>
						<td class="tablebody1" align="center" style="background-color:{$color}"><?php echo $reqfrom_dt; ?></td>
						<td class="tablebody1" align="center" style="background-color:{$color}"><?php echo $reqto_dt; ?></td>
						<td class="tablebody1" align="center" style="background-color:{$color}"><?php echo $tot_kms; ?></td>
						<td class="tablebody1" align="center" style="background-color:{$color}"><?php echo $claimed_amt; ?></td>
						<td class="tablebody1" align="center" style="background-color:{$color}"><?php echo $tot_amt; ?></td>
						<td class="tablebody1" align="center" style="background-color:{$color}"><?php echo $city; ?></td>																	
					</tr>
				</table>
			</td>			
		</tr>
		<tr><td>&nbsp;</td></tr>
		<tr>
			<td align="center" width="30%" valign="top" style="font-family:Arial,Helvetica,sans-serif;font-size:14px;"><b>Travel Details</b>
				<table width="100%" cellpadding="5" cellspacing="1" border="0" style="background-color:#97c33d; margin-top:20px">
					<tr style="text-align:center">
						<td class="tableheader">Travel Date</td>						
						<td class="tableheader">Expense Head(in Kms)</td>
						<td class="tableheader">Nature Of Expense</td>
						<td class="tableheader">Amount</td>																			
					</tr>	
					<?php 
					$sql_travel_details = "SELECT travel_date , Kms , comments , amount  FROM ctr_local_details WHERE reqid = '".$reqid."' ";
					$res_travel_details = mysql_query($sql_travel_details);
					while($row_travel_details = mysql_fetch_array($res_travel_details))
					{						
					?>			
						<tr>
							<td class="tablebody1" align="center" style="background-color:{$color}"><?php echo $row_travel_details['travel_date']; ?></td>
							<td class="tablebody1" align="center" style="background-color:{$color}"><?php echo $row_travel_details['Kms']; ?></td>
							<td class="tablebody1" align="center" style="background-color:{$color}"><?php echo $row_travel_details['comments']; ?></td>
							<td class="tablebody1" align="center" style="background-color:{$color}"><?php echo $row_travel_details['amount']; ?></td>
						</tr>
					<?php 
					}
					?>
				</table>
			</td>			
		</tr>
		<tr><td>&nbsp;</td></tr>
		<tr>
			<td align="center" width="30%" valign="top" style="font-family:Arial,Helvetica,sans-serif;font-size:14px;"><b>Approval Details</b>
				<table class = "table table-bordered table-striped" width="100%" cellpadding="5" cellspacing="1" border="0" style="background-color:#97c33d; margin-top:20px">
					<tr style="text-align:center;background-color: #97c33d;">
						<td class="tableheader">Approver Name</td>						
						<td class="tableheader">Approver Status</td>
						<td class="tableheader">Approved Amount</td>
						<td class="tableheader">Approver Comments</td>
						<td class="tableheader">Approver Date</td>																			
					</tr>	
					<?php 
					$sql_app_details = "SELECT approver_id, approved_amt , status , remarks , approved_date FROM satmis.ctr_local_approval where reqid = '".$reqid."' ";
					$res_app_details = mysql_query($sql_app_details);
					while($row_app_details = mysql_fetch_array($res_app_details))
					{
						$app_name = get_name ($row_app_details['approver_id']);
						if($app_name == '')
							$app_name = $row_app_details['approver_id'];
						
						if($row_app_details['status'] == '1')
							$row_app_details['status'] = "Approved";
						else if($row_app_details['status'] == '2')
							$row_app_details['status'] = "Rejected";
						
						if($row_app_details['approved_date'] == '0000-00-00 00:00:00')
							$row_app_details['approved_date'] = '';
					?>			
						<tr>
							<td class="tablebody1" align="center" style="background-color:{$color}"><?php echo $app_name; ?></td>
							<td class="tablebody1" align="center" style="background-color:{$color}"><?php echo $row_app_details['status']; ?></td>
							<td class="tablebody1" align="center" style="background-color:{$color}"><?php echo $row_app_details['approved_amt']; ?></td>
							<td class="tablebody1" align="center" style="background-color:{$color}"><?php echo $row_app_details['remarks']; ?></td>
							<td class="tablebody1" align="center" style="background-color:{$color}"><?php echo $row_app_details['approved_date']; ?></td>						
						</tr>
					<?php 
					}
					?>
				</table>
			</td>			
		</tr>
		<tr><td>&nbsp;</td></tr>
		<?php 
		//Checking this request rejected earlier.
		$sql_reject = "select status from satmis.ctr_local_approval where reqid = '$reqid' and status = '2' ";
		$res_reject = mysql_query($sql_reject);
		$row_rejectcount= mysql_num_rows($res_reject);
		
		$sql_select = "select status from satmis.ctr_local_approval where approver_id = '".$userid."' and reqid = '$reqid' ";
		$res_select = mysql_query($sql_select);
		$row_select = mysql_fetch_row($res_select);
		$row_count	= mysql_num_rows($res_select);
		if(($row_count > 0) && ($row_select[0] == '') && ($row_rejectcount == 0))
		{
		?>
			<tr>
				<td>
					<table  class = "table table-bordered table-striped" align="center">
						<tr>
							<td class="tablebody1" style="font-size:12px;">Claim Balance Amount</td>
							<td><input type="text" name="appamt" maxlength="10" value="<?php echo $tot_amt ;?>"></td>
						</tr>
					</table>
				</td>			
			</tr>
			<tr>
				<td>
					<table class = "table table-bordered table-striped" align="center">
						<tr>
							<td class="tablebody1" style="font-size:12px;">Approver Comments</td>
							<td><textarea rows="4" cols="50" name="appcomm"></textarea></td>
						</tr>
					</table>
				</td>			
			</tr>	
			<tr><td>&nbsp;</td></tr>
			<tr>
				<td>
					<table class = "table table-bordered table-striped" align="center">
						<tr align="center">
							<td class="tablebody1">
								<input type="radio" name="submitbtn" value="1">Approve
								<input type="radio" name="submitbtn" value="2">Reject
							</td>
						</tr>
						<tr><td>&nbsp;</td></tr>
						<tr>
							<td>
								<INPUT class="button btn-success" type="button" name="submit" value="Back" onclick="javascript:window.history.back();">
								<INPUT class="button btn-success" type="submit" name="submit" value="Submit" onClick="return F_ValidateSubmit();">
							</td>
						</tr>
					</table>
				</td>			
			</tr>
		<?php 
		}else {			
		?>	
		<tr>
			<td>
				<table class = "table table-bordered table-striped" align="center" style="background-color: #E1E1E1;">
					<tr>					
						<td>
							<INPUT class="button btn-success" type="button" name="submit" value="Back" onclick="javascript:window.history.back();">
						</td>
					</tr>
				</table>
			</td>			
		</tr>
		<?php } ?>	
	</table>
	</form>
</div>
	  </div>
    </section>	  
</main>

<?php 
if(isset($_REQUEST['submit']))
{
	$app_comments = $_REQUEST['appcomm'];
	$app_submit   = $_REQUEST['submitbtn'];
	$userid		  = $_SESSION['si_userid'];
	$reqid		  = $_REQUEST['reqid'];
	$appamt		  = $_REQUEST['appamt'];	
	
	if($appamt <= $tot_amt)
	{	
		$sql_update = "update satmis.ctr_local_approval set approved_amt = '$appamt' , status = '$app_submit' , remarks = '".$app_comments."' , approved_date = now() where approver_id = '".$userid."' and reqid = '$reqid' ";
		mysql_query($sql_update);
		$sql_update1 = "update satmis.ctr_local_main set total_amount = '$appamt' where reqid = '$reqid' ";
		mysql_query($sql_update1);
		echo "<script>alert('Request ID ".$reqid." Updated Successfully.');window.location.href = 'claim_app_dashboard.php';</script>";	
	}
	else
	{
		echo "<script>alert('Claim Approved Amount cannot exceed Total Amount.');</script>";
	}
}
?>
