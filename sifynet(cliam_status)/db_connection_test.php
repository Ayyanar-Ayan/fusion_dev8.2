<?php
@extract($_REQUEST);
@extract($_GET);
@extract($_POST);
@extract($_SESSION);
$connection = mysql_connect("1.6.60.199", "app_admin","5b!Appy5q1");
//$connection = mysql_connect("1.6.60.199", "app_admin","5b!Appy5q1");
//$connection = mysql_connect("202.144.77.186", "sifynet","sifynet");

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
?>