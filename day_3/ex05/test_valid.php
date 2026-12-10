<?php

require_once __DIR__ . '/Elem.php';

function check($label, $elem, $expected) {
	$result = $elem->validPage();
	echo ($result === $expected ? "OK" : "FAIL") . " - $label\n";
}

function makeHead($withTitle = true, $withMeta = true) {
	$head = new Elem('head');
	if ($withTitle) $head->pushElement(new Elem('title', 'Titre'));
	if ($withMeta) $head->pushElement(new Elem('meta', null, ['charset' => 'UTF-8']));
	return $head;
}

function makePage($head, $body) {
	$html = new Elem('html');
	$html->pushElement($head);
	$html->pushElement($body);
	return $html;
}

/* Page valide */
$body = new Elem('body');
$body->pushElement(new Elem('p', 'Bonjour'));

$table = new Elem('table');
$tr = new Elem('tr');
$tr->pushElement(new Elem('th', 'Nom'));
$tr->pushElement(new Elem('td', 'Valeur'));
$table->pushElement($tr);
$body->pushElement($table);

$ul = new Elem('ul');
$ul->pushElement(new Elem('li', 'Un'));
$ul->pushElement(new Elem('li', 'Deux'));
$body->pushElement($ul);

check('page valide', makePage(makeHead(), $body), true);

/* Racine */
check('racine non html', new Elem('div'), false);

/* html */
$html = new Elem('html');
$html->pushElement(makeHead());
check('html sans body', $html, false);

$html = new Elem('html');
$html->pushElement(new Elem('body'));
$html->pushElement(makeHead());
check('body avant head', $html, false);

$html = new Elem('html');
$html->pushElement(makeHead());
$html->pushElement(new Elem('body'));
$html->pushElement(new Elem('p', 'x'));
check('html avec 3 enfants', $html, false);

/* head */
check('head sans title', makePage(makeHead(false, true), new Elem('body')), false);
check('head sans meta', makePage(makeHead(true, false), new Elem('body')), false);

$head = new Elem('head');
$head->pushElement(new Elem('title', 'A'));
$head->pushElement(new Elem('title', 'B'));
$head->pushElement(new Elem('meta', null, ['charset' => 'UTF-8']));
check('deux titles', makePage($head, new Elem('body')), false);

/* p */
$body = new Elem('body');
$p = new Elem('p', 'Texte');
$p->pushElement(new Elem('span', '!'));
$body->pushElement($p);
check('p avec span', makePage(makeHead(), $body), false);

/* table */
$body = new Elem('body');
$table = new Elem('table');
$table->pushElement(new Elem('div'));
$body->pushElement($table);
check('table avec div', makePage(makeHead(), $body), false);

$body = new Elem('body');
$table = new Elem('table');
$tr = new Elem('tr');
$tr->pushElement(new Elem('div'));
$table->pushElement($tr);
$body->pushElement($table);
check('tr avec div', makePage(makeHead(), $body), false);

/* ul / ol */
$body = new Elem('body');
$ul = new Elem('ul');
$ul->pushElement(new Elem('div'));
$body->pushElement($ul);
check('ul avec div', makePage(makeHead(), $body), false);

$body = new Elem('body');
$ol = new Elem('ol');
$ol->pushElement(new Elem('li', 'ok'));
$body->pushElement($ol);
check('ol avec li', makePage(makeHead(), $body), true);
