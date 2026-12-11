<?php

require_once __DIR__ . "/../config/routes.php";
require_once MODELS_DIR . "Imparte/M_Imparte.php";
require_once MODELS_DIR . "Clase/M_Clase.php";
require_once MODELS_DIR . "Asignatura/M_Asignatura.php";

class C_Imparte
{
    public string $vista;
    public string $mensaje;
    public array $dias;
    public array $horas;

    public function __construct()
    {
        $this->dias = ['L' => 'Lunes', 'M' => 'Martes', 'X' => 'Miercoles', 'J' => 'Jueves', 'V' => 'Viernes'];
        $this->horas = [1 => '08:15', 2 => '09:10', 3 => '10:05', 4 => '11:00', 5 => '12:25', 6 => '13:20', 7 => '14:15'];
    }

    public function listarProfesores(): array
    {
        $imparte = new M_Imparte();
        $clase = new M_Clase();
        $asignatura = new M_Asignatura();
        $this->vista = VIEWS_DIR . "listar_profesores.php";
        $datos = [];
        try {
            $datos['clase'] = $clase->listarClaseId($_POST['clase']);
            $datos['asignatura'] = $asignatura->buscarAsignaturaId($_POST['asignatura']);
            $datos['profesores'] = $imparte->listarProfesores($_POST['clase'], $_POST['asignatura']);
            $datos['dia'] = $_POST['dia'];
            $datos['hora'] = $_POST['hora'];
            if ($datos['clase']) {
                $this->mensaje = "Se ha obtenido la Clase correctamente.";
            } else {
                throw new Exception("No se han obtenido la Clase correctamente.");
            }
            if ($datos['asignatura']) {
                $this->mensaje .= "<br/>Se ha obtenido la fila de Asignatura correctamente.";
            } else {
                throw new Exception("<br/>No se ha obtenido la fila de Asignatura correctamente.");
            }
            if ($datos['profesores']) {
                $this->mensaje .= "<br/>Se han obtenido las filas de Profesores correctamente.";
            } else {
                throw new Exception("<br/>No se han obtenido las filas de Profesores correctamente.");
            }
            return $datos;
        } catch (Exception $e) {
            $this->mensaje = $e->getMessage();
            return [];
        }
    }

    public function listarAsignaturas(): array
    {
        $imparte = new M_Imparte();
        $clase = new M_Clase();
        $this->vista = VIEWS_DIR . "listar_asignaturas.php";
        $datos = [];
        $dias = $this->dias;
        $horas = $this->horas;
        $dia = null;
        $hora = null;
        if (isset($dias[$_POST['dia']])) {
            $clavesDias = array_keys($dias);
            $dia = array_search($_POST['dia'], $clavesDias);
        }
        if (isset($horas[$_POST['hora']])) {
            $clavesHoras = array_keys($horas);
            $hora = array_search($_POST['hora'], $clavesHoras);
        }
        echo "{$dia}";
        echo "{$hora}";
        try {
            $datos['asignaturas'] = $imparte->listarAsignaturas($_POST['clase']);
            $datos['clase'] = $clase->listarClaseId($_POST['clase']);
            if (!$dia && !$hora) {
                $dia = 0;
                $hora = 0;
            } elseif ($dia === 0) {
                if ($hora === 6) {
                    $dia++;
                    $hora = 0;
                } else {
                    $hora++;
                }
            } else {
                if ($hora === 5) {
                    $dia++;
                    $hora = 0;
                } else {
                    $hora++;
                }
            }
            $datos['dia'] = array_values($dias)[$dia];
            $datos['hora'] = array_values($horas)[$hora];
            if ($datos['clase']) {
                $this->mensaje = "Se ha obtenido la Clase correctamente.";
            } else {
                throw new Exception("No se han obtenido la Clase correctamente.");
            }
            if ($datos['asignaturas']) {
                $this->mensaje .= "<br/>Se han obtenido las filas de Asignaturas correctamente.";
            } else {
                throw new Exception("No se han obtenido las filas de Asignaturas correctamente.");
            }
            return $datos;
        } catch (Exception $e) {
            $this->mensaje = $e->getMessage();
            return [];
        }
    }
}
