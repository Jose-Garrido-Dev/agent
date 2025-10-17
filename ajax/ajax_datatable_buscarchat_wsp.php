<?php

include '../user_status.php';
$idagente = $_SESSION['idagente'];
$nombre = $_GET['nombre'];

$fecha_i = $_GET['fechainicio'];
$fecha_f = $_GET['fechafin'];
require '../config_sisma.php';

	mysqli_select_db($link, $db_report);
	$query = "SELECT id,id_cliente,nombre_cliente,fecha_hora_inicio,(SELECT q.name FROM sisma.queues as q where q.id=orm.cola) as cola FROM omega_report.whatsapp  as orm  WHERE orm.estado = '2' AND orm.id_agente = ".$idagente . " AND orm.nombre_cliente = '" . $nombre . "' and orm.fecha_hora_inicio BETWEEN '" . $fecha_i . "' AND '" . $fecha_f . "'";
	// SELECT uniqueid, fecha_hora_inicio, cola, id_cliente, nombre_cliente FROM omega_report.chats where estado = '0' OR nombre_cliente = '' OR COLA = '' BETWEEN '2016-03-20' AND '2016-20-31'; 
	 $result = mysqli_query($link,$query);
	 
	
   	while($row = mysqli_fetch_assoc($result)){

   		$data[] = $row;
   	}
 	mysqli_free_result($result);
   	mysqli_close();

   	header('Content-type: application/json');
	echo json_encode($data);

	
	

 ?>