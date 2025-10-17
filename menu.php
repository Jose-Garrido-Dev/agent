<table width="100%" border="0" cellspacing="0" cellpadding="0">
  <tr>
    <td>
	<div id='menu-altern'>
	   <ul>
	      <li><a href='./detalle.php'>DETALLE</a></li>		  
	      <li><a href='./get_register_out.php'>OUTBOUND</a></li>		    
		  <li class='expandible'>PAUSA<ul>

<?PHP
	if (!isset($link)) {
		include("./config_sisma.php");
		$stexto   = "SELECT * FROM notready_reason";    
		$result   = mysqli_query($link, $stexto);

		$sismavar['pausa'] = '0';

		$pausatemp = urlencode(base64_encode(serialize($sismavar)));
		echo '<li><a href="./pausa.php?sismavar='.$pausatemp.'" target="_blank">DISPONIBLE</a></li>';
		 
		while($fila=mysqli_fetch_assoc($result)) {
			$sismavar['pausa'] = $fila['reason'];
			$pausatemp = urlencode(base64_encode(serialize($sismavar)));
			echo '<li><a href="./pausa.php?sismavar='.$pausatemp.'" target="_blank">'.$fila['reason'].'</a></li>';

		}
		
		mysqli_free_result($result);
	}

?>

	      </ul></li>
       </ul>
     </div>
	</td>
  </tr>
</table>