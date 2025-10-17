<?php 
  session_start(); 
  date_default_timezone_set("America/Santiago");
  
  include("./config_sisma.php");
  
  $sTotal  = $_REQUEST['total'];
  $sIDCamp  = $_REQUEST['idcamp'];
  $sNameCamp  = utf8_encode($_REQUEST['nombrecamp']);  
  $sIDReg  = $_REQUEST['idreg'];
  $intentos = $_REQUEST['intentos']; 
  $fono = $_REQUEST['fono']; 
  $namecli = utf8_encode($_REQUEST['namecli']);     
  $sRes  = $_REQUEST['resultado'];
  $intentos = $intentos+1;  
  $tabla    = 'tabla_'.$sIDCamp;
  $sEjecutivo = utf8_encode($_SESSION['nombre']);
  $idAgente =$_SESSION['idagente'];
  $fecha    = date ("Y/m/d G:i:s");
  $check= $_REQUEST['checkbox'];
  if ($check==1)
  {
    $agendar =$_REQUEST['agendar'];
    $tipo=$_REQUEST['tipo'];
  }
  else
  {
    $agendar ='null';
    $tipo='null';
  }
  $sSQL='Update '.$tabla.' set ';
  
  for ($i = 1; $i <= $sTotal; $i++) 
  {
    $scampo  = $_REQUEST['campo_'.$i];
	$svalor  = $_REQUEST['valor_'.$i];
    
	//echo $scampo.':'.$svalor.'<br>';
	if ($i==1)
	{
      $sSQL=$sSQL."`".$scampo."`='".$svalor."'";   	
	}
	else
	{
	  $sSQL=$sSQL.",`".$scampo."`='".$svalor."'"; 
	}	
  }
  
  $sSQL=$sSQL.",`attempts`='".$intentos."'"; 
  $sSQL=$sSQL.",`agent`='".$sEjecutivo."'"; 
  $sSQL=$sSQL.",`state`='".$sRes."'"; 
  $sSQL=$sSQL.",`datecontact`='".$fecha."'"; 
  $sSQL=$sSQL.",`agenda`='".$agendar."'"; 
  $sSQL=$sSQL.",`tipoagenda`='".$tipo."'";   
  $sSQL=$sSQL.' where id='.$sIDReg;
  echo $sSQL.'<br>';
  
  include("./config_sisma.php");
  mysqli_query($link,$sSQL); 
  mysqli_close($link);
   
  $fecha2 = date ("Y/m/d");
  $Hora2  = date ("G:i:s");
  include("./config_sisma.php");  
 $texto = "insert into llamados (ejecutivo,idejecutivo,rut_cliente,nombre_cliente,numero,tipo,fecha,hora,campana,idcampana) values('".$sEjecutivo."','".$idAgente."','0','".$namecli."','".$fono."','outbound','".$fecha2."','".$Hora2."','".$sNameCamp."','".$sIDCamp."')";
  mysqli_query($link,$texto); 
  mysqli_close($link);
  echo $texto;
  header("Location:./detalle.php");
?>