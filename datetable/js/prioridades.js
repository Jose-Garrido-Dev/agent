$(document).ready(function() {
    $('#CMBsitios-enableFiltering-includeSelectAllOption').multiselect({
        enableClickableOptGroups: true,
        enableCollapsibleOptGroups: true,
        enableFiltering: false,
        includeSelectAllOption: true,
        maxHeight: 200,
        maxWidth: 500,
        dropUp: true
    });
    $('#todoslosagentes2').on('click', function() {
        if (!$('#todoslosagentes2').is(':checked')) {
            $('#CONTsitio').css('display', 'none');
        } else {
            $('#CONTsitio').css('display', 'block');
        }
    });
    /* HABILIDADES */
    $('input[type=checkbox].prior').change(function() {
        var this_nr = $(this).attr('id');
        let id = this_nr.split('_');
        $('#input' + id[1]).prop('disabled', !$(this).is(':checked'));
    });
    $('input[type=checkbox].prior').change();

    /* IDIOMAS */
    $('input[type=checkbox].prior-select').change(function() {
        var this_sl = $(this).attr('id');
        let id = this_sl.split('_');
        $('#select' + id[1]).prop('disabled', !$(this).is(':checked'));
    });
    $('input[type=checkbox].prior-select').change();

});
const seleccionTipo = (tipo, sitio) => {
    var parametros = {};
    if (!$('#todoslosagentes2').is(':checked')) {
        parametros = {
            'sitio': sitio,
            'tipo': tipo,
            'opc': '1'
        }
    } else {
        var sitios = $("#CMBsitios-enableFiltering-includeSelectAllOption :selected").map(function(i, el) {
            return $(el).val();
        }).get();
        parametros = {
            'sitio': sitios,
            'tipo': tipo,
            'opc': 'ALL'
        }
    }
    $.ajax({
        type: 'POST',
        url: 'ajax/prioridades/ajax_multiple.php',
        data: parametros,
        dataType: 'HTML',
        beforeSend: function() {
            $('#VistaTipo').empty();
        },
        success: function(response) {
            if (response != 'error22') {
                $('#VistaTipo').html(response);
                $('#CMBasignados-enableFiltering-includeSelectAllOption').multiselect({
                    enableClickableOptGroups: true,
                    enableCollapsibleOptGroups: true,
                    enableFiltering: true,
                    includeSelectAllOption: true,
                    maxHeight: 250,
                    maxWidth: 500,
                    dropUp: true
                });
            } else {
                $('#VistaTipo').append('<span style="color: grey" class="mt-4 Estilo4">Debes asignar sitios</span>');
            }
        }
    })
}

const asignacionMasiva = (event, idSitio) => {
    event.preventDefault();
    let tipo = $('#CMBtipo').val();

    var valorhabilidad = $('input[name="habilidades[]"]').map(function() {
        if (this.value > 0) {
            var this_nr = this.id;
            var id = this_nr.split('_');
            let nombre = $('#hid' + id[1]).attr('value');
            var data = {
                'valor': this.value,
                'nombre': nombre
            }
        }
        return data;
    }).get();

    $('select[name="idioma[]"] option:selected').map(function() {
        if (this.value > 0) {
            var this_nr = this.id;
            var id = this_nr.split('_');
            let nombre = $('#hidd' + id[1]).attr('value');
            var data = {
                'valor': this.value,
                'nombre': nombre
            }
            valorhabilidad.push(data);
        }
        return data;
    }).get();

    var asignados = $("#CMBasignados-enableFiltering-includeSelectAllOption :selected").map(function(i, el) {
        return $(el).val();
    }).get();

    var parametros = {};
    if ($('#todoslosagentes2').is(':checked')) {
        var sitios = $("#CMBsitios-enableFiltering-includeSelectAllOption :selected").map(function(i, el) {
            return $(el).val();
        }).get();
        var parametros = {
            'cambioMasivo': valorhabilidad,
            'sitios': sitios,
            'opc': 'ALL',
            'tipo': tipo,
            'asignados': asignados

        }
    } else {
        var parametros = {
            'cambioMasivo': valorhabilidad,
            'sitios': idSitio,
            'opc': 'ONE',
            'tipo': tipo,
            'asignados': asignados
        }
    }
    console.log(parametros);
    $.ajax({
        type: 'POST',
        data: parametros,
        url: 'ajax/prioridades/ajax_asignacionMasiva.php',
        success: function(response) {
            console.log(response);
            if (response == 1) {
                location.reload();
            }
        }
    });
}