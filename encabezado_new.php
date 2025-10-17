<?php



$nombre = $_SESSION["nombre"];
$anexo = $_SESSION['anexo'];
$sitio = $_SESSION['site'];
$idagente = $_SESSION['idagente'];
$headerphp = headers_list();
$esutf = 0;

foreach ($headerphp as $x_pos => $x_valor) {
    if (strpos($x_valor, 'charset=UTF-8')) {
        $esutf = 1;
    }
}

if ($esutf == 1) {
    $nombre = utf8_encode($nombre);
}
include './config_sisma.php';

/**************************************************************************************************/
mysqli_select_db($link, $db_report);

/*********************CONTAR NUMERO DE EMAILS NUEVOS **********************************************/

$texto = "SELECT * FROM email_inbound WHERE state = 0 ";
$result = mysqli_query($link, $texto);
$total_correos = mysqli_num_rows($result);

mysqli_free_result($result);


$root_url = (!empty($_SERVER['HTTPS']) ? 'https' : 'http') . '://' . $_SERVER['HTTP_HOST'] . '/agent';
$root = $_SERVER['DOCUMENT_ROOT'] . '/agent';


?>


<nav class="navbar navbar-expand-lg navbar-light flex-md-nowrap fixed-top degradado4">
  	<a class="navbar-brand" href="#"><img src="<?php echo $root_url; ?>/logos/default.png"></>
  	<button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
    	<span class="navbar-toggler-icon"></span>
  	</button>
    <div class="collapse navbar-collapse" id="navbarSupportedContent">
        <ul class="navbar-nav mr-auto mx-auto">        
			<li class="nav-item">
				<a class="nav-link d-lg-block d-none" href="#"><img  src="<?php echo $root_url; ?>/imagenes/detalle128.png" class="img-menu" /></a>
				<a class="nav-link d-block  d-lg-none" href="#"><i class="fas fa-clipboard-list"></i> Detalle</a>
			</li>
            
			<li class="nav-item">
				<a class="nav-link d-lg-block d-none" href="#"><img src="<?php echo $root_url; ?>/imagenes/llamar128.png" class="img-menu" /></a>
				<a class="nav-link d-block d-lg-none" href="#"><i class="fas fa-headset"></i> Llamar</a>
			</li>
                   
			<li class="nav-item d-lg-block d-none pl-3 pr-3 my-auto">
				<span class="border-left "></span>
			</li>

			<li class="nav-item">
				<a class="nav-link d-lg-block d-none" href="#"><img src="<?php echo $root_url; ?>/imagenes/email_inbox128.png" class="img-menu" /></a>
				<a class="nav-link d-block d-lg-none" href="#"> <i class="far fa-envelope"></i> Redactar</a>
			</li>

			<li class="nav-item">
				<a class="nav-link d-lg-block d-none" href="#"><img src="<?php echo $root_url; ?>/imagenes/email_redactar128.png" class="img-menu" /></a>
				<a class="nav-link d-block d-lg-none" href="#"> <i class="far fa-envelope"></i> Contactos</a>
			</li>
			
			<li class="nav-item">
				<a class="nav-link d-lg-block d-none" href="#"><img src="<?php echo $root_url; ?>/imagenes/email_contactos128.png" class="img-menu" /></a>
				<a class="nav-link d-block d-lg-none" href="#"> <i class="far fa-envelope"></i> Contactos</a>
			</li>

			<li class="nav-item d-lg-block d-none pl-3 pr-3 my-auto">
				<span class="border-left "></span>
			</li>

			<li class="nav-item ">
				<a class="nav-link d-lg-block d-none" href="#"><img  src="<?php echo $root_url; ?>/imagenes/facebook128.png" class="img-menu" /></a>
				<a class="nav-link d-block  d-lg-none" href="#"><i class="fas fa-clipboard-list"></i> Detalle</a>

			</li>	

			<li class="nav-item">
				<a class="nav-link d-lg-block d-none" href="#"><img  src="<?php echo $root_url; ?>/imagenes/twitter128.png" class="img-menu" /></a>
				<a class="nav-link d-block  d-lg-none" href="#"><i class="fas fa-clipboard-list"></i> Detalle</a>
			</li>
			<li class="nav-item dropdown d-block d-lg-none">
				<a class="nav-link dropdown-toggle" href="#" id="navbarDropdown" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
				<i class="fas fa-user-tie"></i> Jorge Perez Saavedra
				</a>
				<div class="dropdown-menu" aria-labelledby="navbarDropdown">
					<span class="dropdown-item Estilo3"><i class="fas fa-angle-right"></i> EJECUTIVO &nbsp;  <i class="fas fa-phone"></i> 1000</span>
					<div class="dropdown-divider"></div>
					<a class="dropdown-item Estilo3" href="#"><i class="far fa-times-circle"></i> TERMINAR SESIÓN</a>
				</div>
			</li>
        </ul>
    </div>
    <div class="col-sm-auto d-lg-block d-none ">
        <img src="<?php echo $root_url; ?>/imagenes/sinfoto_ok.png" class="img-menu" />
    </div>
    <div class="col-sm-auto pl-0 ml-0 d-lg-block d-none">
        <div class="col pl-0 ml-0 Estilo15">
            JORGE PEREZ SAAVEDRA 
        </div>    
        <div class="w-100"></div>
        <div class="col pl-0 ml-0 Estilo3 my-auto"><i class="fas fa-angle-right"></i> EJECUTIVO &nbsp;  <i class="fas fa-phone"></i> 1000</div>
        <div class="w-100"></div> 
        <div class="col pl-0 ml-0 Estilo7 mt-1"><i class="far fa-times-circle"></i> TERMINAR SESIÓN</div>
    </div>
</nav>
<div class="movil-barra w-100">
<div class="col-sm-12 d-block d-lg-none degradado3  pb-1 pt-1 pl-3 barra2  ">
	<span class="Estilo8"><i class="fas fa-globe"></i> OMEGA/AGENTE/Detalle 11-01-2019</span>            
	<div class="form-group row mb-0">
		<label class="col-sm-auto col-form-label Estilo15 pr-1"><i class="fas fa-user-circle"></i> </label>
		<div class="col-sm-auto pl-0">
		<select class="form-control form-control-sm">
			<option>CAMBIAR ESTADO DE EJECUTIVO</option>
			<option>CONECTADO</option>
			<option>NO CONECTADO</option>
		</select>
	</div>
</div>
<div class="col-sm-12 d-block d-lg-none pr-0 pl-0 ">
    <img src="<?php echo $root_url; ?>/imagenes/linea.png" class="linea">
</div>
<div class=" line-bar w-100">
	<div class="col-sm-12 d-lg-block d-none degradado3 mbanner pt-2 pl-3 barra2 ">
		<span class="Estilo8"><i class="fas fa-globe"></i> OMEGA/AGENTE/Detalle 11-01-2019</span>
		<div class="col-sm-auto float-right mr-4">
			<select class="form-control form-control-sm">
				<option>CAMBIAR ESTADO DE EJECUTIVO</option>
				<option>CONECTADOe</option>
				<option>NO CONECTADO</option>
			</select>
		</div>
    </div>
    <div class="col-sm-12 pr-0 pl-0 ">
        <img src="<?php echo $root_url; ?>/imagenes/linea.png" class="linea">
    </div>
</div>