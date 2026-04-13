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
<head>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">




    <script  type="text/javascript"src="../public/js/instascan.min.js"></script>

    <!-- Bootstrap 3.3.5 -->
    <link rel="stylesheet" href="../admin/public/css/bootstrap.min.css">

    <!-- Font Awesome -->
    <link rel="stylesheet" href="../admin/public/css/font-awesome.css">

    <!-- Theme style -->
    <link rel="stylesheet" href="../admin/public/css/AdminLTE.min.css">

    <link rel="stylesheet" href="../admin/public/css/blue.css">
    <link rel="shortcut icon" href="../admin/public/img/favicon.ico">
    <link rel="stylesheet" href="../admin/public/css/_all-skins.min.css">

    <style>
       #preview {
           width: 50%;
           margin: auto;
        }

        .main-footer {
            position: fixed;
            bottom: 0;
            width: 100%;
        }
    </style>

 
</head>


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
            <h1 class="box-title"><p><b>Escaneo de QR empleado </b> </p></h1>
           
            <div class="box-tools pull-right">

          <!--box-header-->
        
              
            </div>
          </div>
          <div style="padding-left: 10px;">
          <button type="button" id="btnIngreso" onclick="iniciaCamara()" class="btn btn-success">Iniciar cámara</button>
            <button type="button" id="btnSalida" onclick="apagaCamara()" class="btn btn-warning">Apagar cámara</button>
            <button class="btn btn-danger" id="btnRetiro" onclick="abrir_modal()"><i class="fa fa-plus-circle"></i> Retiro de empleado</button></h1>
          </div>
   
          <!--box-header-->
<!-- Modal para Retiro de Empleado -->
<!-- Modal HTML -->
<div class="modal fade" id="retiroModal" tabindex="-1" role="dialog" aria-labelledby="retiroModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="retiroModalLabel">Registrar Retiro</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <form id="retiroForm">
                    <!-- Campo para el ID del empleado (oculto) -->
                    <input type="hidden" class="form-control" id="ID_empleado" name="ID_empleado">

                    <!-- Campo de búsqueda de empleado -->
                    <div class="form-group d-flex align-items-center">
                        <label for="cedula" class="mr-2">Cédula del empleado</label>
                        <input type="text" class="form-control mr-2" id="cedula" name="cedula" readonly>
                        <button type="button" class="btn btn-secondary" onclick="buscarempleado()" style="display: none;">
                            <i class="fa fa-search"></i> Búsqueda
                        </button>
                    </div>

                    <!-- Información del empleado -->
                    <div class="employee-info mt-3">
                
                        <b>
                            <p id="nombreEmpleado">Nombre del empleado y apellidos del empleado</p>
                            <p id="telefonoEmpleado">Teléfono: </p>
                            <p id="departamentoEmpleado">Departamento adjunto: </p>
                    
                        </b>
                    </div>

                    <!-- Campo para el motivo del retiro -->
                    <div class="form-group mt-3">
    <label for="motivante">Motivo del Retiro</label>
    <textarea class="form-control" id="motivante" name="motivante" rows="3" required minlength="50"></textarea>
    <small id="motivoAyuda" class="form-text text-muted">El motivo debe tener al menos 50 caracteres.</small>
</div>


                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancelar</button>
                <button type="button" class="btn btn-primary" id="guardarRetiro" onclick="gestionmodal()">Guardar</button>
            </div>
        </div>
    </div>
</div>


          <!--centro-->

          <!--tabla para listar datos-->
          <div class="panel-body table-responsive" id="listadoregistros">



          <div id="camara" class="col-lg-12 col-md-12 col-xs-12">
                <div id="cuadro">
                    <video class="border border-primary"  autoplay="autoplay" class="active" style="transform: scaleX(-1);" id="preview"></video>

          
                </div>
            </div>

          </div>
          <!--fin tabla para listar datos-->

          <!--formulatio para datos-->
          <div class="panel-body" id="formularioregistro">

         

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
<script src="../admin/public/js/jquery-3.1.1.min.js"></script>
    <!-- Bootstrap 3.3.5 -->
    <script src="../admin/public/js/bootstrap.min.js"></script>
    <script type="text/javascript" src="scripts/QRasistencia.js?<?php echo time(); ?>"></script>

<?php
require 'footer.php';
?>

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
 }
 ob_end_flush();
?>
