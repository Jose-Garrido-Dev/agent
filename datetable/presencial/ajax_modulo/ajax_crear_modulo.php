<?php
include('../../config_sisma.php');
$nombre = htmlentities(mysqli_real_escape_string($link, $_POST['nombre']));
$codigo = htmlentities(mysqli_real_escape_string($link,$_POST['codigo']));
$status = htmlentities(mysqli_real_escape_string($link,$_POST['status']));
$color_fondo_primario = htmlentities(mysqli_real_escape_string($link,$_POST['color_fondo_primario']));
$color_fondo_secundario = htmlentities(mysqli_real_escape_string($link,$_POST['color_fondo_secundario']));
$color_letra_fecha_hora = htmlentities(mysqli_real_escape_string($link,$_POST['color_letra_fecha_hora']));
$color_letra_menu = htmlentities(mysqli_real_escape_string($link,$_POST['color_letra_menu']));
$color_botones_menu = htmlentities(mysqli_real_escape_string($link,$_POST['color_botones_menu']));
$ancho_logo = htmlentities(mysqli_real_escape_string($link,$_POST['ancho_logo']));
$tamano_letra_fecha_hora = htmlentities(mysqli_real_escape_string($link,$_POST['tamano_letra_fecha_hora']));
$tamano_letra_menu = htmlentities(mysqli_real_escape_string($link,$_POST['tamano_letra_menu']));
$alto_banda_superior = htmlentities(mysqli_real_escape_string($link,$_POST['alto_banda_superior']));
$alto_banda_inferior = htmlentities(mysqli_real_escape_string($link,$_POST['alto_banda_inferior']));

$impresora = htmlentities(mysqli_real_escape_string($link,$_POST['impresora']));
$orientacion = htmlentities(mysqli_real_escape_string($link,$_POST['orientacion']));

$target_dir = "/var/www/html/omega/omega_new/presencial/public/img/";
$target_file = $target_dir.basename($_FILES["ruta_logo"]["name"]);
$ruta_logo = $_FILES["ruta_logo"]["name"];

$texto = "INSERT INTO omega.p_sn_modulos 
(codigo, 
ruta_logo, 
ancho_logo, 
largo_logo, 
color_fondo_primario, 
color_fondo_secundario, 
color_letra_fecha_hora, 
tamano_letra_fecha_hora, 
color_letra_menu, 
tamano_letra_menu, 
color_botones_menu, 
alto_banda_superior, 
alto_banda_inferior, 
impresora, 
orientacion, 
nombre, 
status ) VALUES (
    '$codigo',
    '$ruta_logo',
    '$ancho_logo',
    '$largo_logo',
    '$color_fondo_primario',
    '$color_fondo_secundario',
    '$color_letra_fecha_hora',
    '$tamano_letra_fecha_hora',
    '$color_letra_menu',
    '$tamano_letra_menu',
    '$color_botones_menu',
    '$alto_banda_superior',
    '$alto_banda_inferior', 
    '$impresora',
    '$orientacion',
    '$nombre',
    '$status')";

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