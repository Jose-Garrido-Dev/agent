<?php
session_start();
	include "config_sisma.php";
	///consultamos a la base
    $consulta = "SELECT * FROM omega_report.chats  WHERE uniqueid = '".($_SESSION['uniqueid1']). "'";
    $result = mysqli_query($link, $consulta);
	
    $fila = mysqli_fetch_array($result);
    
       
?>
	<div  id="datos-mensaje">
    <p style="color: #848484; width: 100%;">
    <?php  
    if ($fila['estado_cliente'] == 1) {
        echo 'El cliente esta escribiendo...';
    } 
    
    
    
    ?></p>
    </div>

	
	
