<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" />
<title>AGENTE OMEGA</title>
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
include("./user_status.php");
include("./fuentes.php");
include("./encabezado.php");
?>
</head>
<body>
<form name="mainframe" action="mainframe2.php" method="post">
<table width="639" border="0" align="left" cellpadding="0" cellspacing="0">
  <?php
  session_start();   
  $sEjecutivo = $_SESSION['nombre'];
  $sAnexo = $_SESSION['anexo'];
  ?>
  <tr>
    <td height="57" colspan="4"><span class="Estilo3">Todas las campa&ntilde;as a las que usted pertenece se encuentran terminadas. Para mayor informaci&oacute;n por favor consulte a su Supervisor. </span></td>
  </tr>
  <tr>
    <td width="238" height="19">&nbsp;</td>
    <td width="194">&nbsp;</td>
    <td width="162">&nbsp;</td>
    <td width="45">&nbsp;</td>
  </tr>
  <tr>
    <td colspan="4">	</td>
  </tr>
</table>
</form>
</body>
</html>