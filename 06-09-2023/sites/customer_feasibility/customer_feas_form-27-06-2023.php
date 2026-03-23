<?php

########################################################################################
# ORGANIZATION : SIFY TECHNOLOGIES LIMITED
# DEVELOPED BY : Ayyanarappan T
# DATE		   : 05 - JUNE - 2023
# DESCRIPTION  : Customer Feasibility Form
# MODULE NAME  : Customer Feasibility
########################################################################################
include_once("../common.php");

$query = "select distinct (upper(FUS_STATE) )FUS_STATE  from /*ccoss.oracle_tap_city_v*/ fus_city_state_region s order by FUS_STATE asc";
$stateList = DB::ExecuteQuery($query);

$customer_number = $_REQUEST['cust_no'];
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
                        <input type="hidden" id="customer_name" value="<?php echo $customer_name; ?>" />
                        <input type="hidden" id="customer_number" value="<?php echo $customer_number; ?>" />
                        <input type="hidden" name = "existing_port_bw" id = "existing_port_bw">
                        <input type="hidden" name = "existing_port_bw_uom" id = "existing_port_bw_uom">
                        <input type="hidden" name = "vAction" id = "vAction" value="customer_form_submit">
                        <!-- <div class="controls"> -->
                        <div class="navbar navbar-expand-lg navbar-dark form-header">Feasibility Details</div>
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
                                                <option value="Downgrade">Downgrade</option>
                                                <option value="Shift">Shift</option>
                                                <option value="Shift-Upgrade">Shift-Upgrade</option>
                                                <option value="Shift-Downgrade">Shift-Downgrade</option>
                                            </select>
                                        </div>
                                </div>
                            </div>

                            <div class="col-md-6 linkid-field" style="display:none;">
                                <div class="row form-group">
                                    <div class="col-md-5">
                                        <label class="label-title">Link ID<span class="text-danger">*</span></label>
                                    </div>
                                    <div class="col-md-7">
                                        <input name="FCF_LINK_ID" id="FCF_LINK_ID" type="text"  onblur="linkValids(this.value);" class="form-control label-title-placeholder" placeholder="Link ID"/>
                                    </div>
                                </div>
                            </div>
                        </div>


                        <div class="row form-row-bottom">

                            <div class="col-md-6">
                                <div class="row form-group">
                                    <div class="col-md-5">
                                        <label class="label-title">DEPL / Fiber channel / L1 <span class="text-danger">*</span></label>
                                    </div>
                                    <div class="col-md-7">
                                        <select class="form-control label-title-placeholder" id="FCF_TYPE_OF_SER"  name="FCF_TYPE_OF_SER" required> 
                                            <option value="">Select </option>
                                            <option value="yes">Yes</option>
                                            <option value="no">No</option>
                                        </select>
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="row form-group">
                                    <div class="col-md-5">
                                        <label class="label-title">Port Handoff <span class="text-danger">*</span></label>
                                    </div>
                                    <div class="col-md-7">

                                        <select class="form-control label-title-placeholder" id="FCF_PORT_HANDOFF"  name="FCF_PORT_HANDOFF" required> 
                                            <option value="">Select</option>
                                            <option value="optical_ethernet">Optical Ethernet</option>
									        <option value="electrical_ethernet">Electrical Ethernet</option>  
                                        </select>
                                    </div>
                                </div>
                            </div>
                        </div>

                        
                        <div class="row form-row-bottom">

                            <div class="col-md-6">
                                <div class="row form-group">
                                    <div class="col-md-5">
                                        <label class="label-title">Order Status <span class="text-danger">*</span></label>
                                    </div>
                                    <div class="col-md-7">
                                        <select class="form-control label-title-placeholder" id="FCF_ORDER_STATUS"  name="FCF_ORDER_STATUS" required> 
                                            <option value="">Select </option>
                                            <option value="Firm">Firm</option>
                                            <option value="Priority-1">Priority-1</option>
                                            <option value="Priority-2">Priority-2</option>
                                            <option value="L1">L1</option>
                                            <option value="New-Link">New-Link</option>
                                            <option value="Upgrade">Upgrade</option>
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
                                        <label class="label-title">Address 2 </span></label>
                                    </div>
                                    <div class="col-md-7">
                                        <textarea id="FCF_ADDRESS2" name="FCF_ADDRESS2" class="form-control label-title-placeholder" placeholder="Building Name" type="text"  maxlength="240"></textarea>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="row form-row-bottom">
                            <div class="col-md-6">
                                <div class="row form-group">
                                    <div class="col-md-5">
                                        <label class="label-title">Address 3 <span class="text-danger">*</span></label>
                                    </div>
                                    <div class="col-md-7">
                                        <textarea id="FCF_ADDRESS3" name="FCF_ADDRESS3" class="form-control label-title-placeholder" placeholder="Street Name and area name" type="text"  maxlength="240" required ></textarea>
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
                                        <label class="label-title">Local Contact Number #2 <span class="text-danger">*</span></label>
                                    </div>
                                    <div class="col-md-7">
                                    <input  maxlength="10" id="FCF_PHONE2" placeholder="Contact Number #2" class="form-control label-title-placeholder" name ="FCF_PHONE2" type="text" onkeypress="return isNumber(event)" required />
                                    </div>
                                </div>
                            </div>

                        </div> 

                        <div class="row form-row-bottom">

                             <div class="col-md-6">
                                <div class="row form-group">
                                    <div class="col-md-5">
                                        <label class="label-title">Landline Number with Std Code </label>
                                    </div>
                                    <div class="col-md-3">
                                    <input  maxlength="10" placeholder="Ex:044" class="form-control label-title-placeholder" id="FCF_STD_CODE" name ="FCF_STD_CODE" type="text" onkeypress="return isNumber(event)" />
                                    </div>
                                    <div class="col-md-4">
                                    <input  maxlength="10" id="FCF_LANDLINE_NO" placeholder="2898989" class="form-control label-title-placeholder" name ="FCF_LANDLINE_NO" type="text" onkeypress="return isNumber(event)" />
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

                            <div class="col-md-6">
                                <div class="row form-group">
                                <div class="col-md-5">
                                        <label class="label-title">Local loop BW <span class="text-danger">*</span></label>
                                    </div>
                                    <div class="col-md-4">
                                        <input  maxlength="8" name="FCF_LOCALLOOP_BW" id="FCF_LOCALLOOP_BW" type="text" class="form-control label-title-placeholder" placeholder="Local loop BW" onkeypress="return isNumber(event)" required />
                                    </div>

                                    <div class="col-md-3">
                                        <select id="FCF_LOCALLOOP_BW_TYPE" name="FCF_LOCALLOOP_BW_TYPE" class="form-control label-title-placeholder" required >
                                            <option value="">Select</option>
                                            <option value="Kbps">Kbps</option>
                                            <option value="Mbps">Mbps</option>
                                        </select>
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="row form-group">
                                <div class="col-md-5">
                                        <label class="label-title">Port Bandwidth <span class="text-danger">*</span></label>
                                    </div>
                                    <div class="col-md-4">
                                        <input  maxlength="8" name="FCF_PORT_BW" id="FCF_PORT_BW" type="text" class="form-control label-title-placeholder" placeholder="Port Bandwidth" onkeypress="return isNumber(event)" required />
                                    </div>

                                    <div class="col-md-3">
                                        <select id="FCF_PORT_BW_TYPE" name="FCF_PORT_BW_TYPE" class="form-control label-title-placeholder" required >
                                            <option value="">Select</option>
                                            <option value="Kbps">Kbps</option>
                                            <option value="Mbps">Mbps</option>
                                        </select>
                                    </div>
                                </div>
                            </div>
                        </div> 

                        <div class="row form-row-bottom">

                            <div class="col-md-6">
                                <div class="row form-group">
                                    <div class="col-md-5">
                                        <label class="label-title">Interface <span class="text-danger">*</span></label>
                                    </div>
                                    <div class="col-md-7">
                                        <select class="form-control label-title-placeholder" id="FCF_INTERFACE_OUTPUT"  name="FCF_INTERFACE_OUTPUT" required > 
                                            <option value="">Select </option>
                                            <option value="G.703">G.703</option>
                                            <option value="V.35">V.35</option>
                                            <option value="Ethernet">Ethernet</option>
                                            <option value="Fiber-Optical">Fiber-Optical</option>
                                            <option value="Fiber-Electrical">Fiber-Electrical</option>
                                            <option value="Any of the above">Any of the above</option>
                                        </select>
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="row form-group">
                                <div class="col-md-5">
                                        <label class="label-title">Customer Side - Building Height </label>
                                    </div>
                                    <div class="col-md-7">
                                    <input type="text" id="FCF_BUILD_HEIGHT" id="FCF_BUILD_HEIGHT" name="FCF_BUILD_HEIGHT" class="form-control label-title-placeholder" placeholder="Customer Side - Building Height">
                                    </div>
                                </div>
                            </div>
                        </div> 

                        <div class="row form-row-bottom">

                            <div class="col-md-6">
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
                            </div>

                            <div class="col-md-6">
                                <div class="row form-group">
                                <div class="col-md-5">
                                        <label class="label-title">Latitude </label>
                                    </div>
                                    <div class="col-md-7">
                                        <input type="text" class="form-control label-title-placeholder" placeholder="Latitude" id="FCF_LATITUDE" name="FCF_LATITUDE">
                                    </div>
                                </div>
                            </div>
                        </div> 

                        <div class="row form-row-bottom">
                            <div class="col-md-6">
                                <div class="row form-group">
                                    <div class="col-md-5">
                                        <label class="label-title">Longitude </label>
                                    </div>
                                    <div class="col-md-7">
                                        <input id="FCF_LONGITUDE" name="FCF_LONGITUDE" type="text" class="form-control label-title-placeholder" placeholder="Longitude">
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="row form-group">
                                <div class="col-md-5">
                                        <label class="label-title">Has this person been informed by HO about feasibility study?<span class="text-danger">*</span> </label>
                                    </div>
                                    <div class="col-md-7">
                                        <select class="form-control label-title-placeholder" id="FCF_FEASIBLITY_STUDY"  name="FCF_FEASIBLITY_STUDY" onchange="show_hide_spoken_fields(this.value);" required > 
                                            <option value="">Select </option>
                                            <option value="No">No</option>
                                            <option value="Yes">Yes</option>
                                        </select>
                                    </div>
                                </div>
                            </div>
                        </div>                         

                        <div class="row form-row-bottom ">
                            <div class="col-md-6 spoken-field" style="display:none">
                                <div class="row form-group">
                                    <div class="col-md-5">
                                        <label class="label-title">Spoken Person Name </label>
                                    </div>
                                    <div class="col-md-7">
                                    <input  id="FCF_SPOKEN_NAME" name="FCF_SPOKEN_NAME" placeholder="Spoken Person Name" class="form-control label-title-placeholder" type="text" />
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6 spoken-field" style="display:none">
                                <div class="row form-group">
                                <div class="col-md-5">
                                        <label class="label-title">Spoken Contact No</label>
                                    </div>
                                    <div class="col-md-7">
                                        <input maxlength="10" name="FCF_SPOKEN_CONTNO" placeholder="Spoken Contact No" id="FCF_SPOKEN_CONTNO" type="text" class="form-control label-title-placeholder" onkeypress="return isNumber(event)" />
                                    </div>
                                </div>
                            </div>
                        </div>  
                        
                        <div class="row form-row-bottom">
                            <div class="col-md-6 spoken-field" style="display:none">
                                <div class="row form-group">
                                    <div class="col-md-5">
                                        <label class="label-title">Spoken Date </label>
                                    </div>
                                    <div class="col-md-7">
                                        <input  ng-model="FCF_SPOKEN_DATE" name="FCF_SPOKEN_DATE" placeholder="Spoken Date" class="datepicker form-control label-title-placeholder" type="text" /></p>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <hr>
                        <div class="row form-row-bottom">

                            <div class="col-md-5">
                                <div class="row form-group">
                                    <div class="col-md-8">   
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="row form-group">
                            
                                    <div class="col-md-5">
                                        <button type="button" class="btn btn-secondary button-style" id="sub_but" onclick="customer_submit();">Submit</button>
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



