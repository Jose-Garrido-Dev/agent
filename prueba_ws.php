<script>
	
function popup(token,respuesta_ws)
{ 	
	alert (respuesta_ws);
	alert (token);
	let url ="http://alosantiago-qa.munistgo.cl:81/token/checkAcces.aspx";
	WinId = window.open(url, 'PopUp');
	const data = new FormData();
	data.append('authorization', token);
	data.append('fono', "954092868");
													
	fetch(url, {
	method: 'POST',
	body: data
	})
	.then(function(response) 
	{	
		if(response.ok) {
		   return response.text()
		} 
		else {
		  throw "Error en la llamada Ajax";
		}

	})
	
	.then(function(texto) 
	{
	    //console.log(texto);
		WinId.document.open();
		WinId.document.write(texto);
		WinId.document.close();
	})
	
	.catch(function(err) 
	{
		// alert(err);
	});
	
}
</script>

<?php
	$wsdl="http://alosantiago-qa.munistgo.cl:81/h2webservice2/service1.asmx?wsdl";
   
	$xml='<?xml version="1.0" encoding="utf-8"?>
	<soap12:Envelope xmlns:xsi="http://www.w3.org/2001/XMLSchema-instance" xmlns:xsd="http://www.w3.org/2001/XMLSchema" xmlns:soap12="http://www.w3.org/2003/05/soap-envelope">
	  <soap12:Body>
		<GetTokenUsuario xmlns="http://tempuri.org/">
		  <mail>isanchez@humano2.cl</mail>
		  <clave>1FFD07E09665328D69EC94EAA357F6C7</clave>
		</GetTokenUsuario>
	  </soap12:Body>
	</soap12:Envelope>';

    echo '<br>GetTokenUsuario<br>';
	$ch = curl_init();
	//curl_setopt($ch, CURLOPT_URL, $url_api); 
	curl_setopt($ch, CURLOPT_URL, $wsdl); 
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true); 
	curl_setopt($ch,CURLOPT_TIMEOUT,10);
    //curl_setopt($ch, CURLOPT_HEADER, 0); 
	curl_setopt($ch, CURLOPT_POST, true); 
	curl_setopt($ch, CURLOPT_HTTPHEADER, array('Content-Type: text/xml')); 
	curl_setopt($ch, CURLOPT_POSTFIELDS, $xml); 
	curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true); 
	curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false); 
	curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, false); 

	echo '<br>RESPUESTA<br>';
	$respuesta = curl_exec($ch);
	echo $respuesta;

	if($errno = curl_errno($ch)) 
	{
		$error_message = curl_strerror($errno);
		echo "cURL error ({$errno}):\n {$error_message}";
	}
	curl_close($ch);
	echo '<br>RESPUESTA<br>';
    $resp_ws = html_entity_decode($respuesta);
    
    $xml = simplexml_load_string($respuesta);
	$data = $xml->xpath("//soap:Body/*")[0];
	$details = $data->children("http://tempuri.org/");
	$resp = (string)$details->GetTokenUsuarioResult;
    echo $resp;
      
    echo "<script>popup('".$resp."','".$resp_ws."');</script>";
?>


