<?php

require_once __DIR__ . '/TemplateEngine.php';

$engine = new TemplateEngine();

$parameters = [
	'nom' => 'American Psycho',
	'auteur' => 'Bret Easton Ellis',
	'description' => 'Roman satirique et transgressif',
	'prix' => '9.50',
];

$engine->createFile('book.html', 'book_description.html', $parameters);

echo "book.html created\n";
