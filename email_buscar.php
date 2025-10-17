<?php
session_name('omegacrm');
session_start();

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
            // Tipo de detalle a mostrar
            $interaccion  = "correo";
            
          switch ($interaccion)
          {
            case 'voz':
              $enunciado='VOZ';
              $_SESSION['tipo'] = "1";
              $_REQUEST['detalle']  = "voz_entrada";
              echo $tipodetalle;
                break;
            case 'correo':
              $enunciado='EMAIL';
              $_REQUEST['detalle'] = "email_entrada";
              echo $tipodetalle;
                break;
            case 'chat':
              $enunciado='CHAT';
              $_SESSION['tipo'] = "3";
              $_REQUEST['detalle']  = "chat_entrada";
              echo $tipodetalle;
                break;

            case 'wsp':
              $enunciado='WHATSAPP';
              $_SESSION['tipo'] = "4";
              $_REQUEST['detalle']  = "wsp_entrada";
              echo $tipodetalle;
                break;
      
         }
          $tipodetalle  = $_REQUEST['detalle'];
         
          
          switch ($tipodetalle)
          {
            case 'voz_entrada':
                $enunciado='LLAMADOS ENTRADA';
                $_REQUEST['interaccion'] = "voz";
                break;
            case 'voz_salida':
                $enunciado='LLAMADOS SALIDA';
                $_REQUEST['interaccion'] = "voz";
                break;
            case 'email_entrada':
                $enunciado='EMAIL ENTRADA';
                $_REQUEST['interaccion'] = "correo";
                break;
            case 'email_salida':
                $enunciado='EMAIL SALIDA';
                $_REQUEST['interaccion'] = "correo";
                break;

            case 'email_salida':
                $enunciado='EMAIL BUSCAR';
                $_REQUEST['interaccion'] = "correo";
                break;
            case 'chat_entrada':
              $enunciado='CHAT ENTRADA';
              $_REQUEST['interaccion'] = "chat";
              break;

              case 'wsp_entrada':
                $enunciado='WSP ENTRADA';
                $_REQUEST['interaccion'] = "wsp";
                break;
                
         }?>

  <?php

    $sFecha2 = date("d-m-Y");
    $pagina = 'BUSCAR CORREOS ';
    $sEjecutivo = $_SESSION['nombre'];
    $idagente = $_SESSION['idagente'];
    $sAnexo = $_SESSION['anexo'];
    $sitio = $_SESSION['site'];
    $current_page = isset($_GET['pagina']) ? $_GET['pagina'] : 1;

    include("./encabezado.php");
?>

    <link href="./css/bootstrap.min.css" rel="stylesheet">
    <link href="./css/email_buscar.css" rel="stylesheet">
    <link href="./css/font-awesome.min.css" rel="stylesheet">
    <link href="./css/bootstrap-datepicker3.min.css" rel="stylesheet" type="text/css">

  <?php include("./fuentes.php"); ?>
</head>
<body>
  <div class="loader"></div>
  <table width="100%" border="0" align="left" cellpadding="0" cellspacing="0" class="Estilo3">
  
    <tr>
      <td colspan="3">&nbsp;</td>
    </tr>
    <tr>
      <td height="84" align="center" valign="top">
        <table width="80%" border="0" cellspacing="0" cellpadding="0">
          <tbody>
          <tr>
      <?php include'./interacciones_menu.php'; ?>
      </tr>
          </tbody>
        </table>
      </td>
      <td width="78%" valign="top">

	<table width="100%" border="0" align="left" cellpadding="0" cellspacing="0">
	<tr>
		<td>
<?PHP
include './config_sisma.php';
mysqli_select_db($link,$database);
mysqli_set_charset($link,'utf8');

//selecciono colas en las que participa el agente
$texto ="SELECT queue_name,sitio FROM queue_member WHERE membername = '".$idagente."' AND tipo = 'email'";
$result = mysqli_query($link,$texto);

while ($fila = mysqli_fetch_assoc($result)) {

	$queues[] = $fila;
}
mysqli_free_result($result);

mysqli_close($link);
$fecha_actual = date('Y-m-d');
$nuevafecha = strtotime ( '+1 day' , strtotime ( $fecha_actual ) ) ;
$fecha_manana = date ( 'Y-m-d' , $nuevafecha );
$fecha_ayer = date ( 'Y-m-d' , strtotime ( '-1 day' , strtotime ($fecha_actual) ) );

?>

	<div class="omega-well">
        <div class="row">
            <div class="col-xs-3">
                <div class="form-group">
                    <label for="cola">COLA</label>
                    <select class="form-control" name="cola" id="cola">
                        <option>TODAS</option>
                        <?php
                            foreach ($queues as $x_id => $x_colas) 
                            {
                                echo '<option ';
                                echo ' value="'.base64_encode(serialize($x_colas)).'"';
                                echo '>';
                                echo $x_colas['sitio'].' '.$x_colas['queue_name'];
                                echo '</option>';
                            }
                        ?>
                    </select>
                </div>
            </div>
            <div class="col-xs-3">
                <div class="form-group">        
                    <label for tipoemail>TIPO</label>
                    <select class="form-control" name="tipoemail" id="tipoemail" onchange="habilitatextbox()">
                        <option value="emailSend">Email Enviado</option>
                        <option value="emailRecive">Email Recibido</option>
                    </select>
                </div>
            </div>

            <div class="col-xs-3">
                <div class="form-group">
                    <label for="dateA">FECHA INICIO</label>
                    <input type="text" id="dateA" class="form-control" value="<?php echo $fecha_ayer; ?>"/>
                </div>
            </div>
            <div class="col-xs-3">
                <div class="form-group">
                    <label for="dateB">FECHA FIN</label>
                    <input type="text" id="dateB" class="form-control" value="<?php echo $fecha_actual; ?>">
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-xs-2" id="td_de1">
                    <div class="form-group">
                        <label for="searchde">De: </label>
                        <input class="form-control" type="text" name="searchde" id="searchde">
                    </div>
            </div>
            <div class="col-xs-2" id="td_para1">
                    <div class="form-group">
                        <label for="searchpara">Para: </label>
                        <input class="form-control" type="text" name="searchpara" id="searchpara">
                    </div>
            </div>
            <div class="col-xs-2"  id="td_cc1">
                    <div class="form-group">
                        <label for="searchcc">Cc-Cco: </label>
                        <input class="form-control" type="text" name="searchcc" id="searchcc">
                    </div>
            </div>
            <div class="col-xs-2" id="td_cod1">
                    <div class="form-group">
                        <label for="searchasunto">Asunto: </label>
                        <input class="form-control" type="text" name="searchasunto" id="searchasunto">
                    </div>
            </div>
            <div class="col-xs-2" id="td_num1">
                    <div class="form-group">
                        <label for="searchcodcliente">Cod Cliente: </label>
                        <input class="form-control" type="text" name="searchcodcliente" id="searchcodcliente">
                    </div>
            </div>
            <div class="col-xs-2" id="td_num2">
                    <div class="form-group">
                        <label for="searchnnegocio">Num Negocio: </label>
                        <input class="form-control" type="text" name="searchnnegocio" id="searchnnegocio">
                    </div>
            </div>
            <div class="col-xs-2">
                
                            <input type="button" class="btn" onclick="buscarParam(1,5)" id="searchDate" value="Buscar" style="margin-top:20px;">
                      
            
            </div>
        </div>
	</div>

		

	</td>
</tr>
<tr><td>
        
</td></tr>
<tr><td>

          <div class="row">
            <!-- left Side -->
              <div id="error_search"></div>
            <div class="col-xs-6">

                <div id="email_list"></div>
                <div id="pagination"></div>
            </div>
            <!-- Right Side -->
            <div class="col-xs-6 ">
              <div id="email"></div>
            </div>
          </div>
        </div>
</td></tr></table>  </div>      
      </td>
      <td width="2%">&nbsp;</td>
    </tr>
    <tr>
      <td height="13" colspan="3"></td>
    </tr>
  </table>
  
  <input type="hidden" id="value_email" value="<?php echo $total_correos; ?>" onchange="charge_view_emails()">

  <script src="./js/jquery-3.3.1.min.js"></script>
  <script src="./js/bootstrap.min.js"></script>
  <script src= "./js/bootstrap-datepicker3.min.js"></script>
  <script src="./js/functions_email_buscar.js"></script>
  <script>
$(document).ready(function() {

	$(".loader").fadeOut("slow");
	  
	  

	$.fn.datepicker.dates['es'] = {
		  days: ["Domingo", "Lunes", "Martes", "Miercoles", "Jueves", "Viernes", "Sabado"],
		  daysShort: ["Dom", "Lun", "Mar", "Mier", "Jue", "Vie", "Sab"],
		  daysMin: ["Do", "Lu", "Ma", "Mi", "Ju", "Vi", "Sa"],
		  months: ["Enero", "Febrero", "Marzo", "Abril", "Mayo", "Junio", "Julio", "Agosto", "Septiembre", "Octubre", "Noviembre", "Deciembre"],
		  monthsShort: ["Ene", "Feb", "Mar", "Abr", "May", "Jun", "Jul", "Ago", "Sep", "Oct", "Nov", "Dec"],
		  today: "Hoy",
		  clear: "Limpiar",
		  format: "yyyy-mm-dd",
		  titleFormat: "MM yyyy", /* Leverages same syntax as 'format' */
		  weekStart: 0
	  };

	$('#dateA').datepicker({
				format:'yyyy-mm-dd',
				orientation: 'auto bottom',
				language: 'es',
				autoclose: true
			});
	$('#dateB').datepicker({
				format:'yyyy-mm-dd',
				orientation: 'auto bottom',
				language: 'es',
				autoclose: true
			});

	$('.showRadioButton').hide();

	habilitatextbox();


})
    </script>
  <script>

	function habilitatextbox() {
		var tipoemail = $('#tipoemail').val();
		if(tipoemail == 'emailRecive'){
			$("#searchde").prop('disabled', false);
			$("#searchpara").val('');
			$("#searchpara").prop('disabled', true);
			$("#searchcodcliente").val('');
			$("#searchcodcliente").prop('disabled', true);
			$("#searchnnegocio").val('');
			$("#searchnnegocio").prop('disabled', true);

			$("#td_de1").show();
			$("#td_para1").hide();
			$("#td_cc1").show();
			$("#td_cod1").show();
			$("#td_num1").hide();
            $("#td_num2").hide();
			
		} else {
			$("#searchde").val('');
			$("#searchde").prop('disabled', true);
			$("#searchpara").prop('disabled', false);
			$("#searchcodcliente").prop('disabled', false);
			$("#searchnnegocio").prop('disabled', false);

			$("#td_de1").hide();
			$("#td_para1").show();
			$("#td_cc1").show();
			$("#td_cod1").show();
			$("#td_num1").show();
            $("#td_num2").show();

		}
	}


      function buscarParam(page,rows_view) {

		console.log(page);
		console.log(rows_view);
		var current_page = '<?php echo $current_page; ?>';
		var cola = $('#cola').val();
		var tipoemail = $('#tipoemail').val();
		var fechainicio = $('#dateA').val();
		var fechafin = $('#dateB').val();
		var searchpara = $('#searchpara').val();
		var searchde = $('#searchde').val();
		var searchcc = $('#searchcc').val();
		var searchasunto = $('#searchasunto').val();
		var searchcodcliente = $('#searchcodcliente').val();
		var searchnnegocio = $('#searchnnegocio').val();

          if(tipoemail == 'emailRecive'){
              var email_function = 'viewEmailInbound';
          } else {
              var email_function = 'viewEmailOutbound';
          }
          $.ajax({
              url: './ajax/ajax_email_buscar.php',
              data: {
                  'cola': cola,
                  'tipoemail': tipoemail,
                  'fechainicio': fechainicio,
                  'fechafin': fechafin,
                  'searchpara':searchpara,
                  'searchde': searchde,
                  'searchcc': searchcc,
                  'searchasunto': searchasunto,
                  'searchcodcliente': searchcodcliente,
                  'searchnnegocio': searchnnegocio,
                  'current_page': current_page,
                  'page': page,
                  'rows_view': rows_view
              },
              type: 'POST',
              beforeSend: function () {
                  $(".loader").fadeIn("fast");
              },
              success: function (response) {
                  console.log(response);
                  $('#email').empty();
                  $('#error_search').empty();
                  $('#email_list').empty();
                  $('#pagination').empty();
                  if (response != 0 && response.data != 0) {
                      $.each(response.data, function (key, value) {
                          var email = '';
                          email += '<a href="#" class="list-group-item" onclick="'+email_function+'(' + value["id"] + '); return false;">' +
                              '<div class="row">' +
                              '<div class="col-xs-12">' +
                              '<span class="label label-default Estilo4 pull-right">' +
                              'COLA: ' + value["qname"] + ' | SITIO: ' + value["nombre_sitio"];

                          if (value["state"]=="5") {
                              email += ' | ELIMINADO';
                          }
                              
                          email +='</span>' +
                              '</div>' +
                              '</div>' +
                              '<div class="row">' +
                              '<div class="col-xs-11">';


							  if(tipoemail == 'emailRecive'){
								email +='<h3 class="Estilo8"> De:' + value["correo_from"] + ' </h3>' +
								  '</div>';
							  } else {
								email +='<h3 class="Estilo8"> Para:' + value["correo_to"] + ' </h3>' +
								  '</div>';
							  }
                          
                          if (value["attach"]) {

                              email += '<div class="col-xs-1 text-right">' +
                                  '<span class="glyphicon glyphicon-paperclip"></span>' +
                                  '</div></div>';

                          } else {

                              email += '<div class="col-xs-1 text-right"></div></div>';
                          }


                          email += '<div class="row">' +
                              '<div class="col-xs-6 Estilo4" >' + stringCut(value["correo_subject"]) + ' ' +
                              '</div>' +
                              '<div class="col-xs-6 text-right">' +
                              '<span class="Estilo4 ">' +
                              '<span class="glyphicon glyphicon-download-alt" onclick="exportemail(\'' + value["id"] + '\')"></span>' + ' | ' +
                              '<span class="glyphicon glyphicon-calendar" aria-hidden="true"></span> ' + value["fecha"] + ' | <span class="glyphicon glyphicon-time" aria-hidden="true"></span>' + value["hora"] + '' +
                              '</span>' +
                              '</div>' +
                              '</div>' +

                              '<div class="row"></div>' +
                              '</a>';

                          $('#email_list').append(email);
                          ;

                      });

                      var pagination = '<nav aria-label="..."> <ul class="pagination pull-right">';

                      if (response.previous_page) {
                          pagination += '<li><a href="#" aria-label="Previous" onclick="pageNumInb(event,' + response.previous_page + ');return false;">Anterior</a></li>';
                      } else {
                          pagination += '<li class="disabled"><a href="#">Anterior</span></a></li>';
                      }

                      if (response.first != 1) {
                          pagination += '<li><a href="#" onclick="pageNumInb(event,1);return false;">1</a></li>';
                          pagination += '<li class="disabled"><a href="#">...</a></li>';
                      }
                      for (i = response.first; i <= response.last; i++) {
                          if (page == i) {
                              pagination += '<li class="active"><a href="#" onclick="pageNumInb(event,' + i + ');return false;">' + i + '</a></li>';
                          } else {
                              pagination += '<li class="page-item"><a href="#" onclick="pageNumInb(event,' + i + ');return false;">' + i + '</a></li>';
                          }
                      }
                      if (response.last != response.pages) {
                          pagination += '<li class="disabled"><a href="#">...</a></li>';
                          pagination += '<li><a href="#" onclick="pageNumInb(event,' + response.pages + ');return false;">' + response.pages + '</a></li>';
                      }
                      if (response.next_page) {
                          pagination += '<li><a href="#" onclick="pageNumInb(event,' + response.next_page + ');return false;">Siguiente</a></li>';
                      } else {
                          pagination += '<li class="disabled"><a href="#">Siguiente</a></li>';
                      }


                      pagination += '</nav> </ul>';

                      $('#pagination').append(pagination);

                  }else{


                      $('#error_search').append('<div class="alert alert-warning alert-dismissible"><a href="#" class="close" data-dismiss="alert" aria-label="close">&times;</a>No se encontraron resultados..</div>');
                  }

              },
              error: function (xhr, ajaxOptions, thrownError) {
                  console.log(xhr.status);
              },
              complete: function () {
                  $(".loader").fadeOut("fast");
				$('html, body').animate({scrollTop:$(document).height()}, 'fast');
              }
          });
      }

      function pageNumInb(event,page){
          $('#email').empty();
          $('#email_list').empty();
          $('#pagination').empty();
          buscarParam(page,5);
      }

      function pageNumOut(event,page){
          $('#email').empty();
          $('#email_list').empty();
          $('#pagination').empty();
          buscarParam(page,5);
      }

      function stringCut(string){

          if(string.length > 60){
              console.log(string);
              string = string.substring(0,60);
              string += '...';
              return string;
          }else{

              return string;
          }
      }


      function viewEmailInbound(id){
          $.ajax({
              data:  {'idemail' : id},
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



      function imprimirCorreo(idemail){

          var nombreAgente = '<?php echo $sEjecutivo; ?>';

          window.open("email_print.php?idemail="+idemail+"&ejecutivo="+nombreAgente+"");

      }



function exportemail(idemail) {
	var tipoemail = $('#tipoemail').val();
	
	if(tipoemail == 'emailRecive'){
		window.open('export_email_eml.php?idemail='+idemail);
	} else {
		window.open('export_email_out_eml.php?idemail='+idemail);
	}
}


  </script>

</body>
</html>