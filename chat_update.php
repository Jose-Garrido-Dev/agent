<?php

$uniqueid = utf8_decode($_POST['uniqueid']);
$nombres = 	utf8_decode($_POST['nombre']);
$rut = utf8_decode($_POST['rut']);


include "config.php";
    
///consultamos a la base


  $consulta = "UPDATE omega_report.chats SET nombre_cliente = '".($nombres). "' WHERE uniqueid = '".($uniqueid). "'";

  $result1 = mysqli_query($link, $consulta);
  print_r($consulta);


 




?>
