<?PHP
header("Content-type: text/html; charset=ISO-8859-1");

include("./user_status.php");
include './functions/testing.php';
include("./config_sisma.php");

write_log(print_r($_REQUEST,TRUE));
$rut = $_REQUEST['rut'];
$nombre_cliente = $_REQUEST['nombre_cliente'];
$telefono = $_REQUEST['telefono'];
$discado = $_REQUEST['discado'];
$id_random = $_REQUEST['id_random'];
$table = $_REQUEST['outtabla'];
$texto_aux = '';
$valores_aux = $_REQUEST['valores'];

$texto="SELECT * FROM ".$db_report.".".$table." WHERE idreg='".$id_random."'";
$result =  mysqli_query($link,$texto);
write_log($texto);
$existeregistro =  mysqli_num_rows($result);

//mysqli_free_result($result);

if ($existeregistro>0) {
	//Colocar update del registro para agregar el rut, telefono y nombre cliente al registro.
	$update="UPDATE ".$db_report.".".$table." SET `rut`='".$rut."',`cliente`='".$nombre_cliente."' ";
	$update.=" ,estado='".$discado."'"; 

	if (trim($valores_aux) != "")
	{	
		$update .= ",".$valores_aux; 
	}

	
	$update.=" WHERE `idreg`='".$id_random."'";
	write_log($update);
	$result =  mysqli_query($link,$update);
	
} else {
	$texto="INSERT INTO ".$db_report.".".$table." (`idreg`, `ani`, `dnis`, `fecha`, `hora`, `fechahora`, `cliente`, `agente`, `idagente`, `tipo`, `rut`, `estadodial`, `site`".$texto_aux.") ";
	$texto.=" VALUES ('".$id_random."','".$sAnexo."', '".$telefono."', curdate(), curtime(), now(), '".$nombre_cliente."', '".$ejecutivo."', '".$idagente."', 'DISCADO CON RUT', '".$rut."', 'no discado', '".$_SESSION['site']."'".$valores_aux.")";
	$result =  mysqli_query($link,$texto);
	write_log($texto);
}


 mysqli_close($link);
 echo "0";
?>