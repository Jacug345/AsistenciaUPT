<?php
require_once "../modelos/Departamento.php"; // Se incluye el archivo que contiene la clase Empleado

$departamento = new Departamento(); // Se instancia un objeto de la clase Empleado

// Se obtienen los datos del formulario y se limpian para evitar inyección de código
$dp_id = isset($_POST["dp_id"]) ? limpiarCadena($_POST["dp_id"]) : "";
$nombredp = isset($_POST["nombredp"]) ? limpiarCadena($_POST["nombredp"]) : "";
$hora_entrada = isset($_POST["hora_entrada"]) ? limpiarCadena($_POST["hora_entrada"]) : "";
$hora_salida = isset($_POST["hora_salida"]) ? limpiarCadena($_POST["hora_salida"]) : "";
$hora_entradaT = isset($_POST["hora_entradaT"]) ? limpiarCadena($_POST["hora_entradaT"]) : "";
$hora_salidaT = isset($_POST["hora_salidaT"]) ? limpiarCadena($_POST["hora_salidaT"]) : "";



// Se ejecuta un switch para determinar la acción a realizar según el parámetro 'op' enviado por GET
switch ($_GET["op"]) {
    case 'guardaryeditar': // Caso para guardar o editar un departamento
        // Validaciones de horas
        $hora_entrada = $_POST["hora_entrada"];
        $hora_salida = $_POST["hora_salida"];
        $hora_entradaT = $_POST["hora_entradaT"];
        $hora_salidaT = $_POST["hora_salidaT"];
        $nombredp = $_POST["nombredp"];
        $dp_id = isset($_POST["dp_id"]) ? $_POST["dp_id"] : null;
    
        // Convertir horas a formato de 24 horas para comparación
        $entrada = strtotime($hora_entrada);
        $salida = strtotime($hora_salida);
        $entradaT = strtotime($hora_entradaT);
        $salidaT = strtotime($hora_salidaT);

        if ($entrada  || $salida  > strtotime('12:00')) {
            echo "Error: la hora de la mañana debe ser antes de las 12.";
            break;
        }
        // Validar que las horas tengan un flujo lógico
        if ($salida <= $entrada) {
            echo "Error: La hora de salida debe ser posterior a la hora de entrada.";
            break;
        }
    
        // Validar que las horas de la tarde sean posteriores a las de la mañana
        if ($entradaT <= $salida || $entradaT < strtotime('12:00')) {
            echo "Error: La hora de entrada en la tarde debe ser posterior a la salida de la mañana y estar en la franja de la tarde (12:00 PM en adelante).";
            break;
        }
    
        // Validar que la hora de salida de la tarde sea posterior a la entrada de la tarde
        if ($salidaT <= $entradaT) {
            echo "Error: La hora de salida en la tarde debe ser posterior a la hora de entrada en la tarde.";
            break;
        }
    
        // Validaciones superadas, proceder con la inserción o actualización
        if (empty($dp_id)) { // Si el ID del departamento está vacío, se inserta un nuevo registro
            $rspta = $departamento->insertar($nombredp, $hora_entrada, $hora_salida, $hora_entradaT, $hora_salidaT);
            echo $rspta ? "Datos registrados correctamente" : "No se pudo registrar los datos";
        } else { // Si el ID del departamento no está vacío, se actualiza el registro existente
            $rspta = $departamento->editar($dp_id, $nombredp, $hora_entrada, $hora_salida, $hora_entradaT, $hora_salidaT);
            echo $rspta ? "Datos actualizados correctamente" : "No se pudo actualizar los datos";
        }
        break;
    

    case 'mostrar': // Caso para mostrar los datos de un empleado específico
        $rspta = $departamento->mostrar($dp_id);
        echo json_encode($rspta); // Se devuelve la información del empleado en formato JSON
        break;

    case 'listar': // Caso para listar todos los empleados
    $rspta = $departamento->listar();
    $data= array(); // Se crea un array para almacenar los datos de los empleados
    while ($reg = $rspta->fetch_object()) { // Se recorre el resultado de la consulta
        $data[]=array(
            "0"=>'<button class="btn btn-warning btn-xs" onclick="mostrar('.$reg->ID_departamento.')"><i class="fa fa-pencil"></i></button>',
            "1"=>$reg->nombre_departamento,
            "2"=>$reg->hora_entrada,
            "3"=>$reg->hora_salida,
            "4"=>$reg->hora_entradaT,
            "5"=>$reg->hora_salidaT,

         
            );
    }
    $results = array(
        "sEcho"=>1, // Información para DataTables
        "iTotalRecords"=>count($data), // Total de registros para DataTables
        "iTotalDisplayRecords"=>count($data), // Total de registros a mostrar en DataTables
        "aaData"=>$data); // Datos de los empleados para DataTables
    echo json_encode($results); // Se devuelve la información en formato JSON
    break;

case 'select_departamento': // Caso para generar un select con la lista de empleados
    $rspta = $departamento->listar();
    while ($reg = $rspta->fetch_object()) { // Se recorre el resultado de la consulta
        echo '<option value=' .$reg->ID_departamento. '>'. $reg->nombre_departamento .''.'</option>'; // Se generan las opciones del select
    }
    break;
    case 'select_departamento2': // Caso para generar un select con la lista de empleados
        $rspta = $departamento->listar();
        while ($reg = $rspta->fetch_object()) { // Se recorre el resultado de la consulta
            echo '<option value=' .$reg->ID_departamento. '>'. $reg->nombre_departamento .'</option>'; // Se generan las opciones del select
        }
        break;
}