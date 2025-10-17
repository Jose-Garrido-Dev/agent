<?php
// Habilitar reporte de errores para debugging
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Iniciar sesión si no está iniciada
if (!isset($_SESSION)) {
    session_name('omegacrm');
    session_start();
}

try {
    include($_SERVER['DOCUMENT_ROOT']."/config_omega.php");
    include './user_status.php';
    include './functions/testing.php';
} catch (Exception $e) {
    die("Error al cargar archivos de configuración: " . $e->getMessage());
}

header('Content-Type: text/html; charset=utf-8');

$idemail = $_REQUEST['idemail'];
$nombreAgente = $_REQUEST['ejecutivo'] ?? 'Agente';
$inb = $_REQUEST['inb'] ?? 'inb';

function formatearFechaEspanol($fecha) {
    $timestamp = strtotime($fecha);
    $dias = array('Domingo', 'Lunes', 'Martes', 'Miércoles', 'Jueves', 'Viernes', 'Sábado');
    $meses = array('Enero', 'Febrero', 'Marzo', 'Abril', 'Mayo', 'Junio', 'Julio', 'Agosto', 'Septiembre', 'Octubre', 'Noviembre', 'Diciembre');
    
    $dia_semana = $dias[date('w', $timestamp)];
    $dia = date('j', $timestamp);
    $mes = $meses[date('n', $timestamp) - 1];
    $anio = date('Y', $timestamp);
    $hora = date('H:i', $timestamp);
    
    return "$dia_semana $dia de $mes de $anio, $hora";
}

function limpiarTexto($texto) {
    // Remover caracteres de control y espacios extra
    $texto = preg_replace('/[\x00-\x1F\x7F]/', '', $texto);
    $texto = trim($texto);
    return $texto;
}

write_log("email_print_cascade.php - INB: $inb, IDEMAIL: $idemail, AGENTE: $nombreAgente");

if (!isset($link) || !$link) {
    die("Error: No hay conexión a la base de datos");
}

mysqli_select_db($link, $db_report);
mysqli_set_charset($link, 'utf8');

$cascade_data = array();
$subject_original = "";
$total_mensajes = 0;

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
        if (base64_decode($body_original, true) !== false) {
            $body_original = base64_decode($body_original);
        }
        
        $cascade_data[] = array(
            'tipo' => 'inbound',
            'fecha' => $row_original['correo_date'],
            'fecha_formatted' => formatearFechaEspanol($row_original['correo_date']),
            'from' => limpiarTexto($row_original['correo_from']),
            'to' => limpiarTexto($row_original['correo_to']),
            'subject' => limpiarTexto($row_original['correo_subject']),
            'body' => $body_original,
            'id' => $row_original['id']
        );
        
        write_log("Correo original agregado - Subject: $subject_original");
    }
    
    // OBTENER TODAS LAS RESPUESTAS ASOCIADAS
    // Mejorar la lógica de asociación para evitar falsos positivos
    
    // Primero: Buscar respuestas directas por ID del correo original
    $texto_respuestas_directas = "SELECT id, correo_subject, correo_from, correo_to, correo_body, correo_date, estado
                                  FROM sismareport.email_answer 
                                  WHERE correoid_inb = " . intval($idemail) . "
                                  ORDER BY correo_date ASC";
    
    write_log("Query respuestas directas: $texto_respuestas_directas");
    $result_respuestas_directas = mysqli_query($link, $texto_respuestas_directas);
    
    if ($result_respuestas_directas) {
        while ($row_respuesta = mysqli_fetch_assoc($result_respuestas_directas)) {
            // Decodificar body si está en base64
            $body_respuesta = $row_respuesta['correo_body'];
            if (base64_decode($body_respuesta, true) !== false) {
                $body_respuesta = base64_decode($body_respuesta);
            }
            
            $cascade_data[] = array(
                'tipo' => 'outbound',
                'fecha' => $row_respuesta['correo_date'],
                'fecha_formatted' => formatearFechaEspanol($row_respuesta['correo_date']),
                'from' => limpiarTexto($row_respuesta['correo_from']),
                'to' => limpiarTexto($row_respuesta['correo_to']),
                'subject' => limpiarTexto($row_respuesta['correo_subject']),
                'body' => $body_respuesta,
                'sent' => $row_respuesta['estado'],
                'id' => $row_respuesta['id']
            );
        }
        write_log("Total respuestas directas encontradas: " . mysqli_num_rows($result_respuestas_directas));
    }
    
    // Solo si no hay respuestas directas, buscar por asunto (con más restricciones)
    if (count($cascade_data) == 1) { // Solo el email original
        $subject_clean = preg_replace('/^(RE:|FW:|RE |FW )/i', '', $subject_original);
        $subject_clean = trim($subject_clean);
        
        // Solo buscar si el asunto tiene más de 8 caracteres y no es muy genérico para evitar falsos positivos
        $asuntos_genericos = ['test', 'prueba', 'probando', 'testing', 'mail', 'correo', 'hola', 'hello'];
        $es_generico = false;
        foreach ($asuntos_genericos as $generico) {
            if (stripos($subject_clean, $generico) !== false && strlen($subject_clean) < 15) {
                $es_generico = true;
                break;
            }
        }
        
        if (strlen($subject_clean) > 8 && !$es_generico) {
            $texto_respuestas = "SELECT id, correo_subject, correo_from, correo_to, correo_body, correo_date, estado
                                 FROM sismareport.email_answer 
                                 WHERE (correo_subject LIKE 'RE: " . mysqli_real_escape_string($link, $subject_clean) . "%'
                                 OR correo_subject LIKE 'FW: " . mysqli_real_escape_string($link, $subject_clean) . "%'
                                 OR correo_subject LIKE 'RE:" . mysqli_real_escape_string($link, $subject_clean) . "%'
                                 OR correo_subject LIKE 'FW:" . mysqli_real_escape_string($link, $subject_clean) . "%')
                                 AND correoid_inb != " . intval($idemail) . "
                                 ORDER BY correo_date ASC";
            
            write_log("Query respuestas por asunto: $texto_respuestas");
            $result_respuestas = mysqli_query($link, $texto_respuestas);
            
            if ($result_respuestas) {
                $respuestas_por_asunto = 0;
                while ($row_respuesta = mysqli_fetch_assoc($result_respuestas)) {
                    // Decodificar body si está en base64
                    $body_respuesta = $row_respuesta['correo_body'];
                    if (base64_decode($body_respuesta, true) !== false) {
                        $body_respuesta = base64_decode($body_respuesta);
                    }
                    
                    $cascade_data[] = array(
                        'tipo' => 'outbound',
                        'fecha' => $row_respuesta['correo_date'],
                        'fecha_formatted' => formatearFechaEspanol($row_respuesta['correo_date']),
                        'from' => limpiarTexto($row_respuesta['correo_from']),
                        'to' => limpiarTexto($row_respuesta['correo_to']),
                        'subject' => limpiarTexto($row_respuesta['correo_subject']),
                        'body' => $body_respuesta,
                        'sent' => $row_respuesta['estado'],
                        'id' => $row_respuesta['id']
                    );
                    $respuestas_por_asunto++;
                }
                write_log("Total respuestas por asunto encontradas: " . $respuestas_por_asunto);
            }
        } else {
            write_log("Asunto demasiado genérico o corto, no se buscan respuestas por asunto: '$subject_clean'");
        }
    }
    
    // ORDENAR TODA LA CASCADA POR FECHA
    usort($cascade_data, function($a, $b) {
        return strtotime($a['fecha']) - strtotime($b['fecha']);
    });
}

$total_mensajes = count($cascade_data);
write_log("Total mensajes en cascada: $total_mensajes");
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title><?php echo ($total_mensajes == 1) ? 'Detalle de Correo' : 'Conversación de Correos'; ?> - <?php echo htmlspecialchars($subject_original); ?></title>
    <style>
        @page {
            size: A4;
            margin: 2cm;
        }
        
        @media print {
            body { 
                margin: 0; 
                font-size: 12px; 
                line-height: 1.4;
            }
            .no-print { 
                display: none; 
            }
            .page-break { 
                page-break-before: always; 
            }
            .email-container {
                border: 1px solid #000;
                margin: 10px 0;
                padding: 15px;
                background: #f9f9f9;
            }
            .header-info {
                background: #e6e6e6;
                padding: 10px;
                margin-bottom: 10px;
                border: 1px solid #000;
            }
        }
        
        body {
            font-family: Arial, sans-serif;
            margin: 20px;
            background-color: white;
        }
        
        .header-principal {
            text-align: center;
            background: #f0f0f03f;
            padding: 20px;
            border: 2px solid #333;
            margin-bottom: 30px;
        }
        
        .email-container {
            border: 2px solid #333;
            margin: 20px 0;
            padding: 20px;
            background-color: #f9f9f9;
        }
        
        .email-inbound {
            background-color: #fff4e6;
            border-color: #ff9800;
        }
        
        .email-outbound {
            background-color: #fff4e6;
            border-color: #ff9800;
        }
        
        .email-header {
            background-color: #e6e6e6;
            padding: 15px;
            margin-bottom: 15px;
            border: 1px solid #999;
        }
        
        .email-title {
            font-size: 18px;
            font-weight: bold;
            margin: 0 0 10px 0;
            color: #333;
        }
        
        .email-title.inbound {
            color: #ff9800;
        }
        
        .email-title.outbound {
            color: #ff9800;
        }
        
        .email-info {
            display: flex;
            flex-wrap: wrap;
            gap: 15px;
        }
        
        .email-info-item {
            margin-bottom: 5px;
        }
        
        .email-info-item strong {
            display: inline-block;
            width: 80px;
            font-weight: bold;
        }
        
        .email-body {
            background-color: white;
            padding: 15px;
            border: 1px solid #ddd;
            margin-top: 15px;
            line-height: 1.6;
        }
        
        .print-button {
            position: fixed;
            top: 20px;
            right: 20px;
            background: #ff9800;
            color: white;
            border: none;
            padding: 10px 20px;
            border-radius: 5px;
            cursor: pointer;
            font-size: 16px;
            z-index: 1000;
            margin: 5px 5px 5px 0;
        }
        
        .print-button:hover {
            background: #ff8800ff;
        }
        
        .footer-info {
            text-align: center;
            margin-top: 30px;
            padding: 15px;
            background-color: #f0f0f0;
            border: 1px solid #ccc;
            font-size: 12px;
            color: #666;
        }
        
        hr.separator {
            border: none;
            border-top: 3px solid #333;
            margin: 30px 0;
        }
    </style>
</head>
<body>
    <button class="print-button no-print" onclick="window.print()">🖨️ Imprimir</button>
    
    <div class="header-principal">
        <?php if ($total_mensajes == 1): ?>
        <h1>� DETALLE DE CORREO ELECTRÓNICO</h1>
        <?php else: ?>
        <h1>�📧 CONVERSACIÓN COMPLETA DE CORREOS</h1>
        <?php endif; ?>
        <p><strong>Asunto:</strong> <?php echo htmlspecialchars($subject_original); ?></p>
        <p><strong>Total de mensajes:</strong> <?php echo $total_mensajes; ?></p>
        <p><strong>Agente:</strong> <?php echo htmlspecialchars($nombreAgente); ?></p>
        <p><strong>Generado el:</strong> <?php echo formatearFechaEspanol(date('Y-m-d H:i:s')); ?></p>
    </div>

    <?php
    $contador = 1;
    foreach ($cascade_data as $mensaje) {
        $tipo_clase = ($mensaje['tipo'] == 'inbound') ? 'inbound' : 'outbound';
        $tipo_titulo = ($mensaje['tipo'] == 'inbound') ? '📨 CORREO RECIBIDO' : '📤 RESPUESTA ENVIADA';
        ?>
        
        <div class="email-container email-<?php echo $tipo_clase; ?>">
            <div class="email-header">
                <div class="email-title <?php echo $tipo_clase; ?>">
                    <?php echo $tipo_titulo; ?> #<?php echo $contador; ?>
                </div>
                
                <div class="email-info">
                    <div class="email-info-item">
                        <strong>De:</strong> <?php echo htmlspecialchars($mensaje['from']); ?>
                    </div>
                    <div class="email-info-item">
                        <strong>Para:</strong> <?php echo htmlspecialchars($mensaje['to']); ?>
                    </div>
                    <div class="email-info-item">
                        <strong>Asunto:</strong> <?php echo htmlspecialchars($mensaje['subject']); ?>
                    </div>
                    <div class="email-info-item">
                        <strong>Fecha:</strong> <?php echo $mensaje['fecha_formatted']; ?>
                    </div>
                    <?php if ($mensaje['tipo'] == 'outbound' && isset($mensaje['sent'])): ?>
                    <div class="email-info-item">
                        <strong>Estado:</strong> 
                        <span style="color: <?php echo ($mensaje['sent'] == 1) ? 'green' : 'red'; ?>;">
                            <?php echo ($mensaje['sent'] == 1) ? '✓ Enviado' : '✗ No enviado'; ?>
                        </span>
                    </div>
                    <?php endif; ?>
                </div>
            </div>
            
            <div class="email-body">
                <strong style="display: block; margin-bottom: 10px; color: #333;">💬 CONTENIDO DEL MENSAJE:</strong>
                <?php 
                $contenido = $mensaje['body'];
                // Si el contenido parece ser HTML, mostrarlo como tal, sino como texto plano
                if (strip_tags($contenido) != $contenido) {
                    echo $contenido;
                } else {
                    echo nl2br(htmlspecialchars($contenido));
                }
                ?>
            </div>
        </div>
        
        <?php if ($contador < $total_mensajes): ?>
            <hr class="separator">
        <?php endif; ?>
        
        <?php 
        $contador++;
        // Agregar salto de página cada 2 correos para mejor impresión
        if ($contador % 2 == 1 && $contador > 2) {
            echo '<div class="page-break"></div>';
        }
        ?>
    <?php } ?>
    
    <div class="footer-info">
        <?php if ($total_mensajes == 1): ?>
        <p>� Fin del detalle de correo - Total: <?php echo $total_mensajes; ?> mensaje</p>
        <?php else: ?>
        <p>�📧 Fin de la conversación - Total: <?php echo $total_mensajes; ?> mensajes</p>
        <?php endif; ?>
        <p>Impreso por: <?php echo htmlspecialchars($nombreAgente); ?> el <?php echo formatearFechaEspanol(date('Y-m-d H:i:s')); ?></p>
    </div>

    <script>
    document.addEventListener('DOMContentLoaded', function() {
        // Auto-focus en el botón de imprimir para facilitar el acceso por teclado
        document.querySelector('.print-button').focus();
        
        // Opcional: Auto-imprimir al cargar la página (descomenta la siguiente línea si lo deseas)
        // setTimeout(() => window.print(), 1000);
    });
    </script>
</body>
</html>
