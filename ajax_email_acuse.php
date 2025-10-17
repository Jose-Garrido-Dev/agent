<?php
include './user_status.php';
include './functions/testing.php';

$sEjecutivo = $_SESSION['nombre'];
$idagente = $_SESSION['idagente'];
$sAnexo = $_SESSION['anexo'];

$idcola = '0'; 
if (isset($_REQUEST['idcola'])) {
    $idcola = $_REQUEST['idcola'];
}

include("./config_sisma.php");
$texto = "SELECT texto FROM omega.email_acuse where id_cola={$idcola}";
write_log($texto);
$result = mysqli_query($link,$texto);
$cantidad = mysqli_num_rows($result);
write_log("Cant={$cantidad}");
$fila  = mysqli_fetch_assoc($result);
$acuse=$fila['texto'];
//$acuse = utf8_encode(base64_decode($fila["texto"]));
//write_log('ACUSE :'. $acuse);
mysqli_free_result($result);
	
//write_log(print_r($respuesta,1));
//header('Content-type: application/json');
//echo json_encode($respuesta,JSON_UNESCAPED_UNICODE|JSON_UNESCAPED_SLASHES);	
echo $acuse;
?>