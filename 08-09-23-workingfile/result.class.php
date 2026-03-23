<?php
include_once(ROOTPATH."customer_feasibility/db/error.class.php");
class OperationResult
{
	public $mResultArray;
	public $mResultObject;

	/*
	 * OperationError type of object
	 */

	private $mHasError;
	private $mErrorObject;

	function __construct()
	{
		$this->mResultArray = null;
		$this->mResultObject = null;
		$this->mHasError = false;
		$this->mErrorObject = null;
	}

	function __destruct()
	{
		$this->mResultArray = null;
		$this->mResultObject = null;
		$this->mHasError = false;
		$this->mErrorObject = null;
	}

	function HasError()
	{
		return $this->mHasError;
	}

	function GetErrorDescription()
	{
		if ($this->mHasError)
		{
			return $this->mErrorObject->GetErrorDescription();
		}
		return null;
	}

	/*** Static Methods Start here ***/
	public static function GetErrorResult($errorCode, $errorMessage=null, $additionalParams=null)
	{
		echo $errorMessage;
		$result = new OperationResult();
		$result->mHasError = true;
		$result->mErrorObject = new OperationError();
		$result->mErrorObject->SetError($errorCode, $errorMessage, $additionalParams);
		return $result;
		
	}
	
	

	public static function GetSuccessResult($resultArray, $resultObject = null)
	{
		$result = new OperationResult();
		$result->mResultArray = $resultArray;
		$result->mResultObject = $resultObject;
		return $result;
	}
	/*** Static Methods End here ***/
}

?>