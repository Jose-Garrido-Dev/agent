<?php
include './user_status.php';
include './functions/testing.php';
?>

<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" />
<title>Agente Omega Sisma</title>
<style type="text/css">
<!--
body {
	background-image: url(imagenes/fondo_inbound.png);
	background-repeat: no-repeat;
	margin-left: 0px;
	margin-top: 0px;
	margin-right: 0px;
	margin-bottom: 0px;
}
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
.Estilo33 {
	font-family: Arial;
	font-size: 12px;
	color: #666666;
}
.Estilo17 {font-family: Arial; font-size: 12px; color: #333333; font-weight: bold; }
.Estilo36 {
	color: #666666;
	font-weight: bold;
}
-->
</style></head>

<body onload="informaciona.numero.focus()" scroll="YES">
<?php
   session_start();   
   $sEjecutivo = $_SESSION['nombre'];
   $sAnexo = $_SESSION['anexo'];
   $idagente = $_SESSION['idagente'];

   include("./config_sisma.php");
    
   $sTipo  = 'Inbound';

   $rut = $_REQUEST['v_rut']; 
  
?>
<form  action="guardarnuevocliente.php" method="post">
<table width="800" border="0" align="left" cellpadding="0" cellspacing="0">
  <tr>
    <td width="161" height="101">&nbsp;</td>
    <td width="238">&nbsp;</td>
    <td width="145">&nbsp;</td>
    <td width="211">&nbsp;</td>
    <td width="45">&nbsp;</td>
  </tr>
  <tr>
    <td height="22">&nbsp;</td>
    <td colspan="3">
      <div align="right" class="Estilo30">Agente: <?php echo ' '.$sEjecutivo.' ( '.'<img src="imagenes/fonito.png" width="15" height="15" border="0" />'.' '.$sAnexo.')';?></div>    </td> 
    <td><div align="center"><a href="cerrar_session.php"><img src="imagenes/eliminar.png" width="20" height="20" border="0" /></a></div></td>
  </tr> 
  <tr>
    <td height="22">&nbsp;</td>
    <td colspan="2">&nbsp;</td>
    <td>&nbsp;</td>
    <td>&nbsp;</td>
  </tr>
  <tr>
    <td width="161" height="21">&nbsp;</td>
    <td colspan="2"><span class="Estilo30">CREAR CLIENTE </span></td>
    <td colspan="2">
      <div align="right">
        <input name="Submit" type="submit" class="Estilo17" value="Actualizar Formulario" />
        </div></td>
    </tr>
  <tr>
    <td>&nbsp;</td>
    <td width="238">&nbsp;</td>
    <td width="145">&nbsp;</td>
    <td>&nbsp;</td>
    <td>&nbsp;</td>
  </tr>
  <tr>
    <td>&nbsp;</td>
    <td colspan="4">
	<table width="100%" height="216" border="0" cellpadding="0" cellspacing="0">
      <tr>
        <td width="12" height="19" bgcolor="#FF9900"><div align="right"></div></td>
        <td width="31" bgcolor="#FF9900">&nbsp;</td>
        <td width="31" bgcolor="#FF9900">&nbsp;</td>
        <td width="31" bgcolor="#FF9900">&nbsp;</td>
        <td width="31" bgcolor="#FF9900">&nbsp;</td>
        <td width="25" bgcolor="#FF9900">&nbsp;</td>
        <td width="19" bgcolor="#FF9900">&nbsp;</td>
        <td width="25" bgcolor="#FF9900">&nbsp;</td>
        <td width="19" bgcolor="#FF9900">&nbsp;</td>
        <td width="25" bgcolor="#FF9900">&nbsp;</td>
        <td width="25" bgcolor="#FF9900">&nbsp;</td>
        <td width="213" bgcolor="#FF9900">&nbsp;</td>
        <td width="35" bgcolor="#FF9900">&nbsp;</td>
        <td width="4" bgcolor="#FF9900">&nbsp;</td>
        <td width="35" nowrap="nowrap" bgcolor="#FF9900">&nbsp;</td>
        <td width="4" bgcolor="#FF9900">&nbsp;</td>
        <td width="35" nowrap="nowrap" bgcolor="#FF9900">&nbsp;</td>
        <td width="4" bgcolor="#FF9900">&nbsp;</td>
        <td width="35" nowrap="nowrap" bgcolor="#FF9900">&nbsp;</td>
      </tr>
      <tr>
        <td height="177" colspan="19" valign="top" bgcolor="#FFFFCC"><table width="100%" height="233" border="0" align="center" cellpadding="0" cellspacing="0">
          <tr>
            <td width="36%" height="27" bgcolor="#FFFFCC" class="Estilo17"><div align="right" class="Estilo36">Nombre : </div></td>
            <td width="2%" bgcolor="#FFFFCC" class="Estilo17">&nbsp;</td>
            <td width="62%" bgcolor="#FFFFCC" class="Estilo33"><input name="lnombre" type="text" id="lnombre" value="" size="50" maxlength="100" /></td>
            </tr>
          <tr>
            <td height="28" bgcolor="#FFF8F0" class="Estilo17"><div align="right" class="Estilo36">Rut : </div></td>
            <td height="28" bgcolor="#FFF8F0" class="Estilo17">&nbsp;</td>
            <td bgcolor="#FFF8F0" class="Estilo33"><input name="lrut" type="text" id="lrut" value="<?PHP echo $rut;?>" size="12" maxlength="10" /> 
              (13636843-2) </td>
            </tr>
          <tr>
            <td height="28" bgcolor="#FFFFCC" class="Estilo17"><div align="right" class="Estilo36">Comuna : </div></td>
            <td height="28" bgcolor="#FFFFCC" class="Estilo17">&nbsp;</td>
            <td bgcolor="#FFFFCC" class="Estilo33"><input name="lcomuna" type="text" id="lcomuna" value="" size="50" maxlength="50" /></td>
            </tr>
          <tr>
            <td height="28" bgcolor="#FFFFCC" class="Estilo17"><div align="right" class="Estilo36">Edad : </div></td>
            <td height="28" bgcolor="#FFFFCC" class="Estilo17">&nbsp;</td>
            <td bgcolor="#FFFFCC" class="Estilo33"><input name="ledad" type="text" id="ledad" value="" size="10" maxlength="10" /></td>
            </tr>
          <tr>
            <td height="27" bgcolor="#FFF8F0" class="Estilo17"><div align="right" class="Estilo36">Sexo   : </div></td>
            <td height="27" bgcolor="#FFF8F0" class="Estilo17">&nbsp;</td>
            <td bgcolor="#FFF8F0" class="Estilo33"><input name="lsexo" type="text" id="lsexo" value="" size="10" maxlength="10" /></td>
            </tr>
          <tr>
            <td height="30" bgcolor="#FFFFCC" class="Estilo17"><div align="right" class="Estilo36">Isapre : </div></td>
            <td height="30" bgcolor="#FFFFCC" class="Estilo17">&nbsp;</td>
            <td bgcolor="#FFFFCC" class="Estilo33"><input name="lisapre" type="text" id="lisapre" value="" size="50" maxlength="50" /></td>
            </tr>
          <tr>
            <td height="32" bgcolor="#FFF8F0" class="Estilo17"><div align="right" class="Estilo36">AFP : </div></td>
            <td height="32" bgcolor="#FFF8F0" class="Estilo17">&nbsp;</td>
            <td bgcolor="#FFF8F0" class="Estilo33"><input name="lafp" type="text" id="lafp" value="" size="50" maxlength="50" /></td>
            </tr>
          <tr>
            <td height="25" bgcolor="#FFFFCC" class="Estilo17"><div align="right" class="Estilo36">Fecha Nacimiento : </div></td>
            <td height="25" bgcolor="#FFFFCC" class="Estilo17">&nbsp;</td>
            <td bgcolor="#FFFFCC" class="Estilo33"><input name="lfnac" type="text" id="lfnac" value="" size="20" maxlength="20" /> 
              (dd/mm/yyyy) </td>
            </tr>
        </table></td>
        </tr>

      <tr>
        <td height="19" colspan="19" bgcolor="#FF9900"><div align="center"></div></td>
      </tr>
    </table>	</td>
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
    <td colspan="4">	</td>
  </tr>
  <tr>
    <td>&nbsp;</td>
    <td colspan="2"><span class="Estilo30">INFORMACI&Oacute;N DE CAMPA&Ntilde;A </span></td>
    <td colspan="2"><div align="right"></div></td>
  </tr>
  <?php 
	  include("./config_out.php");
      $texto = "select idcampana from inbound";
	  $result = mysqli_query($link, $texto); 
      $fila  = mysqli_fetch_array($result);
 	  $idCampana = $fila['idcampana'];
 	  mysqli_free_result($result); 
      mysqli_close($link);
	    
	  $tabla='tabla_'.$idCampana;
	  	  
	  // obtengo el nombre de la campa�a
	  include("./config_out.php");
      $texto = "Select name from campaign where id=".$idCampana;
	  $result = mysqli_query($link, $texto); 
	  $fila = mysqli_fetch_array($result);
      $nombrecamp=$fila[0];
	  mysqli_free_result($result); 
      mysqli_close($link);	  
  ?>
  <tr>
    <td>&nbsp;</td>
    <td colspan="4"></td>
  </tr>
  <tr>
    <td>&nbsp;</td>
    <td colspan="4">
  	   <div style="overflow:auto;height:400px;width:638px">
	      <table width="100%" height="111" border="0" cellpadding="0" cellspacing="0">
          <tr>
             <td height="19" colspan="3" bgcolor="#FF9900">&nbsp;</td>
          </tr>
		  <tr>
             <td width="29%" height="36" bgcolor="#FFF1D5" class="Estilo17"><div align="right" class="Estilo17 Estilo38">Campa�a :</div></td>
             <td width="1%" bgcolor="#FFF1D5" class="Estilo37">&nbsp;</td>
             <td width="70%" bgcolor="#FFF1D5" class="Estilo17"><span class="Estilo38"><?php echo $nombrecamp;?></span></td>
          </tr>
		  <?php
	      // Saca los nombres de las columnas de la tabla y los pone en la primera fila
          include("./config_out.php");
          $texto = "describe ".$tabla;
          $result = mysqli_query($link, $texto); 
	      $items = mysqli_num_rows($result);
          if ($items>0)
          {
            while($fila=mysqli_fetch_array($result))
            {
 	        $nombres[]=$fila['Field'];
	        }  
	       }
	      mysqli_free_result($result); 
          mysqli_close($link);
	  
 	  
	  $consulta='';
	  
	  $aux=0;
	  for ($i = 0; $i < $items; $i++) 
	  {
	     $aux++;
		 $campo='campo_'.$aux;
		 $valor='valor_'.$aux;
		 
		 if ($i==0)
		   $i=$i+1;
		 else  
		   if ($i==3)
		    $i=$i+4;  
		 
		 if ($consulta=='')
		   $consulta=$nombres[$i];
		 else
		   $consulta=$consulta.','.$nombres[$i];
	  ?>	   		  
      <tr>
        <td width="29%" height="36" bgcolor="#FFFFCC"><div align="right" class="Estilo17"><?php echo $nombres[$i].' :';?></div></td>
        <td width="1%" bgcolor="#FFFFCC">&nbsp;</td>
        <td width="70%" bgcolor="#FFFFCC"><input name="<?php echo $valor;?>" type="text" class="Estilo33" value="" size="60" maxlength="100" />
          <input type="hidden" name="<?php echo $campo;?>" value="<?php echo $nombres[$i];?>" /></td>
      </tr>
	  <?php
	  }
	  ?>
	  <tr>
        <td width="29%" height="36" bgcolor="#FFFFCC"><div align="right" class="Estilo17"></div></td>
        <td width="1%" bgcolor="#FFFFCC">&nbsp;</td>
        <td width="70%" bgcolor="#FFFFCC">
          <input type="hidden" name="total" value="<?php echo $aux;?>" />
		  <input type="hidden" name="idcamp" value="<?php echo $idCampana;?>" />		</td>
      </tr>
      <tr>
        <td height="20" colspan="3" bgcolor="#FF9900"><div align="center"></div></td>
      </tr>
    </table>  	
	</div>	</td>
  </tr>
  <tr>
    <td>&nbsp;</td>
    <td colspan="4"></td>
  </tr>
  <tr>
    <td>&nbsp;</td>
    <td colspan="4"></td>
  </tr>
  <tr>
    <td>&nbsp;</td>
    <td colspan="4"></td>
  </tr>
  <tr>
    <td>&nbsp;</td>
    <td colspan="4"></td>
  </tr>
</table>
</form>
</body>
</html>