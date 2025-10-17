<?PHP
header("Content-Type: text/html;charset=utf-8");

// function write_log ($texto) {
// 	$nombre_archivo = $_SERVER['SCRIPT_NAME'];
// 	$nombre_archivo = explode('/', $nombre_archivo);
// 	$nombre_archivo = array_pop($nombre_archivo);
// 	//error_log(date('H:i:s')." $texto\n", 3, "/var/omega/logs/apps_".$nombre_archivo."_".date('Ymd').".log");
// 	echo $texto.'<br>';
// }

// write_log("_SERVER");
// write_log(print_r($_SERVER,true));
// write_log(date("H:i:s")); 

// include("config_get_asigna_ccs.php");

include("./config_sisma.php");
//Archivo PID
// $archivopid='/var/run/get_est_chat.pid';
// $prevpid = file_get_contents($archivopid);


// if(($prevpid !== FALSE) && posix_kill(trim($prevpid),0)) {
// 	write_log("Error: Servicio ya en ejecucion PID: ".$prevpid);
// 	exit(-99);
// } 
// else 
// {
	// write_log("INICIO PID: ".getmypid());
	
	// $archivo = fopen($archivopid, "w");
	// fwrite($archivo,getmypid());
	// fclose($archivo);

	// $link_report=mysqli_connect($db_server, $db_user, $db_pass_db);
	// if (!$link_report) {
	// 	write_log("Error: No se pudo conectar a OMEGAREPORT. Errno: " . mysqli_connect_errno() . PHP_EOL);
	// 	exit;
	// }
	// mysqli_select_db($link_report,$db);

	// $link=mysqli_connect($db_server_2, $db_user_2, $db_pass_db_2);
	// if (!$link) {
	// 	write_log("Error: No se pudo conectar a OMEGA. Errno: " . mysqli_connect_errno() . PHP_EOL);
	// 	exit;
	// }
	// mysqli_select_db($link,$db_2);

	// $link_sisma=mysqli_connect($db_server_3, $db_user_3, $db_pass_db_3);
	// if (!$link_sisma) {
	// 	write_log ("Error: No se pudo conectar a SISMAREPORT. Errno: " . mysqli_connect_errno() . PHP_EOL);
	// 	exit;
	// }
	// mysqli_select_db($link_sisma,$db_3);

	// while (1) {

	// 	mysqli_ping($link_report);
	// 	mysqli_ping($link);
	// 	mysqli_ping($link_sisma);

	
		
		//Obtiene uniqueid de todos los chat que esten en estado terminado (2) y en estadistica no procesada (0)
	
		$consulta_chats = "SELECT * FROM omega_report.interacciones_activas where estado2 = 2 and fallo_atender = 1 and tipo_cola = 4";
		$result_chats = mysqli_query($link, $consulta_chats);
		

		while ($fila_chats = mysqli_fetch_assoc($result_chats)) {
			echo "<br>FALLO ATENDER<br>";
			$nombre_cliente = $fila_chats['nombre_cliente'];
			$id = $fila_chats['id'];
			
			echo "NOMBRE :	". $nombre_cliente;
			
			$id_cliente = $fila_chats['id_cliente'];
			echo "<br>";
			echo "ID :	". $id_cliente;
			

			$hora_fecha = $fila_chats['hora_fecha'];
			echo "<br>";
			echo "FECHA HORA ACTUAL: ". $hora_fecha;

			$hora_asignacion = $fila_chats['asignacion'];
			echo "<br>";
			echo "FECHA ASIGNACION: ". $hora_asignacion;

			

			$consulta_chats = "select TIMESTAMPDIFF(SECOND,'$hora_fecha', '$hora_asignacion') as tiempo";
			$result_chats1 = mysqli_query($link, $consulta_chats);
			$fila_chats1 = mysqli_fetch_array($result_chats1);
			$tiempo = $fila_chats1['tiempo'];
			echo "<br>";
			echo "TIEMPO: ". $tiempo;

			$tiempo_fallo = $fila_chats['tiempo_fallo_atender'];

			

			//condicion que ve si el tiempo es menor a el tiempo de fallo
			if ($tiempo > $tiempo_fallo) {
			//si es menor analiza si posee una respuesta de algun agente

			$uniqueid = $fila_chats['uniqueid'];

			echo "<br>";
			echo "EL TIEMPO ES MAYOR";

			echo "<br>";
			echo "TIEMPO: ". $tiempo_fallo;
			


			$consulta1 = "SELECT * FROM omega_report.ws_message  WHERE uniqueid = '".$uniqueid . "' and tipo = 2  limit 1";
			$result_1 = mysqli_query($link, $consulta1);
			$fila_1 = mysqli_fetch_array($result_1);
			
			
			$row_cnt = mysqli_num_rows($result_1);
			// si es mayor a 0 significa que si tiene respuesta de alguna agente por ende edita estado2 a 3
			if ($row_cnt >= 1) {
				echo "<br>";
				echo "TIENE RESPUESTA";
				$edit_interaccion  =   "UPDATE omega_report.interacciones_activas SET estado2='3' WHERE uniqueid = '".$uniqueid . "'";
				mysqli_query($link, $edit_interaccion);



			}else{
				echo "<br>";
				echo "NO TIENE RESPUESTA";
				echo "<br>";
				echo "REASIGNA ATENCION";
				echo "<br>";
				//reasigna
				//OMEGAREPORT.WS_INBOUND o CHAT_INBOUND: marca el registro como un fallo al atender actualizando el campo estado_agente=5
				$id_inbound = $fila_chats['id_gestion'];
				$edit_interaccion2  =   "UPDATE omega_report.ws_inbound SET estado_agente=5 WHERE id = '".$id_inbound . "'";
				mysqli_query($link, $edit_interaccion2);
				

				$edit_interaccion3  =   "UPDATE omega_report.interacciones_activas SET id_agente = 0,id_gestion= 0,nombre_agente=0, estado2=0, asignacion =0 WHERE id = '".$id . "'";
				mysqli_query($link, $edit_interaccion3);
				

				$edit_interaccion4  =   "UPDATE omega_report.ws_message SET id_inbound= '' WHERE uniqueid = '".$uniqueid . "'";
				mysqli_query($link, $edit_interaccion4);
				

				// $edit_interaccion4  =   "UPDATE omega_report.chat_message SET id_inbound= '' WHERE uniqueid = '".$uniqueid . "'";
				// mysqli_query($link, $edit_interaccion4);

			
				$chat_date = date("Y") ."-" . date("m") ."-" .  date("d") ." " . date("H:i:s");
				$fecha = date("Y") ."-" . date("m") ."-" .  date("d");
				$dia = date("d");
				$mes = date("m");
				$anio = date("Y");
				$nombre_cola = $fila_chats['nombre_cola'];
				$id_cola = $fila_chats['id_cola'];
				$sitio = $fila_chats['idsitio'];
				$qagent = $fila_chats['id_agente'];
			
				$qevent = "0";
				$info1 = $fila_chats['nombre_agente'];
				$qevent1 = "15";
				//$id_secuencia = $_SESSION['id_tipo'];	
			
			
			

				$consulta_queue = "INSERT INTO omega_report.queue_stats (uniqueid, datetime, fecha, canal_entrada, qname, id_cola, sitio, asignacion, qevent, info1,qagent) 
				VALUES ('$uniqueid', '$chat_date', '$fecha', 'whatsapp', '$nombre_cola', '$id_cola','$sitio', '','$qevent1', '$info1', '$qagent')";
				mysqli_query($link, $consulta_queue);

			
				//asignar pausa 

				//Luego Asigna Pausa
				// $call = $asm->send_request('QueuePause',array('Interface'=>$channel,'Paused'=>'true','Reason'=>$name_reason));
				
				// $call = $asm->send_request('GetVar',array('Variable'=>'EPOCH'));
				// $family='PAUSECUSTOM/Agent';
				// $val=$reason.':'.$call['Value'];
				// write_log($val);
				// $call = $asm->send_request('DBPut',array('Family'=>$family,'Key'=>$idagente,'Val'=>$val));



			}

				

			}else{
			//si es mayor no tiene niguna interaccion
			echo "<br>";
			echo "MAYOR TIEMPO SIN INTERACCION";
			}

			
			


		

	


			

		
		}

	
		
		
		

	


		

		// usleep(200000); // Retrasa la ejecucion 200 ms

		//~ write_log(date("H:i:s")); 

?>