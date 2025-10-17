<?php 
    session_name('omegacrm');
	session_start();

	include './functions/testing.php';

    $tipo = $_POST['tipo'];
    $fono = $_POST['fono'];
	$key = $tipo.'_'.$fono;
    write_log('tipo:'.$tipo.'/fono:'.$fono.'/key:'.$key);

    unset($_SESSION[$key]['linenumber']);
    unset($_SESSION[$key]['event']);
    unset($_SESSION[$key]);
?>