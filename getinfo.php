<?php 
session_name('omegacrm');
session_start();

include("./config_sisma.php");
include './functions/testing.php';
$idcliente=$_GET["idcliente"];
$tipo_cola=$_GET["tipocola"];
$origen=$_GET["origen"];
write_log('*************   GETINFO ******************');
write_log('idcliente:'.$idcliente);
write_log('tipo_cola:'.$tipo_cola);
write_log('origen:'.$origen);

// Obtiene los datos del cliente
if ( (trim($idcliente)==trim("")) || ($idcliente=='null') || (strlen($idcliente) == 0)) // empresa no solicita id_cliente
{		
		$idcliente='';
	
		switch ($tipo_cola) 
		{
				
				case 1: // inbound
				    // campo 5 es telefono fijo y campo 6 es celular
					$consulta_datos = "SELECT * FROM ".$_SESSION["tabla_cliente"]." WHERE campo5='".$origen."' or campo6='".$origen."' limit 1";
					break;
				case 2: //correo
				    if ($_SESSION["integracion_ws"] == '0') // no tiene integracion con WS 
				    	$consulta_datos = "SELECT * FROM ".$_SESSION["tabla_cliente"]." WHERE campo4='".$origen."' limit 1";
					else
						// aqui debería consumir el ws por correo
						$consulta_datos = "SELECT * FROM ".$_SESSION["tabla_cliente"]." WHERE campo4='".$origen."' limit 1";
					break;
		}
}
else
{	    
		switch ($tipo_cola) 
		{
			//	case 1: // inbound voz, el IVR lo valida en el web service y lo inserta en la tabla
			case 2: // Debería consumir el WS de ID de cliente e insertarlo en la tabla
					
					break;
		}
	
		$consulta_datos = "SELECT * FROM ".$_SESSION["tabla_cliente"]." WHERE idcliente='".$idcliente."' limit 1";
}
$result_datos = mysqli_query($link, $consulta_datos);
$rows = mysqli_num_rows($result_datos);
write_log($consulta_datos.'/cant=:'.$rows);

if ($rows >= 1) 
{
	    echo '<table class="table table-borderless"><tbody>';
		while($fila_datos = mysqli_fetch_array($result_datos))
		{ 
		     foreach ($_SESSION['contactos'] as $v1=>$v2) 
			 {
				  $img='';
				  //write_log($v2['field']); 
				  if ($v2['field']=='idcliente')
				  {					
					$img='&nbsp;&nbsp;<img id="copiar_rut" src="imagenes/copiar.png" style="cursor: pointer;" width="25" height="25" border="0" onClick="copiar('."'".$fila_datos[$v2['field']]."'".')"/>';
					//write_log($img);  
				  }
				 
				  echo '<tr>';
				  echo '<td widht="30%"><strong class="Estilo4">'.$v2['campo'].$img.'</strong></td><td widht="1%">=</td><td class="Estilo3"  widht="69%">'.$fila_datos[$v2['field']].'</td>';	  
				  echo '</tr>';
              }
		      
		 } 		
		 echo '</tbody></table>';
}
else
{
	if (trim($idcliente)==trim("")) // empresa no solicita id_cliente
	{	        	
		?>
        <table><tbody>   
		<tr>
		<td class="Estilo4" colspan="3"><?php echo "NO INGRESA ID DE CLIENTE.";?></td>
		</tr>
		<tbody></table>	
		<?php 
	}
	else
	{	
		?>
		<table><tbody>   
		<tr height="30">
		<td class="Estilo4" colspan="3"><?php echo "ID DE CLIENTE NO SE ENCUENTRA REGISTRADO.";?></td>
		</tr>
		<tr height="30">
		<td class="Estilo4" colspan="3"><?php echo $idcliente;?></td>
		</tr>
		<tr height="30">
		<td class="Estilo4" colspan="3">
		<img src="imagenes/copiar.png" style="cursor: pointer;" width="25" height="25" border="0" onClick="copiar('<?php echo $idcliente; ?>')"/>  
		</td>
		</tr>
        <tbody></table>	
		<?php 
	}
}
?>