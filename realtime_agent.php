<?php
if(!isset($_SESSION))
{
    session_name('omegacrm');
    session_start();
}  
include './user_status.php';
include './functions/testing.php';

write_log('** REALTIME_AGENT ****************************************');

$sEjecutivo = $_SESSION['nombre'];
$idagente = $_SESSION['idagente'];
$anexo='SIP/'.$_SESSION['anexo'];
$sitio=$_SESSION['site'];


include("./config_sisma.php");
include("./config_crm.php");

//write_log(print_r($_SESSION,true));
$var='';   // Revisa EL ESTADO DEL AGENTE PARA CAMBIAR DE COLOR LA IMAGEN 
$var2='';  // Habilita el boton de las campañas de salida
$var2a=''; // Variable para imágenes de separación
$var2b=''; // Variable para botones de campañas cautivas
$var3='';  // Habilita el boton de email
$var4='';
$var5='';  // Variable para botones de búsqueda
if(!empty($_SESSION['reason']))
{
    $var4=$_SESSION['reason'];
	//rt();
}  
$scriptpopup=''; //abre el popup


// Valido si la sesión esta activa
if ($_SESSION["telephony"]=="1" or $_SESSION["ccs"]=="1") 
{
	// La session se encuentra activa aún, actualizo pinguser en sismareport.login_realtime
    $update = "Update sismareport.login_realtime set pinguser='".date("Y/m/d G:i:s")."' where idsesion='".session_id()."'";
	write_log($update);
	$result = mysqli_query($link,$update);
}
else
{	
 // Debería botarlo!!
}

// Valido en que estado se encuentra el ejecutivo
$consulta_pause = "SELECT paused, reason FROM sismareport.login_realtime where idagente='".$idagente."' order by id desc limit 1";
$result_consulta = mysqli_query($link,$consulta_pause);
$fila=mysqli_fetch_assoc($result_consulta);
if ($fila && $fila['paused']== '1') 
{	
   $_SESSION['reason'] = "Pausa(".$fila['reason'].")";
   $var4 = "Pausa(".$fila['reason'].")"; 	
   $var= '<img width="50px"  src="imagenes/sinfoto_ok_pausa.png" alt="AGENTE EN PAUSA" class="icon-menu-right"/>';
} 
else 
{
   $_SESSION['reason'] = "Disponible";
   $var4 = "Disponible";	
   $var= '<img width="50px" src="imagenes/sinfoto_ok_verde.png" alt="AGENTE DISPONIBLE" class="icon-menu-right"/>';
}
//mysqli_free_result($result); 


// REVISA SI EXISTEN REGISTROS DE CAMPAÑA ASISTIDO o CAUTIVO PARA DISCAR Y ACTUALIZA EL ICONO
$hayreg_asistida=false;
if ($_SESSION["telephony"]=='1') 
{
	$texto = "SELECT cmpnid,type,intentos FROM sisma.agent_cpgn INNER JOIN omega_campaign.campaigns ON";
	$texto.= " (`agent_cpgn`.`cmpnid` = omega_campaign.`campaigns`.`id`) WHERE omega_campaign.`campaigns`.`state` = '1' AND (omega_campaign.`campaigns`.`type` = 'ASISTIDO' or  omega_campaign.`campaigns`.`type` = 'CAUTIVO') ";
	$texto.= " AND `agent_cpgn`.`agentid` = '".$idagente."'";
	$result = mysqli_query($link,$texto); 
	$items = mysqli_num_rows($result);
	write_log($texto);
	write_log("El agente pertenece a $items campanas outbound asistido o cautivo");

	if ($items>0) 
	{
		// El agente pertenece al menos a 1 campaña, vemos si las campañas tienen registros para discar
		$datetimeactual=date("Y/m/d G:i:s");
		while (($fila=mysqli_fetch_assoc($result)) and ($hayreg_asistida==false))
		{
			$idtabla=$fila['cmpnid'];
			$cmp_tipo=$fila['type'];
			$intentos=$fila['intentos'];
			$texto2 = "SELECT * FROM omega_campaign.tabla_".$idtabla." where attempts < ".$intentos;
			$texto2 .= "  and ( (state='enproceso' and agent='".$idagente."') or ((state = 'nocontactado' or state='sinprocesar') ";
			if  ($cmp_tipo=='CAUTIVO')
				$texto2 .= " and agent='".$idagente."'";
			$texto2 .= " )) and id not in (select id_gestion from  omega_report.interacciones_activas where id_agente='".$idagente."' and tipo_cola='5' and id_cola='".$idtabla."') ";
			$texto2 .= " order by datecontact asc limit 1";
			write_log($texto2);
			$result2 = mysqli_query($link,$texto2); 
			$items2 = mysqli_num_rows($result2);
			write_log("Existen $items2 registros para discar");
	
			if ($items2 > 0) {
				$hayreg_asistida=true;
			}			
			mysqli_free_result($result2); 
		}
		write_log("hayreg_asistida=".$hayreg_asistida);

		
	   // REVISA SI TIENE REGISTROS AGENDADOS
		/*
		$texto3 = "SELECT id FROM omega_campaign.tabla_".$idtabla." where state='reagendado' and ((tipoagenda='agent' and agenda<='".$datetimeactual."' and agent='".$idagente."') or (tipoagenda='group' and agenda<='".$datetimeactual."')) order by agenda asc limit 1";
		write_log($texto3);
		//echo $texto3;
		$result3 = mysqli_query($link,$texto3); 
		$items3  = mysqli_num_rows($result3);
		write_log("Registros agendados: $items3");
		
		while ($fila3=mysqli_fetch_assoc($result3)) 
		{
			$idreg=$fila3['id'];

			if (trim($idreg) != trim(''))
			{
				$scriptpopup .= '<script LANGUAGE="JavaScript">
				<!--
				if(!window.nuevaVentana) {
				  nuevaVentana=window.open("./llamadosalida_out2.php?idreg='.$idreg.'&idtabla='.$idtabla.'");
				}
				//-->
				</script>';
			}
		}
		mysqli_free_result($result3);  
		*/
	}
	mysqli_free_result($result); 

    // REVISA SI EXISTEN REGISTROS DE CAMPAÑA CAUTIVO_ASISTIDO"
	/*
	$texto.= "WHERE campaigns.state = '1' AND campaigns.type = 'CAUTIVO_ASISTIDO' ";
	$result = mysqli_query($link,$texto); 
	$items = mysqli_num_rows($result);
	write_log($texto);
	write_log("Existen $items campanas outbound cautivo-asistido habilitadas");

	if ($items>0) {
		$datetimeactual=date("Y/m/d G:i:s");
		while (($fila=mysqli_fetch_assoc($result))) {
			$idtabla=$fila['id'];
			$nombretabla=$fila['name'];

			$texto2 = "SELECT * FROM omega_campaign.tabla_".$idtabla." where agent='".$idagente."' and (state='nocontactado' or state='enproceso')";
			write_log($texto2);
			
			$result2 = mysqli_query($link,$texto2); 

			$items2 = mysqli_num_rows($result2);

			if ($items2 > 0) {
			
				write_log("Existen ".$items2." registros para el agente en campana ".$idtabla);
				$hayreg_asistida=$nombretabla;
			}
			
			mysqli_free_result($result2); 
		}
		write_log("hayreg_asistida=".$hayreg_asistida);


	// Agregar Reagendados

	//Agregar Reagendados
	// verifica si el agente tiene registros agendados
		$texto3 = "SELECT id FROM omega_campaign.tabla_".$idtabla." where state='reagendado' and (agenda<='".$datetimeactual."' and agent='".$idagente."') order by agenda asc limit 1";
		write_log($texto3);
		$result3 = mysqli_query($link,$texto3); 
		$items3  = mysqli_num_rows($result3);
		write_log("Registros agendados: $items3");
		while ($fila3=mysqli_fetch_assoc($result3)) {
			$idreg=$fila3['id'];
					
			if (trim($idreg) != trim(''))
			{
				$scriptpopup .= '<script LANGUAGE="JavaScript">
				<!--
				if(!window.nuevaVentana) {
				  nuevaVentana=window.open("./llamadosalida_out2.php?idreg='.$idreg.'&idtabla='.$idtabla.'");
				}
				//-->
				</script>';
			}
		}
		mysqli_free_result($result3);
	}
	mysqli_free_result($result); 
    */
   
	// REVISA SI EXISTEN REGISTROS DE CAMPAÑA CAUTIVA LISTA PARA DISCAR Y ACTUALIZA EL ICONO
	$hayreg_cautivolista=false;
	
	$texto = "SELECT cmpnid,type,intentos FROM sisma.agent_cpgn INNER JOIN omega_campaign.campaigns ON";
	$texto.= " (`agent_cpgn`.`cmpnid` = omega_campaign.`campaigns`.`id`) WHERE omega_campaign.`campaigns`.`state` = '1' AND omega_campaign.`campaigns`.`type` = 'CAUTIVO_LISTA' ";
	$texto.= " AND `agent_cpgn`.`agentid` = '".$idagente."'";
	$result = mysqli_query($link,$texto); 
	$items = mysqli_num_rows($result);
	write_log($texto);
	write_log("Existen $items campanas outbound cautivo-lista habilitadas");

	if ($items>0) 
	{
        $datetimeactual = date("Y/m/d G:i:s");
        while (($fila = mysqli_fetch_assoc($result)) and ($hayreg_cautivolista==false)) 
		{
            $idtabla = $fila['cmpnid'];
			$intentos=$fila['intentos'];
            $texto2 = "SELECT count(id) cantidad FROM omega_campaign.tabla_{$idtabla} where ((state='nocontactado' or state='sinprocesar' or state='enproceso') and agent='".$idagente."') and attempts < ".$intentos." and id not in (select id_gestion from  omega_report.interacciones_activas where id_agente='".$idagente."' and tipo_cola='6' and id_cola='".$idtabla."') order by datecontact asc limit 1";
            write_log($texto2);
            $result2 = mysqli_query($link,$texto2);
            $fila = mysqli_fetch_assoc($result2);
            $items2 = $fila['cantidad'];
            write_log('cant:'.$items2);   
            if ($items2 > 0) 
			{
                write_log("Existen registros para el agente en campana " . $idtabla);
                $hayreg_cautivolista = true;
            }
			
            mysqli_free_result($result2);
        }
       	mysqli_free_result($result);
		
		if (isset($hayreg_cautivolista) && !empty($hayreg_cautivolista))
		{
           	write_log("hayreg_cautivolista=".$hayreg_cautivolista);
        }


//Revisa Agendados
		/*
		$texto3 = "SELECT id FROM omega_campaign.tabla_".$idtabla." where state='reagendado' and (agenda<='".$datetimeactual."' and agent='".$idagente."') order by agenda asc limit 1";
		write_log($texto3);
		$result3 = mysqli_query($link,$texto3); 
		$items3  = mysqli_num_rows($result3);
		write_log("Registros agendados: $items3");
		while ($fila3=mysqli_fetch_assoc($result3)) {
			$idreg=$fila3['id'];
					
			if (trim($idreg) != trim(''))
			{
				$scriptpopup .= '<script LANGUAGE="JavaScript">
				<!--
				if(!window.nuevaVentana) {
				  nuevaVentana=window.open("./llamadosalida_out2.php?idreg='.$idreg.'&idtabla='.$idtabla.'");
				}
				//-->
				</script>';
			}
		}
		mysqli_free_result($result3);
       */
	}

	$var2a='';
	$var2b='';
	if ($hayreg_asistida or $hayreg_cautivolista) 
	{ 
		//existen registros para discar, por lo que cambia el icono del encabezado
		$var2a='<img src="imagenes/division1.png" class="icon-menu-separator"/>';
        if ($hayreg_asistida)
			$var2='<a href="#" onclick="obtiene_registro_asistida()"><img src="imagenes/asistidas_encabezado.png" class="icon-menu"/></a>';	
		if ($hayreg_cautivolista)
			$var2b='<a href="#" onclick="obtiene_registro_cautiva()"><img src="imagenes/cautivas_encabezado.png" class="icon-menu"/></a>';
		
		$var5='<a href="#" onclick="modal_busca_reg_campana()"><img src="imagenes/buscar_reg_encabezado.png" class="icon-menu"/></a>';
		write_log("obtiene_outbound>>campanas2");
	}
	else
	{	
		$var2a='<img src="imagenes/division1.png" class="icon-menu-separator"/>';
		
		$texto = "SELECT * from omega_campaign.campaigns where state='1'";
		$result = mysqli_query($link,$texto); 
		$items = mysqli_num_rows($result);
		write_log($texto);
		write_log("Existen $items campanas activas");
		$var5='<a href="#" onclick="modal_busca_reg_campana()"><img src="imagenes/buscar_reg_encabezado.png" class="icon-menu"/></a>';
	}
	
} //if ($_SESSION["telephony"]=='1') 


// Habilita boton de email
	$texto="SELECT * FROM sismareport.queue_stats AS q1 USE index (queue_3) 
			WHERE info6='0'
			AND qevent = '3'
			AND tipo = 'email'
			AND qagent = '".$idagente."'
			ORDER BY datetime ASC 
			LIMIT 1";
			

	write_log($texto);

	$result2 = mysqli_query($link,$texto);

	if (mysqli_num_rows($result2)>0) {
		$fila2=mysqli_fetch_assoc($result2);
		mysqli_free_result($result2);
		$var3='<a href="./email_inb.php?idemail='.$fila2['info1']. '" target="_blank"><img  width="40" height="50" src="imagenes/alerta_ok.png" alt="AGENTE OCUPADO" class="icon-menu-right"/>';
	}

// Abre ventana nueva con email 
if ($_SESSION["ccs"]=='1') 
{
	//Obtiene listado de atenciones asignadas a agente, escoge 1
	$texto="SELECT * from sismareport.queue_stats as q1 use index (queue_3) 
	where info6='0'
	and qevent = '2'
	and tipo = 'AUTOMATICA'
	and qagent = '".$idagente."'
	and not exists (select 1 from sismareport.queue_stats as q2 use index (queue_2) where q1.fecha >= q2.fecha and q1.uniqueid = q2.uniqueid and q2.qevent='3') 
	order by datetime asc limit 1";

	
	write_log($texto);

	$result = mysqli_query($link,$texto);

	if (mysqli_num_rows($result)>0) {

		$fila = mysqli_fetch_assoc($result);
		$x_queue_stats_id=$fila['queue_stats_id'];
		$e_uniqueid[$fila['queue_stats_id']]=$fila['uniqueid'];
		$e_datetime[$fila['queue_stats_id']]=$fila['datetime'];
		$e_qname[$fila['queue_stats_id']]=$fila['qname'];
		$e_sitio[$fila['queue_stats_id']]=$fila['sitio'];
		$e_tipo[$fila['queue_stats_id']]=$fila['tipo'];
		$e_info1[$fila['queue_stats_id']]=$fila['info1'];
		$e_info2[$fila['queue_stats_id']]=$fila['info2'];
		$e_fecha[$fila['queue_stats_id']]=$fila['fecha'];

		mysqli_free_result($result);

		$tiempoespera = strtotime('now') - strtotime($e_datetime[$x_queue_stats_id]);
		$tiempoesperatotal = $tiempoespera+$e_info2[$x_queue_stats_id];

		//Comienza Atención del agente a la interaccion en queue_stats
		$texto = "insert into sismareport.queue_stats (uniqueid,datetime,qname,qagent,sitio,tipo,qevent,info1,info2,info3,info4,info6) 
		values ('".$e_uniqueid[$x_queue_stats_id]."',now(),'".$e_qname[$x_queue_stats_id]."','".$idagente."','".$e_sitio[$x_queue_stats_id]."','".$e_tipo[$x_queue_stats_id]."','3','".$e_info1[$x_queue_stats_id]."','".$tiempoespera."','".$tiempoesperatotal."','','0')";
		$result0 = mysqli_query($link,$texto); 
		write_log($texto);

		//Cambia Registro a estado asignado queue_stats
		$texto = "UPDATE sismareport.queue_stats SET `info6`='1' WHERE `queue_stats_id`='".$x_queue_stats_id."' ";
		$result0 = mysqli_query($link,$texto); 
		write_log($texto);
		
		//Cambia Registro de Agente a estado asignado queue_member
		$texto = "UPDATE sisma.queue_member SET `last_event`='3', `date_last_event`=now() WHERE `membername`='".$idagente."' ";
		$result0 = mysqli_query($link,$texto); 
		write_log($texto);

		//Cambia Registro de Reporte
		$texto = "UPDATE sismareport.report_email SET `estadoatencion`='ATENDIENDO', `agente`='".$sEjecutivo."',`duracion`='".$tiempoesperatotal."'
		WHERE `uniqueid`='".$e_uniqueid[$x_queue_stats_id]."' ";
		$result0 = mysqli_query($link,$texto); 
		write_log($texto);

//Script para abrir Popup		
		$scriptpopup .= '<script LANGUAGE="JavaScript">
				 <!--
				 nuevaVentana=window.open("./email_inb.php?idemail='.$e_info1[$x_queue_stats_id].'");
				 //-->
				 </script>';
	}

}

echo $var.','.$var2a.','.$var2.','.$var2b.','.$var3.','.$scriptpopup.','.$var4.','.$var5;
mysqli_close($link);


function convert($size)
{
    $unit=array('b','kb','mb','gb','tb','pb');
    return @round($size/pow(1024,($i=floor(log($size,1024)))),2).' '.$unit[$i];
}

$memory = convert(memory_get_usage()); // 123 kb
write_log($memory);
?>