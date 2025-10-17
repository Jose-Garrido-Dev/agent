<?php
session_name('omegacrm');
if(!isset($_SESSION))
{
	session_start();
}

include './user_status.php';
include './functions/testing.php';

include($_SERVER['DOCUMENT_ROOT']."/config_omega.php");

write_log('************ insert_message fb ***************** ');
 
date_default_timezone_set("America/Santiago");
$sitio = 0;
$cola = "";
$fecha_hora = date("Y") ."-" . date("m") ."-" .  date("d") ." " . date("H:i:s");
$fecha = date("Y") ."-" . date("m") ."-" .  date("d");

$uniqueid=$_REQUEST['uniqueid'];
$mensaje = $_REQUEST['mensaje'];
$id_cola=$_REQUEST['id_cola'];
$id_inbound=$_REQUEST['id_inbound'];
write_log($uniqueid.'/'.$mensaje.'/'.$id_cola.'/'.$id_inbound);
$nombre_agente = $_SESSION['nombre'];
$idagente = $_SESSION['idagente'];

$qevent = "0";
$info6 = "0";
$qevent1 = "11";
$id_secuencia = "";	
$info1 = $chat_date . " " . $mensaje;
$tiempo_cola = 0;
$estado_cola = 0;

$consulta_tipo = "SELECT * FROM omega_report.fb_message WHERE uniqueid='{$uniqueid}' ORDER BY id desc limit 1";
$result_tipo = mysqli_query($link, $consulta_tipo);
$fila = mysqli_fetch_array($result_tipo);
//$id = $fila['id'];
//$ani = $fila['ani'];
$ultima_interaccion = $fila['tipo'];
$id_secuencia = $fila['id_secuencia'];
							
//ULTIMO MENSAJE ESCRITO ES DE Cliente
if ($ultima_interaccion == 1) 
{
	if ($mensaje != "") 
	{
		// lo inserto en la tabla de mensajes 
		$consulta1 = "INSERT INTO omega_report.fb_message (uniqueid, ani, fecha_hora, fecha, tipo,formato, mensaje,idagente,nombre_agente,id_cola,id_inbound) 
				VALUES ('$uniqueid', '', '$fecha_hora', '$fecha','2','text', '$mensaje', '$idagente', '$nombre_agente','$id_cola','$id_inbound')";
		//mysqli_query($link, $consulta1); 
		write_log($consulta1);
		
		if (mysqli_query($link, $consulta1)) 
			$last_id = mysqli_insert_id($conn);
		else 
			$last_id = '0';
		write_log("last_id={$last_id}");
		
		$consulta = "UPDATE  omega_report.fb_message SET id_secuencia={$last_id} WHERE id={$last_id}";
		write_log($consulta);
		$result = mysqli_query($link, $consulta);	
		write_log($result);
	}
}
else
{	
	if ($mensaje != "") 
	{
		//INSERTAR TABLA CHAT MESSAGE
		$consulta1 = "INSERT INTO omega_report.ws_message (uniqueid, ani, fecha_hora, fecha, tipo,formato, mensaje,id_secuencia,id_cola,id_inbound) 
				VALUES ('$uniqueid', '', '$fecha_hora', '$fecha','2','text', '$mensaje','$id_secuencia','$id_cola','$id_inbound')";
		$result = mysqli_query($link, $consulta1);
	}	
}
mysqli_close($link);
?>