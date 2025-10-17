function motivo(id,nombre,cola,idsite){
    parametros = {
        'id' : id,
        'nombre':nombre,
        'cola':cola,
        'idsite':idsite
    }
    conf=confirm ("¿Seguro desea eliminar el Motivo "+nombre+"?");
    if (conf){
        $.ajax({
            type: 'POST',
            url: 'eliminar_motivo2.php',
            data: parametros,
            success:function(response){
                location.reload();
            }
        });
    }
}

function agregamotivo(cola, site){
    var nombre="select_"+cola;
    var idmotivo=document.getElementsByName(nombre)[0].value;
    if (idmotivo != '-1'){
        var parametros = {
            "idmotivo": idmotivo, 
            "cola": cola
        };		 
        $.ajax({
            data: parametros,
            url: 'ajax_agregacolamotivo.php',
            type: 'POST',
            async: false,
            success: function(data){
                location.reload();
            }
        }); 
    }
}