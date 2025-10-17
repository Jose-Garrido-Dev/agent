
<?php 
session_name('omegacrm');
session_start();

include './functions/testing.php';
include("./config_sisma.php");

$tipo_interaccion = $_POST['tipo_interaccion'];
$idagente = $_SESSION['idagente'];
$anexo_agente = $_SESSION['anexo'];
write_log('tipo_interaccion:'.$tipo_interaccion.'/IdAgente='.$idagente);

$fecha = date ("Y-m-d"); //'2022-01-11'; //	
$fecha_inicio = date ("Y-m-d 00:00:00"); 	
$fecha_termino = date ("Y-m-d 23:59:59"); 

switch ($tipo_interaccion) 
{
   	case 'anexo_entrada':
		$stexto = "select calldate,clid,disposition,billsec from asteriskcdrdb.cdr where calldate >='{$fecha_inicio}' and calldate <='{$fecha_termino}' and dst='{$anexo_agente}'";
		break;		
		
   	case 'anexo_salida':
		$stexto = "select calldate,dst,disposition,billsec from asteriskcdrdb.cdr where calldate >='{$fecha_inicio}' and calldate <='{$fecha_termino}' and src='{$anexo_agente}'";
		break;		
		
   	case 'voz_entrada':
		$stexto = "select id,hora,cola,ani,cliente,motivo,submotivo from sismareport.inbound_motivos where idagente='{$idagente}' and fecha >='{$fecha}' and fecha <='{$fecha}'";
		//$stexto = "select id,hora,cola,ani,cliente,motivo,submotivo from sismareport.inbound_motivos where idagente='{$idagente}' and fecha >='{$fecha}' and fecha <='{$fecha}'";
		break;
			       
   	case 'voz_salida':
		
		$stexto = "select  time(datetime) as hora,campana,clid,agente from sismareport.omega_reporte_llamados
					where queuename NOT Like '%_INB%' 
			  AND queuename NOT Like '%_DN%' and idagente='".$idagente."' and fecha='".$fecha."'";  
			  
		/*
		$stexto = "select  time(datetime) as hora,campana,clid,agente from sismareport.omega_reporte_llamados
					where queuename NOT Like '%_INB%' 
			  AND queuename NOT Like '%_DN%' and idagente='".$idagente."' and fecha >='2023/01/01' and fecha <='2023/12/31'";  	
		*/	  
		break;
			   
    case 'correo_entrada':
		$stexto   = "select correo_date,qname,correo_from,correo_subject,state from sismareport.email_inbound where idagente='".$idagente."' and fecha='".$fecha."'";
    	break;
			   
    case 'correo_salida':
    	$stexto = "select correo_date,qname,correo_to,correo_subject FROM sismareport.email_answer where idagente='".$idagente."' and correo_date like'%".$fecha."%'";
		break;
          
    case 'chat_entrada':
		$stexto   = "select uniqueid, TIME(fecha_hora_inicio) as hora,(SELECT q.name FROM sisma.queues as q where q.id=orm.cola) as cola,orm.id_cliente,orm.nombre_cliente from omega_report.chats as orm where orm.id_agente='".$idagente."' and orm.fecha_inicio='".$fecha."'and orm.estado=2";
	    break;

    case 'chat_entrada_buscar':
		$stexto   = "select uniqueid, TIME(fecha_hora_inicio) as hora,(SELECT q.name FROM sisma.queues as q where q.id=orm.cola) as cola,orm.id_cliente,orm.nombre_cliente from omega_report.chats as orm where orm.id_agente='".$idagente."' and orm.fecha_inicio='".$fecha."'and orm.estado=2";
		break;

	case 'wsp_entrada':            
		$stexto   = "select uniqueid, TIME(fechahora_inicio) as hora,(SELECT q.name FROM sisma.queues as q where q.id=orm.id_cola) as cola,orm.id_cliente,orm.nombre_cliente from omega_report.whatsapp as orm where orm.id_agente='".$idagente."' and orm.fecha_inicio='".$fecha."'and orm.estado=2";        
		break;

	case 'wsp':            
		$stexto   = "select uniqueid, TIME(fechahora_inicio) as hora,(SELECT q.name FROM sisma.queues as q where q.id=orm.id_cola) as cola,orm.id_cliente,orm.nombre_cliente from omega_report.whatsapp as orm where orm.id_agente='".$idagente."' and orm.fecha_inicio='".$fecha."'and orm.estado=2";        
		break;

	case 'wsp_salida':
		$stexto   = "select uniqueid, TIME(fechahora_inicio) as hora,(SELECT q.name FROM sisma.queues as q where q.id=orm.id_cola) as cola,orm.id_cliente,orm.nombre_cliente from omega_report.whatsapp as orm where orm.id_agente='".$idagente."' and orm.fecha_inicio='".$fecha."' and orm.estado=3";
		break;
}		
   
write_log('Texto:'.$stexto);
$resp='';	
if(isset($stexto)) 
{
  	$result = mysqli_query($link, $stexto);
     write_log(print_r($result,1));
		    
	if (mysqli_num_rows($result) >0 )
	{	
		write_log('Hay registros');
		$resp .= '[';
        $i=1;   
		while($fila = mysqli_fetch_array($result))	
		{
           	$resp .= '{';

			$cola = isset($fila['cola']) ? $fila['cola'] : '';
			$pos = strpos($cola, '_');
			if ($pos)
				$cola = substr($cola, $pos + 1);
			
			$resultado = '';
			if (($tipo_interaccion=='anexo_entrada') || ($tipo_interaccion=='anexo_salida'))
			{
				switch ($fila['disposition']) 
				{
					case 'ANSWERED': $resultado = 'CONTESTADO';
						             break;
					case 'NO ANSWER': $resultado = 'NO CONTESTADO';
						             break;
					case 'FAILED': $resultado = 'ERROR';
						             break;
					case 'BUSY': $resultado = 'OCUPADO';
						             break;						
				}
			}
			
			switch ($tipo_interaccion) 
			{
				case 'anexo_entrada':
					$clid = str_replace('"', '',$fila['clid']);
					$resp .= '"FECHA":"'.$fila['calldate'].'","ORIGEN":"'.$clid.'","RESULTADO": "'.$resultado.'","DURACION": "'.$fila['billsec'].'"';
					break;
					
				case 'anexo_salida':
					$dst = str_replace('"', '',$fila['dst']);
					$resp .= '"FECHA":"'.$fila['calldate'].'","DESTINO":"'.$dst.'","RESULTADO": "'.$resultado.'","DURACION": "'.$fila['billsec'].'"';
					break;
					
				case 'voz_entrada':
					$resp .= '"ID":'.$fila['id'].',"HORA":"'.$fila['hora'].'","COLA": "'.$cola.'","TELEFONO": "'.$fila['ani'].'","NOMBRE": "'.$fila['cliente'].'","MOTIVO": "'.$fila['motivo'].'","SUB-MOTIVO": "'.$fila['submotivo'].'"';
					break;
			
   				case 'voz_salida':	
					$resp .= '"HORA":"'.$fila['hora'].'","CAMPANA":"'.$fila['campana'].'","TELEFONO": "'.$fila['clid'].'","AGENTE": "'.$fila['agente'].'"';
					break;
					
				case 'correo_entrada':
					$resp .= '"FECHA":"'.$fila['correo_date'].'","COLA":"'.$fila['qname'].'","DE": "'.$fila['correo_from'].'","ASUNTO": "'.$fila['correo_subject'].'","ESTADO": "'.$fila['state'].'"';
					break;

				case 'correo_salida':
					$resp .= '"FECHA":"'.$fila['correo_date'].'","COLA":"'.$fila['qname'].'","PARA": "'.$fila['correo_to'].'","ASUNTO": "'.$fila['correo_subject'].'"';
					break;

				case 'wsp_entrada':
				case 'wsp':
				case 'wsp_salida':
					$resp .= '"HORA":"'.$fila['hora'].'","COLA":"'.$cola.'","CLIENTE": "'.(isset($fila['nombre_cliente']) ? $fila['nombre_cliente'] : '').'","ID_CLIENTE": "'.(isset($fila['id_cliente']) ? $fila['id_cliente'] : '').'","UNIQUEID": "'.(isset($fila['uniqueid']) ? $fila['uniqueid'] : '').'"';
					break;
			}			
			
			$resp .= '}';
				/*			
				
				if ($nombrecampo == 'state') // para el correo_inbound 
				{
					switch ($valorcampo)
					{	
						case '2': $valorcampo='ASIGNADO';
								  break; 
						case '3': $valorcampo='TRABAJANDO';
								  break;
						case '4': $valorcampo='TERMINADO';
								  break;	
						case '6': $valorcampo='PENDIENTE';
								  break;		
					}
                }
				*/		
			
		   if ($i < mysqli_num_rows($result))
			  $resp .= ','; 
			
		   $i++;	
        } //while hay registros
        mysqli_free_result($result);		
		
		$resp .= ']';
		
	} //mysqli_num_rows($result) >0 
	else 
	{
	   write_log('NO hay registros');	
	   $resp .= '[]';	
	}
}
else
{	
   //$tabla .= $result_vacio;	
}

write_log($resp);
echo $resp;
?>