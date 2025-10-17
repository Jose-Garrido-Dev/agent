<?php
session_name('omegacrm');
session_start();

// TRAE TODA LA INFORMACION DE LAS DISTINTAS TABLAS RELACIONADAS CON LA ATENCION - INFO CLIENTE - MOTIVO - ETC
include($_SERVER['DOCUMENT_ROOT']."/config_omega.php");
include './functions/testing.php';

write_log('');
write_log('Inicio:'.date('H:i:s'));
$data = array();
$interacciones_activas=$_REQUEST['interacciones_activas'];

// variables globales
$nombre = ''; $nombre_apellido = ''; $apellidos = ''; $telefono = ''; $correo = ''; $celular = ''; $idcliente = '';
$motivo=''; $submotivo='';$comentario='';

$consulta_activos = "SELECT * FROM omega_report.interacciones_activas WHERE id='{$interacciones_activas}'";

$result_activos = mysqli_query($link, $consulta_activos);
write_log("Query:".$consulta_activos."/Cant=". mysqli_num_rows($result_activos));	

while($fila_activos = mysqli_fetch_array($result_activos))
{	
	$interacciones['nombre_cliente'] = $fila_activos['nombre_cliente'];
	$interacciones['id_cliente'] = $fila_activos['id_cliente'];
 	$interacciones['tipo_cola'] = $fila_activos['tipo_cola'];
	$interacciones['nombre_cola'] = $fila_activos['nombre_cola'];
	$interacciones['id_cola'] = $fila_activos['id_cola'];
	$interacciones['idsitio'] = $fila_activos['idsitio'];
	$interacciones['nombre_sitio'] = $fila_activos['nombre_sitio'];
	$interacciones['id_gestion'] = $fila_activos['id_gestion'];
	$interacciones['origen'] = $fila_activos['origen']; 
	$interacciones['uniqueid'] = $fila_activos['uniqueid'];
}

obtiene_motivo($interacciones['tipo_cola'], $interacciones['id_gestion']);
$interacciones['motivo'] = $motivo;
$interacciones['submotivo'] = $submotivo;
$interacciones['comentario'] = $comentario;

obtiene_info_cliente($interacciones['id_cliente'],$interacciones['tipo_cola'],$interacciones['origen'],$interacciones['id_cola'],$interacciones['id_gestion']);
$interacciones['nombre'] = $nombre;
$interacciones['apellidos'] = $apellidos;
$interacciones['telefono'] = $telefono;
$interacciones['correo'] = $correo;
$interacciones['celular'] = $celular;

write_log(print_r($interacciones,1));

header('Content-type: application/json');
echo json_encode($interacciones);
write_log('Termino:'.date('H:i:s'));

function obtiene_info_cliente($id_cliente,$tipocola,$origen,$idcola,$idgestion)
{	
	global $nombre,$nombre_apellido,$apellidos,$telefono,$correo,$celular,$idcliente,$link;
	$consulta_datos='';
	
	write_log('function obtiene_info_cliente(IdCliente='.$id_cliente.', TipoCola='.$tipocola.'), Origen('.$origen.'), IdCola('.$idcola.'), IdGestion('.$idgestion.')');
	
	 if ($idcola=='0') // se la transfirió un compañero
	 {
		       // con el ID de Gestion obtengo el origen de la llamada 
			   $consulta_datos = "SELECT ani,id_cliente FROM sismareport.inbound_motivos where id={$idgestion} limit 1";
		 	   write_log($consulta_datos);
			   $result_datos = mysqli_query($link, $consulta_datos);
			   $fila_datos = mysqli_fetch_array($result_datos);
			   $rows = mysqli_num_rows($result_datos);			  		       
			    if ($rows == 1) 
				{
					$origen = $fila_datos['ani'];	
					$id_cliente= $fila_datos['id_cliente'];
			     }
			     mysqli_free_result($result_datos);
		         write_log('Cant:'.$rows.', Origen('.$origen.'),IdCliente('.$id_cliente.')'); 
	}
	
	// Obtiene los datos del cliente		
	if (trim($id_cliente)==trim("")) // no tiene id_cliente ingresado
	{							
		  switch ($tipocola) // campo4 es correo, campo 5 es telefono fijo y campo 6 es celular		
	 	  {
		 		case 1: // inbound voz							
							$consulta_datos = "SELECT * FROM ".$_SESSION["tabla_cliente"]." WHERE campo5='{$origen}' or campo6='{$origen}' limit 1";
							break;
				case 2: // correo inbound
							$consulta_datos = "SELECT * FROM ".$_SESSION["tabla_cliente"]."  WHERE campo4='{$origen}' limit 1";
							break;
		   }
	  }
	  else
	  {	
		    $consulta_datos = "SELECT * FROM ".$_SESSION["tabla_cliente"]." WHERE idcliente='{$id_cliente}' limit 1";
	  }
	
      write_log('Query:'.$consulta_datos);
	  $nombre = 'Desconocido';
	  $nombre_apellido = 'Desconocido';
	  $apellidos = '';
	  $telefono = '';
  	  $correo = '';
	  $celular = '';
	  $idcliente = '';
		   
	  if ($consulta_datos != '')
	  {	
 			$result_datos = mysqli_query($link, $consulta_datos);
			$fila_datos = mysqli_fetch_array($result_datos);
			$rows = mysqli_num_rows($result_datos);				
					
			if ($rows == 1) 
			{
				$nombre = $fila_datos['campo1'];	
				$apellidos = $fila_datos['campo2'];
				$telefono = $fila_datos['campo5'];
				$correo = $fila_datos['campo4'];
				$celular = $fila_datos['campo6'];
				$idcliente = $fila_datos['idcliente'];
				$nombre_apellido = $fila_datos['campo1'] . " " . $fila_datos['campo2'];
			 }
		  	 else
			 { 	
					if (trim($id_cliente)!=trim("")) // registró IDCLIENTE pero no está registrado en la base
					   $idcliente = $id_cliente;
			 }
			 mysqli_free_result($result_datos);
		  
		     write_log('Cant:'.$rows.', Origen('.$origen.'),IdCliente('.$idcliente.'),Nombre_Apellido('.$nombre_apellido.')'); 
	  }
}

function obtiene_motivo($tipocola, $idgestion)
{
      global $motivo, $submotivo,$comentario,$link;
	  
	  write_log('function obtiene_motivo(tipo_cola='.$tipocola.',idgestion='.$idgestion.')');
	  switch ($tipocola) 
	  {
			case 1: //inbound
				$texto_motivo  =   "SELECT motivo,submotivo,comentario FROM sismareport.inbound_motivos WHERE id='{$idgestion}'";
			    write_log($texto_motivo);
				$result_motivo = mysqli_query($link, $texto_motivo);
			    $rows=0;$motivo='';$submotivo='';$comentario='';
			    $rows = mysqli_num_rows($result_motivo);	
			    if ($rows > 0)
				{	
					$filas_motivo = mysqli_fetch_array($result_motivo);
					$motivo = $filas_motivo['motivo'];
					$submotivo = $filas_motivo['submotivo'];					
					$comentario = $filas_motivo['comentario'];
					
				}
			  	write_log('motivo:'.$motivo);
			  	write_log('sub_motivo:'.$submotivo);
			  	write_log('comentario:'.$comentario);
				break;

			case 2: // mail
				$texto_motivo  =   "SELECT motivo,submotivo,comentario FROM sismareport.report_email WHERE id_email_inbound='{$idgestion}' and idagente='{$_SESSION['idagente']}'";
			    write_log($texto_motivo);
				$result_motivo = mysqli_query($link, $texto_motivo);
				$filas_motivo = mysqli_fetch_array($result_motivo);
				$motivo = $filas_motivo['motivo'];
			    write_log('motivo:'.$motivo);
				$submotivo = $filas_motivo['submotivo'];
			    write_log('sub_motivo:'.$submotivo);
				$comentario = $filas_motivo['comentario'];
			    write_log('comentario:'.$comentario);			  
				break;

			case 3: // chat
				$consulta_datos_ = "SELECT motivo,submotivo,comentario from omega_report.chat_inbound where id = '{$idgestion}' ";
			    write_log($consulta_datos_);
				$result_motivo = mysqli_query($link, $consulta_datos_);
				$fila_datos2 = mysqli_fetch_array($result_motivo);
				$motivo = $fila_datos2['motivo'];
			    write_log('motivo:'.$motivo);
				$submotivo = $fila_datos2['submotivo'];
			    write_log('sub_motivo:'.$submotivo);
				//$comentario = $fila_datos2['comentario'];
			    //write_log('comentario:'.$comentario);	
			    $comentario = $fila_datos2['comentario'];
				break;
			  
			case 4: // Whatsapp
				$consulta_datos_ = "SELECT motivo,submotivo,comentario from omega_report.ws_inbound where id = '{$idgestion}' ";
			    write_log($consulta_datos_);
				$result_motivo = mysqli_query($link, $consulta_datos_);
				$fila_datos2 = mysqli_fetch_array($result_motivo);
				$motivo = $fila_datos2['motivo'];
			    write_log('motivo:'.$motivo);
				$submotivo = $fila_datos2['submotivo'];
			    write_log('sub_motivo:'.$submotivo);
				//$comentario = $fila_datos2['comentario'];
			    //write_log('comentario:'.$comentario);	
			    $comentario = $fila_datos2['comentario'];
				break;			  

			case 10: // facebook
				$consulta_datos_ = "SELECT motivo,submotivo,comentario from omega_report.fb_inbound where id = '{$idgestion}' ";
			    write_log($consulta_datos_);
				$result_motivo = mysqli_query($link, $consulta_datos_);
				$fila_datos2 = mysqli_fetch_array($result_motivo);
				$motivo = $fila_datos2['motivo'];
			    write_log('motivo:'.$motivo);
				$submotivo = $fila_datos2['submotivo'];
			    write_log('sub_motivo:'.$submotivo);
				//$comentario = $fila_datos2['comentario'];
			    //write_log('comentario:'.$comentario);	
			    $comentario = $fila_datos2['comentario'];
				break;					  
			/*	
			case 4: // whatsapp
				$consulta_datos_ = "SELECT sisma.motivo.id as idmotivo, omega_report.ws_inbound.motivo as motivo
				FROM omega_report.ws_inbound 
				INNER JOIN sisma.motivo
				ON omega_report.ws_inbound.motivo = sisma.motivo.nombre WHERE omega_report.ws_inbound.id = '{$id_gestion}' ";
			  	write_log($consulta_datos_);
				$result_datos_ = mysqli_query($link, $consulta_datos_);
				$fila_datos2 = mysqli_fetch_array($result_datos_);
				$consulta_datos_1 = "SELECT sisma.submotivo.id as idsubmotivo, omega_report.ws_inbound.submotivo as submotivo
				FROM omega_report.ws_inbound 
				INNER JOIN sisma.submotivo
				ON omega_report.ws_inbound.submotivo = sisma.submotivo.nombre WHERE omega_report.ws_inbound.id ='{$id_gestion}' ";
				$result_datos_1 = mysqli_query($link, $consulta_datos_1);
				$fila_datos3 = mysqli_fetch_array($result_datos_1);
				break;	

			case 5: // outbound asistido no tiene motivo
				break;   

			case 6: // outbound cautivo no tiene motivo
				break;   			
			*/	
		}		
	
	   if (isset($result_motivo) && $result_motivo !== false) {
	       mysqli_free_result($result_motivo);
	   }
}
?>