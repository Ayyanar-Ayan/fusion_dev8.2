<?php 

ob_start();
error_reporting(0);

$file_data = array();
if (($handle = fopen("bso-pdf-csv.csv", "r")) !== FALSE) {  
	while (($handle_data = fgetcsv($handle, 1000, ",")) !== FALSE) {
		$handle_data = array_filter($handle_data);
		//print_r($handle_data); 
		if (!empty($handle_data)) {
			$file_data[] = $handle_data;
		}
	}
	fclose($handle);
}
array_shift($file_data);

	echo '<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>';
	foreach($file_data as $line => $data){
		if($data[0] !=''){
			echo '<script>
				createpdf();
				function createpdf(){
					var restURL="BSO_feasibility_pdf_bulk.php?feas_id='.$data[0].'&vendor_id='.$data[1].'";
					$.ajax({
						type: "GET",
						url: restURL,
						dataType:"json",
					});
				}
			</script>';
			echo 'Created Feasid : '.$data[0];
			echo '<br>';
		}
	}
?>



	



