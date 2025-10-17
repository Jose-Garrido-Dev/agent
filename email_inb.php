<?php
  include './user_status.php';
  include './functions/testing.php';
  include './fuentes.php';

  $pagina='EMAIL';
  $sEjecutivo = $_SESSION['nombre'];
  $idagente =  $_SESSION['idagente'];
  $sAnexo = $_SESSION['anexo'];
  $current_page = isset($_GET['pagina']) ? $_GET['pagina'] : 1;
  if(isset($_GET['tab']))
  {
    $tab = $_GET['tab'];
  }
?><!DOCTYPE html>
<html lang="es">
  <head>
<?PHP
header('Content-Type: text/html; charset=utf-8');
?>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>AGENTE OMEGA</title>
    <!-- Bootstrap -->
    <link href="./css/bootstrap.min.css" rel="stylesheet">
      <link href="./css/email_inb.css?v=<?PHP echo $version;?>" rel="stylesheet">
      <link href="./css/font-awesome.min.css" rel="stylesheet">
    <script src="./tinymce/tinymce.min.js"></script>
  </head>

  <body>
    <div class="loader"></div>
        <table width="100%" border="0" cellpadding="0" cellspacing="0" class="degradado31">
            <tr height="20">
                <td width="2%" height="41">&nbsp;</td>
                <td width="64%" align="left" valign="middle"><span class="Estilo2" valign="middle"><?php echo $pagina.' INBOX: '.mb_strtoupper($sEjecutivo);?></span></td>
                <td width="13%">&nbsp;</td>
                <td width="21%">&nbsp;</td>
            </tr>
            <tr>
                <td height="8" valign="top" colspan="4"><img src="imagenes/linea.png" alt="linea" width="100%" height="8" /></td>
            </tr>
        </table>
        <br>
        <div class="container-fluid">
          <div class="row">
            <!-- left Side -->
            <div class="col-xs-6 ">
              <ul class="nav nav-tabs">
                <li class="active">
                  <a href="#inbox" data-toggle="tab">
                    <span class="glyphicon glyphicon-inbox"></span> Correos en cola
                  </a>
                </li>
                <li >
                  <a href="#pendientes" data-toggle="tab">
                      <i class="fa fa-at" aria-hidden="true"></i> Pendientes
                  </a>
                </li>
                <li >
                  <a href="#respondiendo" data-toggle="tab">
                      <i class="fa fa-at" aria-hidden="true"></i> Respondiendo
                  </a>
                </li>
                  <li >
                      <a href="#salida" data-toggle="tab"><i class="fa fa-paper-plane" aria-hidden="true"></i> Salida <span class="badge">0</span>
                      </a>
                  </li>
              </ul>
              <!-- Tab panes -->
              <div class="tab-content">
                <div class="tab-pane fade in active" id="inbox">
                  <div class="list-group">
                    <div id="emailsEncola"></div>
                    <div id="paginationEncola"></div>
                  </div>
                </div>
                <div class="tab-pane fade in" id="pendientes">
                  <div class="list-group">
                    <div class="list-group">
                      <div id="emailsPendientes"></div>
                      <div id="paginationPendientes"></div>
                    </div>
                  </div>
                </div>
                <!-- Mensajes en estado RESPONDIENDO -->
                <div class="tab-pane fade in" id="respondiendo">
                  <div class="list-group">
                    <div id="emailsRespondiendo"></div>
                    <div id="paginationRespondiendo"></div>
                  </div>
                </div>

                  <div class="tab-pane fade in" id="salida">
                      <div class="list-group">
                          <div id="emailsSalida"></div>
                          <div id="paginationSalida"></div>
                      </div>
                  </div>
              </div>
            </div>
            <!-- Right Side -->
            <div class="col-xs-6 ">
                <div id="email"></div>
            </div>
          </div>
        </div>
        <!--Acuse de recibo -->
        <div class="modal fade" id="acuseRecibo" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
          <div class="modal-dialog modal-lg " role="document">
            <div class="modal-content">
              <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                <h4 class="modal-title" id="myModalLabel">Acuse de Recibo</h4>
              </div>
              <div class="modal-body">
                <div class="row">
                  <div class="col-xs-12">
                    <div class="form-group">
                      <textarea id="tinymce" class="tiny" name="tinymce"></textarea>
                    </div>
                  </div>
                  <div class="col-xs-2">
                    <input type="hidden" name="getIdEmail" id="getIdEmail" value="">
                    <input type="hidden" name="qnameEmail" id="qnameEmail" value="">
                    <input type="hidden" name="sitioEmail" id="sitioEmail" value="">
                    <button type="button" class="btn btn-primary" id="acuseSend">Enviar</button>
                  </div>
                </div>
                <br>
                <div class="row">
                  <div class="col-xs-12">
                    <div id="formAddContactc"></div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>

<script src="./js/jquery-3.3.1.min.js"></script>
<script src="./js/bootstrap.min.js"></script>
<script src="./js/functions_email_inb.js?v=<?PHP echo $version;?>"></script>
<script>
$(document).ready(function(){

    setInterval(function () {
        var idagente ='<?php echo $idagente; ?>';

        $.ajax({
            data:  {'idagente': idagente},
            url:   'ajax/ajax_count_email_out.php',
            async: false,
            type:  'post',
            success: function (data) {
                console.log(data)
                $('span.badge').empty();
                $('span.badge').append(data);
            },
            error: function(xhr, ajaxOptions, thrownError){
                console.log(xhr.status);
            }
        });
    },3000);


    $(".loader").fadeOut("slow");


  var current_page_encola = '<?php echo $current_page; ?>';
  var current_page_pendiente = '<?php echo $current_page; ?>';
  var current_page_respondiendo = '<?php echo $current_page; ?>';
  var current_page_salida= '<?php echo $current_page; ?>';

  $.ajax({
          url:   'ajax/ajax_email_inb.php',
          data:  {'current_page_encola': current_page_encola,'current_page_pendiente': current_page_pendiente,'current_page_respondiendo': current_page_respondiendo,'current_page_salida':current_page_salida},
          type:  'POST',
          success:  function (response) {

              var array = eval(response);
              if(array[0].length == 0)
              {
                  $('#emailsEncola').html('<div class="well">No existen correos en la cola</div>');
              }else{
                  $('#emailsEncola').html(array[0]);
                  $('#paginationEncola').html(array[1]);
              }

              if(array[2].length == 0)
              {
                  $('#emailsPendientes').html('<div class="well">No existen correos pendientes por el ejecutivo</div>');
              }else{
                  $('#emailsPendientes').html(array[2]);
                  $('#paginationPendientes').html(array[3]);
              }

              if(array[4].length == 0)
              {
                  $('#emailsRespondiendo').html('<div class="well">No hay correos sin responder</div>');
              }else{
                  $('#emailsRespondiendo').html(array[4]);
                  $('#paginationRespondiendo').html(array[5]);
              }
              if(array[6].length == 0)
              {
                  $('#emailsSalida').html('<div class="well">No hay correos en la bandeja de salida</div>');
              }else{
                  $('#emailsSalida').html(array[6]);
                  $('#paginationSalida').html(array[7]);
              }
          }
  });

  param = '<?php echo $tab; ?>';

  if(param == 2 )
  {
    $('.nav-tabs a[href="#pendientes"]').tab('show');
  }else{
    $('.nav-tabs a[href="#inbox"]').tab('show');
  }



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
                 branding: false,
        apply_source_formatting : false,                //added option
        verify_html : false,
        autoresize_min_height: 350,
        autoresize_max_height: 400,
        insertdatetime_formats: ["%d-%m-%Y", "%I:%M:%S %p"],
        nonbreaking_force_tab: true,
        imageupload_url: '/var/www/html/agent/tinymce/plugins/imageupload/',
        paste_enable_default_filters: false,
        browser_spellcheck : true,

<?php 

	if (isset($tinymce['powerpaste']) and $tinymce['powerpaste']==1) {
        echo 'plugins: ["advlist nonbreaking autolink autoresize lists charmap preview searchreplace code fullscreen insertdatetime powerpaste textcolor colorpicker table uploadimage"],';
	} else {
        echo 'plugins: ["advlist nonbreaking autolink autoresize lists charmap preview searchreplace code fullscreen insertdatetime textcolor colorpicker table uploadimage"],';
	}
?>        
        toolbar: '  undo redo  styleselect uploadimage | bold italic underline | fontselect  fontsizeselect | forecolor backcolor | alignleft aligncenter alignright alignjustify link image | numlist bullist outdent indent  | table |   searchreplace|   fullscreen ',

        font_formats:'Andale Mono=andale mono,times;Arial=arial,helvetica,sans-serif;Arial Black=arial black,avant garde;Book Antiqua=book antiqua,palatino;Comic Sans MS=comic sans ms,sans-serif;Courier New=courier new,courier;Georgia=georgia,palatino;Helvetica=helvetica;Impact=impact,chicago;Symbol=symbol;Tahoma=tahoma,arial,helvetica,sans-serif;Terminal=terminal,monaco;Times New Roman=times new roman,times;Trebuchet MS=trebuchet ms,geneva;Verdana=verdana',

        fontsize_formats: '8pt 10pt 12pt 14pt 18pt 24pt 36pt',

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
        content_css : "css/tinymce.css"
    });//End tinyMCE Configuration

    /** Envio del acuse de recibo */
    $('#acuseSend').click(function(){

      var idemail = $('#getIdEmail').val();
      var qname = $('#qnameEmail').val();
      var sitio = $('#sitioEmail').val();
      var body = tinyMCE.activeEditor.getContent();

      $.ajax({
              data:  {'idemail': idemail, 'body': body, 'qname': qname, 'sitio': sitio},
              url:   'ajax/ajax_sendemail_acuse_recibo.php',
              dataType: 'html',
              type:  'post',
              beforeSend: function() {
                 $('#acuseRecibo').modal('toggle');
                 $(".loader").fadeIn("slow");
              },
              success: function (data) {

              },
              error: function(xhr, ajaxOptions, thrownError){
                  console.log(xhr.status);
              },
              complete: function(data) {
                  $(".loader").fadeOut("slow");
                  location.href ="./email_inb.php?tab=2";

              }
      });//End Ajax|
    });//End Function
});//End Document Ready
</script>


    <script>
        function countEmailOut(){



        }
    </script>
</body>
</html>