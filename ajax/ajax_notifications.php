
<?php
include '../user_status.php';
include '../functions/testing.php';
include '../config_sisma.php';

$idagente = $_SESSION['idagente'];
$sitio    = $_SESSION['site'];

write_log('ID de Agente: '.$idagente);
write_log('Sitio de Agente: '.$sitio);

/**************************************************************************************************/
mysqli_select_db($link, $database);

$query  = "SELECT queue_name FROM queue_member WHERE sitio = '".$sitio."' AND membername = '".$idagente."' ";
$result = mysqli_query($link,$query);
while ($row = mysqli_fetch_assoc($result)) {
	if ($row['queue_name'] != '') {
		$queue_belongs_agent[] = $row['queue_name'];
	}
}
mysqli_free_result($result);

mysqli_select_db($link, $db_report);

/*********************CONTAR NUMERO DE EMAILS NUEVOS **********************************************/
if (isset($queue_belongs_agent)) {
	$total_emails = 0;
	$total_respuestas_nuevas = 0; // Contador para respuestas nuevas

	foreach ($queue_belongs_agent as $value) {

		$texto  = "SELECT COUNT(*) AS cantidad FROM sismareport.email_inbound WHERE state = 0 AND sitio = '".$sitio."' AND qname = '".$value."'";
		$result = mysqli_query($link, $texto);
		$row    = mysqli_fetch_assoc($result);
		$total  = $row['cantidad'];
		
		$total_emails += $total;
		
		// Contar respuestas nuevas (no leídas) específicamente
		$texto_respuestas = "SELECT COUNT(*) AS cantidad FROM sismareport.email_inbound WHERE state = 0 AND sitio = '".$sitio."' AND qname = '".$value."' AND es_respuesta = 1 AND leido = 0";
		$result_respuestas = mysqli_query($link, $texto_respuestas);
		$row_respuestas = mysqli_fetch_assoc($result_respuestas);
		$total_respuestas_nuevas += $row_respuestas['cantidad'];
		mysqli_free_result($result_respuestas);

	}

	mysqli_free_result($result);
	write_log("Total emails: {$total_emails}, Respuestas nuevas: {$total_respuestas_nuevas}");

	/*********************CONTAR NUMERO DE EMAILS EN COLA **********************************************/

	$total_queues = 0;
	foreach ($queue_belongs_agent as $value) {
		$texto  = "SELECT COUNT(*) AS cantidad FROM email_inbound WHERE state = 1 AND sitio = '".$sitio."' AND qname = '".$value."'";
		$result = mysqli_query($link,$texto);
		$row    = mysqli_fetch_assoc($result);
		$total1 = $row['cantidad'];
		$total_queues += $total1;
		write_log($texto);
	}
	mysqli_free_result($result);

	$total_pendientes = 0;
	foreach ($queue_belongs_agent as $value) {
		$texto  = "SELECT COUNT(*) AS cantidad FROM email_inbound WHERE state = 6 AND sitio = '".$sitio."' AND qname = '".$value."' AND idagente  = '".$idagente."'";
		$result = mysqli_query($link,$texto);
		$row    = mysqli_fetch_assoc($result);
		$total6 = $row['cantidad'];
		$total_pendientes += $total6;
		write_log($texto);
	}
	mysqli_free_result($result);

	$total_respondiendo = 0;

	foreach ($queue_belongs_agent as $value) {
		$texto  = "SELECT COUNT(*) AS cantidad FROM email_inbound WHERE state = 3 AND sitio = '".$sitio."' AND qname = '".$value."' AND idagente  = '".$idagente."'";
		$result = mysqli_query($link, $texto);
		$row    = mysqli_fetch_assoc($result);
		$total3 = $row['cantidad'];
		$total_respondiendo += $total3;
		write_log($texto);
	}
	mysqli_free_result($result);

	$total_badges = $total_queues+$total_pendientes+$total_respondiendo;

	if ($total_emails > 0) {
		// Si hay respuestas nuevas, mostrar badge especial
		if ($total_respuestas_nuevas > 0) {
			$emails = '<a href="email_inbox.php" class="badge1 badge-respuesta" data-badge="'.$total_emails.'" title="'.$total_respuestas_nuevas.' respuestas nuevas en conversaciones">';
			$emails .= '<img src="imagenes/asignar.png" class="icon-menu pulse-respuesta" />';
			$emails .= '</a>';
		} else {
			$emails = '<a href="email_inbox.php" class="badge1" data-badge="'.$total_emails.'">';
			$emails .= '<img src="imagenes/asignar.png" class="icon-menu"  />';
			$emails .= '</a>';
		}
	} else {

		$emails = '<a href="email_inbox.php">';
		$emails .= '<img src="imagenes/asignar.png" class="icon-menu"  />';
		$emails .= '</a>';

	}
	if ($total_badges > 0) {

		$badges = '<a href="email_inb.php" class="badge1 margin-left" data-badge="'.$total_badges.'" target="_blank">';
		$badges .= '<img src="imagenes/inbox.png" class="icon-menu" />';
		$badges .= '</a>';

	} else {

		$badges = '<a href="email_inb.php" target="_blank" class="margin-left">';
		$badges .= '<img src="imagenes/inbox.png" class="icon-menu" />';
		$badges .= '</a>';

	}
	
	$array = array(0=> $emails, 1=> $badges);
	write_log(print_r($array,true));
	echo json_encode($array);
}

?>