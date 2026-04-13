<?php
require_once "../modelos/Horario.php"; // Se incluye el archivo que contiene la clase Empleado

$horario = new Horario(); // Se instancia un objeto de la clase Empleado

// Se obtienen los datos del formulario y se limpian para evitar inyección de código
$h_id = isset($_POST["h_id"]) ? limpiarCadena($_POST["h_id"]) : "";
$hora_entrada = isset($_POST["hora_entrada"]) ? limpiarCadena($_POST["hora_entrada"]) : "";
$hora_salida = isset($_POST["hora_salida"]) ? limpiarCadena($_POST["hora_salida"]) : "";

// Se ejecuta un switch para determinar la acción a realizar según el parámetro 'op' enviado por GET
switch ($_GET["op"]) {
    case 'guardaryeditar': // Caso para guardar o editar un empleado
        if (empty($_POST["h_id"])) { // Si el ID del empleado está vacío, se inserta un nuevo empleado
            $rspta = $horario->insertar($hora_entrada,$hora_salida);
            echo $rspta ? "Datos registrados correctamente" : "No se pudo registrar los datos";
        } else { // Si el ID del empleado no está vacío, se edita el empleado existente
            $rspta = $horario->editar($h_id, $hora_entrada,$hora_salida);
            echo $rspta ? "Datos actualizados correctamente" : "No se pudo actualizar los datos";
        }
        
        break;

    case 'mostrar': // Caso para mostrar los datos de un empleado específico
        $rspta = $horario->mostrar($h_id);
        echo json_encode($rspta); // Se devuelve la información del empleado en formato JSON
        break;

    case 'listar': // Caso para listar todos los empleados
    $rspta = $horario->listar();
    $data= array(); // Se crea un array para almacenar los datos de los empleados
    while ($reg = $rspta->fetch_object()) { // Se recorre el resultado de la consulta
        $data[]=array(
            "0"=>'<button class="btn btn-warning btn-xs" onclick="mostrar('.$reg->ID_horario.')"><i class="fa fa-pencil"></i></button>',
            "1"=>$reg->hora_entrada,
            "2"=>$reg->hora_salida,
         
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
    $rspta = $horario->listar();
    while ($reg = $rspta->fetch_object()) { // Se recorre el resultado de la consulta
        echo '<option value=' .$reg->ID_departamento. '>'. $reg->nombre_departamento .'</option>'; // Se generan las opciones del select
    }
    break;
}