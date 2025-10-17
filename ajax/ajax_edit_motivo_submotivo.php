<?php
session_name('omegacrm');
session_start();

include '../functions/testing.php';
include($_SERVER['DOCUMENT_ROOT']."/config_omega.php");

write_log('Inicio');

$motivo = $_POST['motivo'];
$submotivo = $_POST['submotivo'];
$tipo = $_POST['tipo'];
$gestion = $_POST['gestion'];
$comentario= $_POST['comentario'];
write_log("motivo:{$motivo}/submotivo:{$submotivo}/tipo:{$tipo}/gestion:{$gestion}/comentario:{$comentario}");

write_log('cliente:'.$cliente_omega);
if ($cliente_omega == 'HDI')
{	
	$liquidador= $_POST['liquidador'];
	write_log('liquidador:'.$liquidador);
	$taller= $_POST['taller'];
	write_log('taller:'.$taller);
	$siniestro= $_POST['siniestro'];
	write_log('siniestro:'.$siniestro);
	$condiciones= $_POST['condiciones'];
	write_log('condiciones:'.$condiciones);
}

$consulta0 = "SELECT nombre FROM sisma.motivo  WHERE id = '".$motivo . "'";
write_log($consulta0);
$result_0 = mysqli_query($link, $consulta0);
$fila_0 = mysqli_fetch_array($result_0);
$motivo = $fila_0['nombre'];
write_log('motivo:'.$motivo);

$consulta1 = "SELECT nombre FROM sisma.submotivo  WHERE id = '".$submotivo . "'";
write_log($consulta1);
$result_1 = mysqli_query($link, $consulta1);
$fila_1 = mysqli_fetch_array($result_1);
$submotivo = $fila_1['nombre'];
write_log('submotivo:'.$submotivo);


switch ($tipo)
{	
	case 1: 
		$texto = "UPDATE sismareport.inbound_motivos SET motivo='".$motivo."',submotivo='".$submotivo."',comentario='".$comentario."'";

		if ($cliente_omega == 'HDI')
		{
		$texto .= ",campo1='".$liquidador."',campo2='".$taller."',campo3='".$siniestro."',campo4='".$condiciones."'"; 	
		}
		$texto .= " WHERE id=".$gestion;	
		write_log($texto);
		$result = mysqli_query($link, $texto);

		 if ($result) {
		  echo 11;
		 } 
		else {
		  echo 'A ocurrido un problema al actualizar el contacto';
		}		
		
		break;
		
	case 2:	
		$texto =   "UPDATE sismareport.report_email SET motivo='{$motivo}',submotivo='{$submotivo}',comentario='{$comentario}' WHERE id_email_inbound='{$gestion}' and idagente='{$_SESSION['idagente']}'";
		write_log($texto);
		$result = mysqli_query($link, $texto);

		 if ($result) {
		  echo 11;
		 } 
		else {
		  echo 'A ocurrido un problema al actualizar el contacto';
		}	
		
		break;
		
	case 3:
		$texto = "UPDATE omega_report.chat_inbound SET motivo='{$motivo}',submotivo='{$submotivo}',comentario='{$comentario}' WHERE id= '{$gestion}'";
		write_log($texto);
		$result = mysqli_query($link, $texto) or die($texto . mysqli_errno());
		
		if ($result) 
		{
			echo 11;
		} 
		else 
		{
			echo '*A ocurrido un problema al actualizar el contacto';
		}
        break; 
		
	case 4: //whatsapp
		$texto = "UPDATE omega_report.ws_inbound SET motivo='{$motivo}',submotivo='{$submotivo}',comentario='{$comentario}' WHERE id= '{$gestion}'";
		write_log($texto);
		$result = mysqli_query($link, $texto) or die($texto . mysqli_errno());
		
		if ($result) 
		{
			echo 11;
		} 
		else 
		{
			echo '*A ocurrido un problema al actualizar el contacto';
		}
        break; 		
	case 10: //facebook
		$texto = "UPDATE omega_report.fb_inbound SET motivo='{$motivo}',submotivo='{$submotivo}',comentario='{$comentario}' WHERE id= '{$gestion}'";
		write_log($texto);
		$result = mysqli_query($link, $texto) or die($texto . mysqli_errno());
		
		if ($result) 
		{
			echo 11;
		} 
		else 
		{
			echo '*A ocurrido un problema al actualizar el contacto';
		}
        break; 				
		
	case 11: //Instagram
		$texto = "UPDATE omega_report.ig_inbound SET motivo='{$motivo}',submotivo='{$submotivo}',comentario='{$comentario}' WHERE id= '{$gestion}'";
		write_log($texto);
		$result = mysqli_query($link, $texto) or die($texto . mysqli_errno());
		
		if ($result) 
		{
			echo 11;
		} 
		else 
		{
			echo '*A ocurrido un problema al actualizar el contacto';
		}
        break; 					
}

/*
if ($tipo == 1) 
{
    $texto = "UPDATE sismareport.inbound_motivos SET motivo='".$motivo."',submotivo='".$submotivo."',comentario='".$comentario."'";
	
	if ($cliente_omega == 'HDI')
	{
	$texto .= ",campo1='".$liquidador."',campo2='".$taller."',campo3='".$siniestro."',campo4='".$condiciones."'"; 	
	}
	$texto .= " WHERE id=".$gestion;	
	write_log($texto);
    $result = mysqli_query($link, $texto);

     if ($result) {
      echo 11;
     } 
	else {
      echo 'A ocurrido un problema al actualizar el contacto';
    }
 
}
if ($tipo == 2) 
{
    $texto = "UPDATE sismareport.email_inbound SET motivo='".$motivo."',submotivo='".$submotivo."',comentario='".$comentario."'";
	
	$texto .= " WHERE id=".$gestion;	
	write_log($texto);
    $result = mysqli_query($link, $texto);

     if ($result) {
      echo 11;
     } 
	else {
      echo 'A ocurrido un problema al actualizar el contacto';
    }
}
if ($tipo == 3) {

  $texto  =   "UPDATE omega_report.chat_inbound SET motivo='".$motivo."',submotivo='".$submotivo."' WHERE id = '".$gestion . "'";

  $result = mysqli_query($link, $texto) or die($texto . mysqli_errno());

  if ($result) {
      echo 11;
  } else {
      echo '*A ocurrido un problema al actualizar el contacto';
  }
 
}
if ($tipo == 4) {

  $texto  =   "UPDATE omega_report.ws_inbound SET motivo='".$motivo."',submotivo='".$submotivo."' WHERE id = '".$gestion . "'";
 
  $result = mysqli_query($link, $texto) or die('Error' . mysqli_errno());

  if ($result) {
      echo 11;
  } else {
      echo '*A ocurrido un problema al actualizar el contacto';
  }
 
}
*/
?>
