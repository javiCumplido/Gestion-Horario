<?php

require_once __DIR__ . '/../config/routes.php';
require_once ROOT_DIR . 'config/configdb.php';

class M_Conexion
{
    public mysqli $conexion;
    public function __construct()
    {
        $this->conexion = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
    }
}
