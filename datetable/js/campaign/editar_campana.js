$(document).ready(function() {
    var cmp_id = $("#idcmp").val();
    $('#sismatable').dataTable( {
            "pageLength": 15,
            "responsive":true,
            "processing": true,
            "serverSide": true,
            "ajax": {
                "url": "./ajax/campaign/ajax_process_editar_campana.php",
                "type": 'POST',
                "data": function (d){
                    d.table_id = cmp_id;
                },
                
            },
            "scrollX": "true",
            "scrollY": "auto",
            "scrollCollapse": "true",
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
    
} );


$("#free_reg").on('click',function(){

    var id_site = $("#idsite").val();
    var id_cmp = $("#idcmp").val();
    var name_cmp = $("#namecmp").val();

    
    var url = './ajax/campaign/ajax_free_reg.php';


    $.ajax({
        type:'post',
        url: url,
        data: {
            'id_site':id_site,
            'id_cmp':id_cmp,
            'name_cmp':name_cmp
        },
        beforeSend:function(){
               
        },
        success: function(data){
            if(data == 1){
                $('#errors_free').empty();
                $('#free_reg_campaign').modal('toggle');
                location.reload();
                 

            }else{

                $('#errors').empty();
                $('#errors').append('<div class="alert alert-danger" role="alert">Error: Los registros no han podido ser liberados.</div>');
                

            }

        },
        complete: function(){
            
        
        }
    });



});



$("#export_reg").on('click',function(){

    var id_site = $("#idsite").val();
    var id_cmp = $("#idcmp").val();
    var name_cmp = $("#namecmp").val();

    $('#export_reg_campaign').modal('toggle');
    window.open("reporte_campanaout_.php?campid="+id_cmp+"&nombre="+name_cmp+"");
    window.open("reporte_detallecampanaout_.php?campid="+id_cmp+"&nombre="+name_cmp+"");
    // window.close();



});



$("#delete_reg").on('click',function(){

    var url = './ajax/campaign/ajax_delete_reg.php';
    var id_site = $("#idsite").val();
    var id_cmp = $("#idcmp").val();
    var name_cmp = $("#namecmp").val();

  

    $.ajax({
        type:'post',
        url: url,
        data: {
            'id_site':id_site,
            'id_cmp':id_cmp,
            'name_cmp':name_cmp
        },
        beforeSend:function(){
               
        },
        success: function(data){

            if(data == 1){
                $('#errors').empty();
                $('#delete_reg_campaign').modal('toggle');
                location.reload();
                 

            }else if(data == 2){

                $('#errors').empty();
                $('#errors').append('<div class="alert alert-danger" role="alert">Campaña activa. Debes desactivar la campaña para eliminar el registro.</div>');

            }else{

                $('#errors').empty();
                $('#errors').append('<div class="alert alert-danger" role="alert">Error: Los registros no han podido ser eliminados.</div>');
                

            }

        },
        complete: function(){
            
        
        }
    });

});