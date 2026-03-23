<?php
########################################################################################
# ORGANIZATION : SIFY TECHNOLOGIES LIMITED
# DEVELOPED BY : Ayyanarappan T
# DATE		   : 27 - 07 - 2024
# DESCRIPTION  : Appraisal List
########################################################################################
// //////////////////// DB Connection Start ///////////////////

//die();
session_start();
include_once("../oracle_db_cron.class.php");
define("DATAPATH", "/data/apps/tmp/finance/data/");

$connection = @mysql_connect("1.6.60.199", "app_admin2","5b!Appy5q1");
//$connection = @mysql_connect("124.7.152.86", "satyam","satyam");
$mysql_db	= @mysql_select_db("satmis",$connection) or die ("MYSQL Database cannot be Opened");

////////////////// DB Connection End ///////////////////////

$sql_app = "SELECT * FROM emp_sifyappraisal where  app_pdf_status = 0 and app_status = 0";
$cal_res = mysql_query($sql_app);
$datacount = mysql_num_rows($cal_res);


include("common/header.php");

$_SESSION['empid'] = $_REQUEST['emp_id'];
if(in_array($_REQUEST['emp_id'],array(17574,2877,11531))){

?>

<!-- <div style="margin-top:50px;"></div> -->
<div class="container">
    <div id="loading">
    <img id="loading-image" src="logo/loader.gif" alt="Loading..." width="150" style="margin-left: 340px;margin-top: 140px;"/>
    </div>
    <div class="row">

        <div class="navbar navbar-expand-lg navbar-dark form-header" style="margin-top: 10px;margin-bottom: -5px;width: 1113px;margin-left: 14px;"><b>Appraisal List</b> 
            <a href="appraisal_form.php" class="btn btn-primary add-button" style="margin-left: 670px;"><b>Upload Appraisal</b></a>
            <a href="appraisal_trigger.php" class="btn btn-primary add-button" style="margin-left: 10px;"><b>Trigger From</b></a>
        </div>

        <div class="col-md-12">
            <div class="card mt-3 mx-auto p-4 bg-light">
                <div class="card-body bg-light">
                    
                    <table id="example"  class="display nowrap" style="    width: 81%;margin-left: 0px;">

                        <thead style="background: #606a74; color: white;">
                            <tr>
                                <th width='50px' style='font-weight:bold;'>Emp Number </th>
                                <th width='20px' style='font-weight:bold;'>Emp Name</th>
                                <th width='20px' style='font-weight:bold;'>Emp Email</th>
                                <th width='20px' style='font-weight:bold;'>Temp NO</th>
                                <th width='50px' style='font-weight:bold;'>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                        <?php if($datacount>0){ 
                                while($row = mysql_fetch_array($cal_res) ){

                                    if(in_array($row['app_template_no'],array(10,11,12,13,14,15,16,17,18,19,20,21,22,23,24,25))){
                                        $filename = 'https://apps.sify.net/self-service/sify_appraisal/uploadpdf/PBI_2023_2024_'.$row['app_empno'].'.pdf';
                                    }else{
                                        $filename = 'https://apps.sify.net/self-service/sify_appraisal/uploadpdf/Performance_Review_2023_2024_'.$row['app_empno'].'.pdf';
                                    } ?>
                                    <tr style="font-size: 14px;">             
                                        <td width="50px"><?= $row['app_empno']; ?></td>
                                        <td width="20px"><?= $row['app_tit'].'.'.$row['app_name']; ?></td>
                                        <td width="60px"><?= $row['app_emailid']; ?></td>
                                        <td width="60px"><?= $row['app_template_no']; ?></td>
                                        <td width="50px"><a href="<?= $filename; ?>" class="btn btn-primary add-button" style="margin-right: 5px;" target="_blank"><i class="fa fa-eye" aria-hidden="true"></i></a></td>
                                    </tr>

                       <?php } } ?>


                        </tbody>
                    </table>                

                </div>
            </div>
            <!-- /.8 -->

        </div>
        <!-- /.row-->

    </div>
</div>

<?php } else { ?>

    <p style="text-align: center;
    margin-top: 240px;
    border: 1px solid gray;
    width: 500px;
    margin-left: 377px;
    background: #974141;
    color: white;
    font-size: 20px;">Page Not Found!</p>

<?php } include("common/footer.php"); ?>    

<script>
    $(document).ready(function(){
        $('.display').DataTable();
        var width = $(window).width();
        $(".dataTables_wrapper").css('width',(width-66));
    });

</script>

</body>
</html>



