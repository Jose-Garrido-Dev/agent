<?php
include '../user_status.php';
include '../functions/testing.php';

$id_gestion = isset($_POST['idgestion']) ? $_POST['idgestion'] : null;
$codigo = isset($_POST['uniqueid']) ? $_POST['uniqueid'] : null;
$tipo = isset($_POST['tipo']) ? $_POST['tipo'] : null;
$id_activa = isset($_POST['id_activa']) ? $_POST['id_activa'] : null;
$chat_date = date("Y-m-d H:i:s");
$fecha = date("Y-m-d");
$hora = date("H:i:s");
$fecha_hora = date("Y-m-d H:i:s");
$sEjecutivo = $_SESSION['nombre'];
$idagente = $_SESSION['idagente'];
$idemail = isset($_POST['idemail']) ? $_POST['idemail'] : null;
write_log("{$id_gestion},{$codigo},{$tipo},{$id_activa}");

include($_SERVER['DOCUMENT_ROOT']."/config_omega.php");

switch ($tipo)
{	
	case 2: $texto  = "SELECT motivo FROM sismareport.report_email where id_email_inbound='{$idemail}'"; //comienzo de atencion     
		    write_log($texto);
    		$result = mysqli_query($link, $texto);
			$fila = mysqli_fetch_array($result);
			$motivo = $fila['motivo'];
	        write_log('motivo:'.$motivo);
		
		    $texto  = "select uniqueid,qname,qagent,sitio,tipo,datetime,info3 from sismareport.queue_stats where qevent='3' and info1='{$idemail}'"; //comienzo de atencion
		    write_log($texto);
    		$result = mysqli_query($link, $texto);
		    $cant = mysqli_num_rows($result);
		    write_log("cantidad:{$cant}"); 
		    
		    // NUEVA LÓGICA: Consultar configuración de tipificación obligatoria
		    $config_query = "SELECT valor FROM omega.interacciones WHERE tipo_interaccion = 2 AND categoria = 14";
		    write_log("Consultando configuración tipificación: " . $config_query);
		    $config_result = mysqli_query($link, $config_query);
		    
		    $tipificacion_obligatoria_siempre = 0; // Por defecto modo 0
		    if ($config_result && mysqli_num_rows($config_result) > 0) {
		        $config_fila = mysqli_fetch_array($config_result);
		        $tipificacion_obligatoria_siempre = intval($config_fila['valor']);
		    }
		    write_log("Modo tipificación: " . $tipificacion_obligatoria_siempre . " (0=solo sin respuesta, 1=siempre obligatorio)");
		    
		    // Determinar si puede cerrar según configuración
		    $puede_cerrar = false;
		    
		    if ($tipificacion_obligatoria_siempre == 1) {
		        // MODO 1: Motivo siempre obligatorio
		        if (trim($motivo) != '') {
		            $puede_cerrar = true;
		            write_log("MODO 1: Puede cerrar - tiene motivo");
		        } else {
		            $puede_cerrar = false;
		            write_log("MODO 1: NO puede cerrar - falta motivo (obligatorio siempre)");
		        }
		    } else {
		        // MODO 0: Lógica original - motivo solo obligatorio si no hay respuesta
		        if ( ((trim($motivo) != '') && ($cant <= 0)) or ($cant > 0)) {
		            $puede_cerrar = true;
		            write_log("MODO 0: Puede cerrar - lógica original (motivo o tiene respuesta)");
		        } else {
		            $puede_cerrar = false;
		            write_log("MODO 0: NO puede cerrar - sin motivo y sin respuesta");
		        }
		    }
		
		    if ($puede_cerrar)
			{	
				if ($cant <= 0) // no se ha registrado el comienzo de la atención
				{		
					// inserto comienzo atencion
					$texto  = "select uniqueid,qname,qagent,sitio,tipo,datetime,info3 from sismareport.queue_stats where qevent='2' and info1='{$idemail}'"; //comienzo de atencion
					write_log($texto);
					$result = mysqli_query($link, $texto);
					$fila_qevent2 = mysqli_fetch_array($result);
					$cant = mysqli_num_rows($result);
					write_log("cantidad:{$cant}"); 	
					if ($cant > 0)
					{
					  $uniqueid = $fila_qevent2['uniqueid'];
					  $qname = $fila_qevent2['qname'];
					  $qagent = $fila_qevent2['qagent']; 
					  $tipo = $fila_qevent2['tipo']; 	  
					  $datetime = $fila_qevent2['datetime'];	
					  $info3 = $fila_qevent2['info3'];		
					}

					$duracion_atencion = abs(strtotime($datetime) - strtotime($fecha_hora));
					$atencion_total = $info3 + $duracion_atencion;
					write_log('datetime:'.$datetime);
					write_log('info3:'.$info3);
					write_log('fecha:'.$fecha_hora);

					$texto = "INSERT INTO sismareport.queue_stats (uniqueid,datetime,qname,qagent,sitio,tipo,qevent,info1,info2,info3,info6,fecha) 
							values ('".$uniqueid."',now(),'".$qname."','".$idagente."','".$sitio."','".$tipo."','3','".$idemail."','".$duracion_atencion."','".$atencion_total."','0',$fecha)";

					write_log($texto);
					mysqli_query($link, $texto);

					$duracion_atencion = 0; //lo estoy insertando ahora recien, por lo que la diferencia con qevent4 es cero
					$atencion_total = $atencion_total + 0; //ESTE VALOR LO DEJO COMO ESTA PORQUE NO CAMBIA
				}
				else
				{	
					$fila_qevent3 = mysqli_fetch_array($result);
					$qevent3_datetime = $fila_qevent3['datetime'];
					$qevent3_info3 = $fila_qevent3['info3'];
					$uniqueid = $fila_qevent3['uniqueid'];
					$qname = $fila_qevent3['qname'];
					$qagent = $fila_qevent3['qagent']; 
					$tipo = $fila_qevent3['tipo']; 
					$duracion_atencion = abs(strtotime($qevent3_datetime) - strtotime($fecha_hora));
					$atencion_total = $qevent3_info3 + $duracion_atencion;
				}

				// ahora inserto qevent=4 que es el termino de atencion 
				$texto = "INSERT INTO sismareport.queue_stats (uniqueid,datetime,qname,qagent,sitio,tipo,qevent,info1,info2,info3,info6,fecha) 
							values ('".$uniqueid."',now(),'".$qname."','".$idagente."','".$sitio."','".$tipo."','4','".$idemail."','".$duracion_atencion."','".$atencion_total."','0',$fecha)";

				write_log($texto);
				mysqli_query($link, $texto);	    

				$texto = "UPDATE sismareport.report_email set idagente='{$idagente}',agente='{$sEjecutivo}',estadoatencion='ENVIADO',duracion='{$duracion_atencion}',tiemporespuesta='{$atencion_total}' where uniqueid='{$uniqueid}'";
				write_log($texto);
				mysqli_query($link, $texto);
				
				$texto = "delete from omega_report.interacciones_activas where id='{$id_activa}'";
				write_log($texto);
				mysqli_query($link, $texto);

				echo '0';
			}
		    else
			{	
				if ($tipificacion_obligatoria_siempre == 1) {
				    write_log('No puede terminar la atencion - Motivo obligatorio siempre (configuración activa)');
				} else {
				    write_log('No puede terminar la atencion si no ha ingresado motivo (sin respuesta)');
				}
				echo '1';
			}
		    break;

	case 3: // CHAT  		
 			$consulta0 = "SELECT * FROM omega_report.chat_inbound  WHERE id='{$id_gestion}'";
		    write_log($consulta0);
			$result_0 = mysqli_query($link, $consulta0);
			$fila_0 = mysqli_fetch_array($result_0);
            write_log($fila_0['motivo']);
			if ($fila_0['motivo'] != "") 
			{
				$texto  =   "UPDATE omega_report.chat_inbound SET tipo_termino='1', fecha_hora_termino='".$chat_date . "' WHERE id = '".$id_gestion . "'";
				write_log($texto);
				mysqli_query($link, $texto);

				$texto2  =   "UPDATE omega_report.chats SET estado='2', fecha_hora_termino='".$chat_date . "', fecha_termino= '".$fecha. "' WHERE uniqueid = '".$codigo . "'";
				write_log($texto2);
				mysqli_query($link, $texto2);

				/*
			  	$consulta_cliente = "SELECT * FROM omega_report.chat_inbound  WHERE id = '".$id_gestion . "'";
				write_log($consulta_cliente);
			  	$result_cliente = mysqli_query($link, $consulta_cliente);
			  	$fila_cliente = mysqli_fetch_array($result_cliente);

			  	$consulta_sitio = "SELECT nombre FROM sisma.site  WHERE id = '".$fila_cliente['sitio'] . "'";
				write_log($consulta_sitio);
			  	$result_sitio = mysqli_query($link, $consulta_sitio);
			  	$fila_sitio = mysqli_fetch_array($result_sitio);

				$consulta1 = "INSERT INTO omega_report.gestiones (id, fecha, hora, fecha_hora, id_ejecutivo, ejecutivo, tipo, motivo, submotivo, cola, id_cliente, nombre_cliente, id_gestion, fecha_hora_termino,id_sitio, sitio, id_cola) 
						VALUES ('','$fecha_termino', '$hora', '$chat_date','$idagente','$sEjecutivo', '3', '".$fila_cliente['motivo'] . "', '".$fila_cliente['submotivo'] . "','".$fila_cliente['nombre_cola'] . "', '".$fila_cliente['id_cliente'] . "','".$fila_cliente['nombre_cliente'] . "','".$id_gestion . "', '".$chat_date . "','".$fila_cliente['sitio'] . "','".$fila_sitio['nombre'] . "','".$fila_cliente['cola'] . "')";
				write_log($consulta1);
				mysqli_query($link, $consulta1); 
				echo $consulta1;
				*/
				
				$texto2  =   "DELETE FROM omega_report.interacciones_activas WHERE uniqueid = '".$codigo . "' and tipo_cola=3";
                write_log($texto2);
				mysqli_query($link, $texto2);

				/*
				$consulta6 = "INSERT INTO omega_report.queue_stats (uniqueid, datetime, fecha, canal_entrada, qname, id_cola, sitio, qevent) 
						VALUES ('$codigo', '$chat_date', '$fecha_termino', 'chat', '".$fila_cliente['nombre_cola'] . "', '".$fila_cliente['cola'] . "','".$fila_cliente['sitio'] . "', '7')";
				write_log($consulta6);
				mysqli_query($link, $consulta6); 
				$consulta6 = "INSERT INTO omega_report.queue_stats (uniqueid, datetime, fecha, canal_entrada, qname, id_cola, sitio, qevent,info1,info2,info3) 
						VALUES ('$codigo', '$chat_date', '$fecha_termino', 'chat', '".$fila_cliente['nombre_cola'] . "', '".$fila_cliente['cola'] . "','".$fila_cliente['sitio'] . "', '17','".$fila_cliente['id'] . "','".$fila_cliente['motivo'] . "','".$fila_cliente['submotivo'] . "')";
				write_log($consulta6);
				mysqli_query($link, $consulta6); 
				*/
				
				echo '0';
			}
			else
			{
				write_log('No puede terminar la atencion si no ha ingresado motivo');
				echo '1';
			}
			
			break;

	case 4: // WHATSAPP  		
 			$consulta0 = "SELECT * FROM omega_report.ws_inbound  WHERE id='{$id_gestion}'";
		    write_log($consulta0);
			$result_0 = mysqli_query($link, $consulta0);
			$fila_0 = mysqli_fetch_array($result_0);
            write_log($fila_0['motivo']);
			if ($fila_0['motivo'] != "") 
			{
				$texto = "UPDATE omega_report.ws_inbound SET tipo_termino='1' WHERE id = '".$id_gestion . "'";
				write_log($texto);
				mysqli_query($link, $texto);

				$texto2  =   "UPDATE omega_report.whatsapp SET estado='2', fechahora_termino='".$chat_date . "', fecha_termino= '".$fecha. "' WHERE uniqueid = '".$codigo . "'";
				write_log($texto2);
				mysqli_query($link, $texto2);
				
                // Insertar en gestiones para WhatsApp
			  	$consulta_cliente = "SELECT * FROM omega_report.ws_inbound  WHERE id = '".$id_gestion . "'";
				write_log($consulta_cliente);
			  	$result_cliente = mysqli_query($link, $consulta_cliente);
			  	$fila_cliente = mysqli_fetch_array($result_cliente);

			  	$consulta_sitio = "SELECT nombre FROM sisma.site  WHERE id = '".$fila_cliente['sitio'] . "'";
				write_log($consulta_sitio);
			  	$result_sitio = mysqli_query($link, $consulta_sitio);
			  	$fila_sitio = mysqli_fetch_array($result_sitio);

				$consulta1 = "INSERT INTO omega_report.gestiones (id, fecha, hora, fecha_hora, id_ejecutivo, ejecutivo, tipo, motivo, submotivo, cola, id_cliente, nombre_cliente, id_gestion, fecha_hora_termino, id_sitio, sitio, id_cola, origen) 
						VALUES ('','$fecha', '$hora', '$chat_date','$idagente','$sEjecutivo', '4', '".$fila_cliente['motivo'] . "', '".$fila_cliente['submotivo'] . "','".$fila_cliente['nombre_cola'] . "', '".$fila_cliente['id_cliente'] . "','".$fila_cliente['nombre_cliente'] . "','".$id_gestion . "', '".$chat_date . "','".$fila_cliente['sitio'] . "','".$fila_sitio['nombre'] . "','".$fila_cliente['cola'] . "','".$fila_cliente['ani'] . "')";
				write_log($consulta1);
				mysqli_query($link, $consulta1);
					
				$texto2  =   "DELETE FROM omega_report.interacciones_activas WHERE uniqueid = '".$codigo . "' and tipo_cola=4";
                write_log($texto2);
				mysqli_query($link, $texto2);
				
                // Insertar en queue_stats para WhatsApp
				$consulta6 = "INSERT INTO omega_report.queue_stats (uniqueid, datetime, fecha, canal_entrada, qname, id_cola, sitio, qevent) 
						VALUES ('$codigo', '$chat_date', '$fecha', 'whatsapp', '".$fila_cliente['nombre_cola'] . "', '".$fila_cliente['cola'] . "','".$fila_cliente['sitio'] . "', '7')";
				write_log($consulta6);
				mysqli_query($link, $consulta6); 
				$consulta6 = "INSERT INTO omega_report.queue_stats (uniqueid, datetime, fecha, canal_entrada, qname, id_cola, sitio, qevent,info1,info2,info3) 
						VALUES ('$codigo', '$chat_date', '$fecha', 'whatsapp', '".$fila_cliente['nombre_cola'] . "', '".$fila_cliente['cola'] . "','".$fila_cliente['sitio'] . "', '17','".$fila_cliente['id'] . "','".$fila_cliente['motivo'] . "','".$fila_cliente['submotivo'] . "')";
				write_log($consulta6);
				mysqli_query($link, $consulta6);
				echo '0';
			}
			else
			{
				write_log('No puede terminar la atencion si no ha ingresado motivo');
				echo '1';
			}
			
			break;
	case 10: // Facebook  		
 			$consulta0 = "SELECT * FROM omega_report.fb_inbound  WHERE id='{$id_gestion}'";
		    write_log($consulta0);
			$result_0 = mysqli_query($link, $consulta0);
			$fila_0 = mysqli_fetch_array($result_0);
            write_log($fila_0['motivo']);
			if ($fila_0['motivo'] != "") 
			{
				$texto = "UPDATE omega_report.fb_inbound SET tipo_termino='1' WHERE id = '".$id_gestion . "'";
				write_log($texto);
				mysqli_query($link, $texto);

				$texto2  =   "UPDATE omega_report.facebook SET estado='2', fechahora_termino='".$chat_date . "', fecha_termino= '".$fecha. "' WHERE uniqueid = '".$codigo . "'";
				write_log($texto2);
				mysqli_query($link, $texto2);
					
				$texto2  =   "DELETE FROM omega_report.interacciones_activas WHERE uniqueid = '".$codigo . "' and tipo_cola=10";
                write_log($texto2);
				mysqli_query($link, $texto2);
				
				echo '0';
			}
			else
			{
				write_log('No puede terminar la atencion si no ha ingresado motivo');
				echo '1';
			}
			
			break;	
		
	case 11: // Instagram  		
 			$consulta0 = "SELECT * FROM omega_report.ig_inbound  WHERE id='{$id_gestion}'";
		    write_log($consulta0);
			$result_0 = mysqli_query($link, $consulta0);
			$fila_0 = mysqli_fetch_array($result_0);
            write_log($fila_0['motivo']);
			if ($fila_0['motivo'] != "") 
			{
				$texto = "UPDATE omega_report.ig_inbound SET tipo_termino='1' WHERE id = '".$id_gestion . "'";
				write_log($texto);
				mysqli_query($link, $texto);

				$texto2  =   "UPDATE omega_report.instagram SET estado='2', fechahora_termino='".$chat_date . "', fecha_termino= '".$fecha. "' WHERE uniqueid = '".$codigo . "'";
				write_log($texto2);
				mysqli_query($link, $texto2);
					
				$texto2  =   "DELETE FROM omega_report.interacciones_activas WHERE uniqueid = '".$codigo . "' and tipo_cola=11";
                write_log($texto2);
				mysqli_query($link, $texto2);
				
				echo '0';
			}
			else
			{
				write_log('No puede terminar la atencion si no ha ingresado motivo');
				echo '1';
			}
			
			break;			
}
?>