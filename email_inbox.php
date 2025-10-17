<?php

include './user_status.php';
include './functions/testing.php';


?><!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
    <?php header("Content-type: text/html; charset=UTF-8"); ?>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <title>AGENTE OMEGA</title>

    <?php
    $sFecha2 = date ("d-m-Y");
    $pagina='BANDEJA DE ENTRADA OMEGA ';

    include './encabezado.php';
    include './fuentes.php';

    $sEjecutivo = $_SESSION['nombre'];
    $idagente = $_SESSION['idagente'];
    $sAnexo = $_SESSION['anexo'];
    $sitio=$_SESSION['site'];

    $current_page = isset($_GET['pagina']) ? $_GET['pagina'] : 1;

    ?>
    <link href="./css/bootstrap.min.css" rel="stylesheet">
    <link href="./css/email_inbox.css" rel="stylesheet">
    <link href="./css/font-awesome.min.css" rel="stylesheet">
    <link href="./css/toastr.min.css" rel="stylesheet">
    <style>
        .badge1 {
            position:relative;
        }
        .badge1[data-badge]:after {
            content:attr(data-badge);
            position:absolute;
            top:-30px;
            right:-3px;
            font-size:.9em;
            background:#f76816;
            color:white;
            width:25px;height:25px;
            text-align:center;
            line-height:24px;
            border-radius:50%;
            box-shadow:0 0 1px #333;
        }
    </style>
</head>
<body>
<div id="loader_page"></div>
<br>
<div class="container-fluid">
    <div class="row">
        <!-- left Side -->
        <div class="col-xs-6 ">
            <ul class="nav nav-tabs">
                <li class="active">
                    <a href="#inbox" data-toggle="tab">
                        <span class="glyphicon glyphicon-inbox"></span>
                        Bandeja de Entrada
                    </a>
                </li>
            </ul>
            <!-- Tab panes -->
            <div class="tab-content">
                <div class="tab-pane fade in active" id="inbox">
                    <div class="list-group">
                        <div id="content">

                            <div id="email_list"></div>
                            <div id="pagination"></div>

                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- Right Side -->
        <div class="col-xs-6 ">
            <div id="email_inbox"></div>
        </div>
    </div>
</div>
<input type="hidden" id="value_email" value="<?php echo $total_correos; ?>" onchange="charge_view_emails()">
<script src="./js/jquery-3.3.1.min.js"></script>
<script src="./js/bootstrap.min.js"></script>
<script src="./js/toastr.js"></script>

<script>

    $(document).ready(function(){

        emails_list(1,5);


    });
</script>

<script>

    function emails_list(page,rows_view) {

        $.ajax({
            url: './ajax/ajax_email_inbox.php',
            data: {'page': page, 'rows_view': rows_view},
            type: 'POST',
            success: function (response) {
            console.log(response);

                $.each(response.data, function (key, value) {
                        var email = '';
                        
                        // Determinar estilo basado en si el correo está leído o no
                        var emailClass = 'list-group-item';
                        var emailStyle = '';
                        
                        if (value["leido"] == '0') {
                            // Correo asignado al agente pero no leído - resaltado
                            emailClass += ' list-group-item-warning';
                            emailStyle = ' style="font-weight: bold; background-color: #fff3cd; border-left: 4px solid #ffc107;"';
                        }
                        
                        // Agregar estilo para conversaciones con respuestas
                        var threadStyle = '';
                        var threadIcon = '';
                        if (value["es_thread"] && value["total_respuestas"] > 0) {
                            threadStyle = ' style="border-left: 3px solid #FF860B; margin-bottom: 2px;"';
                            threadIcon = '<span class="label label-primary" style="margin-right: 5px;"><i class="fa fa-comments"></i> ' + value["total_respuestas"] + '</span>';
                        }
                        
                     email += '<a href="#" class="' + emailClass + '" onclick="viewEmail(' +value["id"]+ '); return false;"' + emailStyle + threadStyle + '>' +
                        '<div class="row">' +
                        '<div class="col-xs-12">' +
                        '<span class="label label-default Estilo4 pull-right">' +
                        'COLA: '+value["qname"]+' | SITIO: '+value["nombre_sitio"]+'' +
                        '</span>' +
                        '</div>' +
                        '</div>' +
                        '<div class="row">' +
                        '<div class="col-xs-11">' +
                        threadIcon +
                        '<h3 class="Estilo8"> '+value["correo_from"]+' </h3>' +
                        '</div>';

                        if(value["attach"]){

                         email += '<div class="col-xs-1 text-right">' +
                                  '<span class="glyphicon glyphicon-paperclip"></span>' +
                                  '</div></div>';

                        } else {

                            email += '<div class="col-xs-1 text-right"></div></div>';
                        }


                        email += '<div class="row">' +
                            '<div class="col-xs-6 Estilo4" >';
                        
                        // Mostrar asunto con indicadores de conversación
                        if (value["es_thread"] && value["total_respuestas"] > 0) {
                            email += '<i class="fa fa-reply" style="color: #007bff; margin-right: 3px;"></i>';
                            if (value["ultima_respuesta"]) {
                                // Mostrar el asunto y la info de última respuesta
                                email += stringCut(value["correo_subject"]) + 
                                         ' <small style="color: #666;">(Última: ' + 
                                         value["ultima_respuesta"]["fecha"] + ' ' + 
                                         value["ultima_respuesta"]["hora"] + ')</small>';
                            } else {
                                email += stringCut(value["correo_subject"]);
                            }
                        } else if (value["es_respuesta_huerfana"]) {
                            email += '<i class="fa fa-share" style="color: #ffc107; margin-right: 3px;"></i>Re: ' + stringCut(value["correo_subject"]);
                        } else {
                            email += stringCut(value["correo_subject"]);
                        }
                        
                        email += '</div>' +
                            '<div class="col-xs-6 text-right">' +
                            '<span class="Estilo4 ">' +
                            '<span class="glyphicon glyphicon-calendar" aria-hidden="true"></span> '+value["fecha"]+' | <span class="glyphicon glyphicon-time" aria-hidden="true"></span>'+ value["hora"] +'' +
                            '</span>' +
                            '</div>' +
                            '</div>' +

                            '<div class="row"></div>' +
                            '</a>';

                        $('#email_list').append(email);

                });
                        var pagination = '<nav aria-label="..."> <ul class="pagination pull-right">';

                        if (response.previous_page) {
                            pagination += '<li><a href="#" aria-label="Previous" onclick="pageNum(event,' + response.previous_page + ');return false;">Anterior</a></li>';
                        }else {
                            pagination += '<li class="disabled"><a href="#">Anterior</span></a></li>';
                        }

                        if(response.first != 1) {
                            pagination += '<li><a href="#" onclick="pageNum(event,1);return false;">1</a></li>';
                            pagination += '<li class="disabled"><a href="#">...</a></li>';
                        }
                        for (i = response.first ; i <= response.last; i++) {
                            if(page == i){
                                pagination += '<li class="active"><a href="#" onclick="pageNum(event,'+i+');return false;">' + i + '</a></li>';
                            }else{
                                pagination += '<li class="page-item"><a href="#" onclick="pageNum(event,'+i+');return false;">' + i + '</a></li>';
                            }
                        }
                        if(response.last != response.pages) {
                                pagination += '<li class="disabled"><a href="#">...</a></li>';
                                pagination += '<li><a href="#" onclick="pageNum(event,'+response.pages+');return false;">'+response.pages+'</a></li>';
                        }
                        if (response.next_page) {
                                pagination += '<li><a href="#" onclick="pageNum(event,'+ response.next_page +');return false;">Siguiente</a></li>';
                        } else {
                                pagination += '<li class="disabled"><a href="#">Siguiente</a></li>';
                        }


                        pagination += '</nav> </ul>';

                        $('#pagination').append(pagination);
            }
        });
    }

    function pageNum(event,page){

        $('#email_list').empty();
        $('#pagination').empty();

        emails_list(page,5);
    }

    function stringCut(string){

        if(string.length > 90){
            console.log(string);
             string = string.substring(0,90);
             string += '...';
             return string;
        }else{

            return string;
        }
    }

    function test(){

        alert(works);
    }

</script>
<script>
    function refresh() {
        location.reload();
    }

    function viewEmail(id){
        
        // Primero marcar el correo como leído
        $.ajax({
            data: {'idemail': id},
            url: 'ajax/ajax_email_mark_read.php',
            dataType: 'json',
            type: 'post',
            success: function(markReadResponse) {
                console.log('Correo marcado como leído:', markReadResponse);
                
                // Si se marcó como leído exitosamente, actualizar la apariencia visual
                if (markReadResponse.success && markReadResponse.affected_rows > 0) {
                    // Encontrar el elemento del correo y remover el resaltado
                    var $emailElement = $('a[onclick*="viewEmail(' + id + ')"]');
                    $emailElement.removeClass('list-group-item-warning');
                    $emailElement.removeAttr('style');
                    $emailElement.css('font-weight', 'normal');
                    $emailElement.css('background-color', '');
                    $emailElement.css('border-left', '');
                }
            },
            error: function() {
                console.log('Error al marcar correo como leído');
            }
        });
        
        // Luego mostrar el contenido del correo
        $.ajax({
    
            data:  {'idemail' : id},
            url:   'ajax/ajax_email_inbox_view.php',
            dataType: 'html',
            type:  'post',
            beforeSend: function () {
                $("#loader").show();
            },
            success:  function (response) {
                $('#email_inbox').empty();
                $("#email_inbox").html(response);
            },
            error: function() {},
            complete: function() {
                $("#loader").hide();
            }
        });
    }
    function encolaCorreo(id,sitio,qname){
        $.ajax({
            data:  {'idemail' : id, 'sitio' : sitio, 'qname' : qname},
            url:   'ajax/ajax_email_inbox_pendientecola.php',
            type:  'post',

            beforeSend: function () {
                $('#loader_page').addClass("loader");
            },
            success:  function (response) {
                if (response == 1){
                    window.open('./email_inb.php','_blank');
                    setTimeout ("refresh()", 1000);
                }
                else if(response == 0) {
                    toastr.error('El correo ya fue agregado a la cola por otro ejecutivo','OMEGA',{timeOut: 3000, positionClass: "toast-top-right" });
                    setTimeout ("refresh()", 3000);
                }
            },
            error: function(xhr,response2) {
                console.log(response2);
            },
            complete: function() {
                $('#loader_page').removeClass("loader");
            }
        });
    }
    function eliminarCorreo(id,motivo){
        $.ajax({
            data:  {'idemail' : id,
					'motivo' : motivo},
            url:   'ajax/ajax_email_inbox_eliminarcorreo.php',
            type:  'post',
            success:  function (response) {
                if (response == 1){
                    location.href ="./email_inbox.php";
                }else {
                    toastr.error('El correo seleccionado ya fue gestionado por otro ejecutivo');
                }
            },
            error: function(xhr,response2) {
                console.log(response2);
            }
        });
    }

    function mostraropciones(id,existemotivo) {
		if (existemotivo==1) {
			$('#eliminarcorreo').hide();
			$('#motivoeliminarcorreo').show();
		} else {
			eliminarCorreo(id,'SIN MOTIVO');
		}
    }

    function imprimirCorreo(idemail){

        var nombreAgente = '<?php echo $sEjecutivo; ?>';

        window.open("email_print.php?idemail="+idemail+"&ejecutivo="+nombreAgente+"");

    }




</script>

</body>
</html>