<?php

require "../modelos/Asistencia.php";

$asistencia = new Asistencia();

switch ($_GET['op'] ?? '') {
    case 'agregarNoLaborable':
        $tipo = $_POST['tipo'] ?? '';
        $fechaInicio = $_POST['fechaInicio'] ?? '';
        $fechaFin = $_POST['fechaFin'] ?? '';

        if (empty($tipo) || empty($fechaInicio)) {
            echo json_encode(['error' => 'Faltan datos necesarios']);
            exit;
        }

        $resultado = true;

        if (empty($fechaFin) || $fechaInicio === $fechaFin) {
            $resultado = $asistencia->agregarDiaNoLaborable($fechaInicio, $tipo);
        } else {
            $inicio = new DateTime($fechaInicio);
            $fin = new DateTime($fechaFin);

            while ($inicio <= $fin) {
                $resultado = $resultado && $asistencia->agregarDiaNoLaborable($inicio->format('Y-m-d'), $tipo);
                $inicio->modify('+1 day');
            }
        }

        echo json_encode([
            'success' => $resultado,
            'message' => $resultado ? 'Día(s) no laborable(s) agregado(s) correctamente' : 'Error al agregar día(s) no laborable(s)'
        ]);
        break;

    case 'eliminarNoLaborable':
        $fecha = $_POST['fecha'] ?? '';

        if (empty($fecha)) {
            echo json_encode(['error' => 'Fecha no proporcionada']);
            exit;
        }

        $resultado = $asistencia->eliminarDiaNoLaborable($fecha);

        echo json_encode([
            'success' => $resultado,
            'message' => $resultado ? 'Día no laborable eliminado correctamente' : 'Error al eliminar el día no laborable'
        ]);
        break;

    default:
        $eventos = array();
        $dias_no_laborales = $asistencia->obtenerDiasNoLaborales();

        foreach ($dias_no_laborales as $dia) {
            $eventos[] = array(
                'title' => $dia['descripcion'], // Nombre del evento
                'start' => $dia['fecha'], // Fecha del evento
                'allDay' => true, // Todo el día
            );
        }

        header('Content-Type: application/json');
        echo json_encode($eventos);
        break;
}
