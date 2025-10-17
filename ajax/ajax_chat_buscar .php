<?php

include '../user_status.php';
include '../functions/testing.php';
include '../config_sisma_new.php';

$idagente = $_SESSION['idagente'];

write_log(print_r($_POST,true));

$p_cola=$_POST['cola'];
$nombre=$_POST['nombre'];
$p_fechainicio=$_POST['fechainicio'];
$p_fechafin=$_POST['fechafin'];


write_log(print_r($_POST,1));

//ANTIGUO
//~ $email = $_POST['email'];
//~ $customSearch = $_POST['customSearch'];
//~ $search = $_POST['search'];


$page = $_POST['page'];
$rows_view = $_POST['rows_view'];

$chat = array();
$queues = array();

mysqli_select_db($link,$database);
mysqli_set_charset($link,'utf8');

//selecciono colas en las que participa el agente


write_log(print_r($queues,true));

	mysqli_select_db($link,$db_report);

	$texto = "SELECT i.id,i.correo_id,i.correo_uuid,i.correo_subject,i.correo_date,i.correo_from,i.qname,i.sitio,i.correo_cc,i.correo_to,i.state,i.idagente,i.acuse,s.nombre as nombre_sitio, DATE_FORMAT(correo_date,'%d-%c-%Y') AS fecha, DATE_FORMAT(correo_date,'%k:%i') AS hora 
			  FROM sismareport.email_inbound AS i 
			  LEFT JOIN sisma.site AS s 
			  ON i.sitio = s.id 
			  WHERE ";

	

	
	write_log($texto);
	$result = mysqli_query($link,$texto);

	while ($fila = mysqli_fetch_assoc($result)){

		$chat[] = $fila;
		$id_chat[$fila['id']] = 1;

	}
	mysqli_free_result($result);


	write_log($texto);
	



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