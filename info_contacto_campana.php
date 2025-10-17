<?php
include './functions/testing.php';
include("./config.php");

$outtabla=$_REQUEST['tabla'];
$id_tabla =  substr($outtabla, 6);
$outid=$_REQUEST['registro'];
$outidtabla=$_REQUEST['outidtabla'] ?? $id_tabla; // Recibir outidtabla o usar id_tabla como fallback
$nombre_campana=$_REQUEST['campana'];
$cmp_tipo=$_REQUEST['tipo'];
$id_interacciones_activas=$_REQUEST['id'];
write_log($outtabla.'/'.$id_tabla.'/'.$outid.'/'.$nombre_campana.'/'.$cmp_tipo.'/'.$id_interacciones_activas);

// valido que esté aún en interacciones_activas 
$texto = 'SELECT count(*) cant FROM omega_report.interacciones_activas where id='.$id_interacciones_activas;
$resultado = mysqli_query($link,$texto);
write_log($texto);
$fila = mysqli_fetch_assoc($resultado);
write_log('Cant_Reg='.$fila['cant']);
if ($fila['cant'] < 1) // Si es cero no encontró el registro en interacciones activas
{  	
	$respuesta['estado'] = 2;
	$respuesta['detalle'] = 'El registro no se encuentra disponible para ser actualizado (ID:'.$id_interacciones_activas.')';

	write_log(print_r($respuesta,1));

	header('Content-type: application/json');
	echo json_encode($respuesta);
	write_log('Termino Antes 1:'.date('H:i:s'));  	
	exit;
}

// valido que la campaña esté activa
$texto = 'SELECT state FROM omega_campaign.campaigns where id='.$id_tabla;
$resultado = mysqli_query($link,$texto);
write_log($texto);
$fila = mysqli_fetch_assoc($resultado);
write_log('estado_campaña='.$fila['state']);
if ($fila['state']!= 1) // state==1 la campaña está activa
{  	
	//$respuesta['estado'] = 3;
	$respuesta['detalle'] = 'La campaña '.$nombre_campana.' ya no se encuentra activa, motivo por el cual el registro ha sido eliminado.';

	$texto = "UPDATE omega_campaign.".$outtabla." SET datecontact=now(),agent='".$idagente."',state='campaña detenida',agenda='',tipoagenda='' WHERE id=".$outid;
    $result_1 = mysqli_query($link,$texto); 
    write_log($texto.'/resp:'.$result_1);

    $texto="update omega_report.interacciones_activas set tipo_cola=7 WHERE id=".$id_interacciones_activas;
    $result_2 = mysqli_query($link,$texto);
    write_log($texto.'/resp:'.$result_2);
	
	if (($result_1) && ($result_2))
	   $respuesta['estado'] = 3;
	else
	   $respuesta['estado'] = -1;
	
	write_log(print_r($respuesta,1));

	header('Content-type: application/json');
	echo json_encode($respuesta);
	write_log('Termino Antes 2:'.date('H:i:s'));  	
	exit;  	
}
switch ($cmp_tipo)
{	
	case 'asistido':
		$tipo='';
		$tipo2='';
		$tipo=substr($nombre_campana,0,3);
		if ($tipo=='CB_')
		{	
			$tipo2=' CAMPAÑA CALLBACK';
			$icono='asistido_40px.png';
			$id_tabla =  substr($outtabla, 6); //comienza con tabla_ en la posicion 0
		}
	    else
		{
			$id_tabla =  substr($outtabla, 6); //comienza con tabla_ en la posicion 0
			$texto = "select type from omega_campaign.campaigns where  id=".$id_tabla;
			write_log($texto);
			$resultado = mysqli_query($link,$texto);
			$fila = mysqli_fetch_assoc($resultado);		
			$tipo2=$fila['type'];
			if ($tipo2=='ASISTIDO')
			{	
				$tipo2='CAMPAÑA ASISTIDA';
				$icono='asistido_40px.png';
			}
			else
			{	
				$tipo2='CAMPAÑA CAUTIVA';
				$icono='asistido_40px.png';
			}
			mysqli_free_result($resultado);
		}
		break;
		
	case 'cautivo':	
		$tipo2='CAMPAÑA CAUTIVO LISTA';
		$icono='cautivo_40px.png';
		break;
	
	case 'progresivo':	
		$tipo2='CAMPAÑA PROGRESIVA';
		$icono='cautivo_40px.png';
		break;		
}

if (strpos($nombre_campana,'(')>0)
	$nombre_campana = substr($nombre_campana,0,strpos($nombre_campana,'(')-1);
	
$texto = "SHOW FULL COLUMNS from  ".$db_campaign.".".$outtabla;
$resultado = mysqli_query($link,$texto);
write_log($texto);
$i=0;
while ($fila = mysqli_fetch_assoc($resultado)) 
{
	$db_fieldtabla[$fila['Field']] = $fila['Comment'];
	$db_posfield[$fila['Field']] = $i;
	$i++;
}
mysqli_free_result($resultado);

$texto = "select * from   omega_campaign.".$outtabla." where id=".$outid;
$result = mysqli_query($link, $texto); 
write_log($texto);
while($fila=mysqli_fetch_assoc($result)) 
{
		foreach ($fila as $nombrecampo => $valorcampo) {
			$valor_campo[$nombrecampo] = $valorcampo;
		}
}
mysqli_free_result($result);   

/*
$tipoagenda=$valor_campo['tipoagenda'];
if ($tipoagenda=="agent")
	$tipoagenda='Personal';
else if ($tipoagenda=="group")
	$tipoagenda='Grupal';
		   
$agenda=$valor_campo['agenda'];
*/

//Busca si tiene grabacion CallBack
$texto = "select * from ".$db_report.".cb_recordings where idcampana='".$outidtabla."' and idregistro='".$outid."' limit 1";
$result = mysqli_query($link, $texto); 
while($fila=mysqli_fetch_assoc($result)) {
		$filename = $fila['file'];
}
write_log($texto);
$contacto = $valor_campo['name'];
$intentos = $valor_campo['attempts'];

$resp='';
$resp=$resp.'<table width="90%"> ';

if (isset($filename))
{
	$resp=$resp.'<tr>
	<th height="32" bgcolor="'.$fondo4.'"><div align="right" class="Estilo3">GRABACI&Oacute;N</div></th>
	<th bgcolor="'.$fondo4.'"><div align="center">:</div></th>
	<th bgcolor="'.$fondo4.'">';
    $resp=$resp."<a href=\"javascript:void(0);\" onclick='javascript:wavPlay(\"".$filename."\",\"play".$uniuni."\",\"audio".$uniuni."\");'>";
	$resp=$resp."<audio id='audio".$uniuni."'></audio><div class='playicon' title='GRABACION' id='play".$uniuni."' style='float:left;'>";
	$resp=$resp."<img src='imagenes/blank.gif' alt='pixel' height='16' width='16' border='0'>";              
	$resp=$resp."</div></a>";
	$resp=$resp."&nbsp;<a href='download.php?file=$filename'><img src='imagenes/go-down.gif' width='16' height='16' title='";
	$resp=$resp.'Download';
	$resp=$resp."' class='helpleft'/></a>";
	$resp=$resp.'</th>';
	$resp=$resp.'</tr>';
}

$resp=$resp.'<tr>
    <th width="30px"> 
         <img id="discar_img" style="float:left; margin-left: 5px; margin-top: -2px;" src="imagenes/'.$icono.'" alt="User Avatar" width="30px"/>
	</th>
    <th>
		<h5 class="Estilo8">
    		<strong id="nombre_campana">&nbsp;&nbsp;'.mb_strtoupper($nombre_campana, 'UTF-8').'</strong>
    	</h5>	  
	</th>
    <th width="25px">
	<img id="discados_contacto" style="float:right;margin-top:13px;display:none;cursor:pointer;" src="imagenes/discados_contacto.png" data-toggle="modal" data-target="#modal_mostrar_info" alt="User Avatar"  width="25px"/>
	</th>
  </tr>';
$resp=$resp.'<tr><th colspan="3"><div class="Estilo85" style="margin-left: 5px; float:left;">'.$tipo2.' (ID '.$id_tabla.'_'.$outid.')'.'</div></th></tr>';
$resp=$resp.'<tr><th colspan="3">&nbsp;</th></tr>';
$resp=$resp.'<tr><th colspan="3">&nbsp;</th></tr>';
$resp=$resp.'<tr>
<th colspan="3">
<div style="overflow-x:hidden; overflow-y:initial;height:370px;">
<table class="table table-borderless">';
$bgcolor=$fondo4;
$view=0;
$alto=15;
$valores='';	    
$outpopup=0;
foreach ($db_fieldtabla as $nombrecolumna => $comentariocolumna) 
{
	       write_log('1-'.$nombrecolumna.'>>'.$db_fieldtabla[$nombrecolumna].'>>'.$db_posfield[$nombrecolumna]);  
			//if ($view) 
	        if (substr($nombrecolumna,0,5)=='campo')
			{
			    $miArray = explode(';', $db_fieldtabla[$nombrecolumna]);		    
			    $nombre = mb_strtoupper($miArray[0],'utf-8'); //strtoupper($miArray[0]);
				write_log('2- campo'.$db_posfield[$nombrecolumna]);
		        $tipo = $miArray[1];
			    $format = $miArray[2];
			    write_log('valor_campo:'.$valor_campo[$nombrecolumna]);
				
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
				
				$resp=$resp.'<tr>';
				$resp=$resp.'<th height="25" width="2px" bgcolor="'.$fondo4.'" class="Estilo3"><div align="right">'.$nombre.'  </div></th>';
				$resp=$resp.'<th bgcolor="'.$fondo4.'" width="2px">&nbsp;</th>';				
				
				if ($tipo=='mi') 
				{
				  switch ($format) {
						case 'a':    //audio
						    $formatocaja='<audio id="audio" controls><source src="download3.php?file='.$valor_campo[$nombrecolumna].'"/></audio>';
          					break;	
					  default:
				  			$formatocaja='<input name="campo'.$db_posfield[$nombrecolumna].'" id="campo'.$db_posfield[$nombrecolumna].'" type="hidden" value="'.$valor_campo[$nombrecolumna].'" class="Estilo4"/>'.$valor_campo[$nombrecolumna];		  
				  }
			    } else {
				    $alto=15;
					$valores=$valores.';'.'campo'.$db_posfield[$nombrecolumna].','.$nombre;
		  			switch ($format) {
        				case 't':   //texto
          					$formatocaja='<input name="campo'.$db_posfield[$nombrecolumna].'" type="text" class="Estilo4" id="campo'.$db_posfield[$nombrecolumna].'" value="'.$valor_campo[$nombrecolumna].'" size="56" maxlength="200" />';
          					break;
        				case 'n':
          					$formatocaja='<input name="campo'.$db_posfield[$nombrecolumna].'" type="number" step="any" class="Estilo4" id="campo'.$db_posfield[$nombrecolumna].'" value="'.$valor_campo[$nombrecolumna].'"/>';
          					break;
        				case 'f':
          					$formatocaja='<input type="date" id="campo'.$db_posfield[$nombrecolumna].'" name="campo'.$db_posfield[$nombrecolumna].'" value="'.$valor_campo[$nombrecolumna].'" class="Estilo4">';
          					break;		  
        				case 'fh':
							$formatocaja='<input type="datetime-local" id="campo'.$db_posfield[$nombrecolumna].'" name="campo'.$db_posfield[$nombrecolumna].'" value="'.$valor_campo[$nombrecolumna].'" class="Estilo4">';
          					break;		  
        				case 'c':
						    $formatocaja='<textarea  id="campo'.$db_posfield[$nombrecolumna].'" name="campo'.$db_posfield[$nombrecolumna].'" rows="5" cols="50"  class="Estilo4">'.$valor_campo[$nombrecolumna].'</textarea>';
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
							   $valor = mb_strtoupper($lArray[$i],'utf-8'); //strtoupper($lArray[$i]);
							  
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
			  
				$resp=$resp.'<th height="29" bgcolor="'.$fondo4.'" class="Estilo4"><div align="left">'.$formatocaja.'</div></th>';
				$resp=$resp.'</tr>';			
			}
			
	        /*
			if ($nombrecolumna=='uniqueid') {
				$view=1;
			}
			*/
		}
$valores=substr($valores,1);
$resp .= '</table></div><input name="valores" id="valores" type="hidden" value="'.$valores.'" class="Estilo3"/></th></tr></table>';
//write_log($resp);

$respuesta['estado'] = 1;
$respuesta['texto'] = $resp;

write_log(print_r($respuesta,1));
header('Content-type: application/json');
echo json_encode($respuesta);
write_log('Termino:'.date('H:i:s'));  							 								   
?>
