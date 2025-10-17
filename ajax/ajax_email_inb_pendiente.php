<?php

include '../user_status.php';
include '../functions/testing.php';
$idemail = $_POST['idemail'];
$idagente = $_SESSION['idagente'];

include("../config_sisma.php");
mysqli_select_db($link,$db_report);
mysqli_set_charset($link,'utf8');

$texto = "SELECT i.id, i.correo_id, i.correo_subject, i.correo_date, i.correo_from, i.correo_body, i.qname,i.id,i.correo_cc,i.correo_to,i.sitio,a.ruta
                  FROM sismareport.email_inbound AS i
                  LEFT JOIN sismareport.email_inbound_attach AS a 
                  ON i.id = a.correo_id
                  WHERE i.id = '".$idemail."'
                  ORDER BY i.id DESC";



$result = mysqli_query($link,$texto);
$email = mysqli_fetch_assoc($result);


$email_attach = array();

mysqli_select_db($link,$db_report);
$texto = "Select ruta from sismareport.email_inbound_attach where correo_id=".$idemail;
$result = mysqli_query($link,$texto);
while ($fila = mysqli_fetch_array($result)){
    $ruta = $fila["0"];
    $rutacompleta = explode("/", $ruta);
    $cant = count($rutacompleta);
    $pos = strpos($rutacompleta[$cant-1],'-');
    $nombrearchivo = substr($rutacompleta[$cant-1],$pos+1);

	$arrStr = explode('?', $nombrearchivo);

	if (isset($arrStr[1]) && in_array($arrStr[1], mb_list_encodings())) {
		write_log(print_r($arrStr,1));

		switch ($arrStr[2]) {

			case 'B': //base64 encoded
				$str = base64_decode($nombrearchivo);
				$str = str_replace("=?".$arrStr[1]."?B?","",$str);
				$str = str_replace("?=","",$str);
				break;
			case 'Q': //quoted printable encoded
				$str = quoted_printable_decode($nombrearchivo);
				$str = str_replace("=?".$arrStr[1]."?Q?","",$str);
				$str = str_replace("?=","",$str);
				break;
		}

		//convert it to UTF-8
		$str = iconv($arrStr[1], 'UTF-8', $str);
		write_log('NOMBRE CONVERTIDO : '.$filename);
		if ($str=='') {
			$characters = '0123456789abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ';
			$charactersLength = strlen($characters);
			$randomString = '';
			for ($i = 0; $i < 10; $i++) {
				$randomString .= $characters[rand(0, $charactersLength - 1)];
			}
			$str=$randomString;
		}
	} else {
		$str=$nombrearchivo;			
	}

    $email_attach[] = '<a href="file_download.php?id_file='.urlencode($ruta).'&nombre='.urlencode($nombrearchivo).'" target="_blank">'.$str.'</a>';
}
mysqli_free_result($result);

function emailDate($param){
    $emaildateinb = explode(" ", $param);
    echo '<span class="Estilo4"><span class="glyphicon glyphicon-calendar" aria-hidden="true"></span> '.$emaildateinb[0].'&nbsp</span>';

}

function emailHour($param){


    $emaildateinb = explode(" ", $param);
    echo '<span class="Estilo4"><span class="glyphicon glyphicon-time" aria-hidden="true"></span> '.$emaildateinb[1].'</span>';
}

$sitio = $email['sitio'];
$qname  = $email['qname'];
$fecha = emailDate($email['correo_date']);
$hora  = emailHour($email['correo_date']);


$view_email = '<div class="row">';
$view_email .= '<div class="col-xs-8">';

$view_email .= '<div class="row">';
$view_email .= '<div class="col-xs-12">'.$fecha.' '.$hora;
$view_email .= '<h3 class="Estilo8">'.$email['correo_from'].'</h3>';
$view_email .= '<p class="Estilo4">'.$email['correo_subject'].'</p>';

if(isset($email['correo_cc']) && !empty($email['correo_cc'])){

    $view_email .= '<h5 class="Estilo4">cc: '.$email['correo_cc'].'</h5>';

}
$view_email .= '</div>';
$view_email .= '</div>';

$view_email .= '<div class="row">';
$view_email .= '<div class="col-xs-12">';
if(isset($email_attach) && !empty($email_attach)){
    foreach($email_attach as $key => $value) {
        $view_email .= '<span class="Estilo3"><i class="fa fa-paperclip"></i> '. $value.'</span><br>';
    }


}

$view_email .= '</div>';
$view_email .= '</div>';

$view_email .= '</div>';

$view_email .= '<div class="col-xs-4">';

$view_email .= '<div class="row">';
$view_email .= '<div class="col-xs-12 text-center">';
$view_email .= '<input type="button" class="omega-button" OnClick="respondeCorreo('.$idemail.','.$idagente.','.$sitio.',\''.$qname.'\',\'RESPONDER\')" value="Responder">';
$view_email .= '</div>';
$view_email .= '</div><br>';

$view_email .= '<div class="row">';
$view_email .= '<div class="col-xs-12 text-center">';
$view_email .= '<input type="button" class="omega-button" OnClick="respondeCorreo('.$idemail.','.$idagente.','.$sitio.',\''.$qname.'\',\'FINALIZAR\')" value="Responder y Finalizar">';
$view_email .= '</div>';
$view_email .= '</div><br>';

$view_email .= '<div class="row">';
$view_email .= '<div class="col-xs-12 text-center">';
$view_email .= '<input type="button" class="omega-button" OnClick="devolverColaCorreo('.$idemail.','.$idagente.','.$sitio.',\''.$qname.'\')" value="Devolver a la cola">';
$view_email .= '</div>';
$view_email .= '</div><br>';



$view_email .= '</div>';

$view_email .= '</div></br>';
$view_email .= '<div class="row">';
$view_email .= '<div class="col-xs-12">';
$view_email .= '<div class="embed-responsive embed-responsive-4by3">';
$view_email .= '<iframe class="embed-responsive-item omega-well" src="./email_body.php?idemail='.$idemail.'"></iframe>';
$view_email .= '</div>';
$view_email .= '</div>';
$view_email .= '</div>';

echo $view_email;

?>