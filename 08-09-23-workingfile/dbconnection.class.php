<?php
class DbConnection
{
	public $mConn;
	function __construct($conn)
	{
		$this->mConn = $conn;
	}

	function __destruct()
	{
		
		if ($this->mConn)
			$this->mConn->close();
		//else
		//	echo 'not getting closed';
		$this->mConn = null;
	}

	public function Close()
	{
		if ($this->mConn)
			$this->mConn->close();
		$this->mConn = null;
	}
}
?>