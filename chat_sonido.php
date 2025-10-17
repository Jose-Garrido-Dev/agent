<?php
 if(!isset($_SESSION))
 {
 session_start();
 }  
    include "config.php";
    
	///consultamos a la base
	$id =  $_SESSION['rut'];
    $nombre =  $_SESSION['nombre'];
    $estado_mensaje = "1";
    print_r ($id);

    $consulta = "UPDATE chats SET estado_sonido = '".($estado_mensaje). "' WHERE uniqueid = '".($_SESSION['uniqueid1']). "'";

    $result1 = mysqli_query($link, $consulta);

	$fila1 = mysqli_fetch_array($result1);
    $_SESSION['sonido'] = 1;
	
	
?>