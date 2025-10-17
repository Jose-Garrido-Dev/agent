<?php
include './user_status.php';
include './functions/testing.php';

include($_SERVER['DOCUMENT_ROOT']."/config_omega.php");

$id_inbound_motivo = '0'; 
if (isset($_REQUEST['id_inbound_motivo'])) {
    $id_inbound_motivo = $_REQUEST['id_inbound_motivo'];
}

$texto = "SELECT campo1,campo2,campo3,campo4 FROM sismareport.inbound_motivos where id=".$id_inbound_motivo;
write_log($texto);
$result = mysqli_query($link,$texto);
$cantidad = mysqli_num_rows($result);
write_log("Cant={$cantidad}");

while ($fila = mysqli_fetch_array($result)) 
{
	$respuesta['campo1'] = trim($fila["campo1"]);
	$respuesta['campo2'] = trim($fila["campo2"]);
	$respuesta['campo3'] = trim($fila["campo3"]);	
	$respuesta['campo4'] = trim($fila["campo4"]);
}
mysqli_free_result($result);
	
write_log(print_r($respuesta,1));
header('Content-type: application/json');
echo json_encode($respuesta,JSON_UNESCAPED_UNICODE|JSON_UNESCAPED_SLASHES);	
?>