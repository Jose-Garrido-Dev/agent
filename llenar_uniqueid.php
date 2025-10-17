<?php
   include "config_sisma.php";
 session_start();
 

    
    ///consultamos a la base
    
    $codigo = utf8_decode($_POST['codigo']);
	$_SESSION['uniqueid_llenado'] = $codigo;
    
   
    


  
    
///consultamos a la base


  $consulta = "UPDATE omega_report.chat_message SET estado_mensaje = 0 WHERE uniqueid = '".($codigo). "'";
  
  $result1 = mysqli_query($link, $consulta);
  print_r($consulta);
	
?>