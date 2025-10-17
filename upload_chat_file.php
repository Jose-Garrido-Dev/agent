<?php
session_name('omegacrm');
session_start();

include($_SERVER['DOCUMENT_ROOT']."/config_omega.php");
include './functions/testing.php';

// Configurar encoding UTF-8
header('Content-Type: application/json; charset=utf-8');
mb_internal_encoding('UTF-8');
mb_http_output('UTF-8');

// Configurar charset UTF-8 para la conexión MySQL
mysqli_set_charset($link, 'utf8mb4');

write_log('************ Upload Chat File ***************** ');

// Verificar que el usuario esté autenticado
if (!isset($_SESSION['idagente'])) {
    echo json_encode(['success' => false, 'message' => 'No autorizado'], JSON_UNESCAPED_UNICODE);
    exit;
}

// Verificar que se envió un archivo
if (!isset($_FILES['file']) || $_FILES['file']['error'] !== UPLOAD_ERR_OK) {
    write_log('Error: No se recibió archivo o error en upload');
    echo json_encode(['success' => false, 'message' => 'No se recibió archivo'], JSON_UNESCAPED_UNICODE);
    exit;
}

// Obtener parámetros
$uniqueid = isset($_POST['uniqueid']) ? $_POST['uniqueid'] : '';
$tipo_cola = isset($_POST['tipo_cola']) ? intval($_POST['tipo_cola']) : 4; // Default a WhatsApp
$upload_type = isset($_POST['type']) ? $_POST['type'] : 'whatsapp'; // Nuevo parámetro para distinguir origen

// Para RRSS, podemos usar un uniqueid temporal o el ID de sesión del agente
if ($upload_type === 'rrss' && empty($uniqueid)) {
    $uniqueid = 'rrss_' . $_SESSION['idagente'] . '_' . time();
    write_log("Upload RRSS: usando uniqueid temporal: {$uniqueid}");
}

if (empty($uniqueid)) {
    write_log('Error: uniqueid vacío');
    echo json_encode(['success' => false, 'message' => 'ID de conversación requerido'], JSON_UNESCAPED_UNICODE);
    exit;
}

$file = $_FILES['file'];
$fileName = $file['name'];
$fileSize = $file['size'];
$fileTmp = $file['tmp_name'];
$fileType = $file['type'];

write_log("Archivo recibido: {$fileName}, Tamaño: {$fileSize}, Tipo: {$fileType}, UniqueID: {$uniqueid}, Upload Type: {$upload_type}");

// Validar tamaño del archivo (máximo 10MB)
if ($fileSize > 10 * 1024 * 1024) {
    write_log('Error: Archivo demasiado grande');
    echo json_encode(['success' => false, 'message' => 'Archivo demasiado grande (máximo 10MB)'], JSON_UNESCAPED_UNICODE);
    exit;
}

// Validar extensión del archivo
$allowedExtensions = ['pdf', 'doc', 'docx', 'xls', 'xlsx', 'ppt', 'pptx', 'txt', 'zip', 'rar'];
$fileExtension = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));

if (!in_array($fileExtension, $allowedExtensions)) {
    write_log('Error: Extensión no permitida: ' . $fileExtension);
    echo json_encode(['success' => false, 'message' => 'Tipo de archivo no permitido'], JSON_UNESCAPED_UNICODE);
    exit;
}

try {
    // Crear directorio de destino si no existe
    // Estructura: /files/ws/send/YYYY/MM/DD/ para archivos enviados por agentes
    $uploadDir = '/var/www/html/files/ws/send/' . date('Y/m/d') . '/';
    if (!file_exists($uploadDir)) {
        mkdir($uploadDir, 0755, true);
    }
    
    // Generar nombre único para el archivo
    $timestamp = date('YmdHis');
    $randomId = rand(100000, 999999);
    $newFileName = $timestamp . '_' . $randomId . '_' . preg_replace('/[^a-zA-Z0-9._-]/', '_', $fileName);
    $filePath = $uploadDir . $newFileName;
    
    // Mover el archivo al directorio de destino
    if (!move_uploaded_file($fileTmp, $filePath)) {
        write_log('Error: No se pudo mover el archivo a: ' . $filePath);
        echo json_encode(['success' => false, 'message' => 'Error al guardar archivo'], JSON_UNESCAPED_UNICODE);
        exit;
    }
    
    write_log('Archivo guardado en: ' . $filePath);
    
    // Crear URL relativa para almacenar en base de datos
    $relativeUrl = '/files/ws/send/' . date('Y/m/d') . '/' . $newFileName;
    
    // Determinar la tabla según el tipo de cola
    switch ($tipo_cola) {
        case 3:
            $tabla = 'omega_report.chat_message';
            $campoFecha = 'chat_date';
            break;
        case 4:
            $tabla = 'omega_report.ws_message';
            $campoFecha = 'ws_date';
            break;
        case 10:
            $tabla = 'omega_report.fb_message';
            $campoFecha = 'fecha_hora';
            break;
        case 11:
            $tabla = 'omega_report.ig_message';
            $campoFecha = 'fecha_hora';
            break;
        default:
            $tabla = 'omega_report.ws_message';
            $campoFecha = 'ws_date';
    }
    
    // Insertar mensaje en la base de datos
    $fecha = date('Y-m-d H:i:s');
    $mensaje = $relativeUrl; // Solo la URL del archivo
    $formato = 'document';
    $tipo = '2'; // Mensaje del agente
    $estado = 1; // Estado enviado
    
    $sql = "INSERT INTO {$tabla} (uniqueid, tipo, formato, mensaje, {$campoFecha}, estado_mensaje) 
            VALUES (?, ?, ?, ?, ?, ?)";
    
    $stmt = mysqli_prepare($link, $sql);
    mysqli_stmt_bind_param($stmt, 'sssssi', $uniqueid, $tipo, $formato, $mensaje, $fecha, $estado);
    
    if (mysqli_stmt_execute($stmt)) {
        write_log('Mensaje de archivo insertado en base de datos');
        echo json_encode([
            'success' => true, 
            'message' => 'Archivo enviado correctamente',
            'file_name' => $fileName,
            'file_url' => $relativeUrl
        ], JSON_UNESCAPED_UNICODE);
    } else {
        write_log('Error al insertar en base de datos: ' . mysqli_error($link));
        // Eliminar archivo si no se pudo insertar en BD
        unlink($filePath);
        echo json_encode(['success' => false, 'message' => 'Error al registrar archivo en base de datos'], JSON_UNESCAPED_UNICODE);
    }
    
    mysqli_stmt_close($stmt);
    
} catch (Exception $e) {
    write_log('Excepción en upload: ' . $e->getMessage());
    echo json_encode(['success' => false, 'message' => 'Error interno del servidor'], JSON_UNESCAPED_UNICODE);
}

mysqli_close($link);
?>
