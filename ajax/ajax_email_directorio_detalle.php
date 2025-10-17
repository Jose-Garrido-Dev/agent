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

$idatencion=$_POST['id_atencion'];
write_log('idatencion:'.$idatencion);
$idgestion=$_POST['idgestion'];
write_log('idgestion:'.$idgestion);

include '../config_sisma.php';
$texto_rut = "select idcliente from sismareport.contactos where idcliente = '".$idcliente."'";
write_log($texto_rut);

$result_rut = mysqli_query($link,$texto_rut);
$fila_datos = mysqli_fetch_array($result_rut);
$rows = mysqli_num_rows($result_rut);
if ($rows == 1) 
{
      echo "<script>document.getElementById('val_rut').innerHTML = '*Campo ya registrado';document.getElementById('val_rut').style.display = 'block';</script>";
 	  write_log("<script>document.getElementById('val_rut').innerHTML = '*Campo ya registrado';document.getElementById('val_rut').style.display = 'block';</script>");
}
else
{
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
		 $nombre='idcliente';
		 $aux1='campo1';
		 $aux2='campo2';
		 $nombre_apellido = $$aux1." ".$$aux2;
         $texto1  =   "UPDATE omega_report.interacciones_activas SET nombre_cliente='".$nombre_apellido."',id_cliente='".$$nombre."' WHERE id = ".$idatencion . " ";
		 write_log($texto1);
         $result1 = mysqli_query($link, $texto1) or die('Error' . mysqli_errno());
        if ($result1) 
		{
			  $texto1 = "select id_gestion  from omega_report.interacciones_activas where id = ".$idatencion . " ";
			  write_log($texto_rut);
			  $result1 = mysqli_query($link,$texto1);
			  $fila_datos = mysqli_fetch_array($result1);
			  $idgestion=$fila_datos['id_gestion'];
			  mysqli_free_result($result1);    
			
              $texto1  =   "UPDATE sismareport.inbound_motivos SET cliente='".$nombre_apellido."',id_cliente='".$$nombre."' WHERE id = ".$idgestion . " ";
			  write_log($texto1);
			  $result1 = mysqli_query($link, $texto1) or die('Error' . mysqli_errno());
		      if ($result1) 
			  { 	  
			       echo 11;
			   } 
			   else {
				   echo '*A ocurrido un problema al actualizar el contacto';
			   }  
        } 
		 else {
               echo '*A ocurrido un problema al actualizar el contacto';
        }
    } 
	else {
        //echo '*A ocurrido un problema al agregar el contacto';
    }
}
?>
