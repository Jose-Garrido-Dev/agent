<?php

include('../../config_sisma.php');
$valor = htmlentities(mysqli_real_escape_string($link, $_POST['valor']));
$valor= str_replace('#', '', $valor);
$modulo = htmlentities(mysqli_real_escape_string($link, $_POST['moduloId']));

$texto_fpadre = "SELECT flujo FROM omega.p_sn_menu WHERE destino ='".$valor."' AND Idmodulo='".$modulo."' ";
$result_fpadre = mysqli_query($link,$texto_fpadre);
$row_fpadre = mysqli_fetch_assoc($result_fpadre);
$flujo = $row_fpadre['flujo'];
$texto = "SELECT nombre FROM omega.p_sn_validacion WHERE flujo = '".$flujo."' AND Idmodulo='".$modulo."' ";
$result = mysqli_query($link,$texto);
if(mysqli_num_rows($result) > 0){
    $dom = new DOMDocument('1.0', 'utf-8');
    $select = $dom->createElement('select');
    $select->setAttribute('multiple','multiple');
    $select->setAttribute('id','var_extras');
    $select->setAttribute('name','multi_var');
    $dom->appendChild($select);
    
    while($row = mysqli_fetch_assoc($result)){
        $nom = $row['nombre'];
        $nom = strtolower($nom);
        $nom= str_replace(' ', '', $nom);
        $option = $dom->createElement('option',$nom);
        $option->setAttribute('value',$nom);
        $select->appendChild($option);
    }
    echo $dom->saveXML();
}
?>