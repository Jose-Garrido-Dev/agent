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
    /* LIMPIAR INPUT Y RESULT */
    $('#modal_crearIdioma').on('hidden.bs.modal', function() {
        $('#nombre').val('');
        $('#validCmb').empty();
    });
    $('#modal_editarIdioma').on('hidden.bs.modal', function() {
        $('#nombre').val('');
        $('#edt_result').empty();
    });
});

const crearIdioma = (event, idsite) => {
    event.preventDefault();
    nombre = $('#select_idioma').val() + '-' + $(".check_tipo:checked").val();
    parametros = {
        'nombre': nombre,
        'sitio': idsite
    };
    $.ajax({
        type: 'POST',
        data: parametros,
        url: 'ajax/idioma/ajax_validarCombinacion.php',
        success: function(data) {
            console.log(data);
            if (data == 1) {
                $('#validCmb').text('Error: Esa combinación ya existe.!!');
            } else {
                $('#validCmb').text('');
                $.ajax({
                    type: 'POST',
                    url: 'ajax/idioma/ajax_crearIdioma.php',
                    data: parametros,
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
        }
    });
}

const buscarIdioma = (event, nombre, id) => {
    event.preventDefault();
    var porcion = nombre.split('-');
    $(`#edit_select_idioma option[value=${porcion[0]}]`).attr('selected', 'selected');
    if (porcion[1] == 'Hablado') {
        $('#edit_inlineRadio1').prop('checked', true);
    } else if (porcion[1] == 'Escrito') {
        $('#edit_inlineRadio2').prop('checked', true);
    }
    $('#editId').val(id);
}

const editarIdioma = (event, site) => {
    event.preventDefault();
    let parametros = {
        'nombre': $('#edit_select_idioma').val() + '-' + $(".edit_check_tipo:checked").val(),
        'id': $('#editId').val(),
        'sitio': site
    };
    $.ajax({
        type: 'POST',
        data: parametros,
        url: 'ajax/idioma/ajax_validarCombinacion.php',
        success: function(data) {
            console.log(data);
            if (data == 1) {
                $('#editvalidCmb').text('Error: Esa combinación ya existe.!!');
            } else {
                $('#editvalidCmb').text('');
                $.ajax({
                    type: 'POST',
                    url: 'ajax/idioma/ajax_actualizarIdioma.php',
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
    $('#mjs_eliminar').html(`¿Deseas eliminar el \n idioma <b>${nombre}<b> ?`);
    $('#idIdioma').val(id);
}

const eliminarIdioma = () => {
    let id = $('#idIdioma').val();
    $.ajax({
        type: 'POST',
        data: { 'id': id },
        url: 'ajax/idioma/ajax_eliminarIdioma.php',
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