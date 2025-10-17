
<?php
 if(!isset($_SESSION))
 {
 session_start();
 }
 

 include("./config.php");

				$comentario = $_POST['comentario'];
				$valoracion = $_POST['valoracion'];
			

				//CONSULTA PARA INSERTAR MENSAJE EN LA BASE DE DATOS TABLA CHAT_MESSAGE
				$consulta1 = "UPDATE chats SET valoracion = '".($valoracion). "', comentario = '".($comentario). "' WHERE uniqueid =  '".($_SESSION['uniqueid']). "'";
                mysqli_query($link, $consulta1); 
                $consulta2 = "UPDATE chats SET estado = '0'  WHERE uniqueid = '".($_SESSION['uniqueid']). "'";
				mysqli_query($link, $consulta2); 

				
				mysqli_close($link);

                session_destroy();
                header("Location: home.php");
                echo "<script>
				
				window.location='home.php';
				
				
				</script>";


mysqli_close($link);
				
            ?>
	