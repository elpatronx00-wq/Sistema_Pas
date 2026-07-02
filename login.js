$(document).ready(function () {
    $("#formLogin").submit(function (e) {
        e.preventDefault();
        $.ajax({
            type: "POST",
            url: "controllers/AuthController.php",
            data: $(this).serialize(),
            dataType: "json",
            success: function (response) {
                if (response.status === "success") {
                    window.location.href = "index.php?=dashboard";
                } else {
                    Swal.fire({
                        icon: 'error',
                        title: 'Acceso Denegado',
                        text: response.message,
                        confirmButtonColor: '#EF4444'
                    });
                }
            }
        });
    });
});