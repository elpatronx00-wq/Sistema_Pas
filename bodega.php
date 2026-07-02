<?php
if (!isset($_SESSION["usuario_pas"])) { 
    header("Location: index.php"); 
    exit(); 
}
$db = Database::conectar();

// PROCESAR INSERCIÓN DE UN ALIMENTO COMPLETAMENTE NUEVO
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['nuevo_producto'])) {
    $codigo = trim($_POST['codigo']); 
    $nombre = $_POST['nombre'];
    $unidad_medida = $_POST['unidad_medida'];
    
    // CAPTURA Y BLINDAJE DE LLAVES FORÁNEAS (Si no vienen, les asigna la 1 por defecto)
    $categoria_id = isset($_POST['categoria_id']) && $_POST['categoria_id'] !== '' ? intval($_POST['categoria_id']) : 1;
    $proveedor_id = isset($_POST['proveedor_id']) && $_POST['proveedor_id'] !== '' ? intval($_POST['proveedor_id']) : 1;
    
    $fecha_vencimiento = $_POST['fecha_vencimiento'];
    $stock_inicial = intval($_POST['stock_inicial']); 

    // 1. VALIDACIÓN ANTI-DUPLICADOS
    $check = $db->prepare("SELECT COUNT(*) FROM productos WHERE codigo = ?");
    $check->execute([$codigo]);
    
    if ($check->fetchColumn() > 0) {
        echo "<script>alert('¡Error! El código \"{$codigo}\" ya existe. Usa uno diferente.'); window.location='index.php?view=bodega';</script>";
        exit();
    }

    // 2. INSERTAR CUMPLIENDO TODAS LAS LLAVES FORÁNEAS (categoria_id Y proveedor_id)
    $ins = $db->prepare("INSERT INTO productos (codigo, nombre, unidad_medida, stock_actual, fecha_vencimiento, categoria_id, proveedor_id) VALUES (?, ?, ?, ?, ?, ?, ?)");
    if ($ins->execute([$codigo, $nombre, $unidad_medida, $stock_inicial, $fecha_vencimiento, $categoria_id, $proveedor_id])) {
        
        // Registrar en bitácora
        $accion = "Se registró un nuevo alimento: " . $nombre . " (Código: " . $codigo . ")";
        $db->prepare("INSERT INTO bitacora (usuario, accion, ip, navegador) VALUES (?, ?, ?, ?)")
           ->execute([$_SESSION['usuario_pas']['username'], $accion, $_SERVER['REMOTE_ADDR'], $_SERVER['HTTP_USER_AGENT']]);
           
        echo "<script>alert('Nuevo producto agregado al catálogo con éxito.'); window.location='index.php?view=bodega';</script>";
        exit();
    }
}

// CARGAR LISTAS DE LA BASE DE DATOS PARA LOS MENÚS DESPLEGABLES
$categorias_lista = $db->query("SELECT id, nombre FROM categorias ORDER BY nombre ASC")->fetchAll();
$proveedores_lista = $db->query("SELECT id, nombre FROM proveedores ORDER BY nombre ASC")->fetchAll();

// Tu consulta actual para listar los productos de la tabla
$productos_lista = $db->query("SELECT * FROM productos ORDER BY id DESC")->fetchAll();
?>

<div class="row g-4 animate__animated animate__fadeIn">
    <div class="col-md-4">
        <div class="card shadow-sm p-4 bg-white border-start border-4 border-primary">
            <h5 class="fw-bold text-dark-pas mb-3">
                <i class="fa-solid fa-folder-plus me-2 text-primary"></i>Registrar Nuevo Alimento
            </h5>
            <form method="POST" action="index.php?view=bodega">
                <input type="hidden" name="nuevo_producto" value="1">
                
                <div class="mb-2">
                    <label class="form-label fw-bold small">Código del Producto</label>
                    <input type="text" name="codigo" class="form-control form-control-sm" placeholder="Ej. ALM-011" required>
                </div>
                
                <div class="mb-2">
                    <label class="form-label fw-bold small">Nombre / Descripción</label>
                    <input type="text" name="nombre" class="form-control form-control-sm" placeholder="Ej. Frijol Rojo Seda" required>
                </div>
                
                <div class="mb-2">
                    <label class="form-label fw-bold small text-primary">Categoría de Alimento</label>
                    <select name="categoria_id" class="form-select form-select-sm" required>
                        <option value="">Seleccione categoría...</option>
                        <?php foreach($categorias_lista as $cat): ?>
                            <option value="<?php echo $cat['id']; ?>"><?php echo $cat['nombre']; ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="mb-2">
                    <label class="form-label fw-bold small text-success">Proveedor Asignado</label>
                    <select name="proveedor_id" class="form-select form-select-sm" required>
                        <option value="">Seleccione proveedor...</option>
                        <?php foreach($proveedores_lista as $prov): ?>
                            <option value="<?php echo $prov['id']; ?>"><?php echo $prov['nombre']; ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                
                <div class="mb-2">
                    <label class="form-label fw-bold small">Unidad de Medida</label>
                    <select name="unidad_medida" class="form-select form-select-sm" required>
                        <option value="Libras">Libras</option>
                        <option value="Litros">Litros</option>
                        <option value="Sacos">Sacos</option>
                        <option value="Botellas">Botellas</option>
                        <option value="Unidades">Unidades</option>
                    </select>
                </div>
                
                <div class="mb-2">
                    <label class="form-label fw-bold small text-danger">Fecha de Vencimiento</label>
                    <input type="date" name="fecha_vencimiento" class="form-control form-control-sm" required>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-bold small">Stock Inicial (Físico)</label>
                    <input type="number" name="stock_inicial" min="0" value="0" class="form-control form-control-sm" required>
                </div>
                
                <button type="submit" class="btn btn-primary w-100 fw-bold btn-sm">
                    <i class="fa-solid fa-floppy-disk me-2"></i>Guardar en Catálogo
                </button>
            </form>
        </div>
    </div>

    <div class="col-md-8">
        <div class="card shadow-sm p-4">
            <h5 class="fw-bold text-dark-pas mb-3"><i class="fa-solid fa-warehouse me-2"></i>Existencias en Bodega</h5>
            <div class="table-responsive">
                <table class="table table-striped table-hover align-middle">
                    <thead class="table-dark">
                        <tr>
                            <th>Código</th>
                            <th>Producto</th>
                            <th>Stock</th>
                            <th>U. Medida</th>
                            <th>Vencimiento</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach($productos_lista as $prod): ?>
                        <tr>
                            <td><strong><?php echo $prod['codigo']; ?></strong></td>
                            <td><?php echo $prod['nombre']; ?></td>
                            <td><span class="badge bg-info"><?php echo $prod['stock_actual']; ?></span></td>
                            <td><?php echo $prod['unidad_medida']; ?></td>
                            <td><span class="text-danger fw-bold"><?php echo $prod['fecha_vencimiento']; ?></span></td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>