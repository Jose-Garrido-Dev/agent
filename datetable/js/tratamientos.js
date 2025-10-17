$(document).ready(function() {
    $('#sismatable').dataTable({
        "stateSave": true,
        "scrollX": "auto",
        "scrollY": "auto",
        "order": [0, 'desc'],
        "lengthMenu": [
            [7, 15, 50, -1],
            [7, 15, 50, "All"]
        ],
        "language": {
            "lengthMenu": "Muestra _MENU_ registros por p&aacute;gina",
            "zeroRecords": "No se encontraron registros",
            "info": "Mostrando P&aacute;gina _PAGE_ de _PAGES_",
            "infoEmpty": "No existen registros disponibles",
            "infoFiltered": "(_TOTAL_ filtrados de _MAX_ registros)",
            "search": "Buscar: ",
            "paginate": {
                "first": "Primero",
                "last": "&Uacute;ltimo",
                "next": "Siguiente",
                "previous": "Anterior"
            },
            "aria": {
                "sortAscending": ": activar para ordenar columna ascendente",
                "sortDescending": ": activar para ordenar columna descendente"
            }
        }
    });
    if ($('.modal-backdrop').is(":visible")) {
        $('body').removeClass('modal-open');
        $('.modal-backdrop').remove();
    };
    if ($('select#selecttratamiento').val() == 7) {
        $('#contenedormensaje').css('display', 'none');
    }
    $('select#selecttratamiento').on('change', function() {
        let tipo = $(this).val();
        if (tipo == 7) {
            $('#contenedormensaje').css('display', 'none');
        } else {
            $('#contenedormensaje').css('display', 'block');
        }
    });
    $('select#edittratamiento').on('change', function() {
        let tipo = $(this).val();
        if (tipo == 7) {
            $('#contenedormensaje2').css('display', 'none');
        } else {
            $('#contenedormensaje2').css('display', 'block');
        }
    });
    /* LIMPIAR INPUT Y RESULT */
    $('#modal_creartratamiento').on('hidden.bs.modal', function() {
        $('#mensaje').val('');
        $('#validCmb').empty();
    });
    $(".modal_eliminartratamiento").draggable({
        handle: ".modal-content"
    });
    $("#modal_editartratamiento").draggable({
        handle: ".modal-header"
    });
    $("#modal_creartratamiento").draggable({
        handle: ".modal-header"
    });
});

function creartratamiento(event, id, tipo, tratamiento, sitio) {
    event.preventDefault();
    let parametros = {
        'idcola': id,
        'tratamiento': tratamiento,
        'tipo': tipo,
        'mensaje': $('#mensaje').val()
    };
    console.log(parametros);
    $.ajax({
        type: 'POST',
        data: parametros,
        url: 'ajax/tratamientos/ajax_validadcombinacion.php',
        success: function(response) {
            if (response == 1) {
                $('#validCmb').text('Error: Esa combinación ya existe.!!');
            } else {
                $('#validCmb').text('');
                $.ajax({
                    type: 'POST',
                    data: parametros,
                    url: 'ajax/tratamientos/ajax_crear.php',
                    success: function(response) {
                        if (response == 1) {
                            window.location = "./tratamientos.php?id_site=" + sitio + "&id_cola=" + id;
                        } else {
                            alert('Error: No se puedo insertar el registro.')
                            console.log(response);
                        }
                    }
                });
            }
        }
    });

}

const buscartratamiento = (id) => {
    $.post("ajax/tratamientos/ajax_buscartratamiento.php", { 'id': id }).done(function(response) {
        console.log(response);
        $('#contenedor').empty().html(response);
    });
}
const editartratamiento = (event, id, tipo, tratamiento) => {

    event.preventDefault();
    let parametros = {
        'idcola': id,
        'tratamiento': tratamiento,
        'tipo': tipo,
        'mensaje': $('#mensaje2').val()
    };
    $.ajax({
        type: 'POST',
        data: parametros,
        url: 'ajax/tratamientos/ajax_validadcombinacion.php',
        success: function(response) {
            if (response == 1) {
                $('#editvalidCmb').text('Error: Esa combinación ya existe.!!');
            } else {
                $('#editvalidCmb').text('');
                $.ajax({
                    type: 'POST',
                    url: 'ajax/tratamientos/ajax_editar.php',
                    data: parametros,
                    error: function(xhr, status, error) {
                        console.log(status + "detail: " + error);
                    },
                    success: function(response) {
                        console.log(response);
                        if (response == 1) {
                            location.reload();
                        }
                    }
                });
            }
        }
    });
}
const opcionEliminar = (nombre, id) => {
    $('#mjs_eliminar').html(`¿Deseas eliminar el \n Tratamiento de tipo <b>${nombre}<b> ?`);
    $('#idtratamiento').val(id);
}

const eliminartratamiento = () => {
    let id = $('#idtratamiento').val();
    $.ajax({
        type: 'POST',
        data: { 'id': id },
        url: 'ajax/tratamientos/ajax_eliminar.php',
        error: function(xhr, status, error) {
            console.log(status + "detail: " + error);
        },
        success: function(response) {
            if (response == 1) {
                location.reload();
            }
        }
    });
}