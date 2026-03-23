<?php
//echo "4";
include_once("properties.php");
//echo "5";

class DB
{



	public static function OpenConnection($faultcode = '', $faultactor = '', $faultstring = '', $detail = '')
	{

		// 		$conn = oci_connect("CLICKSOFTUSER_PHP","clicksoftuser_php","210.214.45.147:1521/ERPP");
		$conn = oci_connect(ORA_CHNUSR, ORA_CHNPWD, ORA_CHNDB);

		if (!$conn) {

			$error = oci_error();
			if ($detail == "flash") {
				//$my_file = '../../log/error_log.txt';
				$dynamicVal = date('dmY');
				$my_file = '../../log/error_log_' . $dynamicVal . '.txt';

			} else {
				$dynamicVal = date('dmY');
				$my_file = '../log/error_log_' . $dynamicVal . '.txt';
			}



			$handle = fopen($my_file, 'a') or die('Cannot open file:  ' . $my_file);

			$data = "\n Date: " . date('Y-m-d H:i:s') . ", Filename: " . $_SERVER["SCRIPT_NAME"] . ", OPEN CONNECTION Error Message: " . htmlentities($error['message']) . ", Error Query: " . $query . ", faultcode: " . $faultcode . ", faultactor: " . $faultactor . ", faultstring: " . $faultstring . ", detail: " . $detail . "\n";

			fwrite($handle, $data);

			fclose($handle);

			return false;

		}

		return $conn;



	}



	public static function CcossOpenConnection($faultcode = '', $faultactor = '', $faultstring = '', $detail = '')
	{

		// 		$conn = oci_connect("ccoss","0racc05s","corpproddb.sify.net:1522/CORPPROD");
		$conn = oci_connect(ORA_CCOSSUSR, ORA_CCOSSPWD, ORA_CCOSSDB);

		if (!$conn) {

			$error = oci_error();

			//$my_file = '../log/error_log.txt';
			//$dynamicVal = date('dmY');
			//$my_file = '../log/error_log_'.$dynamicVal.'.txt';

			if ($detail == "flash") {
				//$my_file = '../../log/error_log.txt';
				$dynamicVal = date('dmY');
				$my_file = '../../log/error_log_' . $dynamicVal . '.txt';

			} else {
				$dynamicVal = date('dmY');
				$my_file = '../log/error_log_' . $dynamicVal . '.txt';
			}

			$handle = fopen($my_file, 'a') or die('Cannot open file:  ' . $my_file);

			$data = "\n Date: " . date('Y-m-d H:i:s') . ", Filename: " . $_SERVER["SCRIPT_NAME"] . ", CCOSS OPEN CONNECTION Error Message: ccoss db" . htmlentities($error['message']) . ", Error Query: " . $query . ", faultcode: " . $faultcode . ", faultactor: " . $faultactor . ", faultstring: " . $faultstring . ", detail: " . $detail . "\n";

			fwrite($handle, $data);

			fclose($handle);

			return false;

		}

		return $conn;



	}

	public static function CloudIntOpenConnection($faultcode = '', $faultactor = '', $faultstring = '', $detail = '')
	{
		// 		$conn = oci_connect("CLOUD_INT","cloudint#123","corpproddb.sify.net:1522/CORPPROD");
		$conn = oci_connect(ORA_CLOUD_INTUSR, ORA_CLOUD_INTPWD, ORA_CLOUD_INTDB);

		if (!$conn) {
			$error = oci_error();
			//$my_file = '../log/error_log.txt';
			$dynamicVal = date('dmY');
			$my_file = '../log/error_log_' . $dynamicVal . '.txt';
			$handle = fopen($my_file, 'a') or die('Cannot open file:  ' . $my_file);
			$data = "\n Date: " . date('Y-m-d H:i:s') . ", Filename: " . $_SERVER["SCRIPT_NAME"] . ", CLOUD_INT OPEN CONNECTION Error Message: " . htmlentities($error['message']) . ", Error Query: " . $query . ", faultcode: " . $faultcode . ", faultactor: " . $faultactor . ", faultstring: " . $faultstring . ", detail: " . $detail . "\n";
			fwrite($handle, $data);
			fclose($handle);
			//return new soap_fault($faultcode,$faultactor,$faultstring,$detail);
			return false;
		}
		return $conn;

	}

	public static function ExecuteQuery($query, $faultcode = '', $faultactor = '', $faultstring = '', $detail = '')
	{

		$conn = DB::OpenConnection($faultcode, $faultactor, $faultstring, $detail);



		$parse_st = oci_parse($conn, $query);

		$query_exec = oci_execute($parse_st);



		if (!$query_exec) {



			$error = oci_error($parse_st);

			//$my_file = '../log/error_log.txt';
			//$dynamicVal = date('dmY');
			//$my_file = '../log/error_log_'.$dynamicVal.'.txt';
			if ($detail == "flash") {
				//$my_file = '../../log/error_log.txt';
				$dynamicVal = date('dmY');
				$my_file = '../../log/error_log_' . $dynamicVal . '.txt';

			} else {
				$dynamicVal = date('dmY');
				$my_file = '../log/error_log_' . $dynamicVal . '.txt';
			}

			$handle = fopen($my_file, 'a') or die('Cannot open file:  ' . $my_file);

			$data = "\n Date: " . date('Y-m-d H:i:s') . ", Filename: " . $_SERVER["SCRIPT_NAME"] . ", ExecuteQuery - Error Message: " . htmlentities($error['message']) . ", Error Query: " . $query . ", connection" . ORA_CHNUSR . "," . ORA_CHNPWD . "," . ORA_CHNDB . ", faultcode: " . $faultcode . ", faultactor: " . $faultactor . ", faultstring: " . $faultstring . ", detail: " . $detail . "\n";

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



	public static function CcossExecuteQuery($query, $faultcode = '', $faultactor = '', $faultstring = '', $detail = '')
	{

		$conn = DB::CcossOpenConnection($faultcode, $faultactor, $faultstring, $detail);



		$parse_st = oci_parse($conn, $query);

		$query_exec = oci_execute($parse_st);



		if (!$query_exec) {



			$error = oci_error($parse_st);

			//$my_file = '../log/error_log.txt';
			//$dynamicVal = date('dmY');
			//$my_file = '../log/error_log_'.$dynamicVal.'.txt';
			if ($detail == "flash") {
				//$my_file = '../../log/error_log.txt';
				$dynamicVal = date('dmY');
				$my_file = '../../log/error_log_' . $dynamicVal . '.txt';

			} else {
				$dynamicVal = date('dmY');
				$my_file = '../log/error_log_' . $dynamicVal . '.txt';
			}

			$handle = fopen($my_file, 'a') or die('Cannot open file:  ' . $my_file);

			$data = "\n Date: " . date('Y-m-d H:i:s') . ", Filename: " . $_SERVER["SCRIPT_NAME"] . ", ExecuteQuery - Error Message: " . htmlentities($error['message']) . ", Ccoss Error Query: " . $query . ", connection" . ORA_CCOSSUSR . "," . ORA_CCOSSPWD . "," . ORA_CCOSSDB . ", faultcode: " . $faultcode . ", faultactor: " . $faultactor . ", faultstring: " . $faultstring . ", detail: " . $detail . "\n";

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

	public static function CloudIntExecuteQuery($query, $faultcode = '', $faultactor = '', $faultstring = '', $detail = '')
	{
		$conn = DB::CloudIntOpenConnection($faultcode, $faultactor, $faultstring, $detail); ######

		$parse_st = oci_parse($conn, $query);
		$query_exec = oci_execute($parse_st);

		if (!$query_exec) {

			$error = oci_error($parse_st);
			//$my_file = '../log/error_log.txt';
			$dynamicVal = date('dmY');
			$my_file = '../log/error_log_' . $dynamicVal . '.txt';
			$handle = fopen($my_file, 'a') or die('Cannot open file:  ' . $my_file);
			$data = "\n Date: " . date('Y-m-d H:i:s') . ", Filename: " . $_SERVER["SCRIPT_NAME"] . ", ExecuteQuery - Error Message: " . htmlentities($error['message']) . ", Ccoss Error Query: " . $query . ", connection: connection" . ORA_CLOUD_INTUSR . "," . ORA_CLOUD_INTPWD . "," . ORA_CLOUD_INTDB . ", faultcode: " . $faultcode . ", faultactor: " . $faultactor . ", faultstring: " . $faultstring . ", detail: " . $detail . "\n";
			fwrite($handle, $data);
			fclose($handle);
			oci_close($conn);
			return false;
			//return new soap_fault($faultcode,$faultactor,$faultstring,$detail);

		} else {

			$resultset = array();
			while ($row = oci_fetch_array($parse_st, OCI_ASSOC + OCI_RETURN_NULLS)) {
				$resultset[] = $row;
			}
			oci_close($conn);
			return $resultset;

		}

	}

	public static function ExecuteNonQuery($query, $faultcode = '', $faultactor = '', $faultstring = '', $detail = '')
	{



		$conn = DB::OpenConnection($faultcode, $faultactor, $faultstring, $detail);



		$parse_st = oci_parse($conn, $query);



		if (!@oci_execute($parse_st)) {

			$error = oci_error($parse_st);

			//$my_file = '../log/error_log.txt';
			//$dynamicVal = date('dmY');
			//$my_file = '../log/error_log_'.$dynamicVal.'.txt';
			if ($detail == "flash") {
				//$my_file = '../../log/error_log.txt';
				$dynamicVal = date('dmY');
				$my_file = '../../log/error_log_' . $dynamicVal . '.txt';

			} else {
				$dynamicVal = date('dmY');
				$my_file = '../log/error_log_' . $dynamicVal . '.txt';
			}

			$handle = fopen($my_file, 'a') or die('Cannot open file:  ' . $my_file);

			$data = "\n Date: " . date('Y-m-d H:i:s') . ", Filename: " . $_SERVER["SCRIPT_NAME"] . ", ExecuteNonQuery - Error Message: " . htmlentities($error['message']) . ", Error Query: " . $query . ", connection" . ORA_CHNUSR . "," . ORA_CHNPWD . "," . ORA_CHNDB . ", faultcode: " . $faultcode . ", faultactor: " . $faultactor . ", faultstring: " . $faultstring . ", detail: " . $detail . "\n";

			fwrite($handle, $data);

			fclose($handle);

			oci_close($conn);

			return false;

		} else {

			oci_commit($conn);

			oci_close($conn);

			return true;

		}



	}



	public static function CcossExecuteNonQuery($query, $faultcode = '', $faultactor = '', $faultstring = '', $detail = '')
	{



		$conn = DB::CcossOpenConnection($faultcode, $faultactor, $faultstring, $detail);



		$parse_st = oci_parse($conn, $query);



		if (!@oci_execute($parse_st)) {

			$error = oci_error($parse_st);

			//$my_file = '../log/error_log.txt';
			//$dynamicVal = date('dmY');
			//$my_file = '../log/error_log_'.$dynamicVal.'.txt';
			if ($detail == "flash") {
				//$my_file = '../../log/error_log.txt';
				$dynamicVal = date('dmY');
				$my_file = '../../log/error_log_' . $dynamicVal . '.txt';

			} else {
				$dynamicVal = date('dmY');
				$my_file = '../log/error_log_' . $dynamicVal . '.txt';
			}

			$handle = fopen($my_file, 'a') or die('Cannot open file:  ' . $my_file);

			$data = "\n Date: " . date('Y-m-d H:i:s') . ", Filename: " . $_SERVER["SCRIPT_NAME"] . ", ExecuteNonQuery - Error Message: " . htmlentities($error['message']) . ", Error Query: " . $query . ", connection" . ORA_CCOSSUSR . "," . ORA_CCOSSPWD . "," . ORA_CCOSSDB . ", faultcode: " . $faultcode . ", faultactor: " . $faultactor . ", faultstring: " . $faultstring . ", detail: " . $detail . "\n";

			fwrite($handle, $data);

			fclose($handle);

			oci_close($conn);

			return false;

		} else {

			oci_commit($conn);

			oci_close($conn);

			return true;

		}



	}

	public static function CloudIntExecuteNonQuery($query, $faultcode = '', $faultactor = '', $faultstring = '', $detail = '')
	{

		$conn = DB::CloudIntOpenConnection($faultcode, $faultactor, $faultstring, $detail);

		$parse_st = oci_parse($conn, $query);

		if (!@oci_execute($parse_st)) {
			$error = oci_error($parse_st);
			//$my_file = '../log/error_log.txt';
			$dynamicVal = date('dmY');
			$my_file = '../log/error_log_' . $dynamicVal . '.txt';
			$handle = fopen($my_file, 'a') or die('Cannot open file:  ' . $my_file);
			$data = "\n Date: " . date('Y-m-d H:i:s') . ", Filename: " . $_SERVER["SCRIPT_NAME"] . ", ExecuteNonQuery - Error Message: " . htmlentities($error['message']) . ", Error Query: " . $query . ", connection: Cloud_Int, faultcode: " . $faultcode . ", faultactor: " . $faultactor . ", faultstring: " . $faultstring . ", detail: " . $detail . "\n";
			fwrite($handle, $data);
			fclose($handle);
			oci_close($conn);
			return false;
			//return new soap_fault($faultcode,$faultactor,$faultstring,$detail);
		} else {
			oci_close($conn);
			return true;
		}

	}

	public static function CloseConnection($conn)
	{

		$conn->oci_close();

	}



	public static function EscapeString($string, $char = '\\')
	{

		return str_replace("'", "\''", $string);
		//return $string;

	}
	public static function FlashnetOpenConnection($faultcode = '', $faultactor = '', $faultstring = '', $detail = '')
	{

		$conn = oci_connect("FLASHNET", "FLASHNET123", ORA_CCOSSDB);

		if (!$conn) {
			$error = oci_error();
			if ($detail == "flash") {
				$dynamicVal = date('dmY');
				$my_file = '../../log/error_log_' . $dynamicVal . '.txt';
				//$my_file = '../../log/error_log.txt';
			} else {
				//$my_file = '../log/error_log.txt';
				$dynamicVal = date('dmY');
				$my_file = '../log/error_log_' . $dynamicVal . '.txt';
			}


			$handle = fopen($my_file, 'a') or die('Cannot open file:  ' . $my_file);

			$data = "\n Date: " . date('Y-m-d H:i:s') . ", Filename: " . $_SERVER["SCRIPT_NAME"] . ", CCOSS OPEN CONNECTION Error Message: ccoss db" . htmlentities($error['message']) . ", Error Query: " . $query . ", faultcode: " . $faultcode . ", faultactor: " . $faultactor . ", faultstring: " . $faultstring . ", detail: " . $detail . "\n";

			fwrite($handle, $data);
			fclose($handle);
			return false;
		}
		return $conn;
	}
	public static function FlashnetExecuteQuery($query, $faultcode = '', $faultactor = '', $faultstring = '', $detail = '')
	{

		$conn = DB::FlashnetOpenConnection($faultcode, $faultactor, $faultstring, $detail);



		$parse_st = oci_parse($conn, $query);

		$query_exec = oci_execute($parse_st);



		if (!$query_exec) {



			$error = oci_error($parse_st);
			//var_dump($error);
			if ($detail == "flash") {
				$dynamicVal = date('dmY');
				$my_file = '../../log/error_log_' . $dynamicVal . '.txt';
				//$my_file = '../../log/error_log.txt';
			} else {
				//$my_file = '../log/error_log.txt';
				$dynamicVal = date('dmY');
				$my_file = '../log/error_log_' . $dynamicVal . '.txt';
			}

			$handle = fopen($my_file, 'a') or die('Cannot open file:  ' . $my_file);

			$data = "\n Date: " . date('Y-m-d H:i:s') . ", Filename: " . $_SERVER["SCRIPT_NAME"] . ", ExecuteQuery - Error Message: " . htmlentities($error['message']) . ", Ccoss Error Query: " . $query . ", connection" . ORA_CCOSSUSR . "," . ORA_CCOSSPWD . "," . ORA_CCOSSDB . ", faultcode: " . $faultcode . ", faultactor: " . $faultactor . ", faultstring: " . $faultstring . ", detail: " . $detail . "\n";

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


	public static function logAPICallRequest($conn, $apiName, $apiType, $request, $reference)
	{
		//API_STATUS,ERROR_LOG,RESPONSE
		$logInsert = "Insert into CCOSS.FUS_CPQ_API_REQUEST_LOG ( REQUEST,API_NAME,API_TYPE,REFERENCE_NO,STARTED_ON ) values(:REQUEST,:API_NAME,:API_TYPE,:REFERENCE,SYSDATE) returning REQ_ID  into :REQ_ID ";
		$istmt = oci_parse($conn, $logInsert);
		oci_bind_by_name($istmt, ":API_NAME", $apiName);
		oci_bind_by_name($istmt, ":REQUEST", $request);
		oci_bind_by_name($istmt, ":API_TYPE", $apiType);
		oci_bind_by_name($istmt, ":REFERENCE", $reference);
		oci_bind_by_name($istmt, ":REQ_ID", $REQ_ID, -1, SQLT_INT);
		$insRes = oci_execute($istmt, OCI_DEFAULT);
		if (!$insRes) {
			$e = oci_error($istmt);
			//print_r($e);
			oci_free_statement($istmt);
			$dynamicVal = date('dmY');
			$my_file = '../log/error_log_' . $dynamicVal . '.txt';
			$handle = fopen($my_file, 'a') or die('Cannot open file:  ' . $my_file);

			$data = "\n Date: " . date('Y-m-d H:i:s') . ", Filename: " . $_SERVER["SCRIPT_NAME"] . ", logAPICallRequest - Error Query: " . $logInsert . "  Error Message: " . $e['message'] . "\n";

			fwrite($handle, $data);

			fclose($handle);
			return;

			//oci_close($this->conn);
			//exit;
		}
		oci_commit($conn);
		return $REQ_ID;
	}

	public static function logAPICallResponse($conn, $reqId, $response, $apiStatus, $errorLog)
	{

		//API_STATUS,ERROR_LOG,RESPONSE
		$logUpdate = " UPDATE CCOSS.FUS_CPQ_API_REQUEST_LOG  SET RESPONSE=:RESPONSE ,API_STATUS=:API_STATUS,ERROR_LOG=:ERROR_LOG,ENDED_ON=SYSDATE where  REQ_ID  = :REQ_ID ";

		//
		$ustmt = oci_parse($conn, $logUpdate);
		oci_bind_by_name($ustmt, ":API_STATUS", $apiStatus);
		oci_bind_by_name($ustmt, ":RESPONSE", $response);
		oci_bind_by_name($ustmt, ":ERROR_LOG", $errorLog);
		oci_bind_by_name($ustmt, ":REQ_ID", $reqId);
		$res = oci_execute($ustmt, OCI_DEFAULT);

		if (!$res) {
			$e = oci_error($ustmt);
			//var_dump($e);
			//echo "error in sql";
			oci_free_statement($ustmt);
			$dynamicVal = date('dmY');
			$my_file = '../log/error_log_' . $dynamicVal . '.txt';
			$handle = fopen($my_file, 'a') or die('Cannot open file:  ' . $my_file);

			$data = "\n Date: " . date('Y-m-d H:i:s') . ", Filename: " . $_SERVER["SCRIPT_NAME"] . ", logAPICallResponse - Error Query: " . $logUpdate . " Error Message: " . $e['message'] . "\n";

			fwrite($handle, $data);

			fclose($handle);
			return;
			//oci_close($this->conn);
			//exit;
		}
		oci_commit($conn);

		return $reqId;
	}
	public static function logAPICallVariables($conn, $reqId, $varName, $varValue)
	{
		$logInsert = "Insert into CCOSS.FUS_CPQ_API_REQ_LOG_VAR ( REQ_ID ,VAR_NAME,VAR_VALUE,CREATED_ON) values(:REQ_ID,:VAR_NAME,:VAR_VALUE, SYSDATE)   ";
		$istmt = oci_parse($conn, $logInsert);
		oci_bind_by_name($istmt, ":VAR_NAME", $varName);
		oci_bind_by_name($istmt, ":VAR_VALUE", $varValue);
		oci_bind_by_name($istmt, ":REQ_ID", $reqId);
		$res = oci_execute($istmt, OCI_DEFAULT);

		if (!$res) {
			$e = oci_error($istmt);
			//var_dump($e);
			//echo "error in sql";
			oci_free_statement($istmt);
			$dynamicVal = date('dmY');
			$my_file = '../log/error_log_' . $dynamicVal . '.txt';
			$handle = fopen($my_file, 'a') or die('Cannot open file:  ' . $my_file);

			$data = "\n Date: " . date('Y-m-d H:i:s') . ", Filename: " . $_SERVER["SCRIPT_NAME"] . ", logAPICallVariables - Error Query: " . $logInsert . " Error Message: " . $e['message'] . "\n";

			fwrite($handle, $data);

			fclose($handle);
			return;
		}
		oci_commit($conn);

	}

	public static function logCronCallLog($conn, $apiName, $request, $response)
	{
		//CRON_REQUEST,CRON_RESPONSE
		$logInsert = "Insert into CCOSS.FUS_CRON_REQ_RES_LOG (FCRRL_CRON_NAME,FCRRL_CRON_REQUEST,FCRRL_CRON_RESPONSE,FCRRL_CRON_STARTED) values(:FCRRL_CRON_NAME,:FCRRL_CRON_REQUEST,:FCRRL_CRON_RESPONSE,SYSDATE) returning FCRRL_BATCH_ID  into :FCRRL_BATCH_ID";

		// echo $apiName;
		// echo $request;
		// echo $response;

		$istmt = oci_parse($conn, $logInsert);
		oci_bind_by_name($istmt, ":FCRRL_CRON_NAME", $apiName);
		oci_bind_by_name($istmt, ":FCRRL_CRON_REQUEST", $request);
		oci_bind_by_name($istmt, ":FCRRL_CRON_RESPONSE", $response);
		oci_bind_by_name($istmt, ":FCRRL_BATCH_ID", $reqId, -1, SQLT_INT);
		$insRes = oci_execute($istmt, OCI_DEFAULT);
		if (!$insRes) {
			$e = oci_error($istmt);
			print_r($e);
			oci_free_statement($istmt);
			$dynamicVal = date('dmY');
			$my_file = '../log/error_log_' . $dynamicVal . '.txt';
			$handle = fopen($my_file, 'a') or die('Cannot open file:  ' . $my_file);

			$data = "\n Date: " . date('Y-m-d H:i:s') . ", Filename: " . $_SERVER["SCRIPT_NAME"] . ", logAPICallRequest - Error Query: " . $logInsert . "  Error Message: " . $e['message'] . "\n";

			fwrite($handle, $data);

			fclose($handle);
			return;

			//oci_close($this->conn);
			//exit;
		}
		oci_commit($conn);
		return $reqId;
	}

	public static function logCronstatusLog($conn, $status, $reqId)
	{
		//CRON_REQUEST,CRON_RESPONSE
		$logUpdate = "update CCOSS.FUS_CRON_REQ_RES_LOG  set FCRRL_CRON_STATUS = :FCRRL_CRON_STATUS, FCRRL_CRON_ENDED = SYSDATE where  FCRRL_BATCH_ID = :FCRRL_BATCH_ID";

		// echo $apiName;
		// echo $request;
		// echo $response;

		$istmt = oci_parse($conn, $logUpdate);
		oci_bind_by_name($istmt, ":FCRRL_CRON_STATUS", $status);
		oci_bind_by_name($istmt, ":FCRRL_BATCH_ID", $reqId);
		$insRes = oci_execute($istmt, OCI_DEFAULT);
		if (!$insRes) {
			$e = oci_error($istmt);
			print_r($e);
			oci_free_statement($istmt);
			$dynamicVal = date('dmY');
			$my_file = '../log/error_log_' . $dynamicVal . '.txt';
			$handle = fopen($my_file, 'a') or die('Cannot open file:  ' . $my_file);

			$data = "\n Date: " . date('Y-m-d H:i:s') . ", Filename: " . $_SERVER["SCRIPT_NAME"] . ", logAPICallRequest - Error Query: " . $logUpdate . "  Error Message: " . $e['message'] . "\n";

			fwrite($handle, $data);

			fclose($handle);
			return;

			//oci_close($this->conn);
			//exit;
		}
		oci_commit($conn);
	}


}

?>