<?php
session_name('omegacrm');
session_start();

include '../functions/testing.php';

$idcliente_seleccionado = $_POST['idcliente_seleccionado'];
$idseleccionado = $_POST['id_seleccionado'];

$_SESSION['idcliente_seleccionado'] = $idcliente_seleccionado;
$_SESSION['id_seleccionado'] = $idseleccionado;

write_log("idcliente_seleccionado:".$_SESSION['idcliente_seleccionado']);
write_log("id_seleccionado:".$_SESSION['id_seleccionado']);
?>
