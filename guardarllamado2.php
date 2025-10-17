<?php
  include("./config_sisma.php");
  $sCola= $_REQUEST['cola'];
  $sCallID= $_REQUEST['callid'];
  $sMotivo= $_REQUEST['motivo'];
  $sSubmotivo= $_REQUEST['submotivo'];
  $sRut= $_REQUEST['text_rut'];
  $sNombre = $_REQUEST['nombre'];
  $sNumero = $_REQUEST['numero'];
  
  $fecha = date("Y-m-d"); 
  $hora = date('H:i:s', time());
  $Ejecutivo = $_REQUEST['nombreagente'];
  $idagente = $_REQUEST['idagente'];  
  
  $texto = "select nombre from motivo where id=".$sMotivo;
  $result = mysqli_query($link,$texto);
  $row = mysqli_fetch_array($result);
  $sNombreMotivo=$row[0];
  mysqli_free_result($result); 

  $texto = "select count(*) from ".$db_report.".inbound where callid='".$sCallID."'";
  $result = mysqli_query($link,$texto);
  $row = mysqli_fetch_array($result);
  $sCant=$row[0];
  mysqli_free_result($result); 
  
  if ($cant > 0)
  {	  
  $texto = "update ".$db_report.".inbound set motivo='".utf8_decode($sNombreMotivo)."',submotivo='".utf8_decode($sSubmotivo)."',rut='".utf8_decode($sRut)."',cliente='".strtoupper(utf8_decode($sNombre))."' where callid='".$sCallID."'";
  mysqli_query($link,$texto);
  }
  /*
  else
  {
  $texto = "insert into ".$db_report.".inbound (callid,) values (motivo='".utf8_decode($sNombreMotivo)."',submotivo='".utf8_decode($sSubmotivo)."',rut='".utf8_decode($sRut)."',cliente='".strtoupper(utf8_decode($sNombre))."' where callid='".$sCallID."'";
  mysqli_query($link,$texto);	  
  }
  */
  mysqli_query($link,$texto);
  	  
  $texto = "insert into ".$db_report.".clientes (rut,nombre) values ('".utf8_decode($sRut)."','".strtoupper(utf8_decode($sNombre))."')";
  mysqli_query($link,$texto);
  mysqli_close($link);

  echo "<script languaje='javascript' type='text/javascript'>window.close();</script>";
?>