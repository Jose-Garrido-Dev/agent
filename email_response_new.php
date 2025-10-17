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
    <link href="./assets/bootstrap-4.1.3/css/bootstrap.min.css" rel="stylesheet">
    <link href="./css/font-awesome.min.css" rel="stylesheet" />
    <link href="./css/email_inb_resp.css" rel="stylesheet">
    <script src="./tinymce/tinymce.min.js"></script>
</head>
<?php
if ($idemail == '') {
    exit;
}
include("./config_sisma.php");
mysqli_select_db($link, $db_report);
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
mysqli_select_db($database, $link);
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
    <div class="container">
        <div class="row mt-2">
            <div class="col">
                <div class="jumbotron ">
                    <div class="container">
                        <div class="row">
                            <div class="col-sm-10">
                                <form method="post" enctype="multipart/form-data" id="formSendEmail>
                                    <input name="idemail" type="hidden" id="idemail" value="<?php echo $idemail; ?>"/>
                                    <input name="email_to" type="hidden" id="email_to" value="<?php echo $email_to; ?>" class="form-control"/>
                                    <input name="queue" type="hidden" id="queue" value="<?php echo $email_qname; ?>"/>
                                    <input name="site" type="hidden" id="site" value="<?php echo $email_site; ?>"/>
                                    <input name="idagente" type="hidden" id="idagente" value="<?php echo $idagente; ?>"/>
                                    <div class="form-group row">
                                        <label for="inputEmail3" class="col-sm-1 col-form-label Estilo4"><b class="Estilo4">Para</b> </label>
                                        <div class="col-sm-11">
                                            <input type="text" class="form-control"  id="para" name="para"  value='<?PHP echo $email_from; ?>'/>

                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <label for="inputPassword3" class="col-sm-1 col-form-label"><b class="Estilo4">Cc</b> </label>
                                        <div class="col-sm-11">
                                            <input type="text" class="form-control"  id="cc" name="cc" value='<?PHP echo $email_cc; ?>' placeholder="">
                                            <div id="msg-error-cc"></div>
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <label for="inputPassword3" class="col-sm-1 col-form-label Estilo4"><b class="Estilo4">Cco</b> </label>
                                        <div class="col-sm-11">
                                            <input type="text" class="form-control" id="cco" name="cco" value='<?PHP echo $email_cco; ?>' placeholder="">
                                            <div id="msg-error-cco"></div>
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <label for="inputPassword3" class="col-sm-1 col-form-label Estilo4"><b class="Estilo4">Asunto</b> </label>
                                        <div class="col-sm-11">
                                            <input type="text" class="form-control" id="asunto" name="asunto" value='<?PHP echo $email_subject; ?>' placeholder="">
                                            <div id="msg-error-subject"></div>
                                        </div>
                                    </div>
                            </div>

                            <div class="col-sm-2 align-self-center">
                               <button type="button" class="btn btn-primary btn-sm btn-block" name="enviar" id="btnSendEmail" >Enviar </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col">
                <input type="text" class="form-control"  id="codcliente" name="codcliente" maxlength="10" placeholder="Código de Cliente">
                <div id="msg-error-codcliente"></div>
            </div>
            <div class="col">
                <input type="text" class="form-control" id="numnegocio" name="numnegocio" maxlength="10" placeholder="Número de Negocio">
                <div id="msg-error-numnegocio"></div>
            </div>
        </div>

        <div class="row mt-4 mb-2">
            <div class="col-sm-2">
                <div class="fileUpload btn btn-primary">
                    <span>Adjuntar Archivos</span> <i class="fa fa-paperclip" aria-hidden="true"></i>
                    <input type="file" id="multiFiles" name="files[]" multiple="multiple" class="upload" />
                </div>
            </div>
            <div class="col-sm-10">
                <div id="filesname"></div>
                <div id="preview_files"></div>
            </div>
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

        <div class="row mt-4">
            <div class="col">
                <textarea id="tinymce" class="tiny" name="tinymce"><br><br><?php echo base64_decode($firma_correo); ?> <br>

                    <table width="100%"  style="margin-left: 15px;">
                        <caption><p style="color:#C0C0C0; text-align: left;"><i>El <?php echo $email_dateinb ?>, <?php echo $email_from ?> escribió:  </i></p></caption>

                        <tbody>
                            <tr>
                                <td style =" border-left: 2pt solid  rgb(192,192,192); text-align: left; padding-left: 5px;">

								<?php 
								$body_reemplazo=str_replace('<![if !supportLists]>',' ',$email_body);
								$body_reemplazo=str_replace('<![endif]>',' ',$body_reemplazo);
								
								echo $body_reemplazo;?>
                                 </td>
                            </tr>
                        </tbody>
                    </table>
                </textarea>
            </div>
        </div>


        </form>
    </div>



    <div class="modal fade" id="modalAddContact" tabindex="-1" role="dialog" aria-labelledby="addContact">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                    <h4 class="modal-title" id="addContact">Agregar Contacto</h4>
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
                                    <label class="col-xs-2 control-label"></label>
                                    <div class="col-xs-10">
                                        <div id="errors"></div>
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
<script src="./assets/bootstrap-4.1.3/js/bootstrap.min.js"></script>





<script type="text/javascript">


    $(document).ready(function() {

        $(".loader").fadeOut("slow");




        tinymce.init({
            selector: "#tinymce",
            theme: 'modern',
            language: 'es',
            convert_urls: false,
            table_grid: false,
            table_appearance_options: false,
            forced_root_block : false,
            force_br_newlines : true,
            force_p_newlines : false,
            paste_data_images: true,
            images_upload_handler: function (blobInfo, success, failure) {
                success("data:" + blobInfo.blob().type + ";base64," + blobInfo.base64());
            },
            valid_elements : '*[*]',
            fullpage_default_encoding: "UTF-8",
            images_dataimg_filter: function(img) {
                return img.hasAttribute('internal-blob');
            },

            apply_source_formatting : false,                //added option
            verify_html : false,
            autoresize_min_height: 350,
            autoresize_max_height: 400,
            insertdatetime_formats: ["%d-%m-%Y", "%I:%M:%S %p"],
            nonbreaking_force_tab: true,
            imageupload_url: '/var/www/html/agent/tinymce/plugins/imageupload/',
            paste_enable_default_filters: false,
            browser_spellcheck : true,
            branding: false,
            plugins: [
                "advlist nonbreaking autolink autoresize lists charmap preview searchreplace code fullscreen insertdatetime powerpaste textcolor colorpicker table uploadimage"
            ],
            toolbar: '  undo redo  styleselect uploadimage | bold italic underline | fontselect  fontsizeselect | forecolor backcolor | alignleft aligncenter alignright alignjustify link image | numlist bullist outdent indent  | table |  searchreplace|   fullscreen ',

            font_formats:'Andale Mono=andale mono,times;Arial=arial,helvetica,sans-serif;Arial Black=arial black,avant garde;Book Antiqua=book antiqua,palatino;Comic Sans MS=comic sans ms,sans-serif;Courier New=courier new,courier;Georgia=georgia,palatino;Helvetica=helvetica;Impact=impact,chicago;Symbol=symbol;Tahoma=tahoma,arial,helvetica,sans-serif;Terminal=terminal,monaco;Times New Roman=times new roman,times;Trebuchet MS=trebuchet ms,geneva;Verdana=verdana',

            fontsize_formats: '8pt 10pt 12pt 14pt 18pt 24pt 36pt',
            // paste_retain_style_properties : "all",
            // paste_strip_class_attributes : "none",
            style_formats: [
                {
                    title: 'Image Left',
                    selector: 'img',
                    styles: {
                        'float': 'left',
                        'margin': '0 10px 0 10px'
                    }
                },
                {
                    title: 'Image Right',
                    selector: 'img',
                    styles: {
                        'float': 'right',
                        'margin': '0 0 10px 10px'
                    }
                }
            ],
            style_formats_merge: true,
            menubar:false,
            statusbar: true,

        });




        $("#btnSendEmail").click(function(){


            var send_type = 'answer';
            var body = tinyMCE.activeEditor.getContent();


            var site = '<?php echo $email_site; ?>';
            var idagente = '<?php echo $idagente; ?>';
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


                    if(data.success == 'ok') {

                        $("#codcliente").css("border-color", "");
                        $('#msg-error-codcliente').empty();

                        $("#cc").css("border-color", "");
                        $('#msg-error-cc').empty();

                        $("#cco").css("border-color", "");
                        $('#msg-error-cco').empty();

                        $("#asunto").css("border-color", "");
                        $('#msg-error-subject').empty();

                        window.opener.location.reload()
                        window.close();
                    } else if (data.error){

                        console.log(data.error);

                    } else {

                        $.each(data, function( index, value ) {
                            console.log(value.codcliente);

                            if (value.codcliente) {
                                $("#codcliente").css("border-color", "#eb8218");
                                $('#msg-error-codcliente').html('<small style="color:#eb8218;">*' + value.codcliente + '</small>');

                            } else {
                                $("#codcliente").css("border-color", "");
                                $('#msg-error-codcliente').empty();
                            }
                            if (value.validatecc) {
                                $("#cc").css("border-color", "#eb8218");
                                $('#msg-error-cc').html('<small style="color:#eb8218;">*' + value.validatecc + '</small>');
                            }else {
                                $("#cc").css("border-color", "");
                                $('#msg-error-cc').empty();
                            }

                            if (value.validatecco) {
                                $("#cco").css("border-color", "#eb8218");
                                $('#msg-error-cco').html('<small style="color:#eb8218;">*' + value.validatecco + '</small>');
                            } else {

                                $("#cco").css("border-color", "");
                                $('#msg-error-cco').empty();
                            }

                            if (value.validasubject) {
                                $("#asunto").css("border-color", "#eb8218");
                                $('#msg-error-subject').html('<small style="color:#eb8218;">*' + value.validasubject + '</small>');
                            } else {

                                $("#asunto").css("border-color", "");
                                $('#msg-error-subject').empty();
                            }
                        });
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
                        $('#errors').empty();
                        $('#addNombres').val('');
                        $('#addApellidos').val('');
                        $('#addCorreo').val('');

                        $('#para').tagsinput('destroy');
                        $('#cc').tagsinput('destroy');
                        $('#cco').tagsinput('destroy');
                        input_tags_1();



                        $('#modalAddContact').modal('hide');

                    }else {
                        $('#errors').empty();
                        $('#errors').html(response);

                    }
                }

            })
        });


        $('#closeAddContact').on('click',function(){
            $('#errors').empty();
            $('#addNombres').val('');
            $('#addApellidos').val('');
            $('#addCorreo').val('');
            $('#modalAddContact').modal('hide');

        });


        //subir archivos y previsualizar
        $('#multiFiles').on('change', function () {

            $('#preview_files').empty();

            var files = document.getElementById('multiFiles').files;
            var navegador = window.URL || window.webkitUrl;
            console.log(navegador);

            var sum = 0;
            for(x=0;x<files.length;x++){

                var size = files[x].size;
                var type = files[x].type;
                var name = files[x].name;
                var denied_mimeTypes = ["application/x-msdownload", "application/x-shockwave-flash"];
                sum = sum + size;

                if(size > 20480*1024) {

                    $('#preview_files').append('<div class="alert alert-danger"><strong>Mensaje: </strong> El archivo ' + name + ' supera el maximo permitido.</div>');
                    console.log('archivo excede el tamaño permitido');
                }
                if (sum >  20480*1024 ){

                    $('#preview_files').append('<div class="alert alert-danger"><strong>Mensaje: </strong> Los archivos superan el maximo permitido 20MB.</div>');

                }

                for(i=0;i<denied_mimeTypes.length;i++) {

                    if (type == denied_mimeTypes[i]) {

                        $('#preview_files').append('<div class="alert alert-danger"><strong>Mensaje: </strong> El archivo ' + name + ' no esta permitido por razones de seguridad.</div>');
                    }else {
                        var obj_url = navegador.createObjectURL(files[x]);
                        console.log(obj_url);
                        $('#preview_files').append(name +" ");

                    }

                }
            }

        });

        /*  $('#upload').on('click', function () {


              var idemail = <?php echo $idemail; ?>;
            var form_data = new FormData();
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
                allowDuplicates: false,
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
            allowDuplicates: false,
            trimValue: true,
            confirmKeys: [13, 59, 44]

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
