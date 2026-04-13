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

        <!-- Inicia un box que contiene la tabla y el formulario -->
        <div class="box">

          <!--box-header-->
          <div class="box-header with-border text-center">
            <h3 class="box-title"><b>Calendario laboral </b></h3>
            <div class="box-tools pull-right">
            
              </button>
            </div>
          </div>
          <!--box-header-->

          <!-- Contenedor que contiene tanto la tabla como el formulario -->
          <div class="box-body">
<!-- Sección de la tabla -->
<div class="col-md-8">
    <div id="calendar"></div> <!-- Contenedor para el calendario -->
</div>

            <!-- Sección de la tabla -->
            <div class="col-md-8">
             <!-- Modal para agregar días no laborables -->
             <div class="modal fade" id="modalNoLaborable" tabindex="-1" role="dialog" aria-labelledby="modalNoLaborableLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <form id="formNoLaborable">
                <div class="modal-header">
                    <h5 class="modal-title" id="modalNoLaborableLabel">Agregar Día No Laborable</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <div class="form-group">
                        <label for="tipo">Tipo</label>
                        <select id="tipo" class="form-control" required>
                            <option value="Asueto">Asueto</option>
                            <option value="Vacación">Vacación</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="fechaInicio">Fecha de Inicio</label>
                        <input type="date" id="fechaInicio" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label for="fechaFin">Fecha de Fin (Opcional)</label>
                        <input type="date" id="fechaFin" class="form-control">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancelar</button>
                    <button type="submit" class="btn btn-primary">Guardar</button>
                </div>
            </form>
        </div>
    </div>
</div>

            </div>

            <!-- Sección del formulario -->
        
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
<!-- Moment.js -->


<script src="scripts/calendario.js"></script>

<?php
}
ob_end_flush();
?>
