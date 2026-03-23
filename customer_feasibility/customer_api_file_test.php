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
        //print_r($response); exit;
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

    $sessionId = 'eyJhbGciOiJSUzI1NiIsInR5cCIgOiAiSldUIiwia2lkIiA6ICI3R1RUVjRlMmhmRTRQSFBDLWY4dGpaQnBaMWNKWVo0M2FuaDNsM19DcnQwIn0.eyJleHAiOjE3NDEyNTIxMDMsImlhdCI6MTc0MTI1MTgwMywiYXV0aF90aW1lIjoxNzQxMjUxNjU5LCJqdGkiOiJhNjkzYWUwOS0wNmE4LTQ5M2MtOTQxZS02MzcxZmIyYzFkMzkiLCJpc3MiOiJodHRwczovL2F1dGguc2lmeS5uZXQvYXV0aC9yZWFsbXMvc2lmeS1tb2RlbC1yZWFsbSIsImF1ZCI6ImFjY291bnQiLCJzdWIiOiJhMTUxODhlNi02NzRhLTQ5YmMtYWYxMC00Y2I0MWI1NmYxNDkiLCJ0eXAiOiJCZWFyZXIiLCJhenAiOiJhYWthYXNoIiwibm9uY2UiOiI4MGJlMjQ1Zi0zODk4LTQ4NDYtODhiOC04YmJhODJhNDBlZjQiLCJzZXNzaW9uX3N0YXRlIjoiNTAwZGU4MmEtMTMyOC00OTdhLTg0N2MtMjdkZjk3MjY3NWJhIiwiYWNyIjoiMCIsImFsbG93ZWQtb3JpZ2lucyI6WyJodHRwczovL3NpZnlhYWthYXNoLm5ldDoyNzI3LyoiLCJodHRwczovL3NpZnlhYWthYXNoLm5ldCJdLCJyZWFsbV9hY2Nlc3MiOnsicm9sZXMiOlsiZGVmYXVsdC1yb2xlcy1zaWZ5LW1vZGVsLXJlYWxtIiwib2ZmbGluZV9hY2Nlc3MiLCJ1bWFfYXV0aG9yaXphdGlvbiJdfSwicmVzb3VyY2VfYWNjZXNzIjp7ImFjY291bnQiOnsicm9sZXMiOlsibWFuYWdlLWFjY291bnQiLCJtYW5hZ2UtYWNjb3VudC1saW5rcyIsInZpZXctcHJvZmlsZSJdfX0sInNjb3BlIjoib3BlbmlkIHByb2ZpbGUgZW1haWwiLCJzaWQiOiI1MDBkZTgyYS0xMzI4LTQ5N2EtODQ3Yy0yN2RmOTcyNjc1YmEiLCJsYXN0LWxvZ2luIjoiMjAyNS0wMy0wNiAxNDozMDo1OSIsInRvdGFsSXRlbXMiOjEuMCwiZW1haWxfdmVyaWZpZWQiOmZhbHNlLCJzdGFydCI6MC4wLCJwcmVmZXJyZWRfdXNlcm5hbWUiOiJhZG1pbl80MDc4ODgiLCJnaXZlbl9uYW1lIjoiQURNSU4iLCJtZXNzYWdlIjoiIiwibGFzdC1hY2Nlc3MiOiIyMDI1LTAzLTA2IDE0OjMzOjIzIiwibmFtZSI6IkFETUlOIDQwNzg4OCIsImVuZCI6MC4wLCJpdGVtcyI6W3sidXNlcl90eXBlIjozLjAsImN1c3RvbWVyX2lkIjo3NC4wLCJ1c2VyX25hbWUiOiJBRE1JTl80MDc4ODgiLCJ1c2VyX2lkIjo2MTEuMCwidXNlcl9zdGF0dXMiOjAuMCwic2VydmljZV9pZCI6IjEsMiIsImlzX2Fzc29jaWF0ZSI6MC4wLCJyb2xlX3Nob3J0Y29kZSI6IlVubWFuYWdlZE1DUEUiLCJ1c2VyX2VtYWlsX2lkIjoiYWRhcnNoLnN1bmlsQHNpZnljb3JwLmNvbSJ9XSwiZmFtaWx5X25hbWUiOiI0MDc4ODgiLCJlbWFpbCI6InRlc3RAc2lmcGNvcnAuY29tIiwic3RhdHVzIjoic3VjY2VzcyJ9.PF9PhOd5tQ9DziuBfZ-FoSV538IEevYjmuye5Myw7EMlER90kBjaRVJzK5UVxmNfzTz7f2awYka8PbcPXoCf-kxJx62KXebh_NmKQE7ONpvTyqVMAqUz4N6-Zodhah9vlnTCqlpUQ5zKNOXL_XZ3LNHjiJb9HmJ5undtbBTDcaxCj2Qgg6n-lHqsrfdxMQSXFVUXmO53xZm2kHV1Xo9jpVxnUglZp0Ltxo2ENVXQ2rAeBaAolX1KyC5vcmuLogFdi0jErQUYECNSVBrR2xf2cuQwt6M3Hvtb6YWp60gt9z1C80wly8_ujSTHLJ2kGV_m7zEHdpDE_0IQMlQxM0U0pQ';
    $res = Getcustomer_accountno($sessionId);
    print_r($res);
///////////////////////////////////////////////////////////////////


?>



