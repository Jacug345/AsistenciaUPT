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
      
        <!--fin box-->
        <div class="box">
          <!--box-header-->
          <div class="box-header with-border text-center">
            <h1 class="box-title"> <b>lista de empleados </b></h1>
            <div class="box-tools pull-right">

            </div>
            
          </div>
          <!--box-header-->
          <button class="btn btn-success" style="margin-left: 10px" onclick="mostrarform(true)"id="btnAgregar"><i class="fa fa-plus-circle"></i> Agregar</button>
      <!--tabla para listar datos-->
          <div class="panel-body table-responsive" id="listadoregistros">

            <table id="tblistado" class="table table-striped table-bordered table-condensed table-hover">
              <thead>
                <th>Opciones</th>
                <th>Nombre</th>
                <th>Apellidos</th>
                <th>Documento</th>
                <th>Telefono</th>
                <th>Correo</th>
                <th>Direccion</th>
                <th>Tipo</th>
                <th>Codigo</th>
                <th>Estado</th>
              </thead>
              <tbody>
              </tbody>
              <tfoot>
              <th>Opciones</th>
                <th>Nombre</th>
                <th>Apellidos</th>
                <th>Documento</th>
                <th>Telefono</th>
                <th>Correo</th>
                <th>Direccion</th>
                <th>Tipo</th>
                <th>Codigo</th>
                <th>Estado</th>
              </tfoot>
            </table>

          </div>
          <!--fin tabla para listar datos-->

          <!--formulatio para datos-->
          <div class="panel-body" id="formularioregistros">
    <form action="" name="formulario" id="formulario" method="POST">
        <div class="form-group col-lg-6 col-md-6 col-xs-12">
            <label for="">Nombre(*):</label>
            <input class="form-control" type="hidden" name="empleado_id" id="empleado_id">
            <input class="form-control" type="text" name="nombre" id="nombre" maxlength="100" placeholder="Nombre" required>
        </div>
        <div class="form-group col-lg-6 col-md-6 col-xs-12">
            <label for="">Apellidos (*):</label>
            <input class="form-control" type="text" name="apellidos" id="apellidos" maxlength="100" placeholder="Apellidos" required>
        </div>
        <div class="form-group col-lg-6 col-md-6 col-xs-12">
            <label for="">N*ro Cedula: </label>
            <input class="form-control" type="text" name="documento_numero" id="documento_numero" maxlength="8" placeholder="Documento" minlength="7" required>
        </div>
        <div class="form-group col-lg-6 col-md-6 col-xs-12">
            <label for="">Telefono(*):</label>
            <div class="input-group">
       
                <input class="form-control" type="text" name="telefono" id="telefono" maxlength="11" minlength="11" placeholder="xxxxxxxxxxx" required>
            </div>
        </div>
        <div class="form-group col-lg-6 col-md-6 col-xs-12">
            <label for="">Correo (*):</label>
            <input class="form-control" type="email" name="correo" id="correo" maxlength="100" placeholder="Correo" required>
        </div>
        <div class="form-group col-lg-6 col-md-6 col-xs-12">
            <label for="">Direccion (*):</label>
            <input class="form-control" type="text" name="direccion" id="direccion" maxlength="100" placeholder="Direccion" required>
        </div>
        <div class="form-inline col-lg-6 col-md-6 col-sm-6 col-xs-12">
            <label>Tipo</label>
            <select name="dp_id" id="dp_id" class="form-control selectpicker" data-live-search="true" required>
            </select>
        </div>
        <div class="form-group col-lg-12 col-md-12 col-sm-12 col-xs-12">
        <input class="form-control" type="hidden" name="codigo" id="codigo" maxlength="255"  ?>
            <button class="btn btn-primary" type="submit" id="btnGuardar"><i class="fa fa-save"></i> Guardar</button>
            <button class="btn btn-danger" onclick="cancelarform()" type="button"><i class="fa fa-arrow-circle-left"></i> Cancelar</button>
        </div>
    </form>
</div>
          <!--fin formulatio para datos-->


          <div class="modal fade" id="QRModal" tabindex="-1" role="dialog" aria-labelledby="QRModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="QRModalLabel">QR empleado</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div class="row">
                    <!-- Información del empleado -->
                    <div class="col-md-6">
                    <div class="employee-info mt-3">
                            <p><strong></strong> <span id="nombreEmpleado">Nombre del empleado y apellidos del empleado</span></p>
                            <p><strong></strong> <span id="telefonoEmpleado">Teléfono</span></p>
                            <p><strong></strong> <span id="departamentoEmpleado">Departamento adjunto</span></p>
                        </div>
                    </div>

                    <!-- Código QR -->
                    <div class="col-md-6 text-center">
                    <div class="employee-info mt-3">
                            <img id="codigo_qr_img" src="" alt="Código QR" class="img-fluid" style="width: 200px; height: 200px;">
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-danger" data-dismiss="modal">Cerrar</button>
            </div>
        </div>
    </div>
</div>

<!-- Formulario para mostrar el QR, inicialmente oculto -->
<!-- Modal para mostrar el QR -->
<!-- Formulario para mostrar el QR -->
<div id="formQR" style="display: none;">
    <h4>Código QR</h4>
    <img id="codigo_qr_img" src="" alt="Código QR" style="width: 200px; height: 200px;">
    <br>
    <button class="btn btn-danger" onclick="cancelarQR()">Cerrar</button>
</div>



          <!--fin centro-->
          <div class="col-md-12">
     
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
<style>
    .modal-body .employee-info {
    padding: 10px;
    background-color: #f9f9f9;
    border: 1px solid #ddd;
    border-radius: 5px;
}

.modal-body .employee-info b {
    display: block;
    margin-top: 5px;
    line-height: 1.5;
}

</style>
<?php
require 'footer.php';
?>

<script src="scripts/empleado.js"></script>
<?php
 }
 ob_end_flush();
?>
