<?php 
  session_start(); 
  date_default_timezone_set("America/Santiago");
  
  include("./config_sisma.php");
  
  $lnombre  = $_REQUEST['lnombre'];
  $lrut  = $_REQUEST['lrut'];	
  $lcomuna  = $_REQUEST['lcomuna'];
  $ledad  = $_REQUEST['ledad'];
  $lsexo  = $_REQUEST['lsexo'];
  $lisapre  = $_REQUEST['lisapre'];
  $lafp  = $_REQUEST['lafp'];
  $lfnac  = $_REQUEST['lfnac'];
  
  include("./config_sisma.php");
  $sInsert="insert into clientes (rut,nombre,comuna,edad,sexo,isapre,afp,fechanac) values ('".$lrut."','".$lnombre."','".$lcomuna."','".$ledad."','".$lsexo."','".$lisapre."','".$lafp."','".$lfnac."')";
  mysqli_query($link,$sInsert); 
  mysqli_close($link);
  
  $sTotal  = $_REQUEST['total'];
  $sIDCamp  = $_REQUEST['idcamp'];
  $intentos = 1;  
  $tabla    = 'tabla_'.$sIDCamp;
  $sEjecutivo = $_SESSION['nombre'];
  $fecha    = date ("Y/m/d G:i:s");
   
  $sSQL='insert into '.$tabla.' ';
  
  for ($i = 1; $i <= $sTotal; $i++) 
  {
    $scampo  = $_REQUEST['campo_'.$i];
	$svalor  = $_REQUEST['valor_'.$i];
    
	if ($i==1)
	{
      $sSQL2="(`".$scampo."`";   	
	  $sSQL3="('".$svalor."'";  
	}
	else
	{
	  $sSQL2=$sSQL2.",`".$scampo."`"; 
	  $sSQL3=$sSQL3.",'".$svalor."'"; 
	}	
  }
  
  $sSQL2=$sSQL2.",`attempts`"; 
  $sSQL3=$sSQL3.",'".$intentos."'"; 
  
  $sSQL2=$sSQL2.",`agent`"; 
  $sSQL3=$sSQL3.",'".$sEjecutivo."'"; 

  $sSQL2=$sSQL2.",`state`"; 
  $sSQL3=$sSQL3.",'contactado'"; 

  $sSQL2=$sSQL2.",`datecontact`)"; 
  $sSQL3=$sSQL3.",'".$fecha."')"; 
  
  $sSQL=$sSQL.$sSQL2.' VALUES '.$sSQL3;
    
  include("./config_sisma.php");
  mysqli_query($link,$sSQL); 
  mysqli_close($link);
  $direccion='Location:./inbound.php?v_rut='.$lrut;
  header($direccion); 
  exit(); 
?>