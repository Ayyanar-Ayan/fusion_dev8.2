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
if($response['customer_number'] !=''){
    $customer_number = $response['customer_number'];
}else{
    echo '<script>location.reload();</script>';
}

$query = "select distinct (upper(FUS_STATE) )FUS_STATE  from fus_city_state_region s 
where FUS_OTHER_COUN is null  and FUS_STATE is not null order by FUS_STATE asc ";
$stateList = DB::ExecuteQuery($query);


$cust_query = "select a.party_name,a.party_id,a.party_number,b.account_number from apps.hz_parties@fusion2sfa a , apps.HZ_CUST_ACCOUNTS_ALL@fusion2sfa b where b.party_id = a.party_id and b.account_number = '".$customer_number."' ";
$cust_rslt = DB::ExecuteQuery($cust_query);

$customer_name = $cust_rslt[0]['PARTY_NAME'];


//echo $customer_name; exit;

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
                        <input type="hidden" id="customer_name" name ="customer_name" value="<?php echo $customer_name; ?>" />
                        <input type="hidden" id="sessionId" name ="sessionId" value="<?php echo $sessionId; ?>" />
                        <input type="hidden" id="party_number" name="party_number" value="<?php echo $cust_rslt[0]['PARTY_NUMBER']; ?>" />
                        <input type="hidden" id="customer_number" name ="customer_number" value="<?php echo $customer_number; ?>" />
                        <input type="hidden" id="party_id" name ="party_id" value="<?php echo $cust_rslt[0]['PARTY_ID']; ?>" />
                        <input type="hidden" name = "FCFLINK_ID" id = "FCFLINK_ID">
                        <input type="hidden" name = "existing_port_bw" id = "existing_port_bw">
                        <input type="hidden" name = "existing_port_bw_uom" id = "existing_port_bw_uom">
                        <input type="hidden" name = "vAction" id = "vAction" value="customer_form_submit">

                        <input type="hidden" name = "hidden_state" id = "hidden_state" value="">
                        <input type="hidden" name = "hidden_city" id = "hidden_city" value="">
                        <input type="hidden" name = "hidden_existing_port_bw_type" id = "hidden_existing_port_bw_type" value="">
                        
                        <!-- <div class="controls"> -->
                        <div class="navbar navbar-expand-lg navbar-dark form-header"><b>Feasibility Form</b></div>

                        <div class="row form-row-bottom">
                            <div class="col-md-6">
                                <div class="row form-group">
                                        <div class="col-md-5">
                                            <label class="label-title">Provisioning Type <span class="text-danger">*</span></label>
                                        </div>
                                        <div class="col-md-7">

                                            <select class="form-control label-title-placeholder" id="FCF_PROVISION_TYPE"  name="FCF_PROVISION_TYPE" onchange="show_hide_linkId_field(this.value);" required> 
                                                <option value="">Select Provisioning Type</option>
                                                <option value="New-Link">New-Link</option>
                                                <option value="Upgrade">Upgrade</option>
                                                <!-- <option value="Downgrade">Downgrade</option> -->
                                                <option value="Shift">Shift</option>
                                                <option value="Shift-Upgrade">Shift-Upgrade</option>
                                                <option value="Shift-Downgrade">Shift-Downgrade</option>
                                            </select>
                                        </div>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="row form-group">
                                    <div class="col-md-5">
                                        <label class="label-title">Lastmile Type<span class="text-danger">*</span></label>
                                    </div>
                                    <div class="col-md-7">
                                        <select class="form-control label-title-placeholder" id="LastMile_Type"  name="LastMile_Type"  required onchange="lastmailefunc(this.value);"> 
                                            <option value="">Select Lastmile Type</option>
                                            <option value="Wireless">Wireless</option>
                                            <option value="Fiber">Fiber</option>
                                            <option value="Both">Both</option>
                                        </select>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="row form-row-bottom">
                            <div class="col-md-12 linkid-field" style="display:none;">
                                <div class="row form-group">
                                    <div class="col-md-2">
                                        <label class="label-title">Link ID<span class="text-danger">*</span></label>
                                    </div>
                                    <!--onblur="linkValids(this.value);" -->
                                    <div class="col-md-10">
                                        <input name="FCF_LINK_ID" id="FCF_LINK_ID" type="text" class="form-control label-title-placeholder" placeholder="Link ID"  />
                                        <span class="label-title-placeholder" style="margin-left: 63px">[Link ID - Lastmile - Full Address]<span>
                                    </div>
                                </div>
                            </div>
                        </div>


                        <div class="row form-row-bottom">
                            <div class="col-md-6">
                                <div class="row form-group">
                                    <div class="col-md-5">
                                        <label class="label-title">Address 1 <span class="text-danger">*</span></label>
                                    </div>
                                    <div class="col-md-7">
                                        <textarea id="FCF_ADDRESS1" name="FCF_ADDRESS1" class="form-control label-title-placeholder" placeholder="Door Number / Flat No" type="text"  maxlength="240" required ></textarea>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="row form-group">
                                    <div class="col-md-5">
                                        <label class="label-title">Address 2 <span class="text-danger">*</span></label>
                                    </div>
                                    <div class="col-md-7">
                                        <textarea id="FCF_ADDRESS2" name="FCF_ADDRESS2" class="form-control label-title-placeholder" placeholder="Building Name" type="text"  maxlength="240" required ></textarea>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="row form-row-bottom">
                            <div class="col-md-6">
                                <div class="row form-group">
                                    <div class="col-md-5">
                                        <label class="label-title">Address 3 </label>
                                    </div>
                                    <div class="col-md-7">
                                        <textarea id="FCF_ADDRESS3" name="FCF_ADDRESS3" class="form-control label-title-placeholder" placeholder="Street Name and area name" type="text"  maxlength="240" ></textarea>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="row form-group">
                                    <div class="col-md-5">
                                        <label class="label-title">State <span class="text-danger">*</span></label>
                                    </div>
                                    <div class="col-md-7">
                                        <select name="FCF_STATE" id="FCF_STATE" class="form-control label-title-placeholder" style="text-transform:uppercase" onchange="getCityFunc(this.value,'');" required>
				                            <option value=''>--SELECT STATE--</option>
                                            <?php foreach ($stateList as $state) { ?>
                                                <option value="<?php echo $state['FUS_STATE']; ?>" > <?php echo $state['FUS_STATE']; ?></option>
                                            <?php } ?>
                                        </select>
                                    </div>
                                </div>
                            </div>
                        </div> 
                        
                        
                        <div class="row form-row-bottom">
                            <div class="col-md-6">
                                <div class="row form-group">
                                    <div class="col-md-5">
                                        <label class="label-title">City <span class="text-danger">*</span></label>
                                    </div>
                                    <div class="col-md-7">
                                        <select class="form-control label-title-placeholder" id="FCF_CITY"  name="FCF_CITY" required> 
                                            <option value="">Select </option>
                                        </select>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="row form-group">
                                    <div class="col-md-5">
                                        <label class="label-title">Pincode <span class="text-danger">*</span></label>
                                    </div>
                                    <div class="col-md-7">
                                        <input maxlength="6" placeholder="Pincode" class="form-control label-title-placeholder" name="FCF_PIN" id="FCF_PIN" type="text"  onkeypress="return isNumber(event)" onblur="pinValid();" required />
                                    </div>
                                </div>
                            </div>
                        </div> 

                        <div class="row form-row-bottom">

                            <div class="col-md-6">
                                <div class="row form-group">
                                    <div class="col-md-5">
                                        <label class="label-title">Office Building Name </label>
                                    </div>
                                    <div class="col-md-7">
                                        <input id="FCF_OFF_BUILDING_NAME" name="FCF_OFF_BUILDING_NAME" type="text" class="form-control label-title-placeholder" placeholder="Building Name" >
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="row form-group">
                                    <div class="col-md-5">
                                        <label class="label-title">No. of floors in your office building </label>
                                    </div>
                                    <div class="col-md-7">
                                        <select class="form-control label-title-placeholder" id="FCF_OFF_BUILD_FLOORS"  name="FCF_OFF_BUILD_FLOORS"> 
                                            <option value="">Select </option>
                                            <option value="G">G</option>
                                            <?php for($i=1; $i<26; $i++){ ?>
                                                <option value="G+<?= $i; ?>">G+<?= $i; ?></option>
                                            <?php } ?>
                                        </select>
                                    </div>
                                </div>
                            </div>

                        </div>

                        <div class="row form-row-bottom">
                            <div class="col-md-6">
                                <div class="row form-group">
                                    <div class="col-md-5">
                                        <label class="label-title">In which floor is your office located  </label>
                                    </div>
                                    <div class="col-md-7">
                                        <select class="form-control label-title-placeholder" id="FCF_OFF_LOCATED"  name="FCF_OFF_LOCATED"> 
                                            <option value="">Select </option>
                                            <option value="G">G</option>
                                            <?php for($i=1; $i<26; $i++){ ?>
                                                <option value="G+<?= $i; ?>">G+<?= $i; ?></option>
                                            <?php } ?>
                                        </select>
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="row form-group">
                                    <div class="col-md-5">
                                        <label class="label-title">Local Contact Person Name <span class="text-danger">*</span></label>
                                    </div>
                                    <div class="col-md-7">
                                        <input id="FCF_CONT_NAME" name="FCF_CONT_NAME" type="text" class="form-control label-title-placeholder"  placeholder="Contact Person Name" required />
                                    </div>
                                </div>
                            </div>

                        </div>

                        <div class="row form-row-bottom">
                            <div class="col-md-6">
                                <div class="row form-group">
                                    <div class="col-md-5">
                                        <label class="label-title">Local Contact Number #1 <span class="text-danger">*</span></label>
                                    </div>
                                    <div class="col-md-7">
                                        <input  maxlength="10" id="FCF_PHONE1" placeholder="Contact Number #1" class="form-control label-title-placeholder" name ="FCF_PHONE1" type="text" onkeypress="return isNumber(event)" required />
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="row form-group">
                                <div class="col-md-5">
                                        <label class="label-title">Local Contact Number #2</label>
                                    </div>
                                    <div class="col-md-7">
                                        <input  maxlength="10" id="FCF_PHONE2" placeholder="Contact Number #2" class="form-control label-title-placeholder" name ="FCF_PHONE2" type="text" onkeypress="return isNumber(event)" />
                                    </div>
                                </div>
                            </div>

                        </div>

                        <div class="row form-row-bottom">

                            <div class="col-md-6">
                                <div class="row form-group">
                                    <div class="col-md-5">
                                        <label class="label-title">Landline number with STD code </label>
                                    </div>
                                    <div class="col-md-3">
                                        <input  maxlength="10" placeholder="Ex:044" class="form-control label-title-placeholder" id="FCF_STD_CODE" name ="FCF_STD_CODE" type="text" onkeypress="return isNumber(event)" />
                                    </div>
                                    <div class="col-md-4">
                                        <input  maxlength="10" id="FCF_LANDLINE_NO" placeholder="" class="form-control label-title-placeholder" name ="FCF_LANDLINE_NO" type="text" onkeypress="return isNumber(event)" />
                                    </div>
                                </div>
                            </div>


                            <div class="col-md-6">
                                <div class="row form-group">
                                    <div class="col-md-5">
                                        <label class="label-title">Email <span class="text-danger">*</span></label>
                                    </div>
                                    <div class="col-md-7">
                                        <input id="FCF_EMAIL" name="FCF_EMAIL" placeholder="Email" class="form-control label-title-placeholder" type="email" required />
                                    </div>
                                </div>
                            </div>

                        </div>

                        <div class="row form-row-bottom">
                            <div class="col-md-6" id="existing_bandwidth">
                                <div class="row form-group">
                                <div class="col-md-5">
                                        <label class="label-title">Existing Bandwidth <span class="text-danger">*</span></label>
                                    </div>
                                    <div class="col-md-4">
                                        <input  maxlength="8" name="FCF_PORT_BW" id="FCF_PORT_BW" type="text" class="form-control label-title-placeholder" placeholder="Existing Bandwidth" onkeypress="return isNumber(event)" required />
                                    </div>

                                    <div class="col-md-3">
                                        <select id="FCF_PORT_BW_TYPE" name="FCF_PORT_BW_TYPE" class="form-control label-title-placeholder" required >
                                            <option value="">Select</option>
                                            <option value="Kbps">Kbps</option>
                                            <option value="Mbps" selected="selected">Mbps</option>
                                        </select>
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-6" id="new_bandwidth">
                                <div class="row form-group">
                                    <div class="col-md-5">
                                        <label class="label-title">New Bandwidth <span class="text-danger">*</span></label>
                                    </div>
                                    <div class="col-md-4">
                                        <!--onkeyup="maxlimit(this.value);"-->
                                        <input name="FCF_NEW_BW" id="FCF_NEW_BW" type="text" class="form-control label-title-placeholder" placeholder="New Bandwidth"   onkeypress="return isNumber(event);"   required />
                                    </div>

                                    <div class="col-md-3">
                                        <select id="FCF_NEW_BW_TYPE" name="FCF_NEW_BW_TYPE" class="form-control label-title-placeholder" required >
                                            <option value="">Select</option>
                                            <option value="Kbps">Kbps</option>
                                            <option value="Mbps" selected="selected">Mbps</option>
                                        </select>
                                    </div>
                                </div>
                            </div>
                        </div> 

                        <div class="row form-row-bottom">
                            <!-- <div class="col-md-6">
                                <div class="row form-group">
                                <div class="col-md-5">
                                        <label class="label-title">Customer Side - Building Height (in meter)</label>
                                    </div>
                                    <div class="col-md-7">
                                        <input type="text" id="FCF_BUILD_HEIGHT" id="FCF_BUILD_HEIGHT" name="FCF_BUILD_HEIGHT" class="form-control label-title-placeholder" placeholder="Building Height (in meter)">
                                    </div>
                                </div>
                            </div> -->
                        </div> 

                        <div class="row form-row-bottom">

                            <div class="col-md-6">
                                <div class="row form-group">
                                <div class="col-md-5">
                                        <label class="label-title">Latitude </label>
                                    </div>
                                    <div class="col-md-7">
                                        <input type="text" class="form-control label-title-placeholder" placeholder="Latitude" id="FCF_LATITUDE" name="FCF_LATITUDE" onkeypress="return isNumberwithdot(event);">
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="row form-group">
                                    <div class="col-md-5">
                                        <label class="label-title">Longitude </label>
                                    </div>
                                    <div class="col-md-7">
                                        <input id="FCF_LONGITUDE" name="FCF_LONGITUDE" type="text" class="form-control label-title-placeholder" placeholder="Longitude" onkeypress="return isNumberwithdot(event);">
                                    </div>
                                </div>
                            </div>

                        </div>

                        <!---- Fiber only ---->
                        <div class="row form-row-bottom fiber-fields" style="display:none">
                            <!--<div class="col-md-6">
                                <div class="row form-group">
                                    <div class="col-md-5">
                                        <label class="label-title">Does your building terrace have concrete roof or tin sheet roof </label>
                                    </div>
                                    <div class="col-md-7">
                                        <select class="form-control label-title-placeholder" id="FCF_BUILD_TERRACE"  name="FCF_BUILD_TERRACE"> 
                                            <option value="">Select </option>
                                            <option value="Concrete roof">Concrete roof</option>
                                            <option value="Tin sheet roof">Tin sheet roof</option>
                                        </select>
                                    </div>
                                </div>
                            </div>-->

                            <div class="col-md-6 ">
                                <div class="row form-group">
                                    <div class="col-md-5">
                                        <label class="label-title">Cable Laying Inbuilding Permission Available? </label>
                                    </div>
                                    <div class="col-md-7">
                                        
                                        <input id="FCF_PERM_AVAILABLE" name="FCF_PERM_AVAILABLE" type="radio" class="label-title-placeholder" value='Yes' style="margin-left: 30px;">
                                        <label class="label-title-placeholder" for="FCF_PERM_AVAILABLE">Yes</label>

                                        <input id="FCF_PERM_AVAILABLE1" name="FCF_PERM_AVAILABLE" type="radio" class="label-title-placeholder" value='No' style="margin-left: 30px;">
                                        <label class="label-title-placeholder" for="FCF_PERM_AVAILABLE1">No</label>
                                       
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="row form-group">
                                    <div class="col-md-5">
                                        <label class="label-title">Cable Laying Path / Passage Available ? </label>
                                    </div>
                                    <div class="col-md-7">
                                        <input id="FCF_PASSAGE_AVAILABLE" name="FCF_PASSAGE_AVAILABLE" type="radio" class="label-title-placeholder" value='Yes' style="margin-left: 30px;">
                                        <label class="label-title-placeholder" for="FCF_PASSAGE_AVAILABLE">Yes</label>

                                        <input id="FCF_PASSAGE_AVAILABLE1" name="FCF_PASSAGE_AVAILABLE" type="radio" class="label-title-placeholder" value='No' style="margin-left: 30px;">
                                        <label class="label-title-placeholder" for="FCF_PASSAGE_AVAILABLE1">No</label>
                                    </div>
                                </div>
                            </div>

                        </div>

                        
                        <div class="row form-row-bottom fiber-fields" style="display:none">
                            <div class="col-md-6">
                                <div class="row form-group">
                                <div class="col-md-5">
                                        <label class="label-title">Local in Charge Contact Name for Inbuilding Survey </label>
                                    </div>
                                    <div class="col-md-7">
                                        <input type="text" class="form-control label-title-placeholder" placeholder="Contact Name for Survey" id="FCF_CONT_NAME_SURVEY" name="FCF_CONT_NAME_SURVEY" >
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="row form-group">
                                    <div class="col-md-5">
                                        <label class="label-title"> Local in Charge Contact Number for Inbuilding Survey</label>
                                    </div>
                                    <div class="col-md-7">
                                        <input id="FCF_CONT_NUMBER_SURVEY" name="FCF_CONT_NUMBER_SURVEY" type="text" class="form-control label-title-placeholder" placeholder="Contact Number for Survey" onkeypress="return isNumber(event);">
                                    </div>
                                </div>
                            </div>

                        </div>
                        
                        <hr>
                        <div class="row form-row-bottom">

                            <div class="col-md-4">
                                <div class="row form-group">
                                    <div class="col-md-5">   
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-7">
                                <div class="row form-group">
                            
                                    <div class="col-md-8">
                                        <a href="customer_feas_list.php?sessionId=<?= $sessionId; ?>" class="btn btn-primary add-button" ><b>Back</b></a>
                                        <button type="button" class="btn btn-secondary button-style add-button" id="sub_but" onclick="customer_submit();">Submit</button>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        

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

</body>
</html>



