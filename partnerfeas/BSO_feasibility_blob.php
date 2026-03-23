<?php 

ob_start();
error_reporting(0);
include_once("common.php");
session_start();
extract($_REQUEST);
//print_r($_SESSION); exit;

	$user = $_SESSION['USER_SESSION']->UserName;

	$vcustomer = new SIFY_FEASIB_VENDOR_MAPPING();
	$path = dirname(__FILE__).'/upload/proposal/';

	/////////////////////////////////// Query Section  /////////////////////////////
	$blob_query = "select distinct v.fcf_feasibility_id,
		v.FVFI_VEND_ID,
		v.fvfi_feas_status,
		v.fvfi_proposal_doc,
		v.FVFI_CLOSURE_DATE
		From fus_vend_feas_impl v 
		where
		v.fvfi_proposal_doc is not null
		and upper(v.fvfi_feas_status) in ('FIBER FEASIBLE','WIRELESS FEASIBLE','BROADBAND_FEASIBLE')
		and v.FVFI_CLOSURE_DATE > to_date('01-JUN-24')
		and v.fvfi_proposal_doc not in(select FILE_NAME from fus_vend_feas_impl_blob where status = 'Y')
		/*and v.FCF_FEASIBILITY_ID in(3186648)
        and v.FVFI_VEND_ID in(562)*/
		order by v.FVFI_CLOSURE_DATE desc";
	$blob_datas = DB::ExecuteQuery($blob_query);
	//print_r($blob_datas); exit;

	foreach ($blob_datas as $blob_data) {
        //print_r($blob_data); exit;
		$fileName = $blob_data['FVFI_PROPOSAL_DOC'];
        $extension = 'pdf';
        
        if($blob_data['FVFI_PROPOSAL_DOC']){
            $feas_id = $blob_data['FCF_FEASIBILITY_ID'];
            $vendor_id = $blob_data['FVFI_VEND_ID'];
            $filePath = $path.$blob_data['FVFI_PROPOSAL_DOC'];
            $fileContent = file_get_contents($filePath); // Read file in binary
            $fileSize = filesize($filePath);
            $fileType = 'application/pdf';
			$feas_status = $blob_data['FVFI_FEAS_STATUS'];
			if($fileSize>0){
            	$file = Blob_Existing_File_Upload($fileName,$fileContent,$fileSize,$fileType,$user,$feas_id,$vendor_id,'fus_vend_feas_impl_blob',$feas_status,'BSO_PROPOSAL');
			}
            
        }

    }

	if($file){

		echo 'File uploaded';
		exit;
	}else{
		echo 'File not uploaded!';
		exit;
	}

	

function Blob_Existing_File_Upload($fileName,$fileContent,$fileSize,$fileType,$user,$feas_id,$vendor_id,$table_name,$feas_status,$modulename){
	
	// $AlreadyThere = DB::ExecuteQuery("select * from ".$table_name." where FEAS_ID='".$feas_id."' and VENDOR_ID = '".$vendor_id."' and STATUS='Y' ");

	// if(!empty($AlreadyThere)){
	// 	// Update Existing File
	// 	$UpdateQuery = "update ".$table_name." set STATUS='N' where FEAS_ID='".$feas_id."' and VENDOR_ID = '".$vendor_id."' and STATUS='Y' ";
	// 	DB::ExecuteNonQuery($UpdateQuery);
	// }

	$query = "insert into ".$table_name." (FILE_ID, FILE_NAME,FILE_TYPE,FILE_SIZE,FILE_DATA,FEAS_ID,VENDOR_ID,FILE_LABEL_NAME,MODULE_NAME,STATUS,UPLOADED_BY,UPLOADED_ON) values(".$table_name."_seq.NEXTVAL,'".$fileName."','".$fileType."','".$fileSize."',EMPTY_BLOB(),".$feas_id.",'".$vendor_id."','".$feas_status."','".$modulename."','Y','".$user."',sysdate) returning FILE_DATA into :FILE_DATA";


	$OraDB= DB::OpenConnection();			
	$Stmt = oci_parse($OraDB,$query);		 
	$Blob = oci_new_descriptor($OraDB,OCI_D_LOB);

	$rslt = DB::ExecuteQuery("SELECT MAX(FILE_ID) AS MAX_ID FROM ".$table_name." ");
    
	if($rslt[0]['MAX_ID']){
		$FILE_ID = $rslt[0]['MAX_ID'];
	}else{
		$FILE_ID = 1;
	}
	//echo $FILE_ID; exit;
	oci_bind_by_name($Stmt, ":FILE_ID",$FILE_ID);
	oci_bind_by_name($Stmt, ":FILE_DATA", $Blob, -1, OCI_B_BLOB);
	oci_execute($Stmt,OCI_DEFAULT);

	$Blob->save($fileContent);
			
	oci_commit($OraDB);
	$Blob->close() ;
	oci_close($OraDB);
	//fclose($ImageFile);	
	return true;
}


