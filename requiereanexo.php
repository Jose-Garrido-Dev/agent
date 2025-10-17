<?php
include './functions/testing.php';
include("./config_sisma.php");
session_name('omegacrm');
session_start();

$usuario = mysqli_real_escape_string($link,$_REQUEST['usuario']); 
//$usuario = $_POST['usuario']; 
//$idagente = $_POST['idagente'];
$idagente = mysqli_real_escape_string($link,$_POST['idagente']);
$_SESSION['idagente']=$idagente;

//Revisa si agente existe
$texto = "select * from agentes where login='".$usuario."' and idagente='".$idagente."'";
$result = mysqli_query($link, $texto);
write_log($texto);
write_log('Registros:'.mysqli_num_rows($result));

if (mysqli_num_rows($result) > 0) 
{
	write_log("Agente Existe");
	mysqli_free_result($result); 
  
	// Saco las habilidades que posee el agente  
	$texto = "select GROUP_CONCAT(DISTINCT CONCAT(sitio,'_',queue_name) ORDER BY queue_name SEPARATOR ',') as queue_name from skillset where membername=".$idagente;
	write_log($texto);
	$result = mysqli_query($link,$texto);
	$fila = mysqli_fetch_assoc($result);
	$skillset = $fila['queue_name'];
	write_log('Habilidades del agente:'.$skillset);
	mysqli_free_result($result);       

	$texto = "select GROUP_CONCAT(DISTINCT CONCAT(sitio,'*',queue_name) ORDER BY queue_name ASC SEPARATOR ',') as queue_name
	from queues2";
	write_log($texto);
	$result = mysqli_query($link,$texto);
	$fila = mysqli_fetch_assoc($result);
	$queues = $fila['queue_name'];
	//write_log($queues);
	mysqli_free_result($result);       


	$colas = explode(",", $queues);
	$telefonia=0;
	$cant_colas=0; // Inicializar la variable que se usa en el foreach
	$colas_hab=array(); // Inicializar el array

	foreach ($colas as &$nombre_cola) 
	{  
	   if ($telefonia==0)	
	   { 
		   $info_cola = explode("*", $nombre_cola);	
		   $sitio_cola = $info_cola[0];
		   $nombre_cola = $info_cola[1];	
		   write_log($nombre_cola);
		   $texto = "select GROUP_CONCAT(DISTINCT CONCAT(sitio,'_',habilidad) ORDER BY habilidad SEPARATOR ',') as habilidad from queues2 where queue_name='".$nombre_cola."' AND sitio='".$sitio_cola."'";  
		   write_log($texto);
		   $result_habilidad = mysqli_query($link,$texto); // Usar nombre diferente
		   $fila = mysqli_fetch_assoc($result_habilidad);
		   $habilidad = $fila['habilidad'];
		   //write_log($habilidad);
		   $v_skill = explode(",", $skillset);            
		   $v_habil = explode(",", $habilidad);     

		   if (trim(implode(array_intersect($v_skill, $v_habil))) == trim(implode($v_habil))) 
		   {
			  $cant_colas++; 
			  $colas_hab[$cant_colas][0]= $nombre_cola; 
			  $tipo_cola = trim(substr($nombre_cola,0,3));

			  switch ($tipo_cola) 
			  {
				 case "INB":
						  $telefonia=1;
						  break;
				 case "OUT":
						  $telefonia=1;
						  break;
			  } 

			  $texto2 = "select sum(penalty) as penalty from skillset where membername='".$idagente."' and concat(sitio,'_',queue_name) IN ('".implode("','", $v_habil)."')";  
			  //write_log($texto2);
			  $result2 = mysqli_query($link,$texto2);
			  $fila2 = mysqli_fetch_assoc($result2);
			  $prioridad = $fila2['penalty']; 
			  mysqli_free_result($result2); // Liberar inmediatamente

			  $colas_hab[$cant_colas][2]= $prioridad; 
			  $colas_hab[$cant_colas][3]= $sitio_cola; 	   
	  	}// IF tiene las habilidades de la cola
	   
	   mysqli_free_result($result_habilidad); // Liberar el result del loop
	   } // si telefonia == 0
	   else
            break;		   
	} // recorre las colas

	// si no pertenece a una campaña inb debería saber si pertenece a una campaña de outbound 
	if ($telefonia==0)	
	{
		$texto = "select cmpnid from agent_cpgn where agentid='".$idagente."'";  
		write_log($texto);
		$result = mysqli_query($link,$texto);
		if (mysqli_num_rows($result) > 0) 
		{
			write_log('Pertenece a campaña de Outbound');
			$telefonia=1;
		}
	}
	write_log('telefonia:'.$telefonia);
	write_log('cant_colas:'.$cant_colas);
	
    write_log(print_r($colas_hab,1));
	
	if ($telefonia==1)
	   echo 1; // necesita anexo  	
	else
	   echo 2; // no necesita anexo  	
}
else
{
  write_log("Agente NO Existe");	
  echo 0; // agente no existe en plataforma OMEGA	
}
?>