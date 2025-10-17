<?PHP
if(!isset($_SESSION))
{
    session_name('omegacrm');
    session_start();
}  

//COMPRUEBA QUE EL USUARIO ESTA AUTENTIFICADO 
if (isset($_SESSION["authenticated"])) {
    if ($_SESSION["authenticated"] != "YES") {
		//header("Location:./cerrarsesion.php"); 
		//si no existe, envio a la página de autentificacion 
		echo "<script>window.location.replace('cerrar_session.php'); </script>";
		//ademas salgo de este script 
		exit(); 
	} else {
		
		$usersismaclient=$_SESSION['usersismaclient'];
		//Se calcula el tiempo transcurrido, mayor a 60 minutos se cierra sesion 
		$last_date = $_SESSION["last_access"]; 
		$now = date("Y-n-j H:i:s");
	}

} else {
	//si no existe, envio a la página de autentificacion 


	echo "<script>window.location.replace('cerrar_session.php'); </script>";
	//ademas salgo de este script 

	exit(); 
}
?>