<?php 

/*ob_start();
include_once("common.php");
session_start();
extract($_REQUEST);
//print_r($_SESSION); exit;
$vcustomer = new SIFY_FEASIB_VENDOR_MAPPING();


	$sql_query = "select FCF_FEASIBILITY_ID,FVFI_VEND_ID,FVFI_FEAS_STATUS from fus_vend_feas_impl where FCF_FEASIBILITY_ID =".$feas_id." and FVFI_VEND_ID = ".$vendor_id." "; 
	$feas_rslt = DB::ExecuteQuery($sql_query);
	
	$path = dirname(__FILE__).'/upload/proposal/';

	foreach($feas_rslt as $feasvalue){

		$results = $vcustomer->GetCustomerDetails($feasvalue['FCF_FEASIBILITY_ID'],$feasvalue['FVFI_VEND_ID'],$feasvalue['FVFI_FEAS_STATUS']);
		$result = $results[0];

		$vendor_query = "select partner_name,address,VENDOREMAILID from sify_vendor_master where vendor_id=" . $feasvalue['FVFI_VEND_ID'];
		$vendor_rslt = DB::ExecuteQuery($vendor_query);
		
		$file_name = trim($feasvalue['FCF_FEASIBILITY_ID']).'_'.trim($feasvalue['FVFI_VEND_ID']).'_Proposal.pdf';
		genpdf($vendor_rslt,$result,$path,$file_name);
		
		// Document Update Query
		$query="update FUS_VEND_FEAS_IMPL set fvfi_proposal_doc='".$file_name."' where FCF_FEASIBILITY_ID=".$feasvalue['FCF_FEASIBILITY_ID']." and FVFI_VEND_ID = ".$feasvalue['FVFI_VEND_ID']." ";
		DB::ExecuteQuery($query);
		echo "PDF Created.";
	 
	}*/
	
	genpdf();
	
	function genpdf($vendor_rslt,$result,$path,$file_name){
		include_once(ROOTPATH.'classes/tcpdf/tcpdf.php');
		
		$pdf = new TCPDF(PDF_PAGE_ORIENTATION, PDF_UNIT, PDF_PAGE_FORMAT, true, 'UTF-8', false);
		
			
	   // $pdf->SetProtection(array('modify','copy','print'), trim($temparray['app_password']), null, 0, null);
		// set document information
		$pdf->SetCreator(PDF_CREATOR);
		$pdf->SetAuthor('Sify');
		$pdf->SetTitle('Proposal Letter');
		$pdf->SetSubject('Proposal Letter');
		//$pdf->SetKeywords('TCPDF, PDF, example, test, guide');
		
		//set default header information
		//define('PDF_HEADER_LOGO',BASE_URL('assets/images/sify_logos.jpg'));
		//$tcpdf->SetHeaderData(PDF_HEADER_LOGO, PDF_HEADER_LOGO_WIDTH, PDF_HEADER_TITLE.' 001', PDF_HEADER_STRING, array(0,65,256), array(0,65,127));
		$pdf->setPrintHeader(false);
		//$pdf->SetHeaderData(PDF_HEADER_LOGO, PDF_HEADER_LOGO_WIDTH, '', '', array(6,13,13), array(6,13,13));

		//$pdf->setFooterData(array(0,65,0), array(0,65,127));
		
		//set header  textual styles
		$pdf->setHeaderFont(Array(PDF_FONT_NAME_MAIN, '', PDF_FONT_SIZE_MAIN));
		//set footer textual styles
		$pdf->setFooterFont(Array(PDF_FONT_NAME_DATA, '', PDF_FONT_SIZE_DATA));
		
		//set default monospaced textual style
		$pdf->SetDefaultMonospacedFont(PDF_FONT_MONOSPACED);
		
		// set default margins
		$pdf->SetMargins(PDF_MARGIN_LEFT, PDF_MARGIN_TOP, PDF_MARGIN_RIGHT);
		// Set Header Margin
		$pdf->SetHeaderMargin(PDF_MARGIN_HEADER);
		// Set Footer Margin
		
		$pdf->SetFooterMargin(PDF_MARGIN_FOOTER);
		
		
		// set auto for page breaks
		$pdf->SetAutoPageBreak(TRUE, PDF_MARGIN_BOTTOM);
		
		// set image for scale factor
		$pdf->setImageScale(PDF_IMAGE_SCALE_RATIO);
		
		// it is optional :: set some language-dependent strings
		// set some language-dependent strings (optional)
		if (@file_exists(dirname(__FILE__).'/lang/eng.php')) {
			require_once(dirname(__FILE__).'/lang/eng.php');
			$pdf->setLanguageArray($l);
		}
		
		// set default font for subsetting mode
	   // $pdf->setFontSubsetting(true);
		
		// Set textual style
		// dejavusans is an UTF-8 Unicode textual style, on the off chance that you just need to
		// print standard ASCII roasts, you can utilize center text styles like
		// helvetica or times to lessen record estimate.
		//$pdf->SetFont('dejavusans', '', 14, '', true);
		
		// Add a new page
		// This technique has a few choices, check the source code documentation for more data.
		$pdf->SetFont('helvetica', '', 12);
		$pdf->AddPage();
		
		
		// set text shadow for effect
		//$pdf->setTextShadow(array('enabled'=>true, 'depth_w'=>0.2, 'depth_h'=>0.2, 'color'=>array(196,197,198), 'opacity'=>1, 'blend_mode'=>'Normal'));
		$hr_logo = dirname(__DIR__).'/sify_appraisal/images/hr_logo.jpg';
		$sify_logo = dirname(__DIR__).'/sify_appraisal/images/SifyGreen_JPG.jpg';
		$pdf->Image($hr_logo, 20, 15, 30, '', 'JPG', '', 'T', false, 300, 'L', false, false, 0,     false, false, false);
		$pdf->Image($sify_logo, 20, 15, 35, '', 'JPG', '', 'T', false, 300, 'R', false, false, 0,     false, false, false);
		$pdf->setCellPadding(0);
		$pdf->Ln(25);

	   $data = appraisal_template($vendor_rslt,$result);

		//$pdf->writeHTML($template, true, false, false, false, '');


		$pdf->writeHTMLCell(0, 0, '', '', $data['template1'], 0, 1, false, true, 'L', false);
		$pdf->Ln(0);
		$pdf->writeHTMLCell(0, 0, '', '', $data['template2'], 0, 1, false, true, 'C', false);
		$pdf->Ln(4);
		$pdf->writeHTMLCell(0, 0, '', '', $data['template3'], 0, 1, false, true, 'L', false);
		

		//$pdf->writeHTMLCell(0, 0, '', '', $data['template2'], 0, 1, false, true, 'L', false);

		 $pdf->setFontStretching(100);

		// reset font spacing
		$pdf->setFontSpacing(0);

		//$pdf->Output($path.$file_name, 'F');
		$pdf->Output($file_name, 'I');

		//$pdf->writeHTML($template2, true, false, false, false, '');

	}
	
	
	function appraisal_template($vendor_rslt,$result){
		
		
		$data['template1'] = '<div>'.Date('d-M-Y').'<br /><br />
                                '.$tempdata["app_tit"].'.'.$tempdata["app_name"].'<br />
                                Emp. No. '.$tempdata["app_empno"].' <br /><br />
                                Dear '.$tempdata["app_fname"].', <br />
                                </div>';

            $data['template2'] = '<span><strong>  SUB : PERFORMANCE REVIEW '.date("Y",strtotime("-1 year")).'-'.Date('Y').'</strong></span>';

            $data['template3'] = '<span>On assessing your performance during the review period April '.date("Y",strtotime("-1 year")).' to March '.Date('Y').', your performance has been rated as "<strong>'.htmlspecialchars($tempdata["app_rating"]).'</strong>". <br /><br /><br />

            On the basis of performance evaluation, your Total Cost to Company (TCTC) package has been revised to <b>Rs.'.$app_rev_total_ctc.'/-</b> per annum with effect from '.$tempdata["effect_date"].'. <br /><br /><br />
            
            All other terms and conditions of your employment remain unaltered. <br /><br /><br />

            For clarifications if any, you may please raise a ticket on HR Helpdesk.  <br /><br /><br />

            We look forward to your continued contribution towards the success of the company. <br /><br /><br />

            <b>Warm Regards</b> <br />

            <img src="@'.base64_encode(file_get_contents($image_sign)).'" /> <br />

            <b>Lalith Sharma</b> <br />
            <b>CHRO</b>

            </span>';
		
	}

