
 <?php
 include "config.php";

 $texto = "SELECT * FROM chats WHERE estado != 1 AND id_agente = '" .  $idagente ."' order by fecha_hora_inicio DESC";
 $result = mysqli_query($link, $texto);
 //SELECT MAX(chat_date) FROM chat_inbound WHERE sitio=i7msof GROUP BY id; consulta que me trae las fechas ordenadas
 //; me trae solo uno 2019-08-01 10:27:15
 function formatearFecha($fecha){
	return date('g:i a', strtotime($fecha));
}
 while($fila = mysqli_fetch_array($result)) :
	//			select * from chat_inbound WHERE sitio = '0ynirf' order by id desc limit 1
	$texto1 = "SELECT mensaje, chat_date, uniqueid FROM chat_message WHERE uniqueid = '" .$fila['uniqueid'] ."' order by id desc LIMIT 1";
	$result1 = mysqli_query($link, $texto1);
	$fila1 = mysqli_fetch_array($result1);

	
	
    ?>
    
	
			
			<a href="#" onclick="rellenar('<?php echo $fila['nombre_cliente'];  ?>','<?php echo $fila['uniqueid'];  ?>')">

								<span style="float:left;" class="chat-img pull-left">
									<img  src="imagenes/user_red.png" alt="User Avatar"  width="65px"/>
									
								</span>
								
								<div  class="chat-body clearfix">
								<br>
								<h5 style="float: right; font-family: Arial; font-size: 14px; color:#000000; "><strong><?php echo formatearFecha($fila1['chat_date']); ?></h5>
									<div style="display: inline;"> <h5 style="font-family: Arial; font-size: 14px; color:#000000;"><strong>&nbsp;&nbsp;&nbsp;<?php echo $fila['nombre_cliente']; ?>:</strong></h5>
									</a>
									<a href="#" onclick="javascript:window.open('chat_ventana.php?uniqueid1=<?php echo $fila['uniqueid'];  ?>','Chat con <?php echo $fila['nombre_cliente']; $_SESSION['nombre_cliente']=$fila['nombre_cliente']; ?> ','toolbar=no,status=no,scrollbars=no,location=no,menubar=no,directories=no,width=400,height=620,float= left');">
									<span style="float: right"><img  src="imagenes/expandir.png" width="20px"></img>&nbsp;</span>
									<span style='float: right;'>&nbsp;</span>
								</a>
									


								
									</div>
									
									<h5 style="font-family: Arial; font-size: 14px; color:#939393;"
									<?php 
									if ($fila['estado_cliente'] == "1") {
										echo 'style="color: #13C801;" '; 
									}
									else{
									
									}
									
									?>>&nbsp;&nbsp;
									<?php 
									if ($fila['estado_cliente'] == "1") {
										echo "El cliente esta escribiendo..."; 
									}
									else{
										echo $fila1['mensaje']; 
									}
									
									?>
									<?php

$texto_count = "SELECT COUNT(id) FROM chat_message WHERE `uniqueid` = '" .$fila['uniqueid'] ."'  AND tipo = 1 AND estado_mensaje = 1";
$result_count = mysqli_query($link, $texto_count);
$fila_count = mysqli_fetch_array($result_count);
if ($fila_count['COUNT(id)'] != 0) {
	echo "<span width='20px'  style=' background: red;' class='badge badge-pill badge-danger'> ". $fila_count['COUNT(id)'] . "</span>";
	
}






?>
									</h5>
									
					</div>
					
			<p>
	

	<?php

endwhile;

	 ?>