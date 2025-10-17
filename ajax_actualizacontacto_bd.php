<?php
session_name('omegacrm');
session_start();
include './functions/testing.php';

$idatencion=$_POST['id_atencion'];
write_log('idatencion:'.$idatencion);
$idgestion=$_POST['idgestion'];
write_log('idgestion:'.$idgestion);

$valores='';
foreach ($_SESSION['contactos'] as $v1=>$v2) 
{
	$nombre=$v2['field'];
    $$nombre=$_POST[ $nombre];

	
	$valores=$valores.",".$nombre."='".$$nombre."'";
}
$valores = substr($valores,1);
write_log($valores); 	

include './config_sisma.php';
mysqli_select_db($link, $db_report);
$nombre = 'idcliente';
$texto  = "UPDATE ".$_SESSION["tabla_cliente"]." SET ".$valores." WHERE idcliente='".$$nombre."'";
write_log($texto);
$result = mysqli_query($link, $texto) or die('Error' . mysqli_errno());
if ($result) 
{
   $resp['estado']=0;
} 
else 
{
   $resp['estado']=1;	
   $resp['texto']='Ha ocurrido un problema al actualizar el contacto, por favor comuniquese con su Supervisor.';
}
mysqli_close($link);

header('Content-type: application/json');
echo json_encode($resp);
?>