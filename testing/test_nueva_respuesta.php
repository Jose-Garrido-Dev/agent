<?php
// Test script para simular una nueva respuesta que marca email padre como no leído
include('../config_omega.php');

// Email padre de prueba - usar un email existente
$email_padre_id = 1172; // Cambiar por un email existente

// Primero: Insertar la respuesta en email_inbound
$insert_respuesta = "
    INSERT INTO sismareport.email_inbound (
        correo_from, correo_to, correo_subject, correo_body_text, correo_body_html,
        correo_date, leido, es_respuesta, correoid_padre, 
        correo_message_id, correo_in_reply_to, correo_references
    ) VALUES (
        'cliente@test.com',
        'agente@empresa.com', 
        'RE: Test Threading',
        'Esta es una respuesta de prueba para testing',
        '<p>Esta es una respuesta de prueba para testing</p>',
        NOW(),
        0,  -- No leído
        1,  -- Es respuesta  
        $email_padre_id,  -- ID del email padre
        'test-reply-".time()."@test.com',
        'test-original-".time()."@test.com',
        'test-original-".time()."@test.com'
    )
";

$result = mysqli_query($link, $insert_respuesta);

if ($result) {
    $nueva_respuesta_id = mysqli_insert_id($link);
    
    // Segundo: Marcar email padre como NO LEÍDO (simula lo que hace get_valida_correo.php)
    $update_padre = "UPDATE sismareport.email_inbound SET leido = 0 WHERE id = $email_padre_id";
    mysqli_query($link, $update_padre);
    
    // Tercero: Actualizar timestamp de interacción activa
    $update_timestamp = "UPDATE omega_report.interacciones_activas SET hora_fecha = NOW() WHERE id_gestion = $email_padre_id AND tipo_cola = 2";
    mysqli_query($link, $update_timestamp);
    
    echo "✅ Sistema de respuesta simple implementado!\n";
    echo "- ID de nueva respuesta: $nueva_respuesta_id\n";
    echo "- Email padre: $email_padre_id (marcado como NO LEÍDO)\n";
    echo "- Timestamp actualizado en interacciones_activas\n\n";
    echo "🔄 Ve a la interfaz del agente:\n";
    echo "   - Email debería aparecer resaltado en AMARILLO (no leído)\n";
    echo "   - Al hacer clic verás la conversación completa\n";
    echo "   - Sistema usa el resaltado existente de emails no leídos\n";
} else {
    echo "❌ Error al crear respuesta: " . mysqli_error($link);
}

mysqli_close($link);
?>
