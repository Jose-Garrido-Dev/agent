<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<?PHP header("Content-type: text/html; charset=UTF-8"); ?>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />	
<link href="./css/bootstrap.min.css" rel="stylesheet">
<title>AGENTE OMEGA</title>
	
<?php
include("./user_status.php");
include './functions/testing.php';
include($_SERVER['DOCUMENT_ROOT']."/config_omega.php"); 	

$pagina='LLAMADO DE SALIDA CON RUT ';

include("./fuentes.php");
$sEjecutivo = $_SESSION['nombre'];
$idagente = $_SESSION['idagente'];
$sAnexo = $_SESSION['anexo'];
	
$telefono = "";
$rut = "";
$nombres = "";
$telefono = $_REQUEST["telefono"];
$rut = $_REQUEST["rut"];
$nombres = $_REQUEST["nombres"];
write_log('Telefono:'.$telefono.'/Rut:'.$rut.'/Nombres:'.$nombres);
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
<link href="css/dataTables/jquery.dataTables.min.css"  rel="stylesheet">
<link href="./css/bootstrap.min.css" rel="stylesheet">
<script src="jquery/jquery.datetimepicker.js"></script>
<script src="jquery/jquery-1.12.4.js"></script>
	
</head>
<?PHP
$nombreagente= strtoupper($_SESSION['nombre']);
$idagente=$_SESSION['idagente'];
?>
<body>
	<form action="guardarsalida_rut.php" method="post">
	  <table width="580" border="0" align="left" cellpadding="0" cellspacing="0">
	  <tr>
		<td>&nbsp;</td>
		<td colspan="4"><table width="100%" height="208" border="0" cellpadding="0" cellspacing="0">  
		  <tr>
			<td width="36%" height="33" valign="middle" bgcolor="<?php echo $fondo4;?>"><div align="right" class="Estilo31">Rut : </div></td>
			<td width="1%" valign="middle" bgcolor="<?php echo $fondo4;?>">&nbsp;</td>
			<td width="53%" valign="middle" bgcolor="<?php echo $fondo4;?>" class="Estilo33"><input  name="rut" value="<?php echo $rut?>" id="rut" type="text" class="Estilo33" size="15" maxlength="15" /></td>
		  </tr>
		  <tr>
			<td width="36%" height="33" valign="middle" bgcolor="<?php echo $fondo4;?>"><div align="right" class="Estilo31">Nombre : </div></td>
			<td width="1%" valign="middle" bgcolor="<?php echo $fondo4;?>">&nbsp;</td>
			<td width="53%" valign="middle" bgcolor="<?php echo $fondo4;?>" class="Estilo33"><input value="<?php echo $nombres?>" name="nombre_cliente" id="nombre_cliente" type="text" class="Estilo33" size="30" maxlength="50" />

			<input name="outtabla" type="hidden" value ="<?php echo $table; ?>" /> 
			<input name="id_random" id="id_random" type="hidden" value ="<?php echo $id_random; ?>" /></td>
		  </tr>
		  <tr>
			<td height="41" bgcolor="<?php echo $fondo4;?>" class="Estilo31"><div align="right">Numero de Teléfono   : </div></td>
			<td bgcolor="<?php echo $fondo4;?>" class="Estilo31">&nbsp;
			<input name="valores" id="valores" type="hidden" value ="<?php echo $valores; ?>" />  
			</td>
			<td bgcolor="<?php echo $fondo4;?>">
			<table width="100%" border="0" cellpadding="0" cellspacing="0"><tr>
			<td width="40%"><input required name="telefono" type="text" class="Estilo33" id="telefono" value="<?php echo $telefono?>" size="20" maxlength="20" /></td>
			<td width="2%">&nbsp;</td>
			<td width="55%" valign="middle" bgcolor="<?php echo $fondo4;?>" class="Estilo33"><?php
				echo '<div style="cursor: pointer;" onclick="marcar($(\'#telefono\').val(),$(\'#rut\').val(),$(\'#nombre_cliente\').val())">';
				echo '<img src="./imagenes/telefono.png" width="25" height="25" border="0" />';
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
			</select>
			</td>
		  </tr>		  
		  <tr>
			<td height="37" colspan="4"><div align="center">
			<hr>
			<input name="Submit" id="boton_llamar" type="submit" class="btn btn-sm btn-warning p-2 Estilo3 waves-effect waves-light" style="background-color: #FD7D00!important; color: #fff!important;" value="Guardar Registro" />
			</div></td>
		  </tr>
		</table></td>
	  </tr>
	  
	</table>
	</form>
	</body>
	</html>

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
	$( "#boton_llamar" ).click(function() {
       // $('#modaldetalle1').modal('hide');
	   
    });
});

function marcar(exten,rut,nombre_cliente){
	console.log("click marcar");
	console.log(rut);
	console.log(nombre_cliente);
	console.log(exten);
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