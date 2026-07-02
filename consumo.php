<?php
if (!isset($_SESSION["usuario_pas"])) {
    header("Location: index.php");
    exit();
}

$db = Database::conectar();

// PROCESAMIENTO DIRECTO EN PHP
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['registrar_consumo'])) {
    $producto_id = intval($_POST['producto_id']);
    $cantidad = floatval($_POST['cantidad']);
    $fecha = $_POST['fecha'];
    
    // CAPTURAMOS EL ID DEL USUARIO DESDE LA SESIÓN ACTIVA
    $usuario_id = intval($_SESSION['usuario_pas']['id']);

    // CORRECCIÓN: Agregamos 'usuario_id' a la consulta para cumplir con la llave foránea de la tabla consumo
    $stmt = $db->prepare("INSERT INTO consumo (producto_id, cantidad, fecha, usuario_id) VALUES (?, ?, ?, ?)");
    if ($stmt->execute([$producto_id, $cantidad, $fecha, $usuario_id])) {
        
        // 2. Restar automáticamente el Stock Físico en la tabla productos
        $db->prepare("UPDATE productos SET stock_actual = stock_actual - ? WHERE id = ?")->execute([$cantidad, $producto_id]);
        
        // 3. Insertar la acción en la bitácora
        $accion = "El usuario " . $_SESSION['usuario_pas']['username'] . " registró un consumo de " . $cantidad . " unidades del producto ID: " . $producto_id;
        $ip = $_SERVER['REMOTE_ADDR'];
        $navegador = $_SERVER['HTTP_USER_AGENT'];
        
        $db->prepare("INSERT INTO bitacora (usuario, accion, ip, navegador) VALUES (?, ?, ?, ?)")
           ->execute([$_SESSION['usuario_pas']['username'], $accion, $ip, $navegador]);

        echo "<script>alert('Consumo diario guardado con éxito. Stock descontado y Bitácora actualizada.'); window.location='index.php?view=dashboard';</script>";
        exit();
    }
}

// Obtener los alimentos con existencias para el menú desplegable
$productos = $db->query("SELECT id, nombre, stock_actual, unidad_medida FROM productos WHERE stock_actual > 0")->fetchAll();
?>

<div class="card shadow-sm p-4 animate__animated animate__fadeIn">
    <h4 class="fw-bold text-dark-pas mb-4">
        <i class="fa-solid fa-kitchen-set me-2 text-success"></i>Registrar Consumo Diario de Cocina
    </h4>
    
    <form method="POST" action="index.php?view=consumo">
        <input type="hidden" name="registrar_consumo" value="1">
        <div class="row g-3">
            <div class="col-md-6">
                <label class="form-label fw-bold">Seleccionar Alimento / Insumo</label>
                <select name="producto_id" class="form-select" required>
                    <option value="">Seleccione un producto...</option>
                    <?php foreach ($productos as $p): ?>
                        <option value="<?php echo $p['id']; ?>">
                            <?php echo $p['nombre']; ?> (Disponibles: <?php echo $p['stock_actual'] . " " . $p['unidad_medida']; ?>)
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            
            <div class="col-md-3">
                <label class="form-label fw-bold">Cantidad a Retirar</label>
                <input type="number" step="0.01" name="cantidad" min="0.01" class="form-control" placeholder="Ej. 5" required>
            </div>
            
            <div class="col-md-3">
                <label class="form-label fw-bold">Fecha de Registro</label>
                <input type="date" name="fecha" value="<?php echo date('Y-m-d'); ?>" class="form-control" required>
            </div>
            
            <div class="col-12 mt-4 text-end">
                <button type="submit" class="btn btn-success px-5 py-2 fw-bold">
                    <i class="fa-solid fa-circle-check me-2"></i>Confirmar y Descontar de Bodega
                </button>
            </div>
        </div>
    </form>
</div>