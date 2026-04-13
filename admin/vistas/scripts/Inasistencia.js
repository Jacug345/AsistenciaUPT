
// Función que se ejecuta al inicio
function init() {
 

    // Configurar el submit para el formulario
    $("#formulario").on("submit", function(e) {
        guardaryeditar(e);
    });
}

// Función para limpiar el formulario
function limpiar() {
    $("#motivante").val("");
}

// Función para mostrar u ocultar el formulario
function mostrarform(flag) {
    limpiar();
}

// Cancelar form
function cancelarform() {
    limpiar();
    mostrarform(false); // Oculta el formulario
}

// Función para guardar o editar
function guardaryeditar(e) {
    e.preventDefault(); // Previene la acción predeterminada del formulario

    console.log("Enviando formulario...");

    var formData = new FormData($("#formulario")[0]);

    $.ajax({
        url: "../../controlador/Asistencia.php?op=registrarM",
        type: "POST",
        data: formData,
        contentType: false,
        processData: false,
        success: function(datos) {
            console.log("Respuesta del servidor:", datos);
            bootbox.alert(datos); // Mostrar el mensaje del servidor
            limpiar();            // Limpiar el formulario
            mostrarform(false);   // Ocultar el formulario después de guardar
            $("#btnGuardar").prop("disabled", false); // Habilitar el botón de guardar nuevamente
        },
        error: function(xhr, status, error) {
            console.error("Error en la solicitud AJAX:", error);
            $("#btnGuardar").prop("enabled", false); // Habilitar el botón en caso de error
        }
    });
}

init();
