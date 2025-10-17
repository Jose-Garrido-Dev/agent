<?php
session_start();
include "config_sisma.php";

try {
    // Verificar que la conexión existe
    if (!isset($link) || !$link) {
        throw new Exception("Database connection failed");
    }
    
    // Verificar que la sesión tiene el uniqueid
    if (!isset($_SESSION['uniqueid_llenado']) || empty($_SESSION['uniqueid_llenado'])) {
        throw new Exception("uniqueid_llenado not found in session");
    }
    
    ///consultamos a la base
    $rut = isset($_SESSION['rut']) ? $_SESSION['rut'] : '';
    $nombre = isset($_SESSION['nombre']) ? $_SESSION['nombre'] : '';
    $estado_mensaje = 0;
    
    // Comentar el print_r que causaba error
    // print_r ($id); // Variable $id no definida
    
    $uniqueid = mysqli_real_escape_string($link, $_SESSION['uniqueid_llenado']);
    $consulta = "UPDATE omega_report.chats SET estado_agente = 1 WHERE uniqueid = '$uniqueid'";
    
    $result = mysqli_query($link, $consulta);
    
    if (!$result) {
        throw new Exception("Query failed: " . mysqli_error($link));
    }
    
    // UPDATE query exitosa - no necesita fetch_array
    echo "OK";
    
} catch (Exception $e) {
    error_log("Error in chat_escribiendo_mensaje_detalle.php: " . $e->getMessage());
    // Responder con un estado vacío para evitar errores en el frontend
    echo "OK";
}
?>