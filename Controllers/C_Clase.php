<?php

require_once __DIR__ . "/../config/routes.php";
require_once MODELS_DIR . "Clase/M_Clase.php";

class C_Clase
{
    public string $vista;
    public string $mensaje;

    public function __construct()
    {
    }

    public function listarClases(): array
    {
        $clase = new M_Clase();
        $this->vista = VIEWS_DIR . "listar_clases.php";
        try {
            $datos = $clase->listarClases();
            if ($datos) {
                $this->mensaje = "Se han obtenido las filas de Clase correctamente.";
                return $datos;
            } else {
                throw new Exception("No se ha obtenido ninguna fila de Clases.");
            }
        } catch (Exception $e) {
            $this->mensaje = $e->getMessage();
            return [];
        }
    }
}
