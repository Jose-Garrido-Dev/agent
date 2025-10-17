<?php
	
	$idagente = $_POST['idagente'];

	  include '../config_sisma.php';
	  mysqli_select_db($link, $db_report);
	  $texto = "SELECT * FROM sismareport.contactos WHERE idagente = ".$idagente;
	  $result = mysqli_query($link, $texto);
	  while ($row = mysqli_fetch_array($result)) {
		  echo '<option data-tokens="'.$row["nombres"].' '.$row["apellidos"].'"> '.$row['correo'].' </option>';
  	} 
 ?>