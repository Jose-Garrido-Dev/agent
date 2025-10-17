<?php

include './user_status.php';
include './functions/testing.php';
include './config_sisma.php';

header('Content-Type: text/html; charset=utf8');
mysqli_set_charset($link,"utf8");

echo '<link href="./css/bootstrap.min.css" rel="stylesheet">';

$idemail  = $_REQUEST['idemail'];
$nombreAgente = $_SESSION['nombre'];
if(isset($_REQUEST['attach']))
{
	$attach  = $_REQUEST['attach'];
	$attach = unserialize($attach);
}

mysqli_select_db($link,$db_report);
//Revisar si tiene una respuesta en Answer
$texto = "Select id,idagente,correo_date,correo_from,correo_to,correo_cc,correo_body from sismareport.email_answer where correoid_inb='".$idemail."' order by correo_date desc limit 1";
$result = mysqli_query($link,$texto);
$cantidad_answer=mysqli_num_rows($result);

if ($cantidad_answer>0) {
	$fila = mysqli_fetch_assoc($result);
	$email_idanswer = $fila['id'];
	$email_date = $fila['correo_date'];
	$email_from = $fila['correo_from'];
	$email_to = $fila['correo_to'];
	$email_cc = $fila['correo_cc'];
	$email_agente = $fila['idagente'];


	$email_body = '<base href="./">';
	$email_body.= '<a href="./export_email_out_eml.php?idemail='.$email_idanswer.'" target="_blank">';
	$email_body.= '<span class="glyphicon glyphicon-download-alt" aria-hidden="true"></span> Descargar<br>';
	$email_body.= '</a>';

	$email_body.='<b>Agente: </b>';
	$email_body.=$email_agente;
	$email_body.='<br>';
	$email_body.='<b>Fecha: </b>';
	$email_body.=$email_date;
	$email_body.='<br>';
	$email_body.='<b>De: </b>'.$email_from;
	$email_body.='<br>';
	$email_body.='<b>Para: </b>'.$email_to;
	$email_body.='<br>';
	$email_body.='<b>Cc: </b>'.$email_cc;
	$email_body.='<br>';
	$email_body_temp = utf8_encode(base64_decode($fila['correo_body']));
	mysqli_free_result($result);

//Reviso si tengo Attach de ese correo
	$texto = "SELECT * from sismareport.email_answer_attach where correoid_inb='".$idemail."' and id_email_answer='".$fila['id']."' ";
	$result = mysqli_query($link,$texto);
	$attach_exits = mysqli_num_rows($result);
	
	if($attach_exits > 0) {
		while ($fila = mysqli_fetch_assoc($result)) {
			$ruta = $fila['ruta'];
			$nombrearchivo = $fila['nombre'];
			$email_body.= '<a href="file_download.php?id_file=' . urlencode($ruta) . '&nombre=' . urlencode($nombrearchivo) . '" target="_blank">' . $nombrearchivo . '</a><br>';
		}
		
	}
	$email_body.='--<br>';
	
	$email_body.= $email_body_temp;
	mysqli_free_result($result);
} else {
// Se obtiene el body del email original
	$texto = "Select correo_body from sismareport.email_inbound where id=".$idemail;
	$result = mysqli_query($link,$texto);
	$fila = mysqli_fetch_assoc($result);
	$email_body_temp = utf8_encode(base64_decode($fila['correo_body']));
	mysqli_free_result($result);
	
	$email_body = '<base href="./">';
	$email_body.= '<a href="./export_email_eml.php?idemail='.$idemail.'" target="_blank">';
	$email_body.= '<span class="glyphicon glyphicon-download-alt" aria-hidden="true"></span> Descargar<br>';
	$email_body.= '</a>';
	$email_body.='--<br>';
	
	$email_body.= $email_body_temp;

}
  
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

echo $email_body;

?>