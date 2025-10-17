tinymce.init({
    selector: "#tinymce",
    theme: 'modern',
    language: 'es',
    convert_urls: false,
    table_grid: false,
    table_appearance_options: false,
    forced_root_block : false,
    force_br_newlines : true,
    force_p_newlines : false,
    paste_data_images: true,
    images_upload_handler: function (blobInfo, success, failure) {
        success("data:" + blobInfo.blob().type + ";base64," + blobInfo.base64());
    },
    valid_elements : '*[*]',
    fullpage_default_encoding: "UTF-8",
    images_dataimg_filter: function(img) {
        return img.hasAttribute('internal-blob');
    },

    apply_source_formatting : false,                //added option
    verify_html : false,
    autoresize_min_height: 350,
    autoresize_max_height: 400,
    insertdatetime_formats: ["%d-%m-%Y", "%I:%M:%S %p"],
    nonbreaking_force_tab: true,
    imageupload_url: '/var/www/html/agent/tinymce/plugins/imageupload/',
    paste_enable_default_filters: false,
    browser_spellcheck : true,
    branding: false,
    plugins: [
        "hr advlist code mention nonbreaking autolink autoresize lists charmap preview searchreplace code fullscreen insertdatetime powerpaste textcolor colorpicker table uploadimage link"
    ],
    toolbar: '  undo redo code hr  styleselect uploadimage link | bold italic underline | fontselect  fontsizeselect | forecolor backcolor | alignleft aligncenter alignright alignjustify link image | numlist bullist outdent indent  | table |  searchreplace|   fullscreen ',

    font_formats:'Andale Mono=andale mono,times;Arial=arial,helvetica,sans-serif;Arial Black=arial black,avant garde;Book Antiqua=book antiqua,palatino;Comic Sans MS=comic sans ms,sans-serif;Courier New=courier new,courier;Georgia=georgia,palatino;Helvetica=helvetica;Impact=impact,chicago;Symbol=symbol;Tahoma=tahoma,arial,helvetica,sans-serif;Terminal=terminal,monaco;Times New Roman=times new roman,times;Trebuchet MS=trebuchet ms,geneva;Verdana=verdana',

    fontsize_formats: '8pt 10pt 12pt 14pt 18pt 24pt 36pt',
    // paste_retain_style_properties : "all",
    // paste_strip_class_attributes : "none",
    style_formats: [
        {
            title: 'Image Left',
            selector: 'img',
            styles: {
                'float': 'left',
                'margin': '0 10px 0 10px'
            }
        },
        {
            title: 'Image Right',
            selector: 'img',
            styles: {
                'float': 'right',
                'margin': '0 0 10px 10px'
            }
        }
    ],
    style_formats_merge: true,
    menubar:false,
    statusbar: true,
    mentions: {
        delay: 0,
        items: 50,
        source: function (query, process, delimiter) {
            
            var id_site = $("#id_site").val();
            var cmp_id =   $("#cmp_id").val();
            var cmp_tipo = $("#cmp_tipo").val();

            
            var url = './ajax/campaign/ajax_mention_cmp.php';
         
            // When using multiple delimiters you can alter the query depending on the delimiter used
            if (delimiter === '@') {
            $.getJSON(url,{ 'id_site':id_site, 'cmp_id':cmp_id, 'cmp_tipo':cmp_tipo } ,function (data) {
                //call process to show the result
                console.log(data)
                process(data)
            });
            }
        }
    },

});



$("#save_template_correo").on('click',function(){
    
    var template_subject = $("#subject").val();
    var template_email = btoa(tinyMCE.activeEditor.getContent());
    var id_email = $("#id_email").val();
    
    var id_site = $("#id_site").val();
    var cmp_id =   $("#cmp_id").val();
    var cmp_tipo = $("#cmp_tipo").val();


    var url = './ajax/campaign/ajax_save_template_email.php';

    $.ajax({
        type:'post',
        url: url,
        data: {
            'template_subject':template_subject,
            'template_email':template_email,
            'id_site':id_site,
            'cmp_id':cmp_id,
            'cmp_tipo':cmp_tipo,
            'id_email':id_email
        },
        dataType: 'json',
        beforeSend:function(){
            
        },
        success: function(data){
            if(data.success){
                
                alertify.notify(data.success, 'warning', 3, function(){  console.log('dismissed'); });
                location.reload();

            }else {

                if(data.error){
                    alertify.error(data.error);
                }else {
                    alertify.error(data.db);
                }
                
            }    
        },
        complete: function(){
            
        }
    });			
});




$("#update_template_correo").on('click',function(){
    
    var template_subject = $("#subject").val();
    var template_email = btoa(tinyMCE.activeEditor.getContent());
    var id_site = $("#id_site").val();
    var id_email = $("#id_email").val();
    var cmp_id =   $("#cmp_id").val();
    var cmp_tipo = $("#cmp_tipo").val();

    console.log('test');

    var url = './ajax/campaign/ajax_update_template_email.php';

    $.ajax({
        type:'post',
        url: url,
        data: {
            'template_subject':template_subject,
            'template_email':template_email,
            'id_site':id_site,
            'cmp_id':cmp_id,
            'cmp_tipo':cmp_tipo,
            'id_email':id_email
        },
        dataType: 'json',
        beforeSend:function(){
            
        },
        success: function(data){

            console.log(data)

            if(data.success){
                
                alertify.notify(data.success, 'warning', 3, function(){  console.log('dismissed'); });

            }else {

                if(data.error){
                    alertify.error(data.error);
                }else {
                    alertify.error(data.db);
                }
                
            }
                  
        },
        complete: function(){
            
        }
    });			
});
