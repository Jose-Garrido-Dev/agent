<?php
include('./functions/secure_media.php');

// Simular datos de la imagen problemática
$mensaje = 'https://omegalink.omegaccs.com/wswh/files/out/1753800516_gatito.png';
$uniqueid = '56932028262_56936905206_24072025094404';

echo "URL original: " . $mensaje . "\n";

// Probar nuestra función
$filepath = getAgentFilePath($mensaje, basename($mensaje));
echo "Ruta local: " . $filepath . "\n";

// Verificar que existe
if (file_exists($filepath)) {
    echo "✅ Archivo existe\n";
    
    // Generar URL segura
    $url_segura = generateSecureMediaUrl($filepath, $uniqueid);
    echo "URL segura: " . $url_segura . "\n";
} else {
    echo "❌ Archivo NO existe\n";
}
?>
