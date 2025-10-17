$(document).ready(function(){
    $('[data-toggle="popover"]').popover({

        trigger: "hover",
        placement: "right",
        html: true,
    }); 

   
  });

$('#create_campo').on('click',function(){


    var id_site = $('#id_site').val();
    var cmp_id = $('#cmp_id').val();
    var cmp_name = $('#cmp_name').val();
    var cmp_tipo = $('#cmp_tipo').val();

    var campo_nombre = $('#campo_nombre').val();
    var campo_tipo = $('#campo_tipo option:selected').val();
    var campo_formato = $('#campo_formato option:selected').val();
    var campo_lista = $('#campo_lista').val();

    var url = "./ajax/campaign/ajax_agregar_campo.php";

    $.ajax({
        type: 'POST',
        url: url,
        data: {
                'id_site': id_site,
                'cmp_id':cmp_id,        
                'cmp_name':cmp_name,
                'cmp_tipo':cmp_tipo,
                'campo_nombre':campo_nombre,
                'campo_tipo':campo_tipo,
                'campo_formato':campo_formato,
                'campo_lista':campo_lista
            },
        success: function(data){
            console.log(data);

            if(data.success) {

                $('#exampleModal').modal('toggle');

                window.location.href = './crearcampos_.php?id_site=' +data.id_site+'&cmp_id='+data.id_cmp+'&cmp_nombre='+data.cmp_name+'&cmp_tipo='+data.cmp_tipo+''; 
                console.log(data);
            

            }else {

                if(data.errors.campo_nombre){
                
                    $("#error_campo_nombre").empty();
                    $("#campo_nombre").removeClass("is-invalid");           
                    $("#campo_nombre").addClass("is-invalid");
                    $("#error_campo_nombre").append(data.errors.campo_nombre);
    
                    console.log(data);
                } 
                
                if(data.errors.campo_lista){
                    
                    $("#error_campo_lista").empty();
                    $("#campo_lista").removeClass("is-invalid");           
                    $("#campo_lista").addClass("is-invalid");
                    $("#error_campo_lista").append(data.errors.campo_lista);
    
    
                }
                    
                  

            }
            
       
            
            
        }
    });

    
});

$( "#campo_formato" ).change(function() {

    var value = $(this).val();
    if(value == 6){

        $("#lista").append(
                            '<label for="campo_lista">Ingrese Lista <small>(Escribir valores saparados por coma)</small></label>'+
                            '<input type="text" class="form-control" id="campo_lista">'+
                            '<div class="invalid-feedback" id="error_campo_lista"></div>');
       
            $("#campo_lista").on('keyup',function(){
                $("#error_campo_lista").empty();
                $("#campo_lista").removeClass("is-invalid");          
        
             });
                            
    }else {


        $("#lista").empty();

    }
});







function eliminarCampo(sitioId,cmpId,cmpNombre,cmpTipo,nombreCampo,nomCampoTabla,formato,totalRows){
    

    $.confirm({
		title: 'Eliminar Campo',
		content: '¿Desea eliminar el campo ' +nombreCampo+ ' ?',
		buttons: {
		
		Eliminar: {
			btnClass: 'btn-red',
			action: function () {
				
                var url = './ajax/campaign/ajax_eliminar_campo.php'
        
                $.ajax({
                    type: 'POST',
                    url: url,
                    data: {'id_site':sitioId,'id_cmp':cmpId,'cmp_name': cmpNombre,'cmp_tipo':cmpTipo,'campo_nombre':nombreCampo,'tabla_nom_campo':nomCampoTabla,'formato':formato,'total_rows':totalRows},
                    success: function(data){
                        
                        if(data.errors){
                        
               
        
                        }else{
                            console.log(data);
                            
                            window.location.href = './crearcampos_.php?id_site=' +data.id_site+'&cmp_id='+data.id_cmp+'&cmp_nombre='+data.cmp_name+'&cmp_tipo='+data.cmp_tipo+''; 
                            
                        }
        
                       
                        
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

$("#campo_nombre").on('keyup',function(){

    $("#error_campo_nombre").empty();
    $("#campo_nombre").removeClass("is-invalid");          

});



