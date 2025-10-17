<?php
session_name('omegacrm');
session_start();

include '../user_status.php';
include '../functions/testing.php';
include '../config_sisma.php';

$idagente = $_SESSION['idagente'];

//write_log(print_r($_POST,true));

$p_cola=$_POST['cola'];
$p_tipoemail=$_POST['tipoemail'];
$p_fechainicio=$_POST['fechainicio'];
$p_fechafin=$_POST['fechafin'];
$p_searchde=trim($_POST['searchde']);
$p_searchpara=trim($_POST['searchpara']);
$p_searchcc=trim($_POST['searchcc']);
$p_searchasunto=trim($_POST['searchasunto']);
$p_searchcodcliente=trim($_POST['searchcodcliente']);
$p_searchnnegocio=trim($_POST['searchnnegocio']);

write_log('$POST[] ...');
write_log(print_r($_POST,1));

//ANTIGUO
//~ $email = $_POST['email'];
//~ $customSearch = $_POST['customSearch'];
//~ $search = $_POST['search'];


$page = $_POST['page'];
$rows_view = $_POST['rows_view'];

$emails = array();
$queues = array();

//mysqli_set_charset($link,'utf8');

//selecciono colas en las que participa el agente
if ($p_cola=='TODAS') {
	$texto ="SELECT queue_name,sitio FROM sisma.queue_member WHERE membername = '".$idagente."' AND tipo = 'email'";
	write_log($texto);
	$result = mysqli_query($link,$texto);
	while ($fila = mysqli_fetch_array($result)) {
		$queues[] = $fila;
	}
	mysqli_free_result($result);
	
	$total_queues = count($queues);
} else {
	$queues[]=unserialize(base64_decode($p_cola));
	$total_queues='1';
}

write_log('COLAS A LAS QUE PERTENECE EL AGENTE...');
write_log(print_r($queues,true));

if ($p_tipoemail === 'emailRecive') {

	mysqli_select_db($link,$db_report);

	$texto = "SELECT i.id,i.correo_id,i.correo_uuid,i.correo_subject,i.correo_date,i.correo_from,i.qname,i.sitio,i.correo_cc,i.correo_to,i.state,i.idagente,i.acuse,s.nombre as nombre_sitio, DATE_FORMAT(correo_date,'%d-%c-%Y') AS fecha, DATE_FORMAT(correo_date,'%k:%i') AS hora 
			  FROM sismareport.email_inbound AS i 
			  LEFT JOIN sisma.site AS s 
			  ON i.sitio = s.id 
			  WHERE ";

	if($total_queues <= 1) 
	{
		$texto .= "i.qname = '".$queues[0]['queue_name']."' ";
	} 
	else 
	{
		$texto .= "(";
		$ptr = 0;
		foreach ($queues as $queue){

			$texto .= "i.qname = '".$queue['queue_name']."'";
			$ptr++;

			if($ptr != $total_queues){
				$texto .= " OR ";
			}

		}
		$texto .= ")";
	}

	if ($p_searchde!='') {
		$texto .= " AND i.correo_from LIKE '%".$p_searchde."%' ";
	}
	if ($p_searchasunto!='') {
		$texto .= " AND i.correo_subject LIKE '%".$p_searchasunto."%'";
	}
	if ($p_searchcc!='') {
		$texto .= " AND i.correo_cc LIKE '%".$p_searchcc."%'";
	}
	$texto .= " AND i.correo_date >= '".$p_fechainicio." 00:00:00'";
	$texto .= " AND i.correo_date <= '".$p_fechafin." 23:59:59'";
	$texto .= " ORDER BY i.correo_date DESC LIMIT 500";
	
	write_log('BUSCO CORREOS ...');
	write_log($texto);
	
	$result = mysqli_query($link,$texto);
	while ($fila = mysqli_fetch_array($result))
	{
		$emails[] = $fila;
		$idemails[$fila['id']] = 1;
	}
	mysqli_free_result($result);
    
	write_log('$EMAILS[] ...');
	write_log(print_r($emails,true));
	write_log('$ID_EMAILS[] ...');
	write_log(print_r($idemails,true));

	
	// Adjuntos
	$texto = "SELECT correo_id,count(correo_id) AS cantidad FROM email_inbound_attach ";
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
	write_log('BUSCO ATTACH ...');
	write_log($texto);
	
	if($total_attach > 0) {
		while ($fila = mysqli_fetch_array($result)) {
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

    write_log('$EMAILS- SELECCIONADOS[] ...');
	write_log(print_r($emails,true));
	
	$data_response = pagination($page,$rows_view,$emails);
	header('Content-Type: application/json');

	echo json_encode($data_response);

} elseif ($p_tipoemail === 'emailSend') {

	$texto = "SELECT a.id,a.correoid_inb,a.correo_subject,a.correo_date,a.correo_from,a.qname,a.sitio,a.correo_cc,a.correo_cco,a.correo_to,a.codcliente,a.numnegocio,a.idagente,a.estado,a.intentos,a.error,s.nombre as nombre_sitio, DATE_FORMAT(a.correo_date,'%d-%c-%Y') AS fecha, DATE_FORMAT(a.correo_date,'%k:%i') AS hora 
				  FROM sismareport.email_answer AS a 
				  LEFT JOIN sisma.site AS s 
				  ON a.sitio = s.id 
				  WHERE a.estado = 1 AND ";

	if($total_queues <= 1) {
		$texto .= "a.qname = '".$queues[0]['queue_name']."' ";
	} else {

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
	}

	if ($p_searchpara!='') {
		$texto .= " AND a.correo_to LIKE '%".$p_searchpara."%' ";
	}
	
	if ($p_searchasunto!='') {
		$texto .= " AND a.correo_subject LIKE '%".$p_searchasunto."%'";
	}

	if ($p_searchcc!='') {
		$texto .= " AND (a.correo_cc LIKE '%".$p_searchcc."%' ";
		$texto .= " OR a.correo_cco LIKE '%".$p_searchcc."%') ";
	}

	if ($p_searchcodcliente!='') {
		$texto .= " AND a.correo_subject LIKE '%".$p_searchcodcliente."%'";
	}
	if ($p_searchnnegocio!='') {
		$texto .= " AND a.correo_subject LIKE '%".$p_searchnnegocio."%'";
	}

	$texto .= " AND a.correo_date >= '".$p_fechainicio." 00:00:00'";
	$texto .= " AND a.correo_date <= '".$p_fechafin." 23:59:59'";

	$texto .= " ORDER BY a.correo_date DESC LIMIT 500";

	write_log($texto);
	$result = mysqli_query($link,$texto);

	while ($fila = mysqli_fetch_array($result)){

		$emails[] = $fila;

	}
	mysqli_free_result($result);


	// Adjuntos

	$texto = "SELECT correoid_inb,count(correo_id) AS cantidad FROM email_inbound_attach ";
	$texto.= " WHERE correoid_inb IN (";
	$comma = "";
	foreach ($idemails as $x_idemail => $x_valor) {
		$texto.=$comma."'".$x_idemail."'";
		$comma=",";
	}
	$texto.= ")";
	$texto.= " GROUP BY correoid_inb";

	write_log($texto);
	$result = mysqli_query($link,$texto);
	$total_attach = mysqli_num_rows($result);
	if($total_attach > 0) {
		while ($fila = mysqli_fetch_array($result)) {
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