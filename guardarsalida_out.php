<?PHP
header("Content-type: text/html; charset=ISO-8859-1");

include("./user_status.php");
include './functions/testing.php';
include("./config_sisma.php");

write_log('Entró ....');
$sTelefono = $_REQUEST['fono'];
$sDiscado = $_REQUEST['discado'];
$outid  = $_REQUEST['outid'];
$outtabla  = $_REQUEST['outtabla'];
$outnamecampaign = $_REQUEST['outnamecampaign'];
$agenda = $_REQUEST['agenda'];
$tipoagenda = $_REQUEST['tipoagenda'];
$id_inter_activas = $_REQUEST['id_inter_activas'];
$outidtabla = $_REQUEST['outidtabla'];
$callid = $_REQUEST['callid'];
write_log('id_inter_activas:'.$id_inter_activas.'/outidtabla:'.$outidtabla.'/callid:'.$callid);

if (trim($tipoagenda)=='')
	$agenda = '';

// si no tiene el id _tabla o el id
if ( (trim($id_inter_activas) == '') || (trim($outidtabla) == ''))
{
   exit;
}							   
$texto = "SELECT uniqueid,tipo_cola FROM omega_report.interacciones_activas WHERE id='{$id_inter_activas}'";
$result = mysqli_query($link,$texto); 
write_log($texto);
$fila = mysqli_fetch_array($result);
$tipo_cola=  $fila['tipo_cola']; // 5:asistido, 8: progresivo, 6: cautivo																			  
$uniqueid = $fila['uniqueid'];
mysqli_free_result($result);
write_log('uniqueid:'.$uniqueid.'/tipo_cola:'.$tipo_cola);

if ($uniqueid != 'inb_cmp_xxx')
	$id_random=$_REQUEST['id_random'];
else
   $id_random= 'inb_cmp_'.date("Ymdhis").rand(1,1000000).rand(1,1000000);

write_log('id_random:'.$id_random);

$nameclient = $_REQUEST['nameclient'];
$ejecutivo = $_SESSION['nombre'];
$idagente = $_SESSION['idagente'];
$sAnexo = $_SESSION['anexo'];

if ($sDiscado == "Contactado") {
	$sDiscado = "contactado";
} 
else {
	$sDiscado = "nocontactado";
}	

$texto = "SELECT * FROM omega_campaign.campaigns ";
$texto.= " WHERE id = '".$outidtabla."'";


$result = mysqli_query($link,$texto); 
$items = mysqli_num_rows($result);
write_log($texto);

$tipocampana='';
$sitiocampana='';

if ($items>0) 
{
	while (($fila=mysqli_fetch_assoc($result))) {
		$tipocampana=$fila['type'];
		$sitiocampana=$fila['site'];
	}
}
write_log('tipocampana:'.$tipocampana.'/sitiocampana:'.$sitiocampana);


$texto = "SHOW FULL COLUMNS  from omega_campaign.".$outtabla;
$resultado = mysqli_query($link,$texto);
write_log($texto);
$items = mysqli_num_rows($resultado);

$i=0;
$pos=0;
while ($fila = mysqli_fetch_assoc($resultado)) {
	$db_fieldtabla[$fila['Field']] = $fila['Comment'];
	$db_posfield[$fila['Field']] = $i;
	$nombrescampos[$i]=$fila['Field'];
	$idnombrescampos[$fila['Field']]=$i;
	
	if ($fila['Field']=='campo1')
		$pos=$i; // desde aquí actualizo los datos que registró el agente
	$i++;
}
mysqli_free_result($resultado);
 
if ($agenda != '' and $tipoagenda !='')
{	$sDiscado = 'reagendado'; }

write_log('tipo_cola='.$tipo_cola);
$aux='';
if ($tipo_cola == 5)
	$aux=" ,tipo_discado='ASISTIDO',statedial='',amdstatus='',amdcause='',uniqueid='',ring=0,duracion=0";

if ($tipo_cola == 6)
	$aux=" ,tipo_discado='CAUTIVO',statedial='',amdstatus='',amdcause='',uniqueid='',ring=0,duracion=0";
	
write_log('aux='.$aux);				   

$texto = "UPDATE omega_campaign.".$outtabla." SET datecontact=now(),agent='".$idagente."',state='".$sDiscado."',agenda='".$agenda."',tipoagenda='".$tipoagenda."',fono='".$sTelefono."',attempts=attempts+1";
$texto_where = " WHERE id=".$outid;
$texto1='';

if ($pos>0)
{	
	for ($i = $pos; $i <= $items-1; $i++) 
	{		
		$valor_campo=$_REQUEST['campo'.$i];
		if (trim($valor_campo) != trim(''))
			$texto1=$texto1.", `".$nombrescampos[$i]."`='".$valor_campo."'";
	}
}

if (isset($iacc) and $iacc=='1') 
{
	include("./iacc/config_iacc.php");
	
	if (isset($idnombrescampos['statuscontacto']) and isset($idnombrescampos['eficienciallamado'])) {
		$textoiacc = "SELECT * FROM ".$db_campaign.".".$outtabla." WHERE id=".$outid;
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

if (isset($iacc) and $iacc=='1') 
{
	if (isset($idnombrescampos['statuscontacto']) and isset($idnombrescampos['eficienciallamado'])) 
	{
		$texto = "UPDATE  ".$db_campaign.".tabla_det_".$outidtabla." SET statuscontacto='".$iaccgf_statuscontacto[$_REQUEST['campo'.$idnombrescampos['gestiongf']]]."' where agent='".$idagente."' and gestiongf='".$_REQUEST['campo'.$idnombrescampos['gestiongf']]."' order by datecontact desc limit 1";
		$result = mysqli_query($link,$texto); 
		write_log($texto);
	}
}

$fecha2 = date ("Y/m/d");
$hora2  = date ("G:i:s");

//Revisa si el id_random existe en outbound. Si existe lo actualiza, si no existe lo crea
//write_log('tipocampana:'.$tipocampana);
if ($tipocampana != 'PROGRESIVO')
	$texto="SELECT * FROM ".$db_report.".outbound WHERE idrandom='".$id_random."'";
else
	$texto="SELECT * FROM ".$db_report.".outbound WHERE callid='".$callid."'";

$result = mysqli_query($link,$texto);
write_log($texto);
$existeregistro = mysqli_num_rows($result);

mysqli_free_result($result);

if ($existeregistro>0) 
{
	//Colocar update del registro para agregar el rut, telefono y nombre cliente al registro.
	$update="UPDATE ".$db_report.".outbound SET  ";
	$update.="  campana='".$outnamecampaign."',idcampana='".$outidtabla."',cliente='".$nameclient."',estado='".$sDiscado."', site='".$sitiocampana."',tipo='{$tipocampana}'"; 
	if ($tipocampana != 'PROGRESIVO')
		$update.=" WHERE idrandom=".$id_random;
	else
		$update.=" WHERE callid="."'".$callid."'";
	$result = mysqli_query($link,$update);
	write_log($update);
} 
else {
	$texto="INSERT INTO ".$db_report.".outbound (`idrandom`, `ani`, `dnis`, `fecha`, `hora`, `fechahora`, `agente`, `idagente`, `tipo`,`cliente`,`campana`,`idcampana`,`estado`,`estadodial`,`site`) ";
	$texto.=" VALUES ('".$id_random."','".$sAnexo."', '".$sTelefono."', curdate(), curtime(), now(), '".$ejecutivo."', '".$idagente."', 'ASISTIDO','".$nameclient."','".$outnamecampaign."','".$outidtabla."','".$sDiscado."','nodiscado','".$sitiocampana."')";
	$result = mysqli_query($link,$texto);
	write_log($texto);
}

//if ($result)
//{	
$texto="delete from omega_report.interacciones_activas WHERE id=".$id_inter_activas;
$result = mysqli_query($link,$texto);
write_log($texto);
echo 1;	   
//}
?>