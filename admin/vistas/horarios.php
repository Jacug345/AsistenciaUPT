<?php
ob_start();
session_start();

if (!isset($_SESSION['login'])) {
    header("Location: login.html"); // If not logged in, redirect to login
} else {
    // Check user role
    if ($_SESSION['rol'] == 2) {
        header("Location: escritorio.php"); // Redirect non-admin users to 'escritorio.php'
        exit; // Important to exit after redirection
    }

    require 'header.php';
?>
<!--CONTENIDO -->
<div class="content-wrapper">

  <!-- Main content -->
  <section class="content">

    <!-- Default box -->
    <div class="row">

      <!-- /.col-md12 -->
      <div class="col-md-12">

        <!-- Inicia un box que contiene la tabla y el formulario -->
        <div class="box">

          <!--box-header-->
          <div class="box-header with-border">
            <h1 class="box-title">Creación de horarios</h1>
            <div class="box-tools pull-right">
            
              </button>
            </div>
          </div>
          <!--box-header-->

          <!-- Contenedor que contiene tanto la tabla como el formulario -->
          <div class="box-body">

            <!-- Sección de la tabla -->
            <div class="col-md-8">
              <div class="panel-body table-responsive" id="listadoregistros">
                <table id="tblistado" class="table table-striped table-bordered table-condensed table-hover">
                  <thead>
                    <th>Opciones</th>
                    <th>Hora entrada</th>
                    <th>Hora salida</th>

                  </thead>
                  <tbody>
                  </tbody>
                  <tfoot>
                    <th>Opciones</th>
                    <th>Hora entrada</th>
                    <th>Hora salida</th>
                  </tfoot>
                  <tbody class="bg-light"></tbody>
                </table>
              </div>
            </div>

            <!-- Sección del formulario -->
            <div class="col-md-4">
              <div class="panel-body" id="formularioregistros">
                <form action="" name="formulario" id="formulario" method="POST">
                  <div class="form-group">
                    <label for="">Nombre entrada(*):</label>
                    <input class="form-control" type="hidden" name="h_id" id="h_id">
                    <input type="time" class="form-control" name="hora_entrada" id="hora_entrada" required>
          
                  </div>
                  <label for="">Hora salida(*):</label>
              
               
                    <input type="time" class="form-control" name="hora_salida" id="hora_salida" required>
                  </div>
                  <div class="form-group col-lg-12 col-md-12 col-sm-12 col-xs-12">
                    <button class="btn btn-primary" type="submit" id="btnGuardar">
                      <i class="fa fa-save"></i> Guardar
                    </button>
                    <button class="btn btn-danger" onclick="cancelarform()"  type="button">
                      <i class="fa fa-arrow-circle-left"></i> Cancelar
                    </button>
                  </div>
                </form>
              </div>
            </div>
            <!-- Fin de la sección del formulario -->

          </div>
          <!-- Fin del cuerpo del box -->

        </div>
        <!-- Fin del box que contiene tabla y formulario -->

      </div>
      <!-- /.col-md12 -->

    </div>
    <!-- fin Default-box -->

  </section>
  <!-- /.content -->

</div>
<!--FIN CONTENIDO -->

<?php
require 'footer.php';
?>

<script src="scripts/horario.js"></script>

<?php
}
ob_end_flush();
?>
