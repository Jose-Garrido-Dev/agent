<?php
 if(!isset($_SESSION))
 {
 session_start();
 }  
    include "config.php";
    
    ///consultamos a la base
    $consulta2 = "SELECT * FROM omega_report.chats where uniqueid = '".($_POST['codigo']). "'";

    $result2 = mysqli_query($link, $consulta2);

    $fila2 = mysqli_fetch_array($result2);
    	
    date_default_timezone_set("America/Santiago");
    
    $chat_date = date("Y") ."-" . date("m") ."-" .  date("d") ." " . date("H:i:s");
    $fecha = date("Y") ."-" . date("m") ."-" .  date("d");
    $tipo = "2"; //solo ENTRADA
    $canal_entrada = "chat";
    $cola = $fila2['cola'];
    $sitio = $fila2['sitio'];
    $nombre_cola = "";
    $qevent = "7";
	$codigo =  $_POST['codigo'];
    $estado_mensaje = "0";


    $consulta = "UPDATE chats SET estado = '".($estado_mensaje). "' WHERE uniqueid = '".($codigo). "'";
    $result1 = mysqli_query($link, $consulta);
    $fila1 = mysqli_fetch_array($result1);

    $consulta6 = "INSERT INTO queue_stats (uniqueid, datetime, fecha, canal_entrada, qname, id_cola, sitio, qevent) 
			VALUES ('$codigo', '$chat_date', '$fecha', '$canal_entrada', '$nombre_cola', '$cola','$sitio', '$qevent')";

    mysqli_query($link, $consulta6);
    
    echo "<script languaje='javascript' type='text/javascript'>window.close();</script>";
    
	
	
?>