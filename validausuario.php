<?php
session_name('omegacrm');
session_start();
include './functions/testing.php';
include("./config_sisma.php");

if (isset($_POST['usuario']) and $_POST['usuario']!='') 
	$usuario = $_POST['usuario']; 
else
{	
    echo '10, Debe ingresar su nombre de usuario para iniciar sesión.';
    exit;
}

if (isset($_POST['idagente']) and $_POST['idagente']!='') 
	$idagente = $_POST['idagente'];
else
{	
	echo '1, Debe ingresar su ID de Agente para iniciar sesión.';
    exit;
}


//Revisa si agente existe
$texto = "select site,nombre from agentes where login='".$usuario."' and idagente='".$idagente."'";
$result = mysqli_query($link, $texto);
write_log($texto);
if (mysqli_num_rows($result) > 0)
{
	$fila = mysqli_fetch_assoc($result);
	$sitio = $fila['site'];
	$sNombre = $fila['nombre'];
	write_log("Agente Existe en sitio ".$sitio);
	mysqli_free_result($result); 
}
else
{	
	mysqli_free_result($result); 
	echo '2, Usuario y/o Clave no corresponden.';
    exit;
}
	
// Verifica si el agente debe tener anexo

// Saco las habilidades que posee el agente  
$texto = "select GROUP_CONCAT(DISTINCT CONCAT(sitio,'_',queue_name) ORDER BY queue_name SEPARATOR ',') as queue_name from skillset where membername=".$idagente;
write_log($texto);
$result = mysqli_query($link,$texto);
$fila = mysqli_fetch_assoc($result);
$skillset = $fila['queue_name'];
write_log($skillset);
mysqli_free_result($result);       
   
$texto = "select GROUP_CONCAT(DISTINCT CONCAT(sitio,'*',queue_name) ORDER BY queue_name ASC SEPARATOR ',') as queue_name
from queues2";
write_log($texto);
$result = mysqli_query($link,$texto);
$fila = mysqli_fetch_assoc($result);
$queues = $fila['queue_name'];
write_log($queues);
mysqli_free_result($result);       

	
$colas = explode(",", $queues);
$telefonia=0;
$salida=0;
$cant_colas=0;
$a_inb=0; $a_out=0; $a_email=0; $a_chat=0;$a_ws=0;

foreach ($colas as &$nombre_cola) 
{     
   $info_cola = explode("*", $nombre_cola);	
   $sitio_cola = $info_cola[0];
   $nombre_cola = $info_cola[1];	
   write_log($nombre_cola);
   $texto = "select GROUP_CONCAT(DISTINCT CONCAT(sitio,'_',habilidad) ORDER BY habilidad SEPARATOR ',') as habilidad from queues2 where queue_name='".$nombre_cola."'";  
   write_log($texto);
   $result = mysqli_query($link,$texto);
   $fila = mysqli_fetch_assoc($result);
   $habilidad = $fila['habilidad'];
   write_log($habilidad);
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
			      $a_inb=1; 
				  $colas_hab[$cant_colas][1]= 'voz'; 
				  $colas_hab[$cant_colas][4]= 'inbound'; 
				  break;
		 case "OUT":
			  	  $telefonia=1;
			      $a_out=1; 
				  $colas_hab[$cant_colas][1]= 'voz'; 
				  $colas_hab[$cant_colas][4]= 'outbound'; 
				  break;
		 case "EMA":
			  	  $a_email=1;
				  $colas_hab[$cant_colas][1]= 'ccs'; 
				  $colas_hab[$cant_colas][4]= 'email'; 
				  break;
		 case "CHA":
			  	  $a_chat=1;
				  $colas_hab[$cant_colas][1]= 'ccs'; 
				  $colas_hab[$cant_colas][4]= 'chat'; 
				  break;
		 case "WSP":
			  	  $a_ws=1;
				  $colas_hab[$cant_colas][1]= 'ccs'; 
				  $colas_hab[$cant_colas][4]= 'whatsapp'; 
				  break;				  
      } 
		 	   
	  $texto2 = "select sum(penalty) as penalty from skillset where membername='".$idagente."' and concat(sitio,'_',queue_name) IN ('".implode("','", $v_habil)."')";  
      write_log($texto2);
      $result2 = mysqli_query($link,$texto2);
      $fila2 = mysqli_fetch_assoc($result2);
      $prioridad = $fila2['penalty']; 

	  $colas_hab[$cant_colas][2]= $prioridad; 
	  $colas_hab[$cant_colas][3]= $sitio_cola; 	   
  }// IF tiene las habilidades de la cola
	
} // recorre las colas
mysqli_free_result($result);  	

// debería saber si pertenece a una campaña de outbound 
$texto = "select cmpnid from agent_cpgn where agentid='".$idagente."'";  
write_log($texto);
$result = mysqli_query($link,$texto);
if (mysqli_num_rows($result) > 0) 
{
	write_log('Pertenece a campaña de Outbound Preview');
	$telefonia=1;
	$a_out=1; 	
}

write_log('telefonia:'.$telefonia);
write_log('cant_colas:'.$cant_colas);

// Si telefonia=1 requiere telefono
if ($telefonia==1)
{	
	if (isset($_POST['anexo']) and $_POST['anexo']!='') 
	{	
		$anexo = $_POST['anexo'];
		
		// valido que el anexo pertenezca al mismo sitio
        $texto = "select * from sipfriends where name='".$anexo."' and site='".$sitio."'";
		$result = mysqli_query($link,$texto);
		write_log($texto);
		if (mysqli_num_rows($result) > 0) 
		{
			write_log("Anexo en el mismo sitio que agente");
			$fila=mysqli_fetch_assoc($result);
			$context= $fila['context'];
			mysqli_free_result($result);
			
			// valido que el anexo se encuentre activo
			$AMIConnect=0;
			$anexo_ok = 0;
			require_once('./phpagi-asmanager.php');
			$asm = new AGI_AsteriskManager();
			include("./config_sisma.php");
			if ($asm->connect($ami_host,$ami_user,$ami_secret)) 
			{
				   $AMIConnect=1;
				   $call = $asm->command('SIP SHOW PEERS');
				   $asm->disconnect();
				   $texto = explode("\n",$call['data']);
				   $cant_colas_lineas= count($texto);
				   
				   for ($i=0;$i<$cant_colas_lineas;$i++)
				   {	
					  $linea = $texto[$i];
  					  if (isset($linea_array)) {
						   unset($linea_array);
					  }
					  
					  $linea_array= explode(" ",preg_replace('/\s+/', ' ', $linea));
					  
					   if (strpos($linea,' OK '))
					   {
							if (isset($anexo_)) 
							   unset($anexo_);

							$anexo_ = explode("/",$linea_array[0]);
							$vanexos[] = $anexo_[0];
							if (!filter_var($linea_array[1], FILTER_VALIDATE_IP) === false) 
							   $vip[$anexo_[0]] = $linea_array[1];   
							
					    }
				    }
			}

			foreach ($vanexos as &$anexo_n)
			{
				if ($anexo_n == $anexo)
				{	
					$anexo_ok = 1;
					break;
				}
			}
			
			if ($anexo_ok == 0)
			{	
				write_log('Anexo '.$anexo.' no conectado.');	
				echo '6, El anexo no se encuentra conectado, por favor verifique que se encuentre operativo.';
		        exit;	
			}
				
			// valido que el anexo no se encuentre ocupado
			$texto = "select * from sismareport.login_realtime where interface='SIP/".$anexo."' limit 1";
			write_log($texto);
			$result = mysqli_query($link, $texto);

			if (mysqli_num_rows($result) > 0) 
			{
				$fila=mysqli_fetch_assoc($result);
				if ($fila['idagente'] != $idagente) 
				{
					write_log('Anexo '.$anexo.' ocupado por el agente '.$fila['username']);	
				    echo '5, El anexo se encuentra ocupado.';
		            exit;
				} 
				
				mysqli_free_result($result); 
			} 
			else 
			write_log("Anexo Libre");
		}
		else
		{
		   echo '4, El anexo ingresado no pertenece al sitio del agente.';
		   exit;
		}
	}
	else
	{	
		echo '3, Debe ingresar un anexo para iniciar sesión.';
		exit;
	}
}

// Debe tener prioridad en al menos una cola
if ($cant_colas == 0)
{	 
	write_log('No tiene habilidades en ninguna cola.');	
	echo '9, No se encuentra habilitado para participar en ninguna de las colas de atención. Por favor comuníquese con su Supervisor.';
	exit;			 
}

// veo si el agente está logueado
$ultimosminutos = date("Y-m-d H:i:s",strtotime("-3 minute",strtotime(date("Y-m-d H:i:s"))));

$texto = "select * from sismareport.login_realtime where idagente='".$idagente."' limit 1";
write_log($texto);

$result = mysqli_query($link, $texto);

if (mysqli_num_rows($result) > 0) 
{
	$fila = mysqli_fetch_assoc($result);
	// verifico si esta logueado en el mismo anexo
	if ($fila['interface'] == 'SIP/'.$anexo) 
 	{
		if ($fila['idsesion'] == session_id())
		{  
		   login_agente();
           echo '0, Agente Logueado 1';
	       exit;
		}	
		else
		{
		   if ($fila['pinguser'] >= $ultimosminutos)
		   {	 
			  echo '8, Su usuario se encuentra conectado y registra actividad a las '.$fila['pinguser'].' desde la IP '.$fila['ip'].'. Puede intentar conectarse nuevamente pasados 3 minutos de este último registro.';
	          exit;	   
		   }
		   else
		   {	   
              // Ya pasaron 3 minutos desde su último registro, lo logueo
			  login_agente(); 
			  echo '0, Agente Logueado 2';
	          exit;		   
		   }
		}
  	} 
	else //agente logueado en otro anexo
	{	
           if ($fila['pinguser'] >= $ultimosminutos)
		   {	 
			   echo '7, Su usuario se encuentra conectado11111 con el anexo '.$fila['interface'].' y registra actividad a las '.$fila['pinguser'].'. Comuníquese con su supervisor para desconectar al ejecutivo con problemas.';
			   exit;
		   }
		   else
		   {	   
		       // FUNCION PARA LOGUEAR AL AGENTE
			   login_agente();
               // Ya pasaron 3 minutos desde su último registro, lo logueo
			   echo '0, Agente Logueado 3';
			   exit;		   
		   }	
	}	
} 
else //valido si el id de sesion se encuentra registrado con otros datos
{	
$texto = "select * from sismareport.login_realtime where idsesion='".session_id()."' limit 1";
write_log($texto);
$result = mysqli_query($link, $texto);

	if (mysqli_num_rows($result) > 0) 
	{
		// Deslogueo al agente y lo logueo con la nueva información
		$fila = mysqli_fetch_assoc($result);
		$idreg=$fila['id'];
		// FUNCION PARA LOGUEAR AL AGENTE
		login_agente();
	}
	else
	{	
		// FUNCION PARA LOGUEARLO	
		login_agente();
		echo '0, Agente Logueado 4';
	    exit;	
	}
}
mysqli_free_result($result); 




function login_agente()
{  
	global $usuario, $sNombre, $idagente, $anexo, $sitio, $telefonia,$colas_hab,$context,$cant_colas,$a_inb,$a_out,$a_email,$a_chat,$a_ws; 
	write_log("Login Agente");

	$ip_interface = $_SERVER['REMOTE_ADDR'];	 
	
	// Formato paginas
	$_SESSION["tam_pag"]= "880";

	mysqli_close($link);
	/* 
	include("./config_sisma.php");
	$texto = "call sp_obtieneconfiguracion(".$idreg.")";
	$result = mysqli_query($link, $texto); 
			$row = mysqli_fetch_array($result);
			$_SESSION["fondomenu"]=$row[2];
			$_SESSION["sombramenu"]=$row[3];
			$_SESSION["letramenu"]=$row[4];
			//echo $row[4];
			$_SESSION["titulos"]=$row[5];
			$_SESSION["fila1"]=$row[6];
			$_SESSION["fila2"]=$row[7];
			$_SESSION["letra_fila1"]=$row[8];
			$_SESSION["letra_fila2"]=$row[9];
			$_SESSION["tam_letras_tablas"]=$row[10];	
			$_SESSION["tam_letras_menu"]=$row[10];	
			mysqli_free_result($result); 

			mysqli_close($link);
	 */
	  include("./config_sisma.php");

	  $_SESSION['nombre'] = $sNombre;
  	  $_SESSION['usuario'] = $usuario;
	  $_SESSION['anexo'] = $anexo;
      $_SESSION['idagente'] = $idagente;
	  $_SESSION["authenticated"]= "YES";
	  $_SESSION["idusuario"]= '0';
      $_SESSION["usersismaclient"]= $sitio;
  	  $_SESSION["site"]= $sitio;
  	  $_SESSION["last_access"]= date("Y-n-j H:i:s");  
 	  $_SESSION["context"]= $context;
 	  $_SESSION['ipccs'] = $ip_interface;
	  $_SESSION["telephony"]= $telefonia;
 	  $_SESSION["ccs"]= "";
	  $le_date_last_event=date("Y/m/d G:i:s");

	  // Aquí debería validar la licencia
	
	
	  // cargo el perfil del agente
	  if ($telefonia==1)
	  {	  
		  $_SESSION["voz_inb"]=1; // habilita botón llamar y filtro en la busqueda
		  $_SESSION["voz_out"]=1; //  habilita botón llamar y filtro en la busqueda
	  }
	  else
	  {	  
		  $_SESSION["voz_inb"]=0; // habilita botón llamar y filtro en la busqueda
		  $_SESSION["voz_out"]=0; //  habilita botón llamar y filtro en la busqueda	  
	  }
	
	  if ($a_email == 1)
	  {	  	  
		  $_SESSION["email_inb"]=1;
		  $_SESSION["email_out"]=1;
	  }
	  else
	  {	  	  
		  $_SESSION["email_inb"]=0;
		  $_SESSION["email_out"]=0;
	  }

	  if ($a_chat == 1)
	    $_SESSION["chat_inb"]=1;
	  else	  
	    $_SESSION["chat_inb"]=0;

	  if ($a_ws == 1)
	    $_SESSION["ws_inb"]=1;
	  else	  
	    $_SESSION["ws_inb"]=0;
	
	
	  //$_SESSION["pres_inb"]=1; // De prsencial - hoy no se usa
	  //$_SESSION['reason'] = 0; // eliminar
	  //$_SESSION['reason_nombre'] = "DISPONIBLE"; // eliminar
	  setcookie("idagente", $password);
	  setcookie("anexo", "");	 
	
	if ($cant_colas > 0)
	{	 
		write_log('Califica para '.$cant_colas.' colas');	
		 
		// Por seguridad borro los registros en queue_member, queue_member_table y login_realtime que pertenezcan al agente
		$texto = "delete from ".$db_report.".login_realtime where (idagente='".$idagente."' or idsesion='".session_id()."')";
		write_log($texto);
		mysqli_query($link, $texto);
		
		$texto = "delete from ".$database.".queue_member where membername='".$idagente."'";
		write_log($texto);
		mysqli_query($link, $texto);
		
		$texto = "delete from ".$database.".queue_member_table where membername='".$idagente."'";
		write_log($texto);
		mysqli_query($link, $texto);
		
		// Logueo al agente en login_realtime
        $insert_login = "INSERT INTO ".$db_report.".login_realtime (`fechahora`,`username`,`idagente`,`idsesion`,`pinguser`,`paused`,`fecha_paused`,`ip`,`interface`,`sitio`,`tipo_usuario`,`inb`,`out`,`email`,`chat`,`ws`,`nombre`) VALUES ('".date("Y/m/d G:i:s")."','".$usuario."','".$idagente."','".session_id()."','".date("Y/m/d G:i:s")."', 0,'".date("Y/m/d G:i:s")."','".$ip_interface."','SIP/".$anexo."','".$sitio."',0,'".$a_inb."','".$a_out."','".$a_email."','".$a_chat."','".$a_ws."','".$sNombre."')";
		write_log($insert_login);
		$result2 = mysqli_query($link, $insert_login);
		
		// Logueo al agente en las colas que corresponda
		for ($i=1;$i<=$cant_colas;$i++)
		{
		   if ($colas_hab[$i][1]=='voz')
		   {	   
		       $insert_login = "INSERT INTO ".$database.".queue_member_table (`membername`, `queue_name`, `interface`, `penalty`, `paused`,`state_interface`)
				VALUES ('".$idagente."','".$colas_hab[$i][3]."_".$colas_hab[$i][0]."','SIP/".$anexo."',".$colas_hab[$i][2].", 0,'SIP/".$anexo."')";
				write_log($insert_login);
				$result2 = mysqli_query($link, $insert_login);
		   }
		   else
		   {	   
				$insert_login = "INSERT INTO queue_member (`membername`, `queue_name`, `interface`,`sitio`,`tipo`, `penalty`, `paused`,`last_event`,`date_last_event`,`pinguser`)	VALUES ('".$idagente."','".$colas_hab[$i][0]."','SIP/".$anexo."','".$colas_hab[$i][3]."','".$colas_hab[$i][4]."',".$colas_hab[$i][2].", 0,'0','".date("Y/m/d G:i:s")."',now())";
			    write_log($insert_login);
				$result2 = mysqli_query($link, $insert_login);  		   
		   }
		}
		
		
	}
	mysqli_free_result($result);
	mysqli_free_result($result2); 
	 
	//Busca el último estado en agent_stats, para ver si es Pausa. Si es Pausa, lo Des-Pausa.
	$texto = "SELECT * FROM ".$db_report.".agent_stats WHERE qagent='".$idagente."'	order by agent_stats_id desc limit 1";
	write_log($texto);
	$result = mysqli_query($link, $texto);

	if (mysqli_num_rows($result) > 0) 
	{
		$fila=mysqli_fetch_assoc($result);
		
		if ($fila['qevent']=='10') 
		{
			$insert_unpause = "INSERT INTO ".$db_report.".agent_stats (`uniqueid`, `datetime`, `qagent`, `sitio`, `qevent`, `info1`, `info2`)
			VALUES ('".$fila['uniqueid']."',now(),'".$idagente."','".$fila['sitio']."','11','".$fila['info1']."','".$fila['info2']."')";
			write_log($insert_unpause);
			$result = mysqli_query($link, $insert_unpause);
		}						
	}					
	mysqli_free_result($result);
					
	//Busca el último login en agent_stats, Si existe realiza el Logout.
	$texto = "SELECT * FROM ".$db_report.".agent_stats WHERE qagent='".$idagente."' and qevent='8' order by datetime desc limit 1";
	write_log($texto);
	$result = mysqli_query($link, $texto);
	if (mysqli_num_rows($result) > 0) 
	{
		$fila=mysqli_fetch_assoc($result);
		if ($fila['qevent']=='8') 
		{
			$insert_logout = "INSERT INTO ".$db_report.".agent_stats (`uniqueid`, `datetime`, `qagent`, `sitio`, `qevent`, `info1`)
			VALUES ('".$fila['uniqueid']."',now(),'".$idagente."','".$fila['sitio']."','9','".$fila['info1']."')";
			write_log($insert_logout);
			$result = mysqli_query($link, $insert_logout);
		}
		mysqli_free_result($result);
	} 

	$insert_login = "INSERT INTO ".$db_report.".agent_stats ";
	$insert_login.= " (`uniqueid`, `datetime`,`qagent`, `sitio`, `qevent`, `info1`,`info2`) ";
	$insert_login.= " VALUES ('',now(),'".$idagente."','".$sitio."','8','".$sNombre."','".$ip_interface."')";
	write_log($insert_login);
	$result2 = mysqli_query($link, $insert_login);
	write_log($result2);
	
	//Actualiza estados Check del agente
	write_log("Actualiza Estados Check Agente ".$idagente);
	$update_queue_log="UPDATE `asterisk_log`.`queue_log` SET `sisma_check`='CHECK' WHERE `agent`='".$idagente."' AND `sisma_check`='UNCHECK'";
	$result_borrar = mysqli_query($link, $update_queue_log);
	write_log($update_queue_log);
	write_log($result_borrar);

	require_once('./phpagi-asmanager.php');
	$asm = new AGI_AsteriskManager();
	if ($asm->connect($ami_host,$ami_user,$ami_secret)) {
	$call = $asm->command('QUEUE SHOW');
	$asm->disconnect();
	}	 
}
?>

