<?php

function array2hash($array){
	$result = [];

	foreach ($array as $row){
		$key = $row[1];
		$value = $row[0];
		$result[$key] = $value;
	}
	return $result;
}
