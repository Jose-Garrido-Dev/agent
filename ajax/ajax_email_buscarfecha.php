<?php
include '../user_status.php';
include '../functions/testing.php';

    $idagente = $_SESSION['idagente'];

    $dateA = $_POST['dateAParam'];
    $dateB = $_POST['dateBParam'];


    $email = $_POST['email'];
    $page = $_POST['page'];
    $rows_view = $_POST['rows_view'];

    $emails = array();
    $queues = array();



include '../config_sisma.php';
mysqli_set_charset($link,'utf8');
mysqli_select_db($link,$database);

$texto ="SELECT queue_name,sitio FROM sisma.queue_member WHERE membername = '".$idagente."' AND tipo = 'email'";
$result = mysqli_query($link,$texto);

while ($fila = mysqli_fetch_assoc($result)) {

    $queues[] = $fila;
}
mysqli_free_result($result);

$total_queues = count($queues);

if($email === 'emailRecive') {

    mysqli_select_db($link,$db_report);

    $texto = "SELECT i.*,s.nombre as nombre_sitio, DATE_FORMAT(i.correo_date,'%d-%c-%Y') AS fecha, DATE_FORMAT(i.correo_date,'%k:%i') AS hora 
                  FROM sismareport.email_inbound AS i 
                  LEFT JOIN sisma.site AS s 
                  ON i.sitio = s.id 
                  WHERE correo_date BETWEEN '$dateA' AND '$dateB' AND ";

    if($total_queues <= 1) {

        $texto .= "i.qname = '".$queues[0]['queue_name']."' ORDER BY i.correo_date DESC";


    }else {

        $texto .= "(";
        $ptr = 0;
        foreach ($queues as $queue){

            $texto .= "qname = '".$queue['queue_name']."'";
            $ptr++;

            if($ptr != $total_queues){
                $texto .= " OR ";
            }

        }
        $texto .= ")";

        $texto .= " AND (i.state = 4 or i.state = 0) ";
        $texto .= " ORDER BY i.correo_date DESC LIMIT 500";
    }


    write_log($texto);
    $result = mysqli_query($link,$texto);

    while ($fila = mysqli_fetch_assoc($result)){

        $emails[] = $fila;

    }
    mysqli_free_result($result);

    // Adjuntos

    $texto = "SELECT correo_id,count(correo_id) AS cantidad FROM sismareport.email_inbound_attach GROUP BY correo_id";
    $result = mysqli_query($link,$texto);
    $total_attach = mysqli_num_rows($result);
    if($total_attach > 0) {
        while ($fila = mysqli_fetch_assoc($result)) {
            $attachs[] = $fila;
        }

        mysqli_free_result($result);
        mysqli_close($link);
    }else {

        mysqli_free_result($result);
        mysqli_close($link);
    }


    foreach ($emails as $key => $email) {
        foreach ($attachs as $attach){

            if($email['id'] == $attach['correo_id']){

                $emails[$key]['attach'] = $attach['cantidad'];

            }

        }
    }


    $data_response = pagination($page,$rows_view,$emails);
    header('Content-Type: application/json');

    echo json_encode($data_response);



} else if ($email === 'emailSend') {

    mysqli_select_db($link,$db_report);

    // CORREOS SEGUN COLA
    $texto = "SELECT o.*,s.nombre as nombre_sitio, DATE_FORMAT(o.correo_date,'%d-%c-%Y') AS fecha, DATE_FORMAT(o.correo_date,'%k:%i') AS hora 
                  FROM sismareport.email_answer AS o 
                  LEFT JOIN sisma.site AS s
                  ON o.sitio = s.id 
                  WHERE correo_date BETWEEN '$dateA' AND '$dateB' AND ";

    if($total_queues <= 1) {

        $texto .= "o.qname = '".$queues[0]['queue_name']."' AND  o.estado = 1 ORDER BY o.correo_date DESC";


    }else {

        $texto .= "(";
        $ptr = 0;
        foreach ($queues as $queue){

            $texto .= "o.qname = '".$queue['queue_name']."'";
            $ptr++;

            if($ptr != $total_queues){
                $texto .= " OR ";
            }

        }
        $texto .= ")";

        $texto .= " AND  o.estado = 1 ";
        $texto .= " ORDER BY o.correo_date DESC LIMIT 500";
    }


    write_log($texto);
    $result = mysqli_query($link,$texto);

    while ($fila = mysqli_fetch_assoc($result)){

        $emails[] = $fila;

    }
    mysqli_free_result($result);


    // Adjuntos

    $texto = "SELECT correoid_inb,count(correoid_inb) AS cantidad FROM sismareport.email_answer_attach GROUP BY correoid_inb";
    $result = mysqli_query($link,$texto);
    $total_attach = mysqli_num_rows($result);
    if($total_attach > 0) {
        while ($fila = mysqli_fetch_assoc($result)) {
            $attachs[] = $fila;
        }

        mysqli_free_result($result);
        mysqli_close($link);
    }else {

        mysqli_free_result($result);
        mysqli_close($link);
    }


    foreach ($emails as $key => $email) {
        foreach ($attachs as $attach){

            if($email['correoid_inb'] == $attach['correoid_inb']){

                $emails[$key]['attach'] = $attach['cantidad'];

            }

        }
    }


    $data_response = pagination($page,$rows_view,$emails);
    header('Content-Type: application/json');

    echo json_encode($data_response);


}

function pagination($page,$rows_view,$arr)
{

    $pages = ceil(count($arr) / $rows_view);
    $start = ($page - 1) * $rows_view;

    if ($page > 1) {
        $previous_page = $page - 1;
    } else {
        $previous_page = false;
    }
    if ($page != $pages) {
        $next_page = $page + 1;
    } else {
        $next_page = false;
    }

    write_log($page%5);
    $first = ($page - ($page % 5)) + 1;
    write_log('First_Page: '.$first);
    if ($first > $page) {
        $first = $first - 5;
    }



    $last = ($first + 4 > $pages) ?  $pages : $first + 5 ;
    write_log('Last_page: '.$last);

    $response['data'] = array_slice($arr, $start, $rows_view);
    $response['pages'] = $pages;
    $response['current_page'] = $page;
    $response['previous_page'] = $previous_page;
    $response['next_page'] = $next_page;
    $response['first'] = $first;
    $response['last'] = $last;

    return $response;
}




?>


