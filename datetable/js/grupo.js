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

    /*VALIDAR NOMBRE DE Grupo  */
    $('#nombre').keyup(function() {
        nombre = $(this).val();
        sitio = $('#sitio').val();
        if (nombre.length > 2) {
            $('#result').html('Comprobando...');
            $.ajax({
                type: 'POST',
                url: 'ajax/grupo/ajax_valida_Grupo.php',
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
        nombre = $(this).val();
        sitio = $('#sitio').val();
        if (nombre.length > 2) {
            $('#edt_result').html('Comprobando...');
            $.ajax({
                type: 'POST',
                url: 'ajax/grupo/ajax_valida_Grupo.php',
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
                    $("#edt_result").html(contenido);
                }
            });
            return false;
        } else {
            $('#edt_result').html('');
        }
    });
    /* LIMPIAR INPUT Y RESULT */
    $('#modal_crearGrupo').on('hidden.bs.modal', function() {
        $('#nombre').val('');
        $('#result').empty();
        $('#CREARmultipleAgentes').empty();
    });
    $('#modal_editarGrupo').on('hidden.bs.modal', function() {
        $('#nombre').val('');
        $('#edt_result').empty();
        $('#EDITARmultipleAgentes').empty();
    });

    /* MOSTRAR AGENTES */
    $('*[data-poload]').click(function() {
        var e = $(this);
        e.off('hover');
        $.get(e.data('poload'), function(d) {
            e.popover({ content: d }).popover('show');
        });
    });
});

const crearGrupo = (event, idSite, nombre) => {
    event.preventDefault();
    var selected = $("#CREARmultipleAgentes-enableFiltering-includeSelectAllOption :selected").map(function(i, el) {
        return $(el).val();
    }).get();
    let parametros = {
        'sitio': idSite,
        'agentes': selected,
        'nombre': nombre
    };
    if ($('#is_valid').val() == 1) {
        alert('El nombre ya existe, intenta con otro!.');
    } else {
        $.ajax({
            type: 'POST',
            data: parametros,
            url: 'ajax/grupo/ajax_crearGrupo.php',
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

const editarGrupo = (event) => {
    event.preventDefault();
    var selected = $("#EDITARmultipleAgentes-enableFiltering-includeSelectAllOption :selected").map(function(i, el) {
        return $(el).val();
    }).get();
    let parametros = {
        'id': $('#idnombre').val(),
        'nombre': $('#editnombre').val(),
        'agentes': selected
    };
    if ($('#is_valid').val() == 1) {
        alert('El nombre ya existe, intenta con otro!.');
    } else {
        $.ajax({
            type: 'POST',
            data: parametros,
            url: 'ajax/grupo/ajax_editarGrupo.php',
            success: function(response) {
                console.log(response);
                if (response == 1) {
                    location.reload();
                }
            }
        });
    }
}
const opcionEliminar = (nombre, id) => {
    $('#mjs_eliminar').html(`¿Deseas eliminar la \n Grupo <b>${nombre}<b> ?`);
    $('#idGrupo').val(id);
}

const eliminarGrupo = () => {
    let id = $('#idGrupo').val();
    $.ajax({
        type: 'POST',
        data: { 'id': id },
        url: 'ajax/grupo/ajax_eliminarGrupo.php',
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
const CREARbuscarAgentes = (idSite) => {
    let parametros = {
        'idsitio': idSite
    };
    $.ajax({
        type: 'POST',
        data: parametros,
        url: 'ajax/grupo/ajax_buscarAgentes.php',
        dataType: 'HTML',
        success: function(response) {
            $('#CREARmultipleAgentes').html(response);
            $('#CREARmultipleAgentes-enableFiltering-includeSelectAllOption').multiselect({
                enableClickableOptGroups: true,
                enableCollapsibleOptGroups: true,
                enableFiltering: true,
                includeSelectAllOption: true,
                maxHeight: 250,
                dropUp: true
            });
        }
    });
}

const EDITARbuscarAgentes = (nombre, id, idSite) => {
    $('#editnombre').val(nombre);
    $('#idnombre').val(id);
    let parametros = {
        'id': id,
        'idsitio': idSite
    };
    $.ajax({
        type: 'POST',
        data: parametros,
        url: 'ajax/grupo/ajax_EDITARbuscarAgentes.php',
        dataType: 'HTML',
        success: function(response) {
            $('#EDITARmultipleAgentes').html(response);
            $('#EDITARmultipleAgentes-enableFiltering-includeSelectAllOption').multiselect({
                enableClickableOptGroups: true,
                enableCollapsibleOptGroups: true,
                enableFiltering: true,
                includeSelectAllOption: true,
                maxHeight: 250,
                dropUp: true
            });
        }
    });
}