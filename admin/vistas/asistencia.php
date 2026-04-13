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
?>
<!--CONTENIDO -->
<div class="content-wrapper">

  <!-- Main content -->
  <section class="content">

    <!-- Default box -->
    <div class="row">

      <!-- /.col-md12 -->
      <div class="col-md-12">

        <!--fin box-->
        <div class="box">

        <div class="box-header with-border text-center">
    <h1 class="box-title"> <b>Lista de asistencias </b></h1>
    <div class="box-tools pull-right">
    <!-- Botón para mostrar/ocultar los botones -->
    <button id="btnToggleButtons" class="btn btn-secondary">
        <i class="fa fa-eye"></i>
    </button>

    <!-- Botones ocultos inicialmente -->
    <button id="btnActualizarReposos" class="btn btn-primary" style="display: none;">Actualizar Reposos</button>
    <button id="registrarSalidaNM" class="btn btn-warning" style="display: none;">Registrar Salida N.M</button>
    <button id="btnRegistrarInasistencias" class="btn btn-success" style="display: none;">Registrar Inasistencias</button>
</div>

</div>

          <!--box-header-->

          <!--centro-->

          <!--tabla para listar datos-->
          <div class="panel-body table-responsive" id="listadoregistros">

            <table id="tblistado" class=" table table-striped table-bordered table-condensed table-hover">
              <thead>
          
                <th>Empleado</th>
                <th>Fecha</th>
                <th>Hora</th>
                <th>Gremio</th>
                <th>Tipo</th>
            
           
              </thead>
              <tbody>
              </tbody>
              <tfoot>
         
          
                <th>Empleado</th>
                <th>Fecha</th>
                <th>Hora</th>
                <th>Gremio</th>
                <th>Tipo</th>

              </tfoot>
            </table>

          </div>
          <div class="modal fade" id="MotivoModal" tabindex="-1" role="dialog" aria-labelledby="MotivoModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="retiroModalLabel"></h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <form id="MotivanteF">
                    <!-- Campo para el ID del empleado -->
                    <div class="form-group">
                  
                        <input type="hidden" class="form-control" id="ID" name="ID" readonly>
                    </div>
                    <!-- Campo para el motivo del retiro -->
                    <div class="form-group">
    <label for="motivante">Motivante:</label>
    <textarea 
        class="form-control" 
        id="motivante" 
        name="motivante" 
        rows="3" 
        required 
        minlength="50"></textarea>
    <small id="motivoAyuda" class="form-text text-muted">Debe contener al menos 50 caracteres.</small>
</div>

                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Cerrar</button>
                <button type="button" class="btn btn-primary" id="guardarRetiro" onclick="gestionmodal()">Guardar</button>
            </div>
        </div>
    </div>
</div>

          <!--formulatio para datos-->
         
          <!--fin formulatio para datos-->

          <!--fin centro-->

        </div>
        <!--fin box-->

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

<script src="scripts/asistencia.js"></script>
<link rel="stylesheet" href="css/asistencia.css">
<?php
 }
 ob_end_flush();
?>
