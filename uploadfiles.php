<?php
    include './user_status.php';
    include './functions/testing.php';
    include './config_sisma.php';
    $idemail  = $_POST['idemail'];
    $carpetaDestino="/var/email_attach/answer/";
    
    write_log($idemail);
    if (isset($_FILES['files']) && !empty($_FILES['files'])) {

        $no_files = count($_FILES["files"]['name']);
        write_log($no_files);
        if($no_files < 10) {
            for ($i = 0; $i < $no_files; $i++) {

                if ($_FILES["files"]["error"][$i] > 0) {
                    echo "Error: " . $_FILES["files"]["error"][$i] . "<br>";
                } else {

                    if (file_exists($carpetaDestino . $_FILES["files"]["name"][$i])) {

                        $origen = $_FILES["files"]["tmp_name"][$i];
                        $destino = $carpetaDestino . $_FILES["files"]["name"][$i];
                        $nombre = $_FILES["files"]["name"][$i];
                        $tipoorig = explode(".", $nombre);
                        $cantvalores = count($tipoorig);
                        $tipo = $tipoorig[$cantvalores - 1];
                        unlink($carpetaDestino . $_FILES["files"]["name"][$i]);
                        move_uploaded_file($origen, $destino);


                        mysqli_select_db($link, 'sismareport');
                        $texto = "SELECT ruta FROM email_answer_attach WHERE ruta = '" . $destino . "' AND correoid_inb = '" . $idemail . "'";
                        $result = mysqli_query($link, $texto);
                        $count = mysqli_num_rows($result);
                        write_log($texto);
                        mysqli_free_result($result);
                        if ($count > 0) {

                            $texto = "UPDATE FROM email_answer_attach SET ruta = '" . $destino . "' WHERE ruta = '" . $destino . "' AND correoid_inb = '" . $idemail . "'";
                            mysqli_query($link, $texto);
                            write_log($texto);
                        } else {
                            $texto = "insert into email_answer_attach (correoid_inb,ruta,nombre,tipo) values ('" . $idemail . "','" . $destino . "','" . $nombre . "','" . $tipo . "')";
                            mysqli_query($link, $texto);
                        }


                        write_log('llego');

                    } else {

                        $origen = $_FILES["files"]["tmp_name"][$i];
                        $destino = $carpetaDestino . $_FILES["files"]["name"][$i];
                        $nombre = $_FILES["files"]["name"][$i];
                        $tipoorig = explode(".", $nombre);
                        $cantvalores = count($tipoorig);
                        $tipo = $tipoorig[$cantvalores - 1];
                        move_uploaded_file($origen, $destino);

                        include("./config_sisma.php");
                        mysqli_select_db($link, 'sismareport');
                        $texto = "insert into email_answer_attach (correoid_inb,ruta,nombre,tipo) values ('" . $idemail . "','" . $destino . "','" . $nombre . "','" . $tipo . "')";
                        mysqli_query($link, $texto);


                    }
                }


            }

            $texto = "SELECT * FROM email_answer_attach WHERE correoid_inb = '" . $idemail . "'";
            write_log($texto);
            $result = mysqli_query($link, $texto);
            $atachados = array();
            while ($fila = mysqli_fetch_array($result)) {
                $atachados[] = $fila;
            }
            mysqli_free_result($result);

            foreach ($atachados as $value => $attach) {

                $del = 'rm' . $value;
                echo '<li style="list-style:none;" id="' . $del . '" class="omg-list"><strong style="color:#A4A4A4;">(' . $attach['nombre'] . '  <img src="imagenes/cerrarsesion.png"  width="15" height="15" onclick="deleteAttach(\'' . $idemail . '\',' . $attach["id"] . ',\'' . $del . '\')" />) </strong>  </li> ';
                write_log($attach['nombre']);

            }
        }else{

            echo 'Ha excedido el maximo de archivos adjuntos';

        }
    } else {
        echo 'Por favor, seleccione un archivo';
    }

    ?>

