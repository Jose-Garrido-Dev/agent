<?php

include '../functions/testing.php';
$idemail = $_POST['idemail'];

include("../config_sisma.php");
mysqli_set_charset($link,"utf8");

// mysqli_select_db($link,$db_report);



$texto = "SELECT id, correo_id,correo_subject,correo_date,correo_from,correo_body,qname,id,correo_cc,correo_to,sitio,DATE_FORMAT(correo_date,'%d-%c-%Y') AS fecha, DATE_FORMAT(correo_date,'%k:%i:%s') AS hora
                  FROM sismareport.email_inbound          
                  WHERE id = '".$idemail."' LIMIT 1";

$result = mysqli_query($link,$texto);
$email = mysqli_fetch_assoc($result);
mysqli_free_result($result);


$texto = "SELECT ruta FROM sismareport.email_inbound_attach WHERE correo_id=".$idemail;
write_log($texto);
$result = mysqli_query($link,$texto);
$attach_exits = mysqli_num_rows($result);

if($attach_exits > 0) {

    while ($fila = mysqli_fetch_array($result)) {
        $ruta = $fila["0"];
        $rutacompleta = explode("/", $ruta);
        $cant = count($rutacompleta);
        $pos = strpos($rutacompleta[$cant - 1], '-');
        $nombrearchivo = substr($rutacompleta[$cant - 1], $pos + 1);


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
                

        $email_attach[] = '<a href="file_download.php?id_file=' . urlencode($ruta) . '&nombre=' . urlencode($nombrearchivo) . '" target="_blank"  style="color:#fff;">' . $str . '</a>';
    }

    write_log(print_r($email_attach,1));
}
mysqli_free_result($result);


$sitio = $email['sitio'];
$qname  = $email['qname'];


//Revisa Motivos de Eliminar Correo
$texto = "SELECT * FROM sisma.email_motivos WHERE site='".$sitio."' and type='ELIMINADO'";
write_log($texto);
$result = mysqli_query($link,$texto);
$existemotivo='0';
while ($fila = mysqli_fetch_array($result)) {
	$motivos[]=$fila['motivo'];
	$existemotivo='1';
}

mysqli_free_result($result);


$view_email = '<div class="row" id="eliminarcorreo">';

$view_email .= '<div class="col-xs-8">';
$view_email .= '<div class="row">';
$view_email .= '<div class="col-xs-12">';
$view_email .= '<span class="Estilo4">';
$view_email .= '<span class="glyphicon glyphicon-calendar " aria-hidden="true"></span> '.$email["fecha"].'&nbsp';
$view_email .= '<span class="glyphicon glyphicon-time Estilo4" aria-hidden="true"></span> '.$email["hora"];
$view_email .= '</span>';
$view_email .= '<h3 class="Estilo8">'.$email['correo_from'].'</h3>';
$view_email .= '<p class="Estilo4">'.stringLargeNormalize($email['correo_subject']).'</p>';

if(isset($email['correo_cc']) && !empty($email['correo_cc'])){

    $view_email .= '<h5 class="Estilo4">cc: '.$email['correo_cc'].'</h5>';

}
$view_email .= '</div>';
$view_email .= '</div>';
// $view_email .= '<hr>';
$view_email .= '<div class="row">';
$view_email .= '<div class="col-xs-12">';
if(isset($email_attach)){
    foreach($email_attach as $attach){
        $view_email .= '<div class="row"><div class="col-xs-12" style="margin-bottom:7px;"><span class="label label-warning Estilo3"><i class="fa fa-paperclip"></i> '. $attach.'</span></div></div>';
    }
}

$view_email .= '</div>';
$view_email .= '</div>';


$view_email .= '</div>';

$view_email .= '<div class="col-xs-4">';



$view_email .= '<div class="row">';
$view_email .= '<div class="col-xs-12 text-center">';
$view_email .= '<input type="button" class="omega-button" OnClick="encolaCorreo(\''.$idemail.'\',\''.$sitio.'\',\''.$qname.'\')"  value="Trabajar en OMEGA">';
$view_email .= '</div>';
$view_email .= '</div><br>';

$view_email .= '<div class="row">';
$view_email .= '<div class="col-xs-12 text-center">';
//$view_email .= '<input type="button" class="omega-button" OnClick="eliminarCorreo('. $idemail.')" value="Eliminar de OMEGA">';
$view_email .= '<input type="button" class="omega-button" OnClick="mostraropciones(\''. $idemail.'\',\''.$existemotivo.'\')" value="Eliminar de OMEGA">';
$view_email .= '</div>';
$view_email .= '</div><br>';


$view_email   .= '<div class="row">';
$view_email   .=  '<div class="col-xs-12 text-right ">';
$view_email   .=    '<button type="button" id="print" class="btn btn-default btn-sm" OnClick="imprimirCorreo('.$idemail.')">';
$view_email   .=    '<span class="glyphicon glyphicon-print" aria-hidden="true"></span> Imprimir<br>';
$view_email   .=    '</button>';
$view_email   .=  '</div>';
$view_email   .= '</div><br>';

$view_email .= '</div>';

$view_email .= '</div>';


















if ($existemotivo=='1') {
	$view_email .= '<div class="row" id="motivoeliminarcorreo" hidden="true" >';
	$view_email .= '<div class="col-xs-12 text-center">';

	$view_email .= '<h3 class="Estilo8">SELECCIONAR EL MOTIVO DE LA ELIMINACI&Oacute;N</h3>';
	$view_email .= '<br>';

	foreach ($motivos as $x_pos => $x_nombre) {
		$view_email .= '<div class="row">';
		//$view_email .= '<input type="button" class="omega-button" OnClick="eliminarCorreo('. $idemail.')" value="Eliminar de OMEGA">';
		$view_email .= '<input type="button" class="omega-button" OnClick="eliminarCorreo(\''. $idemail.'\',\''. $x_nombre.'\')" value="'.$x_nombre.'">';
		$view_email .= '</div><br>';
	}
	$view_email .= '</div>';
	$view_email .= '</div>';
}


$view_email .= '<div class="row">';
$view_email .= '<div class="col-xs-12">';
$view_email .= '';
$view_email .= '</div>';
$view_email .= '</div>';
$view_email .= '<div class="row">';
$view_email .= '<div class="col-xs-12">';
$view_email .= '<div class="embed-responsive embed-responsive-4by3">';
$view_email .= '<iframe class="embed-responsive-item omega-well" src="./email_body.php?idemail='.$idemail.'"></iframe>';
$view_email .= '</div>';
$view_email .= '</div>';
$view_email .= '</div>';

echo $view_email;

?>