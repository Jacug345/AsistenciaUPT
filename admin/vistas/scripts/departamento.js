var tabla;

// Función que se ejecuta al inicio
function init() {
    mostrarform(false);
    listar();

    // Configurar el submit para el formulario
    $("#formulario").on("submit", function(e) {
        guardaryeditar(e);
    });
}

// Función para limpiar el formulario
function limpiar() {
    $("#dp_id").val("");
    $("#nombredp").val("");
    $("#hora_entrada").val("");
    $("#hora_salida").val("");
    $("#hora_entradaT").val("");
    $("#hora_salidaT").val("");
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

// Función listar
function listar() {
    tabla = $('#tblistado').dataTable({
        "aProcessing": true, // Activamos el procesamiento del datatable
        "aServerSide": true, // Paginación y filtrado realizados por el servidor
        dom: 'Bfrtip', // Definimos los elementos del control de la tabla
        buttons: [],
        "ajax": {
            url: '../controlador/departamento.php?op=listar',
            type: "GET",
            dataType: "json",
            error: function(e) {
                console.log(e.responseText);
            }
        },
        "bDestroy": true,
        "iDisplayLength": 10, // Paginación
        "order": [[0, "desc"]] // Ordenar (columna, orden)
    }).DataTable();
}

// Función para guardar o editar
function guardaryeditar(e) {
    e.preventDefault(); // Previene la acción predeterminada del formulario
    $("#btnGuardar").prop("enabled", true); // Desactivar el botón de guardar

    var formData = new FormData($("#formulario")[0]);

    $.ajax({
        url: "../controlador/departamento.php?op=guardaryeditar",
        type: "POST",
        data: formData,
        contentType: false,
        processData: false,
        success: function(datos) {
            bootbox.alert(datos); // Mostrar el mensaje del servidor
            tabla.ajax.reload();  // Recargar la tabla
            limpiar();            // Limpiar el formulario
            mostrarform(false);   // Ocultar el formulario después de guardar
            $("#btnGuardar").prop("disabled", false); // Habilitar el botón de guardar nuevamente
        },
        error: function() {
            // En caso de error también habilitar el botón
            $("#btnGuardar").prop("enabled", false);
        }
    });
}

// Función para mostrar datos en el formulario para editar
function mostrar(dp_id) {
    $.post("../controlador/departamento.php?op=mostrar", { dp_id: dp_id }, function(data, status) {
        data = JSON.parse(data);
        mostrarform(true);

        $("#nombredp").val(data.nombre_departamento);
        $("#dp_id").val(data.ID_departamento);
        $("#hora_entrada").val(data.hora_entrada);
        $("#hora_salida").val(data.hora_salida);
        $("#hora_entradaT").val(data.hora_entradaT);
        $("#hora_salidaT").val(data.hora_salidaT);
    });
}

init();
