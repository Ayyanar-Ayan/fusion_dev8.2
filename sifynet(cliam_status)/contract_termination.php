<?php
include_once('db_connection.php');
require "O365_passwordreset.php";
include("header_dashboard.php");

?>
<head>
<title>HR - Contract Termination</title>

                <link href="https://apps.sify.net/self-service/compensation/rws/dist/css/bootstrap.min.css" rel="stylesheet">
                <script src="https://ajax.googleapis.com/ajax/libs/jquery/1.10.2/jquery.min.js"></script> 
                <script type="text/javascript" src="https://apps.sify.net/self-service/compensation/rws/dist/js/bootstrap.min.js"></script>
                <link rel="stylesheet" href="https://code.jquery.com/ui/1.12.1/themes/base/jquery-ui.css">

</head>
<style>
table{
    width:100%;
}
#example_filter{
    float:right;
}
#example_paginate{
    float:right;
}
label {
    display: inline-flex;
    margin-bottom: .5rem;
    margin-top: .5rem;
   
}
th {
	color: #14bf14;
}
div#emp-details {
    margin-top: 25px;
	width: 500px;
}
</style>


<?php
include_once('topbar.php'); 
include_once('sidebar.php'); 
echo 'Page not Available'; exit;
?>
<main id="main" class="main">

    <div class="pagetitle">
      <h1>Contract Termination</h1>
      <nav>
        <ol class="breadcrumb">
          <li class="breadcrumb-item"><a href="#">Contract</a></li>
          <li class="breadcrumb-item">Contract Termination </li>                
        </ol>     
      </nav>
    </div><!-- End Page Title -->
	
    <section class="section">
		<form class="form-inline" onsubmit="getContractDetails();" method="post">
			<div class="form-group">
				<label for="emp_id">Employee ID:</label>
				<input type="text" class="form-control" name="emp_id" id="emp_id">
			</div>			
			<button type="submit" class="btn btn-default" >Search</button>   
		</form>

		<div class="table" id="emp-details"></div>
		
		<div id="termination-form"></div>
    </section>	   
</main> 


<?php include_once('footer.php'); ?>
<script type="text/javascript" src="src/js/jquery-1.3.2.min.js"></script>
<script type="text/javascript" src="src/js/jquery.multiFieldExtender-2.0.js"></script>
<script type="text/javascript" src="src/js/jquery-ui-1.8.21.custom.min.js"></script>

<script>


function getContractDetails() {
  event.preventDefault();
  let emp_id = document.getElementById('emp_id').value.trim();
  if(emp_id !== ''){
	  fetch("https://sifynet.sify.net/ajax_contract_termination.php?emp_id="+emp_id+"&action=fetchEmpData").then(response => {
		return response.json();

	  }).then(data => {
		  
		  
		  if(data.user_exist == false){
			  alert("Employee is already deactivated or Invalid Employee ID");
			  document.getElementById('emp-details').innerHTML = '';
		      document.getElementById('termination-form').innerHTML = '';
			  return false;
		  }
		  let currDate = new Date();
          let maxDate = currDate.toISOString().split('T')[0];


		
		
		let html = '<table class="table table-bordered table-hover"><thead><tr><th colspan="2" style="text-align:center">Employee Details</th></thead><tbody>';
  
		  html += '<tr><td><b>Name:</b></td><td>'+data.data.name+'</td></tr>';
		  
		  html += '<tr><td><b>Email:</b></td><td>'+data.data.email+'</td></tr>';
		  
		  html += '<tr><td><b>Employee ID</b></td><td>'+data.data.conuserid+'</td></tr>';
			
		  html += '<tr><td><b>Gender</b></td><td>'+data.data.gender+'</td></tr>';		
		  
		  html += '<tr><td><b>Date of Joining</b></td><td>'+data.data.doj+'</td></tr>';
			 
		  html += '</tbody></table>';  
		  
		  let formTermin = '<form class="form-inline" id="terminateForm" onsubmit="terminateContract();" method="post"><div class="form-group"><input type="hidden" class="form-control" name="emp_no" id="emp_no" value="'+data.data.conuserid+'"><label for="dot">Date of Termination: </label><input type="date" class="form-control" name="termination_date" id="dot" max="'+maxDate+'"></div><button type="submit" class="btn btn-default">Submit</button></form>';    

		  document.getElementById('emp-details').innerHTML = html;
		  document.getElementById('termination-form').innerHTML = formTermin;
	  
	  
	 // var currentDate = new Date().toISOString().split("T")[0];
	//document.getElementById("myDateField").max = currentDate;
	  

	  }).catch(error => {
		// Handle any errors that occurred during the request
		//console.error('Error:', error);
		alert('Error:', error);
	  });

	  
  } else {
	  document.getElementById('emp-details').innerHTML = '<p style="color:red">Please enter Employee ID !</p>'; 
	  document.getElementById('termination-form').innerHTML = '';
  }
	
  
}


function terminateContract() {
    event.preventDefault();

    //let emp_id = document.getElementById('emp_id').value.trim();
	//let dot = document.getElementById('dot').value.trim();
	
	// Get the reference to the form element
let form = document.getElementById('terminateForm');

// Create a new FormData object
let formData = new FormData(form);

let emp_id = formData.get('emp_no');
let dot = formData.get('termination_date');
// Serialize the form data
let serializedData = new URLSearchParams(formData).toString();

var chosenDate = new Date(dot); 
var currentDate = new Date();

if(emp_id == '' || dot == ''){
	alert("choose the termination date");
	return false;
} else if(chosenDate > currentDate){
	alert("Termination date should not be future date");    
	return false; 
}

// Print the serialized data
//console.log(serializedData);

    //return false;
    if (confirm("Terminating employee ID: " + emp_id + ". Click OK to proceed ?")) {

        fetch("https://sifynet.sify.net/ajax_contract_termination.php?"+serializedData+"&action=updateEmpData")
            .then(response => response.json())
            .then(data => {
                if (data.status == 'success') {
                    document.getElementById('emp-details').innerHTML = '<p style="color:green">Employee '+emp_id+' has been terminated successfully.</p>';
                } else {
                    document.getElementById('emp-details').innerHTML = '<p style="color:red">Termination process failed.</p>';
                }
                document.getElementById('termination-form').innerHTML = '';
				document.getElementById('emp_id').value = '';
            }) 
            .catch(error => {
                // Handle any errors that occurred during the request
               alert('Error:', error);
            });
    }
}



</script>