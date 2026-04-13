$(document).ready(function () {
  $("#frmAcceso").on('submit', function (e) {
    e.preventDefault();

    let logina = $("#logina").val();
    let clavea = $("#clavea").val();

    if (logina == "" || clavea == "") {
      Swal.fire({
        icon: 'warning',
        title: 'Campos vacíos',
        text: 'Asegúrate de llenar todos los campos'
      });
    } else {
      $.post("../controlador/Usuario.php?op=verificar", {
        "logina": logina,
        "clavea": clavea
      }, function (data) {
        try {
          let respuesta = JSON.parse(data);
          if (respuesta.rol) {
            let destino = (respuesta.rol == 1) ? "escritorio_empleado.php" : "escritorio.php";

            Swal.fire({
              icon: 'success',
              title: 'Acceso concedido',
              text: 'Redirigiendo...',
              timer: 1500,
              showConfirmButton: false
            }).then(() => {
              $(location).attr("href", destino);
            });

          } else {
            Swal.fire({
              icon: 'error',
              title: 'Error de autenticación',
              text: 'Usuario y/o contraseña incorrectos'
            });
          }
        } catch (error) {
          Swal.fire({
            icon: 'error',
            title: 'Error',
            text: 'Hubo un problema en el servidor. Inténtalo de nuevo.'
          });
        }
      });
    }
  });

  // Mostrar el formulario de recuperación
  $("#showRecoveryForm").click(function () {
    $("#loginForm").hide();
    $("#recoveryForm").show();
  });

  // Volver al formulario de inicio de sesión
  $("#showLoginForm").click(function () {
    $("#recoveryForm").hide();
    $("#newPasswordForm").hide();
    $("#loginForm").show();
  });

  // Verificar el correo y obtener la pregunta de seguridad
  $("#btnVerificarCorreo").click(function () {
    let email = $("#email").val();

    if (email == "") {
      Swal.fire({
        icon: 'warning',
        title: 'Campo vacío',
        text: 'Ingrese un correo válido'
      });
    } else {
      $.post("../controlador/Usuario.php?op=obtener_pregunta", {
        "email": email
      }, function (data) {
        let respuesta = JSON.parse(data);
        if (respuesta.success) {
          $("#preguntaSeguridad").val(respuesta.pregunta);
          $("#securityQuestionSection").show();
          $("#btnVerificarCorreo").hide();
        } else {
          Swal.fire({
            icon: 'error',
            title: 'Error',
            text: respuesta.message || 'No se encontró una pregunta de seguridad para este usuario.'
          });
        }
      });
    }
  });

  // Validar la respuesta de seguridad
  $("#frmRecuperar").on('submit', function (e) {
    e.preventDefault();

    let email = $("#email").val();
    let respuestaSeguridad = $("#respuestaSeguridad").val();

    if (respuestaSeguridad == "") {
      Swal.fire({
        icon: 'warning',
        title: 'Campo vacío',
        text: 'Ingrese su respuesta de seguridad'
      });
    } else {
      $.post("../controlador/Usuario.php?op=validar_respuesta", {
        "email": email,
        "respuestaSeguridad": respuestaSeguridad
      }, function (data) {
        let respuesta = JSON.parse(data);
        if (respuesta.success) {
          Swal.fire({
            icon: 'success',
            title: 'Respuesta correcta',
            text: 'Ahora puedes restablecer tu contraseña'
          });

          // Ocultar formulario de recuperación y mostrar formulario de nueva contraseña
          $("#recoveryForm").hide();
          $("#newPasswordForm").show();
        } else {
          Swal.fire({
            icon: 'error',
            title: 'Error',
            text: 'La respuesta no es correcta'
          });
        }
      });
    }
  });

  // Establecer nueva contraseña
  $("#frmNuevaContrasena").on('submit', function (e) {
    e.preventDefault();

    let email = $("#email").val();
    let nuevaContrasena = $("#nuevaContrasena").val();
    let confirmarContrasena = $("#confirmarContrasena").val();

    if (nuevaContrasena == "" || confirmarContrasena == "") {
      Swal.fire({
        icon: 'warning',
        title: 'Campos vacíos',
        text: 'Ingrese la nueva contraseña y confírmela'
      });
    } else if (nuevaContrasena !== confirmarContrasena) {
      Swal.fire({
        icon: 'error',
        title: 'Error',
        text: 'Las contraseñas no coinciden'
      });
    } else {
      $.post("../controlador/Usuario.php?op=reestablecer_contrasena", {
        "email": email,
        "nuevaContrasena": nuevaContrasena
      }, function (data) {
        let respuesta = JSON.parse(data);
        if (respuesta.success) {
          Swal.fire({
            icon: 'success',
            title: 'Contraseña restablecida',
            text: 'Ahora puedes iniciar sesión con tu nueva contraseña'
          }).then(() => {
            $("#newPasswordForm").hide();
            $("#loginForm").show();
          });
        } else {
          Swal.fire({
            icon: 'error',
            title: 'Error',
            text: 'No se pudo actualizar la contraseña'
          });
        }
      });
    }
  });
});
