<?php 
include("./config_sisma_hcuch.php");

function write_log ($texto) {
	    $nombre_archivo = $_SERVER['SCRIPT_NAME'];
	    $nombre_archivo = array_pop(explode('/', $nombre_archivo));
        error_log(date('H:i:s')." ".$_SERVER['REMOTE_ADDR']." - $texto\n", 3, "/var/tmp/crm_".$nombre_archivo."_".date('Ymd').".log");
}

$ejecutivo = $_REQUEST['ejecutivo'];
$telefono = $_REQUEST['telefono'];
$idhcuch = $_REQUEST['idhcuch'];

write_log(print_r($_REQUEST,true));

//~ $cliente = curl_init();
//~ curl_setopt($cliente, CURLOPT_URL, "http://10.15.15.2/agent/hcuch_originate.php?ejecutivo=".$ejecutivo."&telefono=".$telefono."&idhcuch=".$idhcuch);
//~ curl_setopt($cliente, CURLOPT_HEADER, 0);
//~ curl_setopt($curl, CURLOPT_RETURNTRANSFER, true); 

//~ $contenido = curl_exec($cliente);
//~ curl_close($cliente);

//~ echo $contenido;

$table='outbound';


$context = 'OUT_HCUCH';

$texto = "SELECT queue_member_table.interface,agentes.idagente,agentes.nombre,agentes.site ";
$texto.= "FROM agentes inner join queue_member_table  ";
$texto.= "ON agentes.idagente=queue_member_table.membername ";
$texto.= "WHERE agentes.login='".$ejecutivo."' ";
$texto.= "limit 1 ";

write_log($texto);

$result = mysqli_query($link,$texto);
$items = mysqli_num_rows($result);
$fila = mysqli_fetch_assoc($result);
$idagente = $fila['idagente']; 
$interface = $fila['interface'];
$nombre = $fila['nombre'];
$site = $fila['site'];

$id_random=date("Ymdhis").rand(1,1000000).rand(1,1000000);

mysqli_free_result($result);

if ($items>0) {

	if (isset($interface) and $interface!='') {
		$exten = $telefono;
		$anexotemp=explode('/',$interface);
		$anexo=$anexotemp[1];
		
		$texto="INSERT INTO ".$db_report.".outbound (`idreg`, `ani`, `dnis`, `fecha`, `hora`, `fechahora`, `agente`, `idagente`, `tipo`,`campana`,`idcampana`,`site`) ";
		$texto.=" VALUES ('".$id_random."','".$anexo."', '".$exten."', curdate(), curtime(), now(), '".$nombre."', '".$idagente."', 'ASISTIDO', 'CONFIRMACION', '".$idhcuch."','".$site."')";
		$result = mysqli_query($link,$texto);
		write_log($texto);

		require_once('./phpagi-asmanager.php');
		$asm = new AGI_AsteriskManager();

		if ($asm->connect($MANAGER_HOST,$MANAGER_USER,$MANAGER_SECRET)) {
			$channel = 'LOCAL/'.$anexo.'@OUT_HCUCH_DN';

			$call = $asm->send_request('Originate',array('Channel'=>$channel,'Exten'=>$exten,'Context'=>$context,'Priority'=>'1','Callerid'=>'Salida','Variable'=>'idagente='.$idagente.',anexoagente='.$anexo.',idregistro='.$id_random.',table='.$table));
			$asm->disconnect();
			write_log($channel);
			write_log($exten);
			write_log($context);
			echo $id_random;
		} else {
			echo 0;
		}

	} else {
		echo 0;
	}
} else {
	write_log('Agente no ingresado o Anexo no corresponde');
	echo 0;
}

?>