<?php
//echo "<h1>Temporarily down for Maitenance.</h1>";
//exit;
############################################################################
# ORGANIZATION : SIFY TECHNOLOGIES LIMITED
# DEVELOPED BY : Manikandan
# DATE         : Jul - 13TH 2016
# DESCRIPTION  : Batch Creation
# UPDATED BY   : Manikandan
# UPDATED ON   : 13-JUL-2016
#######################################
 
include_once("../common.php");
//CPQPAGE::$angularApp = 'RecordCtrl';
CPQPAGE::ShowHeader('CPQ - Customer Search Page');
CPQPAGE::Initialize();
$Data = isset($_REQUEST["data"])?  (base64_decode($_REQUEST["data"])):"";


$login_username = strtoupper($_SESSION['USER_SESSION']->UserLogin); 

$check_cops = DB::ExecuteQuery("select * from (SELECT distinct fu.user_name, fu.user_id,jrg.attribute1,jrg.attribute2,group_name,SUBSTR (group_name, 6) AS region
FROM apps.jtf_rs_groups_vl@fusion2sfa jrg,
apps.jtf_rs_group_members_vl@fusion2sfa jrgm,
apps.fnd_user@fusion2sfa fu
WHERE 1 = 1
-- AND fu.user_id = :1
AND TRUNC (NVL (fu.end_date, SYSDATE)) >= TRUNC (SYSDATE)
AND jrg.GROUP_ID = jrgm.GROUP_ID
AND jrgm.person_id = fu.employee_id
/*AND group_name LIKE 'COP%'*/
 AND ((group_name LIKE 'COP%') OR (group_name LIKE 'OPG-SALES%'))
) p 
where upper(p.user_name) = '$login_username'");

if(count($check_cops) != 0){
	$_SESSION['USER_SESSION']->copsTeam = true;
} else {
	$_SESSION['USER_SESSION']->copsTeam = false;
}

 ?>
<style>
    .err td:nth-last-child(-n+3) {
        border: 2px solid #F5A9A9!important;
    }
    .info{
        width: 300px;
        padding: 5px;
        border: 1px solid navy;
        margin: 2px;
        background-color: #606A74;
        color:#fff;
    }
    .selected{
        background-color: #E4F7BD;
    }
    .selected td{
        background-color: #E4F7BD !important;
    } 
</style>
<?php $MastType = array("Wall","Pole","Tripod","Tower"); 
$MasterHeight = array();
foreach($MastType as $mT)
{
    if($mT == "Wall"){$st = 1; $end = 5;}
    if($mT == "Pole"){$st = 1; $end = 8;}
    if($mT == "Tripod"){$st = 9; $end = 12;}
    if($mT == "Tower"){$st = 9; $end = 36;} 
    for($i = $st; $i <= $end; $i++)
    {		
        $MasterHeight[$mT][] = $i."";
		if($mT == "Tower"){  // prabu 29
			$i = ($i+2);
		}		
    }
}$data = array("MastType"=>$MastType,"MasterHeight"=>$MasterHeight); ?>
<script type="text/javascript" src="<?php echo LINK_PATH; ?>rws/js/batch_creation_new.js"></script>
<div ng-app="batch_app" class="" ng-controller="RecordCtrl" ng-init='MastType = <?php echo json_encode($MastType); ?>; MasterHeight= <?php echo json_encode($MasterHeight); ?>'>
    <div class="alert alert-danger alert-dismissible pull-right overAll absolute" style="display: none;" role="alert" >
        <button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">&times;</span></button>
        <strong>Error!</strong> <span class="err_msg"></span>
    </div>
    <div class="pull-left">
        <div class="nav-buttons">
            <h1 class="head-title"><i class="glyphicon glyphicon-tasks"></i> &nbsp;Batch Creation</h1> 
        </div>
    </div> 
    <div class="clearfix"></div>    
<!--    <hr>-->
    <div class="stepwizard " id="batch">
        <div class="stepwizard-row setup-panel">
            <div class="stepwizard-step">
                <a href="#step-1" type="button" class="btn btn-primary btn-radius customer"><i class="glyphicon glyphicon-user"></i> Customer <span class="hidden-sm hidden-xs">Selection</span></a>                 
            </div>
            <div class="stepwizard-step">
                <a href="#step-2" type="button" class="btn btn-default btn-radius" disabled="disabled"><i class="glyphicon glyphicon-blackboard"></i> Feasibility <span class="hidden-sm hidden-xs">Selection</span></a>                
            </div>
            <div class="stepwizard-step">
                <a href="#step-3" type="button" class="btn btn-default btn-radius" disabled="disabled"><i class="glyphicon glyphicon-tag"></i> Batch <span class="hidden-sm hidden-xs">List</span></a>                 
            </div>
        </div>
    </div>
    <div id="d"> 
        <br>
        <div class="row" ng-show="tabselection !=''">  
            <div class="col-md-12">
                <button type="button" class="btn btn-sm pull-right btn-danger" ng-if="tabselection=='customer' && !batchGen" ng-click="customerSection()"><i class="glyphicon glyphicon-search"></i> Modify Search</button>
                <button type="button" class="btn btn-sm pull-right btn-danger" ng-if="tabselection=='batchList'" ng-click="feasibilitySection()"><i class="glyphicon glyphicon-list"></i> Modify Selection</button>
                <h1 class="head-title"><i class="glyphicon glyphicon-user text-sify"></i> Customer:- <span class="cust_name">{{Customer.cust_name}}</span>({{Customer.party_no}})&nbsp; <span ng-if="Customer.is_partner =='Y'" class="text-info">(Partner)</span></h1>                 
            </div>
            <div class="col-md-12">
                <span class="text-sify bolder"><i class="glyphicon glyphicon-dashboard text-success"></i> Opportunity ID : {{Customer.oppo_id}}</span> &nbsp; &nbsp; 
                <span class="text-sify bolder"><span class="disName"><i class="glyphicon glyphicon-calendar text-success"></i> From:</span>&nbsp; {{Customer.feas_raised_from}}&nbsp; &nbsp; 
                <span class="disName">To:</span>&nbsp; <span class="feas_raised_to">{{Customer.feas_raised_to}}</span></span>
                <span class="batchID text-sify bolder" ng-if="BatchCount !=''">&nbsp;&nbsp;<i class="glyphicon glyphicon-tag text-success"></i> Batch Id: &nbsp;  {{BatchCount}}</span> 
            </div>
            
        </div>
        <div class="row setup-content" id="step-1">
            <div class="col-xs-12">
                <div class="col-md-6 table-responsive">
                    <br>
                    <br>
                    <form name="cpqCustForm" id="cpqCustForm" method="POST" ng-submit="AddUser()" >
                        <table align="center" cellpadding="0" cellspacing="0" border="0" width="100%">
                            <tr>
                                <th colspan="2" class="bolder text-center">Customer Search</th>
                            </tr>
                            <tr>
                                <td width="25%" valign="top">Customer Name<span class="req">*</span></td>
                                <td width="75%" valign="top">
                                    <input id="CUSTOMER_NAME_search" class=" form-control" type="text" name="cust_name" placeholder="Start typing Customer Name .." maxlength="15">
                                    <span class="text-warning hidden" id="not_found">Please enter at least characters of customer name</span>
                                </td>    
                            </tr> 
                            <tr>
                                <td width="25%" valign="top">Opportunity No<span class="req">*</span></td>
                                <td width="75%" valign="top">
                                    <select id="oppo_id" name="oppo_id" class="nostyle" style="width:400px;">
                                        <option value="">Select </option>
                                    </select>
                                </td>    
                            </tr> 
                            <tr>
                                <td width="25%" valign="top">Feasibility ID</td>
                                <td width="75%" valign="top">
                                <input id="feasib_id" class=" form-control" type="text" name="feasib_id" style="width:398px;">
								<span>(Ex: 2612210,2612212...)</span>
                                </td>    
                            </tr>
                            <tr>
                                <td width="25%" valign="top">Feasibility Raised On<span class="req">*</span></td>
                                <td width="75%" valign="top">&nbsp;From:&nbsp;
                                    <input class="datepicker" readonly="readonly" type="text" name="feas_raised_from" value="<?php echo date("d-M-y", strtotime("-90 days", time())); ?>">&nbsp;To:&nbsp;
                                    <input class="datepicker" readonly="readonly" type="text" name="feas_raised_to" value="<?php echo date("d-M-y", time()); ?>">
                                </td>
                            </tr>
							<tr>
								<td colspan="2" style="text-align: center;">
									<label><b>Note:</b> You can search active (last 90 days) feasibilities only.</center><br>
								</td>	
							</tr>
                            <tr>
                                <td colspan="2"><div class="form-group text-center">
                                        <button class="btn btn-sm" type="submit" id="submit_btn" name="submit" value="Submit">
                                            <i class="glyphicon glyphicon-ok"></i>&nbsp; Submit
                                        </button>
                                        <input type="hidden" name="Is_partner" id="is_partner">
                                        <input type="hidden" name="PARTY_NUMBER" id="party_no">
                                        <input type="hidden" name="hash_key" id="hash_key" value="{{hash_key}}">
                                        <input type="hidden" id="cust_name">
                                    </div>
                                </td>
                            </tr>
                        </table>
                    </form> 
                </div>
            </div>
        </div>
        <div class="row setup-content" id="step-2">
            <div class="col-xs-12">
                 <?php include_once "feas_temp.php"; ?>
            </div>
        </div>
        <div class="row setup-content" id="step-3"> 
            <div class="col-md-12">
                <?php include_once "feas_review.php"; ?>
            </div> 
        </div> 
    </div>
<div id="myModal" class="modal fade" role="dialog">
    <div class="modal-dialog modal-lg">
        <!-- Modal content-->
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal">&times;</button>
                <h4 class="modal-title">Link Details</h4>
            </div>
            <form class="form-inline"  role="form">
                <div class="modal-body">
                    <div class="table-responsive" style="max-height:350px" id="Linkview">
                        <table cellspacing="0" border="0" width="100%" class="table">
						    
							
							<tr class="row">
								<td>
								<input type="hidden" name="search_cust_name" id="search_cust_name" value="">
								<input type="hidden" name="search_city_name" id="search_city_name" value="">
								<input type="hidden" name="search_pincode" id="search_pincode" value="">
								<input type="text" id="primaryLinkId">
								</td> 
                                <td><button ng-click="searchLinkId();">Search</button></td>  
							</tr>
							
                            <tr class="row">
                                <th>Link Id</th>
                                <th>Customer Name</th>
                                <th>Address</th>
                                <th>City</th>
                                <th>Postal Code</th>
                                <th>Option</th>
                            </tr>
                            <tr class="row" ng-repeat="record in LinkDetails" id="" >                            
                                <td><b>{{record.LINK_ID}}</b></td>
                                <td>{{record.CUSTOMER_NAME}}</td>
                                <td>{{record.ADDRESS1}},{{record.ADDRESS2}},{{record.ADDRESS3}}</td>
                                <td>{{record.CITY}}</td>
                                <td>{{record.POSTAL_CODE}}</td>
                                <td><a href="javascript:;" class="opt_select btn" ng-click="Updateprimary(record)" >Select</a></td>
                            </tr>
                            <tr class="row" ng-show="LinkDetails.length == 0">
                                <td colspan="6" class="text-center  text-danger bolder">No records Found.</td>
                            </tr>
                        </table>
                    </div>
                </div>
                <div class="modal-footer"> 
                </div>
            </form>
        </div>

    </div>
</div>
</div>
<?php
CPQPAGE::ShowFooter();
?>