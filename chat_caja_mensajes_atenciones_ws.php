

<?php
date_default_timezone_set('Europe/Madrid');
setlocale(LC_TIME, "spanish");
header('Content-Type: text/html; charset=UTF-8');
if (session_status() == PHP_SESSION_NONE) {
	session_start();
	}

	include "config.php";
	function formatearFecha($fecha){
		return date('g:i a', strtotime($fecha));
	}
	
	
	
	$scroll = false;
	$cliente = "";
	$id_secuencia = "";
	$id_secuencia2 = "";
	$tipo_agente = 0;
	$div = 0;
	$finagentestatus1 = 0;
	$finagentestatus = 0;
	///consultamos a la base
	
   $uniqueid_llenado=''; //$_SESSION['uniqueid_llenado_wsp']

	$consulta_cliente = "SELECT * FROM omega_report.whatsapp WHERE uniqueid = '" . $uniqueid_llenado . "'   ORDER BY id desc limit 1";
   $uniqueid='';
	if ($result_cliente = mysqli_query($link, $consulta_cliente))
	{	
		$fila_cliente = mysqli_fetch_array($result_cliente);
		//$uniqueid =$fila_cliente ['uniqueid'];
    }

	// $consulta_cliente2 = "SELECT * FROM omega_report.chat_inbound WHERE uniqueid = '" . $_SESSION['uniqueid_llenado'] . "'  ORDER BY id desc limit 1";
	// $result_cliente2 = mysqli_query($link, $consulta_cliente2);
	// $fila_cliente2 = mysqli_fetch_array($result_cliente2);	
	// $_SESSION['id_tipo'] = $fila_cliente['id_secuencia'];
	// $_SESSION['tipo'] = $fila_cliente['tipo'];
	
	$finagente = 0;
	$user = 1;
	$consulta1 = "SELECT * FROM omega_report.whatsapp WHERE uniqueid = '" . $uniqueid . "'";
	if ($result1 = mysqli_query($link, $consulta1))
	{	
		$fila1 = mysqli_fetch_array($result1);
		//$_SESSION['nombre_cliente1'] = $fila1['nombre_cliente'];
		//$_SESSION['id_cliente1'] = $fila1['id_cliente'];
     }
	
	
	$consulta = "SELECT * FROM omega_report.ws_message WHERE uniqueid = '" . $uniqueid_llenado . "'  ORDER BY id ASC";
	if ($result = mysqli_query($link, $consulta))
	{	
	while($fila = mysqli_fetch_array($result)) :
		$consulta1 = "SELECT * FROM omega_report.whatsapp WHERE uniqueid = '" . $fila['uniqueid'] . "'";
		$result1 = mysqli_query($link, $consulta1);
		$fila1 = mysqli_fetch_array($result1);
		$_SESSION['estado'] = $fila1['estado'];
		$_SESSION['nombre_cliente1'] = $fila1['nombre_cliente'];
		if ($user == 1) {
			// echo "<div   class='panel-body' ALIGN='left'><img style='float:left;' src='imagenes/userr.png' alt='User Avatar' class='img-circle' width='65px'/><h3>&nbsp;" . $fila1['nombre_cliente'] . "</h3></div>";
			$user = 2;
		
		}
		
		//CLIENTE IZQUIERDA
		$consulta_cliente = "SELECT * FROM omega_report.ws_message WHERE uniqueid = '" . $fila['uniqueid'] . "'   ORDER BY id desc limit 1";
			$result_cliente = mysqli_query($link, $consulta_cliente);
			$fila_cliente = mysqli_fetch_array($result_cliente);
			
				
		if ($fila['tipo'] == 1) {
			
			
	
			if ($cliente != ($fila1['nombre_cliente'])) {
				
				
				if ($finagente == 3) {
				
				
				}
				
				
			
			
				
					?>
						
			
						<input id="estado_chatt" type="hidden" value="1">
						<h6 align="center">
						<span style="position:absolute;" class="badge badge-secondary"><?php 
		date_default_timezone_set('America/Argentina/Buenos_Aires');
		
		//Dia-Mes-Año Hora:Minutos:Segundos
		$fecha = date('d-m-Y');
		
		//echo $fecha;
		?></span></h6><span>
			<!-- <h5 align="left"; 
			<?php echo "style='color: #FF5900;'";
			?>>&nbsp;<?php 
			if ($fila1['id_agente'] != "" ) {
				// $id_secuencia = $fila['id']; 
				// $ws_date = $fila['ws_date']; 
				// $fecha = $fila['fecha']; 
				// $consulta_secuencia = "UPDATE chat_message SET id_secuencia = $id_secuencia WHERE uniqueid = '" . $fila['uniqueid'] . "' AND id = '" . $fila['id'] . "' ";
				// mysqli_query($link, $consulta_secuencia);
				// $consulta_secuencia1 = "UPDATE chat_inbound SET id_secuencia = $id_secuencia WHERE uniqueid = '" . $fila['uniqueid'] . "' AND id = '" . $fila_cliente2['id'] . "' ";
				// mysqli_query($link, $consulta_secuencia1); 
				// $consulta3 = "INSERT INTO chat_inbound (uniqueid, id_secuencia, fecha_hora_inicio, fecha_inicio) 
				// 		VALUES ('" . $fila['uniqueid'] . "', '" . $id_secuencia  . "' , '$ws_date', '$fecha')";
				// 		mysqli_query($link, $consulta3);
				
					echo ($fila1['nombre_cliente']) . ":";
						 $cliente = utf8_encode($fila1['nombre_cliente']);
						 }?>
		
			
			
			
			</h5> -->
			
			
	
	
	
		
	
	
						
				
				
					
					
				
				
				
				
				</div>	
			
		 
				
				<?php
			
				$finagentestatus = 0;
				$div = 1;
				$tipo_agente = 0;
			
				
				
		
			
		
		
				$finagente = 2;
		
				
				 ?>
				
				
					
			
				
			<?php
			
			
		
				
			
				?>
		
						<?php
				if ($fila['formato'] == "audio") {?>
				<div >

				<span  class="Estilo3" style='font-style: oblique; margin-left:20px; margin-top: 18px; float:left; font-size: small;'> <?php echo formatearFecha($fila['ws_date']);?></span>

				<audio style="margin-left:5px;"; src="<?php echo ($fila['archivo']) ?>" controls>
				</audio>


				<br><p>
				</div>



				<?php	
				}


				?>
		
		
			<!-- MUESTRA MENSAJES DE FORMATO SOLO TEXTO -->
			<?php
		if ($fila['formato'] == "video") {?>
		<div >

		<span class="Estilo3" style='font-style: oblique; margin-left:20px; margin-top: 135px; float:left; font-size: small;'> <?php echo formatearFecha($fila['ws_date']);?></span>


		<video style="margin-left:10px;" widthg="150px" height="150px" controls src="<?php echo ($fila['archivo']); ?>"></video>

		<p>
		</div>



		<?php	
		}


?>
	<?php
					if ($fila['formato'] == "hiper") {?>
					<div style="" class="row">
					<div style="" class="col-lg-12">
					<div style="color: #080808; font-size:15px;"><br>
					<a class="Estilo3" href="https://<?php echo ($fila['mensaje']);?>" align="left" class="Estilo3" style="float:left;margin-top:-20px;margin-left:10px;"> <?php echo formatearFecha($fila['ws_date']) .  "&nbsp;&nbsp;&nbsp;";?><?php echo ($fila['mensaje']);?></a>
	
	
					</div></div></div>
	
	
					
					<?php	
					}
	
	
					?>
	<?php
	if ($fila['formato'] == "text") {?>
	<div >
	<div style="color: #080808; font-size:15px;"><br>
	<span align="left" class="Estilo3" style="float:left;margin-top:-20px;margin-left:10px;"><?php echo formatearFecha($fila['ws_date']) .  "&nbsp;&nbsp; ";?><?php echo ($fila['mensaje']); ?> </span>
	
	
	</div>
	
	
	
	<?php	
	}
	
	
	?>
	
	<!-- MUESTRA MENSAJES DE FORMATO SOLO AUDIO -->
	<?php
	if ($fila['formato'] == "audio") {?>
	<div >
	
	<span  class="Estilo3" style='font-style: oblique; margin-left:10px; margin-top: 18px; float:left; font-size: small;'> <?php echo formatearFecha($fila['ws_date']);?></span>
	
	<audio style="margin-left:5px;"; src="<?php echo ($fila['archivo']) ?>" controls>
	</audio>
	
	
	<br><p>
	</div>
	
	
	
	<?php	
	}
	
	
	?>
	
	<!-- MUESTRA MENSAJES DE FORMATO SOLO AUDIO -->
	<?php
	if ($fila['formato'] == "video") {?>
	<div >
	
	<span class="Estilo3" style='font-style: oblique; margin-left:20px; margin-top: 135px; float:left; font-size: small;'> <?php echo formatearFecha($fila['ws_date']);?></span>
	
	
	<video style="margin-left:10px;" widthg="150px" height="150px" controls src="<?php echo ($fila['archivo']); ?>"></video>
	
	<p>
	</div>
	
	
	
	<?php	
	}
	
	
	?>
	
	<!-- MUESTRA MENSAJES DE FORMATO SOLO AUDIO -->
	<?php
	if ($fila['formato'] == "file") {
	
		$formato = substr($fila['mensaje2'], -4);
		
		
		
		if ($formato == ".pdf") {?>
		
		<div>
		<p>
		<span class="Estilo3" style=' margin-left:10px; margin-top: 10px; float:left;'> <?php echo formatearFecha($fila['ws_date']);?></span>
	
	<img src='imagenes/pdff.png' style="margin-left:5px;" alt='User Avatar' width='30px'/><span class="Estilo3" style="margin-left:2px;"><?php echo $fila['archivo']; ?></span>
	
	
	<div style='border:none;float: right;margin-left:15px;margin-top:-40px;' class="dropdown">
	<a HREF="./documentos_ver.php?archivo=<?php echo ($fila['archivo']);?>"  download="./documentos.php?archivo=<?php echo ($fila['archivo']);?>"><img style='float: left;margin-left:-15px;margin-top:2px;' src='imagenes/descargar.png' width='15px'></a>
	
	</div>
	
	</div>
	
	
	
		<?php
		}
		
		if ($formato == "pptx") {?>
		
			<div>
			<p>
			<span class="Estilo3" style='margin-left:10px; margin-top: 10px; float:left; '> <?php echo formatearFecha($fila['ws_date']);?></span>
		
		<img src='imagenes/ppt.png' alt='User Avatar' style="margin-left:5px;"  width='33px'/><span class="Estilo3" style="margin-left:2px;"><?php echo $fila['archivo']; ?></span>
	
		<div style='border:none;float: right;margin-left:15px;margin-top:-40px;' class="dropdown">
	  <!-- <button alt='User Avatar' style="border:none;" id="dropdownMenu1" data-toggle="dropdown"  aria-expanded="true">
	  <img src='imagenes/mas.png' width='15px'>
		
	  </button>
	  <ul  class="dropdown-menu dropdown-menu-right" aria-labelledby="dropdownMenu1">
		
	  
	<li><a HREF="<?php echo $fila['mensaje']; ?>"  download="<?php echo $fila['archivo']; ?>"><span style='margin-left:5px;margin-top:0px;'>Descargar</span><img style='float: left;margin-left:-15px;margin-top:2px;' src='imagenes/descargar.png' width='15px'></a>
	</li>
	   
	  </ul> -->
	
	  <a HREF="./documentos_ver.php?archivo=<?php echo ($fila['archivo']);?>"  download="./documentos.php?archivo=<?php echo ($fila['archivo']);?>"><img style='float: left;margin-left:-15px;margin-top:2px;' src='imagenes/descargar.png' width='15px'></a>
	
	</div>
	
	</div>	
	</div>
		
			<?php
			}
			
			if ($formato == "xlsx" ) {?>
		
		<div>
		<p>
		<span class="Estilo3" style=' margin-left:10px; margin-top: 10px; float:left; '> <?php echo formatearFecha($fila['ws_date']);?></span>
	
	<img src='imagenes/xml.png' alt='User Avatar' style="margin-left:5px;"  width='33px'/><span class="Estilo3" style="margin-left:2px;"><?php echo $fila['archivo']; ?></span>
	
	<div style='float: right;margin-left:15px;margin-top:-40px;' class="dropdown">
	<a HREF="./documentos_ver.php?archivo=<?php echo ($fila['archivo']);?>"  download="./documentos.php?archivo=<?php echo ($fila['archivo']);?>"><img style='float: left;margin-left:-15px;margin-top:2px;' src='imagenes/descargar.png' width='15px'></a>
	
	</div>
	
	</div>
	</div>
	
		<?php
		}
	
		if ($formato == "docx") {?>
		
			<div>
			<p>
			<span class="Estilo3" style='margin-left:10px; margin-top: 10px; float:left;' > <?php echo formatearFecha($fila['ws_date']);?></span>
		
	<img src='imagenes/archivodoc.png' alt='User Avatar'  style="margin-left:5px;"  width='33px'/><span class="Estilo3" style="margin-left:2px;"><?php echo $fila['archivo']; ?></span>
	
	<div style='border:none;float: right;margin-left:15px;margin-top:-40px;' class="dropdown">
	<a HREF="./documentos_ver.php?archivo=<?php echo ($fila['archivo']);?>"  download="./documentos.php?archivo=<?php echo ($fila['archivo']);?>"><img style='float: left;margin-left:-15px;margin-top:2px;' src='imagenes/descargar.png' width='15px'></a>
	
	</div>
	
	</div>
		</div>
		
			<?php
			}
			?>
		
			
	<!-- <div >
	
	<span style='font-style: oblique; margin-left:20px; margin-top: 18px; float:left; font-size: small;'> <?php echo formatearFecha($fila['ws_date']);?></span>
	
	<audio style="margin-left:5px;"; src="<?php echo ($fila['archivo']) ?>" controls>
	</audio>
	
	
	<p>
	</div> -->
	
	
	
	<?php	
	}
	
	
	?>
	
	<?php
	if ($fila['formato'] == "image" && $fila['mensaje'] != "" ) {?>
	<div >
	
	<br><br>
	<a HREF="./imagen_ver.php?archivo=<?php echo ($fila['archivo']);?>" download="./imagen_ver.php?archivo=<?php echo ($fila['archivo']);?>"><image style="margin-left:-36px; margin-top:-40px;" widtg="125px" height="125px"  src="./imagen_ver.php?archivo=<?php echo ($fila['archivo']);?>"></image></a>
	<span class="Estilo3" style=' margin-left:20px; margin-top: 92px; float:left; font-size: small;'> <?php echo formatearFecha($fila['ws_date']);?></span>
	
	<span align="left" class="Estilo3" style="float:left;margin-left:15px;margin-top: 93px;"><?php echo ($fila['mensaje']) .  "&nbsp; "?></span>
	
	
	
	
	<br><br><br>
	</div>
	
	
	
	<?php	
	}
	
	
	?>
	
	<?php
	if ($fila['formato'] == "image" && $fila['mensaje'] == "" ) {?>
	<div >
	
	<span class="Estilo3" style=' margin-left:20px; margin-top: 107px; float:left; font-size: small;'> <?php echo formatearFecha($fila['ws_date']);?></span>
	
	<a HREF="./imagen_ver.php?archivo=<?php echo ($fila['archivo']);?>" download="./imagen_ver.php?archivo=<?php echo ($fila['archivo']);?>"><image style="margin-left:10px;" widtg="125px" height="125px"  src="./imagen_ver.php?archivo=<?php echo ($fila['archivo']);?>"></image></a>
	
	</audio>
	
	
	<br><br>
	</div>
	
	
	
	<?php	
	}
	
	
	?>
	
	
				
				
				
				
				</div></div>	
			
		
		
			
			<?php
		
			$div = 1;
			$tipo_agente = 0;
			
	
			
			
			
		
				$finagente = 2;
				
			
				$finagentestatus = 0;
		
				// $consulta_secuencia = "UPDATE chat_message SET id_secuencia = $id_secuencia WHERE uniqueid = '" . $fila['uniqueid'] . "' AND id = '" . $fila['id'] . "' ";
		
				// mysqli_query($link, $consulta_secuencia);
		
			
			 ?>
			
			
			
		
				
			
				<?php
			
			}
		
			
			//AGENTE DERECHA
			
		}else{
		
			
				$finagente = 2;
		
		}
		
		
		
		if ($fila['tipo'] == 2) {
			
			
			if ($finagente == 2 && $finagentestatus == 0) {
			
		
		$finagentestatus = 1;
			
			}
			?>
		
			
			
			
			
			
			<?php 
			
			$finagente = 1;
			if ($tipo_agente == 0) {
			// 	$tipo_agente = $fila_cliente['tipo'];
			// 	$id_secuencia2 = $fila['id']; 
			// $consulta_secuencia2 = "UPDATE chat_message SET id_secuencia = $id_secuencia2 WHERE uniqueid = '" . $fila['uniqueid'] . "' AND id = '" . $fila['id'] . "' ";
		
			// 	mysqli_query($link, $consulta_secuencia2);
				
					?>
			
			
			
		
		
		
			
	
					<?php
					if ($fila['formato'] == "text") {?>
					<div style="" class="row">
					<div style="" class="col-lg-12">
					<div style="color: #080808; font-size:15px;"><br>
					<span align="left" class="Estilo3" style="float:right;margin-top:-20px;color: #81B542;margin-left:15px;"><?php echo ($fila['mensaje']) .  "&nbsp; "?> <?php echo formatearFecha($fila['ws_date']);?></span>
	
	
					</div>
					</div>
					</div>
	
					
					<?php	
					}
	
	
					?>
						
						
					
	
					<?php
					if ($fila['formato'] == "hiper") {?>
					<div style="" class="row">
					<div style="" class="col-lg-12">
					<div style="color: #080808; font-size:15px;"><br>
					<a class="Estilo3" href="https://<?php echo ($fila['mensaje']);?>" align="left" class="Estilo3" style="float:right;color: #81B542;margin-top:-20px;margin-left:15px;"><?php echo ($fila['mensaje']) .  "&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; "?> <?php echo formatearFecha($fila['ws_date']);?></a>
	
	
					</div></div></div>
	
	
					
					<?php	
					}
	
	
					?>
	
					<?php
					if ($fila['formato'] == "image" && $fila['mensaje'] != "" ) {?>
					<br>
					<div style="" class="row">
					<div style="margin-top:10px;" class="col-lg-12">
	
					
	
					<a HREF="./imagen_ver.php?archivo=<?php echo ($fila['archivo']);?>" download="./imagen_ver.php?archivo=<?php echo ($fila['archivo']);?>"><image style="float:right;margin-right:50px;" widtg="125px" height="125px" src="./imagen_ver.php?archivo=<?php echo ($fila['archivo']);?>"></image></a><br>
				
	
				
	
	
					
					</div>
					
					<span class="Estilo3"  style='color:81B542;margin-top:5px; margin-right:13px;  float:right; '><?php echo $fila['mensaje'] .  "&nbsp; "; ?> <?php echo formatearFecha($fila['ws_date']);?></span>
					</div>
					
	
	
	
					<?php	
					}
	
	
					?>
	
					<?php
					if ($fila['formato'] == "image" && $fila['mensaje'] == "" ) {?>
					<br>
					<div style="" class="row">
					
					<div style="margin-top:10px;" class="col-lg-12">
	
					<span class="Estilo3"  style='color:81B542;  margin-top: 107px; float:right; '> <?php echo formatearFecha($fila['ws_date']);?></span>
	
					<a HREF="./imagen_ver.php?archivo=<?php echo ($fila['archivo']);?>" download="./imagen_ver.php?archivo=<?php echo ($fila['archivo']);?>"><image style="float:right;margin-right:10px;" widtg="125px" height="125px"  src="./imagen_ver.php?archivo=<?php echo ($fila['archivo']);?>"></image></a>
	
				
	
	
					
					</div></div>
	
	
	
					<?php	
					}
	
	
					?>
	
	<?php
	if ($fila['formato'] == "file") {
		
	
		$formato = substr($fila['mensaje2'], -4);
		
		
		
		if ($formato == ".pdf") {?>
		
		<div>
		<br><br>
		<span class="Estilo3" style='color:81B542; margin-left:20px; margin-top: 10px; float:right; font-size: small;'> <?php echo formatearFecha($fila['ws_date']);?></span>
	
	<span class="Estilo3" style="color:81B542; float:right;margin-left:2px;margin-top: 10px;"><?php echo $fila['archivo']; ?><img src='imagenes/pdff.png' style="float:left;margin-top:-6px;margin-right:5px;" alt='User Avatar' width='30px'/></span>
	
	
	<div style='border:none;float: left;margin-left:15px;margin-top:10px;' class="dropdown">
	<a HREF="./documentos_ver.php?archivo=<?php echo ($fila['archivo']);?>"  download="./documentos.php?archivo=<?php echo ($fila['archivo']);?>"><img style='float: left;margin-left:-15px;margin-top:2px;' src='imagenes/descargar.png' width='15px'></a>
	
	</div>
	
	</div>
	
	
	<br><br>
		<?php
		}
		
		if ($formato == "pptx") {?>
		
			<div>
			<br><br>
			<span class="Estilo3" style='color:81B542; margin-left:20px; margin-top: 10px; float:right;'> <?php echo formatearFecha($fila['ws_date']);?></span>
			<span class="Estilo3" style="color:81B542;float:right;margin-left:2px;margin-top: 10px;"><?php echo $fila['archivo']; ?><img src='imagenes/ppt.png' style="float:left;margin-top:-6px;margin-right:5px;" alt='User Avatar' width='30px'/></span>
	
	
			<div style='border:none;float: left;margin-left:15px;margin-top:10px;' class="dropdown">
			<a HREF="./documentos_ver.php?archivo=<?php echo ($fila['archivo']);?>"  download="./documentos.php?archivo=<?php echo ($fila['archivo']);?>"><img style='float: left;margin-left:-15px;margin-top:2px;' src='imagenes/descargar.png' width='15px'></a>
	
	</div>
	
	</div>	
	
		
			<?php
			}
			
			if ($formato == "xlsx" ) {?>
		
		<div>
		<br><br>
		<span class="Estilo3" style='color:81B542;font-style: oblique; margin-left:20px; margin-top: 10px; float:right; font-size: small;'> <?php echo formatearFecha($fila['ws_date']);?></span>
		<span class="Estilo3" style="color:81B542;float:right;margin-left:2px;margin-top: 10px;"><?php echo $fila['archivo']; ?><img src='imagenes/xml.png' style="float:left;margin-top:-6px;margin-right:5px;" alt='User Avatar' width='30px'/></span>
	
	
		<div style='border:none;float: left;margin-left:15px;margin-top:10px;' class="dropdown">
		<a HREF="./documentos_ver.php?archivo=<?php echo ($fila['archivo']);?>"  download="./documentos.php?archivo=<?php echo ($fila['archivo']);?>"><img style='float: left;margin-left:-15px;margin-top:2px;' src='imagenes/descargar.png' width='15px'></a>
	
	</div>
	
	</div>
	</div>
	
		<?php
		}
	
		if ($formato == "docx") {?>
		
			<div>
			<br><br>
			<span class="Estilo3" style=' color:81B542;margin-left:20px; margin-top: 10px; float:right;'> <?php echo formatearFecha($fila['ws_date']);?></span>
		<span class="Estilo3" style="color:81B542;float:right;margin-left:2px;margin-top: 10px;"><?php echo $fila['archivo']; ?><img src='imagenes/archivodoc.png' style="float:left;margin-top:-6px;margin-right:5px;" alt='User Avatar' width='30px'/></span>
	
	
	<div style='border:none;float: left;margin-left:15px;margin-top:10px;' class="dropdown">
	<a HREF="./documentos_ver.php?archivo=<?php echo ($fila['archivo']);?>"  download="./documentos.php?archivo=<?php echo ($fila['archivo']);?>"><img style='float: left;margin-left:-15px;margin-top:2px;' src='imagenes/descargar.png' width='15px'></a>
	
	</div>
	
	</div>
		</div>
		
			<?php
			}}
			?>
						
						
					
				
				
			
			
			
		
			
		<?php
			}else{
				?>
		
					
		
		
				
			
			
				
				<?php 
				
			
			
				
			
			
			
		
			// $consulta_secuencia2 = "UPDATE chat_message SET id_secuencia = $id_secuencia2 WHERE uniqueid = '" . $fila['uniqueid'] . "' AND id = '" . $fila['id'] . "' ";
		
			// mysqli_query($link, $consulta_secuencia2);
		
		
				
				 ?>
				
				
				
			
				
				
				<?php
			}
			?>
			
		
		<?php
		}else {
		
			
			if ($finagente == 0) {
				$finagente = 3;
				
				
				
			}
			
		
		}
		$finagente = 3;
		
			
			endwhile;
}		
?>
				 
		
		
		