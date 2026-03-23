<?php
########################################################################################
# ORGANIZATION : SIFY TECHNOLOGIES LIMITED
# DEVELOPED BY : Ayyanarappan T
# DATE		   : 05 - JUNE - 2023
# DESCRIPTION  : Customer Feasibility Action
# MODULE NAME  : Customer Feasibility
########################################################################################

ob_start();

 //include_once("common.php");

// Get customer Email & Sales Email
$cust_email_query = "select CUSTOMER_EMAILID,SALES_EMAILID from bfsi_customers where account_number = '1006' ";
$cust_email_rslt = DB::ExecuteQuery($cust_email_query);
$customer_email = $cust_email_rslt[0]['CUSTOMER_EMAILID'];
$sales_email = $cust_email_rslt[0]['SALES_EMAILID'];
$to = 'ayyanarappan.rayan@sifycorp.com';

    $feas_data = array("feasibility_id"=>'10005',"customer_name"=>'Ayyanar',"address"=>'Padi Pudhu Nagar',"city"=>'Anna Nagar',"rasied_date"=>date('d-m-Y'),"bandwidth"=>'12 Mbps',"status"=>"Inprogress");
//send_mail($to,$feas_data);

function send_mail($to,$feas_data){

    // Template Start Here
        
        $strMailBody = "<html><head></head><body><br><table style='font-size:9pt;font-family:Arial,Verdana;color:#333333;'cellpadding='0' cellspacing='0' border='0' width='790px'>
        Dear Team <br /><br />
        The request raised for the below mentioned customer has been Resolved as - Feasible <br /><br />
        Feasibility request Raised Date : ".date('d-m-Y')." <br /><br />
        Feasibility request completed by : L2 <br /><br />

        <table style='width:auto;' border='1' cellpadding='4' cellspacing='0'>
        <tr style='background:#849813;color:#fff;'>
        <th width='10px' style='font-weight:bold;align:left;' colspan='4'>FEASIBILITY REQUEST DETAILS:</th>
        </tr>
        <tr>
            <th width='300px' style='font-weight:bold;width:200px;text-align:left'>FEASIBILITY ID</th>
            <td width='300px' style='text-align:left;'>".$feas_data['feasibility_id']."</td> 
        </tr>
        <tr>
            <th width='300px' style='font-weight:bold;width:200px;text-align:left;'>CUSTOMER NAME</th>
            <td width='300px' style='text-align:left'>".$feas_data['customer_name']."</td> 
        </tr>

        <tr>
            <th width='300px' style='font-weight:bold;width:200px;text-align:left;'>ADDRESS</th>
            <td width='300px' style='text-align:left'>".$feas_data['address']."</td> 
        </tr>

        <tr>
            <th width='300px' style='font-weight:bold;width:200px;text-align:left;'>CITY</th>
            <td width='300px' style='text-align:left'>".$feas_data['city']."</td> 
        </tr>

        <tr>
            <th width='300px' style='font-weight:bold;width:200px;text-align:left;'>RAISED DATE</th>
            <td width='300px'  style='text-align:left'>".$feas_data['rasied_date']."</td> 
        </tr>

        <tr>
            <th width='300px' style='font-weight:bold;width:200px;text-align:left;'>BAND WIDTH</th>
            <td width='300px' style='text-align:left'>".$feas_data['bandwidth']."</td> 
        </tr>

        <tr>
            <th width='300px' style='font-weight:bold;width:200px;text-align:left;'>STATUS</th>
            <td width='300px' style='text-align:left'>".$feas_data['status']."</td> 
        </tr>";

        $strMailBody .='</table>	
                    </table></body></html><br /><br />';

        $strMailBody .="Thanks <br />
        Fusion support <br />
        Sify Technologies Limited."; 

        //echo $strMailBody; exit;

    /////////////////////////
    $mail_subject = "Feasibility Request Raised - (10005)";

	$headers  = 'MIME-Version: 1.0' . "\r\n";
	$headers .= 'Content-type: text/html; charset=iso-8859-1' . "\r\n";
	$headers .= 'From: SifyApp Alerts <sifyapp.alerts@sifycorp.com>' . "\r\n";
    $headers .= "Bcc: fusion.support@sifycorp.com\r\n";
	//$headers .= 'Cc: '.$cc;

	if(mail($to, $mail_subject, $strMailBody, $headers,'-f alert@sify.net')){
        echo 'mailsend';
    }else{
        echo 'mail not sent';
    }
}



Sendmail_test();

Sendmail_test(){
    $subject = 'Test Mail';
    $message = 'Test';
    $headers = "MIME-Version: 1.0" . "\r\n";
    $headers .= "Content-type:text/html;charset=UTF-8" . "\r\n";

    // More headers
    $headers .= 'From: SifyApp Alerts <sifyapp.alerts@sifycorp.com>' . "\r\n";
    //$headers .= 'Cc: myboss@example.com' . "\r\n";

    if(mail('ayyanarappan.rayan@sifycorp.com',$subject,$message,$headers)){
        echo 'mailsend';
    }else{
        echo 'mail not sent';
    }
}

?>



