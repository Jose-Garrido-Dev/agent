<?PHP
include("./config_sisma.php");

// REVISA SI EXISTEN REGISTROS DE CAMPAÑA ASISTIDO PARA DISCAR Y ACTUALIZA EL ICONO
$texto = "SELECT cmpnid FROM sisma.agent_cpgn INNER JOIN omega_campaign.campaigns ON";
	$texto.= " (`agent_cpgn`.`cmpnid` = omega_campaign.`campaigns`.`id`) WHERE omega_campaign.`campaigns`.`state` = '1' AND omega_campaign.`campaigns`.`type` = 'ASISTIDO' ";
	$texto.= " AND `agent_cpgn`.`agentid` = '".$idagente."'";
	

$result = mysqli_query($link,$texto); 
$items = mysqli_num_rows($result);

write_log($texto);
write_log("El agente pertenece a $items campanas outbound asistido");

$campana_asistida='imagenes/campanas.png';
$hayreg_asistida=false;
$registrospendientes_asistidos=0;

if ($items>0) {
	// El agente pertenece al menos a 1 campaña, vemos si las campañas tienen registros para discar
	$campana_asistida='imagenes/campanas.png';
	$datetimeactual=date("Y/m/d G:i:s");
	while ($fila=mysqli_fetch_assoc($result)) {
		
		$idtabla=$fila['cmpnid'];

		$texto2 = "SELECT * FROM ".$db_campaign.".tabla_".$idtabla." where state='nocontactado' or (state='enproceso' and agent='".$idagente."') order by datecontact asc limit 1";
		write_log($texto2);
		$result2 = mysqli_query($link,$texto2); 
		$items2 = mysqli_num_rows($result2);
		write_log("Existen $items2 registros para discar");
		//echo "entre acaaa";
		if ($items2 > 0) {
			$hayreg_asistida=true;
			$campana_asistida='imagenes/campanas2.png';
			$registrospendientes_asistidos+=$items2;
		}
		
		mysqli_free_result($result2); 
	}
	write_log("hayreg_asistida=".$hayreg_asistida);


//Agregar Reagendados
// verifica si el agente tiene registros agendados
	$texto3 = "SELECT id FROM ".$db_campaign.".tabla_".$idtabla." where state='reagendado' and ((tipoagenda='agent' and agenda<='".$datetimeactual."' and agent='".$idagente."') or (tipoagenda='group' and agenda<='".$datetimeactual."')) order by agenda asc";
	write_log($texto3);
	$result3 = mysqli_query($link,$texto3); 
	$items3  = mysqli_num_rows($result3);
	write_log("Registros agendados: $items3");
	if ($items3 > 0) {
		$hayreg_asistida=true;
		$campana_asistida='imagenes/campanas2.png';
		$registrospendientes_asistidos+=$items3;
		write_log("AGENDADO hayreg_asistida=".$hayreg_asistida);
	}
	mysqli_free_result($result3);

} 
mysqli_free_result($result); 

//Realizar consulta si hay registros de campaña Cautiva Asistida. Si hay $hayreg_asistida TRUE

$texto = "SELECT `id`,`name` FROM " . $db_campaign . ".`campaigns` ";
	$texto.= "WHERE `campaigns`.`state` = '1' AND `campaigns`.`type` = 'CAUTIVO_ASISTIDO' ";

$result = mysqli_query($link,$texto); 
$items = mysqli_num_rows($result);
write_log($texto);
write_log("Existen $items campanas outbound cautivo-asistido habilitadas");

if ($items>0) {
	$campana_cautivolista='imagenes/campanas.png';
	$datetimeactual=date("Y/m/d G:i:s");
	while (($fila=mysqli_fetch_assoc($result))) {
		$idtabla=$fila['id'];
		$nombretabla=$fila['name'];

		$texto2 = "SELECT count(id) cantidad FROM ".$db_campaign.".tabla_".$idtabla." where agent='".$idagente."' and (state='nocontactado' or state='enproceso')";
		
		write_log($texto2);
		$result2 = mysqli_query($link,$texto2);

		$fila=mysqli_fetch_assoc($result2);		
		 
		$items2 = $fila['cantidad'];

		if ($items2 > 0) {
			write_log("Existen registros para el agente en campana ".$idtabla);
			$hayreg_asistida=$nombretabla;
			$registrospendientes_asistidos+=$items2;
			$campana_asistida='imagenes/campanas2.png';
		}
		
		mysqli_free_result($result2); 
	}
	write_log("hayreg_asistida=".$hayreg_asistida);


// Agregar Reagendados

//Agregar Reagendados
// verifica si el agente tiene registros agendados
	$texto3 = "SELECT id FROM ".$db_campaign.".tabla_".$idtabla." where state='reagendado' and (tipoagenda='agent' and agenda<='".$datetimeactual."' and agent='".$idagente."') order by agenda asc";
	write_log($texto3);
	$result3 = mysqli_query($link,$texto3); 
	$items3  = mysqli_num_rows($result3);
	write_log("Registros agendados: $items3");
	if ($items3 > 0) {
		$hayreg_asistida=true;
		$registrospendientes_asistidos+=$items3;
		$campana_asistida='imagenes/campanas2.png';
		write_log("AGENDADO hayreg_asistida=".$hayreg_asistida);
	}
	mysqli_free_result($result3);
}
mysqli_free_result($result); 


/*
else {
	// NO EXISTEN REGISTROS PARA DISCAR
	$campana_asistida='imagenes/campanas.png';
	$hayreg_asistida=false;
}

*/

$campana_cautivolista='imagenes/campanas.png';
$hayreg_cautivolista=false;

// REVISA SI EXISTEN REGISTROS DE CAMPAÑA CAUTIVA LISTA PARA DISCAR Y ACTUALIZA EL ICONO
$texto = "SELECT `id`,`name` FROM " . $db_campaign . ".`campaigns` ";
$texto.= "WHERE `campaigns`.`state` = '1' AND `campaigns`.`type` = 'CAUTIVO_LISTA' ";

$result = mysqli_query($link,$texto); 
$items = mysqli_num_rows($result);
write_log($texto);
write_log("Existen $items campanas outbound cautivo-lista habilitadas");

if ($items>0) {
	$campana_cautivolista='imagenes/campanas.png';
	$datetimeactual=date("Y/m/d G:i:s");
	while (($fila=mysqli_fetch_assoc($result))) {
		$idtabla=$fila['id'];
		$nombretabla=$fila['name'];

		$texto2 = "SELECT count(id) cantidad FROM ".$db_campaign.".tabla_".$idtabla." where agent='".$idagente."' ";
		write_log($texto2);
		$result2 = mysqli_query($link,$texto2); 

		$fila=mysqli_fetch_assoc($result2);		
		
		$items2 = $fila['cantidad'];

		if ($items2 > 0) {
			write_log("Existen registros para el agente en campana ".$idtabla);
			$hayreg_cautivolista[$idtabla]=$nombretabla;
			$campana_cautivolista='imagenes/campanas2.png';
		}
		
		mysqli_free_result($result2); 
	}
	mysqli_free_result($result); 
	write_log("hayreg_cautivolista=".$hayreg_cautivolista);

}


echo '<table width="75%" border="0" cellspacing="0" cellpadding="0">';
echo '<tbody>';
echo '<tr>';
echo '<td width="21%" height="46" align="center">';
if ($hayreg_asistida) {
	echo '<a href="get_register_out.php?nombre='.$sEjecutivo.'&idagente='.$idagente.'" target="_blank">';
	echo '<img src="imagenes/campanas2.png" width="40" height="40" alt=""/>';
	echo '</a>';
} else {
	echo '<img src="imagenes/campanas.png" width="40" height="40" alt=""/>';
}
echo '</td>';
echo '<td width="79%" align="left"><span class="Estilo4">CAMPA&Ntilde;A ASISTIDA';
if ($hayreg_asistida) {
	echo ' ('.$registrospendientes_asistidos.')';
}
echo '</span></td>';
echo '</tr>';

if (isset($hayreg_cautivolista)) {
	foreach ($hayreg_cautivolista as $x_id => $x_nombre) {
		$sismavar['outtabla']='tabla_'.$x_id;
		$sismavar['outidtabla']=$x_id;
		$sismavar['outname']=$x_nombre;

		$sismavartemp=urlencode(base64_encode(serialize($sismavar)));
		unset($sismavar);

		echo '<tr>';
		echo '<td width="21%" height="46" align="center">';
		echo '<a href="lista_llamados_out.php?sismavar='.$sismavartemp.'" target="_blank">';
		echo '<img src="imagenes/campanas2.png" width="40" height="40" alt=""/>';
		echo '</a>';
		echo '</td>';
		echo '<td width="79%" align="left"><span class="Estilo4">'.$x_nombre.'</span></td>';
		echo '</tr>';
		
	}
}

echo '</tbody>';
echo '</table>';
?>