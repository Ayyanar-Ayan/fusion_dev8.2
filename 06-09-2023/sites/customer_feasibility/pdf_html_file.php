<?php 
include_once("../common.php");
//FUSIONPAGE::$accessibleBy = array(USER_TYPE_USER);
//FUSIONPAGE::Initialize(NOHEADER);

// $feas_result = DB::ExecuteQuery("select cf.*,crc.FCRC_CUST_NAME from fus_conn_feasibility cf,fus_conn_req_cust crc where cf.FCRC_ID = crc.FCRC_ID and FCRC_CUST_TYPE = 'CUST_PORTAL' and FCF_FEASIBILITY_ID = '".$_REQUEST['feas_id']."' ");

$feas_result = DB::ExecuteQuery("select cf.FCF_FEASIBILITY_ID,fcf_status,
crc.FCRC_CUST_NAME,cf.FCF_PORT_BW,cf.FCF_PORT_BW_TYPE, cf.FCF_CITY,cf.FCF_ADDRESS1,cf.FCF_ADDRESS2,
cf.FCF_ADDRESS3,bb.fcfb_mast_height,bb.fcfb_mast_type,bb.fcfb_mast_model,bb.fcfb_building_height,
case when upper(bb.fcfb_wireless_option) in 
  ('FEASIBLE WITH NEW AP','FEASIBLE WITH EXISTING AP','FEASIBLE WITH EXISTING SETUP','ETHERNET DROP SIFY BSTN') then 'Feasible'
  when upper(bb.fcfb_wireless_option) in ('SECTORS TO ADD / OPTIMIZE','BACKHAUL TO UPGRADE','HIGH BANDWIDTH','LONG DISTANCE') then
    'Technically Feasible'
    when upper(bb.fcfb_wireless_option) = 'NETWORK NOT PRESENT' then 'Site currently not under ONNET coverage'
      when upper(bb.fcfb_wireless_option) = 'LOS - TERRAIN OBSTRUCTION' then 'Site having building / terrain block'
        when upper(bb.fcfb_wireless_option) in ('LOS - BUILDING / TREE OBSTRUCTION','REJECTION') then 'Given details not clear' else 'Assigned'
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
and FCRC_CUST_TYPE = 'CUST_PORTAL' and cf.FCF_FEASIBILITY_ID = '".$_REQUEST['feas_id']."'  ");

?>

<style>

		.table1{
				border-collapse:collapse; border: 1px solid black;
				border-bottom: 1px solid black;
				width:100%;
		}
		.td1 {
				border: 1px solid black;
				padding: 3px 3px 3px 5px;
				font-size:10px;
				font-weight:normal;
		}
		.td2 {			
				font-size:10px;
				font-weight:normal;
		}
	   
</style>
<style>

body
{
font-size:10px;
}
 
.headrow {
	/* background-color: #FFFFFF; */
}

.oddrow {
	/* background-color:#EEEEEE; */ 
}

.evenrow {
	/* background-color: #D4FFD4;  */
}

.headdata{
	border: 0px solid #EEEEEE;
	font-weight:bold;
	font-size:20px;
	text-align:center;
	color:#606A77/*#606A74*/;
	
} 
.headimg{
	width:25%;
	border: 0px solid #EEEEEE; 
} 

.datacapt{
	width:25%;
	text-align:left; 
	padding-left: 5px;
	font-weight:bold;
	font-size:10px;
	vertical-align:top;
	padding-top: 5px;
	color:#606A77;
	height: 5px;
	font-size:14px;
}

.datacapt_head{
	width:25%;
	text-align:left; 
	padding-left: 5px;
	font-weight:bold;
	font-size:14px;
	vertical-align:top;
	padding-top: 5px;
	color:#606A74;
	height: 5px;
}

.datacapt1{
	width:25%;
	text-align:left; 
	padding-left: 5px;
	font-weight:bold;	
	vertical-align:top;
	padding-top: 5px;
	color:#365F95;
	height: 5px;
	font-size:14px;
}

.data{
	width:25%;
	text-align:left; 
	padding-left: 5px;
	color: #000000;
	height: 24px;
	vertical-align:top;
	padding-top: 5px;
} 

.brk{
	height: 10px;
}

.subheaddata{
	height: 20px;
	width:100%;
	color: #000000;
	text-align:left; 
	padding-left: 5px;
	font-weight:bold;
	border: 1px solid #EEEEEE; 
	text-transform: uppercase; 
}

.pdf{
	background-color: #606A74; 
	color: #FFFFFF;
	height: 60px;
}
/*************************************/
</style>

<page backtop="20mm" backbottom="10mm" style="font-size: 12px">

<page_header>
	<table width="100%" border="0"  cellpadding="0" cellspacing="0" align="center" >
		  <tr class="headrow">
			<td class="headimg" style="width: 50%; text-align: left;"><span style="background-color:#ABC233; color:#FFFFFF;">&nbsp;</span><b>&nbsp;&nbsp;<span style="color:#BED731;font-size:18px;">Customer Details - (<?= $feas_result[0]['LASTMILE']; ?>)</span></b></td>
				<td class="headdata" style="width: 17%; text-align: center;">&nbsp;</td>
				<td class="headdata" style="width: 33%; text-align: right;"><img src="includes/com_logo.JPG" border="0"></td>
		  </tr>	
		  
	</table>
	<!--<hr >-->
</page_header>
<page_footer>
		<table style="width:100%;" border="1"  cellpadding="0" cellspacing="0" class="table1">
			<tr class="">
				<!-- <td style="color:#BED731;width:40%;"><b>Document Name :<br>SIFY/TECH/GIOIDC/SRDL/CHN/SIR/002</b></td><td style="color:#BED731;width:20%;"><b>Version: 11.51</b></td><td style="color:#BED731;width:40%;text-align:right;"><b>Sify Technologies Ltd | Confidential</b></td> -->
			</tr>		
		</table>
</page_footer>	
<!-- <span class="datacapt_head">Customer Details<br></span> -->
<table width="100%" border="1"  cellpadding="0" cellspacing="1" align="center" class="table1"> 

	<tr class="oddrow">
		<td class="datacapt td1" >Feasibility ID</td>
		<td class="datacapt1 td1"><?= $feas_result[0]['FCF_FEASIBILITY_ID']; ?></td>
		<td class="datacapt td1" >Customer Name</td>
		<td class="datacapt1 td1" ><?= $feas_result[0]['FCRC_CUST_NAME']; ?></td>
	</tr> 

	<tr class="oddrow">
		<td class="datacapt td1" >Lastmile</td>
		<td class="datacapt1 td1"><?= $feas_result[0]['LASTMILE']; ?></td>
		<td class="datacapt td1" >Provisioning Type</td>
		<td class="datacapt1 td1"><?= $feas_result[0]['FCF_PROVISION_TYPE']; ?></td>

	</tr> 
	<?php if($feas_result[0]['FCF_PROVISION_TYPE'] != 'New-Link' ){ ?>
	<tr class="oddrow">
		<td class="datacapt td1" >Link ID</td>
		<td class="datacapt1 td1" ><?= $feas_result[0]['FCF_LINK_ID']; ?></td>
		<td class="datacapt td1" >Account Number</td>
		<td class="datacapt1 td1"><?= $customer_number; ?></td>		
	</tr> 
	<?php }else{ ?>
		<tr class="oddrow">
			<td class="datacapt td1" >Account Number</td>
			<td class="datacapt1 td1" colspan="3"><?= $customer_number; ?></td>
		</tr> 
	<?php } ?>	

	<?php if($feas_result[0]['FCF_PROVISION_TYPE'] != 'New-Link' && $feas_result[0]['FCF_PROVISION_TYPE'] != 'Shift') { ?>
	<tr class="oddrow">
		<td class="datacapt td1" >Port Bandwidth</td>
		<td class="datacapt1 td1" ><?= $feas_result[0]['FCF_PORT_BW'].' '.$feas_result[0]['FCF_PORT_BW_TYPE']; ?></td>
		<td class="datacapt td1" >New Bandwidth</td>
		<td class="datacapt1 td1" ><?= $feas_result[0]['FCF_NEW_BW'].' '.$feas_result[0]['FCF_NEW_BW_TYPE']; ?></td>
	</tr> 
	<?php }else{ ?>
		<tr class="oddrow">
			<td class="datacapt td1" >Port Bandwidth</td>
			<td class="datacapt1 td1"  colspan="3"><?= $feas_result[0]['FCF_PORT_BW'].' '.$feas_result[0]['FCF_PORT_BW_TYPE']; ?></td>
		</tr> 
	<?php } ?>



	<tr class="oddrow">
		<td class="datacapt td1" >Address</td>
		<td class="datacapt1 td1" colspan="3"><?= $feas_result[0]['FCF_ADDRESS1'].$feas_result[0]['FCF_ADDRESS2'].$feas_result[0]['FCF_ADDRESS3']; ?></td>
	</tr>

	<tr class="oddrow">
		<td class="datacapt td1" >City</td>
		<td class="datacapt1 td1" ><?= $feas_result[0]['FCF_CITY']; ?></td>
		<td class="datacapt td1" >State</td>
		<td class="datacapt1 td1"><?= $feas_result[0]['FCF_STATE']; ?></td>
	</tr>

	<tr class="oddrow">
		<td class="datacapt td1" >Pin Code</td>
		<td class="datacapt1 td1" ><?= $feas_result[0]['FCF_PIN']; ?></td>
		<td class="datacapt td1" >Office Building Name</td>
		<td class="datacapt1 td1" ><?= $feas_result[0]['FCF_OFF_BUILDING_NAME']; ?></td>
	</tr>

	<tr class="oddrow">
		<td class="datacapt td1" >No. of floors in your office building</td>
		<td class="datacapt1 td1" ><?= $feas_result[0]['FCF_OFF_BUILD_FLOORS']; ?></td>
		<td class="datacapt td1" >In which floor is your office located</td>
		<td class="datacapt1 td1" ><?= $feas_result[0]['FCF_OFF_LOCATED']; ?></td>
	</tr>

	<tr class="oddrow">


		<td class="datacapt td1" >Local Contact Person Name</td>
		<td class="datacapt1 td1" ><?= $feas_result[0]['FCF_CONT_NAME']; ?></td>
		<td class="datacapt td1" >Email</td>
		<td class="datacapt1 td1"><?= wordwrap($feas_result[0]['FCF_EMAIL'], 20, "<br>", 1); ?></td>
	</tr>

	<tr class="oddrow">
		<td class="datacapt td1" >Local Contact Number #1</td>
		<td class="datacapt1 td1" ><?= $feas_result[0]['FCF_PHONE1']; ?></td>
		<td class="datacapt td1" >Local Contact Number #2</td>
		<td class="datacapt1 td1"><?= $feas_result[0]['FCF_PHONE2']; ?></td>
	</tr>

	<tr class="oddrow">
		<td class="datacapt td1" colspan="2">Landline Number with Std Code</td>
		<td class="datacapt1 td1" colspan="2"><?php if($feas_result[0]['FCF_STD_CODE'] != '' && $feas_result[0]['FCF_LANDLINE_NO'] !=''){ echo $feas_result[0]['FCF_STD_CODE'].' - '.$feas_result[0]['FCF_LANDLINE_NO']; }else {echo '';} ?></td>
	</tr>

	<tr class="oddrow">
		<td class="datacapt td1" >Latitude</td>
		<td class="datacapt1 td1" ><?= $feas_result[0]['FCF_LATITUDE']; ?></td>
		<td class="datacapt td1" >Longitude</td>
		<td class="datacapt1 td1"><?= $feas_result[0]['FCF_LONGITUDE']; ?></td>
	</tr>
	<?php if($feas_result[0]['LASTMILE'] != 'Wireless') { ?>
	<tr class="oddrow">
		<td class="datacapt td1" >Cable Laying Inbuilding Permission Available</td>
		<td class="datacapt1 td1" ><?= $feas_result[0]['FCF_PERM_AVAILABLE']; ?></td>
		<td class="datacapt td1" >Cable Laying Path / Passage Available</td>
		<td class="datacapt1 td1"><?= $feas_result[0]['FCF_PASSAGE_AVAILABLE']; ?></td>
	</tr>

	<tr class="oddrow">
		<td class="datacapt td1" >Local in Charge Contact Name for Inbuilding Survey</td>
		<td class="datacapt1 td1" ><?= $feas_result[0]['FCF_CONT_NAME_SURVEY']; ?></td>
		<td class="datacapt td1" >Local in Charge Contact Number for Inbuilding Survey</td>
		<td class="datacapt1 td1"><?= $feas_result[0]['FCF_CONT_NUMBER_SURVEY']; ?></td>
	</tr>
	<?php } ?>
	<tr class="oddrow">
		<td class="datacapt td1" >Mast Height</td>
		<td class="datacapt1 td1"><?= $feas_result[0]['FCFB_MAST_HEIGHT']; ?></td>
		<td class="datacapt td1" >Mast Type</td>
		<td class="datacapt1 td1" ><?= $feas_result[0]['FCFB_MAST_TYPE']; ?></td>
	</tr>

	<tr class="oddrow">
		<td class="datacapt td1" >Mast Model</td>
		<td class="datacapt1 td1"><?= $feas_result[0]['FCFB_MAST_MODEL']; ?></td>
		<td class="datacapt td1" >Buiding Height</td>
		<td class="datacapt1 td1" ><?= $feas_result[0]['FCFB_BUILDING_HEIGHT']; ?></td>
	</tr>

	<tr class="oddrow">
		<td class="datacapt td1" >WSG Status</td>
		<td class="datacapt1 td1"><?= $feas_result[0]['WSG_STATUS']; ?></td>
		<td class="datacapt td1" >Fiber Status</td>
		<td class="datacapt1 td1" colspan="3"><?= $feas_result[0]['FIB_STAUS']; ?></td>
	</tr>

</table>

</page>