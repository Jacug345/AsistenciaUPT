<?php
// Incluir la conexión a la base de datos
require "../config/conexion.php";

class Departamento {
    // Constructor de la clase Empleado
    public function __construct() {}

    // Método para insertar un nuevo registro de empleado
    public function insertar($nombredp, $hora_entrada, $hora_salida, $hora_entradaT, $hora_salidaT) {
        $sql = "INSERT INTO departamento (nombre_departamento, hora_entrada, hora_salida, hora_entradaT, hora_salidaT) 
                VALUES ('$nombredp', '$hora_entrada', '$hora_salida', '$hora_entradaT', '$hora_salidaT')";
        return ejecutarConsulta($sql);
    }
    

    // Método para editar un registro de empleado existente
    public function editar($dp_id, $nombredp,$hora_entrada,$hora_salida,$hora_entradaT,$hora_salidaT) {
        $sql = "UPDATE departamento SET nombre_departamento='$nombredp',hora_entrada='$hora_entrada',hora_salida='$hora_salida',hora_entradaT='$hora_entradaT',hora_salidaT='$hora_salidaT' WHERE ID_departamento='$dp_id'";
        return ejecutarConsulta($sql);
    }

    // Método para mostrar los detalles de un empleado específico
    public function mostrar($dp_id) {
        $sql = "SELECT * FROM departamento WHERE ID_departamento='$dp_id'";
        return ejecutarConsultaSimpleFila($sql);
    }

    // Método para listar todos los registros de empleados
    public function listar() {
        $sql = "SELECT * FROM departamento";
        return ejecutarConsulta($sql);
    }

    // Método para listar y mostrar en un select los registros de empleados
    public function select() {
        $sql = "SELECT * FROM departamento";
        return ejecutarConsulta($sql);
    }
}
?>
