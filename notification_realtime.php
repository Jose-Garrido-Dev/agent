<?php
include './user_status.php';
include './functions/testing.php';

$idagente = $_SESSION['idagente'];

include './config_sisma.php';

mysqli_select_db($link, $database);

$texto = "SELECT q1.id,q1.nombre FROM queue_email q1 INNER JOIN queue_member q2 ON q1.nombre = q2.queue_name AND q1.site = q2.sitio AND q2.membername = ".$idagente;
write_log($texto);
$result = mysqli_query($link, $texto);
$queues = array();
while ($fila = mysqli_fetch_array($result, MYSQLI_ASSOC)) 
{
	$queues[$fila['id']] = $fila['nombre'];
}
mysqli_free_result($result);

write_log(print_r($queues, 1));
if (count($queues) == 0) {

	$queues_belong = '';

} else if (count($queues) == 1) {

	foreach ($queues as $key => $value) {
		$queues_belong = "'$value'";
	}

} else {
	$queues_belong = '';
	foreach ($queues as $key => $value) {

		$queues_belong .= "'$value'";
		$queues_belong .= ',';
	}

	$queues_belong = substr($queues_belong, 0, -1);

}

write_log($queues_belong);
/***************************************************************************************************/
mysqli_select_db($link, $db_report);
/***************************************************************************************************/
if ($queues_belong != '') {
	$texto = "SELECT * FROM email_inbound AS q1 WHERE q1.qname IN ($queues_belong) AND q1.state = 0
  AND NOT EXISTS (SELECT 1 FROM email_notifications AS q2 WHERE q1.id = q2.id_correo AND q2.agent = '$idagente' AND q2.type = 0 )";
	write_log($texto);
	$result      = mysqli_query($link, $texto);
	
	if (!$result) {
		write_log("ERROR en consulta SQL: " . mysqli_error($link));
		echo 'ERROR';
		exit;
	}
	$count_email = mysqli_num_rows($result);

	while ($fila = mysqli_fetch_assoc($result)) {
		$texto   = "INSERT INTO email_notifications (id_correo,agent,type) VALUES ('".$fila['id']."','".$idagente."','".$fila['state']."')";
		$execute = mysqli_query($link,$texto);
		write_log($texto);
		if ($execute) {
			write_log('Done Insert!');
		}
	}

	mysqli_free_result($result);

	write_log($count_email);

	if ($count_email > 0) {
		echo $count_email;
	} else {
		echo 0;
	}
}
?>

