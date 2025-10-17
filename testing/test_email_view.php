<?php
// Script de prueba para depurar la visualización de emails IMAP
session_start();

// Simular sesión del agente 1043
$_SESSION['idagente'] = '1043';
$_SESSION['nombre'] = 'Test Agent';
$_SESSION['anexo'] = '1043';

// Test con email IMAP problemático
$_REQUEST['idemail'] = '1275';

echo "<h2>Testing Email IMAP 1275</h2>";
echo "<h3>Simulando agente 1043</h3>";

echo "<h4>1. Probando ajax_email_inb_view.php:</h4>";
echo "<div style='border: 1px solid #ccc; padding: 10px; margin: 10px 0;'>";

// Simular POST request
$_POST['idemail'] = '1275';
$_POST['idagente'] = '1043';

ob_start();
include('./ajax/ajax_email_inb_view.php');
$view_output = ob_get_clean();

echo $view_output;
echo "</div>";

echo "<h4>2. Probando info_email_inb.php directamente:</h4>";
echo "<div style='border: 1px solid #ccc; padding: 10px; margin: 10px 0;'>";

ob_start();
include('./info_email_inb.php');
$info_output = ob_get_clean();

echo "<pre>" . htmlspecialchars($info_output) . "</pre>";
echo "</div>";

?>