<?php

########################################################################################
# ORGANIZATION : SIFY TECHNOLOGIES LIMITED
# DEVELOPED BY : Ayyanarappan T
# DATE		   : 05 - JUNE - 2023
# DESCRIPTION  : Customer Feasibility Form
# MODULE NAME  : Customer Feasibility
########################################################################################
include_once("common.php");
session_start();
$_SESSION['view_page_active'] = 'yes';
include("customer_api_file.php");
$sessionId  =  $_REQUEST['sessionId'];
$response = Getcustomer_accountno($sessionId);
if($response['customer_number'] !=''){
    $customer_number = $response['customer_number'];
}else{
    echo '<script>location.reload();</script>';
}

$query = "select distinct (upper(FUS_STATE) )FUS_STATE  from /*ccoss.oracle_tap_city_v*/ fus_city_state_region s order by FUS_STATE asc";
$stateList = DB::ExecuteQuery($query);

// $feas_result = DB::ExecuteQuery("select cf.*,crc.FCRC_CUST_NAME from fus_conn_feasibility cf,fus_conn_req_cust crc where cf.FCRC_ID = crc.FCRC_ID and FCRC_CUST_TYPE = 'CUST_PORTAL' and FCF_FEASIBILITY_ID = '".$_REQUEST['feas_id']."' ");

$feas_result = DB::ExecuteQuery("select cf.FCF_FEASIBILITY_ID,fcf_status,
crc.FCRC_CUST_NAME,cf.FCF_PORT_BW,cf.FCF_PORT_BW_TYPE, cf.FCF_CITY,cf.FCF_ADDRESS1,cf.FCF_ADDRESS2,
cf.FCF_ADDRESS3,bb.fcfb_mast_height,bb.fcfb_mast_type,bb.fcfb_mast_model,bb.fcfb_building_height,
case when upper(bb.fcfb_wireless_option) in 
('FEASIBLE-EXISTING SETUP','FEASIBLE WITH EXISTING AP','FEASIBLE WITH NEW AP','ETHERNET DROP SIFY BSTN') then 'Feasible'
when upper(bb.fcfb_wireless_option) in ('SECTORS TO ADD / OPTIMIZE','BACKHAUL TO UPGRADE','HIGH BANDWIDTH REQUEST','LONG DISTANCE','FEASIBLE WITH RADIO UPGRADE') then
    'Technically Feasible'
    when upper(bb.fcfb_wireless_option) = 'NETWORK NOT PRESENT' then 'Site currently not under ONNET coverage'
    when upper(bb.fcfb_wireless_option) in('LOS - TERRAIN OBSTRUCTION','LOS - BUILDING / TREE OBSTRUCTION') then 'Site having building / terrain block'
        when upper(bb.fcfb_wireless_option) = 'REJECTION' then 'Given details not clear'
        else 'Assigned'
        end as wsg_status,
        case when upper(fib.fcff_fibre_selection) in ('FEASIBLE','ETHERNET DROP SIFY BSTN') then 'Feasible'
          when upper(fib.fcff_fibre_selection) = 'Issue' then 'Sify currently not under ONNET coverage' else 'Assigned' 
            end fib_staus,case when upper(cf.fcf_localloop_type) = 'WIRELESS' and upper(cf.fcf_sifyonnet_fiber) is null then 'Wireless'
            when upper(cf.fcf_sifyonnet_fiber) = 'FIBER' and upper(cf.fcf_localloop_type) is null then 'Fiber'
              when upper(cf.fcf_sifyonnet_fiber) = 'FIBER' and upper(cf.fcf_localloop_type) = 'WIRELESS' then 'Wireless / Fiber'
                end as lastmile,
                cf.FCF_PROVISION_TYPE,
                cf.FCF_LINK_ID,
                cf.FCF_STATE,
                cf.FCF_PIN,
                cf.FCF_NEW_BW,
                cf.FCF_NEW_BW_TYPE,
                cf.FCF_CONT_NAME,
                cf.FCF_EMAIL,
                cf.FCF_PHONE1,
                cf.FCF_PHONE2,
                cf.FCF_STD_CODE,
                cf.FCF_LANDLINE_NO,
                cf.FCF_BUILD_HEIGHT,
                cf.FCF_LATITUDE,
                cf.FCF_LONGITUDE,
                cf.FCF_BUILD_TERRACE,
                cf.FCF_OFF_BUILDING_NAME,
                cf.FCF_OFF_BUILD_FLOORS,
                cf.FCF_OFF_LOCATED,
                cf.FCF_PERM_AVAILABLE,
                cf.FCF_PASSAGE_AVAILABLE,
                cf.FCF_CONT_NAME_SURVEY,
                cf.FCF_CONT_NUMBER_SURVEY
from apps.hz_parties@fusion2sfa a , apps.HZ_CUST_ACCOUNTS_ALL@fusion2sfa b,  
fus_conn_req_cust crc,fus_conn_feasibility cf
left join fus_conn_fto_bb bb on bb.fcf_feasibility_id = cf.fcf_feasibility_id
left join fus_conn_fto_fiber fib on fib.fcf_feasibility_id = cf.fcf_feasibility_id
where a.party_id = b.party_id and a.party_number = crc.fcrc_cust_id and cf.FCRC_ID = crc.FCRC_ID /*and fcf_status = 'Y'*/
and (cf.FEAS_CUST_TYPE = 'CUST_PORTAL' or cf.FCF_CUST_TYPE = 'CUST_PORTAL') and cf.FCF_FEASIBILITY_ID = '".$_REQUEST['feas_id']."'  ");

//print_r($feas_result); exit;

include("includes/header.php");
?>



<!-- <div style="margin-top:50px;"></div> -->
<div class="container">
    <div id="loading">
    <img id="loading-image" src="logo/loader.gif" alt="Loading..." width="150" style="margin-left: 340px;margin-top: 140px;"/>
    </div>
    <div class="row">
        <div class="col-md-12">
            <div class="card mt-3 mx-auto p-4 bg-light">
                <div class="card-body bg-light">
                    <!-- <div class = "container"> -->
                    <form id="customer-details-form" role="form" data-parsley-validate="">
                        
                        <!-- <div class="controls"> -->
                        <div class="navbar navbar-expand-lg navbar-dark form-header"> 
                            <div class="row">
                                <div class="col-md-5" style="width: 418px;">
                                    <b>Feasibility View - (<?= $feas_result[0]['LASTMILE']; ?>)</b> 
                                </div>
                                <div class="col-md-3">
                                    <a href="customer_feas_list.php?sessionId=<?= $sessionId; ?>" class="btn btn-primary add-button" style="margin-left: 545px;"><b>Back</b></a>
                                </div>

                            </div>

                        </div>
                        
                        <div class="row form-row-bottom">
                            <div class="col-md-6">
                                <div class="row form-group">
                                        <div class="col-md-5">
                                            <label class="label-title">Provisioning Type</label>
                                        </div>
                                        <div class="col-md-7">
                                            <input  type="text" class="form-control label-title-placeholder readonly" value="<?= $feas_result[0]['FCF_PROVISION_TYPE']; ?>" readonly />
                                        </div>
                                </div>
                            </div>

                            <?php if($feas_result[0]['FCF_PROVISION_TYPE'] != 'New-Link' ) { ?>
                            <div class="col-md-6 linkid-fields" >
                                <div class="row form-group">
                                    <div class="col-md-5">
                                        <label class="label-title">Link ID</label>
                                    </div>
                                    <!--onblur="linkValids(this.value);" -->
                                    <div class="col-md-7">
                                        <input  type="text" class="form-control label-title-placeholder readonly" value="<?= $feas_result[0]['FCF_LINK_ID']; ?>" readonly />
                                    </div>
                                </div>
                            </div>
                            <?php } ?>

                        </div>


                        <div class="row form-row-bottom">
                            <div class="col-md-6">
                                <div class="row form-group">
                                    <div class="col-md-5">
                                        <label class="label-title">Address 1</label>
                                    </div>
                                    <div class="col-md-7">
                                        <textarea class="form-control label-title-placeholder readonly" type="text"  maxlength="240" readonly ><?= $feas_result[0]['FCF_ADDRESS1']; ?></textarea>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="row form-group">
                                    <div class="col-md-5">
                                        <label class="label-title">Address 2</label>
                                    </div>
                                    <div class="col-md-7">
                                    <textarea class="form-control label-title-placeholder readonly" type="text"  maxlength="240" readonly ><?= $feas_result[0]['FCF_ADDRESS2']; ?></textarea>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="row form-row-bottom">
                            <div class="col-md-6">
                                <div class="row form-group">
                                    <div class="col-md-5">
                                        <label class="label-title">Address 3</label>
                                    </div>
                                    <div class="col-md-7">
                                    <textarea class="form-control label-title-placeholder readonly" type="text"  maxlength="240" readonly ><?= $feas_result[0]['FCF_ADDRESS3']; ?></textarea>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="row form-group">
                                    <div class="col-md-5">
                                        <label class="label-title">State</label>
                                    </div>
                                    <div class="col-md-7">
                                        <input  type="text" class="form-control label-title-placeholder readonly" value="<?= $feas_result[0]['FCF_STATE']; ?>" readonly />
                                    </div>
                                </div>
                            </div>
                        </div> 
                        
                        
                        <div class="row form-row-bottom">
                            <div class="col-md-6">
                                <div class="row form-group">
                                    <div class="col-md-5">
                                        <label class="label-title">City</label>
                                    </div>
                                    <div class="col-md-7">
                                        <input  type="text" class="form-control label-title-placeholder readonly" value="<?= $feas_result[0]['FCF_CITY']; ?>" readonly />
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="row form-group">
                                    <div class="col-md-5">
                                        <label class="label-title">Pincode</label>
                                    </div>
                                    <div class="col-md-7">
                                        <input  type="text" class="form-control label-title-placeholder readonly" value="<?= $feas_result[0]['FCF_PIN']; ?>" readonly />
                                    </div>
                                </div>
                            </div>
                        </div> 


                        <div class="row form-row-bottom">

                            <div class="col-md-6">
                                <div class="row form-group">
                                    <div class="col-md-5">
                                        <label class="label-title">Office Building Name</label>
                                    </div>
                                    <div class="col-md-7">
                                        <input type="text" class="form-control label-title-placeholder readonly" readonly  value="<?= $feas_result[0]['FCF_OFF_BUILDING_NAME']; ?>">
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="row form-group">
                                    <div class="col-md-5">
                                        <label class="label-title">No. of floors in your office building</label>
                                    </div>
                                    <div class="col-md-7">

                                        <input type="text" class="form-control label-title-placeholder readonly" readonly  value="<?= $feas_result[0]['FCF_OFF_BUILD_FLOORS']; ?>">
                                    </div>
                                </div>
                            </div>

                        </div>

                        <div class="row form-row-bottom">
                            <div class="col-md-6">
                                <div class="row form-group">
                                    <div class="col-md-5">
                                        <label class="label-title">In which floor is your office located</label>
                                    </div>
                                    <div class="col-md-7">

                                        <input type="text" class="form-control label-title-placeholder readonly" readonly  value="<?= $feas_result[0]['FCF_OFF_LOCATED']; ?>">
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="row form-group">
                                    <div class="col-md-5">
                                        <label class="label-title">Local Contact Person Name</label>
                                    </div>
                                    <div class="col-md-7">
                                        <input  type="text" class="form-control label-title-placeholder readonly" value="<?= $feas_result[0]['FCF_CONT_NAME']; ?>" readonly />
                                    </div>
                                </div>
                            </div>
                        </div>  
                        
                        <div class="row form-row-bottom">
                            <div class="col-md-6">
                                <div class="row form-group">
                                    <div class="col-md-5">
                                        <label class="label-title">Local Contact Number #1</label>
                                    </div>
                                    <div class="col-md-7">
                                        <input  type="text" class="form-control label-title-placeholder readonly" value="<?= $feas_result[0]['FCF_PHONE1']; ?>" readonly />
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="row form-group">
                                <div class="col-md-5">
                                        <label class="label-title">Local Contact Number #2</label>
                                    </div>
                                    <div class="col-md-7">
                                        <input  type="text" class="form-control label-title-placeholder readonly" value="<?= $feas_result[0]['FCF_PHONE2']; ?>" readonly />
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="row form-row-bottom">

                            <div class="col-md-6">
                                <div class="row form-group">
                                    <div class="col-md-5">
                                        <label class="label-title">Landline number with STD code</label>
                                    </div>
                                    <div class="col-md-3">
                                        <input  type="text" class="form-control label-title-placeholder readonly" value="<?= $feas_result[0]['FCF_STD_CODE']; ?>" readonly />
                                    </div>
                                    <div class="col-md-4">
                                        <input  type="text" class="form-control label-title-placeholder readonly" value="<?= $feas_result[0]['FCF_LANDLINE_NO']; ?>" readonly />
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="row form-group">
                                    <div class="col-md-5">
                                        <label class="label-title">Email</label>
                                    </div>
                                    <div class="col-md-7">
                                        <input  type="text" class="form-control label-title-placeholder readonly" value="<?= $feas_result[0]['FCF_EMAIL']; ?>" readonly />
                                    </div>
                                </div>
                            </div>
                        </div>


                        
                        <div class="row form-row-bottom">
                            <div class="col-md-6">
                                <div class="row form-group">
                                <div class="col-md-5">
                                        <label class="label-title">Port Bandwidth</label>
                                    </div>
                                    <div class="col-md-4">
                                        <input  type="text" class="form-control label-title-placeholder readonly" value="<?= $feas_result[0]['FCF_PORT_BW']; ?>" readonly />
                                    </div>

                                    <div class="col-md-3">
                                        <input  type="text" class="form-control label-title-placeholder readonly" value="<?= $feas_result[0]['FCF_PORT_BW_TYPE']; ?>" readonly />
                                    </div>
                                </div>
                            </div>
                            
                            <?php if($feas_result[0]['FCF_PROVISION_TYPE'] != 'New-Link' && $feas_result[0]['FCF_PROVISION_TYPE'] != 'Shift') { ?>
                            <div class="col-md-6">
                                <div class="row form-group">
                                <div class="col-md-5">
                                        <label class="label-title">New Bandwidth</label>
                                    </div>
                                    <div class="col-md-4">
                                        <input  type="text" class="form-control label-title-placeholder readonly" value="<?= $feas_result[0]['FCF_NEW_BW']; ?>" readonly />
                                    </div>

                                    <div class="col-md-3">
                                        <input  type="text" class="form-control label-title-placeholder readonly" value="<?= $feas_result[0]['FCF_NEW_BW_TYPE']; ?>" readonly />
                                    </div>
                                </div>
                            </div>
                            <?php } ?>

                        </div> 

                        <div class="row form-row-bottom">

                            <div class="col-md-6">
                                <div class="row form-group">
                                <div class="col-md-5">
                                        <label class="label-title">Latitude</label>
                                    </div>
                                    <div class="col-md-7">
                                        <input  type="text" class="form-control label-title-placeholder readonly" value="<?= $feas_result[0]['FCF_LATITUDE']; ?>" readonly />
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="row form-group">
                                    <div class="col-md-5">
                                        <label class="label-title">Longitude</label>
                                    </div>
                                    <div class="col-md-7">
                                        <input  type="text" class="form-control label-title-placeholder readonly" value="<?= $feas_result[0]['FCF_LONGITUDE']; ?>" readonly />
                                    </div>
                                </div>
                            </div>

                        </div>

                        <?php if($feas_result[0]['LASTMILE'] != 'Wireless') { ?>
                        <div class="row form-row-bottom">

                            <!-- <div class="col-md-6">
                                <div class="row form-group">
                                    <div class="col-md-5">
                                        <label class="label-title">Does your building terrace have concrete roof or tin sheet roof</label>
                                    </div>
                                    <div class="col-md-7">
                                        <input  type="text" class="form-control label-title-placeholder readonly" value="<?= $feas_result[0]['FCF_BUILD_TERRACE']; ?>" readonly />
                                    </div>
                                </div>
                            </div> -->
                            
                            <div class="col-md-6 ">
                                <div class="row form-group">
                                    <div class="col-md-5">
                                        <label class="label-title">Cable Laying Inbuilding Permission Available</label>
                                    </div>
                                    <div class="col-md-7">
                                        
                                        <input type="radio" class="label-title-placeholder" <?php if($feas_result[0]['FCF_PERM_AVAILABLE'] == 'Yes'){ echo 'checked'; }?> disabled style="margin-left: 30px;">
                                        <label class="label-title-placeholder">Yes</label>

                                        <input type="radio" class="label-title-placeholder" <?php if($feas_result[0]['FCF_PERM_AVAILABLE'] == 'No'){ echo 'checked'; }?>  disabled style="margin-left: 30px;">
                                        <label class="label-title-placeholder">No</label>
                                       
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-6 ">
                                <div class="row form-group">
                                    <div class="col-md-5">
                                        <label class="label-title">Cable Laying Path / Passage Available</label>
                                    </div>
                                    <div class="col-md-7">
                                        
                                        <input type="radio" class="label-title-placeholder" <?php if($feas_result[0]['FCF_PASSAGE_AVAILABLE'] == 'Yes'){ echo 'checked'; }?> disabled style="margin-left: 30px;">
                                        <label class="label-title-placeholder">Yes</label>

                                        <input type="radio" class="label-title-placeholder" <?php if($feas_result[0]['FCF_PASSAGE_AVAILABLE'] == 'No'){ echo 'checked'; }?>  disabled style="margin-left: 30px;">
                                        <label class="label-title-placeholder">No</label>
                                       
                                    </div>
                                </div>
                            </div>
                           
                        </div>

                        <div class="row form-row-bottom">
                            <div class="col-md-6">
                                <div class="row form-group">
                                <div class="col-md-5">
                                        <label class="label-title">Local in Charge Contact Name for Inbuilding Survey</label>
                                    </div>
                                    <div class="col-md-7">
                                        <input type="text" class="form-control label-title-placeholder readonly"  value="<?= $feas_result[0]['FCF_CONT_NAME_SURVEY']; ?>" readonly>
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="row form-group">
                                <div class="col-md-5">
                                        <label class="label-title">Local in Charge Contact Number for Inbuilding Survey</label>
                                    </div>
                                    <div class="col-md-7">
                                        <input type="text" class="form-control label-title-placeholder readonly"  value="<?= $feas_result[0]['FCF_CONT_NUMBER_SURVEY']; ?>" readonly>
                                    </div>
                                </div>
                            </div>

                        </div>
                        <?php } ?>


                        <!--Feasibility Output -->
                        <div class="navbar navbar-expand-lg navbar-dark form-header"> <b>Feasibility Outputs</b> </div>
                        

                        <div class="row form-row-bottom">

                            <div class="col-md-6">
                                <div class="row form-group">
                                    <div class="col-md-5">
                                        <label class="label-title">Mast Height</label>
                                    </div>
                                    <div class="col-md-7">
                                        <input  type="text" class="form-control label-title-placeholder readonly" value="<?= $feas_result[0]['FCFB_MAST_HEIGHT']; ?>" readonly />
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="row form-group">
                                    <div class="col-md-5">
                                        <label class="label-title">Mast Type</label>
                                    </div>
                                    <div class="col-md-7">
                                        <input  type="text" class="form-control label-title-placeholder readonly" value="<?= $feas_result[0]['FCFB_MAST_TYPE']; ?>" readonly />
                                    </div>
                                </div>
                            </div>

                        </div>
                        
                        <div class="row form-row-bottom">

                            <div class="col-md-6">
                                <div class="row form-group">
                                    <div class="col-md-5">
                                        <label class="label-title">Mast Model</label>
                                    </div>
                                    <div class="col-md-7">
                                        <input  type="text" class="form-control label-title-placeholder readonly" value="<?= $feas_result[0]['FCFB_MAST_MODEL']; ?>" readonly />
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="row form-group">
                                    <div class="col-md-5">
                                        <label class="label-title">Buiding Height</label>
                                    </div>
                                    <div class="col-md-7">
                                        <input  type="text" class="form-control label-title-placeholder readonly" value="<?= $feas_result[0]['FCFB_BUILDING_HEIGHT']; ?>" readonly />
                                    </div>
                                </div>
                            </div>

                        </div>

                        <div class="row form-row-bottom">

                            <div class="col-md-6">
                                <div class="row form-group">
                                    <div class="col-md-5">
                                        <label class="label-title">WSG Status</label>
                                    </div>
                                    <div class="col-md-7">
                                        <input  type="text" class="form-control label-title-placeholder readonly" value="<?= $feas_result[0]['WSG_STATUS']; ?>" readonly />
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="row form-group">
                                    <div class="col-md-5">
                                        <label class="label-title">Fiber Status</label>
                                    </div>
                                    <div class="col-md-7">
                                        <input  type="text" class="form-control label-title-placeholder readonly" value="<?= $feas_result[0]['FIB_STAUS']; ?>" readonly />
                                    </div>
                                </div>
                            </div>

                        </div>    

                        <hr>
                        
                    <!-- </div> -->
                    </form>
                    <!-- </div> -->
                </div>
            </div>
            <!-- /.8 -->

        </div>
        <!-- /.row-->

    </div>
</div>

<?php include("includes/footer.php"); ?>    

<script>
    var PROVISION_TYPE = '<?php echo $feas_result[0]['FCF_PROVISION_TYPE']; ?>';
    

    if(PROVISION_TYPE == 'New-Link'){
        $(".linkid-fields").css('display','none');
    }else{
        $(".linkid-fields").css('display','block');
    }

</script>

</body>
</html>



