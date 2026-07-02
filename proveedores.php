<?php
if (!isset($_SESSION["usuario_pas"])) { 
    header("Location: index.php"); 
    exit(); 
}
$db = Database::conectar();

// PROCESAR INSERCIÓN DE NUEVO PROVEEDOR
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['nuevo_proveedor'])) {
    $nombre = $_POST['nombre'];
    $telefono = $_POST['telefono'];

    // CORRECCIÓN: Quitamos 'direccion' de la consulta SQL para evitar el error 1054
    $ins = $db->prepare("INSERT INTO proveedores (nombre, telefono) VALUES (?, ?)");
    if ($ins->execute([$nombre, $telefono])) {
        
        // Registrar en bitácora la creación del proveedor
        $accion = "Se creó un nuevo proveedor en el sistema: " . $nombre;
        $db->prepare("INSERT INTO bitacora (usuario, accion, ip, navegador) VALUES (?, ?, ?, ?)")
           ->execute([$_SESSION['usuario_pas']['username'], $accion, $_SERVER['REMOTE_ADDR'], $_SERVER['HTTP_USER_AGENT']]);
           
        echo "<script>alert('Proveedor registrado exitosamente.'); window.location='index.php?view=proveedores';</script>";
        exit();
    }
}

// Obtener el listado actualizado de proveedores de la base de datos
$proveedores = $db->query("SELECT * FROM proveedores ORDER BY id DESC")->fetchAll();
?>

<div class="row g-4 animate__animated animate__fadeIn">
    <div class="col-md-4">
        <div class="card shadow-sm p-4">
            <h5 class="fw-bold text-dark-pas mb-3"><i class="fa-solid fa-plus me-2 text-primary"></i>Añadir Proveedor</h5>
            <form method="POST" action="index.php?view=proveedores">
                <input type="hidden" name="nuevo_proveedor" value="1">
                <div class="mb-3">
                    <label class="form-label fw-bold">Nombre / Institución</label>
                    <input type="text" name="nombre" class="form-control" placeholder="Ej. MINED o Distribuidora" required>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-bold">Teléfono de Contacto</label>
                    <input type="text" name="telefono" class="form-control" placeholder="Ej. 2661-0000">
                </div>
                <button type="submit" class="btn btn-primary w-100 fw-bold">
                    <i class="fa-solid fa-floppy-disk me-2"></i>Guardar Proveedor
                </button>
            </form>
        </div>
    </div>

    <div class="col-md-8">
        <div class="card shadow-sm p-4">
            <h5 class="fw-bold text-dark-pas mb-4"><i class="fa-solid fa-address-book me-2"></i>Lista de Proveedores / Donantes</h5>
            <div class="table-responsive">
                <table class="table table-striped table-hover align-middle">
                    <thead class="table-dark">
                        <tr>
                            <th>ID</th>
                            <th>Nombre / Donante</th>
                            <th>Teléfono</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach($proveedores as $p): ?>
                        <tr>
                            <td><strong>#<?php echo $p['id']; ?></strong></td>
                            <td><span class="text-primary fw-bold"><?php echo $p['nombre']; ?></span></td>
                            <td><?php echo !empty($p['telefono']) ? $p['telefono'] : '<span class="text-muted">No asignado</span>'; ?></td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>