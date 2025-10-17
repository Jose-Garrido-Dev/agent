<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" />
<title>AGENTE OMEGA</title>
<?php
include("./user_status.php"); 
$pagina='REALIZA LLAMADO DE SALIDA'; 
include("./encabezado.php");
include("./fuentes.php");
$sEjecutivo = $_SESSION['nombre'];
$idagente = $_SESSION['idagente'];
$sAnexo = $_SESSION['anexo'];
$idsite = $_SESSION['site'];

$outid  = $_REQUEST['idreg'];
$outidtabla = $_REQUEST['idtabla'];
$outtabla ='tabla_'.$outidtabla;
$id_random=date("Ymdhis").rand(1,1000000).rand(1,1000000);

write_log(print_r($_SESSION,true));

if (file_exists("../omega/config_gm.php")) {
	include("../omega/config_gm.php");
	write_log("Existe config_gm.php");

//Campo de Telefono por defecto
	$campo_telefono['fono']="Numero de Telefono";
	
	include("./config_sisma.php");

	$texto = "SHOW FULL COLUMNS FROM ".$db_report.".tabla_".$outidtabla;
	$texto.= " WHERE Field LIKE 'campo%' ";
	write_log($texto);
	$result2 = mysql_query($texto,$link);
	$items = mysql_num_rows($result2);

	if ($items>0) {
//Revisa la ubicacion de las columnas de la campaña que sean "TELEFONO CONTACTO 2", "TELEFONO FIJO" o "TELEFONO OFICINA"
		while($fila2=mysql_fetch_assoc($result2)) {
			$columna = $fila2['Field'];
			$miArray = explode(';', utf8_encode($fila2['Comment']));
			$comment = strtoupper(trim($miArray[0]));

			if ($comment=='TELEFONO CONTACTO 2' or $comment=='TELEFONO FIJO' or $comment=='TELEFONO OFICINA') {
				write_log("ENCONTRADO ".$comment);
				$campo_telefono[$columna]=$comment;
			}
		}
	}
	mysql_free_result($result2);
	mysql_close($link);
}

?>
<style type="text/css">
<!--
body {
	margin-left: 0px;
	margin-top: 0px;
	margin-right: 0px;
	margin-bottom: 0px;
	text-align: center;
}
	
p.puntero  { Cursor : pointer;}	
-->
</style> 	
<link rel="stylesheet" type="text/css" href="./jquery/jquery.datetimepicker.css"/ >
<style type="text/css">
.degradado3 {/* Permalink - use to edit and share this gradient: http://colorzilla.com/gradient-editor/#e5e5e5+-1,e5e5e5+0,f9f9f9+28,f1f1f1+52,f1f1f1+65,f1f1f1+70,d1d1d1+100,ffffff+100 */
background: rgb(229,229,229); /* Old browsers */
background: -moz-linear-gradient(top,  rgba(229,229,229,1) -1%, rgba(229,229,229,1) 0%, rgba(249,249,249,1) 28%, rgba(241,241,241,1) 52%, rgba(241,241,241,1) 65%, rgba(241,241,241,1) 70%, rgba(209,209,209,1) 100%, rgba(255,255,255,1) 100%); /* FF3.6-15 */
background: -webkit-linear-gradient(top,  rgba(229,229,229,1) -1%,rgba(229,229,229,1) 0%,rgba(249,249,249,1) 28%,rgba(241,241,241,1) 52%,rgba(241,241,241,1) 65%,rgba(241,241,241,1) 70%,rgba(209,209,209,1) 100%,rgba(255,255,255,1) 100%); /* Chrome10-25,Safari5.1-6 */
background: linear-gradient(to bottom,  rgba(229,229,229,1) -1%,rgba(229,229,229,1) 0%,rgba(249,249,249,1) 28%,rgba(241,241,241,1) 52%,rgba(241,241,241,1) 65%,rgba(241,241,241,1) 70%,rgba(209,209,209,1) 100%,rgba(255,255,255,1) 100%); /* W3C, IE10+, FF16+, Chrome26+, Opera12+, Safari7+ */
filter: progid:DXImageTransform.Microsoft.gradient( startColorstr='#e5e5e5', endColorstr='#ffffff',GradientType=0 ); /* IE6-9 */
}
</style>
<script type="text/javascript" src="js/jquery.js "></script>
<script src="./jquery/jquery.datetimepicker.js"></script>

<script>
function discar(exten,idregistro){
	var parametros = {
		"exten" : exten,
		"idregistro" : idregistro,
		"id_random" : "<?php echo $id_random;?>",
		"outidtabla" : "<?php echo $outidtabla;?>",
		"outid" : "<?php echo $outid;?>",
		"outtabla" : "<?php echo $outtabla;?>"
	};
	$.ajax({
		data: parametros,
		url: 'originate.php',
		type: 'post'
		/*
		success: function (data) 
		{
		  alert(data);
		}
		*/
	});
}
</script>
</head>

<body>
  <?PHP	

    if ($outid == '')
    {
     header('Location:./get_register_out.php');
	 exit;
    }
   
    include("./config_sisma.php");
	$texto = "SELECT name FROM campaign where id=".$outidtabla;
	$result = mysql_query($texto,$link);
	$fila = mysql_fetch_array($result);
	$outnamecampaign = $fila["0"]; 

	$aux = substr($outnamecampaign,0,3);
	if (strtoupper($aux)==strtoupper("CB_")) // si la campaña es de callback comienza con CB_
	{
	  $nombre2 = substr($outnamecampaign,3);
	  $pos = strpos($nombre2,'_'); 
	  if ($pos)  // verifico si el nombre esta formado por IDSITE_CAMPANA
		$nombre2 = 'CB_'.substr($nombre2,$pos+1); // le saco el ID de Site y muestro solo el nombre
	  else
		$nombre2=$outnamecampaign;  
	}
	else
	{
	  $pos = strpos($outnamecampaign,'_'); 
	  if ($pos)  
		$nombre2 = substr($outnamecampaign,$pos+1);
	  else
		$nombre2 = $outnamecampaign;		
	} 
	mysql_free_result($result);
	
    //Reserva registro - Estado "enproceso"
	$texto = "UPDATE  ".$db_report.".".$outtabla." SET datecontact=now(),agent='".$idagente."',state='enproceso' WHERE id=".$outid." AND (state='nocontactado' or state='reagendado') ";
	write_log($texto);
	$result = mysql_query($texto,$link); 
    
    	
	$texto = "SHOW FULL COLUMNS from  ".$db_report.".".$outtabla;
	$resultado = mysql_query($texto);
	write_log($texto);
	$i=0;
	while ($fila = mysql_fetch_assoc($resultado)) {
		$db_fieldtabla[$fila['Field']] = $fila['Comment'];
		$db_posfield[$fila['Field']] = $i;
		$i++;
	}
	mysql_free_result($resultado);
	
	
   $texto = "select * from   ".$db_report.".".$outtabla." where id=".$outid;
   $result = mysql_query($texto,$link); 
   while($fila=mysql_fetch_assoc($result)) {
		foreach ($fila as $nombrecampo => $valorcampo) {
			$valor_campo[$nombrecampo] = $valorcampo;
		}
   }
	   

	$outidvm='';
/*
	if ($outidtabla=='13') { //Ventas Materia HDI
		$nombreagente= strtoupper($_SESSION['nombre']);

		$outtablavm  = 'llamados_salida_rut';
		$textovm = "INSERT INTO  ".$db_report.".".$outtablavm." (`fecha`, `hora`, `ejecutivo`, `idejecutivo`, `estado`, `estadodial`,`rut_cliente`,`telefono`,`nombre_cliente`) VALUES (CURDATE(), CURTIME(), '".$nombreagente."', '".$idagente."', 'No Contactado', 'No Discado','".$valor_campo['campo1']."','".$valor_campo['fono']."','".$valor_campo['name']."')";
		write_log($texto);

		$result = mysql_query($textovm,$link); 
		$outidvm  = mysql_insert_id();
	}
*/


	   $outfono=$valor_campo['fono'];

	   mysql_free_result($result);   
		mysql_close($link);

		$tipoagenda=$valor_campo['tipoagenda'];
		if ($tipoagenda=="agent")
			$tipoagenda='Personal';
		if ($tipoagenda=="group")
			$tipoagenda='Grupal';
	   
		$agenda=$valor_campo['agenda'];
			?>
    <form action="guardarsalida_out.php" method="post">
	<table width="90%" border="0" align="center" cellpadding="0" cellspacing="0">
	  <tr>
		<td width="60%">&nbsp;</td>
		<td width="40%">&nbsp;</td>
	  </tr>
	  <tr>
		<td width="60%" align="left" valign="top">
		  <table width="100%" border="0" align="left" cellpadding="0" cellspacing="0">
		  <tr>
            <td height="32" colspan="3" align="center" bgcolor="<?php echo $fondo2;?>"><span class="Estilo19">INFORMACION DE CAMPA&Ntilde;A <?php echo $nombre2;?></span></td>
            </tr>
          <tr>
            <td width="34%" height="32" bgcolor="<?php echo $fondo4;?>"><div align="right"><span class="Estilo3">Nombre</span></div></td>
            <td width="3%" bgcolor="<?php echo $fondo4;?>"><div align="center"><span class="Estilo3">:</span></div></td>
            <td width="63%" bgcolor="<?php echo $fondo4;?>"><span class="Estilo3"><?PHP echo $valor_campo['name']; ?>
                <input name="nameclient" type="hidden" value ="<?php echo $valor_campo['name']; ?>" />
                <input name="outid" type="hidden" value ="<?php echo $outid; ?>" />
                <input name="outidtabla" type="hidden" value ="<?php echo $outidtabla; ?>" />
                <input name="outtabla" type="hidden" value ="<?php echo $outtabla; ?>" />
                <input name="outnamecampaign" type="hidden" value ="<?php echo $outnamecampaign; ?>" />
                <input name="id_random" type="hidden" value ="<?php echo $id_random; ?>" />
            </span></td>
          </tr>
          <tr>
            <td height="32" bgcolor="<?php echo $fondo4;?>"><div align="right" class="Estilo3">Intentos de Discado  </div></td>
            <td bgcolor="<?php echo $fondo4;?>"><div align="center">:</div></td>
            <td bgcolor="<?php echo $fondo4;?>"><span class="Estilo4"><?PHP echo $valor_campo['attempts']; ?></span></td>
          </tr>
          <tr>
            <td height="32" bgcolor="<?php echo $fondo4;?>"><div align="right" class="Estilo3">Numero de Telefono</div></td>
            <td bgcolor="<?php echo $fondo4;?>"><div align="center" class="Estilo3">:</div></td>
            <td bgcolor="<?php echo $fondo4;?>">
             <table width="100%" border="0" cellpadding="0" cellspacing="0">
              <tr>
                <td width="35%" height="100%"><input name="fono" type="text" class="Estilo4" id="fono" value="<?php echo $outfono;?>" size="20" maxlength="20" /></td>
                <td width="65%" align="left"><span class="Estilo4"><img src="imagenes/telefono.png" style="cursor: pointer;" width="30" height="30" border="0" onClick="discar($('#fono').val(),'<?php echo $outidvm;?>')"/></span></td>
              </tr>
             </table>
            </td>
          </tr>
          <tr>
            <td bgcolor="<?php echo $fondo4;?>"><div align="right"></div></td>
            <td bgcolor="<?php echo $fondo4;?>">&nbsp;</td>
            <td bgcolor="<?php echo $fondo4;?>">&nbsp;</td>
          </tr>
<?PHP
		$bgcolor="<?php echo $fondo4;?>";
		$view=0;
	    $alto=15;
		foreach ($db_fieldtabla as $nombrecolumna => $comentariocolumna) {
			if ($view) {
			    $miArray = explode(';', $db_fieldtabla[$nombrecolumna]);
			    $nombre = strtoupper($miArray[0]);
		        $tipo = $miArray[1];
			    $format = $miArray[2];
				echo '<tr>';
				echo '<td height="25" bgcolor="'.$fondo4.'" class="Estilo3"><div align="right">'.$nombre.' : </div></td>';
				echo '<td bgcolor="'.$fondo4.'">&nbsp;</td>';
				if ($tipo=='mi') {
				  $formatocaja='<input name="campo'.$db_posfield[$nombrecolumna].'" type="hidden" value="'.$valor_campo[$nombrecolumna].'" class="Estilo4"/>'.$valor_campo[$nombrecolumna];
			    } else {
				    $alto=15;
		  			switch ($format) {
        				case 't':
          					$formatocaja='<input name="campo'.$db_posfield[$nombrecolumna].'" type="text" class="Estilo4" id="campo'.$db_posfield[$nombrecolumna].'" value="'.$valor_campo[$nombrecolumna].'" size="56" maxlength="200" />';
          					break;
        				case 'n':
          					$formatocaja='<input name="campo'.$db_posfield[$nombrecolumna].'" type="number" step="any" class="Estilo4" id="campo'.$db_posfield[$nombrecolumna].'" value="'.$valor_campo[$nombrecolumna].'"/>';
          					break;
        				case 'f':
          					$formatocaja='<input type="text" name="campo'.$db_posfield[$nombrecolumna].'" class="Estilo4" id="campo'.$db_posfield[$nombrecolumna].'" value="'.$valor_campo[$nombrecolumna].'">
          					<script>
          					$(function() {
								$( "#campo'.$db_posfield[$nombrecolumna].'" ).datetimepicker({lang:\'es\',timepicker:false,
								i18n:{
								  es:{
								   months:[
									\'Enero\',\'Febrero\',\'Marzo\',\'Abril\',\'Mayo\',\'Junio\',\'Julio\',\'Agosto\',\'Septiembre\',\'Octubre\',\'Noviembre\',\'Diciembre\'],
								   dayOfWeek:["Do", "Lu", "Ma", "Mi","Ju", "Vi", "Sa"]
								  }
								 },
								format:\'Y-m-d\'});
							});
							</script>
							';
          					break;		  
        				case 'fh':
          					$formatocaja='<input type="text" name="campo'.$db_posfield[$nombrecolumna].'" class="Estilo4" id="campo'.$db_posfield[$nombrecolumna].'" value="'.$valor_campo[$nombrecolumna].'">
          					<script>
          					$(function() {
								$( "#campo'.$db_posfield[$nombrecolumna].'" ).datetimepicker({lang:\'es\',
								i18n:{
								  es:{
								   months:[
									\'Enero\',\'Febrero\',\'Marzo\',\'Abril\',\'Mayo\',\'Junio\',\'Julio\',\'Agosto\',\'Septiembre\',\'Octubre\',\'Noviembre\',\'Diciembre\'],
								   dayOfWeek:["Do", "Lu", "Ma", "Mi","Ju", "Vi", "Sa"]
								  }
								 },
								 format:\'Y-m-d H:i\',
								 step:15
								 });
							});
							</script>
							';
          					break;		  
        				case 'c':
						    $formatocaja='<textarea name="campo'.$db_posfield[$nombrecolumna].'" rows="5" cols="50"  class="Estilo4">'.$valor_campo[$nombrecolumna].'</textarea>';
							$alto=100;
	       					break;
        				case 'sn':
          					$formatocaja='<select name="campo'.$db_posfield[$nombrecolumna].'" id="campo'.$db_posfield[$nombrecolumna].'" class="Estilo4">
	                        <option value="si" ';
	                        if ($valor_campo[$nombrecolumna]=='s') {
								$formatocaja.='selected="selected"';
							}
							$formatocaja.='>SI</option>
	                        <option value="no" ';
							if ($valor_campo[$nombrecolumna]=='n') {
								$formatocaja.='selected="selected"';
							}
							$formatocaja.='>NO</option>
                            </select>';
          					break;
        				default:
          					$formatocaja='<select name="campo'.$db_posfield[$nombrecolumna].'" id="campo'.$db_posfield[$nombrecolumna].'" class="Estilo4">';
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
							   
							   $formatocaja=$formatocaja.'<option value="'.$valor.'" ';
							   if ($valor_campo[$nombrecolumna]==$valor) {
									$formatocaja.='selected="selected"';
							   }
							   $formatocaja.='>'.$valor.'</option>';
							}
							$formatocaja=$formatocaja.'</select>';
			                break;		  			  	
     				}
				}
			  
				echo '<td colspan="2" height="29" bgcolor="'.$fondo4.'" class="Estilo4">'.$formatocaja.'</td>';
				echo '</tr>';
				
			}
			
			if ($nombrecolumna=='uniqueid') {
				$view=1;
			}
		}
?>		
        <tr>
            <td>&nbsp;</td>
            <td>&nbsp;</td>
            <td>&nbsp;</td>
        </tr> 	  
        </table>
		</td>
		<td width="40%" align="left" valign="top"><table width="100%" border="0" cellpadding="0" cellspacing="0">
		  <tr>
		    <td width="9%" height="32">&nbsp;</td>
		    <td colspan="5" align="center" bgcolor="<?php echo $fondo2;?>"><span class="Estilo19">INFORMACION DEL DISCADO</span></td>
	      </tr>
		  <tr>
		    <td height="36">&nbsp;</td>
		    <td width="2%" bgcolor="<?php echo $fondo4;?>">&nbsp;</td>
		    <td width="38%" bgcolor="<?php echo $fondo4;?>" style="text-align: right"><span class="Estilo3">Resultado del Discado</span></td>
		    <td width="2%" bgcolor="<?php echo $fondo4;?>"><div align="center">:</div></td>
		    <td width="43%" bgcolor="<?php echo $fondo4;?>"><select name="discado" class="Estilo4" id="discado">
		      <option value="NoContactado">No Contactado</option>
		      <option value="Contactado">Contactado</option>
		      </select></td>
		    <td width="5%" bgcolor="<?php echo $fondo4;?>" style="text-align: left"><img src="imagenes/pregunta.png" width="20" height="20" title="Contactado: indica que usted habl&oacute; con el cliente/No Contactado que no habl&oacute; con el cliente" class="puntero"/></td>
	      </tr>
		  <tr>
		    <td height="50">&nbsp;</td>
		    <td bgcolor="<?php echo $fondo4;?>">&nbsp;</td>
		    <td colspan="3" align="center" valign="bottom" bgcolor="<?php echo $fondo4;?>"><span class="Estilo3" align="Justify">Si desea contactar nuevamente a este cliente, puede agendar (programar) el nuevo llamado.</span></td>
		    <td bgcolor="<?php echo $fondo4;?>">&nbsp;</td>
	      </tr>
		  <tr>
		    <td height="36">&nbsp;</td>
		    <td bgcolor="<?php echo $fondo4;?>">&nbsp;</td>
		    <td bgcolor="<?php echo $fondo4;?>" style="text-align: right"><span class="Estilo3">Tipo de Agenda </span></td>
		    <td bgcolor="<?php echo $fondo4;?>"><span class="Estilo3">
		      <div align="center">:</div>
		      </span></td>
		    <td bgcolor="<?php echo $fondo4;?>"><select name="tipoagenda" id="tipoagenda" class="Estilo4">
		      <option value=""></option>
		      <option value="AGENT">Personal</option>
		      <option value="GROUP">Grupal</option>
		      </select></td>
		    <td bgcolor="<?php echo $fondo4;?>" style="text-align: left"><img src="imagenes/pregunta.png" width="20" height="20" title="Indica qui&eacute;n debe realizar el discado, usted o cualquiera del grupo" class="puntero"/></td>
	      </tr>
		  <tr>
		    <td height="36">&nbsp;</td>
		    <td bgcolor="<?php echo $fondo4;?>">&nbsp;</td>
		    <td bgcolor="<?php echo $fondo4;?>" style="text-align: right"><span class="Estilo3">Agendar Llamado</span></td>
		    <td bgcolor="<?php echo $fondo4;?>"><span class="Estilo3">:</span></td>
		    <td bgcolor="<?php echo $fondo4;?>"><input type="text" name="agenda" class="Estilo4" id="agenda" />
		      <script>
          					$(function() {
								$( "#agenda" ).datetimepicker({lang:'es',
								i18n:{
								  es:{
								   months:[
									'Enero','Febrero','Marzo','Abril','Mayo','Junio','Julio','Agosto','Septiembre','Octubre','Noviembre','Diciembre'],
								   dayOfWeek:["Do", "Lu", "Ma", "Mi","Ju", "Vi", "Sa"]
								  }
								 },
								 format:'Y-m-d H:i',
								 step:15
								 });
							});
							</script></td>
		    <td bgcolor="<?php echo $fondo4;?>" style="text-align: left"><img src="imagenes/pregunta.png" width="20" height="20" title="Fecha en la cual desea llamar nuevamente al cliente." class="puntero"/></td>
	      </tr>
		  <tr>
		    <td height="55">&nbsp;</td>
		    <td bgcolor="<?php echo $fondo4;?>">&nbsp;</td>
		    <td colspan="3" bgcolor="<?php echo $fondo4;?>"><div align="center">
		      <input name="Submit" type="submit" class="Estilo3" value="Guardar Registro" />
		      </div></td>
		    <td bgcolor="<?php echo $fondo4;?>">&nbsp;</td>
	      </tr>
		  <tr>
		    <td>&nbsp;</td>
		    <td colspan="5" bgcolor="<?php echo $fondo2;?>">&nbsp;</td>
	      </tr>

		  <tr>
		    <td>&nbsp;</td>
		    <td colspan="5">&nbsp;</td>
	      </tr>





<?PHP
if (file_exists("../omega/config_gm.php")) {

	$fecha_filtro = date('Y-m-d', strtotime('-4 month'));

	include("./config_sisma.php");

	$texto = "SELECT dnis,fechahora,campana,agente,idagente,idcampana FROM ".$db_report.".outbound ";
	$texto.= " WHERE fecha>='".$fecha_filtro."' ";
	$texto.= " AND (estadodial='COMPLETECALLER' OR estadodial='COMPLETEAGENT') ";
	$texto.= " AND ( ";
	$comma='';

	foreach ($campo_telefono as $x_field => $x_value) {
		if (isset($valor_campo[$x_field])) {
			$y_value=trim($valor_campo[$x_field]);
			if ($y_value!='0' AND $y_value!='') {
				$texto.=$comma."dnis='".$y_value."' ";
			}
		}
		$comma=' OR ';
	}

	$texto.= " ) AND campana like '".$idsite."_%'";
	$texto.= " ORDER BY fechahora desc LIMIT 50 ";
	
	write_log($texto);
	$result2 = mysql_query($texto,$link);
	$items = mysql_num_rows($result2);

	if ($items>0) {
		while($fila2=mysql_fetch_assoc($result2)) {
			$llamados_anteriores[]=$fila2;
		}
	}
	
	mysql_free_result($result2);

//Obtiene datos de los registros de campaña, para obtener comentario Nota

	foreach ($llamados_anteriores as $x_id => $x_fila) {
		$pos = strpos($x_fila['idcampana'], '-');
		if ($pos !== false) {
			$xid_campana[$x_id] = substr($x_fila['idcampana'],0,$pos);
			$xcampanas[$x_fila['idcampana']]=$x_id;
			$xid_registro[$x_id] = substr($x_fila['idcampana'], $pos + 1);
			write_log("ID CAMPANA = ".$xid_campana[$x_id]);
			write_log("ID REGISTRO = ".$xid_registro[$x_id]);
		}
	}
	
	foreach ($xcampanas as $y_idcampana => $y_valor) {
//Busca la columna con comentario ""
		$texto = "SHOW FULL COLUMNS FROM ".$db_report.".tabla_".$xid_campana[$y_valor];
		$texto.= " WHERE Field LIKE 'campo%' ";
		write_log($texto);
		$result2 = mysql_query($texto,$link); 

		while ($fila2 = mysql_fetch_assoc($result2)) {
			write_log("BUSCA COLUMNA COMMENT");
			
			$columna = $fila2['Field'];
			$miArray = explode(';', utf8_encode($fila2['Comment']));
			$comment = $miArray[0];

			if (trim(strtoupper($comment))=='NOTA') {
				write_log("ENCONTRADO ".$comment." EN COLUMNA ".$columna);
				$camponota[$y_valor]=$columna;
			}
		}
		mysql_free_result($result2);
	}

	write_log(print_r($camponota,true));
	
//Busca la NOTA:

	foreach ($xid_campana as $z_pos => $z_campana) {
		write_log("Z_POS ".$z_pos);
		write_log("Z_CAMPANA ".$z_campana);
		$texto = "SELECT ".$camponota[$z_pos]." as znota FROM ".$db_report.".tabla_".$z_campana;
		$texto.= " WHERE id = '".$xid_registro[$z_pos]."' LIMIT 1";
		write_log($texto);
		$result2 = mysql_query($texto,$link); 

		while ($fila2 = mysql_fetch_assoc($result2)) {
			$nota[$z_pos]=$fila2['znota'];
		}
		mysql_free_result($result2);
	}


	mysql_close($link);
}

	if (isset($llamados_anteriores)) {

?>

		  <tr>
		    <td>&nbsp;</td>
		    <td colspan="5">
		<table width="100%" border="1" cellpadding="0" cellspacing="0">
		  <tr>
		    <td height="32" colspan="5" align="center" bgcolor="<?php echo $fondo2;?>"><span class="Estilo19">LLAMADOS ANTERIORES AL NUMERO</span></td>
	      </tr>
		  <tr>
		    <td height="32" align="center" bgcolor="<?php echo $fondo2;?>"><span class="Estilo19">FECHA</span></td>
		    <td height="32" align="center" bgcolor="<?php echo $fondo2;?>"><span class="Estilo19">FONO</span></td>
		    <td height="32" align="center" bgcolor="<?php echo $fondo2;?>"><span class="Estilo19">CAMPA&Ntilde;A</span></td>
		    <td height="32" align="center" bgcolor="<?php echo $fondo2;?>"><span class="Estilo19">NOTA</span></td>
		    <td height="32" align="center" bgcolor="<?php echo $fondo2;?>"><span class="Estilo19">AGENTE</span></td>
	      </tr>

<?PHP
	foreach ($llamados_anteriores as $x_pos => $x_fila) {
		if (!isset($nota[$x_pos])) {
			$nota[$x_pos]='';
		}
		echo '<tr>';
		echo '<td bgcolor="'.$fondo4.'" align="center"><span class="Estilo4">'.$x_fila['fechahora'].'</span></td>';
		echo '<td bgcolor="'.$fondo4.'" align="center"><span class="Estilo4">'.$x_fila['dnis'].'</span></td>';
		echo '<td bgcolor="'.$fondo4.'" align="center"><span class="Estilo4">'.$x_fila['campana'].'</span></td>';
		echo '<td bgcolor="'.$fondo4.'" align="center"><span class="Estilo4">'.$nota[$x_pos].'</span></td>';
		echo '<td bgcolor="'.$fondo4.'" align="center"><span class="Estilo4">'.$x_fila['idagente'].' - '.$x_fila['agente'].'</span></td>';
		echo '</tr>';
	}

?>

		  <tr>
		    <td height="12" colspan="5" bgcolor="<?php echo $fondo2;?>">&nbsp;</td>
	      </tr>
	    </table>
		    </td>
	      </tr>

<?PHP

}
?>
	    </table></td>
	    </tr>
    </table>	
	</form>
	</body>
	</html>