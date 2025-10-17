<?php
include './config_sisma.php';

$email_id = 1275; // Correo IMAP de prueba
$agente_id = 1043; // ID del agente

echo "=== TEST MARCAR COMO LEÍDO ===\n";
echo "Email ID: $email_id\n";
echo "Agente ID: $agente_id\n\n";

// Verificar estado actual
$check_query = "SELECT id, correo_subject, leido, idagente FROM sismareport.email_inbound WHERE id = $email_id";
$result = mysqli_query($link, $check_query);
$email_data = mysqli_fetch_assoc($result);

echo "Estado actual:\n";
echo "   - Subject: {$email_data['correo_subject']}\n";
echo "   - Leído: {$email_data['leido']} (0=No leído, 1=Leído)\n";
echo "   - ID Agente: {$email_data['idagente']}\n\n";

// Intentar marcar como leído
$update_query = "UPDATE sismareport.email_inbound 
                 SET leido = 1 
                 WHERE id = '$email_id' AND idagente = '$agente_id' AND leido = 0";

echo "Query a ejecutar:\n$update_query\n\n";

$update_result = mysqli_query($link, $update_query);
$affected_rows = mysqli_affected_rows($link);

echo "Resultado:\n";
echo "   - Query ejecutada: " . ($update_result ? "Exitosa" : "Error") . "\n";
echo "   - Filas afectadas: $affected_rows\n";

if (!$update_result) {
    echo "   - Error MySQL: " . mysqli_error($link) . "\n";
}

// Verificar estado después
$check_result2 = mysqli_query($link, $check_query);
$email_data2 = mysqli_fetch_assoc($result);

echo "\nEstado después:\n";
echo "   - Leído: {$email_data2['leido']} (0=No leído, 1=Leído)\n";

mysqli_close($link);
?>