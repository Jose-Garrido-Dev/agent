<?php
session_name('omegacrm');
session_start();

include './user_status.php';
include './functions/testing.php';
include './fuentes.php';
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
          $interaccion  = '';
		  if(!empty($_REQUEST['interaccion']))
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
            case 'chat_entrada':
              $enunciado='CHAT ENTRADA';
              $_REQUEST['interaccion'] = "chat";
              break;

              case 'wsp_entrada':
                $enunciado='WSP ENTRADA';
                $_REQUEST['interaccion'] = "wsp";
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
<?php include './encabezado.php'; ?>

<link href="datetable/css/jquery.dataTables.css" rel="stylesheet" type="text/css" />
<link rel="stylesheet" type="text/css" href="datetable/css/modalcentered.css">
<script type="text/javascript" src="datetable/js/jquery-1.12.3.js"></script>
<script type="text/javascript" src="datetable/js/jquery.dataTables.min.js"></script>
<!--
<link rel="stylesheet" href="datetable/presencial/lib/bootstrap/css/bootstrap.min.css">
<script type="text/javascript" src="datetable/presencial/lib/bootstrap/js/bootstrap.min.js"></script>
-->
<link href="./css/bootstrap.min.css" rel="stylesheet">
<script type="text/javascript" src="./js/bootstrap.min.js"></script>
<!--
<script type="text/javascript" src="./js/jquery-3.3.1.min.js"></script>   
-->

<script type="text/javascript">
$(document).ready(function() {
	$('#sismatable').dataTable( {
	        destroy: true,		
	        processing: true,
            "bProcessing": true,		
			"stateSave": true,
	        "scrollX": "auto",
			"scrollY": "auto",
			"order": [ 0, 'desc' ],
			"lengthMenu": [[12, 50, 100, -1], [12, 50, 100, "All"]],
			"language": {
            "lengthMenu": "Muestra _MENU_ registros por p&aacute;gina",		
            "zeroRecords": "No se encontraron registros",
            "info": "Mostrando P&aacute;gina _PAGE_ de _PAGES_",
            "infoEmpty": "No existen registros disponibles",
            "infoFiltered": "(_TOTAL_ filtrados de _MAX_ registros)",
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
    } );
} );
	
</script>
	
 <table width="100%" border="0" align="left" cellpadding="0" cellspacing="0" class="Estilo3">
    <tr>
        <td width="20%">&nbsp;</td>
    </tr>
    <tr>
    <td height="84" align="center" valign="top"><table width="80%" border="0" cellspacing="0" cellpadding="0">
      <tbody>
      <tr>
      <?php include'./interacciones_menu.php'; ?>
      </tr>
      </tbody>
    </table></td>
    <td width="78%" valign="top" >
      <?PHP
	   $fecha    = date ("Y-m-d"); //'2022-01-11'; //	
	   echo '<table id="sismatable" class="display" width="100%" cellspacing="0">';
       echo '<thead>';
       echo '<tr>';		
	   switch ($tipodetalle) 
       {
        	case 'voz_entrada':
			       $voz=1;
			        echo '<th><div align="center" class="Estilo3">ID</div></th>';	
					echo '<th><div align="center" class="Estilo3">HORA</div></th>';	
					echo '<th><div align="center" class="Estilo3">COLA</div></th>';	
					echo '<th><div align="center" class="Estilo3">TELEFONO</div></th>';
					echo '<th><div align="center" class="Estilo3">NOMBRE</div></th>';
					echo '<th><div align="center" class="Estilo3">MOTIVO</div></th>';
					echo '<th><div align="center" class="Estilo3">SUB-MOTIVO</div></th>';
			        echo '<th><div align="center" class="Estilo3">&nbsp;</div></th>';
					$stexto   = "select id,hora,cola,ani,cliente,motivo,submotivo from sismareport.inbound_motivos where idagente='{$idagente}' and fecha >='{$fecha}' and fecha <='{$fecha}'"; 
					break;
			       
    		case 'voz_salida':
					echo '<th><div align="center" class="Estilo3">HORA</div></th>';	
					echo '<th><div align="center" class="Estilo3">CAMPAÑA</div></th>';	
					echo '<th><div align="center" class="Estilo3">TELEFONO</div></th>';
					echo '<th><div align="center" class="Estilo3">AGENTE</div></th>';
					$stexto   = "select  time(datetime) as hora,campana,clid,agente from sismareport.omega_reporte_llamados
			  where queuename NOT Like '%_INB%' 
			  AND queuename NOT Like '%_DN%' and idagente='".$idagente."' and fecha='".$fecha."'";    
					break;
			   
    		case 'email_entrada':
					echo '<th><div align="center" class="Estilo3">FECHA</div></th>';	
					echo '<th><div align="center" class="Estilo3">COLA</div></th>';	
					echo '<th><div align="center" class="Estilo3">DE</div></th>';
					echo '<th><div align="center" class="Estilo3">ASUNTO</div></th>';
					echo '<th><div align="center" class="Estilo3">ESTADO</div></th>';   
					$stexto   = "select correo_date,qname,correo_from,correo_subject,state from sismareport.email_inbound where idagente='".$idagente."' and fecha='".$fecha."'";
        			break;
			   
    		case 'email_salida':
        			echo '<th><div align="center" class="Estilo3">FECHA</div></th>'; 
					echo '<th><div align="center" class="Estilo3">COLA</div></th>'; 
					echo '<th><div align="center" class="Estilo3">PARA</div></th>';
					echo '<th><div align="center" class="Estilo3">ASUNTO</div></th>';
      				$stexto   = "select correo_date,qname,correo_to,correo_subject FROM sismareport.email_answer where idagente='".$idagente."' and correo_date like'%".$fecha."%'";
			   		break;
          
          	case 'chat_entrada':
					$chat_entrada = 1;
					echo '<th><div align="center" class="Estilo3">CODIGO</div></th>';	
					echo '<th><div align="center" class="Estilo3">HORA</div></tdth>';	
					echo '<th><div align="center" class="Estilo3">COLA</div></th>';	
					echo '<th><div align="center" class="Estilo3">ID CLIENTE</div></th>';
					echo '<th><div align="center" class="Estilo3">NOMBRE</div></th>';
					echo '<th><div align="center" class="Estilo3">VER</div></th>';  
					$stexto   = "select uniqueid, TIME(fecha_hora_inicio) as hora,(SELECT q.name FROM sisma.queues as q where q.id=orm.cola) as cola,orm.id_cliente,orm.nombre_cliente from omega_report.chats as orm where orm.id_agente='".$idagente."' and orm.fecha_inicio='".$fecha."'and orm.estado=2";
			        break;

            case 'chat_entrada_buscar':
					echo '<th><div align="center" class="Estilo3">CODIGO</div></th>';	
					echo '<th><div align="center" class="Estilo3">HORA</div></th>';	
					echo '<th><div align="center" class="Estilo3">COLA</div></th>';	
					echo '<th><div align="center" class="Estilo3">RUT</div></th>';
					echo '<th><div align="center" class="Estilo3">NOMBRE</div></th>';
					$stexto   = "select uniqueid, TIME(fecha_hora_inicio) as hora,(SELECT q.name FROM sisma.queues as q where q.id=orm.cola) as cola,orm.id_cliente,orm.nombre_cliente from omega_report.chats as orm where orm.id_agente='".$idagente."' and orm.fecha_inicio='".$fecha."'and orm.estado=2";
					break;

              case 'wsp_entrada':
              		$wsp_entrada = 1;             
					echo '<th><div align="center" class="Estilo3">CODIGO</div></th>';	
					echo '<th><div align="center" class="Estilo3">HORA</div></th>';	
					echo '<th><div align="center" class="Estilo3">COLA</div></th>';	
					echo '<th><div align="center" class="Estilo3">RUT</div></th>';
					echo '<th><div align="center" class="Estilo3">NOMBRE</div></th>';
					echo '<th><div align="center" class="Estilo3">&nbsp;</div></th>';  
					$stexto   = "select uniqueid, TIME(fecha_hora_inicio) as hora,(SELECT q.name FROM sisma.queues as q where q.id=orm.cola) as cola,orm.id_cliente,orm.nombre_cliente from omega_report.whatsapp as orm where orm.id_agente='".$idagente."' and orm.fecha_inicio='".$fecha."'and orm.estado=2";        
					break;
      }		
      echo '</tr>';
      echo '</thead>';

    echo '<tbody>	';
    
    write_log('Texto:'.$stexto);
	$result_vacio='';	
    if(isset($stexto)) 
	{
    	$result = mysqli_query($link, $stexto);
        write_log(print_r($result,1));
		    
		if (mysqli_num_rows($result) >0 )
		{	
			write_log('Hay registros');
            while ($fila = mysqli_fetch_assoc($result)) 
			{
                	echo '<tr>';

                	foreach ($fila as $nombrecampo => $valorcampo) 
					{
                    	if ($nombrecampo == 'uniqueid')
                    		$uniqueid = $valorcampo;
						
						if ($nombrecampo == 'id')
                    		$uniqueid = $valorcampo;
                   
						if ($nombrecampo == 'motivo')
                    		$motivo = $valorcampo;
												
						if ($nombrecampo == 'nombre_cliente')
                      		$nombre = $valorcampo;

                    	if ($nombrecampo == 'cola') 
						{
							$pos = strpos($valorcampo, '_');
							if ($pos)
								$valorcampo = substr($valorcampo, $pos + 1);
                    	}
						
						if ($nombrecampo == 'state') // para el correo_inbound 
						{
							switch ($valorcampo)
							{	
								case '2': $valorcampo='ASIGNADO';
										  break; 
								case '3': $valorcampo='TRABAJANDO';
										  break;
								case '4': $valorcampo='TERMINADO';
										  break;	
								case '6': $valorcampo='PENDIENTE';
										  break;		
							}
                    	}
						
						echo '<td height="29" valign="middle"><div align="center" class="Estilo4">'.$valorcampo.'</div></td>';
                     }
				    
				     if ( $enunciado=='LLAMADOS ENTRADA')
					 {
							 if (trim($motivo)=='')
									echo '<td height="29" valign="middle"><div align="center" class="Estilo4"><center><button  onclick="asigna_info('."'".$uniqueid."'".','."'1'".')" type="button" class="Estilo33" >&nbsp;&nbsp;Asig&nbsp;&nbsp;</button></td>';
						     else
									echo "<td height='29' valign='middle'>&nbsp;</td>";
					 }
				
				     if($chat_entrada == 1)
    				  echo "<td height='29' valign='middle'><div align='center' class='Estilo4'><center><button class='verchat' value=".$uniqueid. ",".  $nombre ." type='button'  >Ver</button></td>";
				
					  if($wsp_entrada == 1)
					  echo "<td height='29' valign='middle'><div align='center' class='Estilo4'><center><button class='verws' value=".$uniqueid. ",".  $nombre ." type='button'  >Ver</button></td>";
              }
            
            echo '</tr>';
            mysqli_free_result($result);
		}
		else {
		   write_log('NO hay registros');	
		   echo $result_vacio;		
		}
    }
	else
	{	
	 echo $result_vacio;	
	}
		
		echo '</tbody>';
        echo '</table>';
    ?></td>
    <td width="2%">&nbsp;</td>
  </tr>
  <tr>
    <td height="13" colspan="3">	</td>
  </tr>
</table>

<script type="text/javascript">

$('.verchat').click(function(e) 
{
	e.preventDefault();
	var uniqueid_ = $(this).attr("value");
	var caracteres = uniqueid_.split(",", 2);
	console.log(caracteres[0]); 
	console.log(caracteres[1]); 
	window.open('chat_ventana_caja_chat_ejm.php?uniqueid1='+caracteres[0]+'&nombre='+caracteres[1],'toolbar=no,status=no,scrollbars=no,location=no,menubar=no,directories=no,width=1000,height=1042');
})


$('.verws').click(function(e) 
{
	e.preventDefault();
	var uniqueid_ = $(this).attr("value");
	var caracteres = uniqueid_.split(",", 2);
	console.log(caracteres[0]); 
	console.log(caracteres[1]); 
	window.open('chat_ventana_caja_wsp_ejm.php?uniqueid1='+caracteres[0]+'&nombre='+caracteres[1],'toolbar=no,status=no,scrollbars=no,location=no,menubar=no,directories=no,width=1000,height=1042');
})	

</script>
	
</body>
</html>