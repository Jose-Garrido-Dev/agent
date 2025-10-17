<?php



include "config.php";


//$_SESSION['nombre_cliente'] = utf8_decode($_POST['nombre']);
$_SESSION['uniqueid_ventana_derecha'] = utf8_decode($_POST['uniqueid']);
$_SESSION['uniqueid1'] = $_SESSION['uniqueid_ventana_derecha'];
$texto = "SELECT * FROM omega.contactos WHERE nombres = '" . $_SESSION['nombre_cliente'] . "'";
$result_info = mysqli_query($link, $texto);
$fila_cliente2 = mysqli_fetch_array($result_info);	
$rut = $fila_cliente2['rut'];
$nombres_cl = $fila_cliente2['nombres'];
$direccion = $fila_cliente2['direccion'];
$correo_m = $fila_cliente2['correo'];
$telefono = $fila_cliente2['telefono'];
$empresa = $fila_cliente2['empresa'];
?>
