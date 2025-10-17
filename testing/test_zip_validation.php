<?php
/**
 * Test script para validación de archivos ZIP - Versión simplificada
 */

// Simular datos del archivo ZIP que se reportó en los logs
$url_documento_local = "/files/ws/inb/20251003/131.zip";
$full_file_path = "/var/omega/files/ws/inb/20251003/131.zip";
$uniqueid = "56932028262_56936905206_03102025141811";

echo "🧪 =====TEST DE VALIDACIÓN ZIP=====\n";
echo "📁 Archivo: $url_documento_local\n";
echo "🗂️ Ruta completa: $full_file_path\n";
echo "🆔 UniqueID: $uniqueid\n\n";

// Verificar si el archivo existe
if (file_exists($full_file_path)) {
    $file_size_bytes = filesize($full_file_path);
    $file_size_mb = $file_size_bytes / (1024 * 1024);
    $extension_for_validation = 'zip';
    
    echo "✅ Archivo encontrado\n";
    echo "📏 Tamaño: " . number_format($file_size_mb, 2) . "MB ($file_size_bytes bytes)\n";
    echo "📄 Extensión: $extension_for_validation\n\n";
    
    // Aplicar la misma lógica de validación del script principal
    echo "🔄 INICIANDO VALIDACIÓN SIMPLIFICADA...\n";
    
    // Establecer timeout
    set_time_limit(10);
    $validation_start_time = time();
    
    try {
        // Validación para ZIP (límite 10MB según el código)
        if ($extension_for_validation === 'zip' && $file_size_mb > 10.0) {
            echo "❌ ZIP RECHAZADO - Tamaño: {$file_size_mb}MB > 10MB límite\n";
            $validation_result = [
                'valid' => false,
                'auto_message' => "El archivo comprimido que intenta enviar supera el tamaño máximo permitido de 10MB (archivo: " . number_format($file_size_mb, 2) . "MB). Por favor reduzca el tamaño del archivo e intente nuevamente.",
                'code' => 'SIZE_EXCEEDED',
                'file_path' => $url_documento_local,
                'file_extension' => $extension_for_validation
            ];
        } else {
            echo "✅ ZIP VÁLIDO - Tamaño: {$file_size_mb}MB <= 10MB límite\n";
            $validation_result = [
                'valid' => true,
                'auto_message' => '',
                'code' => 'VALID',
                'file_path' => $url_documento_local,
                'file_extension' => $extension_for_validation
            ];
        }
        
        $validation_time = time() - $validation_start_time;
        echo "⏱️ VALIDACIÓN COMPLETADA en {$validation_time} segundos\n\n";
        
    } catch (Exception $e) {
        echo "💥 ERROR EN VALIDACIÓN: " . $e->getMessage() . "\n";
        $validation_result = [
            'valid' => false,
            'auto_message' => "Error interno al procesar el archivo. Por favor intente nuevamente.",
            'code' => 'ERROR',
            'file_path' => $url_documento_local,
            'file_extension' => $extension_for_validation
        ];
    }
    
    // Mostrar resultado
    echo "📊 RESULTADO DE VALIDACIÓN:\n";
    echo json_encode($validation_result, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) . "\n\n";
    
    // Simular procesamiento del resultado
    if (!$validation_result['valid']) {
        echo "🚫 PROCESANDO ARCHIVO RECHAZADO:\n";
        echo "📝 Mensaje automático: " . $validation_result['auto_message'] . "\n\n";
        
        // Simular inserción en ws_message
        $uniqueid_parts = explode('_', $uniqueid);
        if (count($uniqueid_parts) >= 3) {
            $from_number = $uniqueid_parts[0]; // 56932028262
            $to_number = $uniqueid_parts[1];   // 56936905206
            $timestamp = $uniqueid_parts[2];   // 03102025141811
            
            $auto_uniqueid = $from_number . '_' . $to_number . '_' . date('dmYHis');
            echo "🆔 UniqueID automático: $auto_uniqueid\n";
            echo "📞 Desde: $from_number → Hacia: $to_number\n";
            echo "📞 Cliente: $to_number\n\n";
            
            $auto_message = "❌ *Archivo Rechazado*\n\n";
            $auto_message .= "📁 Tipo: " . strtoupper($extension_for_validation) . "\n";
            $auto_message .= "📏 Tamaño: " . number_format($file_size_mb, 2) . "MB\n\n";
            $auto_message .= "🚫 *Motivo:* " . $validation_result['auto_message'] . "\n\n";
            $auto_message .= "💡 *Solución:* Reduzca el tamaño del archivo y envíelo nuevamente.";
            
            echo "📤 MENSAJE AUTOMÁTICO PREPARADO:\n";
            echo "---\n$auto_message\n---\n\n";
            
            // Simular el SQL que se ejecutaría
            $insert_query = "INSERT INTO omega_report.ws_message (
                uniqueid, ws_date, tipo, formato, mensaje, 
                numero_cliente, estado_mensaje, fecha_insert, 
                tipo_mensaje, sentido
            ) VALUES (
                '$auto_uniqueid',
                NOW(),
                1,
                'text',
                '" . addslashes($auto_message) . "',
                '$to_number',
                0,
                NOW(),
                'auto_rejection',
                'outbound'
            )";
            
            echo "📝 SQL QUERY PREPARADO:\n";
            echo "$insert_query\n\n";
            
            echo "✅ VALIDACIÓN DE ZIP COMPLETADA EXITOSAMENTE\n";
            echo "📤 Mensaje listo para send_ws.php\n";
        }
    } else {
        echo "✅ ARCHIVO VÁLIDO - No se requiere acción adicional\n";
    }
    
} else {
    echo "❌ Archivo no encontrado: $full_file_path\n";
    echo "💡 Verificar que get_wsqueue.php haya descargado el archivo correctamente\n";
    
    // Verificar si existe en otras ubicaciones
    $alt_paths = [
        "/var/www/link/wswh/files/in/131.zip",
        "/var/omega/files/ws/rejected/20251003/131.zip"
    ];
    
    echo "\n🔍 Buscando en ubicaciones alternativas:\n";
    foreach ($alt_paths as $alt_path) {
        if (file_exists($alt_path)) {
            echo "✅ Encontrado en: $alt_path\n";
            $alt_size = filesize($alt_path);
            $alt_size_mb = $alt_size / (1024 * 1024);
            echo "📏 Tamaño: " . number_format($alt_size_mb, 2) . "MB\n";
        } else {
            echo "❌ No encontrado en: $alt_path\n";
        }
    }
}

echo "\n🏁 TEST FINALIZADO\n";
?>