<?php
require '../config_sisma.php';
include '../functions/testing.php';

$idemail = $_POST['idemail'];
$inb     = $_POST['inb'];

write_log("ajax_acuse_to.php - INB: $inb");
write_log("ajax_acuse_to.php - IDEMAIL: $idemail");

/*-------SELECCIONA TO DE CORREO----------------------------------------------------*/
mysqli_select_db($link, $db_report);
mysqli_set_charset($link, 'utf8');

$callback = '';

if ($inb != 'out') {
    $texto = "SELECT correo_to
		          FROM sismareport.email_inbound
		          WHERE id = " . intval($idemail);

    write_log("Query: $texto");
    $result = mysqli_query($link, $texto);
    
    if ($result && mysqli_num_rows($result) > 0) {
        $row = mysqli_fetch_array($result);
        $callback = $row[0] ? $row[0] : '';
        mysqli_free_result($result);
        write_log("To encontrado: $callback");
    } else {
        write_log("Error en query o no se encontró to: " . mysqli_error($link));
        $callback = '';
    }
} else {
    $texto = "SELECT correo_to
		          FROM sismareport.email_answer
		          WHERE id = " . intval($idemail);
    write_log("Query: $texto");
    $result = mysqli_query($link, $texto);
    
    if ($result && mysqli_num_rows($result) > 0) {
        $row = mysqli_fetch_array($result);
        $callback = $row[0] ? $row[0] : '';
        mysqli_free_result($result);
        write_log("To encontrado: $callback");
    } else {
        write_log("Error en query o no se encontró to: " . mysqli_error($link));
        $callback = '';
    }
}

write_log("Callback final to: $callback");
header('Content-Type: application/json');
echo json_encode($callback);

?>
