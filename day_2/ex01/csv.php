<?php

$content = file_get_contents(__DIR__ . '/ex01.txt');
$content = trim($content);
$values = str_getcsv($content);

foreach ($values as $value){
	echo $value . "\n";
}

