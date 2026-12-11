<?php

require_once __DIR__ . "/../../config/routes.php";
require_once MODELS_DIR . "M_Conexion.php";

class M_Asignatura extends M_Conexion
{
    public function buscarAsignaturaId(int $id)
    {
        $sql = "SELECT idAsignatura, codigo AS codigoAsignatura, nombre AS nombreAsignatura FROM Asignatura WHERE idAsignatura = {$id};";
        $res = $this->conexion->query($sql);
        if ($res->num_rows) {
            $listaAsignatura = [];
            while ($fila = $res->fetch_array(MYSQLI_ASSOC)) {
                $listaAsignatura = $fila;
            }
            return $listaAsignatura;
        } else {
            return []; // no ha obtenido ninguna fila. ¿¿???
        }
    }
}
