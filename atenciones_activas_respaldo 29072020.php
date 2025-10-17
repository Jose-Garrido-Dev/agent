<?php
include("./config_sisma.php");
include './functions/testing.php';
session_name('omegacrm');
session_start();
?>
<table class="table">
<tbody>
<?php 
$consulta_activos = "SELECT * FROM omega_report.interacciones_activas_2 WHERE id_agente='".$_REQUEST['idagente']."'  order by hora_fecha desc";
write_log('');	
$result_activos = mysqli_query($link, $consulta_activos);
write_log("Query:".$consulta_activos."/Cant=". mysqli_num_rows($result_activos));	
while($fila_activos = mysqli_fetch_array($result_activos)): 
 	    $tipo_cola = $fila_activos['tipo_cola'];
		write_log("ID_Gestion(".$fila_activos['id_gestion']."),Tipo_Cola(".$tipo_cola.")");
	    switch ($tipo_cola) 
		{
			case 1: // inbound
				$texto_inb  =   "SELECT motivo,submotivo FROM sismareport.inbound_motivos   WHERE id = '". $fila_activos['id_gestion'] ."'";
				$result_inb = mysqli_query($link, $texto_inb);
				$filas = mysqli_fetch_array($result_inb);
				$fila_datos2 = $filas['motivo'];
				$fila_datos3 = $filas['submotivo'];
				$nuevos[]=$fila_activos['id_gestion'];
				break;

			case 2: // outbound
				break;

			case 3: // chat
				$consulta_datos_ = "SELECT sisma.motivo.id as idmotivo, omega_report.chat_inbound.motivo as motivo
				FROM omega_report.chat_inbound 
				INNER JOIN sisma.motivo
				ON omega_report.chat_inbound.motivo = sisma.motivo.nombre WHERE omega_report.chat_inbound.id = '". $fila_activos['id_gestion'] ."' ";
				$result_datos_ = mysqli_query($link, $consulta_datos_);
				$fila_datos2 = mysqli_fetch_array($result_datos_);
				$consulta_datos_1 = "SELECT sisma.submotivo.id as idsubmotivo, omega_report.chat_inbound.submotivo as submotivo
				FROM omega_report.chat_inbound 
				INNER JOIN sisma.submotivo
				ON omega_report.chat_inbound.submotivo = sisma.submotivo.nombre WHERE omega_report.chat_inbound.id ='". $fila_activos['id_gestion'] ."' ";
				$result_datos_1 = mysqli_query($link, $consulta_datos_1);
				$fila_datos3 = mysqli_fetch_array($result_datos_1);
				break;
				
			case 4: // whatsapp
				$consulta_datos_ = "SELECT sisma.motivo.id as idmotivo, omega_report.ws_inbound.motivo as motivo
				FROM omega_report.ws_inbound 
				INNER JOIN sisma.motivo
				ON omega_report.ws_inbound.motivo = sisma.motivo.nombre WHERE omega_report.ws_inbound.id = '". $fila_activos['id_gestion'] ."' ";

				$result_datos_ = mysqli_query($link, $consulta_datos_);
				$fila_datos2 = mysqli_fetch_array($result_datos_);
				$consulta_datos_1 = "SELECT sisma.submotivo.id as idsubmotivo, omega_report.ws_inbound.submotivo as submotivo
				FROM omega_report.ws_inbound 
				INNER JOIN sisma.submotivo
				ON omega_report.ws_inbound.submotivo = sisma.submotivo.nombre WHERE omega_report.ws_inbound.id ='". $fila_activos['id_gestion'] ."' ";
				$result_datos_1 = mysqli_query($link, $consulta_datos_1);
				$fila_datos3 = mysqli_fetch_array($result_datos_1);
				break;
		}	
	
	
	   
	    // Obtiene los datos del cliente
		
	    if (trim($fila_activos['id_cliente'])==trim("")) // empresa no solicita id_cliente
		{	
			switch ($tipo_cola) 
			{
				case 1: // inbound
				    // campo 5 es telefono fijo y campo 6 es celular
					$consulta_datos = "SELECT * FROM sismareport.contactos  WHERE campo5='".$fila_activos['origen']."' or campo6='".$fila_activos['origen']."' limit 1";
					break;
			}
		}
	    else
		{	
			    $consulta_datos = "SELECT * FROM sismareport.contactos  WHERE idcliente='".$fila_activos['id_cliente']."' limit 1";
		}
		$result_datos = mysqli_query($link, $consulta_datos);
		$fila_datos = mysqli_fetch_array($result_datos);
		$rows = mysqli_num_rows($result_datos);
	
	    $nombres = 'Desconocido';
	    $nombre_apellido = 'Desconocido';
	    $apellidos = '';
	    $telefono = '';
	    $correo = '';
	    $celular = '';
	    $direccion = '';
	    $idcliente = '';
	    
		if ($rows == 1) 
		{
	     	$nombres = $fila_datos['nombres'];	
			$apellidos = $fila_datos['apellidos'];
			$telefono = $fila_datos['telefono'];
			$correo = $fila_datos['correo'];
			$celular = $fila_datos['celular'];
			$direccion = $fila_datos['direccion'];
			$idcliente = $fila_datos['id'];
			$nombre_apellido = $fila_datos['nombres'] . " " . $fila_datos['apellidos'];
		}

		mysqli_free_result($result_datos);
 ?>
        <tr>
		<td> 
		
		<a href="#" onclick="usuario_click('<?php echo $fila_activos['id_cliente'];?>','<?php echo $nombres; ?>','<?php echo $apellidos; ?>','<?php echo $telefono; ?>','<?php echo $correo; ?>','<?php echo $direccion; ?>','<?php echo $celular; ?>','<?php echo $fila_activos['nombre_cola'];?>','<?php echo $fila_activos['tipo_cola'];?>','<?php echo $fila_activos['id'];?>','<?php echo $idcliente; ?>','<?php echo $fila_activos['origen']; ?>','<?php echo $fila_activos['uniqueid']; ?>','<?php echo $fila_activos['id_gestion']; ?>','<?php echo $fila_datos2['motivo']; ?>','<?php echo $fila_datos3['submotivo']; ?>','<?php echo $fila_activos['id_cola'];?>')">

<?php
	    switch ($tipo_cola) 
		{
			case 1: // inbound
				echo '<img style="float:left; margin-top: 2px; margin-left: 6px;" src="imagenes/fono_40px.png" alt="User Avatar"  width="30px"/>';
				break;

			case 2: // outbound
				echo '<img style="float:left; margin-top: 2px; margin-left: 6px;" src="imagenes/mail_40px.png" alt="User Avatar"  width="30px"/>';
				break;

			case 3: // chat
				echo '<img style="float:left; margin-top: 2px;  margin-left: 6px;" src="imagenes/chat_40px.png" alt="User Avatar"  width="30px"/>';
				break;
				
			case 4: // whatsapp
				echo '<img style="float:left; margin-top: 2px; margin-left: 6px;" src="imagenes/whatsappp.png" alt="User Avatar"  width="30px"/>';
				break;
		}
			
		$nombre_cola = $fila_activos['nombre_cola'];
		$nombre_cola = substr($nombre_cola,strpos($nombre_cola,'_')+1);
		$fecha = strtotime($fila_activos['fecha']);
		$fecha = date("d-m-Y",$fecha);	
?>		
			  
		<h5 class="Estilo3" style="float:left; margin-left: 10px;">
           <strong><?php echo $nombre_apellido;?></strong>
        </h5> 
        <br><br>
        <h5 class="Estilo3" style="border-radius: 10px; background-color: #D8D9DD; margin-top:-6px; float:left; margin-left: 5px;">&nbsp;&nbsp;&nbsp;<?php echo $nombre_cola;?>&nbsp;&nbsp;&nbsp;
        </h5>
 
        <h5 class="Estilo3" style="float:right;  margin-top:-6px;">
        <!--
        <span style="float:left;" class="glyphicon glyphicon-calendar" aria-hidden="true"></span>&nbsp;<?php echo $fecha." 	"; ?>
        -->
        </h5>
        &nbsp;&nbsp;        
        <h5 class="Estilo3" style="float:right;  margin-top:-6px;">
        <!--
        <span style="float:left;" class="glyphicon glyphicon-time" aria-hidden="true"></span>&nbsp;<?php echo $fila_activos['hora'] . " |"; ?>
        -->
        <span style="float:left;" class="glyphicon glyphicon-time" aria-hidden="true"></span>&nbsp;<?php echo $fila_activos['hora']; ?>

        &nbsp;
        </h5>
        
		<!-- <div  style="border-radius: 10px; height:18px;  width:270px; ">
		<img data-toggle="tooltip" data-placement="bottom" title="<?php echo " " . $fila_activos['nombre_cola'] . " |  " . $fila_activos['nombre_sitio']; ?>" style="float:right;  margin-top: -2px; margin-right: -17px;" src="imagenes/info.png" alt="User Avatar"  width="20px"/>
		</div> -->
<?php
		/* REVISAR CUANDO PASE A PRODUCCION EL CHAT 	
		if ($fila_activos['tipo_cola'] == "3") 
		{
			echo " <span width='20px'  style='margin-top:-18px;float:right; background: #84C50D;' class='badge badge-pill badge-danger Estilo33'></span>";
		
			$texto_count1 = "SELECT estado_cliente FROM omega_report.chats WHERE `uniqueid` = '" .$fila_activos['uniqueid']."'";
			$result_count1 = mysqli_query($link, $texto_count1);

			$fila_count1 = mysqli_fetch_array($result_count1);

			if ($fila_count1['estado_cliente'] == 1) 
			{
				echo " <span width='20px'  style='margin-top:-17px;float:right;margin-right:50px; color:#84C50D' class='Estilo33'>Escribiendo...</span>";

				$texto_count = "SELECT COUNT(id) FROM omega_report.chat_message WHERE `uniqueid` = '" .$fila_activos['uniqueid']."'  AND tipo = 1 AND estado_mensaje = 1";
				$result_count = mysqli_query($link, $texto_count);

				$fila_count = mysqli_fetch_array($result_count);
				if ($fila_count['COUNT(id)'] != 0) 
				{
					echo " <span width='20px'  style='margin-top:-12px;float:right; background: #84C50D;' class='badge badge-pill badge-danger Estilo33'> ". $fila_count['COUNT(id)'] . "</span>";
				}
			}
			else
			{
				$texto_count = "SELECT COUNT(id) FROM omega_report.chat_message WHERE `uniqueid` = '" .$fila_activos['uniqueid']."'  AND tipo = 1 AND estado_mensaje = 1";
				$result_count = mysqli_query($link, $texto_count);

				$fila_count = mysqli_fetch_array($result_count);
				if ($fila_count['COUNT(id)'] != 0) {
				echo " <span width='20px'  style='margin-top:-12px;float:right; background: #84C50D;' class='badge badge-pill badge-danger Estilo33'> ". $fila_count['COUNT(id)'] . "</span>";
				}
			}
	 	}
		*/
?>
</a>
</td>
</tr>
<?php
endwhile; 
//write_log('Nuevos:'.print_r($nuevos,true));
//write_log('Antiguos:'.print_r($antiguos,true));
	
$resultado = array_diff($_SESSION['antiguos'], $nuevos); //obtiene los llamados terminados,los que están en antiguos y no en nuevos
if (!(empty($resultado))) // existen llamados terminados
{
	write_log('llamado '.$resultado[0].' terminado');
}	
	
$_SESSION['antiguos']=$nuevos;
unset($nuevos);
?>
</tbody>
</table>