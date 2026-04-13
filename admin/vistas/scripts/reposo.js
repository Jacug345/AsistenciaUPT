// Función que se ejecuta al inicio
function init() {
    // Configurar el submit para el formulario
        // Validar los campos codigoreposo e imagen

        $("#formulario").on("submit", function (e) { 
            // Verificar si los campos están visibles antes de validar
            const isCodigoVisible = $("#codigoReposoContainer").is(":visible");
            const isImagenVisible = $("#imagenReposoContainer").is(":visible");
        
            // Obtener los valores de los campos
            const codigoReposo = $("#codigoreposo").val().trim();
            const imagenReposo = $("#imagen")[0].files.length;
        
            // Validar solo si los campos están visibles
            if ((isCodigoVisible && !codigoReposo) || (isImagenVisible && !imagenReposo)) {
                e.preventDefault(); // Evitar envío del formulario
                Swal.fire({
                    title: 'Campos obligatorios vacíos',
                    text: 'Por favor, asegúrese de llenar el código del reposo y subir una imagen.',
                    icon: 'warning',
                    confirmButtonText: 'Entendido'
                });
                return false; // Detener el flujo de envío
            }
        
            guardaryeditar(e); // Continuar con el envío si todo está correcto
        });
        
    listar();
    // Cargar select con empleados
    $.post('../controlador/Empleado.php?op=select_empleadoreporte', function (r) {
        $("#login").html(r);
        $('#login').selectpicker('refresh');
    });
}



// Cargar datos del empleado al cambiar la selección
$("#login").on("change", function () {
    const empleadoId = $(this).val(); // Obtener el ID del empleado seleccionado

    if (empleadoId) {
        $.post("../controlador/Empleado.php?op=buscar_empleado", { id: empleadoId }, function (data) {
            try {
                const empleado = JSON.parse(data);

                if (empleado.error) {
                    Swal.fire("Error", empleado.error, "error");
                } else {
                    // Actualizar los datos del empleado en la interfaz
                    $("#nombreEmpleado").text(`${empleado.nombre} ${empleado.apellidos}`);
                    $("#telefonoEmpleado").text(`Teléfono: ${empleado.telefono}`);
                    $("#departamentoEmpleado").text(` ${empleado.nombre_departamento}`);
                }
            } catch (err) {
                console.error("Error al procesar la respuesta del servidor:", err);
                Swal.fire("Error", "Hubo un problema al obtener los datos del empleado.", "error");
            }
        }).fail(function () {
            Swal.fire("Error", "Hubo un problema al comunicarse con el servidor.", "error");
        });
    } else {
        // Restaurar valores predeterminados si no hay empleado seleccionado
        $("#nombreEmpleado").text("N/A");
        $("#telefonoEmpleado").text("N/A");
        $("#departamentoEmpleado").text("N/A");
    }
});
// Función listar con parámetro
function listar(tipo) {
    // Actualizar la tabla con el parámetro recibido
    tabla = $('#tblistado').dataTable({
        "aProcessing": true, // Activamos el procesamiento del datatable
        "aServerSide": true, // Paginación y filtrado realizados por el servidor
        dom: 'Bfrtip', // Definimos los elementos del control de la tabla
        buttons: [],
        "ajax": {
            url: '../controlador/reposo.php?op=listar',
            type: "GET",
            data: { tipo: tipo }, // Enviamos el tipo como parámetro
            dataType: "json",
            error: function(e) {
                console.log(e.responseText);
            }
        },
        "bDestroy": true,
        "iDisplayLength": 10, // Paginación
        "columnDefs": [
            { 
              "targets": 4,
              "sortable": false},
              { 
                "targets": 5,
                "sortable": false} 
          ],
        "order": [[0, "desc"]] // Ordenar (columna, orden)
    }).DataTable();
}

// Configuración de eventos de los botones
document.getElementById('btnActivos').addEventListener('click', function () {
    listar(0); // Llamar a listar con tipo 0 (Reposos Activos)
});

document.getElementById('btnTerminados').addEventListener('click', function () {
    listar(1); // Llamar a listar con tipo 1 (Reposos Terminados)
});

function PDF(ID_reposo) {
    window.open(`../controlador/pdf_reposo.php?id_reposo=${ID_reposo}`, '_blank');
}

$("#tipo_reposo").on("change", function () {
    const tipoReposo = $(this).val(); // Obtener el valor seleccionado

    // Cambiar la condición para los valores 4, 5, 7, 8
    if (["2", "5", "7", "8"].includes(tipoReposo)) {
        $("#codigoReposoContainer").show(); // Mostrar el contenedor de código
        $("#imagenReposoContainer").show(); // Mostrar el contenedor de imagen
    } else {
        $("#imagenReposoContainer").hide(); // Ocultar el contenedor de imagen
        $("#codigoReposoContainer").hide(); // Ocultar el contenedor de código
    }
});

// Asegurarse de que el contenedor de imagen esté oculto al cargar la página
$(document).ready(function () {
    $("#imagenReposoContainer").hide();
    $("#codigoReposoContainer").hide(); // Ocultar el contenedor de imagen
});

function guardaryeditar(e) {
    e.preventDefault(); // Previene la acción predeterminada del formulario
    $("#btnGuardar").prop("enabled", true); // Desactivar el botón de guardar

    var formData = new FormData($("#formulario")[0]);

    $.ajax({
        url: "../controlador/reposo.php?op=guardaryeditar",
        type: "POST",
        data: formData,
        contentType: false,
        processData: false,
        success: function (datos) {
            // Determinar el tipo de alerta basado en la respuesta
            let iconType = datos.includes("Éxito") ? "success" : "error";
            let titleText = datos.includes("Éxito") ? "Operación Exitosa" : "Error";
            tabla.ajax.reload();
            // Usar SweetAlert para mostrar la respuesta del servidor
            Swal.fire({
                icon: iconType,
                title: titleText,
                text: datos.replace("Éxito: ", "").replace("Error: ", ""), // Limpiar prefijos
                confirmButtonText: 'Aceptar'
            });

            if (iconType === "success") {
                limpiar(); // Limpiar el formulario solo si fue exitoso
            }

            $("#btnGuardar").prop("disabled", false); // Habilitar el botón de guardar nuevamente
        },
        error: function () {
            // En caso de error mostrar alerta de error
            Swal.fire({
                icon: 'error',
                title: 'Error',
                text: 'Ocurrió un problema al realizar la operación.',
                confirmButtonText: 'Aceptar'
            });

            // También habilitar el botón
            $("#btnGuardar").prop("enabled", false);
        }
    });
}

document.getElementById("dias").addEventListener("input", function () {
    let value = parseInt(this.value, 10);

    if (value < 1) {
        this.value = 1; // Si el valor es menor a 1, ajustarlo al mínimo permitido
    }
});
// Validar el tipo de archivo seleccionado
// Mostrar la imagen seleccionada en el campo de previsualización
$("#imagen").on("change", function () {
    const file = this.files[0]; // Obtener el archivo seleccionado
    const allowedTypes = ["image/jpeg", "image/jpg", "image/png", "image/webp"];

    if (file) {
        // Verificar si el archivo es de un tipo válido
        if (allowedTypes.includes(file.type)) {
            const reader = new FileReader();

            // Leer el archivo y establecer la imagen en el campo de previsualización
            reader.onload = function (e) {
                $("#imagenmuestra").attr("src", e.target.result); // Mostrar la imagen
            };

            reader.readAsDataURL(file); // Leer el archivo como URL de datos
        } else {
            Swal.fire("Error", "Por favor, seleccione un archivo de imagen válido (jpg, png, webp).", "error");
            $(this).val(""); // Limpiar el input
            $("#imagenmuestra").attr("src", ""); // Limpiar la previsualización
        }
    } else {
        // Si no se selecciona ningún archivo, limpiar la previsualización
        $("#imagenmuestra").attr("src", "");
    }
});



// Función para limpiar el formulario
function limpiar() {
    $("#formulario")[0].reset();

    // Reiniciar el select a la opción inicial
    $("#login").val("").selectpicker("refresh");

    // Ocultar el contenedor de imagen (por si quedó visible)
    $("#imagenReposoContainer").hide();
    $("#codigoReposoContainer").hide();

    // Limpiar el texto de ayuda del motivo
    $("#motivoAyuda").text("El motivo debe tener al menos 50 caracteres.").css("color", "initial");
    $("#login").val("");
    $("#dias").val("");
    $("#tipo_reposo").val("");
    $("#motivanteR").val("");
    $("#imagen").val("");
    $("#imagenactual").val("");
    $("#hora_salidaT").val("");
    $("#codigoreposo").val("");
    
}

// Cancelar form
function cancelarform() {
    limpiar();
}
// Validar el mínimo de caracteres en el campo "Motivo del reposo"
$("#motivanteR").on("input", function () {
    const texto = $(this).val(); // Obtener el valor del textarea
    if (texto.length < 50) {
        $("#motivoAyuda").css("color", "red").text(`Faltan ${50 - texto.length} caracteres.`);
    } else {
        $("#motivoAyuda").css("color", "green").text("El motivo cumple con el mínimo de caracteres.");
    }
});

// Validar antes de enviar el formulario
$("#formulario").on("submit", function (e) {
    const texto = $("#motivanteR").val();
    if (texto.length < 50) {
        Swal.fire("Error", "El motivo debe tener al menos 50 caracteres.", "error");
        e.preventDefault(); // Evitar envío del formulario
    }
});

// Ejecutar la función de inicialización
init();
