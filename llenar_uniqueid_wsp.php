<?php
 
 session_start();
 include "config_sisma.php";

    
    ///consultamos a la base
    
    $codigo = utf8_decode($_POST['codigo']);
    $_SESSION['uniqueid_llenado_wsp'] = $codigo;
    

    $consulta = "UPDATE omega_report.ws_message SET estado_mensaje = 0 WHERE uniqueid = '".($codigo). "'";
  
    $result1 = mysqli_query($link, $consulta);
    print_r($consulta);
    
   
    
?>