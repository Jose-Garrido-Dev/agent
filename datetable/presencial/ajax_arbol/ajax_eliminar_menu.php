<?php
include('../../config_sisma.php');
$valor = htmlentities(mysqli_real_escape_string($link, $_POST['valor']));
$valor1= str_replace('#', '', $valor);
$modulo = htmlentities(mysqli_real_escape_string($link, $_POST['moduloId']));

$texto = "SELECT tipo, nombre FROM omega.p_sn_textos WHERE id = '".$valor1."' AND Idmodulo='".$modulo."' ";
$result = mysqli_query($link, $texto);
$row = mysqli_fetch_assoc($result);
$tipo = $row['tipo'];
$nombre = $row['nombre'];

$texto_delete = "DELETE FROM omega.p_sn_menu WHERE origen = '".$valor1."' OR destino = '".$valor1."' AND Idmodulo='".$modulo."' ";
$result_delete = mysqli_query($link, $texto_delete) or trigger_error(mysqli_error()." in ".$texto_delete);

if($tipo == 1){
    $texto_t1 =  "DELETE FROM omega.p_sn_textos WHERE id = '".$valor1."' AND Idmodulo='".$modulo."' ";
    $result_t1 = mysqli_query($link, $texto_t1);
}elseif($tipo == 2){    
    $texto_del_val = "DELETE FROM omega.p_sn_validacion WHERE id = '".$nombre."' AND Idmodulo='".$modulo."' ";
    $result_del_val = mysqli_query($link, $texto_del_val);
    $texto_t2 =  "DELETE FROM omega.p_sn_textos WHERE id = '".$valor1."' AND Idmodulo='".$modulo."' ";
    $result_t2 = mysqli_query($link, $texto_t2);
}elseif($tipo == 3){
    $texto_t1 =  "DELETE FROM omega.p_sn_textos WHERE id = '".$valor1."' AND Idmodulo='".$modulo."' ";
    $result_t1 = mysqli_query($link, $texto_t1);
}elseif($tipo == 4){
    $texto_t1 =  "DELETE FROM omega.p_sn_textos WHERE id = '".$valor1."' AND Idmodulo='".$modulo."' ";
    $result_t1 = mysqli_query($link, $texto_t1);
}elseif($tipo == 5){
    $texto_del_ws = "DELETE FROM omega.p_sn_webservice WHERE id = '".$nombre."' AND Idmodulo='".$modulo."' ";
    $result_del_ws = mysqli_query($link, $texto_del_ws);

    $texto_t1 =  "DELETE FROM omega.p_sn_textos WHERE id = '".$valor1."' AND Idmodulo='".$modulo."' ";
    $result_t1 = mysqli_query($link, $texto_t1);
}
