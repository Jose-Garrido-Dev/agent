<?php


$idemail = $_POST['idemail'];

include("./config_sisma.php");
mysqli_select_db($link, $db_report);

$texto = "SELECT o.id, o.correoid_inb, o.correo_subject, o.correo_date, o.correo_from, o.correo_body, o.qname,o.sitio,o.correo_cc,o.correo_to,a.ruta,s.nombre
                    FROM sismareport.email_answer AS o
                    LEFT JOIN sismareport.email_answer_attach AS a
                    ON o.correoid_inb = a.correoid_inb
                    WHERE i.id = '".$idemail."'
                    ORDER BY i.id DESC";

write_log($texto);
$result = mysqli_query($link, $texto);
$email = mysqli_fetch_array($result);


$email_attach = '';

mysqli_select_db($link, 'sismareport');
$texto = "SELECT ruta 
				  FROM sismareport.email_inbound_attach 
				  WHERE correo_id=".$idemail;

$result = mysqli_query($link, $texto);
while ($fila = mysqli_fetch_array($result)){
    $ruta = $fila["0"];
    $rutacompleta = explode("/", $ruta);
    $cant = count($rutacompleta);
    $pos = strpos($rutacompleta[$cant-1],'-');
    $nombrearchivo = substr($rutacompleta[$cant-1],$pos+1);

    $email_attach = $email_attach.'<a href="file_download.php?id_file='.urlencode($ruta).'&nombre='.urlencode($nombrearchivo).'" target="_blank">'.$nombrearchivo.'</a><br>';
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
$view_email .= '<p class="Estilo4">'.utf8_encode($email['correo_subject']).'</p>';

if(isset($email['correo_cc']) && !empty($email['correo_cc'])){

    $view_email .= '<h5 class="Estilo4">cc: '.$email['correo_cc'].'</h5>';

}
$view_email .= '</div>';
$view_email .= '</div>';
// $view_email .= '<hr>';
$view_email .= '<div class="row">';
$view_email .= '<div class="col-xs-12">';
if(isset($email_attach) && !empty($email_attach)){

    $view_email .= '<span class="Estilo3"><i class="fas fa-paperclip"></i> '. $email_attach.'</span>';

}

$view_email .= '</div>';
$view_email .= '</div>';

$view_email .= '</div>';

$view_email .= '<div class="col-xs-4">';



$view_email .= '<div class="row">';
$view_email .= '<div class="col-xs-12 text-center">';
$view_email .= '<input type="button" class="omega-button" OnClick="encolaCorreo(\''.$idemail.'\',\''.$sitio.'\',\''.$qname.'\')"  value="Pendiente en cola">';
$view_email .= '</div>';
$view_email .= '</div><br>';

$view_email .= '<div class="row">';
$view_email .= '<div class="col-xs-12 text-center">';
$view_email .= '<input type="button" class="omega-button" OnClick="eliminarCorreo('. $idemail.')" value="Eliminar de OMEGA">';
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