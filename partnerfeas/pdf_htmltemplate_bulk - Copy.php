<?php 
date_default_timezone_set('Asia/Kolkata');

$style = '
<style>

body
{
font-size:10px;
}
 
</style>';

    $data['template1'] = $style.'<page backtop="20mm" backbottom="10mm" style="font-size: 12px">

    <page_header>
        <table width="100%" border="0"  cellpadding="0" cellspacing="0" align="center" >
            <tr>
                <td style="font-weight:bold;font-size:20px;text-align:center;color:#606A77;" >'.$vendor_rslt[0]['PARTNER_NAME'] ? $result['PARTNER_NAME'] : ''.'</td>
            </tr>';	
            $data['template2'] =        '<tr>
                <td style="font-size:12px;">
                '.$vendor_rslt[0]['ADDRESS'] ? $vendor_rslt[0]['ADDRESS'] : ''.'
                </td>
            </tr>
            
        </table>';
        $data['template3'] =    '<b><hr></b>
        </page_header>';

        $data['template4'] =   '<table width="100%" border="0"  cellpadding="0" cellspacing="0" align="center" class="">
            <tr>
                <td style="font-size:14px;">
                    <b>FEASIBILITY & COMMERCIAL PROPOSAL </b>
                </td>
            </tr>  
        </table>';

        $data['template5'] =   '<table width="100%" border="0"  cellpadding="0" cellspacing="0"  class="">
            <tr>
                <td style="font-size:14px;">
                    <b>To: </b>
                </td>
            </tr>  
            <tr>
                <td style="font-size:13px;">
                    Sify Technologies Limited, 
                </td>
            </tr>
            <tr>
                <td style="font-size:13px;">
                    2nd Floor, Tidel Park, Rajiv Gandhi Salai, Taramani, 
                </td>
            </tr>
            <tr>
                <td style="font-size:13px;">
                    Chennai - 600113
                </td>
            </tr>

        </table>';

        $data['template6'] =   '
        <div style="font-size:13px"><b>Feasibility ID &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; :</b>  '.$result['FEASIBILITY_ID'] ? $result['FEASIBILITY_ID'] : ''.'</div>

        <div style="font-size:13px"><b>Customer Name &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;:</b>   '.$result['CUST_NAME'] ? $result['CUST_NAME'] : ''.'</div>

        <div style="font-size:13px"><b>Implementation Address  :</b>  '.$result['ADDRESS'] ? $result['ADDRESS'] : ''.'
        </div>

        <div style="font-size:13px"><b>City &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;:</b>  '.$result['FEAS_CITY'] ? $result['FEAS_CITY'] : ''.'</div>

        <div style="font-size:13px"><b>State &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;:</b>  '.$result['STATE'] ? $result['STATE'] : ''.'</div>

        <div style="font-size:13px"><b>Pincode &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; :</b>  '.$result['PINCODE'] ? $result['PINCODE'] : ''.'</div>

        <div style="font-size:13px"><b>Band Width &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;:</b>  '.$result['PORT_BW'] ? $result['PORT_BW'].'-'.$result['PORT_BW_TYPE'] : ''.'</div>

        <div style="font-size:13px"><b>Requester Name &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;:</b>  '.$result['SALES_PERSON'] ? $result['SALES_PERSON'] : ''.'</div>

        <div style="font-size:13px"><b>Feasibility Status &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;:</b>   '.$result['VEND_STATUS'] ? $result['VEND_STATUS'] : ''.'</div>';
        
        if($result['VEND_STATUS']=='Wireless Feasible'){

            $data['template7']=   
            '<div style="font-size:13px"><b>Mast Heights (in Mts)* &nbsp;&nbsp;&nbsp; :</b> '.$result['VEND_MST_HGT'].'</div>

                <div style="font-size:13px"><b>Mast Type* &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;:</b> '.$result['VEND_MST_TYPE'].'</div>

            <div style="font-size:13px"><b>OTC(Rs.) &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;   :</b>   '.$result['VEND_OTC'].' </div>

            <div style="font-size:13px"><b>ARC(Rs.) &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;:</b>   '.$result['VEND_ARC'].' </div>

            <div style="font-size:13px"><b>Delivery Timeline &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;:</b>   '.$result['FVFI_DEL_TIME'].' </div>';

        }elseif($result['VEND_STATUS']=='Fiber Feasible') {

        $data['template8']=   '<div style="font-size:13px"><b>Fiber Distance in Kms &nbsp;&nbsp;&nbsp; :</b> '.$result['VEND_FIB_KMS'].'</div>

        <div style="font-size:13px"><b>OTC(Rs.) &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;   :</b>   '.$result['VEND_OTC'].' </div>

        <div style="font-size:13px"><b>ARC(Rs.) &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;:</b>   '.$result['VEND_ARC'].' </div>

        <div style="font-size:13px"><b>Delivery Timeline &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;:</b>   '.$result['FVFI_DEL_TIME'].' </div>';
        }

        $data['template9'] =   '
        <div style="font-style:14px;"><b><u>Terms and Conditions:</u> </b></div>
        <ol>
            <li>
                Price mentioned are exclusive of any taxes.
            </li>
            <li>
                Feasibility is valid for a period of 3 months. 
            </li>
        </ol>

        <hr>
        
        <table width="100%" border="0"  cellpadding="0" cellspacing="0" align="center" >
            <tr>
                <td class="" style="font-size:12px;">&nbsp;<br />
                    Proposal generated by ayan@gmai.com on IP Address:  '.$_SERVER['REMOTE_ADDR'].'.   Dated '.date('d M Y H:i').' hrs.
                </td>
            </tr> 
        </table>
        </page>';

?>