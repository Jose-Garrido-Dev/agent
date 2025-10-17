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
mysqli_select_db($link,$db_report);

$texto = "SELECT correo_uuid,correo_subject,correo_date,correo_from,correo_to FROM sismareport.email_inbound WHERE id = $idemail LIMIT 1";

$result = mysqli_query($link,$texto);
$correo = mysqli_fetch_assoc($result);
mysqli_free_result($result);

$correo_uuid = $correo['correo_uuid'];
$correo_subject = $correo['correo_subject'];
$correo_date = $correo['correo_date'];
$correo_from = $correo['correo_from'];
$correo_to = $correo['correo_to'];

/*Almaceno Datos del correo*/
mysqli_select_db($link,$database);
$texto = "SELECT * FROM sisma.queue_email WHERE site ='".$sitio."' AND nombre ='".$qname."'";
$result = mysqli_query($link,$texto);
$info = mysqli_fetch_assoc($result);
mysqli_free_result($result);


$username = $info['login'];
$password = $info['password'];
$hostname = $info['dominio'];

/*$inbox = imap_open($hostname,$username,$password);

//Elimino en el servidor de correo
imap_delete($inbox, $correo_uuid, FT_UID);
imap_expunge($inbox);
imap_close($inbox);
*/

/*Reviso datos en queue_stats*/
mysqli_select_db($link,$db_report);

//Reviso si existe evento 3 info6 0 para este correo:
$texto = "SELECT * FROM sismareport.queue_stats WHERE info1 = '".$correo_uuid."' AND qevent='3' and info6='0' order by datetime desc limit 1";
write_log($texto);
$result = mysqli_query($link,$texto);
$cantidad_contestando = mysqli_num_rows($result);
$qdata  = mysqli_fetch_assoc($result);
mysqli_free_result($result);

//Si existe, entonces no guarda estadistica. Va a la pantalla de Responder Correo. En Responder Correo valida si agente tiene el correo en estado qevent 3 info6 0.

if ($cantidad_contestando>0) {
	write_log('INFO => Correo ya se encuentra contestando. No se almacena estadistica');
} else {

	$texto = "SELECT * FROM sismareport.queue_stats WHERE info1 = '".$correo_uuid."' AND (qevent='1' or qevent='2' or qevent='6') order by datetime desc limit 1";
	write_log($texto);
	$result = mysqli_query($link,$texto);
	$cantidad = mysqli_num_rows($result);
	$qdata  = mysqli_fetch_assoc($result);
	mysqli_free_result($result);

	write_log(print_r($qdata,1));

	if ($cantidad > 0) {
	//Debe revisar si existe un registro posterior de respondido, o respondiendo.
		$uniqueid = $qdata['uniqueid'];
		$fecha = date("Y-m-d H:i:s");
		$tipo = $qdata['tipo'];
		$correo_uuid = $qdata[info1];
		$queue_stats_id = $qdata['queue_stats_id'];
		$queue_datetime = $qdata['datetime'];

		$texto = "SELECT * FROM sismareport.queue_stats WHERE info1 = '".$correo_uuid."' AND (qevent='3') AND datetime >= '".$queue_datetime."' order by datetime desc limit 1";
		write_log($texto);
		$result3 = mysqli_query($link,$texto);
		$cantidad3 = mysqli_num_rows($result3);
		mysqli_free_result($result3);
		write_log('CORREO YA RESPONDIENDO '.$cantidad3);

		$texto = "SELECT * FROM sismareport.queue_stats WHERE info1 = '".$correo_uuid."' AND (qevent='4' or qevent='9') AND datetime >= '".$queue_datetime."' order by datetime desc limit 1";
		write_log($texto);
		$result2 = mysqli_query($link,$texto);
		$cantidad2 = mysqli_num_rows($result2);
		mysqli_free_result($result2);
		write_log('CORREO YA RESPONDIDO '.$cantidad2);

	//Existe respuesta, no se debe completar datos y respuesta debe ser 0
		if ($cantidad2 > 0) {
			echo '0';
		} elseif ($cantidad3 > 0) {
			echo $idemail;

	//Correo no se encuentra respondiendo ni fue respondido
	//Se completa estadística
		} else {
			/*SI ES AUTOMATICO *****REVISAR***** */
			if($qdata['tipo'] == 'AUTOMATICA') {
				/*calculo de tiempo transcurrido*/
				$tiempoespera = strtotime('now') - strtotime($qdata['datetime']);
				write_log($tiempoespera);
				$tiempoesperatotal = $tiempoespera+$qdata['info2'];
				write_log($tiempoesperatotal);

				/*inserto nuevo registro en queue_stats*/
				$texto = "INSERT INTO sismareport.queue_stats (uniqueid,datetime,qname,qagent,sitio,tipo,qevent,info1,info2,info3,info4,info6) 
							values ('".$uniqueid."',now(),'".$qname."','".$idagente."','".$sitio."','".$tipo."','2','".$correo_uuid."','".$tiempoespera."','".$tiempoesperatotal."','','0')";

				write_log($texto);

				$result = mysqli_query($link,$texto);

				$insertid = mysqli_insert_id($link);
				write_log($insertid);

				/*cambio estado de info 6*/
				$texto = "UPDATE sismareport.queue_stats SET info6='1' WHERE queue_stats_id='".$queue_stats_id."' ";
				$result = mysqli_query($link,$texto);
				mysqli_free_result($result);


				$texto = "UPDATE sisma.queue_member SET `last_event`='3', `date_last_event`=now() WHERE `membername`='".$idagente."' AND queue_name ='".$qname."'";
				$result = mysqli_query($link,$texto);
				write_log($texto);


				//Si email se insertó en DB, entonces inserta en base de Reporte
				$texto = "INSERT INTO sismareport.report_email 
				(uniqueid,id_email_inbound,fecha,hora,fechahora,correo_subject,correo_date,correo_from,qname,sitio,estadoatencion,correo_to)
				values ('".$uniqueid."','".$insertid."',curdate(),curtime(),now(),'".$correo_subject."','".$correo_date."','".$correo_from."','".$qname."','".$sitio."','ASIGNADO','".$correo_to."')";

				mysqli_query($link,$texto);
			}
			/***********************REVISAR*************/

			/*calculo de tiempo transcurrido*/
			$tiempoespera = strtotime('now') - strtotime($qdata['datetime']);
			write_log($tiempoespera);
			$tiempoesperatotal = $tiempoespera+$qdata['info3'];
			write_log($tiempoesperatotal);

			/*inserto nuevo registro en queue_stats*/

			$texto = "INSERT INTO sismareport.queue_stats (uniqueid,datetime,qname,qagent,sitio,tipo,qevent,info1,info2,info3,info4,info6) 
					values ('".$uniqueid."',now(),'".$qname."','".$idagente."','".$sitio."','".$tipo."','3','".$correo_uuid."','".$tiempoespera."','".$tiempoesperatotal."','','0')";

			write_log($texto);

			$result = mysqli_query($link,$texto);

			$insertid = mysqli_insert_id($link);
			write_log($insertid);

			/*cambio estado de info 6*/
			$texto = "UPDATE sismareport.queue_stats SET info6='1' WHERE queue_stats_id='".$queue_stats_id."' ";
			$execute = mysqli_query($link,$texto);

			$texto = "UPDATE sisma.queue_member SET `last_event`='3', `date_last_event`=now() WHERE `membername`='".$idagente."' ";
			$execute = mysqli_query($link,$texto);
			write_log($texto);

			$texto = "UPDATE sismareport.report_email SET `estadoatencion`='ATENDIENDO', `idagente`='".$idagente."',`agente`='".$sEjecutivo."',`duracion`='".$tiempoesperatotal."'  WHERE id_email_inbound = '".$idemail."' ";

			mysqli_query($link,$texto);

			mysqli_select_db($link,$db_report);
			$texto = "UPDATE sismareport.email_inbound SET state = 3, idagente ='".$idagente."' WHERE id =".$idemail;
			$execute = mysqli_query($link,$texto);

			mysqli_close($link);
			echo $idemail;

		}
	} else {
		write_log('INFO => No encuentra correo en qstats. No se almacena estadistica');
	}
}
?>