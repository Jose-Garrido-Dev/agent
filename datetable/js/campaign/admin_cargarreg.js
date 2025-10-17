
$('#subir_archivo').submit(function(e){
    e.preventDefault();
    
    var url =  $(this).attr("action");  
    var method = $(this).attr("method"); 
    var file_data = $('#file').prop('files')[0]; 
    var form_data = new FormData(this);
    form_data.append('file', file_data);
  
    $.ajax({
        type: method,
        url: url,
        data: form_data,
        cache: false,
        contentType: false,
        processData:false,
        beforeSend:function(){
           
          
            $('#btn-upload').empty();
            $('#btn-upload').append('<button class="btn btn-secondary" type="button" disabled><span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span> Subiendo...</span></button>');
           
        },
        success: function(data){

            if(data.errors){
               
                $("#errors").empty();
                $("#errors").append('<span class="badge badge-danger p-2">'+data.errors.text+'</span>');
            
        
           
            } else {

                $('#subir_archivo')[0].reset();
                $('#subir_archivo').remove();
                $('#result_upload').append('<h5>Filas totales del documento: '+data.total_filas_doc+'</h5>'+
                                            '<h5>Filas cargadas en el sistema: '+data.total_filas_subidas+'</h5><br>');
              
                
                if(data.total_filas_error){
                
                    $('#result_upload').append('<h5>Filas con error: '+data.total_filas_error+'</h5>');
                  
                        $.each(data.error, function( index, value ) {
                                
                                $('#result_upload').append('<li>'+value+'</li><br>');
                        });
                   
                }
                $('#result_upload').append('<a class="btn btn-secondary" href="./editarcampana_.php?id_site='+data.id_site+'&cmp_id='+data.id_cmp+'&nombre='+data.name_cmp+'&cmp_tipo='+data.tipo_cmp+'" role="button"><i class="fas fa-arrow-circle-left"></i> Volver</a>');

            }

        },
        complete: function(){
            
            $('#btn-upload').empty();
            $('#btn-upload').append('<button type="submit" class="btn btn-secondary" >Subir Archivo</button>');

        }
    });

});




$('#subir_archivo').on('click',function(){

    $("#errors").empty();

});