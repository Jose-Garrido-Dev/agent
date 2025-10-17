<?php

require '../config_sisma.php';
include '../functions/testing.php';

$idagente = $_POST['idagente'];


mysqli_select_db($link,$database);

//~ $query = "SELECT queue_name,sitio FROM queue_member WHERE membername= '".$idagente."' AND tipo = 'email'";
//~ $result = mysqli_query($link,$query);
//~ while($row = mysqli_fetch_assoc($result)){

    //~ $email_queues[] = $row;
//~ }

//~ mysqli_free_result($result);

$count=0;
mysqli_select_db($link,$db_report);
$query = "SELECT count(id) as cantidad FROM sismareport.email_answer WHERE idagente = '".$idagente."' AND estado = 0 AND intentos <= 10";
$result = mysqli_query($link,$query);
while($row = mysqli_fetch_assoc($result)){
    $count = $row['cantidad'];
}
mysqli_free_result($result);


//~ if(isset($out_emails)) {
    //~ $count = 0;
    //~ foreach ($email_queues as $queues) {
        //~ foreach ($out_emails as $out) {

            //~ if (($queues['queue_name'] == $out['qname']) && ($queues['sitio'] == $out['sitio'])) {

                //~ $count++;
            //~ }

        //~ }
    //~ }
//~ }else {

    //~ $count = 0;
//~ }


header('Content-Type: application/json');
echo json_encode($count);

?>