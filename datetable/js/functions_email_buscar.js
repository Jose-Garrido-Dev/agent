
function verPaginacionParam(page){

    var current_page = page;
    var email = $('input:radio[name=emailSelect]:checked').val();
    var check = $('input:checkbox[name=checkSearch]:checked').val();
    var search = $('#searchData').val()
    console.log(page);
    console.log(email);
    console.log(check);
    console.log(search);
    $.ajax({
        url:   './ajax/ajax_email_buscarparam.php',
        data:  {'check' : check, 'search': search, 'email': email, 'current_page': current_page  },
        type:  'POST',
        beforeSend: function (){
            $(".loader").fadeIn("slow");
        },
        success:  function (response) {
            console.log(response);
            $('#email').empty();
            $('#busqueda').empty();
            var array = eval(response);
            $('#busqueda').html(array[0]);
            $('#pagination').html(array[1]);
        },
        error: function() {},
        complete: function() {
            $(".loader").fadeOut("slow");
        }
    });
}

function verPaginacionDate(page){

    var current_page = page;
    var email = $('input:radio[name=emailSelect]:checked').val();
    var dateAParam = $('#dateA').val();
    var dateBParam = $('#dateB').val();
    $.ajax({
        url:   './ajax/ajax_email_buscarfecha.php',
        data:  {'email': email, 'current_page': current_page , 'dateAParam': dateAParam, 'dateBParam': dateBParam },
        type:  'POST',
        success:  function (response) {
            $('#email').empty();
            $('#busqueda').empty();
            var array = eval(response);
            $('#busqueda').html(array[0]);
            $('#pagination').html(array[1]);
        },
        error: function() {},
        complete: function() {}
    });
}

/*Trae email a la vista segun id*/
function viewEmailInbound(id,idagente){
    $.ajax({
        data:  {'idemail' : id, 'idagente' : idagente},
        url:   './ajax/ajax_view_email_inbound.php',
        dataType: 'html',
        type:  'post',
        beforeSend: function () {

        },
        success:  function (response) {
            $('#email').empty();
            $("#email").html(response);
        },
        error: function(xhr,resp2) {
            console.log(resp2);
        },
        complete: function() {

        }
    });

    return false;
}

function viewEmailOutbound(id){

    $.ajax({
        data:  {'idemail' : id},
        url:   './ajax/ajax_view_email_outbound.php',
        dataType: 'html',
        type:  'post',
        beforeSend: function () {

        },
        success:  function (response) {
            $('#email').empty();
            $('#email').html(response);
        },
        error: function(){},
        complete: function(dataq){

        }
    });
}

function listaContactos(){
    var idagente = '<?php echo $idagente; ?>';
    $.ajax({
            url: 'ajax/ajax_lista_contactos.php',
            type: 'post',
            dataType: 'html',
            data: {'idagente':idagente},
            success: function (data) {
                console.log(data)
                $("#paraEmail").html(data).selectpicker('refresh');
                $("#ccEmail").html(data).selectpicker('refresh');
                $("#ccoEmail").html(data).selectpicker('refresh');

            }
    });



}


function reenviarOut(idemail){
    window.open("email_outbound.php?idemail="+idemail+"&inb=out");
}

function reenviarInb(idemail){
    window.open("email_outbound.php?idemail="+idemail+"&inb=inb");
}