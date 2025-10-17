<?PHP
header("Content-type: text/html; charset=ISO-8859-1");

$sTelefono = $_REQUEST['fono'];
$sDiscado = $_REQUEST['discado'];
$outid  = $_REQUEST['outid'];
$outtabla  = $_REQUEST['outtabla'];
$outidtabla  = $_REQUEST['outidtabla'];
$outnamecampaign = $_REQUEST['outnamecampaign'];
$agenda = $_REQUEST['agenda'];
$tipoagenda = $_REQUEST['tipoagenda'];
$id_random=$_REQUEST['id_random'];

$nameclient = $_REQUEST['nameclient'];
include("./user_status.php");
include './functions/testing.php';
$ejecutivo = $_SESSION['nombre'];
$idagente = $_SESSION['idagente'];
$sAnexo = $_SESSION['anexo'];

if ($sDiscado == "Contactado") {
	$sDiscado = "contactado";
} else {
	$sDiscado = "nocontactado";
}	

include("./config_sisma.php");

$texto = "SELECT * FROM {$db_campaign}.campaigns WHERE id = {$outidtabla}";
$result = mysqli_query($link,$texto); 
$items = mysqli_num_rows($result);
write_log($texto);

$tipocampana='';

if ($items>0) {
	while (($fila=mysqli_fetch_assoc($result))) {
		$tipocampana=$fila['type'];
		$sitiocampana=$fila['site'];
	}
}

$texto = "SHOW FULL COLUMNS  from ".$db_campaign.".".$outtabla;
$resultado = mysqli_query($link,$texto);
write_log($texto);
$items = mysqli_num_rows($resultado);

$i=0;
while ($fila = mysqli_fetch_assoc($resultado)) {
	$db_fieldtabla[$fila['Field']] = $fila['Comment'];
	$db_posfield[$fila['Field']] = $i;
	$nombrescampos[$i]=$fila['Field'];
	$idnombrescampos[$fila['Field']]=$i;
	$i++;
}
mysqli_free_result($resultado);
 
if ($agenda != '' and $tipoagenda !='')
{	$sDiscado = 'reagendado'; }


$texto = "UPDATE  ".$db_campaign.".".$outtabla." SET datecontact=now(),agent='".$idagente."',state='".$sDiscado."',agenda='".$agenda."',tipoagenda='".$tipoagenda."',fono='".$sTelefono."',attempts=attempts+1";
$texto_where = " WHERE id=".$outid;
$texto1='';
for ($i = 12; $i <= $items-1; $i++) {		
	$valor_campo=$_REQUEST['campo'.$i];
	$texto1=$texto1.", `".$nombrescampos[$i]."`='".$valor_campo."'";
}

if (isset($iacc) and $iacc=='1') {
	include("./iacc/config_iacc.php");
	
	if (isset($idnombrescampos['statuscontacto']) and isset($idnombrescampos['eficienciallamado'])) {
		$textoiacc = "SELECT * FROM ".$db_report.".".$outtabla." WHERE id=".$outid;
		$result = mysqli_query($link,$textoiacc); 
		write_log($textoiacc);
		$fila=mysqli_fetch_assoc($result);
		$statuscontacto=$fila['statuscontacto'];
		mysqli_free_result($result);
		
		if ($statuscontacto!='Contacto Efectivo') {
			$texto1.=",statuscontacto='".$iaccgf_statuscontacto[$_REQUEST['campo'.$idnombrescampos['gestiongf']]]."'";
		}
		$texto1.=",eficienciallamado='".$iaccgf_eficienciallamado[$_REQUEST['campo'.$idnombrescampos['gestiongf']]]."' ";
	}
}

$texto = $texto.$texto1.$texto_where;
$result = mysqli_query($link,$texto); 
write_log($texto);

if (isset($iacc) and $iacc=='1') {
	if (isset($idnombrescampos['statuscontacto']) and isset($idnombrescampos['eficienciallamado'])) {
		$texto = "UPDATE  ".$db_report.".tabla_det_".$outidtabla." SET statuscontacto='".$iaccgf_statuscontacto[$_REQUEST['campo'.$idnombrescampos['gestiongf']]]."' where agent='".$idagente."' and gestiongf='".$_REQUEST['campo'.$idnombrescampos['gestiongf']]."' order by datecontact desc limit 1";
		$result = mysqli_query($link,$texto); 
		write_log($texto);
	}
}


$fecha2 = date ("Y/m/d");
$hora2  = date ("G:i:s");

//Revisa si el id_random existe en outbound. Si existe lo actualiza, si no existe lo crea
$texto="SELECT * FROM ".$db_report.".outbound WHERE idreg='".$outid."'";
$result = mysqli_query($link,$texto);
write_log($texto);
$existeregistro = mysqli_num_rows($result);

mysqli_free_result($result);

if ($existeregistro>0) {
	//Colocar update del registro para agregar el rut, telefono y nombre cliente al registro.
	$update="UPDATE ".$db_report.".outbound SET  ";
	$update.="  campana='".$outnamecampaign."',idcampana='".$outidtabla."',cliente='".$nameclient."',estado='".$sDiscado."' "; 
	$update.=" WHERE `idreg`=".$outid;
	$result = mysqli_query($link,$update);
	write_log($update);

} else {

	$texto="INSERT INTO ".$db_report.".outbound (`idreg`, `ani`, `dnis`, `fecha`, `hora`, `fechahora`, `agente`, `idagente`, `tipo`,`cliente`,`campana`,`idcampana`,`estado`,`estadodial`,`site`) ";
	$texto.=" VALUES ('".$outid."','".$sAnexo."', '".$sTelefono."', curdate(), curtime(), now(), '".$ejecutivo."', '".$idagente."', 'ASISTIDO','".$nameclient."','".$outnamecampaign."','".$outidtabla."','".$sDiscado."','nodiscado','".$sitiocampana."')";
	$result = mysqli_query($link,$texto);
	write_log($texto);
}

if ($tipocampana=='CAUTIVO-LISTA') {
	$sismavar = $_REQUEST['sismavar'];
	$busqueda = $_REQUEST['busqueda'];
	header('Location:./lista_llamados_out.php?sismavar='.$sismavar.'&busqueda='.$busqueda);
} else {
	  echo "<script languaje='javascript' type='text/javascript'>window.close();</script>";
}
?>