<?PHP

$codcliente= $_REQUEST['codcliente'];

if ($codcliente!='') {
	// Conexion al Web Service
	$client = new SoapClient("http://192.168.0.207/TipoCambio/central.asmx?WSDL", array('trace' => TRUE,'connection_timeout'=>15));
	$params = array('Codigo' => $codcliente);
	$result = $client->__soapCall('validarCliente', array('parameters' => $params));

	if($result->valido == 1)
	{
		echo 0;
	} else {
		echo 1;
	}
	
} else {
	echo 1;
}

?>