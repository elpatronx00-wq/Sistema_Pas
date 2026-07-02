$(document).ready(function () {
    // Alternar visibilidad de la barra lateral
    $("#menu-toggle").click(function (e) {
        e.preventDefault();
        $("#sidebar-wrapper").toggleClass("d-none");
    });

    // Configuración global en español para DataTables
    if ($('.table-pas').length) {
        $('.table-pas').DataTable({
            "language": {
                "url": "https://cdn.datatables.net/plug-ins/1.13.4/i18n/es-ES.json"
            },
            "responsive": true
        });
    }

    // Envío del Formulario de Consumo Diario
    $("#formConsumo").submit(function (e) {
        e.preventDefault();
        
        $.ajax({
            type: "POST",
            url: "movimiento.php?action=consumo",
            data: $(this).serialize(),
            dataType: "json",
            success: function (response) {
                if (response.status === "success") {
                    Swal.fire({
                        icon: 'success',
                        title: '¡Despachado!',
                        text: response.message,
                        confirmButtonColor: '#10B981'
                    }).then(() => {
                        location.reload();
                    });
                } else {
                    Swal.fire({
                        icon: 'error',
                        title: 'Operación Rechazada',
                        text: response.message,
                        confirmButtonColor: '#2563EB'
                    });
                }
            }
        });
    });

    // Gráfica de Barras - Balance Mensual
    if ($('#chartMovimientos').length) {
        const ctx1 = document.getElementById('chartMovimientos').getContext('2d');
        new Chart(ctx1, {
            type: 'bar',
            data: {
                labels: ['Ene', 'Feb', 'Mar', 'Abr', 'May', 'Jun'],
                datasets: [
                    { label: 'Entradas', data: [150, 210, 320, 480, 240, 430], backgroundColor: '#2563EB' },
                    { label: 'Salidas / Consumos', data: [110, 170, 250, 420, 190, 380], backgroundColor: '#10B981' }
                ]
            },
            options: { responsive: true }
        });
    }

    // Gráfica Circular - Categorías
    if ($('#chartCategorias').length) {
        const ctx2 = document.getElementById('chartCategorias').getContext('2d');
        new Chart(ctx2, {
            type: 'doughnut',
            data: {
                labels: ['Lácteos', 'Cárnicos', 'Granos Básicos', 'Verduras'],
                datasets: [{
                    data: [35, 25, 25, 15],
                    backgroundColor: ['#2563EB', '#10B981', '#F59E0B', '#EF4444']
                }]
            },
            options: { responsive: true }
        });
    }
});