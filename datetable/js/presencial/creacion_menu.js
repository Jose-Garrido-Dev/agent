$(document).ready(function() {
    /* LIMPIAR MODAL */
    $('#editWebService').on('hidden.bs.modal', function() {
        $('#ws_content').empty();
    });
    $('#editValidacion').on('hidden.bs.modal', function() {
        $('#contenido_var').empty();
    });
    $('#AgregarOpcion').on('hidden.bs.modal', function() {
        $('#texto').val('');
    });
    $('#AgregarVariable').on('hidden.bs.modal', function() {
        $('#nombre').val('');
        $('#titulo').val('');
        $('#mensaje').val('');
        $('#largo').val('');
        $('#result').html('');
    });
    $('#editDerivacion').on('hidden.bs.modal', function() {
        $('#content_dev').empty();
    });
    $('#AgregarValidacion').on('hidden.bs.modal', function() {
        $('#var_multi').empty();
        $('#nombre_val').val('');
        $('#url').val('');
    });

    //Toggle ul li menu
    $('span,i.tree-toggler').click(function() {
        $(this).parent().children('ul.tree').toggle(300);
    });

    //Toggle +,-
    $('.far').addClass('fa-minus-square').click(function() {
        $(this).toggleClass("fa-minus-square fa-plus-square");
    });

    $("a.text_menu").click(function(event) {
        event.preventDefault();
        var href = $(this).attr('href');
        var text = $(this).text();
        let badge = href.split('#');
        $(".valor").val(href);
        console.log(href);
        let d = text.replace("Eliminar", "" );
        let e = d.replace('Editar', '');
        $('#badgeOptionSelected').val(badge[1]);
        $('#badgeOptionSelected').text(e);
    });
    
    /* OPCIONES VALIDACION Y DERIVACION */
    $(".op").hover(function() {
        var href = $(this).attr('href');
        var tipo = $(this).attr('value');
        var modalEdit = "";
        var span = "";
        var fun = "";
        if (tipo == 2) {
            modalEdit = "editValidacion";
            fun = "editar";
            span = "span1";
        } else if (tipo == 3) {
            modalEdit = "editDerivacion";
            span = "span3";
            fun = "editarDN";
        }
        console.log(tipo)
        var op = `
        <table id="opciones" style="position: absolute; display: inline-block; margin-top: -0.3rem!important;">
            <tr>
                <td><span id="span" style="padding-left:40px;"></span></td>
                <td>
                  <form>
                    <input class="valor" name="valor" value="` + href + `" id="val_edit" type="hidden">
                    <input class="valor" name="valor" value="` + tipo + `" id="tipo_edit" type="hidden">
                    <button type="button" class="btn btn-warning btn-modal-omega-grey btn-sm px-2 py-1 mx-1" style="border-radius: 2rem!important;" id="` + span + `" data-toggle="modal" data-target="#` + modalEdit + `" onclick="` + fun + `($('#val_edit').val(),$('#tipo_edit').val());return false;">
                        <i style="color:#fff;" class="fas fa-pencil-alt"></i> Editar
                    </button>
                  </form>
                </td>
                <td>
                  <form>
                    <input class="valor" name="valor" value="` + href + `" id="val_deleted" type="hidden">
                    <button type="button" class="btn btn-outline-grey btn-cancel-grey btn-sm px-2 py-1 mx-1" style="border-radius: 1rem!important;border:1px solid!important" id="span2" onclick="borrar($('#val_deleted').val());return false;">
                        <i class="far fa-trash-alt"></i> Eliminar
                    </button>
                  </form>
                </td>
            </tr>
        </table>`;
        event.preventDefault();
        $(this).append(op);
    }, function() {
        $("#opciones").detach();
    });

    /* OPCIONES BOTON*/
    $("a.op2").hover(function() {
        var href = $(this).attr('href');
        var op = `
        <table id="opciones" style="display: inline-flex; position: absolute; margin-top: -0.7rem!important;">
            <tr>
                <td><span id="span" style="padding-left:40px;"></span></td>
                <td>
                <form>
                    <input class="valor" name="valor" value="` + href + `" id="val_deleted" type="hidden">
                    <button type="button" class="btn btn-outline-grey btn-cancel-grey btn-sm px-2 py-1 mx-1" style="border-radius: 1rem!important;border:1px solid!important;" id="span2"
                    onclick="borrar($('#val_deleted').val());return false;">
                        <i class="far fa-trash-alt"></i> Eliminar
                    </button>
                </form>
                </td>
            </tr>
        </table>
        `;
        event.preventDefault();
        $(this).append(op);
    }, function() {
        $("#opciones").detach();
    });

    //EDITAR MODAL WEBSERVICES
    $("a.op3").hover(function() {
        var href = $(this).attr('href');
        var tipo = $(this).attr('value');
        var op = `
        <table id="opciones" style="display: inline-flex; position: absolute; margin-top: -0.5rem!important;">
            <tr>
                <td><span id="span" style="padding-left:40px;"></span></td>
                <td>
                  <form>
                    <input class="valor" name="valor" value="` + href + `" id="val_edit" type="hidden">
                    <input class="valor" name="valor" value="` + tipo + `" id="tipo_edit" type="hidden">
                    <button type="button" class="btn btn-warning btn-modal-omega-grey btn-sm px-2 py-1 mx-1" style="border-radius: 2rem!important;" data-toggle="modal" data-target="#editWebService" 
                    onclick="editarWS($('#val_edit').val(),$('#tipo_edit').val());return false;">
                        <i style="color:#fff;" class="fas fa-pencil-alt"></i> Editar
                    </button>
                  </form>
                </td>
                <td>
                <form>
                    <input class="valor" name="valor" value="` + href + `" id="val_deleted" type="hidden">
                    <button type="button" class="btn btn-outline-grey btn-cancel-grey btn-sm px-2 py-1 mx-1" style="border-radius: 1rem!important;border:1px solid!important;" id="span2"
                    onclick="borrar($('#val_deleted').val());return false;">
                        <i class="far fa-trash-alt"></i> Eliminar
                    </button>
                </form>
                </td>
            </tr>
        </table>
        `;
        event.preventDefault();
        $(this).append(op);
    }, function() {
        $("#opciones").detach();
    });
    $("a.text_menu").focus(function() {
        $("#opciones").detach();
    });
});