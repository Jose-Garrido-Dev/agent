<?php
include './functions/testing.php';
include("./config_sisma.php");
session_name('omegacrm');
session_start();

if ($_SESSION["telephony"]=="1" or $_SESSION["ccs"]=="1") {
	header("Location:./detalle_nuevo.php");
} else {
 
	$agent_login=0;
	$agente_existe=0;
	$back_to_login=1;
	$login_telephony=0; //Login en Telefonia
	$login_ccs_rs=1; //Login en Redes Sociales
	$sinprioridad=1; //Sin prioridad en las colas


	$_SESSION["voz_inb"]=1;
	$_SESSION["peso_motivo"]=1;
	$_SESSION["voz_out"]=1;
	
	$_SESSION["email_inb"]=1;
	
	$_SESSION["email_out"]=1;
	
	$_SESSION["chat_inb"]=1;
	
	$_SESSION["pres_inb"]=1;
	$_SESSION['reason'] = 0;
	$_SESSION['reason_nombre'] = "DISPONIBLE";

	$ip_interface = $_SERVER['REMOTE_ADDR'];

	if (isset($_POST['usuario']) and $_POST['usuario']!='') {
		$usuario = $_POST['usuario']; 
	} else {
		$back_to_login=2;
	}

	if (isset($_POST['idagente']) and $_POST['idagente']!='') {
		$password = $_POST['idagente'];
	} else {
		$back_to_login=2;
	}

	if (isset($_POST['anexo']) and $_POST['anexo']!='') {
		$anexo = $_POST['anexo'];
		$login_telephony=1;
	}

	$fecha = date("d-m-y H:i:s");
	$fecha7dias = date( "Y-m-d", strtotime( "-7 days", strtotime( $fecha ) ) );

	if ($back_to_login==2) {
		// echo '<script>';
		// $alert='Debe ingresar todos los parametros. ';
		// echo 'alert("'.$alert.'");';
		// // echo 'window.location.replace("./index.php");';
		// echo '</script>';
		// write_log("Faltan Parametros");

		echo 2;

	} else {

		//Revisa si agente existe
		$texto = "select * from agentes where login='".$usuario."' and idagente='".$password."'";

		$result = mysqli_query($link, $texto);
		write_log($texto);

		if (mysqli_num_rows($result) > 0) {
			write_log("Agente Existe");
			$agente_existe=1;

			$consulta_user = "SELECT event FROM sismareport.login_pauses WHERE (event = 'LOGIN' or event = 'LOGOUT') and agentid = '". $password ."' order by id DESC LIMIT 1";
			$result_estado = mysqli_query($link, $consulta_user);
			$fila_estado = mysqli_fetch_array($result_estado);

			write_log($fila_estado['event']);



			while($fila=mysqli_fetch_assoc($result)) {
				
				$sNombre = $fila['nombre'];
				$idreg =  $fila['id'];
				$idagente = $fila['idagente'];
				$site = $fila['site'];
			}  
			mysqli_free_result($result); 

		} else {
			// echo '<script>';
			// echo 'alert("Usuario y/o Clave no corresponden");';
			// // echo 'window.location.replace("./index.php");';
			// echo '</script>';
			echo 1;
			write_log("Usuario y Clave No Corresponden");
		}

		if ($login_telephony==1 and $agente_existe==1) {

			//Revisa si anexo pertenece al mismo sitio que el agente
			$texto = "select * from sipfriends where name='".$anexo."' and site='".$site."'";

			$result = mysqli_query($link,$texto);
			write_log($texto);
			if (mysqli_num_rows($result) > 0) {
				write_log("Anexo en el mismo sitio que agente");
				$fila=mysqli_fetch_assoc($result);
				$context= $fila['context'];

				//Revisar si anexo tiene otro agente ingresado
				$texto = "select * from sisma.queue_member_table where interface='SIP/".$anexo."' limit 1";
				write_log($texto);
				$result = mysqli_query($link, $texto);

				if (mysqli_num_rows($result) > 0) {
					$fila=mysqli_fetch_assoc($result);
					if ($fila['membername'] != $idagente) {
						// echo '<script>';
						// echo 'alert("Anexo '.$anexo.' ocupado por el agente '.$fila['membername'].'");';
						// // echo 'window.location.replace("./index.php");';
						// echo '</script>';

						echo 3;
						write_log('Anexo '.$anexo.' ocupado por el agente '.$fila['membername']);
						
					} else {
						write_log("Agente ya se encuentra Login en el anexo");
						$agent_login=1;
						$back_to_login=0;
					}
					mysqli_free_result($result); 

				} else {
					write_log("Anexo Libre");

					//Anexo no se encuentra con Agente. Revisa si Agente se encuentra Login en otro Anexo.
					$texto = "select * from sisma.queue_member_table where membername='".$idagente."' limit 1";
					write_log($texto);
					$result = mysqli_query($link,$texto);

					if (mysqli_num_rows($result) > 0) {
						$fila=mysqli_fetch_assoc($result);
						// echo '<script>';
						// echo 'alert("Agente '.$idagente.' Se encuentra Registrado en Otro Anexo");';
						// // echo 'window.location.replace("./index.php");';
						// echo '</script>';
						// write_log('Agente '.$idagente.' Registrado en anexo '.$fila['interface']);}
						echo 4;
					} else {
						//Agente y Anexo se encuentran disponibles para Login
						$back_to_login=0;
						write_log("Anexo y Agente Libres");
						
					}
				} 

			} else {
				// echo '<script>';
				// echo 'alert("Anexo No Corresponde");';
				// // echo 'window.location.replace("./index.php");';
				// echo '</script>';
				// write_log("Anexo y Agente no corresponden al mismo Sitio");
				echo 5;
			}
		}

	//Revisa si el agente existe, si está preparado para login de anexo y si pasó las pruebas de login de anexo ($back_to_login),
	//O si no tiene anexo, pero el agente existe, entonces revisa login de ccs
		if (($agente_existe==1 and $back_to_login==0 and $login_telephony==1) or ($agente_existe==1 and $login_telephony==0)) {
			
			//Revisa si Agente se encuentra Login
			$ultimosminutos = date("Y-m-d H:i:s",strtotime("-3 minute",strtotime(date("Y-m-d H:i:s"))));
			
			$texto = "select * from queue_member 
			where membername='".$idagente."'
			limit 1";
			
			write_log($texto);
			$result = mysqli_query($link, $texto);

			if (mysqli_num_rows($result) > 0) {
				$fila=mysqli_fetch_assoc($result);
				mysqli_free_result($result);
				$agente_interface=$fila['interface'];
				write_log('Agente '.$idagente.' Registrado en IP '.$fila['interface']);

				//Revisa si agente ha actualizado en los ultimos 3 minutos
				$texto = "select * from queue_member 
				where membername='".$idagente."'
				and pinguser>='".$ultimosminutos."'
				limit 1";

				write_log($texto);
				$result = mysqli_query($link, $texto);

				if (mysqli_num_rows($result) > 0) {
					$fila=mysqli_fetch_assoc($result);
					mysqli_free_result($result);
					// echo '<script>';
					// $alert='Agente ya ingresado en la IP '.$agente_interface.' . Debe esperar al menos 3 minutos para volver a ingresar';
					// echo 'alert("'.$alert.'");';
					// // echo 'window.location.replace("./index.php");';
					// echo '</script>';
					echo 6;
					write_log('Agente '.$idagente.' Registrado en IP '.$fila['interface']);
					write_log('Agente '.$idagente.' Ultima Actualizacion '.$fila['pinguser']);
					$back_to_login=1;

				} else {
					write_log('Agente '.$idagente.' Supera 3 minutos desde ultima actualizacion. Se procede a realizar Login');
					$back_to_login=0;
					write_log('Agente '.$idagente.' Se elimina de queue_stats y de queue_member');

					$delete_login = "DELETE FROM queue_member WHERE `membername`='".$idagente."' ";
					
					write_log($delete_login);
					$result = mysqli_query($link, $delete_login);

					//Busca el último estado en agent_stats, para ver si es Pausa. Si es Pausa, lo Des-Pausa.
					$texto = "SELECT * FROM ".$db_report.".agent_stats 
					WHERE qagent='".$idagente."'
					order by agent_stats_id desc
					limit 1";

					write_log($texto);
					$result = mysqli_query($link, $texto);

					if (mysqli_num_rows($result) > 0) {
						$fila=mysqli_fetch_assoc($result);
						
						if ($fila['qevent']=='10') {
							$insert_unpause = "INSERT INTO ".$db_report.".agent_stats (`uniqueid`, `datetime`, `qagent`, `sitio`, `qevent`, `info1`, `info2`)
							VALUES ('".$fila['uniqueid']."',now(),'".$idagente."','".$fila['sitio']."','11','".$fila['info1']."','".$fila['info2']."')";
							write_log($insert_unpause);
							$result = mysqli_query($link, $insert_unpause);
						}
						
					}
					
					mysqli_free_result($result);
					
					//Busca el último login en agent_stats, Si existe realiza el Logout.
					$texto = "SELECT * FROM ".$db_report.".agent_stats 
					WHERE qagent='".$idagente."'
					and qevent='8'
					order by datetime desc
					limit 1";

					write_log($texto);
					$result = mysqli_query($link, $texto);

					if (mysqli_num_rows($result) > 0) {
						$fila=mysqli_fetch_assoc($result);
						
						if ($fila['qevent']=='8') {
							$insert_logout = "INSERT INTO ".$db_report.".agent_stats (`uniqueid`, `datetime`, `qagent`, `sitio`, `qevent`, `info1`)
							VALUES ('".$fila['uniqueid']."',now(),'".$idagente."','".$fila['sitio']."','9','".$fila['info1']."')";
							write_log($insert_logout);
							$result = mysqli_query($link, $insert_logout);
						}
						mysqli_free_result($result);
					}
					


				}

			} else {
				//Agente se encuentran disponibles para Login CCS
				$back_to_login=0;
				write_log("Agente Libre para CCS");
			}
			
		}

	//Revisa si agente tiene prioridades en las colas
		if ($agente_existe==1 and $back_to_login==0) {
			
			if ($login_telephony==1) {
				//Busca las prioridades del agente en las colas. Busca solo las colas telefonicas (que se encuentran en queue_table)
				$back_to_login=0;

			}

			if ($back_to_login==0) {
				//Busca las prioridades del agente en las colas. Busca solo las colas que son email
				$texto = "select GROUP_CONCAT(queue_name ORDER BY queue_name ASC SEPARATOR ',') as queue_name from sisma.skillset where membername=".$idagente." and sitio=".$site;

				
				write_log($texto);

				$result = mysqli_query($link, $texto);

				write_log(mysqli_num_rows($result));
				
				if (mysqli_num_rows($result) > 0) {
					write_log("Con prioridad CCS");
					while ($fila=mysqli_fetch_assoc($result)) {
						$prioridades_ccs[]=$fila;
					}
					write_log(print_r($prioridades_ccs,TRUE));
					
				} elseif ($login_telephony==0) {
					write_log("Sin prioridad CCS, y sin anexo telefonico");
					$back_to_login=1;

			// 		echo '<script>';
			// echo 'alert("No puede acceder al sistema dado que no cuenta con prioridad en al menos 1 cola de atención. Por favor comuníquese con su Supervisor.");';
			// // echo 'window.location.replace("./index.php");';
			// echo '</script>';
		
			echo 7;
			
				}
			}
		}


	

//Login Agente

		if ($back_to_login==0) {
			
			//revisa si el agente tiene prioridad en al menos 1 cola.
			$consulta_prioridad = "SELECT penalty FROM sisma.skillset where membername = '".$password."' limit 1";

			$result_p = mysqli_query($link, $consulta_prioridad);

			if (mysqli_num_rows($result_p) == 1) {

			
			write_log("Login Agente");

			// Formato paginas
			$_SESSION["tam_pag"]= "880";

			mysqli_close($link);
			include("./config_sisma.php");
			$texto = "call sp_obtieneconfiguracion(".$idreg.")";
			//echo $texto;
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
			include("./config_sisma.php");

			$_SESSION['nombre'] = $sNombre;
			$_SESSION['usuario'] = $usuario;
			$_SESSION['anexo'] = "";
			$_SESSION['idagente'] = $password;
			$_SESSION["authenticated"]= "YES";
			$_SESSION["idusuario"]= $idreg;
			$_SESSION["usersismaclient"]= $site;
			$_SESSION["site"]= $site;
			$_SESSION["last_access"]= date("Y-n-j H:i:s");  
			$_SESSION["context"]= "";
			$_SESSION['ipccs'] = $ip_interface;
			$_SESSION["telephony"]= "";
			$_SESSION["ccs"]= "";
			setcookie("idagente", $password);
			setcookie("anexo", "");
			
			
			//OBTIENE LAS COLAS QUE ESTAN REGISTRADO EL AGENTES
$texto = "select GROUP_CONCAT(queue_name ORDER BY queue_name ASC SEPARATOR ',') as queue_name from sisma.skillset where membername=".$idagente." and sitio=".$site;
$result = mysqli_query($link,$texto);
$fila = mysqli_fetch_assoc($result);
$skillset = $fila['queue_name'];
mysqli_free_result($result);      

 
//OBTIENE LAS COLAS QUE ESTAN EN EL SITIO BUSCADO
$texto = "select GROUP_CONCAT(DISTINCT queue_name ORDER BY queue_name ASC SEPARATOR ',') as queue_name from sisma.queues2 where sitio='".$site."'";
$result = mysqli_query($link,$texto);
$fila = mysqli_fetch_assoc($result);
$queues = $fila['queue_name'];

mysqli_free_result($result);      

 

$colas = explode(",", $queues);

foreach ($colas as &$nombre_cola)
{
	

//    echo 'Cola:'.$nombre_cola.'<br>';        
   $texto = "select GROUP_CONCAT(DISTINCT habilidad ORDER BY habilidad ASC SEPARATOR ',') as habilidad from sisma.queues2 where sitio=".$site." and queue_name='".$nombre_cola."'";         
   $result = mysqli_query($link,$texto);
   $fila = mysqli_fetch_assoc($result);
   $habilidad = $fila['habilidad'];
   $v_skill = explode(",", $skillset);           
   $v_habil = explode(",", $habilidad);    
  
   
              

   if (implode(array_intersect($v_skill, $v_habil)) == implode($v_habil))
   {
        $texto2 = "select sum(penalty) as penalty,membername,queue_name from sisma.skillset where sitio=".$site." and membername='".$idagente."' and  queue_name IN ('".implode("','", $v_habil)."')";  
				    
				
                   $result2 = mysqli_query($link,$texto2);
                              $fila2 = mysqli_fetch_assoc($result2);
                              $penalty = $fila2['penalty'];
                            //   echo 'penalty:'.$penalty.'<br>';
              
                  $tipo = explode("_", $nombre_cola);

                   if (($tipo[0]=='INB') or ($tipo[0]=='OUT'))

                              {            
								$_SESSION['anexo'] = $anexo;
								setcookie("anexo", $anexo);
								$_SESSION["context"]= $context;
								$_SESSION["telephony"]= "1";
								  
								if ($anexo != "" ) {
									
								

                                //     $insert_login = "INSERT INTO sisma.queue_member_table (`membername`, `queue_name`, `interface`, `penalty`, `paused`,`state_interface`)
                                //     VALUES ('".$fila2['membername']."','".$fila_pt['queue_name']."','SIP/".$anexo."',".$fila_pt['penalty'].", 0,'SIP/".$anexo."')";
                                //     write_log($insert_login);
                                //     $result2 = mysqli_query($link, $insert_login);
                  
                  
                                    
                                 
                                 
                                //  require_once('./phpagi-asmanager.php');
                                //  $asm = new AGI_AsteriskManager();
                                //  if ($asm->connect($ami_host,$ami_user,$ami_secret)) {
                                //     $call = $asm->command('QUEUE SHOW');
                                //     $asm->disconnect();
                                //  }

                                //  $insert_login = "INSERT INTO ".$db_report.".agent_stats ";
                                //  $insert_login.= " (`uniqueid`, `datetime`,`qagent`, `sitio`, `qevent`, `info1`,`info2`) ";
                                //  $insert_login.= " VALUES ('".$uniqueid."',now(),'".$idagente."','".$site."','8','".$sNombre."','".$ip_interface."')";
                                //  write_log($insert_login);
                                //  $result2 = mysqli_query($link, $insert_login);

                                //  //Actualiza estados Check del agente
                                //  write_log("Actualiza Estados Check Agente ".$idagente);
                                //  $update_queue_log="UPDATE `asterisk_log`.`queue_log` SET `sisma_check`='CHECK' WHERE `agent`='".$idagente."' AND `sisma_check`='UNCHECK'";
                                //  $result_borrar = mysqli_query($link, $update_queue_log);
                                //  write_log($update_queue_log);



							  }else{
								  echo 9;
							  }
							}

                  else

                              {
                                
                                

                                
                                    $insert_login = "INSERT INTO sisma.queue_member_table (`membername`, `queue_name`, `interface`, `penalty`, `paused`,`state_interface`)
                                    VALUES ('".$fila2['membername']."','".$fila2['queue_name']."','SIP/".$anexo."',".$fila2['penalty'].", 0,'SIP/".$anexo."')";
                                    write_log($insert_login);
                                    $result2 = mysqli_query($link, $insert_login);
                  
               echo $insert_login;
                                    
                                 
                                 
                                 require_once('./phpagi-asmanager.php');
                                 $asm = new AGI_AsteriskManager();
                                 if ($asm->connect($ami_host,$ami_user,$ami_secret)) {
                                    $call = $asm->command('QUEUE SHOW');
                                    $asm->disconnect();
                                 }
                                 
                                 $insert_login = "INSERT INTO ".$db_report.".agent_stats ";
                                 $insert_login.= " (`uniqueid`, `datetime`,`qagent`, `sitio`, `qevent`, `info1`,`info2`) ";
                                 $insert_login.= " VALUES ('".$uniqueid."',now(),'".$idagente."','".$site."','8','".$sNombre."','".$ip_interface."')";
                                 write_log($insert_login);
                                 $result2 = mysqli_query($link, $insert_login);

                                 //Actualiza estados Check del agente
                                 write_log("Actualiza Estados Check Agente ".$idagente);
                                 $update_queue_log="UPDATE `asterisk_log`.`queue_log` SET `sisma_check`='CHECK' WHERE `agent`='".$idagente."' AND `sisma_check`='UNCHECK'";
                                 $result_borrar = mysqli_query($link, $update_queue_log);
                                 write_log($update_queue_log);
			}
                              }

   }




mysqli_free_result($result);      

mysqli_free_result($result2);    

				
			session_write_close();
			//header("Location:./detalle.php?detalle=voz_entrada");
		

			// echo 8;


		} else {
			// echo '<script>';
			// echo 'alert("No puede acceder al sistema dado que no cuenta con prioridad en al menos 1 cola de atención. Por favor comuníquese con su Supervisor.");';
			// // echo 'window.location.replace("./index.php");';
			// echo '</script>';
			echo 7;
			write_log("No puede acceder al sistema dado que no cuenta con prioridad en al menos 1 cola de atención. Por favor comuníquese con su supervisor.");
			
		}
		}
			
			
			
		

	}

	mysqli_close($link);
}
?>




<?php
include './functions/testing.php';
include("./config_sisma.php");
session_name('omegacrm');
session_start();

if ($_SESSION["telephony"]=="1" or $_SESSION["ccs"]=="1") {
	header("Location:./detalle_nuevo.php");
} else {
 
	$agent_login=0;
	$agente_existe=0;
	$back_to_login=1;
	$login_telephony=0; //Login en Telefonia
	$login_ccs_rs=1; //Login en Redes Sociales
	$sinprioridad=1; //Sin prioridad en las colas


	$_SESSION["voz_inb"]=1;
	$_SESSION["peso_motivo"]=1;
	$_SESSION["voz_out"]=1;
	
	$_SESSION["email_inb"]=1;
	
	$_SESSION["email_out"]=1;
	
	$_SESSION["chat_inb"]=1;
	
	$_SESSION["pres_inb"]=1;
	$_SESSION['reason'] = 0;
	$_SESSION['reason_nombre'] = "DISPONIBLE";

	$ip_interface = $_SERVER['REMOTE_ADDR'];

	if (isset($_POST['usuario']) and $_POST['usuario']!='') {
		$usuario = $_POST['usuario']; 
	} else {
		$back_to_login=2;
	}

	if (isset($_POST['idagente']) and $_POST['idagente']!='') {
		$password = $_POST['idagente'];
	} else {
		$back_to_login=2;
	}

	if (isset($_POST['anexo']) and $_POST['anexo']!='') {
		$anexo = $_POST['anexo'];
		$login_telephony=1;
	}

	$fecha = date("d-m-y H:i:s");
	$fecha7dias = date( "Y-m-d", strtotime( "-7 days", strtotime( $fecha ) ) );

	if ($back_to_login==2) {
		// echo '<script>';
		// $alert='Debe ingresar todos los parametros. ';
		// echo 'alert("'.$alert.'");';
		// // echo 'window.location.replace("./index.php");';
		// echo '</script>';
		// write_log("Faltan Parametros");

		echo 2;

	} else {

		//Revisa si agente existe
		$texto = "select * from agentes where login='".$usuario."' and idagente='".$password."'";

		$result = mysqli_query($link, $texto);
		write_log($texto);

		if (mysqli_num_rows($result) > 0) {
			write_log("Agente Existe");
			$agente_existe=1;

			$consulta_user = "SELECT event FROM sismareport.login_pauses WHERE (event = 'LOGIN' or event = 'LOGOUT') and agentid = '". $password ."' order by id DESC LIMIT 1";
			$result_estado = mysqli_query($link, $consulta_user);
			$fila_estado = mysqli_fetch_array($result_estado);

			write_log($fila_estado['event']);



			while($fila=mysqli_fetch_assoc($result)) {
				
				$sNombre = $fila['nombre'];
				$idreg =  $fila['id'];
				$idagente = $fila['idagente'];
				$site = $fila['site'];
			}  
			mysqli_free_result($result); 

		} else {
			// echo '<script>';
			// echo 'alert("Usuario y/o Clave no corresponden");';
			// // echo 'window.location.replace("./index.php");';
			// echo '</script>';
			echo 1;
			write_log("Usuario y Clave No Corresponden");
		}

		if ($login_telephony==1 and $agente_existe==1) {

			//Revisa si anexo pertenece al mismo sitio que el agente
			$texto = "select * from sipfriends where name='".$anexo."' and site='".$site."'";

			$result = mysqli_query($link,$texto);
			write_log($texto);
			if (mysqli_num_rows($result) > 0) {
				write_log("Anexo en el mismo sitio que agente");
				$fila=mysqli_fetch_assoc($result);
				$context= $fila['context'];

				//Revisar si anexo tiene otro agente ingresado
				$texto = "select * from sisma.queue_member_table where interface='SIP/".$anexo."' limit 1";
				write_log($texto);
				$result = mysqli_query($link, $texto);

				if (mysqli_num_rows($result) > 0) {
					$fila=mysqli_fetch_assoc($result);
					if ($fila['membername'] != $idagente) {
						// echo '<script>';
						// echo 'alert("Anexo '.$anexo.' ocupado por el agente '.$fila['membername'].'");';
						// // echo 'window.location.replace("./index.php");';
						// echo '</script>';

						echo 3;
						write_log('Anexo '.$anexo.' ocupado por el agente '.$fila['membername']);
						
					} else {
						write_log("Agente ya se encuentra Login en el anexo");
						$agent_login=1;
						$back_to_login=0;
					}
					mysqli_free_result($result); 

				} else {
					write_log("Anexo Libre");

					//Anexo no se encuentra con Agente. Revisa si Agente se encuentra Login en otro Anexo.
					$texto = "select * from sisma.queue_member_table where membername='".$idagente."' limit 1";
					write_log($texto);
					$result = mysqli_query($link,$texto);

					if (mysqli_num_rows($result) > 0) {
						$fila=mysqli_fetch_assoc($result);
						// echo '<script>';
						// echo 'alert("Agente '.$idagente.' Se encuentra Registrado en Otro Anexo");';
						// // echo 'window.location.replace("./index.php");';
						// echo '</script>';
						// write_log('Agente '.$idagente.' Registrado en anexo '.$fila['interface']);}
						echo 4;
					} else {
						//Agente y Anexo se encuentran disponibles para Login
						$back_to_login=0;
						write_log("Anexo y Agente Libres");
						
					}
				} 

			} else {
				// echo '<script>';
				// echo 'alert("Anexo No Corresponde");';
				// // echo 'window.location.replace("./index.php");';
				// echo '</script>';
				// write_log("Anexo y Agente no corresponden al mismo Sitio");
				echo 5;
			}
		}

	//Revisa si el agente existe, si está preparado para login de anexo y si pasó las pruebas de login de anexo ($back_to_login),
	//O si no tiene anexo, pero el agente existe, entonces revisa login de ccs
		if (($agente_existe==1 and $back_to_login==0 and $login_telephony==1) or ($agente_existe==1 and $login_telephony==0)) {
			
			//Revisa si Agente se encuentra Login
			$ultimosminutos = date("Y-m-d H:i:s",strtotime("-3 minute",strtotime(date("Y-m-d H:i:s"))));
			
			$texto = "select * from queue_member 
			where membername='".$idagente."'
			limit 1";
			
			write_log($texto);
			$result = mysqli_query($link, $texto);

			if (mysqli_num_rows($result) > 0) {
				$fila=mysqli_fetch_assoc($result);
				mysqli_free_result($result);
				$agente_interface=$fila['interface'];
				write_log('Agente '.$idagente.' Registrado en IP '.$fila['interface']);

				//Revisa si agente ha actualizado en los ultimos 3 minutos
				$texto = "select * from queue_member 
				where membername='".$idagente."'
				and pinguser>='".$ultimosminutos."'
				limit 1";

				write_log($texto);
				$result = mysqli_query($link, $texto);

				if (mysqli_num_rows($result) > 0) {
					$fila=mysqli_fetch_assoc($result);
					mysqli_free_result($result);
					// echo '<script>';
					// $alert='Agente ya ingresado en la IP '.$agente_interface.' . Debe esperar al menos 3 minutos para volver a ingresar';
					// echo 'alert("'.$alert.'");';
					// // echo 'window.location.replace("./index.php");';
					// echo '</script>';
					echo 6;
					write_log('Agente '.$idagente.' Registrado en IP '.$fila['interface']);
					write_log('Agente '.$idagente.' Ultima Actualizacion '.$fila['pinguser']);
					$back_to_login=1;

				} else {
					write_log('Agente '.$idagente.' Supera 3 minutos desde ultima actualizacion. Se procede a realizar Login');
					$back_to_login=0;
					write_log('Agente '.$idagente.' Se elimina de queue_stats y de queue_member');

					$delete_login = "DELETE FROM queue_member WHERE `membername`='".$idagente."' ";
					
					write_log($delete_login);
					$result = mysqli_query($link, $delete_login);

					//Busca el último estado en agent_stats, para ver si es Pausa. Si es Pausa, lo Des-Pausa.
					$texto = "SELECT * FROM ".$db_report.".agent_stats 
					WHERE qagent='".$idagente."'
					order by agent_stats_id desc
					limit 1";

					write_log($texto);
					$result = mysqli_query($link, $texto);

					if (mysqli_num_rows($result) > 0) {
						$fila=mysqli_fetch_assoc($result);
						
						if ($fila['qevent']=='10') {
							$insert_unpause = "INSERT INTO ".$db_report.".agent_stats (`uniqueid`, `datetime`, `qagent`, `sitio`, `qevent`, `info1`, `info2`)
							VALUES ('".$fila['uniqueid']."',now(),'".$idagente."','".$fila['sitio']."','11','".$fila['info1']."','".$fila['info2']."')";
							write_log($insert_unpause);
							$result = mysqli_query($link, $insert_unpause);
						}
						
					}
					
					mysqli_free_result($result);
					
					//Busca el último login en agent_stats, Si existe realiza el Logout.
					$texto = "SELECT * FROM ".$db_report.".agent_stats 
					WHERE qagent='".$idagente."'
					and qevent='8'
					order by datetime desc
					limit 1";

					write_log($texto);
					$result = mysqli_query($link, $texto);

					if (mysqli_num_rows($result) > 0) {
						$fila=mysqli_fetch_assoc($result);
						
						if ($fila['qevent']=='8') {
							$insert_logout = "INSERT INTO ".$db_report.".agent_stats (`uniqueid`, `datetime`, `qagent`, `sitio`, `qevent`, `info1`)
							VALUES ('".$fila['uniqueid']."',now(),'".$idagente."','".$fila['sitio']."','9','".$fila['info1']."')";
							write_log($insert_logout);
							$result = mysqli_query($link, $insert_logout);
						}
						mysqli_free_result($result);
					}
					


				}

			} else {
				//Agente se encuentran disponibles para Login CCS
				$back_to_login=0;
				write_log("Agente Libre para CCS");
			}
			
		}

	//Revisa si agente tiene prioridades en las colas
		if ($agente_existe==1 and $back_to_login==0) {
			
			if ($login_telephony==1) {
				//Busca las prioridades del agente en las colas. Busca solo las colas telefonicas (que se encuentran en queue_table)
				$texto = "SELECT `membername`,`queue_name`,`penalty` from sisma.skillset 
				where (`penalty` > 0) and (`membername` = '".$idagente."')
				and `queue_name` in (SELECT `name` from queue_table)";
				
				write_log($texto);

				$result = mysqli_query($link, $texto);
				
				write_log(mysqli_num_rows($result));

				if (mysqli_num_rows($result) > 0) {
					write_log("Con prioridad Telefonica");

					$back_to_login=0;
					while ($fila=mysqli_fetch_assoc($result)) {
						$prioridades_telephony[]=$fila;
					}
					
					write_log(print_r($prioridades_telephony,TRUE));
					
					
				} else {
					write_log("Sin prioridad Telefonica");
					$back_to_login=1;
				
			// 		echo '<script>';
			// echo 'alert("No puede acceder al sistema dado que no cuenta con prioridad en al menos 1 cola de atención. Por favor comuníquese con su Supervisor.");';
			// // echo 'window.location.replace("./index.php");';
			// echo '</script>';

			echo 7;
				}
			}

			if ($back_to_login==0) {
				//Busca las prioridades del agente en las colas. Busca solo las colas que son email
				$texto = "SELECT `membername`,`queue_name`,`penalty`,`sitio` from sisma.skillset 
				where (`penalty` > 0) and (`membername` = '".$idagente."')
				and `queue_name` in (SELECT `name` FROM queues WHERE type='email' )";
				
				write_log($texto);

				$result = mysqli_query($link, $texto);

				write_log(mysqli_num_rows($result));
				
				if (mysqli_num_rows($result) > 0) {
					write_log("Con prioridad CCS");
					while ($fila=mysqli_fetch_assoc($result)) {
						$prioridades_ccs[]=$fila;
					}
					write_log(print_r($prioridades_ccs,TRUE));
					
				} elseif ($login_telephony==0) {
					write_log("Sin prioridad CCS, y sin anexo telefonico");
					$back_to_login=1;

			// 		echo '<script>';
			// echo 'alert("No puede acceder al sistema dado que no cuenta con prioridad en al menos 1 cola de atención. Por favor comuníquese con su Supervisor.");';
			// // echo 'window.location.replace("./index.php");';
			// echo '</script>';
			echo 7;
				}
			}
		}


	

//Login Agente

		if ($back_to_login==0) {
			
			//revisa si el agente tiene prioridad en al menos 1 cola.
			$consulta_prioridad = "SELECT penalty FROM sisma.skillset where membername = '".$password."' limit 1";

			$result_p = mysqli_query($link, $consulta_prioridad);

			if (mysqli_num_rows($result_p) == 1) {

			
			write_log("Login Agente");

			// Formato paginas
			$_SESSION["tam_pag"]= "880";

			mysqli_close($link);
			include("./config_sisma.php");
			$texto = "call sp_obtieneconfiguracion(".$idreg.")";
			//echo $texto;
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
			include("./config_sisma.php");

			$_SESSION['nombre'] = $sNombre;
			$_SESSION['usuario'] = $usuario;
			$_SESSION['anexo'] = "";
			$_SESSION['idagente'] = $password;
			$_SESSION["authenticated"]= "YES";
			$_SESSION["idusuario"]= $idreg;
			$_SESSION["usersismaclient"]= $site;
			$_SESSION["site"]= $site;
			$_SESSION["last_access"]= date("Y-n-j H:i:s");  
			$_SESSION["context"]= "";
			$_SESSION['ipccs'] = $ip_interface;
			$_SESSION["telephony"]= "";
			$_SESSION["ccs"]= "";
			setcookie("idagente", $password);
			setcookie("anexo", "");
			
			
			//OBTIENE LAS COLAS QUE ESTAN REGISTRADO EL AGENTES
$texto = "select GROUP_CONCAT(queue_name ORDER BY queue_name ASC SEPARATOR ',') as queue_name from skillset where membername=".$idagente." and sitio=".$idsitio;
$result = mysqli_query($link_sisma,$texto);
$fila = mysqli_fetch_assoc($result);
$skillset = $fila['queue_name'];
mysqli_free_result($result);      

 
//OBTIENE LAS COLAS QUE ESTAN EN EL SITIO BUSCADO
$texto = "select GROUP_CONCAT(DISTINCT queue_name ORDER BY queue_name ASC SEPARATOR ',') as queue_name from queues2 where sitio='".$idsitio."'";
$result = mysqli_query($link_sisma,$texto);
$fila = mysqli_fetch_assoc($result);
$queues = $fila['queue_name'];
mysqli_free_result($result);      

 

$colas = explode(",", $queues);
foreach ($colas as &$nombre_cola)
{

//    echo 'Cola:'.$nombre_cola.'<br>';        
   $texto = "select GROUP_CONCAT(DISTINCT habilidad ORDER BY habilidad ASC SEPARATOR ',') as habilidad from queues2 where sitio=".$idsitio." and queue_name='".$nombre_cola."'";         
   $result = mysqli_query($link_sisma,$texto);
   $fila = mysqli_fetch_assoc($result);
   $habilidad = $fila['habilidad'];
   $v_skill = explode(",", $skillset);           
   $v_habil = explode(",", $habilidad);    

              

   if (implode(array_intersect($v_skill, $v_habil)) == implode($v_habil))
   {
        $texto2 = "select sum(penalty) as penalty from sisma.skillset where sitio=".$idsitio." and membername='".$idagente."' and    queue_name IN ('".implode("','", $v_habil)."')";  
                //    echo 'texto:'.$texto2.'<br>';
                   $result2 = mysqli_query($link_sisma,$texto2);
                              $fila2 = mysqli_fetch_assoc($result2);
                              $penalty = $fila2['penalty'];
                            //   echo 'penalty:'.$penalty.'<br>';
              
                  $tipo = explode("_", $nombre_cola);

                   if (($tipo[0]=='INB') or ($tipo[0]=='OUT'))

                              {            
								$_SESSION['anexo'] = $anexo;
								setcookie("anexo", $anexo);
								$_SESSION["context"]= $context;
								$_SESSION["telephony"]= "1";
								  
								if ($anexo != "" ) {
									
								

                                 foreach ($prioridades_telephony as $x_indice => $fila_pt) {
                                    $insert_login = "INSERT INTO sisma.queue_member_table (`membername`, `queue_name`, `interface`, `penalty`, `paused`,`state_interface`)
                                    VALUES ('".$fila_pt['membername']."','".$fila_pt['queue_name']."','SIP/".$anexo."',".$fila_pt['penalty'].", 0,'SIP/".$anexo."')";
                                    write_log($insert_login);
                                    $result2 = mysqli_query($link, $insert_login);
                  
                  
                                    
                                 }
                                 
                                 require_once('./phpagi-asmanager.php');
                                 $asm = new AGI_AsteriskManager();
                                 if ($asm->connect($ami_host,$ami_user,$ami_secret)) {
                                    $call = $asm->command('QUEUE SHOW');
                                    $asm->disconnect();
                                 }

                                 $insert_login = "INSERT INTO ".$db_report.".agent_stats ";
                                 $insert_login.= " (`uniqueid`, `datetime`,`qagent`, `sitio`, `qevent`, `info1`,`info2`) ";
                                 $insert_login.= " VALUES ('".$uniqueid."',now(),'".$idagente."','".$site."','8','".$sNombre."','".$ip_interface."')";
                                 write_log($insert_login);
                                 $result2 = mysqli_query($link, $insert_login);

                                 //Actualiza estados Check del agente
                                 write_log("Actualiza Estados Check Agente ".$idagente);
                                 $update_queue_log="UPDATE `asterisk_log`.`queue_log` SET `sisma_check`='CHECK' WHERE `agent`='".$idagente."' AND `sisma_check`='UNCHECK'";
                                 $result_borrar = mysqli_query($link, $update_queue_log);
                                 write_log($update_queue_log);



							  }else{
								  echo 9;
							  }
							}

                  else

                              {
                                
                                

                                 foreach ($prioridades_telephony as $x_indice => $fila_pt) {
                                    $insert_login = "INSERT INTO sisma.queue_member_table (`membername`, `queue_name`, `interface`, `penalty`, `paused`,`state_interface`)
                                    VALUES ('".$fila_pt['membername']."','".$fila_pt['queue_name']."','SIP/".$anexo."',".$fila_pt['penalty'].", 0,'SIP/".$anexo."')";
                                    write_log($insert_login);
                                    $result2 = mysqli_query($link, $insert_login);
                  
               
                                    
                                 }
                                 
                                 require_once('./phpagi-asmanager.php');
                                 $asm = new AGI_AsteriskManager();
                                 if ($asm->connect($ami_host,$ami_user,$ami_secret)) {
                                    $call = $asm->command('QUEUE SHOW');
                                    $asm->disconnect();
                                 }
                                 
                                 $insert_login = "INSERT INTO ".$db_report.".agent_stats ";
                                 $insert_login.= " (`uniqueid`, `datetime`,`qagent`, `sitio`, `qevent`, `info1`,`info2`) ";
                                 $insert_login.= " VALUES ('".$uniqueid."',now(),'".$idagente."','".$site."','8','".$sNombre."','".$ip_interface."')";
                                 write_log($insert_login);
                                 $result2 = mysqli_query($link, $insert_login);

                                 //Actualiza estados Check del agente
                                 write_log("Actualiza Estados Check Agente ".$idagente);
                                 $update_queue_log="UPDATE `asterisk_log`.`queue_log` SET `sisma_check`='CHECK' WHERE `agent`='".$idagente."' AND `sisma_check`='UNCHECK'";
                                 $result_borrar = mysqli_query($link, $update_queue_log);
                                 write_log($update_queue_log);
			}
                              }

   }




mysqli_free_result($result);      

mysqli_free_result($result2);    

				
			session_write_close();
			//header("Location:./detalle.php?detalle=voz_entrada");
		

			echo 8;


		} else {
			// echo '<script>';
			// echo 'alert("No puede acceder al sistema dado que no cuenta con prioridad en al menos 1 cola de atención. Por favor comuníquese con su Supervisor.");';
			// // echo 'window.location.replace("./index.php");';
			// echo '</script>';
			echo 7;
			write_log("No puede acceder al sistema dado que no cuenta con prioridad en al menos 1 cola de atención. Por favor comuníquese con su supervisor.");
			
		}
		}
			
			
			
		

	}

	mysqli_close($link);
}
?>