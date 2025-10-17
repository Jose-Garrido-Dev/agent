<?php 
  
  include("./config_sisma.php");

  $sNRut  = $_REQUEST['v_rut'];
  
  if ($sNRut == "")
  { /*faltan datos para validar trabajador*/
	$direccion='Location:./buscacliente.php?mensaje=1';
    header($direccion); 
	exit();   
  }
  else
  { 
      $stexto = "select * from clientes where rut='".$sNRut."'";  
	  
      $result = mysqli_query($link, $stexto); 	  
	  $items = mysqli_num_rows($result);
      if ($items>0)	  
	  {
	      /* Rut registrado*/ 
		  /*$direccion='http:/crm/inbound.php?v_rut='.$sNRut;
		  echo '<script>window.open("'.$direccion.'");</script>';*/
	      $direccion='Location:./inbound.php?v_rut='.$sNRut;
		  header($direccion); 
	      exit(); 
	  }
	  else
	  {  
	     /* Rut no registrado en la BD */
 		   $direccion='http:/crm/crearcliente.php?v_rut='.$sNRut;		   
           echo '<script>window.open("'.$direccion.'");</script>';
	  }	 
  }
?>