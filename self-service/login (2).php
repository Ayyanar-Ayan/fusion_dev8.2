<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
<!DOCTYPE html>
<html lang="en-US">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Login - Sify - Self Service</title>
        <link href="<?php echo base_url();?>rws/dist/css/bootstrap.min.css" rel="stylesheet">
        <link href="<?php echo base_url();?>rws/dist/css/fusion.css" rel="stylesheet">
        <link href="<?php echo base_url();?>rws/dist/css/style.css" rel="stylesheet">
        <link href="<?php echo base_url();?>rws/dist/css/style-responsive.css" rel="stylesheet">
        <script type="text/javascript" src="<?php echo base_url();?>rws/js/jquery.min.js"></script>
        <script type="text/javascript" src="<?php echo base_url();?>rws/dist/js/bootstrap.min.js"></script>
        <!--[if lt IE 9]>
          <script src="/sifyconnect-dev/voice/web/js/html5/html5shiv.min.js"></script>
          <script src="/sifyconnect-dev/voice/web/js/html5/respond.min.js"></script>
        <![endif]-->
        <script type="text/javascript">  
            if (detectIE() != false) {   
                setTimeout(function(){
                document.getElementById("warning").style.display="block";
                document.getElementById("loginWin").style.display="none";
                
                },200)
          }
          function detectIE() {
            var ua = window.navigator.userAgent; 
            var msie = ua.indexOf('MSIE ');
            if (msie > 0) { 
                return parseInt(ua.substring(msie + 5, ua.indexOf('.', msie)), 10);
            } 
            var trident = ua.indexOf('Trident/');
            if (trident > 0) {
                var rv = ua.indexOf('rv:');
                return parseInt(ua.substring(rv + 3, ua.indexOf('.', rv)), 10);
            }
            var edge = ua.indexOf('Edge/');
            if (edge > 0) {
               // Edge (IE 12+) => return version number
               return parseInt(ua.substring(edge + 5, ua.indexOf('.', edge)), 10);
            } 
            return false;
        }
        </script>
        <style type="text/css">#user_type{width: 100%;
    padding: 0px;
    margin-bottom: 0px;
    height: 24px;
    margin-top: 8px;
}#warning{position:fixed;  top:0px; width:100%; height:100%; padding-top: 20%; text-align: center; background-color:#fff; margin-top:0px;   border:solid 4px red;}</style>
    </head>
    <body class="login-form">
        <div id="warning"  style="display:none;">
            <h4 class="red">Your Browser Is Not Supported!</h4><br />
            <p>Please upgrade to <a href='http://getfirefox.com'>FireFox</a>, Chrome</a>. Thank You!&nbsp;&nbsp;&nbsp;</p>
        </div>
         <div class="login-box"  id="loginWin">  
             <div class="login-form-inner">
                 <div class="container">
                     <div class="logo">
                        <!-- <img src="images/self.png">  -->
						Self Service Portal
                     </div> 

                     <div class="col-sm-6 login-content hidden-sm hidden-xs">
                         <p><img src="<?php echo base_url();?>images/login-scr2.png" style="width: 100%;"> </p>                          
                     </div>
					  
					 
                     <div class="col-sm-6 login-form-box" >
					
					 
						
						
						
                             <div class="login_box">         
                                 	
                                 

                                 
                                 
                                                                

                               

<div class="login_btn_div">
                                     <a href="https://isapps.sify.net/apps/selfservice.php?app=selfservice" id="login_submit" class="btn btn-success bolder"><i class="glyphicon glyphicon-log-in"></i> &nbsp;AD-Login</a>                                 
                                  
                                 </div>								 
                                
                             </div>
							 
					 
					 
					 
					 
					 
					 
					 
					 
					 
					 
                     </div>
                     <div class="clearfix"></div>
                     <div class="security">&nbsp;</div>

                 </div>
             </div>
        
        <!-- Footer Start -->
        <div class="container">
          <div class="row">
              <div class="col-sm-6 col-xs-12">
                  <div class="row">
                    <div class="login_copyright">Copyright 2021,<span>
                    <a target="_blank" href="http://corporate.sify.com/">Sify Technologies Limited.</a></span>All rights reserved.
                    </div>
                  </div>
              </div>
              <div class="col-sm-6 col-xs-12">
                  <div class="row">
                     <div class="login_privacy"><a href="#">Privacy Policy</a><span>|</span><a href="#">Disclaimer</a></div>
                  </div>
              </div>
          </div>
        </div>
        
        </div>

    </body>
</html>