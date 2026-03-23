<link type="text/css" href="src/css/ui.datepicker.css" rel="stylesheet" />
<script type="text/javascript" src="src/js/jquery-1.3.2.min.js"></script>
<script type="text/javascript" src="src/js/jquery.multiFieldExtender-2.0.js"></script>
<!-- Datepicker -->
<link type="text/css" href="src/css/jquery-ui-1.8.21.custom.css" rel="stylesheet">
<script type="text/javascript" src="src/js/jquery-ui-1.8.21.custom.min.js"></script>
				
<style type="text/css">
	.form-control:disabled, .form-control[readonly] {
		background-color: #fff !important;
		opacity: 1;
	}
	.removeFields
	{
			color:red;
	}
	.addMoreFields
	{
			color:green;
	}
	body{
	  font-family:Verdana;
	  font-size:13px;
	}
	fieldset {
			border: none;	        
			margin: 15px;	        
		display: block;
	}
	a {
			color: black;
	}
	a:hover {
			color: maroon;
	}   
</style>
<script type="text/javascript">
		$(document).ready(function() {
			datepick();
		 });
		 function datepick()
		 {
			$('#from_date').datepicker({dateFormat:'dd-mm-yy'});
			$('#to_date').datepicker({dateFormat:'dd-mm-yy'});
			$('#txt_individualdate').datepicker({dateFormat:'dd-mm-yy'});
		 }
</script>		
<script type="text/javascript">
function isNumberKey(evt)
{
   var charCode = (evt.which) ? evt.which : event.keyCode;
   if (charCode != 46 && charCode > 31 && (charCode < 48 || charCode > 57))
   {
	   alert("Enter Only Numeric Values");
	   return false;
   }	
   return true;
}
function isSpaceKey(evt)
  {
	 var charCode = (evt.which) ? evt.which : event.keyCode;				         
	 if ((charCode < 65 || charCode > 90) && (charCode < 97 || charCode > 123) && charCode != 32 && charCode != 8 && charCode > 31 && (charCode < 48 || charCode > 57))
	 {
		 alert("Enter Only AlphaNumeric Values");
		 return false;
	 }   
	 return true;
  }
$(document).ready(function() {
	addMoreBtn();
}); 

function addMoreBtn(){
	$("#itemDetails").EnableMultiField();
		$("#itemDetailsEdit").EnableMultiField({
			 data:[{
							 itemName : "Test",
							 itemGaylords : "2",
							 itemDesc : "Test Desc",
							 itemDrpPackagingTypes : "4"
			 },
			 {
							 itemName : "Test 2",
							 itemGaylords : "3",
							 itemDesc : "Test Desc 3",
							 itemDrpPackagingTypes : "5"
			 }
			 ,
			 {
							 itemName : "Test 3",
							 itemGaylords : "4",
							 itemDesc : "Test Desc 4",
							 itemDrpPackagingTypes : "12"
			 }]
		});
	$("#itemDetailsEvent").EnableMultiField({
			   addEventCallback : function(newElem, clonnedFrom){
				newElem.find("input.date").datepicker({
					  showOn: "both",
					  buttonImage: "images/calendar.gif",
					  buttonImageOnly: true
				});
			   }
		});
}

function Ch_fieldtype(rate)
{
	var fieldtype 	= document.FrmTravel.fieldtype.value;
	var fromdate 	= document.FrmTravel.TxtFromDate.value;
	var todate 		= document.FrmTravel.TxtToDate.value;
	if(fieldtype == 'CS')
	{
		var enddate = '01-04-2015';
		var str1= enddate.split('-');
		var str2= todate.split('-');
		var t1 = new Date(str1[2], str1[1]-1, str1[0]);
		var t2 = new Date(str2[2], str2[1]-1, str2[0]);
		var diff = (t1 - t2) / (1000 * 3600 * 24);   
		if(diff > 0)
			fieldtype = '';
		else
			fieldtype = 'CS';
	}
	if(fieldtype == 'CS')
	{
		var cloneElement = jQuery('<tr><td><input type="checkbox" name="id[]" class="CLICK_ID"></td><td><INPUT type=text class="CLICK_ID" name=ClickID[] readonly></td><td><INPUT type=text name=TravelDate[] class="TRAVEL_DATE" readonly></td><td><INPUT type=text class="START_TIME" name=Starttime[] readonly></td><td><INPUT type=text class="END_TIME" name=Endtime[] readonly></td><td><INPUT type=text class="STATUS_NAME" name=Status[] readonly></td><td><INPUT type=text class="REASON" name=Reason[] readonly></td><td><input type="text" maxlength="5" name="travel_kmC[]" size="8" tabindex="5" onkeypress="return isNumberKey(event)" onBlur="javascript:MulAmtClick();"></td><td><input type="text" maxlength="5" name="travel_rateC[]" size="8" tabindex="5" value="'+rate+'" readonly></td><td><textarea align="center" recname="itemName" name="TxtCommentC[]" maxlength="254" onkeypress="return isSpaceKey(event)" cols="12"  rows="1" tabindex="6" style="width: 100px; height: 20px;"></textarea></td><td><input type="text" maxlength="10" name="travel_amtC[]" size="8" tabindex="7" onkeypress="return isNumberKey(event)" onFocus="javascript:MulAmtClick();" readonly></td></tr>');
		jQuery.ajax({
		type: "POST",
		url: 'ctr_local_ajax.php', 
		data: {"From_date": fromdate,"To_date": todate},
		dataType: "json",
		success: function (Result) {
			if (Result.length !== 0) 
			{
				document.getElementById("click_disp").style.display='block';
				document.getElementById("field_disp").style.display='none';	
				document.getElementById("click_disp1").style.display='block';
				document.getElementById("field_disp1").style.display='none';	
				
				jQuery('table tbody',jQuery('#click_disp')).html("");
				$.each( Result, function( Reskey, Resvalue ) {
					var CloneRow = cloneElement.clone();
					jQuery('table tbody',jQuery('#click_disp')).append(CloneRow);
					var LastRow = jQuery('tbody tr:last',jQuery('#click_disp'));
					$.each( Resvalue, function( key, value ) {
						$("."+key,LastRow).val(value);
					});
					
				});		
			}								
		},
		error: function(Result){
			document.getElementById("click_disp").style.display='none';
			document.getElementById("field_disp").style.display='block';
			document.getElementById("click_disp1").style.display='none';
			document.getElementById("field_disp1").style.display='block';
			var errortext = '<br><br><b><center>For the selected time period we do not find any field activity done by you (in ClickSoft).<br>If you have a ClickSoft ID to refer for the above time period, please send mail to team.informationservices@sifycorp.com quoting the ClickSoft ID and the time period for troubleshooting</center></b><br><br>';
			document.getElementById("field_disp").innerHTML = errortext;
		}
		});						
	}else{
		document.getElementById("click_disp").style.display='none';
		document.getElementById("field_disp").style.display='block';
		document.getElementById("click_disp1").style.display='none';
		document.getElementById("field_disp1").style.display='block';
				
		var itemdet = '<fieldset id="itemDetails">Date:<font color="red">*</font><INPUT type=text class="textboxcls" name=TxtDate[] id="txt_individualdate" tabindex="4" readonly size="10" >&nbsp;&nbsp;&nbsp;Kms:<font color="red">*</font><input type="text" maxlength="5" name="travel_km[]" size="8" tabindex="5" onkeypress="return isNumberKey(event)" onBlur="javascript:MulAmt();">&nbsp;&nbsp;&nbsp;Rate:<font color="red">*</font><input type="text" maxlength="5" name="travel_rate[]" size="8" tabindex="5" value="'+rate+'" readonly>&nbsp;&nbsp;&nbsp;Nature Of Expense:<font color="red">*</font><textarea align="center" recname="itemName" name="TxtComment[]" onkeypress="return isSpaceKey(event)" cols="12"  rows="1" tabindex="6" style="width: 100px; height: 20px;"></textarea>&nbsp;&nbsp;&nbsp;Amount:<font color="red">*</font><input type="text" maxlength="10" name="travel_amt[]" size="8" tabindex="7" onkeypress="return isNumberKey(event)" onFocus="javascript:MulAmt();" readonly>&nbsp;&nbsp;&nbsp;</fieldset>';
		document.getElementById("field_disp").innerHTML = itemdet;
		addMoreBtn();
		datepick();
	}
	
}

function F_ValidateSubmit()
{
	if(typeof String.prototype.trim !== 'function') {
		  String.prototype.trim = function() {
			return this.replace(/^\s+|\s+$/g, ''); 
		  }
	}
	AddAmt();AddAmtClick();
	SelDate();
	var Remarks 	  = document.FrmTravel.TxtRemarks.value.trim();
	var FromDate 	  = document.FrmTravel.TxtFromDate.value;
	var ToDate 	  	  = document.FrmTravel.TxtToDate.value;			
	if(FromDate == '')
	{
		alert("Please select From Date");
		document.FrmTravel.TxtFromDate.focus();
		return false;
	}
	if(ToDate == '')
	{
		alert("Please select To Date");
		document.FrmTravel.TxtToDate.focus();
		return false;
	}
	var date = FromDate.substring(0, 2);
	var month = FromDate.substring(3, 5);
	var year = FromDate.substring(6, 10);
	var From_Date = new Date(year, month - 1, date);
	var date1 = ToDate.substring(0, 2);
	var month1 = ToDate.substring(3, 5);
	var year1 = ToDate.substring(6, 10);
	var To_Date = new Date(year1, month1 - 1, date1);
	var today = new Date();
	var cuyear=today.getFullYear();
	var cumonth=today.getMonth();
	var cudate=today.getDate();
	var oldcheck = new Date(cuyear, cumonth - 3, cudate);
	if ( From_Date > To_Date){ 
		alert("To Date Cannot be less than From Date.");
		return false;
	}
	if (From_Date > today){
		alert("From Date cannot exceed Current date.");
		return false;
	}
	if (To_Date > today){
		alert("To Date cannot exceed Current date.");
		return false;
	}	
	if ( From_Date < oldcheck){ 
		alert("You can put claim for last three months only");
		return false;
	}
	var City	= document.FrmTravel.City.value;
	if(City == '')
	{
		alert("Please select City");
		document.FrmTravel.City.focus();
		return false;
	}
	if(((document.getElementById("click_disp").style.display) == "none" ) && (document.getElementById("field_disp").style.display == "block"))
	{						
		var TxtDate = document.getElementsByName('TxtDate[]');		
		var TravelKm = document.getElementsByName('travel_km[]');
		var TxtComment  = document.getElementsByName('TxtComment[]');
		var travel_amt  = document.getElementsByName('travel_amt[]');
		for (var i = 0; i < TxtDate.length; i++){						
			if(TxtDate[i].value == '')
			{
				alert("Please select date and proceed...");
				TxtDate[i].focus();
				return false;					
			}
			if((TravelKm[i].value == '') || (TravelKm[i].value == '0'))
			{
				alert("Please Enter Km");
				TravelKm[i].focus();
				return false;					
			}
			if(TxtComment[i].value.trim() == '')
			{
				alert("Please enter Nature of Expense and proceed...");
				TxtComment[i].focus();
				return false;					
			}
			if(!isNaN(TxtComment[i].value))
			{
				alert("Please enter some characters in Nature of Expense");
				TxtComment[i].focus();
				return false;					
			}
			if((travel_amt[i].value == '') || (travel_amt[i].value == '0'))
			{
				alert("Please enter Amount and proceed...");
				travel_amt[i].focus();
				return false;					
			}
			if(isNaN(travel_amt[i].value))
			{
				alert("Please enter Valid Amount and proceed...");
				travel_amt[i].focus();
				return false;					
			}			
		}
		if((document.FrmTravel.TxtTotalAmt.value == '0') || (document.FrmTravel.TxtTotalAmt.value == ''))
		{
			alert("Total Amount Should not be zero.");
			document.FrmTravel.TxtTotalAmt.focus();
			return false;
		}
	}
	if(((document.getElementById("click_disp").style.display) == "block" ) && (document.getElementById("field_disp").style.display == "none"))
	{							
		document.FrmTravel.fieldtypeselected.value = 'clicksoft';
		var id = document.getElementsByName('id[]');
		if($('[name="id[]"]:checked').length == 0)
		{
			alert("Please select atleast one checkbox and proceed");											
			return false;
		}
		else
		{
			var TravelKm = document.getElementsByName('travel_kmC[]');
			var TxtComment  = document.getElementsByName('TxtCommentC[]');
			var travel_amt  = document.getElementsByName('travel_amtC[]');
			for (var i = 0; i < TravelKm.length; i++){								
				if(id[i].checked == true)
				{
					if((TravelKm[i].value == '') || (TravelKm[i].value == '0'))
					{
						alert("Please Enter Km");
						TravelKm[i].focus();
						return false;					
					}
					if(TxtComment[i].value == '')
					{
						alert("Please enter Nature of Expense and proceed...");
						TxtComment[i].focus();
						return false;					
					}
					if(!isNaN(TxtComment[i].value))
					{
						alert("Please enter some characters in Nature of Expense");
						TxtComment[i].focus();
						return false;					
					}
					if((travel_amt[i].value == '') || (travel_amt[i].value == '0'))
					{
						alert("Please enter Amount and proceed...");
						travel_amt[i].focus();
						return false;					
					}
					if(isNaN(travel_amt[i].value))
					{
						alert("Please enter Valid Amount and proceed...");
						travel_amt[i].focus();
						return false;					
					}
				}
			}
			if((document.FrmTravel.TxtTotalAmtClick.value == '0') || (document.FrmTravel.TxtTotalAmtClick.value == ''))
			{
				alert("Total Amount Should not be zero.");
				document.FrmTravel.TxtTotalAmtClick.focus();
				return false;
			}
		}
	}						
	if(Remarks == '')
	{
		alert("Please give Remarks");
		document.FrmTravel.TxtRemarks.focus();
		return false;
	}												
}
function SelDate()
{
	var FromDate= document.FrmTravel.TxtFromDate.value;
	var ToDate 	= document.FrmTravel.TxtToDate.value;
	var TxtDate = document.getElementsByName('TxtDate[]');					
	for (var i = 0; i < TxtDate.length; i++){
		if((TxtDate[i].value != FromDate) && (TxtDate[i].value != ToDate) && (TxtDate[i].value != ''))
		{								
			var date = FromDate.substring(0, 2);
			var month = FromDate.substring(3, 5);
			var year = FromDate.substring(6, 10);
			var From_Date = new Date(year, month - 1, date);
			var date1 = ToDate.substring(0, 2);
			var month1 = ToDate.substring(3, 5);
			var year1 = ToDate.substring(6, 10);
			var To_Date = new Date(year1, month1 - 1, date1);
			var date2 = TxtDate[i].value.substring(0, 2);
			var month2 = TxtDate[i].value.substring(3, 5);
			var year2 = TxtDate[i].value.substring(6, 10);
			var Tr_Date = new Date(year2, month2 - 1, date2);
			if(Tr_Date <= From_Date)
			{
				alert("Date should be between From Date and To Date.");
				TxtDate[i].value = '';
				return false;					
			}
			else if(Tr_Date >= To_Date)
			{
				alert("Date should be between From Date and To Date.");
				TxtDate[i].value = '';
				return false;
			}								
		}
	}
}		
function AddAmt()
{						
	var AmtArr = document.getElementsByName('travel_amt[]');
	var Val = 0;	
	var totVal = 0;		
	for (var i = 0; i < AmtArr.length; i++){
		if(AmtArr[i].value == '')
			AmtArr[i].value = 0;
		
		Val = parseFloat(AmtArr[i].value);
		totVal += Val;				
	}			
	document.FrmTravel.TxtTotalAmt.value = Math.round(totVal * 100) / 100;
}
function MulAmt()
{			
	var KmArr = document.getElementsByName('travel_km[]');
	var RateArr = document.getElementsByName('travel_rate[]');
	var TotAmt = document.getElementsByName("travel_amt[]");
	var Val = 0;	
	for (var i = 0; i < KmArr.length; i++){
		if(KmArr[i].value == '')
			KmArr[i].value = 0;
		
		Val = parseFloat(KmArr[i].value)*parseFloat(RateArr[i].value);
		TotAmt[i].value = Math.round(Val * 100) / 100;
	}				
}
function AddAmtClick()
{						
	var id = document.getElementsByName('id[]');
	var AmtArr = document.getElementsByName('travel_amtC[]');
	var Val = 0;	
	var totVal = 0;		
	for (var i = 0; i < AmtArr.length; i++){
		if(id[i].checked == true)
		{
			if(AmtArr[i].value == '')
				AmtArr[i].value = 0;
			
			Val = parseFloat(AmtArr[i].value);
			totVal += Val;
		}
	}			
	document.FrmTravel.TxtTotalAmtClick.value = Math.round(totVal * 100) / 100;
}
function MulAmtClick()
{			
	var KmArr = document.getElementsByName('travel_kmC[]');
	var RateArr = document.getElementsByName('travel_rateC[]');
	var TotAmt = document.getElementsByName("travel_amtC[]");
	var Val = 0;	
	for (var i = 0; i < KmArr.length; i++){
		if(KmArr[i].value == '')
			KmArr[i].value = 0;
		
		Val = parseFloat(KmArr[i].value)*parseFloat(RateArr[i].value);
		TotAmt[i].value = Math.round(Val * 100) / 100;
	}				
}
</script>
<?php 
include_once('db_connection.php');



//$sql_travel_app = "update satmis.ctr_eligibility set attr1 = '' where conuserid = 'C15102' and claimtype = 'L'"; 
//$res_travel_app = mysql_query($sql_travel_app); 
//die;




session_start();
//echo '<pre>';
//print_r($_SESSION);die;
$loginname 	= $_SESSION['si_loginname'];
$userid		= $_SESSION['si_userid'];
$name 		= $_SESSION['si_loginname'];
$locid	 	= $_SESSION['si_userloc']; 

// $loginname 	= "yasin.bhaldar";
// $userid		= "C17794";
// $name 		= "yasin.bhaldar";
// $locid	 	= 41; 

// $loginname 	= "sourav.sarkar";
// $userid		= "C19102";
// $name 		= "sourav.sarkar";
// $locid	 	= 203; 

// $loginname 	= "vishal.mishra";
// $userid		= "C18961";
// $name 		= "vishal.mishra";
// $locid	 	= 33; 

// $loginname 	= "mandal.debabrata";
// $userid		= "C18935";
// $name 		= "mandal.debabrata";
// $locid	 	= 52; 

$loginname 	= "tahidur.rahman";
$userid		= "C15718";
$name 		= "tahidur.rahman";
$locid	 	= 22; 

$sql_details = "select b.ccname, a.travel_rate from satmis.si_conusers a left join si_ccmaster b on a.ccid=b.ccid where a.conuserid = '".$userid."'"; 


$res_details = mysql_query($sql_details);
$row_details = mysql_fetch_row($res_details);

$ccname		 = $row_details[0];
$travel_rate		 = $row_details[1];

$sql_loc_details = "select locname from satmis.si_locationmaster where locid = '".$locid."' ";
$res_loc_details = mysql_query($sql_loc_details);
$row_loc_details = mysql_fetch_row($res_loc_details);
$locname		 = $row_loc_details[0];

function getname($id)
{
	$sql_name = "select name from satmis.si_users where userid = '".$id."' and status = '0' ";
	$res_name = mysql_query($sql_name);
	$row_name = mysql_fetch_row($res_name);

	return $row_name[0];
}

$sql_mapping	= "select rel.si_mang_asso_relation_apprasieruid from satmis.si_mang_asso_relation as rel where si_mang_asso_relation_id = (select max( si_mang_asso_relation_id ) from satmis.si_mang_asso_relation where si_mang_asso_relation_username = rel.si_mang_asso_relation_username group by si_mang_asso_relation_username) and rel.si_mang_asso_relation_username = '".$userid."' COLLATE latin1_general_ci and rel.si_mang_asso_relation_status = '0' "; 

$res_mapping	= mysql_query($sql_mapping);

$row_cnt_mapping = mysql_num_rows($res_mapping);

//echo $row_cnt_mapping;die;

?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta content="width=device-width, initial-scale=1.0" name="viewport">
  <title>SifyNet</title>
  <meta content="" name="description">
  <meta content="" name="keywords">
  <!-- Favicons -->
  <link href="assets/img/favicon.png" rel="icon">
  <link href="assets/img/apple-touch-icon.png" rel="apple-touch-icon">
  <!-- Google Fonts -->
  <link href="https://fonts.gstatic.com" rel="preconnect">
  <link href="https://fonts.googleapis.com/css?family=Open+Sans:300,300i,400,400i,600,600i,700,700i|Nunito:300,300i,400,400i,600,600i,700,700i|Poppins:300,300i,400,400i,500,500i,600,600i,700,700i" rel="stylesheet">

  <!-- Vendor CSS Files -->
  <link href="assets/vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">
  <link href="assets/vendor/bootstrap-icons/bootstrap-icons.css" rel="stylesheet">
  <link href="assets/vendor/boxicons/css/boxicons.min.css" rel="stylesheet">
  <link href="assets/vendor/quill/quill.snow.css" rel="stylesheet">
  <link href="assets/vendor/quill/quill.bubble.css" rel="stylesheet">
  <link href="assets/vendor/remixicon/remixicon.css" rel="stylesheet">
  <link href="assets/vendor/simple-datatables/style.css" rel="stylesheet">

  <!-- Template Main CSS File -->
  <link href="assets/css/style.css" rel="stylesheet">

  
</head>

<body>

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
          <li class="breadcrumb-item">Contract Local Conveyance Claim</li>               
        </ol>     
      </nav>
    </div><!-- End Page Title -->
	
	
    <section class="section">
      <div class="row">        
		<div class="col-lg-12">
		
			<?php 
				if($row_cnt_mapping > 0)
				{
					$row_mapping= mysql_fetch_row($res_mapping);				
					$app_name	= getname($row_mapping[0]);
				 
					$sql_elig = "select eligibility_amt,attr1 from satmis.ctr_eligibility where conuserid = '".$userid."' and claimtype = 'L' ";
						//die;
					$res_elig = mysql_query($sql_elig);
					$row_cnt_elig = mysql_num_rows($res_elig);
					$row_elig = mysql_fetch_row($res_elig);
					
					//print_r($row_elig);die;
					$field_type = $row_elig[1];
						
					if($field_type == 'CS')
					{
						$sql_fcd = "select distinct FCD_GROUP from ctr_clicksoft_dump where ENGINEER_ID = '".$userid."' ";
						$res_fcd = mysql_query($sql_fcd);
						$cnt_fcd = mysql_num_rows($res_fcd);
						if($cnt_fcd > 0)
						{
							while($row_fcd = mysql_fetch_assoc($res_fcd))
							{				
								$fcd_grpArr[] = $row_fcd['FCD_GROUP'];
							}			
								$fcd_grp = implode("/",$fcd_grpArr);
						}
					}
					
					if($row_cnt_elig > 0)
					//if(1==1)
					{ ?>
				
					<form name="FrmTravel" id="FrmTravel" method="post">
				<input type="hidden" name="fieldtypeselected" value="others">
				<input type="hidden" name="fieldtype" value="<?php echo $field_type; ?>">
				<table border="0" width="100%" cellspacing="0" cellpadding="0" align="center" bgcolor="#FFFFFF">				
				<tr>
				<td width="100%" align="center">
				<table  width="100%" align="center" border="0" cellspacing="0" cellpadding="5">
								
					
					<tr>					
							<table border="0" width="100%" cellspacing="0" cellpadding="0">
								<tr>
									<td bgcolor="#FFF">
									    
										<table class="table table-striped">
										<thead>
										  <tr>
											<th colspan="4" scope="col" style="color:#4154f1">Associate Details</th>
											
										  </tr>
										</thead>
										<tbody>
										  <tr>						
											<th>Name</th>
											<td><?php echo $name;?></td>
											<th>Employee Code</th>
											<td><?php echo $userid;?></td>
										  </tr>
										  <tr>
											
											<th>Cost Center</th>
											<td><?php echo $ccname;?> </td>
											<th>Location</th>
											<td><?php echo $locname;?></td>
										  </tr>
										  
										  
										</tbody>
									  </table>
				  
										
									</td>
								</tr>
							</table>			
					</tr>
					<tr><td>&nbsp;</td></tr>
					
					<tr>
						<td width="100%" bgcolor="#FFF">
						    <table class="table table-striped">
								<thead>
								  <tr>
									<th colspan="4" scope="col" style="color:#4154f1">Claim Details</th>
									
								  </tr>
								</thead>
								<tbody>
								  <tr>						
									<th>From Date <font color="red">*</font></th>
									<td><INPUT type="text" class="form-control textbx" id="from_date" name="TxtFromDate" tabindex=1 value="" size="10" readonly></td>
									<th>To Date <font color="red">*</font></th>
									<td><INPUT type="text" class="form-control textbx" id="to_date" tabindex=2 name="TxtToDate" value="" size="10" readonly onchange="javascript:Ch_fieldtype(<?php echo $travel_rate; ?>);"></td>
								  </tr>
								  <tr>
									
									<th>Submitted to</th>
									<td><?php echo $app_name; ?> </td>
									<th>City</th>
									<td><?php 
									$sql_loc = "select locid, locname from satmis.si_locationmaster order by locname";
									$res_loc = mysql_query($sql_loc);
									?>										
										<select name=City class="form-control" tabindex="3" >  
											<option value="">--Select--</option>
										<?
											while ($row_loc=mysql_fetch_row($res_loc))
											{
												if($loc == $row_loc[0]) 
													$ch ="selected";
												else
													$ch ="";
										?>
											<option value='<?=$row_loc[0]?>' <?=$ch?>><?=strtoupper($row_loc[1])?></option>
										<?
											}
											mysql_free_result($res_loc);
										?>
										</select></td>
								  </tr>
								  
								  <?php if($fcd_grp != '') { ?>
									<tr>
									<th>FCD Group :</th> 
									<td><?php echo $fcd_grp;?>
									</td>
									<td>
									</td>
									<td>
									</td>
									</tr>
									<?php } ?>
								  
								  
								</tbody>
							  </table>
									  
							
						</td>
					</tr>			
					<tr><td>&nbsp;</td></tr>
					
					<tr>
						<td width="100%">
							<table align="center" width="100%" border="0" cellspacing="1" cellpadding="3" bgcolor="#c3c3c3">
								<tr>
									<td  width="8%" class="tableheader" style="background-color: #e6e5e5;font-family:Arial,Helvetica,sans-serif;font-size:14px;position:static;" align="left" colspan = "6">Expense Details</td>
								</tr>								
								<tr><td width="100%" colspan="6">
									<?php if($field_type == '') { ?>
									<div id="field_disp" style="display: block">									
									<fieldset id="itemDetails">															
										Date:<font color="red">*</font><INPUT type=text class="textboxcls" name=TxtDate[] id="txt_individualdate" tabindex="4" readonly size="10" >										
										&nbsp;&nbsp;&nbsp;Kms:<font color="red">*</font><input type="text" maxlength="5" name="travel_km[]" size="8" tabindex="5" onkeypress="return isNumberKey(event)" onBlur="javascript:MulAmt();"> 	
										&nbsp;&nbsp;&nbsp;Rate:<font color="red">*</font><input type="text" maxlength="5" name="travel_rate[]" size="8" tabindex="5" value="<?php echo $travel_rate; ?>" readonly>										
										&nbsp;&nbsp;&nbsp;Nature Of Expense:<font color="red">*</font>
										<textarea align="center" recname="itemName" name="TxtComment[]" onkeypress="return isSpaceKey(event)" cols="12"  rows="1" tabindex="6" style="width: 100px; height: 20px;"></textarea>							
										&nbsp;&nbsp;&nbsp;Amount:<font color="red">*</font><input type="text" maxlength="10" name="travel_amt[]" size="8" tabindex="7" onkeypress="return isNumberKey(event)" onFocus="javascript:MulAmt();" readonly>				
										&nbsp;&nbsp;&nbsp;						
									</fieldset>
									</div>
									<?php } else { ?>
									<div id="field_disp" style="display: block">
									<br><br>
									<b><center>For the selected time period we do not find any field activity done by you (in ClickSoft).<br>If you have a ClickSoft ID to refer for the above time period, please send mail to team.informationservices@sifycorp.com quoting the ClickSoft ID and the time period for troubleshooting</center></b>
									<br><br>
									</div>
									<?php } ?>
									<div id="click_disp" style="display: none">									
									<table>
										<thead>
										<tr><th></th><th>Click ID</th><th>Travel Date</th><th>Start Time</th><th>End Time</th><th>Status</th><th>Reason</th><th>Kms</th><th>Rate</th><th>Comments</th><th>Amount</th></tr>
										</thead>
										<tbody></tbody>
									</table>
									</div>
									</td>
								</tr>
								<tr >
									<td width="83%" class="tablebody1" align="right" >&nbsp;
										<B>Total Amount (Rs)<font color="red">*</font></B>
									</td>	
									<td class="tablebody1" width="10%">
										<div id="click_disp1" style="display: none">
										<INPUT type="text" tabindex="8" class="textbxalign" size="8" name="TxtTotalAmtClick"  onFocus="javascript:AddAmtClick();MulAmtClick();" onBlur="javascript:AddAmtClick();" readonly>
										</div>
										<div id="field_disp1" style="display: block">
										<INPUT type="text" tabindex="8" class="textbxalign" size="8" name="TxtTotalAmt"  onFocus="javascript:AddAmt();MulAmt();" onBlur="javascript:AddAmt();" readonly>
										</div>
									</td>								
								</tr>					
							</table>					
						</td>
					</tr>
					<tr align="center">
						<td>
							<table width="100%" align="center">
								<tr>
									<td class="bbluetext1">
										Remarks:<font color="red">*</font>
									</td>	
								</tr>
								</tr>
									<td class="Defaultfont">
										<textarea cols="40" rows="2" tabindex="9" onkeypress="return isSpaceKey(event)" onFocus="javascript:AddAmt();AddAmtClick();" maxlength="119" name="TxtRemarks"></textarea>
									</td>
								</tr>
							</table>
						</td>
					</tr>
					<tr><td>&nbsp;</td></tr>
					<tr><td>&nbsp;</td></tr>
					<tr><td>&nbsp;</td></tr>
					<tr>
						<td align="center">
							<table width="100%" align="center" border="0">
								<tr>
									<td align="center">
										<INPUT type="button" class="button" name="submit" value="Back"  tabindex="10" onclick="window.history.back()"> 
										<INPUT type="submit" class="button" name="submit" value="Submit"  tabindex="11" onClick="return F_ValidateSubmit();">
										
									</td>
								</tr>
							</table>
						</td>
					</tr>					
				</table>
				</td>
			</tr>
			
			</table>
			</form>
						
				    <?php }
			
				}
			?>
			
		
		
		
		</div>
	  </div>
    </section>	  
</main>
<?php include_once('footer.php'); ?>

</body>

</html>  


<?php 
if(isset($_REQUEST['submit']))
{
	$fieldtypeselected = $_REQUEST['fieldtypeselected'];
	$TxtFromDate   = $_REQUEST['TxtFromDate'];
	$TxtFromDate1  = explode('-',$TxtFromDate);
	$FromDate	   = $TxtFromDate1[2]."-".$TxtFromDate1[1]."-".$TxtFromDate1[0];
	$TxtToDate     = $_REQUEST['TxtToDate'];
	$TxtToDate1    = explode('-',$TxtToDate);
	$ToDate		   = $TxtToDate1[2]."-".$TxtToDate1[1]."-".$TxtToDate1[0];
	$City		   = $_REQUEST['City'];
	$fcdgrp		   = $_REQUEST['fcd'];
	
	$checkDate	   = substr($FromDate,0,7);
	if($fieldtypeselected == 'others')
	{
		if(($FromDate != '') && ($ToDate != '') && ($City != ''))
		{
			$TxtDate	   = $_REQUEST['TxtDate'];	
			$travel_km	   = $_REQUEST['travel_km'];
			$TxtComment    = $_REQUEST['TxtComment'];
			$travel_amt    = $_REQUEST['travel_amt'];
			
			$TxtTotalAmt   = $_REQUEST['TxtTotalAmt'];
			$TxtRemarks    = $_REQUEST['TxtRemarks'];
			
			$userid		   = $_SESSION['si_userid'];
			//$userid		   = 'C10357';
			$check_cnt	   = 0;
			
			$sqlplaced = "SELECT reqid FROM satmis.ctr_local_main where conuserid = '".$userid."' and fcd is null and ('".$FromDate."' between from_date and to_date or '".$ToDate."' between from_date and to_date)";
			$resplaced = mysql_query($sqlplaced);
			$placedcnt = mysql_num_rows($resplaced);
			if($placedcnt > 0)
			{
				while($rowplaced = mysql_fetch_array($resplaced))
				{
					$placedreqid = $rowplaced['reqid'];
					$sqlcheck = "select reqid from satmis.ctr_local_approval where status = '2' and reqid = '".$placedreqid."' ";
					$rescheck = mysql_query($sqlcheck);
					$rowcheck = mysql_num_rows($rescheck);
					if($rowcheck > 0)
						$check_cnt = 1;
					else
						$check_cnt = 0;
				
				}
			}
			else
			{
				$check_cnt = 1;
			}
			if($check_cnt == 1)
			{		
				$sql_mapping   = "select si_mang_asso_relation_apprasieruid,si_mang_asso_relation_revieweruid,si_mang_asso_relation_sbuheaduid,si_mang_asso_relation_apprasieruid1,si_mang_asso_relation_apprasieruid2 from satmis.si_mang_asso_relation as rel where si_mang_asso_relation_id = (select max( si_mang_asso_relation_id ) from satmis.si_mang_asso_relation where si_mang_asso_relation_username = rel.si_mang_asso_relation_username group by si_mang_asso_relation_username) and rel.si_mang_asso_relation_username = '".$userid."' COLLATE latin1_general_ci and rel.si_mang_asso_relation_status = '0' ";
			
				$res_mapping   = mysql_query($sql_mapping);
				
				while($row_mapping	= mysql_fetch_array($res_mapping))
				{			
					$app_id = $row_mapping['si_mang_asso_relation_apprasieruid'];
					$rev_id = $row_mapping['si_mang_asso_relation_revieweruid'];
					$sbu_id = $row_mapping['si_mang_asso_relation_sbuheaduid'];
					$app_id1= $row_mapping['si_mang_asso_relation_apprasieruid1'];
					$app_id2= $row_mapping['si_mang_asso_relation_apprasieruid2'];
				}
				
				/* Eligibility for Local Claim */ 
				$sql_elig = "select eligibility_amt from satmis.ctr_eligibility where conuserid = '".$userid."' and claimtype = 'L'";
				$res_elig = mysql_query($sql_elig);
				$row_cnt_amt = mysql_fetch_row($res_elig);
				$eligibility_amt = $row_cnt_amt[0];
				
				//$sql_elig_tot = "select sum(total_amount) from satmis.ctr_local_main where from_date like '%$checkDate%' and conuserid = '".$userid."'  ";
				$sql_elig_tot = "select sum(case when (select count(1) from satmis.ctr_local_approval b where a.reqid=b.reqid and b.status = 2)=0 then a.total_amount else 0 end) as TotAmt from satmis.ctr_local_main a where a.from_date like '%$checkDate%' and a.conuserid = '".$userid."' and a.fcd is null";
				$res_elig_tot = mysql_query($sql_elig_tot);
				$res_elig_Cnt = mysql_num_rows($res_elig_tot);
				if($res_elig_Cnt > 0)
				{
					$row_cnt_elig_tot = mysql_fetch_row($res_elig_tot);
					$total_claims_amt  = $row_cnt_elig_tot['TotAmt']+$TxtTotalAmt;
				}
				else
				{
					$total_claims_amt = $TxtTotalAmt;
				}
				
				if($total_claims_amt <= $eligibility_amt)
				{					
					$sql_travel_main = "insert into ctr_local_main(conuserid,from_date,to_date,city,total_amount,remarks,req_date) values('".$userid."','".$FromDate."','".$ToDate."','".$City."','".$TxtTotalAmt."','".$TxtRemarks."',now())";
					
					//need to uncomment below two lines
					$res_travel_main = mysql_query($sql_travel_main);
					$reqid = mysql_insert_id();
					
					
					//die('insert test1');
					
					if($reqid != '')
					{
					
						if(trim($app_id) != '')
						{
							$sql_travel_app = "insert into ctr_local_approval(reqid,conuserid,approver_id,type) values('".$reqid."','".$userid."','".$app_id."','A')";
							$res_travel_app = mysql_query($sql_travel_app);
						}
						
						if(trim($app_id1) != '')
						{
							$sql_travel_app1 = "insert into ctr_local_approval(reqid,conuserid,approver_id,type) values('".$reqid."','".$userid."','".$app_id1."','A1')";
							$res_travel_app1 = mysql_query($sql_travel_app1);
						}
						
						if(trim($app_id2) != '')
						{
							$sql_travel_app2 = "insert into ctr_local_approval(reqid,conuserid,approver_id,type) values('".$reqid."','".$userid."','".$app_id2."','A2')";
							$res_travel_app2 = mysql_query($sql_travel_app2);
						}
						
						if(trim($rev_id) != '')
						{
							$sql_travel_rev = "insert into ctr_local_approval(reqid,conuserid,approver_id,type) values('".$reqid."','".$userid."','".$rev_id."','R')";
							$res_travel_rev = mysql_query($sql_travel_rev);
						}
						
						if(trim($sbu_id) != '')
						{
							$sql_travel_sbu = "insert into ctr_local_approval(reqid,conuserid,approver_id,type) values('".$reqid."','".$userid."','".$sbu_id."','S')";
							$res_travel_sbu = mysql_query($sql_travel_sbu);
						}
						
						for($i=0;$i<count($TxtDate);$i++)
						{
							$Travel_date1  = explode('-',$TxtDate[$i]);
							$Travel_date   = $Travel_date1[2]."-".$Travel_date1[1]."-".$Travel_date1[0];
							$sql_travel_det = "insert into ctr_local_details(reqid,travel_date,Kms,comments,amount) values('".$reqid."','".$Travel_date."','".$travel_km[$i]."','".$TxtComment[$i]."','".$travel_amt[$i]."')";
							$res_travel_det = mysql_query($sql_travel_det);
						}		
						echo "<script>alert('Local Conveyance Claim Request ID ".$reqid." Inserted Successfully.');window.location.href = 'home.php';</script>";
						
						//window.location.href = 'ctr_dashboard_all.php';</script>";
					}
				}
				else
				{
					echo "<script>alert('Your maximum eligibility for a month for Local Conveyance had been reached. Please contact HR.');window.location.href = 'home.php';</script>";
					//window.location.href = '../internal_links/index.php';</script>";
				}		
			}
			else
			{
				echo "<script>alert('You had already put Local Conveyance Claim in the specified dates.');window.location.href = 'home.php';</script>";
				
				//window.location.href = '../internal_links/index.php';</script>";
			}
		}
	}
	else if($fieldtypeselected == 'clicksoft')
	{
		if(($FromDate != '') && ($ToDate != '') && ($City != ''))
		{			
			$selectedid	   = $_REQUEST['id'];
			$ClickID	   = $_REQUEST['ClickID'];
			$TravelDate	   = $_REQUEST['TravelDate'];
			$Starttime	   = $_REQUEST['Starttime'];
			$Endtime	   = $_REQUEST['Endtime'];
			$Status	   	   = $_REQUEST['Status'];
			$Reason		   = $_REQUEST['Reason'];
			$travel_km	   = $_REQUEST['travel_kmC'];
			$TxtComment    = $_REQUEST['TxtCommentC'];
			$travel_amt    = $_REQUEST['travel_amtC'];
			
			$TxtTotalAmt   = $_REQUEST['TxtTotalAmtClick'];
			$TxtRemarks    = $_REQUEST['TxtRemarks'];
			
			$userid		   = $_SESSION['si_userid'];
			//$userid = 'C10357';
			/*$check_cnt	   = 0;
			
			$sqlplaced = "SELECT reqid FROM satmis.ctr_local_main where conuserid = '".$userid."' and ('".$FromDate."' between from_date and to_date or '".$ToDate."' between from_date and to_date)"; 
			$resplaced = mysql_query($sqlplaced);
			$placedcnt = mysql_num_rows($resplaced);
			if($placedcnt > 0)
			{
				while($rowplaced = mysql_fetch_array($resplaced))
				{
					$placedreqid = $rowplaced['reqid'];
					$sqlcheck = "select reqid from satmis.ctr_local_approval where status = '2' and reqid = '".$placedreqid."' ";
					$rescheck = mysql_query($sqlcheck);
					$rowcheck = mysql_num_rows($rescheck);
					if($rowcheck > 0)
						$check_cnt = 1;
					else
						$check_cnt = 0;
				
				}
			}
			else
			{
				$check_cnt = 1;
			}
			if($check_cnt == 1)
			{*/		
				$sql_mapping   = "select si_mang_asso_relation_apprasieruid,si_mang_asso_relation_revieweruid,si_mang_asso_relation_sbuheaduid,si_mang_asso_relation_apprasieruid1,si_mang_asso_relation_apprasieruid2 from satmis.si_mang_asso_relation as rel where si_mang_asso_relation_id = (select max( si_mang_asso_relation_id ) from satmis.si_mang_asso_relation where si_mang_asso_relation_username = rel.si_mang_asso_relation_username group by si_mang_asso_relation_username) and rel.si_mang_asso_relation_username = '".$userid."' COLLATE latin1_general_ci and rel.si_mang_asso_relation_status = '0' ";
				$res_mapping   = mysql_query($sql_mapping);
				
				while($row_mapping	= mysql_fetch_array($res_mapping))
				{			
					$app_id = $row_mapping['si_mang_asso_relation_apprasieruid'];
					$rev_id = $row_mapping['si_mang_asso_relation_revieweruid'];
					$sbu_id = $row_mapping['si_mang_asso_relation_sbuheaduid'];
					$app_id1= $row_mapping['si_mang_asso_relation_apprasieruid1'];
					$app_id2= $row_mapping['si_mang_asso_relation_apprasieruid2'];
				}
				
				/* Eligibility for Local Claim */ 
				$sql_elig = "select eligibility_amt from satmis.ctr_eligibility where conuserid = '".$userid."' and claimtype = 'L' ";
				$res_elig = mysql_query($sql_elig);
				$row_cnt_amt = mysql_fetch_row($res_elig);
				$eligibility_amt = $row_cnt_amt[0];
				
				//$sql_elig_tot = "select sum(total_amount) from satmis.ctr_local_main where from_date like '%$checkDate%' and conuserid = '".$userid."'  ";
				$sql_elig_tot = "select sum(case when (select count(1) from satmis.ctr_local_approval b where a.reqid=b.reqid and b.status = 2)=0 then a.total_amount else 0 end) as TotAmt from satmis.ctr_local_main a where a.from_date like '%$checkDate%' and a.conuserid = '".$userid."'";
				$res_elig_tot = mysql_query($sql_elig_tot);
				$res_elig_Cnt = mysql_num_rows($res_elig_tot);
				if($res_elig_Cnt > 0)
				{
					$row_cnt_elig_tot = mysql_fetch_row($res_elig_tot);
					$total_claims_amt  = $row_cnt_elig_tot['TotAmt']+$TxtTotalAmt;
				}
				else
				{
					$total_claims_amt = $TxtTotalAmt;
				}
				
				if($total_claims_amt <= $eligibility_amt)
				{					
					$sql_travel_main = "insert into ctr_local_main(conuserid,from_date,to_date,city,total_amount,remarks,req_date,fcd) values('".$userid."','".$FromDate."','".$ToDate."','".$City."','".$TxtTotalAmt."','".$TxtRemarks."',now(),'".$fcd_grp."')";
					
					// need to uncomment this 2 lines 
					$res_travel_main = mysql_query($sql_travel_main);
					$reqid = mysql_insert_id();
					//die('insert 2 nd condition');  
					if($reqid != '')
					{
					
						if(trim($app_id) != '')
						{
							$sql_travel_app = "insert into ctr_local_approval(reqid,conuserid,approver_id,type) values('".$reqid."','".$userid."','".$app_id."','A')";
							$res_travel_app = mysql_query($sql_travel_app);
						}
						
						if(trim($app_id1) != '')
						{
							$sql_travel_app1 = "insert into ctr_local_approval(reqid,conuserid,approver_id,type) values('".$reqid."','".$userid."','".$app_id1."','A1')";
							$res_travel_app1 = mysql_query($sql_travel_app1);
						}
						
						if(trim($app_id2) != '')
						{
							$sql_travel_app2 = "insert into ctr_local_approval(reqid,conuserid,approver_id,type) values('".$reqid."','".$userid."','".$app_id2."','A2')";
							$res_travel_app2 = mysql_query($sql_travel_app2);
						}
						
						if(trim($rev_id) != '')
						{
							$sql_travel_rev = "insert into ctr_local_approval(reqid,conuserid,approver_id,type) values('".$reqid."','".$userid."','".$rev_id."','R')";
							$res_travel_rev = mysql_query($sql_travel_rev);
						}
						
						if(trim($sbu_id) != '')
						{
							$sql_travel_sbu = "insert into ctr_local_approval(reqid,conuserid,approver_id,type) values('".$reqid."','".$userid."','".$sbu_id."','S')";
							$res_travel_sbu = mysql_query($sql_travel_sbu);
						}
						
						$selectedid	   = $_REQUEST['id'];
						$ClickID	   = $_REQUEST['ClickID'];
						$TravelDate	   = $_REQUEST['TravelDate'];
						$Starttime	   = $_REQUEST['Starttime'];
						$Endtime	   = $_REQUEST['Endtime'];
						$Status	   	   = $_REQUEST['Status'];
						$Reason		   = $_REQUEST['Reason'];
						$travel_km	   = $_REQUEST['travel_kmC'];
						$TxtComment    = $_REQUEST['TxtCommentC'];
						$travel_amt    = $_REQUEST['travel_amtC'];
						
						for($i=0;$i<count($TravelDate);$i++)
						{
							if (in_array($ClickID[$i], $selectedid)) {							
								$sql_travel_det = "insert into ctr_local_details(reqid,travel_date,Kms,comments,amount,click_id,start_date,end_date,status,reason) values('".$reqid."','".$TravelDate[$i]."','".$travel_km[$i]."','".$TxtComment[$i]."','".$travel_amt[$i]."','".$ClickID[$i]."','".$Starttime[$i]."','".$Endtime[$i]."','".$Status[$i]."','".$Reason[$i]."')";
								$res_travel_det = mysql_query($sql_travel_det);
							}
						}						
						echo "<script>alert('Local Conveyance Claim Request ID ".$reqid." Inserted Successfully.');window.location.href = 'home.php';</script>";
						//window.location.href = 'ctr_dashboard_all.php';</script>";
					}
				}
				else
				{
					echo "<script>alert('Your maximum eligibility for a month for Local Conveyance had been reached. Please contact HR.');window.location.href = 'home.php';</script>";
					//window.location.href = '../internal_links/index.php';</script>";
				}			
			/*}
			else
			{
				echo "<script>alert('You had already put Local Conveyance Claim in the specified dates.');window.location.href = '../internal_links/index.php';</script>";
			}*/
		}
	}
}
	 

?>	

<script type="text/javascript">
	$(document).ready(function() {
		datepick();
	 });
	 function datepick()
	 {
		$('#from_date').datepicker({dateFormat:'dd-mm-yy'});
		$('#to_date').datepicker({dateFormat:'dd-mm-yy'});
		$('#txt_individualdate').datepicker({dateFormat:'dd-mm-yy'});
	 }
</script>