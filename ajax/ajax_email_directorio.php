<?php
session_name('omegacrm');
session_start();
include '../functions/testing.php';

$i=1;
foreach ($_SESSION['contactos'] as $v1=>$v2) 
{
	      $nombre=$v2['field'];
          $$nombre=$_POST[ $nombre];
		  write_log($$nombre=$_POST[ $nombre]); 	
	      $i++;
}


include '../config_sisma.php';
mysqli_select_db($link, $db_report);

$texto='';$texto2='';
foreach ($_SESSION['contactos'] as $v1=>$v2) 
{	  
		  $nombre=$v2['field'];
		  $texto=$texto.",".$nombre;
		  $texto2=$texto2.",'".$$nombre."'";
}
$texto=substr($texto,1);
$texto2=substr($texto2,1);
	
$texto = "INSERT INTO sismareport.contactos (".$texto.") VALUES (".$texto2.")";
write_log($texto);

$result = mysqli_query($link,$texto);
if ($result) 
{
        echo 1;
} else {
        //echo '*A ocurrido un problema al agregar el contacto';
}
?>
