d<?php
session_name('omegacrm');
 if(!isset($_SESSION))
 {
 session_start();
 }
//  include("./config_chat.php");
 include("./config_sisma.php");
 


 date_default_timezone_set("America/Santiago");
				
				$sitio = 7;
				$cola = "";
				$ws_date = date("Y") ."-" . date("m") ."-" .  date("d") ." " . date("H:i:s");
				$fecha = date("Y") ."-" . date("m") ."-" .  date("d");
				$dia = date("d");
				$mes = date("m");
				$anio = date("Y");
				$tipo = "2"; //solo ENTRADA
				$mensaje = $_POST['mensaje'];

				$uniqueid= utf8_decode($_POST['codigo']);

				// $uniqueid = "56963515150_22092020_173824";
				// $mensaje = "preueba";
				$nombre_agente = $_SESSION['nombre'];
                $idagente = $_SESSION['idagente'];
				echo $nombre_agente;
				$sonido = 1;
				$notificacion = "1";
				$estado_mensaje = "0";
				$qevent = "0";
				$info6 = "0";
				$qevent1 = "11";
				//$id_secuencia = $_SESSION['id_tipo'];	
				$id_secuencia = "";	
				$info1 = $chat_date . " " . $mensaje;
				$canal_entrada = "chat";
				$tiempo_cola = 0;
				$estado_cola = 0;



				$consulta_tipo = "SELECT * FROM omega_report.ws_message WHERE uniqueid = '" . $uniqueid . "'   ORDER BY id desc limit 1";
				$result_tipo = mysqli_query($link, $consulta_tipo);
				$fila_tipo = mysqli_fetch_array($result_tipo);
				$ultima_interaccion = $fila_tipo['tipo'];
				
				
				
				
 //ULTIMO MENSAJE ESCRITO ES CLIENTE
 //MAS MENSAJES

if ($ultima_interaccion == 2) {

	
				if ($mensaje != "") {
					

				
				// CONSULTA PARA INSERTAR MENSAJE EN LA BASE DE DATOS TABLA CHAT_MESSAGE
				$consulta_cliente = "SELECT * FROM omega_report.ws_message WHERE uniqueid = '" . $uniqueid . "'   ORDER BY id desc limit 1";
				$result_cliente = mysqli_query($link, $consulta_cliente);
				$fila_cliente = mysqli_fetch_array($result_cliente);
				$idsecuencia = $fila_cliente['id_secuencia'];
				$id = $fila_cliente['id'];
				

				$consulta1 = "INSERT INTO omega_report.ws_message (uniqueid, ani, ws_date, fecha, tipo,formato, mensaje,idagente,nombre_agente) 
				VALUES ('$uniqueid', '', '$ws_date', '$fecha','$tipo','text', '$mensaje', '$idagente', '$nombre_agente')";
				mysqli_query($link, $consulta1); 
				


				$consulta_cliente = "SELECT * FROM omega_report.ws_message WHERE uniqueid = '" . $uniqueid . "'   ORDER BY id desc limit 1";
				$result_cliente = mysqli_query($link, $consulta_cliente);
				$fila_cliente = mysqli_fetch_array($result_cliente);
				$id_final = $fila_cliente['id'];
				$id_final2 = $fila_cliente['id_secuencia'];


				
				$consulta = "UPDATE omega_report.ws_message SET id_secuencia = $idsecuencia WHERE id = $id_final";

				$result = mysqli_query($link, $consulta);


			// echo "entro aqui ";
				
	
				
				// $consulta7 = "INSERT INTO chat_inbound (uniqueid, id_secuencia, fecha_hora_inicio, fecha_inicio, dia, mes, anio, sitio, cola, tiempo_cola, estado_cola) 
				// VALUES ('$uniqueid', '" . $_SESSION['id_tipo'] . "' , '$chat_date', '$fecha', '$dia', '$mes', '$anio', '$sitio', '$cola', '$tiempo_cola', '$estado_cola')";
				// mysqli_query($link, $consulta7);

				

				
				mysqli_close($link);

				
 //ULTIMO MENSAJE ESCRITO ES AGENTE	
 //PRIMER MENSAJE 			
}}else{
	
	if ($mensaje != "") {

//INSERTAR TABLA CHAT MESSAGE



	$consulta2_ = "SELECT * FROM omega_report.ws_message WHERE uniqueid = '" . $uniqueid . "'   ORDER BY id desc limit 1";
	$result_cliente_ = mysqli_query($link, $consulta2_);
	$fila_cliente_ = mysqli_fetch_array($result_cliente_);

	$consulta1 = "INSERT INTO omega_report.ws_message (uniqueid, ani, ws_date, fecha, tipo,formato, mensaje) 
				VALUES ('$uniqueid', '', '$ws_date', '$fecha','$tipo','text', '$mensaje')";
				mysqli_query($link, $consulta1);  

	$consulta_cliente = "SELECT * FROM omega_report.ws_message WHERE uniqueid = '" . $uniqueid . "'   ORDER BY id desc limit 1";
	$result_cliente = mysqli_query($link, $consulta_cliente);
	$fila_cliente = mysqli_fetch_array($result_cliente);
	$idsecuencia = $fila_cliente['id'];
	echo $fila_cliente['id_secuencia'];
	

	$consulta = "UPDATE omega_report.ws_message SET id_secuencia = $idsecuencia WHERE id = $idsecuencia";
	echo $consulta;
	$result = mysqli_query($link, $consulta);
	


	// $consulta5 = "INSERT INTO omega_report.queue_stats (uniqueid, datetime, fecha, canal_entrada, qname, id_cola, sitio, asignacion, qevent, info1,info2) 
 	// VALUES ('$uniqueid', '$chat_date', '$fecha', '$canal_entrada', '$nombre_cola', '$id_cola','$sitio', '$asignacion','12',  '" .$fila_cliente_['id_secuencia']. "',  '" .$fila_cliente['id']. "')";
	// mysqli_query($link, $consulta5);
	// echo $consulta5;

	

// //INSERTAR TABLA QUEUE_STATS QEVENT = 0 CON NOMBREDELCLIENTE
// 	$consulta3 = "INSERT INTO queue_stats (uniqueid, datetime, fecha, canal_entrada, qname, id_cola, sitio, asignacion, qevent, info1, info2, info6) 
// 	VALUES ('$uniqueid', '$chat_date', '$fecha', '$canal_entrada', '$nombre_cola', '$id_cola','$sitio', '$asignacion','$qevent', '" . $_SESSION['rut'] . "', '" . $_SESSION['nombre_cliente'] . "', 0)";
// 	mysqli_query($link, $consulta3);
// //INSERTAR TABLA QUEUE_STATS QEVENT = 11 CON ID DE SECUENCIA
// 	$consulta5 = "INSERT INTO queue_stats (uniqueid, datetime, fecha, canal_entrada, qname, id_cola, sitio, asignacion, qevent, info1) 
// 	VALUES ('$uniqueid', '$chat_date', '$fecha', '$canal_entrada', '$nombre_cola', '$id_cola','$sitio', '$asignacion','$qevent1',  '" .$fila_cliente['id']. "')";
// 	mysqli_query($link, $consulta5);
// //INSERTAR TABLA CHAT MESSAGE
// 	$consulta4 = "INSERT INTO chat_inbound (uniqueid, id_secuencia, fecha_hora_inicio, fecha_inicio, dia, mes, anio, sitio, cola, tiempo_cola, estado_cola)  
// 	VALUES ('$uniqueid', $idsecuencia , '$chat_date', '$fecha', '$dia', '$mes', '$anio', '$sitio', '$cola', '$tiempo_cola', '$estado_cola')";
// 	mysqli_query($link, $consulta4);



}	}


			



mysqli_close($link);
				// $mensaje = $_POST['mensaje'];
				// if ($mensaje != "") {

				// date_default_timezone_set("America/Santiago");
				// $uniqueid = $_SESSION['uniqueid'];
				// $chat_date = date("Y") ."-" . date("m") ."-" .  date("d") ." " . date("H:i:s");
				// $fecha = date("Y") ."-" . date("m") ."-" .  date("d");
				// $tipo = "1"; //solo ENTRADA
				// $mensaje = $_POST['mensaje'];

				// $sonido = 1;
				// $notificacion = "1";
				// $estado_mensaje = "1";
				
				// //CONSULTA PARA INSERTAR MENSAJE EN LA BASE DE DATOS TABLA CHAT_MESSAGE

				// $consulta1 = "INSERT INTO chat_message (uniqueid, chat_date, fecha, tipo, mensaje, sonido, notificacion, estado_mensaje) 
				// VALUES ('$uniqueid', '$chat_date', '$fecha','$tipo', '$mensaje', '$sonido', '$notificacion', '$estado_mensaje')";
				// mysqli_query($link, $consulta1); 


				// //CONSULTA PARA INSERTAR MENSAJE EN LA BASE DE DATOS TABLA QUEUE_STATS

				// $qevent = "0";
				// $info1 = $chat_date . " " . $mensaje;
				// $canal_entrada = "CHAT";
				// mysqli_close($link);

				// include("./config_chat.php");
				// include("./config_omegareport.php");
				// $consulta2 = "INSERT INTO queue_stats (uniqueid, datetime, fecha, canal_entrada, qname, id_cola, sitio, asignacion, qevent, info1) 
				// VALUES ('$uniqueid', '$chat_date', '$fecha', '$canal_entrada', '$nombre_cola', '$id_cola','$sitio', '$asignacion','$qevent', '$info1')";
				// mysqli_query($link, $consulta2);


				// //CONSULTA PARA INSERTAR MENSAJE EN LA BASE DE DATOS TABLA CHAT_INBOUND


				// $cons_ult_mensaje = "SELECT * FROM chat_message WHERE uniqueid = '" . $uniqueid . "'   ORDER BY id desc limit 1";
				// $resultado = mysqli_query($link, $cons_ult_mensaje);
				// $fila_ult_mensaje = mysqli_fetch_array($resultado);
				
				
					
				// $consulta3 = "INSERT INTO chat_inbound (uniqueid, id_secuencia, fecha_hora_inicio, fecha_inicio) 
				// VALUES ('$uniqueid', '" . $fila_ult_mensaje['id_asignacion'] . "' , '$chat_date', '$fecha')";
				// mysqli_query($link, $consulta3);
				




				// // $consulta = "SELECT * FROM tiempo_respuesta WHERE codigo = '" . $uniqueid . "'  ORDER BY id desc";
				// // $result = mysqli_query($link, $consulta);
				// // $fila = mysqli_fetch_array($result);
				
				// // if ($fila['tipo'] == "2") {
				// // 	$_SESSION['mensaje_uno'] = "";
				// // }


				// // if ($_SESSION['mensaje_uno'] == ""){
				// // 	$_SESSION['mensaje_uno'] = "1"; 

				// // 	$consulta3 = "INSERT INTO tiempo_respuesta (codigo, tipo, tiempo) 
				// // 	VALUES ('$uniqueid', '$tipo','$chat_date')";
				// // 	mysqli_query($link, $consulta3); 
				// // }
				
				
				echo "<script>document.getElementById('chatlog').scrollTop=document.getElementById('chatlog').scrollHeight;	</script>";

					
            
            ?>
	