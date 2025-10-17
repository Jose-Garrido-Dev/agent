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

	// $link_omega=mysqli_connect($db_server_2, $db_user_2, $db_pass_db_2);
	// if (!$link_omega) {
	// 	write_log("Error: No se pudo conectar a OMEGA. Errno: " . mysqli_connect_errno() . PHP_EOL);
	// 	exit;
	// }
	// mysqli_select_db($link_omega,$db_2);

	// $link_sisma=mysqli_connect($db_server_3, $db_user_3, $db_pass_db_3);
	// if (!$link_sisma) {
	// 	write_log ("Error: No se pudo conectar a SISMAREPORT. Errno: " . mysqli_connect_errno() . PHP_EOL);
	// 	exit;
	// }
	// mysqli_select_db($link_sisma,$db_3);

	// while (1) {

	// 	mysqli_ping($link_report);
	// 	mysqli_ping($link_omega);
	// 	mysqli_ping($link_sisma);







	
		
		//Obtiene uniqueid de todos los chat que esten en estado terminado (2) y en estadistica no procesada (0)
	
		$consulta_chats = "SELECT uniqueid, estado, estadistica, fecha_hora_inicio, TIMESTAMPDIFF(SECOND,fecha_hora_inicio, fecha_hora_termino) as duracion FROM omega_report.whatsapp where estado = 2 and estadistica = 0";
		$result_chats = mysqli_query($link, $consulta_chats);

		while ($fila_chats = mysqli_fetch_assoc($result_chats)) {
			echo "<br>";
			$uniqueid = $fila_chats['uniqueid'];
			$fecha_hora_inicio = $fila_chats['fecha_hora_inicio'];
			echo "UNIQUEID: ". $uniqueid;
			
			$duracion = $fila_chats['duracion'];
			echo "<br>";
			echo "DURACION: ".$duracion;
			//agregamos la duracion en segundos
			$consulta1 = "SELECT * FROM omega_report.ws_inbound  WHERE uniqueid = '".$uniqueid . "' order by id asc limit 1";
			$result_1 = mysqli_query($link, $consulta1);
			$fila_1 = mysqli_fetch_array($result_1);
			
			
  
			$id_agente = $fila_1['id_agente'];
			$nombre_agente = $fila_1['nombre_agente'];
			$asignacion = $fila_1['fecha_hora'];
			echo "<br>";
			echo "ASIGNACION: ". $asignacion;

			$row_cnt = mysqli_num_rows($result_1);
			if ($row_cnt > 0) {

			$consulta_chats = "select TIMESTAMPDIFF(SECOND,'$fecha_hora_inicio', '$asignacion') as tiempo_cola";
			$result_chats1 = mysqli_query($link, $consulta_chats);
			$fila_chats1 = mysqli_fetch_array($result_chats1);
			$row_cnt = mysqli_num_rows($result_chats1);
			
			
				$tiempo_cola = $fila_chats1['tiempo_cola'];						
			
				echo "<br>";
				echo "TIEMPO COLA: ". $tiempo_cola;
				$consulta_chats_duracion  =   "UPDATE omega_report.whatsapp SET duracion='".$duracion . "',tiempo_cola='".$tiempo_cola . "', id_agente= '".$id_agente . "', nombre_agente= '".$nombre_agente . "', transferencia= '0' WHERE uniqueid = '".$uniqueid . "'";
				mysqli_query($link, $consulta_chats_duracion);

				
			}else{
				$consulta_chats_duracion  =   "UPDATE omega_report.whatsapp SET duracion='".$duracion . "',tiempo_cola='".$duracion . "', id_agente= '".$id_agente . "', nombre_agente= '".$nombre_agente . "', transferencia= '0' WHERE uniqueid = '".$uniqueid . "'";
				mysqli_query($link, $consulta_chats_duracion);
			}


			
			//Obtiene la suma de todos los tiempos de escritura y tiempos de respuesta de la tabla ws_message. (comparar este tiempo con la resta de fecha_hora_inicio y fecha_hora_termino, si son distintos estadística=3)
			$consulta_suma = "SELECT sum(tiempo_resp) AS tiempo_respuesta, sum(tiempo_escritura) AS tiempo_escritura FROM omega_report.ws_message where uniqueid = '$uniqueid'";
			$result_suma = mysqli_query($link, $consulta_suma);
			$fila_suma = mysqli_fetch_array($result_suma);
			$tiempo_resp = $fila_suma['tiempo_respuesta'];
			echo "<br>";	
			echo "TIEMPO TOTAL RESPUESTA: ".$tiempo_resp;
			
				
			$tiempo_escr = $fila_suma['tiempo_escritura'];
			echo "<br>";	
			echo "TIEMPO TOTAL ESCRITURA: ".$tiempo_escr;
			$tiempo_total = $tiempo_resp + $tiempo_escr;
			echo "<br>";	
			echo "TIEMPO TOTAL: ".$tiempo_total;

			$consulta_chats_tiempos  =   "UPDATE omega_report.whatsapp SET tiempo_escritura='".$tiempo_escr . "',tiempo_resp='".$tiempo_resp . "' WHERE uniqueid = '".$uniqueid . "'";
			mysqli_query($link, $consulta_chats_tiempos);
			echo "<br>";	
			


			//condicion que  compara los tiempos de escritura y respuesta con los del chat
			if ($tiempo_total == $duracion ) {
				echo "<br>";	
				echo "LOS TIEMPO SON IGUALES ESTADISTICA SIN PROBLEMAS";
				//en caso de que los tiempo sea iguales que se hace?
				// $consulta = "UPDATE omega_report.chats SET estadistica = ? WHERE uniqueid = '$uniqueid'";
				// $result = mysqli_query($link, $consulta);
			
			}else{
				echo "<br>";	
				echo "LOS TIEMPO SON DISINTOS ESTADISTICA CON PROBLEMAS";
				$consulta = "UPDATE omega_report.whatsapp SET estadistica = 3 WHERE uniqueid = '$uniqueid'";
				$result = mysqli_query($link, $consulta);
			}

			//Cuenta la cantidad de registros existentes en chat_inbound con el mismo uniqueid y le reste 1.
			$consulta_chats = "SELECT COUNT(*) - 1 FROM omega_report.ws_inbound where uniqueid = '$uniqueid'";

	
		}

		
	
		$consulta_inbound = "SELECT id,uniqueid FROM omega_report.ws_inbound";
		$result_inbound = mysqli_query($link, $consulta_inbound);
		
		
		while ($fila_inbound = mysqli_fetch_assoc($result_inbound)) {
			$uniqueid = $fila_inbound['uniqueid'];
			$id = $fila_inbound['id'];
			//Obtiene la suma de todos los tiempos de escritura y tiempos de respuesta de la tabla chat_message. (comparar este tiempo con la resta de fecha_hora_inicio y fecha_hora_termino, si son distintos estadística=3)
			$consulta_suma2 = "SELECT sum(tiempo_resp) AS tiempo_respuesta, sum(tiempo_escritura) AS tiempo_escritura FROM omega_report.ws_message where uniqueid = '$uniqueid' and id_inbound = '$id'";
			$result_suma2 = mysqli_query($link, $consulta_suma2);
			$fila_suma2 = mysqli_fetch_array($result_suma2);
			$tiempo_resp = $fila_suma2['tiempo_respuesta'];
			$tiempo_escr = $fila_suma2['tiempo_escritura'];
			$tiempo_inbound = $tiempo_resp + $tiempo_escr;
			echo "<br>";
			

			$consulta_chats_tiempos  =   "UPDATE omega_report.ws_inbound SET tiempo_escritura='$tiempo_escr',tiempo_respuesta='".$tiempo_resp . "',tiempo_total='".$tiempo_inbound . "' WHERE uniqueid = '$uniqueid' and id = '$id'";
			mysqli_query($link, $consulta_chats_tiempos);
			echo "<br>";
			
			
			

			}

		

		// usleep(200000); // Retrasa la ejecucion 200 ms

		//~ write_log(date("H:i:s")); 
	// }

	// mysqli_close($link_omega);
	// mysqli_close($link_report);
	// mysqli_close($link_sisma);

// }
?>