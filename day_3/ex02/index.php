<?php

require_once __DIR__ . '/HotBeverage.php';
require_once __DIR__ . '/Coffee.php';
require_once __DIR__ . '/Tea.php';
require_once __DIR__ . '/TemplateEngine.php';

$coffee = new Coffee();
$tea = new Tea();

$engine = new TemplateEngine();

$engine->createFile($coffee);
$engine->createFile($tea);

echo "Coffee.html and Tea.html created.\n";
