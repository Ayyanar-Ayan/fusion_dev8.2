
<br> 
<div class="row">         
    <div class="odd" style="display:none;">
        <p align="right">
            <input type="button" name="add_proposal" value="Result Internal Search" onclick="javascript:viewIntSearch('result_internal_search.php?NOHEADER=1');"> 
        </p>
    </div> 
    <div id='add_to_review'  style="display:block; padding-right: 10px;">
        <div class="pull-right">
            <button class="btn-success btn-sm bolder btn" type="button" ng-click="validateFeas()" name="submit" value="Submit">
                <i class="glyphicon glyphicon-copy"></i> 
                &nbsp; Add To Batch. (<span class="add_prop">{{TotalSelected()}}</span>)<br />ID: {{BatchCount}}
            </button>
        </div>
        <div class="clearfix"></div>
    </div> 
    <div class="row">
        <div class='col-md-12'>
            <ul class="nav nav-tabs">
                <li class="active"><a href="#wire_off_fiber" data-toggle="tab">Last-mile View</a></li>
                <li><a href="#feas_all_div1" data-toggle="tab" id="cityWise">City Wise</a></li>					  
            </ul>
        </div>
    </div>				
    <div class="tab-content">
        <div id="wire_off_fiber" class="tab-pane active"> 
            <form name="feas_sel_form" id="feas_sel_form" action="review_proposal.php" method="POST">
                <div class="row">
                    <div class="col-md-12">
                        <br>
                        <div class="odd">
                            <center>
                                <input style="vertical-align:middle;" checked="checked" type="radio" name="LASTMILE" id="Wireless_" value="Wireless" ng-model="lastMileTypes.name">&nbsp; 
                                Sify Wireless &nbsp;
                                <img alt="Click here to download as CSV" title="Click here to download as CSV" style="vertical-align: middle; cursor: pointer;" onclick="javascript:exportCSV('Wireless');" src="<?php echo IMGPATH . '/s_download.gif'; ?>"> &nbsp;(<span id="wll_cnt">{{FeasibilityRecord.Wireless.length}}</span>) &nbsp;
                                <input style="vertical-align:middle;" type="radio" name="LASTMILE" id="Fiber_" value="Fiber" ng-model="lastMileTypes.name">&nbsp; 
                                Sify Fiber &nbsp; 
                                <img alt="Click here to download as CSV" title="Click here to download as CSV" style="vertical-align: middle; cursor: pointer;" onclick="javascript:exportCSV('Fiber');" src="<?php echo IMGPATH . '/s_download.gif'; ?>">&nbsp; (<span id="fiber_cnt">{{FeasibilityRecord.Fiber.length}}</span>) &nbsp;
                                <input style="vertical-align:middle;" type="radio" name="LASTMILE" id="Offnet_" value="Offnet" ng-model="lastMileTypes.name">&nbsp; 
                                Offnet Wireline &nbsp; &nbsp;
                                <img alt="Click here to download as CSV" title="Click here to download as CSV" style="vertical-align: middle; cursor: pointer;" onclick="javascript:exportCSV('Offnet');" src="<?php echo IMGPATH . '/s_download.gif'; ?>">&nbsp;(<span id="offnet_cnt">{{FeasibilityRecord.Offnet.length}}</span>) &nbsp;
                                <!--<input style="vertical-align:middle;" type="radio" name="LASTMILE" id="Feas_all_" value="Feas_all">&nbsp; 
                                All &nbsp; &nbsp;-->
<!--                                <input type="hidden" name="FCF_FEASIBILITY_ID">
                                <input type="hidden" name="query_param" value="">-->
                                <input type="hidden" name="hash_key" value="{{hash_key}}">
<!--                                <input type="hidden" name="oppo_id" id="oppo_id" class="oppo_id">-->
<!--                                <input type="hidden" name="party_no" id="party_no" class="party_no">-->
                                <input type="hidden" name="batch_id" id="batch_id" value="{{BatchId}}">
                            </center>
                        </div>
                    </div>
                </div>	
                <div class="table-responsive" id="wll_div" ng-show="lastMileArray.Wireless" >
                    <div class="odd"> <h2 class="head-title">&nbsp;Sify Wireless Details</h2></div>
                    <table align="center" cellpadding="0" class="wll_tbl    FormTable" cellspacing="0" border="0" width="100%">
                        <tr class="row">
                            <th width="4%" rowspan="2" class="text-center"><input type="checkbox" id='wll_check' onclick="checkAll('input[name=\'Wireless[]\']', this)"></th>
                            <th width="31%" rowspan="2" class="text-center">Address</th>
                            <th width="8%" rowspan="2" class="text-center">City</th>
                            <th width="8%" rowspan="2" class="text-center">Activity</th>
                            <th width="8%" rowspan="2" class="text-center">Bandwidth</th>
                            <th width="13%" colspan="2" class="text-center">Tower</th> 
                            <th width="7%" rowspan="2" class="text-center">Feasibility ID</th>
                            <th width='21%' colspan="6" class="text-center">Link Type</th>                            
                        </tr>
                        <tr class="row">
                        <th>Is Hub</th>
                            <th class="text-center">Type</th>
                            <th class="text-center">Height(Mts)</th>                            
                            <th class="text-center">Primary</th>
                            <th class="text-center">Secondary</th>
                            <th class="text-center">Tertiary</th>
                        </tr>
                        <tr class="row "  ng-repeat="record in FeasibilityRecord.Wireless" ng-class="{ 'selected': record.include==true }">
                            <td class="text-center">
                                <input  ng-model="record.include" ng-change="changeAll(record,'sin','')" type="checkbox" ng-checked="record.linktype" name="Wireless[]" value="{{record.FEASIBILITY_ID}}">
                                <span ng-if="record.req_Status !='1'" class="bg-warning text-center radius bolder" style="padding: 5px;">B2</span> <span ng-if="record.req_Status =='1'" class="bg-success text-center bolder radius" style="padding: 5px;">B1</span>
                                <input  ng-if="record.include" type="hidden" name="Wireless_Pri[{{record.FEASIBILITY_ID}}]" value="{{record.PrimaryLinkId}}">
                                <input  ng-if="record.include" type="hidden" name="Wireless_remark[{{record.FEASIBILITY_ID}}]" value="{{record.remarks}}">
                                <input  ng-if="record.include" type="hidden" name="Wireless_buck[{{record.FEASIBILITY_ID}}]" value="{{record.req_Status}}">
                            </td>
                            <td>{{record.ADDRESS}}</td>
                            <td class="text-center">{{record.CITY}}</td>
                            <td class="text-center">{{record.ACTIVITY}}</td>
                            <td class="text-center">{{record.BW}}</td>
                            <td class="text-center"><span ng-if="record.req_Status =='1' ">{{record.TOWER_TYPE}}</span> 
                                <span ng-if="record.req_Status =='2' && !record.include">{{record.TOWER_TYPE}}</span> 
                                <select name="Wireless_TowerType[{{record.FEASIBILITY_ID}}]" ng-if="record.req_Status =='2' && record.include"  ng-model="record.TOWER_TYPE"  ng-change="record.ltype=MasterHeight[record.TOWER_TYPE];updateValue(record)">
                                    <option ng-repeat="option in MastType " value="{{option}}">{{option}}</option>
                                </select>
                            </td>
                            <td class="text-center">
                                <span ng-if="record.req_Status =='1' ">{{record.TOWER_HEIGHT}}</span> 
                                <span ng-if="record.req_Status =='2' && !record.include">{{record.TOWER_HEIGHT}}</span>                                  
                                <select ng-if="record.req_Status =='2' && record.include"  name="Wireless_TowerHeight[{{record.FEASIBILITY_ID}}]" ng-model="record.TOWER_HEIGHT" ng-change="updateValue(record)">
                                    <option ng-repeat="option in record.ltype " value="{{option}}">{{option}}</option>
                                </select>
                            </td>                            
                            <td class="text-center">{{record.FEASIBILITY_ID}}</td>
                            <td><input  ng-change="ishub(lt,record)" type="checkbox" ng-model="ishubckbx" name="ishub[]" value="YES" class="hidden ishub" />    
                            </td>
                            <td class="text-center"><input class="chk" type="radio" ng-change="changeAll(record,'sin','check')" ng-model="record.linktype" name="LINK_TYPE[Wireless][{{record.FEASIBILITY_ID}}]" value="LINK_TYPE_PRI"></td>
                            <td class="text-center"><input class="chk" type="radio" ng-change="changeAll(record,'sin','check')" ng-model="record.linktype" name="LINK_TYPE[Wireless][{{record.FEASIBILITY_ID}}]" value="LINK_TYPE_SEC"></td>
                            <td class="text-center"><input class="chk" type="radio" ng-change="changeAll(record,'sin','check')" ng-model="record.linktype"  name="LINK_TYPE[Wireless][{{record.FEASIBILITY_ID}}]" value="LINK_TYPE_TERR"></td>
                        </tr>
                        <tr ng-show="FeasibilityRecord.Wireless.length == 0">
                            <td colspan="12" class="text-center  text-danger bolder">No records Found.</td>
                        </tr>
                    </table>
                </div>

                <div id="fiber_div table-responsive"  ng-show="lastMileArray.Fiber">
                    <div class="odd"> <h2 class="head-title">&nbsp;Sify Fiber Details</h2></div>
                    <table align="center" cellpadding="0" class="fiber_tbl FormTable" cellspacing="0" border="0" width="100%">
                        <tr class="row">
                            <th width="4%" rowspan="2" class="text-center"><input type="checkbox" id='fiber_check' onclick="checkAll('input[name=\'Fiber[]\']', this)"></th>
                            <th width="31%" rowspan="2" class="text-center">Address</th>
                            <th width="8%" rowspan="2" class="text-center">City</th>
                            <th width="8%" rowspan="2" class="text-center">Activity</th>
                            <th width="8%" rowspan="2" class="text-center">Bandwidth</th> 
                            <th width="6%" rowspan="2" class="text-center">Fiber Length (KM)</th>
                            <th width="7%" rowspan="2" class="text-center">Opex(<b>Annually</b>) (&#8377;)</th>
                            <th width="7%" rowspan="2" class="text-center">Capex (&#8377;)</th>
                            <th width="7%" rowspan="2" class="text-center">Feasibility ID</th>
                            <th width='18%' colspan="4" class="text-center">Link Type</th>                            
                        </tr>
                        <tr class="row"> 
                        <th>Is Hub</th>
                            <th class="text-center">Primary</th>
                            <th class="text-center">Secondary</th>
                            <th class="text-center">Tertiary</th>
                        </tr>
                        <tr class="row"  ng-repeat="record in FeasibilityRecord.Fiber" ng-class="{ 'selected': record.include==true }">
                            <td class="text-center">
                                <input ng-model="record.include" ng-change="changeAll(record,'sin','')" ng-checked="record.linktype" type="checkbox" name="Fiber[]" value="{{record.FEASIBILITY_ID}}">
                                <span ng-if="record.req_Status !='1'" class="bg-warning text-center radius bolder" style="padding: 5px;">B2</span> <span ng-if="record.req_Status =='1'" class="bg-success text-center bolder radius" style="padding: 5px;">B1</span>
                                <input ng-if="record.include"  type="hidden" name="Fiber_Pri[{{record.FEASIBILITY_ID}}]" value="{{record.PrimaryLinkId}}">
                                <input  ng-if="record.include" type="hidden" name="Fiber_buck[{{record.FEASIBILITY_ID}}]" value="{{record.req_Status}}">
                                <input  ng-if="record.include" type="hidden" name="Fiber_remark" value="{{record.remarks}}">
                            </td>
                            <td>{{record.ADDRESS}}</td>
                            <td class="text-center">{{record.CITY}}</td>
                            <td class="text-center">{{record.ACTIVITY}}</td>
                            <td class="text-center">{{record.BW}}</td>
                            <td class="text-center">
                                <span ng-if="record.req_Status =='1' ">{{record.KM}}</span> 
                                <span ng-if="record.req_Status =='2' && !record.include">{{record.KM}}</span>                                  
                                <input ng-if="record.req_Status =='2' && record.include" placeholder="KM" ng-init="record.KM=0"   name="Fiber_KM[{{record.FEASIBILITY_ID}}]" ng-model="record.KM" type="number" class="form-control" ng-change="updateValue(record)">                                    
                            </td>
                            <td class="text-center">                            
                                <span ng-if="record.req_Status =='1' ">{{record.OPEX }}</span> 
                                <span ng-if="record.req_Status =='2' && !record.include">{{record.OPEX}}</span>                                  
                                <input ng-if="record.req_Status =='2' && record.include"  ng-init="record.OPEX=0"  placeholder="Opex"  name="Fiber_OPEX[{{record.FEASIBILITY_ID}}]" ng-model="record.OPEX" type="number" class="form-control" ng-change="updateValue(record)">
                            </td>
                            <td class="text-center">                                                       
                                <span ng-if="record.req_Status =='1' ">{{record.CAPEX}}</span> 
                                <span ng-if="record.req_Status =='2' && !record.include">{{record.CAPEX}}</span>                                  
                                <input ng-if="record.req_Status =='2' && record.include" ng-init="record.CAPEX=0" placeholder="Capex" name="Fiber_CAPEX[{{record.FEASIBILITY_ID}}]" ng-model="record.CAPEX" type="number" class="form-control" ng-change="updateValue(record)">
                            </td>
                            <td class="text-center">{{record.FEASIBILITY_ID}}</td>
                            <td><input  ng-change="ishub(lt,record)" type="checkbox" ng-model="ishubckbx" name="ishub[]" value="YES" class="hidden ishub">    
                                       </td>
                            <td class="text-center"><input class="chk"  type="radio" ng-change="changeAll(record,'sin','check')" ng-model="record.linktype"  name="LINK_TYPE[Fiber][{{record.FEASIBILITY_ID}}]" value="LINK_TYPE_PRI"></td>
                            <td class="text-center"><input class="chk" type="radio" ng-change="changeAll(record,'sin','check')" ng-model="record.linktype"  name="LINK_TYPE[Fiber][{{record.FEASIBILITY_ID}}]" value="LINK_TYPE_SEC"></td>
                            <td class="text-center"><input class="chk" type="radio" ng-change="changeAll(record,'sin','check')" ng-model="record.linktype"  name="LINK_TYPE[Fiber][{{record.FEASIBILITY_ID}}]" value="LINK_TYPE_TERR"></td>
                        </tr>
                        <tr ng-show="FeasibilityRecord.Fiber.length == 0">
                            <td colspan="13" class="text-center  text-danger bolder">No records Found.</td>
                        </tr>
                    </table>
                </div>
<!--lastMileTypes[0].name =='VSAT'-->
				<div id="vsat_div table-responsive"  ng-show="lastMileArray.VSAT">
                    <div class="odd"> <h2 class="head-title">&nbsp;Sify VSAT Details</h2></div>
                    <table align="center" cellpadding="0" class="vsat_tbl FormTable" cellspacing="0" border="0" width="100%">
                        <tr class="row">
                            <th width="4%" rowspan="2" class="text-center"><input type="checkbox" id='vsat_check' onclick="checkAll('input[name=\'VSAT[]\']', this)"></th>
                            <th width="31%" rowspan="2" class="text-center">Address</th>
                            <th width="8%" rowspan="2" class="text-center">City</th>
                            <th width="8%" rowspan="2" class="text-center">Activity</th>
                            <th width="8%" rowspan="2" class="text-center">Bandwidth</th> 
                            <th width="6%" rowspan="2" class="text-center">VSAT Length (KM)</th>
                            <th width="7%" rowspan="2" class="text-center">Opex(<b>Annually</b>) (&#8377;)</th>
                            <th width="7%" rowspan="2" class="text-center">Capex (&#8377;)</th>
                            <th width="7%" rowspan="2" class="text-center">Feasibility ID</th>
                            <th width='18%' colspan="4" class="text-center">Link Type</th>                            
                        </tr>
                        <tr class="row"> 
                        <th>Is Hub</th>
                            <th class="text-center">Primary</th>
                            <th class="text-center">Secondary</th>
                            <th class="text-center">Tertiary</th>
                        </tr>
                        <tr class="row"  ng-repeat="record in FeasibilityRecord.VSAT" ng-class="{ 'selected': record.include==true }">
                            <td class="text-center">
                                <input ng-model="record.include" ng-change="changeAll(record,'sin','')" ng-checked="record.linktype" type="checkbox" name="VSAT[]" value="{{record.FEASIBILITY_ID}}">
                                <!--<span ng-if="record.req_Status !='1'" class="bg-warning text-center radius bolder" style="padding: 5px;">B2</span> 
                                <span ng-if="record.req_Status =='1'" class="bg-success text-center bolder radius" style="padding: 5px;">B1</span>-->
                                <input ng-if="record.include"  type="hidden" name="VSAT_Pri[{{record.FEASIBILITY_ID}}]" value="{{record.PrimaryLinkId}}">
                                <input  ng-if="record.include" type="hidden" name="VSAT_buck[{{record.FEASIBILITY_ID}}]" value="{{record.req_Status}}">
                                <input  ng-if="record.include" type="hidden" name="VSAT_remark" value="{{record.remarks}}">
                            </td>
                            <td>{{record.ADDRESS}}</td>
                            <td class="text-center">{{record.CITY}}</td>
                            <td class="text-center">{{record.ACTIVITY}}</td>
                            <td class="text-center">{{record.BW}}</td>
                            <td class="text-center">
                                <span ng-if="record.req_Status =='1' ">{{record.KM}}</span> 
                                <span ng-if="record.req_Status =='2' && !record.include">{{record.KM}}</span>                                  
                                <input ng-if="record.req_Status =='2' && record.include" placeholder="KM" ng-init="record.KM=0"   name="VSAT_KM[{{record.FEASIBILITY_ID}}]" ng-model="record.KM" type="number" class="form-control" ng-change="updateValue(record)">                                    
                            </td>
                            <td class="text-center">                            
                                <span ng-if="record.req_Status =='1' ">{{record.OPEX }}</span> 
                                <span ng-if="record.req_Status =='2' && !record.include">{{record.OPEX}}</span>                                  
                                <input ng-if="record.req_Status =='2' && record.include"  ng-init="record.OPEX=0"  placeholder="Opex"  name="VSAT_OPEX[{{record.FEASIBILITY_ID}}]" ng-model="record.OPEX" type="number" class="form-control" ng-change="updateValue(record)">
                            </td>
                            <td class="text-center">                                                       
                                <span ng-if="record.req_Status =='1' ">{{record.CAPEX}}</span> 
                                <span ng-if="record.req_Status =='2' && !record.include">{{record.CAPEX}}</span>                                  
                                <input ng-if="record.req_Status =='2' && record.include" ng-init="record.CAPEX=0" placeholder="Capex" name="VSAT_CAPEX[{{record.FEASIBILITY_ID}}]" ng-model="record.CAPEX" type="number" class="form-control" ng-change="updateValue(record)">
                            </td>
                            <td class="text-center">{{record.FEASIBILITY_ID}}</td>
                            <td><input  ng-change="ishub(lt,record)" type="checkbox" ng-model="ishubckbx" name="ishub[]" value="YES" class="hidden ishub">    
                                       </td>
                            <td class="text-center"><input class="chk"  type="radio" ng-click="changeAll(record,'sin','check')" ng-model="record.linktype"  name="LINK_TYPE[VSAT][{{record.FEASIBILITY_ID}}]" value="LINK_TYPE_PRI"></td>
                            <td class="text-center"><input class="chk" type="radio" ng-click="changeAll(record,'sin','check')" ng-model="record.linktype"  name="LINK_TYPE[VSAT][{{record.FEASIBILITY_ID}}]" value="LINK_TYPE_SEC"></td>
                            <td class="text-center"><input class="chk" type="radio" ng-click="changeAll(record,'sin','check')" ng-model="record.linktype"  name="LINK_TYPE[VSAT][{{record.FEASIBILITY_ID}}]" value="LINK_TYPE_TERR"></td>
                        </tr>
                        <tr ng-show="FeasibilityRecord.VSAT.length == 0">
                            <td colspan="13" class="text-center  text-danger bolder">No records Found.</td>
                        </tr>
                    </table>
                </div>
				
				<div id="broadband_div table-responsive"  ng-show="lastMileArray.BROADBAND">
                    <div class="odd"> <h2 class="head-title">&nbsp;Sify BROADBAND Details</h2></div>
                    <table align="center" cellpadding="0" class="broadband_tbl FormTable" cellspacing="0" border="0" width="100%">
                        <tr class="row">
                            <th width="4%" rowspan="2" class="text-center"><input type="checkbox" id='broadband_check' onclick="checkAll('input[name=\'BROADBAND[]\']', this)"></th>
                            <th width="31%" rowspan="2" class="text-center">Address</th>
                            <th width="8%" rowspan="2" class="text-center">City</th>
                            <th width="8%" rowspan="2" class="text-center">Activity</th>
                            <th width="8%" rowspan="2" class="text-center">Bandwidth</th> 
                            <th width="6%" rowspan="2" class="text-center">BROADBAND Length (KM)</th>
                            <th width="7%" rowspan="2" class="text-center">Opex(<b>Annually</b>) (&#8377;)</th>
                            <th width="7%" rowspan="2" class="text-center">Capex (&#8377;)</th>
                            <th width="7%" rowspan="2" class="text-center">Feasibility ID</th>
                            <th width='18%' colspan="4" class="text-center">Link Type</th>                            
                        </tr>
                        <tr class="row"> 
                        <th>Is Hub</th>
                            <th class="text-center">Primary</th>
                            <th class="text-center">Secondary</th>
                            <th class="text-center">Tertiary</th>
                        </tr>
                        <tr class="row"  ng-repeat="record in FeasibilityRecord.BROADBAND" ng-class="{ 'selected': record.include==true }">
                            <td class="text-center">
                                <input ng-model="record.include" ng-change="changeAll(record,'sin','')" ng-checked="record.linktype" type="checkbox" name="BROADBAND[]" value="{{record.FEASIBILITY_ID}}">
                                <!--<span ng-if="record.req_Status !='1'" class="bg-warning text-center radius bolder" style="padding: 5px;">B2</span> 
                                <span ng-if="record.req_Status =='1'" class="bg-success text-center bolder radius" style="padding: 5px;">B1</span>-->
                                <input ng-if="record.include"  type="hidden" name="BROADBAND_Pri[{{record.FEASIBILITY_ID}}]" value="{{record.PrimaryLinkId}}">
                                <input  ng-if="record.include" type="hidden" name="BROADBAND_buck[{{record.FEASIBILITY_ID}}]" value="{{record.req_Status}}">
                                <input  ng-if="record.include" type="hidden" name="BROADBAND_remark" value="{{record.remarks}}">
                            </td>
                            <td>{{record.ADDRESS}}</td>
                            <td class="text-center">{{record.CITY}}</td>
                            <td class="text-center">{{record.ACTIVITY}}</td>
                            <td class="text-center">{{record.BW}}</td>
                            <td class="text-center">
                                <span ng-if="record.req_Status =='1' ">{{record.KM}}</span> 
                                <span ng-if="record.req_Status =='2' && !record.include">{{record.KM}}</span>                                  
                                <input ng-if="record.req_Status =='2' && record.include" placeholder="KM" ng-init="record.KM=0"   name="BROADBAND_KM[{{record.FEASIBILITY_ID}}]" ng-model="record.KM" type="number" class="form-control" ng-change="updateValue(record)">                                    
                            </td>
                            <td class="text-center">                            
                                <span ng-if="record.req_Status =='1' ">{{record.OPEX }}</span> 
                                <span ng-if="record.req_Status =='2' && !record.include">{{record.OPEX}}</span>                                  
                                <input ng-if="record.req_Status =='2' && record.include"  ng-init="record.OPEX=0"  placeholder="Opex"  name="BROADBAND_OPEX[{{record.FEASIBILITY_ID}}]" ng-model="record.OPEX" type="number" class="form-control" ng-change="updateValue(record)">
                            </td>
                            <td class="text-center">                                                       
                                <span ng-if="record.req_Status =='1' ">{{record.CAPEX}}</span> 
                                <span ng-if="record.req_Status =='2' && !record.include">{{record.CAPEX}}</span>                                  
                                <input ng-if="record.req_Status =='2' && record.include" ng-init="record.CAPEX=0" placeholder="Capex" name="BROADBAND_CAPEX[{{record.FEASIBILITY_ID}}]" ng-model="record.CAPEX" type="number" class="form-control" ng-change="updateValue(record)">
                            </td>
                            <td class="text-center">{{record.FEASIBILITY_ID}}</td>
                            <td><input  ng-change="ishub(lt,record)" type="checkbox" ng-model="ishubckbx" name="ishub[]" value="YES" class="hidden ishub">    
                                       </td>
                            <td class="text-center"><input class="chk"  type="radio" ng-click="changeAll(record,'sin','check')" ng-model="record.linktype"  name="LINK_TYPE[BROADBAND][{{record.FEASIBILITY_ID}}]" value="LINK_TYPE_PRI"></td>
                            <td class="text-center"><input class="chk" type="radio" ng-click="changeAll(record,'sin','check')" ng-model="record.linktype"  name="LINK_TYPE[BROADBAND][{{record.FEASIBILITY_ID}}]" value="LINK_TYPE_SEC"></td>
                            <td class="text-center"><input class="chk" type="radio" ng-click="changeAll(record,'sin','check')" ng-model="record.linktype"  name="LINK_TYPE[BROADBAND][{{record.FEASIBILITY_ID}}]" value="LINK_TYPE_TERR"></td>
                        </tr>
                        <tr ng-show="FeasibilityRecord.BROADBAND.length == 0">
                            <td colspan="13" class="text-center  text-danger bolder">No records Found.</td>
                        </tr>
                    </table>
                </div>

				<div id="OFFNET_RF_div table-responsive"  ng-show="lastMileArray.OFFNET_RF">
                    <div class="odd"> <h2 class="head-title">&nbsp; BSO Wireless Details</h2></div>
                    <table align="center" cellpadding="0" class="OFFNET_RF_tbl FormTable" cellspacing="0" border="0" width="100%">
                        <tr class="row">
                            <th width="4%" rowspan="2" class="text-center"><input type="checkbox" id='OFFNET_RF_check' onclick="checkAll('input[name=\'OFFNET_RF[]\']', this)"></th>
                            <th width="31%" rowspan="2" class="text-center">Address</th>
                            <th width="8%" rowspan="2" class="text-center">City</th>
                            <th width="8%" rowspan="2" class="text-center">Activity</th>
                            <th width="8%" rowspan="2" class="text-center">Bandwidth</th> 
                            <th width="6%" rowspan="2" class="text-center">Length (KM)</th>
                            <th width="7%" rowspan="2" class="text-center">Opex(<b>Annually</b>) (&#8377;)</th>
                            <th width="7%" rowspan="2" class="text-center">Capex (&#8377;)</th>
                            <th width="7%" rowspan="2" class="text-center">Feasibility ID</th>
                            <th width='18%' colspan="4" class="text-center">Link Type</th>                            
                        </tr>
                        <tr class="row"> 
                        <th>Is Hub</th>
                            <th class="text-center">Primary</th>
                            <th class="text-center">Secondary</th>
                            <th class="text-center">Tertiary</th>
                        </tr>
                        <tr class="row"  ng-repeat="record in FeasibilityRecord.OFFNET_RF" ng-class="{ 'selected': record.include==true }">
                            <td class="text-center">
                                <input ng-model="record.include" ng-change="changeAll(record,'sin','')" ng-checked="record.Bso" type="checkbox" name="OFFNET_RF[]" value="{{record.FEASIBILITY_ID}}">
                                <!--<span ng-if="record.req_Status !='1'" class="bg-warning text-center radius bolder" style="padding: 5px;">B2</span> 
                                <span ng-if="record.req_Status =='1'" class="bg-success text-center bolder radius" style="padding: 5px;">B1</span>-->
                                <input ng-if="record.include"  type="hidden" name="OFFNET_RF_Pri[{{record.FEASIBILITY_ID}}]" value="{{record.PrimaryLinkId}}">
                                <input  ng-if="record.include" type="hidden" name="OFFNET_RF_buck[{{record.FEASIBILITY_ID}}]" value="{{record.req_Status}}">
                                <input  ng-if="record.include" type="hidden" name="OFFNET_RF_remark[{{record.FEASIBILITY_ID}}]" value="{{record.remarks}}">
								

                            </td>
                            <td>{{record.ADDRESS}}</td>
                            <td class="text-center">{{record.CITY}}</td>
                            <td class="text-center">{{record.ACTIVITY}}</td>
                            <td class="text-center">{{record.BW}}</td>
                            <td class="text-center">
                                <span ng-if="record.req_Status =='1' ">{{record.KM}}</span> 
                                <span ng-if="record.req_Status =='2' && !record.include">{{record.KM}}</span>                                  
                                <input ng-if="record.req_Status =='2' && record.include" placeholder="KM" ng-init="record.KM=0"   name="OFFNET_RF_KM[{{record.FEASIBILITY_ID}}]" ng-model="record.KM" type="number" class="form-control" ng-change="updateValue(record)">
								<input ng-model="record.BSO" ng-if="record.include" type="text" name="BSO_VENDOR_CODE[{{record.FEASIBILITY_ID}}]" value="{{record.BSO}}">                                    
                            </td>
                            <td class="text-center">                            
                                <span ng-if="record.req_Status =='1' ">{{record.OPEX }}</span> 
                                <span ng-if="record.req_Status =='2' && !record.include">{{record.OPEX}}</span>                                  
                                <input ng-if="record.req_Status =='2' && record.include"  ng-init="record.OPEX=0"  placeholder="Opex"  name="OFFNET_RF_OPEX[{{record.FEASIBILITY_ID}}]" ng-model="record.OPEX" type="number" class="form-control" ng-change="updateValue(record)">
                            </td>
                            <td class="text-center">                                                       
                                <span ng-if="record.req_Status =='1' ">{{record.CAPEX}}</span> 
                                <span ng-if="record.req_Status =='2' && !record.include">{{record.CAPEX}}</span>                                  
                                <input ng-if="record.req_Status =='2' && record.include" ng-init="record.CAPEX=0" placeholder="Capex" name="OFFNET_RF_CAPEX[{{record.FEASIBILITY_ID}}]" ng-model="record.CAPEX" type="number" class="form-control" ng-change="updateValue(record)">
                            </td>
                            <td class="text-center">{{record.FEASIBILITY_ID}}</td>
                            <td><input  ng-change="ishub(lt,record)" type="checkbox" ng-model="ishubckbx" name="ishub[]" value="YES" class="hidden ishub">    
                                       </td>
                            <td class="text-center"><input class="chk"  type="radio" ng-click="changeAll(record,'sin','check')" ng-model="record.linktype"  name="LINK_TYPE[OFFNET_RF][{{record.FEASIBILITY_ID}}]" value="LINK_TYPE_PRI"></td>
                            <td class="text-center"><input class="chk" type="radio" ng-click="changeAll(record,'sin','check')" ng-model="record.linktype"  name="LINK_TYPE[OFFNET_RF][{{record.FEASIBILITY_ID}}]" value="LINK_TYPE_SEC"></td>
                            <td class="text-center"><input class="chk" type="radio" ng-click="changeAll(record,'sin','check')" ng-model="record.linktype"  name="LINK_TYPE[OFFNET_RF][{{record.FEASIBILITY_ID}}]" value="LINK_TYPE_TERR"></td>
                        </tr>
                        <tr ng-show="FeasibilityRecord.OFFNET_RF.length == 0">
                            <td colspan="13" class="text-center  text-danger bolder">No records Found.</td>
                        </tr>
                    </table>
                </div>
				
				
				<div id="OFFNET_WIRED_NON_TELCO_div table-responsive"  ng-show="lastMileArray.OFFNET_WIRED_NON_TELCO">
                    <div class="odd"> <h2 class="head-title">&nbsp; BSO Wireline Details</h2></div>
                    <table align="center" cellpadding="0" class="OFFNET_WIRED_NON_TELCO_tbl FormTable" cellspacing="0" border="0" width="100%">
                        <tr class="row">
                            <th width="4%" rowspan="2" class="text-center"><input type="checkbox" id='OFFNET_WIRED_NON_TELCO_check' onclick="checkAll('input[name=\'OFFNET_WIRED_NON_TELCO[]\']', this)"></th>
                            <th width="31%" rowspan="2" class="text-center">Address</th>
                            <th width="8%" rowspan="2" class="text-center">City</th>
                            <th width="8%" rowspan="2" class="text-center">Activity</th>
                            <th width="8%" rowspan="2" class="text-center">Bandwidth</th> 
                            <th width="6%" rowspan="2" class="text-center">OFFNET_WIRED_NON_TELCO Length (KM)</th>
                            <th width="7%" rowspan="2" class="text-center">Opex(<b>Annually</b>) (&#8377;)</th>
                            <th width="7%" rowspan="2" class="text-center">Capex (&#8377;)</th>
                            <th width="7%" rowspan="2" class="text-center">Feasibility ID</th>
                            <th width='18%' colspan="4" class="text-center">Link Type</th>                            
                        </tr>
                        <tr class="row"> 
                        <th>Is Hub</th>
                            <th class="text-center">Primary</th>
                            <th class="text-center">Secondary</th>
                            <th class="text-center">Tertiary</th>
                        </tr>
                        <tr class="row"  ng-repeat="record in FeasibilityRecord.OFFNET_WIRED_NON_TELCO" ng-class="{ 'selected': record.include==true }">
                            <td class="text-center">
                                <input ng-model="record.include" ng-change="changeAll(record,'sin','')" ng-checked="record.linktype" type="checkbox" name="OFFNET_WIRED_NON_TELCO[]" value="{{record.FEASIBILITY_ID}}">
                                <!--<span ng-if="record.req_Status !='1'" class="bg-warning text-center radius bolder" style="padding: 5px;">B2</span> 
                                <span ng-if="record.req_Status =='1'" class="bg-success text-center bolder radius" style="padding: 5px;">B1</span>-->
                                <input ng-if="record.include"  type="hidden" name="OFFNET_WIRED_NON_TELCO_Pri[{{record.FEASIBILITY_ID}}]" value="{{record.PrimaryLinkId}}">
                                <input  ng-if="record.include" type="hidden" name="OFFNET_WIRED_NON_TELCO_buck[{{record.FEASIBILITY_ID}}]" value="{{record.req_Status}}">
                                <input  ng-if="record.include" type="hidden" name="OFFNET_WIRED_NON_TELCO_remark[{{record.FEASIBILITY_ID}}]" value="{{record.remarks}}">
								<input ng-model="record.BSO" ng-if="record.include" type="text" name="BSO_VENDOR_CODE[{{record.FEASIBILITY_ID}}]" value="{{record.BSO}}">
								

                            </td>
                            <td>{{record.ADDRESS}}</td>
                            <td class="text-center">{{record.CITY}}</td>
                            <td class="text-center">{{record.ACTIVITY}}</td>
                            <td class="text-center">{{record.BW}}</td>
                            <td class="text-center">
                                <span ng-if="record.req_Status =='1' ">{{record.KM}}</span> 
                                <span ng-if="record.req_Status =='2' && !record.include">{{record.KM}}</span>                                  
                                <input ng-if="record.req_Status =='2' && record.include" placeholder="KM" ng-init="record.KM=0"   name="OFFNET_WIRED_NON_TELCO_KM[{{record.FEASIBILITY_ID}}]" ng-model="record.KM" type="number" class="form-control" ng-change="updateValue(record)">                                    
                            </td>
                            <td class="text-center">                            
                                <span ng-if="record.req_Status =='1' ">{{record.OPEX }}</span> 
                                <span ng-if="record.req_Status =='2' && !record.include">{{record.OPEX}}</span>                                  
                                <input ng-if="record.req_Status =='2' && record.include"  ng-init="record.OPEX=0"  placeholder="Opex"  name="OFFNET_WIRED_NON_TELCO_OPEX[{{record.FEASIBILITY_ID}}]" ng-model="record.OPEX" type="number" class="form-control" ng-change="updateValue(record)">
                            </td>
                            <td class="text-center">                                                       
                                <span ng-if="record.req_Status =='1' ">{{record.CAPEX}}</span> 
                                <span ng-if="record.req_Status =='2' && !record.include">{{record.CAPEX}}</span>                                  
                                <input ng-if="record.req_Status =='2' && record.include" ng-init="record.CAPEX=0" placeholder="Capex" name="OFFNET_WIRED_NON_TELCO_CAPEX[{{record.FEASIBILITY_ID}}]" ng-model="record.CAPEX" type="number" class="form-control" ng-change="updateValue(record)">
                            </td>
                            <td class="text-center">{{record.FEASIBILITY_ID}}</td>
                            <td><input  ng-change="ishub(lt,record)" type="checkbox" ng-model="ishubckbx" name="ishub[]" value="YES" class="hidden ishub">    
                                       </td>
                            <td class="text-center"><input class="chk"  type="radio" ng-click="changeAll(record,'sin','check')" ng-model="record.linktype"  name="LINK_TYPE[OFFNET_WIRED_NON_TELCO][{{record.FEASIBILITY_ID}}]" value="LINK_TYPE_PRI"></td>
                            <td class="text-center"><input class="chk" type="radio" ng-click="changeAll(record,'sin','check')" ng-model="record.linktype"  name="LINK_TYPE[OFFNET_WIRED_NON_TELCO][{{record.FEASIBILITY_ID}}]" value="LINK_TYPE_SEC"></td>
                            <td class="text-center"><input class="chk" type="radio" ng-click="changeAll(record,'sin','check')" ng-model="record.linktype"  name="LINK_TYPE[OFFNET_WIRED_NON_TELCO][{{record.FEASIBILITY_ID}}]" value="LINK_TYPE_TERR"></td>
                        </tr>
                        <tr ng-show="FeasibilityRecord.OFFNET_WIRED_NON_TELCO.length == 0">
                            <td colspan="13" class="text-center  text-danger bolder">No records Found.</td>
                        </tr>
                    </table>
                </div>
                <div id="offnet_div table-responsive"  ng-show="lastMileArray.Offnet">
                    <div class="odd"><h2 class="head-title">&nbsp;Offnet Wireline Details</h2></div>
                    <table align="center" cellpadding="0" class="offnet_tbl FormTable" cellspacing="0" border="0" width="100%"> 
                        <tr class="row">
                            <th width="4%" rowspan="2" class="text-center"><input type="checkbox" id='fiber_check' onclick="checkAll('input[name=\'Offnet[]\']', this)"></th>
                            <th width="31%" rowspan="2" class="text-center">Address</th>
                            <th width="8%" rowspan="2" class="text-center">City</th>
                            <th width="8%" rowspan="2" class="text-center">Activity</th>
                            <th width="8%" rowspan="2" class="text-center">Bandwidth</th> 
                            <th width="6%" rowspan="2" class="text-center">OTC (&#8377;)</th>
                            <th width="7%" rowspan="2" class="text-center">ARC(<b>Annually</b>) (&#8377;)</th>
                            <th width="7%" rowspan="2" class="text-center">BSO</th>
                            <th width="7%" rowspan="2" class="text-center">Feasibility ID</th>
                            <th width='18%' colspan="4" class="text-center">Link Type</th>                            
                        </tr>
                        <tr class="row"> 
                        <th>Is Hub</th>
                            <th class="text-center">Primary</th>
                            <th class="text-center">Secondary</th>
                            <th class="text-center">Tertiary</th>
                        </tr>
                        <tr class="row"  ng-repeat="record in FeasibilityRecord.Offnet" ng-class="{ 'selected': record.include==true }">
                            <td class="text-center">
                                <input ng-checked="record.linktype" ng-change="changeAll(record,'sin','')" ng-model="record.include" type="checkbox" name="Offnet[{{record.BSO}}][]" value="{{record.FEASIBILITY_ID}}" >
                                <span ng-if="record.req_Status !='1'" class="bg-warning text-center radius bolder" style="padding: 5px;">B2</span> <span ng-if="record.req_Status =='1'" class="bg-success text-center bolder radius" style="padding: 5px;">B1</span>
                                <input  ng-if="record.include" type="hidden" name="Offnet_Pri[{{record.FEASIBILITY_ID}}][{{record.BSO}}]" value="{{record.PrimaryLinkId}}">
                                <input  ng-if="record.include" type="hidden" name="Offnet_buck[{{record.FEASIBILITY_ID}}][{{record.BSO}}]" value="{{record.req_Status}}">
                                <input  ng-if="record.include" type="hidden" name="Offnet_remark" value="{{record.remarks}}">
								

                            </td>                            
                            <td>{{record.ADDRESS}}</td>
                            <td class="text-center">{{record.CITY}}</td>
                            <td class="text-center">{{record.ACTIVITY}}</td>
                            <td class="text-center">{{record.BW}}</td> 
                            <td class="text-center">                            
                                <span ng-if="record.req_Status =='1' ">{{record.OTC}}</span> 
                                <span ng-if="record.req_Status =='2' && !record.include">{{record.OTC}}</span>                                  
                                <input ng-if="record.req_Status =='2' && record.include" ng-init="record.OTC=0" placeholder="OTC"  name="Offnet_OTC[{{record.FEASIBILITY_ID}}][{{record.BSO}}]"  ng-model="record.OTC" type="number" class="form-control" ng-change="updateValue(record)">
                            </td>
                            <td class="text-center">                                                       
                                <span ng-if="record.req_Status =='1' ">{{record.ARC }}</span> 
                                <span ng-if="record.req_Status =='2' && !record.include">{{record.ARC}}</span>                                  
                                <input ng-if="record.req_Status =='2' && record.include" ng-init="record.ARC=0"  placeholder="ARC" name="Offnet_ARC[{{record.FEASIBILITY_ID}}][{{record.BSO}}]" ng-model="record.ARC" type="number" class="form-control" ng-change="updateValue(record)">
                            </td> 
                            <td class="text-center">{{record.BSO}}</td>
                            <td class="text-center">{{record.FEASIBILITY_ID}}</td>
                            <td><input  ng-change="ishub(lt,record)" type="checkbox" ng-model="ishubckbx" name="ishub[]" value="YES"  class="hidden ishub" />    
                                       </td>
                            <td class="text-center"><input class="chk" ng-change="changeAll(record,'sin','check')" ng-model="record.linktype" type="radio" name="LINK_TYPE[Offnet][{{record.FEASIBILITY_ID}}][{{record.BSO}}]" value="LINK_TYPE_PRI"></td>
                            <td class="text-center"><input class="chk" ng-change="changeAll(record,'sin','check')" ng-model="record.linktype" type="radio" name="LINK_TYPE[Offnet][{{record.FEASIBILITY_ID}}][{{record.BSO}}]" value="LINK_TYPE_SEC"></td>
                            <td class="text-center"><input class="chk" ng-change="changeAll(record,'sin','check')" ng-model="record.linktype" type="radio" name="LINK_TYPE[Offnet][{{record.FEASIBILITY_ID}}][{{record.BSO}}]" value="LINK_TYPE_TERR"></td>
                        </tr>
                        <tr ng-show="FeasibilityRecord.Offnet.length == 0">
                            <td colspan="13" class="text-center  text-danger bolder">No records Found.</td>
                        </tr>
                    </table>
                </div> 
                <div id="offnet_div table-responsive"  ng-show="lastMileArray.Vbso">
                    <div class="odd"><h2 class="head-title">&nbsp;BSO VENDOR</h2></div>
                    <table align="center" cellpadding="0" class="offnet_tbl FormTable" cellspacing="0" border="0" width="100%"> 
                        <tr class="row">
                            <th width="4%" rowspan="2" class="text-center">
                            <input type="checkbox" id='fiber_check' onclick="checkAll('input[name=\'Vbso[]\']', this)"></th>
                            <th width="31%" rowspan="2" class="text-center">Address</th>
                            <th width="8%" rowspan="2" class="text-center">City</th>
                            <th width="8%" rowspan="2" class="text-center">Activity</th>
                            <th width="8%" rowspan="2" class="text-center">Bandwidth</th> 
                            <th width="6%" rowspan="2" class="text-center">OTC (&#8377;)</th>
                            <th width="7%" rowspan="2" class="text-center">ARC(<b>Annually</b>) (&#8377;)</th>
                            <th width="7%" rowspan="2" class="text-center">BSO</th>
                            <th width="7%" rowspan="2" class="text-center">Feasibility ID</th>
                            <th width='18%' colspan="4" class="text-center">Link Type</th>                            
                        </tr>
                        <tr class="row"> 
                            <th>Is Hub</th>
                            <th class="text-center">Primary</th>
                            <th class="text-center">Secondary</th>
                            <th class="text-center">Tertiary</th>
                        </tr>
                        <tr class="row"  ng-repeat="record in FeasibilityRecord.Vbso" ng-class="{ 'selected': record.include==true }" ng-if="record.FEAS_OPT =='Wireless Feasible'||record.FEAS_OPT =='Fiber Feasible' || record.FEAS_OPT =='Vendor_Pending'">
                        
                            <td class="text-center">
                                <input ng-checked="record.linktype" ng-change="changeAll(record,'sin','')" ng-model="record.include" type="checkbox" name="Vbso[]" value="{{record.FEASIBILITY_ID}}">
                                <!--<span ng-if="record.req_Status !='1'" class="bg-warning text-center radius bolder" style="padding: 5px;">B2</span> 
                                <span ng-if="record.req_Status =='1'" class="bg-success text-center bolder radius" style="padding: 5px;">B1</span>-->
                                <input  ng-if="record.include" type="hidden" name="Vbso_Pri[{{record.FEASIBILITY_ID}}]" value="{{record.PrimaryLinkId}}">
                                <input  ng-if="record.include" type="hidden" name="Vbso_buck[{{record.FEASIBILITY_ID}}]" value="{{record.req_Status}}">
                                <input  name="FEAS_OPT_LASTMAIL" value="{{record.FEAS_OPT}}" type="hidden" class="form-control" > 
                                <input  ng-if="record.include" type="hidden" name="Vbso_remark" value="{{record.remarks}}">
								

                            </td>                            
                            <td>{{record.ADDRESS}}</td>
                            <td class="text-center">{{record.CITY}}</td>
                            <td class="text-center">{{record.ACTIVITY}}</td>
                            <td class="text-center">{{record.BW}}</td> 
                            <td class="text-center">                            
                                <span ng-if="record.req_Status =='1' ">{{record.OTC}}</span> 
                                <span ng-if="record.req_Status =='2' && !record.include">{{record.OTC}}</span>                                  
                                <input ng-if="record.req_Status =='2' && record.include" ng-init="record.OTC=0" placeholder="OTC"  name="Offnet_OTC[{{record.FEASIBILITY_ID}}][{{record.Vbso}}]"  ng-model="record.OTC" type="number" class="form-control" ng-change="updateValue(record)">
                            </td>
                            <td class="text-center">                                                       
                                <span ng-if="record.req_Status =='1' ">{{record.ARC }}</span> 
                                <span ng-if="record.req_Status =='2' && !record.include">{{record.ARC}}</span>                                  
                                <input ng-if="record.req_Status =='2' && record.include" ng-init="record.ARC=0"  placeholder="ARC" name="Offnet_ARC[{{record.FEASIBILITY_ID}}][{{record.Vbso}}]" ng-model="record.ARC" type="number" class="form-control" ng-change="updateValue(record)">
                            </td> 
                            <td class="text-center">{{record.Vbso}}</td>
                            <td class="text-center">{{record.FEASIBILITY_ID}}</td>
                            <td>
                                       <input  ng-change="ishub(lt,record)" ng-model="ishubckbx" type="checkbox"   name="ishub[]" value="YES" class="hidden ishub" />    
                                       </td>
                            <td class="text-center"><input class="chk" ng-click="changeAll(record,'sin','check')" ng-model="record.linktype" type="radio" name="LINK_TYPE[Vbso][{{record.FEASIBILITY_ID}}]" value="LINK_TYPE_PRI"></td>
                            <td class="text-center"><input class="chk" ng-click="changeAll(record,'sin','check')" ng-model="record.linktype" type="radio" name="LINK_TYPE[Vbso][{{record.FEASIBILITY_ID}}]" value="LINK_TYPE_SEC"></td>
                            <td class="text-center"><input class="chk" ng-click="changeAll(record,'sin','check')" ng-model="record.linktype" type="radio" name="LINK_TYPE[Vbso][{{record.FEASIBILITY_ID}}]" value="LINK_TYPE_TERR"></td>
                        </tr>
                        <tr ng-show="FeasibilityRecord.Vbso.length == 0">
                            <td colspan="13" class="text-center  text-danger bolder">No records Found.</td>
                        </tr>
                    </table>
                </div> 
                
            </form>
        </div>
        <div id="feas_all_div1" class="tab-pane">
            <div id="table-responsive"  >
                <div class="odd"> <h2 >&nbsp;City Wise All Details</h2></div>
                <table align="center" cellpadding="0" class="feas_all_tbl FormTable" cellspacing="0" border="0" width="100%">
                    <tr class="row"> 
                        <th width="12%">City</th>
                        <th width="35%">Address</th>                        
                        <th>Activity</th>
                        <th>Bandwidth</th>  
                        <th>Feasibility ID</th>
                        <th width="12%">Raised Date</th>
                    </tr> 
                    <tr class="row" ng-repeat-start="record in FeasibilityRecord.Feas_all" id="" >                            
                        <td><b>{{record.INFO.CITY}}</b></td>
                        <td>{{record.INFO.ADDRESS}}</td>
                        <td>{{record.INFO.ACTIVITY}}</td>
                        <td>{{record.INFO.BW}}</td>
                        <td>{{record.INFO.FEASIBILITY_ID}}</td>
                        <td>{{record.INFO.CREATED_DATE}}</td>
                    </tr>
                    <tr class="row" ng-repeat-end> 
                        <td colspan="6">
                            <table align="center" cellpadding="0" class="FormTable" cellspacing="0" border="0" width="100%">
                                <tbody>
                                    <tr class="row">
                                        <th width="4%"></th>
                                        <th width="10%">Lastmile</th>
                                        <th>Tower Type/ Height </th>
                                        <th>Fiber - Length (KM)/CAPEX/OPEX(<b>Annually</b>)(₹)</th>
                                        <th>BSO/OTC/ARC(<b>Annually</b>)(₹)</th>
                                        <th>Option</th>
                                        <th>Remarks</th>
                                        <th style="width:10%;">Completed Date</th>
                                        <th>Is Hub</th>
                                        <th>Pri</th>
                                        <th>Sec</th>
                                        <th>Terr</th>
                                    </tr>
                                    <tr class="row" ng-repeat="lt in record.LASTMILEVAL" ng-class="{ 'selected': lt.include==true }">
                                        <td class="text-center">
											<input  ng-if="(lt.LASTMILE == 'Wireless' || lt.LASTMILE == 'VSAT' || lt.LASTMILE == 'BROADBAND' || lt.LASTMILE == 'OFFNET_RF' ) && (lt.FEAS_OPT=='Feasible' || lt.FEAS_OPT=='Fiber Feasible'|| lt.FEAS_OPT=='Wireless Feasible' || lt.FEAS_OPT=='Ethernet Drop' || lt.FEAS_OPT=='Feasible on Ethernet drop'|| lt.FEAS_OPT=='Non Feasible' || lt.FEAS_OPT=='Feasible with New AP'  ||
											lt.FEAS_OPT=='Feasible with Radio upgrade' ||
											lt.FEAS_OPT=='Feasible with Existing AP' || lt.FEAS_OPT=='Backhaul to upgrade' || lt.FEAS_OPT=='Sectors to add / optimize' || lt.FEAS_OPT === 'Feasible with New AP (Appx Mast)'|| lt.FEAS_OPT=='Feasible with Existing AP (Appx Mast)' || lt.FEAS_OPT=='Pending' || lt.FEAS_OPT=='ETHERNET DROP SIFY BSTN' || lt.FEAS_OPT=='Feasible-Existing Setup')&& ( (lt.req_Status !='1' && lt.AGEING > 7 && lt.VBSO_FEASIBLE == 'N' && (lt.FEAS_OPT=='Non Feasible' || lt.FEAS_OPT=='Pending' ) ) || ((lt.req_Status =='1' && lt.AGEING >= 0)) )" ng-checked="lt.linktype" ng-change="changeAll('lt','all','')" type="checkbox" ng-model="lt.include" name="{{lt.LASTMILE}}[]"   value="{{record.INFO.FEASIBILITY_ID}}" class="all" ng-disabled="x.FEAS_OPT == 'disabled'">
											<input  ng-if="(lt.LASTMILE == 'Fiber' || lt.LASTMILE == 'Offnet' || lt.LASTMILE == 'Vbso' || lt.LASTMILE == 'OFFNET_WIRED_NON_TELCO' ) && (lt.FEAS_OPT=='Feasible'|| lt.FEAS_OPT=='Fiber Feasible' || lt.FEAS_OPT=='Wireless Feasible' || lt.FEAS_OPT=='Ethernet Drop'|| lt.FEAS_OPT=='Feasible on Ethernet drop' || lt.FEAS_OPT=='Non Feasible' || lt.FEAS_OPT=='Not Feasible'|| lt.FEAS_OPT=='Feasible with New AP' || lt.FEAS_OPT === 'Feasible with New AP (Appx Mast)' || lt.FEAS_OPT=='Feasible with Existing AP (Appx Mast)' || lt.FEAS_OPT=='Pending' || lt.FEAS_OPT=='ETHERNET DROP SIFY POP')&& ( (lt.req_Status !='1' && lt.AGEING > 21 && lt.FEAS_OPT=='Pending'  ) || ((lt.req_Status =='1' && lt.AGEING >= 0)) )" ng-checked="lt.linktype" ng-change="changeAll('lt','all','')" type="checkbox" ng-model="lt.include" name="{{lt.LASTMILE}}[]"   value="{{record.INFO.FEASIBILITY_ID}}" class="all" ng-disabled="x.FEAS_OPT == 'disabled'"> 
                                        </td>
                                        <td>
                                       <span ng-if="lt.LASTMILE=='Vbso'"> 
                                           <span ng-if="lt.FEAS_OPT=='Fiber Feasible'">BSO Wireline</span>
                                           <span ng-if="lt.FEAS_OPT=='Wireless Feasible'">BSO Wireless</span>
                                           <span ng-if="lt.FEAS_OPT=='Vendor_Pending'">Third Party</span>
                                           <input  name="FEAS_OPT_LASTMAIL" value="{{lt.FEAS_OPT}}" type="hidden" class="form-control" >     
                                       </span>
                                       <span ng-if="lt.LASTMILE!=='Vbso' && lt.LASTMILE!='Wireless' && lt.LASTMILE!=='Fiber'"> {{lt.LASTMILE}}</span>
                                       
									   
									   <span ng-if="lt.LASTMILE=='Fiber' && lt.FEAS_OPT=='Ethernet Drop'">Ethernet Drop Sify POP</span>
									   
									   <span ng-if="lt.LASTMILE=='Fiber' && lt.FEAS_OPT=='ETHERNET DROP SIFY POP'">Ethernet Drop Sify POP</span>
									   
									   
									   <span ng-if="(lt.LASTMILE=='Fiber' && lt.FEAS_OPT != 'Ethernet Drop') && (lt.LASTMILE=='Fiber' && lt.FEAS_OPT != 'ETHERNET DROP SIFY POP')">{{lt.LASTMILE}}</span>  
									   
									   <span ng-if="lt.LASTMILE=='Wireless' && lt.FEAS_OPT=='ETHERNET DROP SIFY BSTN'">Ethernet Drop Sify BSTN</span>
									    
										<span ng-if="lt.LASTMILE=='Wireless' && lt.FEAS_OPT!='ETHERNET DROP SIFY BSTN'">Sify RF							   
									   </span>  									   
                                </td>
                                        <td><span ng-if="lt.req_Status =='1' || lt.LASTMILE !='Wireless'">{{lt.TOWER_TYPE}}/</span> 
                                            <span ng-if="lt.req_Status =='2' && !lt.include && lt.LASTMILE =='Wireless'">{{lt.TOWER_TYPE}}/</span> 
                                            <select name="Wireless_TowerType_t[{{record.FEASIBILITY_ID}}]" ng-if="lt.req_Status =='2' && lt.include && lt.LASTMILE =='Wireless'"  ng-model="lt.TOWER_TYPE"  ng-change="lt.ltype=MasterHeight[lt.TOWER_TYPE];updateValues(lt)">
                                                <option ng-repeat="option in MastType " value="{{option}}">{{option}}</option>
                                            </select>
                                            <span ng-if="lt.req_Status =='1' || lt.LASTMILE !='Wireless' ">{{lt.TOWER_HEIGHT}}</span> 
                                            <span ng-if="lt.req_Status =='2' && !lt.include && lt.LASTMILE =='Wireless'">{{lt.TOWER_HEIGHT}}</span>                                  
                                            <select ng-if="lt.req_Status =='2' && lt.include && lt.LASTMILE =='Wireless'"  name="Wireless_TowerHeight2[{{lt.FEASIBILITY_ID}}]" ng-model="lt.TOWER_HEIGHT" ng-change="updateValues(lt)">
                                                <option ng-repeat="option in lt.ltype " value="{{option}}">{{option}}</option>
                                            </select>
                                       
                                            <!--<span ng-if="lt.req_Status =='2' && !lt.include && lt.LASTMILE =='Vbso'">{{lt.TOWER_TYPE}}/</span> -->
                                            <select name="Wireless_TowerType_t[{{record.FEASIBILITY_ID}}]" ng-if="lt.req_Status =='2' && lt.include && lt.LASTMILE =='Vbso'"  ng-model="lt.TOWER_TYPE"  ng-change="lt.ltype=MasterHeight[lt.TOWER_TYPE];updateValues(lt)">
                                                <option ng-repeat="option in MastType " value="{{option}}">{{option}}</option>
                                            </select>
                                           
                                            <!--<span ng-if="lt.req_Status =='2' && !lt.include && lt.LASTMILE =='Vbso'">{{lt.TOWER_HEIGHT}}</span>-->                                  
                                            <select ng-if="lt.req_Status =='2' && lt.include && lt.LASTMILE =='Vbso'"  name="Vbso_TowerHeight2[{{lt.FEASIBILITY_ID}}]" ng-model="lt.TOWER_HEIGHT" ng-change="updateValues(lt)">
                                                <option ng-repeat="option in lt.ltype " value="{{option}}">{{option}}</option>
                                            </select>
                                        </td>
                                        <td> 
                                            <span ng-if="lt.req_Status =='1' || lt.LASTMILE !='Fiber'">{{lt.KM}}/</span> 
                                            <span ng-if="lt.req_Status =='2' && !lt.include && lt.LASTMILE =='Fiber'">{{lt.KM}}/</span>                                  
                                            <input ng-if="lt.req_Status =='2' && lt.include && lt.LASTMILE =='Fiber'" placeholder="KM"  name="Fiber_KM_2[{{lt.FEASIBILITY_ID}}]" ng-model="lt.KM" ng-init="lt.KM=0" type="number" class="form-control" ng-change="updateValues(lt)">  
											
                                            <span ng-if="lt.req_Status =='1'  || lt.LASTMILE !='Fiber'">{{lt.CAPEX}}/</span> 
                                            <span ng-if="lt.req_Status =='2' && !lt.include && lt.LASTMILE =='Fiber'">{{lt.CAPEX}}/</span>                                  
                                            <input ng-if="lt.req_Status =='2' && lt.include  && lt.LASTMILE =='Fiber'" placeholder="Capex" name="Fiber_OPEX_2[{{lt.FEASIBILITY_ID}}]" ng-model="lt.CAPEX" ng-init="lt.CAPEX=0" type="number" class="form-control" ng-change="updateValues(lt)">  
											
                                            <span ng-if="lt.req_Status =='1'  || lt.LASTMILE !='Fiber'">{{lt.OPEX }}</span> 
                                            <span ng-if="lt.req_Status =='2' && !lt.include && lt.LASTMILE =='Fiber'">{{lt.OPEX}}</span>                                  
                                            <input ng-if="lt.req_Status =='2' && lt.include  && lt.LASTMILE =='Fiber'" placeholder="Opex"  name="Fiber_OPEX_2[{{lt.FEASIBILITY_ID}}]" ng-model="lt.OPEX" ng-init="lt.OPEX=0" type="number" class="form-control" ng-change="updateValues(lt)">
                                                                                             
                                            
                                        </td>
                                        <td>{{lt.BSO}}<input ng-model="lt.BSO" ng-if="lt.include" type="hidden" name="BSO_VENDOR_CODE[{{lt.FEASIBILITY_ID}}]" value="{{lt.BSO}}">/<span ng-if="lt.req_Status =='1' || lt.LASTMILE !='Offnet'">{{lt.OTC}}/</span> 
                                            <span ng-if="lt.req_Status =='2' && !lt.include && lt.LASTMILE =='Offnet'">{{lt.OTC}}/</span>                                  
                                            <input ng-if="lt.req_Status =='2' && lt.include  && lt.LASTMILE =='Offnet'" placeholder="ARC"  name="Offnet_OTC_2[{{lt.FEASIBILITY_ID}}][{{lt.BSO}}]" ng-model="lt.OTC" ng-init="lt.OTC=0" type="number" class="form-control" ng-change="updateValues(lt)">

                                            <span ng-if="lt.req_Status =='1' || lt.LASTMILE !='Offnet'">{{lt.ARC }}</span> 
                                            <span ng-if="lt.req_Status =='2' && !lt.include && lt.LASTMILE =='Offnet'">{{lt.ARC}}</span>                                  
                                            <input ng-if="lt.req_Status =='2' && lt.include  && lt.LASTMILE =='Offnet'" placeholder="Capex" name="Offnet_ARC_2[{{lt.FEASIBILITY_ID}}]" ng-model="lt.ARC" type="number" ng-init="lt.ARC=0" class="form-control" ng-change="updateValues(lt)">
                                     <span ng-if="lt.req_Status =='2' && !lt.include && lt.LASTMILE =='Vbso'">{{lt.OTC}}/</span>                             
                                            <input ng-if="lt.req_Status =='2' && lt.include  && lt.LASTMILE =='Vbso'" placeholder="ARC"  name="Offnet_OTC_2[{{lt.FEASIBILITY_ID}}][{{lt.Vbso}}]" ng-model="lt.OTC" ng-init="lt.OTC=0" type="number" class="form-control" ng-change="updateValues(lt)">

                                            <span ng-if="lt.req_Status =='1' || lt.LASTMILE =='Vbso'">{{lt.ARC }}</span> 
                                            <span ng-if="lt.req_Status =='2' && !lt.include && lt.LASTMILE =='Vbso'">{{lt.ARC}}</span>                                
                                            <input ng-if="lt.req_Status =='2' && lt.include  && lt.LASTMILE =='Vbso'" placeholder="Capex" name="Offnet_ARC_2[{{lt.FEASIBILITY_ID}}]" ng-model="lt.ARC" type="number" ng-init="lt.ARC=0" class="form-control" ng-change="updateValues(lt)">
                                        </td>
                                        <td><span ng-if="lt.FEAS_OPT=='Vendor_Pending'">Pending</span>
                                        <span ng-if="lt.FEAS_OPT!='Vendor_Pending'">{{lt.FEAS_OPT}}</span> 
                                    </td>
                                        <td width="35%">{{lt.REMARKS}}</td>
                                        <td>{{lt.COMPLETED_DATE}}</td>
										<!--
                                        <td ng-if="lt.LASTMILE != 'Offnet'"><input  ng-change="changeAll(lt,'all','check')" ng-model="lt.linktype"    type="radio" name="LINK_TYPE[{{lt.LASTMILE}}][{{lt.FEASIBILITY_ID}}][]_a" value="LINK_TYPE_PRI" rel="LINK_TYPE[{{lt.LASTMILE}}][{{lt.FEASIBILITY_ID}}][]"></td>
                                        <td ng-if="lt.LASTMILE != 'Offnet'"><input  ng-change="changeAll(lt,'all','check')" ng-model="lt.linktype"   type="radio" name="LINK_TYPE[{{lt.LASTMILE}}][{{lt.FEASIBILITY_ID}}][]_a" value="LINK_TYPE_SEC" rel="LINK_TYPE[{{lt.LASTMILE}}][{{lt.FEASIBILITY_ID}}][]"></td>
                                        <td ng-if="lt.LASTMILE != 'Offnet'"><input  ng-change="changeAll(lt,'all','check')" ng-model="lt.linktype"    type="radio" name="LINK_TYPE[{{lt.LASTMILE}}][{{lt.FEASIBILITY_ID}}][]_a" value="LINK_TYPE_TERR" rel="LINK_TYPE[{{lt.LASTMILE}}][{{lt.FEASIBILITY_ID}}][]"></td>
										-->
                                        <td>
                                       <input  ng-change="ishub(lt,record)" type="checkbox" ng-model="ishubckbx" name="ishub[]" value="YES" class="hidden ishub" />    
                                       </td>
                                        <td ng-if="lt.LASTMILE != 'Offnet' && ( ((lt.LASTMILE == 'Wireless' || lt.LASTMILE == 'VSAT' || lt.LASTMILE == 'BROADBAND' || lt.LASTMILE == 'OFFNET_RF') && ( (lt.req_Status !='1' && lt.AGEING > 7 && lt.VBSO_FEASIBLE == 'N' && (lt.FEAS_OPT=='Non Feasible' || lt.FEAS_OPT=='Pending') ) || ((lt.req_Status =='1' && lt.AGEING >= 0))))  || ((lt.LASTMILE == 'Fiber' || lt.LASTMILE == 'OFFNET_WIRED_NON_TELCO') && ( (lt.req_Status !='1' && lt.AGEING > 21 && lt.FEAS_OPT=='Pending' ) || ((lt.req_Status =='1' && lt.AGEING >= 0)))) || ((lt.LASTMILE == 'Vbso' && lt.LML_TYPE == 'BSO Wireless') && (lt.req_Status =='1' && lt.AGEING >= 0)) || ((lt.LASTMILE == 'Vbso' && lt.LML_TYPE == 'BSO Wireline') && (lt.req_Status =='1' && lt.AGEING >= 0)) )"><input  ng-click="changeAll(lt,'all','check')" ng-model="lt.linktype"    type="radio" name="LINK_TYPE[{{lt.LASTMILE}}][{{lt.FEASIBILITY_ID}}][]_a" value="LINK_TYPE_PRI" rel="LINK_TYPE[{{lt.LASTMILE}}][{{lt.FEASIBILITY_ID}}][]"></td>
                                        <td ng-if="lt.LASTMILE != 'Offnet' && ( ((lt.LASTMILE == 'Wireless' || lt.LASTMILE == 'VSAT' || lt.LASTMILE == 'BROADBAND' || lt.LASTMILE == 'OFFNET_RF') && ( (lt.req_Status !='1' && lt.AGEING > 7 && lt.VBSO_FEASIBLE == 'N' && (lt.FEAS_OPT=='Non Feasible' || lt.FEAS_OPT=='Pending') ) || ((lt.req_Status =='1' && lt.AGEING >= 0))))  || ((lt.LASTMILE == 'Fiber' || lt.LASTMILE == 'OFFNET_WIRED_NON_TELCO') && ( (lt.req_Status !='1' && lt.AGEING > 21 && lt.FEAS_OPT=='Pending' ) || ((lt.req_Status =='1' && lt.AGEING >= 0)))) || ((lt.LASTMILE == 'Vbso' && lt.LML_TYPE == 'BSO Wireless') && (lt.req_Status =='1' && lt.AGEING >= 0)) || ((lt.LASTMILE == 'Vbso' && lt.LML_TYPE == 'BSO Wireline') && (lt.req_Status =='1' && lt.AGEING >= 0)) )"><input  ng-click="changeAll(lt,'all','check')" ng-model="lt.linktype"   type="radio" name="LINK_TYPE[{{lt.LASTMILE}}][{{lt.FEASIBILITY_ID}}][]_a" value="LINK_TYPE_SEC" rel="LINK_TYPE[{{lt.LASTMILE}}][{{lt.FEASIBILITY_ID}}][]"></td>
                                        <td ng-if="lt.LASTMILE != 'Offnet' && ( ((lt.LASTMILE == 'Wireless' || lt.LASTMILE == 'VSAT' || lt.LASTMILE == 'BROADBAND' || lt.LASTMILE == 'OFFNET_RF') && ( (lt.req_Status !='1' && lt.AGEING > 7 && lt.VBSO_FEASIBLE == 'N' && (lt.FEAS_OPT=='Non Feasible' || lt.FEAS_OPT=='Pending')) || ((lt.req_Status =='1' && lt.AGEING >= 0))))  || ((lt.LASTMILE == 'Fiber' || lt.LASTMILE == 'OFFNET_WIRED_NON_TELCO') && ( (lt.req_Status !='1' && lt.AGEING > 21 && lt.FEAS_OPT=='Pending' ) || ((lt.req_Status =='1' && lt.AGEING >= 0)))) || ((lt.LASTMILE == 'Vbso' && lt.LML_TYPE == 'BSO Wireless') && (lt.req_Status =='1' && lt.AGEING >= 0)) || ((lt.LASTMILE == 'Vbso' && lt.LML_TYPE == 'BSO Wireline') && (lt.req_Status =='1' && lt.AGEING >= 0)) )"><input  ng-click="changeAll(lt,'all','check')" ng-model="lt.linktype"    type="radio" name="LINK_TYPE[{{lt.LASTMILE}}][{{lt.FEASIBILITY_ID}}][]_a" value="LINK_TYPE_TERR" rel="LINK_TYPE[{{lt.LASTMILE}}][{{lt.FEASIBILITY_ID}}][]"></td>
                                  
										
                                        <td ng-if="lt.LASTMILE == 'Offnet' && ( (lt.req_Status !='1' && lt.AGEING > 21 && lt.VBSO_FEASIBLE == 'N' && (lt.FEAS_OPT=='Non Feasible' || lt.FEAS_OPT=='Pending')) || ((lt.req_Status =='1' && lt.AGEING >= 0)))"><input  ng-click="changeAll(lt,'all','check')" ng-model="lt.linktype"   type="radio" name="LINK_TYPE[{{lt.LASTMILE}}][{{lt.FEASIBILITY_ID}}][{{lt.Vbso}}][]_a" value="LINK_TYPE_PRI" rel="LINK_TYPE[{{lt.LASTMILE}}][{{lt.FEASIBILITY_ID}}][{{lt.INFO.Vbso}}][]"></td>
                                        <td ng-if="lt.LASTMILE == 'Offnet' && ( (lt.req_Status !='1' && lt.AGEING > 21 && lt.VBSO_FEASIBLE == 'N' && (lt.FEAS_OPT=='Non Feasible' || lt.FEAS_OPT=='Pending')) || ((lt.req_Status =='1' && lt.AGEING >= 0)))"><input  ng-click="changeAll(lt,'all','check')" ng-model="lt.linktype"    type="radio" name="LINK_TYPE[{{lt.LASTMILE}}][{{lt.FEASIBILITY_ID}}][{{lt.Vbso}}][]_a" value="LINK_TYPE_SEC" rel="LINK_TYPE[{{lt.LASTMILE}}][{{lt.FEASIBILITY_ID}}][{{lt.INFO.Vbso}}][]"></td>
                                        <td ng-if="lt.LASTMILE == 'Offnet' && ( (lt.req_Status !='1' && lt.AGEING > 21 && lt.VBSO_FEASIBLE == 'N' && (lt.FEAS_OPT=='Non Feasible' || lt.FEAS_OPT=='Pending')) || ((lt.req_Status =='1' && lt.AGEING >= 0)))"><input ng-click="changeAll(lt,'all','')" ng-model="lt.linktype"    type="radio" name="LINK_TYPE[{{lt.LASTMILE}}][{{lt.FEASIBILITY_ID}}][{{lt.Vbso}}][]_a" value="LINK_TYPE_TERR" rel="LINK_TYPE[{{lt.LASTMILE}}][{{lt.FEASIBILITY_ID}}][{{lt.INFO.Vbso}}][]"></td>
										
										<td ng-if="lt.LASTMILE != 'Offnet' && ( (lt.LASTMILE == 'Wireless' && ( (lt.req_Status !='1' && lt.AGEING < 7 && lt.VBSO_FEASIBLE == 'N' && (lt.FEAS_OPT=='Non Feasible' || lt.FEAS_OPT=='Pending' )) ))  )" colspan="3"><b>Please see the Note</b></td>
										<td ng-if="lt.LASTMILE != 'Offnet' && ( (lt.LASTMILE == 'Wireless' && ( (lt.req_Status !='1' && lt.VBSO_FEASIBLE == 'Y' && (lt.FEAS_OPT=='Non Feasible' || lt.FEAS_OPT=='Pending' )) ))  )" colspan="3">&nbsp;</td>
										<td ng-if="lt.LASTMILE != 'Offnet' && (lt.LASTMILE == 'Fiber' && (lt.req_Status !='1' && lt.AGEING <= 21 && lt.FEAS_OPT=='Pending'))" colspan="3">Please see the Note</td>
										<td ng-if="lt.LASTMILE == 'Offnet' && (lt.LASTMILE == 'Offnet' && (lt.req_Status !='1' && lt.AGEING <= 21 && lt.FEAS_OPT=='Pending'))" colspan="3">Please see the Note</td>
										

                                    </tr>
                                    <tr style="background-color:#FFD700;" ng-repeat="lt in record.LASTMILEVAL" ng-class="{ 'selected': lt.include==true }" >
                                        <td style="color: red;" ng-if="lt.LASTMILE != 'Offnet' && ( (lt.LASTMILE == 'Wireless' && ( (lt.req_Status !='1' && lt.AGEING < 7 && lt.VBSO_FEASIBLE == 'N' && (lt.FEAS_OPT=='Non Feasible' || lt.FEAS_OPT=='Pending' )) ))  )"><b>Note</b></td>
										<td style="color: red;" ng-if="lt.LASTMILE != 'Offnet' && ( (lt.LASTMILE == 'Fiber' && ( (lt.req_Status !='1' && lt.AGEING < 21 && lt.FEAS_OPT=='Pending') ))  )"><b>Note</b></td>
										<td style="color: red;" ng-if="lt.LASTMILE == 'Offnet' && ( (lt.LASTMILE == 'Offnet' && ( (lt.req_Status !='1' && lt.AGEING < 21 && lt.FEAS_OPT=='Pending') ))  )"><b>Note</b></td>
                                        <td  colspan="11" style="color: red; font-size:14px;" ng-if="lt.LASTMILE != 'Offnet' && ( (lt.LASTMILE == 'Wireless' && ( (lt.req_Status !='1' && lt.AGEING < 7 && lt.VBSO_FEASIBLE == 'N' && (lt.FEAS_OPT=='Non Feasible' || lt.FEAS_OPT=='Pending' )) ))  )"><b>Wirelesss : The TAT to complete the feasibility it not yet over.  Only after the TAT period is over, you can initiate request to BDM for assumed feasibility.  TAT for this ends by: {{lt.TAT_END_DATE}}</b></td>
										<td  colspan="11" style="color: red; font-size:14px;" ng-if="lt.LASTMILE != 'Offnet' && ( (lt.LASTMILE == 'Fiber' && ( (lt.req_Status !='1' && lt.AGEING < 21 && lt.FEAS_OPT=='Pending' ) ))  )"><b>Wiredline The TAT to complete the feasibility it not yet over.  Only after the TAT period is over, you can initiate request to BDM for assumed feasibility.  TAT for this ends by: {{lt.TAT_END_DATE}}</b></td>
										<td  colspan="11" style="color: red; font-size:14px;" ng-if="lt.LASTMILE == 'Offnet' && ( (lt.LASTMILE == 'Offnet' && ( (lt.req_Status !='1' && lt.AGEING < 21 && lt.FEAS_OPT=='Pending' ) ))  )"><b>OFFNET : The TAT to complete the feasibility it not yet over.  Only after the TAT period is over, you can initiate request to BDM for assumed feasibility.  TAT for this ends by: {{lt.TAT_END_DATE}}</b></td>
                                    </tr>
                                </tbody>
                            </table>
                            <div class="prim_div text-right" ng-show="record.INFO.primary">
                                <label> Please enter Primary Link Id : </label> 
                                <input type="text" name="prim_link" readonly="readonly" value="{{record.INFO.PrimaryLinkId}}"> &nbsp; <a href="#" ng-click="showprimaryLinks(record,$index)" class="Primarylink btn" rel="Prim_LINK_TYPE[Wireless][425954][]">Select Primary Link</a>
                            </div>
                        </td>
                    </tr>
                    <tr ng-show="FeasibilityRecord.Feas_all.length == 0">
                        <td colspan="6" class="text-center  text-danger bolder">No records Found.</td>
                    </tr>
                </table> 
            </div>
        </div>
    </div>
</div>