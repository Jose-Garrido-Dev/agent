<?php
/*
Funcion que imprime variables de php ejecutadas en el servidor, las cuales son almacenadas en un archivo unbicado en /var/tmp
USO: write_log(variable a imprimir);
*/

function write_log($var)
{
	// Verificar si la sesión ya está iniciada
	if (session_status() == PHP_SESSION_NONE) {
		session_name('omegacrm');
		session_start();
	}
	
	// Verificar si idagente existe en la sesión, sino usar un valor por defecto
	$idagente = isset($_SESSION['idagente']) ? $_SESSION['idagente'] : 'unknown';
	
	$name = basename(getcwd());
    $prefix = '';
    $folder = '/var/omega/logs/'.$name.'/'.$idagente.'/'.$prefix;
	$config['upload_path'] = $folder;
	if(!is_dir($folder))
	{
	   mkdir($folder, 0777);
	}
	
    $path = $folder;
    $nombre_archivo = $_SERVER['SCRIPT_NAME'];
    $nombre_archivo = explode('/', $nombre_archivo);
    $nombre_archivo = array_pop($nombre_archivo);
    
    error_log(date('H:i:s')." ".$_SERVER['REMOTE_ADDR']." - $var\n", 3, "$path".$nombre_archivo."_".date('dmY').".log");
}

/* Funcion que retorna el tiempo de inicio de una pagina
    USO: debe ir al comienzo de una pagina PHP y se almacena en una variable. Ej: $tiempo_inicial = page_start_time();
*/
function page_start_time()
{
    $tiempo = microtime(); // Sacamos el tiempo en microsegundos
    $tiempo = explode(' ',$tiempo);
    return $tiempo[0] + $tiempo[1];

}

/* Funcion que retorna el tiempo que demora la pagina en cargar completamente
 * Parametros: debe ingresar el tiempo_inicial como parametro.
 * USO: debe ir al final de la pagina y debe contener el parametro de tiempo inicial. Ej: $tiempo_de_carga = page_end_time($tiempo_inicial);
 */
function page_end_time($tiempo_inicial)
{
    $tiempo = microtime();
    $tiempo = explode(' ',$tiempo);
    $tiempo_final = $tiempo[0] + $tiempo[1];
    $tiempo_carga = $tiempo_final - $tiempo_inicial;
    $tiempo_carga = round($tiempo_carga,3);
    return $tiempo_carga;
}


function stringLargeNormalize($string){

    $large = strlen($string);
    if($large>80){

        $new_string  = substr($string,0,80);
        $new_string .= '...';
        return $new_string;
    }else{

        return $string;
    }

}

?>