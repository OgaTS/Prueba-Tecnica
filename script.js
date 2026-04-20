
document.addEventListener("DOMContentLoaded", function(){


    const formulario = document.getElementById('formularioBodega');
    formulario.addEventListener('submit', function(evento){
        
        const codigo = document.getElementById('codigo').value;
        const nombre = document.getElementById('nombre').value;
        const direccion = document.getElementById('direccion').value;
        const dotacion = document.getElementById('dotacion').value;

        const encargadosSeleccionados = document.querySelectorAll('input[name="encargados[]"]:checked')

        if(encargadosSeleccionados.length === 0){
            evento.preventDefault();
            alert("Debe de agregar almenos un encargado a esta nueva bodega");
            return;
        }

        console.log("Enviando Bodega:", codigo, nombre);
    });

});

function cambiarEstado() {
    const estadoSeleccionado = document.getElementById('estado').value;
    const filas = document.querySelectorAll('.fila-bodega');

    console.log(filas.length)

    if(filas.length > 0 ){
        filas.forEach(fila => {
            const estadoFila = fila.getAttribute('data-estado');

            if (estadoSeleccionado === 'ambos') {
                fila.style.display = '';
            } else if (estadoFila === estadoSeleccionado) {
                fila.style.display = '';
            } else {
                fila.style.display = 'none';
            }
        });
    }else{
        alert('No hay base de datos registradas actualmente.')
    }
}