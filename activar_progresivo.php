<?php
if(!isset($_SESSION))
{
    session_name('omegacrm');
    session_start();
}  

include './user_status.php';
include './functions/testing.php';

include($_SERVER['DOCUMENT_ROOT']."/config_omega.php");

write_log('************ activar_progresivo  ***************** ');
//'tabla':tabla,'id_reg':id_reg,'nombre_camp':nombre_camp,'id_camp':id_camp,'id_sitio':id_sitio,'nombre_contacto':nombre_contacto,'intentos':intentos
$tabla = $_REQUEST['tabla'];
$id_reg = $_REQUEST['id_reg'];
$nombre_camp = $_REQUEST['nombre_camp'];
$nombre_camp = substr($nombre_camp,strpos($nombre_camp, '_')+1);
$id_camp = $_REQUEST['id_camp'].' (Progresivo)';
$id_sitio = $_REQUEST['id_sitio'];
$nombre_contacto = $_REQUEST['nombre_contacto'];
$intentos = $_REQUEST['intentos'];
$fono = $_REQUEST['fono'];
write_log($tabla.'/'.$id_reg.'/'.$nombre_camp.'/'.$id_camp.'/'.$id_sitio.'/'.$nombre_contacto.'/'.$intentos.'/'.$fono);

$texto = "update omega_campaign.".$tabla." set state='enproceso',agent='{$_SESSION['idagente']}' where id='{$id_reg}'";
$result = mysqli_query($link,$texto);

$texto = "insert into omega_report.interacciones_activas (hora_fecha,hora,fecha,nombre_cliente,tipo_cola,nombre_cola,id_cola,idsitio,nombre_sitio,estado,id_agente,id_gestion,origen,uniqueid,nombre_agente,estado2,tipo_asignacion) values ('".date("Y-m-d H:i:s")."','".date("H:i:s")."','".date("Y-m-d")."','{$nombre_contacto}','8','{$nombre_camp}','{$id_camp}','{$id_sitio}','','Up','{$_SESSION['idagente']}','{$id_reg}','{$fono}','000','{$_SESSION['nombre']}','2','0')";
write_log($texto);

$result = mysqli_query($link,$texto);

/*
$last_id=0;
if (mysqli_query($link,$texto)) 
  $last_id = mysqli_insert_id($link);
*/
mysqli_free_result($result);
//write_log($last_id);
header('Content-type: application/json');
echo json_encode($respuesta,JSON_UNESCAPED_UNICODE|JSON_UNESCAPED_SLASHES);	
?>