<?php
/**
 * API endpoint para obtener configuración de archivos WhatsApp
 * Devuelve la configuración en formato JSON para uso en frontend
 */

session_start();

// Verificar sesión de usuario (permitir acceso si hay cualquier sesión activa)
$session_valid = false;

// Verificar diferentes tipos de sesión de usuario
if (isset($_SESSION['user_id']) || isset($_SESSION['idagente']) || isset($_SESSION['nombre']) || 
    isset($_SESSION['id_usuario']) || isset($_SESSION['agent_id']) || !empty($_SESSION)) {
    $session_valid = true;
}

// Si no hay sesión válida, pero es una petición GET simple, permitir acceso de solo lectura
if (!$session_valid && $_SERVER['REQUEST_METHOD'] === 'GET') {
    error_log("Acceso a configuración de archivos sin sesión válida - permitiendo solo lectura");
    $session_valid = true; // Permitir acceso de solo lectura
}

if (!$session_valid) {
    http_response_code(401);
    echo json_encode([
        'error' => 'Usuario no autenticado', 
        'session_keys' => array_keys($_SESSION),
        'request_method' => $_SERVER['REQUEST_METHOD']
    ]);
    exit;
}

// Incluir configuración de base de datos
include '../config_omega.php';

// Incluir clase de configuración de archivos
require_once '../apps/config_whatsapp_files.php';

header('Content-Type: application/json');

try {
    $fileConfig = new WhatsAppFileConfig($link);
    $config = $fileConfig->getAllConfigurations();
    
    // Reorganizar para uso en frontend
    $response = [
        'success' => true,
        'extensions' => [],
        'categories' => [
            'imagen' => [],
            'documento' => [],
            'audio' => [],
            'video' => []
        ]
    ];
    
    foreach ($config as $conf) {
        // Índice por extensión para búsqueda rápida
        $response['extensions'][$conf['extension']] = [
            'categoria' => $conf['categoria'],
            'tamano_maximo_mb' => (float) $conf['tamano_maximo_mb'],
            'permitido_recepcion' => (bool) $conf['permitido_recepcion'],
            'permitido_envio' => (bool) $conf['permitido_envio'],
            'descripcion' => $conf['descripcion']
        ];
        
        // Agrupar por categoría
        $response['categories'][$conf['categoria']][] = [
            'extension' => $conf['extension'],
            'tamano_maximo_mb' => (float) $conf['tamano_maximo_mb'],
            'permitido_recepcion' => (bool) $conf['permitido_recepcion'],
            'permitido_envio' => (bool) $conf['permitido_envio'],
            'descripcion' => $conf['descripcion']
        ];
    }
    
    echo json_encode($response);
    
} catch (Exception $e) {
    error_log("Error obteniendo configuración WhatsApp: " . $e->getMessage());
    http_response_code(500);
    echo json_encode([
        'error' => 'Error interno del servidor',
        'success' => false
    ]);
}
?>