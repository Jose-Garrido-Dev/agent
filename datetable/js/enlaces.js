function cleanChar(str, char) {
    while (true) {
        var result_1 = str.replace(char, '');
        if (result_1 === str) {
            break;
        }
        str = result_1;
    }
    return str;
}

const añadirHabilidad = (ipenlace) => {
    let nuevoid = cleanChar(ipenlace, '.');
    let porciones = ipenlace.split('_');
    let id = porciones[0];
    let nombre = porciones[1];
    if ($('#ipAddress').val()) {
        if ($(`#${nuevoid}`).length > 0) {
            alert(`La IP ingresada "${nombre}" ya existe`);
        } else {
            var contenedor = `
            <div align="left" class="motivo" id="${nuevoid}">
            <span class="Estilo4">${nombre}</span>
            <img src="imagenes/eliminar.png" class="imgEliminar" width="16" height="16" border="0" onclick="eliminarHabilidad('${nuevoid}')">
            <input type="hidden" name="iplocales[]" value="${nombre}">
            </div>`;
            $('#contenedor_habilidad').append(contenedor);
            $('#ipAddress').val('');
            $('#validate_ip').html('');
        }
    }
}
const opcionEliminar = (nombre, id) => {
    $('#mjs_eliminar').html(`¿Deseas eliminar el \n enlace <b>${nombre}<b> ?`);
    $('#idenlace2').val(id);
}

const eliminarHabilidad = (ipenlace) => {
    console.log(ipenlace);
    $(`#${ipenlace}`).remove();
}

const insertarEnlace = (event) => {
    event.preventDefault();
    ip = $('input[name="iplocales[]"]').map(function() {
        return this.value;
    }).get();
    let parametros = {
        'nombre': $('#nombre').val(),
        'iplocales': ip,
        'port': $('#port').val(),
        'ipSIP': $('#ipSIP').val(),
        'cmp_tipoSIP': $('#cmp_tipoSIP').val(),
        'cmp_VOIDIP': $('#cmp_VOIDIP').val(),
        'cmp_nat': $('#cmp_nat').val(),
        'cmp_sitios': $('#cmp_sitios').val(),
        'insecure': $('#insecure').val()
    };
    $.post("ajax/ajax_insertar_enlace.php", parametros).done(function(response) {
        if (response == 1) {
            window.location = "./enlaces.php";
        }
    });
}

const buscarenlace = (id) => {
    let parametros = {
        'id': id
    }
    $.post("ajax/ajax_fetch_enlace.php", parametros).done(function(response) {
        $("#formulario_editarenlace").html(response);
        $('[ip-mask]').ipAddress();
    });
}

const editarenlace = (event) => {
    event.preventDefault();
    id = $('#idenlace').val();
    ip = $('input[name="iplocales[]"]').map(function() {
        return this.value;
    }).get();
    let parametros = {
        'id': id,
        'nombre': $('#nombre').val(),
        'iplocales': ip,
        'port': $('#port').val(),
        'ipSIP': $('#ipSIP').val(),
        'cmp_tipoSIP': $('#cmp_tipoSIP').val(),
        'cmp_VOIDIP': $('#cmp_VOIDIP').val(),
        'cmp_nat': $('#cmp_nat').val(),
        'cmp_sitios': $('#cmp_sitios').val(),
        'insecure': $('#insecure').val()
    };
    console.log(parametros);
    $.ajax({
        type: 'POST',
        data: parametros,
        url: "ajax/ajax_update_enlace.php",
        error: function(xhr, status, error) {
            console.log(status + "detail: " + error);
        },
        beforeSend: function() {
            console.log('enviando...');
        },
        success: function(response) {
            console.log(response);
            if (response == 1) {
                location.reload();
            }
        }
    });
}

const eliminarenlace = (id) => {
    $.ajax({
        type: 'POST',
        data: { 'id': id },
        url: 'ajax/ajax_eliminar_enlace.php',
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

    (function() {
        'use strict';
        window.addEventListener('load', function() {
            // Fetch all the forms we want to apply custom Bootstrap validation styles to
            var forms = document.getElementsByClassName('needs-validation');
            // Loop over them and prevent submission
            var validation = Array.prototype.filter.call(forms, function(form) {
                form.addEventListener('submit', function(event) {
                    if (form.checkValidity() === false) {
                        event.preventDefault();
                        event.stopPropagation();
                    }
                    form.classList.add('was-validated');
                }, false);
            });
        }, false);
    })();

    $('[ip-mask]').ipAddress();

    var pattern = /\b(25[0-5]|2[0-4][0-9]|[01]?[0-9][0-9]?)\.(25[0-5]|2[0-4][0-9]|[01]?[0-9][0-9]?)\.(25[0-5]|2[0-4][0-9]|[01]?[0-9][0-9]?)\.(25[0-5]|2[0-4][0-9]|[01]?[0-9][0-9]?)\b/;
    x = 46;
    $('input[type="text"].ipAddress').keypress(function(e) {
        if (e.which != 8 && e.which != 0 && e.which != x && (e.which < 48 || e.which > 57)) {
            return false;
        }
    }).keyup(function() {
        var this1 = $(this);
        let id = $(this).attr('id');
        if ($(this).val().length > 2) {
            if (!pattern.test(this1.val())) {
                if (id == 'ipSIP') {
                    $('#validate_ip2').css('color', '#666666');
                    $('#validate_ip2').html(`<i title="IP no valida" class="fas fa-times-circle fa-lg"></i>`);
                } else {
                    $('#validate_ip').css('color', '#666666');
                    $('#validate_ip').html(`<i title="IP no valida" class="fas fa-times-circle fa-lg"></i>`);
                    $('#btn_validIP').attr('disabled', 'disabled')
                }
                while (this1.val().indexOf("..") !== -1) {
                    this1.val(this1.val().replace('..', '.'));
                }
                x = 46;
            } else {
                x = 0;
                var lastChar = this1.val().substr(this1.val().length - 1);
                if (lastChar == '.') {
                    this1.val(this1.val().slice(0, -1));
                }
                var ip = this1.val().split('.');
                if (ip.length == 4) {
                    if (id == 'ipSIP') {
                        $('#validate_ip2').css('color', '#FD7D00');
                        $('#validate_ip2').html(`<i title="IP valida" class="fas fa-check-circle fa-lg"></i>`);
                    } else {
                        $('#validate_ip').css('color', '#FD7D00');
                        $('#validate_ip').html(`<i title="IP valida" class="fas fa-check-circle fa-lg"></i>`);
                        $('#btn_validIP').removeAttr('disabled');
                    }

                }
            }
        } else {
            $('#validate_ip').html('');
        }
    });

    $('#modal_editarenlace').on('hidden.bs.modal', function() {
        $('#formulario_editarenlace').empty();
    });

});