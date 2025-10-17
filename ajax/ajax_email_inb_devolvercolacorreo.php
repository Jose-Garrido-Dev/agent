<?php

include '../user_status.php';
include '../config_sisma.php';
include '../functions/testing.php';

$idemail = $_POST['idemail'];
$idagente = $_POST['idagente'];
$sitio = $_POST['sitio'];
$qname  = $_POST['qname'];
$sEjecutivo = $_SESSION['nombre'];


/*Almaceno UUID*/
mysqli_select_db($link, $db_report);
$texto = "SELECT correo_uuid,correo_subject,correo_date,correo_from,correo_to FROM sismareport.email_inbound WHERE id = '".$idemail."' AND idagente = '".$idagente."'";

$result = mysqli_query($link, $texto);
$correo = mysqli_fetch_array($result);
mysqli_free_result($result);

write_log(print_r($correo,1));

$correo_uuid = $correo['correo_uuid'];
$correo_subject = $correo['correo_subject'];
$correo_date = $correo['correo_date'];
$correo_from = $correo['correo_from'];
$correo_to = $correo['correo_to'];


/*Almaceno Datos del correo*/
mysqli_select_db($link, $database );
$texto = "SELECT * FROM sisma.queue_email WHERE site ='".$sitio."' AND nombre ='".$qname."'";
$result = mysqli_query($link, $texto);
$info = mysqli_fetch_array($result);
mysqli_free_result($result);



/*Reviso datos en queue_stats*/

mysqli_select_db($link, $db_report);

$texto = "SELECT * FROM sismareport.queue_stats WHERE info1 = '".$correo_uuid."' AND qevent = '6' AND info6 = '0'";
write_log($texto);
$result = mysqli_query($link, $texto);
$qdata  = mysqli_fetch_array($result);
mysqli_free_result($result);


write_log(print_r($qdata,1));

$uniqueid = $qdata['uniqueid'];
$fecha = date("Y-m-d H:i:s");
$tipo = $qdata['tipo'];
$correo_uuid = $qdata[info1];
$queue_stats_id = $qdata['queue_stats_id'];

if ($uniqueid!='') {

	/*SI ES AUTOMATICO *****REVISAR***** */
	if($qdata['tipo'] == 'AUTOMATICA') {
		/*calculo de tiempo transcurrido*/
		$tiempoespera = strtotime('now') - strtotime($qdata['datetime']);
		write_log($tiempoespera);
		$tiempoesperatotal = $tiempoespera+$qdata['info2'];
		write_log($tiempoesperatotal);

		/*inserto nuevo registro en queue_stats*/

		$texto = "INSERT INTO sismareport.queue_stats (uniqueid,datetime,qname,qagent,sitio,tipo,qevent,info1,info2,info3,info4,info6) 
					values ('".$uniqueid."',now(),'".$qname."','".$idagente."','".$sitio."','".$tipo."','7','".$correo_uuid."','".$tiempoespera."','".$tiempoesperatotal."','','1')";
		$result = mysqli_query($link, $texto);

		$texto = "INSERT INTO sismareport.queue_stats (uniqueid,datetime,qname,qagent,sitio,tipo,qevent,info1,info2,info3,info4,info6) 
					values ('".$uniqueid."',now(),'".$qname."','".$idagente."','".$sitio."','".$tipo."','1','".$correo_uuid."','".$tiempoespera."','".$tiempoesperatotal."','','0')";

		write_log($texto);

		$result = mysqli_query($link, $texto);

		$insertid = mysqli_insert_id($link);
		write_log($insertid);

		/*cambio estado de info 6*/
		$texto = "UPDATE sismareport.queue_stats SET info6='1' WHERE queue_stats_id='".$queue_stats_id."' ";
		$result = mysqli_query($link, $texto);
		mysqli_free_result($result);



		//Si email se insertó en DB, entonces inserta en base de Reporte
		$texto = "INSERT INTO sisma.report_email 
								(uniqueid,id_email_inbound,fecha,hora,fechahora,correo_subject,correo_date,correo_from,qname,sitio,estadoatencion,correo_to)
								values ('".$uniqueid."','".$insertid."',curdate(),curtime(),now(),'".$correo_subject."','".$correo_date."','".$correo_from."','".$qname."','".$sitio."','ASIGNADO','".$correo_to."')";

        mysqli_query($link, $texto);
	}
	/***********************REVISAR*************/

	/*calculo de tiempo transcurrido*/
	$tiempoespera = strtotime('now') - strtotime($qdata['datetime']);
	write_log($tiempoespera);
	$tiempoesperatotal = $tiempoespera+$qdata['info3'];
	write_log($tiempoesperatotal);

	/*inserto nuevo registro en queue_stats*/

	$texto = "INSERT INTO sismareport.queue_stats (uniqueid,datetime,qname,qagent,sitio,tipo,qevent,info1,info2,info3,info4,info6) 
			values ('".$uniqueid."',now(),'".$qname."','','".$sitio."','".$tipo."','1','".$correo_uuid."','".$tiempoespera."','".$tiempoesperatotal."','','0')";

	write_log($texto);

	$result = mysqli_query($link, $texto);

	$insertid = mysqli_insert_id($link);
	write_log($insertid);

	/*cambio estado de info 6*/
	$texto = "UPDATE sismareport.queue_stats SET info6='1' WHERE queue_stats_id='".$queue_stats_id."' ";
	$result = mysqli_query($link, $texto);
	mysqli_free_result($result);



	$texto = "UPDATE sismareport.report_email SET `estadoatencion`='DEVUELTOACOLA', `idagente`='".$idagente."',`agente`='".$sEjecutivo."',`duracion`='".$tiempoesperatotal."' WHERE id_email_inbound = '".$idemail."'";

	mysqli_query($link, $texto);




	mysqli_select_db($db_report, $link);
	$texto = "UPDATE sismareport.email_inbound SET state = 1, idagente = NULL WHERE id =".$idemail;

	$result = mysqli_query($link, $texto);

	if($result){

		echo $idemail;
	}

} else {
//Correo no se encuentra en estado PENDIENTE
	write_log("CORREO NO SE ENCUENTRA PENDIENTE".$idemail);
	echo '0';
}

?>