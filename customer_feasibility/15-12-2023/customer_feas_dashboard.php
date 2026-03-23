<?php

########################################################################################
# ORGANIZATION : SIFY TECHNOLOGIES LIMITED
# DEVELOPED BY : Ayyanarappan T
# DATE		   : 05 - JUNE - 2023
# DESCRIPTION  : Customer Feasibility Form
# MODULE NAME  : Customer Feasibility
########################################################################################
include_once("common.php");
include("customer_api_file.php");
$sessionId  =  $_REQUEST['sessionId'];
$response = Getcustomer_accountno($sessionId);
$customer_number = $response['customer_number'];
$query = "select distinct (upper(FUS_STATE) )FUS_STATE  from /*ccoss.oracle_tap_city_v*/ fus_city_state_region s order by FUS_STATE asc";
$stateList = DB::ExecuteQuery($query);


$cust_query = "select a.party_name,a.party_id,a.party_number,b.account_number from apps.hz_parties@fusion2sfa a , apps.HZ_CUST_ACCOUNTS_ALL@fusion2sfa b where b.party_id = a.party_id and b.account_number = '".$customer_number."' ";
$cust_rslt = DB::ExecuteQuery($cust_query);
$customer_name = $cust_rslt[0]['PARTY_NAME'];
//echo $customer_name; exit;

// $feas_result = DB::ExecuteQuery("select cf.FCF_FEASIBILITY_ID,crc.FCRC_CUST_NAME,cf.FCF_PORT_BW,cf.FCF_PORT_BW_TYPE,cf.FCF_CITY,cf.FCF_ADDRESS1,cf.FCF_ADDRESS2,cf.FCF_ADDRESS3 from fus_conn_feasibility cf,fus_conn_req_cust crc where cf.FCRC_ID = crc.FCRC_ID and FCRC_CUST_TYPE = 'CUST_PORTAL' and rownum < 50 order by FCF_FEASIBILITY_ID asc");

// $feas_result = DB::ExecuteQuery(" select count(cf.fcf_feasibility_id) as TOT_WF, '' as TOT_W, '' as TOT_F
// from apps.hz_parties@fusion2sfa a , apps.HZ_CUST_ACCOUNTS_ALL@fusion2sfa b,  
// fus_conn_req_cust crc,fus_conn_feasibility cf
// left join fus_conn_fto_bb bb on bb.fcf_feasibility_id = cf.fcf_feasibility_id
// left join fus_conn_fto_fiber fib on fib.fcf_feasibility_id = cf.fcf_feasibility_id
// where a.party_id = b.party_id and a.party_number = crc.fcrc_cust_id and cf.FCRC_ID = crc.FCRC_ID /*and fcf_status = 'Y'*/
// and FCRC_CUST_TYPE = 'CUST_PORTAL' and /*b.account_number = '".$customer_number."' */
// b.account_number = '60713'
// and rownum < 50 order by cf.FCF_FEASIBILITY_ID asc

// union

// select '' as TOT_WF, count(cf.fcf_feasibility_id) as TOT_W, '' as TOT_F
// from apps.hz_parties@fusion2sfa a , apps.HZ_CUST_ACCOUNTS_ALL@fusion2sfa b,  
// fus_conn_req_cust crc,fus_conn_feasibility cf
// join fus_conn_fto_bb bb on bb.fcf_feasibility_id = cf.fcf_feasibility_id
// left join fus_conn_fto_fiber fib on fib.fcf_feasibility_id = cf.fcf_feasibility_id
// where a.party_id = b.party_id and a.party_number = crc.fcrc_cust_id and cf.FCRC_ID = crc.FCRC_ID /*and fcf_status = 'Y'*/
// and FCRC_CUST_TYPE = 'CUST_PORTAL' and /*b.account_number = '".$customer_number."' */
// b.account_number = '60713'
// and rownum < 50 order by cf.FCF_FEASIBILITY_ID asc

// ");

//print_r($feas_result); exit;

include("includes/header.php");
?>

<!-- <div style="margin-top:50px;"></div> -->
<div class="container">
    <div id="loading">
    <img id="loading-image" src="logo/loader.gif" alt="Loading..." width="150" style="margin-left: 340px;margin-top: 140px;"/>
    </div>
    <div class="row">
    <div class="navbar navbar-expand-lg navbar-dark form-header" style="margin-top: 10px;margin-bottom: -5px;width: 1113px;margin-left: 14px;"><b>Feasibilityz Dashboard</b></div>

    <div class="main-dashboard row">
        
        <div class="dashboard-total">
            <div class="dashboard-total-sub-tot">
                <div class="tot-wf">
                Total 
                <!-- <span class="tot-num">30</span> -->
                </div>
            </div>
            <div class="dashboard-total-sub-w">
                <p class="tot-w">20</p><p class="tot-text-wireless">Wireless</p>
            </div>
            <div class="dashboard-total-sub-f">
                <p class="tot-f">10</p><p class="tot-text-fiber">Fiber</p>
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
                    <a class="remove-underline-a-tag" href="customer_feas_list.php?sessionId=<?= $sessionId; ?>&type=INP_W" >
                        <p class="inp-w">12</p><p class="inp-text-wireless">Wireless</p>
                    </a>
                </div>
            
                <div class="dashboard-inp-sub-f">
                    <a class="remove-underline-a-tag" href="customer_feas_list.php?sessionId=<?= $sessionId; ?>&type=INP_F" >
                        <p class="inp-f">6</p><p class="inp-text-fiber">Fiber</p>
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
                    <a class="remove-underline-a-tag" href="customer_feas_list.php?sessionId=<?= $sessionId; ?>&type=COM_W" >
                        <p class="com-w">8</p><p class="com-text-wireless">Wireless</p>
                    </a>                    
                </div>

            
                <div class="dashboard-com-sub-f">
                <a class="remove-underline-a-tag" href="customer_feas_list.php?sessionId=<?= $sessionId; ?>&type=COM_F" >
                    <p class="com-f">4</p><p class="com-text-fiber">Fiber</p>
                    </a>
                </div>
           

        </div>
    </div>
</div>

<?php include("includes/footer.php"); ?>    

<script>
    $(document).ready(function(){

        var width = $(window).width();
        $(".dataTables_wrapper").css('width',(width-66));

        // $('.display').DataTable({
        //     scrollX: true,
        //     order: [[0, 'asc']]
        // });
  

        $('.display').DataTable({
            scrollX: true,
            dom: 'lBfrtip',
            order: [[0, 'asc']],
            buttons: [
                {
                    extend: 'csv',
                    title: 'Customer-feas-report',
                    exportOptions: {
                    columns: [ 0, 1, 2,3,4, 5,6,7,8,9,10,11 ]
                    }
                },
                'colvis'
            ]
        });
        $(".buttons-csv").text("Download CSV");


    });


    //firsttable();
    function feas_list_fun() {
    
        var table = $(".display tbody");
        $.ajax({

            url: "customer_feas_action.php",
            type: 'post',
            data: 'vAction=datalisting',
            dataType    : 'json',
            success: function (data) 
            {

                table.empty();
                $('.display').dataTable().fnClearTable();
                $('.display').dataTable().fnDestroy();
                
                table.append(data.htmldata);

                $('.display').DataTable({
                    scrollX: true,
                    dom: 'lBfrtip',
                    order: [[0, 'asc']],
                    buttons: [
                        {
                            extend: 'csv',
                            title: 'Customer-feas-report',
                            exportOptions: {
                            columns: [ 0, 1, 2,3,4, 5,6,7,8,9,10,11 ]
                            }
                        },
                        'colvis'
                    ]
                });
                $(".buttons-csv").text("Download CSV");
            },
            error: function (xhr, ajaxOptions, thrownError) {
                table.empty();
            }

        });
    }  
    


</script>

</body>
</html>



