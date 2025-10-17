<?php
session_name('omegacrm');
session_start();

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
        	<td height="13" colspan="3">	</td>
    	</tr>
    	<tr>
       		<td width="10%">&nbsp;</td>
       	 	<td width="80%" valign="top" >
                <div class="container">
                    <div class="row">
                        <div  class="col-xs-12 text-center Estilo31"><a href="#" data-toggle="modal" data-target="#crearContactoModal"><img src="imagenes/new.png" width="25" height="25" border="0" alt=""></a> CREAR CONTACTO</div>
                    </div>
                </div>
               	   	<table id="sismatable" class="display" width="100%" cellspacing="0">
       				<thead>
       					<tr>
						    <?php
							foreach ($_SESSION['contactos'] as $v1=>$v2) 
							{
								echo '<th><div align="center" class="Estilo3"><strong>'.$v2['campo'].'</strong</div></th>';
							}
							?>	
                            <th><div align="center" class="Estilo3">EDITAR</div></th>
                            <th><div align="center" class="Estilo3">ELIMINAR</div></th>
        				</tr>
        			</thead>
        		</table>
        	</td>
        	<td width="10%">&nbsp;</td>
    	</tr>
    	<tr>
        	<td height="13" colspan="3"></td>
    	</tr>
	</table>


    <!-- Modal CREAR CONTACTO -->
    <div class="modal fade" id="crearContactoModal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel1">
      <div class="modal-dialog" role="document">
        <div class="modal-content">
          <div class="modal-header">
            <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
            <h4 class="modal-title Estilo8" align="center" id="myModalLabel1">CREAR CONTACTO</h4>
          </div>
          <div class="modal-body">
<br>
                <div class="row">
                    <div class="col-xs-12">
                        <form id="contactForm1">
                           <?php
                        	foreach ($_SESSION['contactos'] as $v1=>$v2) 
			 				{
				      			echo '<div class="form-group">
                                <label style="margin-left:20px;"  class="Estilo4" for="nombres">'.$v2['campo'].':</label>
                                <input class="Estilo4" style="margin-right:20px;   float:right;" type="text" name="'.$v2['field'].'" id="'.$v2['field'].'" size="50px">
                                <p class="Estilo4"  id="val_'.$v2['campo'].'"  style="display:none; margin-left:20px;  ">*Ingrese  <b>'.$v2['campo'].'</b></p>
                            </div>';
              				}
			                ?>
                        </form>
                    </div>
                </div>
            <br>
                <div id="errors_create"></div>
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-default Estilo31" data-dismiss="modal">Cerrar</button>
            <button type="submit" class="btn Estilo31" id="saveCreateForm">Guardar Contacto</button>
          </div>
        </div>
      </div>
    </div>

     <!-- Modal editar CONTACTO -->
    <div class="modal fade" id="editarContactoModal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel2">
      <div class="modal-dialog" role="document">
        <div class="modal-content">
          <div class="modal-header">
            <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
            <h4 class="modal-title Estilo8" align="center" id="myModalLabel1">EDITAR CONTACTO</h4>
          </div>
          <div class="modal-body">

                <div class="row">
                    <div class="col-xs-12">
                          <form id="contactForm2">							  
								<?php
								foreach ($_SESSION['contactos'] as $v1=>$v2) 
								{
									if ($v2['field'] <> 'idcliente')
									{	
										$msje='';
										$editable='';
									}	
									else
									{	
										$msje=' (NO SE PUEDE EDITAR)';
										$editable='readonly';
									}
									echo '<div class="form-group">
									<label style="margin-left:20px;"  class="Estilo4" for="nombres">'.$v2['campo'].$msje.':</label>
									<input class="Estilo4" style="margin-right:20px;   float:right;" type="text" name="edit'.$v2['field'].'" id="edit'.$v2['field'].'" size="50px"'.$editable.'>
									</div>';
								}
								?>  
                                <input type="hidden" name="editMldId" id="editMldId" value="">
                        </form>
                    </div>
                </div>
            <br>
                <div id="errors_edit"></div>
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-default Estilo31" data-dismiss="modal">Cerrar</button>
            <button type="submit" class="btn Estilo31" id="saveEditForm">Editar Contacto</button>
          </div>
        </div>
      </div>
    </div>

     <!-- Modal editar ELIMINAR -->
    <div class="modal fade" id="eliminarContactoModal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel3">
      <div class="modal-dialog" role="document">
        <div class="modal-content">
          <div class="modal-header">
            <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
            <h4 class="modal-title Estilo8" align="center" id="myModalLabel1">ELIMINAR CONTACTO</h4>
          </div>
          <div class="modal-body">

                <div class="row">
                    <div class="col-xs-12">
                    <label class="Estilo4" for="correo">¿Desea Eliminar el contacto?</label><br>    
                        <input type="hidden" name="deleteMldId" id="deleteMldId" value="">
                    </div>

                </div>

          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-default Estilo4" data-dismiss="modal">NO</button>
            <button type="submit" class="btn Estilo4" id="btnModalEliminaContacto">SI</button>
          </div>
        </div>
      </div>
    </div>
  
<script type="text/javascript">
	function recargarLista(){
		$.ajax({
			type:"POST",
			url:"datos.php",
			data:"continente=" + $('#lista1').val(),
			success:function(r){
				$('#select2lista').html(r);
			}
		});
	}
</script>


	
	<script>

    
    $(document).ready(function(){

	   var table = $('#sismatable').DataTable( {
	        "ajax": {
	        		"url":	'ajax/ajax_datatable_contactos.php',
	        		"dataSrc": ""
	              	},
		            "columns": [
						<?php
						$i=0;
						foreach ($_SESSION['contactos'] as $v1=>$v2) 
						{
						      echo '{"data": "'.$v2['field'].'"},';
							  write_log('{"data": "'.$v2['field'].' " },');
							  $i++;
						}
						write_log('{"data": "idcliente"}');
						?>	
                        { "data" : "idcliente"}
		            ],
                     "aoColumnDefs": [
                       {
                            "aTargets": [<?php echo $i; ?>],
                            "mData": "idcliente",
                            "mRender": function (data, type, full) {
                               return '<center><button style="background-color: Transparent; background-repeat:no-repeat; border: none;  outline:none;" href="#" id="btnEditarContacto"' + 'class="'+ data + '"><img src="imagenes/editar_contacto.png" width="25" height="25" border="0" alt=""></button></center>';
                            }
                            
                        },
                         {
                            "aTargets": [<?php echo ($i+1); ?>],
                            "mData": "idcliente",
                            "mRender": function (data, type, full) {
                               return '<center><button style="background-color: Transparent; background-repeat:no-repeat; border: none;  outline:none;"  href="#" id="btnEliminarContacto" ' + 'class="'+ data + '"><img src="imagenes/eliminar_contacto.png" width="25" height="25" border="0" alt=""></a></button></center>';
                            }
                        }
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


        $('#sismatable tbody').on( 'click', 'button', function () {

            var btnId = this.id;
            var data = table.row( $(this).parents('tr') ).data();

            if(btnId == 'btnEditarContacto'){
                 console.log(data);
			
			<?php
				foreach ($_SESSION['contactos'] as $v1=>$v2) 
				{
				?>
				    $('#<?php echo "edit".$v2['field'];?>').val(<?php echo "data.".$v2['field'];?>);
				<?php
					write_log("$('#"."edit".$v2['field']."').val("."data.".$v2['field'].");");
				}
           ?>	
				

             $('#editarContactoModal').modal('show');
            }

            if(btnId == 'btnEliminarContacto'){
                   $('#deleteMldId').val(data.idcliente);
             $('#eliminarContactoModal').modal('show');
            }



        });



        $("#saveCreateForm").click(function() {
			<?php
			foreach ($_SESSION['contactos'] as $v1=>$v2) 
			{
			?>
				var <?php echo $v2['field'];?> = $('#<?php echo $v2['field'];?>').val();
			<?php
			}
			?>			
            $.ajax({
                url: './ajax/ajax_email_directorio.php',
                type: 'POST',
                dataType: 'html',
			    <?php
		        $texto='';
			    foreach ($_SESSION['contactos'] as $v1=>$v2) 
				{
      				  $texto=$texto.",'".$v2['field']."':".$v2['field'];
				}
			    $texto=substr($texto,1);
                ?>				
                data:  {<?php echo $texto;?>},
                success: function(data)
				{
                    if(data == 'Error1062'){
                         $('#errors_create').html('<p>El contacto ya existe en el directorio</p>');
                    } else {
                        $('#errors_create').html(data);
                    }
                   if(data == 1){
                       $('#contactForm1')[0].reset();
                       $('#crearContactoModal').modal('toggle');
                       location.reload();
                   }
                },
                error: function(xhr,response2){
                    console.log(response2);
                }
            });

        });

        $("#saveEditForm").click(function() {
			<?php
				foreach ($_SESSION['contactos'] as $v1=>$v2) 
				{
				?>
					var <?php echo $v2['field'];?> = $('#edit<?php echo $v2['field'];?>').val();
				<?php
				}
           ?>
			
            $.ajax({
                url: './ajax/ajax_email_directorioedit.php',
                type: 'POST',
			    <?php
					$texto='';
					foreach ($_SESSION['contactos'] as $v1=>$v2) 
					{
						  $texto=$texto.",'".$v2['field']."':".$v2['field'];
					}
					$texto=substr($texto,1);
					//write_log($texto);
                ?>
                data: {<?php echo $texto;?>},  
                success: function(data){
            
                    console.log(data);
                    if(data == 'Error1062'){
                        $('#errors_edit').html('<p>El contacto ya existe en el directorio</p>');
                    } else {
                        $('#errors_edit').html('<p>'+ data +'</p>');
                    }
                   if(data == 1){
                       $('#contactForm2')[0].reset();
                       $('#editarContactoModal').modal('toggle');
                       location.reload();

                   }
                },
                error: function(xhr,response2){
                    console.log(response2);
                }
            });
			
        });

        $('#btnModalEliminaContacto').click(function(){
            var idcontacto = $('#deleteMldId').val();
            $.ajax({
                url: './ajax/ajax_datatable_deletecontactos.php',
                type: 'POST',
                data: {'idcontacto': idcontacto},
                success: function(data){
                    console.log(data);

                   if(data == 1){
                       $('#eliminarContactoModal').modal('toggle');
                        location.reload();
                   }
                },
                error: function(xhr,response2){
                    console.log(response2);
                }
            });
        });

       
    });
</script>
<script src="./js/jquery-3.3.1.min.js"></script>
<script src="./js/bootstrap.min.js"></script>
<script src="jquery/jquery-1.12.4.js"></script>
	<script src="./js/dataTables/jquery.dataTables.min.js"></script>
	
</body>
</html>