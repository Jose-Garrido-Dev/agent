const cancelar = (sitio) => {
    window.location = "./horarios.php?id_site=" + sitio;
}


/* COPIA N-N */
const copiarNN = () => {
    let data = $('#copiar_nn').val();
    let data2 = data + '/true';
    let porciones = data.split(',');
    let parametros = {
        'nombrecola': porciones[0],
        'sitio': porciones[1],
        'valor': porciones[2],
        'dia': porciones[3]
    }
    $(`#${porciones[4]}`).addClass('horario_nnfocus');
    $(`#${porciones[4]}`).addClass('animate__animated animate__flash animate__infinite');
    $('#copiar_nn').val(data2);
}
const pegarNN = () => {
    let data1 = $('#pegar_nn').val();
    let data2 = $('#copiar_nn').val();

    let porcionesPegar = data1.split(',');
    let porcionesCopiar = data2.split(',');
    let sitio = porcionesPegar[1];
    let parametros = {
        'nombrecola': porcionesPegar[0],
        'id_site': porcionesPegar[1],
        'valor': porcionesCopiar[2],
        'dia': porcionesPegar[3]
    }
    $.post("ajax/horarios/ajax_buscarHorarioNN.php", parametros).done(function(response) {
        if (response == 22) {
            let porciones = porcionesPegar[0].split('_');
            Swal.fire({
                title: `La cola ${porciones[1]}_${porciones[2]}, ya tiene horario en el dia ${porcionesPegar[3]}.`,
                text: "¿Deseas reemplazar el registro actual?",
                icon: 'warning',
                customClass: 'Estilo3',
                width: '300px',
                showCancelButton: true,
                confirmButtonColor: '#ffac47',
                cancelButtonColor: '#9C979F',
                confirmButtonText: 'Si, reemplázalo',
                cancelButtonText: 'Cancelar'
            }).then((result) => {
                if (result.isConfirmed) {
                    $.post("ajax/horarios/ajax_actualizarHorariosNN.php", parametros).done(function(response2) {
                        window.location = "./horarios.php?id_site=" + sitio;
                    });
                } else {
                    window.location = "./horarios.php?id_site=" + sitio;
                }
            })
        } else if (response == 21) {
            $.post("ajax/horarios/ajax_actualizarHorariosNN.php", parametros).done(function(response2) {
                window.location = "./horarios.php?id_site=" + sitio;
            });
        }
    });
}

/* COPIA MASIVA */
const pegar = (nombrecola, sitio) => {
    let parametros = {
        'nombrecola': nombrecola,
        'id_site': sitio
    };
    console.log(parametros);
    $.post("ajax/horarios/ajax_buscarHorarios.php", parametros).done(function(response) {
        console.log(response);
        if (response == 22) {
            let porciones = nombrecola.split('_');
            Swal.fire({
                title: `La cola ${porciones[1]}_${porciones[2]}, ya contiene horarios asignados!.`,
                text: "¿Deseas reemplazar el registro actual?",
                icon: 'warning',
                customClass: 'Estilo3',
                width: '300px',
                showCancelButton: true,
                confirmButtonColor: '#ffac47',
                cancelButtonColor: '#9C979F',
                confirmButtonText: 'Si, reemplázalo',
                cancelButtonText: 'Cancelar'
            }).then((result) => {
                if (result.isConfirmed) {
                    $.post("ajax/horarios/ajax_actualizarHorarios.php", parametros).done(function(response2) {
                        window.location = "./horarios.php?id_site=" + sitio;
                    });
                } else {
                    window.location = "./horarios.php?id_site=" + sitio;
                }
            })
        } else if (response == 21) {
            $.post("ajax/horarios/ajax_actualizarHorarios.php", parametros).done(function(response2) {
                window.location = "./horarios.php?id_site=" + sitio;
            });
        }
    });
}
const copiar = (nombrecola, sitio) => {
    let parametros = {
        'nombrecola': nombrecola,
        'id_site': sitio
    };
    console.log(parametros);
    $.post("ajax/horarios/ajax_copiarhorarios.php", parametros).done(function(response2) {
        $('#copiar_mm').val(response2);
        console.log(response2);
    });
}

const load_js_cm = () => {
    var head = document.getElementsByTagName('head')[0];
    var script = document.createElement('script');
    script.src = 'js/horarios.js';
    head.appendChild(script);
}