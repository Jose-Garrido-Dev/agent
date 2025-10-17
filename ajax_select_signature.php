<?php 

$queue_name = $_POST['queue_name'];
$site = $_POST['site'];

include './user_status.php';
include './functions/testing.php';
include "./config_sisma.php";
mysqli_select_db($link, 'sisma');
    
    /*-------SELECCIONA FIRMA DE CORREO----------------------------------------------------*/

$texto = "SELECT html_enviar 
          FROM signature 
          WHERE queue='" .$queue_name. "' AND site='" . $site . "'";
write_log($texto);
$result = mysqli_query($link, $texto);

$row = mysqli_fetch_array($result);

$firma_correo = $row[0];

mysqli_free_result($result);
if(!empty($firma_correo)){
echo base64_decode($firma_correo);
}else{
echo 'Enviado desde Omega';
}
    /*------------------------------------------------------------------------------------------*/

?>