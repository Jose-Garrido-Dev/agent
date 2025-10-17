<?php
include("./config.php");


$texto_count = "SELECT COUNT(id) FROM chats WHERE estado != 1  AND id_agente = '" .  $idagente ."'";
											$result_count = mysqli_query($link, $texto_count);
											$fila_count = mysqli_fetch_array($result_count);
										  if ($fila_count['COUNT(id)'] != 0) {
											  $chat_activos = $fila_count['COUNT(id)'];
								  
										  } else {
											$chat_activos= "Sin Chat";
										  }
echo "<br><br><h3 ALIGN='CENTER' style='font-family: Arial; font-size: 20px; color:#666666;'><strong> CHAT FINALIZADOS: ".   $chat_activos . "</strong> </h3><br><br";
?>

									