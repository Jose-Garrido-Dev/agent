<?PHP
	$sTelefono = $_REQUEST['fono'];
	$sDiscado = $_REQUEST['discado'];
	$outid  = $_REQUEST['outid'];
	$outtabla  = $_REQUEST['outtabla'];
	$outidtabla  = $_REQUEST['outidtabla'];
	$outnamecampaign = $_REQUEST['outnamecampaign'];
	$idsap = $_REQUEST['idsap'];
	$agenda = $_REQUEST['agenda'];
	$tipoagenda = $_REQUEST['tipoagenda'];
    
    $nameclient = $_REQUEST['nameclient'];
	include("./user_status.php");
include './functions/testing.php';
	$ejecutivo = $_SESSION['nombre'];
	$idagente = $_SESSION['idagente'];

    if ($sDiscado == "Contactado") {
		$sDiscado = "contactado";
	} else {
		$sDiscado = "nocontactado";
	}	
	
	include("./config_sisma.php");

	$texto = "SHOW FULL COLUMNS  from ".$db_report.".".$outtabla;
    $resultado =  mysqli_query($link,$texto);
	write_log($texto);
	$items =  mysqli_num_rows($resultado);
    
	$i=0;
	while ($fila =  mysqli_fetch_assoc($resultado)) {
		$db_fieldtabla[$fila['Field']] = $fila['Comment'];
		$db_posfield[$fila['Field']] = $i;
		$nombrescampos[$i]=$fila['Field'];
		$i++;
	}
	 mysqli_free_result($resultado);
     
    if ($agenda != '' and $tipoagenda !='')
	{	$sDiscado = 'reagendado'; }


	$texto = "UPDATE  ".$db_report.".".$outtabla." SET datecontact=now(),agent='".$idagente."',state='".$sDiscado."',agenda='".$agenda."',tipoagenda='".$tipoagenda."',fono='".$sTelefono."',attempts=attempts+1";
	$texto_where = " WHERE id=".$outid;
	$texto1='';
	for ($i = 12; $i <= $items-1; $i++) {		
		$valor_campo=$_REQUEST['campo'.$i];
		$texto1=$texto1.", `".$nombrescampos[$i]."`='".$valor_campo."'";
	}
    $texto = $texto.$texto1.$texto_where;
	$result =  mysqli_query($link,$texto); 
    echo '<br>'.$texto;
	write_log($texto);
	$fecha2 = date ("Y/m/d");
	$hora2  = date ("G:i:s");

	$texto = "insert into llamados (ejecutivo,idejecutivo,nombre_cliente,numero,tipo,fecha,hora,campana,idcampana,estado) values('".$ejecutivo."','".$idagente."','".$nameclient."','".$sTelefono."','outbound','".$fecha2."','".$hora2."','".$outnamecampaign."','".$outidtabla."','".$sDiscado."')";
	 mysqli_query($link,$texto); 
    //echo $texto;
	write_log($texto);

   echo  "<script type='text/javascript'>";
   echo "window.close();";
   echo "</script>";
?>