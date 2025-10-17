<?php


include './user_status.php';
include './functions/testing.php';
include './fuentes.php';
if(!isset($_SESSION))
{
session_start();
}



?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
    <?PHP header("Content-type: text/html; charset=UTF-8"); ?>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>AGENTE OMEGA</title>
       
<?php

$pagina='CHAT EN LINEA ' . date ("d-m-Y");
include './encabezado.php';
include './fuentes.php';


include("./config_sisma.php");
echo $_SESSION['nombre_cliente_cl'];
$sEjecutivo = $_SESSION['nombre'];
$idagente = $_SESSION['idagente'];
$sAnexo = $_SESSION['anexo'];
$sFecha2 = date ("d-m-Y");



$table="outbound";

$id_random=date("Ymdhis").rand(1,1000000).rand(1,1000000);

write_log("ID RANDOM :".$id_random);

?>

	  <link href="./css/bootstrap.min.css" rel="stylesheet">
      <link href="./css/email_inb.css?v=<?PHP echo $version;?>" rel="stylesheet">
      <link href="./css/font-awesome.min.css" rel="stylesheet">
   	  <script src="./tinymce/tinymce.min.js"></script>
	

</head>
<style>
 .badge1 {
            position:relative;	
        }
        .badge1[data-badge]:after {
            content:attr(data-badge);
            position:absolute;
            top:-30px;
            right:-3px;
            font-size:.9em;
            background:#f76816;
            color:white;
            width:25px;height:25px;
            text-align:center;
            line-height:24px;
            border-radius:50%;
            box-shadow:0 0 1px #333;
        }
 
 div{
		border-radius: 5px;
	}
	.contenedor{
		
		width:100%;
		height:100px;
    display:flex;
    justify-content: space-between;
	}

  .contenido1{
		height:auto;
		width:35%;
		float:left;
		
		border-right: 2px solid #D8D9DD; 
		border-left: 2px solid #D8D9DD;
		border-bottom: 2px solid #D8D9DD; 
		border-radius: 0px 0px 0px 0px;
		height:520px;
  }
  .contenido2{
		height:auto;
		width:35%;
		float:left;
		
		border-left: 2px solid #D8D9DD;
		border-bottom: 2px solid #D8D9DD; 
		border-radius: 0px 0px 0px 0px;
		height:520px;
	}

	.contenido3{
		height:auto;
		width:30%;
		float:left;
		border-right: 2px solid #D8D9DD; 
		border-left: 2px solid #D8D9DD;
		border-bottom: 2px solid #D8D9DD; 
		border-radius: 0px 0px 0px 0px;
		height:520px;
	}
	
	.modal.left .modal-dialog,
	.modal.right .modal-dialog {
		position: fixed;
		margin: auto;
		width: 320px;
		height: 100%;
		-webkit-transform: translate3d(0%, 0, 0);
		    -ms-transform: translate3d(0%, 0, 0);
		     -o-transform: translate3d(0%, 0, 0);
		        transform: translate3d(0%, 0, 0);
	}

	.modal.left .modal-content,
	.modal.right .modal-content {
		height: 100%;
		overflow-y: auto;
	}
	
	.modal.left .modal-body,
	.modal.right .modal-body {
		padding: 15px 15px 80px;
	}

/*Left*/
	.modal.left.fade .modal-dialog{
		left: -320px;
		-webkit-transition: opacity 0.3s linear, left 0.3s ease-out;
		   -moz-transition: opacity 0.3s linear, left 0.3s ease-out;
		     -o-transition: opacity 0.3s linear, left 0.3s ease-out;
		        transition: opacity 0.3s linear, left 0.3s ease-out;
	}
	
	.modal.left.fade.in .modal-dialog{
		left: 0;
	}
        
/*Right*/
	.modal.right.fade .modal-dialog {
		right: -320px;
		-webkit-transition: opacity 0.3s linear, right 0.3s ease-out;
		   -moz-transition: opacity 0.3s linear, right 0.3s ease-out;
		     -o-transition: opacity 0.3s linear, right 0.3s ease-out;
		        transition: opacity 0.3s linear, right 0.3s ease-out;
	}
	
	.modal.right.fade.in .modal-dialog {
		right: 0;
	}

/* ----- MODAL STYLE ----- */
	.modal-content {
		border-radius: 0;
		border: none;
	}

	.modal-header {
		border-bottom-color: #EEEEEE;
		background-color: #FAFAFA;
	}

/* ----- v CAN BE DELETED v ----- */





</style>

<body>
	
	
  


<div class="contenedor">
<div class="contenido1" style="background-color:white;">
<h5 align="center" class="Estilo15" >DETALLE
</h5><p>
        <div class="container-fluid">
          <div class="row">
            <!-- left Side -->
            <div class="col-xs-12 ">
              <ul class="nav nav-tabs">
                <li class="active">
                  <a href="#inbox" data-toggle="tab">
                    <strong>ACTIVOS</strong>
                  </a>
                </li>
                <li >
                  <a href="#pendientes" data-toggle="tab">
                     PENDIENTES
                  </a>
                </li>
              
            
              </ul>
              <!-- Tab panes -->
              <div class="tab-content">
                <div class="tab-pane fade in active" id="inbox">
                  <div class="list-group">
	  

	<table class="table">
	

	<tbody>
	
	

	  <?php $consulta_activos = "SELECT * FROM omega_report.activos ";
  $result_activos = mysqli_query($link, $consulta_activos);
  
   while($fila_activos = mysqli_fetch_array($result_activos)) : 
   
	$consulta_datos = "SELECT * FROM omega_report.contactos  WHERE rut = '". $fila_activos['rut'] ."'";
	$result_datos = mysqli_query($link, $consulta_datos);
	$fila_datos = mysqli_fetch_array($result_datos);
 ?>

   
     <tr>
		<td> <a href="#" onclick="usuario_click('<?php echo $fila_datos['rut'];?>','<?php echo $fila_datos['nombres']; ?>',<?php echo $fila_datos['telefono']; ?>,'<?php echo $fila_datos['correo']; ?>','<?php echo $fila_datos['empresa']; ?>','<?php echo $fila_datos['direccion']; ?>')">
			  <img style="float:left; margin-top: 12px;" src="imagenes/llamado_detalle.png" alt="User Avatar"  width="40px"/>					 
			  <h5 class="Estilo3" style="float:right;"><strong>	<span style="float:left;" class="glyphicon glyphicon-calendar" aria-hidden="true"></span>&nbsp;<?php echo $fila_activos['fecha'] . " 	"; ?></strong></h5>
			  <h5 class="Estilo3" style="float:right;"><strong>	<span style="float:left;" class="glyphicon glyphicon-time" aria-hidden="true"></span>&nbsp;<?php echo $fila_activos['hora'] . " |"; ?>&nbsp;</strong></h5>
			  <h5 class="Estilo3" style="float:left; margin-left: 10px;"><strong><?php echo $fila_activos['nombre'];?></strong></h5>
			  <br><br><h5 class="Estilo33" style="background-color: #EB8218; margin-top:-5px; float:right; margin-left: 10px;"><strong>&nbsp;<?php echo "COLA: " . $fila_activos['cola'] . " | SITIO: " . $fila_activos['sitio']; ?>&nbsp;</strong></h5>

			  </a>
		</td>

	</tr>
	<?php endwhile; ?>

	


	  
	
	
	
	</tbody>
	</table>


                
                    <div id="paginationEncola"></div>
                  </div>
				</div>
				




                <div class="tab-pane fade in" id="pendientes">
                  <div class="list-group">
                    <div class="list-group">
                     asdads
                      <div id="paginationPendientes"></div>
                    </div>
                  </div>
                </div>
                <!-- Mensajes en estado RESPONDIENDO -->
                
              </div>
            </div>
            <!-- Right Side -->
            
          </div>
        </div>
     
        




	</div>

	
<div class="contenido2"  id="contenedor_2" style="display:none;">
<h5 align="center" class="Estilo15" >CONTACTAR
</h5><p>


					 
					  <br>	
					  
					  <img style="float:left; margin-top: 12px;" src="imagenes/llamado_detalle.png" alt="User Avatar"  width="60px"/>					 
				
					  <h5 class="Estilo15" style="float:left; margin-left: 20px;"><strong id="nombre_contacto"></strong></h5><br>
					  <h5 class="Estilo15" style="display:none;"><strong id="rut_contacto"></strong></h5>

					  <?php 
					  $email_out = $_SESSION["email_out"];
					  
					 if ($email_out == 1) {
				 
					 ?>
					  
					  <a href="#" onclick="correo_modal()"><img id="correo_verde" style='float:right;  margin-left: 5px; margin-right: 30px;' src='imagenes/correo_contacto_activo_chat.png' alt='User Avatar' class='img-circle' width='50px'/></a> 
					  <a href="#" onclick="javascript:window.open('email_outbound.php','Redactar Correo','toolbar=no,status=no,scrollbars=no,location=no,menubar=no,directories=no,width=800,height=600');">
<img id="correo_gris" style='float:right;  margin-left: 5px; margin-right: 30px;' src='imagenes/correo_contacto_inactivo_chat.png' alt='User Avatar' class='img-circle' width='50px'/>
</a>
					  
					  <?php 
					 }
					 ?>

<?php 
					  $voz_out = $_SESSION["voz_out"];
					  if ($voz_out == 1) {
						
					 ?> 
					<a href="#"  onclick="modal_detalle2()" ><img id="llamar_verde" style='margin-left: 10px; float:right; ' src='imagenes/llamarcontacto_activo_chat.png' alt='User Avatar' class='img-circle' width='50px'/></a>
					<a href="#"  data-toggle='modal' data-target='#modaldetalle1' ><img id="llamar_gris" style='margin-left: 10px; float:right; ' src='imagenes/llamarcontacto_inactivo_chat.png' alt='User Avatar' class='img-circle' width='50px'/></a>

					<?php 
					 }
					 ?>
					  <br><h5 class="Estilo15" style="float:left; margin-left: 11px;" >&nbsp;&nbsp;<strong id="telefono_contacto"></strong>
					
					  
					  </h5>
				
				



                

	</div>

	<div id="contenedor_3" class="contenido3" style="display:none; border-right: 1px solid #C00;">
	
	<h5 align="center" class="Estilo15" >INFORMACIÓN
</h5><p>
	<div class="container-fluid">
          <div class="row">
            <!-- left Side -->
            <div class="col-xs-12 ">
              <ul class="nav nav-tabs">
                <li class="active">
                  <a href="#info" id="info_" data-toggle="tab">
				  <img src='imagenes/agente.png' alt='User Avatar' class='img-circle' width='40px'/>
                  </a>
                </li>
                <li >
                  <a href="#gestiones" onclick="gestion()" data-toggle="tab">
				  <img src='imagenes/detalle.png' alt='User Avatar' class='img-circle' width='40px'/></a>

                
                </li>
				<li >
                  <a href="#motivo" data-toggle="tab">
				  <img src='imagenes/motivo_ok.png' alt='User Avatar' class='img-circle' width='40px'/> 

                  </a>
                </li>
              
            
              </ul>
	<p>

	
					<div class="tab-content">
                <div class="tab-pane fade in active" id="info">
                  <div class="list-group">
					<h5 align="center" class="Estilo15" >INFORMACIÓN CLIENTE
</h5><p>
	

<table class="table">


<tbody>

<tr>

<td><strong class="Estilo15">RUT</strong></td>
<td>:</td>
<td class="Estilo155" id="rut_detalle"></td>

</tr>


<tr>

<td><strong class="Estilo15">NOMBRE</strong></td>
<td>:</td>
<td class="Estilo155" id="nombre_detalle"></td>

</tr>
<tr>

<td><strong class="Estilo15">DIRECCIÓN</strong></td>
<td>:</td>
<td class="Estilo155" id="direccion_detalle"></td>

</tr><tr>

<td><strong class="Estilo15">TELÉFONO</strong></td>
<td>:</td>
<td class="Estilo155" id="telefono_detalle"></td>

</tr>
<tr>

<td><strong class="Estilo15">CORREO</strong></td>
<td>:</td>
<td class="Estilo155" id="correo_detalle"></td>

</tr>
<tr>

<td><strong class="Estilo15">EMPRESA</strong></td>
<td>:</td>
<td class="Estilo155" id="empresa_detalle"></td>

</tr>



</tbody>
</table>


                    
                   
<div id="paginationEncola"></div>
                  </div>
				</div>


				<div class="tab-pane fade in" id="gestiones">
                  <div class="list-group">
                    <div class="list-group">
					<h5 align="center" class="Estilo15" >ULTIMAS 5 ATENCIONES
</h5><p>



<table class="table">

<tbody id="llenadotabla">


 
</tbody>

</table>
                      
                    </div>
                  </div>
                </div>
				


				<div class="tab-pane fade in" id="motivo">
                  <div class="list-group">
                    <div class="list-group">
					<h5 align="center" class="Estilo15" >MOTIVO Y SUBMOTIVO
</h5><p>
                      
                    </div>
                  </div>
				  </div>


</div>
</div>


<div class="modal fade"  width="600px" id="modaldetalle1" tabindex="-1" role="dialog" aria-labelledby="myModalLabel1">
 
		<div class="modal-dialog" role="document">
  			<div class="modal-content">
				<div class="modal-header">
					<button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>

						<h5 style="text-align: center;"  class="Estilo8" id="myModalLabel2"><strong>LLAMAR CONTACTO</strong></h5>
	  
						<p>
				</div>
  
			<iframe height="220"  align = "middle" width="600px"  src="llamadosalida_rut_enc.php?rut=<?php echo $fila_modal['rut'];?>&nombre=<?php echo $fila_modal['nombres'];?>&telefono=<?php echo $fila_modal['telefono'];?>&url=<?php echo $enlace_actual . "&nombre=" . $fila_modal['nombres'];?>"></iframe>

		  
	  		<br>
		 	<div id="errors_create"></div>
	
	  
		  	</div>
  		</div>
	</div>

	<div class="modal fade"  width="600px" id="modaldetalle2" tabindex="-1" role="dialog" aria-labelledby="myModalLabel1">
 
		<div class="modal-dialog" role="document">
  			<div class="modal-content">
				<div class="modal-header">
					<button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>

						<h5 style="text-align: center;"  class="Estilo8" id="myModalLabel2"><strong>LLAMAR CONTACTO</strong></h5>
	  
						<p>
				</div>
  
			<iframe height="220" id="iframe_1"  align = "middle" width="600px"  src="llamadosalida_rut_enc2.php"></iframe>

		  
	  		<br>
		 	<div id="errors_create"></div>
	
	  
		  	</div>
  		</div>
	</div>

	<div class="modal fade" id="atenciones" tabindex="-1" role="dialog" aria-labelledby="myModalLabel"
  aria-hidden="true">

  <!-- Change class .modal-sm to change the size of the modal -->
  <div class="modal-dialog modal-lg" role="document">


    <div class="modal-content">
      <div class="modal-header">
	  <h5 style="margin-left: 280px;" class="modal-title" id="myModalLabel2">Atenciones del Contacto</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">
	  <table class="table table-hover">
  <thead>
    <tr>
      <th scope="col">#</th>
      <th scope="col">FECHA</th>
      <th scope="col">EJECUTIVO</th>
      <th scope="col">TIPO</th>
	  <th scope="col">MOTIVO</th>
	  <th scope="col">SUBMOTIVO</th>
	  <th scope="col">COLA</th>
	  <th scope="col">RUT</th>
	  <th scope="col">NOMBRE</th>

    </tr>
  </thead>
  <tbody>
  <?php $consulta_modal_gestiones = "SELECT * FROM omega_report.gestiones WHERE nombre_cliente = '". $_SESSION['nombre1'] ."'";
  $result_info1_gestiones = mysqli_query($link, $consulta_modal_gestiones);
   while($fila_cliente22 = mysqli_fetch_array($result_info1_gestiones)) : ?>
    <tr>
      <th ><?php echo $fila_cliente22['id'];?></th>
      <th ><?php echo $fila_cliente22['fecha'];?></th>
      <th scope="col"><?php echo $fila_cliente22['ejecutivo'];?></th>
      <th scope="col"><?php echo $fila_cliente22['tipo'];?></th>
	  <th scope="col"><?php echo $fila_cliente22['motivo'];?></th>
	  <th scope="col"><?php echo $fila_cliente22['submotivo'];?></th>
	  <th scope="col"><?php echo $fila_cliente22['cola'];?></th>
	  <th scope="col"><?php echo $fila_cliente22['id_cliente'];?></th>
	  <th scope="col"><?php echo $fila_cliente22['nombre_cliente'];?></th>
    </tr>
	<?php endwhile; ?>
  </tbody>
</table>
      </div>
      <div class="modal-footer">
	  <button type="button" class="btn btn-default" data-dismiss="modal">Cerrar</button>
      </div>
    </div>
  </div>
</div>

	

</body>
<script>
var rut_;
function gestion() {


 
  var xmlhttp=new XMLHttpRequest();
  xmlhttp.onreadystatechange=function() {
    if (this.readyState==4 && this.status==200) {
      document.getElementById("llenadotabla").innerHTML=this.responseText;
    }
  }
  xmlhttp.open("GET","getgestion.php?rut="+rut_,true);
  xmlhttp.send();

	
}



function usuario_click(rut,nombre,telefono,correo,direccion,empresa) {

	document.getElementById("info_").click();
		rut_ = rut;

	
	document.getElementById("contenedor_2").style.display = "block";
	document.getElementById("contenedor_3").style.display = "block";

	document.getElementById("nombre_contacto").innerHTML = nombre;
 document.getElementById("nombre_detalle").innerHTML = nombre;
 document.getElementById("rut_detalle").innerHTML = rut;
 document.getElementById("telefono_detalle").innerHTML = telefono;
 document.getElementById("correo_detalle").innerHTML = correo;
 document.getElementById("direccion_detalle").innerHTML = direccion;
 document.getElementById("empresa_detalle").innerHTML = empresa;
 

 if (telefono == "0") {
	document.getElementById("telefono_contacto").innerHTML = "Sin registro del telefono";
	document.getElementById("llamar_verde").style.display = "none";
	document.getElementById("llamar_gris").style.display = "block";
	 
 }else{
	document.getElementById("telefono_contacto").innerHTML = telefono;
	document.getElementById("llamar_verde").style.display = "block";
	document.getElementById("llamar_gris").style.display = "none";
 }

 if (correo == "") {
	
	document.getElementById("correo_gris").style.display = "block";
	document.getElementById("correo_verde").style.display = "none";
 }else{
	correo_global = correo;
	document.getElementById("correo_verde").style.display = "block";
	document.getElementById("correo_gris").style.display = "none";


 }

 document.getElementById("iframe_1").src="llamadosalida_rut_enc2.php?rut="+rut+"&nombres="+nombre+"&telefono="+telefono;
	
}

function modal_detalle2(rut) {

	
		
		$('#modaldetalle2').modal('show');

	
}

function correo_modal() {


	window.open('email_outbound.php?correo='+correo_global,'Redactar Correo','toolbar=no,status=no,scrollbars=no,location=no,menubar=no,directories=no,width=800,height=600');
}


</script>



<script src="./js/jquery-3.3.1.min.js"></script>
<script src="./js/bootstrap.min.js"></script>
<script src="./js/functions_email_inb.js?v=<?PHP echo $version;?>"></script>
<script>

</html>






<?php
date_default_timezone_set('Europe/Madrid');
setlocale(LC_TIME, "spanish");
header('Content-Type: text/html; charset=UTF-8');
if (session_status() == PHP_SESSION_NONE) {
	session_start();
	}

	include "config.php";
	function formatearFecha($fecha){
		return date('g:i a', strtotime($fecha));
	}
	
	
	
	$scroll = false;
	$cliente = "";
	$id_secuencia = "";
	$id_secuencia2 = "";
	$tipo_agente = 0;
	$div = 0;
	$finagentestatus1 = 0;
	$finagentestatus = 0;
	///consultamos a la base
	
	$consulta_cliente = "SELECT * FROM omega_report.whatsapp WHERE uniqueid = '56963515150_2020-07-20_23:06:20'   ORDER BY id desc limit 1";
	$result_cliente = mysqli_query($link, $consulta_cliente);
	$fila_cliente = mysqli_fetch_array($result_cliente);


	
	$consulta = "SELECT * FROM omega_report.ws_message WHERE uniqueid = '56963515150_2020-07-20_23:06:20'  ORDER BY id ASC";
	$result = mysqli_query($link, $consulta);
	

	

	
	

	while($fila = mysqli_fetch_array($result)) :
	

		if ($fila['formato'] == "text") {
			?>
			<br>
			
			<div align="left" class="card-text" style="">&nbsp;&nbsp;&nbsp;&nbsp;<?php echo utf8_encode($fila['mensaje']) .  "&nbsp; "; ?> 	
				</div>

			<?php
		}else{
		
		
			?>
			<br>
			
		
			<img style="" src="<?php echo utf8_encode($fila['mensaje2'])?>"   width="100px"/>	

		
			  
			<?php

			if ($fila['mensaje'] != "") {?>
				<div align="left" class="card-text" style="">&nbsp;&nbsp;&nbsp;&nbsp;<?php echo utf8_encode($fila['mensaje']) .  "&nbsp; "; ?> 	
			</div>
<?php
			}
			
			?>
			<?php
		}
	
		?>

	
	
	
		
	 <?php
	
	endwhile;

	 ?>
	 	


