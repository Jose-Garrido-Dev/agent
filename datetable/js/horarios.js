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


    $(document).bind("contextmenu", function(e) {
        return false;
    });

    $(".horario_nn").on('click', function(e) {
        e.preventDefault();
    });

    $(".horario_nn").mousedown(function(e) {
        data = $(this).attr("data");
        //1: izquierda, 2: rueda, 3: derecho
        let porciones = data.split(',');
        let parametros = {
            'nombrecola': porciones[0],
            'sitio': porciones[1],
            'valor': porciones[2],
            'dia': porciones[3],
            'divpadre': porciones[4]
        }
        if (e.which == 3) {
            if ($('#copiar_nn').val()) {
                let status = $('#copiar_nn').val();
                let porciones2 = status.split('/');
                console.log(porciones2);
                if (porciones2[1] == 'true') {
                    $('#menuCapa2').css("top", e.pageY - 7);
                    $('#menuCapa2').css("left", e.pageX - 10);
                    $('#menuCapa2').show('fast');
                    $('#pegar_nn').val(data);
                } else {
                    $('#menuCapa').css("top", e.pageY - 7);
                    $('#menuCapa').css("left", e.pageX - 10);
                    $('#menuCapa').show('fast');
                    $('#copiar_nn').val(data);
                }
            } else {
                $('#menuCapa').css("top", e.pageY - 7);
                $('#menuCapa').css("left", e.pageX - 10);
                $('#menuCapa').show('fast');
                $('#copiar_nn').val(data);
            }
        }
    });

    $("#menuCapa").mouseleave(function(e) {
        $('#menuCapa').hide('fast');
    });
    $("#menuCapa2").mouseleave(function(e) {
        $('#menuCapa2').hide('fast');
    });

    $('.btn_copiar').on('click', function() {
        $('.tdpegar').css('display', 'block');
        $('.tdcopiar').css('display', 'none');

        $(this).parent().css('display', 'block');
        $(this).parent().addClass('animate__animated animate__pulse animate__infinite ');
        var id1 = $(this).attr('id');
        var id2 = id1.split('_');
        $('#pegar_' + id2[1]).parent().css('display', 'none');

        $('#cancelarCopia').css('display', 'inline-block');
        $('#thcopiar').empty().text('PEGAR...');
        $('#thcopiar').addClass('animate__animated animate__pulse animate__infinite ');
    });
    $('.pop').popover().click(function() {
        setTimeout(function() {
            $('.pop').popover('hide');
        }, 1600);
    });
    $('.paginate_button').click(function() {
        if ($('#copiar_mm').val()) {
            $('.tdpegar').css('display', 'block');
            $('.tdcopiar').css('display', 'none');
        } else {
            $('.tdpegar').css('display', 'none');
            $('.tdcopiar').css('display', 'block');
        }
        load_js_cm();
    });

});