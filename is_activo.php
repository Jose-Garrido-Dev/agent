<?php
session_name('omegacrm');
session_start();
include './functions/testing.php';

//write_log('id_seleccionado:'.$_SESSION['id_seleccionado'].'-');
//write_log('Antiguos:'.print_r($_SESSION['antiguos'],true));
//write_log('in_array:'.in_array($_SESSION['id_seleccionado'],$_SESSION['antiguos']));

if ( (!isset( $_SESSION['id_seleccionado'])) && (!isset( $_SESSION['antiguos']))) 
{
		if (in_array($_SESSION['id_seleccionado'],$_SESSION['antiguos']))
		   echo '1';
		else
		   echo '0';
}
else
{	
	write_log('variable de sesion no seteadas id_seleccionado o antiguos');
}
?>