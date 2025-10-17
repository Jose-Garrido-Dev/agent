<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>AGENTE OMEGA</title>
<?php
  include("./user_status.php");
  include './functions/testing.php';
  $pagina='NUEVO LLAMADO - CLIENTE NO REGISTRADO';
  include("./encabezado2.php");
  include("./fuentes.php");
  $sEjecutivo = $_SESSION['nombre'];
  $idagente = $_SESSION['idagente'];
  $sAnexo = $_SESSION['anexo'];
  $sFecha2 = date ("d-m-Y");
  $sCallID = $_REQUEST['callid'];
  $sCola =  $_REQUEST['cola']; 
  $pos = strpos($sCola,'_'); 
  if ($pos)  
	$sCola2 = substr($sCola,$pos+1);
  else
	$sCola2 = $sCola;		
  $sNumero = $_REQUEST['numero']; 
  $sRut = $_REQUEST['rut'];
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
	write_log("$texto");
    $result = mysqli_query($link,$texto); 
    $row = mysqli_fetch_array($result);
    $sMinid=$row[0];
    mysqli_free_result($result);
	?>
    cargasubmotivo(<?php echo $sMinid; ?>);
});  
</script>
<script>
function validacion()
{
    var vRut = document.getElementById("text_rut").value;
    if (vRut.length >= 7)
	{
	  var lDV = vRut.substr(-1,1);
	  var lRut = vRut.substr(0,vRut.length-1);
	  var test = getDV(lRut);
	  if(getDV(lRut) == lDV)
	      return true;
      else
	  {
	    alert ('RUT INVALIDO !!!'); 		  	
	    return false;
	  }
	}  	
	else
	{
	   alert ('El RUT debe tener por lo menos 7 digitos !!!');
	   return false;
	}   
}

function getDV(numero) 
{
                nuevo_numero = numero.toString().split("").reverse().join("");
                for(i=0,j=2,suma=0; i < nuevo_numero.length; i++, ((j==7) ? j=2 : j++)) {
                    suma += (parseInt(nuevo_numero.charAt(i)) * j); 
                }
                n_dv = 11 - (suma % 11);
                return ((n_dv == 11) ? 0 : ((n_dv == 10) ? "K" : n_dv));
}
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
<form  action="guardarllamado2.php" method="post" onsubmit="return validacion()">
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
          <td width="59%"><div align="left"><span class="Estilo3">
            <input type="submit" name="Submit" value="GUARDAR ATENCION" class="Estilo3"/>
          </span></div></td>
        </tr>
		<tr>
          <td width="21%" height="39"><div align="right" class="Estilo3">RUT : </div></td>
          <td width="1%">&nbsp;</td>
          <td width="19%"><div class="Estilo4">
            <label>
            <input name="text_rut" type="text" id="text_rut" size="10" class="Estilo4" value="<?php echo $sRut; ?>" autocomplete="off" required />
            </label>
          Sin punto ni guion </div></td>
          <td width="59%">&nbsp;</td>
		</tr>		
        <tr>
          <td height="43"><div align="right" class="Estilo3">NOMBRE : </div></td>
          <td>&nbsp;</td>
          <td colspan="2"><div class="Estilo3">
            <input name="nombre" type="text" id="nombre" size="60" maxlength="100" required/>
          </div></td>
          </tr>
        <tr>
          <td height="37"><div align="right" class="Estilo3">MOTIVO : </div></td>
          <td>&nbsp;</td>
          <td colspan="2">
           <select name="motivo" class="Estilo4" onchange="cargasubmotivo(this.value)">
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
	  <input name="idagente" type="hidden" id="idagente" value="<?php echo $idagente; ?>" />
	  <input name="numero" type="hidden" id="numero" value="<?php echo $sNumero; ?>" /></td>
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