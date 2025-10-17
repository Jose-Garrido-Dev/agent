<?PHP
session_name('omegacrm');
session_start();

header("Content-type: text/html; charset=ISO-8859-1");

if (isset($_POST['exten']) and strlen($_POST['exten'])>=4) {
	include("./user_status.php");
    include './functions/testing.php';
	$sEjecutivo = $_SESSION['nombre'];
	$anexo = $_SESSION['anexo'];
	$idagente = $_SESSION['idagente'];
//	$context = $_SESSION['context'];
	$context = 'OUT_RUT';
	$exten=$_POST['exten'];
	$id_random=date("Ymdhis").rand(1,1000000).rand(1,1000000);
	$rut=$_POST['rut'];
	$nombre_cliente=utf8_decode($_POST['nombre_cliente']);
	$table='outbound';

	write_log(print_r($_POST,TRUE));
	write_log(print_r($_SESSION,TRUE));

	include("./config_sisma.php");

	$tipo_anexo = $_SESSION['tipo_anexo'];
	$texto = "select * from queue_member_table where interface='".$tipo_anexo.$anexo."' and membername='".$idagente."' limit 1";
	$result = mysqli_query($link, $texto);
	write_log($texto);
	$items = mysqli_num_rows($result);

	//mysqli_free_result($result);

	if ($items>0) 
	{
//Revisa si el id_random existe en outbound. Si existe lo actualiza, si no existe lo crea
		$texto="SELECT * FROM ".$db_report.".".$table." WHERE idreg='".$id_random."'";
		$result = mysqli_query($link, $texto);
		write_log($texto);
		$existeregistro = mysqli_num_rows($result);
		write_log('CANT:'.$existeregistro);
		//mysqli_free_result($result);
		
		if ($existeregistro>0) {
			//Colocar update del registro para agregar el rut, telefono y nombre cliente al registro.
			$update="UPDATE ".$db_report.".".$table." SET `rut`='".$rut."',`ani`='".$anexo."',`dnis`='".$exten."',`cliente`='".$nombre_cliente."' ";
			$update.=" ,fecha=curdate(),hora=curtime(),fechahora=now(),agente='".$sEjecutivo."',idagente='".$idagente."', tipo='DISCADO CON RUT' "; 
			$update.=" WHERE `idreg`=".$id_random;
			write_log($update);
			$result = mysqli_query($link, $update);
			
		} else {
			$texto="INSERT INTO ".$db_report.".".$table." (`idreg`, `ani`, `dnis`, `fecha`, `hora`, `fechahora`, `cliente`, `agente`, `idagente`, `tipo`, `rut`, `site`) ";
			$texto.=" VALUES ('".$id_random."','".$anexo."', '".$exten."', curdate(), curtime(), now(), '".$nombre_cliente."', '".$sEjecutivo."', '".$idagente."', 'DISCADO CON RUT', '".$rut."', '".$_SESSION['site']."')";
			write_log($texto);
			$result = mysqli_query($link, $texto);
		}

		require_once('./phpagi-asmanager.php');
		$asm = new AGI_AsteriskManager();

		if ($asm->connect($MANAGER_HOST,$MANAGER_USER,$MANAGER_SECRET)) 
		{
			$channel = $tipo_anexo.$anexo;

			$call = $asm->send_request('Originate',array('Channel'=>$channel,'Exten'=>$exten,'Context'=>$context,'Priority'=>'1','Callerid'=>'Omega_Agent_Discado_Rut','Variable'=>'idagente='.$idagente.',anexoagente='.$anexo.',idregistro='.$id_random.',table='.$table));
			$asm->disconnect();

			write_log($channel);
			write_log($exten);
			write_log($context);
		}
		
		
	} else {
		write_log('Agente no ingresado o Anexo no corresponde');
	}

	mysqli_close($link);
}
echo $id_random;
?>