<?php
   if(!isset($_SESSION))
   {
   session_start();
   }
   include("./config_chat.php");
   date_default_timezone_set("America/Santiago");


if(isset($_FILES['image_wsp']['name'])){
	

 

				$sitio = 7;
				$cola = "";
				$chat_date = date("Y") ."-" . date("m") ."-" .  date("d") ." " . date("H:i:s");
				$fecha = date("Y") ."-" . date("m") ."-" .  date("d");
				$dia = date("d");
				$mes = date("m");
				$anio = date("Y");
				$tipo = "2"; //solo ENTRADA
				$mensaje = $_POST['mensaje'];

				$uniqueid= utf8_decode($_POST['uniqueid']);

				// $uniqueid = "tYfQRRyNy9";
				// $mensaje = "preueba";
				$nombre_agente = $_SESSION['nombre'];
                $idagente = $_SESSION['idagente'];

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


   // file name

   // Location
   $dir_subida = '/var/omega/files/ws/out/';
   $fichero_subido = $dir_subida . basename($_FILES['image_wsp']['name']);
   $archivo = basename($_FILES['image_wsp']['name']);
   // file extension
   $file_extension = pathinfo($location, PATHINFO_EXTENSION);
   $file_extension = strtolower($file_extension);

   // Valid extensions
  

   $response = 0;
  
      if (move_uploaded_file($_FILES['image_wsp']['tmp_name'], $fichero_subido)) {
         
         $response = 1;


         //CONSULTA PARA INSERTAR MENSAJE EN LA BASE DE DATOS TABLA CHAT_MESSAGE
				$consulta_cliente = "SELECT * FROM omega_report.ws_message WHERE uniqueid = '" . $uniqueid . "'   ORDER BY id desc limit 1";
				$result_cliente = mysqli_query($link, $consulta_cliente);
				$fila_cliente = mysqli_fetch_array($result_cliente);
				$idsecuencia = $fila_cliente['id_secuencia'];
				$id = $fila_cliente['id'];

				// $consulta1 = "INSERT INTO omega_report.ws_message (uniqueid, ws_date, fecha, tipo, mensaje, notificacion, estado_mensaje,formato,mensaje2,archivo)
				// VALUES ('$uniqueid', '$chat_date', '$fecha','$tipo', '$mensaje', '$notificacion', '$estado_mensaje','image','$fichero_subido', '$_FILES['image_wsp']['name']')";
				// mysqli_query($link, $consulta1);

				$consulta1 = "INSERT INTO omega_report.ws_message (uniqueid, ws_date, fecha, tipo, mensaje, notificacion, estado_mensaje,formato,mensaje2,archivo)
				VALUES ('$uniqueid', '$chat_date', '$fecha','$tipo', '$mensaje', '$notificacion', '$estado_mensaje','image','$fichero_subido','$archivo')";
				mysqli_query($link, $consulta1);
			


				if ($fila_cliente['tipo'] == "1") {

					$consulta_cliente = "SELECT * FROM omega_report.ws_message WHERE uniqueid = '" . $uniqueid . "'   ORDER BY id desc limit 1";
					$result_cliente = mysqli_query($link, $consulta_cliente);
					$fila_cliente = mysqli_fetch_array($result_cliente);
					$idsecuencia = $fila_cliente['id'];
					echo $fila_cliente['id_secuencia'];
				
				
					$consulta = "UPDATE omega_report.ws_message SET id_secuencia = $idsecuencia WHERE id = $idsecuencia";
				
					$result = mysqli_query($link, $consulta);
					
				}else{


					$consulta_cliente = "SELECT * FROM omega_report.ws_message WHERE uniqueid = '" . $uniqueid . "'   ORDER BY id desc limit 1";
					$result_cliente = mysqli_query($link, $consulta_cliente);
					$fila_cliente = mysqli_fetch_array($result_cliente);
					$id_final = $fila_cliente['id'];


					$consulta = "UPDATE omega_report.ws_message SET id_secuencia = $idsecuencia  WHERE id = $id_final";

					$result = mysqli_query($link, $consulta);
				}


      } else {
         
      }
   
	echo $response;

   exit;
}