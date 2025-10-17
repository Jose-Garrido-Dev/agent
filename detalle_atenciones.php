<?php
session_name('omegacrm');
session_start();

include($_SERVER['DOCUMENT_ROOT']."/config_omega.php");
include './user_status.php';
include './functions/testing.php';
include './fuentes.php';

write_log(print_r($_SESSION, true));

$recibo=$_POST['cod'];
//echo "POST:".$recibo;
?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<?PHP header("Content-type: text/html; charset=UTF-8"); ?>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>AGENTE OMEGA</title>
	
<style type="text/css">
.degradado4{
/* Permalink - use to edit and share this gradient: http://colorzilla.com/gradient-editor/#ffffff+0,f1f1f1+57,f1f1f1+57,f1f1f1+57,e1e1e1+59,f6f6f6+100 */
background: rgb(255,255,255); /* Old browsers */
background: -moz-linear-gradient(-45deg,  rgba(255,255,255,1) 0%, rgba(241,241,241,1) 57%, rgba(241,241,241,1) 57%, rgba(241,241,241,1) 57%, rgba(225,225,225,1) 59%, rgba(246,246,246,1) 100%); /* FF3.6-15 */
background: -webkit-linear-gradient(-45deg,  rgba(255,255,255,1) 0%,rgba(241,241,241,1) 57%,rgba(241,241,241,1) 57%,rgba(241,241,241,1) 57%,rgba(225,225,225,1) 59%,rgba(246,246,246,1) 100%); /* Chrome10-25,Safari5.1-6 */
background: linear-gradient(135deg,  rgba(255,255,255,1) 0%,rgba(241,241,241,1) 57%,rgba(241,241,241,1) 57%,rgba(241,241,241,1) 57%,rgba(225,225,225,1) 59%,rgba(246,246,246,1) 100%); /* W3C, IE10+, FF16+, Chrome26+, Opera12+, Safari7+ */
filter: progid:DXImageTransform.Microsoft.gradient( startColorstr='#ffffff', endColorstr='#f6f6f6',GradientType=1 ); /* IE6-9 fallback on horizontal gradient */
}

body, img{
    margin:0;
    padding:0;
}	
</style>	
	
	
<script type="text/javascript" src="js/jquery.js "></script>
<link href="datetable/css/jquery.dataTables.css" rel="stylesheet" type="text/css" />
<link rel="stylesheet" type="text/css" href="datetable/css/modalcentered.css">
<script type="text/javascript" src="datetable/js/jquery-1.12.3.js"></script>
<script type="text/javascript" src="datetable/js/jquery.dataTables.min.js"></script>
	


</head>

<body>
	
	
<table width="100%" border="0" cellpadding="0" cellspacing="0">
  <tbody>
    <tr> <!-- encabezado -->
      <td>
		<table width="100%" height="60" border="0" cellpadding="0" cellspacing="0" class="degradado4">
		<tr>	
			<td>
				<div align="center">&nbsp;&nbsp;</div>
	  		</td>
	  		<td>
		  		<div align="left">
					<img src="imagenes/OMEGA_CCS2.png" style="margin-top:5px;" alt="logo" width="200" height="58" />
		 		</div>
	  		</td>	
			<td width="80%">&nbsp;</td>
		</tr>	
		</table>	
	  </td>
    </tr>
	<tr>
		<td height="12" valign="top"><img src="imagenes/linea.png" alt="linea" width="100%" height="12" /></td>
    </tr>  
    <tr>  <!-- cuerpo -->
      <td>
				<br>
				<br>  
				<table width="80%" border="0" align="center">
				  <tbody>
					<tr>
					  <td>
						
							<div class="container Estilo4">
								<div class="row justify-content-center align-items-center">
									  <div class="col-xs-1">&nbsp;</div>	
									  <div class="col-xs-4">
										  <div class="Estilo157">
												INTERACCIÓN DE: 
												<select name="interaccion"  id="interaccion" onchange="actualiza_tipo_atenciones()" class="Estilo4">
													<?php 
														if ($_SESSION["voz_inb"] == 1)
														{

													?>	  <option value="anexo">ANEXO</option>  
														  <option value="voz">VOZ</option>
													<?php 
														}
														if ($_SESSION["email_inb"] == 1)
														{
													 ?>     <option value="correo">CORREO</option> 
													<?php 
														}
														if ($_SESSION["chat_inb"] == 1)
														{
													?>		<option value="chat">CHAT</option>
													<?php 
														}
														if (isset($_SESSION["wsp_inb"]) && $_SESSION["wsp_inb"] == 1)
														{	
													?>	 	<option value="wsp">WHATSAPP</option>
													<?php
														}
														if (isset($_SESSION["fb_inb"]) && $_SESSION["fb_inb"] == 1)
														{
													?>		<option value="fb">FACEBOOK</option>									
													<?php 
														}
														if (isset($_SESSION["ig_inb"]) && $_SESSION["ig_inb"] == 1)
														{	
													?>  	<option value="ig">INSTAGRAM</option>									
													<?php 
														}
													?> 
												</select>							  
										  </div>
									  </div>
									  <div class="col-xs-1">&nbsp;</div>
									  <div class="col-xs-3">
										  <div class="Estilo157">
												TIPO: 
												<select name="tipo_interaccion"  id="tipo_interaccion" onChange="buscar_atenciones();" class="Estilo4">
													<option value="entrada">ENTRADA</option>
													<option value="salida">SALIDA</option> 
												</select>						  
										  </div>
									  </div>
									  <div class="col-xs-3">&nbsp;</div>				  
								</div> 
								<br>
								<br>
								<br>   
								<div class="row">
									 <div class="col-xs-12">
											<table id="tabla_atenciones" class="display Estilo4" style="width:100%;">
											<thead>
												<tr>								
													<th><div align="center" class="Estilo3">ID</div></th>
												</tr>
												</thead>
												<tbody>
													<tr>
														<td><div align="center" class="Estilo4">&nbsp;1</div></td>
													</tr>	
												</tbody>	
											</table>	
									 </div>
								</div>		  
						  </div>
						  
						  
					  </td>
					</tr>
				  </tbody>
				</table>
		  
		  
	  </td>
    </tr>
    <tr>
      <td>&nbsp;</td>
    </tr>
    <tr>
      <td>&nbsp;</td>
    </tr>
    <tr>
      <td>&nbsp;</td>
    </tr>
    <tr>
      <td>&nbsp;</td>
    </tr>
    <tr>
      <td>&nbsp;</td>
    </tr>
    <tr>
      <td>&nbsp;</td>
    </tr>
    <tr>
      <td>&nbsp;</td>
    </tr>
    <tr>
      <td>&nbsp;</td>
    </tr>
  </tbody>
</table>	
</body>
	
<script>
$(document).ready(function() 
{   
    var tablaDatos = $('#tabla_atenciones').dataTable();
	buscar_atenciones();	
});
	
function actualiza_tipo_atenciones()
{
  console.log('**** Actualiza Tipo Atenciones ****'); 	
  var interaccion = $("#interaccion option:selected").val();
	
  $("#tipo_interaccion").empty();	
	
  switch (interaccion) 
  {
	 case "anexo": 	  
     case "voz":  
     case "correo": 		  
		  var newOption_1 = document.createElement('option');
 		  newOption_1.text = "ENTRADA";
 		  newOption_1.value = "entrada";
		  var dropDown = document.getElementById('tipo_interaccion');
		  dropDown.add(newOption_1, null);

		  var newOption_2 = document.createElement('option');
 		  newOption_2.text = "SALIDA";
 		  newOption_2.value = "salida";
		  var dropDown = document.getElementById('tipo_interaccion');
		  dropDown.add(newOption_2, null);
		  		  
          break;

	 case "chat": 
     case "fb": 
     case "wsp": 
     case "ig": 
		  var newOption_1 = document.createElement('option');
 		  newOption_1.text = "ENTRADA";
 		  newOption_1.value = "entrada";
		  var dropDown = document.getElementById('tipo_interaccion');
		  dropDown.add(newOption_1, null);		  
		  
		  break;		  
  }
	
  buscar_atenciones();	
}
	
function buscar_atenciones()
{
  console.log('**** Buscar Atenciones ****'); 	
  var interaccion = $("#interaccion option:selected").val();
  var tipo_interaccion = $("#tipo_interaccion option:selected").val();
  var solicitud = interaccion + "_" + tipo_interaccion; 	
  console.log("interaccion:"+interaccion+"/tipo:"+tipo_interaccion+"/solicitud:"+solicitud); 
  
  var columnas ="", titulos="",datos="";	
	
  switch (solicitud) 
  {
  	case "anexo_entrada":
					columnas = [{"data":"FECHA"},{"data":"ORIGEN"},{"data":"RESULTADO"},{"data":"DURACION"}];
		
					titulos = [{"title":"FECHA","className": "text-center","targets": 0},{"title": "ORIGEN","className": "text-center","targets": 1},{"title":"RESULTADO","className": "text-center","targets":2},{"title":"DURACION","className": "text-center","targets":3}];
					break;		  

  	case "anexo_salida":
					columnas = [{"data":"FECHA"},{"data":"DESTINO"},{"data":"RESULTADO"},{"data":"DURACION"}];
		
					titulos = [{"title":"FECHA","className": "text-center","targets": 0},{"title": "DESTINO","className": "text-center","targets": 1},{"title":"RESULTADO","className": "text-center","targets":2},{"title":"DURACION","className": "text-center","targets":3}];
					break;		  
		  		  
  	case "voz_entrada":
					columnas = [{"data":"ID"},{"data":"HORA"},{"data":"COLA"},{"data":"TELEFONO"},{"data":"NOMBRE"},{"data":"MOTIVO"},{"data":"SUB-MOTIVO"},{data:""}];
		
					titulos = [{"title":"ID","className": "text-center","targets": 0},{"title": "HORA","className": "text-center","targets": 1},{"title":"COLA","className": "text-center","targets":2},{"title":"TELEFONO","className": "text-center","targets":3},{"title":"NOMBRE","className": "text-center","targets":4},{"title":"MOTIVO","className": "text-center","targets":5},{"title":"SUB-MOTIVO","className": "text-center","targets":6},{'data':"ID","targets":7,title: '', "defaultContent": "<button>Editar Motivo</button>"}];

					//var datos = [{"ID":1,"HORA":"08:00","COLA": "PRUEBA","TELEFONO": "963515150","NOMBRE": "SYLVIA","MOTIVO": "VENTAS","SUB-MOTIVO": "COTIZACION","editar": "#"}];
		
					break;
		
  case "voz_salida":
					columnas = [{"data":"HORA"},{"data":"CAMPANA"},{"data":"TELEFONO"},{"data":"AGENTE"}];
		
					titulos = [{"title":"HORA","className": "text-center","targets": 0},{"title": "CAMPAÑA","className": "text-center","targets": 1},{"title":"TELEFONO","className": "text-center","targets":2},{"title":"AGENTE","className": "text-center","targets":3}];
		 			
					//var datos = [{"HORA":"10:55","CAMPANA":"PRUEBA","TELEFONO": "123","AGENTE": "JUAN"}];
		
					break;		

  case "correo_entrada":
					columnas = [{"data":"FECHA"},{"data":"COLA"},{"data":"DE"},{"data":"ASUNTO"},{"data":"ESTADO"}];
		
					titulos = [{"title":"FECHA","className": "text-center","targets": 0},{"title": "COLA","className": "text-center","targets": 1},{"title":"DE","className": "text-center","targets":2},{"title":"ASUNTO","className": "text-center","targets":3},{"title":"ESTADO","className": "text-center","targets":4}];
		 			
					//var datos = [{"FECHA":"10/01/2023","COLA":"PRUEBA","DE": "sylvia@omega.com","ASUNTO": "prueba entrada","ESTADO": "Pendiente"}];
		
					break;	

  case "correo_salida":
					columnas = [{"data":"FECHA"},{"data":"COLA"},{"data":"PARA"},{"data":"ASUNTO"}];
		
					titulos = [{"title":"FECHA","className": "text-center","targets": 0},{"title": "COLA","className": "text-center","targets": 1},{"title":"PARA","className": "text-center","targets":2},{"title":"ASUNTO","className": "text-center","targets":3}];
		 			
					//var datos = [{"FECHA":"10/01/2023","COLA":"PRUEBA","PARA": "sylvia@omega.com","ASUNTO": "prueba entrada"}];
		
					break;				
		
  case "chat_entrada":	
					columnas = [{"data":"CODIGO"},{"data":"HORA"},{"data":"COLA"},{"data":"ID_CLIENTE"},{"data":"NOMBRE"},{"data":"VER"}];
		
					titulos = [{"title":"CODIGO","className": "text-center","targets": 0},{"title": "HORA","className": "text-center","targets": 1},{"title":"COLA","className": "text-center","targets":2},{"title":"ID CLIENTE","className": "text-center","targets":3},{"title":"NOMBRE","className": "text-center","targets":4},{"title":"VER","className": "text-center","targets":5}];
		 			
					//var datos = [{"CODIGO":"WSLD123","HORA":"10:30","COLA": "PRUEBA","ID_CLIENTE": "136378465","NOMBRE": "SYLVIA","VER": "#"}];
		
					break;			

  case "wsp_entrada":	
					columnas = [{"data":"CODIGO"},{"data":"HORA"},{"data":"COLA"},{"data":"ID_CLIENTE"},{"data":"NOMBRE"},{"data":"VER"}];
		
					titulos = [{"title":"CODIGO","className": "text-center","targets": 0},{"title": "HORA","className": "text-center","targets": 1},{"title":"COLA","className": "text-center","targets":2},{"title":"ID CLIENTE","className": "text-center","targets":3},{"title":"NOMBRE","className": "text-center","targets":4},{"title":"VER","className": "text-center","targets":5}];
		 			
					//var datos = [{"CODIGO":"WSLD123","HORA":"10:30","COLA": "PRUEBA","ID_CLIENTE": "136378465","NOMBRE": "SYLVIA","VER": "#"}];
		
					break;		
		
  case "fb_entrada":	
					columnas = [{"data":"CODIGO"},{"data":"HORA"},{"data":"COLA"},{"data":"ID_CLIENTE"},{"data":"NOMBRE"},{"data":"VER"}];
		
					titulos = [{"title":"CODIGO","className": "text-center","targets": 0},{"title": "HORA","className": "text-center","targets": 1},{"title":"COLA","className": "text-center","targets":2},{"title":"ID CLIENTE","className": "text-center","targets":3},{"title":"NOMBRE","className": "text-center","targets":4},{"title":"VER","className": "text-center","targets":5}];
		 			
					//var datos = [{"CODIGO":"FB123","HORA":"10:30","COLA": "PRUEBA","ID_CLIENTE": "136378465","NOMBRE": "SYLVIA","VER": "#"}];
		
					break;		

  case "ig_entrada":	
					columnas = [{"data":"CODIGO"},{"data":"HORA"},{"data":"COLA"},{"data":"ID_CLIENTE"},{"data":"NOMBRE"},{"data":"VER"}];
		
					titulos = [{"title":"CODIGO","className": "text-center","targets": 0},{"title": "HORA","className": "text-center","targets": 1},{"title":"COLA","className": "text-center","targets":2},{"title":"ID CLIENTE","className": "text-center","targets":3},{"title":"NOMBRE","className": "text-center","targets":4},{"title":"VER","className": "text-center","targets":5}];
		 			
					//var datos = [{"CODIGO":"FB123","HORA":"10:30","COLA": "PRUEBA","ID_CLIENTE": "136378465","NOMBRE": "SYLVIA","VER": "#"}];
		
					break;		
				
}
	

$.ajax({
    	url: 'ajax_obtiene_atenciones.php',
    	type: 'POST',
    	dataType: 'text',
    	data: {'tipo_interaccion':solicitud},	    
    	success: function(data)
		{   
			//alert(data);
			datos = JSON.parse(data);
			
			$('#tabla_atenciones').DataTable().clear().destroy();	
			$('#tabla_atenciones').empty();
			
			tablaDatos = $('#tabla_atenciones').DataTable({
						"responsive": true,
						"columns": columnas,
						"columnDefs": titulos,
						"data": datos,
						"retrieve": true,
						"destroy": true
			});
			
			$('#tabla_atenciones tbody').on('click', 'button', function () {
     			var data = tablaDatos.row($(this).parents('tr')).data();
     			//alert(data.ID + "'s Port number is: " + data.MOTIVO);
				asigna_info(data.ID,'1');
			});
		},
		error: function(xhr,response2)
		{
			console.log(response2);
		}
});

}		
</script>			
</html>