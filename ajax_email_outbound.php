<?php
$queue_email = $_POST['queue_email'];

include "./config_sisma.php";
mysqli_select_db($link, 'sisma');
mysqli_set_charset($link, 'utf8');

$texto = "SELECT correo FROM queue_email WHERE nombre = '".$queue_email."'";

$result = mysqli_query($link, $texto);
$row = mysqli_fetch_array($result);
$correo = $row['correo'];
mysqli_free_result($result);

echo $correo;

?>