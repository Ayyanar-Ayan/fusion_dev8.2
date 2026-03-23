<?php
########################################################################################
# ORGANIZATION : SIFY TECHNOLOGIES LIMITED
# DEVELOPED BY : VICTOR SHYAM 
# DATE	       : 31 JAN 2017
#######################################################################################
// echo "checking 12345";exit;    
ob_start(); 
include_once("../../common.php"); 

########################################################################################
?>
<html ng-app="myApp" ng-app lang="en">
 
  <?php 
   session_start();  
  ?>

 <head>
   <link rel="stylesheet" href="<?php  echo CSSPATH; ?>bootstrap/BSO.css">
   <link rel="stylesheet" href="<?php  echo CSSPATH; ?>bootstrap/style.css">
   <link rel="stylesheet" href="<?php  echo CSSPATH; ?>bootstrap/css/bootstrap.min.css">
   <script src="<?php  echo CSSPATH; ?>bootstrap/jquery.min.js"></script>
   <script src="<?php  echo CSSPATH; ?>bootstrap/js/bootstrap.min.js"></script>


   <link href="../../rws/dist/css/bootstrap.min.css" rel="stylesheet">
   <link href="../../rws/dist/css/fusion.css" rel="stylesheet">  
   <link href="../../rws/dist/css/style-responsive.css" rel="stylesheet"> 
   <link rel="stylesheet" href="<?php  echo CSSPATH; ?>bootstrap/fusion_template.css">
   
<style>      
.inpage-body-container form {
	text-align: left;
 }
 
.inpage-body-container label {
	display:block;
 }
 
.active {  
	margin:0 2px 2px;padding: 0px 0;
}  
.footer { position:fixed;  bottom: 0;  width: 100%;  background-color: #434F55;  padding:10px 0;}    
</style>
   

     <div class="pageloader">
       <?php /* <div class="thecube"> 
         <div class="cube c1"></div>
         <div class="cube c2"></div>
         <div class="cube c4"></div>
         <div class="cube c3"></div>
       </div> */ ?>
	 <!-- .pageloader -->
   </div>
   <title>Partner Feasibility</title>  
 </head> 
  <body>
   <div class="container-fluid" ng-controller="sifydashboardcontroller" data-ng-init="displayData()">
     <div class="row banner"> 
       <div class="col-md-2 col-lg-3" np-app="myapp">
         <img class="logo" src="<?php  echo CSSPATH; ?>images/logo.png" alt="logo">
       </div>
	    <div class="col-md-10 col-lg-9 menu">
	<div class="navbar-collapse collapse" style="padding-right: 80px;">
		 <ul id="w0" class="navbar-nav nav">
			 <li class="dropdown">
				 <a href="#" class="dropdown-toggle" data-toggle="dropdown">Menu<span class="caret"></span></a>
				 <div class="dropdown-menu">
					 <ul>
						 <li><a href="<?php echo CSSPATH; ?>VendorDashboard.php">Partner Dashboard</a></li>
						 <li><a href="<?php echo CSSPATH; ?>Vendorcompleted.php">Completed Dashboard</a></li>
						 <li><a href="<?php echo CSSPATH; ?>Vendorpending.php">Pending Status</a></li>
						<li><a href="<?php  echo CSSPATH; ?>SifyAdmin/partner_bulk_upload/partner_feas_bulk.php">Partner Feasibility Bulk Upload</a></li>
						</ul> 
				 </div>
			 </li>
		 </ul>
	</div>  

	</div>
     </div>

     <div class="inpage_breadcrumbbg">
       <div class="container-fluid">
         <div class="row">
           <div class="col-sm-6">

           </div>
           <div class="col-sm-6">
             <div class="logout">
               <a href="<?php  echo CSSPATH; ?>login.php" title="Click Here to logout"><i class="glyphicon glyphicon-log-out"></i>&nbsp;Logout</a>
             </div>
             <div class="welcome">Welcome <span><?php  echo $_SESSION['sifyuser']; ?></span></div>
           </div>
         </div>
       </div>  
     </div>
	 
	 
	 
     <div class="row">
       <div class="inpage-body-container">
         


    <div class="row" style="margin-right: 0px;">
		<div class="nav-buttons">
             <h1 class="head-title">&nbsp;&nbsp;&nbsp;&nbsp;<i class="glyphicon glyphicon-tasks"></i> Partner Feasibility</h1>    
        </div> 
 <?php 
$connReqObj = new FUS_VEND_FEAS_IMPL(); 

ini_set("memory_limit", "1000M");
echo '<div id="content">';  
$files = $_FILES["BULK_UPLOAD"];
$vendor_id = $_POST['vendor_id'];
//echo "<pre>"; 
//print_r($_POST['vendor_id']); exit;             
// if(isset($_POST['vendor_id']) && ($_POST['vendor_id'] != "")){
	
// } 
$file_data = array();
if (!empty($files) && $files["error"] == 0) { 
    $csvFile = $files["tmp_name"];
    $Status["FN"] = $files["name"];
    if (!empty($csvFile)) {
        $importer = new CsvImporter($csvFile, true);
        while ($datas = $importer->get()) {
            $file_data = $datas;
            $Status["TNR"] = count($file_data);
            $Status["STATUS"] = "Fetching data from file..";
            echo '<script language="javascript">
                if (typeof parent.Iprocess !== "undefined") { 
                    parent.UStatus(' . json_encode($Status) . ');                
                }  
                </script>';
            echo " \n";
            ob_flush();
            flush();
        }
    } else {
        $Status["IProgress"] = "100%";
        $Status["STATUS"] = "No Records found..";
    }
} else {
    $Status["FN"] = $files["name"];
    $Status["IProgress"] = "100%";
    $Status["STATUS"] = "Invalid file.";
}          

$csvList = $arrData = array();
$row = $validData = 0;
$errorFlag = true;
  //echo "<pre>";  
 //print_r($file_data); exit;            

?> 
<div id="container">  
<div class="comments"> 
<!--BEGIN SOURCE CODE FOR EXAMPLE =============================== --> 
<div style="clear:both;">
<table width="100%" cellspacing="0" cellpadding="0" border="1" align="center"> 
	<tr> 
		<td align="center" class="tblheader1">Feasibility ID &nbsp;<sup style="color:#FF0000;">*</sup></td> 
				<td align="center" class="tblheader2">Feasibility Status &nbsp;<sup style="color:#FF0000;">*</sup>&nbsp;</td>  
                <td align="center" class="tblheader2">Mast Height &nbsp;<sup style="color:#FF0000;">*</sup>&nbsp;</td> 
                <td align="center" class="tblheader3">Mast Type &nbsp;<sup style="color:#FF0000;">*</sup>&nbsp;</td> 
                <td align="center" class="tblheader4">Feasibile By &nbsp;<sup style="color:#FF0000;">*</sup>&nbsp;</td>  
                <td align="center" class="tblheader5">If Off net, Provider Name &nbsp;<sup style="color:#FF0000;">*</sup>&nbsp;</td> 
                <td align="center" class="tblheader6">OTC &nbsp;<sup style="color:#FF0000;">*</sup>&nbsp;</td> 
                <td align="center" class="tblheader7">ARC &nbsp;<sup style="color:#FF0000;">*</sup>&nbsp;</td> 
		<td align="center" class="tblheader8">Feasible Remarks &nbsp;<sup style="color:#FF0000;">*</sup>&nbsp;</td> 
		<td align="center" class="tblheader9">Delivery Timeline &nbsp;<sup style="color:#FF0000;">*</sup>&nbsp;</td>  
		<td align="center" class="tblheader10">Latitude </td>  
                <td align="center" class="tblheader11">Longitude</td> 
                <td align="center" class="tblheader12">Status</td>     
	</tr>         
<?php  

	function oracleRemoveSlashes($str){  
		$val1 =  str_replace("'", "", $str);
		$val2 =  str_replace('"', '', $val1);
		$val3 =  str_replace('`', '', $val2);
		return  $val3;
	}

$row=0;     
session_start(); 
if(isset($vendor_id) && ($vendor_id != "")){

foreach($file_data as $data) { 
        			// echo "bbbbbbbbbbbb";exit; 
		//echo "<pre>";
		//print_r($data); 
		// exit; 		 
		 $feasibility_id = $wireless_feasible = $fiber_feasible = ""; 
		$not_feasible = "";  $rejection = ""; $feasible_status  = "";
		$feasible_status_check = false;
		$mast_height = $mast_type = $feasible_by = $off_net_provider_name = "";  
		$otc = $arc = $feasible_remarks = $delivery_timeline = "";
		$latitude = $longitude = "";       

		$feasibility_id 		= ((trim($data[0]) != '') ? true : false);
		$wireless_feasible      = ((trim($data[1]) != '') ? true : false);
		$fiber_feasible           = ((trim($data[2]) != '') ? true : false);
		$not_feasible	= ((trim($data[3]) != '') ? true : false);
		$rejection                = ((trim($data[4]) != '') ? true : false);
		$mast_height 	= ((trim($data[5]) != '') ? true : false);
		$mast_type           = ((trim($data[6]) != '') ? true : false);
		$feasible_by   = ((trim($data[7]) != '') ? true : false);
		

		$off_net_provider_name   = ((trim($data[8]) != '') ? true : false);
		
		
		$otc 		= ((trim($data[9]) != '') ? true : false);
		$arc 		= ((trim($data[10]) != '') ? true : false);
		$feasible_remarks 		= ((trim($data[11]) != '') ? true : false); 
		
		$delivery_timeline      = ((trim($data[12]) != '') ? true : false);
		
		
		$latitude                  = ((trim($data[13]) != '') ? true : false);
		$longitude                 = ((trim($data[14]) != '') ? true : false); 
		$fiber_distance            = ((trim($data[15]) != '') ? true : false); 		 

		/* $connReqObj->FCF_FEASIBILITY_ID = trim($data[0]);   
		$connReqObj->FVFI_FEAS_STATUS =  trim($data[1]); 				
		$connReqObj->FVFI_MAST_HT = trim($data[5]);
		$connReqObj->FVFI_MAST_TYPE = trim($data[6]); 
		$connReqObj->FVFI_FEASIBLE_BY = trim($data[7]);
		$connReqObj->FVFI_VEND_ID = 3;
		$connReqObj->FVFI_FIBER_DIS_KMS = "";   				

		$connReqObj->FVFI_SUBPROVD_NAME = trim($data[8]);
		$connReqObj->FVFI_OTC = trim($data[9]);
		$connReqObj->FVFI_ARC = trim($data[10]);    				
		 $connReqObj->FVFI_FEAS_REMARK = trim($data[11]);   
		$connReqObj->FVFI_DEL_TIME = trim($data[12]); 
		$connReqObj->FVFI_LATTITUDE = trim($data[13]);
		$connReqObj->FVFI_LONGITUDE = trim($data[14]);   
		$connReqObj->FVFI_ACTIVE_STATUS = 'Y'; 	  */  
        $feas_status_for_pdf = false;
		if ($wireless_feasible) {
			$feasible_status = "Wireless Feasible";
			$feasible_status_check = true;
            $feas_status_for_pdf = true;
		}elseif ($fiber_feasible) {
			$feasible_status = "Fiber Feasible";
			$feasible_status_check = true;	
            $feas_status_for_pdf = true;		
		}elseif ($not_feasible) {
			$feasible_status = "Not Feasible";
			$feasible_status_check = true;	
            $feas_status_for_pdf = false;		
		}elseif ($rejection) {
			$feasible_status = "Rejection"; 
			$feasible_status_check = true;	
            $feas_status_for_pdf = false;		 
		} 
		
		$query = "select s.* from fus_conn_feasibility s where s.fcf_feasibility_id = '".trim($data[0])."' and fcf_status = 'Y'";  
		
		$res = DB::ExecuteQuery($query);  

		$query1 = "select s.* from fus_vend_feas_impl s where s.fcf_feasibility_id = '".trim($data[0])."' and fvfi_active_status = 'Y' and fvfi_vend_id = '".$vendor_id."'"; 
		//echo $query1;
		//exit; 
		$res1 = DB::ExecuteQuery($query1);   
		
		//echo "<pre>";
		//print_r($res1);  
		//exit;  
		if ($res[0]['FCF_FEASIBILITY_ID'] != "")
		{
			//$valid = true; 
			$feasibility_value = $res[0]['FCF_FEASIBILITY_ID']; 			
		} else {
			//$valid = false;   			
			$feasibility_value = "";  
		}    
		
		if ($res1[0]['FCF_FEASIBILITY_ID'] != "")
		{
			//$valid = false; 
			$feasibility_value1 = $res1[0]['FCF_FEASIBILITY_ID']; 			
		} else {
			//$valid = true; 			  			
			$feasibility_value1 = "";      
		} 
				

		if($feasibility_id == true &&  $feasible_status_check == true &&  $feasibility_value != "" && $feasibility_value1 == ""){ //****	
			$valid = true;  
		} else { 
			$valid = false; 
		}  
		


        echo "<tr>";
        
        if($feasibility_id == true){ 
                echo '<td class="tblsubheader1" align="left">'.trim($data[0]).'</td>';
        }else{

            echo '<td class="tblsubheader1" align="center" style="color:#FF0000;"> - </td>';
        }
        
        if($feasible_status_check==true){ 
                echo '<td class="tblsubheader2" align="left">'.trim($feasible_status).'</td>';
        }else{  
            echo '<td class="tblsubheader2" align="center" style="color:#FF0000;"> - </td>';
        }            

        if($mast_height==true){
                echo '<td class="tblsubheader2" align="left">'.trim($data[5]).'</td>';
        }else{ 
            echo '<td class="tblsubheader2" align="center" style="color:#FF0000;"> - </td>';
        }          
		
        if($mast_type==true){
                echo '<td class="tblsubheader2" align="left">'.trim($data[6]).'</td>';
        }else{ 
            echo '<td class="tblsubheader2" align="center" style="color:#FF0000;"> - </td>';
        }          		 
		
        if($feasible_by==true){
                echo '<td class="tblsubheader2" align="left">'.trim($data[7]).'</td>';
        }else{ 
            echo '<td class="tblsubheader2" align="center" style="color:#FF0000;"> - </td>';
        }
		
        if($off_net_provider_name==true){
                echo '<td class="tblsubheader2" align="left">'.trim($data[8]).'</td>';
        }else{ 
            echo '<td class="tblsubheader2" align="center" style="color:#FF0000;"> - </td>';
        }          		 								
		
        if($otc==true){
                echo '<td class="tblsubheader3" align="left">'.trim($data[9]).'</td>';
        }else{
            echo '<td class="tblsubheader3" align="center" style="color:#FF0000;"> - </td>';
        }   
		
        if($arc==true){ 
                echo '<td class="tblsubheader3" align="left">'.trim($data[10]).'</td>';
        }else{
            echo '<td class="tblsubheader3" align="center" style="color:#FF0000;"> - </td>';
        }     
		
        if($feasible_remarks==true){ 
                echo '<td class="tblsubheader3" align="left">'.trim($data[11]).'</td>';
        }else{
            echo '<td class="tblsubheader3" align="center" style="color:#FF0000;"> - </td>';
        }     		
		
        if($delivery_timeline==true){ 
                echo '<td class="tblsubheader3" align="left">'.trim($data[12]).'</td>';
        }else{
            echo '<td class="tblsubheader3" align="center" style="color:#FF0000;"> - </td>';
        }     			
        if($latitude==true){ 
                echo '<td class="tblsubheader3" align="left">'.trim($data[13]).'</td>';
        }else{
            echo '<td class="tblsubheader3" align="center" style="color:#FF0000;"> - </td>';
        }     					
        if($longitude==true){ 
                echo '<td class="tblsubheader3" align="left">'.trim($data[14]).'</td>';
        }else{
            echo '<td class="tblsubheader3" align="center" style="color:#FF0000;"> - </td>';
        }       							
        
		
/*        if($address1==true  ){ 
                echo '<td class="tblsubheader4" align="left">'.oracleRemoveSlashes($data[8]).",".oracleRemoveSlashes($data[9]).",".oracleRemoveSlashes($data[10]).'</td>';
        }else{
            echo '<td class="tblsubheader4" align="center" style="color:#FF0000;"> - </td>';
        }           
*/                 
        
		/*if($csvList[$row] == 1){ 	
            echo '<td class="tblsubheader10" align="center" >'.$insertFeasID .'</td>';
			echo '<td class="tblsubheader11" align="center" > Feasibility Created </td>';
			$err = "Feasibility Created";		
			$flag = "Success";	
        }
        
		$fiber_feasible           = ((trim($data[2]) != '') ? true : false);
		$not_feasible	= ((trim($data[3]) != '') ? true : false);
		$rejection                = ((trim($data[4]) != '') ? true : false); */ 
		// echo trim($data[0]).'feas id';    
		// echo $valid.'valid id'; exit;   
        if(!$valid){   	     				
		
            if(!$feasibility_id){ 
                echo '<td class="tblsubheader11" align="center" style="color:#FF0000;"> Feasibility Empty. </td>'; 
				$err = "Feasibility Empty."; 
			}elseif (trim($feasibility_value == "")) {        
                echo '<td class="tblsubheader11" align="center" style="color:#FF0000;"> Please enter valid feasibility id. </td>';
			}elseif (trim($feasibility_value1 != "")) {  
                echo '<td class="tblsubheader11" align="center" style="color:#FF0000;"> Feasibility Id already available. </td>'; 
			}elseif((strtoupper(trim($data[1])) != 'YES') && (strtoupper(trim($data[2])) != 'YES') && (strtoupper(trim($data[3])) != 'YES') && (strtoupper(trim($data[4])) != 'YES')){      
                echo '<td class="tblsubheader11" align="center" style="color:#FF0000;"> Feasibility status Empty. </td>';
				$err = "Feasibility status Empty."; 
            }elseif(strtoupper(trim($data[1])) == 'YES'){ 
				if (!$mast_height){
					echo '<td class="tblsubheader11" align="center" style="color:#FF0000;"> Master Height Empty. </td>'; 
					$err = "Master Height Empy.";     
				} elseif (!$mast_type) { 
					echo '<td class="tblsubheader11" align="center" style="color:#FF0000;"> Master Type Empty. </td>'; 
					$err = "Master Type Empy.";   		 			
				} elseif (!$feasible_by){ 
					echo '<td class="tblsubheader11" align="center" style="color:#FF0000;"> Feasible By Empty. </td>'; 
					$err = "Feasible By Empty.";      
				} elseif ($feasible_by != "On-net" || $feasible_by != "Off-net") { 
					echo '<td class="tblsubheader11" align="center" style="color:#FF0000;"> Please enter valid Feasible By value. </td>';   
					$err = "Master Type Empy.";   		 			 
				} elseif (!$otc){ 
					echo '<td class="tblsubheader11" align="center" style="color:#FF0000;"> OTC value is Empty. </td>';   
					$err = "OTC value is Empty.";   
				} elseif (!$arc) {
					echo '<td class="tblsubheader11" align="center" style="color:#FF0000;"> ARC value is Empty. </td>';    
					$err = "ARC value is Empty.";      
				}				 
            }
			/* elseif(strtoupper(trim($data[1])) == 'YES'){     
				if (!$feasible_by){
					echo '<td class="tblsubheader11" align="center" style="color:#FF0000;"> Feasible By Empty. </td>'; 
					$err = "Feasible By Empty.";      
				} elseif ($feasible_by != "On-net" || $feasible_by != "Off-net") { 
					echo '<td class="tblsubheader11" align="center" style="color:#FF0000;"> Please enter valid Feasible By value. </td>';   
					$err = "Master Type Empy.";   		 			 
				}		      
            } */ 
			elseif(strtoupper(trim($data[2])) == 'YES'){        
				if (!$fiber_distance){ 
					echo '<td class="tblsubheader11" align="center" style="color:#FF0000;"> Fiber Distance is Empty. </td>';  
					$err = "Fiber Distance is Empty.";   
				} elseif (!$otc){ 
					echo '<td class="tblsubheader11" align="center" style="color:#FF0000;"> OTC value is Empty. </td>';   
					$err = "OTC value is Empty.";   
				} elseif (!$arc){
					echo '<td class="tblsubheader11" align="center" style="color:#FF0000;"> ARC value is Empty. </td>';    
					$err = "ARC value is Empty.";      
				}
            }else{                 
                echo '<td class="tblsubheader11" align="center" style="color:#FF0000;"> Please fill the required fields. </td>';
				$err = "Please fill the required fields.";	
            }
			
		} else { 
                echo '<td class="tblsubheader11" align="center" style="color:#449d44;"> Valid. </td>';			  
		} 
		
		// $_SESSION['csverr'] = $fetchArr;	  
		if($valid) { 
			$insertFeasID = $connReqObj->Insert($data,$vendor_id); 

            if($feas_status_for_pdf){
                echo '<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
                    <script>
                        createpdf();
                        function createpdf(){
                            var restURL="../../BSO_feasibility_pdf_bulk.php?feas_id='.trim($data[0]).'&vendor_id='.$vendor_id.'";
                            $.ajax({
                                type: "GET",
                                url: restURL,
                                dataType:"json",
                            });
                        }
                    </script>';
            }

		}		
}
       

		 //echo trim($data[0]).'feas id';   
		 //echo $valid.'valid id'; exit;    
		 
		 

 
}  		  
?>
   </table>    
	<?php  if($valid) { ?>
	<div class="navwrap" style="margin-top: 10px; left: -43%;"> 
        <span class="success" style="border-color: #449d44;color: #449d44;"> Data Inserted Successfully. </span> <br><br> 	
		<ul style = "left: 40%;">  
			<li>
			<input type="button" id="redrt2" class="btn-sm btn-success " name="cnc" tabindex="2" onclick="javascript:window.location.href = 'partner_feas_bulk.php'" value="Back" style="border-color: #BFD630; background: #BFD630 !important;"> 
			</li>  
		</ul>
	</div>      
	<?php }  else { ?>
	<div class="navwrap" style="margin-top: 10px; left: -43%;"> 
        <span class="success" style="border-color: #449d44;color: #449d44;"> Invalid Data, Kindly check the csv. </span> <br><br> 	
		<ul style = "left: 40%;">   
			<li>
			<input type="button" id="redrt2" class="btn-sm btn-success " name="cnc" tabindex="2" onclick="javascript:window.location.href = 'partner_feas_bulk.php'" value="Back" style="border-color: #BFD630; background: #BFD630 !important;"> 
			</li>  
		</ul>
	</div>      		
	<?php }	?> 
			<?php /*	 
    <div> 
        <center>
        <span class="success" style="border-color: #449d44;color: #449d44;"> Data Inserted Successfully. </span> <br><br>
        <input type="button" class="" style="color: #FFF !important;background: #bfd630 ! important;"  value="Back to List" onclick="goHome()" >
        <input type="button" class="" style="color: #FFF !important;background: #bfd630 ! important;"  value="Upload CSV" onclick="uploadCsv()" >
		<input type="button" class="" style="color: #FFF !important;background: #bfd630 ! important;"  value="Error Report" onclick="downloadErrReport()" >
        </center>
    </div>

    <div> 
        <center>
        <span class="success" style="border-color: #449d44;color: #449d44;"> Invalid Data, Kindly check the csv. </span> <br><br>
        <input type="button" class="" style="color: #FFF !important;background: #bfd630 ! important;"  value="Back to List" onclick="goHome()" >
        <input type="button" class="" style="color: #FFF !important;background: #bfd630 ! important;"  value="Upload CSV" onclick="uploadCsv()" >
        <input type="button" class="" style="color: #FFF !important;background: #bfd630 ! important;"  value="Error Report" onclick="downloadErrReport()" >
        </center>
    </div>
*/ ?>           
   </div> 
</div>
</div>	 
</div>	  
</div>	  
</div>	  
</div>	  
</div>	  
   <footer class="footer">
     <div class="container-fluid">
       <div class="row">
         <div class="copyright col-sm-12 text-center">Copyright © 2020,<span>
             &nbsp;<a target="_blank" href="http://corporate.sify.com/">Sify Technologies Limited.</a></span>&nbsp;All rights reserved.
         </div>
       </div>
     </div>
   </footer>
 </body>           
 </html>

    
    <script type="text/javascript">
        function goHome() {
            window.location = 'index.php';
        }
        function uploadCsv() {
            window.location = 'feas_bulk.php';
        }
	
	function downloadErrReport() {							
		window.location = 'csv_error_report.php';
	}
    </script>
<?php
#############################################################################################     

class CsvImporter { 

    private $fp;
    private $parse_header;
    private $header;
    private $delimiter;
    private $length;

    //-------------------------------------------------------------------- 
    function __construct($file_name, $parse_header = false, $delimiter = ",", $length = 8000) {
        $this->fp = fopen($file_name, "r");
        $this->parse_header = $parse_header;
        $this->delimiter = $delimiter;
        $this->length = $length;
        //$this->lines = $lines;

        if ($this->parse_header) {
            $this->header = fgetcsv($this->fp, $this->length, $this->delimiter);
        }
    }

    //-------------------------------------------------------------------- 
    function __destruct() {
        if ($this->fp) {
            fclose($this->fp);
        }
    }
	
	

    //-------------------------------------------------------------------- 
    function get($max_lines = 0) {
        //if $max_lines is set to 0, then get all the data 

        $data = array();

        if ($max_lines > 0)
            $line_count = 0;
        else
            $line_count = -1; // so loop limit is ignored 

        while ($line_count < $max_lines && ($row = fgetcsv($this->fp, $this->length, $this->delimiter)) !== FALSE) {
            if (trim($row[0]) != "") {
                if ($this->parse_header) {
                    $row_new = array();
                    foreach ($this->header as $i => $heading_i) {
                        $row_new[] = $row[$i];
                    }
                    $data[] = $row_new;
                } else {
                    $data[] = $row;
                }

                if ($max_lines > 0)
                    $line_count++;
            }
        }
        return $data;
    }

    //-------------------------------------------------------------------- 
}  
?>  