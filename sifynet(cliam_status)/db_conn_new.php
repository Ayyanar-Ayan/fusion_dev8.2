<?php
    // Dev
    if (!defined("ORA_CHNUSR"))	define("ORA_CHNUSR", "apps");
    if (!defined("ORA_CHNPWD")) define("ORA_CHNPWD", "apptest321");
    if (!defined("ORA_CHNDB")) define("ORA_CHNDB", "223.30.169.137:1521/TEST");

    //Prod
    // if (!defined("ORA_CHNUSR"))	define("ORA_CHNUSR", "custom");
    // if (!defined("ORA_CHNPWD")) define("ORA_CHNPWD", "sify123");
    // if (!defined("ORA_CHNDB")) define("ORA_CHNDB", "223.30.77.202:1521/PROD");

    $conn = oci_connect(ORA_CHNUSR, ORA_CHNPWD, ORA_CHNDB);

    if (!$conn) {
        $error = oci_error();
        printf("OPEN CONNECTION - ERROR :%s", htmlentities($error['message']));
    }else{
        echo 'Connected';
    }
?>