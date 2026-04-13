<?php
require_once "../modelos/Empleados.php"; // Se incluye el archivo que contiene la clase Empleado
require_once "../../vendor/autoload.php"; // Se incluye la librería Endroid QR Code

use Endroid\QrCode\QrCode;
use Endroid\QrCode\Writer\PngWriter;

$empleado = new Empleado(); // Se instancia un objeto de la clase Empleado

// Se obtienen los datos del formulario y se limpian para evitar inyección de código
$empleado_id = isset($_POST["empleado_id"]) ? limpiarCadena($_POST["empleado_id"]) : "";
$nombre = isset($_POST["nombre"]) ? limpiarCadena($_POST["nombre"]) : "";
$apellidos = isset($_POST["apellidos"]) ? limpiarCadena($_POST["apellidos"]) : "";
$documento_numero = isset($_POST["documento_numero"]) ? limpiarCadena($_POST["documento_numero"]) : "";
$telefono = isset($_POST["telefono"]) ? limpiarCadena($_POST["telefono"]) : "";
$codigo = isset($_POST["codigo"]) ? limpiarCadena($_POST["codigo"]) : "";
$correo = isset($_POST["correo"]) ? limpiarCadena($_POST["correo"]) : "";
$direccion = isset($_POST["direccion"]) ? limpiarCadena($_POST["direccion"]) : "";
$ID_departamento = isset($_POST["dp_id"]) ? limpiarCadena($_POST["dp_id"]) : "";

// Se ejecuta un switch para determinar la acción a realizar según el parámetro 'op' enviado por GET
switch ($_GET["op"]) {
    case 'guardaryeditar': 
        // Verificar si el documento ya está registrado
        $sqlDocumento = "SELECT * FROM empleados WHERE documento_numero = '$documento_numero'";
        
        if (!empty($_POST["empleado_id"])) {
            $sqlDocumento .= " AND id != '$empleado_id'";
        }
        
        $rsptaDocumento = ejecutarConsulta($sqlDocumento);
    
        // Verificar si el correo ya está registrado
        $correoExiste = $empleado->verificarCorreo($correo, $_POST["empleado_id"] ?? null);
    
        // Si el documento ya está registrado
        if ($rsptaDocumento->num_rows > 0) {
            echo json_encode(["status" => "error", "message" => "Ya está registrado un empleado con este número de cédula"]);
        }
        // Si el correo ya está registrado
        elseif ($correoExiste) {
            echo json_encode(["status" => "error", "message" => "El correo ingresado ya está en uso"]);
        }
        else {
            // Insertar nuevo empleado
            if (empty($_POST["empleado_id"])) {
                $rspta = $empleado->insertar($nombre, $apellidos, $documento_numero, $telefono, $correo, $direccion, $codigo, $ID_departamento);
                echo json_encode(["status" => $rspta ? "success" : "error", "message" => $rspta ? "Datos registrados correctamente" : "No se pudo registrar los datos"]);
            }
            // Editar empleado existente
            else {
                $rspta = $empleado->editar($empleado_id, $nombre, $apellidos, $documento_numero, $telefono, $correo, $direccion, $codigo, $ID_departamento);
                echo json_encode(["status" => $rspta ? "success" : "error", "message" => $rspta ? "Datos actualizados correctamente" : "No se pudo actualizar los datos"]);
            }
        }
        break;
    
    

    case 'mostrar': // Caso para mostrar los datos de un empleado específico
        $rspta = $empleado->mostrar($empleado_id);
        echo json_encode($rspta); // Se devuelve la información del empleado en formato JSON
        break;

    case 'listar': // Caso para listar todos los empleados
        $rspta = $empleado->listar();
        $data = array(); // Se crea un array para almacenar los datos de los empleados
        while ($reg = $rspta->fetch_object()) { // Se recorre el resultado de la consulta
            $data[] = array(
                "0" => '<button class="btn btn-warning btn-xs" onclick="mostrar('.$reg->id.')"><i class="fa fa-pencil"></i></button>',
                "1" => $reg->nombre,
                "2" => $reg->apellidos,
                "3" => $reg->documento_numero,
                "4" => $reg->telefono,
                "5" => $reg->correo,
                "6" => $reg->direccion,
                "7" => $reg->nombre_departamento,
                "8" => '<button class="btn btn-warning btn-xs" id="QR" onclick="mostrarQR(\''.$reg->codigo.'\')"><i class="fa fa-qrcode"></i></button>',
                "9" => ($reg->estado) ? '<span class="label bg-green">Activo</span>' : '<span class="label bg-red">Reposo</span>',
            );
        }
        $results = array(
            "sEcho" => 1, // Información para DataTables
            "iTotalRecords" => count($data), // Total de registros para DataTables
            "iTotalDisplayRecords" => count($data), // Total de registros a mostrar en DataTables
            "aaData" => $data // Datos de los empleados para DataTables
        );
        echo json_encode($results); // Se devuelve la información en formato JSON
        break;

        case 'select_empleado': // Caso para generar un select con la lista de empleados
            $rspta = $empleado->listar();
while ($reg = $rspta->fetch_object()) {
    echo '<option value="' . $reg->correo . '" data-id="' . $reg->id . '">' . $reg->nombre . ' ' . $reg->apellidos . '</option>';
}
            break;

            case 'select_empleadoreporte': // Caso para generar un select con la lista de empleados
                $rspta = $empleado->listar();
    while ($reg = $rspta->fetch_object()) {
        echo '<option value="' . $reg->id . '" data-id="' . $reg->id . '">' . $reg->nombre . ' ' . $reg->apellidos . '</option>';
    }
                break;
        
                case 'buscar_empleado':
                    $id = isset($_POST["id"]) ? limpiarCadena($_POST["id"]) : "";
                
                    if (!empty($id)) {
                        $response = $empleado->buscarEmpleadoPorId($id);
                
                        if ($response) {
                            echo json_encode($response);
                        } else {
                            echo json_encode(["error" => "No se encontraron datos del empleado."]);
                        }
                    } else {
                        echo json_encode(["error" => "ID del empleado no válido."]);
                    }
                    break;
                
    // Caso para generar el código QR
    case 'mostrar_qr':
        $codigo = isset($_POST['codigo']) ? limpiarCadena($_POST['codigo']) : '';
    
        // Obtener los datos del empleado por el código
        $rspta = $empleado->mostrarPorCodigo($codigo); // Asegúrate de que el modelo tenga este método
        if ($rspta) {
            // Generar el código QR con la librería Endroid
            $qrCode = new QrCode($codigo);
            $writer = new PngWriter();
            $qrImage = $writer->write($qrCode)->getString(); // Obtener la imagen en formato PNG
    
            // Agregar los datos del empleado al resultado
            $rspta['codigo_qr'] = 'data:image/png;base64,' . base64_encode($qrImage);
    
            // Retornar datos del empleado + QR
            echo json_encode($rspta);
        } else {
            echo json_encode(['error' => 'Empleado no encontrado.']);
        }
        break;
    
        case 'buscar_cedula':
            // Verificar si se envió el campo cedula
            if (isset($_POST['cedula'])) {
                $cedula = $_POST['cedula'];
                
                // Llamar al modelo para buscar por cédula
                require_once "../modelos/Empleados.php";
                $empleado = new Empleado();
                $resultado = $empleado->buscarPorCedula($cedula);
                
                if ($resultado) {
                    echo json_encode($resultado);
                } else {
                    echo json_encode(["error" => "No se encontró ningún empleado con la cédula especificada."]);
                }
            } else {
                echo json_encode(["error" => "Cédula no proporcionada."]);
            }
            break;
}
