async function cargarMenu() {
    try {
        const res = await fetch('menu.php');
        const data = await res.json();
        const sidebar = document.getElementById('sidebar');

        if (!data.success) {
            sidebar.textContent = 'No autorizado';
            return;
        }
        let html = '<ul>';
        data.menu.forEach(item => {
            html += `<li><a href="${item.href}">${item.text}</a></li>`;
        });
        html += '</ul>';
        sidebar.innerHTML = html;
    } catch {
        document.getElementById('sidebar').textContent = 'Error al cargar menú';
    }
}

cargarMenu();

// Agregar confirmación al formulario después de que el DOM esté listo
document.addEventListener('DOMContentLoaded', function() {
    const form = document.getElementById('formCaptura');
    if (form) {
        form.addEventListener('submit', function(event) {
            if (!confirm('¿Desea guardar los datos?')) {
                event.preventDefault();
            }
        });
    }
});