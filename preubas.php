<?php
// $email  = '7_INB_VENTAS_RCGUA';
// $domain = strstr($email, '_');
// $domain = substr($domain, 1);
// echo $domain; // mostrará @example.com

// echo "<br>";
// $user = strstr($email, '_', true); // Desde PHP 5.3.0
// echo $user; // mostrará name

$AMIConnect=0;
 require_once('./phpagi-asmanager.php');
 $asm = new AGI_AsteriskManager();
 include("./config_sisma.php");
 if ($asm->connect($ami_host,$ami_user,$ami_secret)) 
 {
	$AMIConnect=1;
    $call = $asm->command('SIP SHOW PEERS');
    
   
	$asm->disconnect();
	$texto = explode("\n",$call['data']);
    // echo json_encode($texto);
    $cant_lineas= count($texto);
    
	for ($i=0;$i<$cant_lineas;$i++)
	{	
	   $linea = $texto[$i];
        // echo $linea. "\n";
	     if (isset($linea_array)) {
			unset($linea_array);
		 }
	   
	   $linea_array= explode(" ",preg_replace('/\s+/', ' ', $linea));
    //    echo $linea_array;
       
	   if (strpos($linea,' OK '))
	   {
	     if (isset($anexo)) {
			unset($anexo);
         }
         
         $anexo = explode("/",$linea_array[0]);
        //   echo json_encode($anexo). "\n";
         $vanexos[] = $anexo[0];
         
		if (!filter_var($linea_array[1], FILTER_VALIDATE_IP) === false) {
            $vip[$anexo[0]] = $linea_array[1];
            
		 }
	   }
    }
    

    foreach ($vanexos as &$anexo_n)
{
        if ($anexo_n == "3200") {
            $anexo_ok = 1;
        } 
 }


}
?>