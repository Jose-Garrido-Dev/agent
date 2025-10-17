<?php
include '../functions/testing.php';
require '../config_sisma.php';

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

// Función para limpiar texto HTML y convertir a texto plano
function limpiarHtml($html) {
    // Reemplazar breaks por saltos de línea
    $html = preg_replace('/<br\s*\/?>/i', "\r\n", $html);
    $html = preg_replace('/<\/p>/i', "\r\n\r\n", $html);
    
    // Remover todas las etiquetas HTML
    $texto = strip_tags($html);
    
    // Decodificar entidades HTML
    $texto = html_entity_decode($texto, ENT_QUOTES, 'UTF-8');
    
    return trim($texto);
}

// Función para generar contenido EML de un mensaje
function generarEmlMessage($mensaje, $contador) {
    $fecha_rfc = date('r', strtotime($mensaje['fecha']));
    
    $eml_content = "";
    $eml_content .= "Date: $fecha_rfc\r\n";
    $eml_content .= "From: " . $mensaje['from'] . "\r\n";
    $eml_content .= "To: " . $mensaje['to'] . "\r\n";
    $eml_content .= "Subject: " . $mensaje['subject'] . "\r\n";
    $eml_content .= "MIME-Version: 1.0\r\n";
    $eml_content .= "Content-Type: text/html; charset=UTF-8\r\n";
    $eml_content .= "Content-Transfer-Encoding: 8bit\r\n";
    $eml_content .= "X-Message-Number: $contador\r\n";
    $eml_content .= "X-Message-Type: " . ($mensaje['tipo'] == 'inbound' ? 'Recibido' : 'Enviado') . "\r\n";
    $eml_content .= "\r\n";
    
    // Decodificar el body si está en base64
    $body = $mensaje['body'];
    if (base64_decode($body, true) !== false && base64_encode(base64_decode($body, true)) === $body) {
        $body = base64_decode($body);
    }
    
    // Agregar encabezado del mensaje
    $eml_content .= "<div style='border: 1px solid #ccc; margin: 10px 0; padding: 10px; background-color: #f9f9f9;'>\r\n";
    $eml_content .= "<h3 style='color: " . ($mensaje['tipo'] == 'inbound' ? '#0066cc' : '#008800') . "; margin: 0 0 10px 0;'>";
    $eml_content .= ($mensaje['tipo'] == 'inbound' ? '📧 CORREO RECIBIDO' : '📤 RESPUESTA ENVIADA') . " #$contador</h3>\r\n";
    $eml_content .= "<p><strong>Fecha:</strong> " . $mensaje['fecha_formatted'] . "</p>\r\n";
    $eml_content .= "<p><strong>De:</strong> " . htmlspecialchars($mensaje['from']) . "</p>\r\n";
    $eml_content .= "<p><strong>Para:</strong> " . htmlspecialchars($mensaje['to']) . "</p>\r\n";
    $eml_content .= "<p><strong>Asunto:</strong> " . htmlspecialchars($mensaje['subject']) . "</p>\r\n";
    $eml_content .= "<hr style='margin: 10px 0;'>\r\n";
    $eml_content .= "</div>\r\n";
    
    // Contenido del mensaje
    $eml_content .= "<div style='margin: 10px 0; padding: 10px;'>\r\n";
    $eml_content .= $body . "\r\n";
    $eml_content .= "</div>\r\n";
    $eml_content .= "<hr style='margin: 20px 0; border: 2px solid #ddd;'>\r\n";
    
    return $eml_content;
}

$idemail = $_POST['idemail'];
$inb = $_POST['inb'];

write_log("ajax_download_email_cascade.php - INB: $inb");
write_log("ajax_download_email_cascade.php - IDEMAIL: $idemail");

mysqli_select_db($link, $db_report);
mysqli_set_charset($link, 'utf8');

$cascade_data = array();
$subject_original = "";

if ($inb != 'out') {
    // OBTENER EL CORREO ORIGINAL
    $texto_original = "SELECT id, correo_subject, correo_from, correo_to, correo_body, correo_date
                       FROM sismareport.email_inbound 
                       WHERE id = " . intval($idemail);
    write_log("Query original: $texto_original");
    $result_original = mysqli_query($link, $texto_original);
    
    if ($result_original && mysqli_num_rows($result_original) > 0) {
        $row_original = mysqli_fetch_assoc($result_original);
        $subject_original = $row_original['correo_subject'];
        
        // Decodificar body si está en base64
        $body_original = $row_original['correo_body'];
        if (base64_decode($body_original, true) !== false && base64_encode(base64_decode($body_original, true)) === $body_original) {
            $body_original = base64_decode($body_original);
        }
        
        // Agregar correo original a la cascada
        $cascade_data[] = array(
            'tipo' => 'inbound',
            'fecha' => $row_original['correo_date'],
            'from' => $row_original['correo_from'],
            'to' => $row_original['correo_to'],
            'subject' => $row_original['correo_subject'],
            'body' => $body_original,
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
            // Decodificar body si está en base64
            $body_decoded = $row_respuesta['correo_body'];
            if (base64_decode($body_decoded, true) !== false && base64_encode(base64_decode($body_decoded, true)) === $body_decoded) {
                $body_decoded = base64_decode($body_decoded);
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

// GENERAR EL ARCHIVO EML COMPLETO
$fecha_actual = date('r');
$total_mensajes = count($cascade_data);

// Crear nombre de archivo limpio
$filename = "conversacion_" . preg_replace('/[^a-zA-Z0-9_-]/', '_', $subject_original) . "_" . date('YmdHis') . ".eml";

// Headers para descarga
header('Content-Type: message/rfc822');
header('Content-Disposition: attachment; filename="' . $filename . '"');
header('Content-Transfer-Encoding: binary');
header('Cache-Control: no-cache, must-revalidate');
header('Pragma: no-cache');

// Encabezado principal del EML
echo "MIME-Version: 1.0\r\n";
echo "Date: $fecha_actual\r\n";
echo "Subject: Conversacion Completa: $subject_original\r\n";
echo "From: Sistema de Correo <sistema@empresa.com>\r\n";
echo "To: Usuario <usuario@empresa.com>\r\n";
echo "Content-Type: text/html; charset=UTF-8\r\n";
echo "Content-Transfer-Encoding: 8bit\r\n";
echo "X-Total-Messages: $total_mensajes\r\n";
echo "\r\n";

// Encabezado de la conversación
echo "<html><body>\r\n";
echo "<h1 style='color: #333; border-bottom: 2px solid #0066cc; padding-bottom: 10px;'>📧 CONVERSACIÓN COMPLETA</h1>\r\n";
echo "<p><strong>Asunto:</strong> " . htmlspecialchars($subject_original) . "</p>\r\n";
echo "<p><strong>Total de mensajes:</strong> $total_mensajes</p>\r\n";
echo "<p><strong>Generado el:</strong> " . formatearFechaEspanol(date('Y-m-d H:i:s')) . "</p>\r\n";
echo "<hr style='margin: 20px 0; border: 3px solid #0066cc;'>\r\n";

$contador = 1;
foreach ($cascade_data as $mensaje) {
    echo generarEmlMessage($mensaje, $contador);
    $contador++;
}

echo "<div style='text-align: center; margin-top: 30px; padding: 20px; background-color: #f0f0f0; border: 1px solid #ccc;'>\r\n";
echo "<p style='margin: 0; color: #666;'>📧 Fin de la conversación - Total: $total_mensajes mensajes</p>\r\n";
echo "</div>\r\n";
echo "</body></html>\r\n";

write_log("Archivo EML generado con " . count($cascade_data) . " mensajes - Filename: $filename");

?>
