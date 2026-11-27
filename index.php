<?php

require __DIR__ . "/vendor/autoload.php";
use View\VistaVehiculo;
use App\Controller\VehiculoController;


$vista= new VistaVehiculo();
$controller= new VehiculoController($vista);

$controller->demostrar();


