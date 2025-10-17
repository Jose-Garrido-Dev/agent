<?php
session_name('omegacrm');
session_start();
include($_SERVER['DOCUMENT_ROOT']."/config_omega.php");
include './functions/testing.php';

write_log('');
write_log('Inicio:'.date('H:i:s'));
$ringing=0;
$interacciones = array();
$id_agente=$_REQUEST['idagente'];
$seleccion=$_REQUEST['seleccion'];	

// variables globales
$nombres = ''; $nombre_apellido = ''; $apellidos = ''; $telefono = ''; $correo = ''; $celular = ''; $idcliente = '';
$motivo=''; $submotivo='';$comentario='';

if ($seleccion == '3') // obtiene las interacciones que el ejecutivo está trabajando para cargarlas por primera vez en la página ATENCIONES
	$consulta_activos = "SELECT * FROM omega_report.interacciones_activas WHERE id_agente='{$id_agente}' and (estado2=3 or estado2=5) order by hora_fecha asc";
else   
//Ya se encuentra en la página ATENCIONES, así que va agregando las interacciones que le han sido asignadas al ejecutivo
//	$consulta_activos = "SELECT * FROM omega_report.interacciones_activas WHERE id_agente='{$id_agente}' and ((tipo_cola=1 and (estado='Ringing' or estado='Ring') and estado2=2) or (tipo_cola=1 and estado='Up' and estado2=2) or (tipo_cola>1 and tipo_cola<7 and (estado2<>3 and estado2<>5)) or (tipo_cola=8 and estado2=2) or (tipo_cola=7 and estado2 < 4) or (tipo_cola=10 and estado2=2)) order by hora_fecha asc";
	
$consulta_activos = "SELECT * FROM omega_report.interacciones_activas WHERE id_agente='{$id_agente}' and ((tipo_cola=1 and (estado='Ringing' or estado='Ring') and estado2=2) or (tipo_cola=1 and estado='Up' and estado2=2) or (tipo_cola=2 and (estado2<>3 and estado2<>5)) or (tipo_cola>2 and tipo_cola<=5) or (tipo_cola>9 and tipo_cola<12) or (tipo_cola=8 and estado2=2) or (tipo_cola=7 and estado2 < 4) ) order by hora_fecha asc";

$result_activos = mysqli_query($link, $consulta_activos);
//if (mysqli_num_rows($result_activos) > 0 )
//{	
//	write_log('');
write_log("Query:".$consulta_activos."/Cant=". mysqli_num_rows($result_activos));	
//

while($fila_activos = mysqli_fetch_array($result_activos)): 
 		$icono='';$motivo=''; $submotivo='';$comentario=''; $tipo_cola='';$id_gestion='';$tipo_llamado=''; $imagen='';$ani='';$origen='';$destinatario='';$uniqueid='';
		$nombres = ''; $nombre_apellido = ''; $apellidos = ''; $telefono = ''; $correo = ''; $celular = ''; $idcliente = '';$ejecutar='';

		$id_interaccion=$fila_activos['id'];
 	    $tipo_cola = $fila_activos['tipo_cola'];
        $id_gestion = $fila_activos['id_gestion'];
		$estado = $fila_activos['estado'];
		$estado2 =	$fila_activos['estado2'];
		$ani=$fila_activos['origen'];
        $id_cola=$fila_activos['id_cola'];
        $origen=$fila_activos['origen'];
		$idcliente = $fila_activos['id_cliente'];
        $uniqueid = $fila_activos['uniqueid'];
        $tipo_asignacion = '0';
		write_log("ID(".$id_interaccion."),Estado2(".$estado2."),Estado(".$estado."),Tipo_Cola(".$tipo_cola."),IdCola(".$id_cola."),IdCliente(".$idcliente."),Origen(".$origen."),IdGestion(".$id_gestion.")");

	    switch ($tipo_cola) 
		{
			// ************************ INBOUND *************************************************************	
			case 1: 
				if (trim($id_gestion) != trim(''))
				{
					if (($estado != 'Ringing') && ($estado != 'Ring'))
					{	
						//obtiene_info_cliente($idcliente,$tipo_cola,$origen,$id_cola,$id_gestion);				
						$icono='fono_40px';
						if ($id_cola == '0') // llamado entró desde una cola y fue transferido al ejecutivo
						{
							 $ani=$origen; // piso el ANI del cliente con el anexo del ejecutivo que me está transfiriendo el llamado
							 $nombre_apellido='TRANSFERENCIA COLA';  
						}
					   	else
							$nombre_apellido= substr($fila_activos['nombre_cola'], strpos($fila_activos['nombre_cola'],'_')+1); //$fila_activos['nombre_cola'];
					
						$ejecutar="inbound_click_2('".$id_interaccion."')";	
						$mostrar=1;
						$tipo_llamado='entrada';
					}
				}
				else  // llamado de anexo a anexo
				{	
					    $icono='asistido_40px_2';
					    $tipo_asignacion = $fila_activos['tipo_asignacion'];
					
					    if ($tipo_asignacion==1)
						{ 
						  exit(); 
						}
					    
						if ($fila_activos['origen']=='')
						{	 
							  $ani=$fila_activos['destinatario'];
							  $nombre_apellido='LLAMADO DE SALIDA'; 
							  $tipo_llamado='salida';
						} 
						else
						{
							  $ani=$origen;
							  $nombre_apellido='LLAMADO DE ENTRADA';  
							  $query="SELECT IF((select count(*) as cant from sisma.queue_member_table where state_interface='SIP/4921')>0,(select nombre from sisma.agentes 
	where idagente=(select membername from sisma.queue_member_table where state_interface='SIP/4921' limit 1)), (select sismaname from sisma.sipfriends where name='4921')) as nombre;";
							   $tipo_llamado='entrada';

						}	
						$ejecutar="anexo_click('".$ani."','".$nombre_apellido."','".$id_interaccion."')";	
					    $mostrar=1; 
				}
				break;		
				
			// ************************ CCS ******************************************************************	
			case 2: 	
				$icono='mail_40px';
			 	$ejecutar="inbound_click_2('".$id_interaccion."')";
				
				// Obtener información del email incluyendo estado de lectura
				$texto_email = "SELECT correo_subject, correo_from, leido, es_respuesta, correoid_padre FROM sismareport.email_inbound WHERE id = '{$id_gestion}'";
				$result_email = mysqli_query($link, $texto_email);
				$email_leido = 1; // Por defecto asumimos que está leído
				$correo_subject = '';
				$correo_from = '';
				$es_respuesta = 0;
				$correoid_padre = null;
				
				if ($fila_email = mysqli_fetch_assoc($result_email)) {
					$email_leido = $fila_email['leido'];
					$correo_subject = $fila_email['correo_subject'];
					$correo_from = $fila_email['correo_from'];
					$es_respuesta = $fila_email['es_respuesta'];
					$correoid_padre = $fila_email['correoid_padre'];
				}
				mysqli_free_result($result_email);
				
				write_log("Email ID: {$id_gestion}, Leído: {$email_leido}, Subject: {$correo_subject}, Es Respuesta: {$es_respuesta}");
			     
				$nombre_apellido = $correo_from ? $correo_from : $ani;
				$ani=$fila_activos['nombre_cola'];
				$mostrar=1;
				break;
				
			// ************************ CHAT ******************************************************************	
			case 3: 
				$icono='chat_40px';
				
				$ejecutar="inbound_click_2('".$id_interaccion."')";
				$mostrar=1;  
				$ani = $fila_activos['nombre_cola'];
				
				$texto  = "SELECT COUNT(*) AS cantidad FROM omega_report.chat_message WHERE estado_mensaje=0 AND uniqueid='{$uniqueid}'";
				$result = mysqli_query($link,$texto);
				$row    = mysqli_fetch_assoc($result);
				$cant_msjes = $row['cantidad'];		
				write_log($texto.'/cant='.$cant_msjes);
				break;
				
			// ************************ WHATSAPP *********************************************************		
			case 4: // whatsapp
				$icono='ws_40px';
			    $ejecutar="inbound_click_2('".$id_interaccion."')";
				$mostrar=1;  
				$ani = $fila_activos['nombre_cola'];
				
				$texto  = "SELECT COUNT(*) AS cantidad FROM omega_report.ws_message WHERE estado_mensaje=0 AND tipo=1 AND uniqueid='{$uniqueid}'";
				$result = mysqli_query($link,$texto);
				$row    = mysqli_fetch_assoc($result);
				$cant_msjes = $row['cantidad'];		
				write_log($texto.'/cant='.$cant_msjes);				
				break;					
				
			// ************************  CAMPAÑAS *********************************************************	
			case 5: // outbound asistido
			case 8: // outbound progresivo	
			case 6: // outbound cautivo
				       if ( (($estado != 'Up') && ($tipo_cola == 8)) && (($estado != 'O_Hangup') && ($tipo_cola == 8)) )
					   {
						 break;  
					   }
					   $campana=$fila_activos['nombre_cola'];
					   $id_inter_activas=$fila_activos['id'];
					   $id_sitio=$fila_activos['idsitio'];

					   $tabla='tabla_'.$fila_activos['id_cola'];
					   $reg=$id_gestion;
					   $fono=$fila_activos['origen'];
					   $contacto=$fila_activos['nombre_cliente'];
					   $contacto = strtoupper($contacto);
				       $intentos = $fila_activos['fallo_atender'];  
					   
				       switch ($tipo_cola) 
					   {
							case 5:  // campaña asistida
								     $icono='asistido_40px';

									 if (substr($campana,0,3) == 'CB_')
											$tipo_camp=$campana.' (CALLBACK)';
									 else
									 {	
										$textox = "select type from omega_campaign.campaigns where  id=".$fila_activos['id_cola'];
										$resulta2 = mysqli_query($link,$textox);
										$filax = mysqli_fetch_assoc($resulta2);		
										$tipox=$filax['type'];
										if ($tipox=='ASISTIDO')
										   $tipo_camp=$campana;
										else
										   $tipo_camp=$campana;		
									    mysqli_free_result($resulta2);
									 }
									 $ejecutar="asistido_click('".$campana."','".$tabla."','".$reg."','".$fono."','".$id_inter_activas."','".$id_sitio."','".$contacto."','".$intentos."','".$uniqueid."')";
							   		 
							   		 $mostrar=1;
									 break;
							   
							case 6: // campaña cautivo lista
									 $icono='cautivo_40px';
									 $tipo_camp=$campana.' (LISTA)';
									 $ejecutar="cautivo_click('".$campana."','".$tabla."','".$reg."','".$fono."','".$id_inter_activas."','".$id_sitio."','".$contacto."','".$intentos."','".$uniqueid."')";								          
						  			 
							         $mostrar=1;
								     break;
							   
							case 8: // outbound progresivo
									 $icono='cautivo_40px';
									 $tipo_camp=$campana;
									 $ejecutar="progresivo_click('".$campana."','".$tabla."','".$reg."','".$fono."','".$id_inter_activas."','".$id_sitio."','".$contacto."','".$intentos."','".$fila_activos['uniqueid']."')";								          
						  
							         $mostrar=1; 
								     break;
					   }

					   $nombre_apellido = $tipo_camp;								
					   break;   	
			case 7: // eliminar inbound - llamado terminado
					   $icono='';
				       $mostrar=1; 
				       break; 
			case 9: // lo uso para el llamado de salida asistido, el tipo de cola es 1 pero lo cambio a 9 para que no levante popup
				       $mostrar=1;  
				       break;
			// ************************ FACEBOOK *********************************************************		
			case 10: 
				$icono='fb_40px';
			    $ejecutar="inbound_click_2('".$id_interaccion."')";
				$mostrar=1;  
				$ani = $fila_activos['nombre_cola'];
				
				$texto  = "SELECT COUNT(*) AS cantidad FROM omega_report.fb_message WHERE estado_mensaje=0 AND uniqueid='{$uniqueid}'";
				$result = mysqli_query($link,$texto);
				$row    = mysqli_fetch_assoc($result);
				$cant_msjes = $row['cantidad'];		
				write_log($texto.'/cant='.$cant_msjes);				
				break;		
			// ************************ INSTAGRAM *********************************************************		
			case 11: 
				$icono='fb_40px';
			    $ejecutar="inbound_click_2('".$id_interaccion."')";
				//$mostrar=1;  
				$ani = $fila_activos['nombre_cola'];
				
				$texto  = "SELECT COUNT(*) AS cantidad FROM omega_report.ig_message WHERE estado_mensaje=0 AND uniqueid='{$uniqueid}'";
				$result = mysqli_query($link,$texto);
				$row    = mysqli_fetch_assoc($result);
				$cant_msjes = $row['cantidad'];		
				write_log($texto.'/cant='.$cant_msjes);				
				break;						
		}	

		/* REVISAR CUANDO PASE A PRODUCCION EL CHAT 	
		if ($fila_activos['tipo_cola'] == "3") 
		{
			echo " <span width='20px'  style='margin-top:-18px;float:right; background: #84C50D;' class='badge badge-pill badge-danger Estilo33'></span>";
		
			$texto_count1 = "SELECT estado_cliente FROM omega_report.chats WHERE `uniqueid` = '" .$fila_activos['uniqueid']."'";
			$result_count1 = mysqli_query($link, $texto_count1);

			$fila_count1 = mysqli_fetch_array($result_count1);

			if ($fila_count1['estado_cliente'] == 1) 
			{
				echo " <span width='20px'  style='margin-top:-17px;float:right;margin-right:50px; color:#84C50D' class='Estilo33'>Escribiendo...</span>";

				$texto_count = "SELECT COUNT(id) FROM omega_report.chat_message WHERE `uniqueid` = '" .$fila_activos['uniqueid']."'  AND tipo = 1 AND estado_mensaje = 1";
				$result_count = mysqli_query($link, $texto_count);

				$fila_count = mysqli_fetch_array($result_count);
				if ($fila_count['COUNT(id)'] != 0) 
				{
					echo " <span width='20px'  style='margin-top:-12px;float:right; background: #84C50D;' class='badge badge-pill badge-danger Estilo33'> ". $fila_count['COUNT(id)'] . "</span>";
				}
			}
			else
			{
				$texto_count = "SELECT COUNT(id) FROM omega_report.chat_message WHERE `uniqueid` = '" .$fila_activos['uniqueid']."'  AND tipo = 1 AND estado_mensaje = 1";
				$result_count = mysqli_query($link, $texto_count);

				$fila_count = mysqli_fetch_array($result_count);
				if ($fila_count['COUNT(id)'] != 0) {
				echo " <span width='20px'  style='margin-top:-12px;float:right; background: #84C50D;' class='badge badge-pill badge-danger Estilo33'> ". $fila_count['COUNT(id)'] . "</span>";
				}
			}
	 	}
		*/

if  ($mostrar == 1)
{
	$imagen='<img src="imagenes/'.$icono.'.png" alt="User Avatar"  width="25px" height="25px" />';
	
	$fecha = $fila_activos['fecha'];
	$hora = $fila_activos['hora'];

	$aux='';
	
	// Determinar si es un email no leído para aplicar resaltado
	$email_no_leido = ($tipo_cola == 2 && isset($email_leido) && $email_leido == 0);
	
	if ( (($tipo_cola==3) or ($tipo_cola==4) or ($tipo_cola==10) or ($tipo_cola==11)) && ($cant_msjes > 0))
		$aux .= '<a href="#"  class="list-group-item badge2" data-badge="'.$cant_msjes.'" onclick="'.$ejecutar.'" id="a_'.$fila_activos['id'].'">';
	elseif ($email_no_leido)
		$aux .= '<a href="#"  class="list-group-item list-group-item-warning" style="font-weight: bold; background-color: #fff3cd; border-left: 4px solid #ffc107;" onclick="'.$ejecutar.'" id="a_'.$fila_activos['id'].'">';
	else
		$aux .= '<a href="#"  class="list-group-item" onclick="'.$ejecutar.'" id="a_'.$fila_activos['id'].'">';
	
	$aux .= '<div class="row">';
	$aux .= '<div class="col-xs-2 text-center">'.$imagen.'</div>';
	$aux .= '<div class="col-xs-10 text-right">';
	$aux .= '<div class="Estilo3">'.mb_strtoupper($nombre_apellido, "UTF-8").'</div>';
	$aux .= '</div>';
	$aux .= '</div>';

	$aux .= '<div class="row">';
	$aux .= '<div class="col-xs-2  text-center Estilo4">'. mb_strtolower($ani, "UTF-8").' '.'</div>';
	$aux .= '<div class="col-xs-10 text-right">';
	$aux .= '<span class="Estilo4 ">';
	$aux .= '<span class="glyphicon glyphicon-calendar" aria-hidden="true"></span>'.' '.$fecha.' | <span class="glyphicon glyphicon-time" aria-hidden="true"></span>'.' '.$hora.'';
	$aux .= '</span>';
	$aux .= '</div>';	
	$aux .= '</div>';
	$aux .= '</a>';

	write_log($aux);
	
	if ( (($fila_activos['estado']=='Ringing') && ($tipo_cola==1) && ($tipo_llamado=='entrada')) || (($fila_activos['estado']=='Ring') && ($tipo_cola==1) && ($tipo_llamado=='entrada'))  || (($fila_activos['estado']=='Ringing') && ($tipo_cola==8)) )
	{	
		$ringing++;
	}
	else
	{
		if  ($tipo_cola != 7)
		{	
			// lo paso a estado2=3 para indicar que ya lo agregué a la pantalla del agente
			if ($estado2 < 4)
				$actualiza_activo = "Update omega_report.interacciones_activas set estado2=3 where id=".$fila_activos['id'];
			else
				$actualiza_activo = "Update omega_report.interacciones_activas set estado2=5 where id=".$fila_activos['id'];
		}
		else
		{	
			if ( (trim($motivo) == trim('')) && ($id_cola != 0) && ($_SESSION["pasar_pendiente"]=='1') && ($_SESSION["pendientes"]=='1'))
			{
				// lo paso a estado2=4 pendientes porque es una llamada de cola 
				$actualiza_activo = "Update omega_report.interacciones_activas set estado2=4 where id=". $fila_activos['id'];
			}
			else
			{	
				$actualiza_activo = "delete from omega_report.interacciones_activas where id=". $fila_activos['id'];
			}
		}
		
		$result=mysqli_query($link, $actualiza_activo);	
		write_log($actualiza_activo.'/result='.$result);

		if ($nombre_apellido != 'LLAMADO DE SALIDA')
			$interacciones[]=[$fila_activos['id'],$aux,$tipo_cola,$estado2];
		else
			// llamado de salida, le cambio el tipo de cola de 1 a 9 para que no levante popup
			$interacciones[]=[$fila_activos['id'],$aux,'9',$estado2]; 
	}
	//$interacciones[]=[$fila_activos['id'],$aux,$tipo_cola];
}
else
{	
     write_log('No registro llamado');
}
endwhile;

if ($ringing > 0)  
	$interacciones[]=['0','0','B'];  //Activo el icono de ring
else
	$interacciones[]=['0','0','A'];   //si no hay ningun evento ringing envío esto para desactivar el icono de ring

if (count($interacciones)>1) // siempre tiene por lo menos 1 evento, A o B
	write_log(print_r($interacciones,1));

header('Content-type: application/json');
echo json_encode($interacciones);
write_log('Termino:'.date('H:i:s'));
?>