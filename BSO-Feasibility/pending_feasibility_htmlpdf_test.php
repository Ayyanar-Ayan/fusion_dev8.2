
<style>

body
{
font-size:10px;
}
 
.headdata{
	border: 0px solid #EEEEEE;
	font-weight:bold;
	font-size:20px;
	text-align:center;
	color:#606A77/*#606A74*/;
	
} 

/*************************************/
</style>

<?php date_default_timezone_set('Asia/Kolkata'); ?>
<page backtop="20mm" backbottom="10mm" style="font-size: 12px">

<page_header>
	<table width="100%" border="0"  cellpadding="0" cellspacing="0" align="center" >
		<tr class="headrow">
            <td class="headdata" style="text-align: center;padding-top:50px;">&nbsp;<?php echo $vendor_rslt[0]['PARTNER_NAME'] ? $result['PARTNER_NAME'] : ''; ?></td>
		</tr>	
        <tr>
            <td class="" style="text-align: center;padding-top:15px;">&nbsp;
                <?php echo $vendor_rslt[0]['ADDRESS'] ? $vendor_rslt[0]['ADDRESS'] : ''; ?>
            </td>
        </tr>
		  
	</table>
	<hr >
</page_header>
<!-- <page_footer>
		<table style="width:100%;" border="1"  cellpadding="0" cellspacing="0" class="table1">
			<tr class="">
				<td style="color:#BED731;width:40%;"><b>Document Name :<br>SIFY/TECH/GIOIDC/SRDL/CHN/SIR/002</b></td><td style="color:#BED731;width:20%;"><b>Version: 11.51</b></td><td style="color:#BED731;width:40%;text-align:right;"><b>Sify Technologies Ltd | Confidential</b></td>
			</tr>		
		</table>
</page_footer>	 -->

<br><br><br>
<table width="100%" border="0"  cellpadding="0" cellspacing="0" align="center" class="">
	<tr>
		<td style="text-align: center;color:block;font-size:14px;padding-top:40px;">
            <b>FEASIBILITY & COMMERCIAL PROPOSAL </b>
        </td>
	</tr>  
</table>

<br><br><br>
<table width="100%" border="0"  cellpadding="0" cellspacing="0"  class="">
	<tr>
		<td style="text-align: left;color:block;font-size:14px;padding-top:0px;padding-left:70px;">
            <b>To: </b>
        </td>
	</tr>  
    <tr>
        <td style="text-align: left;color:block;font-size:13px;padding-top:5px;padding-left:70px;">
            Sify Technologies Limited, 
        </td>
    </tr>
    <tr>
        <td style="text-align: left;color:block;font-size:13px;padding-top:5px;padding-left:70px;">
            2nd Floor, Tidel Park, Rajiv Gandhi Salai, Taramani, 
        </td>
    </tr>
    <tr>
        <td style="text-align: left;color:block;font-size:13px;padding-top:5px;padding-left:70px;">
            Chennai - 600113
        </td>
    </tr>

</table>

<br><br><br>
<table width="100%" border="0"  cellpadding="0" cellspacing="0" >

    <tr class="table-row">
        <td class="table-row" style="text-align: left;color:block;font-size:13px;padding-top:0px;padding-left:70px;">
            <b>Feasibility ID <span style="margin-left:73px;">:</span> </b> <?php echo $result['FEASIBILITY_ID'] ? $result['FEASIBILITY_ID'] : ''; ?>
        </td>
    </tr>

    <tr class="table-row">
        <td class="table-row" style="text-align: left;color:block;font-size:13px;padding-top:10px;padding-left:70px;">
            <b>Customer Name <span style="margin-left:53px;">:</span> </b> <?php echo $result['CUST_NAME'] ? $result['CUST_NAME'] : ''; ?>
        </td>
    </tr>

    <tr class="table-row">
        <td class="table-row" style="width:620px;text-align: left;color:block;font-size:13px;padding-top:10px;padding-left:70px;">
            <b>Implementation Address :</b> <span style="text-align:left;margin-left:5px;"><?php echo $result['ADDRESS'] ? $result['ADDRESS'] : ''; ?></span>
        </td>
    </tr>

    <tr class="table-row">
        <td class="table-row" style="text-align: left;color:block;font-size:13px;padding-top:10px;padding-left:65px;">
           <b> City <span style="margin-left:128px;">:</span></b> <?php echo $result['FEAS_CITY'] ? $result['FEAS_CITY'] : ''; ?>
        </td>
    </tr>

    <tr class="table-row">
        <td class="table-row" style="text-align: left;color:block;font-size:13px;padding-top:10px;padding-left:70px;">
            <b>State <span style="margin-left:120px;">:</span></b> <?php echo $result['STATE'] ? $result['STATE'] : ''; ?>
        </td>
    </tr>

    <tr class="table-row">
        <td class="table-row" style="text-align: left;color:block;font-size:13px;padding-top:10px;padding-left:65px;">
        <b> Pincode <span style="margin-left:102px;">:</span></b> <?php echo $result['PINCODE'] ? $result['PINCODE'] : ''; ?>
        </td>
    </tr>

    <tr class="table-row">
        <td class="table-row" style="text-align: left;color:block;font-size:13px;padding-top:10px;padding-left:70px;">
        <b>Band Width <span style="margin-left:80px">:</span></b> <?php echo $result['PORT_BW'] ? $result['PORT_BW'].'-'.$result['PORT_BW_TYPE'] : ''; ?>
        </td>
    </tr>

    <tr class="table-row">
        <td class="table-row" style="text-align: left;color:block;font-size:13px;padding-top:10px;padding-left:65px;">
        <b> Requester Name <span style="margin-left:51px;">:</span></b> <?php echo $result['SALES_PERSON'] ? $result['SALES_PERSON'] : ''; ?> 
        </td>
    </tr>

    <tr class="table-row">
        <td class="table-row" style="text-align: left;color:block;font-size:13px;padding-top:10px;padding-left:68px;">
        <b>Feasibility Status <span style="margin-left:47px;">:</span></b> <?php echo $result['VEND_STATUS'] ? $result['VEND_STATUS'] : ''; ?>
        </td>
    </tr>

</table>
<?php if($result['VEND_STATUS']=='Wireless Feasible'){ ?>
<!--<br><br><br>
<table width="100%" border="0"  cellpadding="0" cellspacing="0"  class="table-data table-row">
    <tr>
        <th style="text-align: left;color:block;font-size:14px;padding-top:0px;padding-left:70px;"><u>For <?php echo $params['fstatus']; ?> Parameters</u></th>
    </tr>
</table>  -->

<br>
<table width="100%" border="0"  cellpadding="0" cellspacing="0"  class="table-data table-row">

    <tr>
        <td style="text-align: left;color:block;font-size:13px;padding-top:0px;padding-left:65px;">
        <b> Mast Heights (in Mts)* <span style="margin-left:17px;">:</span></b> <?php echo $result['VEND_MST_HGT']; ?>
        </td>
    </tr>

    <tr>
        <td style="text-align: left;color:block;font-size:13px;padding-top:10px;padding-left:65px;">
        <b> Mast Type* <span style="margin-left:85px;">:</span></b> <?php echo $result['VEND_MST_TYPE']; ?>
        </td>
    </tr>

    <tr class="table-row">
        <td class="table-row" style="text-align: left;color:block;font-size:13px;padding-top:10px;padding-left:64px;">
        <b> OTC(Rs.) <span style="margin-left:98px;">:</span></b> <?php echo $result['VEND_OTC']; ?>
        </td>
    </tr>


    <tr class="table-row">

        <td class="table-row" style="text-align: left;color:block;font-size:13px;padding-top:10px;padding-left:69px;">
        <b>ARC(Rs.) <span style="margin-left:96px;">:</span></b> <?php echo $result['VEND_ARC']; ?>
        </td>
    </tr>

    <tr class="table-row">
        <td class="table-row" style="text-align: left;color:block;font-size:13px;padding-top:10px;padding-left:69px;">
        <b>Delivery Timeline <span style="margin-left:46px;">:</span></b> <?php echo $result['FVFI_DEL_TIME']; ?>
        </td>
    </tr>
</table>
<?php } elseif($result['VEND_STATUS']=='Fiber Feasible') { ?>
<!--<br><br><br>
<table width="100%" border="0"  cellpadding="0" cellspacing="0"  class="table-data table-row">
    <tr>
        <th style="text-align: left;color:block;font-size:14px;padding-top:0px;padding-left:70px;"><u>For <?php echo $params['fstatus']; ?> Parameters</u></th>
    </tr>
</table>  -->

<br>
<table width="100%" border="0"  cellpadding="0" cellspacing="0"  class="table-data table-row">

    <tr class="table-row">
        <td class="table-row" style="text-align: left;color:block;font-size:13px;padding-top:0px;padding-left:69px;">
            <b>Fiber Distance in Kms <span style="margin-left:11px;">:</span></b> <?php echo $result['VEND_FIB_KMS']; ?>
        </td>
    </tr>

    <tr class="table-row">
        <td class="table-row" style="text-align: left;color:block;font-size:13px;padding-top:10px;padding-left:69px;">
            <b>OTC(Rs.) <span style="margin-left:96px;">:</span></b> <?php echo $result['VEND_OTC']; ?>
        </td>
    </tr>

    <tr class="table-row">
        <td class="table-row" style="text-align: left;color:block;font-size:13px;padding-top:10px;padding-left:69px;">
            <b>ARC(Rs.) <span style="margin-left:96px;">:</span></b> <?php echo $result['VEND_ARC']; ?>
        </td>
    </tr>

    <tr class="table-row">
        <td class="table-row" style="text-align: left;color:block;font-size:13px;padding-top:10px;padding-left:69px;">
            <b>Delivery Timeline <span style="margin-left:46px;">:</span></b> <?php echo $result['FVFI_DEL_TIME']; ?>
        </td>
    </tr> 
</table>
<?php } ?>
<br><br><br>
<table width="100%" border="0"  cellpadding="0" cellspacing="0"  class="">
	<tr>
		<td style="text-align: left;color:block;font-size:14px;padding-top:0px;padding-left:70px;">
            <b><u>Terms and Conditions:</u> </b>
        </td>
	</tr> 

    <tr>
        <td style="text-align: left;color:block;font-size:13px;padding-top:5px;padding-left:80px;">
        1.	Price mentioned are exclusive of any taxes.
        </td>
    </tr>
    <tr>
        <td style="text-align: left;color:block;font-size:13px;padding-top:5px;padding-left:80px;">
        2.	Feasibility is valid for a period of 3 months. 
        </td>
    </tr>

</table>
<hr>

<table width="100%" border="0"  cellpadding="0" cellspacing="0" align="center" >
    <tr>
        <td class="" style="text-align: center;padding-top:15px;">&nbsp;
            Proposal generated by <?php echo $vendor_rslt[0]['VENDOREMAILID']; ?> on IP Address:  <?php echo $_SERVER['REMOTE_ADDR']; ?>.   Dated <?php echo date('d M Y H:i').' hrs';?>.
        </td>
    </tr> 
</table>

</page>