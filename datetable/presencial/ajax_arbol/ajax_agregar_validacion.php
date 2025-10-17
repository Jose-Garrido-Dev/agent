<?php 
include('../../config_sisma.php');

$valor = htmlentities(mysqli_real_escape_string($link, $_POST['valor']));
$valor= str_replace('#', '', $valor);
$nombre_val = htmlentities(mysqli_real_escape_string($link, $_POST['nombre_val']));
$url = htmlentities(mysqli_real_escape_string($link, $_POST['url']));
$metodo = htmlentities(mysqli_real_escape_string($link, $_POST['metodo']));
$formato = htmlentities(mysqli_real_escape_string($link, $_POST['formato']));
$modulo = htmlentities(mysqli_real_escape_string($link, $_POST['moduloId']));

$array = $_POST['selected'];
$resp = $_POST['resp'];
$texto = "INSERT INTO omega.p_sn_webservice (nombre, url, metodo, formato, Idmodulo) VALUES ('$nombre_val','$url','$metodo','$formato','$modulo')";
$result = mysqli_query($link,$texto);
$id_ws = mysqli_insert_id($link);

//CREAR CICLO FOR PARA CREAR VARIABLES
$texto_texto = "INSERT INTO omega.p_sn_textos (nombre, tipo, Idmodulo) VALUES ($id_ws, 5,'$modulo') ";
$result_texto = mysqli_query($link,$texto_texto);
$id_texto = mysqli_insert_id($link);

if($result_texto === TRUE){
    if($valor  != 0){
        for($i = 0; $i < count($array); $i++){
            if(!empty($array[$i])){
                $respuestas = $array[$i];
                $texto1 = "INSERT INTO omega.p_sn_variables (id_ws, nombre_variable, Idmodulo) VALUES ('$id_ws','$respuestas','$modulo')";
                $result1 = mysqli_query($link,$texto1);
            }
        }
        $texto_fpadre = "SELECT flujo FROM omega.p_sn_menu WHERE destino ='".$valor."' AND Idmodulo='".$modulo."' ";
        $result_fpadre = mysqli_query($link,$texto_fpadre);
        $row_fpadre = mysqli_fetch_assoc($result_fpadre);
        
        $texto2 = "INSERT INTO omega.p_sn_menu (flujo, origen, destino, Idmodulo ) VALUES ('$row_fpadre[flujo]','$valor','$id_texto','$modulo')";
        $result2 = mysqli_query($link,$texto2);

        if(!empty($resp)){
            for($i = 0; $i < count($resp); $i++){
                if(!empty($resp[$i])){
                    $respuestas = $resp[$i];
                    $texto3 = "INSERT INTO omega.p_sn_textos (nombre, tipo,Idmodulo) VALUES ('$respuestas', 4,'$modulo')";
                    $result3 = mysqli_query($link,$texto3);
                    $resp_text = mysqli_insert_id($link);

                    $texto4 = "INSERT INTO omega.p_sn_menu (flujo, origen, destino, Idmodulo) VALUES ('$row_fpadre[flujo]','$id_texto','$resp_text', '$modulo')";
                    $result4 = mysqli_query($link,$texto4);

                    $texto5 = "INSERT INTO omega.p_sn_respuestas (id_ws, nombre_respuesta,Idmodulo) VALUES ('$id_ws','$respuestas','$modulo')";
                    $resul5 = mysqli_query($link, $texto5);
                }
            }
        }
        $respuesta[] = array(
            "tipo" => 'success',
            "titulo" => "Bien...!!!",
            "texto" => 'Registro creado con exito!!!');
        echo json_encode($respuesta);
    }else{
        $nivel = 1;
        $respuesta[] = array(
            "tipo" => 'error',
            "titulo" => "Ops...!!!",
            "texto" => 'No puedes crear una validacion en nivel 1');
        echo json_encode($respuesta);
    }
}else{
    $respuesta[] = array(
        "tipo" => 'error',
        "titulo" => "ERROR INTERNO!!",
        "texto" => 'No se recibio valor de origen');
    echo json_encode($respuesta);
}

?>