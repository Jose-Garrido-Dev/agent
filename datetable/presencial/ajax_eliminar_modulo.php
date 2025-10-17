<?php 

include('../config_sisma.php');

$id = htmlentities(mysqli_real_escape_string($link, $_POST['id']));

$texto =  "DELETE FROM omega.p_sn_modulos WHERE id = '".$id."' ";
$result = mysqli_query($link, $texto);


?>