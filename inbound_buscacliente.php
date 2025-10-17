<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>AGENTE OMEGA</title>
<?php
  include("./user_status.php");
  include './functions/testing.php';
  $pagina='NUEVO LLAMADO - CLIENTE NO IDENTIFICADO';
  include("./encabezado2.php");
  include("./fuentes.php");
  $sEjecutivo = $_SESSION['nombre'];
  $idagente = $_SESSION['idagente'];
  $sAnexo = $_SESSION['anexo'];
  $sFecha2 = date ("d-m-Y");
  
  $sCallID = $_REQUEST['callid'];
  $sCola =  $_REQUEST['cola'];
  $sNumero = $_REQUEST['numero'];  
  
  include("./config_sisma.php");
  $texto = "SELECT rut from ".$db_report.".inbound where callid='".$sCallID."'";
  $result = mysqli_query($link,$texto);

  write_log($texto);

  if (mysqli_num_rows($result) > 0)
  {
     $fila = mysqli_fetch_array($result);
     $rut_cliente=$fila[0];
     mysqli_free_result($result);
  }
  else
  {
     $rut_cliente='';
  }	  
  mysqli_close($link);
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
<script>
function irpagina(valor,callid,cola,numero)
{
 var vRut = document.getElementById("text_rut").value;
 
 if (valor=='no_cliente')
 {
   window.open('./inbound_nocliente.php?callid='+callid+'&cola='+cola+'&numero='+numero+'&rut='+vRut,'_self');
 }
 else
 {
   window.open('./guardarcliente.php?rut='+vRut+'&callid='+callid+'&cola='+cola+'&numero='+numero,'_self');
 }
}
</script>

<script>
function buscaclient(vCallID,vCola,vNumero)
{
 if (validacion()== true)
 {    
	var vRut = document.getElementById("text_rut").value;
	
	var parametros = 
	{
	  "rut": vRut,
	  "callid": vCallID,
	  "cola"  : vCola,
	  "numero": vNumero
	};		 
	$.ajax({
	   data: parametros,
	   url: 'ajax_buscacliente.php',
	   type: 'POST',
	   async: false,
	   success: function(data) {
		$('#recargacliente').html(data);
	   }
	 });
 }	 
}
</script>
</head>

<body>
  <table width="100%" border="0" cellspacing="0" cellpadding="0">
    <tr>
      <td width="10%">&nbsp;</td>
      <td width="17%">&nbsp;</td>
      <td width="1%">&nbsp;</td>
      <td width="61%">&nbsp;</td>
      <td width="11%">&nbsp;</td>
    </tr>
    <tr>
      <td width="10%">&nbsp;</td>
      <td width="17%">&nbsp;</td>
      <td width="1%">&nbsp;</td>
      <td width="61%">&nbsp;</td>
      <td width="11%">&nbsp;</td>
    </tr>
    <tr>
      <td width="10%">&nbsp;</td>
      <td width="17%">&nbsp;</td>
      <td width="1%">&nbsp;</td>
      <td width="61%">&nbsp;</td>
      <td width="11%">&nbsp;</td>
    </tr>		
    <tr>
      <td colspan="5"><table width="80%" border="0" align="center" cellpadding="0" cellspacing="0">
        <tr>
          <td width="28%"><div align="right" class="Estilo3">Buscar RUT Cliente (Sin punto ni guion): </div></td>
          <td width="18%"><div align="center">
            <input name="text_rut" type="text" class="Estilo4" id="text_rut" value="<?php echo $rut_cliente;?>"/>
          </div></td>
          <td width="9%"><input type="submit" name="Submit2" value="BUSCAR" class="Estilo3" onclick="buscaclient('<?php echo $sCallID?>','<?php echo $sCola?>','<?php echo $sNumero?>')"/></td>
          <td width="45%">&nbsp;</td>
        </tr>
      </table></td>
    </tr>
    <tr>
      <td colspan="5">	  </td>
    </tr>
    <tr>
      <td colspan="5">&nbsp;</td>
    </tr>
    <tr>
      <td colspan="5">&nbsp;</td>
    </tr>
    <tr>
      <td colspan="5">&nbsp;</td>
    </tr>		
    <tr>
      <td colspan="5">&nbsp;</td>
    </tr>	
    <tr>
      <td colspan="5" align="center">
	  <div align="left" class="Estilo3" id='recargacliente'>&nbsp;</div>
	  </td>
    </tr>
  </table>
</body>
</html>