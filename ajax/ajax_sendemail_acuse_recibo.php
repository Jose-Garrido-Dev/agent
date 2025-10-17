<?php

	include '../user_status.php';
	include '../functions/testing.php';
	$imgDefault = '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';


	$fecha = date("Y-m-d H:i:s");
	$idagente = $_SESSION['idagente'];
	$sEjecutivo = $_SESSION['nombre'];

	/*from ajax*/
	$idemail = isset($_POST['idemail'])?$_POST['idemail']:null;
	$qname   = isset($_POST['qname'])?$_POST['qname']:null;
	$sitio   = isset($_POST['sitio'])?$_POST['sitio']:null;
	$body    = isset($_POST['body'])?$_POST['body']:null;

	write_log('idemail '.$idemail);
	write_log('qname '.$qname);
	write_log('sitio '.$sitio);
	write_log('body '.$body);


	include ("../config_sisma.php");
	mysqli_set_charset($link,'utf8');
	mysqli_select_db($link,$db_report);
	$texto = "SELECT correo_id, correo_subject, correo_date, correo_from, qname,id,correo_cc,correo_to,sitio,correo_body FROM sismareport.email_inbound WHERE id=".$idemail;
	write_log('query: '.$texto);

	$result          = mysqli_query($link,$texto);
	$fila            = mysqli_fetch_assoc($result);
	write_log(print_r($fila,1));

	$email_subject   = $fila["correo_subject"];
	$email_dateinb   = $fila["correo_date"];
	$email_from      = $fila["correo_from"];
	$email_qname     = utf8_encode($fila["qname"]);
	write_log($email_qname);
	$email_id        = $fila["id"];
	$email_cc        = $fila["correo_cc"];
	$email_to        = $fila["correo_to"];
	$email_site      = $fila["sitio"];
	mysqli_free_result($result);

	//Email From
	mysqli_select_db($link,$database);
	$query = "SELECT login FROM sisma.queue_email WHERE nombre = '".$qname."'";
	write_log($query);
	$result            = mysqli_query($link,$query);
	$row               = mysqli_fetch_assoc($result);
	$email_from_origen = $row['login'];
	mysqli_free_result($result);

    write_log($email_from_origen);

	mysqli_select_db($link,$db_report);

    $subject = mysqli_real_escape_string($link,$email_subject);

	$texto = "INSERT INTO sismareport.email_answer (`correoid_inb`,`correo_subject`,`correo_date`,`correo_from`,`correo_body`,`qname`,`sitio`,`correo_cc`,`correo_cco`,`correo_to`,`idagente`,`tipo`) 
	VALUES ('".$idemail."','Re: ".$subject."','".$fecha."','".$email_from_origen."','".base64_encode(trim($body))."','".utf8_decode($qname)."','".$sitio."','".$email_cc."','".$email_from_origen."','".$email_from."','".$idagente."','ACUSE')";
    write_log($texto);
	$execute = mysqli_query($link,$texto);
	if ($execute) {
		write_log('INFO => El correo se almacena con exito en email_answer');
	} else {
		write_log('ERROR => Ha ocurrido un problema, por favor revise la query');
	}

	$texto = "SELECT correo_uuid,correo_subject,correo_date,correo_from,correo_to FROM sismareport.email_inbound WHERE id = $idemail LIMIT 1";
	write_log('LOG => SELECCIONO DATOS DE CORREO INBOUND: '.$texto);
	$result = mysqli_query($link,$texto);
	$correo = mysqli_fetch_assoc($result);

	$correo_uuid    = $correo['correo_uuid'];
	$correo_subject = $correo['correo_subject'];
	$correo_date    = $correo['correo_date'];
	$correo_from    = $correo['correo_from'];
	$correo_to      = $correo['correo_to'];

	write_log('LOG => UUID: '.$correo_uuid);
	write_log('LOG => FROM: '.$correo_from);
	write_log('LOG => TO: '.$correo_to);

	mysqli_free_result($result);

	$texto = "SELECT * FROM sismareport.queue_stats WHERE info1 = '".$correo_uuid."' AND (qevent = '1' OR qevent = '2') AND info6 = '0'";
	write_log('LOG => SELECCIONO DE QSTATS EL ESTADO DEL CORREO: '.$texto);
	$result = mysqli_query($link,$texto);
	$qdata  = mysqli_fetch_assoc($result);
	$uniqueid       = $qdata['uniqueid'];
	$fecha          = date("Y-m-d H:i:s");
	$tipo           = $qdata['tipo'];
	$correo_uuid    = $qdata[info1];
	$queue_stats_id = $qdata['queue_stats_id'];

	$tiempoespera      = strtotime('now')-strtotime($qdata['datetime']);
	$tiempoesperatotal = $tiempoespera+$qdata['info3'];

	mysqli_free_result($result);

	write_log('LOG => UNIQUEID: '.$uniqueid);
	write_log('LOG => TIPO: '.$tipo);
	write_log('LOG => CORREO UUID: '.$correo_uuid);
	write_log('LOG => QUEUE STATS ID: '.$queue_stats_id);

	write_log('LOG => TIEMPO ESPERA DESDE QUE ABRIO LA RESPUESTA HASTA QUE SE ENVIO: '.$tiempoespera);
	write_log('LOG => TIEMPO DE VIDA DEL CORREO EN EL SISTEMA: '.$tiempoesperatotal);

	$texto = "INSERT INTO sismareport.queue_stats (uniqueid,datetime,qname,qagent,sitio,tipo,qevent,info1,info2,info3,info4,info6)
            values ('".$uniqueid."',now(),'".$qname."','".$idagente."','".$sitio."','".$tipo."','6','".$correo_uuid."','".$tiempoespera."','".$tiempoesperatotal."','','0')";
	write_log('LOG => INSERTO EN QUEUE_STATS LA OPERACION: '.$texto);
	$execute = mysqli_query($link,$texto);
	if ($execute) {
		write_log('INFO => Se almacena registro con exito en queue_stats');
		$insertid = mysqli_insert_id($link);
	} else {
		write_log('ERROR => Ha ocurrido un problema, por favor revise la query');
	}

	//Cambia Registro a estado asignado queue_stats
	//cambio estado de info 6*

	$texto = "UPDATE sismareport.queue_stats SET info6='1' WHERE queue_stats_id='".$queue_stats_id."' ";
	write_log('LOG => ACTUALIZO OPERACION EN QUEUE_STATS: '.$texto);
	$execute = mysqli_query($link,$texto);

	if ($execute) {
		write_log('INFO => Se actualiza con exito en queue_stats');

	} else {
		write_log('ERROR => Ha ocurrido un problema, por favor revise la query');
	}

	//Cambia Registro de Reporte
	$texto = "UPDATE sismareport.report_email SET `estadoatencion`='PENDIENTE', `idagente`='".$idagente."',`agente`='".$sEjecutivo."',`duracion`='".$tiempoesperatotal."' WHERE id_email_inbound = '".$idemail."'";
	write_log('LOG => ACTUALIZO ESTADO DE ATENCION EN SISMAREPORT.REPORT_EMAIL: '.$texto);
	$execute = mysqli_query($link,$texto);
	if ($execute) {
		write_log('INFO => Se actualiza la tabla sismareport.report_email');
	} else {
		write_log('ERROR => Ha ocurrido un problema, por favor revise la query');
	}

	$texto = "UPDATE sismareport.email_inbound SET state = 6, acuse = 'si', idagente = '".$idagente."' WHERE id ='".$idemail."' ";
	write_log('LOG => ACTUALIZO ESTADO DE CORREO EN SISMAREPORT.EMAIL_INBOUND: '.$texto);
	$execute = mysqli_query($link,$texto);
	if ($execute) {
		write_log('INFO => Se actualiza la tabla sismareport.email_inbound');
	} else {
		write_log('ERROR => Ha ocurrido un problema, por favor revise la query');
	}

	mysqli_close($link);

	echo 1;
?>