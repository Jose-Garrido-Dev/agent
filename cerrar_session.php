<?PHP 
//Mata Sesion
session_name('omegacrm');
session_start();

include("./config_sisma.php");

//~ echo $_COOKIE["idagente"];
//~ echo $_COOKIE["anexo"];
function write_log ($texto) {
	    $nombre_archivo = $_SERVER['SCRIPT_NAME'];
	    $nombre_archivo = explode('/', $nombre_archivo);
	    $nombre_archivo = array_pop($nombre_archivo);
        error_log(date('H:i:s')." ".$_SERVER['REMOTE_ADDR']." - $texto\n", 3, "/var/tmp/crm_".$nombre_archivo."_".date('Ymd').".log");
}

write_log(print_r($_SESSION,true));

// Verificar y limpiar anexo
if (isset($_SESSION["anexo"])) {
	$anexo=$_SESSION["anexo"];
	$delete_login = "DELETE FROM sisma.queue_member_table WHERE state_interface='PJSIP/".$anexo."' ";
	$result = mysqli_query($link, $delete_login);
	write_log($delete_login);
}
elseif (isset($_COOKIE["anexo"])) {
	$anexo=$_COOKIE["anexo"];
	$delete_login = "DELETE FROM sisma.queue_member_table WHERE state_interface='PJSIP/".$anexo."' ";
	$result = mysqli_query($link, $delete_login);
	write_log($delete_login);
}
else {
	write_log("WARNING: No se encontró anexo en SESSION ni COOKIE para limpiar queue_member_table");
}

// Verificar y limpiar idagente - queue_member
if (isset($_SESSION['idagente'])) {
	$idagente=$_SESSION['idagente'];

	$delete_login = "DELETE FROM sisma.queue_member WHERE membername='".$idagente."' ";
	$result = mysqli_query($link, $delete_login);
	write_log($delete_login);
}
elseif (isset($_COOKIE["idagente"])) {
	$idagente=$_COOKIE["idagente"];

	$delete_login = "DELETE FROM sisma.queue_member WHERE membername='".$idagente."' ";
	$result = mysqli_query($link, $delete_login);
	write_log($delete_login);
}
else {
	write_log("WARNING: No se encontró idagente en SESSION ni COOKIE para limpiar queue_member");
}

// Verificar y limpiar idagente - login_realtime
if (isset($_SESSION['idagente'])) {
	$idagente=$_SESSION['idagente'];

	$delete_login = "DELETE FROM sismareport.login_realtime WHERE idagente='".$idagente."' ";
	$result = mysqli_query($link, $delete_login);
	write_log($delete_login);
}
elseif (isset($_COOKIE["idagente"])) {
	$idagente=$_COOKIE["idagente"];

	$delete_login = "DELETE FROM sismareport.login_realtime WHERE idagente='".$idagente."' ";
	$result = mysqli_query($link, $delete_login);
	write_log($delete_login);
}
else {
	write_log("WARNING: No se encontró idagente en SESSION ni COOKIE para limpiar login_realtime");
}

/*
//Busca el último estado en agent_stats, para ver si es Pausa. Si es Pausa, lo Des-Pausa.
$texto = "SELECT * FROM sismareport.agent_stats 
WHERE qagent='".$idagente."'
order by agent_stats_id desc
limit 1";


write_log($texto);
$result = mysqli_query($link, $texto);

if (mysqli_num_rows($result) > 0) {
	$fila=mysqli_fetch_assoc($result);
	
	if ($fila['qevent']=='10') {
		$insert_unpause = "INSERT INTO ".$db_report.".agent_stats (`uniqueid`, `datetime`, `qagent`, `sitio`, `qevent`, `info1`, `info2`)
		VALUES ('".$fila['uniqueid']."',now(),'".$idagente."','".$fila['sitio']."','11','".$fila['info1']."','".$fila['info2']."')";
		write_log($insert_unpause);
		$result = mysqli_query($link, $insert_unpause);
		
	}
	
}

mysqli_free_result($result);

//Busca el último login en agent_stats, Si existe realiza el Logout.
$texto = "SELECT * FROM sismareport.agent_stats 
WHERE qagent='".$idagente."'
and qevent='8'
order by datetime desc
limit 1";


write_log($texto);
$result = mysqli_query($link, $texto);

if (mysqli_num_rows($result) > 0) {
	$fila=mysqli_fetch_assoc($result);
	
	if ($fila['qevent']=='8') {
		$insert_logout = "INSERT INTO sismareport.agent_stats (`uniqueid`, `datetime`, `qagent`, `sitio`, `qevent`, `info1`)
		VALUES ('".$fila['uniqueid']."',now(),'".$idagente."','".$fila['sitio']."','9','".$fila['info1']."')";
		write_log($insert_logout);
		$result = mysqli_query($link, $insert_logout);
	}
	
}
mysqli_free_result($result);
*/

// Buscar el último estado en agent_stats solo si tenemos idagente
if (!empty($idagente)) {
	// Usar sismareport si no hay $db_report definida
	$db_report_name = isset($db_report) ? $db_report : 'sismareport';
	
	$texto = "SELECT * FROM ".$db_report_name.".agent_stats WHERE qagent='".$idagente."' ORDER BY agent_stats_id DESC LIMIT 1";
	write_log($texto);
	$result = mysqli_query($link, $texto);

	if ($result && mysqli_num_rows($result) > 0) {
		$fila = mysqli_fetch_assoc($result);
		
		// QEVENT >> 8=login, 9=logout, 10=pause, 11=Unpause
		switch ($fila['qevent']) {
			case 8:  // El último evento es un login, inserto un logout
			case 11: // O es un Unpause		
				$insert_logout = "INSERT INTO ".$db_report_name.".agent_stats (`uniqueid`, `datetime`, `qagent`, `sitio`, `qevent`, `info1`)
				VALUES ('".$fila['uniqueid']."',NOW(),'".$idagente."','".$fila['sitio']."','9','".$fila['info1']."')";
				write_log($insert_logout);
				$result2 = mysqli_query($link, $insert_logout);
				break;
			case 10: // Pausa - primero despausar, luego logout
				$insert_unpause = "INSERT INTO ".$db_report_name.".agent_stats (`uniqueid`, `datetime`, `qagent`, `sitio`, `qevent`, `info1`, `info2`)
				VALUES ('".$fila['uniqueid']."',NOW(),'".$idagente."','".$fila['sitio']."','11','".$fila['info1']."','".$fila['info2']."')";
				write_log($insert_unpause);
				$result2 = mysqli_query($link, $insert_unpause);
					
				$insert_logout = "INSERT INTO ".$db_report_name.".agent_stats (`uniqueid`, `datetime`, `qagent`, `sitio`, `qevent`, `info1`)
				VALUES ('".$fila['uniqueid']."',NOW(),'".$idagente."','".$fila['sitio']."','9','".$fila['info1']."')";
				write_log($insert_logout);
				$result2 = mysqli_query($link, $insert_logout);				
				break;
		}
		mysqli_free_result($result);
	}
}
else {
	write_log("WARNING: No se puede procesar agent_stats porque no hay idagente válido");
}					
//mysqli_free_result($result);


$_SESSION["authenticated"] = "NO"; // destruyo la sesión 
session_destroy(); // destruyo la sesión 

unset($_COOKIE["idagente"]); // destruye variable cookie
unset($_COOKIE["anexo"]); // destruye variable cookie

//~ echo $_COOKIE["idagente"];

require_once('./phpagi-asmanager.php');
$asm = new AGI_AsteriskManager();
if ($asm->connect($ami_host,$ami_user,$ami_secret)) {
	$call = $asm->command('QUEUE SHOW');
	$asm->disconnect();
}

mysqli_close($link);

header("Location:./notlogin.php"); //envío al usuario a la pag. de autenticación 
?>