<?php

$states = [
'Oregon' => 'OR',
'Alabama' => 'AL',
'New Jersey' => 'NJ',
'Colorado' => 'CO',
];

$capitals = [
'OR' => 'Salem',
'AL' => 'Montgomery',
'NJ' => 'trenton',
'KS' => 'Topeka',
];

function search_by_states($str){
	global $states, $capitals;

	$values = str_getcsv($str);

	foreach ($values as $value){
		$value = trim($value);
		if (isset($states[$value])){
			$code = $states[$value];
			if (isset($capitals[$code])){
				$town = $capitals[$code];
				echo $town . " is the capital of " . $value . ".\n";
				continue ;
			}
		}
		$code = array_search($value, $capitals);
		if ($code !== false){
			$state = array_search($code, $states);
			if ($state !== false){
				echo $capitals[$code] . " is the capital of " . $state . ".\n";
				continue;
			}
		}

		echo $value . " is neither a capital nor a state.\n";
	}

}
