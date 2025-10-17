<?php
include './user_status.php';
include './functions/testing.php';

include($_SERVER['DOCUMENT_ROOT']."/config_omega.php");

write_log('************ Obtiene_info_facebook ***************** ');
$uniqueid = '0'; 
$respuesta='';

if (isset($_REQUEST['uniqueid'])) {
    $uniqueid = $_REQUEST['uniqueid'];
}
write_log('UniqueID:'.$uniqueid);

$texto = "SELECT fecha_hora, tipo, formato, mensaje from omega_report.fb_message where uniqueid='{$uniqueid}' order by id asc";
write_log($texto);
$result = mysqli_query($link,$texto);
$cantidad = mysqli_num_rows($result);
write_log("Cant={$cantidad}");

while ($fila = mysqli_fetch_array($result)) 
{
	if (trim($fila["tipo"]) == '1')
		$respuesta .= '<div class="chat-bubble-bot" style="display:block;float: left;">'.trim($fila["mensaje"]).'<div style="Arial; font-size: 11px; color:#AAAAAA;text-align: right">'.date("H:i").'</div><div class="chat-bubble-arrow-bot"></div></div>';
	else	
		$respuesta .= '<div class="chat-bubble-ag" style="display:block;float: right;">'.trim($fila["mensaje"]).'<div style="Arial; font-size: 11px; color:#6A6A6A;text-align:right">'.date("H:i").'</div><div class="chat-bubble-arrow-ag"></div></div>';
}
mysqli_free_result($result);

/*
$respuesta='<div class="chat-bubble">Esta es una prueba de mensaje<div class="chat-bubble-arrow-border-bot"></div><div class="chat-bubble-arrow-bot"></div></div>';	
$respuesta .='<div class="chat-bubble">Esta es una prueba de mensaje<div class="chat-bubble-arrow-border-ag"></div><div class="chat-bubble-arrow-ag"></div></div>';	
*/
write_log(print_r($respuesta,1));
header('Content-type: application/json');
echo json_encode($respuesta,JSON_UNESCAPED_UNICODE|JSON_UNESCAPED_SLASHES);	
?>