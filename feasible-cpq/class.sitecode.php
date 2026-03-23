<?php
class sitecode{
	
	public function ShipToAddress($where){
		//$ret_res = DB::ExecuteQuery("select * from FUS_CPQ_SITE_V WHERE $where");	 
		
		$ret_res = DB::ExecuteQuery("select * from (
					select distinct a.FCFS_ID,a.FEASIBILITY_ID,a.OPPORTUNITY_ID,a.BATCH_ID,a.REF_ID,a.ADDRESS1,a.ADDRESS2,a.ADDRESS3,a.CITY,a.PIN,a.SITECODE,a.BILL_ADDR1,a.BILL_ADDR2,a.BILL_ADDR3,a.BILL_CITY,a.BILL_PIN,a.BILL_SITE_CODE,a.SHIP_BILL_ADDR_SAME_STATUS,a.PRI_LINK_ID,a.IS_VAS,a.VAS_TYPE,a.CNT,a.FCFBL_STATUS,a.CUST_ACCOUNT_ID,a.ACCOUNT_NUMBER,a.PARTY_NUMBER,/*a.CUST_NAME,*/a.BILL_TO_ID,a.SHIP_TO_ID,a.FCFS_GST_NO,a.CUST_NO,a.FCFS_GST_FLAG,a.STATE,a.UPDATESTATUS,a.FCF_CITY,
					  a.FCF_STATE,fcfs_feas_verified from FUS_CPQ_SITE_V a, apps.hz_parties@fusion2sfa b,
					  apps.HZ_CUST_ACCOUNTS_ALL@fusion2sfa c where c.party_id =b.party_id and to_char(a.party_number) = to_char(b.party_number) 
					  and b.status = 'A'
					) WHERE $where");
		return $ret_res;
	}
	
	public function getP2PAddress($P2P, $where=''){
		/*
		$ret_res = "select fcfs.feasibility_id,
				   fcfs.opportunity_id,
				   fcfs.address1,
				   fcfs.address2,
				   fcfs.address3,
				   fcfs.city,
				   fcfs.pin,
				   fcfs.sitecode,
				   fcfs.FCFS_ID,
				   fcfs.PRI_LINK_ID,
				   fcfs.bill_addr1,
				   fcfs.bill_addr2,
				   fcfs.bill_addr3,
				   fcfs.bill_city,
				   fcfs.bill_pin,
				   fcfs.bill_site_code,
				   fcfs.ship_bill_addr_same_status,
				   fcfs.bandwidth,
				   fcfs.interface,
				   fcfs.activity,
				   fcfs.lastmile,
				   fcfs.party_number,
				   fcfs.party_id,
				   fcfs.is_vas,
				   fcfs.vas_type,
				   fcfs.ship_to_id,
				   fcfs.bill_to_id,
				   fcfb.batch_id,
				   fcfb.ref_id,
				   fcfb.cnt,
				   fcfbl.fcfbl_status,
				   fcfs.FCFS_GST_NO,
				   fcfs.CUST_NO,
				   fcfs.FCFS_GST_FLAG,
				   fcfs.STATE,
				   fcfs.UPDATESTATUS,
					fcf.FCF_CITY,
					fcf.FCF_STATE,
				   CA.party_name as CUST_NAME,
				   CA.party_number as PARTY_NUMBER,
				   HCA.account_number,
				   case
					 when fcfbl.fcfb_point_a = 'Y' then
					  'Point A'
					 else
					  'Point B'
				   end p_point
			  from fus_cpq_feas_sel fcfs
			  join fus_cpq_feas_batch_list fcfbl
				on fcfbl.fcfs_id = fcfs.fcfs_id
			  join fus_cpq_feas_batch fcfb
				on fcfbl.fcfb_id = fcfb.fcfb_id
			  join fus_cpq_feas_p2p p2p
				on fcfbl.fcfp_id = p2p.fcfp_id
			  join (SELECT DISTINCT PARTY_NUMBER,PARTY_NAME FROM FUS_OSC_CUST_MASTER where status = 'Y') CA
			  on CA.PARTY_NUMBER = FCFS.PARTY_NUMBER
			  LEFT JOIN APPS.hz_cust_accounts@fusion2sfa HCA ON HCA.PARTY_ID = fcfs.PARTY_ID
			  LEFT JOIN FUS_CONN_FEASIBILITY  fcf on fcfs.FEASIBILITY_ID=fcf.FCF_FEASIBILITY_ID
			where p2p.fcfp_batch = '".$P2P."'
			   and fcfbl.fcfbl_status = 'Y'".$where;
		*/	   
		$ret_res = "select distinct fcfs.feasibility_id,
       fcfs.opportunity_id,
       fcfs.address1,
       fcfs.address2,
       fcfs.address3,
       fcfs.city,
       fcfs.pin,
       fcfs.sitecode,
       fcfs.FCFS_ID,
       fcfs.PRI_LINK_ID,
       fcfs.bill_addr1,
       fcfs.bill_addr2,
       fcfs.bill_addr3,
       fcfs.bill_city,
       fcfs.bill_pin,
       fcfs.bill_site_code,
       fcfs.ship_bill_addr_same_status,
       fcfs.bandwidth,
       fcfs.interface,
       fcfs.activity,
       fcfs.lastmile,
       fcfs.party_number,
       fcfs.party_id,
       fcfs.is_vas,
       fcfs.vas_type,
       fcfs.ship_to_id,
       fcfs.bill_to_id,
       fcfb.batch_id,
       fcfb.ref_id,
       fcfb.cnt,
       fcfbl.fcfbl_status,
       fcfs.FCFS_GST_NO,
       fcfs.CUST_NO,
       fcfs.FCFS_GST_FLAG,
       fcfs.STATE,
       fcfs.UPDATESTATUS,
       fcf.FCF_CITY,
       fcf.FCF_STATE,
       hz.party_name as CUST_NAME,
       hz.party_number as PARTY_NUMBER,
       HCA.account_number,
       case
         when fcfbl.fcfb_point_a = 'Y' then
          'Point A'
         else
          'Point B'
       end p_point
  from fus_cpq_feas_sel fcfs
  join fus_cpq_feas_batch_list fcfbl
    on fcfbl.fcfs_id = fcfs.fcfs_id
  join fus_cpq_feas_batch fcfb
    on fcfbl.fcfb_id = fcfb.fcfb_id
  join fus_cpq_feas_p2p p2p
    on fcfbl.fcfp_id = p2p.fcfp_id
 /* join (SELECT DISTINCT PARTY_NUMBER
          FROM FUS_OSC_CUST_MASTER
         where status = 'Y') CA
    on CA.PARTY_NUMBER = FCFS.PARTY_NUMBER*/
  LEFT JOIN apps.hz_parties@fusion2sfa hz on hz.party_id = fcfs.party_id
  LEFT JOIN APPS.hz_cust_accounts@fusion2sfa HCA
    ON HCA.PARTY_ID = fcfs.PARTY_ID
  LEFT JOIN FUS_CONN_FEASIBILITY fcf
    on fcfs.FEASIBILITY_ID = fcf.FCF_FEASIBILITY_ID
 where p2p.fcfp_batch = '".$P2P."'
   and fcfbl.fcfbl_status = 'Y'".$where; 	   
		  
		$ret_res = DB::ExecuteQuery($ret_res);
		return $ret_res;
	}
	
	public function TapCityDetails(){
		$ret_res = DB::ExecuteQuery("select * from (
select  a.LOOKUP_CODE as CITY,a.DESCRIPTION as STATE,a.tag as REGION
FROM APPS.FND_LOOKUP_VALUES@fusion2sfa A where A.LOOKUP_TYPE = 'TAP_CITY' order by a.LOOKUP_CODe)");	
		return $ret_res;
	}
	
	public function getUniqueSiteCode($city){
		$query 	= "SELECT SYSDATE FROM DUAL";
		$result 	=  DB::ExecuteQuery($query);
		$SYSDATE  = trim($result[0]['SYSDATE']);

		$city_result = DB::ExecuteQuery("SELECT * FROM FUS_CPQ_SITECODE_MASTER WHERE CITY='".$city."'");

		if(empty($city_result)){
		  $query = "SELECT FUS_CPQ_SITECODE_MASTER_SEQ.NEXTVAL FROM DUAL";
		  $result =  DB::ExecuteQuery($query);
		  $SITECODE_MASTER_ID = trim($result[0]['NEXTVAL']);
		  $usersession = HttpRequest::GetSessionParm("USER_SESSION");
		  $CREATED_BY = $usersession->UserLogin;
		  $AUTO_CODE = '10000';
		  
		  $Insert = DB::ExecuteNonQuery("INSERT INTO FUS_CPQ_SITECODE_MASTER (
				SITECODE_MASTER_ID,
				CITY,
				AUTO_CODE,
				CREATED_BY,
				CREATED_ON
				)VALUES(
				".$SITECODE_MASTER_ID.",
				'".$city."',
				'".$AUTO_CODE."',
				'".$CREATED_BY."',
				TO_DATE('$SYSDATE')
				)
			");
		}else{
		$AUTO_CODE = $city_result[0]['AUTO_CODE']+1; 

		$UpdateAutoCode = DB::ExecuteNonQuery("UPDATE FUS_CPQ_SITECODE_MASTER set AUTO_CODE='".$AUTO_CODE."' WHERE CITY ='".$city."' AND AUTO_CODE=".$city_result[0]['AUTO_CODE'].""); 
		}
		
		$SITECODE_UPDATE = $city.'-'.$AUTO_CODE;
		
		return $SITECODE_UPDATE;
	}
}
?>