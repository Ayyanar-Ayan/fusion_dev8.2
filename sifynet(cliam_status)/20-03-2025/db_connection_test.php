<?php
@extract($_REQUEST);
@extract($_GET);
@extract($_POST);
@extract($_SESSION);
$connection = mysql_connect("1.6.60.199", "app_admin","5b!Appy5q1");
//$connection = mysql_connect("1.6.60.199", "app_admin","5b!Appy5q1");
//$connection = mysql_connect("202.144.77.186", "sifynet","sifynet");

//$connection = mysql_connect("202.144.77.186", "satyam","satyam");

if (!$connection) {
    
    die('Could not connect hostname 1.6.60.199 : '  . mysql_error());
}
//$connection = @mysql_connect("124.7.152.86", "satyam","satyam");
//$mysql_db	= mysql_select_db("satmis",$connection)  ;
$mysql_db	= mysql_select_db("satmis",$connection)  ;
if (!$mysql_db) {
     echo mysql_errno($connection) . ": " . mysql_error($connection). "\n";
    die('Cannot  use  satmis: '  );
}

// $qry = "SELECT value FROM si_settings WHERE name = 'leave_allowed_year_2025'";
// $res = mysql_query( $qry );
// $arr = mysql_fetch_array( $res );
// $calendar_year = $arr['value'];

// $holidays = array();
// $holidays_desc = array();
// $qry = "SELECT holidayid, calid, holidaydate, holidaydesc FROM si_leavecalendar WHERE year = '$calendar_year' AND type = 'N' ORDER BY holidaydate";
// $res = mysql_query( $qry );
// if( mysql_num_rows( $res ) ){
//     while( $arr = mysql_fetch_array( $res ) ){
//         $holidays[$arr['calid']][$arr['holidaydate']] = $arr['holidaydesc'];
//         $holidays_desc[$arr['holidaydate']][] = $arr['holidaydesc'];
//     }
// }
// ksort( $holidays );
// //$holidays_desc = array_unique( $holidays_desc );
// $new_holidays_desc = array();
// foreach( $holidays_desc as $date => $name ){
//     $name = array_unique( $name );
//     $new_holidays_desc[$date] = $name;
// }
// $holidays_desc = $new_holidays_desc;

// echo '<pre>';
// print_r( $holidays_desc );
// echo '</pre>';

?>