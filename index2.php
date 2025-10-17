<?PHP
session_name('omegacrm');
session_start();
print_r($_SESSION['ip']);

/* YO ELIMINARIA ESTA PARTE
if ($_SESSION["telephony"]=="1" or $_SESSION["ccs"]=="1") {
	header("Location:./detalle.php?detalle=voz_entrada");
}
*/

?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" />
<link href="./css/bootstrap.min.css" rel="stylesheet">
    <link href="./css/email_directorio.css" rel="stylesheet">
    <link href="css/dataTables/jquery.dataTables.min.css"  rel="stylesheet"  >
<title>AGENTE OMEGA</title>
<style type="text/css">

body {
	background-image: url();
	background-repeat: no-repeat;
}
.Estilo1 {
	font-family: Verdana;
	font-size: 10px;
	color: #666666;
	font-weight: bold;
}

</style>
<script src="./js/jquery-3.3.1.min.js"></script>
<script src="./js/bootstrap.min.js"></script>
<script src="jquery/jquery-1.12.4.js"></script>
<script src="./js/dataTables/jquery.dataTables.min.js"></script>

<script>
function validaanexo() 
{
  	var usuario = $('#usuario').val();
	var idagente = $('#password').val();
    $.ajax({
                url: 'requiereanexo.php',
                type: 'POST',
                data: {'usuario': usuario,'idagente': idagente},
                success: function(data) 
			    {
					console.log(Notification.permission);
                	if(data == 1)
					{
						document.getElementById("anexo").style.display = "block";
						document.getElementById("idtextarea").style.display = "block";
                	}
					else
					{
						document.getElementById("anexo").style.display = "none";
						document.getElementById("idtextarea").style.display = "none";
                	}
						
            	},
                error: function(xhr,response2){
                    console.log(response2);
                }
		});
};
</script>

</head>
<body>

<table width="100%" height="100%" border="0" cellpadding="0" cellspacing="0">
  <tr>
    <td width="30%">&nbsp;</td>
    <td width="30%" height="30"><div align="center"><img src="imagenes/logo_login.png" width="40%" height="50%" /></div></td>
    <td width="30%" nowrap="nowrap">&nbsp;</td>
    </tr>
  <tr>
    <td width="30%">&nbsp;</td>
    <td width="30%" height="19">&nbsp;</td>
    <td width="30%" nowrap="nowrap">&nbsp;</td>
    </tr>	
  <tr>
    <td width="30%" height="170" valign="middle"><div align="right"><img src="imagenes/puntos_der.png" width="60%" height="20%" /></div></td>
    <td width="30%">
	  <table width="320" height="162" border="0" align="center" background="imagenes/fondito.png">
      <tr>
        <td width="98" height="42"><div align="right" class="Estilo6">
          <div align="right" class="Estilo1">USUARIO :</div>
        </div></td>
        <td width="4" class="Estilo5">&nbsp;</td>
        <td width="205">
          <div align="left">
            <input name="usuario" id ="usuario" type="text" class="Estilo6" id="usuario" onkeyup="validaanexo() required"/>
            </div></td>
      </tr>
      <tr>
        <td height="35"><div align="right" class="Estilo6">
          <div align="right" class="Estilo1">ID AGENTE  :</div>
        </div></td>
        <td>&nbsp;</td>
        <td>
          <div align="left">
            <input name="password" id="password"type="text" class="Estilo6" id="password" onkeyup="validaanexo()" required/>
            </div></td>
      </tr>
      <tr>
        <td height="35"><div align="right" class="Estilo6">
          <div align="right" id="idtextarea" class="Estilo1" style="display:none">ANEXO :</div>
        </div></td>
        <td>&nbsp;</td>
        <td>
          <div align="left">
            <input name="anexo" id="anexo" type="text" class="Estilo6" style="display:none" required/>
            </div></td>
      </tr>	  
      <tr>
        <td height="40" colspan="3"><div align="center">
          <input name="Submit" type="submit" id="click_login" class="Estilo1" value="INGRESAR" />
        </div></td>
      </tr>
    </table></td>
	<td width="30%" valign="middle"><div align="left"><img src="imagenes/puntos_izq.png" width="60%" height="20%" align="top" /></div></td>
    </tr>
  <tr>
    <td width="30%" height="19">&nbsp;</td>
    <td width="30%">&nbsp;</td>
    <td width="30%" nowrap="nowrap">&nbsp;</td>
    </tr>
  <tr>
    <td height="15%" colspan="3" valign="top">
	<div align="right"><img src="imagenes/abajo_login.png" width="100%" /></div>	</td>
    </tr>
</table>

<div class="modal fade" id="modal_alert" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header header-omega degradado3 p-2">
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
        

      </div>
      <img src="imagenes/linea.png" alt="linea" width="100%" height="120%" />
	 
		<div class="modal-body">
			<div class="form-group">
				<label align="center" id="alert_text" class="Estilo3" for="nombre"></label>
			
			</div>
		</div>
		<div class="modal-footer justify-content-center p-2">
			<button type="button" class="btn btn-sm btn-warning p-2 Estilo3 waves-effect waves-light" style="background-color: #FD7D00!important; color: #fff!important;" data-dismiss="modal">Aceptar</button>
		</div>
	  
    </div>
  </div>
</div>

</body>

<script>
$(document).ready(function(){
$('#click_login').click(function(){
             var usuario = $('#usuario').val();
             var idagente = $('#password').val();
             var anexo = $('#anexo').val();
            $.ajax({
                url: 'validausuario2.php',
                type: 'POST',
                data: {'usuario': usuario,'idagente': idagente,'anexo': anexo},
                success: function(data)
				{
                    var res = data.split(",");
					if (res[0]=='0')
					{	
					   window.location.replace("./detalle_nuevo.php")
					}
					else
					{	
					console.log(res[1]);
                    document.getElementById('alert_text').innerHTML= res[1];
                    $("#modal_alert").modal("show");
                    } 
                    
                },
                error: function(xhr,response2){
                    console.log(response2);
                }
            });
        });
      });
</script>
</html>


