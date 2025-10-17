<?php
include '../user_status.php';
include '../functions/testing.php';

$idemail = $_POST['idemail'];
$idagente = $_SESSION['idagente'];

include("../config_sisma.php");
mysqli_set_charset($link, "utf8");

write_log("Marcando correo como leído - ID: $idemail, Agente: $idagente");

// Marcar correo como leído usando el campo específico 'leido'
// Solo marca como leído si el correo está asignado al agente actual
$texto = "UPDATE sismareport.email_inbound 
          SET leido = 1 
          WHERE id = '$idemail' AND idagente = '$idagente' AND leido = 0";

write_log("Query marcar como leído: $texto");
$result = mysqli_query($link, $texto);

if ($result) {
    $affected_rows = mysqli_affected_rows($link);
    write_log("Correo marcado como leído. Filas afectadas: $affected_rows");
    echo json_encode(['success' => true, 'affected_rows' => $affected_rows]);
} else {
    write_log("Error al marcar correo como leído: " . mysqli_error($link));
    echo json_encode(['success' => false, 'error' => mysqli_error($link)]);
}

mysqli_close($link);
?>
