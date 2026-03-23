<?php 
//print_r($_REQUEST); exit;
ini_set('memory_limit', '1024M'); 
ini_set("error_reporting",E_ALL);
ini_set("display_errors","Off");

// //////////////////// DB Connection Start ///////////////////

include_once("../oracle_db_cron.class.php");
define("DATAPATH", "/data/apps/tmp/finance/data/");

$connection = @mysql_connect("1.6.60.199", "app_admin2","5b!Appy5q1");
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

                    if($_REQUEST['upload_type'] == 1){   // Appraisal Data 

                        ////////////////// Check Validation ///////////////
                        $error_log = array();
                        $cnt = 0;
                        $i=1;
                        foreach ($file_data as $line => $data) {
                            //and emp_name='".$data[3]."'
                            // check emp id in master table  
                            $check_emp_id = "select * from emp_code_master where emp_number = '".trim($data[1])."' and status = 1 ";
                            $check_empid = mysql_query($check_emp_id);

                            if(mysql_num_rows($check_empid) === $cnt){
                                $error_log[] = 'The Emp ID :'.trim($data[1]).' is not exist in master table at Line no : '.$i;
                            }

                            // check grade in  master table
                            $check_grade = mysql_query("select * from emp_grade_master where grade = '".$data[5]."' and status = 1 ");
                            $check_grade_row = mysql_num_rows($check_grade);
                            if($check_grade_row === $cnt){
                                $error_log[] = 'The Grade :'.$data[5].' is not exist in master table at Line no : '.$i;

                            }

                            // check Designation in  master table
                            if(strtolower($data[6]) == 'yes'){
                                $check_des = mysql_query("select * from emp_designation_master where designation = '".$data[7]."' and status = 1 ");
                                $check_des_row = mysql_num_rows($check_des);
                                if($check_des_row === $cnt){
                                    $error_log[] = 'The Designation :'.$data[7].' is not exist in master table at Line no : '.$i;
                                }
                            }

                            $title =  removejunckchractor($data[2]);
                            if($title){
                                $error_log[] = 'The Title is not a valid string at Line no : '.$i;
                            }

                            $name =  removejunckchractor($data[3]);
                            if($name){
                                $error_log[] = 'The Associate Name is not a valid string at Line no : '.$i;
                            }

                            $firstname =  removejunckchractor($data[4]);
                            if($firstname){
                                $error_log[] = 'The First Name is not a valid string at Line no : '.$i;

                            }

                            $i++;
                        }

                        
                        //$app_effect_date = date('2023-07-01');
                        $app_effect_date = date('2024-07-01');
                        //print_r($error_log); exit;
                        if(count($error_log)>0){   // Error Condition

                            $error_html = '<table id="example"  class="display nowrap" style="width:100%;">
                            <thead style="background: #606a74; color: white;text-align: center;">
                                <tr>
                                    <th>SNO</th>
                                    <th>Description</th>
                                </tr>
                            </thead><tbody>';
                            $i=1;
                            foreach($error_log as $error){
            
                                $error_html .= '
                                                <tr>
                                                    <td class="textalign">'.$i.'</td>
                                                    <td>'.$error.'</td>
                                                </tr>
                                                ';
                                $i++;
                            }
                            $error_html .= '</tbody></table>';

                            //print_r($error_html); exit;
                            echo json_encode(array("status"=>202,'error_html'=>$error_html));
                            exit;
                        }elseif(count($error_log) == 0){ // Store Data to DB 

                            foreach ($file_data as $line => $data) {

                                $template_no = trim($data['13']);
                                if(trim($data['13']) == 1){ // template one
                                    $query_temp_one = "insert into emp_sifyappraisal(app_empno,app_tit,app_name,app_fname,app_rating,app_promo_rec,app_rev_total_ctc,app_template_no,app_emailid,app_password,app_effect_date,app_pdf_status,app_status) values('".trim($data[1])."','".mysql_real_escape_string($data[2])."' ,'".mysql_real_escape_string($data[3])."','".mysql_real_escape_string($data[4])."','".mysql_real_escape_string($data[5])."','".trim($data[6])."','".trim($data[10])."','".trim($data[13])."','".trim($data[15])."','".trim($data[16])."','".$app_effect_date."',1,1)";
                                    $rslt =  mysql_query($query_temp_one); 

                                }elseif(trim($data['13']) == 2){ // template Two
                                    $query_temp_two = "insert into emp_sifyappraisal(app_empno,app_tit,app_name,app_fname,app_rating,app_promo_rec,app_rev_desig,app_rev_level,app_rev_total_ctc,app_template_no,app_emailid,app_password,app_effect_date,app_pdf_status,app_status) values('".trim($data[1])."','".mysql_real_escape_string($data[2])."' ,'".mysql_real_escape_string($data[3])."','".mysql_real_escape_string($data[4])."','".mysql_real_escape_string($data[5])."','".trim($data[6])."','".mysql_real_escape_string(trim($data[7]))."','".trim($data[8])."','".trim($data[10])."','".trim($data[13])."','".trim($data[15])."','".trim($data[16])."','".$app_effect_date."',1,1)";
                                    $rslt =  mysql_query($query_temp_two); 
                                    
                                }elseif(trim($data['13']) == 3){ // template Three
                                    $query_temp_three = "insert into emp_sifyappraisal(app_empno,app_tit,app_name,app_fname,app_rating,app_promo_rec,app_rev_total_ctc,app_rev_pbi,app_template_no,app_emailid,app_password,app_effect_date,app_pdf_status,app_status) values('".trim($data[1])."','".mysql_real_escape_string($data[2])."' ,'".mysql_real_escape_string($data[3])."','".mysql_real_escape_string($data[4])."','".mysql_real_escape_string($data[5])."','".trim($data[6])."','".trim($data[10])."','".trim($data[11])."','".trim($data[13])."','".trim($data[15])."','".trim($data[16])."','".$app_effect_date."',1,1)";
                                    $rslt =  mysql_query($query_temp_three); 

                                }elseif(trim($data['13']) == 4){ // template four
                                    $query_temp_four = "insert into emp_sifyappraisal(app_empno,app_tit,app_name,app_fname,app_rating,app_promo_rec,app_rev_desig,app_rev_level,app_rev_total_ctc,app_rev_pbi,app_template_no,app_emailid,app_password,app_effect_date,app_pdf_status,app_status) values('".trim($data[1])."','".mysql_real_escape_string($data[2])."' ,'".mysql_real_escape_string($data[3])."','".mysql_real_escape_string($data[4])."','".mysql_real_escape_string($data[5])."','".trim($data[6])."','".mysql_real_escape_string(trim($data[7]))."','".trim($data[8])."','".trim($data[10])."','".trim($data[11])."','".trim($data[13])."','".trim($data[15])."','".trim($data[16])."','".$app_effect_date."',1,1)";
                                    $rslt =  mysql_query($query_temp_four); 

                                }elseif(trim($data['13']) == 5){ // template five
                                    $query_temp_five = "insert into emp_sifyappraisal(app_empno,app_tit,app_name,app_fname,app_rating,app_promo_rec,app_rev_total_ctc,app_slvc,app_template_no,app_emailid,app_password,app_effect_date,app_pdf_status,app_status) values('".trim($data[1])."','".mysql_real_escape_string($data[2])."' ,'".mysql_real_escape_string($data[3])."','".mysql_real_escape_string($data[4])."','".mysql_real_escape_string($data[5])."','".trim($data[6])."','".trim($data[10])."','".trim($data[12])."','".trim($data[13])."','".trim($data[15])."','".trim($data[16])."','".$app_effect_date."',1,1)";
                                    $rslt =  mysql_query($query_temp_five); 

                                }elseif(trim($data['13']) == 6){ // template six
                                    $query_temp_six = "insert into emp_sifyappraisal(app_empno,app_tit,app_name,app_fname,app_rating,app_promo_rec,app_rev_desig,app_rev_level,app_rev_total_ctc,app_slvc,app_template_no,app_emailid,app_password,app_effect_date,app_pdf_status,app_status) values('".trim($data[1])."','".mysql_real_escape_string($data[2])."' ,'".mysql_real_escape_string($data[3])."','".mysql_real_escape_string($data[4])."','".mysql_real_escape_string($data[5])."','".trim($data[6])."','".mysql_real_escape_string(trim($data[7]))."','".trim($data[8])."','".trim($data[10])."','".trim($data[12])."','".trim($data[13])."','".trim($data[15])."','".trim($data[16])."','".$app_effect_date."',1,1)";
                                    $rslt =  mysql_query($query_temp_six); 

                                }elseif(trim($data['13']) == 7){ // template Seven
                                    $query_temp_seven = "insert into emp_sifyappraisal(app_empno,app_tit,app_name,app_fname,app_rating,app_promo_rec,app_rev_desig,app_rev_level,app_template_no,app_emailid,app_password,app_effect_date,app_pdf_status,app_status) values('".trim($data[1])."','".mysql_real_escape_string($data[2])."' ,'".mysql_real_escape_string($data[3])."','".mysql_real_escape_string($data[4])."','".mysql_real_escape_string($data[5])."','".trim($data[6])."','".mysql_real_escape_string(trim($data[7]))."','".trim($data[8])."','".trim($data[13])."','".trim($data[15])."','".trim($data[16])."','".$app_effect_date."',1,1)";
                                    $rslt =  mysql_query($query_temp_seven); 

                                }elseif(trim($data['13']) == 8){ // template Eight
                                    $query_temp_eight = "insert into emp_sifyappraisal(app_empno,app_tit,app_name,app_fname,app_rating,app_promo_rec,app_template_no,app_emailid,app_password,app_effect_date,app_pdf_status,app_status) values('".trim($data[1])."','".mysql_real_escape_string($data[2])."' ,'".mysql_real_escape_string($data[3])."','".mysql_real_escape_string($data[4])."','".mysql_real_escape_string($data[5])."','".trim($data[6])."','".trim($data[13])."','".trim($data[15])."','".trim($data[16])."','".$app_effect_date."',1,1)";
                                    $rslt =  mysql_query($query_temp_eight); 

                                }elseif(trim($data['13']) == 9){ // template Nine
                                    $query_temp_nine = "insert into emp_sifyappraisal(app_empno,app_tit,app_name,app_fname,app_rating,app_promo_rec,app_template_no,app_emailid,app_password,app_effect_date,app_pdf_status,app_status) values('".trim($data[1])."','".mysql_real_escape_string($data[2])."' ,'".mysql_real_escape_string($data[3])."','".mysql_real_escape_string($data[4])."','".mysql_real_escape_string($data[5])."','".trim($data[6])."','".trim($data[13])."','".trim($data[15])."','".trim($data[16])."','".$app_effect_date."',1,1)";
                                    $rslt =  mysql_query($query_temp_nine); 
                                }elseif(trim($data['11']) == 10 || trim($data['11']) == 11 || trim($data['11']) == 12 || trim($data['11']) == 13 || trim($data['11']) == 14 || trim($data['11']) == 15 || trim($data['11']) == 16 || trim($data['11']) == 17 || trim($data['11']) == 18 || trim($data['11']) == 19 || trim($data['11']) == 20 || trim($data['11']) == 21 || trim($data['11']) == 22 || trim($data['11']) == 23 || trim($data['11']) == 24 || trim($data['11']) == 25){ // template PBI
                                    $template_no = trim($data['11']);
                                    $query_temp_ten = "insert into emp_sifyappraisal(app_empno,app_tit,app_name,app_fname,app_rating,app_payout_amt,assessment_percentage_b,bu_performance_percentage,process_amount,total_payout_a_b,app_emailid,app_template_no,app_effect_date,app_pdf_status,app_status) values('".trim($data[1])."','".mysql_real_escape_string(trim($data[2]))."' ,'".mysql_real_escape_string(trim($data[3]))."','".mysql_real_escape_string(trim($data[4]))."','".mysql_real_escape_string(trim($data[5]))."','".trim($data[6])."','".trim($data[7])."','".trim($data[8])."','".trim($data[9])."','".trim($data[10])."','".trim($data[12])."','".trim($data[11])."','".$app_effect_date."',1,1)";
                                    $rslt =  mysql_query($query_temp_ten); 
                                }
                            }

                            if($rslt){
                                $sql_query = "SELECT app_empno FROM emp_sifyappraisal where app_template_no = ".$template_no." and app_pdf_status = 1 and app_status = 1 ";
                                $rsltcount = mysql_query($sql_query);
                                $datacount = mysql_num_rows($rsltcount);

                                echo  json_encode(array('statuscode'=>210, 'totalrows'=>'Total Rows Count is : '. $datacount,'msg' =>'Appraisal Data Uploaded Successfully' ));
                            }else{
                                echo  json_encode(array('statuscode'=>201, 'err_msg' =>'Data Error!'));
                            }
                        }

                    }elseif($_REQUEST['upload_type'] == 2){ //Emp ID Master

                        foreach ($file_data as $line => $data) {

                            $query_temp_one = "insert into emp_code_master(emp_number,emp_name,status) values('".$data[1]."','".mysql_real_escape_string($data[2])."',1)";
                            $rslt =  mysql_query($query_temp_one); 
                            
                        }

                        if($rslt){
                            echo  json_encode(array('statuscode'=>200, 'totalrows'=>0, 'msg' =>' Emp ID Data Uploaded Successfully'));
                        }else{
                            echo  json_encode(array('statuscode'=>201, 'err_msg' =>'Data Error!'));
                        }

                    }elseif($_REQUEST['upload_type'] == 3){ //Designation Master

                        foreach ($file_data as $line => $data) {

                            $query_temp_one = "insert into emp_designation_master(designation,status) values('".mysql_real_escape_string($data[1])."',1)";
                            $rslt =  mysql_query($query_temp_one); 
                            
                        }

                        if($rslt){
                            echo  json_encode(array('statuscode'=>200, 'totalrows'=>0, 'msg' =>'Designation Data Uploaded Successfully'));
                        }else{
                            echo  json_encode(array('statuscode'=>201, 'err_msg' =>'Data Error!'));
                        }

                    }elseif($_REQUEST['upload_type'] == 4){ //Grade Master
                        foreach ($file_data as $line => $data) {

                            $query_temp_one = "insert into emp_grade_master(grade,status) values('".mysql_real_escape_string($data[1])."',1)";
                            $rslt =  mysql_query($query_temp_one); 
                            
                        }

                        if($rslt){
                            echo  json_encode(array('statuscode'=>200, 'totalrows'=>0, 'msg' =>'Grade Data Uploaded Successfully'));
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
        
    }elseif($_REQUEST['action'] == 'pdf_generate'){ // Generatepdf

        if($_REQUEST['template_no'] <=25){
            $sql_app = "SELECT *,DATE_FORMAT(app_effect_date, '%M %e, %Y') AS effect_date FROM emp_sifyappraisal where app_template_no = ".$_REQUEST['template_no']." and app_pdf_status = 1 ";
            $cal_res = mysql_query($sql_app);
            $datacount = mysql_num_rows($cal_res);
            if($datacount>0){
                $ii = 1;
                while($row = mysql_fetch_array($cal_res) ){
                    $temparray = array('app_id'=>$row['app_id'],'app_template_no'=>$row['app_template_no'],'app_empno'=>$row['app_empno'],'app_tit'=>$row['app_tit'],'app_name'=>$row['app_name'],'app_fname'=>$row['app_fname'],'app_rating'=>$row['app_rating'],'app_rev_desig'=>$row['app_rev_desig'],'app_rev_level'=>$row['app_rev_level'],'app_rev_total_ctc'=>$row['app_rev_total_ctc'],'app_rev_pbi'=>$row['app_rev_pbi'],'app_slvc'=>$row['app_slvc'],'app_emailid'=>$row['app_emailid'],'app_password'=>$row['app_password'],'effect_date'=>$row['effect_date'],'company_business'=>$row['company_business'],'individual_performence'=>$row['individual_performence'],'app_payout_amt'=>$row['app_payout_amt'],'assessment_percentage_b'=>$row['assessment_percentage_b'],'bu'=>$row['bu'],'metric_1_budget'=>$row['metric_1_budget'],'metric_1_actual'=>$row['metric_1_actual'],'metric_1_achieved'=>$row['metric_1_achieved'],'metric_2_budget'=>$row['metric_2_budget'],'metric_2_actual'=>$row['metric_2_actual'],'metric_2_achieved'=>$row['metric_2_achieved'],'bu_performance_percentage'=>$row['bu_performance_percentage'],'statement'=>$row['statement'],'process_amount'=>$row['process_amount'],'total_payout_a_b'=>$row['total_payout_a_b'],'criteria_individual_performance_rating'=>$row['criteria_individual_performance_rating'],'criteria_2_business_unit_performance'=>$row['criteria_2_business_unit_performance']);
                    genpdf($temparray);

                    if($ii == $datacount){
                        echo  json_encode(array('statuscode'=>200, 'totalrows'=>0, 'msg' =>'PDF Generated Successfully'));
                    }

                    $ii++;
                }
            }else{
                echo  json_encode(array('statuscode'=>201, 'err_msg' =>'No Data Found!'));
            }
        }else{
            echo  json_encode(array('statuscode'=>201, 'err_msg' =>'Invalid Template Number!'));
        }

    }elseif($_REQUEST['action'] == 'mail_trigger'){ // Trigger Mail

        if($_REQUEST['template_no'] <=25){
            $sql_app = "SELECT *,DATE_FORMAT(app_effect_date, '%M %e, %Y') AS effect_date FROM emp_sifyappraisal where app_template_no = ".$_REQUEST['template_no']." and app_status = 1 ";
            $cal_res = mysql_query($sql_app);
            $datacount = mysql_num_rows($cal_res);
            if($datacount>0){
                $ii = 1;
                while($row = mysql_fetch_array($cal_res) ){
                    $temparray = array('app_id'=>$row['app_id'],'app_template_no'=>$row['app_template_no'],'app_empno'=>$row['app_empno'],'app_tit'=>$row['app_tit'],'app_name'=>$row['app_name'],'app_fname'=>$row['app_fname'],'app_rating'=>$row['app_rating'],'app_rev_desig'=>$row['app_rev_desig'],'app_rev_level'=>$row['app_rev_level'],'app_rev_total_ctc'=>$row['app_rev_total_ctc'],'app_rev_pbi'=>$row['app_rev_pbi'],'app_slvc'=>$row['app_slvc'],'app_emailid'=>$row['app_emailid'],'app_password'=>$row['app_password'],'effect_date'=>$row['effect_date'],'company_business'=>$row['company_business'],'individual_performence'=>$row['individual_performence'],'app_payout_amt'=>$row['app_payout_amt'],'assessment_percentage_b'=>$row['assessment_percentage_b'],'bu'=>$row['bu'],'metric_1_budget'=>$row['metric_1_budget'],'metric_1_actual'=>$row['metric_1_actual'],'metric_1_achieved'=>$row['metric_1_achieved'],'metric_2_budget'=>$row['metric_2_budget'],'metric_2_actual'=>$row['metric_2_actual'],'metric_2_achieved'=>$row['metric_2_achieved'],'bu_performance_percentage'=>$row['bu_performance_percentage'],'statement'=>$row['statement'],'process_amount'=>$row['process_amount'],'total_payout_a_b'=>$row['total_payout_a_b'],'criteria_individual_performance_rating'=>$row['criteria_individual_performance_rating'],'criteria_2_business_unit_performance'=>$row['criteria_2_business_unit_performance']);
                    send_mail($temparray);

                    if($ii == $datacount){
                        echo  json_encode(array('statuscode'=>200, 'totalrows'=>0, 'msg' =>'Mail Triggered Successfully'));
                    }

                    $ii++;
                }
            }else{
                echo  json_encode(array('statuscode'=>201, 'err_msg' =>'No Data Found!'));
            }
        }else{
            echo  json_encode(array('statuscode'=>201, 'err_msg' =>'Invalid Template Number!'));
        }
    }
}


// $temparray = array('app_id'=>1,'app_template_no'=>1,'app_empno'=>11531,'app_tit'=>'Mr','app_name'=>'Prabu N','app_fname'=>'Prabu','app_rating'=>'A (90%-100%)','app_rev_desig'=>'Senior Manager','app_rev_level'=>'','app_rev_total_ctc'=>'10000','app_rev_pbi'=>'','app_slvc'=>'','app_emailid'=>'ayyanarappan.rayan@sifycorp.com','app_password'=>'12345','effect_date'=>'July 1, 2023');

// genpdf($temparray);
 function genpdf($temparray){
    require_once('tcpdf/tcpdf.php');
    $path = dirname(__DIR__).'/sify_appraisal/uploadpdf/';
    $pdf = new TCPDF(PDF_PAGE_ORIENTATION, PDF_UNIT, PDF_PAGE_FORMAT, true, 'UTF-8', false);
    
		
   // $pdf->SetProtection(array('modify','copy','print'), trim($temparray['app_password']), null, 0, null);
    // set document information
    $pdf->SetCreator(PDF_CREATOR);
    $pdf->SetAuthor('Sify');
    $pdf->SetTitle('Appraisal Letter');
    $pdf->SetSubject('Appraisal Letter');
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
    if($temparray['app_template_no'] == 11){
        $pdf->SetFooterMargin(PDF_MARGIN_FOOTER);
    }
    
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

   $data = appraisal_template($temparray);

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

    //$pdf->Output($path.'appraisal-letter('.$temparray['app_empno'].').pdf', 'F');
    if(in_array($temparray['app_template_no'],array(10,11,12,13,14,15,16,17,18,19,20,21,22,23,24,25))){
        $pdf->Output($path.'PBI_2023_2024_'.$temparray['app_empno'].'.pdf', 'F');
    }else{
        $pdf->Output($path.'Performance_Review_2023_2024_'.$temparray['app_empno'].'.pdf', 'F');
    }

    //$pdf->writeHTML($template2, true, false, false, false, '');
    //$pdf->Output($path.'appraisal-letter(17574).pdf', 'F');

   // $pdf->Output('appraisal-letter('.$temparray['app_empno'].').pdf', 'I');
   //$pdf->Output('Performance Review 2022-2023_'.$temparray['app_empno'].'.pdf', 'I');
    //send_mail($temparray);
    mysql_query("update emp_sifyappraisal set app_pdf_status = 0 where app_id = ".$temparray['app_id']." ");

}



function appraisal_template($tempdata){
    
    $image_sign = dirname(__DIR__).'/sify_appraisal/images/hr_sign.jpg';
    $data = array();
    // $app_rev_total_ctc = preg_replace("/(\d+?)(?=(\d\d)+(\d)(?!\d))(\.\d+)?/i", "$1,", $tempdata["app_rev_total_ctc"]);
    // $app_rev_pbi = preg_replace("/(\d+?)(?=(\d\d)+(\d)(?!\d))(\.\d+)?/i", "$1,", $tempdata["app_rev_pbi"]);
    // $app_slvc = preg_replace("/(\d+?)(?=(\d\d)+(\d)(?!\d))(\.\d+)?/i", "$1,", $tempdata["app_slvc"]); 

    $app_rev_total_ctc = USDformat($tempdata["app_rev_total_ctc"]);
    $app_rev_pbi = USDformat($tempdata["app_rev_pbi"]);
    $app_slvc = USDformat($tempdata["app_slvc"]); 
    $company_business = USDformat($tempdata["company_business"]); 
    $individual_performence = USDformat($tempdata["individual_performence"]); 
    $app_payout_amt = USDformat($tempdata["app_payout_amt"]);

    $metric_1_budget = USDformat($tempdata["metric_1_budget"]);
    $metric_1_actual = USDformat($tempdata["metric_1_actual"]);
    $metric_2_budget = USDformat($tempdata["metric_2_budget"]);
    $metric_2_actual = USDformat($tempdata["metric_2_actual"]);
    $process_amount = USDformat($tempdata["process_amount"]);
    $total_payout_a_b = USDformat($tempdata["total_payout_a_b"]);
    
    switch ($tempdata['app_template_no']) {
        
        case "1":  // Salary Revision WITHOUT - PBI & SLVC (Template 1)
            $data['template1'] = '<div>'.Date('d-F-Y').'<br /><br />
                                '.$tempdata["app_tit"].'.'.$tempdata["app_name"].'<br />
                                Emp. No. '.$tempdata["app_empno"].' <br /><br />
                                Dear '.$tempdata["app_fname"].', <br />
                                </div>';

            $data['template2'] = '<span><strong>  SUB : PERFORMANCE REVIEW '.date("Y",strtotime("-1 year")).' - '.Date('Y').'</strong></span>';

            $data['template3'] = 'The year which went by was challenging with the operating performance of the company being substantially below budget. We continue to make investments for growth across all our three businesses and we should see improved performance.<br /><br />

            The details of your performance assessment during the review period <b>April '.date("Y",strtotime("-1 year")).' to March '.Date('Y').'</b> are as follows: 

            <ul>
                <li>Your performance has been rated as <strong>'.htmlspecialchars($tempdata["app_rating"]).'</strong>.</li><br>
                <li>Your Total Cost to Company <b>(TCTC)</b> package has been revised to <b>Rs.'.$app_rev_total_ctc.'/-</b> per annum with effect from '.$tempdata["effect_date"].'.</li>
            </ul> 

            
            All other terms and conditions of your employment remain unaltered. <br /><br />

            For any clarifications, you may please raise a ticket on Sify HR Helpdesk.  <br /><br />

            We look forward to your continued contribution towards the success of the company. <br /><br /><br />

            <b>Warm Regards</b> <br />

            <img src="@'.base64_encode(file_get_contents($image_sign)).'" /> <br />

            <b>Lalith Sharma</b> <br />
            <b>CHRO</b>

            ';
            
            
        break;

        case "2":  //Salary Revision without Variable – with Promotion (Template 2)
        
            $data['template1'] = '<div>'.Date('d-F-Y').'<br /><br />
                                '.$tempdata["app_tit"].'.'.$tempdata["app_name"].'<br />
                                Emp. No. '.$tempdata["app_empno"].' <br /><br />
                                Dear '.$tempdata["app_fname"].', <br />
                                </div>';

            $data['template2'] = '<span><strong>  SUB : PERFORMANCE REVIEW '.date("Y",strtotime("-1 year")).' - '.Date('Y').'</strong></span>';

            $data['template3'] = 'The year which went by was challenging with the operating performance of the company being substantially below budget. We continue to make investments for growth across all our three businesses and we should see improved performance.<br /><br />

            The details of your performance assessment during the review period <b>April '.date("Y",strtotime("-1 year")).' to March '.Date('Y').'</b> are as follows: 

            <ul>
                <li>Your performance has been rated as <strong>'.htmlspecialchars($tempdata["app_rating"]).'</strong>.</li><br />
                <li>You are being promoted as <b>'.$tempdata["app_rev_desig"].'</b> in level <b>'.$tempdata["app_rev_level"].'</b> with effect from '.$tempdata["effect_date"].'.</li><br />
                <li>Your Total Cost to Company <b>(TCTC)</b> package has been revised to <b>Rs.'.$app_rev_total_ctc.'/-</b> per annum with effect from '.$tempdata["effect_date"].'.</li>
            </ul> 

            
            All other terms and conditions of your employment remain unaltered. <br /><br />

            For any clarifications, you may please raise a ticket on Sify HR Helpdesk.  <br /><br />

            We look forward to your continued contribution towards the success of the company. <br /><br /><br />

            <b>Warm Regards</b> <br />

            <img src="@'.base64_encode(file_get_contents($image_sign)).'" /> <br />

            <b>Lalith Sharma</b> <br />
            <b>CHRO</b>

            ';

        break;

        case "3":  //Salary Revision with PBI (Template 3)
        
            $data['template1'] = '<div>'.Date('d-F-Y').'<br /><br />
            '.$tempdata["app_tit"].'.'.$tempdata["app_name"].'<br />
            Emp. No. '.$tempdata["app_empno"].' <br /><br />
            Dear '.$tempdata["app_fname"].', <br />
            </div>';

            $data['template2'] = '<span><strong>  SUB : PERFORMANCE REVIEW '.date("Y",strtotime("-1 year")).' - '.Date('Y').'</strong></span>';

            $data['template3'] = 'The year which went by was challenging with the operating performance of the company being substantially below budget. We continue to make investments for growth across all our three businesses and we should see improved performance.<br /><br />

            The details of your performance assessment during the review <b>April '.date("Y",strtotime("-1 year")).' to March '.Date('Y').'</b> are as follows: 

            <ul>
                <li>Your performance has been rated as <strong>'.htmlspecialchars($tempdata["app_rating"]).'</strong>.</li><br />

                <li>Your Total Cost to Company <b>(TCTC)</b> Package has been revised to <b>Rs.'.$app_rev_total_ctc.'/-</b> per annum, which includes a Performance Based Incentive <b>(PBI)</b> amount of <b>Rs.'.$app_rev_pbi.'/-</b> per annum with effect from '.$tempdata["effect_date"].'. </li>
            </ul> 

            
            All other terms and conditions of your employment remain unaltered. <br /><br />

            For any clarifications, you may please raise a ticket on Sify HR Helpdesk.  <br /><br />

            We look forward to your continued contribution towards the success of the company. <br /><br /><br />

            <b>Warm Regards</b> <br />

            <img src="@'.base64_encode(file_get_contents($image_sign)).'" /> <br />

            <b>Lalith Sharma</b> <br />
            <b>CHRO</b>

            ';

        break;

        case "4":  //Salary Revision PBI with Promotion (Template 4)
        
            $data['template1'] = '<div>'.Date('d-F-Y').'<br /><br />
            '.$tempdata["app_tit"].'.'.$tempdata["app_name"].'<br />
            Emp. No. '.$tempdata["app_empno"].' <br /><br />
            Dear '.$tempdata["app_fname"].', <br />
            </div>';

            $data['template2'] = '<span><strong>  SUB : PERFORMANCE REVIEW '.date("Y",strtotime("-1 year")).' - '.Date('Y').'</strong></span>';

            $data['template3'] = 'The year which went by was challenging with the operating performance of the company being substantially below budget. We continue to make investments for growth across all our three businesses and we should see improved performance.<br /><br />

            The details of your performance assessment during the review <b>April '.date("Y",strtotime("-1 year")).' to March '.Date('Y').'</b> are as follows: 

            <ul>
                <li>Your performance has been rated as <strong>'.htmlspecialchars($tempdata["app_rating"]).'</strong>.</li><br />

                <li>You are being promoted as <b>'.$tempdata["app_rev_desig"].'</b> in level <b>'.$tempdata["app_rev_level"].'</b> with effect from '.$tempdata["effect_date"].'.</li><br />

                <li>Your Total cost to company <b>(TCTC)</b> package has been revised to <b>Rs.'.$app_rev_total_ctc.'/-</b> per annum, which includes a Performance Based Incentive <b>(PBI)</b> amount of <b>Rs.'.$app_rev_pbi.'/-</b> per annum with effect from '.$tempdata["effect_date"].'.</li>
            </ul> 

            
            All other terms and conditions of your employment remain unaltered. <br /><br />

            For any clarifications, you may please raise a ticket on Sify HR Helpdesk.  <br /><br />

            We look forward to your continued contribution towards the success of the company. <br /><br /><br />

            <b>Warm Regards</b> <br />

            <img src="@'.base64_encode(file_get_contents($image_sign)).'" /> <br />

            <b>Lalith Sharma</b> <br />
            <b>CHRO</b>

            ';

        break;

        case "5":  //Salary Revision with SLVC (Template 5)
        
            $data['template1'] = '<div>'.Date('d-F-Y').'<br /><br />
            '.$tempdata["app_tit"].'.'.$tempdata["app_name"].'<br />
            Emp. No. '.$tempdata["app_empno"].' <br /><br />
            Dear '.$tempdata["app_fname"].', <br />
            </div>';

            $data['template2'] = '<span><strong>  SUB : PERFORMANCE REVIEW '.date("Y",strtotime("-1 year")).' - '.Date('Y').'</strong></span>';

            $data['template3'] = 'The year which went by was challenging with the operating performance of the company being substantially below budget. We continue to make investments for growth across all our three businesses and we should see improved performance.<br /><br />

            The details of your performance assessment during the review <b>April '.date("Y",strtotime("-1 year")).' to March '.Date('Y').'</b> are as follows: 

            <ul>
                <li>Your performance has been rated as <strong>'.htmlspecialchars($tempdata["app_rating"]).'</strong>.</li><br />

                <li>Your Total cost to company <b>(TCTC)</b> package has been revised to <b>Rs.'.$app_rev_total_ctc.'/-</b> per annum, which includes a Sales Linked Variable Component <b>(SLVC)</b> amount of <b>Rs.'.$app_slvc.'/-</b> per annum with effect from '.$tempdata["effect_date"].'.</li>
            </ul> 

            
            All other terms and conditions of your employment remain unaltered. <br /><br />

            For any clarifications, you may please raise a ticket on Sify HR Helpdesk.  <br /><br />

            We look forward to your continued contribution towards the success of the company. <br /><br /><br />

            <b>Warm Regards</b> <br />

            <img src="@'.base64_encode(file_get_contents($image_sign)).'" /> <br />

            <b>Lalith Sharma</b> <br />
            <b>CHRO</b>

            ';

        break;

        case "6":  //Template 6(Salary Revision SLVC with Promotion)
        
            $data['template1'] = '<div>'.Date('d-F-Y').'<br /><br />
            '.$tempdata["app_tit"].'.'.$tempdata["app_name"].'<br />
            Emp. No. '.$tempdata["app_empno"].' <br /><br />
            Dear '.$tempdata["app_fname"].', <br />
            </div>';

            $data['template2'] = '<span><strong>  SUB : PERFORMANCE REVIEW '.date("Y",strtotime("-1 year")).' - '.Date('Y').'</strong></span>';

            $data['template3'] = 'The year which went by was challenging with the operating performance of the company being substantially below budget. We continue to make investments for growth across all our three businesses and we should see improved performance.<br /><br />
            The details of your performance assessment during the review <b>April '.date("Y",strtotime("-1 year")).' to March '.Date('Y').'</b> are as follows: 

            <ul>
                <li>Your performance has been rated as <strong>'.htmlspecialchars($tempdata["app_rating"]).'</strong>.</li><br />

                <li>You are being promoted as <b>'.$tempdata["app_rev_desig"].'</b> in level <b>'.$tempdata["app_rev_level"].'</b> with effect from '.$tempdata["effect_date"].'.</li><br />

                <li>Your Total cost to company <b>(TCTC)</b> package has been revised to <b>Rs.'.$app_rev_total_ctc.'/-</b> per annum, which includes a Sales Linked Variable Component <b>(SLVC)</b> amount of <b>Rs.'.$app_slvc.'/-</b> per annum with effect from '.$tempdata["effect_date"].'.</li>
            </ul> 

            
            All other terms and conditions of your employment remain unaltered. <br /><br />

            For any clarifications, you may please raise a ticket on Sify HR Helpdesk.  <br /><br />

            We look forward to your continued contribution towards the success of the company. <br /><br /><br />

            <b>Warm Regards</b> <br />

            <img src="@'.base64_encode(file_get_contents($image_sign)).'" /> <br />

            <b>Lalith Sharma</b> <br />
            <b>CHRO</b>

            ';

        break;

        case "7":  //Only Promotion (Template 7)
        
            $data['template1'] = '<div>'.Date('d-F-Y').'<br /><br />
            '.$tempdata["app_tit"].'.'.$tempdata["app_name"].'<br />
            Emp. No. '.$tempdata["app_empno"].' <br /><br />
            Dear '.$tempdata["app_fname"].', <br />
            </div>';

            $data['template2'] = '<span><strong>  SUB : PERFORMANCE REVIEW '.date("Y",strtotime("-1 year")).' - '.Date('Y').'</strong></span>';

            $data['template3'] = 'The year which went by was challenging with the operating performance of the company being substantially below budget. We continue to make investments for growth across all our three businesses and we should see improved performance.<br /><br />
            The details of your performance assessment during the review <b>April '.date("Y",strtotime("-1 year")).' to March '.Date('Y').'</b> are as follows: 

            <ul>
                <li>Your performance has been rated as <strong>'.htmlspecialchars($tempdata["app_rating"]).'</strong>.</li><br />

                <li>You are being promoted as <b>'.$tempdata["app_rev_desig"].'</b> in level <b>'.$tempdata["app_rev_level"].'</b> with effect from '.$tempdata["effect_date"].'.</li>
            </ul> 

            
            All other terms and conditions of your employment remain unaltered. <br /><br />

            For any clarifications, you may please raise a ticket on Sify HR Helpdesk.  <br /><br />

            We look forward to your continued contribution towards the success of the company. <br /><br /><br />

            <b>Warm Regards</b> <br />

            <img src="@'.base64_encode(file_get_contents($image_sign)).'" /> <br />

            <b>Lalith Sharma</b> <br />
            <b>CHRO</b>

            ';

        break;

        case "8":  //No Revision Only Rating (Template 8)
        
            $data['template1'] = '<div>'.Date('d-F-Y').'<br /><br />
            '.$tempdata["app_tit"].'.'.$tempdata["app_name"].'<br />
            Emp. No. '.$tempdata["app_empno"].' <br /><br />
            Dear '.$tempdata["app_fname"].', <br />
            </div>';

            $data['template2'] = '<span><strong>  SUB : PERFORMANCE REVIEW '.date("Y",strtotime("-1 year")).' - '.Date('Y').'</strong></span>';

            $data['template3'] = 'The year which went by was challenging with the operating performance of the company being substantially below budget. We continue to make investments for growth across all our three businesses and we should see improved performance.<br /><br />

            The details of your performance assessment during the review <b>April '.date("Y",strtotime("-1 year")).' to March '.Date('Y').'</b> are as follows: 

            <ul>
                <li>Your performance has been rated as <strong>'.htmlspecialchars($tempdata["app_rating"]).'</strong>.</li>
            </ul> 

            
            All other terms and conditions of your employment remain unaltered. <br /><br />

            For any clarifications, you may please raise a ticket on Sify HR Helpdesk.  <br /><br />

            We look forward to your continued contribution towards the success of the company. <br /><br />

            <b>Warm Regards</b> <br />

            <img src="@'.base64_encode(file_get_contents($image_sign)).'" /> <br />

            <b>Lalith Sharma</b> <br />
            <b>CHRO</b>

            ';

        break;

        case "9":  //No Revision D Poor Rating (Template 9)
        
            $data['template1'] = '<div>'.Date('d-F-Y').'<br /><br />
            '.$tempdata["app_tit"].'.'.$tempdata["app_name"].'<br />
            Emp. No. '.$tempdata["app_empno"].' <br /><br />
            Dear '.$tempdata["app_fname"].', <br />
            </div>';

            $data['template2'] = '<span><strong>  SUB : PERFORMANCE REVIEW '.date("Y",strtotime("-1 year")).' - '.Date('Y').'</strong></span>';

            $data['template3'] = 'On assessing your performance during the review period April '.date("Y",strtotime("-1 year")).' to March '.Date('Y').', your performance has been rated as <strong>'.htmlspecialchars($tempdata["app_rating"]).'</strong>. <br /><br />
            You are advised to contact your immediate Supervisor & HR Business Partner. <br /><br />

            For any clarifications, you may please raise a ticket on Sify HR Helpdesk. <br /><br /><br />

            <b>Warm Regards</b> <br />

            <img src="@'.base64_encode(file_get_contents($image_sign)).'" /> <br />

            <b>Lalith Sharma</b> <br />
            <b>CHRO</b>

            ';

        break;

        case "10":  //10. Standard Template
        
            $data['template1'] = '<div>'.Date('d-F-Y').'<br /><br />
            '.$tempdata["app_tit"].'.'.$tempdata["app_name"].'<br />
            Emp. No. '.$tempdata["app_empno"].' <br /><br />
            Dear '.$tempdata["app_fname"].', <br />
            </div>';

            $data['template2'] = '<span><strong>  SUB : Performance Based Incentive Payout for FY '.date("Y",strtotime("-1 year")).'-'.Date('Y').'</strong></span><br />';

            $data['template3'] = '<span>The year which went by was challenging with the operating performance of the company being substantially below budget. We continue to make investments for growth across all our three businesses and we should see improved performance with each of our continued efforts individually and collectively.<br /><br />

            Your individual performance during the review period April '.date("Y",strtotime("-1 year")).' to March '.Date('Y').' has been rated as <strong>'.htmlspecialchars($tempdata["app_rating"]).'</strong>. <br /><br />

            On the basis of your individual performance rating, you will be paid a Performance Based Incentive <b>(PBI)</b> amount of <b>Rs.'.$total_payout_a_b.'/-</b> as against your PBI eligibilities for last Fiscal. <br /><br />

            This payout will be made along with the July '.Date('Y').' paycheck after adjusting the tax liability. <br /><br />

            We look forward to your continued contribution and wishing you all the best. <br /><br />

            You may please raise a ticket on Sify HR Helpdesk for clarifications, if any.  <br /><br /><br />

            <b>Warm Regards</b> <br />

            <img src="@'.base64_encode(file_get_contents($image_sign)).'" /> <br />

            <b>Lalith Sharma</b> <br />
            <b>CHRO</b>

            </span>'; 

        break;

        case "11":  //11. Company Template (Mid Mgmt)
        
            $data['template1'] = '<br /><div>30-July-2024<br /><br />
            '.$tempdata["app_tit"].'.'.$tempdata["app_name"].'<br />
            Emp. No. '.$tempdata["app_empno"].' <br /><br />
            Dear '.$tempdata["app_fname"].', <br />
            </div>';

            $data['template2'] = '<span><strong>  SUB : Performance Based Incentive Payout for the financial year '.date("Y",strtotime("-1 year")).'-'.Date('Y').'</strong></span>';

            $data['template3'] = '
            <span>The year which went by was challenging with the operating performance of the company being substantially below budget. We continue to make investments for growth across all our three businesses and we should see improved performance with each of our continued efforts individually and collectively. <br /><br />
            The Performance Based Incentive for the financial year '.date("Y",strtotime("-1 year")).'-'.Date('Y').' has been calculated based on your <strong>Individual Performance (75%)</strong> and <strong>Company Performance (25%)</strong>. <br /><br />

            The details are as follows:
            <style>
				.table-border {
				  border: 1px solid black;border-collapse: collapse;text-align:center;
				}
				.font-size-w{
					font-size:13px;
				}
				.font-text{
					font-size:14px;
				}
            </style>
            
           <ol type="A">
                <li>
                    Your individual performance rating has been evaluated as <b>'.$tempdata["app_rating"].'</b> for the assessment period and you are therefore entitled for performance-based incentive payout of <b>Rs.'.$app_payout_amt.'/-</b> which is <b>'.$tempdata["assessment_percentage_b"].'%</b> of your individual PBI entitlement.
                </li><br />
                <li>
                    Average Company performance [(Revenue + EBIT)/2] has been assessed at <b>'.htmlspecialchars("D (<70%)").'</b> and therefore Company performance payout is <b>NIL</b>.
                </li>
            </ol>
  
   
                <div class="font-size-w"><b>Company Performance Metrics (2023-2024)</b>    <span>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; <b>In INR Million</b></span></div>
                <table style="border: 1px solid black;border-collapse: collapse;text-align:center;">
                    <tr>
                        <td class="table-border" >Company</td>
                        <td class="table-border">FY 23-24</td>
                        <td class="table-border">Budget</td>
                        <td class="table-border">Actual</td>
                        <td class="table-border">% achieved</td>
                    </tr>
                    <tr>
                        <td class="table-border">Metric 1</td>
                        <td class="table-border">Revenue</td>
                        <td class="table-border">40,765</td>
                        <td class="table-border">35,633</td>
                        <td class="table-border">87%</td>
                    </tr>

                    <tr>
                        <td class="table-border">Metric 2</td>
                        <td class="table-border">EBIT</td>
                        <td class="table-border">4,832</td>
                        <td class="table-border">1,877</td>
                        <td class="table-border">39%</td>
                    </tr>
                </table>

            <br /><br />
            <b>The Total PBI payout (A+B) applicable to you is Rs.'.$total_payout_a_b.'/-</b><br /><br />
            This payout will be made along with July 2024 paycheck after adjusting the tax liability.<br /><br />
            Going Forward, your PBI will be processed basis following criterias:

            <ol>
                <li>Individual Performance Rating. (75% of the eligible PBI amount can be earned if the Individual Performance is met as per rating grid).</li><br />
                <li>Company performance will be assessed basis 2 parameters - <b><u>Revenue and EBIT Targets.</b></u> (25% of the eligible PBI amount can be earned if the Company Performance is met).</li>
                <ol type="a">
                    <li>Minimum qualifying criteria will be 70% achievement for Revenue Year on Year.</li><br /><br />
					AND<br/>
                    <li>Minimum qualifying criteria for EBIT will be as under</li><br />

                    <ul>
                        <li>2024-2025 	&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; - 50% achievement as against budgetted target</li>
                        <li>2025-2026 & onwards  - 70% achievement as against budgetted target</li>
                    </ul>  

                    <br />
                    
                </ol>
                <ul>
                    <li>Both the above qualifying parameters (2a & 2b) are to be met as defined for payout. </li>
                </ul>
            </ol>

            Further, upon achievement of the required criterias under point no :2 above, the payout will be as follows for Company performance:

            <ol>
                <table>
                    <tr>
                        <td width="50%" style="text-align:left;">Average of [(Revenue + EBIT)/2]</td>
                        <td width="30%" style="text-align:left;margin-left:10px;">: < 70%</td>
                        <td width="20%" style="text-align:left;">- No Payout   </td>
                    </tr>
                    <tr>
                        <td width="50%" style="text-align:left;">Average of [(Revenue + EBIT)/2]</td>
                        <td width="30%" style="text-align:left;">: between 70%-89%</td>
                        <td width="20%" style="text-align:left;">- 70% Payout</td>
                    </tr>

                    <tr>
                        <td width="50%" style="text-align:left;">Average of [(Revenue + EBIT)/2]</td>
                        <td width="30%" style="text-align:left;">: between 90%-100%</td>
                        <td width="20%" style="text-align:left;">- 90% Payout</td>
                    </tr>

                    <tr>
                        <td width="50%" style="text-align:left;">Average of [(Revenue + EBIT)/2]</td>
                        <td width="30%" style="text-align:left;">: >100%</td>
                        <td width="20%" style="text-align:left;">- 110% Payout</td>
                    </tr>
                </table>
            </ol>

            <span><i><b>Note:</b> The calculation of PBI payout will vary in case of a level change. (Applicable to level 4A & above).</i></span> <br /><br />
            We look forward to your continued contribution and wishing you all the best.<br /><br />
            For any clarifications on the payout, you may please raise a ticket on Sify HR Helpdesk. <br /><br />
			Incase of any clarity on the policy, please connect with your respective HR Business Partner. <br /><br /><br />

            <span> <b>Warm Regards</b> <br />

            <img src="@'.base64_encode(file_get_contents($image_sign)).'" /> <br />

            <b>Lalith Sharma</b> <br />
            <b>CHRO</b>

            </span>';  

        break;

        case "12":  //12. Network Services-Data (Mid Mgmt)
        
            $data['template1'] = '<br /><div>30-July-2024<br /><br />
            '.$tempdata["app_tit"].'.'.$tempdata["app_name"].'<br />
            Emp. No. '.$tempdata["app_empno"].' <br /><br />
            Dear '.$tempdata["app_fname"].', <br />
            </div>';

            $data['template2'] = '<span><strong>  SUB : Performance Based Incentive Payout for the financial year '.date("Y",strtotime("-1 year")).'-'.Date('Y').'</strong></span>';

            $data['template3'] = '
            <span>The year which went by was challenging with the operating performance of the company being substantially below budget. We continue to make investments for growth across all our three businesses and we should see improved performance with each of our continued efforts individually and collectively. <br /><br />
            The Performance Based Incentive for the financial year '.date("Y",strtotime("-1 year")).' - '.Date('Y').' has been calculated based on your <strong>Individual Performance (75%)</strong> and <strong>Business Unit Performance (25%)</strong>. <br /><br />

            The details are as follows:
            <style>
            .table-border {
              border: 1px solid black;border-collapse: collapse;text-align:center;
            }
              .font-size-w{
                font-size:13px;
                }
                .font-text{
                    font-size:14px;
                }

            </style>
            
           <ol type="A"> 
                <li>
                    Your individual performance rating has been evaluated as <b>'.$tempdata["app_rating"].'</b> for the assessment period and you are therefore entitled for performance-based incentive payout of <b>Rs.'.$app_payout_amt.'/-</b> which is <b>'.$tempdata["assessment_percentage_b"].'%</b> of your individual PBI entitlement.
                </li><br />
                <li>
                    Average Business unit performance [(Revenue + EBIT)/2] has been assessed at <strong>'.htmlspecialchars("D(<70%)").'</strong> and therefore your business performance payout is <strong>NIL</strong>.
                </li>
            </ol>

                <div class="font-size-w"><b>Business Performance Metrics (2023-2024)</b>    <span>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; <b>In INR Million</b></span></div>
                <table style="border: 1px solid black;border-collapse: collapse;text-align:center;">
                    <tr>
                        <td class="table-border font-text" width="160">Network Services-Data</td>
                        <td class="table-border font-text" width="100">FY 23-24</td>
                        <td class="table-border font-text" width="100">Budget</td>
                        <td class="table-border font-text" width="100">Actual</td>
                        <td class="table-border font-text" width="100">% achieved</td>
                    </tr>
                    <tr>
                        <td class="table-border">Metric 1</td>
                        <td class="table-border">Revenue</td>
                        <td class="table-border">13,802</td>
                        <td class="table-border">12,636</td>
                        <td class="table-border">92%</td>
                    </tr>

                    <tr>
                        <td class="table-border">Metric 2</td>
                        <td class="table-border">EBIT</td>
                        <td class="table-border">1,595</td>
                        <td class="table-border">466</td>
                        <td class="table-border">29%</td>
                    </tr>
                </table>

            <br /><br />
            <b>The Total PBI payout (A+B) applicable to you is Rs.'.$total_payout_a_b.'/-</b><br /><br />
            This payout will be made along with July 2024 paycheck after adjusting the tax liability.<br /><br />
            Going Forward, your PBI will be processed basis following criterias:

            <ol>
                <li>Individual Performance Rating. (75% of the eligible PBI amount can be earned if the Individual Performance is met as per rating grid).</li><br />
                <li>Business Unit performance will be assessed basis 2 parameters - <b><u>Revenue and EBIT Targets.</b></u> (25% of the eligible PBI amount can be earned if the BU Performance is met).</li><br />
                <ol type="a">
                    <li>Minimum qualifying criteria will be 70% achievement for Revenue Year on Year.</li><br /><br />
					AND<br/>
                    <li>Minimum qualifying criteria for EBIT will be as under</li><br />

                    <ul>
                        <li>2024-2025 	&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; - 50% achievement as against budgetted target</li>
                        <li>2025-2026 & onwards  - 70% achievement as against budgetted target</li>
                    </ul>  

                    <br />
                    
                </ol>
                <ul>
                    <li>Both the above qualifying parameters (2a & 2b) are to be met as defined for payout. </li>
                </ul>
            </ol>

            Further, upon achievement of the required criterias under point no :2 above, the payout will be as follows for business unit performance:

            <ol>
                <table>
                    <tr>
                        <td width="50%" style="text-align:left;">Average of [(Revenue + EBIT)/2]</td>
                        <td width="30%" style="text-align:left;margin-left:10px;">: < 70%</td>
                        <td width="20%" style="text-align:left;">- No Payout   </td>
                    </tr>
                    <tr>
                        <td width="50%" style="text-align:left;">Average of [(Revenue + EBIT)/2]</td>
                        <td width="30%" style="text-align:left;">: between 70%-89%</td>
                        <td width="20%" style="text-align:left;">- 70% Payout</td>
                    </tr>

                    <tr>
                        <td width="50%" style="text-align:left;">Average of [(Revenue + EBIT)/2]</td>
                        <td width="30%" style="text-align:left;">: between 90%-100%</td>
                        <td width="20%" style="text-align:left;">- 90% Payout</td>
                    </tr>

                    <tr>
                        <td width="50%" style="text-align:left;">Average of [(Revenue + EBIT)/2]</td>
                        <td width="30%" style="text-align:left;">: >100%</td>
                        <td width="20%" style="text-align:left;">- 110% Payout</td>
                    </tr>
                </table>
            </ol>

            <span><i><b>Note:</b> The calculation of PBI payout will vary in case of a level change. (Applicable to level 4A & above)</i>.</span> <br /><br />
            We look forward to your continued contribution and wishing you all the best.<br /><br />
            For any clarifications on the payout, you may please raise a ticket on Sify HR Helpdesk. <br /><br />
			Incase of any clarity on the policy, please connect with your respective HR Business Partner. <br /><br /><br />

            <span> <b>Warm Regards</b> <br />

            <img src="@'.base64_encode(file_get_contents($image_sign)).'" /> <br />

            <b>Lalith Sharma</b> <br />
            <b>CHRO</b>

            </span>';  

        break;

        case "13":  //13. Datacenter Services (Mid Mgmt)
        
            $data['template1'] = '<br /><div>30-July-2024<br /><br />
            '.$tempdata["app_tit"].'.'.$tempdata["app_name"].'<br />
            Emp. No. '.$tempdata["app_empno"].' <br /><br />
            Dear '.$tempdata["app_fname"].', <br />
            </div>';

            $data['template2'] = '<span><strong>  SUB : Performance Based Incentive Payout for the financial year '.date("Y",strtotime("-1 year")).'-'.Date('Y').'</strong></span>';

            $data['template3'] = '
            <span>The year which went by was challenging with the operating performance of the company being substantially below budget. We continue to make investments for growth across all our three businesses and we should see improved performance with each of our continued efforts individually and collectively. <br /><br />
            The Performance Based Incentive for the financial year '.date("Y",strtotime("-1 year")).'-'.Date('Y').' has been calculated based on your <strong>Individual Performance (75%)</strong> and <strong>Business Unit Performance (25%)</strong>. <br /><br />

            The details are as follows:
            <style>
				.table-border {
				  border: 1px solid black;border-collapse: collapse;text-align:center;
				}
				.font-size-w{
					font-size:13px;
				}
				.font-text{
					font-size:14px;
				}
            </style>
            
           <ol type="A">
                <li>
                    Your individual performance rating has been evaluated as <b>'.$tempdata["app_rating"].'</b> for the assessment period and you are therefore entitled for performance-based incentive payout of <b>Rs.'.$app_payout_amt.'/-</b> which is <b>'.$tempdata["assessment_percentage_b"].'%</b> of your individual PBI entitlement.
                </li><br />
                <li>
                    Average Business unit performance [(Revenue + EBIT)/2] has been assessed at <br /> <b>C (70% - 89%)</b> and you are therefore entitled for business unit performance incentive payout of <b>Rs.'.$process_amount.'/-</b>.
                </li>
            </ol>

                 <div class="font-size-w"><b>Business Performance Metrics (2023-2024)</b><span>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; <b>In INR Million</b></span></div>
                <table style="border: 1px solid black;border-collapse: collapse;text-align:center;">
                    <tr>
                        <td class="table-border" >DC Services</td>
                        <td class="table-border">FY 23-24</td>
                        <td class="table-border">Budget</td>
                        <td class="table-border">Actual</td>
                        <td class="table-border">% achieved</td>
                    </tr>
                    <tr>
                        <td class="table-border">Metric 1</td>
                        <td class="table-border">Revenue</td>
                        <td class="table-border">12,328</td>
                        <td class="table-border">11,054</td>
                        <td class="table-border">90%</td>
                    </tr>

                    <tr>
                        <td class="table-border">Metric 2</td>
                        <td class="table-border">EBIT</td>
                        <td class="table-border">2,524</td>
                        <td class="table-border">2,127</td>
                        <td class="table-border">84%</td>
                    </tr>
                </table>
                <br /><br />

            <b>The Total PBI payout (A+B) applicable to you is Rs.'.$total_payout_a_b.'/-</b> <br /><br />
            This payout will be made along with July 2024 paycheck after adjusting the tax liability.<br /><br />
            Going Forward, your PBI will be processed basis following criterias:

            <ol>
                <li>Individual Performance Rating. (75% of the eligible PBI amount can be earned if the Individual Performance is met as per rating grid).</li><br />
                <li>Business Unit performance will be assessed basis 2 parameters - <b><u>Revenue and EBIT Targets.</b></u> (25% of the eligible PBI amount can be earned if the BU Performance is met).</li><br />
                <ol type="a">
                    <li>Minimum qualifying criteria will be 70% achievement for Revenue Year on Year.</li><br /><br />
					AND<br/>
                    <li>Minimum qualifying criteria for EBIT will be as under</li><br />

                    <ul>
                        <li>2024-2025 	&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; - 50% achievement as against budgetted target</li>
                        <li>2025-2026 & onwards  - 70% achievement as against budgetted target</li>
                    </ul>  

                    <br />
                    
                </ol>
                <ul>
                    <li>Both the above qualifying parameters (2a & 2b) are to be met as defined for payout. </li>
                </ul>
            </ol>

            Further, upon achievement of the required criterias under point no :2 above, the payout will be as follows for business unit performance:

            <ol>
                <table>
                    <tr>
                        <td width="50%" style="text-align:left;">Average of [(Revenue + EBIT)/2]</td>
                        <td width="30%" style="text-align:left;margin-left:10px;">: < 70%</td>
                        <td width="20%" style="text-align:left;">- No Payout   </td>
                    </tr>
                    <tr>
                        <td width="50%" style="text-align:left;">Average of [(Revenue + EBIT)/2]</td>
                        <td width="30%" style="text-align:left;">: between 70%-89%</td>
                        <td width="20%" style="text-align:left;">- 70% Payout</td>
                    </tr>

                    <tr>
                        <td width="50%" style="text-align:left;">Average of [(Revenue + EBIT)/2]</td>
                        <td width="30%" style="text-align:left;">: between 90%-100%</td>
                        <td width="20%" style="text-align:left;">- 90% Payout</td>
                    </tr>

                    <tr>
                        <td width="50%" style="text-align:left;">Average of [(Revenue + EBIT)/2]</td>
                        <td width="30%" style="text-align:left;">: >100%</td>
                        <td width="20%" style="text-align:left;">- 110% Payout</td>
                    </tr>
                </table>
            </ol>

            <span><i><b>Note:</b> The calculation of PBI payout will vary in case of a level change. (Applicable to level 4A & above)</i>.</span><br /><br />
            We look forward to your continued contribution and wishing you all the best.<br /><br />
            For any clarifications on the payout, you may please raise a ticket on Sify HR Helpdesk. <br /><br />
			Incase of any clarity on the policy, please connect with your respective HR Business Partner. <br /><br /><br />

            <span> <b>Warm Regards</b> <br />

            <img src="@'.base64_encode(file_get_contents($image_sign)).'" /> <br />

            <b>Lalith Sharma</b> <br />
            <b>CHRO</b>

            </span>'; 

        break;

        case "14":  //14. Apps I (Mid Mgmt)
           
            $data['template1'] = '<br /><div>30-July-2024<br /><br />
            '.$tempdata["app_tit"].'.'.$tempdata["app_name"].'<br />
            Emp. No. '.$tempdata["app_empno"].' <br /><br />
            Dear '.$tempdata["app_fname"].', <br />
            </div>';
            
            $data['template2'] = '<span><strong>  SUB : Performance Based Incentive Payout for the financial year '.date("Y",strtotime("-1 year")).'-'.Date('Y').'</strong></span>';

            $data['template3'] = '
            <span>The year which went by was challenging with the operating performance of the company being substantially below budget. We continue to make investments for growth across all our three businesses and we should see improved performance with each of our continued efforts individually and collectively. <br /><br />
            The Performance Based Incentive for the financial year '.date("Y",strtotime("-1 year")).'-'.Date('Y').' has been calculated based on your <strong>Individual Performance (75%)</strong> and <strong>Business Unit Performance (25%)</strong>. <br /><br />

            The details are as follows:
            <style>
				.table-border {
				  border: 1px solid black;border-collapse: collapse;text-align:center;
				}
				.font-size-w{
					font-size:13px;
				}
				.font-text{
					font-size:14px;
				}
            </style>
            
           <ol type="A">
                <li>
                    Your individual performance rating has been evaluated as <b>'.$tempdata["app_rating"].'</b> for the assessment period and you are therefore entitled for performance-based incentive payout of <b>Rs.'.$app_payout_amt.'/-</b>  which is <b>'.$tempdata["assessment_percentage_b"].'%</b> of your individual PBI entitlement.
                </li><br />
                <li>
                    Average Business unit performance [(Revenue + EBIT)/2] has been assessed at <br /> <b>'.htmlspecialchars("D (<70%)").'</b> and therefore your business performance payout is <b>NIL</b>.
                </li>
            </ol>

                <div class="font-size-w"><b>Business Performance Metrics (2023-2024)</b>    <span>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; <b>In INR Million</b></span></div>
                <table style="border: 1px solid black;border-collapse: collapse;text-align:center;">
                    <tr>
                        <td class="table-border" >Apps I</td>
                        <td class="table-border">FY 23-24</td>
                        <td class="table-border">Budget</td>
                        <td class="table-border">Actual</td>
                        <td class="table-border">% achieved</td>
                    </tr>
                    <tr>
                        <td class="table-border">Metric 1</td>
                        <td class="table-border">Revenue</td>
                        <td class="table-border">1,424</td>
                        <td class="table-border">628</td>
                        <td class="table-border">44%</td>
                    </tr>

                    <tr>
                        <td class="table-border">Metric 2</td>
                        <td class="table-border">EBIT</td>
                        <td class="table-border">89</td>
                        <td class="table-border">(469)</td>
                        <td class="table-border">-630%</td>
                    </tr>
                </table>
                <br /><br />


            <b>The Total PBI payout (A+B) applicable to you is Rs.'.$total_payout_a_b.'/-</b><br /><br />
            This payout will be made along with July 2024 paycheck after adjusting the tax liability.<br /><br />
            Going Forward, your PBI will be processed basis following criterias:

            <ol>
                <li>Individual Performance Rating. (75% of the eligible PBI amount can be earned if the Individual Performance is met as per rating grid).</li><br />
                <li>Business Unit performance will be assessed basis 2 parameters - <b><u>Revenue and EBIT Targets.</b></u> (25% of the eligible PBI amount can be earned if the BU Performance is met).</li><br />
                <ol type="a">
                    <li>Minimum qualifying criteria will be 70% achievement for Revenue Year on Year.</li><br /><br />
					AND<br/>
                    <li>Minimum qualifying criteria for EBIT will be as under</li><br />

                    <ul>
                        <li>2024-2025 	&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; - 50% achievement as against budgetted target</li>
                        <li>2025-2026 & onwards  - 70% achievement as against budgetted target</li>
                    </ul>  

                    <br />
                    
                </ol>
                <ul>
                    <li>Both the above qualifying parameters (2a & 2b) are to be met as defined for payout. </li>
                </ul>
            </ol>

            Further, upon achievement of the required criterias under point no :2 above, the payout will be as follows for business unit performance:

            <ol>
                <table>
                    <tr>
                        <td width="50%" style="text-align:left;">Average of [(Revenue + EBIT)/2]</td>
                        <td width="30%" style="text-align:left;margin-left:10px;">: < 70%</td>
                        <td width="20%" style="text-align:left;">- No Payout   </td>
                    </tr>
                    <tr>
                        <td width="50%" style="text-align:left;">Average of [(Revenue + EBIT)/2]</td>
                        <td width="30%" style="text-align:left;">: between 70%-89%</td>
                        <td width="20%" style="text-align:left;">- 70% Payout</td>
                    </tr>

                    <tr>
                        <td width="50%" style="text-align:left;">Average of [(Revenue + EBIT)/2]</td>
                        <td width="30%" style="text-align:left;">: between 90%-100%</td>
                        <td width="20%" style="text-align:left;">- 90% Payout</td>
                    </tr>

                    <tr>
                        <td width="50%" style="text-align:left;">Average of [(Revenue + EBIT)/2]</td>
                        <td width="30%" style="text-align:left;">: >100%</td>
                        <td width="20%" style="text-align:left;">- 110% Payout</td>
                    </tr>
                </table>
            </ol>

            <span><i><b>Note:</b> The calculation of PBI payout will vary in case of a level change. (Applicable to level 4A & above)</i>.</span><br /><br />
            We look forward to your continued contribution and wishing you all the best.<br /><br />
            For any clarifications on the payout, you may please raise a ticket on Sify HR Helpdesk. <br /><br />
			Incase of any clarity on the policy, please connect with your respective HR Business Partner. <br /><br /><br />

            <span> <b>Warm Regards</b> <br />

            <img src="@'.base64_encode(file_get_contents($image_sign)).'" /> <br />

            <b>Lalith Sharma</b> <br />
            <b>CHRO</b>

            </span>'; 

        break;

        case "15":  //15. Apps II (Mid Mgmt)
        
            $data['template1'] = '<br /><div>30-July-2024<br /><br />
            '.$tempdata["app_tit"].'.'.$tempdata["app_name"].'<br />
            Emp. No. '.$tempdata["app_empno"].' <br /><br />
            Dear '.$tempdata["app_fname"].', <br />
            </div>';

            $data['template2'] = '<span><strong>  SUB : Performance Based Incentive Payout for the financial year '.date("Y",strtotime("-1 year")).'-'.Date('Y').'</strong></span>';

            $data['template3'] = '
            <span>The year which went by was challenging with the operating performance of the company being substantially below budget. We continue to make investments for growth across all our three businesses and we should see improved performance with each of our continued efforts individually and collectively. <br /><br />
            The Performance Based Incentive for the financial year '.date("Y",strtotime("-1 year")).'-'.Date('Y').' has been calculated based on your <strong>Individual Performance (75%)</strong> and your <strong>Business Unit Performance (25%)</strong>. <br /><br />

            The details are as follows:
            <style>
				.table-border {
				  border: 1px solid black;border-collapse: collapse;text-align:center;
				}
				.font-size-w{
					font-size:13px;
				}
				.font-text{
					font-size:14px;
				}
            </style>
            
           <ol type="A">
                <li>
                    Your individual performance rating has been evaluated as <b>'.$tempdata["app_rating"].'</b> for the assessment period and you are therefore entitled for performance-based incentive payout of <b>Rs.'.$app_payout_amt.'/-</b> which is <b>'.$tempdata["assessment_percentage_b"].'%</b> of your individual PBI entitlement.
                </li><br />
                <li>
                    Average Business unit performance [(Revenue + EBIT)/2] has been assessed at <b>'.htmlspecialchars("D (<70%)").'</b> and therefore your business performance payout is <b>NIL</b>.
                </li>
            </ol>


                <div class="font-size-w"><b>Business Performance Metrics (2023-2024)</b>    <span>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; <b>In INR Million</b></span></div>
                <table style="border: 1px solid black;border-collapse: collapse;text-align:center;">
                    <tr>
                        <td class="table-border" >Apps II</td>
                        <td class="table-border">FY 23-24</td>
                        <td class="table-border">Budget</td>
                        <td class="table-border">Actual</td>
                        <td class="table-border">% achieved</td>
                    </tr>
                    <tr>
                        <td class="table-border">Metric 1</td>
                        <td class="table-border">Revenue</td>
                        <td class="table-border">791</td>
                        <td class="table-border">807*</td>
                        <td class="table-border">102%</td>
                    </tr>

                    <tr>
                        <td class="table-border">Metric 2</td>
                        <td class="table-border">EBIT</td>
                        <td class="table-border">(203)</td>
                        <td class="table-border">(270)</td>
                        <td class="table-border">-33%</td>
                    </tr>
                </table>
                <br /><br />


            <b>The Total PBI payout (A+B) applicable to you is Rs.'.$total_payout_a_b.'/-</b><br /><br />
            This payout will be made along with July 2024 paycheck after adjusting the tax liability.<br /><br />
            Going Forward, your PBI will be processed basis following criterias:

            <ol>
                <li>Individual Performance Rating. (75% of the eligible PBI amount can be earned if the Individual Performance is met as per rating grid).</li><br />
                <li>Business Unit performance will be assessed basis 2 parameters - <b><u>Revenue and EBIT Targets.</b></u> (25% of the eligible PBI amount can be earned if the BU Performance is met).</li><br />
                <ol type="a">
                    <li>Minimum qualifying criteria will be 70% achievement for Revenue Year on Year.</li><br /><br />
					AND<br/>
                    <li>Minimum qualifying criteria for EBIT will be as under</li><br />

                    <ul>
                        <li>2024-2025 	&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; - 50% achievement as against budgetted target</li>
                        <li>2025-2026 & onwards  - 70% achievement as against budgetted target</li>
                    </ul>  

                    <br />
                    
                </ol>
                <ul>
                    <li>Both the above qualifying parameters (2a & 2b) are to be met as defined for payout. </li>
                </ul>
            </ol>

            Further, upon achievement of the required criterias under point no :2 above, the payout will be as follows for business unit performance:

            <ol>
                <table>
                    <tr>
                        <td width="50%" style="text-align:left;">Average of [(Revenue + EBIT)/2]</td>
                        <td width="30%" style="text-align:left;margin-left:10px;">: < 70%</td>
                        <td width="20%" style="text-align:left;">- No Payout   </td>
                    </tr>
                    <tr>
                        <td width="50%" style="text-align:left;">Average of [(Revenue + EBIT)/2]</td>
                        <td width="30%" style="text-align:left;">: between 70%-89%</td>
                        <td width="20%" style="text-align:left;">- 70% Payout</td>
                    </tr>

                    <tr>
                        <td width="50%" style="text-align:left;">Average of [(Revenue + EBIT)/2]</td>
                        <td width="30%" style="text-align:left;">: between 90%-100%</td>
                        <td width="20%" style="text-align:left;">- 90% Payout</td>
                    </tr>

                    <tr>
                        <td width="50%" style="text-align:left;">Average of [(Revenue + EBIT)/2]</td>
                        <td width="30%" style="text-align:left;">: >100%</td>
                        <td width="20%" style="text-align:left;">- 110% Payout</td>
                    </tr>
                </table>
            </ol>

            <span><i><b>Note:</b> The calculation of PBI payout will vary in case of a level change. (Applicable to level 4A & above)</i>.</span><br /><br />
            We look forward to your continued contribution and wishing you all the best.<br /><br />
            For any clarifications on the payout, you may please raise a ticket on Sify HR Helpdesk. <br /><br />
			Incase of any clarity on the policy, please connect with your respective HR Business Partner. <br /><br /><br />

            <span> <b>Warm Regards</b> <br />

            <img src="@'.base64_encode(file_get_contents($image_sign)).'" /> <br />

            <b>Lalith Sharma</b> <br />
            <b>CHRO</b>

            </span>';  

        break;

        case "16":  //16. Cloud and Managed Services (Mid Mgmt)
        
            $data['template1'] = '<br /><div>30-July-2024<br /><br />
            '.$tempdata["app_tit"].'.'.$tempdata["app_name"].'<br />
            Emp. No. '.$tempdata["app_empno"].' <br /><br />
            Dear '.$tempdata["app_fname"].', <br />
            </div>';

            $data['template2'] = '<span><strong>  SUB : Performance Based Incentive Payout for the financial year '.date("Y",strtotime("-1 year")).'-'.Date('Y').'</strong></span>';

            $data['template3'] = '
            <span>The year which went by was challenging with the operating performance of the company being substantially below budget. We continue to make investments for growth across all our three businesses and we should see improved performance with each of our continued efforts individually and collectively. <br /><br />
            The Performance Based Incentive for the financial year '.date("Y",strtotime("-1 year")).'-'.Date('Y').' has been calculated based on your <strong>Individual Performance (75%)</strong> and your <strong>Business Unit Performance (25%)</strong>. <br /><br />

            The details are as follows:
            <style>
				.table-border {
				  border: 1px solid black;border-collapse: collapse;text-align:center;
				}
				.font-size-w{
					font-size:13px;
				}
				.font-text{
					font-size:14px;
				}
            </style>
            
           <ol type="A">
                <li>
                    Your individual performance rating has been evaluated as <b>'.$tempdata["app_rating"].'</b> for the assessment period and you are therefore entitled for performance-based incentive payout of <b>Rs.'.$app_payout_amt.'/-</b> which is <b>'.$tempdata["assessment_percentage_b"].'%</b> of your individual PBI entitlement.
                </li><br />
                <li>
                    Average Business unit performance [(Revenue + EBIT)/2] has been assessed at <br /><b>'.htmlspecialchars("D (<70%)").'</b> and therefore your business performance payout is <b>NIL</b>.
                </li>
            </ol>
            
                <div class="font-size-w"><b>Business Performance Metrics (2023-2024)</b>    <span>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; <b>In INR Million</b></span></div>
                <table style="border: 1px solid black;border-collapse: collapse;text-align:center;">
                    <tr>
                        <td class="table-border" >CMS</td>
                        <td class="table-border">FY 23-24</td>
                        <td class="table-border">Budget</td>
                        <td class="table-border">Actual</td>
                        <td class="table-border">% achieved</td>
                    </tr>
                    <tr>
                        <td class="table-border">Metric 1</td>
                        <td class="table-border">Revenue</td>
                        <td class="table-border">3377</td>
                        <td class="table-border">2439</td>
                        <td class="table-border">72%</td>
                    </tr>

                    <tr>
                        <td class="table-border">Metric 2</td>
                        <td class="table-border">EBIT</td>
                        <td class="table-border">377</td>
                        <td class="table-border">(171)</td>
                        <td class="table-border">-145%</td>
                    </tr>
                </table>
                <br /><br />


            <b>The Total PBI payout (A+B) applicable to you is Rs.'.$total_payout_a_b.'/-</b><br /><br />
            This payout will be made along with July 2024 paycheck after adjusting the tax liability.<br /><br />
            Going Forward, your PBI will be processed basis following criterias:

            <ol>
                <li>Individual Performance Rating. (75% of the eligible PBI amount can be earned if the Individual Performance is met as per rating grid).</li><br />
                <li>Business Unit performance will be assessed basis 2 parameters - <b><u>Revenue and EBIT Targets.</b></u> (25% of the eligible PBI amount can be earned if the BU Performance is met).</li><br />
                <ol type="a">
                    <li>Minimum qualifying criteria will be 70% achievement for Revenue Year on Year.</li><br /><br />
					AND<br/>
                    <li>Minimum qualifying criteria for EBIT will be as under</li><br />

                    <ul>
                        <li>2024-2025 	&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; - 50% achievement as against budgetted target</li>
                        <li>2025-2026 & onwards  - 70% achievement as against budgetted target</li>
                    </ul>  

                    <br />
                    
                </ol>
                <ul>
                    <li>Both the above qualifying parameters (2a & 2b) are to be met as defined for payout. </li>
                </ul>
            </ol>

            Further, upon achievement of the required criterias under point no :2 above, the payout will be as follows for business unit performance:

            <ol>
                <table>
                    <tr>
                        <td width="50%" style="text-align:left;">Average of [(Revenue + EBIT)/2]</td>
                        <td width="30%" style="text-align:left;margin-left:10px;">: < 70%</td>
                        <td width="20%" style="text-align:left;">- No Payout   </td>
                    </tr>
                    <tr>
                        <td width="50%" style="text-align:left;">Average of [(Revenue + EBIT)/2]</td>
                        <td width="30%" style="text-align:left;">: between 70%-89%</td>
                        <td width="20%" style="text-align:left;">- 70% Payout</td>
                    </tr>

                    <tr>
                        <td width="50%" style="text-align:left;">Average of [(Revenue + EBIT)/2]</td>
                        <td width="30%" style="text-align:left;">: between 90%-100%</td>
                        <td width="20%" style="text-align:left;">- 90% Payout</td>
                    </tr>

                    <tr>
                        <td width="50%" style="text-align:left;">Average of [(Revenue + EBIT)/2]</td>
                        <td width="30%" style="text-align:left;">: >100%</td>
                        <td width="20%" style="text-align:left;">- 110% Payout</td>
                    </tr>
                </table>
            </ol>

            <span><i><b>Note:</b> The calculation of PBI payout will vary in case of a level change. (Applicable to level 4A & above)</i>.</span><br /><br />
            We look forward to your continued contribution and wishing you all the best.<br /><br />
            For any clarifications on the payout, you may please raise a ticket on Sify HR Helpdesk. <br /><br />
			Incase of any clarity on the policy, please connect with your respective HR Business Partner. <br /><br /><br />

            <span> <b>Warm Regards</b> <br />

            <img src="@'.base64_encode(file_get_contents($image_sign)).'" /> <br />

            <b>Lalith Sharma</b> <br />
            <b>CHRO</b>

            </span>';  

        break;

        case "17":  //17. TIS (Mid Mgmt)
        
            $data['template1'] = '<br /><div>30-July-2024<br /><br />
            '.$tempdata["app_tit"].'.'.$tempdata["app_name"].'<br />
            Emp. No. '.$tempdata["app_empno"].' <br /><br />
            Dear '.$tempdata["app_fname"].', <br />
            </div>';

            $data['template2'] = '<span><strong>  SUB : Performance Based Incentive Payout for the financial year '.date("Y",strtotime("-1 year")).'-'.Date('Y').'</strong></span>';

            $data['template3'] = '
            <span>The year which went by was challenging with the operating performance of the company being substantially below budget. We continue to make investments for growth across all our three businesses and we should see improved performance with each of our continued efforts individually and collectively. <br /><br />
            The Performance Based Incentive for the financial year '.date("Y",strtotime("-1 year")).'-'.Date('Y').' has been calculated based on your <strong>Individual Performance (75%)</strong> and your <strong>Business Unit Performance (25%)</strong>. <br /><br />

            The details are as follows:
            <style>
				.table-border {
				  border: 1px solid black;border-collapse: collapse;text-align:center;
				}
				.font-size-w{
					font-size:13px;
				}
				.font-text{
					font-size:14px;
				}
            </style>
            
           <ol type="A">
                <li>
                    Your individual performance rating has been evaluated as <b>'.$tempdata["app_rating"].'</b> for the assessment period and you are therefore entitled for performance-based incentive payout of <b>Rs.'.$app_payout_amt.'/-</b> which is <b>'.$tempdata["assessment_percentage_b"].'%</b> of your individual PBI entitlement.
                </li><br />
                <li>
                    Average Business unit performance [(Revenue + EBIT)/2] has been assessed at <br /><b>'.htmlspecialchars("D (<70%)").'</b> and therefore your business performance payout is <b>NIL</b>.
                </li>
            </ol>

                <div class="font-size-w"><b>Business Performance Metrics (2023-2024)</b>    <span>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; <b>In INR Million</b></span></div>
                <table style="border: 1px solid black;border-collapse: collapse;text-align:center;">
                    <tr>
                        <td class="table-border" >TIS</td>
                        <td class="table-border">FY 23-24</td>
                        <td class="table-border">Budget</td>
                        <td class="table-border">Actual</td>
                        <td class="table-border">% achieved</td>
                    </tr>
                    <tr>
                        <td class="table-border">Metric 1</td>
                        <td class="table-border">Revenue</td>
                        <td class="table-border">5,176</td>
                        <td class="table-border">3,166</td>
                        <td class="table-border">61%</td>
                    </tr>

                    <tr>
                        <td class="table-border">Metric 2</td>
                        <td class="table-border">EBIT</td>
                        <td class="table-border">177</td>
                        <td class="table-border">55</td>
                        <td class="table-border">31%</td>
                    </tr>
                </table>
                <br /><br />


            <b>The Total PBI payout (A+B) applicable to you is Rs.'.$total_payout_a_b.'/-</b><br /><br />
            This payout will be made along with July 2024 paycheck after adjusting the tax liability.<br /><br />
            Going Forward, your PBI will be processed basis following criterias:

            <ol>
                <li>Individual Performance Rating. (75% of the eligible PBI amount can be earned if the Individual Performance is met as per rating grid).</li><br />
                <li>Business Unit performance will be assessed basis 2 parameters - <b><u>Revenue and EBIT Targets.</b></u> (25% of the eligible PBI amount can be earned if the BU Performance is met).</li><br />
                <ol type="a">
                    <li>Minimum qualifying criteria will be 70% achievement for Revenue Year on Year.</li><br /><br />
					AND<br/>
                    <li>Minimum qualifying criteria for EBIT will be as under</li><br />

                    <ul>
                        <li>2024-2025 	&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; - 50% achievement as against budgetted target</li>
                        <li>2025-2026 & onwards  - 70% achievement as against budgetted target</li>
                    </ul>  

                    <br />
                    
                </ol>
                <ul>
                    <li>Both the above qualifying parameters (2a & 2b) are to be met as defined for payout. </li>
                </ul>
            </ol>

            Further, upon achievement of the required criterias under point no :2 above, the payout will be as follows for business unit performance:

            <ol>
                <table>
                    <tr>
                        <td width="50%" style="text-align:left;">Average of [(Revenue + EBIT)/2]</td>
                        <td width="30%" style="text-align:left;margin-left:10px;">: < 70%</td>
                        <td width="20%" style="text-align:left;">- No Payout   </td>
                    </tr>
                    <tr>
                        <td width="50%" style="text-align:left;">Average of [(Revenue + EBIT)/2]</td>
                        <td width="30%" style="text-align:left;">: between 70%-89%</td>
                        <td width="20%" style="text-align:left;">- 70% Payout</td>
                    </tr>

                    <tr>
                        <td width="50%" style="text-align:left;">Average of [(Revenue + EBIT)/2]</td>
                        <td width="30%" style="text-align:left;">: between 90%-100%</td>
                        <td width="20%" style="text-align:left;">- 90% Payout</td>
                    </tr>

                    <tr>
                        <td width="50%" style="text-align:left;">Average of [(Revenue + EBIT)/2]</td>
                        <td width="30%" style="text-align:left;">: >100%</td>
                        <td width="20%" style="text-align:left;">- 110% Payout</td>
                    </tr>
                </table>
            </ol>

            <span><i><b>Note:</b> The calculation of PBI payout will vary in case of a level change. (Applicable to level 4A & above)</i>.</span><br /><br />
            We look forward to your continued contribution and wishing you all the best.<br /><br />
            For any clarifications on the payout, you may please raise a ticket on Sify HR Helpdesk. <br /><br />
			Incase of any clarity on the policy, please connect with your respective HR Business Partner. <br /><br /><br />

            <span> <b>Warm Regards</b> <br />

            <img src="@'.base64_encode(file_get_contents($image_sign)).'" /> <br />

            <b>Lalith Sharma</b> <br />
            <b>CHRO</b>

            </span>';  

        break;

        case "18":  //18. Company Template (Sr. Mgmt)
        
            $data['template1'] = '<br /><div>30-July-2024<br /><br />
            '.$tempdata["app_tit"].'.'.$tempdata["app_name"].'<br />
            Emp. No. '.$tempdata["app_empno"].' <br /><br />
            Dear '.$tempdata["app_fname"].', <br />
            </div>';

            $data['template2'] = '<span><strong>  SUB : Performance Based Incentive Payout for the financial year '.date("Y",strtotime("-1 year")).'-'.Date('Y').'</strong></span>';

            $data['template3'] = '
            <span>The year which went by was challenging with the operating performance of the company being substantially below budget. We continue to make investments for growth across all our three businesses and we should see improved performance with each of our continued efforts individually and collectively. <br /><br />
            The Performance Based Incentive for the financial year '.date("Y",strtotime("-1 year")).'-'.Date('Y').' has been calculated based on your <strong>Individual Performance (50%)</strong> and <strong>Company Performance (50%)</strong>. <br /><br />

            The details are as follows:
            <style>
				.table-border {
				  border: 1px solid black;border-collapse: collapse;text-align:center;
				}
				.font-size-w{
					font-size:13px;
				}
				.font-text{
					font-size:14px;
				}
            </style>
            
           <ol type="A">
                <li>
                    Your individual performance rating has been evaluated as <b>'.$tempdata["app_rating"].'</b> for the assessment period and you are therefore entitled for performance-based incentive payout of <b>Rs.'.$app_payout_amt.'/-</b> which is <b>'.$tempdata["assessment_percentage_b"].'%</b> of your individual PBI entitlement.
                </li><br />
                <li>
                    Average Company performance [(Revenue + EBIT)/2] has been assessed at <b>'.htmlspecialchars("D (<70%)").'</b> and therefore Company performance payout is <b>NIL</b>.
                </li>
            </ol>

                       
            
                <div class="font-size-w"><b>Company Performance Metrics (2023-2024)</b>    <span>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; <b>In INR Million</b></span></div>
                <table style="border: 1px solid black;border-collapse: collapse;text-align:center;">
                    <tr>
                        <td class="table-border">Company</td>
                        <td class="table-border">FY 23-24</td>
                        <td class="table-border">Budget</td>
                        <td class="table-border">Actual</td>
                        <td class="table-border">% achieved</td>
                    </tr>
                    <tr>
                        <td class="table-border">Metric 1</td>
                        <td class="table-border">Revenue</td>
                        <td class="table-border">40,765</td>
                        <td class="table-border">35,633</td>
                        <td class="table-border">87%</td>
                    </tr>

                    <tr>
                        <td class="table-border">Metric 2</td>
                        <td class="table-border">EBIT</td>
                        <td class="table-border">4,832</td>
                        <td class="table-border">1,877</td>
                        <td class="table-border">39%</td>
                    </tr>
                </table>
                <br /><br />
            

            <b>The Total PBI payout (A+B) applicable to you is Rs.'.$total_payout_a_b.'/-</b><br /><br />
            This payout will be made along with July 2024 paycheck after adjusting the tax liability.<br /><br />
            Going Forward, your PBI will be processed basis following criterias:

            <ol>
                <li>Individual Performance Rating. (50% of the eligible PBI amount can be earned if the Individual Performance is met as per rating grid).</li><br />
                <li>Company performance will be assessed basis 2 parameters - <b><u>Revenue and EBIT Targets.</b></u> (50% of the eligible PBI amount can be earned if the Company Performance is met).</li><br />
                <ol type="a">
                    <li>Minimum qualifying criteria will be 70% achievement for Revenue Year on Year.</li><br /><br />
					AND<br/>
                    <li>Minimum qualifying criteria for EBIT will be as under</li><br />

                    <ul>
                        <li>2024-2025 	&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; - 50% achievement as against budgetted target</li>
                        <li>2025-2026 & onwards  - 70% achievement as against budgetted target</li>
                    </ul>  

                    <br />
                    
                </ol>
                <ul>
                    <li>Both the above qualifying parameters (2a & 2b) are to be met as defined for payout. </li>
                </ul>
            </ol>

            Further, upon achievement of the required criterias under point no :2 above, the payout will be as follows for Company performance:

            <ol>
                <table>
                    <tr>
                        <td width="50%" style="text-align:left;">Average of [(Revenue + EBIT)/2]</td>
                        <td width="30%" style="text-align:left;margin-left:10px;">: < 70%</td>
                        <td width="20%" style="text-align:left;">- No Payout   </td>
                    </tr>
                    <tr>
                        <td width="50%" style="text-align:left;">Average of [(Revenue + EBIT)/2]</td>
                        <td width="30%" style="text-align:left;">: between 70%-89%</td>
                        <td width="20%" style="text-align:left;">- 70% Payout</td>
                    </tr>

                    <tr>
                        <td width="50%" style="text-align:left;">Average of [(Revenue + EBIT)/2]</td>
                        <td width="30%" style="text-align:left;">: between 90%-100%</td>
                        <td width="20%" style="text-align:left;">- 90% Payout</td>
                    </tr>

                    <tr>
                        <td width="50%" style="text-align:left;">Average of [(Revenue + EBIT)/2]</td>
                        <td width="30%" style="text-align:left;">: >100%</td>
                        <td width="20%" style="text-align:left;">- 110% Payout</td>
                    </tr>
                </table>
            </ol>

            <span><i><b>Note:</b> The calculation of PBI payout will vary in case of a level change. (Applicable to level 4A & above)</i>.</span><br /><br />
            We look forward to your continued contribution and wishing you all the best.<br /><br />
            For any clarifications on the payout, you may please raise a ticket on Sify HR Helpdesk. <br /><br />
			Incase of any clarity on the policy, please connect with your respective HR Business Partner. <br /><br /><br />

            <span> <b>Warm Regards</b> <br />

            <img src="@'.base64_encode(file_get_contents($image_sign)).'" /> <br />

            <b>Lalith Sharma</b> <br />
            <b>CHRO</b>

            </span>';  

        break;

        case "19":  //19. Network Services-Data-(Sr. Mgmt)
        
            $data['template1'] = '<br /><div>30-July-2024<br /><br />
            '.$tempdata["app_tit"].'.'.$tempdata["app_name"].'<br />
            Emp. No. '.$tempdata["app_empno"].' <br /><br />
            Dear '.$tempdata["app_fname"].', <br />
            </div>';

            $data['template2'] = '<span><strong>  SUB : Performance Based Incentive Payout for the financial year '.date("Y",strtotime("-1 year")).'-'.Date('Y').'</strong></span>';

            $data['template3'] = '
            <span>The year which went by was challenging with the operating performance of the company being substantially below budget. We continue to make investments for growth across all our three businesses and we should see improved performance with each of our continued efforts individually and collectively. <br /><br />
            The Performance Based Incentive for the financial year '.date("Y",strtotime("-1 year")).'-'.Date('Y').' has been calculated based on your <strong>Individual Performance (50%)</strong> and your <strong>Business Unit Performance (50%)</strong>. <br /><br />

            The details are as follows:
            <style>
				.table-border {
				  border: 1px solid black;border-collapse: collapse;text-align:center;
				}
				.font-size-w{
					font-size:13px;
				}
				.font-text{
					font-size:14px;
				}
            </style>
            
           <ol type="A">
                <li>
                    Your individual performance rating has been evaluated as <b>'.$tempdata["app_rating"].'</b> for the assessment period and you are therefore entitled for performance-based incentive payout of <b>Rs.'.$app_payout_amt.'/-</b> which is <b>'.$tempdata["assessment_percentage_b"].'%</b> of your individual PBI entitlement.
                </li><br />
                <li>
                    Average Business unit performance [(Revenue + EBIT)/2] has been assessed at <strong>'.htmlspecialchars("D(<70%)").'</strong> and therefore your business performance payout is <strong>NIL</strong>.
                </li>
            </ol>

                <div class="font-size-w"><b>Business Performance Metrics (2023-2024)</b>    <span>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; <b>In INR Million</b></span></div>
                <table style="border: 1px solid black;border-collapse: collapse;text-align:center;">
                    <tr>
                        <td class="table-border font-text" width="160">Network Services-Data</td>
                        <td class="table-border font-text" width="100">FY 23-24</td>
                        <td class="table-border font-text" width="100">Budget</td>
                        <td class="table-border font-text" width="100">Actual</td>
                        <td class="table-border font-text" width="100">% achieved</td>
                    </tr>
                    <tr>
                        <td class="table-border">Metric 1</td>
                        <td class="table-border">Revenue</td>
                        <td class="table-border">13,802</td>
                        <td class="table-border">12,636</td>
                        <td class="table-border">92%</td>
                    </tr>

                    <tr>
                        <td class="table-border">Metric 2</td>
                        <td class="table-border">EBIT</td>
                        <td class="table-border">1,595</td>
                        <td class="table-border">466</td>
                        <td class="table-border">29%</td>
                    </tr>
                </table>
                <br /><br />

            <b>The Total PBI payout (A+B) applicable to you is Rs.'.$total_payout_a_b.'/-</b> <br /><br />
            This payout will be made along with July 2024 paycheck after adjusting the tax liability.<br /><br />
            Going Forward, your PBI will be processed basis following criterias:

            <ol>
                <li>Individual Performance Rating. (50% of the eligible PBI amount can be earned if the Individual Performance is met as per rating grid).</li><br />
                <li>Business Unit performance will be assessed basis 2 parameters - <b><u>Revenue and EBIT Targets.</b></u> (50% of the eligible PBI amount can be earned if the BU Performance is met).</li><br />
                <ol type="a">
                    <li>Minimum qualifying criteria will be 70% achievement for Revenue Year on Year.</li><br /><br />
					AND<br/>
                    <li>Minimum qualifying criteria for EBIT will be as under</li><br />

                    <ul>
                        <li>2024-2025 	&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; - 50% achievement as against budgetted target</li>
                        <li>2025-2026 & onwards  - 70% achievement as against budgetted target</li>
                    </ul>  

                    <br />
                    
                </ol>
                <ul>
                    <li>Both the above qualifying parameters (2a & 2b) are to be met as defined for payout. </li>
                </ul>
            </ol>

            Further, upon achievement of the required criterias under point no :2 above, the payout will be as follows for business unit performance:

            <ol>
                <table>
                    <tr>
                        <td width="50%" style="text-align:left;">Average of [(Revenue + EBIT)/2]</td>
                        <td width="30%" style="text-align:left;margin-left:10px;">: < 70%</td>
                        <td width="20%" style="text-align:left;">- No Payout   </td>
                    </tr>
                    <tr>
                        <td width="50%" style="text-align:left;">Average of [(Revenue + EBIT)/2]</td>
                        <td width="30%" style="text-align:left;">: between 70%-89%</td>
                        <td width="20%" style="text-align:left;">- 70% Payout</td>
                    </tr>

                    <tr>
                        <td width="50%" style="text-align:left;">Average of [(Revenue + EBIT)/2]</td>
                        <td width="30%" style="text-align:left;">: between 90%-100%</td>
                        <td width="20%" style="text-align:left;">- 90% Payout</td>
                    </tr>

                    <tr>
                        <td width="50%" style="text-align:left;">Average of [(Revenue + EBIT)/2]</td>
                        <td width="30%" style="text-align:left;">: >100%</td>
                        <td width="20%" style="text-align:left;">- 110% Payout</td>
                    </tr>
                </table>
            </ol>

            <span><i><b>Note:</b> The calculation of PBI payout will vary in case of a level change. (Applicable to level 4A & above)</i>.</span><br /><br />
            We look forward to your continued contribution and wishing you all the best.<br /><br />
            For any clarifications on the payout, you may please raise a ticket on Sify HR Helpdesk. <br /><br />
			Incase of any clarity on the policy, please connect with your respective HR Business Partner. <br /><br /><br />

            <span> <b>Warm Regards</b> <br />

            <img src="@'.base64_encode(file_get_contents($image_sign)).'" /> <br />

            <b>Lalith Sharma</b> <br />
            <b>CHRO</b>

            </span>';  

        break;

        case "20":  //20. Network Services-Voice (Sr. Mgmt)
        
            $data['template1'] = '<br /><div>'.Date('d-F-Y').'<br /><br />
            '.$tempdata["app_tit"].'.'.$tempdata["app_name"].'<br />
            Emp. No. '.$tempdata["app_empno"].' <br /><br />
            Dear '.$tempdata["app_fname"].', <br />
            </div>';

            $data['template2'] = '<span><strong>  SUB : Performance Based Incentive Payout for the financial year '.date("Y",strtotime("-1 year")).'-'.Date('Y').'</strong></span>';

            $data['template3'] = '
            <span>The year which went by was challenging with the operating performance of the company being substantially below budget. We continue to make investments for growth across all our three businesses and we should see improved performance with each of our continued efforts individually and collectively. <br /><br />
            The Performance Based Incentive for the financial year '.date("Y",strtotime("-1 year")).'-'.Date('Y').' has been calculated based on your <strong>Individual Performance (50%)</strong> and your <strong>Business Unit Performance (50%)</strong>. <br /><br />

            The details are as follows:
            <style>
				.table-border {
				  border: 1px solid black;border-collapse: collapse;text-align:center;
				}
				.font-size-w{
					font-size:13px;
				}
				.font-text{
					font-size:14px;
				}
            </style>
            
           <ol type="A">
                <li>
                    Your individual performance rating has been evaluated as <b>'.$tempdata["app_rating"].'</b> for the assessment period and you are therefore entitled for performance-based incentive payout of <b>Rs.'.$app_payout_amt.'/-</b> which is <b>'.$tempdata["assessment_percentage_b"].'%</b> of your individual PBI entitlement.
                </li><br />
                <li>
                    Your (average) Business unit performance [(Revenue + EBIT)/2] has been assessed at <strong>'.htmlspecialchars("B (90-100%)").'</strong> and you are therefore entitled for business unit performance incentive payout of <b>Rs.'.$process_amount.'/-</b>.
                </li>
            </ol>

                       
            <ol>
                <div class="font-size-w"><b>Business Performance Metrics (2023-2024)</b>    <span>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; <b>In INR Million</b></span></div>
                <table style="border: 1px solid black;border-collapse: collapse;text-align:center;">
                    <tr>
                        <td class="table-border font-text" width="160">Network Services-Voice</td>
                        <td class="table-border font-text" width="100">FY 23-24</td>
                        <td class="table-border font-text" width="100">Budget</td>
                        <td class="table-border font-text" width="100">Actual</td>
                        <td class="table-border font-text" width="100">% achieved</td>
                    </tr>
                    <tr>
                        <td class="table-border">Metric 1</td>
                        <td class="table-border">Revenue</td>
                        <td class="table-border">3077</td>
                        <td class="table-border">3486</td>
                        <td class="table-border">113%</td>
                    </tr>

                    <tr>
                        <td class="table-border">Metric 2</td>
                        <td class="table-border">EBIT</td>
                        <td class="table-border">140</td>
                        <td class="table-border">115</td>
                        <td class="table-border">82%</td>
                    </tr>
                </table>
                <br /><br />
            </ol>

            <b>The Total PBI payout (A+B) applicable to you is <b>Rs.'.$total_payout_a_b.'/-</b><br /><br />
            This payout will be made along with July 2024 paycheck after adjusting the tax liability.<br /><br />
            Going Forward, your PBI will be processed basis following criterias:

            <ol>
                <li>Individual Performance Rating. (50% of the eligible PBI amount can be earned if the Individual Performance is met as per rating grid).</li><br />
                <li>Business Unit performance will be assessed basis 2 parameters - <b><u>Revenue and EBIT Targets.</b></u> (50% of the eligible PBI amount can be earned if the BU Performance is met).</li><br />
                <ol type="a">
                    <li>Minimum qualifying criteria will be 70% achievement for Revenue Year on Year.</li><br /><br />
					AND<br/>
                    <li>Minimum qualifying criteria for EBIT will be as under</li><br />

                    <ul>
                        <li>2024-2025 	&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; - 50% achievement as against budgetted target</li>
                        <li>2025-2026 & onwards  - 70% achievement as against budgetted target</li>
                    </ul>  

                    <br />
                    
                </ol>
                <ul>
                    <li>Both the above qualifying parameters (2a & 2b) are to be met as defined for payout. </li>
                </ul>
            </ol>

            Further, upon achievement of the required criterias under point no :2 above, the payout will be as follows for business unit performance:

            <ol>
                <table>
                    <tr>
                        <td width="50%" style="text-align:left;">Average of [(Revenue + EBIT)/2]</td>
                        <td width="30%" style="text-align:left;margin-left:10px;">: < 70%</td>
                        <td width="20%" style="text-align:left;">- No Payout   </td>
                    </tr>
                    <tr>
                        <td width="50%" style="text-align:left;">Average of [(Revenue + EBIT)/2]</td>
                        <td width="30%" style="text-align:left;">: between 70%-89%</td>
                        <td width="20%" style="text-align:left;">- 70% Payout</td>
                    </tr>

                    <tr>
                        <td width="50%" style="text-align:left;">Average of [(Revenue + EBIT)/2]</td>
                        <td width="30%" style="text-align:left;">: between 90%-100%</td>
                        <td width="20%" style="text-align:left;">- 90% Payout</td>
                    </tr>

                    <tr>
                        <td width="50%" style="text-align:left;">Average of [(Revenue + EBIT)/2]</td>
                        <td width="30%" style="text-align:left;">: >100%</td>
                        <td width="20%" style="text-align:left;">- 110% Payout</td>
                    </tr>
                </table>
            </ol>

            <span><b>Note:</b> The calculation of PBI payout will vary in case of a level change. (Applicable to level 4A & above).</span>
            We look forward to your continued contribution and wishing you all the best.<br /><br />
            For any clarifications on the payout, you may please raise a ticket on Sify HR Helpdesk. <br /><br />
			Incase of any clarity on the policy, please connect with your respective HR Business Partner. <br /><br /><br />

            <span> <b>Warm Regards</b> <br />

            <img src="@'.base64_encode(file_get_contents($image_sign)).'" /> <br />

            <b>Lalith Sharma</b> <br />
            <b>CHRO</b>

            </span>';  

        break;

        case "21":  //21. Datacenter Services (Sr. Mgmt)
        
            $data['template1'] = '<br /><div>'.Date('d-F-Y').'<br /><br />
            '.$tempdata["app_tit"].'.'.$tempdata["app_name"].'<br />
            Emp. No. '.$tempdata["app_empno"].' <br /><br />
            Dear '.$tempdata["app_fname"].', <br />
            </div>';

            $data['template2'] = '<span><strong>  SUB : Performance Based Incentive Payout for the financial year '.date("Y",strtotime("-1 year")).'-'.Date('Y').'</strong></span>';

            $data['template3'] = '
            <span>The year which went by was challenging with the operating performance of the company being substantially below budget. We continue to make investments for growth across all our three businesses and we should see improved performance with each of our continued efforts individually and collectively. <br /><br />
            The Performance Based Incentive for the financial year '.date("Y",strtotime("-1 year")).'-'.Date('Y').' has been calculated based on your <strong>Individual Performance (50%)</strong> and your <strong>Business Unit Performance (50%)</strong>. <br /><br />

            The details are as follows:
            <style>
				.table-border {
				  border: 1px solid black;border-collapse: collapse;text-align:center;
				}
				.font-size-w{
					font-size:13px;
				}
				.font-text{
					font-size:14px;
				}
            </style>
            
           <ol type="A">
                <li>
                    Your individual performance rating has been evaluated as <b>'.$tempdata["app_rating"].'</b> for the assessment period and you are therefore entitled for performance-based incentive payout of <b>Rs.'.$app_payout_amt.'/-</b> which is <b>'.$tempdata["assessment_percentage_b"].'%</b> of your individual PBI entitlement.
                </li><br />
                <li>
                    Your (average) Business unit performance [(Revenue + EBIT)/2] has been assessed at <b>C (70% - 89%)</b> and you are therefore entitled for business unit performance incentive payout of <b>Rs.'.$process_amount.'/-</b>.
                </li>
            </ol>

                       
            <ol>
                <div class="font-size-w"><b>Business Performance Metrics (2023-2024)</b>    <span>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; <b>In INR Million</b></span></div>
                <table style="border: 1px solid black;border-collapse: collapse;text-align:center;">
                    <tr>
                        <td class="table-border" >DC Services</td>
                        <td class="table-border">FY 23-24</td>
                        <td class="table-border">Budget</td>
                        <td class="table-border">Actual</td>
                        <td class="table-border">% achieved</td>
                    </tr>
                    <tr>
                        <td class="table-border">Metric 1</td>
                        <td class="table-border">Revenue</td>
                        <td class="table-border">12,328</td>
                        <td class="table-border">11,054</td>
                        <td class="table-border">90%</td>
                    </tr>

                    <tr>
                        <td class="table-border">Metric 2</td>
                        <td class="table-border">EBIT</td>
                        <td class="table-border">2,524</td>
                        <td class="table-border">2,127</td>
                        <td class="table-border">84%</td>
                    </tr>
                </table>
                <br /><br />
            </ol>

            <b>The Total PBI payout (A+B) applicable to you is <b>Rs.'.$total_payout_a_b.'/-</b> <br /><br />
            This payout will be made along with July 2024 paycheck after adjusting the tax liability.<br /><br />
            Going Forward, your PBI will be processed basis following criterias:

            <ol>
                <li>Individual Performance Rating. (50% of the eligible PBI amount can be earned if the Individual Performance is met as per rating grid).</li><br />
                <li>Business Unit performance will be assessed basis 2 parameters - <b><u>Revenue and EBIT Targets.</b></u> (50% of the eligible PBI amount can be earned if the BU Performance is met).</li><br />
                <ol type="a">
                    <li>Minimum qualifying criteria will be 70% achievement for Revenue Year on Year.</li><br /><br />
					AND<br/>
                    <li>Minimum qualifying criteria for EBIT will be as under</li><br />

                    <ul>
                        <li>2024-2025 	&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; - 50% achievement as against budgetted target</li>
                        <li>2025-2026 & onwards  - 70% achievement as against budgetted target</li>
                    </ul>  

                    <br />
                    
                </ol>
                <ul>
                    <li>Both the above qualifying parameters (2a & 2b) are to be met as defined for payout. </li>
                </ul>
            </ol>

            Further, upon achievement of the required criterias under point no :2 above, the payout will be as follows for business unit performance:

            <ol>
                <table>
                    <tr>
                        <td width="50%" style="text-align:left;">Average of [(Revenue + EBIT)/2]</td>
                        <td width="30%" style="text-align:left;margin-left:10px;">: < 70%</td>
                        <td width="20%" style="text-align:left;">- No Payout   </td>
                    </tr>
                    <tr>
                        <td width="50%" style="text-align:left;">Average of [(Revenue + EBIT)/2]</td>
                        <td width="30%" style="text-align:left;">: between 70%-89%</td>
                        <td width="20%" style="text-align:left;">- 70% Payout</td>
                    </tr>

                    <tr>
                        <td width="50%" style="text-align:left;">Average of [(Revenue + EBIT)/2]</td>
                        <td width="30%" style="text-align:left;">: between 90%-100%</td>
                        <td width="20%" style="text-align:left;">- 90% Payout</td>
                    </tr>

                    <tr>
                        <td width="50%" style="text-align:left;">Average of [(Revenue + EBIT)/2]</td>
                        <td width="30%" style="text-align:left;">: >100%</td>
                        <td width="20%" style="text-align:left;">- 110% Payout</td>
                    </tr>
                </table>
            </ol>

            <span><b>Note:</b> The calculation of PBI payout will vary in case of a level change. (Applicable to level 4A & above).</span>
            We look forward to your continued contribution and wishing you all the best.<br /><br />
            For any clarifications on the payout, you may please raise a ticket on Sify HR Helpdesk. <br /><br />
			Incase of any clarity on the policy, please connect with your respective HR Business Partner. <br /><br /><br />

            <span> <b>Warm Regards</b> <br />

            <img src="@'.base64_encode(file_get_contents($image_sign)).'" /> <br />

            <b>Lalith Sharma</b> <br />
            <b>CHRO</b>

            </span>'; 

        break;

        case "22":  //22. Apps II (Sr. Mgmt)
        
            $data['template1'] = '<br /><div>'.Date('d-F-Y').'<br /><br />
            '.$tempdata["app_tit"].'.'.$tempdata["app_name"].'<br />
            Emp. No. '.$tempdata["app_empno"].' <br /><br />
            Dear '.$tempdata["app_fname"].', <br />
            </div>';

            $data['template2'] = '<span><strong>  SUB : Performance Based Incentive Payout for the financial year '.date("Y",strtotime("-1 year")).'-'.Date('Y').'</strong></span>';

            $data['template3'] = '
            <span>The year which went by was challenging with the operating performance of the company being substantially below budget. We continue to make investments for growth across all our three businesses and we should see improved performance with each of our continued efforts individually and collectively. <br /><br />
            The Performance Based Incentive for the financial year '.date("Y",strtotime("-1 year")).'-'.Date('Y').' has been calculated based on your <strong>Individual Performance (50%)</strong> and your <strong>Business Unit Performance (50%)</strong>. <br /><br />

            The details are as follows:
            <style>
				.table-border {
				  border: 1px solid black;border-collapse: collapse;text-align:center;
				}
				.font-size-w{
					font-size:13px;
				}
				.font-text{
					font-size:14px;
				}
            </style>
            
           <ol type="A">
                <li>
                    Your individual performance rating has been evaluated as <b>'.$tempdata["app_rating"].'</b> for the assessment period and you are therefore entitled for performance-based incentive payout of <b>Rs.'.$app_payout_amt.'/-</b> which is <b>'.$tempdata["assessment_percentage_b"].'%</b> of your individual PBI entitlement.
                </li><br />
                <li>
                    Your (average) Business unit performance [(Revenue + EBIT)/2] has been assessed at <b>'.htmlspecialchars("D (<70%)").'</b> and you are therefore entitled for business unit performance incentive payout is <b>NIL</b>.
                </li>
            </ol>

                       
            <ol>
                <div class="font-size-w"><b>Business Performance Metrics (2023-2024)</b>    <span>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; <b>In INR Million</b></span></div>
                <table style="border: 1px solid black;border-collapse: collapse;text-align:center;">
                    <tr>
                        <td class="table-border" >Apps II</td>
                        <td class="table-border">FY 23-24</td>
                        <td class="table-border">Budget</td>
                        <td class="table-border">Actual</td>
                        <td class="table-border">% achieved</td>
                    </tr>
                    <tr>
                        <td class="table-border">Metric 1</td>
                        <td class="table-border">Revenue</td>
                        <td class="table-border">791</td>
                        <td class="table-border">807*</td>
                        <td class="table-border">102%</td>
                    </tr>

                    <tr>
                        <td class="table-border">Metric 2</td>
                        <td class="table-border">EBIT</td>
                        <td class="table-border">(203)</td>
                        <td class="table-border">(270)</td>
                        <td class="table-border">-33%</td>
                    </tr>
                </table>
                <br /><br />
            </ol>

            <b>The Total PBI payout (A+B) applicable to you is <b>Rs.'.$total_payout_a_b.'/-</b><br /><br />
            This payout will be made along with July 2024 paycheck after adjusting the tax liability.<br /><br />
            Going Forward, your PBI will be processed basis following criterias:

            <ol>
                <li>Individual Performance Rating. (50% of the eligible PBI amount can be earned if the Individual Performance is met as per rating grid).</li><br />
                <li>Business Unit performance will be assessed basis 2 parameters - <b><u>Revenue and EBIT Targets.</b></u> (50% of the eligible PBI amount can be earned if the BU Performance is met).</li><br />
                <ol type="a">
                    <li>Minimum qualifying criteria will be 70% achievement for Revenue Year on Year.</li><br /><br />
					AND<br/>
                    <li>Minimum qualifying criteria for EBIT will be as under</li><br />

                    <ul>
                        <li>2024-2025 	&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; - 50% achievement as against budgetted target</li>
                        <li>2025-2026 & onwards  - 70% achievement as against budgetted target</li>
                    </ul>  

                    <br />
                    
                </ol>
                <ul>
                    <li>Both the above qualifying parameters (2a & 2b) are to be met as defined for payout. </li>
                </ul>
            </ol>

            Further, upon achievement of the required criterias under point no :2 above, the payout will be as follows for business unit performance:

            <ol>
                <table>
                    <tr>
                        <td width="50%" style="text-align:left;">Average of [(Revenue + EBIT)/2]</td>
                        <td width="30%" style="text-align:left;margin-left:10px;">: < 70%</td>
                        <td width="20%" style="text-align:left;">- No Payout   </td>
                    </tr>
                    <tr>
                        <td width="50%" style="text-align:left;">Average of [(Revenue + EBIT)/2]</td>
                        <td width="30%" style="text-align:left;">: between 70%-89%</td>
                        <td width="20%" style="text-align:left;">- 70% Payout</td>
                    </tr>

                    <tr>
                        <td width="50%" style="text-align:left;">Average of [(Revenue + EBIT)/2]</td>
                        <td width="30%" style="text-align:left;">: between 90%-100%</td>
                        <td width="20%" style="text-align:left;">- 90% Payout</td>
                    </tr>

                    <tr>
                        <td width="50%" style="text-align:left;">Average of [(Revenue + EBIT)/2]</td>
                        <td width="30%" style="text-align:left;">: >100%</td>
                        <td width="20%" style="text-align:left;">- 110% Payout</td>
                    </tr>
                </table>
            </ol>

            <span><b>Note:</b> The calculation of PBI payout will vary in case of a level change. (Applicable to level 4A & above).</span>
            We look forward to your continued contribution and wishing you all the best.<br /><br />
            For any clarifications on the payout, you may please raise a ticket on Sify HR Helpdesk. <br /><br />
			Incase of any clarity on the policy, please connect with your respective HR Business Partner. <br /><br /><br />

            <span> <b>Warm Regards</b> <br />

            <img src="@'.base64_encode(file_get_contents($image_sign)).'" /> <br />

            <b>Lalith Sharma</b> <br />
            <b>CHRO</b>

            </span>';  

        break;

        case "23":  //23. Cloud and Managed Services (Sr. Mgmt)
        
            $data['template1'] = '<br /><div>'.Date('d-F-Y').'<br /><br />
            '.$tempdata["app_tit"].'.'.$tempdata["app_name"].'<br />
            Emp. No. '.$tempdata["app_empno"].' <br /><br />
            Dear '.$tempdata["app_fname"].', <br />
            </div>';

            $data['template2'] = '<span><strong>  SUB : Performance Based Incentive Payout for the financial year '.date("Y",strtotime("-1 year")).'-'.Date('Y').'</strong></span>';

            $data['template3'] = '
            <span>The year which went by was challenging with the operating performance of the company being substantially below budget. We continue to make investments for growth across all our three businesses and we should see improved performance with each of our continued efforts individually and collectively. <br /><br />
            The Performance Based Incentive for the financial year '.date("Y",strtotime("-1 year")).'-'.Date('Y').' has been calculated based on your <strong>Individual Performance (50%)</strong> and your <strong>Business Unit Performance (50%)</strong>. <br /><br />

            The details are as follows:
            <style>
				.table-border {
				  border: 1px solid black;border-collapse: collapse;text-align:center;
				}
				.font-size-w{
					font-size:13px;
				}
				.font-text{
					font-size:14px;
				}
            </style>
            
           <ol type="A">
                <li>
                    Your individual performance rating has been evaluated as <b>'.$tempdata["app_rating"].'</b> for the assessment period and you are therefore entitled for performance-based incentive payout of <b>Rs.'.$app_payout_amt.'/-</b> which is <b>'.$tempdata["assessment_percentage_b"].'%</b> of your individual PBI entitlement.
                </li><br />
                <li>
                    Your (average) Business unit performance [(Revenue + EBIT)/2] has been assessed at <b>'.htmlspecialchars("D (<70%)").'</b> and you are therefore entitled for business unit performance incentive payout is <b>NIL</b>.
                </li>
            </ol>

                       
            <ol>
                <div class="font-size-w"><b>Business Performance Metrics (2023-2024)</b>    <span>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; <b>In INR Million</b></span></div>
                <table style="border: 1px solid black;border-collapse: collapse;text-align:center;">
                    <tr>
                        <td class="table-border" >CMS</td>
                        <td class="table-border">FY 23-24</td>
                        <td class="table-border">Budget</td>
                        <td class="table-border">Actual</td>
                        <td class="table-border">% achieved</td>
                    </tr>
                    <tr>
                        <td class="table-border">Metric 1</td>
                        <td class="table-border">Revenue</td>
                        <td class="table-border">3377</td>
                        <td class="table-border">2439</td>
                        <td class="table-border">72%</td>
                    </tr>

                    <tr>
                        <td class="table-border">Metric 2</td>
                        <td class="table-border">EBIT</td>
                        <td class="table-border">377</td>
                        <td class="table-border">(171)</td>
                        <td class="table-border">-145%</td>
                    </tr>
                </table>
                <br /><br />
            </ol>

            <b>The Total PBI payout (A+B) applicable to you is <b>Rs.'.$total_payout_a_b.'/-</b><br /><br />
            This payout will be made along with July 2024 paycheck after adjusting the tax liability.<br /><br />
            Going Forward, your PBI will be processed basis following criterias:

            <ol>
                <li>Individual Performance Rating. (50% of the eligible PBI amount can be earned if the Individual Performance is met as per rating grid).</li><br />
                <li>Business Unit performance will be assessed basis 2 parameters - <b><u>Revenue and EBIT Targets.</b></u> (50% of the eligible PBI amount can be earned if the BU Performance is met).</li><br />
                <ol type="a">
                    <li>Minimum qualifying criteria will be 70% achievement for Revenue Year on Year.</li><br /><br />
					AND<br/>
                    <li>Minimum qualifying criteria for EBIT will be as under</li><br />

                    <ul>
                        <li>2024-2025 	&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; - 50% achievement as against budgetted target</li>
                        <li>2025-2026 & onwards  - 70% achievement as against budgetted target</li>
                    </ul>  

                    <br />
                    
                </ol>
                <ul>
                    <li>Both the above qualifying parameters (2a & 2b) are to be met as defined for payout. </li>
                </ul>
            </ol>

            Further, upon achievement of the required criterias under point no :2 above, the payout will be as follows for business unit performance:

            <ol>
                <table>
                    <tr>
                        <td width="50%" style="text-align:left;">Average of [(Revenue + EBIT)/2]</td>
                        <td width="30%" style="text-align:left;margin-left:10px;">: < 70%</td>
                        <td width="20%" style="text-align:left;">- No Payout   </td>
                    </tr>
                    <tr>
                        <td width="50%" style="text-align:left;">Average of [(Revenue + EBIT)/2]</td>
                        <td width="30%" style="text-align:left;">: between 70%-89%</td>
                        <td width="20%" style="text-align:left;">- 70% Payout</td>
                    </tr>

                    <tr>
                        <td width="50%" style="text-align:left;">Average of [(Revenue + EBIT)/2]</td>
                        <td width="30%" style="text-align:left;">: between 90%-100%</td>
                        <td width="20%" style="text-align:left;">- 90% Payout</td>
                    </tr>

                    <tr>
                        <td width="50%" style="text-align:left;">Average of [(Revenue + EBIT)/2]</td>
                        <td width="30%" style="text-align:left;">: >100%</td>
                        <td width="20%" style="text-align:left;">- 110% Payout</td>
                    </tr>
                </table>
            </ol>

            <span><b>Note:</b> The calculation of PBI payout will vary in case of a level change. (Applicable to level 4A & above).</span>
            We look forward to your continued contribution and wishing you all the best.<br /><br />
            For any clarifications on the payout, you may please raise a ticket on Sify HR Helpdesk. <br /><br />
			Incase of any clarity on the policy, please connect with your respective HR Business Partner. <br /><br /><br />

            <span> <b>Warm Regards</b> <br />

            <img src="@'.base64_encode(file_get_contents($image_sign)).'" /> <br />

            <b>Lalith Sharma</b> <br />
            <b>CHRO</b>

            </span>';  

        break;

        case "24":  //24. TIS (Sr. Mgmt)
        
            $data['template1'] = '<br /><div>'.Date('d-F-Y').'<br /><br />
            '.$tempdata["app_tit"].'.'.$tempdata["app_name"].'<br />
            Emp. No. '.$tempdata["app_empno"].' <br /><br />
            Dear '.$tempdata["app_fname"].', <br />
            </div>';

            $data['template2'] = '<span><strong>  SUB : Performance Based Incentive Payout for the financial year '.date("Y",strtotime("-1 year")).'-'.Date('Y').'</strong></span>';

            $data['template3'] = '
            <span>The year which went by was challenging with the operating performance of the company being substantially below budget. We continue to make investments for growth across all our three businesses and we should see improved performance with each of our continued efforts individually and collectively. <br /><br />
            The Performance Based Incentive for the financial year '.date("Y",strtotime("-1 year")).'-'.Date('Y').' has been calculated based on your <strong>Individual Performance (50%)</strong> and your <strong>Business Unit Performance (50%)</strong>. <br /><br />

            The details are as follows:
            <style>
				.table-border {
				  border: 1px solid black;border-collapse: collapse;text-align:center;
				}
				.font-size-w{
					font-size:13px;
				}
				.font-text{
					font-size:14px;
				}
            </style>
            
           <ol type="A">
                <li>
                    Your individual performance rating has been evaluated as <b>'.$tempdata["app_rating"].'</b> for the assessment period and you are therefore entitled for performance-based incentive payout of <b>Rs.'.$app_payout_amt.'/-</b> which is <b>'.$tempdata["assessment_percentage_b"].'%</b> of your individual PBI entitlement.
                </li><br />
                <li>
                    Your (average) Business unit performance [(Revenue + EBIT)/2] has been assessed at <b>'.htmlspecialchars("D (<70%)").'</b> and you are therefore entitled for business unit performance incentive payout is <b>NIL</b>.
                </li>
            </ol>

                       
            <ol>
                <div class="font-size-w"><b>Business Performance Metrics (2023-2024)</b>    <span>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; <b>In INR Million</b></span></div>
                <table style="border: 1px solid black;border-collapse: collapse;text-align:center;">
                    <tr>
                        <td class="table-border" >TIS</td>
                        <td class="table-border">FY 23-24</td>
                        <td class="table-border">Budget</td>
                        <td class="table-border">Actual</td>
                        <td class="table-border">% achieved</td>
                    </tr>
                    <tr>
                        <td class="table-border">Metric 1</td>
                        <td class="table-border">Revenue</td>
                        <td class="table-border">5,176</td>
                        <td class="table-border">3,166</td>
                        <td class="table-border">61%</td>
                    </tr>

                    <tr>
                        <td class="table-border">Metric 2</td>
                        <td class="table-border">EBIT</td>
                        <td class="table-border">177</td>
                        <td class="table-border">55</td>
                        <td class="table-border">31%</td>
                    </tr>
                </table>
                <br /><br />
            </ol>

            <b>The Total PBI payout (A+B) applicable to you is <b>Rs.'.$total_payout_a_b.'/-</b><br /><br />
            This payout will be made along with July 2024 paycheck after adjusting the tax liability.<br /><br />
            Going Forward, your PBI will be processed basis following criterias:

            <ol>
                <li>Individual Performance Rating. (50% of the eligible PBI amount can be earned if the Individual Performance is met as per rating grid).</li><br />
                <li>Business Unit performance will be assessed basis 2 parameters - <b><u>Revenue and EBIT Targets.</b></u> (50% of the eligible PBI amount can be earned if the BU Performance is met).</li><br />
                <ol type="a">
                    <li>Minimum qualifying criteria will be 70% achievement for Revenue Year on Year.</li><br /><br />
					AND<br/>
                    <li>Minimum qualifying criteria for EBIT will be as under</li><br />

                    <ul>
                        <li>2024-2025 	&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; - 50% achievement as against budgetted target</li>
                        <li>2025-2026 & onwards  - 70% achievement as against budgetted target</li>
                    </ul>  

                    <br />
                    
                </ol>
                <ul>
                    <li>Both the above qualifying parameters (2a & 2b) are to be met as defined for payout. </li>
                </ul>
            </ol>

            Further, upon achievement of the required criterias under point no :2 above, the payout will be as follows for business unit performance:

            <ol>
                <table>
                    <tr>
                        <td width="50%" style="text-align:left;">Average of [(Revenue + EBIT)/2]</td>
                        <td width="30%" style="text-align:left;margin-left:10px;">: < 70%</td>
                        <td width="20%" style="text-align:left;">- No Payout   </td>
                    </tr>
                    <tr>
                        <td width="50%" style="text-align:left;">Average of [(Revenue + EBIT)/2]</td>
                        <td width="30%" style="text-align:left;">: between 70%-89%</td>
                        <td width="20%" style="text-align:left;">- 70% Payout</td>
                    </tr>

                    <tr>
                        <td width="50%" style="text-align:left;">Average of [(Revenue + EBIT)/2]</td>
                        <td width="30%" style="text-align:left;">: between 90%-100%</td>
                        <td width="20%" style="text-align:left;">- 90% Payout</td>
                    </tr>

                    <tr>
                        <td width="50%" style="text-align:left;">Average of [(Revenue + EBIT)/2]</td>
                        <td width="30%" style="text-align:left;">: >100%</td>
                        <td width="20%" style="text-align:left;">- 110% Payout</td>
                    </tr>
                </table>
            </ol>

            <span><b>Note:</b> The calculation of PBI payout will vary in case of a level change. (Applicable to level 4A & above).</span>
            We look forward to your continued contribution and wishing you all the best.<br /><br />
            For any clarifications on the payout, you may please raise a ticket on Sify HR Helpdesk. <br /><br />
			Incase of any clarity on the policy, please connect with your respective HR Business Partner. <br /><br /><br />

            <span> <b>Warm Regards</b> <br />

            <img src="@'.base64_encode(file_get_contents($image_sign)).'" /> <br />

            <b>Lalith Sharma</b> <br />
            <b>CHRO</b>

            </span>';  

        break;

        case "25":  //25. Apps I (Sr. Mgmt)
        
            $data['template1'] = '<br /><div>'.Date('d-F-Y').'<br /><br />
            '.$tempdata["app_tit"].'.'.$tempdata["app_name"].'<br />
            Emp. No. '.$tempdata["app_empno"].' <br /><br />
            Dear '.$tempdata["app_fname"].', <br />
            </div>';

            $data['template2'] = '<span><strong>  SUB : Performance Based Incentive Payout for the financial year '.date("Y",strtotime("-1 year")).'-'.Date('Y').'</strong></span>';

            $data['template3'] = '
            <span>The year which went by was challenging with the operating performance of the company being substantially below budget. We continue to make investments for growth across all our three businesses and we should see improved performance with each of our continued efforts individually and collectively. <br /><br />
            The Performance Based Incentive for the financial year '.date("Y",strtotime("-1 year")).'-'.Date('Y').' has been calculated based on your <strong>Individual Performance (50%)</strong> and your <strong>Business Unit Performance (50%)</strong>. <br /><br />

            The details are as follows:
            <style>
				.table-border {
				  border: 1px solid black;border-collapse: collapse;text-align:center;
				}
				.font-size-w{
					font-size:13px;
				}
				.font-text{
					font-size:14px;
				}
            </style>
            
           <ol type="A">
                <li>
                    Your individual performance rating has been evaluated as <b>'.$tempdata["app_rating"].'</b> for the assessment period and you are therefore entitled for performance-based incentive payout of <b>Rs.'.$app_payout_amt.'/-</b> which is <b>'.$tempdata["assessment_percentage_b"].'%</b> of your individual PBI entitlement.
                </li><br />
                <li>
                    Your (average) Business unit performance [(Revenue + EBIT)/2] has been assessed at <b>'.htmlspecialchars("D (<70%)").'</b> and you are therefore entitled for business unit performance incentive payout is <b>NIL</b>.
                </li>
            </ol>

                       
            <ol>
                <div class="font-size-w"><b>Business Performance Metrics (2023-2024)</b>    <span>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; <b>In INR Million</b></span></div>
                <table style="border: 1px solid black;border-collapse: collapse;text-align:center;">
                    <tr>
                        <td class="table-border" >Apps I</td>
                        <td class="table-border">FY 23-24</td>
                        <td class="table-border">Budget</td>
                        <td class="table-border">Actual</td>
                        <td class="table-border">% achieved</td>
                    </tr>
                    <tr>
                        <td class="table-border">Metric 1</td>
                        <td class="table-border">Revenue</td>
                        <td class="table-border">1,424</td>
                        <td class="table-border">628</td>
                        <td class="table-border">44%</td>
                    </tr>

                    <tr>
                        <td class="table-border">Metric 2</td>
                        <td class="table-border">EBIT</td>
                        <td class="table-border">89</td>
                        <td class="table-border">(469)</td>
                        <td class="table-border">-630%</td>
                    </tr>
                </table>
                <br /><br />
            </ol>

            <b>The Total PBI payout (A+B) applicable to you is <b>Rs.'.$total_payout_a_b.'/-</b><br /><br />
            This payout will be made along with July 2024 paycheck after adjusting the tax liability.<br /><br />
            Going Forward, your PBI will be processed basis following criterias:

            <ol>
                <li>Individual Performance Rating. (50% of the eligible PBI amount can be earned if the Individual Performance is met as per rating grid).</li><br />
                <li>Business Unit performance will be assessed basis 2 parameters - <b><u>Revenue and EBIT Targets.</b></u> (50% of the eligible PBI amount can be earned if the BU Performance is met).</li><br />
                <ol type="a">
                    <li>Minimum qualifying criteria will be 70% achievement for Revenue Year on Year.</li><br /><br />
					AND<br/>
                    <li>Minimum qualifying criteria for EBIT will be as under</li><br />

                    <ul>
                        <li>2024-2025 	&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; - 50% achievement as against budgetted target</li>
                        <li>2025-2026 & onwards  - 70% achievement as against budgetted target</li>
                    </ul>  

                    <br />
                    
                </ol>
                <ul>
                    <li>Both the above qualifying parameters (2a & 2b) are to be met as defined for payout. </li>
                </ul>
            </ol>

            Further, upon achievement of the required criterias under point no :2 above, the payout will be as follows for business unit performance:

            <ol>
                <table>
                    <tr>
                        <td width="50%" style="text-align:left;">Average of [(Revenue + EBIT)/2]</td>
                        <td width="30%" style="text-align:left;margin-left:10px;">: < 70%</td>
                        <td width="20%" style="text-align:left;">- No Payout   </td>
                    </tr>
                    <tr>
                        <td width="50%" style="text-align:left;">Average of [(Revenue + EBIT)/2]</td>
                        <td width="30%" style="text-align:left;">: between 70%-89%</td>
                        <td width="20%" style="text-align:left;">- 70% Payout</td>
                    </tr>

                    <tr>
                        <td width="50%" style="text-align:left;">Average of [(Revenue + EBIT)/2]</td>
                        <td width="30%" style="text-align:left;">: between 90%-100%</td>
                        <td width="20%" style="text-align:left;">- 90% Payout</td>
                    </tr>

                    <tr>
                        <td width="50%" style="text-align:left;">Average of [(Revenue + EBIT)/2]</td>
                        <td width="30%" style="text-align:left;">: >100%</td>
                        <td width="20%" style="text-align:left;">- 110% Payout</td>
                    </tr>
                </table>
            </ol>

            <span><b>Note:</b> The calculation of PBI payout will vary in case of a level change. (Applicable to level 4A & above).</span>
            We look forward to your continued contribution and wishing you all the best.<br /><br />
            For any clarifications on the payout, you may please raise a ticket on Sify HR Helpdesk. <br /><br />
			Incase of any clarity on the policy, please connect with your respective HR Business Partner. <br /><br /><br />

            <span> <b>Warm Regards</b> <br />

            <img src="@'.base64_encode(file_get_contents($image_sign)).'" /> <br />

            <b>Lalith Sharma</b> <br />
            <b>CHRO</b>

            </span>';  

        break;
         
    }

    return $data;


}


//send_mail();

function send_mail($tempdata){

    $to= $tempdata['app_emailid'];
    //$to = 'ayyanarappan.rayan@sifycorp.com';
    $from = stripslashes('Sify HR')."<".stripslashes('sifyhr@sifycorp.com').">";
    $type = 'application/pdf';

    
    //$name = 'appraisal-letter('.$tempdata['app_empno'].').pdf';

    if(in_array($tempdata['app_template_no'],array(10,11,12,13,14,15,16,17,18,19,20,21,22,23,24,25))){
        $name = 'PBI_2023_2024_'.$tempdata['app_empno'].'.pdf';
        $subject="PBI Payout FY ".date('Y',strtotime('-1 year'))."-".Date('Y');
        $appraisal_msg = "Dear ".$tempdata['app_fname'].",\n\n". 
        "Please find attached your Performance Based Incentive (PBI) payout letter for FY ".date('Y',strtotime('-1 year'))."-".Date('Y').".\n\n".
        "In case of any clarifications, you may log a ticket on HR Helpdesk under the service / category. Performance Management (PMS) -> Letter related queries -> PBI  ".date('Y',strtotime('-1 year'))."-".Date('Y')." related queries\n\n".
        "Warm Regards,\n" .
        "Sify HR";
    }else{
        //"Kindly note that arrears (if any) for July 2024 will be paid along with July pay check.\n\n".
        $name = 'Performance_Review_2023_2024_'.$tempdata['app_empno'].'.pdf';
        $subject="Performance Review-".date('Y',strtotime('-1 year'))."-".Date('Y');
        $appraisal_msg = "Dear ".$tempdata['app_fname'].",\n\n". 
        "Please find attached a Compensation/Performance Related Letter for the Annual Assessment Period ".date('Y',strtotime('-1 year'))."-".Date('Y').".\n\n".
        
        "In case of any clarifications, you may log a ticket on HR Helpdesk under the service / category. Performance Management (PMS) -> Letter related queries -> Performance Review ".date('Y',strtotime('-1 year'))."-".Date('Y')."\n\n".
        "Warm Regards,\n" .
        "Sify HR";
    }
    //$name = $tempdata['app_template_no'].'.appraisal-letter('.$tempdata['app_empno'].').pdf';
    $pdfdoc =  dirname(__DIR__).'/sify_appraisal/uploadpdf/'.$name;
    //echo $pdfdoc; exit;
    $mime_boundary="==Multipart_Boundary_x".md5(mt_rand())."x";
      
     // now we'll build the message headers
     $headers = "From: $from\r\n" .
    //"Cc:  mohanraj.rs@sifycorp.com,anand.kamaraj@sifycorp.com,prabu.narayanasamy@sifycorp.com\r\n" .
   // "Cc: ayyanarappan.rayan@sifycorp.com,prabu.narayanasamy@sifycorp.com\r\n" .
    // "Bcc: anand.kamaraj@sifycorp.com,prabu.narayanasamy@sifycorp.com,ayyanarappan.rayan@sifycorp.com\r\n" .
    // balamurugan.swamy@sifycorp.com
    "Bcc: pms.letters@sifycorp.com\r\n" .
    //"Bcc: ayyanarappan.rayan@sifycorp.com\r\n" .
     "MIME-Version: 1.0\r\n" .
     "Content-Type: multipart/mixed;\r\n" .
    " boundary=\"{$mime_boundary}\"";

       $message = $appraisal_msg;
      /*$message="Dear ".$tempdata['app_fname'].",\n\n". 
      "Please find attached a Compensation/Performance Related Letter for the Annual Assessment Period ".date('Y',strtotime('-1 year'))."-".Date('Y')."\n\n".
      "In case of any clarifications, you may log a ticket on HR Helpdesk under the service / category.\n\n".
      "\"Performance Management (PMS) -> Letter related queries -> Performance Review ".date('Y',strtotime('-1 year'))."-".Date('Y')."\"\n\n".
      "Warm Regards,\n" .
      "Sify HR";

      $message="Dear ".$tempdata['app_fname'].",\n\n". 
      "Please find attached your Performance Based Incentive (PBI) payout letter for FY ".date('Y',strtotime('-1 year'))."-".Date('Y').".\n\n".
      "In case of any clarifications, you may log a ticket on HR Helpdesk under the service / category.\n\n".
      "\"Performance Management (PMS) -> Letter related queries -> PBI  ".date('Y',strtotime('-1 year'))."-".Date('Y')." related queries\"\n\n".
      "Warm Regards,\n" .
      "Sify HR";*/
      
      $message .= "This is a multi-part message in MIME format.\n\n" .
      "--{$mime_boundary}\n" .
      "Content-Type: text/plain; charset=\"iso-8859-1\"\n" .
      "Content-Transfer-Encoding: 7bit\n\n" .
       $message . "\n\n";
  
  
          $file = fopen($pdfdoc,'rb');
          $data = fread($file,filesize($pdfdoc));
          fclose($file);
          $data = chunk_split(base64_encode($data));
       
       $message .= "--{$mime_boundary}\n" .
          "Content-Type: {$type};\n" .
          " name=\"{$name}\"\n" .
          "Content-Disposition: attachment;\n" .
          " filename=\"{$name}\"\n" .
          "Content-Transfer-Encoding: base64\n\n" .
       $data . "\n\n";
  
    $message.="--{$mime_boundary}--\n";
    // now we just send the message
    if (@mail($to, $subject, $message, $headers)){
        mysql_query("update emp_sifyappraisal set app_status = 0 where app_id = ".$tempdata['app_id']." ");
    }    
}


function USDformat($value) {
    if ($value<0) {
        return "-".USDformat(-$value);
    }else{
        return  number_format($value);
    }
}

function removejunckchractor($string){

    $pattern = '/^[a-zA-Z0-9&-_ (),\[\]\{\}\|+\.:#\$]+$/';
    if (preg_match($pattern, $string)) {
        return false;
    } else {
        return true;
    }

}



?>