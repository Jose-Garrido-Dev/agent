<?php
if(!isset($_SESSION))
{
    session_name('omegacrm');
    session_start();
}  

include './user_status.php';
include './functions/testing.php';

include($_SERVER['DOCUMENT_ROOT']."/config_omega.php");

write_log('************ tomar_registro_cmp  ***************** ');
//'tabla':tabla,'id_reg':id_reg,'nombre_camp':nombre_camp,'id_camp':id_camp,'id_sitio':id_sitio,'nombre_contacto':nombre_contacto,'intentos':intentos
$id_reg = $_REQUEST['idreg'];
$id_camp = $_REQUEST['idcamp'];
$tabla = 'tabla_'.$id_camp;

$texto = "SELECT name,type,site from omega_campaign.campaigns where id='{$id_camp}'";
write_log($texto);
$result = mysqli_query($link,$texto);
$cantidad = mysqli_num_rows($result);
write_log("Cant de Campañas seleccionadas:{$cantidad}");
if ($cantidad > 0)
{
	// info de la campaña
	$fila = mysqli_fetch_array($result);
	$nombre_camp=$fila["name"];
	$nombre_camp = substr($nombre_camp,strpos($nombre_camp, '_')+1);
	$tipo_camp=$fila["type"];
	switch ($tipo_camp)
	{	
		case 'ASISTIDO': $tipo_cola=5;
			 			 $nombre_camp .=' (Asistida)';
				 		 break;
		case 'PROGRESIVO': $tipo_cola=8; 
						 $nombre_camp .=' (Progresiva)';
				 		 break;			
		case 'CAUTIVO':  $tipo_cola=6;
						 $nombre_camp .=' (Cautiva)';
				 		 break;			
	}
	$id_sitio = $fila["site"];
	write_log("Nombre Camp:{$nombre_camp}/Tipo:{$tipo_camp}/Sitio:{$id_sitio}");
	
	// info del registro
	$texto = "SELECT name,fono,attempts from omega_campaign.{$tabla} where id='{$id_reg}'";
	write_log($texto);
	$result2 = mysqli_query($link,$texto);
	$cant_reg = mysqli_num_rows($result2);
	write_log("Cant de Registros con ID {$id_reg}=>{$cant_reg}");
	if ($cant_reg > 0)
	{
		$fila2 = mysqli_fetch_array($result2);
		$nombre_contacto = $fila2["name"];
		$fono = $fila2["fono"];
		$intentos = $fila2["attempts"];
	}
	write_log("Nombre Contacto:{$nombre_contacto}/Fono:{$fono}");
}

$texto = "update omega_campaign.".$tabla." set state='enproceso',agent='{$_SESSION['idagente']}' where id='{$id_reg}'";
$result = mysqli_query($link,$texto);

$texto = "insert into omega_report.interacciones_activas (hora_fecha,hora,fecha,nombre_cliente,tipo_cola,nombre_cola,id_cola,idsitio,nombre_sitio,estado,id_agente,id_gestion,origen,uniqueid,nombre_agente,estado2,tipo_asignacion,fallo_atender) values ('".date("Y-m-d H:i:s")."','".date("H:i:s")."','".date("Y-m-d")."','{$nombre_contacto}','{$tipo_cola}','{$nombre_camp}','{$id_camp}','{$id_sitio}','','Up','{$_SESSION['idagente']}','{$id_reg}','{$fono}','inb_cmp_xxx','{$_SESSION['nombre']}','2','0','$intentos')";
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