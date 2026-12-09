<?php

function array2hash_sorted($array){
	$result = [];

	foreach ($array as $row){
		$key = $row[0];
		$value = $row[1];
		$result[$key] = $value;
	}
	krsort($result, SORT_STRING);
	return ($result);
}
