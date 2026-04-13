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
<!-- CONTENIDO -->
<div class="content-wrapper">

  <!-- Main content -->
  <section class="content">
    <div class="row">
      <div class="col-md-12">
        <div class="box">
        <div class="box-header with-border text-center">
            <h1 class="box-title"><b>Reposo de empleados</b></h1>
          </div>

          <!-- CUERPO DEL BOX -->
          <div class="box-body">
            <!-- Sección principal dividida en dos columnas -->
            <div class="row">
              <!-- Columna de "Datos del reposo" -->
              <div class="col-md-6">
                <div class="panel panel-default">
                  <div class="panel-heading" style="background-color: #4bc7c3; color: white;">
                    <h3 class="panel-title">Datos del reposo</h3>
                  </div>
                  <div class="panel-body">
                    <form action="" name="formulario" id="formulario" method="POST">
                      <div class="form-group">
                        <label for="">Empleado(*):</label>
                        <select name="login" id="login" class="form-control selectpicker" data-live-search="true" required>
    <option value="" selected disabled>Seleccione un empleado</option>
</select>

                      </div>

                      <div class="form-group">
    <label for="">Días de reposo(*):</label>
    <input type="number" class="form-control" name="dias" id="dias" min="1" required>
</div>


<div class="form-group">
                        <label for="">Tipo de reposo(*):</label>
                        <select class="form-control" name="tipo_reposo" id="tipo_reposo" required>
                          <option value="1">Familiar</option>
                          <option value="2">Médico</option>
                          <option value="3">Otro</option>
                        </select>
                      </div>

                      <div class="form-group">
    <label for="">Motivo del reposo(*):</label>
    <textarea class="form-control" id="motivanteR" name="motivanteR" rows="3" required minlength="50"></textarea>
    <small id="motivoAyuda" class="text-muted">El motivo debe tener al menos 50 caracteres.</small>
</div>

<div class="form-group " id="codigoReposoContainer">
    <label for="">codigo del reposo(*):</label>
    <input type="number" class="form-control" name="codigoreposo" id="codigoreposo" min="1" >
</div>

                      <div class="form-group" id="imagenReposoContainer" style="display: none;">

                      <label for="">Imagen del reposo:</label>
    <input class="form-control filestyle" data-buttonText="Seleccionar foto" type="file" name="imagen" id="imagen" accept="image/png, image/jpeg, image/jpg, image/webp">
    <img src="" alt="" width="150px" height="120" id="imagenmuestra">
</div>


                      <div class="form-group text-center">
                        <button class="btn btn-primary" type="submit" id="btnGuardar">
                          <i class="fa fa-save"></i> Guardar
                        </button>
                        
                        <button class="btn btn-danger" onclick="cancelarform()" type="button">
                          <i class="fa fa-arrow-circle-left"></i> Cancelar
                        </button>
                      </div>
                    </form>
                  </div>
                </div>
              </div>

              <!-- Columna de "Datos del empleado" -->
              <div class="col-md-6">
                <div class="panel panel-default">
                  <div class="panel-heading" style="background-color: #343a40; color: white;">
                    <h3 class="panel-title">Datos del empleado</h3>
                  </div>
                  <!-- Contenido del panel de "Datos del empleado" -->
<div class="panel-body">
    <p><strong>Nombre:</strong> <span id="nombreEmpleado">N/A</span></p>
    <p><strong>Teléfono:</strong> <span id="telefonoEmpleado">N/A</span></p>
    <p><strong>Departamento:</strong> <span id="departamentoEmpleado">N/A</span></p>
</div>

                </div>
              </div>
              <div class="col-md-6">
    <div class="panel panel-default">
        <div class="panel-heading" style="background-color: #343a40; color: white; display: flex; justify-content: space-between; align-items: center;">
            <h3 class="panel-title" style="margin: 0; flex: 1; text-align: center;">Gestión de Reposos</h3>
            <div style="flex: 1; text-align: right;">
                <button id="btnActivos" class="btn bg-green btn-sm" style="margin-right: 10px;">Reposos Activos</button>
                <button id="btnTerminados" class="btn bg-red btn-sm">Reposos Terminados</button>
            </div>
        </div>
    </div>
</div>


                  <!-- Contenido del panel de "Datos del empleado" -->

<div class="panel-body table-responsive" id="listadoregistros">
                <table id="tblistado" class="table table-striped table-bordered table-condensed table-hover">
                  <thead>
                    <th>Nombre</th>
                    <th>cedula</th>
                    <th>Fecha inicio</th>
                    <th>Fecha fin</th>     
                    <th>Opciones</th>
                    <th>Estado</th>
                  </thead>
                  <tbody>
                  </tbody>
                  <tfoot>
                  <th>Nombre</th>
                    <th>cedula</th>
                    <th>Fecha inicio</th>
                    <th>Fecha fin</th>     
                    <th>Opciones</th>
                    <th>Estado</th>
                  </tfoot>
                  <tbody class="bg-light"></tbody>
                </table>
              </div>
              
                </div>
              </div>
            </div>
          </div>
          <!-- Fin del cuerpo del box -->

        </div>
      </div>
    </div>
  </section>

</div>
<!-- FIN CONTENIDO -->


<?php
require 'footer.php';
?>
<!-- Moment.js -->

<script src="scripts/reposo.js"></script>



<?php
}
ob_end_flush();
?>
