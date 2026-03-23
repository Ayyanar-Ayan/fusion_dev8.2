<?php
session_start();
include("db_connection.php");
include("header_dashboard_test.php");
//$id		= $_SESSION['si_userid'];
$id		= 'C19095';
include_once('topbar_test.php'); 
include_once('sidebar_test.php'); 

 $query = "select distinct  sa.subasset,manufacturer,
    ma.bb_eqmtname,asset_request_id,asset_request_raised_for,asset_request_category,asset_request_serialno,asset_request_uid, asset_request_status from info_assetmgmt.info_assetmgmt_asset_request r 
left join satmis.stockdetails a on a.serialno =  r.asset_request_serialno
    left join satmis.master_asset ma on ma.bb_eqmtid = a.masset
    left join satmis.stockmaster sa on sa.sid = a.sasset
	WHERE asset_request_raised_for_id='$id' AND ( asset_request_status='Approved' OR asset_request_status='to be return' )";
$res =  mysql_query($query); 
$total =  mysql_num_rows($res); 
$i = 0;

?>

<main id="main" class="main">

	<!-- <table class="table table-striped">
	  <thead>
	  	<tr>
		  <th scope="col" colspan="4">Manage Assets</th>		</tr>
		<tr>
		  <th scope="col">S.No.</th>
		  <th scope="col">Asset Type</th>
		  <th scope="col">Make</th>
		  <th scope="col">Model</th>
		  <th scope="col">Asset Serial No</th>
		</tr>
	  </thead>
	  <tbody>
	  <?php if($total == 0) { ?>
	  <tr>
		  <td colspan="7">No assets mapped for you.</th>
	  </tr>
	  <?php } ?>
	  <?php while($rows = mysql_fetch_array($res) ) { $i++;
	  ?>
		<tr>
		  <td><?php echo $i; ?> </th>
		  <td><?php echo $rows['asset_request_category']; ?> 
		  <input type = "hidden" value = "<?php echo $rows['asset_request_category']; ?>" name = "asst_type[<?php echo $rows['asset_request_serialno']; ?>]">
		  </td>
		  <td><?php echo $rows['manufacturer']; ?> 
		  <input type = "hidden" value = "<?php echo $rows['manufacturer']; ?>" name = "asst_make[<?php echo $rows['asset_request_serialno']; ?>]"></td>
		  <td><?php echo $rows['subasset']; ?> 
		  <input type = "hidden" value = "<?php echo $rows['subasset']; ?>" name = "asst_model[<?php echo $rows['asset_request_serialno']; ?>]">
		  </td>
		  <td><?php echo $rows['asset_request_serialno']; ?> 
		  <input type = "hidden" value = "<?php echo $rows['asset_request_serialno']; ?>" name = "serial_no[]">
		  </td>
		</tr>
	  <?php } ?>

	  <tr>
	  <td colspan = "7" > 
		<textarea style = "display:none;width: 60%;" class="form-control" id="txtRem"  name="txtRem" cols="50" rows="4"></textarea>
	  </td>
	  </tr>
	  <tr>
	  <td colspan = "7" > 
	  <input type = "hidden" value = "<?php echo $id; ?>" name = "emp_no">
	  <input type = "hidden" value = "<?php echo $email; ?>" name = "email">
	  <center> <button type="button" class="btn btn-primary submit"> Manage Assets </button> </center> </td>
	  </tr>
	</tbody>
	</table> -->
  
</main>

<!-- ======= Footer ======= 
  <footer id="footer" class="footer">
    <div class="copyright">
      &copy; Copyright <strong><span>SifyNet</span></strong>. All Rights Reserved
    </div>
   
  </footer> End Footer -->

  <a href="#" class="back-to-top d-flex align-items-center justify-content-center"><i class="bi bi-arrow-up-short"></i></a>

  <!-- Vendor JS Files -->
  <script src="assets/vendor/apexcharts/apexcharts.min.js"></script>
  <script src="assets/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
  <script src="assets/vendor/chart.js/chart.min.js"></script>
  <script src="assets/vendor/echarts/echarts.min.js"></script>
  <script src="assets/vendor/quill/quill.min.js"></script>
  <script src="assets/vendor/simple-datatables/simple-datatables.js"></script>
  <script src="assets/vendor/tinymce/tinymce.min.js"></script>
  <script src="assets/vendor/php-email-form/validate.js"></script>

  <!-- Template Main JS File -->
  <script src="assets/js/main.js"></script>

</body>

</html>  

