<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<?PHP header("Content-type: text/html; charset=ISO-8859-1"); ?>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" />
<title>AGENTE OMEGA</title>
       
<?php
include("./user_status.php");
include './functions/testing.php';

$pagina='CHAT EN LINEA ' . date ("d-m-Y");
include("./encabezado.php");
include("./fuentes.php");
$sEjecutivo = $_SESSION['nombre'];
$idagente = $_SESSION['idagente'];
$sAnexo = $_SESSION['anexo'];
$sFecha2 = date ("d-m-Y");

$table="outbound";

$id_random=date("Ymdhis").rand(1,1000000).rand(1,1000000);

write_log("ID RANDOM :".$id_random);
?>
<style type="text/css">
<!--
textarea { 
resize: none; 
}
a:link {
	text-decoration: none;
}
a:visited {
	text-decoration: none;
}
a:hover {
	text-decoration: none;
}
a:active {
	text-decoration: none;
}
.Estilo30 {
	font-family: Arial;
	font-size: 16px;
	color: #DD8500;
	font-style: italic;
	font-weight: bold;
}
.Estilo31 {
	font-family: Arial;
	font-size: 12px;
	font-weight: bold;
	color: #666666;
}
.Estilo33 {	font-family: Arial;
	font-size: 12px;
	color: #666666;
}
-->
</style>

        



<link href="./css/bootstrap.min.css" rel="stylesheet">
   
  
    


</head>
<?PHP
include("./config_sisma.php");
$nombreagente= strtoupper($_SESSION['nombre']);
$idagente=$_SESSION['idagente'];

mysql_free_result($result);  
$sFecha2 = date ("d-m-Y");
            // Tipo de detalle a mostrar
          $tipodetalle  = $_REQUEST['detalle'];
          switch ($tipodetalle)
          {
            case 'chat_activo':
                $enunciado='CHAT ACTIVO';
                break;
            case 'chat_finalizado':
                $enunciado='CHAT FINALIZADO';
                break;
         }

         if(!empty($enunciado))
         {
             $pagina=$enunciado.' '.$sFecha2;
         }

          $sEjecutivo = $_SESSION['nombre'];
          $idagente = $_SESSION['idagente'];
          $sAnexo = $_SESSION['anexo'];
          $sitio=$_SESSION['site'];
          write_log($idagente);
?>
<style type="text/css">
 
div{
		border-radius: 5px;
	}
	.contenedor{
		background-color:#CCC;
		width:100%;
		height:100px;
    display:flex;
    justify-content: space-between;
	}
	.contenido{
		height:80px;
		width:20%;
		float:left;
		margin: 10px;
  }
  .contenido1{
		height:80px;
		width:30%;
		float:left;
		margin: 10px;
  }
  .contenido2{
		height:80px;
		width:50%;
		float:left;
		margin: 10px;
	}

 </style>
 </head>
 <body>

 <div class="container">
                    <div class="row">
                        <div class="col-xs-12 text-center Estilo4"><a href="#" data-toggle="modal" data-target="#crearContactoModal"><img src="imagenes/new.png" width="25" height="25" border="0" alt=""></a> CREAR CONTACTO</div>
                    </div>
                </div>


				<div class="modal fade" id="crearContactoModal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel1">
      <div class="modal-dialog" role="document">
        <div class="modal-content">
          <div class="modal-header">
            <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
            <h4 class="modal-title" id="myModalLabel1">Crear Contacto</h4>
          </div>
          <div class="modal-body">

                <div class="row">
                    <div class="col-xs-6">
                        <form id="contactForm1">
                            <div class="form-group">
                                <label for="nombres">Nombres:</label><br>
                                <input type="text" name="nombres" id="nombres" size="60px">
                            </div>
                            <div class="form-group">
                                <label for="apellidos">Apellidos:</label><br>
                                <input type="text"  name="apellidos" id="apellidos" size="60px">
                            </div>
                            <div class="form-group">
                                <label for="correo">Correo:</label><br>
                                <input type="text"  name="correo" id="correo" size="60px">
                            </div>
                            <div class="form-group">
                                <label for="correo">Empresa:</label><br>
                                <input type="text"  name="empresa" id="empresa" size="60px">
                            </div>
                            <div class="form-group">
                                <label for="telefono">Teléfono:</label><br>
                                <input type="text"  name="telefono" id="telefono" size="60px">
                            </div>

                        </form>
                    </div>
                </div>
            <br>
                <div id="errors_create"></div>
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-default" data-dismiss="modal">Cerrar</button>
            <button type="submit" class="btn" id="saveCreateForm">Guardar Contacto</button>
          </div>
        </div>
      </div>
    </div>
  
 </body>
 <script src="./js/jquery-3.3.1.min.js"></script>
	
	<script src="./js/bootstrap.min.js"></script>
	</html>
<?PHP
mysql_close($link);   
?>