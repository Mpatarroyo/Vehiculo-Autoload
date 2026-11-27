<?php

require __DIR__ . "/vendor/autoload.php";
use Views\VistaVehiculo;
use Controllers\VehiculoController;


$vista= new VistaVehiculo();
$controller= new VehiculoController($vista);

$controller->demostrar();


