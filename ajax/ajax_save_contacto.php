<?php
include '../user_status.php';

$idagente = $_POST['idagente'];

if(isset($_POST['nombres']) && $_POST['nombres'] != '' )
{
  $nombres = $_POST['nombres'];

}else{

  echo '<p>*Debe ingresar <b>Nombres</b></p>';
  exit();
}

if(isset($_POST['apellidos']) && $_POST['apellidos'] != '' )
{
  $apellidos = $_POST['apellidos'];

}else{

  echo '<p>*Debe ingresar <b>Apellidos</b></p>';
    exit();
}


if(isset($_POST['correo']) && $_POST['correo'] != '' )
{
  $correo = $_POST['correo'];

}else{

  echo '<p>*Debe ingresar <b>Correo</b></p>';
  exit();
}


include '../config_sisma_new.php';



mysqli_select_db($link,$db_report);
$texto = "SELECT correo from sismareport.contactos WHERE correo = '".$correo."' AND idagente='".$idagente."'";
$result = mysqli_query($link,$texto);
if(mysqli_num_rows($result) > 0 ){

  echo '<p>*El <b>Correo</b> ingresado ya fue registrado. </p>';
}else {
  $texto = "INSERT INTO sismareport.contactos (nombres,apellidos,correo,idagente) VALUES ('".$nombres."','".$apellidos."','".$correo."','".$idagente."') ";
  $result = mysqli_query($link,$texto);

  if($result){
    mysqli_close($link);
      echo 1;
  }
}



?>
