<?php

############################### GEN PDF #####################################
ob_start();
//set_time_limit(0);
include_once('common.php');
include("customer_api_file.php");
$sessionId  =  $_REQUEST['sessionId'];
$customer_number = Getcustomer_accountno($sessionId);
//FUSIONPAGE::Initialize(NOHEADER);
include_once(ROOTPATH.'customer_feasibility/html2pdf.class.php');
include_once('pdf_html_file.php');
$content = ob_get_clean();
$html2pdf = new HTML2PDF('P','A4','en'); 
$html2pdf->WriteHTML($content);  
$html2pdf->Output("Customer-feas".$_REQUEST['feas_id'].'.pdf','D');
##############################################################################
?>