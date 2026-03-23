<?php
//echo dirname(__FILE__); exit;
ob_start();
include_once("common.php");
session_start();
extract($_REQUEST);
//print_r($_SESSION); exit;
$vcustomer = new SIFY_FEASIB_VENDOR_MAPPING();
include_once(ROOTPATH.'classes/html2pdf/html2pdf.class.php');
//$results = $vcustomer->GetCustomerDetails($fid,$vid,$lmname);

 $sql_query = "select FCF_FEASIBILITY_ID,FVFI_VEND_ID,FVFI_FEAS_STATUS from fus_vend_feas_impl where FCF_FEASIBILITY_ID =".$feas_id." and FVFI_VEND_ID = ".$vendor_id." "; 
$feas_rslt = DB::ExecuteQuery($sql_query);
//print_r($feas_rslt); exit;

foreach($feas_rslt as $feasvalue){

    $results = $vcustomer->GetCustomerDetails($feasvalue['FCF_FEASIBILITY_ID'],$feasvalue['FVFI_VEND_ID'],$feasvalue['FVFI_FEAS_STATUS']);
    $result = $results[0];
   // print_r($results); exit;
    $vendor_query = "select partner_name,address,VENDOREMAILID from sify_vendor_master where vendor_id=" . $feasvalue['FVFI_VEND_ID'];
    $vendor_rslt = DB::ExecuteQuery($vendor_query);
    //print_r($vendor_rslt); exit;
    include_once('pending_feasibility_htmlpdf_test.php');
    $file_name = trim($feasvalue['FCF_FEASIBILITY_ID']).'_'.trim($feasvalue['FVFI_VEND_ID']).'_Proposal.pdf';
    $content = ob_get_clean();
    $html2pdf = new HTML2PDF('P','A4','en'); 
    $html2pdf->WriteHTML($content);  
    //$html2pdf->Output(dirname(__FILE__).'/upload/proposal/'.$file_name,'F');
    $html2pdf->Output($file_name,'I');


    // Document Update Query
    $query="update FUS_VEND_FEAS_IMPL set fvfi_proposal_doc='".$file_name."' where FCF_FEASIBILITY_ID=".$feasvalue['FCF_FEASIBILITY_ID']." and FVFI_VEND_ID = ".$feasvalue['FVFI_VEND_ID']." ";
    DB::ExecuteQuery($query);
    echo "PDF Created.";
 
}




?>