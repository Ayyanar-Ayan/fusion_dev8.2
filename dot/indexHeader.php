<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=UTF-8" />
<title>DOT</title> 
<link href="css/style.css" rel="stylesheet" type="text/css" />
<script type="text/javascript" src="js/jquery-1.4.4.min.js"></script>
<script type="text/javascript" src="js/jquery.validate.js"></script>
<body class="yui-skin-sam">
<?php 
//print_r($_SESSION); exit;
if(isset($_SESSION['USER_SESSION']['UserId'])) {
	header('Location:home.php'); 
}

$header ='';
$header = (isset($_REQUEST['header']))?$_REQUEST['header']:'H';
if($header != 'NH') {?>
	<div id="wrapper">
    		<div id="header">
            		<div id="logo"><img src="images/sify_logo.jpg" width="96" height="51" /></div>
            </div>
			<?php if(isset($_SESSION['USER_SESSION']) != '') { ?>			
			<div class="clsSubheaderRight" > 
			<p class="icon-logout" ><a href="logout.php">Logout</a>[<?php echo $_SESSION['USER_SESSION']['UserLogin']; ?>] </p>
			</div>
			<div class="horizontalcssmenu">
			<ul id="cssmenu1">
			<li><a href="#">Feasibility</a>
				<ul>
				<li><a href="<?php echo SITE_URL."view_dop.php";?>" >View DOP</a></li>
				</ul>
			</li>
			</ul>
		
			<br style="clear: left;" />
			</div>
			<?php } 
}
?>
