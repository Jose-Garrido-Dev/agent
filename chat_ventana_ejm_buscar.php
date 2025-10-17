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


$id = $_GET["id"];

$consulta = "SELECT * FROM chats WHERE id = '" . $id . "'";
$result1 = mysqli_query($link, $consulta);
$fila1 = mysqli_fetch_array($result1);

$_SESSION['nombre1'] = $fila1["nombre_cliente"];
	
$_SESSION['qagent'] = "1";

$cliente = "";

//include("./configchat.php");

	
	//echo $_SESSION['nombre_cliente'];
	//echo $_SESSION['tipo_cliente'];
	$_SESSION['uniqueid_detalle'] = $fila1["uniqueid"];
	echo "	<img src='imagenes/cliente_verde_chat.png' alt='logo' width='70px' style='float: left;   margin-top: 10px; margin-bottom: 10px;  margin-right: 10px;  margin-left: 10px;'/>";
	echo "<h3  style='float: left; margin-top: 30px; margin-bottom: 10px;  margin-right: 10px;  margin-left: 10px;'>
				<strong> &nbsp;" . $_SESSION['nombre1'] .  "</strong> </h3></div>
				</div>";
	
	 echo '<td height="12" valign="top" colspan="4"><img src="imagenes/linea.png" alt="linea" width="100%" /></td>
			 <div>';
?>
<!DOCTYPE html>
<html>
<head>
	<title></title>
	

	<script type="text/javascript" src="js/jquery.js "></script>
	<link href="./css/bootstrap.min.css" rel="stylesheet">
    <link href="./css/email_directorio.css" rel="stylesheet">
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

			
			
		
		
			
			

			req.open('GET', 'chat_ventana_caja_chat_ejm.php', true);
			req.send();
			
		
			
			scroll_tamaño = document.getElementById('chatlog').scrollHeight;
			scroll_top = document.getElementById('chatlog').scrollTop;
			console.log(scroll_top);
			//console.log(scroll_tamaño);
		}
		
		
		
		
		//linea que hace que se refreseque la pagina cada segundo
		setInterval(function(){ajax();}, 1500);
		
		//setInterval(function(){scrollAbajo();}, 10000);
		//setInterval(function(){sound();}, 1000)
	</script>
</head>
<body  style="background-color:white;" onload="ajax();">

	<!--  -->
	
		<p>
  			<h4 align="center" style="color: #5A5A5A;margin-left: 2em;" >CONVERSACIÓN EN LINEA.<a type='button' class='close' data-toggle='tooltip' data-placement='bottom' title='Descargar PDF' aria-label='Close' href="javascript:PDF()" style="margin-right: 10px;float: right;"class="button"><img src="imagenes/download.png"  width="20px"></a>
			 
			  </h4>
		</div>
		<div class="container" onscroll="scroll()" id="chatlog" style="height: 310px; padding: 3px 10px;
  border: DarkGray  1px solid;
  border-radius: 10px; overflow-x:hidden; overflow-y:initial;  height:350px;">
			<div id="caja-chat">
				<div id="chat"></div>
			</div>
		</div>
		<div class="container" style="height: 10px;"><label id="estado_mensaje"></label></div>
		


			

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
<script src="./js/jquery-3.3.1.min.js"></script>
	<script src="./js/dataTables/jquery.dataTables.min.js"></script>
	<script src="./js/bootstrap.min.js"></script>
	<!-- <script type="text/javascript" src="js/jquery-1.11.0.min.js"></script> -->
	<script type="text/javascript" src="js/jquery.dataTables.min.js"></script>
</html>

