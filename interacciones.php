<?php
session_name('omegacrm');
session_start();

include($_SERVER['DOCUMENT_ROOT']."/config_omega.php");
include './user_status.php';
include './functions/testing.php';
include './fuentes.php';
include './emojis.php'; // Sistema de emojis

// Función para verificar si las notificaciones están habilitadas
function verificarNotificacionesHabilitadas() {
    global $server, $db_user, $db_pass;
    
    $link_omega = mysqli_connect($server, $db_user, $db_pass, "omega");
    
    if (!$link_omega) {
        write_log("ERROR: No se pudo conectar a la base de datos omega para verificar notificaciones: " . mysqli_connect_error());
        return true; // Por defecto habilitadas si hay error de conexión
    }
    
    $query = "SELECT valor FROM omega.interacciones WHERE tipo_interaccion = '2' AND categoria = '13'";
    write_log("VERIFICANDO NOTIFICACIONES: " . $query);
    
    $result = mysqli_query($link_omega, $query);
    
    if ($result && mysqli_num_rows($result) > 0) {
        $row = mysqli_fetch_assoc($result);
        $notificaciones_habilitadas = ($row['valor'] == '1');
        mysqli_free_result($result);
        mysqli_close($link_omega);
        
        write_log("NOTIFICACIONES " . ($notificaciones_habilitadas ? "HABILITADAS" : "DESHABILITADAS"));
        return $notificaciones_habilitadas;
    } else {
        // Si no existe el registro, crear uno por defecto (habilitado)
        $insert_query = "INSERT INTO omega.interacciones (tipo_interaccion, categoria, valor) VALUES ('2', '13', '1') ON DUPLICATE KEY UPDATE valor = valor";
        mysqli_query($link_omega, $insert_query);
        
        mysqli_close($link_omega);
        write_log("NOTIFICACIONES: Registro no encontrado, creado por defecto (HABILITADAS)");
        return true;
    }
}

write_log(print_r($_SESSION, true));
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

//echo $_SESSION['nombre_cliente_cl'];
$sEjecutivo = $_SESSION['nombre'];
$idagente = $_SESSION['idagente'];
$sAnexo = $_SESSION['anexo'];
$sFecha2 = date ("d-m-Y");
$table="outbound";

$id_random=date("Ymdhis").rand(1,1000000).rand(1,1000000);
write_log("ID RANDOM :".$id_random);
//echo 'CLIENTE OMEGA='.$cliente_omega;
	
// Obtengo los colores y otros parametros del chat	
 $texto = "SELECT * FROM omega.chat_config WHERE sitio = 2";
 write_log("$texto");

 $result = mysqli_query($link, $texto);
 $fila = mysqli_fetch_array($result);
 
 // Verificar que se obtuvieron datos
 if ($fila) {
     $color_chat_cliente = $fila['color_chat_cliente'];
     $color_chat_agente = $fila['color_chat_agente'];
     $tipo_fuente = $fila['tipo_fuente'];
     $color_fuente = $fila['color_fuente'];
     $tamano_fuente = $fila['tamano_fuente'];
     $titulo = $fila['titulo'];
     $img_logo = $fila['img_logo'];
     $img_cierre = $fila['img_cierre'];
     $width_logo = $fila['width_logo'];
     $height_logo = $fila['height_logo'];
     $fuente_titulo = $fila['fuente_titulo'];
     $color_linea = $fila['color_linea'];
     $color_botones = $fila['color_botones'];
     $color_boton_enviar = $fila['color_boton_enviar'];
     $color_cabecera = $fila['color_cabecera'];
     $color_border_focus = $fila['border_color_focus'];
     $color_borde_cuadro_escritura = '#DADADA';$fila['color_borde_cuadro_escritura'];
     $alto_cuadro_escritura = $fila['alto_cuadro_escritura'];
 } else {
     // Valores por defecto si no se encuentran configuraciones
     $color_chat_cliente = '#E6F3FF';
     $color_chat_agente = '#F0F0F0';
     $tipo_fuente = 'Arial';
     $color_fuente = '#000000';
     $tamano_fuente = '12';
     $titulo = 'Chat';
     $img_logo = '';
     $img_cierre = '';
     $width_logo = '100';
     $height_logo = '50';
     $fuente_titulo = 'Arial';
     $color_linea = '#CCCCCC';
     $color_botones = '#ffb700ff';
     $color_boton_enviar = '#6c7b59ff';
     $color_cabecera = '#F8F9FA';
     $color_border_focus = '#ffb700ff';
     $color_borde_cuadro_escritura = '#DADADA';
     $alto_cuadro_escritura = '100';
 }	
?>

<link href="./css/bootstrap.min.css" rel="stylesheet">
<!-- <link href="./css/email_inb.css?v=<?PHP echo $version;?>" rel="stylesheet"> -->
<link href="./css/font-awesome.min.css" rel="stylesheet">
<script src="./tinymce/tinymce.min.js"></script>	

<script>
	// === SISTEMA DE DEBUG INTEGRADO ===
	const DEBUG_MODE = false; // Cambiar a false para producción

	function debugLog(...args) {
		if (DEBUG_MODE) {
			console.log('[DEBUG]', ...args);
		}
	}

	function debugInfo(...args) {
		if (DEBUG_MODE) {
			console.info('[INFO]', ...args);
		}
	}

	function debugWarn(...args) {
		if (DEBUG_MODE) {
			console.warn('[WARN]', ...args);
		}
	}

	function debugError(...args) {
		if (DEBUG_MODE) {
			console.error('[ERROR]', ...args);
		}
	}

	// Logger avanzado
	const Logger = {
		debug: (msg, module = 'general') => DEBUG_MODE && console.log(`[${module.toUpperCase()}]`, msg),
		info: (msg, module = 'general') => DEBUG_MODE && console.info(`[INFO][${module.toUpperCase()}]`, msg),
		warn: (msg, module = 'general') => DEBUG_MODE && console.warn(`[WARN][${module.toUpperCase()}]`, msg),
		error: (msg, module = 'general') => DEBUG_MODE && console.error(`[ERROR][${module.toUpperCase()}]`, msg)
	};

	// === FIN SISTEMA DE DEBUG ===
</script>

<link href="./css/interacciones.css" rel="stylesheet">	
<!-- <link href="./css/email_outbound.css" rel="stylesheet">-->

<link href="./css/bootstrap-tagsinput-typeahead.css" rel="stylesheet" >
<link href="./css/bootstrap-tagsinput.css" rel="stylesheet" >
<link href="./css/theme_typehead.css" rel="stylesheet" >	
<!--<link href="./css/email_inb_resp.css" rel="stylesheet">	-->
</head>

<style>
.degradado3 {/* Permalink - use to edit and share this gradient: http://colorzilla.com/gradient-editor/#e5e5e5+-1,e5e5e5+0,f9f9f9+28,f1f1f1+52,f1f1f1+65,f1f1f1+70,d1d1d1+100,ffffff+100 */
background: rgb(229,229,229); /* Old browsers */
background: -moz-linear-gradient(top,  rgba(229,229,229,1) -1%, rgba(229,229,229,1) 0%, rgba(249,249,249,1) 28%, rgba(241,241,241,1) 52%, rgba(241,241,241,1) 65%, rgba(241,241,241,1) 70%, rgba(209,209,209,1) 100%, rgba(255,255,255,1) 100%); /* FF3.6-15 */
background: -webkit-linear-gradient(top,  rgba(229,229,229,1) -1%,rgba(229,229,229,1) 0%,rgba(249,249,249,1) 28%,rgba(241,241,241,1) 52%,rgba(241,241,241,1) 65%,rgba(241,241,241,1) 70%,rgba(209,209,209,1) 100%,rgba(255,255,255,1) 100%); /* Chrome10-25,Safari5.1-6 */
background: linear-gradient(to bottom,  rgba(229,229,229,1) -1%,rgba(229,229,229,1) 0%,rgba(249,249,249,1) 28%,rgba(241,241,241,1) 52%,rgba(241,241,241,1) 65%,rgba(241,241,241,1) 70%,rgba(209,209,209,1) 100%,rgba(255,255,255,1) 100%); /* W3C, IE10+, FF16+, Chrome26+, Opera12+, Safari7+ */
filter: progid:DXImageTransform.Microsoft.gradient( startColorstr='#e5e5e5', endColorstr='#ffffff',GradientType=0 ); /* IE6-9 */
}
	
.badge1 {
    position:relative;
}
	
.badge1[data-badge]:after {
    content:attr(data-badge);
    position:absolute;
    top:-20px;
    right:-3px;
    font-size:.7em;
    background:#f76816;
    color:white;
    width:25px;height:25px;
    text-align:center;
    line-height:24px;
    border-radius:50%;
    box-shadow:0 0 1px #333;
}
	
.badge2 {
    position:relative;
}
	
.badge2[data-badge]:after {
    content:attr(data-badge);
    position:absolute;
    top:2px;
    right:2px;
    font-size:.7em;
	font: Arial;
	font-weight: bold;
    background:#EB8218;
    color:white;
    width:20px;height:20px;
    text-align:center;
    line-height:24px;
    border-radius:50%;
    box-shadow:0 0 1px #333;
}

/* Estilos para mejorar la visualización de emails e imágenes */
#texto_email img {
    max-width: 100% !important;
    height: auto !important;
    border-radius: 4px;
    border: 1px solid #ddd;
    margin: 5px 0;
    display: block;
    cursor: pointer;
}

/* #attach_correo img {
    max-width: 100px !important;
    max-height: 75px !important;
    border: 1px solid #ddd;
    border-radius: 4px;
    margin: 2px;
    cursor: pointer;
    transition: transform 0.2s ease;
}

#attach_correo img:hover {
    transform: scale(1.1);
    border-color: #ff850ba6;
} */

.email-attachment {
    display: inline-block;
    margin: 5px;
    text-align: center;
}

.email-attachment small {
    display: block;
    margin-top: 2px;
    color: #666;
    font-size: 11px;
}

/* Mejorar el scroll del contenido del email */
#texto_email {
    word-wrap: break-word;
    overflow-wrap: break-word;
}

#texto_email table {
    max-width: 100%;
    border-collapse: collapse;
}

#texto_email table td, #texto_email table th {
    word-break: break-word;
}	

/* Estilos para el botón unificado de archivos */
.file-upload-container {
    position: relative;
    display: inline-flex;
    align-items: center;
    justify-content: center;
}

.file-upload-container div {
    transition: all 0.3s ease;
}

.file-upload-container div:hover {
    background: #e9ecef !important;
    transform: scale(1.1);
    box-shadow: 0 2px 4px rgba(0,0,0,0.1);
}

.file-upload-container div:hover svg {
    stroke: #007bff;
}

.file-upload-container div:active {
    transform: scale(0.95);
}

#upload-status, #upload-status-rrss {
    font-family: Arial, sans-serif;
    font-weight: bold;
    padding: 3px 8px;
    border-radius: 12px;
    background: rgba(255, 255, 255, 0.9);
    transition: all 0.3s ease;
    display: inline-block;
    max-width: 400px;
    word-wrap: break-word;
}

/* Estilos para conversaciones de email */
.email-conversation {
    border-left: 4px solid #17a2b8 !important;
    background: linear-gradient(90deg, rgba(23, 162, 184, 0.05) 0%, transparent 100%) !important;
}

.email-conversation:hover {
    background: linear-gradient(90deg, rgba(23, 162, 184, 0.1) 0%, rgba(23, 162, 184, 0.02) 100%) !important;
}

.email-conversation .badge {
    animation: pulse-conversation 2s infinite;
}

@keyframes pulse-conversation {
    0% { transform: scale(1); opacity: 1; }
    50% { transform: scale(1.05); opacity: 0.8; }
    100% { transform: scale(1); opacity: 1; }
}

.contenedor
{
    display:flex;
    justify-content: space-between;
}

.contenido1{
		height:auto;
		width:30%;
		float:left;
		/* border-left: 2px solid #D8D9DD;
		border-bottom: 2px solid #D8D9DD;
		border-radius: 0px 0px 0px 0px; */
		height:500px;
}
	
.contenido2{
		height:auto;
		width:45%;
		float:left;
		/*margin-left:25px;*/
		/* border-left: 2px solid #D8D9DD;
		border-bottom: 2px solid #D8D9DD;  */
		border-radius: 0px 0px 0px 0px;
		height:500px;
}

.contenido3{
		height:auto;
		width:25%;
		float:right;
/*
		border-left: 2px solid #D8D9DD;
		border-bottom: 2px solid #D8D9DD; */
		border-radius: 0px 0px 0px 0px; 
		height:500px;
}

.modal.left .modal-dialog,
.modal.right .modal-dialog {
		position: fixed;
		margin: auto;
		max-width: 100%;/*width: 320px;*/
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
/*
.chat-bubble-bot { 
    background-color:#EFEFEF;
    border:0px solid #EFEFEF; // desactive el borde para que se vea mas limpio 
	font-family: Arial; font-size: 13px; color:	#6A6A6A;
    line-height:1.3em;  
    margin:3px 15px;   // superior | costados 
    padding:7px;   
    position:relative; 
    left: 5px; 
    width:85%;   
    -moz-border-radius:4px;  
    -webkit-border-radius:5px;   
    -moz-box-shadow:0 0 0px #888888;   // estos le dan la sombra, esta desactivada 
    -webkit-box-shadow:0 0 0px #888888; // estos le dan la sombra, esta desactivada
 } 
	
.chat-bubble-ag { 
    background-color:#FFE5D1;
    border:0px solid #FFE5D1; // desactive el borde para que se vea mas limpio  
	font-family: Arial; font-size: 13px; color:	#6A6A6A;
    line-height:1.3em;  
    margin:3px 15px;   // superior | costados 
    padding:7px;   
    position:relative; 
    width:85%;
	// width: fit-content;
	// block-size: fit-content;
    -moz-border-radius:4px;  
    -webkit-border-radius:5px;   
    -moz-box-shadow:0 0 0px #888888;   // estos le dan la sombra, esta desactivada 
    -webkit-box-shadow:0 0 0px #888888; // estos le dan la sombra, esta desactivada 
 } 
	
.chat-bubble-arrow-bot {   
    border-color: #EFEFEF #EFEFEF transparent transparent; 
    border-style: solid solid solid solid;   
    border-width: 10px 10px 10px 10px;
    height:0;  
    width:0;   
    position:absolute;   
    bottom:45%;   
    left:-16px; 
}
.chat-bubble-arrow-ag {   
    border-color: #FFE5D1 transparent transparent #FFE5D1; 
    border-style: solid solid solid solid;   
    border-width: 10px 10px 10px 10px;  
    height:0;  
    width:0;   
    position:absolute;   
    bottom:58%;   
    right:-16px; 
}	
*/
	
/* estilo para las burbujas de los mensajes de cliente */		
.chat-bubble-cliente { 
    background-color: #F3F3F3;
    border:0px solid #F3F3F3; /* desactive el borde para que se vea mas limpio  */
	font: Arial; font-size: 13px; color:#384042;
    line-height:1.3em;  /* interlineado?? */
	text-align: left;
    /*margin:7px 0px;   /* superior | costados */
	margin-top: 8px;
	margin-bottom: 8px;
	margin-left: 0; 
    margin-right: auto;
    padding:7px;   /* espacio entre el texto y el borde de la burbuja*/
    position:relative; 
    /*width:auto;*/
	display: block;
	width:85%;
	-moz-border-radius:13px;  
    -webkit-border-radius:14px;   
	border-top-left-radius: 0px;
    -moz-box-shadow:0 0 0px #888888;   /* estos le dan la sombra, esta desactivada */
    -webkit-box-shadow:0 0 0px #888888; /* estos le dan la sombra, esta desactivada */
 } 

 /* .chat-bubble-cliente p::before { 
  content : '';
  position: absolute;
  top: 0;
  right: -12px;
  width: 20px;
  height: 20px;
  background: linear-gradient(135deg, #dcf8c6 0%, #dcf8c6 50%, transparent 50%, transparent);
 }  */

		
.chat-bubble-ag { 
    background-color:#E8F5E9;
    border:0px solid #E8F5E9; /* desactive el borde para que se vea mas limpio  */
	font: Arial; font-size: 13px; color:#384042;
    line-height:1.3em;
	text-align: right;
    /*margin:8px 0px;   /* superior | costados */
    padding:7px;   
    position:inherit; 
	display: block;
    width:85%;
	margin-top: 8px;
	margin-bottom: 8px;
	margin-left: auto; 
    margin-right: 0;
	-moz-border-radius:13px;  
    -webkit-border-radius:14px;   
	border-top-right-radius: 0px;
    -moz-box-shadow:0 0 0px #888888;   /* estos le dan la sombra, esta desactivada */
    -webkit-box-shadow:0 0 0px #888888; /* estos le dan la sombra, esta desactivada */
 } 

.chat-bubble-sistema { 
    background-color: #6D6D6D;
    border:0px solid #6D6D6D; /* desactive el borde para que se vea mas limpio  */
	font: Arial; font-size: 13px; color:white;font-weight: bold;
    line-height:1.3em;  /* interlineado?? */
	text-align: center;
    /*margin:7px 0px;   /* superior | costados */
	margin-top: 8px;
	margin-bottom: 8px;
	margin-left: auto; 
    margin-right: auto;
    padding:7px;   /* espacio entre el texto y el borde de la burbuja*/
    position:relative; 
    /*width:auto;*/
	display: block;
	width:85%;
	-moz-border-radius:10px;  
    -webkit-border-radius:10px;   
	//border-top-left-radius: 0px;
    -moz-box-shadow:0 0 0px #888888;   /* estos le dan la sombra, esta desactivada */
    -webkit-box-shadow:0 0 0px #888888; /* estos le dan la sombra, esta desactivada */
 } 
	
.ventana_conversacion
{	
padding: 3px;
border-radius: 5px; 
width:600px;
overflow-x:hidden; 
overflow-y:initial;
height:400px;
margin-left:0px;
#background-color:#EFEFEF;
background-color:#FFFFFF;
-moz-border-radius:4px;  
-webkit-border-radius:5px;   
-moz-box-shadow:0 0 5px #A0A0A0;   /* estos le dan la sombra, esta desactivada */
-webkit-box-shadow:0 0 5px #A0A0A0; /* estos le dan la sombra, esta desactivada */	
}
	
	
/* titulos */	
table.dataTable th {
  font-family:Arial;font-size:12px;color:#666666; font-weight: bold; 
}
/* filas */		
table.dataTable td {
  font-family:Arial;font-size:12px;color:#666666;
}

/* Notificaciones Toast Elegantes */
.toast-container {
    position: fixed;
    top: 20px;
    right: 20px;
    z-index: 9999;
}

.toast-notification {
    background: linear-gradient(135deg, #FF860B 0%, #FFA54F 100%);
    color: white;
    padding: 16px 24px;
    border-radius: 8px;
    margin-bottom: 10px;
    min-width: 300px;
    box-shadow: 0 4px 12px rgba(0,0,0,0.15);
    transform: translateX(400px);
    transition: all 0.3s cubic-bezier(0.68, -0.55, 0.265, 1.55);
    display: flex;
    align-items: center;
    font-family: Arial, sans-serif;
    font-size: 14px;
    border-left: 4px solid rgba(255,255,255,0.3);
}

.toast-notification.success {
    background: linear-gradient(135deg, #FF860B 0%, #FFC107 100%);
}

.toast-notification.error {
    background: linear-gradient(135deg, #D94F00 0%, #FF6B2B 100%);
}

.toast-notification.warning {
    background: linear-gradient(135deg, #FFA54F 0%, #FFB84D 100%);
}

.toast-notification.info {
    background: linear-gradient(135deg, #E2D8D8 0%, #F5F0F0 100%);
	color: #333; /* Texto oscuro para legibilidad */
}

.toast-notification.show {
    transform: translateX(0);
}

.toast-icon {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    width: 24px;
    height: 24px;
    border-radius: 50%;
    background: rgba(255,255,255,0.2);
    margin-right: 12px;
    font-size: 14px;
    font-weight: bold;
    color: white;
    flex-shrink: 0;
}

.toast-message {
    flex: 1;
    font-weight: 500;
    line-height: 1.4;
}

.toast-close {
    margin-left: 12px;
    background: none;
    border: none;
    color: white;
    font-size: 18px;
    font-weight: bold;
    cursor: pointer;
    opacity: 0.7;
    transition: opacity 0.2s;
    user-select: none;
    flex-shrink: 0;
    width: 20px;
    height: 20px;
    display: flex;
    align-items: center;
    justify-content: center;
}

.toast-close:hover {
    opacity: 1;
}

@keyframes slideInOut {
    0% { transform: translateX(400px); opacity: 0; }
    10%, 90% { transform: translateX(0); opacity: 1; }
    100% { transform: translateX(400px); opacity: 0; }
}

.toast-notification.auto-hide {
    animation: slideInOut 4s ease-in-out forwards;
}
	
</style>

<script type="text/javascript">
var a = 1;
var e = 1;
var div = "";
var div_2 = "";
var id_div1="";
var id_div2="";
var interval_timer = null;
var interval_timer_2 = null;
var tablaDatos;
var call_event="";

// Variable para controlar si las notificaciones están habilitadas
var notificacionesHabilitadas = <?php echo verificarNotificacionesHabilitadas() ? 'true' : 'false'; ?>;
debugLog('Sistema de notificaciones:', notificacionesHabilitadas ? 'HABILITADO' : 'DESHABILITADO');	

// Función auxiliar para acceso seguro al DOM
function safeGetElement(elementId) {
	try {
		var element = document.getElementById(elementId);
		if (!element) {
			if (typeof debugWarn === 'function') {
				debugWarn('Element not found: ' + elementId);
			} else {
				console.warn('Element not found:', elementId);
			}
		}
		return element;
	} catch (e) {
		if (typeof debugError === 'function') {
			debugError('Error getting element: ' + elementId + ' ' + e);
		} else {
			console.error('Error getting element:', elementId, e);
		}
		return null;
	}
}

// Función para cerrar notificaciones de error
function closeNotification(notificationId) {
	var notification = document.getElementById(notificationId);
	if (notification) {
		notification.style.transition = "opacity 0.3s ease-out";
		notification.style.opacity = "0";
		setTimeout(function() {
			notification.remove();
		}, 300);
	}
}

// Función auxiliar para establecer propiedades de manera segura
function safeSetProperty(elementId, property, value) {
    try {
        var element = safeGetElement(elementId);
        if (element) {
            if (property === 'src') {
                element.src = value;
            } else if (property === 'innerHTML') {
                element.innerHTML = value;
            } else if (property === 'value') {
                element.value = value;
            } else if (property.startsWith('style.')) {
                var styleProp = property.substring(6);
                element.style[styleProp] = value;
            }
            return true;
        }
        return false;
    } catch (e) {
        console.error('Error setting property:', elementId, property, e);
        return false;
    }
}

// Funciones para notificaciones toast elegantes
function showToast(message, type = 'info', duration = 4000) {
    const container = document.getElementById('toast-container');
    if (!container) {
        console.error('Toast container not found');
        return;
    }

    // Crear el elemento de notificación
    const toast = document.createElement('div');
    toast.className = `toast-notification ${type}`;
    
    // Agregar icono según el tipo
    let icon = '';
    switch(type) {
        case 'success':
            icon = '✓';
            break;
        case 'error':
            icon = '✗';
            break;
        case 'warning':
            icon = '⚠';
            break;
        default:
            icon = 'ℹ';
    }
    
    toast.innerHTML = `
        <span class="toast-icon">${icon}</span>
        <span class="toast-message">${message}</span>
        <span class="toast-close" onclick="hideToast(this.parentElement)">×</span>
    `;
    
    // Agregar al contenedor
    container.appendChild(toast);
    
    // Mostrar con animación
    setTimeout(() => {
        toast.style.transform = 'translateX(0)';
        toast.style.opacity = '1';
    }, 100);
    
    // Auto-ocultar después del tiempo especificado
    setTimeout(() => {
        hideToast(toast);
    }, duration);
    
    return toast;
}

function showSuccessToast(message, duration = 4000) {
    if (!notificacionesHabilitadas) {
        debugLog('Notificación bloqueada (SUCCESS):', message);
        return null;
    }
    return showToast(message, 'success', duration);
}

function showErrorToast(message, duration = 4000) {
    if (!notificacionesHabilitadas) {
        debugLog('Notificación bloqueada (ERROR):', message);
        return null;
    }
    return showToast(message, 'error', duration);
}

function showWarningToast(message, duration = 4000) {
    if (!notificacionesHabilitadas) {
        debugLog('Notificación bloqueada (WARNING):', message);
        return null;
    }
    return showToast(message, 'warning', duration);
}

function showInfoToast(message, duration = 4000) {
    if (!notificacionesHabilitadas) {
        debugLog('Notificación bloqueada (INFO):', message);
        return null;
    }
    return showToast(message, 'info', duration);
}

function hideToast(toastElement) {
    if (toastElement) {
        toastElement.style.transform = 'translateX(400px)';
        toastElement.style.opacity = '0';
        
        setTimeout(() => {
            if (toastElement.parentElement) {
                toastElement.parentElement.removeChild(toastElement);
            }
        }, 300);
    }
}

// ===== FUNCIONES DE NOTIFICACIONES DEL SISTEMA =====
// Estas funciones SIEMPRE se muestran, independientemente de la configuración
// Son para errores críticos, validaciones obligatorias y advertencias del sistema

function showSystemErrorToast(message, duration = 6000) {
    debugLog('Notificación de sistema (ERROR):', message);
    return showToast(message, 'error', duration);
}

function showSystemWarningToast(message, duration = 5000) {
    debugLog('Notificación de sistema (WARNING):', message);
    return showToast(message, 'warning', duration);
}

function showSystemInfoToast(message, duration = 4000) {
    debugLog('Notificación de sistema (INFO):', message);
    return showToast(message, 'info', duration);
}

function showSystemAlert(message) {
    debugLog('Alert de sistema:', message);
    document.getElementById('alert_text').innerHTML = message;
    $("#modal_alert").modal("show");
}

// ===== FIN FUNCIONES DEL SISTEMA =====
	
function prueba_cierre()	
{	
   $('#modaldetalle1').modal('hide');
}
	
function ajax_atenciones_activas(listar)
{
   // debugLog('ajax_atenciones_activas');	
	
   $.ajax({
            url: './atenciones.php',
            data: {'idagente': <?php echo $idagente;?>, 'seleccion': listar}, // 3=todas las ya mostradas, 2=las que hay que agregar
            type: 'POST',
            success: function (response) 
	        {
            //debugLog(response);
			var i=0;	
            $.each(response,function (key, value) 
		    {
				i++;
				var id=value[0];
				var tipo_cola=value[2];
				var estado = value[3];
				//debugLog('ID('+id+')/TIPO_COLA('+tipo_cola+')/ESTADO2('+estado+')');
				switch (tipo_cola) 
				{
					  case 'A': 	//No hay ningún Ringing
									if (<?php echo $_SESSION['webrtc'];?>!=1)   
						            	$(".llamado").fadeOut("slow");
						
									break;					
					  case 'B': 	//Hay un evento Ringing
						            if (<?php echo $_SESSION['webrtc'];?>!=1)   
						                $(".llamado").fadeIn("slow");
									break;									
				      case '1': 	// voz
					  case '2': 	// email	
					  case '3': 	// chat
					  case '4': 	// whatsapp	
					  case '10': 	// facebook		
					  case '11': 	// Instagram			
					  case '9': 	// llamado de salida			
						            if ( (estado != '4') && (estado != '5') )
										var fDiv = document.getElementById("atenciones");
						            else
										var fDiv = document.getElementById("pendientes");
						
									var c=document.getElementById(value[0]);
									var result = fDiv.contains(c);

									if (!(result))
									{
										var creardiv = document.createElement("div");
										creardiv.innerHTML =value[1];
										creardiv.id = value[0];
										
										if ( (estado != '4') && (estado != '5') )
											document.getElementById("atenciones").append(creardiv);
						            	else
											document.getElementById("pendientes").append(creardiv);
										
										// Mostrar notificación según el tipo de cola
										switch (tipo_cola) {
											case '1': 	// voz
												showInfoToast('Nueva llamada telefónica recibida.');
												break;
											case '2': 	// email
												if ((estado != '4') && (estado != '5'))
													showSuccessToast('Nuevo correo electrónico recibido.');
												else
													showInfoToast('Correo electrónico pendiente disponible.');
												break;
											case '3': 	// chat
												showInfoToast('Nuevo chat recibido.');
												break;
											case '4': 	// whatsapp
												showInfoToast('Nuevo mensaje de WhatsApp recibido.');
												break;
											case '10': 	// facebook
												showInfoToast('Nuevo mensaje de Facebook recibido.');
												break;
											case '11': 	// Instagram
												showInfoToast('Nuevo mensaje de Instagram recibido.');
												break;
											case '9': 	// llamado de salida
												showInfoToast('Nueva llamada de salida asignada.');
												break;
										}
										
										var popup='<?php echo $_SESSION["popup"];?>';   
										//alert ('tipo_cola:'+tipo_cola); 
										if ((tipo_cola == '1') && (popup=='1'))
										{	
										    /*
											// PRUEBA MUNI STGO POST CREANDO PAGINA WEB Y REDIRECCIONANDO
										    ruta='./clientes/'+'<?php echo $_SESSION["nombre_sitio"];?>'+'/popup.php';
										    window.open(ruta, "popup");	
										    */
											
										   	debugLog("****POP UP");
											var ruta;
											ruta='./clientes/'+'<?php echo $_SESSION["nombre_sitio"];?>'+'/popup.php';
											//alert (ruta);
											$.ajax({
											url: ruta,
											data: {'idatencion': id}, 
											type: 'POST',
											success: function (response) 
											{
											   //alert (response);	
											   var ventana = window.open(response, '_blank');
											   ventana.blur()
											   ventana.focus()
											}
											});

										}
										
									}
									else
									{	
									  document.getElementById(id).innerHTML = value[1];
									}
									break;						             	
						
					  case '5':     // campaña asistida
					  case '6':		// campaña lista  
					  case '8':		// campaña progresiva 						      
						            //debugLog('id_inter_act:'+value[0]);
									var fDiv = document.getElementById("atenciones");					
									var c=document.getElementById(value[0]);
									var result = fDiv.contains(c);
									if (!(result))
									{
										//debugLog('No encontrado');
										var creardiv = document.createElement("div");
										creardiv.innerHTML =value[1];
										creardiv.id = value[0];
										document.getElementById("atenciones").append(creardiv);
									}	
						            //else
									//	debugLog('Ya Existía!!!');
						
						            /*
      								var id_atencion= 'a_'+value[0]; 
									document.getElementById(id_atencion).click();
						            */ 
									break;
						
				       case '7':	// Cierra Interaccion
									var fDiv = document.getElementById("atenciones");
									var c=document.getElementById(value[0]); // remuevo esa interacción
									var result = fDiv.contains(c);
									if (result)
									{
										var id=document.getElementById("uc_id_interacciones_activas").value;
										if (id == value[0])
											limpiar_todo();
										fDiv.removeChild(c); //first check on which node your required node
										
										clearInterval(interval_timer_2);
									}
									break;		
				}
			 });
				
			}
 });				
}
	
	
//linea que hace que se refreseque la pagina cada segundo
setInterval(function(){ajax_atenciones_activas(2);}, 1000);
	
function abrir_detalle()	
{
	$.post('detalle_atenciones.php', { cod: 'y123' }, function (result) 
	{
       WinId = window.open('', 'detalle_atenciones');
       WinId.document.open();
       WinId.document.write(result);
       WinId.document.close();
    });
}
</script>

<body onload="iniciar_sesion()">
<!-- Contenedor para notificaciones toast -->
<div class="toast-container" id="toast-container"></div>

<div class="loader"></div>	
<div class="llamado"></div>		

<div class="contenedor">	
	<div class="contenido1">
	<br>
        <div class="container-fluid">
          <div class="row">
            <!-- left Side -->
            <div class="col-xs-12">
              <ul class="nav nav-tabs">
                <li class="active">
                  <a href="#inbox" data-toggle="tab">
                    <strong >Activas</strong>
                  </a>
                </li>
				<?php
				if ($_SESSION["pendientes"]=='1')
				{
				?>  
                <li>
                  <a href="#at_pendientes" data-toggle="tab">
                    <strong >Pendientes</strong>
                  </a>
                </li>	
				<?php
				}
				?>   
              </ul>
              <!-- Tab panes -->
              <div class="tab-content">
                <div class="tab-pane fade in active" id="inbox">
                  <div class="list-group">
					<div id="content">  
					<div style="overflow-x:hidden; overflow-y:initial;" id="atenciones"></div>	
					</div>	
                  </div>
				</div>
				<?php
				if ($_SESSION["pendientes"]=='1')
				{
				?>    
                <div class="tab-pane fade in" id="at_pendientes">
                  <div class="list-group">
					<div style="overflow-x:hidden; overflow-y:initial;" id="pendientes"></div>	  
                  </div>
                </div>
				<?php
				}
				?>    
              </div>
            </div>
            <!-- Right Side -->
          </div>
    	</div>
	</div>

	<div id="contenedor_asistido_1" class="contenido2" style="display:none;">
	<br>	
		<div>
  			<div id="llenado_campana"></div>
		</div>
	</div>	

	
	<div id="contenedor_asistido_2" class="contenido3" style="display:none;">
	<br>
  		<table width="95%">
			  <tr height="30" bgcolor="<?php echo $fondo2;?>">
				 <th><div class="Estilo3" align="center">INFORMACION DEL DISCADO</div></th>
			  </tr>
			  <tr height="15" bgcolor="<?php echo $fondo4;?>">
			  	 <th align="left">&nbsp;</th>
			  </tr>	 	  
  			  <tr height="30" bgcolor="<?php echo $fondo4;?>">
				<th>
				<table>
					<tr>
					<th width="2%">&nbsp;</th>	
					<th width="10%"><div class="Estilo3" align="left">Nombre:&nbsp;</div></th>
					<th width="1%">&nbsp;</th>	  
					<th width="87%"><div class="Estilo3" align="left"  id="nombre_contacto_2"></div></th> 
					</tr>
					<tr>
					<th width="2%">&nbsp;</th>	
					<th width="10%"><div class="Estilo3" align="left">Intentos:&nbsp;</div></th>
					<th width="1%">&nbsp;</th>	  
					<th width="87%"><div class="Estilo3" align="left"  id="intentos_contacto"></div></th> 
					</tr>
				</table>
				</th>	
  			  </tr>		  
  			  <tr height="15" bgcolor="<?php echo $fondo4;?>">
  				<th align="left">&nbsp;</th>
  			  </tr>	 	  
  			  <tr height="30" bgcolor="<?php echo $fondo4;?>">
				<th>
				<table>
					<tr>
					<th width="2%">&nbsp;</th>	
					<th width="10%"><div class="Estilo3" align="left">Teléfono:&nbsp;</div></th>
					<th width="20%"><div class="Estilo4"><input name="fono_llamar" type="text" id="fono_llamar" value="" size="20" maxlength="20" /></div></th>
					<th width="1%">&nbsp;</th>	  
					<th width="5%"><img src="imagenes/telefono.png" style="cursor: pointer;" width="25" height="25" border="0" onClick="discar($('#fono_llamar').val())"/></th> 
					<th width="35%">&nbsp;</th>	 	
					</tr>
				</table>
				</th>	
  			  </tr>	
  			  <tr height="30" bgcolor="<?php echo $fondo4;?>">
  				<th align="left">
				  <?php
				  if ($_SESSION["webrtc"] == 1)
				  {	  
				  ?>	  
  				  	 <div id="mostrar_boton_3"></div>		 
				  <?php
				  }
				  else
				  {	  
				  ?>
				  &nbsp;
				  <?php	
				  }
				  ?>						
				</th>
  			  </tr>	  
  			  <tr height="30" bgcolor="<?php echo $fondo4;?>">
    			<th>
				<table>
				<tr>
				<th width="2%">&nbsp;</th>				
				<th align="left"><div class="Estilo3" align="left">Resultado del Discado:&nbsp;</div></th>	
				<th>&nbsp;</th>	
				<th align="left">
					<div class="Estilo4" align="left">
					<select name="discado" class="Estilo4" id="discado">
						<option value="Contactado">Contactado</option>
						<option value="NoContactado">No Contactado</option>
					</select>	
					</div>	
				</th>
				<th>&nbsp;</th>		
				<th>
				<img src="imagenes/pregunta.png" width="20" height="20"  title="Contactado: indica que usted habl&oacute; con el cliente/No Contactado que no habl&oacute; con el cliente" style="cursor: pointer"/>
				</th>	
				</tr>		
				</table>
			</th>
  		</tr>
  <tr height="15" bgcolor="<?php echo $fondo4;?>">
  		<th align="left">&nbsp;</th>
  </tr>
  <tr height="15" bgcolor="<?php echo $fondo4;?>">
  		<th align="left">&nbsp;</th>
  </tr>		  
  <tr height="30" bgcolor="<?php echo $fondo4;?>">
    <th>
		<table>
			<tr>
			<th width="2%">&nbsp;</th>	
			<th><div class="Estilo3" align="left">Si desea contactar nuevamente a este cliente, puede agendar (programar) el nuevo llamado.</div></th>
			</tr>
		</table>
	</th>  
  </tr>	  
  <tr height="15" bgcolor="<?php echo $fondo4;?>">
  		<th align="left">&nbsp;</th>
  </tr>	
  <tr height="30" bgcolor="<?php echo $fondo4;?>">
    <th>
		<table>
		<tr>
		<th width="2%">&nbsp;</th>	
		<th align="left"><div class="Estilo3" align="left">Tipo Agenda:&nbsp;</div></th>	
		<th>&nbsp;</th>	
		<th align="left">
			<div class="Estilo4" align="left">
			  <select name="tipoagenda" id="tipoagenda" class="Estilo4">
		      <option value="" selected="selected"></option>
		      <option value="AGENT">Personal</option>
		      <option value="GROUP">Grupal</option>
		      </select>	
			</div>	
		</th>
		<th>&nbsp;</th>		
		<th>
		<img src="imagenes/pregunta.png" width="20" height="20"  title="Indica qui&eacute;n debe realizar el discado, usted o cualquiera del grupo" style="cursor: pointer"/>
		</th>		
		</tr>
		</table>
	</th>
  </tr>	 
  <tr height="15" bgcolor="<?php echo $fondo4;?>">
  		<th align="left">&nbsp;</th>
  </tr>	
  <tr height="30" bgcolor="<?php echo $fondo4;?>">
    <th>
		<table>
		<tr>
		<th width="2%">&nbsp;</th>		
		<th><div class="Estilo3" align="left">Agendar Llamado:&nbsp;</div></th>	
		<th>&nbsp;</th>	
		<th align="left">
			  <input type="text" name="agenda" class="Estilo4" id="agenda" value=""/>
		      <script>
					$(function() {
						$("#agenda").datetimepicker({lang:'es',
						i18n:{
						  es:{
						   months:[
							'Enero','Febrero','Marzo','Abril','Mayo','Junio','Julio','Agosto','Septiembre','Octubre','Noviembre','Diciembre'],
						   dayOfWeek:["Do", "Lu", "Ma", "Mi","Ju", "Vi", "Sa"]
						  }
						 },
						 format:'Y-m-d H:i',
						 step:15
						 });
					});
					</script>
		</th>
		<th>&nbsp;</th>		
		<th>
		<img src="imagenes/pregunta.png" width="20" height="20"  title="Fecha en la cual desea llamar nuevamente al cliente." style="cursor: pointer"/>
		</th>		
		</tr>
		</table>
	</th>
  </tr>	
  <tr height="30" bgcolor="<?php echo $fondo4;?>">
  		<th align="left">&nbsp;</th>
  </tr>	
  <tr height="15" bgcolor="<?php echo $fondo4;?>">
	  <th>
	  	  <div align="center"> <input type="submit" class="Estilo3" onClick="actualizar_registro()" value="Actualizar Registro"></div>
	  </th>	  
  </tr>	
  <tr height="15" bgcolor="<?php echo $fondo4;?>">
  		<th align="left">&nbsp;</th>
  </tr>		  
  <tr height="30" bgcolor="<?php echo $fondo2;?>">
  		<th align="left">&nbsp;</th>
  </tr>		  
  </table>
</div>		

<!--  PARA CAMPAÑAS PROGRESIVAS  -->
<div id="contenedor_asistido_3" class="contenido3" style="display:none;"> 
	<br>
  		<table width="95%">
			  <tr height="30" bgcolor="<?php echo $fondo2;?>">
				 <th><div class="Estilo3" align="center">INFORMACION DEL DISCADO</div></th>
			  </tr>
			  <tr height="15" bgcolor="<?php echo $fondo4;?>">
			  	 <th align="left">&nbsp;</th>
			  </tr>	 	  
  			  <tr height="30" bgcolor="<?php echo $fondo4;?>">
				<th>
				<table>
					<tr>
					<th width="2%">&nbsp;</th>	
					<th width="10%"><div class="Estilo3" align="left">Nombre:&nbsp;</div></th>
					<th width="1%">&nbsp;</th>	  
					<th width="87%"><div class="Estilo3" align="left"  id="nombre_contacto_3"></div></th> 
					</tr>
					<tr>
					<th width="2%">&nbsp;</th>	
					<th width="10%"><div class="Estilo3" align="left">Intentos:&nbsp;</div></th>
					<th width="1%">&nbsp;</th>	  
					<th width="87%"><div class="Estilo3" align="left"  id="intentos_contacto_3"></div></th> 
					</tr>
				</table>
				</th>	
  			  </tr>		  
  			  <tr height="15" bgcolor="<?php echo $fondo4;?>">
  				<th align="left">&nbsp;</th>
  			  </tr>	 	   
  			  <tr height="30" bgcolor="<?php echo $fondo4;?>">
    			<th>
				<table>
				<tr>
				<th width="2%">&nbsp;</th>				
				<th align="left"><div class="Estilo3" align="left">Resultado del Discado:&nbsp;</div></th>	
				<th>&nbsp;</th>	
				<th align="left">
					<div class="Estilo4" align="left">
					<select name="discado_3" class="Estilo4" id="discado_3">
						<option value="Contactado">Contactado</option>
						<option value="NoContactado">No Contactado</option>
					</select>	
					</div>	
				</th>
				<th>&nbsp;</th>		
				<th>
				<img src="imagenes/pregunta.png" width="20" height="20"  title="Contactado: indica que usted habl&oacute; con el cliente/No Contactado que no habl&oacute; con el cliente" style="cursor: pointer"/>
				</th>	
				</tr>		
				</table>
			</th>
  		</tr>
  <tr height="15" bgcolor="<?php echo $fondo4;?>">
  		<th align="left">&nbsp;</th>
  </tr>
  <tr height="15" bgcolor="<?php echo $fondo4;?>">
  		<th align="left">&nbsp;</th>
  </tr>		  
  <tr height="30" bgcolor="<?php echo $fondo4;?>">
    <th>
		<table>
			<tr>
			<th width="2%">&nbsp;</th>	
			<th><div class="Estilo3" align="left">Si desea contactar nuevamente a este cliente, puede agendar (programar) el nuevo llamado.</div></th>
			</tr>
		</table>
	</th>  
  </tr>	  
  <tr height="15" bgcolor="<?php echo $fondo4;?>">
  		<th align="left">&nbsp;</th>
  </tr>	
  <tr height="30" bgcolor="<?php echo $fondo4;?>">
    <th>
		<table>
		<tr>
		<th width="2%">&nbsp;</th>	
		<th align="left"><div class="Estilo3" align="left">Tipo Agenda:&nbsp;</div></th>	
		<th>&nbsp;</th>	
		<th align="left">
			<div class="Estilo4" align="left">
			  <select name="tipoagenda_3" id="tipoagenda_3" class="Estilo4">
		      <option value="" selected="selected"></option>
		      <option value="GROUP">Grupal</option>
		      </select>		
			</div>	
		</th>
		<th>&nbsp;</th>		
		<th>
		<img src="imagenes/pregunta.png" width="20" height="20"  title="Indica qui&eacute;n debe realizar el discado, usted o cualquiera del grupo" style="cursor: pointer"/>
		</th>		
		</tr>
		</table>
	</th>
  </tr>	 
  <tr height="15" bgcolor="<?php echo $fondo4;?>">
  		<th align="left">&nbsp;</th>
  </tr>	
  <tr height="30" bgcolor="<?php echo $fondo4;?>">
    <th>
		<table>
		<tr>
		<th width="2%">&nbsp;</th>		
		<th><div class="Estilo3" align="left">Agendar Llamado:&nbsp;</div></th>	
		<th>&nbsp;</th>	
		<th align="left">
			  <input type="text" name="agenda_3" class="Estilo4" id="agenda_3" value=""/>
		      <script>
					$(function() {
						$("#agenda_3").datetimepicker({lang:'es',
						i18n:{
						  es:{
						   months:[
							'Enero','Febrero','Marzo','Abril','Mayo','Junio','Julio','Agosto','Septiembre','Octubre','Noviembre','Diciembre'],
						   dayOfWeek:["Do", "Lu", "Ma", "Mi","Ju", "Vi", "Sa"]
						  }
						 },
						 format:'Y-m-d H:i',
						 step:15
						 });
					});
					</script>
		</th>
		<th>&nbsp;</th>		
		<th>
		<img src="imagenes/pregunta.png" width="20" height="20"  title="Fecha en la cual desea llamar nuevamente al cliente." style="cursor: pointer"/>
		</th>		
		</tr>
		</table>
	</th>
  </tr>	
  <tr height="30" bgcolor="<?php echo $fondo4;?>">
  		<th align="left">&nbsp;</th>
  </tr>	
  <tr height="15" bgcolor="<?php echo $fondo4;?>">
	  <th>
	  	  <div align="center"> <input type="submit" class="Estilo3" onClick="actualizar_registro_3()" value="Actualizar Registro"></div>
	  </th>	  
  </tr>	
  <tr height="15" bgcolor="<?php echo $fondo4;?>">
  		<th align="left">&nbsp;</th>
  </tr>		  
  <tr height="30" bgcolor="<?php echo $fondo2;?>">
  		<th align="left">&nbsp;</th>
  </tr>		  
  </table>
</div>			
	
<!-- CONTENEDOR CENTRO VOZ VOZ -->
<div class="contenido2"  id="contenedor_4" style="display:none;">
<br>	
<div style="overflow-x:auto;">
  <table>
  <tr>
    <th width="30px"> 
         <img id="llamar_img_voz" style="display:none; float:left; margin-left: 5px;vertical-align: middle;" src="" alt="User Avatar"  width="30px"/>
	</th>
    <th>
		<h5 class="Estilo20" style="float:left; margin-left: 20px; vertical-align: middle;">
    		<strong id="ani_voz"></strong>
    	</h5>	  		
	</th>
  </tr>	
  <tr>
	  <th  colspan="3">
			<h5 class="Estilo85" style="margin-top:0px;">
			</h5>	  
	  </th>
  </tr>	  	
  <tr>
	  <th  colspan="3">
			<h5 class="Estilo85" style="margin-top:0px;">
			<strong style="margin-left:5px;"  id="tipo_voz"></strong>
			</h5>	  
		</th>
  </tr>	
  <tr><th colspan="3">&nbsp;</th></tr>	
  <tr><th colspan="3">&nbsp;</th></tr>		  
  <tr>
	  <th  colspan="3">	  
	  	<div id="mostrar_boton"></div>
	  </th>	  
  </tr>	  
  </table>
</div>
</div> <!-- CONTENEDOR CENTRO  VOZ-->		
	
<div id="contenedor_5" class="contenido3" style="display:none;align-content: center;">
	<br>	
</div>	
	
<!-- CONTENEDOR CENTRO INBOUND VOZ -->
<div class="contenido2"  id="contenedor_2" style="display:none;">
<br>	
<div style="overflow-x:auto;">
  <table>
  <tr>
    <th width="30px"> 
         <img id="llamar_img" style="display:none; float:left; margin-left: 5px;vertical-align: middle;" src="" alt="User Avatar"  width="30px"/>
	</th>
    <th>
		<h5 class="Estilo8">
    		<strong id="ani"></strong>
    	</h5>	  		
	</th>
<?php
  	$voz_out = $_SESSION["voz_out"];
    if ($voz_out == 1) 
	{	
?>
    <th width="25%" align="center">		
    <a href="#"  data-toggle='modal' data-target='#modaldetalle2' ><img id="llamar_verde"  src='imagenes/llamarcontacto_activo_chat.png' alt='User Avatar' class='img-circle' width='30px'/></a>
    <a href="#"  data-toggle='modal' data-target='#modaldetalle2'><img id="llamar_gris" src='imagenes/llamarcontacto_inactivo_chat.png' alt='User Avatar' class='img-circle' width='30px'/></a>
	</th>	
<?php
	}
?>

<?php		
	$email_out = $_SESSION["email_out"];
	if ($email_out == 3)
	{
?>
	    <th width="1%">		
		<a href="#" onClick="correo_modal();">
			<img id="correo_gris" src='imagenes/correo_contacto_inactivo_chat.png' alt='User Avatar' class='img-circle' width='30px'/>
			<img id="correo_verde" src='imagenes/correo_contacto_activo_chat.png' alt='User Avatar' class='img-circle' width='30px'/>
		</a>
		</th>	
<?php
	}
?>	    
  </tr>
	
  <tr>
  <th  colspan="3">
		<h5 class="Estilo85" style="margin-top:0px;">
		<strong style="margin-left:5px;"  id="origen_contacto"></strong>
		</h5>	  
  </th>
  </tr>	  
	
  <tr>
  <th  colspan="3">
		<h5 class="Estilo85" style="margin-top:0px;">
		<strong style="margin-left:5px;"  id="cola_contacto"></strong>
		</h5>	  
	</th>
  </tr>	
  </table>
</div>
	
<!--  ************  VENTANA VOZ WEBRTC  ************************************************************************     -->		
<div id="webrtc_caja" style="display:none;">
<br>
<table width="100%">
  <tr><th colspan="3">&nbsp;</th></tr>		  
  <?php
  if ($_SESSION["webrtc"] == 1)
  {	  
  ?>	  
	 <tr>
	 <th  colspan="3">
	 		<div id="mostrar_boton_2"></div>		 
	 </th>
	 </tr>
  <?php
  }
  ?>	
</table>	
</div>
	
<!--  ************  VENTANA EMAIL  ************************************************************************     -->		
<div id="email_caja" style="display:none;">
    <br>
	<table width="100%">
		<tr>
			<td width="50%"></td>
			<?php 
			if ($_SESSION["email_acuse"]==1)
			{	  
			?>
			<td>
				<button class="Estilo34 button2" data-title="Acuse de Recibo" style="width:30px;height: 25px" data-toggle='modal' data-target="#responderCorreo">&nbsp;<img src="imagenes/responder_correo.png" width="16px" height="13px" style="margin-top: -4px"/>&nbsp;</button>
			</td>
			<?php 
			}	  
			?>
			<td>
				<button class="Estilo34 button2" data-title="Responder" style="width:30px;height: 25px" onClick="responder_reenviar_correo('inb')">&nbsp;<img src="imagenes/responder_correo.png" width="16px" height="13px" style="margin-top: -4px"/>&nbsp;</button>
			</td>
			<td id="boton_pendiente_container">
				<button class="Estilo3 button2"  data-title="Dejar Pendiente" style="width:30px;height: 25px" onClick="dejar_pendiente('2');">&nbsp;<img src="imagenes/pendiente_correo.png" width="16px" height="13px" style="margin-top: -4px"/>&nbsp;</button>
			</td>	
			<td>
				<button class="Estilo34 button2"  data-title="Reenviar" style="width:30px;height: 25px" onClick="responder_reenviar_correo('reenvio')">&nbsp;<img src="imagenes/reenviar_correo.png" width="16px" height="13px" style="margin-top: -4px"/>&nbsp;</button>
			</td>	
			<td>
				<button class="Estilo34 button2"  data-title="Descargar" style="width:30px;height: 25px" onClick="descargar_correo();">&nbsp;<img src="imagenes/descargar_correo.png" width="16px" height="13px" style="margin-top: -4px"/>&nbsp;</button>
			</td>	
			<td>
				<button class="Estilo34 button2"  data-title="Imprimir" style="width:30px;height: 25px" onClick="imprimirCorreo();">&nbsp;<img src="imagenes/imprimir_correo.png" width="16px" height="13px" style="margin-top: -4px"/>&nbsp;</button>
			</td>	
			<td>&nbsp;&nbsp;&nbsp;</td>
			<td>	
				<!-- <a href="#" data-toggle='modal' data-target="#modalfinalizar"  onclick=""  data-title="Terminar Atención"> -->
				<a href="#" onclick="terminar_atencion('2')"  data-title="Terminar Atención">
					<img id="terminar" src='imagenes/terminar.png' alt='User Avatar' class='img-circle' width='25px'/>
				</a>	
			</td>
		</tr>
	</table>	
	<br>
	<div style="margin-left:5px;" id="texto_fecha_envio"></div>
	<div style="display:none;overflow-x:auto; overflow-y:initial;margin-left:5px;" id="texto_asunto"></div> 	
	<div style="display:none;overflow-x:auto; overflow-y:initial;margin-left:5px;padding:10px;border:1px solid #ddd;border-radius:5px;background-color:#f8f9fa;" id="attach_correo"></div> 	
	<br>
	<div style="display:none;overflow-x:auto; overflow-y:auto;margin-left:5px;height:250px;padding:10px;border:1px solid #ddd;border-radius:5px;background-color:#fff;" id="texto_email"></div> 	
	<input type="hidden"  id="uc_email_from" value=""> 
	<input type="hidden"  id="uc_email_to" value=""> 
	<input type="hidden"  id="uc_email_firma" value=""> 
	<input type="hidden"  id="uc_email_idchain" value=""> 
	<input type="hidden"  id="uc_email_subject" value=""> 
	<input type="hidden"  id="uc_email_dateinb" value=""> 
	<input type="hidden"  id="uc_email_qname" value=""> 
	<input type="hidden"  id="uc_email_id" value=""> 
	<input type="hidden"  id="uc_email_cc" value=""> 
	<input type="hidden"  id="uc_email_site" value=""> 
	<input type="hidden"  id="uc_email_body" value=""> 
	<input type="hidden"  id="uc_email_attach" value=""> 		
</div>

<!--  ************  VENTANA CHAT  ************************************************************************     -->			
<div id="chat_caja" style="width:250px; margin-top:20px; height:400px;">
		<div class="container" onscroll="scroll()" id="chatt" style="padding: 3px 10px;border: DarkGray  1px solid;border-radius: 10px;width:270px;overflow-x:hidden; overflow-y:initial;  height:250px;margin-left:33px;">
		</div>
	<?php
		$texto = "SELECT GROUP_CONCAT(' image/', extension , '') as formatos  FROM omega.formatos where tipo = 1";
		$resultado  = mysqli_query($link,$texto); 
		$fila = mysqli_fetch_assoc($resultado);
		$texto = "SELECT GROUP_CONCAT(' .', extension , '') as formatos  FROM omega.formatos where tipo = 2";
		$resultado  = mysqli_query($link,$texto); 
		$fila2 = mysqli_fetch_assoc($resultado);
	?>
		<div style="width:570px;overflow-x:hidden; overflow-y:initial; margin-top:-5px; height:120px;margin-left:33px;" class="card">
			<div class="card-body">
				<div style="display: flex; align-items: flex-end; gap: 8px;">
					<textarea style="border: DarkGray  1px solid; height:60px; width:420px; resize: none;
			  border-radius: 10px;" maxlength="1000"  id="textarea" onkeypress="return checkearTecla(event)" id="textarea"  value="mes.sage" class="form-control" name="mensaje" placeholder="Escribe algo"></textarea>
					<?php echo renderEmojiSystem('emoji-container-1', 'textarea'); ?>
					
					<!-- Botón unificado para adjuntar archivos -->
					<div class="file-upload-container" style="position: relative; margin-left: 8px; display: flex; align-items: center;" title="Adjuntar archivo">
						<div onclick="openFileSelector()" id="attach-btn" style="cursor: pointer; padding: 6px; border-radius: 50%; background: #f8f9fa; border: 1px solid #dee2e6; transition: all 0.3s ease; display: flex; align-items: center; justify-content: center; width: 32px; height: 32px;">
							<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#666" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
								<path d="m21.44 11.05-9.19 9.19a6 6 0 0 1-8.49-8.49l9.19-9.19a4 4 0 0 1 5.66 5.66l-9.2 9.19a2 2 0 0 1-2.83-2.83l8.49-8.48"/>
							</svg>
						</div>
						<input type="file" name="multimedia" class="upload" id="file-multimedia" accept=".jpg,.jpeg,.png,.gif,.webp,.pdf,.doc,.docx,.xls,.xlsx,.ppt,.pptx,.txt,.zip,.rar,.mp3,.wav,.ogg,.m4a,.aac" style="display: none;" onchange="handleFileSelect(this)" />
					</div>
				</div>
				<div id="upload-status" style="font-size: 12px; color: #666; margin-top: 5px; margin-left: 5px; min-height: 20px;"></div>
				<button style="margin-left:470px;margin-top:-50px;width:100px;" type="submit" value="enviar" type="submit" onclick="insert()" name="enviar" id="insertar_mensajes" class="btn Estilo31">&nbsp;Enviar&nbsp;</button>
			</div>
		</div>
	</div>

<!--  ************  VENTANA RRSS  ************************************************************************     -->		
	<div id="chat_caja2" style="display:none;">
	<table width="600px">
		<tr>
			<td width="95%"></td>
			<!--
			<td>
				<button class="Estilo34 button2" data-title="Hipervinculo" style="width:30px;height: 25px" data-toggle='modal' data-target="#modalhipervinculo">&nbsp;<img src="imagenes/link.png" width="16px" height="13px" style="margin-top: -4px"/>&nbsp;</button>
			</td>
			<td>
				<button class="Estilo34 button2" data-title="Adjuntar" style="width:30px;height: 25px" data-toggle='modal' onClick="atachar();">&nbsp;<img src="imagenes/atachar.png" width="16px" height="13px" style="margin-top: -4px"/>&nbsp;</button>
			</td>			
			<td>
				<button class="Estilo34 button2"  data-title="Imprimir" style="width:30px;height: 25px" onClick="imprimirCorreo();">&nbsp;<img src="imagenes/imprimir_correo.png" width="16px" height="13px" style="margin-top: -4px"/>&nbsp;</button>
			</td>	
			<td>&nbsp;&nbsp;&nbsp;</td>
            -->	 
			<td>	
				<a href="#" onclick="finalizar_atencion()"  data-title="Terminar Atención">
					<img id="terminar" src='imagenes/terminar.png' alt='User Avatar' class='img-circle' width='25px'/>
				</a>	
			</td>
		</tr>
	</table>	
	<br>

	<div class="container ventana_conversacion" onscroll="scroll()" id="ventana_conversacion">
	</div>
	<input type="file" name="file_upload" id="file_upload" accept="<?php echo $fila2["formatos"];?>" style="display:none;"/>
	
	<br>
	<div style="width:600px;overflow-x:hidden; overflow-y:initial;height:120px;margin-left:0px;" class="card">
			<div class="card-body">
				<div style="display: flex; align-items: flex-end; gap: 8px; width: 100%;">
					<!-- Área de texto -->
					<textarea style="border: DarkGray 1px solid; height:60px; width:380px; resize: none; border-radius: 10px;" maxlength="1000" onkeypress="return checkearTecla_rrss(event)" id="respuesta_agente" value="message" class="form-control" name="respuesta_agente" placeholder="Escribe algo"></textarea>
					
					<!-- Sistema de emojis -->
					<?php echo renderEmojiSystem('emoji-container-2', 'respuesta_agente'); ?>
					
					<!-- Botón para adjuntar archivos -->
					<div class="file-upload-container" style="position: relative;" title="Adjuntar archivo">
						<img src='imagenes/clip.png' alt='Adjuntar archivo' width='30px' style="cursor: pointer; padding: 5px; border-radius: 50%; background: #f8f9fa; margin-bottom:14px; border: 1px solid #dee2e6; transition: all 0.3s ease;" onclick="openFileSelectorRRSS()" id="attach-btn-rrss"/>
						<input type="file" name="multimedia_rrss" class="upload" id="file-multimedia-rrss"
						accept=".pdf,.doc,.docx,.xls,.xlsx,.ppt,.pptx,.txt,.zip,.rar,.mp3,.wav,.ogg,.m4a,.aac, .jpg,.jpeg,.png,.gif,.webp"
						style="display: none;" onchange="handleFileSelectRRSS(this)" />
					</div>
					
					<!-- Botón para grabar audio se desactivo porque requiere que sea de una web con SSL
					<div class="audio-record-container" style="position: relative;" title="Grabar audio">
						<svg width="30" height="30" style="cursor: pointer; padding: 5px; border-radius: 50%; background: #f8f9fa; margin-bottom:14px; border: 1px solid #dee2e6; transition: all 0.3s ease;" onclick="toggleAudioRecording()" id="record-btn-rrss" viewBox="0 0 24 24" fill="none">
							<path d="M12 2c-1.1 0-2 .9-2 2v6c0 1.1.9 2 2 2s2-.9 2-2V4c0-1.1-.9-2-2-2z" fill="#333333"/>
							<path d="M18 10c0 3.31-2.69 6-6 6s-6-2.69-6-6H4v2c0 4.41 3.59 8 8 8s8-3.59 8-8V10h-2z" fill="#333333"/>
							<rect x="11" y="18" width="2" height="4" fill="#333333"/>
						</svg>
						<div id="recording-indicator" style="display: none; position: absolute; top: -5px; right: -5px; width: 10px; height: 10px; background: red; border-radius: 50%; animation: blink 1s infinite;"></div>
					</div> -->
					
					<!-- Botón enviar -->
					<button type="submit" style="width:70px; height:40px; padding-left: 8px; padding-right: 8px; margin-left: 8px;" value="enviar_rrss" onclick="inserta_mensaje()" name="enviar_rrss" id="enviar_rrss" class="Estilo33">&nbsp;ENVIAR&nbsp;</button>
				</div>
				
				<!-- Status de upload debajo del área de texto -->
				<div id="upload-status-rrss" style="font-size: 12px; color: #666; margin-top: 5px; margin-left: 5px; min-height: 20px;"></div>			
			</div>
	</div>
	</div>
</div> <!-- CONTENEDOR CENTRO  -->


<!-- CONTENEDOR DERECHO  -->
<div id="contenedor_3" class="contenido3" style="display:none;align-content:left;">
	<br>
	<div class="container-fluid">
          <div class="row">
            <!-- left Side -->
          <div class="col-xs-12">
          <ul class="nav nav-tabs">
                <li class="active">
	  		         <a href="#info" id="info_" data-toggle="tab">
				            <img src='imagenes/agente.png' alt='User Avatar' class='img-circle' width='25px'/>
                    </a>
			    </li>
                <li >
                  <a href="#gestiones" onClick="gestion()" data-toggle="tab">
				            <img src='imagenes/detalle.png' alt='User Avatar' class='img-circle' width='25px'/></a>
                </li>
				<li >
                     <a href="#motivo" id="motivo_click" data-toggle="tab">
		  	             <img src='imagenes/motivo_ok2.png' alt='User Avatar' class='img-circle' width='25px'/>
                     </a>
			    </li>
			    
			    <!--.
                <li >
                  <a href="#respuestas" data-toggle="tab">
				  <img src='imagenes/pregunta_detalle.png' alt='User Avatar' class='img-circle' width='25px'/>

                  </a>
                </li>
                 -->
       	  </ul>
	 <p>
   
	 <div class="tab-content col-xs-12">
               <div class="tab-pane fade in active" id="info">
                    <div class="list-group">
								<h5 align="center" class="Estilo15" >INFORMACIÓN CLIENTE</h5>
							<br>
							<div style="float:bottom; display:none;" id="editar_correcto" class="alert alert-success" role="alert">
								¡Datos modificados correctamente!
							</div>
							<div style="float:bottom; display:none;" id="agregar_correcto" class="alert alert-success" role="alert">
							  ¡Datos agregados correctamente!
							</div>				
					        <div class="list-group">
								<div style="overflow-x:hidden;overflow-y: scroll;height:300;" id="llenadotabla2"></div> 
								<br>
								<div class="row">
									<div class="col-xs-3 center-block">&nbsp;</div>
									<div class="col-xs-2 center-block" id="button_editar">
										<a href="javascript:modal_editarcontacto();">
										<button type="button" class="Estilo33" >&nbsp;EDITAR&nbsp;</button>
										</a>	
									</div>
									<div class="col-xs-2 center-block">&nbsp;</div>
									<div class="col-xs-2 center-block" id="button_buscar">
										<a href="javascript:modal_buscarcliente();">
										<button type="button" class="Estilo33" >&nbsp;BUSCAR&nbsp;</button>
										</a>	
									</div>	
									<div class="col-xs-3 center-block">&nbsp;</div>
								</div>
						
								<!--
								<div style="float:right;" id="button_crear">
									<strong class="Estilo3">AGREGAR &nbsp; </strong><a href="javascript:modal_crearcontacto();"><img src="imagenes/new.png" width="20" height="20" border="0" alt=""></a>
								</div>
								-->
							</div>
							
							<div id="paginationEncola"></div>
                  		    </div>
				</div>
				
				<div class="tab-pane fade in" id="gestiones">
                  <div class="list-group">
                    <div class="list-group">
					<h5 align="center" class="Estilo15" >ULTIMAS 5 ATENCIONES</h5><p>
						<br>
					<div style="overflow-x:hidden; overflow-y: scroll;height:300;" id="llenadotabla"></div>
                    </div>
				  </div>
				</div>
				
				<div class="tab-pane fade in" id="motivo">
                  <div class="list-group">
                    <div class="list-group">
						<h5 align="center" class="Estilo15" >MOTIVO Y SUBMOTIVO</h5>
						<br>
						<div style="float:bottom; display:none;" id="editar_motivo" class="alert alert-success" role="alert">
						  ¡Datos modificados correctamente!
						</div>
                        <div style="overflow-x:auto;overflow-y:auto;height:300;">
						<table style="width:100%">
							<tbody>
							<?php	
							if ($cliente_omega == 'HDI')
							{
							?>									
								<tr>
									<td align="right" width="20%"><strong class="Estilo3">LIQUIDADOR: &nbsp;</strong></td>
									<td align="left" width="80%"><div class="Estilo3" id="liquidador_seleccionado"></div></td>
								</tr>
								<tr>
									<td colspan="2">&nbsp;</td>
								</tr>								
								<tr>
									<td align="right"><strong class="Estilo3">TALLER: &nbsp;</strong></td>
									<td align="left"><div class="Estilo3" id="taller_seleccionado"></div></td>
								</tr>
								<tr>
									<td colspan="2">&nbsp;</td>
								</tr>									
								<tr>
									<td align="right"><strong class="Estilo3">SINIESTRO: &nbsp;</strong></td>
									<td align="left"><div class="Estilo3" id="siniestro_seleccionado"></div></td>
								</tr>
								<tr>
									<td colspan="2">&nbsp;</td>
								</tr>									
								<tr>
									<td align="right"><strong class="Estilo3">CONDICIONES: &nbsp;</strong></td>
									<td align="left"><div class="Estilo3" id="condicion_seleccionado"></div></td>
								</tr>
								<tr>
									<td colspan="2">&nbsp;</td>
								</tr>
							<?php	
							}
							?>	
								<tr>
									<td align="right" width="20%"><strong class="Estilo3">MOTIVO: &nbsp;</strong></td>
									<td align="left" width="80%"><div class="Estilo3" id="motivo_seleccionado"></div></td>
								</tr>
							<tr>
								<td colspan="2">&nbsp;</td>
							</tr>	
							<tr>
								<td align="right"><strong class="Estilo3">SUBMOTIVO: &nbsp;</strong></td>
								<td align="left"><div class="Estilo3" id="submotivo_seleccionado"></div></td>
							</tr>
							<tr>
								<td colspan="2">&nbsp;</td>
							</tr>	
							<tr>
								<td valign="top" align="right"><strong class="Estilo3">COMENTARIO: &nbsp;</strong></td>
								<td align="left">
									<div class="Estilo3" id="comentario_seleccionado">
								</td>
							</tr>			
							</tbody>
						</table>	
						</div>
						<table style="width:100%">
						<tbody>
							<tr>
								<td colspan="2">&nbsp;</td>
							</tr>	
							<tr>
								<td colspan="2"s>
									<button style="float:right;" type="button" data-toggle="modal" data-target="#asignarMotivoModal" class="Estilo33">&nbsp;EDITAR&nbsp;</button>
								</td>
							</tr>	
						</tbody>
						</table>	
                  	</div>
				</div>
			 </div>		     
    </div></div></div>
	</div>
	</div>
	
	
	
	
		     <!--
        	 <div class="tab-pane fade in" id="respuestas">
                  <div class="list-group">
                    	<div class="list-group">
							<iframe id="respuestas_def" style="overflow-x:hidden; overflow-y:initial;" src="respuestas_definidas.php"       width="290px" height="400px" frameborder="0" scrolling=yes frameborder="0"></iframe>      
							<hr>

							<div id="paginationEncola"></div>
                  		</div>
				   </div>
			  </div>
			 --> 

<div class="modal fade"  width="600px" id="modalfinalizar" tabindex="-1" role="dialog" aria-labelledby="myModalLabel1">
<div class="modal-dialog" role="document">
    					<div class="modal-content">
      						<div class="modal-header header-omega degradado3 p-2">
      							<label align="center" class="Estilo8" for="nombre">FINALIZAR</label>
								<button type="button" class="close" data-dismiss="modal" aria-label="Close">
								  <span aria-hidden="true">&times;</span>
								</button>
      						</div>
      						<img src="imagenes/linea.png" alt="linea" width="100%"  />

							<div class="modal-body">
								<div class="form-group">
									<label align="center" class="Estilo3" for="nombre">¿Desea terminar la atención?</label>

									   <input type="hidden"  id="uc_idcliente" value=""> 
									   <input type="hidden"  id="uc_nombre" value="">
									   <input type="hidden"  id="uc_apellidos" value="">
									   <input type="hidden"  id="uc_telefono" value="">
									   <input type="hidden"  id="uc_correo" value=""> 
									   <input type="hidden"  id="uc_comentario" value="">
									   <input type="hidden"  id="uc_celular" value="">
									   <input type="hidden"  id="uc_nombre_cola" value="">
									   <input type="hidden"  id="uc_tipo_cola" value=""> 
									   <input type="hidden"  id="uc_id_interacciones_activas" value="">
									   <input type="hidden"  id="uc_origen" value="">
									   <input type="hidden"  id="uc_id_unico_interaccion" value="">
	   							       <input type="hidden"  id="uc_id_inbound_motivo" value=""> 
									   <input type="hidden"  id="uc_motivo" value="">
									   <input type="hidden"  id="uc_submotivo" value="">
									   <input type="hidden"  id="seleccionado" value="">
									   <input type="hidden"  id="uc_id_cola" value="">
									   <input type="hidden"  id="uc_registro" value="">
									   <input type="hidden"  id="uc_tabla" value="">
									   <input type="hidden"  id="uc_id_tabla" value="">
									   <input type="hidden"  id="uc_random" value="">
									   <input type="hidden"  id="uc_site" value="">
									   <input type="hidden"  id="uc_tipo_campana" value=""> 
									   <input type="hidden"  id="uc_campana" value="">
									   <input type="hidden"  id="uc_uniqueid" value="">
									   <input type="hidden"  id="set_tabla_cautiva" value="">
									   <input type="hidden"  id="uc_aux" value="">
								</div>
							</div>
							<div class="modal-footer justify-content-center p-2">
    							<button type="button" class="btn btn-default Estilo31" id="cerrar_finalizar" data-dismiss="modal">Cerrar</button>
								<button type="button" class="btn btn-sm btn-warning p-2 Estilo3 waves-effect waves-light" style="background-color: #FD7D00!important; color: #fff!important;" onClick="finalizar_atencion()" >Finalizar</button>
							</div>
    					</div>
  					</div>
</div>

<div class="modal fade"  width="600px" id="modalhipervinculo" tabindex="-1" role="dialog" aria-labelledby="myModalLabel1">
		<div class="modal-dialog" role="document">
  			<div class="modal-content">
				<div class="modal-header header-omega degradado3 p-2">
					  <label align="center" class="Estilo8" for="nombre">Enviar</label>
					  <button type="button" class="close" data-dismiss="modal" aria-label="Close">
						<span aria-hidden="true">&times;</span>
					  </button>
				</div>
				<img src="imagenes/linea.png" alt="linea" width="100%"  />

				<div class="modal-body">
					<div class="form-group">
					<br>
					  <label align="center" class="Estilo3" for="nombre">Ingrese la Direccion o URL:</label>
					  <input class="Estilo4" style="float:right;" type="text"name="" id="enlace" size="50px">

					</div>
				</div>

				<div class="modal-footer justify-content-center p-2">
					<button type="button" class="btn btn-default Estilo31" id="cerrar_finalizar_hiper" data-dismiss="modal">Cerrar</button>
					<button type="button" onClick="enviarHiper()" class="btn btn-sm btn-warning p-2 Estilo3 waves-effect waves-light" style="background-color: #FD7D00!important; color: #fff!important;"  >Enviar</button>
				</div>  			
  			</div>
		</div>
</div>	  
			  
<div class="modal fade" id="editarContactoModal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel2">
      <div class="modal-dialog" role="document">
        <div class="modal-content">
          <div class="modal-header">
            <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
            <h4 class="modal-title Estilo8" align="center" id="myModalLabel1">EDITAR CONTACTO</h4>
          </div>
          <div class="modal-body">

                <div class="row">
                    <div class="col-xs-12">
                          <form id="contactForm2">
                           <?php    
		     					foreach ($_SESSION['contactos'] as $v1=>$v2) 
			 					{								
									$requerido='';
								    if ($v2['requerido']=='1')
								    $requerido='(*) ';
									
									$noeditable='';
									$requerido2='';
									if ($v2['field']=='idcliente')
									{	
									    $requerido2=' - No Editable ';
										$noeditable='readonly';
									}
									
									//write_log($_SESSION["nombre_sitio"].'-'.$v2['campo']);
									if (($_SESSION["nombre_sitio"]=='crb') && ($cliente_omega == 'FUSAT') && (($v2['campo']=='Comuna') ||($v2['campo']=='Ciudad')) )
									{
										if ($v2['campo']=='Comuna')
										{
											$aux='<div class="form-group">
											<label style="margin-left:20px;"  class="Estilo4" for="nombres">'.$requerido.$v2['campo'].$requerido2.':</label>
											<select style="margin-right:20px;float:right;" class="Estilo4" name="e_'.$v2['field'].'" id="e_'.$v2['field'].'">';
											foreach ($_SESSION['comunas'] as $v1=>$v2) 
											{  
											   $aux.='<option value="'.$v2['CODCOMUNA'].'">'.$v2['DESCCOMUNA'].'</option>';
											}
											$aux.='</select></div>';
											echo $aux;
										}
										else if ($v2['campo']=='Ciudad')
										{	
											$aux='<div class="form-group">
											<label style="margin-left:20px;"  class="Estilo4" for="nombres">'.$requerido.$v2['campo'].$requerido2.':</label>
											<select style="margin-right:20px;float:right;" class="Estilo4" name="e_'.$v2['field'].'" id="e_'.$v2['field'].'">';
											foreach ($_SESSION['ciudades'] as $v1=>$v2) 
											{  
											   $aux.='<option value="'.$v2['CODCIUDAD'].'">'.$v2['DESCIUDAD'].'</option>';
											}
											$aux.='</select></div>';
											echo $aux;										
										}
									}
									else
									{	
										echo '<div class="form-group">
										<label style="margin-left:20px;"  class="Estilo4" for="nombres">'.$requerido.$v2['campo'].$requerido2.':</label>
										<input class="Estilo4" style="margin-right:20px;   float:right;" type="text" name="e_'.$v2['field'].'" id="e_'.$v2['field'].'" size="50px" value="" '.$noeditable.'>
										 </div>';
									}
              					} 
			                ?>
                        </form>
                    </div>
                </div>
            <br>
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-default Estilo31" id="cerrar_editar" data-dismiss="modal">Cerrar</button>
            <button type="submit" class="btn Estilo31" id="saveEditForm">Editar Contacto</button>
          </div>
        </div>
      </div>
    </div>
			  
    <!-- MODAL SELECCIONAR CONTACTO CAMPAÑA-->		
	  <div class="modal fade"  id="regs_cautiva_Modal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel5">
      <div class="modal-dialog" role="document">
        <div class="modal-content">
          <div class="modal-header" style="">
            <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
            <h4 class="modal-title Estilo8" align="center" id="myModalLabel1">SELECCIONAR CONTACTO DE CAMPAÑA CAUTIVA <div id="titulo_camp"></div></h4>
          </div>
          <div class="modal-body">
          <br>
		  <div style="overflow-x:auto;overflow-y:auto;">
                <div style="overflow-x:auto; overflow-y:initial;width:auto;height:370px;" id="lista_registros_cautiva"></div> 	
          </div>	  
          </div>
		  <div class="modal-footer Estilo4">
			   <button type="button" onClick="cambiar_campana()">Cambiar Campaña</button>
          </div>	
        </div>
      </div>
    </div>

	<!-- MODAL SELECCIONAR CAMPAÑA CAUTIVA -->		
	  <div class="modal fade"  id="cautivaModal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel5">
      <div class="modal-dialog" role="document">
        <div class="modal-content">
          <div class="modal-header" style="">
            <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
            <h4 class="modal-title Estilo8" align="center" id="myModalLabel1">SELECCIONAR CAMPAÑA CAUTIVA</h4>
          </div>
          <div class="modal-body">
          <br>
		  <div style="overflow-x:auto;">
                <div style="overflow-x:hidden; overflow-y:initial;  height:370px;" id="lista_campanas_cautivas"></div> 	
          </div>	  
          </div>
		  <div class="modal-footer">
          </div>	
        </div>
      </div>
    </div>	
	
    <!-- MODAL MOSTRAR INFO (CUALQUIERA)  -->		
	  <div class="modal fade" id="modal_mostrar_info" tabindex="-1" role="dialog" aria-labelledby="myModalLabel10">
      <div class="modal-dialog" role="document">
        <div class="modal-content">
          <div class="modal-header" style="">
            <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
            <h4 class="modal-title Estilo8" align="center"><div id="titulo_modal_info"></div></h4>
          </div>
          <div class="modal-body">
          <br>
		  <div style="overflow-x:auto;">
                <div style="overflow-x:hidden; overflow-y:initial;  height:370px;" id="data_modal_info"></div> 	
          </div>	  
          </div>
		  <div class="modal-footer">
          </div>	
        </div>
      </div>
    </div>		
	
<!-- MODAL LLAMADO ENTRANTE  -->		
<div class="modal fade"  id="llamado_entrante" tabindex="-1" role="dialog" aria-labelledby="myModalLabel10">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
			<img src="imagenes/fono_sonando2.gif" width="80" height="80" border="0" alt="">
    	</div>	  
	</div>
</div>
	
<!-- MODAL PARA CONFIGURAR AUDIFONOS Y MICROFONOS PARA WEBRTC PC-->		
<div class="modal fade"  id="config_webrtc_disp" tabindex="-1" role="dialog" aria-labelledby="myModalLabel10">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
		  <div class="modal-header">
				<button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
				<h4 class="modal-title Estilo8" align="center" id="myModalLabel1">CONFIGURACION DE DISPOSITIVOS</h4>
          </div>	
		  <div class="modal-body">
			    <p class="Estilo85" align="center">Seleccionar Micrófono</p>
			    <div style="text-align:center"><select id="microphoneSrc_2" onChange="cambia_microfono(this,0);"></select></div>
			    <br>
			    <hr/>
			    <p class="Estilo85" align="center">Seleccionar Altavoz</p>
			    <div style="text-align:center"><select id="selectAudioScr_2" onchange="cambia_altavoz(this,0);"></select></div>
			    <br>
			    <div>
					<p class="Estilo85" align="center">Volumen</p>
					<table width="60%" align="center" cellpadding="0" cellspacing="0">
					<tr>
						<td width="60%"><input type="range" id="volume_val" name="volume_val" min="0" max="100" /></td>
						<td width="10%">&nbsp;</td>
						<td width="30%">
							<a href="#" onclick="emite_ringtone();">
  					     		<img src="imagenes/play.png" class="icon-menu"/>
							</a>
						</td>
					</tr>
					</table>
			    </div>
			    <br>
		  </div>  
    	</div>	  
	</div>
</div>
	
<!-- MODAL PARA CONFIGURAR AUDIFONOS Y MICROFONOS PARA WEBRTC EN LLAMADO -->		
<div class="modal fade"  id="config_webrtc_disp_call" tabindex="-1" role="dialog" aria-labelledby="myModalLabel10">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
		  <div class="modal-header">
				<button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
				<h4 class="modal-title Estilo8" align="center" id="myModalLabel1">CONFIGURACION DE DISPOSITIVOS</h4>
          </div>	
		  <div class="modal-body">
			    <div id="menu_obj_call"></div>
		  </div>	  
    	</div>	  
	</div>
</div>	
	
<!-- MODAL CREAR CONTACTO -->
    <div class="modal fade" id="crearContactoModal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel1">
      <div class="modal-dialog" role="document">
        <div class="modal-content">
          <div class="modal-header">
            <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
            <h4 class="modal-title Estilo8" align="center" id="myModalLabel1">CREAR CONTACTO</h4>
          </div>
          <div class="modal-body">
<br>
                <div class="row">
                    <div class="col-xs-12">
                        <form id="contactForm1">
                           <?php
                        	foreach ($_SESSION['contactos'] as $v1=>$v2) 
			 				{
								$requerido='';
								if ($v2['requerido']=='1')
								   $requerido='(*) ';
								
				      			echo '<div class="form-group">
                                <label style="margin-left:20px;"  class="Estilo4" for="nombres">'.$requerido.$v2['campo'].':</label>
                                <input class="Estilo4" style="margin-right:20px;   float:right;" type="text" name="'.$v2['field'].'" id="'.$v2['field'].'" size="50px">
                                <p class="Estilo4"  id="val_'.$v2['campo'].'"  style="display:none; margin-left:20px;  ">*Ingrese  <b>'.$v2['campo'].'</b></p>
                            </div>';
              				}
			                ?>
                        </form>
                    </div>
                </div>
            <br>
                <div id="errors_create"></div>
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-default Estilo31" id="cerrar_crear" data-dismiss="modal">Cerrar</button>
            <button type="submit" class="btn Estilo31" id="saveCreateForm">Guardar Contacto</button>
          </div>
        </div>
      </div>
    </div>
			  

  <div class="modal fade" id="modal_alert" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header">
			<button type="button" class="close" data-dismiss="modal" aria-label="Close">
			  <span aria-hidden="true">&times;</span>
			</button>
      </div>
	  <div class="modal-body">
				<label align="center" id="alert_text" class="Estilo3" for="nombre"></label>
		</div>
		<div class="modal-footer">
			<button type="button" class="btn btn-default Estilo31" id="cerrar_modal" data-dismiss="modal">Aceptar</button>
		</div>
    </div>
  </div>
</div>
	
 <div class="modal fade" id="modal_contestar_llamado" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
        <div class="modal-header">
			<button type="button" class="close" data-dismiss="modal" aria-label="Close">
			  <span aria-hidden="true">&times;</span>
			</button>
			 <h4 class="Estilo8" id="myModalLabel">LLAMADO ENTRANTE</h4>
        </div>
	    <div class="modal-body">
				<div class="row"><div id="info_llamado" class="texto_2_bold" align="center"></div></div>
				<div class="row"> 
				      <div align="center">
							<img src="imagenes/fono_sonando2.gif" width="250" height="250" border="0" alt="">
				      </div>
				</div>  
                <br>
			    <div class="row justify-content-center align-items-center"> 
					  <div class="col-xs-2">&nbsp;</div>	
					  <div class="col-xs-3">
						  <div id="boton_cancelar"></div>
					  </div>	
					  <div class="col-xs-2">&nbsp;</div>
				      <div class="col-xs-3">
							<div id="boton_contestar"></div>
				      </div>
					  <div class="col-xs-2">&nbsp;</div>
				</div>  
                <br>
	    </div>
    </div>
  </div>
</div>	
	
<!--Acuse de recibo -->
        <div class="modal fade" id="acuseRecibo" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
          <div class="modal-dialog modal-lg " role="document">
            <div class="modal-content">
              <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                <h4 class="Estilo15" id="myModalLabel">ACUSE DE RECIBO</h4>
              </div>
              <div class="modal-body">
                <div class="row">
                  <div class="col-xs-12">
                    <div class="form-group">
                      <textarea id="tinymce" class="tiny" name="tinymce"></textarea>
                    </div>
                  </div>
                  <div class="col-xs-2">
                    <input type="hidden" name="getIdEmail" id="getIdEmail" value="">
                    <input type="hidden" name="qnameEmail" id="qnameEmail" value="">
                    <input type="hidden" name="sitioEmail" id="sitioEmail" value="">
                    <button type="button" onClick="enviar_acuse()">&nbsp;ENVIAR&nbsp;</button>
                  </div>
                </div>
                <br>
                <div class="row">
                  <div class="col-xs-12">
                    <div id="formAddContactc"></div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
<!-- FIN Acuse de recibo -->
	
<!-- BUSCAR CLIENTE -->        
	<div class="modal fade" id="buscarcliente" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
          <div class="modal-dialog modal-500 " role="document">
            <div class="modal-content">
              <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                <h4 class="Estilo15" id="myModalLabel">BUSCAR CLIENTE</h4>
              </div>
              <div class="modal-body">
				<div class="row justify-content-center align-items-center"> 
					        <div class="col-xs-2"   style="background-color:white;padding-bottom: 5px;">
									<div class="Estilo3" style="text-align: center;">ID Cliente:</div>
							</div>	
							<div class="col-xs-3"  style="background-color:white;">
									<input type="text" value ="" class="Estilo3" id="bc_idcliente" name="bc_idcliente" maxlength="10" size="10" required/>  
							</div>	
						    <div class="col-xs-2">
							   		<a href="javascript:buscar_cliente();"><img src="imagenes/buscar_ok.png" width="20" height="20" border="0" alt=""></a>
						    </div>
					        <div class="col-xs-6">&nbsp;</div>
				</div>  
                <br>
                <div class="row">
                  <div class="col-xs-12">
                  		<div id="tablaBuscarCliente"></div>
						<div id="botonBuscarCliente"></div>  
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

<!--RESPONDER CORREO -->
        <div class="modal fade" id="responderCorreo" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
          <div class="modal-dialog modal-lg " role="document">
            <div class="modal-content">
              <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                <h4 class="Estilo15" id="myModalLabel">RESPONDER CORREO</h4>
              </div>
              <div class="modal-body">
					  <div class="row">
                            <label class="control-label col-sm-1 Estilo4" for="para">Para:</label>
                            <div class="col-sm-10">
                                 <input type="text" value ="sylvia.astudillo@sisma.cl,sylvia.astudillo@omega.com" class="form-control para" id="para" name="para" />
                                 <div id="msg-error-para"></div>
                            </div>	  
                            <div class="col-sm-1 omg-pd">
                                 <i data-toggle="modal" data-target="#modalAddContact" class="glyphicon glyphicon-plus-sign icon-color"></i>
                            </div>
					   </div>	  	
				      <br>
					  <div class="row">
                             <label class="control-label col-sm-1 Estilo4" for="cc">Cc:</label>
                             <div class="col-sm-10">
                                       <input type="text" class="form-control" id="cc" name="cc" />
                                       <div id="msg-error-cc"></div>
                              </div>
                              <div class="col-sm-1"></div>
                      </div>
				      <br>
					  <div class="row">
                            <label class="control-label col-sm-1 Estilo4" for="cco">Cco:</label>
                            <div class="col-sm-10">
                                <input type="text" class="form-control" id="cco" name="cco" />
                                <div id="msg-error-cco"></div>
                            </div>
                            <div class="col-sm-1"></div>
                      </div>
				      <br>
					  <div class="row">
                                    <label class="control-label col-sm-1 Estilo4" for="asunto">Asunto:</label>
                                    <div class="col-sm-10">
                                <input type="text" class="form-control" id="asunto" name="asunto" />
                                <div id="msg-error-subject"></div>
                            </div>
                       </div>
				  
				  
                <div class="row">
                  <div class="col-xs-12">
                    <div class="form-group">
                      <textarea id="tinymce_resp" class="tiny" name="tinymce"></textarea>
                    </div>
                  </div>
                  <div class="col-xs-2">
                    <button type="button" onClick="enviar_resp_correo()">&nbsp;ENVIAR&nbsp;</button>
                  </div>
                </div>
                <br>
                <div class="row">
                  <div class="col-xs-12">
                    <div id="formAddContactc"></div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
<!-- FIN Acuse de recibo -->	
	
<!-- DETALLE DE ATENCIONES -->
        <div class="modal fade" id="detalle_atenciones" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
          <div class="modal-dialog" role="document" style="width:900px;">
            <div class="modal-content">
              <div class="modal-header header-omega degradado3 p-2">
                <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
				<label align="center" class="Estilo8" for="nombre">DETALLE DE ATENCIONES</label>
                <!-- <h4 class="Estilo15" id="myModalLabel">DETALLE DE ATENCIONES</h4> -->
              </div>
			  <img src="imagenes/linea.png" alt="linea" width="100%"/>	
              <div class="modal-body">
				<div class="row justify-content-center align-items-center">
					  <div class="col-xs-1">&nbsp;</div>	
					  <div class="col-xs-4">
						  <div class="Estilo157">
							    INTERACCIÓN DE: 
								<select name="interaccion"  id="interaccion" onchange="actualiza_tipo_atenciones(); buscar_atenciones();">
									<?php 
									    if ($_SESSION["voz_inb"] == 1)
										{
											
									?>	  <option value="anexo">ANEXO</option>  
									      <option value="voz">VOZ</option>
									<?php 
										}
									    if ($_SESSION["email_inb"] == 1)
										{
									 ?>     <option value="correo">CORREO</option> 
									<?php 
									    }
										if ($_SESSION["chat_inb"] == 1)
										{
									?>		<option value="chat">CHAT</option>
									<?php 
										}
										if (isset($_SESSION["wsp_inb"]) && $_SESSION["wsp_inb"] == 1)
										{	
									?>	 	<option value="wsp">WHATSAPP</option>
									<?php
										}
										if (isset($_SESSION["fb_inb"]) && $_SESSION["fb_inb"] == 1)
										{
									?>		<option value="fb">FACEBOOK</option>									
									<?php 
										}
										if (isset($_SESSION["ig_inb"]) && $_SESSION["ig_inb"] == 1)
										{	
									?>  	<option value="ig">INSTAGRAM</option>									
									<?php 
										}
									?> 
								</select>							  
						  </div>
					  </div>
					  <div class="col-xs-1">&nbsp;</div>
					  <div class="col-xs-3">
						  <div class="Estilo157">
							    TIPO: 
								<select name="tipo_interaccion"  id="tipo_interaccion" onChange="buscar_atenciones();">
									<option value="entrada">ENTRADA</option>
									<option value="salida">SALIDA</option> 
								</select>						  
						  </div>
					  </div>
					  <div class="col-xs-2">&nbsp;</div>		
					  <div class="col-xs-1">
							  <button style="background-color: white;border: none" onClick="abrir_detalle()">
								  <img src="imagenes/abrir_pagina.png" width="20" height="20" border="0"/>
							  </button>
					  </div>
				</div> 
                <br>
                <br>
				<br>   
                <div class="row">
					 <div class="col-xs-12">
					       	<table id="tabla_atenciones" class="display" style="width:100%;">
							<thead>
	   							<tr>								
         							<th><div align="center" class="Estilo3">ID</div></th>
								</tr>
								</thead>
								<tbody>
									<tr>
										<td><div align="center" class="Estilo4">&nbsp;1</div></td>
									</tr>	
								</tbody>	
        					</table>	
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
	
	
<!-- MODAL SELECCIONAR MOTIVO -->
    <div class="modal fade"   width="50px" id="asignarMotivoModal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel1">
      <div class="modal-dialog" role="document">
        <div class="modal-content">
          <div class="modal-header">
            <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
            <h4 class="modal-title Estilo8" align="center" id="myModalLabel1">SELECCIONAR MOTIVO Y SUBMOTIVO</h4>
          </div>
          <div class="modal-body">
			            <?php  
			            if ($cliente_omega == 'HDI')  
						{	
						?> 
						<div id="table_liquidador" class="form-group">
							<div class="Estilo155"  id="select_liquidador"></div>
						</div>		
			            <br>  
						<div id="table_taller" class="form-group">
							<div class="Estilo155"  id="select_taller"></div>
						</div>	
			            <br>
						<div id="table_siniestro" class="form-group">
							<p><label class="Estilo4"  for="exampleFormControlSelect1">NUMERO DE SINIESTRO:</label>
							<input type="text" name="select_siniestro" class="Estilo4" value="" id="select_siniestro" />
						</div>		 
						<div id="table_condiciones" class="form-group">
							<p><label class="Estilo4"  for="exampleFormControlSelect1">CONDICIONES DE COTIZACIÓN:</label>
							<input type="text" name="select_condiciones" class="Estilo4" value="" id="select_condiciones" />
						</div>				  
						<?php 
						}
			            ?> 
						<div id="table_select_3" class="form-group">
							<div class="Estilo155"  id="select_motivo_3"></div>
						</div>

						<div id="table_select2_3" class="form-group">
							<div class="Estilo155"  id="select_submotivo1_3"></div>
						</div>
						
						<div id="table_select3_3" class="form-group">
							<table id="table_comentario_3">
							<tr>
								<td class="Estilo3" colspan="3">&nbsp;</td>
								<input type="hidden"  id="uc_tipo_cola_2" value="">
								<input type="hidden"  id="uc_id_inbound_2" value="">
							</tr>	
							<tr>
								<td><strong class="Estilo3">COMENTARIO:</strong></td>
								<td>&nbsp;</td>
								<td>&nbsp;</td>
							</tr>				
							<tr>
								<td class="Estilo4" colspan="3">
									<textarea id="select_comentario_3" name="select_comentario_3" cols="50" rows="5" class="Estilo4"  style="resize: none;"></textarea>
								</td>
							</tr>
							</table>	
						</div>
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-default Estilo31" id="cerrar_crear_motivo" data-dismiss="modal">Cerrar</button>
            <button type="submit" class="btn Estilo33" id="guardar_sub" onClick="guardar_motysub()">Guardar</button>		  
          </div>
        </div>
      </div>
</div>			
	
	
</div>
</body>
	
<script type="text/javascript">

function modal_buscarcliente()		
{	
    document.getElementById("tablaBuscarCliente").innerHTML = "";
	document.getElementById("botonBuscarCliente").innerHTML = "";
	$("#buscarcliente").modal("show");	
}	

function cambiar_cliente(NombreCliente,idcliente)
{	
  debugLog('cambiar_cliente()');
  
  var tipo_cola = $('#uc_tipo_cola').val();
  debugLog('cambiar_cliente tipo_cola:'+tipo_cola);
	
  $("#buscarcliente").modal("hide");		
  info(idcliente,tipo_cola,''); 
	
  var id_inbound_motivo = $('#uc_id_inbound_motivo').val(); 
  debugLog('cambiar_cliente id_inbound_motivo:' + id_inbound_motivo);	
	
  var inter_activas = $('#uc_id_interacciones_activas').val();	
  debugLog('cambiar_cliente inter_activas:' + inter_activas);	
	
  document.getElementById("origen_contacto").innerHTML = NombreCliente;	
	
  var uc_idcliente = document.getElementById("uc_idcliente");
  uc_idcliente.value = idcliente;		
  debugLog('cambiar_cliente uc_idcliente:' + uc_idcliente);	
	
  var parametros = {
		"idcliente": idcliente,
	    "nombrecliente": NombreCliente,
	    "id": id_inbound_motivo,
	    "interacciones_activas": inter_activas,
	    "tipo": tipo_cola
  };
  $.ajax({
		data: parametros,
		url: 'ajax_cambia_cliente.php',
		type: 'post',
		
		success: function (data) 
		{
		  debugLog('cambiar_cliente ajax_cambia_cliente:' +data); 
		  document.getElementById("button_editar").style.display = "block";	
		}
   });	
	
	
  /*	
  // elimino la interaccion y luego la agrego con los datos nuevos del cliente, ya que la actualicé en interacciones_activas
  var parametros = {
	  "interacciones_activas": inter_activas
  };
  $.ajax({
		data: parametros,
		url: 'ajax_actualiza_interaccion.php',
		type: 'post',
		
		success: function (data) 
		{
			debugLog('cambiar_cliente actualiza interaccion con nuevos datos de cliente:' +data['id']);
			
			// ELIMINO LA INTERACCION
			if (data['estado2'] == '3')
		  		var fDiv = document.getElementById("atenciones");
			else
				var fDiv = document.getElementById("pendientes");
			
			var c=document.getElementById(data['id']); // remuevo esa interacción
			var result = fDiv.contains(c);
			if (result)
			{
				var id=document.getElementById("uc_id_interacciones_activas").value;
				if (id == data['id'])
				limpiar_todo();
				fDiv.removeChild(c); //first check on which node your required node	
			}
			
			// LA AGREGO CON LOS NUEVOS DATOS
			if (data['estado2'] == '3')
		  		var fDiv = document.getElementById("atenciones");
			else
				var fDiv = document.getElementById("pendientes");
			
		  	var c=document.getElementById(data['id']);
			var result = fDiv.contains(c);
			if (!(result))
			{
				var creardiv = document.createElement("div");
				creardiv.innerHTML = data['info'];
				creardiv.id = data['id'];
				if (data['estado2'] == '3')
					document.getElementById("atenciones").append(creardiv);
				else	
					document.getElementById("pendientes").append(creardiv);
			}
			var id_atencion= 'a_'+data['id']; 
			document.getElementById(id_atencion).click();	
		}
   });		
  */ 	
}

function buscar_cliente()		
{	
	var bc_idcliente = $('#bc_idcliente').val();
	var resp = valida_formato_rut(bc_idcliente);
	
	if (resp == false)
	return (false);	
		
	var sitio = '<?php echo($_SESSION["site"]);?>';
	var url_info_contacto = '<?php echo($_SESSION["url_info_contacto"]);?>';
	//alert (sitio+'/'+url_info_contacto);
	
	var parametros = {
		"sitio": sitio,
		"idcliente" : bc_idcliente,
		"opc" : '1'
	};
	
	$.ajax({
		data: parametros,
		url: url_info_contacto,
		type: 'post',
		beforeSend: function(xhr, status) 
		{
			$(".loader").fadeIn("slow");	
		},
		success: function (data) 
		{
		   if (data['cant']==0)
			   document.getElementById("tablaBuscarCliente").innerHTML = "Cliente no encontrado!!!";
		   else
			   document.getElementById("tablaBuscarCliente").innerHTML = data['texto'];
		},
		complete: function(xhr, status)
		{
			$(".loader").fadeOut("slow");
		}
	});
     
	//document.getElementById("botonBuscarCliente").innerHTML='<button style="float:right;" type="button" data-toggle="modal" data-target="#asignarMotivoModal" class="Estilo33">&nbsp;CERRAR&nbsp;</button>';
}	

function valida_formato_rut(rut)
{	
   rut = rut.replaceAll('.', "");
   var pos = rut.indexOf("-");
   var digito = rut.substring(pos+1);
   var entero =	rut.substring(0,pos);
   if (digito.length > 1)
   {	   
	 alert("Ingrese un RUT sin puntos y con guión. 1");  
	 return false;  
   }
   else
   {	   
	 if ( (entero.length < 6) || (entero.length > 8) || (isNaN(entero)) )  
	 {	 
     	alert("Ingrese un RUT sin puntos y con guión.");  
		return false; 
	 }
   }   
   
   return true;	
}
	
/*	
function buscar_cliente()		
{	
	debugLog('buscar_cliente()');
	var bc_idcliente = $('#bc_idcliente').val();
    debugLog('buscar_cliente idcliente:'+bc_idcliente);
	
	var validar = '<?php echo($_SESSION["validar_rut_sitio"]);?>';
	debugLog('buscar_cliente validar:'+validar);
    if (validar != '2') // des-habilitado
    {	
		debugLog('buscar_cliente validar != 2');
	    switch (validar) 
	    {
		  case '0':
			var ruta = './clientes/valida_rut.php';
			break;

		  case '1':
			var ruta = './clientes/<?php echo($_SESSION["nombre_sitio"]);?>/valida_rut.php';
			break;   
	    }
		
	    debugLog('buscar_cliente ruta:'+ruta);
		
	    $.ajax({
			url: ruta,
			type: 'POST',
			data: {'rut': bc_idcliente},
			success: function(data)
			{  
				debugLog('buscar_cliente data[estado]:'+data['estado']);
				
				if (data['estado'] == '0')
					alert(data['info']);
				else
				{	
					var sitio = '<?php echo($_SESSION["site"]);?>';
					var url_info_contacto = '<?php echo($_SESSION["url_info_contacto"]);?>';
					var rut_devuelto = data['rut'];
					debugLog('buscar_cliente url_info_contacto:'+url_info_contacto);
					debugLog('buscar_cliente rut_devuelto:'+rut_devuelto);
					
					var parametros = {
						"sitio": sitio,
						"idcliente" : rut_devuelto,
						"opc" : '1'
					};
					$.ajax({
						data: parametros,
						url: url_info_contacto,
						type: 'post',

						success: function (data) 
						{
						   debugLog('buscar_cliente data:'+ data);	
						   document.getElementById("tablaBuscarCliente").innerHTML = data['texto'];
						}
					});
				}
			}
		});
      }
	  else
	  {	  
	  	var sitio = '<?php echo($_SESSION["site"]);?>';
		debugLog('buscar_cliente sitio:'+sitio);  
		  
		var url_info_contacto = '<?php echo($_SESSION["url_info_contacto"]);?>';
		debugLog('buscar_cliente url_info_contacto:'+url_info_contacto);

		var parametros = {
			"sitio": sitio,
			"idcliente" : bc_idcliente,
			"opc" : '1'
		};
		$.ajax({
			data: parametros,
			url: url_info_contacto,
			type: 'post',

			success: function (data) 
			{
			   debugLog('buscar_cliente data:'+data);	
			   document.getElementById("tablaBuscarCliente").innerHTML = data['texto'];
			}
		});	  
	  }
}	
*/	
function acuse_recibo()	
{	
	var id_cola = $('#uc_id_cola').val();
	var email_firma = $('#uc_email_firma').val();
    //alert (id_cola);
	
	var parametros = {
		"idcola" : id_cola
	};
	$.ajax({
		data: parametros,
		url: 'ajax_email_acuse.php',
		type: 'post',
		
		success: function (data) 
		{
		   //alert(data);
		   tinyMCE.activeEditor.setContent(data +'<br>'+ email_firma);	 
		   $("#acuseRecibo").modal("show");	
		}
	});
}

function cautivo_seleccionado(tabla,registro,fono,contacto,intentos)
{
	//alert(tabla+','+registro+','+fono+','+contacto+','+intentos);
	
	var parametros = {
		"tabla" : tabla,
		"registro" : registro,
		"telefono":fono,
		"contacto":contacto,
		"intentos":intentos
	};
	$.ajax({
		data: parametros,
		url: 'get_register_out_cautiva.php',
		type: 'post'
		/*
		success: function (data) 
		{
		  alert(data);
		}
		*/
	});
	$("#regs_cautiva_Modal .close").click();
}
	
function actualizar_registro()
{	
   var aux=0;	
   debugLog('actualizar_registro(aux=0)');
   var form_data = new FormData();
   debugLog('actualizar_registro(form_data = new FormData)');
   var fono=$('#uc_telefono').val();
   debugLog('actualizar_registro('+fono+')');
   form_data.append('fono', fono);	
   debugLog('actualizar_registro(append fono');	
   var outid=$('#uc_registro').val();
   debugLog('actualizar_registro('+outid+')');	
   form_data.append('outid', outid);		
   debugLog('actualizar_registro(append outid)');	
   var outtabla=$('#uc_tabla').val();
   debugLog('actualizar_registro('+outtabla+')'); 	
   form_data.append('outtabla', outtabla);	
   debugLog('actualizar_registro(append outtabla)');  	
   var outidtabla=$('#uc_id_tabla').val();
   debugLog('actualizar_registro('+outidtabla+')'); 	
   form_data.append('outidtabla', outidtabla);		
   debugLog('actualizar_registro(append outidtabla)');  	
   var id_random=$('#uc_random').val();		
   debugLog('actualizar_registro('+id_random+')');  	
   form_data.append('id_random', id_random);		
   debugLog('actualizar_registro(append id_random)'); 	
   var name=document.getElementById("ani").innerHTML;
   debugLog('actualizar_registro('+name+')'); 	
   var discado= $('#discado option:selected').val();
   debugLog('actualizar_registro('+discado+')'); 	
   form_data.append('discado', discado);	
   debugLog('actualizar_registro(append discado)'); 	
   var agenda= document.getElementById("agenda").value;
   debugLog('actualizar_registro('+agenda+')'); 	
   form_data.append('agenda', agenda);		
   debugLog('actualizar_registro(append agenda)'); 	
   var tipoagenda=$('#tipoagenda option:selected').val();
   debugLog('actualizar_registro('+tipoagenda+')'); 	
   form_data.append('tipoagenda', tipoagenda);		
debugLog('actualizar_registro(append tipoagenda)');  	
   var outnamecampaign=$('#uc_campana').val();	
debugLog('actualizar_registro('+outnamecampaign+')'); 	
   form_data.append('outnamecampaign', outnamecampaign);	
debugLog('actualizar_registro(append outnamecampaign)'); 	
   var inter_activas=$('#uc_id_interacciones_activas').val();	
	debugLog('actualizar_registro('+inter_activas+')'); 
   form_data.append('id_inter_activas', inter_activas);	
	debugLog('actualizar_registro(append inter_activas)'); 
   //validar que completó los campos de solicitar informacion (si)	
   var data=$('#valores').val();	// valores que son requeridos
	debugLog('actualizar_registro('+(aux++)+')'); 
   var tipo_campana = $('#uc_tipo_campana').val(); 
	
   var uc_uniqueid = $('#uc_uniqueid').val();
   //alert (uc_uniqueid);
   
   debugLog('DATA:'+data);	
	
   if (data != '')
   {	   
	       debugLog('if data != '); 
	       debugLog('la data no está vacía');
		   var campos=data.split(";");
	       debugLog('se cayó en data');
		   for (var i = 0; i < campos.length; i++) 
		   {
				 var texto = campos[i];
			     //alert ('texto:'+texto);
			     debugLog('texto:'+texto); 
				 var campos2 = texto.split(",");
				 var x = $("#"+campos2[0]).val();
                // alert ('x:'+x);
			     debugLog('x:'+x); 
			     x = encodeURI(x);
			     debugLog('x2:'+x);
				 if (x.trim() != '')
				 {
					  eval('var ' + campos2[0] +"= '" + x + "';");
					  //alert('EVAL='+eval(campos2[0]));
					   debugLog('EVAL='+eval(campos2[0])); 
					  form_data.append(campos2[0], decodeURI(eval(campos2[0])));	
					 // textos=textos+"'"+campos2[0] +"':'"+eval(campos2[0])+"',";
					  debugLog('EVAL FIN'); 
				 }
				 else	  
				 {	
					  if (discado == 'Contactado')
					  {	  
					  	alert ('El campo '+ campos2[1] + ' debe tener asignado un valor');
					  	return false;
					  }
				 }
			}	 	   
   }
	
   debugLog('actualizar_registro('+(aux++)+')'); 
   debugLog(form_data);
   debugLog('id_random('+id_random+')/tipo_campana('+tipo_campana+')/uc_uniqueid('+uc_uniqueid+')');	
   var avance=0;
   if (id_random !='') //((id_random !='') || (tipo_campana=='progresiva') || (uc_uniqueid=='inb_cmp_xxx') )
   {	
		debugLog('if id_random'); 
		if (agenda=='' && tipoagenda=='')
		{	
		   avance=1;
		   debugLog('if id_random 1'); 	
		}
		else
		{	
		    if (agenda!='' && tipoagenda!='')
			{
			   avance=1;
			   debugLog('if id_random 2'); 		
			}
			else
			{
			  alert ('Para agendar un llamado debe completar los campos tipo de agenda y fecha del agendamiento.');	
			  return false;	
			}
		}
	}
	else
	{
       alert ('Debe discar para almacenar una actualización del registro');
	   return false;
	}
	debugLog('if id_random fin');
	
	
	if (avance)
	{	
		// almaceno el resultado de la campaña
		debugLog('Avance');
		$.ajax({
				dataType: 'text',
				cache: false,
				contentType: false,
				processData: false,
				data: form_data,
				url: 'guardarsalida_out.php',
				type: 'POST',
				success: function(data) 
				{
				  	debugLog('ELIMINA_REGISTRO:'+inter_activas);
					var fDiv = document.getElementById("atenciones");
					var c=document.getElementById(inter_activas);
					fDiv.removeChild(c); //first check on which node your required node
					debugLog('TERMINA_ELIMINA_REGISTRO');
				}
		});	
		debugLog('Avance FIN');
    }
	
	debugLog('Limpiar todo inicio');
	limpiar_todo(); // debe ser antes de eliminar el div
	debugLog('Limpiar todo fin');
	
    /*
	debugLog('Elimina DIV');
	var fDiv = document.getElementById("atenciones");
    var c=document.getElementById(inter_activas);
    fDiv.removeChild(c); //first check on which node your required node
	debugLog('Elimina DIV FIN');
   */
	
	if (tipo_campana != 'progresiva')
	{	
		var opcion = confirm("Desea otro registro de la campaña "+outnamecampaign);
		if (opcion == true) 
		{
			debugLog('Otro registro');
			var tipo_campana=$('#uc_tipo_campana').val();
			//alert (tipo_campana);

			if (tipo_campana=='asistida')
			{
				//alert('asistida');
				debugLog('Otro registro obtiene_registro_asistida()');
				obtiene_registro_asistida();
				debugLog('Otro registro FIN');
			}
			else
			{
				//alert('cautiva');	
				debugLog('Otro registro obtiene_registro_cautiva()');
				var set_tabla_cautiva = document.getElementById("set_tabla_cautiva");
				set_tabla_cautiva.value = outtabla;
				debugLog('Otro registro:'+outtabla);
				obtiene_registro_cautiva();
				debugLog('Otro registro FIN');
			}
		}
	}
}

function actualizar_registro_3()
{	
   var aux=0;	
	
   var louttabla = $('#uc_tabla').val();
   var pos = louttabla.indexOf("_");
   var outidtabla = louttabla.substring(pos+1);	
  
   debugLog('actualizar_registro_3('+(aux++)+')');
   var form_data = new FormData();
   debugLog('actualizar_registro_3('+(aux++)+')');
   var fono=$('#uc_telefono').val();
   debugLog('actualizar_registro_3('+(aux++)+')');
   form_data.append('fono', fono);	
   debugLog('actualizar_registro_3('+(aux++)+')');	
   var outid=$('#uc_registro').val();
   debugLog('actualizar_registro_3('+(aux++)+')');	
   form_data.append('outid', outid);	
   //alert('outid:'+outid);	
		
   debugLog('actualizar_registro_3('+(aux++)+')');	
   var outtabla=$('#uc_tabla').val();
   debugLog('actualizar_registro_3('+(aux++)+')'); 	
   form_data.append('outtabla', outtabla);	
   debugLog('actualizar_registro_3('+(aux++)+')');  	
   form_data.append('outidtabla', outidtabla);		
   debugLog('*****outidtabla('+(outidtabla)+')');  	
   var id_random=$('#uc_random').val();		
   debugLog('actualizar_registro_3('+(aux++)+')'); 	
   form_data.append('id_random', id_random);		
   debugLog('actualizar_registro_3('+(aux++)+')'); 	
   var name=document.getElementById("ani").innerHTML;
   debugLog('actualizar_registro_3('+(aux++)+')'); 	
   var discado= $('#discado_3 option:selected').val();
   debugLog('actualizar_registro_3('+(aux++)+')'); 	
   form_data.append('discado', discado);	
   debugLog('actualizar_registro_3('+(aux++)+')'); 	
   var agenda= document.getElementById("agenda_3").value;
   debugLog('actualizar_registro_3('+(aux++)+')'); 	
   form_data.append('agenda', agenda);		
   debugLog('actualizar_registro_3('+(aux++)+')'); 	
   var tipoagenda=$('#tipoagenda_3 option:selected').val();
   debugLog('actualizar_registro_3('+(aux++)+')'); 	
   form_data.append('tipoagenda', tipoagenda);		
debugLog('actualizar_registro_3('+(aux++)+')');  	
   var outnamecampaign=$('#uc_campana').val();	
debugLog('actualizar_registro_3('+(aux++)+')'); 	
   form_data.append('outnamecampaign', outnamecampaign);	
debugLog('actualizar_registro_3('+(aux++)+')'); 	
   var inter_activas=$('#uc_id_interacciones_activas').val();	
	debugLog('actualizar_registro_3('+(aux++)+')'); 
   form_data.append('id_inter_activas', inter_activas);	
	debugLog('******** id_inter_activas('+(inter_activas)+')'); 
   //validar que completó los campos de solicitar informacion (si)	
   var data=$('#valores').val();	// valores que son requeridos
	debugLog('actualizar_registro('+(aux++)+')'); 
   var tipo_campana = $('#uc_tipo_campana').val();  
   form_data.append('tipo_campana', tipo_campana);	
   var uc_uniqueid = $('#uc_uniqueid').val();  
   form_data.append('callid', uc_uniqueid);	
   //alert (tipo_campana);
	
   if (data != '')
   {	   
	       debugLog('if data != '); 
		   var campos=data.split(";");
		   for (var i = 0; i < campos.length; i++) 
		   {
				 var texto = campos[i];
			     //alert ('texto:'+texto);
			     debugLog('texto:'+texto); 
				 var campos2 = texto.split(",");
				 var x = $("#"+campos2[0]).val();
                // alert ('x:'+x);
			     debugLog('x:'+x); 
			     x = encodeURI(x);
			     debugLog('x2:'+x);
				 if (x.trim() != '')
				 {
					  eval('var ' + campos2[0] +"= '" + x + "';");
					  //alert('EVAL='+eval(campos2[0]));
					   debugLog('EVAL='+eval(campos2[0])); 
					  form_data.append(campos2[0], decodeURI(eval(campos2[0])));	
					 // textos=textos+"'"+campos2[0] +"':'"+eval(campos2[0])+"',";
					  debugLog('EVAL FIN'); 
				 }
				 else	  
				 {	
					  if (discado == 'Contactado')
					  {	  
					  	alert ('El campo '+ campos2[1] + ' debe tener asignado un valor');
					  	return false;
					  }
				 }
			}	 	   
   }
	
   debugLog('actualizar_registro('+(aux++)+')'); 
   debugLog(form_data);
   debugLog('terminó de atachar');	
	
   var avance=0;
   if ((id_random !='') || (tipo_campana=='progresiva'))
	{	
		debugLog('if id_random'); 
		if (agenda=='' && tipoagenda=='')
		{	
		   avance=1;
		   debugLog('if id_random 1'); 	
		}
		else
		{	
		    if (agenda!='' && tipoagenda!='')
			{
			   avance=1;
			   debugLog('if id_random 2'); 		
			}
			else
			{
			  alert ('Para agendar un llamado debe completar los campos tipo de agenda y fecha del agendamiento.');	
			  return false;	
			}
		}
	}
	else
	{
       alert ('Debe discar para almacenar una actualización del registro');
	   return false;
	}
	debugLog('if id_random fin');
	
	
	if (avance)
	{	
		// almaceno el resultado de la campaña
		debugLog('Avance');
		$.ajax({
				dataType: 'text',
				cache: false,
				contentType: false,
				processData: false,
				data: form_data,
				url: 'guardarsalida_out.php',
				type: 'POST',
				success: function(data) 
				{
				  	debugLog('ELIMINA_REGISTRO:'+inter_activas);
					var fDiv = document.getElementById("atenciones");
					var c=document.getElementById(inter_activas);
					fDiv.removeChild(c); //first check on which node your required node
					debugLog('TERMINA_ELIMINA_REGISTRO');
				}
		});	
		debugLog('Avance FIN');
    }
	
	debugLog('Limpiar todo inicio');
	limpiar_todo(); // debe ser antes de eliminar el div
	debugLog('Limpiar todo fin');
	/*
	debugLog('Elimina DIV');
	var fDiv = document.getElementById("atenciones");
    var c=document.getElementById(inter_activas);
    fDiv.removeChild(c); //first check on which node your required node
	debugLog('Elimina DIV FIN');
	*/
	if (tipo_campana != 'progresiva')
	{	
		var opcion = confirm("Desea otro registro de la campaña "+outnamecampaign);
		if (opcion == true) 
		{
			debugLog('Otro registro');
			var tipo_campana=$('#uc_tipo_campana').val();
			//alert (tipo_campana);

			if (tipo_campana=='asistida')
			{
				//alert('asistida');
				debugLog('Otro registro obtiene_registro_asistida()');
				obtiene_registro_asistida();
				debugLog('Otro registro FIN');
			}
			else
			{
				//alert('cautiva');	
				debugLog('Otro registro obtiene_registro_cautiva()');
				var set_tabla_cautiva = document.getElementById("set_tabla_cautiva");
				set_tabla_cautiva.value = outtabla;
				debugLog('Otro registro:'+outtabla);
				obtiene_registro_cautiva();
				debugLog('Otro registro FIN');
			}
		}
	}
}	
	
function discar(exten)
{
	debugLog("");
	debugLog("***** Discar("+exten+")");
	var loutid = $('#uc_registro').val();
	var louttabla = $('#uc_tabla').val();
	var pos = louttabla.indexOf("_");
	var loutidtabla = louttabla.substring(pos+1);
	var random = <?php echo date("Ymdhis").rand(1,1000000).rand(1,1000000);?>;
	//alert (exten+'/'+loutid+'/'+louttabla+'/'+loutidtabla+'/'+random);
    var uc_id_tabla = document.getElementById("uc_id_tabla");
	uc_id_tabla.value = loutidtabla;
	var uc_random = document.getElementById("uc_random");
	uc_random.value = random;
	
	
	var es_webrtc = '<?php echo($_SESSION['webrtc']);?>';
	debugLog("WebRTC="+es_webrtc);
	debugLog("exten="+exten+"/outid="+loutid+"/outidtabla="+loutidtabla+"/outtabla="+louttabla+"/id_random="+random);
	if (es_webrtc == 1) 
	{
		var parametros = {
			"exten" : exten,
			"outid" : loutid,
			"outidtabla" : loutidtabla,
			"outtabla" : louttabla,
			"id_random" : random
		};
		$.ajax({
			data: parametros,
			url: 'originate_webrtc.php',
			type: 'post',
			success: function (data) 
			{
			  if (data == 0)
			  {	  
			  	telefonia_webrtc('discar_2',0);
				var fono_llamar = document.getElementById("fono_llamar").value;	
				interval_timer_2 = setInterval(function(){actualiza_botones_webrtc('salida',fono_llamar,'discar');}, 1000);  
			  }
			  else
			    alert ('Ha ocurrido un error al realizar el discado.');
			}
		});
	}
	else
	{
		var parametros = {
			"exten" : exten,
			"outid" : loutid,
			"outidtabla" : loutidtabla,
			"outtabla" : louttabla,
			"id_random" : random
		};
		$.ajax({
			data: parametros,
			url: 'originate.php',
			type: 'post'
			/*
			success: function (data) 
			{
			  alert(data);
			}
			*/
		});
	}
}		
	
function wavPlay(file,iconid,audioid) {
	if ( document.getElementById(iconid).classList.contains('playicon') ) {
		document.getElementById(iconid).classList.remove('playicon');
		document.getElementById(iconid).classList.add('pauseicon');
		var aud = document.getElementById(audioid); 
		aud.src = 'download2.php?file='+file;
		aud.play();
	} else {
		document.getElementById(iconid).classList.remove('pauseicon');
		document.getElementById(iconid).classList.add('playicon');
		var aud = document.getElementById(audioid); 
		aud.src = '';
		aud.pause();
	}
}	
	
function getListCorreos() 
{
       var idagente = '<?php echo $idagente; ?>';
       return JSON.parse($.ajax({
                url:   'ajax/ajax_email_contacts.php',
                type: 'POST',
                dataType: 'json',
                async:false,
                data:{'idagente':idagente},
                success:  function (data) 
		   		{
                    return data;
                }
      }).responseText);
}	
	
function input_tags_1() 
{
	var data = {};
	var data = getListCorreos();
	
	var correos = new Bloodhound({
        datumTokenizer: Bloodhound.tokenizers.obj.whitespace('name'),
        queryTokenizer: Bloodhound.tokenizers.whitespace,
            local: $.map(data, function (correo) {
                return {
                    name: correo
                };
            })
        });

      correos.initialize();

      $('#para').tagsinput({
            typeaheadjs: [{
                  minLength: 1,
                  highlight: true,
            },{
                minlength: 1,
                name: 'correos',
                displayKey: 'name',
                valueKey: 'name',
                source: correos.ttAdapter()
            }],
            trimValue: true,
            confirmKeys: [9,13, 32, 44]

        });

        $('#cc').tagsinput({
            typeaheadjs: [{
                  minLength: 1,
                  highlight: true,
            },{
                minlength: 1,
                name: 'correos',
                displayKey: 'name',
                valueKey: 'name',
                source: correos.ttAdapter()
            }],
            trimValue: true,
            confirmKeys: [9,13, 32, 44]
        });


        $('#cco').tagsinput({
            typeaheadjs: [{
                  minLength: 1,
                  highlight: true,
            },{
                minlength: 1,
                name: 'correos',
                displayKey: 'name',
                valueKey: 'name',
                source: correos.ttAdapter()
            }],

            trimValue: true,
            confirmKeys: [9,13, 32, 44]

        });
}	
	
function buscar_atenciones() {
    debugLog('**** Buscar Atenciones ****');
    
    try {
        // Limpiar tabla antes de buscar
        limpiarTablaAtenciones();
        
        var interaccion = document.getElementById('interaccion');
        var tipo_interaccion = document.getElementById('tipo_interaccion');
        
        var interaccionValue = interaccion ? interaccion.value : 'undefined';
        var tipoValue = tipo_interaccion ? tipo_interaccion.value : 'entrada';
        
        debugLog('interaccion:' + interaccionValue + '/tipo:' + tipoValue + '/solicitud:' + interaccionValue + '_' + tipoValue);
        
        // Construir el tipo_interaccion combinando interaccion + tipo
        var tipoCompleto = interaccionValue + '_' + tipoValue;
        
        // Hacer llamada AJAX para obtener los datos actualizados
        $.post('ajax_obtiene_atenciones.php', { 
            tipo_interaccion: tipoCompleto,
            fecha: '<?php echo date("Y-m-d"); ?>',
            idagente: '<?php echo $_SESSION["idagente"]; ?>'
        }, function (result) {
            try {
                // Debug: mostrar la respuesta cruda
                debugLog('Respuesta AJAX: ' + result);
                
                // Verificar si la respuesta está vacía o es inválida
                if (!result || result.trim() === '') {
                    debugLog('Respuesta vacía del servidor');
                    return;
                }
                
                // Destruir la tabla existente si existe
                if ($.fn.DataTable.isDataTable('#tabla_atenciones')) {
                    $('#tabla_atenciones').DataTable().destroy();
                }
                
                // Actualizar el contenido de la tabla
                var data = JSON.parse(result);
                debugLog('Datos parseados: ' + JSON.stringify(data));
                debugLog('Número de registros: ' + data.length);
                
                actualizarTablaAtenciones(data);
                
                // Pequeña pausa antes de reinicializar DataTable
                setTimeout(function() {
                    try {
                        // Reinicializar DataTable
                        $('#tabla_atenciones').DataTable({
                            "language": {
                                "lengthMenu": "Mostrar _MENU_ registros por página",
                                "zeroRecords": "No se encontraron registros",
                                "info": "Mostrando página _PAGE_ de _PAGES_",
                                "infoEmpty": "No hay registros disponibles",
                                "infoFiltered": "(filtrado de _MAX_ registros totales)",
                                "search": "Buscar:",
                                "paginate": {
                                    "first": "Primero",
                                    "last": "Último",
                                    "next": "Siguiente",
                                    "previous": "Anterior"
                                }
                            },
                            "destroy": true, // Permitir reinicialización
                            "responsive": true,
                            "pageLength": 10,
                            "searching": true,
                            "paging": true,
                            "info": true
                        });
                        debugLog('DataTable reinicializado correctamente');
                    } catch (dtError) {
                        console.error('Error inicializando DataTable:', dtError);
                        debugLog('Error DataTable: ' + dtError.message);
                    }
                }, 200);
            } catch (e) {
                console.error('Error procesando respuesta AJAX:', e);
            }
        }).fail(function() {
            console.error('Error en llamada AJAX a ajax_obtiene_atenciones.php');
        });
        
    } catch (e) {
        console.error('Error en buscar_atenciones:', e);
    }
}

function actualizarTablaAtenciones(data) {
    try {
        var tbody = $('#tabla_atenciones tbody');
        var thead = $('#tabla_atenciones thead tr');
        
        // Limpiar contenido existente
        tbody.empty();
        thead.empty();
        
        if (data && data.length > 0) {
            debugLog('Procesando ' + data.length + ' registros');
            
            // Obtener las columnas del primer registro
            var columns = Object.keys(data[0]);
            debugLog('Columnas encontradas: ' + JSON.stringify(columns));
            
            // Crear headers
            $.each(columns, function(index, columnName) {
                var headerName = columnName.replace(/_/g, ' ').toUpperCase();
                thead.append('<th><div align="center" class="Estilo3">' + headerName + '</div></th>');
            });
            
            // Crear filas de datos
            $.each(data, function(rowIndex, item) {
                var row = '<tr>';
                
                // Agregar celdas en el mismo orden que los headers
                $.each(columns, function(colIndex, columnName) {
                    var cellValue = item[columnName] || '';
                    row += '<td><div align="center" class="Estilo4">' + cellValue + '</div></td>';
                });
                
                row += '</tr>';
                tbody.append(row);
            });
            
            debugLog('Tabla actualizada con ' + data.length + ' filas y ' + columns.length + ' columnas');
        } else {
            // Si no hay datos, mostrar mensaje
            thead.append('<th><div align="center" class="Estilo3">RESULTADO</div></th>');
            tbody.append('<tr><td><div align="center" class="Estilo4">No se encontraron registros</div></td></tr>');
            debugLog('No se encontraron datos');
        }
        
    } catch (e) {
        console.error('Error actualizando tabla:', e);
        debugLog('Error en actualizarTablaAtenciones: ' + e.message);
    }
}

function actualiza_tipo_atenciones() {
    debugLog('**** actualiza_tipo_atenciones ****');
    
    // Limpiar tabla antes de buscar nuevos datos
    limpiarTablaAtenciones();
    
    // Esta función se puede usar para actualizar opciones del tipo de interacción
    // basadas en la interacción seleccionada si es necesario
}

function limpiarTablaAtenciones() {
    try {
        // Destruir DataTable si existe
        if ($.fn.DataTable.isDataTable('#tabla_atenciones')) {
            $('#tabla_atenciones').DataTable().destroy();
        }
        
        // Limpiar contenido
        $('#tabla_atenciones tbody').empty();
        $('#tabla_atenciones thead tr').empty();
        
        // Agregar header básico
        $('#tabla_atenciones thead tr').append('<th><div align="center" class="Estilo3">CARGANDO...</div></th>');
        $('#tabla_atenciones tbody').append('<tr><td><div align="center" class="Estilo4">Cargando datos...</div></td></tr>');
        
        debugLog('Tabla limpiada');
    } catch (e) {
        console.error('Error limpiando tabla:', e);
    }
}

// Evento para cargar datos cuando se abre el modal
$('#detalle_atenciones').on('shown.bs.modal', function () {
    debugLog('Modal detalle_atenciones abierto, cargando datos...');
    buscar_atenciones();
});

$(document).ready(function() 
{   
    try {
        // No inicializar DataTable aquí, se hará después de cargar datos
        debugLog('Documento listo, inicializando sistema...');
        
        // Verificar que jQuery UI esté disponible antes de usar plugins que requieren regional
        if (typeof $.datepicker !== 'undefined' && $.datepicker.regional) {
            debugLog('jQuery UI datepicker regional disponible');
        }
        
        // Verificar otros plugins
        if (typeof $.timeEntry !== 'undefined') {
            debugLog('timeEntry plugin disponible');
        }
        
    } catch (e) {
        console.error('Error en document ready:', e);
        debugLog('Error en inicialización: ' + e.message);
    }
					
	recargarMotivo('');
	recargarLista(0);
	
	$(window).focusout(function() {
		$(window).focus();
	});
	
	$(".loader").fadeOut("slow");
    $(".llamado").fadeOut("slow");
    
    // Manejo global de errores JavaScript
    window.addEventListener('error', function(e) {
        if (e.message.includes('regional') || e.message.includes('setDefaults')) {
            console.warn('Error relacionado con regionalización ignorado:', e.message);
            debugLog('Error regional capturado y manejado: ' + e.message);
            return true; // Previene que se muestre en consola
        }
    });
	
	$(".llamado").click(function() { 
    	$(".llamado").fadeOut("slow");
    });
	
	$('a[data-toggle="tab"]').on('show.bs.tab', function (e) {
	    var target = $(e.target).attr("href") // activated tab
		if ((target=='#inbox') || (target=='#at_pendientes'))
	    {
		  limpiar_todo();
		}
	});
	
	ajax_atenciones_activas(3); //listar las ya tomadas por el ejecutivo
	//ajax_atenciones_pendientes(5); //listar las ya tomadas por el ejecutivo
	
	var input =  $('#para');
    input.change ( function () {
    $ ( " .bootstrap-tagsinput input " ) [ 0 ]. value  =  ' ' ;
    });	
	
	$("textarea").blur(function()
	{
		$.get('chat_escribiendo_mensajeEdit_detalle.php', function(data) 
		{
        	debugLog(data);
		});
	});

	$("textarea").focus(function()
	{
		$.get('chat_escribiendo_mensaje_detalle.php', function(data) 
		{
        	debugLog(data);
		});
	});

	$("#saveCreateForm").click(function() 
	{
		<?php
        foreach ($_SESSION['contactos'] as $v1=>$v2) 
		{
		?>
		    var <?php echo $v2['field'];?> = $('#<?php echo $v2['field'];?>').val();
            <?php echo $v2['field'];?> = <?php echo $v2['field'];?>.trim();
		    if ((<?php echo $v2['requerido'];?>=='1') && (<?php echo $v2['field'];?> == ''))
			{	
				    alert ('El campo <?php echo $v2['campo'];?> es requerido!!');	
		            return false;
			}
		<?php
		}
        ?>
		
		var idatencion = $('#uc_id_interacciones_activas').val();
		$.ajax
		({
				url: './ajax/ajax_email_directorio_detalle.php',
				type: 'POST',
				dataType: 'html',
			    <?php
		        $texto='';
			    foreach ($_SESSION['contactos'] as $v1=>$v2) 
				{
      				  $texto=$texto.",'".$v2['field']."':".$v2['field'];
				}
			    $texto=substr($texto,1);
			    $texto=$texto.",'id_atencion':";
			   // write_log($texto);
                ?>
                data: {<?php echo $texto;?>idatencion},  
				success: function(data)
			    {
					$('#contactForm1')[0].reset();
					document.getElementById("agregar_correcto").style.display = "block";
inbound_click(idcliente,campo1,campo2,campo5,campo4,'',campo6,$('#uc_nombre_cola').val(),$('#uc_tipo_cola').val(),$('#uc_id_interacciones_activas').val(),idcliente,$('#uc_origen').val(),$('#uc_id_unico_interaccion').val(),$('#uc_id_inbound_motivo').val(),$('#uc_motivo').val(),$('#uc_submotivo').val(), $('#uc_id_cola').val());
					
					document.getElementById("cerrar_crear").click();
					setInterval('crear_finalizado()',4000);
			    },
				error: function(xhr,response2)
			    {
				     debugLog(response2);
				}
		});		
debugLog('termino 2686');		
});


$("#saveEditForm").click(function() 
{
	    //debugLog('entró a 2692');
	    var sitio = '<?php echo($_SESSION["site"]);?>';
		var url_info_contacto = '<?php echo($_SESSION["url_info_contacto"]);?>';
        <?php
        foreach ($_SESSION['contactos'] as $v1=>$v2) 
		{
		?>
		    var <?php echo $v2['field'];?> = $('#e_<?php echo $v2['field'];?>').val();
            <?php echo $v2['field'];?> = <?php echo $v2['field'];?>.trim();
		    if ((<?php echo $v2['requerido'];?>=='1') && (<?php echo $v2['field'];?> == ''))
			{	
				    alert ('El campo <?php echo $v2['campo'];?> es requerido!!');
		            return false;
			}		
		<?php
		}
        ?>
		
		var idatencion = $('#uc_id_interacciones_activas').val();	
		$.ajax
		({
			url: './ajax/ajax_email_directorioedit_detalle.php',
			type: 'POST',
			<?php
		    $texto='';
			foreach ($_SESSION['contactos'] as $v1=>$v2) 
			{
      			  $texto=$texto.",'".$v2['field']."':".$v2['field'];
			}
			$texto=substr($texto,1);
			$texto=$texto.",'id_atencion':";
			write_log('Update:'.$texto);
            ?>			
			data: {<?php echo $texto;?>idatencion},
			success: function(data)
			{
				debugLog(data);		

				if(data == 11)
				{
					$('#contactForm2')[0].reset();
					document.getElementById("editar_correcto").style.display = "block";
           inbound_click(idcliente,campo1,campo2,campo5,campo4,'',campo6,$('#uc_nombre_cola').val(),$('#uc_tipo_cola').val(),$('#uc_id_interacciones_activas').val(),idcliente,$('#uc_origen').val(),$('#uc_id_unico_interaccion').val(),$('#uc_id_inbound_motivo').val(),$('#uc_motivo').val(),$('#uc_submotivo').val(), $('#uc_id_cola').val());
					
					document.getElementById("cerrar_editar").click();
					setInterval('editar_finalizado()',4000);
				}
				else if(data == 'Error1062')
				{
					alert ('El contacto ya existe en el directorio !!');
				} 
				{}
			},
			error: function(xhr,response2)
			{
				debugLog(response2);
			}
		});
	 
	   
		$.ajax
		({
			url: url_info_contacto,
			type: 'POST',
			<?php
		    $texto='';
			foreach ($_SESSION['contactos'] as $v1=>$v2) 
			{
      			  $texto=$texto.",'".$v2['field']."':".$v2['field'];
			}
			$texto=substr($texto,1);
            ?>			
			data: {"sitio": sitio,"idcliente":bc_idcliente,"opc":'2',<?php echo $texto;?>},
			success: function(data)
			{
				if(data['estado'] == 0)
				{
					//alert ('Contacto actualizado con exito !!');
					$("#editarContactoModal").modal("hide");
					
					$.ajax
					({
						type:"POST",
						url:"ajax_actualizacontacto_bd.php",
						data:{<?php echo $texto;?>},
						success:function(r)
						{
							if (r['estado']==0)
							{	
								  alert ('Contacto actualizado con exito !!');
								  var tipo_cola = $('#uc_tipo_cola').val();
								  var idcliente = $('#e_idcliente').val();
								  info(idcliente,tipo_cola,''); 	
								  document.getElementById("origen_contacto").innerHTML =$('#e_campo1').val();				  
							}
							else
								alert (r['texto']);
						}
					});
				}
				else
				{
					alert ('Error al actualizar el contacto: '+data['texto']);
				} 
			},
			error: function(xhr,response2)
			{
				debugLog(response2);
			}
		});
		
	  /*
		$("#editarContactoModal").modal("hide");
				
	    <?php
		/*
		$texto='';
		foreach ($_SESSION['contactos'] as $v1=>$v2) 
		{
      	  $texto=$texto.",'".$v2['field']."':".$v2['field'];
		}
		$texto=substr($texto,1);
		*/
        ?>
	
		$.ajax
		({
			type:"POST",
			url:"ajax_actualizacontacto_bd.php",
			data:{<?php echo $texto;?>},
			success:function(r)
			{
				if (r['estado']==0)
				{	
					  alert ('Contacto actualizado con exito !!');
					  var tipo_cola = $('#uc_tipo_cola').val();
					  var idcliente = $('#e_idcliente').val();
					  info(idcliente,tipo_cola,''); 	
					  document.getElementById("origen_contacto").innerHTML =$('#e_campo1').val();				  
				}
				else
					alert (r['texto']);
			}
		});   
		*/
debugLog('salio en 2837');	
});
	

tinymce.init({
			selector: "#tinymce",
			theme: 'modern',
			language: 'es',
			convert_urls: false,
			table_grid: false,
			table_appearance_options: false,
			forced_root_block : false,
			force_br_newlines : true,
			force_p_newlines : false,
			paste_data_images: true,
			images_upload_handler: function (blobInfo, success, failure) {
				success("data:" + blobInfo.blob().type + ";base64," + blobInfo.base64());
			},
			valid_elements : '*[*]',
			fullpage_default_encoding: "UTF-8",
			images_dataimg_filter: function(img) {
				return img.hasAttribute('internal-blob');
			  },

			  apply_source_formatting : false,                //added option
					verify_html : false,
					autoresize_min_height: 350,
					autoresize_max_height: 400,
					insertdatetime_formats: ["%d-%m-%Y", "%I:%M:%S %p"],
					nonbreaking_force_tab: true,
					imageupload_url: '/var/www/html/agent/tinymce/plugins/imageupload/',
					paste_enable_default_filters: false,
					browser_spellcheck : true,
					branding: false,
<?php 

	if (isset($tinymce['powerpaste']) and $tinymce['powerpaste']==1) {
        echo 'plugins: ["advlist nonbreaking autolink autoresize lists charmap preview searchreplace code fullscreen insertdatetime powerpaste textcolor colorpicker table uploadimage"],';
	} else {
        echo 'plugins: ["advlist nonbreaking autolink autoresize lists charmap preview searchreplace code fullscreen insertdatetime textcolor colorpicker table uploadimage"],';
	}
?>        

					toolbar: ' undo redo  styleselect uploadimage | bold italic underline | fontselect  fontsizeselect | forecolor backcolor | alignleft aligncenter alignright alignjustify link image | numlist bullist outdent indent  | table |  searchreplace|   fullscreen ',
					font_formats:'Andale Mono=andale mono,times;Arial=arial,helvetica,sans-serif;Arial Black=arial black,avant garde;Book Antiqua=book antiqua,palatino;Comic Sans MS=comic sans ms,sans-serif;Courier New=courier new,courier;Georgia=georgia,palatino;Helvetica=helvetica;Impact=impact,chicago;Symbol=symbol;Tahoma=tahoma,arial,helvetica,sans-serif;Terminal=terminal,monaco;Times New Roman=times new roman,times;Trebuchet MS=trebuchet ms,geneva;Verdana=verdana',

					fontsize_formats: '8pt 10pt 12pt 14pt 18pt 24pt 36pt',
								// paste_retain_style_properties : "all",
			  // paste_strip_class_attributes : "none",
					style_formats: [
						{
						  title: 'Image Left',
						  selector: 'img',
						  styles: {
							'float': 'left',
							'margin': '0 10px 0 10px'
						  }
						},
						{
						  title: 'Image Right',
						  selector: 'img',
						  styles: {
							'float': 'right',
							'margin': '0 0 10px 10px'
						  }
						}
					],
				style_formats_merge: true,
					menubar:false,
					statusbar: true,

});


input_tags_1();	
	
});
//* $(document).ready *********************************************************************************	 

function finalizar_atencion()
{
	var uniqueid = $('#uc_id_unico_interaccion').val();
	var tipo = $('#uc_tipo_cola').val();
	var gestion = $('#uc_id_inbound_motivo').val();
	var id_activa = $('#uc_id_interacciones_activas').val();
 
	$.ajax
	({
		type:"POST",
      	url: './ajax/ajax_finalizar_atencion.php',
      	data: {'uniqueid': uniqueid,'tipo': tipo,'idgestion': gestion},
		success:function(data)
		{
			//alert (data); 
        	if (data == 1) 
			{
            	document.getElementById("cerrar_finalizar").click();
            	showSystemWarningToast('Para finalizar la atención debe ingresar motivo.');
          	}
			else
			{
            	location.reload();
          		debugLog(data);
          	}
		}
	});
}

function mostrar_msje(titulo,msje)
{
    showSystemWarningToast('Para finalizar la atención debe ingresar motivo.');
}
	
function editar_finalizado() 
{
	document.getElementById("editar_correcto").style.display = "none";
}
	
function click_submotivo(valor) 
{
	var motivo = document.getElementById("select_motivo");
	var opcion = motivo.options[motivo.selectedIndex].value;
	var submotivo_valor = valor;
	debugLog(submotivo_valor);
 	var motivoid = document.getElementById("uc_motivo");
	motivoid.value = opcion;
    var submotivoid = document.getElementById("uc_submotivo");
	submotivoid.value = submotivo_valor;
}
	
function crear_finalizado() 
{
	document.getElementById("agregar_correcto").style.display = "none";
}

function info(idcliente, tipocola,origen) 
{
	debugLog('Info(idcliente='+idcliente+',tipocola='+tipocola+',origen='+origen+')');
	var xmlhttp=new XMLHttpRequest();
  	xmlhttp.onreadystatechange=function() 
	{
    	if (this.readyState==4 && this.status==200) 
		{
      		 document.getElementById("llenadotabla2").innerHTML=this.responseText;
    	}

  	}
    xmlhttp.open("GET","getinfo.php?idcliente="+idcliente+"&tipocola="+tipocola+"&origen="+origen,true);
  	xmlhttp.send();
}	
    
    
function gestion() 
{
	var rut_1 = $('#uc_idcliente').val();
	var origen_1 = $('#uc_origen').val();
	var tipo_cola_1 = $('#uc_tipo_cola').val();
	
	var xmlhttp=new XMLHttpRequest();
  	xmlhttp.onreadystatechange=function() 
	{
    	if (this.readyState==4 && this.status==200) 
		{
      		document.getElementById("llenadotabla").innerHTML=this.responseText;
    	}
  	}

    xmlhttp.open("GET","getgestion.php?rut="+rut_1+"&origen="+origen_1+"&tipo_cola="+tipo_cola_1,true);
  	xmlhttp.send();
}

	
function mensajeestado() 
{
	document.getElementById('chatt').scrollTop=document.getElementById('chatt').scrollHeight;
}

	
// Funciones para manejar archivos multimedia unificados
function openFileSelector() {
	var fileInput = document.getElementById('file-multimedia');
	if (fileInput) {
		fileInput.click();
	} else {
		alert('Error: No se encontró el elemento de selección de archivos');
	}
}

function openFileSelectorRRSS() {
	document.getElementById('file-multimedia-rrss').click();
}

async function handleFileSelect(input) {
	if (input.files && input.files[0]) {
		await uploadFile(input.files[0], 'chat');
		input.value = ''; // Limpiar el input para permitir subir el mismo archivo de nuevo
	} else {
		alert('Error: No se seleccionó ningún archivo');
	}
}

async function handleFileSelectRRSS(input) {
	if (input.files && input.files[0]) {
		await uploadFile(input.files[0], 'rrss');
		input.value = ''; // Limpiar el input para permitir subir el mismo archivo de nuevo
	}
}

async function uploadFile(file, context) {
	var statusDiv = document.getElementById(context === 'rrss' ? 'upload-status-rrss' : 'upload-status');
	var uniqueid = document.getElementById("uc_id_unico_interaccion").value;
	var mensaje = context === 'rrss' ? $("#respuesta_agente").val() : $("#textarea").val();
	
	if (!uniqueid) {
		statusDiv.innerHTML = "❌ Error: No hay una conversación activa";
		statusDiv.style.color = "#dc3545";
		setTimeout(() => statusDiv.innerHTML = "", 3000);
		return;
	}
	
	// Determinar tipo de archivo (ahora async)
	try {
		var fileType = await getFileType(file);
		
		if (!fileType) {
			var extension = file.name.split('.').pop().toLowerCase();
			statusDiv.innerHTML = "❌ Archivo ." + extension + " no permitido.";
			statusDiv.style.color = "#dc3545";
			setTimeout(() => statusDiv.innerHTML = "", 5000);
			return;
		}
	} catch (error) {
		console.error('Error validando archivo:', error);
		statusDiv.innerHTML = "❌ Error validando archivo. Inténtelo nuevamente.";
		statusDiv.style.color = "#dc3545";
		setTimeout(() => statusDiv.innerHTML = "", 5000);
		return;
	}
	
	// Mostrar información del archivo siendo subido
	var fileSize = (file.size / 1024 / 1024).toFixed(2);
	statusDiv.innerHTML = "📤 Subiendo " + fileType.label + ": " + file.name + " (" + fileSize + "MB)...";
	statusDiv.style.color = "#fd7e14";
	
	// Crear FormData
	var formData = new FormData();
	formData.append(fileType.field, file);
	formData.append("mensaje", mensaje);
	formData.append("uniqueid", uniqueid);
	formData.append("tipo_cola", "4"); // WhatsApp
	
	// Enviar archivo
	var xhr = new XMLHttpRequest();
	xhr.open("POST", fileType.script, true);
	
	xhr.onreadystatechange = function() {
		if (this.readyState == 4) {
			if (this.status == 200) {
				try {
					// Intentar parsear como JSON
					var response = JSON.parse(this.responseText);
					
					if(response.success) {
						// Limpiar textarea
						if (context === 'rrss') {
							document.getElementById("respuesta_agente").value = "";
						} else {
							document.getElementById("textarea").value = "";
						}
						
						statusDiv.innerHTML = "✅ " + fileType.label.charAt(0).toUpperCase() + fileType.label.slice(1) + " enviado correctamente";
						statusDiv.style.color = "#28a745";
						setTimeout(() => statusDiv.innerHTML = "", 3000);
						
						// Mostrar notificación de éxito
						if (typeof showSystemSuccessToast === 'function') {
							showSystemSuccessToast(response.message);
						}
					} else {
						// Error del servidor con mensaje específico
						statusDiv.innerHTML = "❌ " + response.message;
						statusDiv.style.color = "#dc3545";
						setTimeout(() => statusDiv.innerHTML = "", 5000);
						
						// Mostrar notificación de error
						if (typeof showSystemErrorToast === 'function') {
							showSystemErrorToast(response.message);
						}
					}
				} catch (e) {
					// Respuesta no es JSON - compatibilidad con código anterior
					var responseText = this.responseText.trim();
					
					if(responseText == "1") {
						// Limpiar textarea
						if (context === 'rrss') {
							document.getElementById("respuesta_agente").value = "";
						} else {
							document.getElementById("textarea").value = "";
						}
						
						statusDiv.innerHTML = "✅ " + fileType.label.charAt(0).toUpperCase() + fileType.label.slice(1) + " enviado correctamente";
						statusDiv.style.color = "#28a745";
						setTimeout(() => statusDiv.innerHTML = "", 3000);
					} else {
						// Mostrar error específico del servidor
						statusDiv.innerHTML = "❌ Error: " + (responseText || 'Error desconocido al enviar ' + fileType.label);
						statusDiv.style.color = "#dc3545";
						setTimeout(() => statusDiv.innerHTML = "", 5000);
					}
				}
			} else {
				statusDiv.innerHTML = "❌ Error de conexión (" + this.status + "): No se pudo enviar el archivo";
				statusDiv.style.color = "#dc3545";
				setTimeout(() => statusDiv.innerHTML = "", 5000);
			}
		}
	};
	
	xhr.send(formData);
}

// Cargar configuración de archivos desde servidor
var whatsappFileConfig = null;

function loadWhatsAppFileConfig() {
	return new Promise((resolve, reject) => {
		if (whatsappFileConfig) {
			resolve(whatsappFileConfig);
			return;
		}
		
		var xhr = new XMLHttpRequest();
		xhr.open('GET', 'get_whatsapp_file_config.php', true);
		xhr.onreadystatechange = function() {
			if (this.readyState == 4) {
				if (this.status == 200) {
					try {
						whatsappFileConfig = JSON.parse(this.responseText);
						resolve(whatsappFileConfig);
					} catch (e) {
						reject('Error parseando configuración de archivos');
					}
				} else {
					reject('Error cargando configuración de archivos');
				}
			}
		};
		xhr.send();
	});
}

async function getFileType(file) {
	var extension = file.name.split('.').pop().toLowerCase();
	var size = file.size;
	var sizeMB = Math.round(size / 1024 / 1024 * 100) / 100;
	
	try {
		// Cargar configuración si no está disponible
		await loadWhatsAppFileConfig();
		
		// Buscar configuración para esta extensión
		var config = whatsappFileConfig.extensions[extension];
		
		if (!config) {
			if (typeof showSystemErrorToast === 'function') {
				showSystemErrorToast(`El tipo de archivo .${extension} no está permitido.`);
			} else {
				alert(`El tipo de archivo .${extension} no está permitido.`);
			}
			return null;
		}
		
		// Verificar si está permitido para envío
		if (!config.permitido_envio) {
			if (typeof showSystemErrorToast === 'function') {
				showSystemErrorToast(`El tipo de archivo .${extension} no está permitido para envío desde agentes.`);
			} else {
				alert(`El tipo de archivo .${extension} no está permitido para envío desde agentes.`);
			}
			return null;
		}
		
		// Verificar tamaño
		if (sizeMB > config.tamano_maximo_mb) {
			var message = `El archivo excede el tamaño máximo permitido de ${config.tamano_maximo_mb}MB para archivos .${extension}`;
			if (typeof showSystemWarningToast === 'function') {
				showSystemWarningToast(message);
			} else {
				alert(message);
			}
			return null;
		}
		
		// Determinar script según categoría
		var scriptMap = {
			'imagen': 'ws_subir_imagen.php',
			'documento': 'ws_subir_documentos.php',
			'audio': 'ws_subir_audio.php',
			'video': 'ws_subir_documentos.php' // Usar mismo script que documentos
		};
		
		var fieldMap = {
			'imagen': 'image',
			'documento': 'documento',
			'audio': 'audio',
			'video': 'documento'
		};
		
		return {
			field: fieldMap[config.categoria] || 'documento',
			script: scriptMap[config.categoria] || 'ws_subir_documentos.php',
			label: config.categoria
		};
		
	} catch (error) {
		console.error('Error cargando configuración:', error);
		
		// Fallback a validación estática si falla la configuración
		return getFileTypeStatic(file);
	}
}

// Función de respaldo con validación estática (solo permitir archivos configurados en BD)
function getFileTypeStatic(file) {
	var extension = file.name.split('.').pop().toLowerCase();
	var size = file.size;
	
	// Lista de extensiones permitidas según BD (solo estas están configuradas)
	var allowedExtensions = [
		'pdf', 'doc', 'docx', 'xls', 'xlsx', 'ppt', 'pptx', 'txt', 'zip', 'rar', // documentos
		'jpg', 'jpeg', 'png', 'gif', 'webp', // imágenes
		'mp3', 'wav', 'ogg', 'm4a', 'aac', // audio
		'mp4', 'avi', 'mov', 'wmv' // video
	];
	
	// Verificar que la extensión está permitida
	if (!allowedExtensions.includes(extension)) {
		if (typeof showSystemErrorToast === 'function') {
			showSystemErrorToast(`El tipo de archivo .${extension} no está configurado en el sistema.`);
		} else {
			alert(`El tipo de archivo .${extension} no está configurado en el sistema.`);
		}
		return null;
	}
	
	// Verificar imágenes
	if (['jpg', 'jpeg', 'png', 'gif', 'webp'].includes(extension)) {
		if (size > 10 * 1024 * 1024) { // 10MB
			if (typeof showSystemWarningToast === 'function') {
				showSystemWarningToast("La imagen es muy grande. Máximo 10MB permitido.");
			} else {
				alert("La imagen es muy grande. Máximo 10MB permitido.");
			}
			return null;
		}
		return {
			field: 'image',
			script: 'ws_subir_imagen.php',
			label: 'imagen'
		};
	}
	
	// Verificar documentos
	if (['pdf', 'doc', 'docx', 'xls', 'xlsx', 'ppt', 'pptx', 'txt', 'zip', 'rar'].includes(extension)) {
		var maxSize;
		var message;
		
		// Usar límites específicos según el tipo de archivo (valores de BD)
		if (extension === 'pdf') {
			maxSize = 15 * 1024 * 1024; // 15MB para PDF (según BD)
			message = "El PDF es muy grande. Máximo 15MB permitido.";
		} else if (extension === 'txt') {
			maxSize = 10 * 1024 * 1024; // 10MB para TXT
			message = "El archivo de texto es muy grande. Máximo 10MB permitido.";
		} else if (extension === 'zip') {
			maxSize = 20 * 1024 * 1024; // 20MB para ZIP (según BD)
			message = "El archivo ZIP es muy grande. Máximo 20MB permitido.";
		} else if (extension === 'rar') {
			maxSize = 200 * 1024 * 1024; // 200MB para RAR (según BD)
			message = "El archivo RAR es muy grande. Máximo 200MB permitido.";
		} else if (extension === 'doc' || extension === 'docx' || extension === 'xls' || extension === 'xlsx' || extension === 'ppt' || extension === 'pptx') {
			maxSize = 100 * 1024 * 1024; // 100MB para documentos Office
			message = "El documento de Office es muy grande. Máximo 100MB permitido.";
		} else {
			maxSize = 100 * 1024 * 1024; // 100MB para otros documentos
			message = "El documento es muy grande. Máximo 100MB permitido.";
		}
		
		if (size > maxSize) {
			if (typeof showSystemWarningToast === 'function') {
				showSystemWarningToast(message);
			} else {
				alert(message);
			}
			return null;
		}
		
		return {
			field: 'documento',
			script: 'ws_subir_documentos.php',
			label: 'documento'
		};
	}
	
	// Verificar audio
	if (['mp3', 'wav', 'ogg', 'm4a', 'aac'].includes(extension)) {
		if (size > 16 * 1024 * 1024) { // 16MB
			if (typeof showSystemWarningToast === 'function') {
				showSystemWarningToast("El audio es muy grande. Máximo 16MB permitido.");
			} else {
				alert("El audio es muy grande. Máximo 16MB permitido.");
			}
			return null;
		}
		return {
			field: 'audio',
			script: 'ws_subir_audio.php',
			label: 'audio'
		};
	}
	
	if (typeof showSystemErrorToast === 'function') {
		showSystemErrorToast(`El tipo de archivo .${extension} no está permitido.`);
	} else {
		alert(`El tipo de archivo .${extension} no está permitido.`);
	}
	return null; // Tipo no permitido
}

// CSS para animación de grabación
const style = document.createElement('style');
style.textContent = `
@keyframes blink {
	0%, 50% { opacity: 1; }
	51%, 100% { opacity: 0; }
}
`;
document.head.appendChild(style);

// Variables globales para grabación de audio
let mediaRecorder;
let audioChunks = [];
let isRecording = false;

function toggleAudioRecording() {
	if (!isRecording) {
		startRecording();
	} else {
		stopRecording();
	}
}

async function startRecording() {
	try {
		const stream = await navigator.mediaDevices.getUserMedia({ audio: true });
		mediaRecorder = new MediaRecorder(stream);
		audioChunks = [];
		
		mediaRecorder.ondataavailable = event => {
			audioChunks.push(event.data);
		};
		
		mediaRecorder.onstop = () => {
			const audioBlob = new Blob(audioChunks, { type: 'audio/wav' });
			uploadAudioRecording(audioBlob);
			
			// Detener el stream
			stream.getTracks().forEach(track => track.stop());
		};
		
		mediaRecorder.start();
		isRecording = true;
		
		// Actualizar UI
		const recordBtn = document.getElementById('record-btn-rrss');
		const indicator = document.getElementById('recording-indicator');
		recordBtn.style.background = '#ff4444';
		recordBtn.title = 'Detener grabación';
		indicator.style.display = 'block';
		
		// Cambiar el ícono a "stop"
		recordBtn.innerHTML = `
			<circle cx="12" cy="12" r="8" fill="#ffffff"/>
			<rect x="9" y="9" width="6" height="6" fill="#ff4444"/>
		`;
		
		document.getElementById('upload-status-rrss').innerHTML = "🎤 Grabando audio...";
		document.getElementById('upload-status-rrss').style.color = "#dc3545";
		
	} catch (error) {
		console.error('Error accessing microphone:', error);
		alert('❌ Error al acceder al micrófono.\n Por favor, verifica que tu navegador tenga permisos para usar el micrófono. \n - Si ves un ícono de micrófono en la barra de direcciones, haz clic y permite el acceso. \n - Si denegaste el permiso, revisa la configuración de tu navegador y habilita el micrófono para este sitio. \n - Prueba en otro navegador o dispositivo si el problema persiste..');
	}
}

function stopRecording() {
	if (mediaRecorder && isRecording) {
		mediaRecorder.stop();
		isRecording = false;
		
		// Restaurar UI
		const recordBtn = document.getElementById('record-btn-rrss');
		const indicator = document.getElementById('recording-indicator');
		recordBtn.style.background = '#f8f9fa';
		recordBtn.title = 'Grabar audio';
		indicator.style.display = 'none';
		
		// Restaurar ícono de micrófono
		recordBtn.innerHTML = `
			<path d="M12 2c-1.1 0-2 .9-2 2v6c0 1.1.9 2 2 2s2-.9 2-2V4c0-1.1-.9-2-2-2z" fill="#333333"/>
			<path d="M18 10c0 3.31-2.69 6-6 6s-6-2.69-6-6H4v2c0 4.41 3.59 8 8 8s8-3.59 8-8V10h-2z" fill="#333333"/>
			<path d="M12 18v2h2v2h-6v-2h2v-2c-3.31 0-6-2.69-6-6v-2h2v2c0 2.21 1.79 4 4 4s4-1.79 4-4V8h2v2c0 3.31-2.69 6-6 6z" fill="#333333"/>
		`;
		
		document.getElementById('upload-status-rrss').innerHTML = "⏹️ Procesando audio...";
		document.getElementById('upload-status-rrss').style.color = "#007bff";
	}
}

function uploadAudioRecording(audioBlob) {
	const uniqueid = document.getElementById("uc_id_unico_interaccion").value;
	const mensaje = document.getElementById("respuesta_agente").value;
	const statusDiv = document.getElementById('upload-status-rrss');
	
	if (!uniqueid) {
		statusDiv.innerHTML = "❌ Error: No hay una conversación activa";
		statusDiv.style.color = "#dc3545";
		setTimeout(() => statusDiv.innerHTML = "", 3000);
		return;
	}
	
	// Crear archivo con timestamp
	const timestamp = new Date().getTime();
	const fileName = `grabacion_${timestamp}.wav`;
	const audioFile = new File([audioBlob], fileName, { type: 'audio/wav' });
	
	// Mostrar información del archivo
	const fileSize = (audioFile.size / 1024 / 1024).toFixed(2);
	statusDiv.innerHTML = `📤 Subiendo audio grabado: ${fileName} (${fileSize}MB)...`;
	statusDiv.style.color = "#007bff";
	
	// Crear FormData
	const formData = new FormData();
	formData.append('audio', audioFile);
	formData.append('mensaje', mensaje);
	formData.append('uniqueid', uniqueid);
	formData.append('tipo_cola', '4'); // WhatsApp
	
	// Enviar archivo
	const xhr = new XMLHttpRequest();
	xhr.open('POST', 'ws_subir_audio.php', true);
	
	xhr.onreadystatechange = function() {
		if (this.readyState == 4) {
			if (this.status == 200) {
				const response = this.responseText.trim();
				
				if(response == "1") {
					// Limpiar textarea
					document.getElementById("respuesta_agente").value = "";
					
					statusDiv.innerHTML = "✅ Audio grabado enviado correctamente";
					statusDiv.style.color = "#28a745";
					setTimeout(() => statusDiv.innerHTML = "", 3000);
				} else {
					statusDiv.innerHTML = "❌ Error: " + (response || 'Error desconocido al enviar audio');
					statusDiv.style.color = "#dc3545";
					setTimeout(() => statusDiv.innerHTML = "", 5000);
				}
			} else {
				statusDiv.innerHTML = "❌ Error de conexión (" + this.status + "): No se pudo enviar el audio";
				statusDiv.style.color = "#dc3545";
				setTimeout(() => statusDiv.innerHTML = "", 5000);
			}
		}
	};
	
	xhr.send(formData);
}

function insert() 
{
	var mensaje = $("#textarea").val().trim();
	if (mensaje === "") {
		var statusDiv = document.getElementById('upload-status');
		statusDiv.innerHTML = "⚠️ Escribe un mensaje";
		statusDiv.style.color = "#ffc107";
		setTimeout(() => statusDiv.innerHTML = "", 3000);
		return;
	}
	
	var xhr = new XMLHttpRequest();
	xhr.open('POST', 'chat_insert_message_detalle.php', true);
	xhr.setRequestHeader('Content-type', 'application/x-www-form-urlencoded');
	xhr.onreadystatechange = function(){
		if (xhr.readyState == 4 && xhr.status == 200) {
			var statusDiv = document.getElementById('upload-status');
			statusDiv.innerHTML = "✅ Mensaje enviado";
			statusDiv.style.color = "#28a745";
			setTimeout(() => statusDiv.innerHTML = "", 2000);
		}
	}
	var x = $("#textarea").val();
	var y = document.getElementById("uc_id_unico_interaccion").value;
	xhr.send("mensaje="+ encodeURIComponent(x) + "&codigo="+y);
	document.getElementById("textarea").value = "";
} //function insert() 

function inserta_mensaje() 
{
	var mensaje = $("#respuesta_agente").val().trim();
	if (mensaje === "") {
		var statusDiv = document.getElementById('upload-status-rrss');
		statusDiv.innerHTML = "⚠️ Escribe un mensaje";
		statusDiv.style.color = "#ffc107";
		setTimeout(() => statusDiv.innerHTML = "", 3000);
		return;
	}
	
	var tipo_mensaje = document.getElementById("uc_tipo_cola").value;
	var uniqueid = document.getElementById("uc_id_unico_interaccion").value;
	var id_cola = document.getElementById("uc_id_cola").value;
	var id_inbound = document.getElementById("uc_id_inbound_motivo").value;
	var origen = document.getElementById("uc_origen").value;
	
	var parametros = {
		"tipo_mensaje" : tipo_mensaje,
		"uniqueid" : uniqueid,
		"mensaje": mensaje,
		"id_cola": id_cola,
		"id_inbound": id_inbound,
		"origen": origen
	};
	
	$.ajax({
		data: parametros,
		url: 'ajax_inserta_mensaje.php',
		type: 'post',
		success: function (data) {
			document.getElementById("respuesta_agente").value = "";
			var statusDiv = document.getElementById('upload-status-rrss');
			statusDiv.innerHTML = "✅ Mensaje enviado";
			statusDiv.style.color = "#28a745";
			setTimeout(() => statusDiv.innerHTML = "", 2000);
		}
	});
} 

	
function scrollAbajo() 
{
	debugLog("SCROLL ABAJO");
	document.getElementById('chatt').scrollTop=document.getElementById('chatt').scrollHeight;
}
	
function limpiar_todo()
{	
i=0;	
//debugLog('limpiar_todo 1');
	
var id_activa = $('#uc_id_interacciones_activas').val();
//alert(id_activa);	
//debugLog('limpiar_todo 1.a');	
if (id_activa.trim() != '')
	document.getElementById('a_'+id_activa).style.backgroundColor='#FFFFFF';
	
// interacciones tipo 1 al 4
//debugLog('limpiar_todo 2');	
document.getElementById("comentario_seleccionado").value =""; //comentario de la interaccion
document.getElementById("motivo_seleccionado").value =""; 
document.getElementById("submotivo_seleccionado").value =""; 
document.getElementById("select_comentario_3").value =""; 
document.getElementById("ani").value =""; 
document.getElementById("cola_contacto").value =""; 	

//debugLog('limpiar_todo 3');		
document.getElementById("comentario_seleccionado").style.display = "none"; //comentario de la interaccion
document.getElementById("motivo_seleccionado").style.display = "none";
document.getElementById("submotivo_seleccionado").style.display = "none";
document.getElementById("select_comentario_3").style.display = "none"; 
document.getElementById("ani").style.display = "none";
document.getElementById("cola_contacto").style.display = "none";	

//debugLog('limpiar_todo 4');		
document.getElementById("button_buscar").style.display = "none"; //crear contacto
document.getElementById("button_editar").style.display = "none";//editar contacto
<?php
$voz_out = $_SESSION["voz_out"];
if (($voz_out == 1)||($voz_inb == 1)) 
{	
?>	
document.getElementById("llamar_verde").style.display = "none";	
document.getElementById("llamar_gris").style.display = "none";
document.getElementById("webrtc_caja").style.display = "none"; 	
<?php
}	
?>	
//debugLog('limpiar_todo 5');		
document.getElementById("ani_voz").style.display = "none";
document.getElementById("tipo_voz").style.display = "none";		

//debugLog('limpiar_todo 6');		
document.getElementById("texto_email").style.display = "none"; //email	
document.getElementById("texto_fecha_envio").style.display = "none"; //email
document.getElementById("texto_asunto").style.display = "none"; //email		
document.getElementById("email_caja").style.display = "none"; //email		
document.getElementById("textarea").value ="";  //chat
document.getElementById("respuesta_agente").value =""; //whatsapp
document.getElementById("textarea").style.display = "none";
document.getElementById("respuesta_agente").style.display = "none";

// interaccion tipo 5 - outbound asistido
//debugLog('limpiar_todo 7');		
var uc_idcliente = document.getElementById("uc_idcliente");
uc_idcliente.value = '';		
var uc_nombre = document.getElementById("uc_nombre");
uc_nombre.value = '';	
var uc_apellidos = document.getElementById("uc_apellidos");
uc_apellidos.value = '';		
var uc_telefono = document.getElementById("uc_telefono");
uc_telefono.value = '';	
//debugLog('limpiar_todo 8');		
var uc_correo = document.getElementById("uc_correo");
uc_correo.value = '';			
var uc_comentario = document.getElementById("uc_comentario");
uc_comentario.value = '';	
var uc_celular = document.getElementById("uc_celular");
uc_celular.value = '';		
var uc_nombre_cola = document.getElementById("uc_nombre_cola");
uc_nombre_cola.value = '';			
var uc_tipo_cola = document.getElementById("uc_tipo_cola");
uc_tipo_cola.value = '';	
//debugLog('limpiar_todo 9');		
var uc_id_interacciones_activas = document.getElementById("uc_id_interacciones_activas");
uc_id_interacciones_activas.value = '';		
var uc_origen = document.getElementById("uc_origen");
uc_origen.value = '';			
var uc_id_unico_interaccion = document.getElementById("uc_id_unico_interaccion");
uc_id_unico_interaccion.value = '';		
var uc_id_inbound_motivo = document.getElementById("uc_id_inbound_motivo");
uc_id_inbound_motivo.value = '';	
var uc_motivo = document.getElementById("uc_motivo");
uc_motivo.value = '';	
var uc_submotivo = document.getElementById("uc_submotivo");
uc_submotivo.value = '';	
//debugLog('limpiar_todo 10');		
var uc_id_cola = document.getElementById("uc_id_cola");
uc_id_cola.value = '';		
var uc_registro = document.getElementById("uc_registro");
uc_registro.value = '';	
var uc_tabla = document.getElementById("uc_tabla");
uc_tabla.value = '';	
var uc_id_tabla = document.getElementById("uc_id_tabla");
uc_id_tabla.value = '';	
var uc_random = document.getElementById("uc_random");
uc_random.value = '';	

//debugLog('limpiar_todo 11');		
document.getElementById("contenedor_2").style.display = "none"; //info cliente interaccion entrante
//debugLog('limpiar_todo 11/1');		
document.getElementById("contenedor_3").style.display = "none"; //info de la interaccion	
//debugLog('limpiar_todo 11/2');	
document.getElementById("chat_caja2").style.display = "none";
//debugLog('limpiar_todo 11/3');		
document.getElementById("chat_caja").style.display = "none";
//debugLog('limpiar_todo 11/4');		
document.getElementById("contenedor_asistido_1").style.display = "none";
//debugLog('limpiar_todo 11/5');		
document.getElementById("contenedor_asistido_2").style.display = "none";	
//debugLog('limpiar_todo 11/6');		
document.getElementById("contenedor_4").style.display = "none";	
//debugLog('limpiar_todo 11/7');		
document.getElementById("contenedor_5").style.display = "none";	
//debugLog('limpiar_todo 11/8');	
document.getElementById("contenedor_asistido_3").style.display = "none";	
//debugLog('limpiar_todo 11/9');		
}
	
function cautivo_click(campana,tabla,registro,fono,id,site,contacto,intentos) 
{ 
  clearInterval(interval_timer);
	
  //alert (campana+'/'+tabla+'/'+registro+'/'+fono+'/'+id+'/'+site+'/'+contacto);
  limpiar_todo();
  document.getElementById('a_'+id).style.backgroundColor='EFEFEF';
	
  var uc_tipo_campana = document.getElementById("uc_tipo_campana");
  uc_tipo_campana.value = 'cautiva';		
	
  document.getElementById("contenedor_asistido_1").style.display = "block";	
  document.getElementById("contenedor_asistido_2").style.display = "block";		

  var uc_id_interacciones_activas = document.getElementById("uc_id_interacciones_activas");
  uc_id_interacciones_activas.value = id;	
  var uc_telefono = document.getElementById("uc_telefono");
  uc_telefono.value = fono;
  var uc_registro = document.getElementById("uc_registro");
  uc_registro.value = registro;	
  var uc_tabla = document.getElementById("uc_tabla");
  uc_tabla.value = tabla;	
  var uc_site = document.getElementById("uc_site");
  uc_site.value = site;	
  var uc_campana = document.getElementById("uc_campana");
  uc_campana.value = campana;	
	
  document.getElementById("nombre_contacto_2").innerHTML=contacto; 		
  document.getElementById("intentos_contacto").innerHTML=intentos; 			
  document.getElementById("fono_llamar").value =fono;
	
  var parametros = {
		"tabla" : tabla,
		"registro" : registro,
	    "campana": campana,
	    "tipo":'cautivo',
		"id":id	
	};
	$.ajax({
		data: parametros,
		url: 'info_contacto_campana.php',
    	type: 'POST',
    	dataType: 'JSON',
		success: function (response) 
		{
		    //alert(response["estado"]);
			debugLog("Estado:"+response["estado"]);
            switch (response["estado"]) 
		
							  
			{
				  case 1: document.getElementById("llenado_campana").innerHTML=response["texto"];

						  var uc_tipo_campana = document.getElementById("uc_tipo_campana");
						  uc_tipo_campana.value = 'cautiva';		

						  document.getElementById("contenedor_asistido_1").style.display = "block";	
						  document.getElementById("contenedor_asistido_2").style.display = "block";		

						  var uc_id_interacciones_activas = document.getElementById("uc_id_interacciones_activas");
						  uc_id_interacciones_activas.value = id;	
						  var uc_telefono = document.getElementById("uc_telefono");
						  uc_telefono.value = fono;
						  var uc_registro = document.getElementById("uc_registro");
						  uc_registro.value = registro;	
						  var uc_tabla = document.getElementById("uc_tabla");
						  uc_tabla.value = tabla;	
						  var uc_site = document.getElementById("uc_site");
						  uc_site.value = site;	
						  var uc_campana = document.getElementById("uc_campana");
						  uc_campana.value = campana;	

						  document.getElementById("nombre_contacto_2").innerHTML=contacto; 		
						  document.getElementById("intentos_contacto").innerHTML=intentos; 			
						  document.getElementById("fono_llamar").value =fono;
															
					      break;
					
				  case 2: //el registro no se encuentra en interacciones activas
					      alert (response["detalle"]);
					
						  debugLog('Elimina DIV');
						  var fDiv = document.getElementById("atenciones");
						  var c=document.getElementById(id);
						  fDiv.removeChild(c); //first check on which node your required node
						  debugLog('Elimina DIV FIN');		
					
						  break;
					
				  case 3: //la campaña no se encuentra activa	
					      debugLog('resp:'+response["detalle"]);
					      alert (response["detalle"]);				
						  break;
			}
			
		}
	});	

}
function cambiar_campana()
{	
  	var uc_cautiva = document.getElementById("set_tabla_cautiva");
  	uc_cautiva.value = '';
	
	$("#regs_cautiva_Modal .close").click();
	obtiene_registro_cautiva();
}	
	
function selecciona_campana_cautiva(tabla,campana)
{	
	//alert(tabla+'/'+campana);
  	var uc_cautiva = document.getElementById("set_tabla_cautiva");
  	uc_cautiva.value = tabla;
	
  	document.getElementById("titulo_camp").innerHTML= campana.toUpperCase();
	
	$("#cautivaModal .close").click();
	obtiene_registro_cautiva();
}
	
function obtiene_registro_cautiva() 
{ 
    var tabla = document.getElementById("set_tabla_cautiva").value;
	if (tabla=='') //No ha seleccionado aún una tabla cautiva
	{	  
					$.ajax({
						data: {},
						url: 'lista_campanas_cautivas.php',
						type: 'POST',
						dataType: 'json',
						success: function (data) 
						{
							switch (data.resp) 
							{
								  //alert(data.resp); 
								  case 0:
									alert('No existen campañas con registro para discar.');
									break;
								  case -1:
									alert ('Usted ya posee un registro de campaña cautiva asignado para discar. Para obtener un nuevo registro debe terminar esa gestión.');	
									break;
								default:
									document.getElementById("lista_campanas_cautivas").innerHTML=data.info;
									$('#cautivaModal').modal('show');
									break;
							}
						}
				  });
	}
	else
	{	  
				  var parametros = {
						"tabla" : tabla
					};
					$.ajax({
						data: parametros,
						url: 'lista_registros_cautiva.php',
						type: 'POST',
						dataType: 'html',
						success: function (data) 
						{
								if(data!=2)
								{
									 document.getElementById("lista_registros_cautiva").innerHTML=data;
									 $('#regs_cautiva_Modal').modal('show');
								}
							    else
   									  alert ('Usted ya posee un registro de campaña cautiva asignado para discar. Para obtener un nuevo registro debe terminar esa gestión.');	
						}
				  });
	}
}
	
function asistido_click(campana,tabla,registro,fono,id,site,contacto,intentos,uniqueid) 
{ 
  //alert (campana+'/'+tabla+'/'+registro+'/'+fono+'/'+id+'/'+site+'/'+contacto);
  clearInterval(interval_timer);	
	
  limpiar_todo();
	
  var tipoagenda = document.getElementById('tipoagenda');
  tipoagenda.selectedIndex = 0;
	
  var tipoagenda_3 = document.getElementById('tipoagenda_3');
  tipoagenda_3.selectedIndex = 0;	
	
  document.getElementById("agenda").value = "";		
  document.getElementById("agenda_3").value = "";			
	
  document.getElementById('a_'+id).style.backgroundColor='EFEFEF';
	
  var uc_tipo_campana = document.getElementById("uc_tipo_campana");
  uc_tipo_campana.value = 'asistida';	
	
  document.getElementById("contenedor_asistido_1").style.display = "block";	
  document.getElementById("contenedor_asistido_2").style.display = "block";		
  //document.getElementById("discar_img").src="imagenes/asistido_40px.png";	
  //document.getElementById("discar_img").style.display = "block";
  var tipo = campana.substring(0,campana.indexOf("_")+1);
  var tipo2='';
  if (tipo=='CB_')
	   tipo2=' (CALLBACK)';
  //document.getElementById("nombre_campana").innerHTML = campana+tipo2;
  var uc_id_interacciones_activas = document.getElementById("uc_id_interacciones_activas");
  uc_id_interacciones_activas.value = id;	
  var uc_telefono = document.getElementById("uc_telefono");
  uc_telefono.value = fono;
  var uc_registro = document.getElementById("uc_registro");
  uc_registro.value = registro;	
  var uc_tabla = document.getElementById("uc_tabla");
  uc_tabla.value = tabla;	
  var uc_site = document.getElementById("uc_site");
  uc_site.value = site;	
  var uc_campana = document.getElementById("uc_campana");
  uc_campana.value = campana;		

  var uc_uniqueid = document.getElementById("uc_uniqueid");
  uc_uniqueid.value = uniqueid;		
	
  document.getElementById("nombre_contacto_2").innerHTML=contacto; 	
  document.getElementById("intentos_contacto").innerHTML=intentos + ' (Discados Realizados)'; 		
  document.getElementById("fono_llamar").value =fono;
	
  var parametros = {
		"tabla" : tabla,
		"registro" : registro,
	   "campana": campana,
	   "tipo":'asistido',
		"id":id   
	};
	$.ajax({
		data: parametros,
		url: 'info_contacto_campana.php',
    	type: 'POST',
    	dataType: 'JSON',
		success: function (response) 
		{
		    //alert(response["estado"]);
			debugLog("Estado:"+response["estado"]);
            switch (response["estado"])				  
			{
				  case 1: document.getElementById("llenado_campana").innerHTML=response["texto"];
						  <?php
						  if ($cliente_omega == 'GM')
						  {
						  ?>
							 campana_gm(tabla,site,registro);
						  <?php
						  }
						  ?>			

						  var tipoagenda = document.getElementById('tipoagenda');
						  tipoagenda.selectedIndex = 0;

						  var tipoagenda_3 = document.getElementById('tipoagenda_3');
						  tipoagenda_3.selectedIndex = 0;	

						  document.getElementById("agenda").value = "";		
						  document.getElementById("agenda_3").value = "";			

						  document.getElementById('a_'+id).style.backgroundColor='EFEFEF';

						  var uc_tipo_campana = document.getElementById("uc_tipo_campana");
						  uc_tipo_campana.value = 'asistida';	


						  document.getElementById("contenedor_asistido_1").style.display = "block";	
						  document.getElementById("contenedor_asistido_2").style.display = "block";		
						  //document.getElementById("discar_img").src="imagenes/asistido_40px.png";	
						  //document.getElementById("discar_img").style.display = "block";
						  var tipo = campana.substring(0,campana.indexOf("_")+1);
						  var tipo2='';
						  if (tipo=='CB_')
							   tipo2=' (CALLBACK)';
						  //document.getElementById("nombre_campana").innerHTML = campana+tipo2;
						  var uc_id_interacciones_activas = document.getElementById("uc_id_interacciones_activas");
						  uc_id_interacciones_activas.value = id;	
						  var uc_telefono = document.getElementById("uc_telefono");
						  uc_telefono.value = fono;
						  var uc_registro = document.getElementById("uc_registro");
						  uc_registro.value = registro;	
						  var uc_tabla = document.getElementById("uc_tabla");
						  uc_tabla.value = tabla;	
						  var uc_site = document.getElementById("uc_site");
						  uc_site.value = site;	
						  var uc_campana = document.getElementById("uc_campana");
						  uc_campana.value = campana;		

						  var uc_uniqueid = document.getElementById("uc_uniqueid");
						  uc_uniqueid.value = uniqueid;		

						  document.getElementById("nombre_contacto_2").innerHTML=contacto; 	
						  document.getElementById("intentos_contacto").innerHTML=intentos + ' (Discados Realizados)'; 		
						  document.getElementById("fono_llamar").value =fono;
					
					      break;
					
				  case 2: //el registro no se encuentra en interacciones activas
					        alert (response["detalle"]);
					
							debugLog('Elimina DIV');
							var fDiv = document.getElementById("atenciones");
							var c=document.getElementById(id);
							fDiv.removeChild(c); //first check on which node your required node
							debugLog('Elimina DIV FIN');		
					
						    break;
					
				  case 3: //la campaña no se encuentra activa	
					        debugLog('resp:'+response["detalle"]);
					        alert (response["detalle"]);				
						    break;
			}
			
		}
	});	
}

function progresivo_click(campana,tabla,registro,fono,id,site,contacto,intentos,callid) 
{ 
  //alert (campana+'/'+tabla+'/'+registro+'/'+fono+'/'+id+'/'+site+'/'+contacto+'/'+intentos+'/'+callid);

  clearInterval(interval_timer);	
	
  limpiar_todo();
  document.getElementById('a_'+id).style.backgroundColor='EFEFEF';
	
  var uc_tipo_campana = document.getElementById("uc_tipo_campana");
  uc_tipo_campana.value = 'progresiva';	
	
  document.getElementById("contenedor_asistido_1").style.display = "block";	
  document.getElementById("contenedor_asistido_3").style.display = "block";		
  //document.getElementById("discar_img").src="imagenes/asistido_40px.png";	
  //document.getElementById("discar_img").style.display = "block";
  var tipo = campana.substring(0,campana.indexOf("_")+1);
  var tipo2='';
  if (tipo=='CB_')
	   tipo2=' (CALLBACK)';
  //document.getElementById("nombre_campana").innerHTML = campana+tipo2;
  var uc_id_interacciones_activas = document.getElementById("uc_id_interacciones_activas");
  uc_id_interacciones_activas.value = id;	
  var uc_telefono = document.getElementById("uc_telefono");
  uc_telefono.value = fono;
  var uc_registro = document.getElementById("uc_registro");
  uc_registro.value = registro;	
  var uc_tabla = document.getElementById("uc_tabla");
  uc_tabla.value = tabla;	
  var uc_site = document.getElementById("uc_site");
  uc_site.value = site;	
  var uc_campana = document.getElementById("uc_campana");
  uc_campana.value = campana;		
  var uc_uniqueid = document.getElementById("uc_uniqueid");
  uc_uniqueid.value = callid;		
		
  document.getElementById("nombre_contacto_3").innerHTML=contacto; 	
  document.getElementById("intentos_contacto_3").innerHTML=intentos + ' (Discados Realizados)'; 		
 //alert ('callid:'+callid);	
	
  var parametros = {
		"tabla" : tabla,
		"registro" : registro,
	   "campana": campana,
	   "tipo":'progresivo',
	   "id":id
	};
	$.ajax({
		data: parametros,
		url: 'info_contacto_campana.php',
    	type: 'POST',
    	dataType: 'JSON',
		success: function (response) 
		{
		    //alert(response["estado"]);
			debugLog("Estado:"+response["estado"]);
            switch (response["estado"]) 
			{
				  case 1: document.getElementById("llenado_campana").innerHTML=response["texto"];

						  var uc_tipo_campana = document.getElementById("uc_tipo_campana");
						  uc_tipo_campana.value = 'progresiva';	

						  document.getElementById("contenedor_asistido_1").style.display = "block";	
						  document.getElementById("contenedor_asistido_3").style.display = "block";		
						  //document.getElementById("discar_img").src="imagenes/asistido_40px.png";	
						  //document.getElementById("discar_img").style.display = "block";
						  var tipo = campana.substring(0,campana.indexOf("_")+1);
						  var tipo2='';
						  if (tipo=='CB_')
							   tipo2=' (CALLBACK)';
						  //document.getElementById("nombre_campana").innerHTML = campana+tipo2;
						  var uc_id_interacciones_activas = document.getElementById("uc_id_interacciones_activas");
						  uc_id_interacciones_activas.value = id;	
						  var uc_telefono = document.getElementById("uc_telefono");
						  uc_telefono.value = fono;
						  var uc_registro = document.getElementById("uc_registro");
						  uc_registro.value = registro;	
						  var uc_tabla = document.getElementById("uc_tabla");
						  uc_tabla.value = tabla;	
						  var uc_site = document.getElementById("uc_site");
						  uc_site.value = site;	
						  var uc_campana = document.getElementById("uc_campana");
						  uc_campana.value = campana;		
						  var uc_uniqueid = document.getElementById("uc_uniqueid");
						  uc_uniqueid.value = callid;		

						  document.getElementById("nombre_contacto_3").innerHTML=contacto; 	
						  document.getElementById("intentos_contacto_3").innerHTML=intentos + ' (Discados Realizados)'; 		
						 //alert ('callid:'+callid);	
										
					      break;
					
				  case 2: //el registro no se encuentra en interacciones activas
					      alert (response["detalle"]);
					
						  debugLog('Elimina DIV');
						  var fDiv = document.getElementById("atenciones");
						  var c=document.getElementById(id);
						  fDiv.removeChild(c); //first check on which node your required node
						  debugLog('Elimina DIV FIN');		
					
						  break;
					
				  case 3: //la campaña no se encuentra activa	
					      debugLog('resp:'+response["detalle"]);
					      alert (response["detalle"]);				
						  break;
			}
			
		}
	});	

}
		
function anexo_click(origen,tipo,id) 
{   
	debugLog("*** ANEXO_CLICK() ******");
	
	var html = "";
	clearInterval(interval_timer);
	
	limpiar_todo();
	//alert(tipo);
	
	var es_webrtc = '<?php echo($_SESSION['webrtc']);?>';
	if (es_webrtc == 1) 
	{
		interval_timer_2 = setInterval(function(){actualiza_botones_webrtc(tipo,origen,'anexo_click');}, 1000);
	}

	document.getElementById('a_'+id).style.backgroundColor='EFEFEF';
	
	document.getElementById("ani_voz").style.display = "block"; //comentario de la interaccion
    document.getElementById("tipo_voz").style.display = "block";
   
	safeSetProperty("ani_voz", "innerHTML", origen);
	safeSetProperty("tipo_voz", "innerHTML", tipo);
	var uc_id_interacciones_activas = safeGetElement("uc_id_interacciones_activas");
	if (uc_id_interacciones_activas) uc_id_interacciones_activas.value = id;		
	
	safeSetProperty("llamar_img_voz", "src", "imagenes/asistido_40px_2.png");
	safeSetProperty("llamar_img_voz", "style.display", "block");
	
	safeSetProperty("contenedor_4", "style.display", "block");
	safeSetProperty("contenedor_5", "style.display", "block");	
}
	
function inbound_click_2(id_interaccion)
{
	        // detengo el timer por si está en ejecución
			clearInterval(interval_timer);
	
	        // limpio la ventana de conversaciones 
			document.getElementById('ventana_conversacion').innerHTML = "";
				
	        //alert (id_interaccion);
			var parametros = 
			{
				"interacciones_activas" : id_interaccion
			};
			$.ajax({
			data: parametros,
			url: 'ajax_obtiene_interaccion.php',
			type: 'POST',
			dataType: 'JSON',
			success: function (response) 
			{		
				var idcliente='',nombre_cola='',tipo_cola='',id_inter_activa='',origen='',uniqueid='',id_gestion='',id_cola='',nombre='',apellidos='',telefono='',correo='',celular='',motivo='',submotivo='',comentario='';
				
				idcliente=response["id_cliente"];
				nombre_cola=response["nombre_cola"];
				tipo_cola=response["tipo_cola"];
				id_inter_activa=id_interaccion;
				origen=response["origen"];
				uniqueid=response["uniqueid"];
				id_gestion=response["id_gestion"];
				id_cola=response["id_cola"];
				motivo = response["motivo"];
				submotivo = response["submotivo"];
				comentario = btoa(response["comentario"]);
				nombre = response["nombre"];
				apellidos = response["apellidos"];
				telefono = response["telefono"];
				correo = response["correo"];
				celular = response["celular"];
				
				inbound_click(idcliente,nombre_cola,tipo_cola,id_inter_activa,origen,uniqueid,id_gestion,id_cola,nombre,apellidos,telefono,correo,celular,motivo,submotivo,comentario);
			}
			});
}
	
function inbound_click(idcliente,nombre_cola,tipo_cola,id_inter_activa,origen,uniqueid,id_gestion,id_cola,nombre,apellidos,telefono,correo,celular,motivo,submotivo,comentario) 
{             
	//alert('inbound_click ('+idcliente+'/'+nombre+'/'+apellidos+'/'+telefono+'/correo:'+correo+'/'+comentario+'/'+celular+'/'+nombre_cola+'/'+tipo_cola+'/id='+id_inter_activa+'/'+'/'+origen+'/'+uniqueid+'/'+id_gestion+'/'+motivo+'/'+submotivo+'/'+id_cola+')');
	debugLog('inbound_click 0');	
	
	if ( (idcliente === null) ||(idcliente=='null') )
	{	
	  idcliente="";
	}
	debugLog('inbound_click 0.a');	
	
	if (comentario == 'bnVsbA==')
		comentario="";
	
	debugLog('inbound_click 0.b');	
	limpiar_todo();
	
	debugLog('inbound_click 1');	
	var aux=0;

	document.getElementById("comentario_seleccionado").style.display = "block"; //comentario de la interaccion
    document.getElementById("motivo_seleccionado").style.display = "block";
    document.getElementById("submotivo_seleccionado").style.display = "block"; 
    document.getElementById("select_comentario_3").style.display = "block"; 
    document.getElementById("ani").style.display = "block";
	
    debugLog('inbound_click 2');	
	var uc_idcliente = document.getElementById("uc_idcliente");
	uc_idcliente.value = idcliente;
	var uc_nombre = document.getElementById("uc_nombre");
	uc_nombre.value = nombre;
	var uc_apellidos = document.getElementById("uc_apellidos");
	uc_apellidos.value = apellidos;
	debugLog('inbound_click 3');	
	var uc_telefono = document.getElementById("uc_telefono");
	uc_telefono.value = telefono;	
	var uc_correo = document.getElementById("uc_correo");
	uc_correo.value = correo;	
	debugLog('inbound_click 4');	
	var uc_comentario = document.getElementById("uc_comentario");
	uc_comentario.value = comentario;	
	var uc_celular = document.getElementById("uc_celular");
	uc_celular.value = celular;	
	var uc_nombre_cola = document.getElementById("uc_nombre_cola");
	uc_nombre_cola.value = nombre_cola;
	debugLog('inbound_click 5');	
	var uc_tipo_cola = document.getElementById("uc_tipo_cola");
	uc_tipo_cola.value = tipo_cola;
	//alert (tipo_cola);
	var uc_id_interacciones_activas = document.getElementById("uc_id_interacciones_activas");
	uc_id_interacciones_activas.value = id_inter_activa;	
	var uc_origen = document.getElementById("uc_origen");
	uc_origen.value = origen;	
	debugLog('inbound_click 6');	
	var uc_id_unico_interaccion = document.getElementById("uc_id_unico_interaccion");
	uc_id_unico_interaccion.value = uniqueid;
	//alert (uniqueid);
	var uc_id_inbound_motivo = document.getElementById("uc_id_inbound_motivo");
	uc_id_inbound_motivo.value = id_gestion;
	var uc_motivo = document.getElementById("uc_motivo");
	uc_motivo.value = motivo;
	debugLog('inbound_click 7');	
	var uc_submotivo = document.getElementById("uc_submotivo");
	uc_submotivo.value = submotivo;	
	var uc_id_cola = document.getElementById("uc_id_cola");
	uc_id_cola.value = id_cola;	
	debugLog('inbound_click 8');	

	//alert(id_inter_activa);
	debugLog('id:'+id_inter_activa); 
	document.getElementById('a_'+id_inter_activa).style.backgroundColor='EFEFEF';
	   
	document.getElementById("textarea").value ="";  //chat
	document.getElementById("respuesta_agente").value =""; //whatsapp
	document.getElementById("comentario_seleccionado").innerHTML =""; //comentario de la interaccion
   
	debugLog('inbound_click 9');	
	
	recargarMotivo(nombre_cola); //obtiene los motivos desde la bd y los carga en el select
	recargarLista(0); // actualiza los submotivos en funcion del motivo	 
	
	if (tipo_cola == 1)
	{
		nombre_cola = nombre_cola.substring(nombre_cola.indexOf("_")+1);
	}
	
	debugLog('inbound_click 10');	
	if (motivo == "") 
	{	
   	    document.getElementById("motivo_seleccionado").innerHTML = '';
  	    document.getElementById("submotivo_seleccionado").innerHTML = '';
	    document.getElementById("comentario_seleccionado").innerHTML = '';		
		document.getElementById("select_comentario_3").value = '';		
	}
	else
	{	
		document.getElementById("motivo_seleccionado").innerHTML = motivo;
		document.getElementById("submotivo_seleccionado").innerHTML = submotivo;	
		document.getElementById("comentario_seleccionado").innerHTML = atob(comentario);
		document.getElementById("select_comentario_3").value = atob(comentario);		
	}

	debugLog('inbound_click 11');
    //alert ('info(idcliente='+idcliente+',tipo='+tipo+',origen='+origen+')'); 
    info(idcliente,tipo_cola,origen); //trae todos los datos del cliente
	
	document.getElementById("ani").style.display = "block";
	document.getElementById("ani").innerHTML = '&nbsp;&nbsp;'+origen.toUpperCase();

	debugLog('inbound_click 12');
	//alert ('IDCliente:'+idcliente+'/nombre='+nombre);
	if ( (idcliente == "") || (nombre == 'Desconocido' ) ) 
	{ 
		document.getElementById("button_buscar").style.display = "block";
    	document.getElementById("button_editar").style.display = "none";
	}
	else
	{        
		document.getElementById("button_editar").style.display = "block";
    	document.getElementById("button_buscar").style.display = "block";
	}
 
	debugLog('inbound_click 13');	
	document.getElementById("info_").click();
	document.getElementById("cola_contacto").style.display = "block";	
	document.getElementById("cola_contacto").innerHTML = nombre_cola+' (ID: '+id_gestion+')';
	
	if (nombre)
		var nombres = nombre + " " + apellidos;
  
	debugLog('inbound_click 14');	
	if (tipo_cola != "1") // Si es un llamado, no tiene sentido activarle este icono
	{
		if ((telefono == "0" || telefono == "") && (celular == "0" || celular == "")) 
		{
			//document.getElementById("llamar_verde").style.display = "none";
			//document.getElementById("llamar_gris").style.display = "block";
			safeSetProperty("iframe_1", "src", "llamadosalida_rut_enc2.php?rut="+idcliente+"&nombres="+nombres+"&telefono="+celular);
		}
		else
		{
			//document.getElementById("llamar_verde").style.display = "block";
			//document.getElementById("llamar_gris").style.display = "none";
			safeSetProperty("iframe_1", "src", "llamadosalida_rut_enc2.php?rut="+idcliente+"&nombres="+nombres+"&telefono="+celular);
		}
	}
	/*
	if (tipo_cola !=2)
	{	
		if (correo == "") 
		{
			document.getElementById("correo_gris").style.display = "block";
			document.getElementById("correo_verde").style.display = "none";
		}
		else
		{
			correo_global = correo;
			document.getElementById("correo_verde").style.display = "block";
			document.getElementById("correo_gris").style.display = "none";
		}
	}
	else
	{	
			document.getElementById("correo_verde").style.display = "none";
			document.getElementById("correo_gris").style.display = "none";	
	}
	*/
    debugLog('inbound_click 15');	
	if (tipo_cola == "1") // VOZ
	{
		//alert ("voz");
		safeSetProperty("llamar_img", "src", "imagenes/fono_40px.png");
		safeSetProperty("llamar_img", "style.display", "block");
		safeSetProperty("chat_caja", "style.display", "none");
  		safeSetProperty("origen_contacto", "style.display", "block");
		safeSetProperty("origen_contacto", "innerHTML", nombres);	
  		safeSetProperty("chat_caja2", "style.display", "none");
		safeSetProperty("contenedor_2", "style.display", "block");
     	safeSetProperty("contenedor_3", "style.display", "block");
		//alert("webrtc_caja = block");
		document.getElementById("webrtc_caja").style.display = "block"; 	
		
		<?php	
		if ($cliente_omega == 'HDI')
		{
		?>
			var parametros = 
			{
				"id_inbound_motivo" : id_gestion
			};
			$.ajax({
			data: parametros,
			url: 'obtiene_info_hdi.php',
			type: 'POST',
			dataType: 'JSON',
			success: function (response) 
			{		 
				 var campo1 = response["campo1"];	
				 var campo2 = response["campo2"];		
				 var campo3 = response["campo3"];	
				 var campo4 = response["campo4"];

				 document.getElementById("liquidador_seleccionado").innerHTML=campo1;
				 document.getElementById("taller_seleccionado").innerHTML= campo2;
				 document.getElementById("siniestro_seleccionado").innerHTML= campo3;
				 document.getElementById("condicion_seleccionado").innerHTML= campo4.trim();
			}
			});
		<?php	
		}
		?>
		
		// WEBRTC
		debugLog(">inbound_click_webrtc");
		debugLog("fono:"+origen);
		
		var es_webrtc = '<?php echo($_SESSION['webrtc']);?>';
		if (es_webrtc == 1) 
		{
			interval_timer_2 = setInterval(function(){actualiza_botones_webrtc('entrada', origen,'inbound_click');}, 1000);
 	    } //si es webrtc
	}
	
	debugLog('inbound_click 16');	
	if (tipo_cola == "2") // MAIL
	{	
		debugLog('Inbound_Click - TIPO 2');
		debugLog('Inbound_Click - TIPO 2 - idemail:'+id_gestion);
		//alert ("email");
		var parametros = {
			"idemail" : id_gestion
		};
		$.ajax({
		data: parametros,
		url: 'info_email_inb.php',
    	type: 'POST',
    	dataType: 'JSON',
		success: function (response) 
		{		
			 //alert (response);
			 var email_from = response["email_from"];	
			 debugLog('Inbound_Click - TIPO 2 - email_from:'+email_from);
 			 var email_firma = response["firma"];
			debugLog('Inbound_Click - TIPO 2 - email_firma:'+email_firma);
 			 var email_idchain = response["idchain"];	
			debugLog('Inbound_Click - TIPO 2 - email_idchain:'+email_idchain);
 			 var email_subject = response["subject"];
			debugLog('Inbound_Click - TIPO 2 - email_subject:'+email_subject);
 			 var email_dateinb = response["dateinb"];	
			debugLog('Inbound_Click - TIPO 2 - email_dateinb:'+email_dateinb);
 			 var email_qname = response["qname"];		
			debugLog('Inbound_Click - TIPO 2 - email_qname:'+email_qname);
 			 var email_cc = response["email_cc"];	
			debugLog('Inbound_Click - TIPO 2 - email_cc:'+email_cc);
 			 var  email_id = response["email_id"];	
			debugLog('Inbound_Click - TIPO 2 - email_id:'+email_id);
 			 var  email_to = response["email_to"];
			debugLog('Inbound_Click - TIPO 2 - email_to:'+email_to);
 			 var  email_site = response["email_site"];				
			debugLog('Inbound_Click - TIPO 2 - email_site:'+ email_site);
			 var email_body =  response["email_body"]; 	
			debugLog('Inbound_Click - TIPO 2 - email_body:'+email_body);
 			 var  email_attach = response["email_attach"];
			debugLog('Inbound_Click - TIPO 2 - email_attach:'+email_attach);
 			 var  estado_interaccion = response["estado_interaccion"];
			debugLog('Inbound_Click - TIPO 2 - estado_interaccion:'+estado_interaccion);
			
			// Actualizar botones según estado
			if (estado_interaccion == '5') {
				actualizar_botones_email('pendiente');
			} else {
				actualizar_botones_email('activo');
			}
			
			// Marcar email como leído
			$.ajax({
				data: {'idemail': id_gestion},
				url: 'ajax/ajax_email_mark_read.php',
				dataType: 'json',
				type: 'post',
				success: function(markReadResponse) {
					debugLog('Email marcado como leído:', markReadResponse);
					
					// Remover resaltado visual del elemento
					var emailElement = document.getElementById('a_' + id_inter_activa);
					if (emailElement) {
						emailElement.classList.remove('list-group-item-warning');
						emailElement.style.fontWeight = 'normal';
						emailElement.style.backgroundColor = '';
						emailElement.style.borderLeft = '';
					}
				},
				error: function() {
					debugLog('Error al marcar email como leído');
				}
			});
			
			var uc_email_firma = safeGetElement("uc_email_firma");
			if (uc_email_firma) uc_email_firma.value = email_firma;	
			debugLog('Inbound_Click - TIPO 2 - email_firma:'+email_firma);
			var uc_email_id = safeGetElement("uc_email_id");
			if (uc_email_id) uc_email_id.value = email_id;
			//alert(email_id);
			debugLog('Inbound_Click - TIPO 2 - email_id:'+email_id);
			var uc_email_qname = safeGetElement("uc_email_qname");
			if (uc_email_qname) uc_email_qname.value = email_qname;	
			debugLog('Inbound_Click - TIPO 2 - email_qname:'+email_qname);
			var uc_email_site = safeGetElement("uc_email_site");
			if (uc_email_site) uc_email_site.value = email_site;	
			debugLog('Inbound_Click - TIPO 2 - email_site:'+email_site);
			
			safeSetProperty("texto_fecha_envio", "innerHTML", "<b>Enviado el: </b> "+email_dateinb);
			safeSetProperty("texto_asunto", "innerHTML", "<b>Asunto: </b> "+email_subject);
			safeSetProperty("texto_email", "innerHTML", email_body);
			
			// Ajustar imágenes en el contenido del email (EXCLUYENDO adjuntos)
			var texto_email_element = document.getElementById("texto_email");
			if (texto_email_element) {
				// Ajustar solo las imágenes del contenido del email, NO las de los adjuntos
				var imagenes = texto_email_element.querySelectorAll('img');
				for (var i = 0; i < imagenes.length; i++) {
					// Verificar si la imagen NO es parte de un adjunto usando múltiples métodos
					var esImagenAdjunto = false;
					var parent = imagenes[i].parentElement;
					
					// Método 1: Verificar si tiene el atributo que marca imágenes de adjunto
					if (imagenes[i].getAttribute('data-attachment-image') === 'true') {
						esImagenAdjunto = true;
					}
					
					// Método 2: Verificar si es un icono de descarga
					if (imagenes[i].alt === 'Descargar' || imagenes[i].src.includes('descargar.png')) {
						esImagenAdjunto = true;
					}
					
					// Método 3: Buscar si está dentro de un contenedor de adjunto subiendo por los padres
					if (!esImagenAdjunto) {
						while (parent && parent !== texto_email_element) {
							// Si encuentra un enlace de descarga de archivo
							if (parent.tagName && parent.tagName.toLowerCase() === 'a' && 
							    parent.href && parent.href.includes('file_download.php')) {
								esImagenAdjunto = true;
								break;
							}
							// Si encuentra un contenedor con estilos típicos de adjunto (90x90px)
							if (parent.style && 
							    (parent.style.width === '90px' || 
							     (parent.style.display === 'inline-block' && parent.style.margin === '8px'))) {
								esImagenAdjunto = true;
								break;
							}
							// Si encuentra un div con clases o IDs de adjuntos
							if (parent.id && (parent.id.includes('attach') || parent.id.includes('adjunto'))) {
								esImagenAdjunto = true;
								break;
							}
							parent = parent.parentElement;
						}
					}
					
					// Solo aplicar estilos a imágenes que NO son adjuntos
					if (!esImagenAdjunto) {
						imagenes[i].style.maxWidth = '100%';
						imagenes[i].style.height = 'auto';
						imagenes[i].style.borderRadius = '4px';
						imagenes[i].style.border = '1px solid #ddd';
						imagenes[i].style.margin = '5px 0';
						imagenes[i].style.display = 'block';
						imagenes[i].style.cursor = 'pointer';
						imagenes[i].title = 'Click para ver en tamaño completo';
						
						// Hacer que las imágenes sean clickeables para ver en tamaño completo
						imagenes[i].onclick = function(e) {
							e.preventDefault();
							var imgSrc = this.src;
							var imgAlt = this.alt || 'Imagen del email';
							
							// // Crear ventana modal simple o nueva ventana
							// var modalWindow = window.open('', '_blank', 'width=800,height=600,scrollbars=yes,resizable=yes');
							// modalWindow.document.write('<html><head><title>' + imgAlt + '</title></head><body style="margin:0;padding:20px;text-align:center;background:#f5f5f5;"><img src="' + imgSrc + '" style="max-width:100%;height:auto;box-shadow:0 4px 8px rgba(0,0,0,0.3);"><br><br><button onclick="window.close()" style="padding:10px 20px;background:#007bff;color:white;border:none;border-radius:4px;cursor:pointer;">Cerrar</button></body></html>');
							// modalWindow.document.close();
						};
					}
				}
				
				// Ajustar tablas para que no se salgan del contenedor
				var tablas = texto_email_element.querySelectorAll('table');
				for (var j = 0; j < tablas.length; j++) {
					tablas[j].style.maxWidth = '100%';
					tablas[j].style.borderCollapse = 'collapse';
					tablas[j].style.wordWrap = 'break-word';
				}
			}
			safeSetProperty("attach_correo", "innerHTML", "<b>Adjuntos: </b> "+email_attach);
			
			// Mejorar la visualización de adjuntos con imágenes
			var attach_correo_element = document.getElementById("attach_correo");
			if (attach_correo_element && email_attach) {
				var attach_html = "<b>📎 Adjuntos Originales: </b><br>";
				
				// Procesar adjuntos originales (ya vienen como HTML)
				attach_html += email_attach;
				
				// Agregar adjuntos de respuestas si existen
				if (response["adjuntos_respuestas"] && response["adjuntos_respuestas"].length > 0) {
					attach_html += "<br><b>📤 Adjuntos de Respuestas: </b><br>";
					response["adjuntos_respuestas"].forEach(function(adjunto) {
						var extension = adjunto.nombre.split('.').pop().toLowerCase();
						var esImagen = ['jpg', 'jpeg', 'png', 'gif', 'bmp', 'webp'].includes(extension);
						
						if (esImagen) {
							// Imagen con formato rectangular uniforme
							attach_html += '<div style="display: inline-block; margin: 8px; vertical-align: top;">';
							attach_html += '<a href="file_download.php?id_file=' + encodeURIComponent(adjunto.ruta) + '&nombre=' + encodeURIComponent(adjunto.nombre) + '" target="_blank" style="text-decoration: none;">';
							attach_html += '<div style="width: 90px; height: 90px; border: 2px solid #ddd; border-radius: 10px; overflow: hidden; background: #f8f9fa; display: flex; align-items: center; justify-content: center; box-shadow: 0 3px 6px rgba(0,0,0,0.15); position: relative;">';
							attach_html += '<img src="file_download.php?id_file=' + encodeURIComponent(adjunto.ruta) + '&nombre=' + encodeURIComponent(adjunto.nombre) + '" alt="' + adjunto.nombre + '" style="width: 100%; height: 100%; object-fit: cover;">';
							attach_html += '<div style="position: absolute; bottom: 2px; right: 2px; background: rgba(255,255,255,0.9); border-radius: 3px; padding: 2px; width: 18px; height: 18px; display: flex; align-items: center; justify-content: center;">';
							attach_html += '<img src="./imagenes/descargar.png" alt="Descargar" style="width: 14px; height: 14px; pointer-events: none;">';
							attach_html += '</div>';
							attach_html += '</div>';
							attach_html += '<div style="font-size: 11px; text-align: center; margin-top: 5px; color: #666; max-width: 90px; overflow: hidden; text-overflow: ellipsis; white-space: nowrap; font-weight: 500;">' + adjunto.nombre + '</div>';
							attach_html += '</a>';
							attach_html += '</div>';
						} else {
							// Archivo con icono según su tipo - MISMO TAMAÑO que imágenes
							var icono = '📄'; // Icono por defecto
							switch(extension.toLowerCase()) {
								case 'pdf': icono = '📋'; break;
								case 'doc': case 'docx': icono = '📝'; break;
								case 'xls': case 'xlsx': icono = '📊'; break;
								case 'ppt': case 'pptx': icono = '📈'; break;
								case 'zip': case 'rar': case '7z': icono = '🗜️'; break;
								case 'mp3': case 'wav': case 'flac': icono = '🎵'; break;
								case 'mp4': case 'avi': case 'mkv': icono = '🎬'; break;
								case 'txt': icono = '📃'; break;
								default: icono = '📄'; break;
							}
							
							attach_html += '<div style="display: inline-block; margin: 8px; vertical-align: top;">';
							attach_html += '<a href="file_download.php?id_file=' + encodeURIComponent(adjunto.ruta) + '&nombre=' + encodeURIComponent(adjunto.nombre) + '" target="_blank" style="text-decoration: none;">';
							attach_html += '<div style="width: 90px; height: 90px; border: 2px solid #ddd; border-radius: 10px; background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%); display: flex; flex-direction: column; align-items: center; justify-content: center; cursor: pointer; box-shadow: 0 3px 6px rgba(0,0,0,0.15); position: relative;">';
							attach_html += '<div style="font-size: 36px; margin-bottom: 5px;">' + icono + '</div>';
							attach_html += '<div style="font-size: 11px; color: #666; text-transform: uppercase; font-weight: bold; letter-spacing: 1px; padding: 2px 6px; background: rgba(255,255,255,0.8); border-radius: 4px;">' + extension.toUpperCase() + '</div>';
							attach_html += '<div style="position: absolute; bottom: 2px; right: 2px; background: rgba(255,255,255,0.9); border-radius: 3px; padding: 2px; width: 18px; height: 18px; display: flex; align-items: center; justify-content: center;">';
							attach_html += '<img src="./imagenes/descargar.png" alt="Descargar" style="width: 14px; height: 14px; pointer-events: none;">';
							attach_html += '</div>';
							attach_html += '</div>';
							attach_html += '<div style="font-size: 11px; text-align: center; margin-top: 5px; color: #666; max-width: 90px; overflow: hidden; text-overflow: ellipsis; white-space: nowrap; font-weight: 500;">' + adjunto.nombre + '</div>';
							attach_html += '</a>';
							attach_html += '</div>';
						}
					});
				}
				
				attach_correo_element.innerHTML = attach_html;
				
				// Agregar funcionalidad de click SOLO a las imágenes de adjuntos que no son iconos de descarga
				var imagenesAdjuntos = attach_correo_element.querySelectorAll('img');
				for (var i = 0; i < imagenesAdjuntos.length; i++) {
					// Solo agregar click a imágenes que NO son iconos de descarga
					if (imagenesAdjuntos[i].alt !== 'Descargar' && !imagenesAdjuntos[i].src.includes('descargar.png')) {
						imagenesAdjuntos[i].onclick = function(e) {
							e.preventDefault();
							// Si es una imagen de adjunto, abrir en nueva ventana
							if (this.src && this.src.includes('file_download.php')) {
								window.open(this.src, '_blank', 'width=800,height=600,scrollbars=yes,resizable=yes');
							}
						};
						// Marcar estas imágenes como adjuntos para que no sean modificadas por otros scripts
						imagenesAdjuntos[i].setAttribute('data-attachment-image', 'true');
					}
				}
			}
			debugLog('Inbound_Click - TIPO 2 - FIN-AJAX');
		}
	    });
		
		safeSetProperty("llamar_img", "src", "imagenes/mail_40px.png");
		safeSetProperty("llamar_img", "style.display", "block");
  		safeSetProperty("chat_caja", "style.display", "none");
  		safeSetProperty("chat_caja2", "style.display", "none");
		safeSetProperty("origen_contacto", "innerHTML", nombres);
		safeSetProperty("texto_email", "style.display", "block");
		safeSetProperty("attach_correo", "style.display", "block");
		safeSetProperty("texto_fecha_envio", "style.display", "block");
		safeSetProperty("texto_asunto", "style.display", "block");
		safeSetProperty("email_caja", "style.display", "block");		
		safeSetProperty("contenedor_2", "style.display", "block");
     	safeSetProperty("contenedor_3", "style.display", "block");
		debugLog('Inbound_Click - TIPO 2 - FIN');
	}
	debugLog('inbound_click 17');	
	if (tipo_cola == "3") // CHAT
	{
		//alert ("chat");
		safeSetProperty("llamar_img", "src", "imagenes/chat_40px.png");
		safeSetProperty("llamar_img", "style.display", "block");
		safeSetProperty("chat_caja", "style.display", "none");
  		safeSetProperty("origen_contacto", "style.display", "block");
		safeSetProperty("origen_contacto", "innerHTML", nombres);	
  		safeSetProperty("chat_caja2", "style.display", "block");
		safeSetProperty("contenedor_2", "style.display", "block");
     	safeSetProperty("contenedor_3", "style.display", "block");
		safeSetProperty("respuesta_agente", "style.display", "block");
		
		cargar_conversacion(uniqueid,tipo_cola,0);
		interval_timer = setInterval(function(){cargar_conversacion(uniqueid,tipo_cola,1);}, 1000);
	}
	
    debugLog('inbound_click 18');	
	
	if (tipo_cola == "4") // WHATSAPP
	{
		safeSetProperty("llamar_img", "src", "imagenes/ws_40px.png");
		safeSetProperty("llamar_img", "style.display", "block");
		safeSetProperty("chat_caja", "style.display", "none");
  		safeSetProperty("origen_contacto", "style.display", "block");
		safeSetProperty("origen_contacto", "innerHTML", nombres);	
  		safeSetProperty("chat_caja2", "style.display", "block");
		safeSetProperty("contenedor_2", "style.display", "block");
     	safeSetProperty("contenedor_3", "style.display", "block");
		safeSetProperty("respuesta_agente", "style.display", "block");
		
		// Establecer uniqueid_llenado en sesión para WhatsApp
		var xhr = new XMLHttpRequest();
		xhr.open("POST", "llenar_uniqueid.php", true);
		xhr.setRequestHeader("Content-Type", "application/x-www-form-urlencoded");
		xhr.send("codigo=" + encodeURIComponent(uniqueid));
		
		cargar_conversacion(uniqueid,tipo_cola,0);
		interval_timer = setInterval(function(){cargar_conversacion(uniqueid,tipo_cola,1);}, 1000);
	}
	
	if (tipo_cola == "10") // Facebook
	{
		//alert ("voz");
		safeSetProperty("llamar_img", "src", "imagenes/fb_40px.png");
		safeSetProperty("llamar_img", "style.display", "block");
		safeSetProperty("chat_caja", "style.display", "none");
  		safeSetProperty("origen_contacto", "style.display", "block");
		safeSetProperty("origen_contacto", "innerHTML", nombres);	
  		safeSetProperty("chat_caja2", "style.display", "block");
		safeSetProperty("contenedor_2", "style.display", "block");
     	safeSetProperty("contenedor_3", "style.display", "block");
		safeSetProperty("respuesta_agente", "style.display", "block");
		
		cargar_conversacion(uniqueid,tipo_cola,0);
		interval_timer = setInterval(function(){cargar_conversacion(uniqueid,tipo_cola,1);}, 1000);
	}
	
	if (tipo_cola == "11") // Instagram
	{
		//alert ("voz");
		safeSetProperty("llamar_img", "src", "imagenes/insta_40px.png");
		safeSetProperty("llamar_img", "style.display", "block");
		safeSetProperty("chat_caja", "style.display", "none");
  		safeSetProperty("origen_contacto", "style.display", "block");
		safeSetProperty("origen_contacto", "innerHTML", nombres);	
  		safeSetProperty("chat_caja2", "style.display", "block");
		safeSetProperty("contenedor_2", "style.display", "block");
     	safeSetProperty("contenedor_3", "style.display", "block");
		safeSetProperty("respuesta_agente", "style.display", "block");
		
		cargar_conversacion(uniqueid,tipo_cola,0);
		interval_timer = setInterval(function(){cargar_conversacion(uniqueid,tipo_cola,1);}, 1000);
	}
  debugLog('inbound_click 19');		
  copiar(idcliente);	
  debugLog('inbound_click 20');	 	
} //function inbound_click	


function actualiza_botones_webrtc(tipo, origen,fc)
{	
    debugLog('>> actualiza_botones_webrtc ('+tipo+','+origen+','+fc+')');

	var html="", alto="";
	if (fc == 'discar')
	{	
	  alto="25px";	
	}
	else
	{	
	  alto="35px";	
	}		
	
	$.ajax
	({
		type:"POST",
		url:"ajax_get_sesion_webrtc.php",
		data: {'tipo':tipo,'fono': origen},
		type: 'POST',
		dataType: 'JSON',
		success:function(response)
		{
			var LineNumber = response["linenumber"];
			debugLog("LineNumber:"+LineNumber);
			var event = response["event"];
			debugLog("Event:"+event);
			
			switch (event) 
			{
			  case "onInviteAccepted":
			  case "unholdSession":					
			  case "UnmuteSession":
					
					html += "<br>";
					
					html += "<button type=\"submit\" class=\"btn Estilo33\" onClick=\"telefonia_webrtc('terminar','"+ LineNumber +"');\" style=\"background-color:#CB0500;width:110px;height:"+alto+";font-weight:bold;\"><div class=Estilo33><i class=\"fa fa-phone\" style=\"transform: rotate(135deg)\"></i>&nbsp;&nbsp;TERMINAR</div></button>";

					html += "&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;";

					html += "<button type=\"submit\" class=\"btn Estilo33\" onClick=\"telefonia_webrtc('hold','"+ LineNumber +"');\" style=\"background-color:#A0A0A0;width:110px;height:"+alto+";font-weight:bold;\"><div class=Estilo33><i class=\"fa fa-pause-circle\"></i>&nbsp;&nbsp;HOLD</div></button>";

					html += "&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;";

					html += "<button type=\"submit\" class=\"btn Estilo33\" onClick=\"telefonia_webrtc('mute','"+ LineNumber +"');\" style=\"background-color:#A0A0A0;width:110px;height:"+alto+";font-weight:bold;\"><div class=Estilo33><i class=\"fa fa-microphone-slash\"></i>&nbsp;MUTE&nbsp;</div></button>";
					
					html += "&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;";
					
					html += "<button type=\"submit\" class=\"btn Estilo33\" id=boton_"+LineNumber+" onClick=\"telefonia_webrtc('settings','"+ LineNumber +"');\" style=\"background-color:#A0A0A0;width:110px;height:"+alto+";font-weight:bold;\"><div class=Estilo33><i class=\"fa fa-cog\"></i>&nbsp;CONFIG&nbsp;</div></button>";
					
					html += "<br><br><br><br>";
					
					html += '<table width="80%" border="0" align="left">';
					html += '<tr>';
					html += '<td width="5%">&nbsp;</td>';	
					html += '<td width="30%" align="left"><div class="Estilo3">TELÉFONO A TRANSFERIR</div></td>';
					html += '<td width="1%">&nbsp;</td>';  
					html += '<td width="35%" align="center">';
					html += '<div>';
					html += '<input name="fono_a_transferir" id="fono_a_transferir" type="text" value ="" autofocus>';
					html += '</div>';
					html += '</td>';
					html += '<td width="1%">&nbsp;</td>';  
					html += '<td width="18%" align="left"><a href="javascript:edita_telefono_2('+"''"+');"><img src="imagenes/borrar.png" width="30" height="17" border="0"/></a></td>';
					html += '<td width="10%">&nbsp;</td>';
					html += '</tr>';	   
					html += '</table>'; 
					
					html += "<br><br><br>";
					html += '<table width="80%" align="left">';
					html += "<tr>";
					// COLUMNA IZQUIERDA
					html += '<td width="70%">';
						html += '<table border="0" align="center">';
						html += '<tr>';
						html += '<td><button class="button_teclado" onclick="edita_telefono_2('+"'1'"+');">1</button></td>';
						html += '<td><button class="button_teclado" onclick="edita_telefono_2('+"'2'"+');">2</button></td>';
						html += '<td><button class="button_teclado" onclick="edita_telefono_2('+"'3'"+');">3</button></td>';
						html += '</tr>';	
						html += '<tr>';
						html += '<td><button class="button_teclado" onclick="edita_telefono_2('+"'4'"+');">4</button></td>';
						html += '<td><button class="button_teclado" onclick="edita_telefono_2('+"'5'"+');">5</button></td>';
						html += '<td><button class="button_teclado" onclick="edita_telefono_2('+"'6'"+');">6</button></td>';
						html += '</tr>';
						html += '<tr>';
						html += '<td><button class="button_teclado" onclick="edita_telefono_2('+"'7'"+');">7</button></td>';
						html += '<td><button class="button_teclado" onclick="edita_telefono_2('+"'8'"+');">8</button></td>';
						html += '<td><button class="button_teclado" onclick="edita_telefono_2('+"'9'"+');">9</button></td>';
						html += '</tr>';
						html += '<tr>';
						html += '<td><button class="button_teclado" onclick="edita_telefono_2('+"'*'"+');">*</button></td>';
						html += '<td><button class="button_teclado" onclick="edita_telefono_2('+"'0'"+');">0</button></td>';
						html += '<td><button class="button_teclado" onclick="edita_telefono_2('+"'#'"+');">#</button></td>';
						html += '</tr>';					
						html += '</table>';	
					html += "</td>";
					
					//COLUMNA CENTRO
					html += '<td width="5%">&nbsp;</td>';
					
					//COLUMNA DERECHA
					html += '<td width="25%"  align="right" valign="top">';
					html += "<br>";
					html += "<button type=\"submit\" class=\"btn Estilo33\" onClick=\"telefonia_webrtc('blindtransfer','"+ LineNumber +"');\" style=\"background-color:#A0A0A0;width:250px;height:"+alto+";font-weight:bold;\"><div class=Estilo33><i class=\"fa fa-reply\"></i>&nbsp;&nbsp;TRANSFERIR AHORA</div></button>";
					html += "<br><br><br>";
					html += "<button type=\"submit\" class=\"btn Estilo33\" onClick=\"telefonia_webrtc('iniciar_transfer','"+ LineNumber +"');\" style=\"background-color:#A0A0A0;width:250px;height:"+alto+";font-weight:bold;\"><div class=Estilo33><i class=\"fa fa-reply\"></i>&nbsp;&nbsp;LLAMAR ANTES DE TRANSFERIR</div></button>";					
					html += "</td>";
					
					html += "</tr>";
					html += "</table>";
								
					break;
					
				case "AudioCall":		
					html += "<button type=\"submit\" class=\"btn Estilo33\" onClick=\"telefonia_webrtc('cancelar','"+ LineNumber +"');\" style=\"background-color:#CB0500;width:110px;height:"+alto+";font-weight:bold;\"><div class=Estilo33><i class=\"fa fa-phone\" style=\"transform: rotate(135deg)\"></i>&nbsp;&nbsp;CANCELAR</div></button>";

					html += "<br><br>";
					
					break;
					
				case "MuteSession":
					html += "<button type=\"submit\" class=\"btn Estilo33\" onClick=\"telefonia_webrtc('unmute','"+ LineNumber +"');\" style=\"background-color:#A0A0A0;width:100px;height:"+alto+";font-weight:bold;\"><div class=Estilo33><i class=\"fa fa-microphone\"></i>&nbsp;UNMUTE&nbsp;</div></button>";	

					html += "<br><br><br><br>";		
										
					break;
					
				case "holdSession":
					html += "<button type=\"submit\" class=\"btn Estilo33\" onClick=\"telefonia_webrtc('unhold','"+ LineNumber +"');\" style=\"background-color:#A0A0A0;width:100px;height:"+alto+";font-weight:bold;\"><div class=Estilo33><i class=\"fa fa-play-circle\"></i>&nbsp;UNHOLD&nbsp;</div></button>";			
					break;
				
				case "AttendedTransfer":
					html += "<button type=\"submit\" class=\"btn Estilo33\" onClick=\"telefonia_webrtc('completar_transfer','"+ LineNumber +"');\" style=\"background-color:#A0A0A0;width:250px;height:"+alto+";font-weight:bold;\"><div class=Estilo33><i class=\"fa fa-reply-all\" style=\"transform: rotateY(180deg)\"></i>&nbsp;&nbsp;COMPLETAR TRANSFERENCIA</div></button>";				

					html += "&nbsp;&nbsp;";

					html += "<button type=\"submit\" class=\"btn Estilo33\" onClick=\"telefonia_webrtc('cancelar_transfer','"+ LineNumber +"');\" style=\"background-color:#A0A0A0;width:250px;height:"+alto+";font-weight:bold;\"><div class=Estilo33><i class=\"fa fa-reply\" style=\"transform: rotateY(180deg)\"></i>&nbsp;&nbsp;CANCELAR TRANSFERENCIA</div></button>";
					
					break;	
			}
		    //clearInterval(interval_timer_2);				

			switch (fc) 
			{
				case "anexo_click": 
					     if (call_event != event)				
						 {	 
							$('#mostrar_boton').html(html);
							call_event = event; 
						 }					
					     break; 
				case "inbound_click": 
					     if (call_event != event)				
						 {	 
							$('#mostrar_boton_2').html(html);
							call_event = event; 
						 }
					     break;
				case "discar": 
					     if (call_event != event)				
						 {	 
							$('#mostrar_boton_3').html(html);
							call_event = event; 
						 }					
					     break;					
			}
		}
	});
	
}
	
function cargar_conversacion(uniqueid,tipo_cola,solicitud)
{	
	    debugLog('>> cargar_conversacion ('+uniqueid+','+tipo_cola+','+solicitud+')');
	
		var parametros = 
		{
			"uniqueid" : uniqueid,
			"tipo_cola": tipo_cola,
			"solicitud":solicitud
		};
		$.ajax(
		{
			data: parametros,
			url: 'obtiene_conversacion.php',
			type: 'POST',
			dataType: 'JSON',
			success: function (response) 
			{			
				if (response["cantidad"] == 1)
				{
					document.getElementById('ventana_conversacion').innerHTML = document.getElementById('ventana_conversacion').innerHTML + " " + response["texto"];
					document.getElementById('ventana_conversacion').scrollTop=document.getElementById('ventana_conversacion').scrollHeight;
				}
			}
			
		});
}
	
function format_email_body(texto)
{	
	return unescape(encodeURIComponent(base64_decode(texto)));
}
	
function modal_detalle2(rut) // para realizar el discado de un telefono
{
	$('#modaldetalle2').modal('show');
}

	
function modal_crearcontacto()
{		
	$('#crearContactoModal').modal('show');
	
	<?php
        foreach ($_SESSION['contactos'] as $v1=>$v2) 
		{
		?>
            var idgestion_ = document.getElementById("<?php echo $v2['field'];?>");
		    idgestion_.value = '';
	    <?php       
        }
    ?>
}

function modal_editarcontacto()
{		
	var idcliente = $('#uc_idcliente').val();
	
	$.ajax({
    	url: './ajax/ajax_datos_contacto.php',
    	type: 'POST',
    	dataType: 'html',
    	data: {'idcliente': idcliente},
    	success: function(data)
		{
			var datos = data.split(';');
			datos.forEach( function(valor, indice, array) 
			{
				var info1='e_';
				var info2='';
			    var arrayinfo = valor.split(',');
				info1=info1.concat(arrayinfo[0]); // el nombre field del campo
				//alert('info1>>'+info1);
				info2=arrayinfo[1]; // el valor que posee el cliente para ese campo
				//alert('info2>>'+info2);
				info3=arrayinfo[2]; // el valor del nombre del campo que se muestra en el formulario
				//alert(info1+'/'+info2+'/'+info3);	
				
				<?php
				if (($_SESSION["nombre_sitio"]=='crb') && ($cliente_omega == 'FUSAT'))
				{
				?>	
					switch (info3) 
					{
  						case 'Comuna':
							            //alert('Comuna:'+info1+'/'+info2);  
										document.querySelector('#'+info1+' [value="'+info2+'"]').selected = true;
    									break;
						case 'Ciudad':
							              //alert('Ciudad:'+info1+'/'+info2);  
							              var cant = document.querySelectorAll('#'+info1).length;
							              //alert (cant);  
							              if ( (isNaN(valor)) && (cant > 1) )
										  {     
											 // alert ('entro');
											  const $select = document.querySelector('#'+info1);
											  const $options = Array.from($select.options);
											  const optionToSelect = $options.find(item => item.text === info2);
											  optionToSelect.selected = true;
										  }
							             //alert ('no entró');
    									break;	
						default: 
								var idgestion_ = document.getElementById(info1);
								idgestion_.value = info2;  
					}						
				<?php
				}
				?>
            });
    	},
    	error: function(xhr,response2)
		{
        debugLog(response2);
    	}
	});
	
	$('#editarContactoModal').modal('show');
}

function crearcliente()
{		
	//alert('crearcliente');
	
	var rut_cliente_nuevo = $('#rut_cliente_nuevo').val();
	var nombre_cliente_nuevo = $('#nombre_cliente_nuevo').val();
	$.ajax({
    	url: './ajax_creacontacto_bd.php',
    	type: 'POST',
    	dataType: 'html',
    	data: {'rut': rut_cliente_nuevo,"nombre":nombre_cliente_nuevo},
    	success: function(data)
		{
          if (data["estado"]=='1')
			 alert (data["texto"]);
		  else
		  {	  
		      var tipo_cola = $('#uc_tipo_cola').val();	
			  $("#buscarcliente").modal("hide");		
			  info(rut_cliente_nuevo,tipo_cola,''); 
			  var id_inbound_motivo = $('#uc_id_inbound_motivo').val(); 	
			  var inter_activas = $('#uc_id_interacciones_activas').val();		
			  document.getElementById("origen_contacto").innerHTML = nombre_cliente_nuevo;	

			  var uc_idcliente = document.getElementById("uc_idcliente");
			  uc_idcliente.value = rut_cliente_nuevo;
			  
			  var parametros = {
					"idcliente": rut_cliente_nuevo,
					"nombrecliente": nombre_cliente_nuevo,
					"id": id_inbound_motivo,
					"interacciones_activas": inter_activas
			  };
			  $.ajax({
					data: parametros,
					url: 'ajax_cambia_cliente.php',
					type: 'post',

					success: function (data) 
					{
					}
			   });	
		  }
    	},
    	error: function(xhr,response2)
		{
        debugLog(response2);
    	}
	});
	
	//$('#editarContactoModal').modal('show');
}	

function dejar_pendiente(tipo)
{	
   debugLog('Dejar_Pendiente()');	
   var interacciones_activa = $('#uc_id_interacciones_activas').val();	
   var idemail = $('#uc_email_id').val();	
   var sitio = $('#uc_email_site').val();		
   var cola = $('#uc_email_qname').val();		
   var idagente = '<?php echo $_SESSION['idagente'];?>';
   var max_pendientes = '<?php echo $_SESSION["email_max_pendiente"];?>';
	
   debugLog('Dejar_Pendiente - Tipo:'+tipo+'/idemail:'+idemail+'/idagente:'+idagente+'/sitio:'+sitio+'/cola'+cola);	
   
   $.ajax({
    	url: './ajax/ajax_email_inb_dejarpendiente.php',
    	type: 'POST',
    	dataType: 'html',
    	data: {'idemail': idemail,"idagente":idagente,"sitio":sitio,"qname":cola,"id_interaccion":interacciones_activa},
    	success: function(data)
		{
			  switch (data) 
			  {
				  case 'A':
						showSystemWarningToast('Usted ya posee la cantidad máxima de correos pendientes permitidos ('+max_pendientes+').');
						break;
					  
				  case 'B':
						showSystemErrorToast('El ID del correo no se encuentra en la cola. Por favor comuníquese con su Supervisor.');
						break;
					  
				  default:
						showSuccessToast('Correo marcado como pendiente exitosamente.');
						// Actualizar botones a estado pendiente
						actualizar_botones_email('pendiente');
						var fDiv = document.getElementById("atenciones");
						var c=document.getElementById(interacciones_activa); // remuevo esa interacción
						var result = fDiv.contains(c);
						if (result)
						{
							limpiar_todo();
							fDiv.removeChild(c); //first check on which node your required node	
						}					  
			  }				
	    },
    	error: function(xhr,response2)
		{
        debugLog(response2);
    	}
	});
	
}

function retomar_email(tipo)
{	
   debugLog('Retomar_Email()');	
   var interacciones_activa = $('#uc_id_interacciones_activas').val();	
   var idemail = $('#uc_email_id').val();	
   var sitio = $('#uc_email_site').val();		
   var cola = $('#uc_email_qname').val();		
   var idagente = '<?php echo $_SESSION['idagente'];?>';
   
   debugLog('Retomar_Email - Tipo:'+tipo+'/idemail:'+idemail+'/idagente:'+idagente+'/sitio:'+sitio+'/cola:'+cola);	
   
   $.ajax({
    	url: './ajax/ajax_email_inb_retomar.php',
    	type: 'POST',
    	dataType: 'html',
    	data: {'idemail': idemail,"idagente":idagente,"sitio":sitio,"qname":cola,"id_interaccion":interacciones_activa},
    	success: function(data)
		{
			  debugLog('Retomar_Email Response: ' + data);
			  switch (data) 
			  {
				  case 'ERROR_NO_PENDIENTE':
						showSystemErrorToast('Error: El correo no está en estado pendiente.');
						break;
				  case 'ERROR_REACTIVACION':
						showSystemErrorToast('Error al reactivar el correo. Intente nuevamente.');
						break;
				  default:
						showSuccessToast('Correo reactivado exitosamente.');
						// Actualizar botones
						actualizar_botones_email('activo');
						// Mover de pendientes a atenciones
						var fDiv = document.getElementById("pendientes");
						var c=document.getElementById(interacciones_activa);
						var result = fDiv.contains(c);
						if (result)
						{
							fDiv.removeChild(c);
							document.getElementById("atenciones").append(c);
						}					  
			  }				
	    },
    	error: function(xhr,response2)
		{
        debugLog('Error retomar email:', response2);
        showSystemErrorToast('Error interno al retomar el correo.');
    	}
	});
}

function actualizar_botones_email(estado_correo)
{
	var container = $('#boton_pendiente_container');
	
	if (estado_correo === 'pendiente') {
		// Mostrar botón "Retomar"
		//container.html('<button class="Estilo34 button2" data-title="Retomar Email" style="width:30px;height: 25px" onClick="retomar_email(\'2\');"><img src="imagenes/correo_detalle.png" width="16px" height="13px" style="margin-top: -4px"/></button>');
		  container.html('');
	} else {
		// Mostrar botón "Dejar Pendiente" (estado activo)
		container.html('<button class="Estilo3 button2" data-title="Dejar Pendiente" style="width:30px;height: 25px" onClick="dejar_pendiente(\'2\');"><img src="imagenes/pendiente_correo.png" width="16px" height="13px" style="margin-top: -4px"/></button>');
	}
}
	
function correo_modal() 
{
	window.open('email_outbound.php?correo='+correo_global,'Redactar Correo','toolbar=no,status=no,scrollbars=no,location=no,menubar=no,directories=no,width=900,height=600');
}
	
function responder_reenviar_correo(tipo) 
{
	var id_email = $('#uc_id_inbound_motivo').val();
	var correo = $('#uc_origen').val();
    
	if (tipo == 'inb')
	{	
		showInfoToast('Abriendo ventana para responder correo...');
		window.open('email_outbound.php?action=reply&inb='+tipo+'&idemail='+id_email+'&correo='+correo,'Redactar Correo','toolbar=no,status=no,scrollbars=no,location=no,menubar=no,directories=no,width=900,height=600');
	}
	else
	{	
		showInfoToast('Abriendo ventana para reenviar correo...');
		window.open('email_outbound.php?action=forward&inb='+tipo+'&idemail='+id_email+'&correo=','Redactar Correo','toolbar=no,status=no,scrollbars=no,location=no,menubar=no,directories=no,width=900,height=600');	
	}
}	

function terminar_atencion(tipo)
{
	debugLog('Function terminar_atencion('+tipo+')');	
    var interacciones_activa = $('#uc_id_interacciones_activas').val();	
	debugLog('interacciones_activas:'+interacciones_activa);
	var idemail = $('#uc_id_inbound_motivo').val();
	debugLog('idemail:'+idemail);
	//alert (idemail);
    var sitio = $('#uc_email_site').val();	
	debugLog('sitio:'+sitio);
	debugLog('tipo:'+tipo);
	
	$.ajax({
    	data:  {'idemail': idemail, 'tipo': tipo, 'sitio': sitio,'id_activa':interacciones_activa},
        url:   './ajax/ajax_finalizar_atencion.php',
        dataType: 'html',
        type:  'post',
        success: function (data) 
        {
			debugLog('data:'+data);
			if (data == '1')
			{	
			   showSystemWarningToast('Para cerrar esta atención debe registrar un motivo.');
			}
			else
			{	
				showSuccessToast('Atención finalizada exitosamente.');
				//valido si está en atenciones
				var fDiv = document.getElementById("atenciones");
				var c=document.getElementById(interacciones_activa); // remuevo esa interacción
				var result = fDiv.contains(c);
				if (result)
				{
					limpiar_todo();
					fDiv.removeChild(c); //first check on which node your required node	
				}
				
				//valido si está en pendientes
				var fDiv = document.getElementById("pendientes");
				var c=document.getElementById(interacciones_activa); // remuevo esa interacción
				var result = fDiv.contains(c);
				if (result)
				{
					limpiar_todo();
					fDiv.removeChild(c); //first check on which node your required node	
				}				
			}
        }
    });//End Ajax
}

	
function enviar_acuse()
{
      var idemail = $('#uc_email_id').val();
      var qname = $('#uc_email_qname').val();
      var sitio = $('#uc_email_site').val();
      var body = tinyMCE.activeEditor.getContent();
      $.ajax({
              data:  {'idemail': idemail, 'body': body, 'qname': qname, 'sitio': sitio},
              url:   './ajax/ajax_sendemail_acuse_recibo.php',
              dataType: 'html',
              type:  'post',
              beforeSend: function() 
		     {
                $('#acuseRecibo').modal('toggle');
                 $(".loader").fadeIn("slow");
              },
              success: function (data) 
		     {
                  showSuccessToast('Acuse de recibo enviado exitosamente.');
              },
              error: function(xhr, ajaxOptions, thrownError)
		     {
                  debugLog(xhr.status);
                  showSystemErrorToast('Error al enviar acuse de recibo.');
              },
              complete: function(data) 
		      {
                  $(".loader").fadeOut("slow");
              }
      });//End Ajax|
	  
}//End Function

$("#guardar").click(function() //según yo no se está usando
{
	var rut = $('#uc_idcliente').val();
	var nombres = $('#nombres').val();
	var apellidos = $('#apellidos').val();
	var correo =  $('#uc_correo').val();
	var celular = $('#celular').val();
	var telefono = $('#telefono').val();
	var direccion = $('#direccion').val();
	var idagente = '<?php echo $idagente;  ?>';
	var cola = $('#uc_nombre_cola').val();
	var tipo = $('#uc_tipo_cola').val();
	var origen = $('#uc_origen').val();
	var idgestion = $('#uc_id_unico_interaccion').val();
	var idatencion = $('#uc_id_interacciones_activas').val();
	var val_final = 0;
	
	$.ajax({
    	url: './ajax/ajax_insert_message.php',
    	type: 'POST',
    	dataType: 'html',
    	data: {'rut': rut,'idatencion': idatencion,'nombres': nombres, 'apellidos': apellidos, 'correo': correo, 'celular': celular, 'telefono': telefono, 'direccion': direccion, 'idagente': idagente},
    	success: function(data)
		{
        	if(data == 'Error1062')
			{
             $('#errors_create').html('<p>El contacto ya existe en el directorio</p>');
        	} 
			else {
            $('#errors_create').html(data);
        	}
       		
			if(data == 11)
			{
           		$('#contactForm1')[0].reset();
           		document.getElementById("agregar_correcto").style.display = "block";
           		inbound_click(rut,nombres,apellidos,telefono,correo,direccion,celular,cola,tipo,idatencion,rut,origen,idgestion);
           		document.getElementById("cerrar_crear").click();
           		setInterval('crear_finalizado()',4000);
       		}
    	},
    	error: function(xhr,response2)
		{
        debugLog(response2);
    	}
	});
});
	
//Funcion para imprimir un correo.
function imprimirCorreo()
{
    var nombreAgente = '<?php echo $sEjecutivo; ?>';
    var id_email = $('#uc_email_id').val(); // Obtener ID del correo original desde el campo correcto
    
    if (!id_email) {
        showSystemErrorToast('No se pudo obtener el ID del correo para impresión');
        return;
    }
    
    showInfoToast('Abriendo vista de impresión de conversación completa...');
    
    // Usar el nuevo archivo que muestra toda la cascada
    window.open("email_print_cascade.php?idemail="+id_email+"&ejecutivo="+encodeURIComponent(nombreAgente)+"&inb=inb", "_blank", "width=1200,height=800,scrollbars=yes,resizable=yes");
}
	
function descargar_correo()
{	
	var id_email = $('#uc_email_id').val(); // Obtener ID del correo original desde el campo correcto
	
	if (!id_email) {
		showSystemErrorToast('No se pudo obtener el ID del correo para descarga');
		return;
	}
	
	showInfoToast('Descargando conversación completa de correos...');
	
	// Usar el nuevo endpoint que descarga toda la cascada
	var form = document.createElement('form');
	form.method = 'POST';
	form.action = 'ajax/ajax_download_email_cascade.php';
	form.target = '_blank';
	
	var inputEmail = document.createElement('input');
	inputEmail.type = 'hidden';
	inputEmail.name = 'idemail';
	inputEmail.value = id_email;
	form.appendChild(inputEmail);
	
	var inputInb = document.createElement('input');
	inputInb.type = 'hidden';
	inputInb.name = 'inb';
	inputInb.value = 'inb';
	form.appendChild(inputInb);
	
	document.body.appendChild(form);
	form.submit();
	document.body.removeChild(form);
}

function atachar()
{	
	$("#file_upload").click();
}
	
function copiar(info)
{	
    //alert (info);
	let input = document.createElement('input');
    input.value = info;
    document.body.appendChild(input);
    input.select();
    document.execCommand('copy');
    input.remove();
}

function activar_progresivo(tabla,id_reg,nombre_camp,id_camp,id_sitio,nombre_contacto,intentos,fono)
{	
	$.ajax({
    	url: 'activar_progresivo.php',
    	type: 'POST',
    	dataType: 'html',
		data:{'tabla':tabla,'id_reg':id_reg,'nombre_camp':nombre_camp,'id_camp':id_camp,'id_sitio':id_sitio,'nombre_contacto':nombre_contacto,'intentos':intentos,'fono':fono},
    	success: function(data)
		{  
		   $('#buscar_reg_campana').modal('hide');	
    	},
    	error: function(xhr,response2)
		{
        debugLog(response2);
    	}
	});

}

function llamado_entrante_webrtc(linenumber,info)
{	
	var contestar="<button type=\"button\" class=\"btn btn-default Estilo31\" id=\"contestar_llamado\" style=\"background-color:#F76804;color:black;width:200px;border:#F76804;font-weight:bold\" onClick=\"AnswerAudioCall('"+ linenumber +"');\">CONTESTAR</button>";
	
	var cancelar="<button type=\"button\" class=\"btn btn-default Estilo31\" id=\"rechazar_llamado\" style=\"background-color:#AEADAD;color:black;width:200px;border:#AEADAD;font-weight:bold\" onClick=\"RejectCall('"+ linenumber +"')\">RECHAZAR</button>";
	
	$('#info_llamado').html(info);
	$('#boton_contestar').html(contestar);
	$('#boton_cancelar').html(cancelar);
  	$("#modal_contestar_llamado").modal("show");
}
	
// Funcion que se encarga de al presionar el boton enter (13) hace presionar el boton submit del formulario
function checkearTecla_rrss(e)
{
	if(e.keyCode == 13) 
	{
		document.getElementById("enviar_rrss").click(); // envío el formulario
		$("#respuesta_agente").val("");
		document.getElementById("respuesta_agente").blur(); 
			return true;
	}
}

function iniciar_sesion()	
{	

}
		
// ********  FUNCIONES ESPECIALES PARA CADA CLIENTE 	
function campana_gm(tabla,sitio,idreg) 
{   
	var resp = '0';
	//alert ('aqui');
	$.ajax({
    	url: './clientes/gm/get_discados_anteriores.php',
    	type: 'POST',
    	dataType: 'html',
    	data: {'tabla':tabla,'sitio':sitio,'idreg':idreg},
    	success: function(data)
		{  
		   document.getElementById("titulo_modal_info").innerHTML='DISCADOS ANTERIORES';   
		   if (data != '')	
		   { 	   
			  document.getElementById("data_modal_info").innerHTML=data; 
			  document.getElementById("discados_contacto").style.display = "block";	 
		   } 	   
		   else
		   {	   
			  //alert ('vacio');
		   }
    	},
    	error: function(xhr,response2)
		{
        debugLog(response2);
    	}
	});
}	
</script>	
	
<!-- <script src="./js/jquery-3.3.1.min.js"></script> -->
	
<link href="datetable/css/jquery.dataTables.css" rel="stylesheet" type="text/css" />
<link rel="stylesheet" type="text/css" href="datetable/css/modalcentered.css">
<script type="text/javascript" src="datetable/js/jquery-1.12.3.js"></script>
<script type="text/javascript" src="datetable/js/jquery.dataTables.min.js"></script>
	
<script src="./js/bootstrap.min.js"></script>
<link rel="stylesheet" type="text/css" href="./jquery/jquery.datetimepicker.css"/ >		
<script src="./jquery/jquery.datetimepicker.js"></script>			
<script src="./js/typeahead.bundle.min.js"></script>
<script src="./js/bootstrap-tagsinput.js"></script>	
</html>
