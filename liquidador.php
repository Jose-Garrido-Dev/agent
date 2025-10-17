<?php 
    header("Content-type: text/html; charset=UTF-8");    
    include($_SERVER['DOCUMENT_ROOT']."/config_omega.php");
	include './functions/testing.php';

    $idsitio = $_POST['idsitio'];

    $data='<p><label class="Estilo4"  for="exampleFormControlSelect1">LIQUIDADOR:</label>
    <select class="Estilo4"  id="select_liquidador_1" name ="select_liquidador_1" style="float:right; width:100%; margin-left:40px;">';
    $data=$data.'<option class="Estilo4" disabled selected value="0">SELECCIONE</option>';
    $concatenar=''; 

	$texto ="SELECT * FROM sisma.submotivo where idmotivo=167";
	$result = mysqli_query($link,$texto);
	while ($reason = mysqli_fetch_array($result)) 
	{
	   $data=$data.'<option class="Estilo4" value="'.$reason['nombre'].'"><h3>'.$reason['nombre'].'</h3></option>';
	   $concatenar .= ','.$reason['nombre'];	
	}
    
    write_log($concatenar); 
	$data=$data."</select>";
    echo $data;
?>