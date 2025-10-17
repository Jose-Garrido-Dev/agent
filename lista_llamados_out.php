<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" />
<title>AGENT OMEGA CCS</title>
<?PHP
header("Content-type: text/html; charset=iso-8859-1");
include("./user_status.php");
include './functions/testing.php';
include("./fuentes.php");

$titulos = $_SESSION['titulos'];
$fila1 = $_SESSION['fila1'];
$fila2 = $_SESSION['fila2'];   

$columnaeliminada['id']=1;
$columnaeliminada['statedial']=1;
$columnaeliminada['amdstatus']=1;
$columnaeliminada['amdcause']=1;
$columnaeliminada['uniqueid']=1;

/*
//CODIFICAR
$sismavartemp=urlencode(base64_encode(serialize($sismavarsector)));


//DECODIFICAR
$sismavar = unserialize(base64_decode(urldecode($_REQUEST['sismavar'])));

*/

$sinregistros=0;

if (isset($_GET['sismavar'])) {
	$sismavar = unserialize(base64_decode(urldecode($_REQUEST['sismavar'])));
	$sismavar_encode = $_GET['sismavar'];
} else {
	$sinregistros=1;
}


$pagina='CAMPA&Ntilde;A '.$sismavar['outname'];
include("./encabezado2.php");

$sisma_sort='';
if (isset($_GET['sort'])) {
	$sort=$_GET['sort'];
	$orderby=$_GET['orderby'];
	$sisma_sort = ' order by '.$_GET['sort'].' '.$_GET['orderby'];
}

/*
//DATOS DE PRUEBA ELIMINAR
$sismavar['outtabla']='tabla_75';
$sismavar['outidtabla']='75';
$sismavar['outname']='PRUEBA';

$sinregistros=0;
//FIN DATOS DE PRUEBA
*/

if (isset($_GET['busqueda']) and $_GET['busqueda']!='') {
	$busqueda = unserialize(base64_decode(urldecode($_GET['busqueda'])));
}

if (isset($_GET['buscar']) and isset($_GET['buscarvalor'])) {
	if ($_GET['buscarvalor']=='') {
		unset($busqueda[$_GET['buscar']]);
		
		if (empty($busqueda)) {
			unset($busqueda);
		}
	} else {
		$busqueda[$_GET['buscar']]=$_GET['buscarvalor'];
	}
}

//Solo para IACC
$iaccdiasuc=0;
//Fin IACC

if ($sinregistros==0) {
	include("./config_sisma.php");

	$texto = "SHOW FULL COLUMNS from ".$db_campaign.".".$sismavar['outtabla'];

	$resultado = mysqli_query($link,$texto);
	while ($fila = mysqli_fetch_assoc($resultado)) {
		if ($fila['Field']!='anio') {
			$db_field[$fila['Field']] = $fila['Comment'];

//Solo para IACC
			if ($fila['Field']=='iaccdiasuc') {
				$iaccdiasuc=1;
			}
//Fin IACC
		}
	}
	mysqli_free_result($resultado);

	write_log($texto);

	$where_busqueda="";

	if (isset($busqueda)) {
		foreach($busqueda as $x_bcolumna => $x_bvalor) {
			if (trim($x_bvalor)!='') {
				if ($tiposcampos[$x_bcolumna]=='numerico' or $tiposcampos[$x_bcolumna]=='output') {
					$where_busqueda.=" and ".$x_bcolumna." = '";
					$where_busqueda.=mysqli_escape_string($x_bvalor);
					$where_busqueda.="' ";
					
				} else {
					$where_busqueda.=" and ".$x_bcolumna." like '%";
					$where_busqueda.=mysqli_escape_string($x_bvalor);
					$where_busqueda.="%' ";
				}
			}
		}
	}

//Solo IACC
	if ($iaccdiasuc==1) {
		write_log("IACC CUENTA DIAS DESDE ULTIMO CONTACTO");
		$texto = "UPDATE ".$db_campaign.".".$sismavar['outtabla']." SET `iaccdiasuc`= datediff(curdate(),STR_TO_DATE(campo16,'%d-%m-%Y')) ";
		
		
		$result = mysqli_query($link,$texto); 
	}
//Fin IACC


	$texto = "select * from ".$db_campaign.".".$sismavar['outtabla']." where agent='".$_SESSION['idagente']."' ".$where_busqueda.$sisma_sort;
	$result = mysqli_query($link,$texto); 
	while($fila=mysqli_fetch_assoc($result)) {
		$registros_out[$fila['id']]=$fila;
	}

	mysqli_free_result($result);  
	write_log($texto);



}

?>
<link href="css/jquery.dataTables.css" rel="stylesheet" type="text/css" />
<script type="text/javascript" src="js/jquery-1.11.0.min.js"></script>

<style type="text/css">
<!--
body {
	background-image: none;
	background-repeat: no-repeat;
	margin-left: 0px;
	margin-top: 0px;
	margin-right: 0px;
	margin-bottom: 0px;
}
-->
</style>
<script>

function busqueda(js_bcampo,js_bvalor){
<?PHP

if (isset($busqueda)) {
	$busqueda_temp=$busqueda;
	$busqueda_encode=urlencode(base64_encode(serialize($busqueda_temp)));
} else {
	$busqueda_encode='';
}

echo "window.location.href = 'lista_llamados_out.php?sismavar=";
echo $sismavar_encode;
echo "&busqueda=".$busqueda_encode;
echo "&buscar='";
?>+js_bcampo+<?PHP
echo "'&buscarvalor='";
?>+js_bvalor;

}

</script>

<?PHP

mysqli_close($link);
?>
</head>
<body>
<table width="100%" border="0" align="center" cellpadding="0" cellspacing="0" class="Estilo4">
<?PHP
	if (isset($busqueda)) {
		$busqueda_temp=$busqueda;
		$busqueda_encode=urlencode(base64_encode(serialize($busqueda_temp)));
	} else {
		$busqueda_encode='';
	}
?>  
<tr>
    <td  height="35" align="center" valign="top">
	<?PHP
echo '<table border="0" cellpadding="0" cellspacing="0" >';

//Busqueda y Orden
echo '<tr height="12" bgcolor="'.$fondo4.'">';
foreach ($db_field as $x_campo => $x_nombrecampo) {
	if (!isset($columnaeliminada[$x_campo])) {
		echo '<td style="border-color: #FFFFFF; border-style: none none none none;border-width:1px;"><div align="center" class="Estilo4">';
		echo '<table border="0" cellpadding="0" cellspacing="0" >';
		echo '<tr>';

		echo '<td>';

		if (isset($busqueda[$x_campo])) {
			$x_value = ' value="'.$busqueda[$x_campo].'" ';
		} else {
			$x_value = '';
		}
		echo '<input maxlength="20" size="5" name="search'.$x_campo.'" id="search'.$x_campo.'" type="text" class="Estilo4" '.$x_value.' onchange="busqueda(\''.$x_campo.'\',$(\'#search'.$x_campo.'\').val())" />';
		echo '</td>';

		echo '<td>';
		if ($sort==$x_campo and $orderby=='asc') {
			echo '<a href="lista_llamados_out.php?sismavar=';
			echo $sismavar_encode;
			echo '&busqueda='.$busqueda_encode;
			echo '&sort='.$x_campo;
			echo '&orderby=desc"';
			echo '>';
			echo '<img src="imagenes/sort_asc.png" alt="orden"/>';
			echo '</a>';
		} else if ($sort==$x_campo and $orderby=='desc') {
			echo '<a href="lista_llamados_out.php?sismavar=';
			echo $sismavar_encode;
			echo '&busqueda='.$busqueda_encode.'"';
			echo '>';
			echo '<img src="imagenes/sort_desc.png" alt="orden"/>';
			echo '</a>';
		} else {
			echo '<a href="lista_llamados_out.php?sismavar=';
			echo $sismavar_encode;
			echo '&busqueda='.$busqueda_encode;
			echo '&sort='.$x_campo;
			echo '&orderby=asc"';
			echo '>';
			echo '<img src="imagenes/sort_both.png" alt="orden"/>';
			echo '</a>';
		}
		echo '</td>';

		echo '</tr>';
		echo '</table>';

		echo '</div>';
		echo '</td>';
	}
}

echo '</tr>';

//Linea en blanco
echo '<tr height="4" bgcolor="'.$fondo4.'">';
foreach ($db_field as $x_campo => $x_nombrecampo) {
	if (!isset($columnaeliminada[$x_campo])) {
		echo '<td style="border-color: #FFFFFF; border-style: none none none none;border-width:1px;">';
		echo '</td>';
	}
}

echo '</tr>';

// Titulos
echo '<tr height="35" bgcolor="'.$fondo1.'">';
foreach ($db_field as $x_campo => $x_nombrecampo) {
	if (!isset($columnaeliminada[$x_campo])) {
		$x_pos=strpos($x_nombrecampo, ';');
		if ($x_pos > 0) {
			$x_texto = substr($x_nombrecampo,0,$x_pos);
		} else {
			$x_texto = $x_nombrecampo;
		}
		echo '<td style="border-color: #0070C0; border-style:solid;border-width:1px;"><div align="center" class="Estilo3">'.$x_texto;
		echo '</div>';
		echo '</td>';
	}
}

echo '</tr>';

$fondox=$fondo4;
foreach($registros_out as $x_idout => $x_fila) {	
	echo '<tr id="elemento-'.$x_idout.'" bgcolor="'.$fondox.'">';
	foreach ($db_field as $x_campo => $x_nombrecampo) {
		if (!isset($columnaeliminada[$x_campo])) {
			if ($x_campo=='fono') {
				echo '<td style="border-color: #0070C0; border-style:solid;border-width:1px;" bgcolor="'.$fondox.'" class="Estilo4"><div align="center" class="Estilo4">';
				echo '<a href="./llamadosalida_out2.php?idreg='.$x_idout.'&idtabla='.$sismavar['outidtabla'].'&sismavar='.$sismavar_encode.'&busqueda='.$busqueda_encode.'" >';
				echo $x_fila[$x_campo];
				echo '</a>';
				echo '</div></td>';
			} else {
				echo '<td style="border-color: #0070C0; border-style:solid;border-width:1px;" bgcolor="'.$fondox.'" class="Estilo4"><div align="center" class="Estilo4">';
				echo $x_fila[$x_campo];
				echo '</div></td>';
			}
		}
	}
	
	if ($fondox==$fondo4) {
		$fondox=$fondo2;
	} else {
		$fondox=$fondo4;
	}
	
	echo '</tr>';
}
echo '</table>';
?>
    </td>
  </tr>
</table>
</body>
</html>