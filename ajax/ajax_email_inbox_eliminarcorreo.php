<?php
include '../user_status.php';
include '../functions/testing.php';

$idemail = $_POST['idemail'];
$motivo = $_POST['motivo'];
$idagente = $_SESSION['idagente'];
$sEjecutivo = $_SESSION['nombre'];

include("../config_sisma.php");

/*Almaceno UUID*/
mysqli_select_db($link, $db_report);

$texto = "SELECT correo_uuid,correo_subject,correo_date,correo_from,correo_to,state FROM sismareport.email_inbound WHERE id = $idemail LIMIT 1";
$result = mysqli_query($link,$texto);
$correo = mysqli_fetch_array($result);
mysqli_free_result($result);

$state = $correo['state'];
write_log('Estado ' .$state);
//validar que correo no haya sido gestionado por otro usuario
if($state != 0 or $state=='') {

    echo 0;

} else {


    $correo_uuid = $correo['correo_uuid'];


    $texto = "SELECT * FROM sismareport.queue_stats WHERE info1 = '" . $correo_uuid . "' AND info6 = '0'";
    write_log($texto);
    $result = mysqli_query($link,$texto);
    $qdata = mysqli_fetch_array($result);
    mysqli_free_result($result);


    write_log(print_r($qdata, 1));

    $uniqueid = $qdata['uniqueid'];
    $fecha = date("Y-m-d H:i:s");
    $tipo = $qdata['tipo'];
    $correo_uuid = $qdata[info1];
    $queue_stats_id = $qdata['queue_stats_id'];
    $sitio = $qdata['sitio'];
    $qname = $qdata['qname'];

    /*calculo de tiempo transcurrido*/
    $tiempoespera = strtotime('now') - strtotime($qdata['datetime']);
    $tiempoesperatotal = $tiempoespera + $qdata['info3'];

    /*inserto nuevo registro en queue_stats*/

    $texto = "INSERT INTO sismareport.queue_stats (uniqueid,datetime,qname,qagent,sitio,tipo,qevent,info1,info2,info3,info4,info6) 
            values ('" . $uniqueid . "',now(),'" . $qname . "','" . $idagente . "','" . $sitio . "','" . $tipo . "','5','" . $correo_uuid . "','" . $tiempoespera . "','" . $tiempoesperatotal . "','','1')";

    write_log($texto);

    $result = mysqli_query($link,$texto);

    $insertid = mysqli_insert_id($link);
    write_log($insertid);

    $texto = "UPDATE sismareport.queue_stats SET info6='1' WHERE queue_stats_id='" . $queue_stats_id . "' ";
    $result = mysqli_query($link,$texto);
    mysqli_free_result($result);
    write_log($texto);

    $texto = "UPDATE sismareport.report_email SET `estadoatencion`='ELIMINADO', `motivo`='" . $motivo . "',`idagente`='" . $idagente . "',`agente`='" . $sEjecutivo . "',`duracion`='" . $tiempoesperatotal . "' WHERE id_email_inbound = '" . $idemail . "'";
    write_log($texto);

    mysqli_query($link, $texto);


    /*Elimino Correo de BD*/
    mysqli_select_db($link, $db_report);
    //~ $texto = "DELETE FROM email_inbound WHERE id = $idemail LIMIT 1";
    $texto = "UPDATE sismareport.email_inbound SET state = '5',idagente='" . $idagente . "' WHERE id = '".$idemail."'";
    $result = mysqli_query($link,$texto);

    if ($result) {

        echo 1;

    }
}
?>