<?php
include './user_status.php';
include './functions/testing.php';
include './fuentes.php';
include($_SERVER['DOCUMENT_ROOT']."/config_omega.php");

$idemail_reenvio = isset($_GET['idemail']) ? $_GET['idemail']: null;
if ($idemail_reenvio=='')
	$idemail_reenvio='0';
$inb             = isset($_GET['inb'])?$_GET['inb']:'OUTBOUND';
write_log(print_r($_GET,true));

$correo =$_GET["correo"];

// Obtener la cola del email original para respuestas y reenvíos
$cola_email_original = null;
$sitio_email_original = null;
if ($idemail_reenvio && $idemail_reenvio != '0') {
    $consulta_cola_original = "SELECT qname, sitio FROM sismareport.email_inbound WHERE id = '".$idemail_reenvio."'";
    write_log("CONSULTA COLA ORIGINAL: " . $consulta_cola_original);
    $resultado_cola = mysqli_query($link, $consulta_cola_original);
    if ($resultado_cola) {
        $datos_cola = mysqli_fetch_assoc($resultado_cola);
        if ($datos_cola) {
            $cola_email_original = $datos_cola['qname'];
            $sitio_email_original = $datos_cola['sitio'];
            write_log("COLA ORIGINAL ENCONTRADA: " . $cola_email_original . " - SITIO: " . $sitio_email_original);
        }
        mysqli_free_result($resultado_cola);
    }
}

// Inicializar array de attachments
$email_attach = array();

?>
<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>AGENTE OMEGA</title>
        <link href="./css/bootstrap.min.css" rel="stylesheet">
        <link href="./css/bootstrap-tagsinput-typeahead.css" rel="stylesheet" >
        <link href="./css/bootstrap-tagsinput.css" rel="stylesheet" >
        <link href="./css/theme_typehead.css" rel="stylesheet" >
        <link href="./css/email_outbound.css" rel="stylesheet">
        <link href="./css/font-awesome.min.css" rel="stylesheet" >
        <script src="./tinymce/tinymce.min.js"></script>


        <script>
            // === SISTEMA DE DEBUG INTEGRADO ===
            const DEBUG_MODE = false; // Cambiar a false para producción

            function debugLog(...args) {
                if (DEBUG_MODE) {
                    console.log('[DEBUG]', ...args);
                }
            }

            function debugInfo(...args) {
                if (DEBUG_MODE) {
                    console.info('[INFO]', ...args);
                }
            }

            function debugWarn(...args) {
                if (DEBUG_MODE) {
                    console.warn('[WARN]', ...args);
                }
            }

            function debugError(...args) {
                if (DEBUG_MODE) {
                    console.error('[ERROR]', ...args);
                }
            }

            // Logger avanzado
            const Logger = {
                debug: (msg, module = 'general') => DEBUG_MODE && console.log(`[${module.toUpperCase()}]`, msg),
                info: (msg, module = 'general') => DEBUG_MODE && console.info(`[INFO][${module.toUpperCase()}]`, msg),
                warn: (msg, module = 'general') => DEBUG_MODE && console.warn(`[WARN][${module.toUpperCase()}]`, msg),
                error: (msg, module = 'general') => DEBUG_MODE && console.error(`[ERROR][${module.toUpperCase()}]`, msg)
            };

            // === FIN SISTEMA DE DEBUG ===
        </script>


    </head>
    <?php
        $sFecha2 = date("d-m-Y");
        $pagina  = 'REDACTAR CORREO DE SALIDA ';

        $sEjecutivo = $_SESSION['nombre'];
        $idagente   = $_SESSION['idagente'];
        $sAnexo     = $_SESSION['anexo'];
        $sitio      = $_SESSION['site'];
	    write_log("Agente:{$sEjecutivo}/ID_Agente:{$idagente}/Anexo:{$sAnexo}/Sitio:{$sitio}");

        // Inicializar variables globales
        $firma_decode = '';
        $firma_correo = '';

        /*-------------------------------------------------------------------------------------*/
        mysqli_select_db($link,$database);
        mysqli_set_charset($link,'utf8');

        /*-------COLA Y SITIO DEL USUARIO---------------------------------------------------*/

        $texto = "SELECT s.membername,s.queue_name,s.sitio,q.correo
                      FROM sisma.queue_member as s
                      LEFT JOIN sisma.queue_email as q
                      ON s.queue_name = q.nombre
                      WHERE s.membername = '".$idagente."'
                      AND s.queue_name LIKE 'EMAIL_%'  ";

        write_log("Query:{$texto}");

        $result = mysqli_query($link,$texto);
        if ($result === false) {
            write_log("ERROR EN CONSULTA QUEUES: " . mysqli_error($link));
            $queues = array();
        } else {
            while ($row = mysqli_fetch_array($result)) 
            {
                $queues[] = $row;
            }
            mysqli_free_result($result);
        }

	    // si el agente pertenece a una cola saco la firma
        if (count($queues) >= 1) 
		{
            // Si hay una cola del email original, usarla preferentemente
            $cola_principal = null;
            if ($cola_email_original) {
                // Buscar la cola original entre las colas del agente
                foreach ($queues as $queue) {
                    if ($queue['queue_name'] == $cola_email_original && $queue['sitio'] == $sitio_email_original) {
                        $cola_principal = $queue;
                        write_log("USANDO COLA DEL EMAIL ORIGINAL: " . $cola_email_original);
                        break;
                    }
                }
                
                // Si la cola original no está disponible para el agente, buscar por nombre sin sitio
                if (!$cola_principal) {
                    foreach ($queues as $queue) {
                        if ($queue['queue_name'] == $cola_email_original) {
                            $cola_principal = $queue;
                            write_log("USANDO COLA ORIGINAL (SIN VERIFICAR SITIO): " . $cola_email_original);
                            break;
                        }
                    }
                }
            }
            
            // Si no se encontró la cola original, usar lógica por defecto
            if (!$cola_principal) {
                $cola_principal = $queues[0]; // Usar la primera cola
                
                // Buscar por tipo de cola si existe (por ejemplo, tipo = email)
                foreach ($queues as $queue) {
                    if (strpos(strtoupper($queue['queue_name']), 'EMAIL') !== false) {
                        $cola_principal = $queue;
                        break;
                    }
                }
                write_log("USANDO COLA POR DEFECTO: " . $cola_principal['queue_name']);
            }
            
            $texto = "SELECT html_enviar FROM sisma.signature WHERE queue='".$cola_principal['queue_name']."' AND site='".$cola_principal['sitio']."'";
			write_log($texto);
            $result = mysqli_query($link, $texto);
            
            if ($result === false) {
                write_log("ERROR EN CONSULTA SIGNATURE: " . mysqli_error($link));
                $firma_correo = '';
                $firma_decode = '';
            } else {
                $row = mysqli_fetch_array($result);
                if ($row) {
                    $firma_correo = $row[0];
                    $firma_decode = $row[0];
                    write_log("FIRMA CARGADA EXITOSAMENTE PARA COLA: " . $cola_principal['queue_name']);
                } else {
                    $firma_correo = '';
                    $firma_decode = '';
                    write_log("NO SE ENCONTRÓ FIRMA PARA COLA: " . $cola_principal['queue_name']);
                }
                mysqli_free_result($result);
            }
            write_log($firma_decode);

            $queue_choise = $cola_principal['queue_name'];
            $site_choise = $cola_principal['sitio'];
            write_log("COLA SELECCIONADA FINAL: " . $queue_choise);
            write_log("SITIO SELECCIONADO FINAL: " . $site_choise);
            
            // Log adicional para debugging
            if ($cola_email_original && $cola_email_original == $queue_choise) {
                write_log("✓ USANDO COLA DEL EMAIL ORIGINAL EXITOSAMENTE");
            } elseif ($cola_email_original && $cola_email_original != $queue_choise) {
                write_log("⚠ COLA ORIGINAL NO DISPONIBLE PARA AGENTE - USANDO ALTERNATIVA");
            } else {
                write_log("ℹ NUEVO EMAIL - USANDO COLA POR DEFECTO");
            }
        }

        /*------------------------------------------------------------------------------------------*/
        // CREAR UN ID EMAIL UNICO PARA CORREO DE SALIDA
        $idemail = uniqid();
        /*-------------------------------------------------------------------------------------------*/
        write_log('IDEMAIL: '.$idemail);
 		write_log('TIPO EMAIL: '.$inb);
	
        if ($inb == 'inb' or $inb == 'reenvio')
		{
		    // OBTENER EL queue_stats_id CORRECTO PARA id_temp_attach
		    $texto_qstats = "SELECT * FROM sismareport.queue_stats WHERE info1 = '".$idemail_reenvio."' AND qevent='2' and qagent='".$idagente."' order by datetime desc limit 1";
		    write_log('OBTENIENDO queue_stats_id: ' . $texto_qstats);
		    $result_qstats = mysqli_query($link, $texto_qstats);
		    
		    if ($result_qstats === false) {
		        write_log("ERROR EN CONSULTA QUEUE_STATS: " . mysqli_error($link));
		        $id_temp_attach_real = null;
		    } else {
		        $qdata = mysqli_fetch_assoc($result_qstats);
		        $id_temp_attach_real = $qdata ? $qdata['queue_stats_id'] : null;
		        write_log('ID_TEMP_ATTACH_REAL: ' . ($id_temp_attach_real ?? 'NULL'));
		        mysqli_free_result($result_qstats);
		    }
		    
            mysqli_select_db($link,$db_report);
            write_log("DATABASE SELECCIONADA: " . $db_report);
            write_log("IDEMAIL_REENVIO: " . $idemail_reenvio);
            $texto = "SELECT ruta FROM sismareport.email_inbound_attach WHERE correo_id='".$idemail_reenvio."'";
            write_log($texto);
            $result = mysqli_query($link,$texto);
            
            if ($result === false) {
                write_log("ERROR EN CONSULTA EMAIL_ATTACH: " . mysqli_error($link));
                write_log("ERROR NUMBER: " . mysqli_errno($link));
                $attach_exits = 0;
            } else {
                $attach_exits = mysqli_num_rows($result);
                write_log("ATTACHMENTS ENCONTRADOS: " . $attach_exits);
                write_log("RESULT TYPE: " . gettype($result));
                write_log("IS MYSQLI_RESULT: " . ($result instanceof mysqli_result ? 'YES' : 'NO'));
            }

            if($attach_exits > 0 && $result !== false && ($result instanceof mysqli_result)) 
			{
                write_log("INICIANDO PROCESAMIENTO DE ATTACHMENTS - RESULT VALID: " . ($result !== false ? 'TRUE' : 'FALSE'));
                
                // Inicializar array de attachments
                $email_attach = array();
                
                // Verificar nuevamente que $result sea válido antes del while
                if (!($result instanceof mysqli_result)) {
                    write_log("ERROR: RESULT NO ES mysqli_result ANTES DEL WHILE - TIPO: " . gettype($result));
                } else {
                    write_log("RESULT ES mysqli_result VALIDO - PROCESANDO ATTACHMENTS");
                    
                    while ($fila = mysqli_fetch_array($result)) 
				{
                    $ruta = $fila["0"];
                    $rutacompleta = explode("/", $ruta);
                    $cant = count($rutacompleta);
                    $pos = strpos($rutacompleta[$cant - 1], '-');


					if ($inb == 'reenvio') 
					{
						$nombrearchivo = $rutacompleta[$cant - 1];
						$nombrearchivo_corto=$nombrearchivo;
						$pos2=strpos($nombrearchivo, $idemail_reenvio.'-');
						if ($pos2!==FALSE and $pos2=='0') {
							$pos3=strpos($nombrearchivo, '-');
							$nombrearchivo_corto = substr($nombrearchivo, $pos3 + 1);
						} 
						else 
						{
							$pos3=strpos($nombrearchivo, '-');
							if ($pos3!==FALSE) 
							{
								$nombrearchivo_corto = substr($nombrearchivo, $pos3 + 1);
							}
						}
					} 
					else 
					{
						$nombrearchivo = substr($rutacompleta[$cant - 1], $pos + 1);
						$nombrearchivo_corto=$nombrearchivo;
					}

                    write_log($ruta);
                    write_log($nombrearchivo);
                    write_log($nombrearchivo_corto);
                    $ext = pathinfo($nombrearchivo, PATHINFO_EXTENSION);
                    write_log($ext);
                    
                    // NO hacer INSERT al abrir formulario - solo preparar datos para mostrar
                    // Los attachments se insertarán en ajax_sendemail.php cuando se envíe realmente
                    write_log("LOG => ATTACHMENT PREPARADO PARA MOSTRAR (NO INSERTADO): " . $nombrearchivo_corto);
                    
                    /*
                     //editado para reenvio de archivos 
                    if ($inb == 'reenvio' || $inb == 'inb') {
                        // Para reenvíos y respuestas, insertamos temporalmente con el ID temporal
                        // Después en ajax_sendemail.php se actualizarán con los valores correctos
                        if (file_exists ($ruta) && (is_file($ruta))) {
                            $query = "INSERT INTO sismareport.email_answer_attach (id_email_answer,correoid_inb,ruta,nombre,tipo) 
                                    VALUES ('".$idemail."','".$idemail_reenvio."','".$ruta."','".$nombrearchivo_corto."','".$ext."')";
                        } else {
                            $query = "INSERT INTO sismareport.email_answer_attach (id_email_answer,correoid_inb,ruta,nombre,tipo) 
                                    VALUES ('".$idemail."','".$idemail_reenvio."','".addslashes($ruta)."','".addslashes($nombrearchivo_corto)."','".$ext."')";
                        }
                        $result_insert = mysqli_query($link, $query);
                        write_log("LOG => ADJUNTO INSERTADO TEMPORAL (" . ($inb == 'reenvio' ? 'REENVÍO' : 'RESPUESTA') . "): " . ($result_insert ? 'OK' : 'ERROR'));
                        write_log("LOG => QUERY TEMPORAL: " . $query);
                        write_log("LOG => SE ACTUALIZARÁ EN ajax_sendemail.php con id_email_answer real y correoid_inb del email_answer");
                    }

					write_log($query);
					*/

                    $email_attach[] = '<a href="file_download.php?id_file=' . urlencode($ruta) . '&nombre=' . urlencode($nombrearchivo_corto) . '" target="_blank"  style="color:#fff;">' . $nombrearchivo_corto . '</a>';
                }

                write_log(print_r($email_attach,1));
            }  // else - RESULT ES mysqli_result VALIDO
				
            }  //($attach_exits > 0) 
            if ($result !== false) {
                mysqli_free_result($result);
            }

        } //($inb == 'inb' or $inb == 'reenvio') 
		else if ($inb == 'out') 
		{			
            mysqli_select_db($link,$db_report);

            // Para correos nuevos, $idemail_reenvio puede estar vacío
            if (!empty($idemail_reenvio)) {
                $texto = "SELECT correoid_inb FROM sismareport.email_answer WHERE id = ".$idemail_reenvio;
                $result = mysqli_query($link,$texto);
                
                if ($result === false) {
                    write_log("ERROR EN CONSULTA EMAIL_ANSWER: " . mysqli_error($link));
                    $correoid_inb = null;
                } else {
                    $idinb = mysqli_fetch_assoc($result);
                    $correoid_inb = $idinb ? $idinb['correoid_inb'] : null;
                    mysqli_free_result($result);
                }
            } else {
                // Para correos completamente nuevos, no hay correoid_inb
                $correoid_inb = null;
                write_log("CORREO NUEVO - No hay idemail_reenvio, no se buscan attachments");
            }

            if ($correoid_inb) {
                $texto = "SELECT ruta FROM sismareport.email_answer_attach WHERE correoid_inb='".$correoid_inb."'";
                write_log($texto);
                $result_attach = mysqli_query($link,$texto);
                
                if ($result_attach === false) {
                    write_log("ERROR EN CONSULTA EMAIL_ANSWER_ATTACH: " . mysqli_error($link));
                    $attach_exits = 0;
                } else {
                    $attach_exits = mysqli_num_rows($result_attach);
                    
                    if($attach_exits > 0) 
                    {
                        // Inicializar array de attachments
                        $email_attach = array();
                        
                        while ($fila = mysqli_fetch_array($result_attach)) {
                            $ruta = $fila["0"];
                            $rutacompleta = explode("/", $ruta);
                            $cant = count($rutacompleta);
                            $pos = strpos($rutacompleta[$cant - 1], '-');
                            $nombrearchivo = substr($rutacompleta[$cant - 1], $pos + 1);

                            write_log($ruta);

                            write_log($nombrearchivo);
                            $ext = pathinfo($nombrearchivo, PATHINFO_EXTENSION);

                            write_log($ext);

                            // NO hacer INSERT al abrir formulario - solo preparar datos para mostrar
                            // Los attachments se insertarán en ajax_sendemail.php cuando se envíe realmente
                            write_log("LOG => ATTACHMENT PREPARADO PARA MOSTRAR (NO INSERTADO): " . $nombrearchivo);
                            
                            /*
                            // Para outbound (correos de salida), insertamos temporalmente
                            // Después en ajax_sendemail.php se actualizarán con los valores correctos
                            $query = "INSERT INTO sismareport.email_answer_attach (id_email_answer,correoid_inb,ruta,nombre,tipo) VALUES ('".$idemail."','".$correoid_inb."','".addslashes($ruta)."','".addslashes($nombrearchivo)."','".$ext."')";
                            mysqli_query($link,$query);
                            write_log("LOG => INSERT ATTACH OUTBOUND (temporal): " . $query);
                            write_log("LOG => SE ACTUALIZARÁ EN ajax_sendemail.php con id_email_answer real y correoid_inb del email_answer");

                            write_log($query);
                            */

                            $email_attach[] = '<a href="file_download.php?id_file=' . $ruta . '&nombre=' . $nombrearchivo . '" target="_blank"  style="color:#fff;">' . $nombrearchivo . '</a>';
                        }

                        write_log(print_r($email_attach,1));
                    }
                    
                    // Liberar inmediatamente después de usar
                    mysqli_free_result($result_attach);
                }
            } else {
                $attach_exits = 0;
            }

        }


        ?>
        <body>
            <!--<div class="loader"></div>-->
            <div class="container">
                <div class="col-xs-12">
                    <div class="row">
                        <div class="col-xs-12">
                            <form method="post" enctype="multipart/form-data" class="form-horizontal" id="formSendEmail">
                                <!-- Input Hidden  -->
								<br>
                                <input name="site" type="hidden" id="site" value="<?php echo $sitio;?>" />
                                <input name="idagente" type="hidden" id="idagente" value="<?php echo $idagente;?>" />
                                <input name="idemail" type="hidden" id="idemail" value="<?php echo $idemail;?>" />
								<input name="email_to" type="hidden" id="email_to" value="<?php echo $idemail;?>" />
                                <!-- Fin Input Hidden -->
                                 <div class="form-group">
                                     <label class="control-label col-sm-2 Estilo4" for="cola">Cola de Salida:</label>
                                     <div class="col-sm-7 pull-left" style="margin-top:6px;">
                                         <select class="Estilo4" id="sel_queue" >
                                                                <?php if (count($queues) > 1) 
																	  {
                                                                        foreach ($queues as $key => $value) 
																		{
																			// Preseleccionar la cola principal (determinada por la lógica anterior)
																			$selected = ($value['queue_name'] == $cola_principal['queue_name'] && $value['sitio'] == $cola_principal['sitio']) ? 'selected' : '';
											 					?>
                                                                        <option value="<?php echo $value['queue_name'];?>" <?php echo $selected; ?>><?php echo $value['queue_name']; ?></option>
                                                                <?php   }
																	  } 
											 						  else 
																	  {
											 					?>
                                                                        <option value="<?php echo $queues[0]['queue_name'];?>" selected><?php echo $queues[0]['queue_name']; ?></option>
                                                                <?php 
																	  }
											 					?>
                                                         </select>
                                     </div>
                                     <div class="col-sm-1"></div>
									 <div class="col-sm-2">
									 	<input type="button" class="Estilo3" name="enviar" id="btnSendEmail" value="&nbsp;Enviar&nbsp;">
									 </div>
                                 </div>								
                                 <div class="form-group">
                                     <label class="control-label col-sm-1 Estilo4" for="para">Para:</label>
                                     <div class="col-sm-10">
                                         <input type="text" value ="<?php echo $correo; ?>" class="form-control Estilo4" id="para" name="para" data-role="tagsinput"/>
                                         <div id="msg-error-para"></div>
                                     </div>
                                     <div class="col-sm-1"></div>
                                 </div>
                                 <div class="form-group">
                                     <label class="control-label col-sm-1 Estilo4" for="cc">Cc:</label>
                                     <div class="col-sm-10">
                                         <input type="text" class="form-control Estilo4" id="cc" name="cc" data-role="tagsinput" />
                                        <div id="msg-error-cc"></div>
                                    </div>
                                    <div class="col-sm-1"></div>
                                 </div>
                                <div class="form-group">
                            		<label class="control-label col-sm-1 Estilo4" for="cco">Cco:</label>
                            		<div class="col-sm-10">
                                		<input type="text" class="form-control  Estilo4" id="cco" name="cco" data-role="tagsinput" />
                                		<div id="msg-error-cco"></div>
                           	 		</div>
                            		<div class="col-sm-1"></div>
                        		</div>
                                <div class="form-group">
                                    <label class="control-label col-sm-1 Estilo4" for="asunto">Asunto:</label>
                                    <div class="col-sm-10">
                                		<input type="text" class="form-control Estilo4" id="asunto" name="asunto" />
                                		<div id="msg-error-subject"></div>
                            		</div>
                                </div>
								<br>
								<div class="form-group">
                                    <div class="col-sm-12">
                                		 <div class="fileUpload btn btn-default">
											 <span class="Estilo3">Adjuntar</span>
											 <input type="file" id="multiFiles" name="files[]" multiple="multiple" class="upload"/>
										 </div>
                            		</div>
                                </div>
                                <!--Archivos Adjuntos-->
                                <?php
                                if(isset($email_attach)){
                                    foreach($email_attach as $attach){
                                        echo ' <span class="label label-warning Estilo3"><i class="fa fa-paperclip"></i> '. $attach.'</span> ';
                                    }
                                }
                                ?>
                                <div class="form-group">
                                    <div class="col-xs-12">
                                        <div id="filesname"></div>
                                        <div id="preview_files"></div>
                                    </div>
                                </div>
                                <br>

			                    <div class="row">
                                    <div class="col-xs-12">
                                        <textarea id="tinymce" class="tiny" name="tinymce"><br><br></textarea>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div> <!-- End Main Container -->

            <div id="alertModal" class="modal fade" tabindex="-1" role="dialog">
            <div class="modal-dialog modal-sm" role="document">
                <div class="modal-content" style="border-radius:8px;">
                <div class="modal-header" style="background-color:#eb8218; color:#fff; border-bottom:none; padding: 8px 12px;">
                    <h4 class="modal-title" style="font-weight:bold;">Error al enviar correo

                                        <button type="button" class="close" data-dismiss="modal" aria-label="Cerrar" style="color:#fff; font-size:30px;">
                    <span aria-hidden="true">&times;</span>
                    </button>
                    </h4>

                </div>
                <div class="modal-body" id="alertModalBody" style="color:#eb8218; font-weight:bold;">
                    <!-- Aquí va el mensaje -->
                </div>

                <div class="modal-footer" style="border-top:none; text-align:center;">
                    <button type="button" class="btn btn-warning" data-dismiss="modal" style="background-color:#eb8218; color:#fff; font-weight:bold; border:none;">
                    Cerrar
                    </button>
                </div>
                </div>
            </div>
            </div>


			
			

            <script src="./js/jquery-3.3.1.min.js"></script>
            <script src="./js/bootstrap.min.js"></script>
            <script src="./js/typeahead.bundle.min.js"></script>
            <script src="./js/bootstrap-tagsinput.min.js"></script>
            <script>
                function mostrarModalAlerta(mensaje) {
                $('#alertModalBody').html('<i class="fa fa-exclamation-triangle"></i> ' + mensaje);
                $('#alertModal').modal('show');
}

            </script>
            <script>
                $(document).ready(function() {
					//alert ('inicio');
					attach_inicial();

                    $('.loader').fadeOut('slow');

                    var input =  $('#para');
                    input.change ( function () {
                        $ ( " .bootstrap-tagsinput input " ) [ 0 ]. value  =  ' ' ;
                    });
                    
                    // Función para validar formato de email
                    function validarEmail(email) {
                        // Expresión regular para validar emails
                        var regex = /^[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/;
                        return regex.test(email);
                    }
                    
                    // Función para validar múltiples emails separados por comas o puntos y comas
                    function validarMultiplesEmails(emails) {
                        if (!emails || emails.trim() === '') {
                            return { valido: true, mensaje: '' };
                        }
                        
                        // Dividir por comas o puntos y comas y limpiar espacios
                        var listaEmails = emails.split(/[,;]/).map(function(email) {
                            return email.trim();
                        }).filter(function(email) {
                            return email !== '';
                        });
                        
                        var emailsInvalidos = [];
                        
                        for (var i = 0; i < listaEmails.length; i++) {
                            if (!validarEmail(listaEmails[i])) {
                                emailsInvalidos.push(listaEmails[i]);
                            }
                        }
                        
                        if (emailsInvalidos.length > 0) {
                            return {
                                valido: false,
                                mensaje: 'Emails inválidos: ' + emailsInvalidos.join(', ')
                            };
                        }
                        
                        return { valido: true, mensaje: '' };
                    }
                    
                    // Función para validación en tiempo real mientras escribe
                    function validarEmailTiempoReal(texto, contenedorId) {
                        debugLog('Validando email tiempo real:', texto, 'Contenedor:', contenedorId);
                        
                        if (!texto || texto.trim() === '') {
                            $('#' + contenedorId).empty();
                            return;
                        }
                        
                        // Si es un solo email (mientras escribe)
                        var esEmailUnico = !texto.includes(',') && !texto.includes(';');
                        
                        if (esEmailUnico) {
                            // Validación en tiempo real de un solo email
                            var esValido = validarEmail(texto.trim());
                            debugLog('Email único - Es válido:', esValido);
                            
                            if (esValido) {
                                $('#' + contenedorId).html('<small style="color: #28a745; font-weight: bold;">✓ Correo válido</small>');
                                // Limpiar después de 1.5 segundos
                                setTimeout(function() {
                                    $('#' + contenedorId).fadeOut(300, function() {
                                        $(this).empty().show();
                                    });
                                }, 1500);
                            } else {
                                $('#' + contenedorId).html('<small style="color: #dc3545; font-weight: bold;">⚠ Correo inválido</small>');
                            }
                        } else {
                            // Múltiples emails - usar validación completa
                            var listaEmails = texto.split(/[,;]/).map(function(email) {
                                return email.trim();
                            }).filter(function(email) {
                                return email !== '';
                            });
                            
                            debugLog('Múltiples emails:', listaEmails);
                            
                            var hayValidos = false;
                            var hayInvalidos = false;
                            
                            for (var i = 0; i < listaEmails.length; i++) {
                                if (validarEmail(listaEmails[i])) {
                                    hayValidos = true;
                                } else {
                                    hayInvalidos = true;
                                }
                            }
                            
                            if (hayInvalidos) {
                                $('#' + contenedorId).html('<small style="color: #dc3545; font-weight: bold;">⚠ Algunos correos son inválidos</small>');
                            } else if (hayValidos) {
                                $('#' + contenedorId).html('<small style="color: #28a745; font-weight: bold;">✓ Todos los correos son válidos</small>');
                                // Limpiar después de 1.5 segundos
                                setTimeout(function() {
                                    $('#' + contenedorId).fadeOut(300, function() {
                                        $(this).empty().show();
                                    });
                                }, 1500);
                            }
                        }
                    }
                    
                    // Definir funciones auxiliares antes de tinymce.init
                    function formatearFechaEmail(fechaStr) {
                        if (!fechaStr) return '';
                        
                        try {
                            // Intentar parsear la fecha
                            var fecha = new Date(fechaStr);
                            
                            // Si no es válida, intentar otros formatos
                            if (isNaN(fecha.getTime())) {
                                // Formato típico: "2025-01-13 14:30:25"
                                fechaStr = fechaStr.replace(' ', 'T');
                                fecha = new Date(fechaStr);
                            }
                            
                            if (isNaN(fecha.getTime())) {
                                return fechaStr; // Devolver original si no se puede parsear
                            }
                            
                            // Formatear como "lunes, 13 de enero de 2025 a las 14:30"
                            var opciones = { 
                                weekday: 'long', 
                                year: 'numeric', 
                                month: 'long', 
                                day: 'numeric',
                                hour: '2-digit',
                                minute: '2-digit'
                            };
                            
                            return fecha.toLocaleDateString('es-ES', opciones);
                        } catch (e) {
                            console.error('Error formateando fecha:', e);
                            return fechaStr;
                        }
                    }
                    
                    function limpiarHtmlEmail(html) {
                        if (!html) return '';
                        
                        // Preservar imágenes data: y src normales
                        // Asegurar que las imágenes se muestren correctamente
                        html = html.replace(/<img([^>]*?)src=["']([^"']*?)["']([^>]*?)>/gi, function(match, before, src, after) {
                            // Preservar imágenes data: y URLs normales
                            if (src.startsWith('data:') || src.startsWith('http') || src.startsWith('https')) {
                                return '<img' + before + 'src="' + src + '"' + after + ' style="max-width: 100%; height: auto;">';
                            }
                            return match;
                        });
                        
                        // Preservar estilos importantes para emails
                        html = html.replace(/<table([^>]*?)>/gi, '<table$1 style="border-collapse: collapse; width: 100%;">');
                        
                        // Limpiar scripts por seguridad pero preservar contenido
                        html = html.replace(/<script[^>]*>.*?<\/script>/gi, '');
                        
                        // Preservar saltos de línea importantes
                        html = html.replace(/\n/g, '<br>');
                        
                        return html;
                    }
                    
                    tinymce.init({
                            selector: '#tinymce',
<?php 
	if (isset($tinymce['powerpaste']) and $tinymce['powerpaste']==1) {
        echo 'plugins: ["advlist nonbreaking autolink autoresize lists charmap preview searchreplace code fullscreen insertdatetime powerpaste textcolor colorpicker table uploadimage"],';
	} else {
        echo 'plugins: ["advlist nonbreaking autolink autoresize lists charmap preview searchreplace code fullscreen insertdatetime textcolor colorpicker table uploadimage"],';
	}
?>
                            toolbar: '  undo redo  styleselect uploadimage | bold italic underline | fontselect  fontsizeselect | forecolor backcolor | alignleft aligncenter alignright alignjustify link image | numlist bullist outdent indent  | table |  searchreplace|   fullscreen ',
                                init_instance_callback: function (editor) {
									debugLog('=== INICIO CONFIGURACIÓN EDITOR ===');
                                    var idemail = '<?php echo $idemail_reenvio;?>';
									debugLog('IDEMAIL:', idemail);
                                    var inb = '<?php echo $_GET['inb']; ?>';
									debugLog('INB:', inb);
                                    var firma = '<?php echo $firma_decode; ?>';
									debugLog('FIRMA LENGTH:', firma.length);
                                    var firma_decode = atob(firma);
									debugLog('FIRMA DECODED LENGTH:', firma_decode.length);
									//alert (idemail);
                                    if ( (idemail) && (inb != 'out') ) {
										debugLog('=== CARGANDO EMAIL ORIGINAL ===');
										debugLog('Llamando a retornaCuerpoCorreo...');
                                        var cuerpo_encode = retornaCuerpoCorreo(idemail, inb);
										debugLog('CUERPO ENCODE RESULTADO:', cuerpo_encode);
										
										debugLog('Llamando a retornaSubjectCorreo...');
                                        var subject_correo = retornaSubjectCorreo(idemail, inb);
										debugLog('SUBJECT RESULTADO:', subject_correo);
										
                                        var fecha_correo = retornaFechaCorreo(idemail, inb);
										debugLog('FECHA RESULTADO:', fecha_correo);
                                        var from_correo = retornaFromCorreo(idemail, inb);
										debugLog('FROM RESULTADO:', from_correo);
                                        var to_correo = retornaToCorreo(idemail, inb);
										debugLog('TO RESULTADO:', to_correo);
                                        
										// Verificar que tengamos datos mínimos
										if (!cuerpo_encode || !subject_correo) {
											console.error('ERROR: No se pudieron cargar los datos del email');
											debugLog('Valores nulos - cuerpo_encode:', cuerpo_encode, 'subject_correo:', subject_correo);
											editor.setContent('<p>Error: No se pudo cargar el contenido del email original.</p>');
											return;
										}
                                        
                                        //var cuerpo = atob(cuerpo_encode);
										// Mejor decodificación para preservar HTML y caracteres especiales
										var cuerpo = '';
										try {
											if (cuerpo_encode) {
												// Detectar si el contenido ya está decodificado (contiene HTML)
												if (cuerpo_encode.includes('<html') || cuerpo_encode.includes('<div') || cuerpo_encode.includes('<p>') || cuerpo_encode.includes('<br')) {
													debugLog('Contenido ya decodificado, usando directamente');
													cuerpo = cuerpo_encode;
												} else {
													debugLog('Contenido en Base64, aplicando atob()');
													cuerpo = decodeURIComponent(escape(window.atob(cuerpo_encode)));
												}
											}
                                        } catch (e) {
											console.error('Error decodificando contenido:', e);
											debugLog('Intentando usar contenido sin decodificar...');
											// Intentar usar el contenido sin decodificación como fallback
											cuerpo = cuerpo_encode || 'Error al cargar contenido del email';
										}
										
										// Limpiar y mejorar el HTML del cuerpo
										cuerpo = limpiarHtmlEmail(cuerpo);                                        // Determinar si es respuesta o reenvío basado en parámetros URL
                                        var urlParams = new URLSearchParams(window.location.search);
                                        var action = urlParams.get('action');
                                        var isReply = action === 'reply';
                                        var isForward = action === 'forward';
                                        
                                        var contenidoFinal = "";
                                        
                                        if (isReply) {
                                            // FORMATO RESPUESTA como Gmail
                                            $("#asunto").val("Re: " + subject_correo);
                                            
                                            // Llenar el campo "para" con el remitente original (con timeout para asegurar que tagsinput esté inicializado)
                                            setTimeout(function() {
                                                try {
                                                    $("#para").tagsinput('add', from_correo);
                                                } catch (e) {
                                                    // Si tagsinput no está listo, llenar directamente
                                                    $("#para").val(from_correo);
                                                }
                                            }, 100);
                                            
                                            // Formatear fecha más legible
                                            var fechaFormateada = formatearFechaEmail(fecha_correo);
                                            
                                            contenidoFinal = "<br><br><p>" + firma_decode + "</p><br><br>" +
                                                "<div style='margin-top: 20px; padding-top: 10px;'>" +
                                                "<div style='color: #666; font-size: 12px; margin-bottom: 10px;'>" +
                                                "En " + fechaFormateada + ", " + from_correo + " escribió:" +
                                                "</div>" +
                                                "<blockquote style='margin: 0 0 0 0.8ex; border-left: 1px #ccc solid; padding-left: 1ex;'>" +
                                                "<div style='color: #000;'>" +
                                                "<div><strong>De:</strong> " + from_correo + "</div>" +
                                                "<div><strong>Fecha:</strong> " + fechaFormateada + "</div>" +
                                                "<div><strong>Asunto:</strong> " + subject_correo + "</div>" +
                                                "<div><strong>Para:</strong> " + to_correo + "</div>" +
                                                "<br>" + cuerpo +
                                                "</div>" +
                                                "</blockquote>" +
                                                "</div>";
                                        } else if (isForward) {
                                            // FORMATO REENVÍO con cascada completa
                                            $("#asunto").val("Fwd: " + subject_correo);
                                            
                                            debugLog('=== OBTENIENDO CASCADA COMPLETA ===');
                                            var cascada = retornaCascadaCorreo(idemail, inb);
                                            debugLog('Cascada obtenida:', cascada);
                                            
                                            var contenidoCascada = "";
                                            
                                            if (cascada && cascada.length > 0) {
                                                // Construir cascada completa
                                                contenidoCascada = "<div style='margin-top: 20px;'>" +
                                                    "<div style='color: #666; font-weight: bold; font-size: 13px; margin-bottom: 10px;'>" +
                                                    "---------- Mensaje reenviado ----------" +
                                                    "</div>";
                                                
                                                cascada.forEach(function(mensaje, index) {
                                                    if (index > 0) {
                                                        contenidoCascada += "<hr style='margin: 15px 0; border: 1px solid #ddd;'>";
                                                    }
                                                    
                                                    // Decodificar cuerpo si es necesario
                                                    var cuerpoMensaje = '';
                                                    try {
                                                        if (mensaje.body) {
                                                            // Detectar si el contenido ya está decodificado
                                                            if (mensaje.body.includes('<html') || mensaje.body.includes('<div') || mensaje.body.includes('<p>') || mensaje.body.includes('<br')) {
                                                                debugLog('Cuerpo del mensaje ya decodificado');
                                                                cuerpoMensaje = mensaje.body;
                                                            } else {
                                                                debugLog('Decodificando cuerpo del mensaje desde Base64');
                                                                cuerpoMensaje = decodeURIComponent(escape(window.atob(mensaje.body)));
                                                            }
                                                        }
                                                    } catch (e) {
                                                        cuerpoMensaje = mensaje.body || '';
                                                    }
                                                    
                                                    // Limpiar HTML del cuerpo
                                                    cuerpoMensaje = limpiarHtmlEmail(cuerpoMensaje);
                                                    
                                                    contenidoCascada += 
                                                        "<div style='margin-bottom: 15px;'>" +
                                                        "<div style='color: #000; font-size: 12px; margin-bottom: 8px;'>" +
                                                        "<strong>De:</strong> " + (mensaje.from || 'Desconocido') + "<br>" +
                                                        "<strong>Fecha:</strong> " + (mensaje.fecha_formatted || formatearFechaEmail(mensaje.fecha)) + "<br>" +
                                                        "<strong>Asunto:</strong> " + (mensaje.subject || 'Sin asunto') + "<br>" +
                                                        "<strong>Para:</strong> " + (mensaje.to || '') + 
                                                        "</div>" +
                                                        "<div style='margin-top: 8px;'>" + cuerpoMensaje + "</div>" +
                                                        "</div>";
                                                });
                                                
                                                contenidoCascada += "</div>";
                                            } else {
                                                // Fallback al formato anterior si no hay cascada
                                                var fechaFormateada = formatearFechaEmail(fecha_correo);
                                                contenidoCascada = "<div style='margin-top: 20px;'>" +
                                                    "<div style='color: #666; font-weight: bold; font-size: 13px; margin-bottom: 10px;'>" +
                                                    "---------- Mensaje reenviado ----------" +
                                                    "</div>" +
                                                    "<div style='color: #000;'>" +
                                                    "<div><strong>De:</strong> " + from_correo + "</div>" +
                                                    "<div><strong>Fecha:</strong> " + fechaFormateada + "</div>" +
                                                    "<div><strong>Asunto:</strong> " + subject_correo + "</div>" +
                                                    "<div><strong>Para:</strong> " + to_correo + "</div>" +
                                                    "<br>" + cuerpo +
                                                    "</div>" +
                                                    "</div>";
                                            }
                                            
                                            contenidoFinal = "<br><br><p>" + firma_decode + "</p><br><br>" + contenidoCascada;
                                        } else {
                                            // FORMATO LEGACY (mantener compatibilidad)
                                            $("#asunto").val(subject_correo);
                                            contenidoFinal = "<br><br><p>" + firma_decode + "</p> <br><br><hr><b>De:</b> "+ from_correo +"<br> <b>Enviado el:</b> </br>"+fecha_correo +"<br><b>Para:</b> "+to_correo+"<br><b> Asunto:</b> " + subject_correo +"<br><br>"+ cuerpo;
                                        }
                                        
                                        editor.setContent(contenidoFinal);
                                    } else {
										//alert (firma_decode);
                                        if (firma_decode) {
											//alert ('firma decode');
                                            tinyMCE.activeEditor.setContent('<br><br><p>' + firma_decode + '</p> <br><br>');
                                        }else {
											//alert ('firma NO decode');
                                            tinyMCE.activeEditor.setContent('');
                                        }
                                    }
                                },
                                language: 'es',
                                table_appearance_options: true,
                                forced_root_block: false,
                                force_br_newlines: true,
                                force_p_newlines: false,
                                paste_data_images: true,
                                images_upload_handler: function (blobInfo, success, failure) {
                                    success("data:" + blobInfo.blob().type + ";base64," + blobInfo.base64());
                                },
                                valid_elements: '*[*]',
                                extended_valid_elements: 'img[*],div[*],span[*],table[*],tr[*],td[*],th[*],blockquote[*]',
                                fullpage_default_encoding: "UTF-8",
                                images_dataimg_filter: function (img) {
                                    return true; // Permitir todas las imágenes
                                },
                                paste_retain_style_properties: "all",
                                paste_merge_formats: true,
                                automatic_uploads: false,
                                convert_urls: false, // No convertir URLs de imágenes
                                apply_source_formatting: false,                //added option
                                verify_html: false,
                                autoresize_min_height: 160,
                                autoresize_max_height: 160,
                                insertdatetime_formats: ["%d-%m-%Y", "%I:%M:%S %p"],
                                nonbreaking_force_tab: true,
                                imageupload_url: '/var/www/html/agent/tinymce/plugins/imageupload/',
                                paste_enable_default_filters: false,
                                browser_spellcheck: true,
                                branding: false,
                                font_formats: 'Andale Mono=andale mono,times;Arial=arial,helvetica,sans-serif;Arial Black=arial black,avant garde;Book Antiqua=book antiqua,palatino;Comic Sans MS=comic sans ms,sans-serif;Courier New=courier new,courier;Georgia=georgia,palatino;Helvetica=helvetica;Impact=impact,chicago;Symbol=symbol;Tahoma=tahoma,arial,helvetica,sans-serif;Terminal=terminal,monaco;Times New Roman=times new roman,times;Trebuchet MS=trebuchet ms,geneva;Verdana=verdana',
                                fontsize_formats: '8pt 10pt 12pt 14pt 18pt 24pt 36pt',
                                style_formats: [{
                                    title: 'Image Left',
                                    selector: 'img',
                                    styles: {
                                        'float': 'left',
                                        'margin': '0 10px 0 10px'
                                    }
                                },
                                {
                                    title: 'Image Right',
                                    selector: 'img',
                                    styles: {
                                        'float': 'right',
                                        'margin': '0 0 10px 10px'
                                    }
                                }],
                                style_formats_merge: true,
                                menubar: false,
                                statusbar: true
                            });

                            input_tags_1();

							var queue_email = $('#sel_queue option:selected').text();
								$.ajax({
                                    url: 'ajax_email_outbound.php',
                                    data: {'queue_email': queue_email},
                                    type: 'post',
                                    success: function (response) {
                                        $('#email_to').val(response);
                                    }
                                });
					
					
                            //Enviar Email
                            $('#btnSendEmail').click(function()
							{
                                // Limpiar mensajes de error previos
                                $("#para").css("border-color", "");
                                $('#msg-error-para').empty();
                                $("#cc").css("border-color", "");
                                $('#msg-error-cc').empty();
                                $("#cco").css("border-color", "");
                                $('#msg-error-cco').empty();
                                
                                // Obtener valores de los campos
                                var para = $('#para').val();
                                var cc = $('#cc').val();
                                var cco = $('#cco').val();
                                
                                // Validar campo Para (obligatorio)
                                if (!para || para.trim() === '') {
                                    $("#para").css("border-color", "#eb8218");
                                    $('#msg-error-para').html('<small style="color:#eb8218;">*El campo Para es obligatorio</small>');
                                    return false;
                                }
                                
                                // Validar emails en campo Para
                                var validacionPara = validarMultiplesEmails(para);
                                if (!validacionPara.valido) {
                                  //  $("#para").css("border-color", "#eb8218");
                                    //$('#msg-error-para').html('<small style="color:#eb8218;">*' + validacionPara.mensaje + '</small>');
                                   // return false;
                                   mostrarModalAlerta(validacionPara.mensaje);
                                }
                                
                                // Validar emails en campo Cc (si no está vacío)
                                if (cc && cc.trim() !== '') {
                                    var validacionCc = validarMultiplesEmails(cc);
                                    if (!validacionCc.valido) {
                                        // $("#cc").css("border-color", "#eb8218");
                                        // $('#msg-error-cc').html('<small style="color:#eb8218;">*' + validacionCc.mensaje + '</small>');
                                        // return false;
                                        mostrarModalAlerta(validacionCc.mensaje);
                                    }
                                }
                                
                                // Validar emails en campo Cco (si no está vacío)
                                if (cco && cco.trim() !== '') {
                                    var validacionCco = validarMultiplesEmails(cco);
                                    if (!validacionCco.valido) {
                                        // $("#cco").css("border-color", "#eb8218");
                                        // $('#msg-error-cco').html('<small style="color:#eb8218;">*' + validacionCco.mensaje + '</small>');
                                        // return false;
                                        mostrarModalAlerta(validacionCco.mensaje);
                                    }
                                }

                                //$('.loader').fadeIn('slow');
                                var qname = $('#sel_queue option:selected').text();
                                var body = tinyMCE.activeEditor.getContent();
                                var send_type = '<?php echo $_GET['inb']; ?>';

                                var site = $('#site').val();
                                var idagente = $('#idagente').val();
                                var idemail = $('#idemail').val();
								var idemail_reenvio = <?php echo $idemail_reenvio;?>;							
								var queue_email =$('#email_to').val();	
                                var numnegocio = '0'; //$('#numnegocio').val();
                                var codcliente = '0'; //$('#codcliente').val();
                                var asunto = $('#asunto').val();
                                var id_temp_attach = '<?php echo $idemail; ?>'; // ID temporal usado para adjuntos
								   
                                $.ajax({
                                    url: './ajax/ajax_sendemail.php',
                                    type: 'POST',
                                    dataType: 'json',
                                    data: {
                                        'queue': qname,
                                        'body': body,
                                        'site': site,
                                        'idagente': idagente,
                                        'idemail': idemail,
										'idemail_reenvio': idemail_reenvio,
                                        'id_temp_attach': id_temp_attach,
                                        'email_to': queue_email,
                                        'numnegocio': numnegocio,
                                        'para': para,
                                        'cc': cc,
                                        'cco': cco,
                                        'asunto': asunto,
                                        'codcliente': codcliente,
                                        'site': site,
                                        'send_type': send_type
                                    },
                                    beforeSend: function () {

                                       // $(".loader").fadeIn("slow");
                                    },
                                    success: function (data) {


                                        if (data.success == 'ok') {

                                            // $("#codcliente").css("border-color", "");
                                            // $('#msg-error-codcliente').empty();

                                            $("#cc").css("border-color", "");
                                            $('#msg-error-cc').empty();

                                            $("#cco").css("border-color", "");
                                            $('#msg-error-cco').empty();

                                            $("#asunto").css("border-color", "");
                                            $('#msg-error-subject').empty();

                            // Notificar en ventana padre si existe
                            if (window.opener && window.opener.showSuccessToast) {
                                var urlParams = new URLSearchParams(window.location.search);
                                var action = urlParams.get('action');
                                var tipoAccion = action === 'reply' ? 'respuesta' : action === 'forward' ? 'reenvío' : 'nuevo';
                                window.opener.showSuccessToast('Correo electrónico (' + tipoAccion + ') enviado exitosamente.');
                            }                                            window.close();
                                        } else if (data.error) {

                                            debugLog(error);
                                            // Notificar error en ventana padre si existe
                                            if (window.opener && window.opener.showErrorToast) {
                                                window.opener.showErrorToast('Error al enviar correo electrónico.');
                                            }

                                        } else {

                                            $.each(data, function (index, value) {

                                                // if (value.codcliente) {
                                                //     $("#codcliente").css("border-color", "#eb8218");
                                                //     $('#msg-error-codcliente').html('<small style="color:#eb8218;">' + value.codcliente + '</small>');

                                                // } else {
                                                //     $("#codcliente").css("border-color", "");
                                                //     $('#msg-error-codcliente').empty();
                                                // }


                                                if (value.validatepara) {
                                                    $("#para").css("border-color", "#eb8218");
                                                    $('#msg-error-para').html('<small style="color:#eb8218;">*' + value.validatepara + '</small>');
                                                } else {
                                                    $("#para").css("border-color", "");
                                                    $('#msg-error-para').empty();
                                                }

                                                if (value.validatecc) {
                                                    $("#cc").css("border-color", "#eb8218");
                                                    $('#msg-error-cc').html('<small style="color:#eb8218;">*' + value.validatecc + '</small>');
                                                } else {
                                                    $("#cc").css("border-color", "");
                                                    $('#msg-error-cc').empty();
                                                }

                                                if (value.validatecco) {
                                                    $("#cco").css("border-color", "#eb8218");
                                                    $('#msg-error-cco').html('<small style="color:#eb8218;">*' + value.validatecco + '</small>');
                                                } else {

                                                    $("#cco").css("border-color", "");
                                                    $('#msg-error-cco').empty();
                                                }

                                                if (value.validasubject) {
                                                    $("#asunto").css("border-color", "#eb8218");
                                                    $('#msg-error-subject').html('<small style="color:#eb8218;">*' + value.validasubject + '</small>');
                                                } else {

                                                    $("#asunto").css("border-color", "");
                                                    $('#msg-error-subject').empty();
                                                }

                                                if (value.savemail) {

                                                }
                                            });
                                        }
                                    },
                                    error: function (data2, textStatus, errorThrown) {
                                        debugLog('message=:' + data2 + ', text status=:' + textStatus + ', error thrown:=' + errorThrown);
                                        // Notificar error en ventana padre si existe
                                        if (window.opener && window.opener.showErrorToast) {
                                            window.opener.showErrorToast('Error de conexión al enviar correo electrónico.');
                                        }
                                    },
                                    complete: function () {
                                       // $(".loader").fadeOut("slow");
                                    }
                                });
                            });

                            $('#multiFiles').change( function () {

                                var idemail = '<?php echo $idemail; ?>';
                                var len = document.getElementById('multiFiles').files;

                                var size_files = 0;
                                var data_files = new FormData();

                                for (var x = 0; x < len.length; x++) {
                                    data_files.append("files[]", document.getElementById('multiFiles').files[x]);
                                    size_files += document.getElementById('multiFiles').files[x].size;
                                }

                                data_files.append('idemail', idemail);


                                if (size_files < 20480 * 1024) {

                                    $.ajax({
                                        url: 'uploadfile_new.php',
                                        cache: false,
                                        contentType: false,
                                        processData: false,
                                        dataType: 'JSON',
                                        data: data_files,
                                        type: 'post',
                                        beforeSend: function () {
                                            $('#preview_files').append('<i class="fa fa-spinner fa-pulse fa-fw fa-2x"></i><span class="sr-only">Cargando...</span>');
                                            $("#multiFiles").prop('disabled', true);
                                            $(".fileUpload").prop('disabled', true);

                                        },
                                        success: function (response) {

                                            if (response.max_size) {
                                                $('#preview_files').empty();
                                                $('#preview_files').append('<div class="alert alert-danger alert-dismissible fade in"><a href="#" class="close" data-dismiss="alert" aria-label="close">&times;</a><strong>Mensaje: </strong> Cantidad de archivos adjuntos supera el máximo permitido (40 Max).</div>');
                                                $("#multiFiles").prop('disabled', false);
                                                $(".fileUpload").prop('disabled', false);

                                            } else if (response.denied_file) {

                                                $('#preview_files').empty();
                                                $('#preview_files').append('<div class="alert alert-danger alert-dismissible fade in "><a href="#" class="close" data-dismiss="alert" aria-label="close">&times;</a><strong>Mensaje: </strong>' + response.denied_file + ' </div>');
                                                $("#multiFiles").prop('disabled', false);
                                                $(".fileUpload").prop('disabled', false);

                                            } else if (response.empty) {

                                                $('#preview_files').empty();
                                                $("#multiFiles").prop('disabled', -false);
                                                $(".fileUpload").prop('disabled', false);
                                            } else {

                                                $('#preview_files').empty();
                                                $('#filesname').empty();
                                                $("#multiFiles").prop('disabled', false);
                                                $(".fileUpload").prop('disabled', false);

                                                // Notificar archivos adjuntados exitosamente
                                                if (window.opener && window.opener.showSuccessToast) {
                                                    window.opener.showSuccessToast('Archivo(s) adjuntado(s) exitosamente.');
                                                }

                                                $.each(response, function (index, value) {
                                                    $('#filesname').append(' <span id="att'+value.id+'" class="label label-warning"><i class="fa fa-paperclip" aria-hidden="true"></i><a href="file_download.php?id_file=' +encodeURIComponent(value.ruta)+ '&nombre=' +encodeURIComponent(value.nombre)+ '" target="_blank" style="color: #fff;">  ' + value.nombre + ' </a><a onclick="delete_attach(' + value.id + ',event); return false;" href="#" class="remove"><i class="fa fa-times" aria-hidden="true"></i></a></span> ');
                                                });

                                            }

                                        },
                                        error: function (data2, textStatus, errorThrown) {
                                            debugLog('message=:' + data2 + ', text status=:' + textStatus + ', error thrown:=' + errorThrown);
                                            // Notificar error al adjuntar archivo
                                            if (window.opener && window.opener.showErrorToast) {
                                                window.opener.showErrorToast('Error al adjuntar archivo.');
                                            }
                                        }

                                    });
                                }else{

                                    $('#preview_files').append('<div class="alert alert-danger alert-dismissible fade in"><a href="#" class="close" data-dismiss="alert" aria-label="close">&times;</a><strong>Mensaje: </strong> Se supero el tamaño maximo permitido (20MB).</div>');
                                    
                                    // Notificar error de tamaño
                                    if (window.opener && window.opener.showWarningToast) {
                                        window.opener.showWarningToast('Se superó el tamaño máximo permitido (20MB) para adjuntos.');
                                    }

                                }

                            });

                             $(".select_email").change(function () {
                                var queue_email = $('select[id=sel_queue]').val();
                                $.ajax({
                                    url: 'ajax_email_outbound.php',
                                    data: {'queue_email': queue_email},
                                    type: 'post',
                                    success: function (response) {
                                        $('#email_to').val(response);
                                    }
                                });
                             });

                            $("#sel_queue").change(function () {
                                var site = '<?php echo $sitio; ?>';
                                var idemail = '<?php echo $idemail_reenvio; ?>';
                                var inb = '<?php echo $_GET['inb'] ?>';

                                if (idemail) {
                                    var cuerpo_encode = retornaCuerpoCorreo(idemail, inb);
                                    var fecha_correo = retornaFechaCorreo(idemail, inb);
                                    var from_correo = retornaFromCorreo(idemail, inb);
                                    var subject_correo = retornaSubjectCorreo(idemail, inb);
                                    var to_correo = retornaToCorreo(idemail, inb);
                                    $('#asunto').val(subject_correo);
                                    var cuerpo = atob(cuerpo_encode);
                                    var msj = "<hr><b>De:</b> "+ from_correo +"<br> <b>Enviado el: </b> </br>"+fecha_correo +"<br><b>Para: </b> "+to_correo+"<br> <b>Asunto: </b> " + subject_correo +"<br><br>"+ cuerpo ;
                                } else {

                                    var msj = '';
                                }

                                var queue_name = $('select[id=sel_queue]').val();
                                    $.ajax({
                                        url: 'ajax_select_signature.php',
                                        data: {'queue_name': queue_name, 'site': site},
                                        type: 'post',
                                        success: function (response) {
                                            tinyMCE.activeEditor.setContent('<br><br><p>' + response + '</p> <br><br>' + msj);

                                        }
                                    });

                            });

                            // Validación en tiempo real mientras escribe - compatible con Bootstrap Tags Input
                            // Esperar a que se inicialicen los tagsinput
                            setTimeout(function() {
                                debugLog('Configurando validación para campos con tagsinput');
                                
                                // Eventos simples y directos para cada campo
                                $('#para').on('keyup input itemAdded itemRemoved', function() {
                                    var texto = $(this).val() || $(this).tagsinput('items').join(',');
                                    debugLog('Para - Texto:', texto);
                                    validarEmailTiempoReal(texto, 'msg-error-para');
                                });
                                
                                $('#cc').on('keyup input itemAdded itemRemoved', function() {
                                    var texto = $(this).val() || $(this).tagsinput('items').join(',');
                                    debugLog('CC - Texto:', texto);
                                    validarEmailTiempoReal(texto, 'msg-error-cc');
                                });
                                
                                $('#cco').on('keyup input itemAdded itemRemoved', function() {
                                    var texto = $(this).val() || $(this).tagsinput('items').join(',');
                                    debugLog('CCO - Texto:', texto);
                                    validarEmailTiempoReal(texto, 'msg-error-cco');
                                });
                                
                                // Para validación en tiempo real mientras escribe en Bootstrap Tags Input
                                $(document).on('keyup input', '.bootstrap-tagsinput input[type="text"]', function() {
                                    var $this = $(this);
                                    var $tagsinput = $this.closest('.bootstrap-tagsinput');
                                    var $originalField = $tagsinput.prev('input[data-role="tagsinput"]');
                                    
                                    if ($originalField.length > 0) {
                                        var fieldId = $originalField.attr('id');
                                        var currentText = $this.val();
                                        
                                        debugLog('Escribiendo en', fieldId, ':', currentText);
                                        
                                        if (currentText && currentText.trim()) {
                                            validarEmailTiempoReal(currentText, 'msg-error-' + fieldId);
                                        } else {
                                            $('#msg-error-' + fieldId).empty();
                                        }
                                    }
                                });
                                
                            }, 1000); // Esperar 1 segundo para que se inicialicen los tagsinput

                            // Desactivar selector de cola para responder y reenviar
                            var urlParams = new URLSearchParams(window.location.search);
                            var action = urlParams.get('action');
                            
                            if (action === 'reply' || action === 'forward') {
                                debugLog('Desactivando selector de cola para acción:', action);
                                
                                // Desactivar el select (ya está preseleccionada la cola correcta)
                                $('#sel_queue').prop('disabled', true);
                                
                                // Agregar estilo visual para indicar que está desactivado
                                $('#sel_queue').css({
                                    'background-color': '#f5f5f5',
                                    'color': '#666',
                                    'cursor': 'not-allowed'
                                });
                                
                                // Agregar texto explicativo con información de la cola
                                var colaSeleccionada = $('#sel_queue option:selected').text();
                                var tipoAccion = action === 'reply' ? 'respuesta' : 'reenvío';
                                $('#sel_queue').parent().append('<small style="color: #666; display: block; margin-top: 5px;">Cola "' + colaSeleccionada + '" seleccionada automáticamente para ' + tipoAccion + ' del email original</small>');
                            }

                });
            </script>
            <script type="text/javascript">

        function attach_inicial(){
			
            var idemail = '<?php echo $idemail; ?>';
            var id_temp_attach = '<?php echo isset($id_temp_attach_real) ? $id_temp_attach_real : $idemail; ?>';
            var data_files = new FormData();

            var navegador = window.URL || window.webkitUrl;
			data_files.append('idemail',idemail);
			data_files.append('id_temp_attach',id_temp_attach);
			$.ajax({
				url: './ajax/ajax_email_inb_resp_attach.php',
				cache: false,
				contentType: false,
				processData: false,
				dataType:'JSON',
				data: data_files,
				type: 'post',
				beforeSend: function(){
					$('#preview_files').append('<i class="fa fa-spinner fa-pulse fa-fw fa-2x"></i><span class="sr-only">Cargando...</span>');
					$("#multiFiles").prop('disabled', true);
					$(".fileUpload").prop('disabled',true);
				},
				success: function(response) {
					if (response.empty){
						$('#preview_files').empty();
						$("#multiFiles").prop('disabled', false);
						$(".fileUpload").prop('disabled', false);
					} else {
						$('#preview_files').empty();
						$('#filesname').empty();
						$("#multiFiles").prop('disabled', false);
						$(".fileUpload").prop('disabled', false);

						$.each(response, function (index, value) {
                                $('#filesname').append('<span id="att'+value.id+'" class="label label-warning"> <i class="fa fa-paperclip" aria-hidden="true"></i> <a href="file_download.php?id_file=' +encodeURIComponent(value.ruta)+ '&nombre=' +encodeURIComponent(value.nombre)+ '" target="_blank" style="color: #fff;"> ' + value.nombre + '</a> <a onclick="delete_attach(' + value.id + ',event); return false;" href="#" class="remove"><i class="fa fa-times" aria-hidden="true"></i></a></span> ');
						});

					}
				},

				error: function (data2, textStatus, errorThrown) {
					debugLog('message=:' + data2 + ', text status=:' + textStatus + ', error thrown:=' + errorThrown);
				}
			});
		}

                function delete_attach(id,e){

                    var file = e.target;
                    $('#att'+id).remove();
                    
                    // Notificar eliminación de archivo
                    if (window.opener && window.opener.showInfoToast) {
                        window.opener.showInfoToast('Archivo adjunto eliminado.');
                    }
                    
                    $.ajax({
                        url: './delete_files.php',
                        data: {'idattach': id},
                        type: 'post',
                        success: function (response) {
                            if(response != 1){
                                debugLog('Error al borrar archivo');
                                // Notificar error al eliminar archivo
                                if (window.opener && window.opener.showErrorToast) {
                                    window.opener.showErrorToast('Error al eliminar archivo adjunto.');
                                }
                            }
                        },
                        error: function(data2, textStatus, errorThrown){
                            debugLog('message=:' + data2 + ', text status=:' + textStatus + ', error thrown:=' + errorThrown);
                            // Notificar error de conexión
                            if (window.opener && window.opener.showErrorToast) {
                                window.opener.showErrorToast('Error de conexión al eliminar archivo adjunto.');
                            }
                        }
                    });
                }
				
                function mostrarCuerpoCorreo() {
                    var idemail = '<?php echo $idemail_reenvio;?>';
                    var inb = '<?php echo $_GET['inb']; ?>';
                    var cuerpo = retornaCuerpoCorreo(idemail,inb);
                    var fecha_correo = retornaFechaCorreo(idemail,inb);
                    var from_correo = retornaFromCorreo(idemail,inb);
                    var to_correo = retornaToCorreo(idemail,inb);
                    var subject_correo = retornaSubjectCorreo(idemail,inb);
                    
                    // Determinar si es respuesta o reenvío
                    var urlParams = new URLSearchParams(window.location.search);
                    var action = urlParams.get('action');
                    var isReply = action === 'reply';
                    var isForward = action === 'forward';
                    
                    var body = "";
                    
                    if (isReply) {
                        // FORMATO RESPUESTA como Gmail
                        body = "<div style='margin-top: 20px; padding-top: 10px;'>" +
                               "<div style='color: #666; font-size: 12px; margin-bottom: 10px;'>" +
                               "En " + fecha_correo + ", " + from_correo + " escribió:" +
                               "</div>" +
                               "<blockquote style='margin: 0 0 0 0.8ex; border-left: 1px #ccc solid; padding-left: 1ex;'>" +
                               "<div style='color: #000;'>" +
                               "<div><strong>De:</strong> " + from_correo + "</div>" +
                               "<div><strong>Fecha:</strong> " + fecha_correo + "</div>" +
                               "<div><strong>Asunto:</strong> " + subject_correo + "</div>" +
                               "<div><strong>Para:</strong> " + to_correo + "</div>" +
                               "<br>" + cuerpo +
                               "</div>" +
                               "</blockquote>" +
                               "</div>";
                    } else if (isForward) {
                        // FORMATO REENVÍO como Gmail
                        body = "<div style='margin-top: 20px;'>" +
                               "<div style='color: #666; font-weight: bold; font-size: 13px; margin-bottom: 10px;'>" +
                               "---------- Mensaje reenviado ----------" +
                               "</div>" +
                               "<div style='color: #000;'>" +
                               "<div><strong>De:</strong> " + from_correo + "</div>" +
                               "<div><strong>Fecha:</strong> " + fecha_correo + "</div>" +
                               "<div><strong>Asunto:</strong> " + subject_correo + "</div>" +
                               "<div><strong>Para:</strong> " + to_correo + "</div>" +
                               "<br>" + cuerpo +
                               "</div>" +
                               "</div>";
                    } else {
                        // FORMATO LEGACY
                        body = "<hr><b>De: </b> "+ from_correo +"<br><b>Enviado el:</b> "+fecha_correo +"<br><b>Para:</b> "+to_correo+"<br><b> Asunto:</b> " + subject_correo +"<br><br>"+ cuerpo;
                    }
                    
                    return body;
                }

                function retornaSubjectCorreo(idemail,inb) {
                    return JSON.parse($.ajax({
                        url:   'ajax/ajax_return_subject.php',
                        type: 'POST',
                        dataType: 'html',
                        async:false,
                        data:{'idemail':idemail,'inb':inb},
                        success:  function (data) {
                            return data;
                        }

                    }).responseText);

                }

                function retornaCuerpoCorreo(idemail,inb) {
                    return JSON.parse($.ajax({
                        url:   'ajax/ajax_acuse_body.php',
                        type: 'POST',
                        dataType: 'html',
                        async:false,
                        data:{'idemail':idemail,'inb':inb},
                        success:  function (data) {
							//alert (data);
                            return data;
                        }

                    }).responseText);

                }
                
                // Nueva función para obtener cascada completa de correos
                function retornaCascadaCorreo(idemail, inb) {
                    return JSON.parse($.ajax({
                        url: 'ajax/ajax_get_email_cascade.php',
                        type: 'POST',
                        dataType: 'json',
                        async: false,
                        data: {'idemail': idemail, 'inb': inb},
                        success: function (data) {
                            return data;
                        },
                        error: function(xhr, status, error) {
                            console.error('Error obteniendo cascada:', error);
                            return [];
                        }
                    }).responseText);
                }
				
				
                function retornaFechaCorreo(idemail,inb) 
				{
                    return JSON.parse($.ajax({
                        url:   'ajax/ajax_acuse_fecha.php',
                        type: 'POST',
                        dataType: 'html',
                        async:false,
                        data:{'idemail':idemail,'inb':inb},
                        success:  function (data) {

                            return data;
                        }

                    }).responseText);

                }
                function retornaFromCorreo(idemail,inb) {

                    return JSON.parse($.ajax({
                        url:   'ajax/ajax_acuse_from.php',
                        type: 'POST',
                        dataType: 'html',
                        async:false,
                        data:{'idemail':idemail,'inb':inb},
                        success:  function (data) {
							//alert('DATA:'+data);
                            return data;
                        }

                    }).responseText);

                }
                function retornaToCorreo(idemail,inb) {

                    return JSON.parse($.ajax({
                        url:   'ajax/ajax_acuse_to.php',
                        type: 'POST',
                        dataType: 'html',
                        async:false,
                        data:{'idemail':idemail,'inb':inb},
                        success:  function (data) {
                            return data;
                        }

                    }).responseText);

                }
                function getListCorreos() {

                    var idagente = '<?php echo $idagente; ?>';
                    return JSON.parse($.ajax({
                                                url:   'ajax/ajax_email_contacts.php',
                                                type: 'POST',
                                                dataType: 'json',
                                                async:false,
                                                data:{'idagente':idagente},
                                                success:  function (data) {

                                                return data;
                                            }

                    }).responseText);
                }

                /**
                 * [input_tags_1 description]
                 * Permite manejar los contactos en el input, como tags.
                 * @return {[type]} [description]
                 */
                function input_tags_1() {

                    var data = {};
                    var data = getListCorreos();


                    var correos = new Bloodhound({
                    datumTokenizer: Bloodhound.tokenizers.obj.whitespace('name'),
                    queryTokenizer: Bloodhound.tokenizers.whitespace,
                        local: $.map(data, function (correo) {
                            return {
                                name: correo
                            };
                        })
                    });


                    correos.initialize();


                    $('#para').tagsinput({
                        typeaheadjs: [{
                              minLength: 1,
                            highlight: true,
                        },{
                            minlength: 1,
                            name: 'correos',
                            displayKey: 'name',
                            valueKey: 'name',
                            source: correos.ttAdapter()
                        }],
                            trimValue: true,
                            confirmKeys: [9,13, 32, 44]
                    });

                    $('#cc').tagsinput({
                        typeaheadjs: [{
                              minLength: 1,
                              highlight: true,
                        },{
                            minlength: 1,
                            name: 'correos',
                            displayKey: 'name',
                            valueKey: 'name',
                            source: correos.ttAdapter()
                        }],
                        trimValue: true,
                        confirmKeys: [9,13, 32, 44]
                    });


                    $('#cco').tagsinput({
                        typeaheadjs: [{
                              minLength: 1,
                              highlight: true,
                        },{
                            minlength: 1,
                            name: 'correos',
                            displayKey: 'name',
                            valueKey: 'name',
                            source: correos.ttAdapter()
                        }],

                        trimValue: true,
                        confirmKeys: [9,13, 32, 44]

                    });
                }
                
                // Función para limpiar y mejorar el HTML del email
                function limpiarHtmlEmail(html) {
                    if (!html) return '';
                    
                    // Preservar imágenes data: y src normales
                    // Asegurar que las imágenes se muestren correctamente
                    html = html.replace(/<img([^>]*?)src=["']([^"']*?)["']([^>]*?)>/gi, function(match, before, src, after) {
                        // Preservar imágenes data: y URLs normales
                        if (src.startsWith('data:') || src.startsWith('http') || src.startsWith('https')) {
                            return '<img' + before + 'src="' + src + '"' + after + ' style="max-width: 100%; height: auto;">';
                        }
                        return match;
                    });
                    
                    // Preservar estilos importantes para emails
                    html = html.replace(/<table([^>]*?)>/gi, '<table$1 style="border-collapse: collapse; width: 100%;">');
                    
                    // Limpiar scripts por seguridad pero preservar contenido
                    html = html.replace(/<script[^>]*>.*?<\/script>/gi, '');
                    
                    // Preservar saltos de línea importantes
                    html = html.replace(/\n/g, '<br>');
                    
                    return html;
                }
                
                // Función para formatear fecha de forma más legible
                function formatearFechaEmail(fechaStr) {
                    if (!fechaStr) return '';
                    
                    try {
                        // Intentar parsear la fecha
                        var fecha = new Date(fechaStr);
                        
                        // Si no es válida, intentar otros formatos
                        if (isNaN(fecha.getTime())) {
                            // Formato típico: "2025-01-13 14:30:25"
                            fechaStr = fechaStr.replace(' ', 'T');
                            fecha = new Date(fechaStr);
                        }
                        
                        if (isNaN(fecha.getTime())) {
                            return fechaStr; // Devolver original si no se puede parsear
                        }
                        
                        // Formatear como "lunes, 13 de enero de 2025 a las 14:30"
                        var opciones = { 
                            weekday: 'long', 
                            year: 'numeric', 
                            month: 'long', 
                            day: 'numeric',
                            hour: '2-digit',
                            minute: '2-digit'
                        };
                        
                        return fecha.toLocaleDateString('es-ES', opciones);
                    } catch (e) {
                        console.error('Error formateando fecha:', e);
                        return fechaStr;
                    }
                }
            </script>
        </body>
</html>
