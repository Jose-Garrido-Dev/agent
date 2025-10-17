<?php 
    header("Content-type: text/html; charset=UTF-8");    
    include($_SERVER['DOCUMENT_ROOT']."/config_omega.php");
    include './functions/testing.php';

    $idsitio = $_POST['idsitio'];  

    $data='<p><label class="Estilo4"  for="exampleFormControlSelect1">TALLER:</label>
    <select class="Estilo4"  id="select_taller_1" name ="select_taller_1" style="float:right; width:100%; margin-left:40px;">';
    $data=$data.'<option class="Estilo4" disabled selected value="0">SELECCIONE</option>';
	$texto ="SELECT * FROM sisma.submotivo where idmotivo=169";
    $concatenar='';     

	$result = mysqli_query($link,$texto);
	while ($reason = mysqli_fetch_array($result)) 
	{
	   $data=$data.'<option class="Estilo4" value="'.$reason['nombre'].'"><h3>'.$reason['nombre'].'</h3></option>';
	   $concatenar .= ','.$reason['nombre'];	
	}
	$data=$data."</select>";

    write_log($concatenar); 
    echo $data;
?>