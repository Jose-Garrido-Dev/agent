<?php

	$sTelefono = $_POST['fono'];
	$sDiscado = $_POST['discado'];
	$outid  = $_POST['outid'];
	$outtabla  = $_POST['outtabla'];
	$outidtabla  = $_POST['outidtabla'];
	$outnamecampaign = $_POST['outnamecampaign'];
	$idsap = $_POST['idsap'];
	$agenda = $_POST['agenda'];
	$tipoagenda = $_POST['tipoagenda'];
	$callid = $_POST['callid'];
	$estado_cita = $_POST['cita'];
	$idsite=$_POST['idsite'];

    $nameclient = $_POST['nameclient'];

	include "./user_status.php";
	include "./functions/testing.php";
	
	

	$ejecutivo = $_SESSION['nombre'];
	$idagente = $_SESSION['idagente'];
	$sAnexo = $_SESSION['anexo'];

    if ($sDiscado == "contactado") {
		$sDiscado = "contactado";
	} else {
		$sDiscado = "nocontactado";
	}	

	
	include("./new_config_sisma.php");

	$texto = "SHOW FULL COLUMNS  from ".$db_campaign.".".$outtabla;
	write_log($texto);
    $resultado = mysqli_query($link,$texto);
	write_log($texto);
	$items = mysqli_num_rows($resultado);
    
	$i=0;
	while ($fila = mysqli_fetch_assoc($resultado)) {
		$db_fieldtabla[$fila['Field']] = $fila['Comment'];
		$db_posfield[$fila['Field']] = $i;
		$nombrescampos[$i]=$fila['Field'];
		$i++;
	}
	mysqli_free_result($resultado);
     
    if ($agenda != '' and $tipoagenda !='')
	{	$sDiscado = 'reagendado'; }


	$texto = "UPDATE  ".$db_campaign.".".$outtabla." SET datecontact=now(),agent='".$idagente."',state='".$sDiscado."',agenda='".$agenda."',tipoagenda='".$tipoagenda."'";
	$texto_where = " WHERE id=".$outid;
	$texto1='';
	for ($i = 26; $i <= $items-1; $i++) {		
		$valor_campo=$_REQUEST['campo'.$i];
		$texto1=$texto1.", `".$nombrescampos[$i]."`='".$valor_campo."'";
	}
    $texto = $texto.$texto1.$texto_where;
	$result = mysqli_query($link,$texto); 
    
	write_log('POPUP HCUCH ' .$texto);
	$fecha2 = date ("Y/m/d");
	$hora2  = date ("G:i:s");

	$texto = "update ".$db_campaign.".outbound set agente='".$ejecutivo."',idagente='".$idagente."',estado='".$sDiscado."',tipo='PROGRESIVO' where callid='".$callid."'";
	mysqli_query($link,$texto); 
    //echo $texto;
	write_log($texto);


	$query="UPDATE {$db_campaign}.pivote_campaign SET state=1, update_at=NOW(), response ='contactado' WHERE id_registro = {$outid}";
	$result = mysqli_query($link,$query);

	$query="INSERT INTO {$db_campaign}.callcenter_respuesta (id_sitio,id_campaign,id_register,id_canal,respuesta,created_at) 
			VALUES ({$idsite},{$outidtabla},{$outid},4,'{$estado_cita}',NOW())";
	$result = mysqli_query($link,$query);

	write_log($query);

    header('Location:./detalle.php');
?>
