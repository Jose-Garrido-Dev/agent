<?php

include "config.php";
?>
<?php
if(!isset($_SESSION))
{
session_start();
}  

$_SESSION['rut_cliente'] = utf8_decode($_POST['rut']);
?>
