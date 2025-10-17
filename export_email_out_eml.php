<?php
header('Pragma: public');
header('Expires: Sat, 26 Jul 1997 05:00:00 GMT'); // Date in the past    
header('Last-Modified: ' . gmdate('D, d M Y H:i:s') . ' GMT');
header('Cache-Control: no-store, no-cache, must-revalidate'); // HTTP/1.1
header('Cache-Control: pre-check=0, post-check=0, max-age=0'); // HTTP/1.1
header('Pragma: no-cache');
header('Expires: 0');
header('Content-Transfer-Encoding: none');



header('Content-Type: text/html; charset=UTF-8');

date_default_timezone_set('America/Santiago');

$imgDefault = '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';

/*USE library PHPMailer*/
require 'lib/phpmailer/src/Exception.php';
require 'lib/phpmailer/src/PHPMailer.php';
require 'lib/phpmailer/src/SMTP.php';

use PHPMailer\PHPMailer\Exception;
use PHPMailer\PHPMailer\PHPMailer;

include './user_status.php';
include './functions/testing.php';

include 'config_sisma.php';
mysqli_select_db($link,$db_report) or die ("La base de datos no ha sido encontrada");
mysqli_set_charset($link,"utf8");

set_time_limit(1800);

$id_answer=$_REQUEST['idemail'];

header("content-disposition: attachment;filename=email_".$id_answer."_".date('Ymd').".eml");

write_log("INICIO ID ANSWER = ".$id_answer);

$query = "SELECT a.* , i.correo_uuid FROM sismareport.email_answer a LEFT JOIN sismareport.email_inbound i  ON a.correoid_inb = i.id WHERE a.id='".$id_answer."'";
write_log('OBTENGO EL EMAIL A ENVIAR : '.$query);
$emails = mysqli_query($link,$query);
write_log('emails');
write_log(print_r($emails,1));

while($mail_data = mysqli_fetch_assoc($emails)){

    unset($enviar_para);
    unset($enviar_cc);
    unset($enviar_cco);

    $enviar_para = explode(",", $mail_data['correo_to']);
    $enviar_cc   = explode(",", $mail_data['correo_cc']);
    $enviar_cco  = explode(",", $mail_data['correo_cco']);
    $subject = $mail_data['correo_subject'];
    $sEjecutivo = $mail_data['idagente'];
    $send_tipo = $mail_data['tipo'];
    $id_email_answer = $mail_data['id'];

	$query = "SELECT idagente,nombre FROM ".$database.".agentes where idagente='".$sEjecutivo."'";
	$qagentes = mysqli_query($link,$query);
	while($agentes_data = mysqli_fetch_assoc($qagentes)) {
		$qagente[$agentes_data['idagente']]=$agentes_data['nombre'];
	}
	mysqli_free_result($qagentes);

    mysqli_select_db($link,$database);
    $query = "SELECT login FROM sisma.queue_email WHERE nombre = '".$mail_data["qname"]."'";

    write_log('SELECCIONO DATABASE: '.$database);
    write_log('INFO =>  '.$query);

    $results = mysqli_query($link,$query);
    $row    = mysqli_fetch_assoc($results);

    $email_from = $row['login'];

    write_log('LOGIN'.$email_from);


    mysqli_select_db($link,$db_report);
    unset($adjuntos);

//Si $send_tipo tiene datos, entonces es un correo de envío con metodo nuevo.
//Primero revisa si el ID Email Answer tiene adjuntos, si es un correo con tipos (posibilidad de envio de multiples correos)

	if ($send_tipo!='') {
		$query = "SELECT ruta,nombre FROM sismareport.email_answer_attach WHERE id_email_answer = '".$id_email_answer."' and correoid_inb = '".$mail_data['correoid_inb']."'";
		write_log('LOG => SELECCION ADJUNTOS DEL CORREO: '.$query);
		$result   = mysqli_query($link,$query);

		while ($row = mysqli_fetch_array($result)) {
			$adjuntos[] = $row;
		}
		
	} else {
	//revisar si tiene adjuntos con el método antiguo
		$query = "SELECT ruta,nombre FROM sismareport.email_answer_attach WHERE correoid_inb = '".$mail_data['correoid_inb']."'";
		write_log('LOG => SELECCION ADJUNTOS DEL CORREO: '.$query);
		$result   = mysqli_query($link,$query);

		while ($row = mysqli_fetch_array($result)) {
			$adjuntos[] = $row;
		}
	}

    write_log(print_r($adjuntos,1));

    mysqli_select_db($link,$database);
    /***************************************************************************************/
    // DATOS CUENTA CORREO

    $query = "SELECT * FROM sisma.queue_email WHERE login = '".$email_from."'";
    write_log('LOG => SELECCIONO DATOS DE CUENTA DE CORREO:'.$query);
    $result = mysqli_query($link, $query);
    $row    = mysqli_fetch_array($result);

    $emailNombre        = $row['nombre'];
    $emailCorreo        = $row['correo'];
//    $emailLogin         = $row['login'];
//    $emailPassword      = $row['password'];
    $emailLogin         = '12345';
    $emailPassword      = '12345';

//    $emailDominio       = $row['dominio'];
    $emailDominio       = '192.1.1.2';
    $emailDominioSalida = $row['dominio_salida'];
    $emailDominioSalida = '192.1.1';
    $emailTipo          = $row['tipo'];
    $emailSite          = $row['site'];


    write_log('LOG => CORREO: '.$emailCorreo);

    $datosEmail = explode('/', $emailDominioSalida);

    $emailHostComplete = $datosEmail[0];
    $emailSecurity     = $datosEmail[1];

    $datosHost = explode(':', $emailHostComplete);

    $emailHost = $datosHost[0];
    $emailPort = $datosHost[1];


    write_log('LOG => SMTP HOST: '.$emailHost);
    write_log('LOG => SMTP PORT: '.$emailPort);
    write_log('LOG => SMTP SECURITY: '.$emailSecurity);


    $body = base64_decode($mail_data['correo_body']);
    unset($img_base64);
    //write_log('start_body');
    //write_log($body);
    //write_log('end_body');
    preg_match_all('/<img[^>]+>/i', $body, $img);
    //write_log('conteo');
    //write_log(count($img[0]));

	$j=0;
    for ($i = 0; $i < count($img[0]); $i++) {
		

        preg_match('/src="([^"]+)/i', $img[0][$i], $srt);
        $sec = rand(1, 999);
        //filtro imagenes en base64
        write_log('IMAGEN. i='.$i.' j='.$j);
        write_log($img[0][$i]);

        if (strpos($img[0][$i], 'base64')) {

            write_log('IMAGEN BASE 64');

            $nodata = explode(':', $srt[1]);
            $mime   = explode(';', $nodata[1]);

            $mimetype = $mime[0];
            $base     = explode(',', $mime[1]);
            $encode   = $base[0];
            $code     = $base[1];

            $img_base64['src'][$j]          = $img[0][$i];
            $img_base64['path'][$j]         = $srt[1];
            $img_base64['datafilename'][$j] = $sec.'_imgb64';
            $img_base64['type'][$j]         = $mimetype;
            $img_base64['base64_img'][$j]   = $code;//almaceno imagen convertida a base64
            $img_base64['encoding'][$j]     = $encode;//almaceno el encoding
            $img_base64['alt'][$j]          = $sec.'_imgb64';
            $j++;

        } else if (strpos($srt[1], '&') !== false || strpos($srt[1], '\\') !== false || strpos($srt[1], '?') !== false || strpos($srt[1], 'cid:') !== false) {

            write_log('IMAGEN CON PARAMETROS');
            $img_base64['src'][$j]  = $img[0][$i];
            $img_base64['path'][$j] = $srt[1];
            $j++;


        } else {

            write_log('IMAGEN NORMAL');
            write_log($srt[1]);
			$imageurl                       = $srt[1];
			$img_explode                    = explode('/', $imageurl);
			$img_name                       = $img_explode[count($img_explode)-1];

            if (strpos($imageurl, 'https://') !== false) {

                write_log('IMAGEN ES HTTPS : SE DEJA IGUAL');

                //~ $imginfo = getimagesize($imageurl);
                //~ $getimage = file_get_contents($imageurl);
                //~ $imageData                    = base64_encode($getimage);
                //~ $img_base64['base64_img'][$i] = $imageData;
                //~ $img_base64['type'][$i]       = $imginfo['mime'];
                //~ $img_base64['encoding'][$i] = 'base64';//almaceno el encoding
                //~ $img_base64['width'][$i]    = $imginfo[0];
                //~ $img_base64['height'][$i]   = $imginfo[1];
                //~ $img_base64['alt'][$i]      = $img_name;

            } else if (strpos($imageurl, 'http://') !== false) {

                write_log('IMAGEN ES HTTP : SE DEJA IGUAL');

                //~ $imginfo = getimagesize($imageurl);
                //~ $getimage = file_get_contents($imageurl);
                //~ $imageData                    = base64_encode($getimage);
                //~ $img_base64['base64_img'][$i] = $imageData;
                //~ $img_base64['type'][$i]       = $imginfo['mime'];
                //~ $img_base64['encoding'][$i] = 'base64';//almaceno el encoding
                //~ $img_base64['width'][$i]    = $imginfo[0];
                //~ $img_base64['height'][$i]   = $imginfo[1];
                //~ $img_base64['alt'][$i]      = $img_name;

            } else {

				$img_base64['src'][$j]          = $img[0][$i];
				$img_base64['datafilename'][$j] = $sec.'_'.$img_name;
				$img_base64['path'][$j]         = $srt[1];

                write_log('IMAGEN NO ES WEB');
                if(strpos($imageurl,'../email_attach') !== false){
                    write_log('true');
                    $imageurl = str_replace('../','/',$imageurl);
                    write_log('imageurl despues del cambio '.$imageurl);

                }
                $imagefile = $root_page.$imageurl;//ruta completa de la imagen
                $imginfo = getimagesize($imagefile);


                if (empty($imginfo)) {

                    write_log('NO SE PUDO OBTENER INFORMACION DEL LA IMAGEN');
                    $imageData              = $imgDefault;
                    $img_base64['type'][$j] = 'image/gif';
                    //almaceno el mime type;
                    $img_base64['width'][$j]  = '50';
                    $img_base64['height'][$j] = '50';

                } else {

                    write_log('IMAGEN CON INFORMACION CORRECTA');
                    $getimagefile           = file_get_contents($imagefile);
                    $imageData              = base64_encode($getimagefile);
                    $img_base64['type'][$j] = $imginfo['mime'];
                    //almaceno el mime type;
                    $img_base64['width'][$j]  = $imginfo[0];
                    $img_base64['height'][$j] = $imginfo[1];

                }

                $img_base64['base64_img'][$j] = $imageData;//almaceno imagen convertida a base64
                $img_base64['encoding'][$j]   = 'base64';//almaceno el encoding
                $img_base64['alt'][$j]        = $img_name;
				$j++;

            }

        }
    }
    write_log('IMPRIMO ARRAY DE IMAGENES');
    write_log(print_r($img_base64,1));

    for ($i = 0; $i < count($img_base64['src']); $i++) {

        $busqueda   = $body;
        $srt_path   = $img_base64['path'][$i];
        $str_search = $img_base64['src'][$i];

        if (strpos($srt_path, '&') !== false || strpos($srt_path, '\\') !== false || strpos($srt_path, '?') !== false || strpos($srt_path, 'cid:') !== false) {

            $new_body = str_replace($str_search, $str_search, $busqueda);

        } else {
            $new_body = str_replace($str_search, '<img src="cid:'.$img_base64['datafilename'][$i].'" width="'.$img_base64['width'][$i].'" height="'.$img_base64['height'][$i].'" alt="'.$img_base64['alt'][$i].'"/>', $busqueda);
        }
        $body = $new_body;
    }


    /*instancio la libreria PHPMailer*/
    $mail = new PHPMailer(true);

    try {
        write_log('LOG => INGRESO A ENVIAR EL CORREO');
        //Server settings
        //$mail->SMTPDebug = 2; //Alternative to above constant

        $mail->isSMTP();
        $mail->Host = $emailHost;

        $mail->SMTPAuth = true;
        $mail->Username = $emailLogin;
        $mail->Password = $emailPassword;
        $mail->SMTPSecure = $emailSecurity;
        $mail->Port = $emailPort;
        $mail->AllowEmpty = true;

        write_log('LOG => SET mail->variables');
        //Recipients
        $mail->CharSet = 'UTF-8';
        $mail->ContentType = 'text/html';
        $mail->setFrom($email_from, $emailNombre);

        write_log('ENVIADO A :');
        write_log(print_r($enviar_para,1));


        for ($i = 0; $i < count($enviar_para); $i++) {
            $mail->addAddress($enviar_para[$i]);
        }
        write_log('EMAIL CON CC: ');
        write_log(print_r($enviar_cc,1));

        if (count($enviar_cc)> 0) {
            for ($i = 0; $i < count($enviar_cc); $i++) {
                if($enviar_cc[$i] != '') {
                    $mail->addCC($enviar_cc[$i]);
                }
            }
        }
        write_log('EMAIL CON CCO: ');
        write_log(print_r($enviar_cco,1));
        if (count($enviar_cco) > 0 ) {
            for ($i = 0; $i < count($enviar_cco); $i++) {
                if($enviar_cco[$i] != '') {
                    $mail->addBCC($enviar_cco[$i]);
                }
            }
        }

        //Attachments
        foreach ($adjuntos as $key => $value) {

            write_log('RUTA ADJUNTO ');
            write_log($value['ruta']);
            write_log('NOMBRE ADJUNTO');
            write_log($value['nombre']);

 			if (file_exists ($value['ruta']) && (is_file($value['ruta']))) {
				$mail->addAttachment($value['ruta'], $value['nombre']);
			} else {
				$mail->addAttachment(addslashes($value['ruta']), addslashes($value['nombre']));
			}
        }
        //Content images inside body

        for ($i = 0; $i < count($img_base64['src']); $i++) {
            $srt_path = $img_base64['path'][$i];
            //write_log('proceso imagenes');
            if (strpos($srt_path, '&') !== false || strpos($srt_path, '\\') !== false || strpos($srt_path, '?') !== false || strpos($srt_path, 'cid:') !== false) {

            }
            else {
                $encodedData = $img_base64['base64_img'][$i];
                $decodeData = base64_decode($encodedData);
                $mail->AddStringEmbeddedImage($decodeData, $img_base64['datafilename'][$i], $img_base64['datafilename'][$i], $img_base64['encoding'][$i], $img_base64['type'][$i], 'inline');
            }

        }

        //write_log('BODY DESPUES DE LA FUNCION');
        //write_log($body);

        $mail->Subject = $subject;
        $mail->Body = $body;
		
        $mail->isHTML(true);
        $send = $mail->presend();
        $export_email = $mail->getSentMIMEMessage();

		echo $export_email;

        write_log('STATUS SEND EMAIL');
        write_log($send);


    } catch (Exception $e) {

        write_log('ERROR: '.$mail_data['correoid_inb']);
        write_log($mail->ErrorInfo);

		$errormy=$mail->ErrorInfo;
		$errormy=substr($errormy,0,999);
		$errormy=mysqli_real_escape_string($link,$errormy);
		
    }


} // END WHILE MAIL

write_log("FIN ID ANSWER ".$id_answer);
?>
