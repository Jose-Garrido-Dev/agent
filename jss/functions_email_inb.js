/**
*  Funcion que adjunta firma y cuerpo del mensaje dentro del editor
*/

function mostrarCuerpoCorreo(idemail,sitio,qname)
{
      $("#getIdEmail").val(idemail);
      $("#qnameEmail").val(qname);
      $("#sitioEmail").val(sitio);

      var firma = retornaFirmaCorreo(sitio,qname);
      var cuerpo_encode = retornaCuerpoCorreo(idemail);
      var cuerpo = atob(cuerpo_encode);
      var fecha_correo = retornaFechaCorreo(idemail);
      var from_correo = retornaFromCorreo(idemail);
      var subject_correo = retornaSubjectCorreo(idemail, 'inb');
      var to_correo = retornaToCorreo(idemail,'inb');
            var body = '<br><br><p></p> '
       tinyMCE.activeEditor.setContent("<br><br><p>"+firma+"</p> <hr><b>De: </b> "+ from_correo +"<br><b> Enviado el: </b> </br>"+fecha_correo +"<br><b>Para:</b> "+to_correo+" <br><b> Asunto: </b>" + subject_correo +"<br><br>"+ cuerpo );
}

/**
*  Ver el correo en cola seleccionado en el lado derecho de la pantalla
*/
function viewEmail(idemail,idagente){
      $.ajax({
          data:  {'idemail' : idemail, 'idagente': idagente},
          url:   'ajax/ajax_email_inb_view.php',
          dataType: 'html',
          type:  'post',
          success: function (response) {
              $("#email").html(response);
          },
          error: function(xhr,reponse2) {
              console.log(response2);
          }
      });
}

/**
*  Ver el correo pendiente seleccionado en el lado derecho de la pantalla
*/

function viewEmailPendiente(idemail,idagente){

    $.ajax({
        data:  {'idemail' : idemail, 'idagente': idagente},
        url:   'ajax/ajax_email_inb_pendiente.php',
        dataType: 'html',
        type:  'post',
        success:  function (response) {
            $('#email').fadeIn(1000).html(response);
        },
        error: function (xhr,response2) {
            console.log(xhr,response2);
        }
    });
  }
  /**
  *  Ver el correo en estado respondiendo en el lado derecho de la pantalla
  */
  function viewEmailRespondiendo(idemail,idagente){

      $.ajax({
          data:  {'idemail' : idemail, 'idagente': idagente},
          url:   'ajax/ajax_email_inb_respondiendo.php',
          dataType: 'html',
          type:  'post',
          success:  function (response) {
              $('#email').fadeIn(1000).html(response);
          },
          error: function (xhr,response2) {
              console.log(response2);
          }
      });
  }

  /**
  *  Función de boton respoder correo
  */
  function respondeCorreo(idemail,idagente,sitio,qname,tipo){
         $.ajax({
             data:  {'idemail' : idemail,'idagente' : idagente, 'sitio': sitio, 'qname': qname },
             url:   'ajax/ajax_email_inb_respondecorreo.php',
             type:  'post',
             success:  function (response) {
                if (response){
                     location.href ="./email_inb_resp.php?idemail="+response+"&tipo="+tipo;
                }
             },
             error: function(xhr,response2){
                console.log(response2);
             }
        });
  }


  function respondeCorreo2(idemail,idagente,sitio,qname){
         $.ajax({
             data:  {'idemail' : idemail,'idagente' : idagente, 'sitio': sitio, 'qname': qname },
             url:   'ajax/ajax_email_inb_respondecorreo2.php',
             type:  'post',
             success:  function (response) {
                if (response){
                     location.href ="./email_inb_resp.php?idemail="+response+"";
                }
             },
             error: function(xhr,response2){
                console.log(response2);
             }
        });
  }


  /**
  *  Dejar correo en estado pendiente y mostrar el tab pendiente en pantalla.
  */
  function pendienteCorreo(idemail,idagente,sitio,qname) {

        $.ajax({
            data:  {'idemail' : idemail,'idagente' : idagente, 'sitio': sitio, 'qname': qname },
            url:   'ajax/ajax_email_inb_dejarpendiente.php',
            type:  'post',
            success:  function (response) {

                console.log(response);
                if (response){
					if (response == 0) {
						alert("CORREO NO SE ENCUENTRA ACTUALMENTE EN ESTADO EN COLA");
					}
                    location.href ="./email_inb.php?tab=2";
                }
            },
            error: function(xhr, ajaxOptions, thrownError){
                console.log(xhr.responseText);
            }
        });
  }

  /**
  *  Retomar el correo en estado respondiendo..
  */

  function retomarCorreo(idemail,tipo){
       window.open('./email_inb_resp.php?idemail='+idemail+'&tipo='+tipo,'_blank');
  }

  /**
  *  Devolver un correo en estado pendiente, nuevamente a la cola.
  */
  function devolverColaCorreo(idemail,idagente,sitio,qname) {
        $.ajax({
            data:  {'idemail' : idemail,'idagente' : idagente, 'sitio': sitio, 'qname': qname },
            url:   'ajax/ajax_email_inb_devolvercolacorreo.php',
            type:  'post',
            success:  function (response) {
                if (response){
					if (response == 0) {
						alert("CORREO NO SE ENCUENTRA ACTUALMENTE EN ESTADO PENDIENTE");
					}
                    location.href ="./email_inb.php"
                }
            },
            error: function(xhr,response2){
                console.log(response2);
            }
        });
  }
  /**
  *  Mostrar paginacion en vista de correos en cola, lado izquierdo.
  */
  function verPaginacionEncola(page){
        var current_page_encola = page
        $.ajax({
            url:   './ajax/ajax_email_inb.php',
            data:  {'current_page_encola': current_page_encola },
            type:  'POST',
            success:  function (response) {
                $('#emailsEncola').empty();
                $('#email').empty();
                var array = eval(response);

                $('#emailsEncola').html(array[0]);
                $('#paginationEncola').html(array[1]);
            }
        });
  }

  /**
  *  Mostrar paginacion en vista de correos pendientes, lado izquierdo
  */

  function verPaginacionPendiente(page){
      var current_page_pendiente = page;
      $.ajax({
          url: './ajax/ajax_email_inb.php',
          data: {'current_page_pendiente': current_page_pendiente},
          type: 'POST',
          success: function (response) {
              $('#emailsPendientes').empty();
              $('#email').empty();
              var array = eval(response);
              $('#emailsPendientes').html(array[2]);
              $('#paginationPendientes').html(array[3]);
          },
          error: function(xhr,response2){
              console.log(response2);
          }
      });
  }

  /**
  *  Ver paginacion en vista correos respondiendo, lado izquierdo.
  */
  function verPaginacionRespondiendo(page){
      var current_page_respondiendo = page;
      $.ajax({
          url:   './ajax/ajax_email_inb.php',
          data:  {'current_page_respondiendo': current_page_respondiendo},
          type:  'POST',
          success:  function (response) {
              $('#emailsRespondiendo').empty();
              $('#email').empty();
              var array = eval(response);
              $('#emailsRespondiendo').html(array[4]);
              $('#paginationRespondiendo').html(array[5]);
          },
          error: function(xhr,response2){
              console.log(response2);
          }
      });
  }

/**
 *  Ver paginacion en vista correos respondiendo, lado izquierdo.
 */
function verPaginacionSalida(page){
    var current_page_salida = page;
    $.ajax({
        url:   './ajax/ajax_email_inb.php',
        data:  {'current_page_salida': current_page_salida},
        type:  'POST',
        success:  function (response) {
            $('#emailsSalida').empty();
            $('#email').empty();
            var array = eval(response);
            $('#emailsSalida').html(array[6]);
            $('#paginationSalida').html(array[7]);
        },
        error: function(xhr,response2){
            console.log(response2);
        }
    });
}


  /**
  *  Funcion para imprimir un correo.
  */
  function imprimirCorreo(idemail){
        var nombreAgente = '<?php echo $sEjecutivo; ?>';
        window.open("email_print.php?idemail="+idemail+"&ejecutivo="+nombreAgente+"");
  }

  /**
   * Retorna Firma de Agente
   * v.1
  */

  function retornaFirmaCorreo(sitio,qname) {
      return JSON.parse($.ajax({
          url:   'ajax/ajax_signature.php',
          type: 'POST',
          dataType: 'json',
          async:false,
          data:{'sitio':sitio, 'qname':qname},
          success:  function (data) {
              return data;
          }
      }).responseText);
  }

  /**
   * Retorna Cuerpo del correo
   * v.1
  */

  function retornaCuerpoCorreo(idemail) {

    return JSON.parse($.ajax({
        url:   'ajax/ajax_acuse_body.php',
        type: 'POST',
        dataType: 'json',
        async:false,
        data:{'idemail':idemail},
        success:  function (data) {

            return data;
        }

    }).responseText);

  }

  // funcion para reenviar correo.
  
  function reenviar(idemail){
      window.location.href = "email_outbound.php?inb=reenvio&idemail="+idemail;
  }


  function retornaFechaCorreo(idemail) {

                return JSON.parse($.ajax({
                    url:   'ajax/ajax_acuse_fecha.php',
                    type: 'POST',
                    dataType: 'html',
                    async:false,
                    data:{'idemail':idemail},
                    success:  function (data) {
                        console.log(data)
                        return data;
                    }

                }).responseText);

            }

  function retornaFromCorreo(idemail) {

      return JSON.parse($.ajax({
          url:   'ajax/ajax_acuse_from.php',
          type: 'POST',
          dataType: 'html',
          async:false,
          data:{'idemail':idemail},
          success:  function (data) {
              console.log(data)
              return data;
          }

      }).responseText);

  }


function retornaSubjectCorreo(idemail,inb) {
    return JSON.parse($.ajax({
        url:   'ajax/ajax_return_subject.php',
        type: 'POST',
        dataType: 'html',
        async:false,
        data:{'idemail':idemail,'inb':inb},
        success:  function (data) {
            return data;
        }

    }).responseText);

}

function retornaToCorreo(idemail,inb) {

    return JSON.parse($.ajax({
        url:   'ajax/ajax_acuse_to.php',
        type: 'POST',
        dataType: 'html',
        async:false,
        data:{'idemail':idemail,'inb':inb},
        success:  function (data) {

            return data;
        }

    }).responseText);

}
