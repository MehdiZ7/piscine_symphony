<?php

$lines = file(__DIR__ . '/ex06.txt', FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
$elements = [];

foreach ($lines as $line){
	$line = trim($line);
	if ($line === ''){
		continue;
	}

	[$name, $attrs] = explode( ' = ', $line, 2);

	$data = [];

	foreach(explode(',', $attrs) as $part){
		[$key, $value] = explode(':', $part, 2);
		$data[trim($key)] = trim($value);
		}

	$elements[] = [
		'name' => $name,
		'position' => (int) $data['position'],
		'number' => (int) $data['number'],
		'small' => $data['small'],
		'molar' => $data['molar'],
		'electron' => $data['electron'],
	];
	}

$rows = [];
$current = [];

foreach ($elements as $element){
	if ($element['position'] === 0 && !empty($current)){
		$rows[] = $current;
		$current = [];
	}
	$current[$element['position']] = $element;
}

if (!empty($current)){
	$rows[] = $current;
}

$html = "<!DOCTYPE html>\n";
$html .= "<html lang=\"en\">\n";
$html .= "<head>\n";
$html .= "<meta charset=\"UTF-8\">\n";
$html .= "<title>Mendeleiev</title>\n";
$html .= "</head>\n";
$html .= "<body>\n";
$html .= "<table style=\"border-collapse: collapse;\">\n";

foreach ($rows as $row){
	$html .= "<tr>\n";
	for ($position = 0; $position < 18; $position++){
		if (isset($row[$position])){
			$element = $row[$position];
			$total = array_sum(array_map('intval', explode(' ', $element['electron'])));
			$electronLabel = $element['electron'] . ' electron' . ($total > 1 ? 's' : '');
			$html .= '<td style="border: 1px solid black; padding: 10px;">';
			$html .= '<h4>' . htmlspecialchars($element['name'], ENT_QUOTES, 'UTF-8') . '</h4>';
			$html .= '<ul>';
			$html .= '<li>No ' . $element['number'] . '</li>';
			$html .= '<li>' . htmlspecialchars($element['small'], ENT_QUOTES, 'UTF-8') . '</li>';
			$html .= '<li>' . htmlspecialchars($element['molar'], ENT_QUOTES, 'UTF-8') . '</li>';
			$html .= '<li>' . $electronLabel . '</li>';
			$html .= '</ul>';
			$html .= '</td>' . "\n";
		} else{
			$html .= "<td style=\"border: 1px solid black; padding: 10px;\"></td>\n";
		}
	}
	$html .= "</tr>\n";
}

$html .= "</table>\n";
$html .= "</body>\n";
$html .= "</html>\n";

file_put_contents(__DIR__ .'/mendeleiev.html', $html);
echo "mendeleiev.html created\n";
