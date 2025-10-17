<?php
include './functions/testing.php';
include './fuentes.php';
include("./config.php");

$outtabla=$_REQUEST['tabla'];
$id_campana=substr($outtabla,6);
$sql_campana = "select intentos from {$db_campaign}.campaigns where id={$id_campana} limit 1";
$res_campana= mysqli_query($link,$sql_campana);
write_log($sql_campana);
$fila = mysqli_fetch_assoc($res_campana);
$intentos=$fila['intentos'];
write_log('intentos:'.$intentos);
mysqli_free_result($res_campana);

$resp='';
$resp=$resp.'<table id="tablecampana" class="display" width="100%" cellspacing="0" border="0">';
$resp=$resp.'<thead>';
$resp=$resp.'<tr height="30px" bgcolor="EEEFF0">';	

$consulta='fono,name,attempts';
$items=0;
$resp=$resp.'<th><div align="center" class="Estilo3">TELEFONO</div></th>';	
$resp=$resp.'<th><div align="center" class="Estilo3">NOMBRE</div></th>';	
$resp=$resp.'<th><div align="center" class="Estilo3">INTENTOS</div></th>';	

$texto = "SHOW FULL COLUMNS from  ".$db_campaign.".".$outtabla." where field like 'campo%'";
$resultado = mysqli_query($link,$texto);
write_log($texto);
while ($fila = mysqli_fetch_assoc($resultado)) 
{
    $miArray = explode(';', $fila['Comment']);		    
    $consulta=$consulta.','.$fila['Field'];
	$resp=$resp.'<th><div align="center" class="Estilo3">'.strtoupper($miArray[0]).'</div></th>';	
	$items++;
}
mysqli_free_result($resultado);
write_log($consulta);

$resp=$resp.'<th><div align="center" class="Estilo3"></div></th>';	
$resp=$resp.'</tr>';
$resp=$resp.'</thead>';
$resp=$resp.'<tbody>	';

$texto = "select id,".$consulta." from  ".$db_campaign.".".$outtabla." where state='nocontactado' and attempts<".$intentos." and (tipoagenda is null or tipoagenda='')";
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
	$resp=$resp.'<th><div align="center" class="Estilo4">'.$fila['fono'].'</div></th>';	
	$resp=$resp.'<th><div align="center" class="Estilo4">'.$fila['name'].'</div></th>';	
	$resp=$resp.'<th><div align="center" class="Estilo4">'.$fila['attempts'].'</div></th>';	
	$fono=$fila['fono'];
	for ($i=0;$i<=$items;$i++)	     	
	{	
		if ($i==0)
			$id_reg=$fila['id'];
		else
		{
			$var='campo'.$i;
			//write_log('campo'.$i.':'.$fila['$var']);
			$resp=$resp.'<th><div align="center" class="Estilo4">'.$fila['$var'].'</div></th>';	
		}
		
	}
	$resp=$resp.'<th><div align="center" class="Estilo4"><button type="button" onclick="cautivo_seleccionado('."'".$outtabla."'".','."'".$id_reg."'".','."'".$fono."'".')">Seleccionar</button></div></th>';	
	$resp=$resp.'</tr>'; 
	$j++;
}
mysqli_free_result($result);   
mysqli_close($link);

$resp=$resp.'</tbody>';
$resp=$resp.'</table>';
echo $resp;
?>
