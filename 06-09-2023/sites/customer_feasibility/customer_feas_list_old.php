<?php

########################################################################################
# ORGANIZATION : SIFY TECHNOLOGIES LIMITED
# DEVELOPED BY : Ayyanarappan T
# DATE		   : 05 - JUNE - 2023
# DESCRIPTION  : Customer Feasibility Form
# MODULE NAME  : Customer Feasibility
########################################################################################
include_once("../common.php");
include("customer_api_file.php");
$sessionId  =  $_REQUEST['sessionId'];
$customer_number = Getcustomer_accountno($sessionId);

////////////////////////////  Call Customer API ///////////////////
	
   /* $sessionId  =  $_REQUEST['sessionId'];
    $url = "https://sifyaakaash.net/validateSession";
    // $url = "http://119.226.225.201:1214/validateSession";
    $data = array("sessionId" => $sessionId);
    $postdata = json_encode($data);
    //print_r($postdata); exit;

    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, $url); 
    curl_setopt($ch, CURLOPT_POST, 1);
    curl_setopt($ch, CURLOPT_FOLLOWLOCATION  ,1); 
    curl_setopt($ch, CURLOPT_HEADER,0);  // DO NOT RETURN HTTP HEADERS 
    curl_setopt($ch, CURLOPT_RETURNTRANSFER  ,1);
    curl_setopt($ch, CURLOPT_TIMEOUT, 0);
    //curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, FALSE);
    curl_setopt($ch, CURLOPT_POSTFIELDS, $postdata);
    $result = curl_exec($ch);
    $response = json_decode($result);
    $err=curl_error($ch);
    //print_r($response);
    //print_r($err); 
    curl_close($ch);
    
    if($response->status == 'failure'){
        header("Location: https://sifyaakaash.net/");
        exit;
    }else{
        $_SESSION['customer_number'] = $response->items[3]['account_number'];

    }*/
//exit;
///////////////////////////////////////////////////////////////////
//$_SESSION['customer_number'] = '60713';

$query = "select distinct (upper(FUS_STATE) )FUS_STATE  from /*ccoss.oracle_tap_city_v*/ fus_city_state_region s order by FUS_STATE asc";
$stateList = DB::ExecuteQuery($query);


$cust_query = "select a.party_name,a.party_id,a.party_number,b.account_number from apps.hz_parties@fusion2sfa a , apps.HZ_CUST_ACCOUNTS_ALL@fusion2sfa b where b.party_id = a.party_id and b.account_number = '".$customer_number."' ";
$cust_rslt = DB::ExecuteQuery($cust_query);
$customer_name = $cust_rslt[0]['PARTY_NAME'];
//echo $customer_name; exit;

// $feas_result = DB::ExecuteQuery("select cf.FCF_FEASIBILITY_ID,crc.FCRC_CUST_NAME,cf.FCF_PORT_BW,cf.FCF_PORT_BW_TYPE,cf.FCF_CITY,cf.FCF_ADDRESS1,cf.FCF_ADDRESS2,cf.FCF_ADDRESS3 from fus_conn_feasibility cf,fus_conn_req_cust crc where cf.FCRC_ID = crc.FCRC_ID and FCRC_CUST_TYPE = 'CUST_PORTAL' and rownum < 50 order by FCF_FEASIBILITY_ID asc");

$feas_result = DB::ExecuteQuery("select cf.FCF_FEASIBILITY_ID,fcf_status,
crc.FCRC_CUST_NAME,cf.FCF_PORT_BW,cf.FCF_PORT_BW_TYPE, cf.FCF_CITY,cf.FCF_ADDRESS1,cf.FCF_ADDRESS2,
cf.FCF_ADDRESS3,bb.fcfb_mast_height,bb.fcfb_mast_type,bb.fcfb_mast_model,bb.fcfb_building_height,
case when upper(bb.fcfb_wireless_option) in 
  ('FEASIBLE WITH NEW AP','FEASIBLE WITH EXISTING AP','FEASIBLE WITH EXISTING SETUP','ETHERNET DROP SIFY BSTN') then 'Feasible'
  when upper(bb.fcfb_wireless_option) in ('SECTORS TO ADD / OPTIMIZE','BACKHAUL TO UPGRADE','HIGH BANDWIDTH','LONG DISTANCE') then
    'Technically Feasible'
    when upper(bb.fcfb_wireless_option) = 'NETWORK NOT PRESENT' then 'Site currently not under ONNET coverage'
      when upper(bb.fcfb_wireless_option) = 'LOS - TERRAIN OBSTRUCTION' then 'Site having building / terrain block'
        when upper(bb.fcfb_wireless_option) in ('LOS - BUILDING / TREE OBSTRUCTION','REJECTION') then 'Given details not clear'
        else 'Assigned'
        end as wsg_status,
        case when upper(fib.fcff_fibre_selection) in ('FEASIBLE','ETHERNET DROP SIFY BSTN') then 'Feasible'
          when upper(fib.fcff_fibre_selection) = 'Issue' then 'Sify currently not under ONNET coverage' else 'Assigned' 
            end fib_staus,case when upper(cf.fcf_localloop_type) = 'WIRELESS' and upper(cf.fcf_sifyonnet_fiber) is null then 'Wireless'
            when upper(cf.fcf_sifyonnet_fiber) = 'FIBER' and upper(cf.fcf_localloop_type) is null then 'Fiber'
              when upper(cf.fcf_sifyonnet_fiber) = 'FIBER' and upper(cf.fcf_localloop_type) = 'WIRELESS' then 'Wireless / Fiber'
                end as lastmile,b.account_number
from apps.hz_parties@fusion2sfa a , apps.HZ_CUST_ACCOUNTS_ALL@fusion2sfa b,  
fus_conn_req_cust crc,fus_conn_feasibility cf
left join fus_conn_fto_bb bb on bb.fcf_feasibility_id = cf.fcf_feasibility_id
left join fus_conn_fto_fiber fib on fib.fcf_feasibility_id = cf.fcf_feasibility_id
where a.party_id = b.party_id and a.party_number = crc.fcrc_cust_id and cf.FCRC_ID = crc.FCRC_ID /*and fcf_status = 'Y'*/
and FCRC_CUST_TYPE = 'CUST_PORTAL' and /*b.account_number = '".$customer_number."' */
b.account_number = '60713'
and rownum < 50 order by FCF_FEASIBILITY_ID asc");

include("includes/header.php");
?>

<!-- <div style="margin-top:50px;"></div> -->
<div class="container">
    <div id="loading">
    <img id="loading-image" src="logo/loader.gif" alt="Loading..." width="150" style="margin-left: 340px;margin-top: 140px;"/>
    </div>
    <div class="row">
    <div class="navbar navbar-expand-lg navbar-dark form-header" style="margin-top: 10px;margin-bottom: -5px;width: 1113px;margin-left: 14px;"><b>Customer Dashboard</b></div>

    <div class="main-dashboard row">
        
        <div class="dashboard-total">
            <div class="dashboard-total-sub-tot">
                <div class="tot-wf">
                    Wireless / Fiber Total <span class="tot-num">30</span>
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
                    Wireless / Fiber Total <span class="inp-num">20</span>
                </div>
            </div>
            <a class="remove-underline-a-tag" href="javascript:void(0);" onclick="feas_list_fun();"><div class="dashboard-inp-sub-w">
                <p class="inp-w">12</p><p class="inp-text-wireless">Wireless</p>
            </div></a>
            <div class="dashboard-inp-sub-f">
                <p class="inp-f">8</p><p class="inp-text-fiber">Fiber</p>
            </div>

        </div>

        <div class="dashboard-completed">

        <div class="dashboard-com-sub-tot">
            <div class="com-wf">
                    Wireless / Fiber Total <span class="com-num">10</span>
                </div>
            </div>
            <div class="dashboard-com-sub-w">
                <p class="com-w">6</p><p class="com-text-wireless">Wireless</p>
            </div>
            <div class="dashboard-com-sub-f">
                <p class="com-f">4</p><p class="com-text-fiber">Fiber</p>
            </div>

        </div>
    </div>

    <div class="navbar navbar-expand-lg navbar-dark form-header" style="margin-top: 10px;margin-bottom: -5px;width: 1113px;margin-left: 14px;"><b>Customer Feasibility List</b> <a href="customer_feas_form.php?sessionId=<?= $sessionId; ?>" class="btn btn-primary add-button" style="margin-left: 730px;"><b>New Feasibility</b></a></div>

        <div class="col-md-12">
            <div class="card mt-3 mx-auto p-4 bg-light">
                <div class="card-body bg-light">
                    
                    <table id="" class="display nowrap" style="width:100%;padding-top: 10px;">

                        <thead style="background: #606a74; color: white;" id="table-thead">
                            <tr>
                                <th width='50px' style='font-weight:bold;'>Feasibility ID</th>
                                <th width='100px' style='font-weight:bold;'>Customer Name</th>
                                <th width='20px' style='font-weight:bold;'>BandWidth</th>
                                <th width='60px' style='font-weight:bold;'>City</th>
                                <th width='200px' style='font-weight:bold;'>Address</th>
                                <th width='50px' style='font-weight:bold;'>Mast Height</th>
                                <th width='200px' style='font-weight:bold;'>Mast Type</th>
                                <th width='200px' style='font-weight:bold;'>Mast Model</th>
                                <th width='200px' style='font-weight:bold;'>Buiding Height</th>
                                <th width='200px' style='font-weight:bold;'>WSG Status</th>
                                <th width='200px' style='font-weight:bold;'>Fiber Status</th>
                                <th width='200px' style='font-weight:bold;'>Lastmile</th>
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


    feas_list_fun();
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
                        }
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



