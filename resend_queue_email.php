<?PHP

include './user_status.php';
include './functions/testing.php';

/*USE library PHPMailer*/
require 'lib/phpmailer/src/Exception.php';
require 'lib/phpmailer/src/PHPMailer.php';
require 'lib/phpmailer/src/SMTP.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

/*Almaceno las variables recibidas*/
$idemail    = isset($_REQUEST['idemail']) ? $_REQUEST['idemail']:NULL;
$qname      = isset($_REQUEST['queue']) ? $_REQUEST['queue']:NULL;
$sitio      = isset($_REQUEST['site']) ? $_REQUEST['site']:NULL;
$idagente   = isset($_REQUEST['idagente']) ? $_REQUEST['idagente']:NULL;
$email_from = isset($_REQUEST['email_to']) ? $_REQUEST['email_to']:NULL;
$send_to    = isset($_REQUEST['para']) ? $_REQUEST['para']:NULL;

$subject    = isset($_REQUEST['asunto']) ? trim($_REQUEST['asunto']):NULL;

$cco        = isset($_REQUEST['cco']) ? $_REQUEST['cco']:NULL;
$cc         = isset($_REQUEST['cc']) ? $_REQUEST['cc']:NULL;
$body       = isset($_POST['body']) ? $body=$_POST['body']:NULL;
$email_adjunto       = isset($_POST['email_adjunto']) ? $email_adjunto=$_POST['email_adjunto']:NULL;
$body_re = isset($_POST['body_re']) ? $body_re = $_POST['body_re'] : null;



$enviar_para = explode(",", $send_to);
$enviar_cc =   explode(",", $cc);
$enviar_cco =  explode(",", $cco);



$sEjecutivo = $_SESSION['nombre'];
$fecha              = date("Y-m-d H:i:s");
$fecha_directorio   = date('Ymd');


 include("./config_sisma.php");

         /*Email From*/
        mysqli_select_db($link, 'sisma');
        $query = "SELECT login FROM sisma.queue_email WHERE nombre = '".$qname."'";
        write_log('INFO =>  '.$query);
        $result = mysqli_query($link, $query);
        $row = mysqli_fetch_assoc($result);
        $email_from = $row['login'];
        mysqli_free_result($result);

/*Almaceno archivos adjuntos en un array*/
/******************************************************************************/
include("config_sisma.php");
mysqli_select_db($link, $db_report);
/*****************************************************************************/
$texto="SELECT ruta,nombre 
             FROM sismareport.email_answer_attach 
             WHERE correoid_inb=".$idemail;

$result = mysqli_query($link, $texto);
$adjuntos = array();
while($fila = mysqli_fetch_array($result)){
    $adjuntos[] = $fila;
}
mysqli_free_result($result);
/***************************************************************************************/
mysqli_select_db($link, $database);
/***************************************************************************************/
// DATOS CUENTA CORREO

$texto = "SELECT * FROM sisma.queue_email WHERE login = '".$email_from."'";
write_log($texto);
$result = mysqli_query($link, $texto);
$row = mysqli_fetch_array($result);
mysqli_free_result();
$emailNombre = $row['nombre'];
$emailCorreo = $row['correo'];
$emailLogin =  $row['login'];
$emailPassword = $row['password'];
$emailDominio = $row['dominio'];
$emailDominioSalida = $row['dominio_salida'];
$emailTipo = $row['tipo'];
$emailSite = $row['site'];



$datosEmail = explode('/',$emailDominioSalida);

$emailHost = $datosEmail[0];
$emailPort = $datosEmail[1];
$emailSecurity = $datosEmail[2];

/***************************************************************************/

/*Almaceno body original*/
$body_db = $body;
/*selecciono las imagenes y las almacenos en un array*/
preg_match_all('/<img[^>]+>/i',$body,$img);
$img_base64 = array();

/*separo el contenido de la imagen (nombre,extension,tipo,style..) y lo almaceno en un array*/
for($i=0;$i<count($img[0]);$i++){

    $sec = rand(1,999);
    preg_match('/data-filename="([^"]+)"/i', $img[0][$i], $datafile);
    $datafilename = explode('.',$datafile[1]);
    $img_base64['name'][$i] =  $datafilename[0];
    $img_base64['datafilename'][$i] = $datafilename[0].'_'.$sec;

    preg_match('/src="([^"]+)/i', $img[0][$i], $srt);

    $base = str_ireplace('src="', '',$srt[0]);
    $new_base = explode(",", $base);


    $img_base64['dataimage'][$i] = $new_base[0];

    $type = substr($img_base64['dataimage'][$i],5,9);
    $encoding = substr($img_base64['dataimage'][$i],-6,6);

    $img_base64['type'][$i] = $type;
    $img_base64['encoding'][$i] = $encoding;

    $img_base64['base64'][$i] = $new_base[1];

    preg_match('/style="([^"]+)"/i', $img[0][$i], $style);

    $img_base64['style'][$i] = $style[1];
    $img_size = explode(':',$style[1]);
    $img_size = explode('px',$img_size[1]);
    $img_size = $img_size[0];
    $img_base64['img_size'][$i] = $img_size;


}

/*reemplazo en el body la "img src=" por cid*/
for($i=0;$i<count($img[0]);$i++){

    $busqueda = $body;
    $str_search = $img[0][$i];
    $new_body = str_replace($str_search, '<img src="cid:'.$img_base64['datafilename'][$i].'" width="'.$img_base64['img_size'][$i].'" alt=""/>', $busqueda);
    $body = $new_body;

}


/*instancio la libreria PHPMailer*/
$mail = new PHPMailer(true);

try {
    //Server settings
    // $mail->SMTPDebug = 2; //Alternative to above constant
    $mail->isSMTP();
    $mail->Host = $emailHost;
    $mail->SMTPAuth = true;
    $mail->Username = $emailLogin;
    $mail->Password = $emailPassword;
    $mail->SMTPSecure = $emailSecurity;
    $mail->Port = $emailPort;

    //Recipients
    $mail->CharSet = 'UTF-8';
    $mail->setFrom($email_from , $emailNombre);

    for($i=0;$i<count($enviar_para);$i++) {
        $mail->addAddress($enviar_para[$i]);
    }

    if(!empty($cc)){
        for($i=0;$i<count($enviar_cc);$i++) {
            $mail->addCC($enviar_cc[$i]);
        }
    }
    if(!empty($cco)) {
        for($i=0;$i<count($enviar_cco);$i++) {
            $mail->addBCC($enviar_cco[$i]);
        }
    }


    //Attachments
    foreach ($adjuntos as $key => $value) {
        $mail->addAttachment($value['ruta'],$value['nombre']);
    }
    //Content images inside body

    for($i=0;$i<count($img[0]);$i++){

        $encodedData = $img_base64['base64'][$i];
        $decodeData = base64_decode($encodedData);

        $mail->AddStringEmbeddedImage($decodeData,  $img_base64['datafilename'][$i], $img_base64['datafilename'][$i], $img_base64['encoding'][$i], $img_base64['type'][$i]);
    }

    //Content signature
    $mail->isHTML(true);


    $mail->Subject = $subject;
    /*agrego archivo con el template html del correo*/
    include 'mail_template/basic_template.php';
    /*almaceno correo en HTML*/
    $mail->Body    = $correo;
    /*almaceno correo en Texto Plano*/
    $mail->AltBody = $body;
    /*Envio Correo*/
    $mail->send();

    mysqli_select_db($link, $db_report);
    $texto = "SELECT correo_uuid,correo_subject,correo_date,correo_from,correo_to FROM sismareport.email_inbound WHERE id = $idemail LIMIT 1";
    $result = mysqli_query($link,$texto);
    $correo = mysqli_fetch_array($result);
    mysqli_free_result($result);




    $correo_uuid = $correo['correo_uuid'];

    $correo_subject = $correo['correo_subject'];
    $correo_date = $correo['correo_date'];
    $correo_from = $correo['correo_from'];
    $correo_to = $correo['correo_to'];



    $texto = "SELECT * FROM sismareport.queue_stats WHERE info1 = '".$correo_uuid."' AND qevent = '1' AND info6 = '0'";

    $result = mysqli_query($link, $texto);
    $qdata  = mysqli_fetch_array($result);
    mysqli_free_result($result);


    $uniqueid = $qdata['uniqueid'];
    $fecha = date("Y-m-d H:i:s");
    $tipo = $qdata['tipo'];
    $correo_uuid = $qdata[info1];
    $queue_stats_id = $qdata['queue_stats_id'];

    $tiempoespera = strtotime('now') - strtotime($qdata['datetime']);
    $tiempoesperatotal = $tiempoespera+$qdata['info3'];


    $texto = "INSERT INTO sismareport.queue_stats (uniqueid,datetime,qname,qagent,sitio,tipo,qevent,info1,info2,info3,info4,info6) 
        values ('".$uniqueid."',now(),'".$qname."','".$idagente."','".$sitio."','".$tipo."','8','".$correo_uuid."','".$tiempoespera."','".$tiempoesperatotal."','','1')";
    $result = mysqli_query($link, $texto);
write_log($texto);
    mysqli_close($link);

    header('Location: ./email_inb.php');

} catch (Exception $e) {

    echo 'El Mensaje no ha podido ser enviado. Error : ', $mail->ErrorInfo;
}


?>