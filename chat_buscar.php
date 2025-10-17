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
              <td>
                <table width="100%" border="0" cellspacing="0" cellpadding="0">
                  <tbody>
                   
                  <form action="detalle.php">
          <h4 style="font-family: Arial; font-size: 12px; color:#666666;"><strong>INTERACCIÓN DE: <select  onchange = "this.form.submit()" name="interaccion" style="font-family: Arial; font-size: 12px; color:#666666;" id="interaccion">
			  <option  <?php if ($_REQUEST['interaccion'] == "voz") {
          echo 'selected="selected"';?>
          <?php } ?>
        value="voz">VOZ</option>
        
			  <option 
        <?php if ($_REQUEST['interaccion'] == "correo") {
          echo 'selected="selected"';?>
          <?php } ?>
           value ="correo">CORREO</option>
        
			  <option 
        <?php if ($_REQUEST['interaccion'] == "chat") {
          echo "selected='selected'";?>
          <?php } ?>
          selected="selected" value="chat">CHAT</option>
			</select> </strong></h4>
          </form>
                    <tr>
                    <td width="21%" height="46" align="center"><a href="detalle.php?detalle=chat_entrada"><img src="imagenes/entrada_interaccion.png" width="40"  alt=""/></a></td>
              <td width="79%" align="left"><span class="Estilo4">Entrada</span></td>
                    </tr>
                    <tr>
                    <td width="21%" height="46" align="center"><a href="detalle_chat_buscar.php"><img src="imagenes/buscar_interaccion.png" width="40" alt=""/></a></td>
              <td width="79%" align="left"><span class="Estilo4">Buscar</span></td>
                    </tr>
                    
                  </tbody>
                </table>
                <h4>&nbsp;</h4>
              </td>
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
$texto ="SELECT queue_name,sitio FROM queue_member WHERE membername = '".$idagente."' AND tipo = 'chat'";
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
                    <label for="dateA">NOMBRE</label>
                    <input type="text" id="nombre_buscar" class="form-control" />
                </div>
            </div>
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
            <div class="col-xs-3">
                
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

		// console.log(page);
		// console.log(rows_view);
		var current_page = '<?php echo $current_page; ?>';
		var cola = $('#cola').val();
		var nombre = $('#nombre_buscar').val();
		var fechainicio = $('#dateA').val();
		var fechafin = $('#dateB').val();
	

          
          $.ajax({
              url: './ajax/ajax_chat_buscar.php',
              data: {
                  'cola': cola,
                  'nombre': nombre,
                  'fechainicio': fechainicio,
                  'fechafin': fechafin,
                  'current_page': current_page,
                  'page': page,
                  'rows_view': rows_view
              },
              type: 'POST',
              beforeSend: function () {
                  $(".loader").fadeIn("fast");
              },
              success: function (response) {
                  // console.log(response);
                  $('#email').empty();
                  $('#error_search').empty();
                  $('#email_list').empty();
                  $('#pagination').empty();
                //   if (response != 0 && response.data != 0) {
                //       $.each(response.data, function (key, value) {
                //           var email = '';
                //           email += '<a href="#" class="list-group-item" onclick="'+email_function+'(' + value["id"] + '); return false;">' +
                //               '<div class="row">' +
                //               '<div class="col-xs-12">' +
                //               '<span class="label label-default Estilo4 pull-right">' +
                //               'COLA: ' + value["qname"] + ' | SITIO: ' + value["nombre_sitio"];

                //           if (value["state"]=="5") {
                //               email += ' | ELIMINADO';
                //           }
                              
                //           email +='</span>' +
                //               '</div>' +
                //               '</div>' +
                //               '<div class="row">' +
                //               '<div class="col-xs-11">';


							  // if(tipoemail == 'emailRecive'){
								// email +='<h3 class="Estilo8"> De:' + value["correo_from"] + ' </h3>' +
								//   '</div>';
							  // } else {
								// email +='<h3 class="Estilo8"> Para:' + value["correo_to"] + ' </h3>' +
								//   '</div>';
							  // }
                          
                //           if (value["attach"]) {

                //               email += '<div class="col-xs-1 text-right">' +
                //                   '<span class="glyphicon glyphicon-paperclip"></span>' +
                //                   '</div></div>';

                //           } else {

                //               email += '<div class="col-xs-1 text-right"></div></div>';
                //           }


                //           email += '<div class="row">' +
                //               '<div class="col-xs-6 Estilo4" >' + stringCut(value["correo_subject"]) + ' ' +
                //               '</div>' +
                //               '<div class="col-xs-6 text-right">' +
                //               '<span class="Estilo4 ">' +
                //               '<span class="glyphicon glyphicon-download-alt" onclick="exportemail(\'' + value["id"] + '\')"></span>' + ' | ' +
                //               '<span class="glyphicon glyphicon-calendar" aria-hidden="true"></span> ' + value["fecha"] + ' | <span class="glyphicon glyphicon-time" aria-hidden="true"></span>' + value["hora"] + '' +
                //               '</span>' +
                //               '</div>' +
                //               '</div>' +

                //               '<div class="row"></div>' +
                //               '</a>';

                //           $('#email_list').append(email);
                //           ;

                //       });

                //       var pagination = '<nav aria-label="..."> <ul class="pagination pull-right">';

                //       if (response.previous_page) {
                //           pagination += '<li><a href="#" aria-label="Previous" onclick="pageNumInb(event,' + response.previous_page + ');return false;">Anterior</a></li>';
                //       } else {
                //           pagination += '<li class="disabled"><a href="#">Anterior</span></a></li>';
                //       }

                //       if (response.first != 1) {
                //           pagination += '<li><a href="#" onclick="pageNumInb(event,1);return false;">1</a></li>';
                //           pagination += '<li class="disabled"><a href="#">...</a></li>';
                //       }
                //       for (i = response.first; i <= response.last; i++) {
                //           if (page == i) {
                //               pagination += '<li class="active"><a href="#" onclick="pageNumInb(event,' + i + ');return false;">' + i + '</a></li>';
                //           } else {
                //               pagination += '<li class="page-item"><a href="#" onclick="pageNumInb(event,' + i + ');return false;">' + i + '</a></li>';
                //           }
                //       }
                //       if (response.last != response.pages) {
                //           pagination += '<li class="disabled"><a href="#">...</a></li>';
                //           pagination += '<li><a href="#" onclick="pageNumInb(event,' + response.pages + ');return false;">' + response.pages + '</a></li>';
                //       }
                //       if (response.next_page) {
                //           pagination += '<li><a href="#" onclick="pageNumInb(event,' + response.next_page + ');return false;">Siguiente</a></li>';
                //       } else {
                //           pagination += '<li class="disabled"><a href="#">Siguiente</a></li>';
                //       }


                //       pagination += '</nav> </ul>';

                //       $('#pagination').append(pagination);

                //   }else{


                //       $('#error_search').append('<div class="alert alert-warning alert-dismissible"><a href="#" class="close" data-dismiss="alert" aria-label="close">&times;</a>No se encontraron resultados..</div>');
                //   }

              },
              error: function (xhr, ajaxOptions, thrownError) {
                  // console.log(xhr.status);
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
              // console.log(string);
              string = string.substring(0,60);
              string += '...';
              return string;
          }else{

              return string;
          }
      }


   

    



   






  </script>

</body>
</html>