<?php

include('../../config_sisma.php');

$cola = htmlentities(mysqli_real_escape_string($link, $_POST['cola']));
$valor = htmlentities(mysqli_real_escape_string($link, $_POST['valor']));
$modulo = htmlentities(mysqli_real_escape_string($link, $_POST['moduloId']));
$valor= str_replace('#', '', $valor);

$texto = "SELECT id FROM sisma.queues WHERE id = '".$cola."' ";
$result = mysqli_query($link,$texto);
$row = mysqli_fetch_assoc($result);
$id_cola = $row['id'];

$texto_up = "UPDATE omega.p_sn_textos SET nombre='$_POST[cola]' WHERE id='".$valor."' AND Idmodulo='".$modulo."' ";
$result_up = mysqli_query($link, $texto_up);

?>