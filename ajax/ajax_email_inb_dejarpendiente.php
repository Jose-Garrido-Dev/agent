<?php
session_name('omegacrm');
session_start();

include '../user_status.php';
include '../config_sisma.php';
include '../functions/testing.php';

$idemail  = $_POST['idemail'];
$idagente = $_POST['idagente'];
$sitio = $_POST['sitio'];
$qname  = $_POST['qname'];
$sEjecutivo = $_SESSION['nombre'];
$id_interaccion = $_POST['id_interaccion']; 

write_log("Parámetros recibidos - idemail: $idemail, idagente: $idagente, sitio: $sitio, qname: $qname, id_interaccion: $id_interaccion");

// Si no viene id_interaccion, buscarlo por email
if (empty($id_interaccion)) {
    $texto = "SELECT id FROM omega_report.interacciones_activas WHERE id_gestion = '".$idemail."' AND id_agente = '".$idagente."' AND tipo_cola = '2' AND estado2 = '3' LIMIT 1";
    write_log("Buscando id_interaccion: " . $texto);
    $result = mysqli_query($link, $texto);
    $row = mysqli_fetch_array($result);
    if ($row) {
        $id_interaccion = $row['id'];
        write_log("id_interaccion encontrado: " . $id_interaccion);
    }
    mysqli_free_result($result);
} 


//$_SESSION["email_max_pendiente"]
$texto = "select count(*) as cantidad FROM omega_report.interacciones_activas where id_agente='".$idagente."' and tipo_cola='2' and (estado2=4 or estado2=5)";
write_log($texto);
$result = mysqli_query($link, $texto);
$fila = mysqli_fetch_array($result);
$cant = $fila['cantidad'];
mysqli_free_result($result);
write_log('cantidad:'.$cant);

if ($cant < $_SESSION["email_max_pendiente"])
{	
	/*Almaceno UUID*/
	mysqli_select_db($link,$db_report);
	$texto = "SELECT correo_uuid,correo_subject,correo_date,correo_from,correo_to FROM sismareport.email_inbound WHERE id = '" . $idemail . "' LIMIT 1";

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
	mysqli_select_db($link, $database);
	$texto = "SELECT * FROM sisma.queue_email WHERE site ='".$sitio."' AND nombre ='".$qname."'";
	$result = mysqli_query($link, $texto);
	write_log($texto);
	$info = mysqli_fetch_array($result);
	mysqli_free_result($result);

	/*Reviso datos en queue_stats*/

	mysqli_select_db($link, $db_report );

	// Buscar el último registro relevante para este correo (qevent 1 o 2)
	$texto = "SELECT * FROM sismareport.queue_stats WHERE info1 = '".$correo_uuid."' AND qevent IN ('1','2') ORDER BY datetime DESC LIMIT 1";
	write_log($texto);
	$result = mysqli_query($link, $texto);
	$qdata  = mysqli_fetch_array($result);
	mysqli_free_result($result);


	write_log(print_r($qdata,1));

	$uniqueid = $qdata['uniqueid'];
	$fecha = date("Y-m-d H:i:s");
	$tipo = $qdata['tipo'];
	$correo_uuid = $qdata['info1'];
	$queue_stats_id = $qdata['queue_stats_id'];

	if ($uniqueid!='') 
	{
		/*SI ES AUTOMATICO *****REVISAR***** */
		if($qdata['tipo'] == 'AUTOMATICA') {
			/*calculo de tiempo transcurrido*/
			$tiempoespera = strtotime('now') - strtotime($qdata['datetime']);
			write_log($tiempoespera);
			$tiempoesperatotal = $tiempoespera+$qdata['info2'];
			write_log($tiempoesperatotal);

			/*inserto nuevo registro en queue_stats*/

			$texto = "INSERT INTO sismareport.queue_stats (uniqueid,datetime,qname,qagent,sitio,tipo,qevent,info1,info2,info3,info4,info6) 
						values ('".$uniqueid."',now(),'".$qname."','".$idagente."','".$sitio."','".$tipo."','6','".$correo_uuid."','".$tiempoespera."','".$tiempoesperatotal."','','1')";

			write_log($texto);

			$result = mysqli_query($link, $texto);

			$insertid = mysqli_insert_id($link);
			write_log($insertid);

			/*cambio estado de info 6*/
			$texto = "UPDATE sismareport.queue_stats SET info6='1' WHERE queue_stats_id='".$queue_stats_id."' ";
			$result = mysqli_query($link, $texto);
			mysqli_free_result($result);


			$texto = "UPDATE sisma.queue_member SET `last_event`='3', `date_last_event`=now() WHERE `membername`='".$idagente."' ";
			$result = mysqli_query($link, $texto);
			write_log($texto);


			//Si email se insertó en DB, entonces inserta en base de Reporte
			$texto = "INSERT INTO sismareport.report_email 
									(uniqueid,id_email_inbound,fecha,hora,fechahora,correo_subject,correo_date,correo_from,qname,sitio,estadoatencion,correo_to)
									values ('".$uniqueid."','".$insertid."',curdate(),curtime(),now(),'".$correo_subject."','".$correo_date."','".$correo_from."','".$qname."','".$sitio."','ASIGNADO','".$correo_to."')";

			mysqli_query($link, $texto);
		}
		/***********************REVISAR*************/

		/*calculo de tiempo transcurrido*/
		$tiempoespera = strtotime('now') - strtotime($qdata['datetime']);
		write_log($tiempoespera);
		$tiempoesperatotal = $tiempoespera+$qdata['info2'];
		write_log($tiempoesperatotal);

		/*inserto nuevo registro en queue_stats*/

		$texto = "INSERT INTO sismareport.queue_stats (uniqueid,datetime,qname,qagent,sitio,tipo,qevent,info1,info2,info3,info4,info6) 
				values ('".$uniqueid."',now(),'".$qname."','".$idagente."','".$sitio."','".$tipo."','6','".$correo_uuid."','".$tiempoespera."','".$tiempoesperatotal."','','0')";

		write_log($texto);

		$result = mysqli_query($link, $texto);

		$insertid = mysqli_insert_id($link);
		write_log($insertid);

		/*cambio estado de info 6*/
		$texto = "UPDATE sismareport.queue_stats SET info6='1' WHERE queue_stats_id='".$queue_stats_id."' ";
		$result = mysqli_query($link, $texto);
		if (!$result) {
			write_log("ERROR en UPDATE queue_stats: " . mysqli_error($link));
		}
		write_log($texto);

		//Si email se insertó en DB, entonces inserta en base de Reporte
		$texto = "UPDATE sismareport.report_email SET estadoatencion='PENDIENTE', idagente='".$idagente."',agente='".$sEjecutivo."',duracion='".$tiempoesperatotal."' WHERE id_email_inbound = '".$idemail."'";
		$result2 = mysqli_query($link, $texto);
		if (!$result2) {
			write_log("ERROR en UPDATE report_email: " . mysqli_error($link));
		}
		write_log($texto);

		$texto = "UPDATE sismareport.email_inbound SET state = 6, idagente = '".$idagente."' WHERE id ='" . $idemail . "'";
		$result3 = mysqli_query($link, $texto);
		if (!$result3) {
			write_log("ERROR en UPDATE email_inbound: " . mysqli_error($link));
		}
		write_log($texto);

		write_log("id_interaccion usado: " . $id_interaccion);
		if (empty($id_interaccion)) {
			write_log("ERROR: id_interaccion está vacío");
			echo 'ERROR_ID_INTERACCION';
			exit;
		}
		
		$texto = "UPDATE omega_report.interacciones_activas SET estado2=4 WHERE id ='".$id_interaccion."'";
		$result4 = mysqli_query($link, $texto);
		if (!$result4) {
			write_log("ERROR en UPDATE interacciones_activas: " . mysqli_error($link));
		}
		write_log($texto);
		write_log("Resultado de update interacciones_activas: " . ($result4 ? "SUCCESS" : "FAILED"));
		
		if($result4)
		{
			echo $idemail;
		}

	} else {
	//Correo no se encuentra en estado PENDIENTE
		write_log("CORREO NO SE ENCUENTRA EN COLA ".$idemail);
		echo 'B';
	}
} // if (cant < max_pendientes)
else
{	
	echo 'A';
}
?>