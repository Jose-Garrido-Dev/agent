<?php 

include('../../config_sisma.php');

$dom = new DOMDocument('1.0', 'utf-8');
$texto = "SELECT id, nombre, status FROM omega.p_sn_modulos";
$result = mysqli_query($link,$texto);

if(mysqli_num_rows($result) > 0){
    while($row = mysqli_fetch_assoc($result)){
        $option = $dom->createElement('option', $row['nombre']);
        $option->setAttribute('value',$row['id']);
        $option->setAttribute('name',$row['status']);
        if($row['id'] == 1){
            $option->setAttribute('selected','selected');
        }
        $dom->appendChild($option);
    }
    echo $dom->saveXML();
}
?>