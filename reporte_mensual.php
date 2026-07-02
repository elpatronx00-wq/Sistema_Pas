<?php
if (!isset($_SESSION["usuario_pas"])) { 
    header("Location: index.php"); 
    exit(); 
}
$db = Database::conectar();

// Nombres de los 12 meses en español
$meses_espanol = [
    1 => "Enero", 2 => "Febrero", 3 => "Marzo", 4 => "Abril",
    5 => "Mayo", 6 => "Junio", 7 => "Julio", 8 => "Agosto",
    9 => "Septiembre", 10 => "Octubre", 11 => "Noviembre", 12 => "Diciembre"
];
$anio_actual = date('Y');
?>

<div class="container-fluid animate__animated animate__fadeIn">
    
    <!-- CABECERA DEL MÓDULO -->
    <div class="card shadow-sm p-4 mb-4">
        <h4 class="fw-bold text-dark-pas mb-2">
            <i class="fa-solid fa-file-excel text-success me-2"></i>Historial de Reportes Mensuales (Excel)
        </h4>
        <p class="text-muted mb-0">Selecciona cualquiera de los siguientes cuadros para descargar instantáneamente la hoja de cálculo con el desglose diario de entradas, consumos y balances de la bodega.</p>
    </div>

    <!-- REJILLA DE LOS 12 CUADROS -->
    <div class="row g-3">
        <?php for ($m = 1; $m <= 12; $m++): ?>
            <div class="col-6 col-md-3 col-lg-2">
                <!-- Forzamos la descarga directa llamando al motor -->
                <a href="descargar_excel.php?mes=<?php echo $m; ?>" class="text-decoration-none">
                    <div class="card text-center p-3 h-100 shadow-sm bg-light border border-2 cuadro-excel-click" style="cursor: pointer; transition: 0.2s;">
                        <i class="fa-solid fa-file-arrow-down fa-2x text-success mb-2"></i>
                        <h6 class="fw-bold text-dark mb-1" style="font-size: 0.9rem;"><?php echo $meses_espanol[$m]; ?></h6>
                        <span class="text-muted" style="font-size: 0.75rem;"><?php echo $anio_actual; ?></span>
                    </div>
                </a>
            </div>
        <?php endfor; ?>
    </div>

</div>

<style>
/* Efecto para que resalten las carpetas al pasar el mouse */
.cuadro-excel-click:hover {
    transform: translateY(-4px);
    background-color: #e8f5e9 !important; 
    border-color: #2e7d32 !important;
}
</style>