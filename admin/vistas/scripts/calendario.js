document.addEventListener('DOMContentLoaded', function () {
    const calendarEl = document.getElementById('calendar');
    const calendar = new FullCalendar.Calendar(calendarEl, {
        initialView: 'dayGridMonth',
        locale: 'es', // Configurar el idioma a español
        events: '../controlador/calendario.php', // API para obtener días no laborales
        selectable: true,
        select: function (info) {
            // Verificar si ya existe un día no laborable en las fechas seleccionadas
            const existingEvent = calendar.getEvents().find(event =>
                event.startStr === info.startStr || (info.endStr && event.startStr === moment(info.end).subtract(1, 'days').format('YYYY-MM-DD'))
            );

            if (existingEvent) {
                Swal.fire('Aviso', 'Ya existe un día no laborable en la fecha seleccionada.', 'info');
                calendar.unselect(); // Desseleccionar para evitar problemas
                return;
            }

            $('#modalNoLaborable').modal('show');
            $('#fechaInicio').val(info.startStr); // Fecha de inicio seleccionada
            $('#fechaFin').val(info.endStr ? moment(info.end).subtract(1, 'days').format('YYYY-MM-DD') : '');
        },
        eventClick: function (info) {
            // Confirmar eliminación
            Swal.fire({
                title: '¿Estás seguro?',
                text: `Eliminar el día no laborable: ${info.event.title}`,
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Sí, eliminar'
            }).then((result) => {
                if (result.isConfirmed) {
                    // Enviar solicitud de eliminación
                    $.post('../controlador/calendario.php?op=eliminarNoLaborable', { fecha: info.event.startStr }, function (response) {
                        const res = JSON.parse(response);
                        if (res.success) {
                            Swal.fire('Eliminado', res.message, 'success');
                            calendar.refetchEvents(); // Recargar eventos
                        } else {
                            Swal.fire('Error', res.error || 'No se pudo eliminar el día', 'error');
                        }
                    });
                }
            });
        },
        businessHours: {
            daysOfWeek: [1, 2, 3, 4, 5], // Lunes a viernes como días laborales
            startTime: '08:00', // Horario laboral
            endTime: '18:00',
        },
    });
    calendar.render();

    // Manejar el envío del formulario
    $('#formNoLaborable').on('submit', function (e) {
        e.preventDefault();
        const data = {
            tipo: $('#tipo').val(),
            fechaInicio: $('#fechaInicio').val(),
            fechaFin: $('#fechaFin').val(),
        };

        // Enviar datos al controlador
        $.post('../controlador/calendario.php?op=agregarNoLaborable', data, function (response) {
            const res = JSON.parse(response);
            if (res.success) {
                Swal.fire('Éxito', res.message, 'success');
                calendar.refetchEvents(); // Recargar eventos
            } else {
                Swal.fire('Error', res.error || 'No se pudo agregar el día', 'error');
            }
            $('#modalNoLaborable').modal('hide');
        });
    });
});
