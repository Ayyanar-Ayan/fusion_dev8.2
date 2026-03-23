<?php
############################################################################
# ORGANIZATION : SIFY TECHNOLOGIES LIMITED
# DEVELOPED BY : Manikandan R   
# DATE         : April - 15TH 2016
# DESCRIPTION  : CPQ ( Customer Related query using ajax)
###########################################################
include '../common.php';
$CPQ_FLOW = new CPQ_FLOWNEW();
$type = isset($_POST["type"])?$_POST["type"]:$_REQUEST["type"];
if($type == "CreateBatch")
{
   // pr($_REQUEST);
    
    $CPQ_FLOW->Createbatch();
    
}else if($type =="DC_ADDRESS")
{
    $hask_key = (isset($_REQUEST['DC_Location'])) ? $_REQUEST['DC_Location'] :'';
    $batch_list = $CPQ_FLOW->GetDCAddress($hask_key); 
    echo  json_encode($batch_list);
}else if($type =="DC_LOCATION")
{
    $hask_key = (isset($_REQUEST['DC_Type'])) ? $_REQUEST['DC_Type'] :'';
    $batch_list = $CPQ_FLOW->GetDCLocation($hask_key); 
    echo  json_encode($batch_list);
}else if($type == "batchList")
{ 
    $hask_key = (isset($_REQUEST['hash_key'])) ? $_REQUEST['hash_key'] :'';
    $batch_list = $CPQ_FLOW->GetBatchlist($hask_key); 
    echo  json_encode($batch_list);
}else
    
if($type == "oppertunity")
{ 
    $custName =  isset($_POST["customer"])?$_POST["customer"]:""; 
    $Ispartner = isset($_POST["IS_PARTNER"])?$_POST["IS_PARTNER"]:"N";
    if($Ispartner =="Y")
    {
        $result = $CPQ_FLOW->GetOSCOppertunities($custName);
    }else
    {
        //$result = $CPQ_FLOW->CPQGetOppertunity($custName);
        $result = $CPQ_FLOW->CPQGetOppertunityListOSC($custName);
    } 
    echo $result; 
}else if($type =="city")
{
//    $custName =  isset($_POST["customer"])?$_POST["customer"]:"";
//    $batch_query = "select distinct city  from apps.sify_cpq_link_details_v@fusion2sfa where upper(customer_name) = upper('$custName') order by city asc";
//    $bres = DB::ExecuteQuery($batch_query); 
    $bres =$CPQ_FLOW->SFAOrderCity();
    echo json_encode($bres);
}else if($type == "download")
{
    $custName =  isset($_POST["customer"])?$_POST["customer"]:"";
    $CITY = isset($_POST["City"])?$_POST["City"]:"";
    /*$batch_query = "select LINK_ID, CUSTOMER_NAME, PARTY_ID, ADDRESS1, ADDRESS2, ADDRESS3, CITY, POSTAL_CODE   from apps.sify_cpq_link_details_v@fusion2sfa where upper(customer_name) = upper('$custName') AND UPPER(CITY) = UPPER('$CITY') order by city asc"; Modified by mani on 01-02-19 */ 
	$batch_query = "select distinct LINK_ID,
       CUSTOMER_NAME,
       PARTY_ID,
       SHIP_ADDRESS1    ADDRESS1,
       SHIP_ADDRESS2    ADDRESS2,
       SHIP_ADDRESS3    ADDRESS3,
       SHIP_CITY        CITY,
       SHIP_POSTAL_CODE POSTAL_CODE
  from apps.SIFY_IB_LINKS_DETAILS_v@fusion2sfa     a,
       apps.hz_cust_accounts_all@fusion2sfa b
 where a.customer_code = b.account_number
   and upper(customer_name) = upper('$custName') AND UPPER(CITY) = UPPER('$CITY') order by city asc
union all
select distinct LINK_ID,
       CUSTOMER_NAME,
       PARTY_ID,
       SHIP_ADDRESS1    ADDRESS1,
       SHIP_ADDRESS2    ADDRESS2,
       SHIP_ADDRESS3    ADDRESS3,
       SHIP_CITY        CITY,
       SHIP_POSTAL_CODE POSTAL_CODE
  from apps.sify_cpq_link_det_om_v@fusion2sfa     a
 where  upper(customer_name) = upper('$custName') AND UPPER(CITY) = UPPER('$CITY') order by city asc";
    $bres = DB::ExecuteQuery($batch_query);    

 /*  if(!empty($bres))
        {
            return ($bres);
        } else {
           $order_details1 = "select  LINK_ID, CUSTOMER_NAME, PARTY_ID, SHIP_ADDRESS1    ADDRESS1,
        SHIP_ADDRESS2    ADDRESS2,
        SHIP_ADDRESS3    ADDRESS3,
        SHIP_CITY        CITY,
        SHIP_POSTAL_CODE POSTAL_CODE  from apps.sify_cpq_link_det_om_v@fusion2sfa where link_id ='$linkid'"; 
           $om_order = DB::ExecuteQuery($order_details1);
           return ($om_order);
        }
	*/
    
}else if($type == "LinkDetails")
{
    $custName =  isset($_REQUEST["customer"])?$_REQUEST["customer"]:"";
    $city = isset($_REQUEST["City"])?$_REQUEST["City"]:"";
    $postal_code = isset($_REQUEST["postal_code"])?$_REQUEST["postal_code"]:"";
	$primaryLinkId = isset($_REQUEST["primaryLinkId"])?$_REQUEST["primaryLinkId"]:"";
	
    $batch_query = "select distinct LINK_ID,
        CUSTOMER_NAME,
        SHIP_ADDRESS1    ADDRESS1,
        SHIP_ADDRESS2    ADDRESS2,
        SHIP_ADDRESS3    ADDRESS3,
        SHIP_CITY        CITY,
        SHIP_POSTAL_CODE POSTAL_CODE
  from apps.SIFY_IB_LINKS_DETAILS_v@fusion2sfa 
  where link_id = '".$primaryLinkId."' and upper(customer_name) = upper('$custName')
union all
  select distinct LINK_ID,
        CUSTOMER_NAME,
        SHIP_ADDRESS1    ADDRESS1,
        SHIP_ADDRESS2    ADDRESS2,
        SHIP_ADDRESS3    ADDRESS3,
        SHIP_CITY        CITY,
        SHIP_POSTAL_CODE POSTAL_CODE
  from apps.sify_cpq_link_det_om_v@fusion2sfa 
  where link_id = '".$primaryLinkId."' and upper(customer_name) = upper('$custName')"; 

    $bres = DB::ExecuteQuery($batch_query);
	
    $CPQ_FLOW->removeCharacters($bres);
    $bres = (object) $bres;
    echo json_encode($bres,false);
    exit;
    ?>
    <table cellspacing="0" border="0" width="100%" class="table">
        <tr>
            <th>Link Id</th>
            <th>Customer Name</th>
            <th>Address</th>
            <th>City</th>
            <th>Postal Code</th>
            <th>Option</th>
        </tr>
        <?php 
        foreach($bres as $b)
        {
            ?>
            <tr>
                <td><?php echo $b["LINK_ID"]; ?></td>
                <td><?php echo $b["CUSTOMER_NAME"]; ?></td>
                <td><?php echo $b["ADDRESS1"].','.$b["ADDRESS2"].','.$b["ADDRESS3"]; ?></td>
                <td><?php echo $b["CITY"]; ?></td>
                <td><?php echo $b["POSTAL_CODE"]; ?></td>
                <td class="text-center"><a href="javascript:;" class="opt_select btn" ng-click="Updateprimary('<?php echo $b["LINK_ID"]; ?>')" rel="<?php echo $b["LINK_ID"]; ?>">Select</a></td>
            </tr>
            <?php 
        }
        if(count($bres) == 0)
        {
            ?>
            <tr>
                <td colspan="6" class="text-center text-danger bolder"> No link details..</td> 
            </tr>
            <?php 
        }
        ?>
    </table>
    <?php

}