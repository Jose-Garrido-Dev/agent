<?php
session_name('omegacrm');
session_start();
include './functions/testing.php';

$idatencion=$_POST['id_atencion'];
write_log('idatencion:'.$idatencion);
$idgestion=$_POST['idgestion'];
write_log('idgestion:'.$idgestion);

$rut=$_POST['rut'];
$nombre=$_POST['nombre'];
write_log($rut);
write_log($nombre);

include './config_sisma.php';
mysqli_select_db($link, $db_report);
$texto  = "insert into ".$_SESSION["tabla_cliente"]." (idcliente,campo1) values ('{$rut}','{$nombre}')";
write_log($texto);
$result = mysqli_query($link, $texto) or die('Error' . mysqli_errno());
if ($result) 
{
   $resp['estado']=0;
} 
else 
{
   $resp['estado']=1;	
   $resp['texto']='Ha ocurrido un problema al crear el contacto, por favor comuniquese con su Supervisor.';
}
mysqli_close($link);

header('Content-type: application/json');
echo json_encode($resp);
?>