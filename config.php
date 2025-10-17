<?php
$version="21.12";
$server="localhost";
$database = "sisma";
$db_user = "sisma";
$db_pass="sismasoluciones802";
$db_report = "sismareport";
$db_campaign="omega_campaign";
$cliente_omega = "FUSAT";

// Manejo seguro de sesiones
if (session_status() == PHP_SESSION_NONE) {
    session_name('omegacrm');
    session_start();
}

// Variables de sesión con valores por defecto seguros
$nombre = isset($_SESSION["nombre"]) ? $_SESSION["nombre"] : '';
$anexo = isset($_SESSION['anexo']) ? $_SESSION['anexo'] : '';
$sitio = isset($_SESSION['site']) ? $_SESSION['site'] : '';
$idagente = isset($_SESSION['idagente']) ? $_SESSION['idagente'] : '';
$voz_inb = isset($_SESSION["voz_inb"]) ? $_SESSION["voz_inb"] : 0;
$voz_out = isset($_SESSION["voz_out"]) ? $_SESSION["voz_out"] : 0;
$email_inb = isset($_SESSION["email_inb"]) ? $_SESSION["email_inb"] : 0;
$email_out = isset($_SESSION["email_out"]) ? $_SESSION["email_out"] : 0;
$chat_inb = isset($_SESSION["chat_inb"]) ? $_SESSION["chat_inb"] : 0;
$pres_inb = isset($_SESSION["pres_inb"]) ? $_SESSION["pres_inb"] : 0;
$wsp_inb = isset($_SESSION["wsp_inb"]) ? $_SESSION["wsp_inb"] : 0;

// ami
$ami_host="localhost";
$ami_user="sisma";
$ami_secret="sisma802";

$dir_inline="/var/www/html/email_inline_out/";
$dir_attach="/var/www/html/email_attach/";

$MANAGER_HOST='localhost';
$MANAGER_USER='sisma';
$MANAGER_SECRET='sisma802';

//Activa Plugin Pagado Power Paste
$tinymce['powerpaste']=0;

$chat_activos = 0;
if (!($link=mysqli_connect($server, $db_user, $db_pass))) {
    echo "Error conectando a la base de datos."; 
    exit(); 
}

if (!mysqli_select_db($link, $database)) {
    echo "Error seleccionando la base de datos."; 
    exit(); 
}

// Variables de colores para la interfaz
$fondo4 = "#f5f5f5"; // Color de fondo para celdas de tablas
?> 
