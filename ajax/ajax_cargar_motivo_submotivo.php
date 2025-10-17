<?php
include '../functions/testing.php';

$motivo = $_POST['motivo'];
$submotivo = $_POST['submotivo'];
$tipo = $_POST['tipo'];
$gestion = $_POST['gestion'];


include '../config_sisma.php';

$consulta0 = "SELECT nombre FROM sisma.motivo  WHERE id = '".$motivo . "'";
$result_0 = mysqli_query($link, $consulta0);
$fila_0 = mysqli_fetch_array($result_0);

$motivo = $fila_0['nombre'];


$consulta1 = "SELECT nombre FROM sisma.submotivo  WHERE id = '".$submotivo . "'";
$result_1 = mysqli_query($link, $consulta1);
$fila_1 = mysqli_fetch_array($result_1);

$submotivo = $fila_1['nombre'];

if ($tipo == 1) {


  $texto  =   "UPDATE sismareport.inbound_motivos SET motivo='".$motivo."',submotivo='".$submotivo."' WHERE callid = ".$gestion . " ";
 
  $result = mysqli_query($link, $texto) or die('Error' . mysqli_errno());

  if ($result) {
      echo 11;
  } else {
      echo '*A ocurrido un problema al actualizar el contacto';
  }
 
}
if ($tipo == 2) {

  
 
}
if ($tipo == 3) {

  $texto  =   "UPDATE omega_report.chat_inbound SET motivo='".$motivo."',submotivo='".$submotivo."' WHERE uniqueid = '".$gestion . "'";
 
  $result = mysqli_query($link, $texto) or die($texto . mysqli_errno());

  if ($result) {
      echo 11;
  } else {
      echo '*A ocurrido un problema al actualizar el contacto';
  }
 
}
if ($tipo == 4) {

  $texto  =   "UPDATE omega_report.ws_inbound SET motivo='".$motivo."',submotivo='".$submotivo."' WHERE uniqueid = '".$gestion . "'";
 
  $result = mysqli_query($link, $texto) or die('Error' . mysqli_errno());

  if ($result) {
      echo 11;
  } else {
      echo '*A ocurrido un problema al actualizar el contacto';
  }
 
}



   

?>
