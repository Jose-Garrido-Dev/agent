<?php
 if(!isset($_SESSION))
 {
 session_start();
 }  
    include "config.php";
    $consulta2 = "SELECT * FROM omega_report.chats where uniqueid = '".($_POST['codigo']). "'";

    $result2 = mysqli_query($link, $consulta2);

    $fila2 = mysqli_fetch_array($result2);
	///consultamos a la base
	$codigo =  $_POST['codigo'];
    $chat_date = date("Y") ."-" . date("m") ."-" .  date("d") ." " . date("H:i:s");
    $fecha = date("Y") ."-" . date("m") ."-" .  date("d");
    $tipo = "2"; //solo ENTRADA
    $canal_entrada = "chat";
    $cola = $fila2['cola'];
    $sitio = $fila2['sitio'];
    $nombre_cola = "";
    $qevent = "6";
	$codigo =  $_POST['codigo'];
    $estado_mensaje = "0";
    
  

    $consulta = "UPDATE chats SET id_agente = '0'  WHERE uniqueid = '".($codigo). "'";

    $result1 = mysqli_query($link, $consulta);

    $fila1 = mysqli_fetch_array($result1);
    
    $consulta6 = "INSERT INTO queue_stats (uniqueid, datetime, fecha, canal_entrada, qname, id_cola, sitio, qevent, info1) 
    VALUES ('$codigo', '$chat_date', '$fecha', '$canal_entrada', '$nombre_cola', '$cola','$sitio', '$qevent', 'Chat rechazado')";

mysqli_query($link, $consulta6);

    
	
	
?>