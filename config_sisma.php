<?PHP
$version="21.12";
$server="localhost";
$database = "sisma";
$db_user = "sisma";
$cliente_omega = "FUSAT";
$db_pass="sismasoluciones802";
$db_report = "sismareport";
$db_campaign="omega_campaign";

// ami
$ami_host="localhost";
$ami_user="sisma";
$ami_secret="sisma802";

$dir_inline="/var/www/html/email_inline_out/";
$dir_attach="/var/www/html/email_attach/";

$MANAGER_HOST='localhost';
$MANAGER_USER='sisma';
$MANAGER_SECRET='sisma802';

//Activa Plugin Pagado Power Paste
$tinymce['powerpaste']=0;

if (!($link=mysqli_connect($server, $db_user, $db_pass))) { 
	echo "Error conectando a la base de datos."; 
	exit(); 
}

if (!mysqli_select_db($link, $database)) { 
	echo "Error seleccionando la base de datos."; 
	exit(); 
}
?>
