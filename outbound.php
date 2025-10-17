<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<?PHP header("Content-type: text/html; charset=UTF-8"); ?>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>AGENTE OMEGA</title>
<?php
include("./user_status.php");
include './functions/testing.php';
$sFecha2 = date ("d-m-Y");   
$pagina='DETALLE DE LLAMADOS ENTRADA '.$sFecha2;
include("./encabezado.php");
include("./fuentes.php");
$sEjecutivo = $_SESSION['nombre'];
$idagente = $_SESSION['idagente'];
$sAnexo = $_SESSION['anexo'];
$sitio=$_SESSION['site'];

?>
<link href="css/jquery.dataTables.css" rel="stylesheet" type="text/css" />
<style type="text/css">
<!--
body {
	margin-left: 0px;
	margin-top: 0px;
	margin-right: 0px;
	margin-bottom: 0px;
	text-align: center;
}
-->
</style>
<script src="./js/jquery-3.3.1.min.js"></script>
	<script src="./js/dataTables/jquery.dataTables.min.js"></script>
	<script src="./js/bootstrap.min.js"></script>
	<script src="jquery/jquery-1.12.4.js"></script>
<script type="text/javascript">

$(document).ready(function() {
    $('#sismatable').dataTable( {
	        "scrollX": "auto",
			"scrollY": "auto",
			"order": [ 0, 'desc' ],
		    "lengthMenu": [[6, 15, 50, -1], [6, 15, 50, "All"]],
			"language": {
            "lengthMenu": "Muestra _MENU_ registros por p&aacute;gina",		
            "zeroRecords": "No se encontraron registros",
            "info": "Mostrando P&aacute;gina _PAGE_ de _PAGES_",
            "infoEmpty": "No existen registros disponibles",
            "infoFiltered": "(Filtrado. Total de registros: _MAX_)",
            "search": "Buscar: ",
            "paginate": {
				"first":      "Primero",
				"last":       "&Uacute;ltimo",
				"next":       "Siguiente",
				"previous":   "Anterior"
			},
			"aria": {
				"sortAscending":  ": activar para ordenar columna ascendente",
				"sortDescending": ": activar para ordenar columna descendente"
			}
        }
    } );
} );
</script>
</head>

<body>
<table width="100%" border="0" align="left" cellpadding="0" cellspacing="0" class="Estilo3">
  <tr>
    <td width="15%">&nbsp;</td>
    <td width="70%">&nbsp;</td>
    <td width="15%">&nbsp;</td>
  </tr>
  <tr>
    <td>&nbsp;</td>
    <td>&nbsp;</td>
    <td>&nbsp;</td>
  </tr>
    <tr>
    <td height="84" align="center" valign="top">
<?PHP
include("./izq_outbound.php");
?>
</td>
    <td width="468">
<?PHP
			echo '<table id="sismatable" class="display" width="100%" cellspacing="0">';
			echo '<tr>';		
			echo '<td>&nbsp;</td>';	
			echo '</tr>';
			echo '</table>';

?>
</body>
</html>