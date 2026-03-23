<?php 
//echo $_SERVER[REQUEST_URI]; exit;
if(isset($_SESSION['si_userid'])) {
}
else {
	//echo '1'.$_SERVER[REQUEST_URI];
	//exit;
		echo '<script type="text/javascript"> 
		alert("Session Expired");
		window.location.href = "https://sifynet.sify.net/";
	         </script>';
}
?>

<aside id="sidebar" class="sidebar">

    <ul class="sidebar-nav" id="sidebar-nav">
<?php 
	$hr_access = array("manoranjan.amrith", "prabu.narayanasamy", "prabu.narayanasamy", "balamurugan.swamy", "ayyanarappan.rayan","janakiraman.dinakaran","susai.sebastian","maria.shifali","sarath.mala","vignesh.chandrasekar", "rangabashyam.raghu"); 
	$admin_access = array("prabu.narayanasamy", "ayyanarappan.rayan");
	if (in_array($_SESSION['si_loginname'], $hr_access)) {
?>

      
      <li class="nav-item">
        <a class="nav-link collapsed" data-bs-target="#components-nav" data-bs-toggle="collapse" href="#">
          <i class="bi bi-person-workspace"></i><span>HR</span><i class="bi bi-chevron-down ms-auto"></i>
        </a>
        <ul id="components-nav" class="nav-content collapse " data-bs-parent="#sidebar-nav">
          
		 <?php if (in_array($_SESSION['si_loginname'], $hr_access) || $_SESSION['si_loginname'] == 'janakiraman.dinakaran') { ?>
		  <!-- <li>
            <a href="https://sifynet.sify.net/contract_creation.php">
              <i class="bi bi-circle"></i><span>Contract Creation</span>
            </a>
          </li>
		  <li>
            <a href="https://sifynet.sify.net/contract_termination.php">
              <i class="bi bi-circle"></i><span>Contract Termination</span>
            </a>
          </li> -->

		 <?php } ?>
		  <?php if (in_array($_SESSION['si_loginname'], $admin_access) || $_SESSION['si_loginname'] == 'balamurugan.swamy' || $_SESSION['si_loginname'] ==  'susai.sebastian') { ?>
		  <li>
            <a href="https://sifynet.sify.net/appraisal/ltr_check_2.2.php">
              <i class="bi bi-circle"></i><span>PMS Letter</span>
            </a>
          </li>
		 <?php } ?>
		 <?php if ($_SESSION['si_loginname'] != 'janakiraman.dinakaran') { ?>

		  <li>
            <a href="https://apps.sify.net/self-service/email_id_verification.php">
              <i class="bi bi-circle"></i><span>Email ID Verification</span>
            </a>
          </li>
		  
		   <li>
            <a href="https://sifynet.sify.net/hr-asso-mapping.php">
              <i class="bi bi-circle"></i><span>HR Associate Mapping</span>
            </a>
          </li>
		  
		  <li>
            <a href="https://sifynet.sify.net/ctr_eligibility.php">
              <i class="bi bi-circle"></i><span>Contract Claim - Eligibility</span>
            </a>
          </li>
		  
		  <li>
            <a href="https://sifynet.sify.net/ctr_claim_status.php">
              <i class="bi bi-circle"></i><span>Contract Claims Report</span>
            </a>
          </li>
		  
		  <li>
            <a href="https://sifynet.sify.net/contract_report.php">
              <i class="bi bi-circle"></i><span>Contract Report</span>
            </a>
          </li>
		  
		 <?php } ?>
		  
		  
          
        </ul> 
      </li><!-- End Forms Nav -->
<?php } ?>	


		<li class="nav-item">
        <a class="nav-link collapsed" data-bs-target="#tables-nav" data-bs-toggle="collapse" href="#">
          <i class="bi bi-cash-coin"></i><span>Contract Claims</span><i class="bi bi-chevron-down ms-auto"></i>
        </a>
        <ul id="tables-nav" class="nav-content collapse " data-bs-parent="#sidebar-nav">
          <?php if($_SESSION['si_userdesgname'] == 'Contract Associate' || $_SESSION['si_userdesgname'] == 'CASSO' || $_SESSION['si_loginname'] == 'jones.sudharsan') { ?>
		  <li>
            <a href="https://sifynet.sify.net/ctr_local.php">
              <i class="bi bi-circle"></i><span>Local Claim Creation</span>
            </a>
          </li>  
		  
		  <li> 
            <a href="https://sifynet.sify.net/ctr_mobile.php">  
              <i class="bi bi-circle"></i><span>Mobile Claim Creation</span>
            </a>
          </li> 
		  
		  <li>
            <a href="https://sifynet.sify.net/ctr_claim_status.php">
              <i class="bi bi-circle"></i><span>Claim Status</span>
            </a>
          </li>
		  <?php } ?>
          <li>
            <a href="https://sifynet.sify.net/claim_app_dashboard.php">
              <i class="bi bi-circle"></i><span>Approve Claim</span>
            </a>
          </li>
        </ul>
      </li>
<?php 
	$oas_access = array("oasupport.asset", "prabu.narayanasamy", "ayyanarappan.rayan");
	if (in_array($_SESSION['si_loginname'], $oas_access)) {
?>	  
	  <li class="nav-item">
        <a class="nav-link collapsed" data-bs-target="#tables-nav1" data-bs-toggle="collapse" href="#">
          <i class="bi bi-tools"></i><span>OA Support</span><i class="bi bi-chevron-down ms-auto"></i>
        </a>
        <ul id="tables-nav1" class="nav-content collapse " data-bs-parent="#sidebar-nav">
          <li>
            <a href="https://sifynet.sify.net/asset_request.php">
              <i class="bi bi-circle"></i><span>Asset Request </span>
            </a>
          </li>
        </ul>
      </li>
<?php } ?>
	  
	  <li class="nav-item">
        <a class="nav-link collapsed" href="https://sifynet.sify.net/appraisal/user_view.php">
          <i class="bi bi-cloud-download-fill"></i><span>PMS Letter</span><i class="bi bi-chevron-down ms-auto"></i>
        </a>
        
      </li>	 
	  
      <li class="nav-item">
        <a class="nav-link collapsed" href="https://sifynet.sify.net/sifynetchgpwd_user.php">
          <i class="bi bi-key-fill"></i><span>Password change</span><i class="bi bi-chevron-down ms-auto"></i>
        </a>
        
      </li>

      <li class="nav-item">
        <a class="nav-link collapsed" href="https://sifynet.sify.net/showholidaylist.php">
          <i class="bi bi-star me-1 text-success"></i><span>Sify Holidays</span><i class="bi bi-chevron-down ms-auto"></i>
        </a>
        
      </li>
	  
      

    </ul>

  </aside><!-- End Sidebar-->