function init() {
    // Cargar departamentos en el selector
    $.post('../controlador/departamento.php?op=select_departamento2', function (r) {
        $("#departamento_id").html(r);
        $('#departamento_id').selectpicker('refresh');
    });

    // Cargar empleados en el selector
    $.post('../controlador/Empleado.php?op=select_empleadoreporte', function (r) {
        $("#empleado_id").html(r);
        $('#empleado_id').selectpicker('refresh');
    });
}

// Función para obtener fechas según intervalo
function obtenerFechasPorIntervalo(tipo) {
    const hoy = new Date();
    let fecha_inicio, fecha_fin;

    switch (tipo) {
        case "diario":
            fecha_inicio = fecha_fin = hoy.toISOString().split('T')[0];
            break;
        case "semanal":
            const inicioSemana = new Date(hoy.setDate(hoy.getDate() - hoy.getDay()));
            const finSemana = new Date(inicioSemana.getTime() + 6 * 24 * 60 * 60 * 1000);
            fecha_inicio = inicioSemana.toISOString().split('T')[0];
            fecha_fin = finSemana.toISOString().split('T')[0];
            break;
        case "mensual":
            fecha_inicio = new Date(hoy.getFullYear(), hoy.getMonth(), 1).toISOString().split('T')[0];
            fecha_fin = new Date(hoy.getFullYear(), hoy.getMonth() + 1, 0).toISOString().split('T')[0];
            break;
        case "anual":
            fecha_inicio = `${hoy.getFullYear()}-01-01`;
            fecha_fin = `${hoy.getFullYear()}-12-31`;
            break;
    }

    return { fecha_inicio, fecha_fin };
}

// Función para generar reportes
function generarReporte(url, params) {
    const queryString = new URLSearchParams(params).toString();
    window.open(`${url}&${queryString}`, '_blank');
}

// Eventos para botones "Específico"
$(document).on('click', '#btnGenerarReporteGeneral', function (e) {
    e.preventDefault();

    const params = {
        fecha_inicio: $("#fecha_inicio_general").val(),
        fecha_fin: $("#fecha_fin_general").val(),
        tipo_reporte: $("#tipo_reporte_general").val(),
    };

    generarReporte('../controlador/reportes.php?op=reporte_general', params);
});

$(document).on('click', '#btnGenerarReporteEmpleado', function (e) {
    e.preventDefault();

    const params = {
        fecha_inicio: $("#fecha_inicio_empleado").val(),
        fecha_fin: $("#fecha_fin_empleado").val(),
        empleado_id: $("#empleado_id").val(),
        tipo_reporte: $("#tipo_reporte_empleado").val(),
    };

    generarReporte('../controlador/reportes.php?op=reporte_empleado', params);
});

$(document).on('click', '#btnGenerarReporteGremio', function (e) {
    e.preventDefault();

    const params = {
        fecha_inicio: $("#fecha_inicio_gremio").val(),
        fecha_fin: $("#fecha_fin_gremio").val(),
        departamento_id: $("#departamento_id").val(),
        tipo_reporte: $("#tipo_reporte_gremio").val(),
    };

    generarReporte('../controlador/reportes.php?op=reporte_gremio', params);
});

$(document).on('click', '#btnGenerarReportepersonal', function (e) {
    e.preventDefault();

    const params = {
        fecha_inicio: $("#fecha_inicio_personal").val(),
        fecha_fin: $("#fecha_fin_personal").val(),
   
        tipo_reporte: $("#tipo_reporte_personal").val(),
    };

    generarReporte('../controlador/reportes.php?op=reporte_personal', params);
});
// Eventos para botones de intervalos
$(document).on('click', '.btn-danger[data-tipo]', function (e) {
    e.preventDefault();

    const tipo = $(this).data('tipo');
    const seccion = $(this).data('seccion');
    const { fecha_inicio, fecha_fin } = obtenerFechasPorIntervalo(tipo);

    let parametros = { fecha_inicio, fecha_fin };

    if (seccion === "general") {
        parametros.tipo_reporte = $("#tipo_reporte_general").val();
    } else if (seccion === "empleado") {
        parametros.tipo_reporte = $("#tipo_reporte_empleado").val();
        parametros.empleado_id = $("#empleado_id").val();
    } else if (seccion === "gremio") {
        parametros.tipo_reporte = $("#tipo_reporte_gremio").val();
        parametros.departamento_id = $("#departamento_id").val();
    } else if (seccion === "personal") { 
        parametros.tipo_reporte = $("#tipo_reporte_personal").val(); // <-- Se agregó esta línea
    }

    generarReporte(`../controlador/reportes.php?op=reporte_${tipo}_${seccion}`, parametros);
});


// Inicialización
init();
