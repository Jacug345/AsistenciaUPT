<?php
require_once '../modelos/reportes.php';
require_once "../libs/fpdf.php";
session_start();

$asistencia = new Asistencia();

if (isset($_GET["op"])) {
    $op = $_GET["op"];
    $fecha_inicio = $_GET["fecha_inicio"] ?? date("Y-m-d");
    $fecha_fin = $_GET["fecha_fin"] ?? date("Y-m-d");
    $tipo_reporte = $_GET["tipo_reporte"] ?? "";

    // Obtener el empleado_id desde el GET o desde la sesión
    $empleado_id = $_GET["empleado_id"] ?? $_SESSION['empleado_id'] ?? "";

    switch ($op) {
        // Reportes específicos
        case 'reporte_general':
            generarReporte("Reporte General Específico", $asistencia->listarPorFechasYTipo($fecha_inicio, $fecha_fin, $tipo_reporte));
            break;

        case 'reporte_empleado':
            if ($empleado_id) {
                generarReporte("Reporte Específico por Empleado", $asistencia->listarPorEmpleadoYFechas($empleado_id, $fecha_inicio, $fecha_fin, $tipo_reporte));
            } else {
                echo "Error: No se encontró el ID del empleado.";
            }
            break;

        case 'reporte_gremio':
            $departamento_id = $_GET["departamento_id"] ?? "";
            generarReporte("Reporte Específico por Gremio", $asistencia->listarPorDepartamentoYFechas($departamento_id, $fecha_inicio, $fecha_fin, $tipo_reporte));
            break;

        // Reporte de empleado autenticado (usando la sesión)
        case 'reporte_personal':
            if (isset($_SESSION['FK_empleado'])) {
                $empleado_id = $_SESSION['FK_empleado'];
                generarReporte("Reporte Personal del Empleado", $asistencia->listarPorEmpleadoYFechas($empleado_id, $fecha_inicio, $fecha_fin, $tipo_reporte));
            } else {
                echo "Error: No se encontró el ID del empleado en la sesión.";
            }
            break;

        // Reportes por intervalos
        case 'reporte_diario_general':
        case 'reporte_semanal_general':
        case 'reporte_mensual_general':
        case 'reporte_anual_general':
            generarReporte("Reporte General por Intervalo", $asistencia->listarPorFechasYTipo($fecha_inicio, $fecha_fin, $tipo_reporte));
            break;

        case 'reporte_diario_empleado':
        case 'reporte_semanal_empleado':
        case 'reporte_mensual_empleado':
        case 'reporte_anual_empleado':
            if ($empleado_id) {
                generarReporte("Reporte por Intervalo - Empleado", $asistencia->listarPorEmpleadoYFechas($empleado_id, $fecha_inicio, $fecha_fin, $tipo_reporte));
            } else {
                echo "Error: No se encontró el ID del empleado.";
            }
            break;

        case 'reporte_diario_gremio':
        case 'reporte_semanal_gremio':
        case 'reporte_mensual_gremio':
        case 'reporte_anual_gremio':
            $departamento_id = $_GET["departamento_id"] ?? "";
            generarReporte("Reporte por Intervalo - Gremio", $asistencia->listarPorDepartamentoYFechas($departamento_id, $fecha_inicio, $fecha_fin, $tipo_reporte));
            break;

        case 'reporte_diario_personal':
        case 'reporte_semanal_personal':
        case 'reporte_mensual_personal':
        case 'reporte_anual_personal':
            if (isset($_SESSION['FK_empleado'])) {
                $empleado_id = $_SESSION['FK_empleado'];
                generarReporte("Reporte Personal por Intervalo", $asistencia->listarPorEmpleadoYFechas($empleado_id, $fecha_inicio, $fecha_fin, $tipo_reporte));
            } else {
                echo "Error: No se encontró el ID del empleado en la sesión.";
            }
            break;

        default:
            echo "Operación no reconocida.";
            break;
    }
}


function generarReporte($titulo, $rspta)
{

    
    $pdf = new FPDF();
    $pdf->AliasNbPages(); // Permite usar {nb}
    $pdf->AddPage();

  
    $logo_upts = '../files/usuarios/cabecera.png';

    $pdf->Image($logo_upts, 25, 10, 170, 20); // Logotipo Venezuela (ajustado)
  

    // Título centrado debajo de los logotipos
    $pdf->SetFont('Arial', 'B', 12);
    $pdf->Ln(25); // Espaciado
    $pdf->Cell(0, 10, utf8_decode('Reporte General de Asistencia'), 0, 0, 'C');
    $pdf->Ln(15); // Espaciado
    // Información del reporte
    global $fecha_inicio, $fecha_fin;

    $pdf->SetFont('Arial', '', 10);
    $pdf->SetFillColor(230, 230, 230); // Fondo gris claro
    $pdf->SetDrawColor(0, 0, 0); // Bordes negros
    $pdf->Cell(190, 10, utf8_decode('Información del reporte'), 1, 1, 'C', true);
    $pdf->Cell(190, 10, utf8_decode("Rango de Fechas: $fecha_inicio a $fecha_fin"), 1, 1, 'C');
    $pdf->Ln(5); // Espaciado
    // Encabezados de la tabla
    $pdf->SetFont('Arial', 'B', 10);
    $pdf->SetFillColor(200, 220, 255); // Fondo de los encabezados
    $pdf->Cell(190, 10, '', 0, 1, 'C'); // Línea vacía centrada
    $pdf->Cell(38, 10, utf8_decode('Empleado'), 1, 0, 'C', true);
    $pdf->Cell(38, 10, utf8_decode('Fecha'), 1, 0, 'C', true);
    $pdf->Cell(38, 10, utf8_decode('Hora'), 1, 0, 'C', true);
    $pdf->Cell(38, 10, utf8_decode('Tipo'), 1, 0, 'C', true);
    $pdf->Cell(38, 10, utf8_decode('Departamento'), 1, 1, 'C', true);

    // Contenido de la tabla
    $pdf->SetFont('Arial', '', 10);
    while ($reg = $rspta->fetch_object()) {
        $pdf->Cell(38, 10, utf8_decode($reg->empleado), 1, 0, 'C');
        $pdf->Cell(38, 10, utf8_decode($reg->fecha), 1, 0, 'C');
        $pdf->Cell(38, 10, utf8_decode($reg->hora), 1, 0, 'C');
        $pdf->Cell(38, 10, utf8_decode($reg->tipo), 1, 0, 'C');
        $pdf->Cell(38, 10, utf8_decode($reg->nombre_departamento), 1, 1, 'C');
    }

    $pdf->Output();
}




?>
