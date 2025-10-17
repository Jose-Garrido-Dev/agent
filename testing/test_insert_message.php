<?php
// Test para verificar INSERT de mensaje automático
error_reporting(E_ALL);
ini_set('display_errors', 1);

include('../config_omega.php');

// Establecer conexión directa
$link = mysqli_connect($server, $db_user, $db_pass, $database);
if (!$link) {
    die("Error de conexión: " . mysqli_connect_error());
}

// Establecer charset como UTF-8 (igual que get_wsqueue probablemente)
mysqli_set_charset($link, 'utf8');
// Datos de prueba
$uniqueid = "56932028262_56936905206_03102025141811";
$numero_cliente = "56936905206";
$auto_message = "El archivo PDF que intenta enviar supera el tamaño máximo permitido de 15MB. Por favor reduzca el tamaño del archivo e intente nuevamente.";

// Crear uniqueid automático
$uniqueid_parts = explode('_', $uniqueid);
$from_number = $uniqueid_parts[0];
$auto_uniqueid = $from_number . '_' . $numero_cliente . '_' . date('dmYHis');

echo "📍 numero_cliente: '$numero_cliente'\n";
echo "📍 auto_uniqueid: '$auto_uniqueid'\n";
echo "📍 auto_message: '$auto_message'\n";

echo "🔧 Charset establecido: " . mysqli_character_set_name($link) . "\n";

// PRUEBA 1: INSERT simple sin prepared statement
echo "\n🧪 PRUEBA 1: INSERT simple sin prepared statement\n";
$simple_uniqueid = $from_number . '_' . $numero_cliente . '_' . date('dmYHis') . '_simple';
$simple_query = "INSERT INTO omega_report.ws_message (uniqueid, ani, tipo, formato, mensaje, estado_mensaje, direction, id_cola, webhook) 
                 VALUES ('$simple_uniqueid', '$numero_cliente', 2, 'text', 'Test simple', 0, 'outbound', 4, 0)";
echo "📤 Query simple: $simple_query\n";
$simple_result = mysqli_query($link, $simple_query);
echo "📤 Resultado simple: " . ($simple_result ? 'ÉXITO' : 'ERROR') . "\n";

if ($simple_result) {
    $simple_id = mysqli_insert_id($link);
    $verify_simple = mysqli_query($link, "SELECT id, ani FROM omega_report.ws_message WHERE id = $simple_id");
    if ($row_simple = mysqli_fetch_assoc($verify_simple)) {
        echo "✅ VERIFICACIÓN SIMPLE - ID: {$row_simple['id']}, ANI: '{$row_simple['ani']}'\n";
    }
}

echo "\n🧪 PRUEBA 2: Prepared statement\n";

// Insertar en ws_message usando prepared statement (como get_wsqueue.php)
$insert_auto_query = "INSERT INTO omega_report.ws_message (
    uniqueid, ani, ws_date, fecha, tipo, formato, mensaje, 
    estado_mensaje, direction, id_cola, webhook
) VALUES (?, ?, NOW(), CURDATE(), 2, 'text', ?, 0, 'outbound', 4, 0)";

echo "📤 Prepared Query: $insert_auto_query\n";
echo "📤 Parámetros: [$auto_uniqueid, $numero_cliente, $auto_message]\n";

$stmt = mysqli_prepare($link, $insert_auto_query);
if ($stmt) {
    echo "📍 Antes de bind_param:\n";
    echo "   auto_uniqueid: '$auto_uniqueid' (tipo: " . gettype($auto_uniqueid) . ", longitud: " . strlen($auto_uniqueid) . ")\n";
    echo "   numero_cliente: '$numero_cliente' (tipo: " . gettype($numero_cliente) . ", longitud: " . strlen($numero_cliente) . ")\n";
    echo "   auto_message: '$auto_message' (tipo: " . gettype($auto_message) . ", longitud: " . strlen($auto_message) . ")\n";
    
    $bind_result = mysqli_stmt_bind_param($stmt, 'sss', $auto_uniqueid, $numero_cliente, $auto_message);
    echo "📍 bind_param resultado: " . ($bind_result ? 'ÉXITO' : 'ERROR') . "\n";
    
    if (!$bind_result) {
        echo "❌ Error en bind_param: " . mysqli_stmt_error($stmt) . "\n";
    }
    
    $result_auto = mysqli_stmt_execute($stmt);
    echo "📍 execute resultado: " . ($result_auto ? 'ÉXITO' : 'ERROR') . "\n";
    
    if (!$result_auto) {
        echo "❌ Error en execute: " . mysqli_stmt_error($stmt) . "\n";
    }
    
    mysqli_stmt_close($stmt);
} else {
    $result_auto = false;
    echo "❌ Error preparando statement: " . mysqli_error($link) . "\n";
}

echo "📤 Resultado INSERT: " . ($result_auto ? 'ÉXITO' : 'ERROR') . "\n";

if (!$result_auto) {
    echo "❌ Error MySQL: " . mysqli_error($link) . "\n";
} else {
    $insert_id = mysqli_insert_id($link);
    echo "✅ Mensaje insertado con ID: $insert_id\n";
    
    // Verificar que se insertó correctamente
    $verify_query = "SELECT id, uniqueid, ani, tipo, formato, mensaje, estado_mensaje, direction, webhook FROM omega_report.ws_message WHERE id = $insert_id";
    $verify_result = mysqli_query($link, $verify_query);
    
    if ($verify_result && $row = mysqli_fetch_assoc($verify_result)) {
        echo "✅ VERIFICACIÓN:\n";
        echo "   ID: " . $row['id'] . "\n";
        echo "   UniqueID: " . $row['uniqueid'] . "\n";
        echo "   ANI: " . $row['ani'] . "\n";
        echo "   Tipo: " . $row['tipo'] . "\n";
        echo "   Estado: " . $row['estado_mensaje'] . "\n";
        echo "   Webhook: " . $row['webhook'] . "\n";
        echo "   Mensaje: " . substr($row['mensaje'], 0, 100) . "...\n";
    }
}

mysqli_close($link);
?>