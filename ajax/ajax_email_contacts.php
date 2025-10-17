<?php
	
	 include '../functions/testing.php';

	 $idagente = $_POST['idagente'];

	  include '../config_sisma.php';

	  mysqli_set_charset($link,'utf8');

	  mysqli_select_db($link,$db_report);
	  $texto = "SELECT correo 
	  			FROM sismareport.contactos 
				WHERE idagente = '".$idagente."'";

	  write_log($texto);
	  $result = mysqli_query($link,$texto);
	  
	  $json = array(); // Inicializar el array
	  while ($row = mysqli_fetch_assoc($result)) {
		 $json[] = $row['correo'];
  	}

    header('Content-Type: application/json');
	echo json_encode($json);




 ?>