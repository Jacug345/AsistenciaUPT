<?php
ob_start();
session_start();

if (!isset($_SESSION['login'])) {
    header("Location: login.html"); // If not logged in, redirect to login
} else {
    // Check user role
    if ($_SESSION['rol'] == 1) {
        header("Location: escritorio.php"); // Redirect non-admin users to 'escritorio.php'
        exit; // Important to exit after redirection
    }

    require 'header.php';
require_once '../config/global.php';
date_default_timezone_set(ZONA_HORARIA);
?>
<!--CONTENIDO -->
<div class="content-wrapper">

  <!-- Main content -->
  <section class="content">

    <!-- Default box -->
    <div class="row">

      <!-- Título General -->
      <div class="col-md-12">
        <div class="box">
          <div class="box-header with-border text-center">
            <h1 class="box-title"><b>Módulo de Reportes de Asistencia</b></h1>
          </div>
        </div>
      </div>

      <!-- Sección: Reporte General por Fechas -->
      <div class="col-md-12 GENERAL">
        <div class="box box-primary">
          <div class="box-header with-border text-center">
            <h1 class="box-title"><b>Reporte de asistencia por fecha general</b></h1>
          </div>
          <div class="panel-body">
            <div class="form-group col-lg-4 col-md-4 col-sm-6 col-xs-12">
              <label>Fecha Inicio</label>
              <input type="date" class="form-control" name="fecha_inicio" id="fecha_inicio_general" value="<?php echo date('Y-m-d'); ?>">
            </div>
            <div class="form-group col-lg-4 col-md-4 col-sm-6 col-xs-12">
              <label>Fecha Fin</label>
              <input type="date" class="form-control" name="fecha_fin" id="fecha_fin_general" value="<?php echo date('Y-m-d'); ?>">
            </div>
            <div class="form-group col-lg-4 col-md-4 col-sm-12">
    <label>Tipo de falta</label>
    <select name="tipo_reporte_general" id="tipo_reporte_general" class="form-control">
        <option value="">Todos</option>
        <option value="2">Entrada tardía H.M y H.T</option>
        <option value="3">Salida temprana H.M y H.T</option>
        <option value="4">Retiro</option>
        <option value="5">Inasistencia</option>
    </select>
</div>

<div class="col-lg-12 report-buttons text-center">
    <button class="btn btn-danger" id="btnGenerarReporteGeneral" data-tipo="especifico" data-seccion="general">
        <i class="fa fa-file-pdf-o"></i> Específico
    </button>
    <button class="btn btn-danger" id="btnDiarioGeneral" data-tipo="diario" data-seccion="general">
        <i class="fa fa-file-pdf-o" aria-hidden="true"></i> Diario
    </button>
    <button class="btn btn-danger" id="btnSemanalGeneral" data-tipo="semanal" data-seccion="general">
        <i class="fa fa-file-pdf-o" aria-hidden="true"></i> Semanal
    </button>
    <button class="btn btn-danger" id="btnMensualGeneral" data-tipo="mensual" data-seccion="general">
        <i class="fa fa-file-pdf-o" aria-hidden="true"></i> Mensual
    </button>
    <button class="btn btn-danger" id="btnAnualGeneral" data-tipo="anual" data-seccion="general">
        <i class="fa fa-file-pdf-o" aria-hidden="true"></i> Anual
    </button>
</div>


          </div>
        </div>
      </div>

      <!-- Sección: Reporte por Empleado -->
      <div class="col-md-12 EMPLEADO">
        <div class="box box-success">
        <div class="box-header with-border text-center">
            <h3 class="box-title"><b>Reporte de asistencia de empleado</b></h3>
          </div>
          <div class="panel-body">
            <div class="form-group col-lg-4 col-md-4 col-sm-6 col-xs-12">
              <label>Fecha Inicio</label>
              <input type="date" class="form-control" name="fecha_inicio_empleado" id="fecha_inicio_empleado" value="<?php echo date('Y-m-d'); ?>">
            </div>
            <div class="form-group col-lg-4 col-md-4 col-sm-6 col-xs-12">
              <label>Fecha Fin</label>
              <input type="date" class="form-control" name="fecha_fin_empleado" id="fecha_fin_empleado" value="<?php echo date('Y-m-d'); ?>">
            </div>
            <div class="form-group col-lg-4 col-md-4 col-sm-12">
              <label>Empleado</label>
              <select name="empleado_id" id="empleado_id" class="form-control selectpicker" data-live-search="true" required>
                <!-- Opciones dinámicas -->
              </select>
            </div>
            <div class="form-group col-lg-4 col-md-4 col-sm-12">
              <label>Tipo de falta</label>
              <select name="tipo_reporte" id="tipo_reporte_empleado" class="form-control">
              <option value="">Todos</option>
                <option value="2">Entrada tardia H.M y Entrada tardia H.T</option>
                <option value="3">Salida Temprana H.M  y Salida Temprana H.T</option>
                <option value="4">Retiro</option>
                <option value="10">Inasistencia</option>

              </select>
            </div>

<div class="col-lg-12 report-buttons text-center">
    <button class="btn btn-danger" id="btnGenerarReporteEmpleado" data-tipo="especifico" data-seccion="empleado">
        <i class="fa fa-file-pdf-o"></i> Específico
    </button>
    <button class="btn btn-danger" id="btnDiarioEmpleado" data-tipo="diario" data-seccion="empleado">
        <i class="fa fa-file-pdf-o" aria-hidden="true"></i> Diario
    </button>
    <button class="btn btn-danger" id="btnSemanalEmpleado" data-tipo="semanal" data-seccion="empleado">
        <i class="fa fa-file-pdf-o" aria-hidden="true"></i> Semanal
    </button>
    <button class="btn btn-danger" id="btnMensualEmpleado" data-tipo="mensual" data-seccion="empleado">
        <i class="fa fa-file-pdf-o" aria-hidden="true"></i> Mensual
    </button>
    <button class="btn btn-danger" id="btnAnualEmpleado" data-tipo="anual" data-seccion="empleado">
        <i class="fa fa-file-pdf-o" aria-hidden="true"></i> Anual
    </button>
</div>

          </div>
        </div>
      </div>

      <!-- Sección: Reporte por Gremios -->
      <div class="col-md-12 GREMIO">
        <div class="box box-warning">
        <div class="box-header with-border text-center">
            <h3 class="box-title"><b>Reportes por gremios</b></h3>
          </div>
          <div class="panel-body">
            <div class="form-group col-lg-4 col-md-4 col-sm-6 col-xs-12">
              <label>Fecha Inicio</label>
              <input type="date" class="form-control" name="fecha_inicio_gremio" id="fecha_inicio_gremio" value="<?php echo date('Y-m-d'); ?>">
            </div>
            <div class="form-group col-lg-4 col-md-4 col-sm-6 col-xs-12">
              <label>Fecha Fin</label>
              <input type="date" class="form-control" name="fecha_fin_gremio" id="fecha_fin_gremio" value="<?php echo date('Y-m-d'); ?>">
            </div>
            <div class="form-group col-lg-4 col-md-4 col-sm-12">
              <label>Gremio</label>
              <select name="departamento_id" id="departamento_id" class="form-control selectpicker" data-live-search="true" required>
                <!-- Opciones dinámicas -->
              </select>
            </div>
            <div class="form-group col-lg-4 col-md-4 col-sm-12">
              <label>Tipo de falta</label>
              <select name="tipo_reporte" id="tipo_reporte_gremio" class="form-control">
              <option value="">Todos</option>
                <option value="2">Entrada tardia H.M y Entrada tardia H.T</option>
                <option value="3">Salida Temprana H.M  y Salida Temprana H.T</option>
                <option value="4">Retiro</option>
                <option value="5">Inasistencia</option>
              </select>
              
            </div>

            <div class="col-lg-12 report-buttons text-center">
    <button class="btn btn-danger" id="btnGenerarReporteGremio" data-tipo="especifico" data-seccion="gremio">
        <i class="fa fa-file-pdf-o"></i> Específico
    </button>
    <button class="btn btn-danger" id="btnDiarioGremio" data-tipo="diario" data-seccion="gremio">
        <i class="fa fa-file-pdf-o" aria-hidden="true"></i> Diario
    </button>
    <button class="btn btn-danger" id="btnSemanalGremio" data-tipo="semanal" data-seccion="gremio">
        <i class="fa fa-file-pdf-o" aria-hidden="true"></i> Semanal
    </button>
    <button class="btn btn-danger" id="btnMensualGremio" data-tipo="mensual" data-seccion="gremio">
        <i class="fa fa-file-pdf-o" aria-hidden="true"></i> Mensual
    </button>
    <button class="btn btn-danger" id="btnAnualGremio" data-tipo="anual" data-seccion="gremio">
        <i class="fa fa-file-pdf-o" aria-hidden="true"></i> Anual
    </button>
</div>

          </div>
        </div>
      </div>

    </div>
    <!-- fin Default-box -->

  </section>
  <!-- /.content -->

</div>
<!--FIN CONTENIDO -->

<?php
require 'footer.php';
?>

<script src="scripts/rptasistencia.js"></script>

<?php
 }
 ob_end_flush();
?>
