<nav class="navbar navbar-expand-lg navbar-light bg-white border-bottom px-4 shadow-sm">
    <div class="d-flex align-items-center">
        <button class="btn btn-primary-pas" id="menu-toggle"><i class="fa-solid fa-bars"></i></button>
        <span class="navbar-brand ms-3 fw-bold text-dark-pas">Sistema de Inventario de Alimentos PAS</span>
    </div>
    <div class="ms-auto d-flex align-items-center">
        <div class="text-end me-3 d-none d-md-block">
            <small class="d-block text-muted" id="liveClock">Sincronizando reloj...</small>
            <span class="fw-bold text-dark"><?php echo $_SESSION['usuario_pas']['nombre']; ?></span>
            <span class="badge bg-primary-pas d-block text-xs mt-1"><?php echo $_SESSION['usuario_pas']['rol']; ?></span>
        </div>
        <img src="https://ui-avatars.com/api/?name=<?php echo urlencode($_SESSION['usuario_pas']['nombre']); ?>&background=0F172A&color=fff" class="rounded-circle border" width="45" height="45" alt="Avatar">
    </div>
</nav>

<script>
function updateClock() {
    const now = new Date();
    document.getElementById('liveClock').innerText = now.toLocaleString('es-SV', { timeZone: 'America/El_Salvador' });
}
setInterval(updateClock, 1000);
window.addEventListener('DOMContentLoaded', updateClock);
</script>