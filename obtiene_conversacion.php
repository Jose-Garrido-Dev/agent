<?php
include './user_status.php';
include './functions/testing.php';
include './functions/secure_media.php';  // Incluir funciones de seguridad

// Configurar encoding UTF-8 para manejo correcto de emoticonos
mb_internal_encoding('UTF-8');
mb_http_output('UTF-8');

include($_SERVER['DOCUMENT_ROOT']."/config_omega.php");
include($_SERVER['DOCUMENT_ROOT']."/apps/config_whatsapp_files.php"); // Validación de archivos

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
	case 4: $texto="SELECT id,ws_date,tipo,formato,mensaje,direction,mensaje2 from omega_report.ws_message where uniqueid='{$uniqueid}' {$aux} order by id asc";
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
	
	// Extraer número del cliente desde uniqueid (formato: to_number_from_number_datetime)
	$uniqueid_parts = explode('_', $uniqueid);
	$client_number = isset($uniqueid_parts[1]) ? $uniqueid_parts[1] : '';
	write_log(" DEBUG - Número cliente extraído: " . $client_number);
	
	while ($fila = mysqli_fetch_array($result)) 
	{
		// Obtener dirección del mensaje para WhatsApp (caso 4)
		$direction = '';
		if ($tipo_cola == 4 && isset($fila["direction"])) {
			$direction = trim($fila["direction"]);
		}
		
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
					
					// Verificar si es multimedia por formato o URL (EXCLUYENDO documentos)
					if (($formato == 'image' || $formato == 'sticker' || 
						strpos($mensaje, '.jpg') !== false || 
						strpos($mensaje, '.jpeg') !== false || 
						strpos($mensaje, '.png') !== false || 
						strpos($mensaje, '.gif') !== false ||
						strpos($mensaje, '.webp') !== false ||
						strpos($mensaje, 'ida.itdchile.cl') !== false) && 
						$formato != 'document') {
						
						// Si es formato local (nuevo sistema)
						if (($formato == 'image' || $formato == 'sticker'|| $formato == 'webp') && strpos($mensaje, '/files/ws/') !== false) {
							// Separar URL de caption si existe
							$partes = explode('|', $mensaje);
							$url_imagen_local = $partes[0];
							$caption = isset($partes[1]) ? $partes[1] : '';
							
							// ===== VALIDACIONES DE ARCHIVO IMAGEN =====
							$extension_imagen = strtolower(pathinfo($url_imagen_local, PATHINFO_EXTENSION));
							
							// Usar función correcta según dirección del mensaje
							if ($direction === 'outbound') {
								// Archivo enviado por agente - usar getAgentFilePath
								$filepath_imagen = getAgentFilePath($url_imagen_local, basename($url_imagen_local, '.' . $extension_imagen));
							} else {
								// Archivo recibido de cliente - usar getLocalFilePath
								$filepath_imagen = getLocalFilePath($url_imagen_local, basename($url_imagen_local, '.' . $extension_imagen));
							}
							
							// Verificar si el archivo existe antes de validar
							if (file_exists($filepath_imagen)) {
								$file_size_bytes_imagen = filesize($filepath_imagen);
								$file_size_mb_imagen = $file_size_bytes_imagen / (1024 * 1024);
								
								// Obtener configuración de archivos y validar
								$fileConfig = new WhatsAppFileConfig($link);
								
								// DEBUG: Ver qué nombre de archivo estamos pasando
								$filename_to_validate = basename($url_imagen_local);
								write_log("⚡ DEBUG IMAGEN - url_imagen_local: $url_imagen_local");
								write_log("⚡ DEBUG IMAGEN - filepath_imagen: $filepath_imagen");
								write_log("⚡ DEBUG IMAGEN - filename_to_validate: $filename_to_validate");
								write_log("⚡ DEBUG IMAGEN - extension_imagen: $extension_imagen");
								write_log("⚡ DEBUG IMAGEN - file_size_mb_imagen: " . number_format($file_size_mb_imagen, 2) . "MB");
								
								$validation_result = $fileConfig->validateClientFile($filename_to_validate, $file_size_mb_imagen, $uniqueid, $client_number);
								
								write_log("⚡ VALIDACIÓN IMAGEN - Archivo: $url_imagen_local ({$extension_imagen}, {$file_size_mb_imagen}MB)");
								write_log("⚡ VALIDACIÓN IMAGEN - Resultado: " . json_encode($validation_result));
								
								if (!$validation_result['valid']) {
									// Generar ID único para la notificación
									$notification_id = 'notification_img_' . $fila["id"] . '_' . time();
									
									// Mostrar mensaje de archivo rechazado en la conversación
									$respuesta .= '<div id="'.$notification_id.'" class="chat-bubble-cliente notification-error" style="align=left; background: #ffebee; border-left: 4px solid #f44336; position: relative;">';
									$respuesta .= '<div style="position: absolute; top: 5px; right: 8px; cursor: pointer; font-size: 16px; color: #999; font-weight: bold;" onclick="closeNotification(\''.$notification_id.'\')">×</div>';
									$respuesta .= '<div style="color: #d32f2f; font-weight: bold; padding-right: 20px;">❌ Imagen Rechazada</div>';
									$respuesta .= '<div style="color: #666; font-size: 12px; margin-top: 4px;">';
									$respuesta .= 'Tipo: ' . strtoupper($extension_imagen) . ' • Tamaño: ' . number_format($file_size_mb_imagen, 2) . 'MB<br>';
									$respuesta .= 'Motivo: ' . $validation_result['auto_message'];
									$respuesta .= '</div>';
									$respuesta .= '<div style="text-align:left;font-size: 13px; margin-top: 8px;">'.$d.'</div></div>';
									
									// Marcar mensaje como procesado para evitar reprocesamiento
									$update_rejected = "UPDATE omega_report.ws_message SET estado_mensaje=1 WHERE id='{$fila["id"]}'";
									$result_rejected = mysqli_query($link, $update_rejected);
									write_log("🚫 IMAGEN RECHAZADA - Mensaje ID: " . $fila["id"] . " marcado como procesado: " . ($result_rejected ? 'SÍ' : 'NO'));
									
									// DEBUG: Verificar variables para inserción automática
									write_log("🔍 DEBUG INSERCIÓN IMAGEN - result_rejected: " . ($result_rejected ? 'TRUE' : 'FALSE'));
									write_log("🔍 DEBUG INSERCIÓN IMAGEN - client_number: '$client_number'");
									write_log("🔍 DEBUG INSERCIÓN IMAGEN - client_number empty: " . (empty($client_number) ? 'TRUE' : 'FALSE'));
									
									// ===== INSERTAR MENSAJE AUTOMÁTICO EN ws_message PARA send_ws.php =====
									if ($result_rejected && !empty($client_number)) {
										write_log("✅ CONDICIONES CUMPLIDAS - Iniciando inserción de mensaje automático IMAGEN");
										// Verificar si ya se envió mensaje automático para ESTE ARCHIVO ESPECÍFICO en los últimos 2 minutos
										$mensaje_escapado = mysqli_real_escape_string($link, $validation_result['auto_message']);
										$nombre_archivo_escapado = mysqli_real_escape_string($link, basename($url_imagen_local));
										$check_auto_query = "SELECT id FROM omega_report.ws_message 
															  WHERE uniqueid = '$uniqueid' 
															  AND tipo = 2 
															  AND direction = 'outbound' 
															  AND mensaje = '$mensaje_escapado'
															  AND ws_date >= DATE_SUB(NOW(), INTERVAL 2 MINUTE)
															  LIMIT 1";
										$check_auto_result = mysqli_query($link, $check_auto_query);
										
										if (mysqli_num_rows($check_auto_result) > 0) {
											write_log("! MENSAJE AUTOMÁTICO IMAGEN RECIENTE YA EXISTE (últimos 2 min) - Saltando inserción");
										} else {
											write_log("✅ MENSAJE AUTOMÁTICO IMAGEN NUEVO - Procediendo con inserción");
											// Usar uniqueid original para el mensaje automático
											$auto_uniqueid = $uniqueid;
											$auto_message = $validation_result['auto_message'];
											
											write_log("🔍 DEBUG INSERT IMAGEN - client_number: '$client_number'");
											write_log("🔍 DEBUG INSERT IMAGEN - auto_uniqueid: '$auto_uniqueid'");
											write_log("🔍 DEBUG INSERT IMAGEN - auto_message: '$auto_message'");
											
											// SOLUCIÓN TRIGGER: Insertar en tabla whatsapp si no existe
											$whatsapp_check = mysqli_query($link, "SELECT id FROM omega_report.whatsapp WHERE uniqueid='$auto_uniqueid'");
											write_log("🔍 DEBUG TRIGGER - Verificando tabla whatsapp para uniqueid: '$auto_uniqueid'");
											if (!$whatsapp_check) {
												write_log("❌ ERROR en query whatsapp_check: " . mysqli_error($link));
											} else {
												write_log("✅ Query whatsapp_check exitosa");
											}
											
											if (mysqli_num_rows($whatsapp_check) == 0) {
												$whatsapp_insert = "INSERT INTO omega_report.whatsapp (uniqueid, ani) VALUES ('$auto_uniqueid', '$client_number')";
												$whatsapp_result = mysqli_query($link, $whatsapp_insert);
												write_log("� TRIGGER FIX IMAGEN - Registro whatsapp creado: " . ($whatsapp_result ? 'SÍ' : 'NO'));
											} else {
												write_log("🔧 TRIGGER FIX IMAGEN - Registro whatsapp ya existe");
											}
											
											// Insertar en ws_message usando prepared statement
											$insert_auto_query = "INSERT INTO omega_report.ws_message (
												uniqueid, ani, ws_date, fecha, tipo, formato, mensaje, 
												estado_mensaje, direction, id_cola, webhook
											) VALUES (?, ?, NOW(), CURDATE(), 2, 'text', ?, 0, 'outbound', 4, 0)";
											
											$stmt = mysqli_prepare($link, $insert_auto_query);
											if ($stmt) {
												mysqli_stmt_bind_param($stmt, 'sss', $auto_uniqueid, $client_number, $auto_message);
												$result_auto = mysqli_stmt_execute($stmt);
												mysqli_stmt_close($stmt);
											} else {
												$result_auto = false;
												write_log("❌ Error preparando statement IMAGEN: " . mysqli_error($link));
											}
											
											write_log("📤 MENSAJE AUTOMÁTICO IMAGEN INSERTADO en ws_message: " . ($result_auto ? 'SÍ' : 'NO'));
											
											if ($result_auto) {
												$insert_id = mysqli_insert_id($link);
												write_log("✅ Mensaje automático IMAGEN listo para send_ws.php - ID: $insert_id");
												write_log("📱 Destinatario: $client_number");
												write_log("📝 Mensaje IMAGEN: " . substr($auto_message, 0, 100) . "...");
												
												// ===== INSERTAR EN ws_file_rejected_log PARA REGISTRO =====
												$nombre_archivo_imagen = basename($url_imagen_local);
												$extension_log_imagen = $extension_imagen;
												$tamano_mb_log_imagen = $file_size_mb_imagen;
												
												// Determinar motivo del rechazo
												$motivo_rechazo_imagen = 'otros';
												switch ($validation_result['code']) {
													case 'SIZE_EXCEEDED':
														$motivo_rechazo_imagen = 'tamano_excedido';
														break;
													case 'TYPE_NOT_ALLOWED':
													case 'RECEPTION_NOT_ALLOWED':
													case 'TYPE_NOT_CONFIGURED':
													case 'EXTENSION_NOT_CONFIGURED':
														$motivo_rechazo_imagen = 'tipo_no_permitido';
														break;
													case 'CORRUPTED':
														$motivo_rechazo_imagen = 'archivo_corrupto';
														break;
													default:
														$motivo_rechazo_imagen = 'otros';
														break;
												}
												
												$insert_log_query_imagen = "INSERT INTO omega.ws_file_rejected_log (
													uniqueid, ani, nombre_archivo, extension, tamano_mb, 
													motivo_rechazo, mensaje_enviado, procesado_por
												) VALUES (?, ?, ?, ?, ?, ?, ?, ?)";
												
												$stmt_log_imagen = mysqli_prepare($link, $insert_log_query_imagen);
												if ($stmt_log_imagen) {
													$procesado_por_imagen = 'sistema';
													mysqli_stmt_bind_param($stmt_log_imagen, 'ssssdsss', 
														$auto_uniqueid, $client_number, $nombre_archivo_imagen, 
														$extension_log_imagen, $tamano_mb_log_imagen, $motivo_rechazo_imagen, 
														$auto_message, $procesado_por_imagen
													);
													$result_log_imagen = mysqli_stmt_execute($stmt_log_imagen);
													mysqli_stmt_close($stmt_log_imagen);
													
													if ($result_log_imagen) {
														$log_id_imagen = mysqli_insert_id($link);
														write_log("📊 REGISTRO IMAGEN CREADO en ws_file_rejected_log - ID: $log_id_imagen");
														write_log("📊 Archivo: $nombre_archivo_imagen ($extension_log_imagen, {$tamano_mb_log_imagen}MB)");
														write_log("📊 Motivo: $motivo_rechazo_imagen");
													} else {
														write_log("❌ ERROR al insertar IMAGEN en ws_file_rejected_log: " . mysqli_error($link));
													}
												} else {
													write_log("❌ ERROR preparando statement IMAGEN para ws_file_rejected_log: " . mysqli_error($link));
												}
											} else {
												write_log("❌ Error al insertar mensaje automático IMAGEN: " . mysqli_error($link));
											}
										}
									} else {
										write_log("❌ CONDICIONES NO CUMPLIDAS - NO se insertará mensaje automático IMAGEN");
										write_log("❌ result_rejected: " . ($result_rejected ? 'TRUE' : 'FALSE'));
										write_log("❌ client_number: '$client_number'");
									}
									
									// ===== ELIMINAR ARCHIVO DE IMAGEN RECHAZADO =====
									if (file_exists($filepath_imagen)) {
										// Verificar permisos antes de intentar eliminar
										if (!is_writable(dirname($filepath_imagen))) {
											write_log("⚠️ PERMISOS IMAGEN - Directorio sin permisos: " . dirname($filepath_imagen));
										}
										
										if (unlink($filepath_imagen)) {
											write_log("🗑️ IMAGEN ELIMINADA - Archivo rechazado eliminado: $filepath_imagen");
											write_log("💾 ESPACIO LIBERADO - Liberados " . number_format($file_size_mb_imagen, 2) . "MB");
										} else {
											$error_msg = error_get_last()['message'] ?? 'Error desconocido';
											write_log("⚠️ ERROR IMAGEN - No se pudo eliminar imagen rechazada: $filepath_imagen");
											write_log("⚠️ DETALLE ERROR - $error_msg");
											write_log("🔧 SOLUCIÓN - Ejecutar: sudo chown -R www-data:www-data " . dirname($filepath_imagen));
										}
									}
									
									continue 2; // Saltar al siguiente mensaje
								}
							} else {
								write_log("⚠️ IMAGEN NO ENCONTRADA - Archivo no existe: $filepath_imagen");
								write_log("⚠️ DEBUG - url_imagen_local: $url_imagen_local");
								write_log("⚠️ DEBUG - Esto indica un problema en get_wsqueue.php");
								
								// ===== MARCAR MENSAJE COMO PROCESADO ANTES DE SALTAR =====
								write_log("🔄 MARCANDO mensaje como procesado para evitar bucle infinito - ID: " . $fila["id"]);
								$update_query = "UPDATE omega_report.ws_message SET estado_mensaje=1 WHERE id='{$fila["id"]}'";
								$update_result = mysqli_query($link, $update_query);
								write_log("🔄 Query de actualización: $update_query/result=" . ($update_result ? '1' : '0'));
								
								// Saltar procesamiento si el archivo no existe
								continue 2;
							}
							
							// Si llegamos aquí, la imagen está aprobada - mostrarla normalmente
							$url_segura = generateSecureMediaUrl($filepath_imagen, $uniqueid);
							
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
					else if (($formato == 'audio' || strpos($mensaje, '.wav') !== false || strpos($mensaje, '.mp3') !== false || strpos($mensaje, 'audio') !== false) && $formato != 'document') {
						// Si es formato 'audio' y el mensaje contiene una ruta local
						if ($formato == 'audio' && strpos($mensaje, '/files/ws/') !== false) {
							// Separar URL de caption si existe
							$partes = explode('|', $mensaje);
							$url_audio_local = $partes[0];
							$caption = isset($partes[1]) ? $partes[1] : '';
							
							// ===== VALIDACIONES DE ARCHIVO AUDIO =====
							$extension_audio = strtolower(pathinfo($url_audio_local, PATHINFO_EXTENSION));
							
							// Usar función correcta según dirección del mensaje
							if ($direction === 'outbound') {
								// Archivo enviado por agente - usar getAgentFilePath
								$filepath_audio = getAgentFilePath($url_audio_local, basename($url_audio_local));
							} else {
								// Archivo recibido de cliente - usar getLocalFilePath
								$filepath_audio = getLocalFilePath($url_audio_local, basename($url_audio_local));
							}
							
							// Verificar si el archivo existe y obtener tamaño
							if (file_exists($filepath_audio)) {
								$file_size_bytes_audio = filesize($filepath_audio);
								$file_size_mb_audio = $file_size_bytes_audio / (1024 * 1024);
								
								// Obtener configuración de archivos y validar
								$fileConfig = new WhatsAppFileConfig($link);
								
								// DEBUG: Ver qué nombre de archivo estamos pasando
								$filename_to_validate = basename($url_audio_local);
								write_log("🔍 DEBUG AUDIO - url_audio_local: $url_audio_local");
								write_log("🔍 DEBUG AUDIO - filename_to_validate: $filename_to_validate");
								write_log("🔍 DEBUG AUDIO - extension_audio: $extension_audio");
								
								$validation_audio = $fileConfig->validateClientFile($filename_to_validate, $file_size_mb_audio, $uniqueid, $client_number);
								
								write_log("📊 VALIDACIÓN AUDIO - Archivo: $url_audio_local ({$extension_audio}, {$file_size_mb_audio}MB)");
								write_log("📊 VALIDACIÓN AUDIO - Resultado: " . json_encode($validation_audio));
								
								if (!$validation_audio['valid']) {
									// Generar ID único para la notificación
									$notification_id = 'notification_audio_' . $fila["id"] . '_' . time();
									
									// Mostrar mensaje de archivo rechazado en la conversación
									$respuesta .= '<div id="'.$notification_id.'" class="chat-bubble-cliente notification-error" style="align=left; background: #ffebee; border-left: 4px solid #f44336; position: relative;">';
									$respuesta .= '<div style="position: absolute; top: 5px; right: 8px; cursor: pointer; font-size: 16px; color: #999; font-weight: bold;" onclick="closeNotification(\''.$notification_id.'\')">×</div>';
									$respuesta .= '<div style="color: #d32f2f; font-weight: bold; padding-right: 20px;">❌ Audio Rechazado</div>';
									$respuesta .= '<div style="color: #666; font-size: 12px; margin-top: 4px;">';
									$respuesta .= 'Tipo: ' . strtoupper($extension_audio) . ' • Tamaño: ' . number_format($file_size_mb_audio, 2) . 'MB<br>';
									$respuesta .= 'Motivo: ' . $validation_audio['auto_message'];
									$respuesta .= '</div>';
									$respuesta .= '<div style="text-align:left;font-size: 13px; margin-top: 8px;">'.$d.'</div></div>';
									
									// Marcar mensaje como procesado para evitar reprocesamiento
									$update_rejected = "UPDATE omega_report.ws_message SET estado_mensaje=1 WHERE id='{$fila["id"]}'";
									$result_rejected = mysqli_query($link, $update_rejected);
									write_log("🚫 AUDIO RECHAZADO - Mensaje ID: " . $fila["id"] . " marcado como procesado: " . ($result_rejected ? 'SÍ' : 'NO'));
									
									// DEBUG: Verificar variables para inserción automática
									write_log("🔍 DEBUG INSERCIÓN - result_rejected: " . ($result_rejected ? 'TRUE' : 'FALSE'));
									write_log("🔍 DEBUG INSERCIÓN - client_number: '$client_number'");
									write_log("🔍 DEBUG INSERCIÓN - client_number empty: " . (empty($client_number) ? 'TRUE' : 'FALSE'));
									
									// ===== INSERTAR MENSAJE AUTOMÁTICO EN ws_message PARA send_ws.php =====
									if ($result_rejected && !empty($client_number)) {
										write_log("✅ CONDICIONES CUMPLIDAS - Iniciando inserción de mensaje automático AUDIO");
										// Verificar si ya se envió mensaje automático similar en los últimos 2 minutos
										$mensaje_escapado = mysqli_real_escape_string($link, $validation_audio['auto_message']);
										$check_auto_query = "SELECT id FROM omega_report.ws_message 
															  WHERE uniqueid = '$uniqueid' 
															  AND tipo = 2 
															  AND direction = 'outbound' 
															  AND mensaje = '$mensaje_escapado'
															  AND ws_date >= DATE_SUB(NOW(), INTERVAL 2 MINUTE)
															  LIMIT 1";
										$check_auto_result = mysqli_query($link, $check_auto_query);
										
										if (mysqli_num_rows($check_auto_result) > 0) {
											write_log("! MENSAJE AUTOMÁTICO AUDIO RECIENTE YA EXISTE (últimos 2 min) - Saltando inserción");
										} else {
											write_log("✅ MENSAJE AUTOMÁTICO AUDIO NUEVO - Procediendo con inserción");
											// Usar uniqueid original para el mensaje automático
											$auto_uniqueid = $uniqueid;
											$auto_message = $validation_audio['auto_message'];
											
											write_log("🔍 DEBUG INSERT AUDIO - client_number: '$client_number'");
											write_log("🔍 DEBUG INSERT AUDIO - auto_uniqueid: '$auto_uniqueid'");
											write_log("🔍 DEBUG INSERT AUDIO - auto_message: '$auto_message'");
											
											// SOLUCIÓN TRIGGER: Insertar en tabla whatsapp si no existe
											$whatsapp_check = mysqli_query($link, "SELECT id FROM omega_report.whatsapp WHERE uniqueid='$auto_uniqueid'");
											write_log("🔍 DEBUG TRIGGER - Verificando tabla whatsapp para uniqueid: '$auto_uniqueid'");
											if (!$whatsapp_check) {
												write_log("❌ ERROR en query whatsapp_check: " . mysqli_error($link));
											} else {
												write_log("✅ Query whatsapp_check exitosa - Registros encontrados: " . mysqli_num_rows($whatsapp_check));
											}
											
											if (mysqli_num_rows($whatsapp_check) == 0) {
												$whatsapp_insert = "INSERT INTO omega_report.whatsapp (uniqueid, ani) VALUES ('$auto_uniqueid', '$client_number')";
												write_log("🔧 TRIGGER - Ejecutando: $whatsapp_insert");
												$whatsapp_result = mysqli_query($link, $whatsapp_insert);
												write_log("🔧 TRIGGER FIX AUDIO - Registro whatsapp creado: " . ($whatsapp_result ? 'SÍ' : 'NO'));
												if (!$whatsapp_result) {
													write_log("❌ ERROR al insertar en whatsapp: " . mysqli_error($link));
												}
											} else {
												write_log("ℹ️ TRIGGER - Registro whatsapp ya existe, no es necesario crear");
											}
											
											// Insertar en ws_message usando prepared statement
											$insert_auto_query = "INSERT INTO omega_report.ws_message (
												uniqueid, ani, ws_date, fecha, tipo, formato, mensaje, 
												estado_mensaje, direction, id_cola, webhook
											) VALUES (?, ?, NOW(), CURDATE(), 2, 'text', ?, 0, 'outbound', 4, 0)";
											
											write_log("🔧 DEBUG - Preparando statement para ws_message");
											$stmt = mysqli_prepare($link, $insert_auto_query);
											if ($stmt) {
												write_log("✅ Statement preparado exitosamente");
												write_log("🔧 DEBUG - Bind params: uniqueid='$auto_uniqueid', ani='$client_number', mensaje='$auto_message'");
												mysqli_stmt_bind_param($stmt, 'sss', $auto_uniqueid, $client_number, $auto_message);
												$result_auto = mysqli_stmt_execute($stmt);
												write_log("🔧 DEBUG - Execute resultado: " . ($result_auto ? 'TRUE' : 'FALSE'));
												if (!$result_auto) {
													write_log("❌ ERROR en stmt_execute: " . mysqli_stmt_error($stmt));
												}
												mysqli_stmt_close($stmt);
											} else {
												$result_auto = false;
												write_log("❌ Error preparando statement AUDIO: " . mysqli_error($link));
											}
											
											write_log(" MENSAJE AUTOMÁTICO AUDIO INSERTADO en ws_message: " . ($result_auto ? 'SÍ' : 'NO'));
											
											if ($result_auto) {
												$insert_id = mysqli_insert_id($link);
												write_log("✅ Mensaje automático AUDIO listo para send_ws.php - ID: $insert_id");
												write_log("📱 Destinatario: $client_number");
												write_log("📝 Mensaje AUDIO: " . substr($auto_message, 0, 100) . "...");
												
												// ===== INSERTAR EN ws_file_rejected_log PARA REGISTRO =====
												$nombre_archivo_audio = basename($url_audio_local);
												$extension_log_audio = $extension_audio;
												$tamano_mb_log_audio = $file_size_mb_audio;
												
												// Determinar motivo del rechazo
												$motivo_rechazo_audio = 'otros';
												switch ($validation_audio['code']) {
													case 'SIZE_EXCEEDED':
														$motivo_rechazo_audio = 'tamano_excedido';
														break;
													case 'TYPE_NOT_ALLOWED':
													case 'RECEPTION_NOT_ALLOWED':
													case 'TYPE_NOT_CONFIGURED':
													case 'EXTENSION_NOT_CONFIGURED':
														$motivo_rechazo_audio = 'tipo_no_permitido';
														break;
													case 'CORRUPTED':
														$motivo_rechazo_audio = 'archivo_corrupto';
														break;
													default:
														$motivo_rechazo_audio = 'otros';
														break;
												}
												
												$insert_log_query_audio = "INSERT INTO omega.ws_file_rejected_log (
													uniqueid, ani, nombre_archivo, extension, tamano_mb, 
													motivo_rechazo, mensaje_enviado, procesado_por
												) VALUES (?, ?, ?, ?, ?, ?, ?, ?)";
												
												$stmt_log_audio = mysqli_prepare($link, $insert_log_query_audio);
												if ($stmt_log_audio) {
													$procesado_por_audio = 'sistema';
													mysqli_stmt_bind_param($stmt_log_audio, 'ssssdsss', 
														$auto_uniqueid, $client_number, $nombre_archivo_audio, 
														$extension_log_audio, $tamano_mb_log_audio, $motivo_rechazo_audio, 
														$auto_message, $procesado_por_audio
													);
													$result_log_audio = mysqli_stmt_execute($stmt_log_audio);
													mysqli_stmt_close($stmt_log_audio);
													
													if ($result_log_audio) {
														$log_id_audio = mysqli_insert_id($link);
														write_log("📊 REGISTRO AUDIO CREADO en ws_file_rejected_log - ID: $log_id_audio");
														write_log("📊 Archivo: $nombre_archivo_audio ($extension_log_audio, {$tamano_mb_log_audio}MB)");
														write_log("📊 Motivo: $motivo_rechazo_audio");
													} else {
														write_log("❌ ERROR al insertar AUDIO en ws_file_rejected_log: " . mysqli_error($link));
													}
												} else {
													write_log("❌ ERROR preparando statement AUDIO para ws_file_rejected_log: " . mysqli_error($link));
												}
											} else {
												write_log("❌ Error al insertar mensaje automático AUDIO: " . mysqli_error($link));
											}
										}
									} else {
										write_log("❌ CONDICIONES NO CUMPLIDAS - NO se insertará mensaje automático AUDIO");
										write_log("❌ result_rejected: " . ($result_rejected ? 'TRUE' : 'FALSE'));
										write_log("❌ client_number: '$client_number'");
									}
									
									// ===== ELIMINAR ARCHIVO DE AUDIO RECHAZADO =====
									if (file_exists($filepath_audio)) {
										// Verificar permisos antes de intentar eliminar
										if (!is_writable(dirname($filepath_audio))) {
											write_log("⚠️ PERMISOS AUDIO - Directorio sin permisos: " . dirname($filepath_audio));
										}
										
										if (unlink($filepath_audio)) {
											write_log("🗑️ AUDIO ELIMINADO - Archivo rechazado eliminado: $filepath_audio");
											write_log("💾 ESPACIO LIBERADO - Liberados " . number_format($file_size_mb_audio, 2) . "MB");
										} else {
											$error_msg = error_get_last()['message'] ?? 'Error desconocido';
											write_log("⚠️ ERROR AUDIO - No se pudo eliminar audio rechazado: $filepath_audio");
											write_log("⚠️ DETALLE ERROR - $error_msg");
											write_log("🔧 SOLUCIÓN - Ejecutar: sudo chown -R www-data:www-data " . dirname($filepath_audio));
										}
									}
									
									continue 2; // Saltar al siguiente mensaje
								}
							}
							
							// Si llegamos aquí, el audio es válido o no se pudo validar - proceder con renderizado normal
							$url_segura = generateSecureMediaUrl($filepath_audio, $uniqueid);
							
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
							if (!empty($caption)) {
								$respuesta .= '<div style="margin-top: 5px; font-size: 12px; color: #666; font-style: italic;">'.$caption.'</div>';
							}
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
					else if (($formato == 'video' || strpos($mensaje, '.mp4') !== false || strpos($mensaje, 'video') !== false) && $formato != 'document') {
						// Si es formato 'video' y el mensaje contiene una ruta local
						if ($formato == 'video' && strpos($mensaje, '/files/ws/') !== false) {
							// Separar URL de caption si existe
							$partes = explode('|', $mensaje);
							$url_video_local = $partes[0];
							$caption = isset($partes[1]) ? $partes[1] : '';
							
							// ===== VALIDACIONES DE ARCHIVO VIDEO =====
							$extension_video = strtolower(pathinfo($url_video_local, PATHINFO_EXTENSION));
							
							// Usar función correcta según dirección del mensaje
							if ($direction === 'outbound') {
								// Archivo enviado por agente - usar getAgentFilePath
								$filepath_video = getAgentFilePath($url_video_local, basename($url_video_local, '.mp4'));
							} else {
								// Archivo recibido de cliente - usar getLocalFilePath
								$filepath_video = getLocalFilePath($url_video_local, basename($url_video_local, '.mp4'));
							}
							
							// Verificar si el archivo existe y obtener tamaño
							if (file_exists($filepath_video)) {
								$file_size_bytes_video = filesize($filepath_video);
								$file_size_mb_video = $file_size_bytes_video / (1024 * 1024);
								
								// Obtener configuración de archivos y validar
								$fileConfig = new WhatsAppFileConfig($link);
								
								// DEBUG: Ver qué nombre de archivo estamos pasando
								$filename_to_validate = basename($url_video_local);
								write_log(" DEBUG VIDEO - url_video_local: $url_video_local");
								write_log(" DEBUG VIDEO - filename_to_validate: $filename_to_validate");
								write_log(" DEBUG VIDEO - extension_video: $extension_video");
								
								$validation_video = $fileConfig->validateClientFile($filename_to_validate, $file_size_mb_video, $uniqueid, $client_number);
								
								write_log(" VALIDACIÓN VIDEO - Archivo: $url_video_local ({$extension_video}, {$file_size_mb_video}MB)");
								write_log(" VALIDACIÓN VIDEO - Resultado: " . json_encode($validation_video));
								
								if (!$validation_video['valid']) {
									// Generar ID único para la notificación
									$notification_id = 'notification_video_' . $fila["id"] . '_' . time();
									
									// Mostrar mensaje de archivo rechazado en la conversación
									$respuesta .= '<div id="'.$notification_id.'" class="chat-bubble-cliente notification-error" style="align=left; background: #ffebee; border-left: 4px solid #f44336; position: relative;">';
									$respuesta .= '<div style="position: absolute; top: 5px; right: 8px; cursor: pointer; font-size: 16px; color: #999; font-weight: bold;" onclick="closeNotification(\''.$notification_id.'\')">×</div>';
									$respuesta .= '<div style="color: #d32f2f; font-weight: bold; padding-right: 20px;">❌ Video Rechazado</div>';
									$respuesta .= '<div style="color: #666; font-size: 12px; margin-top: 4px;">';
									$respuesta .= 'Tipo: ' . strtoupper($extension_video) . ' • Tamaño: ' . number_format($file_size_mb_video, 2) . 'MB<br>';
									$respuesta .= 'Motivo: ' . $validation_video['auto_message'];
									$respuesta .= '</div>';
									$respuesta .= '<div style="text-align:left;font-size: 13px; margin-top: 8px;">'.$d.'</div></div>';
									
									// Marcar mensaje como procesado para evitar reprocesamiento
									$update_rejected = "UPDATE omega_report.ws_message SET estado_mensaje=1 WHERE id='{$fila["id"]}'";
									$result_rejected = mysqli_query($link, $update_rejected);
									write_log("🚫 VIDEO RECHAZADO - Mensaje ID: " . $fila["id"] . " marcado como procesado: " . ($result_rejected ? 'SÍ' : 'NO'));
									
									// DEBUG: Verificar variables para inserción automática
									write_log("🔍 DEBUG INSERCIÓN VIDEO - result_rejected: " . ($result_rejected ? 'TRUE' : 'FALSE'));
									write_log("🔍 DEBUG INSERCIÓN VIDEO - client_number: '$client_number'");
									write_log("🔍 DEBUG INSERCIÓN VIDEO - client_number empty: " . (empty($client_number) ? 'TRUE' : 'FALSE'));
									
									// ===== INSERTAR MENSAJE AUTOMÁTICO EN ws_message PARA send_ws.php =====
									if ($result_rejected && !empty($client_number)) {
										write_log("✅ CONDICIONES CUMPLIDAS - Iniciando inserción de mensaje automático VIDEO");
										// Verificar si ya se envió mensaje automático similar en los últimos 2 minutos
										$mensaje_escapado = mysqli_real_escape_string($link, $validation_video['auto_message']);
										$check_auto_query = "SELECT id FROM omega_report.ws_message 
															  WHERE uniqueid = '$uniqueid' 
															  AND tipo = 2 
															  AND direction = 'outbound' 
															  AND mensaje = '$mensaje_escapado'
															  AND ws_date >= DATE_SUB(NOW(), INTERVAL 2 MINUTE)
															  LIMIT 1";
										$check_auto_result = mysqli_query($link, $check_auto_query);
										
										if (mysqli_num_rows($check_auto_result) > 0) {
											write_log("! MENSAJE AUTOMÁTICO VIDEO RECIENTE YA EXISTE (últimos 2 min) - Saltando inserción");
										} else {
											write_log("✅ MENSAJE AUTOMÁTICO VIDEO NUEVO - Procediendo con inserción");
											// Usar uniqueid original para el mensaje automático
											$auto_uniqueid = $uniqueid;
											$auto_message = $validation_video['auto_message'];
											
											write_log(" DEBUG INSERT VIDEO - client_number: '$client_number'");
											write_log(" DEBUG INSERT VIDEO - auto_uniqueid: '$auto_uniqueid'");
											write_log(" DEBUG INSERT VIDEO - auto_message: '$auto_message'");
											
											// SOLUCIÓN TRIGGER: Insertar en tabla whatsapp si no existe
											$whatsapp_check = mysqli_query($link, "SELECT id FROM omega_report.whatsapp WHERE uniqueid='$auto_uniqueid'");
											if (mysqli_num_rows($whatsapp_check) == 0) {
												$whatsapp_insert = "INSERT INTO omega_report.whatsapp (uniqueid, ani) VALUES ('$auto_uniqueid', '$client_number')";
												$whatsapp_result = mysqli_query($link, $whatsapp_insert);
												write_log("🔧 TRIGGER FIX VIDEO - Registro whatsapp creado: " . ($whatsapp_result ? 'SÍ' : 'NO'));
											}
											
											// Insertar en ws_message usando prepared statement
											$insert_auto_query = "INSERT INTO omega_report.ws_message (
												uniqueid, ani, ws_date, fecha, tipo, formato, mensaje, 
												estado_mensaje, direction, id_cola, webhook
											) VALUES (?, ?, NOW(), CURDATE(), 2, 'text', ?, 0, 'outbound', 4, 0)";
											
											$stmt = mysqli_prepare($link, $insert_auto_query);
											if ($stmt) {
												mysqli_stmt_bind_param($stmt, 'sss', $auto_uniqueid, $client_number, $auto_message);
												$result_auto = mysqli_stmt_execute($stmt);
												mysqli_stmt_close($stmt);
											} else {
												$result_auto = false;
												write_log("❌ Error preparando statement VIDEO: " . mysqli_error($link));
											}
											
											write_log("📤 MENSAJE AUTOMÁTICO VIDEO INSERTADO en ws_message: " . ($result_auto ? 'SÍ' : 'NO'));
											
											if ($result_auto) {
												$insert_id = mysqli_insert_id($link);
												write_log("✅ Mensaje automático VIDEO listo para send_ws.php - ID: $insert_id");
												write_log("📱 Destinatario: $client_number");
												write_log("📝 Mensaje VIDEO: " . substr($auto_message, 0, 100) . "...");
												
												// ===== INSERTAR EN ws_file_rejected_log PARA REGISTRO =====
												$nombre_archivo_video = basename($url_video_local);
												$extension_log_video = $extension_video;
												$tamano_mb_log_video = $file_size_mb_video;
												
												// Determinar motivo del rechazo
												$motivo_rechazo_video = 'otros';
												switch ($validation_video['code']) {
													case 'SIZE_EXCEEDED':
														$motivo_rechazo_video = 'tamano_excedido';
														break;
													case 'TYPE_NOT_ALLOWED':
													case 'RECEPTION_NOT_ALLOWED':
													case 'TYPE_NOT_CONFIGURED':
													case 'EXTENSION_NOT_CONFIGURED':
														$motivo_rechazo_video = 'tipo_no_permitido';
														break;
													case 'CORRUPTED':
														$motivo_rechazo_video = 'archivo_corrupto';
														break;
													default:
														$motivo_rechazo_video = 'otros';
														break;
												}
												
												$insert_log_query_video = "INSERT INTO omega.ws_file_rejected_log (
													uniqueid, ani, nombre_archivo, extension, tamano_mb, 
													motivo_rechazo, mensaje_enviado, procesado_por
												) VALUES (?, ?, ?, ?, ?, ?, ?, ?)";
												
												$stmt_log_video = mysqli_prepare($link, $insert_log_query_video);
												if ($stmt_log_video) {
													$procesado_por_video = 'sistema';
													mysqli_stmt_bind_param($stmt_log_video, 'ssssdsss', 
														$auto_uniqueid, $client_number, $nombre_archivo_video, 
														$extension_log_video, $tamano_mb_log_video, $motivo_rechazo_video, 
														$auto_message, $procesado_por_video
													);
													$result_log_video = mysqli_stmt_execute($stmt_log_video);
													mysqli_stmt_close($stmt_log_video);
													
													if ($result_log_video) {
														$log_id_video = mysqli_insert_id($link);
														write_log("📊 REGISTRO VIDEO CREADO en ws_file_rejected_log - ID: $log_id_video");
														write_log("📊 Archivo: $nombre_archivo_video ($extension_log_video, {$tamano_mb_log_video}MB)");
														write_log("📊 Motivo: $motivo_rechazo_video");
													} else {
														write_log("❌ ERROR al insertar VIDEO en ws_file_rejected_log: " . mysqli_error($link));
													}
												} else {
													write_log("❌ ERROR preparando statement VIDEO para ws_file_rejected_log: " . mysqli_error($link));
												}
											} else {
												write_log("❌ Error al insertar mensaje automático VIDEO: " . mysqli_error($link));
											}
										}
									} else {
										write_log("❌ CONDICIONES NO CUMPLIDAS - NO se insertará mensaje automático VIDEO");
										write_log("❌ result_rejected: " . ($result_rejected ? 'TRUE' : 'FALSE'));
										write_log("❌ client_number: '$client_number'");
									}
									
									// ===== ELIMINAR ARCHIVO DE VIDEO RECHAZADO =====
									if (file_exists($filepath_video)) {
										// Verificar permisos antes de intentar eliminar
										if (!is_writable(dirname($filepath_video))) {
											write_log("⚠️ PERMISOS VIDEO - Directorio sin permisos: " . dirname($filepath_video));
										}
										
										if (unlink($filepath_video)) {
											write_log("🗑️ VIDEO ELIMINADO - Archivo rechazado eliminado: $filepath_video");
											write_log("💾 ESPACIO LIBERADO - Liberados " . number_format($file_size_mb_video, 2) . "MB");
										} else {
											$error_msg = error_get_last()['message'] ?? 'Error desconocido';
											write_log("⚠️ ERROR VIDEO - No se pudo eliminar video rechazado: $filepath_video");
											write_log("⚠️ DETALLE ERROR - $error_msg");
											write_log("🔧 SOLUCIÓN - Ejecutar: sudo chown -R www-data:www-data " . dirname($filepath_video));
										}
									}
									
									continue 2; // Saltar al siguiente mensaje
								}
							}
							
							// Si llegamos aquí, el video es válido o no se pudo validar - proceder con renderizado normal
							$url_segura = generateSecureMediaUrl($filepath_video, $uniqueid);
							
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
						}
					}
					// Verificar si es documento O imagen mal clasificada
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
						strpos($mensaje, '.bin') !== false ||
						strpos($mensaje, '.jpg') !== false || 
						strpos($mensaje, '.jpeg') !== false || 
						strpos($mensaje, '.png') !== false || 
						strpos($mensaje, '.gif') !== false || 
						strpos($mensaje, '.webp') !== false) {
						
						write_log("🔍 DETECTADO DOCUMENTO - formato: '$formato', mensaje: '$mensaje'");
						
						// Si es formato 'document' y el mensaje contiene una ruta local (EXCLUYENDO archivos de salida)
						if ($formato == 'document' && strpos($mensaje, '/files/ws/') !== false && strpos($mensaje, '/files/ws/out/') === false) {
							write_log("🔵 SECCIÓN 1 - DOCUMENTO ENTRANTE - ID: {$fila['id']}, formato: $formato, mensaje: $mensaje");
							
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
								case 'jpg':
								case 'jpeg':
									$icono = '🖼️';
									$tipo_archivo = 'Imagen JPEG';
									break;
								case 'png':
									$icono = '🖼️';
									$tipo_archivo = 'Imagen PNG';
									break;
								case 'gif':
									$icono = '🎞️';
									$tipo_archivo = 'Imagen GIF';
									break;
								case 'webp':
									$icono = '🖼️';
									$tipo_archivo = 'Imagen WebP';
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
							
							// ====== VALIDACIÓN DE ARCHIVOS ======
							// ===== INICIALIZAR VARIABLES ANTES DE VALIDACIÓN =====
							$extension_for_validation = $extension; // Inicializar con extensión original
							$numero_cliente = $client_number; // Usar variable ya definida al inicio
							$validation_result = ['valid' => true, 'auto_message' => '', 'code' => 'VALID']; // Por defecto válido
							$real_extension = $extension; // Inicializar extensión real
							$file_size_mb = 0; // Inicializar tamaño
							$file_size_bytes = 0; // Inicializar tamaño en bytes
							$full_file_path = ''; // Inicializar ruta
							$documento_ya_renderizado = false; // Variable de control para evitar duplicación
							
							try {
								// Obtener configuración de archivos
								$fileConfig = new WhatsAppFileConfig($link);
								
								// USAR LA RUTA CORRECTA DESDE EL PRINCIPIO usando la función apropiada según dirección
								if ($direction === 'outbound') {
									// Archivo enviado por agente - usar getAgentFilePath
									$full_file_path = getAgentFilePath($url_documento_local, basename($url_documento_local));
								} else {
									// Archivo recibido de cliente - usar getLocalFilePath
									$full_file_path = getLocalFilePath($url_documento_local, basename($url_documento_local));
								}
								$real_extension = $extension; // Extensión real del archivo
								$temp_downloaded = false;
								$file_size_mb = 0;
								$file_size_bytes = 0; // Inicializar aquí ANTES de usar en cache_key
								
								write_log(" DEBUG - Verificando archivo:");
								write_log(" DEBUG - URL documento local: $url_documento_local");
								write_log(" DEBUG - Ruta correcta calculada: $full_file_path");
								write_log(" DEBUG - Archivo existe: " . (file_exists($full_file_path) ? 'SÍ' : 'NO'));
								
								if (file_exists($full_file_path)) {
									//  ARCHIVO ENCONTRADO - Usar el archivo real descargado por get_wsqueue
									$file_size_bytes = filesize($full_file_path);
									$file_size_mb = $file_size_bytes / (1024 * 1024); // Convertir a MB
									
									// DEBUG DETALLADO DEL ARCHIVO
									write_log(" DEBUG ARCHIVO DETALLADO:");
									write_log(" - Ruta completa: $full_file_path");
									write_log(" - Extensión original: $extension");
									
									// Leer los primeros bytes para debug
									$file_handle = fopen($full_file_path, 'rb');
									if ($file_handle) {
										$first_bytes = fread($file_handle, 200);
										fclose($file_handle);
										$hex_dump = bin2hex(substr($first_bytes, 0, 20));
										write_log(" - Primeros 20 bytes (hex): $hex_dump");
										write_log(" - Primeros 200 chars: " . substr($first_bytes, 0, 200));
										
										// Verificar si es realmente un PDF cuando dice serlo
										if ($extension === 'pdf' && !empty($first_bytes)) {
											$is_real_pdf = (substr($first_bytes, 0, 4) === '%PDF');
											write_log(" - Es realmente PDF: " . ($is_real_pdf ? 'SÍ' : 'NO'));
											if (!$is_real_pdf && $file_size_bytes < 1000000) { // Si no es PDF y es menor a 1MB
												write_log(" - ARCHIVO CORRUPTO: Dice ser PDF pero no tiene firma PDF");
											}
										}
									}
									
									// Obtener extensión real del archivo usando la clase
									$real_extension = $fileConfig->detectRealExtension($full_file_path);
									if (!$real_extension) {
										$real_extension = strtolower(pathinfo($full_file_path, PATHINFO_EXTENSION));
									}
									
									write_log(" DEBUG - Archivo encontrado localmente:");
									write_log(" DEBUG - Tamaño real: {$file_size_mb}MB ({$file_size_bytes} bytes)");
									write_log(" DEBUG - Extensión detectada: $real_extension");
									write_log(" DEBUG - Extensión original: $extension");
									
								} else {
									write_log("❌ ERROR - Archivo no encontrado en ruta esperada: $full_file_path");
									write_log("❌ Esto indica que get_wsqueue.php no descargó el archivo correctamente");
									write_log("🚫 PROBLEMA TÉCNICO - No marcar como procesado para permitir reintento");
									
									// NO marcar como procesado cuando hay problemas técnicos
									// Esto permite que el sistema lo reintente más tarde
									write_log("⏭️ SALTANDO AL SIGUIENTE MENSAJE - ID: " . $fila["id"] . " quedará en estado_mensaje=0");
									
									// Saltar al siguiente mensaje SIN marcar como procesado
									continue 2;
								}
								
								// ===== VERIFICAR CACHE DE VALIDACIÓN PRIMERO =====
								// Crear cache key único basado en archivo, mensaje ID, tamaño Y estado_mensaje
								// Incluir estado_mensaje para invalidar cache cuando se resetea un mensaje
								$current_estado = $fila["estado_mensaje"] ?? 0;
								$cache_key = "file_validation_" . md5($url_documento_local . "_" . $fila["id"] . "_" . $file_size_bytes . "_estado_" . $current_estado);
								$cache_file = "/tmp/$cache_key.cache";
								$processing_lock = "/tmp/$cache_key.processing";
								
								// Verificar si este mensaje específico ya fue procesado
								if (file_exists($cache_file) && (time() - filemtime($cache_file)) < 86400) { // 24 horas
									$cached_result = json_decode(file_get_contents($cache_file), true);
									if ($cached_result && isset($cached_result['processed'])) {
										// Si ya fue procesado Y es válido, mostrarlo normalmente
										if (isset($cached_result['valid']) && $cached_result['valid'] === true) {
											write_log(" CACHE - Mensaje ID {$fila["id"]} ya procesado y es válido, mostrando...");
											$validation_result = $cached_result;
											goto process_validation_result;
										} else {
											write_log(" CACHE - Mensaje ID {$fila["id"]} ya fue procesado pero no es válido, saltando...");
											continue 2; // Solo saltar si NO es válido
										}
									}
								}
								
								// Verificar si ya hay otro proceso validando este archivo
								if (file_exists($processing_lock) && (time() - filemtime($processing_lock)) < 30) {
									write_log(" LOCK - Otro proceso ya está validando este archivo, saltando...");
									break; // Saltar al siguiente mensaje
								}
								
								// Verificar si ya validamos este archivo recientemente (últimos 5 minutos)
								if (file_exists($cache_file) && (time() - filemtime($cache_file)) < 300) {
									$cached_result = json_decode(file_get_contents($cache_file), true);
									if ($cached_result && isset($cached_result['valid'])) {
										write_log(" CACHE - Usando resultado de validación en cache para: $url_documento_local");
										write_log(" CACHE - Resultado: " . json_encode($cached_result));
										$validation_result = $cached_result;
										
										// Saltar directamente al procesamiento del resultado
										goto process_validation_result;
									}
								}
								
								// Crear lock de procesamiento
								file_put_contents($processing_lock, time());
								write_log(" LOCK - Creado lock de procesamiento: $processing_lock");
								
								// ===== COMENZAR VALIDACIÓN =====
								write_log(" DEBUG - INICIANDO VALIDACIÓN de archivo: $url_documento_local");
								write_log(" DEBUG - Paso 1: Extrayendo número de cliente...");
								
								// EXTRAER NÚMERO DIRECTAMENTE DEL UNIQUEID (evitar método que se cuelga)
								$uniqueid_parts = explode('_', $uniqueid);
								$numero_cliente = isset($uniqueid_parts[1]) ? $uniqueid_parts[1] : '';
								write_log(" DEBUG - Número cliente extraído directamente: $numero_cliente");
								write_log(" DEBUG - Paso 2: Preparando datos para validación...");
								
								// Usar extensión real detectada para validación
								// LÓGICA ESPECIAL PARA ARCHIVOS .bin
								if ($extension === 'bin') {
									// Para archivos .bin, rechazar automáticamente ya que no sabemos qué son realmente
									write_log("🔍 DEBUG - Archivo .bin detectado - aplicando validación estricta");
									$extension_for_validation = 'bin'; // Usar bin directamente, que debe estar configurado como no permitido
								} else {
									// Para otras extensiones, usar la detección normal
									$extension_for_validation = !empty($real_extension) ? $real_extension : $extension;
								}
								write_log(" DEBUG - Extensión para validación: $extension_for_validation (real: $real_extension, original: $extension)");
								write_log(" DEBUG - Tamaño para validación: {$file_size_mb}MB");
								write_log(" DEBUG - Paso 3: Iniciando validación simplificada...");
								
								// *** VALIDACIÓN SIMPLIFICADA CON TIMEOUT ***
								write_log(" DEBUG - INICIANDO VALIDACIÓN SIMPLIFICADA de archivo: $url_documento_local");
								
								// Establecer timeout de 10 segundos para evitar cuelgues
								set_time_limit(10);
								$validation_start_time = time();
								
								try {
									// *** VALIDACIÓN REAL CONTRA TABLA ws_file_config ***
									write_log(" DEBUG - INICIANDO VALIDACIÓN REAL contra ws_file_config");
									
									// Consultar configuración del tipo de archivo
									$config_query = "SELECT tipo_archivo, permitido_recepcion, tamano_maximo_mb, mensaje_error_tipo, mensaje_error_tamano 
													  FROM omega.ws_file_config 
													  WHERE tipo_archivo = '$extension_for_validation' AND activo = 1";
									$config_result = mysqli_query($link, $config_query);
									
									if ($config_result && $config_row = mysqli_fetch_assoc($config_result)) {
										write_log(" CONFIG - Tipo: {$config_row['tipo_archivo']}, Permitido: {$config_row['permitido_recepcion']}, Max: {$config_row['tamano_maximo_mb']}MB");
										
										// Verificar si el tipo de archivo está permitido
										if ($config_row['permitido_recepcion'] == 0) {
											write_log("❌ TIPO NO PERMITIDO - {$extension_for_validation}");
											$validation_result = [
												'valid' => false,
												'auto_message' => !empty($config_row['mensaje_error_tipo']) ? $config_row['mensaje_error_tipo'] : "El tipo de archivo {$extension_for_validation} no está permitido.",
												'code' => 'TYPE_NOT_ALLOWED',
												'file_path' => $url_documento_local,
												'file_extension' => $extension_for_validation
											];
										} elseif ($file_size_mb > $config_row['tamano_maximo_mb']) {
											write_log("❌ TAMAÑO EXCEDIDO - {$file_size_mb}MB > {$config_row['tamano_maximo_mb']}MB");
											$validation_result = [
												'valid' => false,
												'auto_message' => !empty($config_row['mensaje_error_tamano']) ? $config_row['mensaje_error_tamano'] : "El archivo {$extension_for_validation} supera el tamaño máximo permitido de {$config_row['tamano_maximo_mb']}MB.",
												'code' => 'SIZE_EXCEEDED',
												'file_path' => $url_documento_local,
												'file_extension' => $extension_for_validation
											];
										} else {
											write_log("✅ ARCHIVO VÁLIDO SEGÚN CONFIG - {$extension_for_validation}: {$file_size_mb}MB <= {$config_row['tamano_maximo_mb']}MB");
											$validation_result = [
												'valid' => true,
												'auto_message' => '',
												'code' => 'VALID',
												'file_path' => $url_documento_local,
												'file_extension' => $extension_for_validation
											];
										}
									} else {
										// Tipo de archivo no configurado - rechazar por defecto
										write_log("❌ TIPO NO CONFIGURADO - {$extension_for_validation} no está en ws_file_config");
										$validation_result = [
											'valid' => false,
											'auto_message' => "El tipo de archivo {$extension_for_validation} no está configurado en el sistema.",
											'code' => 'TYPE_NOT_CONFIGURED',
											'file_path' => $url_documento_local,
											'file_extension' => $extension_for_validation
										];
									}
									
									// Verificación adicional para archivos corruptos
									if ($file_size_bytes < 1024) {
										write_log("❌ ARCHIVO CORRUPTO - Tamaño sospechoso: {$file_size_bytes} bytes");
										$validation_result = [
											'valid' => false,
											'auto_message' => "El archivo no se pudo procesar correctamente. Por favor intente enviarlo nuevamente.",
											'code' => 'CORRUPTED',
											'file_path' => $url_documento_local,
											'file_extension' => $extension_for_validation
										];
									}
									
									$validation_time = time() - $validation_start_time;
									write_log("⏱️ VALIDACIÓN COMPLETADA en {$validation_time} segundos");
									
								} catch (Exception $e) {
									write_log("💥 ERROR EN VALIDACIÓN: " . $e->getMessage());
									$validation_result = [
										'valid' => false,
										'auto_message' => "Error interno al procesar el archivo. Por favor intente nuevamente.",
										'code' => 'ERROR',
										'file_path' => $url_documento_local,
										'file_extension' => $extension_for_validation
									];
								}
								
								// ===== GUARDAR RESULTADO EN CACHE =====
								// Marcar como procesado para evitar reprocesamiento
								$validation_result['processed'] = true;
								$validation_result['message_id'] = $fila["id"];
								$validation_result['timestamp'] = time();
								file_put_contents($cache_file, json_encode($validation_result));
								write_log("📋 CACHE - Resultado guardado en cache: $cache_file");
								
								// Liberar lock de procesamiento
								if (file_exists($processing_lock)) {
									unlink($processing_lock);
									write_log("🔓 LOCK - Lock de procesamiento liberado");
								}
								
								// ===== PROCESAR RESULTADO DE VALIDACIÓN =====
								process_validation_result:
								write_log("✅ DEBUG - Validación simplificada completada");
								write_log("📊 DEBUG - Resultado: " . json_encode($validation_result));
								
								if (!$validation_result['valid']) {
									write_log(" ARCHIVO RECHAZADO: " . $validation_result['auto_message']);
									write_log(" Archivo: $url_documento_local ($extension_for_validation, {$file_size_mb}MB)");
									write_log(" Cliente: " . $numero_cliente);
									
									// ELIMINAR ARCHIVO RECHAZADO COMPLETAMENTE
									if (file_exists($full_file_path)) {
										// Verificar permisos antes de intentar eliminar
										if (!is_writable(dirname($full_file_path))) {
											write_log("⚠️ PERMISOS - Directorio sin permisos de escritura: " . dirname($full_file_path));
											// Intentar corregir permisos del directorio
											$dir_path = dirname($full_file_path);
											if (function_exists('posix_getpwuid') && function_exists('posix_geteuid')) {
												$process_user = posix_getpwuid(posix_geteuid())['name'];
												write_log("🔧 PROCESO - PHP ejecutándose como usuario: $process_user");
											}
										}
										
										// Eliminar físicamente el archivo rechazado del servidor
										if (unlink($full_file_path)) {
											write_log("🗑️ ARCHIVO ELIMINADO - Archivo rechazado eliminado completamente: $full_file_path");
											write_log("💾 ESPACIO LIBERADO - Liberados " . number_format($file_size_mb, 2) . "MB de espacio");
										} else {
											$error_msg = error_get_last()['message'] ?? 'Error desconocido';
											write_log("⚠️ ERROR ELIMINACIÓN - No se pudo eliminar archivo rechazado: $full_file_path");
											write_log("⚠️ DETALLE ERROR - $error_msg");
											write_log("🔧 SOLUCIÓN - Ejecutar: sudo chown -R www-data:www-data " . dirname($full_file_path));
										}
									}
									
									// Generar ID único para la notificación
									$notification_id = 'notification_file_' . $fila["id"] . '_' . time();
									
									// Mostrar mensaje de archivo rechazado CON TAMAÑO REAL
									$respuesta .= '<div id="'.$notification_id.'" class="chat-bubble-cliente notification-error" style="align=left; background: #ffebee; border-left: 4px solid #f44336; position: relative;">';
									$respuesta .= '<div style="position: absolute; top: 5px; right: 8px; cursor: pointer; font-size: 16px; color: #999; font-weight: bold;" onclick="closeNotification(\''.$notification_id.'\')">×</div>';
									$respuesta .= '<div style="color: #d32f2f; font-weight: bold; padding-right: 20px;">Archivo Rechazado</div>';
									$respuesta .= '<div style="color: #666; font-size: 12px; margin-top: 4px;">';
									$respuesta .= 'Tipo: ' . strtoupper($extension_for_validation) . ' • Tamaño: ' . number_format($file_size_mb, 2) . 'MB<br>';
									$respuesta .= 'Motivo: ' . $validation_result['auto_message'];
									$respuesta .= '</div>';
									$respuesta .= '<div style="text-align:left;font-size: 13px; margin-top: 8px;">'.$d.'</div></div>';
									
									// MARCAR MENSAJE COMO PROCESADO INMEDIATAMENTE PARA EVITAR BUCLE
									$update_rejected = "";
									switch ($tipo_cola) {
										case 3: $update_rejected = "UPDATE omega_report.chat_message SET estado_mensaje=1 WHERE id='{$fila["id"]}'";
												break;		
										case 4: $update_rejected = "UPDATE omega_report.ws_message SET estado_mensaje=1 WHERE id='{$fila["id"]}'";
												break;
										case 10: $update_rejected = "UPDATE omega_report.fb_message SET estado_mensaje=1 WHERE id='{$fila["id"]}'";
												break;
										case 11: $update_rejected = "UPDATE omega_report.ig_message SET estado_mensaje=1 WHERE id='{$fila["id"]}'";
												break;
									}
									if (!empty($update_rejected)) {
										$result_rejected = mysqli_query($link, $update_rejected);
										write_log(" ARCHIVO RECHAZADO - Mensaje marcado como procesado inmediatamente: " . ($result_rejected ? 'SÍ' : 'NO'));
										write_log(" Query: " . $update_rejected);
										
										// ===== INSERTAR MENSAJE AUTOMÁTICO EN ws_message PARA send_ws.php =====
										if ($result_rejected && $tipo_cola == 4 && !empty($numero_cliente)) {
											
											// ===== VERIFICAR SI YA SE ENVIÓ MENSAJE AUTOMÁTICO PARA ESTE ARCHIVO =====
											// Usar el mensaje completo + timestamp para verificar si ya existe un mensaje muy reciente
											$mensaje_escapado = mysqli_real_escape_string($link, $validation_result['auto_message']);
											$check_auto_query = "SELECT id FROM omega_report.ws_message 
																  WHERE uniqueid = '$uniqueid' 
																  AND tipo = 2 
																  AND direction = 'outbound' 
																  AND mensaje = '$mensaje_escapado'
																  AND ws_date >= DATE_SUB(NOW(), INTERVAL 2 MINUTE)
																  LIMIT 1";
											$check_auto_result = mysqli_query($link, $check_auto_query);
											
											if (mysqli_num_rows($check_auto_result) > 0) {
												write_log("! MENSAJE AUTOMÁTICO DOCUMENTO RECIENTE YA EXISTE (últimos 2 min) - Saltando inserción para: '$mensaje_escapado'");
											} else {
												write_log("✅ MENSAJE AUTOMÁTICO DOCUMENTO NUEVO - Procediendo con inserción para: '$mensaje_escapado'");
												// Extraer datos del uniqueid original para crear nuevo uniqueid
												$uniqueid_parts = explode('_', $uniqueid);
												if (count($uniqueid_parts) >= 3) {
												$from_number = $uniqueid_parts[0]; // Número empresa
												// $to_number YA lo tenemos como $numero_cliente
												$timestamp = $uniqueid_parts[2];   // Timestamp original
												
												// Crear nuevo uniqueid para el mensaje automático
												// IMPORTANTE: usar uniqueid ORIGINAL para que el trigger encuentre el ani
												$auto_uniqueid = $uniqueid; // Usar uniqueid original, no generar uno nuevo
												
												// Mensaje automático SOLO con el motivo
												$auto_message = $validation_result['auto_message'];
												
												// DEBUG: Verificar valores antes del INSERT
												write_log(" DEBUG INSERT - numero_cliente: '$numero_cliente'");
												write_log(" DEBUG INSERT - auto_uniqueid: '$auto_uniqueid'");
												write_log(" DEBUG INSERT - auto_message: '$auto_message'");
												
												// SOLUCIÓN TRIGGER: Insertar en tabla whatsapp para que trigger funcione
												$whatsapp_check = mysqli_query($link, "SELECT id FROM omega_report.whatsapp WHERE uniqueid='$auto_uniqueid'");
												if (mysqli_num_rows($whatsapp_check) == 0) {
													$whatsapp_insert = "INSERT INTO omega_report.whatsapp (uniqueid, ani) VALUES ('$auto_uniqueid', '$numero_cliente')";
													$whatsapp_result = mysqli_query($link, $whatsapp_insert);
													write_log(" TRIGGER FIX - Registro whatsapp creado: " . ($whatsapp_result ? 'SÍ' : 'NO'));
												}
												
												// Insertar en ws_message usando prepared statement (como get_wsqueue.php)
												$insert_auto_query = "INSERT INTO omega_report.ws_message (
													uniqueid, ani, ws_date, fecha, tipo, formato, mensaje, 
													estado_mensaje, direction, id_cola, webhook
												) VALUES (?, ?, NOW(), CURDATE(), 2, 'text', ?, 0, 'outbound', 4, 0)";
												
												$stmt = mysqli_prepare($link, $insert_auto_query);
												if ($stmt) {
													mysqli_stmt_bind_param($stmt, 'sss', $auto_uniqueid, $numero_cliente, $auto_message);
													$result_auto = mysqli_stmt_execute($stmt);
													mysqli_stmt_close($stmt);
												} else {
													$result_auto = false;
													write_log("❌ Error preparando statement: " . mysqli_error($link));
												}
												
												write_log(" MENSAJE AUTOMÁTICO INSERTADO en ws_message: " . ($result_auto ? 'SÍ' : 'NO'));
												write_log(" Prepared Statement usado (como get_wsqueue.php)");
												
												if ($result_auto) {
													$insert_id = mysqli_insert_id($link);
													write_log("✅ Mensaje automático listo para send_ws.php - ID: $insert_id");
													write_log("📱 Destinatario: $numero_cliente");
													write_log("📝 Mensaje: " . substr($auto_message, 0, 100) . "...");
													
													// ===== INSERTAR EN ws_file_rejected_log PARA REGISTRO =====
													$nombre_archivo = basename($validation_result['file_path']);
													$extension_log = $validation_result['file_extension'];
													$tamano_mb_log = $file_size_mb;
													
													// Determinar motivo del rechazo
													$motivo_rechazo = 'otros';
													switch ($validation_result['code']) {
														case 'SIZE_EXCEEDED':
															$motivo_rechazo = 'tamano_excedido';
															break;
														case 'TYPE_NOT_ALLOWED':
														case 'RECEPTION_NOT_ALLOWED':
														case 'TYPE_NOT_CONFIGURED':
														case 'EXTENSION_NOT_CONFIGURED':
															$motivo_rechazo = 'tipo_no_permitido';
															break;
														case 'CORRUPTED':
															$motivo_rechazo = 'archivo_corrupto';
															break;
														default:
															$motivo_rechazo = 'otros';
															break;
													}
													
													$insert_log_query = "INSERT INTO omega.ws_file_rejected_log (
														uniqueid, ani, nombre_archivo, extension, tamano_mb, 
														motivo_rechazo, mensaje_enviado, procesado_por
													) VALUES (?, ?, ?, ?, ?, ?, ?, ?)";
													
													$stmt_log = mysqli_prepare($link, $insert_log_query);
													if ($stmt_log) {
														$procesado_por = 'sistema';
														mysqli_stmt_bind_param($stmt_log, 'ssssdsss', 
															$auto_uniqueid, $numero_cliente, $nombre_archivo, 
															$extension_log, $tamano_mb_log, $motivo_rechazo, 
															$auto_message, $procesado_por
														);
														$result_log = mysqli_stmt_execute($stmt_log);
														mysqli_stmt_close($stmt_log);
														
														if ($result_log) {
															$log_id = mysqli_insert_id($link);
															write_log("📊 REGISTRO CREADO en ws_file_rejected_log - ID: $log_id");
															write_log("📊 Archivo: $nombre_archivo ($extension_log, {$tamano_mb_log}MB)");
															write_log("📊 Motivo: $motivo_rechazo");
														} else {
															write_log("❌ ERROR al insertar en ws_file_rejected_log: " . mysqli_error($link));
														}
													} else {
														write_log("❌ ERROR preparando statement para ws_file_rejected_log: " . mysqli_error($link));
													}
												} else {
													write_log("❌ Error al insertar mensaje automático: " . mysqli_error($link));
												}
											} else {
												write_log(" No se pudo extraer datos del uniqueid para mensaje automático: $uniqueid");
											}
											} // Cerrar el else del check de mensaje automático existente
										}
									}
									
									// NOTA: Sistema de envío directo DESHABILITADO - Usamos solo inserción en ws_message
									// Enviar respuesta automática al cliente
									if (false && $fileConfig->shouldSendAutoResponse() && !empty($numero_cliente)) {
										try {
											write_log(" Enviando respuesta automática a cliente: " . $numero_cliente);
											$response_sent = $fileConfig->sendAutoResponseToClient($uniqueid, $numero_cliente, $validation_result['auto_message']);
											write_log(" Respuesta automática enviada: " . ($response_sent ? 'SÍ' : 'NO'));
											
											if ($response_sent) {
												write_log(" Mensaje automático enviado exitosamente a WhatsApp");
											} else {
												write_log(" Error al enviar mensaje automático a WhatsApp");
											}
										} catch (Exception $ex) {
											write_log(" Error enviando respuesta automática: " . $ex->getMessage());
										}
									} else {
										write_log("📡 Respuesta automática desactivada o cliente sin número");
									}
									
									// ===== ARCHIVO RECHAZADO - SALTAR AL SIGUIENTE MENSAJE =====
									write_log("🚫 ARCHIVO RECHAZADO - Terminando procesamiento y saltando al siguiente mensaje");
									continue 2; // No procesar más este mensaje, ir al siguiente
									
								} else {
									write_log(" ARCHIVO VÁLIDO: " . $extension_for_validation . " ({$file_size_mb}MB)");
									
									// SI EL ARCHIVO ES VÁLIDO Y EXISTE - Procesar normalmente
									if (file_exists($full_file_path)) {
										write_log("✅ ARCHIVO VÁLIDO ENCONTRADO - Procesando normalmente: $full_file_path");
									}
									
									// Procesamiento normal del archivo válido
									write_log("🔄 DEBUG - Iniciando procesamiento de archivo válido...");
									if ($direction === 'outbound') {
										// Archivo enviado por agente - usar getAgentFilePath
										$filepath = getAgentFilePath($url_documento_local, basename($url_documento_local, '.'.$extension_for_validation));
									} else {
										// Archivo recibido de cliente - usar getLocalFilePath
										$filepath = getLocalFilePath($url_documento_local, basename($url_documento_local, '.'.$extension_for_validation));
									}
									write_log("🔄 DEBUG - Función de ruta completada: $filepath");
									$url_descargar = generateSecureMediaUrl($filepath, $uniqueid, 'download');
									write_log(" DEBUG - generateSecureMediaUrl completado: $url_descargar");
									
									$respuesta .= '<div class="chat-bubble-cliente" style="align=left">';
									$respuesta .= '<div style="background: #f9f9f9; padding: 12px; border-radius: 8px; max-width: 300px; margin-bottom:6px; border: 1px solid #e0e0e0;">';
									$respuesta .= '<div style="display: flex; align-items: center; gap: 10px;">';
									$respuesta .= '<div>'.$icono.'</div>';
									$respuesta .= '<div style="flex: 1;">';
									$respuesta .= '<div style="font-weight: bold; color: #333; font-size: 14px;">'.$tipo_archivo.'</div>';
									$respuesta .= '<div style="color: #666; font-size: 12px;">'.strtoupper($extension_for_validation).'</div>';
									$respuesta .= '</div>';
									$respuesta .= '</div>';
									if (!empty($caption)) {
										$respuesta .= '<div style="margin-top: 8px; font-size: 12px; color: #666; font-style: italic; border-top: 1px solid #eee; padding-top: 6px;">'.$caption.'</div>';
									}
									$respuesta .= '<div style="margin-top: 10px; display: flex; gap: 8px;">';
									$respuesta .= '<a href="'.$url_descargar.'" style="flex: 1; background: #fd7e14; color: white; text-decoration: none; padding: 8px 12px; border-radius: 4px; text-align: center; font-size: 12px; font-weight: bold; display: flex; align-items: center; justify-content: center;">💾 Descargar</a>';
									$respuesta .= '</div>';
									$respuesta .= '</div>';
									$respuesta .= '<div style="text-align:left;font-size: 13px;">'.$d.'</div></div>';
									$documento_ya_renderizado = true; // Marcar que ya se renderizó
								}
								
							} catch (Exception $e) {
								write_log(" ERROR CRÍTICO en validación de archivo: " . $e->getMessage());
								write_log(" Stack trace: " . $e->getTraceAsString());
								write_log(" DEBUG - Terminando procesamiento del mensaje ID: " . $fila["id"] . " CON ERROR");
								
								// En caso de error, mostrar como archivo válido (comportamiento seguro)
								if ($direction === 'outbound') {
									// Archivo enviado por agente - usar getAgentFilePath
									$filepath = getAgentFilePath($url_documento_local, basename($url_documento_local, '.'.$extension));
								} else {
									// Archivo recibido de cliente - usar getLocalFilePath
									$filepath = getLocalFilePath($url_documento_local, basename($url_documento_local, '.'.$extension));
								}
								$url_descargar = generateSecureMediaUrl($filepath, $uniqueid, 'download');
								
								$respuesta .= '<div class="chat-bubble-cliente" style="align=left">';
								$respuesta .= '<div style="background: #fff3e0; padding: 12px; border-radius: 8px; max-width: 300px; margin-bottom:6px; border: 1px solid #ffcc80;">';
								$respuesta .= '<div style="display: flex; align-items: center; gap: 10px;">';
								$respuesta .= '<div>'.$icono.'</div>';
								$respuesta .= '<div style="flex: 1;">';
								$respuesta .= '<div style="font-weight: bold; color: #f57c00; font-size: 14px;">'.$tipo_archivo.' ⚠️</div>';
								$respuesta .= '<div style="color: #666; font-size: 12px;">'.strtoupper($extension).' (Error validación)</div>';
								$respuesta .= '</div>';
								$respuesta .= '</div>';
								if (!empty($caption)) {
									$respuesta .= '<div style="margin-top: 8px; font-size: 12px; color: #666; font-style: italic; border-top: 1px solid #eee; padding-top: 6px;">'.$caption.'</div>';
								}
								$respuesta .= '<div style="margin-top: 10px; display: flex; gap: 8px;">';
								$respuesta .= '<a href="'.$url_descargar.'" style="flex: 1; background: #FF9800; color: white; text-decoration: none; padding: 8px 12px; border-radius: 4px; text-align: center; font-size: 12px; font-weight: bold; display: flex; align-items: center; justify-content: center;">💾 Descargar</a>';
								$respuesta .= '</div>';
								$respuesta .= '</div>';
								$respuesta .= '<div style="text-align:left;font-size: 13px;">'.$d.'</div></div>';
								
								write_log(" DEBUG - Respuesta generada para archivo con error, continuando...");
								$documento_ya_renderizado = true; // Marcar que ya se renderizó con error
							}
							// ====== FIN VALIDACIÓN ======
							write_log(" DEBUG - Finalizando validación de archivo, continuando con procesamiento normal");
							
							// ===== RENDERIZAR ARCHIVO VALIDADO COMO DOCUMENTO =====
							// Mostrar siempre como documento independientemente del tipo de archivo - SOLO si no se renderizó antes
							if (!$documento_ya_renderizado) {
								write_log("📄 RENDERIZANDO como documento: $extension - URL: $url_documento_local");
								$url_segura = generateSecureMediaUrl($full_file_path, $uniqueid);
								write_log("🔗 URL SEGURA GENERADA: $url_segura");
								
								$respuesta .= '<div class="chat-bubble-cliente" style="align=left">';
							$respuesta .= '<div style="background: #f9f9f9; padding: 12px; border-radius: 8px; max-width: 300px; margin-bottom:6px; border: 1px solid #e0e0e0;">';
							$respuesta .= '<div style="display: flex; align-items: center; gap: 10px;">';
							$respuesta .= '<div>'.$icono.'</div>';
							$respuesta .= '<div style="flex: 1;">';
							$respuesta .= '<div style="font-weight: bold; color: #333; font-size: 14px;">'.$tipo_archivo.'</div>';
							$respuesta .= '<div style="color: #666; font-size: 12px;">'.strtoupper($extension).'</div>';
							$respuesta .= '</div>';
							$respuesta .= '</div>';
							$respuesta .= '<div style="margin-top: 10px; display: flex; gap: 8px;">';
							$respuesta .= '<a href="'.$url_segura.'&action=download" style="flex: 1; background: #fd7e14; color: white; text-decoration: none; padding: 8px 12px; border-radius: 4px; text-align: center; font-size: 12px; font-weight: bold; display: flex; align-items: center; justify-content: center;">💾 Descargar</a>';
							$respuesta .= '</div>';
							if (!empty($caption)) {
								$respuesta .= '<div style="margin-top: 8px; font-size: 12px; color: #666; font-style: italic;">'.$caption.'</div>';
							}
							$respuesta .= '</div>';
							$respuesta .= '<div style="text-align:left;font-size: 13px;">'.$d.'</div></div>';
							
							write_log("✅ RENDERIZADO COMPLETO - Archivo mostrado como documento con botón de descarga");
							} // Fin del if (!$documento_ya_renderizado)
						}
						// Para casos con URLs remotas (formato anterior) - SOLO si no es archivo local
						else if (strpos($mensaje, 'http') !== false && strpos($mensaje, '/files/ws/') === false) {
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
							write_log("❌ DOCUMENTO NO PROCESADO - formato: '$formato', contiene /files/ws/: " . (strpos($mensaje, '/files/ws/') !== false ? 'SÍ' : 'NO'));
							write_log("❌ MOTIVO: El archivo no cumple condición interna, mostrando solo URL");
							$respuesta .= '<div class="chat-bubble-cliente" style="align=left">'.$mensaje.'<br><div style="text-align:left;font-size: 13px;">'.$d.'</div></div>';
						}
					}
					// ===== VALIDACIÓN UNIVERSAL DE ARCHIVOS =====
					// Capturar cualquier archivo descargado que no haya sido procesado antes
					// Independientemente del formato reportado por WhatsApp
					else if (strpos($mensaje, '/files/ws/') !== false) {
						write_log("🔍 VALIDACIÓN UNIVERSAL - Detectado archivo: $mensaje");
						
						// Separar URL de caption si existe
						$partes = explode('|', $mensaje);
						$url_archivo = $partes[0];
						$caption = isset($partes[1]) ? $partes[1] : '';
						
						// Obtener extensión real del archivo
						$extension = strtolower(pathinfo($url_archivo, PATHINFO_EXTENSION));
						write_log("🔍 EXTENSIÓN DETECTADA: $extension");
						
						// Determinar ruta del archivo según dirección
						if ($direction === 'outbound') {
							$filepath = getAgentFilePath($url_archivo, basename($url_archivo, '.' . $extension));
						} else {
							$filepath = getLocalFilePath($url_archivo, basename($url_archivo, '.' . $extension));
						}
						
						// Verificar si el archivo existe antes de validar
						if (file_exists($filepath)) {
							$file_size_bytes = filesize($filepath);
							$file_size_mb = $file_size_bytes / (1024 * 1024);
							
							write_log("🔍 ARCHIVO ENCONTRADO - Tamaño: {$file_size_mb}MB - Extensión: $extension");
							
							// Obtener configuración de archivos y validar
							$fileConfig = new WhatsAppFileConfig($link);
							$filename_to_validate = basename($url_archivo);
							
							$validation_result = $fileConfig->validateClientFile($filename_to_validate, $file_size_mb, $uniqueid, $client_number);
							
							write_log("🔍 VALIDACIÓN UNIVERSAL - Archivo: $url_archivo ($extension, {$file_size_mb}MB)");
							write_log("🔍 VALIDACIÓN UNIVERSAL - Resultado: " . json_encode($validation_result));
							
							if (!$validation_result['valid']) {
								// Generar ID único para la notificación
								$notification_id = 'notification_universal_' . $fila["id"] . '_' . time();
								
								// Mostrar mensaje de archivo rechazado
								$respuesta .= '<div id="'.$notification_id.'" class="chat-bubble-cliente notification-error" style="align=left; background: #ffebee; border-left: 4px solid #f44336; position: relative;">';
								$respuesta .= '<div style="position: absolute; top: 5px; right: 8px; cursor: pointer; font-size: 16px; color: #999; font-weight: bold;" onclick="closeNotification(\''.$notification_id.'\')">×</div>';
								$respuesta .= '<div style="color: #d32f2f; font-weight: bold; padding-right: 20px;">❌ Archivo Rechazado</div>';
								$respuesta .= '<div style="color: #666; font-size: 12px; margin-top: 4px;">';
								$respuesta .= 'Tipo: ' . strtoupper($extension) . ' • Tamaño: ' . number_format($file_size_mb, 2) . 'MB<br>';
								$respuesta .= 'Motivo: ' . $validation_result['auto_message'];
								$respuesta .= '</div>';
								$respuesta .= '<div style="text-align:left;font-size: 13px; margin-top: 8px;">'.$d.'</div></div>';
								
								// Verificar si se debe enviar mensaje automático
								$mensaje_escapado = mysqli_real_escape_string($link, $validation_result['auto_message']);
								$check_auto_query = "SELECT id FROM omega_report.ws_message 
													  WHERE uniqueid = '$uniqueid' 
													  AND tipo = 2 
													  AND direction = 'outbound' 
													  AND mensaje = '$mensaje_escapado'
													  AND ws_date >= DATE_SUB(NOW(), INTERVAL 2 MINUTE)
													  LIMIT 1";
								$check_auto_result = mysqli_query($link, $check_auto_query);
								
								if (mysqli_num_rows($check_auto_result) > 0) {
									write_log("! MENSAJE AUTOMÁTICO UNIVERSAL RECIENTE YA EXISTE (últimos 2 min) - Saltando inserción");
								} else {
									write_log("✅ ENVIANDO MENSAJE AUTOMÁTICO UNIVERSAL: " . $validation_result['auto_message']);
									
									// Extraer datos del uniqueid para crear mensaje automático
									$uniqueid_parts = explode('_', $uniqueid);
									if (count($uniqueid_parts) >= 3) {
										$from_number = $uniqueid_parts[0];
										$timestamp = $uniqueid_parts[2];
										$new_auto_uniqueid = $from_number . '_' . $numero_cliente . '_' . date('dmYHis');
										
										$insert_auto_query = "INSERT INTO omega_report.ws_message 
															  (uniqueid, ani, numero, tipo, direction, mensaje, formato, hook_status, ws_date) 
															  VALUES ('$new_auto_uniqueid', '$numero_cliente', '$from_number', 2, 'outbound', 
															          '$mensaje_escapado', 'text', 1, NOW())";
										
										if (mysqli_query($link, $insert_auto_query)) {
											write_log("✅ MENSAJE AUTOMÁTICO UNIVERSAL INSERTADO CORRECTAMENTE");
										} else {
											write_log("❌ ERROR AL INSERTAR MENSAJE AUTOMÁTICO UNIVERSAL: " . mysqli_error($link));
										}
									}
								}
								
								// Eliminar archivo rechazado
								if (unlink($filepath)) {
									write_log("🗑️ ARCHIVO UNIVERSAL RECHAZADO ELIMINADO: $filepath");
								} else {
									write_log("❌ ERROR AL ELIMINAR ARCHIVO UNIVERSAL RECHAZADO: $filepath");
								}
							} else {
								// Archivo válido - mostrar normalmente según su tipo
								$tipo_archivo = 'Archivo';
								$icono = '📄';
								
								// Determinar ícono según extensión
								if (in_array($extension, ['jpg', 'jpeg', 'png', 'gif', 'webp'])) {
									$icono = '🖼️';
									$tipo_archivo = 'Imagen';
								} elseif (in_array($extension, ['mp3', 'wav', 'ogg', 'm4a', 'aac'])) {
									$icono = '🎵';
									$tipo_archivo = 'Audio';
								} elseif (in_array($extension, ['mp4', 'avi', 'mov', 'wmv'])) {
									$icono = '🎬';
									$tipo_archivo = 'Video';
								} elseif (in_array($extension, ['pdf', 'doc', 'docx', 'xls', 'xlsx', 'txt'])) {
									$icono = '📄';
									$tipo_archivo = 'Documento';
								}
								
								// Mostrar archivo válido
								$respuesta .= '<div class="chat-bubble-cliente" style="align=left">';
								$respuesta .= '<div style="background: #e8f5e8; padding: 12px; border-radius: 8px; max-width: 300px; border: 1px solid #c8e6c9;">';
								$respuesta .= '<div style="display: flex; align-items: center; gap: 10px;">';
								$respuesta .= '<div style="font-size: 24px;">'.$icono.'</div>';
								$respuesta .= '<div style="flex: 1;">';
								$respuesta .= '<div style="font-weight: bold; color: #333; font-size: 14px;">'.$tipo_archivo.'</div>';
								$respuesta .= '<div style="color: #666; font-size: 12px;">'.strtoupper($extension).' • '.number_format($file_size_mb, 2).'MB</div>';
								$respuesta .= '</div></div>';
								if (!empty($caption)) {
									$respuesta .= '<div style="margin-top: 8px; font-size: 12px; color: #666; font-style: italic;">'.$caption.'</div>';
								}
								$respuesta .= '</div>';
								$respuesta .= '<div style="text-align:left;font-size: 13px; margin-top: 5px;">'.$d.'</div></div>';
								
								write_log("✅ ARCHIVO UNIVERSAL VÁLIDO MOSTRADO: $url_archivo");
							}
						} else {
							write_log("❌ ARCHIVO UNIVERSAL NO ENCONTRADO: $filepath");
							$respuesta .= '<div class="chat-bubble-cliente" style="align=left">'.$mensaje.'<br><div style="text-align:left;font-size: 13px;">'.$d.'</div></div>';
						}
					}
					// Verificar tipos de mensaje no soportados (antes del else final)
					else if (!empty($formato) && !in_array($formato, ['text', 'emoji'])) {
						// Lista de formatos no soportados conocidos
						$formatos_no_soportados = [
							'contacts' => 'Contacto',
							'location' => 'Ubicación',
							'live_location' => 'Ubicación en vivo',
							'poll' => 'Encuesta',
							'interactive' => 'Mensaje interactivo',
							'button' => 'Botones',
							'list' => 'Lista',
							'template' => 'Plantilla',
							'reaction' => 'Reacción',
							'quote' => 'Mensaje citado',
							'ephemeral' => 'Mensaje temporal'
						];
						
						$tipo_mensaje = isset($formatos_no_soportados[$formato]) ? $formatos_no_soportados[$formato] : ucfirst($formato);
						
						write_log("⚠️ TIPO DE MENSAJE NO SOPORTADO - formato: '$formato', tipo: '$tipo_mensaje'");
						
						$respuesta .= '<div class="chat-bubble-cliente" style="align=left; background: #fff3cd; border-left: 4px solid #ffc107; padding: 10px;">';
						$respuesta .= '<div style="display: flex; align-items: center; gap: 8px; margin-bottom: 5px;">';
						$respuesta .= '<span style="font-size: 20px;">⚠️</span>';
						$respuesta .= '<span style="font-weight: bold; color: #856404;">Tipo de mensaje no soportado</span>';
						$respuesta .= '</div>';
						$respuesta .= '<div style="color: #856404; font-size: 13px; margin-bottom: 5px;">';
						$respuesta .= 'El cliente envió un mensaje de tipo: <strong>' . htmlspecialchars($tipo_mensaje) . '</strong>';
						$respuesta .= '</div>';
						$respuesta .= '<div style="color: #6c757d; font-size: 11px; font-style: italic;">';
						$respuesta .= '</div>';
						$respuesta .= '<div style="text-align:left;font-size: 13px; margin-top: 8px; color: #6c757d;">'.$d.'</div>';
						$respuesta .= '</div>';
					}
					// Si no es multimedia, mostrar texto normal
					else {
						write_log(" DEBUG - Mensaje de texto normal: " . $mensaje);
						$respuesta .= '<div class="chat-bubble-cliente" style="align=left">'.$mensaje.'<br><div style="text-align:left;font-size: 13px;">'.$d.'</div></div>';
					}
					
					write_log(" DEBUG - Terminando procesamiento del mensaje ID: " . $fila["id"]);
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
						write_log("🟠 SECCIÓN 2 - DOCUMENTO SALIENTE - ID: {$fila['id']}, formato: $formato, mensaje: $mensaje");
						// Documento subido por el agente - puede ser ruta local o URL completa
						$caption = isset($fila["mensaje2"]) && trim($fila["mensaje2"]) ? trim($fila["mensaje2"]) : ''; // Caption puede estar en mensaje2
						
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
						$caption = isset($fila["mensaje2"]) && trim($fila["mensaje2"]) ? trim($fila["mensaje2"]) : ''; // Caption puede estar en mensaje2
						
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
		
		write_log(" DEBUG - Antes de actualizar estado_mensaje para ID: " . $fila["id"] . ", tipo_cola: " . $tipo_cola);
		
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
		write_log(" DEBUG - Query de actualización: " . $update);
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