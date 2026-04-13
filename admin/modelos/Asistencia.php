<?php
// Incluir la conexión a la base de datos
require "../config/conexion.php";

class Asistencia {
    // Constructor de la clase Empleado
    public function __construct() {}
    // Método para listar todos los registros de empleados
    public function listar() {
        $sql = "SELECT a.*, 
                       CONCAT(e.nombre,' ',e.apellidos) as empleado, 
                       e.codigo, 
                       e.ID_departamento,  -- Seleccionamos el ID_departamento de la tabla empleados
                       d.nombre_departamento  -- También puedes seleccionar el nombre del departamento si lo necesitas
                FROM asistencias a 
                INNER JOIN empleados e ON a.empleado_id = e.id  
                INNER JOIN departamento d ON e.ID_departamento = d.ID_departamento  
                ORDER BY a.id DESC";
                
        return ejecutarConsulta($sql);
    }
    public function cantidad_asistencias_por_fecha()
    {
        $sql = "SELECT fecha, COUNT(*) AS cantidad FROM asistencias GROUP BY fecha ORDER BY fecha ASC";
        return ejecutarConsulta($sql);
    }
    
    
    // Método para listar y mostrar en un select los registros de empleados
    public function listar_reporte($fecha_inicio,$fecha_fin,$empleado_id) {
       
    $sql = "SELECT a.*, CONCAT(e.nombre,' ',e.apellidos) as empleado , e.codigo FROM asistencias a INNER JOIN empleados e ON a.empleado_id=e.id WHERE DATE(a.fecha)>='$fecha_inicio' AND DATE(a.fecha)<='$fecha_fin'AND a.empleado_id = '$empleado_id'";
        return ejecutarConsulta($sql);

    }
    public function agregarDiaNoLaborable($fecha, $tipo)
    {
        $sql = "INSERT INTO calendario_laboral (fecha, descripcion) VALUES ('$fecha', '$tipo')";
        return ejecutarConsulta($sql);
    }
    
    public function obtenerDiasNoLaborales()
    {
        $sql = "SELECT fecha, descripcion 
                FROM calendario_laboral";
        return ejecutarConsulta($sql);
    }
    public function eliminarDiaNoLaborable($fecha)
    {
        $sql = "DELETE FROM calendario_laboral WHERE fecha = '$fecha'";
        return ejecutarConsulta($sql);
    }
    public function conteoAsistencia($tipo) {
        $filtro = $this->getFiltroTiempo($tipo);
        $sql = "SELECT COUNT(*) as total 
                FROM (
                    SELECT DISTINCT empleado_id, DATE(fecha) as dia 
                    FROM asistencias 
                    WHERE fecha BETWEEN $filtro 
                    AND tipo IN ('Entrada', 'Entrada.H.T', 'E.tardia', 'E.tardia.T')
                ) as asistencia_diaria";
        $result = ejecutarConsultaSimpleFila($sql);
        return $result['total'];
    }
    
    

    // Método para obtener datos para gráficos según departamento
    public function graficoAsistencia($tipo) { 
        $filtro = $this->getFiltroTiempo($tipo);
        $sql = "SELECT d.nombre_departamento, COUNT(DISTINCT a.empleado_id) as cantidad 
                FROM asistencias a
                INNER JOIN empleados e ON a.empleado_id = e.id
                INNER JOIN departamento d ON e.ID_departamento = d.ID_departamento
                WHERE a.fecha BETWEEN $filtro
                GROUP BY d.nombre_departamento";
    
        $result = ejecutarConsulta($sql);
        $labels = [];
        $values = [];
    
        while ($row = $result->fetch_assoc()) {
            $labels[] = $row['nombre_departamento'];
            $values[] = $row['cantidad'];
        }
    
        return ['labels' => $labels, 'values' => $values];
    }
    

    // Método para generar el filtro de tiempo según el tipo de asistencia
    private function getFiltroTiempo($tipo) {
        switch ($tipo) {
            case 'daily':
                return "CURDATE() AND CURDATE()";
            case 'weekly':
                return "DATE_SUB(CURDATE(), INTERVAL (WEEKDAY(CURDATE())) DAY) 
                        AND DATE_ADD(CURDATE(), INTERVAL (6 - WEEKDAY(CURDATE())) DAY)";
            case 'monthly':
                return "DATE_FORMAT(CURDATE(), '%Y-%m-01') AND LAST_DAY(CURDATE())";
            default:
                return "CURDATE() AND CURDATE()"; // Fallback a diario
        }
    }
    

    public function conteoEmpleadosPorDepartamento() {
        $sql = "SELECT d.nombre_departamento, COUNT(e.id) as cantidad 
                FROM empleados e
                INNER JOIN departamento d ON e.ID_departamento = d.ID_departamento
                GROUP BY d.nombre_departamento";
    
        $result = ejecutarConsulta($sql);
        $labels = [];
        $values = [];
    
        while ($row = $result->fetch_assoc()) {
            $labels[] = $row['nombre_departamento'];
            $values[] = $row['cantidad'];
        }
    
        return ['labels' => $labels, 'values' => $values];
    }
    
    public function conteoInasistencias($tipo) {
        $filtro = $this->getFiltroTiempo($tipo);
    
        // Si la consulta es diaria, ajustamos la fecha para que sea el día anterior
        if ($tipo == 'daily') {
            $filtro = "'".date('Y-m-d', strtotime('-1 day'))."'"; // Fecha de ayer
        }
    
        $sql = "SELECT d.nombre_departamento, 
                       COUNT(DISTINCT e.id) as cantidad 
                FROM empleados e
                INNER JOIN departamento d ON e.ID_departamento = d.ID_departamento
                WHERE e.id NOT IN (
                    SELECT DISTINCT a.empleado_id 
                    FROM asistencias a 
                    WHERE a.fecha = $filtro
                )
                GROUP BY d.nombre_departamento";
    
        $result = ejecutarConsulta($sql);
        $labels = [];
        $values = [];
    
        while ($row = $result->fetch_assoc()) {
            $labels[] = $row['nombre_departamento'];
            $values[] = $row['cantidad'];
        }
    
        return ['labels' => $labels, 'values' => $values];
    }

// Verificar asistencia semanal
public function verificarAsistenciaSemanal($empleado_id)
{
    $sql = "SELECT COUNT(DISTINCT DATE(fecha)) as dias_con_asistencia 
            FROM asistencias 
            WHERE empleado_id = '$empleado_id' 
            AND fecha >= DATE_SUB(CURDATE(), INTERVAL WEEKDAY(CURDATE()) DAY) 
            AND estado IN (0, 2)";
    
    $result = ejecutarConsultaSimpleFila($sql);
    return $result['dias_con_asistencia'] >= 5; // Verifica si asistió los 5 días hábiles
}


// Verificar asistencia mensual
public function verificarAsistenciaMensual($empleado_id)
{
    $sql = "SELECT COUNT(DISTINCT DATE(fecha)) as dias_con_asistencia 
            FROM asistencias 
            WHERE empleado_id = '$empleado_id' 
            AND MONTH(fecha) = MONTH(CURDATE()) 
            AND YEAR(fecha) = YEAR(CURDATE()) 
            AND estado IN (0, 2)";
    
    $result = ejecutarConsultaSimpleFila($sql);
    
    // Calcular días hábiles del mes
    $inicioMes = new DateTime('first day of this month');
    $finMes = new DateTime('last day of this month');
    $diasHabiles = 0;
    while ($inicioMes <= $finMes) {
        if ($inicioMes->format('N') < 6) { // De lunes a viernes
            $diasHabiles++;
        }
        $inicioMes->modify('+1 day');
    }

    return $result['dias_con_asistencia'] >= $diasHabiles; // Compara con el total de días hábiles
}
public function obtenerEventos($fk_empleado) {
    $sql = "(SELECT fecha AS start, '✓ asistencia' AS title, '#28a745' AS color 
             FROM asistencias 
             WHERE empleado_id = '$fk_empleado' 
               AND estado IN (0,2) 
             GROUP BY fecha)
             
            UNION 
            
            (SELECT fecha AS start, '❌ inasistencia' AS title, '#dc3545' AS color 
             FROM asistencias 
             WHERE empleado_id = '$fk_empleado' 
               AND estado IN (5) 
             GROUP BY fecha)
             UNION 
            
             (SELECT fecha AS start, '❗ Falta' AS title, '#cc5239' AS color 
              FROM asistencias 
              WHERE empleado_id = '$fk_empleado' 
                AND estado IN (2,3,4,8,9) 
              GROUP BY fecha)";

    return ejecutarConsulta($sql); // Devuelve el resultado sin procesarlo aquí
}


public function obtenerFaltas($fk_empleado, $fecha) {
    $sql = "SELECT tipo 
            FROM asistencias 
            WHERE empleado_id = '$fk_empleado' 
              AND fecha = '$fecha' 
              AND estado IN (2,3,4,5,8,9)";

    return ejecutarConsulta($sql);
}



}

 

?>
