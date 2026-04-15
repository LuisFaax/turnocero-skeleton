/**
 * TurnoCero Starter Kit — JavaScript
 *
 * Funcionalidades:
 * 1. Toggle sidebar (desktop: mini mode, mobile: slide)
 * 2. Escape key cierra sidebar en mobile
 * 3. Reloj en vivo en el topbar
 */

/**
 * Toggle del sidebar.
 * En desktop (>1024px): alterna entre ancho completo y mini (solo iconos).
 * En mobile (<=1024px): slide in/out con overlay.
 */
window.toggleSidebar = function () {
    const sidebar = document.getElementById('sidebar');
    const overlay = document.getElementById('overlay');
    const mode = document.body.dataset.nav;

    // En modo "top" (menú horizontal), no hay sidebar que toglear
    if (mode === 'top') return;

    if (window.innerWidth <= 1024) {
        sidebar.classList.toggle('open');
        overlay?.classList.toggle('hidden');
    } else {
        sidebar.classList.toggle('mini');
    }
};

// Cerrar sidebar con Escape en mobile
document.addEventListener('keydown', function (e) {
    if (e.key === 'Escape' && window.innerWidth <= 1024) {
        document.getElementById('sidebar')?.classList.remove('open');
        document.getElementById('overlay')?.classList.add('hidden');
    }
});

// Reloj en vivo (actualiza cada 30 segundos)
document.addEventListener('DOMContentLoaded', function () {
    const clock = document.getElementById('live-clock');
    if (clock) {
        const update = () => {
            clock.textContent = new Date().toLocaleTimeString('es-MX', {
                hour: '2-digit',
                minute: '2-digit',
            });
        };
        update();
        setInterval(update, 30000);
    }
});
