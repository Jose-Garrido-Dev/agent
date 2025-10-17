
 <?php
 include "config.php";

 
 $texto = " SELECT c.uniqueid, c.nombre_cliente, c.estado, c.id_agente, c.estado_cliente, c.fecha_inicio,
  (SELECT TIME(m.chat_date) FROM omega_report.chat_message as m where m.uniqueid = c.uniqueid order by m.id desc limit 1) as hora,
  (SELECT mensaje FROM omega_report.chat_message as m where m.uniqueid = c.uniqueid order by m.id desc limit 1) as mensaje
 FROM omega_report.chats as c WHERE c.estado = 1 AND c.id_agente = '" .  $idagente ."' AND c.fecha_inicio = CURDATE() order by hora desc;";



 $result = mysqli_query($link, $texto);

 
 //SELECT MAX(chat_date) FROM chat_inbound WHERE sitio=i7msof GROUP BY id; consulta que me trae las fechas ordenadas
 //; me trae solo uno 2019-08-01 10:27:15
 function formatearFecha($fecha){
	return date('H:i', strtotime($fecha));

}
 while($fila = mysqli_fetch_array($result)) :
	//			select * from chat_inbound WHERE sitio = '0ynirf' order by id desc limit 1
	

	
	
    ?>
    
	
			<div  style="align:center;">
			<a href="#" onclick="rellenar('<?php echo $fila['nombre_cliente']; $_SESSION['nombre_c'] = $fila['nombre_cliente'];  ?>','<?php echo $fila['uniqueid'];  ?>')">
			

								<span style="float:left;margin-top: 5px;" class="chat-img pull-left">
									<img  src="imagenes/cliente_verde_chat.png" alt="User Avatar"  width="50px"/>
									
								</span>
								
								
								<div  class="chat-body clearfix">
								
								<h5 style="float: right; font-family: Arial; font-size: 13px; color:#000000; "><strong><?php echo formatearFecha($fila['hora']); ?></h5>
									<div style="display: inline;"> <h5 style="font-family: Arial; font-size: 14px; color:#000000;"><strong style="margin-left: 10px;"><?php echo utf8_encode($fila['nombre_cliente']); ?>:</strong></h5>
									</a>
									<a href="#" onclick="javascript:window.open('chat_ventana_ej.php?uniqueid1=<?php echo $fila['uniqueid'];  ?>&nombre=<?php echo $fila['nombre_cliente'];  ?>','Chat con <?php echo $fila['nombre_cliente']; ?> ','toolbar=no,status=no,scrollbars=no,location=no,menubar=no,directories=no,width=1100,height=1042');">
									<span style="float: right; position:obsolute; margin-top: -5px;"><img  src="imagenes/expandir.png" width="18px"></img>&nbsp;</span>
									<span style='float: right;'>&nbsp;</span>
								</a>
									


								
									</div>
									
									<h5 
									<?php 
									if ($fila['estado_cliente'] == "1") {
										echo 'style="font-family: Arial; font-size: 14px; color: #81B542;" '; 
									}
									else{
									echo 'style="font-family: Arial; font-size: 14px; color:#939393;"';
									}
									
									?>>&nbsp;&nbsp;
									<?php 
									if ($fila['estado_cliente'] == "1") {
										echo "<strong>El cliente esta escribiendo...</strong>"; 
									}
									else{
										echo $fila['mensaje']; 
									}
									
									?>
									<?php

									$texto_count = "SELECT COUNT(id) FROM chat_message WHERE `uniqueid` = '" .$fila['uniqueid'] ."'  AND tipo = 1 AND estado_mensaje = 1";
									$result_count = mysqli_query($link, $texto_count);
									$fila_count = mysqli_fetch_array($result_count);
									if ($fila_count['COUNT(id)'] != 0) {
									echo "<span width='20px'  style=' background: #EB8218;' class='badge badge-pill badge-danger'> ". $fila_count['COUNT(id)'] . "</span>";
	
									}






?>
									</h5>
									
					</div>
					
			<p>
	
</div>
	<?php

endwhile;

	 ?>