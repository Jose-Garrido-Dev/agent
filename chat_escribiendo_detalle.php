<?php
session_start();
	include "config_sisma.php";
	///consultamos a la base
    $consulta = "SELECT * FROM omega_report.chats  WHERE uniqueid = '".($_SESSION['uniqueid_llenado']). "'";
    $result = mysqli_query($link, $consulta);
	
    $fila = mysqli_fetch_array($result);
    
?>
	<div  id="datos-mensaje">
    <p class="Estilo3" style="margen-left:60px; color: #848484; ;">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
    <?php  
    if ($fila['estado_cliente'] == 1) {
        echo 'El cliente esta escribiendo...';
    } 
    
    
    
    ?></p>
    </div>

    

	
	
