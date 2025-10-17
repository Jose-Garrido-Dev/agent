<?php
session_name('omegacrm');
session_start();

include("./user_status.php");
include './functions/testing.php';
include("./config_sisma.php");

$ejecutivo = $_SESSION['nombre'];
$idagente = $_SESSION['idagente'];
$anexo = $_SESSION['anexo'];
write_log('ejecutivo('.$ejecutivo.'),idagente('.$idagente.'),anexo('.$anexo.')');
$database = "sisma";
$db_report ="sismareport";
$tipo_anexo = $_SESSION['tipo_anexo'];

$reason_code = $_REQUEST['sismavar']; //codigo de pausa

write_log('reason_code('.$reason_code.')');
write_log('telefonía('.$_SESSION["telephony"].')');

//~ write_log(print_r($_SESSION,TRUE));

//Busca el ultimo estado en agent_stats
$qevent=0;$sitio='';$info1='';$info2='';
$error['cod'] = 0;
$error['msje'] = "";

$texto = "SELECT * FROM sismareport.agent_stats WHERE qagent='".$idagente."'order by agent_stats_id desc limit 1";
write_log($texto);
$result = mysqli_query($link, $texto);
if (mysqli_num_rows($result) > 0) 
{
	$fila=mysqli_fetch_assoc($result);
	$qevent = $fila['qevent']; 
	$sitio = $fila['sitio'];
	$info1 = $fila['info1'];
	$info2 = $fila['info2'];
}

switch ($qevent) 
{
    case 8:  // login
	case 11: // unpause			
        if ($reason_code == 0) // Ya está login o unpause y quiere ponerse disponible (reason_code=0), lo expulso 
		{	
			$error['cod'] = 1;				
			$error['msje'] = 'Usted ya se encuentra disponible para recibir atenciones.';

			write_log('Respuesta');
			write_log(print_r($error,1));
			header('Content-type: application/json');
			echo json_encode($error,JSON_UNESCAPED_UNICODE|JSON_UNESCAPED_SLASHES);	
			exit(0); 		  
		}
        break;
    case 9: // logout
		$error['cod'] = 1;				
		$error['msje'] = 'Está logout ... reinicie sesión!!';

		write_log('Respuesta');
		write_log(print_r($error,1));
		header('Content-type: application/json');
		echo json_encode($error,JSON_UNESCAPED_UNICODE|JSON_UNESCAPED_SLASHES);	
		exit(); 
        break;
    case 10: //Pausa
		if ($reason_code != 0) // Si está en pausa y se pondrá en pausa nuevamente, lo despauso 
		{
			$insert_unpause = "INSERT INTO sismareport.agent_stats (`uniqueid`, `datetime`, `qagent`, `sitio`, `qevent`, `info1`, `info2`)
			VALUES ('".$fila['uniqueid']."',now(),'".$idagente."','".$sitio."','11','".$info1."','".$info2."')";
			write_log($insert_unpause);
			$result = mysqli_query($link, $insert_unpause);
			$_SESSION['reason'] = 0;
		}
        break;
}


if ($reason_code != '0') // 
{
	$consulta_reason = "SELECT * FROM sisma.notready_reason where id = '".$reason_code."'";
	write_log('consulta_reason:'.$consulta_reason);
	$result_reason = mysqli_query($link, $consulta_reason);
	$fila = mysqli_fetch_array($result_reason);
	write_log($reason_code,1);
	write_log($fila['reason']);
	$name_reason = $fila['reason'];
	write_log('name_reason:'.$name_reason);
	// $_SESSION['reason'] = $name_reason;
}

if ($_SESSION["telephony"]=='1') 
{
	write_log('Tiene Telefonía, trabajo con el AGI');
	require_once('./phpagi-asmanager.php');

	$asm = new AGI_AsteriskManager();
	
	write_log("MANAGER HOST = ".$MANAGER_HOST);

	if ($asm->connect($MANAGER_HOST,$MANAGER_USER,$MANAGER_SECRET)) 
	{
		    write_log('ASM');
		
			if ($reason_code == '0') // LO PONE DISPONIBLE
			{

				write_log('reason_code==0');
                $channel = $tipo_anexo.$anexo;
				write_log('Channel:'.$channel);
				/*
				if ($_SESSION['webrtc']==0)
					$channel = 'SIP/'.$anexo;
				else
					$channel = 'PJSIP/'.$anexo;
				*/
				$call = $asm->send_request('QueuePause',array('Interface'=>$channel,'Paused'=>'false'));
				write_log('Paused->False:'.print_r($call,1));
				
				$family='PAUSECUSTOM/Agent';
				$call = $asm->send_request('DBDel',array('Family'=>$family,'Key'=>$idagente));
				write_log(print_r($call,1));
				if ($call['Response'] != 'Success')
				{	
					$error['cod'] = 1;				
					$error['msje'] = 'Se produjo un error al cambiar el estado del ejecutivo (1/PAUSECUSTOM/AGENT).';

					write_log('Respuesta');
					write_log(print_r($error,1));
					header('Content-type: application/json');
					echo json_encode($error,JSON_UNESCAPED_UNICODE|JSON_UNESCAPED_SLASHES);	
					exit();					
				    //echo '1';
				    //exit();
				}
				
				$call = $asm->command('QUEUE SHOW');
				write_log(print_r($call,1));
				if ($call['Response'] != 'Success')
				{	
					$error['cod'] = 1;				
					$error['msje'] = 'Se produjo un error al cambiar el estado del ejecutivo (1/QUEUESHOW).';

					write_log('Respuesta');
					write_log(print_r($error,1));
					header('Content-type: application/json');
					echo json_encode($error,JSON_UNESCAPED_UNICODE|JSON_UNESCAPED_SLASHES);	
					exit();					
				    //echo '1';
				    //exit();
				}
				$asm->disconnect();	
				
				//$texto="UPDATE sismareport.login_realtime SET paused='0' WHERE idagente='".$idagente."'";
 	            //$result = mysqli_query($link, $texto);
			} 
		    else 
			{
				write_log('reason_code != 0');
				//Deja Disponible Agente
				$channel = $tipo_anexo.$anexo;
				/*
				if ($_SESSION['webrtc']==0)
					$channel = 'SIP/'.$anexo;
				else
					$channel = 'PJSIP/'.$anexo;
				*/
				write_log('Channel:'.$channel);
				$consulta_estado = "SELECT * FROM sisma.queue_member_table where membername = '". $idagente ."' and paused = 1 limit 1";
				write_log('consulta_estado:'.$consulta_estado);
				$result = mysqli_query($link, $consulta_estado);
				$_SESSION['query'] = $consulta_estado; 
				
				$rows = mysqli_num_rows($result);
				write_log('cant:'.$rows);
				
				if ($rows == 1) 
				{
				   $call = $asm->send_request('QueuePause',array('Interface'=>$channel,'Paused'=>'false'));
					write_log('Paused->False:'.print_r($call,1));
				}
				write_log(print_r(array('Interface'=>$channel,'Paused'=>'true','Reason'=>"$name_reason"),TRUE));
				//Luego Asigna Pausa
				$call = $asm->send_request('QueuePause',array('Interface'=>$channel,'Paused'=>'true','Reason'=>"$name_reason"));
				write_log(print_r($call,1));
				if ($call['Response'] != 'Success')
				{	
					$error['cod'] = 1;				
					$error['msje'] = 'Se produjo un error al cambiar el estado del ejecutivo (2/QueuePause).';

					write_log('Respuesta');
					write_log(print_r($error,1));
					header('Content-type: application/json');
					echo json_encode($error,JSON_UNESCAPED_UNICODE|JSON_UNESCAPED_SLASHES);	
					exit();					
				    //echo '1';
				    //exit();
				}
				
				$call = $asm->send_request('GetVar',array('Variable'=>'EPOCH'));
				write_log(print_r($call,1));
				$family='PAUSECUSTOM/Agent';
				// Verificar que el array $call tenga la clave 'Value' antes de usarla
				$epoch_value = isset($call['Value']) ? $call['Value'] : time();
				$val=$reason_code.':'.$epoch_value;
				write_log($val);
				$call = $asm->send_request('DBPut',array('Family'=>$family,'Key'=>$idagente,'Val'=>$val));
				write_log(print_r($call,1));
                write_log('paso 2-a');
				if ($call['Response'] != 'Success')
				{	
					$error['cod'] = 1;				
					$error['msje'] = 'Se produjo un error al cambiar el estado del ejecutivo (2/PAUSECUSTOM/AGENT).';

					write_log('Respuesta');
					write_log(print_r($error,1));
					header('Content-type: application/json');
					echo json_encode($error,JSON_UNESCAPED_UNICODE|JSON_UNESCAPED_SLASHES);	
					exit();					
				    //echo '1';
				    //exit();
				}
				
				//$call = $asm->send_request('QueueLog',array('Queue'=>'NONE','Event'=>'PAUSE','Uniqueid'=>'','Interface'=>$idagente,'Message'=>$reason));
				$call = $asm->command('QUEUE SHOW');
				if ($call['Response'] != 'Success')
				{	
					$error['cod'] = 1;				
					$error['msje'] = 'Se produjo un error al cambiar el estado del ejecutivo (2/QUEUESHOW).';

					write_log('Respuesta');
					write_log(print_r($error,1));
					header('Content-type: application/json');
					echo json_encode($error,JSON_UNESCAPED_UNICODE|JSON_UNESCAPED_SLASHES);	
					exit();					
				    //echo '1';
				    //exit();
				}
				write_log(print_r($call,1));
				$asm->disconnect();
			}

	}
}



if ($reason_code=='0') // LO PONE DISPONIBLE
{	
	$texto="UPDATE sismareport.login_realtime SET paused='0',reason='',fecha_paused=now()  WHERE idagente='".$idagente."'";
	write_log($texto);
 	$result = mysqli_query($link, $texto);	
	
	$texto="UPDATE sisma.queue_member SET paused='0' WHERE membername='".$idagente."'";
	write_log($texto);
	$result = mysqli_query($link, $texto);	

	$insert_unpause = "INSERT INTO sismareport.agent_stats (`uniqueid`, `datetime`, `qagent`, `sitio`, `qevent`, `info1`, `info2`) VALUES ('".$fila['uniqueid']."',now(),'".$idagente."','".$sitio."','11','".$info1."','".$info2."')";
	write_log($insert_unpause);
	$result = mysqli_query($link, $insert_unpause);
	$_SESSION['reason'] = 0;	
}
else
{	
	$texto="UPDATE sismareport.login_realtime SET paused='1',reason=' ".$name_reason." ',fecha_paused=now()  WHERE idagente='".$idagente."'";
	write_log($texto);
    $result = mysqli_query($link, $texto);
	
	$texto="UPDATE sisma.queue_member SET paused='1' WHERE membername='".$idagente."'";
	write_log($texto);		
	$result = mysqli_query($link, $texto);	
	
	// Verificar que $fila tenga la clave 'uniqueid' antes de usarla
	$uniqueid = isset($fila['uniqueid']) ? $fila['uniqueid'] : '';
	$insert_pause = "INSERT INTO sismareport.agent_stats (`uniqueid`, `datetime`, `qagent`, `sitio`, `qevent`, `info1`, `info2`)
	VALUES ('".$uniqueid."',now(),'".$idagente."','".$sitio."','10','".$info1."','".$name_reason."')";
	write_log($insert_pause);
	$result = mysqli_query($link, $insert_pause);
}


write_log('Respuesta');
write_log(print_r($error,1));
header('Content-type: application/json');
echo json_encode($error,JSON_UNESCAPED_UNICODE|JSON_UNESCAPED_SLASHES);	
?>