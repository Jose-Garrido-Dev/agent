<?php
if(!isset($_SESSION))
{
session_name('omegacrm');
session_start();

}  

$_SESSION['input_busqueda'] = $_POST['texto_busqueda'];

?>
