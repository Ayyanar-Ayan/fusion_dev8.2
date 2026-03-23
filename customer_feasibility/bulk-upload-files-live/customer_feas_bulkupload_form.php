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
// print_r($response); exit;
$customer_number = $response['customer_number'];
$query = "select distinct (upper(FUS_STATE) )FUS_STATE  from fus_city_state_region s 
where FUS_OTHER_COUN is null  and FUS_STATE is not null order by FUS_STATE asc ";
$stateList = DB::ExecuteQuery($query);


$cust_query = "select a.party_name,a.party_id,a.party_number,b.account_number from apps.hz_parties@fusion2sfa a , apps.HZ_CUST_ACCOUNTS_ALL@fusion2sfa b where b.party_id = a.party_id and b.account_number = '".$customer_number."' ";
$cust_rslt = DB::ExecuteQuery($cust_query);
$customer_name = $cust_rslt[0]['PARTY_NAME'];
//echo $customer_name; exit;

include("includes/header.php");
?>


<!--Modal -->

<div class="modal fade" id="exampleModalCenter" tabindex="-1" role="dialog" aria-labelledby="exampleModalCenterTitle" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLongTitle">Error Log</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body" id="error-log">
            
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary close" data-dismiss="modal">Close</button>
      </div>
    </div>
  </div>
</div>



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
                        <input type="hidden" name = "vAction" id = "vAction" value="feas_bulk_upload">

                        <input type="hidden" name = "hidden_state" id = "hidden_state" value="">
                        <input type="hidden" name = "hidden_city" id = "hidden_city" value="">
                        <input type="hidden" name = "hidden_existing_port_bw_type" id = "hidden_existing_port_bw_type" value="">    
                        
                        <!-- <div class="controls"> -->
                        <div class="navbar navbar-expand-lg navbar-dark form-header"><b>Feasibility Bulk Upload Form</b></div>

                        <div class="row form-row-bottom">
                            <div class="col-md-10">
                                <div class="row form-group">
                                    <div class="col-md-3">
                                        <label class="label-title" style="margin-left: 60px;">Upload File <span class="text-danger">*</span></label>
                                    </div>
                                    <div class="col-md-7">
                                        <input  class="form-control label-title-placeholder" name="FEAS_IMPORT_FILE" id="FEAS_IMPORT_FILE" type="FILE" required />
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
                                        <button type="button" class="btn btn-secondary button-style add-button" id="sub_but" onclick="bulk_upload();"><b>Submit</b></button>
                                        <a href="includes/feas_bulk_upload_sample.csv" class="btn btn-primary add-button" download ><b>Sample File <i class="fa fa-download" aria-hidden="true"></i></b></a>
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



