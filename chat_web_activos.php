<?php

include("./user_status.php");
include './functions/testing.php';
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







include("./config.php");
echo $_SESSION['nombre_cliente_cl'];
$sEjecutivo = $_SESSION['nombre'];
$idagente = $_SESSION['idagente'];
$sAnexo = $_SESSION['anexo'];
$sFecha2 = date ("d-m-Y");



$table="outbound";

$id_random=date("Ymdhis").rand(1,1000000).rand(1,1000000);

write_log("ID RANDOM :".$id_random);

?>

	<script type="text/javascript" src="js/jquery.js "></script>
	<link href="./css/bootstrap.min.css" rel="stylesheet">
    <link href="./css/email_directorio.css" rel="stylesheet">
    <link href="css/dataTables/jquery.dataTables.min.css"  rel="stylesheet"  >
    <script src="./js/fontawesome-all.min.js"></script>
	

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
		width:30%;
		float:left;
		margin: 10px;
  }
  .contenido2{
		height:auto;
		width:70%;
		float:left;
		margin: 10px;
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
<script type="text/javascript">
	function ajax(){

// console.log("arriba");
var req = new XMLHttpRequest();
var chat = new XMLHttpRequest();
if (chat.readyState == 4 && chat.status == 200) {
	document.getElementById('chat').innerHTML = chat.responseText;
	if (a == 1) {
		// console.log("hola");
		div = chat.responseText;
		a = 2;
		scrollAbajo();
		//// // console.log(div);
	}

	if (div == chat.responseText) {
		
	} else {
		
		scrollAbajo();
		div = chat.responseText;
	}
	
	
	
	}

req.onreadystatechange = function(){
if (req.readyState == 4 && req.status == 200) {
	document.getElementById('users').innerHTML = req.responseText;

	}
}

var num_chat = new XMLHttpRequest();
num_chat.onreadystatechange = function(){
if (num_chat.readyState == 4 && num_chat.status == 200) {
	document.getElementById('chat_active_num').innerHTML = num_chat.responseText;

	}
}
var reqqq = new XMLHttpRequest();
reqqq.onreadystatechange = function(){
if (reqqq.readyState == 4 && reqqq.status == 200) {
	
	document.getElementById('notificaciones_count').innerHTML = reqqq.responseText;
	}
}

var reqqq_ = new XMLHttpRequest();
reqqq_.onreadystatechange = function(){
if (reqqq_.readyState == 4 && reqqq_.status == 200) {
	
	document.getElementById('chatt').innerHTML = reqqq_.responseText;
	}
}




// reqqq.open('GET', 'notificacion_count.php', true);
// reqqq.send();

num_chat.open('GET', 'chat_actives_num.php', true);
num_chat.send();


reqqq_.open('GET', 'chat_caja_mensajes.php', true);
reqqq_.send();

req.open('GET', 'chat_user_active.php', true);
req.send();





}
//linea que hace que se refreseque la pagina cada segundo
setInterval(function(){ajax();}, 1000);

		 

	</script>
<body>
	
	
  


<div class="contenedor">

	<div class="contenido1" style="background-color:white;">
	<div class="modal right fade" id="modaldetallee" tabindex="-1" role="dialog" aria-labelledby="myModalLabel1">
		<div class="modal-dialog" role="document">
			<div class="modal-content">

				<div class="modal-header">

				<h4><strong>&nbsp;&nbsp;INFORMACION DEL CLIENTE</strong>
					<button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
					
					</h4>
				</div>
				
				<div class="modal-body">
				<div align="center">
				<img ALIGN="CENTER" src="imagenes/cliente_verde_chat.png" alt="User Avatar"  width="100px"/>

</div>
<br>
				<table class="table">

  <tbody>
   
    <tr>
     
      <td><strong>RUT</strong></td>
	  <td>:</td>
      <td id="rutt"></td>
      
    </tr>
	<tr>
     
      <td><strong>Nombre</strong></td>
	  <td>:</td>
      <td id="nombre"></td>
      
    </tr>
	<tr>
     
      <td><strong>Direccion</strong></td>
	  <td>:</td>
      <td id="direccion"></td>
      
    </tr><tr>
     
	 <td><strong>Telefono</strong></td>
	 <td>:</td>
	 <td id="telefonoo"></td>
	 
   </tr>
   <tr>
     
      <td><strong>Correo</strong></td>
	  <td>:</td>
      <td id="correo_m"></td>
      
    </tr>
	<tr>
     
	 <td><strong>Empresa</strong></td>
	 <td>:</td>
	 <td id="empresa"></td>
	 
   </tr>
 
  </tbody>
</table>
				</div>

			</div><!-- modal-content -->
		</div><!-- modal-dialog -->
	</div><!-- modal -->

	<div class="modal fade" id="addcontacto" tabindex="-1" role="dialog" aria-labelledby="myModalLabel1">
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
                                <label for="nombres">RUT:</label><br>
                                <input type="text" name="rut2" id="rut2" size="60px">
                            </div>
                            <div class="form-group">
                                <label for="nombres">Nombres:</label><br>
                                <input type="text" name="nombres2"  id="nombres2" size="60px">
                            </div>
                            <div class="form-group">
                                <label for="correo">Correo:</label><br>
                                <input type="text"  name="correo2"  id="correo2" size="60px">
                            </div>
                            <div class="form-group">
                                <label for="correo">Empresa:</label><br>
                                <input type="text"  name="empresa2" id="empresa2" size="60px">
                            </div>
                            <div class="form-group">
                                <label for="telefono">Teléfono:</label><br>
                                <input type="text"   name="telefono2" id="telefono2" size="60px">
                            </div>
                            <div class="form-group">
                                <label for="direccion">Dirección:</label><br>
                                <input type="text"  name="direccion2" id="direccion2"  size="60px">
                            </div>

                        </form>
                    </div>
                </div>
				
            <br>
                <div id="errors_create"></div>
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-default" data-dismiss="modal">Cerrar</button>
            <button type="submit"  name="add_contact" id="saveCreateForm" class="btn" >Guardar Contacto</button>
         
        </div>
      </div>
    </div>
	</div>

	<div class="modal fade" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel" aria-hidden="true" id="atenciones1">
      <div class="modal-dialog" role="document">
        <div class="modal-content">
          <div class="modal-header">
            <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
            <h4 class="modal-title" id="myModalLabel1">Atenciones del Contacto</h4>
          </div>
          <div class="modal-body">

                <div class="row">
                    <div class="container">
					
                    </div>
                </div>
				
            <br>
                <div id="errors_create"></div>
          </div>
          <div class="modal-footer">
           
           
         
        </div>
      </div>
    </div>
	</div>

	<div class="modal fade" id="atenciones" tabindex="-1" role="dialog" aria-labelledby="myModalLabel"
  aria-hidden="true">

  <!-- Change class .modal-sm to change the size of the modal -->
  <div class="modal-dialog modal-lg" role="document">


    <div class="modal-content">
      <div class="modal-header">
        <h4 class="modal-title w-100" id="myModalLabel">Atenciones del Contacto</h4>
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
  <?php $consulta_modal_gestiones = "SELECT * FROM omega_report.gestiones WHERE nombre_cliente = '". $_SESSION['nombre_c'] ."'";
  $result_info1_gestiones = mysqli_query($link, $consulta_modal_gestiones);
   while($fila_cliente22 = mysqli_fetch_array($result_info1_gestiones)) : ?>
    <tr>
      <th scope="row"><?php echo $fila_cliente22['id'];?></th>
      <th scope="col"><?php echo $fila_cliente22['fecha'];?></th>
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




	<div class="panel panel-default chat">
	<div class="panel panel-default chat">
	<div id="chat_active_num"></div>
	<br>
	</div>
	
      <div style="background-color:white;" class="panel-heading">
      
      
      

      
	  <div class="panel-body">
      
	
	  <div  style="overflow-x:auto;  max-height: 350px;">
	  
	  <div id="users">

	  </div>
	  </div>
	
	</div>
      
	</div>
      
	
	</div>
	</div>
	
	<div class="contenido2" id="c2" style="background-color:white; display:none;">
	
	
      
  <div id="nombre_clientee" >


</div>
<div class="panel panel-default chat">
<div onscroll="scroll()" id="chatlog" style="overflow-x:auto; width:auto;  height:500px">
			
			
					
		<div id="chatt"></div>
		

	
	</div>
	
	
	
			
<!-- 			
			<div style="margin: 10px;" class="input-group mb-3">
					<textarea style="margin: 1px; font-family: Arial;  font-size: 14px; color:#939393;" maxlength="1000"  onkeypress="return checkearTecla(event)" id="textarea" onclick="mensajeestado()" value="message" class="form-control" name="mensaje" placeholder="Escribe algo"></textarea>
				<div class="input-group-append">
				
					<button style=" font-family: Arial; height:55px; font-size: 7px; color:#939393;" id="submit" class="btn btn-secondary" value="enviar" type="submit" onclick="insert()" name="enviar" ><img src="imagenes/send.png" width="30"></button>
				</div>
			</div> -->
		
			
	</div>
	
	
	</div>
	</div>
</div>
</div>
</div>

<div class="modal fade" id="cerrarchat" tabindex="-1" role="dialog" aria-labelledby="myModalLabel3">
      <div class="modal-dialog" role="document">
        <div class="modal-content">
          <div class="modal-header">
            <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
            <h4 class="modal-title" id="myModalLabel3">Terminar Conversación</h4>
          </div>
          <div class="modal-body">

                <div class="row">
                    <div class="col-xs-12">
                        ¿Desea terminar la conversación?
                        <input type="hidden" name="deleteMldId" id="deleteMldId" value="">
                    </div>

                </div>

          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-default" data-dismiss="modal">NO</button>
            <button type="submit" class="btn" onclick="finalizar_chat()">SI</button>
          </div>
        </div>
      </div>
    </div>

	<div class="modal fade" id="rechazarchat" tabindex="-1" role="dialog" aria-labelledby="myModalLabel3">
      <div class="modal-dialog" role="document">
        <div class="modal-content">
          <div class="modal-header">
            <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
            <h4 class="modal-title" id="myModalLabel3">Rechazar Conversación</h4>
          </div>
          <div class="modal-body">

                <div class="row">
                    <div class="col-xs-12">
                        ¿Desea rechazar la conversación?
                        <input type="hidden" name="deleteMldId" id="deleteMldId" value="">
                    </div>

                </div>

          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-default" data-dismiss="modal">NO</button>
            <button type="submit" class="btn" onclick="decline_chat()">SI</button>
          </div>
        </div>
      </div>
    </div>
<div class="modal fade" width="800" id="modaldetalle1" tabindex="-1" role="dialog" aria-labelledby="myModalLabel1">
      <div class="modal-dialog" role="document">
        <div class="modal-content">
          <div class="modal-header">
            <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
            <h4 style="text-align:center;" class="modal-title" id="myModalLabel1">Llamar Contacto</h4>
		
          <p>
		  <form action="guardarsalida_rut.php" method="post">
	  <table width="560"  border="0" align="left" cellpadding="0" cellspacing="0">
	 
	
	  <tr>
		<td>&nbsp;</td>
		<td colspan="4"><table width="100%" height="208" border="0" cellpadding="0" cellspacing="0">
		  <tr>
			<td height="23" colspan="3" bgcolor="<?php echo $fondo2;?>">&nbsp;</td>
		  </tr>
		  <tr>
			<td width="36%" height="33" valign="middle" bgcolor="<?php echo $fondo4;?>"><div align="right" class="Estilo31">Rut : </div></td>
			<td width="1%" valign="middle" bgcolor="<?php echo $fondo4;?>">&nbsp;</td>
			<td width="53%" valign="middle" bgcolor="<?php echo $fondo4;?>" class="Estilo33"><input disabled name="rut" id="rut11" type="text" class="Estilo33" size="20" maxlength="20" /></td>
		  </tr>
		  <tr>
			<td width="36%" height="33" valign="middle" bgcolor="<?php echo $fondo4;?>"><div align="right" class="Estilo31">Nombre : </div></td>
			<td width="1%" valign="middle" bgcolor="<?php echo $fondo4;?>">&nbsp;</td>
			<td width="53%" valign="middle" bgcolor="<?php echo $fondo4;?>" class="Estilo33"><input disabled name="nombre_cliente" id="nombre11" type="text" class="Estilo33" size="20" maxlength="20" />

			<input name="outtabla" type="hidden" value ="<?php echo $table; ?>" /> 
			<input name="id_random" id="id_random" type="hidden" value ="<?php echo $id_random; ?>" /></td>

		  </tr>
		  <tr>
			<td height="41" bgcolor="<?php echo $fondo4;?>" class="Estilo31"><div align="right">Numero de Telefono   : </div></td>
			<td bgcolor="<?php echo $fondo4;?>" class="Estilo31">&nbsp;</td>
			<td bgcolor="<?php echo $fondo4;?>">
			<table width="100%" border="0" cellpadding="0" cellspacing="0"><tr>
		
			<td width="60%"><input type="text" disabled value="" id="telefono11" size="20" maxlength="20" /></td>
			<td width="40%" valign="middle" bgcolor="<?php echo $fondo4;?>" class="Estilo33"><?php
				echo '<div  title="Marcar" style="cursor: pointer;" onclick="marcar($(\'#telefono\').val(),$(\'#rut\').val(),$(\'#nombre_cliente\').val())">';
				echo '<img src="./imagenes/telefono.png" width="30" height="30" border="0" />';
				echo '</div>';
			?></td>
		    </tr>
		    </table></td>
		    </tr>
		  <tr>
			<td height="41" bgcolor="<?php echo $fondo4;?>" class="Estilo31"><div align="right">Resultado del Discado    : </div></td>
			<td bgcolor="<?php echo $fondo4;?>" class="Estilo31">&nbsp;</td>
			<td bgcolor="<?php echo $fondo4;?>"><select style="margin-left:3px; width:185px;" name="discado" class="Estilo33" id="discado">
			  <option value="Contactado">Contactado</option>
			  <option value="No Contactado">No Contactado</option>
			  <option value="Venta Cerrada">Venta Cerrada</option>
			</select>
			</td>
		  </tr>		  
		  <tr>
			<td height="37" colspan="4" bgcolor="<?php echo $fondo2;?>"><div align="center">
			  <input name="Submit" type="submit" class="Estilo31" value="Guardar Registro" />
			</div></td>
		  </tr>
		</table></td>
	  </tr>
	  
	</table>
	</form>
                
            <br>
                <div id="errors_create"></div>
          
        	
				</div>
        </div>
      </div>

	

</body>


	<script>





function rellenar(nombre,uniqueid) {
	// // // console.log(nombre);
		var xhr = new XMLHttpRequest();
		xhr.open('POST', 'chat_rellenar_nombre.php', true);
		xhr.setRequestHeader('Content-type', 'application/x-www-form-urlencoded');
		// // // console.log(nombre);
		// // // console.log(uniqueid);
		document.getElementById("c2").style.display = "block";

		xhr.send("nombre="+ nombre+"&uniqueid=" + uniqueid);
		
		
	}
	function llamar(telefono){
		document.getElementById('telefono11').value = telefono;
		var nombremodal1 = document.getElementById("nombres_1").value;
		var rutmodal1 = document.getElementById("rut_1").value;

		document.getElementById('nombre11').value = nombremodal1;
		document.getElementById('rut11').value = rutmodal1;
if (telefono == null ) {
	$("#modaldetalle1").modal();

}else {


	$("#modaldetalle1").modal();
}
}
function cerrar_chat(){

	var codigo = document.getElementById("unique_").value;
// // // console.log(codigo);
	$("#cerrarchat").modal();
}
function rechazar_chat(){

	var codigo = document.getElementById("unique_").value;
// // console.log(codigo);
	$("#rechazarchat").modal();
}

function finalizar_chat() {
	
		var xhr = new XMLHttpRequest();
		xhr.open('POST', 'chat_finalizado.php', true);
		xhr.setRequestHeader('Content-type', 'application/x-www-form-urlencoded');

		var codigo = document.getElementById("unique_").value;

		xhr.send("codigo="+ codigo);
		$('#cerrarchat').modal('toggle');
		location.reload();
	
// console.log(codigo);
		
		
	}


	function decline_chat() {
	
	var xhr = new XMLHttpRequest();
	xhr.open('POST', 'chat_rechazar.php', true);
	xhr.setRequestHeader('Content-type', 'application/x-www-form-urlencoded');

	var codigo = document.getElementById("unique_").value;

	xhr.send("codigo="+ codigo);
	$('#rechazarchat').modal('toggle');
	location.reload();

// console.log(codigo);
	
	
}

function redactar(correo){
	var correo1 = document.getElementById("correo").value;
	if (correo1 == "" ) {
		window.open('email_outbound.php','Redactar Correo','toolbar=no,status=no,scrollbars=no,location=no,menubar=no,directories=no,width=800,height=600');
	}
	if (correo1 != null ) {
		// console.log(correo1);
		window.open('email_outbound.php?correo='+correo1+'','Redactar Correo','toolbar=no,status=no,scrollbars=no,location=no,menubar=no,directories=no,width=800,height=600');
	}
}

function redactar1(){
		window.open('email_outbound.php','Redactar Correo','toolbar=no,status=no,scrollbars=no,location=no,menubar=no,directories=no,width=800,height=600');
}
function abrirmodal() {
	var nombremodal = document.getElementById("nombremodal").value;
	// console.log(nombremodal);
	var rutmodal = document.getElementById("rutmodal").value;
	// console.log(rutmodal);
	var direccionmodal = document.getElementById("direccionmodal").value;
	// console.log(direccionmodal);
	var telefonomodal = document.getElementById("telefonomodal").value;
	// console.log(telefonomodal);
	var correomodal = document.getElementById("correomodal").value;
	// console.log(correomodal);
	var empresamodal = document.getElementById("empresamodal").value;
	// console.log(empresamodal);
	
    document.getElementById('rutt').innerHTML = rutmodal;
	document.getElementById('nombre').innerHTML = nombremodal;
	document.getElementById('direccion').innerHTML = direccionmodal;
	document.getElementById('telefonoo').innerHTML = telefonomodal;
	document.getElementById('correo_m').innerHTML = correomodal;
	document.getElementById('empresa').innerHTML = empresamodal;
}

function abrirmodall() {
	var nombremodal2 = document.getElementById("nombremodal2").value;
	var rutmodal2 = document.getElementById("rutmodal").value;
	if(nombremodal2 == "Desconocido") {
		var inputNombre = document.getElementById("nombres2");
    inputNombre.value = "";
	

	}else{
		var inputNombre = document.getElementById("nombres2");
        inputNombre.value = nombremodal2;
		var inputrut = document.getElementById("rut2");
    	inputrut.value = rutmodal2;
	}

	

}


// 
// if (isset($_POST['add_contact'])) {
			
			
// 				date_default_timezone_set("America/Santiago");
				
// 				$rut = utf8_decode($_POST['rut2']);
// 				$nombres = utf8_decode($_POST['nombres2']);
// 				$correo = utf8_decode($_POST['correo2']);
// 				$empresa = utf8_decode($_POST['empresa2']);
// 				$telefono = utf8_decode($_POST['telefono2']);
// 				$direccion = utf8_decode($_POST['direccion2']);
			
			
// 				$consulta1 = "INSERT INTO omega.contactos (rut, nombres, correo, empresa, telefono, idagente, direccion)  VALUES ('$rut', '$nombres', '$correo', '$empresa', '$telefono','$idagente', '$direccion')";
			

				
// 				mysqli_query($link, $consulta1); 
// 				mysqli_close($link);
				
				
		

// 		}

$("#saveCreateForm").click(function() {
            var rut = document.getElementById("rut2").value;
            var nombres = document.getElementById("nombres2").value;
            var correo =  document.getElementById("correo2").value;
            var empresa = document.getElementById("empresa2").value;
            var telefono = document.getElementById("telefono2").value;
            var direccion = document.getElementById("direccion2").value;
			var uniqueid = document.getElementById("unique_").value;
            var idagente = '<?php echo $idagente;  ?>';
        	// console.log(uniqueid);



            $.ajax({
                url: './ajax/ajax_chat_directorio.php',
                type: 'POST',
                dataType: 'html',
                data: {'rut': rut,'nombres': nombres, 'correo': correo, 'empresa': empresa, 'telefono': telefono, 'direccion': direccion, 'idagente': idagente, 'uniqueid': uniqueid},
                success: function(data){

                    if(data == 'Error1062'){
                         $('#errors_create').html('<p>El contacto ya existe en el directorio</p>');
						 // console.log("aca llegeeee1")
                    } else {
                        $('#errors_create').html(data);
						// console.log("aca llegeeee2")
                    }
                   if(data == 1){
					// console.log("aca llegeeee3")
					   $('#contactForm1')[0].reset();
                       $('#addcontacto').modal('toggle');
					   location.reload();
                   }
                },
                error: function(xhr,response2){
                    // console.log(response2);
                }
            });
			$('#addcontacto').modal('toggle');
	

			

        });

</script>




<script src="./js/jquery-3.3.1.min.js"></script>
	<script src="./js/dataTables/jquery.dataTables.min.js"></script>
	<script src="./js/bootstrap.min.js"></script>
	<!-- <script type="text/javascript" src="js/jquery-1.11.0.min.js"></script> -->
	<script type="text/javascript" src="js/jquery.dataTables.min.js"></script>
</html>