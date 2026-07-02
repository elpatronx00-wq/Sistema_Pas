<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Login | Sistema PAS</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="style.css" rel="stylesheet">
</head>
<body class="bg-login d-flex align-items-center justify-content-center" style="height: 100vh;">
    <div class="card p-4 shadow-lg text-white bg-dark-pas animate__animated animate__fadeIn" style="width: 24rem; border-radius: 15px;">
        <div class="text-center mb-4">
            <h3 class="fw-bold"><i class="fa-solid fa-utensils me-2 text-primary-pas"></i>INICIAR SESIÓN</h3>
            <p class="text-muted-pas">Sistema de Alimentos PAS</p>
        </div>
        <form id="formLogin">
            <div class="mb-3">
                <label class="form-label">Usuario</label>
                <input type="text" name="username" class="form-control bg-dark border-secondary text-white" placeholder="Ingrese su usuario" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Contraseña</label>
                <input type="password" name="password" id="passInput" class="form-control bg-dark border-secondary text-white" placeholder="••••••••" required>
            </div>
            <div class="mb-3 form-check d-flex justify-content-between align-items-center">
                <div>
                    <input type="checkbox" class="form-check-input" id="checkShow" onclick="togglePass()">
                    <label class="form-check-label text-xs text-muted-pas" for="checkShow">Mostrar contraseña</label>
                </div>
            </div>
            <button type="submit" class="btn btn-primary-pas w-100 fw-bold py-2 mt-2">Ingresar al Sistema</button>
        </form>
    </div>

   <!-- Reemplaza los scripts del final de login.php con estos enlaces limpios -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/limonte-sweetalert2/11.7.12/sweetalert2.all.min.js"></script>
    <script>
        function togglePass() {
            var x = document.getElementById("passInput");
            x.type = (x.type === "password") ? "text" : "password";
        }

        $("#formLogin").submit(function (e) {
            e.preventDefault();
            $.ajax({
                type: "POST",
                url: "auth.php",
                data: $(this).serialize(),
                dataType: "json",
                success: function (response) {
                    if (response.status === "success") {
                        window.location.href = "index.php?view=dashboard";
                    } else {
                        Swal.fire({
                            icon: 'error',
                            title: 'Acceso Denegado',
                            text: response.message,
                            confirmButtonColor: '#2563EB'
                        });
                    }
                }
            });
        });
    </script>
</body>
</html>