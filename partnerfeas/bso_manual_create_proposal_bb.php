<?php
    ########################################################################################
    # ORGANIZATION : SIFY TECHNOLOGIES LIMITED
    # DEVELOPED BY : Ayyanar
    # DATE	       : 22 MAR 2024
    #######################################################################################
    ob_start();
    include_once("common.php");
    session_start();
    extract($_REQUEST);
    //print_r($_SESSION); exit;
    $vcustomer = new SIFY_FEASIB_VENDOR_MAPPING();
    ini_set('memory_limit', '4095M');
    
    $query = "select distinct x.fcf_feasibility_id,v.FVFI_VEND_ID,v.fvfi_feas_status,v.fvfi_proposal_doc,v.FVFI_CLOSURE_DATE CREATED_ON
    From fus_conn_feasibility x, fus_vend_feas_impl v,FUS_BSO_VEND_CITYS ct
    where x.fcf_feasibility_id = v.fcf_feasibility_id and fcf_status = 'Y' and fvfi_proposal_doc is null
    and upper(fvfi_feas_status) in ('BROADBAND_FEASIBLE') and ct.vendorid = v.fvfi_vend_id
    and v.FVFI_CLOSURE_DATE > to_date('01-JAN-24') and rownum<=1000 order by v.FVFI_CLOSURE_DATE asc ";  

    /*$query = " select distinct x.fcf_feasibility_id,v.FVFI_VEND_ID,v.fvfi_feas_status,v.fvfi_proposal_doc,v.CREATED_ON 
    From fus_conn_feasibility x, fus_vend_feas_impl v 
    where x.fcf_feasibility_id = v.fcf_feasibility_id and fcf_status = 'Y' 
    and upper(fvfi_feas_status) in ('BROADBAND_FEASIBLE')
    and v.FVFI_VEND_ID=562 and x.fcf_feasibility_id='3074861'
    order by CREATED_ON asc ";  */
    
  //echo $query; exit;
  //and rownum<=500 
  //and x.FCF_FEASIBILITY_ID = 2778992 and v.FVFI_VEND_ID = 4

    $res_data = DB::ExecuteQuery($query);

    //print_r($res_data); exit;

    if(count($res_data)>0){

        foreach($res_data as $data) { 

            if($data['FVFI_FEAS_STATUS'] == 'broadband_feasible'){
                echo '<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
                    <script>
                        createpdf();
                        function createpdf(){
                            var restURL="BSO_feasibility_pdf_bulk_bb.php?feas_id='.trim($data['FCF_FEASIBILITY_ID']).'&vendor_id='.$data['FVFI_VEND_ID'].'";
                            $.ajax({
                                type: "GET",
                                url: restURL,
                                dataType:"json",
                            });
                        }
                    </script>';
                    echo 'Created Feasid : '.$data['FCF_FEASIBILITY_ID'];
			        echo '<br>';
            }		
        }

    }  	

?>