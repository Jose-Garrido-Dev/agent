<?php
include './user_status.php';
include './functions/testing.php';


  
  $sNRut  = $_REQUEST['v_rut'];
  $sIDllamado = $_REQUEST['IDllamado']; 
  $sMGestion  = $_REQUEST['mgestion'];
  $sComentario = $_REQUEST['comentario'];

  session_start(); 
  $Ejecutivo = $_SESSION['nombre'];
    
  $texto = "call sp_guardagestion('".$sIDllamado."','".$sMGestion."','".$sComentario."','".$Ejecutivo."','".$sNRut."')";
	
  $result = mysqli_query($link,$texto); 
  $row = mysqli_fetch_array($result);
  $variable=$row[0];

  mysqli_free_result($result); 
  mysqli_close($link);
  
  header("Location:./informacionb.php?v_rut=".$sNRut."&ID=".$sIDllamado);
 
