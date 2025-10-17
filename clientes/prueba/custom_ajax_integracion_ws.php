<?php
session_name('omegacrm');
session_start();

$sitio = $_POST['sitio'];
$idCliente = $_POST['idcliente'];
$opc = $_POST['opc'];

include("../../config_sisma.php");
include '../../functions/testing.php';

write_log('********** AJAX_OBTIENECLIENTE_WS *********************************************');
write_log('Sitio='.$sitio.'/idCliente='.$idCliente.'/opc='.$opc);

switch ($sitio) 
{
    case 4: // fusat
		write_log('HCF');
		if ($opc=='1') // obtener info del paciente
			$salida = valida_paciente_HCF($idCliente,'HCF');
		else
			$salida = actualiza_paciente_HCF($idCliente,'HCF');
        break;
	//default:
	//	exit();
}

write_log(print_r($salida,1));

header('Content-type: application/json');
echo json_encode($salida);
mysqli_close($link);

function valida_paciente_HCF($id_cliente,$clinica)
{	
	include("../../config_sisma.php");
	write_log('valida_paciente_HCF('.$id_cliente.','.$clinica.')');
	
	//DATOS PACIENTE
	//$qs_url='http://api.fusat.cl/DatosPaciente?rutPac=8560568-2&clinica=HCF';
	$qs_url='http://api.fusat.cl/DatosPaciente?rutPac='.$id_cliente.'&clinica='.$clinica;
	write_log($qs_url);
	$qs_token = '846F245FAE8B6F8233D52922E4F5EC2E';

	$ch = curl_init($qs_url);
	
	curl_setopt($ch,CURLOPT_RETURNTRANSFER,true);
	curl_setopt($ch,CURLOPT_TIMEOUT,60);
	curl_setopt($ch,CURLOPT_HTTPHEADER,array("accept: application/json","key: ".$qs_token));
	
	$respuesta = curl_exec($ch);
	write_log(print_r($respuesta,1));
	$json_resp=json_decode($respuesta,true);
	write_log('Ficha:'.$json_resp['ficha']);
	if($errno = curl_errno($ch)) {
		$error_message = curl_strerror($errno);
		write_log("cURL error ({$errno}):\n {$error_message}");
	}
	curl_close($ch);
	
	if (array_key_exists('ficha', $json_resp)) 	//paciente existe
	{	
		// HAGO EL INSERT O UPDATE EN LA BD OMEGA CONTACTOS
		$query = "INSERT INTO sismareport.contactos_4 ";
		$query .= " (`idcliente`,`idagente`,`campo1`,`campo2`,`campo3`,`campo4`,`campo5`,`campo6`,`campo7`,`campo8`,`campo9`,";
		$query .= "`campo10`,`campo11`,`campo12`,`campo13`,`campo14`,`campo15`,`campo16`,`campo17`)"; 
		$query .= " VALUES ('{$id_cliente}','0','{$json_resp['nombre']}','{$json_resp['apellido_paterno']}',"; 
		$query .= " '{$json_resp['apellido_materno']}','{$json_resp['correo_1']}','{$json_resp['fono_1']}',"; 
		$query .= " '{$json_resp['movil_1']}','{$json_resp['direccion']}','{$json_resp['ficha']}','{$json_resp['fecha_nacimiento']}',"; 
		$query .= " '{$json_resp['sexo']}','{$json_resp['prevision']}','{$json_resp['fono_2']}','{$json_resp['movil_2']}',"; 
		$query .= " '{$json_resp['movil_3']}','{$json_resp['correo_2']}','{$json_resp['es_capitado']}','{$json_resp['clinica']}') ";
		$query .= " ON DUPLICATE KEY UPDATE ";
		$query .= " campo1='{$json_resp['nombre']}',campo2='{$json_resp['apellido_paterno']}',campo3='{$json_resp['apellido_materno']}', ";
		$query .= " campo4='{$json_resp['correo_1']}',campo5='{$json_resp['fono_1']}',campo6='{$json_resp['movil_1']}', ";
		$query .= " campo7='{$json_resp['direccion']}',campo8='{$json_resp['ficha']}',campo9='{$json_resp['fecha_nacimiento']}', ";
		$query .= " campo10='{$json_resp['sexo']}',campo11='{$json_resp['prevision']}',campo12='{$json_resp['fono_2']}', ";
		$query .= " campo13='{$json_resp['movil_2']}',campo14='{$json_resp['movil_3']}',campo15='{$json_resp['correo_2']}', ";
		$query .= " campo16='{$json_resp['es_capitado']}',campo17='{$json_resp['clinica']}'";
		
		write_log($query);
		$result = mysqli_query($link, $query);	
		mysqli_free_result($result); 
		
		// ARMO LA TABLA DE RESPUESTA CON LOS DATOS
		$NombreCliente = '';
		$NombreCliente = $json_resp['nombre'].' '.$json_resp['apellido_paterno'].' '.$json_resp['apellido_materno'];
		$resp['cant']=1;
		$resp['texto']='<table class="table Estilo3">
		  <thead>
			<tr>
			  <th scope="col">#</th>
			  <th scope="col">Nombre</th>
			  <th scope="col">Apellido Paterno</th>
			  <th scope="col">Apellido Materno</th>
			  <th scope="col"></th>
			</tr>
		  </thead>
		  <tbody>
			<tr>
			  <th scope="row">1</th>
			  <td>'.$json_resp['nombre'].'</td>
			  <td>'.$json_resp['apellido_paterno'].'</td>
			  <td>'.$json_resp['apellido_materno'].'</td>
			  <td><button style="float:right;" type="button" onclick="cambiar_cliente('."'".$NombreCliente."','".$id_cliente."'".')" class="button2">&nbsp;USAR&nbsp;</button></td>
			</tr>
			<tbody>	
		  </table>';
	}
	else
	{	
		$resp['cant']=0;	
	}

	return($resp);
}

function actualiza_paciente_HCF($id_cliente,$clinica)
{   
	$cadena_ws='';
	
	foreach ($_SESSION['contactos'] as $v1=>$v2) 
	{
	      $nombre=$v2['field'];
          $$nombre=$_POST[$nombre];
		
		  if ($v2['ws']=='rutPac')
			 $$nombre = str_pad($$nombre, 10, "0", STR_PAD_LEFT);
		  
		  if ($$nombre == '')
			  $$nombre = ' ';
		  $cadena_ws=$cadena_ws."&".$v2['ws']."=".urlencode($$nombre); 
	}
	
	$cadena_ws=substr($cadena_ws,1);
	//$cadena_ws=urlencode($cadena_ws);
	write_log($cadena_ws);
	//ficha=72930503&rutPac=08560568-2&nombre=EVELIS MARIA&apellido_paterno=SOTO&apellido_materno=SOTO&fecha_nacimiento=20/07/1961&direccion=X&sexo=F&prevision=FONASA&fono_1=1&fono_2=97223146&movil_1=97223146&movil_2=1&movil_3=1&correo_1=1&correo_2=1&es_capitado=NO CAPITADO&clinica=HCF
	
	$qs_url='http://api.fusat.cl/DatosPaciente?'.$cadena_ws;
	write_log($qs_url);	
	
	$qs_token = '846F245FAE8B6F8233D52922E4F5EC2E';

	$ch = curl_init($qs_url);
	
	curl_setopt($ch,CURLOPT_RETURNTRANSFER,true);
	curl_setopt($ch,CURLOPT_TIMEOUT,60);
	curl_setopt($ch, CURLOPT_CUSTOMREQUEST, 'PUT');
	curl_setopt($ch,CURLOPT_HTTPHEADER,array("accept: application/json","key: ".$qs_token));

	$respuesta = curl_exec($ch);
    write_log(print_r($respuesta,true));
	
	if($errno = curl_errno($ch)) {
		$error_message = curl_strerror($errno);
		write_log("cURL error ({$errno}):\n {$error_message}");
	}

	curl_close($ch);

	$json_resp = json_decode($respuesta,true);
	if (array_key_exists('success', $json_resp)) 
	{
		$enviar['estado']='1';
	}
	else
	{	
		$enviar['estado']='0';
		$enviar['texto']=$json_resp['error'];
	}

	return($enviar);
}
?>