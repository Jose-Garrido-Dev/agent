<?php

include('../../config_sisma.php');

$valor3 = htmlentities(mysqli_real_escape_string($link, $_POST['valor3']));
$valor3= str_replace('#', '', $valor3);
$cola = htmlentities(mysqli_real_escape_string($link, $_POST['cola1']));
$letra = htmlentities(mysqli_real_escape_string($link, $_POST['letra']));
$longitud = htmlentities(mysqli_real_escape_string($link, $_POST['longitud']));
$modulo= htmlentities(mysqli_real_escape_string($link, $_POST['moduloId']));

$texto_padre = "SELECT origen, destino FROM omega.p_sn_menu WHERE destino ='".$valor3."' AND Idmodulo='".$modulo."'";
$result_padre = mysqli_query($link, $texto_padre);
$row_padre = mysqli_fetch_assoc($result_padre);
$padre = $row_padre['origen'];
$hijo = $row_padre['destino'];

$texto_tipo = "SELECT tipo FROM omega.p_sn_textos WHERE id ='".$hijo."' AND Idmodulo='".$modulo."' ";
$result_tipo = mysqli_query($link,$texto_tipo);
$row_tipo = mysqli_fetch_assoc($result_tipo);
$tipo_tipo = $row_tipo['tipo'];

if($tipo_tipo == 3){
    echo "No puedes crear aquí";
/* }elseif($tipo_tipo == 3/2){
    echo "No puedes crear aquí"; */
}else{
    $texto_contar = "SELECT COUNT(origen) as contar FROM omega.p_sn_menu WHERE origen ='".$hijo."' AND Idmodulo='".$modulo."' ";
    $result_contar = mysqli_query($link,$texto_contar);
    $row_contar = mysqli_fetch_assoc($result_contar);
    $contar = $row_contar['contar'];

    if($contar >= 1){
        echo "No puedes crear aquí, contador de registro.";
    }else{
        $texto = "INSERT INTO omega.p_sn_textos (nombre, tipo,Idmodulo) VALUES ('$cola', 3,'$modulo')";
        $result = mysqli_query($link,$texto);
        $id_texto = mysqli_insert_id($link);

        if($result === TRUE){
            if($valor3  != 0){
                $texto_fpadre = "SELECT flujo FROM omega.p_sn_menu WHERE destino ='".$valor3."' AND Idmodulo='".$modulo."' ";
                $result_fpadre = mysqli_query($link,$texto_fpadre);
                $row_fpadre = mysqli_fetch_assoc($result_fpadre);
                $texto2 = "INSERT INTO omega.p_sn_menu (flujo, origen, destino, Idmodulo) VALUES ('$row_fpadre[flujo]','$valor3','$id_texto','$modulo')";
                $result2 = mysqli_query($link,$texto2);
                echo "Registro creado con exito!";
            }else{
                $nivel = 1;
                echo "No puedes crear una derivacion en nivel 1";
            }
        }else{
            echo "Error:".$texto."<br>".$result->error;
        }
    }
}
?>