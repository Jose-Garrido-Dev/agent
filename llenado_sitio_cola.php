<?php
if(!isset($_SESSION))
{
session_name('omegacrm');
session_start();
include("./config_sisma.php");

}  



$texto = "SELECT * FROM sisma.queues where id=".$_POST['id_cola'];


$result = mysqli_query($link,$texto); 
$fila1 = mysqli_fetch_array($result);

$_SESSION['sitio_cola'] = $fila1['site'];


?>
