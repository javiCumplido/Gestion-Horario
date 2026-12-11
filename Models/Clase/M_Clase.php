<?php

require_once __DIR__ . "/../../config/routes.php";
require_once MODELS_DIR . "M_Conexion.php";

class M_Clase extends M_Conexion
{
    public function listarClaseId(string $id): array
    {
        $sql = "SELECT idClase, codigo AS codigoClase, nombre AS nombreClase FROM Clase WHERE idClase = {$id};";
        $res = $this->conexion->query($sql);
        if ($res->num_rows) {
            $listaClase = [];
            while ($fila = $res->fetch_array(MYSQLI_ASSOC)) {
                $listaClase = $fila;
            }
            return $listaClase;
        } else {
            return []; // no ha obtenido ninguna fila. ¿¿???
        }
    }
    public function listarClases(): array
    {
        $sql = "SELECT idClase, codigo AS codigoClase, nombre AS nombreClase FROM Clase;";
        $res = $this->conexion->query($sql);
        if ($res->num_rows) {
            $listaClase = [];
            while ($fila = $res->fetch_array(MYSQLI_ASSOC)) {
                $listaClase[] = $fila;
            }
            return $listaClase;
        } else {
            return []; // no ha obtenido ninguna fila. ¿¿???
        }
    }
}
