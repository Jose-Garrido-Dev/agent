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

    /*VALIDAR NOMBRE DE HABILIDAD  */
    $('#nombre').keyup(function() {
        $(this).val($(this).val().toUpperCase());
        nombre = $(this).val();
        sitio = $('#sitio').val();
        if (nombre.length > 2) {
            $('#result').html('Comprobando...');
            $.ajax({
                type: 'POST',
                url: 'ajax/habilidades/ajax_valida_habilidad.php',
                data: { 'nombre': nombre, 'sitio': sitio },
                success: function(data) {
                    var contenido;
                    if (data == 1) {
                        contenido = "<span class='Estilo3' style='color: #FD7D00!important; padding-left:0.3rem;' >El nombre ya existe. Intenta con otro.</span>";
                        $('#is_valid').val(1);
                    } else {
                        contenido = "<span class='Estilo3' style='padding-left:0.3rem;' >Nombre disponible.</span>"
                        $('#is_valid').val(0);
                    }
                    $("#result").html(contenido);
                }
            });
            return false;
        } else {
            $('#result').html('');
        }
    });
    $('#editnombre').keyup(function() {
        $(this).val($(this).val().toUpperCase());
        nombre = $(this).val();
        sitio = $('#sitio').val();
        nombremaster = $('#nombremaster').val();

        if (nombre.length > 2) {
            $('#edt_result').html('Comprobando...');
            $.ajax({
                type: 'POST',
                url: 'ajax/habilidades/ajax_valida_habilidad.php',
                data: { 'nombre': nombre, 'sitio': sitio, 'nombremaster': nombremaster },
                success: function(data) {
                    var contenido;
                    if (data == 1) {
                        contenido = "<span class='Estilo3' style='color: #FD7D00!important; padding-left:0.3rem;' >El nombre ya existe. Intenta con otro.</span>";
                        $('#is_valid').val(1);
                    } else {
                        contenido = "<span class='Estilo3' style='padding-left:0.3rem;' >Nombre disponible.</span>"
                        $('#is_valid').val(0);
                    }
                    $("#edt_result").html(contenido);
                }
            });
            return false;
        } else {
            $('#edt_result').html('');
        }
    });

    /* LIMPIAR INPUT Y RESULT */
    $('#modal_crearIdioma').on('hidden.bs.modal', function() {
        $('#nombre').val('');
        $('#result').empty();
    });
    $('#modal_editarIdioma').on('hidden.bs.modal', function() {
        $('#nombre').val('');
        $('#edt_result').empty();
    });
});

const crearHabilidad = (event, idSite, nombre) => {
    event.preventDefault();
    let parametros = {
        'sitio': idSite,
        'nombre': nombre
    };
    if ($('#is_valid').val() == 1) {
        alert('El nombre ya existe, intenta con otro!.');
    } else {
        $.ajax({
            type: 'POST',
            data: parametros,
            url: 'ajax/habilidades/ajax_crearHabilidad.php',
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
const buscarHabilidad = (nombre, id) => {
    $('#editnombre').val(nombre);
    $('#nombremaster').val(nombre);
    $('#idnombre').val(id);
}

const editarHabilidad = (event) => {
    event.preventDefault();
    let parametros = {
        'id': $('#idnombre').val(),
        'nombre': $('#editnombre').val()
    };
    if ($('#is_valid').val() == 1) {
        alert('El nombre ya existe, intenta con otro!.');
    } else {
        $.ajax({
            type: 'POST',
            data: parametros,
            url: 'ajax/habilidades/ajax_editarHabilidad.php',
            success: function(response) {
                if (response == 1) {
                    location.reload();
                }
            }
        });
    }
}
const opcionEliminar = (nombre, id) => {
    $('#mjs_eliminar').html(`¿Deseas eliminar la \n habilidad <b>${nombre}<b> ?`);
    $('#idHabilidad').val(id);
}

const eliminarhabilidad = () => {
    let id = $('#idHabilidad').val();
    $.ajax({
        type: 'POST',
        data: { 'id': id },
        url: 'ajax/habilidades/ajax_eliminarHabilidad.php',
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