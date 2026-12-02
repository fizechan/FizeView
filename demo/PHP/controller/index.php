<?php

require_once "../../../vendor/autoload.php";

use Fize\View\ViewSingleton;

$config = [
    'view'   => '../view',
    'suffix' => 'tpl'
];

new ViewSingleton('PHP', $config);
ViewSingleton::assign('name', '陈峰展');
echo ViewSingleton::render('index');
