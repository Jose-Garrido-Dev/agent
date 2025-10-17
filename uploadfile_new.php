<?php
include './user_status.php';
include './functions/testing.php';
include './config_sisma.php';
mysqli_set_charset($link,'utf8');
write_log(print_r($_POST,1));
write_log(print_r($_FILES,1));

$idemail  = $_POST['idemail'];
if (isset($_POST['id_temp_attach'])) {
	$id_temp_attach = $_POST['id_temp_attach'];
} else {
	$id_temp_attach = $idemail;
}
$carpetaDestino=$dir_attach."answer/";
$fecha_directorio = date('Ymd');
if (!is_dir($carpetaDestino.$fecha_directorio)) {
	mkdir($carpetaDestino.$fecha_directorio, 0777, true);
}
$carpetaDestino=$carpetaDestino.$fecha_directorio."/";

$max_files_size = 20971520;
$max_cant_files = 40;
$no_valid_extension = array('ADE','ADP','APK','BAT','CHM','CMD','COM','CPL','DLL','DMG','EXE','HTA','INS','ISP','JAR','JS','JSE','LIB','LNK','MDE','MSC','MSI','MSP','MST','NSH','PIF','SCR','SCT','SHB','SYS','VB','VBE','VBS','VXD','WSC','WSF','WSH','CAB');

if (isset($_FILES['files']) && !empty($_FILES['files'])) {

//	write_log(print_r($no_valid_extension,1));
    $no_files = count($_FILES["files"]['name']);
    write_log('NUMERO FILES :'.$no_files);

    $size_files = 0;
    for($i=0;$i<$no_files;$i++){

        $size_files += $_FILES["files"]['size'][$i];
    }

    write_log('SIZE FILES :'.$size_files);

    if($size_files <= $max_files_size ){

        if($no_files <= $max_cant_files) {

            for ($i = 0; $i < $no_files; $i++) {


                if ($_FILES["files"]["error"][$i] > 0) {
                    $errors_files[] = $_FILES["files"]["error"][$i];
					write_log('ERROR FILES');
                    write_log(print_r($errors_files,1));
                    header('Content-Type: application/json');
                    echo json_encode($errors_files);
                    exit;
                } else {
					$destino = $carpetaDestino.$id_temp_attach.'-'.$_FILES["files"]["name"][$i];
					$nombre = $_FILES["files"]["name"][$i];

					write_log('DESTINO : '.$destino);
					write_log('NOMBRE : '.$nombre);
					
                    if (file_exists($destino)) {
						write_log('ARCHIVO EXISTE');

                        $temp = $_FILES["files"]["tmp_name"][$i];
                        $tipoorig = explode(".", $nombre);
                        $cantvalores = count($tipoorig);
                        $tipo = $tipoorig[$cantvalores - 1];

                        foreach($no_valid_extension as $novalid){
//                        write_log($novalid);
//                        write_log($tipo);
                            if(strtoupper($tipo) === $novalid){

								write_log('EXTENSION NO VALIDA '.$nombre);
                                $errors_files['denied_file'] = 'El archivo '.$nombre.' que intenta adjuntar, no esta permitido';
                                header('Content-Type: application/json');
                                echo json_encode($errors_files);
                                exit();

                            }
                        }

                        unlink("$destino");
                        move_uploaded_file($temp, $destino);
						chmod($destino, 0666);

                        mysqli_select_db($link,$db_report);

                        $texto = "SELECT ruta FROM sismareport.email_answer_attach WHERE ruta = '" . addslashes($destino) . "' AND id_email_answer = '" . $id_temp_attach . "'";
                        $result = mysqli_query($link,$texto);
                        $count = mysqli_num_rows($result);
                        write_log($texto);

                        mysqli_free_result($result);
                        if ($count > 0) {
                            $texto = "UPDATE sismareport.email_answer_attach SET ruta = '" . addslashes($destino) . "' WHERE ruta = '" . addslashes($destino) . "' AND id_email_answer = '".$id_temp_attach."'";
                            mysqli_query($link,$texto);
                        } else {
                            $texto = "INSERT INTO sismareport.email_answer_attach (id_email_answer,correoid_inb,ruta,nombre,tipo) VALUES ('".$id_temp_attach."','".$idemail."','" . addslashes($destino) . "','" . addslashes($nombre) . "','" . $tipo . "')";
                            mysqli_query($link,$texto);
                        }
                        write_log($texto);
                    } else {
						//El archivo no se encuentra en la Ruta
                        $origen = $_FILES["files"]["tmp_name"][$i];
                        $tipoorig = explode(".", $nombre);
                        $cantvalores = count($tipoorig);
                        $tipo = $tipoorig[$cantvalores - 1];

                        foreach($no_valid_extension as $novalid){
//                            write_log($novalid);
//                            write_log($tipo);
                            if(strtoupper($tipo) === $novalid){
                                $errors_files['denied_file'] = 'El archivo '.$nombre.' que intenta adjuntar, no esta permitido';
                                header('Content-Type: application/json');
                                echo json_encode($errors_files);
                                exit();
                            }
                        }

                        mysqli_select_db($link,$db_report);

//Revisa si archivo con nombre se encontraba en otra ruta (por ejemplo dia anterior)
                        $texto = "SELECT ruta FROM sismareport.email_answer_attach WHERE nombre = '" . addslashes($nombre) . "' AND id_email_answer = '" . $id_temp_attach . "'";
                        $result = mysqli_query($link,$texto);
                        $count = mysqli_num_rows($result);
						$qdata  = mysqli_fetch_assoc($result);
						$rutatemp = $qdata['ruta'];
                        write_log($texto);
                        write_log($rutatemp);

                        mysqli_free_result($result);
                        if ($count > 0) {
							unlink("$rutatemp");
                            $texto = "UPDATE sismareport.email_answer_attach SET ruta = '" . addslashes($destino) . "' WHERE nombre = '" . addslashes($nombre) . "' AND id_email_answer = '".$id_temp_attach."'";
                            mysqli_query($link,$texto);
                        } else {
                            $texto = "INSERT INTO sismareport.email_answer_attach (id_email_answer,correoid_inb,ruta,nombre,tipo) VALUES ('".$id_temp_attach."','".$idemail."','" . addslashes($destino) . "','" . addslashes($nombre) . "','" . $tipo . "')";
                            mysqli_query($link,$texto);
                        }
                        write_log($texto);

                        move_uploaded_file($origen, $destino);
						chmod($destino, 0666);

                    }
                }


            }

            $texto = "SELECT * FROM sismareport.email_answer_attach WHERE id_email_answer = '".$id_temp_attach."'";

            $result = mysqli_query($link,$texto);
            $atachados = array();

            while ($fila = mysqli_fetch_assoc($result)) {
                $atachados[] = $fila;
            }
            mysqli_free_result($result);

          /* foreach ($atachados as $value => $attach) {

                $del = 'rm' . $value;

                $files[] ='<li style="list-style:none;" id="' . $del . '" class="omg-list"><strong style="color:#A4A4A4;">(' . $attach['nombre'] . '  <img src="imagenes/cerrarsesion.png"  width="15" height="15" onclick="deleteAttach(\'' . $idemail . '\',' . $attach["id"] . ',\'' . $del . '\')" />) </strong>  </li> ';

            }*/

            header('Content-Type: application/json');
            echo json_encode($atachados);
        } else { //Valida Maximo archivos permitidos

            header('Content-Type: application/json');

            $errors_files['max_size'] = 'Excede la cantidad de archivos adjuntos permitidos.';
            echo json_encode($errors_files);
        }

    } else {//valida Maximo tamaño permitido 20MB;
        write_log('SUPERADO FILE SIZES');
        exit();
    }


} else {//valida que existan archivos

    $errors_files['empty'] = 'Debe seleccionar al menos, un archivo.';
    echo json_encode($errors_files);
}


?>