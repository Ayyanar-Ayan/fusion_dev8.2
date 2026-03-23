<?php
include_once('db_connection.php');
 

function getPlanList($pcode='',$connection){
		$fullQuery          =   "select * from o365_lic_master order by plan_code desc";
		if($pcode){
			$fullQuery      =   "select * from o365_lic_master order by plan_code asc where plan_code = ".$pcode;
		}

		$result   =   mysql_query($fullQuery, $connection);

		if($result){
			while ($row = mysql_fetch_array($result)) {
				$returnrows[] =   $row;
			}
		}
		return $returnrows;
}

function selectData($query, $where, $order,$connection) {
            $returnrows = array();
            $where      = ($where == NULL) ? NULL : $where;
            $order      = ($order == NULL) ? NULL : $order;
            $sql        = $query . $where . $order;
            $result     = mysql_query($sql, $connection) or die(mysql_error()); 
            if($result){
                while ($row = mysql_fetch_array($result, MYSQL_ASSOC)) {
                    $returnrows[] = $row;    
                }
                return $returnrows;
            }    
        }

function UserPasswordMailTrigger($EMAIL_ADDRESS, $FIRST_NAME,$PASSWORD, $SBU, $EFFECTIVE_START_DATE, $LOCATION, $EMPLOYEE_NUMBER,   $PHONE_NUMBER, $SI_MANG_ASSO_RELATION_APPRASIERNAME) {
	$subject = "New Contract Details - $EMPLOYEE_NUMBER - $FIRST_NAME - $LOCATION";
		$to = 'sifyhr.tm@sifycorp.com';
		//$to = 'anupriya.arun@sifycorp.com';
		 
		$cc = '';
		
		$msg = "
			<html>
				<body>
					<table rules='all' style='border-color: #666;' cellpadding='10' border='1' width='70%'>			
						<tr style=''>
							<td colspan='2'> Dear Team <br><br> <strong>This is to notify that $FIRST_NAME has joined today. Refer Contract details below</strong></td>
						</tr>
						<tr style='background: #E3EFC2;'>
							<td> <strong>Employee Number </strong>  </td>
							<td>". $EMPLOYEE_NUMBER." </td>
						</tr>
						<tr>
							<td >Name</td>
							<td>".$FIRST_NAME."</td>
						</tr>

						<tr style='background: #E3EFC2;'>
							<td >Associate Email ID</td>
							<td>".$EMAIL_ADDRESS."</td>
						</tr>
						<tr>
							<td >Password</td>
							<td>".$PASSWORD."</td>
						</tr>
						<tr>
							<td >SBU</td>
							<td>".$SBU."</td>
						</tr>
						 
						 
						<tr style='background: #E3EFC2;'>
							<td >Contact Number</td>
							<td>".$PHONE_NUMBER."</td> 
						</tr>
						<tr style='background: #E3EFC2;'>
							<td >Location</td>
							<td>".$LOCATION."</td>
						</tr>
						<tr>
							<td >Appraiser Email</td>
							<td>".$SI_MANG_ASSO_RELATION_APPRASIERNAME."</td>
						</tr>
						<tr style='background: #E3EFC2;' >
							<td > Date of Joining </td>
							<td>".$EFFECTIVE_START_DATE."</td>
						</tr>
					</table>				
				</body>
			</html>
		";

		$headers  = 'MIME-Version: 1.0' . "\r\n";
		$headers .= 'Content-type: text/html; charset=iso-8859-1' . "\r\n";
		$headers .= 'From: Sifynet  <noreply@sifycorp.com>' . "\r\n";
		if( $cc )
			$headers .= 'CC: '. $cc . "\r\n";

	   $headers .= 'BCC: anupriya.arun@sifycorp.com' . "\r\n";
	//$headers .= 'BCC: parthiban.nagarajan@sifycorp.com' . "\r\n";
		
		echo $to.'<br>';
		echo $subject.'<br>';
		echo $msg.'<br>';
		echo $headers.'<br>';
		$mail =  mail( $to, $subject, $msg, $headers,'-f alert@sify.net' );
	echo $mail?"<h1>Email Sent Successfully!</h1>":"<h1>Email sending failed.</h1>"; 	
}
?>


<?php 
$assid="C18790";

$sql_check = "select * from si_conusers  where conuserid='".$assid."'";
	$res_check = mysql_query($sql_check, $connection);
	$row = mysql_fetch_array($res_check);
print_r($row);
echo $assemail = $row['emailid'];
echo $assname = $row['name'];
echo $password=$row['password'];
$asssbuid =  $row['sbuid'];

$asslocid =  $row['locid'];
$assrepto =  $row['reportingto'];

$sql_sbu_name = "select  sbuname from si_sbumaster where  sbuid=$asssbuid";
	$res_sbu_name = mysql_query($sql_sbu_name, $connection);
	$sbu_row=mysql_fetch_array($res_sbu_name);
	$SBU=$sbu_row[0];
	echo $SBU;
	$sql_loc_name = "select  locname from si_locationmaster  where locid=$asslocid";
	$res_loc_name = mysql_query($sql_loc_name, $connection);
	$loc_row=mysql_fetch_array($res_loc_name);
	$LOCATION=$loc_row[0];
echo $LOCATION;
	$sql_repto_name = "select  loginname username from si_users where userid= $assrepto";
	$res_repto_name = mysql_query($sql_repto_name, $connection);
	$repto_row=mysql_fetch_array($res_repto_name);
	$APPRASIERNAME=$repto_row[0];
	echo $APPRASIERNAME;

$dateofjoin = $row['doj'];
echo $dateofjoin;
$assmobile = $row['mobile'];
echo $assmobile;

 

UserPasswordMailTrigger($row['emailid'],$assname,$password, $SBU, $dateofjoin, $LOCATION, $assid,   $assmobile, $APPRASIERNAME );
	