<?php

########################################################################################
# ORGANIZATION : SIFY TECHNOLOGIES LIMITED
# DEVELOPED BY : Ayyanarappan T
# DATE		   : 07 - JUL - 2023
# DESCRIPTION  : Customer Feasibility Form
# MODULE NAME  : Customer Feasibility
########################################################################################

////////////////////////////  Call Customer API ///////////////////
	function Getcustomer_accountno($sessionId){

        $url = "https://sifyaakaash.net/validateSession";
        $data = array("sessionId" => $sessionId);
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
        curl_setopt( $ch, CURLOPT_HTTPHEADER, array('Content-Type:application/json'));
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, FALSE);
        curl_setopt($ch, CURLOPT_POSTFIELDS, $postdata);
        $result = curl_exec($ch);
        $response = json_decode($result);
        $err=curl_error($ch);
       // print_r($response); exit;
        //print_r($err); 
        curl_close($ch);
        
        if(isset($response->status) && $response->status == 'success'){
            $data = array("customer_number"=>$response->items[0]->account_number,"customer_name"=>"(".$response->items[0]->customer_name.") ".$response->items[0]->customer_fullname,"user_email_id"=>$response->items[0]->user_email_id,"customer_email"=>$response->items[0]->customer_email);
            return $data; 
            exit;
        }elseif(isset($response->status) && $response->status == 'failure'){
            header("Location: https://sifyaakaash.net/");
            //return 60713;
            exit;
        }elseif($response->error){
            $data = array("customer_number"=>'',"customer_name"=>'',"user_email_id"=>'',"customer_email"=>'');
            return $data; 
            exit;
        }

    }

///////////////////////////////////////////////////////////////////


?>



