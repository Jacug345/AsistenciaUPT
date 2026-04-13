$("#frmAcceso").on('submit', function(e) {
    // Evita que el formulario se envíe de forma predeterminada
    e.preventDefault();
    
    // Obtiene los valores de los campos de entrada
    logina = $("#logina").val();
    clavea = $("#clavea").val();
  
    // Verifica si los campos están vacíos
    if ($("#logina").val() == "" || $("#clavea").val() == "") {
      // Muestra una alerta si los campos están vacíos
      bootbox.alert("Asegúrate de llenar todos los campos");
    } else {
      // Realiza una solicitud POST al script PHP que verifica las credenciales del usuario.
      $.post("../controlador/Usuario.php?op=verificar", {
        "logina": logina,
        "clavea": clavea
      }, function(data) {
        console.log(data); // Imprime la respuesta del servidor en la consola
  
        // Comprueba si el usuario y la contraseña son correctos
        if (data != "null") { 
          // Redirige al usuario a la página "escritorio.php" si las credenciales son correctas
          bootbox.alert("Usuario y/o contraseña incorrectos");
        } else {
          // Muestra una alerta si las credenciales son incorrectas
          bootbox.alert("Usuario y/o contraseña incorrectos");
        }
      });
    }
  });