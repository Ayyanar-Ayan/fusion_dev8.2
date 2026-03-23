<?php

include_once('db_connection.php');
require "O365_passwordreset.php";
include("header_dashboard.php");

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

		$headers .= 'BCC: anupriya.arun@sifycorp.com,ayyanarappan.rayan@sifycorp.com,prabu.narayanasamy@sifycorp.com' . "\r\n";
		// echo $to.'<br>';
		// echo $subject.'<br>';
		// echo $msg.'<br>';
		// echo $headers.'<br>';
		if(mail( $to, $subject, $msg, $headers ,'-f alert@sify.net' )){
            return true;
        }else{
            return false;
        }
	
}

function password_generate( ) 
{
  $lcAlphabets = 'abcefghijklmnopqrstuvwxyz';
  $ucAlphabets = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ';
  $alphabets = 'ABCDEFGHIJKLMNOPQRSTUVWXYZabcefghijklmnopqrstuvwxyz';
  $spdata = '!@#$%*()-_+=;:.{}/[]?';
  $numbers= '0123456789'; 
  $str1 = substr(str_shuffle($alphabets), 0, 3);
  $str2 =  substr(str_shuffle($ucAlphabets), 0, 3);  
  $str3 =  substr(str_shuffle($spdata), 0, 3);
  $str4 =  substr(str_shuffle($numbers), 0, 3);
  return $str1.$str2.$str3.$str4 ;
}
function password_generate_new( ) 
{
   $arr = array(
	"Lap@11#%$#@!",
    "Del@22!#$%#)",
    "Len@33#%$(#@",
    "Out@44$#@#%)",
    "Typ$55@#$!)%",
    "Laptops@2022"
  );
  $index = rand(0,5);  
  return $arr[$index] ;
}
 
$getplanlist  =	getPlanList('',$connection);
$accountval      = accountDetails();

//echo '<pre>';
//print_r($accountval); 
///die;

$assid = "";
	$sql_newid = "select ifnull(max(mid(conuserid,2)+0),0) as maxid from si_conusers ";
	$res_newid = mysql_query($sql_newid, $connection);
	$row_newid = mysql_fetch_array($res_newid);
	$maxid = $row_newid[0] + 1;
	$assid = "C$maxid";
	
if($resultcount[$key]['name'] == $allres[0]['activity'] && $resultcount[$key]['flag']!=0) {}
        if(isset($accountval) && !empty($accountval)){    
            $cyammer         = explode('-', $accountval[1]);
            $centerprise     = explode('-', $accountval[2]);
            $cstandard       = explode('-', $accountval[3]);    
            $resultcount = array();
            if($cyammer[0]!=$cyammer[1]){$flag = 1; }else{$flag = 0;}
                $resultcount[] = array('name'=>'DESKLESSPACK', 'flag'=> $flag, 'totalcount'=>$cyammer[0], 'available'=>$cyammer[1]);
            if($cstandard[0]!=$cstandard[1]){$flag = 1; }else{$flag = 0;}
                $resultcount[] = array('name'=>'STANDARDPACK', 'flag'=> $flag, 'totalcount'=>$cstandard[0], 'available'=>$cstandard[1]);      
            if($centerprise[0]!=$centerprise[1]){$flag = 1; }else{$flag = 0;}
                $resultcount[] = array('name'=>'ENTERPRISEPACK', 'flag'=> $flag, 'totalcount'=>$centerprise[0], 'available'=>$centerprise[1]);  
        }   


if(isset($getplanlist) && !empty($getplanlist)){
	foreach($getplanlist as $list)  {
		if($list['PLAN_CODE']){
				$alloquery       =   "SELECT count(T1.allocated_id) total, T1.activity, T1.employee_email, T2.ms_partcode FROM o365_allocated_details T1 INNER JOIN o365_lic_master T2 ON T1.plan_code = T2.plan_code where T1.plan_code =".$list['PLAN_CODE'];
				$alloresdata[]   =   selectData($alloquery, $where = NULL, $order = NULL,$connection);
			} 
			if ($getplan['PLAN_CODE']) {
				$query      = "SELECT sum(T1.lic_count) total, T2.plan_name, T2.ms_partcode, T1.plan_code FROM o365_purchase_history T1 INNER JOIN o365_lic_master T2 ON T1.plan_code = T2.plan_code where T1.plan_code =" . $getplan['PLAN_CODE'];
				$resdata[]  = selectData($query, $where = NULL, $order = NULL,$connection);
			}
	}
} 




?>

<head>
    <title>HR - Contract Creation</title>

    <link href="https://apps.sify.net/self-service/compensation/rws/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/1.10.2/jquery.min.js"></script>
    <script type="text/javascript" src="https://apps.sify.net/self-service/compensation/rws/dist/js/bootstrap.min.js">
    </script>
    <link rel="stylesheet" href="https://code.jquery.com/ui/1.12.1/themes/base/jquery-ui.css">

</head>
<style>
table {
    width: 100%;
}

#example_filter {
    float: right;
}

#example_paginate {
    float: right;
}

label {
    display: inline-flex;
    margin-bottom: .5rem;
    margin-top: .5rem;

}

th {
    color: #14bf14;
}
</style>

<script>
function checksbu() {
    $.post("ajax.php", {
        sbuid: $("#asssbuid").val()
    }, function(data) {
        //console.log(data);
        $('#assccid').html('');
        data.forEach(function(currentValue, index) {
            var $option = $option = $('<option></option>').html(currentValue.ccname).attr('value',
                currentValue.ccid);
            $('#assccid').append($option);
        });
        //var $option = $('<option></option>').html(data.ccname).attr('value', data.ccid);
        //$('#assccid').find('option').remove().end();
        //$('#assccid').append($option); // Adds the new option as last option
    }, "json");
}


function DoVerify() {
    if ($('input[name=offmail]:checked').val() == undefined) {
        alert("Select Office 365 Mail Access");
        $("#offmail").focus();
        return false;
    } else if ($('input[name=offmail]:checked').val() == 'Y') {
        if ($('input[name=pcode]:checked').val() != undefined) {
            pcode = $('input[name=pcode]:checked').val();
        } else {
            alert('Please select the O365 License Plan');
            return false;
        }
    } else if ($('input[name=assgend]:checked').val() == undefined || $("#assname").val() == '' || $("#asscontract")
        .val() == '' || $("#asslocid").val() == '' || $("#assoffemail").val() == '' || $("#asscompany").val() == '' ||
        $("#asssbuid").val() == '' || $("#assccid").val() == '' || $("#assdesg").val() == '' || $("#assrepto").val() ==
        '' || $("#assdob").val() == '' || $("#assdoj").val() == '') {
        alert("Associate Details Missing");
        vendorid.focus();
        return false;
    } else if (!(isEmail($("#assoffemail").val()))) {
        alert("Please enter a valid E-Mail Id");
        $("#assoffemail").focus();
        return false;
    } else {
        return true;
    }
}

function isEmail(SEmail) {
    SEmail = SEmail + '@sifycorp.com';

    var emailPattern = /^[\-.a-zA-Z0-9]+([\-.a-zA-Z0-9]+)*\@[\-.a-zA-Z0-9]+\.[\-.a-zA-Z0-9]+(\.[\-.a-zA-Z0-9]+)*$/;

    if (SEmail != null) {
        return emailPattern.test(SEmail);
    } else {
        return SEmail;
    }
}
</script>

<?php
include_once('topbar.php'); 
include_once('sidebar.php'); 
echo 'Page not Available'; exit;
?>
<main id="main" class="main">

    <div class="pagetitle">
        <h1>Contract Creation</h1>
        <nav>
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="#">Contract</a></li>
                <li class="breadcrumb-item">Contract Creation </li>
            </ol>
        </nav>
    </div><!-- End Page Title -->

    <section class="section">

        <form name="frmconassociate" onsubmit="DoVerify()" action="" method="post">
            <div class="container">
                <div class="row">
                    <table id="example" class="table table-striped table-bordered" style="width:100%">
                        <tbody>

                            <tr bgcolor="#efefef">
                                <td>
                                    Employee Id
                                </td>
                                <td>
                                    &nbsp;<input type="text" name="vendorid" id="vendorid" class="textbx" size="20"
                                        maxlength="100" value="<?php echo $assid; ?>" readonly>
                                </td>
                                <td>
                                    Gender
                                </td>
                                <td>
                                    <input type="radio" name="assgend" value="M">Male
                                    <input type="radio" name="assgend" value="F">Female
                                </td>
                            </tr>

                            <?php	
				$sql_role = "select roleid, rolename from si_rolemaster where status='0' and rolename='Contract Associate'";
				$res_role = mysql_query($sql_role, $connection);
				if(!$res_role)
				{
					@mysql_close();
					header("Location: center.php?message=dberror");
					exit;
				}	
				?>
                            <tr bgcolor="#efefef">
                                <td class=tablebody1>
                                    Name
                                </td>
                                <td class=tablebody1>
                                    &nbsp;<input type="text" name="assname" id="assname" class="textbx" size="20"
                                        maxlength="100" value="">
                                </td>
                                <td class=tablebody1>
                                    Role
                                </td>
                                <td class=tablebody1>
                                    &nbsp;<select name="assrole" id="assrole">
                                        <? 
				while ($row=mysql_fetch_array($res_role)) 
				{ 
				?>
                                        <option value="<?php echo $row[0]; ?>"> <?php echo strtoupper($row[1]); ?>
                                        </option>
                                        <?
				}
				@mysql_free_result($res_role); 
				?>
                                    </select>
                                </td>
                            </tr>


                            <?
	$sql_contract = "select cid, contractname from si_contractmaster where status='0' order by contractname";
	$res_contract = mysql_query($sql_contract, $connection);
	if(!$res_contract)
	{
		@mysql_close();
		header("Location: center.php?message=dberror");
		exit;
	}	
	?>
                            <tr bgcolor="#efefef">
                                <td class=tablebody1 nowrap>
                                    Date of Birth
                                </td>
                                <td class=tablebody1 nowrap>
                                    <input type="datetime-local" name="assdob" id="assdob" value="">
                                </td>
                                <td class=tablebody1>
                                    Contracter
                                </td>
                                <td class=tablebody1>
                                    &nbsp;<select name="asscontract" id="asscontract">
                                        <option value="">Select</option>
                                        <? 
	while ($row=mysql_fetch_array($res_contract)) 
	{ 
	?>
                                        <option value="<?= $row[0] ?>" <? if($asscontract==$row[0]) echo 'selected' ; ?>
                                            > <?= strtoupper($row[1]) ?> </option>
                                        <?
	}
	@mysql_free_result($res_contract); 
	?>
                                    </select>
                                </td>
                            </tr>
                            <?
	$sql_loc = "select locid, locname from si_locationmaster order by locname";
	$res_loc = mysql_query($sql_loc, $connection);
	if(!$res_loc)
	{
		@mysql_close();
		header("Location: center.php?message=dberror");
		exit;
	}
	?>
                            <tr bgcolor="#efefef">
                                <td class=tablebody1>
                                    Date of Join
                                </td>
                                <td class=tablebody1>
                                    <input type="datetime-local" name="assdoj" id="assdoj" value="">
                                </td>
                                <td class=tablebody1>
                                    Location
                                </td>
                                <td class=tablebody1>
                                    &nbsp;<select name="asslocid" id="asslocid" class=textbx>
                                        <option value="">Select</option>
                                        <? 
	while ($row=mysql_fetch_array($res_loc)) 
	{ 
?>
                                        <option value="<?= $row[0] ?>" <? if($asslocid==$row[0]) echo 'selected' ; ?>>
                                            <?= strtoupper($row[1]) ?> </option>
                                        <? 	
	}
	@mysql_free_result($res_loc); 
?>
                                    </select>
                                </td>
                            </tr>
                            <tr bgcolor="#efefef">
                                <td class=tablebody1 valign="top">
                                    Email Id
                                </td>
                                <td class=tablebody1 colspan=3 valign="top">
                                    &nbsp;<input type="text" name="assoffemail" id="assoffemail" class="textbx"
                                        size="20" maxlength="50" value="<?=$assoffemail?>">&nbsp;@
                                    <select name="assdomain" id="assdomain" class=textbx>
                                        <option value="sifycorp.com" <? if($assdomain=='sifycorp.com' ) echo "selected"
                                            ;?>>
                                            sifycorp.com
                                        </option>
                                        <option value="safescrypt.com" <? if($assdomain=='safescrypt.com' )
                                            echo "selected" ;?>>
                                            safescrypt.com
                                        </option>
                                    </select>
                                    <ul type="disc">
                                        <li>Preferred mail id to be created</li>
                                        <li>Maximum 50 characters</li>
                                        <li>Use Dot<b>[ . ]</b> between first name and last name</li>
                                    </ul>


                                </td>
                            </tr>

                            <?
		$sql_comp = "select companyid, companyname from si_companymaster where status=0 order by companyname desc";
		$res_comp = mysql_query($sql_comp);
	
?>
                            <tr bgcolor="#efefef">
                                <td class=tablebody1>
                                    Company
                                </td>
                                <td class=tablebody1 colspan=3>
                                    &nbsp;<select name="asscompany" id="asscompany" class=textbx>
                                        <option value="">Select</option>
                                        <? 
	while ($row=mysql_fetch_array($res_comp)) 
	{ 
?>
                                        <option value="<?= $row[1] ?>" <? if($asscompany==$row[1]) echo 'selected' ; ?>>
                                            <?= strtoupper($row[1]) ?>
                                        </option>
                                        <? 	
	}
	@mysql_free_result($res_comp); 
?>
                                </td>
                            </tr>
                            <?
	$sql_sbu = "select sbuid, sbuname from si_sbumaster where  status = 0 order by sbuname";
	$res_sbu = mysql_query($sql_sbu, $connection);
?>
                            <tr bgcolor="#efefef">
                                <td class=tablebody1>
                                    SBU
                                </td>
                                <td class=tablebody1 colspan=3>
                                    &nbsp;<select name="asssbuid" id="asssbuid" onChange="checksbu();">
                                        <option value="">Select</option>
                                        <? 
	while ($row=mysql_fetch_array($res_sbu)) 
	{ 
?>
                                        <option value="<?= $row[0] ?>" <? if($asssbuid==$row[0]) echo 'selected' ; ?>>
                                            <?= strtoupper($row[1]) ?>
                                        </option>
                                        <? 	
	}
	@mysql_free_result($res_sbu); 
?>
                                </td>
                            </tr>






                            <tr bgcolor="#efefef">
                                <td class=tablebody1>
                                    Function
                                </td>
                                <td class=tablebody1 colspan=3>
                                    &nbsp;<select name="assccid" id="assccid">
                                        <option value="">Select</option>
                                    </select>
                                </td>
                            </tr>
                            <?
	$sql_desg = "select desgid, desgname from si_desgmaster where status='0' order by desgname";
	$res_desg = mysql_query($sql_desg, $connection);
	if(!$res_desg)
	{
		@mysql_close();
		header("Location: center.php?message=dberror");
		exit;
	}	
	?>
                            <tr bgcolor="#efefef">
                                <td class=tablebody1>
                                    Designation
                                </td>
                                <td class=tablebody1 colspan=3>
                                    &nbsp;<select name="assdesg" id="assdesg" class="textbx">
                                        <option value="">Select</option>
                                        <? 
	while ($row=mysql_fetch_array($res_desg)) 
	{ 
	?>
                                        <option value="<?php echo $row[0]; ?>">
                                            <?echo  strtoupper($row[1]); ?>
                                        </option>
                                        <?
	}
	@mysql_free_result($res_desg); 
	?>
                                    </select>
                                </td>
                            </tr>
                            <?
	$sql_repto = "select userid, loginname username from si_users where status='0' order by loginname";
	$res_repto = mysql_query($sql_repto, $connection);
	if(!$res_repto)
	{
		@mysql_close();
		header("Location: center.php?message=dberror");
		exit;
	}	
	?>
                            <tr bgcolor="#efefef">
                                <td class=tablebody1>
                                    Reporting to
                                </td>
                                <td class="tablebody1" colspan="3">
                                    &nbsp;<select name="assrepto" id="assrepto" class="textbx">
                                        <option value="">Select</option>
                                        <? 
	while ($row=mysql_fetch_array($res_repto)) 
	{
	?>
                                        <option value="<?php echo $row[0]; ?>">
                                            <?php echo strtoupper($row[1]);?>-<?php echo $row[0];?> </option>
                                        <?
	}
	@mysql_free_result($res_repto); 
	?>
                                    </select>
                                </td>
                            </tr>
                            <? 
		@mysql_free_result($res_users);
		@mysql_close();	
	?>

                    </table>
                    </td>
                    </tr>

                    <tr>
                        <td>&nbsp;</td>
                    </tr>

                    <tr>
                        <td class=bbluetext bgcolor="#13273C" align=center colspan=2>
                            <table border="0" width="100%" cellspacing="1" cellpadding="5" align=center>
                                <tr bgcolor="#c4d5f7">
                                    <td class=tableheader align=center colspan=4>
                                        Personal Details
                                    </td>
                                </tr>
                                <tr bgcolor="#efefef">
                                    <td class=tablebody1 width="17%">
                                        Address 1
                                    </td>
                                    <td class=tablebody1 width="33%">
                                        &nbsp;<input type="text" name="assaddone" class="textbx" size="20"
                                            maxlength="100" value="">
                                    </td>
                                    <td class=tablebody1 width="17%">
                                        Address 2
                                    </td>
                                    <td class=tablebody1 width="33%">
                                        &nbsp;<input type="text" name="assaddtwo" class="textbx" size="20"
                                            maxlength="50" value="">
                                    </td>
                                </tr>
                                <tr bgcolor="#efefef">
                                    <td class=tablebody1>
                                        Area
                                    </td>
                                    <td class=tablebody1>
                                        &nbsp;<input type="text" name="assarea" class="textbx" size="20" maxlength="50"
                                            value="">
                                    </td>
                                    <td class=tablebody1>
                                        City
                                    </td>
                                    <td class=tablebody1>
                                        &nbsp;<input type="text" name="asscity" class="textbx" size="20" maxlength="50"
                                            value="">
                                    </td>
                                </tr>
                                <tr bgcolor="#efefef">
                                    <td class=tablebody1>
                                        State
                                    </td>
                                    <td class=tablebody1>
                                        &nbsp;<input type="text" name="assstate" class="textbx" size="20" maxlength="50"
                                            value="">
                                    </td>
                                    <td class=tablebody1>
                                        PIN Code
                                    </td>
                                    <td class=tablebody1>
                                        &nbsp;<input type="text" name="asspincode" class="textbx" size="20"
                                            maxlength="10" value="">
                                    </td>
                                </tr>
                                <tr bgcolor="#efefef">
                                    <td class=tablebody1>
                                        Phone #
                                    </td>
                                    <td class=tablebody1>
                                        &nbsp;<input type="text" name="assphone" class="textbx" size="15" maxlength="15"
                                            value="">
                                    </td>
                                    <td class=tablebody1>
                                        Mobile #
                                    </td>
                                    <td class=tablebody1>
                                        &nbsp;<input type="text" name="assmobile" class="textbx" size="15"
                                            maxlength="15" value="">
                                    </td>
                                </tr>
                                <tr bgcolor="#efefef">
                                    <td class=tablebody1>
                                        Emergency Contact Person
                                    </td>
                                    <td class=tablebody1>
                                        &nbsp;<input type="text" name="assecperson" class="textbx" size="20"
                                            maxlength="100" value="">
                                    </td>
                                    <td class=tablebody1>
                                        Emergency Contact #
                                    </td>
                                    <td class=tablebody1>
                                        &nbsp;<input type="text" name="assecphone" class="textbx" size="20"
                                            maxlength="15" value="">
                                    </td>
                                </tr>
                                <tr bgcolor="#efefef">
                                    <td class=tablebody1>
                                        Personal E-Mail Id
                                    </td>
                                    <td class=tablebody1 colspan=3>
                                        &nbsp;<input type="text" name="assperemail" id="assperemail" class="textbx"
                                            size="20" maxlength="100" value="">
                                    </td>
                                </tr>
                                <tr bgcolor="#efefef">
                                    <td class=tablebody1 valign=top>
                                        Comments
                                    </td>
                                    <td class=tablebody1 colspan=3>
                                        &nbsp;<textarea name="mailcomments" id="mailcomments" class=textar rows=10
                                            cols=50><?=$mailcomments?></textarea>
                                    </td>
                                </tr>
                                <tr bgcolor="#efefef">
                                    <td class=tablebody1 valign=top>
                                        CRM Access
                                    </td>
                                    <td class=tablebody1 colspan=3>
                                        &nbsp;<input type=radio name="crmacc" id="crmacc" value="Y" <? if($crmacc=='Y' )
                                            echo 'checked' ; ?>>Required
                                        &nbsp;<input type=radio name="crmacc" id="crmacc" value="N" <? if($crmacc=='N' )
                                            echo 'checked' ; ?>>Not Required
                                    </td>
                                </tr>
                                <tr bgcolor="#efefef">
                                    <td class=tablebody1 valign=top>
                                        Office 365 Mail Access
                                    </td>
                                    <td class=tablebody1 colspan=3>
                                        &nbsp;<input type="radio" name="offmail" id="offmail" value="Y" <?
                                            if($offmail=='Y' ) echo 'checked' ; ?>>Required
                                        &nbsp;<input type="radio" name="offmail" id="offmail" value="N" <?
                                            if($offmail=='N' ) echo 'checked' ; ?>>Not Required
                                    </td>
                                </tr>
                                <tr bgcolor="#efefef">
                                    <td class=tablebody1 valign=top>
                                        License Plan for Office365
                                    </td>
                                    <td class=tablebody1 colspan=3>
                                        <p><b>Select the License Plan for Office365</b></p>
                                        <div id="text"
                                            style="width:521px;height:132px;border:solid 1px grey; overflow-y: scroll; padding: 10px;">
                                            <?php                                         
                                        if(isset($alloresdata) && !empty($alloresdata)) {
                                            foreach($alloresdata as $key => $allres) {
                                                //if($resultcount[$key]['name'] == $allres[0]['activity'] && $resultcount[$key]['flag']!=0) { 
                                                ?>
                                            <input type="radio" class="radio"
                                                value="<?php echo $allres[0]['activity'];?>" name="pcode" id="pcode" />
                                            Microsoft Office 365 Plan <?php echo $allres[0]['ms_partcode'];?> with
                                            <?php echo $allres[0]['activity'];?> <br> &nbsp; &nbsp; &nbsp;
                                            <?php echo $resultcount[$key]['available'];?> of
                                            <?php echo $resultcount[$key]['totalcount'];?> licenses available<br><br>
                                            <?php //} 
                                            } 
                                        }
                                        ?>
                                        </div>
                                    </td>
                                </tr>
                                <tr bgcolor="#efefef">
                                    <td class=tablebody1 colspan=4 align=center>
                                        <input type="submit" name="B1" value="Save Details" class=button>
                                    </td>
                                </tr>
                            </table>
                        </td>
                    </tr>
                    </table>
                    </td>
                    </tr>

                    <tr>
                        <td>&nbsp;</td>
                    </tr>

                    </tbody>
                    </table>
                </div>
            </div>
        </form>
        </div>
    </section>
</main>

<?php include_once('footer.php'); ?>
<script type="text/javascript" src="src/js/jquery-1.3.2.min.js"></script>
<script type="text/javascript" src="src/js/jquery.multiFieldExtender-2.0.js"></script>
<script type="text/javascript" src="src/js/jquery-ui-1.8.21.custom.min.js"></script>


<?php 

if(isset($_REQUEST['B1'])) {

    $sql_conusers .= "'$assname', '$asslocid', '$assrole', '$assdesg', '$asssbuid', '$assccid', '$assgend', '$dateofbirth', ";
	$sql_conusers .= "'$dateofjoin', now(), '$assemail', '0', '$assrepto', '$asscontract', '$assaddone', '$assaddtwo', ";
	$sql_conusers .= "'$assarea', '$asscity', '$assstate', '$asspincode', '$assphone', '$assmobile', '$assecperson', ";
	$sql_conusers .= "'$assecphone', '$assperemail', '$approvalstatus', '$mailcomments', '$si_userid','$vendorid')";	

	
	$vendorid = trim($_REQUEST['vendorid']);
	$assname = trim($_REQUEST['assname']);
	$asslocid = trim($_REQUEST['asslocid']);
	$assrole = trim($_REQUEST['assrole']);
	$assdesg = trim($_REQUEST['assdesg']);
	$asssbuid = trim($_REQUEST['asssbuid']);
	$assccid = trim($_REQUEST['assccid']);
	$dateofbirth = trim($_REQUEST['dateofbirth']);
	$dateofjoin = trim($_REQUEST['dateofjoin']);
	$assrepto = trim($_REQUEST['assrepto']);
	$asscontract = trim($_REQUEST['asscontract']);
	$assdomain = trim($_REQUEST['assdomain']);
	$offmail = trim($_REQUEST['offmail']);
	$assdob = trim($_REQUEST['assdob']);
	$assdoj = trim($_REQUEST['assdoj']);


	
	$assaddone = trim($_REQUEST['assaddone']);
	$assaddtwo = trim($_REQUEST['assaddtwo']);
	$assarea = trim($_REQUEST['assarea']);
	$asscity = trim($_REQUEST['asscity']);
	$assstate = trim($_REQUEST['assstate']);
	$asspincode = trim($_REQUEST['asspincode']);
	$assphone = trim($_REQUEST['assphone']);
	$assmobile = trim($_REQUEST['assmobile']);
	$assecperson = trim($_REQUEST['assecperson']);
	$assecphone = trim($_REQUEST['assecphone']);
	$assperemail = trim($_REQUEST['assperemail']);
	$assoffemail = trim($_REQUEST['assoffemail']);
	$mailcomments = trim($_REQUEST['mailcomments']);

	$assemail = $assoffemail . "@" . $assdomain;

	
	
	if( substr_count($assoffemail,'.')!=1)
	{
               echo "<script>alert('A dot should come between first name and last name in official mail id');</script>";
              
		exit;
	}
	if(strpos($assoffemail,'.')==0 || chr(strlen(trim($assoffemail)))=='.'  )
        {
              echo "<script>alert('Dot should not come first and last in official mail id'); </script>";                                                                                                                                     
                                //header("Location: self_service/taxplan.php?type=R");
                                //exit;
              exit;
        }
	
	$sql_check = "SELECT count(1) from vpnid where username = '$assoffemail'";
	$res_check = mysql_query($sql_check, $connection);
	$row = mysql_fetch_array($res_check);
	@mysql_free_result($res_check);

	if ($row[0] == 1)
	{
		@mysql_close();
		echo "<script>alert('Mail id already exists'); </script>";   
		exit;
	}
	
	
	$sql_check = "SELECT count(1) from si_conusers where emailid = '$assemail'";
	$res_check = mysql_query($sql_check, $connection);
	$row = mysql_fetch_array($res_check);
	@mysql_free_result($res_check);

	if ($row[0] == 1)
	{
		@mysql_close();
		echo "<script>alert('User already exists'); </script>";   
		exit;
	}
	
	
	$sql_check = "SELECT * from si_mailcreation where prefemailid = '$assemail' or createmailid = '$assemail'";
	$res_check = mysql_query($sql_check, $connection);
	//@mysql_free_result($res_check);
	if (mysql_num_rows($res_check) > 0)
	{
		@mysql_close();
		//echo "<META HTTP-EQUIV='Refresh' CONTENT='5; URL=center.php?message=mailexists'>";
		//header("Location: center.php?message=mailexists");
		//exit;
	}

	
	$dateofbirth = substr($assdob, 0, -6);
	$dateofjoin = substr($assdoj, 0, -6);
	//$dobarr = explode("-",$assdob);
	//echo $dateofbirth = $dobarr[2]. "-". $dobarr[0]. "-". $dobarr[1]; 
	//$dojarr = explode("-",$assdoj);
	//$dateofjoin = $dojarr[2]. "-". $dojarr[0]. "-". $dojarr[1];
	
	if ($mode == "r")
		$approvalstatus = "0";
	else
		$approvalstatus = "1";

	$password =  password_generate() ;	
	$sql_conusers = "insert into si_conusers (conuserid, name, locid, roleid, desgid, sbuid, ccid, gender, dob, doj, doc, ";
	$sql_conusers .= "emailid, status, reportingto, contractid, address1, address2, area, city, state, pincode, phone, ";
	$sql_conusers .= "mobile, contactperson, contactpersonphone, personalemailid, approvalstatus, comments, reqby,vendorid,password) values('$assid', ";
	$sql_conusers .= "'$assname', '$asslocid', '$assrole', '$assdesg', '$asssbuid', '$assccid', '$assgend', '$dateofbirth', ";
	$sql_conusers .= "'$dateofjoin', now(), '$assemail', '0', '$assrepto', '$asscontract', '$assaddone', '$assaddtwo', ";
	$sql_conusers .= "'$assarea', '$asscity', '$assstate', '$asspincode', '$assphone', '$assmobile', '$assecperson', ";
	$sql_conusers .= "'$assecphone', '$assperemail', '$approvalstatus', '$mailcomments', '$si_userid','$vendorid','$password')";
	

	
	$res_conusers = mysql_query($sql_conusers, $connection);

	if(!$res_conusers)
	{
		@mysql_close();
		echo "<script>alert('DB not Connected'); </script>";   
		//header("Location: center.php?message=dberror");
		exit;
	} 
	if($offmail == 'Y')
	{
		$sql_mail = "insert into si_mailcreation (userid, name, prefemailid, createmailid, locid, ";
		$sql_mail .= "sbuid, gender, dob, doj, role, designation, status, type, reqdate, hrid,";
		$sql_mail .= " hrreqdate, hrcomments, usertype) values ('$assid', '$assname', ";
		$sql_mail .= "'$assemail', '$assemail', '$asslocid', '$asssbuid', '$assgend','$dateofbirth', ";
		$sql_mail .= "'$dateofjoin' ,'$assrole', '$assdesg', 1, 1, now(), '$si_userid', now(), '$mailcomments', 'C')";

	//echo $sql_mail;
	$res_mail = mysql_query($sql_mail, $connection);

	if (!$res_mail)
	{
		@mysql_close();
		echo "<script>alert('Mail creation DB issue'); </script>";   
		//header("Location: center.php?message=dberror");
		//exit;
	} 
	}
	$sql_crmaccess = "insert into si_crmaccess_rights (conuserid, access_status, created_date, created_by) values ('$assid', '$crmacc', now(), '$si_userid')";
	$res_crmaccess = mysql_query($sql_crmaccess, $connection);
	if (!$res_crmaccess)
	{
		@mysql_close();
		echo "<script>alert('CRM Access - DB issue '); </script>";   
		exit;
	} 
        
    if($offmail == 'Y')
	{	
	 /** O365 License Mgmt Plan for Create User **/	
        if (isset($_POST['pcode']) && $_POST['pcode']!='')  {            

            $planname       =   $_POST['pcode'];
            $username       =   $assemail;
            $o365password   =   'sify@123';
            $remarks        =   'Regular';
            $displayname    =   $assname;            
            $customattr     =   'Contract'; 
            					
			$sql_newid = "select t2.rolename, t3.locname from si_mailcreation t1 LEFT JOIN si_rolemaster t2 ON t1.role = t2.roleid LEFT JOIN si_locationmaster t3 ON t1.locid=t3.locid where t1.userid = '$assid'";
			$res_newid = mysql_query($sql_newid, $connection);
			while($row_newid = mysql_fetch_array($res_newid)){
				$title          =   $row_newid['rolename'];
				$city           =   $row_newid['locname'];
			}			
			            
            if($planname == 'ENTERPRISEPACK'){
                $plancode       =  1; 
            }elseif($planname == 'STANDARDPACK'){
                $plancode       =   2;
            }elseif($planname == 'DESKLESSPACK'){
                $plancode       =   3;
            }else{ 
                $plancode       =   0;
            } 
			
			//elseif($planname == 'DESKLESSPACK_YAMMER'){
                //$plancode       =   3;
            //}
            
            //echo 'plname'.$planname.'uname'.$username.'pass'.$password.'dname'.$displayname;exit;
            //$returnval = createUser($username, $o365password, $displayname, $planname, $title, $city, $customattr);            
            //if(isset($returnval) && trim($returnval)!='0'){
                /** Allocated License Table for O365  **/
                $query1     =   "INSERT INTO o365_allocated_details(allocated_id, employee_email, plan_code, remarks, activity, activity_dt, activity_sync_status, activity_sync_sucess_dt) VALUES ('', '$username', $plancode, '$remarks', '$planname', now(), 0, now())";
                mysql_query($query1,$connection);
                
                /** Update for Status Change for Mail Creation **/                
                //$updatesql  =   "update si_mailcreation set status='2' where userid='$assid' limit 1";
                //@mysql_query($updatesql, $connection);
                
                /** Insert for Log Maintance **/
                $x_error_msg    =   'Office365 MailId Created for New Contract - '.$assid;
                $insSql         =   "insert into crm_user_pass_temp (user_name, password, err_msg, created_dt) values ('".$username."', '".$o365password."', '".$x_error_msg."', now()) ";
                @mysql_query($insSql, $connection);
				
				//Added by Rajesh Kumar Chellavel on 27-Aug for Insertion to VPNID and Loginname update in Contract Table - Begin
				$newlogin = explode('@',$username);
				$sql_conupd = "UPDATE satmis.si_conusers set emailid = '$username', vpnusername= '$newlogin[0]' WHERE conuserid = '$assid'";
				$res_conupd = mysql_query($sql_conupd, $connection);
				
				$sql_vpnadd = "insert into satmis.vpnid (username, password, regdate, expiryflag, type, upddate, infodesk, location, custmailid, empid) values ('$newlogin[0]',password('123456'), now(), '0', 'Contract', now(), '1', '$city', '$username', '$assid')";
				$res_vpnadd = mysql_query($sql_vpnadd, $connection);
				
				$ins_qry = "insert into users (location, username, password, lastupdate, locid, c_mod, cat, scat, expiryflag,actdate, usertype, emailid,vipstatus) values ('$city', '$newlogin[0]', password('123456'), now(), '$asslocid', ',m4,', ',m4c1,', ',m4c1s1,m4c1s2,', '0',now(), 'Contract', '$username',0)";
				mysql_query($ins_qry, $connection);
				//Added by Rajesh Kumar Chellavel on 27-Aug for Insertion to VPNID and Loginname update in Contract Table - End
            //}
        }
    }
	else
	{
		$sql_newid = "select t2.rolename, t3.locname from si_conusers t1 LEFT JOIN si_rolemaster t2 ON t1.roleid = t2.roleid LEFT JOIN si_locationmaster t3 ON t1.locid=t3.locid where t1.conuserid = '$assid'";
		$res_newid = mysql_query($sql_newid, $connection);
		while($row_newid = mysql_fetch_array($res_newid)){
			$title          =   $row_newid['rolename'];
			$city           =   $row_newid['locname'];
		}
		
		//Added by Rajesh Kumar Chellavel on 27-Oct-2015 for Insertion to VPNID and Loginname update in Contract Table - Begin
		$newlogin = explode('@',$assemail);
		$sql_conupd = "UPDATE satmis.si_conusers set emailid = '$assemail', vpnusername= '$newlogin[0]' WHERE conuserid = '$assid'";
		$res_conupd = mysql_query($sql_conupd, $connection);
		
		$sql_vpnadd = "insert into satmis.vpnid (username, password, regdate, expiryflag, type, upddate, infodesk, location, custmailid, empid) values ('$newlogin[0]',password('123456'), now(), '0', 'Contract', now(), '1', '$city', '$assemail', '$assid')";
		$res_vpnadd = mysql_query($sql_vpnadd, $connection);
		
		$ins_qry = "insert into users (location, username, password, lastupdate, locid, c_mod, cat, scat, expiryflag,actdate, usertype, emailid,vipstatus) values ('$city', '$newlogin[0]', password('123456'), now(), '$asslocid', ',m4,', ',m4c1,', ',m4c1s1,m4c1s2,', '0',now(), 'Contract', '$assemail',0)";
		mysql_query($ins_qry, $connection);
		//Added by Rajesh Kumar Chellavel on 27-Oct-2015 for Insertion to VPNID and Loginname update in Contract Table - End
	}
	//send mail to hr team	 

	$sql_sbu_name = "select  sbuname from si_sbumaster where  sbuid=$asssbuid";
	$res_sbu_name = mysql_query($sql_sbu_name, $connection);
	$sbu_row=mysql_fetch_array($res_sbu_name);
	$SBU=$sbu_row[0];
	$sql_loc_name = "select  locname from si_locationmaster  where locid=$asslocid";
	$res_loc_name = mysql_query($sql_loc_name, $connection);
	$loc_row=mysql_fetch_array($res_loc_name);
	$LOCATION=$loc_row[0];

	$sql_repto_name = "select  loginname username from si_users where userid= $assrepto";
	$res_repto_name = mysql_query($sql_repto_name, $connection);
	$repto_row=mysql_fetch_array($res_repto_name);
	$APPRASIERNAME=$repto_row[0];

 
	$flag = UserPasswordMailTrigger($assemail,$assname,$password, $SBU, $dateofjoin, $LOCATION, $assid,   $assmobile, $APPRASIERNAME );

    if($flag){
        $sql_conumail = "UPDATE satmis.si_conusers set mail_flag='Yes' WHERE conuserid = '$assid'";
		$res_conupd = mysql_query($sql_conumail, $connection);
    }else{
        $sql_conumail = "UPDATE satmis.si_conusers set mail_flag='No' WHERE conuserid = '$assid'";
		$res_conupd = mysql_query($sql_conumail, $connection);
    }
	@mysql_close();
	echo "<script>alert('Contract User Created.'); window.location = 'contract_creation.php' </script>";   
	exit;
}