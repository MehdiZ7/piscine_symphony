<?php

require_once __DIR__ . '/TemplateEngine.php';
require_once __DIR__ . '/Elem.php';

$html = new Elem('html');

$head = new Elem('head');
$head->pushElement(new Elem('title', 'Ma page'));

$html->pushElement($head);

$body = new Elem('body');
$body->pushElement(new Elem('h1', 'Ceci est mon titre'));
$body->pushElement(new Elem('p', 'Ceci est mon paragraphe'));

$html->pushElement($body);

$engine = new TemplateEngine($html);
$engine->createFile('page.html');

echo "page.html created.\n";
