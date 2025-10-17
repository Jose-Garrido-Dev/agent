<?php
include './user_status.php';
include './functions/testing.php';

$sEjecutivo = $_SESSION['nombre'];
$idagente = $_SESSION['idagente'];
$sAnexo = $_SESSION['anexo'];

$idemail = '0'; 
if (isset($_REQUEST['idemail'])) {
    $idemail = $_REQUEST['idemail'];
}

include("./config_sisma.php");

// Función para decodificar contenido de email con detección de charset
function decode_email_content($encoded_content) {
    $decoded = base64_decode($encoded_content);
    
    // Detectar si contiene charset en el contenido HTML
    if (strpos($decoded, 'charset=iso-8859-1') !== false) {
        write_log('Email IMAP detectado con charset iso-8859-1, aplicando conversión UTF-8');
        $decoded = mb_convert_encoding($decoded, 'UTF-8', 'ISO-8859-1');
    } elseif (strpos($decoded, 'charset=') !== false) {
        // Extraer charset específico
        if (preg_match('/charset=([^"\';\s>]+)/i', $decoded, $matches)) {
            $charset = $matches[1];
            write_log('Email detectado con charset: ' . $charset);
            if (strtolower($charset) !== 'utf-8') {
                $decoded = mb_convert_encoding($decoded, 'UTF-8', $charset);
            }
        }
    } else {
        // Para emails simples sin especificar charset, verificar si necesita utf8_encode
        if (!mb_check_encoding($decoded, 'UTF-8')) {
            write_log('Email sin charset específico, aplicando utf8_encode');
            $decoded = utf8_encode($decoded);
        }
    }
    
    return $decoded;
}
//Reviso si existe evento 3 info6 0 para este correo, y si agente tiene asignado el correo.
$texto = "SELECT * FROM sismareport.queue_stats WHERE info1 = '".$idemail."' AND qevent='2' and qagent='".$idagente."' order by datetime desc limit 1";
write_log($texto);
$result = mysqli_query($link,$texto);
$cantidad_contestando = mysqli_num_rows($result);
write_log("Cant={$cantidad_contestando}");
$qdata  = mysqli_fetch_assoc($result);
//Obtengo ID unico temporal para incluir los Attach de esta respuesta.
$id_temp_attach=$qdata['queue_stats_id'];
mysqli_free_result($result);

//Correo es del agente y esta en etapa de contestar correo
if ($cantidad_contestando>0) 
{	
	//Revisar si tiene una respuesta en Answer
	$texto = "Select sitio,qname,correo_subject,correo_date,correo_from,correo_to,correo_cc,correo_body ";
	write_log($texto);
	//$texto.= " from sismareport.email_answer where correoid_inb='".$idemail."' order by correo_date desc limit 1";
	// LO DEJO ASI PARA QUE NO ENCUENTRE LA RESPUESTA
	$texto.= " from sismareport.email_answer where correoid_inb='0' order by correo_date desc limit 1"; 
	$result = mysqli_query($link,$texto);
	$cantidad_answer=mysqli_num_rows($result);

	if ($cantidad_answer>0) {
		
		$fila = mysqli_fetch_assoc($result);
		
		$email_subject = $fila['correo_subject'];
		write_log('SUBJECT :'. $email_subject);
		
		//$email_body = utf8_encode(base64_decode($fila['correo_body']));
		$email_body = decode_email_content($fila['correo_body']);
		write_log('BODY :'. $email_body);
		
		$email_dateinb = $fila['correo_date'];
		$email_from = $fila['correo_from'];
		$email_qname = utf8_encode($fila['qname']);
		$email_id = $idemail;
		$email_cc = $fila['correo_cc'];
		$email_to = $fila['correo_to'];
		$email_site = $fila['sitio'];
		mysqli_free_result($result);


		/*------OBTENGO EL FROM ORIGINAL------------------------------------------------------------*/
		$texto = "SELECT correo_from,correo_to ";
		$texto.= " FROM sismareport.email_inbound WHERE id='".$idemail."'";

		$result = mysqli_query($link,$texto);
		$fila = mysqli_fetch_assoc($result);
		$email_from_original = $fila['correo_from'];
		$email_to_original = $fila['correo_to'];

	} 
	else 
	{
	//No tiene respuesta ANSWER. Obtiene Datos de Correo Original

		/*------SELECCIONAR DATOS DEL CORREO------------------------------------------------------------*/
		$texto = "SELECT correo_id, correo_subject, correo_date, correo_from, qname,id,correo_cc,correo_to,sitio,correo_body ";
		$texto.= " FROM sismareport.email_inbound WHERE id='".$idemail."'";

		$result = mysqli_query($link,$texto);
		$fila = mysqli_fetch_array($result);
		write_log(print_r($fila,1));
		//$email_body = utf8_encode(base64_decode($fila["9"]));
		$email_body = decode_email_content($fila["9"]);
		$email_body_2 = $fila["9"];
		write_log('BODY :'. $email_body);
		$email_idchain = $fila["0"];
		$email_subject = $fila["1"];
		write_log('SUBJECT :'. $email_subject);
		$email_dateinb = $fila["2"];
		$email_from = $fila["3"];
		$email_from_original = $email_from;
		$email_qname = utf8_encode($fila["4"]);
		$email_id = $fila["5"];
		$email_cc = $fila["6"];
		$email_to = $fila["7"];
		$email_site = $fila["8"];
		mysqli_free_result($result);

	}


	//TEMPORAL PARA PROBAR RESPUESTA DESDE BODY DE ANSWER
	//~ $texto = "SELECT correo_body
			  //~ FROM email_answer
			  //~ WHERE correoid_inb=" . $idemail;
	//~ $result = mysqli_query($link,$texto);
	//~ $fila = mysqli_fetch_assoc($result);
	//~ $email_body = utf8_encode(base64_decode($fila["correo_body"]));
	//~ mysqli_free_result($result);
	//FIN TEMPORAL PARA PROBAR RESPUESTA DESDE BODY DE ANSWER


	$email_attach = array();
	/*-------SELECCIONAR ARCHIVOS ADJUNTOS ORIGINALES-----------------------------------------*/
	$texto = "SELECT ruta
			  FROM sismareport.email_inbound_attach
				WHERE correo_id='".$idemail."'";

	write_log($texto);

	$result = mysqli_query($link,$texto);
	while ($fila = mysqli_fetch_array($result)) {
		$ruta = $fila["0"];
		$rutacompleta = explode("/", $ruta);
		$cant = count($rutacompleta);
		$pos = strpos($rutacompleta[$cant - 1], '-');
		$nombrearchivo = substr($rutacompleta[$cant - 1], $pos + 1);
		$extension = strtolower(pathinfo($nombrearchivo, PATHINFO_EXTENSION));

		// Si es imagen, mostrar como miniatura, sino como enlace normal
		if (in_array($extension, ['jpg', 'jpeg', 'png', 'gif', 'bmp', 'webp'])) {
			// Miniatura de imagen en formato uniforme
			$email_attach[] = '<div style="display: inline-block; margin: 8px; vertical-align: top;">';
			$email_attach[] = '<a href="file_download.php?id_file=' . urlencode($ruta) . '&nombre=' . urlencode($nombrearchivo) . '" target="_blank" style="text-decoration: none;">';
			$email_attach[] = '<div style="width: 90px; height: 90px; border: 2px solid #ddd; border-radius: 10px; overflow: hidden; background: #faf9f8ff; display: flex; align-items: center; justify-content: center; box-shadow: 0 3px 6px rgba(0,0,0,0.15); position: relative;">';
			$email_attach[] = '<img src="file_download.php?id_file=' . urlencode($ruta) . '&nombre=' . urlencode($nombrearchivo) . '" alt="' . htmlspecialchars($nombrearchivo) . '" style="width: 100%; height: 100%; object-fit: cover;">';
			$email_attach[] = '<div style="position: absolute; bottom: 2px; right: 2px; background: rgba(255,255,255,0.9); border-radius: 3px; padding: 2px; width: 18px; height: 18px; display: flex; align-items: center; justify-content: center;">';
			$email_attach[] = '<img src="./imagenes/descargar.png" alt="Descargar" style="width: 14px; height: 14px; pointer-events: none;">';
			$email_attach[] = '</div>';
			$email_attach[] = '</div>';
			$email_attach[] = '<div style="font-size: 11px; text-align: center; margin-top: 5px; color: #666; max-width: 90px; overflow: hidden; text-overflow: ellipsis; white-space: nowrap; font-weight: 500;">' . htmlspecialchars($nombrearchivo) . '</div>';
			$email_attach[] = '</a>';
			$email_attach[] = '</div>';
		} else {
			// Archivo con icono según su tipo - MISMO TAMAÑO que imágenes
			$icono = '📄'; // Icono por defecto
			switch(strtolower($extension)) {
				case 'pdf': $icono = '📋'; break;
				case 'doc': case 'docx': $icono = '📝'; break;
				case 'xls': case 'xlsx': $icono = '📊'; break;
				case 'ppt': case 'pptx': $icono = '📈'; break;
				case 'zip': case 'rar': case '7z': $icono = '🗜️'; break;
				case 'mp3': case 'wav': case 'flac': $icono = '🎵'; break;
				case 'mp4': case 'avi': case 'mkv': $icono = '🎬'; break;
				case 'txt': $icono = '📃'; break;
				default: $icono = '📄'; break;
			}
			
			$email_attach[] = '<div style="display: inline-block; margin: 8px; vertical-align: top;">';
			$email_attach[] = '<a href="file_download.php?id_file=' . urlencode($ruta) . '&nombre=' . urlencode($nombrearchivo) . '" target="_blank" style="text-decoration: none;">';
			$email_attach[] = '<div style="width: 90px; height: 90px; border: 2px solid #ddd; border-radius: 10px; background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%); display: flex; flex-direction: column; align-items: center; justify-content: center; cursor: pointer; box-shadow: 0 3px 6px rgba(0,0,0,0.15); transition: transform 0.2s; position: relative;">';
			$email_attach[] = '<div style="font-size: 36px; margin-bottom: 5px;">' . $icono . '</div>';
			$email_attach[] = '<div style="font-size: 11px; color: #666; text-transform: uppercase; font-weight: bold; letter-spacing: 1px; padding: 2px 6px; background: rgba(255,255,255,0.8); border-radius: 4px;">' . strtoupper($extension) . '</div>';
			$email_attach[] = '<div style="position: absolute; bottom: 2px; right: 2px; background: rgba(255,255,255,0.9); border-radius: 3px; padding: 2px; width: 18px; height: 18px; display: flex; align-items: center; justify-content: center;">';
			$email_attach[] = '<img src="./imagenes/descargar.png" alt="Descargar" style="width: 14px; height: 14px; pointer-events: none;">';
			$email_attach[] = '</div>';
			$email_attach[] = '</div>';
			$email_attach[] = '<div style="font-size: 11px; text-align: center; margin-top: 5px; color: #666; max-width: 90px; overflow: hidden; text-overflow: ellipsis; white-space: nowrap; font-weight: 500;">' . htmlspecialchars($nombrearchivo) . '</div>';
			$email_attach[] = '</a>';
			$email_attach[] = '</div>';
		}
	}
	mysqli_free_result($result);
	/*-------GUARDAR ARCHIVOS ADJUNTOS PARA ENVIAR-----------------------------------------*/

	$texto = "SELECT id,nombre
			  FROM sismareport.email_answer_attach
			  WHERE id_email_answer='".$id_temp_attach."'";

	write_log($texto);

	$result = mysqli_query($link,$texto);
	$atachados = array();
	while ($fila = mysqli_fetch_array($result)) {
		$atachados[] = $fila;
	}
	mysqli_free_result($result);
	/*-------------------------------------------------------------------------------*/
	mysqli_select_db($link,$database);
	/*-------SELECCIONA FIRMA DE CORREO----------------------------------------------------*/
	$texto = "SELECT html_enviar
			  FROM sisma.signature
			  WHERE queue='" . $email_qname . "' AND site='" . $email_site . "'";
	$result = mysqli_query($link,$texto);
	$row = mysqli_fetch_array($result);
	$firma_correo = ($row && isset($row[0])) ? $row[0] : '';
	mysqli_free_result($result);
	/*-----------------------------------------------------------------------------------------*/
	/*separa la fecha y la hora*/
	$emaildateinb = explode(" ", $email_dateinb);
	$emaildate = $emaildateinb[0];
	$emailhour = $emaildateinb[1];

/*
$resp='';
$resp.='<b>Enviado el: </b>'.$email_dateinb.'<br>';
$resp.='<b>Asunto: </b>'.htmlspecialchars(utf8_encode($email_subject), ENT_QUOTES).'<br><br>';
$body_reemplazo=str_replace('<![if !supportLists]>',' ',$email_body);
$body_reemplazo=str_replace('<![endif]>',' ',$body_reemplazo);	
$resp.=$body_reemplazo;
echo $resp;
*/
$body_reemplazo=str_replace('<![if !supportLists]>',' ',$email_body);
$body_reemplazo=str_replace('<![endif]>',' ',$body_reemplazo);

// CONSTRUIR TODA LA CONVERSACIÓN (CORREOS ENTRANTES + RESPUESTAS)
$conversacion_completa = '';
$adjuntos_respuestas = array(); // Array para almacenar adjuntos de respuestas

// 1. OBTENER EL CORREO RAÍZ DE LA CONVERSACIÓN
$correo_raiz = $idemail;
$texto_raiz = "SELECT correoid_padre FROM sismareport.email_inbound WHERE id = '".$idemail."' AND es_respuesta = 1";
$result_raiz = mysqli_query($link, $texto_raiz);
if ($result_raiz && mysqli_num_rows($result_raiz) > 0) {
    $fila_raiz = mysqli_fetch_array($result_raiz);
    if (!empty($fila_raiz['correoid_padre'])) {
        $correo_raiz = $fila_raiz['correoid_padre'];
    }
}
mysqli_free_result($result_raiz);
write_log('Correo raíz de la conversación: ' . $correo_raiz);

// 2. OBTENER TODOS LOS CORREOS DE LA CONVERSACIÓN (ENTRANTES)
$texto_conversacion = "SELECT id, correo_subject, correo_date, correo_from, correo_to, correo_cc, correo_body, es_respuesta, correoid_padre 
                       FROM sismareport.email_inbound 
                       WHERE (id = '".$correo_raiz."' OR correoid_padre = '".$correo_raiz."')
                       ORDER BY correo_date ASC";
write_log('Consultando conversación completa (entrantes): ' . $texto_conversacion);
$result_conversacion = mysqli_query($link, $texto_conversacion);

// 3. OBTENER RESPUESTAS ENVIADAS
$texto_respuestas = "SELECT id, correo_date, correo_from, correo_to, correo_cc, correo_subject, correo_body, correoid_inb
                     FROM sismareport.email_answer 
                     WHERE correoid_inb = '".$correo_raiz."' OR correoid_inb IN (
                         SELECT id FROM sismareport.email_inbound 
                         WHERE correoid_padre = '".$correo_raiz."'
                     )
                     ORDER BY correo_date ASC";
write_log('Consultando respuestas enviadas: ' . $texto_respuestas);
$result_respuestas = mysqli_query($link, $texto_respuestas);

// 4. COMBINAR TODOS LOS ELEMENTOS DE LA CONVERSACIÓN EN ORDEN CRONOLÓGICO
$elementos_conversacion = array();

// Agregar correos entrantes
if ($result_conversacion && mysqli_num_rows($result_conversacion) > 0) {
    while ($correo = mysqli_fetch_array($result_conversacion)) {
        $elementos_conversacion[] = array(
            'tipo' => 'entrante',
            'fecha' => $correo['correo_date'],
            'data' => $correo
        );
    }
}
mysqli_free_result($result_conversacion);

// Agregar respuestas enviadas
if ($result_respuestas && mysqli_num_rows($result_respuestas) > 0) {
    while ($respuesta = mysqli_fetch_array($result_respuestas)) {
        $elementos_conversacion[] = array(
            'tipo' => 'enviada',
            'fecha' => $respuesta['correo_date'],
            'data' => $respuesta
        );
    }
}
mysqli_free_result($result_respuestas);

// Ordenar por fecha
usort($elementos_conversacion, function($a, $b) {
    return strtotime($a['fecha']) - strtotime($b['fecha']);
});

// 5. CONSTRUIR HTML DE LA CONVERSACIÓN
if (count($elementos_conversacion) > 1) {
    $conversacion_completa .= '<hr style="margin: 20px 0; border: 1px solid #ccc;">';
    $conversacion_completa .= '<div style="background-color: #f8f9fa; padding: 15px; border-radius: 5px; margin: 10px 0;">';
    $conversacion_completa .= '<h4 style="color: #2b2826ff; margin-bottom: 15px;">� Conversación Completa (' . count($elementos_conversacion) . ' mensajes):</h4>';
    
    $contador = 1;
    foreach ($elementos_conversacion as $elemento) {
        $es_correo_actual = false;
        
        if ($elemento['tipo'] == 'entrante') {
            $data = $elemento['data'];
            $es_correo_actual = ($data['id'] == $idemail);
            
            // Estilo diferente para el correo actual
            $border_color = $es_correo_actual ? '#ffc107' : ($data['es_respuesta'] == 1 ? '#ffc107' : '#ffc107');
            $bg_header = $es_correo_actual ? '#ffc10728' : ($data['es_respuesta'] == 1 ? '#ffc10728' : '#ffc10728');
            $icon = $data['es_respuesta'] == 1 ? '↪️ 📧' : '📧';
            $tipo_texto = $data['es_respuesta'] == 1 ? 'Respuesta Recibida' : 'Correo Original';
            
            if ($es_correo_actual) {
                $tipo_texto .= ' (ACTUAL)';
                $icon = '🎯 ' . $icon;
            }
            
            $conversacion_completa .= '<div style="border: 2px solid ' . $border_color . '; background-color: #ffffff; padding: 15px; margin: 15px 0; border-radius: 8px; box-shadow: 0 2px 4px rgba(0,0,0,0.1);">';
            $conversacion_completa .= '<div style="background-color: ' . $bg_header . '; padding: 10px; margin: -15px -15px 15px -15px; border-radius: 6px 6px 0 0; border-bottom: 1px solid ' . $border_color . ';">';
            $conversacion_completa .= '<div style="display: flex; justify-content: space-between; align-items: center;">';
            $conversacion_completa .= '<strong style="color: ' . $border_color . ';">' . $icon . ' #' . $contador . ' - ' . $tipo_texto . '</strong>';
            $conversacion_completa .= '<span style="font-size: 12px; color: #666;">ID: ' . $data['id'] . '</span>';
            $conversacion_completa .= '</div>';
            $conversacion_completa .= '<strong>📅 Fecha:</strong> ' . $data['correo_date'] . '<br>';
            $conversacion_completa .= '<strong>📤 De:</strong> ' . htmlspecialchars($data['correo_from']) . '<br>';
            $conversacion_completa .= '<strong>📥 Para:</strong> ' . htmlspecialchars($data['correo_to']) . '<br>';
            if (!empty($data['correo_cc'])) {
                $conversacion_completa .= '<strong>📋 CC:</strong> ' . htmlspecialchars($data['correo_cc']) . '<br>';
            }
            $conversacion_completa .= '<strong>📝 Asunto:</strong> ' . htmlspecialchars($data['correo_subject']);
            $conversacion_completa .= '</div>';
            
            // Mostrar body solo si es el correo actual o si es una conversación
            if ($es_correo_actual || count($elementos_conversacion) <= 3) {
                $body_limpio = decode_email_content($data['correo_body']);
                $body_limpio = str_replace('<![if !supportLists]>', ' ', $body_limpio);
                $body_limpio = str_replace('<![endif]>', ' ', $body_limpio);
                $conversacion_completa .= '<div style="padding: 10px; border-left: 3px solid ' . $border_color . '; background-color: #fafafa; margin-top: 10px;">' . $body_limpio . '</div>';
            } else {
                $conversacion_completa .= '<div style="padding: 10px; border-left: 3px solid ' . $border_color . '; background-color: #f0f0f0; margin-top: 10px; font-style: italic; color: #666;">[Contenido oculto - Haz clic para expandir]</div>';
            }
            
            // Agregar adjuntos del correo entrante
            $texto_adjuntos = "SELECT ruta FROM sismareport.email_inbound_attach WHERE correo_id = '".$data['id']."'";
            $result_adj = mysqli_query($link, $texto_adjuntos);
            if ($result_adj && mysqli_num_rows($result_adj) > 0) {
                $conversacion_completa .= '<div style="margin-top: 10px; padding: 8px; background-color: rgba(0, 123, 255, 0.1); border-radius: 3px;">';
                $conversacion_completa .= '<strong>📎 Adjuntos:</strong><br>';
                while ($adjunto = mysqli_fetch_array($result_adj)) {
                    $ruta = $adjunto['ruta'];
                    $rutacompleta = explode("/", $ruta);
                    $cant = count($rutacompleta);
                    $pos = strpos($rutacompleta[$cant - 1], '-');
                    $nombrearchivo = substr($rutacompleta[$cant - 1], $pos + 1);
                    $conversacion_completa .= '<a href="file_download.php?id_file=' . urlencode($ruta) . '&nombre=' . urlencode($nombrearchivo) . '" target="_blank" style="margin-right: 10px;">📄 ' . htmlspecialchars($nombrearchivo) . '</a>';
                }
                $conversacion_completa .= '</div>';
            }
            mysqli_free_result($result_adj);
            
        } else { // tipo == 'enviada'
            $data = $elemento['data'];
            $conversacion_completa .= '<div style="border: 2px solid #ffc107; background-color: #f8fff9; padding: 15px; margin: 15px 0; border-radius: 8px; box-shadow: 0 2px 4px rgba(0,0,0,0.1);">';
            $conversacion_completa .= '<div style="background-color: #ffc10728; padding: 10px; margin: -15px -15px 15px -15px; border-radius: 6px 6px 0 0; border-bottom: 1px solid #ffc107;">';
            $conversacion_completa .= '<div style="display: flex; justify-content: space-between; align-items: center;">';
            $conversacion_completa .= '<strong style="color: #ffc107;">� #' . $contador . ' - Respuesta Enviada</strong>';
            $conversacion_completa .= '<span style="font-size: 12px; color: #666;">ID: ' . $data['id'] . '</span>';
            $conversacion_completa .= '</div>';
            $conversacion_completa .= '<strong>📅 Fecha:</strong> ' . $data['correo_date'] . '<br>';
            $conversacion_completa .= '<strong>📤 De:</strong> ' . htmlspecialchars($data['correo_from']) . '<br>';
            $conversacion_completa .= '<strong>📥 Para:</strong> ' . htmlspecialchars($data['correo_to']) . '<br>';
            if (!empty($data['correo_cc'])) {
                $conversacion_completa .= '<strong>📋 CC:</strong> ' . htmlspecialchars($data['correo_cc']) . '<br>';
            }
            $conversacion_completa .= '<strong>📝 Asunto:</strong> ' . htmlspecialchars($data['correo_subject']);
            $conversacion_completa .= '</div>';
            $conversacion_completa .= '<div style="padding: 10px; border-left: 3px solid #ffc107; background-color: #fafffe;">' . decode_email_content($data['correo_body']) . '</div>';
            
            // Obtener adjuntos de esta respuesta
            $texto_adjuntos = "SELECT ruta, nombre FROM sismareport.email_answer_attach 
                              WHERE id_email_answer = '".$data['id']."'";
            $result_adjuntos = mysqli_query($link, $texto_adjuntos);
            
            if ($result_adjuntos && mysqli_num_rows($result_adjuntos) > 0) {
                $conversacion_completa .= '<div style="margin-top: 10px; padding: 8px; background-color: rgba(40, 167, 69, 0.1); border-radius: 3px;">';
                $conversacion_completa .= '<strong>📎 Adjuntos:</strong><br>';
                
                while ($adjunto = mysqli_fetch_array($result_adjuntos)) {
                    $ruta_adjunto = $adjunto['ruta'];
                    $nombre_adjunto = $adjunto['nombre'];
                    
                    // Agregar al array global de adjuntos
                    $adjuntos_respuestas[] = array(
                        'ruta' => $ruta_adjunto,
                        'nombre' => $nombre_adjunto,
                        'tipo' => 'respuesta',
                        'id_respuesta' => $data['id']
                    );
                    
                    $conversacion_completa .= '<a href="file_download.php?id_file=' . urlencode($ruta_adjunto) . '&nombre=' . urlencode($nombre_adjunto) . '" target="_blank" style="margin-right: 10px;">📄 ' . htmlspecialchars($nombre_adjunto) . '</a>';
                }
                $conversacion_completa .= '</div>';
            }
            mysqli_free_result($result_adjuntos);
        }
        
        $conversacion_completa .= '</div>';
        $contador++;
    }
    
    $conversacion_completa .= '</div>';
} else if (count($elementos_conversacion) == 1) {
    // Solo hay un correo (el original), no mostrar sección de conversación
    $conversacion_completa = '';
}

// COMBINAR CORREO ORIGINAL + CONVERSACIÓN COMPLETA
$email_body_completo = $body_reemplazo . $conversacion_completa;

// OBTENER ESTADO DE LA INTERACCION
$texto = "SELECT estado2 FROM omega_report.interacciones_activas WHERE id_gestion = '".$idemail."' AND id_agente = '".$idagente."' AND tipo_cola = '2' LIMIT 1";
write_log("Consulta estado interacción: " . $texto);
$result_estado = mysqli_query($link, $texto);
$estado_interaccion = '';
if ($result_estado && mysqli_num_rows($result_estado) > 0) {
    $fila_estado = mysqli_fetch_array($result_estado);
    $estado_interaccion = $fila_estado['estado2'];
    mysqli_free_result($result_estado);
}
write_log("Estado de interacción: " . $estado_interaccion);
	
 $respuesta['email_from'] =	$email_from;
 //$respuesta['firma'] =	$firma_correo;
 $respuesta['firma'] =	utf8_encode(base64_decode($firma_correo));
 $respuesta['idchain'] = $email_idchain;	
 $respuesta['subject'] =htmlspecialchars($email_subject, ENT_QUOTES);	
 $respuesta['dateinb'] =$email_dateinb;	
 $respuesta['qname'] =$email_qname;	
 $respuesta['email_id'] =$email_id;
 $respuesta['email_cc'] =$email_cc;
 $respuesta['email_to'] =$email_to;
 $respuesta['email_site'] =$email_site;	
 $respuesta['email_body'] = $email_body_completo;
 $respuesta['email_attach'] = implode(' ', $email_attach); // Convertir array a string
 $respuesta['adjuntos_respuestas'] = $adjuntos_respuestas; // Agregar adjuntos de respuestas
 $respuesta['estado_interaccion'] = $estado_interaccion;		
 //$email_body = utf8_encode(base64_decode($email_body_2));
 //echo json_encode($respuesta,JSON_UNESCAPED_UNICODE|JSON_UNESCAPED_SLASHES);	
	
write_log(print_r($respuesta,1));
header('Content-type: application/json');
echo json_encode($respuesta,JSON_UNESCAPED_UNICODE|JSON_UNESCAPED_SLASHES);	
}
?>