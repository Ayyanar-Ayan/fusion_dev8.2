<?php

$token='2a29688b-88ca-4fa6-8dae-4b2c4ca09cc3';
$headers = array('Content-Type: application/json','token:'.$token);
$data_arr=array("url"=>"https://sify.service-now.com/api/x_sitl_telco_sify/sifyservicerequest/createServiceRequest",
"method"=>"POST","body" => array(
"sys_class_name"=>"Service Reconnect Disconnect",
 "checkListInfo" => array(
    "u_link"=>"2020075717",
    "u_action"=>"RECONNECT",
    "u_action_type"=>"AUTO RECONNECT",
 ),
                     
 ));
     $jsonData=json_encode($data_arr);
     
$method="POSTMETHOD";
// $weburl="http://100.65.181.54/_performance/fusionServiceNowAPICalling";

 $weburl = "http://223.31.219.22/_performance/fusionServiceNowAPICalling";
 $ch = curl_init();
 curl_setopt($ch, CURLOPT_URL, $weburl); 
  
 if($method!="GETMETHOD")
 {
 curl_setopt($ch, CURLOPT_POST, 1);
 curl_setopt($ch, CURLOPT_POSTFIELDS, $jsonData);
 }
 curl_setopt($ch, CURLOPT_FOLLOWLOCATION  ,1); 
 curl_setopt($ch, CURLOPT_HEADER,0);  // DO NOT RETURN HTTP HEADERS 
 curl_setopt($ch, CURLOPT_RETURNTRANSFER  ,1);

 curl_setopt($ch, CURLOPT_TIMEOUT, 0);
 curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
 
 $result = curl_exec($ch);
 $values = json_decode($result);
 $err=curl_error($ch);
 print_r($values);
 print_r($err); 
 exit;

 curl_close($ch);
 


////////////////////////////  Call API Test ///////////////////

      /*  $url = "https://sify.service-now.com/api/x_sitl_telco_sify/sifyservicerequest/createServiceRequest";
        $data = array("sys_class_name"=>"Service Reconnect Disconnect",
                        "checkListInfo" => array(
                        "u_link"=>"2020075717",
                        "u_action"=>"RECONNECT",
                        "u_action_type"=>"AUTO RECONNECT",
                    ));
        $postdata = json_encode($data);
        //print_r($postdata); exit;

        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $url); 
        curl_setopt($ch, CURLOPT_POST, 1);
        //curl_setopt($ch, CURLOPT_FOLLOWLOCATION  ,true); 
        curl_setopt($ch, CURLOPT_HEADER,0);  // DO NOT RETURN HTTP HEADERS 
        curl_setopt($ch, CURLOPT_RETURNTRANSFER  ,1);
        curl_setopt($ch, CURLOPT_TIMEOUT, 0);
        //curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
        curl_setopt( $ch, CURLOPT_HTTPHEADER, array('Content-Type:application/json','token:2a29688b-88ca-4fa6-8dae-4b2c4ca09cc3'));
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, FALSE);
        curl_setopt($ch, CURLOPT_POSTFIELDS, $postdata);
        $result = curl_exec($ch);
        $response = json_decode($result);
        $err=curl_error($ch);
        print_r($response);
        print_r($err);  exit;
        curl_close($ch);*/
        
    
///////////////////////////////////////////////////////////////////


?>



