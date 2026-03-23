<?php 
session_start();
include("db_connection.php");
include("header_dashboard.php");
$userid		= $_SESSION['si_userid'];
 //$userid		= '3855';
?>

<style>
.tableheader {
	background-color: #E1E1E1;
	color: #333333;
	font-family: Tahoma,Arial,Verdana,"Times New Roman";
	font-size: 11px;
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
.titletag
{
	font-size: 180%;
}
</style>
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
      <div class="row">
<div style="margin:20px 0 20px 0">
	<table align="right" width="100%" cellpading="3" cellspacing="3">

		
		<tr>
			<td colspan="2" align="center" class="headertext" height="40" valign="middle">&nbsp;</TD></td>
		</tr>
			
					<?php
						//CONTRACT claim - Travel											
						$sqlpending = "SELECT count(1) FROM satmis.ctr_travel_approval WHERE approver_id = '".$userid."' and status = '' ";
						$respending = mysql_query($sqlpending);
						$rowpending = mysql_fetch_row($respending);
						$contravelp = $rowpending[0];
						if($contravelp > 0)
							$contravelp = '<a href="ctr_approve.php?type=t&stat=p">'.$contravelp.'</a>';
												
						$sqlapprvd = "SELECT count(1) FROM satmis.ctr_travel_approval WHERE approver_id = '".$userid."' and status = '1' ";
						$resapprvd = mysql_query($sqlapprvd);
						$rowapprvd = mysql_fetch_row($resapprvd);
						$contravela = $rowapprvd[0];
						if($contravela > 0)
							$contravela = '<a href="ctr_approve.php?type=t&stat=a">'.$contravela.'</a>';
						
						$sqlrejectd = "SELECT count(1) FROM satmis.ctr_travel_approval WHERE approver_id = '".$userid."' and status = '2' ";
						$resrejectd = mysql_query($sqlrejectd);
						$rowrejectd = mysql_fetch_row($resrejectd);
						$contravelr = $rowrejectd[0];
						if($contravelr > 0)
							$contravelr = '<a href="ctr_approve.php?type=t&stat=r">'.$contravelr.'</a>';
						
						//CONTRACT claim - Local
						$sqlpendingl = "SELECT count(1) FROM satmis.ctr_local_approval WHERE approver_id = '".$userid."' and status = '' ";
						$respendingl = mysql_query($sqlpendingl);
						$rowpendingl = mysql_fetch_row($respendingl);
						$conlocalp = $rowpendingl[0];
						if($conlocalp > 0)
							$conlocalp = '<a href="ctr_approve.php?type=l&stat=p">'.$conlocalp.'</a>';
							
						$sqlapprvdl = "SELECT count(1) FROM satmis.ctr_local_approval WHERE approver_id = '".$userid."' and status = '1' ";
						$resapprvdl = mysql_query($sqlapprvdl);
						$rowapprvdl = mysql_fetch_row($resapprvdl);
						$conlocala = $rowapprvdl[0];
						if($conlocala > 0)
							$conlocala = '<a href="ctr_approve.php?type=l&stat=a">'.$conlocala.'</a>';
						
						$sqlrejectdl = "SELECT count(1) FROM satmis.ctr_local_approval WHERE approver_id = '".$userid."' and status = '2' ";
						$resrejectdl = mysql_query($sqlrejectdl);
						$rowrejectdl = mysql_fetch_row($resrejectdl);
						$conlocalr = $rowrejectdl[0];
						if($conlocalr > 0)
							$conlocalr = '<a href="ctr_approve.php?type=l&stat=r">'.$conlocalr.'</a>';
						
						//CONTRACT claim - Mobile
						$sqlpendingm = "SELECT count(1) FROM satmis.ctr_mobile_approval WHERE approver_id = '".$userid."' and status = '' ";
						$respendingm = mysql_query($sqlpendingm);
						$rowpendingm = mysql_fetch_row($respendingm);
						$conmobilep = $rowpendingm[0];
						if($conmobilep > 0)
							$conmobilep = '<a href="ctr_approve.php?type=m&stat=p">'.$conmobilep.'</a>';
							
						$sqlapprvdm = "SELECT count(1) FROM satmis.ctr_mobile_approval WHERE approver_id = '".$userid."' and status = '1' ";
						$resapprvdm = mysql_query($sqlapprvdm);
						$rowapprvdm = mysql_fetch_row($resapprvdm);
						$conmobilea = $rowapprvdm[0];
						if($conmobilea > 0)
							$conmobilea = '<a href="ctr_approve.php?type=m&stat=a">'.$conmobilea.'</a>';
						
						$sqlrejectdm = "SELECT count(1) FROM satmis.ctr_mobile_approval WHERE approver_id = '".$userid."' and status = '2' ";
						$resrejectdm = mysql_query($sqlrejectdm);
						$rowrejectdm = mysql_fetch_row($resrejectdm);
						$conmobiler = $rowrejectdm[0];
						if($conmobiler > 0)
							$conmobiler = '<a href="ctr_approve.php?type=m&stat=r">'.$conmobiler.'</a>';
						
					?>						

	</table>	

</div>




<div class="container">
    <div class="row">
    <div class="col-md-4">
      <div class="card-counter primary">
        <i class="fa fa-code-fork"></i>
        <span class="count-numbers"><?php echo $conlocalp; ?></span>
        <span class="count-name">Local Conveyance - Pending</span>
      </div>
    </div>

    <div class="col-md-4">
      <div class="card-counter success">
        <i class="fa fa-database"></i>
        <span class="count-numbers"><?php echo $conlocala; ?></span>
        <span class="count-name">Local Conveyance - Approved</span>
      </div>
    </div>
	
	
    <div class="col-md-4">
      <div class="card-counter danger">
        <i class="fa fa-ticket"></i>
        <span class="count-numbers"><?php echo $conlocalr; ?></span>
        <span class="count-name">Local Conveyance - Rejected</span>
      </div>
    </div>

  </div>
</div>

<div class="container">
    <div class="row">
    <div class="col-md-4">
      <div class="card-counter primary">
        <i class="fa fa-code-fork"></i>
        <span class="count-numbers"><?php echo $contravelp; ?></span>
        <span class="count-name">Travel - Pending</span>
      </div>
    </div>

    <div class="col-md-4">
      <div class="card-counter success">
        <i class="fa fa-database"></i>
        <span class="count-numbers"><?php echo $contravela; ?></span>
        <span class="count-name">Travel - Approved</span>
      </div>
    </div>
	
	
    <div class="col-md-4">
      <div class="card-counter danger">
        <i class="fa fa-ticket"></i>
        <span class="count-numbers"><?php echo $contravelr; ?></span>
        <span class="count-name">Travel - Rejected</span>
      </div>
    </div>

  </div>
</div>

<div class="container">
    <div class="row">
    <div class="col-md-4">
      <div class="card-counter primary">
        <i class="fa fa-code-fork"></i>
        <span class="count-numbers"><?php echo $conmobilep; ?></span>
        <span class="count-name">Mobile - Pending</span>
      </div>
    </div>

    <div class="col-md-4">
      <div class="card-counter success">
        <i class="fa fa-database"></i>
        <span class="count-numbers"><?php echo $conmobilea; ?></span>
        <span class="count-name">Mobile - Approved</span>
      </div>
    </div>
	
	
    <div class="col-md-4">
      <div class="card-counter danger">
        <i class="fa fa-ticket"></i>
        <span class="count-numbers"><?php echo $conmobiler; ?></span>
        <span class="count-name">Mobile - Rejected</span>
      </div>
    </div>

  </div>
</div>

	  </div>
    </section>	  
</main>

<?php include_once('footer.php'); ?>

<style>
a{
	// color : #ffffff ! important;
}
.card-counter{
    box-shadow: 2px 2px 10px #DADADA;
    margin: 5px;
    padding: 20px 10px;
   // background-color: #fff;
    height: 100px;
    border-radius: 5px;
    transition: .3s linear all;
  }

  .card-counter:hover{
    box-shadow: 4px 4px 20px #DADADA;
    transition: .3s linear all;
  }

  .card-counter.primary{
    background-color: #007bff;
    // color: #FFF;
  }

  .card-counter.danger{
    background-color: #ef5350;
    // color: #FFF;
  }  

  .card-counter.success{
    background-color: #66bb6a;
    // color: #FFF;
  }  

  .card-counter.info{
    background-color: #26c6da;
    //color: #FFF;
  }  

  .card-counter i{
    font-size: 5em;
    opacity: 0.2;
  }

  .card-counter .count-numbers{
   // position: absolute;
    right: 35px;
    top: 20px;
    font-size: 32px;
    display: block;
	color: #FFF;
  }

  .card-counter .count-name{
   // position: absolute;
    right: 35px;
    top: 65px;
    font-style: italic;
    text-transform: capitalize;
    //opacity: 0.5;
    display: block;
    font-size: 18px;
	color: #FFF;
  }
</style>