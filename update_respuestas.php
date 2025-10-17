<?php
session_name('omegacrm');
session_start();
    include "config_sisma.php";
    
	///consultamos a la base
	$rut =  $_SESSION['rut'];
    $nombre =  $_SESSION['nombre'];
    $estado_mensaje = 0;
    print_r ($id);

    $texto = "SELECT * FROM omega.respuestas_modulo where estado=1 and idsitio=".$_SESSION["site"];
    

    $resultado = mysqli_query($link, $texto);

   
   
    
while ($fila = mysqli_fetch_array($resultado)) {
?>
<div><?php echo $fila["nombre"] . $fila["estado"] ?> </div>
<?php }	 ?>