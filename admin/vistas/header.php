<!DOCTYPE html>
<html>

<head>
  <meta charset="utf-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <title>Sistema de control de acceso</title>
  <!-- Tell the browser to be responsive to screen width -->
  <meta content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no" name="viewport">
  <!-- Bootstrap 3.3.5 -->
  <link rel="stylesheet" href="../public/css/bootstrap.min.css">

  <!-- Font Awesome -->
  <link rel="stylesheet" href="../public/css/font-awesome.css">
  <!-- Theme style -->
  <link rel="stylesheet" href="../public/css/AdminLTE.min.css">


  <!-- AdminLTE Skins. Choose a skin from the css/skins
         folder instead of downloading all of them to reduce the load. -->
  <link rel="stylesheet" href="../public/css/_all-skins.css">
  <link rel="apple-touch-icon" href="../public/img/apple-touch-icon.png">
  <link rel="shortcut icon" href="../public/img/favicon.png">

  <!-- DATATABLES -->
  <link rel="stylesheet" type="text/css" href="../public/datatables/jquery.dataTables.min.css">
  <link href="../public/datatables/buttons.dataTables.min.css" rel="stylesheet" />
  <link href="../public/datatables/responsive.dataTables.min.css" rel="stylesheet" />

  <link rel="stylesheet" type="text/css" href="../public/css/bootstrap-select.min.css">

</head>

<body class="hold-transition skin-blue sidebar-mini">

  <div class="wrapper">
  <header class="main-header">
    <!-- Logo -->
    <a class="logo">
        <!-- mini logo for sidebar mini 50x50 pixels -->
        <span class="logo-mini"><img src="../public/img/50.png" alt="AdminLTE Logo" class="brand-image img-circle elevation-3" style="opacity: .8"><b></b></span>
        <!-- logo for regular state and mobile devices -->
        <span class="logo-lg"><b><img src="../public/img/50.png" alt="AdminLTE Logo" class="brand-image img-circle elevation-3" style="opacity: .8"></b></span>
    </a>
    
    <!-- Navbar -->
    <nav class="navbar navbar-static-top">
        <!-- Sidebar toggle button-->
        <a href="#" class="sidebar-toggle" data-toggle="offcanvas" role="button">
            <span class="sr-only">Navegación</span>
        </a>

        <!-- 🔹 Reloj en el centro -->
        <div class="navbar-center">
            <span id="reloj" style="font-size: 18px; font-weight: bold; color: white;"></span>
        </div>

        <div class="navbar-custom-menu">
            <ul class="nav navbar-nav">
                <li class="dropdown user user-menu">
                    <a href="#" class="dropdown-toggle" data-toggle="dropdown">
                        <img src="../public/img/50.png" class="user-image" alt="User Image">
                        <span class="hidden-xs"><?php echo $_SESSION['nombre']; ?></span>
                    </a>
                    <ul class="dropdown-menu">
                        <!-- User image -->
                        <li class="user-header">
                            <img src="../public/img/50.png" class="img-circle" alt="User Image">
                            <p>
                                <?php echo $_SESSION['nombre']; ?>
                                <small>2024</small>
                            </p>
                        </li>
                        <!-- Menu Footer-->
                        <li class="user-footer">
                            <div class="pull-right">
                                <a href="../controlador/Usuario.php?op=salir" class="btn btn-default btn-flat">Salir</a>
                            </div>
                        </li>
                    </ul>
                </li>
            </ul>
        </div>
    </nav>
</header>
    <!-- Left side column. contains the logo and sidebar -->
    <aside class="main-sidebar">
      <!-- sidebar: style can be found in sidebar.less -->
      <section class="sidebar">
        <!-- Sidebar user panel -->

        <!-- /.search form -->
        <!-- sidebar menu: : style can be found in sidebar.less -->
        <ul class="sidebar-menu" data-widget="tree">


          <li class="Usuario"><a href="escritorio.php"><i class="fa  fa-dashboard (alias) "></i> <span>Escritorio</span></a>
          </li>
          
          <li class="admin"><a href="escritorio_empleado.php"><i class="fa  fa-dashboard (alias)"></i> <span>Escritorio empleado</span></a>
          </li>


      
          <li class="treeview Usuario">
            <a href="usuario.php">
              <i class="fa fa-lock"></i> <span>Usuarios</span>
              <span class="pull-right-container">
       
              </span>
            </a>
           
          </li>
  
          <li class="treeview  Usuario">
            <a href="empleado.php ">
              <i class="fa fa-users"></i> <span>Empleados</span>
              <span class="pull-right-container">
        
              </span>
            </a>
           
          </li>
          <li class="treeview Usuario ">
            <a href="#">
              <i class="fa fa-list"></i> <span>Asistencia</span>
              <span class="pull-right-container">
                <i class="fa fa-angle-left pull-right"></i>
              </span>
            </a>
            <ul class="treeview-menu ">

          <li class=" Usuario"><a href="Rasistencia2.php"><i class="fa fa-circle-o"></i>Registro de Asistencia</a></li>
              <li class=" Usuario"><a href="asistencia.php"><i class="fa fa-circle-o"></i> Listado de Asistencias</a></li>
    
            </ul>
          </li>
          <li class="treeview ">
            <a href="#">
              <i class="fa fa-file-pdf-o"></i> <span>Reporte</span>
              <span class="pull-right-container">
                <i class="fa fa-angle-left pull-right"></i>
              </span>
            </a>
            <ul class="treeview-menu ">
              <li class=" Usuario"><a href="rptasistencia.php"><i class="fa fa-circle-o"></i> Reportes</a></li>
              <li><a href="rptasistenciaE.php"><i class="fa fa-circle-o"></i> Reportes Personales</a></li>
             
            </ul>
          </li>
          <li class="treeview Usuario ">
            <a href="calendario.php">
              <i class="fa fa-calendar"></i> <span>Calendario </span>
              <span class="pull-right-container">
  
              </span>
            </a>
       
          </li>

          <li class="treeview Usuario">
            <a href="reposo.php">
              <i class="fa fa-laptop"></i> <span>Reposo</span>
              <span class="pull-right-container">
 
              </span>
            </a>
       
          </li>
    

        </ul>
      </section>
      <!-- /.sidebar -->
    </aside>
    <style>
    .navbar-center {
        position: absolute;
        left: 50%;
        top: 50%;
        transform: translate(-50%, -50%);
    }
</style>
    <script>
    // Obtener el rol desde PHP y pasarlo a JS
    var rolUsuario = <?php echo $_SESSION['rol']; ?>;

    // Verificar si el rol es 1
    if (rolUsuario == 1) {
      // Ocultar todas las secciones con la clase 'user'
      document.querySelectorAll('.Usuario').forEach(function(element) {
        element.style.display = 'none';
      });
    }
    if (rolUsuario == 0) {
      // Ocultar todas las secciones con la clase 'user'
      document.querySelectorAll('.admin').forEach(function(element) {
        element.style.display = 'none';
      });


      function actualizarReloj() {
        var ahora = new Date();
        var horas = ahora.getHours().toString().padStart(2, '0');
        var minutos = ahora.getMinutes().toString().padStart(2, '0');
        var segundos = ahora.getSeconds().toString().padStart(2, '0');
        document.getElementById('reloj').innerText = horas + ':' + minutos + ':' + segundos;
    }

    // Obtener la hora inicial del servidor en PHP
    document.addEventListener('DOMContentLoaded', function() {
        fetch('../controlador/Asistencia.php?op=hora_servidor')
            .then(response => response.text())
            .then(horaServidor => {
                document.getElementById('reloj').innerText = horaServidor;
            });

        // Actualizar cada segundo
        setInterval(actualizarReloj, 1000);
    });
    }
  </script>