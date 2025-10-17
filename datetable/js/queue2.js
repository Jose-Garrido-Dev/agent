const añadirHabilidad = (habilidad) => {
    let porciones = habilidad.split('_');
    let id = porciones[0];
    let nombre = porciones[1];
    if (habilidad != '1') {
        if ($(`#${habilidad}`).length > 0) {
            alert(`La habilidad ${nombre} ya existe`);
        } else {
            var contenedor = `
        <div align="left" class="motivo" id="${habilidad}">
          <span class="Estilo4">${nombre}</span>
          <img src="imagenes/eliminar.png" class="imgEliminar" width="16" height="16" border="0" onclick="eliminarHabilidad('${habilidad}')">
          <input type="hidden" name="habilidad[]" value="${nombre}">
        </div>`;
            $('#contenedor_habilidad').append(contenedor);
        }
    }
}
const eliminarHabilidad = (habilidad) => {
    $(`#${habilidad}`).remove();
}

const añadirIdioma = (idioma) => {
    let porciones = idioma.split('_');
    let id = porciones[0];
    let nombre = porciones[1];
    if (idioma != '1') {
        if ($(`#${idioma}`).length > 0) {
            alert(`El idioma ${nombre} ya existe`);
        } else {
            var contenedor = `
        <div align="left" class="motivo" id="${idioma}">
          <span class="Estilo4">${nombre}</span>
          <img src="imagenes/eliminar.png" class="imgEliminar" width="16" height="16" border="0" onclick="eliminarIdioma('${idioma}')">
          <input type="hidden" name="idioma[]" value="${nombre}">
        </div>`;
            $('#contenedor_idioma').append(contenedor);
        }
    }
}
const eliminarIdioma = (idioma) => {
    $(`#${idioma}`).remove();
}