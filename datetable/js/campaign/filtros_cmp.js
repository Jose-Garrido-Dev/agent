$(document).ready(function() {
    $('#sismatable').DataTable( {
			"stateSave": true,
	        "scrollX": "auto",
			"scrollY": "auto",
			"order": [ 0, 'desc' ],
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
	
    
});


$("#addFilter").on('click',function(){

    
    var id_site = $("#idsite").val();
    var id_cmp = $("#idcmp").val();
    var name_cmp = $("#namecmp").val();
    var filter_name = $("#filter_name").val();
    var filter_channel = $("#filter_channel").val();
    
    var url = './ajax/campaign/ajax_add_filter.php';


    $.ajax({
        type:'post',
        url: url,
        data: {
            'id_site':id_site,
            'id_cmp':id_cmp,
            'name_cmp':name_cmp,
            'filter_name':filter_name,
            'filter_channel':filter_channel
        },
        dataType: 'json',

        beforeSend:function(){
               
        },
        success: function(data){
            console.log(data)
            
            if(data.success){

                $('#canalModal').modal('toggle');
                location.reload();
            
            }else {


                if(data.errors.duplicate_name){
                    $("#error_filter_name").empty();
                    $("#filter_name").removeClass("is-invalid");           
                    $("#filter_name").addClass("is-invalid");
                    $("#error_filter_name").append(data.errors.duplicate_name);
                
                }

                if(data.errors.filter_name){
                    $("#error_filter_name").empty();
                    $("#filter_name").removeClass("is-invalid");           
                    $("#filter_name").addClass("is-invalid");
                    $("#error_filter_name").append(data.errors.filter_name);
                
                }
    
                if(data.errors.select_channel){
                    $("#error_select_channel").empty();
                    $("#filter_channel").removeClass("is-invalid");           
                    $("#filter_channel").addClass("is-invalid");
                    $("#error_select_channel").append(data.errors.select_channel);
                
                }
                

            }
            
        },
        error: function(xhr, status){

    	},
        complete: function(xhr, status){
            
        
        }
    });

});

$("#closeAddFilter").on('click',function(){

    $("#filter_name").val("");
    $("#filter_channel").prop("selectedIndex",0);
    
});

$("#x_close").on('click',function(){

    $("#filter_name").val("");
    $("#filter_channel").prop("selectedIndex",0);
    
});



function confirm_delete(id_filter){

    $.confirm({
		title: 'Eliminar Filtro',
		content: '¿Desea eliminar el filtro seleccionado?',
		buttons: {
		
		Eliminar: {
			btnClass: 'btn-red',
			action: function () {
				
                deleteFilter(id_filter);
			}
		},
		    Cancelar: function () {
				
			}
		}
	});
  
}



function deleteFilter(id_filter){


    
    var id_filter = id_filter;
	var url = './ajax/campaign/ajax_delete_filter.php';


    $.ajax({
        type:'post',
        url: url,
        data: {
            
            'id_filter':id_filter
           
        },
        dataType: 'json',

        beforeSend:function(){
               
        },
        success: function(data){

            location.reload();
            
        },
        error: function(xhr, status){

    	},
        complete: function(xhr, status){
            
        
        }
    });

    


}


//Validaciones JS


$("#filter_name").on('keyup',function(){

    $("#error_filter_name").empty();
    $("#filter_name").removeClass("is-invalid");          

});

$("#filter_channel").on('change',function(){

    $("#error_select_channel").empty();
    $("#filter_channel").removeClass("is-invalid");          

});



