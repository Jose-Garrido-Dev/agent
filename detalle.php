 <?php
include './user_status.php';
include './functions/testing.php';

?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
    <head>
        <?php header("Content-type: text/html; charset=UTF-8"); ?>
        <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
        <title>AGENTE OMEGA</title>
     

        <?php
          $sFecha2 = date ("d-m-Y");
            // Tipo de detalle a mostrar
            $interaccion  = $_REQUEST['interaccion'];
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
                case 'chat_entrada':
                  $enunciado='CHAT ENTRADA';
                  $_REQUEST['interaccion'] = "chat";
                  break;
                
         }

         

         if(!empty($enunciado))
         {
             $pagina='DETALLE DE '.$enunciado.' '.$sFecha2;
         }

          $sEjecutivo = $_SESSION['nombre'];
          $idagente = $_SESSION['idagente'];
          $sAnexo = $_SESSION['anexo'];
          $sitio=$_SESSION['site'];
          write_log($idagente);
        ?>
        
          <style type="text/css">

          body {
          margin-left: 0px;
          margin-top: 0px;
          margin-right: 0px;
          margin-bottom: 0px;
          text-align: center;
          }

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
          

          .loader {
              position: fixed;
              left: 0px;
              top: 0px;
              width: 100%;
              height: 100%;
              z-index: 9999;
              background: url('./imagenes/preloader100.gif') 50% 50% no-repeat rgb(235, 238, 230);
              opacity: .8;
          }
          </style>
    </head>
    <body>
      <div class="loader"></div>
    <?php include'./encabezado.php'; ?>

    <table width="100%" border="0" align="left" cellpadding="0" cellspacing="0" class="Estilo3">
    
    <tr>
        <td width="20%">&nbsp;</td>
    </tr>
   
    <tr>
    <td height="84" align="center" valign="top"><table width="80%" border="0" cellspacing="0" cellpadding="0">
      <tbody>
      <tr>
        <td><table width="100%" border="0" cellspacing="0" cellpadding="0">
          <tbody>
          <form action="detalle.php">
          <h4 class="Estilo3">INTERACCIÓN DE: <select  onchange = "this.form.submit()" name="interaccion" class="Estilo3" id="interaccion">
			  
        
        <option  <?php if ($_REQUEST['interaccion'] == "voz") {
          echo 'selected="selected"';?>
          <?php } ?>
        value="voz">VOZ</option>



        <?php if ($email_inb == 1 && $email_out == 1) {
?>
			  <option 
        <?php if ($_REQUEST['interaccion'] == "correo") {
          echo 'selected="selected"';?>
          <?php } ?>
        value="correo">CORREO</option>
          <?php
}?>

<?php if ($chat_inb == 1) {
?>
			  <option 
        <?php if ($_REQUEST['interaccion'] == "chat") {
          echo "selected='selected'";?>
          <?php } ?>
        value="chat">CHAT</option>
        <?php
}?>
			</select></h4>
          </form>
	<tr>
  
  
            
            <tr <?php if ($_REQUEST['interaccion'] != "voz") {
          echo 'style="display:none;"';?>
          <?php } ?>>
          <?php if ($voz_inb == 1) {
?>
              <td width="21%" height="68" align="center"><a href="detalle.php?detalle=voz_entrada"><img src="imagenes/entrada_interaccion.png" width="40" alt=""/></a></td>
              <td width="79%" align="left"><span class="Estilo4">Entrada</span></td>
            </tr>
            <?php } ?>
            <tr <?php if ($_REQUEST['interaccion'] != "voz") {
          echo 'style="display:none;"';?>
          <?php } ?>>
          <?php if ($voz_out == 1) {?>  
              <td height="40" align="center"><a href="detalle.php?detalle=voz_salida"><img src="imagenes/salida_interaccion.png" width="40" height="40" alt=""/></a></td>
              <td align="left"><span class="Estilo4">Salida</span></td>
              <?php } ?>
            </tr>
             
           
            
            <tr <?php if ($_REQUEST['interaccion'] != "correo") {
          echo 'style="display:none;"';?>
          <?php } ?>>
              <td width="21%" height="46" align="center"><a href="detalle.php?detalle=email_entrada"><img src="imagenes/entrada_interaccion.png" width="40" alt=""/></a></td>
              <td width="79%" align="left"><span class="Estilo4">Entrada</span></td>
            </tr>
            <tr <?php if ($_REQUEST['interaccion'] != "correo") {
          echo 'style="display:none;"';?>
          <?php } ?>>
              <td width="21%" height="46" align="center"><a href="detalle.php?detalle=email_salida"><img src="imagenes/salida_interaccion.png" width="40"  alt=""/></a></td>
              <td width="79%" align="left"><span class="Estilo4">Salida</span></td>
            </tr>
            <tr <?php if ($_REQUEST['interaccion'] != "correo") {
          echo 'style="display:none;"';?>
          <?php } ?>>
              <td width="21%" height="46" align="center"><a href="email_buscar.php"><img src="imagenes/buscar_interaccion.png" width="40" height="40" alt=""/></a></td>
              <td width="79%" align="left"><span class="Estilo4">Buscar</span></td>
            </tr>
           
            
            <tr <?php if ($_REQUEST['interaccion'] != "chat") {
          echo 'style="display:none;"';?>
          <?php } ?>>
              <td width="21%" height="46" align="center"><a href="detalle.php?detalle=chat_entrada"><img src="imagenes/entrada_interaccion.png" width="40"  alt=""/></a></td>
              <td width="79%" align="left"><span class="Estilo4">Entrada</span></td>
            </tr>

            <tr <?php if ($_REQUEST['interaccion'] != "chat") {
          echo 'style="display:none;"';?>
          <?php } ?>>
              <td width="21%" height="46" align="center"><a href="detalle_chat_buscar.php"><img src="imagenes/buscar_interaccion.png" width="40" alt=""/></a></td>
              <td width="79%" align="left"><span class="Estilo4">Buscar</span></td>
            </tr>
          
          </tbody>
        </table>          <h4>&nbsp;</h4></td>
      </tr>
      </tbody>
    </table></td>
    <td width="78%" valign="top" >
      <?PHP
	   $fecha    = date ("Y-m-d");	
	   echo '<table id="sismatable" class="display" width="100%" cellspacing="0">';
       echo '<thead>';
       echo '<tr>';		
	   switch ($tipodetalle) 
       {
        case 'voz_entrada':
            echo '<td><div align="center" class="Estilo3">HORA</div></td>';	
      		echo '<td><div align="center" class="Estilo3">COLA</div></td>';	
			echo '<td><div align="center" class="Estilo3">TELEFONO</div></td>';
      		echo '<td><div align="center" class="Estilo3">RUT</div></td>';
      		echo '<td><div align="center" class="Estilo3">NOMBRE</div></td>';
      		echo '<td><div align="center" class="Estilo3">MOTIVO</div></td>';
      		echo '<td><div align="center" class="Estilo3">SUB-MOTIVO</div></td>';
			$stexto   = "select hora,cola,ani,rut,cliente,motivo,submotivo from sismareport.inbound where idagente='".$idagente."' and fecha='".$fecha."'";    
            break;
    	case 'voz_salida':
        	echo '<td><div align="center" class="Estilo3">HORA</div></td>';	
			echo '<td><div align="center" class="Estilo3">CAMPAÑA</div></td>';	
			echo '<td><div align="center" class="Estilo3">TELEFONO</div></td>';
			echo '<td><div align="center" class="Estilo3">AGENTE</div></td>';
			$stexto   = "select  time(datetime) as hora,campana,clid,agente   from sismareport.omega_reporte_llamados
      where queuename NOT Like '%_INB%' 
      AND queuename NOT Like '%_DN%' and idagente='".$idagente."' and fecha='".$fecha."'";    
        	break;
    	case 'email_entrada':
        	echo '<td><div align="center" class="Estilo3">FECHA</div></td>';	
			echo '<td><div align="center" class="Estilo3">COLA</div></td>';	
			echo '<td><div align="center" class="Estilo3">DE</div></td>';
			echo '<td><div align="center" class="Estilo3">ASUNTO</div></td>';
			echo '<td><div align="center" class="Estilo3">ESTADO</div></td>';   
			$stexto   = "select correo_date,qname,correo_from,correo_subject,estadoatencion from sismareport.report_email where idagente='".$idagente."' and fecha='".$fecha."'";
        	break;
    	case 'email_salida':
        	echo '<td><div align="center" class="Estilo3">FECHA</div></td>'; 
      echo '<td><div align="center" class="Estilo3">COLA</div></td>'; 
      echo '<td><div align="center" class="Estilo3">DE</div></td>';
      echo '<td><div align="center" class="Estilo3">ASUNTO</div></td>';
   /*   echo '<td><div align="center" class="Estilo3">ESTADO</div></td>';   */
      $stexto   = "select correo_date,qname,correo_from,correo_subject FROM sismareport.email_answer where idagente='".$idagente."' and correo_date like'%".$fecha."%'";
    
      write_log($stexto);
          break;
          
          case 'chat_entrada':
            $chat_entrada = 1;
            echo '<td><div align="center" class="Estilo3">CODIGO</div></td>';	
            echo '<td><div align="center" class="Estilo3">HORA</div></td>';	
        echo '<td><div align="center" class="Estilo3">COLA</div></td>';	
        echo '<td><div align="center" class="Estilo3">RUT</div></td>';
        echo '<td><div align="center" class="Estilo3">NOMBRE</div></td>';
        echo '<td><div align="center" class="Estilo3">VER</div></td>';  
        $stexto   = "select uniqueid, TIME(fecha_hora_inicio) as hora,(SELECT q.name FROM sisma.queues as q where q.id=orm.cola) as cola,orm.id_cliente,orm.nombre_cliente from omega_report.chats as orm where orm.id_agente='".$idagente."' and orm.fecha_inicio='".$fecha."'and orm.estado=0";
            break;

            case 'chat_entrada_buscar':
             
              echo '<td><div align="center" class="Estilo3">CODIGO</div></td>';	
              echo '<td><div align="center" class="Estilo3">HORA</div></td>';	
          echo '<td><div align="center" class="Estilo3">COLA</div></td>';	
          echo '<td><div align="center" class="Estilo3">RUT</div></td>';
          echo '<td><div align="center" class="Estilo3">NOMBRE</div></td>';
         
          $stexto   = "select uniqueid, TIME(fecha_hora_inicio) as hora,(SELECT q.name FROM sisma.queues as q where q.id=orm.cola) as cola,orm.id_cliente,orm.nombre_cliente from omega_report.chats as orm where orm.id_agente='".$idagente."' and orm.fecha_inicio='".$fecha."'and orm.estado=0";
              break;
      }		
      echo '</tr>';
      echo '</thead>';

    echo '<tbody>	';
    
    
       //echo $stexto;
        if(isset($stexto)) {
            $result = mysqli_query($link, $stexto);
            write_log(print_r($result,1));
            $i = 1;
            while ($fila = mysqli_fetch_assoc($result)) {
                echo '<tr>';

                foreach ($fila as $nombrecampo => $valorcampo) {
                    if ($nombrecampo == 'uniqueid') {
                    $uniqueid = $valorcampo;
                   
                    }
                    if ($nombrecampo == 'nombre_cliente') {
                      $nombre = $valorcampo;
                     
                      }

                    if ($nombrecampo == 'cola') {
                        $pos = strpos($valorcampo, '_');
                        if ($pos)
                            $valorcampo = substr($valorcampo, $pos + 1);
                    }
                    echo '<td height="29" valign="middle"><div align="center" class="Estilo4">' . utf8_encode($valorcampo) . '</div></td>';
                   
                   
                  }
                  if($chat_entrada == 1){

                  
                echo "<td height='29' valign='middle'><div align='center' class='Estilo4'><center><button class='verchat' value=".$uniqueid. ",".  $nombre ." type='button'  >Ver Chat</button></td>";
              } 
            }
            
            echo '</tr>';
            mysqli_free_result($result);

            echo '</tbody>';
            echo '</table>';
        }
    ?></td>
    <td width="2%">&nbsp;</td>
  </tr>
  <tr>
    <td height="13" colspan="3">	</td>
  </tr>
</table>


    
    <script type="text/javascript" ></script>
    <script type="text/javascript">
    // function chat_ver(unique) {
     
    //   console.log(unique);
    // }

    $('.verchat').click(function (e) {
  e.preventDefault();
var uniqueid_ = $(this).attr("value");
var caracteres = uniqueid_.split(",", 2);

  console.log(caracteres[0]); 
  console.log(caracteres[1]); 

  var xhr = new XMLHttpRequest();
		xhr.open('POST', 'chat_llenar_nombre.php', true);


		xhr.send("codigo="+ uniqueid_);
	
  

  window.open('chat_ventana_ejm.php?uniqueid1='+caracteres[0]+'&nombre='+caracteres[1],'toolbar=no,status=no,scrollbars=no,location=no,menubar=no,directories=no,width=1000,height=1042');
})


        $(document).ready(function() {
           $(".loader").fadeOut("slow");
            $('#sismatable').dataTable( {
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
                }
            });
        });
    </script>
    
</body>

</html>

<?php 



?>