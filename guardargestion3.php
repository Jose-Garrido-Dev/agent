<?php
include './user_status.php';
include './functions/testing.php';

  
  $sNRut  = $_REQUEST['v_rut'];
  $sIDllamado = $_REQUEST['IDllamado']; 
  $sMGestion  = $_REQUEST['mgestion'];
  $sComentario = $_REQUEST['comentario'];
  $sIDG = $_REQUEST['IDG'];  

  session_start(); 
  $Ejecutivo = $_SESSION['nombre'];
    
  $texto = "update gestiones set motivo='".$sMGestion."', comentario='".$sComentario."' where id=".$sIDG;
  echo $texto;
  	
  $result = mysqli_query($link,$texto); 
  mysqli_fetch_array($result);
  mysqli_free_result($result); 
  mysqli_close($link);
  
  header("Location:./informacionb.php?v_rut=".$sNRut."&ID=".$sIDllamado);
  
?>  
