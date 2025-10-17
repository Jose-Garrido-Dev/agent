<?php 

include('../config_sisma.php');

$id_modulo = $_POST['id_modulo'];
$idSitio = $_POST['idSitio'];
$nombre = $_POST['nombre'];
$codigo = $_POST['codigo'];
$status = $_POST['status'];
$color_primario = $_POST['color_primario'];
$color_secundario = $_POST['color_secundario'];
$color_letra_fecha_hora = $_POST['color_letra_fecha_hora'];
$color_letra_menu = $_POST['color_letra_menu'];
$color_botones_menu = $_POST['color_botones_menu'];
$logo = $_POST['logo'];
$largo_logo = $_POST['largo_logo'];
$ancho_logo = $_POST['ancho_logo'];
$tamano_letra_menu = $_POST['tamano_letra_menu'];
$tamano_letra_fecha_hora = $_POST['tamano_letra_fecha_hora'];
$alto_banda_superior = $_POST['alto_banda_superior'];
$alto_banda_inferior = $_POST['alto_banda_inferior'];
$impresora = $_POST['impresora'];

$logo_temporal = 'omega.png';

$texto = "UPDATE omega.p_sn_modulos SET codigo='$codigo', ruta_logo='$logo_temporal', ancho_logo='$ancho_logo', largo_logo='$largo_logo', color_fondo_primario='$color_primario', color_fondo_secundario='$color_secundario', color_letra_fecha_hora='$color_letra_fecha_hora', tamano_letra_fecha_hora='$tamano_letra_fecha_hora', color_letra_menu='$color_letra_menu', tamano_letra_menu='$tamano_letra_menu', color_botones_menu='$color_botones_menu', alto_banda_superior='$alto_banda_superior', alto_banda_inferior='$alto_banda_inferior', impresora='$impresora', orientacion='0', nombre='$nombre', status='$status' WHERE id='".$id_modulo."' ";

$result = mysqli_query($link, $texto);

if(!$result){
    $response = 'ERROR'." ".mysqli_error($link);
    die($response);
}else{
    $response = 'SUCCESS';
    die($response);
}
mysqli_close($link);

?>