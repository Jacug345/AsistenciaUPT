
function visual_motivante(motivante) {
    // Validar si el motivo no es nulo o vacío
    if (!motivante || motivante.trim() === "") {
        Swal.fire({
            icon: "info",
            title: "Sin motivo registrado",
            text: "Este registro no tiene un motivo asociado."
        });
        return;
    }

    // Cargar el motivo en el campo del formulario
    $("#motivante").val(motivante);

    // Hacer el campo de motivo solo lectura
    $("#motivante").prop("readonly", true);

    // Ocultar el botón de guardar
    $("#guardarRetiro").hide();

    // Ocultar el mensaje de ayuda
    $("#motivoAyuda").hide();

    // Mostrar el modal
    $("#MotivoModal").modal("show");
}


$("#motivante").on("input", function () {
    const texto = $(this).val(); // Obtener el valor del textarea
    if (texto.length < 50) {
        $("#motivoAyuda")
            .css("color", "red")
            .text(`Faltan ${50 - texto.length} caracteres.`);
    } else {
        $("#motivoAyuda")
            .css("color", "green")
            .text("El motivo cumple con el mínimo de caracteres.");
    }
});

// Modificar la función para registrar motivo para restaurar comportamiento
function registro_motivante(id) {
    // Limpiar el campo del motivo y hacerlo editable
    $("#motivante").val("").prop("readonly", false);

    // Establecer el ID del empleado en el formulario del modal
    $("#ID").val(id);

    // Mostrar el botón de guardar
    $("#guardarRetiro").show();

    // Mostrar el mensaje de ayuda
    $("#motivoAyuda").show().text("Debe contener al menos 50 caracteres.").css("color", "");

    // Mostrar el modal
    $("#MotivoModal").modal("show");
}

function gestionmodal() {
    // Capturar los valores del formulario
    const id = $("#ID").val();
    const motivante = $("#motivante").val();

    // Validar longitud del motivante
    if (motivante.length < 50) {
        Swal.fire({
            icon: "warning",
            title: "Motivo insuficiente",
            text: "El motivante debe tener al menos 50 caracteres."
        });
        return;
    }

    // Enviar los datos al controlador usando AJAX
    $.ajax({
        url: "../../controlador/Asistencia.php?op=Motivante", // Dirección del controlador
        type: "POST", // Método HTTP
        data: { ID: id, motivante: motivante }, // Datos a enviar
        success: function (response) {
            // Mostrar la respuesta del servidor con SweetAlert
            if (response.includes("Motivo actualizado correctamente")) {
                Swal.fire({
                    icon: "success",
                    title: "Éxito",
                    text: response
                }).then(() => {
                    // Cerrar el modal y recargar la tabla después de confirmar
                    $("#MotivoModal").modal("hide");
                    tabla.ajax.reload();
                });
            } else {
                Swal.fire({
                    icon: "error",
                    title: "Error",
                    text: response
                });
            }
        },
        error: function (xhr, status, error) {
            // Manejo de errores con SweetAlert
            Swal.fire({
                icon: "error",
                title: "Error en el servidor",
                text: "Hubo un problema al actualizar el motivo. Por favor, intente nuevamente."
            });
            console.error("Error al enviar los datos:", error);
        }
    });
}




// Inicializar DataTable
function listar() {
    tabla = $('#tblistado').dataTable({
        "aProcessing": true, // Activamos el procedimiento del datatable
        "aServerSide": true, // Paginación y filtrado realizados por el server
        dom: 'Bfrtip', // Definimos los elementos del control de la tabla
        buttons: [],
        "ajax": {
            url: '../controlador/Asistencia.php?op=listar',
            type: "get",
            dataType: "json",
            error: function(e) {
                console.log(e.responseText);
            }
        },
        "bDestroy": true,
        "iDisplayLength": 10, // Paginación
        "columnDefs": [
            { 
              "targets":0,
              "sortable": false} // Deshabilitar ordenación en la columna 0
          ],
          "order": [[1, "desc"], [2, "desc"]] // Ordenar primero por fecha descendente y luego por hora descendente
    }).DataTable();
}

document.getElementById("btnRegistrarInasistencias").addEventListener("click", function () {
    // Realizar la petición AJAX directamente
    $.ajax({
        url: "../controlador/Asistencia.php?op=registrar_inasistencias",
        type: "POST",
        success: function (response) {
            // Mostrar mensaje de confirmación directamente
            alert("Inasistencias registradas correctamente.");
            // Recargar la tabla de asistencias
            $('#tblistado').DataTable().ajax.reload();
        },
        error: function (xhr, status, error) {
            alert("Error en la petición AJAX: " + error);
        }
    });
});

$(document).ready(function () {
    $("#registrarSalidaNM").click(function () {
        $.ajax({
            url: "../controlador/Asistencia.php?op=registrarSalidaNM",
            type: "POST",
            success: function (respuesta) {
                alert("Salidas N.M registradas correctamente.");
            },
            error: function () {
                alert("Error al registrar Salidas N.M.");
            }
        });
    });
});
document.getElementById("btnActualizarReposos").addEventListener("click", function () {
    // Realizar la petición AJAX para actualizar los reposos
    $.ajax({
        url: "../controlador/Asistencia.php?op=actualizar_reposos",
        type: "POST",
        success: function (response) {
            // Mostrar mensaje de confirmación
            alert("Reposos actualizados correctamente.");
            // Recargar la tabla si es necesario
            $('#tblistado').DataTable().ajax.reload();
        },
        error: function (xhr, status, error) {
            alert("Error en la petición AJAX: " + error);
        }
    });
});
document.getElementById("btnToggleButtons").addEventListener("click", function () {
    // Seleccionar los botones
    let botones = document.querySelectorAll("#btnActualizarReposos, #registrarSalidaNM, #btnRegistrarInasistencias");

    // Alternar visibilidad
    botones.forEach(boton => {
        if (boton.style.display === "none") {
            boton.style.display = "inline-block"; // Mostrar botones
        } else {
            boton.style.display = "none"; // Ocultar botones
        }
    });
});

// Llamar a la función listar al iniciar
$(document).ready(function() {
    listar();
});


  

      
  
