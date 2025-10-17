$(document).ready(function() {
    var sitio = $('#input_sitio').val();
    $.ajax({
        type: 'GET',
        data: { 'id_site': sitio },
        url: 'config_izq_menu.php',
        dataType: 'json',
        error: function(xhr, status, error) {
            console.log(status + "detail: " + error);
        },
        success: function(response) {
            $('#nodo_general').html(response.general);
            $('#nodo_correos').html(response.correos);
            $('#nodo_multicontacto').html(response.multicontacto);
            $('#nodo_presencial').html(response.presencial);
        }
    })

    if ($('.nodo_general_cerrado').length > 0) {
        console.log('cerrado G');
        $('.general').css('display', 'none');
        $('#nodo_general').addClass('nodo_general_cerrado');
        $('#icon_general').addClass('fa-angle-right');
        $('#icon_general').removeClass('fa-angle-down');
    }
    if ($('.nodo_correos_cerrado').length > 0) {
        console.log('cerrado C');
        $('.correos').css('display', 'none');
        $('#nodo_correos').addClass('nodo_correos_cerrado');
        $('#icon_correos').addClass('fa-angle-right');
        $('#icon_correos').removeClass('fa-angle-down');
    }
    /* if ($('.nodo_presencial_cerrado').length > 0) {
        $('.presencial').css('display', 'none');
        $('#nodo_presencial').addClass('nodo_presencial_cerrado');
        $('#icon_presencial').addClass('fa-angle-right');
        $('#icon_presencial').removeClass('fa-angle-down');
    }
    if ($('.nodo_multicontacto_cerrado').length > 0) {
        $('.multicontacto').css('display', 'none');
        $('#nodo_multicontacto').addClass('nodo_multicontacto_cerrado');
        $('#icon_multicontacto').addClass('fa-angle-right');
        $('#icon_multicontacto').removeClass('fa-angle-down');
    } */
});

const nodo = (param1) => {
    if (param1 == 'general') {
        if ($('.nodo_general_cerrado').length > 0) {
            $('.general').css('display', 'flex');
            $('#nodo_general').removeClass('nodo_general_cerrado');
            $('#icon_general').removeClass('fa-angle-right');
            $('#icon_general').addClass('fa-angle-down');
        } else {
            $('.general').css('display', 'none');
            $('#nodo_general').addClass('nodo_general_cerrado');
            $('#icon_general').addClass('fa-angle-right');
            $('#icon_general').removeClass('fa-angle-down');
        }
    } else if (param1 == 'correos') {
        if ($('.nodo_correos_cerrado').length > 0) {
            $('.correos').css('display', 'flex');
            $('#nodo_correos').removeClass('nodo_correos_cerrado');
            $('#icon_correos').removeClass('fa-angle-right');
            $('#icon_correos').addClass('fa-angle-down');
        } else {
            $('.correos').css('display', 'none');
            $('#nodo_correos').addClass('nodo_correos_cerrado');
            $('#icon_correos').addClass('fa-angle-right');
            $('#icon_correos').removeClass('fa-angle-down');
        }
    } else if (param1 == 'presencial') {
        if ($('.nodo_presencial_cerrado').length > 0) {
            $('.presencial').css('display', 'flex');
            $('#nodo_presencial').removeClass('nodo_presencial_cerrado');
            $('#icon_presencial').removeClass('fa-angle-right');
            $('#icon_presencial').addClass('fa-angle-down');
        } else {
            $('.presencial').css('display', 'none');
            $('#nodo_presencial').addClass('nodo_presencial_cerrado');
            $('#icon_presencial').addClass('fa-angle-right');
            $('#icon_presencial').removeClass('fa-angle-down');
        }
    } else if (param1 == 'multicontacto') {
        if ($('.nodo_multicontacto_cerrado').length > 0) {
            $('.multicontacto').css('display', 'flex');
            $('#nodo_multicontacto').removeClass('nodo_multicontacto_cerrado');
            $('#icon_multicontacto').removeClass('fa-angle-right');
            $('#icon_multicontacto').addClass('fa-angle-down');
        } else {
            $('.multicontacto').css('display', 'none');
            $('#nodo_multicontacto').addClass('nodo_multicontacto_cerrado');
            $('#icon_multicontacto').addClass('fa-angle-right');
            $('#icon_multicontacto').removeClass('fa-angle-down');
        }
    }
    var general = false;
    var correo = false;
    var presencial = false;
    var multicontacto = false;

    if ($('.nodo_general_cerrado').length > 0) {
        general = false;
    } else {
        general = true;
    }
    if ($('.nodo_correos_cerrado').length > 0) {
        correo = false;
    } else {
        correo = true;
    }
    if ($('.nodo_presencial_cerrado').length > 0) {
        presencial = false;
    } else {
        presencial = false;
    }
    if ($('.nodo_multicontacto_cerrado').length > 0) {
        multicontacto = false;
    } else {
        multicontacto = false;
    }
    let parametros = {
        'general': general,
        'correo': correo,
        'presencial': presencial,
        'multicontacto': multicontacto
    }
    $.post("ajax/setcookiemenu.php", parametros).done(function(response) {
        console.log(response);
    });
}