<?php 

include('../../config_sisma.php');

$orden = htmlentities(mysqli_real_escape_string($link, $_POST['orden']));
$nombre = htmlentities(mysqli_real_escape_string($link, $_POST['nombre']));
$status = htmlentities(mysqli_real_escape_string($link ,$_POST['status']));
$modulo = htmlentities(mysqli_real_escape_string($link, $_POST['id']));

/* UPDATE MODULO */
$texto_up = "UPDATE omega.p_sn_modulos SET nombre='$nombre', status='$status' WHERE id='".$modulo."' ";
$result_up = mysqli_query($link, $texto_up);

/* UPDATE ORDEN NIVEL */
$ordenNiveles = explode(",", $orden);
foreach($ordenNiveles as $ordenNivel){
    $value = explode("=", $ordenNivel);
    $texto = "UPDATE omega.p_sn_menu SET orden = '$value[1]' WHERE id ='".$value[0]."' ";
    $result = mysqli_query($link, $texto);
}

if($result || $result_up){
    $respuesta[] = array(
        "tipo" => 'success',
        "titulo" => "Exito...!!!",
        "texto" => 'Registros actualizados correctamente.');
    echo json_encode($respuesta);
}else{
    $respuesta[] = array(
        "tipo" => 'error',
        "titulo" => "Oppss...!!!",
        "texto" => 'Ocurrio un error inesperado.');
    echo json_encode($respuesta);
}

?>