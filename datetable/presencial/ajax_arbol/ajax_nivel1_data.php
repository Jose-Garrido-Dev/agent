<?php 

include('../../config_sisma.php');
$dom = new DOMDocument('1.0', 'utf-8');
if($_SERVER['REQUEST_METHOD'] == 'GET'){
    $modulo = $_GET['id'];
    
    $texto = "SELECT menu.id as id,nombre FROM omega.p_sn_menu AS menu INNER JOIN omega.p_sn_textos AS texto ON menu.destino = texto.id WHERE menu.Idmodulo='".$modulo."'  AND menu.nivel = 1 ORDER BY orden";
    $result = mysqli_query($link, $texto);
    if(mysqli_num_rows($result) > 0){
        while($row = mysqli_fetch_assoc($result)){
            $li = $dom->createElement('li',$row['nombre']);
            $li->setAttribute('value',$row['id']);
            $li->setAttribute('class','ui-state-default');
            $dom->appendChild($li);
        }
        echo $dom->saveXML();
    }
}

?>