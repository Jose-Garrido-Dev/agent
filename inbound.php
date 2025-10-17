<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Agente Sisma CRM</title>
<?php
include("./user_status.php");
include("./menu_head.php");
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
<?php 
   include("./fuentes.php");
   $fila1 = $_SESSION['fila1'];
   $fila2 = $_SESSION['fila2'];   
?>
</head>

<body>
<?php
include("./menu.php");
?>
</p>
<p>&nbsp;</p>
<?php
   session_start();   
   $sEjecutivo = $_SESSION['nombre'];
   $sAnexo = $_SESSION['anexo'];
   $idagente = $_SESSION['idagente'];

   include("./config_sisma.php");
    
   $sNRut  = $_REQUEST['v_rut'];
   //$sNRut  = '15034736-K';
   $sTipo  = 'Inbound';
   
   $stexto = "select * from clientes where rut='".$sNRut."'"; 
   
   $result =  mysqli_query($link, $stexto); 
   $fila= mysqli_fetch_array($result);   
   $sRut = $fila['rut'];
   $sNombre = utf8_encode($fila['nombre']);
   $sComuna = utf8_encode($fila['comuna']);
   $sEdad = $fila['edad'];
   $sSexo = $fila['sexo'];   
   $sIsapre = utf8_encode($fila['isapre']);	
   $sAFP = utf8_encode($fila['afp']);
   $sFNac = $fila['fechanac'];		 
    mysqli_free_result($result); 
    mysqli_close($link);   
   
   
?>
<form  action="guardarinbound.php" method="post">
<table width="639" border="0" align="left" cellpadding="0" cellspacing="0">
  <tr>
    <td height="21" colspan="2"><span class="Estilo2">INFORMACI&Oacute;N DE CLIENTE </span></td>
    <td width="162">&nbsp;</td>
    <td width="45">&nbsp;</td>
  </tr>
  <tr>
    <td width="238">&nbsp;</td>
    <td width="194">&nbsp;</td>
    <td>&nbsp;</td>
    <td>&nbsp;</td>
  </tr>  
  <tr>
    <td colspan="4">
	<table width="100%" height="216" border="0" cellpadding="0" cellspacing="0">
      <tr>
        <td height="19" bgcolor="<?php echo $fila1;?>"><div align="right"></div></td>
        </tr>
      <tr>
        <td height="177" valign="top" bgcolor="#FFFFCC">
		   <table width="100%" height="177" border="0" align="center" cellpadding="0" cellspacing="0">
           <tr bgcolor="<?php echo $fila2; ?>">
            <td width="26%" height="21"><div align="right" class="Estilo3">Nombre : </div></td>
            <td width="1%" class="Estilo33">&nbsp;</td>
            <td width="73%" class="Estilo4"><?PHP echo $sNombre; ?><span class="Estilo38">
              <input type="hidden" name="namecli" value="<?php echo $sNombre;?>" />
            </span></td>
            </tr>
          <tr bgcolor="<?php echo $fila2; ?>">
            <td height="23"><div align="right" class="Estilo3">Rut : </div></td>
            <td class="Estilo33">&nbsp;</td>
            <td class="Estilo4"><?PHP echo $sRut; ?>
              <input type="hidden" name="v_rut" value="<?php echo $sRut;?>" />            </td>
            </tr>
          <tr bgcolor="<?php echo $fila2; ?>">
            <td height="20"><div align="right" class="Estilo3">Comuna : </div></td>
            <td class="Estilo33">&nbsp;</td>
            <td class="Estilo4"><?PHP echo $sComuna; ?></td>
            </tr>
          <tr bgcolor="<?php echo $fila2; ?>">
            <td height="24"><div align="right" class="Estilo3">Edad : </div></td>
            <td class="Estilo33">&nbsp;</td>
            <td class="Estilo4"><?PHP echo $sEdad; ?></td>
            </tr>
          <tr bgcolor="<?php echo $fila2; ?>">
            <td height="21"><div align="right" class="Estilo3">Sexo   : </div></td>
            <td class="Estilo33">&nbsp;</td>
            <td class="Estilo4"><?PHP echo $sSexo; ?></td>
            </tr>
          <tr bgcolor="<?php echo $fila2; ?>">
            <td height="21"><div align="right" class="Estilo3">Isapre : </div></td>
            <td class="Estilo33">&nbsp;</td>
            <td class="Estilo4"><?PHP echo $sIsapre; ?></td>
            </tr>
          <tr bgcolor="<?php echo $fila2; ?>">
            <td height="22"><div align="right" class="Estilo3">AFP : </div></td>
            <td class="Estilo33">&nbsp;</td>
            <td class="Estilo4"><?PHP echo $sAFP; ?></td>
            </tr>
          <tr bgcolor="<?php echo $fila2; ?>">
            <td height="25"><div align="right" class="Estilo3">Fecha Nacimiento : </div></td>
            <td class="Estilo33">&nbsp;</td>
            <td class="Estilo4"><?PHP echo $sFNac; ?></td>
            </tr>
        </table></td>
        </tr>

      <tr>
        <td height="19" bgcolor="<?php echo $fila1;?>"><div align="center"></div></td>
      </tr>
    </table>	</td>
  </tr>
  <tr>
    <td height="19">&nbsp;</td>
    <td>&nbsp;</td>
    <td>&nbsp;</td>
    <td>&nbsp;</td>
  </tr>
  <tr>
    <td colspan="4">	</td>
  </tr>
  <tr>
    <td colspan="2"><span class="Estilo2">INFORMACI&Oacute;N DE CAMPA&Ntilde;A </span></td>
    <td colspan="2"><div align="right">
        <input name="Submit" type="submit" class="Estilo5" value="Actualizar Registro" />
        </div></td>
  </tr>
  <tr>
    <td colspan="2">&nbsp;</td>
    <td colspan="2">&nbsp;</td>
  </tr>  
    <tr>
    <td colspan="2">&nbsp;</td>
    <td colspan="2">&nbsp;</td>
  </tr> 
  <?php 
	  /*include("./config_sisma.php");
      $texto = "select idcampana from inbound";
	  $result =  mysqli_query($link,$texto); 
      $fila  =   mysqli_fetch_array($result);
 	  $idCampana = $fila['idcampana'];
 	   mysqli_free_result($result); 
       mysqli_close($link);
	    */
	  $idCampana=8;	
	  $tabla='tabla_'.$idCampana;
	  	  
	  // obtengo el nombre de la campaña
	  include("./config_sisma.php");
      $texto = "Select name from campaign where id=".$idCampana;
	  $result =  mysqli_query($link,$texto); 
	  $fila =  mysqli_fetch_array($result);
      $nombrecamp=utf8_encode($fila['name']);
	   mysqli_free_result($result); 
       mysqli_close($link);	  
  ?>
  <tr>
    <td colspan="4"></td>
  </tr>
  <tr>
    <td colspan="4">
	      <table width="100%" height="111" border="0" cellpadding="0" cellspacing="0">
          <tr>
             <td height="19" colspan="3" bgcolor="<?php echo $fila1;?>">&nbsp;</td>
          </tr>
		  <tr bgcolor="<?php echo $fila2;?>">
             <td width="29%" height="36"><div align="right" class="Estilo3">Campaña :</div></td>
             <td width="1%" class="Estilo37">&nbsp;</td>
             <td width="70%" class="Estilo4"><?php echo $nombrecamp;?>
               <input type="hidden" name="nombrecamp" value="<?php echo $nombrecamp;?>" />
             </td>
          </tr>
		  <?php
	      // Saca los nombres de las columnas de la tabla y los pone en la primera fila
          include("./config_sisma.php");
          $texto = "describe ".$tabla;
          $result =  mysqli_query($link,$texto); 
	      $items =  mysqli_num_rows($result);
          if ($items>0)
          {
            while($fila= mysqli_fetch_array($result))
            {
 	        $nombres[]=$fila['Field'];
	        }  
	       }
	       mysqli_free_result($result); 
           mysqli_close($link);
	  
 	  
	  $consulta='';
	  
	  $aux=0;
	  for ($i = 0; $i < $items-2; $i++) 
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
      <tr bgcolor="<?php echo $fila2;?>">
        <td width="29%" height="36"><div align="right" class="Estilo3"><?php echo $nombres[$i].' :';?></div></td>
        <td width="1%">&nbsp;</td>
        <td width="70%"><input name="<?php echo $valor;?>" type="text" class="Estilo4" value="" size="60" maxlength="100" />
          <input type="hidden" name="<?php echo $campo;?>" value="<?php echo $nombres[$i];?>" /></td>
      </tr>
	  <?php
	  }
	  ?>
	  <tr bgcolor="<?php echo $fila1;?>">
        <td width="29%" height="36" ><div align="right" class="Estilo17"></div></td>
        <td width="1%">&nbsp;</td>
        <td width="70%">
          <input type="hidden" name="total" value="<?php echo $aux;?>" />
		  <input type="hidden" name="idcamp" value="<?php echo $idCampana;?>" />		</td>
      </tr>
      <tr>
        <td height="20" colspan="3"><div align="center"></div></td>
      </tr>
    </table>  	
</td>
  </tr>
  <tr>
    <td colspan="4"></td>
  </tr>
  <tr>
    <td colspan="4"></td>
  </tr>
  <tr>
    <td colspan="4"></td>
  </tr>
  <tr>
    <td colspan="4"></td>
  </tr>
</table>
</form>
</body>
</html>