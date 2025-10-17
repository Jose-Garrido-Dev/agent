

 
 <?php
 if(!isset($_SESSION))
 {
 session_start();
 }  

 include "config_sisma.php";


 //CONSULTA QUE OBTIENE INFORMACINO DE CONFIGURACION DEL CHAT A CARGAR
 $texto = "SELECT * FROM omega.chat_config WHERE codigo_chat = 'XX123'";
 
 $result = mysqli_query($link, $texto);
 $fila = mysqli_fetch_array($result);

 $codigo = $fila['codigo_chat'];
 $tipo = $fila['tipo'];
 $autenticacion = $fila['autenticacion'];
 $sitio = $fila['sitio'];
 $_SESSION['sitio'] = $sitio;

 $id_cola = $fila['id_cola'];
 $_SESSION['id_cola'] = $id_cola;
 $nombre_cola = $fila['nombre_cola'];
 $_SESSION['nombre_cola'] = $nombre_cola;

 //CONSULTA QUE OBTIENE INFORMACION DE TIPO DE ENRUTAMIENTO PARA LA COLA

 $texto1 = "SELECT asignacion FROM sisma.queues WHERE id = $id_cola";
 
 $result1 = mysqli_query($link, $texto1);
 $fila1 = mysqli_fetch_array($result1);

 $asignacion = $fila1['asignacion'];
 $_SESSION['asignacion'] = $asignacion;

 

 ?>