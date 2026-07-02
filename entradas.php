<?php
if (!isset($_SESSION["usuario_pas"])) { 
    header("Location: index.php"); 
    exit(); 
}
$db = Database::conectar();

// Procesar ingreso de mercancía de forma directa
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $producto_id = intval($_POST['producto_id']);
    $cantidad = intval($_POST['cantidad']);
    $fecha = $_POST['fecha'];
    $fecha_vencimiento = $_POST['fecha_vencimiento']; // Capturamos la fecha que puso el usuario
    $usuario_id = intval($_SESSION['usuario_pas']['id']);

    // 1. Insertar la entrada en la tabla 'entradas' (sin 'fecha_vencimiento' porque no existe aquí)
    $ins = $db->prepare("INSERT INTO entradas (producto_id, cantidad, fecha, usuario_id) VALUES (?, ?, ?, ?)");
    if ($ins->execute([$producto_id, $cantidad, $fecha, $usuario_id])) {
        
        // 2. CORRECCIÓN: Sumamos el stock Y ADEMÁS actualizamos la fecha de vencimiento en la tabla 'productos'
        $db->prepare("UPDATE productos SET stock_actual = stock_actual + ?, fecha_vencimiento = ? WHERE id = ?")
           ->execute([$cantidad, $fecha_vencimiento, $producto_id]);
        
        // Guardar la acción en la bitácora
        $accion = "Ingreso de cargamento. Se actualizó fecha de vencimiento a: " . $fecha_vencimiento;
        $db->prepare("INSERT INTO bitacora (usuario, accion, ip, navegador) VALUES (?, ?, ?, ?)")
           ->execute([$_SESSION['usuario_pas']['username'], $accion, $_SERVER['REMOTE_ADDR'], $_SERVER['HTTP_USER_AGENT']]);
        
        echo "<script>alert('Cargamento ingresado con éxito. Stock y fecha de vencimiento actualizados en Bodega.'); window.location='index.php?view=bodega';</script>";
        exit();
    }
}

// Obtener los productos para el formulario
$productos = $db->query("SELECT id, nombre, unidad_medida FROM productos")->fetchAll();
?>
<div class="card shadow-sm p-4 animate__animated animate__fadeIn">
    <h4 class="fw-bold text-dark-pas mb-4"><i class="fa-solid fa-truck-ramp-box me-2 text-primary"></i>Ingreso de Alimentos a Bodega (Entradas)</h4>
    
    <form method="POST">
        <div class="row g-3">
            <div class="col-md-6">
                <label class="form-label fw-bold">Alimento que Ingresa</label>
                <select name="producto_id" class="form-select" required>
                    <option value="">Seleccione alimento...</option>
                    <?php foreach($productos as $p): ?>
                        <option value="<?php echo $p['id']; ?>"><?php echo $p['nombre']; ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            
            <div class="col-md-2">
                <label class="form-label fw-bold">Cantidad Recibida</label>
                <input type="number" name="cantidad" min="1" class="form-control" placeholder="Ej. 50" required>
            </div>
            
            <div class="col-md-2">
                <label class="form-label fw-bold">Fecha de Entrada</label>
                <input type="date" name="fecha" value="<?php echo date('Y-m-d'); ?>" class="form-control" required>
            </div>

            <div class="col-md-2">
                <label class="form-label fw-bold text-danger"><i class="fa-solid fa-calendar-xmark me-1"></i>Vencimiento</label>
                <input type="date" name="fecha_vencimiento" class="form-control" required>
            </div>
            
            <div class="col-12 mt-4 text-end">
                <button type="submit" class="btn btn-primary px-5 py-2 fw-bold"><i class="fa-solid fa-boxes-stacked me-2"></i>Registrar Entrada</button>
            </div>
        </div>
    </form>
</div>