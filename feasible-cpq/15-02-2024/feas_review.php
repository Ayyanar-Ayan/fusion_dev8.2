<div id="ProposalForm">
    <div class="table-responsive" id="wll_div" ng-show="batchList.Sify_RF.length != '0'" >
        <div class="odd"> <h2 class="head-title">&nbsp;Sify Wireless Details</h2></div>
        <table align="center" cellpadding="0" class="wll_tbl    FormTable" cellspacing="0" border="0" width="100%">
            <tr class="row"> 
                <th width="25%"  class="text-center">Address</th>
                <th width="8%"  class="text-center">City</th>
                <th width="8%"  class="text-center">Activity</th>
                <th width="8%"  class="text-center">Bandwidth</th>
                <th width="8%"   class="text-center">Tower Type</th> 
                <th width="8%"   class="text-center">Tower Height</th> 
                <th width="10%"  class="text-center">Feasibility ID</th>
                <th width='10%'  class="text-center">Link Type</th>
                <th width='5%'  class="text-center">Batch</th>
                <th width='10%'  class="text-center">Status</th>
<!--                <th width='9%'   class="text-center">Action</th>-->
            </tr> 
            <tr class="row "  ng-repeat="record in batchList.Sify_RF" >
                <td>{{record.ADDRESS1}}, {{record.ADDRESS2}}, {{record.ADDRESS3}}</td>
                <td class="text-center">{{record.CITY}}</td>
                <td class="text-center">{{record.ACTIVITY}}</td>
                <td class="text-center">{{record.BANDWIDTH}}</td>
                <td class="text-center">{{record.WSG_TOWER_TYPE}}</td>
                <td class="text-center">{{record.WSG_TOWER_HEIGHT}}</td>
                <td class="text-center">{{record.FEASIBILITY_ID}}</td> 
                <td class="text-center"><span ng-if="record.LINK_TYPE_PRI == 1">Primary</span><span ng-if="record.LINK_TYPE_SEC == 1">Secondary</span><span ng-if="record.LINK_TYPE_TERR == 1">Tertiary</span></td>            
                <td class="text-center" class="text-center">B{{record.FEAS_BUCKET}}</td>
                <td class="text-center" class="text-center">
                    <span ng-if="record.BDM_STATUS=='N'" class="text-danger">Need BDM Approval</span>
                    <span ng-if="record.BDM_STATUS=='P'" class="text-info">Pending BDM Approval</span>
                    <span ng-if="record.BDM_STATUS=='Y' && record.FEAS_BUCKET =='1'" class="text-success">Approval Not Required</span>
                    <span ng-if="record.BDM_STATUS=='Y' && record.FEAS_BUCKET =='2'" class="text-success">Approved</span>
                </td>
            </tr> 
        </table>
    </div>
    <div id="fiber_div table-responsive"  ng-show="batchList.Fiber.length != 0">
        <div class="odd"> <h2 class="head-title">&nbsp;Sify Fiber Details</h2></div>
        <table align="center" cellpadding="0" class="fiber_tbl FormTable" cellspacing="0" border="0" width="100%">
            <tr class="row"> 
                <th width="25%"  class="text-center">Address </th>
                <th width="8%"   class="text-center">City</th>
                <th width="8%"   class="text-center">Activity</th>
                <th width="8%"   class="text-center">Bandwidth</th> 
                <th width="8%"   class="text-center">Fiber Length (KM)</th>
                <th width="7%"   class="text-center">Opex (&#8377;)</th>
                <th width="7%"   class="text-center">Capex (&#8377;)</th>
                <th width="7%"   class="text-center">Feasibility ID</th>
                <th width='8%'  class="text-center">Link Type</th> 
                <th width='5%'  class="text-center">Batch</th>
                <th width='10%'  class="text-center">Status</th>
<!--                <th width='9%'   class="text-center">Action</th>-->
            </tr> 
            <tr class="row"  ng-repeat="record in batchList.Fiber">
                <td>{{record.ADDRESS1}}, {{record.ADDRESS2}}, {{record.ADDRESS3}}</td>
                <td class="text-center">{{record.CITY}}</td>
                <td class="text-center">{{record.ACTIVITY}}</td>
                <td class="text-center">{{record.BANDWIDTH}}</td>
                <td class="text-center">{{record.FIBRE_TOTAL_KM}}</td>
                <td class="text-center">{{record.FIBRE_TOTAL_OPEX| currency:""}}</td>
                <td class="text-center">{{record.FIBRE_TOTAL_CAPEX| currency:""}}</td>
                <td class="text-center">{{record.FEASIBILITY_ID}}</td>
                <td class="text-center"><span ng-if="record.LINK_TYPE_PRI == 1">Primary</span><span ng-if="record.LINK_TYPE_SEC == 1">Secondary</span><span ng-if="record.LINK_TYPE_TERR == 1">Tertiary</span></td>            
<!--                <td class="text-center"><button type="button" class="btn btn-danger btn-sm"><i class="glyphicon glyphicon-remove-circle"></i> Remove</button></td>-->
                <td class="text-center" class="text-center">B{{record.FEAS_BUCKET}}</td>
                <td class="text-center" class="text-center">
                    <span ng-if="record.BDM_STATUS=='N'" class="text-danger">Need BDM Approval</span>
                    <span ng-if="record.BDM_STATUS=='P'" class="text-info">Pending BDM Approval</span>
                    <span ng-if="record.BDM_STATUS=='Y' && record.FEAS_BUCKET =='1'" class="text-success">Approval Not Required</span>
                    <span ng-if="record.BDM_STATUS=='Y' && record.FEAS_BUCKET =='2'" class="text-success">Approved</span>
                </td>
            </tr> 
        </table>
    </div>

	<div id="vsat_div table-responsive"  ng-show="batchList.VSAT.length != 0">
        <div class="odd"> <h2 class="head-title">&nbsp;Sify VSAT Details</h2></div>
        <table align="center" cellpadding="0" class="fiber_tbl FormTable" cellspacing="0" border="0" width="100%">
            <tr class="row"> 
                <th width="25%"  class="text-center">Address </th>
                <th width="8%"   class="text-center">City</th>
                <th width="8%"   class="text-center">Activity</th>
                <th width="8%"   class="text-center">Bandwidth</th> 
                <th width="8%"   class="text-center">Fiber Length (KM)</th>
                <th width="7%"   class="text-center">Opex (&#8377;)</th>
                <th width="7%"   class="text-center">Capex (&#8377;)</th>
                <th width="7%"   class="text-center">Feasibility ID</th>
                <th width='8%'  class="text-center">Link Type</th> 
                <th width='5%'  class="text-center">Batch</th>
                <th width='10%'  class="text-center">Status</th>
<!--                <th width='9%'   class="text-center">Action</th>-->
            </tr> 
            <tr class="row"  ng-repeat="record in batchList.VSAT">
                <td>{{record.ADDRESS1}}, {{record.ADDRESS2}}, {{record.ADDRESS3}}</td>
                <td class="text-center">{{record.CITY}}</td>
                <td class="text-center">{{record.ACTIVITY}}</td>
                <td class="text-center">{{record.BANDWIDTH}}</td>
                <td class="text-center">{{record.FIBRE_TOTAL_KM}}</td>
                <td class="text-center">{{record.FIBRE_TOTAL_OPEX| currency:""}}</td>
                <td class="text-center">{{record.FIBRE_TOTAL_CAPEX| currency:""}}</td>
                <td class="text-center">{{record.FEASIBILITY_ID}}</td>
                <td class="text-center"><span ng-if="record.LINK_TYPE_PRI == 1">Primary</span><span ng-if="record.LINK_TYPE_SEC == 1">Secondary</span><span ng-if="record.LINK_TYPE_TERR == 1">Tertiary</span></td>            
<!--                <td class="text-center"><button type="button" class="btn btn-danger btn-sm"><i class="glyphicon glyphicon-remove-circle"></i> Remove</button></td>-->
                <td class="text-center" class="text-center">B{{record.FEAS_BUCKET}}</td>
                <td class="text-center" class="text-center">
                    <span ng-if="record.BDM_STATUS=='N'" class="text-danger">Need BDM Approval</span>
                    <span ng-if="record.BDM_STATUS=='P'" class="text-info">Pending BDM Approval</span>
                    <span ng-if="record.BDM_STATUS=='Y' && record.FEAS_BUCKET =='1'" class="text-success">Approval Not Required</span>
                    <span ng-if="record.BDM_STATUS=='Y' && record.FEAS_BUCKET =='2'" class="text-success">Approved</span>
                </td>
            </tr> 
        </table>
    </div>
	
	<div id="broadband_div table-responsive"  ng-show="batchList.BROADBAND.length != 0">
        <div class="odd"> <h2 class="head-title">&nbsp;Sify BROADBAND Details</h2></div>
        <table align="center" cellpadding="0" class="fiber_tbl FormTable" cellspacing="0" border="0" width="100%">
            <tr class="row"> 
                <th width="25%"  class="text-center">Address </th>
                <th width="8%"   class="text-center">City</th>
                <th width="8%"   class="text-center">Activity</th>
                <th width="8%"   class="text-center">Bandwidth</th> 
                <th width="8%"   class="text-center">Fiber Length (KM)</th>
                <th width="7%"   class="text-center">Opex (&#8377;)</th>
                <th width="7%"   class="text-center">Capex (&#8377;)</th>
                <th width="7%"   class="text-center">Feasibility ID</th>
                <th width='8%'  class="text-center">Link Type</th> 
                <th width='5%'  class="text-center">Batch</th>
                <th width='10%'  class="text-center">Status</th>
<!--                <th width='9%'   class="text-center">Action</th>-->
            </tr> 
            <tr class="row"  ng-repeat="record in batchList.BROADBAND">
                <td>{{record.ADDRESS1}}, {{record.ADDRESS2}}, {{record.ADDRESS3}}</td>
                <td class="text-center">{{record.CITY}}</td>
                <td class="text-center">{{record.ACTIVITY}}</td>
                <td class="text-center">{{record.BANDWIDTH}}</td>
                <td class="text-center">{{record.FIBRE_TOTAL_KM}}</td>
                <td class="text-center">{{record.FIBRE_TOTAL_OPEX| currency:""}}</td>
                <td class="text-center">{{record.FIBRE_TOTAL_CAPEX| currency:""}}</td>
                <td class="text-center">{{record.FEASIBILITY_ID}}</td>
                <td class="text-center"><span ng-if="record.LINK_TYPE_PRI == 1">Primary</span><span ng-if="record.LINK_TYPE_SEC == 1">Secondary</span><span ng-if="record.LINK_TYPE_TERR == 1">Tertiary</span></td>            
<!--                <td class="text-center"><button type="button" class="btn btn-danger btn-sm"><i class="glyphicon glyphicon-remove-circle"></i> Remove</button></td>-->
                <td class="text-center" class="text-center">B{{record.FEAS_BUCKET}}</td>
                <td class="text-center" class="text-center">
                    <span ng-if="record.BDM_STATUS=='N'" class="text-danger">Need BDM Approval</span>
                    <span ng-if="record.BDM_STATUS=='P'" class="text-info">Pending BDM Approval</span>
                    <span ng-if="record.BDM_STATUS=='Y' && record.FEAS_BUCKET =='1'" class="text-success">Approval Not Required</span>
                    <span ng-if="record.BDM_STATUS=='Y' && record.FEAS_BUCKET =='2'" class="text-success">Approved</span> 
                </td>
            </tr> 
        </table>
    </div>
	
	<div class="table-responsive" id="OFFNET_RF_div" ng-show="batchList.BSO Wireless.length != '0'" >
        <div class="odd"> <h2 class="head-title">&nbsp;BSO Wireless Details</h2></div>
        <table align="center" cellpadding="0" class="wll_tbl    FormTable" cellspacing="0" border="0" width="100%">
            <tr class="row"> 
                <th width="25%"  class="text-center">Address</th>
                <th width="8%"  class="text-center">City</th>
                <th width="8%"  class="text-center">Activity</th>
                <th width="8%"  class="text-center">Bandwidth</th>
                <th width="8%"   class="text-center">Tower Type</th> 
                <th width="8%"   class="text-center">Tower Height</th> 
                <th width="10%"  class="text-center">Feasibility ID</th>
                <th width='10%'  class="text-center">Link Type</th>
                <th width='5%'  class="text-center">Batch</th>
                <th width='10%'  class="text-center">Status</th>
<!--                <th width='9%'   class="text-center">Action</th>-->
            </tr> 
            <tr class="row "  ng-repeat="record in batchList.OFFNET_RF" >
                <td>{{record.ADDRESS1}}, {{record.ADDRESS2}}, {{record.ADDRESS3}}</td>
                <td class="text-center">{{record.CITY}}</td>
                <td class="text-center">{{record.ACTIVITY}}</td>
                <td class="text-center">{{record.BANDWIDTH}}</td>
                <td class="text-center">{{record.WSG_TOWER_TYPE}}</td>
                <td class="text-center">{{record.WSG_TOWER_HEIGHT}}</td>
                <td class="text-center">{{record.FEASIBILITY_ID}}</td> 
                <td class="text-center"><span ng-if="record.LINK_TYPE_PRI == 1">Primary</span><span ng-if="record.LINK_TYPE_SEC == 1">Secondary</span><span ng-if="record.LINK_TYPE_TERR == 1">Tertiary</span></td>            
                <td class="text-center" class="text-center">B{{record.FEAS_BUCKET}}</td>
                <td class="text-center" class="text-center">
                    <span ng-if="record.BDM_STATUS=='N'" class="text-danger">Need BDM Approval</span>
                    <span ng-if="record.BDM_STATUS=='P'" class="text-info">Pending BDM Approval</span>
                    <span ng-if="record.BDM_STATUS=='Y' && record.FEAS_BUCKET =='1'" class="text-success">Approval Not Required</span>
                    <span ng-if="record.BDM_STATUS=='Y' && record.FEAS_BUCKET =='2'" class="text-success">Approved</span>
                </td>
            </tr> 
        </table>
    </div>
	
	<div id="OFFNET_WIRED_NON_TELCO_div table-responsive"  ng-show="batchList.BSO Wireline.length != 0">
        <div class="odd"> <h2 class="head-title">&nbsp;BSO Wireline Details</h2></div>
        <table align="center" cellpadding="0" class="fiber_tbl FormTable" cellspacing="0" border="0" width="100%">
            <tr class="row"> 
                <th width="25%"  class="text-center">Address </th>
                <th width="8%"   class="text-center">City</th>
                <th width="8%"   class="text-center">Activity</th>
                <th width="8%"   class="text-center">Bandwidth</th> 
                <th width="8%"   class="text-center">Fiber Length (KM)</th>
                <th width="7%"   class="text-center">Opex (&#8377;)</th>
                <th width="7%"   class="text-center">Capex (&#8377;)</th>
                <th width="7%"   class="text-center">Feasibility ID</th>
                <th width='8%'  class="text-center">Link Type</th> 
                <th width='5%'  class="text-center">Batch</th>
                <th width='10%'  class="text-center">Status</th>
<!--                <th width='9%'   class="text-center">Action</th>-->
            </tr> 
            <tr class="row"  ng-repeat="record in batchList.OFFNET_WIRED_NON_TELCO">
                <td>{{record.ADDRESS1}}, {{record.ADDRESS2}}, {{record.ADDRESS3}}</td>
                <td class="text-center">{{record.CITY}}</td>
                <td class="text-center">{{record.ACTIVITY}}</td>
                <td class="text-center">{{record.BANDWIDTH}}</td>
                <td class="text-center">{{record.FIBRE_TOTAL_KM}}</td>
                <td class="text-center">{{record.FIBRE_TOTAL_OPEX| currency:""}}</td>
                <td class="text-center">{{record.FIBRE_TOTAL_CAPEX| currency:""}}</td>
                <td class="text-center">{{record.FEASIBILITY_ID}}</td>
                <td class="text-center"><span ng-if="record.LINK_TYPE_PRI == 1">Primary</span><span ng-if="record.LINK_TYPE_SEC == 1">Secondary</span><span ng-if="record.LINK_TYPE_TERR == 1">Tertiary</span></td>            
<!--                <td class="text-center"><button type="button" class="btn btn-danger btn-sm"><i class="glyphicon glyphicon-remove-circle"></i> Remove</button></td>-->
                <td class="text-center" class="text-center">B{{record.FEAS_BUCKET}}</td>
                <td class="text-center" class="text-center">
                    <span ng-if="record.BDM_STATUS=='N'" class="text-danger">Need BDM Approval</span>
                    <span ng-if="record.BDM_STATUS=='P'" class="text-info">Pending BDM Approval</span>
                    <span ng-if="record.BDM_STATUS=='Y' && record.FEAS_BUCKET =='1'" class="text-success">Approval Not Required</span>
                    <span ng-if="record.BDM_STATUS=='Y' && record.FEAS_BUCKET =='2'" class="text-success">Approved</span>
                </td>
            </tr>  
        </table>
    </div>
    <div id="offnet_div table-responsive"  ng-show="batchList.Offnet.length !=0">
        <div class="odd"><h2 class="head-title">&nbsp;Offnet Wireline Details</h2></div>
        <table align="center" cellpadding="0" class="offnet_tbl FormTable" cellspacing="0" border="0" width="100%">
            <tr class="row"> 
                <th width="25%"   class="text-center">Address</th>
                <th width="8%"  class="text-center">City</th>
                <th width="8%"   class="text-center">Activity</th>
                <th width="8%"   class="text-center">Bandwidth</th> 
                <th width="8%"   class="text-center">OTC (&#8377;)</th>
                <th width="7%"   class="text-center">ARC (&#8377;)</th>
                <th width="7%"   class="text-center">BSO</th>
                <th width="7%"   class="text-center">Feasibility ID</th>
                <th width='8%'   class="text-center">Link Type</th>  
                <th width='5%'  class="text-center">Batch</th>
                <th width='10%'  class="text-center">Status</th>
<!--                <th width='9%'   class="text-center">Action</th>  -->
            </tr> 
            <tr class="row"  ng-repeat="record in batchList.Offnet"  >
                <td>{{record.ADDRESS1}}, {{record.ADDRESS2}}, {{record.ADDRESS3}}</td>
                <td class="text-center">{{record.CITY}}</td>
                <td class="text-center">{{record.ACTIVITY}}</td>
                <td class="text-center">{{record.BANDWIDTH}}</td>
                <td class="text-center">{{record.LL_TOTAL_OTC| currency:""}}</td>
                <td class="text-center">{{record.LL_TOTAL_ARC| currency:""}}</td>
                <td class="text-center">{{record.LL_BSO}}</td>
                <td class="text-center">{{record.FEASIBILITY_ID}}</td>
                <td class="text-center"><span ng-if="record.LINK_TYPE_PRI == 1">Primary</span><span ng-if="record.LINK_TYPE_SEC == 1">Secondary</span><span ng-if="record.LINK_TYPE_TERR == 1">Tertiary</span></td>            
<!--                <td class="text-center"><button type="button" class="btn btn-danger btn-sm"><i class="glyphicon glyphicon-remove-circle"></i> Remove</button></td>-->
                <td class="text-center" class="text-center">B{{record.FEAS_BUCKET}}</td>
                <td class="text-center" class="text-center">
                    <span ng-if="record.BDM_STATUS=='N'" class="text-danger">Need BDM Approval</span>
                    <span ng-if="record.BDM_STATUS=='P'" class="text-info">Pending BDM Approval</span>
                    <span ng-if="record.BDM_STATUS=='Y' && record.FEAS_BUCKET =='1'" class="text-success">Approval Not Required</span>
                    <span ng-if="record.BDM_STATUS=='Y' && record.FEAS_BUCKET =='2'" class="text-success">Approved</span>
                </td>
            </tr>
        </table>
    </div> 
    <div id="offnet_div table-responsive"  ng-show="batchList.Vbso.length !=0">
        <div class="odd"><h2 class="head-title">&nbsp;Third Party Details</h2></div>
        <table align="center" cellpadding="0" class="offnet_tbl FormTable" cellspacing="0" border="0" width="100%">
            <tr class="row"> 
                <th width="25%"   class="text-center">Address</th>
                <th width="8%"  class="text-center">City</th>
                <th width="8%"   class="text-center">Activity</th>
                <th width="8%"   class="text-center">Bandwidth</th> 
                <th width="8%"   class="text-center">OTC/CAPEX (&#8377;)</th>
                <th width="7%"   class="text-center">ARC/OPEX(Annually) (&#8377;)</th>
                <th width="7%"   class="text-center">Tow Type/Height</th>
                <th width="7%"   class="text-center">Feasibility ID</th>
                <th width='8%'   class="text-center">Link Type</th>  
                <th width='5%'  class="text-center">Batch</th>
                <th width='10%'  class="text-center">Status</th>
<!--                <th width='9%'   class="text-center">Action</th>  -->
            </tr> 
            <tr class="row"  ng-repeat="record in batchList.Vbso"  >
                <td>{{record.ADDRESS1}}, {{record.ADDRESS2}}, {{record.ADDRESS3}}</td>
                <td class="text-center">{{record.CITY}}</td>
                <td class="text-center">{{record.ACTIVITY}}</td>
                <td class="text-center">{{record.BANDWIDTH}}</td>
                <td class="text-center">{{record.LL_TOTAL_OTC| currency:""}}</td>
                <td class="text-center">{{record.LL_TOTAL_ARC| currency:""}}</td>
                <td class="text-center">{{record.WSG_TOWER_TYPE}}/{{record.WSG_TOWER_HEIGHT}}</td>
                <td class="text-center">{{record.FEASIBILITY_ID}}</td>
                <td class="text-center"><span ng-if="record.LINK_TYPE_PRI == 1">Primary</span><span ng-if="record.LINK_TYPE_SEC == 1">Secondary</span><span ng-if="record.LINK_TYPE_TERR == 1">Tertiary</span></td>            
<!--                <td class="text-center"><button type="button" class="btn btn-danger btn-sm"><i class="glyphicon glyphicon-remove-circle"></i> Remove</button></td>-->
                <td class="text-center" class="text-center">B{{record.FEAS_BUCKET}}</td>
                <td class="text-center" class="text-center">
                    <span ng-if="record.BDM_STATUS=='N'" class="text-danger">Need BDM Approval</span>
                    <span ng-if="record.BDM_STATUS=='P'" class="text-info">Pending BDM Approval</span>
                    <span ng-if="record.BDM_STATUS=='Y' && record.FEAS_BUCKET =='1'" class="text-success">Approval Not Required</span>
                    <span ng-if="record.BDM_STATUS=='Y' && record.FEAS_BUCKET =='2'" class="text-success">Approved</span>
                </td>
            </tr>
        </table>
    </div> 
    <span ng-if="BDMApproval()"></span>
    <div class="text-center" ng-if="!bdmApproval">
        <form method="get" action ='batch_result.php' id="batch_gen">
            <input type="hidden" name="hash_key" value="{{batchList.review.hash_Key}}">
            <input type="hidden" name="batch_id" value="{{batchList.review.batch_id}}">
            <input type="hidden" name="fresh" value="{{batchList.review.fresh}}">
            <input type="hidden" name="data" value="{{batchList.review.data}}">
            <button type="submit" class="btn btn-sm "><i class="glyphicon glyphicon-check"></i> Review & Submit</button>
        </form>
    </div> 
    <div class="text-center" ng-if="bdmApproval">
        <form method="get" action ='batchsubmit.php' id="batch_gen">
            <input type="hidden" name="hash_key" value="{{batchList.review.hash_Key}}">
            <input type="hidden" name="batch_id" value="{{batchList.review.batch_id}}">
            <input type="hidden" name="fresh" value="{{batchList.review.fresh}}">
            <input type="hidden" name="data" value="{{batchList.review.data}}">
            <button type="submit" class="btn btn-sm "><i class="glyphicon glyphicon-check"></i> BDM Approval</button>
        </form>
    </div>
</div>