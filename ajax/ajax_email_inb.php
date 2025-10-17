<?php

    include '../user_status.php';
    include '../functions/testing.php';
    $idagente = $_SESSION['idagente'];
    $current_page_encola = $_REQUEST['current_page_encola'];
    $current_page_pendiente = $_REQUEST['current_page_pendiente'];
    $current_page_respondiendo = $_REQUEST['current_page_respondiendo'];
    $current_page_salida = $_REQUEST['current_page_salida'];



    include("../config_sisma.php");

    

    /*Consulto por colas en las que el agente participa*/

    $texto="SELECT q1.nombre
            FROM sisma.queue_email q1
            INNER JOIN sisma.queue_member q2
            ON q1.nombre = q2.queue_name
            AND q1.site = q2.sitio
            AND q2.membername = ".$idagente;
            
    $result = mysqli_query($link,$texto);
    $queues = array();
    // echo json_encode($queues);
    
    while ($fila = mysqli_fetch_array($result)){

        $queues[] = $fila;
    }
	write_log(print_r($queues,true));

    mysqli_free_result($result);
    /***************************************************************************************************/
   
    /***************************************************************************************************/
    // CORREOS ENCOLADOS
    $texto = "SELECT i.id, i.correo_id, i.correo_subject, i.correo_date, i.correo_from, i.correo_body, i.qname,i.id,i.correo_cc,i.correo_to,i.sitio,i.state,i.acuse,s.nombre
                      FROM sismareport.email_inbound AS i
                      LEFT JOIN sisma.site AS s
                      ON i.sitio = s.id
                      WHERE state = 1
                      ORDER BY i.correo_date DESC";

                      
    $result = mysqli_query($link,$texto);
    $emails_encolados = array();
    // echo json_encode($emails_encolados);
    write_log($texto);
    
    // echo json_encode($queues);
    while ($fila = mysqli_fetch_assoc($result)){
        foreach ($queues as $queue => $key) {
            
            if ($key['nombre'] == $fila['qname']) {
                
                $emails_encolados[] = $fila;
            }
        }
    }
    
    mysqli_free_result($result);

    // Adjuntos
    $adjuntos = array();
    $texto = "SELECT DISTINCT  correo_id FROM sismareport.email_inbound_attach";
    write_log($texto);
    $result = mysqli_query($link,$texto);
    while ($fila = mysqli_fetch_array($result)){
        $adjuntos[] = $fila;
    }
    mysqli_free_result($result);

    /******************************************************************************************************/
    /***************************************************************************************************/
    // CORREOS PENDIENTES

    $texto = "SELECT i.id, i.correo_id, i.correo_subject, i.correo_date, i.correo_from, i.correo_body, i.qname,i.id,i.correo_cc,i.correo_to,i.sitio,i.state,i.idagente,i.acuse,s.nombre
              FROM sismareport.email_inbound AS i
              LEFT JOIN sisma.site AS s
              ON i.sitio = s.id
              WHERE i.state = 6
              AND  i.idagente = '".$idagente."'
              ORDER BY i.correo_date DESC";
    write_log($texto);
    $result = mysqli_query($link,$texto);
    $emails_pendientes = array();

    while ($fila = mysqli_fetch_assoc($result)){
        foreach ($queues as $queue => $key) {
            if ($key['nombre'] == $fila['qname']) {
                $emails_pendientes[] = $fila;
            }
        }
    }
    mysqli_free_result($result);

    /***************************************************************************************************/
    // CORREOS EN ESTADO RESPONDIENDO

    $texto = "SELECT i.id, i.correo_id, i.correo_subject, i.correo_date, i.correo_from, i.correo_body, i.qname,i.id,i.correo_cc,i.correo_to,i.sitio,i.state,i.idagente,s.nombre
                      FROM sismareport.email_inbound AS i
                      LEFT JOIN sisma.site AS s
                      ON i.sitio = s.id
                      WHERE state = 3
                      AND i.idagente = '".$idagente."'
                      ORDER BY i.correo_date DESC";
    write_log($texto);

    
    $result = mysqli_query($link,$texto);
    $emails_respondiendo = array();

    while ($fila = mysqli_fetch_assoc($result)){
        
        foreach ($queues as $queue => $key) {
            if ($key['nombre'] == $fila['qname']) {
                $emails_respondiendo[] = $fila;
            }
        }
    }
    mysqli_free_result($result);

    // CORREOS A LA ESPERA DE SALIDA

    $texto = "SELECT a.id,a.correoid_inb,a.correo_subject,a.correo_date,a.correo_from,a.qname,a.sitio,a.correo_cc,a.correo_cco,a.correo_to,a.codcliente,a.numnegocio,a.idagente,a.estado,a.intentos,a.error,s.nombre FROM sismareport.email_answer AS a 
              LEFT JOIN sisma.site AS s
              ON a.sitio = s.id
              WHERE a.estado = 0 AND a.idagente = '".$idagente."' AND a.intentos <= 10 ORDER BY a.correo_date DESC";
    write_log($texto);
    $result = mysqli_query($link,$texto);
    $emails_salida = array();

    while ($fila = mysqli_fetch_assoc($result)){
        foreach ($queues as $queue => $key) {
            if ($key['nombre'] == $fila['qname']) {
                $emails_salida[] = $fila;
            }
        }
    }
    mysqli_free_result($result);



    /*Formato a Fecha*/
    function emailDate($param){
        $emaildateinb = explode(" ", $param);
        return '<span class="glyphicon glyphicon-calendar" aria-hidden="true"></span> '.$emaildateinb[0];
    }

    /*Formato Hora*/
    function emailHour($param){
        $emaildateinb = explode(" ", $param);
        return '<span class="glyphicon glyphicon-time" aria-hidden="true"></span> '.$emaildateinb[1];
    }

    /*******PAGINACION DE EMAILS ENCOLADOS **********************/
    $per_page_encola = 5;
    $total_rows_encola = count($emails_encolados);
    $pages_encola = ceil($total_rows_encola / $per_page_encola);
    $current_page_encola = ($total_rows_encola > 0) ? min($pages_encola, $current_page_encola) : 1;
    $start_encola = $current_page_encola * $per_page_encola - $per_page_encola;
    $slice_encolados = array_slice($emails_encolados, $start_encola, $per_page_encola);
    $primera_encolados = ($current_page_encola - 5) > 1 ? $current_page_encola - 5 : 1;
    $ultima_encolados = ($current_page_encola + 5) < $pages_encola ? $current_page_encola + 5 : $pages_encola;


    if ($pages_encola > 0 && $total_rows_encola > $per_page_encola) {
        $pagination_encola = '<ul class="pagination pull-right">';
        if ($current_page_encola != 1) {
            $pagination_encola .= '<li><a href="#" onclick="verPaginacionEncola(' . ($current_page_encola - 1) . '); return false;" aria-label="Previous"><span aria-hidden="true">&laquo;</span></a></li>';
        }

        for ($i = $primera_encolados; $i <= $ultima_encolados; $i++) {
            if ($current_page_encola == $i) {
                $pagination_encola .= '<li class="active"><a href="#">' . $i . '</a></li>';
            } else {
                $pagination_encola .= '<li><a href="#" onclick="verPaginacionEncola(' . $i . '); return false;">' . $i . '</a></li>';
            }
        }

        if ($current_page_encola != $pages_encola) {
            $pagination_encola .= '<li><a href="#" onclick="verPaginacionEncola('.($current_page_encola + 1).'); return false;" aria-label="Next"><span aria-hidden="true">&raquo;</span></a></li>';
        }

        $pagination_encola .= '</ul>';
    }


    /*******PAGINACION DE EMAILS PENDIENTES **********************/
    $per_page_pendiente = 5;
    $total_rows_pendiente = count($emails_pendientes);
    $pages_pendiente = ceil($total_rows_pendiente / $per_page_pendiente);
    $current_page_pendiente = ($total_rows_pendiente > 0) ? min($pages_pendiente, $current_page_pendiente) : 1;

    $start_pendiente= $current_page_pendiente * $per_page_pendiente - $per_page_pendiente;
    $slice_pendientes = array_slice($emails_pendientes, $start_pendiente, $per_page_pendiente);
    $primera_pendientes = ($current_page_pendiente - 5) > 1 ? $current_page_pendiente - 5 : 1;
    $ultima_pendientes = ($current_page_pendiente + 5) < $pages_pendiente ? $current_page_pendiente + 5 : $pages_pendiente;

    if ($pages_pendiente > 0 && $total_rows_pendiente > $per_page_pendiente) {
        $pagination_pendientes = '<ul class="pagination pull-right">';
        if ($current_page_pendiente != 1) {
            $pagination_pendientes .= '<li><a href="#" onclick="verPaginacionPendiente(' . ($current_page_pendiente - 1) . '); return false;" aria-label="Previous"><span aria-hidden="true">&laquo;</span></a></li>';
        }

        for ($i = $primera_pendientes; $i <= $ultima_pendientes; $i++) {
            if ($current_page_pendiente == $i) {
                $pagination_pendientes .= '<li class="active"><a href="#">' . $i . '</a></li>';
            } else {
                $pagination_pendientes .= '<li><a href="#" onclick="verPaginacionPendiente(' . $i . '); return false;">' . $i . '</a></li>';
            }
        }

        if ($current_page_pendiente != $pages_pendiente) {
            $pagination_pendientes .= '<li><a href="#" onclick="verPaginacionPendiente(' . ($current_page_pendiente + 1) . '); return false;" aria-label="Next"><span aria-hidden="true">&raquo;</span></a></li>';
        }

        $pagination_pendientes .= '</ul>';
    }
        /*******PAGINACION DE EMAILS RESPONDIENDO **********************/
        $per_page_respondiendo = 5;
        $total_rows_respondiendo = count($emails_respondiendo);
        $pages_respondiendo = ceil($total_rows_respondiendo / $per_page_respondiendo);
        $current_page_respondiendo = ($total_rows_respondiendo > 0) ? min($pages_respondiendo, $current_page_respondiendo) : 1;
        $start_respondiendo = $current_page_respondiendo * $per_page_respondiendo - $per_page_respondiendo;
        $slice_respondiendo= array_slice($emails_respondiendo, $start_respondiendo, $per_page_respondiendo);
        $primera_respondiendo = ($current_page_respondiendo - 5) > 1 ? $current_page_respondiendo - 5 : 1;
        $ultima_respondiendo = ($current_page_respondiendo + 5) < $pages_respondiendo ? $current_page_respondiendo + 5 : $pages_respondiendo;

        if ($pages_respondiendo > 0 && $total_rows_respondiendo > $per_page_respondiendo) {
            $pagination_respondiendo = '<ul class="pagination pull-right">';
            if ($current_page_respondiendo != 1) {
                $pagination_respondiendo .= '<li><a href="#" onclick="verPaginacionRespondiendo(' . ($current_page_respondiendo - 1) . '); return false;" aria-label="Previous"><span aria-hidden="true">&laquo;</span></a></li>';
            }

            for ($i = 1; $i <= $pages_respondiendo; $i++) {
                if ($current_page_respondiendo == $i) {
                    $pagination_respondiendo .= '<li class="active"><a href="#">' . $i . '</a></li>';
                } else {
                    $pagination_respondiendo .= '<li><a href="#" onclick="verPaginacionRespondiendo(' . $i . '); return false;">' . $i . '</a></li>';
                }
            }

            if ($current_page_respondiendo != $pages_respondiendo) {
                $pagination_respondiendo .= '<li><a href="#" onclick="verPaginacionRespondiendo(' . ($current_page_respondiendo + 1) . '); return false;" aria-label="Next"><span aria-hidden="true">&raquo;</span></a></li>';
            }

            $pagination_respondiendo .= '</ul>';

        }

        /*******PAGINACION DE EMAILS SALIDA **********************/
        $per_page_salida = 5;
        $total_rows_salida = count($emails_salida);
        $pages_salida = ceil($total_rows_salida / $per_page_salida);
        $current_page_salida = ($total_rows_salida > 0) ? min($pages_salida, $current_page_salida) : 1;
        $start_salida = $current_page_salida * $per_page_salida - $per_page_salida;
        $slice_salida= array_slice($emails_salida, $start_salida, $per_page_salida);
        $primera_salida = ($current_page_salida - 5) > 1 ? $current_page_salida - 5 : 1;
        $ultima_salida = ($current_page_salida + 5) < $pages_salida ? $current_page_salida + 5 : $pages_salida;

        if ($pages_salida > 0 && $total_rows_salida > $per_page_salida) {
            $pagination_salida = '<ul class="pagination pull-right">';
            if ($current_page_salida != 1) {
                $pagination_salida .= '<li><a href="#" onclick="verPaginacionSalida(' . ($current_page_salida - 1) . '); return false;" aria-label="Previous"><span aria-hidden="true">&laquo;</span></a></li>';
            }

            for ($i = 1; $i <= $pages_salida; $i++) {
                if ($current_page_salida == $i) {
                    $pagination_salida .= '<li class="active"><a href="#">' . $i . '</a></li>';
                } else {
                    $pagination_salida .= '<li><a href="#" onclick="verPaginacionSalida(' . $i . '); return false;">' . $i . '</a></li>';
                }
            }

            if ($current_page_salida != $pages_salida) {
                $pagination_salida .= '<li><a href="#" onclick="verPaginacionSalida(' . ($current_page_salida + 1) . '); return false;" aria-label="Next"><span aria-hidden="true">&raquo;</span></a></li>';
            }

            $pagination_salida .= '</ul>';

        }

        $return_data_encola = array();
        foreach ($slice_encolados as $email1 => $value1) {

        $viewEmail_encola = '<a href="#" class="list-group-item"  onclick="viewEmail(' . $value1['id'] . ','.$idagente.'); return false;">';
        $viewEmail_encola .= '<div class="row">';
        $viewEmail_encola .= '<div class="col-xs-12">';
        $viewEmail_encola .= '<span class="label label-default Estilo4 pull-right">';
        if($value1['acuse'] == 'si'){
        $viewEmail_encola .= 'COLA: ' . $value1["qname"] . ' | SITIO: ' . $value1["nombre"] . ' | <i class="fa fa-thumbs-o-up" aria-hidden="true"></i>';
         }else {
            $viewEmail_encola .= 'COLA: ' . $value1["qname"] . ' | SITIO: ' . $value1["nombre"] . '';
         }
        $viewEmail_encola .= '</span>';
        $viewEmail_encola .= '</div>';
        $viewEmail_encola .= '</div>';
        $viewEmail_encola .= '<div class="row">';
        $viewEmail_encola .= '<div class="col-xs-11">';
        $viewEmail_encola .= '<h3 class="Estilo8">' . $value1['correo_from'] . '</h3>';
        $viewEmail_encola .= '</div>';
        $viewEmail_encola .= '<div class="col-xs-1 text-right">';

        foreach($adjuntos as $adjunto ){
            if($adjunto['correo_id'] == $value1['id']) {
                $viewEmail_encola .= '<span class="glyphicon glyphicon-paperclip"></span>&nbsp;';

            }

        }
        $viewEmail_encola .= '</div>';
        $viewEmail_encola .= '</div>';
        $viewEmail_encola .= '</div>';
        $viewEmail_encola .= '<div class="row">';
        $viewEmail_encola .= '<div class="col-xs-6">';
        $viewEmail_encola .= '<span class="Estilo4">' . utf8_encode($value1['correo_subject']) . '</span>';
        $viewEmail_encola .= '</div>';
        $viewEmail_encola .= '<div class="col-xs-6 text-right">';
        $viewEmail_encola .= '<span class="Estilo4 ">';
        $viewEmail_encola .=  emailHour($value1["correo_date"]) . ' |  ' . emailDate($value1["correo_date"]);
        $viewEmail_encola .= '</span>   ';
        $viewEmail_encola .= '</div>';
        $viewEmail_encola .= '</div>';
        $viewEmail_encola .= '<div class="row">';
        $viewEmail_encola .= '</div>';
        $viewEmail_encola .= '</a>';



        $return_data_encola[] = $viewEmail_encola;
    }


    $return_data_pendientes = array();
    foreach ($slice_pendientes as $email2 => $value2) {

        $viewEmail_pendientes = '<a href="#" class="list-group-item"  onclick="viewEmailPendiente(' . $value2['id'] . '); return false;">';
        $viewEmail_pendientes .= '<div class="row">';
        $viewEmail_pendientes .= '<div class="col-xs-12">';
        $viewEmail_pendientes .= '<span class="label label-default Estilo4 pull-right">';
          if($value2['acuse'] == 'si'){
        $viewEmail_pendientes .= 'COLA: ' . $value2["qname"] . ' | SITIO: ' . $value2["nombre"] . ' | <i class="fa fa-thumbs-o-up" aria-hidden="true"></i>';
         }else {
            $viewEmail_pendientes .= 'COLA: ' . $value2["qname"] . ' | SITIO: ' . $value2["nombre"] . '';
         }
        $viewEmail_pendientes .= '</span>';

        $viewEmail_pendientes .= '</div>';
        $viewEmail_pendientes .= '</div>';
        $viewEmail_pendientes .= '<div class="row">';
        $viewEmail_pendientes .= '<div class="col-xs-11">';
        $viewEmail_pendientes .= '<h3 class="Estilo8">' . $value2['correo_from'] . '</h3>';
        $viewEmail_pendientes .= '</div>';
        $viewEmail_pendientes .= '<div class="col-xs-1 text-right">';
        foreach($adjuntos as $adjunto ){
            if($adjunto['correo_id'] == $value2['id']) {
                $viewEmail_pendientes .= '<span class="glyphicon glyphicon-paperclip"></span>&nbsp;';

            }

        }
        $viewEmail_pendientes .= '</div>';
        $viewEmail_pendientes .= '</div>';
        $viewEmail_pendientes .= '</div>';
        $viewEmail_pendientes .= '<div class="row">';
        $viewEmail_pendientes .= '<div class="col-xs-6">';
        $viewEmail_pendientes .= '<span class="Estilo4">' . utf8_encode($value2['correo_subject']) . '</span>';
        $viewEmail_pendientes .= '</div>';
        $viewEmail_pendientes .= '<div class="col-xs-6 text-right">';
        $viewEmail_pendientes .= '<span class="Estilo4 ">';
        $viewEmail_pendientes .=  emailHour($value2["correo_date"]) . ' |  ' . emailDate($value2["correo_date"]);
        $viewEmail_pendientes .= '</span>   ';
        $viewEmail_pendientes .= '</div>';
        $viewEmail_pendientes .= '</div>';
        $viewEmail_pendientes .= '<div class="row">';
        $viewEmail_pendientes .= '</div>';
        $viewEmail_pendientes .= '</a>';

        $return_data_pendientes[] = $viewEmail_pendientes;
    }


    $return_data_respondiendo = array();
    foreach ($slice_respondiendo as $email3 => $value3) {

        $viewEmail_respondiendo = '<a href="#" class="list-group-item"  onclick="viewEmailRespondiendo(' . $value3['id'] . '); return false;">';
        $viewEmail_respondiendo .= '<div class="row">';
        $viewEmail_respondiendo .= '<div class="col-xs-12">';
        $viewEmail_respondiendo .= '<span class="label label-default Estilo4 pull-right">';
        $viewEmail_respondiendo .= 'COLA: ' . $value3["qname"] . ' | SITIO: ' . $value3["nombre"] . '';
        $viewEmail_respondiendo .= '</span>';
        $viewEmail_respondiendo .= '</div>';
        $viewEmail_respondiendo .= '</div>';
        $viewEmail_respondiendo .= '<div class="row">';
        $viewEmail_respondiendo .= '<div class="col-xs-11">';
        $viewEmail_respondiendo .= '<h3 class="Estilo8">' . $value3['correo_from'] . '</h3>';
        $viewEmail_respondiendo .= '</div>';
        $viewEmail_respondiendo .= '<div class="col-xs-1 text-right">';
        foreach($adjuntos as $adjunto ){
            if($adjunto['correo_id'] == $value3['id']) {
                $viewEmail_respondiendo .= '<span class="glyphicon glyphicon-paperclip"></span>&nbsp;';

            }

        }
        $viewEmail_respondiendo .= '</div>';
        $viewEmail_respondiendo .= '</div>';
        $viewEmail_respondiendo .= '</div>';
        $viewEmail_respondiendo .= '<div class="row">';
        $viewEmail_respondiendo .= '<div class="col-xs-6">';
        $viewEmail_respondiendo .= '<span class="Estilo4">' . utf8_encode($value3['correo_subject']) . '</span>';
        $viewEmail_respondiendo .= '</div>';
        $viewEmail_respondiendo .= '<div class="col-xs-6 text-right">';
        $viewEmail_respondiendo .= '<span class="Estilo4 ">';
        $viewEmail_respondiendo .=  emailHour($value3["correo_date"]) . ' |  ' . emailDate($value3["correo_date"]);
        $viewEmail_respondiendo .= '</span>   ';
        $viewEmail_respondiendo .= '</div>';
        $viewEmail_respondiendo .= '</div>';
        $viewEmail_respondiendo .= '<div class="row">';
        $viewEmail_respondiendo .= '</div>';
        $viewEmail_respondiendo .= '</a>';

        $return_data_respondiendo[] = $viewEmail_respondiendo;
    }


    $return_data_salida = array();
    foreach ($slice_salida as $email4 => $value4) {

        $viewEmail_salida = '<a href="#" class="list-group-item">';
        $viewEmail_salida .= '<div class="row">';
        $viewEmail_salida .= '<div class="col-xs-12">';
        $viewEmail_salida .= '<span class="label label-default Estilo4 pull-right">';
        $viewEmail_salida .= 'COLA: ' . $value4["qname"] . ' | SITIO: ' . $value4["nombre"] . '';
        $viewEmail_salida .= '</span>';
        $viewEmail_salida .= '</div>';
        $viewEmail_salida .= '</div>';
        $viewEmail_salida .= '<div class="row">';
        $viewEmail_salida .= '<div class="col-xs-11">';
        $viewEmail_salida .= '<h3 class="Estilo8">' . $value4['correo_to'] . '</h3>';
        $viewEmail_salida .= '</div>';
        $viewEmail_salida .= '<div class="col-xs-1 text-right">';
        foreach($adjuntos as $adjunto ){
            if($adjunto['correo_id'] == $value4['id']) {
                $viewEmail_salida .= '<span class="glyphicon glyphicon-paperclip"></span>&nbsp;';

            }

        }
        $viewEmail_salida .= '</div>';
        $viewEmail_salida .= '</div>';
        $viewEmail_salida .= '</div>';
        $viewEmail_salida .= '<div class="row">';
        $viewEmail_salida .= '<div class="col-xs-6">';
        $viewEmail_salida .= '<span class="Estilo4">' . utf8_encode($value4['correo_subject']) . '</span>';
        $viewEmail_salida .= '</div>';
        $viewEmail_salida .= '<div class="col-xs-6 text-right">';
        $viewEmail_salida .= '<span class="Estilo4 ">';
        $viewEmail_salida .=  emailHour($value4["correo_date"]) . ' |  ' . emailDate($value4["correo_date"]);
        $viewEmail_salida .= '</span>   ';
        $viewEmail_salida .= '</div>';
        $viewEmail_salida .= '</div>';
        $viewEmail_salida .= '<div class="row">';
        $viewEmail_salida .= '</div>';
        $viewEmail_salida .= '</a>';

        $return_data_salida[] = $viewEmail_salida;
    }

    $array = array(0 => $return_data_encola,
                    1 => $pagination_encola,
                    2 => $return_data_pendientes,
                    3 => $pagination_pendientes,
                    4 => $return_data_respondiendo,
                    5 => $pagination_respondiendo,
                    6 => $return_data_salida,
                    7 => $pagination_salida
                );
    write_log('array');
    write_log(print_r($array,1));



    echo json_encode($array,JSON_UNESCAPED_UNICODE|JSON_UNESCAPED_SLASHES);

    ?>