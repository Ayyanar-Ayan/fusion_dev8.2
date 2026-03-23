<!DOCTYPE html>
<html>
<head>
  <title>Customer Feasibility</title>
  <link href="includes/css/bootstrap.min.css" rel="stylesheet"> 
 
  <link rel="stylesheet" href="https://cdn.datatables.net/1.13.4/css/jquery.dataTables.min.css">
  <link rel="stylesheet" href="https://cdn.datatables.net/buttons/2.3.6/css/buttons.dataTables.min.css"> 
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
  

  <link href="includes/css/jquery.ui.core.css" rel="stylesheet" />
  <link href="includes/css/new_jquery-ui.css" rel="stylesheet">
  <link href="includes/css/token-input.css" rel="stylesheet" />
  <link href="includes/css/custom.css" rel="stylesheet" />
  <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />

  <!-- <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/css/bootstrap.min.css" rel="stylesheet">  -->
  <!-- <link href='https://ajax.googleapis.com/ajax/libs/jqueryui/1.12.1/themes/ui-lightness/jquery-ui.css' rel='stylesheet'> -->
  
  <style>
     body {
        background: #e6e6e6;
    }

    .header-color{
        background: #bfd630;
    }

    .form-header{
        background: #606a74;
        border-radius: 5px;
        color: #ffffff;
        padding-left: 5px;
        font-size: 20px;
        margin-bottom: 20px;
    }

    .form-row-bottom{
        margin-bottom: 10px;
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

    #loading-image {
    position: absolute;
    top: 100px;
    left: 240px;
    z-index: 100;
    }

    .label-title{
        font-size: 13px;
        font-weight: bold;
    }

    .label-title-placeholder{
        font-size: 13px;
        /* font-weight: bold; */
    }

    .input-group-append {
        cursor: pointer;
    }

    .ui-datepicker-header{
        background: #606a74 !important;
        border: #606a74 !important;
    }

    .ui-state-highlight{
        /* background: #606a74 !important; */
        border: #606a74 !important;
    }

    .button-style{
        padding-left: 50px;
        padding-right: 50px;
    }

    .parsley-errors-list{
        display: none;
    }
    .parsley-error{
        border :2px solid red!important;
        box-shadow: -5px 5px 24px 5px #E3E3E3;
        border-color: red!important;
    }

    .ui-menu-item-wrapper{
        font-size: 13px !important;
    }

    .token-input-list{
        width: 280px !important;
        border-radius: 5px !important;
    }

    ul.token-input-list {
        height: 50px !important;
        width: 817px !important;
        margin-left: 41px;
    }

    li#token-input-FCF_LINK_ID {
        height: 50px !important;
        width: 817px !important;
    }


    .dataTables_length select {
        border: 2px solid #aaa !important;
        width: 55px !important;
        height: 26px !important;
        padding: 0px !important;
    }

    .dataTables_filter input {
        border: 2px solid #aaa !important;
        height: 25px !important;
    }

    .dataTables_wrapper {
        /* width: 1300px; */
        margin: 0 auto;
    }

    .dt-buttons{
        padding-left: 20px;
        margin-top: -7px
    }

    #example_wrapper{
        margin-bottom: -15px
    }

    .add-button{
        background: #bfd630 !important;
    }

    .readonly{
        background: #afb9b4;
    }


    input[type='radio']:checked:after {
        width: 15px;
        height: 15px;
        border-radius: 15px;
        top: -2px;
        left: -1px;
        position: relative;
        background-color: #9b9da5;
        content: '';
        display: inline-block;
        visibility: visible;
        border: 2px solid black;
    }


    table, th, td {
        border: 1px solid #e4edf5;
        /* border-collapse: collapse; */
    }
    

  </style>  
</head>
<body>



<!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-dark header-color">
    <!-- Container wrapper -->
    <div class="container-fluid">
        <!-- Navbar brand -->
        <img src="logo/sify_logo.png" alt="logo" width="200" height="">
       
        <!-- Collapsible wrapper -->
        <div class="collapse navbar-collapse" id="navbarSupportedContent">
            <h6 style="margin-left: 520px;color:#585f66;"><?php echo $response['customer_name']; ?></h6>
        </div>
        <!-- Collapsible wrapper -->
    </div>
    <!-- Container wrapper -->
</nav>
<!-- Navbar -->