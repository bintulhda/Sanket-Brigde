<?php

/*
	Get all sigml file in this folder
	convert them into json and dump them

	This will be loaded by the ui when the 
	avatar will play hello sign

	use gzip for json to make the file size
	small
*/

	header('Content-Type: application/json; charset=utf-8');

	$files = glob("*.sigml");
	$result = array();

	foreach ($files as $file) {
		$output = @file_get_contents($file);

		if ($output === false) {
			$output = null;
		} else {
			// Keep payload compact and consistent with previous output shape.
			$output = preg_replace('/[\t\n\r]+/', '', $output);
		}

		$filearr = explode(".", $file);
		$newarr = array('w' => $filearr[0], 's' => $output);

		array_push($result, $newarr);
	}

	echo json_encode($result);

?>