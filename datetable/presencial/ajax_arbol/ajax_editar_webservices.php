<?php 

include('../../config_sisma.php');
$valor = htmlentities(mysqli_real_escape_string($link, $_POST['valor']));
$valor= str_replace('#', '', $valor);
$nombre_val = htmlentities(mysqli_real_escape_string($link, $_POST['nombre']));
$url = htmlentities(mysqli_real_escape_string($link, $_POST['url']));
$metodo = htmlentities(mysqli_real_escape_string($link, $_POST['metodo']));
$formato = htmlentities(mysqli_real_escape_string($link, $_POST['formato']));
$modulo = htmlentities(mysqli_real_escape_string($link, $_POST['moduloId']));

$texto_val = "SELECT nombre FROM omega.p_sn_textos WHERE id='".$valor."' AND Idmodulo='".$modulo."' ";
$result_val = mysqli_query($link, $texto_val);
$row = mysqli_fetch_assoc($result_val);
$id_ws = $row['nombre'];

$texto = "UPDATE omega.p_sn_webservice SET nombre='$nombre_val', url='$url', metodo='$metodo', formato='$formato' WHERE id='".$id_ws."' AND Idmodulo='".$modulo."' ";
$result = mysqli_query($link, $texto);


if(isset($_POST['selected'])){
    $array = $_POST['selected'];
    if(!empty($array)){
        for($i = 0; $i < count($array); $i++){
            $variable = $array[$i];
            $texto_var = "SELECT nombre_variable FROM omega.p_sn_variables WHERE id_ws ='".$id_ws."' AND Idmodulo='".$modulo."' ";
            $result_var = mysqli_query($link, $texto_var);
            if(!mysqli_num_rows($result_var) > 0){
                $row_var = mysqli_fetch_assoc($result_var);
                if($row_var['nombre_variable'] != $variable){
                    $texto_var_ins = "INSERT INTO omega.p_sn_variables (id_ws, nombre_variable, Idmodulo) VALUES ('$id_ws','$variable','$modulo')"; 
                    $result_var_ins = mysqli_query($link, $texto_var_ins);
                }
            }
        
        }
    }
}

if(isset($_POST['resp'])){
    $arr_diff = array();
    $resp = $_POST['resp'];
    
    $texto_resp = "SELECT nombre FROM omega.p_sn_textos AS texto INNER JOIN omega.p_sn_menu AS menu ON menu.destino = texto.id WHERE menu.origen ='".$valor."' AND texto.nombre != '_ERROR_' AND texto.Idmodulo='".$modulo."' ";
    $result_resp = mysqli_query($link, $texto_resp);
    while($row_resp = mysqli_fetch_array($result_resp)){
        array_push($arr_diff, $row_resp['nombre']);
    }
    $diferente = array_diff($resp, $arr_diff);
    foreach ($diferente as $value) {
        $texto_resp_ins = "INSERT INTO omega.p_sn_textos (nombre, tipo, Idmodulo) VALUES ('$value',4,'$modulo') "; 
        $result_resp_ins = mysqli_query($link, $texto_resp_ins);
        $id_resp = mysqli_insert_id($link);

        $texto_menu_resp = "INSERT INTO omega.p_sn_menu (origen, destino, Idmodulo) VALUES ('$valor','$id_resp','$modulo') ";
        $result_menu_resp = mysqli_query($link, $texto_menu_resp);
    }
}
?>