/**
 * @fileoverview Contenido JS para pagina principal de campañas campanasout_.php
 * @version 1.0
 * @author Jorge Perez <jorge.perez@sisma.cl>
 * @copyright sisma solcuiones
 *
 * History
 * v1.0 
 * ----
*/


$(document).ready(function() {
    $('#sismatable').DataTable( {
			"stateSave": true,
			"ordering": true,
	        "scrollX": "auto",
			"scrollY": "auto",
			"order": [ 1, 'asc' ],
			"iDisplayLength": 15,
			"lengthMenu": [[4, 15, 50, -1], [4, 15, 50, "All"]],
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
	} );
	
	$('.fa-info-circle').popover({
		container: 'body',
		trigger: 'focus'
	  })
});

/**
 * elimina campaña del sistema.
 * @param  {int}
 * @param  {int}
 * @return  {boolean}
*/

function deleteCmp(id_site,cmp_id)
{

	$.confirm({
		title: 'Eliminar Campaña',
		content: '¿Desea eliminar la campaña seleccionada?',
		buttons: {
		
		Eliminar: {
			btnClass: 'btn-red',
			action: function () {
				
				var url = "./ajax/campaign/ajax_delete_cmp.php";


				$.ajax({
					type:'post',
					url: url,
					data: {
						'id_site': id_site,
						'cmp_id': cmp_id
					},
					beforeSend:function(){
						
					},
					success: function(data){
			
						if(data.success){
							console.log(data);
							location.reload();
						}else {
							
							alert(data.errors)
							console.log(data);
						}
			
					},
					complete: function(){
						
					
					}
				});			
			}
		},
			Cancelar: function () {
				
			}
		}
	});	
	
}


/**
 * cambiar canal de configuracion en campaña de callcenter.
 * @param {int}
 * @param {int}
 * @param {int}
 * @return {boolean}
*/


function changeChannelCallcenterCmp(value,cmp_id,id_site) 
{

	$.confirm({
		title: 'Cambiar Canal',
		content: '¿Desea cambiar el canal de la campaña seleccionada?',
		buttons: {
			
		
		
		Cambiar: {
			btnClass: 'btn-red',
			action: function () {
				
				var url = "./ajax/campaign/ajax_change_channel_callcenter.php";


				$.ajax({
					type:'post',
					url: url,
					data: {
						'value':value,
						'cmp_id':cmp_id,
						'id_site':id_site
					},
					dataType: 'json',
					beforeSend:function(){
						
					},
					success: function(data){
			
						if(data.success){

							location.reload();
						}else{
							console.log(data.errors)
						}

					},
					complete: function(){
						$.dialog({
							title: '',
							content: 'El canal de callcenter ha sido cambiado con exito!',
						});
						
					}
				});			
			}
		},
			Cancelar: function () {
				
			}
		}
	});	

}


/**
 * cambiar el link dependiendo del canal seleccionado, para su configuracion.
 * @param {int}
 * @param {int}
 * @param {int}
 * @param {string}
 * @return {boolean}
*/

function configLinkCmp(id_site,cmp_id,cmp_tipo_id,cmp_name) 
{	
	
	var url = './ajax/campaign/ajax_config_link.php';

	$.ajax({
		type:'post',
		url: url,
		data: {
			'id_site':id_site,
			'cmp_id':cmp_id,
			'cmp_name': cmp_name,
			'cmp_tipo_id':cmp_tipo_id
		},
		dataType: 'json',
		beforeSend:function(){
			
		},
		success: function(data){
			
			if(data.success){

				switch (data.success) {
					case '0':
						location.href = "./editaragentescmp_.php?id_site="+id_site+"&cmp_id="+cmp_id+"&nombre="+cmp_name+"&cmp_tipo="+cmp_tipo_id;
					break;
					case '1':
						location.href = "./editarcolacmp_.php?id_site="+id_site+"&cmp_id="+cmp_id+"&nombre="+cmp_name+"&cmp_tipo="+cmp_tipo_id;

					break;
					case '2':
						location.href = "./editaragentescmp_.php?id_site="+id_site+"&cmp_id="+cmp_id+"&nombre="+cmp_name+"&cmp_tipo="+cmp_tipo_id;
					break;
					case '3':
						$.alert({
							title: 'Campaña Cautiva',
							content: 'En Campaña Cautiva debe colocar el ID de Agente al subir el archivo de Campaña. Teléfono,Nombre,ID Agente',
						});
					break;
					case '4':
						$.alert({
							title: 'Campaña Cautiva',
							content: 'En Campaña Cautiva debe colocar el ID de Agente al subir el archivo de Campaña. Teléfono,Nombre,ID Agente',
						});
					break;
					case '5':
						location.href = "./editarcampanainformativa_.php?id_site="+id_site+"&cmp_id="+cmp_id+"&nombre="+cmp_name+"&cmp_tipo="+cmp_tipo_id
					break;
					default:
						console.log(data);
					break;
				}
				




			}else{

				console.log(data.errors)
			}
			
		},
		complete: function(){
			
		}
	});			
	
}

/**
 * cambiar el estado validando antes las configuraciones por canal seleccionado, para habilitar la campaña.
 * @param {int}
 * @param {int}
 * @param {int}
 * @param {string}
 * @return {boolean}
*/


function changeStateCmp(id_site,cmp_id,cmp_tipo_id,cmp_name) 
{	
	
	var url = './ajax/campaign/ajax_change_state.php';

	$.ajax({
		type:'post',
		url: url,
		data: {
			'id_site':id_site,
			'cmp_id':cmp_id,
			'cmp_name': cmp_name,
			'cmp_tipo_id':cmp_tipo_id
		},
		dataType: 'json',
		beforeSend:function(){
			
		},
		success: function(data){
			console.log(data)

			if(data.success){
				
				location.href = "./cambiarestado_.php?id_site="+id_site+"&idcamp="+cmp_id+"&tipo="+cmp_tipo_id;
			

			}else{

				
				switch(data.error) 
				{
				case 'P10':
					alert ('No puede activar la campaña progresiva sin asignar una cola de distribución.');
					break;
				case 'CA10':
					alert ('No puede activar la campaña CAUTIVA. Existen Registros sin ID de Agente.');
					break;
				case 'IN10':
					alert ('No puede activar la campaña INFORMATIVA Sin subir Archivo de Audio.');
					break;
				case 'MT10':
					alert ('La campaña no contiene registros. Por favor, cargue registros e intente nuevamente.');
					break;
				case 'AS0':
					alert ('La campaña no contiene agentes seleccionados. Por favor, configura tu campaña e intente nuevamente.');
					break;
				default:
					alert ('No puede activar la campaña. Por favor, contacte a soporte.');
					break;	
				}
			}
			
		},
		complete: function(){
			
		}
	});			
	
}