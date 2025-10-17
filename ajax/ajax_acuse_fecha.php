<?php

require '../config_sisma.php';
include '../functions/testing.php';

$idemail = $_POST['idemail'];
$inb     = $_POST['inb'];

write_log("ajax_acuse_fecha.php - INB: $inb");
write_log("ajax_acuse_fecha.php - IDEMAIL: $idemail");

/*-------SELECCIONA FECHA DE CORREO----------------------------------------------------*/
mysqli_select_db($link, $db_report);
mysqli_set_charset($link, 'utf8');

$callback = '';

if ($inb != 'out') {
	$texto = "SELECT correo_date
		          FROM sismareport.email_inbound
		          WHERE id = " . intval($idemail);

	write_log("Query: $texto");
	$result = mysqli_query($link, $texto);

	if ($result && mysqli_num_rows($result) > 0) {
        $row = mysqli_fetch_array($result);
        $callback = $row[0] ? $row[0] : '';
        mysqli_free_result($result);
        write_log("Fecha encontrada: $callback");
    } else {
        write_log("Error en query o no se encontró fecha: " . mysqli_error($link));
        $callback = '';
    }
} else {
	$texto = "SELECT correo_date
		          FROM sismareport.email_answer
		          WHERE id = " . intval($idemail);
	write_log("Query: $texto");
	$result = mysqli_query($link, $texto);
	
	if ($result && mysqli_num_rows($result) > 0) {
        $row = mysqli_fetch_array($result);
        $callback = $row[0] ? $row[0] : '';
        mysqli_free_result($result);
        write_log("Fecha encontrada: $callback");
    } else {
        write_log("Error en query o no se encontró fecha: " . mysqli_error($link));
        $callback = '';
    }
}

header('Content-Type: application/json');
write_log("Callback final fecha: $callback");
echo json_encode($callback);

?>
