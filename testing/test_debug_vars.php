<?php
// Script para debug de variables en obtiene_conversacion
include("conexion.php");

// Simular contexto de obtiene_conversacion
$uniqueid = '56932028262_56936905206_06102025123051';

// Extracción de número como en obtiene_conversacion línea 60-61
$uniqueid_parts = explode('_', $uniqueid);
$client_number = isset($uniqueid_parts[1]) ? $uniqueid_parts[1] : '';

echo "🔍 DEBUG VARIABLES:\n";
echo "uniqueid: $uniqueid\n";
echo "uniqueid_parts: " . print_r($uniqueid_parts, true) . "\n";
echo "client_number: '$client_number'\n";
echo "empty(client_number): " . (empty($client_number) ? 'TRUE' : 'FALSE') . "\n";

// Test condición
if (!empty($client_number)) {
    echo "✅ CONDICIÓN CUMPLIDA - client_number está disponible\n";
} else {
    echo "❌ CONDICIÓN FALLÓ - client_number está vacío\n";
}
?>