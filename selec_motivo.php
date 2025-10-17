<?php 

include("./config_sisma.php");
    $idmotivo=$_POST['idmotivo'];
	$sql="SELECT * FROM sisma.submotivo where idmotivo  = '$idmotivo'";

	$result=mysqli_query($link,$sql);

	echo "<br> <label class='Estilo4'   for='exampleFormControlSelect1'>SUBMOTIVO:</label><select onchange='click_submotivo(this.value)' style='width:100%; float:right; margin-left:40px;' class='Estilo4'  id='select_submotivo' name='select_submotivo'>";
    $i=0;
    //echo '<option disabled selected class="Estilo4" value="0"><h3></h3></option>';
    while ($reason = mysqli_fetch_array($result)) 
	{
	  if ($i > 0)
        echo '<option  class="Estilo4" value="'.$reason['id'].'"><h3>'.$reason['nombre'].'</h3></option>';
	  else
        echo '<option selected class="Estilo4" value="'.$reason['id'].'"><h3>'.$reason['nombre'].'</h3></option>';		  
		
	  $i++; 	
    }
	echo "</select>";
?>