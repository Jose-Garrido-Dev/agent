<?php
// Test directo de validación de archivos WhatsApp

// Función de log simplificada
function write_log($texto) {
    echo date('H:i:s') . " " . $texto . "\n";
}

include('../config_omega.php');
include('../apps/config_whatsapp_files.php');

write_log('========== TEST VALIDACIÓN ARCHIVOS ==========');

// Configurar datos de prueba
$uniqueid = '56932028262_56936905206_03102025123153';
$numero_cliente = '56936905206';
$url_documento_local = '/files/ws/inb/20251003/121.pdf';
$full_file_path = '/var/omega/files/ws/inb/20251003/121.pdf';

write_log("📊 DEBUG - Archivo de prueba: $full_file_path");
write_log("📊 DEBUG - Archivo existe: " . (file_exists($full_file_path) ? 'SÍ' : 'NO'));

if (file_exists($full_file_path)) {
    $file_size_bytes = filesize($full_file_path);
    $file_size_mb = $file_size_bytes / (1024 * 1024);
    write_log("📊 DEBUG - Tamaño: {$file_size_mb}MB ({$file_size_bytes} bytes)");
    
    // Probar clase de configuración
    try {
        write_log("🔄 DEBUG - Creando instancia WhatsAppFileConfig...");
        $fileConfig = new WhatsAppFileConfig($link);
        write_log("✅ DEBUG - WhatsAppFileConfig creado correctamente");
        
        write_log("🔄 DEBUG - Llamando a validateClientFile...");
        $validation_result = $fileConfig->validateClientFile(
            $url_documento_local, 
            $file_size_mb, 
            $uniqueid, 
            $numero_cliente
        );
        
        write_log("✅ DEBUG - validateClientFile completado");
        write_log("📊 DEBUG - Resultado: " . json_encode($validation_result));
        
        if (!$validation_result['valid']) {
            write_log("❌ ARCHIVO RECHAZADO: " . $validation_result['auto_message']);
        } else {
            write_log("✅ ARCHIVO VÁLIDO");
        }
        
    } catch (Exception $e) {
        write_log("❌ ERROR en validación: " . $e->getMessage());
        write_log("🔍 Stack trace: " . $e->getTraceAsString());
    }
} else {
    write_log("❌ ERROR: Archivo no existe");
}

write_log('========== FIN TEST ==========');
echo "Test completado. Ver logs para resultados.\n";
?>