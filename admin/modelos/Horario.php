<?php
// Incluir la conexión a la base de datos
require "../config/conexion.php";

class Horario {
    // Constructor de la clase Empleado
    public function __construct() {}

    // Método para insertar un nuevo registro de empleado
    public function insertar($hora_entrada,$hora_salida) {
        $sql = "INSERT INTO horarios (hora_entrada,hora_salida) 
                VALUES ('$hora_entrada','$hora_salida')";
        return ejecutarConsulta($sql);
    }

    // Método para editar un registro de empleado existente
    public function editar($h_id,$hora_entrada,$hora_salida) {
        $sql = "UPDATE horarios SET hora_entrada='$hora_entrada',hora_salida='$hora_salida' WHERE ID_horario='$h_id'";
        return ejecutarConsulta($sql);
    }

    // Método para mostrar los detalles de un empleado específico
    public function mostrar($h_id) {
        $sql = "SELECT * FROM horarios WHERE ID_horario ='$h_id'";
        return ejecutarConsultaSimpleFila($sql);
    }

    // Método para listar todos los registros de empleados
    public function listar() {
        $sql = "SELECT * FROM horarios";
        return ejecutarConsulta($sql);
    }

    // Método para listar y mostrar en un select los registros de empleados
    public function select() {
        $sql = "SELECT * FROM horarios";
        return ejecutarConsulta($sql);
    }
}
?>
