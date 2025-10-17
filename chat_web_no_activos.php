<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<?PHP header("Content-type: text/html; charset=ISO-8859-1"); ?>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" />
<title>AGENTE OMEGA</title>
       
<?php

include("./user_status.php");
include './functions/testing.php';
include("./config_sisma.php");
$pagina='CHAT EN LINEA ' . date ("d-m-Y");
include("./encabezado.php");

$sEjecutivo = $_SESSION['nombre'];
$idagente = $_SESSION['idagente'];
$sAnexo = $_SESSION['anexo'];
$sFecha2 = date ("d-m-Y");

$table="outbound";

$id_random=date("Ymdhis").rand(1,1000000).rand(1,1000000);

write_log("ID RANDOM :".$id_random);

?>

	<title>Módulo de Chat</title>
	<link href="css1/bootstrap.min.css" rel="stylesheet">
	<link rel="stylesheet" href="css1/bootstrapp.min.css" integrity="" crossorigin="anonymous">
	<link href="css1/font-awesome.min.css" rel="stylesheet">
	<link href="css1/datepicker3.css" rel="stylesheet">
	
	
	<!--Custom Font-->
	<link href="https://fonts.googleapis.com/css?family=Montserrat:300,300i,400,400i,500,500i,600,600i,700,700i" rel="stylesheet">
	<!--[if lt IE 9]>
	<script src="js/html5shiv.js"></script>
	<script src="js/respond.min.js"></script>
	<![endif]-->
</head>
<style>
 
 div{
	 border-radius: 5px;
	}
	.contenedor{
		
		width:100%;
		height:100px;
    display:flex;
    justify-content: space-between;
	}
	.contenido{
		height:100px;
		width:15%;
		float:left;
		margin: 10px;
  }
  .contenido1{
		height:80px;
		width:30%;
		float:left;
		margin: 10px;
  }
  .contenido2{
		height:80px;
		width:55%;
		float:left;
		margin: 10px;
	}

</style>
<script type="text/javascript">
	
	function ajax(){

console.log("arriba");
var req = new XMLHttpRequest();
var chat = new XMLHttpRequest();
if (chat.readyState == 4 && chat.status == 200) {
	document.getElementById('chat').innerHTML = chat.responseText;
	if (a == 1) {
		console.log("hola");
		div = chat.responseText;
		a = 2;
		scrollAbajo();
		//console.log(div);
	}

	if (div == chat.responseText) {
		
	} else {
		
		scrollAbajo();
		div = chat.responseText;
	}
	
	
	
	}

req.onreadystatechange = function(){
if (req.readyState == 4 && req.status == 200) {
	document.getElementById('users').innerHTML = req.responseText;

	}
}
var nombre_cliente = new XMLHttpRequest();
nombre_cliente.onreadystatechange = function(){
if (nombre_cliente.readyState == 4 && nombre_cliente.status == 200) {
	document.getElementById('nombre_clientee').innerHTML = nombre_cliente.responseText;

	}
}
var num_chat = new XMLHttpRequest();
num_chat.onreadystatechange = function(){
if (num_chat.readyState == 4 && num_chat.status == 200) {
	document.getElementById('chat_active_num').innerHTML = num_chat.responseText;

	}
}
var reqqq = new XMLHttpRequest();
reqqq.onreadystatechange = function(){
if (reqqq.readyState == 4 && reqqq.status == 200) {
	
	document.getElementById('notificaciones_count').innerHTML = reqqq.responseText;
	}
}

var reqqq_ = new XMLHttpRequest();
reqqq_.onreadystatechange = function(){
if (reqqq_.readyState == 4 && reqqq_.status == 200) {
	
	document.getElementById('chatt').innerHTML = reqqq_.responseText;
	}
}




// reqqq.open('GET', 'notificacion_count.php', true);
// reqqq.send();

num_chat.open('GET', 'chat_actives_num.php', true);
num_chat.send();

nombre_cliente.open('GET', 'chat_nombre_cliente.php', true);
nombre_cliente.send();

reqqq_.open('GET', 'chat_caja_mensajes.php', true);
reqqq_.send();

req.open('GET', 'chat_user_active.php', true);
req.send();





}
//linea que hace que se refreseque la pagina cada segundo
setInterval(function(){ajax();}, 1000);

		 

	</script>
<body>


<div class="contenedor">
	<div class="contenido">
	<ul class="nav menu">
    <div class="container">
    <li><a><h3 style="font-family: Arial; font-size: 12px; color:#666666; "><strong>INTERACCIONES DE CHAT</strong></h3></a></li>
	<br>
	<li ><a style="font-family: Arial; font-size: 12px; color:#666666; " href="chat_web_home.php"><em class="fa fa-dashboard">&nbsp;</em> Resumen</a></li>
	<br>
	<li  class="active"><a style="font-family: Arial; font-size: 12px; color:#666666; " href="chat_web_activos.php"><em class="fa fa-user">&nbsp;</em> Chat activos</a></li>
	<br>		
	<li  ><a style="font-family: Arial; font-size: 12px; color:#666666; " href="chat_web_no_activos.php"><em class="fa fa-user">&nbsp;</em> Chat finalizado</a></li>
		<div>	
			
		</ul>
	
	
	
	
	
	</div>
	<div class="contenido1" style="background-color:white;">
	<div class="panel panel-default chat">
	<div id="chat_active_num"></div>
	
	
      <div style="background-color:white;" class="panel-heading">
      
      
      

      
	  <div class="panel-body">
      
	  <ul>
	  <div  style="overflow-x:auto;  height:420px">
	  
	  <div id="users">

	  </div>
	  </div>
	  </ul>
	</div>
      
	</div>
      
	
	</div>
	</div>
	
	<div class="contenido2" style="background-color:white;">
	
	<div class="panel panel-default chat">
      
  <div id="nombre_clientee">

</div>
</div>
<div class="panel panel-default chat">
<div onscroll="scroll()" id="chatlog" style="overflow-x:auto;  height:300px">
			
			<br>
		<div class="container">				
		<div id="chatt"></div>
		</div>
</div>	
	
	</div>
	<div class="panel panel-default chat">
	<div class="container">
			<p>
	
			<h4 style="font-family: Arial; font-size: 15px; color:#666666;">Ingrese su mensaje:</h4>
			<p>
			<div class="input-group mb-3">
					<textarea style="font-family: Arial; font-size: 14px; color:#939393;" maxlength="1000"  onkeypress="return checkearTecla(event)" id="textarea" onclick="mensajeestado()" value="message" class="form-control" name="mensaje" placeholder="Escribe algo"></textarea>
				<div class="input-group-append">
					<button  id="submit" class="btn btn-secondary" value="enviar" type="submit" onclick="insert()" name="enviar" ><img src="imagenes/send.png" width="30"></button>
				</div>
			</div>
			
			
	
	</div>
	</div>
</div>
</div>
</div>

</body>
<script>
function rellenar(nombre,uniqueid) {
	console.log(nombre);
		var xhr = new XMLHttpRequest();
		xhr.open('POST', 'chat_rellenar_nombre.php', true);
		xhr.setRequestHeader('Content-type', 'application/x-www-form-urlencoded');
		console.log(nombre);
		console.log(uniqueid);
	

		xhr.send("nombre="+ nombre+"&uniqueid=" + uniqueid);
		
		
	}

</script>
</html>