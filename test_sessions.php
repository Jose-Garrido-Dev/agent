<?php
// Test de sesiones para verificar WhatsApp
include('./config.php');

echo "<h3>Estado de las sesiones:</h3>";
echo "<p>voz_inb: " . (isset($_SESSION["voz_inb"]) ? $_SESSION["voz_inb"] : 'NO ESTABLECIDA') . "</p>";
echo "<p>email_inb: " . (isset($_SESSION["email_inb"]) ? $_SESSION["email_inb"] : 'NO ESTABLECIDA') . "</p>";
echo "<p>chat_inb: " . (isset($_SESSION["chat_inb"]) ? $_SESSION["chat_inb"] : 'NO ESTABLECIDA') . "</p>";
echo "<p>wsp_inb: " . (isset($_SESSION["wsp_inb"]) ? $_SESSION["wsp_inb"] : 'NO ESTABLECIDA') . "</p>";

echo "<h3>Variables del config.php:</h3>";
echo "<p>\$voz_inb: " . (isset($voz_inb) ? $voz_inb : 'NO DEFINIDA') . "</p>";
echo "<p>\$email_inb: " . (isset($email_inb) ? $email_inb : 'NO DEFINIDA') . "</p>";
echo "<p>\$chat_inb: " . (isset($chat_inb) ? $chat_inb : 'NO DEFINIDA') . "</p>";
echo "<p>\$wsp_inb: " . (isset($wsp_inb) ? $wsp_inb : 'NO DEFINIDA') . "</p>";
?>