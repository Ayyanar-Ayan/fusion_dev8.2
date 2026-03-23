<?php
############################################################################
# ORGANIZATION : SIFY TECHNOLOGIES LIMITED
# DEVELOPED BY : Manikandan R
# DATE         : May - 28TH 2016
# DESCRIPTION  : CPQ (Upload Customer Address)
# UPDATED BY   : Manikandan R
# UPDATED ON   : May - 28TH 2016
#######################################

include_once("../common.php");
CPQPAGE::ShowHeader('CPQ - Upload customer address.');
CPQPAGE::Initialize();
$Data = isset($_REQUEST["data"]) ? (base64_decode($_REQUEST["data"])) : "";
$CPQ_FLOW = new CPQ_FLOW();
$vas_type = $CPQ_FLOW->VatType(); 
?>
<style>
    .req{
        color:red;
    }
</style>
<div id="container">  
    <div class="comments">
        <div class="odd">
            <h1 class="head-title"><i class="glyphicon glyphicon-cloud-upload"></i> VAS - Upload Address </h1>
        </div>
<!--        <div class="odd" align="right">
            <span class="req">*</span> - Mandatory Fields
        </div>-->
<div class="clearfix"></div>
        <div class="row">
            <div class="col-md-6">
                <form name="bulk_upload" id="bulk_upload" enctype="multipart/form-data" target="uploadWindow" action="uploadAddressProcessTest.php" method="POST">
                    <table align="center" class="table-bordered" cellpadding="0" cellspacing="0" border="0" width="100%">
                        <tr><th colspan="2" class="text-center">Address Upload</th></tr>
                        <tr>
                            <td width="25%" valign="top">Customer Name<span class="req">*</span></td>
                            <td width="75%" valign="top">
                                <input id="CUSTOMER_NAME_search" class=" form-control" type="text" name="cust_name" placeholder="Start typing Customer Name .." maxlength="15">
                                <span class="text-warning hidden" id="not_found">Please enter at least characters of customer name</span>
                            </td>    
                        </tr> 
                        <tr>
                            <td width="25%" valign="top">Opportunity ID<span class="req">*</span></td>
                            <td width="75%" valign="top">
                                <select id="oppo_id" name="oppo_id" class="nostyle" style="width:400px;">
                                    <option value="">Select </option>
                                </select>
                            </td>    
                        </tr> 
                        
                        <tr>
                            <td width="25%" valign="top">VAS Type<span class="req">*</span></td>
                            <td width="75%" valign="top">
                                <label class="links-hide"><input  type="radio" name="vas_type" id="" value="sify" checked="checked">  Sify Link</label>
                                &nbsp; &nbsp; <label><input  type="radio" name="vas_type" id="" value="Nonsify">  Non Sify Link</label>
								
								&nbsp; &nbsp; <label class="links-hide"><input  type="radio" name="vas_type" id="" value="Newsify">  New Sify Link</label>
                                &nbsp; &nbsp;  <a href="#" class="bolder" id="downloadCsv"><i class="glyphicon glyphicon-download-alt"></i> Download Format</a>
                                &nbsp; &nbsp; <div class="dropdown" style="display:inline-block;" >
                                    <a class="btn btn-sify btn-sm dropdown-toggle" type="button" data-toggle="dropdown" data-hover="dropdown">
                                        VAS Types <span class="caret"></span>
                                    </a>
                                    <ul class="dropdown-menu" style="margin:0px;">
                                        <?php 
                                        foreach($vas_type as $k)
                                        {?>
                                        <li><a href="#" onclick ="Change_links('<?php echo $k; ?>');"><?php echo $k; ?></a></li>
                                        <?php } ?>                                         
                                    </ul>
                                </div>
                            </td>
                        </tr>
						 <tr>
                            <td width="25%" valign="top">Address File<span class="req">*</span></td>
                            <td width="75%" valign="top">
                                <input  type="file" name="bulk_upload_file" id="bulk_upload_file" value="" style="width: 400px;">
                            </td>
                         </tr>
                        <tr>
                            <td colspan="2">
                                <div class=" text-center">
                                    <button class="btn" type="submit" id="submit_btn" name="submit" value="Submit">
                                        <i class="glyphicon glyphicon-upload"></i>&nbsp; <span>Upload</span>
                                    </button>
                                </div>
                            </td>
                        </tr>
                        
                    </table>
                    <input type="hidden" name="PARTY_NUMBER" id="party_no">
                    <input type="hidden" name="is_partner" id="is_partner">
                    <input type="hidden" id="cust_name">
                </form>
            </div>
            <div class="col-md-6 StatusWindow" style="display:none;">
                <table class="FormTable progTable" width="650px" border='0' align='center'>
                    <tr>
                        <th class="text-center" colspan="4" >Upload Status</th>
                    </tr>
                    <tr  >
                        <td width="15%" class="boldgreen"><span>File Name:</span></td>
                        <td class="FN" width="35%">-</td>
                        <td width="20%" class="boldgreen"><span>Total No Records:</span></td>
                        <td class="TNR" width="30%">0</td>
                    </tr>
                    <tr >
                        <td class="boldgreen"><span>Pending:</span></td>
                        <td class="TP">0</td>
                        <td class="boldgreen"><span>Completed:</span></td>
                        <td class="TC">0</td>
                    </tr>
                    <tr >
                        <td class="boldgreen"><span class="">Success:</span></td>
                        <td class="TS success bolder">0</td>
                        <td class="boldgreen"><span class="">Error:</span></td>
                        <td class="TE error bolder">0</td>
                    </tr>
                    <tr >
                        <td class="boldgreen"><span>Status:</span></td>
                        <td class="STATUS bolder">Uploading..</td>
                        <td   colspan="2">
                            <div id="progress" style="width:80%;border:1px solid #ccc;height: 20px; float: left">
                                <div class="IProgress">&nbsp;</div></div>
                            <span class="IProgress"></span> </td>            
                    </tr>
    <!--                    <tr class=" downloadData"  >
                        <td>Download</td>
                        <td colspan="3" align="center" class="bolder error "><a href="linkrevivalProcess.php?action=download" class="hidden">Download CSV</a></td>
                    </tr>-->
                </table>
            </div>
        </div>
        <div class="row StatusWindow" id="Details" style="display:none;">
            <div class="col-md-12">
                <div class="row">
                    <div class="col-md-6"><p class=""><b>Customer Name:</b> <span class="customer_name"></span></p></div>
                    <div class="col-md-3"><p class=""><b>Batch  Id:</b> <span class="batch_id"></span></p></div>
                    <div class="col-md-3 text-right"><button type="button" id="create_group" value="Create Group" class="btn btn-sm btn-danger disabled"><i class="glyphicon glyphicon-plus-sign"></i> Create Group</button></div>
                    <input type="hidden" id="g_batch_id" name="g_batch_id" class=""> 
                    <input type="hidden" id="g_party_no" name="g_party_no">
                    <input type="hidden" id="g_hash_key" name="g_hash_key">
                    <input type="hidden" id="g_data" name="g_data">
                </div>
                <table id="CSVTABLE" class="FormTable progTable " width="750px" border='0' align='center'>
                    <thead>
                        <tr> 
                            <th width="12%">Link Id</th> 
                            <th width="16">Address 1</th>
                            <th width="15">Address 2 </th>
                            <th width="15">Address 3 </th>
                            <th width="12%">City </th>
					   <th width="12%">State </th>
                            <th width="11%">Pincode</th>
                            <th width="8%">Vas Type</th>
                            <th  width="14%">STATUS</th>
                        </tr> 
                    </thead>
                    <tbody>

                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
<iframe name="uploadWindow" id="uploadWindow"  style="display:none;"></iframe>
<script type="text/javascript">
function Change_links(val){
    
	if(val=='OTHER-ISP'){
		$(".links-hide").hide();
	}
	else{
		$(".links-hide").show();
	}
	
}
    var toLowerCase = function (obj) {
        var output = {};
        for (i in obj) {
            if (Object.prototype.toString.apply(obj[i]) === '[object Object]') {
                output[i.toLowerCase()] = toLowerCase(obj[i]);
            } else {
                output[i.toLowerCase()] = obj[i];
            }
        }
        return output;
    };
    jQuery(function () {
        var cache = {};        
        jQuery("#CUSTOMER_NAME_search").tokenInput("ajax.php?autoSuggest=yes",
        {
            tokenLimit: 1,
            minChars:2,
            propertyToSearch:"LABEL",
            queryParam:"term",
            tokenValue:"LABEL",
            resultsFormatter: 
                    function(item){ 
                    if(item.IS_PARTNER == 'Y')
                    {
                        return "<li>" + item.LABEL+ "(Partner) ("+item.PARTY_NUMBER+")</li>";
                    }else
                    {
                        return "<li>" + item.LABEL+ " ("+item.PARTY_NUMBER+")</li>";
                    }
                            
                    },
            tokenFormatter: 
                    function(item) {if(item.IS_PARTNER == 'Y')
                    {
                        return "<li>" + item.LABEL+ "(Partner) ("+item.PARTY_NUMBER+")</li>";
                    }else
                    {
                        return "<li>" + item.LABEL+ " ("+item.PARTY_NUMBER+")</li>";
                    }},
            onAdd:
            function(item)
            {
                jQuery("#party_no").val(item.PARTY_NUMBER);
                jQuery("#cust_name").val(item.LABEL);
                $("#is_partner").val(item.IS_PARTNER)
                jQuery("#party_no").loadOppertunity();
                
            },
            onDelete:
            function()
            {
                jQuery("#party_no").val("");
                jQuery("#cust_name").val("");
                $("#is_partner").val("");
                jQuery("#party_no").loadOppertunity();
                
            }        
            
        });
        $.fn.loadOppertunity = function ()
        {
            var Customer = $(this);
            var oppo_id = $("#oppo_id");
            if(Customer.val()=="")
            {
                $("option[value!='']",oppo_id).remove();
            }else
            {
                $("#pageloader").show();
                $(".site-tagline",$("#pageloader")).text("Fetching Opportunity.. Please Wait.");
                $("option[value!='']",oppo_id).val('');
                $("option[value!='']",oppo_id).remove();
                var IsPartner = $("#is_partner").val();
                var CustomerVal = Customer.val();
                if(IsPartner == 'Y')
                {
                    CustomerVal = $("#cust_name").val();
                }
                $.ajax({
                    type: 'POST',
                    url: 'customer.php',
                    data: {"type":"oppertunity","IS_PARTNER":IsPartner,"customer":CustomerVal},
                    dataType: "JSON",
                    success: function(data){
                        $("#pageloader").hide();
                        $.each(data,function(k,y)
                        {
                            if(y["OPPO_ID"] !="")
                            {
                                oppo_id.append("<option value = '"+y["OPPO_ID"]+"'>"+y["OPPO_ID"]+"</option>");
                            }
                        });      
                        oppo_id.focus();
                    },
                    error: function(xhr, textStatus, error){
                        $("#pageloader").hide();
                        alert("Request Error. Kindly remove the Customer and try agian");
//                        console.log(xhr.statusText);
//                        console.log(textStatus);
//                        console.log(error);
                    }
                  });
//                $.post("customer.php",{"type":"oppertunity","IS_PARTNER":IsPartner,"customer":CustomerVal},function(data){
//                    $.each(data,function(k,y)
//                    {
//                        if(y["OPPO_ID"] !="")
//                        {
//                            oppo_id.append("<option value = '"+y["OPPO_ID"]+"'>"+y["OPPO_ID"]+"</option>");
//                        }
//                    });                    
//                    $("#pageloader").hide();
//                    oppo_id.focus();
//                }, "json");
            }
        } 
    });
    jQuery(function () {
        jQuery(".datepicker").datepicker(
                {dateFormat: 'dd-M-y', changeMonth: true, changeYear: true, maxDate: 0}
        );
    });
    jQuery('#submit_btn').bind('click', function (e) {
        if($(this).hasClass("disabled")){return ""; }
        var data = {};
        var final_obj = {};
        data.party_no = jQuery('#party_no');
        data.cust_name = jQuery('#CUSTOMER_NAME_search');
        data.oppo_id = jQuery('#oppo_id');
        data.oppo_status = jQuery('input[name="oppo_status"]:checked');
        data.feas_raised_from = jQuery('input[name="feas_raised_from"]');
        data.feas_raised_to = jQuery('input[name="feas_raised_to"]');
        var res = false;
        if (jQuery.trim(data.cust_name.val()) == '' || jQuery.trim(data.party_no.val()) == '') {
            alert('Customer Name cannot be blank');
            data.party_no.focus();
            res = false;
        } else if (jQuery.trim(data.oppo_id.val()) == '') {
            alert('Opportunity ID cannot be blank');
            data.oppo_id.focus();
            res = false;
        }  else {
            res = false;
            jQuery.each(data, function (key, val) {
                final_obj[key] = val.val();
            });
            data.cust_name = jQuery('#cust_name');
           
            jQuery('#submit_btn span').html('Uploading...');
            $('#bulk_upload').submit();            
            return true;
            //window.location = 'cust_feas_result.php?data=' + window.btoa(JSON.stringify(final_obj));
        }
        return res;
    }); 
    jQuery("#CUSTOMER_NAME_search").keypress(function (evt) {
        var myval = jQuery(this);
        setTimeout(function () {
            myval.val(myval.val().replace(/[^a-zA-Z0-9 _.,-]/g, ''));
        }, 100);
    });
    $("#downloadCsv").click(function(){
        var url= 'sample_non_sify_link.csv';
        if($("input[name='vas_type']:checked").val() == "sify")
        {
            url = "sampleAddress_sify.csv";
        } else if($("input[name='vas_type']:checked").val() == "Newsify"){
			url = "sample_sify_new_link.csv";
        }
        document.location= url;
    });
    jQuery("#oppo_id").keypress(function (evt) {
        var myval = jQuery(this);
        setTimeout(function () {
            myval.val(myval.val().replace(/[^0-9]/g, ''));
        }, 100);
    });
    var Iprocess = 0;
    var Oprocess = 0;
    var Status = {"FN":"-","TNR":0,"TC":0,"TP":0,"TS":0,"TE":0,"TC":0,"STATUS":'Uploading..',"IProgress":"0%" };
    function UStatus(s)
    {
        if($("div.StatusWindow").is(":hidden"))
        {
            $("div.StatusWindow").slideDown();
        }
        $.each(s,function(k,y){
            
            if(k == "IProgress")
            {
               $("div."+k).css("width",y);
               $("span."+k).text(y);
            }else if(k == "g_batch_id" || k == "g_hash_key" || k == "g_party_no" || k == "g_data" )
            {
                $("#"+k).val(y);
            }else
            {
                $("."+k).text(y);
            }
        });            
    }
    function pushData(data)
    {   console.log(data);
        var htm = "<tr class='";
        if(data.is_error == 1) 
        {
            htm += " error ";
        } 
        htm += "' ><td>"+data.link_id+"</td><td>"+data.address1+"</td><td>"+data.address2+"</td><td>"+data.address3+"</td><td>"+data.city+"</td><td>"+data.state+"</td><td>"+data.pincode+"</td><td>"+data.vas_type+"</td><td";
        if(data.is_error != 1) 
        {
            htm += " class='success' ";
        }
        htm += " >"+data.msg+"</td></tr>";
        $("table#CSVTABLE tbody").append(htm);
    }
    jQuery(document).ready(function() {
        var myVar;
        jQuery('#bulk_upload').submit(function() {
            var filename = jQuery('#bulk_upload_file').val();
            if (getExt(filename) === 'csv') {
                jQuery('#submit_btn').addClass('disabled');
//                jQuery('#bulk_upload_submit').val("Please Wait...");
//                jQuery('#bulk_upload_submit').attr("disabled", "disabled");
                UStatus(Status);
                $("table#CSVTABLE tbody").html("");
                //$("tr.downloadData").hide();
                return true;
            } else {
                jQuery('#bulk_upload_file').val('');
                alert('Please upload CSV file only!');
                if($("div.StatusWindow").is(":visible"))
                {
                    $("div.StatusWindow").slideUp();
                }
                //$("tr.downloadData").hide();
                $("table#CSVTABLE tbody").html("");
                return false;
            }
            return false;
        });
        function getExt(filename) {
            return filename.split('.').pop();
        }        
        $('iframe#uploadWindow').load(function() { 
//            jQuery('#bulk_upload_submit').val("Upload");
//            jQuery('#bulk_upload_submit').removeAttr("disabled");
            //$("tr.downloadData").show();
            jQuery('#submit_btn').removeClass('disabled');
            jQuery('#submit_btn span').html('Upload');
            $("#create_group").removeClass("disabled");
            jQuery('#bulk_upload_file').val('');
        });
        $("#create_group").click(function(){
            $("#pageloader").show(); 
            $(".site-tagline",$("#pageloader")).text("Creating a reference id.. Please wait..");
            location.href = "batch_result.php?is_vas=Yes&hash_key=" + $("#g_hash_key").val() + '&batch_id=' + $("#g_batch_id").val() + '&fresh=' + $("#g_party_no").val() + '&data='+$("#g_data").val();
            $(this).attr('disabled', 'disabled').html('<i class="icon_loading"></i> Creating..');
            return false;
        }); 
    });
<?php
if ($Data != "") {
    ?>
        $(document).ready(function () {
            var dataObj = <?php echo $Data; ?>;
            if (!jQuery.isEmptyObject(dataObj))
            {
                jQuery('input[name="oppo_id"]').val(dataObj.oppo_id);
                jQuery('input[name="oppo_status"][value="' + dataObj.oppo_status + '"]').trigger("click");
                jQuery('input[name="feas_raised_from"]').val(dataObj.feas_raised_from);
                jQuery('input[name="feas_raised_to"]').val(dataObj.feas_raised_to);
                jQuery("#CUSTOMER_NAME_search").tokenInput("add", {"PARTY_NUMBER": dataObj.party_no, "LABEL": dataObj.cust_name});
            }
        });
<?php } ?>
</script>
<?php
CPQPAGE::ShowFooter();
?>