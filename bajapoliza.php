<?php
include("./user_status.php");
include './functions/testing.php';
?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>AGENTE OMEGA</title>
<?php

  $pagina='NUEVO LLAMADO - CLIENTE IDENTIFICADO';
  include("./encabezado.php");
  include("./fuentes.php");
  $sEjecutivo = $_SESSION['nombre'];
  $idagente = $_SESSION['idagente'];
  $sAnexo = $_SESSION['anexo'];
  $sFecha2 = date ("d-m-Y");
  
  include("./config_sisma.php");
  $sCallID = $_REQUEST['callid'];
  $stexto = "select rut_cliente,nombre_cliente,cola from llamados force index (ind_callid) where callid='".$sCallID."'";  
  $result = mysqli_query($link, $stexto); 
  $fila=mysqli_fetch_array($result);   
  $sNombreCliente = utf8_encode($fila['nombre_cliente']);
  $sRut = $fila['rut_cliente'];
  mysqli_free_result($result);   
?>
<style type="text/css">
<!--
body {
	margin-left: 0px;
	margin-top: 0px;
	margin-right: 0px;
	margin-bottom: 0px;
	text-align: left;
}
-->
</style>
<script>
$( document ).ready(function() {
    <?php
	$texto ="select motivo.id from motivo,cola_motivo where motivo.id=cola_motivo.idmotivo and cola_motivo.cola='".$sCola."'";
    $result = mysqli_query($link, $texto); 
    $row = mysqli_fetch_array($result);
    $sMinid=$row[0];
    mysqli_free_result($result);
	?>
    cargasubmotivo(<?php echo $sMinid; ?>);
});  
</script>

<script type="text/javascript">
function mostrar_razon(value)
{
   switch(value) 
   {
    case "Otro":
        document.getElementById("otro").style.display='block';
		document.getElementById("et_otro").style.display='block';
		document.getElementById("telefono").style.display='none'; 
		document.getElementById("et_tel").style.display='none';
        break;
    case "Venta Materia":
        document.getElementById("otro").style.display='none';
		document.getElementById("et_otro").style.display='none';
		document.getElementById("telefono").style.display='block';   
		document.getElementById("et_tel").style.display='block';
        break;
    default:
        document.getElementById("otro").style.display='none';
		document.getElementById("et_otro").style.display='none';   
		document.getElementById("telefono").style.display='none';   
		document.getElementById("et_tel").style.display='none';   
    }
}
	
function validaform()
{
	var js_razon = document.getElementById("razon").value;
	
	switch(js_razon) 
    {
    case "Otro":
        var js_otro = document.getElementById("otro").value;
		if (js_otro)
			return true;
		else 
		{
			alert ('Debe ingresar la razón para la baja de póliza seleccionada.');
			return false;	
        }
		break;
    case "Venta Materia":
        var js_telefono = document.getElementById("telefono").value;
		if (js_telefono)
   		    return true;
		else 
		{	
			alert ('Debe ingresar un teléfono de contacto.');
			return false;		
		}	
        break;
	defaut:
		return true;		
    }
}
</script>
</head>

<body>
<?php 
  include("./config_sisma.php");
  $sCallID = $_REQUEST['callid'];
  $stexto = "select rut_cliente,nombre_cliente,cola from llamados force index (ind_callid) where callid='".$sCallID."'";  
  $result = mysqli_query($link, $stexto); 
  $fila=mysqli_fetch_array($result);   
  $sNombreCliente = utf8_encode($fila['nombre_cliente']);
  $sRut = $fila['rut_cliente'];
  mysqli_free_result($result);   
?>
<form  action="guardarbaja.php" method="post" name="guardarbaja" onSubmit="return validaform();">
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
	  <table width="80%" height="377" border="0" align="center" cellpadding="0" cellspacing="0" bgcolor="<?php echo $fondo3;?>">
       <tr>
          <td width="23%" height="39"><div align="right" class="Estilo4">NOMBRE : </div></td>
          <td width="1%">&nbsp;</td>
          <td width="45%"><span class="Estilo3"><?php echo $sNombreCliente; ?></span></td>
          <td width="31%" rowspan="3" align="left"><span class="Estilo4">
            <input type="submit" name="Submit" value="GUARDAR DETALLE" class="Estilo3"/>
          </span></td>
          </tr>
        <tr>
          <td width="23%" height="39"><div align="right" class="Estilo4">RAZON DE BAJA DE POLIZA : </div></td>
          <td width="1%">&nbsp;</td>
          <td><div align="left">
            <select name="razon" id="razon" class="Estilo4" onchange="mostrar_razon(this.value)">
              <option value="Venta Materia">Venta Materia</option>
              <option value="Motivos Personales/Económicos">Motivos Personales/Económicos</option>
              <option value="Disconformidad Servicio">Disconformidad Servicio</option>
              <option value="Cambio Compañía">Cambio Compañía</option>
              <option value="Otro">Otro</option>
              </select>
            </div>
          </td>
          </tr>
        <tr>
          <td height="37"><div align="right" class="Estilo4" id="et_otro" style="display:none">OTRO : </div></td>
          <td>&nbsp;</td>
          <td><div align="left">
                <input name="otro" class="Estilo4" type="text" id="otro" size="30" maxlength="50" style="display:none"/></div></td>
          </tr>
        <tr>
          <td height="60" colspan="4" valign="bottom"><table width="100%" border="0" cellspacing="0" cellpadding="0">
            <tbody>
                <tr>
                  <td width="3%">&nbsp;</td>
                  <td width="96%"><div align="justify"><span class="Estilo4">A CONTINUACION LO INVITAMOS A EVALUAR CON UNA ESCALA DEL 1 AL 10, DONDE 1 ES MUY MALA Y 10 MUY BUENA, LA CALIDAD DEL SERVICIO RECIBIDO EN HDI SEGUROS</span></div></td>
                  <td width="3%">&nbsp;</td>
                </tr>
              </tbody>
          </table></td>
          </tr>
        <tr>
          <td height="37"><div align="right" class="Estilo4">Calidad de Servicio : </div></td>
          <td>&nbsp;</td>
          <td colspan="2">
            <select name="calidad" id="select" class="Estilo4">
            <option value="1" selected="selected">1</option>
            <option value="2">2</option>
            <option value="3">3</option>
            <option value="4">4</option>
            <option value="5">5</option>
            <option value="6">6</option>
            <option value="7">7</option>
            <option value="8">8</option>
            <option value="9">9</option>
            <option value="10">10</option>
            </select></td>
          </tr>
        <tr>
          <td height="39"><div align="right" class="Estilo4">¿Por qué califica con esa nota?: </div></td>
          <td>&nbsp;</td>
          <td colspan="2"><textarea name="motivo" class="Estilo4" cols="60" rows="5" maxlength="200" required="required" id="motivo"></textarea></td>
        </tr>
        <tr>
          <td height="45" colspan="4" valign="bottom"><table width="100%" border="0" cellspacing="0" cellpadding="0">
            <tbody>
                <tr>
                  <td width="3%">&nbsp;</td>
                  <td width="96%"><div align="justify"><span class="Estilo4">DEL 1 al 10, ¿CON QUE PROBABILIDAD USTED RECOMENDARIA HDI SEGUROS A UN AMIGO O COLEGA?</span></div></td>
                  <td width="3%">&nbsp;</td>
                </tr>
              </tbody>
          </table></td>
        </tr>
        <tr>
          <td height="37"><div align="right" class="Estilo4">Probabilidad : </div></td>
          <td>&nbsp;</td>
          <td colspan="2"><select name="probabilidad" id="select" class="Estilo4">
            <option value="1" selected="selected">1</option>
            <option value="2">2</option>
            <option value="3">3</option>
            <option value="4">4</option>
            <option value="5">5</option>
            <option value="6">6</option>
            <option value="7">7</option>
            <option value="8">8</option>
            <option value="9">9</option>
            <option value="10">10</option>
            </select></td>
          </tr>
          <tr>
          <td height="37"><div align="right" class="Estilo4" id="et_tel" style="display:block">Teléfono de Contacto : </div></td>
          <td>&nbsp;</td>
          <td colspan="2"><input name="telefono" type="text" class="Estilo4" id="telefono" style="display:block"/></td>
          </tr>  
      </table></td>
    </tr>	
    <tr>
      <td colspan="5">
	  <input name="callid" type="hidden" id="callid" value="<?php echo $sCallID; ?>" />
	  <input name="nombreagente" type="hidden" id="nombreagente" value="<?php echo $sEjecutivo; ?>" />
	  <input name="idagente" type="hidden" id="idagente" value="<?php echo $idagente; ?>" /></td>
    </tr>
    <tr>
      <td colspan="5">&nbsp;</td>
    </tr>
  </table>
</form>
</body>
</html>