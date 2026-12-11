/**
 Function-Nav-Bar Responsive
 */
let btn = document.getElementById("hamburguesa")
btn.addEventListener("click", () => {
    let nav_bar = document.getElementById("nav-bar-responsive")
    nav_bar.classList.toggle("activo")
})
    
const modal = document.getElementById('modalConfirmacion');

function abrirModal(url, nombre) {
    document.getElementById('nombreRegistro').textContent = nombre;
    document.getElementById('btnEliminar').href = url;
    modal.style.display = 'flex';
}

function cerrarModal() {
    modal.style.display = 'none';
}

// Cerrar al hacer clic fuera del modal
modal.addEventListener('click', function(event) {
    if (event.target === modal) {
        cerrarModal();
    }
});

// Cerrar con tecla Escape
document.addEventListener('keydown', function(event) {
    if (event.key === 'Escape') {
        cerrarModal();
    }
});
   