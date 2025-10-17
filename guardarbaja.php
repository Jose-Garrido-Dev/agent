<?php

include './user_status.php';
include './functions/testing.php';

  $sCallID= $_REQUEST['callid'];
  $snombreagente= $_REQUEST['nombreagente'];
  $sidagente= $_REQUEST['idagente'];
  $srazon= $_REQUEST['razon'];
  $sotro= $_REQUEST['otro'];
  $scalidad= $_REQUEST['calidad'];
  $smotivo= $_REQUEST['motivo'];
  $sprobabilidad= $_REQUEST['probabilidad'];
  $stelefono= $_REQUEST['telefono'];

  $fecha = date("Y-m-d"); 
  $hora = date('H:i:s', time());
  
  $stexto = "select rut_cliente,nombre_cliente,cola from llamados force index (ind_callid) where callid='".$sCallID."'";  
  $result = mysqli_query($link,$stexto); 
  $fila=mysqli_fetch_array($result);   
  $sNombreCliente = utf8_encode($fila['nombre_cliente']);
  $sRut = $fila['rut_cliente'];
  mysqli_free_result($result);   
  
  $stexto = "insert into bajapoliza (callid,rut,nombre,razon,otro,calidad,califica,probabilidad,telefono,idejecutivo,nombreejecutivo,fecha,hora) 
  values ('".$sCallID."','".$sRut."','".$sNombreCliente."','".$srazon."','".$sotro."','".$scalidad."','".$smotivo."','".$sprobabilidad."','".$stelefono."','".$sidagente."','".$snombreagente."','".$fecha."','".$hora."')";  
  mysqli_query($link,$stexto);
  
  
  if ($srazon == 'Venta Materia')
  {
    $stexto = "insert into tabla_13 (fono,name,campo1) values ('".$stelefono."','".$sNombreCliente."','".$sRut."')";
	mysqli_query($link,$stexto);
  }
  	
  echo "<script languaje='javascript' type='text/javascript'>window.close();</script>";
?>