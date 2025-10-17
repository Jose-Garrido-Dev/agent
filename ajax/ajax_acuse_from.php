<?php

require '../config_sisma.php';
include '../functions/testing.php';

$idemail = $_POST['idemail'];
$inb     = $_POST['inb'];

write_log("ajax_acuse_from.php - INB: $inb");
write_log("ajax_acuse_from.php - IDEMAIL: $idemail");

/*-------SELECCIONA FROM DE CORREO----------------------------------------------------*/
mysqli_select_db($link, $db_report);
mysqli_set_charset($link, 'utf8');

$callback = '';

if ($inb != 'out') {
	$texto = "SELECT correo_from
		          FROM sismareport.email_inbound
		          WHERE id = " . intval($idemail);

	write_log("Query: $texto");
	$result = mysqli_query($link, $texto);
	
	if ($result && mysqli_num_rows($result) > 0) {
        $row = mysqli_fetch_array($result);
        $callback = $row['correo_from'] ? $row['correo_from'] : '';
        mysqli_free_result($result);
        write_log("From encontrado: $callback");
    } else {
        write_log("Error en query o no se encontró from: " . mysqli_error($link));
        $callback = '';
    }
} else {
	$texto = "SELECT correo_from
		          FROM sismareport.email_answer
		          WHERE id = " . intval($idemail);
	write_log("Query: $texto");
	$result = mysqli_query($link, $texto);
	
	if ($result && mysqli_num_rows($result) > 0) {
        $row = mysqli_fetch_array($result);
        $callback = $row[0] ? $row[0] : '';
        mysqli_free_result($result);
        write_log("From encontrado: $callback");
    } else {
        write_log("Error en query o no se encontró from: " . mysqli_error($link));
        $callback = '';
    }
}

write_log("Callback final from: $callback");
header('Content-Type: application/json');
echo json_encode($callback);
?>
