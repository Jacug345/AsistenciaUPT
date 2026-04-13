<?php
// Incluimos la conexión a la base de datos
require "../config/Conexion.php";

class Usuario {
    // Implementamos nuestro constructor
    public function __construct() {}

    // Método insertar registro
    public function insertar($fk_empleado, $login, $clavehash,$ID_pregunta,$respuesta) {
        $sql = "INSERT INTO usuarios (FK_empleado, login, password,rol,estado,ID_pregunta,respuesta)
                VALUES ('$fk_empleado', '$login', '$clavehash', '1' ,'1','$ID_pregunta','$respuesta')";
        return ejecutarConsulta($sql);
    }

    // Método editar

    // Método editar
    public function editar($idusuario, $login, $clavehash,$rol,$ID_pregunta,$respuesta) {
        $sql = "UPDATE usuarios SET login='$login',rol='$rol',ID_pregunta='$ID_pregunta',respuesta='$respuesta'";
        if ($clavehash) {
            $sql .= ", password='$clavehash'";
        }
        $sql .= " WHERE id='$idusuario'";
        return ejecutarConsulta($sql);
    }

    // Método desactivar usuario
    public function desactivar($idusuario) {
        $sql = "UPDATE usuarios SET estado='0' WHERE id='$idusuario'";
        return ejecutarConsulta($sql);
    }

    // Método activar usuario
    public function activar($idusuario) {
        $sql = "UPDATE usuarios SET estado='1' WHERE id='$idusuario'";
        return ejecutarConsulta($sql);
    }

    // Método para mostrar registros
    public function mostrar($idusuario) {
        $sql = "SELECT * FROM usuarios WHERE id='$idusuario'";
        return ejecutarConsultaSimpleFila($sql);
    }

    // Listar registros
    public function listar() {
        $sql = "SELECT u.*, e.nombre, e.apellidos
                FROM usuarios u
                INNER JOIN empleados e ON u.FK_empleado = e.id";
        return ejecutarConsulta($sql);
    }
    

    // Contar usuarios
    public function cantidad_usuario() {
        $sql = "SELECT count(*) nombre FROM usuarios";
        return ejecutarConsulta($sql);
    }

    // Función para verificar el acceso al sistema
    public function verificar($login, $clave) { 
        $sql = "SELECT u.*, e.codigo
                FROM usuarios u 
                INNER JOIN empleados e ON u.FK_empleado = e.id
                WHERE u.login = '$login' 
                AND u.password = '$clave' 
                AND u.estado = '1'";
        return ejecutarConsulta($sql);
    }
    
}
?>
