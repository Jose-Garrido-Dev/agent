// Treeview Initialization
$(document).ready(function() {
    $('.treeview-animated').mdbTreeview();

    $(document).bind("contextmenu", function(e) {
        return false;
    });

    $(".menuOpcion").mousedown(function(e) {
        $('#idacciones').val($(this).attr("href"));
        $('#nombreElemento').val($(this).text());
        //1: izquierda, 2: rueda, 3: derecho
        if (e.which == 3) {
            $('#menuCapa').css("top", e.pageY - 20);
            $('#menuCapa').css("left", e.pageX - 20);
            $('#menuCapa').show('fast');
        }
    });

    $("#menuCapa").mouseleave(function(e) {
        $('#menuCapa').hide('fast');
    });


});

const creartema = (event, nombre, idsitio) => {
    event.preventDefault();
    if ($('#cmb_origen').length > 0) {
        parametros = {
            'nombre': nombre,
            'idsitio': idsitio,
            'origen': $('#cmb_origen').val()
        }
    } else {
        parametros = {
            'nombre': nombre,
            'idsitio': idsitio
        }
    }
    $.post("ajax/respuestas/ajax_insertar_tema.php", parametros).done(function(response) {
        window.location = "./respuestas.php?id_site=" + idsitio;
    });
}

const crearrespuesta = (event, titulo, cuerpo, idsitio) => {
    event.preventDefault();
    if ($('#cmb_origenResp').length > 0) {
        parametros = {
            'titulo': titulo,
            'cuerpo': cuerpo,
            'idsitio': idsitio,
            'origen': $('#cmb_origenResp').val()
        }
        $.post("ajax/respuestas/ajax_insertar_respuesta.php", parametros).done(function(response) {
            if (response == 1) {
                alert('Error: Una respuesta debe derivar de un TEMA');
            } else {
                window.location = "./respuestas.php?id_site=" + idsitio;
            }
        });
    } else {
        alert('Error: Una respuesta debe derivar de un TEMA');
    }
}

const editarOpcion = () => {
    valor = $('#idacciones').val();
    let porciones = valor.split('_');
    let parametros = {
        'idnodo': porciones[0],
        'valornodo': porciones[1],
        'tipo': porciones[2],
        'sitio': porciones[3]
    }
    $.ajax({
        type: 'POST',
        url: "ajax/respuestas/ajax_fetch_resp.php",
        data: parametros,
        dataType: 'HTML',
        success: function(response) {
            $('#bodyEditar').empty();
            $('#bodyEditar').append(response);
        }
    });
}

const eliminarOpcion = () => {
    valor = $('#idacciones').val();
    let porciones = valor.split('_');
    let parametros = {
        'idnodo': porciones[0],
        'valornodo': porciones[1],
        'tipo': porciones[2],
        'sitio': porciones[3]
    }
    conf = confirm("¿Seguro desea eliminar " + $('#nombreElemento').val() + "?");
    if (conf) {
        $.post("ajax/respuestas/ajax_eliminar_opcion.php", parametros).done(function(response) {
            window.location = "./respuestas.php?id_site=" + porciones[3];
        });
    }
}

const actualizarOpcion = (event, tipo, idnodo, valornodo, sitio) => {
    event.preventDefault();
    var parametros = {
        'titulo': $('#edittitulo').val(),
        'cuerpo': $('#editcuerpo').val(),
        'nombre': $('#editnombre').val(),
        'idnodo': idnodo,
        'valornodo': valornodo,
        'tipo': tipo,
        'idsitio': sitio
    }
    $.post("ajax/respuestas/ajax_update_opcion.php", parametros).done(function(response) {
        if (response == 1) {
            window.location = "./respuestas.php?id_site=" + sitio;
        }
    });

}