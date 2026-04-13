<?php 
ob_start();
session_start();
if (!isset($_SESSION["login"])) {
    header("location: login.html");
} else {
    require 'header.php';
    require_once "../modelos/Asistencia.php";
    $asistencia = new Asistencia();
    $id_empleado = $_SESSION["FK_empleado"];
    $codigo = $_SESSION["codigo"];
?>

<div class="content-wrapper">
    <section class="content">
        <div class="row">
            <!-- 📌 Contenedor principal con display flex -->
            <div class="col-md-12 d-flex">
           
                <!-- 📌 Calendario (8 columnas) -->
                <div class="col-md-8">
                    <div id="calendario"></div>
                </div>

                <!-- 📌 Panel de Datos del Día (4 columnas) -->
                <div class="col-md-4">
                    <div class="panel panel-default">
                        <div class="panel-heading" style="background-color: #343a40; color: white;">
                            <h3 class="panel-title">Datos del día</h3>
                        </div>
                        <div class="panel-body">
                            <p><strong>Fecha:</strong> <span id="Fecha">N/A</span></p>
                            <p><strong>Faltas:</strong></p>
                            <ul id="faltasList"></ul>
                        </div>
                    </div>
                </div>

                <!-- 📌 Panel QR (4 columnas) -->
                <div class="col-md-4">
                    <div class="panel panel-default">
                        <div class="panel-heading" style="background-color: #343a40; color: white;">
                            <h3 class="panel-title">QR empleado</h3>
                        </div>
                        <div class="panel-body">
                            <div id="formQR">
                              
                                <img id="codigo_qr_img" src="" alt="Código QR" style="width: 200px; height: 200px;">
                                <br>
                      
                            </div>
                        </div>
                    </div>
                </div>

            </div> <!-- Cierre del row -->
        </div>
    </section>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    var fk_empleado = "<?php echo $_SESSION['FK_empleado']; ?>";
    var codigo = "<?php echo $_SESSION['codigo']; ?>";
    var calendarEl = document.getElementById('calendario');

    var calendar = new FullCalendar.Calendar(calendarEl, {
        initialView: 'dayGridMonth',
        locale: 'es',
        events: function(fetchInfo, successCallback, failureCallback) {
            fetch('../controlador/Asistencia.php?op=eventos&fk_empleado=' + fk_empleado)
                .then(response => response.json())
                .then(data => successCallback(data))
                .catch(error => failureCallback(error));
        },
        dateClick: function(info) {
            var fechaSeleccionada = info.dateStr;
            document.getElementById("Fecha").innerText = fechaSeleccionada; // Mostrar fecha en el panel

            // Obtener faltas de esa fecha
            fetch('../controlador/Asistencia.php?op=obtenerFaltas&fk_empleado=' + fk_empleado + '&fecha=' + fechaSeleccionada)
                .then(response => response.json())
                .then(data => {
                    var faltasList = document.getElementById("faltasList");
                    faltasList.innerHTML = ""; // Limpiar lista anterior

                    if (data.length > 0) {
                        data.forEach(falta => {
                            let li = document.createElement("li");
                            li.innerText = falta.tipo;
                            faltasList.appendChild(li);
                        });
                    } else {
                        faltasList.innerHTML = "<li>No hay faltas</li>";
                    }
                })
                .catch(error => console.error("Error obteniendo faltas:", error));
        }
    });

    calendar.render();

    // Mostrar el QR automáticamente al cargar la página
    mostrarQR(codigo);
});

function mostrarQR(codigo) {
    if (codigo) {
        $.ajax({
            url: "../controlador/Empleado.php?op=mostrar_qr",
            type: "POST",
            data: { codigo: codigo },
            success: function(response) {
                var data = JSON.parse(response);
                if (data.codigo_qr) {
                    $("#codigo_qr_img").attr("src", data.codigo_qr);
                } else {
                    bootbox.alert("Error al generar el código QR.");
                }
            },
            error: function() {
                bootbox.alert("Error en la petición AJAX.");
            }
        });
    }
}

function cancelarQR() {
    $("#formQR").hide();
}
</script>

<?php
}
require 'footer.php';
ob_end_flush();
?>
