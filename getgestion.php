<?php 
session_name('omegacrm');
session_start();

include("./config_sisma.php");
include './functions/testing.php';
$idcliente = $_GET["rut"];
$origen = $_GET["origen"];
$tipo_cola = $_GET["tipo_cola"];
write_log('RUT:'.$idcliente.'/origen:'.$origen.'/tipo_cola:'.$tipo_cola);

if ( (trim($idcliente)!= trim("")) && ($idcliente != 'null') && (strlen($idcliente) != 0) && ($tipo_cola != 4)) // tiene id_cliente pero NO es WhatsApp
	$consulta_modal_gestiones = "SELECT * FROM omega_report.gestiones WHERE id_cliente='{$idcliente}' and id_sitio='{$_SESSION["site"]}' order by id desc limit 5";	
else
{	
		switch ($tipo_cola) 
		{
				
				case 1: // inbound
				    // campo 5 es telefono fijo y campo 6 es celular
					$consulta_datos = "SELECT * FROM ".$_SESSION["tabla_cliente"]." WHERE campo5='".$origen."' or campo6='".$origen."' limit 1";
					break;
				case 2: //correo
					$consulta_datos = "SELECT * FROM ".$_SESSION["tabla_cliente"]." WHERE campo4='".$origen."' limit 1";
					break;
				case 4: //whatsapp
					// Para WhatsApp buscar por número de teléfono en campo5 (fijo) y campo6 (celular)
					$consulta_datos = "SELECT * FROM ".$_SESSION["tabla_cliente"]." WHERE campo5='".$origen."' or campo6='".$origen."' limit 1";
					break;	
		}
	    $result_datos = mysqli_query($link, $consulta_datos);
		$rows = mysqli_num_rows($result_datos);
		write_log($consulta_datos.'/cant=:'.$rows);
	    if ($rows >= 1) 
		{	
			$fila_datos = mysqli_fetch_array($result_datos);
			$idcliente=$fila_datos['idcliente'];
		    $consulta_modal_gestiones = "SELECT * FROM omega_report.gestiones WHERE id_cliente='$idcliente' and id_sitio='{$_SESSION["site"]}' order by id desc limit 5";	
		}	
		else
			$consulta_modal_gestiones = "SELECT * FROM omega_report.gestiones WHERE origen='{$origen}' and id_sitio='{$_SESSION["site"]}' order by id desc limit 5";	
}

write_log($consulta_modal_gestiones);
$result_info1_gestiones = mysqli_query($link, $consulta_modal_gestiones);
$rows_resultmodal1 = mysqli_num_rows($result_info1_gestiones);
write_log('cant='.$rows_resultmodal1);

if ($rows_resultmodal1 >= 1) 
{
        while($fila_cliente21 = mysqli_fetch_array($result_info1_gestiones)) : ?>
				<li class="list-group-item" style="height: 15rem;">
				<p>
							<label class="Estilo4"  for="exampleFormControlSelect1"><strong>FECHA</strong><strong style="margin-left:33px;">:</strong><span style="margin-left:20px;"><?php echo $fila_cliente21['fecha_hora'];?></span></label><br> 
							<label class="Estilo4"  for="exampleFormControlSelect1"><strong>AGENTE</strong><strong style="margin-left:25px;">:</strong><span style="margin-left:20px;"><?php echo $fila_cliente21['ejecutivo'];?></span></label><br>
							<label class="Estilo4"  for="exampleFormControlSelect1"><strong>COLA</strong><strong style="margin-left:41px;">:</strong><span style="margin-left:20px;"><?php echo $fila_cliente21['cola'];?></span></label><br>
							<label class="Estilo4"  for="exampleFormControlSelect1"><strong>MOTIVO</strong><strong style="margin-left:28px;">:</strong><span style="margin-left:20px;"><?php echo $fila_cliente21['motivo'];?></span></label><br>
							<label class="Estilo4"  for="exampleFormControlSelect1"><strong>SUBMOTIVO</strong><strong style="margin-left:3px;">:</strong><span style="margin-left:20px;"><?php echo $fila_cliente21['submotivo'];?></span></label>
				</li>     
            <?php endwhile; ?>
            <?php 
        }
	
	if ($rows_resultmodal1 == 0)
	{
?>
		 <tr>
		  <td class="Estilo155"><?php echo "Sin";?></td>
		  <td class="Estilo155"><?php echo "registros"?></td>
		  <td class="Estilo155"><?php echo "anteriores.";?></td>
        </tr>
		<?php 
	  }
?>

