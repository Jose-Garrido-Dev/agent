<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" />
<title>AGENTE SISMA CRM</title>
<?php
include("./user_status.php");
include './functions/testing.php';

$type  = $_REQUEST['type'];
$sEjecutivo = $_SESSION['nombre'];
$sAnexo = $_SESSION['anexo'];
$idagente = $_SESSION['idagente'];

include("./fuentes.php");
include("./encabezado2.php");
$fila1 = $_SESSION['fila1'];
$fila2 = $_SESSION['fila2'];

?>
<style type="text/css">
<!--
a:link {
	text-decoration: none;
}
a:visited {
	text-decoration: none;
}
a:hover {
	text-decoration: none;
}
a:active {
	text-decoration: none;
}
.Estilo30 {
	font-family: Arial;
	font-size: 16px;
	color: #DD8500;
	font-style: italic;
	font-weight: bold;
}
.Estilo44 {
	font-family: Arial;
	font-size: 12px;
	color: #666666;
	font-weight: bold;
}
.Estilo32 {	color: #666666;
	font-size: 12px;
	font-family: Arial;
}
-->
</style>
</head>
<?PHP
include("./config_sisma.php");

$texto = "SELECT `agent_cpgn`.`cmpnid` FROM `agent_cpgn` INNER JOIN `campaign` ON (`agent_cpgn`.`cmpnid` = `campaign`.`id`) WHERE `campaign`.`state` = '1' AND `agent_cpgn`.`agentid` = '".$idagente."'";
$result = mysqli_query($link, $texto);
write_log($texto);
$items = mysqli_num_rows($result);
if ($items>0) { //El agente pertenece a lo menos a 1 campa�a
	write_log("El agente pertenece a $items campanas");
	$i=0;
	while($fila=mysqli_fetch_array($result))
	{
	  $valor=$fila['cmpnid'];
	  $pertenece[$i]=$valor;
	  $pertenece2[$valor]=$i;
	  $i++;
	} 
	mysqli_free_result($result); 

//Revisa si existen registros para marcar en las campa�as, selecciona el m�s antiguo por marcar
	if ($items==1) { //El agente pertenece solo a 1 campa�a
		write_log("El agente pertenece solo a 1 campana");

	//Selecciona registros enproceso
		$texto = "SELECT id,idsap,fono,name,datecontact,'out_tabla_".$pertenece[0]."' as tabla,".$pertenece[0]." as idtabla,attempts FROM out_tabla_".$pertenece[0]." where state='enproceso' and agent='".$idagente."' order by datecontact asc";
		$result2 = mysqli_query($link, $texto); 
		$items2 = mysqli_num_rows($result2);
		$i=0;
		while($fila=mysqli_fetch_assoc($result2)) {
			$enproceso_list[$i]=$fila;
			$i++;
		}

		mysqli_free_result($result2); 
			
	} else {  //El agente pertenece a mas de 1 campa�a

	//Selecciona registros enproceso
		for ($i = 0; $i <= $items-1; $i++) { 
			if ($i == 0) {
				$texto = "(SELECT id,idsap,fono,name,datecontact,attempts,'out_tabla_".$pertenece[$i]."' as tabla,".$pertenece[$i]." as idtabla FROM out_tabla_".$pertenece[$i]." where state='enproceso' and agent='".$idagente."')";
			} else {
				$texto = $texto." UNION (SELECT id,idsap,fono,name,datecontact,attempts,'out_tabla_".$pertenece[$i]."' as tabla,".$pertenece[$i]." as idtabla FROM out_tabla_".$pertenece[$i]." where state='enproceso' and agent='".$idagente."')";
			}
		}

		write_log($texto);
		$result2 = mysqli_query($link, $texto); 
		$items2 = mysqli_num_rows($result2);
		$i=0;
		while($fila=mysqli_fetch_assoc($result2)) {
			$enproceso_list[$i]=$fila;
			$i++;
		}

		mysqli_free_result($result2); 
	}
}

mysqli_close($link);   

?>
<body  scroll=AUTO>
<form name="mainframe" action="mainframe2.php" method="post">
<table width="800" border="0" align="left" cellpadding="0" cellspacing="0">
  <tr>
    <td width="161">&nbsp;</td>
    <td width="238">&nbsp;</td>
    <td width="194">&nbsp;</td>
    <td width="162">&nbsp;</td>
    <td width="45">&nbsp;</td>
  </tr>
  <tr>
    <td height="22">&nbsp;</td>
        <td colspan="3">
      <div align="right" class="Estilo30">&nbsp;</div>    </td>  
    <td><div align="center">&nbsp;</div></td>
  </tr>
  <tr>
    <td height="22">&nbsp;</td>
    <td colspan="2">&nbsp;</td>
    <td>&nbsp;</td>
    <td>&nbsp;</td>
  </tr>    
  <tr>
    <td height="22">&nbsp;</td>
    <td colspan="2">&nbsp;</td>
    <td>&nbsp;</td>
    <td>&nbsp;</td>
  </tr>
  <tr>
    <td height="21">&nbsp;</td>
    <td colspan="2">&nbsp;</td>
    <td>&nbsp;</td>
    <td>&nbsp;</td>
  </tr>
  <tr>
    <td>&nbsp;</td>
    <td>&nbsp;</td>
    <td>&nbsp;</td>
    <td>&nbsp;</td>
    <td>&nbsp;</td>
  </tr>
  <tr>
    <td height="52">&nbsp;</td>
    
<?PHP 
	if ($type=="alreadyused") {

?>
    <td colspan="4"><span class="Estilo30">El registro solicitado fue ocupado por otro ejecutivo, para mayor informaci&oacute;n consulte a su Supervisor. </span></td>
<?PHP
	} elseif ($type=="nocampaign") {
		
?>
    <td colspan="4"><span class="Estilo30">Usted no se encuentra registrado en ninguna campa&ntilde;a, para mayor informaci&oacute;n consulte a su Supervisor. </span></td>
<?PHP
	} elseif ($type=="noregister") {
?>
    <td colspan="4"><span class="Estilo30">No existen registros para discar en ninguna campa&ntilde;a activa para este ejecutivo, para mayor informaci&oacute;n consulte a su Supervisor. </span></td>
<?PHP
		
	}
?>

  </tr>
  <tr>
    <td height="19">&nbsp;</td>
    <td>&nbsp;</td>
    <td>&nbsp;</td>
    <td>&nbsp;</td>
    <td>&nbsp;</td>
  </tr>
  <tr>
    <td>&nbsp;</td>
    <td colspan="4">&nbsp;</td>
  </tr>
<?PHP
if (isset($enproceso_list) AND is_array($enproceso_list) and count($enproceso_list)>0) {
	$sismavar['outid'] = $enproceso_list[0]['id'];
	$sismavar['outtabla'] = $enproceso_list[0]['tabla'];
	$sismavar['outidtabla'] = $enproceso_list[0]['idtabla'];

	$enprocesotemp = urlencode(base64_encode(serialize($sismavar)));
	
	echo '<tr>';
	echo '<td>&nbsp;</td>';
	echo '<td colspan="4" class="Estilo30" align="center"><a href="llamadosalida_out.php?sismavar='.$enprocesotemp.'">Tiene Llamados En Proceso</a></td>';
	echo '</tr>';
	echo '<tr>';
	echo '<td>&nbsp;</td>';
	echo '<td colspan="4" class="Estilo30" align="center">&nbsp;</td>';
	echo '</tr>';
	$bgcolor = "#FFFFCC";
		
}
?>
  <tr>
    <td>&nbsp;</td>
    <td colspan="4">&nbsp;</td>
  </tr>
</table>
</form>
</body>
</html>