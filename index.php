<?php

require __DIR__ . "/vendor/autoload.php";
use Controllers\BusController;
use Views\VistaBus;

$vista = new VistaBus();
$controller = new BusController($vista);

$controller->demostrar();
