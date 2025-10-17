<?PHP
$server="localhost";
$database = "sisma";
$db_user = "sisma";
$db_pass = "sismasoluciones802";
$db_report="sismareport";
// ami
$ami_host="localhost";
$ami_user="sisma";
$ami_secret="sisma802";

$dir_inline="/var/www/html/desarrollos/omega_desa/email_inline_out/";

$MANAGER_HOST='localhost';
$MANAGER_USER='sisma';
$MANAGER_SECRET='sisma802';

//IACC
$iacc='0';

if (!($link=mysqli_connect($server, $db_user, $db_pass))) { 
	echo "Error conectando a la base de datos."; 
	exit(); 
}

if (!mysqli_select_db($link,$database)) { 
	echo "Error seleccionando la base de datos."; 
	exit(); 
}  
?>