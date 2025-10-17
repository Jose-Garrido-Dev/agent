<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
	
<head>
<meta charset="utf-8">
<title>Documento sin título</title>
</head>
	
<script type="text/javascript">	
function inicia_sesion()
{
	console.log("## INICIO DE SESION IFRAME");	
}	
	
function cerrar_sesion()
{
		$.ajax({
			url: 'termina_sesion.php', // saber si está en IVR, en cola o conversando con un agente
			type: 'POST',
			success: function(data)
			{	
				//No hago nada porque si llegó aquí es porque cerró la ventana
			},
			error: function()
			{ 
				console.log("Error en ajax obtiene_tipo_chat()");
			}
		});   	
		
		return undefined;
}	
</script>	
<body  onload="inicia_sesion()" onbeforeunload="return cerrar_sesion()">
</body>
</html>
