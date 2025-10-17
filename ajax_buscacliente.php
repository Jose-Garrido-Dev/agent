<?php

$xRut = $_POST['rut'];
$xCallID = $_POST['callid'];
$xCola = $_POST['cola'];
$xNumero = $_POST['numero'];

include("./config_sisma.php");

$texto = "select nombre from ".$db_report.".clientes where rut=".$xRut;
$result = mysqli_query($link, $texto);
$cant = mysqli_num_rows($result);

if ($cant > 0)
{
    $fila=mysqli_fetch_array($result);
	$miselect='<table width="80%" border="0" align="center" cellpadding="0" cellspacing="0">';
	$miselect=$miselect.'<tr><td width="35%"><div align="right" class="Estilo18">CLIENTE EXISTE, USAR '.utf8_encode(strtoupper($fila['nombre'])).' ></div></td><td width="1%"></td><td width="5%"><img src="imagenes/crear2.png" width="40" height="40" onclick="irpagina('."'".$xRut."','".$xCallID."','".$xCola."','".$xNumero."'".')"/></td><td width="58%"><div align="left" class="Estilo18"></div></td></tr>';
	$miselect=$miselect.'</table>';
	mysqli_free_result($result); 
	mysqli_close($link);
}
else
{
	$miselect='<table width="80%" border="0" align="center" cellpadding="0" cellspacing="0">';
	$miselect=$miselect.'<tr><td width="35%"><div align="right" class="Estilo18">CLIENTE NO EXISTE, CREAR CLIENTE ></div></td><td width="1%"></td><td width="5%"><img src="imagenes/crear.png" width="40" height="40" onclick="irpagina('."'no_cliente','".$xCallID."','".$xCola."','".$xNumero."'".')"/></td><td width="58%"><div align="left" class="Estilo18"></div></td></tr>';
	$miselect=$miselect.'</table>';
}
echo $miselect;

?>