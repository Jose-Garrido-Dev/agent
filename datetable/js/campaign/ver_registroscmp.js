$(document).ready(function() {


    $('a[href^="#"]').click(function() {
        var destino = $(this.hash);
        if (destino.length == 0) {
          destino = $('a[name="' + this.hash.substr(1) + '"]');
        }
        if (destino.length == 0) {
          destino = $('html');
        }
        $('html, body').animate({ scrollTop: destino.offset().top }, 500);
        return false;
    });
   
        var btn = $('#upbutton');
      
        $(window).scroll(function() {
          if ($(window).scrollTop() > 300) {
            btn.css("display", "block");
          } else {
            btn.css("display", "none");
            
          }
        });
      
        btn.on('click', function(e) {
          e.preventDefault();
          $('html, body').animate({scrollTop:0}, '300');
        });
      
      

 
    $('#sismatable').dataTable( {
            "responsive": true,
            "processing": true,
            "pageLength": 15,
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


    $('#tableemail').dataTable( {
            "responsive": true,
            "processing": true,
            "pageLength": 15,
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

    $('#tablesms').dataTable( {
            "responsive": true,
            "processing": true,
            "pageLength": 15,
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


