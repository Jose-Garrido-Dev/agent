<?php

	require '../config_sisma.php';
	include '../functions/testing.php';

	$sitio = $_POST['sitio'];
	$qname = $_POST['qname'];

	/*-------SELECCIONA FIRMA DE CORREO----------------------------------------------------*/
    mysql_select_db($link, $database );
	/*-------SELECCIONA FIRMA DE CORREO----------------------------------------------------*/
	$texto = "SELECT html_enviar
	          FROM signature
	          WHERE queue='" . $qname . "' AND site='" . $sitio . "'";
	write_log($texto);
	$result = mysqli_query($link,$texto);
	$row = mysqli_fetch_array($result);
	$firma_correo = $row[0];
	mysqli_free_result($result);
    $callback = base64_decode($firma_correo);
    echo json_encode($callback);




 ?>