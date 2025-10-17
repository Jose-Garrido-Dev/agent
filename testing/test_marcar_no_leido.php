<?php
// Test simple: Marcar un email padre como NO LEÍDO para probar el resaltado
include('../config_omega.php');

// Usar un email padre existente - cambiar por uno real de tu sistema
$email_padre_id = 1172; // Cambiar por un ID de email que exista en tu sistema

// Simplemente marcar como no leído para probar el resaltado
$update_query = "UPDATE sismareport.email_inbound SET leido = 0 WHERE id = $email_padre_id";
$result = mysqli_query($link, $update_query);

if ($result) {
    echo "✅ Email ID $email_padre_id marcado como NO LEÍDO\n";
    echo "🔄 Ve a la interfaz del agente - el email debería aparecer resaltado en AMARILLO\n";
    echo "📧 Esto simula cuando llega una respuesta nueva al email\n";
    
    // Verificar que está marcado como no leído
    $check_query = "SELECT id, correo_subject, leido FROM sismareport.email_inbound WHERE id = $email_padre_id";
    $check_result = mysqli_query($link, $check_query);
    
    if ($check_row = mysqli_fetch_assoc($check_result)) {
        echo "📋 Verificación:\n";
        echo "   - ID: {$check_row['id']}\n";
        echo "   - Subject: {$check_row['correo_subject']}\n";
        echo "   - Leído: {$check_row['leido']} (0=No leído, 1=Leído)\n";
    }
} else {
    echo "❌ Error: " . mysqli_error($link);
}

mysqli_close($link);
?>
