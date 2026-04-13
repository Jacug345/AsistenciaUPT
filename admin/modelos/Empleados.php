<?php
// Incluir la conexión a la base de datos
require "../config/conexion.php";

class Empleado {
    // Constructor de la clase Empleado
    public function __construct() {}

    public function insertar($nombre, $apellidos, $documento_numero, $telefono,  $correo ,$direccion,$codigo, $ID_departamento) {
        $sql = "INSERT INTO empleados (nombre, apellidos, documento_numero, telefono,correo,direccion  ,codigo, ID_departamento,estado) 
                VALUES ('$nombre', '$apellidos', '$documento_numero', '$telefono','$correo', '$direccion', '$codigo', '$ID_departamento','1')";
        return ejecutarConsulta($sql);
    }

    // Función para verificar si un correo ya existe en la base de datos
public function verificarCorreo($correo, $empleado_id = null) {
    $sql = "SELECT * FROM empleados WHERE correo = '$correo'";

    // Si estamos editando, excluir el empleado actual de la verificación
    if ($empleado_id) {
        $sql .= " AND id != '$empleado_id'";
    }

    $result = ejecutarConsulta($sql);
    return $result->num_rows > 0; // Retorna true si el correo ya existe
}

    public function editar($empleado_id, $nombre, $apellidos, $documento_numero, $telefono,$correo ,$direccion, $codigo, $ID_departamento) {
        $sql = "UPDATE empleados SET nombre='$nombre', apellidos='$apellidos', documento_numero='$documento_numero', 
                telefono='$telefono', codigo='$codigo',direccion='$direccion',correo='$correo' ,ID_departamento='$ID_departamento' WHERE id='$empleado_id'";
        return ejecutarConsulta($sql);
    }
    public function buscarPorCedula($cedula) {
        $sql = "SELECT e.*, d.ID_departamento ,d.nombre_departamento FROM empleados e inner join departamento d ON e.ID_departamento=d.ID_departamento WHERE documento_numero = '$cedula'";
        return ejecutarConsultaSimpleFila($sql);
    }
    public function buscarEmpleadoPorId($id) {
        $sql = "SELECT e.*, d.ID_departamento ,d.nombre_departamento FROM empleados e inner join departamento d ON e.ID_departamento=d.ID_departamento 
                WHERE e.id = '$id'";
        return ejecutarConsultaSimpleFila($sql);
    }
    
// Función para verificar si un empleado ya existe por su número de documento
public function verificarDocumento($documento_numero) {
    $sql = "SELECT * FROM empleados WHERE documento_numero = '$documento_numero'";
    $result = ejecutarConsulta($sql);
    return $result->num_rows > 0; // Retorna true si ya existe el empleado
}

    // Método para mostrar los detalles de un empleado específico
    public function mostrar($empleado_id) {
        $sql = "SELECT * FROM empleados WHERE id='$empleado_id'";
        return ejecutarConsultaSimpleFila($sql);
    }

    // Método para listar todos los registros de empleados
    public function listar() {
        $sql = "SELECT e.*, d.ID_departamento ,d.nombre_departamento FROM empleados e inner join departamento d ON e.ID_departamento=d.ID_departamento ";
        return ejecutarConsulta($sql);
    }
    
    // Método para listar y mostrar en un select los registros de empleados
    public function select() {
        $sql = "SELECT * FROM empleados";
        return ejecutarConsulta($sql);
    }
    public function mostrarPorCodigo($codigo) {
        $sql = " SELECT e.*, d.ID_departamento ,d.nombre_departamento FROM empleados e inner join departamento d ON e.ID_departamento=d.ID_departamento 
                WHERE codigo = '$codigo'";
        return ejecutarConsultaSimpleFila($sql);
    }
    
}
?>