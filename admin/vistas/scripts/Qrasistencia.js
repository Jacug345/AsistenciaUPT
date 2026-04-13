// Configuración del escáner QR
var scanner = new Instascan.Scanner({
    continuous: true,
    video: document.getElementById('preview'),
    mirror: false,
    captureImage: false,
    backgroundScan: false,
    refractoryPeriod: 5000,
    scanPeriod: 5
});
document.getElementById("motivante").addEventListener("input", function () {
    this.value = this.value.replace(/[^a-zA-Z ]/g, "").toUpperCase();
});
scanner.addListener("scan", function (content) {
    // Evitar múltiples solicitudes
    if (scanner.isScanning) return;
    scanner.isScanning = true;

    $.post("../../controlador/Asistencia.php?op=registrar", { codigo: content }, function (data) {
        if (data.includes("confirm_retiro|")) {
            const [_, message, empleadoId, cedula] = data.split("|");

            Swal.fire({
                title: "Confirmación",
                text: message,
                icon: "warning",
                showCancelButton: true,
                confirmButtonText: "Sí, registrar retiro",
                cancelButtonText: "No",
            }).then((result) => {
                if (result.isConfirmed) {
                    $("#ID_empleado").val(empleadoId);
                    $("#cedula").val(cedula);
                    $("#motivante").val("");

                    $.post("../controlador/Empleado.php?op=buscar_cedula", { cedula }, function (response) {
                        if (response) {
                            const empleado = JSON.parse(response);
                            $("#nombreEmpleado").text(`${empleado.nombre} ${empleado.apellidos}`);
                            $("#telefonoEmpleado").text(`Teléfono: ${empleado.telefono}`);
                            $("#departamentoEmpleado").text(`Departamento adjunto: ${empleado.nombre_departamento}`);
                        } else {
                            Swal.fire("Error", "No se encontró información del empleado.", "error");
                        }
                    }).fail(function () {
                        Swal.fire("Error", "Hubo un problema al buscar al empleado.", "error");
                    });

                    $("#cedula").prop("readonly", true);
                    $(".btn-secondary").hide();
                    $("#retiroModal").modal("show");
                }
            });
        } else {
            Swal.fire({
                title: "Asistencia",
                text: data,
                icon: "success",
            });
        }
        scanner.isScanning = false;
    }).fail(function () {
        scanner.isScanning = false;
    });
});

// Abrir modal manualmente
function abrir_modal() {
    $("#btnRetiro").on("click", function () {
        $("#ID_empleado").val("");
        $("#cedula").val("");
        $("#motivante").val("");
        $("#cedula").prop("readonly", false);
        $(".btn-secondary").show();

        $("#nombreEmpleado").text(`Nombre del empleado y apellidos del empleado:`);
        $("#telefonoEmpleado").text(`Teléfono:`);
        $("#departamentoEmpleado").text(`Departamento adjunto:`);

        $("#retiroModal").modal("show");
    });
}

// Buscar empleado por cédula
function buscarempleado() {
    const cedula = $("#cedula").val();
    if (cedula) {
        $.post("../controlador/Empleado.php?op=buscar_cedula", { cedula }, function (data) {
            try {
                const empleado = JSON.parse(data);
                if (empleado.error) {
                    Swal.fire("Error", empleado.error, "error");
                } else if (empleado.id) {
                    $("#ID_empleado").val(empleado.id);
                    $("#nombreEmpleado").text(`${empleado.nombre} ${empleado.apellidos}`);
                    $("#telefonoEmpleado").text(`Teléfono: ${empleado.telefono}`);
                    $("#departamentoEmpleado").text(`Departamento adjunto: ${empleado.nombre_departamento}`);
                    Swal.fire("Éxito", "Empleado encontrado.", "success");
                } else {
                    Swal.fire("Error", "No se encontró información del empleado.", "error");
                }
            } catch (err) {
                Swal.fire("Error", "Respuesta del servidor no válida.", "error");
                console.error(err);
            }
        }).fail(function () {
            Swal.fire("Error", "Hubo un problema al buscar al empleado.", "error");
        });
    } else {
        Swal.fire("Error", "Por favor, ingrese una cédula.", "warning");
    }
}

// Gestionar el registro desde el modal
function gestionmodal() {
    const empleadoId = $("#ID_empleado").val();
    const cedula = $("#cedula").val();
    const motivante = $("#motivante").val();

    if (empleadoId && motivante.length >= 50 && cedula) {
        $("#guardarRetiro").prop("disabled", true);

        $.post("../../controlador/Asistencia.php?op=registrarM", {
            ID_empleado: empleadoId,
            motivante: motivante,
        }, function (data) {
            Swal.fire({
                title: "Resultado",
                text: data,
                icon: data.includes("correctamente") ? "success" : "error",
            });

            if (data.includes("correctamente")) {
                $("#retiroModal").modal("hide");
                $("#cedula").prop("readonly", false);
                $(".btn-secondary").show();
            }
        }).always(() => {
            $("#guardarRetiro").prop("disabled", false);
        });
    } else {
        Swal.fire("Error", "Complete los campos.", "warning");
    }
}

// Control de la cámara
function iniciaCamara() {
    Instascan.Camera.getCameras().then(function (cameras) {
        if (cameras.length > 0) {
            scanner.start(cameras[0]);
        } else {
            Swal.fire("Error", "No se encontró ninguna cámara.", "error");
        }
    }).catch(function (e) {
        console.error(e);
    });
    document.getElementById("preview").style.width = "80%";
}

function apagaCamara() {
    scanner.stop();
    document.getElementById("preview").style.width = "0%";
}
