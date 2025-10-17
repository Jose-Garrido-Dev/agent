<?php
header("Content-Type: text/html;charset=utf-8");
session_name('omegacrm');
if(!isset($_SESSION))
{
	session_start();
}

include './user_status.php';
include './functions/testing.php';

include($_SERVER['DOCUMENT_ROOT']."/config_omega.php");

write_log('************ insert_message ***************** ');
 
date_default_timezone_set("America/Santiago");
$sitio = 0;
$cola = "";
$fecha_hora = date("Y") ."-" . date("m") ."-" .  date("d") ." " . date("H:i:s");
$fecha = date("Y") ."-" . date("m") ."-" .  date("d");

$tipo_mensaje=$_REQUEST['tipo_mensaje'];
$uniqueid=$_REQUEST['uniqueid'];
$mensaje = mysqli_real_escape_string($link, $_REQUEST['mensaje']);
$id_cola=$_REQUEST['id_cola'];
$id_inbound=$_REQUEST['id_inbound'];
$origen=$_REQUEST['origen'];
write_log($tipo_mensaje.'/'.$uniqueid.'/'.$mensaje.'/'.$id_cola.'/'.$id_inbound);
$nombre_agente = $_SESSION['nombre'];
$idagente = $_SESSION['idagente'];

$qevent = "0";
$info6 = "0";
$qevent1 = "11";
$id_secuencia = "";	
$info1 = $fecha_hora . " " . $mensaje;
$tiempo_cola = 0;
$estado_cola = 0;

switch ($tipo_mensaje) 
{
	case 3: // CHAT
		   $consulta_tipo = "SELECT * FROM omega_report.chat_message WHERE uniqueid='{$uniqueid}' ORDER BY id desc limit 1";
		   break;
	case 4: // WhatsApp
		   $consulta_tipo = "SELECT * FROM omega_report.ws_message WHERE uniqueid='{$uniqueid}' ORDER BY id desc limit 1";
		   break;
	case 10: // WhatsApp
		   $consulta_tipo = "SELECT * FROM omega_report.fb_message WHERE uniqueid='{$uniqueid}' ORDER BY id desc limit 1";
		   break;	
	case 11: // Instagram
		   $consulta_tipo = "SELECT * FROM omega_report.ig_message WHERE uniqueid='{$uniqueid}' ORDER BY id desc limit 1";
		   break;			
}

/*
if ($tipo_mensaje == 3)
	$consulta_tipo = "SELECT * FROM omega_report.chat_message WHERE uniqueid='{$uniqueid}' ORDER BY id desc limit 1";
*/
write_log($consulta_tipo);	
$result_tipo = mysqli_query($link, $consulta_tipo);
$fila = mysqli_fetch_array($result_tipo);
$ultima_interaccion = $fila['tipo'];
$id_secuencia = $fila['id_secuencia'];
write_log($ultima_interaccion.'/'.$id_secuencia);							
//ULTIMO MENSAJE ESCRITO ES DE Cliente

if ($mensaje != "") 
{
	// lo inserto en la tabla de mensajes 
	switch ($tipo_mensaje) 
	{
		case 3: // CHAT
			   $consulta1 = "INSERT INTO omega_report.chat_message (uniqueid, chat_date, fecha, tipo,formato, mensaje,idagente,nombre_agente,id_cola,id_inbound,id_secuencia,estado_mensaje) 
				VALUES ('$uniqueid', '$fecha_hora', '$fecha','2','text', '$mensaje', '$idagente', '$nombre_agente',$id_cola,'$id_inbound','$id_secuencia','0')";
			   break;
		case 4: // WhatsApp
			   $consulta1 = "INSERT INTO omega_report.ws_message (uniqueid, ws_date, fecha, tipo,formato, mensaje,idagente,nombre_agente,id_cola,id_inbound,id_secuencia,webhook,direction,estado_mensaje) 
				VALUES ('$uniqueid', '$fecha_hora', '$fecha','2','text', '$mensaje', '$idagente', '$nombre_agente',$id_cola,'$id_inbound','$id_secuencia','0','outbound','0')";
			   break;
		case 10: // facebook
			   $consulta1 = "INSERT INTO omega_report.fb_message (uniqueid, fecha_hora, fecha, tipo,formato, mensaje,idagente,nombre_agente,id_cola,id_inbound,id_secuencia,webhook,ani,estado_mensaje) 
				VALUES ('$uniqueid', '$fecha_hora', '$fecha','2','text', '$mensaje', '$idagente', '$nombre_agente',$id_cola,'$id_inbound','$id_secuencia','0','$origen','0')";
			   break;
		case 11: // Instagram
			   $consulta1 = "INSERT INTO omega_report.ig_message (uniqueid, fecha_hora, fecha, tipo,formato, mensaje,idagente,nombre_agente,id_cola,id_inbound,id_secuencia,webhook,ani,estado_mensaje) 
				VALUES ('$uniqueid', '$fecha_hora', '$fecha','2','text', '$mensaje', '$idagente', '$nombre_agente',$id_cola,'$id_inbound','$id_secuencia','0','$origen','0')";
			   break;			
	}
	/*
	if ($tipo_mensaje == 3)
			$consulta1 = "INSERT INTO omega_report.chat_message (uniqueid, chat_date, fecha, tipo,formato, mensaje,idagente,nombre_agente,id_cola,id_inbound,id_secuencia) 
				VALUES ('$uniqueid', '$fecha_hora', '$fecha','2','text', '$mensaje', '$idagente', '$nombre_agente',$id_cola,'$id_inbound','$id_secuencia')";
	*/			
	write_log($consulta1);
		
	if (mysqli_query($link, $consulta1)) 
		$last_id = mysqli_insert_id($link);
	else 
		$last_id = '0';
	write_log("last_id={$last_id}");
	
	if (($ultima_interaccion == 1) || ($ultima_interaccion == 3)) 
    {
		switch ($tipo_mensaje) 
		{
			case 3: // CHAT
				   $consulta = "UPDATE omega_report.chat_message SET id_secuencia={$last_id} WHERE id={$last_id}";
				   break;
			case 4: // WhatsApp
				   $consulta = "UPDATE omega_report.ws_message SET id_secuencia={$last_id} WHERE id={$last_id}";
				   break;	
			case 10: // Facebook
				   $consulta = "UPDATE omega_report.fb_message SET id_secuencia={$last_id} WHERE id={$last_id}";
				   break;	
			case 11: // Instagram
				   $consulta = "UPDATE omega_report.ig_message SET id_secuencia={$last_id} WHERE id={$last_id}";
				   break;	
		}
		/*
		if ($tipo_mensaje == 3)
			$consulta = "UPDATE omega_report.chat_message SET id_secuencia={$last_id} WHERE id={$last_id}";
		*/	
		write_log($consulta);
		$result = mysqli_query($link, $consulta);	
		write_log($result);
	}
}

mysqli_close($link);

?>