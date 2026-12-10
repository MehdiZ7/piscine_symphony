<?php

require_once __DIR__ . '/TemplateEngine.php';
require_once __DIR__ . '/Elem.php';

try {
	$bad = new Elem('lol');
} catch (MyException $e){
	echo "Exception : " . $e->getMessage() . '\n';
}

$elem = new Elem('html');
$body = new Elem('body');
$body->pushElement(new Elem('p', 'Lorem ipsum', ['class' => 'text-muted']));
$elem->pushElement($body);

echo $elem->getHTML();

$engine = new TemplateEngine($elem);
$engine->createFile("page.html");

echo "page.html created.\n";

$table = new Elem('table');
$tr = new Elem('tr');
$tr->pushElement(new Elem('th', 'Nom'));
$tr->pushElement(new Elem('th', 'Valeur'));
$table->pushElement($tr);

$tr = new Elem('tr');
$tr->pushElement(new Elem('td', 'Pomme'));
$tr->pushElement(new Elem('td', '3'));
$table->pushElement($tr);

$ul = new Elem('ul');
$ul->pushElement(new Elem('li', 'Premier'));
$ul->pushElement(new Elem('li', 'Deuxième'));

$ol = new Elem('ol');
$ol->pushElement(new Elem('li', 'Étape 1'));
$ol->pushElement(new Elem('li', 'Étape 2'));

$page = new Elem('html');
$body2 = new Elem('body');
$body2->pushElement($table);
$body2->pushElement($ul);
$body2->pushElement($ol);
$page->pushElement($body2);
(new TemplateEngine($page))->createFile('table.html');
