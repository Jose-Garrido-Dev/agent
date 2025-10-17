<?php
    include './user_status.php';
    include './functions/testing.php';
  include("./config_sisma.php");
  
  $sCallID = $_REQUEST['callid'];
  $sCola =  $_REQUEST['cola'];
  $sAni  =  $_REQUEST['ani'];
  $sDnis =  $_REQUEST['dnis'];
  
  $texto = "SELECT cliente from ".$db_report.".inbound where callid='".$sCallID."'";
  $result = mysqli_query($link, $texto);
  write_log($texto);
  if (mysqli_num_rows($result) > 0) 
  {
     write_log("El llamado $sCallID se encuentra registrado en la tabla llamados");
     $fila=mysqli_fetch_array($result);
	 $nombre_cliente=$fila[0];
	 if (trim($nombre_cliente) != trim(''))
	 {
		header("Location:./inbound_cliente.php?callid=".$sCallID.'&cola='.$sCola.'&ani='.$sAni."&dnis=".$sDnis);  
	 }
	 else
	 {
		header("Location:./inbound_buscacliente.php?callid=".$sCallID.'&cola='.$sCola.'&ani='.$sAni."&dnis=".$sDnis);  
	 }
  }
  else
  {
	 write_log("El llamado $sCallID NO se encuentra registrado en la tabla llamados");			
 	 header("Location:./inbound_buscacliente.php?callid=".$sCallID.'&cola='.$sCola.'&ani='.$sAni."&dnis=".$sDnis); 
  }
  
 $texto = "update ".$db_report.".inbound set motivo='sin asignar', submotivo= 'sin asignar' where callid='".$sCallID."'";
 mysqli_query($link, $texto);
?>