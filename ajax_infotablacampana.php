<?php
$outtabla=$_REQUEST['tabla'];

include("./config_sisma.php");
include './functions/testing.php';

$texto = "SHOW FULL COLUMNS from  ".$db_campaign.".".$outtabla;
$resultado = mysqli_query($link,$texto);
//write_log($texto);
$i=0;
$view=0;
$respuesta='';
while ($fila = mysqli_fetch_assoc($resultado)) 
{
	//if($view)
	$nombrecolumna = $fila['Field'];
	if (substr($nombrecolumna,0,5)=='campo')	
	{	
			$comentario = $fila['Comment'];
			//write_log('comentario='.$comentario);
			if (trim($comentario)!='')
			{
				$miArray = explode(';',$comentario);
				$tipo = $miArray[1];
				$nombre = strtoupper($miArray[0]);
				if ($tipo=='si')
				{	
				   $respuesta=$respuesta.';campo'.$i.','.$nombre;
				}
			}
	}
	
	/*
	if ($fila['Field']=='uniqueid') 
	{
		$view=1;
	}
	*/
	$i++;
}
mysqli_free_result($resultado);

$respuesta=substr($respuesta,1);
//write_log($respuesta);
echo $respuesta;
?>