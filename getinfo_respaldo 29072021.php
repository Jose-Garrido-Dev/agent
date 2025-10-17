<?php 
session_name('omegacrm');
session_start();

include("./config_sisma.php");
$idcliente=$_GET["idcliente"];
$tipo_cola=$_GET["tipocola"];
$origen=$_GET["origen"];

// Obtiene los datos del cliente
if (trim($idcliente)==trim("")) // empresa no solicita id_cliente
{	
		switch ($tipo_cola) 
		{
				case 1: // inbound
				    // campo 5 es telefono fijo y campo 6 es celular
					$consulta_datos = "SELECT * FROM sismareport.contactos  WHERE campo5='".$origen."' or campo6='".$origen."' limit 1";
					break;
		}
}
else
{	
	    $consulta_datos = "SELECT * FROM sismareport.contactos  WHERE idcliente='".$idcliente."' limit 1";
}

$result_datos = mysqli_query($link, $consulta_datos);
$rows = mysqli_num_rows($result_datos);

if ($rows >= 1) 
{
	    echo '<table class="table table-borderless"><tbody>';
		while($fila_datos = mysqli_fetch_array($result_datos))
		{ 
		     foreach ($_SESSION['contactos'] as $v1=>$v2) 
			 {
				      echo '<tr>';
					  echo '<td><strong class="Estilo3">'.$v2['campo'].'</strong></td><td>=</td><td class="Estilo3">'.$fila_datos[$v2['field']].'</td>';	  
					  echo '</tr>';
              }
		      
		 } 		
		 echo '</tbody></table>';
}
else
{
?>
<tr>
<td class="Estilo155"><?php echo "Esta";?></td>
<td class="Estilo155"><?php echo "es"?></td>
<td class="Estilo155"><?php echo "una prueba";?></td>
</tr>
<?php 
}
?>