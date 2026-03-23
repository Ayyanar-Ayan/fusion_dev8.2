<?php 
//print_r($_REQUEST); exit;
ini_set('memory_limit', '1024M'); 
ini_set("error_reporting",E_ALL);
ini_set("display_errors","Off");

// //////////////////// DB Connection Start ///////////////////

include_once("../oracle_db_cron.class.php");
define("DATAPATH", "/data/apps/tmp/finance/data/");

$connection = @mysql_connect("202.144.77.186", "satyam","satyam");
//$connection = @mysql_connect("124.7.152.86", "satyam","satyam");
$mysql_db	= @mysql_select_db("satmis",$connection) or die ("MYSQL Database cannot be Opened");

////////////////// DB Connection End ///////////////////////


////////////// POST DATA //////////////////////////////////
if ($_SERVER['REQUEST_METHOD'] === 'POST') {  
    
    if($_POST['action'] == 'appraisal_csv'){  // File Upload CSV  Files
       
        if($_FILES["upload_file"]["name"]!=''){

            $target_file = dirname(__DIR__).'/sify_appraisal/importdata/';
           // echo $target_file; exit;
            $filename = basename($_FILES["upload_file"]["name"]);
            $imageFileType = strtolower(pathinfo($filename,PATHINFO_EXTENSION));
            if($imageFileType == 'csv'){

                if (move_uploaded_file($_FILES["upload_file"]["tmp_name"], $target_file.$filename)) {

                    ///////////////// Read CSV File /////////////////////////
                    $file_data = array();
                    if (($handle = fopen('importdata/'.$filename, "r")) !== FALSE) {  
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

                    if($_REQUEST['upload_type'] == 1){ //HR Associate Mapping
                        //print_r($file_data); exit;
                        foreach ($file_data as $line => $data) { 
                           
                            $appraiser_query = "SELECT userid,loginname FROM si_users WHERE NAME LIKE '".$data[2]."%' AND STATUS = '0'";
                            $appraiser_rslt = mysql_query($appraiser_query);
                            $appraiserid = '';
                            $appraisername = '';
                            while($row = mysql_fetch_array($appraiser_rslt) ){
                                $appraiserid = $row['userid'];
                                $appraisername = $row['loginname'];
                            }

                            $reviwer_query = "SELECT userid,loginname FROM si_users WHERE NAME LIKE '".$data[3]."%' AND STATUS = '0'";
                            $reviwer_rslt = mysql_query($reviwer_query);
                            $reviwerid = '';
                            $reviwername = '';
                            while($row = mysql_fetch_array($reviwer_rslt) ){
                                $reviwerid = $row['userid'];
                                $reviwername = $row['loginname'];
                            }
                            
                            $emp=$data[0];
                            $appname	=	$appraisername;
                            $appname1	=	'';
                            $appname2	=	'';
                            $revname	=	$reviwername;
                            $sbuname	=	'anuj.malhotra';
                            $hrname		=	'balamurugan.swamy';
                            
                            $appid		=	$appraiserid;
                            $appid1		=	'';
                            $appid2		=	'';
                            $revid		=	$reviwerid;
                            $sbuid		=	7935;
                            $hrid		=	4929;

                            $username	=	4929;
                            $check_usercnt = "SELECT * FROM si_mang_asso_relation WHERE si_mang_asso_relation_username = '".$emp."' AND si_mang_asso_relation_status = '0'";
                            $check_usercnt_rslt = mysql_query($check_usercnt);

                            if(mysql_num_rows($check_usercnt_rslt) === 0){ 
                                $query = "insert into si_mang_asso_relation(si_mang_asso_relation_username,si_mang_asso_relation_apprasiername,si_mang_asso_relation_reviewername,si_mang_asso_relation_hrname,si_mang_asso_relation_sbuheadname,si_mang_asso_relation_startdate,si_mang_asso_relation_enddate,si_mang_asso_relation_createdby,si_mang_asso_relation_createdon,si_mang_asso_relation_apprasieruid,si_mang_asso_relation_revieweruid,si_mang_asso_relation_sbuheaduid,si_mang_asso_relation_apprasiername1,si_mang_asso_relation_apprasiername2,si_mang_asso_relation_apprasieruid1,si_mang_asso_relation_apprasieruid2) values  ('$emp', '$appname','$revname','$hrname','$sbuname',now(),'', '$username',now(),'$appid','$revid','$sbuid','$appname1','$appname2','$appid1','$appid2')";
                                $rslt =  mysql_query($query); 
                            }else{
                                $rslt = false;
                            }

                        }

                        if($rslt){
                            echo  json_encode(array('statuscode'=>200, 'totalrows'=>0, 'msg' =>'Data Uploaded Successfully'));
                        }else{
                            echo  json_encode(array('statuscode'=>201, 'err_msg' =>'Data Error!'));
                        }

                    }elseif($_REQUEST['upload_type'] == 2){ //Contract Claim - Eligibility
                        $username	=	4929;
                        foreach ($file_data as $line => $data) {

                            // Local Conveyance
                            $check_usercnt_L = "SELECT * FROM satmis.ctr_eligibility WHERE conuserid = '".$data[0]."' AND claimtype = 'L' ";
                            $check_usercnt_rslt_L = mysql_query($check_usercnt_L);

                            if(mysql_num_rows($check_usercnt_rslt_L) === 0){ // insert

                                $query = "insert into satmis.ctr_eligibility(conuserid,eligibility_amt,status,claimtype,createdby,createddate) values  ('".$data[0]."','6000','0','L','".$username."',now())";
                                $rslt =  mysql_query($query); 
                                
                            }else{ // update

                                $query = "update satmis.ctr_eligibility set eligibility_amt = '6000', modifiedby = '".$username."', modifieddate = now() where conuserid = '".$data[0]."' and claimtype = 'L' ";
                                $rslt =  mysql_query($query); 
                            }

                            // Mobile
                            $check_usercnt_M = "SELECT * FROM satmis.ctr_eligibility WHERE conuserid = '".$data[0]."' AND claimtype = 'M' ";
                            $check_usercnt_rslt_M = mysql_query($check_usercnt_M);

                            if(mysql_num_rows($check_usercnt_rslt_M) === 0){ // insert

                                $query = "insert into satmis.ctr_eligibility(conuserid,eligibility_amt,status,claimtype,createdby,createddate) values  ('".$data[0]."','500','0','M','".$username."',now())";
                                $rslt =  mysql_query($query); 
                                
                            }else{ // update

                                $query = "update satmis.ctr_eligibility set eligibility_amt = '500', modifiedby = '".$username."', modifieddate = now() where conuserid = '".$data[0]."' and claimtype = 'M' ";
                                $rslt =  mysql_query($query); 

                            }

                        }


                        if($rslt){
                            echo  json_encode(array('statuscode'=>200, 'totalrows'=>0, 'msg' =>'Data Uploaded Successfully'));
                        }else{
                            echo  json_encode(array('statuscode'=>201, 'err_msg' =>'Data Error!'));
                        }

                    }

                } else {
                    echo  json_encode(array('statuscode'=>201, 'err_msg' =>'Data Error!'));
                }

            }else{
               echo  json_encode(array('statuscode'=>201, 'err_msg' =>'Please upload CSV file format only!'));
            }

        }
        
    }
}

?>