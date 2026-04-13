<?php
// Inicializamos la sesión
session_start();

// Incluimos el modelo de la clase Usuario
require_once "../modelos/Usuario.php";

$usuario = new Usuario();

// Declaramos las variables que se van a recibir del formulario
$idusuario = isset($_POST["idusuario"]) ? limpiarCadena($_POST["idusuario"]) : "";
$fk_empleado = isset($_POST["FK_empleado"]) ? limpiarCadena($_POST["FK_empleado"]) : ""; // Captura el ID del empleado seleccionado

$ID_pregunta = isset($_POST["ID_pregunta"]) ? limpiarCadena($_POST["ID_pregunta"]) : "";
$respuesta = isset($_POST["respuesta"]) ? limpiarCadena($_POST["respuesta"]) : "";
$login = isset($_POST["login"]) ? limpiarCadena($_POST["login"]) : "";
$rol = isset($_POST["rol"]) ? limpiarCadena($_POST["rol"]) : ""; // Rol del formulario
$password = isset($_POST["clave"]) ? limpiarCadena($_POST["clave"]) : "";

// Dependiendo de la operación solicitada mediante la variable $_GET["op"]
switch ($_GET["op"]) {
    case 'guardaryeditar':
        // Verificar si el login ya existe en otro registro
        $sql_login = "SELECT id FROM usuarios WHERE FK_empleado = '$fk_empleado' AND id != '$idusuario'";
        $login_exists = ejecutarConsultaSimpleFila($sql_login);
    
        if ($login_exists) {
            echo json_encode([
                "status" => "error",
                "message" => "El empleado ya está registrado como usuario."
            ]);
        } else {
            $clavehash = !empty($password) ? hash("SHA256", $password) : null;
    
            if (empty($idusuario)) {
                $rspta = $usuario->insertar($fk_empleado, $login, $clavehash,$ID_pregunta,$respuesta);
                echo json_encode([
                    "status" => $rspta ? "success" : "error",
                    "message" => $rspta ? "Datos registrados correctamente" : "No se pudo registrar los datos del usuario."
                ]);
            } else {
                // Validar si el FK_empleado actual coincide con el del formulario
                if (!empty($_SESSION['FK_empleado']) && $_SESSION['FK_empleado'] == $fk_empleado) {
                    echo json_encode([
                        "status" => "error",
                        "message" => "No puedes modificar tu propio rol de usuario."
                    ]);
                    break;
                }
    
    
                // Proceder con la edición si tiene permisos
                $rspta = $usuario->editar($idusuario, $login, $clavehash, $rol,$ID_pregunta,$respuesta);
                echo json_encode([
                    "status" => $rspta ? "success" : "error",
                    "message" => $rspta ? "Datos actualizados correctamente" : "No se pudo actualizar los datos del usuario."
                ]);
            }
        }
        break;
    
    
    
        case 'desactivar':
            // Obtener los datos del usuario a desactivar
            $usuarioADesactivar = $usuario->mostrar($idusuario);
        
            // Convertir a objeto si se devuelve como un array
            $usuarioADesactivar = $usuarioADesactivar ? (object) $usuarioADesactivar : null;
        
            if ($usuarioADesactivar) {
                $rolUsuarioDesactivado = $usuarioADesactivar->rol;
                $rolUsuarioActivo = $_SESSION['rol']; // El rol del usuario activo
        
                // Validaciones basadas en la jerarquía de roles
                if ($rolUsuarioActivo == 2) { // Super admin
                    // Super admin puede desactivar empleados (1) y administradores (0)
                    if ($rolUsuarioDesactivado == 2) { // No puede desactivar otros super admins
                        echo "No puedes desactivar a otro super admin.";
                        break;
                    }
                } elseif ($rolUsuarioActivo == 0) { // Administrador
                    // Administrador puede desactivar empleados (1)
                    if ($rolUsuarioDesactivado == 0 || $rolUsuarioDesactivado == 2) { // No puede desactivar administradores (0) ni super admins (2)
                        echo "No puedes desactivar a administradores o super admins.";
                        break;
                    }
                    
                } else { // Empleados y roles no permitidos
                    echo "No tienes permisos para desactivar usuarios.";
                    break;
                }
            } else {
                echo "Usuario no encontrado.";
                break;
            }
        
            // Proceder con la desactivación
            $rspta = $usuario->desactivar($idusuario);
            echo $rspta ? "Datos desactivados correctamente" : "No se pudo desactivar los datos";
            break;
        
        


    case 'activar':
        // Llamamos al método activar de la clase Usuario
        $rspta = $usuario->activar($idusuario);
        echo $rspta ? "Datos activados correctamente" : "No se pudo activar los datos";
        break;

    case 'mostrar':
        // Llamamos al método mostrar de la clase Usuario
        $rspta = $usuario->mostrar($idusuario);
        // Devolvemos el resultado como un objeto JSON
        echo json_encode($rspta);
        break;

    case 'listar':
        // Llamamos al método listar de la clase Usuario
        $rspta = $usuario->listar();
        // Preparamos un array para obtener los datos
        $data = array();
        
        while ($reg = $rspta->fetch_object()) {
            $data[] = array(
                "0" => ($reg->estado) ? '<button class="btn btn-warning btn-xs" onclick="mostrar(' . $reg->id . ')"><i class="fa fa-pencil"></i></button>'.''.'<button class="btn btn-danger btn-xs" onclick="desactivar(' . $reg->id . ')"><i class="fa fa-close"></i></button>':'<button class="btn btn-warning btn-xs" onclick="mostrar(' . $reg->id . ')"><i class="fa fa-pencil"></i></button>'.''.'<button class="btn btn-primary btn-xs" onclick="activar(' . $reg->id . ')"><i class="fa fa-check"></i></button>',
                "1" => $reg->nombre,
                "2" => $reg->apellidos,
                "3" => $reg->login,
              
                "4" => ($reg->estado) ? '<span class="label bg-green">Activado</span>' : '<span class="label bg-red">Desactivado</span>'
            );
        }

        // Preparamos la respuesta para DataTables
        $results = array(
            "sEcho" => 1, // Información para DataTables
            "iTotalRecords" => count($data), // Enviamos el total de registros
            "iTotalDisplayRecords" => count($data), // Enviamos el total de registros a visualizar
            "aaData" => $data
        );
        echo json_encode($results);
        break;

        case 'verificar':
            // Validamos si el usuario tiene acceso al sistema
            $logina = $_POST['logina'];
            $clavea = $_POST['clavea'];
            $clavehash = hash("SHA256", $clavea);
        
            // Llamamos al método verificar de la clase Usuario
            $rspta = $usuario->verificar($logina, $clavehash);
            $fetch = $rspta->fetch_object();
        
            if ($fetch) { // Si se encuentra el usuario
                // Establecemos las variables de sesión
                $_SESSION['FK_empleado'] = $fetch->FK_empleado;
                $_SESSION['nombre'] = $fetch->login;
                $_SESSION['login'] = $fetch->login;
                $_SESSION['codigo'] = $fetch->codigo;
                $_SESSION['rol'] = $fetch->rol;
        
                echo json_encode(["rol" => $fetch->rol]);
            } else { // Si el usuario no existe o la contraseña es incorrecta
                echo json_encode(["error" => "Usuario y/o contraseña incorrectos"]);
            }
            break;
        

    case 'salir':
        // Limpiamos las variables de sesión
        session_unset();
        session_destroy();
        header("Location: ../index.php");
        break;
        case 'obtener_pregunta':
            $email = $_POST['email'];
        
            // Consultar la pregunta de seguridad del usuario
            $sql = "SELECT ID_pregunta FROM usuarios WHERE login='$email'";
            $result = ejecutarConsultaSimpleFila($sql);
        
            if ($result) {
                $preguntas = [
                    1 => "¿Cuál es el nombre de tu primera mascota?",
                    2 => "¿En qué ciudad naciste?",
                    3 => "¿Cuál es el nombre de tu madre?",
                    4 => "¿Cuál era el nombre de tu mejor amigo en la infancia?",
                    5 => "¿Cuál es tu color favorito?"
                ];
        
                $pregunta = $preguntas[$result['ID_pregunta']] ?? null;
        
                if ($pregunta) {
                    echo json_encode(["success" => true, "pregunta" => $pregunta]);
                } else {
                    echo json_encode(["success" => false, "message" => "No se encontró la pregunta."]);
                }
            } else {
                echo json_encode(["success" => false, "message" => "Correo no registrado."]);
            }
            break;
        
        case 'validar_respuesta':
            $email = $_POST['email'];
            $respuestaIngresada = strtolower(trim($_POST['respuestaSeguridad']));
        
            // Obtener la respuesta almacenada
            $sql = "SELECT respuesta FROM usuarios WHERE login='$email'";
            $result = ejecutarConsultaSimpleFila($sql);
        
            if ($result) {
                $respuestaCorrecta = strtolower(trim($result['respuesta']));
                
                if ($respuestaIngresada === $respuestaCorrecta) {
                    echo json_encode(["success" => true]);
                } else {
                    echo json_encode(["success" => false, "message" => "La respuesta es incorrecta."]);
                }
            } else {
                echo json_encode(["success" => false, "message" => "Usuario no encontrado."]);
            }
            break;
            case 'reestablecer_contrasena':
                $email = isset($_POST["email"]) ? limpiarCadena($_POST["email"]) : "";
                $nuevaContrasena = isset($_POST["nuevaContrasena"]) ? limpiarCadena($_POST["nuevaContrasena"]) : "";
            
                if (!empty($email) && !empty($nuevaContrasena)) {
                    $clavehash = hash("SHA256", $nuevaContrasena); // Hash de la nueva contraseña
                    $sql = "UPDATE usuarios SET password = '$clavehash' WHERE login = '$email'";
                    $rspta = ejecutarConsulta($sql);
            
                    echo json_encode([
                        "success" => $rspta ? true : false,
                        "message" => $rspta ? "Contraseña actualizada correctamente" : "No se pudo actualizar la contraseña"
                    ]);
                } else {
                    echo json_encode([
                        "success" => false,
                        "message" => "Datos incompletos"
                    ]);
                }
                break;
            
}
?>
