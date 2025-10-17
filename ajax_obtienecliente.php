<?php
session_name('omegacrm');
session_start();
include("./config_sisma.php");
include './functions/testing.php';

$idCliente = $_POST['idcliente'];
write_log('IDCliente:'.$idCliente);
$tabla = $_SESSION["tabla_cliente"];

$texto = "SELECT * FROM ".$tabla." where idcliente='{$idCliente}'";
write_log($texto);
$result = mysqli_query($link, $texto);
$cant = mysqli_num_rows($result);

if ($cant > 0)
{
    $fila=mysqli_fetch_array($result);
	$resp['cant']=1;
	$resp['texto']='<table class="table Estilo3">
  <thead>
    <tr>
      <th scope="col">#</th>
      <th scope="col">Nombre</th>
      <th scope="col">Apellido Paterno</th>
	  <th scope="col">Apellido Materno</th>
      <th scope="col"></th>
    </tr>
  </thead>
  <tbody>
    <tr>
      <th scope="row">1</th>
      <td>'.$fila['campo1'].'</td>
      <td>'.$fila['campo2'].'</td>
	  <td>'.$fila['campo3'].'</td>
      <td><button style="float:right;" type="button" onclick="cambiar_cliente('."'".$fila['campo1']."','".$idCliente."'".')" class="button3">&nbsp;USAR&nbsp;</button></td>
    </tr>';
}
else
{	
	$resp['cant']=0;
	$resp['texto']='<p class="Estilo4"> Cliente no encontrado !!!</p><br><br>	
  <table class="table Estilo3">
  <thead>
    <tr>
      <th scope="col">#</th>
      <th scope="col">RUT</th>
      <th scope="col">NOMBRE</th>
    </tr>
  </thead>
  <tbody>
    <tr>
      <th scope="row">1</th>
      <td><input type="text" name="rut_cliente_nuevo" class="Estilo4" id="rut_cliente_nuevo" /></td>
      <td><input type="text" name="nombre_cliente_nuevo" class="Estilo4" id="nombre_cliente_nuevo" size="30"/></td>
      <td><button style="float:right;" type="button" onclick="crearcliente()" class="Estilo33">&nbsp;CREAR&nbsp;</button></td>
    </tr>';	
}	
mysqli_free_result($result); 
mysqli_close($link);

write_log(print_r($resp,1));

header('Content-type: application/json');
echo json_encode($resp);
?>