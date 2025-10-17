<?php

if(!isset($_SESSION))
{
session_start();
}  

// $nombre_cliente = $_GET["nombre"];
$id = $_GET["id"];




	include "config_sisma.php";
	include "fuentes.php";
	function formatearFecha($fecha){
		return date('g:i a', strtotime($fecha));
	}


	$consulta_chat = "SELECT * FROM omega_report.whatsapp WHERE id = '" . $id   . "'";
	$result_chat = mysqli_query($link, $consulta_chat);
	$fila_chat = mysqli_fetch_array($result_chat);





	$scroll = false;
	$cliente = "";
	$id_secuencia = "";
	$id_secuencia2 = "";
	$tipo_agente = 0;
	$div = 0;
	$finagentestatus1 = 0;
	$finagentestatus = 0;
	///consultamos a la base
	$consulta_cliente = "SELECT * FROM omega_report.ws_message WHERE uniqueid = '" . $fila_chat['uniqueid']  . "'   ORDER BY id desc limit 1";
	$result_cliente = mysqli_query($link, $consulta_cliente);
	$fila_cliente = mysqli_fetch_array($result_cliente);

	$consulta_cliente2 = "SELECT * FROM omega_report.ws_inbound WHERE uniqueid = '" .  $fila_chat['uniqueid']   . "'   ORDER BY id desc limit 1";
	$result_cliente2 = mysqli_query($link, $consulta_cliente2);
	$fila_cliente2 = mysqli_fetch_array($result_cliente2);	
	$_SESSION['id_tipo'] = $fila_cliente['id_secuencia'];
	$_SESSION['tipo'] = $fila_cliente['tipo'];
	
	$consulta = "SELECT * FROM omega_report.ws_message WHERE uniqueid = '" . $fila_chat['uniqueid']   . "'  ORDER BY id ASC";
	$result = mysqli_query($link, $consulta);
	

	$finagente = 0;

	echo "	<img src='imagenes/cliente_verde_chat.png' alt='logo' width='70px' style='float: left;   margin-top: 10px; margin-bottom: 10px;  margin-right: 10px;  margin-left: 10px;'/>";
	echo "<h3 class='Estilo2' style='float: left; margin-top: 30px; margin-bottom: 10px;  margin-right: 10px;  margin-left: 10px;'>
				<strong> &nbsp;" . $fila_chat['nombre_cliente'] .  "</strong> </h3></div>
				</div>";
	
	 echo '<td height="12" valign="top" colspan="4"><img src="imagenes/linea.png" alt="linea" width="100%" /></td>
			 <div>';


		echo '<h4 class="Estilo2" align="center" style="color: #5A5A5A;margin-left: 2em;" >CONVERSACIÓN EN LINEA.<a type="button" class="close" data-toggle="tooltip" data-placement="bottom" title="Descargar PDF" aria-label="Close" href="javascript:PDF()" style="margin-right: 10px;float: right;"class="button"><img src="imagenes/download.png"  width="20px"></a>
		</h4><div class="container" onscroll="scroll()" id="chatlog" style="height: 200px; padding: 3px 10px;border: DarkGray  1px solid;border-radius: 10px; overflow-x:hidden; overflow-y:initial;  height:320px;">';
			 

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
				// $chat_date = $fila['chat_date']; 
				// $fecha = $fila['fecha']; 
				// $consulta_secuencia = "UPDATE chat_message SET id_secuencia = $id_secuencia WHERE uniqueid = '" . $fila['uniqueid'] . "' AND id = '" . $fila['id'] . "' ";
				// mysqli_query($link, $consulta_secuencia);
				// $consulta_secuencia1 = "UPDATE chat_inbound SET id_secuencia = $id_secuencia WHERE uniqueid = '" . $fila['uniqueid'] . "' AND id = '" . $fila_cliente2['id'] . "' ";
				// mysqli_query($link, $consulta_secuencia1); 
				// $consulta3 = "INSERT INTO chat_inbound (uniqueid, id_secuencia, fecha_hora_inicio, fecha_inicio) 
				// 		VALUES ('" . $fila['uniqueid'] . "', '" . $id_secuencia  . "' , '$chat_date', '$fecha')";
				// 		mysqli_query($link, $consulta3);
				
					echo ($fila1['nombre_cliente']) . ":";
						 $cliente = utf8_encode($fila1['nombre_cliente']);
						 }?>
		
			
			
			
			</h5> -->
			
		<div style="color: #080808; font-size:15px;"><br>
	<span align="left" class="Estilo3" style="float:left;margin-top:-20px;margin-left:15px;"><?php echo ($fila['mensaje']) .  "&nbsp; "?> <?php echo formatearFecha($fila['ws_date']);?></span>
	
		
	
	
						
				
				
					
					
				
				
				
				
				</div>
			
		 
				
				<?php
			
				$finagentestatus = 0;
				$div = 1;
				$tipo_agente = 0;
				if ($fila['sonido'] == "1") {
					if ($fila1['estado_sonido'] == "1") {
					echo "<audio src='imagenes/chat.mp3' autoplay></audio>";
					$consulta1 = "UPDATE omega_report.chat_message SET sonido = 0 WHERE uniqueid = '" . $fila['uniqueid'] . "'";
					$result1 = mysqli_query($link, $consulta1);
					echo "<audio src='imagenes/chat.mp3' autoplay></audio>";
					
				}else {
					$consulta1 = "UPDATE omega_report.chat_message SET sonido = 0 WHERE uniqueid = '" . $fila['uniqueid'] . "'";
					$result1 = mysqli_query($link, $consulta1);
					
				}}
				
				
		
			
		
		
				$finagente = 2;
		
				
				 ?>
				
				
					
			
				
			<?php
			
			
			}else{
				
				
				?>
		
		
		
		<div class="">
		<div style="color: #080808; font-size:15px;">
	<!-- MUESTRA MENSAJES DE FORMATO SOLO TEXTO -->
	<?php
	if ($fila['formato'] == "text") {?>
	<div >
	<span class="Estilo3" style='font-style: oblique; margin-left:20px; margin-top: 2px; float:left; font-size: small;'> <?php echo formatearFecha($fila['ws_date']);?></span>
	<span align="left" class="Estilo3" style="float:left;margin-top:3px;margin-left:15px;" ><?php echo ($fila['mensaje']) .  "&nbsp; "?></span>
	
	
	<br><p>
	</div>
	
	
	
	<?php	
	}
	
	
	?>
	
	<!-- MUESTRA MENSAJES DE FORMATO SOLO AUDIO -->
	<?php
	if ($fila['formato'] == "audio") {?>
	<div >
	
	<span  class="Estilo3" style='font-style: oblique; margin-left:20px; margin-top: 18px; float:left; font-size: small;'> <?php echo formatearFecha($fila['ws_date']);?></span>
	
	<audio style="margin-left:5px;"; src="<?php echo ($fila['mensaje2']) ?>" controls>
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
	
	
	<video style="margin-left:10px;" widthg="150px" height="150px" controls src="<?php echo ($fila['mensaje2']); ?>"></video>
	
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
		<span class="Estilo3" style='font-style: oblique; margin-left:20px; margin-top: 10px; float:left; font-size: small;'> <?php echo formatearFecha($fila['ws_date']);?></span>
	
	<img src='imagenes/pdff.png' style="margin-left:5px;" alt='User Avatar' width='30px'/><span class="Estilo3" style="margin-left:2px;"><?php echo $fila['mensaje2']; ?></span>
	
	
	<div style='border:none;float: right;margin-left:15px;margin-top:-40px;' class="dropdown">
	  <button alt='User Avatar' style="border:none;" id="dropdownMenu1" data-toggle="dropdown"  aria-expanded="true">
	  <img src='imagenes/mas.png' width='15px'>
		
	  </button>
	  <ul width="200px" class="dropdown-menu dropdown-menu-right" aria-labelledby="dropdownMenu1">
		<li><a HREF="<?php echo $fila['mensaje']; ?>" target="_blank"><span style='margin-left:5px;margin-top:0px;'>Expandir</span><img style='float: left;margin-left:-15px;margin-top:2px;' src='imagenes/mira.png' width='15px'></a>
	</li>
	  
	<li><a HREF="<?php echo $fila['mensaje']; ?>"  download="<?php echo $fila['mensaje2']; ?>"><span style='margin-left:5px;margin-top:0px;'>Descargar</span><img style='float: left;margin-left:-15px;margin-top:2px;' src='imagenes/descargar.png' width='15px'></a>
	</li>
	   
	  </ul>
	</div>
	
	</div>
	
	
	
		<?php
		}
		
		if ($formato == "pptx") {?>
		
			<div>
			<p>
			<span class="Estilo3" style='font-style: oblique; margin-left:20px; margin-top: 10px; float:left; font-size: small;'> <?php echo formatearFecha($fila['ws_date']);?></span>
		
		<img src='imagenes/ppt.png' alt='User Avatar' style="margin-left:5px;"  width='33px'/><span class="Estilo3" style="margin-left:2px;"><?php echo $fila['mensaje2']; ?></span>
	
		<div style='border:none;float: right;margin-left:15px;margin-top:-40px;' class="dropdown">
	  <button alt='User Avatar' style="border:none;" id="dropdownMenu1" data-toggle="dropdown"  aria-expanded="true">
	  <img src='imagenes/mas.png' width='15px'>
		
	  </button>
	  <ul  class="dropdown-menu dropdown-menu-right" aria-labelledby="dropdownMenu1">
		
	  
	<li><a HREF="<?php echo $fila['mensaje']; ?>"  download="<?php echo $fila['mensaje2']; ?>"><span style='margin-left:5px;margin-top:0px;'>Descargar</span><img style='float: left;margin-left:-15px;margin-top:2px;' src='imagenes/descargar.png' width='15px'></a>
	</li>
	   
	  </ul>
	</div>
	
	</div>	
	</div>
		
			<?php
			}
			
			if ($formato == ".xls") {?>
		
		<div>
		<p>
		<span class="Estilo3" style='font-style: oblique; margin-left:20px; margin-top: 10px; float:left; font-size: small;'> <?php echo formatearFecha($fila['ws_date']);?></span>
	
	<img src='imagenes/xml.png' alt='User Avatar' style="margin-left:5px;"  width='33px'/><span class="Estilo3" style="margin-left:2px;"><?php echo $fila['mensaje2']; ?></span>
	
	<div style='float: right;margin-left:15px;margin-top:-40px;' class="dropdown">
	  <button alt='User Avatar' style="border:none;" id="dropdownMenu1" data-toggle="dropdown"  aria-expanded="true">
	  <img src='imagenes/mas.png' width='15px'>
		
	  </button>
	  <ul width="200px" class="dropdown-menu dropdown-menu-right" aria-labelledby="dropdownMenu1">
	  
	  
	<li><a HREF="<?php echo $fila['mensaje']; ?>"  download="<?php echo $fila['mensaje2']; ?>"><span style='margin-left:5px;margin-top:0px;'>Descargar</span><img style='float: left;margin-left:-15px;margin-top:2px;' src='imagenes/descargar.png' width='15px'></a>
	</li>
	   
	  </ul>
	</div>
	
	</div>
	</div>
	
		<?php
		}
	
		if ($formato == "docx") {?>
		
			<div>
			<p>
			<span class="Estilo3" style='font-style: oblique; margin-left:20px; margin-top: 10px; float:left; font-size: small;'> <?php echo formatearFecha($fila['ws_date']);?></span>
		
	<img src='imagenes/archivo.png' alt='User Avatar'  style="margin-left:5px;"  width='33px'/><span class="Estilo3" style="margin-left:2px;"><?php echo $fila['mensaje2']; ?></span>
	
	<div style='border:none;float: right;margin-left:15px;margin-top:-40px;' class="dropdown">
	  <button alt='User Avatar' style="border:none;background: trasparent;" id="dropdownMenu1" data-toggle="dropdown"  aria-expanded="true">
	  <img style="" src='imagenes/mas.png' width='15px'>
		
	  </button>
	  <ul width="200px" class="dropdown-menu dropdown-menu-right" aria-labelledby="dropdownMenu1">
		
	  
	<li><a HREF="<?php echo $fila['mensaje']; ?>"  download="<?php echo $fila['mensaje2']; ?>"><span style='margin-left:5px;margin-top:0px;'>Descargar</span><img style='float: left;margin-left:-15px;margin-top:2px;' src='imagenes/descargar.png' width='15px'></a>
	</li>
	   
	  </ul>
	</div>
	
	</div>
		</div>
		
			<?php
			}
			?>
		
			
	<!-- <div >
	
	<span style='font-style: oblique; margin-left:20px; margin-top: 18px; float:left; font-size: small;'> <?php echo formatearFecha($fila['ws_date']);?></span>
	
	<audio style="margin-left:5px;"; src="<?php echo ($fila['mensaje2']) ?>" controls>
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
	<a HREF="<?php echo $fila['mensaje2']; ?>" download="<?php echo $fila['mensaje2']; ?>"><image style="margin-left:-108px; margin-top:-40px;" widtg="125px" height="125px"  src="<?php echo ($fila['mensaje2']) ?>"></image></a>
	<span class="Estilo3" style='font-style: oblique; margin-left:20px; margin-top: 92px; float:left; font-size: small;'> <?php echo formatearFecha($fila['ws_date']);?></span>
	
	<span align="left" class="Estilo3" style="float:left;margin-left:15px;margin-top: 93px;"><?php echo ($fila['mensaje']) .  "&nbsp; "?></span>
	
	
	
	
	<br><br><br>
	</div>
	
	
	
	<?php	
	}
	
	
	?>
	
	<?php
	if ($fila['formato'] == "image" && $fila['mensaje'] == "" ) {?>
	<div >
	
	<span style='font-style: oblique; margin-left:20px; margin-top: 107px; float:left; font-size: small;'> <?php echo formatearFecha($fila['ws_date']);?></span>
	
	<a HREF="<?php echo $fila['mensaje2']; ?>" download="<?php echo $fila['mensaje2']; ?>"><image style="margin-left:10px;" widtg="125px" height="125px"  src="<?php echo ($fila['mensaje2']) ?>"></image></a>
	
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
			if ($fila['sonido'] == "1") {
				if ($fila1['estado_sonido'] == "1") {
				echo "<audio src='imagenes/chat.mp3' autoplay></audio>";
				$consulta1 = "UPDATE omega_report.chat_message SET sonido = 0 WHERE uniqueid = '" . $fila['uniqueid'] . "'";
				$result1 = mysqli_query($link, $consulta1);
				echo "<audio src='imagenes/chat.mp3' autoplay></audio>";
				
			}else {
				$consulta1 = "UPDATE omega_report.chat_message SET sonido = 0 WHERE uniqueid = '" . $fila['uniqueid'] . "'";
				$result1 = mysqli_query($link, $consulta1);
				
			}}
	
			
			
			
		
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
			
			
			
		
		
		
			
		<div class="">
		
			<div style="color: #080808; font-size:15px;">
			<div  align="right" class="Estilo3" class="card-text" style=' color: #81B542;'><?php echo ($fila['mensaje']) . "&nbsp" . formatearFecha($fila['ws_date']) .  "&nbsp; "; 
					?>
					
					&nbsp;
						
						
					</div></div></div>
				
				
			
				<?php 
				$cliente = "";
				if ($fila['sonido'] == "2") {
					if ($fila1['estado_sonido'] == "1") {
					echo "<audio src='imagenes/chat.mp3' autoplay></audio>";
					$consulta1 = "UPDATE omega_report.chat_message SET sonido = 0 WHERE uniqueid = '" . $fila['uniqueid'] . "'";
					$result1 = mysqli_query($link, $consulta1);
					echo "<audio src='imagenes/chat.mp3' autoplay></audio>";
					
				}else {
					$consulta1 = "UPDATE omega_report.chat_message SET sonido = 0 WHERE uniqueid = '" . $fila['uniqueid'] . "'";
					$result1 = mysqli_query($link, $consulta1);
					
				}
				
				
		
			}
				
		
				 ?>
			
		
			
		<?php
			}else{
				?>
		
					<div class="">
			<div style="color: #080808; font-size:15px;">
			<div  align="right" class="card-text" style="margin-right:-35px;">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<?php echo ($fila['mensaje']) .  "&nbsp; "; if ($fila['estado_mensaje'] == 1) {
					echo "<img  src='imagenes/enviado_verde.png' width='9px'> <span style='font-style: oblique; font-size: small;'> " . formatearFecha($fila['ws_date']) . "</span>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;";
				}
					if ($fila['estado_mensaje'] == 0) {
						echo "<img style='' src='imagenes/leido_verde.png' width='13px'> <span style='font-style: oblique; font-size: small;'> " . formatearFecha($fila['ws_date']) . "</span>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;";
						}; " "?>
					
					
						
						
					</div></div></div>
		
		
				
			
			
				
				<?php 
				
				$cliente = "";
				if ($fila['sonido'] == "2") {
					if ($fila1['estado_sonido'] == "1") {
					echo "<audio src='imagenes/chat.mp3' autoplay></audio>";
					$consulta1 = "UPDATE omega_report.chat_message SET sonido = 0 WHERE uniqueid = '" . $fila['uniqueid'] . "'";
					$result1 = mysqli_query($link, $consulta1);
					echo "<audio src='imagenes/chat.mp3' autoplay></audio>";
					$_SESSION['scroleo'] = "2";
				
					
				}else {
					$consulta1 = "UPDATE omega_report.chat_message SET sonido = 0 WHERE uniqueid = '" . $fila['uniqueid'] . "'";
					$result1 = mysqli_query($link, $consulta1);
					
				}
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
	
		echo "</div>";
	
		
			 ?>