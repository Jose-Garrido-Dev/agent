
<?php
  
   $dir_subida = '/var/omega/files/ws/out/';
   $fichero_subido = $dir_subida . basename($_FILES['image']['name']);

   echo '<pre>';
   if (move_uploaded_file($_FILES['image']['tmp_name'], $fichero_subido)) {
      echo "El fichero es válido y se subió con éxito.\n";
   } else {
      echo "¡Posible ataque de subida de ficheros!\n";
   }

   echo 'Más información de depuración:';
   print_r($_FILES);

   print "</pre>";
?>
<html>
   <body>
      
      <form action="" method="POST" enctype="multipart/form-data">
         <input type="file" name="image" />
         <input type="submit"/>

         
      </form>
      
   </body>
</html>


