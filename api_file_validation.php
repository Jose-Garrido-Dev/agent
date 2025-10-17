<?php
/**
 * API para validar archivos antes de subirlos
 * Endpoint para frontend verificar configuración sin autenticación estricta
 */

session_start();
header('Content-Type: application/json; charset=utf-8');

// Permitir CORS si es necesario
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST');
header('Access-Control-Allow-Headers: Content-Type');

// Incluir configuración
include '../config_omega.php';
require_once '../apps/config_whatsapp_files.php';

try {
    $action = $_GET['action'] ?? $_POST['action'] ?? 'config';
    
    switch ($action) {
        case 'config':
            // Obtener configuración completa
            $fileConfig = new WhatsAppFileConfig($link);
            $config = $fileConfig->getAllConfigurations();
            
            $response = [
                'success' => true,
                'validation_active' => $fileConfig->isValidationActive(),
                'extensions' => [],
                'categories' => []
            ];
            
            foreach ($config as $conf) {
                $response['extensions'][$conf['extension']] = [
                    'categoria' => $conf['categoria'],
                    'tamano_maximo_mb' => (float) $conf['tamano_maximo_mb'],
                    'permitido_envio' => (bool) $conf['permitido_envio'],
                    'descripcion' => $conf['descripcion']
                ];
                
                if (!isset($response['categories'][$conf['categoria']])) {
                    $response['categories'][$conf['categoria']] = [];
                }
                
                $response['categories'][$conf['categoria']][$conf['extension']] = [
                    'tamano_maximo_mb' => (float) $conf['tamano_maximo_mb'],
                    'permitido_envio' => (bool) $conf['permitido_envio']
                ];
            }
            
            echo json_encode($response);
            break;
            
        case 'validate':
            // Validar archivo específico
            $filename = $_POST['filename'] ?? '';
            $size_mb = (float) ($_POST['size_mb'] ?? 0);
            
            if (empty($filename)) {
                throw new Exception('Nombre de archivo requerido');
            }
            
            $fileConfig = new WhatsAppFileConfig($link);
            $validation = $fileConfig->validateAgentFile($filename, $size_mb);
            
            echo json_encode([
                'success' => true,
                'validation' => $validation,
                'file_info' => [
                    'filename' => $filename,
                    'size_mb' => $size_mb,
                    'extension' => strtolower(pathinfo($filename, PATHINFO_EXTENSION))
                ]
            ]);
            break;
            
        case 'max_size':
            // Obtener tamaño máximo para una extensión específica
            $extension = strtolower($_GET['ext'] ?? $_POST['ext'] ?? '');
            
            if (empty($extension)) {
                throw new Exception('Extensión requerida');
            }
            
            $fileConfig = new WhatsAppFileConfig($link);
            $config = $fileConfig->getFileConfig($extension);
            
            if ($config) {
                echo json_encode([
                    'success' => true,
                    'extension' => $extension,
                    'tamano_maximo_mb' => (float) $config['tamano_maximo_mb'],
                    'permitido_envio' => (bool) $config['permitido_envio'],
                    'categoria' => $config['categoria']
                ]);
            } else {
                echo json_encode([
                    'success' => false,
                    'message' => "Extensión .$extension no configurada"
                ]);
            }
            break;
            
        default:
            throw new Exception('Acción no válida');
    }
    
} catch (Exception $e) {
    http_response_code(400);
    echo json_encode([
        'success' => false,
        'error' => $e->getMessage()
    ]);
}
?>