<?php 
    session_name('omegacrm');
	session_start();

	include './functions/testing.php';

    $tipo = $_POST['tipo'];
    $fono = $_POST['fono'];
    $data = $_POST['data'];
    $value = $_POST['value'];
	$key = $tipo.'_'.$fono;
    write_log('tipo:'.$tipo.'/fono:'.$fono.'/data:'.$data.'/value:'.$value.'/key:'.$key);

    $_SESSION[$key][$data]=$value;
    write_log("SESSION[$key][$data]=$value");
?>