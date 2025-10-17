<?php
 $server="192.168.100.212";
 $database = "sisma";
 $db_user = "root";
 $db_pass = "sisma802";
 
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