<?php 
    session_name('omegacrm');
	session_start();

	include './functions/testing.php';

    $tipo = $_POST['tipo'];
    $fono = $_POST['fono'];

    write_log('tipo:'.$tipo.'/fono:'.$fono);

    if ($tipo == 'LLAMADO DE SALIDA')
		$tipo='salida';

    if ($tipo == 'LLAMADO DE ENTRADA')
		$tipo='entrada';


	$key = $tipo.'_'.$fono;
    write_log('tipo:'.$tipo.'/fono:'.$fono.'/key:'.$key);

	$respuesta['linenumber'] = $_SESSION[$key]['linenumber'];
	$respuesta['event'] = $_SESSION[$key]['event'];

	write_log(print_r($respuesta,true)); 
	header('Content-type: application/json');
	echo json_encode($respuesta);
?>