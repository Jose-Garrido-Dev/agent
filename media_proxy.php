<?php
session_start();
include($_SERVER['DOCUMENT_ROOT']."/config_omega.php");

// Función para generar token seguro
function generateSecureToken($filepath, $uniqueid) {
    $secret = 'omega_media_secret_2025'; // Cambiar por una clave más segura
    $timestamp = time();
    $data = $filepath . '|' . $uniqueid . '|' . $timestamp;
    return base64_encode($data . '|' . hash('sha256', $data . $secret));
}

// Función para validar token
function validateToken($token, $maxAge = 3600) { // Token válido por 1 hora
    $secret = 'omega_media_secret_2025';
    
    try {
        $decoded = base64_decode($token);
        $parts = explode('|', $decoded);
        
        if (count($parts) !== 4) return false;
        
        $filepath = $parts[0];
        $uniqueid = $parts[1];
        $timestamp = $parts[2];
        $hash = $parts[3];
        
        // Verificar si el token ha expirado
        if (time() - $timestamp > $maxAge) return false;
        
        // Verificar hash
        $data = $filepath . '|' . $uniqueid . '|' . $timestamp;
        $expectedHash = hash('sha256', $data . $secret);
        
        if (!hash_equals($expectedHash, $hash)) return false;
        
        return array('filepath' => $filepath, 'uniqueid' => $uniqueid);
    } catch (Exception $e) {
        return false;
    }
}

// Validar parámetros
if (!isset($_GET['t']) || !isset($_GET['u'])) {
    http_response_code(403);
    exit('Acceso denegado');
}

$token = $_GET['t'];
$uniqueid = $_GET['u'];

// Validar token
$tokenData = validateToken($token);
if (!$tokenData || $tokenData['uniqueid'] !== $uniqueid) {
    http_response_code(403);
    exit('Token inválido o expirado');
}

$filepath = $tokenData['filepath'];

// Validar que el archivo existe y está en rutas permitidas
$allowedPaths = [
    '/var/omega/files/ws/inb/',      // Archivos recibidos del cliente
    '/var/www/link/wswh/files/out/'  // Archivos enviados por el agente
];

$pathValid = false;
foreach ($allowedPaths as $allowedPath) {
    if (strpos($filepath, $allowedPath) === 0) {
        $pathValid = true;
        break;
    }
}

if (!$pathValid || !file_exists($filepath)) {
    http_response_code(404);
    exit('Archivo no encontrado');
}

// Validar que el usuario tiene acceso a este uniqueid (opcional - verificar en BD)
$consulta = "SELECT COUNT(*) as count FROM omega_report.ws_message WHERE uniqueid = ? LIMIT 1";
$stmt = mysqli_prepare($link, $consulta);
mysqli_stmt_bind_param($stmt, 's', $uniqueid);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$row = mysqli_fetch_assoc($result);

if ($row['count'] == 0) {
    http_response_code(403);
    exit('Acceso no autorizado');
}

// Determinar tipo MIME
$extension = strtolower(pathinfo($filepath, PATHINFO_EXTENSION));
$mimeTypes = array(
    // Audio
    'wav' => 'audio/wav',
    'mp3' => 'audio/mpeg',
    // Video
    'mp4' => 'video/mp4',
    // Imágenes
    'jpg' => 'image/jpeg',
    'jpeg' => 'image/jpeg',
    'png' => 'image/png',
    'gif' => 'image/gif',
    'webp' => 'image/webp',
    // Documentos
    'pdf' => 'application/pdf',
    'doc' => 'application/msword',
    'docx' => 'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
    'xls' => 'application/vnd.ms-excel',
    'xlsx' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
    'ppt' => 'application/vnd.ms-powerpoint',
    'pptx' => 'application/vnd.openxmlformats-officedocument.presentationml.presentation',
    'txt' => 'text/plain',
    'zip' => 'application/zip',
    'rar' => 'application/x-rar-compressed',
    'bin' => 'application/octet-stream'
);

$mimeType = isset($mimeTypes[$extension]) ? $mimeTypes[$extension] : 'application/octet-stream';
$filename = basename($filepath);

// Servir archivo con headers apropiados
header('Content-Type: ' . $mimeType);
header('Content-Length: ' . filesize($filepath));
header('Cache-Control: private, max-age=3600');
header('X-Content-Type-Options: nosniff');
header('X-Frame-Options: SAMEORIGIN');

// Determinar si debe ser inline o attachment basado en el parámetro
$action = isset($_GET['action']) ? $_GET['action'] : 'inline';

if ($action === 'download') {
    // Forzar descarga
    header('Content-Disposition: attachment; filename="' . $filename . '"');
} else {
    // Mostrar inline para multimedia, attachment para documentos
    if (strpos($mimeType, 'image/') === 0 || strpos($mimeType, 'video/') === 0 || strpos($mimeType, 'audio/') === 0) {
        header('Content-Disposition: inline; filename="' . $filename . '"');
    } else {
        // Para documentos, intentar abrir inline si es PDF, sino descargar
        if ($extension === 'pdf') {
            header('Content-Disposition: inline; filename="' . $filename . '"');
        } else {
            header('Content-Disposition: attachment; filename="' . $filename . '"');
        }
    }
}

// Servir el archivo
readfile($filepath);
exit;
?>
