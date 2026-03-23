<?php
####################################################################
# COMPANY NAME 		: SIFY TECHNOLOGIES LIMITED
# DEVELOPED BY		: KARUPPAIAH.RAM
# DATE				: FRIDAY, JUNE 05 2009
# DESCRIPTION		: ORACLE/MYSQL CONNECTION DETAILS
####################################################################
// 202.144.65.97 SERVER - ORACLE - LIVE SERVER
if (!defined("ORA_CHNUSR"))	define("ORA_CHNUSR", "ccoss");
if (!defined("ORA_CHNPWD")) define("ORA_CHNPWD", "OraCc05s"); //--
// if (!defined("ORA_CHNPWD")) define("ORA_CHNPWD", "oracle123");
//if (!defined("ORA_CHNDB")) define("ORA_CHNDB", "202.144.65.42:1545/CORPPROD"); // Commented by Dhanush On 03/09/2010
if (!defined("ORA_CHNDB")) define("ORA_CHNDB", "210.214.45.148:1522/CORPPROD"); // Added by Dhanush On 03/09/2010 --
#if (!defined("ORA_CHNDB")) define("ORA_CHNDB", "210.214.45.152:1522/CORPPROD"); // Added by Dhanush On 03/09/2010
// if (!defined("ORA_CHNDB")) define("ORA_CHNDB", "172.31.6.168:1522/CRPCLONE");

//LDAP CONNECTION 
#if (!defined("SW_LDAPHOST"))	define("SW_LDAPHOST","10.1.8.45"); // LIVE LDAP
if (!defined("SW_LDAPHOST"))    define("SW_LDAPHOST","202.144.77.45"); // LIVE LDAP
if (!defined("SW_LDAPHOST_35"))	define("SW_LDAPHOST_35","10.1.8.35"); // OTHER LIVE LDAP
if (!defined("SW_LDAPHOST_PRIVATE"))	define("SW_LDAPHOST_PRIVATE","202.144.77.16");
if (!defined("SW_LDAPPORT"))	define("SW_LDAPPORT","389");
if (!defined("SW_LDAPTIMEOUT"))	define("SW_LDAPTIMEOUT","20");
if (!defined("SW_LDAPTIMEOUT"))	define("SW_LDAPNAME","infodesk");
####################################################################

######################## CPM PORTAL PRODUCTION - SCHEMA #################################
if (!defined("CPM_ORA_CHNUSR"))
    define("CPM_ORA_CHNUSR", "cpm");
if (!defined("CPM_ORA_CHNPWD"))
    define("CPM_ORA_CHNPWD", 'exc1u0iv3');//Exc1u$iv3
if (!defined("CPM_ORA_CHNDB"))
    define("CPM_ORA_CHNDB", "CORPPROD");
if (!defined("CPM_ORA_PORT"))
    define("CPM_ORA_PORT", 1522);
if (!defined("CPM_ORA_HOST"))
    define("CPM_ORA_HOST", "210.214.45.148");
####################### CPM PORTAL ENDS HERE #############################################
?>
