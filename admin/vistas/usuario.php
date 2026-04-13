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

          <!--box-header-->
          <div class="box-header with-border text-center">
            <h1 class="box-title"><b>Lista de usuarios </h1>
            <div class="box-tools pull-right">

            </div>
            
          </div>
          <!--box-header-->
          </b><button style="margin-left: 10px;" class="btn btn-success" onclick="mostrarform(true)"id="btnagregar"><i class="fa fa-plus-circle"></i> Agregar</button>
          <!--centro-->

          <!--tabla para listar datos-->
          <div class="panel-body table-responsive" id="listadoregistros">

            <table id="tbllistado" class="table table-striped table-bordered table-condensed table-hover">
              <thead>
                <th>Opciones</th>
                <th>Nombre</th>
                <th>Apellidos</th>
                <th>Email</th>
             
                <th>Estado</th>

              </thead>
              <tbody>
              </tbody>
              <tfoot>
                <th>Opciones</th>
                <th>Nombre</th>
                <th>Apellidos</th>
                <th>Email</th>
         
                <th>Estado</th>

              </tfoot>
            </table>

          </div>
          <!--fin tabla para listar datos-->

          <!--formulatio para datos-->
          <div class="panel-body" id="formularioregistros">

            <form action="" name="formulario" id="formulario" method="POST">
            <input class="form-control" type="hidden" name="idusuario" id="idusuario">

            <input type="hidden" name="login" id="loginHidden">

              <div class="form-inline col-lg-6 col-md-6 col-sm-6 col-xs-12" id="loginsel">
              <label for="">Empleado asociado(*): </label>
              <select name="login" id="login" class="form-control selectpicker" data-live-search="true" required>
    </select>
   
  </div>
  <input type="hidden" id="empleadoId" name="FK_empleado">   
              <div class="form-group col-lg-6 col-md-6 col-xs-12">
                <label for="">Clave de ingreso (*): </label>
                <input class="form-control" type="password" name="clave" id="clave" required maxlength="64" placeholder="Clave">
              </div>

              <div class="form-group col-lg-6 col-md-6 col-xs-12">
    <label for="ID_pregunta">Pregunta de seguridad (*):</label>
    <select class="form-control" name="ID_pregunta" id="ID_pregunta" required>
        <option value="" disabled selected>Seleccione una pregunta</option>
        <option value="1">¿Cuál es el nombre de tu primera mascota?</option>
        <option value="2">¿En qué ciudad naciste?</option>
        <option value="3">¿Cuál es el nombre de tu madre?</option>
        <option value="4">¿Cuál es el nombre de la escuela en la que estudiastes?</option>
        <option value="5">¿Cuál es tu color favorito?</option>
    </select>
</div>

<div class="form-group col-lg-6 col-md-6 col-xs-12">
    <label for="respuesta">Respuesta (*):</label>
    <input class="form-control" type="text" name="respuesta" id="respuesta" required maxlength="300" placeholder="Escriba su respuesta">
</div>
<div class="form-group col-lg-6 col-md-6 col-xs-12" id="rolemple">
    <label for="">Rol del empleado: </label>
    <select name="rol" id="rol" class="form-control select2bs4">
        <option value="0">Administrador</option>
        <option value="1">Empleado</option>

    </select>
</div>



      <div class="form-group col-lg-12 col-md-12 col-sm-12 col-xs-12">
                <button class="btn btn-primary" type="submit" id="btnGuardar"><i class="fa fa-save"></i> Guardar</button>
                <button class="btn btn-danger" onclick="cancelarform()" type="button"><i class="fa fa-arrow-circle-left"></i> Cancelar</button>
              </div>
            </form>

          </div>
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
<script src="scripts/usuario.js"></script>



<script>
    var userRole = <?php echo $_SESSION['rol']; ?>;
</script>



<?php

 }
 ob_end_flush();
?>
