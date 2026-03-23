<?php
####################################################################
# COMPANY NAME 		: SIFY TECHNOLOGIES LIMITED
# DEVELOPED BY		: KARUPPAIAH.RAM
# DATE			: FRIDAY, JUNE 05 2009
# DESCRIPTION		: ORACLE/MYSQL CONNECTION DETAILS
####################################################################


// 210.210.122.65 SERVER - ORACLE
//if (!defined("ORA_CHNUSR"))	define("ORA_CHNUSR", "dimension");
//if (!defined("ORA_CHNPWD")) define("ORA_CHNPWD", "dimension");
//if (!defined("ORA_CHNDB")) define("ORA_CHNDB", "210.210.122.65:1523/CCOSS");
//if (!defined("ORA_CHNPWD")) define("ORA_CHNPWD", "dimension");
//if (!defined("ORA_CHNDB")) define("ORA_CHNDB", "124.7.61.25:1522/DBA");
/*
if (!defined("ORA_CHNUSR"))	define("ORA_CHNUSR", "ccoss");
if (!defined("ORA_CHNPWD")) define("ORA_CHNPWD", "corpdev123"); // NEW
if (!defined("ORA_CHNDB")) define("ORA_CHNDB", "124.7.61.3:1521/corpdev"); 
*/

// 202.144.65.97 SERVER - ORACLE - LIVE SERVER
if (!defined("ORA_CHNUSR"))	define("ORA_CHNUSR", "ccoss");
if (!defined("ORA_CHNPWD")) define("ORA_CHNPWD", "OraCc05s");
if (!defined("ORA_CHNDB")) define("ORA_CHNDB", "corprod-bi-clickmob.sify.net:1522/CORPPROD");  // Added by Dhanush On 03/09/2010*/ 
  
//LDAP CONNECTION 
#if (!defined("SW_LDAPHOST"))	define("SW_LDAPHOST","10.1.8.45"); // LIVE LDAP
if (!defined("SW_LDAPHOST"))    define("SW_LDAPHOST","202.144.77.45"); // LIVE LDAP
if (!defined("SW_LDAPHOST_35"))	define("SW_LDAPHOST_35","10.1.8.35"); // OTHER LIVE LDAP
if (!defined("SW_LDAPHOST_PRIVATE"))	define("SW_LDAPHOST_PRIVATE","202.144.77.16");
if (!defined("SW_LDAPPORT"))	define("SW_LDAPPORT","389");
if (!defined("SW_LDAPTIMEOUT"))	define("SW_LDAPTIMEOUT","20");
if (!defined("SW_LDAPTIMEOUT"))	define("SW_LDAPNAME","infodesk");


####################################################################
?>
