<?php
require_once(ROOTPATH."customer_feasibility/db/dbconnection.class.php");
class ExecutionState
{
	public $mDbConnection;

	function __construct($dbConn=null)
	{
		if (null != $dbConn)
			$this->mDbConnection = $dbConn;
	}

	function __destruct()
	{
		//$this->mDbConnection->Close();
	}

	public function HasConnection()
	{
		if ($this->mDbConnection)
			return true;
		else return false;
	}
}
?>