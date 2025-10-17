<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" />
<title>SISMA SOLUCIONES</title>
<?php
include("./fuentes.php");
$fila1 = $_SESSION['fila1'];
$fila2 = $_SESSION['fila2'];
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
function muestratelefono(exten){
	console.log("asd");
	var parametros = {
		"exten" : exten
	};
	$.ajax({
		data: parametros,
		url: 'ajax_llamadosalida_out.php',
		type: 'post',
		beforeSend: function () {
		$("#ajaxmuestratelefono").html("Procesando, espere por favor...");
		},
		success: function (response) {
		$("#ajaxmuestratelefono").html(response);
		}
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
});

</script>
<?PHP
include("./menu_head.php");
?>
</head>
<?PHP
  /*
   include("./user_status.php");
   include("./config_sisma.php");
	$sEjecutivo = $_SESSION['nombre'];
	$idagente = $_SESSION['idagente'];
    
	if (isset($_GET['sismavar'])) {
		$sismavar=unserialize(base64_decode(urldecode($_GET['sismavar'])));
		
		$texto = "SELECT name from campaign where id=".$sismavar['outidtabla'];
		$result6 = mysqli_query($link,$texto); 
		$row6 = mysqli_fetch_row($result6);
		$outnamecampaign=$row6[0];
		mysqli_free_result($result6); 

		$outid = $sismavar['outid'];
		$outtabla = $sismavar['outtabla'];
		$outidtabla = $sismavar['outidtabla'];
		
	} else {
		$outid  = $_POST['outid'];
		$outtabla  = $_POST['outtabla'];
		$outnamecampaign = $_POST['outnamecampaign'];
		$outidtabla = $_POST['outidtabla'];
   }
   */
   include("./config_sisma.php");
   $outid  = 1;
   $outtabla  = 'tabla_17';
   $outnamecampaign = 'Prueba';
   $outidtabla = 17;
   $idagente ='1000';
   
   if ($outid == '')
   {
     header('Location:./get_register_out.php');
	 exit;
   }

	
//Reserva registro - Estado "enproceso"
	$texto = "UPDATE ".$outtabla." SET datecontact=now(),agent='".$idagente."',state='enproceso' WHERE id=".$outid." AND state='nocontactado'";
	//write_log($texto);
	echo $texto;
	$result = mysqli_query($link,$texto); 
	/*
	if (!mysqli_affected_rows() and !isset($_GET['sismavar'])) {
		header('Location:./nocampanas.php?type=alreadyused');
	} else {
*/
		$texto = "SHOW FULL COLUMNS from ".$outtabla;
		echo '<br>'.$texto;
		$resultado = mysqli_query($link,$texto);
		//write_log($texto);
		$i=0;
		while ($fila = mysqli_fetch_assoc($resultado)) {
			$db_fieldtabla[$fila['Field']] = $fila['Comment'];
			$db_posfield[$fila['Field']] = $i;
			$i++;
		}
		mysqli_free_result($resultado);
	   $texto = "select * from  ".$outtabla." where id=".$outid;
	   echo '<br>'.$texto;
	   $result = mysqli_query($link,$texto); 
	   while($fila=mysqli_fetch_assoc($result)) {
			foreach ($fila as $nombrecampo => $valorcampo) {
				$valor_campo[$nombrecampo] = $valorcampo;
			}
	   }
	   
	   $outfono=$valor_campo['fono'];
        echo '<br>Fono='.$outfono;
	   mysqli_free_result($result);   
?>
<body onload="muestratelefono($('#fono').val())">
<?PHP 
	include("./menu.php");

	?>
	<form action="guardarsalida_out.php" method="post">
	  <table width="800" border="0" align="left" cellpadding="0" cellspacing="0">
	  <tr>
		<td width="161">&nbsp;</td>
		<td width="238">&nbsp;</td>
		<td width="194">&nbsp;</td>
		<td width="162">&nbsp;</td>
		<td width="45">&nbsp;</td>
	  </tr>
	  <tr>
		<td height="22">&nbsp;</td>
		<td colspan="3"><div align="right" class="Estilo30">Agente: <?php echo ' '.$sEjecutivo;?></div></td>
		<td><div align="center"><a href="cerrar_session.php"><img src="imagenes/eliminar.png" width="20" height="20" border="0" /></a></div></td>
	  </tr>
	  <tr>
	  <tr>
		<td height="22">&nbsp;</td>
		<td colspan="2">&nbsp;</td>
		<td>&nbsp;</td>
		<td>&nbsp;</td>
	  </tr>
	  <tr>
		<td height="21">&nbsp;</td>
		<td colspan="2"><span class="Estilo30">Llamado Campa&ntilde;a de Salida <?PHP echo $outnamecampaign;?></span></td>
		<td>&nbsp;</td>
		<td>&nbsp;</td>
	  </tr>
	  <tr>
		<td>&nbsp;</td>
		<td>&nbsp;</td>
		<td>&nbsp;</td>
		<td>&nbsp;</td>
		<td>&nbsp;</td>
	  </tr>
	  <tr>
		<td>&nbsp;</td>
		<td colspan="4"><table width="100%" height="210" border="0" cellpadding="0" cellspacing="0">
		  <tr>
			<td height="23" colspan="4" bgcolor="#FF9900">&nbsp;</td>
		  </tr>
		  <tr>
			<td width="36%" height="33" valign="middle" bgcolor="#FFFFCC"><div align="right" class="Estilo31">Intentos de Discado : </div></td>
			<td width="1%" valign="middle" bgcolor="#FFFFCC">&nbsp;</td>
			<td width="53%" valign="middle" bgcolor="#FFFFCC" class="Estilo33"><?PHP echo $valor_campo['attempts']; ?></td>
			<td width="10%" valign="middle" bgcolor="#FFFFCC" class="Estilo33">&nbsp;</td>
		  </tr>
		  <tr>
			<td width="36%" height="33" valign="middle" bgcolor="#FFFFCC"><div align="right" class="Estilo31">Nombre : </div></td>
			<td width="1%" valign="middle" bgcolor="#FFFFCC">&nbsp;</td>
			<td width="53%" valign="middle" bgcolor="#FFFFCC" class="Estilo33"><?PHP echo $valor_campo['name']; ?>
			<input name="nameclient" type="hidden" value ="<?php echo $valor_campo['name']; ?>" /> 
			<input name="outid" type="hidden" value ="<?php echo $outid; ?>" /> 
			<input name="outidtabla" type="hidden" value ="<?php echo $outidtabla; ?>" /> 
			<input name="outtabla" type="hidden" value ="<?php echo $outtabla; ?>" /> 
			<input name="outnamecampaign" type="hidden" value ="<?php echo $outnamecampaign; ?>" />
			<input name="idsap" type="hidden" value ="<?php echo $valor_campo['idsap']; ?>" /></td>
			<td width="10%" valign="middle" bgcolor="#FFFFCC" class="Estilo33">&nbsp;</td>
		  </tr>
		  <tr>
			<td width="36%" height="33" valign="middle" bgcolor="#FFFFCC"><div align="right" class="Estilo31">ID Registro : </div></td>
			<td width="1%" valign="middle" bgcolor="#FFFFCC">&nbsp;</td>
			<td width="53%" valign="middle" bgcolor="#FFFFCC" class="Estilo33"><?PHP echo $valor_campo['idsap']; ?></td>
			<td width="10%" valign="middle" bgcolor="#FFFFCC" class="Estilo33">&nbsp;</td>

		  </tr>
		  <tr>
			<td height="41" bgcolor="#FFFFCC" class="Estilo31"><div align="right">Numero de Telefono   : </div></td>
			<td bgcolor="#FFFFCC" class="Estilo31">&nbsp;</td>
			<td bgcolor="#FFFFCC"><input name="fono" type="text" class="Estilo33" id="fono" value="<?php echo $outfono;?>" onkeyup="muestratelefono($('#fono').val())" size="20" maxlength="20" /></td>
			<td valign="middle" bgcolor="#FFFFCC" class="Estilo33"><div id="ajaxmuestratelefono">&nbsp;</div></td>
		  </tr>		  
		  <tr>
			<td height="41" bgcolor="#FFFFCC" class="Estilo31"><div align="right">Resultado del Discado    : </div></td>
			<td bgcolor="#FFFFCC" class="Estilo31">&nbsp;</td>
			<td bgcolor="#FFFFCC"><select name="discado" class="Estilo33" id="discado">
			  <option value="Contactado">Contactado</option>
			  <option value="NoContactado">No Contactado</option>
			</select>
			</td>
			<td valign="middle" bgcolor="#FFFFCC" class="Estilo33">&nbsp;</td>
		  </tr>		  

<?PHP
		$bgcolor="#FFFFCC";
		$view=0;
		foreach ($db_fieldtabla as $nombrecolumna => $comentariocolumna) {
			if ($view) {
			    $miArray = explode(';', $db_fieldtabla[$nombrecolumna]);		    
			    $nombre = strtoupper($miArray[0]);
		        $tipo = $miArray[1];
			    $format = $miArray[2];
				echo '<tr>';
				echo '<td height="41" bgcolor="'.$bgcolor.'" class="Estilo31"><div align="right">'.$nombre.' : </div></td>';
				echo '<td bgcolor="'.$bgcolor.'" class="Estilo31">&nbsp;</td>';
				if ($tipo=='mi') {
				  $formatocaja='<input name="campo'.$db_posfield[$nombrecolumna].'" type="text" class="Estilo33" id="campo'.$db_posfield[$nombrecolumna].'" value="'.$valor_campo[$nombrecolumna].'" size="56" maxlength="200" />';
			    } else {
				    $alto=15;
		  			switch ($format) {
        				case 't':
          					$formatocaja='<input name="campo'.$db_posfield[$nombrecolumna].'" type="text" class="Estilo33" id="campo'.$db_posfield[$nombrecolumna].'" value="'.$valor_campo[$nombrecolumna].'" size="56" maxlength="200" />';
          					break;
        				case 'n':
          					$formatocaja='<input name="campo'.$db_posfield[$nombrecolumna].'" type="number" step="any" class="Estilo33" id="campo'.$db_posfield[$nombrecolumna].'" value="'.$valor_campo[$nombrecolumna].'"/>';
          					break;
        				case 'f':
          					$formatocaja='<input type="text" name="campo'.$db_posfield[$nombrecolumna].'" class="Estilo33" id="campo'.$db_posfield[$nombrecolumna].'" value="'.date("Y/m/d").'">
          					<script>
          					$(function() {
								$( "#campo'.$db_posfield[$nombrecolumna].'" ).datepicker({dateFormat:"yy/mm/dd"});
							});
							</script>
							';
          					break;		  
        				case 'fh':
          					$formatocaja='<input type="text" name="campo'.$db_posfield[$nombrecolumna].'" class="Estilo33" id="campo'.$db_posfield[$nombrecolumna].'" value="'.date("Y/m/d").'">
          					<script>
          					$(function() {
								$( "#campo'.$db_posfield[$nombrecolumna].'" ).datepicker({dateFormat:"yy/mm/dd"});
							});
							</script>
							';
          					break;		  
        				case 'c':
						    $formatocaja='<textarea name="campo'.$db_posfield[$nombrecolumna].'" rows="5" cols="50"></textarea>';
							$alto=100;
	       					break;
        				case 'sn':
          					$formatocaja='<select name="campo'.$db_posfield[$nombrecolumna].'" id="campo'.$db_posfield[$nombrecolumna].'" class="Estilo33">
	                        <option value="s" selected="selected">SI</option>
	                        <option value="n">NO</option>
                            </select>';
          					break;
        				default:
          					$formatocaja='<select name="campo'.$db_posfield[$nombrecolumna].'" id="campo'.$db_posfield[$nombrecolumna].'" class="Estilo33">';
							$lArray = explode(',',$format);	
							$cant = count($lArray);
							for ($i=0;$i < $cant;$i++) {
							   $valor = strtoupper($lArray[$i]);
							  
							   if ($i==0)
							   { $valor=substr($valor,2); }
								
							   if ($i==($cant-1))
							   {
							    $largo = strlen($valor)-1;
							    $valor=substr($valor,0,$largo);
							    }	
							   
							   $formatocaja=$formatocaja.'<option value="'.$valor.'">'.$valor.'</option>';	
							}
							$formatocaja=$formatocaja.'</select>';
			                break;		  			  	
     				}
				}
			  
				echo '<td colspan="2" height="'.$alto.'" bgcolor="'.$bgcolor.'">'.$formatocaja.'</td>';
				echo '</tr>';
				
			}
			
			if ($nombrecolumna=='tipoagenda') {
				$view=1;
			}
		}


?>		  
		  <tr>
			<td height="37" colspan="4" bgcolor="#FF9900"><div align="center">
			  <input name="Submit" type="submit" class="Estilo31" value="Guardar Registro" />
			</div></td>
		  </tr>
		</table></td>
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
<?PHP
	//}
	
mysqli_close($link);   
?>