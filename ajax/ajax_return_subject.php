<?php

require '../config_sisma.php';
include '../functions/testing.php';

$idemail = $_POST['idemail'];
$inb     = $_POST['inb'];
write_log("ajax_return_subject.php - INB: $inb");
write_log("ajax_return_subject.php - IDEMAIL: $idemail");

/*-------SELECCIONA ASUNTO DE CORREO----------------------------------------------------*/
mysqli_select_db($link, $db_report);
mysqli_set_charset($link, 'utf8');

$callback = '';

if ($inb != 'out') {
    /*-------SELECCIONA ASUNTO DE CORREO ENTRANTE----------------------------------------------------*/
    $texto = "SELECT correo_subject
		          FROM sismareport.email_inbound
		          WHERE id = " . intval($idemail);
    write_log("Query: $texto");
    
    $result = mysqli_query($link, $texto);
    
    if ($result && mysqli_num_rows($result) > 0) {
        $row = mysqli_fetch_array($result);
        $callback = $row[0] ? $row[0] : '';
        mysqli_free_result($result);
        write_log("Subject encontrado: $callback");
    } else {
        write_log("Error en query o no se encontró subject: " . mysqli_error($link));
        $callback = '';
    }

} else {
    /*-------SELECCIONA ASUNTO DE CORREO SALIENTE----------------------------------------------------*/
    $texto = "SELECT correo_subject
		          FROM sismareport.email_answer
		          WHERE id = " . intval($idemail);
    write_log("Query: $texto");
    
    $result = mysqli_query($link, $texto);
    
    if ($result && mysqli_num_rows($result) > 0) {
        $row = mysqli_fetch_array($result);
        $callback = $row[0] ? $row[0] : '';
        mysqli_free_result($result);
        write_log("Subject encontrado: $callback");
    } else {
        write_log("Error en query o no se encontró subject: " . mysqli_error($link));
        $callback = '';
    }
}

header('Content-Type: application/json');
write_log("Callback final: $callback");

echo json_encode($callback);

?>
