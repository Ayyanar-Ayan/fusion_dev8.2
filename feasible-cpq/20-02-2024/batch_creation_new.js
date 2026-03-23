/***********************************************
# ORGANIZATION : SIFY TECHNOLOGIES LIMITED
# DEVELOPED BY : Manikandan
# DATE         : Jul - 13TH 2016
# DESCRIPTION  : Batch Creation
# UPDATED BY   : Manikandan
# UPDATED ON   : 13-JUL-2016
********************************************/
//Wizard Script 
$(document).ready(function () {
    var navListItems = $('div.setup-panel div a'),
            allWells = $('.setup-content'),
            allNextBtn = $('.nextBtn'),
            allPrevBtn = $('.prevBtn');
    allWells.hide();
    navListItems.click(function (e) {
        e.preventDefault();
        var $target = $($(this).attr('href')),
                $item = $(this);
        //navListItems.
        if (!$item.hasClass('disabled')) {
            navListItems.removeClass('btn-primary').addClass('btn-default').addClass("disabled");
            $item.addClass('btn-primary').removeClass('disabled');
            allWells.hide();
            $target.show();
            $target.find('input:eq(0)').focus();
        }
        if ($item.hasClass('Completed')) { 
            allWells.hide();
            $target.show(); 
        }
    });
    allNextBtn.click(function () {
        var curStep = $(this).closest(".setup-content"),
                curStepBtn = curStep.attr("id"),
                nextStepWizard = $('div.setup-panel div a[href="#' + curStepBtn + '"]').parent().next().children("a"),
                curInputs = curStep.find("input[type='text'],input[type='url']"),
                isValid = true;

        $(".form-group").removeClass("has-error");
        for (var i = 0; i < curInputs.length; i++) {
            if (!curInputs[i].validity.valid) {
                isValid = false;
                $(curInputs[i]).closest(".form-group").addClass("has-error");
            }
        }

        if (isValid)
        {
            nextStepWizard.removeAttr('disabled').removeClass("disabled").trigger('click');
            $('div.setup-panel div a[href="#' + curStepBtn + '"]').addClass("Completed");
        }
    });
    allPrevBtn.click(function () {
        var curStep = $(this).closest(".setup-content"),
                curStepBtn = curStep.attr("id"),
                prevStepWizard = $('div.setup-panel div a[href="#' + curStepBtn + '"]').parent().prev().children("a");

        $(".form-group").removeClass("has-error");
        prevStepWizard.removeAttr('disabled').removeClass('disabled').trigger('click');
    });
    $('div.setup-panel div a.btn-primary').trigger('click');
});
// Ancular JS

var BatchGrid = angular.module('batch_app', ['ui.bootstrap']);
     
    BatchGrid.controller("RecordCtrl", function($scope,$http) {  
    $scope.Customer={};
    $scope.BatchId='';
    $scope.BatchCount ='';
    $scope.Section = false;
    $scope.history = [];     
    $scope.addBtn = "Add";
    $scope.addIcon = "plus";
    $scope.batchGen = false;
    $scope.UserTypeList ='';
    $scope.FeasCount = 0;
    $scope.FeasibilityRecord = [];
    $scope.SelectedList = {};
    $scope.SelectedFeas = '';
    $scope.hash_key ='';
    $scope.batchList = {"review":{"batch_id":""}};
    $scope.LinkDetails ={};
    $scope.lastMileTypes = []; //{ name: 'Wireless' }
	//$scope.lastMileTypes = { name: 'Wireless' }; 
	$scope.lastMileArray = {Wireless:0, Fiber:0, VSAT:0, BROADBAND:0, Vbso:0,OFFNET_RF:0,OFFNET_WIRED_NON_TELCO:0};
    $scope.ishubval = [];
    $scope.ishubckbx = [];
    $scope.pushdata = [];
    $scope.tabselection = ''; 
    $scope.BatchQueryParam = {};
    $scope.batchApproval = true;
    $scope.bdmApproval = false;
    $scope.Addrecord = function(){         
        if($scope.addBtn === "Add")
        {
            $scope.addIcon = "minus";
            $scope.addBtn = "Hide";
        }else
        {
            $scope.addIcon = "plus";
            $scope.addBtn = "Add";
        } 
    }
//    $scope.TowerType=["Pole","Wall Mount","Tripod","Tower"];
//    $scope.TowerMe = ["Pole"["1","2","3","4","5","6","7","8","9"]];
//    $rootScope.$watch("MastType", function(){
//        console.log($scope.MastType);
//     },1000);; 
    
    $scope.TotalSelected = function () {
        var Count = 0; 
        angular.forEach($scope.FeasibilityRecord.Wireless, function (record) {
            if (record.include) {
                Count ++;
            }
        }); 
        angular.forEach($scope.FeasibilityRecord.Fiber, function (record) {
            if (record.include) {
                Count ++;
            }
        }); 
        angular.forEach($scope.FeasibilityRecord.Offnet, function (record) {
            if (record.include) {
                Count ++;
            }
        });  
        angular.forEach($scope.FeasibilityRecord.Vbso, function(record) {
            if (record.include) {
                Count++;
            }
        });
		angular.forEach($scope.FeasibilityRecord.VSAT, function(record) {
            if (record.include) {
                Count++;
            }
        });
		angular.forEach($scope.FeasibilityRecord.BROADBAND, function(record) {
            if (record.include) { 
                Count++;
            }
        });
		angular.forEach($scope.FeasibilityRecord.OFFNET_RF, function(record) {
            if (record.include) { 
                Count++;
            }
        });
		angular.forEach($scope.FeasibilityRecord.OFFNET_WIRED_NON_TELCO, function(record) {
            if (record.include) { 
                Count++;
            }
        });
        return Count;
    };
    $scope.customerSection = function()
    {
        $scope.tabselection ='';
        prevTab($("#feas_sel_form"));
    }
    $scope.feasibilitySection = function()
    {
        $scope.tabselection ='customer';
        prevTab($("#ProposalForm"));
    }
    $scope.Delete = function (index) {
        if ($scope.history.length === 10)
            $scope.history.shift();
        $scope.history.push($scope.records[index]);
        $scope.records.splice(index, 1);
    }; 
    $scope.Reset = function () {
        jQuery("#UserId").tokenInput("remove");
        $scope.UserName = '';
        $scope.UserTypeList = ''; 
    }
    $scope.BatchCreation = function () { 
        var customerForm = $("#cpqCustForm").serialize();
        var FeasibilityForm = $("#feas_sel_form").serialize(); 
        showLoader("Creating Batch..");
        $http.post('customer_new.php?type=CreateBatch',{data:customerForm+'&'+FeasibilityForm})//.('ajax.php', datas, config)
        .success(function (data, status, headers, config) {  
            hideLoader();
            nextTab($("#feas_sel_form"));
            $scope.tabselection = 'batchList';
            $scope.batchGen = true;
            $scope.batchList = data;
            $scope.hash_key = $scope.batchList.review.hash_Key;
        }).error(function (data, status, header, config) {
            hideLoader();
            ShowError("Request Error");
        });
    }
    $scope.batchCount = function()
    {
        var count = 0;
        var BDM = true;
        angular.forEach($scope.batchList,function(r){
            console.log(r);
            count = count+ r.length;
            if(BDM)
            {
                angular.forEach(r,function(k){
                    console.log(k);
                    if(k.BDM_STATUS == "P" && k.BDM_STATUS == "N")
                    {
                        BDM = false;
                    }
                })
            }
        });
        if(count > 0 && BDM ==true)
        {
            cosole.log("TEstqwq");
            $scope.bdmApproval = false;  
            return true;
        }else if(count > 0)
        {
            cosole.log("TEst");
            $scope.bdmApproval = true;  
            return true;
        }else
        {
            return false;
        }
    }
    $scope.BDMApproval = function()
    {
        var count = 0;
        var LT = 0;
        angular.forEach($scope.batchList.Offnet,function(r){
            console.log(r)
            if(r.BDM_STATUS == 'N' || r.BDM_STATUS == 'P' ) {
                count++;
            }
            LT++;
        });
        angular.forEach($scope.batchList.Fiber,function(r){
            console.log(r)
            if(r.BDM_STATUS == 'N' || r.BDM_STATUS == 'P' ) {
                count++;
            }LT++;
            
        });
        angular.forEach($scope.batchList.Wireless,function(r){
            console.log(r)
            if(r.BDM_STATUS == 'N' || r.BDM_STATUS == 'P' ) {
                count++;
            }LT++;
        });
        if(count > 0)
        {
            $scope.batchApproval = false; 
            $scope.bdmApproval = true;
            return true
        }else if(LT > 0)
        {
            $scope.batchApproval = true; 
            $scope.bdmApproval = false; 
            return true;
        }else
        {
            return false;
        }
    }
//    $scope.BatchList = function(){
//        var customerForm = $("#cpqCustForm").serialize();        
//             
//        showLoader("Fetchng Batch List..");
//        $http({method: 'POST', url: 'customer.php?type=batchList&hash_key=3zd6eizrtshw'})//.('ajax.php', datas, config)
//        .success(function (data, status, headers, config) {    
//            $scope.batchList = data;
//            nextTab($("#feas_sel_form"));
//            hideLoader(); 
//        }).error(function (data, status, header, config) {
//            hideLoader();
//            ShowError("Request Error");
//        });
//    } 
    $scope.AddUser = function () { 
        if($scope.CustomerValidation())
        {
            $scope.Section = true;
            nextTab($("#cpqCustForm"));
            $scope.tabselection ='customer';
            $scope.Loadfeasiblity();
        }else
        { 
            $scope.Section = false;
        }
        return false; 
    }
    $scope.Loadfeasiblity = function()
    {  
        showLoader("Fetching Batch..");
		
		var opps = $scope.Customer.oppo_id.split('-');		
		var oppo_id = opps[0];
		var oppo_number = opps[1];	
		
		 
        $http({method: 'GET', url: 'ajax.php?action=checkBatch&oppo_id='+oppo_id+'&oppo_number='+oppo_number})//.('ajax.php', datas, config)
        .success(function (data, status, headers, config) { 
            $scope.BatchId = data.batch_id; 
            $scope.hash_key = data.hash_Key;
            $scope.BatchCount = oppo_id+"-"+data.batch_id;
            $scope.FeasiblityRecord();
           // hideLoader(); 
        }).error(function (data, status, header, config) {
            hideLoader();
            $scope.ResponseDetails = "Data: " + data +
                "<hr />status: " + status +
                "<hr />headers: " + header +
                "<hr />config: " + config;
        });
    }
    $scope.FeasiblityRecord = function() {  
        var SearchForm = $("#cpqCustForm").serialize();
        showLoader("Fetching Feasibility Record..");

		var opps = $scope.Customer.oppo_id.split('-');
		var oppo_id = opps[0];
		$scope.Customer.oppo_id = opps[0];
		var oppo_number = opps[1];
		 
        $http({method: 'GET', url: 'ajax.php?action=checkFeasibility&oppo_id='+oppo_id+'&oppo_number='+oppo_number+"&"+SearchForm})//.('ajax.php', datas, config)
        .success(function (data, status, headers, config) { 
            $scope.FeasibilityRecord = data;
            $("#cityWise").trigger("click");
                for (var i = 0; i < Object.keys(data).length; i++) {
                    if (data.Vbso && data.Vbso.length) {
                        $scope.lastMileTypes.push({ name: "Vbso" });
						$scope.lastMileArray.Vbso = 1;
                    }
                    if (data.Fiber && data.Fiber.length) {
                        $scope.lastMileTypes.push({ name: "Fiber" });
						$scope.lastMileArray.Fiber = 1;
                    }
                    if (data.Wireless && data.Wireless.length) {
                        $scope.lastMileTypes.push({ name: "Wireless" });
						$scope.lastMileArray.Wireless = 1;
                    }
					if (data.VSAT && data.VSAT.length) {
                        $scope.lastMileTypes.push({ name: "VSAT" });
						$scope.lastMileArray.VSAT = 1;
                    }
					if (data.BROADBAND && data.BROADBAND.length) {
                        $scope.lastMileTypes.push({ name: "BROADBAND" });
						$scope.lastMileArray.BROADBAND = 1;
                    }

					if (data.OFFNET_RF && data.OFFNET_RF.length) {
                        $scope.lastMileTypes.push({ name: "OFFNET_RF" });
						$scope.lastMileArray.OFFNET_RF = 1;
                    }
					
					if (data.OFFNET_WIRED_NON_TELCO && data.OFFNET_WIRED_NON_TELCO.length) {
                        $scope.lastMileTypes.push({ name: "OFFNET_WIRED_NON_TELCO" });
						$scope.lastMileArray.OFFNET_WIRED_NON_TELCO = 1;
                    }

                }
			//console.log($scope.lastMileTypes);	console.log('test');	 
            hideLoader(); 
        }).error(function (data, status, header, config) {
            hideLoader();
            ShowError("Request Error");
        });
    } 
    $scope.ishub = function (s,bw) {
        var checkboxes = document.querySelectorAll('input[name="ishub[]"]:checked');   
      //  console.log(s.FEASIBILITY_ID);
        $scope.ishubckbx.push({'FEASIBILITY_ID':s.FEASIBILITY_ID,'LINK_TYPE_PRI':s.linktype,'LASTMILE':s.LASTMILE,'BANDWIDTH':bw.INFO.BW})
        $scope.ishubval=checkboxes.length
        /*if($scope.ishubval >1){
  
            $('input[type=radio]').each(function(){
                if($(this).is(":checked")) {
                $(this).prop('checked', false);
             }
              });
              record.include=''
            //  $scope.TotalSelected()=0;
            }
            */
    }
 $scope.changeAll = function (s,Type,check) {
		//console.log($scope.FeasibilityRecord);
        if(check == "check") {
            s.include = true; 
        }
        var processCompleted = true;
        if(Type == "all")
        {
            if(s.LASTMILE == "Wireless") { 
                angular.forEach($scope.FeasibilityRecord.Wireless, function (record,i) { 
                    if(processCompleted){
                        if(record.FEASIBILITY_ID == s.FEASIBILITY_ID) {
                            record.include =s.include;
                            record.linktype = s.linktype;
                            //$scope.FeasibilityRecord.Wireless[i] = record; 
                            processCompleted = false;
                        }
                    }
                }); 
            }else if(s.LASTMILE == "Fiber") { 
                angular.forEach($scope.FeasibilityRecord.Fiber, function (record,i) { 
                    if(processCompleted){
                        if(record.FEASIBILITY_ID == s.FEASIBILITY_ID) {
                            record.include =s.include;
                            record.linktype = s.linktype;
                            //$scope.FeasibilityRecord.Fiber[i] = record; 
                            processCompleted = false;
                        }
                    }
                }); 
            }else if(s.LASTMILE == "Offnet") { 
                angular.forEach($scope.FeasibilityRecord.Offnet, function (record,i) { 
                    if(processCompleted){
                        if(record.FEASIBILITY_ID == s.FEASIBILITY_ID && record.BSO == s.BSO ) {
                            record.include =s.include;
                            record.linktype = s.linktype;
                            //$scope.FeasibilityRecord.Offnet[i] = record; 
                            processCompleted = false;
                        }
                    }
                }); 
            } else if (s.LASTMILE == "Vbso") {
                angular.forEach($scope.FeasibilityRecord.Vbso, function(record, i) {
                    if (processCompleted) { 
                        if (record.FEASIBILITY_ID == s.FEASIBILITY_ID) {
							
                            record.include = s.include;
                            record.linktype = s.linktype;
                            record.FEAS_OPT = s[0];
                            //$scope.FeasibilityRecord.Offnet[i] = record; 
                            processCompleted = false;
							
							
                        }
                    }
                });
            }else if (s.LASTMILE == "VSAT") {  
                angular.forEach($scope.FeasibilityRecord.VSAT, function(record, i) {
                    if (processCompleted) { 
                        if (record.FEASIBILITY_ID == s.FEASIBILITY_ID) {
							
                            record.include = s.include;
                            record.linktype = s.linktype;
                            record.FEAS_OPT = s[0];
                            //$scope.FeasibilityRecord.Offnet[i] = record; 
                            processCompleted = false;
							
							
                        }
                    }
                });
            } else if (s.LASTMILE == "BROADBAND") { 
                angular.forEach($scope.FeasibilityRecord.BROADBAND, function(record, i) {
                    if (processCompleted) { 
                        if (record.FEASIBILITY_ID == s.FEASIBILITY_ID) {
							
                            record.include = s.include;
                            record.linktype = s.linktype;
                            record.FEAS_OPT = s[0];
                            //$scope.FeasibilityRecord.Offnet[i] = record; 
                            processCompleted = false;
							
							
                        }
                    }
                });
            }
			else if (s.LASTMILE == "OFFNET_RF") { 
                angular.forEach($scope.FeasibilityRecord.OFFNET_RF, function(record, i) {
                    if (processCompleted) { 
                        if (record.FEASIBILITY_ID == s.FEASIBILITY_ID && s.BSO == record.BSO) {
                        //if (record.FEASIBILITY_ID == s.FEASIBILITY_ID) {
                            record.include = s.include;
                            record.linktype = s.linktype;
                            record.FEAS_OPT = s[0];
                            //$scope.FeasibilityRecord.Offnet[i] = record; 
                            //processCompleted = false;
                        }
                    }
                });
            }
			else if (s.LASTMILE == "OFFNET_WIRED_NON_TELCO") { 
                angular.forEach($scope.FeasibilityRecord.OFFNET_WIRED_NON_TELCO, function(record, i) {
                    if (processCompleted) { 
                        if (record.FEASIBILITY_ID == s.FEASIBILITY_ID) {
							
                            record.include = s.include;
                            record.linktype = s.linktype;
                            record.FEAS_OPT = s[0];
                            //$scope.FeasibilityRecord.Offnet[i] = record; 
                            processCompleted = false;
							
							
                        }
                    }
                });
            }
        }else{
            angular.forEach($scope.FeasibilityRecord.Feas_all, function (recordData) { 
                angular.forEach(recordData.LASTMILEVAL,function(record){
                    if(processCompleted){
                        if(s.LASTMILE != "Offnet" && record.FEASIBILITY_ID == s.FEASIBILITY_ID ) {                              
                            record.include =s.include;
                            record.linktype = s.linktype; 
                        }else if(s.LASTMILE == "Offnet" && record.FEASIBILITY_ID == s.FEASIBILITY_ID && record.BSO == s.BSO )
                        { 
                            record.include =s.include;
                            record.linktype = s.linktype; 
                        }
                    }
                });
            }); 
        } 
    }
    $scope.updateValue = function(recordSet)
    {
        var valid = true;
        angular.forEach($scope.FeasibilityRecord.Feas_all, function (recordData) { 
            if(valid){
                angular.forEach(recordData.LASTMILEVAL,function(record)
                {                    
                    if(recordSet.LASTMILE != "Offnet" && record.FEASIBILITY_ID == recordSet.FEASIBILITY_ID && recordSet.LASTMILE ==record.LASTMILE)
                    {  
                        
                        record.TOWER_HEIGHT =recordSet.TOWER_HEIGHT;
                        record.TOWER_TYPE = recordSet.TOWER_TYPE; 
                        record.KM =recordSet.KM;
                        record.OPEX = recordSet.OPEX; 
                        record.CAPEX = recordSet.CAPEX; 
                        valid = false;
                    }else if(recordSet.LASTMILE == "Offnet" && record.FEASIBILITY_ID == recordSet.FEASIBILITY_ID && record.BSO == recordSet.BSO )
                    {  
                        record.ARC = recordSet.ARC; 
                        record.OTC = recordSet.OTC; 
                        valid = false;
                    }
                });
            }
        }); 
    }
    $scope.updateValues = function(recordSet)
    {
        var valid = true;
        if(recordSet.LASTMILE == "Wireless")
        { 
            angular.forEach($scope.FeasibilityRecord.Wireless, function (record,i) { 
                if(valid){
                    if(record.FEASIBILITY_ID == recordSet.FEASIBILITY_ID){
                        record.TOWER_HEIGHT =recordSet.TOWER_HEIGHT;
                        record.TOWER_TYPE = recordSet.TOWER_TYPE; 
                        record.ltype = recordSet.ltype;
                        valid = false;
                    }
                }
            }); 
        }else if(recordSet.LASTMILE == "Fiber")
        { 
            angular.forEach($scope.FeasibilityRecord.Fiber, function (record,i) {
                if(valid){
                    if(record.FEASIBILITY_ID == recordSet.FEASIBILITY_ID) {
                        record.KM =recordSet.KM;
                        record.OPEX = recordSet.OPEX; 
                        record.CAPEX = recordSet.CAPEX;
                        valid = false;
                    }
                }
            }); 
        }else if(recordSet.LASTMILE == "Offnet")
        { 
            angular.forEach($scope.FeasibilityRecord.Offnet, function (record,i) { 
                if(valid){
                    if(record.FEASIBILITY_ID == recordSet.FEASIBILITY_ID && record.BSO == recordSet.BSO ) {
                        record.ARC = recordSet.ARC; 
                        record.OTC = recordSet.OTC;
                        valid = false;
                    }
                }
            }); 
        }
    }
    $scope.validateFeas = function()
    {
        if($scope.TotalSelected() ==0)
        {
            ShowError("Please select at least one feasiblity!.");
            return false;
        }else if(!GetSelectedCount())
        {
            CloseError();
            //ShowError("Please choose the link type!.");
            return false;
        }else
        {
            $scope.BatchCreation();
        }            
    }
    var GetSelectedCount = function()
    {  
        var Validation = true;
        angular.forEach($scope.FeasibilityRecord.Feas_all, function (recordData) { 
            var primary = false;
            var LinkInclude = false;
            if(Validation)
            {
                var prim = 0;
                var sec =0;
                var ter=0;
                angular.forEach(recordData.LASTMILEVAL,function(record)
                {
                    if(record.include)
                    {
                        LinkInclude = true;
                        if(record.linktype == "")
                        {
                           // ShowError("Please choose Primary Link ID!.");
                            Validation = false;
                            return false;
                        }else if(record.linktype == "LINK_TYPE_PRI" && (!primary))
                        {
                            primary =true;
                        }
                        if(record.linktype == "LINK_TYPE_PRI")
                        {
                            prim++;
                        }else if(record.linktype == "LINK_TYPE_SEC")
                        {
                            sec++;
                        }else if(record.linktype == "LINK_TYPE_TERR")
                        {
                            ter++;
                        }
                    }
                });
                if((LinkInclude) && (!primary))
                { 
                    if(!recordData.INFO.PrimaryLinkId)
                    {
                        recordData.INFO.primary = true; 
                        if(!$("div#feas_all_div1").hasClass("active"))
                        {                            
                            $("#cityWise").trigger("click");
                        }
                        $('html, body').animate({
                            scrollTop: $("input:checkbox[value='" + recordData.INFO.FEASIBILITY_ID + "']",$("div#feas_all_div1")).offset().top
                        }, 2000);
                        alert("Please enter the Primary link Id"); 
                        Validation = false;
                        return false;  
                    }
                }else if(prim>1 || sec>1 || ter>1)
                { 
                    if(!$("div#feas_all_div1").hasClass("active"))
                    {                            
                        $("#cityWise").trigger("click");
                    }
                    $('html, body').animate({
                        scrollTop: $("input:checkbox[value='" + recordData.INFO.FEASIBILITY_ID + "']",$("div#feas_all_div1")).offset().top
                    }, 2000);
                    alert("Link type is unique selection of feasibility id.");  
                    Validation = false;
                    return false;   
                }else if(primary)
                {
                    recordData.INFO.primary = false;
                }
            }
        });        
        return  Validation;
    }
    $scope.CustomerValidation = function(){ 
        var final_result = {};
        var data = {}
        data.party_no = jQuery('#party_no');
        data.cust_name = jQuery('#CUSTOMER_NAME_search');
        data.is_partner = jQuery('#is_partner');
        data.oppo_id = jQuery('#oppo_id');
        data.oppo_status = jQuery('input[name="oppo_status"]:checked');
        data.feas_raised_from = jQuery('input[name="feas_raised_from"]');
        data.feas_raised_to = jQuery('input[name="feas_raised_to"]');
        var res = false;
        if (jQuery.trim(data.cust_name.val()) == '' || jQuery.trim(data.party_no.val()) == '') {
            ShowError('Customer Name cannot be blank');
            data.party_no.focus();
            res = false;
        } else if (jQuery.trim(data.oppo_id.val()) == '') {
            ShowError('Opportunity ID cannot be blank');
            data.oppo_id.focus();
            res = false;
        } else if (jQuery.trim(data.feas_raised_from.val()) == '') {
            ShowError('Feasibility Raised from date cannot blank!');
            data.feas_raised_from.focus();
            res = false;
        } else if (jQuery.trim(data.feas_raised_to.val()) == '') {
            ShowError('Feasibility Raised to date cannot blank!');
            data.feas_raised_to.focus();
            res = false;
        } else {
            res = true;  
            jQuery.each(data, function (key, val) {
                final_result[key] = val.val();
            });
            $scope.Customer = final_result;
           // console.log($scope.Customer);
            CloseError();
            return true; 
        }
        return res;
    } 
	
    $scope.showprimaryLinks = function(obj,index)
    {  
        $scope.SelectedList = obj;
        $("a.Primarylink").removeClass("selected_elem");
        $(this).addClass("selected_elem"); 
		
		let cust_name = $("#cust_name").val();	
        let city_name = obj.INFO.CITY;		
		let pincode = obj.INFO.PINCODE;
		$("#search_cust_name").val(cust_name);
		$("#search_city_name").val(city_name);
		$("#search_pincode").val(pincode);
		$("#myModal").modal("show"); 
		
        /*
		showLoader("Fetching Link Details"); 
        $http({method: 'POST', url: 'customer.php?City='+encodeURIComponent(obj.INFO.CITY)+'&postal_code='+obj.INFO.PINCODE+'&customer='+encodeURIComponent($("#cust_name").val())+'&type=LinkDetails'}) 
        .success(function (data, status, headers, config) { 
            $scope.LinkDetails = data; 
            hideLoader()
            $("#myModal").modal("show"); 
        }).error(function (data, status, header, config) {
            hideLoader();
            ShowError("Request Error");
        }); */
    }
	
	$scope.searchLinkId = function(obj,index)
    {   
        //$scope.SelectedList = obj;
        //$("a.Primarylink").removeClass("selected_elem");
        //$(this).addClass("selected_elem"); 
        //showLoader("Fetching Link Details"); 
		
		let city_name = $("#search_city_name").val();		
		let pincode = $("#search_pincode").val();
		let primaryLinkId = $("#primaryLinkId").val();
		showLoader("Fetching Link Details"); 
        $http({method: 'POST', url: 'customer.php?City='+encodeURIComponent(city_name)+'&postal_code='+pincode+'&customer='+encodeURIComponent($("#cust_name").val())+'&type=LinkDetails'+'&primaryLinkId='+primaryLinkId}) 
        .success(function (data, status, headers, config) { 
            $scope.LinkDetails = data; 
            hideLoader()
            //$("#myModal").modal("show"); 
        }).error(function (data, status, header, config) {
            hideLoader();
            ShowError("Request Error"); 
        }); 
    } 
	
	
    $scope.Updateprimary = function(data)
    {   console.log($scope.FeasibilityRecord);
	    console.log('above is FeasibilityRecord');
        Validation = true;
        angular.forEach($scope.FeasibilityRecord.Feas_all, function (recordData) { 
            var primary = false;
            var LinkInclude = false;
            if(Validation)
            {
				console.log("1. "+recordData.INFO.FEASIBILITY_ID);
				console.log("2. "+$scope.SelectedList.INFO.FEASIBILITY_ID);
                validation = false; 
                if(recordData.INFO.FEASIBILITY_ID == $scope.SelectedList.INFO.FEASIBILITY_ID)
                {                    
                    angular.forEach(recordData.LASTMILEVAL,function(records)
                    {   console.log(records.LASTMILE);
                        var Wir = true; 
                        if(records.LASTMILE == "Wireless" && (records.linktype))
                        { 
                            recordData.INFO.PrimaryLinkId = data.LINK_ID;                            
                            angular.forEach($scope.FeasibilityRecord.Wireless, function (record,i) { 
                                if(record.FEASIBILITY_ID == records.FEASIBILITY_ID && (Wir))
                                {
                                    record.PrimaryLinkId =data.LINK_ID;
                                    Wir = false;
                                }
                            }); 
                        }else if(records.LASTMILE == "Fiber" && (records.linktype))
                        { 
                            recordData.INFO.PrimaryLinkId = data.LINK_ID;
                            angular.forEach($scope.FeasibilityRecord.Fiber, function (record,i) { 
                                if(record.FEASIBILITY_ID == records.FEASIBILITY_ID && (Wir))
                                {
                                    record.PrimaryLinkId =data.LINK_ID;
                                    Wir = false; 
                                }
                            }); 
                        }else if(records.LASTMILE == "Offnet" && (records.linktype))
                        { 
                            recordData.INFO.PrimaryLinkId = data.LINK_ID;
                            angular.forEach($scope.FeasibilityRecord.Offnet, function (record,i) { 
                                if(record.FEASIBILITY_ID == records.FEASIBILITY_ID && record.BSO == records.BSO )
                                { 
                                    record.PrimaryLinkId =data.LINK_ID;
                                }
                            }); 
                        } 
						else if(records.LASTMILE == "OFFNET_WIRED_NON_TELCO" && (records.linktype))
                        {  
                            recordData.INFO.PrimaryLinkId = data.LINK_ID;
                            angular.forEach($scope.FeasibilityRecord.OFFNET_WIRED_NON_TELCO, function (record,i) { 
                                if(record.FEASIBILITY_ID == records.FEASIBILITY_ID && (Wir))
                                {
                                    record.PrimaryLinkId =data.LINK_ID;
                                    Wir = false; 
                                }
                            }); 
                        }
						else if(records.LASTMILE == "OFFNET_RF" && (records.linktype))
                        { 
                            recordData.INFO.PrimaryLinkId = data.LINK_ID;                            
                            angular.forEach($scope.FeasibilityRecord.OFFNET_RF, function (record,i) { 
                                if(record.FEASIBILITY_ID == records.FEASIBILITY_ID && (Wir))
                                {
                                    record.PrimaryLinkId =data.LINK_ID;
                                    Wir = false;
                                }
                            }); 
                        }
						else if(records.LASTMILE == "BROADBAND" && (records.linktype))
                        { 
                            recordData.INFO.PrimaryLinkId = data.LINK_ID;                            
                            angular.forEach($scope.FeasibilityRecord.OFFNET_RF, function (record,i) { 
                                if(record.FEASIBILITY_ID == records.FEASIBILITY_ID && (Wir))
                                {
                                    record.PrimaryLinkId =data.LINK_ID;
                                    Wir = false;
                                }
                            }); 
                        }
						else if(records.LASTMILE == "VSAT" && (records.linktype))
                        { 
                            recordData.INFO.PrimaryLinkId = data.LINK_ID;                            
                            angular.forEach($scope.FeasibilityRecord.OFFNET_RF, function (record,i) { 
                                if(record.FEASIBILITY_ID == records.FEASIBILITY_ID && (Wir))
                                {
                                    record.PrimaryLinkId =data.LINK_ID;
                                    Wir = false;
                                }
                            }); 
                        }
						
                    });
                }
            }                 
            $("#myModal").modal("hide");
        })
    }
	
	//Added by Victor
	$scope.feasibility_search = function()
    {  
        showLoader("Fetching Feasibility Details..");
        $http({method: 'GET', url: 'ajax.php?action=getFeasibility&feas_id='+$scope.fId})
        .success(function (data, status, headers, config) { 
			$scope.LinkDetails = data.feas_res; 
			$scope.cpqDetails = data.cpq_res; 
            hideLoader()
			$scope.show = 1;
        }).error(function (data, status, header, config) {
            hideLoader(); 
            $scope.ResponseDetails = "Data: " + data +
                "<hr />status: " + status +
                "<hr />headers: " + header +
                "<hr />config: " + config;
});
    } 

    $scope.feasibility_batch_search = function() {
        showLoader("Fetching Feasibility Details..");
        $http({ method: 'GET', url: 'ajax.php?action=getBactch&feas_id=' + $scope.SId })
            .success(function(data, status, headers, config) {
                $scope.LinkDetails = data.feas_res;
                $scope.cpqDetails = data.cpq_res;
                //   $scope.cpqDetails.dsid = data.cpq_res.;
                hideLoader()
                $scope.show = 1;
            }).error(function(data, status, header, config) {
                hideLoader();
                $scope.ResponseDetails = "Data: " + data +
                    "<hr />status: " + status +
                    "<hr />headers: " + header +
                    "<hr />config: " + config;
});
    }
    $scope.bc64 = function(str) {
        return btoa(str)
    };
});
//END Angular JS
function ShowError(msg)
{
    var alertBox = $("div.alert-danger");
    $(".err_msg",alertBox).text(msg);
    $(window).scrollTop(100);
    if(alertBox.is(":hidden"))
    {
        alertBox.slideDown("slow");
    }
}
function CloseError()
{
    $("div.alert-danger").slideUp();
}

function prevTab(cur)
{
    var curStep = cur.closest(".setup-content"),
            curStepBtn = curStep.attr("id"),
            prevStepWizard = $('div.setup-panel div a[href="#' + curStepBtn + '"]').parent().prev().children("a");

    $(".form-group").removeClass("has-error");
    prevStepWizard.removeAttr('disabled').removeClass('disabled').trigger('click');
}
function nextTab(cur)
{
    var curStep = cur.closest(".setup-content"),
    curStepBtn = curStep.attr("id"),
    nextStepWizard = $('div.setup-panel div a[href="#' + curStepBtn + '"]').parent().next().children("a"),
    //curInputs = curStep.find("input[type='text'],input[type='url']"),
    isValid = true;
    if (isValid)
    {
        nextStepWizard.removeAttr('disabled').removeClass("disabled").trigger('click');
        $('div.setup-panel div a[href="#' + curStepBtn + '"]').addClass("Completed");
    }
}
jQuery(function () {
    jQuery(document).on('click', '.chk', function () {		
        if (!jQuery('input[type="checkbox"]', jQuery(this).closest('tr')).is(':checked')) {
            jQuery('input[type="checkbox"]', jQuery(this).closest('tr')).trigger('click');
        }
        var elment=jQuery(this);
        setTimeout(function(){			
            if(elment.hasClass("all"))
            { 
                if(!jQuery("[name='"+elment.attr("rel")+"'][value='"+elment.attr("value")+"']",jQuery("#feas_sel_form")).is(":checked"))
                { 
                    jQuery("[name='"+elment.attr("rel")+"'][value='"+elment.attr("value")+"']",jQuery("#feas_sel_form")).trigger("click");
                }
            }else
            { 
                if(!jQuery("[name='"+elment.attr("name")+"_a'][value='"+elment.attr("value")+"'].all").is(":checked"))
                { 
                    jQuery("[name='"+elment.attr("name")+"_a'][value='"+elment.attr("value")+"'].all").trigger("click");
                }
            }			
        },200);
    });
    var cache = {};
    jQuery("#CUSTOMER_NAME_search").tokenInput("ajax.php?autoSuggest=yes",
            {
                tokenLimit: 1,
                minChars: 2,
                propertyToSearch: "LABEL",
                queryParam: "term",
                tokenValue: "LABEL",
                resultsFormatter:
                        function (item) {
                            if (item.IS_PARTNER == 'Y')
                            {
                                return "<li>" + item.LABEL + "(Partner) (" + item.PARTY_NUMBER + ")</li>";
                            } else
                            {
                                return "<li>" + item.LABEL + " (" + item.PARTY_NUMBER + ")</li>";
                            }

                        },
                tokenFormatter:
                        function (item) {
                            if (item.IS_PARTNER == 'Y')
                            {
                                return "<li>" + item.LABEL + "(Partner) (" + item.PARTY_NUMBER + ")</li>";
                            } else
                            {
                                return "<li>" + item.LABEL + " (" + item.PARTY_NUMBER + ")</li>";
                            }
                        },
                onAdd:
                        function (item)
                        {
                            jQuery("#party_no").val(item.PARTY_NUMBER);
                            jQuery("#cust_name").val(item.LABEL);
                            $("#is_partner").val(item.IS_PARTNER)
                            jQuery("#party_no").loadOppertunity();

                        },
                onDelete:
                        function ()
                        {
                            jQuery("#party_no").val("");
                            jQuery("#cust_name").val("");
                            $("#is_partner").val("");
                            jQuery("#party_no").loadOppertunity();

                        }

            });
    $.fn.loadOppertunity = function ()
    {
        var Customer = $(this);
        var oppo_id = $("#oppo_id");
        if (Customer.val() == "")
        {
            $("option[value!='']", oppo_id).remove();
        } else
        {
            showLoader("Fetching Opportunity."); 
            $("option[value!='']", oppo_id).val('');
            $("option[value!='']", oppo_id).remove();
            var IsPartner = $("#is_partner").val();
            var CustomerVal = Customer.val();
            if (IsPartner == 'Y')
            {
                CustomerVal = $("#cust_name").val();
            }
            $.ajax({
                type: 'POST',
                url: 'customer.php',
                data: {"type": "oppertunity", "IS_PARTNER": IsPartner, "customer": encodeURIComponent(CustomerVal)},
                dataType: "JSON",
                success: function (data) {
                    hideLoader(); 
					
                    $.each(data, function (k, y)
                    {
                        if (y["OPPO_ID"] != "")
                        {
                            oppo_id.append("<option value = '" + y["OPPO_ID"] + "-"+y["OPPO_NO"]+"'>" + y["OPPO_NO"] + "</option>");
                        }
                    });
                    oppo_id.focus();
                },
                error: function (xhr, textStatus, error) {
                    hideLoader();
                    alert("Request Error. Kindly remove the Customer and try agian");
                }
            });
        }
    }

    jQuery(function () {
        jQuery(".datepicker").datepicker(
                {dateFormat: 'dd-M-y', changeMonth: true, changeYear: true, maxDate: 0, minDate: -90}
        );
        $("#batch_gen").submit(function(){
            showLoader("Generating group.");
        }); 
    }); 
});
