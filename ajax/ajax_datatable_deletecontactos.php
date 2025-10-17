<?php
$idcontacto = $_POST['idcontacto'];
include '../config_sisma.php';

mysqli_select_db($link, $db_report);
    $texto = "DELETE FROM sismareport.contactos WHERE idcliente=".$idcontacto;
    $result = mysqli_query($link, $texto ) or die('Error' . mysqli_errno());

    if (result) {
        echo 1;
    } else {
        echo '*A ocurrido un problema al eliminar el contacto';
    }
?>

