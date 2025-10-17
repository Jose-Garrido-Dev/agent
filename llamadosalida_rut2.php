<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<?PHP header("Content-type: text/html; charset=ISO-8859-1"); ?>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" />
<title>AGENTE OMEGA</title>
<?php
include("./user_status.php");
include './functions/testing.php';
echo $_GET["variable1"];
$pagina='LLAMADO DE SALIDA CON RUT ';

include("./fuentes.php");
$sEjecutivo = $_SESSION['nombre'];
$idagente = $_SESSION['idagente'];
$sAnexo = $_SESSION['anexo'];
$telefono =$_GET["telefono"];

$sFecha2 = date ("d-m-Y");

$table="outbound";

$id_random=date("Ymdhis").rand(1,1000000).rand(1,1000000);

write_log("ID RANDOM :".$id_random);
?>
<style type="text/css">
<!--
textarea { 
resize: none; 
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
.Estilo31 {
	font-family: Arial;
	font-size: 12px;
	font-weight: bold;
	color: #666666;
}
.Estilo33 {	font-family: Arial;
	font-size: 12px;
	color: #666666;
}
-->
</style>
<script type="text/javascript" src="js/jquery.js "></script>
<script>
$(document).ready(function()
	{
	$("#rut").blur(function(){
		$("#nombre_cliente").removeAttr("disabled")
	});

	$("#nombre_cliente").blur(function(){
		$("#telefono").removeAttr("disabled")
	});
	$("#telefono").blur(function(){
		document.getElementById("discado_").style.display = "block";
	});
	

});
	
function marcar(exten,rut,nombre_cliente){
	var parametros = {
		"exten" : exten,
		"rut" : rut,
		"nombre_cliente" : nombre_cliente,
		"id_random" : "<?php echo $id_random;?>"
	};
	$.ajax({
		data: parametros,
		url: 'ajax_llamadosalida_rut.php',
		type: 'post'
	});
}
</script>

<link rel="stylesheet" href="jquery/themes/base/jquery.ui.all.css">
<script src="jquery/jquery-1.9.1.js"></script>
<script src="jquery/ui/jquery.ui.core.js"></script>
<script src="jquery/ui/jquery.ui.widget.js"></script>
<script src="jquery/ui/jquery.ui.datepicker.js"></script>
<script src="jquery/ui/i18n/jquery.ui.datepicker-es.js"></script>
<link rel="stylesheet" href="jquery/demos.css">
<script>
jQuery(function($){
	$.datepicker.regional['es'] = {
		closeText: 'Cerrar',
		prevText: '&#x3C;Ant',
		nextText: 'Sig&#x3E;',
		currentText: 'Hoy',
		monthNames: ['Enero','Febrero','Marzo','Abril','Mayo','Junio',
		'Julio','Agosto','Septiembre','Octubre','Noviembre','Diciembre'],
		monthNamesShort: ['Ene','Feb','Mar','Abr','May','Jun',
		'Jul','Ago','Sep','Oct','Nov','Dic'],
		dayNames: ['Domingo','Lunes','Martes','Miércoles','Jueves','Viernes','S&aacute;bado'],
		dayNamesShort: ['Dom','Lun','Mar','Mi&eacute;','Juv','Vie','S&aacute;b'],
		dayNamesMin: ['Do','Lu','Ma','Mi','Ju','Vi','S&aacute;'],
		weekHeader: 'Sm',
		dateFormat: 'dd/mm/yy',
		firstDay: 1,
		isRTL: false,
		showMonthAfterYear: false,
		yearSuffix: ''};
	$.datepicker.setDefaults($.datepicker.regional['es']);

	$("input").blur(function(){
  alert("This input field has lost its focus.");
});
});



</script>
</head>
<?PHP
include("./config_sisma.php");
$nombreagente= strtoupper($_SESSION['nombre']);
$idagente=$_SESSION['idagente'];

mysqli_free_result($result);   
?>
<body>
	<form action="guardarsalida_rut.php" method="post">
	  <table width="490" border="0" align="left" cellpadding="0" cellspacing="0">
	 
	
	  <tr>
		
		<td colspan="4"><table width="100%" height="208" border="0" cellpadding="0" cellspacing="0">
		  <tr>
			<td height="23" colspan="3" bgcolor="<?php echo $fondo2;?>">&nbsp;</td>
		  </tr>
		  <tr>
			<td width="36%" height="33" valign="middle" bgcolor="<?php echo $fondo4;?>"><div align="right" class="Estilo31">Rut : </div></td>
			<td width="1%" valign="middle" bgcolor="<?php echo $fondo4;?>">&nbsp;</td>
			<td width="53%" valign="middle" bgcolor="<?php echo $fondo4;?>" class="Estilo33"><input  name="rut" id="rut" type="text" class="Estilo33" value="<?php echo $_GET["rut"];?>" size="20" maxlength="20" <?php if ($_GET["rut"] != "") {
				echo "readonly";
			} ?>/></td>
		  </tr>

		  <tr style="display:none;">
			<td width="36%" height="33" valign="middle" bgcolor="<?php echo $fondo4;?>"><div align="right" class="Estilo31">Rut : </div></td>
			<td width="1%" valign="middle" bgcolor="<?php echo $fondo4;?>">&nbsp;</td>
			<td width="53%" valign="middle" bgcolor="<?php echo $fondo4;?>" class="Estilo33"><input  name="url" id="url" type="text" class="Estilo33" value="<?php echo $_GET['url']?>" size="20" maxlength="20" /></td>
		  </tr>

		  
		  <tr>
			<td width="36%" height="33" valign="middle" bgcolor="<?php echo $fondo4;?>"><div align="right" class="Estilo31">Nombre : </div></td>
			<td width="1%" valign="middle" bgcolor="<?php echo $fondo4;?>">&nbsp;</td>
			<td width="53%" valign="middle" bgcolor="<?php echo $fondo4;?>" class="Estilo33"><input  <?php if ($_GET["nombre"] != "") {
				echo "readonly";
			} ?>  name="nombre_cliente" id="nombre_cliente" disabled value="<?php echo $_GET["nombre"];?>" type="text" class="Estilo33" size="20" maxlength="20" />

			<input name="outtabla" type="hidden" value ="<?php echo $table; ?>" /> 
			<input name="id_random" id="id_random" type="hidden" value ="<?php echo $id_random; ?>" /></td>

		  </tr>
		  <tr>
			<td height="41" bgcolor="<?php echo $fondo4;?>" class="Estilo31"><div align="right">Numero de Telefono   : </div></td>
			<td bgcolor="<?php echo $fondo4;?>" class="Estilo31">&nbsp;</td>
			<td bgcolor="<?php echo $fondo4;?>">
			<table width="100%" border="0" cellpadding="0" cellspacing="0"><tr>
			<td width="40%"><input name="telefono" disabled type="text" class="Estilo33" id="telefono" value="<?php echo $_GET["telefono"];?>"size="20" maxlength="20" /></td>
			<td id="discado_" style="display:none;" width="60%" valign="middle" bgcolor="<?php echo $fondo4;?>" class="Estilo33"><?php
				echo '<div title="Marcar" style="cursor: pointer;" onclick="marcar($(\'#telefono\').val(),$(\'#rut\').val(),$(\'#nombre_cliente\').val())">';
				echo '<img src="./imagenes/telefono.png" width="30" style="margin-left: 10px;" height="30" border="0" />';
				echo '</div>';
			?></td>
		    </tr>
		    </table></td>
		    </tr>
		     
		  <tr>
			<td height="41" bgcolor="<?php echo $fondo4;?>" class="Estilo31"><div align="right">Resultado del Discado    : </div></td>
			<td bgcolor="<?php echo $fondo4;?>" class="Estilo31">&nbsp;</td>
			<td bgcolor="<?php echo $fondo4;?>"><select name="discado" class="Estilo33" id="discado">
			  <option value="Contactado">Contactado</option>
			  <option value="No Contactado">No Contactado</option>
			  <option value="Venta Cerrada">Venta Cerrada</option>
			</select>
			</td>
		  </tr>		  
		  <tr>
		
			<td height="37" colspan="4" bgcolor="<?php echo $fondo2;?>"><div align="center">
			  <input name="Submit" id="boton_llamar" type="submit" class="Estilo31" value="Guardar Registro" />
			</div></td>
		  </tr>
		</table></td>
	  </tr>
	  
	</table>
	</form>
	</body>
	</html>

<?PHP
mysqli_close($link);   
?>