<?php

include '../config_sisma.php';

$value_email = $_POST['value_email'];
/**************************************************************************************************/
mysqlu_select_db($link,$db_report);

/*********************CONTAR NUMERO DE EMAILS NUEVOS **********************************************/

$hoy=date("Y-m-d");
$texto = "SELECT count(id) as cantidad FROM sismareport.email_inbound force index (index_fecha_state) WHERE state = 0 and fecha='".$hoy."'";
$result = mysqli_query($link, $texto);
$file_state = mysqli_fetch_assoc($result);
$total_emails = $file_state['cantidad'];
mysqli_free_result($result);


if($value_email < $total_emails || $value_email > $total_emails){
    echo $total_emails;
} else  {
    echo $value_email;
}


?>