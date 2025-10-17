
    <?php
session_start();

	include "config.php";
	///consultamos a la base
    $consulta = "SELECT * FROM chats WHERE uniqueid = '".($_SESSION['uniqueid']). "'";
    $result = mysqli_query($link, $consulta);
	
    $fila = mysqli_fetch_array($result);
   
       
?>

	<input id='estado_chatt' value="<?php echo $fila['estado']; ?>" type='hidden'>
   

    
   
	
	
