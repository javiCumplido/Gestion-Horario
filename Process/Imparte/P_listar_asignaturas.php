<?php

require_once __DIR__ . "/../../config/routes.php";
require_once ROOT_DIR . "Controladores/Imparte/C_Imparte.php";

$CObjeto = new C_Imparte();
$datos = $CObjeto->listarAsignaturas();

include $CObjeto->vista;
