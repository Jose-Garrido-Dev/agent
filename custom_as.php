<?php
include "./user_status.php";
require_once "./config_sisma.php";
$pagina='NUEVO LLAMADO - ENTRADA AGROSUPER ';

function write_log2($var) {
    $prefix = 'crm_';
    $folder = '/var/tmp/';
    $path = $folder.$prefix;
    $nombre_archivo = $_SERVER['SCRIPT_NAME'];
    $nombre_archivo = array_pop(explode('/', $nombre_archivo));

    error_log(date('H:i:s')." ".$_SERVER['REMOTE_ADDR']." - $var\n", 3, "$path".$nombre_archivo."_".date('Ymd').".log");
}

?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>AGENTE OMEGA</title>
<?php


write_log2(print_r($_REQUEST,true));

include("./encabezado2.php");
include("./fuentes.php");

$sEjecutivo = $_SESSION['nombre'];
$idagente = $_SESSION['idagente'];
$sAnexo = $_SESSION['anexo'];
$sFecha2 = date ("d-m-Y");

$callid = $_REQUEST['callid'];
$cola =  $_REQUEST['cola']; 
$pos = strpos($cola,'_'); 

if ($pos)  {
  $scola = substr($cola,$pos+1);
} else {
  $scola = $cola;
}

$ani = $_REQUEST['ani'];
$dnis = $_REQUEST['dnis'];

$texto ="select * FROM ".$db_report.".inbound where callid='".$callid."'";
write_log2($texto);
$result = mysqli_query($link,$texto);
$row = mysqli_fetch_assoc($result);
$xrut=$row['rut'];
mysqli_free_result($result);


$texto ="select * FROM queue_table where name='".$cola."' limit 1";
write_log2($texto);
$result = mysqli_query($link,$texto); 
$row = mysqli_fetch_assoc($result);
$xsite=$row['site'];
mysqli_free_result($result);
write_log2($xsite);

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
  try {

    $texto ="SELECT m.id FROM motivo as m 
           INNER JOIN cola_motivo as cm 
           ON m.id=cm.idmotivo 
           AND cm.cola = '{$cola}'";

    write_log2($texto);
      
    $result = mysqli_query($link,$texto); 

    $row = mysqli_fetch_array($result);
    $sMinid=$row[0];
    mysqli_free_result($result);
  
  } catch (Exception $e) {
   
    $error = $e->getMessage();
    write_log2($error);
  }
  
	?>
    cargasubmotivo(<?php echo $sMinid; ?>);
    
});


</script>

</head>

<body>
<?php 

try {
  
  $stexto ="SELECT m.id,m.nombre FROM motivo as m 
  INNER JOIN cola_motivo as cm 
  ON m.id=cm.idmotivo 
  AND cm.cola = '{$cola}'";

  $result = mysqli_query($link,$stexto); 
  $i=0;
  while ($fila=mysqli_fetch_array($result))
  {   
    $motivo[$i][0]= $fila[0];
    $motivo[$i][1]= $fila[1];
    $i++;
  }
  mysqli_free_result($result);
} catch (Exception $e) {
  
  $error = $e->getMessage();
  write_log2($error);

}
 
?>
<form  action="custom_as_guardarllamado.php" method="post">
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
          <td width="19%"><div class="Estilo3"><?php echo $scola;?></div></td>
          <td width="59%"><div align="left"><span class="Estilo3">
            <input type="submit" name="Submit" value="GUARDAR ATENCION" class="Estilo3"/>
          </span></div></td>
        </tr>
		<tr>
          <td width="21%" height="39"><div align="right" class="Estilo3">TEL&Eacute;FONO : </div></td>
          <td width="1%">&nbsp;</td>
          <td width="19%"><div class="Estilo4">
            <label>
            <input name="ani" type="text" id="ani" size="20" class="Estilo4" value="<?php echo $ani; ?>" />
            </label></div></td>
          <td width="59%">&nbsp;</td>
		</tr>		
       
        <tr>
          <td height="37"><div align="right" class="Estilo3">MOTIVO : </div></td>
          <td>&nbsp;</td>
          <td colspan="2">
           <select name="motivo" class="Estilo4" onchange="cargasubmotivo(this.value)">
           <?php
		   for ($i=0;$i<count($motivo);$i++)
		   {
		       echo '<option value="'.$motivo[$i][0].'">'.utf8_encode($motivo[$i][1]).'</option>';
		   }
		   ?>
          </select></td>
          </tr>
        <tr>
          <td height="39"><div align="right" class="Estilo3">SUB-MOTIVO: </div></td>
          <td>&nbsp;</td>
          <td colspan="2"><div align="left" class="Estilo3" id='recargasubmotivo'>&nbsp;</div></td>
          </tr>
        <tr>
          <td height="43"><div align="right" class="Estilo3">COMENTARIO : </div></td>
          <td>&nbsp;</td>
          <td colspan="2"><div class="Estilo3">
			<textarea id="comentario" name="comentario" rows="5" cols="40"></textarea></div></td>
        </tr>

      </table></td>
    </tr>	
    <tr>
      <td colspan="5">
	  <input name="cola" type="hidden" id="cola" value="<?php echo $cola;?>" />
	  <input name="callid" type="hidden" id="callid" value="<?php echo $callid; ?>" />
	  <input name="nombreagente" type="hidden" id="nombreagente" value="<?php echo $sEjecutivo; ?>" />
	  <input name="idagente" type="hidden" id="idagente" value="<?php echo $idagente; ?>" />
	  <input name="ani" type="hidden" id="ani" value="<?php echo $ani; ?>" /></td>
	  <input name="site" type="hidden" id="site" value="<?php echo $xsite; ?>" /></td>
	  <input name="rut" type="hidden" id="rut" value="<?php echo $xrut; ?>" /></td>
    </tr>
    <tr>
      <td colspan="5">
    </tr>
    <tr>
      <td colspan="5">&nbsp;</td>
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
