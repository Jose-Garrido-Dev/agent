<?php
//  $server="localhost";
//  $database = "omegareport";
//  $db_user = "root";
//  $db_pass = "";
$cliente = "";

$server="192.168.100.212";
$database = "omega_report";
$db_user = "sisma";
$db_pass = "sismasoluciones802";

 if (!($link=mysqli_connect($server, $db_user, $db_pass)))
 {
  echo "Error conectando a la base de datos."; 
  exit(); 
 }
 
 if (!mysqli_select_db($link, $database)) 
 {
  echo "Error seleccionando la base de datos."; 
  exit(); 
 }
 

?> 
