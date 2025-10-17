<?php
session_name('omegacrm');
session_start();

include '../user_status.php';
include '../config_sisma.php';
include '../functions/testing.php';

$idemail  = $_POST['idemail'];
$idagente = $_POST['idagente'];
$sitio = $_POST['sitio'];
$qname  = $_POST['qname'];
$sEjecutivo = $_SESSION['nombre'];
$id_interaccion = $_POST['id_interaccion']; 

write_log("RETOMAR EMAIL - Parámetros recibidos - idemail: $idemail, idagente: $idagente, sitio: $sitio, qname: $qname, id_interaccion: $id_interaccion");

// Si no viene id_interaccion, buscarlo por email
if (empty($id_interaccion)) {
    $texto = "SELECT id FROM omega_report.interacciones_activas WHERE id_gestion = '".$idemail."' AND id_agente = '".$idagente."' AND tipo_cola = '2' AND estado2 = '5' LIMIT 1";
    write_log("Buscando id_interaccion pendiente: " . $texto);
    $result = mysqli_query($link, $texto);
    $row = mysqli_fetch_array($result);
    if ($row) {
        $id_interaccion = $row['id'];
        write_log("id_interaccion pendiente encontrado: " . $id_interaccion);
    }
    mysqli_free_result($result);
}

/*Verificar que el correo esté pendiente*/
$texto = "SELECT * FROM omega_report.interacciones_activas WHERE id = '".$id_interaccion."' AND id_agente = '".$idagente."' AND tipo_cola = '2' AND estado2 = '5' LIMIT 1";
write_log($texto);
$result = mysqli_query($link, $texto);
$interaccion = mysqli_fetch_array($result);
mysqli_free_result($result);

if (!$interaccion) {
    write_log("ERROR: Correo no encontrado o no está pendiente");
    echo 'ERROR_NO_PENDIENTE';
    exit;
}

/*Almaceno UUID*/
mysqli_select_db($link,$db_report);
$texto = "SELECT correo_uuid,correo_subject,correo_date,correo_from,correo_to FROM sismareport.email_inbound WHERE id = '" . $idemail . "' LIMIT 1";
$result = mysqli_query($link, $texto);
$correo = mysqli_fetch_array($result);
mysqli_free_result($result);

write_log(print_r($correo,1));

$correo_uuid = $correo['correo_uuid'];
$correo_subject = $correo['correo_subject'];
$correo_date = $correo['correo_date'];
$correo_from = $correo['correo_from'];
$correo_to = $correo['correo_to'];

/*Buscar el último registro de queue_stats para este correo*/
mysqli_select_db($link, $db_report );

$texto = "SELECT * FROM sismareport.queue_stats WHERE info1 = '".$correo_uuid."' AND qevent = '6' ORDER BY datetime DESC LIMIT 1";
write_log($texto);
$result = mysqli_query($link, $texto);
$qdata  = mysqli_fetch_array($result);
mysqli_free_result($result);

write_log(print_r($qdata,1));

if (!$qdata) {
    write_log("ERROR: No se encontró registro en queue_stats para retomar");
    echo 'ERROR_NO_QUEUE_STATS';
    exit;
}

$uniqueid = $qdata['uniqueid'];
$fecha = date("Y-m-d H:i:s");
$tipo = $qdata['tipo'];
$correo_uuid = $qdata['info1'];
$queue_stats_id = $qdata['queue_stats_id'];

/*Calcular tiempo pendiente*/
$tiempo_pendiente = strtotime('now') - strtotime($qdata['datetime']);
write_log("Tiempo pendiente: " . $tiempo_pendiente);
$tiempo_total = $tiempo_pendiente + $qdata['info2'];
write_log("Tiempo total: " . $tiempo_total);

/*Insertar nuevo registro en queue_stats para reactivación*/
$texto = "INSERT INTO sismareport.queue_stats (uniqueid,datetime,qname,qagent,sitio,tipo,qevent,info1,info2,info3,info4,info6) 
        values ('".$uniqueid."',now(),'".$qname."','".$idagente."','".$sitio."','".$tipo."','2','".$correo_uuid."','".$tiempo_pendiente."','".$tiempo_total."','','0')";

write_log($texto);
$result = mysqli_query($link, $texto);

if (!$result) {
    write_log("ERROR al insertar en queue_stats: " . mysqli_error($link));
    echo 'ERROR_QUEUE_STATS';
    exit;
}

$insertid = mysqli_insert_id($link);
write_log("Nuevo queue_stats_id: " . $insertid);

/*Marcar registro anterior como procesado*/
$texto = "UPDATE sismareport.queue_stats SET info6='1' WHERE queue_stats_id='".$queue_stats_id."' ";
$result = mysqli_query($link, $texto);
if (!$result) {
    write_log("ERROR al actualizar queue_stats anterior: " . mysqli_error($link));
}
write_log($texto);

/*Actualizar report_email*/
$texto = "UPDATE sismareport.report_email SET estadoatencion='ASIGNADO', duracion='".$tiempo_total."' WHERE id_email_inbound = '".$idemail."'";
$result2 = mysqli_query($link, $texto);
if (!$result2) {
    write_log("ERROR al actualizar report_email: " . mysqli_error($link));
}
write_log($texto);

/*Actualizar estado del correo*/
$texto = "UPDATE sismareport.email_inbound SET state = 2 WHERE id ='" . $idemail . "'";
$result3 = mysqli_query($link, $texto);
if (!$result3) {
    write_log("ERROR al actualizar email_inbound: " . mysqli_error($link));
}
write_log($texto);

/*Reactivar interacción*/
write_log("id_interaccion usado: " . $id_interaccion);
if (empty($id_interaccion)) {
    write_log("ERROR: id_interaccion está vacío");
    echo 'ERROR_ID_INTERACCION';
    exit;
}

$texto = "UPDATE omega_report.interacciones_activas SET estado2=3 WHERE id ='".$id_interaccion."'";
$result4 = mysqli_query($link, $texto);
if (!$result4) {
    write_log("ERROR al actualizar interacciones_activas: " . mysqli_error($link));
}
write_log($texto);
write_log("Resultado de update interacciones_activas: " . ($result4 ? "SUCCESS" : "FAILED"));

if($result4)
{
    write_log("CORREO REACTIVADO EXITOSAMENTE: " . $idemail);
    echo $idemail;
} else {
    echo 'ERROR_REACTIVACION';
}
?>
