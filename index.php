<?php

require_once __DIR__ . "/config/routes.php";
require_once CONFIG_DIR . "config.php";

$controller = $_GET['controller'] ?? CONTROLLER;
$method = $_GET['method'] ?? METHOD;

// echo $controller . " | " . $method;
// echo "<br><br>";

$controllerRoute = CONTROLLERS_DIR . $controller . ".php";

require_once $controllerRoute;

// echo $controllerRoute;
// echo "<br><br>";

// echo file_exists($controllerRoute) ? "Existe" : "No";

// echo $controller;
$CObjeto = new $controller();
// echo $method;
$datos = $CObjeto->$method();

// echo $CObjeto->vista;

include_once $CObjeto->vista;
