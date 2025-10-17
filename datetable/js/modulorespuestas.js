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
    $('.toggleEstado').change(function() {
        var toggle = $(this);
        var estado = $(this).prop('checked');
        var valor = $(this).attr("value");
        let porciones = valor.split(',');
        let parametros = {
            'estado': estado,
            'idmodulo': porciones[0],
            'idsitio': porciones[1]
        }
        $.post("ajax/respuestas/ajax_cambiarestado_modulo.php", parametros).done(function(response) {
            if (response == 1) {
                window.location = "./menurespuestas.php?id_site=" + porciones[1];
            } else if (response == 2) {
                alert("Error: Hay temas sin respuestas asignadas.");
                toggle.bootstrapToggle('off', true);
            }
        });
    })

    $("#modal_crearmodulo").draggable({
        handle: ".modal-header"
    });

    $("#modal_editarmodulo").draggable({
        handle: ".modal-header"
    });

    $("#modal_eliminarmodulo").draggable({
        handle: ".modal-content "
    });
});

const crearmodulo = (event, nombre, sitio) => {
    event.preventDefault();
    let parametros = {
        'nombre': nombre,
        'idsitio': sitio
    }
    $.post("ajax/respuestas/ajax_insertar_modulo.php", parametros).done(function(response) {
        if (response == 1) {
            window.location = "./menurespuestas.php?id_site=" + sitio;
        }
    });
}

const opcionEliminar = (nombre, id) => {
    $('#mjs_eliminar').html(`¿Deseas eliminar el \n menú <b>${nombre}<b> ?.`);
    $('#eliminaridmodulo').val(id);
}

const eliminarmodulo = (modulo, sitio) => {
    console.log(modulo);
    $.ajax({
        type: 'POST',
        data: { 'idmodulo': modulo },
        url: 'ajax/respuestas/ajax_eliminar_modulo.php',
        error: function(xhr, status, error) {
            console.log(status + "detail: " + error);
        },
        success: function(response) {
            if (response == 1) {
                window.location = "./menurespuestas.php?id_site=" + sitio;
            }
        }
    });
}
const validarEstado = (event, sitio, modulo, nombre, idpadre) => {
    event.preventDefault();
    let parametros = {
        'idmodulo': modulo,
        'idsitio': sitio
    }
    let id = idpadre.split('_');
    var status = $('#toggleEstado' + id[1]).is(":checked");
    if (status == true) {
        conf = confirm("El menú se deshabilitará para ser configurado. ¿Estas de acuerdo?");
        if (conf) {
            $.post("ajax/respuestas/ajax_actualizarestado_modulo.php", parametros).done(function(response) {
                if (response == 1) {
                    window.location = "./respuestas.php?id_site=" + sitio + "&idmodulo=" + modulo;
                } else if (response == 2) {
                    window.location = "./respuestas.php?id_site=" + sitio + "&idmodulo=" + modulo;
                }
            });
        }
    } else {
        $.post("ajax/respuestas/ajax_actualizarestado_modulo.php", parametros).done(function(response) {
            if (response == 1) {
                window.location = "./respuestas.php?id_site=" + sitio + "&idmodulo=" + modulo;
            } else if (response == 2) {
                window.location = "./respuestas.php?id_site=" + sitio + "&idmodulo=" + modulo;
            }
        });
    }


}