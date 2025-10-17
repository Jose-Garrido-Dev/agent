<?php

include('../../config_sisma.php');
$nuevo_texto = htmlentities(mysqli_real_escape_string($link, $_POST['texto1']));
$valor1 = htmlentities(mysqli_real_escape_string($link, $_POST['valor1']));
$valor1= str_replace('#', '', $valor1);
$modulo = htmlentities(mysqli_real_escape_string($link, $_POST['moduloId']));


$texto_padre = "SELECT origen, destino FROM omega.p_sn_menu WHERE origen ='".$valor1."' AND Idmodulo='".$modulo."' ";
$result_padre = mysqli_query($link, $texto_padre);
$row_padre = mysqli_fetch_assoc($result_padre);
$padre = $row_padre['origen'];
$hijo = $row_padre['destino'];

$texto_tipo = "SELECT tipo FROM omega.p_sn_textos WHERE id ='".$hijo."' AND Idmodulo='".$modulo."' ";
$result_tipo = mysqli_query($link,$texto_tipo);
$row_tipo = mysqli_fetch_assoc($result_tipo);
$tipo_tipo = $row_tipo['tipo'];

$texto_padre = "SELECT tipo FROM omega.p_sn_textos WHERE id ='".$padre."' AND Idmodulo='".$modulo."' ";
$result_padre = mysqli_query($link,$texto_padre);
$row_padre = mysqli_fetch_assoc($result_padre);
$tipo_padre = $row_padre['tipo'];
    
if($tipo_padre == 3){
    $respuesta[] = array(
        "tipo" => 'error',
        "titulo" => "Oppss...!!!",
        "texto" => 'No puedes crear aquí ');
    echo json_encode($respuesta);
}else{
    if($tipo_tipo == 2){
        $respuesta[] = array(
            "tipo" => 'error',
            "titulo" => "Oppss...!!!",
            "texto" => 'No puedes crear aquí ');
        echo json_encode($respuesta);
    }elseif($tipo_tipo == 3){
        $respuesta[] = array(
            "tipo" => 'error',
            "titulo" => "Oppss...!!!",
            "texto" => 'No puedes crear aquí ');
        echo json_encode($respuesta);
    }else{
        if(!empty($nuevo_texto)){
            $texto = "INSERT INTO omega.p_sn_textos (nombre, tipo,Idmodulo) VALUES ('$nuevo_texto', 1,'$modulo')";
            $result = mysqli_query($link,$texto);
            $id_texto = mysqli_insert_id($link);
        
            if($result){
                if($valor1 !=0){
        
                    $texto3 = "SELECT tipo FROM omega.p_sn_textos WHERE id ='".$valor1."' AND Idmodulo='".$modulo."' ";
                    $result3 = mysqli_query($link,$texto3);
                    $row = mysqli_fetch_assoc($result3);
                    $tipo = $row['tipo'];
        
                    $texto_fpadre = "SELECT flujo FROM omega.p_sn_menu WHERE destino ='".$valor1."' AND Idmodulo='".$modulo."' ";
                    $result_fpadre = mysqli_query($link,$texto_fpadre);
                    $row_fpadre = mysqli_fetch_assoc($result_fpadre);
                    $texto2 = "INSERT INTO omega.p_sn_menu (flujo, origen, destino, Idmodulo) VALUES ('$row_fpadre[flujo]','$valor1','$id_texto','$modulo')";
                    $result2 = mysqli_query($link,$texto2);
                    $respuesta[] = array(
                        "tipo" => 'success',
                        "titulo" => "Bien...!!!",
                        "texto" => 'Registro creado con exito!!!');
                    echo json_encode($respuesta);
                }else{
                    $nivel = 1;

                    $texto_fmax = "SELECT MAX(flujo) as flujo FROM `omega.p_sn_menu` WHERE Idmodulo='".$modulo."'";
                    $result_fmax = mysqli_query($link, $texto_fmax);
                    $row_fmax = mysqli_fetch_assoc($result_fmax);
                    $flujo_secuencia = "";
                    if($row_fmax['flujo'] == 0 ){
                        $flujo_secuencia = 1;
                    }else{
                        $flujo_secuencia = $row_fmax['flujo'] + 1;
                    }
                    $texto2 = "INSERT INTO omega.p_sn_menu (nivel,flujo, destino, Idmodulo) VALUES ('$nivel','$flujo_secuencia','$id_texto','$modulo')";
                    $result2 = mysqli_query($link,$texto2);
                    $respuesta[] = array(
                        "tipo" => 'success',
                        "titulo" => "Bien...!!!",
                        "texto" => 'Registro creado con exito en nivel 1!!!');
                    echo json_encode($respuesta);
                }   
            }else{
                echo "Error:".$texto."<br>".$result->error;
            }
        }else{
            $respuesta[] = array(
                "tipo" => 'error',
                "titulo" => "Oppss...!!!",
                "texto" => 'El campo esta vacío!');
            echo json_encode($respuesta);
        }
    }
}




?>