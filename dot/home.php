<?php
    require("includes/common.php");
	require("includes/htmlHeader.php");

	$region = '';
	$cond   = '';

	$region = $_SESSION['USER_SESSION']['Region'];
	$state  = isset($_SESSION['USER_SESSION']['State']) ? $_SESSION['USER_SESSION']['State'] : '';

	if($region != '' && strtoupper($region) != 'ALL' ){
		if($region == 'North'){
		  $cond .= " AND FLC.REGION_NAME = 'Northern'";
		}elseif($region == 'South'){
		  $cond .= " AND FLC.REGION_NAME LIKE 'Southern%'";
		}elseif($region == 'West'){
		  $cond .= " AND FLC.REGION_NAME = 'Western'";
		}elseif($region == 'East'){
		  $cond .= " AND FLC.REGION_NAME = 'Eastern'";
		}elseif($region == 'South-AP'){
		  $cond .= " AND FLC.REGION_NAME = 'Southern-AP'";
		}elseif($region == 'South-KA'){
		  $cond .= " AND FLC.REGION_NAME = 'Southern-KA'";
		}elseif($region == 'South-TN'){
		  $cond .= " AND FLC.REGION_NAME = 'Southern-TN'";
		}
	}

	if($state != ''){
      $cond .= " AND UPPER(FLC.CITY) IN (SELECT DISTINCT UPPER(SR.FUS_CITY) AS CITY FROM FUS_CITY_STATE_REGION SR WHERE SR.FUS_STATE ='".$state."')";
	}

	$query  = "SELECT
	            case
				 when FLC.ORDERED_ITEM is not null then
				  FLC.ORDERED_ITEM
				 else
				  'Total'
			   end ORDERED_ITEM,
			   COUNT(1) cnt
			  FROM FUS_LINK_CONNECTIVITY FLC
			  JOIN FUS_CONN_IMPL IMPL
				ON FLC.LINK_ID = IMPL.FCI_LINKID
			   AND FLC.HEADER_ID = IMPL.FCI_HEADER_ID
			 WHERE IMPL.FCI_ACTIVE_STATUS = 'Y'
			   AND IMPL.FCI_OPG_STATUS = 34
			   /*AND FLC.ORDERED_ITEM IN ('ECINT-EXPRESS CONNECT','ECINC-EXPRESS CONNECT INTERNET COMBO','ECINT-ADD ON SERVICES','JCINT-JUST CONNECT','SCINC-INTERNET SERVICES COMBO','SHINT-SHARED INTERNET','CCINT-CLEAN CONNECT','SCINT-INTERNET SERVICES','SMBUP-SMB 1:4 UNLIMITED','ECVOB - VOIP OUTBOUND',
			   'ECVIB - VOIP INBOUND')*/
			   AND FLC.ORDERED_ITEM IN ('ECINT-EXPRESS CONNECT')
			   ".$cond."
			 group by rollup(FLC.ORDERED_ITEM)
			 ORDER BY COUNT(1) ASC"; 

	$res = DB::ExecuteQuery($query);
?>
<style>
.Dash
{
	border:1px solid #ccc;

}
tr td{
	background-color: #f9f9f9;
}
tr:nth-child(2n+1) td {
    background-color: #efefef;
}
th{
	background: url("images/menubg.gif") repeat-x scroll center center rgba(0, 0, 0, 0);
	border-bottom:1px solid green;
	padding:5px;
	text-align:left;
}
td{
padding:5px;
border-bottom:1px solid #FFF;
}
</style>
<div style="width:100%; padding:10px 34%; display:table;">
 <table border="0" cellpadding="0" cellspacing="0" align="center" class="Dash">
  <tr>
    <th>Service Type</th>
	<th>Count</th>  
  </tr>
<?php
	foreach($res as $data){
        echo "<tr><td align='left'><a href='view_cust_link_details.php?service_type=".base64_encode($data['ORDERED_ITEM'])."'>".$data['ORDERED_ITEM']."</a></td>";
        echo "<td align='center'><a href='view_cust_link_details.php?service_type=".base64_encode($data['ORDERED_ITEM'])."'>".$data['CNT']."</a></td></tr>";
	}
?>
</table>
</div>
<?php
include("includes/htmlFooder.php");
?>


