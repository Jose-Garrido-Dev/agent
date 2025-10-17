<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<?PHP header("Content-type: text/html; charset=ISO-8859-1"); ?>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" />
<title>AGENTE OMEGA</title>
<?php
include("./user_status.php"); 
include './functions/testing.php';
$pagina='REALIZA LLAMADO DE SALIDA'; 
include("./fuentes.php");
include("./encabezado2.php");
$sEjecutivo = $_SESSION['nombre'];
$idagente = $_SESSION['idagente'];
$sAnexo = $_SESSION['anexo'];

$outid  = $_REQUEST['idreg'];
$outidtabla = $_REQUEST['idtabla'];
$outtabla ='tabla_'.$outidtabla;
$sismavar_encode='';
$busqueda_encode='';

if (isset($_REQUEST['sismavar'])) {
	$sismavar_encode=$_REQUEST['sismavar'];
}

if (isset($_REQUEST['busqueda'])) {
	$busqueda_encode=$_REQUEST['busqueda'];
}

$id_random=date("Ymdhis").rand(1,1000000).rand(1,1000000);
$uniuni=rand(1,100).rand(1,100);

write_log("ID RANDOM :".$id_random);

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
function discar(exten){
	var parametros = {
		"exten" : exten,
		"outid" : "<?php echo $outid;?>",
		"outidtabla" : "<?php echo $outidtabla;?>",
		"outtabla" : "<?php echo $outtabla;?>",
		"id_random" : "<?php echo $id_random;?>"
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

function wavPlay(file,iconid,audioid) {
	if ( document.getElementById(iconid).classList.contains('playicon') ) {
		document.getElementById(iconid).classList.remove('playicon');
		document.getElementById(iconid).classList.add('pauseicon');
		var aud = document.getElementById(audioid); 
		aud.src = 'download2.php?file='+file;
		aud.play();
	} else {
		document.getElementById(iconid).classList.remove('pauseicon');
		document.getElementById(iconid).classList.add('playicon');
		var aud = document.getElementById(audioid); 
		aud.src = '';
		aud.pause();
	}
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

	if (isset($iacc) and $iacc=='1') {
		include("./iacc/config_iacc.php");
	}

	$texto = "SELECT name,site FROM omega_campaign.campaigns where id=".$outidtabla;
	write_log($texto);
	
	$result = mysqli_query($link, $texto);
	$fila = mysqli_fetch_assoc($result);
	$outnamecampaign = $fila["name"]; 
	$outsite = $fila["site"]; 
	write_log(print_r($fila,true));

	$aux = substr($outnamecampaign,0,3);
	if (strtoupper($aux)==strtoupper("CB_")) // si la campa�a es de callback comienza con CB_
	{
		$nombre2 = substr($outnamecampaign,3);
		$pos = strpos($nombre2,'_'); 
		if ($pos) { // verifico si el nombre esta formado por IDSITE_CAMPANA
			$nombre2 = 'CB_'.substr($nombre2,$pos+1); // le saco el ID de Site y muestro solo el nombre
		} else {
			$nombre2=$outnamecampaign;  
		}
	} else {
		$pos = strpos($outnamecampaign,'_'); 
		if ($pos) {
			$nombre2 = substr($outnamecampaign,$pos+1);
		} else {
			$nombre2 = $outnamecampaign;
		}
	}
	mysqli_free_result($result);
	
    //Reserva registro - Estado "enproceso"
	$texto = "UPDATE  ".$db_campaign.".".$outtabla." SET datecontact=now(),agent='".$idagente."',state='enproceso' WHERE id=".$outid." AND (state='nocontactado' or state='reagendado') ";
	write_log($texto);
	$result = mysqli_query($link,$texto); 
    
    	
	$texto = "SHOW FULL COLUMNS from  ".$db_campaign.".".$outtabla;
	$resultado = mysqli_query($link,$texto);
	write_log($texto);
	$i=0;
	while ($fila = mysqli_fetch_assoc($resultado)) {
		$db_fieldtabla[$fila['Field']] = $fila['Comment'];
		$db_posfield[$fila['Field']] = $i;
		$i++;
	}
	mysqli_free_result($resultado);
	
	
   $texto = "select * from   omega_campaign.".$outtabla." where id=".$outid;
  
   $result = mysqli_query($link, $texto); 
	write_log($texto);
   while($fila=mysqli_fetch_assoc($result)) {
		foreach ($fila as $nombrecampo => $valorcampo) {
			$valor_campo[$nombrecampo] = $valorcampo;
		}
   }
	   

//Busca si tiene grabacion CallBack
   $texto = "select * from ".$db_report.".cb_recordings where idcampana='".$outidtabla."' and idregistro='".$outid."' limit 1";
   $result = mysqli_query($link, $texto); 
   while($fila=mysqli_fetch_assoc($result)) {
		$filename = $fila['file'];
   }
	write_log($texto);


/*
	$outidvm='';
	if ($outidtabla=='13') { //Ventas Materia HDI
		$nombreagente= strtoupper($_SESSION['nombre']);

		$outtablavm  = 'llamados_salida_rut';
		$textovm = "INSERT INTO  ".$db_report.".".$outtablavm." (`fecha`, `hora`, `ejecutivo`, `idejecutivo`, `estado`, `estadodial`,`rut_cliente`,`telefono`,`nombre_cliente`) VALUES (CURDATE(), CURTIME(), '".$nombreagente."', '".$idagente."', 'No Contactado', 'No Discado','".$valor_campo['campo1']."','".$valor_campo['fono']."','".$valor_campo['name']."')";
		write_log($texto);

		$result = mysqli_query($link, $textovm); 
		$outidvm  = mysqli_insert_id();
	}
*/


	   $outfono=$valor_campo['fono'];

	   mysqli_free_result($result);   
		mysqli_close($link);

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
				<input name="id_random" id="id_random" type="hidden" value ="<?php echo $id_random; ?>" />
				<input name="sismavar" id="sismavar" type="hidden" value ="<?php echo $sismavar_encode; ?>" />
				<input name="busqueda" id="busqueda" type="hidden" value ="<?php echo $busqueda_encode; ?>" />
            </span></td>
          </tr>
          <tr>
            <td height="32" bgcolor="<?php echo $fondo4;?>"><div align="right" class="Estilo3">Intentos de Discado  </div></td>
            <td bgcolor="<?php echo $fondo4;?>"><div align="center">:</div></td>
            <td bgcolor="<?php echo $fondo4;?>"><span class="Estilo4"><?PHP echo $valor_campo['attempts']; ?></span></td>
          </tr>

<?PHP
	if (isset($filename)) {

	echo '<tr>';
	echo '<td height="32" bgcolor="'.$fondo4.'"><div align="right" class="Estilo3">GRABACI&Oacute;N</div></td>';
	echo '<td bgcolor="'.$fondo4.'"><div align="center">:</div></td>';
	echo '<td bgcolor="'.$fondo4.'">';

	echo "<a href=\"javascript:void(0);\" onclick='javascript:wavPlay(\"".$filename."\",\"play".$uniuni."\",\"audio".$uniuni."\");'>";
	echo "<audio id='audio".$uniuni."'></audio><div class='playicon' title='GRABACION' id='play".$uniuni."' style='float:left;'>";
	echo "<img src='imagenes/blank.gif' alt='pixel' height='16' width='16' border='0'>";              
	echo "</div></a>";

	echo "&nbsp;<a href='download.php?file=$filename'><img src='imagenes/go-down.gif' width='16' height='16' title='";
	echo 'Download';
	echo "' class='helpleft'/></a>";

	echo '</td>';
	echo '</tr>';

	}
?>
          <tr>
            <td height="32" bgcolor="<?php echo $fondo4;?>"><div align="right" class="Estilo3">Numero de Telefono</div></td>
            <td bgcolor="<?php echo $fondo4;?>"><div align="center" class="Estilo3">:</div></td>
            <td bgcolor="<?php echo $fondo4;?>">
             <table width="100%" border="0" cellpadding="0" cellspacing="0">
              <tr>
                <td width="35%" height="100%"><input name="fono" type="text" class="Estilo4" id="fono" value="<?php echo $outfono;?>" size="20" maxlength="20" /></td>
                <td width="65%" align="left"><span class="Estilo4"><img src="imagenes/telefono.png" style="cursor: pointer;" width="30" height="30" border="0" onClick="discar($('#fono').val())"/></span></td>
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
	    
	    $outpopup=0;
		foreach ($db_fieldtabla as $nombrecolumna => $comentariocolumna) {
			if ($view) {
			    $miArray = explode(';', $db_fieldtabla[$nombrecolumna]);		    
			    $nombre = strtoupper($miArray[0]);
		        $tipo = $miArray[1];
			    $format = $miArray[2];
			    
			    if ($iacc==1 and strtoupper($nombre)=='ACA' and $valor_campo[$nombrecolumna]!='' and $outpopup==0) {
					$outpopup=1;
					if ($outsite==4) {
						echo '<script language="javascript">';
						echo 'window.open("http://delphos.uniacc.cl/modulos/academico/gestion/DetalleAlumnoAdministrativo.asp?aca='.$valor_campo[$nombrecolumna].'");';
						echo 'window.open("iacc/popup_gest_fin.php?aca='.$valor_campo[$nombrecolumna].'");';
						echo '</script>';
					} else {
						echo '<script language="javascript">';
						echo 'window.open("http://delphos.uniacc.cl/modulos/academico/gestion/DetalleAlumnoAcademico.asp?aca='.$valor_campo[$nombrecolumna].'");';
						echo 'window.open("iacc/popup_dae.php?aca='.$valor_campo[$nombrecolumna].'");';
						echo '</script>';
					}
				}
				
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

        				case 'iaccgf':
          					$formatocaja='<select name="campo'.$db_posfield[$nombrecolumna].'" id="campo'.$db_posfield[$nombrecolumna].'" class="Estilo4">';

							foreach ($iaccgf as $iacc_key => $iacc_val) {
								$formatocaja=$formatocaja.'<option value="'.$iacc_val.'" ';
								if ($valor_campo[$nombrecolumna]==$iacc_val) {
									$formatocaja.='selected="selected"';
								}
								$formatocaja.='>'.$iacc_val.'</option>';
							}

							$formatocaja=$formatocaja.'</select>';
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
		      <option value="Contactado">Contactado</option>
		      <option value="NoContactado">No Contactado</option>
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
	    </table></td>
	  </tr>	  	  
    </table>	
	</form>
	</body>
	</html>