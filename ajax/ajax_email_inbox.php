<?php
include '../user_status.php';
include '../functions/testing.php';


    $idagente = $_SESSION['idagente'];
    $page = $_POST['page'];
    $rows_view = $_POST['rows_view'];
    write_log($idagente);
    $queues = array();
    $emails = array();
    $attachs = array();



    include("../config_sisma.php");
    mysqli_select_db($link,$database);
    mysqli_set_charset($link,"utf8");

    //Colas en las que participa el agente

    $texto ="SELECT queue_name,sitio FROM sisma.queue_member WHERE membername = '".$idagente."' AND tipo = 'email'";
    write_log('colas agente: '.$texto);
    $result = mysqli_query($link,$texto);
    while ($fila = mysqli_fetch_assoc($result)){
        $queues[] = $fila;
    }
    mysqli_free_result($result);
    write_log(print_r($queues,1));

    $total_queues = count($queues);
    // traer correos segun las colas
    mysqli_select_db($link,$db_report);

    $texto = "SELECT i.id,i.correo_id,i.correo_uuid,i.correo_subject,i.correo_date,i.correo_from,i.qname,i.sitio,i.correo_cc,i.correo_to,i.state,i.idagente,i.leido,i.acuse,i.es_respuesta,i.correoid_padre,i.correo_message_id,i.correo_in_reply_to,i.correo_references,s.nombre as nombre_sitio, DATE_FORMAT(correo_date,'%d-%c-%Y') AS fecha, DATE_FORMAT(correo_date,'%k:%i') AS hora FROM sismareport.email_inbound AS i LEFT JOIN sisma.site AS s ON i.sitio = s.id WHERE (i.state = 2 AND i.idagente = '".$idagente."') AND ";

        if($total_queues <= 1) {

            $texto .= "i.qname = '".$queues[0]['queue_name']."' ORDER BY i.correo_date DESC";

        }else {

            $texto .= "(";
                $ptr = 0;
                foreach ($queues as $queue){

                    $texto .= "i.qname = '".$queue['queue_name']."'";
                    $ptr++;

                    if($ptr != $total_queues){
                        $texto .= " OR ";
                    }

                }
                $texto .= ") ORDER BY i.correo_date DESC";
        }

        write_log($texto);
        
    $result = mysqli_query($link,$texto);

    while ($fila = mysqli_fetch_assoc($result)){

        $emails[] = $fila;
		$idemails[$fila['id']] = 1;

    }
    mysqli_free_result($result);

    // Adjuntos

    $texto = "SELECT correo_id,count(correo_id) AS cantidad FROM sismareport.email_inbound_attach ";
	$texto.= " WHERE correo_id IN (";
	$comma = "";
	foreach ($idemails as $x_idemail => $x_valor) {
		$texto.=$comma."'".$x_idemail."'";
		$comma=",";
	}
	$texto.= ")";
	$texto.= " GROUP BY correo_id";
    
    $result = mysqli_query($link,$texto);
    $total_attach = mysqli_num_rows($result);
    if($total_attach > 0) {
        while ($fila = mysqli_fetch_assoc($result)) {
            $attachs[] = $fila;
        }

        mysqli_free_result($result);
    } else {
        mysqli_free_result($result);
    }

    // NUEVA LÓGICA DE THREADING - Agrupar conversaciones en cascada
    write_log("=== PROCESANDO THREADING DE EMAILS ===");
    $threaded_emails = array();
    $processed_ids = array();

    foreach ($emails as $email) {
        // Si ya fue procesado como hijo de otra conversación, saltar
        if (isset($processed_ids[$email['id']])) {
            continue;
        }

        // Si es un email padre (no es respuesta) o es huérfano
        if ($email['es_respuesta'] == 0 || empty($email['correoid_padre'])) {
            // Agregar como conversación principal
            $conversation = $email;
            $conversation['respuestas'] = array();
            $conversation['total_respuestas'] = 0;
            $conversation['ultima_respuesta'] = null;

            // Buscar todas las respuestas a este email
            foreach ($emails as $potential_child) {
                if ($potential_child['es_respuesta'] == 1 && 
                    $potential_child['correoid_padre'] == $email['id']) {
                    
                    $conversation['respuestas'][] = $potential_child;
                    $conversation['total_respuestas']++;
                    $processed_ids[$potential_child['id']] = true;
                    
                    // Actualizar última respuesta si es más reciente
                    if (!$conversation['ultima_respuesta'] || 
                        strtotime($potential_child['correo_date']) > strtotime($conversation['ultima_respuesta']['correo_date'])) {
                        $conversation['ultima_respuesta'] = $potential_child;
                    }
                }
            }

            // Si tiene respuestas, usar la fecha de la última respuesta para ordenar
            if ($conversation['ultima_respuesta']) {
                $conversation['fecha_orden'] = $conversation['ultima_respuesta']['correo_date'];
                $conversation['es_thread'] = true;
            } else {
                $conversation['fecha_orden'] = $conversation['correo_date'];
                $conversation['es_thread'] = false;
            }

            $threaded_emails[] = $conversation;
            $processed_ids[$email['id']] = true;
            
        } else {
            // Es una respuesta huérfana (su padre no está en la lista actual)
            // Agregar como conversación independiente con indicador
            $email['es_respuesta_huerfana'] = true;
            $email['respuestas'] = array();
            $email['total_respuestas'] = 0;
            $email['ultima_respuesta'] = null;
            $email['fecha_orden'] = $email['correo_date'];
            $email['es_thread'] = false;
            $threaded_emails[] = $email;
            $processed_ids[$email['id']] = true;
        }
    }

    // Ordenar conversaciones por fecha más reciente (original o última respuesta)
    usort($threaded_emails, function($a, $b) {
        return strtotime($b['fecha_orden']) - strtotime($a['fecha_orden']);
    });

    // Reemplazar el array original con el agrupado
    $emails = $threaded_emails;
    
    write_log("TOTAL CONVERSACIONES AGRUPADAS: " . count($emails));
    foreach ($emails as $conv) {
        write_log("CONVERSACION ID " . $conv['id'] . " - Respuestas: " . $conv['total_respuestas'] . " - Thread: " . ($conv['es_thread'] ? 'SI' : 'NO'));
    }

    mysqli_close($link);





        foreach ($emails as $key => $email) {
            foreach ($attachs as $attach){

            if($email['id'] == $attach['correo_id']){

                $emails[$key]['attach'] = $attach['cantidad'];

            }

        }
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



    $data_response = pagination($page,$rows_view,$emails);
        write_log(print_r($data_response,1));

header('Content-type: application/json');
echo json_encode($data_response);




?>