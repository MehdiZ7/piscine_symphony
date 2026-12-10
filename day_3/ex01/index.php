<?php

require_once __DIR__ . '/TemplateEngine.php';
require_once __DIR__ . '/Text.php';

$text = new Text([
	"premiere ligne",
	"Seconde ligne",
]);

$text->append("Troisieme ligne");

$engine = new TemplateEngine();
$engine->createFile('text.html', $text);

echo "text.html created\n";
