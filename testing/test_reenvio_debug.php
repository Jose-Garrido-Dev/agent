<?php
// Test directo para ajax_acuse_body.php con email IMAP 1275
session_start();
$_SESSION['idagente'] = '1043';

// Simular POST request como lo haría el reenvío
$_POST['idemail'] = '1275';
$_POST['inb'] = 'reenvio';

echo "<h2>Test ajax_acuse_body.php - Email IMAP 1275 (reenvío)</h2>";

// Capturar output
ob_start();
include('./ajax/ajax_acuse_body.php');
$output = ob_get_clean();

// Decodificar JSON response
$response = json_decode($output, true);

echo "<h3>Respuesta de ajax_acuse_body.php:</h3>";
if ($response !== null) {
    echo "<p><strong>Tipo:</strong> " . gettype($response) . "</p>";
    echo "<p><strong>Longitud:</strong> " . strlen($response) . " caracteres</p>";
    
    // Verificar si es Base64 o HTML
    if (strpos($response, '<html') !== false || strpos($response, '<div') !== false) {
        echo "<p style='color: green;'><strong>✓ CORRECTO:</strong> Contenido está decodificado (contiene HTML)</p>";
        echo "<h4>Primeros 200 caracteres del contenido:</h4>";
        echo "<code>" . htmlspecialchars(substr($response, 0, 200)) . "...</code>";
    } else if (preg_match('/^[A-Za-z0-9+\/=]+$/', substr($response, 0, 100))) {
        echo "<p style='color: red;'><strong>✗ PROBLEMA:</strong> Contenido parece estar en Base64 sin decodificar</p>";
        echo "<h4>Intentando decodificar Base64:</h4>";
        $decoded = base64_decode($response);
        if ($decoded && strlen($decoded) > 10) {
            echo "<code>" . htmlspecialchars(substr($decoded, 0, 200)) . "...</code>";
        } else {
            echo "<p>Error al decodificar Base64</p>";
        }
    } else {
        echo "<p style='color: orange;'><strong>?</strong> Contenido no identificado</p>";
        echo "<code>" . htmlspecialchars(substr($response, 0, 200)) . "...</code>";
    }
} else {
    echo "<p style='color: red;'><strong>ERROR:</strong> Respuesta no es JSON válido</p>";
    echo "<pre>" . htmlspecialchars($output) . "</pre>";
}
?>