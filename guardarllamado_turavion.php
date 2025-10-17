<?php
header("Content-type: text/html; charset=ISO-8859-1");
include("./config_sisma.php");
$sCola= $_REQUEST['cola'];
$sCallID= $_REQUEST['callid'];
$sMotivo= $_REQUEST['motivo'];
$sSubmotivo= $_REQUEST['submotivo'];
$codcliente= $_REQUEST['codcliente'];
$numnegocio = $_REQUEST['numnegocio'];
$sNumero = $_REQUEST['numero'];
$comentario = $_REQUEST['comentario'];

$fecha = date("Y-m-d"); 
$hora = date('H:i:s', time());
$Ejecutivo = $_REQUEST['nombreagente'];
$idagente = $_REQUEST['idagente'];  

$texto = "select nombre from motivo where id=".$sMotivo;
$result = mysql_query($texto,$link); 
$row = mysql_fetch_array($result);
$sNombreMotivo=$row[0];
mysql_free_result($result); 

$texto = "select count(*) from ".$db_report.".inbound where callid='".$sCallID."'";
$result = mysql_query($texto,$link); 
$row = mysql_fetch_array($result);
$sCant=$row[0];
mysql_free_result($result); 

if ($sCant > 0)
{
	$texto = "update ".$db_report.".inbound set comentario='".utf8_decode($comentario)."',motivo='".utf8_decode($sNombreMotivo)."',submotivo='".utf8_decode($sSubmotivo)."',codcliente='".utf8_decode($codcliente)."',numnegocio='".strtoupper(utf8_decode($numnegocio))."' where callid='".$sCallID."'";
	mysql_query($texto,$link); 
}
/*
else
{
$texto = "insert into ".$db_report.".inbound (callid,) values (motivo='".utf8_decode($sNombreMotivo)."',submotivo='".utf8_decode($sSubmotivo)."',rut='".utf8_decode($sRut)."',cliente='".strtoupper(utf8_decode($sNombre))."' where callid='".$sCallID."'";
mysql_query($texto,$link);	  
}
*/
mysql_query($texto,$link); 
  
mysql_close($link);

echo "<script languaje='javascript' type='text/javascript'>window.close();</script>";
?>