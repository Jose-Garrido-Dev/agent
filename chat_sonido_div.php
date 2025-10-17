<?php
session_start();

	include "config.php";
	///consultamos a la base
    $consulta = "SELECT * FROM chats  WHERE  uniqueid = '".($_SESSION['uniqueid1']). "'";
    $result = mysqli_query($link, $consulta);
	
    $fila = mysqli_fetch_array($result);
   
       
?>

	<button id='muted' value="0" style='float: right; margin-right: 20px; <?php  
    if ($fila['estado_sonido'] == 0) {
        echo "display: none;";
        
    } else {
        echo "display: block;";
    }?>' type='button' class='close' data-toggle='tooltip' data-placement='bottom' title='Desactivar Sonido' aria-label='Close'>
        <a href='javascript:muted()' class='button'><img src='imagenes/sonido_desactivado.png'  width='25px'></a>
    </button>

    <button id='sonidoo' value="1" style='float: right; margin-right: 20px;<?php  
    if ($fila['estado_sonido'] == 1) {
        echo "display: none;";
        
    } else {
        echo "display: block;";
    }?>' type='button' class='close' data-toggle='tooltip' data-placement='bottom' title='Activar Sonido' aria-label='Close'>
        <a href='javascript:sonidoo()' class='button'><img src='imagenes/sonido_activo.png'  width='25px'></a>
    </button>
   
   
   
