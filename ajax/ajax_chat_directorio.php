<?php

$idagente = $_POST['idagente'];
$uniqueid = $_POST['uniqueid'];

if(isset($_POST['rut']) && $_POST['rut'] != '' )
{
  $rut = $_POST['rut'];

}else{

  echo '<p>*Debe ingresar <b>rut</b></p>';
  exit();
}

if(isset($_POST['nombres']) && $_POST['nombres'] != '' )
{
  $nombres = $_POST['nombres'];

}else{

  echo '<p>*Debe ingresar <b>Nombres</b></p>';
  exit();
}


if(isset($_POST['correo']) && $_POST['correo'] != '' )
{
  $correo = $_POST['correo'];

}else{

  echo '<p>*Debe ingresar <b>Correo</b></p>';
  exit();
}


if(isset($_POST['empresa']) && $_POST['empresa'] != '' )
{
  $empresa = $_POST['empresa'];

}else{

  $empresa = 'sin empresa';
}

if(isset($_POST['telefono']) && $_POST['telefono'] != '' )
{
  $telefono = $_POST['telefono'];

}else{

  $telefono = '999999999';
}

if(isset($_POST['direccion']) && $_POST['direccion'] != '' )
{
  $direccion = $_POST['direccion'];

}else{

  echo '<p>*Debe ingresar <b>Direccion</b></p>';
  exit();
}


include '../config_sisma.php';

mysqli_select_db($link, $db_report);
    $texto = "INSERT INTO omega.contactos (rut,nombres,correo,empresa,telefono,direccion,idagente) VALUES ('".$rut."','".$nombres."','".$correo."','".$empresa."',".$telefono.",'".$direccion."',".$idagente.")";

    $result = mysqli_query($link, $texto) or die('Error ' . $texto);

   

    if ($result) {
        echo 1;
    } else {
        echo '*A ocurrido un problema al agregar el contacto';
    }

    $texto1 = "UPDATE omega_report.chats SET nombre_cliente = '".($nombres)."', id_cliente = '".($rut)."' WHERE uniqueid = '".($uniqueid)."'";

    $result1 = mysqli_query($link, $texto1) or die('Error ' . $texto1);




?>
