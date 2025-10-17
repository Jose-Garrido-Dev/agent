<?php

$nombre=$_SESSION["nombre"];
$anexo=$_SESSION['anexo'];
$sitio=$_SESSION['site'];
$voz_inb = $_SESSION['voz_inb'];
$voz_out = $_SESSION['voz_out'];
$email_inb = $_SESSION['email_inb'];
$email_out = $_SESSION['email_out'];
$chat_inb = $_SESSION['chat_inb'];
$pres_inb = $_SESSION['pres_inb'];


$headerphp=headers_list();
$esutf=0;

foreach ($headerphp as $x_pos => $x_valor) {
	if (strpos($x_valor,'charset=UTF-8')) {
		$esutf=1;
	}
}

if ($esutf==1) {
	$nombre=utf8_encode($nombre);
}
include './config_sisma.php';

/**************************************************************************************************/
mysqli_select_db($db_report, $link);

?>
<meta http-equiv="Content-type" content="text/html; charset=utf-8" />
<style type="text/css">


body {
	margin-left: 0px;
	margin-top: 0px;
	margin-right: 0px;
	margin-bottom: 0px;
}
.degradado3{
/* Permalink - use to edit and share this gradient: http://colorzilla.com/gradient-editor/#e5e5e5+-1,e5e5e5+0,f9f9f9+28,f1f1f1+52,f1f1f1+65,f1f1f1+70,d1d1d1+100,ffffff+100 */
background: rgb(229,229,229); /* Old browsers */
background: -moz-linear-gradient(top,  rgba(229,229,229,1) -1%, rgba(229,229,229,1) 0%, rgba(249,249,249,1) 28%, rgba(241,241,241,1) 52%, rgba(241,241,241,1) 65%, rgba(241,241,241,1) 70%, rgba(209,209,209,1) 100%, rgba(255,255,255,1) 100%); /* FF3.6-15 */
background: -webkit-linear-gradient(top,  rgba(229,229,229,1) -1%,rgba(229,229,229,1) 0%,rgba(249,249,249,1) 28%,rgba(241,241,241,1) 52%,rgba(241,241,241,1) 65%,rgba(241,241,241,1) 70%,rgba(209,209,209,1) 100%,rgba(255,255,255,1) 100%); /* Chrome10-25,Safari5.1-6 */
background: linear-gradient(to bottom,  rgba(229,229,229,1) -1%,rgba(229,229,229,1) 0%,rgba(249,249,249,1) 28%,rgba(241,241,241,1) 52%,rgba(241,241,241,1) 65%,rgba(241,241,241,1) 70%,rgba(209,209,209,1) 100%,rgba(255,255,255,1) 100%); /* W3C, IE10+, FF16+, Chrome26+, Opera12+, Safari7+ */
filter: progid:DXImageTransform.Microsoft.gradient( startColorstr='#e5e5e5', endColorstr='#ffffff',GradientType=0 ); /* IE6-9 */
}
.degradado4{
/* Permalink - use to edit and share this gradient: http://colorzilla.com/gradient-editor/#ffffff+0,f1f1f1+57,f1f1f1+57,f1f1f1+57,e1e1e1+59,f6f6f6+100 */
background: rgb(255,255,255); /* Old browsers */
background: -moz-linear-gradient(-45deg,  rgba(255,255,255,1) 0%, rgba(241,241,241,1) 57%, rgba(241,241,241,1) 57%, rgba(241,241,241,1) 57%, rgba(225,225,225,1) 59%, rgba(246,246,246,1) 100%); /* FF3.6-15 */
background: -webkit-linear-gradient(-45deg,  rgba(255,255,255,1) 0%,rgba(241,241,241,1) 57%,rgba(241,241,241,1) 57%,rgba(241,241,241,1) 57%,rgba(225,225,225,1) 59%,rgba(246,246,246,1) 100%); /* Chrome10-25,Safari5.1-6 */
background: linear-gradient(135deg,  rgba(255,255,255,1) 0%,rgba(241,241,241,1) 57%,rgba(241,241,241,1) 57%,rgba(241,241,241,1) 57%,rgba(225,225,225,1) 59%,rgba(246,246,246,1) 100%); /* W3C, IE10+, FF16+, Chrome26+, Opera12+, Safari7+ */
filter: progid:DXImageTransform.Microsoft.gradient( startColorstr='#ffffff', endColorstr='#f6f6f6',GradientType=1 ); /* IE6-9 fallback on horizontal gradient */
}

.icon-menu-left{
	height:65px;
	weight:65px;
}

.icon-menu-right{
	height:65px;
	weight:65px;
}
.menu-margin-left {
	margin-left: 20px;
}
.menu-margin-left {
	margin-right: 20px;
}
.menu-separator {
	margin-left: 34px;

}
</style>

<?php
include './fuentes.php';
?>

<script type="text/javascript" src="js/jquery.js "></script>
<link href="./css/bootstrap.min.css" rel="stylesheet">
    <link href="./css/email_directorio.css" rel="stylesheet">
    <link href="css/dataTables/jquery.dataTables.min.css"  rel="stylesheet"  >
    <script src="./js/fontawesome-all.min.js"></script>
	
<?PHP
include("./config_sisma.php");
$nombreagente= strtoupper($_SESSION['nombre']);
$idagente=$_SESSION['idagente'];

mysqli_free_result($result);   
?>
<script>
$(document).ready(function(){

$('#modalStatus').on('hidden.bs.modal', function(){
	$('#select_status').empty();


});

$('#modalStatus').on('show.bs.modal', function(){
	var option = `  <option value="0"><?php echo "Disponible"   ?></option>
  <option value="1"><?php echo "Reunión"   ?></option>
  <option value="2"><?php echo "Capacitación"   ?></option>
  <option value="3"><?php echo "Baño"   ?></option>`;
  $('#select_status').empty();
	$('#select_status').append(option);

});



jQuery(function($){
	$.datepicker.regional['es'] = {
		closeText: 'Cerrar',
		prevText: '&#x3C;Ant',
		nextText: 'Sig&#x3E;',
		currentText: 'Hoy',
		monthNames: ['Enero','Febrero','Marzo','Abril','Mayo','Junio',
		'Julio','Agosto','Septiembre','Octubre','Noviembre','Diciembre'],
		monthNamesShort: ['Ene','Feb','Mar','Abr','May','Jun',
		'Jul','Ago','Sep','Oct','Nov','Dic'],
		dayNames: ['Domingo','Lunes','Martes','Miércoles','Jueves','Viernes','S&aacute;bado'],
		dayNamesShort: ['Dom','Lun','Mar','Mi&eacute;','Juv','Vie','S&aacute;b'],
		dayNamesMin: ['Do','Lu','Ma','Mi','Ju','Vi','S&aacute;'],
		weekHeader: 'Sm',
		dateFormat: 'dd/mm/yy',
		firstDay: 1,
		isRTL: false,
		showMonthAfterYear: false,
		yearSuffix: ''};
	$.datepicker.setDefaults($.datepicker.regional['es']);
});


});

</script>
<script>
jQuery(document).ready(function($) {

    var value_email = $('#value_email').val();
    var title = "OMEGA EMAIL";

	
var permission = Notification.permission;

    function notifyMe(title, options) {
        // Check if the browser supports notifications
        if (!("Notification" in window)) {
            console.log("This browser does not support desktop notification");
        }
        if (Notification.permission !== "granted") {
			Notification.requestPermission();
			console.log("Notifications blocked. Please enable them in your browser.");
		}


        // Check whether notification permissions have alredy been granted
        if (Notification.permission === "granted") {
            // If it's okay let's create a notification
            var notification = new Notification(title, options);
        }

        if (Notification.permission === "denied") {
			Notification.requestPermission();
		    console.log("Notifications blocked. Please enable them in your browser.");
		}
    }

	(function worker() {
		 $.ajax({
			url: 'realtime_agent.php',
			async: false,
			type: 'POST',
			success: function(data) 
			{
				var myarr = data.split(",");  
				$('#recargaagent').html(myarr[0]);
				$('#out').html(myarr[1]);
				$('#ccs').html(myarr[2]);
				$('#popup').html(myarr[3]);

			},
			complete: function() {
			 setTimeout(worker,1000);
			}
		})
	})();

    (function worker2() {
        $.ajax({
            url: 'notification_realtime.php',
            async: false,
            type: 'POST',
            dataType : 'script',
            success: function(data) {
            	console.log(Notification.permission);
                if(data == 1){
                    notifyMe(title, {
                        body: 'Tiene '+data+' nuevo correo, en su bandeja de entrada',
                        icon: "./imagenes/esfera.png",
                        requireInteraction: true
                    });
                }

                if (data > 1){

                    notifyMe(title, {
                        body: 'Tiene '+data+' nuevos correos, en su bandeja de entrada',
                        icon: "./imagenes/esfera.png",
                        requireInteraction: true
                    });
                }
            },
            complete: function() {
                setTimeout(worker2,30000);
            }
        })
    })();

    (function worker3() {
        $.ajax({
            url: './ajax/ajax_notifications.php',
            async: false,
            type: 'POST',
            success: function(data) {
				if(eval(data) != undefined)
				{
					$('#total_emails').empty();
					$('#total_badges').empty();

					
					var array = eval(data);
					$('#total_emails').html(array[0]);
					$('#total_badges').html(array[1]);

				}
		
            },
            complete: function() {
                setTimeout(worker3,2000);
            }
        })
    })();
	});


</script>
<script>
function cargasubmotivo(valor)
{
	var test;
	var parametros = 
	{
		"id": valor
	};		 
	$.ajax({
		 data: parametros,
		 url: 'ajax_cargasubmotivo.php',
		 type: 'POST',
		 async: false,
		 success: function(data) {
		$('#recargasubmotivo').html(data);
		 }
	 });	
}
</script>
<script>
function cambiaestado(valor)
{
	if (valor != '-1') {
		var parametros = 
		{
		  "sismavar": valor
		};		 
		$.ajax({
		   data: parametros,
		   url: 'pausa.php',
		   type: 'POST',
		   async: false
		 });	
	}
}
function modal_status()
{
console.log("LLEGE AL STATUS");

}

$(document).ready(function()
	{
	// $("#select_status").focus(function(){
	// 	$("#modalStatus").modal('hide');
	// 	$('body').removeClass('modal-open');
	// });

	$("#select_status").change(function(){
		$("#modalStatus").modal('hide');
		location.reload();
	});
	

});




</script>

<table width="100%" height="101" border="0" cellpadding="0" cellspacing="0" class="degradado4">

		<td width="1%" height="101">
			<div align="center"></div>
		</td>
		<td width="10%">
			<div align="center">
				<img src="logos/default.png" alt="logo" width="250" height="49" />
		  </div>
	  </td>
		<td width="55%" align="center">
		
			<table width="491"  height="47" border="0" align="center"  cellpadding="0" cellspacing="0" class="menu-margin-left">
	<tr>
			</tr>
	  </table></td>
		<td width="31%"><table width="72%" height="90%" border="0" align="center" cellpadding="0" cellspacing="0">
				<tr>
					<td width="85%" align="center" valign="middle">
					<table width="100%" height="101" border="0"" cellpadding="0" cellspacing="0">
						<tr>
							<td width="13%" colspan="4"><div align="center">
								<table width="100%" border="0" cellspacing="0" cellpadding="0">
									<tr>
									
										<td style="position:relative;  z-index:0; font-family: Arial; font-size:12px; color: #333333; "  width="39%" rowspan="3"><a><div style="z-index:0;" ><div  style="" align="center" id='recargaagent'>&nbsp;</div></div></a>
										<div>
							
					</div></td>
					
										
										<td height="35" colspan="3"><div align="left"><span class="Estilo15"><?php echo strtoupper($nombre);?></span></div></td>
									</tr>
									<tr>
										<td width="31%" height="25"><div align="left"><span class="Estilo3"><?php echo strtoupper('EJECUTIVO');?></span></div></td>
										<td width="13%"><div align="center"><img src="imagenes/fonito.png" width="25" height="22" /></div></td>
										<td width="17%"><span class="Estilo3"><?php echo strtoupper($anexo);?></span></td>
									</tr>
									<tr>
										<td height="25" colspan="3"><table width="95%" border="0" cellspacing="0" cellpadding="0">
											<tr>
									</tr>
										</table></td>
								  </tr>
							  </table>
							</div>                <div align="left"></div></td>
						</tr>
						
					  </table></td>
				</tr>
  </table></td></tr>
</table>
<table width="100%" border="0" cellpadding="0" cellspacing="0" class="degradado3">
			<tr height="44">
				<td width="2%" height="36">&nbsp;</td>
				<td width="64%" align="left" valign="middle"><span class="Estilo8"><?php echo $pagina;?></span></td>
				<td width="13%"></td>
				<td width="21%">
					</td>
  </tr>
		<tr>
			 <td height="12" valign="top" colspan="4"><img src="imagenes/linea.png" alt="linea" width="100%" height="12" /></td>
  </tr>
</table>


<!-- INICIO MODAL ESTADO -->
<div class="modal fade" id="modalStatus" tabindex="-1" role="dialog" aria-labelledby="myModalLabel3">
      <div class="modal-dialog" role="document">
        <div class="modal-content">
          <div class="modal-header">
            <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
            <h4 class="Estilo8" align="center" id="myModalLabel3">CAMBIAR ESTADO</h4>
          </div>
          <div class="modal-body" >
		  
									
                <div class="row">
                    <div class="col-xs-4">
							
					<h3 class="Estilo20" style="text-align:center;" >Seleccione Estado: </h4>
                    </div>
					<div class="col-xs-8">
	
					<select class="custom-select" multiple   id="select_status" align="center" name="select" style=" width:350px;" onchange="cambiaestado(this.value)">>


</select>


					
                        <input type="hidden" name="deleteMldId" id="deleteMldId" value="">
		
                    </div>

                </div>
				

          </div>
          <div class="modal-footer">
          
          </div>
        </div>
      </div>
    </div>

<div class="modal fade" width="800" id="modaldetalle" tabindex="-1" role="dialog" aria-labelledby="myModalLabel1">
      <div class="modal-dialog" role="document">
        <div class="modal-content">
          <div class="modal-header">
            <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
            <h4 style="text-align:center;" class="modal-title" id="myModalLabel1"><strong>Llamar Contacto</strong></h4>
		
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
			<td width="53%" valign="middle" bgcolor="<?php echo $fondo4;?>" class="Estilo33"><input name="rut" id="rut" type="text" class="Estilo33" size="20" maxlength="20" /></td>
		  </tr>
		  <tr>
			<td width="36%" height="33" valign="middle" bgcolor="<?php echo $fondo4;?>"><div align="right" class="Estilo31">Nombre : </div></td>
			<td width="1%" valign="middle" bgcolor="<?php echo $fondo4;?>">&nbsp;</td>
			<td width="53%" valign="middle" bgcolor="<?php echo $fondo4;?>" class="Estilo33"><input name="nombre_cliente" id="nombre_cliente" type="text" class="Estilo33" size="20" maxlength="20" />

			<input name="outtabla" type="hidden" value ="<?php echo $table; ?>" /> 
			<input name="id_random" id="id_random" type="hidden" value ="<?php echo $id_random; ?>" /></td>

		  </tr>
		  <tr>
			<td height="41" bgcolor="<?php echo $fondo4;?>" class="Estilo31"><div align="right">Numero de Telefono   : </div></td>
			<td bgcolor="<?php echo $fondo4;?>" class="Estilo31">&nbsp;</td>
			<td bgcolor="<?php echo $fondo4;?>">
			<table width="100%" border="0" cellpadding="0" cellspacing="0"><tr>
		
			<td width="60%"><input style="<?php if ($_GET["detalle"] != "") {
				 echo "margin-left:73px;"; 
			}?>" name="telefono" type="text" class="Estilo33" id="telefono" size="20" maxlength="20" /></td>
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
    </div>

	<script src="./js/jquery-3.3.1.min.js"></script>


	<script src="./js/dataTables/jquery.dataTables.min.js"></script>
	<script src="./js/bootstrap.min.js"></script>
	<script>





</script>
</head>
		