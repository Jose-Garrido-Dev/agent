<?php
// Test script para verificar que las rutas funcionan correctamente
include("/var/www/html/config_omega.php");
include './functions/secure_media.php';

write_log("=== TEST DE RUTAS DESPUÉS DEL FIX ===");

// Test 1: Archivo de cliente (inbound)
$url_cliente = "/files/ws/inb/20251008/241.jpg";
$filepath_cliente = getLocalFilePath($url_cliente, basename($url_cliente, '.jpg'));
write_log("TEST 1 - Cliente inbound:");
write_log("URL: $url_cliente");
write_log("Ruta esperada: $filepath_cliente");
write_log("Existe: " . (file_exists($filepath_cliente) ? 'SÍ' : 'NO'));

// Test 2: Archivo de agente (outbound) - estructura nueva con fecha
$url_agente = "/files/ws/out/20251008/1759930974_generated-image.png";
$filepath_agente = getAgentFilePath($url_agente, basename($url_agente, '.png'));
write_log("TEST 2 - Agente outbound (nueva estructura):");
write_log("URL: $url_agente");
write_log("Ruta esperada: $filepath_agente");
write_log("Existe: " . (file_exists($filepath_agente) ? 'SÍ' : 'NO'));

// Test 3: Archivo de agente - estructura antigua sin fecha
$url_agente_old = "/files/ws/out/1759930974_generated-image.png";
$filepath_agente_old = getAgentFilePath($url_agente_old, basename($url_agente_old, '.png'));
write_log("TEST 3 - Agente outbound (estructura antigua):");
write_log("URL: $url_agente_old");
write_log("Ruta esperada: $filepath_agente_old");
write_log("Existe: " . (file_exists($filepath_agente_old) ? 'SÍ' : 'NO'));

// Test 4: URL completa de agente
$url_completa = "https://omegalink.omegaccs.com/wswh/files/out/20251008/1759930974_generated-image.png";
$filepath_completa = getAgentFilePath($url_completa, basename($url_completa, '.png'));
write_log("TEST 4 - URL completa de agente:");
write_log("URL: $url_completa");
write_log("Ruta esperada: $filepath_completa");
write_log("Existe: " . (file_exists($filepath_completa) ? 'SÍ' : 'NO'));

write_log("=== FIN DE TESTS ===");

function write_log($mensaje) {
    $logfile = "/var/omega/logs/apps/test_path_fix_" . date('Ymd') . ".log";
    error_log(date('H:i:s') . " " . $mensaje . "\n", 3, $logfile);
    echo date('H:i:s') . " " . $mensaje . "\n";
}
?>