<?php

include './functions/testing.php';

  session_start(); 
  date_default_timezone_set("America/Santiago");
  
  include("./config_sisma.php");
  
  $sTotal  = $_REQUEST['total'];
  $sIDCamp  = $_REQUEST['idcamp'];
  $sNameCamp  = utf8_encode($_REQUEST['nombrecamp']);
  $rut = $_REQUEST['v_rut']; 
  $namecli = utf8_encode($_REQUEST['namecli']);    
  $intentos = 1;  
  $tabla    = 'tabla_'.$sIDCamp;
  $sEjecutivo = $_SESSION['nombre'];
  $idAgente =$_SESSION['idagente'];
  $fecha    = date ("Y/m/d G:i:s");
   
  $sSQL='insert into '.$tabla.' ';
  
  for ($i = 1; $i <= $sTotal; $i++) 
  {
    $scampo  = utf8_encode($_REQUEST['campo_'.$i]);
	$svalor  = utf8_encode($_REQUEST['valor_'.$i]);
    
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
    
  include("./config_out.php");
  mysqli_query($link,$sSQL); 
  mysqli_close($link);
  
    $fecha2 = date ("Y/m/d");
  $Hora2  = date ("G:i:s");
  include("./config_sisma.php");  
 $texto = "insert into llamados (ejecutivo,idejecutivo,rut_cliente,nombre_cliente,numero,tipo,fecha,hora,campana,idcampana) values('".$sEjecutivo."','".$idAgente."','".$rut."','".$namecli."','0','inbound','".$fecha2."','".$Hora2."','".$sNameCamp."','".$sIDCamp."')";
  mysqli_query($link,$texto); 
  mysqli_close($link);
  echo $texto;
  
  header("Location:./detalle.php");
?>