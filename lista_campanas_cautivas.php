<?php
session_name('omegacrm');
session_start();

include './functions/testing.php';
include("./config.php");

$idagente = $_SESSION['idagente'];
$jsondata = array();

write_log('** LISTA_CAMPANAS_CAUTIVAS  *************************************************');
//valido si ya tiene un registro de campaña cautiva tomado
$texto = "select id from omega_report.interacciones_activas where id_agente='{$idagente}' and tipo_cola=6";
write_log($texto);
$result = mysqli_query($link,$texto); 
write_log('cant:'.mysqli_num_rows($result));
if (mysqli_num_rows($result) <= 0 ) //no tiene registro cautivo asignado
{
		$resp='';
		$resp=$resp.'<table id="tablecampana" class="display" width="100%" cellspacing="0" border="0">';
		$resp=$resp.'<thead>';
		$resp=$resp.'<tr height="30px" bgcolor="EEEFF0">';	
		$resp=$resp.'<th><div align="center" class="Estilo3">CAMPAÑA</div></th>';	
		$resp=$resp.'<th><div align="center" class="Estilo3">REGISTROS</div></th>';	
		$resp=$resp.'<th><div align="center" class="Estilo3"></div></th>';	
		$resp=$resp.'</tr>';
		$resp=$resp.'</thead>';
		$resp=$resp.'<tbody>	';

		// REVISA SI EXISTEN REGISTROS DE CAMPAÑA CAUTIVA LISTA PARA DISCAR Y ACTUALIZA EL ICONO
		$texto = "SELECT `id`,`name`,`intentos`,`prioridad` FROM omega_campaign.campaigns ";
		$texto.= "WHERE campaigns.state = '1' AND campaigns.type = 'CAUTIVO_LISTA' order by prioridad asc";
		$result = mysqli_query($link,$texto); 
		$items = mysqli_num_rows($result);
		write_log($texto);
		write_log("Existen $items campanas outbound cautivo-lista habilitadas");

		$j=1;
		$conregistros=0;
	    $prioridad_total=0;
		if ($items>0) 
		{
				$datetimeactual = date("Y/m/d G:i:s");
				while ($fila = mysqli_fetch_assoc($result)) 
				{
					$idtabla = $fila['id'];
					$nombrecampana = $fila['name'];
					$intentos =  $fila['intentos'];
					$prioridad =  $fila['prioridad'];
					$nombrecampana = substr($nombrecampana,(strpos($nombrecampana,'_')+1));
					$items2=0;
					$texto2 = "SELECT count(*) as cant FROM omega_campaign.tabla_".$idtabla." where state != 'contactado' and agent='".$idagente."' and attempts<{$intentos} order by datecontact asc limit 1";
					write_log($texto2);
					$result2 = mysqli_query($link,$texto2);
					$fila2 = mysqli_fetch_assoc($result2);
					$items2 = $fila2['cant'];
					write_log('Registros:'.$items2);
					if (($items2 > 0) && (($prioridad_total==0) || ($prioridad_total==$prioridad)) )
					{
						if ($prioridad_total==0)
						    $prioridad_total=$prioridad;
						
						if ($j%2==0)
						   $color='EFEFEF';
						else
							$color='FFFFFF';

						write_log("Existen registros para el agente en campana " . $idtabla);
						$resp=$resp.'<tr height="30px" bgcolor="'.$color.'">';
						$resp=$resp.'<th><div align="center" class="Estilo4">'.$nombrecampana.'</div></th>';	
						$resp=$resp.'<th><div align="center" class="Estilo4">'.$items2.'</div></th>';	
						$resp=$resp.'<th><div align="center" class="Estilo4"><button type="button" onclick="selecciona_campana_cautiva('."'tabla_".$idtabla."','".$nombrecampana."'".')">Seleccionar</button></div></th>';	
						$resp=$resp.'</tr>';	
						$j++;
						$conregistros++;
					}

					mysqli_free_result($result2);
				}
				mysqli_free_result($result);
		}

		mysqli_close($link);
		$resp=$resp.'</tbody>';
		$resp=$resp.'</table>';
		//write_log($conregistros.$resp);
		$jsondata['resp'] = $conregistros;
		$jsondata['info'] = $resp;
		//write_log ($resp);
		header('Content-type: application/json; charset=utf-8');
		echo json_encode($jsondata);
}
else
{	
		$jsondata['resp'] = -1;
		header('Content-type: application/json; charset=utf-8');
		echo json_encode($jsondata);	   
}
?>
