<?php
 exit;
include_once("oracle_db_cron.class.php");
ini_set('memory_limit', '256M');
error_reporting(0);
$file_data = array();
if (($handle = fopen("dc_tourism_csv.csv", "r")) !== FALSE) {  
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
array_shift($file_data);


// echo count($file_data);  echo "<br>";
// print_r($file_data); exit;
// $i=1159;

//  foreach ($file_data as $line => $data) {
//   print_r($data);exit;
//      $tomail = $data[0];
//      $cc = $data[1].','.$data[2];
    
// 	$i++;
//  }
//  exit;
$customer_name  = array("Diby",
"Kevin",
"Ashish",
"Jay",
"Anish",
"Sachin",
"Kolhatkar",
"Natekar",
"Sabnis
");
foreach($customer_name as $cust){
  $tomail = "ayushaarav.tripathi@gmail.com";
  $cc = "prabunpk@gmail.com";
   send_mail($tomail,$cc,"","","",$cust);
}
//$tomail = "prabu.narayanasamy@sifycorp.com,ayyanarappan.rayan@sifycorp.com,surjith.kumar@sifycorp.com";
// $ccmail = "prabu.narayanasamy@sifycorp.com";
// $tomail = "ayanvsa007@gmail.com,prabunpk@gmail.com,msksurjith@gmail.com";
//$tomail = "prabu.narayanasamy@sifycorp.com,janakiraman.dinakaran@sifycorp.com";
//$ccmail = "janakiraman.thulasi@gmail.com,prabunpk@gmail.com";
// send_mail($tomail,$ccmail,'','','');

function send_mail($to,$cc,$cc1,$cc2,$in,$cust){

	$bcc = "";
    $subject = 'Exclusive Invitation: Sify Data Center Tourism';
    $message = '<html>
    <body>
    <img src="https://apps.sify.net/tmp/finance/data/dc-customer-img.png" alt="Customer-img">
      <p style="margin-left:0cm;mso-list:l4 level1 lfo3">Join us for an</p>
      <p style="margin-left:0cm;mso-list:l4 level1 lfo3">
        <b>EXCLUSIVE TOUR OF SIFY DATA CENTERS</b>
      </p>
      <p style="margin-left:0cm;mso-list:l4 level1 lfo3">
        <b>Dear '.$cust.',</b>
      </p>
      <p style="margin-left:0cm;mso-list:l4 level1 lfo3">We extend a special invitation to you for an exclusive tour of our AI-ready Data Center facilities located in 6 major markets across India. Gain firsthand insights as our SMEs reveal what goes on behind the scenes at these Data Center Powerhouses, empowering your digital ambitions.</p>
      <p style="margin-left:0cm;mso-list:l4 level1 lfo3">
        <b>Sify\'s Data Center Advantages</b>
      </p>
      <table style="width:88%;padding-left:60px;">
      <tr style="border:1px solid rgb(138, 211, 54);">
        <td style="padding:20px;border-bottom:1px solid rgb(138, 211, 54);border-right:1px solid rgb(138, 211, 54);background: #ede2dac2;border-bottom-style: dotted;border-right-style: dotted;">
          <span>
            <b>RAS </b>based design for future ready infrastructure </span>
        </td>
        <td style="padding:20px;border-bottom:1px solid rgb(138, 211, 54);border-right:1px solid rgb(138, 211, 54);border-bottom-style: dotted;border-right-style: dotted;">
          <span>
            <b>AI</b>-ready DCs with <b>hybrid liquid cooling</b>, up to <b>200 KW</b> power/rack </span>
        </td>
        <td style="padding:20px;border-bottom:1px solid rgb(138, 211, 54);background: #ede2dac2;border-bottom-style: dotted;">
          <span>
            <b>14 DCs, 190+ MW</b> IT power, expanding to <b>300+ MW</b> by 2025 </span>
        </td>
      </tr>
      <tr>
        <td style="padding:20px;border-bottom:1px solid rgb(138, 211, 54);border-right:1px solid rgb(138, 211, 54);border-bottom-style: dotted;border-right-style: dotted;">
          <span>
            <b>Hyperconnected </b>Carrier-neutral and Rich Interconnect ecosystem </span>
        </td>
        <td style="padding:20px;border-bottom:1px solid rgb(138, 211, 54);border-right:1px solid rgb(138, 211, 54);background: #ede2dac2;border-bottom-style: dotted;border-right-style: dotted;">
          <span>Campuses scalable to <b>600+ MW </b>with BTS capabilities </span>
        </td>
        <td style="padding:20px;border-bottom:1px solid rgb(138, 211, 54);border-bottom-style: dotted;">
          <span>AI/ML led operational excellence with <b>100% uptime</b>
          </span>
        </td>
      </tr>
      <tr>
        <td style="padding:20px;border-right:1px solid rgb(138, 211, 54);background: #ede2dac2;border-right-style: dotted;">
          <span>Enhanced <b>10 levels</b> of security with automation </span>
        </td>
        <td style="padding:20px;border-right:1px solid rgb(138, 211, 54);border-right-style: dotted;">
          <span>
            <b>231 MW </b>renewable energy contracted </span>
        </td>
        <td style="padding:20px;background: #ede2dac2;">
          <span>Risk free, simplified <b>Hybrid/Multi Cloud</b>deployments & <b>Full Stack Observability</b>
          </span>
        </td>
      </tr>
    </table>
      <p style="margin-left:0cm;mso-list:l4 level1 lfo3">
        <b>India’s Top 5 banks, 3 of 4 Hyperscalers, Global OTT, Social media, Security players, and 600+ enterprises rely on Sify Data Centers to jumpstart their digital initiatives.</b>
      </p>
      <div style="text-align:center">
        <p style="margin-left:0cm;mso-list:l4 level1 lfo3">Tried■ Tested■ Trusted■</p>
        <p>Your Digital Infrastructure Partner for over 23 years</p>
        <p>We look forward to welcoming you to showcase our state-of-the-art Data Centers</p>
        <p>
          <b>Explore Sify’s Hyperscale, Hyperconnected, Green, AI-ready Data Centers</b>
        </p>
        <a href="https://stage.sifytechnologies.com/data-center/" style="background-color: #b1dd53; border-radius: 5px;padding:10px;border:#b1dd53;width: 250px;text-decoration:none;color:#000;
        font-size: 21px;
        font-weight: 900;"><b>SCHEDULE DC TOUR</b></a>
      </div>
      <h5>Thanks & Regards,</h5>
      <h5>Gitesh Mahajan </h5>
      <h5>Business Head - Datacenter Services </h5>
      <h5>M: + 88888 19216 </h5>
      <h5>E: gitesh.mahajan@sifycorp.com </h5>
    </body>
  </html>';

    // // PDF attachment
    // $pdfdoc = dirname(__DIR__) . '/data/customer_portal_ppt.pdf';
    // $fileContent = file_get_contents($pdfdoc);
    // $base64Content = chunk_split(base64_encode($fileContent));

    // MIME boundary
    $mime_boundary = "=_".md5(mt_rand());

    // Headers
    $headers = "From: Gitesh Mahajan <gitesh.mahajan@sifycorp.com>\r\n" .
        "CC: ".$cc."\r\n".
		"Bcc: ".$bcc."\r\n".
        "MIME-Version: 1.0\r\n" .
        "Content-Type: multipart/mixed; boundary=\"$mime_boundary\"\r\n";

    // Message body
    $mailBody = "--$mime_boundary\r\n" .
        "Content-Type: text/html; charset=\"utf-8\"\r\n" .
        "Content-Transfer-Encoding: 7bit\r\n\r\n" .
        $message . "\r\n\r\n" ;
       /* "--$mime_boundary\r\n" .
        "Content-Type: application/pdf; name=\"customer_portal.pdf\"\r\n" .
        "Content-Transfer-Encoding: base64\r\n" .
        "Content-Disposition: attachment; filename=\"customer_portal.pdf\"\r\n\r\n" .
        "--$mime_boundary--";*/

    // Send email
    $mailSuccess =	mail($to, $subject, $mailBody, $headers,'-f alert@sify.net');

    // Check for success
    if ($mailSuccess) {
        echo $to." - Email sent successfully!"."<br/>";
		// echo "INSERT into vendor_mail_log(vendor_id,email,CC_MAIL1,CC_MAIL2,MAIL_STATUS) values('$in','$to','$cc1','$cc2','Sent')"."<br/>";
		// DB::ExecuteQuery("INSERT into vendor_mail_log(vendor_id,email,CC_MAIL1,CC_MAIL2,MAIL_STATUS) values('$in','$to','$cc1','$cc2','Sent')");
    } else {
        echo "Failed to send email."."<br/>";
		// echo "INSERT into vendor_mail_log(vendor_id,email,CC_MAIL1,CC_MAIL2,MAIL_STATUS) values(vendor_mail_log_seq.nextval,'$to','$cc1','$cc2','Not Sent')"."<br/>";
		// DB::ExecuteQuery("INSERT into vendor_mail_log(vendor_id,email,CC_MAIL1,CC_MAIL2,MAIL_STATUS) values(vendor_mail_log_seq.nextval,'$to','$cc1','$cc2','Not Sent')");
    }


}
?>