<?php
include './user_status.php';
include './functions/testing.php';
include './functions/secure_media.php';  // Incluir funciones de seguridad

// Configurar encoding UTF-8 para manejo correcto de emoticonos
mb_internal_encoding('UTF-8');
mb_http_output('UTF-8');

include($_SERVER['DOCUMENT_ROOT']."/config_omega.php");

// Configurar charset UTF-8 para la conexión MySQL
mysqli_set_charset($link, 'utf8mb4');

write_log('************ Obtiene_conversacion ***************** ');
$uniqueid = '0'; 
$respuesta='';

if (isset($_REQUEST['uniqueid'])) {
    $uniqueid = $_REQUEST['uniqueid'];
}

if (isset($_REQUEST['tipo_cola'])) {
    $tipo_cola = $_REQUEST['tipo_cola'];
}

if (isset($_REQUEST['solicitud'])) {
    $solicitud = $_REQUEST['solicitud'];
}
write_log("UniqueID:{$uniqueid}/Tipo_cola:{$tipo_cola}/Solicitud:{$solicitud}");

if ($solicitud==1)
	$aux = ' and estado_mensaje=0 ';
else
	$aux = '';

switch ($tipo_cola) 
{
	case 3: $texto="SELECT id,chat_date,tipo,formato,mensaje from omega_report.chat_message where uniqueid='{$uniqueid}' {$aux}  order by id asc";
		    break;		
	case 4: $texto="SELECT id,ws_date,tipo,formato,mensaje from omega_report.ws_message where uniqueid='{$uniqueid}' {$aux} order by id asc";
		    break;
	case 10:$texto="SELECT id,fecha_hora,tipo,formato,mensaje from omega_report.fb_message where uniqueid='{$uniqueid}' {$aux} order by id asc";
		    break;
	case 11: $texto="SELECT id,fecha_hora,tipo,formato,mensaje from omega_report.ig_message where uniqueid='{$uniqueid}' {$aux} order by id asc";
		    break;
}

write_log($texto);
$result = mysqli_query($link,$texto);
$cantidad = mysqli_num_rows($result);
write_log("Cant={$cantidad}");

if ($cantidad > 0)
{
	$resp['cantidad']=1;
	while ($fila = mysqli_fetch_array($result)) 
	{
		switch ($tipo_cola) 
		{
			case 3: $d=$fila["chat_date"];
					break;		
			case 4: $d=$fila["ws_date"];
					break;
			case 10:$d=$fila["fecha_hora"];
					break;
			case 11: $d=$fila["fecha_hora"];
					break;
		}

		write_log('hora:'.$d);
		$d = substr($d,11);
		write_log('hora:'.$d);

		switch (trim($fila["tipo"])) 
		{
			case '1': 
					// Detectar multimedia basándose en formato y contenido del mensaje
					$mensaje = trim($fila["mensaje"]);
					$formato = trim($fila["formato"]);
					
					// Verificar si es multimedia por formato o URL
					if ($formato == 'image' || $formato == 'sticker' || 
						strpos($mensaje, '.jpg') !== false || 
						strpos($mensaje, '.jpeg') !== false || 
						strpos($mensaje, '.png') !== false || 
						strpos($mensaje, '.gif') !== false ||
						strpos($mensaje, '.webp') !== false ||
						strpos($mensaje, 'ida.itdchile.cl') !== false) {
						
						// Si es formato local (nuevo sistema)
						if (($formato == 'image' || $formato == 'sticker'|| $formato == 'webp') && strpos($mensaje, '/files/ws/') !== false) {
							// Separar URL de caption si existe
							$partes = explode('|', $mensaje);
							$url_imagen_local = $partes[0];
							$caption = isset($partes[1]) ? $partes[1] : '';
							
							// Generar URL segura ofuscada
							$filepath = getLocalFilePath($url_imagen_local, basename($url_imagen_local, '.jpg'));
							$url_segura = generateSecureMediaUrl($filepath, $uniqueid);
							
							$respuesta .= '<div class="chat-bubble-cliente" style="align=left">';
							$respuesta .= '<img src="'.$url_segura.'" style="width: 200px; height: 200px; margin-bottom:6px; border-radius: 10px; cursor: pointer; display: block;" onclick="window.open(\''.$url_segura.'\', \'_blank\')" alt="Imagen/Sticker">';
							if (!empty($caption)) {
								$respuesta .= '<div style="margin-top: 3px; font-size: 12px; color: #666; font-style: italic;">'.$caption.'</div>';
							}
							$respuesta .= '<div style="text-align:left;font-size: 13px;">'.$d.'</div></div>';
						}
						// Es una imagen o sticker (sistema anterior con URLs remotas)
						else if (strpos($mensaje, 'http') !== false) {
							$respuesta .= '<div class="chat-bubble-cliente" style="align=left">';
							$respuesta .= '<img src="'.$mensaje.'" style="width: 200px; height: 200px; margin-bottom:6px; border-radius: 8px; cursor: pointer; display: block;" onclick="window.open(\''.$mensaje.'\', \'_blank\')" alt="Imagen/Sticker">';
							$respuesta .= '<div style="text-align:left;font-size: 13px;">'.$d.'</div></div>';
						} else {
							$respuesta .= '<div class="chat-bubble-cliente" style="align=left">'.$mensaje.'<br><div style="text-align:left;font-size: 13px;">'.$d.'</div></div>';
						}
					} 
					// Verificar si es audio
					else if ($formato == 'audio' || strpos($mensaje, '.wav') !== false || strpos($mensaje, '.mp3') !== false || strpos($mensaje, 'audio') !== false) {
						// Si es formato 'audio' y el mensaje contiene una ruta local
						if ($formato == 'audio' && strpos($mensaje, '/files/ws/') !== false) {
							// Generar URL segura ofuscada
							$filepath = getLocalFilePath($mensaje, basename($mensaje, '.wav'));
							$url_segura = generateSecureMediaUrl($filepath, $uniqueid);
							
							$respuesta .= '<div class="chat-bubble-cliente" style="align=left">';
							$respuesta .= '<div style="background: #f0f0f0; padding: 10px; border-radius: 8px; max-width: 340px; margin-bottom:6px; border: 1px solid #ddd;">';
							$respuesta .= '<div style="display: flex; align-items: center; gap: 8px; ">';
							$respuesta .= '<div style="color: #666; font-size: 20px;">🎵</div>';
							$respuesta .= '<audio controls controlslist="nodownload" style="flex: 1; height: 30px;">';
							$respuesta .= '<source src="'.$url_segura.'" type="audio/wav">';
							$respuesta .= '<source src="'.$url_segura.'" type="audio/mpeg">';
							$respuesta .= 'Tu navegador no soporta el elemento de audio.';
							$respuesta .= '</audio>';
							$respuesta .= '</div>';
							$respuesta .= '</div><div style="text-align:left;font-size: 13px;">'.$d.'</div></div>';
						}
						// Para casos con URLs remotas (formato anterior)
						else if (strpos($mensaje, 'http') !== false) {
							$respuesta .= '<div class="chat-bubble-cliente" style="align=left">';
							$respuesta .= '<div style="background: #ffe6e6; padding: 8px; border-radius: 8px; max-width: 200px; border: 1px solid #ffcccc;">';
							$respuesta .= '🎵 <a href="'.$mensaje.'" target="_blank" style="color: #666; text-decoration: none;">Audio (clic para abrir)</a>';
							$respuesta .= '</div><br><div style="text-align:left;font-size: 13px;">'.$d.'</div></div>';
						} else {
							$respuesta .= '<div class="chat-bubble-cliente" style="align=left">'.$mensaje.'<br><div style="text-align:left;font-size: 13px;">'.$d.'</div></div>';
						}
					}
					// Verificar si es video
					else if ($formato == 'video' || strpos($mensaje, '.mp4') !== false || strpos($mensaje, 'video') !== false) {
						// Si es formato 'video' y el mensaje contiene una ruta local
						if ($formato == 'video' && strpos($mensaje, '/files/ws/') !== false) {
							// Separar URL de caption si existe
							$partes = explode('|', $mensaje);
							$url_video_local = $partes[0];
							$caption = isset($partes[1]) ? $partes[1] : '';
							
							// Generar URL segura ofuscada
							$filepath = getLocalFilePath($url_video_local, basename($url_video_local, '.mp4'));
							$url_segura = generateSecureMediaUrl($filepath, $uniqueid);
							
							$respuesta .= '<div class="chat-bubble-cliente" style="align=left">';
							$respuesta .= '<div style="background: #f0f0f0; padding: 2px; border-radius: 8px; margin-bottom: 6px; max-width: 200px; max-height: 200px; border: 1px solid #ddd;">';
							$respuesta .= '<div style="display: flex; align-items: center; gap: 8px; margin-bottom: 8px;">';
							$respuesta .= '</div>';
							$respuesta .= '<video controls controlslist="nodownload" style="width: 200px; max-width: 200px; max-height: 190px; border-radius: 8px;">';
							$respuesta .= '<source src="'.$url_segura.'" type="video/mp4" >';
							$respuesta .= 'Tu navegador no soporta el elemento de video.';
							$respuesta .= '</video>';
							if (!empty($caption)) {
								$respuesta .= '<div style="margin-top: 5px; font-size: 12px; color: #666; font-style: italic;">'.$caption.'</div>';
							}
							$respuesta .= '</div><div style="text-align:left;font-size: 13px; margin-top: 5px;">'.$d.'</div></div>';
						}
						// Para casos con URLs remotas (formato anterior)
						else if (strpos($mensaje, 'http') !== false) {
							$respuesta .= '<div class="chat-bubble-cliente" style="align=left">';
							$respuesta .= '<div style="background: #ffe6e6; padding: 8px; border-radius: 8px; max-width: 200px; border: 1px solid #ffcccc;">';
							$respuesta .= '🎬 <a href="'.$mensaje.'" target="_blank" style="color: #666; text-decoration: none;">Video (clic para abrir)</a>';
							$respuesta .= '</div><br><div style="text-align:left;font-size: 13px;">'.$d.'</div></div>';
						} else {
							$respuesta .= '<div class="chat-bubble-cliente" style="align=left">'.$mensaje.'<br><div style="text-align:left;font-size: 13px;">'.$d.'</div></div>';
						}
					}
					// Verificar si es documento
					else if ($formato == 'document' || 
						strpos($mensaje, '.pdf') !== false || 
						strpos($mensaje, '.doc') !== false || 
						strpos($mensaje, '.docx') !== false || 
						strpos($mensaje, '.xls') !== false || 
						strpos($mensaje, '.xlsx') !== false || 
						strpos($mensaje, '.ppt') !== false || 
						strpos($mensaje, '.pptx') !== false || 
						strpos($mensaje, '.txt') !== false || 
						strpos($mensaje, '.zip') !== false || 
						strpos($mensaje, '.rar') !== false || 
						strpos($mensaje, '.bin') !== false) {
						
						// Si es formato 'document' y el mensaje contiene una ruta local
						if ($formato == 'document' && strpos($mensaje, '/files/ws/') !== false) {
							// Separar URL de caption si existe
							$partes = explode('|', $mensaje);
							$url_documento_local = $partes[0];
							$caption = isset($partes[1]) ? $partes[1] : '';
							
							// Detectar extensión para mostrar ícono apropiado
							$extension = strtolower(pathinfo($url_documento_local, PATHINFO_EXTENSION));
							$icono = '📄'; // ícono por defecto
							$tipo_archivo = 'Documento';
							
							switch ($extension) {
								case 'pdf':
									$icono = '<img src="imagenes/iconos/documents/pdf.png" style="width:24px;height:24px;" alt="PDF">';
									$tipo_archivo = 'PDF';
									break;
								case 'doc':
								case 'docx':
									$icono = '<img src="imagenes/iconos/documents/word.png" style="width:24px;height:24px;" alt="Word">';
									$tipo_archivo = 'Word';
									break;
								case 'xls':
								case 'xlsx':
									$icono = '<img src="imagenes/iconos/documents/excel.png" style="width:24px;height:24px;" alt="Excel">';
									$tipo_archivo = 'Excel';
									break;
								case 'ppt':
								case 'pptx':
									$icono = '<img src="imagenes/iconos/documents/powerpoint.png" style="width:24px;height:24px;" alt="PowerPoint">';
									$tipo_archivo = 'PowerPoint';
									break;
								case 'txt':
									$icono = '<img src="imagenes/iconos/documents/txt.png" style="width:24px;height:24px;" alt="Texto">';
									$tipo_archivo = 'Texto';
									break;
								case 'zip':
									$icono = '<img src="imagenes/iconos/documents/zip.png" style="width:24px;height:24px;" alt="ZIP">';
									$tipo_archivo = 'Archivo comprimido';
									break;
								case 'rar':
									$icono = '<img src="imagenes/iconos/documents/rar.png" style="width:24px;height:24px;" alt="RAR">';
									$tipo_archivo = 'Archivo comprimido';
									break;
								case 'bin':
									$icono = '📦';
									$tipo_archivo = 'Archivo binario';
									break;
								default:
									$icono = '📄';
									$tipo_archivo = 'Documento';
									break;
							}
							
							// Generar URLs seguras ofuscadas
							$filepath = getLocalFilePath($url_documento_local, basename($url_documento_local, '.'.$extension));
							$url_descargar = generateSecureMediaUrl($filepath, $uniqueid, 'download');
							
							$respuesta .= '<div class="chat-bubble-cliente" style="align=left">';
							$respuesta .= '<div style="background: #f9f9f9; padding: 12px; border-radius: 8px; max-width: 300px; margin-bottom:6px; border: 1px solid #e0e0e0;">';
							$respuesta .= '<div style="display: flex; align-items: center; gap: 10px;">';
							$respuesta .= '<div>'.$icono.'</div>';
							$respuesta .= '<div style="flex: 1;">';
							$respuesta .= '<div style="font-weight: bold; color: #333; font-size: 14px;">'.$tipo_archivo.'</div>';
							$respuesta .= '<div style="color: #666; font-size: 12px;">'.strtoupper($extension).'</div>';
							$respuesta .= '</div>';
							$respuesta .= '</div>';
							if (!empty($caption)) {
								$respuesta .= '<div style="margin-top: 8px; font-size: 12px; color: #666; font-style: italic; border-top: 1px solid #eee; padding-top: 6px;">'.$caption.'</div>';
							}
							// Botones de acción con URLs específicas
							$respuesta .= '<div style="margin-top: 10px; display: flex; gap: 8px;">';
							$respuesta .= '<a href="'.$url_descargar.'" style="flex: 1; background: #fd7e14; color: white; text-decoration: none; padding: 8px 12px; border-radius: 4px; text-align: center; font-size: 12px; font-weight: bold; display: flex; align-items: center; justify-content: center;">💾 Descargar</a>';
							$respuesta .= '</div>';
							$respuesta .= '</div>';
							$respuesta .= '<div style="text-align:left;font-size: 13px;">'.$d.'</div></div>';
						}
						// Para casos con URLs remotas (formato anterior)
						else if (strpos($mensaje, 'http') !== false) {
							// Detectar extensión de la URL para mostrar ícono apropiado
							$extension = '';
							$url_path = parse_url($mensaje, PHP_URL_PATH);
							if ($url_path) {
								$extension = strtolower(pathinfo($url_path, PATHINFO_EXTENSION));
							}
							
							$icono = '📄'; // ícono por defecto
							$tipo_archivo = 'Documento';
							
							switch ($extension) {
								case 'pdf':
									$icono = '<img src="imagenes/iconos/documents/pdf.png" style="width:24px;height:24px;" alt="PDF">';
									$tipo_archivo = 'PDF';
									break;
								case 'doc':
								case 'docx':
									$icono = '<img src="imagenes/iconos/documents/word.png" style="width:24px;height:24px;" alt="Word">';
									$tipo_archivo = 'Word';
									break;
								case 'xls':
								case 'xlsx':
									$icono = '<img src="imagenes/iconos/documents/excel.png" style="width:24px;height:24px;" alt="Excel">';
									$tipo_archivo = 'Excel';
									break;
								case 'ppt':
								case 'pptx':
									$icono = '<img src="imagenes/iconos/documents/powerpoint.png" style="width:24px;height:24px;" alt="PowerPoint">';
									$tipo_archivo = 'PowerPoint';
									break;
								case 'txt':
									$icono = '<img src="imagenes/iconos/documents/txt.png" style="width:24px;height:24px;" alt="Texto">';
									$tipo_archivo = 'Texto';
									break;
								case 'zip':
									$icono = '<img src="imagenes/iconos/documents/zip.png" style="width:24px;height:24px;" alt="ZIP">';
									$tipo_archivo = 'Archivo comprimido';
									break;
								case 'rar':
									$icono = '<img src="imagenes/iconos/documents/rar.png" style="width:24px;height:24px;" alt="RAR">';
									$tipo_archivo = 'Archivo comprimido';
									break;
								default:
									$icono = '📄';
									$tipo_archivo = 'Documento';
									break;
							}
							
							$respuesta .= '<div class="chat-bubble-cliente" style="align=left">';
							$respuesta .= '<div style="background: #fff3e0; padding: 12px; border-radius: 8px; max-width: 280px; border: 1px solid #ffcc80;">';
							$respuesta .= '<div style="display: flex; align-items: center; gap: 10px;">';
							$respuesta .= '<div>'.$icono.'</div>';
							$respuesta .= '<div style="flex: 1;">';
							$respuesta .= '<div style="font-weight: bold; color: #f57c00;">'.$tipo_archivo.'</div>';
							$respuesta .= '<div style="color: #666; font-size: 12px;">'.($extension ? strtoupper($extension) : 'REMOTO').'</div>';
							$respuesta .= '</div>';
							$respuesta .= '</div>';
							// Botones de acción para URLs remotas
							$respuesta .= '<div style="margin-top: 10px; display: flex; gap: 8px;">';
							$respuesta .= '<a href="'.$mensaje.'" target="_blank" style="flex: 1; background: #FF9800; color: white; text-decoration: none; padding: 8px 12px; border-radius: 4px; text-align: center; font-size: 12px; font-weight: bold; display: flex; align-items: center; justify-content: center;">👁️ Abrir</a>';
							$respuesta .= '<a href="'.$mensaje.'" download style="flex: 1; background: #FF5722; color: white; text-decoration: none; padding: 8px 12px; border-radius: 4px; text-align: center; font-size: 12px; font-weight: bold; display: flex; align-items: center; justify-content: center;">💾 Descargar</a>';
							$respuesta .= '</div>';
							$respuesta .= '</div>';
							$respuesta .= '<br><div style="text-align:left;font-size: 13px;">'.$d.'</div></div>';
						} else {
							$respuesta .= '<div class="chat-bubble-cliente" style="align=left">'.$mensaje.'<br><div style="text-align:left;font-size: 13px;">'.$d.'</div></div>';
						}
					}
					// Si no es multimedia, mostrar texto normal
					else {
						$respuesta .= '<div class="chat-bubble-cliente" style="align=left">'.$mensaje.'<br><div style="text-align:left;font-size: 13px;">'.$d.'</div></div>';
					}
					break;
			case '2':
			case '4':
					// Determinar el tipo de contenido multimedia para mensajes del agente
					$contenido_multimedia = '';
					$mensaje = trim($fila["mensaje"]);
					$formato = trim($fila["formato"]);
					
					// Verificar si es una imagen o sticker
					if (!empty($fila["message_content_image_url"])) {
						$url_imagen = trim($fila["message_content_image_url"]);
						$caption = trim($fila["message_content_image_caption"]);
						$contenido_multimedia = '<div style="margin-bottom: 5px;">';
						$contenido_multimedia .= '<img src="'.$url_imagen.'" style="max-width: 200px; max-height: 200px; border-radius: 8px; cursor: pointer; display: block;" onclick="window.open(\''.$url_imagen.'\', \'_blank\')" alt="Imagen/Sticker">';
						if (!empty($caption)) {
							$contenido_multimedia .= '<div style="margin-top: 3px; font-size: 12px; color: #666;">'.$caption.'</div>';
						}
						$contenido_multimedia .= '</div>';
					} 
					// Verificar si es un audio
					else if (!empty($fila["message_content_audio_url"])) {
						$url_audio = trim($fila["message_content_audio_url"]);
						$caption = trim($fila["message_content_audio_caption"]);
						$contenido_multimedia = '<div style="margin-bottom: 5px;">';
						$contenido_multimedia .= '<div style="background: #e3f2fd; padding: 10px; border-radius: 8px; max-width: 250px; border: 1px solid #bbdefb;">';
						$contenido_multimedia .= '<div style="display: flex; align-items: center; gap: 8px;">';
						$contenido_multimedia .= '<div style="color: #1976d2; font-size: 20px;">🎵</div>';
						$contenido_multimedia .= '<audio controls controlslist="nodownload" style="flex: 1; height: 30px;">';
						$contenido_multimedia .= '<source src="'.$url_audio.'" type="audio/wav">';
						$contenido_multimedia .= '<source src="'.$url_audio.'" type="audio/mpeg">';
						$contenido_multimedia .= 'Tu navegador no soporta el elemento de audio.';
						$contenido_multimedia .= '</audio>';
						$contenido_multimedia .= '</div>';
						if (!empty($caption)) {
							$contenido_multimedia .= '<div style="margin-top: 3px; font-size: 12px; color: #666;">'.$caption.'</div>';
						}
						$contenido_multimedia .= '</div></div>';
					}
					// Verificar si es un video
					else if (!empty($fila["message_content_video_url"])) {
						$url_video = trim($fila["message_content_video_url"]);
						$caption = trim($fila["message_content_video_caption"]);
						$contenido_multimedia = '<div style="margin-bottom: 5px;">';
						$contenido_multimedia .= '<div style="background: #e3f2fd; padding: 8px; border-radius: 8px; max-width: 200px;">';
						$contenido_multimedia .= '🎬 <a href="'.$url_video.'" target="_blank" style="color: #1976d2; text-decoration: none;">Video</a>';
						if (!empty($caption)) {
							$contenido_multimedia .= '<div style="margin-top: 3px; font-size: 12px; color: #666;">'.$caption.'</div>';
						}
						$contenido_multimedia .= '</div></div>';
					}
					// Verificar archivos subidos por el agente (nuevo sistema)
					else if ($formato == 'image' && (strpos($mensaje, '/files/ws/out/') !== false || strpos($mensaje, 'omegalink.omegaccs.com/wswh/files/out/') !== false)) {
						// Imagen subida por el agente - puede ser ruta local o URL completa
						$caption = isset($fila["mensaje2"]) && trim($fila["mensaje2"]) ? trim($fila["mensaje2"]) : ''; // Caption puede estar en mensaje2
						
						// Obtener ruta local para el proxy
						$filepath = getAgentFilePath($mensaje, basename($mensaje));
						
						if (file_exists($filepath)) {
							// Generar URL segura ofuscada usando el proxy
							$url_segura = generateSecureMediaUrl($filepath, $uniqueid);
							
							$contenido_multimedia = '<div style="margin-bottom: 5px;">';
							$contenido_multimedia .= '<div style="background: #e8f5e8; padding: 8px; border-radius: 8px; border: 1px solid #c8e6c9;">';
							$contenido_multimedia .= '<img src="'.$url_segura.'" style="max-width: 200px; max-height: 200px; border-radius: 8px; cursor: pointer; display: block;" onclick="window.open(\''.$url_segura.'\', \'_blank\')" alt="Imagen enviada">';
							if (!empty($caption)) {
								$contenido_multimedia .= '<div style="margin-top: 3px; font-size: 12px; color: #666; font-style: italic;">'.$caption.'</div>';
							}
							$contenido_multimedia .= '<div style="margin-top: 3px; font-size: 11px; color: #4caf50;">📤 Imagen enviada</div>';
							$contenido_multimedia .= '</div></div>';
						}
					}
					else if ($formato == 'document' && (strpos($mensaje, '/files/ws/out/') !== false || strpos($mensaje, 'omegalink.omegaccs.com/wswh/files/out/') !== false)) {
						// Documento subido por el agente - puede ser ruta local o URL completa
						$caption = trim($fila["mensaje2"]) ? trim($fila["mensaje2"]) : ''; // Caption puede estar en mensaje2
						
						// Obtener ruta local para el proxy
						$filepath = getAgentFilePath($mensaje, basename($mensaje));
						$nombre_archivo = basename($filepath);
						$extension = strtolower(pathinfo($nombre_archivo, PATHINFO_EXTENSION));
						
						// Íconos según tipo de archivo
						$icono = '📄';
						$tipo_archivo = 'Documento';
						switch ($extension) {
							case 'pdf':
								$icono = '📕';
								$tipo_archivo = 'PDF';
								break;
							case 'doc':
							case 'docx':
								$icono = '📘';
								$tipo_archivo = 'Word';
								break;
							case 'xls':
							case 'xlsx':
								$icono = '📗';
								$tipo_archivo = 'Excel';
								break;
							case 'ppt':
							case 'pptx':
								$icono = '📙';
								$tipo_archivo = 'PowerPoint';
								break;
						}
						
						if (file_exists($filepath)) {
							// Generar URLs seguras ofuscadas usando el proxy
							$url_ver = generateSecureMediaUrl($filepath, $uniqueid);
							$url_descargar = generateSecureMediaUrl($filepath, $uniqueid, 'download');
							
							$contenido_multimedia = '<div style="margin-bottom: 5px;">';
							$contenido_multimedia .= '<div style="background: #e8f5e8; padding: 12px; border-radius: 8px; max-width: 300px; border: 1px solid #c8e6c9;">';
							$contenido_multimedia .= '<div style="display: flex; align-items: center; gap: 10px;">';
							$contenido_multimedia .= '<div style="font-size: 24px;">'.$icono.'</div>';
							$contenido_multimedia .= '<div style="flex: 1;">';
							$contenido_multimedia .= '<div style="font-weight: bold; color: #333; font-size: 14px;">'.$tipo_archivo.'</div>';
							$contenido_multimedia .= '<div style="color: #666; font-size: 12px;">'.strtoupper($extension).'</div>';
							$contenido_multimedia .= '</div>';
							$contenido_multimedia .= '</div>';
							if (!empty($caption)) {
								$contenido_multimedia .= '<div style="margin-top: 8px; font-size: 12px; color: #666; font-style: italic; border-top: 1px solid #eee; padding-top: 6px;">'.$caption.'</div>';
							}
							$contenido_multimedia .= '<div style="margin-top: 8px; display: flex; gap: 8px;">';
							$contenido_multimedia .= '<a href="'.$url_ver.'" target="_blank" style="flex: 1; background: #4caf50; color: white; text-decoration: none; padding: 6px 12px; border-radius: 4px; text-align: center; font-size: 12px;">�️ Ver</a>';
							$contenido_multimedia .= '<a href="'.$url_descargar.'" style="flex: 1; background: #fd7e14; color: white; text-decoration: none; padding: 6px 12px; border-radius: 4px; text-align: center; font-size: 12px;">💾 Descargar</a>';
							$contenido_multimedia .= '</div>';
							$contenido_multimedia .= '</div></div>';
						}
					}
					else if ($formato == 'audio' && (strpos($mensaje, '/files/ws/out/') !== false || strpos($mensaje, 'omegalink.omegaccs.com/wswh/files/out/') !== false)) {
						// Audio subido por el agente - puede ser ruta local o URL completa
						$caption = trim($fila["mensaje2"]) ? trim($fila["mensaje2"]) : ''; // Caption puede estar en mensaje2
						
						// Obtener ruta local para el proxy
						$filepath = getAgentFilePath($mensaje, basename($mensaje));
						
						if (file_exists($filepath)) {
							// Generar URL segura ofuscada usando el proxy
							$url_segura = generateSecureMediaUrl($filepath, $uniqueid);
							
							$contenido_multimedia = '<div style="margin-bottom: 5px;">';
							$contenido_multimedia .= '<div style="background: #e8f5e8; padding: 10px; border-radius: 8px; max-width: 250px; border: 1px solid #c8e6c9;">';
							$contenido_multimedia .= '<div style="display: flex; align-items: center; gap: 8px;">';
							$contenido_multimedia .= '<div style="color: #4caf50; font-size: 20px;">🎵</div>';
							$contenido_multimedia .= '<audio controls controlslist="nodownload" style="flex: 1; height: 30px;">';
							$contenido_multimedia .= '<source src="'.$url_segura.'" type="audio/mpeg">';
							$contenido_multimedia .= '<source src="'.$url_segura.'" type="audio/wav">';
							$contenido_multimedia .= 'Tu navegador no soporta el elemento de audio.';
							$contenido_multimedia .= '</audio>';
							$contenido_multimedia .= '</div>';
							if (!empty($caption)) {
								$contenido_multimedia .= '<div style="margin-top: 3px; font-size: 12px; color: #666; font-style: italic;">'.$caption.'</div>';
							}
							$contenido_multimedia .= '<div style="margin-top: 3px; font-size: 11px; color: #4caf50;">📤 Audio enviado</div>';
							$contenido_multimedia .= '</div></div>';
						}
					}
					// Archivos enviados por el agente (formato='file')
					else if ($formato == 'file' && (strpos($mensaje, '/files/ws/out/') !== false || strpos($mensaje, 'omegalink.omegaccs.com/wswh/files/out/') !== false)) {
						// Archivo enviado por el agente - puede ser ruta local o URL completa
						$caption = isset($fila["mensaje2"]) && trim($fila["mensaje2"]) ? trim($fila["mensaje2"]) : ''; // Caption puede estar en mensaje2
						
						// Obtener ruta local para el proxy
						$filepath = getAgentFilePath($mensaje, basename($mensaje));
						$nombre_archivo = basename($filepath);
						$extension = strtolower(pathinfo($nombre_archivo, PATHINFO_EXTENSION));
						
						// Íconos según tipo de archivo - igual que los clientes
						$icono = '📄';
						$tipo_archivo = 'Documento';
						switch ($extension) {
							case 'pdf':
								$icono = '<img src="imagenes/iconos/documents/pdf.png" style="width:24px;height:24px;" alt="PDF">';
								$tipo_archivo = 'PDF';
								break;
							case 'doc':
							case 'docx':
								$icono = '<img src="imagenes/iconos/documents/word.png" style="width:24px;height:24px;" alt="Word">';
								$tipo_archivo = 'Word';
								break;
							case 'xls':
							case 'xlsx':
								$icono = '<img src="imagenes/iconos/documents/excel.png" style="width:24px;height:24px;" alt="Excel">';
								$tipo_archivo = 'Excel';
								break;
							case 'ppt':
							case 'pptx':
								$icono = '<img src="imagenes/iconos/documents/powerpoint.png" style="width:24px;height:24px;" alt="PowerPoint">';
								$tipo_archivo = 'PowerPoint';
								break;
							case 'txt':
								$icono = '<img src="imagenes/iconos/documents/txt.png" style="width:24px;height:24px;" alt="Texto">';
								$tipo_archivo = 'Texto';
								break;
							case 'zip':
								$icono = '<img src="imagenes/iconos/documents/zip.png" style="width:24px;height:24px;" alt="ZIP">';
								$tipo_archivo = 'Archivo comprimido';
								break;
							case 'rar':
								$icono = '<img src="imagenes/iconos/documents/rar.png" style="width:24px;height:24px;" alt="RAR">';
								$tipo_archivo = 'Archivo comprimido';
								break;
							default:
								$icono = '📄';
								$tipo_archivo = 'Documento';
								break;
						}
						
						if (file_exists($filepath)) {
							$contenido_multimedia = '<div style="margin-bottom: 5px;">';
							$contenido_multimedia .= '<div style="background: #e8f5e8; padding: 12px; border-radius: 8px; max-width: 300px; border: 1px solid #c8e6c9;">';
							$contenido_multimedia .= '<div style="display: flex; align-items: center; gap: 10px;">';
							$contenido_multimedia .= '<div>'.$icono.'</div>';
							$contenido_multimedia .= '<div style="flex: 1;">';
							$contenido_multimedia .= '<div style="font-weight: bold; color: #333; font-size: 14px;">'.$tipo_archivo.'</div>';
							$contenido_multimedia .= '<div style="color: #666; font-size: 12px;">'.strtoupper($extension).'</div>';
							$contenido_multimedia .= '</div>';
							$contenido_multimedia .= '</div>';
							if (!empty($caption)) {
								$contenido_multimedia .= '<div style="margin-top: 8px; font-size: 12px; color: #666; font-style: italic; border-top: 1px solid #eee; padding-top: 6px;">'.$caption.'</div>';
							}
							$contenido_multimedia .= '<div style="margin-top: 8px; text-align: center;">';
							$contenido_multimedia .= '<div style="margin-top: 3px; font-size: 11px; color: #4caf50;">📤 Archivo enviado</div>';
							$contenido_multimedia .= '</div>';
							$contenido_multimedia .= '</div></div>';
						}
					}
					// Si no hay multimedia, verificar texto o URLs en el mensaje (formato anterior)
					else if ($formato == 'image' || 
						strpos($mensaje, '.jpg') !== false || 
						strpos($mensaje, '.jpeg') !== false || 
						strpos($mensaje, '.png') !== false || 
						strpos($mensaje, '.gif') !== false ||
						strpos($mensaje, '.webp') !== false) {
						
						$contenido_multimedia = '<img src="'.$mensaje.'" style="max-width: 200px; max-height: 200px; border-radius: 8px; cursor: pointer;" onclick="window.open(\''.$mensaje.'\', \'_blank\')" alt="Imagen">';
					}
					
					// Construir el mensaje final
					if (!empty($contenido_multimedia)) {
						$respuesta .= '<div class="chat-bubble-ag" style="align=left">';
						$respuesta .= $contenido_multimedia;
						$respuesta .= '<div style="text-align:right;font-size: 13px;">'.$d.'</div></div>';
					} else {
						$respuesta .= '<div class="chat-bubble-ag" style="align=left">'.$mensaje.'<br><div style="text-align:right;font-size: 13px;">'.$d.'</div></div>';
					}
					break;
			case '3':
					$respuesta .= '<div class="chat-bubble-sistema" style="align=center;color=#ffffff">'.trim($fila["mensaje"]).'</div>';
					break;	 
		}

		/*
		if (trim($fila["tipo"]) == '1')
			//$respuesta .= '<div class="chat-bubble-bot" style="display:block;float: left;">'.trim($fila["mensaje"]).'<div style="Arial; font-size: 11px; color:#AAAAAA;text-align: right">'.date("H:i:s",$d).'</div><div class="chat-bubble-arrow-bot"></div></div><br>';

		   $respuesta .= '<div class="chat-bubble-cliente" style="align=left">'.trim($fila["mensaje"]).'<br><div style="text-align:left;font-size: 13px;">'.$d.'</div></div>';
		else	
			//$respuesta .= '<div class="chat-bubble-ag" style="display:block;float: right;">'.trim($fila["mensaje"]).'<div style="Arial; font-size: 11px; color:#6A6A6A;text-align:right">'.date("H:i:s", $d).'</div><div class="chat-bubble-arrow-ag"></div></div><br>';
			$respuesta .= '<div class="chat-bubble-ag" style="align=left">'.trim($fila["mensaje"]).'<br><div style="text-align:right;font-size: 13px;">'.$d.'</div></div>';
		*/
		
		switch ($tipo_cola) 
		{
			case 3: $update = "Update omega_report.chat_message set estado_mensaje=1 where id='{$fila["id"]}'";
					break;		
			case 4: $update = "Update omega_report.ws_message set estado_mensaje=1 where id='{$fila["id"]}'";
					break;
			case 10:$update = "Update omega_report.fb_message set estado_mensaje=1 where id='{$fila["id"]}'";
					break;
			case 11: $update = "Update omega_report.ig_message set estado_mensaje=1 where id='{$fila["id"]}'";
					break;
		}
		//$update = "Update omega_report.chat_message set estado_mensaje=1 where id='{$fila["id"]}'";   
		$result2 = mysqli_query($link,$update);
		write_log($update.'/result='.$result2);
	}
	
	$resp['texto']=$respuesta;
}
else
{	
   $resp['cantidad']=0;
}
mysqli_free_result($result);

write_log(print_r($resp,1));
header('Content-Type: application/json; charset=utf-8');
echo json_encode($resp,JSON_UNESCAPED_UNICODE|JSON_UNESCAPED_SLASHES);	
?>