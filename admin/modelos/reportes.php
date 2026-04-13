<?php
// Incluir la conexión a la base de datos
require "../config/conexion.php";

class Asistencia {
    // Constructor de la clase
    public function __construct() {}

    public function listarPorFechas($fecha_inicio, $fecha_fin) {
        $sql = "SELECT 
                    e.nombre as empleado, 
                    a.fecha, 
                    a.hora, 
                    a.tipo, 
                    d.nombre_departamento 
                FROM asistencias a 
                INNER JOIN empleados e ON a.empleado_id = e.id
                INNER JOIN departamento d ON e.ID_departamento = d.ID_departamento
                WHERE a.fecha BETWEEN '$fecha_inicio' AND '$fecha_fin'";
        return ejecutarConsulta($sql);
    }

    public function listarPorFechasYTipo($fecha_inicio, $fecha_fin, $tipoFalta) {
        $filtroTipo = $tipoFalta ? "AND a.estado = '$tipoFalta'" : "";

        $sql = "SELECT 
                    e.nombre as empleado, 
                    a.fecha, 
                    a.hora, 
                    a.tipo, 
                    d.nombre_departamento 
                FROM asistencias a 
                INNER JOIN empleados e ON a.empleado_id = e.id
                INNER JOIN departamento d ON e.ID_departamento = d.ID_departamento
                WHERE a.fecha BETWEEN '$fecha_inicio' AND '$fecha_fin' $filtroTipo";
        return ejecutarConsulta($sql);
    }

    public function listarPorFechasYEmpleado($fecha_inicio, $fecha_fin, $empleado_id) {
        $sql = "SELECT 
                    e.nombre as empleado, 
                    a.fecha, 
                    a.hora, 
                    a.tipo, 
                    d.nombre_departamento 
                FROM asistencias a 
                INNER JOIN empleados e ON a.empleado_id = e.id
                INNER JOIN departamento d ON e.ID_departamento = d.ID_departamento
                WHERE a.fecha BETWEEN '$fecha_inicio' AND '$fecha_fin'
                AND e.id = '$empleado_id'";
        return ejecutarConsulta($sql);
    }

    public function listarPorEmpleadoYFechas($empleado_id, $fecha_inicio, $fecha_fin, $tipo_reporte) {
        $sql = "SELECT 
                    e.nombre as empleado, 
                    a.fecha, 
                    a.hora, 
                    a.tipo, 
                    d.nombre_departamento 
                FROM asistencias a 
                INNER JOIN empleados e ON a.empleado_id = e.id
                INNER JOIN departamento d ON e.ID_departamento = d.ID_departamento
                WHERE e.id = '$empleado_id' 
                AND a.fecha BETWEEN '$fecha_inicio' AND '$fecha_fin'";

        if (!empty($tipo_reporte)) {
            $sql .= " AND a.estado = '$tipo_reporte'";
        }

        return ejecutarConsulta($sql);
    }

    public function listarPorDepartamentoYFechas($departamento_id, $fecha_inicio, $fecha_fin, $tipo_reporte) {
        $sql = "SELECT 
                    e.nombre as empleado, 
                    a.fecha, 
                    a.hora, 
                    a.tipo, 
                    d.nombre_departamento 
                FROM asistencias a 
                INNER JOIN empleados e ON a.empleado_id = e.id
                INNER JOIN departamento d ON e.ID_departamento = d.ID_departamento
                WHERE d.ID_departamento = '$departamento_id' 
                AND a.fecha BETWEEN '$fecha_inicio' AND '$fecha_fin'";

        if (!empty($tipo_reporte)) {
            $sql .= " AND a.estado = '$tipo_reporte'";
        }

        return ejecutarConsulta($sql);
    }
}
?>
