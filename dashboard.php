<?php
// 1. CONEXIÓN Y CONSULTAS DINÁMICAS (DATOS REALES DE TU BASE DE DATOS)
$db = Database::conectar();

// Kpis Principales
$totProductos = $db->query("SELECT COUNT(*) FROM productos")->fetchColumn();
$stockBajo = $db->query("SELECT COUNT(*) FROM productos WHERE stock_actual <= stock_minimo AND stock_actual > 0")->fetchColumn();
$vencidos = $db->query("SELECT COUNT(*) FROM productos WHERE fecha_vencimiento <= CURDATE()")->fetchColumn();
$usuarios = $db->query("SELECT COUNT(*) FROM usuarios WHERE estado = 1")->fetchColumn();

// Gráfico 1: Balance de Entradas vs Salidas por Mes (Año Actual)
$anio_actual = date('Y');
$entradas_mes = array_fill(1, 6, 0); // Ene a Jun
$salidas_mes = array_fill(1, 6, 0);

// Sumar Entradas reales por mes
$query_ent = $db->query("SELECT MONTH(fecha) as mes, SUM(cantidad) as total FROM entradas WHERE YEAR(fecha) = $anio_actual GROUP BY MONTH(fecha)");
while($row = $query_ent->fetch()) {
    if($row['mes'] <= 6) $entradas_mes[$row['mes']] = (int)$row['total'];
}

// Sumar Consumos/Salidas reales por mes
$query_sal = $db->query("SELECT MONTH(fecha) as mes, SUM(cantidad) as total FROM consumo WHERE YEAR(fecha) = $anio_actual GROUP BY MONTH(fecha)");
while($row = $query_sal->fetch()) {
    if($row['mes'] <= 6) $salidas_mes[$row['mes']] = (int)$row['total'];
}

// Gráfico 2: Productos por Categoría (Datos dinámicas)
$cat_nombres = [];
$cat_cantidades = [];
$query_cat = $db->query("SELECT c.nombre, COUNT(p.id) as total FROM categorias c LEFT JOIN productos p ON c.id = p.categoria_id GROUP BY c.id");
while($row = $query_cat->fetch()) {
    $cat_nombres[] = $row['nombre'];
    $cat_cantidades[] = (int)$row['total'];
}
?>

<div class="row g-3 mb-4">
    <div class="col-md-3">
        <div class="card card-kpi p-3 shadow-sm text-white bg-dark-pas">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h6 class="text-uppercase text-muted-pas mb-1">Total Alimentos</h6>
                    <h2 class="fw-bold mb-0"><?php echo $totProductos; ?></h2>
                </div>
                <i class="fa-solid fa-bowl-food fa-2x color-secundario"></i>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card card-kpi p-3 shadow-sm text-white bg-dark-pas">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h6 class="text-uppercase text-muted-pas mb-1">Stock Mínimo</h6>
                    <h2 class="fw-bold mb-0 text-warning"><?php echo $stockBajo; ?></h2>
                </div>
                <i class="fa-solid fa-triangle-exclamation fa-2x text-warning"></i>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card card-kpi p-3 shadow-sm text-white bg-dark-pas">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h6 class="text-uppercase text-muted-pas mb-1">Prod. Vencidos</h6>
                    <h2 class="fw-bold mb-0 text-danger"><?php echo $vencidos; ?></h2>
                </div>
                <i class="fa-solid fa-calendar-xmark fa-2x text-danger"></i>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card card-kpi p-3 shadow-sm text-white bg-dark-pas">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h6 class="text-uppercase text-muted-pas mb-1">Usuarios Activos</h6>
                    <h2 class="fw-bold mb-0"><?php echo $usuarios; ?></h2>
                </div>
                <i class="fa-solid fa-user-shield fa-2x color-secundario"></i>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-md-8 mb-4">
        <div class="card p-4 shadow-sm h-100">
            <h5 class="fw-bold text-dark-pas mb-3">Balance Mensual: Entradas vs Salidas</h5>
            <canvas id="chartMovimientos" height="140"></canvas>
        </div>
    </div>
    <div class="col-md-4 mb-4">
        <div class="card p-4 shadow-sm h-100">
            <h5 class="fw-bold text-dark-pas mb-3">Productos por Categoría</h5>
            <canvas id="chartCategorias" height="200"></canvas>
        </div>
    </div>
</div>

<script>
document.addEventListener("DOMContentLoaded", function() {
    // 1. Gráfico de Barras (Entradas vs Salidas reales de la BD)
    const ctx1 = document.getElementById('chartMovimientos').getContext('2d');
    new Chart(ctx1, {
        type: 'bar',
        data: {
            labels: ['Ene', 'Feb', 'Mar', 'Abr', 'May', 'Jun'],
            datasets: [
                { 
                    label: 'Entradas', 
                    data: <?php echo json_encode(array_values($entradas_mes)); ?>, 
                    backgroundColor: '#2563EB' 
                },
                { 
                    label: 'Salidas / Consumos', 
                    data: <?php echo json_encode(array_values($salidas_mes)); ?>, 
                    backgroundColor: '#10B981' 
                }
            ]
        },
        options: { responsive: true }
    });

    // 2. Gráfico de Dona (Categorías reales de la BD)
    const ctx2 = document.getElementById('chartCategorias').getContext('2d');
    new Chart(ctx2, {
        type: 'doughnut',
        data: {
            labels: <?php echo json_encode($cat_nombres); ?>,
            datasets: [{
                data: <?php echo json_encode($cat_cantidades); ?>,
                backgroundColor: ['#2563EB', '#10B981', '#F59E0B', '#EF4444', '#8B5CF6', '#EC4899']
            }]
        },
        options: { responsive: true }
    });
});
</script>