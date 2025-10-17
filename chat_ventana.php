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

$_SESSION['uniqueid1'] = $_GET["uniqueid1"];
$unique = $_GET["uniqueid1"];

	
$_SESSION['qagent'] = "1";

$cliente = "";

//include("./configchat.php");

	
	//echo $_SESSION['nombre_cliente'];
	//echo $_SESSION['tipo_cliente'];
	

?>
<!DOCTYPE html>
<html>
<head>
	<title></title>
	
	<link rel="stylesheet" href="css1/bootstrapp.min.css" integrity="" crossorigin="anonymous">
	<script  src="jquery1/jquery-3.3.1.min.js"  crossorigin="anonymous"></script>
	<script src="jspdf1/jspdf.min.js"></script>
	<script src="jquery1/jquery-3.3.1.js" integrity=""  crossorigin="anonymous"></script>
	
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
		
		
		
		
		//linea que hace que se refreseque la pagina cada segundo
		setInterval(function(){ajax();}, 1500);
		setInterval(function(){estado();}, 1500);
		//setInterval(function(){scrollAbajo();}, 10000);
		//setInterval(function(){sound();}, 1000)
	</script>
</head>
<body  style="background-color:white;" onload="ajax();">
		<div class="alert alert-dark" role="alert">
	<div id="sonido"></div>
	<div id="estado_chat"></div>
		<button type="button" class="close"  data-toggle="tooltip" data-placement="bottom" title="Cerrar" aria-label="Close">
  <a  aria-hidden="true" data-toggle="modal" data-target="#exampleModal" class="button">&times;</a>
</button>
		<img src="imagenes/call-center.png"  class="rounded mx-auto d-block" width="20%">
  			<h5 style="color: #5A5A5A;" ALIGN="CENTER">CONVERSACIÓN EN LINEA.
			  <button type="button" class="close" data-toggle="tooltip" data-placement="bottom" title="Guardar PDF" aria-label="Close">
<a href="javascript:PDF()" class="button"><img src="imagenes/download.png"  width="20px"></a>
</button>	
			</h5>
		</div>
		<div class="container" onscroll="scroll()" id="chatlog" style="overflow-x:hidden; overflow-y:initial;  height: 280px;">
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
			<label for="exampleInputEmail1">Ingrese su mensaje:</label>
			<div class="input-group mb-3">
					<textarea maxlength="1000"  onkeypress="return checkearTecla(event)" id="textarea" onclick="mensajeestado()" value="message" class="form-control" name="mensaje" placeholder="Escribe algo"></textarea>
				<div class="input-group-append">
					<button  id="submit" class="btn btn-secondary" value="enviar" type="submit" onclick="insert()" name="enviar" ><img src="imagenes/send.png" width="30"></button>
				</div>
				
				<input type="hidden" id="unique" value="<?php echo $_GET["uniqueid1"] ?>">

			</div>
			</div>
			</div>

		<script>
		//TOOLTIPS
		$(function () {
			$('[data-toggle="tooltip"]').tooltip()
			})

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
	var xhrrr = new XMLHttpRequest();
	xhrrr.open("PUT", 'chat_escribiendo_mensajeEdit.php',false);
	xhrrr.send();
  });
});
//funcion que se encarga de cambiar el estado del escribiendo en la base de datos
$(document).ready(function(){
  $("textarea").focus(function(){
	var xhrrr = new XMLHttpRequest();
	xhrrr.open("PUT", 'chat_escribiendo_mensaje.php',false);
	xhrrr.send();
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
	</script>
	</div>
</body>
</html>
<script src="js1/popper.min.js" integrity="" crossorigin="anonymous"></script>
<script src="js1/bootstrap.min.js" integrity="" crossorigin="anonymous"></script>
