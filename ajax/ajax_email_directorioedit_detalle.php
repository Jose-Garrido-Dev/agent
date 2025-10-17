<?php
session_name('omegacrm');
session_start();
include '../functions/testing.php';

foreach ($_SESSION['contactos'] as $v1=>$v2) 
{
	      $nombre=$v2['field'];
          $$nombre=$_POST[ $nombre];
		  write_log($$nombre.'=$_POST['. $nombre.']'); 	
}
$idatencion=$_POST['id_atencion'];
write_log('idatencion:'.$idatencion);
$idgestion=$_POST['idgestion'];
write_log('idgestion:'.$idgestion);

$nombre_apellido = $nombres . " " . $apellidos;


include '../config_sisma.php';
mysqli_select_db($link, $db_report);

$valores='';
//$cadena_ws='';
foreach ($_SESSION['contactos'] as $v1=>$v2) 
{	  
	      write_log($v2['field'].'/'.$nombre.'/'.$$nombre.'/'.$v2['ws']);
	
		  $nombre=$v2['field'];
		  $valores=$valores.",".$nombre."='".$$nombre."'";
	      //$cadena_ws=$cadena_ws."&".$v2['ws']."=".$$nombre; 
}
$valores = substr($valores,1);
$nombre='idcliente';
$texto  =   "UPDATE sismareport.contactos SET ".$valores." WHERE idcliente=".$$nombre;
write_log($texto);
$result = mysqli_query($link, $texto) or die('Error' . mysqli_errno());
if ($result) 
{
        echo 1;
} 
else {
        echo '*A ocurrido un problema al actualizar el contacto';
}

$aux1='campo1';
$aux2='campo2';
$nombre_apellido = $$aux1." ".$$aux2;
$texto1  =   "UPDATE omega_report.interacciones_activas SET nombre_cliente='".$nombre_apellido."' WHERE id=".$idatencion;
write_log($texto1);
$result1 = mysqli_query($link, $texto1) or die('Error' . mysqli_errno());

if ($result1) {
        echo 1;
} 
else {
        echo '*A ocurrido un problema al actualizar el contacto';
}
?>
