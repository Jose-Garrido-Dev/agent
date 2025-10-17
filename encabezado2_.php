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






</script>




	<script src="./js/jquery-3.3.1.min.js"></script>


	<script src="./js/dataTables/jquery.dataTables.min.js"></script>
	<script src="./js/bootstrap.min.js"></script>
	<script>





</script>
</head>
		