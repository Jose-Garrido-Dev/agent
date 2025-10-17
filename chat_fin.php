<?php
session_start();

//$id = uniqid($_SERVER['PHP_SELF']);
//echo $id;
?>
<!DOCTYPE html>
<html>
<head>
<script type="text/javascript">
var valoracion = "";
function valor1() {
  valoracion = 1;
  displayblock()
}
function valor2() {
  valoracion = 2;
  displayblock()
}

function valor3() {
  valoracion = 3;
  displayblock()
}

function valor4() {
  valoracion = 4;
  displayblock()
}

function valor5() {
  valoracion = 5;
  displayblock()
}
function displayblock() {
  document.getElementById('title_textarea').style.display = 'block';
  document.getElementById('textarea').style.display = 'block';
}


</script>		
	<title>CHAT</title>
	<link rel="stylesheet" href="css/bootstrap.min.css" integrity="" crossorigin="anonymous">

	<script src="jquery/jquery-3.3.1.js" integrity=""  crossorigin="anonymous"></script>
</head>
<style>
#form {
  width: 250px;
  margin: 0 auto;
  height: 50px;
}

#form p {
  text-align: center;
}

#form label {
  font-size: 20px;
}

input[type="radio"] {
  display: none;
}

label {
  color: grey;
}

.clasificacion {
  direction: rtl;
  unicode-bidi: bidi-override;
}

label:hover,
label:hover ~ label {
  color: orange;
}

input[type="radio"]:checked ~ label {
  color: orange;
}

</style>
<body>



	
<div style="width:100%; height:100%;" class="container">
<p>
<div style="display:none;" id="alerta_calificacion" class="alert alert-success" role="alert">
  Gracias por enviarnos tu calificación  
</div>

		

			<div  class="alert alert-warning" role="alert">
      <img src="imagenes/rating.png"  class="rounded mx-auto d-block" width="35%">
      <p>
            <h3 id="gracias" style="text-align: center; display:none;">¡GRACIAS!</h3>
            <h3 id="h3" style="text-align: center;">¡Gracias por chatear con nosotros! </h3>
            <h4 id="h4" style="text-align: center;">¿Te importaría calificar el servicio? </h4>
            
            
            <h1 style="text-align: center;" class="clasificacion">
           
                <input id="radio1" type="radio" onclick="valor5()" name="valorcinco"  value="5"><!--
                --><label for="radio1">★</label><!--
                --><input id="radio2" type="radio"  onclick="valor4()" name="valorcuatro" value="4"><!--
                --><label for="radio2">★</label><!--
                --><input id="radio3" type="radio" onclick="valor3()" name="valortres" value="3"><!--
                --><label for="radio3">★</label><!--
                --><input id="radio4" type="radio" onclick="valor2()" name="valordos" value="2"><!--
                --><label for="radio4">★</label><!--
                --><input id="radio5" type="radio" onclick="valor1()" name="valoruno" value="1"><!--
                --><label for="radio5">★</label>
</h1>


<div class="form-group">
    <label style="display:none;" id="title_textarea" for="exampleFormControlTextarea1">Gracias por la calificación! Puede dejar un comentario a continuación (opcional):</label>
    <textarea style="display:none;" id="textarea" name="comentario" class="form-control"  rows="3"></textarea>
  </div>
 
  <div class="mx-auto" style="width: 60px;">

  <button id="btn_calificacion" type="submit" name="enviar_calificacion" onclick="enviar()" class="btn btn-warning">Aceptar</button>
</div>




	</body>
	</html>
  <script>
  	function enviar() {
		
		var xhr = new XMLHttpRequest();
		xhr.open('POST', 'chat_insert_calificacion.php', true);
		xhr.setRequestHeader('Content-type', 'application/x-www-form-urlencoded');
		xhr.onload = function () {
			// do something to response
			
		};
    var x = document.getElementById("textarea").value;
    var e = valoracion;
    console.log(x);
    console.log(e);

		xhr.send("comentario="+ x+"&valoracion="+e);
    document.getElementById('alerta_calificacion').style.display = 'block';
    document.getElementById('gracias').style.display = 'block';
    document.getElementById('btn_calificacion').style.display = 'none';
    document.getElementById('h3').style.display = 'none';
    document.getElementById('h4').style.display = 'none';
    document.getElementById("textarea").value = "";
    document.getElementById('title_textarea').style.display = 'none';
  document.getElementById('textarea').style.display = 'none';
    setTimeout("redirect()", 3000);
		
		
		
	}
  
  function redirect() {
    
  }
  </script>
	<script src="js/popper.min.js" integrity="" crossorigin="anonymous"></script>
	<script src="js/bootstrap.min.js" integrity="" crossorigin="anonymous"></script>
	
	