$("#duplicate").on('click',function(){

    var id_site = $("#id_site").val();
    var cmp_id = $("#cmp_id").val();
    var cmp_name = $("#cmp_name").val();
    var cmp_tipo = $("#cmp_tipo").val();

    console.log(cmp_name);
    
	var url = './ajax/campaign/ajax_duplicate_campaign.php';


    $.ajax({
        type:'post',
        url: url,
        data: {
            'id_site':id_site,
            'cmp_id':cmp_id,
            'cmp_name':cmp_name,
            'cmp_tipo':cmp_tipo
        },
        dataType: 'json',

        beforeSend:function(){
               
        },
        success: function(data){



            if(data.success){

                location.href = "./crearcampos_.php?id_site="+data.success.id_site+"&cmp_id="+data.success.cmp_id+"&cmp_nombre="+data.success.cmp_nombre+"&cmp_tipo="+data.success.cmp_tipo
               

            }else{
                if(data.errors.duplicate){

                    $("#error_duplicate").empty();
                    $("#cmp_name").removeClass("is-invalid");           
                    $("#cmp_name").addClass("is-invalid");
                    $("#error_duplicate").append(data.errors.duplicate);

                }
             

            }
            
        },
        error: function(xhr, status){

    	},
        complete: function(xhr, status){
            
        
        }
    });



});


$("#cmp_name").on('keyup',function(){

    $("#error_duplicate").empty();
    $("#cmp_name").removeClass("is-invalid");          

});
