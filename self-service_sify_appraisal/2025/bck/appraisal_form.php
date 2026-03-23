<?php
session_start();
########################################################################################
# ORGANIZATION : SIFY TECHNOLOGIES LIMITED
# DEVELOPED BY : Ayyanarappan T
# DATE		   : 05 - JUNE - 2023
# DESCRIPTION  : Customer Feasibility Form
# MODULE NAME  : Customer Feasibility
########################################################################################

include("common/header.php");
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
                    <form id="appraisalform" role="form" data-parsley-validate="">
                        <input type="hidden" value="appraisal_csv" name="action"/>
                        <input type="hidden" value="April <?= date("Y",strtotime("-1 year"));?>" name="app_from_pp"/>
                        <input type="hidden" value="March <?= date("Y"); ?>" name="app_to_pp"/>
                        <!-- <div class="controls"> -->
                        <div class="navbar navbar-expand-lg navbar-dark form-header" style="margin-top: 10px;margin-bottom: 15px;width: 1030px;margin-left: 14px;"><b>Appraisal Form</b>
                        <a href="appraisal_list.php?emp_id=<?php echo $_SESSION['empid']; ?>" class="btn btn-primary add-button" style="margin-left: 800px;"><b>Back</b></a>
                        </div>
                        <div class="row form-row-bottom">

                            <div class="col-md-12 linkid-field">
                                <div class="row form-group">

                                    <div class="col-md-3">
                                        <label class="label-title" style="margin-left: 100px;">Upload Type<span class="text-danger">*</span></label>
                                    </div>

                                    <div class="col-md-7">
                                         <div class="btn-group" role="group" aria-label="Basic radio toggle button group" style="margin-bottom:15px;">

                                            <input type="radio" class="btn-check" name="upload_type" id="upload_type4" autocomplete="off" value="1" checked onclick="addattr_date_field(this.value);">
                                            <label class="btn btn-outline-secondary upload-type" for="upload_type4">Appraisal Data</label>

                                            <input type="radio" class="btn-check" name="upload_type" id="upload_type1" autocomplete="off"  value="2" onclick="addattr_date_field(this.value);">
                                            <label class="btn btn-outline-secondary upload-type" for="upload_type1">Emp ID Master</label>

                                            <input type="radio" class="btn-check" name="upload_type" id="upload_type2" autocomplete="off" value="3" onclick="addattr_date_field(this.value);">
                                            <label class="btn btn-outline-secondary upload-type" for="upload_type2">Designation Master</label>

                                            <input type="radio" class="btn-check" name="upload_type" id="upload_type3" autocomplete="off" value="4" onclick="addattr_date_field(this.value);">
                                            <label class="btn btn-outline-secondary upload-type" for="upload_type3">Grade Master</label>

                                            
                                        </div>
                                    </div>
                                </div>

                                <div class="row form-group">

                                    <div class="col-md-3">
                                        <label class="label-title" style="margin-left: 100px;">Effect From Date<span id="effect_date_label" class="text-danger">*</span></label>
                                    </div>
                                   
                                    <div class="col-md-7">
                                        <input name="app_effect_date" id="app_effect_date" type="date" class="form-control " placeholder=""   style="margin-bottom: 13px;"/>
                                    </div>
                                </div>

                                <div class="row form-group">

                                    <div class="col-md-3">
                                        <label class="label-title" style="margin-left: 100px;">Upload File<span class="text-danger">*</span></label>
                                    </div>

                                    <div class="col-md-7">
                                        <input name="upload_file" id="upload_file" type="file" class="form-control " placeholder="" required />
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
                            
                                    <div class="col-md-8" style="margin-left: 70px;">
                                       
                                        <button type="button" class="btn btn-secondary button-style add-button" id="sub_but" onclick="appraisalformfunc();">Upload</button>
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

<?php include("common/footer.php"); ?>    

<script>

function appraisalformfunc(){
    var isvalidate = $('#appraisalform').parsley().validate();
    if(isvalidate){
        var formElem = $("#appraisalform");
        var formdata = new FormData(formElem[0]);
        $('#loading').show();
        $.ajax({
            type: 'POST',
            url: 'sifyappraisal_bulk.php',
            dataType: 'json',
            processData: false,
            contentType: false,
            data: formdata,
            success: function(data){
                $('#loading').hide();
                if(data.statuscode==210){
                    alert(data.msg+'\n\n'+data.totalrows);
                    $('#appraisalform')[0].reset();
                }else if(data.statuscode==200){
                    alert(data.msg);
                    $('#appraisalform')[0].reset();
                }else if(data.status==202){
                    $("#error-log").html(data.error_html);
                    $('#exampleModalCenter').modal('show');
                    $('#appraisalform')[0].reset();
                }else{
                    alert(data.err_msg);
                    $('#appraisalform')[0].reset();
                }
            }
        });

    }

}
addattr_date_field(1);
function addattr_date_field(val){
    if(val == 1){
        $("#app_effect_date"). attr("required", true);
        $("#effect_date_label").addClass("text-danger");
        $("#effect_date_label").text("*");
    }else{
        $("#app_effect_date"). attr("required", false);
        $("#effect_date_label").removeClass("text-danger");
        $("#effect_date_label").text("");
    }
}
</script>

</body>
</html>



