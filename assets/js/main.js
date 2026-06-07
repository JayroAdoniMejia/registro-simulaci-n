// Solo para mostrar alertas de confirmación
document.addEventListener('DOMContentLoaded', function() {
    const cancelButtons = document.querySelectorAll('form button[name="cancelar"]');
    cancelButtons.forEach(btn => {
        btn.addEventListener('click', function(e) {
            if(!confirm('¿Está seguro de cancelar esta matrícula?')) {
                e.preventDefault();
            }
        });
    });
});