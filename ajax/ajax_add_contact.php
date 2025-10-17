<?php  
$idagente = $_POST['idagente'];
?>
<form class="form-horizontal">

    <div class="form-group">
        <label class="col-xs-2 control-label">Nombres</label>
        <div class="col-xs-10">
            <input type="text" class="form-control" id="addNombres">
        </div>
    </div>
    <div class="form-group">
        <label class="col-xs-2 control-label">Apellidos</label>
        <div class="col-xs-10">
            <input type="text" class="form-control" id="addApellidos">
        </div>
    </div>
    <div class="form-group">
        <label class="col-xs-2 control-label">Correo</label>
        <div class="col-xs-10">
            <input type="text" class="form-control" id="addCorreo">
        </div>
    </div>

    <div class="form-group">
        <div class="col-xs-12 text-right ">
            <button type="button" class="btn btn-danger" id="closeAddContact">Cerrar</button>
            <button type="button" class="btn btn-default" id="contactoAdd">Agregar Contacto</button>
        </div>
    </div>
</form>

<script>
    $('#closeAddContact').on('click',function(){
        $('#formAddContact').empty();
        $('#formAddContactb').empty();
        $('#formAddContactc').empty();
    })

    $('#contactoAdd').on('click',function() {
        var idagente = '<?php echo $idagente; ?>';
        var nombres = $('#addNombres').val();
        var apellidos = $('#addApellidos').val();

        var correo = $('#addCorreo').val();
        $.ajax({

            url: './ajax/ajax_save_contacto.php',
            data: {'nombres': nombres, 'apellidos': apellidos, 'correo': correo, 'idagente':idagente},
            type: 'POST',
            success: function (response) {
                if (response == 1) {
                    console.log('Insertado')
                    $('#formAddContact').empty();
                    $('#formAddContactb').empty();
                    $('#formAddContactc').empty();
                    $('#paraEmail').empty();
                    $('#ccEmail').empty();
                    $('#ccoEmail').empty();
                    listaContactos();
                }
            }

        })
    })
</script>