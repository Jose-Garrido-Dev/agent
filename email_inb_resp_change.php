<?php

include './user_status.php';
include './functions/testing.php';

include './fuentes.php';
$pagina = 'NUEVO EMAIL';
$sEjecutivo = $_SESSION['nombre'];
$idagente = $_SESSION['idagente'];
$sAnexo = $_SESSION['anexo'];
if (isset($_REQUEST['idemail'])) {
    $idemail = $_REQUEST['idemail'];
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>AGENTE OMEGA</title>
    <!-- Bootstrap -->
    <link href="./css/bootstrap.min.css" rel="stylesheet">
    <link href="./css/bootstrap-tagsinput-typeahead.css" rel="stylesheet" >
    <link href="./css/bootstrap-tagsinput.css" rel="stylesheet" >
    <link href="./css/theme_typehead.css" rel="stylesheet" >
    <link href="./css/font-awesome.min.css" rel="stylesheet" />
    <link href="./css/email_inb_resp.css" rel="stylesheet">
    <link href="./summernote/summernote.css" rel="stylesheet">
</head>
<?php
if ($idemail == '') {
    exit;
}
include("./config_sisma.php");
mysqli_select_db($link, 'sismareport');
/*------SELECCIONAR DATOS DEL CORREO------------------------------------------------------------*/
$texto = "SELECT correo_id, correo_subject, correo_date, correo_from, qname,id,correo_cc,correo_to,sitio,correo_body
          FROM sismareport.email_inbound 
          WHERE id=" . $idemail;

$result = mysqli_query($link, $texto);
$fila = mysqli_fetch_array($result);
$email_body = utf8_encode(base64_decode($fila["9"]));
$email_idchain = $fila["0"];
$email_subject = utf8_encode($fila["1"]);
$email_dateinb = $fila["2"];
$email_from = $fila["3"];
$email_qname = utf8_encode($fila["4"]);
$email_id = $fila["5"];
$email_cc = $fila["6"];
$email_to = $fila["7"];
$email_site = $fila["8"];
mysqli_free_result($result);

$email_attach = array();
/*-------SELECCIONAR ARCHIVOS ADJUNTOS-----------------------------------------*/
$texto = "SELECT ruta 
          FROM email_inbound_attach 
          WHERE correo_id=" . $email_id;

$result = mysqli_query($link, $texto);
while ($fila = mysqli_fetch_array($result)) {
    $ruta = $fila["0"];
    $rutacompleta = explode("/", $ruta);
    $cant = count($rutacompleta);
    $pos = strpos($rutacompleta[$cant - 1], '-');
    $nombrearchivo = substr($rutacompleta[$cant - 1], $pos + 1);

    $email_attach[] = '<a href="file_download.php?id_file=' . $ruta . '&nombre=' . $nombrearchivo . '" target="_blank">' . $nombrearchivo . '</a>';
}
mysqli_free_result($result);
/*-------GUARDAR ARCHIVOS ADJUNTOS PARA ENVIAR-----------------------------------------*/

$texto = "SELECT id,nombre 
          FROM sismareport.email_answer_attach 
          WHERE correoid_inb=" . $email_id;

$result = mysqli_query($link, $texto);
$atachados = array();
while ($fila = mysqli_fetch_array($result)) {

    $atachados[] = $fila;

}
mysqli_free_result($result);
/*-------------------------------------------------------------------------------*/
mysqli_select_db($link, $database);
/*-------SELECCIONA FIRMA DE CORREO----------------------------------------------------*/
$texto = "SELECT html_enviar 
          FROM sisma.signature 
          WHERE queue='" . $email_qname . "' AND site='" . $email_site . "'";
$result = mysqli_query($link, $texto);
$row = mysqli_fetch_array($result);
$firma_correo = $row[0];
mysqli_free_result($result);
/*-----------------------------------------------------------------------------------------*/
/*separa la fecha y la hora*/
$emaildateinb = explode(" ", $email_dateinb);
$emaildate = $emaildateinb[0];
$emailhour = $emaildateinb[1];
?>
<body>
   <style>
       .omg-pd-btn{
        padding: 18px;
       }
       .omg-pd{
        padding-top: 2px;
       }
       .btn-warning {
        background-color: #f28b3c;
        }
        .icon-color {
            color: #f28b3c;
            font-size: 22px;
        }
        
        .well {
            min-height: 20px;
            
            padding-left: 10px;
            padding-top: 10px;
            padding-right: 5px;
            padding-bottom: 5px;

            margin-bottom: 5px;
            background-color: #f5f5f5;
            border: 1px solid #e3e3e3;
            border-radius: 4px;
            -webkit-box-shadow: inset 0 1px 1px rgba(0,0,0,.05);
            box-shadow: inset 0 1px 1px rgba(0,0,0,.05);
        }

   </style>
    
     <div class="loader"></div>
<table width="100%" border="0" cellpadding="0" cellspacing="0" class="degradado31">
    <tr height="20">
        <td width="2%" height="41"></td>
        <td width="64%" align="left" valign="middle"><span class="Estilo2" valign="middle"><?php echo $pagina . ' COLA: ' . mb_strtoupper($email_qname); ?></span></td>
        <td width="13%">&nbsp;</td>
        <td width="21%">&nbsp;</td>
    </tr>
    <tr>
        <td height="8" valign="top" colspan="4"><img src="imagenes/linea.png" alt="linea" width="100%" height="8"/></td>
    </tr>
</table>
<br>
<div class="container">
    <div class="row">
        <div class="col-xs-12">
            <div class="row">
                <div class="col-xs-12">

                 

                  

                    <form method="post" enctype="multipart/form-data" class="form-horizontal" id="formSendEmail">
                       
                        <!-- <input name="email_adjunto" type="hidden" id="email_adjunto" value="<?php echo base64_encode($email_body); ?>"/> -->
                        <input name="idemail" type="hidden" id="idemail" value="<?php echo $idemail; ?>"/>
                        <input name="email_to" type="hidden" id="email_to" value="<?php echo $email_to; ?>" class="form-control"/>
                        <input name="queue" type="hidden" id="queue" value="<?php echo $email_qname; ?>"/>
                        <input name="site" type="hidden" id="site" value="<?php echo $email_site; ?>"/>
                        <input name="idagente" type="hidden" id="idagente" value="<?php echo $idagente; ?>"/>
                         <div class="form-group">

                            <div class="col-xs-12 well">
                                
                                <div class="col-xs-4">
                                     <div class="form-group">

                                        <label class="Estilo4">Código de Cliente: </label>
                                        <input type="text" value="" class="form-control" id="codcliente" name="codcliente" maxlength="10" >

                                       <div id="msg-error-codcliente"></div>
                                    </div>
                                </div>

                                <div class="col-xs-4 col-xs-offset-1">
                                    <div class="form-group">
                                        <label class="Estilo4">Número de Negocio: </label>
                                        <input type="text" value="" class="form-control" id="numnegocio" name="numnegocio" maxlength="10" >
                                          <div id="msg-error-numnegocio"></div>
                                    </div>

                                </div>
                               
                                <div class="col-xs-3 text-center omg-pd-btn">
                                     <input type="button" class="btn btn-warning" name="enviar" id="btnSendEmail" value="Enviar Correo">
                                </div>

                            </div>
                        </div>

                        <div class="form-group">
                            <label class="control-label col-sm-1 Estilo4" for="para">Para:</label>
                            <div class="col-sm-10">
                              <input type="text" value='<?PHP echo $email_from; ?>' class="form-control para"
                                           id="para" name="para" />
                            
                            </div>
                            <div class="col-sm-1 omg-pd">
                                <i data-toggle="modal" data-target="#modalParaEmail" class="glyphicon glyphicon-plus-sign icon-color"></i>
                            </div>
                        
                        </div>
                        
                            <div class="form-group">
                                <label class="control-label col-sm-1 Estilo4" for="cc">Cc:</label>
                                <div class="col-sm-10">
                                  <input type="text" value='<?PHP echo $email_cc; ?>' class="form-control"
                                               id="cc" name="cc" />
                                </div>
                                <div class="col-sm-1">
                                    
                                </div>
                            
                            </div>

                            <div class="form-group">
                                <label class="control-label col-sm-1 Estilo4" for="cco">Cco:</label>
                                <div class="col-sm-10">
                                  <input type="text" value='<?PHP echo $email_cco; ?>' class="form-control"
                                               id="cco" name="cco" />
                                </div>
                                <div class="col-sm-1">
                                    
                                </div>
                               
                            </div>

                            <div class="form-group">
                                <label class="control-label col-sm-1 Estilo4" for="asunto">Asunto:</label>
                                <div class="col-sm-10">
                                  <input type="text" value='<?PHP echo $email_subject; ?>' class="form-control" id="asunto" name="asunto" />
                                </div>
                              
                            </div>

                  
                        <!--Archivos Adjuntos-->
                        <br>
                        <div class="form-group">
                            <div class="col-xs-12">
                            <p>
                                <input type="file" id="multiFiles" name="files[]" multiple="multiple">
                                <input type="button" name="upload" class="btn-space" id="upload" value="Adjuntar">
                            </p>
                            </div>
                            <div id="filesname"></div>
                        </div>
                        <div class="row">
                            <div id="error"></div>
                            <div class="col-xs-12" id="content">
                                <?php
                                    foreach ($atachados as $value => $attach) {
                                        $del = 'rm' . $value;
                                        echo '<li style="list-style:none;" id="' . $del . '" class="omg-list"><strong style="color:#A4A4A4;">(' . $attach['nombre'] . ' <img src="imagenes/cerrarsesion.png"  width="15" height="15" onclick="deleteAttach(' . $idemail . ',' . $attach["id"] . ',\'' . $del . '\')" />) </strong>   </li> ';
                                    }
                                ?>
                            </div>
                        </div>
                </div>
            
            </div>
            <br>
            <div class="col-xs-12 col-xs-sommernote">
                <div id="summernote" name="summernote"><br><br><?php echo base64_decode($firma_correo); ?> <br>
                    
                    <table width="100%"  style="margin-left: 15px;">
                        <caption><p style="color:#C0C0C0; text-align: left;"><i>Mensaje en respuesta de: </i></p></caption>
                        
                        <tbody>
                            <tr>
                                <td style =" border-left: 2pt solid  rgb(192,192,192); text-align: left; padding-left: 5px;">
                                    
                                 <?php echo $email_body;?>
                                     
                                 </td>
                            </tr>
                        </tbody>
                    </table>
                  

                </div>
            </div>
            <br>
            <br>
            </form>
        </div>
    </div>
</div>


<!--Modal PARA-->
<div class="modal fade" id="modalParaEmail" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                <h4 class="modal-title" id="myModalLabel">Agregar Contacto</h4>
            </div>
            <div class="modal-body">
                <div class="row">
                    <div class="col-xs-12">
                        <form class="form-horizontal">
                            <div class="form-group">
                                <label class="col-xs-2 control-label">Nombres</label>
                                <div class="col-xs-10">
                                    <input type="text" class="form-control" id="addNombres">
                                </div>
                            </div>
                            <div class="form-group">
                                <label class="col-xs-2 control-label">Apellidos</label>
                                <div class="col-xs-10">
                                    <input type="text" class="form-control" id="addApellidos">
                                </div>
                            </div>
                            <div class="form-group">
                                <label class="col-xs-2 control-label">Correo</label>
                                <div class="col-xs-10">
                                    <input type="text" class="form-control" id="addCorreo">
                                </div>
                            </div>

                            <div class="form-group">
                                <div class="col-xs-12 text-right ">
                                    <button type="button" class="btn btn-danger" id="closeAddContact">Cerrar</button>
                                    <button type="button" class="btn btn-default" id="contactoAdd">Agregar Contacto</button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>





<script src="./js/jquery-3.3.1.min.js"></script>
<script src="./js/bootstrap.min.js"></script>
<script src="./summernote/summernote.js"></script>
<script src="./js/typeahead.bundle.min.js"></script>
<script src="./js/bootstrap-tagsinput.js"></script>

<script type="text/javascript">
  

    $(document).ready(function() {
       
        $(".loader").fadeOut("slow");
     
            
            input_tags_1();

          $("#btnSendEmail").click(function(){

         
            var send_type = 'answer';
            var body = $('#summernote').summernote('code');

           

            var site = '<?php echo $email_site; ?>';
            var idagente = '<?php echo $email_site; ?>';
            var idemail = '<?php echo $idemail; ?>';
            var numnegocio = $("#numnegocio").val();
            var codcliente = $("#codcliente").val();
            var para  = $("#para").val();
            var cc = $("#cc").val();
            var cco = $("#cco").val();
            var asunto = $("#asunto").val();
            var queue = '<?php echo $email_qname; ?>';
       
            $.ajax({
                    url: './ajax/ajax_sendemail.php',
                    type: 'POST',
                    dataType: 'json',
                    data: {'queue': queue,'body':body,'site': site, 'idagente': idagente, 'idemail': idemail, 'numnegocio':numnegocio,'para':para,'cc':cc,'cco':cco, 'asunto': asunto, 'codcliente':codcliente,'site':site, 'send_type':send_type} ,
                    beforeSend: function () {

                        $(".loader").fadeIn("slow");
                    },
                    success: function (data) {
                     
                        if(data[0] != '') {

                          
                            if(data[0].numnegocio) {
                                $("#numnegocio").css("border-color","#eb8218");
                                $('#msg-error-numnegocio').html('<small style="color:#eb8218;">*'+data[0].numnegocio+'</small>');
                             
                            }else {
                                $("#numnegocio").css("border-color","");
                                $('#msg-error-numnegocio').empty();
                            }

                            if(data[0].codcliente){
                                $("#codcliente").css("border-color","#eb8218");
                                $('#msg-error-codcliente').html('<small style="color:#eb8218;">*'+data[0].codcliente+'</small>');
                               
                            }else{
                                $("#codcliente").css("border-color","");
                                $('#msg-error-codcliente').empty();
                            }
                        }

                         if(data[1] != ''){

                           
                            $("#codcliente").css("border-color","");
                            $('#msg-error-codcliente').empty();
                            $("#numnegocio").css("border-color","");
                            $('#msg-error-numnegocio').empty();
                         }

                          if(data[2] != ''){
                            if(data[2].success = 'ok'){

                            $("#codcliente").css("border-color","");
                            $('#msg-error-codcliente').empty();
                            $("#numnegocio").css("border-color","");
                            $('#msg-error-numnegocio').empty();
                            window.opener.location.reload()
                            window.close();


                            }

                         }
                    },
                    error: function(data2, textStatus, errorThrown){
                        console.log('message=:' + data2 + ', text status=:' + textStatus + ', error thrown:=' + errorThrown);
                    },
                    complete: function() {
                        $(".loader").fadeOut("slow");
                    }
                });

            });


        $('.glyphicon-plus-sign').on('click', function() {
             var idagente = '<?php echo $idagente; ?>';
            $.ajax({
                url: './ajax/ajax_add_contact.php',
                dataType: 'html',
                type: 'POST',
                data: {'idagente':idagente},
                success: function (response) {
                   
                    $('#formAddContact').html(response);

                },
                error: function(data2, textStatus, errorThrown){
                    console.log('message=:' + data2 + ', text status=:' + textStatus + ', error thrown:=' + errorThrown);
                }
            });
        });
       

        
        $('#closeAddContact').on('click',function(){
            $('#formAddContact').empty();
            $('#modalParaEmail').modal('hide');
      
        });

    $('#contactoAdd').on('click',function() {
        var idagente = '<?php echo $idagente; ?>';
        var nombres = $('#addNombres').val();
        var apellidos = $('#addApellidos').val();

        var correo = $('#addCorreo').val();
        $.ajax({

            url: './ajax/ajax_save_contacto.php',
            data: {'nombres': nombres, 'apellidos': apellidos, 'correo': correo, 'idagente':idagente},
            type: 'POST',
            success: function (response) {
                if (response == 1) {

                    
                    $('#formAddContact').empty();
                  
                    $('#paraEmail').empty();
                    $('#ccEmail').empty();
                    $('#ccoEmail').empty();
                    $('#para').tagsinput('destroy');
                    $('#cc').tagsinput('destroy');
                    $('#cco').tagsinput('destroy');
                    input_tags_1();
                    $('#modalParaEmail').modal('hide');
                    

                }
            }

        })
    })
     

        
        $('#upload').on('click', function () {

            var form_data = '';
            var idemail = <?php echo $idemail; ?>;
            form_data = new FormData();
            
            var ins = document.getElementById('multiFiles').files.length;
            for (var x = 0; x < ins; x++) {
                form_data.append("files[]", document.getElementById('multiFiles').files[x]);
            }
            form_data.append('idemail', idemail);
            $.ajax({
                url: 'uploadfiles.php',
                cache: false,
                contentType: false,
                processData: false,
                data: form_data,
                type: 'post',
                success: function (response) {
                    $('#content').html(response);
                    $('#multiFiles').val('');
                },
                error: function(data2, textStatus, errorThrown){
                    console.log('message=:' + data2 + ', text status=:' + textStatus + ', error thrown:=' + errorThrown);
                }
            });
        });

        $('#summernote').summernote({

            /*tabsize: 2,*/
            height: 450,
            focus: true,
            toolbar: [
                ['style', ['style']],
                ['font', ['bold', 'italic', 'underline', 'clear']],
                ['fontname', ['fontname']],
                ['color', ['color']],
                ['para', ['ul', 'ol', 'paragraph']],
                ['height', ['height']],
                ['table', ['table']],
                ['insert', ['link', 'picture', 'hr']],
                ['fontsize', ['fontsize']],
                ['view', ['fullscreen','codeview']],
               
            ]
           
        });

       /*  $(".summernote").summernote({
            onpaste: function (e) {
                var bufferText = ((e.originalEvent || e).clipboardData || window.clipboardData).getData('Text');
                e.preventDefault();
                setTimeout(function () {
                    document.execCommand('insertText', false, bufferText);
                    $(this).parent().siblings('.summernote').destroy();
                }, 10);
            }
        });*/
    });

    </script>
    <script>
   
    function deleteAttach(idemail, idattach, del) {
        $.ajax({
            data: {'idemail': idemail, 'idattach': idattach},
            url: './delete_files.php',
            type: 'post',
            success: function (response) {
                if (response != 1) {
                    $('#error').html('No se ha podido adjuntar archivo');
                } else {
                    $("#" + del).remove();
                }
            },
            error: function(data2, textStatus, errorThrown){
                    console.log('message=:' + data2 + ', text status=:' + textStatus + ', error thrown:=' + errorThrown);
            }
        });
    }
    function adjuntartexto() {
        var variableJs = $('#summernote').summernote('code');
        document.getElementById("body").value = variableJs;
    }
</script>

<script>

    function getListCorreos() {

        var idagente = '<?php echo $idagente; ?>';
       return JSON.parse($.ajax({
                url:   'ajax/ajax_email_contacts.php',
                type: 'POST',
                dataType: 'json',
                async:false,
                data:{'idagente':idagente},
                success:  function (data) {
                    
                    return data;
                }

        }).responseText);
    }

    function input_tags_1() {

        var data = {};
        var data = getListCorreos();
       
        
        var correos = new Bloodhound({
        datumTokenizer: Bloodhound.tokenizers.obj.whitespace('name'),
        queryTokenizer: Bloodhound.tokenizers.whitespace,
            local: $.map(data, function (correo) {
                return {
                    name: correo
                };
            })
        });


        correos.initialize();
     

        $('#para').tagsinput({
            typeaheadjs: [{
                  minLength: 1,
                  highlight: true,
            },{
                minlength: 1,
                name: 'correos',
                displayKey: 'name',
                valueKey: 'name',
                source: correos.ttAdapter()
            }],
            trimValue: true,
            confirmKeys: [9,13, 32, 44]

        });

        $('#cc').tagsinput({
            typeaheadjs: [{
                  minLength: 1,
                  highlight: true,
            },{
                minlength: 1,
                name: 'correos',
                displayKey: 'name',
                valueKey: 'name',
                source: correos.ttAdapter()
            }],
            trimValue: true,
            confirmKeys: [9,13, 32, 44]
        });

       
        $('#cco').tagsinput({
            typeaheadjs: [{
                  minLength: 1,
                  highlight: true,
            },{
                minlength: 1,
                name: 'correos',
                displayKey: 'name',
                valueKey: 'name',
                source: correos.ttAdapter()
            }],
          
            trimValue: true,
            confirmKeys: [9,13, 32, 44]

        });
    }



  
</script>
</body>
</html>