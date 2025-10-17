function submotivo(id,nombre,idsite){
    conf=confirm ("¿Seguro desea eliminar el Sub-Motivo "+nombre+"?");
    if (conf) 
    {
      window.location="eliminar_submotivo.php?id="+id+"&id_site="+idsite;
    }
}

function motivo(id,nombre,idsite){
conf=confirm ("¿Seguro desea eliminar el Motivo "+nombre+"?");
if (conf) 
{
    window.location="eliminar_motivo.php?id="+id+"&id_site="+idsite;
}
}
function guardarmotivo(idsite){
if($('#is_valid').val() == 1){
    alert('Error, Intenta otro nombre');
}else{
    let parametros = {
    'id_site' : idsite,
    'nombremotivo' : $('#nombremotivo').val()
    };  
    $.ajax({
    type: 'POST',
    data: parametros,
    url: 'guardarmotivo.php',
    error: function(xhr, status, error) {
        console.log(status + "detail: " + error);
    },
    success: function(response){
        if(response == 1){
        alert('Error al insertar registro. Intenta nuevamente');
        }else{
        window.location="motivos.php?id_site="+idsite;
        }
        
    }
    });
}
}
function guardarsubmotivo(idsite,idmotivo,nombresubmotivo){
if($('#is_valid_submotivo').val() == 1){
    alert('Error, Intenta otro nombre');
}else{
    let parametros = {
    'id_site' : idsite,
    'idmotivo' : idmotivo,
    'nombresubmotivo' : nombresubmotivo
    };  
    console.log(parametros);
    $.ajax({
    type: 'POST',
    data: parametros,
    url: 'guardarsubmotivo.php',
    error: function(xhr, status, error) {
        console.log(status + "detail: " + error);
    },
    success: function(response){
        if(response == 1){
        alert('Error al insertar registro. Intenta nuevamente');
        }else{
        window.location="motivos.php?id_site="+idsite;
        }
        
    }
    });
}
}
$(document).ready(function() {
    if($('table.Estilo10 tr td').length > 0){
      $('table.Estilo10 tr td').addClass('Estilo10');
    }

    $('.submotivo').on('click',function(event){
      event.preventDefault();
      var href = $(this).attr('href');
      var nombre = $(this).attr('value');
      $('#val_submotivo').val(href);
    });

    $('#modal_crearSubmotivo').on('hidden.bs.modal', function() {
      $('#nombresubmotivo').val('');
      $('#result_submotivo').empty();
    });

    $('#modal_crearMotivo').on('hidden.bs.modal', function() {
      $('#nombremotivo').val('');
      $('#result').empty();
    });
  });