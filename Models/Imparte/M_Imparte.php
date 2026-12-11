<?php

require_once __DIR__ . "/../../config/routes.php";
require_once MODELS_DIR . "M_Conexion.php";

class M_Imparte extends M_Conexion
{
    public function listarProfesores(int $clase, int $asignatura): array
    {
        $sql = "SELECT DISTINCT p.idProfesor,  p.codigo AS codigoProfesor, p.nombre AS nombreProfesor, p.apellido1 AS apellido1Profesor, p.apellido2 AS apellido2Profesor FROM Imparte AS i INNER JOIN Asignatura AS a ON i.idAsignatura = a.idAsignatura INNER JOIN Profesor AS p ON i.idProfesor = p.idProfesor WHERE i.idClase = {$clase} && i.idAsignatura = {$asignatura} ORDER BY nombreProfesor ASC;";
        // echo $sql;
        $res = $this->conexion->query($sql);
        if ($res->num_rows) {
            $listaAsignaturas = [];
            while ($fila = $res->fetch_array(MYSQLI_ASSOC)) {
                $listaAsignaturas[] = $fila;
            }
            return $listaAsignaturas;
        } else {
            return [];
        }
    }

    public function listarAsignaturas(int $clase): array
    {
        $sql = "SELECT DISTINCT a.idAsignatura, a.codigo AS codigoAsignatura, a.nombre AS nombreAsignatura FROM Imparte AS i INNER JOIN Asignatura AS a ON i.idAsignatura = a.idAsignatura WHERE i.idClase = {$clase} ORDER BY nombreAsignatura ASC;";
        // echo $sql;
        $res = $this->conexion->query($sql);
        if ($res->num_rows) {
            $listaAsignaturas = [];
            while ($fila = $res->fetch_array(MYSQLI_ASSOC)) {
                $listaAsignaturas[] = $fila;
            }
            return $listaAsignaturas;
        } else {
            return [];
        }
    }
}
