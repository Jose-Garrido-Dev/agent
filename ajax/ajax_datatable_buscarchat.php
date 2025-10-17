<?php

include '../user_status.php';
include '../functions/testing.php';
$idagente = $_SESSION['idagente'];
$nombre = $_GET['nombre'];
$idcliente = $_GET['idcliente'];
$fecha_i = $_GET['fechainicio'];
$fecha_f = $_GET['fechafin'];
require '../config_sisma.php';

	mysqli_select_db($link, $db_report);
    $query="SELECT id,id_cliente,nombre_cliente,fecha_hora_inicio,(SELECT q.name FROM sisma.queues as q where q.id=orm.cola) as cola, nombre_agente FROM omega_report.chats  as orm  WHERE orm.estado = '2' ";
    
    if ($nombre != '')
	{ $query=$query." AND orm.nombre_cliente='".$nombre."' "; }

    if ($idcliente != '')
	{  $query=$query." AND orm.id_cliente='".$idcliente."' "; }

    if ($fecha_i != '')
	{  
	   if ($fecha_f != '')	
	   { $query=$query." AND orm.fecha_inicio BETWEEN '". $fecha_i."' AND '".$fecha_f."' ";  }
	   else
	   { $query=$query." AND orm.fecha_inicio >= '". $fecha_i."' ";  }
	}
    else
	{
	   if ($fecha_f != '')	
	   { $query=$query." AND orm.fecha_inicio <= '". $fecha_f."' ";  }
	}

    $query=$query." limit 20";
    write_log($query);
    $result = mysqli_query($link,$query);
	
   	while($row = mysqli_fetch_assoc($result))
	{
   		$data[] = $row;
   	}
 	mysqli_free_result($result);
   	mysqli_close();

   	header('Content-type: application/json');
	echo json_encode($data);
 ?>