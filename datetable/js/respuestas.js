// Treeview Initialization
$(document).ready(function() {
    $('.treeview-animated').mdbTreeview();

    $(document).bind("contextmenu", function(e) {
        return false;
    });
    $("#modal_crearTema").draggable({
        handle: ".modal-header"
    });

    $("#modal_crearRespuesta").draggable({
        handle: ".modal-header"
    });

    $("#modalEditar").draggable({
        handle: ".modal-header"
    });

    $('#modal_crearTema').on('hidden.bs.modal', function() {
        $('#nombretema').val('');
        $('#result').empty();
    });

    $('#modal_crearRespuesta').on('hidden.bs.modal', function() {
        $('#cuerpo').val('');
    });

    $(".menuOpcion").on('click', function(e) {
        e.preventDefault();
    });

    $(".menuOpcionnivel1").on('click', function(e) {
        e.preventDefault();
        $('#idacciones').val($(this).attr("href"));
    });

    $(".menuOpcion").mousedown(function(e) {
        $('#idacciones').val($(this).attr("href"));
        $('#nombreElemento').val($(this).text());
        href = $(this).attr("href");
        //1: izquierda, 2: rueda, 3: derecho
        let porciones = href.split('_');
        let parametros = {
            'idnodo': porciones[0],
            'valornodo': porciones[1],
            'tipo': porciones[2],
            'sitio': porciones[3],
            'idmodulo': porciones[4]
        }
        if (e.which == 3) {
            $.post("ajax/respuestas/ajax_validar_origen.php", parametros).done(function(response) {
                console.log(response);
                if (response == 22) {
                    $('#menuCapa2').css("top", e.pageY - 20);
                    $('#menuCapa2').css("left", e.pageX - 20);
                    $('#menuCapa2').show('fast');
                } else if (response == 23) {
                    $('#menuCapa').css("top", e.pageY - 20);
                    $('#menuCapa').css("left", e.pageX - 20);
                    $('#menuCapa').show('fast');
                } else if (response == 20) {
                    $('#menuCapa').css("top", e.pageY - 20);
                    $('#menuCapa').css("left", e.pageX - 20);
                    $('#menuCapa').show('fast');
                } else if (response == 21) {
                    $('#menuCapa3').css("top", e.pageY - 20);
                    $('#menuCapa3').css("left", e.pageX - 20);
                    $('#menuCapa3').show('fast');
                }
            });
        }
    });

    $(".treeview-animated-element").mousedown(function(e) {
        var object = $(this).children('.menuOpcion').attr("href");
        $('#idacciones').val(object);
        let porciones = object.split('_');
        let parametros = {
            'idnodo': porciones[0],
            'valornodo': porciones[1],
            'tipo': porciones[2],
            'sitio': porciones[3],
            'idmodulo': porciones[4]
        }
        var object1 = $(this).children('.menuOpcion').text();
        $('#nombreElemento').val(object1);
        if (e.which == 3) {
            $.post("ajax/respuestas/ajax_validar_origen.php", parametros).done(function(response) {
                console.log(response);
                if (response == 22) {
                    $('#menuCapa2').css("top", e.pageY - 20);
                    $('#menuCapa2').css("left", e.pageX - 20);
                    $('#menuCapa2').show('fast');
                } else if (response == 23) {
                    $('#menuCapa').css("top", e.pageY - 20);
                    $('#menuCapa').css("left", e.pageX - 20);
                    $('#menuCapa').show('fast');
                } else if (response == 20) {
                    $('#menuCapa').css("top", e.pageY - 20);
                    $('#menuCapa').css("left", e.pageX - 20);
                    $('#menuCapa').show('fast');
                } else if (response == 21) {
                    $('#menuCapa3').css("top", e.pageY - 20);
                    $('#menuCapa3').css("left", e.pageX - 20);
                    $('#menuCapa3').show('fast');
                }
            });
        }
    });

    $("#menuCapa").mouseleave(function(e) {
        $('#menuCapa').hide('fast');
    });
    $("#menuCapa2").mouseleave(function(e) {
        $('#menuCapa2').hide('fast');
    });
    $("#menuCapa3").mouseleave(function(e) {
        $('#menuCapa3').hide('fast');
    });

    $('*[data-poload]').click(function() {
        var e = $(this);
        e.off('hover');
        $.get(e.data('poload'), function(d) {
            e.popover({ content: d }).popover('show');
        });
    });

    /*     $('#nombretema').keyup(function() {
            $(this).val($(this).val().toUpperCase());
            nombre = $(this).val();
            sitio = $('#sitio').val();

        }); */


});
const vistamenu = (sitio, modulo) => {
    let parametros = {
        'id_site': sitio,
        'idmodulo': modulo
    }
    $.post("ajax/respuestas/vistamenu.php", parametros).done(function(response) {
        $('#menuvista').empty().html(response);
    });
}
const validarnombre = (nombre, sitio, modulo) => {
    if (nombre.length > 2) {
        $('#result').html('Comprobando...');
        $.ajax({
            type: 'POST',
            url: 'ajax/respuestas/ajax_valida_nombretema.php',
            data: { 'nombre': nombre, 'sitio': sitio, 'modulo': modulo },
            success: function(data) {
                console.log(data);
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
}

const validarnombre2 = (nombremaster, nombre, sitio, modulo) => {
    console.log(nombremaster, nombre, sitio, modulo);
    if (nombre.length > 2) {
        $('#edit_result').html('Comprobando...');
        $.ajax({
            type: 'POST',
            url: 'ajax/respuestas/ajax_valida_nombretema.php',
            data: { 'nombre': nombre, 'nombremaster': nombremaster, 'sitio': sitio, 'modulo': modulo },
            success: function(data) {
                console.log(data);
                var contenido;
                if (data == 1) {
                    contenido = "<span class='Estilo3' style='color: #FD7D00!important; padding-left:0.3rem;' >El nombre ya existe. Intenta con otro.</span>";
                    $('#edit_is_valid').val(1);
                } else {
                    contenido = "<span class='Estilo3' style='padding-left:0.3rem;' >Nombre disponible.</span>"
                    $('#edit_is_valid').val(0);
                }
                $("#edit_result").html(contenido);
            }
        });
        return false;
    } else {
        $('#edit_result').html('');
    }
}
const editartitulo = (nombre, sitio) => {
    var input = $('<input />', {
        'type': 'text',
        'id': 'nombremenu',
        'name': 'nombremenu',
        'style': 'width:100px',
        'class': 'form-group form-group-sm my-0',
        'value': nombre
    });

    $('#editarnombre').css('display', 'none');
    $('.checkaceptar').css('display', 'inline');
    $('.titulomenu').replaceWith(input);
}

const checkaceptar = (event, nombre, modulo, sitio) => {
    event.preventDefault();
    let parametros = {
        'idmodulo': modulo,
        'nombre': nombre,
        'sitio': sitio
    }
    $.post("ajax/respuestas/ajax_actualizar_modulo.php", parametros).done(function(response) {
        if (response == 1) {
            window.location = "./respuestas.php?id_site=" + sitio + "&idmodulo=" + modulo;
        } else {
            alert('Error: No se puedo insertar el registro.')
            console.log(response);
        }
    });
}

const checkcancelar = (event, nombre) => {
    event.preventDefault();
    var span = $('<span />', {
        'class': 'titulomenu menutext px-2',
        text: nombre.toUpperCase()
    });

    $('#editarnombre').css('display', 'inline');
    $('.checkaceptar').css('display', 'none');
    $('#nombremenu').replaceWith(span);
}


const creartema = (event, nombre, sitio, modulo) => {
    event.preventDefault();
    if ($('#is_valid').val() == 1) {
        alert('El nombre ya existe, intenta con otro!.');
    } else {
        valor = $('#idacciones').val();
        var parametros;
        if (valor == 'nivel1') {
            parametros = {
                'nombretema': nombre,
                'sitio': sitio,
                'idmodulo': modulo
            }
        } else {
            let porciones = valor.split('_');
            parametros = {
                'nombretema': nombre,
                'origen': porciones[0],
                'valornodo': porciones[1],
                'tipo': porciones[2],
                'sitio': porciones[3],
                'idmodulo': modulo
            }
        }
        $.post("ajax/respuestas/ajax_insertar_tema.php", parametros).done(function(response) {
            window.location = "./respuestas.php?id_site=" + sitio + "&idmodulo=" + modulo;
        });
    }

}

const crearrespuesta = (event, cuerpo, sitio, modulo) => {
    event.preventDefault();
    valor = $('#idacciones').val();
    let porciones = valor.split('_');
    parametros = {
        'cuerpo': cuerpo,
        'idsitio': sitio,
        'origen': porciones[0],
        'idmodulo': modulo
    }
    $.post("ajax/respuestas/ajax_insertar_respuesta.php", parametros).done(function(response) {
        if (response == 1) {
            alert('Error: Una respuesta debe derivar de un tema');
        } else {
            window.location = "./respuestas.php?id_site=" + sitio + "&idmodulo=" + modulo;
        }
    });
}

const editarOpcion = () => {
    valor = $('#idacciones').val();
    let porciones = valor.split('_');
    let parametros = {
        'idnodo': porciones[0],
        'valornodo': porciones[1],
        'tipo': porciones[2],
        'sitio': porciones[3],
        'idmodulo': porciones[4]
    }
    console.log(parametros);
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
        'sitio': porciones[3],
        'idmodulo': porciones[4]
    }
    conf = confirm("¿Seguro desea eliminar " + $('#nombreElemento').val() + "?");
    if (conf) {
        $.post("ajax/respuestas/ajax_eliminar_opcion.php", parametros).done(function(response) {
            window.location = "./respuestas.php?id_site=" + porciones[3] + "&idmodulo=" + porciones[4];
            console.log(response);
        });
    }
}

const actualizarOpcion = (event, tipo, idnodo, valornodo, sitio, modulo) => {
    event.preventDefault();
    var parametros = {
        'cuerpo': $('#editcuerpo').val(),
        'nombre': $('#editnombre').val(),
        'idnodo': idnodo,
        'valornodo': valornodo,
        'tipo': tipo,
        'idsitio': sitio,
        'idmodulo': modulo
    }
    $.post("ajax/respuestas/ajax_update_opcion.php", parametros).done(function(response) {
        if (response == 1) {
            window.location = "./respuestas.php?id_site=" + sitio + "&idmodulo=" + modulo;
        }
    });

}