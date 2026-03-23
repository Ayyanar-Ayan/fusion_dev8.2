<!DOCTYPE html>
 <style>
 #dataTableContainer {
    margin-top: 20px;
}

#dataTable {
    border-collapse: collapse;
    width: 100%;
}

#dataTable th, #dataTable td {
    border: 1px solid #ddd;
    padding: 8px;
    text-align: left;
}
/* Inside your CSS stylesheet */
.error-text {
    color: red; /* Red text color */
}


th {
        color: #000; /* Dark black color */
    }
 </style>
 <html>

 <head>
     <?php include_once("common.php"); ?>
     <link rel="stylesheet" href="<?php echo CSSPATH; ?>bootstrap/BSO.css">
     <link rel="stylesheet" href="<?php echo CSSPATH; ?>bootstrap/style.css">
     <link rel="stylesheet" href="<?php echo CSSPATH; ?>bootstrap/css/bootstrap.min.css">
     <script src="<?php echo CSSPATH; ?>bootstrap/jquery.min.js"></script>
     <script src="<?php echo CSSPATH; ?>bootstrap/js/bootstrap.min.js"></script>

     <link href="rws/dist/css/bootstrap.min.css" rel="stylesheet">
     <link href="rws/dist/css/fusion.css" rel="stylesheet">
     <!-- <link href="rws/dist/css/style.css" rel="stylesheet"> -->
     <link href="rws/dist/css/style-responsive.css" rel="stylesheet">

     <?php

        session_start();
        if (!isset($_SESSION['PROVIDER_SESSION']) || (isset($_SESION['PROVIDER_SESSION']) && $_SESSION['PROVIDER_SESSION'] == 0)) {

            header("Location: " . CSSPATH . "login.php");
            die();
        }
        ?>

     <script type="text/javascript">
         $(document).ready(function() {
             $("#pageloader").fadeOut(2000);
         });
     </script>

     <div id="pageloader" style="">
         <div class="pageloader">
             <div class="thecube">
                 <div class="cube c1"></div>
                 <div class="cube c2"></div>
                 <div class="cube c4"></div>
                 <div class="cube c3"></div>
             </div>

             <div class="textedit">
                 <span class="site-name">Partner Portal.</span>
                 <span class="site-tagline">Please Wait...</span>
             </div>
         </div><!-- .pageloader -->
     </div>
     <title>Partner Dashboard</title>
 </head>

 <body>

     <div class="container-fluid">
         <div class="row banner">

             <div class="col-md-2 col-lg-3">
                 <img class="logo" src="<?php echo CSSPATH; ?>images/logo.png" alt="logo">
             </div>
             <div class="col-md-10 col-lg-9 menu">
                 <div class="navbar-collapse collapse" style="padding-right: 80px;">
                     <ul id="w0" class="navbar-nav nav">
                         <li class="dropdown">
                             <a href="#" class="dropdown-toggle" data-toggle="dropdown">Menu<span class="caret"></span></a>
                             <div class="dropdown-menu">
                                 <ul>
                                     <li><a href="<?php echo CSSPATH; ?>VendorDashboard.php">Partner Dashboard</a></li>
                                     <li><a href="<?php echo CSSPATH; ?>Vendorcompleted.php">Completed Dashboard</a></li>
                                     <li><a href="<?php  echo CSSPATH; ?>Vendorpending.php">BSO Pending Status</a></li>
                                     <li><a href="<?php  echo CSSPATH; ?>BroadbandPending.php">BB Pending Status</a></li>
                                     <li><a href="<?php  echo CSSPATH; ?>bb_bulkUpload.php">BB Bulk Upload</a></li>
									 <li><a href="<?php  echo CSSPATH; ?>SifyAdmin/partner_bulk_upload/partner_feas_bulk.php">Partner Feasibility Bulk Upload</a></li> 
                                 </ul>
                             </div>
                         </li>
                     </ul>
                 </div>
             </div>
         </div>

         <div class="inpage_breadcrumbbg">
             <div class="container-fluid">
                 <div class="row">
                     <div class="col-sm-6">

                     </div>
                     <div class="col-sm-6">
                         <div class="logout">
                             <a href="<?php echo CSSPATH; ?>logout.php" title="Click Here to logout"><i class="glyphicon glyphicon-log-out"></i>&nbsp;Logout</a>
                         </div>

                         <div class="welcome">Welcome <span>
                                 <?php
                                    include_once("common.php");
                                    session_start();

                                    $VendorDetails = $_SESSION['PROVIDER_SESSION'];
                                    //print_r($VendorDetails);

                                    $vendoName = '';
                                    foreach ($VendorDetails as $vendorValues) {

                                        $vendoName = $vendorValues['PARTNER_NAME'];
                                    }
                                    echo $vendoName;
                                    //print_r($vendoID);
                                    //print_r($vendoName);
                                    ?> </span></div>
                     </div>
                 </div>
             </div>
         </div>
       
         <h1>File Upload</h1>
         
    <form id="uploadForm" enctype="multipart/form-data">
    <input type="hidden" id="vendor_id" value="<?php echo isset($_SESSION['PROVIDER_SESSION'][0]['VENDOR_ID']) ? $_SESSION['PROVIDER_SESSION'][0]['VENDOR_ID'] : ''; ?>">



    <input type="file" name="file" id="fileInput" accept=".csv" style="width:300px !important;margin-bottom: 10px;">
<button type="submit" class="btn btn-primary">Upload File</button>
<a href="<?php echo LINK_PATH; ?>/BB_BulkUpload.csv" class="btn btn-primary" target="_blank">Sample Template</a>

    </form>
    <div id="dataTableContainer" style="display: none;">
        <table id="dataTable">
            <thead>
            <tr>
                <th>FCF Feasibility ID</th>
                <th>Feasibility Status</th>
                <th>OTC</th>
                <th>ARC</th>
				<th>SLA</th>
                <th>Static IP</th>
                <th>Static IP Cost</th>
                <th>Remarks</th>
                <th>Status</th>
                <th>Error</th>
            </tr>
            </thead>
            <tbody></tbody>
        </table>
    </div>
    <div id="status"></div>
         

<script>
    document.getElementById('uploadForm').addEventListener('submit', function(event) {
        event.preventDefault();
        let formData = new FormData();
        var vendorId = $("#vendor_id").val();

        formData.append('file', document.getElementById('fileInput').files[0]);
        formData.append('session', vendorId);
        fetch('upload.php', {
            method: 'POST',
            body: formData
        })
        .then(response => response.json())
        .then(data => {
        const dataTable = document.getElementById('dataTable');
        const tbody = dataTable.querySelector('tbody');
        document.getElementById('fileInput').value = '';

        // Clear existing rows
        tbody.innerHTML = '';

        // Populate table with data
        data.forEach(record => {
            const row = document.createElement('tr');
            row.innerHTML = `
        <td class="${record.Activity.toLowerCase() === 'validation error' ? 'error-text' : ''}">${record.fcf_feasibility_id}</td>
        <td class="${record.Activity.toLowerCase() === 'validation error' ? 'error-text' : ''}">${record.feasibilityStatus}</td>
        <td class="${record.Activity.toLowerCase() === 'validation error' ? 'error-text' : ''}">${record.OTC}</td>
        <td class="${record.Activity.toLowerCase() === 'validation error' ? 'error-text' : ''}">${record.ARC}</td>
        <td class="${record.Activity.toLowerCase() === 'validation error' ? 'error-text' : ''}">${record.sla}</td>
        <td class="${record.Activity.toLowerCase() === 'validation error' ? 'error-text' : ''}">${record.staticIP}</td>
        <td class="${record.Activity.toLowerCase() === 'validation error' ? 'error-text' : ''}">${record.staticIPCost}</td>
        <td class="${record.Activity.toLowerCase() === 'validation error' ? 'error-text' : ''}">${record.remarks}</td>
        <td class="${record.Activity.toLowerCase() === 'validation error' ? 'error-text' : ''}">${record.status}</td>
        <td class="${record.Activity.toLowerCase() === 'validation error' ? 'error-text' : ''}">${record.Activity}</td>
    `;
                tbody.appendChild(row);
            });

       

        document.getElementById('dataTableContainer').style.display = 'block';
        })
        .catch(error => {
            console.error('Error:', error);
        });
    });

    

</script>

     <footer class="footer">
         <div class="container-fluid">
             <div class="row">
                 <div class="copyright col-sm-12 text-center">Copyright © 2020,<span>
                         &nbsp;<a target="_blank" href="http://corporate.sify.com/">Sify Technologies
                             Limited.</a></span>&nbsp;All rights reserved.
                 </div>
             </div>
         </div>
     </footer>
	
 </body>

 </html>