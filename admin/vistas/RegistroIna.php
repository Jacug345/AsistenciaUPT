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

    // Retrieve employee ID from the query parameter
    $id_empleado = isset($_GET['id']) ? $_GET['id'] : '';
?>

<!--CONTENT-->
<div class="content-wrapper">
    <section class="content">
        <div class="row">
            <div class="col-md-12">
                <div class="box">
                    <div class="box-header with-border">
                        <h1 class="box-title">Retiro empleado</h1>
                    </div>
                    <div class="box-body">
                        <div class="col-md-4">
                            <div class="panel-body" id="formularioregistros">
                                <form action="" name="formulario" id="formulario" method="POST">
                                    <div class="form-group">
                                        <label for="">Motivante de retiro:</label>
                                        <input class="form-control" type="text" name="ID_empleado" id="ID_empleado" value="<?php echo htmlspecialchars($id_empleado); ?>" readonly>
                                        <textarea class="form-control" rows="3" name="motivante" id="motivante" required></textarea>
                                    </div>
                                    <div class="form-group col-lg-12 col-md-12 col-sm-12 col-xs-12">
                                        <button class="btn btn-primary" type="submit" id="btnGuardar">
                                            <i class="fa fa-save"></i> Guardar
                                        </button>
                                        <button class="btn btn-danger" onclick="cancelarform()" type="button">
                                            <i class="fa fa-arrow-circle-left"></i>Limpiar
                                        </button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>

<?php
require 'footer.php';
?>

<script src="scripts/inasistencia.js"></script>
<script>
  document.addEventListener("DOMContentLoaded", function() {
      // Get URL parameter for empleado_id
      const urlParams = new URLSearchParams(window.location.search);
      const empleadoId = urlParams.get('empleado_id');
      
      // Populate the ID_empleado field if empleadoId is found
      if (empleadoId) {
          document.getElementById("ID_empleado").value = empleadoId;
      }
  });
</script>

<?php
}
ob_end_flush();
?>
