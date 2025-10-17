<?php
session_start();
    include "config_omegareport.php";
    
	///consultamos a la base
	$rut =  $_SESSION['rut'];
    $nombre =  $_SESSION['nombre'];
    $estado_mensaje = 0;
    print_r ($id);

    $consulta = "UPDATE chats SET estado_agente = 1 WHERE uniqueid = '".($_SESSION['uniqueid1']). "'";

    $result = mysqli_query($link, $consulta);

    $fila = mysqli_fetch_array($result);
   
    
	
	
?>