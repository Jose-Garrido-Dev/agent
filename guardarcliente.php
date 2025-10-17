<?php

include './functions/testing.php';

  $sCola= $_REQUEST['cola'];
  $sCallID= $_REQUEST['callid'];
  $sRut= $_REQUEST['rut'];
  $sNumero= $_REQUEST['numero'];
  
  $texto = "select nombre from clientes where rut='".$sRut."'";
  $result = mysqli_query($link,$texto); 
  $row = mysqli_fetch_array($result);
  $sNombre=$row[0];
  mysqli_free_result($result); 
  
  $texto = "update llamados set rut_cliente='".$sRut."',nombre_cliente='".$sNombre."',numero='".$sNumero."' where callid='".$sCallID."'";

  mysqli_query($link,$texto); 
  mysqli_close($link);
  header("Location:./inbound_cliente.php?callid=".$sCallID."&cola=".$sCola);
?>