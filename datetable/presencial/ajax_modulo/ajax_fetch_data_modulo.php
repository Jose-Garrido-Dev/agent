<?php 

if($_SERVER['REQUEST_METHOD'] == 'POST'){
    
    include('../../config_sisma.php');
    
    mysqli_set_charset($link, "utf8");
    
    $id = $_POST['id'];
    
    $texto = "SELECT * FROM omega.p_sn_modulos WHERE id = {$id} ";
    $result = mysqli_query($link, $texto);
    $json_array = array();
    while($row = mysqli_fetch_assoc($result)){

        $json_array = $row;
    }

    echo json_encode($json_array);

}else{
    exit();
}

?>