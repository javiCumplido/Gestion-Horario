<?php

require_once __DIR__ . "/../../config/routes.php";
require_once ROOT_DIR . "Controladores/Clase/C_Clase.php";

$CObjeto = new C_Clase();
$datos = $CObjeto->listarClases();

include $CObjeto->vista;
