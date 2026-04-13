<?php
require_once '../admin/config/global.php';
date_default_timezone_set(ZONA_HORARIA);
require_once '../modelos/Asistencia.php';

$asistencia = new Asistencia();

$fecha = date('Y-m-d');
$hora = date('H:i:s');

switch ($_GET['op']) {
    case 'registrar':
        $codigo_persona = $_REQUEST['codigo'];

        // Verificar si es un día no laborable
        $dias_no_laborales = $asistencia->obtenerDiasNoLaborales();
        $es_no_laborable = false;
        foreach ($dias_no_laborales as $dia_no_laboral) {
            if ($fecha === $dia_no_laboral['fecha']) {
                $es_no_laborable = true;
                break;
            }
        }

        if ($es_no_laborable) {
            $persona = $asistencia->verificarcodigo_persona($codigo_persona);
            if ($persona) {
                $empleado_id = $persona['id'];
                $asistencia_actual = $asistencia->buscar_asistencia($codigo_persona, $fecha);

                if ($asistencia_actual && $asistencia_actual['estado'] == 6) {
                    // Registrar salida fuera de horario
                    $tipo = 'Salida.N.L';
                    $estado = 7;
                    $rspta = $asistencia->registrar_asistencia($empleado_id, $hora, $fecha, $tipo, $estado);
                    echo $rspta ? "Salida en horario no laboral" : "No se pudo registrar la salida fuera de horario";
                } elseif ($asistencia_actual && $asistencia_actual['estado'] == 7) {
                    echo "Ya se cumplió esta jornada.";
                } else {
                    // Registrar entrada fuera de horario
                    $tipo = 'Entrada.N.L';
                    $estado = 6;
                    $rspta = $asistencia->registrar_asistencia($empleado_id, $hora, $fecha, $tipo, $estado);
                    echo $rspta ? "Entrada en horario no laboral" : "No se pudo registrar entrada fuera de horario";
                }
            } else {
                echo 'No hay empleado registrado con este código';
            }
            break;
        }

        $persona = $asistencia->verificarcodigo_persona($codigo_persona);

        if ($persona) {
            $empleado_id = $persona['id'];
            $cedula = $persona['documento_numero'];
            $departamento_id = $persona['ID_departamento'];
            $estado_empleado = $persona['estado'];
            $horarios_departamento = $asistencia->obtener_horario_departamento($departamento_id);

            // **Nueva validación: Si el empleado está en reposo (estado 0), detener el proceso**
            if ($estado_empleado == 0) {
                echo "Error: Este empleado está en reposo y no puede registrar asistencia hasta que finalice el reposo.";
                break;
            }
            // Horarios del departamento
            $hora_entrada_departamento = $horarios_departamento['hora_entrada'];
            $hora_salida_departamento = $horarios_departamento['hora_salida'];
            $hora_entradaT_departamento = $horarios_departamento['hora_entradaT'];
            $hora_salidaT_departamento = $horarios_departamento['hora_salidaT'];

            $tipo = '';
            $estado = -1;

            // Verificar última asistencia
            $asistencia_actual = $asistencia->buscar_asistencia($codigo_persona, $fecha);

            if ($asistencia_actual && ($asistencia_actual['estado'] == 0 || $asistencia_actual['estado'] == 2 || $asistencia_actual['estado'] == 8)) {
                // Registro de salida
                $tipo_asistencia = $asistencia_actual['tipo'];
                $hora_entrada = $asistencia_actual['hora'];
                $diferencia_minutos = (strtotime($hora) - strtotime($hora_entrada)) / 60;

                if ($diferencia_minutos < 30) {
                    echo "confirm_retiro|¿Desea registrar este retiro prematuro?|$empleado_id|$cedula";
                    break;
                }

                if ($tipo_asistencia === 'Entrada' || $tipo_asistencia === 'E.tardia') {
                    $tipo = strtotime($hora) < strtotime($hora_salida_departamento)
                        ? 'Salida.Temprana.M'
                        : 'Salida';
                    $estado = $estado_empleado == 0 ? 9 : 3;
                } elseif ($tipo_asistencia === 'Entrada.H.T' || $tipo_asistencia === 'E.tardia.T') {
                    $tipo = strtotime($hora) < strtotime($hora_salidaT_departamento)
                        ? 'Salida.Temprana.T'
                        : 'Salida.H.T';
                    $estado = $estado_empleado == 0 ? 9 : 3;
                } else {
                    echo "Error: Condición de salida no válida";
                    break;
                }
            } else {
                // Determinar el turno actual (mañana o tarde)
                $turno = '';
                if (strtotime($hora) >= strtotime($hora_entrada_departamento) - 3600 && strtotime($hora) <= strtotime($hora_salida_departamento)) {
                    $turno = 'mañana';
                } elseif (strtotime($hora) >= strtotime($hora_entradaT_departamento) - 3600 && strtotime($hora) <= strtotime($hora_salidaT_departamento)) {
                    $turno = 'tarde';
                }

                if ($turno === 'mañana') {
                    $tipo_turno = ['Entrada', 'E.tardia'];
                } elseif ($turno === 'tarde') {
                    $tipo_turno = ['Entrada.H.T', 'E.tardia.T'];

                  
                }

                if (!empty($turno)) {
                    $registro_previo = $asistencia->verificar_entrada_turno($empleado_id, $fecha, $tipo_turno);
                    if ($registro_previo) {
                        echo "Error: Ya tiene registrada una entrada para este turno.";
                        break;
                    }
                }

                if ($turno === 'mañana') {
                    if (strtotime($hora) >= strtotime($hora_entrada_departamento) - 3600 && strtotime($hora) <= strtotime($hora_entrada_departamento) + 600) {
                        $tipo = 'Entrada';
                        $estado = $estado_empleado == 0 ? 8 : 0;
                    } elseif (strtotime($hora) > strtotime($hora_entrada_departamento) + 600 && strtotime($hora) < strtotime($hora_salida_departamento)) {
                        $tipo = 'E.tardia';
                        $estado = $estado_empleado == 0 ? 8 : 2;
                    }
                } elseif ($turno === 'tarde') {
                    if (strtotime($hora) >= strtotime($hora_entradaT_departamento) - 3600 && strtotime($hora) <= strtotime($hora_entradaT_departamento) + 600) {
                        $tipo = 'Entrada.H.T';
                        $estado = $estado_empleado == 0 ? 8 : 0;
                    } elseif (strtotime($hora) > strtotime($hora_entradaT_departamento) + 600 && strtotime($hora) < strtotime($hora_salidaT_departamento)) {
                        $tipo = 'E.tardia.T';
                        $estado = $estado_empleado == 0 ? 8 : 2;
                    }
                } else {
                    echo "Error: Condición de entrada no válida";
                    break;
                }
            }

            if ($tipo && $estado >= 0) {
                $rspta = $asistencia->registrar_asistencia($empleado_id, $hora, $fecha, $tipo, $estado);
                echo $rspta ? "$tipo registrada correctamente" : "No se pudo registrar $tipo";
            } else {
                echo "Error: No se pudo determinar el tipo de asistencia";
            }
        } else {
            echo 'No hay empleado registrado con este código';
        }
        break;

    case 'registrarM':
        $empleado_id = $_POST['ID_empleado'];
        $motivante = $_POST['motivante'];

        if (!empty($empleado_id) && !empty($motivante)) {
            // Verificar si hay una entrada registrada para este empleado en la jornada actual
            $fecha = date('Y-m-d'); // Fecha actual
            $turno = "Entrada"; // Asumimos que el retiro corresponde a una entrada previa

            // Validar existencia de entrada
            $entradaExistente = $asistencia->verificar_entrada_turno($empleado_id, $fecha, ['Entrada', 'E.tardia','Entrada.H.T','E.tardia.T']);

            if (!$entradaExistente) {
                echo "Error: No se puede registrar un retiro sin una entrada registrada en la jornada.";
                break;
            }

            // Verificar si ya hay un retiro en esta jornada
            $retiroExistente = $asistencia->verificar_entrada_turno($empleado_id, $fecha, ['Retiro']);
            if ($retiroExistente) {
                echo "Error: Ya existe un retiro registrado en esta jornada laboral.";
                break;
            }

            // Si pasa las validaciones, registrar el retiro
            $hora = date('H:i:s');
            $tipo = "Retiro";
            $rspta = $asistencia->registrar_retiro($empleado_id, $hora, $fecha, $tipo, $motivante);

            echo $rspta ? "Retiro registrado correctamente" : "No se pudo registrar el retiro";
        } else {
            echo "Error: falta información para registrar el retiro";
        }
        break;

    case 'Motivante':
        $id = $_POST['ID'];
        $nuevo_motivante = $_POST['motivante'];

        if (!empty($id) && !empty($nuevo_motivante)) {
            $rspta = $asistencia->editar_motivo($id, $nuevo_motivante);
            echo $rspta ? "Motivo actualizado correctamente" : "No se pudo actualizar el motivo";
        } else {
            echo "Error: falta información para actualizar el motivo";
        }
        break;
}
?>
