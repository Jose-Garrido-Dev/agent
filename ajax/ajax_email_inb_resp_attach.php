<?php
include '../user_status.php';
include '../functions/testing.php';
include '../config_sisma.php';
mysqli_set_charset($link,'utf8');
write_log(print_r($_POST,1));

$idemail  = $_POST['idemail'];
if (isset($_POST['id_temp_attach'])) {
	$id_temp_attach = $_POST['id_temp_attach'];
} else {
	$id_temp_attach = $idemail;
}

mysqli_select_db($link,$db_report);

$texto = "SELECT * FROM sismareport.email_answer_attach WHERE  id_email_answer = '".$id_temp_attach."'";

$result = mysqli_query($link,$texto);
$atachados = array();

while ($fila = mysqli_fetch_assoc($result)) {
	$atachados[] = $fila;
}
mysqli_free_result($result);

if (isset($atachados)) {
	header('Content-Type: application/json');
	echo json_encode($atachados);
}

?>