<?php 
include("./user_status.php");
include './functions/testing.php';
include("./config_sisma.php");
write_log('ORIGINATE');

$sEjecutivo = $_SESSION['nombre'];
$anexo = $_SESSION['anexo'];
$idagente = $_SESSION['idagente'];
$context = $_SESSION['context'];
write_log($sEjecutivo.'/'.$anexo.'/'.$idagente.'/'.$context);

$outid  = $_REQUEST['outid'];
$outidtabla = $_REQUEST['outidtabla'];
$outtabla = $_REQUEST['outtabla'];
$id_random=$_POST['id_random'];
write_log($outid.'/'.$outidtabla.'/'.$outtabla.'/'.$id_random);

$texto = "SELECT * FROM ".$db_campaign.".campaigns where id=".$outidtabla;
write_log($texto);
$result = mysqli_query($link, $texto);
$fila = mysqli_fetch_assoc($result);
$outnamecampaign = $fila['name']; 
$sitiocampana=$fila['site'];
mysqli_free_result($result);
write_log($outnamecampaign.'/'.$sitiocampana);

$texto = "select * from queue_member_table where interface='PJSIP/".$anexo."' and membername='".$idagente."' limit 1";
write_log($texto);
$result = mysqli_query($link, $texto);
$items = mysqli_num_rows($result);

mysqli_free_result($result);

if ($items>0) {

	if (isset($_POST['exten'])) {
		$exten = trim($_POST['exten']);
		
//Revisa si el id_random existe en outbound. Si existe lo actualiza, si no existe lo crea
		$texto="SELECT * FROM ".$db_report.".outbound WHERE idrandom='".$id_random."'";
		$result = mysqli_query($link, $texto);
		write_log($texto);
		$existeregistro = mysqli_num_rows($result);

		mysqli_free_result($result);
		
		if ($existeregistro>0) {
			//Colocar update del registro para agregar el rut, telefono y nombre cliente al registro.
			$update="UPDATE ".$db_report.".outbound SET `ani`='".$anexo."',`dnis`='".$exten."' ";
			$update.=" ,fecha=curdate(),hora=curtime(),fechahora=now(),agente='".$sEjecutivo."',idagente='".$idagente."', tipo='ASISTIDO',idreg='{$outid}'"; 
			$update.=" WHERE `idrandom`='".$id_random."'";
			$result = mysqli_query($link, $update);
			write_log($update);
		} else {
			$texto="INSERT INTO ".$db_report.".outbound (`idrandom`, `ani`, `dnis`, `fecha`, `hora`, `fechahora`, `agente`, `idagente`, `tipo`,`campana`,`idcampana`,`site`,`idreg`) ";
			$texto.=" VALUES ('".$id_random."','".$anexo."', '".$exten."', curdate(), curtime(), now(), '".$sEjecutivo."', '".$idagente."', 'ASISTIDO', '".$outnamecampaign."', '".$outidtabla."','".$sitiocampana."','".$outid."')";
			$result = mysqli_query($link, $texto);
			write_log($texto);
		}
		echo 0;
	}
	else
	   echo 1; 	
} else {
	write_log('Agente no ingresado o Anexo no corresponde');
	echo 1;
}
?>