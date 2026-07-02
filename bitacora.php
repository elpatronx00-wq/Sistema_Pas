<?php
if (!isset($_SESSION["usuario_pas"])) { header("Location: index.php"); exit(); }
$db = Database::conectar();
$logs = $db->query("SELECT * FROM bitacora ORDER BY id DESC LIMIT 50")->fetchAll();
?>
<div class="card shadow-sm p-4 animate__animated animate__fadeIn">
    <h4 class="fw-bold text-dark-pas mb-4"><i class="fa-solid fa-clock-rotate-left me-2 text-danger"></i>Bitácora de Seguridad del Sistema</h4>
    <div class="table-responsive">
        <table class="table table-sm table-striped align-middle table-pas">
            <thead class="table-dark">
                <tr>
                    <th>Fecha / Hora</th>
                    <th>Usuario</th>
                    <th>Acción Ejecutada</th>
                    <th>IP Origen</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach($logs as $l): ?>
                <tr>
                    <td><small class="fw-bold text-secondary"><?php echo $l['fecha_hora'] ?? date('Y-m-d H:i'); ?></small></td>
                    <td><span class="badge bg-dark-pas"><?php echo $l['usuario']; ?></span></td>
                    <td class="text-start text-xs"><?php echo $l['accion']; ?></td>
                    <td><code><?php echo $l['ip']; ?></code></td>
                </tr>
                <?php endforeach; ?>
                <?php if(count($logs) == 0): ?>
                    <tr><td colspan="4" class="text-muted">No hay movimientos registrados hoy en la escuela.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>