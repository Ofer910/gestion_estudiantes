document.addEventListener('DOMContentLoaded', function () {

    // Obtener todos los botones de eliminar
    var botones = document.querySelectorAll('.btn-delete');

    // Recorrerlos y agregar evento
    for (var i = 0; i < botones.length; i++) {
        botones[i].addEventListener('click', function(e) {

            var confirmacion = confirm('¿Seguro que deseas eliminar este estudiante?');

            if (!confirmacion) {
                e.preventDefault(); // Cancela la acción
            }

        });
    }

});