<?php
include("/var/www/html/config_omega.php");

echo "=== TEST DE OBTIENE_CONVERSACION ===\n";

$uniqueid = "56932028262_56936905206_08102025104125";
$tipo_cola = 4;

// Simular llamada a obtiene_conversacion
$query = "SELECT id,ws_date,tipo,formato,mensaje,direction 
          FROM omega_report.ws_message 
          WHERE uniqueid='$uniqueid' AND estado_mensaje=0 
          ORDER BY id ASC";

echo "Query: $query\n\n";

$result = mysqli_query($link, $query);
if ($result) {
    echo "Mensajes pendientes:\n";
    while ($row = mysqli_fetch_assoc($result)) {
        echo "ID: {$row['id']} | Formato: {$row['formato']} | Mensaje: {$row['mensaje']} | Direction: {$row['direction']}\n";
    }
} else {
    echo "Error en query: " . mysqli_error($link) . "\n";
}
?>