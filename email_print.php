<?php

include './user_status.php';
include './functions/testing.php';
include './config_sisma.php';

  header('Content-Type: text/html; charset=utf-8');
  $idemail  = $_REQUEST['idemail'];
  $nombreAgente  = $_REQUEST['ejecutivo'];

  if(isset($_REQUEST['attach']))
  {
      $attach  = $_REQUEST['attach'];
      $attach = unserialize($attach);
  }



  mysqli_select_db($link, $db_report);
  
  $texto = "Select correo_body,correo_from,correo_date,correo_to,correo_cc,correo_subject from email_inbound where id=".$idemail;
  $result = mysqli_query($link, $texto);
  $fila = mysqli_fetch_array($result);
  
  $email_body = utf8_encode(base64_decode($fila["0"])); 
  $correo_from = $fila[1];
  $correo_date = $fila[2];
  $correo_to = $fila[3];
  $correo_cc = $fila[4];
  $correo_subject = $fila[5];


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
  
?>


<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
    <?php header("Content-type: text/html; charset=UTF-8"); ?>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <title>AGENTE OMEGA</title>

  
    <link href="./css/bootstrap.min.css" rel="stylesheet">
    <link href="./css/email_inbox.css" rel="stylesheet">
    <link href="./css/toastr.min.css" rel="stylesheet">
  
</head>
<body>
<br />


<div class="container-fluid">
	<div class="row">
		<div class="col-xs-12">
			<button type="button" onclick="javascript:window.print()" class="btn btn-default btn-sm ">
				<span class="glyphicon glyphicon-print" aria-hidden="true"></span> Imprimir<br></button><br /><br />
			<h3><?php echo $nombreAgente; ?></h3>
		</div>
		
	</div><br />
	<div class="row">
		<div class="col-xs-12">
			
			<b style="margin-right: 70px;">De:</b>	<?php echo $correo_from; ?> <br />
			<b style="margin-right: 50px;">Fecha:</b> <?php echo $correo_date; ?>	<br />
			<b style="margin-right: 60px;">Para:</b> <?php echo $correo_to ?> <br />
			<?php
			if(!empty($correo_cc)){
			echo '<b style="margin-right: 70px;">CC:</b>  '.$correo_cc.'<br>';
			} 
			?> 
			<b style="margin-right: 40px;">Asunto:</b> <?php echo $correo_subject; ?>
		</div>
	</div>
</div>


<hr>


<div class="row" style="margin-left:8px;">
	<div class="col-xs-12">
<?php echo $email_body; ?> 
	</div>
</div>
	<script src="./js/jquery-3.3.1.min.js"></script>
    <script src="./js/bootstrap.min.js"></script>
    <script src="./js/toastr.js"></script>

</body>
</html>
<!--   echo '<input type="button" value="imprimir"  style="float:right;" class="btn btn-info" onclick="javascript:window.print()" ><br>';
 -->  


