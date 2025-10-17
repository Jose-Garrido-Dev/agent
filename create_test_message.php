<?php
include("/var/www/html/config_omega.php");

echo "=== TEST DE VALIDACIÓN UNIVERSAL ===\n";

$uniqueid = "56932028262_56936905206_08102025104125";

// Simular nuevo mensaje con archivo JPG clasificado como document
$insert_query = "INSERT INTO omega_report.ws_message 
                (uniqueid, ani, tipo, direction, mensaje, formato, ws_date, estado_mensaje) 
                VALUES ('$uniqueid', '56936905206', 1, 'inbound', 
                        '/files/ws/inb/20251008/test_2mb.jpg', 'document', NOW(), 0)";

echo "Insertando mensaje de prueba...\n";
if (mysqli_query($link, $insert_query)) {
    echo "✅ Mensaje de prueba insertado correctamente\n";
    $message_id = mysqli_insert_id($link);
    echo "ID del mensaje: $message_id\n";
} else {
    echo "❌ Error al insertar mensaje: " . mysqli_error($link) . "\n";
}

echo "\nUsa este mensaje para probar la validación universal en el agente.\n";
echo "Debe detectar que es una imagen JPG y validarla aunque venga como 'document'\n";
?>