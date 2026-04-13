<?php
require "../config/conexion.php";

class Reposo {
    public function __construct() {}

    // Método para insertar un nuevo registro de reposo
    public function insertar($fecha_inicio, $fecha_fin, $empleado_id, $tipo, $justificante, $img_justificante, $codigojustificativo) {
        $sql = "INSERT INTO reposo (fecha_inicio, fecha_fin, FK_empleado, tipo, Justificante, img_justificante, codigo_justificante,fecha_emision)
                VALUES ('$fecha_inicio', '$fecha_fin', '$empleado_id', '$tipo', '$justificante', '$img_justificante', '$codigojustificativo','$fecha_inicio')";
        return ejecutarConsulta($sql);
    }

    // Método para listar todos los reposos
    public function listar($tipo) {
        // Determinar el estado según el tipo (0 = Activo, 1 = Terminado)
        $estado = ($tipo == 0) ? 0 : 1;
    

        $sql = "SELECT r.*, CONCAT(e.nombre, ' ', e.apellidos) AS empleado, e.documento_numero 
                FROM reposo r 
                INNER JOIN empleados e ON r.FK_empleado = e.id where estado_reposo = $estado" ;
        return ejecutarConsulta($sql);
    }

    public function obtenerReposoPorId($id_reposo) {
        $sql = "SELECT r. *,
                    CONCAT(e.nombre, ' ', e.apellidos) AS empleado, 
                    e.documento_numero, 
                    e.ID_departamento,
                     d.nombre_departamento as departamento,
                
                    r.img_justificante AS imagen 
                FROM reposo r 
                INNER JOIN empleados e ON r.FK_empleado = e.id 
                INNER JOIN departamento d ON e.ID_departamento = d.ID_departamento  
                WHERE r.ID_reposo = '$id_reposo'";
        return ejecutarConsultaSimpleFila($sql);
    }
    

    // Método para calcular la fecha fin ignorando fines de semana y días no laborables
    public function calcularFechaFin($fecha_inicio, $dias) {
        $fecha_actual = $fecha_inicio;
        $dias_habiles = 0;

        while ($dias_habiles < $dias) {
            $fecha_actual = date("Y-m-d", strtotime($fecha_actual . "+1 day")); // Incrementar un día

            // Verificar si es fin de semana
            $dia_semana = date("N", strtotime($fecha_actual));
            if ($dia_semana == 6 || $dia_semana == 7) {
                continue; // Sábado (6) o Domingo (7)
            }

            // Verificar si es día no laborable según la tabla calendario_laboral
            $sql = "SELECT COUNT(*) AS total FROM calendario_laboral WHERE fecha = '$fecha_actual'";
            $resultado = ejecutarConsultaSimpleFila($sql);
            if ($resultado['total'] > 0) {
                continue; // Día no laborable
            }

            // Incrementar los días hábiles
            $dias_habiles++;
        }

        return $fecha_actual; // Fecha fin
    }

    // Método para verificar si un empleado tiene un reposo activo
    public function verificarReposoActivo($empleado_id) {
        $fecha_actual = date("Y-m-d");
        $sql = "SELECT COUNT(*) AS total 
                FROM reposo 
                WHERE FK_empleado = '$empleado_id' 
                AND '$fecha_actual' BETWEEN fecha_inicio AND fecha_fin And estado_reposo=0" ;
        $resultado = ejecutarConsultaSimpleFila($sql);
        return $resultado['total'] > 0; // Retorna true si hay un reposo activo
    }

    // Método para actualizar el estado del empleado
    public function actualizarEstadoEmpleado($empleado_id, $nuevo_estado) {
        $sql = "UPDATE empleados SET estado = '$nuevo_estado' WHERE id = '$empleado_id'";
        return ejecutarConsulta($sql);
    }
}
?>
