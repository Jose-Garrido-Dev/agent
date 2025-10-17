<?php
session_name('omegacrm');
session_start();
session_destroy();
session_commit();

session_name('omegacrm');
session_start();

include './functions/testing.php';
include($_SERVER['DOCUMENT_ROOT']."/config_omega.php");
include("./config.php");

//write_log('validausuario2');

if (isset($_POST['usuario']) and $_POST['usuario']!='') 
	//$usuario = $_POST['usuario']; 
	$usuario = mysqli_real_escape_string($link,$_REQUEST['usuario']); 
else
{	
    echo '10, Debe ingresar su nombre de usuario para iniciar sesión.';
    exit;//se lo agregue del 75 agent 2
}

if (isset($_POST['idagente']) and $_POST['idagente']!='') 
	//$idagente = $_POST['idagente'];
    $idagente = mysqli_real_escape_string($link,$_REQUEST['idagente']); 
else
{	
	echo '1, Debe ingresar su ID de Agente para iniciar sesión.';
    exit;
}

$_SESSION['idagente']=$idagente;
$_SESSION['webrtc']=0;

//Revisa si agente existe
$texto = "select site,nombre from agentes where login= binary '".$usuario."' and idagente='".$idagente."'";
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
$ccs=0;
$salida=0;
$cant_colas=0;
$a_inb=0; $a_out=0; $a_email=0; $a_chat=0;$a_ws=0;

foreach ($colas as &$nombre_cola) 
{     
   $info_cola = explode("*", $nombre_cola);	
   $sitio_cola = $info_cola[0];
   $nombre_cola = $info_cola[1];
   write_log('');	
   write_log('Nombre Cola:'.$nombre_cola);
   $texto = "select GROUP_CONCAT(DISTINCT CONCAT(sitio,'_',habilidad) ORDER BY habilidad SEPARATOR ',') as habilidad from queues2 where queue_name='".$nombre_cola."' AND sitio='".$sitio_cola."'";  
   write_log($texto);
   $result = mysqli_query($link,$texto);
   $fila = mysqli_fetch_assoc($result);
   $habilidad = $fila['habilidad'];
   write_log('Habilidad:'.$habilidad);	
   $v_skill = explode(",", $skillset);            
   $v_habil = explode(",", $habilidad);     
	
   if (trim(implode(array_intersect($v_skill, $v_habil))) == trim(implode($v_habil))) 
   {
	  $cant_colas++; 
	  $colas_hab[$cant_colas][0]= $nombre_cola; 
	  $tipo_cola = trim(substr($nombre_cola,0,3));
	  write_log('Tipo Cola:'.$tipo_cola); 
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
			      $ccs=1;
				  $colas_hab[$cant_colas][1]= 'ccs'; 
				  $colas_hab[$cant_colas][4]= 'email'; 
				  break;
		 case "CHA":
			  	  $a_chat=1;
			      $ccs=1;
				  $colas_hab[$cant_colas][1]= 'ccs'; 
				  $colas_hab[$cant_colas][4]= 'chat'; 
				  break;
		 case "WS_":
		 case "WP_":
			  	  $a_ws=1;
			      $ccs=1;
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
	write_log('requiere anexo');
	
	if (isset($_POST['anexo']) and $_POST['anexo']!='') 
	{	
		//$anexo = $_POST['anexo'];
		$anexo = mysqli_real_escape_string($link,$_REQUEST['anexo']); 
		write_log("Anexo:{$anexo}");
		
		// Valido si el anexo es SIP
		write_log('Válido si el anexo es SIP');
		
		//******    ESTO ES SOLO PARA FUSAT CRB  **********************************************************************		
		if ( ($cliente_omega=='FUSAT') && ($sitio == 6) && (strlen($anexo) < 4))
		{	
		   $anexo_ant = $anexo;	
		   $anexo = '2'.$anexo;
		   write_log("Anexo es de CRB >> Coloco prefijo a anexo {$anexo_ant} y queda en {$anexo}");
		}		
		// ************************************************************************************************************


		// valido que el anexo pertenezca al mismo sitio
		$tipo_anexo='';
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
				  if (isset($linea_array)) 
				  {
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
			
			$tipo_anexo='SIP/';
		}
		else
		{
			// VALIDO SI EL ANEXO ES WEB RTC
			write_log('Válido si el anexo es WebRTC o PJSIP'); 	
			$_SESSION['webrtc_anexo_pass'] = ''; $_SESSION['webrtc_anexo_name'] = '';

			// valido que el anexo pertenezca al mismo sitio
			$texto = "select password,sismaname,webrtc,context FROM sisma.ps_auths,sisma.ps_endpoints where ps_auths.id={$anexo} and ps_endpoints.site={$sitio} and ps_auths.id=ps_endpoints.id";
			$result = mysqli_query($link,$texto);
			write_log($texto);
			if (mysqli_num_rows($result) > 0) 
			{
				write_log("Anexo en el mismo sitio que agente");		
				$fila=mysqli_fetch_assoc($result);
				if ($fila['webrtc']=='yes')
				{
				    write_log('El anexo es WebRTC'); 	
					$context = $fila['context'];
					$_SESSION['context'] = $context;
					write_log("context:".$context);
					
				    $_SESSION['webrtc_anexo_pass'] = $fila['password'];
				    $_SESSION['webrtc_anexo_name'] = $fila['sismaname'];

					$texto = "select * from sisma.ps_server where id=1";
					$result = mysqli_query($link,$texto);
					write_log('Query:'.$texto.'/cant='.mysqli_num_rows($result));
					$fila=mysqli_fetch_assoc($result);
					$_SESSION['webrtc_wssServer'] = $fila['wssServer'];
					$_SESSION['webrtc_WebSocketPort'] = $fila['WebSocketPort'];
					$_SESSION['webrtc_ServerPath'] = $fila['ServerPath'];
					$_SESSION['webrtc_SipDomain'] = $fila['SipDomain'];				
					mysqli_free_result($result);	

					write_log('webrtc_wssServer:'.$_SESSION['webrtc_wssServer']);
					write_log('webrtc_WebSocketPort:'.$_SESSION['webrtc_WebSocketPort']);
					write_log('webrtc_ServerPath:'.$_SESSION['webrtc_ServerPath']);
					write_log('webrtc_SipDomain:'.$_SESSION['webrtc_SipDomain']);

					// valido que el anexo NO se encuentre activo
					$texto = "select uri FROM sisma.ps_contacts where endpoint={$anexo}";
					$result = mysqli_query($link,$texto);
					write_log('Query:'.$texto);
					if (mysqli_num_rows($result) <= 0) // ******** ARREGLAR, ES SOLO PARA PROBAR
					{
						write_log('Anexo disponible para ser conectado');	

						//Conecto el anexo WebRTC
						$new_ip=get_client_ip();
						$comando = "sudo ufw insert 1 allow from {$new_ip} to any port {$_SESSION['webrtc_WebSocketPort']}";
						write_log($comando);
						exec($comando, $salida, $codigoSalida);
						write_log(reset($salida));
						if (reset($salida)=='Rule inserted' || reset($salida)=='1' || reset($salida)=='Skipping inserting existing rule')
							write_log('Regla insertada!!!');
						else
							write_log("Error:{$salida}");

						$_SESSION['webrtc']=1;
					}
					else
					{	
						$anexo_uri= $fila['uri'];
						write_log('Anexo '.$anexo.' ocupado por '.$anexo_uri);	
						echo '5, El anexo se encuentra ocupado.';
						exit;
					}
				}	
				else
				{	
					write_log('El anexo es PJSIP');
					
					$context = $fila['context'];
					$_SESSION['context'] = $context;
					write_log("context:".$context);
					// valido que el anexo esté conectado
					$texto = "select * from sisma.ps_contacts where endpoint='".$anexo."' limit 1";
					write_log($texto);
					$result = mysqli_query($link, $texto);

					if (mysqli_num_rows($result) == 0) 
					{
						write_log('Anexo '.$anexo.' no conectado.');	
						echo '6, El anexo no se encuentra conectado, por favor verifique que se encuentre operativo.';
						exit;	
					} 
					else 
						write_log("Anexo PJSIP Conectado!!");					
					
					// valido que no esté ocupado por otro agente
					$texto = "select * from sismareport.login_realtime where interface='PJSIP/".$anexo."' limit 1";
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
					
					$tipo_anexo='PJSIP/';
				}	
				//mysqli_free_result($result);
			}
			else
			{
				write_log('El anexo ingresado no existe en el sitio del agente.');	
				echo '4, El anexo ingresado no existe en el sitio del agente.';
				exit;	
			}			   	
			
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
	write_log('mysqli_num_rows($result) > 0');
	$fila = mysqli_fetch_assoc($result);
	// verifico si esta logueado en el mismo anexo
	if ($fila['interface'] == 'SIP/'.$anexo) //if (($fila['interface'] == 'SIP/'.$anexo) || ($telefonia == 0 && $fila['interface'] == '')) esto lo había hizo JOSE GARRIDO PARA BYPASEAR EL ACCESO SIN ANEXO	 ($telefonia == 0 && $fila['interface'] == '')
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
			   echo '7, Su usuario se encuentra conectado con el anexo '.$fila['interface'].' y registra actividad a las '.$fila['pinguser'].'. Comuníquese con su supervisor para desconectar al ejecutivo con problemas.';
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
		echo '0, Agente Logueado 5';
		exit;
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
	global $usuario, $sNombre, $idagente, $anexo, $sitio,$ccs, $telefonia,$colas_hab,$context,$cant_colas,$a_inb,$a_out,$a_email,$a_chat,$a_ws,$tipo_anexo; 
	write_log("Login Agente");

	$ip_interface = $_SERVER['REMOTE_ADDR'];	 
	
	// Formato paginas
	$_SESSION["tam_pag"]= "880";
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
	  $_SESSION['tipo_anexo'] = $tipo_anexo;
      $_SESSION['idagente'] = $idagente;
	  $_SESSION["authenticated"]= "YES";
	  $_SESSION["idusuario"]= '0';
      $_SESSION["usersismaclient"]= $sitio;
  	  $_SESSION["site"]= $sitio;
  	  $_SESSION["last_access"]= date("Y-n-j H:i:s");  
 	  $_SESSION["context"]= $context;
 	  $_SESSION['ipccs'] = $ip_interface;
	  $_SESSION["telephony"]= $telefonia;
 	  $_SESSION["ccs"]= $ccs;
	write_log('CCS:'.$_SESSION["ccs"]);
	  $le_date_last_event=date("Y/m/d G:i:s");

	  //$a_inb;$a_out;$a_email;$a_chat;$a_ws;
	  $_SESSION["voz_inb"]=$a_inb; // habilita botón llamar y filtro en la busqueda
	  //$_SESSION["peso_motivo"]=1; // PopUp - eliminar
	  $_SESSION["voz_out"]=1; //  habilita botón llamar y filtro en la busqueda
	  $_SESSION["email_inb"]=$a_email;
	  $_SESSION["email_out"]=$a_email;
	  $_SESSION["chat_inb"]=0;
	  $_SESSION["wsp_inb"]=$a_ws; // habilita WhatsApp y filtro en la busqueda
	  //$_SESSION["pres_inb"]=1; // De prsencial - hoy no se usa
	  //$_SESSION['reason'] = 0; // eliminar
	  //$_SESSION['reason_nombre'] = "DISPONIBLE"; // eliminar
	  setcookie("idagente", $idagente);  // Corregido: usar $idagente en lugar de $password indefinida
	  setcookie("anexo", isset($anexo) ? $anexo : "");  // Verificar que anexo existe	 
	  write_log('Email_out='.$_SESSION["email_out"]); 
	  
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
        if ($_SESSION['webrtc']==0)
			$insert_login = "INSERT INTO ".$db_report.".login_realtime (`fechahora`,`username`,`idagente`,`idsesion`,`pinguser`,`paused`,`fecha_paused`,`ip`,`interface`,`sitio`,`tipo_usuario`,`inb`,`out`,`email`,`chat`,`ws`,`nombre`) VALUES ('".date("Y/m/d G:i:s")."','".$usuario."','".$idagente."','".session_id()."','".date("Y/m/d G:i:s")."', 0,'".date("Y/m/d G:i:s")."','".$ip_interface."','".$tipo_anexo.$anexo."','".$sitio."',0,'".$a_inb."','".$a_out."','".$a_email."','".$a_chat."','".$a_ws."','".$sNombre."')";
		else		
			$insert_login = "INSERT INTO ".$db_report.".login_realtime (`fechahora`,`username`,`idagente`,`idsesion`,`pinguser`,`paused`,`fecha_paused`,`ip`,`interface`,`sitio`,`tipo_usuario`,`inb`,`out`,`email`,`chat`,`ws`,`nombre`) VALUES ('".date("Y/m/d G:i:s")."','".$usuario."','".$idagente."','".session_id()."','".date("Y/m/d G:i:s")."', 0,'".date("Y/m/d G:i:s")."','".$ip_interface."','PJSIP/".$anexo."','".$sitio."',0,'".$a_inb."','".$a_out."','".$a_email."','".$a_chat."','".$a_ws."','".$sNombre."')";
		write_log($insert_login);
		$result2 = mysqli_query($link, $insert_login);
		
		// Logueo al agente en las colas que corresponda
		for ($i=1;$i<=$cant_colas;$i++)
		{
		   if ($colas_hab[$i][1]=='voz')
		   {	   
			   
			   if ($_SESSION['webrtc']==0)
		            $insert_login = "INSERT INTO ".$database.".queue_member_table (`membername`, `queue_name`, `interface`, `penalty`, `paused`,`state_interface`) VALUES ('".$idagente."','".$colas_hab[$i][3]."_".$colas_hab[$i][0]."','".$tipo_anexo.$anexo."',".$colas_hab[$i][2].", 0,'".$tipo_anexo.$anexo."')";
			   else
				   $insert_login = "INSERT INTO ".$database.".queue_member_table (`membername`, `queue_name`, `interface`, `penalty`, `paused`,`state_interface`) VALUES ('".$idagente."','".$colas_hab[$i][3]."_".$colas_hab[$i][0]."','PJSIP/".$anexo."',".$colas_hab[$i][2].", 0,'PJSIP/".$anexo."')";
				write_log($insert_login);
				$result2 = mysqli_query($link, $insert_login);
		   }
		   else
		   {	   
			    if ($_SESSION['webrtc']==0)
					$insert_login = "INSERT INTO queue_member (`membername`, `queue_name`, `interface`,`sitio`,`tipo`, `penalty`, `paused`,`last_event`,`date_last_event`,`pinguser`)	VALUES ('".$idagente."','".$colas_hab[$i][0]."','".$tipo_anexo.$anexo."','".$colas_hab[$i][3]."','".$colas_hab[$i][4]."',".$colas_hab[$i][2].", 0,'0','".date("Y/m/d G:i:s")."',now())";
			    else
					$insert_login = "INSERT INTO queue_member (`membername`, `queue_name`, `interface`,`sitio`,`tipo`, `penalty`, `paused`,`last_event`,`date_last_event`,`pinguser`)	VALUES ('".$idagente."','".$colas_hab[$i][0]."','PJSIP/".$anexo."','".$colas_hab[$i][3]."','".$colas_hab[$i][4]."',".$colas_hab[$i][2].", 0,'0','".date("Y/m/d G:i:s")."',now())";
			   
			    write_log($insert_login);
				$result2 = mysqli_query($link, $insert_login);  		   
		   }
		}
		
		
	}
	//mysqli_free_result($result);
	//mysqli_free_result($result2); 
	 
	//Busca el último estado en agent_stats
	$texto = "SELECT * FROM ".$db_report.".agent_stats WHERE qagent='".$idagente."'	order by agent_stats_id desc limit 1";
	write_log($texto);
	$result = mysqli_query($link, $texto);

	if (mysqli_num_rows($result) > 0) 
	{
		$fila=mysqli_fetch_assoc($result);
		
		// QEVENT >> 8=login, 9=logout, 10=pause, 11=Unpause
		switch ($fila['qevent']) 
		{
    	case 8:  //el ultimo evento es un login, inserto un logout
		case 11:  // o es un Unpause		
			$insert_logout = "INSERT INTO ".$db_report.".agent_stats (`uniqueid`, `datetime`, `qagent`, `sitio`, `qevent`, `info1`)
			VALUES ('".$fila['uniqueid']."',now(),'".$idagente."','".$fila['sitio']."','9','".$fila['info1']."')";
			write_log($insert_logout);
			$result = mysqli_query($link, $insert_logout);
        	break;
    	case 10:
			$insert_unpause = "INSERT INTO ".$db_report.".agent_stats (`uniqueid`, `datetime`, `qagent`, `sitio`, `qevent`, `info1`, `info2`)
			VALUES ('".$fila['uniqueid']."',now(),'".$idagente."','".$fila['sitio']."','11','".$fila['info1']."','".$fila['info2']."')";
			write_log($insert_unpause);
			$result = mysqli_query($link, $insert_unpause);
				
			$insert_logout = "INSERT INTO ".$db_report.".agent_stats (`uniqueid`, `datetime`, `qagent`, `sitio`, `qevent`, `info1`)
			VALUES ('".$fila['uniqueid']."',now(),'".$idagente."','".$fila['sitio']."','9','".$fila['info1']."')";
			write_log($insert_logout);
			$result = mysqli_query($link, $insert_logout);				
        	break;
		}
	}					
	//mysqli_free_result($result);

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
	write_log("Pasó por QUEUE SHOW ...");
	// verificamos si el boton de acuse de recibo para el correo debe o no mostrarse y la cantidad maxima de correos pendientes
	$_SESSION["email_acuse"]=0;
	$_SESSION["email_max_pendiente"]=0;
	if ($_SESSION["email_inb"]==1)
	{	
		$texto = "SELECT categoria,valor FROM omega.interacciones where tipo_interaccion=2 and (categoria=3 or categoria=4)";
		write_log($texto);
		$result = mysqli_query($link, $texto);
		write_log('Cantidad='.mysqli_num_rows($result));	
		if (mysqli_num_rows($result) > 0)
		{
			while($fila = mysqli_fetch_array($result))
			{	
			   if ($fila['categoria'] == '3')
			   	  $_SESSION["email_max_pendiente"] = $fila['valor'];	
			   else
				  $_SESSION["email_acuse"] = $fila['valor']; 
			}    
		}
		write_log('email_acuse='.$_SESSION["email_acuse"]);	
		write_log('email_max_pendiente='.$_SESSION["email_max_pendiente"]);	
	}
	//mysqli_free_result($result); 
	
	
	// Si se debe habilitar, verificamos si pasamos los llamados sin motivo a este estado
	$_SESSION["pasar_pendiente"] = '0';
	$texto = "SELECT tipo_interaccion,categoria,valor FROM omega.interacciones where (tipo_interaccion=1 and categoria=6)";
	write_log($texto);
	$result = mysqli_query($link, $texto);
	write_log('Cantidad='.mysqli_num_rows($result));	
	if (mysqli_num_rows($result) > 0)
	{
		while($fila = mysqli_fetch_array($result))
		{			
		   $_SESSION["pasar_pendiente"] = $fila['valor'];
		}    
	}
	//mysqli_free_result($result);
	write_log('Pasar_Pendiente='.$_SESSION["pasar_pendiente"]);
	
	// Verifica integración con ws, tabla cliente por sitio y validacion rut por sitio/grupal
	$_SESSION["pendientes"] = '0'; // verificamos si se debe habilitar la pestaña de pendientes. no por default
	$_SESSION["integracion_ws"] = '0'; //no por default
	$_SESSION["tabla_cliente_sitio"] = '0'; // el 0 significa que es 1 para todos los sitios contactos_0
	$_SESSION["validar_rut_sitio"] = '2'; // el 0 significa que la validacion es para todos, el 1 que es por sitio, 2 des-habilitado
	$_SESSION["popup"] = '0'; //no por default
	$texto = "SELECT categoria,valor FROM omega.interacciones where tipo_interaccion=0";
	write_log($texto);
	$result = mysqli_query($link, $texto);
	write_log('Cantidad='.mysqli_num_rows($result));	
	if (mysqli_num_rows($result) > 0)
	{
		while($fila = mysqli_fetch_array($result))
		{					
			switch ($fila['categoria']) 
			{
				case '7': // mostrar pestaña pendientes
					$_SESSION["pendientes"] = $fila['valor'];
					break;
				case '8':  // esta es la integracion con los ws
					$_SESSION["integracion_ws"] = $fila['valor'];
					break;
				case '9':
					$_SESSION["tabla_cliente_sitio"] = $fila['valor'];
					break;
				case '10':
					$_SESSION["validar_rut_sitio"] = $fila['valor'];
					break;		
				case '11':
					$_SESSION["popup"] = $fila['valor'];
					break;
				case '12':
					$_SESSION["ringing"] = $fila['valor'];
					break;					
			}
		}    
	}
	//mysqli_free_result($result);
	write_log('Pendientes='.$_SESSION["pendientes"]);
	write_log('Integracion con web services = '.$_SESSION["integracion_ws"]);	
	write_log('Tabla Cliente x Sitio = '.$_SESSION["tabla_cliente_sitio"]);
	write_log('Validar RUT x Sitio = '.$_SESSION["validar_rut_sitio"]);
	write_log('PopUp = '.$_SESSION["popup"]);
	write_log('Ringing = '.$_SESSION["ringing"]);
	if ($_SESSION["tabla_cliente_sitio"] == 1)
		$tabla='sismareport.contactos_'.$sitio;
	else
		$tabla='sismareport.contactos_0';
	
	$_SESSION["tabla_cliente"]=$tabla;
	write_log('tabla_cliente = '.$_SESSION["tabla_cliente"]);
	
	$_SESSION["url_info_contacto"]='ajax_obtienecliente.php';
	if ($_SESSION["integracion_ws"] == 1)
	{
        // Saco el nombre del sitio para la carpeta  
		$texto = "select nombre from sisma.site where id=".$sitio;
		write_log($texto);
		$result = mysqli_query($link,$texto);
		$fila = mysqli_fetch_assoc($result);
		$nombre_sitio = strtolower($fila['nombre']);
		write_log("Sitio:{$nombre_sitio}");
		//mysqli_free_result($result);               		
		$_SESSION["url_info_contacto"]='./clientes/'.$nombre_sitio.'/custom_ajax_integracion_ws.php';
		$_SESSION["nombre_sitio"]=$nombre_sitio;
	}
	else
		$_SESSION["url_info_contacto"]='ajax_obtienecliente.php';
	
	write_log('url_info_contacto = '.$_SESSION["url_info_contacto"]);	
	
	// obtener info para mostrar de contactos para interacciones establecidas
	// los campos obligatorios de la tabla contacto son: idcliente, campo1 (nombres), campo2 (Ap Paterno), campo3 (Ap Materno), campo4 (correo), campo5 (Tel FIjo), campo6 (celular)
	$_SESSION['contactos']=array();
	$texto = "show full columns from ".$tabla." where Comment != ''";
	$result = mysqli_query($link, $texto);
	$i=0;
	$select_contactos='';
    while($fila_activos = mysqli_fetch_array($result))
	{ 
		    $field = $fila_activos['Field'];
			$texto = explode(";", $fila_activos['Comment']);  //nombre real campo; req o no requerido; orden
			$nombre_real = $texto[0];		
			$requerido=$texto[1];	
			$orden=$texto[2];	
			if ($orden!=0) //si no tiene orden es porque no hay que mostrarlo
			{
				$prueba[$i]['field']=$field; //nombre actual
			    $prueba[$i]['campo']=$texto[0]; //nombre real
			    $prueba[$i]['requerido']=$texto[1]; //requerido
			    $prueba[$i]['orden']=$texto[2];
				$prueba[$i]['ws']=$texto[3];
				write_log('prueba=['.$i.']='.$field.';'.$texto[0].';'.$texto[1].';'.$texto[2]);
				$select_contactos = $select_contactos.','.$field;
				$i++;
			}
	}
	
	
	$_SESSION['select_contactos'] = substr($select_contactos, 1);
	write_log('Select Contactos:'.$_SESSION['select_contactos']);
	foreach ($prueba as $key => $row) 
	{
          $aux[$key] = $row['orden'];
    }	
	array_multisort($aux, SORT_ASC,$prueba);
	$_SESSION['contactos'] = $prueba;
		
	if ( ($sitio == '6') && ($cliente_omega == 'FUSAT') )
  	   obtiene_comunas_ciudades();
		
	//mysqli_free_result($result); 	
}

function obtiene_comunas_ciudades()
{	
	write_log('obtiene_comunas()');
	
	//CONEXION
	$url_api = 'http://aplicacionesws.clinicarioblanco.cl/Age_Ws_Proveedores_Agenda/ProveedorAgenda.asmx/WM_ObtenerComunas2?';
	$encabezado='';
    $encabezado='Cod_Empresa=10&Cod_Sucursal=1&Cod_ItemSuperior=1&User=76092344&ID_Usuario=76092344-3&Clave=CRBAST22&Acceso_Datos=1'; 
	$url_api = $url_api.$encabezado;
	write_log($url_api);
	
	$ch = curl_init();
	curl_setopt($ch, CURLOPT_URL, $url_api); 
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true); 
	curl_setopt($ch,CURLOPT_TIMEOUT,10);
    curl_setopt($ch, CURLOPT_HEADER, 0); 

	$respuestaws = curl_exec($ch);
	if($errno = curl_errno($ch)) 
	{
		$error_message = curl_strerror($errno);
		write_log("cURL error ({$errno}):\n {$error_message}");
	}
	curl_close($ch);
	
	$respuestaws = html_entity_decode($respuestaws);
	$xml = simplexml_load_string($respuestaws);
	$json  = json_encode($xml);
	$respuestaws = json_decode($json, true);
	//write_log(print_r($respuestaws,true));

	if (($respuestaws['XML']['Error']['Error_Cod']=='0') || ($respuestaws['XML']['Error']['Error_Cod']==0) ) 
	{ //Tiene respuesta
		write_log("Responde WS");
		
		$respuestaws = $respuestaws['XML']['Comunas']['Comuna'];
	    //write_log(print_r($respuestaws,true));
		for($i=0;$i<count($respuestaws);$i++) 
		{
			$comunas[$i]['CODCOMUNA'] = $respuestaws[$i]['CODCOMUNA'];
			$comunas[$i]['DESCCOMUNA'] = $respuestaws[$i]['DESCCOMUNA'];
			$comunas[$i]['CODAREA'] = $respuestaws[$i]['CODAREA'];
		}
	} 
	else 
	{
		$comunas=[];
		write_log("Formato Respuesta no reconocido");
	}
	$_SESSION['comunas'] = $comunas;
	write_log(print_r($comunas,true));
	
	write_log('');
	write_log('');
	write_log('obtiene_ciudades()');
	
	
	// OBTIENE CIUDADES	
	$url_api = 'http://aplicacionesws.clinicarioblanco.cl/Age_Ws_Proveedores_Agenda/ProveedorAgenda.asmx/WM_ObtieneCiudades?';
	$encabezado='';
    $encabezado='Cod_Empresa=10&Cod_Sucursal=1&IP_Cliente=10.10.40.5&Rut=76092344-3&Clave=CRBAST22'; 
	$url_api = $url_api.$encabezado;
	write_log($url_api);
	
	$ch = curl_init();
	curl_setopt($ch, CURLOPT_URL, $url_api); 
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true); 
	curl_setopt($ch,CURLOPT_TIMEOUT,10);
    curl_setopt($ch, CURLOPT_HEADER, 0); 

	$respuestaws = curl_exec($ch);
	if($errno = curl_errno($ch)) 
	{
		$error_message = curl_strerror($errno);
		write_log("cURL error ({$errno}):\n {$error_message}");
	}
	curl_close($ch);
	
	write_log('RECIBE RESPUESTA WS');
	//write_log(print_r($respuestaws,true));
	
	$respuestaws = html_entity_decode($respuestaws);
	$xml = simplexml_load_string($respuestaws);
	$json  = json_encode($xml);
	$respuestaws = json_decode($json, true);
	//write_log(print_r($respuestaws,true));
	
	$ciudades=[];
	if (($respuestaws['XML']['Error']['Error_Cod']=='0') || ($respuestaws['XML']['Error']['Error_Cod']==0) ) 
	{ //Tiene respuesta
		write_log("Responde WS");
		
		$respuestaws = $respuestaws['XML']['ObtieneCiudades']['Datos'];
	    //write_log(print_r($respuestaws,true));
		for($i=0;$i<count($respuestaws);$i++) 
		{
			$ciudades[$i]['CODCIUDAD'] = $respuestaws[$i]['CODCIUDAD'];
			$ciudades[$i]['DESCIUDAD'] = $respuestaws[$i]['DESCIUDAD'];
			$ciudades[$i]['CODAREA'] = $respuestaws[$i]['CODAREA'];
		}
	} 
	else 
	{
		write_log("Formato Respuesta no reconocido");
	}
	$_SESSION['ciudades'] = $ciudades;
	write_log(print_r($ciudades,true));
	return(0);
}


    //Obtiene la IP del cliente
    function get_client_ip() {
        $ipaddress = '';
        if (getenv('HTTP_CLIENT_IP'))
            $ipaddress = getenv('HTTP_CLIENT_IP');
        else if(getenv('HTTP_X_FORWARDED_FOR'))
            $ipaddress = getenv('HTTP_X_FORWARDED_FOR');
        else if(getenv('HTTP_X_FORWARDED'))
            $ipaddress = getenv('HTTP_X_FORWARDED');
        else if(getenv('HTTP_FORWARDED_FOR'))
            $ipaddress = getenv('HTTP_FORWARDED_FOR');
        else if(getenv('HTTP_FORWARDED'))
           $ipaddress = getenv('HTTP_FORWARDED');
        else if(getenv('REMOTE_ADDR'))
            $ipaddress = getenv('REMOTE_ADDR');
        else
            $ipaddress = 'UNKNOWN';
        return $ipaddress;
    }
?>

