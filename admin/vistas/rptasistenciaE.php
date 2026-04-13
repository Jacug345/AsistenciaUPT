<?php

ob_start();
session_start();
if(!isset($_SESSION['login'])){
  header("location: login.html");
}
else{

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
            <h1 class="box-title"><b>Módulo de Reportes de Asistencia de empleado</b></h1>
          </div>
        </div>
      </div>

      <!-- Sección: Reporte General por Fechas -->
      <div class="col-md-12 PERSONAL">
        <div class="box box-primary">
        <div class="box-header with-border text-center">
            <h3 class="box-title"><b>Reporte de asistencia personal</b></h3>
          </div>
          <div class="panel-body">
            <div class="form-group col-lg-4 col-md-4 col-sm-6 col-xs-12">
              <label>Fecha Inicio</label>
              <input type="date" class="form-control" name="fecha_inicio" id="fecha_inicio_personal" value="<?php echo date('Y-m-d'); ?>">
            </div>
            <div class="form-group col-lg-4 col-md-4 col-sm-6 col-xs-12">
              <label>Fecha Fin</label>
              <input type="date" class="form-control" name="fecha_fin" id="fecha_fin_personal" value="<?php echo date('Y-m-d'); ?>">
            </div>
            <div class="form-group col-lg-4 col-md-4 col-sm-12">
    <label>Tipo de falta</label>
    <select name="tipo_reporte_personal" id="tipo_reporte_personal" class="form-control">
        <option value="">Todos</option>
        <option value="2">Entrada tardía H.M y H.T</option>
        <option value="3">Salida temprana H.M y H.T</option>
        <option value="4">Retiro</option>
        <option value="5">Inasistencia</option>
    </select>
</div>

<div class="col-lg-12 report-buttons text-center">
    <button class="btn btn-danger" id="btnGenerarReportepersonal" data-tipo="especifico" data-seccion="personal">
        <i class="fa fa-file-pdf-o"></i> Específico
    </button>
    <button class="btn btn-danger" id="btnDiariopersonal" data-tipo="diario" data-seccion="personal">
        <i class="fa fa-file-pdf-o" aria-hidden="true"></i> Diario
    </button>
    <button class="btn btn-danger" id="btnSemanalpersonal" data-tipo="semanal" data-seccion="personal">
        <i class="fa fa-file-pdf-o" aria-hidden="true"></i> Semanal
    </button>
    <button class="btn btn-danger" id="btnMensualpersonal" data-tipo="mensual" data-seccion="personal">
        <i class="fa fa-file-pdf-o" aria-hidden="true"></i> Mensual
    </button>
    <button class="btn btn-danger" id="btnAnualpersonal" data-tipo="anual" data-seccion="personal">
        <i class="fa fa-file-pdf-o" aria-hidden="true"></i> Anual
    </button>
</div>


          </div>
        </div>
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
