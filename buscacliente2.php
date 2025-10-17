<?php
include './user_status.php';
include './functions/testing.php';
?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" />
<title>AGENTE SISMA CRM</title>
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
.Estilo17 {font-family: Arial; font-size: 12px; color: #333333; font-weight: bold; }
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
.Estilo32 {
	color: #666666;
	font-size: 12px;
	font-family: Arial;
}
-->
</style></head>

<body>
<form action="validatipo.php" method="post">
<table width="800" border="0" align="left" cellpadding="0" cellspacing="0">
  <tr>
    <td width="161" height="113">&nbsp;</td>
    <td width="238">&nbsp;</td>
    <td width="194">&nbsp;</td>
    <td width="163">&nbsp;</td>
    <td width="44">&nbsp;</td>
  </tr>
  <?php
  session_start();   
  $sEjecutivo = $_SESSION['nombre'];
  $sAnexo = $_SESSION['anexo'];
  ?>
  <tr>
    <td height="22">&nbsp;</td>
    <td colspan="3">
      <div align="right" class="Estilo30">Agente: <?php echo ' '.$sEjecutivo.' ( '.'<img src="imagenes/fonito.png" width="15" height="15" border="0" />'.' '.$sAnexo.')';?></div>    </td>
    <td><div align="center"><a href="cerrar_session.php"><img src="imagenes/eliminar.png" alt="Logout" width="20" height="20" border="0" /></a></div></td>
  </tr>
  <tr>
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
    <td width="161" height="21">&nbsp;</td>
    <td colspan="2"><span class="Estilo30">NUEVO LLAMADO INBOUND</span></td>
    <td width="163">&nbsp;</td>
    <td width="44">&nbsp;</td>
  </tr>
  <tr>
    <td>&nbsp;</td>
    <td width="238">&nbsp;</td>
    <td width="194">&nbsp;</td>
    <td>&nbsp;</td>
    <td>&nbsp;</td>
  </tr>
  <tr>
    <td>&nbsp;</td>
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
      <tr>
        <td height="23" colspan="3" bgcolor="#FF9900"><div align="left">
		</div></td>
      </tr>
      <tr>
        <td width="30%" height="44" valign="middle" bgcolor="#FFFFCC"><div align="center" class="Estilo17">
            <div align="right">Rut Cliente  : </div>
        </div></td>
        <td width="1%" valign="middle" bgcolor="#FFFFCC"><div align="center" class="Estilo17">
            <div align="left"></div>
        </div></td>
        <td width="69%" valign="middle" bgcolor="#FFFFCC"><input name="v_rut" type="text" class="Estilo32" id="v_rut" size="13" maxlength="10" />
          <span class="Estilo32">          (sin puntos, 13631827-9) </span></td>
      </tr>
      <tr>
        <td height="39" colspan="3" bgcolor="#FF9900"><div align="center">
            <input name="Submit" type="submit" class="Estilo17" value="Buscar Trabajador" />
        </div></td>
      </tr>
    </table>  	</td>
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
</table>
</form>
</body>
</html>
