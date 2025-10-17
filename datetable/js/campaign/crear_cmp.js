$( document ).ready(function() {

    var name_cmp = $( "#cmp_tipo option:selected" ).text();
    var id_cmp = $( "#cmp_tipo option:selected" ).val();
    var url =  './ajax/campaign/ajax_seleccionar_cmp.php';

    $.ajax({
        type: 'GET',
        url: url,
        data: {'name_cmp':name_cmp,'id_cmp':id_cmp},
        success: function(data){
            $('#errors').empty();
            $('#title_cmp').empty();
            if(data){
        
                /* $('#title_cmp').append(' Canales disponibles'); */
                $('#title_cmp').append(' Método de Discado de Registros');
                $('#options').html(data);
            }
        }
    });
});


$( "#cmp_tipo" ).change(function() {

   

    var name_cmp = $( "#cmp_tipo option:selected" ).text();
    
    var id_cmp = $( "#cmp_tipo option:selected" ).val();
    var url =  './ajax/campaign/ajax_seleccionar_cmp.php';
    $.ajax({
        type: 'GET',
        url: url,
        data: {'name_cmp':name_cmp,'id_cmp':id_cmp},
        success: function(data){
        
            $('#errors').empty();
            $('#options').empty();
            $('#title_cmp').empty();
            if(data){
                
                if(data == 6)   
                {
                    $('#options').html('<input type="radio" style="display: none;" id="cmp_canal" name="canal" value="6" checked>');
                
                }else if (data == 7){

                    $('#options').html('<input type="radio" style="display: none;" id="cmp_canal" name="canal" value="7" checked>');
                }else {

                    $('#title_cmp').append(' Canales disponibles');
                    $('#options').html(data);
                }
              
            }
        }
    });
    
});



$('#create_cmp').submit(function(e){
    e.preventDefault();
    $('#cmp_attempts').removeAttr('disabled');
    var url =  './ajax/campaign/ajax_crear_cmp.php'; 
    var method = $(this).attr("method"); 
    var form_data = new FormData(this);
    var cmp_canal = [];

    $('input[name=canal_cmp]:checked').map(function() {
        cmp_canal.push($(this).val());
    });

    if(cmp_canal.length > 1){
        form_data.append('cmp_canal', JSON.stringify(cmp_canal));
    } else {
        form_data.append('cmp_canal',cmp_canal[0]);
    }
    
    $.ajax({
        type: method,
        url: url,
        data: form_data,
        contentType: false,
		processData:false,
        success: function(data){        
            console.log(data)
            console.log(data.errors);    
            if(data.errors){
                
                if(data.errors.cod == 10 || data.errors.cod == 11){
                    $("#cmp_name").removeClass("is-invalid").addClass("is-invalid");
                    $("#cmp_name_error").empty();
                    $("#error-option").empty();
                    $("#cmp_name_error").append(data.errors.text);

                    if($('#check_sin_limite').is(':checked')){
                        $('#cmp_attempts').val('0');
                        $('#cmp_attempts').prop("disabled", true);
                        $('#cmp_attempts').css("width","41px");
                    }
                }

                if(data.errors.cod == 20){
                 
                    $("#error-option").empty();
                    $("#error-option").empty();
                    $("#error-option").append(data.errors.text);

                    if($('#check_sin_limite').is(':checked')){
                        $('#cmp_attempts').val('0');
                        $('#cmp_attempts').prop("disabled", true);
                        $('#cmp_attempts').css("width","41px");
                    }
                }
                if(data.errors.cod == 30){
                 
                    $("#error-option").empty();
                    $("#error-option").empty();
                    $("#error-option").append(data.errors.text);

                    if($('#check_sin_limite').is(':checked')){
                        $('#cmp_attempts').val('0');
                        $('#cmp_attempts').prop("disabled", true);
                        $('#cmp_attempts').css("width","41px");
                    }
                }
             

            }else{

                $('#errors').empty();
                $("#error-option").empty();
                window.location.href = './crearcampos_.php?id_site=' +data.site_id+'&cmp_id='+data.id_cmp+'&cmp_nombre='+data.cmp_name+'&cmp_tipo='+data.cmp_tipo+''; 
              
            }
            

        },
        error: function(error){
            console.log(error);
        }
    }); 

});

$("#cmp_name").keyup(function(){
    $("#cmp_name").removeClass("is-invalid");
    $("#cmp_name_error").empty();

}); 


const checkMetodo = (tipo) =>{
    $('#contenido_metodo').empty();
    if(tipo == 1){
        let contenido = `
        <p class="Estilo3">Atención de llamados establecidos</p>
        <div class="form-group">
          <div class="form-check form-check-inline">
              <input class="form-check-input" type="radio" id="cmp_canal_cautivo_asistido" name="canal_cmp" value="3" checked="checked">
              <label class="form-check-label Estilo3" for="">
                  <span class="Estilo3">Los llamados establecidos son transferidos a una cola de Ejecutivos.</span>
              </label>
          </div>

          <div class="form-check form-check-inline">
              <input class="form-check-input" type="radio" id="cmp_canal_progresivo" name="canal_cmp" value="4">
              <label class="form-check-label Estilo3" for="">
                  <span class="Estilo3">Los llamados establecidos son transferidos a una campaña de IVR informativa.</span>
              </label>
          </div>
        </div>`;

        $('#contenido_metodo').append(contenido);
    }
    if(tipo == 0){    
        let contenido = `
        <p class="Estilo3">Selección de Registro a Discar</p>
        <div class="form-group">
          <div class="form-check form-check-inline">
              <input class="form-check-input" type="radio" id="cmp_canal_asistido" name="canal_cmp" value="1" checked="checked">
              <label class="form-check-label Estilo3" for="">
                  <span class="Estilo3">Ejecutivo selecciona desde una lista  los registros a discar.</span>
              </label>
          </div>

          <div class="form-check form-check-inline">
              <input class="form-check-input" type="radio" id="cmp_canal_cautivo_lista" name="canal_cmp" value="2" >
              <label class="form-check-label Estilo3" for="">
                  <span class="Estilo3">El sistema selecciona y entrega al ejecutivo el registro a discar.</span>
              </label>
          </div>
       </div>`;
       $('#contenido_metodo').append(contenido);
    }
}
$('#check_sin_limite').on('click', function(){
    if($('#check_sin_limite').is(':checked')){
        $('#cmp_attempts').val('0');
        $('#cmp_attempts').prop("disabled", true);
        $('#cmp_attempts').css("width","41px");
    }else{
        $('#cmp_attempts').prop("disabled", false);
        $('#cmp_attempts').css("width","80px");
        $('#cmp_attempts').val('4');
    }
});

