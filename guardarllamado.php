<?php
  include("./config_sisma.php");
  $sCola= $_REQUEST['cola'];
  $sCallID= $_REQUEST['callid'];
  $sMotivo= $_REQUEST['motivo'];
  $sSubmotivo= $_REQUEST['submotivo'];
  $fecha = date("Y-m-d"); 
  $hora = date('H:i:s', time());
  $Ejecutivo = $_REQUEST['nombreagente'];
  $idagente = $_REQUEST['idagente'];  
  
  $texto = "select nombre from motivo where id=".$sMotivo;
  $result = mysqli_query($link,$texto); 
  $row = mysqli_fetch_array($result);
  $sNombreMotivo=$row[0];
  mysqli_free_result($result); 
  
  $texto = "update ".$db_report.".inbound set motivo='".utf8_decode($sNombreMotivo)."',submotivo='".utf8_decode($sSubmotivo)."',cola='".utf8_decode($sCola)."' where callid='".$sCallID."'";
  mysqli_query($link,$texto); 
  mysqli_close($link);
  
  echo "<script languaje='javascript' type='text/javascript'>window.close();</script>";
?>