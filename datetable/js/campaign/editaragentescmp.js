$('#multiselect').multiselect({
           
    afterMoveToRight: function(Multiselect, $options, event, silent, skipStack) {
       
        var id_site = $("#id_site").val();
        var cmp_id = $("#cmp_id").val();
        var cmp_name = $("#cmp_name").val();
        var cmp_tipo = $("#cmp_tipo").val();
        
        let total_options = $options[0].length;
        let i;
        var options = [];

        for(i=0; i<total_options; i++)
        {
            options.push($options[0][i].value);
             
        }
        
        var url = "./ajax/campaign/ajax_add_agent.php";

        $.ajax({
            type:'post',
            url: url,
            data: {
                'id_site': id_site,
                'cmp_id': cmp_id,
                'cmp_name': cmp_name,
                'cmp_tipo': cmp_tipo,
                'options': options
            },
            beforeSend:function(){
                   
            },
            success: function(data){
    
                if(data.success){
                    location.reload();
                }
    
            },
            complete: function(){
                
            
            }
        });



        
   },
//    afterMoveToLeft: function(Multiselect, $options, event, silent, skipStack) { 
        

//         var id_site = $("#id_site").val();
//         var cmp_id = $("#cmp_id").val();
//         var cmp_name = $("#cmp_name").val();
//         var cmp_tipo = $("#cmp_tipo").val();
     
//         console.log($options);

//         let total_options = $options[0].length;
//         let i;
//         var options = [];

//         for(i=0; i<total_options; i++)
//         {
//             options.push($options[0][i].value);
            
//         }
//         var url = "./ajax/campaign/ajax_del_agent.php";

//         $.ajax({
//             type:'post',
//             url: url,
//             data: {
//                 'id_site': id_site,
//                 'cmp_id': cmp_id,
//                 'cmp_name': cmp_name,
//                 'cmp_tipo': cmp_tipo,
//                 'options': options
//             },
//             beforeSend:function(){
                
//             },
//             success: function(data){

//                 // if(data.success){
//                 //     location.reload();
//                 // }

//             },
//             complete: function(){
                
            
//             }
//         });

//    },

   moveToLeft: function(Multiselect, $options, event, silent, skipStack) { 


   
        
    var id_site = $("#id_site").val();
    var cmp_id = $("#cmp_id").val();
    var cmp_name = $("#cmp_name").val();
    var cmp_tipo = $("#cmp_tipo").val();
 
    

    let total_options = $options.length;
    console.log(total_options);

    let i;
    var options = [];

    for(i=0; i<total_options; i++)
    {
        options.push($options[i].value);
        
    }
    var url = "./ajax/campaign/ajax_del_agent.php";
    $.ajax({
        type:'post',
        url: url,
        data: {
            'id_site': id_site,
            'cmp_id': cmp_id,
            'cmp_name': cmp_name,
            'cmp_tipo': cmp_tipo,
            'options': options
        },
        beforeSend:function(){
            
        },
        success: function(data){



            if(data.success){
                location.reload();
            }

        },
        complete: function(){
            
        
        }
    });
    }

   

});


