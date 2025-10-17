<?php 
    header("Content-type: text/html; charset=UTF-8");    
    include($_SERVER['DOCUMENT_ROOT']."/config_omega.php");
	include './functions/testing.php';

    $idsitio = $_POST['idsitio'];
    $nombre_cola = $_POST['nombre_cola'];
    write_log("idSitio:$idsitio/nombre_cola:$nombre_cola");

    $data='<p><label class="Estilo4"  for="exampleFormControlSelect1">MOTIVO:</label>
    <select class="Estilo4"  id="select_motivo"  onchange="recargarLista(this.value)" name ="select_motivo" style="float:right; width:100%; margin-left:40px;">';
    $data=$data.'<option class="Estilo4" disabled selected value="0">SELECCIONE</option>';

    if (trim($nombre_cola)=='')
		$texto ="SELECT * FROM sisma.motivo where site = '".$idsitio."'";
    else
		$texto ="select motivo.id,motivo.nombre from motivo,cola_motivo where motivo.id=cola_motivo.idmotivo and cola_motivo.cola='$nombre_cola'";
    write_log($texto);

	$result = mysqli_query($link,$texto);
	while ($reason = mysqli_fetch_array($result)) 
	{
	   $data=$data.'<option class="Estilo4" value="'.$reason['id'].'"><h3>'.$reason['nombre'].'</h3></option>';
	}
	$data=$data."</select>";
    echo $data;
?>