<?php
session_start();
include("/var/www/html/config_omega.php");
include './functions/testing.php';
include("/var/www/html/apps/config_whatsapp_files.php");

date_default_timezone_set("America/Santiago");

// Función para respuesta JSON
function sendJsonResponse($success, $message, $data = []) {
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode([
        'success' => $success,
        'message' => $message,
        'data' => $data
    ], JSON_UNESCAPED_UNICODE);
    exit;
}

// Crear conexión PDO
try {
    $pdo = new PDO("mysql:host={$server};dbname=omega_report;charset=utf8mb4", $db_user, $db_pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch(PDOException $e) {
    write_log("Error de conexión PDO: " . $e->getMessage());
    sendJsonResponse(false, "Error de conexión a la base de datos");
}

if(isset($_FILES['documento']['name'])) {
    try {
        // Debug de $_FILES
        write_log("=== DEBUG FILES ===");
        write_log("_FILES: " . print_r($_FILES, true));
        write_log("_POST: " . print_r($_POST, true));
        write_log("_SESSION: " . print_r($_SESSION, true));
        
        // Datos del archivo
        $uniqueid = $_POST['uniqueid'];
        $mensaje = $_POST['mensaje'] ?? '';
        $tipo_cola = $_POST['tipo_cola'] ?? '4'; // WhatsApp por defecto
        
        // Información del agente
        $nombre_agente = $_SESSION['nombre'] ?? 'Sistema';
        $idagente = $_SESSION['idagente'] ?? 0;
        
        // Debug específico del archivo
        write_log("=== DEBUG ARCHIVO ===");
        write_log("Archivo tmp_name: " . $_FILES['documento']['tmp_name']);
        write_log("Archivo existe: " . (file_exists($_FILES['documento']['tmp_name']) ? 'SÍ' : 'NO'));
        write_log("Archivo size: " . $_FILES['documento']['size']);
        write_log("Error code: " . $_FILES['documento']['error']);
        
        // Fechas
        $ws_date = date("Y-m-d H:i:s");
        $fecha = date("Y-m-d");
        
        // Información del archivo
        $archivo = $_FILES['documento'];
        $nombre_archivo = $archivo['name'];
        $tamano_bytes = $archivo['size'];
        $tamano_mb = round($tamano_bytes / 1024 / 1024, 2);
        
        // Validar que el archivo se subió correctamente
        if ($tamano_bytes == 0) {
            throw new Exception("El archivo está vacío o no se subió correctamente. Tamaño: 0 bytes");
        }
        
        if ($archivo['error'] !== UPLOAD_ERR_OK) {
            $upload_errors = [
                UPLOAD_ERR_INI_SIZE => 'El archivo excede el tamaño máximo permitido por PHP',
                UPLOAD_ERR_FORM_SIZE => 'El archivo excede el tamaño máximo del formulario',
                UPLOAD_ERR_PARTIAL => 'El archivo se subió parcialmente',
                UPLOAD_ERR_NO_FILE => 'No se subió ningún archivo',
                UPLOAD_ERR_NO_TMP_DIR => 'Falta el directorio temporal',
                UPLOAD_ERR_CANT_WRITE => 'No se puede escribir en el disco',
                UPLOAD_ERR_EXTENSION => 'Una extensión de PHP detuvo la subida'
            ];
            $error_msg = $upload_errors[$archivo['error']] ?? 'Error desconocido en la subida';
            throw new Exception("Error de subida PHP: " . $error_msg);
        }
        
        write_log("=== VALIDACIÓN ARCHIVO AGENTE ===");
        write_log("Archivo: $nombre_archivo");
        write_log("Tamaño: $tamano_mb MB");
        write_log("Agente: $nombre_agente ($idagente)");
        write_log("UniqueID: $uniqueid");
        
        // VALIDAR ARCHIVO CON NUEVA CONFIGURACIÓN
        $fileConfig = getWhatsAppFileConfig($link);
        
        if ($fileConfig->isValidationActive()) {
            $validation = $fileConfig->validateAgentFile($nombre_archivo, $tamano_mb);
            
            write_log("Resultado validación: " . json_encode($validation));
            
            if (!$validation['valid']) {
                write_log("ARCHIVO RECHAZADO: " . $validation['code'] . " - " . $validation['message']);
                sendJsonResponse(false, $validation['message']);
            }
            
            write_log("Archivo ACEPTADO - procesando subida");
        } else {
            write_log("Validación desactivada - usando validación legacy");
            
            // VALIDACIÓN LEGACY (solo si la nueva está desactivada)
            // Validar tamaño (máximo 20MB para documentos)
            if($tamano_mb > 20) {
                throw new Exception("Archivo muy grande. Máximo 20MB permitido.");
            }
            
            // Validar tipo de archivo
            $extensiones_permitidas = ['pdf', 'doc', 'docx', 'xls', 'xlsx', 'ppt', 'pptx', 'txt', 'zip', 'rar'];
            $extension = strtolower(pathinfo($nombre_archivo, PATHINFO_EXTENSION));
            
            if(!in_array($extension, $extensiones_permitidas)) {
                throw new Exception("Tipo de archivo no permitido. Solo: " . implode(', ', $extensiones_permitidas));
            }
            
            // Validaciones específicas para tipos MIME problemáticos
            $archivo_tipo = $_FILES['documento']['type'];
            $tipos_mime_validos = [
                'application/pdf',
                'application/msword',
                'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
                'application/vnd.ms-excel',
                'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
                'application/vnd.ms-powerpoint',
                'application/vnd.openxmlformats-officedocument.presentationml.presentation',
                'text/plain',
                'application/zip',
                'application/x-rar-compressed',
                'application/octet-stream' // Para algunos archivos Excel
            ];
            
            // Para archivos Excel, ser más permisivo con MIME types
            if(in_array($extension, ['xls', 'xlsx']) && !in_array($archivo_tipo, $tipos_mime_validos)) {
                write_log("Archivo Excel con MIME type no estándar: {$archivo_tipo}. Permitiendo...");
            } else if(!in_array($archivo_tipo, $tipos_mime_validos) && !in_array($extension, ['xls', 'xlsx'])) {
                write_log("MIME type rechazado: {$archivo_tipo} para extensión: {$extension}");
                throw new Exception("Tipo MIME no válido: {$archivo_tipo}");
            }
        }
        
        // Obtener información del archivo después de la validación
        $archivo_nombre = basename($_FILES['documento']['name']);
        $archivo_tmp = $_FILES['documento']['tmp_name'];
        $archivo_size = $_FILES['documento']['size'];
        
        // Crear directorio de destino
        $fecha_dir = date('Ymd');
        $dir_destino = '/var/www/link/wswh/files/out/' . $fecha_dir . '/';
        
		if (!is_dir($dir_destino)) {
					// Crear directorio con permisos correctos
					if (mkdir($dir_destino, 0775, true)) {
						// Cambiar propietario a www-data inmediatamente después de crear
						chown($dir_destino, 'www-data');
						chgrp($dir_destino, 'www-data');
						write_log(" DIRECTORIO CREADO - $dir_destino con permisos correctos (www-data:www-data)");
					} else {
						write_log(" ERROR - No se pudo crear directorio: $dir_destino");
					}
		}

        // Generar nombre único para el archivo
        $timestamp = time();
        $archivo_final = $timestamp . '_' . $archivo_nombre;
        $ruta_completa = $dir_destino . $archivo_final;
        $url_completa = "https://omegalink.omegaccs.com/wswh/files/out/{$fecha_dir}/{$archivo_final}";
        
        // Mover archivo
        write_log("=== DEBUG MOVE FILE ===");
        write_log("Archivo temporal: " . $archivo_tmp);
        write_log("Destino: " . $ruta_completa);
        write_log("Directorio existe: " . (file_exists($dir_destino) ? 'SÍ' : 'NO'));
        write_log("Directorio escribible: " . (is_writable($dir_destino) ? 'SÍ' : 'NO'));
        write_log("Archivo temporal existe: " . (file_exists($archivo_tmp) ? 'SÍ' : 'NO'));
        write_log("is_uploaded_file: " . (is_uploaded_file($archivo_tmp) ? 'SÍ' : 'NO'));
        
        if(!move_uploaded_file($archivo_tmp, $ruta_completa)) {
            $error_info = error_get_last();
            write_log("Error move_uploaded_file: " . print_r($error_info, true));
            throw new Exception("Error al subir el archivo al servidor: " . ($error_info['message'] ?? 'Desconocido'));
        }
        
        write_log("Documento subido: {$ruta_completa}");
        write_log("URL accesible: {$url_completa}");
        
        // Insertar en ws_message
        $insert_sql = "INSERT INTO omega_report.ws_message (uniqueid, ani, ws_date, fecha, tipo, formato, mensaje, mensaje2, direction, id_cola, id_inbound) VALUES (?, ?, ?, ?, '2', 'file', ?, ?, 'outbound', (SELECT id_cola FROM omega_report.interacciones_activas WHERE uniqueid = ? LIMIT 1), (SELECT id_gestion FROM omega_report.interacciones_activas WHERE uniqueid = ? LIMIT 1))";
        
        $stmt = $pdo->prepare($insert_sql);
        $params = [
            $uniqueid,
            $idagente, // ani del agente
            $ws_date,
            $fecha,
            $url_completa, // mensaje con URL completa accesible públicamente
            $mensaje, // mensaje2 de texto/caption
            $uniqueid,
            $uniqueid
        ];
        
        $stmt->execute($params);
        $mensaje_id = $pdo->lastInsertId();
        
        write_log("Mensaje documento insertado ID: {$mensaje_id} - URL: {$url_completa}");
        
        // Insertar en ws_ivr_send para envío a WhatsApp
        $send_sql = "INSERT INTO omega_report.ws_ivr_send (to_number, from_number, id_msje, texto, tipo, id_tabla, url_imagen, webhook, uniqueid, fecha) VALUES (?, ?, ?, ?, 'document', ?, ?, '', ?, ?)";
        
        // Obtener número de destino desde interacciones activas
        $dest_sql = "SELECT origen FROM omega_report.interacciones_activas WHERE uniqueid = ? LIMIT 1";
        $stmt_dest = $pdo->prepare($dest_sql);
        $stmt_dest->execute([$uniqueid]);
        $dest_result = $stmt_dest->fetch();
        
        if($dest_result) {
            $to_number = $dest_result['origen'];
            
            // Obtener configuración de WhatsApp
            $config_sql = "SELECT number FROM omega.ws_config WHERE id_cola = (SELECT id_cola FROM omega_report.interacciones_activas WHERE uniqueid = ? LIMIT 1) LIMIT 1";
            $stmt_config = $pdo->prepare($config_sql);
            $stmt_config->execute([$uniqueid]);
            $config_result = $stmt_config->fetch();
            
            $from_number = $config_result ? $config_result['number'] : '56932028262';
            
            $stmt_send = $pdo->prepare($send_sql);
            $send_params = [
                $to_number,
                $from_number,
                $mensaje_id,
                $mensaje, // caption si existe
                $mensaje_id,
                $url_completa, // URL completa del documento
                $uniqueid,
                $ws_date
            ];
            
            $stmt_send->execute($send_params);
            write_log("Documento programado para envío a WhatsApp: {$to_number}");
        }
        
        sendJsonResponse(true, "Documento subido y enviado correctamente", [
            'filename' => $nombre_archivo,
            'size_mb' => $tamano_mb,
            'url' => $url_completa
        ]);
        
    } catch (Exception $e) {
        write_log("Error en ws_subir_documentos.php: " . $e->getMessage());
        sendJsonResponse(false, $e->getMessage());
    }
} else {
    sendJsonResponse(false, "No se recibió ningún archivo");
}
?>
