<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>AGENTE OMEGA</title>
<?php
include("./user_status.php");
include './functions/testing.php';
$pagina='NUEVO LLAMADO - TURAVION';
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
$sNumero = $_REQUEST['ani'];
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
<script type="text/javascript" src="js/jquery-1.11.0.min.js"></script>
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
function validacodcliente(codcliente)
{
    var test;
        var parametros =
        {
          "codcliente" : codcliente
        };
        $.ajax({
           data: parametros,
           url: 'inbound_turavion_codcliente.php',
           type: 'post',
           async: false,
           success:function(response)
           {
              if (response==0)
                  {
                    test=true;
                  }
                  else
                  {
                    test=false;
                        alert ('Debe ingresar un Código Cliente Válido !!');
                  }
           }
         });

        return test;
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
<form  action="guardarllamado_turavion.php" method="post" onsubmit="return(validacodcliente($('#codcliente').val()))">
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
          <td width="21%" height="39"><div align="right" class="Estilo3">TELEFONO : </div></td>
          <td width="1%">&nbsp;</td>
          <td width="19%"><div class="Estilo3"><?php echo $sNumero;?></div></td>
          <td width="59%">&nbsp;</td>
        </tr>
		<tr>
          <td width="21%" height="39"><div align="right" class="Estilo3">CODIGO CLIENTE : </div></td>
          <td width="1%">&nbsp;</td>
          <td width="19%"><div class="Estilo4">
            <label>
            <input name="codcliente" type="text" id="codcliente" size="30" maxlength="100" class="Estilo4" autocomplete="off"/>
            </label></div></td>
          <td width="59%">&nbsp;</td>
		</tr>		
        <tr>
          <td height="43"><div align="right" class="Estilo3">NUMERO NEGOCIO : </div></td>
          <td>&nbsp;</td>
          <td colspan="2"><div class="Estilo3">
            <input name="numnegocio" type="text" id="numnegocio" size="30" maxlength="100" class="Estilo4" autocomplete="off"/>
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

		<tr>
          <td width="21%" height="39"><div align="right" class="Estilo3">COMENTARIO : </div></td>
          <td width="1%">&nbsp;</td>
          <td width="19%"><div class="Estilo4">
            <label>
			<textarea name="comentario" id="comentario" cols="30" rows="5" class="Estilo4"></textarea>
            </label></div></td>
          <td width="59%">&nbsp;</td>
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