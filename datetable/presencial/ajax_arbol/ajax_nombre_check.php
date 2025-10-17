<?php
include('../../config_sisma.php');

$nombre = strip_tags($_POST['nombre']);
$modulo = htmlentities(mysqli_real_escape_string($link, $_POST['moduloId']));

$texto = "SELECT nombre FROM omega.p_sn_validacion WHERE nombre ='".$nombre."' AND Idmodulo='".$modulo."' ";
$result = mysqli_query($link, $texto);
if(mysqli_num_rows($result) > 0){
    echo "<span style='color:brown; padding-left:0.3rem; font-size:12px;'>El nombre ya existe. Intenta con otro.</span>";
}else{
    echo "<span style='color:green; padding-left:0.3rem; font-size:12px;'>Disponible.</span>";
}
?>