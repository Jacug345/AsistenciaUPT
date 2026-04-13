<?php
require_once '../modelos/Asistencia.php'; // Se incluye el archivo que contiene la clase Asistencia

$asistencia = new Asistencia(); // Se instancia un objeto de la clase Asistencia

$empleado_id = isset($_POST["empleado_id"]) ? limpiarCadena($_POST["empleado_id"]) : ""; // Se obtiene el ID del empleado de la solicitud POST

// Se ejecuta un switch para determinar la acción a realizar según el parámetro 'op' enviado por GET
switch ($_GET["op"]) {
   case 'listar':
    $rspta = $asistencia->listar(); // Se obtienen todas las asistencias
    $data = array(); // Se crea un array para almacenar los datos de las asistencias

    while ($reg = $rspta->fetch_object()) { // Se recorre el resultado de la consulta
        $color = '';
        $icon = '';
        switch ($reg->estado) {
            case 0: // Entrada y Entrada.H.T
                $color = 'bg-green';
                $icon = ($reg->tipo == 'Entrada.H.T') ? '<span class="icon-span"><i class="fa fa-sun-o"></i></span>' : '';
                break;
            case 1: // Salida y Salida.H.T
                $color = 'bg-red';
                $icon = ($reg->tipo == 'Salida.H.T') ? '<span class="icon-span"><i class="fa fa-sun-o"></i></span>' : '';
                break;
            case 2: // E.tardia y E.tardia.T
                $color = 'bg-dark-green';
                break;
            case 3: // Salida.Temprana.M y Salida.Temprana.H.T
                $color = 'bg-deep-red';
                break;
            case 4: // Retiro
                $color = 'bg-orange';
                break;
            case 5: // Inasistencia
                $color = 'bg-gray';
                break;
            case 6: // Entrada F.H
                $color = 'bg-light-red';
                break;
            case 7: // Salida F.H
                $color = 'bg-light-green';
                break;
            case 8: // Entrada.D.R
                $color = 'bg-light-gray';
                break;
            case 9: // Salida.D.R
                $color = 'bg-dark-gray';
                break;
        }

        // Generación del dato 4 con el color y el ícono asignado
        $data[] = array(
            "0" => $reg->empleado,
            "1" => $reg->fecha,
            "2" => ($reg->hora === "00:00:00") 
            ? '<span class="label bg-red">No marcada</span>' 
            : $reg->hora, // Si no es "00:00:00", muestra la hora
            "3" => $reg->nombre_departamento,
           "4" => '<span class="label ' . $color . '">' . $reg->tipo . '</span>' . $icon .
    (
        ($reg->estado == 2 || $reg->estado == 3 || $reg->estado == 5|| $reg->estado == 8|| $reg->estado == 9) && empty($reg->motivante)
            ? ' <button class="btn btn-warning btn-xs btnMotivo" onclick="registro_motivante(' . $reg->id . ')"><i class="fa fa-plus"></i></button>'
            : (($reg->estado != 0 && $reg->estado != 1 && !empty($reg->motivante))
                ? ' <button class="btn btn-info btn-xs btnMotivoV" onclick="visual_motivante(\'' . htmlspecialchars(addslashes($reg->motivante), ENT_QUOTES) . '\')"><i class="fa fa-eye"></i></button>'
                : '')
    )

        );
    }

    // Enviar los datos a DataTables
    $results = array(
        "sEcho" => 1,
        "iTotalRecords" => count($data),
        "iTotalDisplayRecords" => count($data),
        "aaData" => $data
    );
    echo json_encode($results);
    break;


    case 'listar_asistencia': // Caso para listar las asistencias dentro de un rango de fechas y para un empleado específico
        $fecha_inicio = $_REQUEST["fecha_inicio"]; // Se obtiene la fecha de inicio del rango
        $fecha_fin = $_REQUEST["fecha_fin"]; // Se obtiene la fecha de fin del rango
        $empleado_id = $_REQUEST["empleado_id"]; // Se obtiene el ID del empleado

        $rspta = $asistencia->listar_reporte($fecha_inicio, $fecha_fin, $empleado_id); // Se obtienen las asistencias según el rango de fechas y el empleado
        $data = array(); // Se crea un array para almacenar los datos de las asistencias

        // ... (código similar al caso 'listar' para procesar y devolver los datos)

        $item = 0; // Variable para contar los items en el listado
        while ($reg = $rspta->fetch_object()) { // Se recorre el resultado de la consulta
            $data[] = array( // Se agregan los datos de cada asistencia al array
        
                "0" => $reg->codigo,
                "1" => $reg->empleado,
                "2" => $reg->fecha,
                "3" => $reg->hora,
                "4" => ($reg->tipo == 'Entrada') ? '<span class="label bg-green">' . $reg->tipo . '</span>' : '<span class="label bg-orange">' . $reg->tipo . '</span>',
            );
            $item++; // Se incrementa el contador de items
        }
        
        // Se crea un array con la información necesaria para DataTables
        $results = array(
            "sEcho" => 1, // Información para DataTables
            "iTotalRecords" => count($data), // Total de registros para DataTables
            "iTotalDisplayRecords" => count($data), // Total de registros a mostrar en DataTables
            "aaData" => $data // Datos de las asistencias para DataTables
        );
        
        echo json_encode($results); // Se devuelve la información en formato JSON
        
        break;
        case 'eventos':
            require_once "../modelos/Asistencia.php";
            $asistencia = new Asistencia();
            
            // Obtener el FK_empleado desde la URL
            $fk_empleado = isset($_GET['fk_empleado']) ? $_GET['fk_empleado'] : 0;
        
            $result = $asistencia->obtenerEventos($fk_empleado);
        
            $eventos = [];
            while ($row = $result->fetch_assoc()) {
                $eventos[] = [
                    'title' => $row['title'],
                    'start' => $row['start'],
                    'color' => $row['color']
                ];
            }
        
            echo json_encode($eventos);
            break;
        
            case 'obtenerFaltas':
                require_once "../modelos/Asistencia.php";
                $asistencia = new Asistencia();
            
                $fk_empleado = isset($_GET['fk_empleado']) ? $_GET['fk_empleado'] : 0;
                $fecha = isset($_GET['fecha']) ? $_GET['fecha'] : '';
            
                $result = $asistencia->obtenerFaltas($fk_empleado, $fecha);
            
                $faltas = [];
                while ($row = $result->fetch_assoc()) {
                    $faltas[] = [
                        'tipo' => $row['tipo']
                    ];
                }
            
                echo json_encode($faltas);
                break;
            
                case 'hora_servidor':
                    echo date("H:i:s");
                    break;
                
        case 'registrar_inasistencias':
    try {
        $sql = "
            INSERT INTO asistencias (empleado_id, hora, fecha, tipo, motivante, estado)
            SELECT 
                e.id AS empleado_id,
                '' AS hora,
                CURDATE() AS fecha,
                'Inasistencia.M' AS tipo,
                'No marcó entrada en la mañana - Administrativo' AS motivante,
                5 AS estado
            FROM empleados e
            LEFT JOIN asistencias entrada_manana
                ON e.id = entrada_manana.empleado_id 
                AND entrada_manana.fecha = CURDATE()
                AND entrada_manana.tipo IN ('Entrada', 'E.tardia')
            LEFT JOIN asistencias inasistencia_manana
                ON e.id = inasistencia_manana.empleado_id
                AND inasistencia_manana.fecha = CURDATE()
                AND inasistencia_manana.tipo = 'Inasistencia.M'
            WHERE e.estado = 1 -- Solo empleados activos
              AND e.ID_departamento = 24 -- Departamento Administrativo
              AND entrada_manana.id IS NULL -- No marcó entrada en la mañana
              AND inasistencia_manana.id IS NULL;
        ";

        $conexion->query($sql); // Ejecutar la consulta
        echo json_encode(['success' => true]);
    } catch (Exception $e) {
        echo json_encode([
            'success' => false,
            'message' => 'Inasistencia Registrada: ' . $e->getMessage()
        ]);
    }
    break;
    case 'registrarSalidaNM':
        $sql = "
            INSERT INTO asistencias (empleado_id, hora, fecha, tipo, motivante, estado)
            SELECT 
                e.id AS empleado_id,
                '' AS hora,
                CURDATE() AS fecha,
                'Salida N.M' AS tipo,
                'No marcó salida - Administrativo' AS motivante,
                5 AS estado
            FROM empleados e
            LEFT JOIN asistencias entrada_manana
                ON e.id = entrada_manana.empleado_id
                AND entrada_manana.fecha = CURDATE()
                AND entrada_manana.tipo IN ('Entrada', 'E.tardia')
            LEFT JOIN asistencias salida_manana
                ON e.id = salida_manana.empleado_id
                AND salida_manana.fecha = CURDATE()
                AND salida_manana.tipo IN ('Salida', 'Salida.Temprana')
            LEFT JOIN asistencias salida_no_marcada
                ON e.id = salida_no_marcada.empleado_id
                AND salida_no_marcada.fecha = CURDATE()
                AND salida_no_marcada.tipo = 'Salida N.M'
            WHERE e.estado = 1
              AND e.ID_departamento = 24
              AND entrada_manana.id IS NOT NULL
              AND salida_manana.id IS NULL
              AND salida_no_marcada.id IS NULL;
        ";
    
        $result = $conexion->query($sql);
        if ($result) {
            echo "ok";
        } else {
            echo "error";
        }
        break;
        case 'actualizar_reposos':
            $sql = "UPDATE reposo r
                INNER JOIN empleados e ON r.FK_empleado = e.id
                SET 
                    r.estado_reposo = 1,   -- Cambiar el estado del reposo a 1 (terminado)
                    e.estado = 1           -- Cambiar el estado del empleado a 1 (activo)
                WHERE 
                    r.estado_reposo = 0   -- Solo reposos activos
                    AND r.fecha_fin < CURDATE();";
        
            $query = $conexion->query($sql);
            
            if ($query) {
                echo json_encode(["success" => true]);
            } else {
                echo json_encode(["success" => false, "message" => "Error al actualizar reposos."]);
            }
            break;
        
    }
    