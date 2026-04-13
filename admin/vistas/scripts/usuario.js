var tabla;
// funcion que ejecuta al inicio
// function que se ejecuta al inicio
function init() {
    mostrarform(false);
  
    listar();
    $("#formulario").on("submit",function(e){
        guardaryeditar(e);
    });

    $.post('../controlador/Empleado.php?op=select_empleado', function(r) {
      $("#login").html(r);
      $('#login').selectpicker('refresh');
  });
}

function limpiar() {
	$("#ID_pregunta").val("");
	$("#respuesta").val("");
	$("#login").val("");
	$("#clave").val("");

	$("#idusuario").val("");
}
function mostrarform(flag, esEdicion = false) {
  limpiar();
  if (flag) {
      $("#listadoregistros").hide();
      $("#formularioregistros").show();
      $("#btnGuardar").prop("disabled", false);
      $("#btnagregar").hide();

      // Mostrar u ocultar el campo login basado en si es edición o no
      if (esEdicion) {
          $("#loginsel").hide(); // Ocultar el campo login en el formulario de edición
      } else {
          $("#loginsel").show(); // Mostrar el campo login en el formulario de registro
      }

      // Mostrar el campo de rol solo en edición y si el usuario tiene rol 2
      if (esEdicion && userRole == 2) {
          $("#rolemple").show();
      } else {
          $("#rolemple").hide();
      }
  } else {
      $("#listadoregistros").show();
      $("#formularioregistros").hide();
      $("#btnagregar").show();
  }
}




function cancelarform(){
    limpiar();
    mostrarform(false);

}
//funcion listar
function listar() {
    tabla = $('#tbllistado').dataTable({
      "aProcessing": true, //activamos el procedimiento del datatable
      "aServerSide": true, //paginacion y filrado realizados por el server
      dom: 'Bfrtip', //definimos los elementos del control de la tabla
      buttons: [
      
      ]
      ,
      "ajax": {
        url: '../controlador/Usuario.php?op=listar',
        type: "get",
        dataType: "json",
        error: function(e) {
          console.log(e.responseText);
        }
      },
      "bDestroy": true,
      "iDisplayLength": 10, //paginacion
      "order": [[0, "desc"]] ,//ordenar (columna, orden)
      "columnDefs": [
        { 
          "targets": 0,
          "sortable": false} // Deshabilitar ordenación en la columna 0
      ]
    }).DataTable();
  }

  //funcion para guardar/editar
  function guardaryeditar(e) {
    e.preventDefault();
    $("#btnGuardar").prop("disabled", true);

    // Si el campo `login` está oculto, copia su valor al campo `hidden`
    if ($("#login").is(":hidden")) {
        $("#loginHidden").val($("#login").val());
    }

    var formData = new FormData($("#formulario")[0]);

    $.ajax({
        url: "../controlador/Usuario.php?op=guardaryeditar",
        type: "POST",
        data: formData,
        contentType: false,
        processData: false,
        success: function (response) {
            var datos = JSON.parse(response);  // Parsear la respuesta JSON

            if (datos.status === "success") {
                // Si el registro fue exitoso
                bootbox.alert(datos.message);  // Mostrar mensaje de éxito
                mostrarform(false);
                tabla.ajax.reload();
            } else if (datos.status === "error") {
                // Si hubo algún error (email o login ya registrados, o error en la base de datos)
                bootbox.alert({
                    message: datos.message,
                    callback: function () {
                        $("#btnGuardar").prop("disabled", false);  // Rehabilitar el botón para permitir nuevo intento
                    }
                });
            }
        },
        error: function () {
            bootbox.alert({
                message: "Hubo un problema con la solicitud. Inténtelo de nuevo más tarde.",
                callback: function () {
                    $("#btnGuardar").prop("disabled", false);  // Rehabilitar el botón en caso de fallo
                }
            });
        }
    });


}
function mostrar(idusuario) {
  $.post("../controlador/Usuario.php?op=mostrar", { idusuario: idusuario }, function(data, status) {
      data = JSON.parse(data);
      mostrarform(true, true); // Llamar con esEdicion = true

      // Rellenar el formulario con los datos obtenidos
      $("#idusuario").val(data.id);
      $("#empleadoId").val(data.FK_empleado); // Asignar ID del empleado
      $("#login").val(data.login);
      $("#ID_pregunta").val(data.ID_pregunta);
      $("#respuesta").val(data.respuesta);
      $("#clave").val(''); // Opcionalmente puedes limpiar el campo de clave para que no se muestre
  });
}


//funcion para desactivar
function desactivar(idusuario) {
    bootbox.confirm("¿Está seguro de desactivar este dato?", function (result) {
      if (result) {
        $.post(
          "../controlador/Usuario.php?op=desactivar",
          { idusuario: idusuario },
          function (e) {
            bootbox.alert(e);
            tabla.ajax.reload();
          }
        );
      }
    });
  }
  

  document.getElementById('login').addEventListener('change', function () {
    const selectedOption = this.options[this.selectedIndex];
    const empleadoId = selectedOption.getAttribute('data-id'); // Obtiene el id del empleado
    document.getElementById('empleadoId').value = empleadoId; // Asigna el id al campo oculto
});
  //funcion para activar
  function activar(idusuario) {
    bootbox.confirm("¿Está seguro de activar este dato?", function (result) {
      if (result) {
        $.post(
          "../controlador/Usuario.php?op=activar",
          { idusuario: idusuario },
          function (e) {
            bootbox.alert(e);
            tabla.ajax.reload();
          }
        );
      }
    });
  }
  
init();