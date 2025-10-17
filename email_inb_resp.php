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
$tipo = $_REQUEST['tipo'];


?><!DOCTYPE html>
<html lang="en">
<head>
<?php
header('Content-Type: text/html; charset=utf-8');
?>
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
    <script src="./tinymce/tinymce.min.js"></script>
</head>
<?php
if ($idemail == '') {
    exit;
}
include("./config_sisma.php");
mysqli_select_db($link,'sismareport');

//Reviso si existe evento 3 info6 0 para este correo, y si agente tiene asignado el correo.
$texto = "SELECT * FROM sismareport.queue_stats WHERE info1 = '".$idemail."' AND qevent='3' and info6='0' and qagent='".$idagente."' order by datetime desc limit 1";
write_log($texto);
$result = mysqli_query($link,$texto);
$cantidad_contestando = mysqli_num_rows($result);
$qdata  = mysqli_fetch_assoc($result);


//Obtengo ID unico temporal para incluir los Attach de esta respuesta.
$id_temp_attach=$qdata['queue_stats_id'];

mysqli_free_result($result);

//Correo es del agente y esta en etapa de contestar correo
if ($cantidad_contestando>0) {

	//Revisar si tiene una respuesta en Answer
	$texto = "Select sitio,qname,correo_subject,correo_date,correo_from,correo_to,correo_cc,correo_body ";
	$texto.= " from sismareport.email_answer where correoid_inb='".$idemail."' order by correo_date desc limit 1";
	$result = mysqli_query($link,$texto);
	$cantidad_answer=mysqli_num_rows($result);

	if ($cantidad_answer>0) {
		
		$fila = mysqli_fetch_assoc($result);
		$email_body = utf8_encode(base64_decode($fila['correo_body']));
		
		$email_subject = $fila['correo_subject'];
		write_log('SUBJECT :'. $email_subject);
		$email_dateinb = $fila['correo_date'];
		$email_from = $fila['correo_from'];
		$email_qname = utf8_encode($fila['qname']);
		$email_id = $idemail;
		$email_cc = $fila['correo_cc'];
		$email_to = $fila['correo_to'];
		$email_site = $fila['sitio'];
		mysqli_free_result($result);


		/*------OBTENGO EL FROM ORIGINAL------------------------------------------------------------*/
		$texto = "SELECT correo_from,correo_to ";
		$texto.= " FROM sismareport.email_inbound WHERE id='".$idemail."'";

		$result = mysqli_query($link,$texto);
		$fila = mysqli_fetch_assoc($result);
		$email_from_original = $fila['correo_from'];
		$email_to_original = $fila['correo_to'];

	} else {
	//No tiene respuesta ANSWER. Obtiene Datos de Correo Original

		/*------SELECCIONAR DATOS DEL CORREO------------------------------------------------------------*/
		$texto = "SELECT correo_id, correo_subject, correo_date, correo_from, qname,id,correo_cc,correo_to,sitio,correo_body ";
		$texto.= " FROM sismareport.email_inbound WHERE id='".$idemail."'";

		$result = mysqli_query($link,$texto);
		$fila = mysqli_fetch_array($result);
		write_log(print_r($fila,1));
		$email_body = utf8_encode(base64_decode($fila["9"]));
		$email_idchain = $fila["0"];
		$email_subject = $fila["1"];
		write_log('SUBJECT :'. $email_subject);
		$email_dateinb = $fila["2"];
		$email_from = $fila["3"];
		$email_from_original = $email_from;
		$email_qname = utf8_encode($fila["4"]);
		$email_id = $fila["5"];
		$email_cc = $fila["6"];
		$email_to = $fila["7"];
		$email_site = $fila["8"];
		mysqli_free_result($result);

	}


	//TEMPORAL PARA PROBAR RESPUESTA DESDE BODY DE ANSWER
	//~ $texto = "SELECT correo_body
			  //~ FROM email_answer
			  //~ WHERE correoid_inb=" . $idemail;
	//~ $result = mysqli_query($link,$texto);
	//~ $fila = mysqli_fetch_assoc($result);
	//~ $email_body = utf8_encode(base64_decode($fila["correo_body"]));
	//~ mysqli_free_result($result);
	//FIN TEMPORAL PARA PROBAR RESPUESTA DESDE BODY DE ANSWER


	$email_attach = array();
	/*-------SELECCIONAR ARCHIVOS ADJUNTOS-----------------------------------------*/
	$texto = "SELECT ruta
			  FROM sismareport.email_inbound_attach
				WHERE id='".$idemail."'";

	write_log($texto);

	$result = mysqli_query($link,$texto);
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
			  WHERE id_email_answer='".$id_temp_attach."'";

	write_log($texto);

	$result = mysqli_query($link,$texto);
	$atachados = array();
	while ($fila = mysqli_fetch_array($result)) {
		$atachados[] = $fila;
	}
	mysqli_free_result($result);
	/*-------------------------------------------------------------------------------*/
	mysqli_select_db($link,$database);
	/*-------SELECCIONA FIRMA DE CORREO----------------------------------------------------*/
	$texto = "SELECT html_enviar
			  FROM sisma.signature
			  WHERE queue='" . $email_qname . "' AND site='" . $email_site . "'";
	$result = mysqli_query($link,$texto);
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
			<td width="64%" align="left" valign="middle"><span class="Estilo2" valign="middle"><?php echo $pagina . ' COLA: ' . mb_strtoupper($email_qname).' - '.$tipo; ?></span></td>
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

							<input name="idemail" type="hidden" id="idemail" value="<?php echo $idemail; ?>"/>
							<input name="email_to" type="hidden" id="email_to" value="<?php echo $email_to; ?>" class="form-control"/>
							<input name="queue" type="hidden" id="queue" value="<?php echo $email_qname; ?>"/>
							<input name="site" type="hidden" id="site" value="<?php echo $email_site; ?>"/>
							<input name="idagente" type="hidden" id="idagente" value="<?php echo $idagente; ?>"/>
							 <div class="form-group">

								

									<!-- <div class="col-xs-4">
										 <div class="form-group">

											<label class="Estilo4">Código de Cliente: </label>
											<input type="text" value="" class="form-control" id="codcliente" name="codcliente" maxlength="10" >

										   <div id="msg-error-codcliente"></div>
										</div>
									</div> -->

									<!-- <div class="col-xs-4 col-xs-offset-1">
										<div class="form-group">
											<label class="Estilo4">Número de Negocio: </label>
											<input type="text" value="" class="form-control" id="numnegocio" name="numnegocio" maxlength="10" >
											  <div id="msg-error-numnegocio"></div>
										</div>

									</div> -->
									

									
										 <input style="float:right;" type="button" class="btn btn-warning" name="enviar" id="btnSendEmail" value="Enviar Correo">
								

								
							</div>
							<br>
							<div class="form-group">
								<label class="control-label col-sm-1 Estilo4" for="para">Para:</label>
								<div class="col-sm-10">
								  <input type="text" value='<?php echo $email_from_original; ?>' class="form-control para"
											   id="para" name="para" />
									<div id="msg-error-para"></div>
								</div>
								<div class="col-sm-1 omg-pd">
									<i data-toggle="modal" data-target="#modalAddContact" class="glyphicon glyphicon-plus-sign icon-color"></i>
								</div>
							</div>

								<div class="form-group">
									<label class="control-label col-sm-1 Estilo4" for="cc">Cc:</label>
									<div class="col-sm-10">
									  <input type="text" value='<?php echo $email_cc; ?>' class="form-control"
												   id="cc" name="cc" />
										<div id="msg-error-cc"></div>
									</div>

									<div class="col-sm-1">

									</div>

								</div>

								<div class="form-group">
									<label class="control-label col-sm-1 Estilo4" for="cco">Cco:</label>
									<div class="col-sm-10">
									  <input type="text" value='<?php echo $email_cco; ?>' class="form-control"
												   id="cco" name="cco" />
										<div id="msg-error-cco"></div>
									</div>

									<div class="col-sm-1">

									</div>

								</div>

								<div class="form-group">
									<label class="control-label col-sm-1 Estilo4" for="asunto">Asunto:</label>
									<div class="col-sm-10">
									  <input type="text" value='<?php echo htmlspecialchars(utf8_encode($email_subject), ENT_QUOTES); ?>' class="form-control" id="asunto" name="asunto" />
										<div id="msg-error-subject"></div>
									</div>

								</div>


							<!--Archivos Adjuntos-->
							<br>
							<div class="form-group">
								<div class="col-xs-1">
									<div class="fileUpload btn btn-danger">
										<i class="fa fa-paperclip fa-1x" aria-hidden="true"></i> <span>Adjuntar</span>
										<input type="file" id="multiFiles" name="files[]" multiple="multiple" class="upload"  />
									</div>
								</div>
								<div class="col-xs-11">
									<div id="filesname"></div>
									<div id="preview_files"></div>
								</div>


							</div>

							<div class="row">
								<div id="error"></div>
								<div class="col-xs-12" id="content">
									<?php
										//~ foreach ($atachados as $value => $attach) {
											//~ $del = 'rm' . $value;
											//~ echo '<li style="list-style:none;" id="' . $del . '" class="omg-list"><strong style="color:#A4A4A4;">(' . $attach['nombre'] . ' <img src="imagenes/cerrarsesion.png"  width="15" height="15" onclick="deleteAttach(' . $idemail . ',' . $attach["id"] . ',\'' . $del . '\')" />) </strong>   </li> ';
										//~ }
									?>
								</div>
							</div>
					</div>

				</div>
				<br>
				<div class="col-xs-12 col-xs-sommernote">
					<textarea id="tinymce" class="tiny" name="tinymce"><br><br><?php echo base64_decode($firma_correo); ?> <br>

					   <hr><b>De: </b> <?php echo $email_from; ?> <br>
						<b>Enviado el: </b> <?php echo $email_dateinb; ?> <br>
						<b>Para: </b><?php echo $email_to; ?> <br>
						<b>Asunto: </b> <?php echo htmlspecialchars(utf8_encode($email_subject), ENT_QUOTES); ?> <br><br>

						<?php 
						$body_reemplazo=str_replace('<![if !supportLists]>',' ',$email_body);
						$body_reemplazo=str_replace('<![endif]>',' ',$body_reemplazo);
						
						echo $body_reemplazo;
?>
					</textarea>

					</div>
				</div>
				<br>
				<br>
				</form>
			</div>
		</div>
	</div>


	<!--Modal PARA-->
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
<script src="./js/bootstrap.min.js"></script>

<script src="./js/typeahead.bundle.min.js"></script>
<script src="./js/bootstrap-tagsinput.js"></script>

<script type="text/javascript">


    $(document).ready(function() {

		attach_inicial();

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
<?php 

	if (isset($tinymce['powerpaste']) and $tinymce['powerpaste']==1) {
        echo 'plugins: ["advlist nonbreaking autolink autoresize lists charmap preview searchreplace code fullscreen insertdatetime powerpaste textcolor colorpicker table uploadimage"],';
	} else {
        echo 'plugins: ["advlist nonbreaking autolink autoresize lists charmap preview searchreplace code fullscreen insertdatetime textcolor colorpicker table uploadimage"],';
	}
?>        

					toolbar: ' undo redo  styleselect uploadimage | bold italic underline | fontselect  fontsizeselect | forecolor backcolor | alignleft aligncenter alignright alignjustify link image | numlist bullist outdent indent  | table |  searchreplace|   fullscreen ',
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


		input_tags_1();



          /*ENVIAR CORREO METODO AJAX --> AJAX_SENDMAIL.PHP*/
          $("#btnSendEmail").click(function(){

            var send_type = 'answer';
            var body = tinyMCE.activeEditor.getContent();

            var site = '<?php echo $email_site; ?>';
            var idagente = '<?php echo $idagente; ?>';
            var id_temp_attach = '<?php echo $id_temp_attach; ?>';
            var idemail = '<?php echo $idemail; ?>';
            var email_to = '<?php echo $email_to_original; ?>';
            var numnegocio = $("#numnegocio").val();
            var codcliente = $("#codcliente").val();
            var para  = $("#para").val();
            var cc = $("#cc").val();
            var tipo = '<?php echo $tipo; ?>';

            var cco = $("#cco").val();
            var asunto = $("#asunto").val();
            var queue = '<?php echo $email_qname; ?>';

            $.ajax({
                    url: './ajax/ajax_sendemail.php',
                    type: 'POST',
                    dataType: 'json',
                    data: {'id_temp_attach': id_temp_attach,'tipo': tipo,'queue': queue,'body':body,'site': site, 'idagente': idagente, 'idemail': idemail, 'email_to':email_to, 'numnegocio':numnegocio,'para':para,'cc':cc,'cco':cco, 'asunto': asunto, 'codcliente':codcliente,'site':site, 'send_type':send_type} ,
                    beforeSend: function () {

                        $(".loader").fadeIn("slow");
                    },
                    success: function (data) {
                        console.log(data);
                        if (data.success == 'ok') {

                            // $("#codcliente").css("border-color", "");
                            // $('#msg-error-codcliente').empty();

                            $("#cc").css("border-color", "");
                            $('#msg-error-cc').empty();

                            $("#cco").css("border-color", "");
                            $('#msg-error-cco').empty();

                            $("#asunto").css("border-color", "");
                            $('#msg-error-subject').empty();

                            window.location.href="./email_inb.php";
                            //window.opener.location.reload()
                            //window.close();
                        } else if (data.error){

                            console.log(error);

                        }else {

                            $.each(data, function( index, value ) {

                                // if (value.codcliente) {
                                //     $("#codcliente").css("border-color", "#eb8218");
                                //     $('#msg-error-codcliente').html('<small style="color:#eb8218;">*' + value.codcliente + '</small>');

                                // } else {
                                //     $("#codcliente").css("border-color", "");
                                //     $('#msg-error-codcliente').empty();
                                // }

                                if (value.validatepara) {
                                    $("#para").css("border-color", "#eb8218");
                                    $('#msg-error-para').html('<small style="color:#eb8218;">*' + value.validatepara + '</small>');
                                }else {
                                    $("#para").css("border-color", "");
                                    $('#msg-error-para').empty();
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

                                if (value.savemail) {
                                    console.log(value.savemail);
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

            var idemail = '<?php echo $idemail; ?>';
            var id_temp_attach = '<?php echo $id_temp_attach; ?>';
            var len = document.getElementById('multiFiles').files;

            var size_files = 0;
            var data_files = new FormData();

            for (var x = 0; x < len.length; x++) {
                data_files.append("files[]", document.getElementById('multiFiles').files[x]);
                size_files += document.getElementById('multiFiles').files[x].size;
            }
            var navegador = window.URL || window.webkitUrl;
			data_files.append('idemail',idemail);
			data_files.append('id_temp_attach',id_temp_attach);
            console.log(size_files);
            if(size_files < 20480*1024 ){
                $.ajax({
                    url: 'uploadfile_new.php',
                    cache: false,
                    contentType: false,
                    processData: false,
                    dataType:'JSON',
                    data: data_files,
                    type: 'post',
                    beforeSend: function(){
                        $('#preview_files').append('<i class="fa fa-spinner fa-pulse fa-fw fa-2x"></i><span class="sr-only">Cargando...</span>');
                        $("#multiFiles").prop('disabled', true);
                        $(".fileUpload").prop('disabled',true);

                    },
                    success: function(response) {
                        console.log(response);
                        if(response.max_size){
                            $('#preview_files').empty();
                            $('#preview_files').append('<div class="alert alert-danger alert-dismissible fade in "><a href="#" class="close" data-dismiss="alert" aria-label="close">&times;</a><strong>Mensaje: </strong> Cantidad de archivos adjuntos supera el máximo permitido (40 Max).</div>');
                            $("#multiFiles").prop('disabled', false);
                            $(".fileUpload").prop('disabled', false);

                        }else if (response.denied_file) {

                            $('#preview_files').empty();
                            $('#preview_files').append('<div class="alert alert-danger alert-dismissible fade in "><a href="#" class="close" data-dismiss="alert" aria-label="close">&times;</a><strong>Mensaje: </strong>'+response.denied_file+' </div>');
                            $("#multiFiles").prop('disabled', false);
                            $(".fileUpload").prop('disabled', false);

                        } else if (response.empty){

                            $('#preview_files').empty();
                            $("#multiFiles").prop('disabled', false);
                            $(".fileUpload").prop('disabled', false);
                        } else {

                            $('#preview_files').empty();
                            $('#filesname').empty();
                            $("#multiFiles").prop('disabled', false);
                            $(".fileUpload").prop('disabled', false);

                            $.each(response, function (index, value) {
                                $('#filesname').append('<span id="att'+value.id+'" class="label label-warning"> <i class="fa fa-paperclip" aria-hidden="true"></i> <a href="file_download.php?id_file=' +encodeURIComponent(value.ruta)+ '&nombre=' +encodeURIComponent(value.nombre)+ '" target="_blank" style="color: #fff;"> ' + value.nombre + '</a> <a onclick="delete_attach(' + value.id + ',event); return false;" href="#" class="remove"><i class="fa fa-times" aria-hidden="true"></i></a></span> ');
                            });

                        }
                    },

                    error: function (data2, textStatus, errorThrown) {
                        console.log('message=:' + data2 + ', text status=:' + textStatus + ', error thrown:=' + errorThrown);
                    }
                });


            } else {

                $('#preview_files').append('<div class="alert alert-danger"><strong>Mensaje: </strong> Se supero el tamaño maximo permitido (20MB).</div>');

            }

        });

    });

    </script>
    <script>

        function attach_inicial(){
			
            var idemail = '<?php echo $idemail; ?>';
            var id_temp_attach = '<?php echo $id_temp_attach; ?>';
            var data_files = new FormData();

            var navegador = window.URL || window.webkitUrl;
			data_files.append('idemail',idemail);
			data_files.append('id_temp_attach',id_temp_attach);
			$.ajax({
				url: './ajax/ajax_email_inb_resp_attach.php',
				cache: false,
				contentType: false,
				processData: false,
				dataType:'JSON',
				data: data_files,
				type: 'post',
				beforeSend: function(){
					$('#preview_files').append('<i class="fa fa-spinner fa-pulse fa-fw fa-2x"></i><span class="sr-only">Cargando...</span>');
					$("#multiFiles").prop('disabled', true);
					$(".fileUpload").prop('disabled',true);
				},
				success: function(response) {
					if (response.empty){
						$('#preview_files').empty();
						$("#multiFiles").prop('disabled', false);
						$(".fileUpload").prop('disabled', false);
					} else {
						$('#preview_files').empty();
						$('#filesname').empty();
						$("#multiFiles").prop('disabled', false);
						$(".fileUpload").prop('disabled', false);

						$.each(response, function (index, value) {
                                $('#filesname').append('<span id="att'+value.id+'" class="label label-warning"> <i class="fa fa-paperclip" aria-hidden="true"></i> <a href="file_download.php?id_file=' +encodeURIComponent(value.ruta)+ '&nombre=' +encodeURIComponent(value.nombre)+ '" target="_blank" style="color: #fff;"> ' + value.nombre + '</a> <a onclick="delete_attach(' + value.id + ',event); return false;" href="#" class="remove"><i class="fa fa-times" aria-hidden="true"></i></a></span> ');
							
						});

					}
				},

				error: function (data2, textStatus, errorThrown) {
					console.log('message=:' + data2 + ', text status=:' + textStatus + ', error thrown:=' + errorThrown);
				}
			});
		}



        function delete_attach(id,e){

           var file = e.target;
			$('#att'+id).remove();

            $.ajax({
                url: './delete_files.php',
                data: {'idattach': id},
                type: 'post',
                success: function (response) {
                    if(response != 1){

                        console.log('Error al borrar archivo');
                    }
                },
                error: function(data2, textStatus, errorThrown){
                    console.log('message=:' + data2 + ', text status=:' + textStatus + ', error thrown:=' + errorThrown);
                }
            });

        }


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

<?PHP
} else {
//Correo no esta en etapa de contestar, o no pertenece al agente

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

	<table width="100%" border="0" cellpadding="0" cellspacing="0" class="degradado31">
		<tr height="20">
			<td width="2%" height="41"></td>
			<td width="64%" align="left" valign="middle"><span class="Estilo2" valign="middle"><?php echo $pagina . ' - CORREO NO SE ENCUENTRA DISPONIBLE PARA RESPONDER'; ?></span></td>
			<td width="13%">&nbsp;</td>
			<td width="21%">&nbsp;</td>
		</tr>
		<tr>
			<td height="8" valign="top" colspan="4"><img src="imagenes/linea.png" alt="linea" width="100%" height="8"/></td>
		</tr>
	</table>
	<br>

<?PHP
}

?>



</body>
</html>
