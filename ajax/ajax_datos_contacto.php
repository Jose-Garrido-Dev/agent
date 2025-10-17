<?php
session_name('omegacrm');
session_start();

include '../functions/testing.php';
include '../config_sisma.php';

$idcliente = $_POST['idcliente'];
write_log("idcliente:".$idcliente);

$consulta_datos = "SELECT * FROM ".$_SESSION["tabla_cliente"]." WHERE idcliente='".$idcliente."' limit 1"; 
write_log('Consulta:'.$consulta_datos); 
$result_datos = mysqli_query($link, $consulta_datos);
$rows = mysqli_num_rows($result_datos);

$data='';
while($fila_datos = mysqli_fetch_array($result_datos))
{ 
        foreach ($_SESSION['contactos'] as $v1=>$v2) 
		{
			$data=$data.';'.$v2['field'].','.$fila_datos[$v2['field']].','.$v2['campo'];
        }
}

$data=substr($data,1);
write_log($data);
echo $data;
?>
