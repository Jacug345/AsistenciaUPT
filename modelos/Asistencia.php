<?php
require "../admin/config/conexion.php";

class Asistencia
{
    // Constructor
    public function __construct()
    {
    }

    // Verificar código de persona
    public function verificarcodigo_persona($codigo_persona)
    {
        $sql = "SELECT e.id,e.estado, e.ID_departamento, CONCAT(e.nombre, ' ', e.apellidos) as empleado, e.documento_numero, e.telefono, d.nombre_departamento 
                FROM empleados e 
                INNER JOIN departamento d ON e.ID_departamento = d.ID_departamento 
                WHERE codigo = '$codigo_persona' 
                LIMIT 1";
        return ejecutarConsultaSimpleFila($sql);
    }

    // Obtener horarios del departamento
    public function obtener_horario_departamento($departamento_id)
    {
        $sql = "SELECT hora_entrada, hora_salida, hora_entradaT, hora_salidaT 
                FROM departamento 
                WHERE ID_departamento = '$departamento_id' 
                LIMIT 1";
        return ejecutarConsultaSimpleFila($sql);
    }

    // Buscar asistencia del día
    public function buscar_asistencia($codigo_persona, $fecha)
    {
        $sql = "SELECT * 
                FROM asistencias 
                WHERE empleado_id = (
                    SELECT id 
                    FROM empleados 
                    WHERE codigo = '$codigo_persona'
                ) AND fecha = '$fecha' 
                ORDER BY hora DESC 
                LIMIT 1";
        return ejecutarConsultaSimpleFila($sql);
    }

    // Verificar si ya existe entrada para un turno específico
    public function verificar_entrada_turno($empleado_id, $fecha, $tipos_turno)
    {
        if (!is_array($tipos_turno)) {
            $tipos_turno = [$tipos_turno]; // Convertir a array si no lo es
        }

        // Convertir los tipos de entrada a una lista para la consulta SQL
        $tipos = implode("','", $tipos_turno);
        $sql = "SELECT * 
                FROM asistencias 
                WHERE empleado_id = '$empleado_id' 
                  AND fecha = '$fecha' 
                  AND tipo IN ('$tipos') 
                LIMIT 1";
        return ejecutarConsultaSimpleFila($sql);
    }

    // Registrar asistencia
    public function registrar_asistencia($empleado_id, $hora, $fecha, $tipo, $estado)
    {
        $sql = "INSERT INTO asistencias (empleado_id, hora, fecha, tipo, estado) 
                VALUES ('$empleado_id', '$hora', '$fecha', '$tipo', '$estado')";
        return ejecutarConsulta($sql);
    }

    // Registrar retiro
    public function registrar_retiro($empleado_id, $hora, $fecha, $tipo, $motivante)
    {
        $sql = "INSERT INTO asistencias (empleado_id, hora, fecha, tipo, estado, motivante) 
                VALUES ('$empleado_id', '$hora', '$fecha', '$tipo', '4', '$motivante')";
        return ejecutarConsulta($sql);
    }

    // Registrar inasistencia si no hay asistencia en la jornada de la mañana
    public function registrar_inasistencia($empleado_id, $hora_salida, $fecha)
    {
        $sql = "SELECT COUNT(*) AS total 
                FROM asistencias 
                WHERE empleado_id = '$empleado_id' 
                  AND fecha = '$fecha' 
                  AND (tipo = 'Entrada' OR tipo = 'E.tardia')";
        $result = ejecutarConsultaSimpleFila($sql);

        if ($result['total'] == 0) {
            $sql_inasistencia = "INSERT INTO asistencias (empleado_id, hora, fecha, tipo, estado) 
                                 VALUES ('$empleado_id', '$hora_salida', '$fecha', 'Inasistencia.M', '9')";
            return ejecutarConsulta($sql_inasistencia);
        }

        return false;
    }

    // Editar motivo del retiro basado en empleado_id
    public function editar_motivo($id, $nuevo_motivante)
    {
        $sql = "UPDATE asistencias 
                SET motivante = '$nuevo_motivante' 
                WHERE id = '$id'";
        
        return ejecutarConsulta($sql);
    }
    public function obtenerDiasNoLaborales()
    {
        $sql = "SELECT fecha, descripcion 
                FROM calendario_laboral";
        return ejecutarConsulta($sql);
    }

   
}
