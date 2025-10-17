<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>AGENTE OMEGA</title>
<?php
include("./user_status.php");
$pagina='NUEVO LLAMADO - CLIENTE IDENTIFICADO';
include("./encabezado2.php");
include("./fuentes.php");
$sEjecutivo = $_SESSION['nombre'];
$idagente = $_SESSION['idagente'];
$sAnexo = $_SESSION['anexo'];
$sFecha2 = date ("d-m-Y");

include("./config_sisma.php");
$sCallID = $_REQUEST['callid'];
$sCola =  $_REQUEST['cola'];

$campos_cliente['codCliente']='CODIGO CLIENTE';
$campos_cliente['rut']='RUT';
$campos_cliente['nombre']='NOMBRE';
$campos_cliente['apellidop']='APELLIDO PATERNO';
$campos_cliente['apellidom']='APELLIDO MATERNO';
$campos_cliente['email']='EMAIL';
$campos_cliente['telefono']='TELEFONO';
$campos_cliente['tipo']='TIPO';
$campos_cliente['tipoPago']='TIPO PAGO';
$campos_cliente['direccionDefault']='DIRECCION';
$campos_cliente['direccionDefaultLatitud']='LATITUD';
$campos_cliente['direccionDefaultLongitud']='LONGITUD';
$campos_cliente['direccionDefaultvalidada']='DIRECCION VALIDADA';
$campos_cliente['credito']='CREDITO';
$campos_cliente['venta']='VENTA';
$campos_cliente['meta']='META';
$campos_cliente['fechaUltimaVisita']='FECHA ULTIMA VISITA';
$campos_cliente['fechaProximaVisita']='FECHA PROXIMA VISITA';
$campos_cliente['direccion']='DIRECCION';
$campos_cliente['codEstado']='CODIGO ESTADO';
$campos_cliente['codGiro']='CODIGO GIRO';
$campos_cliente['estado']='ESTADO';

$aux = substr($sCola,0,3);
$tipo=''; 
if (strtoupper($aux)==strtoupper("CB_")) // si la campaña es de callback comienza con CB_
{
	$sCola2=substr($sCola,3);
	$pos = strpos($sCola2,'_'); 
	if ($pos) { // verifico si el nombre esta formado por IDSITE_CAMPANA
		$sCola2 = 'CB_'.substr($sCola2,$pos+1); // le saco el ID de Site y muestro solo el nombre
	} else {
		$sCola2=$sCola;
	}  
} else { 
	$pos = strpos($sCola,'_'); 
	if ($pos) {
		$sCola2 = substr($sCola,$pos+1);
	} else {
		$sCola2=$sCola;
	}
}

$stexto = "select rut,cliente,estado_rut from ".$db_report.".inbound force index (llam_02) where callid='".$sCallID."'";  
//echo $stexto;	
$result = mysqli_query($link,$stexto); 
$fila=mysqli_fetch_assoc($result);   
$sNombreCliente = utf8_encode($fila['cliente']);
$sRut = $fila['rut'];
$rutcondv = substr($sRut,0,strlen($sRut)-1)."-".substr($sRut,-1);

$estado_rut = $fila['estado_rut'];

mysqli_free_result($result);   
?>
<style type="text/css">
<!--
body {
	margin-left: 0px;
	margin-top: 0px;
	margin-right: 0px;
	margin-bottom: 0px;
}
-->
</style>
<script>
$( document ).ready(function() {
    <?php
	$texto ="select motivo.id from motivo,cola_motivo where motivo.id=cola_motivo.idmotivo and cola_motivo.cola='".$sCola."'";
    $result = mysqli_query($link,$texto); 
    $row = mysqli_fetch_array($result);
    $sMinid=$row[0];
    mysqli_free_result($result);
	?>
    cargasubmotivo(<?php echo $sMinid; ?>);
});  
</script>
</head>

<body>
<?php 
include("./config_sisma.php");
$stexto = "select motivo.id,motivo.nombre from motivo,cola_motivo where motivo.id=cola_motivo.idmotivo and cola_motivo.cola='".$sCola."'";  
$result = mysqli_query($link,$stexto); 
$i=0;
while ($fila=mysqli_fetch_array($result))
{   
	$motivo[$i][0]= $fila[0];
	$motivo[$i][1]= $fila[1];
	$i++;
}
mysqli_free_result($result); 
?>
<form  action="guardarllamado.php" method="post">
  <table width="100%" border="0" cellspacing="0" cellpadding="0">
    <tr>
      <td width="10%">&nbsp;</td>
      <td width="17%">&nbsp;</td>
      <td width="1%">&nbsp;</td>
      <td width="61%">&nbsp;</td>
      <td width="11%">&nbsp;</td>
    </tr>

    <tr>
      <td height="196" colspan="5">
	  <table width="80%" height="197" border="0" align="center" cellpadding="0" cellspacing="0" bgcolor="<?php echo $fondo3;?>">
        <tr>
          <td width="21%" height="39"><div align="right" class="Estilo3">COLA : </div></td>
          <td width="1%">&nbsp;</td>
          <td width="19%"><div class="Estilo3"><?php echo $sCola2;?></div></td>
          <td width="59%" rowspan="2"><span class="Estilo3">
            <input type="submit" name="Submit" value="GUARDAR ATENCION" class="Estilo3"/>
          </span></td>
        </tr>
		<tr>
          <td width="21%" height="39"><div align="right" class="Estilo3">RUT INGRESADO: </div></td>
          <td width="1%">&nbsp;</td>
          <td width="19%"><div class="Estilo3"><?php echo $sRut;?></div></td>
        </tr>
<?PHP

if ($estado_rut=='valido') {

	$stexto = "select * from ".$database.".clientes_implementos where rut='".$rutcondv."' limit 1";
	$result = mysqli_query($link,$stexto); 
	$datosrut=mysqli_fetch_assoc($result);   
	mysqli_free_result($result); 

	foreach ($campos_cliente as $x_campo => $x_comentario) {
		echo '<tr>';
		echo '<td height="43"><div align="right" class="Estilo3">'.$x_comentario.' : </div></td>';
		echo '<td>&nbsp;</td>';
		echo '<td colspan="2"><div class="Estilo3">'.$datosrut[$x_campo].'</div></td>';
		echo '</tr>';
	}
} elseif ($estado_rut=='no_existe') {
		echo '<tr>';
		echo '<td height="43"><div align="right" class="Estilo3"></div></td>';
		echo '<td>&nbsp;</td>';
		echo '<td colspan="2"><div class="Estilo3">CLIENTE NO EXISTE</div></td>';
		echo '</tr>';
}
?>
        <tr>
          <td height="37"><div align="right" class="Estilo3">MOTIVO : </div></td>
          <td>&nbsp;</td>
          <td colspan="2"><select name="motivo" class="Estilo4" onchange="cargasubmotivo(this.value)">
            <?php
		for ($i=0;$i<count($motivo);$i++)
		{
		  echo '<option value="'.$motivo[$i][0].'">'.$motivo[$i][1].'</option>';
		}
		?>
          </select></td>
          </tr>
        <tr>
          <td height="39"><div align="right" class="Estilo3">SUB-MOTIVO: </div></td>
          <td>&nbsp;</td>
          <td colspan="2"><div align="left" class="Estilo3" id='recargasubmotivo'>&nbsp;</div></td>
          </tr>
      </table></td>
    </tr>	
    <tr>
      <td colspan="5">
	  <input name="cola" type="hidden" id="cola" value="<?php echo $sCola;?>" />
	  <input name="callid" type="hidden" id="callid" value="<?php echo $sCallID; ?>" />
	  <input name="nombreagente" type="hidden" id="nombreagente" value="<?php echo $sEjecutivo; ?>" />
	  <input name="idagente" type="hidden" id="idagente" value="<?php echo $idagente; ?>" /></td>
    </tr>
    <tr>
      <td colspan="5"><table width="80%" border="0" align="center" cellpadding="0" cellspacing="0">
        <tr>
          <td height="45" colspan="5" class="Estilo3">ÚLTIMOS 5 LLAMADOS DEL CLIENTE </td>
          </tr>
        <tr bgcolor="<?php echo $fondo3;?>">
          <td width="23%" height="30"><div align="center" class="Estilo3">Ejecutivo</div></td>
          <td width="12%"><div align="center" class="Estilo3">Fecha</div></td>
          <td width="10%"><div align="center" class="Estilo3">Hora</div></td>
          <td width="20%"><div align="center" class="Estilo3">Motivo</div></td>
          <td width="35%"><div align="center" class="Estilo3">Submotivo</div></td>
        </tr>
		<?php
		$stexto = "select agente,fecha,hora,motivo,submotivo from ".$db_report.".inbound force index (call_rut) where rut='".$sRut."' limit 5";  
   		$result = mysqli_query($link,$stexto); 
 		while ($fila=mysqli_fetch_array($result))
		{   
   		  $sEjecutivo = utf8_encode($fila['agente']);
   		  $sFecha = $fila['fecha'];
   		  $sHora = $fila['hora'];
  		  $sMotivo = utf8_encode($fila['motivo']);   
   		  $sSubMotivo = utf8_encode($fila['submotivo']);   
   		  echo '<tr>';
		  echo '<td height="25"><div align="center" class="Estilo4">'.$sEjecutivo.'</div></td>';
		  echo '<td><div align="center" class="Estilo4">'.$sFecha.'</div></td>';
		  echo '<td><div align="center" class="Estilo4">'.$sHora.'</div></td>';
		  echo '<td><div align="center" class="Estilo4">'.$sMotivo.'</div></td>';
		  echo '<td><div align="center" class="Estilo4">'.$sSubMotivo.'</div></td>';
		  echo '</tr>';		  		  		  		  		  
		}
		mysqli_free_result($result); 
   		mysqli_close($link);  
		?>
      </table></td>
    </tr>
    <tr>
      <td>&nbsp;</td>
      <td>&nbsp;</td>
      <td>&nbsp;</td>
      <td>&nbsp;</td>
      <td>&nbsp;</td>
    </tr>
  </table>
</form>
</body>
</html>