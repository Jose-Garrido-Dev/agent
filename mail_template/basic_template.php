<?php
$correo  = '<!DOCTYPE html>';
$correo .= '<html>';
$correo .= '<head>';
$correo .= '<meta charset="UTF-8">';
$correo .= '</head>';
$correo .= '<body>';
$correo .= '<table width="100%" border="0" align="left" cellpadding="0" cellspacing="0">';
$correo .= '<tbody>';
$correo .= '<tr>';
if(!empty($body_re) && isset($body_re)){
$correo .=  '<td>'.utf8_encode(base64_decode($body_re)).'</td>';
}else {
$correo .= '<td>' . $body . '</td>';
}
$correo .= '</tr>';
$correo .= '</tbody>';
$correo .= '</table>';
$correo .= '<hr>';
/*if(!empty($correo_adjunto_test) && isset($correo_adjunto_test)){
$correo .= '';

    $correo .= $correo_adjunto_test;
}
if(!empty($email_adjunto_b) && isset($email_adjunto_b)){
$correo .= '';

    $correo .= $email_adjunto_b;
}*/
?>