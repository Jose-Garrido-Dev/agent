<?php
// Test de validación contra ws_file_config
error_reporting(E_ALL);
ini_set('display_errors', 1);

include('../config_omega.php');

$link = mysqli_connect($server, $db_user, $db_pass, $database);
if (!$link) {
    die("Error de conexión: " . mysqli_connect_error());
}

// Probar diferentes extensiones
$test_extensions = ['exe', 'dll', 'pdf', 'jpg', 'zip', 'txt', 'abc'];

echo "🔍 PRUEBA DE VALIDACIÓN CONTRA ws_file_config\n\n";

foreach ($test_extensions as $ext) {
    echo "📂 Probando extensión: .$ext\n";
    
    $config_query = "SELECT tipo_archivo, permitido_recepcion, tamano_maximo_mb, mensaje_error_tipo 
                     FROM omega.ws_file_config 
                     WHERE tipo_archivo = '$ext' AND activo = 1";
    $config_result = mysqli_query($link, $config_query);
    
    if ($config_result && $config_row = mysqli_fetch_assoc($config_result)) {
        $permitido = $config_row['permitido_recepcion'] ? 'SÍ' : 'NO';
        echo "   ✅ Configurado: Permitido=$permitido, Max={$config_row['tamano_maximo_mb']}MB\n";
        
        if ($config_row['permitido_recepcion'] == 0) {
            echo "   ❌ RECHAZADO: Tipo no permitido\n";
        } else {
            echo "   ✅ PERMITIDO: Hasta {$config_row['tamano_maximo_mb']}MB\n";
        }
    } else {
        echo "   ❌ NO CONFIGURADO: Rechazado por defecto\n";
    }
    echo "\n";
}

mysqli_close($link);
?>