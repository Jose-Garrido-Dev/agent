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
$tabla_db='<table class="table Estilo3">
<thead><tr><td align="center">NOMBRE CAMPAÑA</td><td align="center">ESTADO</td><td align="center">ACCION</td><td></td></tr></thead>
<tbody>';
/*
<tr><td>'.$fila["name"].'</td><td>'.$fila2["name"].'</td><td>'.$fila2["attempts"].'</td>
<td><button style="float:right;" type="button" onclick="activar_progresivo('."'{$tabla}','{$fila2["id"]}','{$fila["name"]}','{$id_camp}','{$fila["site"]}','{$fila2["name"]}','{$fila2["attempts"]}','{$fono}'".')" class="button3">&nbsp;USAR&nbsp;</button></td></tr></tbody>
					</table>
*/

if (isset($_REQUEST['fono'])) 
{
    $fono = $_REQUEST['fono'];
}
write_log('Telefono a Buscar:'.$fono);

$texto = "SELECT id,name,type from omega_campaign.campaigns where state='1'";
write_log($texto);
$result = mysqli_query($link,$texto);
$cantidad = mysqli_num_rows($result);
write_log("Cant de Campañas Activas:{$cantidad}");

if ($cantidad > 0)
{
	while ($fila = mysqli_fetch_array($result))
	{
		$id_camp=$fila["id"];
		$nombre_camp=$fila["name"];
		$tipo_camp=$fila["type"];
		
		$tabla = 'tabla_'.$id_camp;
		$texto = "SELECT * from omega_campaign.{$tabla} where fono='{$fono}'";
		write_log($texto);
		$result2 = mysqli_query($link,$texto);
		$cant_reg = mysqli_num_rows($result2);
		write_log("Cant de Registros con Telefono {$fono}=>{$cant_reg}");
		if ($cant_reg > 0)
		{
			$respuesta['estado']='1';
			
			while ($fila2 = mysqli_fetch_array($result2))
			{			
				$id_reg = $fila2["id"];  
				$estado_reg = $fila2["state"];

				$tabla_db .= '<tr>';
				$tabla_db .= '<td>'.$nombre_camp.'</td>';
				$tabla_db .= '<td align="center">'.$fila2["state"].'</td>';
				if (($estado_reg !='contactado') and ($estado_reg != 'enproceso'))
					$tabla_db .= '<td align="center"><button style="float:right;" type="button" onclick="tomar_registro_cmp('."'{$id_camp}','{$id_reg}'".')" class="button3">&nbsp;ABRIR REGISTRO&nbsp;</button></td></tr>';
				else
					$tabla_db .= '<td align="center">&nbsp;</td></tr>';
			}
		}
	}	
}
mysqli_free_result($result);
$tabla_db .= '</tbody></table>';
$respuesta['tabla_db']=$tabla_db; 

write_log('Respuesta');
write_log(print_r($respuesta,1));
header('Content-type: application/json');
echo json_encode($respuesta,JSON_UNESCAPED_UNICODE|JSON_UNESCAPED_SLASHES);	
?>