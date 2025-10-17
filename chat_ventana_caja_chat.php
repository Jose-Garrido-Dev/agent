<?php
header('Content-Type: text/html; charset=UTF-8');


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
	$consulta_cliente = "SELECT * FROM chat_message WHERE uniqueid = '" . $_SESSION['uniquee'] . "'   ORDER BY id desc limit 1";
	$result_cliente = mysqli_query($link, $consulta_cliente);
	$fila_cliente = mysqli_fetch_array($result_cliente);

	$consulta_cliente2 = "SELECT * FROM chat_inbound WHERE uniqueid = '" . $_SESSION['uniquee'] . "'   ORDER BY id desc limit 1";
	$result_cliente2 = mysqli_query($link, $consulta_cliente2);
	$fila_cliente2 = mysqli_fetch_array($result_cliente2);	
	$_SESSION['id_tipo'] = $fila_cliente['id_secuencia'];
	$_SESSION['tipo'] = $fila_cliente['tipo'];
	
	$consulta = "SELECT * FROM chat_message WHERE uniqueid = '" . $_SESSION['uniquee'] . "'  ORDER BY id ASC";
	$result = mysqli_query($link, $consulta);
	

	$finagente = 0;

	while($fila = mysqli_fetch_array($result)) :
	
		$consulta1 = "SELECT * FROM chats WHERE uniqueid = '" . $fila['uniqueid'] . "'";
		$result1 = mysqli_query($link, $consulta1);
		$fila1 = mysqli_fetch_array($result1);
		$_SESSION['estado'] = $fila1['estado'];
		$_SESSION['nombre_cliente'] = $fila1['nombre_cliente'];
		if ($user == 1) {
			// echo "<div   class='panel-body' ALIGN='left'><img style='float:left;' src='imagenes/userr.png' alt='User Avatar' class='img-circle' width='65px'/><h3>&nbsp;" . $fila1['nombre_cliente'] . "</h3></div>";
			$user = 2;
		
		}
		
		//CLIENTE IZQUIERDA
		$consulta_cliente = "SELECT * FROM chat_message WHERE uniqueid = '" . $fila['uniqueid'] . "'   ORDER BY id desc limit 1";
			$result_cliente = mysqli_query($link, $consulta_cliente);
			$fila_cliente = mysqli_fetch_array($result_cliente);
			
		if ($fila['tipo'] == 1) {
			
			
	
		if ($cliente != utf8_encode($fila1['nombre_cliente'])) {
			
			
			if ($finagente == 3) {
			
				echo "</div>";
			}
			
			
			echo "<div>";
		
			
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
			// $chat_date = $fila['chat_date']; 
			// $fecha = $fila['fecha']; 
			// $consulta_secuencia = "UPDATE chat_message SET id_secuencia = $id_secuencia WHERE uniqueid = '" . $fila['uniqueid'] . "' AND id = '" . $fila['id'] . "' ";
			// mysqli_query($link, $consulta_secuencia);
			// $consulta_secuencia1 = "UPDATE chat_inbound SET id_secuencia = $id_secuencia WHERE uniqueid = '" . $fila['uniqueid'] . "' AND id = '" . $fila_cliente2['id'] . "' ";
			// mysqli_query($link, $consulta_secuencia1); 
			// $consulta3 = "INSERT INTO chat_inbound (uniqueid, id_secuencia, fecha_hora_inicio, fecha_inicio) 
			// 		VALUES ('" . $fila['uniqueid'] . "', '" . $id_secuencia  . "' , '$chat_date', '$fecha')";
			// 		mysqli_query($link, $consulta3);
			
				echo utf8_encode($fila1['nombre_cliente']) . ":";
					 $cliente = utf8_encode($fila1['nombre_cliente']);
					 }?>
	
		
		
		
		</h5> -->
		<div class="">
	<div style="color: #080808; font-size:15px;"><br>
	<div align="left" class="card-text" style="margin-left: 0px;">&nbsp;&nbsp;&nbsp;&nbsp;<?php echo utf8_encode($fila['mensaje']) .  "&nbsp; ";  if ($fila['estado_mensaje'] == 1) {
				echo "<img  src='imagenes/tick.png' width='9px'> <span style='font-style: oblique; margin-top: 2px; float:left; font-size: small;'> &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;" . formatearFecha($fila['chat_date']) . "</span>";
				$consulta1 = "UPDATE chat_message SET estado_mensaje = 0 WHERE uniqueid = '" . $fila['uniqueid'] . "'";
				$result1 = mysqli_query($link, $consulta1);
			}
				if ($fila['estado_mensaje'] == 0) {
					echo "<img style='' src='imagenes/Double_tick.png' width='13px'> <span style='font-style: oblique; margin-top: 2px; float:left; font-size: small;'>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;  " . formatearFecha($fila['chat_date']) . "</span>";
					}; " "?>
			
			
				
				
			</div></div></div>	
		
	 
			
			<?php
			$finagentestatus = 0;
			$div = 1;
			$tipo_agente = 0;
			if ($fila['sonido'] == "1") {
				if ($fila1['estado_sonido'] == "1") {
				echo "<audio src='imagenes/chat.mp3' autoplay></audio>";
				$consulta1 = "UPDATE chat_message SET sonido = 0 WHERE uniqueid = '" . $fila['uniqueid'] . "'";
				$result1 = mysqli_query($link, $consulta1);
				echo "<audio src='imagenes/chat.mp3' autoplay></audio>";
				
			}else {
				$consulta1 = "UPDATE chat_message SET sonido = 0 WHERE uniqueid = '" . $fila['uniqueid'] . "'";
				$result1 = mysqli_query($link, $consulta1);
				
			}}
	
			
	
		
	
	
			$finagente = 2;
	
			
			 ?>
			
			
				
		
			
		<?php
		
		
		}else{
			
			
			?>
	
	
	
	<div class="">
	<div style="color: #080808; font-size:15px;">
	<div align="left" class="card-text" style="margin-left: 0px;">&nbsp;&nbsp;&nbsp;&nbsp;<?php echo utf8_encode($fila['mensaje']) .  "&nbsp; ";  if ($fila['estado_mensaje'] == 1) {
				echo "<img  src='imagenes/tick.png' width='9px'> <span style='font-style: oblique; margin-top: 2px; float:left; font-size: small;'> &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;" . formatearFecha($fila['chat_date']) . "</span>";
				$consulta1 = "UPDATE chat_message SET estado_mensaje = 0 WHERE uniqueid = '" . $fila['uniqueid'] . "'";
				$result1 = mysqli_query($link, $consulta1);
			}
					if ($fila['estado_mensaje'] == 0) {
						echo "<img style='' src='imagenes/Double_tick.png' width='13px'> <span style='font-style: oblique; margin-top: 2px; float:left; font-size: small;'>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;" . formatearFecha($fila['chat_date']) . "</span>";
						}; " "?>
			
			
				
				
			</div></div></div>	
		
	
	
		
		<?php
		$div = 1;
		$tipo_agente = 0;
		if ($fila['sonido'] == "1") {
			if ($fila1['estado_sonido'] == "1") {
			echo "<audio src='imagenes/chat.mp3' autoplay></audio>";
			$consulta1 = "UPDATE chat_message SET sonido = 0 WHERE uniqueid = '" . $fila['uniqueid'] . "'";
			$result1 = mysqli_query($link, $consulta1);
			echo "<audio src='imagenes/chat.mp3' autoplay></audio>";
			
		}else {
			$consulta1 = "UPDATE chat_message SET sonido = 0 WHERE uniqueid = '" . $fila['uniqueid'] . "'";
			$result1 = mysqli_query($link, $consulta1);
			
		}}
		if ($fila['estado_mensaje'] == 1 && $fila1['id_agente'] == $idagente ) {
			$consulta1 = "UPDATE chat_message SET estado_mensaje = 0 WHERE uniqueid = '" . $fila['uniqueid'] . "'";
			$result1 = mysqli_query($link, $consulta1);
		}
		
	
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
		
		echo "</div>";
		
		echo "<div>";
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
		
		
		
	
	
	
		
	<div class="">
	
		<div style="color: #080808; font-size:15px;">
		<div  align="right" class="card-text" style=' color: #81B542;'><?php echo utf8_encode($fila['mensaje']) .  "&nbsp; "; if ($fila['estado_mensaje'] == 1) {
				echo "<img  src='imagenes/enviado_verde.png' width='9px'> <span style='font-style: oblique; font-size: small;'> " . formatearFecha($fila['chat_date']) . "</span>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;";
			}
				if ($fila['estado_mensaje'] == 0) {
					echo "<img style='' src='imagenes/leido_verde.png' width='13px'> <span style='font-style: oblique; font-size: small;'> " . formatearFecha($fila['chat_date']) . "</span>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;";
					}; " "?>
				
				&nbsp;
					
					
				</div></div></div>
			
			
		
			<?php 
			$cliente = "";
			if ($fila['sonido'] == "2") {
				if ($fila1['estado_sonido'] == "1") {
				echo "<audio src='imagenes/chat.mp3' autoplay></audio>";
				$consulta1 = "UPDATE chat_message SET sonido = 0 WHERE uniqueid = '" . $fila['uniqueid'] . "'";
				$result1 = mysqli_query($link, $consulta1);
				echo "<audio src='imagenes/chat.mp3' autoplay></audio>";
				
			}else {
				$consulta1 = "UPDATE chat_message SET sonido = 0 WHERE uniqueid = '" . $fila['uniqueid'] . "'";
				$result1 = mysqli_query($link, $consulta1);
				
			}
			if ($fila['estado_mensaje'] == 1 && $fila1['id_agente'] == "1") {
				$consulta1 = "UPDATE chat_message SET estado_mensaje = 0 WHERE uniqueid = '" . $fila['uniqueid'] . "'";
				$result1 = mysqli_query($link, $consulta1);
			}
	
		}
			
	
			 ?>
		
	
		
	<?php
		}else{
			?>
	
				<div class="">
		<div style="color: #080808; font-size:15px;">
		<div  align="right" class="card-text" style="">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<?php echo utf8_encode($fila['mensaje']) .  "&nbsp; "; if ($fila['estado_mensaje'] == 1) {
				echo "<img  src='imagenes/enviado_verde.png' width='9px'> <span style='font-style: oblique; font-size: small;'> " . formatearFecha($fila['chat_date']) . "</span>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;";
			}
				if ($fila['estado_mensaje'] == 0) {
					echo "<img style='' src='imagenes/leido_verde.png' width='13px'> <span style='font-style: oblique; font-size: small;'> " . formatearFecha($fila['chat_date']) . "</span>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;";
					}; " "?>
				
				
					
					
				</div></div></div>
	
	
			
		
		
			
			<?php 
			
			$cliente = "";
			if ($fila['sonido'] == "2") {
				if ($fila1['estado_sonido'] == "1") {
				echo "<audio src='imagenes/chat.mp3' autoplay></audio>";
				$consulta1 = "UPDATE chat_message SET sonido = 0 WHERE uniqueid = '" . $fila['uniqueid'] . "'";
				$result1 = mysqli_query($link, $consulta1);
				echo "<audio src='imagenes/chat.mp3' autoplay></audio>";
				$_SESSION['scroleo'] = "2";
			
				
			}else {
				$consulta1 = "UPDATE chat_message SET sonido = 0 WHERE uniqueid = '" . $fila['uniqueid'] . "'";
				$result1 = mysqli_query($link, $consulta1);
				
			}
		}
			if ($fila['estado_mensaje'] == 1 && $fila1['id_agente'] == "1") {
				$consulta1 = "UPDATE chat_message SET estado_mensaje = 0 WHERE uniqueid = '" . $fila['uniqueid'] . "'";
				$result1 = mysqli_query($link, $consulta1);
			}
		
		
		
	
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
	
		 ?>
			 
	
	
	