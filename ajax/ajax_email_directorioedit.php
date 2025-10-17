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

include '../config_sisma.php';
mysqli_select_db($link, $db_report);

$valores='';
foreach ($_SESSION['contactos'] as $v1=>$v2) 
{	  
		  $nombre=$v2['field'];
		  $valores=$valores.",".$nombre."='".$$nombre."'";
}
$valores = substr($valores,1);
$nombre='idcliente';
$texto  =   "UPDATE sismareport.contactos SET ".$valores." WHERE idcliente=".$$nombre;
write_log($texto);


$result = mysqli_query($link, $texto) or die('Error' . mysqli_errno());
if ($result) 
{
        echo 1;
} else {
        echo '*A ocurrido un problema al actualizar el contacto';
}
?>
