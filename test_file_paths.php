<?php
/**
 * Script de prueba para verificar que las rutas de archivos funcionan correctamente
 * después de cambiar a subdirectorios por fecha
 */

include './functions/secure_media.php';

echo "=== TEST DE RUTAS DE ARCHIVOS ===\n";

// URLs de ejemplo con la nueva estructura
$test_urls = [
    // Nueva estructura con subdirectorio de fecha
    'https://omegalink.omegaccs.com/wswh/files/out/20241008/1759930974_generated-image.png',
    '/link/wswh/files/out/20241008/1759930974_documento.pdf',
    
    // Estructura antigua sin subdirectorio
    'https://omegalink.omegaccs.com/wswh/files/out/1759930974_old-image.png',
    '/link/wswh/files/out/1759930974_old-document.pdf',
    
    // Solo nombre de archivo
    '1759930974_test-file.jpg'
];

foreach ($test_urls as $url) {
    echo "\n--- Probando URL: $url ---\n";
    
    $filepath = getAgentFilePath($url, basename($url));
    echo "Ruta resultante: $filepath\n";
    echo "Archivo existe: " . (file_exists($filepath) ? 'SÍ' : 'NO') . "\n";
    
    if (file_exists($filepath)) {
        echo "Tamaño: " . filesize($filepath) . " bytes\n";
    }
}

echo "\n=== PRUEBA DE DIRECTORIOS POR FECHA ===\n";

// Crear directorios de prueba para los últimos 3 días
for ($i = 0; $i < 3; $i++) {
    $date_dir = date('Ymd', strtotime("-$i days"));
    $dir_path = "/var/www/link/wswh/files/out/$date_dir/";
    
    echo "Directorio $date_dir: " . (is_dir($dir_path) ? 'EXISTE' : 'NO EXISTE') . "\n";
    
    if (is_dir($dir_path)) {
        $files = array_diff(scandir($dir_path), ['.', '..']);
        echo "  Archivos: " . count($files) . "\n";
        if (count($files) > 0) {
            echo "  Primeros 3: " . implode(', ', array_slice($files, 0, 3)) . "\n";
        }
    }
}

echo "\n=== TEST COMPLETADO ===\n";
?>