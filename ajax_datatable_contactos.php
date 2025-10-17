<?php
session_name('omegacrm');
session_start();

include '../user_status.php';
include '../functions/testing.php';
$idagente = $_SESSION['idagente'];

require '../config_sisma.php';

mysqli_select_db($link, $db_report);

$datos='';
foreach ($_SESSION['contactos'] as $v1=>$v2) 
{
	if (trim($datos)==trim(''))		
	    $datos=$v2['field'];
    else
		$datos=$datos.','.$v2['field'];
}

$query = "SELECT ".$datos." FROM sismareport.contactos";
write_log($query);
$result = mysqli_query($link, $query);
while($row = mysqli_fetch_assoc($result))
{
   		$data[] = $row;
}
mysqli_free_result($result);
mysqli_close();
write_log($data);

header('Content-type: application/json');
echo json_encode($data);
?>