<?PHP
$sIdMotivo = $_POST['id'];

include("./config_sisma.php");
$texto = "select nombre from submotivo where idmotivo=".$sIdMotivo;

$result = mysqli_query($link, $texto);
$miselect='';
$miselect='<select name="submotivo" class="Estilo4">';
while ($fila=mysqli_fetch_array($result))
{
  $miselect=$miselect.'<option value="'.utf8_encode($fila['nombre']).'">'.utf8_encode($fila['nombre']).'</option>';  
}
$miselect=$miselect.'<select name="submotivo">';
mysqli_free_result($result); 
mysqli_close($link);
echo $miselect;
?>