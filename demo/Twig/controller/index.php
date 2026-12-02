<?php

require_once "../../../vendor/autoload.php";

use Fize\View\ViewSingleton;

$config = [
    'view'  => '../view',
    'cache' => '../runtime',
    'debug' => true
];

new ViewSingleton('Twig', $config);

$assigns = ['data' => ['name' => 'evai', 'mobile' => 12345678910]];

echo ViewSingleton::render('index', $assigns);
