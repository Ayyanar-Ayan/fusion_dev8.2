 <!DOCTYPE html>
 <html ng-app="myApp" ng-app lang="en">
 <?php include_once("../../common.php"); ?>  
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
   

   <div id="pageloader">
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
			 <?php	  
					$VendorDetails =$_SESSION['PROVIDER_SESSION'];    
					$vendorid = $VendorDetails[0]['VENDOR_ID'];    
			 ?> 			      
             <div class="welcome">Welcome <span><?php  echo $VendorDetails[0]['PARTNER_NAME']; ?></span></div>    		 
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

<div id="content"> 
<table width="98%" align='center' cellpadding='0' cellspacing='0' >
	<tr>
		<td valign="top" width="85%"><br/>
		
		<div id="loading" style="position:absolute;z-index:1;display:none;text-align:center;vertical-align:middle;border:0px solid red;width:950px;">
				<img src="../images/loading_bar.gif" width="300px" height="300" alt="loading..." title="loading..." />		 
		</div>

		<!-- <div id="container">        
			<script type="text/javascript">fnLoadReadyState('<?php echo $mod ?>','<?php echo $custName ?>','<?php echo $pid ?>','<?php echo $mid ?>');</script>
		</div> -->


		<div id="container">		 
	<div class="comments">
	


		<div class="active">
			<form id="partner_bulk" class="formular" name="partner_bulk" method="post" style="width:100%;" action="db_operation_bulk.php" enctype="multipart/form-data"> 
				<div class="row">
					<div class="col1"> </div>
					<div class="col2">
                                            <label class="label" style='float: right;padding-top:12px;'> CSV Upload <sup>*</sup> : </label>
					</div>
					<div class="col3">
<!--					<input id="BULK_UPLOAD" class="file text-input" type="file" name="BULK_UPLOAD" tabindex="1" style='height: 30px;'>-->
					<input name="BULK_UPLOAD" id="BULK_UPLOAD" type="file">
					<input name="vendor_id" id="vendor_id" 
					value ="<?php echo $vendorid;?>" type="hidden">   
					</div>      
					<div class="col4"> </div>
					<br class="br" style="clear:both;">
				</div>

<!--				<div class="row"></div>-->

				<div class="navwrap" style='margin-top: 10px;'>
					<ul>
						<li>
						<input type="button" id="redrt2" class="btn-sm btn-success " name="cnc" tabindex="2" onclick="javascript:window.location.href = 'feas_bulk.php?menuid=<?php echo $mid; ?>&dId=<?php echo $mod; ?>'" value="Cancel" style="background: #5cb85c !important;">
						</li>
						<li class="last">
						<input id="sal_submit" class="btn-sm btn-success " type="submit" name="sal_submit" tabindex="3" value="Submit" style="background: #5cb85c !important;">
						</li>
					</ul>
				</div>     

                                <div class="row active"></div> 
                                
                                <div class="row" style='margin-top: 10px;'>
					<div class="col1"> </div>
					<div class="col2">
                                            <input type="button" id="sampleDownload" class="btn-sm btn-success" name="sampleDownload" tabindex="4" value="Download sample CSV file" onclick="javascript:window.open('feasible_bulk_upload_l.csv','_blank')" style="background: #5cb85c !important; width: 45% !important;">
                                                    <label class="label1">  
                                                        Note: Field(s) marked with
                                                        <sup>*</sup>
                                                          are mandatory fields
                                                    </label>
                                        </div> 
					<div class="col3"> </div>
					<div class="col4"> </div>
					<br style="clear:both;">
				</div>
                                
				<div class="clearer"></div>
				<input id="pid" class="hidden" type="hidden" name="pid" value="">
				<input id="mid" class="hidden" type="hidden" name="mid" value="<?php echo $mid; ?>">
				<input id="mod" class="hidden" type="hidden" name="mod" value="<?php echo $mod; ?>">

			</form>
		</div>

	</div>
</div>

		</td>
	</tr>
</table>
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