<?php
session_name('omegacrm');
session_start();

include($_SERVER['DOCUMENT_ROOT']."/config_omega.php");
include './functions/testing.php';

$idCliente = $_POST['idcliente'];
$NombreCliente = $_POST['nombrecliente'];
$id = $_POST['id'];
$interacciones_activas = $_POST['interacciones_activas'];
$tipo_cola = $_POST['tipo'];
write_log("tipo_cola:{$tipo_cola}/idcliente:{$idCliente}/nombre:{$NombreCliente}/id_gestion:{$id}/id_interacciones_activas:{$interacciones_activas}");


switch ($tipo_cola) 
{
	case '1': //base64 encoded
		// Lo cambia de inbound_motivo
		$texto   = "update sismareport.inbound_motivos set cliente='{$NombreCliente}',id_cliente='{$idCliente}' where id='{$id}'"; 
		$result = mysqli_query($link, $texto);
		write_log($texto);
		break;
	case '2': //quoted printable encoded
		// Lo cambia de sismareport.email_inbound
		$texto   = "update sismareport.report_email set cliente='{$NombreCliente}',idcliente='{$idCliente}' where id_email_inbound='{$id}' and idagente={$_SESSION['idagente']}"; 
		$result = mysqli_query($link, $texto);
		write_log($texto);
		break;
}

// Lo cambia de interacciones_activas
$texto   = "update omega_report.interacciones_activas set nombre_cliente='{$NombreCliente}',id_cliente='{$idCliente}' where id='{$interacciones_activas}'"; 
$result = mysqli_query($link, $texto);
write_log($texto);

mysqli_close($link);

echo '0';
?>