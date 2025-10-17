<?PHP
if (isset($_GET['id_file'])) {
	$id_file=$_GET['id_file'];
	$name_image=$_GET['nombre'];
	 
    /*
	include("./config_sisma.php");   
	$stexto="SELECT * FROM attached_files where id=".$id_file;
	$result = mysqli_query($link,$stexto); 
	while($fila=mysqli_fetch_array($result))
	{  
		$id_file = $fila['id'];
		$name_image = $fila['name_image'];
		$folder = $fila['folder'];
	}
    */
	// Ruta completa imagen
	//$image = $folder.$name_image;
    $image = $id_file;
	// Verifica si el archivo existe
	if (file_exists ($image) && (is_file($image))) {
		if ($fd = fopen ($image, "rb")) {
			$fsize=filesize($image);

			header("Pragma: ");
			header("Cache-Control: ");
			header("Content-type: application/octet-stream");
			header("Content-Disposition: attachment; filename=\"".$name_image."\"");
			header("Content-length: $fsize");
			fpassthru($fd);
			exit;
		}

	} else { //Agrega Slashes por si nombre tiene
		$id_file=addslashes($_GET['id_file']);
		$name_image=addslashes($_GET['nombre']);
		$image = $id_file;

		if (file_exists ($image) && (is_file($image))) 
		{
			if ($fd = fopen ($image, "rb")) {
				$fsize=filesize($image);

				header("Pragma: ");
				header("Cache-Control: ");
				header("Content-type: application/octet-stream");
				header("Content-Disposition: attachment; filename=\"".$name_image."\"");
				header("Content-length: $fsize");
				fpassthru($fd);
				exit;
			}

		}
		
	}
}
?>
