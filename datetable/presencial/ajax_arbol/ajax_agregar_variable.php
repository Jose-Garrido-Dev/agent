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

$variable = strtolower($nombre);
$variable = str_replace(' ', '', $variable);

$texto_padre = "SELECT origen, destino FROM omega.p_sn_menu WHERE destino ='".$valor."' AND Idmodulo='".$modulo."' ";
$result_padre = mysqli_query($link, $texto_padre);
$row_padre = mysqli_fetch_assoc($result_padre);
$padre = $row_padre['origen'];
$hijo = $row_padre['destino'];

$texto_tipo = "SELECT tipo FROM omega.p_sn_textos WHERE id ='".$hijo."' AND Idmodulo='".$modulo."' ";
$result_tipo = mysqli_query($link,$texto_tipo);
$row_tipo = mysqli_fetch_assoc($result_tipo);
$tipo_tipo = $row_tipo['tipo'];

if($tipo_tipo == 3){
    $respuesta[] = array(
        "tipo" => 'error',
        "titulo" => "Oppss...!!!",
        "texto" => 'No puedes crear aquí ');
    echo json_encode($respuesta);
}else{
    if($valor == 0){
        $texto_contar = "SELECT COUNT(origen) as contar FROM omega.p_sn_menu WHERE origen ='".$padre."' AND Idmodulo='".$modulo."' ";
        $result_contar = mysqli_query($link,$texto_contar);
        $row_contar = mysqli_fetch_assoc($result_contar);
        $contar = $row_contar['contar'];
    }else{
        $texto_contar = "SELECT COUNT(origen) as contar FROM omega.p_sn_menu WHERE origen ='".$hijo."' AND Idmodulo='".$modulo."' ";
        $result_contar = mysqli_query($link,$texto_contar);
        $row_contar = mysqli_fetch_assoc($result_contar);
        $contar = $row_contar['contar'];
    }
    if($contar >= 1){
        $respuesta[] = array(
            "tipo" => 'error',
            "titulo" => "Oppss...!!!",
            "texto" => 'Hay mas opciones en el nivel seleccionado ');
        echo json_encode($respuesta);
    }else{
        $texto_tipo2 = "SELECT tipo FROM omega.p_sn_textos WHERE id ='".$hijo."' AND Idmodulo='".$modulo."' ";
        $result_tipo2 = mysqli_query($link,$texto_tipo2);
        $row_tipo2 = mysqli_fetch_assoc($result_tipo2);
        $tipo_tipo2 = $row_tipo2['tipo'];

        $texto_fpadre = "SELECT flujo FROM omega.p_sn_menu WHERE destino ='".$valor."' AND Idmodulo='".$modulo."' ";
        $result_fpadre = mysqli_query($link,$texto_fpadre);
        $row_fpadre = mysqli_fetch_assoc($result_fpadre);

        $texto = "INSERT INTO omega.p_sn_validacion (nombre, titulo, texto, largo, tipo, rut, flujo, Idmodulo) VALUES ('$nombre','$titulo','$texto','$largo','$tipo','$rut','$row_fpadre[flujo]','$modulo')";
        $result = mysqli_query($link,$texto);
        $id_validacion = mysqli_insert_id($link);

        $texto2 = "INSERT INTO omega.p_sn_textos (nombre, tipo,Idmodulo) VALUES ($id_validacion, 2,'$modulo')";
        $result2 = mysqli_query($link,$texto2);
        $id_texto = mysqli_insert_id($link);

        if($result && $result2){
            if($valor != 0){
                $texto2 = "INSERT INTO omega.p_sn_menu (flujo, origen, destino, Idmodulo) VALUES ('$row_fpadre[flujo]','$valor','$id_texto','$modulo')";
                $result2 = mysqli_query($link,$texto2);
            }else{
                $nivel = 1;
                $texto_fmax = "SELECT MAX(flujo) as flujo FROM omega.p_sn_menu WHERE Idmodulo='".$modulo."'";
                $result_fmax = mysqli_query($link, $texto_fmax);
                $row_fmax = mysqli_fetch_assoc($result_fmax);
                $flujo_secuencia = "";
                if($row_fmax['flujo'] == 0 ){
                    $flujo_secuencia = 1;
                }else{
                    $flujo_secuencia = $row_fmax['flujo'] + 1;
                }
                $texto2 = "INSERT INTO omega.p_sn_menu (flujo, nivel, destino, Idmodulo) VALUES ('$flujo_secuencia','$nivel','$id_texto','$modulo')";
                $result2 = mysqli_query($link,$texto2);
            }
            $respuesta[] = array(
                "tipo" => 'success',
                "titulo" => "Bien...!!!",
                "texto" => 'Registro creado con exito!!!');
            echo json_encode($respuesta);
        }else{
            echo "Error:".$texto."<br>".$result->error;
        }
    }
}
?>