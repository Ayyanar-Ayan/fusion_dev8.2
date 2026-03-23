<?php
############################################################################
# ORGANIZATION : SIFY TECHNOLOGIES LIMITED
# DEVELOPED BY : KARUPPAIAH.R
# DATE		   : FRIDAY, JUNE 05 2009
# DESCRIPTION  : DBOBJECT CLASS
############################################################################
include_once(ROOTPATH."customer_feasibility/db/oracle_db.class.php");
class DBObject {

	var $tableName;
	var $primaryKey;
	var $errorMessage;
	var $hasError;
	var $fieldsArray;


	function DBObject($table, $key, $newConn=null)
	{
		$this->tableName = $table;
		$this->primaryKey = $key;
		$this->hasError = false;
		$this->errorMessage = "";
	}

	/****** Error handling functions start here ********/
	/*
	* Retrieves the error message for the most recent error
	*/
	public function GetError()
	{
		if ($this->hasError)
		return $this->errorMessage;
		else
		return false;
	}

	/*
	* Sets the error indicator and error message
	*/
	public function SetError($errorMsg)
	{
		$this->hasError = true;
		$this->errorMessage = $errorMsg;
		return;
	}

	/*
	* Clears the error
	*/
	public function ClearError()
	{
		$this->hasError = false;
		$this->errorMessage = "";
		return;
	}

	public function HasError()
	{
		return $this->hasError;
	}

	/*
	* Appends supplied text to the existing error message
	*/

	public function AppendErrorMessage($errorMsg)
	{
		if ($this->hasError)
		{
			$this->errorMessage .= "\r\n".$errorMsg;
		}
		else
		{
			$this->hasError = true;
		}
	}



	/****** Data modification functions ********/

	public function InsertRecord($fieldValueArray, &$insertedId)
	{
		$fieldString = "";
		$valueString = "";
		$idx=0;

		$insertedId = $this->GetSequenceValue();

		$col_type = $this->getDataType();


		foreach($fieldValueArray as $key=>$value)
		{
			if ($idx++ > 0)
			{
				$fieldString .= ",";
				$valueString .= ",";
			}

			$fieldString .=  $key;

			if($idx == 1) {
				$valueString .= $insertedId;
			}
			else{

				if(in_array($key,$col_type)){ // CHECK DATATYPE (IF DATATYPE == DATE)

					$valueString .= (null === $value ? "NULL" : " TO_TIMESTAMP('".DB::EscapeString($value)."' || TO_CHAR(SYSDATE,':HH24:MI:SS'),'DD-MON-YY:HH24:MI:SS') ");

				}else{
					$valueString .= (null === $value ? "NULL" : "'".DB::EscapeString($value)."'");
				}
			}
		}

		// Generate the insert query
		$query = "insert into ".$this->tableName." (".$fieldString.") values(".$valueString.")";

		$result = DB::ExecuteNonQuery($query,"InsertRecord");


		if ($result === false) return $result;
		else return $insertedId;

		//$result->mResultObject = $insertedId;

	}
	
	
	public function InsertRecord_test($fieldValueArray, &$insertedId)
	{
		$fieldString = "";
		$valueString = "";
		$idx=0;

		$insertedId = $this->GetSequenceValue();

		$col_type = $this->getDataType();


		foreach($fieldValueArray as $key=>$value)
		{
			if ($idx++ > 0)
			{
				$fieldString .= ",";
				$valueString .= ",";
			}

			$fieldString .=  $key;

			if($idx == 1) {
				$valueString .= $insertedId;
			}
			else{

				if(in_array($key,$col_type)){ // CHECK DATATYPE (IF DATATYPE == DATE)

					$valueString .= (null === $value ? "NULL" : " TO_TIMESTAMP('".DB::EscapeString($value)."' || TO_CHAR(SYSDATE,':HH24:MI:SS'),'DD-MON-YY:HH24:MI:SS') ");

				}else{
					$valueString .= (null === $value ? "NULL" : "'".DB::EscapeString($value)."'");
				}
			}
		}

		// Generate the insert query
		$query = "insert into ".$this->tableName." (".$fieldString.") values(".$valueString.")";

		$result = DB::ExecuteNonQuery($query,"InsertRecord");


		if ($result === false) return $result;
		else return $insertedId;

		//$result->mResultObject = $insertedId;

	}


	public function getDataType(){

		$conn= DB::OpenConnection($this->tableName,"getDataType");

		$col_type = array();

		$stmt = oci_parse($conn,"select * from $this->tableName");
		oci_execute($stmt);

		$ncols = oci_num_fields($stmt);

		for ($i = 1; $i <= $ncols; $i++) {
			$column_name = oci_field_name($stmt, $i);
			$column_type = oci_field_type($stmt, $i);
			$column_size = oci_field_size($stmt, $i);

			if($column_type =='DATE'){

				$col_type[] = $column_name;
			}
		}

		oci_close($conn);
		return $col_type;

	}



	public function GetSequenceValue()
	{


		$table_name = $this->tableName.'_SEQ';
		$tbl = substr($table_name,0,30);
		$query = "SELECT ".$tbl.".NEXTVAL FROM DUAL";

		//$query = "SELECT ".$this->tableName."_SEQ.NEXTVAL FROM DUAL";

		$result =  DB::ExecuteQuery($query);

		return trim($result[0]['NEXTVAL']);


	}

	public function DeleteByPK($pkeyValue, &$rowsDeleted)
	{
		if (null == $this->primaryKey) return false;

		$query = "delete from ".$this->tableName." where ";
		for ($i=0; $i<count($this->primaryKey); $i++)
		{
			if (0 < $i) $query .= " and ";
			$query .= $this->primaryKey[$i]." = '".$pkeyValue[$i]."'";
		}
		return DB::ExecuteNonQuery($query,"DeleteByPK");
	}



	public function UpdateByPK($pkeyValue, $fieldValueArray, &$rowsUpdated)
	{
		if (null == $this->primaryKey) return false;

		$col_type = $this->getDataType();

		// Generate the update query
		$query = "update ".$this->tableName." set ";
		$idx = 0;


		foreach($fieldValueArray as $key=>$value)
		{
			//$query .= ($idx++ > 0 ? "," : "")." ";

			if(in_array($key,$col_type)){
				if($value != '' || $value != null) {
					$query .= ($idx++ > 0 ? "," : "")." ";
					$query .= 	$key ."=". (null === $value ? "NULL" : " TO_TIMESTAMP('".DB::EscapeString($value)."' || TO_CHAR(SYSDATE,':HH24:MI:SS'),'DD-MON-YY:HH24:MI:SS') ");
				}

			}else{
				$query .= ($idx++ > 0 ? "," : "")." ";
				$query .= 	$key."=".(null === $value ? "NULL" : "'".DB::EscapeString($value)."'");
			}


		}


		$query .= " where ";
		for ($i=0; $i<count($this->primaryKey); $i++)
		{
			if (0 < $i) $query .= " and ";
			$query .= $this->primaryKey[$i]." = '".DB::EscapeString($pkeyValue[$i])."'";

		}

		$result = DB::ExecuteNonQuery($query,"UpdateByPK");

		if (!$result) return false;


		return true;
	}
	
	
	public function UpdateByPK_test($pkeyValue, $fieldValueArray, &$rowsUpdated)
	{
		echo 'update start';
		if (null == $this->primaryKey) return false;

		$col_type = $this->getDataType();

		// Generate the update query
		$query = "update ".$this->tableName." set ";
		$idx = 0;


		foreach($fieldValueArray as $key=>$value)
		{
			//$query .= ($idx++ > 0 ? "," : "")." ";

			if(in_array($key,$col_type)){
				if($value != '' || $value != null) {
					$query .= ($idx++ > 0 ? "," : "")." ";
					$query .= 	$key ."=". (null === $value ? "NULL" : " TO_TIMESTAMP('".DB::EscapeString($value)."' || TO_CHAR(SYSDATE,':HH24:MI:SS'),'DD-MON-YY:HH24:MI:SS') ");
				}

			}else{
				$query .= ($idx++ > 0 ? "," : "")." ";
				$query .= 	$key."=".(null === $value ? "NULL" : "'".DB::EscapeString($value)."'");
			}


		}


		$query .= " where ";
		for ($i=0; $i<count($this->primaryKey); $i++)
		{
			if (0 < $i) $query .= " and ";
			$query .= $this->primaryKey[$i]." = '".DB::EscapeString($pkeyValue[$i])."'";

		}
echo 'before query';
		$result = DB::ExecuteNonQuery($query,"UpdateByPK");
echo 'after query';
		if (!$result) return false;


		return true;
	}

	public function UpdateRecord($fieldValueArray, &$rowsUpdated, $whereCondition = null)
	{
		// Generate the update query
		$query = "update ".$this->tableName." set";
		$idx=0;
		foreach($fieldValueArray as $key=>$value)
		{
			$query .= ($idx++ > 0 ? "," : "")." ".$key."='".DB::EscapeString($value)."'";
		}
		$query .= " where ".$whereCondition;

		$result = DB::ExecuteNonQuery($query,"UpdateRecord");

		if (!$result) return false;

		return true;
	}

	public function UpdateRecordCustom($fieldValueArray, &$rowsUpdated, $whereCondition = null) {
		// Generate the update query
        $query = "update " . $this->tableName . " set";
        $idx = 0;
        foreach ($fieldValueArray as $key => $value) {
            $query .= ($idx++ > 0 ? "," : "") . " " . $key . "=" . DB::EscapeString($value);
        }
        $query .= " where " . $whereCondition;

        $result = DB::ExecuteNonQuery($query, "UpdateRecord");

        //echo "<br/>query=>".$query;

        if (!$result)
            return false;

        return true;
	} 

	// Added by K.Sathish Kumar
	public function InsertArray($prefix){

		$result_arr = $final_arr = array();

		$cnt = strlen($prefix);


		foreach($_REQUEST as $reqkey => $reqval){

			if(substr($reqkey, 0, $cnt)==$prefix){
				$this->$reqkey = $reqval;
				$result_arr[] = $reqkey;
			}

		}

	}

	public function LoadByPK($pkeyValue)
	{

		if (null == $this->primaryKey) return false;

		$query = "select * from ".$this->tableName." where ";

		for ($i=0; $i<count($this->primaryKey); $i++)
		{
			if (0 < $i) $query .= " and ";
			$query .= $this->primaryKey[$i]." = '".$pkeyValue[$i]."'";
		}
		return DB::ExecuteQuery($query);
	}



	public function SelectRows($fields=null, $where=null, $order=null, $descending=false)
	{
		$query = "select ";
		if ($fields)
		$query .= "$fields ";
		else $query .= "* ";

		$query .= "from ".$this->tableName;
		if ($where)
		$query .= " where ".$where;

		if ($order)
		$query .= " order by ".$order;
		else if ($this->primaryKey)
		$query .= " order by ".implode(", ",$this->primaryKey);

		if ($descending)
		$query .= " DESC ";

		return DB::ExecuteQuery($query);
	}

	public function SelectView($viewname, $fields=null, $where=null)
	{
		$query = "select ";
		if ($fields)
		$query .= "$fields ";
		else $query .= "* ";

		$query .= "from ".$viewname;

		if ($where)
		$query .= " where ".$where;

		return DB::ExecuteQuery($query);
	}


	public function ConvertArrayToObject($res,$conn){

	if(count($res)>0){
		foreach ($res[0] as $akey => $aval) {

			$conn->{$akey} = (is_null($aval) ? "N/A" : $aval);
		}


		return 	$conn;
	}


	}
	#############################################################
	public function insertHistTable($insertedId = null){

	}

	public function updateHistTable(){

	}
	#############################################################

	function fetchTabValues($tabName,$fldName,$condPair=NULL){

		$sel_orn_sql = "";
		$sel_orn_sql = "select $fldName from ".$tabName;

		if($condPair){
			$sel_orn_sql .= " where ".$condPair;
		}

		$fldSet = DB::ExecuteQuery($sel_orn_sql);


		return $fldSet;
	}


	public function GetValuesFromFields()
	{
		$valuesArray = array();
		for ($idx=0; $idx<count($this->fieldsArray); $idx++)
		{
				$valuesArray[$this->fieldsArray[$idx]] = $this->{$this->fieldsArray[$idx]};
		}

		return $valuesArray;

	}

	public function sysDate(){

		$query = "SELECT SYSDATE FROM DUAL";


		$sysDate =  DB::ExecuteQuery($query);

		return  $sysDate[0]['SYSDATE'];

	}


	public function timeStamp(){

		$query = "SELECT TO_CHAR(SYSDATE, 'DD-MON-YY HH12:MI:SS AM') AS SDATE FROM dual";
		$sysDate =  DB::ExecuteQuery($query);
		return  $sysDate[0]['SDATE'];
	}

	public function timeStampDateTimeFormat($timestampdate){

		$sysDate[0]['TSDATE'] = '';

		if(trim($timestampdate)!=''){
			$query = "select to_char(to_timestamp('".$timestampdate."','DD-MON-YY HH.MI.SSXFF PM'),'dd-mm-yyyy HH24:MI:SS') as TSDATE from dual";
			$sysDate =  DB::ExecuteQuery($query);
		}

		return $sysDate[0]['TSDATE'];

	}

	public function dateFormat($disDate){

		$query = "SELECT to_char($disDate,'DD-MM-YYYY') AS FDATE FROM DUAL";

		$sysDate =  DB::ExecuteQuery($query);
		return  $sysDate[0]['FDATE'];


	}

	public function dateITPOST($date){

		$query		= "select to_char(to_date('$date','dd-mm-yyyy'),'DD-MON-YY') AS IDATE from dual";
		$ITPDate	=  DB::ExecuteQuery($query);
		return $ITPDate[0]['IDATE'];

	}

	public function dateITCalPrefill($date){

		$query		= "select to_char(to_date('$date','dd-mon-yy'),'DD-MM-YYYY') AS CDATE from dual";
		$ITPDate	=  DB::ExecuteQuery($query);
		return $ITPDate[0]['CDATE'];

	}

	public function getRegionName($regionId = null){
		// GET REGION NAME
		if($regionId == null) return false;
		$query = "select REGION_NAME FROM CPM_REGION_MASTER WHERE REGION_ID ='".$regionId."'";
		$getRegion =  DB::ExecuteQuery($query);
		$arrRes  = explode("-",$getRegion[0]['REGION_NAME']);

		return  $getRegion[0]['REGION_NAME'];

	}

	public function getCityName($cityId =null){
		// GET CITY NAME
		if($cityId == null) return false;
		$query = "select CITY_NAME from CPM_CITY_MASTER WHERE CITY_ID = '".$cityId."' order by CITY_NAME ASC";
		$getState =  DB::ExecuteQuery($query);
		return  $getState[0]['CITY_NAME'];
	}

	public function getStateName($stateId =null){
		// GET STATE  NAME
		if($stateId == null) return false;
				$query = "select STATE_NAME,REGION_ID,STATE_CODE from CPM_STATE_MASTER WHERE STATE_ID = '".$stateId."'";
		$getState =  DB::ExecuteQuery($query);
		return  $getState;
	}
	public function getStateId($cityName =null){
		// GET STATE ID
		if($cityName == null) return false;
		$query = "select CITY_ID, STATE_ID from CPM_CITY_MASTER WHERE UPPER(CITY_NAME) = '".strtoupper($cityName)."'";
		$getState =  DB::ExecuteQuery($query);
		return  $getState;
	}

	public function getAllCityName($region){
		// GET ALL CITY NAME
		$cityList = array();

		$query = "select UPPER(FUS_CITY) AS CITY_NAME,FUS_ID AS CITY_ID FROM FUS_CITY_STATE_REGION ORDER BY FUS_CITY";
		$getAllCity =  DB::ExecuteQuery($query);
		return  $getAllCity;
	}

	public function getAllStateName(){
		// GET STATE NAME
		$query = "select STATE_NAME from CPM_STATE_MASTER";
		$getAllCity =  DB::ExecuteQuery($query);
		return  $getAllCity;
	}

	public function getRegionId($regionName = null){
		// GET REGION NAME
		if($regionName == null) return false;
		$query = "select REGION_ID FROM CPM_REGION_MASTER WHERE REGION_NAME LIKE '".$regionName."%'";
		$getRegionId =  DB::ExecuteQuery($query);

		return $getRegionId;

	}

	// Saranya

	public function getStates(){
		// GET STATE  NAME

		$query = "select A.STATE_NAME,A.STATE_ID,B.REGION_ID,B.REGION_NAME from CPM_STATE_MASTER A,CPM_REGION_MASTER B where A.REGION_ID=B.REGION_ID order by STATE_NAME ASC";
		$getState =  DB::ExecuteQuery($query);
		return  $getState;
	}

	public function getNodes($arrstateid){
		// GET STATE  NAME

		if($arrstateid == null) return false;

		$query = "SELECT CPM_STATE.STATE_NAME,CPM_STATE.STATE_ID FROM CPM_NODE_MASTER NODE JOIN CPM_POP_MASTER POP ON NODE.NODE_ID=POP.NODE_ID JOIN CPM_POP_TYPE_MASTER TYPE ON POP.POP_TYPE_ID=TYPE.POP_TYPE_ID JOIN CPM_CITY_MASTER CPM_CITY ON NODE.CITY_ID = CPM_CITY.CITY_ID JOIN CPM_STATE_MASTER CPM_STATE ON CPM_STATE.STATE_ID = CPM_CITY.STATE_ID
		WHERE POP.POP_TYPE_ID IN('1','3','4','5') AND DECOMMISION_DT IS NULL AND CPM_CITY.STATE_ID = '".$arrstateid."' ORDER BY NODE_NAME";

		$getState =  DB::ExecuteQuery($query);
		return  $getState;
	}

	public function getBase($selStateName =null){
		// GET STATE  NAME
		if($selStateName == null){
			$query = "SELECT NODE.NODE_ID,NODE_NAME FROM CPM_NODE_MASTER NODE JOIN CPM_POP_MASTER POP ON NODE.NODE_ID=POP.NODE_ID JOIN CPM_POP_TYPE_MASTER TYPE ON POP.POP_TYPE_ID=TYPE.POP_TYPE_ID JOIN CPM_CITY_MASTER CPM_CITY ON NODE.CITY_ID = CPM_CITY.CITY_ID WHERE POP.POP_TYPE_ID IN('1','3','4','5') AND DECOMMISION_DT IS NULL ORDER BY NODE_NAME ASC";
		}else{
			$query = "SELECT NODE.NODE_ID,NODE_NAME FROM CPM_NODE_MASTER NODE JOIN CPM_POP_MASTER POP ON NODE.NODE_ID=POP.NODE_ID JOIN CPM_POP_TYPE_MASTER TYPE ON POP.POP_TYPE_ID=TYPE.POP_TYPE_ID JOIN CPM_CITY_MASTER CPM_CITY ON NODE.CITY_ID = CPM_CITY.CITY_ID WHERE POP.POP_TYPE_ID IN('1','3','4','5') AND DECOMMISION_DT IS NULL AND CPM_CITY.STATE_ID = '".$selStateName."' ORDER BY NODE_NAME ASC";
		}



		$getState =  DB::ExecuteQuery($query);
		return  $getState;
	}

	public function getAddress($selStateName =null,$selNodeName=null){
		// GET STATE  NAME
		if($selStateName == null){
			$query = "SELECT ADDRESS1,ADDRESS2,ADDRESS3 FROM CPM_NODE_MASTER NODE JOIN CPM_POP_MASTER POP ON NODE.NODE_ID=POP.NODE_ID JOIN CPM_POP_TYPE_MASTER TYPE ON POP.POP_TYPE_ID=TYPE.POP_TYPE_ID JOIN CPM_CITY_MASTER CPM_CITY ON NODE.CITY_ID = CPM_CITY.CITY_ID WHERE POP.POP_TYPE_ID IN ('1','3','4','5','7','247') AND DECOMMISION_DT IS NULL AND POP.NODE_ID= '".$selNodeName."' ORDER BY NODE_NAME";
		}else{
			$query = "SELECT ADDRESS1,ADDRESS2,ADDRESS3 FROM CPM_NODE_MASTER NODE JOIN CPM_POP_MASTER POP ON NODE.NODE_ID=POP.NODE_ID JOIN CPM_POP_TYPE_MASTER TYPE ON POP.POP_TYPE_ID=TYPE.POP_TYPE_ID JOIN CPM_CITY_MASTER CPM_CITY ON NODE.CITY_ID = CPM_CITY.CITY_ID WHERE POP.POP_TYPE_ID IN ('1','3','4','5','7','247') AND DECOMMISION_DT IS NULL AND CPM_CITY.STATE_ID = '".$selStateName."' AND POP.NODE_ID= '".$selNodeName."' ORDER BY NODE_NAME";
		};

		$getState =  DB::ExecuteQuery($query);
		return  $getState;
	}

	public function getFacility($node =null){
		// GET STATE  NAME
		if($node == null) return false;
		$query = "select FACILITYID from CPM_POP_MASTER where NODE_ID='".$node."'";
		$getState =  DB::ExecuteQuery($query);
		return  $getState;
	}
	public function getCity(){
		$query = "select CITY_ID,CITY_NAME from CPM_CITY_MASTER order by CITY_NAME ASC";
		$getCity =  DB::ExecuteQuery($query);
		return  $getCity;
	}
	public function getRegionbyCity($city=null){
		$query = "select C.REGION_ID,C.REGION_NAME FROM CPM_CITY_MASTER A,CPM_STATE_MASTER B,
		CPM_REGION_MASTER C where A.STATE_ID=B.STATE_ID and B.REGION_ID=C.REGION_ID and A.CITY_NAME='".$city."'";
		$getCityRegion =  DB::ExecuteQuery($query);
		return  $getCityRegion[0]['REGION_NAME'];
	}

	public function getNcgAddressLeased($popName =null){
		if($popName == null) return false;

			$query = "SELECT ADDRESS1,ADDRESS2,ADDRESS3 FROM CPM_NODE_MASTER NODE JOIN CPM_POP_MASTER POP ON NODE.NODE_ID=POP.NODE_ID JOIN CPM_POP_TYPE_MASTER TYPE ON POP.POP_TYPE_ID=TYPE.POP_TYPE_ID JOIN CPM_CITY_MASTER CPM_CITY ON NODE.CITY_ID = CPM_CITY.CITY_ID WHERE POP.POP_TYPE_ID=4 AND DECOMMISION_DT IS NULL AND CPM_CITY.CITY_NAME = '".$popName."'";

		$getAdd =  DB::ExecuteQuery($query);
		return  $getAdd;
	}

public function getNcgAddressFiber($popName =null,$popType=null){

		if(($popName == null) || ($popType=null)) return false;
		$query = "SELECT ADDRESS1,ADDRESS2,ADDRESS3 FROM CPM_NODE_MASTER NODE JOIN CPM_POP_MASTER POP ON NODE.NODE_ID=POP.NODE_ID JOIN CPM_POP_TYPE_MASTER TYPE ON POP.POP_TYPE_ID=TYPE.POP_TYPE_ID JOIN CPM_CITY_MASTER CPM_CITY ON NODE.CITY_ID = CPM_CITY.CITY_ID WHERE DECOMMISION_DT IS NULL AND CPM_CITY.CITY_NAME = '".$popName."' AND TYPE.POP_TYPE_NAME='".$popType."'";
		$getAdd =  DB::ExecuteQuery($query);
		return  $getAdd;
	}

	// Common file upload
	function commonFile($cusName=null){

		$query = "select distinct(B.CUSTOMER_NAME),B.CUSTOMER_NO,A.* from FUS_COMMON_UPLOAD_FILE A,FUS_LINK_CONNECTIVITY B
		where B.ACTIVITY='New-Link' AND A.FCUF_CUS_CODE=B.CUSTOMER_NO AND B.CUSTOMER_NAME LIKE '".strtoupper($cusName)."%'";
		$viewfiles =  DB::ExecuteQuery($query);
		return $viewfiles;
	}
	function viewFiles($fileid=null){
		$query = "select FCUF_FILE_NAME from FUS_COMMON_UPLOAD_FILE where FCUF_ID = '".$fileid."'";
		$viewfiles =  DB::ExecuteQuery($query);
		return $viewfiles;
	}
	function viewPotentailFiles($fileid=null){
		$query = "select FPC_BULK_FILE_NAME from FUS_POTENTIAL_CUSTOMER where FPC_ID = '".$fileid."'";
		$viewfiles =  DB::ExecuteQuery($query);

		return $viewfiles;
	}
	function getRegionPoten($ho_location=null){
		$stateCode = "";
		$query = "SELECT FUS_REGION, FUS_STATE_CODE FROM FUS_CITY_STATE_REGION A WHERE A.FUS_CITY='".$ho_location."'";
		$viewfiles =  DB::ExecuteQuery($query);
		if($viewfiles[0]['FUS_STATE_CODE'] != ""){
			$stateCode = "-".$viewfiles[0]['FUS_STATE_CODE'];
		}
		return $viewfiles[0]['FUS_REGION'].$stateCode;
	}

	//VETRY DB LINK

	public function ExecuteQuery($query)
	{
		return DB::ExecuteQuery($query);
	}

	public function ExecuteNonQuery($query,$typ=null)
	{
		return DB::ExecuteNonQuery($query,$typ);
	}



	public function RSDEProcedure($inputstring,$flowStatus)
	{
		$conn= DB::OpenConnection();

		$sql = 'BEGIN FUS_DATA_PACK.SET_RSDE(:inputstring); END;';
		$stmt = oci_parse($conn,$sql);

		// Assign a value to the input
		$inputstring = $inputstring;

		//  Bind the input parameter
		oci_bind_by_name($stmt,':inputstring',$inputstring,32);

		oci_execute($stmt);

		$flowCond = (trim($flowStatus)!='') ? " and FLOW_STATUS='".trim($flowStatus)."'" : "";

		$result = "select * from FUS_CONN_DATA_VIEW WHERE 1=1$flowCond"; //
		$resstmt = oci_parse($conn,$result);
		oci_execute($resstmt);

		while(ocifetchinto($resstmt,$row,OCI_ASSOC)){
			$resultset[]= $row;
		}



		return $resultset;

	}

	public function LoadByBasName($pop_id=null)
	{

		if($pop_id == null){
			/* P2P Changes for DOP - Added the BSNL Exchange - 08-Nov-2016 */
			$query = "SELECT *
						  FROM (select 1 NODE_ID,
									   'BSNL EXCHANGE FOR DOP PROJECT' NODE_NAME,
									   'Basestation' SLO_CLASS,
									   'B1',
									   'bsnl-exc-B1-vm' FACILITYID
								  from dual
								UNION ALL
								SELECT NODE.NODE_ID,
									   NODE_NAME,
									   POP_TYPE_NAME,
									   SLO_CLASS,
									   POP.FACILITYID
								  FROM CPM_NODE_MASTER NODE
								  JOIN CPM_POP_MASTER POP
									ON NODE.NODE_ID = POP.NODE_ID
								  JOIN CPM_POP_TYPE_MASTER TYPE
									ON POP.POP_TYPE_ID = TYPE.POP_TYPE_ID
								 WHERE TYPE.POP_TYPE_ID IN ('1', '3', '4', '5', '7', '255', '259','247')
								   AND DECOMMISION_DT IS NULL)
						 ORDER BY NODE_NAME";
		}else{
			$query = "SELECT NODE.NODE_ID,NODE_NAME,POP_TYPE_NAME,SLO_CLASS,POP.FACILITYID FROM CPM_NODE_MASTER NODE JOIN CPM_POP_MASTER POP ON NODE.NODE_ID=POP.NODE_ID JOIN CPM_POP_TYPE_MASTER TYPE ON POP.POP_TYPE_ID=TYPE.POP_TYPE_ID WHERE TYPE.POP_TYPE_ID IN('1','3','4','5','7','255','259','247') AND DECOMMISION_DT IS NULL AND NODE.NODE_NAME ='".$pop_id."' ORDER BY NODE_NAME ";
		}

		return DB::ExecuteQuery($query);
	}



	public function LoadByPopClass()
	{
		$query = "SELECT distinct SLO_CLASS FROM CPM_NODE_MASTER NODE JOIN CPM_POP_MASTER POP ON NODE.NODE_ID=POP.NODE_ID JOIN CPM_POP_TYPE_MASTER TYPE ON POP.POP_TYPE_ID=TYPE.POP_TYPE_ID WHERE POP_TYPE_NAME ='POP' ORDER BY SLO_CLASS";
		return DB::ExecuteQuery($query);
	}

	public function LoadByCity()
	{

		$query = "SELECT CITY_ID, CITY_CODE, CITY_NAME FROM cpm_city_master ORDER BY CITY_NAME";
		return DB::ExecuteQuery($query);
	}

	public function LoadByUsrCity($usrName)
	{

		if($usrName !='')
		{
			$query = "SELECT a.FMGM_ID, b.FUA_LOGINNAME, c.CITY_NAME FROM FUS_MOD_GRP_MAPPING a, FUS_USER_APPMASTER b, cpm_city_master c WHERE a.FUCM_USER_ID=b.FUA_USERID AND a.FUCM_CITY_CODE=c.CITY_CODE AND a.FUCM_STATUS ='Y' AND b.FUA_STATUS='Y' AND b.FUA_LOGINNAME LIKE '".strtolower($usrName)."%' ORDER BY FUA_LOGINNAME";
		}
		else
		{
			$query = "SELECT a.FMGM_ID, b.FUA_LOGINNAME, c.CITY_NAME FROM FUS_MOD_GRP_MAPPING a, FUS_USER_APPMASTER b, cpm_city_master c WHERE a.FUCM_USER_ID=b.FUA_USERID AND a.FUCM_CITY_CODE=c.CITY_CODE AND a.FUCM_STATUS ='Y' AND b.FUA_STATUS='Y' ORDER BY FUA_LOGINNAME";
		}

		return DB::ExecuteQuery($query);

	}

	public function LoadByStateReg($cid)
	{

		$query = "SELECT a.CITY_NAME, a.STATE_ID, b.STATE_NAME,b.STATE_CODE, c.REGION_ID, c.REGION_NAME FROM cpm_city_master a, cpm_state_master b, cpm_region_master c WHERE a.STATE_ID=b.STATE_ID AND b.REGION_ID=c.REGION_ID AND a.CITY_ID='".$cid."'";

		return DB::ExecuteQuery($query);
	}

	public function sifyOffnet($off_id)
	{
		if($off_id == 1){
			$query = "select BCP_USER_ID,BCP_COMP_NAME,BCP_BSO_TYPE_LMT,BCP_CNT_EMAIL,BCP_PORTAL_USED,BCP_BSO_TYPE_WIRELESS,BCP_VENDOR_CODE from bgcp.BCP_COMP_PROFILE where BCP_USER_TYPE = 'vendor' AND BCP_STATUS = '0' AND BCP_BSO_TYPE_WIRELESS = 'Yes' AND BCP_VENDOR_CODE NOT IN ('AMT01')";
		}else{
			$query = "select BCP_USER_ID,BCP_COMP_NAME,BCP_BSO_TYPE_LMT,BCP_CNT_EMAIL,BCP_PORTAL_USED,BCP_BSO_TYPE_WIRELESS,BCP_VENDOR_CODE from bgcp.BCP_COMP_PROFILE where BCP_USER_TYPE = 'vendor' AND BCP_STATUS = '0' AND BCP_BSO_TYPE_LMT = 'Yes' AND BCP_VENDOR_CODE NOT IN ('AMT01')";
		}
		return DB::ExecuteQuery($query);
	}


	public function sifyOffVendor($vendor_code)
	{
		$query = "SELECT BCP_USER_ID,BCP_COMP_NAME,BCP_BSO_TYPE_LMT,BCP_CNT_EMAIL,BCP_PORTAL_USED,BCP_BSO_TYPE_WIRELESS,BCP_VENDOR_CODE FROM bgcp.BCP_COMP_PROFILE where BCP_USER_TYPE = 'vendor' AND BCP_STATUS = '0' AND BCP_VENDOR_CODE = '".$vendor_code."'";
		return DB::ExecuteQuery($query);
	}

	public function getCount($tablename,$primaryKey)
	{
		$query = "SELECT count(*) AS CNT FROM ".$tablename." where ".$primaryKey;

		return DB::ExecuteQuery($query);
	}

	public function deleteRow($tablename,$primaryKey)
	{
		$query = "DELETE FROM ".$tablename." where ".$primaryKey;

		return DB::ExecuteQuery($query);
	}

	public function getServiceProvider(){

		//$query = "select FSP_ID,FSP_SPROVIDER_NAME from FUS_SERVICE_PROVIDER WHERE FSP_STATUS = 'Y' order by FSP_SPROVIDER_NAME asc";
		$query = "select * from (select to_char(FSP_ID) FSP_ID,FSP_SPROVIDER_NAME from FUS_SERVICE_PROVIDER WHERE FSP_STATUS = 'Y'
		union select vendor_code FSP_ID, upper(vendor_name) as FSP_SPROVIDER_NAME from apps.SIFY_LM_VENDORS_V@link2custom ) order by FSP_SPROVIDER_NAME asc";
		return DB::ExecuteQuery($query);
	}

	// Dynamic Fetching of vendor name
	public function getVendorName($tbl=null, $col=null, $refField=null, $refId=null){

		$cond	=	$fld	=	'';
		$selres =	array();

		if($tbl==null || $col==null || $refField==null || $refId==null){
			return false;
		}else{
			if($tbl!=null && $col!=null && $refField!=null && $refId!=null){
				$selquery	= "select $col from $tbl WHERE ".$refField."='".$refId."'";
				$selres		= DB::ExecuteQuery($selquery);

				$fld =	trim($selres[0][$col]);
				if(count($selres)>0 && $fld!=''){

					if (is_numeric($fld)) {
						$cond = " AND FSP_ID=$fld";
					} else {
						$cond = " AND FSP_SPROVIDER_NAME='$fld'";
					}

					$query = "select * from FUS_SERVICE_PROVIDER WHERE FSP_STATUS = 'Y'$cond";
					return DB::ExecuteQuery($query);
				}else{
					return false;
				}

			}else{
				return false;
			}
		}

	}



	public function groupUserEmailList($region_id, $group_id, $module_id){

		if($region_id != "" && $group_id != "" && $module_id != ""){

			if($group_id != 49){

				//DEMO-BD & DEMO-BD-HEAD

				// South KA / TN / AP / KL - vinu.divakaran is COO for all four south regions. He is belong to South-KA Region - Condition added on 6/1/2014 by murali.ravindran

				/*if( $region_id == 4 || $region_id == 6 || $region_id == 7 || $region_id == 5){
					$region_id = 4;
				}*/

				$query	="SELECT
							DISTINCT(A.FUA_LOGINNAME)
						  FROM
							FUS_USER_APPMASTER A, FUS_GRP_MOD_USERMAPPING B
						  WHERE
							A.FUA_USERID=B.FGMU_USER_ID AND B.FGMU_STATUS='Y' AND A.FUA_STATUS = 'Y' AND B.FGMU_GROUP_ID='".$group_id."' AND B.FGMU_MODULE_ID='".$module_id."' AND A.FUA_REGION='".$region_id."'";
			}else{

				//RSDM

				$query	="SELECT
							DISTINCT(A.FUA_LOGINNAME)
						  FROM
							FUS_USER_APPMASTER A, FUS_GRP_MOD_USERMAPPING B, FUS_REGIONAL_MANAGER C
						  WHERE
							A.FUA_USERID=B.FGMU_USER_ID AND A.FUA_USERID = C.FRM_REGN_MANAGER_NAME AND B.FGMU_STATUS='Y' AND A.FUA_STATUS = 'Y' AND C.FRM_RM_TYPE='RSDE' AND B.FGMU_GROUP_ID='49' AND B.FGMU_MODULE_ID='24' AND C.FRM_REGION_NAME='".$region_id."'";
			}

			return DB::ExecuteQuery($query);
		}

	}

	public function getNearestPopId($pin){
		$query	= "select cpm.cpm_getnearestpop('".$pin."') as POP_ID from dual";
		return DB::ExecuteQuery($query);
	}

	 public function LoadByPopName($pop_id=null)
	{
		if($pop_id == null){
		$query = "SELECT NODE.NODE_ID,NODE_NAME,POP_TYPE_NAME,SLO_CLASS FROM CPM.CPM_NODE_MASTER NODE JOIN CPM.CPM_POP_MASTER POP ON NODE.NODE_ID=POP.NODE_ID JOIN CPM.CPM_POP_TYPE_MASTER TYPE ON POP.POP_TYPE_ID=TYPE.POP_TYPE_ID WHERE POP_TYPE_NAME in ('Basestation','Fiber POP','HOP','Gateway Colocation','POP') ORDER BY NODE_NAME";
		}else {
		$query = "SELECT NODE.NODE_ID,CITY_ID,NODE_NAME,ADDRESS1,ADDRESS2,ADDRESS3,PINCODE FROM CPM.CPM_NODE_MASTER NODE JOIN CPM.CPM_POP_MASTER POP ON NODE.NODE_ID=POP.NODE_ID JOIN  CPM.CPM_POP_TYPE_MASTER TYPE ON POP.POP_TYPE_ID=TYPE.POP_TYPE_ID WHERE POP_TYPE_NAME in ('Basestation','Fiber POP','HOP','Gateway Colocation','POP') AND NODE.NODE_ID ='".$pop_id."'";
		}
		return DB::ExecuteQuery($query);
	}

	public function getServiceProviderDetails($spNAME){

		$query = "select FSP_ID,FSP_SPROVIDER_NAME,FSP_ABBREVIATTION,FSP_CITY,FSP_ADDRESS,FSP_PHONE_NO from FUS_SERVICE_PROVIDER WHERE FSP_STATUS = 'Y' AND FSP_SPROVIDER_NAME='".$spNAME."'";
		return DB::ExecuteQuery($query);
	}

	public function GetTempSequenceValue($tbl)
	{
		$query = "SELECT ".$tbl."_SEQ.NEXTVAL FROM DUAL";
		$result =  DB::ExecuteQuery($query);
		return trim($result[0]['NEXTVAL']);
	}

}
?>