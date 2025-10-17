<?php 

include('../../config_sisma.php');

$valor = htmlentities(mysqli_real_escape_string($link, $_POST['valor']));
$valor= str_replace('#', '', $valor);
$nombre = htmlentities(mysqli_real_escape_string($link, $_POST['nombre']));
$titulo = htmlentities(mysqli_real_escape_string($link, $_POST['titulo']));
$texto = htmlentities(mysqli_real_escape_string($link, $_POST['texto']));
$largo = htmlentities(mysqli_real_escape_string($link, $_POST['largo']));
$tipo = htmlentities(mysqli_real_escape_string($link, $_POST['tipo']));
$rut = htmlentities(mysqli_real_escape_string($link, $_POST['rut']));
$modulo = htmlentities(mysqli_real_escape_string($link, $_POST['moduloId']));

$texto_val = "SELECT nombre FROM omega.p_sn_textos WHERE id='".$valor."' AND Idmodulo='".$modulo."' ";
$result_val = mysqli_query($link, $texto_val);
$row = mysqli_fetch_assoc($result_val);
$id_validacion = $row['nombre'];

$texto = "UPDATE omega.p_sn_validacion SET nombre='$nombre', titulo='$titulo', texto='$texto', largo='$largo', tipo='$tipo', rut='$rut' WHERE id='".$id_validacion."' AND Idmodulo='".$modulo."' ";
$result = mysqli_query($link, $texto);

if(!$result){
    $respuesta[] = array(
        "tipo" => 'error',
        "titulo" => "Oppss...!!!",
        "texto" => 'Vuelve a intentarlo. Si el error persiste, contacta a tu soporte');
    echo json_encode($respuesta);
}else{
    $respuesta[] = array(
        "tipo" => 'success',
        "titulo" => "Bien.",
        "texto" => 'Registro actualizado!!! ');
    echo json_encode($respuesta);
}
mysqli_close($link);