<?php
include './user_status.php';
include './functions/testing.php';

$idattach = $_REQUEST['idattach'];

//Archivos Adjuntos
include("config_sisma.php");
mysqli_select_db($link,$db_report);
$query="DELETE FROM sismareport.email_answer_attach WHERE id='".$idattach."'";
$result = mysqli_query($link,$query);

if($result){
    echo '1';
}else{
    echo '0';
}


?>