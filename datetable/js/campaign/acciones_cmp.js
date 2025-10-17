//Sisma table jquery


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


$("#campo").on('change',function(){
    
    var id_site = $("#idsite").val();
    var cmp_id = $("#idcmp").val();
    var campo = $("#campo").val();
    console.log(campo);
	var url = './ajax/campaign/ajax_get_values_cmp.php';


    $.ajax({
        type:'post',
        url: url,
        data: {
            'id_site':id_site,
            'cmp_id':cmp_id,
            'campo' : campo
        },
        dataType: 'json',

        beforeSend:function(){
               
        },
        success: function(data){
            console.log(data)
            if(data.values){
                $("#values").val("");
                $("#campos_value").empty();
               
                $.each(data.values, function( index, value ) {
                    $('#campos_value').append('<option value="'+value+'" >'+value+'</option>');
                  });

            }else{
                $("#values").val("");
                $('#campos_value').empty();
            }
            
        },
        error: function(xhr, status){
            console.log(xhr)
    	},
        complete: function(xhr, status){
            
        
        }
    });

});

$("#add_accion").on('click',function(){

    var id_site = $("#idsite").val();
    var cmp_id = $("#idcmp").val();
    var canal = $("#canal").val();
    var value = $("#values").val();
    var accion = $("#accion").val();

   
    
	var url = './ajax/campaign/ajax_save_action.php';


    $.ajax({
        type:'post',
        url: url,
        data: {
            'id_site':id_site,
            'cmp_id':cmp_id,
            'canal':canal,
            'value':value,
            'accion':accion
        },
        dataType: 'json',

        beforeSend:function(){
               
        },
        success: function(data){
            console.log(data);
            if(data.errors){
               
                
                
                if(data.errors.canal){

                    $("#error_canal").empty();
                    $("#canal").removeClass("is-invalid");           
                    $("#canal").addClass("is-invalid");
                    $("#error_canal").append(data.errors.canal);

                }

                if(data.errors.value){

                    $("#error_values").empty();
                    $("#values").removeClass("is-invalid");           
                    $("#values").addClass("is-invalid");
                    $("#error_values").append(data.errors.value);

                }

                if(data.errors.accion){

                    $("#error_canal").empty();
                    $("#accion").removeClass("is-invalid");           
                    $("#accion").addClass("is-invalid");
                    $("#error_accion").append(data.errors.accion);

                }

                if(data.errors.duplicate){

                    $("#accion").removeClass("is-invalid");           
                    $("#accion").addClass("is-invalid");
                    $("#error_duplicate").empty();
                    $("#error_duplicate").append(data.errors.duplicate);
                }
               
            }else{

                location.reload();
            }
            
            
        },
        error: function(xhr, status){

    	},
        complete: function(xhr, status){
            
        
        }
    });


    

});



function eliminarAccion(id_accion){


    $.confirm({
		title: 'Eliminar Acción',
		content: '¿Desea eliminar la acción seleccionada ?',
		buttons: {
		
		Eliminar: {
			btnClass: 'btn-red',
			action: function () {
				
                var url = './ajax/campaign/ajax_delete_accion.php';


                $.ajax({
                    type:'post',
                    url: url,
                    data: {
                        'id_accion':id_accion
                    },
                    dataType: 'json',
            
                    beforeSend:function(){
                        
                    },
                    success: function(data){
            
                        if(data.success){

                            location.reload();
                        }else{
                            console.log(data);

                        }
                        
                    },
                    error: function(xhr, status){
            
                    },
                    complete: function(xhr, status){
                        
                    
                    }
                });
			}
		},
		    Cancelar: function () {
				
			}
		}
	});




}



//Validaciones JS 
$("#canal").on('change',function(){

    $("#error_canal").empty();
    $("#canal").removeClass("is-invalid");          

});


$("#campo").on('change',function(){

    $("#error_campo").empty();
    $("#campo").removeClass("is-invalid");          

});

$("#condicion").on('change',function(){

    $("#error_condicion").empty();
    $("#condicion").removeClass("is-invalid");          

});

$("#formato").on('change',function(){

    $("#error_formato").empty();
    $("#formato").removeClass("is-invalid");          

});

$("#values").on('keyup',function(){

    $("#error_values").empty();
    $("#values").removeClass("is-invalid");          

});

$("#values").on('change',function(){

    $("#error_values").empty();
    $("#values").removeClass("is-invalid");          

});

$("#accion").on('change',function(){

    $("#error_accion").empty();
    $("#error_duplicate").empty();
    $("#accion").removeClass("is-invalid");          

});