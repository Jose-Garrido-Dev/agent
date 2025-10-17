<?php

//if( isset($_SESSION['logged_in_user_rut']) == false ){
//	header("Location: indeex.php");
//	}
include "config.php";
?>
<?php
if(!isset($_SESSION))
{
session_start();
}  


$_SESSION['nombre1'] = $_GET["nombre"];
	
$_SESSION['qagent'] = "1";
$_SESSION['uniquee'] = $_GET["uniqueid1"];
$unique = $_GET["uniqueid1"];
$cliente = "";
$enlace_actual = 'http://'.$_SERVER['HTTP_HOST'].$_SERVER['REQUEST_URI'];

//include("./configchat.php");

	
	//echo $_SESSION['nombre_cliente'];
	//echo $_SESSION['tipo_cliente'];
	
	
	

?>
<?php
$nombre=$_SESSION["nombre"];
$anexo=$_SESSION['anexo'];
$sitio=$_SESSION['site'];
$idagente = $_SESSION['idagente'];

$headerphp=headers_list();
$esutf=0;

foreach ($headerphp as $x_pos => $x_valor) {
	if (strpos($x_valor,'charset=UTF-8')) {
		$esutf=1;
	}
}

if ($esutf==1) {
	$nombre=utf8_encode($nombre);
}
include './config.php';

/**************************************************************************************************/
mysqli_select_db($link, $db_report);

?>
<style type="text/css">


body {
	margin-left: 0px;
	margin-top: 0px;
	margin-right: 0px;
	margin-bottom: 0px;
}
.degradado3{
/* Permalink - use to edit and share this gradient: http://colorzilla.com/gradient-editor/#e5e5e5+-1,e5e5e5+0,f9f9f9+28,f1f1f1+52,f1f1f1+65,f1f1f1+70,d1d1d1+100,ffffff+100 */
background: rgb(229,229,229); /* Old browsers */
background: -moz-linear-gradient(top,  rgba(229,229,229,1) -1%, rgba(229,229,229,1) 0%, rgba(249,249,249,1) 28%, rgba(241,241,241,1) 52%, rgba(241,241,241,1) 65%, rgba(241,241,241,1) 70%, rgba(209,209,209,1) 100%, rgba(255,255,255,1) 100%); /* FF3.6-15 */
background: -webkit-linear-gradient(top,  rgba(229,229,229,1) -1%,rgba(229,229,229,1) 0%,rgba(249,249,249,1) 28%,rgba(241,241,241,1) 52%,rgba(241,241,241,1) 65%,rgba(241,241,241,1) 70%,rgba(209,209,209,1) 100%,rgba(255,255,255,1) 100%); /* Chrome10-25,Safari5.1-6 */
background: linear-gradient(to bottom,  rgba(229,229,229,1) -1%,rgba(229,229,229,1) 0%,rgba(249,249,249,1) 28%,rgba(241,241,241,1) 52%,rgba(241,241,241,1) 65%,rgba(241,241,241,1) 70%,rgba(209,209,209,1) 100%,rgba(255,255,255,1) 100%); /* W3C, IE10+, FF16+, Chrome26+, Opera12+, Safari7+ */
filter: progid:DXImageTransform.Microsoft.gradient( startColorstr='#e5e5e5', endColorstr='#ffffff',GradientType=0 ); /* IE6-9 */
}
.degradado4{
/* Permalink - use to edit and share this gradient: http://colorzilla.com/gradient-editor/#ffffff+0,f1f1f1+57,f1f1f1+57,f1f1f1+57,e1e1e1+59,f6f6f6+100 */
background: rgb(255,255,255); /* Old browsers */
background: -moz-linear-gradient(-45deg,  rgba(255,255,255,1) 0%, rgba(241,241,241,1) 57%, rgba(241,241,241,1) 57%, rgba(241,241,241,1) 57%, rgba(225,225,225,1) 59%, rgba(246,246,246,1) 100%); /* FF3.6-15 */
background: -webkit-linear-gradient(-45deg,  rgba(255,255,255,1) 0%,rgba(241,241,241,1) 57%,rgba(241,241,241,1) 57%,rgba(241,241,241,1) 57%,rgba(225,225,225,1) 59%,rgba(246,246,246,1) 100%); /* Chrome10-25,Safari5.1-6 */
background: linear-gradient(135deg,  rgba(255,255,255,1) 0%,rgba(241,241,241,1) 57%,rgba(241,241,241,1) 57%,rgba(241,241,241,1) 57%,rgba(225,225,225,1) 59%,rgba(246,246,246,1) 100%); /* W3C, IE10+, FF16+, Chrome26+, Opera12+, Safari7+ */
filter: progid:DXImageTransform.Microsoft.gradient( startColorstr='#ffffff', endColorstr='#f6f6f6',GradientType=1 ); /* IE6-9 fallback on horizontal gradient */
}

.icon-menu-left{
	height:65px;
	weight:65px;
}

.icon-menu-right{
	height:65px;
	weight:65px;
}
.menu-margin-left {
	margin-left: 20px;
}
.menu-margin-left {
	margin-right: 20px;
}
.menu-separator {
	margin-left: 34px;

}
</style>
<meta http-equiv="Content-type" content="text/html; charset=utf-8" />
<?php
include './fuentes.php';

$texto = "SELECT * FROM omega.contactos WHERE nombres = '" . $_SESSION['nombre1'] . "'";
$result_info = mysqli_query($link, $texto);
$fila_cliente2 = mysqli_fetch_array($result_info);	
$id = $fila_cliente2['id'];
$rut = $fila_cliente2['rut'];
$nombres_cl = $fila_cliente2['nombres'];
$direccion = $fila_cliente2['direccion'];
$correo_m = $fila_cliente2['correo'];
$telefono = $fila_cliente2['telefono'];
$empresa = $fila_cliente2['empresa'];


$texto1 = "SELECT * FROM omega_report.gestiones WHERE nombre_cliente = '" . $fila_cliente2['nombres'] . "'";
$result_info1 = mysqli_query($link, $texto1);





?>

<script type="text/javascript" src="js/jquery.js "></script>


<div>

			
				
				<?php
					$consulta4 = "SELECT * FROM omega.contactos  WHERE nombres = '".($_SESSION['nombre1']). "'";
					$resultmodal = mysqli_query($link, $consulta4);
					$fila_modal = mysqli_fetch_array($resultmodal);
					$rows_resultmodal = mysqli_num_rows($resultmodal);
				
					echo "<input type='hidden' value='". $fila_modal['nombres']  . "' id='nombremodal'></input>";
					echo "<input type='hidden' value='". $_SESSION['nombre1']   . "' id='nombremodal2'></input>";
					echo "<input type='hidden' value='". $unique  . "' id='unique_'></input>";
					echo "<input type='hidden' value='". $fila_modal['rut']  . "' id='rutmodal'></input>";
					echo "<input type='hidden' value='". $fila_modal['correo']  . "' id='correomodal'></input>";
					echo "<input type='hidden' value='". $fila_modal['empresa']  . "' id='empresamodal'></input>";
					echo "<input type='hidden' value='". $fila_modal['telefono']  . "' id='telefonomodal'></input>";
					echo "<input type='hidden' value='". $fila_modal['direccion']  . "' id='direccionmodal'></input>";
				
				
				echo "<div class='panel panel-default chat'><div class='panel-body' >
				<img src='imagenes/cliente_verde_chat.png' alt='logo' width='70px' style='float: left;   margin-top: 10px; margin-bottom: 10px;  margin-right: 10px;  margin-left: 10px;'/>";
				// if ($rows_resultmodal >= 1) {
				// }
				// if ($rows_resultmodal == 0){
				// 	echo "<a href='#' onclick='abrirmodall()' data-toggle='modal' data-target='#addcontacto'><img style='margin-left: 10px; margin-right: 10px; margin-top: 10px; float:right;' src='imagenes/add.png' alt='User Avatar' class='img-circle' width='60px'/></a>";
				//   }
				
				  $email_out = 1;
				if ($email_out == 1) {
				
					$consulta_email_out = "SELECT correo, telefono FROM omega.contactos  WHERE nombres = '".($_SESSION['nombre1']). "'";
					$result_email_out = mysqli_query($link, $consulta_email_out);
				  
					$fila_email_out = mysqli_fetch_array($result_email_out);
					if ($fila_email_out['correo'] != "" ) {
					  echo "<a href='#' onclick='redactar()'><img style='margin-left: 10px; margin-top: 10px; float:right; margin-right: 10px;' src='imagenes/correo_contacto_activo_chat.png' alt='User Avatar' class='img-circle' width='60px'/></a>";
				   echo "<input type='hidden' value='". $fila_email_out['correo']  . "' id='correo'></input>";
					}else {
					  echo "<a href='#' onclick='redactar1()'><img style='margin-left: 10px; margin-top: 10px; float:right; margin-right: 10px;' src='imagenes/correo_contacto_inactivo_chat.png' alt='User Avatar' class='img-circle' width='60px'/></a>";
				  
					}
				  
				  }
				  $voz_out = 1;
				  if ($voz_out == 1) {
					
				  
					$consulta_voz_out = "SELECT telefono,rut,nombres FROM omega.contactos  WHERE nombres = '".($_SESSION['nombre1']). "'";
					$result_voz_out = mysqli_query($link, $consulta_voz_out);
				  
					$fila_voz_out = mysqli_fetch_array($result_voz_out);
					if ($fila_voz_out['telefono'] != "" ) {
					
						echo "<input type='hidden' value='". $fila_voz_out['telefono'] . "' id='telefono_1'></input>";
						echo "<input type='hidden' value='". $fila_voz_out['rut'] . "' id='rut_1'></input>";
						echo "<input type='hidden' value='". $fila_voz_out['nombres'] . "' id='nombres_1'></input>";
					  echo "<a href='#' onclick='llamar(" . $fila_voz_out['telefono'] . ")' data-toggle='modal' data-target='#modaldetalle1' ><img style='margin-left: 10px; margin-top: 10px; float:right;' src='imagenes/llamarcontacto_activo_chat.png' alt='User Avatar' class='img-circle' width='60px'/></a>";
				  
					}else{
					  echo "<a href='#' onclick='llamar()' data-toggle='modal' data-target='#modaldetalle2'><img style='margin-left: 10px; margin-top: 10px; float:right;' src='imagenes/llamarcontacto_inactivo_chat.png' alt='User Avatar' class='img-circle' width='60px'/></a>";
				  
					}
				  
				  }
				
				echo "<h3  style='float: left; margin-top: 30px; margin-bottom: 10px;  margin-right: 10px;  margin-left: 10px;'>
				<strong> &nbsp;" . $_SESSION['nombre1'] .  "</strong> </h3></div>
				<a href='#' onclick='cerrar_chat()' data-toggle='modal' data-target='#cerrarchat' ><img src='imagenes/cerrar_chat.png' alt='logo' width='60px'  style=' margin-top: 10px;  align: center;    margin-left: 250px;'   '/></a>
				</div>";
				
				
				?>
		  </div>

		
				
						
					  

			 <td height="12" valign="top" colspan="4"><img src="imagenes/linea.png" alt="linea" width="100%" height="12" /></td>
			 <div>
			 <script>
		





</script>
<!DOCTYPE html>
<html>
<head>
	<title></title>
	<?PHP header("Content-type: text/html; charset=UTF-8"); ?>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
	<link rel="stylesheet" href="css1/bootstrapp.min.css" integrity="" crossorigin="anonymous">
	<script  src="jquery1/jquery-3.3.1.min.js"  crossorigin="anonymous"></script>
	<script src="jspdf1/jspdf.min.js"></script>
	<script src="jquery1/jquery-3.3.1.js" integrity=""  crossorigin="anonymous"></script>
	<link href="css/dataTables/jquery.dataTables.min.css"  rel="stylesheet"  >
	<link href="css/dataTables/jquery.dataTables.min.css"  rel="stylesheet"  >
    <script src="./js/fontawesome-all.min.js"></script>
	<script type="text/javascript">

		var a = 1;
	
		var div = "";
		var mensajenuevo = 0;
		var scroll_tamaño = "";
		var scroll_top = "";
		setTimeout('scrollAbajo()',1500);

		function ajax(){
			
			var req = new XMLHttpRequest();
			var xhr_sonido = new XMLHttpRequest();
			var req_chat = new XMLHttpRequest();
			var xhr = new XMLHttpRequest();
			req.onreadystatechange = function(){
			if (req.readyState == 4 && req.status == 200) {
				document.getElementById('chat').innerHTML = req.responseText;
				if (a == 1) {
					console.log("hola");
					div = req.responseText;
					a = 2;
					scrollAbajo();
					//console.log(div);
				}

				if (div == req.responseText) {
					
				} else {
					
					scrollAbajo();
					div = req.responseText;
				}
				
				
				
				}
			}
			req_chat.onreadystatechange = function(){
			if (req_chat.readyState == 4 && req_chat.status == 200) {	
			document.getElementById('estado_chat').innerHTML = req_chat.responseText;

				}
			}
			xhr.onreadystatechange = function(){
			if (xhr.readyState == 4 && xhr.status == 200) {	
			document.getElementById('estado_mensaje').innerHTML = xhr.responseText;

				}
			}
		
		
			xhr_sonido.onreadystatechange = function(){
			if (xhr_sonido.readyState == 4 && xhr_sonido.status == 200) {	
			document.getElementById('sonido').innerHTML = xhr_sonido.responseText;

				}
			}
			xhr_sonido.open('GET', 'chat_sonido_div.php', true);
			xhr_sonido.send();

			req.open('GET', 'chat_ventana_caja_chat.php', true);
			req.send();
			req_chat.open('GET', 'chat_req_chat.php', true);
			req_chat.send();
			xhr.open("GET", "chat_escribiendo.php");
			xhr.send();
			
			scroll_tamaño = document.getElementById('chatlog').scrollHeight;
			scroll_top = document.getElementById('chatlog').scrollTop;
			console.log(scroll_top);
			//console.log(scroll_tamaño);
		}
		function abrirmodall() {
	var nombremodal2 = document.getElementById("nombremodal2").value;
	var rutmodal2 = document.getElementById("rutmodal").value;
	if(nombremodal2 == "Desconocido") {
		var inputNombre = document.getElementById("nombres2");
    inputNombre.value = "";
	

	}else{
		var inputNombre = document.getElementById("nombres2");
        inputNombre.value = nombremodal2;
		var inputrut = document.getElementById("rut2");
    	inputrut.value = rutmodal2;
	}

	

}


		
		//linea que hace que se refreseque la pagina cada segundo
		setInterval(function(){ajax();}, 1500);
		setInterval(function(){estado();}, 1500);
		//setInterval(function(){scrollAbajo();}, 10000);
		//setInterval(function(){sound();}, 1000)
	</script>
	<style>
	.columna {
  width:70%;
  float:left;
}
.columna1 {
  width:30%;
  float:left;
  
  
}

@media (max-width: 500px) {
  
  .columna {
    width:auto;
    float:none;
  }
  .columna1 {
    width:auto;
    float:none;
  }
  
}
	
	
	</style>
</head>
<body>

<div class="modal fade" id="cerrarchat" tabindex="-1" role="dialog" aria-labelledby="myModalLabel3">
      <div class="modal-dialog" role="document">
        <div class="modal-content">
          <div class="modal-header">
		  <h5 style="margin-left: 140px;" class="modal-title" id="myModalLabel2">Terminar Conversación</h5>
			<button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>

          </div>
          <div class="modal-body">

                <div class="row">
                    <div class="col-xs-12">
                         <h6>&nbsp;¿Desea terminar la conversación?</h6>
                        <input type="hidden" name="deleteMldId" id="deleteMldId" value="">
                    </div>

                </div>

          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-default" data-dismiss="modal">NO</button>
            <button type="submit" class="btn" onclick="finalizar_chat()">SI</button>
          </div>
        </div>
      </div>
    </div>
<div class="modal fade" id="addcontacto" tabindex="-1" role="dialog" aria-labelledby="myModalLabel1">
      <div class="modal-dialog" role="document">
        <div class="modal-content">
          <div class="modal-header">
            <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
			<h5 style="margin-left: 170px;" class="modal-title" id="myModalLabel2">Crear Contacto</h5>
          </div>
          <div class="modal-body">

                <div class="row">
                    <div class="col-xs-6">
                        <form id="contactForm1">
                            <div class="form-group">
                                <label for="nombres">RUT:</label><br>
                                <input type="text" name="rut2" id="rut2" size="50px">
                            </div>
                            <div class="form-group">
                                <label for="nombres">Nombres:</label><br>
                                <input type="text" name="nombres2"  id="nombres2" size="50px">
                            </div>
                            <div class="form-group">
                                <label for="correo">Correo:</label><br>
                                <input type="text"  name="correo2"  id="correo2" size="50px">
                            </div>
                            <div class="form-group">
                                <label for="correo">Empresa:</label><br>
                                <input type="text"  name="empresa2" id="empresa2" size="50px">
                            </div>
                            <div class="form-group">
                                <label for="telefono">Teléfono:</label><br>
                                <input type="text"   name="telefono2" id="telefono2" size="50px">
                            </div>
                            <div class="form-group">
                                <label for="direccion">Dirección:</label><br>
                                <input type="text"  name="direccion2" id="direccion2"  size="50px">
                            </div>

                        </form>
                    </div>
                </div>
				
            <br>
                <div id="errors_create"></div>
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-default" data-dismiss="modal">Cerrar</button>
            <button type="submit"  name="add_contact" id="saveCreateForm" class="btn" >Guardar Contacto</button>
         
        </div>
      </div>
    </div>
	</div>
<div class="columna">
<div class="container">
<div id="estado_chat"></div>
<P>
<div id="sonido"></div>
<p>
<h5 align="center" style="color: #5A5A5A;margin-left: 2em;" >CONVERSACIÓN EN LINEA.<a type='button' class='close' data-toggle='tooltip' data-placement='bottom' title='Descargar PDF' aria-label='Close' href="javascript:PDF()" style="margin-right: 10px;float: right;"class="button"><img src="imagenes/download.png"  width="24px"></a>
	
</h5>
<p>
<div class="container" onscroll="scroll()" id="chatlog" style="padding: 3px 10px;
  border: DarkGray  1px solid;
  border-radius: 20px; overflow-x:hidden; overflow-y:initial;  height:370px;">
			<div id="caja-chat">
				<div id="chat"></div>
			</div>
		</div>
		<div class="container" style="height: 10px;"><label id="estado_mensaje"></label></div>
		<form  method="POST">
		<div class="modal fade" id="exampleModal"   tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
			<div class="modal-dialog" role="document">
				<div class="modal-content">
				<div class="modal-header">
					<h5 class="modal-title" id="exampleModalLabel">Cerrar</h5>
					<button type="button" class="close" data-dismiss="modal" aria-label="Close">
					<span aria-hidden="true">&times;</span>
					</button>
				</div>
				<div align="justify" class="modal-body">
					¿Está seguro que desea terminar la conversación? En caso de querer el respaldo de la conversación presione Guardar y Cerrar.
				</div>
				<div class="modal-footer">
					<button type="button" class="btn btn-secondary" data-dismiss="modal">Cancelar</button>
					<a id="pdfclick" href="javascript:PDF()" class="btn btn-primary">Guardar</a>
					<button type="submit" onclick="cerrar_()" name="cerrar" class="btn btn-primary">Aceptar</button>	
				</div>
				</div>
			</div>
			</div>
	</form>	

	<form  method="POST">
		<div class="modal fade" id="chat_finalizadoModal"   tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
			<div class="modal-dialog" role="document">
				<div class="modal-content">
				<div class="modal-header">
					<h5 class="modal-title" id="exampleModalLabel">El chat ha finalizado.</h5>
					
					
				</div>
				<div align="justify" class="modal-body">
				<img src="imagenes/call-center.png"  class="rounded mx-auto d-block" width="30%">
				Esperamos haber solucionado sus dudas; no obstante, si tiene más preguntas, póngase en contacto con nosotros. 
				</div>
				<div class="modal-footer">
				
					<a id="pdfclick" href="javascript:PDF()" class="btn btn-primary">Guardar</a>
					<button type="submit" name="cerrar_chat" class="btn btn-primary">Aceptar</button>	
				</div>
				</div>
			</div>
			</div>
	</form>	
	<div class="card">	
			<div class="card-body">
			
			<div class="input-group mb-3">
					<textarea maxlength="1000"  onkeypress="return checkearTecla(event)" id="textarea" onclick="mensajeestado()" value="message" class="form-control" name="mensaje" placeholder="Escribe algo"></textarea>
				<div class="input-group-append">
					<button  id="submit" class="btn btn-secondary" value="enviar" type="submit" onclick="insert()" name="enviar" ><img src="imagenes/send.png" width="30"></button>
				</div>
				
				<input type="hidden" id="unique" value="<?php echo $unique?>">

			</div>
			</div>
			</div>
			</div>
</div>
<div class="columna1" >
<p>
<h5 align="center" style="color: #5A5A5A;margin-left: 1em;" >INFORMACIÓN CLIENTE
</h5><p>
<div class="container" style="padding: 3px 10px;margin-right: 2em;
  border: DarkGray  1px solid;
  border-radius: 20px; overflow-x:hidden; overflow-y:initial;  height:300px;">


<table class="table">

<tbody>
 
  <tr>
   
	<td><strong>RUT</strong></td>
	<td>:</td>
	<td ><?php echo $rut;?></td>
	
  </tr>
  <tr>
   
	<td><strong>Nombre</strong></td>
	<td>:</td>
	<td ><?php echo $_SESSION['nombre1'] ;?></td>
	
  </tr>
  <tr>
   
	<td><strong>Direccion</strong></td>
	<td>:</td>
	<td ><?php echo $direccion;?></td>
	
  </tr><tr>
   
   <td><strong>Telefono</strong></td>
   <td>:</td>
   <td ><?php echo $telefono;?></td>
   
 </tr>
 <tr>
   
	<td><strong>Correo</strong></td>
	<td>:</td>
	<td ><?php echo $correo_m;?></td>
	
  </tr>
  <tr>
   
   <td><strong>Empresa</strong></td>
   <td>:</td>
   <td ><?php echo $empresa;?></td>
   
 </tr>
 <tr>
   
   <td><strong>Interacción</strong></td>
   <td>:</td>
   <td >CHAT</td>
   
 </tr>
 <tr>
   
   <td><strong>Tipo</strong></td>
   <td>:</td>
   <td >Entrada</td>
   
 </tr>

</tbody>
</table>

</div>

<?php if ($_SESSION['nombre1'] == "Desconocido") {
		echo "<a href='#' style='float:right; margin-right: 20px;' data-toggle='modal' data-target='#editarContactoModal1'><p>Agregar Contacto</p></a>";

}else{
	echo "<a href='#' style='float:right; margin-right: 20px;' data-toggle='modal' data-target='#editarContactoModal1'><p>Editar</p></a>";
}?>

<p>
<h5 align="center" style="color: #5A5A5A;margin-left: 1em;" >Última Atención
</h5>

<div class="container" style="margin-right: 2em;
  border: DarkGray  1px solid;
  border-radius: 20px; overflow-x:initial; overflow-y:hidden;  height:100px;">


<table class="table">

<tbody>
<tr>
   
   <td><strong>FECHA</strong></td>
   <td><strong>AGENTE</strong></td>
   <td ><strong>COLA</strong></td>
 </tr>

 <?php $rows_resultmodal1 = mysqli_num_rows($result_info1);
if ($rows_resultmodal1 >= 1) {
	while($fila_cliente21 = mysqli_fetch_array($result_info1)) : ?>
		<tr>
		 
		  <td><?php echo $fila_cliente21['fecha'];?></td>
		  
		  <td ><?php echo $fila_cliente21['ejecutivo'];?></td>
		  
		  <td><?php echo $fila_cliente21['cola'];?></td>
		  
		</tr>
	  
		
		<?php endwhile; ?>
		<?php 
	}
	
	if ($rows_resultmodal1 == 0){?>
		<tr>
		 
		  <td><?php echo "SIN";?></td>
		  
		  <td ><?php echo "REGISTROS"?></td>
		  
		  <td><?php echo "ANTERIORES";?></td>
		  
		</tr>
		<?php 
	  }
	  ?>


 </tr>
</tbody>

</table>

</div>

</div>
<a href='#' style="float:right; margin-right: 20px;" data-toggle='modal' data-target='#atenciones'><p>Ver Todas</p></a>

<div class="modal fade" id="atenciones" tabindex="-1" role="dialog" aria-labelledby="myModalLabel"
  aria-hidden="true">

  <!-- Change class .modal-sm to change the size of the modal -->
  <div class="modal-dialog modal-lg" role="document">


    <div class="modal-content">
      <div class="modal-header">
	  <h5 style="margin-left: 280px;" class="modal-title" id="myModalLabel2">Atenciones del Contacto</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">
	  <table class="table table-hover">
  <thead>
    <tr>
      <th scope="col">#</th>
      <th scope="col">FECHA</th>
      <th scope="col">EJECUTIVO</th>
      <th scope="col">TIPO</th>
	  <th scope="col">MOTIVO</th>
	  <th scope="col">SUBMOTIVO</th>
	  <th scope="col">COLA</th>
	  <th scope="col">RUT</th>
	  <th scope="col">NOMBRE</th>

    </tr>
  </thead>
  <tbody>
  <?php $consulta_modal_gestiones = "SELECT * FROM omega_report.gestiones WHERE nombre_cliente = '". $_SESSION['nombre1'] ."'";
  $result_info1_gestiones = mysqli_query($link, $consulta_modal_gestiones);
   while($fila_cliente22 = mysqli_fetch_array($result_info1_gestiones)) : ?>
    <tr>
      <th ><?php echo $fila_cliente22['id'];?></th>
      <th ><?php echo $fila_cliente22['fecha'];?></th>
      <th scope="col"><?php echo $fila_cliente22['ejecutivo'];?></th>
      <th scope="col"><?php echo $fila_cliente22['tipo'];?></th>
	  <th scope="col"><?php echo $fila_cliente22['motivo'];?></th>
	  <th scope="col"><?php echo $fila_cliente22['submotivo'];?></th>
	  <th scope="col"><?php echo $fila_cliente22['cola'];?></th>
	  <th scope="col"><?php echo $fila_cliente22['id_cliente'];?></th>
	  <th scope="col"><?php echo $fila_cliente22['nombre_cliente'];?></th>
    </tr>
	<?php endwhile; ?>
  </tbody>
</table>
      </div>
      <div class="modal-footer">
	  <button type="button" class="btn btn-default" data-dismiss="modal">Cerrar</button>
      </div>
    </div>
  </div>
</div>

<div class="modal fade" id="editarContactoModal1" tabindex="-1" role="dialog" aria-labelledby="myModalLabel2">
      <div class="modal-dialog" role="document">
        <div class="modal-content">
          <div class="modal-header">
		  <h5 style="margin-left: 170px;" class="modal-title" id="myModalLabel2">Editar Contacto</h5>
			<button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>

          </div>
          <div class="modal-body">

                <div class="row">
                    <div class="col-xs-6">
                          <form id="contactForm2">
                            <div class="form-group">
                                <label  style="margin-left:10px;" for="nombres">Nombre:</label><br>
                                <input type="text" style="margin-left:10px;" value="<?php echo $_SESSION['nombre1'] ;?>" name="editNombres" id="editNombres" size="50px">
                            </div>
                      
                            <div class="form-group">
                                <label  style="margin-left:10px;"for="correo">Correo:</label><br>
                                <input  style="margin-left:10px;" type="text" value="<?php echo $correo_m ;?>"  name="editCorreo" id="editCorreo" size="50px">
                            </div>
                            <div class="form-group">
                                <label  style="margin-left:10px;" for="correo">Empresa:</label><br>
                                <input  style="margin-left:10px;" type="text" value="<?php echo $empresa ;?>" name="editEmpresa" id="editEmpresa" size="50px">
                            </div>
                            <div class="form-group">
                                <label  style="margin-left:10px;" for="telefono">Teléfono:</label><br>
                                <input  style="margin-left:10px;" type="text" value="<?php echo $telefono ;?>" name="editTelefono" id="editTelefono" size="50px">
                            </div>
                            <div class="form-group">
                                <label  style="margin-left:10px;" for="direccion">Dirección:</label><br>
                                <input style="margin-left:10px;" type="text"  value="<?php echo $direccion ;?>" name="editDireccion" id="editDireccion" size="50px">
                            </div>
                                <input type="hidden" name="editMldId" id="editMldId" value="<?php echo $id ;?>">
                        </form>
                    </div>
                </div>
            <br>
                <div id="errors_edit"></div>
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-default" data-dismiss="modal">Cerrar</button>
            <button type="submit" class="btn" id="saveEditForm">Editar Contacto</button>
          </div>
        </div>
      </div>
    </div>

<div class="modal fade" width="900" id="modaldetalle1" tabindex="-1" role="dialog" aria-labelledby="myModalLabel1">

	  
	  
	  <div class="modal-dialog" role="document">
        <div class="modal-content">
          <div class="modal-header">
		  <h5 style="margin-left: 170px;" class="modal-title" id="myModalLabel2"><strong>Llamar Contacto</strong></h5>
            <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
			
          <p>
		  </div>
		
		  <iframe height="220" src="llamadosalida_rut.php?rut=<?php echo $fila_modal['rut'];?>&nombre=<?php echo $fila_modal['nombres'];?>&telefono=<?php echo $fila_modal['telefono'];?>&url=<?php echo $enlace_actual . "&nombre=" . $fila_modal['nombres'];?>"></iframe>
		  <!-- <form action="guardarsalida_rut.php" method="post">
	  <table width="560"  border="0" align="left" cellpadding="0" cellspacing="0">
	 
	
	  <tr>
		<td>&nbsp;</td>
		<td colspan="4"><table width="85%" height="208" border="0" cellpadding="0" cellspacing="0">
		  <tr>
			<td height="23" colspan="3" bgcolor="<?php echo $fondo2;?>">&nbsp;</td>
		  </tr>
		  <tr>
			<td width="36%" height="33" valign="middle" bgcolor="<?php echo $fondo4;?>"><div align="right" class="Estilo31">Rut : </div></td>
			<td width="1%" valign="middle" bgcolor="<?php echo $fondo4;?>">&nbsp;</td>
			<td width="53%" valign="middle" bgcolor="<?php echo $fondo4;?>" class="Estilo33"><input <?php if ($voz_out == 1) {
			echo"disabled";} ?> name="rut" id="rut11" type="text" class="Estilo33" size="20" maxlength="20" /></td>
		  </tr>
		  <tr>
			<td width="36%" height="33" valign="middle" bgcolor="<?php echo $fondo4;?>"><div align="right" class="Estilo31">Nombre : </div></td>
			<td width="1%" valign="middle" bgcolor="<?php echo $fondo4;?>">&nbsp;</td>
			<td width="53%" valign="middle" bgcolor="<?php echo $fondo4;?>" class="Estilo33"><input <?php if ($voz_out == 1) {
			echo"disabled"; } ?> name="nombre_cliente" id="nombre11" type="text" class="Estilo33" size="20" maxlength="20" />

			<input name="outtabla" type="hidden" value ="<?php echo $table; ?>" /> 
			<input name="id_random" id="id_random" type="hidden" value ="<?php echo $id_random; ?>" /></td>

		  </tr>
		  <tr>
			<td height="41" bgcolor="<?php echo $fondo4;?>" class="Estilo31"><div align="right">Numero de Telefono   : </div></td>
			<td bgcolor="<?php echo $fondo4;?>" class="Estilo31">&nbsp;</td>
			<td bgcolor="<?php echo $fondo4;?>">
			<table width="100%" border="0" cellpadding="0" cellspacing="0"><tr>
		
			<td width="60%"><input type="text" value="" id="telefono11" size="20" maxlength="20" /></td>
			<td width="40%" valign="middle" bgcolor="<?php echo $fondo4;?>" class="Estilo33"><?php
				echo '<div  title="Marcar" style="cursor: pointer;" onclick="marcar($(\'#telefono\').val(),$(\'#rut\').val(),$(\'#nombre_cliente\').val())">';
				echo '<img src="./imagenes/telefono.png" width="30" height="30" border="0" />';
				echo '</div>';
			?></td>
		    </tr>
		    </table></td>
		    </tr>
		  <tr>
			<td height="41" bgcolor="<?php echo $fondo4;?>" class="Estilo31"><div align="right">Resultado del Discado    : </div></td>
			<td bgcolor="<?php echo $fondo4;?>" class="Estilo31">&nbsp;</td>
			<td bgcolor="<?php echo $fondo4;?>"><select style="margin-left:3px; width:185px;" name="discado" class="Estilo33" id="discado">
			  <option value="Contactado">Contactado</option>
			  <option value="No Contactado">No Contactado</option>
			  <option value="Venta Cerrada">Venta Cerrada</option>
			</select>
			</td>
		  </tr>		  
		  <tr>
			<td height="37" colspan="4" bgcolor="<?php echo $fondo2;?>"><div align="center">
			  <input name="Submit" type="submit" class="Estilo31" value="Guardar Registro" />
			</div></td>
		  </tr>
		</table></td>
	  </tr>
	  
	</table>
	</form> -->
                
            <br>
                <div id="errors_create"></div>
          
        	
				</div>
        </div>
      </div>

	  <div class="modal fade" width="900" id="modaldetalle2" tabindex="-1" role="dialog" aria-labelledby="myModalLabel1">

	  <div class="modal-dialog" role="document">
        <div class="modal-content">
          <div class="modal-header">
		  <h5 style="margin-left: 170px;" class="modal-title" id="myModalLabel2"><strong>Llamar Contacto</strong></h5>
            <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
			
          <p>
		  </div>
		
		  <iframe height="220" src="llamadosalida_rut2.php?rut=<?php echo $fila_modal['rut'];?>&nombre=<?php echo $fila_modal['nombres'];?>&telefono=<?php echo $fila_modal['telefono'];?>&url=<?php echo $enlace_actual . "&nombre=" . $fila_modal['nombres'];?>"></iframe>
		  <!-- <form action="guardarsalida_rut.php" method="post">
	  <table width="560"  border="0" align="left" cellpadding="0" cellspacing="0">
	 
	
	  <tr>
		<td>&nbsp;</td>
		<td colspan="4"><table width="85%" height="208" border="0" cellpadding="0" cellspacing="0">
		  <tr>
			<td height="23" colspan="3" bgcolor="<?php echo $fondo2;?>">&nbsp;</td>
		  </tr>
		  <tr>
			<td width="36%" height="33" valign="middle" bgcolor="<?php echo $fondo4;?>"><div align="right" class="Estilo31">Rut : </div></td>
			<td width="1%" valign="middle" bgcolor="<?php echo $fondo4;?>">&nbsp;</td>
			<td width="53%" valign="middle" bgcolor="<?php echo $fondo4;?>" class="Estilo33"><input <?php if ($voz_out == 1) {
			echo"disabled";} ?> name="rut" id="rut11" type="text" class="Estilo33" size="20" maxlength="20" /></td>
		  </tr>
		  <tr>
			<td width="36%" height="33" valign="middle" bgcolor="<?php echo $fondo4;?>"><div align="right" class="Estilo31">Nombre : </div></td>
			<td width="1%" valign="middle" bgcolor="<?php echo $fondo4;?>">&nbsp;</td>
			<td width="53%" valign="middle" bgcolor="<?php echo $fondo4;?>" class="Estilo33"><input <?php if ($voz_out == 1) {
			echo"disabled"; } ?> name="nombre_cliente" id="nombre11" type="text" class="Estilo33" size="20" maxlength="20" />

			<input name="outtabla" type="hidden" value ="<?php echo $table; ?>" /> 
			<input name="id_random" id="id_random" type="hidden" value ="<?php echo $id_random; ?>" /></td>

		  </tr>
		  <tr>
			<td height="41" bgcolor="<?php echo $fondo4;?>" class="Estilo31"><div align="right">Numero de Telefono   : </div></td>
			<td bgcolor="<?php echo $fondo4;?>" class="Estilo31">&nbsp;</td>
			<td bgcolor="<?php echo $fondo4;?>">
			<table style="display:none;" width="100%" border="0" cellpadding="0" cellspacing="0"><tr>
		
			<td width="60%"><input type="text" value="" id="telefono11" size="20" maxlength="20" /></td>
			<td width="40%" valign="middle" bgcolor="<?php echo $fondo4;?>" class="Estilo33"><?php
				echo '<div title="Marcar" style="cursor: pointer;" onclick="marcar($(\'#telefono\').val(),$(\'#rut\').val(),$(\'#nombre_cliente\').val())">';
				echo '<img src="./imagenes/telefono.png" width="30" height="30" border="0" />';
				echo '</div>';
			?></td>
		    </tr>
		    </table></td>
		    </tr>
		  <tr>
			<td height="41" bgcolor="<?php echo $fondo4;?>" class="Estilo31"><div align="right">Resultado del Discado    : </div></td>
			<td bgcolor="<?php echo $fondo4;?>" class="Estilo31">&nbsp;</td>
			<td bgcolor="<?php echo $fondo4;?>"><select style="margin-left:3px; width:185px;" name="discado" class="Estilo33" id="discado">
			  <option value="Contactado">Contactado</option>
			  <option value="No Contactado">No Contactado</option>
			  <option value="Venta Cerrada">Venta Cerrada</option>
			</select>
			</td>
		  </tr>		  
		  <tr>
			<td height="37" colspan="4" bgcolor="<?php echo $fondo2;?>"><div align="center">
			  <input name="Submit" type="submit" class="Estilo31" value="Guardar Registro" />
			</div></td>
		  </tr>
		</table></td>
	  </tr>
	  
	</table>
	</form> -->
                
            <br>
                <div id="errors_create"></div>
          
        	
				</div>
        </div>
      </div>
</body>

















<script>
		//TOOLTIPS
		$(function () {
			$('[data-toggle="tooltip"]').tooltip()
			})

			$("#saveEditForm").click(function() {

var nombres = $('#editNombres').val();
var correo =  $('#editCorreo').val();
var empresa = $('#editEmpresa').val();
var telefono = $('#editTelefono').val();
var direccion = $('#editDireccion').val();
var id = $('#editMldId').val();
var idagente = '<?php echo $idagente;  ?>';
console.log(nombres);
console.log(correo);
console.log(empresa);
console.log(telefono);
console.log(direccion);
console.log(id);
console.log(idagente);



$.ajax({
	url: './ajax/ajax_email_directorioedit.php',
	type: 'POST',
	data: {'nombres': nombres,'correo': correo, 'empresa': empresa, 'telefono': telefono, 'direccion': direccion, 'idagente': idagente,'id': id},
	success: function(data){
		console.log(data);
		if(data == 'Error1062'){
			$('#errors_edit').html('<p>El contacto ya existe en el directorio</p>');
		} else {
			$('#errors_edit').html('<p>'+ data +'</p>');
		}
	   if(data == 1){
		   $('#contactForm2')[0].reset();
		   $('#editarContactoModal').modal('toggle');
		   

	   }
	},
	error: function(xhr,response2){
		console.log(response2);
	}
	
});
location.reload();
});
		

 // Funcion que se encarga de al presionar el boton enter (13) hace presionar el boton submit del formulario
	function checkearTecla(e)
	{
		if(e.keyCode == 13) {
			
			document.getElementById("submit").click(); // envío el formulario
			$("#textarea").val("");
			document.getElementById("textarea").blur(); 
			return true;
		}

	}
		//funcion que se encarga de trasformar datos a PDF
    function PDF() {
        var pdf = new jsPDF('p', 'pt', 'letter');

        source = $('#caja-chat')[0];

        specialElementHandlers = {

            '#bypassme': function (element, renderer) {
                return true
            }
        };
        margins = {
            top: 20,
            bottom: 20,
            left: 40,
            width: 522
        };

        pdf.fromHTML(
            source, // HTML string or DOM elem ref.
            margins.left, // x coord
            margins.top, { // y coord
                'width': margins.width, // max width of content on PDF
                'elementHandlers': specialElementHandlers
            },

            function (dispose) {
			var hoy = new Date();
			var dd = hoy.getDate();
			var mm = hoy.getMonth()+1; //hoy es 0!
			var yyyy = hoy.getFullYear();

			if(dd<10) {
				dd='0'+dd
			} 

			if(mm<10) {
				mm='0'+mm
			} 

			hoy = mm+'/'+dd+'/'+yyyy;
			

                pdf.save('chat_soporte_'+hoy+'.pdf');
            }, margins
        );
    }		
	
	
	
	setTimeout('scrollAbajo()',500);
//funcion que se encarga de cambiar la ventada de acuerdo al estado del CHAT
	function estado() {
		var estado =  document.getElementById('estado_chatt').value;
		if (estado == 2) {
			//window.location='chat_fin.php';
			$('#chat_finalizadoModal').modal('show'); 
			
		}
		}

	function scrollAbajo() {
		console.log("SCROLL ABAJO")
		document.getElementById('chatlog').scrollTop=document.getElementById('chatlog').scrollHeight;	
		}
		document.getElementById('textarea').blur();
	function mensajeestado() {
		document.getElementById('chatlog').scrollTop=document.getElementById('chatlog').scrollHeight;	
	}
	//funcion que se encarga de cambiar el estado del escribiendo en la base de datos
	
	$(document).ready(function(){
  $("textarea").blur(function(){
	$.get('chat_escribiendo_mensajeEdit.php', function(data) {
              console.log(data);  
				});

	
  });
});
//funcion que se encarga de cambiar el estado del escribiendo en la base de datos
$(document).ready(function(){
  $("textarea").focus(function(){
	$.get('chat_escribiendo_mensaje.php', function(data) {
              console.log(data);  
				});

  });
});
//funcion que se encarga de limpiar el textarea
$(document).ready(function() {
  $('#limpiar').click(function() {
    $('textarea[type="text"]').val('');
  });
});
//funcion que se encarga de cerrar el chat 
function cerrar_() {
		var xhr = new XMLHttpRequest();
		xhr.open('POST', 'chat_cerrar.php', true);
		xhr.setRequestHeader('Content-type', 'application/x-www-form-urlencoded');
		xhr.onload = function () {
			// do something to response
		};
		xhr.send();
		window.location='chat_fin.php';
	}

	function cerrar_chat(){

var codigo = document.getElementById("unique_").value;
console.log(codigo);
//$("#cerrarchat").modal();
}
//funcion que se encarga de insertar datos a la base de datos
	function insert() {
		var xhr = new XMLHttpRequest();
		xhr.open('POST', 'chat_insert_message.php', true);
		xhr.setRequestHeader('Content-type', 'application/x-www-form-urlencoded');
		xhr.onload = function () {
			// do something to response
		};
		var x = $("#textarea").val();
		var y = $("#unique").val();
		console.log(y);
	
		xhr.send("mensaje="+ x + "&codigo="+y);
		document.getElementById("textarea").value = "";
		//setTimeout("scrollAbajo()", 1000);	
	}
	
//funcion que se encarga de cambiar el estado del sonido en la base de datos desactiva sonido
	function muted() {
	var muted = new XMLHttpRequest();
	muted.open("PUT", 'chat_muted.php');
	muted.send();
	console.log(document.getElementById('muted').value);
	document.getElementById('sonidoo').style.display = 'block';
    document.getElementById('muted').style.display = 'none';
	}
	//funcion que se encarga de cambiar el estado del sonido en la base de datos activa sonido
	function sonidoo() {
	var sound = new XMLHttpRequest();
	sound.open("PUT", 'chat_sonido.php');
	sound.send();
	console.log(document.getElementById('sonidoo').value);
	document.getElementById('muted').style.display = 'block';
    document.getElementById('sonidoo').style.display = 'none';
	}


	function llamar(telefono){
		document.getElementById('telefono11').value = telefono;
		var nombremodal1 = document.getElementById("nombres_1").value;
		var rutmodal1 = document.getElementById("rut_1").value;

		document.getElementById('nombre11').value = nombremodal1;
		document.getElementById('rut11').value = rutmodal1;
if (telefono == null ) {
	//$("#modaldetalle1").modal();

}else {


	//$("#modaldetalle1").modal();
}
}

function finalizar_chat() {
	
	var xhr = new XMLHttpRequest();
	xhr.open('POST', 'chat_finalizado.php', true);
	xhr.setRequestHeader('Content-type', 'application/x-www-form-urlencoded');
	xhr.onreadystatechange = function() {
    if (xhr.readyState == XMLHttpRequest.DONE) {
        cerrar_ventana();
    }
}

	var codigo = document.getElementById("unique_").value;

	xhr.send("codigo="+ codigo);
	



	
}

function cerrar_ventana() {

window.close();
	
}

function redactar(correo){
	var correo1 = document.getElementById("correo").value;
	if (correo1 == "" ) {
		window.open('email_outbound.php','Redactar Correo','toolbar=no,status=no,scrollbars=no,location=no,menubar=no,directories=no,width=800,height=600');
	}
	if (correo1 != null ) {
		console.log(correo1);
		window.open('email_outbound.php?correo='+correo1+'','Redactar Correo','toolbar=no,status=no,scrollbars=no,location=no,menubar=no,directories=no,width=800,height=600');
	}
}

function redactar1(){
		window.open('email_outbound.php','Redactar Correo','toolbar=no,status=no,scrollbars=no,location=no,menubar=no,directories=no,width=800,height=600');
}
	</script>
	<script src="js1/popper.min.js" integrity="" crossorigin="anonymous"></script>
<script src="js1/bootstrap.min.js" integrity="" crossorigin="anonymous"></script>
<script src="./js/jquery-3.3.1.min.js"></script>
	<script src="./js/dataTables/jquery.dataTables.min.js"></script>
	<script type="text/javascript" src="js/jquery.dataTables.min.js"></script>
</html>

