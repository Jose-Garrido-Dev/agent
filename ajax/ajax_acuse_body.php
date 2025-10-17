<?php
include '../functions/testing.php';
require '../config_sisma.php';

// Log básico para confirmar ejecución
error_log('[AJAX_ACUSE_BODY] Script iniciado - ' . date('Y-m-d H:i:s'));

// Función para decodificar contenido de email con detección de charset
function decode_email_content($encoded_content) {
    error_log('[DECODE] Función decode_email_content llamada');
    
    // Si está vacío, retornar vacío
    if (empty($encoded_content)) {
        write_log('DECODE: Contenido vacío recibido');
        error_log('[DECODE] Contenido vacío recibido');
        return '';
    }
    
    error_log('[DECODE] Contenido recibido, length: ' . strlen($encoded_content));
    write_log('DECODE: Contenido recibido, length: ' . strlen($encoded_content));
    write_log('DECODE: Primeros 50 chars: ' . substr($encoded_content, 0, 50));
    
    // Intentar decodificar Base64
    $decoded = base64_decode($encoded_content, true); // strict mode
    
    // Verificar si la decodificación Base64 fue exitosa
    if ($decoded === false) {
        write_log('DECODE: Base64 decode falló (strict), intentando modo no-strict');
        $decoded = base64_decode($encoded_content);
        
        if ($decoded === false) {
            write_log('DECODE: Base64 decode falló completamente, retornando contenido original');
            return $encoded_content;
        }
    }
    
    if (empty($decoded)) {
        write_log('DECODE: Contenido decodificado está vacío, retornando original');
        return $encoded_content;
    }
    
    write_log('DECODE: Base64 decodificación exitosa, length: ' . strlen($decoded));
    write_log('DECODE: Primeros 100 chars decodificados: ' . substr($decoded, 0, 100));
    
    // Detectar si contiene charset en el contenido HTML
    if (strpos($decoded, 'charset=iso-8859-1') !== false) {
        write_log('DECODE: Email IMAP detectado con charset iso-8859-1, aplicando conversión UTF-8');
        $converted = mb_convert_encoding($decoded, 'UTF-8', 'ISO-8859-1');
        if ($converted !== false) {
            $decoded = $converted;
            write_log('DECODE: Conversión charset exitosa');
        } else {
            write_log('DECODE: Error en conversión charset, manteniendo original');
        }
    } elseif (strpos($decoded, 'charset=') !== false) {
        // Extraer charset específico
        if (preg_match('/charset=([^"\';\s>]+)/i', $decoded, $matches)) {
            $charset = $matches[1];
            write_log('DECODE: Email detectado con charset: ' . $charset);
            if (strtolower($charset) !== 'utf-8') {
                $converted = mb_convert_encoding($decoded, 'UTF-8', $charset);
                if ($converted !== false) {
                    $decoded = $converted;
                    write_log('DECODE: Conversión charset ' . $charset . ' exitosa');
                } else {
                    write_log('DECODE: Error en conversión charset ' . $charset);
                }
            }
        }
    } else {
        // Para emails simples sin especificar charset, verificar si necesita utf8_encode
        if (!mb_check_encoding($decoded, 'UTF-8')) {
            write_log('DECODE: Email sin charset específico, aplicando utf8_encode');
            $decoded = utf8_encode($decoded);
        } else {
            write_log('DECODE: Email ya en UTF-8 válido');
        }
    }
    
    write_log('DECODE: Resultado final length: ' . strlen($decoded));
    return $decoded;
}

$idemail = $_POST['idemail'];
$inb     = $_POST['inb'];

error_log('[AJAX_ACUSE_BODY] Parameters - INB: ' . $inb . ', IDEMAIL: ' . $idemail);
write_log("ajax_acuse_body.php - INB: $inb");
write_log("ajax_acuse_body.php - IDEMAIL: $idemail");

/*-------SELECCIONA BODY DE CORREO----------------------------------------------------*/
mysqli_select_db($link, $db_report);
mysqli_set_charset($link, 'utf8');

$callback = '';

if ($inb != 'out') {
	/*-------SELECCIONA BODY DE CORREO ENTRANTE----------------------------------------------------*/
	$texto = "SELECT correo_body
		          FROM sismareport.email_inbound
		          WHERE id = " . intval($idemail);
    write_log("Query: $texto");
	$result = mysqli_query($link, $texto);
	
	if ($result && mysqli_num_rows($result) > 0) {
        $row = mysqli_fetch_array($result);
        $raw_body = $row[0] ? $row[0] : '';
        
        // Aplicar decodificación inteligente
        $callback = decode_email_content($raw_body);
        
        // Verificar que la decodificación fue exitosa
        if (empty($callback) || $callback === 'Error al cargar contenido del email') {
            write_log("Contenido vacío o con error después de decodificación, intentando solo base64_decode");
            $callback = base64_decode($raw_body);
            
            if (empty($callback)) {
                write_log("Decodificación falló completamente, usando contenido raw");
                $callback = $raw_body;
            }
        }
        
        mysqli_free_result($result);
        write_log("Body encontrado, raw length: " . strlen($raw_body) . ", decoded length: " . strlen($callback));
    } else {
        write_log("Error en query o no se encontró body: " . mysqli_error($link));
        $callback = '';
    }
}
/*
else {

	$texto = "SELECT correo_body
		          FROM sismareport.email_answer
		          WHERE id = ".$idemail;

	$result      = mysqli_query($link,$texto);
	$row         = mysqli_fetch_array($result);
	$correo_body = $row[0];
	mysqli_free_result($result);
	$callback = $correo_body;
	write_log($texto);
}
*/

header('Content-Type: application/json');
write_log("Callback final body length: " . strlen($callback));

// MARCADOR DE DEBUG - TEMPORAL
if (strpos($callback, '<html') !== false) {
    write_log("MARCADOR: Contenido decodificado exitosamente como HTML");
} else {
    write_log("MARCADOR: Contenido NO está decodificado o no es HTML");
}

// Log adicional para debugging específico de reenvío
if (isset($_POST['inb']) && $_POST['inb'] === 'reenvio') {
    error_log('[REENVIO_DEBUG] Procesando reenvío para email ' . $_POST['idemail']);
    error_log('[REENVIO_DEBUG] Contenido final length: ' . strlen($callback));
    error_log('[REENVIO_DEBUG] Es HTML: ' . (strpos($callback, '<html') !== false ? 'SÍ' : 'NO'));
    error_log('[REENVIO_DEBUG] Primeros 100 chars: ' . substr($callback, 0, 100));
}

echo json_encode($callback);

?>
