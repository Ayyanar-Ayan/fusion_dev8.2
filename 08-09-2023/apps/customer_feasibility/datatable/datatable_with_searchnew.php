<!DOCTYPE html>
<html>

<head>
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.4/css/jquery.dataTables.min.css">
  <link rel="stylesheet" href="https://cdn.datatables.net/buttons/2.3.6/css/buttons.dataTables.min.css">

</head>
<body>

<h1>My First Heading New</h1>

<input type="text" id="name" name="name" />
<button type="button" onclick="search();">search</button>

<table id="example" class="display" style="width:100%">
    <thead>
        <tr>
            <th>Name</th>
            <th>Position</th>
            <th>Office</th>
            <th>Age</th>
            <th>Start date</th>
        
        </tr>
    </thead>
    <tbody>
    </tbody>
</table>

<!-- <script src="https://code.jquery.com/jquery-3.7.0.js" ></script> -->

    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.2.1/jquery.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://ajax.googleapis.com/ajax/libs/jqueryui/1.12.1/jquery-ui.min.js" ></script>

<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.3.6/js/dataTables.buttons.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.1.3/jszip.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.3.6/js/buttons.html5.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/pdfmake.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/vfs_fonts.js"></script>

<script>
  // new DataTable('table.display');


  search();
function search(){
    var name = $("#name").val();
    $.ajax({
        url: "actionnew.php",
        type: 'post',
        data: 'action=search&name='+name,
        dataType    : 'json',
        success: function (data) 
        {

            $('#example').dataTable().fnDestroy();
            $("tbody").html(data.htmldata);
            $('#example').DataTable( );
            
        },
        error: function (xhr, ajaxOptions, thrownError) {
            table.empty();
        }

    });

}
</script>


</body>
</html>