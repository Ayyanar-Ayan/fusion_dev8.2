<?php
//echo dirname(__FILE__); exit;
ob_start();
include_once("common.php");
session_start();
extract($_REQUEST);
//print_r($_SESSION); exit;
$vcustomer = new SIFY_FEASIB_VENDOR_MAPPING();
include_once(ROOTPATH.'classes/html2pdf/html2pdf.class.php');
$results = $vcustomer->GetCustomerDetails($fid,$vid,$lmname);
//$results = $vcustomer->GetCustomerDetails('1015570','1','Wireless');
$result = $results[0];
//$fstatus  = 'Wireless Feasible';
//print_r($result); exit;

$vendor_query = "select partner_name,address,VENDOREMAILID from sify_vendor_master where vendor_id=" . $vid;
$vendor_rslt = DB::ExecuteQuery($vendor_query);

include_once('pending_feasibility_htmlpdf.php');
$file_name = trim($fid).'_'.trim($vid).'_Proposal.pdf';
$content = ob_get_clean();
$html2pdf = new HTML2PDF('P','A4','en'); 
$html2pdf->WriteHTML($content);  
$html2pdf->Output(dirname(__FILE__).'/upload/proposal/'.$file_name,'F');

/////////////////////////////// PDF Send to email ///////////////////////////////////////////////////

$to= $result['SALES_PERSON'].'@sifycorp.com';
//$to= 'ayyanarappan.rayan@sifycorp.com';
$subject="BSO Proposal for ".$params['fstatus'];
$from = stripslashes('SifyApp Alerts')."<".stripslashes('sifyapp.alerts@sifycorp.com').">";
$type = 'application/pdf';
$pdfdoc = dirname(__DIR__).'/partnerfeas/upload/proposal/'.$file_name;

$vcustomer->send_mail($to,$subject,$from,$type,$file_name,$pdfdoc);

// Document Update Query
$query="update FUS_VEND_FEAS_IMPL set fvfi_proposal_doc='".$file_name."' where FCF_FEASIBILITY_ID=".$fid." and FVFI_VEND_ID = ".$vid." ";
$value=DB::ExecuteQuery($query);


?>