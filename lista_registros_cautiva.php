<?php
session_name('omegacrm');
session_start();

include './functions/testing.php';
include("./config.php");

$idagente = $_SESSION['idagente'];

write_log('** LISTA_REGISTROS_CAUTIVA  *************************************************');
//valido si ya tiene un registro de campaña cautiva tomado
$texto = "select id from omega_report.interacciones_activas where id_agente='{$idagente}' and tipo_cola=6";
write_log($texto);
$result = mysqli_query($link,$texto); 
write_log('cant:'.mysqli_num_rows($result));

if (mysqli_num_rows($result) <= 0 ) //no tiene registro cautivo asignado
{
		$outtabla=$_REQUEST['tabla'];
		$id_campana=substr($outtabla,6);
		$sql_campana = "select intentos,name from {$db_campaign}.campaigns where id={$id_campana} limit 1";
		$res_campana= mysqli_query($link,$sql_campana);
		write_log($sql_campana);
		$fila = mysqli_fetch_assoc($res_campana);
		$intentos=$fila['intentos'];
		$nombre_camp=$fila['name'];
		$nombre_camp=substr($nombre_camp,strpos($nombre_camp,'_')+1);
		write_log('intentos:'.$intentos);
		write_log('nombre:'.$nombre_camp);
		mysqli_free_result($res_campana);

		$jsondata = array();

		$resp='';
		$resp=$resp.'<table id="tablecampana" class="display" width="100%" cellspacing="0" border="0">';
		$resp=$resp.'<thead>';
		$resp=$resp.'<tr height="30px" bgcolor="EEEFF0">';	

		$consulta='fono,name,attempts';
		$items=0;
		$resp=$resp.'<th><div align="center" class="Estilo3">TELEFONO</div></th>';	
		$resp=$resp.'<th><div align="center" class="Estilo3">NOMBRE</div></th>';	
		$resp=$resp.'<th><div align="center" class="Estilo3">INTENTOS</div></th>';	
        $resp=$resp.'<th><div align="center" class="Estilo3">&nbsp;&nbsp;&nbsp;</div></th>';	
		$texto = "SHOW FULL COLUMNS from  ".$db_campaign.".".$outtabla." where field like 'campo%'";
		$resultado = mysqli_query($link,$texto);
		write_log($texto);
		while ($fila = mysqli_fetch_assoc($resultado)) 
		{
			$miArray = explode(';', $fila['Comment']);	
			if ($miArray[1]=='mi')
			{	
				$consulta=$consulta.','.$fila['Field'];
				$resp=$resp.'<th><div align="center" class="Estilo3">'.strtoupper($miArray[0]).'</div></th>';	
				$resp=$resp.'<th><div align="center" class="Estilo3"&nbsp;&nbsp;&nbsp;</div></th>';
				$items++;
			}	
		}
		mysqli_free_result($resultado);
		write_log($consulta);
	    $resp=$resp.'<th><div align="center" class="Estilo3">&nbsp;&nbsp;&nbsp;</div></th>';
	    $resp=$resp.'<th><div align="center" class="Estilo3">&nbsp;&nbsp;&nbsp;</div></th>';
		$resp=$resp.'</tr>';
		$resp=$resp.'</thead>';
		$resp=$resp.'<tbody>	';

		$texto = "select id,".$consulta." from  ".$db_campaign.".".$outtabla." where ((state='nocontactado' or state='sinprocesar' or state='enproceso') and agent='".$idagente."') and (attempts<".$intentos.")  order by datecontact";

		$result = mysqli_query($link, $texto); 
		write_log($texto);
		$j=1;
		while($fila=mysqli_fetch_assoc($result)) 
		{
			if ($j%2==0)
			   $color='EFEFEF';
			else
				$color='FFFFFF';
			$resp=$resp.'<tr height="30px" bgcolor="'.$color.'">';
			$resp=$resp.'<th><div align="center" class="textotabla">'.$fila['fono'].'</div></th>';	
			$resp=$resp.'<th><div align="center" class="textotabla">'.$fila['name'].'</div></th>';	
			$resp=$resp.'<th><div align="center" class="textotabla">'.$fila['attempts'].'</div></th>';	
			$resp=$resp.'<th><div align="center" class="Estilo3">&nbsp;&nbsp;&nbsp;</div></th>';
			$fono=$fila['fono'];
			$contacto=$fila['name'];
			for ($i=0;$i<=$items;$i++)	     	
			{	
				if ($i==0)
					$id_reg=$fila['id'];
				else
				{
					$var='campo'.$i;
					write_log('campo'.$i.':'.$fila[$var]);
					$resp=$resp.'<th><div align="center" class="textotabla">'.$fila[$var].'</div></th>';	
					$resp=$resp.'<th><div align="center" class="Estilo3">&nbsp;&nbsp;&nbsp;</div></th>';
				}

			}
			$resp=$resp.'<th><div align="center"><button type="button" onclick="cautivo_seleccionado('."'".$outtabla."'".','."'".$id_reg."'".','."'".$fono."','".$contacto."','".$fila['attempts']."'".')">Seleccionar</button></div></th>';
			$resp=$resp.'<th><div align="center" class="Estilo3">&nbsp;&nbsp;&nbsp;</div></th>';
			$resp=$resp.'</tr>'; 
			$j++;
		}
		mysqli_free_result($result);   
		mysqli_close($link);

		$resp=$resp.'</tbody>';
		$resp=$resp.'</table>';
	    echo $resp;
}
else
	    echo 2; 
?>
