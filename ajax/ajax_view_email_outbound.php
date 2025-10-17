<?php

include '../user_status.php';
include '../functions/testing.php';

$idemail = $_POST['idemail'];
write_log($idemail);

include("../config_sisma.php");
mysqli_set_charset($link,"utf8");

mysqli_select_db($link,$db_report);

$texto = "SELECT id, correoid_inb,correo_subject,correo_date,correo_from,correo_body,qname,sitio,correo_cc,correo_to,DATE_FORMAT(correo_date,'%d-%c-%Y') AS fecha, DATE_FORMAT(correo_date,'%k:%i:%s') AS hora
                  FROM sismareport.email_answer          
                  WHERE id = '".$idemail."' LIMIT 1";

$result = mysqli_query($link,$texto);
$email = mysqli_fetch_assoc($result);
mysqli_free_result($result);


$texto = "SELECT ruta,nombre FROM sismareport.email_answer_attach WHERE id_email_answer='".$idemail."' and correoid_inb='".$email['correoid_inb']."'";
write_log($texto);
$result = mysqli_query($link,$texto);
$attach_exits = mysqli_num_rows($result);

if($attach_exits > 0) {

    while ($fila = mysqli_fetch_assoc($result)) {
        $ruta = $fila['ruta'];
        $nombrearchivo = $fila['nombre'];
        $email_attach[] = '<a href="file_download.php?id_file=' . urlencode($ruta) . '&nombre=' . urlencode($nombrearchivo) . '" target="_blank"  style="color:#fff;">' . $nombrearchivo . '</a>';
    }

    write_log(print_r($email_attach,1));
}
mysqli_free_result($result);


$sitio = $email['sitio'];
$qname  = $email['qname'];


$view_email = '<div class="row">';
$view_email .= '<div class="col-xs-8">';
$view_email .= '<div class="row">';
$view_email .= '<div class="col-xs-12">';
$view_email .= '<span class="Estilo4">';
$view_email .= '<i class="fa fa-calendar" aria-hidden="true"></i> '.$email["fecha"].'&nbsp';
$view_email .= '<i class="fa fa-clock-o" aria-hidden="true"></i> '.$email["hora"];
$view_email .= '</span>';
$view_email .= '<h3 class="Estilo4">De:'.$email['correo_from'].'</h3>';
$view_email .= '<h3 class="Estilo8">Para:'.$email['correo_to'].'</h3>';
$view_email .= '<h3 class="Estilo4">Cc:'.$email['correo_cc'].'</h3>';
$view_email .= '<p class="Estilo4">'.$email['correo_subject'].'</p>';

if (isset($email['correo_cc']) && !empty($email['correo_cc'])) {
	$view_email .= '<h5 class="Estilo4">cc: '.$email['correo_cc'].'</h5>';
}
$view_email .= '</div>';
$view_email .= '</div>';
// $view_email .= '<hr>';
$view_email .= '<div class="row">';
$view_email .= '<div class="col-xs-12">';
if(isset($email_attach)){
    foreach($email_attach as $attach){
        $view_email .= ' <span class="label label-warning Estilo3"><i class="fa fa-paperclip"></i> '. $attach.'</span> ';
    }
}

$view_email .= '</div>';
$view_email .= '</div>';
$view_email .= '</div>';
$view_email .= '<div class="col-xs-4">';
$view_email .= '<div class="row">';
$view_email .= '<div class="col-xs-12 text-center">';
//$view_email .= '<input type="button" class="omega-button" onclick="reenviarOut('.$idemail.')" value="Reenviar">';
$view_email .= '<a href="#" class="btn btn-default" role="button" onclick="window.open(\'email_outbound.php?idemail='.$idemail.'&inb=out\',\'_blank\');">Reenviar</a>';
$view_email .= '</div>';
$view_email .= '</div><br>';
$view_email .= '</div><br>';
$view_email .= '</div>';
$view_email .= '</div></br>';
$view_email .= '<div class="row">';
$view_email .= '<div class="col-xs-12">';
$view_email .= '<div class="embed-responsive embed-responsive-4by3">';
$view_email .= '<iframe class="embed-responsive-item omega-well" src="./email_body_out.php?idemail='.$idemail.'"></iframe>';
$view_email .= '</div>';
$view_email .= '</div>';
$view_email .= '</div>';
$view_email .= '<form method="post"  enctype="multipart/form-data" class="form-horizontal">';
$view_email .= '<div class="modal fade" id="myModal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">';
$view_email .= '<div class="modal-dialog" role="document">';
$view_email .= '<div class="modal-content">';
$view_email .= '<div class="modal-header">';
$view_email .= '<button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>';

$view_email .= '<h4 class="modal-title" id="myModalLabel">Reenvio de Correo</h4>';
$view_email .= '</div>';
$view_email .= '<div class="modal-body">';
$view_email .= '<input name="idemail" type="hidden" id="idemail" value="'.$idemail.'" />';
$view_email .= '<input name="email_to" type="hidden" id="email_to" value="'.$email['correo_to'].'" class="form-control" />';
$view_email .= '<input name="asunto" type="hidden" id="asunto" value="RE: '.utf8_encode($email['correo_subject']).'" />';
$view_email .= '<input name="queue" type="hidden" id="queue" value="'.$email['qname'].'" />';
$view_email .= '<input name="site" type="hidden" id="site" value="'.$email['sitio'].'" />';
$view_email .= '<input name="idagente" type="hidden" id="idagente" value="'.$idagente.'" />';
$view_email .= '<input name="body_re" type="hidden" id="body_re" value="'.$email['correo_body'].'" />';

$view_email .= '<div class="form-group">';
$view_email .= '<div class="col-sm-12">';
$view_email .= '<div class="input-group">';
$view_email .= '<span class="input-group-addon" id="basic-addon1"><b>Para</b></span>';
$view_email .= '<input type="email" value="" class="form-control" id="para" name="para" aria-describedby="basic-addon1">';
$view_email .= '<span class="input-group-btn">';
$view_email .= '<button class="btn btn-secondary " type="button" data-toggle="modal" data-target="#modalParaEmail"><b>+</b></button>';
$view_email .= '</span>';
$view_email .= '</div>';
$view_email .= '</div>';
$view_email .= '</div>';

$view_email .= '<div class="form-group">';
$view_email .= '<div class="col-sm-12">';
$view_email .= '<div class="input-group">';
$view_email .= ' <span class="input-group-addon" id="basic-addon1"><b>Cc</b> &nbsp;&nbsp;</span>';

$view_email .= '<input type="email" class="form-control" value="" id="cc" name="cc" aria-describedby="basic-addon1">';
$view_email .= '<span class="input-group-btn">';
$view_email .= '<button class="btn btn-secondary " type="button" data-toggle="modal" data-target="#modalCcEmail"><b>+</b></button>';
$view_email .= '</span>';
$view_email .= '</div>';
$view_email .= '</div>';
$view_email .= '</div>';

$view_email .= '<div class="form-group">';
$view_email .= '<div class="col-sm-12">';
$view_email .= '<div class="input-group">';
$view_email .= '<span class="input-group-addon" id="basic-addon1"><b>Cco</b>&nbsp;</span> ';

$view_email .= '<input type="email" class="form-control" value="" id="cco" name="cco" aria-describedby="basic-addon1">';
$view_email .= '<span class="input-group-btn">';
$view_email .= '<button class="btn btn-secondary " type="button" data-toggle="modal" data-target="#modalCcoEmail"><b>+</b></button>';
$view_email .= '</span>';
$view_email .= '</div>';
$view_email .= '</div>';
$view_email .= '</div>';

$view_email .= '</div>';
$view_email .= '<div class="modal-footer">';
$view_email .= '<button type="button" class="btn btn-default" data-dismiss="modal">Cerrar</button>';
$view_email .= '<button type="submit"  formaction="send_email.php" class="btn btn-primary">Reenviar</button>';
$view_email .= '</div>';
$view_email .= '</div>';
$view_email .= '</div>';
$view_email .= '</div>';
$view_email .= '</form>';

echo $view_email;

?>