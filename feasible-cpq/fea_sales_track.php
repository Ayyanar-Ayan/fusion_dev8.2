<?php
############################################################################
# ORGANIZATION : SIFY TECHNOLOGIES LIMITED
# DEVELOPED BY : Victor shyam
# DATE         		: 29 - Nov - 2017.
# DESCRIPTION  	: Feasibility Search
# UPDATED BY   	: 
# UPDATED ON   	: 
#######################################
include_once("../common.php");
//CPQPAGE::$angularApp = 'RecordCtrl';
CPQPAGE::ShowHeader('CPQ - Feasibility Tracking');
CPQPAGE::Initialize();
$Data = isset($_REQUEST["data"])?  (base64_decode($_REQUEST["data"])):"";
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
    .btn-warning{
        background: #fbcc0e;
    }
    .btn-danger{
        background: #f40303;
    }
    .btn-info{
        background:#0000ff75;
    }

table {
  text-align: center;
}

.table {
  white-space: nowrap;
  overflow: auto;
  display: block;
}

table th,
table td {
  padding: 10px 20px;
  font-family: Arial;
}

/* table tr th:first-child,
table td:first-child {
  position: sticky;
  width: 100px;
  left: 0;
  background: #f9f9f9;
}
 table tr th:nth-child(2),
table td:nth-child(2) {
  position: sticky;
  width: 100px;
  left: 75px;
  background: #f9f9f9;
}  */
table tr th:first-child,table tr th:nth-child(2){
    background:#5d8aa3;
}

table tr th:first-child,table tr th:nth-child(2) {
  z-index: 11;
}
.col-md-3 {
    width: 16%;
}
#feasibility_tracking_table_filter{
  display:none;
}
div.dt-buttons {
    position: relative;
    float: right !important;
}
.dataTables_empty{
  text-align:left !important;
}
#loading-image {
    position: absolute;
    top: 100px;
    left: 240px;
    z-index: 100;
}

#loading {
    position: fixed;
    display: block;
    width: 100%;
    height: 100%;
    top: 0;
    left: 0;
    text-align: center;
    opacity: 0.7;
    background-color: #fff;
    z-index: 99;
} 
</style>
<script type="text/javascript" src="<?php echo LINK_PATH; ?>rws/js/batch_creation.js"></script>

<body>
<div id="loading" style="display:none;">
    <img id="loading-image" src="../images/loaderajax1.gif" alt="Loading..." width="150" style="margin-left: 340px;margin-top: 140px;"/>
</div>
    <h1 style="text-align:center">Feasibility Status </h1>
        <div class="row">
            
            <div class="col-md-3">
                <label>Feasibility Id</label>
                <input type="text" id="feasibility_id" value="">
            </div>
            <div class="col-md-3">
                <label>Customer Name</label>
                <input type="text" id="customer_name" value="">
            </div>
            <!-- <div class="col-md-3">
                <label>State &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</label>
                <input type="text" id="state" value="">
            </div> -->
            <div class="col-md-3">
            <label>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</label><br>
                <a href="javascript:0" class="btn btn-success" onclick="getdata()"> Search..</a>
            </div>
        </div>
  <div class="tscroll">
    <table id="feasibility_tracking_table" class="table table-bordered table-striped" style="width:100%;">
      <thead>
        <tr>
          <th> Opportunity No </th>
          <th> Opportunity Name </th>
          <th> Customer Code </th>
          <th> Customer Name </th>
          <th> Activity </th>
          <th> Link Id </th>
          <th> Feasibility Id </th>
          <th> PORT BW </th>
          <th> Address </th>
          <th> City </th>
          <th> State </th>
          <th> Pincode </th>
          <th> Ageing </th>
          <th> RF Last Mile </th>
          <th> RF Status </th>
          <th> RF Tower Type </th>
          <th> RF Tower Height </th>
          <th> RF Basestation Name </th>
          <th> RF-Cable Length </th>
          <th> RF Closure Date </th>
          <th> Wired - Last Mile </th>
          <th> Service Provider </th>
          <th> Wired Status </th>
          <th> Fiber - OT </th>
          <th> Fiber - ARC </th>
          <th> Creation Date </th>
          <th> Closure Date </th>
          <th> Raised by </th>
          
          <!-- <th> Sifyonnet Fiber </th>
          <th> KM</th> -->
        </tr>
      </thead>
      <tbody>
      </tbody>
    </table>
  </div>
<link rel="stylesheet" type="text/css"  href="https://cdn.datatables.net/buttons/1.4.0/css/buttons.dataTables.min.css" />

<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.3.6/js/dataTables.buttons.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.1.3/jszip.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.3.6/js/buttons.html5.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/pdfmake.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/vfs_fonts.js"></script>
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

<script>
$(document).ready(function() {
  $('#feasibility_tracking_table').DataTable({
      dom: 'lBfrtip',
      order: [[11, 'desc']],
      buttons: [
          {
              extend: 'csv',
              title: 'tracking_list',
              exportOptions: {
              columns: [ 0,3,2, 1,8,4, 5,6,7,9,10,11 ]
              }
          },
          'colvis'
      ]
  });
  $(".buttons-csv").text("Download CSV");
});
    function getdata(){
      $('#loading').show();
        var customer_name = $("#customer_name").val();
        var feasibility_id = $("#feasibility_id").val();
        $.ajax({
                url: "tracking_data_fetch.php?customer_name="+customer_name+"&feasibility_id="+feasibility_id, 
                type: "GET",
                dataType: "json",
                success: function(data) {
                  $('#loading').hide();
                    $("#tbodyid").empty();
                    $('#feasibility_tracking_table').dataTable().fnDestroy();
                    $("tbody").html(data.htmldata);
                    $('#feasibility_tracking_table').DataTable({
                        dom: 'lBfrtip',
                        order: [[11, 'desc']],
                        buttons: [
                            {
                                extend: 'csv',
                                title: 'tracking_list',
                                exportOptions: {
                                columns: [ 0,3,2, 1,8,4, 5,6,7,9,10,11 ]
                                }
                            },
                            'colvis'
                        ]
                    });
                    $(".buttons-csv").text("Download CSV");
                }
                
        });
    }
  </script>
<?php
CPQPAGE::ShowFooter();
?>