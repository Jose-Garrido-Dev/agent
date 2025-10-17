$(document).ready(function() {

    parametros = {
        'sitio': $('#sitio').val(),
        'extension': $('#extension').val()
    }
    console.log(parametros);
    if ($('#tipo').val() == 1) {
        $.ajax({
            type: 'POST',
            url: 'ajax/did/ajax_fetch_editanexos.php',
            data: parametros,
            error: function(xhr, status, error) {
                console.log(status + "detail: " + error);
            },
            success: function(response) {
                $('#contenido_destino').html(response);
                $("#cmp_destino").select2();
                $('#div_enlaceSalida').empty();
            }
        });
    } else if ($('#tipo').val() == 2) {
        /* COLA */
        $.ajax({
            type: 'POST',
            url: 'ajax/did/ajax_fetch_editcolas.php',
            data: parametros,
            error: function(xhr, status, error) {
                console.log(status + "detail: " + error);
            },
            success: function(response) {
                $('#contenido_destino').html(response);
                $('#div_enlaceSalida').empty();
            }
        });
    } else if ($('#tipo').val() == 3) {
        /* IVR */
        $.ajax({
            type: 'POST',
            url: 'ajax/did/ajax_fetch_editivr.php',
            data: parametros,
            error: function(xhr, status, error) {
                console.log(status + "detail: " + error);
            },
            success: function(response) {
                $('#contenido_destino').html(response);
                $('#div_enlaceSalida').empty();
            }
        });
    } else if ($('#tipo').val() == 4) {
        /* NUMERO EXTERNO */
        var contenido = `<td width="62%" valign="middle"><input name="cmp_destino" type="text" class="Estilo4cmp" id="cmp_destino" size="12" maxlength="12" /></td>`;
        $('#contenido_destino').html(contenido);
        $.get('ajax/did/ajax_get_enlace.php', function(data2) {
            $('#div_enlaceSalida').html(data2);
        });
    }

    $('#didnum').keyup(function() {
        nombre = $(this).val();
        if (nombre.length > 2) {
            $('#result').html('Comprobando...');
            $.ajax({
                type: 'POST',
                url: 'ajax/did/ajax_valida_didnum.php',
                data: { 'didnum': nombre },
                success: function(data) {
                    let contenido;
                    if (data == 1) {
                        contenido = "<span class='Estilo3' style='color: #FD7D00!important; padding-left:0.3rem;' >El numero DID ya existe. Intenta con otro.</span>";
                        $('#is_valid').val(1);
                    } else {
                        contenido = "<span class='Estilo3' style='padding-left:0.3rem;' >DID disponible.</span>"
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
});

const Destino = () => {
    let valor = $('#tipo').val();
    let sitio = $('#sitio').val();
    /* ANEXO */
    if (valor == 1) {
        $.ajax({
            type: 'POST',
            url: 'ajax/did/ajax_fetch_anexos.php',
            data: { 'sitio': sitio },
            error: function(xhr, status, error) {
                console.log(status + "detail: " + error);
            },
            success: function(response) {
                $('#contenido_destino').html(response);
                $("#cmp_destino").select2();
                $('#div_enlaceSalida').empty();
            }
        });
    } else if (valor == 2) {
        /* COLA */
        $.ajax({
            type: 'POST',
            url: 'ajax/did/ajax_fetch_colas.php',
            data: { 'sitio': sitio },
            error: function(xhr, status, error) {
                console.log(status + "detail: " + error);
            },
            success: function(response) {
                $('#contenido_destino').html(response);
                $('#div_enlaceSalida').empty();
            }
        });
    } else if (valor == 3) {
        /* IVR */
        $.ajax({
            type: 'POST',
            url: 'ajax/did/ajax_fetch_ivr.php',
            data: { 'sitio': sitio },
            error: function(xhr, status, error) {
                console.log(status + "detail: " + error);
            },
            success: function(response) {
                $('#contenido_destino').html(response);
                $('#div_enlaceSalida').empty();
            }
        });
    } else if (valor == 4) {
        /* NUMERO EXTERNO */
        var contenido = `<td width="62%" valign="middle"><input name="cmp_destino" type="text" class="Estilo4cmp" id="cmp_destino" size="12" maxlength="12" /></td>`;
        $('#contenido_destino').html(contenido);
        $.get('ajax/did/ajax_get_enlace.php', function(data2) {
            $('#div_enlaceSalida').html(data2);
        });
    }
}

const UpdateDID = (event) => {
    event.preventDefault();
    let parametros = {
        'enlace_entrada': $('#enlace_entrada').val(),
        'didnum': $('#didnum').val(),
        'sitio': $('#sitio').val(),
        'tipo': $('#tipo').val(),
        'cmp_destino': $('#cmp_destino').val(),
        'enlace_salida': $('#enlace_salida').val(),
        'id': $('#id').val()
    }
    if ($('#is_valid').val() == 1) {
        alert('Intenta con otro DID numero');
    } else {
        $.ajax({
            type: 'POST',
            data: parametros,
            url: 'ajax/did/ajax_update_did.php',
            success: function(response) {
                if (response == 1) {
                    alert('Registro Actualizado');
                    location.reload();
                } else {
                    alert('Error al actualizar registro');
                }
            }
        });
    }
}