<?php

    include '../user_status.php';
    include '../functions/testing.php';

    /*tipo (si es nuevo=outbound, si es respuesta=answer*/
    $send_type = isset($_POST['send_type'])?$_POST['send_type']:NULL;
    write_log('SEND_TYPE '.$send_type);

    //Datos Omega

    $send_tipo = isset($_POST['tipo'])?$_POST['tipo']:NULL; write_log('Tipo : '.$send_tipo);
    $idemail = isset($_POST['idemail'])?$_POST['idemail']:NULL; write_log('Idemail : '.$idemail);
    $idemail_reenvio = isset($_POST['idemail_reenvio'])?$_POST['idemail_reenvio']:NULL; write_log('idemail_reenvio : '.$idemail_reenvio);
    $id_temp_attach = isset($_POST['id_temp_attach'])?$_POST['id_temp_attach']:$idemail; write_log('IDTEMP_ATTACH : '.$id_temp_attach);    
    $qname = isset($_POST['queue'])?$_POST['queue']:NULL;/*Nombre de la cola donde llego el correo*/ write_log('Qname: '.$qname);
    $sitio = isset($_POST['site'])?$_POST['site']:NULL;/*Numero de la cola donde llego el correo*/write_log('Sitio: '.$sitio);
    $idagente = isset($_POST['idagente'])?$_POST['idagente']:NULL;/*ID del agente que enviara el correo*/ write_log('Idagente: '.$idagente);
    $sEjecutivo = $_SESSION['nombre']; write_log('Ejecutivo: '.$sEjecutivo);
    $fecha = date("Y-m-d H:i:s"); write_log('Fecha : '.$fecha);
    $fecha_directorio = date('Ymd'); write_log('fecha_directorio: '.$fecha_directorio);

    //Datos Correo
    $send_to = isset($_POST['para'])?strtolower(trim($_POST['para'])):NULL;/*Quien lo recive*/ write_log('Send to: '.$send_to);
    $subject = isset($_POST['asunto'])?trim($_POST['asunto']):NULL;/*Asunto del correo*/ write_log('Subject: '.$subject);
    $email_from = isset($_POST['email_to'])?strtolower(trim($_POST['email_to'])):NULL;/*email_from*/ write_log('Email_from: '.$email_from);
    $cco = isset($_POST['cco'])?strtolower(trim($_POST['cco'])):NULL;/*Copia Oculta a*/ write_log('Cco: '.$cco);
    $cc = isset($_POST['cc'])?strtolower(trim($_POST['cc'])):NULL;/*Con Copia a*/ write_log('Cc: '.$cc);
    $body = isset($_POST['body'])?$body = $_POST['body']:NULL;/*Cuerpo del mensaje*/ write_log('Body: '.$body);
    $email_adjunto = isset($_POST['email_adjunto'])?$email_adjunto = $_POST['email_adjunto']:NULL;/*Cuerpo de correo al que se le esta respondiendo*/ write_log('Email Adjunto: '.$email_adjunto);
    $correo_adjunto_test = base64_decode($email_adjunto); write_log('email_adjunto: '.$email_adjunto);
    $numnegocio = isset($_POST['numnegocio'])?$_POST['numnegocio']:NULL; write_log('numnegocio: '.$numnegocio);
    $codcliente = isset($_POST['codcliente'])?$_POST['codcliente']:NULL; write_log('codcliente: '.$codcliente);


    //Para pruebas en QA usar esta opcion
    //$cod = ($codcliente === 'aop777')?true:false;

        //Cliente Turavion
       // $client = new SoapClient("http://192.168.0.207/TipoCambio/central.asmx?WSDL", array('trace' => TRUE, 'connection_timeout' => 15));
       // $params = array('Codigo'                                                                    => $codcliente);
        //$result = $client->__soapCall('validarCliente', array('parameters'                          => $params));
       // $cod = ($result->valido == 1)?true:false;
        $cod = true;


    /*VALIDACIONES*/

    /*Valida numero de cliente TURAVION*/

    // if ($codcliente == null) {
    //     $errors[] = array('codcliente' =>'Debe ingresar un código de cliente');
    // } else if (!$cod) {
    //     $errors[] = array('codcliente' => 'El código de cliente no es valido');
    // }
    //Validar inputs
    //para

    if($send_to != null){
        $temp = explode(',',$send_to);
        foreach ($temp as $key => $value){
            if (!filter_var($value, FILTER_VALIDATE_EMAIL)) {
                $errors[] = array('validatepara' => 'Email ingresado no valido');
            }
        }
    }else{

        $errors[] = array('validatepara' => 'Debe existir a lo menos un destinatario de correo');
    }

    //CC - CCo

    if($cc != null){
        $temp = explode(',',$cc);
        foreach ($temp as $key => $value){
            if (!filter_var($value, FILTER_VALIDATE_EMAIL)) {
                $errors[] = array('validatecc' => 'Email ingresado no valido');
            }
	    }
    }

    if($cco != null){
        $temp = explode(',',$cco);
        foreach ($temp as $key => $value){
            if (!filter_var($value, FILTER_VALIDATE_EMAIL)) {
                $errors[] = array('validatecco' => 'Email ingresado no valido');
            }
        }
    }

    if($subject == null){
        $errors[] = array('validasubject' => 'El Asunto esta vacío');
    }


    if(isset($errors)){
        if (count($errors) > 0) {
            header('Content-Type: application/json');
            echo json_encode($errors);
            exit();
        }
    } else {

        include("../config_sisma.php");
        mysqli_set_charset($link,'utf8');

        mysqli_select_db($link,$database);
        if(isset($qname) && isset($sitio) && isset($idagente)){

            $texto = "SELECT correo FROM sisma.queue_email WHERE nombre = '" . $qname . "' AND site = '".$sitio."' LIMIT 1 ";
            $result = mysqli_query($link,$texto);
            $row = mysqli_fetch_assoc($result);
            $from_email = $row['correo'];
            mysqli_free_result($result);

        }

		switch ($send_type)
		{	
			case 'inb': $evento='9';
						$idemail = $idemail_reenvio;
						$send_tipo = 'ENVIANDO';
				
						//Selecciono los datos del correo recibido, utilizando su id
						$texto = "SELECT correo_uuid,correo_subject,correo_date,correo_from,correo_to FROM sismareport.email_inbound WHERE id = '" . $idemail . "' LIMIT 1";
						$result = mysqli_query($link, $texto);
						$correo = mysqli_fetch_assoc($result);
						$correo_uuid = $correo['correo_uuid'];
						$correo_subject = $correo['correo_subject'];
						$correo_date = $correo['correo_date'];
						$correo_from = $correo['correo_from'];
						$correo_to = $correo['correo_to'];
						mysqli_free_result($result);
						break; 				
			case 'reenvio':	
						$evento='8';
						$idemail = $idemail_reenvio;
						$send_tipo = 'REENVIO';
				
						//Selecciono los datos del correo recibido, utilizando su id
						$texto = "SELECT correo_uuid,correo_subject,correo_date,correo_from,correo_to FROM sismareport.email_inbound WHERE id = '" . $idemail . "' LIMIT 1";
						$result = mysqli_query($link, $texto);
						$correo = mysqli_fetch_assoc($result);
						$correo_uuid = $correo['correo_uuid'];
						$correo_subject = $correo['correo_subject'];
						$correo_date = $correo['correo_date'];
						$correo_from = $correo['correo_from'];
						$correo_to = $correo['correo_to'];
						mysqli_free_result($result);
						break; 
			case 'out':	
						$evento='9';
						$send_tipo = 'OUTBOUND';
						break; 				
		}
		
		write_log('*** BODY ***');
		write_log($body);
	    $subject = mysqli_real_escape_string($link, $subject);
        
        // Primero insertamos el email para obtener su ID real
        $texto = "INSERT INTO sismareport.email_answer (`correoid_inb`,`correo_subject`,`correo_date`,`correo_from`,`correo_body`,`qname`,`sitio`,`correo_cc`,`correo_cco`,`correo_to`,`codcliente`,`numnegocio`,`idagente`,`tipo`) VALUES ('" . $idemail . "','" . $subject . "','" . $fecha . "','" . $email_from . "','" . base64_encode(trim($body)) . "','" . utf8_decode($qname) . "','" . $sitio . "','" . $cc . "','" . $cco . "','" . $send_to . "','" . $codcliente . "','" . $numnegocio . "','" . $idagente . "','".$send_tipo."')";
        write_log('LOG => INSERTO EN EMAIL_ANSWER EL CORREO A ENVIAR: ' . $texto);
        $insert_answer = mysqli_query($link, $texto);
		
		
		//Actualizo los adjuntos para relacionarlos con el email real
		if ($insert_answer) 
		{
			//obtengo el id del email insertado
			$id_insert_answer = mysqli_insert_id($link);
			
			// Obtengo el correoid_inb del email insertado
			$texto_correoid = "SELECT correoid_inb FROM sismareport.email_answer WHERE id = '".$id_insert_answer."' LIMIT 1";
			$result_correoid = mysqli_query($link, $texto_correoid);
			$email_data = mysqli_fetch_assoc($result_correoid);
			$correoid_inb_real = $email_data['correoid_inb'];
			mysqli_free_result($result_correoid);
			
			write_log('*** DEPURACIÓN ADJUNTOS ***');
			write_log('ID EMAIL INSERTADO: ' . $id_insert_answer);
			write_log('ID TEMP ATTACH ORIGINAL: ' . $id_temp_attach);
			write_log('IDEMAIL PARA INSERCIÓN: ' . $idemail);
			write_log('CORREOID_INB REAL: ' . $correoid_inb_real);
			write_log('SEND_TYPE: ' . $send_type);

			// Buscar adjuntos usando el ID temporal correcto
			// Para adjuntos, siempre usamos el $id_temp_attach que viene del POST
			$id_buscar_adjuntos = $id_temp_attach;
			write_log('BUSCANDO ADJUNTOS CON ID: ' . $id_buscar_adjuntos);

			// Primero verificamos los adjuntos existentes
			$check_query = "SELECT * FROM sismareport.email_answer_attach WHERE id_email_answer='".$id_buscar_adjuntos."'";
			$check_result = mysqli_query($link, $check_query);
			$count_before = mysqli_num_rows($check_result);
			write_log('ADJUNTOS ENCONTRADOS: ' . $count_before);
			while ($row = mysqli_fetch_assoc($check_result)) {
				write_log('ADJUNTO A ACTUALIZAR: ' . print_r($row, true));
			}
			mysqli_free_result($check_result);

			if ($count_before > 0) {
				// Actualizamos los adjuntos con ambos valores correctos:
				// - id_email_answer será el ID real del nuevo email (id de email_answer)
				// - correoid_inb será el correoid_inb del email insertado (para mantener relación con email original)
				$texto = "UPDATE sismareport.email_answer_attach SET id_email_answer='".$id_insert_answer."', correoid_inb='".$correoid_inb_real."' WHERE id_email_answer='".$id_buscar_adjuntos."'";
				$update_attach = mysqli_query($link, $texto);
				write_log('LOG => ACTUALIZO ADJUNTOS CON RELACIONES CORRECTAS: ' . $texto);
				write_log('RESULTADO UPDATE: ' . ($update_attach ? 'ÉXITO' : 'FALLÓ'));
				write_log('ADJUNTOS ACTUALIZADOS: ' . mysqli_affected_rows($link));
				
				if (!$update_attach) {
					write_log('ERROR AL ACTUALIZAR ADJUNTOS: ' . mysqli_error($link));
				}
			} else {
				write_log('NO SE ENCONTRARON ADJUNTOS PARA ACTUALIZAR');
				
				// No hay adjuntos temporales, intentar obtener del email original para respuesta/reenvío
				if (($send_tipo == 'inb' || $send_tipo == 'reenvio') && !empty($idemail_reenvio)) {
					write_log('NO HAY ADJUNTOS TEMPORALES - BUSCANDO EN EMAIL ORIGINAL: ' . $idemail_reenvio);
					$original_attach_query = "SELECT ruta, nombre, tipo FROM sismareport.email_inbound_attach WHERE correo_id='".$idemail_reenvio."'";
					$original_result = mysqli_query($link, $original_attach_query);
					
					if ($original_result) {
						$original_count = mysqli_num_rows($original_result);
						write_log('ADJUNTOS EN EMAIL ORIGINAL: ' . $original_count);
						
						if ($original_count > 0) {
							while ($attach_row = mysqli_fetch_assoc($original_result)) {
								$ruta = $attach_row['ruta'];
								$nombre = $attach_row['nombre'];
								$tipo = $attach_row['tipo'];
								
								// Insertar attachment con datos correctos
								$insert_attach_query = "INSERT INTO sismareport.email_answer_attach (id_email_answer, correoid_inb, ruta, nombre, tipo) 
														VALUES ('".$id_insert_answer."', '".$correoid_inb_real."', '".addslashes($ruta)."', '".addslashes($nombre)."', '".$tipo."')";
								$insert_result = mysqli_query($link, $insert_attach_query);
								write_log('INSERT ATTACHMENT DESDE ORIGINAL: ' . ($insert_result ? 'OK' : 'ERROR'));
								if (!$insert_result) {
									write_log('ERROR: ' . mysqli_error($link));
								}
								write_log('QUERY: ' . $insert_attach_query);
							}
						}
						mysqli_free_result($original_result);
					} else {
						write_log('ERROR AL CONSULTAR EMAIL ORIGINAL: ' . mysqli_error($link));
					}
				}
			}
            
            // Verificamos el resultado final
            $check_query = "SELECT * FROM sismareport.email_answer_attach WHERE id_email_answer='".$id_insert_answer."'";
            $check_result = mysqli_query($link, $check_query);
            write_log('ADJUNTOS DESPUÉS DEL UPDATE: ' . mysqli_num_rows($check_result));
            while ($row = mysqli_fetch_assoc($check_result)) {
                write_log('ADJUNTO ACTUALIZADO: ' . print_r($row, true));
            }
            mysqli_free_result($check_result);

			// Verificación adicional para confirmar las relaciones
			$check_query2 = "SELECT ea.id, ea.correoid_inb, eaa.id_email_answer, eaa.correoid_inb as attach_correoid_inb, eaa.nombre 
							 FROM sismareport.email_answer ea 
							 LEFT JOIN sismareport.email_answer_attach eaa ON ea.id = eaa.id_email_answer 
							 WHERE ea.id = '".$id_insert_answer."'";
			$check_result2 = mysqli_query($link, $check_query2);
			write_log('VERIFICACIÓN FINAL DE RELACIONES:');
			while ($row2 = mysqli_fetch_assoc($check_result2)) {
				write_log('RELACIÓN: email_answer.id=' . $row2['id'] . ', email_answer.correoid_inb=' . $row2['correoid_inb'] . 
						 ', attach.id_email_answer=' . $row2['id_email_answer'] . ', attach.correoid_inb=' . $row2['attach_correoid_inb'] . 
						 ', archivo=' . $row2['nombre']);
			}
			mysqli_free_result($check_result2);
		}
		
		
		if ($send_type != 'out')
		{	
			// Valido si el correo esta insertado en la estadistica
			$texto = "SELECT * FROM sismareport.queue_stats WHERE info1='".$idemail."' AND qevent = '3' order by datetime desc limit 1";
			write_log('LOG => SELECCIONO DE QSTATS EL ESTADO DEL CORREO: ' . $texto);
			$result = mysqli_query($link, $texto);
			$stats_existe = mysqli_num_rows($result);

			if ($stats_existe > 0) 
			{
				$qdata = mysqli_fetch_assoc($result);
				$uniqueid = $qdata['uniqueid'];
				$fecha = date("Y-m-d H:i:s");
				$tipo = $qdata['tipo'];
				$correo_uuid = $qdata['info1'];
				$queue_stats_id = $qdata['queue_stats_id'];
				$tiempoespera = strtotime('now') - strtotime($qdata['datetime']);
				$tiempoesperatotal = $tiempoespera + $qdata['info3'];
				mysqli_free_result($result);

				$texto = "INSERT INTO sismareport.queue_stats (uniqueid,datetime,qname,qagent,sitio,tipo,qevent,info1,info2,info3,info4,info6) ";
				$texto.= " VALUES('".$uniqueid."',now(),'" . $qname . "','" . $idagente . "','" . $sitio . "','" . $tipo . "','".$evento."','";
				$texto.= $correo_uuid."','" . $tiempoespera . "','" . $tiempoesperatotal . "','','0')";

				write_log('LOG => INSERTO EN QUEUE_STATS LA OPERACION: ' . $texto);
				$insert_stats = mysqli_query($link, $texto);
			}
			else
			{	
				$texto = "SELECT * FROM sismareport.queue_stats WHERE info1='".$idemail."' AND qevent = '2' order by datetime desc limit 1";
				write_log('LOG => SELECCIONO DE QSTATS EL ESTADO DEL CORREO: ' . $texto);
				$result = mysqli_query($link, $texto);
				$stats_existe = mysqli_num_rows($result);		

				if ($stats_existe > 0) 
				{
					$qdata = mysqli_fetch_assoc($result);
					$uniqueid = $qdata['uniqueid'];
					$fecha = date("Y-m-d H:i:s");
					$tipo = $qdata['tipo'];
					$correo_uuid = $qdata['info1'];
					$queue_stats_id = $qdata['queue_stats_id'];
					$tiempoespera = strtotime('now') - strtotime($qdata['datetime']);
					$tiempoesperatotal = $tiempoespera + $qdata['info3'];
					mysqli_free_result($result);

					$texto = "INSERT INTO sismareport.queue_stats (uniqueid,datetime,qname,qagent,sitio,tipo,qevent,info1,info2,info3,info4,info6) ";
					$texto.= " VALUES('".$uniqueid."',now(),'" . $qname . "','" . $idagente . "','" . $sitio . "','" . $tipo . "','3','";
					$texto.= $correo_uuid."','" . $tiempoespera . "','" . $tiempoesperatotal . "','','0')";

					write_log('LOG => INSERTO EN QUEUE_STATS LA OPERACION: ' . $texto);
					$insert_stats = mysqli_query($link, $texto);

					$texto = "INSERT INTO sismareport.queue_stats (uniqueid,datetime,qname,qagent,sitio,tipo,qevent,info1,info2,info3,info4,info6) ";
					$texto.= " VALUES('".$uniqueid."',now(),'" . $qname . "','" . $idagente . "','" . $sitio . "','" . $tipo . "','".$evento."','";
					$texto.= $correo_uuid."','" . '0' . "','" . $tiempoesperatotal . "','','0')";		

					write_log('LOG => INSERTO EN QUEUE_STATS LA OPERACION: ' . $texto);
					$insert_stats = mysqli_query($link, $texto);
				}

			}


			$texto = "UPDATE sismareport.report_email SET estadoatencion='ENVIANDO', agente='" . $sEjecutivo . "',duracion='" . $tiempoesperatotal . "'  WHERE id_email_inbound = '" . $idemail . "'";
											write_log('LOG => ACTUALIZO REPORT_EMAIL: ' . $texto);
											$update_report = mysqli_query($link, $texto);
		}
		else
		{	
				$texto = "INSERT INTO sismareport.queue_stats (uniqueid,datetime,qname,qagent,sitio,tipo,qevent,info1,info2,info3,info4,info6) ";
				$texto.= " VALUES('".$idemail."',now(),'" . $qname . "','" . $idagente . "','" .$sitio. "','SALIDA','".$evento."','";
				$texto.= $idemail."','0','0','','0')";

				write_log('LOG => INSERTO EN QUEUE_STATS LA OPERACION: ' . $texto);
				$insert_stats = mysqli_query($link, $texto);		
		}
		
		$success  = array('success' => 'ok');
        header('Content-Type: application/json');
        echo json_encode($success);		
		
	   /*	
        // Valido si el correo ya fue Finalizado
        mysqli_select_db($link,$db_report);

        $texto = "SELECT correoid_inb FROM sismareport.email_answer WHERE correoid_inb = '" . $idemail . "' AND tipo = 'FINALIZAR' ";
        write_log('LOG => SELECCIONO CORREO EN EMAIL_ANSWER, VALIDO SI FINALIZO: ' . $texto);
        $result = mysqli_query($link, $texto);
        $existe_email = mysqli_num_rows($result);

        if ($existe_email > 0) {
            $errors[] = array('emailexite' => 'El correo ya fue respondido en el sistema');
            header('Content-Type: application/json');
            echo json_encode($errors);
            exit();
        } else {
             // si es una respuesta de correo desde omega
            if($send_type == 'answer') {
                $subject = mysqli_real_escape_string($link, $subject);

                $texto = "INSERT INTO sismareport.email_answer (`correoid_inb`,`correo_subject`,`correo_date`,`correo_from`,`correo_body`,`qname`,`sitio`,`correo_cc`,`correo_cco`,`correo_to`,`codcliente`,`numnegocio`,`idagente`,`tipo`) 
                  VALUES ('" . $idemail . "','" . $subject . "','" . $fecha . "','" . $email_from . "','" . base64_encode(trim($body)) . "','" . utf8_decode($qname) . "','" . $sitio . "','" . $cc . "','" . $cco . "','" . $send_to . "','" . $codcliente . "','" . $numnegocio . "','" . $idagente . "','".$send_tipo."')";
                write_log('LOG => INSERTO EN EMAIL_ANSWER 2 EL CORREO A ENVIAR: ' . $texto);

                $insert_answer = mysqli_query($link, $texto);

            // si es un envio de correo desde omega
            } else {
                write_log('TIPO: '.$send_type);
                $subject = mysqli_real_escape_string($link,$subject);

                $texto = "INSERT INTO sismareport.email_answer (`correoid_inb`,`correo_subject`,`correo_date`,`correo_from`,`correo_body`,`qname`,`sitio`,`correo_cc`,`correo_cco`,`correo_to`,`codcliente`,`numnegocio`,`idagente`,`tipo`) 
                  VALUES ('" . $idemail . "','" . $subject . "','" . $fecha . "','" . $from_email . "','" . base64_encode(trim($body)) . "','" . utf8_decode($qname) . "','" . $sitio . "','" . $cc . "','" . $cco . "','" . $send_to . "','" . $codcliente . "','" . $numnegocio . "','" . $idagente . "','".$send_tipo."')";
                write_log('LOG => INSERTO EN EMAIL_ANSWER 1 EL CORREO A ENVIAR: ' . $texto);

                $insert_answer = mysqli_query($link, $texto);
            }
            // Valido que correo fue insertado correctamente

            if ($insert_answer) {
                  //obtengo el id del email insertado
                 $id_insert_answer = mysqli_insert_id($link);

                //Actualizo con el ID Insert y correoid_inb real los Attach Answer
                $texto = "SELECT correoid_inb FROM sismareport.email_answer WHERE id = '".$id_insert_answer."' LIMIT 1";
                $result = mysqli_query($link, $texto);
                $email_data = mysqli_fetch_assoc($result);
                $correoid_inb_real = $email_data['correoid_inb'];
                mysqli_free_result($result);

                $texto = "UPDATE sismareport.email_answer_attach SET id_email_answer='".$id_insert_answer."', correoid_inb='".$correoid_inb_real."' WHERE id_email_answer='".$id_temp_attach."' and correoid_inb = '".$idemail."' ";
                $update_attach = mysqli_query($link, $texto);
                write_log('LOG => ACTUALIZO LOS ID ATTACH CON VALORES REALES: ' . $texto);

                // Valido si el correo es una respuesta y no un envio nuevo
                if ($send_type === 'answer') {
                    //Selecciono los datos del correo recibido, utilizando su id
                    $texto = "SELECT correo_uuid,correo_subject,correo_date,correo_from,correo_to FROM sismareport.email_inbound WHERE id = '" . $idemail . "' LIMIT 1";
                    $result = mysqli_query($link, $texto);
                    $correo = mysqli_fetch_assoc($result);
                    $correo_uuid = $correo['correo_uuid'];
                    $correo_subject = $correo['correo_subject'];
                    $correo_date = $correo['correo_date'];
                    $correo_from = $correo['correo_from'];
                    $correo_to = $correo['correo_to'];
                    mysqli_free_result($result);

                    // Valido si el correo esta insertado en la estadistica
                    $texto = "SELECT * FROM sismareport.queue_stats WHERE info1 = '" . $correo_uuid . "' AND qevent = '3' order by datetime desc limit 1";
                    write_log('LOG => SELECCIONO DE QSTATS EL ESTADO DEL CORREO: ' . $texto);
                    $result = mysqli_query($link, $texto);
                    $stats_existe = mysqli_num_rows($result);

                    if ($stats_existe > 0) {

                        $qdata = mysqli_fetch_assoc($result);
                        $uniqueid = $qdata['uniqueid'];
                        $fecha = date("Y-m-d H:i:s");
                        $tipo = $qdata['tipo'];
                        $correo_uuid = $qdata['info1'];
                        $queue_stats_id = $qdata['queue_stats_id'];
                        $tiempoespera = strtotime('now') - strtotime($qdata['datetime']);
                        $tiempoesperatotal = $tiempoespera + $qdata['info3'];
                        mysqli_free_result($result);

                        // AGREGO ESTADISTICA - SI ES FINALIZAR QEVENT 9, SI ES RESPONDER QEVENT 6
                        if ($send_tipo=='FINALIZAR') {
							$texto = "INSERT INTO sismareport.queue_stats (uniqueid,datetime,qname,qagent,sitio,tipo,qevent,info1,info2,info3,info4,info6) ";
							$texto.= " VALUES('".$uniqueid."',now(),'" . $qname . "','" . $idagente . "','" . $sitio . "','" . $tipo . "','9','";
							$texto.= $correo_uuid."','" . $tiempoespera . "','" . $tiempoesperatotal . "','','0')";
						} elseif ($send_tipo=='RESPONDER') {
							$texto = "INSERT INTO sismareport.queue_stats (uniqueid,datetime,qname,qagent,sitio,tipo,qevent,info1,info2,info3,info4,info6) ";
							$texto.= " VALUES('".$uniqueid."',now(),'" . $qname . "','" . $idagente . "','" . $sitio . "','" . $tipo . "','6','";
							$texto.= $correo_uuid."','" . $tiempoespera . "','" . $tiempoesperatotal . "','','0')";
						} else {
							$texto = "INSERT INTO sismareport.queue_stats (uniqueid,datetime,qname,qagent,sitio,tipo,qevent,info1,info2,info3,info4,info6) ";
							$texto.= " VALUES('".$uniqueid."',now(),'" . $qname . "','" . $idagente . "','" . $sitio . "','" . $tipo . "','9','";
							$texto.= $correo_uuid."','" . $tiempoespera . "','" . $tiempoesperatotal . "','','0')";
						}

                        write_log('LOG => INSERTO EN QUEUE_STATS LA OPERACION: ' . $texto);
                        $insert_stats = mysqli_query($link, $texto);

                        if ($insert_stats) {
                            $id_insert_stats = mysqli_insert_id($link);

                            // ACTUALIZO ESTADISTICAS ANTERIORES
                            $texto = "UPDATE sismareport.queue_stats SET info6='1' WHERE queue_stats_id='" . $queue_stats_id . "' ";
                            write_log('LOG => ACTUALIZO ESTADISTICAS ANTERIORES: ' . $texto);

                            $update_stats = mysqli_query($link, $texto);

                            if ($update_stats) {

								if ($send_tipo=='RESPONDER') {
									$texto = "UPDATE sismareport.report_email SET estadoatencion='PENDIENTE', agente='" . $sEjecutivo . "',`duracion`='" . $tiempoesperatotal . "'  WHERE id_email_inbound = '" . $idemail . "'";
									write_log('LOG => ACTUALIZO REPORT_EMAIL: ' . $texto);
									$update_report = mysqli_query($link, $texto);
									if ($update_report) {
										mysqli_select_db($link, $db_report);
										$texto = "UPDATE sismareport.email_inbound SET state = 6,idagente='".$idagente."' WHERE id ='" . $idemail . "'";
										write_log('LOG => ACTUALIZO EMAIL_INBOUND: ' . $texto);
										$update_inbound = mysqli_query($link, $texto);
										if ($update_inbound) {
											write_log('LOG => CORREO ALMACENADO OK ');

											$success  = array('success' => 'ok');
											header('Content-Type: application/json');
											echo json_encode($success);

										} else { //Validate $update_inbound
											$error  = array('error_db' => 'No se ha podido actualizar el estado del correo de entrada.');
											header('Content-Type: application/json');
											echo json_encode($error);
											exit();
										}

									} else { // Validate $update_report
										$error  = array('error_db' => 'No se ha podido actualizar el estado en el reporte');
										header('Content-Type: application/json');
										echo json_encode($error);
										exit();
									}									
								
								} else { //FINALIZAR

									// ACTUALIZO EL ESTADO EN QUEUE_MEMBER
									$texto = "UPDATE sisma.queue_member SET last_event='9', date_last_event=now() WHERE membername='" . $idagente . "' AND queue_name = '".$qname."'";
									write_log('LOG => ACTUALIZO QUEUE_MEMBER: ' . $texto);
									$update_member = mysqli_query($link, $texto);

									if ($update_member) {
										$texto = "UPDATE sismareport.report_email SET estadoatencion='ENVIANDO', agente='" . $sEjecutivo . "',duracion='" . $tiempoesperatotal . "'  WHERE id_email_inbound = '" . $idemail . "'";
										write_log('LOG => ACTUALIZO REPORT_EMAIL: ' . $texto);
										$update_report = mysqli_query($link, $texto);
										if ($update_report) {
											mysqli_select_db($link, $db_report);
											$texto = "UPDATE sismareport.email_inbound SET state = 4 WHERE id ='" . $idemail . "'";
											write_log('LOG => ACTUALIZO EMAIL_INBOUND: ' . $texto);
											$update_inbound = mysqli_query($link, $texto);
											if ($update_inbound) {
												write_log('LOG => CORREO ALMACENADO OK ');

												$success  = array('success' => 'ok');
												header('Content-Type: application/json');
												echo json_encode($success);


											} else { //Validate $update_inbound
												$error  = array('error_db' => 'No se ha podido actualizar el estado del correo de entrada.');
												header('Content-Type: application/json');
												echo json_encode($error);
												exit();
											}

										} else { // Validate $update_report
											$error  = array('error_db' => 'No se ha podido actualizar el estado en el reporte');
											header('Content-Type: application/json');
											echo json_encode($error);
											exit();
										}
									} else {// Validate $update_member
										$error  = array('error_db' => 'No se ha podido actualizar el estado del correo en tiempo real.');
										header('Content-Type: application/json');
										echo json_encode($error);
										exit();
									}
								}
  
                            } else { //Validate $update_stats
                                $error  = array('error_db' => 'Hubo un problema al agregar a la estadistica');
                                header('Content-Type: application/json');
                                echo json_encode($error);
                                exit();
                            }

                        } else { //Validate Insert Stats
                            $error  = array('error_db' => 'El email enviado con ID: "'.$id_insert_answer.'" no pudo ser insertado en la estadistica');
                            header('Content-Type: application/json');
                            echo json_encode($error);
                            exit();
                        }

                    } else { //Validate Stats Existe
                        $error  = array('error_db' => 'Este correo ya fue respondido desde el sistema Omega');
                        header('Content-Type: application/json');
                        echo json_encode($error);
                        exit();
                    }
                } else { //Valida si Type = Answer
                    write_log('NO ES DE TIPO ANSWER');

                    $texto = "INSERT INTO sismareport.queue_stats (uniqueid,datetime,qname,qagent,sitio,tipo,qevent,info1,info6) VALUES ('".$idemail."',now(),'".$qname."','".$idagente."','".$sitio."','".$send_type."','9','".$idemail."','0')";
                    write_log('STATS NO ANSWER: '.$texto);
                    $insert_stats_out = mysqli_query($link, $texto);

                    if ($insert_stats_out) {
                        $success  = array('success' => 'ok');
                        header('Content-Type: application/json');
                        echo json_encode($success);
                    } else {
                        $query = "DELETE FROM sismareport.email_answer WHERE id = $id_insert_answer";
                        $delete_answer = mysqli_query($link,$query);
                        $error  = array('error_db' => 'El correo con ID: "'.$id_insert_answer.'" no ha podido ser enviado');
                        header('Content-Type: application/json');
                        echo json_encode($error);
                        exit();
                    }
                }
            } else { // Valida insert answer
                $error  = array('error_db' => 'El correo no ha podido ser enviado');
                header('Content-Type: application/json');
                echo json_encode($error);
                exit();
            }
        }// END Secundary Else
		*/
    }// END Main ELse
?>