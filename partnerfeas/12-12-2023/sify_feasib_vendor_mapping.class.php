<?php

############################################################################
# ORGANIZATION : SIFY TECHNOLOGIES LIMITED
# DEVELOPED BY : Manikandan Ramar
# DATE         : 09-06-2020
# DESCRIPTION  : SIFY_FEASIB_VENDOR_MAPPING

############################################################################
include_once(ROOTPATH . 'db/oracledbobject.class.php');
include_once(ROOTPATH . "db/oracle_db.class.php");
class SIFY_FEASIB_VENDOR_MAPPING extends DBObject
{

    var $ID;
    var $FEASIBILITY_ID;
    var $VENDOR_ID;
    var $SIFY_ASSIGNED_BY;
    var $SIFY_ASSIGNED_DATE;
    var $VENDOR_COMPLETED_BY;
    var $VNEODR_COMPLETED_DATE;
    var $STATUS;
    var $SIFY_TEAM_STAUS;
    var $VENDOR_STATUS;

  

    function GetVendorDashboard($vendorID)
    {

        $query = "  SELECT partner_name, total, (ls_3_comleted + gt_3_comleted) AS COMPLETED ,(LS_3_PENDING +GT_3_PENDING) AS PENDING,LS_3_COMLETED,GT_3_COMLETED 
        ,LS_3_PENDING ,GT_3_PENDING ,VEND_ID FROM 
        (
        select partner_name,VEND_ID,count(1) total, 
        sum(case
           when vend_comp_age is not null and vend_comp_age between 0 and 3 then
            1
           else
            0
        end) ls_3_comleted,
        sum(case
           when vend_comp_age is not null and vend_comp_age > 3 then
            1
           else
            0
        end) gt_3_comleted,
        sum(case
           when vend_comp_age is null and vend_pend_age between 0 and 3 then
            1
           else
            0
        end) ls_3_pending,
        sum(case
           when vend_comp_age is null and vend_pend_age > 3 then
            1
           else
            0
        end) gt_3_pending
                   from (select partner_name,VEND_ID,feasibility_id,vend_status,vend_crea_on,
        case
        when  vend_crea_on is not null and vend_status <> 'Vendor_Pending' then
               trunc(vend_crea_on) -  feas_created_on 
        end as vend_comp_age,
        case
        when  vend_crea_on is not null and vend_status = 'Vendor_Pending' then
          trunc(sysdate) - trunc(vend_crea_on)
        end as vend_pend_age
        from (select  partner_name,VEND_ID,FEASIBILITY_ID,VEND_STATUS,feas_created_on,
        case
        when  vend_status <> 'Vendor_Pending' and vend_crea_on is not null then vend_crea_on
           when vend_status = 'Vendor_Pending' and vend_crea_on is null then vend_st_date
             else null end as vend_crea_on
        from fus_bso_vend_map_vw t,FUS_VEND_FEAS_MAP m where t.feasibility_id = m.fvfm_feas_id) t ) group by partner_name,VEND_ID
        )  where VEND_ID=" . $vendorID . "";
        $value = DB::ExecuteQuery($query);

        return $value;
    }

    function GetVendorCompletedDashboard($vendorID)
    {

        $query="select t.*,
        case
       
        when vend_status <> 'Vendor_Pending' and vend_crea_on is not null then vend_crea_on
       
        when vend_status = 'Vendor_Pending' and vend_crea_on is null then null
       
        else null end as vend_crea_on
       
        from fus_bso_vend_map_vw t 
        
        where vend_status <> 'Vendor_Pending' and VEND_ID=".$vendorID." ";
 
 
        $value = DB::ExecuteQuery($query);

        return $value;
    }


    function DownloadVendorCompletedInformation($vendorID)
    {
        $query="
        SELECT svm.partner_name as CUST_NAME,fesid.fcf_feasibility_id as FEASIBILITY_ID,cus.fcrc_cust_name as CustomerName,cus.FCRC_CUST_ID AS CUST_CODE,
        fesid.FCF_LOCALLOOP_TYPE AS FCF_LOCALLOOP_TYPE, fesid.FCF_CITY as City,fesid.fcf_state as state
      ,fesid.fcf_region as Region, cus.fcrc_cust_addr as Address,vm.fvfi_feas_status as status,vm.CREATED_ON
          FROM  
              sify_vendor_master SVM
      INNER JOIN 
            fus_vend_feas_impl VM ON SVM.VENDOR_ID = VM.FVFI_VEND_ID   and 
            VM.FVFI_VEND_ID=".$vendorID."
      INNER JOIN 
            fus_conn_feasibility fesid ON  VM.fcf_feasibility_id =fesid.fcf_feasibility_id 
      INNER JOIN fus_conn_req_cust cus ON fesid.fcrc_id = cus.fcrc_id
          ";
       
        $value = DB::ExecuteQuery($query);

        return $value;
    }
    function UpdateFeasibilityStatus($fid, $vid, $cID, $address, $mastheights, $masttype, $FeasibileBy, $deliverytime, $fiberdistance, $NonFeasibleReasons, $Rejection, $otc, $arc, $remarks, $latitude, $longitude, $subprovider, $fstatus, $vendorcity, $creadtedon)
    {

        $query = "insert into FUS_VEND_FEAS_IMPL values('" . $fid . "','Y','" . $fstatus . "'," . $mastheights . ",'" . $masttype . "','" . $FeasibileBy . "','" . trim($vid) . "'," . $fiberdistance . "," . $otc . "," . $arc . ",'" . $remarks . "','" . $deliverytime . "','" . $NonFeasibleReasons . "','" . $Rejection . "','" . $latitude . "','" . $longitude . "',SYSDATE,'" . $subprovider . "','" . $vendorcity . "',fus_vend_feas_impl_seq.nextval,'" . $creadtedon . "','')";
       // $value = DB::ExecuteQuery($query);
        //$query="update sify_feasib_vendor_mapping set status='completed', vendor_completed_date=sysdate where vendor_id=".$vid." and feasibility_id=".$fid;
        $value=DB::ExecuteQuery($query);
        //print_r($query);
		//sendemail($fid);
        return $value;
    }
	
	

    function GetSifyProviderCompletedDashboard($vid)
    {
        $query ='';
        if($vid != null && $vid != '')
        {
             $query="select t.*,
             case
            
             when vend_status <> 'Vendor_Pending' and vend_crea_on is not null then vend_crea_on
            
             when vend_status = 'Vendor_Pending' and vend_crea_on is null then null
            
             else null end as vend_crea_on
            
             from fus_bso_vend_map_vw t 
             
             where vend_status <> 'Vendor_Pending' and VEND_ID=".$vid." ";
            
        }
        else
        {
            $query="select t.*,
            case
           
            when vend_status <> 'Vendor_Pending' and vend_crea_on is not null then vend_crea_on
           
            when vend_status = 'Vendor_Pending' and vend_crea_on is null then null
           
            else null end as vend_crea_on
           
            from fus_bso_vend_map_vw t 
            
            where vend_status <> 'Vendor_Pending'";
        }

        $value = DB::ExecuteQuery($query);

        return $value;
    }


    function GetSifyProviderCompletedDashboardDownloadExcel($vid)
    {
        $query ='';
        if($vid != null && $vid != '')
        {
            $query="select t.*,
             case
            
             when vend_status <> 'Vendor_Pending' and vend_crea_on is not null then vend_crea_on
            
             when vend_status = 'Vendor_Pending' and vend_crea_on is null then null
            
             else null end as vend_crea_on
            
             from fus_bso_vend_map_vw t 
             
             where vend_status <> 'Vendor_Pending' and VEND_ID=".$vid." ";
        }
        else
        {
            $query="select t.*,
            case
           
            when vend_status <> 'Vendor_Pending' and vend_crea_on is not null then vend_crea_on
           
            when vend_status = 'Vendor_Pending' and vend_crea_on is null then null
           
            else null end as vend_crea_on
           
            from fus_bso_vend_map_vw t 
            
            where vend_status <> 'Vendor_Pending'";
        }

        $value = DB::ExecuteQuery($query);

        return $value;
    }

    function GetSifyProviderPendingDashboard($vendorid)
    {

        /**$query = "SELECT svm.partner_name as ProviderName,fesid.fcf_feasibility_id,cus.fcrc_cust_name as CustomerName,cus.FCRC_CUST_ID AS customercode,
           fesid.FCF_LOCALLOOP_TYPE AS FeasiblityType, fesid.FCF_CITY as City,fesid.fcf_state as state
         ,fesid.fcf_region as Region, cus.fcrc_cust_addr as Address,vm.status,vm.SIFY_ASSIGNED_DATE,VM.FEASIBILITY_STATUS,vm.MAST_HIEGHT
             FROM  
                 sify_vendor_master SVM
         INNER JOIN 
               sify_feasib_vendor_mapping VM ON SVM.VENDOR_ID = VM.VENDOR_ID and vm.status is null
         INNER JOIN 
               fus_conn_feasibility fesid ON  VM.FEASIBILITY_ID =fesid.fcf_feasibility_id 
         INNER JOIN fus_conn_req_cust cus ON fesid.fcrc_id = cus.fcrc_id";**/
        $query = "select feas.*, vm.vendor_name, vm.vendorcode,vm.vendor_id

  from (select *

          from (with t as (select b.fcf_feasibility_id as feasibility_id,

                                  a.fcrc_cust_name cust_name,
                                  a.fcrc_cust_id cust_code,

                                  b.fcf_city city,

                                  b.fcf_state state,

                                  b.fcf_pin pincode,

                                  b.fcf_status status,

                                  b.fcf_remarks sales_remarks,

                                  b.fcf_created_on created_on,

                                  (b.fcf_address1 || ',' || b.fcf_address2 || ',' ||

                                  b.fcf_address3) as address,

                                  b.fcf_localloop_type,

                                  fcf_sifyonnet_fiber,

                                  case

                                    when fcf_localloop_type = 'Wireless' and

                                         fcf_sifyonnet_fiber is null then

                                     'Wireless'

                                    when fcf_sifyonnet_fiber = 'Fiber' and

                                         fcf_localloop_type is null then

                                     'Fiber'

                                    when fcf_sifyonnet_fiber = 'Fiber' and

                                         fcf_localloop_type = 'Wireless' then

                                     'Wireless / Fiber'

                                  end as lastmile

                             from fus_conn_req_cust a, fus_conn_feasibility b

                            where a.fcrc_id = b.fcrc_id

                              and b.fcf_status = 'Y'

                              and a.fcrc_cust_name is not null

                              and b.fcf_cust_type = 'SFA'

                             and (trunc(sysdate) - trunc(b.fcf_created_on)) <= 90

                              and (b.fcf_localloop_type = 'Wireless' or

                                  b.fcf_sifyonnet_fiber = 'Fiber')

                            order by fcf_feasibility_id desc)

                 select t.*,

                        wsg.fcfb_wireless_option wsg_status,

                        fib.fcff_fibre_selection fib_status,

                        wsg.fcfb_mast_height     wsg_mst_ht,

                        wsg.fcfb_mast_type       wsg_mst_tpe

                   from t

                   left join fus_conn_fto_bb wsg

                     on wsg.fcf_feasibility_id = t.feasibility_id

                    and wsg.fcfb_status = 'Y'

                    and nvl(wsg.fcfb_wireless_option, 'NA') in

                        ('Feasible', 'Non Feasible')

                   left join fus_conn_fto_fiber fib

                     on fib.fcf_feasibility_id = t.feasibility_id

                    and fib.fcff_status = 'Y'

                    and nvl(fib.fcff_fibre_selection, 'NA') in

                        ('Feasible', 'Non Feasible'))

                  where ((wsg_status is not null and wsg_status = 'Feasible' and

                        wsg_mst_ht > '12' and wsg_mst_tpe = 'Pole') or

                        (fib_status in ('Feasible', 'Non Feasible')))

        ) feas

  join FUS_BSO_VEND_CITYS vc on upper(vc.cityname) = upper(feas.city) and vc.activestatus = 'Y'

  join sify_vendor_master vm on vm.vendor_id = vc.vendorid and upper(vm.status)= 'Y' 

  where vm.vendor_id=" . $vendorID . " and  feas.feasibility_id not in (select fvfi.fcf_feasibility_id from FUS_VEND_FEAS_IMPL fvfi where fvfi.fvfi_vend_id = " . $vendorID . ")";

        $value = DB::ExecuteQuery($query);

        return $value;
    }
     
    function GetVendorPendingDashboard($vendorID)
    {
         $query ='';
     if($vendorID  != null && $vendorID != '')
     {
        /*$query = "
        
        select distinct PARTNER_NAME,VENDORCODE,CUST_NAME,VEND_ID,FEASIBILITY_ID,FEAS_CREATED_ON,FEAS_CITY,ADDRESS,LASTMILE,STATE,PINCODE,WSG_MST_HT,WSG_MST_TPE,FEASIBILITY_STATUS,SALES_REMARKS,PORT_BW,PORT_BW_TYPE,PHONE1,PHONE2,REQ_CONT_NO,SALES_PERSON,WSG_REMARKS,VEND_CITY,VEND_MST_HGT,VEND_MST_TYPE,VEND_FIB_KMS,VEND_OTC,VEND_ARC,FVFI_FEAS_STATUS,VEND_REM,FVFI_FEASIBLE_BY,FVFI_DEL_TIME,FVFI_LATTITUDE,FVFI_LONGITUDE,FVFI_NF_REASON,FVFI_REJECTION,FVFI_SUBPROVD_NAME,FVFI_FEAS_REMARK,VEND_CREA_ON,VEND_STATUS,VEND_ST_DATE,AGEING,VEND_CREA_ON,
         case
        
         when vend_status <> 'Vendor_Pending' and vend_crea_on is not null then vend_crea_on
        
         when vend_status = 'Vendor_Pending' and vend_crea_on is null then null
        
         else null end as vend_crea_on
        
         from fus_bso_vend_map_vw t, FUS_VEND_FEAS_MAP vf  where vend_status = 'Vendor_Pending' 
		 and vf.fvfm_feas_id = t.feasibility_id	and VEND_ID=" . $vendorID . "";*/
		 $query = "select distinct FEASIBILITY_ID,CUST_NAME,FEAS_CITY,fcf.STATE,PINCODE,fcf.STATUS,FCF_CUST_TYPE,SALES_REMARKS,FEAS_CREATED_ON,fcf.ADDRESS,SALES_PERSON,LASTMILE,FCF_PORT_BW PORT_BW,FCF_PORT_BW_TYPE PORT_BW_TYPE,PHONE1,PHONE2,REQ_CONT_NO,WSG_STATUS,WSG_MST_HT,WSG_MST_TPE,VENDOR_ID VEND_ID,
		PARTNER_NAME,priority from 
		(select distinct b.fcf_feasibility_id as feasibility_id,
						a.fcrc_cust_name cust_name,
						b.fcf_city feas_city,
						b.fcf_state state,
						b.fcf_pin pincode,
						b.fcf_status status,
						fcf_cust_type,
						a.fcrc_sales_remark sales_remarks,
						trunc(wsg.fcfb_created_on) feas_created_on,
						(b.fcf_address1 || ',' || b.fcf_address2 || ',' ||
						b.fcf_address3) as address,
						b.fcf_created_by as sales_person,
						b.fcf_localloop_type lastmile,
						b.fcf_port_bw,
						b.fcf_port_bw_type,
						b.fcf_phone1 phone1,
						b.fcf_phone2 phone2,
						a.fcrc_req_contno req_cont_no,
						fcf_sifyonnet_fiber,
						fcfb_wireless_option wsg_remarks,
						wsg.fcfb_wireless_option wsg_status,
						wsg.fcfb_mast_height wsg_mst_ht,
						wsg.fcfb_mast_type wsg_mst_tpe,'P1' priority,null fvfm_vend_id
		  from fus_conn_req_cust a, fus_conn_feasibility b, fus_conn_fto_bb wsg

		 where a.fcrc_id = b.fcrc_id
		   and b.fcf_status = 'Y'
			   and wsg.fcf_feasibility_id = b.fcf_feasibility_id
		   and wsg.fcfb_status = 'Y'
		   and wsg.mast_height_exceed is not null
		   union all
		   select distinct b.fcf_feasibility_id as feasibility_id,
						a.fcrc_cust_name cust_name,
						b.fcf_city feas_city,
						b.fcf_state state,
						b.fcf_pin pincode,
						b.fcf_status status,
						fcf_cust_type,
						a.fcrc_sales_remark sales_remarks,
						trunc(t.fvfm_created_on) feas_created_on,
						(b.fcf_address1 || ',' || b.fcf_address2 || ',' ||
						b.fcf_address3) as address,
						b.fcf_created_by as sales_person,
						b.fcf_localloop_type lastmile,
						b.fcf_port_bw,
						b.fcf_port_bw_type,
						b.fcf_phone1 phone1,
						b.fcf_phone2 phone2,
						a.fcrc_req_contno req_cont_no,
						fcf_sifyonnet_fiber,
						fcfb_wireless_option wsg_remarks,
						wsg.fcfb_wireless_option wsg_status,
						wsg.fcfb_mast_height wsg_mst_ht,
						wsg.fcfb_mast_type wsg_mst_tpe,'P2' priority,t.fvfm_vend_id
		  from fus_conn_req_cust a, fus_conn_feasibility b,
		   fus_conn_fto_bb wsg,FUS_VEND_FEAS_MAP t 
		 where a.fcrc_id = b.fcrc_id
		   and b.fcf_status = 'Y'
		   and wsg.fcf_feasibility_id = b.fcf_feasibility_id and t.fvfm_feas_id = wsg.fcf_feasibility_id
		   and wsg.fcfb_status = 'Y'
		  ) fcf , FUS_BSO_VEND_CITYS vc,sify_vendor_master vm 
		   where upper(fcf.state) = upper(vc.state) and vc.vendorid = vm.vendor_id and fcf.fvfm_vend_id = vm.vendor_id
		   and vm.vendor_id = ".$vendorID." 
		   and feasibility_id not in 
		   (select fvfi.fcf_feasibility_id
					from FUS_VEND_FEAS_IMPL fvfi
				   where fvfi.fvfi_active_status = 'Y' and fvfi_vend_id = ".$vendorID.")";
     }
     else
     {
         $query="
         select t.*,
          case
         
          when vend_status <> 'Vendor_Pending' and vend_crea_on is not null then vend_crea_on
         
          when vend_status = 'Vendor_Pending' and vend_crea_on is null then null
         
          else null end as vend_crea_on
         
          from fus_bso_vend_map_vw t  where vend_status = 'Vendor_Pending'";
     }

        
     $value = DB::ExecuteQuery($query);
      
     return $value;
    }

    function GetVendorPendingDashboardDownload($vendorID)
    {

        $query ='';
        if($vendorID  != null && $vendorID != '')
        {
            $query = "
        
            select t.*,
             case
            
             when vend_status <> 'Vendor_Pending' and vend_crea_on is not null then vend_crea_on
            
             when vend_status = 'Vendor_Pending' and vend_crea_on is null then null
            
             else null end as vend_crea_on
            
             from fus_bso_vend_map_vw t  where vend_status = 'Vendor_Pending' and VEND_ID=" . $vendorID . "";
        }
        else
        {
            $query="
                select t.*,
                case
                
                when vend_status <> 'Vendor_Pending' and vend_crea_on is not null then vend_crea_on
                
                when vend_status = 'Vendor_Pending' and vend_crea_on is null then null
                
                else null end as vend_crea_on
                
                from fus_bso_vend_map_vw t  where vend_status = 'Vendor_Pending'";
        }
   
           
        $value = DB::ExecuteQuery($query);
         
        return $value;
       
    }


    function GetVendorName($vendorID)
    {
        $query = "select partner_name from sify_vendor_master where vendor_id=" . $vendorID;

        $value = DB::ExecuteQuery($query);

        return $value;
    }

    function GetCustomerDetails($fID,$vid,$LM = null)
    {
        $query = "select * from fus_bso_vend_map_vw  where  vend_id=".$vid." and FEASIBILITY_ID='".$fID."'"; 

        $value = DB::ExecuteQuery($query);

        return $value;
    }

    function GetFeasibiityAssignedDate($fID, $vid)
    {
        $query = "select fcf_created_on from fus_conn_feasibility where fcf_feasibility_id='" . $fID . "'";

        $value = DB::ExecuteQuery($query);

        return $value;
    }

    function SIFY_FEASIB_VENDOR_MAPPING($ID = null)
    {

        parent::DBObject("SIFY_FEASIB_VENDOR_MAPPING", array("ID"));
        $result = array();
        if (null != $ID) {
            $this->ID = $ID;
            $result = $this->Load($this->ID);
        }
        return $result;
    }

    function Load($ID)
    {
        if ($loadedcbcusers = $this->LoadByPK(array($ID))) {
            $this->SetValuesToMembers($loadedcbcusers[0]);
            return true;
        } else {
            return false;
        }
    }

    function Insert()
    {

        $this->SetAllTableFields();
        $insertedId = 0;

        $success = $this->InsertRecord($this->GetValuesFromFields(), $insertedId);

        return $success;
    }

    function Update($valuesArray = null)
    {
        $this->SetAllTableFields();
        if (null == $valuesArray)
            $valuesArray = $this->GetValuesFromFields();

        $result = $this->UpdateByPK(array($this->ID), $valuesArray, $rowsUpdated);

        if (!$result)
            return false;

        $this->Load($this->ID);

        return $result;
    }

    function Delete($ID = null)
    {
        if (null != $ID) {
            $result = $this->DeleteByPK(array($ID), $rowsDeleted);


            if (!$result)
                return false;
            return $result;
        }
    }

    function SetValuesToMembers($fieldValuePair)
    {
        foreach ($fieldValuePair as $key => $value) {
            $this->$key = $value;
        }
    }

    function SetAllTableFields()
    {
        if (null == $this->fieldsArray) {
            $this->fieldsArray = array(
                "ID",
                "FEASIBILITY_ID",
                "VENDOR_ID",
                "SIFY_ASSIGNED_BY",
                "SIFY_ASSIGNED_DATE",
                "VENDOR_COMPLETED_BY",
                "VNEODR_COMPLETED_DATE",
                "STATUS",
                "SIFY_TEAM_STAUS",
                "VENDOR_STATUS",
            );
        }
    }

    function SetMemberValues($fieldValuesArray)
    {
        if (!empty($fieldValuesArray) > 0) {
            foreach ($fieldValuesArray as $field => $value) {
                $this->$field = $value;
            }
        }
    }
	
	// Added by Ayyanar 27-03-2023
    function send_mail($to,$subject,$from,$type,$name,$pdfdoc){
      
        $mime_boundary="==Multipart_Boundary_x".md5(mt_rand())."x";
          
         // now we'll build the message headers
         $headers = "From: $from\r\n" .
         "MIME-Version: 1.0\r\n" .
         "Content-Type: multipart/mixed;\r\n" .
        " boundary=\"{$mime_boundary}\"";
          $message="Dear Team," . "\n\n";
		  $message .="BSO Feasibility & Commercial Proposal and further detail check with attachment." . "\n\n";
          $message .= "With Best Regards, " . "\n". "Fusion Support, " ."\n" . "Sify Technologies Limited.";
          $message = "This is a multi-part message in MIME format.\n\n" .
          "--{$mime_boundary}\n" .
          "Content-Type: text/plain; charset=\"iso-8859-1\"\n" .
          "Content-Transfer-Encoding: 7bit\n\n" .
           $message . "\n\n";
      
      
              $file = fopen($pdfdoc,'rb');
              $data = fread($file,filesize($pdfdoc));
              fclose($file);
              $data = chunk_split(base64_encode($data));
           
           $message .= "--{$mime_boundary}\n" .
              "Content-Type: {$type};\n" .
              " name=\"{$name}\"\n" .
              "Content-Disposition: attachment;\n" .
              " filename=\"{$name}\"\n" .
              "Content-Transfer-Encoding: base64\n\n" .
           $data . "\n\n";
      
        $message.="--{$mime_boundary}--\n";
        // now we just send the message
        if (@mail($to, $subject, $message, $headers)){
            return true;
        }else{
          return false;
        }
    }
	

	
}
