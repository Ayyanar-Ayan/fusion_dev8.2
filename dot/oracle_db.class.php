<?php
############################################################################
# ORGANIZATION : SIFY TECHNOLOGIES LIMITED
# DEVELOPED BY : KARUPPAIAH.R
# DATE		   : FRIDAY, JUNE 05 2009
# DESCRIPTION  : ORACLE DB CLASS
# NOTE 		   : LIVE SERVER ENABLE PROPERTIES_LIVE.PHP FILE
############################################################################
include_once(ROOTPATH."db/properties.php");
//include_once(ROOTPATH."classes/common/result.class.php");
//include_once(ROOTPATH."classes/common/execstate.class.php");

class DB {

	public static function OpenConnection()
	{
		//$conn = ociplogon(ORA_CHNUSR,ORA_CHNPWD,ORA_CHNDB);
		$conn = ocilogon(ORA_CHNUSR,ORA_CHNPWD,ORA_CHNDB);

		if (!$conn)
		{
			$error = ocierror();
			return printf("OPEN CONNECTION - OCIPLOGON error:%s", $error["message"]);
		}
		return $conn;

	}

	public static function ExecuteQuery($query)
	{
		$conn= DB::OpenConnection();

		$parse_st	=	ociparse($conn,$query);
		$query_exec	=	ociexecute($parse_st);

		$resultset=array();

		while(ocifetchinto($parse_st,$row,OCI_ASSOC)){

			$resultset[]= $row;

		}
		
        oci_close($conn);
		return $resultset;

	}

	public static function ExecuteNonQuery($query) {

		$conn=DB::OpenConnection();

		$parse_st	= ociparse($conn,$query);

		if (!@ociexecute($parse_st)) {
			$error = ocierror($parse_st);
            oci_close($conn);
			return false;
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
		return $string;
	} 

	public static function OracleProcedure($proc,$inputArray)
	{
		//echo "proc=>".$proc;
		//print_pre($inputArray);
		$conn= DB::OpenConnection();

		$sql = 'BEGIN '.$proc.'; END;';

		$parse_st	=	ociparse($conn,$sql);

		foreach($inputArray as $field => $value){
			//echo "$".$field	."=".	$value ."<br/>";
			$$field	=	$value;
			oci_bind_by_name($parse_st,':'.$field,$$field,32);
		}

		$query_exec	=	ociexecute($parse_st);
		
		//echo $inputstring.",,,".$message;
        oci_close($conn);
		return $message;

	}

	public static function OracleFunction($func)
	{
		//echo "func=>".$func;
		
		$resultset	=	array();

		$conn		=	DB::OpenConnection();
		$sql		=	'select '.$func.' as RES from dual';
		$parse_st	=	ociparse($conn,$sql);
		oci_execute($parse_st);

		while(ocifetchinto($parse_st,$row,OCI_ASSOC)){
			$resultset[]= $row;
		}

		oci_close($conn);
		return $resultset[0]["RES"];

	}


}// End of DBClass
?>
