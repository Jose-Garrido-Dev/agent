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
	$consulta_activos = "SELECT * FROM omega_report.interacciones_activas WHERE id_agente='{$id_agente}' and estado2=3 order by hora_fecha asc";
else   
//Ya se encuentra en la página ATENCIONES, así que va agregando las interacciones que le han sido asignadas al ejecutivo
	$consulta_activos = "SELECT * FROM omega_report.interacciones_activas WHERE id_agente='{$id_agente}' and ((tipo_cola=1 and (estado='Ringing' or estado='Ring') and estado2=2) or (tipo_cola=1 and estado='Up' and estado2=2) or (tipo_cola>1 and tipo_cola<7 and estado2<3) or (tipo_cola=7 and estado2 < 4)) order by hora_fecha asc";
	

$result_activos = mysqli_query($link, $consulta_activos);
//if (mysqli_num_rows($result_activos) > 0 )
//{	
//	write_log('');
    write_log("Query:".$consulta_activos."/Cant=". mysqli_num_rows($result_activos));	
//}

while($fila_activos = mysqli_fetch_array($result_activos)): 
 		$icono='';$motivo=''; $submotivo='';$comentario=''; $tipo_cola='';$id_gestion='';$tipo_llamado=''; $imagen='';$ani='';$origen='';$destinatario='';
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
						$icono='fono_40px';
						obtiene_motivo($tipo_cola, $id_gestion);	
						obtiene_info_cliente($idcliente,$tipo_cola,$origen,$id_cola,$id_gestion);				

						if ($id_cola == '0') // llamado entró desde una cola y fue transferido al ejecutivo
						{
							 $ani=$origen; // piso el ANI del cliente con el anexo del ejecutivo que me está transfiriendo el llamado
							 $nombre_apellido='TRANSFERENCIA COLA';  
						}
					   	else
							$nombre_apellido= substr($fila_activos['nombre_cola'], strpos($fila_activos['nombre_cola'],'_')+1); //$fila_activos['nombre_cola'];
					
             $ejecutar="inbound_click('".$idcliente."','".$nombres."','".$apellidos."','".$telefono."','".$correo."','".$comentario."','".$celular."','".$fila_activos['nombre_cola']."','".$tipo_cola."','".$id_interaccion."','".$idcliente."','".$origen."','".$fila_activos['uniqueid']."','".$id_gestion."','".$motivo."','".$submotivo."','".$id_cola."')";		
					}
				}
				else  // llamado de anexo a anexo
				{	
						$icono='asistido_40px_2';
					    $tipo_asignacion = $fila_activos['tipo_asignacion'];
					    
						if ($fila_activos['origen']=='')
						{	 
							  $ani=$fila_activos['destinatario'];
							  $nombre_apellido='LLAMADO DE SALIDA'; 
						} 
						else
						{
							  $ani=$origen;
							  $nombre_apellido='LLAMADO DE ENTRADA';  
							  $query="SELECT IF((select count(*) as cant from sisma.queue_member_table where state_interface='SIP/4921')>0,(select nombre from sisma.agentes 
	where idagente=(select membername from sisma.queue_member_table where state_interface='SIP/4921' limit 1)), (select sismaname from sisma.sipfriends where name='4921')) as nombre;";

						}	
						$ejecutar="anexo_click('".$ani."','".$nombre_apellido."','".$id_interaccion."')";	
				}
				break;		
				
			// ************************ CCS ******************************************************************	
			case 2: 	
						$icono='mail_40px';
						obtiene_info_cliente($idcliente,$tipo_cola,$origen,$id_cola,$id_gestion);
						obtiene_motivo($tipo_cola, $id_gestion);
			 	$ejecutar="inbound_click('".$idcliente."','".$nombres."','".$apellidos."','".$telefono."','".$correo."','".$comentario."','".$celular."','".$fila_activos['nombre_cola']."','".$tipo_cola."','".$id_interaccion."','".$idcliente."','".$ani."','".$fila_activos['uniqueid']."','".$id_gestion."','".$motivo."','".$submotivo."','".$id_cola."')";
				     
				        $nombre_apellido=$ani;
						$ani=$fila_activos['nombre_cola'];
						break;
				
			// ************************ CHAT ******************************************************************	
			case 3: 
						$icono='chat_40px';
						obtiene_motivo($tipo_cola, $id_gestion);
			 $ejecutar="inbound_click('".$idcliente."','".$nombres."','".$apellidos."','".$telefono."','".$correo."','".$comentario."','".$celular."','".$fila_activos['nombre_cola']."','".$tipo_cola."','".$id_interaccion."','".$idcliente."','".$ani."','".$fila_activos['uniqueid']."','".$id_gestion."','".$motivo."','".$submotivo."','".$id_cola."')";
						break;
				
			// ************************ WHATSAPP *********************************************************		
			case 4: // whatsapp
						$icono='whatsappp';
						obtiene_motivo($tipo_cola, $id_gestion);
			 $ejecutar="inbound_click('".$idcliente."','".$nombres."','".$apellidos."','".$telefono."','".$correo."','".$comentario."','".$celular."','".$fila_activos['nombre_cola']."','".$tipo_cola."','".$id_interaccion."','".$idcliente."','".$ani."','".$fila_activos['uniqueid']."','".$id_gestion."','".$motivo."','".$submotivo."','".$id_cola."')";
						break;	
				
			// ************************  CAMPAÑAS *********************************************************	
			case 5: // outbound asistido
			case 6: // outbound cautivo
					   $campana=$fila_activos['nombre_cola'];
					   $id_inter_activas=$fila_activos['id'];
					   $id_sitio=$fila_activos['idsitio'];

					   $tabla='tabla_'.$fila_activos['id_cola'];
					   $reg=$id_gestion;
					   $fono=$fila_activos['origen'];
					   $contacto=$fila_activos['nombre_cliente'];
					   $contacto = strtoupper($contacto);
				       $intentos = $fila_activos['fallo_atender'];  

					   if ($tipo_cola == 5) // campaña asistida
					   {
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
						   $ejecutar="asistido_click('".$campana."','".$tabla."','".$reg."','".$fono."','".$id_inter_activas."','".$id_sitio."','".$contacto."','".$intentos."')";
					   }
					   else // campaña cautiva_lista
					   {
						   $icono='cautivo_40px';
						   $tipo_camp=$campana.' (LISTA)';
						   $ejecutar="cautivo_click('".$campana."','".$tabla."','".$reg."','".$fono."','".$id_inter_activas."','".$id_sitio."','".$contacto."','".$intentos."')";
					   }

					   $nombre_apellido = $tipo_camp;								
					   break;   	
			case 7: // eliminar inbound - llamado terminado
					   $icono='';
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

if  (! (($tipo_cola == 1) && ($tipo_asignacion==1)) )
{
	$imagen='<img src="imagenes/'.$icono.'.png" alt="User Avatar"  width="25px" height="25px" />';
	$fecha = $fila_activos['fecha'];
	$hora = $fila_activos['hora'];

	$aux='';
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

	if ( (($fila_activos['estado']=='Ringing') && ($tipo_cola==1)) || (($fila_activos['estado']=='Ring') && ($tipo_cola==1)))
	{	
		$ringing++;
	}
	else
	{
		if  ($tipo_cola != 7)
		{	
			// lo paso a estado2=3 para indicar que ya lo agregué a la pantalla del agente
			$actualiza_activo = "Update omega_report.interacciones_activas set estado2=3 where id=".$fila_activos['id'];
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

		$interacciones[]=[$fila_activos['id'],$aux,$tipo_cola];
	}
	//$interacciones[]=[$fila_activos['id'],$aux,$tipo_cola];
}
else
{	
     write_log('No registro llamado porque es de campaña.');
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




function obtiene_info_cliente($id_cliente,$tipocola,$origen,$idcola,$idgestion)
{	
	global $nombres,$nombre_apellido,$apellidos,$telefono,$correo,$celular,$idcliente,$link;
	$consulta_datos='';
	
	write_log('function obtiene_info_cliente(IdCliente='.$id_cliente.', TipoCola='.$tipocola.'), Origen('.$origen.'), IdCola('.$idcola.'), IdGestion('.$idgestion.')');
	
	 if ($idcola=='0') // se la transfirió un compañero
	 {
		       // con el ID de Gestion obtengo el origen de la llamada 
			   $consulta_datos = "SELECT ani,id_cliente FROM sismareport.inbound_motivos where id={$idgestion} limit 1";
		 	   write_log($consulta_datos);
			   $result_datos = mysqli_query($link, $consulta_datos);
			   $fila_datos = mysqli_fetch_array($result_datos);
			   $rows = mysqli_num_rows($result_datos);			  		       
			    if ($rows == 1) 
				{
					$origen = $fila_datos['ani'];	
					$id_cliente= $fila_datos['id_cliente'];
			     }
			     mysqli_free_result($result_datos);
		         write_log('Cant:'.$rows.', Origen('.$origen.'),IdCliente('.$id_cliente.')'); 
	}
	
	// Obtiene los datos del cliente		
	if (trim($id_cliente)==trim("")) // no tiene id_cliente ingresado
	{							
		  switch ($tipocola) // campo4 es correo, campo 5 es telefono fijo y campo 6 es celular		
	 	  {
		 		case 1: // inbound voz							
							$consulta_datos = "SELECT * FROM ".$_SESSION["tabla_cliente"]." WHERE campo5='{$origen}' or campo6='{$origen}' limit 1";
							break;
				case 2: // correo inbound
							$consulta_datos = "SELECT * FROM ".$_SESSION["tabla_cliente"]."  WHERE campo4='{$origen}' limit 1";
							break;
		   }
	  }
	  else
	  {	
		    $consulta_datos = "SELECT * FROM ".$_SESSION["tabla_cliente"]." WHERE idcliente='{$id_cliente}' limit 1";
	  }
	
      write_log('Query:'.$consulta_datos);
	  $nombres = 'Desconocido';
	  $nombre_apellido = 'Desconocido';
	  $apellidos = '';
	  $telefono = '';
  	  $correo = '';
	  $celular = '';
	  $idcliente = '';
		   
	  if ($consulta_datos != '')
	  {	
 			$result_datos = mysqli_query($link, $consulta_datos);
			$fila_datos = mysqli_fetch_array($result_datos);
			$rows = mysqli_num_rows($result_datos);				
					
			if ($rows == 1) 
			{
				$nombres = $fila_datos['campo1'];	
				$apellidos = $fila_datos['campo2'];
				$telefono = $fila_datos['campo5'];
				$correo = $fila_datos['campo4'];
				$celular = $fila_datos['campo6'];
				$idcliente = $fila_datos['idcliente'];
				$nombre_apellido = $fila_datos['campo1'] . " " . $fila_datos['campo2'];
			 }
		  	 else
			 { 	
					if (trim($id_cliente)!=trim("")) // registró IDCLIENTE pero no está registrado en la base
					   $idcliente = $id_cliente;
			 }
			 mysqli_free_result($result_datos);
		  
		     write_log('Cant:'.$rows.', Origen('.$origen.'),IdCliente('.$idcliente.'),Nombre_Apellido('.$nombre_apellido.')'); 
	  }
}

function obtiene_motivo($tipocola, $idgestion)
{
      global $motivo, $submotivo,$comentario,$link;
	  
	  write_log('function obtiene_motivo(tipo_cola='.$tipocola.',idgestion='.$idgestion.')');
	  switch ($tipocola) 
	  {
			case 1: //inbound
				$texto_motivo  =   "SELECT motivo,submotivo,comentario FROM sismareport.inbound_motivos WHERE id='{$idgestion}'";
			    write_log($texto_motivo);
				$result_motivo = mysqli_query($link, $texto_motivo);
				$filas_motivo = mysqli_fetch_array($result_motivo);
				$motivo = $filas_motivo['motivo'];
			    write_log('motivo:'.$motivo);
				$submotivo = $filas_motivo['submotivo'];
			    write_log('sub_motivo:'.$submotivo);
				$comentario = $filas_motivo['comentario'];
			    write_log('comentario:'.$comentario);
				break;

			case 2: // mail
				$texto_motivo  =   "SELECT motivo,submotivo,comentario FROM sismareport.report_email WHERE id_email_inbound='{$idgestion}' and idagente='{$_SESSION['idagente']}'";
			    write_log($texto_motivo);
				$result_motivo = mysqli_query($link, $texto_motivo);
				$filas_motivo = mysqli_fetch_array($result_motivo);
				$motivo = $filas_motivo['motivo'];
			    write_log('motivo:'.$motivo);
				$submotivo = $filas_motivo['submotivo'];
			    write_log('sub_motivo:'.$submotivo);
				$comentario = $filas_motivo['comentario'];
			    write_log('comentario:'.$comentario);			  
				break;

			case 3: // chat
				$consulta_datos_ = "SELECT sisma.motivo.id as idmotivo, omega_report.chat_inbound.motivo as motivo
				FROM omega_report.chat_inbound 
				INNER JOIN sisma.motivo
				ON omega_report.chat_inbound.motivo = sisma.motivo.nombre WHERE omega_report.chat_inbound.id = '{$id_gestion}' ";
				$result_datos_ = mysqli_query($link, $consulta_datos_);
				$fila_datos2 = mysqli_fetch_array($result_datos_);
				$consulta_datos_1 = "SELECT sisma.submotivo.id as idsubmotivo, omega_report.chat_inbound.submotivo as submotivo
				FROM omega_report.chat_inbound 
				INNER JOIN sisma.submotivo
				ON omega_report.chat_inbound.submotivo = sisma.submotivo.nombre WHERE omega_report.chat_inbound.id ='{$id_gestion}' ";
				$result_datos_1 = mysqli_query($link, $consulta_datos_1);
				$fila_datos3 = mysqli_fetch_array($result_datos_1);
				break;
				
			case 4: // whatsapp
				$consulta_datos_ = "SELECT sisma.motivo.id as idmotivo, omega_report.ws_inbound.motivo as motivo
				FROM omega_report.ws_inbound 
				INNER JOIN sisma.motivo
				ON omega_report.ws_inbound.motivo = sisma.motivo.nombre WHERE omega_report.ws_inbound.id = '{$id_gestion}' ";

				$result_datos_ = mysqli_query($link, $consulta_datos_);
				$fila_datos2 = mysqli_fetch_array($result_datos_);
				$consulta_datos_1 = "SELECT sisma.submotivo.id as idsubmotivo, omega_report.ws_inbound.submotivo as submotivo
				FROM omega_report.ws_inbound 
				INNER JOIN sisma.submotivo
				ON omega_report.ws_inbound.submotivo = sisma.submotivo.nombre WHERE omega_report.ws_inbound.id ='{$id_gestion}' ";
				$result_datos_1 = mysqli_query($link, $consulta_datos_1);
				$fila_datos3 = mysqli_fetch_array($result_datos_1);
				break;	

			case 5: // outbound asistido no tiene motivo
				break;   

			case 6: // outbound cautivo no tiene motivo
				break;   			  				
		}		
	
	   mysqli_free_result($result_motivo);
}
?>