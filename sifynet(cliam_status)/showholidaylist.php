<!--<html>
	<head>
		<style>
			.body-color{
				background: #d0ec38;
			}

			.text-name{
				border: 2px solid #ffff;
				width: 502px;
				text-align: center;
				height: 35px;
				padding-top: 13px;
				border-radius: 10px;
				margin-top: 150px;
				margin-left: 390px;
				font-size: 25px;
				background: #ffff;
				color: red;
				font-weight: bolder;
			}

		</style>
	</head>
	<body class="body-color">
		<div class="text-name">Calendar Holidays - 2024 Comming Soon...</div>
	</body>

</html>-->

<?php
//exit;
include("db_connection_test.php");

include("tablenames.php");
$tbl_calendarmaster = "si_calendarmaster";
	// Get the current calendar year
	$qry = "SELECT value FROM si_settings WHERE name = 'leave_allowed_year_2025'";
	$res = mysql_query( $qry );
	$arr = mysql_fetch_array( $res );
	$calendar_year = $arr['value'];

	// Get the locations
	$locations = array();
	$qry = "SELECT locid, locname FROM $tbl_location WHERE status = '0' ORDER BY locname";
	$res = mysql_query( $qry );
	if( mysql_num_rows( $res ) ){
		while( $arr = mysql_fetch_array( $res ) ){
			$cal_id = get_cal_id( $arr['locid'] );
			if( $cal_id ){
				$arr['calid'] = $cal_id;
				$locations[$arr['locid']] = $arr;
			}
		}
	}

	// Get the all holidays in the current calendar year
	$holidays = array();
	$holidays_desc = array();
	$qry = "SELECT holidayid, calid, holidaydate, holidaydesc FROM $tbl_leavecalendar WHERE year = '$calendar_year' AND type = 'N' ORDER BY holidaydate";
	$res = mysql_query( $qry );
	if( mysql_num_rows( $res ) ){
		while( $arr = mysql_fetch_array( $res ) ){
			$holidays[$arr['calid']][$arr['holidaydate']] = $arr['holidaydesc'];
			$holidays_desc[$arr['holidaydate']][] = $arr['holidaydesc'];
		}
	}
	ksort( $holidays );
	//$holidays_desc = array_unique( $holidays_desc );
	$new_holidays_desc = array();
	foreach( $holidays_desc as $date => $name ){
		$name = array_unique( $name );
		$new_holidays_desc[$date] = $name;
	}
	$holidays_desc = $new_holidays_desc;

//echo '<pre>';
//print_r( $holidays_desc );
//echo '</pre>';

	//Get the all calendar in the calendar year
	$calendars = array();
	$qry = "SELECT calid, TRIM( BOTH ',' FROM locations ) AS locations FROM $tbl_calendarmaster WHERE year = '$calendar_year' AND status = '0'";
	$res = mysql_query( $qry );
	if( mysql_num_rows( $res ) ){
		while( $arr = mysql_fetch_array( $res ) ){
			$calendars[$arr['calid']] = $arr['locations'];
		}
	}

	// Design the table
	$month_colors = array( 
						'Jan' => '#a3ba22',
						'Feb' => '#a3ba22',
						'Mar' => '#a3ba22',
						'Apr' => '#a3ba22',
						'May' => '#a3ba22',
						'Jun' => '#a3ba22',
						'Jul' => '#a3ba22',
						'Aug' => '#a3ba22',
						'Sep' => '#a3ba22',
						'Oct' => '#a3ba22',
						'Nov' => '#a3ba22',
						'Dec' => '#a3ba22'
					);

	$output = '';
?>
<div class="tableFixHead">
<table id="holiday_list" class="table table-stripped" cellspacing="1" cellpadding="5" border="0" style="background-color:#84fb84; width:100%">
<?php
		$span_arr = array();
		foreach( $holidays_desc as $date => $name ){
			$span_arr[] = date( 'M', strtotime( $date ) );
		}
		$count_span_arr = array_count_values( $span_arr );

?>

<thead>
<tr style="background-color: #FFFFFF;">
<th style="font-size:40px; font-weight:bold; background-color: #FFFFFF; text-align:center; width:10%; vertical-align:middle" colspan="3">
							Holidays <?php echo $calendar_year; ?> 
</th>
<?php
$i = 0;
		foreach( $locations as $arr ){ $i++; ?>
<th style="font-weight:bold; text-align:center; <?php if($i%2 == 0) { ?> background-color: #84fb84; <?php } else { ?> background-color: #a3ba22; <?php } ?>width:5%" valign="top"><?php echo to_vertical( $arr['locname'] ); ?></th>
<?php 		} ?>
</tr>
</thead>

<tbody>
<?php $span_added = array();
		foreach( $holidays_desc as $date => $name ){
			$month = date( 'M', strtotime( $date ) );
			$full_month = date( 'F', strtotime( $date ) );
?>
<tr>
	<?php if( !in_array( $month, $span_added ) ){ ?>
	<td rowspan="<?php echo $count_span_arr[$month]; ?>" style="position: sticky;left: -1px;font-weight:bold; vertical-align:middle; background-color:<?php echo $month_colors[$month];?> "><?php echo to_vertical( $month ); ?></td>
	<?php $span_added[] = $month; } ?>
	<td style="position: sticky;left: 46px;text-align:left; font-weight: bold; vertical-align:middle; background-color:84fb84;"> <?php echo implode( '/', $name ); ?> </td>					
	<td valign="top" style="position: sticky;left: 190px;font-size:12px; vertical-align:middle; font-weight:bold; text-align:center; background-color:#79c579; ">
							<?php echo date( 'M', strtotime( $date ) ); ?> <br> <?php echo   date( 'd', strtotime( $date ) ); ?> <br> <?php echo   date( 'D', strtotime( $date ) ); ?></td>


<?php foreach( $locations as $arr ){ ?>
<td  style="text-align:center; vertical-align:middle; font-weight:bold; background-color:#FFFFFF; width:5%">  


<?php				$is_holi = false;
				foreach( $name as $n ){
					if( in_array( $n, $holidays[$arr['calid']] ) && array_key_exists( $date, $holidays[$arr['calid']] ) ){
						$is_holi = true;
						break;
					}
				} 
				if( $is_holi ) { ?>
<img src="tick.png" width = "20" height = "20"title="<?php echo  implode( '/', $name ).' / '.date( 'M d, D', strtotime( $date ) ).' / '.ucfirst( $arr['locname'] ); ?>" />
				<?php	}		else  { ?>
	<img width = "20" height = "20" src="cross.png" /> 
				<?php } ?>
	</td>
		
<?php } ?>



</tr>
		<?php } ?>
</tbody>

	
</table>
</div>
<?php
	// Get the calendar ID of the location
	function get_cal_id( $loc_id = '' ){
		global $db, $tbl_calendarmaster, $calendar_year;

		$qry = "SELECT calid FROM $tbl_calendarmaster WHERE year = '$calendar_year' AND FIND_IN_SET(".$loc_id.",locations) AND status = '0' LIMIT 1";
		$res = mysql_query( $qry );
		if( mysql_num_rows( $res ) ){
			$arr = mysql_fetch_array( $res );
			return $arr['calid'];
		}else{
			return '0';
		}
	}

	// Display the text to vertically
	function to_vertical( $text = '', $month_color = false ){
		global $month_colors;
		$mnt_colors = array_values( $month_colors );

		$output = '';
		$text = strtoupper( trim( $text ) );
		$arr = explode( '/', $text );
		foreach( $arr as $frag ){
			$frag = trim( $frag );
			if( strlen( $frag ) ){
				//$output .= '<div style="float:right; margin-left:5px; font-weight:bold">';
				for( $i = 0; $i < strlen( $frag ); $i++ ){
					
					if( $month_color )
						$output .= '<span style="color:<?php $mnt_colors[$i] ?>">';

					$output .= substr( $frag, $i, 1 );

					if( $month_color )
						$output .= '</span>';

					$output .= '<br />';
				}
				//$output .= '</div>';
			}
		}
		return $output;
	}

	// Add month colors to the text
	function suffle_month_colors( $text = '' ){
		global $month_colors;
		$output = '';
		
		$len = strlen( $text );
		if( $len ){
			for( $i = 0; $i < $len; $i++ ){
				$rand_key = array_rand( $month_colors );
				$rand_key = ( $rand_key == 'Dec' ) ? '#000000' : $rand_key;
				$output .= '<span style="color:<?php $month_colors[$rand_key] ?>; margin:3px"><?php substr( $text, $i, 1 ) ?></span>';
			}
		}

		return $output;
	}

?>
<style>
.tableFixHead          {  height: 100%; }
.tableFixHead thead th { position: sticky; top: 0; z-index: 1; }

/* Just common table stuff. Really. */
table  { border-collapse: collapse; width: 100%; }
th, td { padding: 8px 16px; 
border-color: green;
border-style: solid;
border-width: 2px;
	}
th     { font-size:12px; background:#eee; }


    
</style>