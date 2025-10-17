<?php
include('../../config_sisma.php');
$id_modulo = htmlentities(mysqli_real_escape_string($link, $_POST['edit_idmodulo']));
$nombre = htmlentities(mysqli_real_escape_string($link, $_POST['nombre']));
$codigo = htmlentities(mysqli_real_escape_string($link, $_POST['codigo']));
$status = htmlentities(mysqli_real_escape_string($link, $_POST['status']));
$color_fondo_primario = htmlentities(mysqli_real_escape_string($link, $_POST['color_fondo_primario']));
$color_fondo_secundario = htmlentities(mysqli_real_escape_string($link, $_POST['color_fondo_secundario']));
$color_letra_fecha_hora = htmlentities(mysqli_real_escape_string($link, $_POST['color_letra_fecha_hora']));
$color_letra_menu = htmlentities(mysqli_real_escape_string($link, $_POST['color_letra_menu']));
$color_botones_menu = htmlentities(mysqli_real_escape_string($link, $_POST['color_botones_menu']));
$ancho_logo = htmlentities(mysqli_real_escape_string($link, $_POST['ancho_logo']));
$tamano_letra_fecha_hora = htmlentities(mysqli_real_escape_string($link, $_POST['tamano_letra_fecha_hora']));
$tamano_letra_menu = htmlentities(mysqli_real_escape_string($link, $_POST['tamano_letra_menu']));
$alto_banda_superior = htmlentities(mysqli_real_escape_string($link, $_POST['alto_banda_superior']));
$alto_banda_inferior = htmlentities(mysqli_real_escape_string($link, $_POST['alto_banda_inferior']));

$impresora = htmlentities(mysqli_real_escape_string($link, $_POST['impresora']));
$orientacion = htmlentities(mysqli_real_escape_string($link, $_POST['edit_orientacion']));

$target_dir = "/var/www/html/omega/omega_new/presencial/public/img/";
$target_file = $target_dir.basename($_FILES["ruta_logo"]["name"]);
$ruta_logo = $_FILES["ruta_logo"]["name"];

$texto_file = "SELECT ruta_logo FROM omega.p_sn_modulos WHERE id = '".$id_modulo."' ";
$result_file = mysqli_query($link, $texto_file);
$row_file = mysqli_fetch_assoc($result_file); 

if($row_file['ruta_logo'] == $ruta_logo){
    $texto = "UPDATE omega.p_sn_modulos SET codigo='$codigo',  
    ancho_logo='$ancho_logo', 
    largo_logo='$largo_logo', 
    color_fondo_primario='$color_fondo_primario', 
    color_fondo_secundario='$color_fondo_secundario', 
    color_letra_fecha_hora='$color_letra_fecha_hora', 
    tamano_letra_fecha_hora='$tamano_letra_fecha_hora', 
    color_letra_menu='$color_letra_menu', 
    tamano_letra_menu='$tamano_letra_menu', 
    color_botones_menu='$color_botones_menu', 
    alto_banda_superior='$alto_banda_superior', 
    alto_banda_inferior='$alto_banda_inferior', 
    impresora='$impresora', 
    orientacion='$orientacion', 
    nombre='$nombre', 
    status='$status' WHERE id='".$id_modulo."' ";
}else{
    $texto = "UPDATE omega.p_sn_modulos SET codigo='$codigo', 
    ruta_logo='$ruta_logo', 
    ancho_logo='$ancho_logo', 
    largo_logo='$largo_logo', 
    color_fondo_primario='$color_fondo_primario', 
    color_fondo_secundario='$color_fondo_secundario', 
    color_letra_fecha_hora='$color_letra_fecha_hora', 
    tamano_letra_fecha_hora='$tamano_letra_fecha_hora', 
    color_letra_menu='$color_letra_menu', 
    tamano_letra_menu='$tamano_letra_menu', 
    color_botones_menu='$color_botones_menu', 
    alto_banda_superior='$alto_banda_superior', 
    alto_banda_inferior='$alto_banda_inferior', 
    impresora='$impresora', 
    orientacion='$orientacion', 
    nombre='$nombre', 
    status='$status' WHERE id='".$id_modulo."' ";
}

$result = mysqli_query($link, $texto);

if(!$result){
    $response = 'ERROR'." ".mysqli_error($link);
    die($response);
}else{
    move_uploaded_file($_FILES["ruta_logo"]["tmp_name"],  $target_dir.basename($_FILES["ruta_logo"]["name"]) );
    $response = 'SUCCESS';
    die($response);
}
mysqli_close($link);



?>