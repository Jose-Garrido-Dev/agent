<?php
	session_name('omegacrm');
	session_start();
	include './user_status.php';
	include("./config_sisma.php");
	include './functions/testing.php';

	$idagente = $_SESSION['idagente'];

	$outtabla=$_REQUEST['tabla'];
	$idregistro=$_REQUEST['registro'];
    $fono=$_REQUEST['telefono'];
    $contacto=$_REQUEST['contacto'];
    $intentos=$_REQUEST['intentos'];
    write_log('Tabla:'.$outtabla.'/registro:'.$idregistro.'/Fono:'.$fono.'/Contacto:'.$contacto.'/Intentos:'.$intentos);

	$id_campana=substr($outtabla,6);
	$sql_campana = "select name,site from {$db_campaign}.campaigns where id={$id_campana} limit 1";
	$res_campana= mysqli_query($link,$sql_campana);
	write_log($sql_campana);
	$fila = mysqli_fetch_assoc($res_campana);
	$nombre=$fila['name'];
    $nombre=substr($nombre,strpos($nombre,'_')+1);
	$site=$fila['site'];
	write_log('nombre campaña:'.$nombre);
	write_log('sitio:'.$site);
	mysqli_free_result($res_campana);

    $texto = "Update  {$db_campaign}.{$outtabla} set state='enproceso', agent='{$idagente}' where id={$idregistro}";
    write_log($texto);
    $result = mysqli_query($link,$texto); 
    mysqli_free_result($result);

	$texto = "insert into omega_report.interacciones_activas (tipo_cola,nombre_cola,id_cola,idsitio,id_agente,id_gestion,hora_fecha,fecha,hora,origen,nombre_cliente,fallo_atender) values ('6','".$nombre."','".$id_campana."','".$site."','".$idagente."','".$idregistro."','".date("Y/m/d H:i:s")."','".date("Y/m/d")."','".date("H:i:s")."','".$fono."','".$contacto."','".$intentos."')";
	write_log($texto);
	$result = mysqli_query($link,$texto);
    mysqli_free_result($result);
	mysqli_close($link);

	if ($result)
	  echo 1;
	else
	  echo 0;	
?>
