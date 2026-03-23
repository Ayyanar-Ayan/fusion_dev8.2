<?php
include_once("../common.php");
$tracking_data .= "SELECT * from 
         (select a.fcf_opp_no,
         a.fcf_oppo_name,
         FCRC_CUST_NAME cust_name,
         b.fcrc_cust_id,
         a.fcf_provision_type activitiy,
         a.fcf_link_id,
         a.fcf_feasibility_id,
         (a.fcf_port_bw || a.fcf_port_bw_type) port_bw,
         (fcf_address1 || ',' || fcf_address2 || ',' || fcf_address3) address,
         FCF_CITY,
         FCF_STATE,
         a.fcf_pin,(trunc(sysdate) - trunc(fcf_created_on)) ageing,
         case when upper(r.fcfb_wireless_option) = 'ETHERNET DROP SIFY BSTN' then fcfb_wireless_option else 
           a.fcf_localloop_type end as fcf_localloop_type,
         null fcf_sifyonnet_fiber,
         case when upper(a.fcf_sifyonnet_fiber) = 'ETHERNET DROP SIFY POP' then fb.fcff_fibre_selection else 
           a.fcf_sifyonnet_fiber end as wired_lm,
         trunc(fcf_created_on) created_on,
         fcf_created_by, fb.fcff_service_prov serv_prov,
         r.fcfb_wireless_option wsg_output,r.fcfb_mast_height,r.fcfb_mast_type,r.fcfb_bstn_name,r.fcfb_stp_length,
         fcff_fibre_selection wired_output,fcff_total_km km,to_char(fcff_tot_capex) capex,to_char(fcff_tot_opex) opex,
		 trunc(r.fcfb_created_on) wsg_closed_date,trunc(fb.fcff_created_on) wired_closed_date
         from  FUS_CONN_REQ_CUST b,FUS_CONN_FEASIBILITY A
         left join fus_conn_fto_bb r
         on r.fcf_feasibility_id = a.fcf_feasibility_id and r.fcfb_status = 'Y'
         left join fus_conn_fto_fiber fb on a.fcf_feasibility_id = fb.fcf_feasibility_id and fb.fcff_status = 'Y'
         WHERE A.FCRC_ID = b.FCRC_ID AND A.FCF_STATUS = 'Y' and trunc(fcf_created_on) >= '01-JAN-23' 
         union all
     select a.fcf_opp_no,
         a.fcf_oppo_name,
         FCRC_CUST_NAME cust_name,
         b.fcrc_cust_id,
         a.fcf_provision_type activitiy,
         a.fcf_link_id,
         a.fcf_feasibility_id,
         (a.fcf_port_bw || a.fcf_port_bw_type) port_bw,
         (fcf_address1 || ',' || fcf_address2 || ',' || fcf_address3) address,
         FCF_CITY,
         FCF_STATE,
         a.fcf_pin,(trunc(sysdate) - trunc(fcf_created_on)) ageing,
         null fcf_localloop_type,
         null fcf_sifyonnet_fiber,
         a.fcf_sifyoffnet_ll wired_lm,
         trunc(fcf_created_on) created_on,
         fcf_created_by, ll.fcfl_vendor_id serv_prov,
         null wsg_output,
         null fcfb_mast_height,null fcfb_mast_type,null fcfb_bstn_name,null fcfb_stp_length,
         ll.fcfl_feasible_status wired_ouput,null km,ll.fcfl_total_otc capex,ll.fcfl_total_rc opex,
		 null wsg_closed_date,trunc(ll.fcfl_created_on) wired_closed_date
    from  FUS_CONN_REQ_CUST b,FUS_CONN_FEASIBILITY A
      left join fus_conn_fto_ll ll on ll.fcf_feasibility_id = a.fcf_feasibility_id and ll.fcfl_status = 'Y'
   WHERE A.FCRC_ID = b.FCRC_ID AND A.FCF_STATUS = 'Y'  and trunc(fcf_created_on) >= '01-JAN-23'
   and (a.fcf_localloop_type is null or a.fcf_sifyonnet_fiber is null) and a.fcf_sifyoffnet_ll is not null 
   union all
       select fcf_opp_no,
         fcf_oppo_name,
         cust_name,
         fcrc_cust_id,
         activitiy,
         fcf_link_id,
         FEASIBILITY_ID fcf_feasibility_id,
         (fcf_port_bw || fcf_port_bw_type) port_bw,
         f_address address,
         FCF_CITY,
         FCF_STATE,
         fcf_pin,(trunc(sysdate) - trunc(CREA_ON)) ageing,
         null fcf_localloop_type,
         null fcf_sifyonnet_fiber,
         'BSO' wired_lm,
         CREA_ON created_on,
         PARTNER_NAME fcf_created_by,serv_prov,
         null wsg_output,
         to_char(MAST_HT) fcfb_mast_height,MAST_TYPE fcfb_mast_type,null fcfb_bstn_name,null fcfb_stp_length,
          asn_status wired_ouput,km,to_char(OTC) capex,to_char(arc) opex,null wsg_closed_date,trunc(fv.CREA_ON) wired_closed_date
        from  fus_partner_feas_vw fv  where CREA_ON >= '01-JAN-23') WHERE 1=1 "; 
        if(!empty($_GET['feasibility_id'])){
          $tracking_data .=" and fcf_feasibility_id =".$_GET['feasibility_id'];
          }
          if(!empty($_GET['customer_name'])){
              $tracking_data .=" and CUST_NAME LIKE '%".strtoupper($_GET['customer_name'])."%' ";
          }
        $result = DB::ExecuteQuery($tracking_data);


        foreach($result as $data){
          $htmldata .= '<tr style="font-size: 14px;">             
          <td>'.$data['FCF_OPP_NO'].'</td>
          <td>'.$data['FCF_OPPO_NAME'].'</td>
          <td>'.$data['FCRC_CUST_ID'].'</td>
          <td>'.$data['CUST_NAME'].'</td>
          <td>'.$data['ACTIVITIY'].'</td>
          <td>'.$data['FCF_LINK_ID'].'</td>
          <td>'.$data['FCF_FEASIBILITY_ID'].'</td>
          <td>'.$data['PORT_BW'].'</td>
          <td>'.$data['ADDRESS'].'</td>
          <td>'.$data['FCF_CITY'].'</td>
          <td>'.$data['FCF_STATE'].'</td>
          <td>'.$data['FCF_PIN'].'</td>
          <td>'.$data['AGEING'].'</td>
          <td>'.$data['FCF_LOCALLOOP_TYPE'].'</td>
          <td>'.$data['WSG_OUTPUT'].'</td>
          <td>'.$data['FCFB_MAST_TYPE'].'</td>
          <td>'.$data['FCFB_MAST_HEIGHT'].'</td>
          <td>'.$data['FCFB_BSTN_NAME'].'</td>
          <td>'.$data['FCFB_STP_LENGTH'].'</td>
          <td>'.$data['WSG_CLOSED_DATE'].'</td>
          <td>'.$data['WIRED_LM'].'</td>
          <td>'.$data['SERV_PROV'].'</td>
          <td>'.$data['WIRED_OUTPUT'].'</td>
          <td>'.$data['CAPEX'].'</td>
          <td>'.$data['OPEX'].'</td>
          <td>'.$data['CREATED_ON'].'</td>
          <td>'.$data['WIRED_CLOSED_DATE'].'</td>
          <td>'.$data['FCF_CREATED_BY'].'</td></tr>';
        }
        echo json_encode(array("htmldata"=>$htmldata));
 ?>