var tabla;

// Función que se ejecuta al inicio
function init() {
    mostrarform(false);
    mostrarQR(false);
    listar();

    $("#formulario").on("submit", function(e) {
        guardaryeditar(e);
    });

    $.post('../controlador/departamento.php?op=select_departamento', function(r) {
        $("#dp_id").html(r);
        $('#dp_id').selectpicker('refresh');
    });
}


// Función limpiar
function limpiar() {
    $("#empleado_id").val("");
    $("#nombre").val("");
    $("#apellidos").val("");
    $("#documento_numero").val("");
    $("#telefono").val("");
    $("#codigo").val("");
    $("#correo").val("");
    $("#direccion").val("");
}

// Función mostrar formulario
function mostrarform(flag) {
    limpiar();
    if (flag) {
        // Generate a unique code and assign it to the input field
        let uniqueId = generateUniqueId();
        $("#codigo").val(uniqueId);

        $("#listadoregistros").hide();
        $("#formularioregistros").show();
        $("#btnGuardar").prop("disabled", false);
        $("#btnAgregar").hide();
        $("#cancel2").hide();
    } else {
        $("#listadoregistros").show();
        $("#formularioregistros").hide();
        $("#btnAgregar").show();
    }
}

// Función para mostrar el formulario del código QR similar a mostrarform
function mostrarQR(codigo) {
    limpiarQR(); // Limpiar el QR anterior si existe

    if (codigo) {
        $.ajax({
            url: "../controlador/Empleado.php?op=mostrar_qr",
            type: "POST",
            data: { codigo: codigo },
            success: function(response) {
                var data = JSON.parse(response);
                if (data.codigo_qr) {
                    // Mostrar el modal
                    $("#QRModal").modal("show");

                    // Cargar el código QR en la imagen
                    $("#codigo_qr_img").attr("src", data.codigo_qr);

                    // Mostrar los datos del empleado
                    $("#ID_empleado").val(data.id);
                    $("#nombreEmpleado").text(`${data.nombre} ${data.apellidos}`);
                    $("#cedulaEmpleado").text(`Cédula: ${data.documento_numero}`);
                    $("#telefonoEmpleado").text(`Teléfono: ${data.telefono}`);
                    $("#departamentoEmpleado").text(`Departamento: ${data.nombre_departamento}`);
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


// Función para cerrar el formulario QR y volver a la lista
function cancelarQR() {
    limpiarQR(); // Limpiar el QR actual
    $("#btnAgregar").show();
    $("#listadoregistros").show(); // Mostrar la lista de empleados
    $("#formQR").hide(); // Ocultar el formulario QR
}

// Función para limpiar el formulario QR
function limpiarQR() {
    $("#codigo_qr_img").attr("src", ""); // Limpiar la imagen del QR
}

// Cancelar form
function cancelarform() {
    limpiar();
    mostrarform(false);
}

// Función listar
function listar() {
    tabla = $('#tblistado').dataTable({
        "aProcessing": true, // Activamos el procedimiento del datatable
        "aServerSide": true, // Paginación y filtrado realizados por el server
        dom: 'Bfrtip', // Definimos los elementos del control de la tabla
        buttons: [
        
        ],
        "ajax": {
            url: '../controlador/Empleado.php?op=listar',
            type: "get",
            dataType: "json",
            error: function(e) {
                console.log(e.responseText);
            }
        },
        "bDestroy": true,
        "iDisplayLength": 10, // Paginación
        "columnDefs":[
            {
                
	            		"targets": 0,
	            		"sortable": false
            } ,
            {
                
                "targets": 8,
                "sortable": false
    } ,
            {
                
                "targets": 6,
                "sortable": false
    } ],
        "order": [[0, "desc"]] // Ordenar (columna, orden)
    }).DataTable();
}

// Función guardaryeditar
function guardaryeditar(e) {
    e.preventDefault(); // No se activará la acción predeterminada
    $("#btnGuardar").prop("disabled", true);  // Deshabilitar el botón temporalmente

    var formData = new FormData($("#formulario")[0]);

    $.ajax({
        url: "../controlador/Empleado.php?op=guardaryeditar",
        type: "POST",
        data: formData,
        contentType: false,
        processData: false,
        success: function(response) {
            var datos = JSON.parse(response);  // Parsear la respuesta JSON

            if (datos.status === "success") {
                // Si la operación fue exitosa
                bootbox.alert(datos.message);  // Mostrar mensaje de éxito
                mostrarform(false);
                tabla.ajax.reload();
            } else if (datos.status === "error") {
                // Si hubo un error (como documento ya registrado)
                bootbox.alert({
                    message: datos.message,
                    callback: function () {
                        $("#btnGuardar").prop("disabled", false);  // Rehabilitar el botón para intentar de nuevo
                    }
                });
            }
        },
        error: function() {
            bootbox.alert({
                message: "Hubo un problema con la solicitud. Inténtelo de nuevo más tarde.",
                callback: function() {
                    $("#btnGuardar").prop("disabled", false);  // Rehabilitar el botón en caso de fallo
                }
            });
        }
    });

    
}


// Función mostrar
function mostrar(empleado_id) {
    $.post("../controlador/Empleado.php?op=mostrar", { empleado_id: empleado_id }, function(data, status) {
        data = JSON.parse(data);
        mostrarform(true);

        $("#nombre").val(data.nombre);
        $("#apellidos").val(data.apellidos);
        $("#documento_numero").val(data.documento_numero);
        $("#telefono").val(data.telefono);
        $("#codigo").val(data.codigo);
        $("#empleado_id").val(data.id);
        $("#correo").val(data.correo);
        $("#direccion").val(data.direccion);

        $("#dp_id").val(data.ID_departamento);  // Seleccionar el departamento
        $('#dp_id').selectpicker('refresh');    // Refrescar el select
      


    })
}

// Función para generar un ID único (puedes cambiar esta función si es necesario)
function generateUniqueId() {
    return 'id-' + Math.random().toString(36).substring(2, 9); // Generar un ID aleatorio
}

 // Restricción para nombre y apellidos
 document.getElementById("nombre").addEventListener("input", function () {
    this.value = this.value.replace(/[^a-zA-Z ]/g, "").toUpperCase();
});
document.getElementById("apellidos").addEventListener("input", function () {
    this.value = this.value.replace(/[^a-zA-Z ]/g, "").toUpperCase();
});
document.getElementById("direccion").addEventListener("input", function () {
    this.value = this.value.toUpperCase();
});
// Restricción para número de documento (solo números)
document.getElementById("documento_numero").addEventListener("input", function () {
    this.value = this.value.replace(/[^0-9]/g, ""); // Permitir solo números
});

// Restricción para teléfono
const telefonoInput = document.getElementById("telefono");
telefonoInput.addEventListener("input", function () {
    this.value = this.value.replace(/[^0-9]/g, ""); // Solo números
});



init();
