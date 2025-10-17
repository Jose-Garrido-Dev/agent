<?php
session_name('omegacrm');
session_start();

include("./config_sisma.php");
include("./fuentes.php");
include './functions/testing.php';
$texto_buscado =$_SESSION['input_busqueda'];
$texto_buscado  = substr($texto_buscado, 0, -1);
write_log('');
?>

<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>OMEGA TELEPHONY SERVER & CONTACT CENTER</title>
<style type="text/css">

  body {
    background-repeat: no-repeat;
    margin-left: 0px;
    margin-top: 0px;
    margin-right: 0px;
    margin-bottom: 0px;
  }
  .menurespuesta{
    /* width: 60vh!important; */
  }
  .menutext{
    font-family: Arial!important;
    font-size: 15px!important;
  }
  .menuOpcion{
    font-family: Arial!important;
    font-size: 14px!important;
    color: #666666!important;
   
  }
  .menuOpcion2{
    font-family: Arial!important;
    font-size: 12px!important;
    color: #666666!important;
    font-weight: normal;
    text-align: justify;
   
  }
  
</style>


<link rel="stylesheet" type="text/css" href="./css/fontawesome/css/all.min.css">
<link rel="stylesheet" href="css/bootstrap.min.css">
<link rel="stylesheet" href="css/mdb.min.css">
<link rel="stylesheet" href="css/menu_admin.css" type="text/css" media="all">
<link rel="stylesheet" type="text/css" href="css/motivo.css">
<link rel="stylesheet" type="text/css" href="css/respuestas.css">

</head>



<body>
<h5 align="center" class="Estilo15" >RESPUESTAS AUTOMATICAS
</h5>
<hr>
<input id="buscar_input" placeholder="Buscar" <?php if ($_SESSION['input_busqueda']!="") { echo "value='".$_SESSION['input_busqueda']."'"; }?> type="text"  size="25" /><img style="float:right; margin-top:-3px;" onclick="buscar_no()" src="imagenes/cerrar_encabezado.png" width="30" alt=""/><img onclick="buscar()" style="float:right; margin-top:-3px; margin-right:5px;" src="imagenes/buscar_interaccion.png" width="30" alt=""/>

<?php
  include("./config_sisma.php");
  include("./fuentes.php");

  $texto = "SELECT * FROM sisma.queues where id=".$_GET["id_cola"];
  write_log("SELECT * FROM sisma.queues where id=".$_GET["id_cola"]);	
  $result = mysqli_query($link,$texto); 
  $fila1 = mysqli_fetch_array($result);
  $_SESSION['sitio_cola'] = $fila1['site'];   

  $texto = "select nombre from sisma.site where id=".$_SESSION['sitio_cola'];
  write_log("select nombre from sisma.site where id=".$_SESSION['sitio_cola']);	
  $result = mysqli_query($link,$texto); 
  $row = mysqli_fetch_array($result);
  $name_site=utf8_encode($row[0]);

  include("./config_sisma.php");            
  $texto = "SELECT * FROM omega.respuestas_modulo where estado=1 and idsitio=".$_SESSION['sitio_cola'];
  write_log("SELECT * FROM omega.respuestas_modulo where estado=1 and idsitio=".$_SESSION['sitio_cola']);
  $resultado  = mysqli_query($link,$texto); 
  $modulos = array();

  while($fila_menu = mysqli_fetch_assoc($resultado)){
          $modulo[] = $fila_menu["nombre"];
          $modulo = array(
          'idmodulo' => $fila_menu["id"],
          'nombre' => $fila_menu["nombre"],
          'idsitio' => $fila_menu["idsitio"],
          'estado' => $fila_menu["estado"]
          );
          array_push($modulos,$modulo);
   }

  write_log("texto_buscado=".$texto_buscado."/");	
	if ($texto_buscado == "") 
	{
		
		write_log("texto_buscado es vacío");	
        // carga sin la busqueda por ende carga todo
        foreach ($modulos as $key => $value) 
		{
?>
             <div class="container">
             <div class="row justify-content-md-center">
             <div class="col-md-12">
             <div class="treeview-animated menurespuesta border w-100 mx-auto my-4 Estilo3">
                  <div class="mr-auto p-2 bd-highlight"></div>
<?php
                 $idmodulo = $value["idmodulo"];
			     write_log("idmodulo=".$idmodulo."/");	
                 $id_site = $_SESSION['sitio_cola'];
			     write_log("id_site=".$id_site."/");	
                 $texto = "SELECT DISTINCT origen FROM omega.respuestas_menu WHERE nivel=1 AND idsitio=".$id_site." AND idmodulo =".$idmodulo."";
				 write_log("SELECT DISTINCT origen FROM omega.respuestas_menu WHERE nivel=1 AND idsitio=".$id_site." AND idmodulo =".$idmodulo."");
                 $result = mysqli_query($link, $texto);
               
                 if(mysqli_num_rows($result)>0)
				 {
                  echo '<ul class="treeview-animated-list mb-3 mr-3">';
                  $origen = array();
                  while($row = mysqli_fetch_assoc($result)){
                    array_push($origen,$row['origen']);
                  }
                  foreach($origen as &$elem1){
                    
                  unset($origen);
                  $validador = 1;

                  if($validador == 0)
				  {
                      echo '<li>';
                      echo '<div class="treeview-animated-element">';
                    }else{
                      echo '<li class="treeview-animated-items">';
                    }
                    $texto = "SELECT id,nodo, tipo FROM omega.respuestas_nodo WHERE id=".$elem1;
                    $result = mysqli_query($link, $texto);
                    $row = mysqli_fetch_assoc($result);
                    $id = $row['id'];
                    $nodo = $row['nodo'];
                    $tipo = $row['tipo'];
                    if($tipo == 1)
					{ //TEMASS
                      $texto = "SELECT nombre FROM omega.temas  WHERE id=".$nodo;
                      $result = mysqli_query($link, $texto);
                      $row = mysqli_fetch_assoc($result);
                      $nombre = $row['nombre'];
                      
                      if ($row != null)
					  {
                        if($validador == 0)
						{
                        echo '<a class="menuOpcion" href="#'.$id.'_'.$nodo.'_1_'.$id_site.'_'.$idmodulo.'" >&nbsp;'.$nombre.'</a><i class="far fa-envelope-open ic-w mr-1"></i>';
                        }else{
                        echo '<hr><a class="menuOpcion closed" href="#" ><i style="float:right; margin-top:5px; margin-right:5px;" class="fas fa-angle-right"></i><span><img src="imagenes/tema_20px.png" alt="tema" class="mr-1">&nbsp;'.$nombre.'</span></a>';
                        }
                      }
                    }
					elseif($tipo == 2)
					{//RESPUESTAS
                      $texto = "SELECT cuerpo FROM omega.respuestas WHERE id=".$nodo;
                      $result = mysqli_query($link, $texto);
                      $row = mysqli_fetch_assoc($result);
                      $nombre = $row['cuerpo'];
                      echo '<i style="float:right; margin-top:5px; margin-right:5px;" class="fas fa-angle-right"></i><span class="Estilos22">&nbsp;'.$nombre.'</span></a><a class="menuOpcion closed" onclick="parent.recibe(this)" data-value="'.$nombre.'"  href="#'.$id.'_'.$nodo.'_2_'.$id_site.'_'.$idmodulo.'">';
                    }
                    $texto = "SELECT destino FROM omega.respuestas_menu WHERE origen=".$elem1." AND idsitio=".$id_site;
                    $result1 = mysqli_query($link, $texto);
                    
                    while($row = mysqli_fetch_assoc($result1))
					{
                      $a[] = $row['destino'];
                      foreach ($a as &$dest1) {
                        unset($a);
                        // $validador2 = validadorcss($dest1, $id_site, $link);
                        $validador2 = 1;
                        echo '<ul class="nested">';
                        if($validador2 == 0){
                          echo '<li>';
                          echo '<div class="treeview-animated-element">';
                        }else{
                          echo '<li class="treeview-animated-items">';
                        }
                        $texto = "SELECT id,nodo, tipo FROM omega.respuestas_nodo WHERE id=".$dest1;
                        $result2 = mysqli_query($link, $texto);
                        $row = mysqli_fetch_assoc($result2);
                        $id = $row['id'];
                        $nodo = $row['nodo'];
                        $tipo = $row['tipo'];
                        if($tipo == 1){ //TEMAS
                          $texto = "SELECT nombre FROM omega.temas WHERE id=".$nodo."";
                          
                          $result3 = mysqli_query($link, $texto);
                          $row = mysqli_fetch_assoc($result3);
                          $nombre = $row['nombre'];
                          
                         
                          if($validador2 == 0){
                            echo '<i style="float:right; margin-top:5px; margin-right:5px;" class="far fa-envelope-open ic-w mr-1"></i><a class="menuOpcion" href="'.$id.'_'.$nodo.'_1_'.$id_site.'_'.$idmodulo.'" >&nbsp;'.$nombre.'</a>';
                          }else{
                            echo '<a class="menuOpcion closed" href="#'.$id.'_'.$nodo.'_1_'.$id_site.'_'.$idmodulo.'" ><i style="float:right; margin-top:5px; margin-right:5px;" class="fas fa-angle-right"></i><span><img src="imagenes/tema_20px.png" alt="tema" class="mr-1">&nbsp;'.$nombre.'</span></a>';
                          }
                       
                       
                        }elseif($tipo == 2){//RESPUESTAs
                          $texto = "SELECT  cuerpo FROM omega.respuestas WHERE id=".$nodo;
                          $result3 = mysqli_query($link, $texto);
                          $row = mysqli_fetch_assoc($result3);
                          $nombre = $row['cuerpo'];
                          if($validador2 == 0){
                            echo '<img src="imagenes/respuesta_20px.png" alt="tema" class="mx-1"><a class="menuOpcion"  onclick="parent.recibe(this)" data-value="'.$nombre.'" >&nbsp;'.$nombre.'</a>';
                          }else{
                            echo '<a class="menuOpcion2 closed" onclick="parent.recibe(this)" data-value="'.$nombre.'" href="#'.$id.'_'.$nodo.'_2_'.$id_site.'_'.$idmodulo.'"><img src="imagenes/respuesta_20px.png" alt="tema" class="mx-1"><span>&nbsp;'.$nombre.'</span></a>';
                          }
                        }

                        /* NIVEL 2 */
                        $texto = "SELECT destino FROM omega.respuestas_menu WHERE origen=".$dest1." AND idsitio=".$id_site." AND idmodulo =".$idmodulo;
                        $result4 = mysqli_query($link, $texto);
                        while($fila = mysqli_fetch_assoc($result4)){
                          $destino2[] = $fila['destino'];
                          foreach ($destino2 as &$dest2) {
                            unset($destino2);
                            echo '<ul class="nested">';
                            // $validador3 = validadorcss($dest2, $id_site, $link);
                            $validador3 = 1;
                            if($validador3 == 0){
                              echo '<li>';
                              echo '<div class="treeview-animated-element">';
                            }else{
                              echo '<li class="treeview-animated-items">';
                            }
                            $texto = "SELECT id,nodo, tipo FROM omega.respuestas_nodo WHERE id=".$dest2;
                            $result5 = mysqli_query($link, $texto);
                            $row1 = mysqli_fetch_assoc($result5);
                            $id = $row1['id'];
                            $nodo = $row1['nodo'];
                            $tipo = $row1['tipo'];
                            if($tipo == 1){ //TEMAS
                              $texto = "SELECT nombre FROM omega.temas WHERE id=".$nodo;
                              $result6 = mysqli_query($link, $texto);
                              $row2 = mysqli_fetch_assoc($result6);
                              $nombre = $row2['nombre'];
                              if($validador3 == 0){
                                echo '<i class="far fa-envelope-open ic-w mr-1"></i><a class="menuOpcion" href="'.$id.'_'.$nodo.'_1_'.$id_site.'_'.$idmodulo.'" >&nbsp;'.$nombre.'</a>';
                              }else{
                                echo '<a class="menuOpcion closed" href="'.$id.'_'.$nodo.'_1_'.$id_site.'_'.$idmodulo.'" ><i class="fas fa-angle-right"></i><span><img src="imagenes/tema_20px.png" alt="tema" class="mr-1">&nbsp;'.$nombre.'</span></a>';
                              }
                            }elseif($tipo == 2){//RESPUESTAS
                              $texto = "SELECT cuerpo FROM omega.respuestas WHERE id=".$nodo;
                              $result6 = mysqli_query($link, $texto);
                              $row2 = mysqli_fetch_assoc($result6);
                              $nombre = $row2['cuerpo'];
                              if($validador3 == 0){
                                echo '<i class="far fa-comment ic-w mr-1"></i><a onclick="parent.recibe(this)" data-value="'.$nombre.'"  class="menuOpcion" href="#'.$id.'_'.$nodo.'_2_'.$id_site.'_'.$idmodulo.'" >&nbsp;'.$nombre.'</a>';
                              }else{
                                echo '<a class="menuOpcion2 closed" onclick="parent.recibe(this)" data-value="'.$nombre.'" href="#'.$id.'_'.$nodo.'_2_'.$id_site.'_'.$idmodulo.'"><span style="text-align: justify;"><img src="imagenes/respuesta_20px.png" alt="tema" class="mx-1">&nbsp;'.$nombre.'</span></a>';
                              }
                            }

                            /* NIVEL 3 */
                            $texto = "SELECT destino FROM omega.respuestas_menu WHERE origen=".$dest2." AND idsitio=".$id_site." AND idmodulo =".$idmodulo;
                            $result7 = mysqli_query($link, $texto);
                            while($row3= mysqli_fetch_assoc($result7)){
                              $destino3[] = $row3['destino'];
                              foreach($destino3 as &$dest3){
                                unset($destino3);
                                echo '<ul class="nested">';
                                // $validador4 = validadorcss($dest3, $id_site, $link);
                                $validador4 = 1;
                                if($validador4 == 0){
                                  echo '<li>';
                                  echo '<div class="treeview-animated-element">';
                                }else{
                                  echo '<li class="treeview-animated-items">';
                                }
                                $texto = "SELECT id,nodo, tipo FROM omega.respuestas_nodo WHERE id=".$dest3;
                                $result8 = mysqli_query($link, $texto);
                                $row4 = mysqli_fetch_assoc($result8);
                                $id = $row4['id'];
                                $nodo = $row4['nodo'];
                                $tipo = $row4['tipo'];
                                if($tipo == 1){ //TEMAS
                                  $texto = "SELECT nombre FROM omega.temas WHERE id=".$nodo;
                                  $result9 = mysqli_query($link, $texto);
                                  $row5 = mysqli_fetch_assoc($result9);
                                  $nombre = $row5['nombre'];
                                  if($validador4 == 0){
                                    echo '<i class="far fa-envelope-open ic-w mr-1"></i><a class="menuOpcion" href="'.$id.'_'.$nodo.'_1_'.$id_site.'_'.$idmodulo.'" >&nbsp;'.$nombre.'</a>';
                                  }else{
                                    echo '<a class="menuOpcion closed" href="'.$id.'_'.$nodo.'_1_'.$id_site.'_'.$idmodulo.'" ><i class="fas fa-angle-right"></i><span><img src="imagenes/tema_20px.png" alt="tema" class="mr-1">&nbsp;'.$nombre.'</span></a>';
                                  }
                                }elseif($tipo == 2){//RESPUESTAs
                                  $texto = "SELECT cuerpo FROM omega.respuestas WHERE id=".$nodo;
                                  $result9 = mysqli_query($link, $texto);
                                  $row5 = mysqli_fetch_assoc($result9);
                                  $nombre = $row5['cuerpo'];
                                  if($validador4 == 0){
                                    echo '<i class="far fa-comment ic-w mr-1"></i><a class="menuOpcion" onclick="parent.recibe(this)" data-value="'.$nombre.'"  href="#'.$id.'_'.$nodo.'_2_'.$id_site.'_'.$idmodulo.'" >'.$nombre.'</a>';
                                  }else{
                                    echo '<a class="menuOpcion2 closed" onclick="parent.recibe(this)" data-value="'.$nombre.'" href="#'.$id.'_'.$nodo.'_2_'.$id_site.'_'.$idmodulo.'"><span><img src="imagenes/respuesta_20px.png" alt="tema" class="mx-1">&nbsp;'.$nombre.'</span></a>';
                                  }
                                }

                                /* NIVEL 4 */
                                $texto = "SELECT destino FROM omega.respuestas_menu WHERE origen=".$dest3." AND idsitio=".$id_site." AND idmodulo =".$idmodulo;
                                $result10 = mysqli_query($link, $texto);
                                while($row6 = mysqli_fetch_assoc($result10)){
                                  $destino4[] = $row6['destino'];
                                  foreach($destino4 as &$dest4){
                                    unset($destino4);
                                    echo '<ul class="nested">';
                                    // $validador5 = validadorcss($dest4, $id_site, $link);
                                    $validador5 = 1;
                                    if($validador5 == 0){
                                      echo '<li>';
                                      echo '<div class="treeview-animated-element">';
                                    }else{
                                      echo '<li class="treeview-animated-items">';
                                    }
                                    $texto = "SELECT id,nodo, tipo FROM omega.respuestas_nodo WHERE id=".$dest4;
                                    $result11 = mysqli_query($link, $texto);
                                    $row7 = mysqli_fetch_assoc($result11);
                                    $id = $row7['id'];
                                    $nodo = $row7['nodo'];
                                    $tipo = $row7['tipo'];
                                    if($tipo == 1){ //TEMAS
                                      $texto = "SELECT nombre FROM omega.temas WHERE id=".$nodo;
                                      $result12 = mysqli_query($link, $texto);
                                      $row8 = mysqli_fetch_assoc($result12);
                                      $nombre = $row8['nombre'];
                                      if($validador5 == 0){
                                        echo '<i class="far fa-envelope-open ic-w mr-1"></i><a class="menuOpcion" href="'.$id.'_'.$nodo.'_1_'.$id_site.'_'.$idmodulo.'" >22'.$nombre.'</a>';
                                      }else{
                                        echo '<a class="menuOpcion closed" href="'.$id.'_'.$nodo.'_1_'.$id_site.'_'.$idmodulo.'" ><i class="fas fa-angle-right"></i><span><img src="imagenes/tema_20px.png" alt="tema" class="mr-1">&nbsp;'.$nombre.'</span></a>';
                                      }
                                    }elseif($tipo == 2){//RESPUESTAs
                                      $texto = "SELECT cuerpo FROM omega.respuestas WHERE id=".$nodo;
                                      $result12 = mysqli_query($link, $texto);
                                      $row8 = mysqli_fetch_assoc($result12);
                                      $nombre = $row8['cuerpo'];
                                      if($validador5 == 0){
                                        echo '<i class="far fa-comment ic-w mr-1"></i><a class="menuOpcion" href="'.$id.'_'.$nodo.'_2_'.$id_site.'_'.$idmodulo.'" >'.$nombre.'</a>';
                                      }else{
                                        echo '<a class="menuOpcion2 closed" onclick="parent.recibe(this)" data-value="'.$nombre.'" href="#'.$id.'_'.$nodo.'_2_'.$id_site.'_'.$idmodulo.'"><span><img src="imagenes/respuesta_20px.png" alt="tema" class="mx-1">&nbsp;'.$nombre.'</span></a>';
                                      }
                                    }

                                    /* NIVEL 5 */
                                    $texto = "SELECT destino FROM omega.respuestas_menu WHERE origen=".$dest4." AND idsitio=".$id_site." AND idmodulo =".$idmodulo;
                                    $result13 = mysqli_query($link, $texto);
                                    while($row13 = mysqli_fetch_assoc($result13)){
                                      $destino5[] = $row13['destino'];
                                      foreach($destino5 as &$dest5){
                                        unset($destino5);
                                        echo '<ul class="nested">';
                                        // $validador6 = validadorcss($dest5, $id_site, $link);
                                        $validador6 = 1;
                                        if($validador6 == 0){
                                          echo '<li>';
                                          echo '<div class="treeview-animated-element">';
                                        }else{
                                          echo '<li class="treeview-animated-items">';
                                        }
                                        $texto = "SELECT id,nodo, tipo FROM omega.respuestas_nodo WHERE id=".$dest5;
                                        $result14 = mysqli_query($link, $texto);
                                        $row14 = mysqli_fetch_assoc($result14);
                                        $id = $row14['id'];
                                        $nodo = $row14['nodo'];
                                        $tipo = $row14['tipo'];
                                        if($tipo == 1){ //TEMAS
                                          $texto = "SELECT nombre FROM omega.temas WHERE id=".$nodo;
                                          $result15 = mysqli_query($link, $texto);
                                          $row15 = mysqli_fetch_assoc($result15);
                                          $nombre = $row15['nombre'];
                                          if($validador6 == 0){
                                            echo '<i class="far fa-envelope-open ic-w mr-1"></i><a class="menuOpcion" href="'.$id.'_'.$nodo.'_1_'.$id_site.'_'.$idmodulo.'" ><img src="imagenes/tema_20px.png" alt="tema" class="mr-1">&nbsp;'.$nombre.'</a>';
                                          }else{
                                            echo '<a class="menuOpcion closed" href="'.$id.'_'.$nodo.'_1_'.$id_site.'_'.$idmodulo.'" ><i class="fas fa-angle-right"></i><span><i class="far fa-envelope-open ic-w mx-1"></i>&nbsp;'.$nombre.'</span></a>';
                                          }
                                        }elseif($tipo == 2){//RESPUESTAs
                                          $texto = "SELECT cuerpo FROM omega.respuestas WHERE id=".$nodo;
                                          $result15 = mysqli_query($link, $texto);
                                          $row15 = mysqli_fetch_assoc($result15);
                                          $nombre = $row15['cuerpo'];
                                          if($validador6 == 0){
                                            echo '<i class="far fa-comment ic-w mr-1"></i><a class="menuOpcion" onclick="parent.recibe(this)" data-value="'.$nombre.'" href="#'.$id.'_'.$nodo.'_2_'.$id_site.'_'.$idmodulo.'" >'.$nombre.'</a>';
                                          }else{
                                            echo '<a class="menuOpcion2 closed" onclick="parent.recibe(this)" data-value="'.$nombre.'" href="#'.$id.'_'.$nodo.'_2_'.$id_site.'_'.$idmodulo.'"><span><img src="imagenes/respuesta_20px.png" alt="tema" class="mx-1">&nbsp;'.$nombre.'</span></a>';
                                          }
                                        }
                                        echo '</li>';
                                        echo '</ul>';
                                      }
                                    }

                                    echo '</li>';
                                    echo '</ul>';
                                  }
                                }

                                echo '</li>';
                                echo '</ul>';
                              }
                            }

                            echo '</li>';
                            echo '</ul>';
                          }
                        }
                        echo '</li>';
                        echo '</ul>';
                        

                      }
                    }
                    echo '</li>';
                  }
                  echo '</ul>';
                  
                }else{
                }

               
               ?>
              </div>

            </div>
          </div>
      </div>
<?php }
                  }else{
                    // carga la busqueda

          
                    foreach ($modulos as $key => $value) {
                      // echo 	'<h5 align="left" class="Estilo15" >' . $value["nombre"] . ' </h5>';

                      $texto = "SELECT nombre,idmodulo,id FROM omega.temas  WHERE nombre LIKE '%". $texto_buscado . "%' and idmodulo=".$value["idmodulo"];
                      $result = mysqli_query($link, $texto);
                      $row_ = mysqli_fetch_assoc($result);
                      // echo "MOSTRAR nombre: ". $row_["nombre"];
                      // echo "<br>";
                      // echo "MOSTRAR id: ". $row_["id"];
                      // echo "<br>";
                     

                     if ($row_["idmodulo"] == $value["idmodulo"]) {
                      // echo "MOSTRAR MODULO: ". $value["idmodulo"];
                      

?>
      <div class="container">
 
          <div class="row justify-content-md-center">
            <div class="col-md-12">
              <div class="treeview-animated menurespuesta border w-100 mx-auto my-4 Estilo3">

                
            
                  <div class="mr-auto p-2 bd-highlight">
                  </div>
                  
                  
                     
                     
                      

<?php
                  // while($fila_menu = mysqli_fetch_assoc($resultado)):

                    


                 $idmodulo = $value["idmodulo"];
                 $id_site = $_SESSION['sitio_cola'];
                
                 

                // function validadorcss($origen, $sitio, $bd){
                //   $texto = "SELECT destino FROM omega.respuestas_menu WHERE (origen='".$origen."' AND idsitio='".$id_site."') OR idmodulo = '".$idmodulo."' ";
                //   $result = mysqli_query($bd, $texto);
                //   var_dump($result);
                //   if(mysqli_num_rows($result) > 0){
                //     $row = mysqli_fetch_assoc($result);
                //     $valor = $row['destino'];
                //   }else{
                //     $valor = 0;
                //   }
                //   return $valor;
                  
                  
                // }
              

                $texto = "SELECT DISTINCT origen FROM omega.respuestas_menu WHERE nivel=1 AND idsitio=".$id_site." AND idmodulo =".$idmodulo."";
                $result = mysqli_query($link, $texto);
                
                if(mysqli_num_rows($result)>0)
				{
                  
                  echo '<ul class="treeview-animated-list mb-3 mr-3">';
                  $origen = array();
                  while($row = mysqli_fetch_assoc($result)){
                    array_push($origen,$row['origen']);
                  }
                  foreach($origen as &$elem1){ 
                    
                    
                    unset($origen);
                    // $validador = validadorcss($elem1, $id_site, $link);
                    $validador = 1;

                    if($validador == 0){
                      echo '<li>';
                      echo '<div class="treeview-animated-element">';
                    }else{
                      echo '<li class="treeview-animated-items">';
                    }
                    $texto = "SELECT id,nodo, tipo FROM omega.respuestas_nodo WHERE id=".$elem1;
                    $result = mysqli_query($link, $texto);
                    $row = mysqli_fetch_assoc($result);
                    $id = $row['id'];
                    $nodo = $row['nodo'];
                    $tipo = $row['tipo'];
                    
                    
                   
                    
                    if($tipo == 1){ //TEMASS
                      $texto = "  SELECT omega.respuestas_menu.origen, omega.respuestas_menu.destino, omega.respuestas_nodo.nodo, omega.temas.nombre
                      FROM omega.respuestas_menu
                      INNER JOIN omega.respuestas_nodo ON omega.respuestas_menu.destino = omega.respuestas_nodo.id 
                      INNER JOIN omega.temas ON omega.respuestas_nodo.nodo = omega.temas.id
                      WHERE omega.respuestas_menu.origen=".$elem1." and omega.respuestas_menu.idmodulo=".$idmodulo." and omega.respuestas_nodo.tipo = 1 and omega.temas.nombre ='".$row_["nombre"]."'";
                      $result = mysqli_query($link, $texto);
                      
                      $row1 = mysqli_fetch_assoc($result);
                      $nodo = $row1['nodo'];
                     
                     
                     
                      if(mysqli_num_rows($result)>0){

                        $texto = "SELECT id,nodo, tipo FROM omega.respuestas_nodo WHERE id=".$elem1;
                        $result = mysqli_query($link, $texto);
                        $fila_nodo = mysqli_fetch_assoc($result);
                        $nodo = $fila_nodo["nodo"];
                        

                       

                      $texto = "SELECT nombre FROM omega.temas WHERE id=".$nodo;
                      $result = mysqli_query($link, $texto);
                      $row = mysqli_fetch_assoc($result);
                      $nombre = $row['nombre'];
                   
                      

                     
                      
                      
                   
                       
                      if($validador == 0){
                        echo '<a class="menuOpcion" href="#'.$id.'_'.$nodo.'_1_'.$id_site.'_'.$idmodulo.'" >&nbsp;'.$nombre.'</a><i class="far fa-envelope-open ic-w mr-1"></i>';
                      }else{
                        echo '<hr><a class="menuOpcion closed" href="#" ><i style="float:right; margin-top:5px; margin-right:5px;" class="fas fa-angle-right"></i><span><i class="far fa-envelope-open ic-w mx-1"></i>&nbsp;'.$nombre.'</span></a>';
                      }
                    }else{
                      $texto = "SELECT nombre FROM omega.temas WHERE nombre LIKE '%". $texto_buscado . "%' and id=".$row['nodo'];
                      $result = mysqli_query($link, $texto);
                      $row = mysqli_fetch_assoc($result);
                      $nombre = $row['nombre'];
                     
                   
                      
                      if ($row != null) {
                       $s_busqueda =1;
                      if($validador == 0){
                        echo '<a class="menuOpcion" href="#'.$id.'_'.$nodo.'_1_'.$id_site.'_'.$idmodulo.'" >&nbsp;'.$nombre.'</a><i class="far fa-envelope-open ic-w mr-1"></i>';
                      }else{
                        echo '<hr><a class="menuOpcion closed" href="#" ><i style="float:right; margin-top:5px; margin-right:5px;" class="fas fa-angle-right"></i><span><i class="far fa-envelope-open ic-w mx-1"></i>&nbsp;'.$nombre.'</span></a>';
                      }
                      
                      }
                      // $texto = "SELECT nombre FROM omega.temas WHERE id=".$row['nodo'];
                      // $result = mysqli_query($link, $texto);
                      // $row = mysqli_fetch_assoc($result);
                      // $nombre = $row['nombre'];
                      // echo $texto;
                      

                     
                      
                      
                   
                       
                      // if($validador == 0){
                      //   echo '<a class="menuOpcion" href="#'.$id.'_'.$nodo.'_1_'.$id_site.'_'.$idmodulo.'" >&nbsp;'.$nombre.'</a><i class="far fa-envelope-open ic-w mr-1"></i>';
                      // }else{
                      //   echo '<hr><a class="menuOpcion closed" href="#" ><i style="float:right; margin-top:5px; margin-right:5px;" class="fas fa-angle-right"></i><span><i class="far fa-envelope-open ic-w mx-1"></i>&nbsp;'.$nombre.'</span></a>';
                      // }
                   
                    }
                    
                    }elseif($tipo == 2){//RESPUESTAS
                      $texto = "SELECT  cuerpo FROM omega.respuestas WHERE id=".$nodo;
                      $result = mysqli_query($link, $texto);
                      $row = mysqli_fetch_assoc($result);
                      $nombre = $row['cuerpo'];
                      echo '<i class="fas fa-angle-right"></i><span><i class="far fa-comment ic-w mx-1"></i>&nbsp;'.$nombre.'</span></a><a class="menuOpcion closed" onclick="parent.recibe(this)" data-value="'.$nombre.'"  href="#'.$id.'_'.$nodo.'_2_'.$id_site.'_'.$idmodulo.'">';
                    }
                    $texto = "SELECT destino FROM omega.respuestas_menu WHERE origen=".$elem1." AND idsitio=".$id_site;
                    $result1 = mysqli_query($link, $texto);
                    
                    
                    while($row = mysqli_fetch_assoc($result1)){
                      $a[] = $row['destino'];
                      foreach ($a as &$dest1) {
                        unset($a);
                        // $validador2 = validadorcss($dest1, $id_site, $link);
                        $validador2 = 1;
                        echo '<ul class="nested">';
                        if($validador2 == 0){
                          echo '<li>';
                          echo '<div class="treeview-animated-element">';
                        }else{
                          echo '<li class="treeview-animated-items">';
                        }
                        $texto = "SELECT id,nodo, tipo FROM omega.respuestas_nodo WHERE id=".$dest1;
                        $result2 = mysqli_query($link, $texto);
                        $row = mysqli_fetch_assoc($result2);
                        $id = $row['id'];
                        $nodo = $row['nodo'];
                        $tipo = $row['tipo'];
                        if($tipo == 1){ //TEMAS
                          $texto = "SELECT nombre FROM omega.temas WHERE id=".$nodo."";
                          
                          $result3 = mysqli_query($link, $texto);
                          $row = mysqli_fetch_assoc($result3);
                          $nombre = $row['nombre'];
                          
                          if ($nombre == $row_["nombre"] ) {
                          
                         
                          if($validador2 == 0){
                            echo '<i class="far fa-envelope-open ic-w mr-1"></i><a class="menuOpcion" href="'.$id.'_'.$nodo.'_1_'.$id_site.'_'.$idmodulo.'" >&nbsp;'.$nombre.'</a>';
                          }else{
                            echo '<a class="menuOpcion closed" href="#'.$id.'_'.$nodo.'_1_'.$id_site.'_'.$idmodulo.'" ><i class="fas fa-angle-right"></i><span><i class="far fa-envelope-open ic-w mx-1"></i>'.$nombre.'</span></a>';
                          }

                           
                          }else{

                          if ($s_busqueda == 1) {
                          
                            if($validador2 == 0){
                              echo '<i class="far fa-envelope-open ic-w mr-1"></i><a class="menuOpcion" href="'.$id.'_'.$nodo.'_1_'.$id_site.'_'.$idmodulo.'" >&nbsp;'.$nombre.'</a>';
                            }else{
                              echo '<a class="menuOpcion closed" href="#'.$id.'_'.$nodo.'_1_'.$id_site.'_'.$idmodulo.'" ><i class="fas fa-angle-right"></i><span><i class="far fa-envelope-open ic-w mx-1"></i>'.$nombre.'</span></a>';
                            }}
                        
                        }
                       
                        }elseif($tipo == 2){//RESPUESTAs

                          $texto = "SELECT  cuerpo FROM omega.respuestas WHERE id=".$nodo;
                          $result3 = mysqli_query($link, $texto);
                          $row = mysqli_fetch_assoc($result3);
                          $nombre = $row['cuerpo'];
                          if($validador2 == 0){
                            echo '<i class="far fa-comment ic-w mr-1"></i><a class="menuOpcion"  onclick="parent.recibe(this)" data-value="'.$nombre.'" >&nbsp;'.$nombre.'</a>';
                          }else{
                            echo '<a class="menuOpcion closed" onclick="parent.recibe(this)" data-value="'.$nombre.'" href="#'.$id.'_'.$nodo.'_2_'.$id_site.'_'.$idmodulo.'"><i class="fas fa-angle-right"></i><span><i class="far fa-comment ic-w mx-1"></i>&nbsp;'.$nombre.'</span></a>';
                          }
                        }

                        /* NIVEL 2 */
                        $texto = "SELECT destino FROM omega.respuestas_menu WHERE origen=".$dest1." AND idsitio=".$id_site." AND idmodulo =".$idmodulo;
                        $result4 = mysqli_query($link, $texto);
                        while($fila = mysqli_fetch_assoc($result4)){
                          $destino2[] = $fila['destino'];
                          foreach ($destino2 as &$dest2) {
                            unset($destino2);
                            echo '<ul class="nested">';
                            // $validador3 = validadorcss($dest2, $id_site, $link);
                            $validador3 = 1;
                            if($validador3 == 0){
                              echo '<li>';
                              echo '<div class="treeview-animated-element">';
                            }else{
                              echo '<li class="treeview-animated-items">';
                            }
                            $texto = "SELECT id,nodo, tipo FROM omega.respuestas_nodo WHERE id=".$dest2;
                            $result5 = mysqli_query($link, $texto);
                            $row1 = mysqli_fetch_assoc($result5);
                            $id = $row1['id'];
                            $nodo = $row1['nodo'];
                            $tipo = $row1['tipo'];
                            if($tipo == 1){ //TEMAS
                              $texto = "SELECT nombre FROM omega.temas WHERE id=".$nodo;
                              $result6 = mysqli_query($link, $texto);
                              $row2 = mysqli_fetch_assoc($result6);
                              $nombre = $row2['nombre'];
                              if($validador3 == 0){
                                echo '<i class="far fa-envelope-open ic-w mr-1"></i><a class="menuOpcion" href="'.$id.'_'.$nodo.'_1_'.$id_site.'_'.$idmodulo.'" >&nbsp;'.$nombre.'</a>';
                              }else{
                                echo '<a class="menuOpcion closed" href="'.$id.'_'.$nodo.'_1_'.$id_site.'_'.$idmodulo.'" ><i class="fas fa-angle-right"></i><span><i class="far fa-envelope-open ic-w mx-1"></i>&nbsp;'.$nombre.'</span></a>';
                              }
                            }elseif($tipo == 2){//RESPUESTAS
                              $texto = "SELECT cuerpo FROM omega.respuestas WHERE id=".$nodo;
                              $result6 = mysqli_query($link, $texto);
                              $row2 = mysqli_fetch_assoc($result6);
                              $nombre = $row2['cuerpo'];
                              if($validador3 == 0){
                                echo '<i class="far fa-comment ic-w mr-1"></i><a onclick="parent.recibe(this)" data-value="'.$nombre.'"  class="menuOpcion" href="#'.$id.'_'.$nodo.'_2_'.$id_site.'_'.$idmodulo.'" >&nbsp;'.$nombre.'</a>';
                              }else{
                                echo '<a class="menuOpcion closed" onclick="parent.recibe(this)" data-value="'.$nombre.'" href="#'.$id.'_'.$nodo.'_2_'.$id_site.'_'.$idmodulo.'"><i class="fas fa-angle-right"></i><span><i class="far fa-comment ic-w mx-1"></i>&nbsp;'.$nombre.'</span></a>';
                              }
                            }

                            /* NIVEL 3 */
                            $texto = "SELECT destino FROM omega.respuestas_menu WHERE origen=".$dest2." AND idsitio=".$id_site." AND idmodulo =".$idmodulo;
                            $result7 = mysqli_query($link, $texto);
                            while($row3= mysqli_fetch_assoc($result7)){
                              $destino3[] = $row3['destino'];
                              foreach($destino3 as &$dest3){
                                unset($destino3);
                                echo '<ul class="nested">';
                                // $validador4 = validadorcss($dest3, $id_site, $link);
                                $validador4 = 1;
                                if($validador4 == 0){
                                  echo '<li>';
                                  echo '<div class="treeview-animated-element">';
                                }else{
                                  echo '<li class="treeview-animated-items">';
                                }
                                $texto = "SELECT id,nodo, tipo FROM omega.respuestas_nodo WHERE id=".$dest3;
                                $result8 = mysqli_query($link, $texto);
                                $row4 = mysqli_fetch_assoc($result8);
                                $id = $row4['id'];
                                $nodo = $row4['nodo'];
                                $tipo = $row4['tipo'];
                                if($tipo == 1){ //TEMAS
                                  $texto = "SELECT nombre FROM omega.temas WHERE id=".$nodo;
                                  $result9 = mysqli_query($link, $texto);
                                  $row5 = mysqli_fetch_assoc($result9);
                                  $nombre = $row5['nombre'];
                                  if($validador4 == 0){
                                    echo '<i class="far fa-envelope-open ic-w mr-1"></i><a class="menuOpcion" href="'.$id.'_'.$nodo.'_1_'.$id_site.'_'.$idmodulo.'" >&nbsp;'.$nombre.'</a>';
                                  }else{
                                    echo '<a class="menuOpcion closed" href="'.$id.'_'.$nodo.'_1_'.$id_site.'_'.$idmodulo.'" ><i class="fas fa-angle-right"></i><span><i class="far fa-envelope-open ic-w mx-1"></i>&nbsp;'.$nombre.'</span></a>';
                                  }
                                }elseif($tipo == 2){//RESPUESTAs
                                  $texto = "SELECT cuerpo FROM omega.respuestas WHERE id=".$nodo;
                                  $result9 = mysqli_query($link, $texto);
                                  $row5 = mysqli_fetch_assoc($result9);
                                  $nombre = $row5['cuerpo'];
                                  if($validador4 == 0){
                                    echo '<i class="far fa-comment ic-w mr-1"></i><a class="menuOpcion" onclick="parent.recibe(this)" data-value="'.$nombre.'"  href="#'.$id.'_'.$nodo.'_2_'.$id_site.'_'.$idmodulo.'" >'.$nombre.'</a>';
                                  }else{
                                    echo '<a class="menuOpcion closed" onclick="parent.recibe(this)" data-value="'.$nombre.'"  href="#'.$id.'_'.$nodo.'_2_'.$id_site.'_'.$idmodulo.'"><i class="fas fa-angle-right"></i><span><i class="far fa-comment ic-w mx-1"></i>&nbsp;'.$nombre.'</span></a>';
                                  }
                                }

                                /* NIVEL 4 */
                                $texto = "SELECT destino FROM omega.respuestas_menu WHERE origen=".$dest3." AND idsitio=".$id_site." AND idmodulo =".$idmodulo;
                                $result10 = mysqli_query($link, $texto);
                                while($row6 = mysqli_fetch_assoc($result10)){
                                  $destino4[] = $row6['destino'];
                                  foreach($destino4 as &$dest4){
                                    unset($destino4);
                                    echo '<ul class="nested">';
                                    // $validador5 = validadorcss($dest4, $id_site, $link);
                                    $validador5 = 1;
                                    if($validador5 == 0){
                                      echo '<li>';
                                      echo '<div class="treeview-animated-element">';
                                    }else{
                                      echo '<li class="treeview-animated-items">';
                                    }
                                    $texto = "SELECT id,nodo, tipo FROM omega.respuestas_nodo WHERE id=".$dest4;
                                    $result11 = mysqli_query($link, $texto);
                                    $row7 = mysqli_fetch_assoc($result11);
                                    $id = $row7['id'];
                                    $nodo = $row7['nodo'];
                                    $tipo = $row7['tipo'];
                                    if($tipo == 1){ //TEMAS
                                      $texto = "SELECT nombre FROM omega.temas WHERE id=".$nodo;
                                      $result12 = mysqli_query($link, $texto);
                                      $row8 = mysqli_fetch_assoc($result12);
                                      $nombre = $row8['nombre'];
                                      if($validador5 == 0){
                                        echo '<i class="far fa-envelope-open ic-w mr-1"></i><a class="menuOpcion" href="'.$id.'_'.$nodo.'_1_'.$id_site.'_'.$idmodulo.'" >22'.$nombre.'</a>';
                                      }else{
                                        echo '<a class="menuOpcion closed" href="'.$id.'_'.$nodo.'_1_'.$id_site.'_'.$idmodulo.'" ><i class="fas fa-angle-right"></i><span><i class="far fa-envelope-open ic-w mx-1"></i>&nbsp;22'.$nombre.'</span></a>';
                                      }
                                    }elseif($tipo == 2){//RESPUESTAs
                                      $texto = "SELECT cuerpo FROM omega.respuestas WHERE id=".$nodo;
                                      $result12 = mysqli_query($link, $texto);
                                      $row8 = mysqli_fetch_assoc($result12);
                                      $nombre = $row8['cuerpo'];
                                      if($validador5 == 0){
                                        echo '<i class="far fa-comment ic-w mr-1"></i><a class="menuOpcion" href="'.$id.'_'.$nodo.'_2_'.$id_site.'_'.$idmodulo.'" >'.$nombre.'</a>';
                                      }else{
                                        echo '<a class="menuOpcion closed" href="'.$id.'_'.$nodo.'_2_'.$id_site.'_'.$idmodulo.'"><i class="fas fa-angle-right"></i><span><i class="far fa-comment ic-w mx-1"></i>&nbsp;'.$nombre.'</span></a>';
                                      }
                                    }

                                    /* NIVEL 5 */
                                    $texto = "SELECT destino FROM omega.respuestas_menu WHERE origen=".$dest4." AND idsitio=".$id_site." AND idmodulo =".$idmodulo;
                                    $result13 = mysqli_query($link, $texto);
                                    while($row13 = mysqli_fetch_assoc($result13)){
                                      $destino5[] = $row13['destino'];
                                      foreach($destino5 as &$dest5){
                                        unset($destino5);
                                        echo '<ul class="nested">';
                                        // $validador6 = validadorcss($dest5, $id_site, $link);
                                        $validador6 = 1;
                                        if($validador6 == 0){
                                          echo '<li>';
                                          echo '<div class="treeview-animated-element">';
                                        }else{
                                          echo '<li class="treeview-animated-items">';
                                        }
                                        $texto = "SELECT id,nodo, tipo FROM omega.respuestas_nodo WHERE id=".$dest5;
                                        $result14 = mysqli_query($link, $texto);
                                        $row14 = mysqli_fetch_assoc($result14);
                                        $id = $row14['id'];
                                        $nodo = $row14['nodo'];
                                        $tipo = $row14['tipo'];
                                        if($tipo == 1){ //TEMAS
                                          $texto = "SELECT nombre FROM omega.temas WHERE id=".$nodo;
                                          $result15 = mysqli_query($link, $texto);
                                          $row15 = mysqli_fetch_assoc($result15);
                                          $nombre = $row15['nombre'];
                                          if($validador6 == 0){
                                            echo '<i class="far fa-envelope-open ic-w mr-1"></i><a class="menuOpcion" href="'.$id.'_'.$nodo.'_1_'.$id_site.'_'.$idmodulo.'" >&nbsp;'.$nombre.'</a>';
                                          }else{
                                            echo '<a class="menuOpcion closed" href="'.$id.'_'.$nodo.'_1_'.$id_site.'_'.$idmodulo.'" ><i class="fas fa-angle-right"></i><span><i class="far fa-envelope-open ic-w mx-1"></i>&nbsp;'.$nombre.'</span></a>';
                                          }
                                        }elseif($tipo == 2){//RESPUESTAs
                                          $texto = "SELECT cuerpo FROM omega.respuestas WHERE id=".$nodo;
                                          $result15 = mysqli_query($link, $texto);
                                          $row15 = mysqli_fetch_assoc($result15);
                                          $nombre = $row15['cuerpo'];
                                          if($validador6 == 0){
                                            echo '<i class="far fa-comment ic-w mr-1"></i><a class="menuOpcion" onclick="parent.recibe(this)" data-value="'.$nombre.'" href="#'.$id.'_'.$nodo.'_2_'.$id_site.'_'.$idmodulo.'" >'.$nombre.'</a>';
                                          }else{
                                            echo '<a class="menuOpcion closed" onclick="parent.recibe(this)" data-value="'.$nombre.'"  href="#'.$id.'_'.$nodo.'_2_'.$id_site.'_'.$idmodulo.'"><i class="fas fa-angle-right"></i><span><i class="far fa-comment ic-w mx-1"></i>&nbsp;'.$nombre.'</span></a>';
                                          }
                                        }
                                        echo '</li>';
                                        echo '</ul>';
                                      }
                                    }

                                    echo '</li>';
                                    echo '</ul>';
                                  }
                                }

                                echo '</li>';
                                echo '</ul>';
                              }
                            }

                            echo '</li>';
                            echo '</ul>';
                          }
                        }
                        echo '</li>';
                        echo '</ul>';
                        

                      }
                    }
                    echo '</li>';
                  }
                  echo '</ul>';
                  
                }else{
                }

               
               ?>
              </div>

            </div>
          </div>
      </div>
                      <?php
                     }

                    
                     
                      ?>
                    

<?php }} ?>







                <script src="jquery/3.4.1/jquery-3.4.1.js" type="text/javascript"></script>
                <script type="text/javascript" src="./js/jquery.dataTables.min.js"></script>
                <script type="text/javascript" src="./js/bootstrap.min.js"></script>
                <script src="./js/mdb.min.js" type="text/javascript"></script>
                <script src="./js/motivo.js" type="text/javascript"></script>
                <script src="./js/respuestas.js" type="text/javascript"></script>
    

</body>

<script type="text/javascript">
// var a = 1;
// var div = "";

// 	function ajax_body2(){
    
// var respuestas = new XMLHttpRequest();
// respuestas.onreadystatechange = function(){
// if (respuestas.readyState == 4 && respuestas.status == 200) {
//   if (a == 1) {

// div = respuestas.responseText;
// a = 2;

// //console.log(div);
// }

// if (div == respuestas.responseText) {

// } else {
//   location.reload();

// div = respuestas.responseText;
// }

// 	}
// }

// respuestas.open("GET", "update_respuestas.php");
// respuestas.send();


//   }

//   setInterval(function(){ajax_body2();}, 1000);



  

  function buscar() {

   
   

    var xhr_buscar = new XMLHttpRequest();
    xhr_buscar.open('POST', 'llenado_buscar_respuestas.php', true);
    xhr_buscar.setRequestHeader('Content-type', 'application/x-www-form-urlencoded');
    xhr_buscar.onreadystatechange = function() {
    if (this.readyState == 4 && this.status == 200) {
      location.reload();
    }
};
    var x = document.getElementById("buscar_input").value;
    console.log(x);
   

    xhr_buscar.send("texto_busqueda="+x);
    
    
  }

  function buscar_no() {

   
   

var xhr_buscar = new XMLHttpRequest();
xhr_buscar.open('POST', 'llenado_buscar_respuestas.php', true);
xhr_buscar.setRequestHeader('Content-type', 'application/x-www-form-urlencoded');
xhr_buscar.onreadystatechange = function() {
if (this.readyState == 4 && this.status == 200) {
  location.reload();
}
};
var x = "";


xhr_buscar.send("texto_busqueda="+ x);


}
</script>
</html>