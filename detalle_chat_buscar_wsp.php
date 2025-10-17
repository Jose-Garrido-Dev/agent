<?php
include './user_status.php';
include './functions/testing.php';
?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
    <?PHP header("Content-type: text/html; charset=UTF-8"); ?>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <title>AGENTE OMEGA</title>

  <?php
          $sFecha2 = date ("d-m-Y");
            // Tipo de detalle a mostrar
            $interaccion  = "wsp";
            
          switch ($interaccion)
          {
            case 'voz':
              $enunciado='VOZ';
              $_SESSION['tipo'] = "1";
              $_REQUEST['detalle']  = "voz_entrada";
              echo $tipodetalle;
                break;
            case 'correo':
              $enunciado='EMAIL';
              $_REQUEST['detalle'] = "email_entrada";
              echo $tipodetalle;
                break;
            case 'chat':
              $enunciado='CHAT';
              $_SESSION['tipo'] = "3";
              $_REQUEST['detalle']  = "chat_entrada";
              echo $tipodetalle;
                break;

            case 'wsp':
              $enunciado='WHATSAPP';
              $_SESSION['tipo'] = "4";
              $_REQUEST['detalle']  = "wsp_entrada";
              echo $tipodetalle;
                break;
      
         }
          $tipodetalle  = $_REQUEST['detalle'];
         
          
          switch ($tipodetalle)
          {
            case 'voz_entrada':
                $enunciado='LLAMADOS ENTRADA';
                $_REQUEST['interaccion'] = "voz";
                break;
            case 'voz_salida':
                $enunciado='LLAMADOS SALIDA';
                $_REQUEST['interaccion'] = "voz";
                break;
            case 'email_entrada':
                $enunciado='EMAIL ENTRADA';
                $_REQUEST['interaccion'] = "correo";
                break;
            case 'email_salida':
                $enunciado='EMAIL SALIDA';
                $_REQUEST['interaccion'] = "correo";
                break;

            case 'email_salida':
                $enunciado='EMAIL BUSCAR';
                $_REQUEST['interaccion'] = "correo";
                break;
            case 'chat_entrada':
              $enunciado='CHAT ENTRADA';
              $_REQUEST['interaccion'] = "chat";
              break;

              case 'wsp_entrada':
                $enunciado='WSP ENTRADA';
                $_REQUEST['interaccion'] = "wsp";
                break;
                
         }?>

    <?php
    $sFecha2 = date("d-m-Y");
    $pagina = 'CONTACTOS ';
    include("./encabezado.php");


    $sEjecutivo = $_SESSION['nombre'];
    $idagente = $_SESSION['idagente'];
    $sAnexo = $_SESSION['anexo'];
    $sitio = $_SESSION['site'];
    $current_page = isset($_GET['pagina']) ? $_GET['pagina'] : 1;
    ?>
    <link href="./css/bootstrap.min.css" rel="stylesheet">
    <link href="./css/email_directorio.css" rel="stylesheet">
    <link href="css/dataTables/jquery.dataTables.min.css"  rel="stylesheet"  >
    <link href="./css/bootstrap-datepicker3.min.css" rel="stylesheet" type="text/css">
    <script src="./js/fontawesome-all.min.js"></script>
    <?php    include("./fuentes.php"); ?>
    <style type="text/css">
        .badge1 {
            position:relative;
        }
        .badge1[data-badge]:after {
            content:attr(data-badge);
            position:absolute;
            top:-30px;
            right:-3px;
            font-size:.9em;
            background:#f76816;
            color:white;
            width:25px;height:25px;
            text-align:center;
            line-height:24px;
            border-radius:50%;
            box-shadow:0 0 1px #333;
        }
    </style>
</head>
<body>
<table width="100%" border="0" align="left" cellpadding="0" cellspacing="0" class="Estilo3">
    
    <tr>
        <td width="20%">&nbsp;</td>
    </tr>
   
    <tr>
    <td height="84" align="center" valign="top"><table width="80%" border="0" cellspacing="0" cellpadding="0">
      <tbody>
      <tr>
      <tr>
      <?php include'./interacciones_menu.php'; ?>
      </tr>
      </tr>
      </tbody>
    </table></td>
    <td id="parteuno" width="78%" valign="top" >
    <?PHP
include './config_sisma.php';
mysqli_select_db($link,$database);
mysqli_set_charset($link,'utf8');

//selecciono colas en las que participa el agente
$texto ="SELECT queue_name,sitio FROM sisma.queue_member WHERE membername = '".$idagente."' AND tipo = 'chat'";
$result = mysqli_query($link,$texto);

while ($fila = mysqli_fetch_assoc($result)) {

	$queues[] = $fila;
}
mysqli_free_result($result);

mysqli_close($link);
$fecha_actual = date('Y-m-d');
$nuevafecha = strtotime ( '+1 day' , strtotime ( $fecha_actual ) ) ;
$fecha_manana = date ( 'Y-m-d' , $nuevafecha );
$fecha_ayer = date ( 'Y-m-d' , strtotime ( '-1 day' , strtotime ($fecha_actual) ) );

?>
    <div class="omega-well">
        <div class="row">
            
            <div class="col-xs-3">
            <div class="form-group">
                    <label for="dateA">NOMBRE</label>
                   
                    <input required type="text" id="nombre_buscar" class="form-control" />
                    
                    <span id="valida_nombre" style="display:none;  color:#EB8218;">Campo requerido</span>
                </div>
            </div>
            <!-- <div class="col-xs-3">
                <div class="form-group">
                    <label for="cola">COLA</label>
                    <select class="form-control" name="cola" id="cola">
                        <option>TODAS</option>
                        <?php
                            foreach ($queues as $x_id => $x_colas) 
                            {
                                echo '<option ';
                                echo ' value="'.base64_encode(serialize($x_colas)).'"';
                                echo '>';
                                echo $x_colas['sitio'].' '.$x_colas['queue_name'];
                                echo '</option>';
                            }
                        ?>
                    </select>
                </div>
            </div> -->

            <!-- <div class="col-xs-3">
                <div class="form-group">
                    <label for="dateA">RUT</label>
                    <input type="text" id="rut" class="form-control"/>
                </div>
            </div> -->
            <div class="col-xs-3">
                <div class="form-group">
                    <label for="dateA">FECHA INICIO</label>
                   
                    <input type="text" id="dateA" class="form-control" value="<?php echo $fecha_ayer; ?>"/>
                </div>
            </div>
            <div class="col-xs-3">
                <div class="form-group">
                    <label for="dateB">FECHA FIN</label>
                    <input type="text" id="dateB" class="form-control" value="<?php echo $fecha_actual; ?>">
                </div>
            </div>
            <div class="col-xs-3">
                
                <input type="button" class="btn" onclick="" id="searchDate" value="Buscar" style="margin-top:20px;">
          

</div>
        </div>
       
	</div>
    
    
    
    </td>
    <td style="display:none;" id="partedos"  valign="top" >


	   			<table  id="sismatable" class="display" width="100%" cellspacing="0">
       				<thead>
       					<tr>
                 <th><div align="center" class="Estilo3">RUT</div></th>	
            				<th><div align="center" class="Estilo3">NOMBRES</div></th>						
							<th><div align="center" class="Estilo3">HORA</div></th>
      						<th><div align="center" class="Estilo3">COLA</div></th>
                            <th><div align="center" class="Estilo3">ELIMINAR</div></th>
        				</tr>
        			</thead>
        		</table>
        	</td>
        	<td width="2%">&nbsp;</td>
    	</tr>
    	<tr>
        	
    	</tr>
	</table>


    

     <!-- Modal editar CONTACTO -->
    



	<script src="./js/jquery-3.3.1.min.js"></script>
	<script src="./js/dataTables/jquery.dataTables.min.js"></script>
	<script src="./js/bootstrap.min.js"></script>
  <script src= "./js/bootstrap-datepicker3.min.js"></script>
  <script src="./js/functions_email_buscar.js"></script>
	<script>
// $('.verchat').click(function (e) {
//   e.preventDefault();
// var id = $("#verchat").val()
// console.log(id);
// console.log("llegee");
//   //window.open('chat_ventana_ejm_buscar.php?id='+id,'toolbar=no,status=no,scrollbars=no,location=no,menubar=no,directories=no,width=1000,height=1042');
// })

$( "#searchDate" ).click(function() {
    var nombre = $('#nombre_buscar').val();
    if (nombre != "") {
        
    
   
	var fechainicio = $('#dateA').val();
	var fechafin = $('#dateB').val();
                if (nombre != "") {
            document.getElementById("parteuno").style.display = "none";
            document.getElementById("partedos").style.display = "block";

            var table = $('#sismatable').DataTable( {
                        "ajax": {
                                "url":	`ajax/ajax_datatable_buscarchat_wsp.php?nombre=${nombre}&fechainicio=${fechainicio}&fechafin=${fechafin}`,
                                "dataSrc": ""
                                },
                                "columns": [

                                { "data": "id_cliente" },
                                { "data": "nombre_cliente" },
                                { "data": "fecha_hora_inicio" },
                                { "data": "cola" },
                                { "data" : "id"}


                                ],
                                "aoColumnDefs": [
                                {
                                        "aTargets": [4],
                                        "mData": "id",
                                        "mRender": function (data, type, full) {
                                           
                                        return '<center><button onclick="verchat_();" href="#" id="verchat"' + 'value="'+ data + '">Ver Chat</button></center>';
                                        }
                                        
                                    },
                                    
                                ],
                            

                                    "scrollX": "auto",
                                    "scrollY": "auto",
                                    "order": [ 0, 'desc' ],
                                    "lengthMenu": [[6, 15, 50, -1], [6, 15, 50, "All"]],
                                "language": {
                                    "lengthMenu": "Muestra _MENU_ registros por p&aacute;gina",
                                    "zeroRecords": "No se encontraron registros",
                                    "info": "Mostrando P&aacute;gina _PAGE_ de _PAGES_",
                                    "infoEmpty": "No existen registros disponibles",
                                    "infoFiltered": "(Filtrado. Total de registros: _MAX_)",
                                    "search": "Buscar: ",
                                    "paginate": {
                                        "first":      "Primero",
                                        "last":       "&Uacute;ltimo",
                                        "next":       "Siguiente",
                                        "previous":   "Anterior"
                                    },
                                    "aria": {
                                        "sortAscending":  ": activar para ordenar columna ascendente",
                                        "sortDescending": ": activar para ordenar columna descendente"
                                    }
                                },
                                "columnDefs": [
                                    {"className": "dt-center", "targets": "_all"}
                                ],
                    });


                $(".loader").fadeOut("slow");
                }else{
                    document.getElementById("validacion_nombre").style.display = "block";
                }
            } else{
                document.getElementById('valida_nombre').style.display = 'block';
            }
            });




</script>
<script>
$(document).ready(function() {

	$(".loader").fadeOut("slow");
	  
	  

	$.fn.datepicker.dates['es'] = {
		  days: ["Domingo", "Lunes", "Martes", "Miercoles", "Jueves", "Viernes", "Sabado"],
		  daysShort: ["Dom", "Lun", "Mar", "Mier", "Jue", "Vie", "Sab"],
		  daysMin: ["Do", "Lu", "Ma", "Mi", "Ju", "Vi", "Sa"],
		  months: ["Enero", "Febrero", "Marzo", "Abril", "Mayo", "Junio", "Julio", "Agosto", "Septiembre", "Octubre", "Noviembre", "Deciembre"],
		  monthsShort: ["Ene", "Feb", "Mar", "Abr", "May", "Jun", "Jul", "Ago", "Sep", "Oct", "Nov", "Dec"],
		  today: "Hoy",
		  clear: "Limpiar",
		  format: "yyyy-mm-dd",
		  titleFormat: "MM yyyy", /* Leverages same syntax as 'format' */
		  weekStart: 0
	  };

	$('#dateA').datepicker({
				format:'yyyy-mm-dd',
				orientation: 'auto bottom',
				language: 'es',
				autoclose: true
			});
	$('#dateB').datepicker({
				format:'yyyy-mm-dd',
				orientation: 'auto bottom',
				language: 'es',
				autoclose: true
			});

	$('.showRadioButton').hide();

	


})

function verchat_() {
    console.log("quetal");
    var id = $("#verchat").val()
    console.log(id);
    window.open('chat_ventana_caja_wsp_ejm_.php?id='+id,'toolbar=no,status=no,scrollbars=no,location=no,menubar=no,directories=no,width=1000,height=1042');

}



    </script>
</body>
</html>