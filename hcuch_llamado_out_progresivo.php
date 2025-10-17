<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" />
<title>AGENTE OMEGA</title>


<?php
include("./user_status.php"); 
include './functions/testing.php';
$pagina='REALIZA LLAMADO DE SALIDA'; 
include("./encabezado.php");
include("./fuentes.php");
$sEjecutivo = $_SESSION['nombre'];
$idagente = $_SESSION['idagente'];
$sAnexo = $_SESSION['anexo'];
$outid  = $_REQUEST['idreg'];
$outidtabla = $_REQUEST['idcamp'];
$outtabla ='tabla_'.$outidtabla;
$callid = $_REQUEST['callid'];
$idsite = $_GET['idsite'];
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
		"idregistro" : idregistro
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
   
    include("./new_config_sisma.php");
		$query = "SELECT name FROM {$db_campaign}.campaigns WHERE id=".$outidtabla;
		write_log($query);
		$result = mysqli_query($link,$query);
		$row = mysqli_fetch_array($result);
		$outnamecampaign = $row["0"]; 
		write_log($outnamecampaign);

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
    //Reserva registro - Estado "enproceso"
	/*
	$texto = "UPDATE  ".$db_report.".".$outtabla." SET datecontact=now(),agent='".$idagente."',state='enproceso' WHERE id=".$outid." AND (state='nocontactado' or state='reagendado') ";
	write_log($texto);
	$result = mysql_query($texto,$link); 
    */
    	
		$query = "SHOW FULL COLUMNS FROM {$db_campaign}.{$outtabla}";
		$result = mysqli_query($link,$query);
		$i=0;
		while ($row = mysqli_fetch_assoc($result)) {
	
			$db_fieldtabla[$row['Field']] = $row['Comment'];
			$db_posfield[$row['Field']] = $i;
			$i++;
		}
		
		write_log(print_r($db_fieldtabla,1));

		//HCUCH SUBESP
		$query="SELECT id_subesp, nombre_subesp,nombre_web FROM {$db_campaign}.hcuch_subesp";
		
		$result = mysqli_query($link,$query);
		while ($row=mysqli_fetch_assoc($result)) {
			$subesp[] = $row;
		}
		

		$query = "SELECT * FROM {$db_campaign}.{$outtabla} WHERE id={$outid}";
		write_log($query);
	   	$result = mysqli_query($link,$query); 
	   	while($row=mysqli_fetch_assoc($result)) {
			
			foreach ($row as $nombrecampo => $valorcampo) {
				//formato campo fecha hcuch -- temporal*
			
				$valor_campo[$nombrecampo] = $valorcampo;
			
					
			}
	   	}
	    $outfono=$valor_campo['fono'];


			$tipoagenda=$valor_campo['tipoagenda'];
		    if ($tipoagenda=="agent")
				$tipoagenda='Personal';
		    if ($tipoagenda=="group")
				$tipoagenda='Grupal';
		   
			$agenda=$valor_campo['agenda'];
			?>
    <form action="hcuch_guardarsalida_out_progresivo.php" method="post">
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
                <input name="callid" type="hidden" value ="<?php echo $callid; ?>" />
                <input name="outid" type="hidden" value ="<?php echo $outid; ?>" />
                <input name="outidtabla" type="hidden" value ="<?php echo $outidtabla; ?>" />
                <input name="outtabla" type="hidden" value ="<?php echo $outtabla; ?>" />
                <input name="outnamecampaign" type="hidden" value ="<?php echo $outnamecampaign; ?>" />
				<input name="idsite" type="hidden" value ="<?php echo $idsite; ?>" />
				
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
            <td bgcolor="<?php echo $fondo4;?>"><span class="Estilo4"><?php echo $outfono;?></span></td>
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
		
		write_log(print_r($db_fieldtabla,1));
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
					//Solo HCUCH
						if($nombrecolumna == 'campo2'){
							if($valor_campo[$nombrecolumna] == '1'){
								$formatocaja='<input name="campo'.$db_posfield[$nombrecolumna].'" type="hidden" value="'.$valor_campo[$nombrecolumna].'" class="Estilo4"/>'.$valor_campo[$nombrecolumna].'(HOSPITAL CLÍNICO UNIVERSIDAD DE CHILE)';

							}else {
								$formatocaja='<input name="campo'.$db_posfield[$nombrecolumna].'" type="hidden" value="'.$valor_campo[$nombrecolumna].'" class="Estilo4"/>'.$valor_campo[$nombrecolumna].'(CLÍNICA QUÍLIN)';

							}

						}else if ($nombrecolumna == 'campo3'){

							foreach ($subesp as $esp) {
								if($esp['id_subesp'] == $valor_campo[$nombrecolumna]){
									$formatocaja='<input name="campo'.$db_posfield[$nombrecolumna].'" type="hidden" value="'.$valor_campo[$nombrecolumna].'" class="Estilo4"/>'.$valor_campo[$nombrecolumna].' ('.utf8_encode($esp['nombre_web']).')';
								}
							}


						}else {
							if($format == 'f'){
								//Hcuch Formato Hora
								write_log('Formato Fecha');
								$valor_campo[$nombrecolumna] = date("d/m/Y", strtotime($valor_campo[$nombrecolumna]));
								$formatocaja='<input name="campo'.$db_posfield[$nombrecolumna].'" type="hidden" value="'.$valor_campo[$nombrecolumna].'" class="Estilo4"/>'.$valor_campo[$nombrecolumna];

							}else {
								$formatocaja='<input name="campo'.$db_posfield[$nombrecolumna].'" type="hidden" value="'.$valor_campo[$nombrecolumna].'" class="Estilo4"/>'.$valor_campo[$nombrecolumna];
							}

						}
				
				} else {
                    $alto=15;
                   
          if ($format != '') {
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
                            $lArray = explode(',', $format);
                            $cant = count($lArray);
                            for ($i=0;$i < $cant;$i++) {
                                $valor = strtoupper($lArray[$i]);
                              
                                if ($i==0) {
                                    $valor=substr($valor, 2);
                                }
                                
                                if ($i==($cant-1)) {
                                    $largo = strlen($valor)-1;
                                    $valor=substr($valor, 0, $largo);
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
                }
			  
				echo '<td colspan="2" height="29" bgcolor="'.$fondo4.'" class="Estilo4">'.$formatocaja.'</td>';
				echo '</tr>';
				
			}
			
			if ($nombrecolumna=='smsrespuesta') {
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
		    <td width="43%" bgcolor="<?php echo $fondo4;?>"><select select style="width:110px;" name="discado" class="Estilo4" id="discado">
		     
		      <option value="contactado" selected>Contactado</option>
		      <option value="nocontactado">No Contactado</option>
		      </select></td>
		    <td width="5%" bgcolor="<?php echo $fondo4;?>" style="text-align: left"><img src="imagenes/pregunta.png" width="20" height="20" title="Contactado: indica que usted habl&oacute; con el cliente/No Contactado que no habl&oacute; con el cliente" class="puntero"/></td>
	      
		  </tr>
		  <tr>
		    <td height="36">&nbsp;</td>
		    <td width="2%" bgcolor="<?php echo $fondo4;?>">&nbsp;</td>
		    <td width="38%" bgcolor="<?php echo $fondo4;?>" style="text-align: right"><span class="Estilo3">Respuesta Cita</span></td>
		    <td width="2%" bgcolor="<?php echo $fondo4;?>"><div align="center">:</div></td>
		    <td width="43%" bgcolor="<?php echo $fondo4;?>"><select style="width:110px;" name="cita" class="Estilo4" id="cita">
			  <option value=""></option>
		      <option value="confirma">Confirma</option>
			  <option value="cancela">Cancela</option>
			  <option value="reagenda">Reagenda</option>
		      </select></td>
		    <td width="5%" bgcolor="<?php echo $fondo4;?>" style="text-align: left"><img src="imagenes/pregunta.png" width="20" height="20" title="Respuesta Cita: indica si la cita fue Cancelada o Confirmada por el paciente" class="puntero"/></td>
	      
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
