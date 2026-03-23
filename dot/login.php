<?php
error_reporting(E_ALL);
require("includes/common.php");
require("includes/indexHeader.php");
$user_type_internal="internal";
$user_type_portal="portal";
?>
<script type="text/javascript" src="js/swfobject.js"></script>
<script type="text/javascript">
swfobject.registerObject("myFlashContent", "9.0.0", "expressInstall.swf");
function submit_login()
{
	if (document.loginfrm.user.value == "" )
	{
			alert( "Please provide your username." );
			document.loginfrm.user.focus();
			return false;
	}
	else if(document.loginfrm.pass.value == "" )
	{
			alert( "Please provide your password." );
			document.loginfrm.pass.focus();
			return false;
	}
	else
	{
			document.loginfrm.submit();
	}
}
</script>
<?php
// After form post
$reason ="";
$mesg ="";
if(isset($_POST['user']))	{
	$user = $_POST['user'];
	$pass = $_POST['pass'];
	
	$auth = new Authenticator();
	$result = $auth->Authenticate($user);
	if($result=='ERROR'){
		$reason="auth";
	}	
	else {
		//LDAP AUTHENTICATION
		//include_once ("db/ldap.php");
		//$stat = authenticate($user,$pass);
		$stat = true; // Comment this while moving file to live

		if($stat === false){
			$reason="failure";
		}
		else {			
			$_SESSION['USER_SESSION']['UserId'] = $result['UserId'];
			$_SESSION['USER_SESSION']['UserLogin'] = $result['UserLogin'];
			$_SESSION['USER_SESSION']['UserName'] = $result['UserName'];
			$_SESSION['USER_SESSION']['Region'] = $result['Region'];
			$_SESSION['USER_SESSION']['State'] = $result['State'];
			header('Location:home.php'); 
		}
	}
}

if ($reason=="failure" )                                                                                                                                                 
{                                                                                                                                                                        
	  $mesg = "The username or password you have entered is incorrect";                                                                                                                          
}                                                                                                                                                                        
elseif ( $reason == "auth" )
{                                                                                                                                                                        
	  $mesg = "Authentication required.";
}
?>          
            <div id="content">            
            	<div id="rightContent">
					<div class="loginFlash" >
						<object classid="clsid:D27CDB6E-AE6D-11cf-96B8-444553540000" width="660" height="231" id="myFlashContent">
							<param name="movie" value="images/flash/home_page_flash.swf" />
							<!--[if !IE]>-->
							<object type="application/x-shockwave-flash" data="images/flash/home_page_flash.swf" width="660" height="231">
							<!--<![endif]-->
								<a href="http://www.adobe.com/go/getflashplayer">
									<img src="http://www.adobe.com/images/shared/download_buttons/get_flash_player.gif" alt="Get Adobe Flash player" />
								</a>
							<!--[if !IE]>-->
							</object>
							<!--<![endif]-->
						</object>
					</div>
                  </div>
				  <form method="post" name="loginfrm" action="login.php"> 
                  <div id="loginArea">				 
                  		<div id="loginBox"> 
                        		<div id="loginHeader">Account Login</div>
                                <div id="loginTxtBox">
									<div align="center" class="errorMsg"><?php print $mesg; ?></div>
                                	<div>User Name</div>
                                    <input name="user" type="text" class="textfield"/>
                                    <div>Password</div>
                                    <input name="pass" type="password" class="textfield"/>
                        
									<div><a href="javascript:void(0)" onclick="submit_login();return false" onmouseover="roll('login_but', 'images/login_but_o.jpg')" onmouseout="roll('login_but', 'images/login_but.jpg')" ><img src="images/login_but.jpg" alt="Login" name="login_but" width="73" height="28" border="0" id="login_but" /></a></div>

								</div>
                        </div>
                  </div>
				</form>
            </div>
            

	
 <script type="text/javascript">

function roll(img_name, img_src)
   {
   document[img_name].src = img_src;
   }



</script>
<?php include("includes/htmlFooder.php"); ?>