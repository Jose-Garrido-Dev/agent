<?php
include './user_status.php';
include './functions/testing.php';

header('Content-Type: text/html; charset=utf-8');
$idemail  = $_REQUEST['idemail'];
$attach  = $_REQUEST['attach'];
$attach = unserialize($attach);

include("./config_sisma.php");
mysqli_select_db($link, $db_report);

$texto = "Select correo_body from sismareport.email_answer where id=".$idemail;
write_log($texto);
$result = mysqli_query($link, $texto);
$fila = mysqli_fetch_array($result);

$email_body = $fila["0"];

mysqli_free_result($result);

$matches = explode('<img',$email_body);
$cant = count($matches);
for($i=0;$i<$cant;$i++)
{
    $aux = '<img'.$matches[$i];
    $matches2 = explode('>',$aux);
    if (count($matches2)>0)
    {
        $aux2 = $matches2[0].'>';
        if (strpos($aux2,'src='))
        {
            $imagen = substr($aux2,strpos($aux2,'src='));
            $matches3 = explode(' ',$imagen);
            $pos_cid = strpos($matches3[0],'cid:');
            $pos_a =	strpos($matches3[0],'@');

            if (($pos_cid > 0) and ($pos_a > 0))
            {
                $var = substr($matches3[0],$pos_cid+4,($pos_a-$pos_cid-4));
                if (array_key_exists($var, $attach))
                {
                    $rutaimg = $attach[$var];
                    $rutaimg = substr($rutaimg,4);
                    $origen = $matches2[0].'>';
                    $destino = '<img border=0 width=227 height=62 src="'.$rutaimg.'">';
                    $email_body=str_replace($origen,$destino,$email_body);
                }
            }

        }
    }
}

//file_put_contents('image002.jpg','<img src="cid:ii_1394f490c67b4c32" alt="ImÃ¡genes integradas 1">');
// echo '<img src="image002.jpg">';
echo base64_decode($email_body);


//echo '<textarea name="textarea" id="textarea" cols="90" rows="30">'.$origen.'</textarea>';
?>