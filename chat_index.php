<?php

//if( isset($_SESSION['logged_in_user_rut']) == false ){
//	header("Location: indeex.php");
//	}
//include "config.php";
?>
<?php
session_start();
include("./config.php");
//include("./configchat.php");

	$_SESSION['uniqueid'] = $_GET["uniqueid"];
	echo $_SESSION['uniqueid'];
	$_SESSION['nombre_cliente']= $_GET["nombre_cliente"];
	$_SESSION['qagent'] = "1";
	//echo $_SESSION['rut'];
	//echo $_SESSION['nombre_cliente'];
	//echo $_SESSION['tipo_cliente'];
	//echo $_SESSION['codigo_chat']

?>
<!DOCTYPE html>
<html>
<head>
	<title>CHAT LIVE</title>
	
	<link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/css/bootstrap.min.css" integrity="sha384-ggOyR0iXCbMQv3Xipma34MD+dH/1fQ784/j6cY/iJTQUOhcWr7x9JvoRxT2MZw1T" crossorigin="anonymous">
	<link href="https://fonts.googleapis.com/css?family=Mukta+Vaani" rel="stylesheet">
	<script   src="https://code.jquery.com/jquery-3.3.1.min.js"   integrity="sha256-FgpCb/KJQlLNfOu91ta32o/NMZxltwRo8QtmkMRdAu8=" crossorigin="anonymous"></script>
	<script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/1.3.2/jspdf.min.js"></script>
	<script  src="https://code.jquery.com/jquery-3.3.1.js"  integrity="sha256-2Kok7MbOyxpgUVvAk/HJ2jigOSYS2auK4Pfzbm7uH60=" crossorigin="anonymous"></script>
	<script type="text/javascript">
	mensajeabajo();
		var a;
	
		var a = 1;
		var mensajenuevo = 0;
	
		function mensajeabajo(){
			console.log("entre");
			$("#chatlog").animate({ scrollTop: $(this).prop("scrollHeight")}, 1000);
		}
		function ajax(){
			
			
			
			if (chatlog.scrollTop == a) {
				
				
				a = -1;

		
			} else {
				
					console.log("arriba");
			var req = new XMLHttpRequest();
			var xhr = new XMLHttpRequest();
			req.onreadystatechange = function(){
			if (req.readyState == 4 && req.status == 200) {
				document.getElementById('chat').innerHTML = req.responseText;
				mensajenuevo = mensajenuevo + 1;
				console.log(mensajenuevo)
				}
			}
			xhr.onreadystatechange = function(){
			if (xhr.readyState == 4 && xhr.status == 200) {	
			document.getElementById('estado_mensaje').innerHTML = xhr.responseText;

				}
			}
			req.open('GET', 'chat.php', true);
			req.send();
			
	
			xhr.open("GET", "escribiendo.php");
			xhr.send();
			}

		}
		//linea que hace que se refreseque la pagina cada segundo
		setInterval(function(){ajax();}, 1000);
		
		
	
		
		setInterval(function(){scrollAbajo();}, 10000);
		//setInterval(function(){sound();}, 1000);

	</script>


</head>

<body  style="background-color:white;" onload="ajax();">
	
		<div class="alert alert-dark" role="alert">
		<button type="button" class="close" data-toggle="tooltip" data-placement="bottom" title="Cerrar" aria-label="Close">
  <a  aria-hidden="true" data-toggle="modal" data-target="#exampleModal" class="button">&times;</a>
</button>


		
		<img src="images/call-center.png"  class="rounded mx-auto d-block" width="15%">
		
  			<h5 style="color: #5A5A5A;" ALIGN="CENTER">CONVERSACIÓN EN LÍNEA.
			  <button type="button" class="close" data-toggle="tooltip" data-placement="bottom" title="Guardar Chat PDF" aria-label="Close">
<a href="javascript:PDF()" class="button"><img src="images/download.png"  width="20px"></a>
</button>
				  
					
			</h5>
		
		</div>
		

		<div class="container" id="chatlog" style="overflow-x:hidden; overflow-y:initial;  height: 270px;">
			<div id="caja-chat">
				<div id="chat"></div>
				
			</div>
			
			
			
		</div>
		<div class="container" style="height: 30px;"><label id="estado_mensaje"></label><br></div>
		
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
				<div class="modal-body">
					¿Está seguro que desea terminar la conversación? En caso de querer el respaldo de la conversación presione Guardar y Cerrar.
				</div>
				<div class="modal-footer">
					<button type="button" class="btn btn-secondary" data-dismiss="modal">Cancelar</button>
					<a id="pdfclick" href="javascript:PDF()" class="btn btn-primary">Guardar Chat</a>
					<button type="submit" name="cerrar" class="btn btn-primary">Aceptar</button>
					
				</div>
				</div>
			</div>
			</div>
			</form>
		<form id="form" method="POST">
		
			<div class="container">
			
					<div class="form-group">
					
					
						<label for="exampleInputEmail1">Ingrese su mensaje:</label>
						<textarea  onkeypress="return checkearTecla(event)" id="textarea" onclick="mensajeestado()"  class="form-control" name="mensaje" placeholder="Escribe algo"></textarea>

					</div>
					
					<div class="form-group">
				
						<button id="submit" class="btn btn-secondary btn-lg btn-block" value="enviar" type="submit" onload="ajax();" name="enviar"  > Enviar
						<img src="images/envia.png" width="30">
						</button>
					</div>
					
				
			</div>
			
		</form>

		<?php
			echo "<script type='text/javascript'>document.getElementById('chatlog').scrollTop=document.getElementById('chatlog').scrollHeight;</script>";



			if (isset($_POST['enviar'])) {
				$mensaje = $_POST['mensaje'];
				if ($mensaje != "") {

				date_default_timezone_set("America/Santiago");
				$uniqueid = $_SESSION['uniqueid'];
				
				$chat_date = date("Y") ."-" . date("m") ."-" .  date("d") ." " . date("H:i:s");
				$fecha = date("Y") ."-" . date("m") ."-" .  date("d");
				$tipo = "2"; //solo ENTRADA
				$mensaje = $_POST['mensaje'];
				$qname = "nombrecola";
				$sitio = "1";
				$state = "1";
				$estado_cola = "1";
				$tiempo_cola = "24:00:00";
				$qagent = $_SESSION['qagent'];
				$tiempo_respuesta = "24:00:00";
				$sonido = "1";
				$notificacion = "1";
				$estado_mensaje = "1";
				$tipo1 = "CHAT";
				$qevent = "1";
				$info1 = "idtablainbound";

				$consulta1 = "INSERT INTO chat_message (Uniqueid, chat_date, fecha, tipo, mensaje, qname, sitio, state, estado_cola, tiempo_cola, qagent, tiempo_respuesta, sonido, notificacion, estado_mensaje) 
				VALUES ('$uniqueid', '$chat_date', '$fecha','$tipo', '$mensaje','$qname', '$sitio', '$state', '$estado_cola', '$tiempo_cola', '$qagent', '$tiempo_respuesta', 2, '$notificacion', '$estado_mensaje')";
				echo "<script>var xhrrr = new XMLHttpRequest();";
				echo "xhrrr.open('PUT', 'escribiendomensajeEdit.php',false);";
				echo "xhrrr.send();</script>";
				
				mysqli_query($link, $consulta1); 
				
				$consulta2 = "INSERT INTO queue_stats (Uniqueid, datetime, qname, sitio, tipo, qevent, info1, fecha) 
				VALUES ('$uniqueid', '$chat_date', '$qname','$sitio', '$tipo1','$qevent', '$info1', '$fecha')";
				mysqli_query($link, $consulta2); 

				$consulta = "SELECT * FROM tiempo_respuesta WHERE codigo = '" . $uniqueid . "'  ORDER BY id desc";
				$result = mysqli_query($link, $consulta);
				$fila = mysqli_fetch_array($result);
				
				if ($fila['tipo'] == "1") {
					$_SESSION['mensaje_uno'] = "";
				}

				if ($_SESSION['mensaje_uno'] == ""){
					$_SESSION['mensaje_uno'] = "1"; 

					$consulta3 = "INSERT INTO tiempo_respuesta (codigo, tipo, tiempo) 
					VALUES ('$uniqueid', '$tipo','$chat_date')";
					mysqli_query($link, $consulta3); 
				}
				mysqli_close($link);

			}
			}
			
			

			if (isset($_POST['cerrar'])) {
				
				
				$uniqueid = $_SESSION['uniqueid'];
				$chat_date = date("Y") ."-" . date("m") ."-" .  date("d") ." " . date("H:i:s");
				$fecha = date("Y") ."-" . date("m") ."-" .  date("d");
				$tipo = "1"; //solo ENTRADA
				$mensaje = "Ha abandonado la conversación.";
				$qname = "nombrecola";
				$sitio = "1";
				$state = "1";
				$estado_cola = "1";
				$tiempo_cola = "24:00:00";
				$qagent = "1";
				$tiempo_respuesta = "24:00:00";
				$sonido = "1";
				// consulta insert
				
				
				$fecha_termino = date("Y") ."-" . date("m") ."-" .  date("d");
				$fecha_termino_hora = date("Y") ."-" . date("m") ."-" .  date("d") ." " . date("H:i:s");
				$fecha_termino_hora1 = date("Y") ."-" . date("m") ."-" .  date("d") ." " . date("H:i:s");
				//consulta de finalizar por el lado del agente
				$consulta2 = "UPDATE chats SET estado = 0, tipo_termino = 2, fecha_hora_termino = ('$fecha_termino_hora'),  fecha_termino = ('$fecha_termino')  WHERE Uniqueid = ('$uniqueid')";
				mysqli_query($link, $consulta2); 
				//consulta que hace la diferecia para ver cuanto duro el chat
				$consulta4 = "SELECT fecha_hora_inicio, fecha_hora_termino, SEC_TO_TIME(TIMESTAMPDIFF(SECOND, fecha_hora_inicio, fecha_hora_termino)) HORAS FROM chats";
				$result3 = mysqli_query($link, $consulta4); 
				$fila2 = mysqli_fetch_array($result3);
			
				//Actualiza en la BD el tiempo totoal de conversacion
				$consulta5 = "UPDATE chats SET tiempo_conversacion = '" . $fila2['HORAS'] . "'   WHERE Uniqueid = ('$uniqueid')";
				mysqli_query($link, $consulta5); 
				
				mysqli_close($link);

				$_SESSION['rut'] = "";
				$_SESSION['nombre_cliente'] = "";
				$_SESSION['uniqueid'] = "";
				$_SESSION['tipo_cliente'] = "";
			
				
				echo "<script>
				
				window.close();
				
				
				</script>";

				}

				if (isset($_POST['pdf'])) {
					
					echo "<script>document.getElementById('pdfclick').click();</script>";

	
					}
	
		
			function getRealIP()
			{

				if (isset($_SERVER["HTTP_CLIENT_IP"]))
				{
					return $_SERVER["HTTP_CLIENT_IP"];
				}
				elseif (isset($_SERVER["HTTP_X_FORWARDED_FOR"]))
				{
					return $_SERVER["HTTP_X_FORWARDED_FOR"];
				}
				elseif (isset($_SERVER["HTTP_X_FORWARDED"]))
				{
					return $_SERVER["HTTP_X_FORWARDED"];
				}
				elseif (isset($_SERVER["HTTP_FORWARDED_FOR"]))
				{
					return $_SERVER["HTTP_FORWARDED_FOR"];
				}
				elseif (isset($_SERVER["HTTP_FORWARDED"]))
				{
					return $_SERVER["HTTP_FORWARDED"];
				}
				else
				{
					return $_SERVER["REMOTE_ADDR"];
				}

			}
		?>
		<script>
	function checkearTecla(e)
	{
		if(e.keyCode == 13) // 13 es el código de tecla del enter
			document.getElementById("submit").click(); // envío el formulario
		
		return true; // Devuelvo true en caso de no ser el enter
	}
		
    function PDF() {
        var pdf = new jsPDF('p', 'pt', 'letter');

        source = $('#chatlog')[0];

        specialElementHandlers = {

            '#bypassme': function (element, renderer) {
                return true
            }
        };
        margins = {
            top: 80,
            bottom: 60,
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
			

                pdf.save('chat_live_'+hoy+'.pdf');
            }, margins
        );
    }		
	$(function () {
			$('[data-toggle="tooltip"]').tooltip()
			})
				
	
	
	setTimeout('scrollAbajo()',500);
	function scrollAbajo() {
		document.getElementById('chatlog').scrollTop=document.getElementById('chatlog').scrollHeight;	
		}
		document.getElementById('textarea').blur();
	function mensajeestado() {
		document.getElementById('chatlog').scrollTop=document.getElementById('chatlog').scrollHeight;
			var xhrrr = new XMLHttpRequest();
				xhrrr.open("PUT", 'escribiendomensaje.php',false);
				xhrrr.send();
				console.log("esta escribiendo")	
			form.addEventListener("blur", function( event ) {
				var xhrrr = new XMLHttpRequest();
				xhrrr.open("PUT", 'escribiendomensajeEdit.php',false);
				xhrrr.send();
				console.log("no Esta escribiendo")
			}, true);
	}
	</script>
	</div>
</body>
</html>
<script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.14.7/umd/popper.min.js" integrity="sha384-UO2eT0CpHqdSJQ6hJty5KVphtPhzWj9WO1clHTMGa3JDZwrnQq4sF86dIHNDz0W1" crossorigin="anonymous"></script>
<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/js/bootstrap.min.js" integrity="sha384-JjSmVgyd0p3pXB1rRibZUAYoIIy6OrQ6VrjIEaFf/nJGzIxFDsf4x0xIM+B07jRM" crossorigin="anonymous"></script>
