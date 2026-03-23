<?php
// echo "<h1>Temporarily down for Maitenance.</h1>";
// exit;
########################################################################################
# ORGANIZATION : SIFY TECHNOLOGIES LIMITED
# DEVELOPED BY : Ayyanarappan T
# DATE		   : 05 - JUNE - 2023
# DESCRIPTION  : Customer Feasibility Form
# MODULE NAME  : Customer Feasibility
########################################################################################
include_once("common.php");
include("customer_api_file.php");
session_start();
//print_r($_SESSION); exit;
$sessionId  =  $_REQUEST['sessionId'];
$response = Getcustomer_accountno($sessionId);
//print_r($response); exit;
//echo $response['customer_number']; exit;

if($response['customer_number'] !=''){
    $customer_number = $response['customer_number'];
}else{
    echo '<script>location.reload();</script>';
}

$query = "select distinct (upper(FUS_STATE) )FUS_STATE  from fus_city_state_region s 
where FUS_OTHER_COUN is null  and FUS_STATE is not null order by FUS_STATE asc ";
$stateList = DB::ExecuteQuery($query);

//print_r($stateList); exit;

$cust_query = "select a.party_name,a.party_id,a.party_number,b.account_number from apps.hz_parties@fusion2sfa a , apps.HZ_CUST_ACCOUNTS_ALL@fusion2sfa b where b.party_id = a.party_id and b.account_number = '".$customer_number."' ";
$cust_rslt = DB::ExecuteQuery($cust_query);
$customer_name = $cust_rslt[0]['PARTY_NAME'];
//echo $customer_name; exit;

// $feas_result = DB::ExecuteQuery("select cf.FCF_FEASIBILITY_ID,crc.FCRC_CUST_NAME,cf.FCF_PORT_BW,cf.FCF_PORT_BW_TYPE,cf.FCF_CITY,cf.FCF_ADDRESS1,cf.FCF_ADDRESS2,cf.FCF_ADDRESS3 from fus_conn_feasibility cf,fus_conn_req_cust crc where cf.FCRC_ID = crc.FCRC_ID and FCRC_CUST_TYPE = 'CUST_PORTAL' and rownum < 50 order by FCF_FEASIBILITY_ID asc");

$dashboard_count = DB::ExecuteQuery("select 
sum(case when upper(cf.fcf_localloop_type) ='WIRELESS' then 1 else 0 end )TOT_W_CNT,
sum(case when upper(cf.fcf_sifyonnet_fiber) ='FIBER' then 1 else 0 end )TOT_F_CNT,
sum(case when bb.fcf_feasibility_id is null and cf.fcf_localloop_type is not null then 1 else 0 end )INP_W_CNT,
sum(case when fib.fcf_feasibility_id is null and cf.fcf_sifyonnet_fiber is not null then 1 else 0 end )INP_F_CNT,
sum(case when bb.fcf_feasibility_id is not null then 1 else 0 end )COM_W_CNT,
sum(case when fib.fcf_feasibility_id is not null then 1 else 0 end )COM_F_CNT
from apps.hz_parties@fusion2sfa a , apps.HZ_CUST_ACCOUNTS_ALL@fusion2sfa b,  
fus_conn_req_cust crc,fus_conn_feasibility cf
left join fus_conn_fto_bb bb on bb.fcf_feasibility_id = cf.fcf_feasibility_id
left join fus_conn_fto_fiber fib on fib.fcf_feasibility_id = cf.fcf_feasibility_id
where a.party_id = b.party_id and a.party_number = crc.fcrc_cust_id and cf.FCRC_ID = crc.FCRC_ID /*and fcf_status = 'Y'*/
and (cf.FEAS_CUST_TYPE = 'CUST_PORTAL' or cf.FCF_CUST_TYPE = 'CUST_PORTAL') and b.account_number = '".$customer_number."' ");

//print_r($dashboard_count); exit;

if(isset($_SESSION['count_status']) && $_SESSION['status'] && (isset($_SESSION['view_page_active']) && $_SESSION['view_page_active'] == 'yes')){
    $session_cnt_status = $_SESSION['count_status'];
    $session_status = $_SESSION['status'];
}else{
    $session_cnt_status = '';
    $session_status = '';
}


include("includes/header.php");
?>
<input type="hidden" id="sessionId" name ="sessionId" value="<?php echo $sessionId; ?>" />
<!-- <div style="margin-top:50px;"></div> -->
<div class="container">
    <div id="loading">
    <img id="loading-image" src="logo/loader.gif" alt="Loading..." width="150" style="margin-left: 340px;margin-top: 140px;"/>
    </div>
    <div class="row">

    <div class="navbar navbar-expand-lg navbar-dark form-header" style="margin-top: 10px;margin-bottom: -5px;width: 1113px;margin-left: 14px;"><b>Feasibility Dashboard</b></div>

    <div class="main-dashboard row">
        
        <div class="dashboard-total">
            <div class="dashboard-total-sub-tot">
                <div class="tot-wf">
                Total 
                <!-- <span class="tot-num">30</span> -->
                </div>
            </div>
            <div class="dashboard-total-sub-w">
                <a class="remove-underline-a-tag" href="javascript:void(0);" onclick="feas_list_fun('<?= $customer_number; ?>','TOT_W','W');">
                    <p class="tot-w"><?= $dashboard_count[0]['TOT_W_CNT'] ? $dashboard_count[0]['TOT_W_CNT'] : 0; ?></p><p class="tot-text-wireless">Wireless</p>
                </a>
            </div>
            <div class="dashboard-total-sub-f">
                <a class="remove-underline-a-tag" href="javascript:void(0);" onclick="feas_list_fun('<?= $customer_number; ?>','TOT_F','F');">
                    <p class="tot-f"><?= $dashboard_count[0]['TOT_F_CNT'] ? $dashboard_count[0]['TOT_F_CNT'] : 0; ?></p><p class="tot-text-fiber">Fiber</p>
                </a>
            </div>
        </div>

        <div class="dashboard-inprogress">
            <div class="dashboard-inp-sub-tot">
                <div class="inp-wf">
                    Inprogress  
                    <!-- <span class="inp-num">20</span> -->
                </div>
            </div>
                <div class="dashboard-inp-sub-w">
                    <a class="remove-underline-a-tag" href="javascript:void(0);" onclick="feas_list_fun('<?= $customer_number; ?>','INP_W','W');">
                        <p class="inp-w"><?= $dashboard_count[0]['INP_W_CNT'] ? $dashboard_count[0]['INP_W_CNT'] : 0; ?></p><p class="inp-text-wireless">Wireless</p>
                    </a>
                </div>
            
                <div class="dashboard-inp-sub-f">
                    <a class="remove-underline-a-tag" href="javascript:void(0);" onclick="feas_list_fun('<?= $customer_number; ?>','INP_F','F');">
                        <p class="inp-f"><?= $dashboard_count[0]['INP_F_CNT'] ? $dashboard_count[0]['INP_F_CNT'] : 0; ?></p><p class="inp-text-fiber">Fiber</p>
                    </a>     
                </div>
              

        </div>

        <div class="dashboard-completed">

        <div class="dashboard-com-sub-tot">
            <div class="com-wf">
                   Completed  
                   <!-- <span class="com-num">10</span> -->
                </div>
            </div>
                <div class="dashboard-com-sub-w">
                    <a class="remove-underline-a-tag" href="javascript:void(0);" onclick="feas_list_fun('<?= $customer_number; ?>','COM_W','W');">
                        <p class="com-w"><?= $dashboard_count[0]['COM_W_CNT'] ? $dashboard_count[0]['COM_W_CNT'] : 0; ?></p><p class="com-text-wireless">Wireless</p>
                    </a>                    
                </div>

            
                <div class="dashboard-com-sub-f">
                <a class="remove-underline-a-tag" href="javascript:void(0);" onclick="feas_list_fun('<?= $customer_number; ?>','COM_F','F');">
                    <p class="com-f"><?= $dashboard_count[0]['COM_F_CNT'] ? $dashboard_count[0]['COM_F_CNT'] : 0; ?></p><p class="com-text-fiber">Fiber</p>
                    </a>
                </div>
           

        </div>
    </div>

    <div class="navbar navbar-expand-lg navbar-dark form-header" style="margin-top: 10px;margin-bottom: -5px;width: 1113px;margin-left: 14px;"><b>Feasibility List</b> 
        <a href="customer_feas_bulkupload_form.php?sessionId=<?= $sessionId; ?>" class="btn btn-primary add-button" style="margin-left: 670px;"><b>Bulk Upload</b></a>
        <a href="customer_feas_form.php?sessionId=<?= $sessionId; ?>" class="btn btn-primary add-button" style="margin-left: 10px;"><b>Create Feasibility</b></a>
    </div>

        <div class="col-md-12">
            <div class="card mt-3 mx-auto p-4 bg-light">
                <div class="card-body bg-light">
                    
                    <table id="example"  class="display nowrap" style="width:100%;">

                        <thead style="background: #606a74; color: white;">
                            <tr>
                                <th width='50px' style='font-weight:bold;'>Feasibility ID</th>
                                <th width='20px' style='font-weight:bold;'>BandWidth</th>
                                <th width='20px' style='font-weight:bold;'>Provision Type</th>
                                <th width='60px' style='font-weight:bold;'>City</th>
                                <th width='200px' style='font-weight:bold;'>Address</th>
                                <th width='50px' style='font-weight:bold;'>Mast Height</th>
                                <th width='200px' style='font-weight:bold;'>Mast Type</th>
                                <th width='200px' style='font-weight:bold;'>Mast Model</th>
                                <th width='200px' style='font-weight:bold;'>Buiding Height</th>
                                <th width='200px' style='font-weight:bold;'>Lastmile</th>
                                <th width='200px' style='font-weight:bold;'>Status</th>
                                <th width='200px' style='font-weight:bold;'>Create Date</th>
                                <th width='200px' style='font-weight:bold;'>Closed Date</th>
                                <th width='50px' style='font-weight:bold;'>Action</th>
                            </tr>
                        </thead>

                        <tbody>
                        </tbody>
                    </table>                

                </div>
            </div>
            <!-- /.8 -->

        </div>
        <!-- /.row-->

    </div>
</div>

<?php include("includes/footer.php"); ?>    

<script>
    $(document).ready(function(){
        var width = $(window).width();
        $(".dataTables_wrapper").css('width',(width-66));
    });


    feas_list_fun('<?= $customer_number; ?>','<?= $session_cnt_status; ?>','<?= $session_status; ?>');
    function feas_list_fun(customer_number,count_status,status) {
        

        $('#loading').show();
        $.ajax({

            url: "customer_feas_action.php",
            type: 'post',
            data: 'vAction=datalisting&customer_number='+customer_number+'&count_status='+count_status+'&sessionId=<?= $sessionId; ?>&status='+status,
            dataType    : 'json',
            success: function (data) 
            {

                $('#example').dataTable().fnDestroy();
                $("tbody").html(data.htmldata);

                $('#example').DataTable({
                    scrollX: true,
                    dom: 'lBfrtip',
                    order: [[11, 'desc']],
                    buttons: [
                        {
                            extend: 'csv',
                            title: 'Customer-feas-report',
                            exportOptions: {
                            columns: [ 0,3,2, 1,8,4, 5,6,7,9,10,11 ]
                            }
                        },
                        'colvis'
                    ]
                });
                $(".buttons-csv").text("Download CSV");
                $('#loading').hide();
            }

        });
    }  
    


</script>

</body>
</html>



