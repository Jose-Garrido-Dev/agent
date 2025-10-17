<?php
// Función para generar URLs seguras de multimedia
function generateSecureMediaUrl($filepath, $uniqueid, $action = 'inline') {
    $secret = 'omega_media_secret_2025'; // Debe coincidir con media_proxy.php
    $timestamp = time();
    $data = $filepath . '|' . $uniqueid . '|' . $timestamp;
    $token = base64_encode($data . '|' . hash('sha256', $data . $secret));
    
    // Generar URL ofuscada con ruta completa al proxy
    $url = './media_proxy.php?t=' . urlencode($token) . '&u=' . urlencode($uniqueid);
    
    if ($action === 'download') {
        $url .= '&action=download';
    }
    
    return $url;
}

// Función para convertir ruta local a ruta de archivo real (archivos recibidos)
function getLocalFilePath($webPath, $fileId) {
    // Convertir /files/ws/inb/20250722/123.wav a /var/omega/files/ws/inb/20250722/123.wav
    $relativePath = str_replace('/files/ws/', '', $webPath);
    return '/var/omega/files/ws/' . $relativePath;
}

// Función para convertir URL del agente a ruta local para el proxy
function getAgentFilePath($message_url, $fileId) {
    // Si es URL completa con estructura nueva (con subdirectorio de fecha)
    if (strpos($message_url, 'omegalink.omegaccs.com/wswh/files/out/') !== false) {
        $path_parts = parse_url($message_url, PHP_URL_PATH);
        // Extraer la parte después de /wswh/files/out/
        if (preg_match('#/wswh/files/out/(.+)$#', $path_parts, $matches)) {
            return '/var/www/link/wswh/files/out/' . $matches[1]; // Incluye subdirectorio de fecha si existe
        }
        $filename = basename($path_parts);
        return '/var/www/link/wswh/files/out/' . $filename;
    }
    
    // Si es ruta relativa como /link/wswh/files/out/20241008/archivo.jpg
    if (strpos($message_url, '/link/wswh/files/out/') !== false) {
        return '/var/www' . $message_url;
    }
    
    // Si es solo /files/ws/out/ con posible subdirectorio de fecha, convertir a ruta completa
    if (strpos($message_url, '/files/ws/out/') !== false) {
        // Extraer la parte después de /files/ws/out/
        $relative_part = substr($message_url, strpos($message_url, '/files/ws/out/') + strlen('/files/ws/out/'));
        return '/var/www/link/wswh/files/out/' . $relative_part;
    }
    
    // Fallback: asumir que es un nombre de archivo en el directorio de salida
    // Intentar buscar en directorios de fechas recientes si no se encuentra en la raíz
    $filename = basename($message_url);
    
    // Primero intentar en la raíz (archivos antiguos)
    $root_path = '/var/www/link/wswh/files/out/' . $filename;
    if (file_exists($root_path)) {
        return $root_path;
    }
    
    // Si no existe en la raíz, buscar en los últimos 7 días de subdirectorios
    for ($i = 0; $i < 7; $i++) {
        $date_dir = date('Ymd', strtotime("-$i days"));
        $dated_path = '/var/www/link/wswh/files/out/' . $date_dir . '/' . $filename;
        if (file_exists($dated_path)) {
            return $dated_path;
        }
    }
    
    // Fallback final: devolver la ruta con fecha actual
    $today_dir = date('Ymd');
    return '/var/www/link/wswh/files/out/' . $today_dir . '/' . $filename;
}
?>
