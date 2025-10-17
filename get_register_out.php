<?php
session_name('omegacrm');
session_start();
include './user_status.php';
include("./config_sisma.php");
include './functions/testing.php';

$sEjecutivo = $_SESSION['nombre'];
$idagente = $_SESSION['idagente'];

write_log('** GET_REGISTER_OUT *************************************************');
//valido si ya tiene un registro de campaña asistida tomado
$texto = "select id from omega_report.interacciones_activas where id_agente='{$idagente}' and tipo_cola=5";
write_log($texto);

$result = mysqli_query($link,$texto); 
write_log('cant:'.mysqli_num_rows($result));

if (mysqli_num_rows($result) <= 0 ) //no tiene registro asignado en interacciones_activas
{
	    mysqli_free_result($result);
	
		// Obtengo las prioridades de las campañas a las que pertenece el agente, que están activas y que son asistidas o cautivas
	    /*
	    $texto = "WITH cte AS (";
		$texto.= " SELECT cmpnid as id, prioridad,cuota,name,site,type,intentos FROM sisma.agent_cpgn INNER JOIN omega_campaign.campaigns ON";
		$texto.= " (`agent_cpgn`.`cmpnid` = omega_campaign.`campaigns`.`id`) WHERE omega_campaign.`campaigns`.`state` = '1' AND omega_campaign.`campaigns`.`registros` = '1' AND (omega_campaign.`campaigns`.`type` = 'ASISTIDO'  OR omega_campaign.`campaigns`.`type` = 'CAUTIVO')";
		$texto.= " AND `agent_cpgn`.`agentid` = '".$idagente."')";
	    $texto.= " SELECT distinct(prioridad) as prioridad FROM cte order by prioridad asc";
		*/
		$texto= "SELECT distinct(prioridad) as prioridad FROM sisma.agent_cpgn INNER JOIN omega_campaign.campaigns ON";
		$texto.= " (`agent_cpgn`.`cmpnid` = omega_campaign.`campaigns`.`id`) WHERE omega_campaign.`campaigns`.`state` = '1' AND omega_campaign.`campaigns`.`registros` = '1' AND (omega_campaign.`campaigns`.`type` = 'ASISTIDO'  OR omega_campaign.`campaigns`.`type` = 'CAUTIVO')";
		$texto.= " AND `agent_cpgn`.`agentid` = '".$idagente."'";
	    write_log($texto);
		$result = mysqli_query($link,$texto); 
	    $cant = mysqli_num_rows($result);
	    write_log('cant:'.$cant);

	    while($fila=mysqli_fetch_assoc($result)) 
		     $prioridades[]=$fila['prioridad'];
             	
	    write_log(print_r($prioridades,true)) ;
	    mysqli_free_result($result);
	
	   	$hayreg_asistida=0;
		$tipo = ''; // Inicializar variable tipo
	    $aux=0;
		while (($aux<$cant) and ($hayreg_asistida==0)) 
		{   
		     	// obtengo las campañas de prioridad  X
			 	$prioridad  =  $prioridades[$aux];
			 	write_log('Prioridad:'.$prioridad);
			 
				// Obtengo la info de las campañas
				$texto= " SELECT cmpnid as id, cuota,name,site,type,intentos FROM sisma.agent_cpgn INNER JOIN omega_campaign.campaigns ON";
				$texto.= " (`agent_cpgn`.`cmpnid` = omega_campaign.`campaigns`.`id`) WHERE omega_campaign.`campaigns`.`state` = '1' AND omega_campaign.`campaigns`.`registros` = '1' AND (omega_campaign.`campaigns`.`type` = 'ASISTIDO'  OR omega_campaign.`campaigns`.`type` = 'CAUTIVO')";
				$texto.= " AND `agent_cpgn`.`agentid` = '".$idagente."' and prioridad=".$prioridad;
				write_log($texto);
				$result = mysqli_query($link,$texto); 
				$items = mysqli_num_rows($result);
				write_log("El agente pertenece a $items campanas outbound asistido/cautivo con prioridad ".$prioridad);
			
			    $cuota_total=0;
	            $acum_min=0;
			    $i=0;
				while($fila=mysqli_fetch_assoc($result)) 
				{
						if ($fila['cuota']==0) // campañas sin cuota
						{	
							$cuota=10;
							write_log('campañas sin cuota');
						}
					    else
							$cuota = $fila['cuota'];

					    $vector[$i][0]=$fila['id'];
						$vector[$i][1]=$acum_min;
						$cuota_total += $cuota;
						$vector[$i][2]=$cuota_total;
						$acum_min = $cuota_total;

						$nombre=$fila['name'];
						$vector[$i][3]=substr($nombre,strpos($nombre,'_')+1);
						$vector[$i][4]=$fila['site'];
						$vector[$i][5]=$fila['type'];
						$vector[$i][6]=$fila['intentos'];
						$vector[$i][7]=$cuota;
						$i++;
				}
				mysqli_free_result($result); 			      
	    	    write_log(print_r($vector,true)) ;
			    
			    $i=0;
				// obtengo el número aleatoreo
				$aleatoreo = rand(1, $cuota_total);
				write_log('aleatoreo:'.$aleatoreo);
			
				while (($i<$items) and ($hayreg_asistida==0)) 
				{   
					write_log('min.'.$vector[$i][1].'/max:'.$vector[$i][2]);
					if (($vector[$i][1] < $aleatoreo) and ($aleatoreo <= $vector[$i][2]))
					{
							write_log('campaña '.$vector[$i][0].' cumple con el número aleatoreo');
							$idtabla = $vector[$i][0];
							
							// verifico si la campaña tiene registros en proceso
							$texto2 ="select id,fono,name,attempts,carga,datecontact FROM ".$db_campaign.".tabla_".$idtabla." where state='enproceso' and agent='".$idagente."' order by datecontact asc limit 1";
							write_log("Verifico si existe UN registro en proceso - $texto2");
							$result2 = mysqli_query($link,$texto2); 
							$items2 = mysqli_num_rows($result2);				
							while($filaenproceso=mysqli_fetch_assoc($result2)) 
							{
								$hayreg_asistida=1;
								$idregistro=$filaenproceso['id'];
								$fono=$filaenproceso['fono'];
								$contacto=$filaenproceso['name'];
								$intentos = $filaenproceso['attempts'];
								$carga = $filaenproceso['carga'];
								$datecontact = $filaenproceso['datecontact'];
								write_log('carga:'.$carga.'/datecontact:'.$datecontact);
								if ($datecontact == '0000-00-00 00:00:00')
								{    	
								  $fechahora_contacto = date('Y/m/d H:i:s',strtotime($carga));
								  $fecha_contacto = date('Y/m/d',strtotime($carga));
								  $hora_contacto = date('H:i:s',strtotime($carga));	
								}
								else
								{	
								  $fechahora_contacto = date('Y/m/d H:i:s',strtotime($datecontact));
								  $fecha_contacto = date('Y/m/d',strtotime($datecontact));
								  $hora_contacto = date('H:i:s',strtotime($datecontact));								
								}
								write_log('fecha_hora:'.$fechahora_contacto.'/fecha:'.$fecha_contacto.'/hora:'.$hora_contacto);
							}
							mysqli_free_result($result2); 

							//Selecciona registros para discar que no han sido contactados
							if (!$hayreg_asistida)
							{
								$texto3 = "SELECT id,fono,name,attempts,carga,datecontact FROM ".$db_campaign.".tabla_".$idtabla." where (state = 'nocontactado' or  state = 'sinprocesar')";
								if ($vector[$i][5] == 'CAUTIVO')
								{
									$tipo = ' (Cautiva)';
									$texto3.= " and agent='{$idagente}' ";
								}
								else
									$tipo = ' (Asistida)';
								
								if ($vector[$i][6] > 0)
									$texto3.= " and attempts <".$vector[$i][6];
								
								$texto3.= " order by datecontact asc limit 1";
								
								write_log("Obtengo registros de campaña manual- $texto3");
								$result3 = mysqli_query($link,$texto3); 
								$items3 = mysqli_num_rows($result3);
								if ($items3>0) 
								{ 
										//Existen registros para discar
										$hayreg_asistida = 1;
										$filaenproceso = mysqli_fetch_assoc($result3);
										$idregistro = $filaenproceso['id'];
										$fono = $filaenproceso['fono'];
										$contacto = $filaenproceso['name'];
										$intentos = $filaenproceso['attempts'];
										$carga = $filaenproceso['carga'];
										$datecontact = $filaenproceso['datecontact'];
										write_log('carga:'.$carga.'/datecontact:'.$datecontact);
										if ($datecontact == '0000-00-00 00:00:00')
										{    	
										  $fechahora_contacto = date('Y/m/d H:i:s',strtotime($carga));
										  $fecha_contacto = date('Y/m/d',strtotime($carga));
										  $hora_contacto = date('H:i:s',strtotime($carga));	
										}
										else
										{	
										  $fechahora_contacto = date('Y/m/d H:i:s',strtotime($datecontact));
										  $fecha_contacto = date('Y/m/d',strtotime($datecontact));
										  $hora_contacto = date('H:i:s',strtotime($datecontact));								
										}
										write_log('fecha_hora:'.$fechahora_contacto.'/fecha:'.$fecha_contacto.'/hora:'.$hora_contacto);
									
									
										//Reserva registro - Estado "enproceso"
										$texto4 = "UPDATE  ".$db_campaign.".tabla_".$idtabla." SET datecontact=now(),agent='".$idagente."',state='enproceso' WHERE id=".$idregistro;
										write_log($texto4);
										$result4 = mysqli_query($link,$texto4); 
										mysqli_free_result($result4); 
								}
								mysqli_free_result($result3); 
							}
						
							if ($hayreg_asistida) 
							{
								$nombre=$vector[$i][3];
								$sitio=$vector[$i][4];
								$tipo_camp=$vector[$i][5];
								write_log('id:'.$idtabla.'/nombre:'.$nombre.'/sitio='.$sitio.'/tipo='.$tipo_camp);						
							}
							else  // es la campaña que se debería discar, pero no posee registros
							{	
								 write_log('La campaña no tiene registros para discar, la elimino del array '.$vector[$i][0]);
								 // saco el elemento del vector y redistribuyo las cuotas
								 array_splice($vector,$i, 1);

								 // empiezo de nuevo
								 $items = count($vector);
								 write_log($items);
								 write_log(print_r($vector,true)) ;
								 $i=0;
								 if ($items>0) // genero nuevo aleatoreo y redistribuyo las cuotas
								 {	 
										$cuota_total=0;
										$acum_min=0;

										for($j=0;$j<$items;$j++) 
										{
											write_log('campaña:'.$vector[$j][0].'/cuota:'.$vector[$j][7]); 
											$vector[$j][1]=$acum_min;
											$cuota_total += $vector[$j][7];
											$vector[$j][2]=$cuota_total;
											write_log('cuota_min:'.$acum_min.'/cuota_max:'.$cuota_total);
											$acum_min = $cuota_total;
											$j++;
										}

										// obtengo el número aleatoreo
										$aleatoreo = rand(1, $cuota_total);
										write_log('aleatoreo:'.$aleatoreo);
										write_log(print_r($vector,true)) ;
								 }
								 else
									write_log('El vector quedó vacío');
							}
					}
					else //no cumple con el numero aleatoreo
					{
						$i++;
					}
				}
			
			    $aux++;
		 }
	
	     // if ($hayreg_asistida==0) >> no hay registros para discar
		if ($hayreg_asistida) 
		{
			write_log('tipo cola:'.$tipo);
			$tipo_cola='';
			if (($tipo == ' (Cautiva)') || ($tipo_camp == 'CAUTIVO') )
				$tipo_cola='6';
			
			if (($tipo ==' (Asistida)') || ($tipo_camp == 'ASISTIDO'))
				$tipo_cola='5';
			
			write_log('tipo_cola:'.$tipo_cola);
			 	
			$texto = "insert into omega_report.interacciones_activas (tipo_cola,nombre_cola,id_cola,idsitio,id_agente,id_gestion,hora_fecha,fecha,hora,origen,nombre_cliente,fallo_atender) values ('".$tipo_cola."','".$nombre.$tipo."','".$idtabla."','".$sitio."','".$idagente."','".$idregistro."','".$fechahora_contacto."','".$fecha_contacto."','".$hora_contacto."','".$fono."','".$contacto."','".$intentos."')";
			write_log($texto);
			$result = mysqli_query($link,$texto); 
		}

		echo $hayreg_asistida;
		mysqli_close($link);
}
else
	  echo 2; 	
?>
