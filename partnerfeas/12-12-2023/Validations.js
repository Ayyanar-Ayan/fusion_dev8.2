$(document).ready(function() {
	
	$("#latitude").on("blur",function(){
//alert('latitude');
                var latval = jQuery(this).val();

                if(latval !="")

                {

                    if(latval == 0 || latval< 6 || latval > 40){

                        alert("Invalid Latitude value. Please enter the range of 6-40");

                        jQuery(this).val("");

                        jQuery(this).focus();

                    }

                     if(latval != 0){

                    var tmp = latval.split(".");

                        if (tmp[1].length < 3 || tmp[1].length > 9) {               

                            alert("Enter the range of 3-9 digits after decimal point");

                            jQuery(this).val("");

                            jQuery(this).focus();

                        }                 

                    if (parseInt(tmp[0])< 6 || parseInt(tmp[0]) > 40) {               

                            alert("Invalid Latitude value. Please enter the range of 6-40");

                        jQuery(this).val("");

                        jQuery(this).focus();

                        }

                    }

                }

            });
			$("#longitude").on("blur",function(){
//				alert('long');

                var latval = jQuery(this).val();

                if(latval !="")

                {

                   

                    if(latval == 0 || latval< 60 || latval > 97){

                        alert("Invalid Longitude value. Please enter the range of 60-97");

                        jQuery(this).val("");

                        jQuery(this).focus();

                    }

                    if(latval != 0){

                    var tmp = latval.split(".");

                        if (tmp[1].length < 3 || tmp[1].length > 9) {             

                            alert("Enter the range of 3-9 digits after decimal point");

                            jQuery(this).val("");

                           jQuery(this).focus();

                        }

                    if (parseInt(tmp[0])< 60 || parseInt(tmp[0]) > 97) {               

                            alert("Invalid Longitude value. Please enter the range of 60-97");

                        jQuery(this).val("");

                        jQuery(this).focus();

                    }

                }

                }

            });
    
	$("#btnSave").click(function(){
		//debugger;
		var count=0;
		$("#valiadtionmessage").html('');
		$("#valiadtionmessage").hide();
        $fStatus=$("#feasibilitystatus").children("option:selected").val();
		if($fStatus==''||$fStatus==null)
		{
			$("#valiadtionmessage").html("* Please select Feasibilty Status");
			$("#valiadtionmessage").show();
			$("#feasibilitystatus").css("border","solid 1px red");
			count=count+1;
		}
		else
		{
			
			 $mastheights=$("#mastheights").children("option:selected").val();
			  $masttype=$("#masttype").children("option:selected").val();
			   $FeasibileBy=$("#FeasibileBy").children("option:selected").val();
			   $deliverytime=$("#deliverytime").children("option:selected").val();
			   $fiberdistance=$("#fiberdistance").val();
			   $NonFeasibleReasons=$("#NonFeasibleReasons").val();
			     $Rejection=$("#Rejection").val();
				  $otc=$("input[name='otc']").val();
			$arc=$("input[name='arc']").val();
			if($fStatus=='Wireless Feasible' && $mastheights=='')
			{
				$("#valiadtionmessage").html("* Please select Mast Height");
			$("#valiadtionmessage").show();
			$("#mastheights").css("border","solid 1px red");
			count=count+1;
			}
			
			if($fStatus=='Wireless Feasible' && $masttype=='')
			{
				$("#valiadtionmessage").html($("#valiadtionmessage").html()+"<br/>"+"* Please select Mast Type");
			$("#valiadtionmessage").show();
			$("#masttype").css("border","solid 1px red");
			count=count+1;
			}
			if($fStatus=='Wireless Feasible' && $FeasibileBy=='')
			{
				$("#valiadtionmessage").html($("#valiadtionmessage").html()+"<br/>"+"* Please select Feasible By");
			$("#valiadtionmessage").show();
			$("#FeasibileBy").css("border","solid 1px red");
			count=count+1;
			}
			if($fStatus=='Wireless Feasible' && $otc=='')
			{
				$("#valiadtionmessage").html($("#valiadtionmessage").html()+"<br/>"+"* Please enter OTC amount");
			$("#valiadtionmessage").show();
			$("#otc").css("border","solid 1px red");
			count=count+1;
			}
			if($fStatus=='Wireless Feasible' && $arc=='')
			{
				$("#valiadtionmessage").html($("#valiadtionmessage").html()+"<br/>"+"* Please enter ARC amount");
			$("#valiadtionmessage").show();
			$("#arc").css("border","solid 1px red");
			count=count+1;
			}
			if($fStatus=='Wireless Feasible' || $fStatus=='Fiber Feasible')
			{
				if($deliverytime=='')
				{
				$("#valiadtionmessage").html($("#valiadtionmessage").html()+"<br/>"+"* Please select Delivery Time");
				$("#valiadtionmessage").show();
				$("#deliverytime").css("border","solid 1px red");
				count=count+1;
				}
				
			}
			if($fStatus=='Fiber Feasible' && $otc=='')
			{
				$("#valiadtionmessage").html($("#valiadtionmessage").html()+"<br/>"+"* Please enter OTC amount");
			$("#valiadtionmessage").show();
			$("#otc").css("border","solid 1px red");
			count=count+1;
			}
			if($fStatus=='Fiber Feasible' && $arc=='')
			{
				$("#valiadtionmessage").html($("#valiadtionmessage").html()+"<br/>"+"* Please enter ARC amount");
			$("#valiadtionmessage").show();
			$("#arc").css("border","solid 1px red");
			count=count+1;
			}
			
			if($fStatus=='Fiber Feasible' && $fiberdistance=='')
			{
				
			$("#valiadtionmessage").html($("#valiadtionmessage").html()+"<br/>"+"* Please select Fiber Distance");
			$("#valiadtionmessage").show();
			$("#fiberdistance").css("border","solid 1px red");
			count=count+1;
				
			}
			if($fStatus=='Not Feasible' && $NonFeasibleReasons=='')
			{
				
			$("#valiadtionmessage").html($("#valiadtionmessage").html()+"<br/>"+"* Please select Non Feasible Reason");
			$("#valiadtionmessage").show();
			$("#NonFeasibleReasons").css("border","solid 1px red");
			count=count+1;
				
			}
			
			if($fStatus=='Rejection' && $Rejection=='')
			{
				
			$("#valiadtionmessage").html($("#valiadtionmessage").html()+"<br/>"+"* Please select Rejection Reason");
			$("#valiadtionmessage").show();
			$("#Rejection").css("border","solid 1px red");
			count=count+1;
				
			}
			
		}
		if(count==0)
		{
			$.urlParam = function(name){
				var results = new RegExp('[\?&]' + name + '=([^&#]*)').exec(window.location.href);
				return results[1];
			}
			$fid=$.urlParam('fid');
			
			$vid=$('#dvProviderID').text();
			$cID=$("#dvCustID").text();
			$address=$("dvAddress").text();
			$mastheights=$("#mastheights").children("option:selected").val();
			$masttype=$("#masttype").children("option:selected").val();
			$FeasibileBy=$("#FeasibileBy").children("option:selected").val();
			$deliverytime=$("#deliverytime").children("option:selected").val();
			$fiberdistance=$("#fiberdistance").val();
			$NonFeasibleReasons=$("#NonFeasibleReasons").val();
			$Rejection=$("#Rejection").val();
			$otc=$("input[name='otc']").val();
			$arc=$("input[name='arc']").val();
			$remarks=$("#remarks").val();
			
			$latitude=$("input[name='latitude']").val();
			//alert($latitude);
			$longitude=$("input[name='longitude']").val();
//alert($longitude);	
//return false;
	$subprovider=$("#subprovider").val();
			$vendorcity='';
			//debugger;
			$createdon=$("#dvCreatedOn").text();
			//alert('submitted');
			var lmname = $("#lmname").val(); // Added by Ayyanar
			$("#pageloader").show();
			 $.post("UpdateFeasibilityStatus.php?fid="+$fid+"&vid="+$vid+"&cid="+$cID+"&address="+$address+"&mastheights="+$mastheights+"&masttype="+$masttype
			 +"&FeasibileBy="+$FeasibileBy+"&deliverytime="+$deliverytime+"&fiberdistance="+$fiberdistance+"&NonFeasibleReasons="+$NonFeasibleReasons
			 +"&Rejection="+$Rejection+"&otc="+$otc+"&arc="+$arc+"&remarks="+$remarks+"&latitude="+$latitude+"&longitude="+$longitude+"&subprovider="+$subprovider+"&fstatus="+$fStatus+"&vendorcity="+$vendorcity+"&createdon="+$createdon+"&lmname="+lmname,
				function(response) {
					//alert(response);
					//////////////////////////////// Added By Ayyanar //////////////

					if($fStatus=='Wireless Feasible' || $fStatus=='Fiber Feasible'){
						setTimeout(function () {
							window.location.href="/partnerfeas/Vendorpending.php";
						}, 500);
					}else{
						window.location.href="/partnerfeas/Vendorpending.php";
					}

					/////////////////////////////
				});
		}
		
		
	});
	
	$("#feasibilitystatus").change(function(){
		$("#feasibilitystatus").css("border","solid 1px #e5e5e5");
		$("#valiadtionmessage").hide();
		 $fStatus=$(this).children("option:selected").val();
		 if($fStatus=='Wireless Feasible')
			{
				$("#dvMast").show();
				$("#dvfeasibleby").show();
			}
			else
			{
				$("#mastheights")[0].selectedIndex = 0;
			$("#masttype")[0].selectedIndex = 0;
				$("#dvMast").hide();
				$("#dvfeasibleby").hide();
			}
			if($fStatus=='Fiber Feasible')
			{
				$("#dvFiberDistance").show();
			}
			else
			{
				$("#fiberdistance").text();
			
				$("#dvFiberDistance").hide();
				
			}
			if($fStatus=='Not Feasible'||$fStatus=='Rejection')
			{
				$("#dvDelTimeTitle").hide();
				$("#deliverytime").hide();
				$("#dvOTCARC").hide();
			}
			else
			{
				$("#deliverytime")[0].selectedIndex = 0;
				$("#dvDelTimeTitle").show();
				$("#deliverytime").show();
				$("#dvOTCARC").show();
			}
			if($fStatus=='Not Feasible')
			{
				$("#dvNonFeasibleReasons").show();
				$("#NonFeasibleReasons").show();
				
			}
			else
			{
				$("#NonFeasibleReasons")[0].selectedIndex = 0;
				$("#NonFeasibleReasons").hide();
				$("#dvNonFeasibleReasons").hide();
			}
			if($fStatus=='Rejection')
			{
				$("#dvRejection").show();
				$("#Rejection").show();
				
			}
			else
			{
				$("#NonFeasibleReasons")[0].selectedIndex = 0;
				$("#dvRejection").hide();
				$("#Rejection").hide();
			}
	});
	
	$("#mastheights").change(function(){
		$("#valiadtionmessage").hide();
		$("#mastheights").css("border","solid 1px #e5e5e5");
	});
	
	$("#masttype").change(function(){
		$("#valiadtionmessage").hide();
		$("#masttype").css("border","solid 1px #e5e5e5");
	});
	
	$("#FeasibileBy").change(function(){
		$("#valiadtionmessage").hide();
		$("#FeasibileBy").css("border","solid 1px #e5e5e5");
	});
	
	$("#deliverytime").change(function(){
		$("#valiadtionmessage").hide();
		$("#deliverytime").css("border","solid 1px #e5e5e5");
	});
	
	$("#fiberdistance").change(function(){
		$("#valiadtionmessage").hide();
		$("#fiberdistance").css("border","solid 1px #e5e5e5");
	});
	
	$("#Rejection").change(function(){
		$("#valiadtionmessage").hide();
		$("#Rejection").css("border","solid 1px #e5e5e5");
	});
	$("#NonFeasibleReasons").change(function(){
		$("#valiadtionmessage").hide();
		$("#NonFeasibleReasons").css("border","solid 1px #e5e5e5");
	});
	
	
});


