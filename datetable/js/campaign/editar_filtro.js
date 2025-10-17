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
    $("#param").val('');
    $("#param").prop('type', 'text');

    var campo_select = $("#campo").val();
    var campo_name = $("#campo option:selected").text();
    var id_site = $("#idsite").val();
    var id_cmp = $("#idcmp").val();
    var name_cmp = $("#namecmp").val();


    var url = './ajax/campaign/ajax_condition_filter.php';


    $.ajax({
        type:'post',
        url: url,
        data: {
            'campo_select':campo_select,
            'campo_name':campo_name,
            'id_site':id_site,
            'id_cmp':id_cmp,
            'name_cmp':name_cmp
        },
        dataType: 'json',

        beforeSend:function(){
               
        },
        success: function(data){

            $("#param_value").empty();
            $("#value_dias").empty();
            $("#current_date").empty();
            $("#param_date").empty();
            
           
            $("#condicion").empty();
            $("#condicion").append(`<option class="Estilo3" selected>SELECCIONE CONDICIÓN</option>`);
            $.each(data.condiciones, function (index, value) {
               
                $("#condicion").append(`<option class="Estilo3" value="`+value['value']+`">`+value['name'].toUpperCase()+`</option>`);
               
            });

            $("#formato").empty();
            $("#formato").append(`<option class"Estilo3" selected>SELECCIONE FORMATO</option>`);
            $.each(data.formato, function (index, value) {
               
                 $("#formato").append(`<option class="Estilo3" value="`+value+`">`+value.toUpperCase()+`</option>`);
               
            });

          
            
        },
        error: function(xhr, status){

    	},
        complete: function(xhr, status){
            
        
        }
    });

});


$("#formato").on('change',function(){
    
    var formato_select = $("#formato").val();
    var id_site = $("#idsite").val();
    var id_cmp = $("#idcmp").val();
    var name_cmp = $("#namecmp").val();
    var url = './ajax/campaign/ajax_input_filter.php';

    $.ajax({
        type:'post',
        url: url,
        data: {
            'formato_select':formato_select,
            'id_site':id_site,
            'id_cmp':id_cmp,
            'name_cmp':name_cmp
        },
        dataType: 'json',

        beforeSend:function(){
               
        },
        success: function(data){
            $("#param_value").empty();
            $("#value_dias").empty();
            $("#current_date").empty();
            $("#param_date").empty();
            
            if(data.input == 'number'){
                $("#param_value").empty();
                $("#value_dias").append('<input type="number" name="param"  min="0"  style="width: 80px;" id="param" class="form-control  mb-2 mr-sm-2" >');
            
            }else{
                $("#param_value").append('<input  name="param"  id="param" type="'+ data.input +'" class="form-control  mb-2 mr-sm-2" value="">');
            
                
            }
            
            
           
           
          
            
        },
        error: function(xhr, status){

    	},
        complete: function(xhr, status){
            
        
        }
    });

});



$("#add_filter").on('click',function(){
    
    var param = $("#param").val();
    var id_site = $("#idsite").val();
    var id_cmp = $("#idcmp").val();
    var name_cmp = $("#namecmp").val();
    var filter_id = $("#filter_id").val();
    var campo = $("#campo").val();
    var campo_name = $("#campo option:selected").text();
    var condicion = $("#condicion").val();
    var formato = $("#formato").val();
    var param_date = $("#param_date").val();
    var url = './ajax/campaign/ajax_save_filter.php';


    $.ajax({
        type:'post',
        url: url,
        data: {
            'param':param,
            'id_site':id_site,
            'id_cmp':id_cmp,
            'name_cmp':name_cmp,
            'filter_id':filter_id,
            'campo':campo,
            'condicion':condicion,
            'formato':formato,
            'campo_name':campo_name,
            'param_date': param_date


        },
        dataType: 'json',

        beforeSend:function(){
               
        },
        success: function(data){
            if(data.success){

                location.reload();

            }else{

                if(data.errors.campo){

                    $("#error_campo").empty();
                    $("#campo").removeClass("is-invalid");           
                    $("#campo").addClass("is-invalid");
                    $("#error_campo").append(data.errors.campo);

                }

                if(data.errors.condicion){

                    $("#error_condicion").empty();
                    $("#condicion").removeClass("is-invalid");           
                    $("#condicion").addClass("is-invalid");
                    $("#error_condicion").append(data.errors.condicion);

                }


                if(data.errors.formato){

                    $("#error_formato").empty();
                    $("#formato").removeClass("is-invalid");           
                    $("#formato").addClass("is-invalid");
                    $("#error_formato").append(data.errors.formato);

                }

                if(data.errors.param){

                    $("#error_param").empty();
                    $("#param").removeClass("is-invalid");           
                    $("#param").addClass("is-invalid");
                    $("#error_param").append(data.errors.param);

                }

            }

                
        },
        error: function(xhr, status){

    	},
        complete: function(xhr, status){
            
        
        }
    });

});


//Validaciones JS 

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




function eliminarCondicion(id_condition){


    $.confirm({
		title: 'Eliminar Condición',
		content: '¿Desea eliminar la condicion seleccionada ?',
		buttons: {
		
		Eliminar: {
			btnClass: 'btn-red',
			action: function () {
				
                var url = './ajax/campaign/ajax_delete_condition.php';


                $.ajax({
                    type:'post',
                    url: url,
                    data: {
                        'id_condition':id_condition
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