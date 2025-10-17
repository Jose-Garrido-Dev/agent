<?php
include("./config_sisma.php");

function write_log2($var) {
    $prefix = 'crm_';
    $folder = '/var/tmp/';
    $path = $folder.$prefix;
    $nombre_archivo = $_SERVER['SCRIPT_NAME'];
    $nombre_archivo = array_pop(explode('/', $nombre_archivo));

    error_log(date('H:i:s')." ".$_SERVER['REMOTE_ADDR']." - $var\n", 3, "$path".$nombre_archivo."_".date('Ymd').".log");
}

write_log2(print_r($_REQUEST,true));

$cola= $_REQUEST['cola'];
$callid= $_REQUEST['callid'];
$sMotivo= $_REQUEST['motivo'];
$sSubmotivo= $_REQUEST['submotivo'];
$site= $_REQUEST['site'];

$ani= $_REQUEST['ani'];
$comentario = mysqli_real_escape_string($link,$_REQUEST['comentario']);

$fecha = date("Y-m-d"); 
$hora = date('H:i:s', time());
$Ejecutivo = trim($_REQUEST['nombreagente']);
$idagente = trim($_REQUEST['idagente']);

$texto = "select nombre from motivo where id=".$sMotivo;
$result = mysqli_query($link,$texto); 
$row = mysqli_fetch_array($result);
$sNombreMotivo=$row[0];
mysqli_free_result($result); 
write_log2($texto);

$texto = "select count(*) from ".$db_report.".inbound where callid='".$callid."' order by fechahora desc ";
$result = mysqli_query($link,$texto); 
$row = mysqli_fetch_array($result);
$cant=$row[0];
mysqli_free_result($result); 
write_log2($texto);

if ($cant > 0) {
	$texto = "update ".$db_report.".inbound set site='".$site."',motivo='".$sNombreMotivo."',submotivo='".utf8_decode($sSubmotivo)."',comentario='".strtoupper(utf8_decode($comentario))."' where callid='".$callid."'";
	mysqli_query($link,$texto); 
	write_log2($texto);
}

mysqli_close($link);

echo "<script languaje='javascript' type='text/javascript'>window.close();</script>";
?>
