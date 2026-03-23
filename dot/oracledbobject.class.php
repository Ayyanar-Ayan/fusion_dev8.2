<?php
############################################################################
# ORGANIZATION : SIFY TECHNOLOGIES LIMITED
# DEVELOPED BY : KARUPPAIAH.R
# DATE		   : FRIDAY, JUNE 05 2009
# DESCRIPTION  : DBOBJECT CLASS
############################################################################
include_once(ROOTPATH."db/oracle_db.class.php");

class DBObject {

	var $tableName;
	var $primaryKey;
	var $errorMessage;
	var $hasError;
	var $fieldsArray;
	
	
	//	var $histArray = array("FHT_ID","FHT_CREATED_BY","FHT_CREATED_ON","FHT_MODIFIED_BY","FHT_MODIFIED_ON","FHT_TABLE_NAME","FHT_TABLE_PRIMARY_ID");
	//	var $histTable = "FUS_HISTORY_TABLE";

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
		//echo "id= >".$insertedId;

		$col_type = $this->getDataType();


		foreach($fieldValueArray as $key=>$value)
		{
			//echo $key."=>".$value."<br/>";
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
			//echo "<br/>query=>".$query; //exit; 

		$result = DB::ExecuteNonQuery($query);


		if ($result === false) return $result;
		else return $insertedId;

		//$result->mResultObject = $insertedId;
		
	}

/*
	public function InsertRecord($fieldValueArray, &$insertedId)
	{
		$fieldString = "";
		$valueString = "";
		$idx=0;

		$insertedId = $this->GetSequenceValue($this->tableName);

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

				$valueString .= (null === $value ? "NULL" : "'".DB::EscapeString($value)."'");

			}
		}

		// Generate the insert query
		$query = "insert into ".$this->tableName." (".$fieldString.") values(".$valueString.")";

		//echo"<br>insert query====>$query";exit();

		$result = DB::ExecuteNonQuery($query);
		#######################################################################################
		#INSEDR DATA INTO HOSTORY TABLE
		// 		$this->insertHistTable($insertedId);
		#######################################################################################



		if (!$result) return $result;

		//$result->mResultObject = $insertedId;
		return $insertedId;
	}
*/
	public function getDataType(){

		$conn= DB::OpenConnection();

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

		return $col_type;

	}



	public function GetSequenceValue()
	{


		$query = "SELECT ".$this->tableName."_SEQ.NEXTVAL FROM DUAL";

		$result =  DB::ExecuteQuery($query);
	
		//print_r($result);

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
		return DB::ExecuteNonQuery($query);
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
			$query .= ($idx++ > 0 ? "," : "")." ";

			if(in_array($key,$col_type)){

				$query .= 	$key ."=". (null === $value ? "NULL" : " TO_TIMESTAMP('".DB::EscapeString($value)."' || TO_CHAR(SYSDATE,':HH24:MI:SS'),'DD-MON-YY:HH24:MI:SS') ");

			}else{

				$query .= 	$key."=".(null === $value ? "NULL" : "'".DB::EscapeString($value)."'");
			}


		}
		
		
		$query .= " where ";
		for ($i=0; $i<count($this->primaryKey); $i++)
		{
			if (0 < $i) $query .= " and ";
			$query .= $this->primaryKey[$i]." = '".DB::EscapeString($pkeyValue[$i])."'";

		}	
	   //echo "<br><br>query => ".$query; exit;
		$result = DB::ExecuteNonQuery($query);
		

		if (!$result) return false;


		return true;
	}

	/*
	public function UpdateByPK($pkeyValue, $fieldValueArray, &$rowsUpdated)
	{
	if (null == $this->primaryKey) return false;

	$col_type = $this->getDataType();

	// Generate the update query
	$query = "update ".$this->tableName." set ";
	$idx = 0;

	foreach($fieldValueArray as $key=>$value)
	{
	$query .= ($idx++ > 0 ? "," : "")." ";

	############################################################################

	if(in_array($key,$col_type)){

	############################################################################

	$dateQry ='';
	for ($j=0; $j<count($this->primaryKey); $j++)
	{
	if (0 < $j) $dateQry .= " and ";
	$dateQry .= $this->primaryKey[$j]." = '".DB::EscapeString($pkeyValue[$j])."'";

	}

	$date_Qry = "select ".$key." from ".$this->tableName." where ".$dateQry;
	$dateRes = DB::ExecuteQuery($date_Qry);

	############################################################################

	if($dateRes[0][$key] =='')
	{
	$query .= 	$key ."=". (null === $value ? "NULL" : " TO_TIMESTAMP('".DB::EscapeString($value)."' || TO_CHAR(SYSDATE,':HH24:MI:SS'),'DD-MON-YY:HH24:MI:SS') ");
	}
	else
	{
	$query .= 	$key ."=". (null === $value ? "NULL" : $key);
	}


	}else{

	$query .= 	$key."=".(null === $value ? "NULL" : "'".DB::EscapeString($value)."'");
	}

	############################################################################


	}
	$query .= " where ";
	for ($i=0; $i<count($this->primaryKey); $i++)
	{
	if (0 < $i) $query .= " and ";
	$query .= $this->primaryKey[$i]." = '".DB::EscapeString($pkeyValue[$i])."'";

	}


	$result = DB::ExecuteNonQuery($query);

	//echo "<br><br>".$query. $result ;exit;
	if (!$result) return false;


	return true;
	}
	*/
	public function UpdateRecord($fieldValueArray, &$rowsUpdated, $whereCondition = null)
	{ //echo "inside update";
		// Generate the update query
		$query = "update ".$this->tableName." set";
		$idx=0;
		foreach($fieldValueArray as $key=>$value)
		{
			$query .= ($idx++ > 0 ? "," : "")." ".$key."='".DB::EscapeString($value)."'";
		}
		$query .= " where ".$whereCondition;
		//echo "update record=>".$query."<br/>";//exit;
		$result = DB::ExecuteNonQuery($query);

		if (!$result) return false;

		return true;
	}
	
	// Added by K.Sathish Kumar
	public function InsertArray($prefix){

		$result_arr = $final_arr = array();
		//print_pre($_REQUEST);
		$cnt = strlen($prefix);
		

		foreach($_REQUEST as $reqkey => $reqval){

			if(substr($reqkey, 0, $cnt)==$prefix){
				$this->$reqkey = $reqval;
				$result_arr[] = $reqkey;
			}

		}
		
		//print_pre($result_arr);
		/* if($type==2){
			$pop = array_pop($result_arr);
			$final_arr = $result_arr;
		}else{
			$primary_arr = $this->primaryKey;
			$final_arr = array_merge($primary_arr,$result_arr);
		} */
		//print_pre($final_arr);
		//$this->fieldsArray			=  $final_arr;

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

		//echo $query;exit;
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
		//echo $query."<br>";
		if ($order)
		$query .= " order by ".$order;
		else if ($this->primaryKey)
		$query .= " order by ".implode(", ",$this->primaryKey);

		if ($descending)
		$query .= " DESC ";
		
		//echo $query."<br/>";exit;
		//print_r(DB::ExecuteQuery($query));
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
		//echo $query."<br/><br/>";
		return DB::ExecuteQuery($query);
	}


	public function ConvertArrayToObject($res,$conn){
//echo "inside";
//print_pre($obj);
	

	/* foreach ($result[0] as $akey => $aval) {

	$this->{$akey} = (is_null($aval) ? "" : $aval);
	}

	return $this->$obj; */
	//$res = array();
	if(count($res)>0){
		foreach ($res[0] as $akey => $aval) {

			$conn->{$akey} = (is_null($aval) ? "N/A" : $aval);
		}
	
		
		return 	$conn;
	}


	}
	#############################################################
	public function insertHistTable($insertedId = null){

		//		if($insertedId ==null ) return false;

		/*$usersession = 	HttpRequest::GetSessionParm('USER_SESSION');
		$HistInsertedId = $this->GetSequenceValue($this->histTable);

		//		$dateVal = " TO_TIMESTAMP(TO_CHAR(SYSDATE,'DD-MON-YY:HH24:MI:SS'),'DD-MON-YY:HH24:MI:SS') ";

		$valueString = "$HistInsertedId,'".$usersession->UserLogin."','".$this->sysDate()."','','".$this->sysDate()."','".$this->tableName."',$insertedId";
		#################################################################
		$history = "INSERT INTO ".$this->histTable." (".implode(",",$this->histArray).") VALUES(".$valueString.")";
		$result = DB::ExecuteNonQuery($history);
		#################################################################*/

	}

	public function updateHistTable(){

		//		$usersession = 	HttpRequest::GetSessionParm('USER_SESSION');
		//		$priKey = is_array($this->primaryKey) ? implode(",",$this->primaryKey) : $this->primaryKey;
		//
		//		$history = "UPDATE ".$this->histTable." SET FHI_MODIFIED_ON='".$this->sysDate()."' , FHI_MODIFIED_BY ='".$usersession->UserLogin."' ";
		//		$history .= "WHERE FHI_TABLE_NAME ='".$this->tableName."' AND FHI_TABLE_PRIMARY_ID IN('".$priKey."')";
		//
		//		return  $history;
	}
	#############################################################

	function fetchTabValues($tabName,$fldName,$condPair=NULL){

		$sel_orn_sql = "";
		$sel_orn_sql = "select $fldName from ".$tabName;

		if($condPair){
			$sel_orn_sql .= " where ".$condPair;
		}
		//		echo $sel_orn_sql;
		$fldSet = DB::ExecuteQuery($sel_orn_sql);
		return $fldSet;
	}


	public function GetValuesFromFields()
	{
		
		$valuesArray = array();
		//print_r($this->fieldsArray);
		//$timestamp = array("FCF_SPOKEN_DATE","FCF_DEMOSTART_DATE","FCF_DEMOEND_DATE","FCF_DEMOFINALEND_DATE"); // test
		for ($idx=0; $idx<count($this->fieldsArray); $idx++)
		{
			//if(in_array($this->fieldsArray[$idx],$timestamp)) {
			//	$valuesArray[$this->fieldsArray[$idx]] = " TO_DATE('".$idx."','mm-dd-yy hh24:mi:ss') "; 
			//}else{
				$valuesArray[$this->fieldsArray[$idx]] = $this->{$this->fieldsArray[$idx]};
			//}
		}
		//echo "~~~~~~~~~~~~~~~~<br/>";
		//print_pre($valuesArray);
		//echo "<br/>~~~~~~~~~~~~~~~~";

		return $valuesArray;

	}

	public function sysDate(){

		$query = "SELECT SYSDATE FROM DUAL";
		//$query = "SELECT CURRENT_TIMESTAMP FROM DUAL";
		//$query = "SELECT TO_CHAR(SYSDATE, 'DD-MON-YY HH12:MI:SS') AS SDATE FROM dual";
		$sysDate =  DB::ExecuteQuery($query);
		return  $sysDate[0]['SYSDATE'];
		//return  date('d-M-y');

	}
	
	public function timeStamp(){ 		
		 
		$query = "SELECT TO_CHAR(SYSDATE, 'DD-MON-YY HH12:MI:SS AM') AS SDATE FROM dual";
		//$query = "SELECT CURRENT_TIMESTAMP AS SDATE FROM dual";
		$sysDate =  DB::ExecuteQuery($query);	 
		return  $sysDate[0]['SDATE'];
	}

	public function dateFormat($disDate){

		$query = "SELECT to_char($disDate,'DD-MM-YYYY') AS FDATE FROM DUAL";

		$sysDate =  DB::ExecuteQuery($query);
		return  $sysDate[0]['FDATE'];
	}

	public function getRegionName($regionId = null){
		// GET REGION NAME
		if($regionId == null) return false;
		//$query = "select REGION_NAME FROM CPM_REGION_MASTER@link2CPM WHERE REGION_ID ='".$regionId."'";
		$query = "select REGION_NAME FROM CPM.CPM_REGION_MASTER WHERE REGION_ID ='".$regionId."'";
		$getRegion =  DB::ExecuteQuery($query);
		$arrRes  = explode("-",$getRegion[0]['REGION_NAME']);
		//		return  $arrRes[0];
		return  $getRegion[0]['REGION_NAME'];

	}

	public function getCityName($cityId =null){
		// GET CITY NAME
		if($cityId == null) return false;
		//$query = "select CITY_NAME from CPM_CITY_MASTER@link2CPM WHERE  CITY_ID = '".$cityId."'";
		$query = "select CITY_NAME from CPM.CPM_CITY_MASTER WHERE  CITY_ID = '".$cityId."'";
		$getState =  DB::ExecuteQuery($query);
		return  $getState[0]['CITY_NAME'];
	}

	public function getStateName($stateId =null){
		// GET STATE  NAME
		if($stateId == null) return false;
		//$query = "select STATE_NAME,REGION_ID from CPM_STATE_MASTER@link2CPM WHERE STATE_ID = '".$stateId."'";
		$query = "select STATE_NAME,REGION_ID from CPM.CPM_STATE_MASTER WHERE STATE_ID = '".$stateId."'";
		$getState =  DB::ExecuteQuery($query);
		return  $getState;
	}
	public function getStateId($cityName =null){
		// GET STATE ID
		if($cityName == null) return false;
		//$query = "select CITY_ID, STATE_ID from CPM_CITY_MASTER@link2CPM WHERE UPPER(CITY_NAME) = '".strtoupper($cityName)."'";
		$query = "select CITY_ID, STATE_ID from CPM.CPM_CITY_MASTER WHERE UPPER(CITY_NAME) = '".strtoupper($cityName)."'";
		$getState =  DB::ExecuteQuery($query);
		return  $getState;
	}

	public function getAllCityName($region){
		// GET ALL CITY NAME
		$cityList = array();
		//$query = "select FUS_CITY AS CITY_NAME,FUS_ID AS CITY_ID FROM FUS_CITY_STATE_REGION WHERE FUS_REGION LIKE '".$region."%'  ORDER BY FUS_CITY";
		$query = "select UPPER(FUS_CITY) AS CITY_NAME,FUS_ID AS CITY_ID FROM FUS_CITY_STATE_REGION ORDER BY FUS_CITY";

		$getAllCity =  DB::ExecuteQuery($query);
		return  $getAllCity;
	}

	public function getAllStateName(){
		// GET STATE NAME
		//$query = "select STATE_NAME from CPM_STATE_MASTER@link2CPM";
		$query = "select STATE_NAME from CPM.CPM_STATE_MASTER";
		$getAllCity =  DB::ExecuteQuery($query);
		return  $getAllCity;
	}

	public function getRegionId($regionName = null){
		// GET REGION NAME
		if($regionName == null) return false;
		//$query = "select REGION_ID FROM CPM_REGION_MASTER@link2CPM WHERE REGION_NAME LIKE '".$regionName."%'";
		$query = "select REGION_ID FROM CPM.CPM_REGION_MASTER WHERE REGION_NAME LIKE '".$regionName."%'";
		$getRegionId =  DB::ExecuteQuery($query);

		return $getRegionId;

	}

	// Saranya

	public function getStates(){
		// GET STATE  NAME
		//if($regionId == null) return false;
		//$query = "select STATE_NAME,STATE_ID,REGION_ID from CPM_STATE_MASTER@LINK2CPM";

		//$query = "select A.STATE_NAME,A.STATE_ID,B.REGION_ID,B.REGION_NAME from CPM_STATE_MASTER@LINK2CPM A,CPM_REGION_MASTER@LINK2CPM B where A.REGION_ID=B.REGION_ID order by STATE_NAME ASC";
		$query = "select A.STATE_NAME,A.STATE_ID,B.REGION_ID,B.REGION_NAME from CPM.CPM_STATE_MASTER A,CPM.CPM_REGION_MASTER B where A.REGION_ID=B.REGION_ID order by STATE_NAME ASC";
		$getState =  DB::ExecuteQuery($query);
		return  $getState;
	}

	 /* public function getNodes($arrstateid){
		// GET STATE  NAME

		if($arrstateid == null) return false;	 
		//$query = "SELECT CPM_STATE.STATE_NAME,CPM_STATE.STATE_ID FROM CPM_NODE_MASTER@LINK2CPM NODE JOIN CPM_POP_MASTER@LINK2CPM POP ON NODE.NODE_ID=POP.NODE_ID JOIN CPM_POP_TYPE_MASTER@LINK2CPM TYPE ON POP.POP_TYPE_ID=TYPE.POP_TYPE_ID JOIN CPM_CITY_MASTER@LINK2CPM CPM_CITY ON NODE.CITY_ID = CPM_CITY.CITY_ID JOIN CPM_STATE_MASTER@LINK2CPM CPM_STATE ON CPM_STATE.STATE_ID = CPM_CITY.STATE_ID WHERE POP.POP_TYPE_ID NOT IN('247') AND DECOMMISION_DT IS NULL AND CPM_CITY.STATE_ID = '".$arrstateid."' ORDER BY NODE_NAME";

		$query = "SELECT CPM_STATE.STATE_NAME,CPM_STATE.STATE_ID FROM CPM.CPM_NODE_MASTER NODE JOIN CPM.CPM_POP_MASTER POP ON NODE.NODE_ID=POP.NODE_ID JOIN CPM.CPM_POP_TYPE_MASTER TYPE ON POP.POP_TYPE_ID=TYPE.POP_TYPE_ID JOIN CPM.CPM_CITY_MASTER CPM_CITY ON NODE.CITY_ID = CPM_CITY.CITY_ID JOIN CPM.CPM_STATE_MASTER CPM_STATE ON CPM_STATE.STATE_ID = CPM_CITY.STATE_ID WHERE POP.POP_TYPE_ID NOT IN('247') AND DECOMMISION_DT IS NULL AND CPM_CITY.STATE_ID = '".$arrstateid."' ORDER BY NODE_NAME";

		$getState =  DB::ExecuteQuery($query);
		return  $getState;
	}  */

	public function getNodes($arrstateid){
		// GET STATE  NAME

		if($arrstateid == null) return false;	 

		$query = "SELECT 
					CPM_STATE.STATE_NAME,CPM_STATE.STATE_ID 
				FROM 
					CPM.CPM_NODE_MASTER NODE JOIN CPM.CPM_POP_MASTER POP ON NODE.NODE_ID=POP.NODE_ID 
					JOIN CPM.CPM_POP_TYPE_MASTER TYPE ON POP.POP_TYPE_ID=TYPE.POP_TYPE_ID 
					JOIN CPM.CPM_CITY_MASTER CPM_CITY ON NODE.CITY_ID = CPM_CITY.CITY_ID 
					JOIN CPM.CPM_STATE_MASTER CPM_STATE ON CPM_STATE.STATE_ID = CPM_CITY.STATE_ID
				WHERE 
					POP.POP_TYPE_ID IN('1','3','4','5') AND DECOMMISION_DT IS NULL AND CPM_CITY.STATE_ID = '".$arrstateid."' ORDER BY NODE_NAME";

		$getState =  DB::ExecuteQuery($query);
		return  $getState;
	} 
	
	public function getBase($selStateName =null){
		// GET STATE  NAME
		if($selStateName == null){
			$query = "SELECT NODE.NODE_ID,NODE_NAME FROM CPM.CPM_NODE_MASTER NODE JOIN CPM.CPM_POP_MASTER POP ON NODE.NODE_ID=POP.NODE_ID JOIN CPM.CPM_POP_TYPE_MASTER TYPE ON POP.POP_TYPE_ID=TYPE.POP_TYPE_ID JOIN CPM.CPM_CITY_MASTER CPM_CITY ON NODE.CITY_ID = CPM_CITY.CITY_ID WHERE POP.POP_TYPE_ID NOT IN('247') AND DECOMMISION_DT IS NULL ORDER BY NODE_NAME ASC";
		}else{
			$query = "SELECT NODE.NODE_ID,NODE_NAME FROM CPM.CPM_NODE_MASTER NODE JOIN CPM.CPM_POP_MASTER POP ON NODE.NODE_ID=POP.NODE_ID JOIN CPM.CPM_POP_TYPE_MASTER TYPE ON POP.POP_TYPE_ID=TYPE.POP_TYPE_ID JOIN CPM.CPM_CITY_MASTER CPM_CITY ON NODE.CITY_ID = CPM_CITY.CITY_ID WHERE POP.POP_TYPE_ID NOT IN('247') AND DECOMMISION_DT IS NULL AND CPM_CITY.STATE_ID = '".$selStateName."' ORDER BY NODE_NAME ASC";
		} 
		//$query = "SELECT NODE.NODE_ID,NODE_NAME FROM CPM_NODE_MASTER@LINK2CPM NODE JOIN CPM_POP_MASTER@LINK2CPM POP ON NODE.NODE_ID=POP.NODE_ID JOIN CPM_POP_TYPE_MASTER@LINK2CPM TYPE ON POP.POP_TYPE_ID=TYPE.POP_TYPE_ID JOIN CPM_CITY_MASTER@LINK2CPM CPM_CITY ON NODE.CITY_ID = CPM_CITY.CITY_ID WHERE POP.POP_TYPE_ID NOT IN('247') AND DECOMMISION_DT IS NULL AND CPM_CITY.STATE_ID = '".$selStateName."' ORDER BY NODE_NAME ASC";

		
		$getState =  DB::ExecuteQuery($query);
		return  $getState;
	}

	public function getAddress($selStateName =null,$selNodeName=null){
		// GET STATE  NAME
		if($selStateName == null){
			$query = "SELECT ADDRESS1,ADDRESS2,ADDRESS3 FROM CPM.CPM_NODE_MASTER NODE JOIN CPM.CPM_POP_MASTER POP ON NODE.NODE_ID=POP.NODE_ID JOIN CPM.CPM_POP_TYPE_MASTER TYPE ON POP.POP_TYPE_ID=TYPE.POP_TYPE_ID JOIN CPM.CPM_CITY_MASTER CPM_CITY ON NODE.CITY_ID = CPM_CITY.CITY_ID WHERE POP.POP_TYPE_ID NOT IN('247') AND DECOMMISION_DT IS NULL AND POP.NODE_ID= '".$selNodeName."' ORDER BY NODE_NAME";
		}else{
			$query = "SELECT ADDRESS1,ADDRESS2,ADDRESS3 FROM CPM.CPM_NODE_MASTER NODE JOIN CPM.CPM_POP_MASTER POP ON NODE.NODE_ID=POP.NODE_ID JOIN CPM.CPM_POP_TYPE_MASTER TYPE ON POP.POP_TYPE_ID=TYPE.POP_TYPE_ID JOIN CPM.CPM_CITY_MASTER CPM_CITY ON NODE.CITY_ID = CPM_CITY.CITY_ID WHERE POP.POP_TYPE_ID NOT IN('247') AND DECOMMISION_DT IS NULL AND CPM_CITY.STATE_ID = '".$selStateName."' AND POP.NODE_ID= '".$selNodeName."' ORDER BY NODE_NAME";
		};
		//echo $query;
		$getState =  DB::ExecuteQuery($query);
		return  $getState;
	}

	public function getFacility($node =null){
		// GET STATE  NAME
		if($node == null) return false;
		//$query = "select FACILITYID from CPM_POP_MASTER@LINK2CPM where NODE_ID='".$node."'";
		$query = "select FACILITYID from CPM.CPM_POP_MASTER where NODE_ID='".$node."'";
		$getState =  DB::ExecuteQuery($query);
		return  $getState;
	}

	public function getCity(){			
		//$query = "select CITY_ID,CITY_NAME from CPM_CITY_MASTER@link2CPM order by CITY_NAME ASC";
		$query = "select CITY_ID,CITY_NAME from CPM.CPM_CITY_MASTER order by CITY_NAME ASC";
		$getCity =  DB::ExecuteQuery($query);
		return  $getCity;
	}
	public function getRegionbyCity($city=null){		
		//$query = "select C.REGION_ID,C.REGION_NAME FROM CPM_CITY_MASTER@link2CPM A,CPM_STATE_MASTER@link2CPM B,CPM_REGION_MASTER@LINK2CPM C where A.STATE_ID=B.STATE_ID and B.REGION_ID=C.REGION_ID and A.CITY_NAME='".$city."'";
		$query = "select C.REGION_ID,C.REGION_NAME FROM CPM.CPM_CITY_MASTER A,CPM.CPM_STATE_MASTER B,
		CPM.CPM_REGION_MASTER C where A.STATE_ID=B.STATE_ID and B.REGION_ID=C.REGION_ID and A.CITY_NAME='".$city."'";
		$getCityRegion =  DB::ExecuteQuery($query);		
		return  $getCityRegion[0]['REGION_NAME'];
	}

	public function getNcgAddressLeased($popName =null){	
		// GET STATE  NAME
		if($popName == null) return false;
		/*$query = "SELECT ADDRESS1,ADDRESS2,ADDRESS3 FROM CPM_NODE_MASTER@LINK2CPM NODE JOIN CPM_POP_MASTER@LINK2CPM POP ON NODE.NODE_ID=POP.NODE_ID JOIN 
CPM_POP_TYPE_MASTER@LINK2CPM TYPE ON POP.POP_TYPE_ID=TYPE.POP_TYPE_ID JOIN CPM_CITY_MASTER@LINK2CPM CPM_CITY ON NODE.CITY_ID = CPM_CITY.CITY_ID
WHERE POP.POP_TYPE_ID=4 AND DECOMMISION_DT IS NULL AND CPM_CITY.CITY_NAME = '".$popName."'";	*/
$query = "SELECT ADDRESS1,ADDRESS2,ADDRESS3 FROM CPM.CPM_NODE_MASTER NODE JOIN CPM.CPM_POP_MASTER POP ON NODE.NODE_ID=POP.NODE_ID JOIN 
CPM.CPM_POP_TYPE_MASTER TYPE ON POP.POP_TYPE_ID=TYPE.POP_TYPE_ID JOIN CPM.CPM_CITY_MASTER CPM_CITY ON NODE.CITY_ID = CPM_CITY.CITY_ID
WHERE POP.POP_TYPE_ID=4 AND DECOMMISION_DT IS NULL AND CPM_CITY.CITY_NAME = '".$popName."'";		

		$getAdd =  DB::ExecuteQuery($query);	
		return  $getAdd;
	}
public function getNcgAddressFiber($popName =null,$popType=null){	
		// GET STATE  NAME	
		if(($popName == null) || ($popType=null)) return false;
		/*$query = "SELECT ADDRESS1,ADDRESS2,ADDRESS3 FROM CPM_NODE_MASTER@LINK2CPM NODE JOIN CPM_POP_MASTER@LINK2CPM POP ON NODE.NODE_ID=POP.NODE_ID JOIN 
CPM_POP_TYPE_MASTER@LINK2CPM TYPE ON POP.POP_TYPE_ID=TYPE.POP_TYPE_ID JOIN CPM_CITY_MASTER@LINK2CPM CPM_CITY ON NODE.CITY_ID = CPM_CITY.CITY_ID
WHERE DECOMMISION_DT IS NULL AND CPM_CITY.CITY_NAME = '".$popName."' AND TYPE.POP_TYPE_NAME='".$popType."'";	*/
		$query = "SELECT ADDRESS1,ADDRESS2,ADDRESS3 FROM CPM.CPM_NODE_MASTER NODE JOIN CPM.CPM_POP_MASTER POP ON NODE.NODE_ID=POP.NODE_ID JOIN 
CPM.CPM_POP_TYPE_MASTER TYPE ON POP.POP_TYPE_ID=TYPE.POP_TYPE_ID JOIN CPM.CPM_CITY_MASTER CPM_CITY ON NODE.CITY_ID = CPM_CITY.CITY_ID
WHERE DECOMMISION_DT IS NULL AND CPM_CITY.CITY_NAME = '".$popName."' AND TYPE.POP_TYPE_NAME='".$popType."'";		
		$getAdd =  DB::ExecuteQuery($query);	
		return  $getAdd;
	}

	// Common file upload
	function commonFile($cusName=null){
		//$query = "select B.CUSTOMER_NAME,B.CITY,B.CUSTOMER_ADDRESS,A.* from FUS_COMMON_UPLOAD_FILE A,FUS_LINK_CONNECTIVITY B where B.LINK_ID=A.FCUF_LINK_ID AND B.ACTIVITY='New-Link' AND B.CUSTOMER_NAME LIKE '".strtoupper($cusName)."%'";	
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
		//print_pre($viewfiles);exit;
		return $viewfiles;
	}
	/*function viewBidSalesMgmt($fileid=null){
		$query = "select FBSM_FILE_NAME from FUS_BID_SALES_MGMT where FBSM_ID = '".$fileid."'";		
		$viewfiles =  DB::ExecuteQuery($query);
		//print_pre($viewfiles);exit;
		return $viewfiles;
	}*/
	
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

	public function ExecuteNonQuery($query)
	{
		return DB::ExecuteNonQuery($query);
	}

	public function ExcecuteSP($query,$in_var,$out_var)
	{
		return DB::ExcecuteSP($query,$in_var,$out_var);
	}
	public function CreateNewSP($query)
	{
		return DB::CreateNewSP($query);
	}

	public function OracleProcedure($proc,$inputArray)
	{ //echo "1";
		return DB::OracleProcedure($proc,$inputArray);
	}

	public function OracleFunction($func)
	{ 
		return DB::OracleFunction($func);
	}

	public function LoadByBasName($pop_id=null)
	{
		//$query = "SELECT NODE_NAME,POP_TYPE_NAME,SLO_CLASS FROM CPM_NODE_MASTER NODE JOIN CPM_POP_MASTER POP ON NODE.NODE_ID=POP.NODE_ID JOIN CPM_POP_TYPE_MASTER TYPE ON POP.POP_TYPE_ID=TYPE.POP_TYPE_ID WHERE POP_TYPE_ID IN('1','3','4','5') AND DECOMMISION_DT IS NULL ORDER BY NODE_NAME";
		if($pop_id == null){
			$query = "SELECT NODE.NODE_ID,NODE_NAME,POP_TYPE_NAME FROM CPM.CPM_NODE_MASTER NODE JOIN CPM.CPM_POP_MASTER POP ON NODE.NODE_ID=POP.NODE_ID JOIN  CPM.CPM_POP_TYPE_MASTER TYPE ON POP.POP_TYPE_ID=TYPE.POP_TYPE_ID WHERE POP_TYPE_NAME ='Basestation' ORDER BY NODE_NAME";
		}else{
			$query = "SELECT NODE.NODE_ID,NODE_NAME,POP_TYPE_NAME FROM CPM.CPM_NODE_MASTER NODE JOIN CPM.CPM_POP_MASTER POP ON NODE.NODE_ID=POP.NODE_ID JOIN  CPM.CPM_POP_TYPE_MASTER TYPE ON POP.POP_TYPE_ID=TYPE.POP_TYPE_ID WHERE POP_TYPE_NAME ='Basestation' AND NODE.NODE_ID ='".$pop_id."' ORDER BY NODE_NAME ";
		}
		
		return DB::ExecuteQuery($query);
	}

	/*public function LoadByBasName($bstn_name)
	{
	$query = "SELECT NODE_NAME,POP_TYPE_NAME FROM CPM_NODE_MASTER@LINK2CPM NODE JOIN CPM_POP_MASTER@LINK2CPM POP ON NODE.NODE_ID=POP.NODE_ID JOIN  CPM_POP_TYPE_MASTER@LINK2CPM TYPE ON POP.POP_TYPE_ID=TYPE.POP_TYPE_ID WHERE POP_TYPE_NAME ='Basestation' AND NODE_NAME = '".$bstn_name."%'";
	return DB::ExecuteQuery($query);
	} */

	

	public function LoadByPopClass()
	{
		//$query = "SELECT distinct SLO_CLASS FROM CPM_NODE_MASTER@LINK2CPM NODE JOIN CPM_POP_MASTER@LINK2CPM POP ON NODE.NODE_ID=POP.NODE_ID JOIN CPM_POP_TYPE_MASTER@LINK2CPM TYPE ON POP.POP_TYPE_ID=TYPE.POP_TYPE_ID WHERE POP_TYPE_NAME ='POP' ORDER BY SLO_CLASS";
		$query = "SELECT distinct SLO_CLASS FROM CPM.CPM_NODE_MASTER NODE JOIN CPM.CPM_POP_MASTER POP ON NODE.NODE_ID=POP.NODE_ID JOIN CPM.CPM_POP_TYPE_MASTER TYPE ON POP.POP_TYPE_ID=TYPE.POP_TYPE_ID WHERE POP_TYPE_NAME ='POP' ORDER BY SLO_CLASS";
		return DB::ExecuteQuery($query);
	}

	public function LoadByCity()
	{
		//$query = "SELECT CITY_ID, CITY_CODE, CITY_NAME FROM cpm_city_master@link2cpm ORDER BY CITY_NAME";
		$query = "SELECT CITY_ID, CITY_CODE, CITY_NAME FROM cpm.cpm_city_master ORDER BY CITY_NAME";
		return DB::ExecuteQuery($query);
	}

	public function LoadByUsrCity($usrName)
	{
		if($usrName !='')
		{
			//$query = "SELECT a.FMGM_ID, b.FUA_LOGINNAME, c.CITY_NAME FROM FUS_MOD_GRP_MAPPING a, FUS_USER_APPMASTER b, cpm_city_master@link2cpm c WHERE a.FUCM_USER_ID=b.FUA_USERID AND a.FUCM_CITY_CODE=c.CITY_CODE AND a.FUCM_STATUS ='Y' AND b.FUA_STATUS='Y' AND b.FUA_LOGINNAME LIKE '".strtolower($usrName)."%' ORDER BY FUA_LOGINNAME";
			$query = "SELECT a.FMGM_ID, b.FUA_LOGINNAME, c.CITY_NAME FROM FUS_MOD_GRP_MAPPING a, FUS_USER_APPMASTER b, cpm.cpm_city_master c WHERE a.FUCM_USER_ID=b.FUA_USERID AND a.FUCM_CITY_CODE=c.CITY_CODE AND a.FUCM_STATUS ='Y' AND b.FUA_STATUS='Y' AND b.FUA_LOGINNAME LIKE '".strtolower($usrName)."%' ORDER BY FUA_LOGINNAME";
		}
		else
		{
			//$query = "SELECT a.FMGM_ID, b.FUA_LOGINNAME, c.CITY_NAME FROM FUS_MOD_GRP_MAPPING a, FUS_USER_APPMASTER b, cpm_city_master@link2cpm c WHERE a.FUCM_USER_ID=b.FUA_USERID AND a.FUCM_CITY_CODE=c.CITY_CODE AND a.FUCM_STATUS ='Y' AND b.FUA_STATUS='Y' ORDER BY FUA_LOGINNAME";
			$query = "SELECT a.FMGM_ID, b.FUA_LOGINNAME, c.CITY_NAME FROM FUS_MOD_GRP_MAPPING a, FUS_USER_APPMASTER b, cpm.cpm_city_master c WHERE a.FUCM_USER_ID=b.FUA_USERID AND a.FUCM_CITY_CODE=c.CITY_CODE AND a.FUCM_STATUS ='Y' AND b.FUA_STATUS='Y' ORDER BY FUA_LOGINNAME";
		}
		return DB::ExecuteQuery($query);
	}

	public function LoadByStateReg($cid)
	{
		$query = "SELECT a.CITY_NAME, a.STATE_ID, b.STATE_NAME, c.REGION_ID, c.REGION_NAME FROM cpm.cpm_city_master a, cpm.cpm_state_master b, cpm.cpm_region_master c WHERE a.STATE_ID=b.STATE_ID AND b.REGION_ID=c.REGION_ID AND a.CITY_ID='".$cid."'";
		return DB::ExecuteQuery($query);
	}
	
	public function sifyOffnet($off_id)
	{
		if($off_id == 1){
			
		$query = "select BCP_USER_ID,BCP_COMP_NAME,BCP_BSO_TYPE_LMT,BCP_CNT_EMAIL,BCP_PORTAL_USED,BCP_BSO_TYPE_WIRELESS,BCP_VENDOR_CODE from BCP_COMP_PROFILE  where BCP_USER_TYPE = 'vendor' AND BCP_STATUS = '0' AND BCP_BSO_TYPE_WIRELESS = 'Yes'";
		
		}else{
		$query = "select BCP_USER_ID,BCP_COMP_NAME,BCP_BSO_TYPE_LMT,BCP_CNT_EMAIL,BCP_PORTAL_USED,BCP_BSO_TYPE_WIRELESS,BCP_VENDOR_CODE from BCP_COMP_PROFILE  where BCP_USER_TYPE = 'vendor' AND BCP_STATUS = '0' AND BCP_BSO_TYPE_LMT = 'Yes'";
		}
		return DB::ExecuteQuery($query);
	}
	
	
	public function sifyOffVendor($vendor_code)
	{ 
		$query = "SELECT BCP_USER_ID,BCP_COMP_NAME,BCP_BSO_TYPE_LMT,BCP_CNT_EMAIL,BCP_PORTAL_USED,BCP_BSO_TYPE_WIRELESS,BCP_VENDOR_CODE FROM BCP_COMP_PROFILE where BCP_USER_TYPE = 'vendor' AND BCP_STATUS = '0' AND BCP_VENDOR_CODE = '".$vendor_code."'";
		return DB::ExecuteQuery($query);
	}

	public function getCount($tablename,$primaryKey)
	{ 
		$query = "SELECT count(*) AS CNT FROM ".$tablename." where ".$primaryKey;
		//echo $query ;
		return DB::ExecuteQuery($query);
	}

	public function deleteRow($tablename,$primaryKey)
	{ 
		$query = "DELETE FROM ".$tablename." where ".$primaryKey;
		//echo $query ;
		return DB::ExecuteQuery($query);
	}

	public function getServiceProvider(){
		
		$query = "select FSP_ID,FSP_SPROVIDER_NAME from FUS_SERVICE_PROVIDER WHERE FSP_STATUS = 'Y'";
		//echo $query ;
		return DB::ExecuteQuery($query);  
	}

	// Dynamic Fetching of vendor name
	public function getVendorName($tbl=null, $col=null, $fciId=null){ 
		
		$cond	=	$fld	=	'';
		$selres =	array();

		if($tbl==null || $col==null || $fciId==null){
			return false;
		}else{
			if($tbl!=null && $col!=null && $fciId!=null){
				$selquery	= "select $col from $tbl WHERE FCI_ID='".$fciId."'";
				//echo $selquery."<br/>" ;
				$selres		= DB::ExecuteQuery($selquery);
								
				$fld =	trim($selres[0][$col]);
				if(count($selres)>0 && $fld!=''){
				
					if (is_numeric($fld)) {
						$cond = " AND FSP_ID=$fld";	
					} else {					
						$cond = " AND FSP_SPROVIDER_NAME='$fld'";
					}
					
					$query = "select FSP_ABBREVIATION,FSP_SPROVIDER_NAME,FSP_CITY,FSP_ADDRESS1,FSP_ADDRESS2,FSP_ADDRESS3,FSP_PINCODE,FSP_STATE from FUS_SERVICE_PROVIDER WHERE FSP_STATUS = 'Y'$cond";
					//echo $query."<br/>" ;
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

				$query	="SELECT
							DISTINCT(A.FUA_LOGINNAME) 
						  FROM 
							FUS_USER_APPMASTER A, FUS_GRP_MOD_USERMAPPING B 
						  WHERE 
							A.FUA_USERID=B.FGMU_USER_ID AND B.FGMU_STATUS='Y' AND B.FGMU_GROUP_ID='".$group_id."' AND B.FGMU_MODULE_ID='".$module_id."' AND A.FUA_REGION='".$region_id."'";
			}else{
				
				//RSDM

				$query	="SELECT
							DISTINCT(A.FUA_LOGINNAME) 
						  FROM 
							FUS_USER_APPMASTER A, FUS_GRP_MOD_USERMAPPING B, FUS_REGIONAL_MANAGER C
						  WHERE 
							A.FUA_USERID=B.FGMU_USER_ID AND A.FUA_USERID = C.FRM_REGN_MANAGER_NAME AND B.FGMU_STATUS='Y' AND C.FRM_RM_TYPE='RSDE' AND B.FGMU_GROUP_ID='49' AND B.FGMU_MODULE_ID='24' AND C.FRM_REGION_NAME='".$region_id."'";
			}
			
			return DB::ExecuteQuery($query);
		}
		
		/*$query	=	"SELECT 
						DISTINCT(FUA_LOGINNAME)
					FROM 
						FUS_GROUP_MASTER A, FUS_GRP_MOD_USERMAPPING B, FUS_USER_APPMASTER C
					WHERE 
						A.FGM_GID = B.FGMU_GROUP_ID AND B.FGMU_USER_ID = C.FUA_USERID AND A.FGM_GSTATUS ='Y' AND B.FGMU_STATUS = 'Y'
						AND C.FUA_REGION='".$region_id."' AND A.FGM_GNAME='".$group_name."'";	*/
		
	}

	public function getNearestPopId($pin){
		$query	= "select cpm.cpm_getnearestpop('".$pin."') as POP_ID from dual";
		return DB::ExecuteQuery($query);
	}

	/* public function LoadByPopName($pop_id)
	{
		if($pop_id != null){
		$query = "SELECT NODE.NODE_ID,CITY_ID,NODE_NAME,ADDRESS1,ADDRESS2,ADDRESS3,PINCODE FROM CPM_NODE_MASTER@LINK2CPM NODE JOIN CPM_POP_MASTER@LINK2CPM POP ON NODE.NODE_ID=POP.NODE_ID JOIN CPM_POP_TYPE_MASTER@LINK2CPM TYPE ON POP.POP_TYPE_ID=TYPE.POP_TYPE_ID WHERE POP_TYPE_NAME ='POP' AND NODE.NODE_ID ='".$pop_id."'";	
		}
		//echo $query;
		return DB::ExecuteQuery($query);
	} */

	 public function LoadByPopName($pop_id=null)
	{
		if($pop_id == null){
		$query = "SELECT NODE.NODE_ID,NODE_NAME,POP_TYPE_NAME,SLO_CLASS FROM CPM.CPM_NODE_MASTER NODE JOIN CPM.CPM_POP_MASTER POP ON NODE.NODE_ID=POP.NODE_ID JOIN CPM.CPM_POP_TYPE_MASTER TYPE ON POP.POP_TYPE_ID=TYPE.POP_TYPE_ID WHERE POP_TYPE_NAME ='POP' ORDER BY NODE_NAME";
		//$query = "SELECT NODE.NODE_ID,NODE_NAME,POP_TYPE_NAME,SLO_CLASS FROM CPM_NODE_MASTER NODE JOIN CPM_POP_MASTER POP ON NODE.NODE_ID=POP.NODE_ID JOIN  CPM_POP_TYPE_MASTER TYPE ON POP.POP_TYPE_ID=TYPE.POP_TYPE_ID WHERE POP_TYPE_NAME ='POP' ORDER BY NODE_NAME";
		}else {
		$query = "SELECT NODE.NODE_ID,CITY_ID,NODE_NAME,ADDRESS1,ADDRESS2,ADDRESS3,PINCODE FROM CPM.CPM_NODE_MASTER NODE JOIN CPM.CPM_POP_MASTER POP ON NODE.NODE_ID=POP.NODE_ID JOIN  CPM.CPM_POP_TYPE_MASTER TYPE ON POP.POP_TYPE_ID=TYPE.POP_TYPE_ID WHERE POP_TYPE_NAME ='POP' AND NODE.NODE_ID ='".$pop_id."'";	
		//$query = "SELECT NODE.NODE_ID,CITY_ID,NODE_NAME,ADDRESS1,ADDRESS2,ADDRESS3,PINCODE FROM CPM_NODE_MASTER NODE JOIN CPM_POP_MASTER POP ON NODE.NODE_ID=POP.NODE_ID JOIN  CPM_POP_TYPE_MASTER TYPE ON POP.POP_TYPE_ID=TYPE.POP_TYPE_ID WHERE POP_TYPE_NAME ='POP' AND NODE.NODE_ID ='".$pop_id."'";
		}
		//echo $query;
		return DB::ExecuteQuery($query);
	}  

	public function getServiceProviderDetails($spNAME){
		
		$query = "select FSP_ID,FSP_SPROVIDER_NAME,FSP_ABBREVIATTION,FSP_CITY,FSP_ADDRESS,FSP_PHONE_NO from FUS_SERVICE_PROVIDER WHERE FSP_STATUS = 'Y' AND FSP_SPROVIDER_NAME='".$spNAME."'";
		//echo $query ;
		return DB::ExecuteQuery($query);  
	}


	/* public function partnerCityList(){
		// GET ALL CITY NAME
		$cityList = array();
		$query = "select UPPER(FUS_CITY) AS CITY_NAME,FUS_ID AS CITY_ID FROM FUS_CITY_STATE_REGION ORDER BY FUS_CITY";

		$getAllCity =  DB::ExecuteQuery($query);

		foreach($getAllCity as $ind => $val){
			$cityList[$ind]			=	$getAllCity[$ind]["CITY_NAME"];
		}

		return  $cityList; 
	} */

	public static function partnerCityList()
	{
		$conn = DB::OpenConnection();

		$query = "select UPPER(FUS_CITY) AS CITY_NAME,FUS_ID AS CITY_ID FROM FUS_CITY_STATE_REGION ORDER BY FUS_CITY ASC";

		$parse_st	=	ociparse($conn,$query);
		$query_exec	=	ociexecute($parse_st);

		$resultset=array();
		while(ocifetchinto($parse_st,$row,OCI_ASSOC)){
			//$resultset[$row["CITY_ID"]]= $row["CITY_NAME"];
			$resultset[]= $row["CITY_NAME"];
		}
		
		oci_close($conn);
		return $resultset;

	}

	public function GetTempSequenceValue($tbl)
	{


		$query = "SELECT ".$tbl."_SEQ.NEXTVAL FROM DUAL";

		$result =  DB::ExecuteQuery($query);
	
		//print_r($result);

		return trim($result[0]['NEXTVAL']);


	}
}
?>