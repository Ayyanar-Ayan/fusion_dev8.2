<?php

############################################################################
# ORGANIZATION : SIFY TECHNOLOGIES LIMITED
# DEVELOPED BY : Manikandan
# DATE         : 18-05-2016
# DESCRIPTION  : FUS_CPQ_FEAS_SEL
############################################################################
include_once(ROOTPATH . 'db/oracledbobject.class.php');

class FUS_CPQ_FEAS_SEL extends DBObject {
    var $FCFS_ID;
    var $FEASIBILITY_ID;
    var $OPPORTUNITY_ID;
    var $ADDRESS1;
    var $ADDRESS2;
    var $ADDRESS3;
    var $CITY;
    var $BANDWIDTH;
    var $INTERFACE;
    var $ACTIVITY;
    var $WSG_TOWER_HEIGHT;
    var $WSG_TOWER_TYPE;
    var $WSG_TOWER_MODEL;
    var $WSG_FIBRE_LENGTH;
    var $FIBRE_TOTAL_KM;
    var $FIBRE_TOTAL_OPEX;
    var $FIBRE_TOTAL_CAPEX;
    var $LL_BSO;
    var $LL_TOTAL_OTC;
    var $LL_TOTAL_ARC;
    var $SITECODE;
    var $CREATED_BY;
    var $CREATED_ON;
    var $MODIFIED_BY;
    var $MODIFIED_ON;
    var $STATUS;
    var $PIN;
    var $LASTMILE;
    var $LINK_TYPE_PRI;
    var $LINK_TYPE_SEC;
    var $LINK_TYPE_TERR;
    var $HASH_KEY;
    var $PARTY_NUMBER;
    var $BATCH_ID;
    var $PORT_BW;
    var $LOCAL_BW;
    var $LOCAL_BANDWIDTH;
    var $IS_VAS;
    var $VAS_TYPE;
    var $PRI_LINK_ID;
    var $PARTY_ID;
    var $SHIP_TO_ID;
    var $BILL_TO_ID;
    var $BILL_ADDR1;
    var $BILL_ADDR2;
    var $BILL_ADDR3;
    var $BILL_CITY;
    var $BILL_PIN;
    var $BILL_SITE_CODE;
    var $DC_MODEL;
    var $DC_LOCATION;
    var $FEAS_BUCKET;
    var $BDM_STATUS;
	var $TYPE;
	var $SDWAN_REF_ID;
	var $FEAS_OPT_LASTMAIL;
	var $OPPORTUNITY_NO;
    var $BSO_NAME;
	
	
    function FUS_CPQ_FEAS_SEL($FCFS_ID = null) {

        parent::DBObject("FUS_CPQ_FEAS_SEL", array("FCFS_ID"));
        $result = array();
        if (null != $FCFS_ID) {
            $this->FCFS_ID = $FCFS_ID;
            $result = $this->Load($this->FCFS_ID);
        }
        return $result;
    }

    function Load($FCFS_ID) {
        if ($loadedcbcusers = $this->LoadByPK(array($FCFS_ID))) {
            $this->SetValuesToMembers($loadedcbcusers[0]);
            return true;
        } else {
            return false;
        }
    } 
    function Insert() {

        $this->SetAllTableFields();
        $insertedId = 0;

        $success = $this->InsertRecord($this->getValuesArray(), $insertedId);

        return $success;
    }

    function Update($valuesArray = null) {
        $this->SetAllTableFields();
        if (null == $valuesArray)
            $valuesArray = $this->GetValuesFromFields();

        $result = $this->UpdateByPK(array($this->FCFS_ID), $valuesArray, $rowsUpdated);

        if (!$result)
            return false;

        $this->Load($this->FCFS_ID);

        return $result;
    }

    function Delete($FCFS_ID = null) {
        if (null != $FCFS_ID) {
            $result = $this->DeleteByPK(array($FCFS_ID), $rowsDeleted);


            if (!$result)
                return false;
            return $result;
        }
    }

    function SetValuesToMembers($fieldValuePair) {
        foreach ($fieldValuePair as $key => $value) {
            if (isset($value)) {
                $this->$key = $value;
            }
        }
    }

    /*
     * Function added by Johnson for getting the values and excepting the null value
     */

    private function getValuesArray() {
        $val_array = array();
        foreach ($this->fieldsArray as $fields) {
            if (isset($this->$fields)) {
                $val_array[$fields] = $this->$fields;
            }
        }
        if (count($val_array) > 0) {
            $val_array = array('FCFS_ID' => $this->GetSequenceValue()) + $val_array;
        }
        return $val_array;
    }
    function SetAllTableFields() {
        if (null == $this->fieldsArray) {
            $this->fieldsArray = array(
                "FCFS_ID",
                "FEASIBILITY_ID",
                "OPPORTUNITY_ID",
                "ADDRESS1",
                "ADDRESS2",
                "ADDRESS3",
                "CITY",
                "BANDWIDTH",
                "INTERFACE",
                "ACTIVITY",
                "WSG_TOWER_HEIGHT",
                "WSG_TOWER_TYPE",
                "WSG_TOWER_MODEL",
                "WSG_FIBRE_LENGTH",
                "FIBRE_TOTAL_KM",
                "FIBRE_TOTAL_OPEX",
                "FIBRE_TOTAL_CAPEX",
                "LL_BSO",
                "LL_TOTAL_OTC",
                "LL_TOTAL_ARC",
                "SITECODE",
                "CREATED_BY",
                "CREATED_ON",
                "MODIFIED_BY",
                "MODIFIED_ON",
                "STATUS",
                "PIN",
                "LASTMILE",
                "LINK_TYPE_PRI",
                "LINK_TYPE_SEC",
                "LINK_TYPE_TERR",
                "HASH_KEY",
                "PARTY_NUMBER",
                "BATCH_ID",
                "PORT_BW",
                "LOCAL_BW",
                "LOCAL_BANDWIDTH",
                "IS_VAS",
                "VAS_TYPE",
                "PRI_LINK_ID",
                "PARTY_ID",
                "SHIP_TO_ID",
                "BILL_TO_ID",
                "BILL_ADDR1",
                "BILL_ADDR2",
                "BILL_ADDR3",
                "BILL_CITY",
                "BILL_PIN",
                "BILL_SITE_CODE",
                "DC_MODEL",
                "DC_LOCATION",
                "FEAS_BUCKET",
                "BDM_STATUS",
				"TYPE",
				"SDWAN_REF_ID",
				"FEAS_OPT_LASTMAIL",
				"OPPORTUNITY_NO",
                "BSO_NAME"
            );
        }
    }
    function SetMemberValues($fieldValuesArray) {
        if (!empty($fieldValuesArray) > 0) {
            foreach ($fieldValuesArray as $field => $value) {
                $this->$field = $value;
            }
        }
    }

}
