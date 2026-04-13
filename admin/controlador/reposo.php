<?php
require_once "../modelos/reposo.php";

$reposo = new Reposo();

// Captura y limpieza de datos del formulario
$empleado_id = isset($_POST["login"]) ? limpiarCadena($_POST["login"]) : "";
$dias = isset($_POST["dias"]) ? limpiarCadena($_POST["dias"]) : "";
$tipo_reposo = isset($_POST["tipo_reposo"]) ? limpiarCadena($_POST["tipo_reposo"]) : "";
$justificante = isset($_POST["motivanteR"]) ? limpiarCadena($_POST["motivanteR"]) : "";
$imagen = isset($_POST["imagen"]) ? limpiarCadena($_POST["imagen"]) : "";
$imagen_actual = isset($_POST["imagenactual"]) ? limpiarCadena($_POST["imagenactual"]) : "";
$codigojustificativo = isset($_POST["codigoreposo"]) ? limpiarCadena($_POST["codigoreposo"]) : "";

switch ($_GET["op"]) {
    case 'guardaryeditar':
        // Verificar si el empleado ya tiene un reposo activo
        $reposoActivo = $reposo->verificarReposoActivo($empleado_id);
        if ($reposoActivo) {
            echo "Error: El empleado ya tiene un reposo activo";
            break;
        }

        // Fecha inicio
        $fecha_inicio = date("Y-m-d");

        // Calcular la fecha fin ignorando fines de semana y días no laborables
        $fecha_fin = $reposo->calcularFechaFin($fecha_inicio, $dias);

        // Manejo de imagen
        $img_justificante = (!empty($_FILES['imagen']['name']))
            ? subirArchivo($_FILES['imagen'])
            : $imagen_actual;

        // Registro de reposo
        $rspta = $reposo->insertar($fecha_inicio, $fecha_fin, $empleado_id, $tipo_reposo, $justificante, $img_justificante,$codigojustificativo);

        // Actualizar estado del empleado a '0'
        if ($rspta) {
            $reposo->actualizarEstadoEmpleado($empleado_id, 0);
            echo "Éxito: Reposo registrado correctamente";
        } else {
            echo "Error: No se pudo registrar el reposo";
        }
        break;
        case 'listar': 
            // Obtener el parámetro 'tipo' de la solicitud
            $tipo = isset($_GET['tipo']) ? intval($_GET['tipo']) : 0;
        
            // Llamar al método listar con el filtro correspondiente
            $rspta = $reposo->listar($tipo);
            $data = array(); // Se crea un array para almacenar los datos
        
            // Recorrer el resultado de la consulta
            while ($reg = $rspta->fetch_object()) {
                $data[] = array(
                    "0" => $reg->empleado,
                    "1" => $reg->documento_numero,
                    "2" => $reg->fecha_inicio,
                    "3" => $reg->fecha_fin,
                    "4" => '<button class="btn btn-danger btn-xs" onclick="PDF(' . $reg->ID_reposo . ')"><i class="fa fa-file-pdf-o"></i></button>',
                    "5" => ($reg->estado_reposo) ? 
                        '<span class="label bg-red">Finalizado</span>' : 
                        '<span class="label bg-green">Activo</span>'
                );
            }
        
            // Preparar los resultados para DataTables
            $results = array(
                "sEcho" => 1, // Información para DataTables
                "iTotalRecords" => count($data), // Total de registros
                "iTotalDisplayRecords" => count($data), // Total de registros a mostrar
                "aaData" => $data // Datos para la tabla
            );
        
            // Devolver la respuesta en formato JSON
            echo json_encode($results);
            break;
        
    default:
        echo "Error: Operación no válida";
        break;
        
}


// Función para subir un archivo (imagen)
function subirArchivo($archivo) {
    $nombre_archivo = time() . "_" . $archivo['name'];
    $ruta_destino = "../files/reposos/" . $nombre_archivo;

    if (move_uploaded_file($archivo['tmp_name'], $ruta_destino)) {
        return $nombre_archivo;
    } else {
        return "";
    }
}
?>
