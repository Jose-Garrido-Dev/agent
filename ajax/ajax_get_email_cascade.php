<?php
include '../functions/testing.php';
require '../config_sisma.php';

// Función para decodificar contenido de email con detección de charset (COPIADA DE ajax_acuse_body.php)
function decode_email_content($encoded_content) {
    // Si está vacío, retornar vacío
    if (empty($encoded_content)) {
        error_log('[CASCADE_DECODE] Contenido vacío recibido');
        return '';
    }
    
    error_log('[CASCADE_DECODE] Contenido recibido, length: ' . strlen($encoded_content));
    
    // Intentar decodificar Base64
    $decoded = base64_decode($encoded_content, true); // strict mode
    
    // Verificar si la decodificación Base64 fue exitosa
    if ($decoded === false) {
        error_log('[CASCADE_DECODE] Base64 decode falló (strict), intentando modo no-strict');
        $decoded = base64_decode($encoded_content);
        
        if ($decoded === false) {
            error_log('[CASCADE_DECODE] Base64 decode falló completamente, retornando contenido original');
            return $encoded_content;
        }
    }
    
    if (empty($decoded)) {
        error_log('[CASCADE_DECODE] Contenido decodificado está vacío, retornando original');
        return $encoded_content;
    }
    
    error_log('[CASCADE_DECODE] Base64 decodificación exitosa, length: ' . strlen($decoded));
    
    // Detectar si contiene charset en el contenido HTML
    if (strpos($decoded, 'charset=iso-8859-1') !== false) {
        error_log('[CASCADE_DECODE] Email IMAP detectado con charset iso-8859-1, aplicando conversión UTF-8');
        $converted = mb_convert_encoding($decoded, 'UTF-8', 'ISO-8859-1');
        if ($converted !== false) {
            $decoded = $converted;
            error_log('[CASCADE_DECODE] Conversión charset exitosa');
        } else {
            error_log('[CASCADE_DECODE] Error en conversión charset, manteniendo original');
        }
    } elseif (strpos($decoded, 'charset=') !== false) {
        // Extraer charset específico
        if (preg_match('/charset=([^"\';\s>]+)/i', $decoded, $matches)) {
            $charset = $matches[1];
            error_log('[CASCADE_DECODE] Email detectado con charset: ' . $charset);
            if (strtolower($charset) !== 'utf-8') {
                $converted = mb_convert_encoding($decoded, 'UTF-8', $charset);
                if ($converted !== false) {
                    $decoded = $converted;
                    error_log('[CASCADE_DECODE] Conversión charset ' . $charset . ' exitosa');
                } else {
                    error_log('[CASCADE_DECODE] Error en conversión charset ' . $charset);
                }
            }
        }
    } else {
        // Para emails simples sin especificar charset, verificar si necesita utf8_encode
        if (!mb_check_encoding($decoded, 'UTF-8')) {
            error_log('[CASCADE_DECODE] Email sin charset específico, aplicando utf8_encode');
            $decoded = utf8_encode($decoded);
        } else {
            error_log('[CASCADE_DECODE] Email ya en UTF-8 válido');
        }
    }
    
    error_log('[CASCADE_DECODE] Resultado final length: ' . strlen($decoded));
    return $decoded;
}

// Función para formatear fecha en español
function formatearFechaEspanol($fecha) {
    $dias_semana = array(
        'Sunday' => 'domingo', 'Monday' => 'lunes', 'Tuesday' => 'martes',
        'Wednesday' => 'miércoles', 'Thursday' => 'jueves', 'Friday' => 'viernes', 'Saturday' => 'sábado'
    );
    
    $meses = array(
        'January' => 'enero', 'February' => 'febrero', 'March' => 'marzo', 'April' => 'abril',
        'May' => 'mayo', 'June' => 'junio', 'July' => 'julio', 'August' => 'agosto',
        'September' => 'septiembre', 'October' => 'octubre', 'November' => 'noviembre', 'December' => 'diciembre'
    );
    
    $timestamp = strtotime($fecha);
    $dia_semana = $dias_semana[date('l', $timestamp)];
    $dia = date('j', $timestamp);
    $mes = $meses[date('F', $timestamp)];
    $año = date('Y', $timestamp);
    $hora = date('H:i', $timestamp);
    
    return $dia_semana . ', ' . $dia . ' de ' . $mes . ' de ' . $año . ', ' . $hora;
}

$idemail = $_POST['idemail'];
$inb = $_POST['inb'];

write_log("ajax_get_email_cascade.php - INB: $inb");
write_log("ajax_get_email_cascade.php - IDEMAIL: $idemail");

mysqli_select_db($link, $db_report);
mysqli_set_charset($link, 'utf8');

$cascade_data = array();

if ($inb != 'out') {
    // OBTENER EL CORREO ORIGINAL
    $texto_original = "SELECT id, correo_subject, correo_from, correo_to, correo_body, correo_date
                       FROM sismareport.email_inbound 
                       WHERE id = " . intval($idemail);
    write_log("Query original: $texto_original");
    $result_original = mysqli_query($link, $texto_original);
    
    if ($result_original && mysqli_num_rows($result_original) > 0) {
        $row_original = mysqli_fetch_assoc($result_original);
        
        // Decodificar el body del correo original
        $body_decodificado = '';
        if ($row_original['correo_body']) {
            error_log('[CASCADE] Procesando body del correo original ID: ' . $idemail);
            $body_decodificado = decode_email_content($row_original['correo_body']);
        }
        
        // Agregar correo original a la cascada
        $cascade_data[] = array(
            'tipo' => 'inbound',
            'fecha' => $row_original['correo_date'],
            'from' => $row_original['correo_from'],
            'to' => $row_original['correo_to'],
            'subject' => $row_original['correo_subject'],
            'body' => $body_decodificado,
            'fecha_formatted' => formatearFechaEspanol($row_original['correo_date'])
        );
        
        mysqli_free_result($result_original);
        write_log("Correo original encontrado");
    }
    
    // OBTENER TODAS LAS RESPUESTAS A ESTE CORREO
    $texto_respuestas = "SELECT id, correo_subject, correo_from, correo_to, correo_body, correo_date
                         FROM sismareport.email_answer 
                         WHERE correoid_inb = " . intval($idemail) . "
                         ORDER BY correo_date ASC";
    write_log("Query respuestas: $texto_respuestas");
    $result_respuestas = mysqli_query($link, $texto_respuestas);
    
    if ($result_respuestas && mysqli_num_rows($result_respuestas) > 0) {
        while ($row_respuesta = mysqli_fetch_assoc($result_respuestas)) {
            // Decodificar body usando la misma función que el correo original
            $body_decoded = '';
            if ($row_respuesta['correo_body']) {
                error_log('[CASCADE] Procesando body de respuesta ID: ' . $row_respuesta['id']);
                $body_decoded = decode_email_content($row_respuesta['correo_body']);
            }
            
            $cascade_data[] = array(
                'tipo' => 'outbound',
                'fecha' => $row_respuesta['correo_date'],
                'from' => $row_respuesta['correo_from'],
                'to' => $row_respuesta['correo_to'],
                'subject' => $row_respuesta['correo_subject'],
                'body' => $body_decoded,
                'fecha_formatted' => formatearFechaEspanol($row_respuesta['correo_date'])
            );
        }
        mysqli_free_result($result_respuestas);
        write_log("Se encontraron " . count($cascade_data) - 1 . " respuestas");
    }
    
    // ORDENAR TODA LA CASCADA POR FECHA
    usort($cascade_data, function($a, $b) {
        return strtotime($a['fecha']) - strtotime($b['fecha']);
    });
}

header('Content-Type: application/json');
write_log("Enviando cascada con " . count($cascade_data) . " mensajes");
echo json_encode($cascade_data);

?>
