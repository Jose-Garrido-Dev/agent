<?php

include './functions/testing.php';

header("Content-type: text/html; charset=ISO-8859-1");



$idemail  = $_REQUEST['idemail'];
$idattach = $_REQUEST['idattach'];
 
//Archivos Adjuntos
include("config_sisma.php"); 
mysqli_select_db($link,'sismareport');
$stexto="delete from email_answer_attach where id=".$idattach.' and correoid_inb='.$idemail;
mysqli_query($link, $stexto); 
echo $stexto;
header("Location:./email_inb_resp.php?idemail=".$idemail);
exit;
?>