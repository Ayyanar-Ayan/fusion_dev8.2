<?php
exit;
include_once("oracle_db_cron.class.php");
ini_set('memory_limit', '256M');
error_reporting(0);
$file_data = array();
if (($handle = fopen("cp_test_mail_15-03-24.csv", "r")) !== FALSE) {  
	while (($handle_data = fgetcsv($handle, 1000, ",")) !== FALSE) {
		$handle_data = array_filter($handle_data);
		//print_r($handle_data); 
		if (!empty($handle_data)) {
			$file_data[] = $handle_data;
		}
	}
	fclose($handle);
}
array_shift($file_data);


//echo count($file_data); 
//print_r($file_data); exit;
$i=1159;
 foreach ($file_data as $line => $data) {
     $tomail = $data[0];
     $cc = $data[1].','.$data[2];
    send_mail($tomail,$cc,$data[1],$data[2],$i);
	$i++;
 }
//$tomail = "prabu.narayanasamy@sifycorp.com,janakiraman.dinakaran@sifycorp.com";
//$ccmail = "janakiraman.thulasi@gmail.com,prabunpk@gmail.com";
//$tomail = "prabu.narayanasamy@sifycorp.com,janakiraman.dinakaran@sifycorp.com";
//$ccmail = "janakiraman.thulasi@gmail.com,prabunpk@gmail.com";
//send_mail($tomail,$ccmail);

function send_mail($to,$cc,$cc1,$cc2,$in){

	$bcc = "sify.financecontroller@sifycorp.com";
    $subject = 'Intimation about the Sify Online Invoice Portal';
    $message = "<html><body><p style='margin-left:0cm;mso-list:l4 level1 lfo3'>Dear Customer,<p>". 
    
    "<p style='margin-left:0cm;mso-list:l4 level1 lfo3'>We are happy to announce the official launch of our Online Invoice Portal.</p>".
    "<p style='margin-left:0cm;mso-list:l4 level1 lfo3'>This portal will bring a seamless and user-friendly platform for you to access invoices and statement of accounts online.</p>".
    "<p style='margin-left:0cm;mso-list:l4 level1 lfo3'>It avoids multiple communication channels and quicker dispute resolution if any.</p>".
	
	"<p style='margin-left:0cm;mso-list:l4 level1 lfo3'><u>Key Features of Online Invoice Portal:</u></p>".
	
	"<ul style='margin-top:0cm' type='disc'>
		<li class='MsoListParagraph' style='margin-left:0cm;mso-list:l4 level1 lfo3'>
        <b><u><span lang='EN-US' >Accessible Anytime, Anywhere:</span></u></b>
        <span lang='EN-US' >With our online portal, you can now access and manage invoices from anywhere.<o:p></o:p></span>
		</li>
	</ul>".	
	"<ul style='margin-top:0cm' type='disc'>
		<li class='MsoListParagraph' style='margin-left:0cm;mso-list:l4 level1 lfo3'>
        <b><u><span lang='EN-US' >User-Friendly Interface: </span></u></b>
        <span lang='EN-US' >We have designed an interface to ensure a smooth and efficient user experience. Navigating through the portal is now simple.<o:p></o:p></span>
		</li>
	</ul>".
	"<ul style='margin-top:0cm' type='disc'>
		<li class='MsoListParagraph' style='margin-left:0cm;mso-list:l4 level1 lfo3'>
        <b><u><span lang='EN-US' >Mobile Compatibility: </span></u></b>
        <span lang='EN-US' >Whether you're using a computer, tablet, or smartphone, its fully optimized for various devices.<o:p></o:p></span>
		</li>
	</ul>".
	"<ul style='margin-top:0cm' type='disc'>
		<li class='MsoListParagraph' style='margin-left:0cm;mso-list:l4 level1 lfo3'>
        <b><u><span lang='EN-US' >Real-Time Dashboard: </span></u></b>
        <span lang='EN-US' >Gain immediate insights into your payable to Sify with a dynamic and visual dashboard.<o:p></o:p></span>
		</li>
	</ul>".
	"<ul style='margin-top:0cm' type='disc'>
		<li class='MsoListParagraph' style='margin-left:0cm;mso-list:l4 level1 lfo3'>
        <b><u><span lang='EN-US' >Document Management: </span></u></b>
        <span lang='EN-US' >Download your invoices on real time basis, paperless environment friendly. <o:p></o:p></span>
		</li>
	</ul>".
	"<ul style='margin-top:0cm' type='disc'>
		<li class='MsoListParagraph' style='margin-left:0cm;mso-list:l4 level1 lfo3'>
        <b><u><span lang='EN-US' >Secure Data Handling: </span></u></b>
        <span lang='EN-US' >Our data security is our top priority. Rest assured, portal employs state-of-the-art security measures to keep our information safe. <o:p></o:p></span>
		</li>
	</ul>".
	"<ul style='margin-top:0cm' type='disc'>
		<li class='MsoListParagraph' style='margin-left:0cm;mso-list:l4 level1 lfo3'>
        <b><u><span lang='EN-US' >Invoice Help Desk: </span></u></b>
        <span lang='EN-US' >Portal provides ticketing system to resolve the query against the invoices. <o:p></o:p></span>
		</li>
	</ul>".
	"<p style='margin-left:0cm;mso-list:l4 level1 lfo3'>To access the Sify Online Portal, visit https://invoice.sify.net alternately ( https://console.kapittx.com/sify ) and login using your credentials, which will be communicated from the automated email @ sify@service-now.com.  if you are an existing user sify portal like Aakash, you can login with the same credentials</p>".
	"<p style='margin-left:0cm;mso-list:l4 level1 lfo3'>We believe that this portal will significantly enhance your experience and streamline the payment processes. This is just the beginning of an exciting journey, and we look forward to continually improving and expanding to provide an exceptional experience.</p>".
	"<p style='margin-left:0cm;mso-list:l4 level1 lfo3'>For the ease of portal access, here we attached the PowerPoint presentation with screen shorts for navigation on the portal. </p>".
	"<p style='margin-left:0cm;mso-list:l4 level1 lfo3'>Please feel free to reach out to your Collection SPOC at Sify (marked in CC), in case of any challenges. </p>".
	"<p style='margin-left:0cm;mso-list:l4 level1 lfo3'>Wishing you successful journey with this Portal! </p>".

    "Thanks & Regards,<br />" .
    "Finance Controller <br />".
    "Sify Technologies Limited</html></body>";

    // PDF attachment
    $pdfdoc = dirname(__DIR__) . '/data/customer_portal_ppt.pdf';
    $fileContent = file_get_contents($pdfdoc);
    $base64Content = chunk_split(base64_encode($fileContent));

    // MIME boundary
    $mime_boundary = "=_".md5(mt_rand());

    // Headers
    $headers = "From: Finance Controller <sify.financecontroller@sifycorp.com>\r\n" .
        "CC: ".$cc."\r\n".
		"Bcc: ".$bcc."\r\n".
        "MIME-Version: 1.0\r\n" .
        "Content-Type: multipart/mixed; boundary=\"$mime_boundary\"\r\n";

    // Message body
    $mailBody = "--$mime_boundary\r\n" .
        "Content-Type: text/html; charset=\"utf-8\"\r\n" .
        "Content-Transfer-Encoding: 7bit\r\n\r\n" .
        $message . "\r\n\r\n" .
        "--$mime_boundary\r\n" .
        "Content-Type: application/pdf; name=\"customer_portal.pdf\"\r\n" .
        "Content-Transfer-Encoding: base64\r\n" .
        "Content-Disposition: attachment; filename=\"customer_portal.pdf\"\r\n\r\n" .
        $base64Content . "\r\n\r\n" .
        "--$mime_boundary--";

    // Send email
    $mailSuccess =	mail($to, $subject, $mailBody, $headers,'-f alert@sify.net');

    // Check for success
    if ($mailSuccess) {
        echo $to." - Email sent successfully!"."<br/>";
		// echo "INSERT into vendor_mail_log(vendor_id,email,CC_MAIL1,CC_MAIL2,MAIL_STATUS) values('$in','$to','$cc1','$cc2','Sent')"."<br/>";
		DB::ExecuteQuery("INSERT into vendor_mail_log(vendor_id,email,CC_MAIL1,CC_MAIL2,MAIL_STATUS) values('$in','$to','$cc1','$cc2','Sent')");
    } else {
        echo "Failed to send email."."<br/>";
		// echo "INSERT into vendor_mail_log(vendor_id,email,CC_MAIL1,CC_MAIL2,MAIL_STATUS) values(vendor_mail_log_seq.nextval,'$to','$cc1','$cc2','Not Sent')"."<br/>";
		DB::ExecuteQuery("INSERT into vendor_mail_log(vendor_id,email,CC_MAIL1,CC_MAIL2,MAIL_STATUS) values(vendor_mail_log_seq.nextval,'$to','$cc1','$cc2','Not Sent')");
    }


}
?>