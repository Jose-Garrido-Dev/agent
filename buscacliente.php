<?php
include("./user_status.php");
include './functions/testing.php';
?>

<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>AGENTE SISMA CRM</title>
<?php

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
<?PHP
include("./menu.php");
?>
</p>
<p>&nbsp;</p>
<form action="validatipo.php" method="post">
<table width="639" border="0" align="left" cellpadding="0" cellspacing="0">
  <?php
  session_start();   
  $sEjecutivo = $_SESSION['nombre'];
  $sAnexo = $_SESSION['anexo'];
  ?>
  <tr>
    <td height="21" colspan="2"><span class="Estilo2">NUEVO LLAMADO INBOUND</span></td>
    <td width="163">&nbsp;</td>
    <td width="44">&nbsp;</td>
  </tr>
  <tr>
    <td width="238">&nbsp;</td>
    <td width="194">&nbsp;</td>
    <td>&nbsp;</td>
    <td>&nbsp;</td>
  </tr>
  <tr>
    <td colspan="4" valign="top">
	
	<?PHP
           $sIDMensaje  = $_REQUEST['mensaje'];
           $sMensaje = '';
		   if ($sIDMensaje > 0 )
		   { 
		   
		      switch ($sIDMensaje) 
			  {
                 case 1: $sMensaje="ERROR: Debe ingresar un RUT y su DV.";
                         break;
                 case 2: $sMensaje="ERROR: El RUT ingresado es invalido.";        
				         break;
				 default:
				        $sMensaje="";  
						break;		 
               }
			}   
		 ?>
	  <span class="Estilo17">
	  <?PHP    
		     echo $sMensaje;
		 ?></span>
	  <table width="100%" height="24" border="0" cellpadding="0" cellspacing="0">
  	 </table>  		 
	  <table width="100%" height="106" border="0" cellpadding="0" cellspacing="0">
      <tr bgcolor="<?php echo $fila1;?>">
        <td height="23" colspan="3"><div align="left">
		</div></td>
      </tr>
      <tr bgcolor="<?php echo $fila2;?>">
        <td width="30%" height="44" valign="middle"><div align="center" class="Estilo3">
            <div align="right">Rut Cliente  : </div>
        </div></td>
        <td width="1%" valign="middle"><div align="center" class="Estilo17">
            <div align="left"></div>
        </div></td>
        <td width="69%" valign="middle"><input name="v_rut" type="text" class="Estilo4" id="v_rut" size="13" maxlength="10" />
          <span class="Estilo3">(sin puntos, 13631827-9) </span></td>
      </tr>
      <tr bgcolor="<?php echo $fila1;?>">
        <td height="39" colspan="3"><div align="center">
            <input name="Submit" type="submit" class="Estilo5" value="Buscar Trabajador" />
        </div></td>
      </tr>
    </table>  	</td>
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
</table>
</form>
</body>
</html>