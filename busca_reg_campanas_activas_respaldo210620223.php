<?php
if(!isset($_SESSION))
{
    session_name('omegacrm');
    session_start();
}  

include './user_status.php';
include './functions/testing.php';

include($_SERVER['DOCUMENT_ROOT']."/config_omega.php");

write_log('************ busca_reg_campanas_activas ***************** ');
$fono = '0'; 
$respuesta['estado']='0'; // no encontrado

if (isset($_REQUEST['fono'])) 
{
    $fono = $_REQUEST['fono'];
}
write_log('Telefono a Buscar:'.$fono);

$texto = "SELECT * from omega_campaign.campaigns where state='1'";
write_log($texto);
$result = mysqli_query($link,$texto);
$cantidad = mysqli_num_rows($result);
write_log("Cant de Campañas Activas:{$cantidad}");

while ( ($fila = mysqli_fetch_array($result)) && ($respuesta['estado']=='0'))
{
	$id_camp=$fila["id"];
	$tabla = 'tabla_'.$id_camp;
	$texto = "SELECT * from omega_campaign.{$tabla} where fono='{$fono}' limit 1";
	write_log($texto);
	$result2 = mysqli_query($link,$texto);
	$cant_reg = mysqli_num_rows($result2);
	write_log("Cant de Registros con Telefono {$fono}=>{$cant_reg}");
	if ($cant_reg > 0)
	{
		$fila2 = mysqli_fetch_array($result2);
		
		//verifico el estado del registro
		switch ($fila2["state"]) 
		{
			case 'nocontactado':
			case 'sinprocesar':	
				write_log('Registro no actualizado ... obteniendo datos del registro ...');
				$tabla_db='<table class="table Estilo3">
					<thead><tr><td>Nombre Campaña</td><td>Nombre Contacto</td><td>Intentos</td><td></td></tr></thead>
					<tbody><tr><td>'.$fila["name"].'</td><td>'.$fila2["name"].'</td><td>'.$fila2["attempts"].'</td>
					<td><button style="float:right;" type="button" onclick="activar_progresivo('."'{$tabla}','{$fila2["id"]}','{$fila["name"]}','{$id_camp}','{$fila["site"]}','{$fila2["name"]}','{$fila2["attempts"]}','{$fono}'".')" class="button3">&nbsp;USAR&nbsp;</button></td></tr></tbody>
					</table>';
				$respuesta['estado'] = '1';
				//$respuesta['tabla'] = $tabla;
				$respuesta['tabla_db']=$tabla_db; 
				//$respuesta['id_registro'] = $fila2["id"];
				//$respuesta['nombre_campana'] = $fila["name"];
				//$respuesta['id_campana'] = $id_camp;
				//$respuesta['id_sitio_campana'] = $fila["site"];
				//$respuesta['nombre_contacto'] = $fila2["name"];
				//$respuesta['intentos'] = $fila2["attempts"];
				break;
			case 'enproceso':
			case 'contactado':
				write_log("Registro en proceso o contactado, no se puede trabajar ....({$fila2["state"]})");
				
				if ($fila2["state"]=='enproceso')
					$respuesta['estado']='2'; // registro en proceso
				else
					$respuesta['estado']='3'; // contactado
				
				$respuesta['fecha_contacto']=$fila2["datecontact"];
				$texto = "SELECT nombre from sisma.agentes where idagente='{$fila2["agent"]}' limit 1";
				write_log($texto);
				$result3 = mysqli_query($link,$texto);
				$cant_agentes = mysqli_num_rows($result3);
				$fila3 = mysqli_fetch_array($result3);
				write_log("Agentes:{$cant_reg}");
				if ($cant_agentes > 0)
					$respuesta['agente']=$fila3["nombre"]; //envío el nombre del agente que lo procesó
				else
					$respuesta['agente']=$fila2["agent"]; //no lo encuentro en la tabla de agentes, envío su ID

				break;	
			default:
				$respuesta['estado']='0'; 
				break;
		}
	}
}
mysqli_free_result($result);
write_log('Respuesta');
write_log(print_r($respuesta,1));
header('Content-type: application/json');
echo json_encode($respuesta,JSON_UNESCAPED_UNICODE|JSON_UNESCAPED_SLASHES);	
?>