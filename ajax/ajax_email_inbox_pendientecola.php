<?php

include '../user_status.php';
include '../functions/testing.php';
include '../config_sisma.php';

$sEjecutivo = $_SESSION['nombre'];
$idemail = $_POST['idemail'];
$sitio = $_POST['sitio'];
$qname  = $_POST['qname'];
$idagente = $_SESSION['idagente'];

/********VALIDAR CORREO PENDIENTE********************************************************************/
$texto = "SELECT state FROM sismareport.email_inbound WHERE id = ".$idemail;
write_log($texto);
$result = mysqli_query($link,$texto);
$row = mysqli_fetch_array($result);

$emailState = $row['state'];

write_log($emailState);
/***************************************************************************************/

if($emailState == 0) {
    /*Almaceno UUID*/
    mysqli_select_db($link,$db_report);
    $texto = "SELECT correo_uuid,correo_subject,correo_date,correo_from,correo_to FROM sismareport.email_inbound WHERE id = $idemail LIMIT 1";

    $result = mysqli_query($link,$texto);
    $correo = mysqli_fetch_assoc($result);
    mysqli_free_result($result);

    write_log(print_r($correo,1));

    $correo_uuid = $correo['correo_uuid'];
    $correo_subject = $correo['correo_subject'];
    $correo_date = $correo['correo_date'];
    $correo_from = $correo['correo_from'];
    $correo_to = $correo['correo_to'];


    /*Almaceno Datos del correo*/
    mysqli_select_db($link,$database);
    $texto = "SELECT * FROM sisma.queue_email WHERE site ='".$sitio."' AND nombre ='".$qname."'";
    $result = mysqli_query($link,$texto);
    $info = mysqli_fetch_assoc($result);
    mysqli_free_result($result);

    $username = $info['login'];
    $password = $info['password'];
    $hostname = $info['dominio'];

    /*/*$inbox = imap_open($hostname,$username,$password);

    /*Elimino en el servidor de correo*/
   /* imap_delete($inbox, $correo_uuid, FT_UID);
    imap_expunge($inbox);
    imap_close($inbox);*/

    /*Reviso datos en queue_stats*/

    mysqli_select_db($link,$db_report);

    $texto = "SELECT * FROM sismareport.queue_stats WHERE info1 = '".$correo_uuid."' AND qevent = '0' AND info6 = '0'";
    write_log($texto);
    $result = mysqli_query($link,$texto);
    $qdata  = mysqli_fetch_assoc($result);
    mysqli_free_result($result);


    write_log(print_r($qdata,1));

    $uniqueid = $qdata['uniqueid'];
    $fecha = date("Y-m-d H:i:s");
    $tipo = $qdata['tipo'];
    $correo_uuid = $qdata[info1];
    $queue_stats_id = $qdata['queue_stats_id'];


    /*calculo de tiempo transcurrido*/
    $tiempoespera = strtotime('now') - strtotime($qdata['datetime']);
    write_log($tiempoespera);
    $tiempoesperatotal = $tiempoespera+$qdata['info2'];
    write_log($tiempoesperatotal);

    /*inserto nuevo registro en queue_stats*/
    $texto = "INSERT INTO sismareport.queue_stats (uniqueid,datetime,qname,sitio,tipo,qevent,info1,info2,info3,info4,info6) 
                    values ('".$uniqueid."','".$fecha."','".$qname."','".$sitio."','".$tipo."','1','".$correo_uuid."','".$tiempoesperatotal."','".$tiempoesperatotal."','','0')";

    write_log($texto);

    $result = mysqli_query($link,$texto);

    $insertid = mysqli_insert_id($link);
    write_log($insertid);

    /*cambio estado de info 6*/
    $texto = "UPDATE sismareport.queue_stats SET info6='1' WHERE queue_stats_id='".$queue_stats_id."' ";
    $result = mysqli_query($link,$texto);
    mysqli_free_result($result);



    //Cambia Registro de Reporte
    $texto = "UPDATE sismareport.report_email SET `estadoatencion`='ENCOLA', `idagente`='".$idagente."',`agente`='".$sEjecutivo."',`duracion`='".$tiempoesperatotal."' WHERE id_email_inbound = '".$idemail."'";

    mysqli_query($link,$texto);

    mysqli_select_db($link,$db_report);
    $texto = "UPDATE sismareport.email_inbound SET state = 1 WHERE id =".$idemail;
    $result = mysqli_query($link,$texto);

    if($result){

        echo 1;
    }

} else {

    echo 0 ;
}

?>