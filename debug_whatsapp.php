<?php
include('./config.php');

echo "<h3>Debug de Variables de Sesión:</h3>";
echo "<p>voz_inb: " . (isset($_SESSION["voz_inb"]) ? $_SESSION["voz_inb"] : 'NO ESTABLECIDA') . "</p>";
echo "<p>email_inb: " . (isset($_SESSION["email_inb"]) ? $_SESSION["email_inb"] : 'NO ESTABLECIDA') . "</p>";
echo "<p>chat_inb: " . (isset($_SESSION["chat_inb"]) ? $_SESSION["chat_inb"] : 'NO ESTABLECIDA') . "</p>";
echo "<p>wsp_inb: " . (isset($_SESSION["wsp_inb"]) ? $_SESSION["wsp_inb"] : 'NO ESTABLECIDA') . "</p>";

echo "<h3>Debug de Colas WhatsApp:</h3>";

// Verificar colas WP_
$texto = "SELECT name FROM sisma.queues WHERE name LIKE 'WP_%'";
$result = mysqli_query($link, $texto);
echo "<p>Colas que empiezan con WP_:</p><ul>";
while($fila = mysqli_fetch_assoc($result)) {
    $tipo_cola = trim(substr($fila['name'],0,3));
    echo "<li>" . $fila['name'] . " - Tipo detectado: '" . $tipo_cola . "'</li>";
}
echo "</ul>";

// Verificar habilidades del agente actual
if (isset($_SESSION['idagente'])) {
    $idagente = $_SESSION['idagente'];
    echo "<h3>Habilidades del agente $idagente:</h3>";
    
    $texto2 = "SELECT * FROM sisma.skillset WHERE membername = '$idagente'";
    $result2 = mysqli_query($link, $texto2);
    echo "<ul>";
    while($fila2 = mysqli_fetch_assoc($result2)) {
        echo "<li>Habilidad: " . $fila2['queue_name'] . " - Penalty: " . $fila2['penalty'] . "</li>";
    }
    echo "</ul>";
}
?>