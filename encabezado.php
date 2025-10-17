<?php
if(!isset($_SESSION))
{
    session_name('omegacrm');
    session_start();
}  

include($_SERVER['DOCUMENT_ROOT']."/config_omega.php"); 	

$nombre=$_SESSION["nombre"];
$sitio=$_SESSION['site'];
$anexo=$_SESSION['anexo'];
	if ( ($cliente_omega=='FUSAT') && ($sitio == 6))
		$anexo = substr($anexo,1).'  ('.$anexo.')';

$voz_inb = $_SESSION['voz_inb'];
$voz_out = $_SESSION['voz_out'];
$email_inb = $_SESSION['email_inb'];
$email_out = $_SESSION['email_out'];
$chat_inb = $_SESSION['chat_inb'];
//$pres_inb = $_SESSION['pres_inb'];

$headerphp=headers_list();
$esutf=0;

foreach ($headerphp as $x_pos => $x_valor) {
	if (strpos($x_valor,'charset=UTF-8')) {
		$esutf=1;
	}
}

if ($esutf==1) 
{
	$nombre=$nombre;
}

/**************************************************************************************************/
$table_discado="outbound";

mysqli_select_db($link,$db_report);
?>
<meta http-equiv="Content-type" content="text/html; charset=utf-8" />
<style type="text/css">
@font-face {
font-family: mi_bahnschrift;
src: url(./fonts/BAHNSCHRIFT.TTF);
}

@font-face {
font-family: mi_shadows;
src: url(./fonts/ShadowsIntoLight.ttf);
}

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

.icon-menu{
	height:40px;
	weight:40px;
}

.icon-menu-manual{
	height:50px;
	weight:50px;
}	

.menu-margin-left {
	margin-left:20px;
}
	
.menu-separator-left {
	margin-left:20px;
}
	
modal.left .modal-dialog,
	.modal.right .modal-dialog {
		position: fixed;
		margin: auto;
		/*width: 320px;*/
		width: 100%;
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
	   -webkit-border-radius: 5px !important;
	   -moz-border-radius: 5px !important;
	   border-radius: 5px !important;
	   -webkit-border: 5px !important;
	   -moz-border: 5px !important;
	   border: 5px !important;		
	}

	.modal-header {
		border-bottom-color: #EEEEEE;
		/*background-color: #FAFAFA;*/
		background-color: #CFD0D3;
	}

.button_teclado {
  background-color:#E1E1E1;
  border: none;
  color: black;
  padding: 20px;
  text-align: center;
  text-decoration: none;
  display: inline-block;
  font-size: 16px;
  margin: 4px 2px;
  border-radius: 256px;
  width: 50px;
  height: 50px;	
}	
/* ----- v CAN BE DELETED v ----- */
</style>

<?php
include './fuentes.php';
?>	
<script type="text/javascript" src="js/jquery.js "></script>

<link href="css/dataTables/jquery.dataTables.min.css"  rel="stylesheet">
<link href="./css/bootstrap.min.css" rel="stylesheet">
<!-- <link href="./css/email_directorio.css" rel="stylesheet"> -->
<link href="./css/interacciones.css" rel="stylesheet">	

<script src="./js/fontawesome-all.min.js"></script>
<?php
if ($_SESSION["webrtc"] == 1)
{	
?>
<script type="text/javascript" src="https://dtd6jl0d42sve.cloudfront.net/lib/SipJS/sip-0.20.0.min.js"></script>
<script type="text/javascript" src="https://dtd6jl0d42sve.cloudfront.net/lib/Moment/moment-with-locales-2.24.0.min.js"></script>
<script type="text/javascript" src="phone.js"></script>	
<?PHP
}

$nombreagente= strtoupper($_SESSION['nombre']);
$idagente=$_SESSION['idagente'];

//mysqli_free_result($result);   
?>
<script>
$(window).on("offline", function(){
    console.warn('Offline!');

    $("#regStatus").html(lang.disconnected_from_web_socket);
    $("#WebRtcFailed").show();

    // If there is an issue with the WS connection
    // We unregister, so that we register again once its up
    console.log("Disconnect Transport...");
    try{
        // userAgent.registerer.unregister();
        userAgent.transport.disconnect();
    } catch(e){
        // I know!!!
    }
});
	
$(window).on("online", function(){
    console.log('Online!');
    ReconnectTransport();
});	

	
$(document).ready(function()
{
//alert("$(document).ready");	
$("#rut_discado").blur(function(){
	$("#nombre_cliente_discado").removeAttr("disabled");
});

$("#nombre_cliente_discado").blur(function(){
	$("#telefono_discado").removeAttr("disabled");
});
	
$("#telefono_discado").blur(function(){
	document.getElementById("discado_discado").style.display = "block";
});
	
$( "#boton_llamar_discado" ).click(function() {
    $('#modaldetalle1').modal('hide');   
});
	
//valido si el anexo es WEBRTC	
var es_webrtc = '<?php echo($_SESSION["webrtc"]);?>';
	
if (es_webrtc == 1) 
{
		console.log("*********** ES ANEXO WEBRTC");
		var webrtc_anexo_name = '<?php echo isset($_SESSION['webrtc_anexo_name']) ? $_SESSION['webrtc_anexo_name'] : '';?>';
		var wssServer = '<?php echo isset($_SESSION['webrtc_wssServer']) ? $_SESSION['webrtc_wssServer'] : '';?>';
		var WebSocketPort = '<?php echo isset($_SESSION['webrtc_WebSocketPort']) ? $_SESSION['webrtc_WebSocketPort'] : '';?>';
		var ServerPath = '<?php echo isset($_SESSION['webrtc_ServerPath']) ? $_SESSION['webrtc_ServerPath'] : '';?>';
		var SipDomain = '<?php echo isset($_SESSION['webrtc_SipDomain']) ? $_SESSION['webrtc_SipDomain'] : '';?>';
		var anexo = '<?php echo $_SESSION['anexo'];?>';
		var webrtc_anexo_pass = '<?php echo isset($_SESSION['webrtc_anexo_pass']) ? $_SESSION['webrtc_anexo_pass'] : '';?>';

		iniciar_anexo_webrtc(webrtc_anexo_name,wssServer,WebSocketPort,ServerPath,SipDomain,anexo,webrtc_anexo_pass);
}
	
	
	
jQuery(function($){
    if ($.datetimepicker && $.datetimepicker.regional) {
      // Configuración regional en español
      $.datetimepicker.regional['es'] = {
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
        yearSuffix: ''
      };
      $.datetimepicker.setDefaults($.datetimepicker.regional['es']);
    } else {
      console.warn('$.datetimepicker o $.datetimepicker.regional no están definidos aún');
    }
  });

	$('#modalStatus').on('hidden.bs.modal', function()
	{
		$('#select_status').empty();
	});

	$('#modalStatus').on('show.bs.modal', function()
	{	
			var option = `  <option class="Estilo4" value="0"><?php echo "DISPONIBLE"   ?></option>
		 <?php 
		  $texto ="SELECT * FROM sisma.notready_reason where site = '".$sitio."'";
		  $result = mysqli_query($link,$texto); 

		  while ($reason = mysqli_fetch_array($result)) {
			echo '<option class="Estilo4" value="'.$reason['id'].'">'.($reason['reason']).'</option>';
		  }
		 ?>
		  `;
		  $('#select_status').empty();
			$('#select_status').append(option);
	});
	
	$('#modal_discar_webrtc').on('shown.bs.modal', function () {
		$('#fono_a_discar').focus();		
	});
	
	$('#detalle_atenciones').on('shown.bs.modal', function () {
		buscar_atenciones();	
	});
	
	$('#asignarMotivoModal').on('shown.bs.modal', function () {
		$('#select_comentario_3').val('');	
	});	
	
	$('#config_webrtc_disp').on('shown.bs.modal', function () {
		carga_dispositivos_webrtc();		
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
				//alert (myarr);
				$('#recargaagent').html(myarr[0]);
				$('#recargaagent2').html(myarr[0]);
				$('#out_sep').html(myarr[1]);
				$('#out').html(myarr[2]);
				$('#cautiva').html(myarr[3]);			
				$('#ccs').html(myarr[4]);
				$('#popup').html(myarr[5]);
				$('#reason_').text(myarr[6]);
				$('#buscar_reg_camp').html(myarr[7]);
				//alert(myarr[7]);
			},
			complete: function() {
			 setTimeout(worker,1000);
			}
		})
	})();
   
   <?php	
   if ($_SESSION["email_inb"]== 1)
   {	
   ?>	   
    (function worker2() {
        $.ajax({
            url: 'notification_realtime.php',
            async: false,
            type: 'POST',
            dataType : 'script',
            success: function(data) {
            	//console.log(Notification.permission);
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
   <?php	
   }
   ?>	
});

function modal_discado()
{	
	//valido si el anexo es WEBRTC	
	var es_webrtc = '<?php echo($_SESSION["webrtc"]);?>';

	if (es_webrtc == 1) 
	{	
		$('#fono_a_discar').val('');
		document.getElementById('discar_webrtc_modal').disabled = false; 
		$('#modal_discar_webrtc').modal('show');
	}
	else
	{	
		var rut_discado = document.getElementById("rut_discado");
		rut_discado.value = '';	
		var nombre_cliente_discado = document.getElementById("nombre_cliente_discado");
		nombre_cliente_discado.value = '';	
		var telefono_discado = document.getElementById("telefono_discado");
		telefono_discado.value = '';		
		var id_random = document.getElementById("id_random_discado");
		id_random.value ='';
		
		<?php
		if ($cliente_omega == 'HDI')  
		{
		?>
        var cant_campos = parseInt(document.getElementById("cant_campos_discado").value,10);	    
 		for (var i = 1; i < (cant_campos+1); i++) 
		{
			var aux_discado = document.getElementById("campo"+i);
		    aux_discado.value = '';
		}
		<?php
		}
		?>
				
		$('#modaldetalle1').modal('show');
	}
}

function cierra_modal_discado()
{	
	var id_random = document.getElementById("id_random_discado").value;
	
	if (id_random.trim() != "")
	{
		var rut = document.getElementById("rut_discado").value;	
		var nombre_cliente = document.getElementById("nombre_cliente_discado").value;	
		var telefono = document.getElementById("telefono_discado").value;
		var valores = "";
		var outtabla = document.getElementById("outtabla_discado").value;
		var discado = document.getElementById("discado_discado").value; //$("#discado_discado option:selected").text();
		var cant_campos = parseInt(document.getElementById("cant_campos_discado").value,10);

		<?php
		if ($cliente_omega == 'HDI')  
		{
		?>
			for (var i = 1; i < (cant_campos+1); i++) 
			{
				if (i == 1)
					valores = "campo" + i.toString() + "= '" + $("#campo"+i).val() + "'";
				else
					valores = valores  + "," + "campo" + i.toString() + "= '" + $("#campo"+i).val() + "'";
			}	
		<?php
		}
		?>

		$.ajax({
			url: 'guardarsalida_rut.php',
			type: 'POST',
			dataType: 'html',
			data:{'rut':rut,'nombre_cliente':nombre_cliente,'telefono':telefono,'discado':discado,'id_random':id_random,'outtabla':outtabla,'valores':valores},
			success: function(data)
			{  
			  // alert (data);
			   $('#modaldetalle1').modal('hide');		
			},
			error: function(xhr,response2)
			{
				console.log(response2);
			}
		});
	}
	else
		alert ('Debe discar para almacenar la información del llamado.');	
}
	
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
		   dataType: 'json',	
		   async: false,
		   success:function(data)
		   {
			    document.getElementById("cerrar_modalStatus").click();
			    if (data['cod'] == 1)
				   alert(data['msje']);	
		   }
		 });	
	}
}		

function obtiene_registro_asistida()
{	
	   $.ajax
	   ({
				type:"POST",
				url:"get_register_out.php",
				data:{},
				success:function(data)
				{
					switch (data) 
					{
						  case '0':
							alert('No quedan registros para discar!!');
							break;
						  case '2':
							alert ('Usted ya posee un registro de campaña asistida asignado para discar. Para obtener un nuevo registro debe terminar esa gestión.');	
							break;
						default:
							break;
					}
				}
		});
}	

	
function modal_busca_reg_campana()
{	
  //alert ('buscar registro de campaña');
  document.getElementById("tabla_BuscarCliente").innerHTML='';  	
  document.getElementById("fono_campana").value='';  	
	
  $('#buscar_reg_campana').modal('toggle');	
}	
		
function modal_status()
{
console.log("LLEGE AL STATUS");

}

function click_cerrar_session() {
  document.getElementById("cerrar").click(); // Click on the checkbox
}

function actualiza_estado() {
  return ('funcionando'); 
}	
	
function notificacion()
{
              if(window.Notification) {
                  Notification.requestPermission(function(status) {
                      console.log('Status: ', status); // show notification permission if permission granted then show otherwise message will not show
              var options = {
                  body: 'Test notification message.', // body part of the notification
                  dir: 'ltr', // use for direction of message
                  image:'imagenes/OMEGA_CCS2.png' // use for show image
                }
                        var n = new Notification('Title', options);
                  });
              }
              else {
                  alert('Your browser doesn\'t support notifications.');
              }
}

function recargarLista(motivo)
{
	$.ajax
	({
		type:"POST",
		url:"selec_motivo.php",
		data:"idmotivo=" + motivo,
		success:function(r)
		{
			$('#select_submotivo1_3').html(r);
		}
	});
}
	
function buscar_registro()
{
  console.log('**** Buscar Registro ****'); 	
  var fono_buscar = $('#fono_campana').val();	
  console.log('fono:'+fono_buscar); 
  
  $.ajax({
    	url: 'busca_reg_campanas_activas.php',
    	type: 'POST',
    	dataType: 'json',
    	data: {'fono':fono_buscar},	    
	    beforeSend: function(xhr, status) 
		{
			$(".loader").fadeIn("slow");	
		},
    	success: function(data)
		{   
		   console.log('*************Data:'+data);
			switch (data['estado']) 
			{
				  case "0":
					document.getElementById("tabla_BuscarCliente").innerHTML='No existe ningún registro en las campañas que se encuentran activas que posea el número de telefono buscado.';
					break;
				  default:
					document.getElementById("tabla_BuscarCliente").innerHTML=data['tabla_db'];
			}
    	},
    	error: function(xhr,response2)
		{
        console.log(response2);
    	},
		complete: function(xhr, status)
		{
			$(".loader").fadeOut("slow");
		} 
	});	
}	

function actualiza_tipo_atenciones()
{
  console.log('**** Actualiza Tipo Atenciones ****'); 	
  var interaccion = $("#interaccion option:selected").val();
	
  $("#tipo_interaccion").empty();	
	
  switch (interaccion) 
  {
	 case "anexo": 	  
     case "voz":  
     case "correo": 		  
		  var newOption_1 = document.createElement('option');
 		  newOption_1.text = "ENTRADA";
 		  newOption_1.value = "entrada";
		  var dropDown = document.getElementById('tipo_interaccion');
		  dropDown.add(newOption_1, null);

		  var newOption_2 = document.createElement('option');
 		  newOption_2.text = "SALIDA";
 		  newOption_2.value = "salida";
		  var dropDown = document.getElementById('tipo_interaccion');
		  dropDown.add(newOption_2, null);
		  		  
          break;

	 case "chat": 
     case "fb": 
     case "wsp": 
     case "ig": 
		  var newOption_1 = document.createElement('option');
 		  newOption_1.text = "ENTRADA";
 		  newOption_1.value = "entrada";
		  var dropDown = document.getElementById('tipo_interaccion');
		  dropDown.add(newOption_1, null);		  
		  
		  break;		  
  }
	
  buscar_atenciones();	
}
	
function buscar_atenciones()
{
  console.log('**** Buscar Atenciones ****'); 	
  var interaccion = $("#interaccion option:selected").val();
  var tipo_interaccion = $("#tipo_interaccion option:selected").val();
  var solicitud = interaccion + "_" + tipo_interaccion; 	
  console.log("interaccion:"+interaccion+"/tipo:"+tipo_interaccion+"/solicitud:"+solicitud); 
  
  var columnas ="", titulos="",datos="";	
	
  switch (solicitud) 
  {
  	case "anexo_entrada":
					columnas = [{"data":"FECHA"},{"data":"ORIGEN"},{"data":"RESULTADO"},{"data":"DURACION"}];
		
					titulos = [{"title":"FECHA","className": "text-center","targets": 0},{"title": "ORIGEN","className": "text-center","targets": 1},{"title":"RESULTADO","className": "text-center","targets":2},{"title":"DURACION","className": "text-center","targets":3}];
					break;		  

  	case "anexo_salida":
					columnas = [{"data":"FECHA"},{"data":"DESTINO"},{"data":"RESULTADO"},{"data":"DURACION"}];
		
					titulos = [{"title":"FECHA","className": "text-center","targets": 0},{"title": "DESTINO","className": "text-center","targets": 1},{"title":"RESULTADO","className": "text-center","targets":2},{"title":"DURACION","className": "text-center","targets":3}];
					break;		  
		  		  
  	case "voz_entrada":
					columnas = [{"data":"ID"},{"data":"HORA"},{"data":"COLA"},{"data":"TELEFONO"},{"data":"NOMBRE"},{"data":"MOTIVO"},{"data":"SUB-MOTIVO"},{data:""}];
		
					titulos = [{"title":"ID","className": "text-center","targets": 0},{"title": "HORA","className": "text-center","targets": 1},{"title":"COLA","className": "text-center","targets":2},{"title":"TELEFONO","className": "text-center","targets":3},{"title":"NOMBRE","className": "text-center","targets":4},{"title":"MOTIVO","className": "text-center","targets":5},{"title":"SUB-MOTIVO","className": "text-center","targets":6},{'data':"ID","targets":7,title: '', "defaultContent": "<button>Editar Motivo</button>"}];

					//var datos = [{"ID":1,"HORA":"08:00","COLA": "PRUEBA","TELEFONO": "963515150","NOMBRE": "SYLVIA","MOTIVO": "VENTAS","SUB-MOTIVO": "COTIZACION","editar": "#"}];
		
					break;
		
  case "voz_salida":
					columnas = [{"data":"HORA"},{"data":"CAMPANA"},{"data":"TELEFONO"},{"data":"AGENTE"}];
		
					titulos = [{"title":"HORA","className": "text-center","targets": 0},{"title": "CAMPAÑA","className": "text-center","targets": 1},{"title":"TELEFONO","className": "text-center","targets":2},{"title":"AGENTE","className": "text-center","targets":3}];
		 			
					//var datos = [{"HORA":"10:55","CAMPANA":"PRUEBA","TELEFONO": "123","AGENTE": "JUAN"}];
		
					break;		

  case "correo_entrada":
					columnas = [{"data":"FECHA"},{"data":"COLA"},{"data":"DE"},{"data":"ASUNTO"},{"data":"ESTADO"}];
		
					titulos = [{"title":"FECHA","className": "text-center","targets": 0},{"title": "COLA","className": "text-center","targets": 1},{"title":"DE","className": "text-center","targets":2},{"title":"ASUNTO","className": "text-center","targets":3},{"title":"ESTADO","className": "text-center","targets":4}];
		 			
					//var datos = [{"FECHA":"10/01/2023","COLA":"PRUEBA","DE": "sylvia@omega.com","ASUNTO": "prueba entrada","ESTADO": "Pendiente"}];
		
					break;	

  case "correo_salida":
					columnas = [{"data":"FECHA"},{"data":"COLA"},{"data":"PARA"},{"data":"ASUNTO"}];
		
					titulos = [{"title":"FECHA","className": "text-center","targets": 0},{"title": "COLA","className": "text-center","targets": 1},{"title":"PARA","className": "text-center","targets":2},{"title":"ASUNTO","className": "text-center","targets":3}];
		 			
					//var datos = [{"FECHA":"10/01/2023","COLA":"PRUEBA","PARA": "sylvia@omega.com","ASUNTO": "prueba entrada"}];
		
					break;				
		
  case "chat_entrada":	
					columnas = [{"data":"CODIGO"},{"data":"HORA"},{"data":"COLA"},{"data":"ID_CLIENTE"},{"data":"NOMBRE"},{"data":"VER"}];
		
					titulos = [{"title":"CODIGO","className": "text-center","targets": 0},{"title": "HORA","className": "text-center","targets": 1},{"title":"COLA","className": "text-center","targets":2},{"title":"ID CLIENTE","className": "text-center","targets":3},{"title":"NOMBRE","className": "text-center","targets":4},{"title":"VER","className": "text-center","targets":5}];
		 			
					//var datos = [{"CODIGO":"WSLD123","HORA":"10:30","COLA": "PRUEBA","ID_CLIENTE": "136378465","NOMBRE": "SYLVIA","VER": "#"}];
		
					break;			

  case "wsp_entrada":	
					columnas = [{"data":"CODIGO"},{"data":"HORA"},{"data":"COLA"},{"data":"ID_CLIENTE"},{"data":"NOMBRE"},{"data":"VER"}];
		
					titulos = [{"title":"CODIGO","className": "text-center","targets": 0},{"title": "HORA","className": "text-center","targets": 1},{"title":"COLA","className": "text-center","targets":2},{"title":"ID CLIENTE","className": "text-center","targets":3},{"title":"NOMBRE","className": "text-center","targets":4},{"title":"VER","className": "text-center","targets":5}];
		 			
					//var datos = [{"CODIGO":"WSLD123","HORA":"10:30","COLA": "PRUEBA","ID_CLIENTE": "136378465","NOMBRE": "SYLVIA","VER": "#"}];
		
					break;		
		
  case "fb_entrada":	
					columnas = [{"data":"CODIGO"},{"data":"HORA"},{"data":"COLA"},{"data":"ID_CLIENTE"},{"data":"NOMBRE"},{"data":"VER"}];
		
					titulos = [{"title":"CODIGO","className": "text-center","targets": 0},{"title": "HORA","className": "text-center","targets": 1},{"title":"COLA","className": "text-center","targets":2},{"title":"ID CLIENTE","className": "text-center","targets":3},{"title":"NOMBRE","className": "text-center","targets":4},{"title":"VER","className": "text-center","targets":5}];
		 			
					//var datos = [{"CODIGO":"FB123","HORA":"10:30","COLA": "PRUEBA","ID_CLIENTE": "136378465","NOMBRE": "SYLVIA","VER": "#"}];
		
					break;		

  case "ig_entrada":	
					columnas = [{"data":"CODIGO"},{"data":"HORA"},{"data":"COLA"},{"data":"ID_CLIENTE"},{"data":"NOMBRE"},{"data":"VER"}];
		
					titulos = [{"title":"CODIGO","className": "text-center","targets": 0},{"title": "HORA","className": "text-center","targets": 1},{"title":"COLA","className": "text-center","targets":2},{"title":"ID CLIENTE","className": "text-center","targets":3},{"title":"NOMBRE","className": "text-center","targets":4},{"title":"VER","className": "text-center","targets":5}];
		 			
					//var datos = [{"CODIGO":"FB123","HORA":"10:30","COLA": "PRUEBA","ID_CLIENTE": "136378465","NOMBRE": "SYLVIA","VER": "#"}];
		
					break;		
				
}
	

$.ajax({
    	url: 'ajax_obtiene_atenciones.php',
    	type: 'POST',
    	dataType: 'text',
    	data: {'tipo_interaccion':solicitud},	    
    	success: function(data)
		{   
			//alert(data);
			datos = JSON.parse(data);
			
			$('#tabla_atenciones').DataTable().clear().destroy();	
			$('#tabla_atenciones').empty();
			
			tablaDatos = $('#tabla_atenciones').DataTable({
						"responsive": true,
						"columns": columnas,
						"columnDefs": titulos,
						"data": datos,
						"retrieve": true,
						"destroy": true
			});
			
			$('#tabla_atenciones tbody').on('click', 'button', function () {
     			var data = tablaDatos.row($(this).parents('tr')).data();
     			//alert(data.ID + "'s Port number is: " + data.MOTIVO);
				asigna_info(data.ID,'1');
			});
		},
		error: function(xhr,response2)
		{
			console.log(response2);
		}
});

}	
	
	
function tomar_registro_cmp(id_camp,id_reg)
{	
	$.ajax({
    	url: 'tomar_registro_cmp.php',
    	type: 'POST',
    	dataType: 'html',
		data:{'idcamp':id_camp,'idreg':id_reg},
    	success: function(data)
		{  
		   $('#buscar_reg_campana').modal('hide');	
    	},
    	error: function(xhr,response2)
		{
        console.log(response2);
    	}
	});

}
	
function recargarMotivo(cola_motivo)
{
	var idsitio=<?php echo $sitio;?>;
	$.ajax
	({
		type:"POST",
		url:"motivos.php",
		data: {'idsitio': idsitio,'nombre_cola': cola_motivo},
		success:function(r)
		{
			$('#select_motivo_3').html(r);
		}
	});

	$.ajax
	({
		type:"POST",
		url:"liquidador.php",
		data:"idsitio=" + idsitio,
		success:function(r)
		{
			$('#select_liquidador').html(r);
		}
	});

	$.ajax
	({
		type:"POST",
		url:"taller.php",
		data:"idsitio=" + idsitio,
		success:function(r)
		{
			$('#select_taller').html(r);
		}
	});	
}
	
function recibe(cuerpo)
{
    console.log($(cuerpo).data('value'));
    var text = $(cuerpo).data('value');
    document.getElementById("textarea").value =text;
    document.getElementById("textarea_wsp").value =text;
}

// Para discado telefonico a través de webrtc. Permite editar el número a discar, agregar o eliminar números	
function edita_telefono(numero)
{
  if (numero !='')
  {	
	  var fono_discar = document.getElementById("fono_a_discar").value;	

	  var uc_fono = document.getElementById("fono_a_discar");
	  uc_fono.value = fono_discar+numero;
  }
  else
  {	  
	 var fono_discar = document.getElementById("fono_a_discar").value;
	  
	 var uc_fono = document.getElementById("fono_a_discar");
	 uc_fono.value = fono_discar.slice(0, -1);
  }
}

function edita_telefono_2(numero)
{
  if (numero !='')
  {	
	  var fono_transferir = document.getElementById("fono_a_transferir").value;	

	  var uc_fono = document.getElementById("fono_a_transferir");
	  uc_fono.value = fono_transferir+numero;
  }
  else
  {	  
	 var fono_discar = document.getElementById("fono_a_transferir").value;
	  
	 var uc_fono = document.getElementById("fono_a_transferir");
	 uc_fono.value = fono_discar.slice(0, -1);
  }
}	
		
function enviarHiper()
{
	var xhr = new XMLHttpRequest();
	xhr.open('POST', 'chat_insert_message_detalle_hiper.php', true);
	xhr.setRequestHeader('Content-type', 'application/x-www-form-urlencoded');
	xhr.onreadystatechange = function()
	{
    	if (xhr.readyState == 4 && xhr.status == 200) 
		{
      	}
    }
	var x = $("#enlace").val();
    var y = document.getElementById("uc_id_unico_interaccion").value;
	alert(x);
	alert(y);
	xhr.send("mensaje="+ x + "&codigo="+y);
    document.getElementById("cerrar_finalizar_hiper").click();
}
	
	
function asigna_info(id_inbound,tipo_cola)
{	
	var uc_tipo_cola_2 = document.getElementById("uc_tipo_cola_2");
	uc_tipo_cola_2.value = tipo_cola;		
	
	var uc_id_inbound_2 = document.getElementById("uc_id_inbound_2");
	uc_id_inbound_2.value = id_inbound;	
	
	recargarMotivo();
	recargarLista(0);
	$('#asignarMotivoModal').modal('show');
}

function telefonia_webrtc(funcion,linenumber)
{	
	//alert(linenumber);
	var resp=0;
	switch (funcion) 
	{
		case "discar":
			// Este discar lo uso solo desde el modal de discado libre
			var fono_discar = document.getElementById("fono_a_discar").value;	

			const btndiscar = document.getElementById('discar_webrtc_modal');
   			btndiscar.disabled = true; 
			
  			resp = DialByLine('audio','',fono_discar,'',''); 	
			$.ajax
			({
				type:"POST",
				url:"ajax_set_sesion_webrtc.php",
				data: {'tipo':'salida','data':'linenumber','fono': fono_discar,'value':resp},
				success:function(r)
				{
					//$('#select_liquidador').html(r);
				}
			});

			break;
		case "discar_2":
			// este discar es para las campañas asistidas
			var fono_llamar = document.getElementById("fono_llamar").value;	
			//alert (fono_llamar);
  			resp = DialByLine('audio','',fono_llamar,'',''); 	
			$.ajax
			({
				type:"POST",
				url:"ajax_set_sesion_webrtc.php",
				data: {'tipo':'salida','data':'linenumber','fono': fono_llamar,'value':resp},
				success:function(r)
				{
					//$('#select_liquidador').html(r);
				}
			});

			break;
			
		case "cancelar":
			if (linenumber==0)
			{	
				var fono_discar = document.getElementById("fono_a_discar").value;	
				$.ajax
				({
					type:"POST",
					url:"ajax_get_sesion_webrtc.php",
					data: {'tipo':'salida','fono': fono_discar},
					type: 'POST',
					dataType: 'JSON',
					success:function(response)
					{
						var LineNumber = response["linenumber"];
						cancelSession(LineNumber);	
					}
				});
			}
			else
			  cancelSession(linenumber);	
			break;	
		case "contestar":
			AnswerAudioCall(linenumber);	
			break;			
		case "rechazar":
			RejectCall(linenumber);
			break;
		case "terminar":
			endSession(linenumber);
			break;
		case "hold":
			holdSession(linenumber);
			break;
		case "unhold":
			unholdSession(linenumber);
			break;	
		case "mute":
			MuteSession(linenumber);
			break;
		case "unmute":
			UnmuteSession(linenumber);
			break;
		case "blindtransfer":
			var fono_transfer = document.getElementById("fono_a_transferir").value;	
  			//alert(fono_transfer);	
			BlindTransfer(linenumber,fono_transfer);
			break;	
		case "iniciar_transfer":
			StartTransferSession(linenumber);
			var fono_transfer = document.getElementById("fono_a_transferir").value;	
  			//alert(fono_transfer);	
			AttendedTransfer(linenumber,fono_transfer);
			break;		
		case "completar_transfer":
			CompleteTransferBtn_click(linenumber);
			break;	
		case "cancelar_transfer":
			CancelTransferSession(linenumber);
			break;				
		case "settings":
			ChangeSettings(linenumber);
			break;		
	}
}
	
function guardar_motysub() 
{
	var mot = $('#select_motivo_3 option:selected').val();
	//alert("motivo:"+mot);
  	var sub = $('#select_submotivo1_3 option:selected').val();
	//alert("submotivo:"+sub);
	var coment = $('#select_comentario_3').val();
	//alert("coment:"+coment);

	var opc = document.getElementById("uc_tipo_cola_2").value;
	
	if (opc.trim() == '')
	{	
		//alert ('uc_tipo_cola_2 vacio');
		var tip = document.getElementById("uc_tipo_cola").value;		
		var gest = document.getElementById("uc_id_inbound_motivo").value;
	}
	else
	{	
		//alert ('uc_tipo_cola_2 NO vacio');
		var tip = document.getElementById("uc_tipo_cola_2").value;		
		var gest = document.getElementById("uc_id_inbound_2").value;	
	}
	//alert("tip:"+tip);	
	//alert("gest:"+gest);
	
	var mot2_text = $('#select_motivo_3 option:selected').text();
	//alert("mot2_text:"+mot2_text);
	var sub2_text = $('#select_submotivo1_3 option:selected').text();
   	//alert("sub2_text:"+sub2_text);
	
	<?php
    if ($cliente_omega == 'HDI')  
	{
	?>	
	var liquidador = $('#select_liquidador_1 option:selected').text();
	//alert("sub2_liquidador:"+sub2_liquidador);
	var taller = $('#select_taller_1 option:selected').text();
	//alert("sub2_taller:"+sub2_taller);
	var siniestro = document.getElementById("select_siniestro").value;
	//alert("sub2_siniestro:"+sub2_siniestro);
	var condiciones =  document.getElementById("select_condiciones").value;
	//alert("sub2_condiciones:"+sub2_condiciones);
	<?php	
	}
	?>
	
	if (mot2_text!='SELECCIONE')
	{	
	$.ajax
		({
			url: './ajax/ajax_edit_motivo_submotivo.php',
			type: 'POST',
		    <?php if ($cliente_omega != 'HDI') {?>	
			data: {'motivo': mot,'submotivo': sub,'tipo': tip,'gestion': gest,'comentario':coment},
		    <?php } else {?>	
			data: {'motivo': mot,'submotivo': sub,'tipo': tip,'gestion':gest,'comentario':coment,'liquidador':liquidador,'taller':taller,'siniestro':siniestro,'condiciones':condiciones},
		    <?php }?>	
			success: function(data)
			{
				console.log(data);
				//alert (data);
				if(data == 'Error1062'){
				} 
				else {
				}

				if(data == 11)
				{             
					<?php
					if ($cliente_omega == 'HDI')  
					{
					?>	
					document.getElementById("liquidador_seleccionado").innerHTML  = liquidador;
					document.getElementById("taller_seleccionado").innerHTML  = taller;
					document.getElementById("siniestro_seleccionado").innerHTML  = siniestro;
					document.getElementById("condicion_seleccionado").innerHTML  = condiciones.trim();
					<?php
					}
					?>							
					document.getElementById("motivo_seleccionado").innerHTML = mot2_text;
					document.getElementById("submotivo_seleccionado").innerHTML = sub2_text;
					document.getElementById("comentario_seleccionado").innerHTML = coment;
					document.getElementById("cerrar_crear_motivo").click();
				}
			},
			error: function(xhr,response2)
			{
				console.log(response2);
			}
		});
	}
	else
	{	
		alert ('Debe seleccionar un motivo.');
	}

if (opc.trim() != '')
{	
 //alert ('es de detalle_nuevo');
 //location.reload();	
 buscar_atenciones();
}
	
var uc_tipo_cola_2 = document.getElementById("uc_tipo_cola_2");
uc_tipo_cola_2.value = '';		
	
var uc_id_inbound_2 = document.getElementById("uc_id_inbound_2");
uc_id_inbound_2.value = '';		
}

function marcar(exten,rut,nombre_cliente){
	console.log("click marcar");
	console.log(rut);
	console.log(nombre_cliente);
	console.log(exten);
	var parametros = {
		"exten" : exten,
		"rut" : rut,
		"nombre_cliente" : nombre_cliente,
		"id_random" : "<?php echo isset($id_random) ? $id_random : '';?>"
	};
	$.ajax({
		data: parametros,
		url: 'ajax_llamadosalida_rut.php',
		type: 'post',
		success: function(data) 
		{
		    var id_random_discado = document.getElementById("id_random_discado");
            id_random_discado.value = data;
		}
	});
}	
</script>

<table width="100%" height="60" border="0" cellpadding="0" cellspacing="0" class="degradado4" bordercolor="#0F50EF">
<tr>	
	  <td>
			<div align="center">&nbsp;&nbsp;</div>
	  </td>
	  <td>
		  <div align="left">
				<img src="imagenes/OMEGA_CCS2.png" style="margin-top:5px;" alt="logo" width="200" height="58" />
		  </div>
	  </td>
	  <td align="left" valign="middle">
			<table border="0" align="left" cellpadding="0" cellspacing="0">
				<tr>					
					<td>
						<!-- <a href="#"  data-toggle='modal' data-target='#detalle_atenciones'> -->
						<a href="#"  data-toggle='modal' data-target='#detalle_atenciones'>
							<img src="imagenes/atenciones_encabezado.png" class="icon-menu"/>
						</a>
					</td>
					<!--
					<td><div class="menu-separator-left">&nbsp;</div></td>
					<td>					
						<a href="interacciones.php">
							<img src="imagenes/detalle_encabezado.png" class="icon-menu"/>
						</a>
					</td>
					-->
					<?php 
					    if ($voz_out == 1 || $voz_inb == 1) 
						{
						?>
					    <td><div class="menu-separator-left">&nbsp;</div></td> 
						<td>
							<!--
							<a href="#" data-toggle='modal' data-target='#modal_discar_webrtc'>
							<img src="imagenes/llamar_encabezado.png" class="icon-menu"/>
							</a>
							-->
							<a href="#" onclick="modal_discado()">
							<img src="imagenes/llamar_encabezado.png" class="icon-menu"/>
							</a>
						</td>
					<?php
						}
				
				?>
									
				<?php if ($email_out == 1) {
					?>
					<td><div class="menu-separator-left">&nbsp;</div></td> 
					<td>
						<a href="#" onclick="javascript:window.open('email_outbound.php?inb=out&idemail=&correo=','Redactar Correo','toolbar=no,status=no,scrollbars=no,location=no,menubar=no,directories=no,width=800,height=600');">
							<img src="imagenes/redactar_encabezado.png" class="icon-menu"/>
						</a>
					</td>

					<?php
				}?>
				<?php 
					if ($voz_out == 1) {
				?>
					<td><div class="menu-separator-left">&nbsp;</div></td>
                    <td>
                        <div id="buscar_reg_camp"></div>
                    </td>
					<?php
				}?>

					<!-- Separacion de menus -->
					<td><div class="menu-separator-left">&nbsp;</div></td>
					<td><div class="menu-separator-left">&nbsp;</div></td>
					<td><div class="menu-separator-left">&nbsp;</div></td>
					<td>
						<div  id="out"></div>
					</td>	
					<td>
						<div  id="cautiva"></div>
					</td>
						
					<?php if ($email_inb == 3) 
					{
					?>
					<td>
					<div id="total_emails"></div>
                    </td>
					<td><div class="menu-separator-left">&nbsp;</div></td>
                    <td>
                        <div id="total_badges"></div>
                    </td>
					<?php
					}
					
					if ($chat_inb == 1) 
					{
					?>
					<td><div class="menu-separator-left">&nbsp;</div></td>
                    <td>
                        <a href="directorio.php">
                            <img src="imagenes/contactos_encabezado.png" class="icon-menu"/>
                        </a>
                    </td>	
					<td><div align="left" class="Estilo1" id="ccs"></div><div align="center" class="Estilo1" id="popup"></div></td> 
					<?php
					}?>
			</tr>
	  </table>
	  </td>
	
	  <td>
		  <div class="menu-separator-left">&nbsp;</div>
	  </td> 
	  <?php if ($_SESSION['webrtc'] == 1) 
	  {
	  ?>	
			<td><div class="menu-separator-left">&nbsp;</div></td> 
			<td>	
			<a href="#" data-toggle='modal' data-target='#config_webrtc_disp'>
			   <img src="imagenes/config_encabezado.png" class="icon-menu"/>
			</a>
	  		</td>
	  <?php
	  } 
	  ?>	
	
	  <td>
		  <div class="menu-separator-left">&nbsp;
		  <div id="remoteAudio" style="display: none;"></div>
		  <div id="callstats" style="display: none;"></div>	  
		  </div>
	  </td> 
	
	  <td align="left">
			<a href="./manual/descarga_manual.php" target="_blank">
			    <img src="imagenes/manual.png" class="icon-menu-manual"/>
			</a>
	  </td>
	  <td>
	  	<a href="#" data-toggle='modal' target="_parent" data-target='#ws_info'>
			<img src="imagenes/ws_info.png" alt="Info whatsapp.." class="icon-menu-manual"/>
		</a>
	  </td>

	  <td>
	  	<a href="#" data-toggle='modal' target="_parent" data-target='#acerca_de'>
			<img src="imagenes/esfera_gris.png" alt="Acerca de.." class="icon-menu-manual"/>
		</a>
	  </td>
	  <td><div class="menu-separator-left">&nbsp;</div></td> 
													
	  <td align="right">
					<table width="90%" border="0" cellpadding="0" cellspacing="0">
									<tr>
										<td width="15%">	
											<a style="background-color: Transparent; background-repeat:no-repeat; border: none;  outline:none;" href="#" data-toggle='modal' data-target='#modalStatus'>
												<div align="center" id='recargaagent'></div>
											</a>
										</td>	
										<td width="1%">&nbsp;</td>
										<td width="65%">
											<table>
												<tr height="30">
												<td><div align="left" class="Estilo3">&nbsp;<?php echo strtoupper($nombre);?></td>	
												</tr>
												<tr height="25"><td>
												    <table>
													<tr>
														<td>	
															<a id="cerrar" href="#" data-toggle='modal' target="_parent" onclick="user_image()" data-target='#modaldetallee'>
																<img src="imagenes/info.png" alt="eliminar" width="20" height="20" border="0" />
															</a>
														</td>
													</tr>	
												    </table> 
												</td></tr>
											</table>	
										</td>
										<td width="1%">&nbsp;</td>
										<td align="">
											<a id="cerrar" href="cerrar_session.php" target="_parent">
												<img src="imagenes/cerrar_encabezado.png" alt="eliminar" width="25" height="25" border="0" />
										   	</a>
										</td>
										<td width="1%">&nbsp;</td>			
										</tr>
							  </table>
	</td>
</tr>
</table>
<table width="100%" border="0" cellpadding="0" cellspacing="0" class="degradado3">

		<tr>
			 <td height="12" valign="top" colspan="4"><img src="imagenes/linea.png" alt="linea" width="100%" height="12" /></td>
  </tr>
</table>


<!-- INICIO MODAL ESTADO -->
	<div class="modal right fade" id="modaldetallee" tabindex="-1" role="dialog" aria-labelledby="myModalLabel1">
		<div class="modal-dialog" role="document" style="width:30%">
			<div class="modal-content">

				<div class="modal-header">

				<h5 align="center" class="Estilo15" >INFORMACIÓN DEL AGENTE

					<button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
					
					</h5>
				</div>
				
				<div class="modal-body">
				<div align="center">
				<div id='recargaagent2'></div>
				
</div>
<br>


<table class="table table-borderless">
<tbody>
<tr>
<td><strong class="Estilo3">NOMBRE</strong></td>
<td>:</td>
<td class="Estilo3"><?php echo strtoupper($nombre);?></strong></td>

</tr>


<tr>

<td><strong class="Estilo3">ID</strong></td>
<td>:</td>
<td class="Estilo3" ><?php echo strtoupper($idagente);?></strong></td>

</tr>
<tr>

<td><strong class="Estilo3">ESTADO</strong></td>
<td>:</td>
<td class="Estilo3" id="reason_">
<?php // AQUI SE ACTUALIZA EL ESTADO DEL AGENTE AUTOMATICAMENTE CON JQUERY function worker()  ?>
</td>
</tr><tr>
<td><strong class="Estilo3">ANEXO</strong></td>
<td>:</td>
<td class="Estilo3" ><?php echo strtoupper($anexo);?></strong></td>
</tr>


</tbody>

</table>
<h5 align="center" class="Estilo15" >COLAS ACTIVAS</h5>
<div style="overflow-x:hidden; overflow-y:initial;  height:205px;" >

<table class="table">
  <thead>
    <tr>
      <th class="Estilo3"  scope="col"><strong>COLAS</strong></th>
      <th class="Estilo3"  scope="col">PRIORIDAD</th>
    
    </tr>
  </thead>
  <tbody>
  <?php
  $consulta_modal_gestiones = "SELECT queue_name, penalty
		FROM (
			SELECT CONCAT('_',queue_member.queue_name) as queue_name, queue_member.penalty as penalty
			FROM sisma.queue_member
			WHERE queue_member.membername='".  $idagente ."' 
			
			UNION ALL
		
			SELECT  queue_name, queue_member_table.penalty as penalty
			FROM sisma.queue_member_table
			WHERE queue_member_table.membername= '".  $idagente ."' 
		) queue_member_table order by penalty DESC";

 $result_info1_gestiones = mysqli_query($link, $consulta_modal_gestiones); 

while($fila_colas = mysqli_fetch_array($result_info1_gestiones)) : 
	$cola  = $fila_colas["queue_name"];
	$domain = strstr($cola, '_');
	$cola_sin_sitio = substr($domain, 1);
?>
    <tr>
      <th class="Estilo3" scope="row">
	  <?php echo $cola_sin_sitio; ?>
	  </th>
      <td class="Estilo3" style="margin-left:10px;" ><?php echo $fila_colas["penalty"]; ?></td>
    </tr>
	<?php endwhile; ?>
  </tbody>
</table>
</div>         
				</div>
			</div><!-- modal-content -->
		</div><!-- modal-dialog -->
	</div><!-- modal -->

<!-- MODAL CODIGO DE PAUSA  -->	
<div class="modal fade" id="modalStatus" tabindex="-1" role="dialog" aria-labelledby="myModalLabel3">
    <div class="modal-dialog modal-sm" role="document">
        <div class="modal-content">
        	<div style="" class="modal-header">
            	<button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
            	<h3  class="Estilo8" align="center" id="myModalLabel3"><strong>CAMBIAR ESTADO</strong></h3>
          	</div>
          	<div class="modal-body" >
				<!-- <h3 class="Estilo8" style ="margin-left: 50px;"><strong>SELECCIONE ESTADO: </strong></h3	> -->      
				<h6 style="float:top;" class="Estilo4"  id="myModalLabel3">PARA CAMBIAR SU ESTADO SELECCIONE UN CÓDIGO DE PAUSA DE LA LISTA.</h6>
					<select  class="custom-select"  multiple id="select_status" align="center" name="select" size="10px" style="font-size: medium; float:left; width:270px; " onchange="cambiaestado(this.value)">
					</select>
                        <input type="hidden" name="deleteMldId" id="deleteMldId" value="">
          </div>
          <div class="modal-footer">
                <button type="button" class="btn btn-default Estilo31" id="cerrar_modalStatus" data-dismiss="modal">Cerrar</button>
          </div>
        </div>
      </div>
    </div>	

<!-- MODAL PARA DISCADO CON TELEFONO SIP -->
<div class="modal fade"  width="600px" id="modaldetalle1" tabindex="-1" role="dialog" aria-labelledby="myModalLabel1"> 
 <div class="modal-dialog" role="document">
   <div class="modal-content">
	 <div class="modal-header header-omega degradado3 p-2">
	 <label align="center" class="Estilo8" for="nombre">LLAMAR CONTACTO</label>
	   <button type="button" class="close" data-dismiss="modal" aria-label="Close">
		 <span aria-hidden="true">&times;</span>
	   </button>
	 </div>
	 <img src="imagenes/linea.png" alt="linea" width="100%"/>
	   <div class="modal-body">
				  <table width="100%" height="208" border="0" cellpadding="0" cellspacing="0">  
				  <tr>
					<td width="36%" height="33" valign="middle" bgcolor="<?php echo $fondo4;?>"><div align="right" class="Estilo31">Rut : </div></td>
					<td width="1%" valign="middle" bgcolor="<?php echo $fondo4;?>">&nbsp;</td>
					<td width="53%" valign="middle" bgcolor="<?php echo $fondo4;?>" class="Estilo31"><input  name="rut_discado" value="<?php echo isset($rut) ? $rut : ''?>" id="rut_discado" type="text" class="Estilo31" size="15" maxlength="15" /></td>
				  </tr>
				  <tr>
					<td width="36%" height="33" valign="middle" bgcolor="<?php echo $fondo4;?>"><div align="right" class="Estilo31">Nombre : </div></td>
					<td width="1%" valign="middle" bgcolor="<?php echo $fondo4;?>">&nbsp;</td>
					<td width="53%" valign="middle" bgcolor="<?php echo $fondo4;?>" class="Estilo31"><input value="<?php echo isset($nombres) ? $nombres : ''?>" name="nombre_cliente_discado" id="nombre_cliente_discado" type="text" class="Estilo31" size="30" maxlength="50" />
					<input name="outtabla_discado" id="outtabla_discado" type="hidden" value ="<?php echo $table_discado; ?>" />  	
					<input name="id_random_discado" id="id_random_discado" type="hidden" value ="<?php echo isset($id_random) ? $id_random : ''; ?>" /></td>					  
				  </tr>

		  <?php 
		  // Inicializar variables por defecto
		  $valores = '';
		  $cant_campos = 0;
		  
		  if ($cliente_omega == 'HDI')
		  {
			  $texto = "SHOW FULL COLUMNS from sismareport.outbound where field like 'campo%'";  
			  $resultado = mysqli_query($link,$texto);
			  write_log($texto);
			  $i=1;
			  while ($fila = mysqli_fetch_assoc($resultado)) 
			  {
				$db_fieldtabla[$fila['Field']] = $fila['Comment'];
				$db_posfield[$fila['Field']] = $i;
				  
				write_log('campo'.$i.'='.$fila['Comment']);
				$i++;
			  }
			  //mysqli_free_result($resultado);
              foreach ($db_fieldtabla as $nombrecolumna => $comentariocolumna) 
			  {
				$cant_campos++;  
				$miArray = explode(';', $db_fieldtabla[$nombrecolumna]);		    
			    $format = $miArray[1];
				  
				$valores=$valores.','.'campo'.$db_posfield[$nombrecolumna];
				  
				$resp='';  
				$resp .= '<tr>'; 
				  
				$resp .= '<td width="36%" height="41" valign="middle" bgcolor="'.$fondo4.'"><div align="right" class="Estilo31">';  
				$resp .= $miArray[0];
				$resp .= '</div></td>';   
				$resp .= '<td width="1%" valign="middle" bgcolor="'.$fondo4.'">&nbsp;</td>';    
				$resp .= '<td width="53%" valign="middle" bgcolor="'.$fondo4.'" class="Estilo31">';      
				  
				switch ($format) 
				{
							case 't':
								$formatocaja='<input name="campo'.$db_posfield[$nombrecolumna].'" type="text"  id="campo'.$db_posfield[$nombrecolumna].'" value="" size="30" maxlength="200" />';
								break;
							case 'n':
								$formatocaja='<input name="campo'.$db_posfield[$nombrecolumna].'" type="number" step="any" id="campo'.$db_posfield[$nombrecolumna].'" value=""/>';
								break;
							case 'f':
								$formatocaja='<input type="date" id="campo'.$db_posfield[$nombrecolumna].'" name="campo'.$db_posfield[$nombrecolumna].'" value="" >';
								break;		  
							case 'fh':
								$formatocaja='<input type="datetime-local" id="campo'.$db_posfield[$nombrecolumna].'" name="campo'.$db_posfield[$nombrecolumna].'" value="" >';
								break;		  
							case 'c':
								$formatocaja='<textarea  id="campo'.$db_posfield[$nombrecolumna].'" name="campo'.$db_posfield[$nombrecolumna].'" rows="5" cols="50"></textarea>';
								$alto=100;
								break;
							case 'sn':
								$formatocaja='<select name="campo'.$db_posfield[$nombrecolumna].'" id="campo'.$db_posfield[$nombrecolumna].'" >
								<option value="si" ';
								if ($valor_campo[$nombrecolumna]=='s') {
									$formatocaja.='selected="selected"';
								}
								$formatocaja.='>SI</option>
								<option value="no" ';
								if ($valor_campo[$nombrecolumna]=='n') {
									$formatocaja.='selected="selected"';
								}
								$formatocaja.='>NO</option>
								</select>';
								break;
							default:
								$formatocaja='<select name="campo'.$db_posfield[$nombrecolumna].'" id="campo'.$db_posfield[$nombrecolumna].'">';
								$lArray = explode(',',$format);	
								$cant = count($lArray);
								for ($i=0;$i < $cant;$i++) {
								   $valor = $lArray[$i]; //strtoupper($lArray[$i]);

								   if ($i==0)
								   { $valor=substr($valor,2); }

								   if ($i==($cant-1))
								   {
									$largo = strlen($valor)-1;
									$valor=substr($valor,0,$largo);
									}	

								   $formatocaja=$formatocaja.'<option value="'.$valor.'" ';
								   if (isset($valor_campo) && isset($valor_campo[$nombrecolumna]) && $valor_campo[$nombrecolumna]==$valor) {
										$formatocaja.='selected="selected"';
								   }
								   $formatocaja.='>'.$valor.'</option>';
								}
								$formatocaja=$formatocaja.'</select>';
								break;		  			  	
						}	  

	            $resp=$resp.$formatocaja; 
				$resp=$resp.'</td>';    
				$resp=$resp.'</tr>';
				  
				echo $resp;  
			  }
			  
			  if (strlen($valores) > 1)
			  	$valores=substr($valores,1);
			  
			  //mysqli_close($link);
		  }		 
		  ?>					  
				  <tr>
					<td height="41" bgcolor="<?php echo $fondo4;?>" class="Estilo31"><div align="right">Numero de Teléfono   : </div>
					<input name="cant_campos_discado" id="cant_campos_discado" type="hidden" value ="<?php echo $cant_campos; ?>" />  
					</td>
					<td bgcolor="<?php echo $fondo4;?>" class="Estilo31">&nbsp;
					<input name="valores_discado" id="valores_discado" type="hidden" value ="<?php echo $valores; ?>" />  
					</td>
					<td bgcolor="<?php echo $fondo4;?>">
					<table width="100%" border="0" cellpadding="0" cellspacing="0"><tr>
					<td width="40%"><input required name="telefono_discado" type="text" class="Estilo31" id="telefono_discado" value="<?php echo isset($telefono) ? $telefono : ''?>" size="20" maxlength="20" /></td>
					<td width="2%">&nbsp;</td>
					<td width="55%" valign="middle" bgcolor="<?php echo $fondo4;?>" class="Estilo33"><?php
						echo '<div style="cursor: pointer;" onclick="marcar($(\'#telefono_discado\').val(),$(\'#rut_discado\').val(),$(\'#nombre_cliente_discado\').val())">';
						echo '<img src="./imagenes/telefono.png" width="25" height="25" border="0" />';
						echo '</div>';
					?></td>

					</tr>
					</table></td>
					</tr>

				  <tr>
					<td height="41" bgcolor="<?php echo $fondo4;?>" class="Estilo31"><div align="right">Resultado del Discado    : </div></td>
					<td bgcolor="<?php echo $fondo4;?>" class="Estilo31">&nbsp;</td>
					<td bgcolor="<?php echo $fondo4;?>"><select name="discado_discado" class="Estilo31" id="discado_discado">
					  <option value="Contactado">Contactado</option>
					  <option value="No Contactado">No Contactado</option>
					</select>
					</td>
				  </tr>		  
				  <tr>
					<td height="37" colspan="4"><div align="center">
					<hr>
					<input id="boton_llamar" onclick="cierra_modal_discado();" class="btn btn-sm btn-warning p-2 Estilo3 waves-effect waves-light" style="background-color: #FD7D00!important; color: #fff!important;" value="Guardar Registro" />
					</div></td>
				  </tr>
				</table>
           <br>
	   </div>
   </div>
 </div>
</div>


<!-- MODAL PARA DISCADO CON ANEXO WEBRTC -->
<div class="modal fade"  width="600px" id="modal_discar_webrtc" tabindex="-1" role="dialog" aria-labelledby="myModalLabel1"> 
 <div class="modal-dialog" role="document">
   <div class="modal-content">
	 <div class="modal-header header-omega degradado3 p-2">
	 <label align="center" class="Estilo8" for="nombre">LLAMAR CONTACTO</label>
	   <button type="button" class="close" data-dismiss="modal" aria-label="Close">
		 <span aria-hidden="true">&times;</span>
	   </button>
	 </div>
	 <img src="imagenes/linea.png" alt="linea" width="100%"/>
	   <div class="modal-body">
		   <table width="400" border="0" align="center">
			   <tr>
				 <td width="10%">&nbsp;</td>	
				 <td width="20%"><div class="texto_gnral_bold">TELÉFONO</div></td>
				 <td width="1%">&nbsp;</td>  
				 <td width="40%">
					 <div class="texto_gnral">
						 <input name="fono_a_discar" id="fono_a_discar" type="text" value ="" autofocus>
					 </div>
				 </td>
				 <td width="1%">&nbsp;</td>  
				 <td width="18%"><a href="javascript:edita_telefono('');"><img src="imagenes/borrar.png" width="30" height="17" border="0"/></a></td>
			     <td width="10%">&nbsp;</td>
		 	   </tr>	   
		   </table>  
		   <br>
		   <br> 
		   		<table width="200" border="0" align="center">
					<tr>
						<td><button class="button_teclado" onclick="edita_telefono('1');">1</button></td>
						<td><button class="button_teclado" onclick="edita_telefono('2');">2</button></td>
						<td><button class="button_teclado" onclick="edita_telefono('3');">3</button></td>
					</tr>	
					<tr>
						<td><button class="button_teclado" onclick="edita_telefono('4');">4</button></td>
						<td><button class="button_teclado" onclick="edita_telefono('5');">5</button></td>
						<td><button class="button_teclado" onclick="edita_telefono('6');">6</button></td>
					</tr>
					<tr>
						<td><button class="button_teclado" onclick="edita_telefono('7');">7</button></td>
						<td><button class="button_teclado" onclick="edita_telefono('8');">8</button></td>
						<td><button class="button_teclado" onclick="edita_telefono('9');">9</button></td>
					</tr>
					<tr>
						<td><button class="button_teclado" onclick="edita_telefono('*');">*</button></td>
						<td><button class="button_teclado" onclick="edita_telefono('0');">0</button></td>
						<td><button class="button_teclado" onclick="edita_telefono('#');">#</button></td>
					</tr>					
		   		</table>	
		   <br>
		   <br>
		      <table width="400" border="0" align="center">
				  <tbody>
					<tr>
					   <td>&nbsp;</td>
					   <td><button type="submit" class="btn Estilo33" onClick="telefonia_webrtc('discar',0);" style="background-color: #3A8D35;width:200px;height:35px;font-weight:bold;" id="discar_webrtc_modal"><div class="Estilo33"><i class="fa fa-phone"></i>&nbsp;&nbsp;LLAMAR</div></button></td>
					   <td>&nbsp;&nbsp;&nbsp;</td>
					   <td><button type="submit" class="btn Estilo33" onClick="telefonia_webrtc('cancelar',0);" style="background-color: #CB0500;width:200px;height:35px;font-weight:bold;border=#CB0500" id="cancelar_webrtc_modal"><div class="Estilo33"><i class="fa fa-phone" style="transform: rotate(135deg);"></i>&nbsp;&nbsp;CANCELAR</div></button></td>
					</tr>
				  </tbody>
			 </table>
		   <br>
	   </div>
   </div>
 </div>
</div>

<!-- BUSCAR REGISTRO CAMPAÑA -->
        <div class="modal fade" id="buscar_reg_campana" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
          <div class="modal-dialog modal-500 " role="document">
            <div class="modal-content">
              <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                <h4 class="Estilo15" id="myModalLabel">BUSCAR REGISTRO</h4>
              </div>
              <div class="modal-body">
				<div class="row justify-content-center align-items-center"> 
					        <div class="col-xs-2"   style="background-color:white;padding-bottom: 5px;">
									<div class="Estilo3" style="text-align: center;">TELEFONO:</div>
							</div>	
							<div class="col-xs-3"  style="background-color:white;">
									<input type="text" value ="" class="Estilo3" id="fono_campana" name="fono_campana" maxlength="10" size="10" required/>  
							</div>	
						    <div class="col-xs-2">
							   		<a href="javascript:buscar_registro();"><img src="imagenes/buscar_ok.png" width="20" height="20" border="0" alt=""></a>
						    </div>
					        <div class="col-xs-6">&nbsp;</div>
				</div>  
                <br>
                <div class="row">
                  <div class="col-xs-12" style="overflow-y:scroll;height:300px">
                  		<div id="tabla_BuscarCliente"></div>
						<div id="boton_BuscarCliente"></div>  
                  </div>
                </div>
              </div>
			  <div class="modal-footer">
					<button style="float:right;" type="button" data-dismiss="modal" class="Estilo33">&nbsp;CERRAR&nbsp;</button>
			  </div>	
            </div>
          </div>
        </div>
<!-- FIN Buscar Cliente -->	



<!-- MODAL acerca de -->
<div class="modal fade" id="acerca_de" tabindex="-1" role="dialog" aria-labelledby="myModalLabel1"> 
 <div class="modal-dialog" role="document" style="width:45%">
   <div class="modal-content">
	   <div class="modal-body">
							<table>
							<tr>
								<!-- Columna 1 -->
								<td valign="top"><img src="./imagenes/esfera_gris.png" width="130" height="130"></td>
								
								<!-- Columna 2 -->
								<td valign="top">&nbsp;&nbsp;&nbsp;&nbsp;</td>
								
								<!-- Columna 3 -->
								<td>
									<table>
										<tr>
											<td valign="middle">
												<img src="./imagenes/omega_letras.png" width="270" height="51">
											</td>
											<td width="20%">&nbsp;&nbsp;&nbsp;&nbsp;</td>
											<td valign="middle"><div style="font-family:mi_bahnschrift;font-size:65px;color: black">21.12</div></td>
										</tr>
										<tr><td height="40px" colspan="3">&nbsp;</td></tr>
										<tr><td class="Estilo155" height="30px" colspan="3">Versión 21.12.00</td></tr>
										<tr><td class="Estilo155" height="30px" colspan="3">Última actualización instalada el </td></tr>
										<tr><td colspan="3"></td></tr>
										<tr><td class="Estilo155" height="30px" colspan="3">Copyright &#169 2012, 2023 OMEGA CCS.</td></tr>
										<tr><td class="Estilo155" height="30px" colspan="3">All rights Reserved</td></tr>
										<tr><td colspan="3">&nbsp;</td></tr>
										<tr><td colspan="3">
											
										</td></tr>										
									</table>
								</td>
							</tr>	
								
							</table>	   
	   </div>
   </div>
 </div>
</div>


<?php

$queryRecepcion = "SELECT 
					tipo_archivo, 
					categoria, 
					CASE 
						WHEN permitido_recepcion = 1 THEN 'Si'
						WHEN permitido_recepcion = 0 THEN 'No'
						ELSE 'Error'
					END AS permitido_recepcion,
					CASE 
						WHEN permitido_recepcion = 0 THEN '-'
						ELSE CAST(tamano_maximo_mb AS CHAR)
					END AS tamano_maximo_mb
					FROM omega.ws_file_config
					WHERE activo = 1;
							";
// $result = mysqli_query($link, $queryRecepcion);

// if($result){
// 	while($row = mysqli_fetch_assoc($result)){
// 		// Procesa cada fila (por ejemplo, muestra en HTML)
// 		echo "ID:" . $row['tipo_archivo'] . " - Categoria: " . $row['categoria'] . " - Permitir Recepción: " . $row['permitido_recepcion'] . " - Tamaño Máximo: " . $row['tamano_maximo_mb'] .  "<br>";
// 	}
// }else{
// 	echo " Error ejecutando el query". mysqli_error($link);
// }

$queryEnvio = "SELECT tipo_archivo, categoria, CASE  
			WHEN permitido_envio = 1 THEN 'Si'
			WHEN permitido_envio = 0 THEN 'No'
			ELSE 'Error'
		END AS permitido_envio,
		CASE 
			WHEN permitido_envio = 0 THEN '-'
			ELSE CAST(tamano_maximo_mb AS CHAR)
		END AS tamano_maximo_mb
		FROM omega.ws_file_config
		WHERE activo = 1;
		";
$result = mysqli_query($link, $queryEnvio);

// if($result){
// 	while($row = mysqli_fetch_assoc($result)){
// 		// Procesa cada fila (por ejemplo, muestra en HTML)
// 		echo "ID:" . $row['tipo_archivo'] . " - Ruta: " . $row['categoria'] . " - Permitir Envío: " . $row['permitido_envio'] . " - Tamaño Máximo: " . $row['tamano_maximo_mb'] .  "<br>";
// 	}
// }else{
// 	echo " Error ejecutando el query". mysqli_error($link);
// }

?>

<!-- MODAL info whatsapp -->
<div class="modal fade" id="ws_info" tabindex="-1" role="dialog" aria-labelledby="myModalLabel1"> 
 <div class="modal-dialog" role="document" style="width:55%; max-width: 800px;">
   <div class="modal-content">
	   <div class="modal-body" style="padding: 20px;">
		   <!-- Header con logo y versión -->
		   <div class="row" style="margin-bottom: 30px; align-items: center;">
			   <!-- <div class="col-md-2">
				   <img src="./imagenes/esfera_gris.png" width="50" height="50" style="border-radius: 50%; box-shadow: 0 4px 8px rgba(0,0,0,0.1);">
			   </div> -->
			   <!-- <div class="col-md-7">
				   <img src="./imagenes/omega_letras.png" width="200" height="45" style="margin-bottom: 0px;">
				   <br>
			   </div> -->
			   	<button type="button" class="close" data-dismiss="modal" aria-label="Close" style="color: #FF6600; opacity: 0.8;">
					<span aria-hidden="true">&times;</span>
				</button>
		   </div>
		   

		   <!-- Pestañas mejoradas con diseño ovalado -->
		   <div style="text-align: center; margin-bottom: 50px;">
			   <div style="display: inline-flex; background: #f0f0f0; border-radius: 50px; padding: 6px; box-shadow: inset 0 2px 4px rgba(0,0,0,0.1);">
				   <a class="nav-link active tab-oval" id="recepcion-tab" data-toggle="tab" href="#recepcion" role="tab" 
					  aria-controls="recepcion" aria-selected="true" 
					  style="background: linear-gradient(135deg, #FF6600 0%, #CC5200 100%); color: white; 
					         border-radius: 50px; padding: 12px 30px; margin: 0 4px; 
					         text-decoration: none; font-weight: 600; font-size: 14px;
					         transition: all 0.3s ease; box-shadow: 0 4px 12px rgba(255, 102, 0, 0.3);
					         border: 2px solid #FF6600;">
					   Para Recepción
				   </a>
				   <a class="nav-link tab-oval" id="envio-tab" data-toggle="tab" href="#envio" role="tab" 
					  aria-controls="envio" aria-selected="false"
					  style="background: transparent; color: #666; 
					         border-radius: 50px; padding: 12px 30px; margin: 0 4px; 
					         text-decoration: none; font-weight: 600; font-size: 14px;
					         transition: all 0.3s ease; border: 2px solid transparent;">
					   Para Envío
				   </a>
			   </div>
		   </div>

			   <div class="tab-content" id="tabWhatsappContent" style="min-height: 400px; position: relative; ">
				   <!-- Pestaña Recepción -->
				   <div class="tab-pane fade show active" id="recepcion" role="tabpanel" aria-labelledby="recepcion-tab" style="position: absolute; top: 0; left: 0; right: 0;">
					   <div style="background: #f8f9fa; border-radius: 8px; padding: 20px;">
						   <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 15px;">
							   <h5 style="color: #FF6600; margin: 0; font-weight: 600;">
								   <i class="fa fa-download" style="margin-right: 8px;"></i>
								   Archivos que pueden recibir los agentes por whatsapp
							   </h5>
							   <!-- Botón Descargar de recepción -->
							   <button type="button" class="btn btn-sm" id="descargarRecepcion" style="background: #FF6600; color: white; border: none; padding: 8px 16px; border-radius: 6px; font-weight: 600;">
								   <i class="fa fa-download" style="margin-right: 5px;"></i>
								   Descargar
							   </button>
						   </div>
						   <div style="max-height: 300px; overflow-y: auto;">
								<table class="table table-hover" id="tablaRecepcion" style="background: white; border-radius: 6px; overflow: hidden; box-shadow: 0 2px 4px rgba(0,0,0,0.1); margin: 0;">
									<thead style="background: linear-gradient(135deg, #FF6600 0%, #CC5200 100%); color: white; overflow-y: auto;">
										<tr>
											<th style="border: none; padding: 10px;">Extensión</th>
											<th style="border: none; padding: 10px;">Categoría</th>
											<th style="border: none; padding: 10px;">Permite Recepción</th>
											<th style="border: none; padding: 10px;">Tamaño máximo</th>
										</tr>
									</thead>
										<tbody style="">
										<?php
										if($resultRecepcion = mysqli_query($link, $queryRecepcion)){
											while($row = mysqli_fetch_assoc($resultRecepcion)){
												//$extColor = ($row['permitido_recepcion'] === 'No') ? '#888' : '#FF6600';
												$extColor = '#888'; // default 
												// Determinar color badge según categoría (puedes personalizar según tus categorías)
												$badgeBg = '#6c757d'; // default
												//if ($row['categoria'] == 'Imagen') $badgeBg = '#17a2b8';

												// Color para permiso recepción
												$permiteColor = ($row['permitido_recepcion'] === 'Si') ? '#28a745' : '#dc3545';
												$permiteSymbol = ($row['permitido_recepcion'] === 'Si') ? '✓' : '✗';

												echo '<tr style="transition: all 0.3s ease;">';
												echo '<td style="padding: 10px; font-family: monospace; font-weight: bold; color: '.$extColor.';">' . htmlspecialchars($row['tipo_archivo']) . '</td>';
												echo '<td style="padding: 10px;"><span class="badge" style="background: '.$badgeBg.'; color: white;">' . htmlspecialchars($row['categoria']) . '</span></td>';
												echo '<td style="padding: 10px; color: '.$permiteColor.'; font-weight: bold;">' . $permiteSymbol . ' ' . $row['permitido_recepcion'] . '</td>';
												echo '<td style="padding: 10px; font-weight: bold;">' . htmlspecialchars($row['tamano_maximo_mb']) . '</td>';
												echo '</tr>';
											}
										} else {
											echo '<tr><td colspan="4">Error ejecutando consulta: ' . mysqli_error($link) . '</td></tr>';
										}
										?>
										</tbody>
								</table>
						   </div>

					   </div>
				   </div>

				   <!-- Pestaña Envío -->
				   <div class="tab-pane fade" id="envio" role="tabpanel" aria-labelledby="envio-tab" style="position: absolute; top: 0; left: 0; right: 0;">
					   <div style="background: #f8f9fa; border-radius: 8px; padding: 20px;">
						   <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 15px;">
							   <h5 style="color: #FF6600; margin: 0; font-weight: 600;">
								   <i class="fa fa-upload" style="margin-right: 8px;"></i>
								   Archivos que pueden enviar los agentes por whatsapp
							   </h5>
							   <!-- Botón Descargar de envío -->
							   <button type="button" id="descargarEnvio" class="btn btn-sm" style="background: #FF6600; color: white; border: none; padding: 8px 16px; border-radius: 6px; font-weight: 600;">
								   <i class="fa fa-download" style="margin-right: 5px;"></i>
								   Descargar
							   </button>
						   </div>
						   <div style="max-height: 300px; overflow-y: auto;">
								<table class="table table-hover" id="tablaEnvio" style="background: white; border-radius: 6px; overflow: hidden; box-shadow: 0 2px 4px rgba(0,0,0,0.1); margin: 0;">
									<thead style="background: linear-gradient(135deg, #FF6600 0%, #CC5200 100%); color: white;">
										<tr>
											<th style="border: none; padding: 10px;">Extensión</th>
											<th style="border: none; padding: 10px;">Categoría</th>
											<th style="border: none; padding: 10px;">Permite Envío</th>
											<th style="border: none; padding: 10px;">Tamaño máximo</th>
										</tr>
									</thead>
										<tbody>
										<?php
										if($resultEnvio = mysqli_query($link, $queryEnvio)){
											while($row = mysqli_fetch_assoc($resultEnvio)){
												//$extColor = ($row['permitido_envio'] === 'No') ? '#888' : '#FF6600';
												$extColor = '#888'; // default

												// Determinar color badge según categoría (igual que antes)
												$badgeBg = '#6c757d'; // default
												//if ($row['categoria'] == 'Imagen') $badgeBg = '#17a2b8';

												// Color para permiso envío
												$permiteColor = ($row['permitido_envio'] === 'Si') ? '#28a745' : '#dc3545';
												$permiteSymbol = ($row['permitido_envio'] === 'Si') ? '✓' : '✗';

												echo '<tr style="transition: all 0.3s ease;">';
												echo '<td style="padding: 10px; font-family: monospace; font-weight: bold; color: '.$extColor.';">' . htmlspecialchars($row['tipo_archivo']) . '</td>';
												echo '<td style="padding: 10px;"><span class="badge" style="background: '.$badgeBg.'; color: white;">' . htmlspecialchars($row['categoria']) . '</span></td>';
												echo '<td style="padding: 10px; color: '.$permiteColor.'; font-weight: bold;">' . $permiteSymbol . ' ' . $row['permitido_envio'] . '</td>';
												echo '<td style="padding: 10px; font-weight: bold;">' . htmlspecialchars($row['tamano_maximo_mb']) . '</td>';
												echo '</tr>';
											}
										} else {
											echo '<tr><td colspan="4">Error ejecutando consulta: ' . mysqli_error($link) . '</td></tr>';
										}
										?>
										</tbody>
								</table>
						   </div>
					   </div>
				   </div>
			   </div>
		   </div>
		 	<div class="modal-footer" style="background: #f8f9fa; border-top: 1px solid #dee2e6; border-radius: 0 0 12px 12px; padding: 15px 30px;">
		   		<button type="button" class="btn" data-dismiss="modal" style="background: #6c757d; border: none; padding: 8px 20px; color: white;">Cerrar</button>
	   		</div>
	   </div>
   </div>
 </div>
</div>

<script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf-autotable/3.7.0/jspdf.plugin.autotable.min.js"></script>

<script>
document.addEventListener('DOMContentLoaded', function () {
	// Descargar tabla de Recepción
	var btnRecepcion = document.getElementById('descargarRecepcion');
	if (btnRecepcion) {
		btnRecepcion.addEventListener('click', function () {
			// Generar PDF para la tabla de Recepción con encabezado coloreado
			var doc = new window.jspdf.jsPDF();

			// Dibujar un rectángulo naranja como fondo del título y escribir el título en blanco
			var title = 'Archivos que pueden recibir los agentes';
			var margin = 14;
			var headerY = 10;
			var headerHeight = 12;
			var pageWidth = doc.internal.pageSize.getWidth();
			doc.setFillColor(255, 102, 0); // naranja
			doc.rect(margin, headerY, pageWidth - margin * 2, headerHeight, 'F');
			doc.setTextColor(255, 255, 255); // blanco
			doc.setFontSize(12);
			try { doc.setFont(undefined, 'bold'); } catch (e) { /* no todos los entornos soportan setFont con estilo */ }
			doc.text(title, margin + 4, headerY + headerHeight - 3);

			// Preparar la tabla justo debajo del encabezado
			var startY = headerY + headerHeight + 6;

			doc.setTextColor(0, 0, 0); // volver a negro para el contenido
			doc.autoTable({
				html: '#tablaRecepcion',
				startY: startY,
				theme: 'striped',
				headStyles: { fillColor: [255, 102, 0], textColor: 255, fontStyle: 'bold' },
				styles: { cellPadding: 2, fontSize: 10 },
				// Columnas: 0 = Extensión, 1 = Categoría, 2 = Permite, 3 = Tamaño
				columnStyles: {
					0: { font: 'courier', fontStyle: 'bold' },
					1: { halign: 'center' },
					2: { halign: 'center' },
					3: { halign: 'right' }
				},
				didParseCell: function (data) {
					// Normalizar texto crudo: soportar celdas DOM y limpiar cadenas como "'  S i"
					if (data && data.cell) {
						var rawVal = data.cell.raw;
						var raw = '';
						if (rawVal && typeof rawVal === 'object' && (rawVal.nodeType === 1 || rawVal.nodeType === 3)) {
							raw = (rawVal.textContent || rawVal.innerText || '').trim();
						} else {
							raw = String(rawVal || '').trim();
						}
						raw = raw.replace(/^'+\s*/,'');
						raw = raw.replace(/S\s+i/ig, 'Si');
						raw = raw.replace(/\s+/g, ' ').trim();

						// Aplicar color y texto para 'Si'/'Sí' y 'No' en la columna Permite
						if (data.section === 'body' && data.column.index === 2) { // "Permite Recepción"
							if (/si/i.test(raw) || /sí/i.test(raw)) {
								data.cell.styles.textColor = [40, 167, 69]; // verde
								data.cell.text = "Sí";
							} else if (/no/i.test(raw)) {
								data.cell.styles.textColor = [220, 53, 69]; // rojo
								data.cell.text = "No";
							} else {
								data.cell.text = raw;
							}
						}
						// Formatear la columna Tamaño para que solo muestre números
						if (data.section === 'body' && data.column.index === 3) {
							var size = raw.replace(/[^0-9\.]/g, '');
							if (size.length > 0) data.cell.text = size;
						}
					}
				}
			});
			doc.save('TablaRecepcion.pdf');
		});
	} else {
		console.warn('Botón #descargarRecepcion no encontrado en el DOM');
	}

	// Descargar tabla de Envío
	var btnEnvio = document.getElementById('descargarEnvio');
	if (btnEnvio) {
		btnEnvio.addEventListener('click', function () {
			// Generar PDF para la tabla de Envío con encabezado coloreado
			var doc = new window.jspdf.jsPDF();

			// Dibujar encabezado naranja y escribir título en blanco
			var title = 'Archivos que pueden enviar los agentes';
			var margin = 14;
			var headerY = 10;
			var headerHeight = 12;
			var pageWidth = doc.internal.pageSize.getWidth();
			doc.setFillColor(255, 102, 0);
			doc.rect(margin, headerY, pageWidth - margin * 2, headerHeight, 'F');
			doc.setTextColor(255, 255, 255);
			doc.setFontSize(12);
			try { doc.setFont(undefined, 'bold'); } catch (e) { }
			doc.text(title, margin + 4, headerY + headerHeight - 3);

			// Iniciar la tabla debajo del encabezado
			var startY = headerY + headerHeight + 6;
			doc.setTextColor(0, 0, 0);
			doc.autoTable({
				html: '#tablaEnvio',
				startY: startY,
				theme: 'striped',
				headStyles: { fillColor: [255, 102, 0], textColor: 255, fontStyle: 'bold' },
				styles: { cellPadding: 2, fontSize: 10 },
				columnStyles: {
					0: { font: 'courier', fontStyle: 'bold' },
					1: { halign: 'center' },
					2: { halign: 'center' },
					3: { halign: 'right' }
				},
				didParseCell: function (data) {
					// Normalizar texto y limpiar cadenas raras
					if (data && data.cell) {
						var rawVal = data.cell.raw;
						var raw = '';
						if (rawVal && typeof rawVal === 'object' && (rawVal.nodeType === 1 || rawVal.nodeType === 3)) {
							raw = (rawVal.textContent || rawVal.innerText || '').trim();
						} else {
							raw = String(rawVal || '').trim();
						}
						raw = raw.replace(/^'+\s*/,'');
						raw = raw.replace(/S\s+i/ig, 'Si');
						raw = raw.replace(/\s+/g, ' ').trim();
						if (data.section === 'body' && data.column.index === 2) { // "Permite Envío"
							if (/si/i.test(raw) || /sí/i.test(raw)) {
								data.cell.styles.textColor = [40, 167, 69]; // verde
								data.cell.text = "Sí";
							} else if (/no/i.test(raw)) {
								data.cell.styles.textColor = [220, 53, 69]; // rojo
								data.cell.text = "No";
							} else {
								data.cell.text = raw;
							}
						}
						if (data.section === 'body' && data.column.index === 3) {
							var size = raw.replace(/[^0-9\.]/g, '');
							if (size.length > 0) data.cell.text = size;
						}
					}
				}
			});
			doc.save('TablaEnvio.pdf');
		});
	} else {
		console.warn('Botón #descargarEnvio no encontrado en el DOM');
	}
});
</script>


<style>
/* Estilos adicionales para el modal WhatsApp */

/* Botones ovalados de pestañas */
#ws_info .tab-oval.active {
	background: linear-gradient(135deg, #FF6600 0%, #CC5200 100%) !important;
	color: white !important;
	border: 2px solid #FF6600 !important;
	box-shadow: 0 4px 12px rgba(255, 102, 0, 0.3) !important;
	transform: scale(1.05);
}

#ws_info .tab-oval:not(.active) {
	background: transparent !important;
	color: #666 !important;
	border: 2px solid transparent !important;
	box-shadow: none !important;
}

#ws_info .tab-oval:hover {
	background: linear-gradient(135deg, #FF8833 0%, #FF6600 100%) !important;
	color: white !important;
	border: 2px solid #FF6600 !important;
	box-shadow: 0 6px 16px rgba(255, 102, 0, 0.4) !important;
	transform: scale(1.02);
}

#ws_info .tab-oval:not(.active):hover {
	background: rgba(255, 102, 0, 0.1) !important;
	color: #FF6600 !important;
	border: 2px solid #FF6600 !important;
	transform: scale(1.02);
}

#ws_info .table tbody tr:hover {
	background: #fff3e6 !important;
	transform: scale(1.01);
}

#ws_info .modal-content {
	border: none;
	border-radius: 12px;
	box-shadow: 0 10px 30px rgba(0,0,0,0.3);
}

/* Asegurar que el contenido de las pestañas esté alineado */
#ws_info .tab-pane {
	opacity: 0;
	transition: opacity 0.3s ease-in-out;
}

#ws_info .tab-pane.active {
	opacity: 1;
}

/* Botones de descarga con hover effect */
#ws_info button:hover {
	background: #CC5200 !important;
	transform: translateY(-1px);
	box-shadow: 0 4px 8px rgba(255, 102, 0, 0.3);
}
</style>

<script>
// JavaScript para manejar el estado activo de los botones ovalados
$(document).ready(function() {
	// Manejar clic en pestañas ovaladas
	$('#ws_info .tab-oval').on('click', function(e) {
		e.preventDefault();
		
		// Remover clase active de todos los botones
		$('#ws_info .tab-oval').removeClass('active');
		$('#ws_info .tab-oval').attr('aria-selected', 'false');
		
		// Agregar clase active al botón clickeado
		$(this).addClass('active');
		$(this).attr('aria-selected', 'true');
		
		// Manejar el contenido de las pestañas
		var target = $(this).attr('href');
		$('#ws_info .tab-pane').removeClass('show active');
		$(target).addClass('show active');
	});
});
</script>
</style>
</head>