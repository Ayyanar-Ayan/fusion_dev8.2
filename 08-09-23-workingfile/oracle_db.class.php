<?php

############################################################################
# ORGANIZATION : SIFY TECHNOLOGIES LIMITED
# DEVELOPED BY : KARUPPAIAH.R
# DATE		   : FRIDAY, JUNE 05 2009
# DESCRIPTION  : ORACLE DB CLASS
# NOTE 		   : LIVE SERVER ENABLE PROPERTIES_LIVE.PHP FILE
############################################################################
include_once(ROOTPATH . "customer_feasibility/db/properties.php");
include_once(ROOTPATH . "customer_feasibility/db/execstate.class.php");

class DB {

    public static function OpenConnection($query = null, $typ = null) {
        $conn = oci_connect(ORA_CHNUSR, ORA_CHNPWD, ORA_CHNDB);

        if (!$conn) {
            $error = oci_error();
            /*$my_file = ROOTPATH . 'upload/error_log.txt';
            $handle = fopen($my_file, 'a') or die('Cannot open file:  ' . $my_file);
            $data = "\n Date: " . date('Y-m-d H:i:s') . ", Filename: " . $_SERVER["SCRIPT_NAME"] . ", OPEN CONNECTION - Type: " . $typ . ", Error Message: " . htmlentities($error['message']) . ", Error Query: " . $query . "\n";
            fwrite($handle, $data);
            fclose($handle);*/
            return printf("OPEN CONNECTION - ERROR :%s", htmlentities($error['message']));
        }
        return $conn;
    }

    public static function ExecuteQuery($query) {
        $conn = DB::OpenConnection();

        $parse_st = oci_parse($conn, $query);
        $query_exec = oci_execute($parse_st);

        if (!$query_exec) {

            $error = oci_error($parse_st);
            $my_file = ROOTPATH . 'upload/error_log.txt';
            $handle = fopen($my_file, 'a') or die('Cannot open file:  ' . $my_file);
$Ref = isset($_SERVER["HTTP_REFERER"])?("Refer : " . $_SERVER["HTTP_REFERER"].', ' ):' ';
            $data = "\n Date: " . date('Y-m-d H:i:s') . ", Filename: " . $_SERVER["SCRIPT_NAME"] . ", ".$Ref." ExecuteQuery - Error Message: " . htmlentities($error['message']) . ", Error Query: " . $query . "\n";
            // $data = "\n Date: " . date('Y-m-d H:i:s') . ", Filename: " . $_SERVER["SCRIPT_NAME"] . ", ExecuteQuery - Error Message: " . htmlentities($error['message']) . ", Error Query: " . $query . "\n";
            fwrite($handle, $data);
            fclose($handle);
            oci_close($conn);
            return false;
        } else {

            $resultset = array();
            while ($row = oci_fetch_array($parse_st, OCI_ASSOC + OCI_RETURN_NULLS)) {
                $resultset[] = $row;
            }
            oci_close($conn);
            return $resultset;
        }
    }

    public static function ExecuteNonQuery($query, $typ = null) {

        $conn = DB::OpenConnection($query, $typ);

        $parse_st = oci_parse($conn, $query);

        if (!@oci_execute($parse_st)) {
            $error = oci_error($parse_st);
            $my_file = ROOTPATH . 'upload/error_log.txt';
            $handle = fopen($my_file, 'a') or die('Cannot open file:  ' . $my_file);
            $data = "\n Date: " . date('Y-m-d H:i:s') . ", Filename: " . $_SERVER["SCRIPT_NAME"] . ", ExecuteNonQuery - Error Message: " . htmlentities($error['message']) . ", Error Query: " . $query . "\n";
            fwrite($handle, $data);
            fclose($handle);
            oci_close($conn);
            return false;
        } else {
            oci_close($conn);
            return true;
        }
    }

    public static function ExecuteTransactions($queryArr) {
        $query = null;
        $typ = null;
        $conn = DB::OpenConnection($query, $typ);
        $error = false;

        foreach ($queryArr as $query) {

            $parse_st = oci_parse($conn, $query);
            $res = oci_execute($parse_st, OCI_DEFAULT);
            if (!$res) {
                $error = oci_error($parse_st);
                $my_file = ROOTPATH . 'upload/transaction_error_log.txt';
                $handle = fopen($my_file, 'a') or die('Cannot open file:  ' . $my_file);
                $data = "\n Date: " . date('Y-m-d H:i:s') . ", Filename: " . $_SERVER["SCRIPT_NAME"] . ", ExecuteNonQuery - Error Message: " . htmlentities($error['message']) . ", Error Query: " . $query . "\n";
                fwrite($handle, $data);
                fclose($handle);
                oci_rollback($conn);
                oci_close($conn);
                $error = true;
                break;
            }
        }
        if (!$error) {
            oci_commit($conn);
            return true;
        } else
            return false;
    }

    public static function ExecuteTransactionsRetErr($queryArr) {
        $query = null;
        $typ = null;
        $errId = rand();
        $conn = DB::OpenConnection($query, $typ);
        $error = false;

        foreach ($queryArr as $query) {

            $parse_st = oci_parse($conn, $query);
            $res = oci_execute($parse_st, OCI_DEFAULT);
            if (!$res) {
                $error = oci_error($parse_st);
                $my_file = ROOTPATH . 'upload/error_log.txt';
                $handle = fopen($my_file, 'a') or die('Cannot open file:  ' . $my_file);
                $data = "\n Date: " . date('Y-m-d H:i:s') . ", Fusion DB Error ID : " . $errId . ", Filename: " . $_SERVER["SCRIPT_NAME"] . ", ExecuteNonQuery - Error Message: " . htmlentities($error['message']) . ", Error Query: " . $query . "\n";
                $errQuery = $query;
                fwrite($handle, $data);
                fclose($handle);
                oci_rollback($conn);
                oci_close($conn);
                $error = true;
                break;
            }
        }
        if (!$error) {
            oci_commit($conn);
            return array(true);
        } else
            return array(false, $errId, $errQuery);
    }

    /*
     * Function added by Johnson for executing oracle  procedure dynamically
     */

    public static function ExecuteProc($proc_name, $proc_values = array()) {

        $conn = DB::OpenConnection();
        $query = (string) $proc_name;
        if (count($proc_values) > 0) {
            $i = 1;
            $query .= "(";
            foreach ($proc_values as $bind => $values) {
                $comma = (count($proc_values) == $i) ? '' : ',';
                $query .= ":" . $bind . $comma;
                $i++;
            }
            $query .= ");";
        }
        $stmt = oci_parse($conn, "BEGIN $query END;");
        if (count($proc_values) > 0) {
            foreach ($proc_values as $bind => $value) {
                oci_bind_by_name($stmt, ":" . $bind, oracleaddslashes($value));
            }
        }
        // Logoff from Oracle...
        if (!@oci_execute($stmt)) {
            $error = oci_error($stmt);
            $my_file = ROOTPATH . 'upload/error_log.txt';
            $handle = fopen($my_file, 'a') or die('Cannot open file:  ' . $my_file);
            $data = "\n Date: " . date('Y-m-d H:i:s') . ", Filename: " . $_SERVER["SCRIPT_NAME"] . ", ExecuteBindQuery - Error Message: " . htmlentities($error['message']) . ", Error Query: " . $proc_name . "\n";
            fwrite($handle, $data);
            fclose($handle);
            oci_free_statement($stmt);
            oci_close($conn);
            return false;
        } else {
            oci_free_statement($stmt);
            oci_close($conn);
            return true;
        }
    }

    public static function CloseConnection($conn) {
        $conn->oci_close();
    }

    public static function EscapeString($string, $char = '\\') {
        return $string;
    }

}

// End of DBClass
?>
