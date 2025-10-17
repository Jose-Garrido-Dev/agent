<?php
require_once("config.php");

$phoneset = $_GET['phoneset'];

$mysqli = new mysqli($dbhost, $dbuser, $dbpass, $dbname);

if ($mysqli->connect_errno) {
    echo "Falló la conexión a MySQL: (" . $mysqli->connect_errno . ") " . $mysqli->connect_error;
}

$resultado = $mysqli->query("SELECT membername,queue_name,penalty,paused FROM sisma.queue_member_table where state_interface = '$phoneset'");

$fila = $resultado->fetch_assoc();

/*
if ($fila['paused'] > 0) {
	$ledstatus="fastflash";
} elseif ($fila['paused'] == '0') {
	$ledstatus="on";
} elseif ($fila['interface'] != '') {
	$ledstatus="on";
} else {
	$ledstatus="off";
}
*/

$xml = "<?xml version=\"1.0\" encoding=\"ISO-8859-1\"?> \n";
$xml .= "<YealinkIPPhoneTextScreen Beep=\"no\" \n";
#$xml .= "   cancelAction=\"http://$serverip/phones/sisma-agentledstatus.php?ledstatus=$ledstatus\" \n";
#$xml .= "   doneAction=\"http://$serverip/phones/sisma-agentledstatus.php?ledstatus=$ledstatus\" \n";
$xml .= "	Timeout=\"6\" \n";
$xml .= "	LockIn=\"no\"> \n";

if ($fila['membername'] > 0) {
	$xml .= "<Title wrap=\"yes\">ESTADO AGENTE ".$fila['membername']."</Title> \n";
	$xml .= "<Text>";
	if ($fila['paused'] > 0) {
	     $estado_pausa = "En Pausa";	
	} else {
	     $estado_pausa = "Disponible";	
	}
	
	$xml .=	$fila['queue_name']." - ".$fila['penalty']." - $estado_pausa\n";
	
	while ($fila = $resultado->fetch_assoc()) {
		$xml .=	$fila['queue_name']." - ".$fila['penalty']." - $estado_pausa\n";	
	}
	
} else {
	$xml .= "<Title wrap=\"yes\">AGENTE NO CONECTADO ".$fila['membername']."</Title> \n";
	$xml .= "<Text> Anexo $phoneset no tiene un agente conectado al sistema de Call Center.\n";
}

$xml .= "</Text> \n";
$xml .= "</YealinkIPPhoneTextScreen> \n";

print $xml;

#$xml = "<YealinkIPPhoneTextScreen Beep=\"yes\">\n";
#$xml .= "<Title>Push test</Title>\n";
#$xml .= "<Text>This is a test for pushing text to a phone.</Text>\n";
#$xml .= "</YealinkIPPhoneTextScreen>\n";


#push2phone("192.168.2.50","192.168.2.100",$xml);
#replace 10.1.3.8 with your Apache ip address
#replace 10.1.3.180 with your phone ip address
?>
