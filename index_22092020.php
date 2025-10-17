<?PHP
session_name('omegacrm');
session_start();
print_r($_SESSION['ip']);


if ($_SESSION["telephony"]=="1" or $_SESSION["ccs"]=="1") {
	header("Location:./detalle.php?detalle=voz_entrada");
}

?><!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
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

</style></head>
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
            <input name="usuario" id ="usuario" type="text" class="Estilo6" id="usuario" />
            </div></td>
      </tr>
      <tr>
        <td height="35"><div align="right" class="Estilo6">
          <div align="right" class="Estilo1">ID AGENTE  :</div>
        </div></td>
        <td>&nbsp;</td>
        <td>
          <div align="left">
            <input name="password" id="password"type="text" class="Estilo6" id="password" />
            </div></td>
      </tr>
      <tr>
        <td height="35"><div align="right" class="Estilo6">
          <div align="right" class="Estilo1">ANEXO :</div>
        </div></td>
        <td>&nbsp;</td>
        <td>
          <div align="left">
            <input name="anexo" id="anexo" type="text" class="Estilo6"/>
            </div></td>
      </tr>	  
      <tr>
        <td height="40" colspan="3"><div align="center">
          <input name="Submit" type="submit" id="click_login" class="Estilo6" value="Ingresar" />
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
	<div align="right"><img src="imagenes/abajo_login.png" width="100%" height="60%" /></div>	</td>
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

<script src="./js/jquery-3.3.1.min.js"></script>
<script src="./js/bootstrap.min.js"></script>
<script src="jquery/jquery-1.12.4.js"></script>
<script src="./js/dataTables/jquery.dataTables.min.js"></script>

<script>
$(document).ready(function(){
$('#click_login').click(function(){
             var usuario = $('#usuario').val();
             var idagente = $('#password').val();
             var anexo = $('#anexo').val();
            $.ajax({
                url: 'validausuario.php',
                type: 'POST',
                data: {'usuario': usuario,'idagente': idagente,'anexo': anexo},
                success: function(data){
                    console.log(data);
                    var sinanexo = data.substr(data.length - 2);
                    var login = data.substr(data.length - 1);
                    console.log(sinanexo);



                   if(data == 1){

                    document.getElementById('alert_text').innerHTML= 'Usuario y/o Clave no corresponden.';

                    $("#modal_alert").modal("show");

                     
                        

                   }
                 if(data == 2){

                    

                    document.getElementById('alert_text').innerHTML= 'Faltan parámetros';

                    $("#modal_alert").modal("show");
                      

                    }

                    if(data == 3){

                  

                    document.getElementById('alert_text').innerHTML= 'Anexo ocupado por otro agente';

                    $("#modal_alert").modal("show");
                      

                    }
                    if(data == 4){


                  document.getElementById('alert_text').innerHTML= 'Agente se encuentra registrado con otro anexo.';

                    $("#modal_alert").modal("show");
                      

                    }
                      if(data == 5){

                    alert("");
                    document.getElementById('alert_text').innerHTML= 'Anexo no corresponde.';

                      $("#modal_alert").modal("show");

                      

                    }
                    if(data == 6){

                    document.getElementById('alert_text').innerHTML= 'Agente ya ingresado en la IP. Debe esperar al menos 3 minutos para volver a ingresar.';

                    $("#modal_alert").modal("show");

                      

                    }
                    if(data == 7){


                      document.getElementById('alert_text').innerHTML= 'No puede acceder al sistema dado que no cuenta con prioridad en al menos 1 cola de atención. Por favor comuníquese con su Supervisor.';

                      $("#modal_alert").modal("show");
                        

                      }
                      if(data == 9){


                        document.getElementById('alert_text').innerHTML= 'El agente debe tener anexo ya que esta registrado en una cola de Voz.';

                        $("#modal_alert").modal("show");
                      
                        

                      }
                      if(sinanexo == 10){


                      document.getElementById('alert_text').innerHTML= 'Tiene prioridad en una cola de voz, es por esto que necesita loguearse con un anexo';

                      $("#modal_alert").modal("show");



}

                      if(sinanexo == 11){


                      document.getElementById('alert_text').innerHTML= 'Usuario ya logueado, Intentelo mas tarde';

                      $("#modal_alert").modal("show");



                      }

                      if(sinanexo == 12){


                      document.getElementById('alert_text').innerHTML= 'El anexo no esta activado, por lo que no puede iniciar sesión';

                      $("#modal_alert").modal("show");



                      }

                      
                      if(login == 8){


                      window.location.replace("./detalle_nuevo.php")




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


