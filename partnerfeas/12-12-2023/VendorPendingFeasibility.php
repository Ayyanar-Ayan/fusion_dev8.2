 <!DOCTYPE html>
<html>
<?php include_once("common.php"); ?>
 <?php

 session_start(); 
  
   if(!isset($_SESSION['PROVIDER_SESSION']) || (isset($_SESION['PROVIDER_SESSION']) && $_SESSION['PROVIDER_SESSION'] == 0)){
     
	header("Location: " . CSSPATH . "login.php");die();
   }
  ?>
<head>
<link rel="stylesheet" href="<?php  echo CSSPATH; ?>bootstrap/BSO.css">
<link rel="stylesheet" href="<?php  echo CSSPATH; ?>bootstrap/style.css">
<link rel="stylesheet" href="<?php  echo CSSPATH; ?>bootstrap/css/bootstrap.min.css">
  <script src="<?php  echo CSSPATH; ?>bootstrap/jquery.min.js"></script>
  <script src="<?php  echo CSSPATH; ?>bootstrap/js/bootstrap.min.js"></script>
 <script src="<?php  echo CSSPATH; ?>bootstrap/Validations.js"></script>
  <link href="rws/dist/css/bootstrap.min.css" rel="stylesheet">
   <link href="rws/dist/css/fusion.css" rel="stylesheet">
   <!-- <link href="rws/dist/css/style.css" rel="stylesheet"> -->
   <link href="rws/dist/css/style-responsive.css" rel="stylesheet">

<script type="text/javascript">  
   $(document).ready(function() {  
     $("#pageloader").fadeOut(2000);  
   });
</script>

		<div id="pageloader" style="">
			<div class="pageloader">
				<div class="thecube">
					<div class="cube c1"></div>
					<div class="cube c2"></div>
					<div class="cube c4"></div>
					<div class="cube c3"></div>
				</div>

				<div class="textedit">
					<span class="site-name">Partner Portal.</span>
					<span class="site-tagline">Please Wait...</span>
				</div>	
			</div><!-- .pageloader -->
		</div>
		<title>Pending Feasibility</title>
</head>
<body>





<div class="container-fluid">
<div class="row banner">

<div class="col-md-2 col-lg-3">
                                    <img class="logo" src="<?php  echo CSSPATH; ?>images/logo.png" alt="logo">
                                </div>
								<div class="col-md-10 col-lg-9 menu">
                                    <div class="navbar-collapse collapse" style="padding-right: 80px;">
                                        <ul id="w0" class="navbar-nav nav">
                                                <li class="dropdown">
                                                    <a href="#" class="dropdown-toggle" data-toggle="dropdown">Menu<span class="caret"></span></a>
                                                    <div class="dropdown-menu">
                                                        <ul>
                                                            <li><a href="<?php  echo CSSPATH; ?>VendorDashboard.php">Partner Dashboard</a></li>
                                                            <li><a href="<?php  echo CSSPATH; ?>Vendorcompleted.php">Completed Dashboard</a></li>
                                                            <li><a href="<?php  echo CSSPATH; ?>Vendorpending.php">Pending Status</a></li>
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
										
                                                                                    <div class="welcome">Welcome <span>	
	<?php
		include_once ("common.php");
		session_start();
		
		$VendorDetails =$_SESSION['PROVIDER_SESSION'];
		//print_r($VendorDetails);
		
		$vendoName='';
		foreach($VendorDetails as $vendorValues)
		{
			
			$vendoName= $vendorValues['PARTNER_NAME'];
		} 
		echo $vendoName;
		//print_r($vendoID);
		//print_r($vendoName);
		 ?> </span></div>
                                                                            </div>
                                </div>
                            </div>
                        </div>
  <div class="row">
  <div class="mainform">
  <div class="container-fluid updateform">
  <div class="row">
           <div class="col-12 formtitle" style="text-align:center;">
             Pending Feasibility Update Form
           </div>
     </div>
	
<div class="row"> 
           <div class="col-12 formsubheading">
             Customer Information
           </div>
     </div>     
	
		<?php
		include_once ("common.php");
		session_start();
		$URL= $_SERVER['REQUEST_URI'];
		$url_components = parse_url($URL); 
		parse_str($url_components['query'], $params);
		$fid=$params['fid'];
		$LM = $params['lm'];
		//$vid=$params['vid'];
		$VendorDetails =$_SESSION['PROVIDER_SESSION'];
		//print_r($VendorDetails);
		$vid='';
		
		foreach($VendorDetails as $vendorValues2)
		{
			$vid= $vendorValues2['VENDOR_ID'];
		
		} 
		
			$vcustomer = new SIFY_FEASIB_VENDOR_MAPPING();
			$result = $vcustomer->GetCustomerDetails($fid,$vid,$LM);
			foreach($result as $values)
			{
				echo "<div class='row'> 
			   <div class='col-md-2'>
				 <label>Partner Name</label>
			   </div>
			   <div class='col-md-4'>
				 ".$values['PARTNER_NAME']."
			   </div>
			   <div style='display:none' id='dvCustID'>
				 
			   </div>
			   <div class='col-md-2'>
				 <label>Customer Name</label>
			   </div>
			   <div class='col-md-4'>
				 ".$values['CUST_NAME']."
			   </div>
			</div>
			<div class='row'> 
			   <div class='col-md-2'>
				 <label>Feasibility ID</label>
			   </div>
			   <div class='col-md-4'>
				 ".$values['FEASIBILITY_ID']."
			   </div>
			   <div class='col-md-2'>
				 <label>Customer Contact Number </label>
			   </div>
			   <div class='col-md-4'>
				 ".$values['PHONE1'].",".$values['PHONE2']."
			   </div>
			</div>
			<div class='row'> 
			   <div class='col-md-2'>
				 <label>City</label>
			   </div>
			   <div class='col-md-4'>
				 ".$values['FEAS_CITY']."
			   </div>
			   <div class='col-md-2'>
				 <label>State</label>
			   </div>
			   <div class='col-md-4'>
				 ".$values['STATE']."
			   </div>
			</div>
			<div class='row'> 
			   <div class='col-md-2' id='dvAddress'>
				 <label>Address</label>
			   </div>
			   <div class='col-md-4'>
				 ".$values['ADDRESS']."
			   </div>
			   <div class='col-md-2'>
				 <label>PIN Code</label>
			   </div>
			   <div class='col-md-4'>
				 ".$values['PINCODE']."
			   </div>
			</div>
			<div class='row'> 
			   
			   <div class='col-md-2'>
				 <label>Band Width</label>
			   </div>
			   <div class='col-md-4'>
				 ".$values['PORT_BW']."-".$values['PORT_BW_TYPE']."
			   </div>
			   <div class='col-md-2'>
				 <label>Sales Person Name</label>
			   </div>
			   <div class='col-md-4'>
				 ".$values['SALES_PERSON']."
			   </div>
			</div>";
			}
		
		 ?> <br/>
		 <!-- Added by Ayyanar - 16-03-2023 -->
		 <input type ="hidden" name="lmname" id="lmname" value="<?php echo $LM; ?>"/>
		 <div class="row"> 
           <div class="col-12 formsubheading">
             Pending Feasibility Status Update
           </div>
		</div>   
<div class="container-fluid dvPending">
		<div class="row"> 
			   <div class="col-md-3">
				<label>Current Ageing Pending Days</label>
			   </div>
			   <div class="col-md-3" id="dvAgeing">
				<?php
						include_once ("common.php");
						session_start();
						$URL= $_SERVER['REQUEST_URI'];
						$url_components = parse_url($URL); 
						parse_str($url_components['query'], $params);
						
						$vcustomer = new SIFY_FEASIB_VENDOR_MAPPING();
						$result = $vcustomer->GetFeasibiityAssignedDate($fid,$vid);
						
						foreach($result as $values)
						{
							$assiDate=date_create($values['FCF_CREATED_ON']);
							
							$todayDate=date_create(date("Y/m/d"));
							
							$diff=date_diff($todayDate,$assiDate);
							echo $diff->format("%R%a days");
							echo "<div style='display:none' id='dvCreatedOn'>
				 ".$values['FCF_CREATED_ON']."
			   </div>";
						} 
		
				?>
			   </div>
			   <div class="col-md-3 center">
				 <label>Feasibility Status<span style="color:red">*</span></label>
			   </div>
			   <div class="col-md-3">
				 <select id="feasibilitystatus" required>
				 <option value=""></option>
				 <option value="Wireless Feasible">Wireless Feasible</option>
				  <option value="Fiber Feasible">Fiber Feasible</option>
				  <option value="Not Feasible">Not Feasible</option>
				 <option value="Rejection">Rejection</option>
				 
				</select>
			   </div>
		 </div> 
<div class="row" id="dvMast"> 
			   <div class="col-md-3">
				 <label>Mast Heights (in Mts)<span style="color:red">*</span></label>
			   </div>
			   <div class="col-md-3">
				 <select id="mastheights">
					<option value=""></option>
					<option value="3">3</option>
					<option value="6">6</option>
					<option value="9">9</option>
					<option value="12">12</option>
					<option value="15">15</option>
					<option value="18">18</option>
					<option value="21">21</option>
					<option value="24">24</option>
					<option value="27">27</option>
					<option value="30">30</option>
				</select>
			   </div>
			   <div class="col-md-3">
				 <label>Mast Type<span style="color:red">*</span></label>
			   </div>
			   <div class="col-md-3">
				  <select id="masttype">
				  <option value=""></option>
					  <option value="RBT">RBT</option>
					  <option value="GBT">GBT</option>
				</select>
			   </div>
		 </div> 
<div class="row" id="dvfeasibleby"> 
			   <div class="col-md-3">
				 <label>Feasible By<span style="color:red">*</span></label>
			   </div>
			   <div class="col-md-3">
				 <select id="FeasibileBy">
				 <option value=""></option>
					  <option value="On-net">On-net</option>
					  <option value="Off-net">Off-net</option>
				</select>
			   </div>
			   <div class="col-md-3">
				 <label>If Off net, Provider Name</label>
			   </div>
			   <div class="col-md-3">
				  <input type="text" id="subprovider">
			   </div>
		 </div> 
		<div class="row" id="dvFiberDistance"> 
			   <div class="col-md-3">
				 <label>Fiber Distance in Kms<span style="color:red">*</span></label>
			   </div>
			   <div class="col-md-3">
				  <input type="number" id="fiberdistance">
			   </div>
			   
		 </div> 
		 <div class="row" id="dvOTCARC">
		 <div class="col-md-3">
				 <label>OTC(Rs.)Kms<span style="color:red">*</span></label>
			   </div>
			   <div class="col-md-3">
				  <input type="number" name="otc" id="otc">
				  
			   </div>
			   <div class="col-md-3">
				 <label>ARC(Rs.)Kms<span style="color:red">*</span></label>
			   </div>
			   <div class="col-md-3">
				  <input type="number" id="arc" name="arc">
			   </div>
		 </div>
<div class="row"> 
			   
			   <div class="col-md-3">
				 <label>Feasibile Remarks</label>
			   </div>
			   <div class="col-md-3">
				<textarea id="remarks"></textarea>
			   </div>
			   <div class="col-md-3">
					<div id="dvDelTimeTitle"><label>Delivery Timeline</label></div>
					<div id="dvNonFeasibleReasons"><label>Non Feasible Reasons</label></div>
					<div id="dvRejection"><label>Rejection</label></div>
			   </div>			  
			   <div class="col-md-3">
				   
						<select id="deliverytime">
							<option value=""></option>
							<option value="1Week">1Week</option>
							<option value="2Weeks">2Weeks</option>
							<option value="3Weeks">3Weeks</option>
							<option value="4Weeks">4Weeks</option>
							<option value="5Weeks">5Weeks</option>
							<option value="6Weeks">6Weeks</option>
							<option value="7Weeks">7Weeks</option>
							<option value="8Weeks">8Weeks</option>
							<option value="9Weeks">9Weeks</option>
						</select>
						<select id="NonFeasibleReasons">
							 <option value=""></option>
							  <option value="LOS Obstruction">LOS Obstruction</option>
							  <option value="Out of coverage">Out of coverage</option>
							  <option value="BW not available at BSTN">BW not available at BSTN</option>
							  <option value="Sector not avaialble at BSTN">Sector not avaialble at BSTN</option>
							  <option value="No Space for RBT/GBT">No Space for RBT/GBT</option>
						</select>
						 <select id="Rejection">
							<option value=""></option>
							  <option value="LC not reachable">LC not reachable</option>
							  <option value="Nead current Number">Nead current Number</option>
							  <option value="wrong address">wrong address</option>
						</select>
					
			   </div>
		 </div> 
<div class="row"> 
			    <div class="col-md-3">
				 <label>Latitude</label>
			   </div>
			   <div class="col-md-3">
				 <input name="latitude" id="latitude">
			   </div>
			   <div class="col-md-3">
				 <label>Longitude</label>
			   </div>
			   <div class="col-md-3">
				  <input name="longitude" id="longitude">
			   </div>
		 </div> 
<div class="row"> 
			   
			   <div class="col-md-3">
				 <label>Date of Closure/Time</label>
			   </div>
			   <div class="col-md-3">
				 <?php
				 echo date('d-m-y');
				 ?>
			   </div>
			    <div class="col-md-3">
				 <label>Provider Name</label>
			   </div>
			   <div class="col-md-3" id="dvProviderName">
				 	<?php
						include_once ("common.php");
						session_start();
						
						$VendorDetails =$_SESSION['PROVIDER_SESSION'];
						//print_r($VendorDetails);
						
						$vendoName='';
						
						foreach($VendorDetails as $vendorValues)
						{
							
							$vendoName= $vendorValues['PARTNER_NAME'];
							
						} 
						echo $vendoName;
					 ?>
			   </div>
			   <div style="display:none;" id="dvProviderID">
			   <?php
						include_once ("common.php");
						session_start();
						
						$VendorDetails =$_SESSION['PROVIDER_SESSION'];
						//print_r($VendorDetails);
						
						
						$vendorID='';
						foreach($VendorDetails as $vendorValues)
						{
							
							
							$vendorID= $vendorValues['VENDOR_ID'];
						} 
						echo $vendorID;
					 ?>
			   </div>
		 </div> 	
<div class="row"> 
			  
			   <div class="col-md-8">
				<div id="valiadtionmessage" class="valiadtionmessage"></div>
			   </div>
			   <div class="col-md-2">
			   <button type="button" id="btnSave" class="btn btn-primary">Submit</button>
			   </div>
			   <div class="class="col-md-2">
				
				<button type="button" class="btn btn-primary" id="btnCancel" onclick="window.location.href='<?php  echo CSSPATH; ?>Vendorpending.php';">Cancel</button>
			   </div>
			   
		 </div> 
		
</div>		 
 </div>
 </div>
  </div>
 </div>
 <br/>
 <br/>
<footer class="footer">
    <div class="container-fluid">
        <div class="row">
            <div class="copyright col-sm-12 text-center">Copyright &#169; 2020,<span>
                    &nbsp;<a target="_blank" href="http://corporate.sify.com/">Sify Technologies Limited.</a></span>&nbsp;All rights reserved.
            </div>
        </div>
    </div>
</footer>
</body>
</html>