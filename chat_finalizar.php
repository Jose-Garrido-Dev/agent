<?php
 if(!isset($_SESSION))
 {
 session_start();
 }
include "config_omegareport.php";
			
				
				date_default_timezone_set("America/Santiago");
				$uniqueid = $_SESSION['uniqueid'];
				$chat_date = date("Y") ."-" . date("m") ."-" .  date("d") ." " . date("H:i:s");
				$fecha = date("Y") ."-" . date("m") ."-" .  date("d");
				$tipo = "1"; //solo ENTRADA
				$mensaje = utf8_decode("Ha abandonado la conversación.");
				$estado_cola = "1";
				$tiempo_cola = "24:00:00";
				$qagent = "1";
				$tiempo_respuesta = "24:00:00";
				$sonido = "1";
				$sonido = 1;
				$notificacion = "1";
				$estado_mensaje = "1";
				$qevent = "8";
				$canal_entrada = "chat";
				$asignacion = $_SESSION['asignacion'];
				
				$sitio = $_SESSION['sitio'];
				$cola = $_SESSION['id_cola'];
				$nombre_cola = $_SESSION['nombre_cola'];
				$estado_cola = 0;
				$info1 = $_SESSION['rut'];
				$info2 = $_SESSION['nombre_cliente'];

				$consulta6 = "INSERT INTO queue_stats (uniqueid, datetime, fecha, canal_entrada, qname, id_cola, sitio, asignacion, qevent, info1, info2) 
				VALUES ('$uniqueid', '$chat_date', '$fecha', '$canal_entrada', '$nombre_cola', '$cola','$sitio', '$asignacion', '$qevent','$info1','$info2')";
				mysqli_query($link, $consulta6); 

				$consulta1 = "INSERT INTO chat_message (uniqueid, chat_date, fecha, tipo, mensaje, sonido, notificacion, estado_mensaje) 
				VALUES ('$uniqueid', '$chat_date', '$fecha','$tipo', '$mensaje', '$sonido', '$notificacion', '$estado_mensaje')";
				mysqli_query($link, $consulta1); 

				$fecha_termino = date("Y") ."-" . date("m") ."-" .  date("d");
				$fecha_termino_hora = date("Y") ."-" . date("m") ."-" .  date("d") ." " . date("H:i:s");
				$fecha_termino_hora1 = date("Y") ."-" . date("m") ."-" .  date("d") ." " . date("H:i:s");

				$consulta2 = "UPDATE chats SET estado = '0', fecha_hora_termino = ('$fecha_termino_hora'),  fecha_termino = ('$fecha_termino')  WHERE uniqueid = ('$uniqueid')";
				mysqli_query($link, $consulta2);
				$consulta4 = "SELECT TIMESTAMPDIFF(SECOND, fecha_hora_inicio, fecha_hora_termino) HORAS FROM chats WHERE uniqueid = ('$uniqueid')";
				$result3 = mysqli_query($link, $consulta4); 
				$fila2 = mysqli_fetch_array($result3);
				echo $fila2['HORAS'];
				echo $uniqueid;

				$consulta5 = "UPDATE chats SET duracion = '" . $fila2['HORAS'] . "'   WHERE uniqueid = ('$uniqueid')";
				mysqli_query($link, $consulta5); 
				
				mysqli_close($link);

				
				header("Location: chat_fin.php");
				echo "<script>
				
				window.location='chat_fin.php';
				
				
				</script>";

				    ?>