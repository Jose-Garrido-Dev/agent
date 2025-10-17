<?php

 // Conexion al Web Service
 /* $client = new SoapClient("http://192.168.0.207/TipoCambio/central.asmx?WSDL", array('trace' => TRUE,'connection_timeout'=>15));
  $params = array('Codigo' => "aop777");
  $result = $client->__soapCall('validarCliente', array('parameters' => $params));

  if($result->valido == 1)*/
  
  $codcliente = $_POST['cod'];

  $result = $codcliente;

  if($result == "aop777")
  {
        echo 1;
  }
  else
  {
        echo 0;

  }



?>