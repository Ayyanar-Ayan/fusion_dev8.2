<?php

############################################################################
# ORGANIZATION : SIFY TECHNOLOGIES LIMITED
# DEVELOPED BY : Manikandan Ramar
# DATE         : 12-08-2020
# DESCRIPTION  : FUS_VEND_FEAS_IMPL

############################################################################
include_once(ROOTPATH . 'db/oracledbobject.class.php');
include_once(ROOTPATH . "db/oracle_db.class.php");  
class FUS_VEND_FEAS_IMPL extends DBObject {

 	var $FVFI_ID;
	var $FVFI_CUST_NO;
	var $FCF_FEASIBILITY_ID;
	var $FVFI_ADDRESS;
	var $FVFI_CITY;
	var $FVFI_PINCODE;
	var $FVFI_CONTCT_NO;
	var $FVFI_CONTCT_NAME;
	var $FVFI_PHONE1;
	var $FVFI_PHONE2;
	var $FVFI_REGION;
	var $FVFI_LOCAL_LOOP;
	var $FVFI_PROVIS_TYPE;
	var $FVFI_PORT_BW;
	var $FVFI_REQ_DATE;
	var $FVFI_AGEING;
	var $FVFI_COMP_DAYS;
	var $FVFI_ACTIVE_STATUS;
	var $FVFI_FEAS_STATUS;
	var $FVFI_MAST_HT;
	var $FVFI_MAST_TYPE;
	var $FVFI_FEASIBLE_BY;
	var $FVFI_VEND_ID;
	var $FVFI_FIBER_DIS_KMS;
	var $FVFI_OTC;
	var $FVFI_ARC;
	var $FVFI_FEAS_REMARK;
	var $FVFI_DEL_TIME;
	var $FVFI_NF_REASON;
	var $FVFI_REJECTION;
	var $FVFI_LATTITUDE;
	var $FVFI_LONGITUDE;
	var $FVFI_CLOSURE_DATE;
	var $FVFI_PROVD_NAME;
	var $FVFI_SUBPROVD_NAME;

function FUS_VEND_FEAS_IMPL($FVFI_ID = null) { 

        parent::DBObject("FUS_VEND_FEAS_IMPL", array("FVFI_ID"));
        $result = array();
        if (null != $FVFI_ID) {
            $this->FVFI_ID = $FVFI_ID;
            $result = $this->Load($this->FVFI_ID);
        }
        return $result;

    }


	
	function GetVendorCompletedViewDetails($FeasbilityId,$VendorId)
	{

	//	$query = "SELECT TRUNC(fesd.fvfi_closure_date-fesd.created_on) as ageingdays,FesD.*,VenName.* 


		
		$query = "SELECT  
		TRUNC(fesd.fvfi_closure_date-fesd.created_on) as ageingdays, 
		FesD.*,VenName.*
	 FROM
	 FUS_VEND_FEAS_IMPL FesD 
	  INNER JOIN 
		SIFY_VENDOR_MASTER  VenName ON fesd.fvfi_vend_id = VenName.vendor_id WHERE FesD.fvfi_feas_status is not null  and 
		 FesD.fcf_feasibility_id ='".$FeasbilityId."' and 
				VenName.vendor_id='".$VendorId."'"; 
				

	//	print_r($query);   
		$value=DB::ExecuteQuery($query);
		
		 
        return $value;
	}
function Load($FVFI_ID)
	{
		if ($loadedcbcusers = $this->LoadByPK(array($FVFI_ID)))
		{
			$this->SetValuesToMembers($loadedcbcusers[0]);
			return true;
		}
		else
		{
			return false;
		}
	}

function Insert($data,$vendor_id) { 

        $this->SetAllTableFields();
        $insertedId = 0; 
		$feasibility_id = trim($data[0]); 
		$feasibility_status = "";  
		$feas_status =  trim($data[1]); 				
		$feas_status1 =  trim($data[2]); 
		$feas_status2 =  trim($data[3]); 
		$feas_status3 =  trim($data[4]);     
		if (strtoupper($feas_status) == 'YES') {
			$feasibility_status = "Wireless Feasible";
		}elseif (strtoupper($feas_status1) == 'YES') {
			$feasibility_status = "Fiber Feasible"; 
		}elseif (strtoupper($feas_status2) == 'YES') {
			$feasibility_status = "Not Feasible"; 
		}elseif (strtoupper($feas_status3) == 'YES') {    
			$feasibility_status = "Rejection"; 			
		}   
		
		
		$mast_ht = trim($data[5]);
		$mast_type = trim($data[6]); 
		$feasible_by = trim($data[7]); 
		$fiber_dis_kms = "";    				  
		$non_feasible_reason = "";  
		$rejection_reason = "";  		 
		$subprovd_name = trim($data[8]);
		$otc = trim($data[9]);
		$arc = trim($data[10]);    				 
		$feas_remark = trim($data[11]);     
		$del_time = trim($data[12]);  
		$lattitude = trim($data[13]); 
		$longitude = trim($data[14]);  
		if($feas_status1 == 'Yes') {
			$fiber_dis_kms = trim($data[15]);   
		}
		if($feas_status2 == 'Yes') {
			$non_feasible_reason = trim($data[16]);   			
		}
		if($feas_status3 == 'Yes') {
			$rejection_reason = trim($data[17]);     			 
		}		
		date_default_timezone_set('Asia/Kolkata'); 

	    $date = date("d-M-Y h:i:s a");     
			
		$query = "insert into FUS_VEND_FEAS_IMPL(FVFI_ID,FCF_FEASIBILITY_ID,FVFI_FEAS_STATUS,FVFI_MAST_HT,FVFI_MAST_TYPE,FVFI_FEASIBLE_BY,FVFI_VEND_ID,FVFI_SUBPROVD_NAME,FVFI_OTC,FVFI_ARC,FVFI_FEAS_REMARK,FVFI_DEL_TIME,FVFI_LATTITUDE,FVFI_LONGITUDE,FVFI_ACTIVE_STATUS,FVFI_FIBER_DIS_KMS,FVFI_NF_REASON,FVFI_REJECTION,FVFI_CLOSURE_DATE,CREATED_ON) values(FUS_VEND_FEAS_IMPL_SEQ.nextval,'$feasibility_id','$feasibility_status','$mast_ht','$mast_type','$feasible_by','$vendor_id','$subprovd_name','$otc','$arc','$feas_remark','$del_time','$lattitude','$longitude','Y','$fiber_dis_kms','$non_feasible_reason','$rejection_reason',CURRENT_TIMESTAMP,CURRENT_TIMESTAMP)"; 
		// echo $date.'<br>'; echo $query; exit;  
		$value = DB::ExecuteQuery($query);                       
			//echo "<pre>";  
			//var_dump($value);exit;      
			
        //$success = $this->InsertRecord($this->GetValuesFromFields(), $insertedId);
		//echo $success."aaaaaaaaaa";exit;   
		//echo "checking123";exit;       
        return $value;  
    }

function Update($valuesArray = null) {
        $this->SetAllTableFields();
        if (null == $valuesArray)
            $valuesArray = $this->GetValuesFromFields();

        $result = $this->UpdateByPK(array($this->FVFI_ID), $valuesArray, $rowsUpdated);

        if (!$result)
            return false;

        $this->Load($this->FVFI_ID);

        return $result;
    }

function Delete($FVFI_ID = null) {
        if (null != $FVFI_ID) {
            $result = $this->DeleteByPK(array($FVFI_ID), $rowsDeleted);


            if (!$result)
                return false;
            return $result;
        }
    }

function SetValuesToMembers($fieldValuePair) {
        foreach ($fieldValuePair as $key => $value) {
            $this->$key = $value;
        }
    }

function SetAllTableFields() {
        if (null == $this->fieldsArray) {
            $this->fieldsArray = array(
	"FVFI_ID",
	"FVFI_CUST_NO",
	"FCF_FEASIBILITY_ID",
	"FVFI_ADDRESS",
	"FVFI_CITY",
	"FVFI_PINCODE",
	"FVFI_CONTCT_NO",
	"FVFI_CONTCT_NAME",
	"FVFI_PHONE1",
	"FVFI_PHONE2",
	"FVFI_REGION",
	"FVFI_LOCAL_LOOP",
	"FVFI_PROVIS_TYPE",
	"FVFI_PORT_BW",
	"FVFI_REQ_DATE",
	"FVFI_AGEING",
	"FVFI_COMP_DAYS",
	"FVFI_ACTIVE_STATUS",
	"FVFI_FEAS_STATUS",
	"FVFI_MAST_HT",
	"FVFI_MAST_TYPE",
	"FVFI_FEASIBLE_BY",
	"FVFI_VEND_ID",
	"FVFI_FIBER_DIS_KMS",
	"FVFI_OTC",
	"FVFI_ARC",
	"FVFI_FEAS_REMARK",
	"FVFI_DEL_TIME",
	"FVFI_NF_REASON",
	"FVFI_REJECTION",
	"FVFI_LATTITUDE",
	"FVFI_LONGITUDE",
	"FVFI_CLOSURE_DATE",
	"FVFI_PROVD_NAME",
	"FVFI_SUBPROVD_NAME",
           );
        }
    }

    function SetMemberValues($fieldValuesArray) {
        if (!empty($fieldValuesArray) > 0) {
            foreach ($fieldValuesArray as $field => $value) {
                $this->$field = $value;
            }
        }
    }
} 