<div style="margin-bottom:70px;"></div>
    <!-- Footer -->
    <footer class="bg-primary text-center text-white fixed-bottom">
        <!-- Copyright -->
        <div class="text-center p-3" style="background-color: #606a74;">
            Copyright ©2010. Sify Technologies Limited. All rights reserved.
        </div>
        <!-- Copyright -->
    </footer>
    <!-- Footer -->

    <script src="includes/js/jquery.min.js"></script>
    <script src="includes/js/bootstrap.bundle.min.js"></script>
    <script src="includes/js/new_jquery-ui.js" ></script>
    <script src="includes/js/parsley.min.js"></script>

    <script type="text/javascript" src="includes/js/jquery.tokeninput.js"></script>

    <!-- <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.2.1/jquery.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://ajax.googleapis.com/ajax/libs/jqueryui/1.12.1/jquery-ui.min.js" ></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/parsley.js/2.9.2/parsley.min.js"></script> -->

<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.3.6/js/dataTables.buttons.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.1.3/jszip.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.3.6/js/buttons.html5.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/pdfmake.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/vfs_fonts.js"></script>


<!-- <script src="https://cdn.datatables.net/1.13.4/js/dataTables.bootstrap5.min.js"></script> -->


    <script type="text/javascript">
var sessionId = $("#sessionId").val();
var party_name = $("#customer_name").val();
jQuery("#FCF_LINK_ID").tokenInput("customer_feas_action.php?vAction=auto_search&party_name=" +btoa(party_name)+"&sessionId="+sessionId,
{
    tokenLimit: 1,
    minChars: 2,
    propertyToSearch: "LABEL",
    queryParam: "term",
    tokenValue: "LABEL",
    resultsFormatter:
            function (item) {
                return "<li>" + item.CITY+'-'+ item.LINK_ID+'-'+item.POSTAL_CODE+ "</li>";
            },
    tokenFormatter:
            function (item) {
                return "<li>" + item.CITY+'-'+ item.LINK_ID+'-'+item.POSTAL_CODE+ "</li>";
            },
    onAdd:
            function (item)
            {
                $("#FCFLINK_ID").val(item.LINK_ID);
                linkValids(item.LINK_ID);

            },
    onDelete:
            function ()
            {
            //     jQuery("#party_no").val("");
            //     jQuery("#cust_name").val("");
            //     $("#is_partner").val("");
            //    // jQuery("#party_no").loadOppertunity_no();

            }

});    

    $( document ).ready(function() {
        var width = $(window).width();
        $(".dataTables_wrapper").css('width',(width-66));
        $("#token-input-FCF_LINK_ID").addClass('form-control label-title-placeholder');
        var party_name = $("#customer_name").val();
        $('#loading').hide();

        // $(".datepicker").datepicker(
        //     {dateFormat: 'dd-M-yy', changeMonth: true, changeYear: true, maxDate: 0}
        // );

        // $(function() {
        //     $("#FCF_LINK_ID").autocomplete({
        //         source: "customer_feas_action.php?vAction=auto_search&party_name=" +btoa(party_name),
        //         select: function( event, ui ) {
        //             //event.preventDefault();
        //             $("#FCF_LINK_ID").val(ui.item.linkid);
                    
        //         }
                
        //     });
            
        // });

    });

        function getCityFunc(state,city){
            $('#loading').show();
            var sessionId = $("#sessionId").val();
            $.ajax({

                url : "customer_feas_action.php",
                type : "POST",
                dataType : "json",
                data : "vAction=getstate&selState="+state+"&city_name="+city+"&sessionId="+sessionId,
                success : function(response){
                    $('#loading').hide();
                    $("#FCF_CITY").html(response.html_city);
                }

            });
        }

        function isNumber(evt) {
            evt = (evt) ? evt : window.event;
            var charCode = (evt.which) ? evt.which : evt.keyCode;
            if (charCode > 31 && (charCode < 48 || charCode > 57)) {
                return false;
            }
            return true;
	    }

        function isNumberwithdot(evt) {
            evt = (evt) ? evt : window.event;
            var charCode = (evt.which) ? evt.which : evt.keyCode;
            //alert(charCode);
            if (charCode > 31 && (charCode < 48 || charCode > 57)) {
                if(charCode == 46){
                    return true;
                }else{
                    return false;
                }
                
            }
            return true;
	    }

        

        function pinValid() { 
            var pincode = $("#FCF_PIN").val();		
            var state   = $("#FCF_STATE").val();
            var sessionId = $("#sessionId").val();
            if(pincode !='')
            {
                var offnetchk='';
                if (offnetchk) {
                    var llchk = "Y";
                } else {
                    var llchk = "N";
                }
                $('#loading').show();
                $.ajax({
                    type: 'POST',
                    url: 'customer_feas_action.php',
                    dataType : 'json',
                    data: 'vAction=PIN&pincode=' + pincode + '&llchked=' + llchk + '&state=' + encodeURIComponent(state)+"&sessionId="+sessionId,
                    success :function (data) {
                        $('#loading').hide();
                        if (data.status == '1') {
                        } else if (data.status == '0') {
                            $("#FCF_PIN").val('');
                            alert("Invalid Pincode");
                        }
                    }
                });
            }
        }

        function show_hide_linkId_field(val){
            if(val == 'New-Link' || val == ''){
                $(".linkid-field").css("display","none");
                $("#FCF_LINK_ID").removeAttr("required");
            }else{
                $(".linkid-field").css("display","block");
                //$("#token-input-FCF_LINK_ID").attr("required", "true");
            }

            if(val == 'New-Link' || val == 'Shift'){
                $("#new_bandwidth").css("display","none");
                $("#FCF_NEW_BW").removeAttr("required");
            }else{
                $("#new_bandwidth").css("display","block");
                $("#FCF_NEW_BW").attr("required", "true");
            }
        }

        function show_hide_spoken_fields(val){
            if(val == 'No' || val == ''){
                $(".spoken-field").css("display","none");
            }else if(val == 'Yes'){
                $(".spoken-field").css("display","block");
            }
        }

        function linkValids(link_id){
            var party_name = $("#customer_name").val();
			var customer_code = $("#customer_number").val();
            var sessionId = $("#sessionId").val();
            if(link_id !="" && party_name !=""){
                $('#loading').show();
                $.ajax({
                    type: 'POST',
                    url: 'customer_feas_action.php',
                    dataType : 'json',
                    data: 'vAction=Check_linkid&link_id=' + link_id + "&party_name=" +btoa(party_name)+ "&customer_code=" +customer_code+"&sessionId="+sessionId,
                    success :function (data) {
                        $('#loading').hide();
                        if (data.status == "Invalid") {
                            alert("Enter Valid Link Id.");
                            $("#FCF_LINK_ID").val('');
                            $("#FCF_ADDRESS1").val('');
                            $("#FCF_ADDRESS2").val('');
                            $("#FCF_ADDRESS3").val('');
                            $("#FCF_PIN").val('');
                            $("#FCF_PORT_BW").val('');
                            $("#FCF_PORT_BW_TYPE").val('');
                            return false;
                        } else {
                            
                            $("#FCF_ADDRESS1").val(data.address1);
                            $("#FCF_ADDRESS2").val(data.address2);
                            $("#FCF_ADDRESS3").val(data.address3);
                            $('#FCF_STATE').val(data.state); //.trigger('change');
                            getCityFunc(data.state,data.city);
                            $('#FCF_CITY').val(data.city); //.trigger('change');
                            //document.getElementById("FCF_CITY").value = data.city; 
                            $("#FCF_PIN").val(data.postal);
                            $("#FCF_PORT_BW").val(data.p_bw);
                            $("#FCF_PORT_BW_TYPE").val(data.p_bw_uom);
                            $("#existing_port_bw").val(data.p_bw);
                            $("#existing_port_bw_uom").val(data.p_bw_uom);
                        }
                    }
                });
            }
        }  
        
    function customer_submit(){
        var valdate = $('#customer-details-form').parsley().validate();
        if(valdate){
            var formdata=new FormData(document.getElementById('customer-details-form'));
            $('#loading').show();
            $.ajax({

                url: "customer_feas_action.php",
                type: 'POST',
                data: formdata,
                dataType: 'json',
                cache:false,
                contentType: false,
                processData: false,
                success: function (response)
                {
                    $('#loading').hide();
                    if(response.status==200){
                        alert(response.msg+'\n\n Feasibility ID is : '+response.feas_id);
                        //location.reload();
                        window.location.href = "customer_feas_list.php?sessionId="+response.sessionId;
                    }else if(response.status==201){
                        alert(response.msg);
                    }

                }

            });

        }
    } 
    
    
function maxlimit(number){
    var lastmile_type = $("#LastMile_Type").val();
    if(number > 12 && lastmile_type == 'Wireless'){
        alert('Wireless maximum deliverable bandwidth up to 12 Mbps');
        $("#FCF_NEW_BW").val("");
    }else if(number > 12 && lastmile_type == 'Both'){
        alert('Wireless maximum deliverable bandwidth up to 12 Mbps');
    }
}

function lastmailefunc(lastmile_type){
    if(lastmile_type == 'Wireless'){
        $(".fiber-fields").hide();
    }else{
        $(".fiber-fields").show();
    }

    var new_bandwith = $("#FCF_NEW_BW").val();
    //alert(new_bandwith); 
    if(new_bandwith!=''){
        if(new_bandwith > 12 && lastmile_type == 'Wireless'){
            alert('Wireless maximum deliverable bandwidth up to 12 Mbps');
            $("#FCF_NEW_BW").val("");
        }else if(new_bandwith > 12 && lastmile_type == 'Both'){
            alert('Wireless maximum deliverable bandwidth up to 12 Mbps');
        }
    }

}

</script>